<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

/**
 * Bóveda Central de la Firma Institucional del Gerente General (Fernando Pérez).
 * Fuente única de verdad compartida entre:
 *  - Central de Firmas Electrónicas (/juridica/firmas)
 *  - Centro de Carnets Corporativos (/user/carnets — siempre firma del Gerente en el reverso)
 *  - Módulo de Recibos de Caja (/cashreceipt — siempre firma autorizada del Gerente en Web y PDF)
 */
class CorporateSignatureService
{
    private const CONFIG_FILE = 'cmi_corporate_signature.json';
    private const LEGACY_CARNET_FILE = 'cmi_carnet_config.json';

    public const MANAGER_NAME = 'Fernando Pérez';
    public const MANAGER_TITLE = 'Gerente General y Representante Legal';
    public const COMPANY_NAME = 'CONSULTA MIS INMUEBLES S.A.S.';
    public const COMPANY_NIT = 'NIT 901.575.056-8';

    public static function defaults(): array
    {
        return [
            'signer_name' => self::MANAGER_NAME,
            'signer_title' => self::MANAGER_TITLE,
            'company_name' => self::COMPANY_NAME,
            'nit' => self::COMPANY_NIT,
            'signature_file' => null,
            'signature_hash' => null,
            'updated_at' => null,
            'updated_by' => null,
        ];
    }

    /**
     * Carga la configuración oficial de la firma del Gerente General.
     * Si existe una firma previamente guardada en el módulo de carnets (`cmi_carnet_config.json`),
     * la adopta automáticamente para mantener continuidad total en producción.
     */
    public static function load(): array
    {
        $defaults = self::defaults();
        $path = storage_path('app/' . self::CONFIG_FILE);
        $data = $defaults;

        if (is_file($path)) {
            try {
                $decoded = json_decode((string) @file_get_contents($path), true);
                if (is_array($decoded)) {
                    $data = array_merge($defaults, $decoded);
                }
            } catch (\Throwable $e) {
            }
        }

        // Adoptar automáticamente la firma ya cargada en cmi_carnet_config.json si aún no hay archivo central
        if (empty($data['signature_file'])) {
            $legacyPath = storage_path('app/' . self::LEGACY_CARNET_FILE);
            if (is_file($legacyPath)) {
                try {
                    $legacy = json_decode((string) @file_get_contents($legacyPath), true);
                    if (is_array($legacy) && !empty($legacy['signature_file'])) {
                        $cand = public_path(ltrim((string) $legacy['signature_file'], '/'));
                        if (is_file($cand)) {
                            $data['signature_file'] = ltrim((string) $legacy['signature_file'], '/');
                            $data['signature_hash'] = hash_file('sha256', $cand) ?: null;
                        }
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        // Garantizar que el titular institucional de la firma gerencial sea SIEMPRE Fernando Pérez
        $data['signer_name'] = self::MANAGER_NAME;
        $data['signer_title'] = trim((string) ($data['signer_title'] ?? '')) ?: self::MANAGER_TITLE;
        $data['company_name'] = self::COMPANY_NAME;
        $data['nit'] = self::COMPANY_NIT;

        return $data;
    }

    /**
     * Guarda una nueva firma oficial del Gerente General (archivo subido o trazo dibujado)
     * y la sincroniza automáticamente con Firmas Electrónicas, Carnets y Recibos de Caja.
     */
    public static function save(?UploadedFile $upload = null, ?string $drawnDataUrl = null, bool $clearToDefault = false, ?string $signerTitle = null): array
    {
        $current = self::load();
        $signatureFile = $current['signature_file'] ?? null;

        if ($clearToDefault) {
            $signatureFile = null;
        }

        $sigDir = public_path('images/signatures');
        if (!is_dir($sigDir)) {
            @mkdir($sigDir, 0775, true);
        }

        if ($upload && $upload->isValid()) {
            $ext = strtolower((string) $upload->getClientOriginalExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'dng'], true)) {
                $fname = 'firma-gerente-fernando-perez-' . date('YmdHis') . '.' . $ext;
                $upload->move($sigDir, $fname);
                $signatureFile = 'images/signatures/' . $fname;
            }
        } elseif ($drawnDataUrl && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/i', trim($drawnDataUrl), $m)) {
            $bin = base64_decode($m[2], true);
            if ($bin !== false && strlen($bin) > 200) {
                $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
                $fname = 'firma-gerente-fernando-perez-' . date('YmdHis') . '.' . $ext;
                @file_put_contents($sigDir . DIRECTORY_SEPARATOR . $fname, $bin);
                $signatureFile = 'images/signatures/' . $fname;
            }
        }

        $sigHash = null;
        if (!empty($signatureFile)) {
            $full = public_path(ltrim($signatureFile, '/'));
            if (is_file($full)) {
                $sigHash = hash_file('sha256', $full) ?: null;
            }
        }

        $data = [
            'signer_name' => self::MANAGER_NAME,
            'signer_title' => trim((string) ($signerTitle ?: ($current['signer_title'] ?? self::MANAGER_TITLE))) ?: self::MANAGER_TITLE,
            'company_name' => self::COMPANY_NAME,
            'nit' => self::COMPANY_NIT,
            'signature_file' => $signatureFile,
            'signature_hash' => $sigHash ?: hash('sha256', self::MANAGER_NAME . '|' . self::COMPANY_NIT . '|svg-default'),
            'updated_at' => now()->format('Y-m-d H:i:s'),
            'updated_by' => auth()->check() ? (auth()->user()->fullname ?: auth()->user()->name) : 'Sistema',
        ];

        $dir = storage_path('app');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(
            $dir . DIRECTORY_SEPARATOR . self::CONFIG_FILE,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        // Sincronizar también en cmi_carnet_config.json si existe
        $legacyPath = $dir . DIRECTORY_SEPARATOR . self::LEGACY_CARNET_FILE;
        if (is_file($legacyPath)) {
            try {
                $legacy = json_decode((string) @file_get_contents($legacyPath), true);
                if (is_array($legacy)) {
                    $legacy['signer_name'] = self::MANAGER_NAME;
                    $legacy['signer_title'] = $data['signer_title'];
                    $legacy['signature_file'] = $signatureFile;
                    @file_put_contents(
                        $legacyPath,
                        json_encode($legacy, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                    );
                }
            } catch (\Throwable $e) {
            }
        }

        return $data;
    }

    /**
     * Devuelve el paquete completo listo para renderizar en Firmas, Carnets y Recibos de Caja (Web + PDF).
     */
    public static function payload(): array
    {
        $cfg = self::load();
        return [
            'signer_name' => self::MANAGER_NAME,
            'signer_title' => $cfg['signer_title'] ?: self::MANAGER_TITLE,
            'company_name' => self::COMPANY_NAME,
            'nit' => self::COMPANY_NIT,
            'signature_file' => $cfg['signature_file'],
            'has_custom_file' => !empty($cfg['signature_file']) && is_file(public_path(ltrim((string) $cfg['signature_file'], '/'))),
            'signature_data_uri' => self::signatureDataUri($cfg),
            'signature_hash' => $cfg['signature_hash'] ?: hash('sha256', self::MANAGER_NAME . '|' . self::COMPANY_NIT),
            'updated_at' => $cfg['updated_at'],
            'updated_by' => $cfg['updated_by'],
        ];
    }

    public static function signatureDataUri(?array $cfg = null): string
    {
        $cfg = $cfg ?: self::load();

        if (!empty($cfg['signature_file'])) {
            $full = public_path(ltrim((string) $cfg['signature_file'], '/'));
            if (is_file($full) && is_readable($full)) {
                $enhanced = self::enhanceSignatureImageToPngDataUri($full);
                if ($enhanced !== '') {
                    return $enhanced;
                }
                $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                $mime = ($ext === 'jpg' || $ext === 'jpeg') ? 'image/jpeg' : ($ext === 'webp' ? 'image/webp' : 'image/png');
                $bin = @file_get_contents($full);
                if ($bin) {
                    return 'data:' . $mime . ';base64,' . base64_encode($bin);
                }
            }
        }

        // Firma vectorial caligráfica corporativa gruesa y elegante por defecto
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 66" width="240" height="66">'
            . '<path d="M16 46 C24 14, 42 7, 52 14 C58 18, 34 31, 26 33 C42 31, 56 26, 62 35 C66 42, 54 48, 66 44 C76 40, 80 28, 86 28 C92 28, 84 44, 94 42 C104 40, 112 24, 120 26 C126 28, 118 44, 128 42 C138 40, 148 13, 156 11 C164 9, 150 44, 162 42 C172 40, 178 28, 186 30 C192 32, 188 43, 200 40 C210 38, 218 33, 226 35" '
            . 'fill="none" stroke="#0f172a" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>'
            . '<path d="M22 55 C78 49, 152 49, 220 53" fill="none" stroke="#1b5e20" stroke-width="2.1" stroke-linecap="round" opacity="0.9"/>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Logo largo corporativo en Base64 para PDFs (Recibos de Caja y certificados) sin depender de URLs remotas.
     */
    public static function longLogoDataUri(): string
    {
        $candidates = [
            public_path('images/agencies/long_logo/901575056-8.png'),
            public_path('assets/logo.png'),
        ];
        foreach ($candidates as $file) {
            if (is_file($file) && is_readable($file)) {
                $bin = @file_get_contents($file);
                if ($bin) {
                    return 'data:image/png;base64,' . base64_encode($bin);
                }
            }
        }
        return '';
    }

    /**
     * Recorta márgenes blancos, quita fondo a transparente, oscurece la tinta y engrosa
     * suavemente los trazos (dilatación 3x3) para máxima nitidez en Carnets y Recibos de Caja.
     */
    public static function enhanceSignatureImageToPngDataUri(string $path): string
    {
        if (!function_exists('imagecreatefromstring') || !function_exists('imagecreatetruecolor')) {
            return '';
        }
        $bin = @file_get_contents($path);
        if (!$bin) {
            return '';
        }
        $src = @imagecreatefromstring($bin);
        if (!$src) {
            return '';
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w <= 2 || $h <= 2) {
            imagedestroy($src);
            return '';
        }

        $targetW = min($w, 520);
        $targetH = max(1, (int) round($h * ($targetW / $w)));
        $work = imagecreatetruecolor($targetW, $targetH);
        imagealphablending($work, false);
        imagesavealpha($work, true);
        $clear = imagecolorallocatealpha($work, 255, 255, 255, 127);
        imagefill($work, 0, 0, $clear);
        imagecopyresampled($work, $src, 0, 0, 0, 0, $targetW, $targetH, $w, $h);
        imagedestroy($src);

        $ink = [];
        $minX = $targetW;
        $minY = $targetH;
        $maxX = -1;
        $maxY = -1;

        for ($y = 0; $y < $targetH; $y++) {
            for ($x = 0; $x < $targetW; $x++) {
                $rgba = imagecolorat($work, $x, $y);
                $alpha = ($rgba >> 24) & 0x7F;
                if ($alpha >= 115) {
                    continue;
                }
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;
                $lum = (0.299 * $r) + (0.587 * $g) + (0.114 * $b);
                if ($lum < 228) {
                    $strength = (int) min(255, round((232 - $lum) * (1 - ($alpha / 127.0)) * 1.45));
                    if ($strength > 18) {
                        $ink[$y][$x] = $strength;
                        if ($x < $minX) $minX = $x;
                        if ($x > $maxX) $maxX = $x;
                        if ($y < $minY) $minY = $y;
                        if ($y > $maxY) $maxY = $y;
                    }
                }
            }
        }
        imagedestroy($work);

        if ($maxX < $minX || $maxY < $minY) {
            return '';
        }

        $pad = 6;
        $outW = ($maxX - $minX + 1) + ($pad * 2);
        $outH = ($maxY - $minY + 1) + ($pad * 2);

        $out = imagecreatetruecolor($outW, $outH);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        $trans = imagecolorallocatealpha($out, 255, 255, 255, 127);
        imagefill($out, 0, 0, $trans);

        $dilated = [];
        $offsets = [
            [0, 0, 1.0],
            [-1, 0, 0.92], [1, 0, 0.92], [0, -1, 0.92], [0, 1, 0.92],
            [-1, -1, 0.65], [1, -1, 0.65], [-1, 1, 0.65], [1, 1, 0.65],
            [-2, 0, 0.45], [2, 0, 0.45], [0, -2, 0.45], [0, 2, 0.45],
        ];

        foreach ($ink as $y => $row) {
            foreach ($row as $x => $val) {
                foreach ($offsets as $off) {
                    $nx = ($x - $minX) + $pad + $off[0];
                    $ny = ($y - $minY) + $pad + $off[1];
                    if ($nx < 0 || $ny < 0 || $nx >= $outW || $ny >= $outH) {
                        continue;
                    }
                    $nv = (int) min(255, round($val * $off[2]));
                    if (!isset($dilated[$ny][$nx]) || $nv > $dilated[$ny][$nx]) {
                        $dilated[$ny][$nx] = $nv;
                    }
                }
            }
        }

        foreach ($dilated as $ny => $row) {
            foreach ($row as $nx => $strength) {
                $gdAlpha = max(0, min(127, (int) round(127 - ($strength / 255.0) * 127)));
                $col = imagecolorallocatealpha($out, 15, 23, 42, $gdAlpha);
                imagesetpixel($out, $nx, $ny, $col);
            }
        }

        ob_start();
        imagepng($out, null, 6);
        $pngBin = ob_get_clean();
        imagedestroy($out);

        return $pngBin ? ('data:image/png;base64,' . base64_encode($pngBin)) : '';
    }
}
