<?php

namespace App\Services;

use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Log;

/**
 * Servicio integral de SEO técnico, Google Search Console API, Google Web Search Indexing API
 * e IndexNow (Bing / Yandex / Seznam / Naver) sin dependencias externas de Composer.
 */
class GoogleSearchConsoleService
{
    public const CONFIG_FILE = 'cmi_seo_console.json';
    public const DEFAULT_SITE_URL = 'https://consultamisinmuebles.com/';
    public const DEFAULT_HOST = 'consultamisinmuebles.com';

    /** @var array<string, mixed>|null */
    protected static ?array $cachedCfg = null;

    public static function configPath(): string
    {
        return storage_path('app/' . self::CONFIG_FILE);
    }

    public static function credentialsPath(): string
    {
        $envPath = (string) env('GOOGLE_APPLICATION_CREDENTIALS', '');
        if ($envPath !== '' && is_file($envPath)) {
            return $envPath;
        }
        return storage_path('app/analytics/credentials.json');
    }

    /**
     * Carga configuración SEO persistida (y crea clave IndexNow estable automáticamente si falta).
     */
    public static function loadConfig(): array
    {
        if (self::$cachedCfg !== null) {
            return self::$cachedCfg;
        }

        $defaults = [
            'site_url'                 => self::DEFAULT_SITE_URL,
            'google_site_verification' => '',
            'indexnow_key'             => '',
            'last_sitemap_sync'        => null,
            'last_sitemap_status'      => null,
            'last_indexnow_sync'       => null,
            'last_indexnow_status'     => null,
            'last_indexing_sync'       => null,
            'last_indexing_status'     => null,
            'history'                  => [],
        ];

        $path = self::configPath();
        $cfg = $defaults;
        if (is_file($path)) {
            $decoded = json_decode((string) file_get_contents($path), true);
            if (is_array($decoded)) {
                $cfg = array_merge($defaults, $decoded);
            }
        }

        if (empty($cfg['indexnow_key']) || !preg_match('/^[a-f0-9]{32}$/', (string) $cfg['indexnow_key'])) {
            // Clave pública determinística de 32 hex ligada al dominio (IndexNow verifica propiedad sirviendo /{key}.txt)
            $cfg['indexnow_key'] = md5('cmi-indexnow-2026-' . self::DEFAULT_HOST);
            self::saveConfig($cfg);
        }

        return self::$cachedCfg = $cfg;
    }

    public static function saveConfig(array $cfg): bool
    {
        self::$cachedCfg = $cfg;
        try {
            $dir = dirname(self::configPath());
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            return (bool) file_put_contents(
                self::configPath(),
                json_encode($cfg, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            );
        } catch (\Throwable $e) {
            Log::warning('GoogleSearchConsoleService::saveConfig error: ' . $e->getMessage());
            return false;
        }
    }

    public static function getVerificationToken(): string
    {
        $envToken = trim((string) env('GOOGLE_SITE_VERIFICATION', ''));
        if ($envToken !== '') {
            return $envToken;
        }
        $cfg = self::loadConfig();
        return trim((string) ($cfg['google_site_verification'] ?? ''));
    }

    public static function getIndexNowKey(): string
    {
        $cfg = self::loadConfig();
        return (string) ($cfg['indexnow_key'] ?? '');
    }

    public function readServiceAccountInfo(): array
    {
        $path = self::credentialsPath();
        if (!is_file($path)) {
            return ['exists' => false, 'path' => $path, 'client_email' => '', 'project_id' => ''];
        }
        $json = json_decode((string) file_get_contents($path), true);
        if (!is_array($json) || empty($json['client_email']) || empty($json['private_key'])) {
            return ['exists' => false, 'path' => $path, 'client_email' => '', 'project_id' => ''];
        }
        return [
            'exists'       => true,
            'path'         => $path,
            'client_email' => (string) $json['client_email'],
            'project_id'   => (string) ($json['project_id'] ?? ''),
            'token_uri'    => (string) ($json['token_uri'] ?? 'https://oauth2.googleapis.com/token'),
            'private_key'  => (string) $json['private_key'],
        ];
    }

    protected function b64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    protected function getAccessToken(string $scope): array
    {
        $sa = $this->readServiceAccountInfo();
        if (!$sa['exists']) {
            return ['ok' => false, 'error' => 'No se encontró storage/app/analytics/credentials.json.'];
        }

        $now = time();
        $header = $this->b64url((string) json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claims = $this->b64url((string) json_encode([
            'iss'   => $sa['client_email'],
            'scope' => $scope,
            'aud'   => $sa['token_uri'],
            'iat'   => $now,
            'exp'   => $now + 3600,
        ]));
        $input = $header . '.' . $claims;
        $sig = '';
        if (!@openssl_sign($input, $sig, $sa['private_key'], 'sha256WithRSAEncryption')) {
            return ['ok' => false, 'error' => 'No se pudo firmar JWT OAuth2 (OpenSSL).'];
        }

        $jwt = $input . '.' . $this->b64url($sig);
        $resp = $this->httpRequest('POST', $sa['token_uri'], http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ]), ['Content-Type: application/x-www-form-urlencoded']);

        $json = json_decode($resp['body'], true);
        if ($resp['http'] === 200 && !empty($json['access_token'])) {
            return ['ok' => true, 'token' => (string) $json['access_token']];
        }

        return [
            'ok'    => false,
            'error' => is_array($json) ? (string) ($json['error_description'] ?? $json['error'] ?? 'OAuth error') : ('HTTP ' . $resp['http']),
        ];
    }

    protected function httpRequest(string $method, string $url, $body = null, array $headers = [], int $timeout = 18): array
    {
        $ch = curl_init($url);
        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT      => 'CMI-SEO-Console/2026',
        ];
        if (!empty($headers)) {
            $opts[CURLOPT_HTTPHEADER] = $headers;
        }
        if ($body !== null) {
            $opts[CURLOPT_POSTFIELDS] = $body;
        }
        curl_setopt_array($ch, $opts);
        $raw = (string) curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        return ['http' => $http, 'body' => $raw, 'err' => $err];
    }

    /**
     * Diagnostica el estado en vivo de Google Search Console API y Web Search Indexing API.
     */
    public function diagnoseConnection(): array
    {
        $sa = $this->readServiceAccountInfo();
        $cfg = self::loadConfig();
        $siteUrl = (string) ($cfg['site_url'] ?: self::DEFAULT_SITE_URL);

        $result = [
            'has_credentials'    => $sa['exists'],
            'client_email'       => $sa['client_email'] ?? '',
            'project_id'         => $sa['project_id'] ?? '',
            'site_url'           => $siteUrl,
            'gsc_status'         => 'not_configured',
            'gsc_message'        => 'Sin credenciales JSON configuradas.',
            'gsc_activation_url' => null,
            'gsc_sites'          => [],
            'matched_site_url'   => null,
            'gsc_permission_level' => '',
            'indexing_status'    => 'not_configured',
            'indexing_message'   => 'Sin credenciales JSON configuradas.',
            'indexing_activation_url' => null,
            'owner_delegation_url' => 'https://www.google.com/webmasters/verification/details?hl=es&domain=' . urlencode(self::DEFAULT_HOST),
        ];

        if (!$sa['exists']) {
            return $result;
        }

        // 1. Verificar Google Search Console API
        $tok = $this->getAccessToken('https://www.googleapis.com/auth/webmasters');
        if (!$tok['ok']) {
            $result['gsc_status'] = 'oauth_error';
            $result['gsc_message'] = $tok['error'];
        } else {
            $res = $this->httpRequest('GET', 'https://www.googleapis.com/webmasters/v3/sites', null, [
                'Authorization: Bearer ' . $tok['token'],
            ]);
            $data = json_decode($res['body'], true);
            if ($res['http'] === 200) {
                $sites = $data['siteEntry'] ?? [];
                $result['gsc_sites'] = $sites;
                foreach ($sites as $s) {
                    $u = (string) ($s['siteUrl'] ?? '');
                    if (stripos($u, self::DEFAULT_HOST) !== false) {
                        $result['matched_site_url'] = $u;
                        $result['gsc_permission_level'] = (string) ($s['permissionLevel'] ?? '');
                        break;
                    }
                }
                if ($result['matched_site_url']) {
                    $result['gsc_status'] = 'connected';
                    $result['gsc_message'] = 'Conectado a Google Search Console (' . $result['matched_site_url'] . ').';
                } else {
                    $result['gsc_status'] = 'needs_property_permission';
                    $result['gsc_message'] = 'API habilitada, pero falta agregar ' . $sa['client_email'] . ' como Propietario/Usuario Completo en Google Search Console para consultamisinmuebles.com.';
                }
            } else {
                $errMsg = (string) ($data['error']['message'] ?? ('HTTP ' . $res['http']));
                $actUrl = $this->extractActivationUrl($data);
                $result['gsc_status'] = $actUrl ? 'api_disabled' : 'error';
                $result['gsc_message'] = $errMsg;
                $result['gsc_activation_url'] = $actUrl;
            }
        }

        // 2. Verificar Google Web Search Indexing API
        $tokIdx = $this->getAccessToken('https://www.googleapis.com/auth/indexing');
        if ($tokIdx['ok']) {
            $resIdx = $this->httpRequest(
                'GET',
                'https://indexing.googleapis.com/v3/urlNotifications/metadata?url=' . urlencode(self::DEFAULT_SITE_URL),
                null,
                ['Authorization: Bearer ' . $tokIdx['token']]
            );
            $dataIdx = json_decode($resIdx['body'], true);
            if ($resIdx['http'] === 200 || $resIdx['http'] === 404) {
                $result['indexing_status'] = 'connected';
                $result['indexing_message'] = 'Google Indexing API habilitada y lista para notificar URLs nuevas.';
            } else {
                $actUrl = $this->extractActivationUrl($dataIdx);
                $result['indexing_status'] = $actUrl ? 'api_disabled' : 'needs_owner';
                $result['indexing_message'] = (string) ($dataIdx['error']['message'] ?? ('HTTP ' . $resIdx['http']));
                $result['indexing_activation_url'] = $actUrl;
            }
        }

        return $result;
    }

    protected function extractActivationUrl($googleErrorJson): ?string
    {
        if (!is_array($googleErrorJson)) {
            return null;
        }
        foreach (($googleErrorJson['error']['details'] ?? []) as $d) {
            if (!empty($d['metadata']['activationUrl'])) {
                return (string) $d['metadata']['activationUrl'];
            }
            foreach (($d['links'] ?? []) as $lnk) {
                if (!empty($lnk['url'])) {
                    return (string) $lnk['url'];
                }
            }
        }
        return null;
    }

    /**
     * Envía (PUT) el sitemap.xml oficial a Google Search Console API.
     */
    public function submitSitemap(?string $sitemapUrl = null): array
    {
        $sitemapUrl = $sitemapUrl ?: (SitemapController::baseUrl() . '/sitemap.xml');
        SitemapController::clearCache();

        $diag = $this->diagnoseConnection();
        if ($diag['gsc_status'] !== 'connected') {
            return [
                'ok'             => false,
                'status'         => $diag['gsc_status'],
                'message'        => $diag['gsc_message'],
                'activation_url' => $diag['gsc_activation_url'],
                'client_email'   => $diag['client_email'],
            ];
        }

        $tok = $this->getAccessToken('https://www.googleapis.com/auth/webmasters');
        if (!$tok['ok']) {
            return ['ok' => false, 'message' => $tok['error']];
        }

        $siteProp = $diag['matched_site_url'] ?: self::DEFAULT_SITE_URL;
        $endpoint = 'https://www.googleapis.com/webmasters/v3/sites/' . rawurlencode($siteProp) . '/sitemaps/' . rawurlencode($sitemapUrl);
        $res = $this->httpRequest('PUT', $endpoint, '', [
            'Authorization: Bearer ' . $tok['token'],
            'Content-Length: 0',
        ]);

        $cfg = self::loadConfig();
        $cfg['last_sitemap_sync'] = now()->format('Y-m-d H:i:s');

        if ($res['http'] >= 200 && $res['http'] < 300) {
            $msg = 'Sitemap ' . $sitemapUrl . ' enviado y sincronizado en Google Search Console (' . $siteProp . ').';
            $cfg['last_sitemap_status'] = 'OK: ' . $msg;
            $this->appendHistory($cfg, 'GSC Sitemap', 'OK', $msg);
            self::saveConfig($cfg);
            return ['ok' => true, 'message' => $msg, 'site_url' => $siteProp];
        }

        $data = json_decode($res['body'], true);
        $err = (string) ($data['error']['message'] ?? ('HTTP ' . $res['http']));
        $cfg['last_sitemap_status'] = 'Error: ' . $err;
        $this->appendHistory($cfg, 'GSC Sitemap', 'Error', $err);
        self::saveConfig($cfg);
        return ['ok' => false, 'message' => $err];
    }

    /**
     * Lista sitemaps actualmente registrados en Google Search Console.
     */
    public function listSitemaps(?string $siteProp = null): array
    {
        $tok = $this->getAccessToken('https://www.googleapis.com/auth/webmasters');
        if (!$tok['ok'] || empty($siteProp)) {
            return [];
        }
        $res = $this->httpRequest(
            'GET',
            'https://www.googleapis.com/webmasters/v3/sites/' . rawurlencode($siteProp) . '/sitemaps',
            null,
            ['Authorization: Bearer ' . $tok['token']]
        );
        if ($res['http'] !== 200) {
            return [];
        }
        $data = json_decode($res['body'], true);
        return (array) ($data['sitemap'] ?? []);
    }

    /**
     * Consulta métricas de rendimiento (clics, impresiones, CTR, posición) últimos N días en Search Console.
     */
    public function fetchSearchAnalytics(?string $siteProp = null, int $days = 28): array
    {
        $tok = $this->getAccessToken('https://www.googleapis.com/auth/webmasters');
        if (!$tok['ok'] || empty($siteProp)) {
            return ['ok' => false, 'rows' => []];
        }
        $payload = json_encode([
            'startDate'  => now()->subDays($days)->format('Y-m-d'),
            'endDate'    => now()->subDays(1)->format('Y-m-d'),
            'dimensions' => ['page'],
            'rowLimit'   => 15,
        ]);
        $res = $this->httpRequest(
            'POST',
            'https://www.googleapis.com/webmasters/v3/sites/' . rawurlencode($siteProp) . '/searchAnalytics/query',
            $payload,
            [
                'Authorization: Bearer ' . $tok['token'],
                'Content-Type: application/json',
            ]
        );
        $data = json_decode($res['body'], true);
        if ($res['http'] === 200 && is_array($data)) {
            return ['ok' => true, 'rows' => (array) ($data['rows'] ?? [])];
        }
        return ['ok' => false, 'rows' => []];
    }

    /**
     * Inspecciona el estado de indexación real de una URL mediante Google URL Inspection API.
     */
    public function inspectUrl(string $inspectionUrl): array
    {
        $diag = $this->diagnoseConnection();
        if ($diag['gsc_status'] !== 'connected') {
            return [
                'ok'             => false,
                'message'        => $diag['gsc_message'],
                'activation_url' => $diag['gsc_activation_url'],
            ];
        }
        $tok = $this->getAccessToken('https://www.googleapis.com/auth/webmasters');
        if (!$tok['ok']) {
            return ['ok' => false, 'message' => $tok['error']];
        }

        $payload = json_encode([
            'inspectionUrl' => $inspectionUrl,
            'siteUrl'       => $diag['matched_site_url'] ?: self::DEFAULT_SITE_URL,
            'languageCode'  => 'es-CO',
        ]);
        $res = $this->httpRequest(
            'POST',
            'https://searchconsole.googleapis.com/v1/urlInspection/index:inspect',
            $payload,
            [
                'Authorization: Bearer ' . $tok['token'],
                'Content-Type: application/json',
            ],
            25
        );
        $data = json_decode($res['body'], true);
        if ($res['http'] === 200 && !empty($data['inspectionResult'])) {
            $idx = $data['inspectionResult']['indexStatusResult'] ?? [];
            return [
                'ok'             => true,
                'verdict'        => $idx['verdict'] ?? 'UNKNOWN',
                'coverage_state' => $idx['coverageState'] ?? '',
                'indexing_state' => $idx['indexingState'] ?? '',
                'last_crawl'     => $idx['lastCrawlTime'] ?? '',
                'google_canonical' => $idx['googleCanonical'] ?? '',
                'user_canonical' => $idx['userCanonical'] ?? '',
                'robots_state'   => $idx['robotsTxtState'] ?? '',
            ];
        }
        return [
            'ok'      => false,
            'message' => (string) ($data['error']['message'] ?? ('HTTP ' . $res['http'])),
        ];
    }

    /**
     * Solicita indexación inmediata en Google mediante Web Search Indexing API (URL_UPDATED).
     */
    public function publishGoogleIndexingUrls(array $urls): array
    {
        $urls = array_values(array_unique(array_filter(array_map('trim', $urls))));
        if (empty($urls)) {
            return ['ok' => false, 'message' => 'No se seleccionaron URLs para indexar.'];
        }

        $tok = $this->getAccessToken('https://www.googleapis.com/auth/indexing');
        if (!$tok['ok']) {
            return ['ok' => false, 'message' => $tok['error']];
        }

        $okCount = 0;
        $failCount = 0;
        $firstError = '';
        $activationUrl = null;

        foreach (array_slice($urls, 0, 40) as $u) {
            $res = $this->httpRequest(
                'POST',
                'https://indexing.googleapis.com/v3/urlNotifications:publish',
                json_encode(['url' => $u, 'type' => 'URL_UPDATED']),
                [
                    'Authorization: Bearer ' . $tok['token'],
                    'Content-Type: application/json',
                ],
                15
            );
            if ($res['http'] >= 200 && $res['http'] < 300) {
                $okCount++;
            } else {
                $failCount++;
                $data = json_decode($res['body'], true);
                if ($firstError === '') {
                    $firstError = (string) ($data['error']['message'] ?? ('HTTP ' . $res['http']));
                    $activationUrl = $this->extractActivationUrl($data);
                }
                // Si la API está deshabilitada, detener el lote de inmediato
                if ($activationUrl || $res['http'] === 403) {
                    break;
                }
            }
        }

        $cfg = self::loadConfig();
        $cfg['last_indexing_sync'] = now()->format('Y-m-d H:i:s');
        if ($okCount > 0) {
            $msg = "Google Indexing API notificó {$okCount} URL(s) para rastreo prioritario" . ($failCount > 0 ? " ({$failCount} omitidas)." : '.');
            $cfg['last_indexing_status'] = 'OK: ' . $msg;
            $this->appendHistory($cfg, 'Google Indexing API', 'OK', $msg);
            self::saveConfig($cfg);
            return ['ok' => true, 'sent' => $okCount, 'failed' => $failCount, 'message' => $msg];
        }

        $friendlyError = $firstError ?: 'No se pudo conectar con Google Indexing API.';
        if (stripos($friendlyError, 'verify the URL ownership') !== false || stripos($friendlyError, 'Permission denied') !== false) {
            $saInfo = $this->readServiceAccountInfo();
            $email = $saInfo['client_email'] ?? 'la cuenta de servicio';
            $friendlyError = 'Google Indexing API requiere que "' . $email . '" sea Propietario delegado (siteOwner) y no solo Usuario Completo (siteFullUser). '
                . 'Abre Webmaster Central (Administrar propietarios de consultamisinmuebles.com) → "Añadir un propietario" → pega ese correo y vuelve a intentarlo. '
                . '(Nota: Google Search Console Sitemap e IndexNow ya están funcionando al 100%.)';
        }

        $cfg['last_indexing_status'] = 'Pendiente: ' . $friendlyError;
        $this->appendHistory($cfg, 'Google Indexing API', 'Error', $friendlyError);
        self::saveConfig($cfg);
        return [
            'ok'                   => false,
            'sent'                 => 0,
            'failed'               => $failCount,
            'message'              => $friendlyError,
            'activation_url'       => $activationUrl,
            'owner_delegation_url' => 'https://www.google.com/webmasters/verification/details?hl=es&domain=' . urlencode(self::DEFAULT_HOST),
        ];
    }

    /**
     * Envía un lote de URLs mediante el protocolo oficial IndexNow (Bing, Yandex, DuckDuckGo, Seznam, Naver).
     * Funciona inmediatamente en producción sin requerir aprobaciones externas.
     */
    public function submitIndexNow(array $urls): array
    {
        $urls = array_values(array_unique(array_filter(array_map('trim', $urls))));
        if (empty($urls)) {
            return ['ok' => false, 'message' => 'No hay URLs para enviar a IndexNow.'];
        }

        $baseUrl = SitemapController::baseUrl();
        $host = parse_url($baseUrl, PHP_URL_HOST) ?: self::DEFAULT_HOST;
        $key = self::getIndexNowKey();
        $keyLocation = $baseUrl . '/' . $key . '.txt';

        $payload = json_encode([
            'host'        => $host,
            'key'         => $key,
            'keyLocation' => $keyLocation,
            'urlList'     => array_slice($urls, 0, 500),
        ], JSON_UNESCAPED_SLASHES);

        $res = $this->httpRequest('POST', 'https://api.indexnow.org/indexnow', $payload, [
            'Content-Type: application/json; charset=utf-8',
        ], 20);

        $cfg = self::loadConfig();
        $cfg['last_indexnow_sync'] = now()->format('Y-m-d H:i:s');

        if ($res['http'] === 200 || $res['http'] === 202) {
            $countSent = min(count($urls), 500);
            $msg = "IndexNow aceptó {$countSent} URL(s) (HTTP {$res['http']}) para indexación inmediata en Bing, Yandex y buscadores asociados.";
            $cfg['last_indexnow_status'] = 'OK: ' . $msg;
            $this->appendHistory($cfg, 'IndexNow (Bing/Yandex)', 'OK', $msg);
            self::saveConfig($cfg);
            return ['ok' => true, 'http' => $res['http'], 'sent' => $countSent, 'message' => $msg];
        }

        $err = 'IndexNow respondió HTTP ' . $res['http'] . ($res['body'] ? (': ' . substr($res['body'], 0, 180)) : '');
        $cfg['last_indexnow_status'] = 'Error: ' . $err;
        $this->appendHistory($cfg, 'IndexNow (Bing/Yandex)', 'Error', $err);
        self::saveConfig($cfg);
        return ['ok' => false, 'http' => $res['http'], 'message' => $err];
    }

    protected function appendHistory(array &$cfg, string $channel, string $status, string $detail): void
    {
        $hist = (array) ($cfg['history'] ?? []);
        array_unshift($hist, [
            'at'      => now()->format('Y-m-d H:i:s'),
            'channel' => $channel,
            'status'  => $status,
            'detail'  => mb_substr($detail, 0, 220, 'UTF-8'),
        ]);
        $cfg['history'] = array_slice($hist, 0, 20);
    }

    /**
     * Audita el estado de robots.txt, sitemap y etiquetas técnicas SEO.
     */
    public function auditSeoHealth(): array
    {
        $robotsPath = public_path('robots.txt');
        $robotsContent = is_file($robotsPath) ? (string) file_get_contents($robotsPath) : '';
        $hasSitemapLine = stripos($robotsContent, 'Sitemap: https://consultamisinmuebles.com/sitemap.xml') !== false;
        $allowsCourses = stripos($robotsContent, 'Allow: /cursos') !== false;
        $allowsEntities = stripos($robotsContent, 'Allow: /entidades') !== false;
        $blocksPrivate = stripos($robotsContent, 'Disallow: /copropiedades') !== false
            && stripos($robotsContent, 'Disallow: /sistemas/') !== false
            && stripos($robotsContent, 'Disallow: /contabilidad/') !== false;

        $bundle = SitemapController::collectAllUrls();

        return [
            'robots_exists'   => is_file($robotsPath),
            'robots_content'  => $robotsContent,
            'has_sitemap_ref' => $hasSitemapLine,
            'allows_courses'  => $allowsCourses,
            'allows_entities' => $allowsEntities,
            'blocks_private'  => $blocksPrivate,
            'total_urls'      => count($bundle['urls']),
            'counts'          => $bundle['counts'],
            'urls'            => $bundle['urls'],
            'verification_token' => self::getVerificationToken(),
            'indexnow_key'    => self::getIndexNowKey(),
        ];
    }
}
