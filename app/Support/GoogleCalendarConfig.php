<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class GoogleCalendarConfig
{
    private const STORAGE_FILE = 'cmi_google_calendar.json';

    public static function defaults(): array
    {
        return [
            'primary_calendar_id' => 'consultamisinmuebles@gmail.com',
            'appraisal_calendar_id' => AppraisalContact::EMAIL,
            'include_appraisal_in_embed' => true,
            'custom_embed_url' => '',
            'ics_url' => trim((string) env('GOOGLE_CALENDAR_ICS_URL', '')),
            'default_mode' => 'MONTH', // MONTH, WEEK, AGENDA
            'timezone' => 'America/Bogota',
            'updated_at' => null,
        ];
    }

    public static function load(): array
    {
        $defaults = self::defaults();
        $path = storage_path('app/' . self::STORAGE_FILE);

        if (!is_file($path)) {
            return $defaults;
        }

        try {
            $raw = @file_get_contents($path);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (!is_array($decoded)) {
                return $defaults;
            }
            $merged = array_merge($defaults, $decoded);
            if (empty($merged['ics_url'])) {
                $merged['ics_url'] = trim((string) env('GOOGLE_CALENDAR_ICS_URL', ''));
            }
            return $merged;
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public static function save(array $input): array
    {
        $current = self::load();

        $primaryId = trim((string) ($input['primary_calendar_id'] ?? $current['primary_calendar_id']));
        $appraisalId = trim((string) ($input['appraisal_calendar_id'] ?? $current['appraisal_calendar_id']));
        $includeAppraisal = isset($input['include_appraisal_in_embed'])
            ? filter_var($input['include_appraisal_in_embed'], FILTER_VALIDATE_BOOLEAN)
            : (bool) $current['include_appraisal_in_embed'];

        $customEmbed = self::sanitizeEmbedInput((string) ($input['custom_embed_url'] ?? ''));
        $icsUrl = trim((string) ($input['ics_url'] ?? ''));
        if ($icsUrl !== '' && !filter_var($icsUrl, FILTER_VALIDATE_URL)) {
            $icsUrl = '';
        }

        $mode = strtoupper(trim((string) ($input['default_mode'] ?? $current['default_mode'])));
        if (!in_array($mode, ['MONTH', 'WEEK', 'AGENDA'], true)) {
            $mode = 'MONTH';
        }

        $data = [
            'primary_calendar_id' => $primaryId !== '' ? $primaryId : 'consultamisinmuebles@gmail.com',
            'appraisal_calendar_id' => $appraisalId,
            'include_appraisal_in_embed' => $includeAppraisal,
            'custom_embed_url' => $customEmbed,
            'ics_url' => $icsUrl,
            'default_mode' => $mode,
            'timezone' => 'America/Bogota',
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $dir = storage_path('app');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($dir . DIRECTORY_SEPARATOR . self::STORAGE_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        try {
            Cache::forget('cmi_gcal_ics_feed');
        } catch (\Throwable $e) {
            // no-op
        }

        return $data;
    }

    /**
     * Extrae la URL de embed incluso si el usuario pegó la etiqueta <iframe> completa de Google Calendar.
     */
    public static function sanitizeEmbedInput(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return '';
        }
        if (preg_match('/src=["\'](https:\/\/calendar\.google\.com\/calendar\/embed[^"\']+)["\']/i', $raw, $m)) {
            return html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        if (preg_match('/^https:\/\/calendar\.google\.com\/calendar\/embed/i', $raw)) {
            return html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        return '';
    }

    /**
     * Construye la URL oficial embebible de Google Calendar según vista (MONTH/WEEK/AGENDA) y alcance (all/agency/appraisal).
     */
    public static function buildEmbedUrl(?string $mode = null, string $scope = 'all'): string
    {
        $cfg = self::load();
        $useMode = strtoupper(trim((string) ($mode ?: $cfg['default_mode'])));
        if (!in_array($useMode, ['MONTH', 'WEEK', 'AGENDA'], true)) {
            $useMode = 'MONTH';
        }

        if ($scope === 'all' && !empty($cfg['custom_embed_url'])) {
            $url = $cfg['custom_embed_url'];
            if (preg_match('/([?&])mode=[^&]+/i', $url)) {
                return (string) preg_replace('/([?&])mode=[^&]+/i', '$1mode=' . $useMode, $url);
            }
            return $url . (strpos($url, '?') !== false ? '&' : '?') . 'mode=' . $useMode;
        }

        $parts = [];
        $primary = trim((string) ($cfg['primary_calendar_id'] ?: 'consultamisinmuebles@gmail.com'));
        $appraisal = trim((string) ($cfg['appraisal_calendar_id'] ?? ''));

        if ($scope === 'appraisal' && $appraisal !== '') {
            $parts[] = 'src=' . rawurlencode($appraisal);
            $parts[] = 'color=' . rawurlencode('#7e22ce');
        } elseif ($scope === 'agency') {
            $parts[] = 'src=' . rawurlencode($primary);
            $parts[] = 'color=' . rawurlencode('#1b5e20');
        } else {
            $parts[] = 'src=' . rawurlencode($primary);
            $parts[] = 'color=' . rawurlencode('#1b5e20');
            if (!empty($cfg['include_appraisal_in_embed']) && $appraisal !== '' && strcasecmp($appraisal, $primary) !== 0) {
                $parts[] = 'src=' . rawurlencode($appraisal);
                $parts[] = 'color=' . rawurlencode('#7e22ce');
            }
        }

        $parts[] = 'ctz=' . rawurlencode($cfg['timezone'] ?: 'America/Bogota');
        $parts[] = 'hl=es';
        $parts[] = 'wkst=2';
        $parts[] = 'bgcolor=' . rawurlencode('#ffffff');
        $parts[] = 'showTitle=0';
        $parts[] = 'showPrint=0';
        $parts[] = 'showCalendars=1';
        $parts[] = 'showTz=0';
        $parts[] = 'mode=' . $useMode;

        return 'https://calendar.google.com/calendar/embed?' . implode('&', $parts);
    }

    /**
     * Construye la URL embebible de Google Calendar para el calendario personal/corporativo de un agente específico.
     */
    public static function buildEmbedUrlForEmail(string $email, ?string $mode = null): string
    {
        $cfg = self::load();
        $cleanEmail = trim($email);
        if ($cleanEmail === '' || !filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            return self::buildEmbedUrl($mode, 'agency');
        }
        $useMode = strtoupper(trim((string) ($mode ?: $cfg['default_mode'])));
        if (!in_array($useMode, ['MONTH', 'WEEK', 'AGENDA'], true)) {
            $useMode = 'MONTH';
        }
        $parts = [
            'src=' . rawurlencode($cleanEmail),
            'color=' . rawurlencode('#0369a1'),
            'ctz=' . rawurlencode($cfg['timezone'] ?: 'America/Bogota'),
            'hl=es',
            'wkst=2',
            'bgcolor=' . rawurlencode('#ffffff'),
            'showTitle=0',
            'showPrint=0',
            'showCalendars=1',
            'showTz=0',
            'mode=' . $useMode,
        ];
        return 'https://calendar.google.com/calendar/embed?' . implode('&', $parts);
    }

    /**
     * Devuelve la URL de feed ICS configurada (Dashboard o .env) para validación en vivo de cruces.
     */
    public static function getIcsUrl(): string
    {
        $cfg = self::load();
        $url = trim((string) ($cfg['ics_url'] ?? ''));
        if ($url === '') {
            $url = trim((string) env('GOOGLE_CALENDAR_ICS_URL', ''));
        }
        return ($url !== '' && filter_var($url, FILTER_VALIDATE_URL)) ? $url : '';
    }
}
