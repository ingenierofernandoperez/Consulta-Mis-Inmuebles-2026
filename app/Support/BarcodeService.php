<?php

namespace App\Support;

use App\Models\Agency;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Property;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Picqer\Barcode\BarcodeGeneratorSVG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Servicio centralizado de generación, saneamiento y auto-reparación de Códigos de Barras (Code 128)
 * y Códigos QR para Usuarios, Inmuebles, Enseres, Servicios, Inventarios y Agencias.
 *
 * Garantías:
 * - Barras 1:1 nítidas sin reescalado borroso (nunca usa Intervention resize sobre barras 1D).
 * - Zona silenciosa blanca (quiet zone) obligatoria para lectura con escáner láser y celular.
 * - Etiqueta legible humana opcional centrada debajo de las barras.
 * - Auto-reparación transparente si un registro tiene un archivo 404 o un código legado ilegible (>900px / con espacios).
 * - Respaldo Data URI (PNG base64 o SVG base64) para 0 imágenes rotas tanto en Web como en DomPDF.
 */
class BarcodeService
{
    /**
     * Limpia un valor para codificación Code 128 compacta y 100% escaneable.
     */
    public static function sanitizeCode(string $raw, string $fallback = 'CMI00001'): string
    {
        $clean = strtoupper(trim($raw));
        $clean = preg_replace('/[^A-Z0-9\-\.]/', '', $clean) ?? '';
        $clean = trim($clean, '-.');
        if ($clean === '') {
            $clean = strtoupper(preg_replace('/[^A-Z0-9\-]/', '', $fallback) ?: 'CMI00001');
        }
        if (strlen($clean) > 28) {
            $clean = substr($clean, 0, 28);
        }
        return $clean;
    }

    /**
     * Detecta si un archivo de código de barras guardado es inexistente, corrupto o un legado ilegible
     * (por ejemplo, nombres con espacios, >52 caracteres o tiras antiguas de 1500x30 px).
     */
    public static function isBrokenOrLegacy(?string $filename, string $relativeDir): bool
    {
        $name = trim((string) $filename);
        if ($name === '' || strlen($name) > 56 || preg_match('/\s/', $name)) {
            return true;
        }

        $fullPath = public_path(trim($relativeDir, '/') . '/' . ltrim($name, '/'));
        if (!is_file($fullPath) || !is_readable($fullPath)) {
            return true;
        }

        $size = @filesize($fullPath);
        if (!$size || $size < 120) {
            return true;
        }

        $info = @getimagesize($fullPath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return true;
        }

        // Los códigos legados codificaban slugs/fechas completos generando imágenes >900px x 30px
        if ($info[0] > 900 || $info[1] < 36) {
            return true;
        }

        return false;
    }

    /**
     * Renderiza bytes PNG nítidos 1:1 con zona silenciosa blanca (quiet zone) y etiqueta opcional.
     */
    public static function renderPngBytes(
        string $value,
        int $widthFactor = 2,
        int $barHeight = 56,
        bool $withLabel = true,
        int $padX = 16,
        int $padY = 10
    ): string {
        $code = self::sanitizeCode($value);

        try {
            $gen = new BarcodeGeneratorPNG();
            $rawBars = $gen->getBarcode($code, $gen::TYPE_CODE_128, $widthFactor, $barHeight, [15, 23, 42]);
        } catch (\Throwable $e) {
            Log::warning('BarcodeService PNG generation failed: ' . $e->getMessage(), ['code' => $code]);
            return '';
        }

        if (!function_exists('imagecreatefromstring') || !function_exists('imagecreatetruecolor')) {
            return $rawBars;
        }

        $src = @imagecreatefromstring($rawBars);
        if (!$src) {
            return $rawBars;
        }

        $barsW = imagesx($src);
        $barsH = imagesy($src);

        $font = 4; // Fuente bitmap GD nítida (~8x16px)
        $labelSpace = $withLabel ? (imagefontheight($font) + 8) : 0;
        $labelW = $withLabel ? (strlen($code) * imagefontwidth($font)) : 0;

        $contentW = max($barsW, $labelW);
        $canvasW = $contentW + ($padX * 2);
        $canvasH = $barsH + ($padY * 2) + $labelSpace;

        $canvas = imagecreatetruecolor($canvasW, $canvasH);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        $ink = imagecolorallocate($canvas, 15, 23, 42);
        imagefill($canvas, 0, 0, $white);

        $barsX = (int) floor(($canvasW - $barsW) / 2);
        imagecopy($canvas, $src, $barsX, $padY, 0, 0, $barsW, $barsH);

        if ($withLabel) {
            $textX = (int) floor(($canvasW - $labelW) / 2);
            $textY = $padY + $barsH + 5;
            imagestring($canvas, $font, $textX, $textY, $code, $ink);
        }

        ob_start();
        imagepng($canvas, null, 6);
        $out = (string) ob_get_clean();

        imagedestroy($src);
        imagedestroy($canvas);

        return $out !== '' ? $out : $rawBars;
    }

    /**
     * Genera SVG limpio con quiet zone blanca (100% vectorial, cero dependencias GD/Imagick).
     */
    public static function renderSvg(string $value, int $widthFactor = 2, int $barHeight = 52, bool $withLabel = true): string
    {
        $code = self::sanitizeCode($value);
        try {
            $gen = new BarcodeGeneratorSVG();
            $rawSvg = $gen->getBarcode($code, $gen::TYPE_CODE_128, $widthFactor, $barHeight, '#0f172a', false);
            $rawSvg = preg_replace('/<\?xml[^>]*\?>\s*/i', '', $rawSvg);

            $w = 240;
            $h = $barHeight;
            if (preg_match('/width="([0-9\.]+)"/i', $rawSvg, $wm)) {
                $w = (int) ceil((float) $wm[1]);
            }
            if (preg_match('/height="([0-9\.]+)"/i', $rawSvg, $hm)) {
                $h = (int) ceil((float) $hm[1]);
            }

            $inner = preg_replace('/^<svg[^>]*>|<\/svg>$/i', '', trim($rawSvg));
            $padX = 14;
            $padY = 8;
            $labelH = $withLabel ? 18 : 0;
            $totalW = $w + ($padX * 2);
            $totalH = $h + ($padY * 2) + $labelH;

            $labelSvg = $withLabel
                ? '<text x="' . ($totalW / 2) . '" y="' . ($padY + $h + 13) . '" text-anchor="middle" font-family="monospace,DejaVu Sans,Arial" font-size="11" font-weight="bold" fill="#0f172a" letter-spacing="1.2">' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '</text>'
                : '';

            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $totalW . ' ' . $totalH . '" width="' . $totalW . '" height="' . $totalH . '">'
                . '<rect width="100%" height="100%" fill="#ffffff"/>'
                . '<g transform="translate(' . $padX . ',' . $padY . ')">' . $inner . '</g>'
                . $labelSvg
                . '</svg>';
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Genera Data URI lista para <img src="..."> en Web y DomPDF (PNG nítido con respaldo SVG).
     */
    public static function toDataUri(
        string $value,
        int $widthFactor = 2,
        int $barHeight = 52,
        bool $withLabel = true,
        int $padX = 14,
        int $padY = 8
    ): string {
        $png = self::renderPngBytes($value, $widthFactor, $barHeight, $withLabel, $padX, $padY);
        if ($png !== '') {
            return 'data:image/png;base64,' . base64_encode($png);
        }

        $svg = self::renderSvg($value, $widthFactor, $barHeight, $withLabel);
        if ($svg !== '') {
            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        }

        return '';
    }

    /**
     * Genera un Código QR en SVG Data URI (nunca requiere Imagick; funciona en Web y DomPDF).
     */
    public static function makeQrDataUri(string $content, int $size = 180): string
    {
        try {
            $svg = (string) QrCode::format('svg')
                ->size($size)
                ->margin(1)
                ->errorCorrection('M')
                ->color(15, 23, 42)
                ->backgroundColor(255, 255, 255)
                ->generate($content);

            $svg = preg_replace('/<\?xml[^>]*\?>\s*/i', '', $svg);
            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Guarda el archivo PNG de código de barras en disco de forma segura.
     */
    public static function savePngFile(
        string $value,
        string $relativeDir,
        string $filename,
        int $widthFactor = 2,
        int $barHeight = 58,
        bool $withLabel = true
    ): ?string {
        $dir = public_path(trim($relativeDir, '/'));
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $png = self::renderPngBytes($value, $widthFactor, $barHeight, $withLabel, 16, 10);
        if ($png === '') {
            return null;
        }

        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
        $written = @file_put_contents($fullPath, $png);
        if ($written === false || $written < 100) {
            return null;
        }

        return $filename;
    }

    /**
     * Guarda un archivo QR (intenta PNG si existe Imagick; si no, guarda SVG limpio sin lanzar fallo).
     */
    public static function saveQrFile(string $url, string $relativeDir, string $baseName, int $size = 220): ?string
    {
        $dir = public_path(trim($relativeDir, '/'));
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        // Intentar PNG primero si Imagick está disponible
        if (extension_loaded('imagick')) {
            try {
                $pngFile = $baseName . '.png';
                QrCode::size($size)->format('png')->margin(1)->generate($url, $dir . DIRECTORY_SEPARATOR . $pngFile);
                if (is_file($dir . DIRECTORY_SEPARATOR . $pngFile) && filesize($dir . DIRECTORY_SEPARATOR . $pngFile) > 100) {
                    return $pngFile;
                }
            } catch (\Throwable $e) {
                // Caer limpiamente a SVG
            }
        }

        try {
            $svgFile = $baseName . '.svg';
            $svg = (string) QrCode::format('svg')->size($size)->margin(1)->errorCorrection('M')->generate($url);
            if ($svg !== '' && @file_put_contents($dir . DIRECTORY_SEPARATOR . $svgFile, $svg) !== false) {
                return $svgFile;
            }
        } catch (\Throwable $e) {
            Log::warning('BarcodeService QR save failed: ' . $e->getMessage());
        }

        return null;
    }

    // =========================================================================
    // RESOLVERS & GENERATORS POR MÓDULO (CON AUTO-REPARACIÓN TRANSPARENTE)
    // =========================================================================

    public static function userBarcodeValue(User $user): string
    {
        $doc = trim((string) ($user->document ?? ''));
        $code = trim((string) ($user->code ?? ''));
        $raw = $doc !== '' ? $doc : ($code !== '' ? $code : ('CMI-U-' . str_pad((string) $user->id, 5, '0', STR_PAD_LEFT)));
        return self::sanitizeCode($raw, 'CMI-U-' . $user->id);
    }

    public static function generateForUser(User $user, bool $persistDb = false): array
    {
        $relDir = 'images/users/barcodes';
        $code = self::userBarcodeValue($user);
        $filename = 'barcode-user-' . $user->id . '-' . strtolower($code) . '.png';
        $oldFile = trim((string) ($user->barcode ?? ''));

        $saved = self::savePngFile($code, $relDir, $filename, 2, 56, true);
        if ($saved) {
            if ($oldFile !== '' && $oldFile !== $saved) {
                $oldPath = public_path($relDir . '/' . $oldFile);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $user->barcode = $saved;
            if ($persistDb && $user->exists) {
                try {
                    DB::table('users')->where('id', $user->id)->update(['barcode' => $saved]);
                } catch (\Throwable $e) {
                }
            }
        }

        return self::buildPayload($code, $relDir, $saved ?: $oldFile);
    }

    public static function resolveForUser(?User $user): array
    {
        if (!$user || !$user->exists) {
            return ['code' => '', 'filename' => '', 'url' => '', 'data_uri' => '', 'src' => ''];
        }
        $relDir = 'images/users/barcodes';
        $code = self::userBarcodeValue($user);
        $expected = 'barcode-user-' . $user->id . '-' . strtolower($code) . '.png';

        if (self::isBrokenOrLegacy($user->barcode, $relDir) || $user->barcode !== $expected) {
            return self::generateForUser($user, true);
        }

        return self::buildPayload($code, $relDir, $user->barcode);
    }

    public static function propertyBarcodeValue(Property $property): string
    {
        $safeCode = preg_replace('/[^A-Za-z0-9\-]/', '', (string) ($property->code ?? ''));
        $raw = $safeCode !== '' ? ('CMI-' . $safeCode) : ('CMI-' . str_pad((string) $property->id, 5, '0', STR_PAD_LEFT));
        return self::sanitizeCode($raw, 'CMI-' . $property->id);
    }

    public static function generateForProperty(Property $property, bool $persistDb = false): array
    {
        $relDir = 'properties/codes/barcodes';
        $code = self::propertyBarcodeValue($property);
        $safeSlug = strtolower(preg_replace('/[^A-Za-z0-9\-]/', '', (string) ($property->code ?: $property->id)));
        $filename = 'barcode-' . $safeSlug . '.png';
        $oldFile = trim((string) ($property->barcode ?? ''));

        $saved = self::savePngFile($code, $relDir, $filename, 2, 60, true);
        if ($saved) {
            if ($oldFile !== '' && $oldFile !== $saved) {
                $oldPath = public_path($relDir . '/' . $oldFile);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $property->barcode = $saved;
            if ($persistDb && $property->exists) {
                try {
                    DB::table('properties')->where('id', $property->id)->update(['barcode' => $saved]);
                } catch (\Throwable $e) {
                }
            }
        }

        return self::buildPayload($code, $relDir, $saved ?: $oldFile);
    }

    public static function resolveForProperty(?Property $property): array
    {
        if (!$property || !$property->exists) {
            return ['code' => '', 'filename' => '', 'url' => '', 'data_uri' => '', 'src' => ''];
        }
        $relDir = 'properties/codes/barcodes';
        $code = self::propertyBarcodeValue($property);
        $safeSlug = strtolower(preg_replace('/[^A-Za-z0-9\-]/', '', (string) ($property->code ?: $property->id)));
        $expected = 'barcode-' . $safeSlug . '.png';

        if (self::isBrokenOrLegacy($property->barcode, $relDir) || $property->barcode !== $expected) {
            return self::generateForProperty($property, true);
        }

        return self::buildPayload($code, $relDir, $property->barcode);
    }

    public static function productBarcodeValue(Product $product): string
    {
        $raw = trim((string) ($product->code ?? ''));
        if ($raw === '') {
            $raw = 'CMI-PRD-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);
        }
        return self::sanitizeCode($raw, 'CMI-PRD-' . $product->id);
    }

    public static function generateForProduct(Product $product, bool $persistDb = false): array
    {
        $relDir = 'images/products/image/barcode';
        $code = self::productBarcodeValue($product);
        $filename = 'barcode-prd-' . $product->id . '.png';

        $saved = self::savePngFile($code, $relDir, $filename, 2, 58, true);
        if ($saved) {
            $product->barcode = $saved;
            if ($persistDb && $product->exists) {
                try {
                    DB::table('products')->where('id', $product->id)->update(['barcode' => $saved]);
                } catch (\Throwable $e) {
                }
            }
        }

        return self::buildPayload($code, $relDir, $saved ?: (string) ($product->barcode ?? ''));
    }

    public static function resolveForProduct(?Product $product): array
    {
        if (!$product || !$product->exists) {
            return ['code' => '', 'filename' => '', 'url' => '', 'data_uri' => '', 'src' => ''];
        }
        $relDir = 'images/products/image/barcode';
        $code = self::productBarcodeValue($product);
        if (self::isBrokenOrLegacy($product->barcode, $relDir)) {
            return self::generateForProduct($product, true);
        }
        return self::buildPayload($code, $relDir, $product->barcode);
    }

    public static function serviceBarcodeValue(Service $service): string
    {
        $raw = trim((string) ($service->code ?? ''));
        if ($raw === '') {
            $raw = 'CMI-SRV-' . str_pad((string) $service->id, 4, '0', STR_PAD_LEFT);
        }
        return self::sanitizeCode($raw, 'CMI-SRV-' . $service->id);
    }

    public static function generateForService(Service $service, bool $persistDb = false): array
    {
        $relDir = 'images/services/barcodes';
        $code = self::serviceBarcodeValue($service);
        $filename = 'barcode-srv-' . $service->id . '.png';

        $saved = self::savePngFile($code, $relDir, $filename, 2, 56, true);
        if ($saved) {
            $service->barcode = $saved;
            if ($persistDb && $service->exists) {
                try {
                    DB::table('services')->where('id', $service->id)->update(['barcode' => $saved]);
                } catch (\Throwable $e) {
                }
            }
        }

        return self::buildPayload($code, $relDir, $saved ?: (string) ($service->barcode ?? ''));
    }

    public static function resolveForService(?Service $service): array
    {
        if (!$service || !$service->exists) {
            return ['code' => '', 'filename' => '', 'url' => '', 'data_uri' => '', 'src' => ''];
        }
        $relDir = 'images/services/barcodes';
        $code = self::serviceBarcodeValue($service);
        if (self::isBrokenOrLegacy($service->barcode, $relDir)) {
            return self::generateForService($service, true);
        }
        return self::buildPayload($code, $relDir, $service->barcode);
    }

    public static function inventoryBarcodeValue(Inventory $inventory): string
    {
        $raw = trim((string) ($inventory->code ?? ''));
        if ($raw === '') {
            $raw = 'INV-' . str_pad((string) $inventory->id, 5, '0', STR_PAD_LEFT);
        }
        return self::sanitizeCode($raw, 'INV-' . $inventory->id);
    }

    public static function generateForInventory(Inventory $inventory, bool $persistDb = false): array
    {
        $relDir = 'images/inventories/barcodes';
        $code = self::inventoryBarcodeValue($inventory);
        $filename = 'barcode-inv-' . $inventory->id . '.png';

        $saved = self::savePngFile($code, $relDir, $filename, 2, 56, true);
        if ($saved) {
            $inventory->barcode = $saved;
            if ($persistDb && $inventory->exists) {
                try {
                    DB::table('inventories')->where('id', $inventory->id)->update(['barcode' => $saved]);
                } catch (\Throwable $e) {
                }
            }
        }

        return self::buildPayload($code, $relDir, $saved ?: (string) ($inventory->barcode ?? ''));
    }

    public static function resolveForInventory(?Inventory $inventory): array
    {
        if (!$inventory || !$inventory->exists) {
            return ['code' => '', 'filename' => '', 'url' => '', 'data_uri' => '', 'src' => ''];
        }
        $relDir = 'images/inventories/barcodes';
        $code = self::inventoryBarcodeValue($inventory);
        if (self::isBrokenOrLegacy($inventory->barcode, $relDir)) {
            return self::generateForInventory($inventory, true);
        }
        return self::buildPayload($code, $relDir, $inventory->barcode);
    }

    public static function agencyBarcodeValue(Agency $agency): string
    {
        $nit = preg_replace('/[^0-9A-Za-z]/', '', (string) ($agency->nit ?? ''));
        $raw = $nit !== '' ? ('CMI-AGN-' . $nit) : ('CMI-AGN-' . str_pad((string) $agency->id, 4, '0', STR_PAD_LEFT));
        return self::sanitizeCode($raw, 'CMI-AGN-' . $agency->id);
    }

    public static function resolveForAgency(?Agency $agency): array
    {
        if (!$agency || !$agency->exists) {
            return ['code' => '', 'filename' => '', 'url' => '', 'data_uri' => '', 'src' => ''];
        }
        $relDir = 'images/agencies/barcodes';
        $code = self::agencyBarcodeValue($agency);
        $filename = 'barcode-agn-' . $agency->id . '.png';
        if (self::isBrokenOrLegacy($filename, $relDir)) {
            self::savePngFile($code, $relDir, $filename, 2, 56, true);
        }
        return self::buildPayload($code, $relDir, $filename);
    }

    /**
     * Regenera en lote todos los códigos de barras (y limpia archivos legados) en toda la plataforma.
     */
    public static function regenerateAll(): array
    {
        $stats = [
            'users' => 0,
            'properties' => 0,
            'products' => 0,
            'services' => 0,
            'inventories' => 0,
            'agencies' => 0,
        ];

        try {
            User::withTrashed()->chunk(100, function ($rows) use (&$stats) {
                foreach ($rows as $row) {
                    $res = self::generateForUser($row, true);
                    if (!empty($res['filename'])) $stats['users']++;
                }
            });
        } catch (\Throwable $e) {
            Log::warning('BarcodeService regenerate users: ' . $e->getMessage());
        }

        try {
            Property::withTrashed()->chunk(100, function ($rows) use (&$stats) {
                foreach ($rows as $row) {
                    $res = self::generateForProperty($row, true);
                    if (!empty($res['filename'])) $stats['properties']++;
                }
            });
        } catch (\Throwable $e) {
            Log::warning('BarcodeService regenerate properties: ' . $e->getMessage());
        }

        try {
            Product::withTrashed()->chunk(100, function ($rows) use (&$stats) {
                foreach ($rows as $row) {
                    $res = self::generateForProduct($row, true);
                    if (!empty($res['filename'])) $stats['products']++;
                }
            });
        } catch (\Throwable $e) {
            Log::warning('BarcodeService regenerate products: ' . $e->getMessage());
        }

        try {
            Service::withTrashed()->chunk(100, function ($rows) use (&$stats) {
                foreach ($rows as $row) {
                    $res = self::generateForService($row, true);
                    if (!empty($res['filename'])) $stats['services']++;
                }
            });
        } catch (\Throwable $e) {
            Log::warning('BarcodeService regenerate services: ' . $e->getMessage());
        }

        try {
            Inventory::withTrashed()->chunk(100, function ($rows) use (&$stats) {
                foreach ($rows as $row) {
                    $res = self::generateForInventory($row, true);
                    if (!empty($res['filename'])) $stats['inventories']++;
                }
            });
        } catch (\Throwable $e) {
            Log::warning('BarcodeService regenerate inventories: ' . $e->getMessage());
        }

        try {
            Agency::withTrashed()->chunk(50, function ($rows) use (&$stats) {
                foreach ($rows as $row) {
                    $res = self::resolveForAgency($row);
                    if (!empty($res['filename'])) $stats['agencies']++;
                }
            });
        } catch (\Throwable $e) {
            Log::warning('BarcodeService regenerate agencies: ' . $e->getMessage());
        }

        return $stats;
    }

    protected static function buildPayload(string $code, string $relativeDir, ?string $filename): array
    {
        $cleanName = trim((string) $filename);
        $relPath = trim($relativeDir, '/') . '/' . ltrim($cleanName, '/');
        $exists = $cleanName !== '' && is_file(public_path($relPath));
        $url = $exists ? (asset($relPath) . '?v=' . @filemtime(public_path($relPath))) : '';
        $dataUri = $exists ? '' : self::toDataUri($code, 2, 56, true);

        return [
            'code' => $code,
            'filename' => $cleanName,
            'relative_path' => $exists ? $relPath : '',
            'url' => $url,
            'data_uri' => $dataUri,
            'src' => $url !== '' ? $url : $dataUri,
        ];
    }
}
