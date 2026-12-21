<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ImageUploadHelper
{
    public const IMAGE_EXTENSIONS = [
        'jpeg', 'jpg', 'png', 'gif', 'jfif', 'bmp', 'svg',
        'webp', 'tiff', 'tif', 'wbmp', 'avif', 'heic', 'heif', 'dng',
    ];

    public const DOC_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar',
    ];

    private const BLOCKED_EXTENSIONS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'phar',
        'exe', 'bat', 'cmd', 'sh', 'bash', 'ps1', 'js', 'mjs',
        'html', 'htm', 'xhtml', 'asp', 'aspx', 'jsp', 'cgi', 'pl', 'py',
    ];

    /**
     * Valida si un UploadedFile corresponde a una imagen permitida (incluyendo .dng, .heic, .avif, .webp, etc.).
     */
    public static function isValidUploadedFile($file, array $extraExtensions = []): bool
    {
        if (!($file instanceof UploadedFile) || !$file->isValid()) {
            return false;
        }

        $ext = strtolower(trim((string) $file->getClientOriginalExtension()));
        if ($ext === '' || in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
            return false;
        }

        $allowed = array_unique(array_merge(self::IMAGE_EXTENSIONS, array_map('strtolower', $extraExtensions)));
        if (!in_array($ext, $allowed, true)) {
            return false;
        }

        // Inspección defensiva de cabecera (bloquear scripts disfrazados)
        $path = $file->getRealPath();
        if ($path && is_readable($path)) {
            $head = @file_get_contents($path, false, null, 0, 512);
            if ($head !== false) {
                $trimmed = ltrim($head);
                if (stripos($trimmed, '<?php') === 0 || stripos($trimmed, '<script') === 0) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Detecta si un archivo en disco es un DNG/TIFF RAW (por extensión o bytes mágicos TIFF II*\0 / MM\0*).
     */
    public static function isDngOrTiff(string $path, ?string $originalExt = null): bool
    {
        $ext = strtolower((string) ($originalExt ?: pathinfo($path, PATHINFO_EXTENSION)));
        if (in_array($ext, ['dng', 'tif', 'tiff'], true)) {
            return true;
        }
        if (!is_file($path) || !is_readable($path)) {
            return false;
        }
        $magic = @file_get_contents($path, false, null, 0, 4);
        return $magic === "II*\x00" || $magic === "MM\x00*";
    }

    /**
     * Extrae o convierte una imagen DNG a bytes JPEG de alta resolución compatibles con todos los navegadores.
     * 1) Intenta Imagick si está instalado y soporta DNG.
     * 2) Extrae el frame JPEG embebido de mayor resolución dentro del contenedor TIFF-EP/DNG (iPhone ProRAW, Android RAW, DSLR).
     * 3) Respaldo mediante exif_thumbnail() de PHP.
     */
    public static function extractJpegFromDng(string $dngPath): ?string
    {
        if (!is_file($dngPath) || !is_readable($dngPath)) {
            return null;
        }

        @ini_set('memory_limit', '512M');

        // Estrategia 1: Imagick si está disponible
        if (class_exists('\Imagick')) {
            try {
                $im = new \Imagick();
                $im->readImage($dngPath . '[0]');
                if (method_exists($im, 'autoOrient')) {
                    $im->autoOrient();
                }
                $im->setImageFormat('jpeg');
                $im->setImageCompressionQuality(90);
                $blob = $im->getImageBlob();
                $im->clear();
                $im->destroy();
                if ($blob && @getimagesizefromstring($blob)) {
                    return $blob;
                }
            } catch (\Throwable $e) {
                // Continuar a extractor PHP puro
            }
        }

        // Estrategia 2: Extractor PHP puro de previews JPEG embebidos en DNG (selecciona la mayor resolución)
        $size = @filesize($dngPath);
        if ($size !== false && $size > 0 && $size <= 62914560) { // hasta 60 MB
            $raw = @file_get_contents($dngPath);
            if ($raw !== false) {
                $bestBlob = null;
                $bestPixels = 0;
                $len = strlen($raw);
                $offset = 0;
                $foundCount = 0;

                while ($offset < $len && $foundCount < 12) {
                    $soi = strpos($raw, "\xFF\xD8\xFF", $offset);
                    if ($soi === false) {
                        break;
                    }
                    // Verificar marcador JPEG válido después de FF D8 FF
                    if ($soi + 3 >= $len) {
                        break;
                    }
                    $marker = ord($raw[$soi + 3]);
                    if (!in_array($marker, [0xE0, 0xE1, 0xE2, 0xDB, 0xC0, 0xC2, 0xC4, 0xEE, 0xFE], true)) {
                        $offset = $soi + 3;
                        continue;
                    }

                    // Buscar cierre EOI (FF D9) recorriendo segmentos JPEG de forma precisa cuando sea posible
                    $eoiEnd = self::findJpegEndOffset($raw, $soi, $len);
                    if ($eoiEnd === null) {
                        $offset = $soi + 3;
                        continue;
                    }

                    $candidate = substr($raw, $soi, $eoiEnd - $soi);
                    $info = @getimagesizefromstring($candidate);
                    if ($info && !empty($info[0]) && !empty($info[1]) && ($info[2] === IMAGETYPE_JPEG)) {
                        $pixels = (int) $info[0] * (int) $info[1];
                        if ($pixels > $bestPixels) {
                            $bestPixels = $pixels;
                            $bestBlob = $candidate;
                        }
                        $foundCount++;
                        $offset = $eoiEnd;
                    } else {
                        $offset = $soi + 3;
                    }
                }

                unset($raw);
                if ($bestBlob !== null) {
                    return $bestBlob;
                }
            }
        }

        // Estrategia 3: exif_thumbnail nativo de PHP
        if (function_exists('exif_thumbnail')) {
            try {
                $thumb = @exif_thumbnail($dngPath);
                if ($thumb && @getimagesizefromstring($thumb)) {
                    return $thumb;
                }
            } catch (\Throwable $e) {
                // Ignorar
            }
        }

        return null;
    }

    /**
     * Recorre marcadores JPEG desde $start (FF D8) para ubicar con precisión el cierre FF D9 sin truncar en thumbnails anidados.
     */
    private static function findJpegEndOffset(string &$raw, int $start, int $len): ?int
    {
        $pos = $start + 2;
        $maxScan = min($len, $start + 25000000); // límite de seguridad 25 MB por frame JPEG

        while ($pos + 1 < $maxScan) {
            if (ord($raw[$pos]) !== 0xFF) {
                break;
            }
            while ($pos < $maxScan && ord($raw[$pos]) === 0xFF) {
                $pos++;
            }
            if ($pos >= $maxScan) {
                return null;
            }
            $marker = ord($raw[$pos]);
            $pos++;

            if ($marker === 0xD9) { // EOI
                return $pos;
            }
            if ($marker === 0x00 || ($marker >= 0xD0 && $marker <= 0xD8) || $marker === 0x01) {
                continue;
            }
            if ($marker === 0xDA) { // SOS (Start of Scan): avanzar hasta FF D9 real
                while ($pos + 1 < $maxScan) {
                    $ff = strpos($raw, "\xFF", $pos);
                    if ($ff === false || $ff + 1 >= $maxScan) {
                        return null;
                    }
                    $next = ord($raw[$ff + 1]);
                    if ($next === 0xD9) {
                        return $ff + 2;
                    }
                    // Byte stuffing (FF 00) o marcadores restart (FF D0..D7)
                    if ($next === 0x00 || ($next >= 0xD0 && $next <= 0xD7) || $next === 0xFF) {
                        $pos = $ff + 2;
                        continue;
                    }
                    $pos = $ff + 2;
                }
                return null;
            }

            // Segmento con longitud de 2 bytes big-endian
            if ($pos + 1 >= $maxScan) {
                return null;
            }
            $segLen = (ord($raw[$pos]) << 8) | ord($raw[$pos + 1]);
            if ($segLen < 2) {
                return null;
            }
            $pos += $segLen;
        }

        // Respaldo simple si el encabezado tiene variantes no estándar
        $fallbackEoi = strpos($raw, "\xFF\xD9", $start + 4);
        return ($fallbackEoi !== false && ($fallbackEoi - $start) < 20000000) ? ($fallbackEoi + 2) : null;
    }

    /**
     * Procesa en disco una imagen ya movida: convierte DNG a JPEG, corrige orientación EXIF, redimensiona,
     * rota y aplica marca de agua sin consumir memoria descontrolada ni lanzar errores 500.
     *
     * @return string Ruta absoluta final del archivo (puede cambiar extensión de .dng a .jpg si $renameDngToJpg es true)
     */
    public static function processImageFile(string $fullPath, array $options = []): string
    {
        if ($fullPath === '' || !is_file($fullPath)) {
            return $fullPath;
        }

        @ini_set('memory_limit', '512M');
        @set_time_limit(180);

        $maxWidth       = array_key_exists('max_width', $options) ? $options['max_width'] : 1600;
        $maxHeight      = array_key_exists('max_height', $options) ? $options['max_height'] : null;
        $watermarkPath  = $options['watermark'] ?? null;
        $watermarkPos   = $options['watermark_pos'] ?? 'center-center';
        $watermarkX     = (int) ($options['watermark_x'] ?? 5);
        $watermarkY     = (int) ($options['watermark_y'] ?? 5);
        $rotation       = (int) ($options['rotation'] ?? 0);
        $quality        = (int) ($options['quality'] ?? 88);
        $forceJpg       = (bool) ($options['force_jpg'] ?? false);
        $renameDngToJpg = (bool) ($options['rename_dng_to_jpg'] ?? true);
        $originalExt    = strtolower((string) ($options['original_ext'] ?? pathinfo($fullPath, PATHINFO_EXTENSION)));

        // No tocar SVG vectorial
        if ($originalExt === 'svg') {
            return $fullPath;
        }

        $targetPath = $fullPath;
        $wasConvertedToJpg = false;

        // 1. Si es DNG / TIFF RAW, extraer o convertir a JPEG web primero
        if (self::isDngOrTiff($fullPath, $originalExt)) {
            $jpegBlob = self::extractJpegFromDng($fullPath);
            if ($jpegBlob !== null) {
                $wasConvertedToJpg = true;
                $curExt = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                if ($renameDngToJpg && in_array($curExt, ['dng', 'tif', 'tiff'], true)) {
                    $targetPath = preg_replace('/\.[^.]+$/', '.jpg', $fullPath);
                    @file_put_contents($targetPath, $jpegBlob);
                    if ($targetPath !== $fullPath && is_file($targetPath)) {
                        @unlink($fullPath);
                    }
                } else {
                    // Sobreescribir en sitio con JPEG válido (mantiene compatibilidad con controladores legacy)
                    @file_put_contents($fullPath, $jpegBlob);
                }
            } else {
                Log::warning('ImageUploadHelper: no se encontró preview JPEG embebido en archivo DNG/TIFF: ' . basename($fullPath));
                return $fullPath;
            }
        }

        // 2. Redimensionar, orientar, rotar y aplicar marca de agua de forma segura con Intervention\Image
        if (!class_exists(\Intervention\Image\Facades\Image::class)) {
            return $targetPath;
        }

        try {
            // Protección contra agotamiento de RAM en GD para imágenes ultra-gigantes
            $imgInfo = @getimagesize($targetPath);
            if ($imgInfo && !empty($imgInfo[0]) && !empty($imgInfo[1])) {
                $estBytes = (int) $imgInfo[0] * (int) $imgInfo[1] * 5;
                if ($estBytes > 420 * 1024 * 1024) {
                    Log::warning('ImageUploadHelper: imagen demasiado grande para GD (' . $imgInfo[0] . 'x' . $imgInfo[1] . '), se conserva sin redimensionar.');
                    return $targetPath;
                }
            }

            $img = \Intervention\Image\Facades\Image::make($targetPath);

            try {
                $img->orientate();
            } catch (\Throwable $e) {
                // exif opcional
            }

            if ($maxWidth !== null && $maxHeight !== null) {
                $img->resize($maxWidth, $maxHeight, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            } elseif ($maxWidth !== null || $maxHeight !== null) {
                $img->resize($maxWidth, $maxHeight, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            if ($rotation % 360 !== 0) {
                $img->rotate(-$rotation);
            }

            if ($watermarkPath && is_file($watermarkPath)) {
                $img->insert($watermarkPath, $watermarkPos, $watermarkX, $watermarkY);
            }

            if ($forceJpg || $wasConvertedToJpg || strtolower(pathinfo($targetPath, PATHINFO_EXTENSION)) === 'jpg' || strtolower(pathinfo($targetPath, PATHINFO_EXTENSION)) === 'jpeg') {
                $encoded = (string) $img->encode('jpg', $quality);
                file_put_contents($targetPath, $encoded);
            } else {
                $img->save($targetPath, $quality);
            }

            $img->destroy();
        } catch (\Throwable $e) {
            Log::warning('ImageUploadHelper: no se pudo procesar imagen (' . basename($targetPath) . '): ' . $e->getMessage());
        }

        return $targetPath;
    }

    /**
     * Mueve un UploadedFile al directorio destino, convierte .dng -> .jpg automáticamente,
     * redimensiona/optimiza y devuelve el nombre final del archivo guardado.
     */
    public static function moveAndProcess(
        UploadedFile $file,
        string $directory,
        string $baseNameWithoutExt,
        array $options = []
    ): string {
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $origExt = strtolower(trim((string) ($file->getClientOriginalExtension() ?: 'jpg')));
        $forceJpg = (bool) ($options['force_jpg'] ?? false);
        $targetExt = ($forceJpg || in_array($origExt, ['dng', 'tif', 'tiff', 'jfif'], true)) ? 'jpg' : $origExt;

        $tempFilename = $baseNameWithoutExt . '.' . ($origExt === 'dng' ? 'dng' : $targetExt);
        $file->move($directory, $tempFilename);
        $movedPath = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $tempFilename;

        $options['original_ext'] = $origExt;
        $options['force_jpg'] = $forceJpg || ($targetExt === 'jpg');
        $options['rename_dng_to_jpg'] = true;

        $finalPath = self::processImageFile($movedPath, $options);
        return basename($finalPath);
    }

    /**
     * Convierte una ruta local de imagen a un data-URI 100% compatible con DomPDF (JPEG/PNG/GIF).
     * Convierte WebP, DNG, BMP o imágenes no soportadas directamente a JPEG mediante GD y
     * retorna null de forma segura si el archivo está vacío, dañado o no existe (evitando Error 500).
     */
    public static function toDomPdfDataUri(?string $absolutePath, int $maxDim = 1200, int $quality = 82): ?string
    {
        if (empty($absolutePath) || !is_file($absolutePath) || !is_readable($absolutePath)) {
            return null;
        }
        $size = @filesize($absolutePath);
        if (!$size || $size < 16) {
            return null;
        }

        try {
            $ext = strtolower((string) pathinfo($absolutePath, PATHINFO_EXTENSION));
            // Si es DNG/TIFF RAW, extraer preview JPEG embebido
            if (self::isDngOrTiff($absolutePath, $ext)) {
                $blob = self::extractJpegFromDng($absolutePath);
                if (!$blob || strlen($blob) < 64) {
                    return null;
                }
                return 'data:image/jpeg;base64,' . base64_encode($blob);
            }

            $info = @getimagesize($absolutePath);
            if (!$info || empty($info[0]) || empty($info[1]) || empty($info[2])) {
                return null;
            }
            [$w, $h, $type] = $info;

            // Si ya es JPEG/PNG/GIF pequeño y válido, devolver directamente sin recodificar
            if (in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF], true) && $w <= $maxDim && $h <= $maxDim && $size <= 2 * 1024 * 1024) {
                $raw = @file_get_contents($absolutePath);
                if ($raw === false || strlen($raw) < 16) {
                    return null;
                }
                $mime = ($type === IMAGETYPE_PNG) ? 'image/png' : (($type === IMAGETYPE_GIF) ? 'image/gif' : 'image/jpeg');
                return 'data:' . $mime . ';base64,' . base64_encode($raw);
            }

            // Recodificar (WebP / AVIF / BMP / imagen muy pesada) a JPEG liviano con GD para DomPDF
            if (!function_exists('imagecreatetruecolor')) {
                return null;
            }
            $src = null;
            if ($type === IMAGETYPE_JPEG && function_exists('imagecreatefromjpeg')) {
                $src = @imagecreatefromjpeg($absolutePath);
            } elseif ($type === IMAGETYPE_PNG && function_exists('imagecreatefrompng')) {
                $src = @imagecreatefrompng($absolutePath);
            } elseif ($type === IMAGETYPE_GIF && function_exists('imagecreatefromgif')) {
                $src = @imagecreatefromgif($absolutePath);
            } elseif ($type === IMAGETYPE_WEBP && function_exists('imagecreatefromwebp')) {
                $src = @imagecreatefromwebp($absolutePath);
            } else {
                $raw = @file_get_contents($absolutePath);
                if ($raw !== false) {
                    $src = @imagecreatefromstring($raw);
                }
            }
            if (!$src) {
                return null;
            }

            $scale = min(1.0, $maxDim / max(1, max($w, $h)));
            $nw = max(1, (int) round($w * $scale));
            $nh = max(1, (int) round($h * $scale));

            $dst = imagecreatetruecolor($nw, $nh);
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefill($dst, 0, 0, $white);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

            ob_start();
            imagejpeg($dst, null, $quality);
            $jpegBytes = ob_get_clean();
            imagedestroy($src);
            imagedestroy($dst);

            if (!$jpegBytes || strlen($jpegBytes) < 32) {
                return null;
            }
            return 'data:image/jpeg;base64,' . base64_encode($jpegBytes);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Genera un data-URI JPEG con recorte centrado exacto (equivalente a CSS object-fit: cover)
     * ideal para galerías y tarjetas en DomPDF: evita fotos deformadas y reduce drásticamente el peso del PDF.
     */
    public static function toDomPdfCoverDataUri(?string $absolutePath, int $targetW = 380, int $targetH = 280, int $quality = 76): ?string
    {
        if (empty($absolutePath) || !is_file($absolutePath) || !is_readable($absolutePath)) {
            return null;
        }
        $size = @filesize($absolutePath);
        if (!$size || $size < 16 || !function_exists('imagecreatetruecolor')) {
            return self::toDomPdfDataUri($absolutePath, max($targetW, $targetH), $quality);
        }

        try {
            $ext = strtolower((string) pathinfo($absolutePath, PATHINFO_EXTENSION));
            $src = null;

            if (self::isDngOrTiff($absolutePath, $ext)) {
                $blob = self::extractJpegFromDng($absolutePath);
                if ($blob && strlen($blob) >= 64) {
                    $src = @imagecreatefromstring($blob);
                }
            } else {
                $info = @getimagesize($absolutePath);
                if (!$info || empty($info[0]) || empty($info[1]) || empty($info[2])) {
                    return null;
                }
                $type = $info[2];
                if ($type === IMAGETYPE_JPEG && function_exists('imagecreatefromjpeg')) {
                    $src = @imagecreatefromjpeg($absolutePath);
                } elseif ($type === IMAGETYPE_PNG && function_exists('imagecreatefrompng')) {
                    $src = @imagecreatefrompng($absolutePath);
                } elseif ($type === IMAGETYPE_GIF && function_exists('imagecreatefromgif')) {
                    $src = @imagecreatefromgif($absolutePath);
                } elseif ($type === IMAGETYPE_WEBP && function_exists('imagecreatefromwebp')) {
                    $src = @imagecreatefromwebp($absolutePath);
                } else {
                    $raw = @file_get_contents($absolutePath);
                    if ($raw !== false) {
                        $src = @imagecreatefromstring($raw);
                    }
                }
            }

            if (!$src) {
                return null;
            }

            // Corregir orientación EXIF en fotos verticales de celular
            if (function_exists('exif_read_data') && in_array($ext, ['jpg', 'jpeg'], true)) {
                $exif = @exif_read_data($absolutePath);
                $orient = (int) ($exif['Orientation'] ?? 1);
                if ($orient === 3) {
                    $src = imagerotate($src, 180, 0);
                } elseif ($orient === 6) {
                    $src = imagerotate($src, -90, 0);
                } elseif ($orient === 8) {
                    $src = imagerotate($src, 90, 0);
                }
            }

            $sw = imagesx($src);
            $sh = imagesy($src);
            if ($sw < 2 || $sh < 2) {
                imagedestroy($src);
                return null;
            }

            $srcRatio = $sw / $sh;
            $dstRatio = $targetW / max(1, $targetH);
            if ($srcRatio > $dstRatio) {
                $cropH = $sh;
                $cropW = (int) round($sh * $dstRatio);
                $cropX = (int) round(($sw - $cropW) / 2);
                $cropY = 0;
            } else {
                $cropW = $sw;
                $cropH = (int) round($sw / $dstRatio);
                $cropX = 0;
                $cropY = (int) round(($sh - $cropH) / 2);
            }

            $dst = imagecreatetruecolor($targetW, $targetH);
            $white = imagecolorallocate($dst, 255, 255, 255);
            imagefill($dst, 0, 0, $white);
            imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);

            ob_start();
            imagejpeg($dst, null, $quality);
            $jpegBytes = ob_get_clean();
            imagedestroy($src);
            imagedestroy($dst);

            if (!$jpegBytes || strlen($jpegBytes) < 32) {
                return null;
            }
            return 'data:image/jpeg;base64,' . base64_encode($jpegBytes);
        } catch (\Throwable $e) {
            return self::toDomPdfDataUri($absolutePath, max($targetW, $targetH), $quality);
        }
    }

    /**
     * Limpia emojis de 4 bytes y símbolos no soportados por las fuentes de DomPDF (evita signos "?").
     * También depura atributos HTML basura de Word/editores preservando estructura limpia.
     */
    public static function sanitizeForDomPdf(?string $content, bool $isHtml = false): string
    {
        $text = (string) ($content ?? '');
        if ($text === '') {
            return '';
        }

        // Decodificar entidades numéricas de emojis (ej. &#128205; o &#x1F4CD;)
        $text = preg_replace_callback('/&#x([0-9a-fA-F]+);/', function ($m) {
            $cp = hexdec($m[1]);
            return ($cp >= 0x2600) ? '' : $m[0];
        }, $text);
        $text = preg_replace_callback('/&#([0-9]+);/', function ($m) {
            $cp = (int) $m[1];
            return ($cp >= 9728) ? '' : $m[0];
        }, $text);

        // Eliminar emojis 4-byte UTF-8, dingbats, variation selectors y ZWJ que DomPDF imprime como "?"
        $text = preg_replace('/[\x{10000}-\x{10FFFF}\x{2600}-\x{27BF}\x{FE00}-\x{FE0F}\x{200D}\x{20E3}]/u', '', $text);

        if (!$isHtml) {
            $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = preg_replace('/\s{2,}/u', ' ', $text);
            return trim($text);
        }

        // Conservar etiquetas seguras y eliminar atributos inline de Word/Quill excepto href en <a>
        $text = strip_tags($text, '<p><br><ul><ol><li><strong><b><em><i><u><a><h3><h4><h5>');
        $text = preg_replace_callback('/<([a-zA-Z0-9]+)\b([^>]*)>/', function ($m) {
            $tag = strtolower($m[1]);
            $attrs = $m[2];
            if ($tag === 'a' && preg_match('/href\s*=\s*(["\'])(https?:\/\/[^"\']+|mailto:[^"\']+)\1/i', $attrs, $hm)) {
                return '<a href="' . htmlspecialchars($hm[2], ENT_QUOTES, 'UTF-8') . '">';
            }
            return '<' . $tag . '>';
        }, $text);

        // Limpiar espacios sobrantes al inicio de párrafos/items tras quitar emojis
        $text = preg_replace('/<(p|li|strong|b)>\s*(?:&nbsp;|\s)+/i', '<$1>', $text);
        $text = preg_replace('/<p>\s*(?:&nbsp;|\s|<br\s*\/?>)*<\/p>/i', '', $text);

        return trim($text);
    }
}
