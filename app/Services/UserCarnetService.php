<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorPNG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UserCarnetService
{
    private const CONFIG_FILE = 'cmi_carnet_config.json';

    public static function defaults(): array
    {
        return [
            'company_name' => 'CONSULTA MIS INMUEBLES S.A.S.',
            'tagline' => 'TU NUEVO COMIENZO EMPIEZA HOY!',
            'nit' => 'NIT 901.575.056-8',
            'website' => 'www.consultamisinmuebles.com',
            'company_phone' => '+57 320 305 2255',
            'company_email' => 'info@consultamisinmuebles.com',
            'company_address' => 'Cra 3 # 8-39 Edif. El Escorial Of. T6 · Ibagué, Tolima',
            'signer_name' => 'Fernando Pérez',
            'signer_title' => 'Gerente General y Representante Legal',
            'signature_file' => null, // ruta relativa dentro de public/images/carnets/
            'validity_months' => 12,
            'legal_bullet_1' => 'Este carnet es propiedad exclusiva de CONSULTA MIS INMUEBLES S.A.S., de uso personal e intransferible, y acredita al titular para gestiones comerciales, jurídicas y de avalúo autorizadas.',
            'legal_bullet_2' => 'En caso de extravío o retiro, favor devolverlo en Cra 3 # 8-39 Edif. El Escorial Of. T6 (Ibagué, Tolima) o reportarlo al +57 320 305 2255 / info@consultamisinmuebles.com.',
            'legal_bullet_3' => 'El tratamiento de datos se rige por la Ley 1581 de 2012. Verifica la autenticidad escaneando el código QR o en www.consultamisinmuebles.com.',
        ];
    }

    public static function loadConfig(): array
    {
        $defaults = self::defaults();
        $path = storage_path('app/' . self::CONFIG_FILE);
        if (!is_file($path)) {
            return $defaults;
        }
        try {
            $decoded = json_decode((string) @file_get_contents($path), true);
            if (!is_array($decoded)) {
                return $defaults;
            }
            return array_merge($defaults, $decoded);
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public static function saveConfig(array $input, ?UploadedFile $signatureUpload = null, ?string $drawnDataUrl = null, bool $clearSignature = false): array
    {
        $current = self::loadConfig();
        $signatureFile = $current['signature_file'] ?? null;

        if ($clearSignature) {
            $signatureFile = null;
        }

        $sigDir = public_path('images/carnets');
        if (!is_dir($sigDir)) {
            @mkdir($sigDir, 0775, true);
        }

        // Opción 1: Firma subida como archivo (.png, .jpg, .jpeg, .webp, .gif, .dng)
        if ($signatureUpload && $signatureUpload->isValid()) {
            $ext = strtolower((string) $signatureUpload->getClientOriginalExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'dng'], true)) {
                $fname = 'firma-gerente-' . date('YmdHis') . '.' . $ext;
                $signatureUpload->move($sigDir, $fname);
                $signatureFile = 'images/carnets/' . $fname;
            }
        } elseif ($drawnDataUrl && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/i', trim($drawnDataUrl), $m)) {
            // Opción 2: Firma dibujada en canvas
            $bin = base64_decode($m[2], true);
            if ($bin !== false && strlen($bin) > 200) {
                $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
                $fname = 'firma-gerente-' . date('YmdHis') . '.' . $ext;
                @file_put_contents($sigDir . DIRECTORY_SEPARATOR . $fname, $bin);
                $signatureFile = 'images/carnets/' . $fname;
            }
        }

        $validity = (int) ($input['validity_months'] ?? $current['validity_months'] ?? 12);
        $validity = max(1, min(60, $validity));

        $data = [
            'company_name' => trim((string) ($input['company_name'] ?? $current['company_name'])) ?: $current['company_name'],
            'tagline' => trim((string) ($input['tagline'] ?? $current['tagline'])) ?: $current['tagline'],
            'nit' => trim((string) ($input['nit'] ?? $current['nit'])) ?: $current['nit'],
            'website' => trim((string) ($input['website'] ?? $current['website'])) ?: $current['website'],
            'company_phone' => trim((string) ($input['company_phone'] ?? $current['company_phone'])) ?: $current['company_phone'],
            'company_email' => trim((string) ($input['company_email'] ?? $current['company_email'])) ?: $current['company_email'],
            'company_address' => trim((string) ($input['company_address'] ?? $current['company_address'])) ?: $current['company_address'],
            'signer_name' => trim((string) ($input['signer_name'] ?? $current['signer_name'])) ?: $current['signer_name'],
            'signer_title' => trim((string) ($input['signer_title'] ?? $current['signer_title'])) ?: $current['signer_title'],
            'signature_file' => $signatureFile,
            'validity_months' => $validity,
            'legal_bullet_1' => trim((string) ($input['legal_bullet_1'] ?? $current['legal_bullet_1'])) ?: $current['legal_bullet_1'],
            'legal_bullet_2' => trim((string) ($input['legal_bullet_2'] ?? $current['legal_bullet_2'])) ?: $current['legal_bullet_2'],
            'legal_bullet_3' => trim((string) ($input['legal_bullet_3'] ?? $current['legal_bullet_3'])) ?: $current['legal_bullet_3'],
        ];

        $dir = storage_path('app');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(
            $dir . DIRECTORY_SEPARATOR . self::CONFIG_FILE,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );

        return $data;
    }

    /**
     * Construye el paquete completo de datos y recursos embebidos (Base64) para un carnet
     * compatible al 100% con vista web interactiva y generación PDF (DomPDF).
     */
    public static function buildCardData(User $user, ?array $cfg = null, ?array $sharedAssets = null): array
    {
        $cfg = $cfg ?: self::loadConfig();
        $shared = $sharedAssets ?: self::buildSharedAssets($cfg);

        $user->loadMissing(['roles', 'positions', 'specialities', 'typedocument', 'city', 'state']);

        $fullName = trim((string) ($user->fullname ?: trim(($user->name ?? '') . ' ' . ($user->last_name ?? ''))));
        if ($fullName === '') {
            $fullName = 'Colaborador #' . $user->id;
        }

        $positions = $user->positions ? $user->positions->pluck('name')->filter()->values()->all() : [];
        $specialities = $user->specialities ? $user->specialities->pluck('name')->filter()->values()->all() : [];
        $roles = $user->roles ? $user->roles->pluck('name')->filter()->values()->all() : [];

        $primaryTitle = !empty($positions)
            ? $positions[0]
            : (!empty($specialities) ? $specialities[0] : (!empty($roles) ? $roles[0] : 'Asesor Inmobiliario'));

        $secondaryBadge = '';
        if (!empty($roles) && mb_strtolower($roles[0], 'UTF-8') !== mb_strtolower($primaryTitle, 'UTF-8')) {
            $secondaryBadge = $roles[0];
        } elseif (!empty($specialities) && mb_strtolower($specialities[0], 'UTF-8') !== mb_strtolower($primaryTitle, 'UTF-8')) {
            $secondaryBadge = $specialities[0];
        }

        $docPrefix = trim((string) optional($user->typedocument)->prefix) ?: 'C.C.';
        $docNumber = trim((string) ($user->document ?? ''));
        $docDisplay = $docNumber !== '' ? ($docPrefix . ' ' . $docNumber) : ('ID-' . str_pad((string) $user->id, 5, '0', STR_PAD_LEFT));

        $empCode = trim((string) ($user->code ?? ''));
        if ($empCode === '') {
            $empCode = 'CMI-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT);
        }

        // Usar exclusivamente datos CORPORATIVOS en el carnet (nunca celular ni correo particular)
        $rawCorpPhone = trim((string) ($user->phone_two ?? ''));
        $phoneDisplay = $rawCorpPhone !== '' ? self::formatPhone($rawCorpPhone) : $cfg['company_phone'];

        $rawCorpEmail = trim((string) ($user->email_two ?? ''));
        $emailDisplay = $rawCorpEmail !== '' ? $rawCorpEmail : $cfg['company_email'];

        $cityName = trim((string) optional($user->city)->city_name);
        $stateName = trim((string) optional($user->state)->state_name);
        $locationDisplay = $cityName !== ''
            ? ($stateName !== '' ? ($cityName . ', ' . $stateName) : $cityName)
            : 'Ibagué, Tolima';

        $verifyToken = trim((string) ($user->slug ?: $user->id));
        $baseUrl = rtrim((string) config('app.url', 'https://consultamisinmuebles.com'), '/');
        if ($baseUrl === '' || stripos($baseUrl, 'localhost') !== false || stripos($baseUrl, '127.0.0.1') !== false) {
            $baseUrl = 'https://consultamisinmuebles.com';
        }
        $verifyUrl = $baseUrl . '/verificar-carnet/' . rawurlencode($verifyToken);

        $issuedAt = Carbon::now();
        $expiresAt = Carbon::now()->addMonths((int) ($cfg['validity_months'] ?? 12));

        $barcodeValue = preg_replace('/[^A-Za-z0-9\-]/', '', $docNumber !== '' ? $docNumber : $empCode);
        if ($barcodeValue === '') {
            $barcodeValue = 'CMI' . str_pad((string) $user->id, 5, '0', STR_PAD_LEFT);
        }

        return [
            'user' => $user,
            'id' => $user->id,
            'slug' => $verifyToken,
            'active' => $user->active === 'Si' && !$user->deleted_at,
            'fullname' => $fullName,
            'initials' => self::initials($fullName),
            'primary_title' => $primaryTitle,
            'secondary_badge' => $secondaryBadge,
            'roles_list' => $roles,
            'positions_list' => $positions,
            'specialities_list' => $specialities,
            'doc_prefix' => $docPrefix,
            'doc_number' => $docNumber !== '' ? $docNumber : (string) $user->id,
            'doc_display' => $docDisplay,
            'emp_code' => $empCode,
            'phone' => $phoneDisplay,
            'email' => $emailDisplay,
            'website' => $cfg['website'],
            'location' => $locationDisplay,
            'verify_url' => $verifyUrl,
            'issued_date' => $issuedAt->format('d/m/Y'),
            'expire_date' => $expiresAt->format('d/m/Y'),
            'photo_data_uri' => self::makeCircularPhotoDataUri($user, $fullName),
            'qr_data_uri' => self::makeQrDataUri($verifyUrl),
            'barcode_value' => $barcodeValue,
            'barcode_data_uri' => self::makeBarcodeDataUri($barcodeValue),
            'config' => $cfg,
            'assets' => $shared,
        ];
    }

    /**
     * Activos gráficos corporativos compartidos (calculados una sola vez por lote).
     */
    public static function buildSharedAssets(?array $cfg = null): array
    {
        $cfg = $cfg ?: self::loadConfig();

        return [
            'logo_data_uri' => self::logoDataUri(),
            'signature_data_uri' => self::signatureDataUri($cfg),
            'front_header_svg' => self::frontHeaderSvgDataUri(),
            'back_footer_svg' => self::backFooterSvgDataUri(),
        ];
    }

    public static function logoDataUri(): string
    {
        $candidates = [
            public_path('assets/logo.png'),
            public_path('images/agencies/short_logo/901575056-8.png'),
            public_path('assets/frontoffice/img/logo.png'),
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

    public static function signatureDataUri(array $cfg): string
    {
        if (!empty($cfg['signature_file'])) {
            $full = public_path(ltrim((string) $cfg['signature_file'], '/'));
            if (is_file($full) && is_readable($full)) {
                $ext = strtolower(pathinfo($full, PATHINFO_EXTENSION));
                $mime = $ext === 'jpg' || $ext === 'jpeg' ? 'image/jpeg' : ($ext === 'webp' ? 'image/webp' : 'image/png');
                $bin = @file_get_contents($full);
                if ($bin) {
                    return 'data:' . $mime . ';base64,' . base64_encode($bin);
                }
            }
        }

        // Firma vectorial caligráfica corporativa limpia si aún no se sube una imagen de firma
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 62" width="240" height="62">'
            . '<path d="M18 44 C26 14, 42 8, 52 14 C58 18, 34 30, 26 32 C42 30, 56 26, 62 34 C66 40, 54 46, 66 42 C76 38, 80 28, 86 28 C92 28, 84 42, 94 40 C104 38, 112 24, 120 26 C126 28, 118 42, 128 40 C138 38, 148 14, 156 12 C164 10, 150 42, 162 40 C172 38, 178 28, 186 30 C192 32, 188 41, 200 38 C210 36, 218 32, 226 34" '
            . 'fill="none" stroke="#14532d" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>'
            . '<path d="M24 52 C78 46, 152 46, 218 50" fill="none" stroke="#6eb04f" stroke-width="1.4" stroke-linecap="round" opacity="0.85"/>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Encabezado geométrico diagonal verde corporativo (inspirado en la referencia adjunta)
     * en SVG vectorial embebido para nitidez perfecta en Web y DomPDF.
     */
    public static function frontHeaderSvgDataUri(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 540 270" width="540" height="270" preserveAspectRatio="none">'
            // Fondo verde bosque base
            . '<polygon points="0,0 540,0 540,255 270,152 0,255" fill="#14532d"/>'
            // Franja geométrica izquierda verde medio
            . '<polygon points="0,0 245,0 132,190 0,255" fill="#1b5e20"/>'
            // Triángulo diagonal superior izquierdo verde hoja vibrante
            . '<polygon points="0,0 325,0 0,132" fill="#4d7c3f" opacity="0.92"/>'
            // Triángulo diagonal derecho verde esmeralda brillante
            . '<polygon points="245,0 540,0 540,165 372,185" fill="#2e7d32" opacity="0.88"/>'
            // Acento geométrico derecho verde lima corporativo
            . '<polygon points="390,0 540,0 540,255 322,172" fill="#6eb04f" opacity="0.86"/>'
            // Destello sutil superior izquierdo lima claro
            . '<polygon points="0,128 195,112 0,248" fill="#8bc34a" opacity="0.48"/>'
            // Línea dorada corporativa superior
            . '<rect x="0" y="0" width="540" height="7" fill="#d4a62a"/>'
            // Filete fino verde lima sobre la V inferior
            . '<polyline points="0,254 270,151 540,254" fill="none" stroke="#a3d95c" stroke-width="4"/>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Pie geométrico diagonal invertido verde corporativo para el reverso del carnet.
     */
    public static function backFooterSvgDataUri(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 540 190" width="540" height="190" preserveAspectRatio="none">'
            . '<polygon points="0,12 270,104 540,12 540,190 0,190" fill="#14532d"/>'
            . '<polygon points="0,12 210,82 88,190 0,190" fill="#4d7c3f" opacity="0.92"/>'
            . '<polygon points="318,86 540,12 540,190 230,190" fill="#2e7d32" opacity="0.88"/>'
            . '<polygon points="410,55 540,12 540,145" fill="#6eb04f" opacity="0.88"/>'
            . '<polygon points="0,125 270,104 540,190 0,190" fill="#0d3b1e" opacity="0.58"/>'
            . '<polyline points="0,13 270,105 540,13" fill="none" stroke="#a3d95c" stroke-width="4"/>'
            . '<rect x="0" y="183" width="540" height="7" fill="#d4a62a"/>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Genera QR vectorial en SVG Base64 (no requiere Imagick, nitidez perfecta en Web y DomPDF).
     */
    public static function makeQrDataUri(string $content): string
    {
        try {
            $svg = (string) QrCode::format('svg')
                ->size(220)
                ->margin(1)
                ->color(15, 23, 42)
                ->backgroundColor(255, 255, 255)
                ->errorCorrection('M')
                ->generate($content);

            // Limpiar declaración XML si viene incluida para embebido limpio
            $svg = preg_replace('/<\?xml[^>]*\?>\s*/i', '', $svg);
            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Genera Código de Barras Code 128 en PNG Base64 vía Picqer + GD (nitidez perfecta en DomPDF).
     */
    public static function makeBarcodeDataUri(string $value): string
    {
        try {
            $gen = new BarcodeGeneratorPNG();
            $png = $gen->getBarcode($value, $gen::TYPE_CODE_128, 2, 46, [15, 23, 42]);
            return 'data:image/png;base64,' . base64_encode($png);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Recorta la foto del usuario en cuadrado y la enmascara en círculo perfecto con aro corporativo
     * mediante PHP GD para evitar deformaciones en DomPDF. Si no hay foto, genera avatar con iniciales.
     */
    public static function makeCircularPhotoDataUri(User $user, string $fullName): string
    {
        $photoPath = null;
        if (!empty($user->photo)) {
            $candidate = public_path('images/users/photos/' . ltrim((string) $user->photo, '/'));
            if (is_file($candidate) && is_readable($candidate) && strtolower((string) $user->photo) !== 'photo_default.jpg') {
                $photoPath = $candidate;
            }
        }

        if ($photoPath && function_exists('imagecreatetruecolor')) {
            $bin = @file_get_contents($photoPath);
            $src = $bin ? @imagecreatefromstring($bin) : false;
            if ($src) {
                $w = imagesx($src);
                $h = imagesy($src);
                $side = min($w, $h);
                $srcX = (int) floor(($w - $side) / 2);
                // Sesgo suave hacia arriba para no cortar cabezas en retratos verticales
                $srcY = $h > $w ? (int) floor(($h - $side) * 0.22) : (int) floor(($h - $side) / 2);

                $size = 240;
                $square = imagecreatetruecolor($size, $size);
                imagealphablending($square, true);
                imagesavealpha($square, true);
                $whiteBg = imagecolorallocate($square, 255, 255, 255);
                imagefill($square, 0, 0, $whiteBg);
                imagecopyresampled($square, $src, 0, 0, $srcX, $srcY, $size, $size, $side, $side);
                imagedestroy($src);

                // Máscara circular real con fondo transparente (compatible 100% con DomPDF)
                $circle = imagecreatetruecolor($size, $size);
                imagealphablending($circle, false);
                imagesavealpha($circle, true);
                $transparent = imagecolorallocatealpha($circle, 0, 0, 0, 127);
                imagefill($circle, 0, 0, $transparent);

                $r = $size / 2.0;
                $rSq = ($r - 1.5) * ($r - 1.5);
                for ($y = 0; $y < $size; $y++) {
                    $dy = $y + 0.5 - $r;
                    for ($x = 0; $x < $size; $x++) {
                        $dx = $x + 0.5 - $r;
                        if (($dx * $dx + $dy * $dy) <= $rSq) {
                            $rgb = imagecolorat($square, $x, $y);
                            imagesetpixel($circle, $x, $y, $rgb);
                        }
                    }
                }
                imagedestroy($square);

                ob_start();
                imagepng($circle, null, 6);
                $pngBin = ob_get_clean();
                imagedestroy($circle);

                if ($pngBin) {
                    return 'data:image/png;base64,' . base64_encode($pngBin);
                }
            }
        }

        // Avatar vectorial circular corporativo con iniciales si el usuario no tiene fotografía
        $ini = htmlspecialchars(self::initials($fullName), ENT_QUOTES, 'UTF-8');
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" width="240" height="240">'
            . '<defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">'
            . '<stop offset="0%" stop-color="#14532d"/><stop offset="100%" stop-color="#6eb04f"/></linearGradient></defs>'
            . '<circle cx="120" cy="120" r="118" fill="url(#g)"/>'
            . '<text x="120" y="142" text-anchor="middle" font-family="DejaVu Sans, Arial, sans-serif" font-size="82" font-weight="700" fill="#ffffff">' . $ini . '</text>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $a = mb_substr($parts[0] ?? 'C', 0, 1, 'UTF-8');
        $b = mb_substr($parts[1] ?? ($parts[0] ?? 'M'), 0, 1, 'UTF-8');
        if (count($parts) === 1) {
            $b = mb_substr($parts[0] ?? 'CM', 1, 1, 'UTF-8');
        }
        return mb_strtoupper(trim($a . $b) ?: 'CM', 'UTF-8');
    }

    private static function formatPhone(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw);
        if (strlen($digits) === 10 && strpos($digits, '3') === 0) {
            return '+57 ' . substr($digits, 0, 3) . ' ' . substr($digits, 3, 3) . ' ' . substr($digits, 6, 4);
        }
        if (strlen($digits) === 12 && strpos($digits, '57') === 0) {
            return '+57 ' . substr($digits, 2, 3) . ' ' . substr($digits, 5, 3) . ' ' . substr($digits, 8, 4);
        }
        return $raw;
    }
}
