<?php

namespace App\Services;

use App\Models\Review;
use Carbon\Carbon;

class GoogleReviewsService
{
    private const CONFIG_FILE = 'cmi_google_reviews.json';

    public const DEFAULT_PLACE_ID = 'ChIJFSPet4TFOI4RUD4Bx8HLrDc';
    public const DEFAULT_REVIEW_URL = 'https://g.page/r/CVA-AcfBy6w3EB0/review';

    public static function defaults(): array
    {
        return [
            'place_id' => trim((string) env('GOOGLE_PLACE_ID', self::DEFAULT_PLACE_ID)) ?: self::DEFAULT_PLACE_ID,
            'api_key' => trim((string) env('GOOGLE_PLACES_API_KEY', '')),
            'review_url' => self::DEFAULT_REVIEW_URL,
            'business_name' => 'Consulta Mis Inmuebles S.A.S.',
            'google_maps_uri' => 'https://search.google.com/local/reviews?placeid=' . self::DEFAULT_PLACE_ID,
            'auto_publish' => true,
            'default_placement' => 'both', // home, nosotros, both
            'min_rating' => 1,
            'official_rating' => null,
            'official_total_reviews' => null,
            'last_synced_at' => null,
            'last_sync_status' => null,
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
            $raw = @file_get_contents($path);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (!is_array($decoded)) {
                return $defaults;
            }
            $merged = array_merge($defaults, $decoded);
            if (empty($merged['api_key'])) {
                $merged['api_key'] = trim((string) env('GOOGLE_PLACES_API_KEY', ''));
            }
            if (empty($merged['place_id'])) {
                $merged['place_id'] = self::DEFAULT_PLACE_ID;
            }
            return $merged;
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    public static function saveConfig(array $input): array
    {
        $current = self::loadConfig();

        $placeId = trim((string) ($input['place_id'] ?? $current['place_id']));
        if (preg_match('/placeid=([A-Za-z0-9_\-]+)/i', $placeId, $m)) {
            $placeId = $m[1];
        }
        $apiKey = array_key_exists('api_key', $input)
            ? trim((string) $input['api_key'])
            : (string) $current['api_key'];

        $reviewUrl = trim((string) ($input['review_url'] ?? $current['review_url']));
        if ($reviewUrl === '' || !filter_var($reviewUrl, FILTER_VALIDATE_URL)) {
            $reviewUrl = self::DEFAULT_REVIEW_URL;
        }

        $placement = (string) ($input['default_placement'] ?? $current['default_placement']);
        if (!in_array($placement, ['home', 'nosotros', 'both'], true)) {
            $placement = 'both';
        }

        $minRating = max(1, min(5, (int) ($input['min_rating'] ?? $current['min_rating'])));
        $autoPublish = isset($input['auto_publish'])
            ? filter_var($input['auto_publish'], FILTER_VALIDATE_BOOLEAN)
            : (bool) $current['auto_publish'];

        $data = array_merge($current, [
            'place_id' => $placeId !== '' ? $placeId : self::DEFAULT_PLACE_ID,
            'api_key' => $apiKey,
            'review_url' => $reviewUrl,
            'auto_publish' => $autoPublish,
            'default_placement' => $placement,
            'min_rating' => $minRating,
        ]);

        if (isset($input['official_rating']) && is_numeric($input['official_rating'])) {
            $data['official_rating'] = round((float) $input['official_rating'], 1);
        }
        if (isset($input['official_total_reviews']) && is_numeric($input['official_total_reviews'])) {
            $data['official_total_reviews'] = (int) $input['official_total_reviews'];
        }
        if (!empty($input['business_name'])) {
            $data['business_name'] = trim((string) $input['business_name']);
        }
        if (!empty($input['google_maps_uri'])) {
            $data['google_maps_uri'] = trim((string) $input['google_maps_uri']);
        }
        if (array_key_exists('last_synced_at', $input)) {
            $data['last_synced_at'] = $input['last_synced_at'];
        }
        if (array_key_exists('last_sync_status', $input)) {
            $data['last_sync_status'] = $input['last_sync_status'];
        }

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
     * Extrae reseñas reales desde Google Places API (soporta Places API New v1 y Places API Legacy).
     * Deduplica por `google_review_id` y conserva el estado `active` si el admin ya ocultó una reseña.
     */
    public static function syncFromGoogle(?string $overrideApiKey = null, ?string $overridePlaceId = null): array
    {
        Review::seedLegacyFrontendTestimonials();
        $cfg = self::loadConfig();

        $apiKey = trim((string) ($overrideApiKey !== null ? $overrideApiKey : $cfg['api_key']));
        $placeId = trim((string) ($overridePlaceId !== null ? $overridePlaceId : $cfg['place_id']));

        if ($placeId === '') {
            return ['ok' => false, 'message' => 'Falta configurar el Google Place ID del negocio.'];
        }
        if ($apiKey === '') {
            return [
                'ok' => false,
                'needs_api_key' => true,
                'message' => 'Ingresa tu Google Places API Key en la configuración de Google Reviews (o usa la pestaña "Importar JSON / Pegar reseñas de Google" si aún no tienes API Key).',
            ];
        }

        // Sincronización exclusivamente por Google Places API (New v1) — la API Legacy fue descontinuada por Google
        $fetched = self::fetchViaPlacesNewV1($placeId, $apiKey);

        // Si el Place ID devolvió NOT_FOUND o inválido, intentar localizar el negocio automáticamente vía Text Search (New v1)
        if (!$fetched['ok'] && in_array($fetched['error_code'] ?? '', ['NOT_FOUND', 'PLACE_ID_INVALID'], true)) {
            $bySearch = self::fetchViaPlacesSearchTextNewV1($cfg['business_name'] . ' Ibagué Tolima Colombia', $apiKey);
            if ($bySearch['ok']) {
                $fetched = $bySearch;
                if (!empty($bySearch['place_id'])) {
                    $placeId = $bySearch['place_id'];
                }
            }
        }

        if (!$fetched['ok']) {
            $errMsg = $fetched['message'] ?: 'Error desconocido consultando Google Places API (New v1).';
            self::saveConfig([
                'last_sync_status' => 'Error: ' . $errMsg,
            ]);
            return ['ok' => false, 'message' => $errMsg];
        }

        $stats = self::upsertNormalizedReviews($fetched['reviews'], $cfg);

        self::saveConfig([
            'place_id' => $placeId,
            'api_key' => $apiKey,
            'business_name' => $fetched['business_name'] ?: $cfg['business_name'],
            'official_rating' => $fetched['rating'],
            'official_total_reviews' => $fetched['total_reviews'],
            'google_maps_uri' => $fetched['google_maps_uri'] ?: $cfg['google_maps_uri'],
            'last_synced_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'last_sync_status' => sprintf(
                'OK (%s): %d nuevas, %d actualizadas, %d omitidas',
                $fetched['api_version'],
                $stats['created'],
                $stats['updated'],
                $stats['skipped']
            ),
        ]);

        return [
            'ok' => true,
            'api_version' => $fetched['api_version'],
            'rating' => $fetched['rating'],
            'total_reviews' => $fetched['total_reviews'],
            'created' => $stats['created'],
            'updated' => $stats['updated'],
            'skipped' => $stats['skipped'],
            'message' => sprintf(
                'Sincronización exitosa con Google Reviews (%s): %d reseñas nuevas importadas, %d actualizadas. Calificación oficial Google: %s ★ (%d reseñas totales).',
                $fetched['api_version'],
                $stats['created'],
                $stats['updated'],
                $fetched['rating'] !== null ? number_format((float) $fetched['rating'], 1) : 'N/D',
                (int) ($fetched['total_reviews'] ?? 0)
            ),
        ];
    }

    /**
     * Importa reseñas en lote desde un JSON (Google Places v1/Legacy, Google Takeout / GBP,
     * Outscraper, Apify, SerpApi o formato simple). También detecta si el usuario pegó por error
     * un archivo de credenciales OAuth (`client_secret_*.json`) o Service Account.
     */
    public static function importFromJson(string $rawJson, ?array $overrideCfg = null): array
    {
        Review::seedLegacyFrontendTestimonials();
        $cfg = $overrideCfg ? array_merge(self::loadConfig(), $overrideCfg) : self::loadConfig();

        $clean = ltrim(trim($rawJson), "\xEF\xBB\xBF");
        if ($clean === '') {
            return ['ok' => false, 'message' => 'No se recibió contenido JSON. Pega el JSON o sube un archivo .json de reseñas.'];
        }

        $decoded = json_decode($clean, true);
        // Soportar NDJSON / JSONL (una reseña JSON por línea)
        if (!is_array($decoded)) {
            $lines = preg_split('/\r\n|\r|\n/', $clean);
            $ndItems = [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $obj = json_decode($line, true);
                if (is_array($obj)) {
                    $ndItems[] = $obj;
                }
            }
            if (!empty($ndItems)) {
                $decoded = $ndItems;
            }
        }

        if (!is_array($decoded)) {
            return [
                'ok' => false,
                'message' => 'El contenido ingresado no es un JSON válido (' . json_last_error_msg() . '). Pulsa "Cargar ejemplo JSON" para ver el formato correcto.',
            ];
        }

        // Detectar archivo de credenciales Google Cloud (OAuth client_secret_*.json o Service Account)
        $isOAuthClient = (isset($decoded['web']) && is_array($decoded['web']) && isset($decoded['web']['client_id']))
            || (isset($decoded['installed']) && is_array($decoded['installed']) && isset($decoded['installed']['client_id']))
            || (isset($decoded['client_id']) && isset($decoded['client_secret']));
        $isServiceAccount = (($decoded['type'] ?? '') === 'service_account') && isset($decoded['private_key']);

        if ($isOAuthClient || $isServiceAccount) {
            $proj = $decoded['web']['project_id']
                ?? $decoded['installed']['project_id']
                ?? $decoded['project_id']
                ?? 'tu proyecto de Google Cloud';

            return [
                'ok' => false,
                'is_credential_file' => true,
                'message' => 'El JSON que cargaste corresponde a una credencial de Google Cloud (' . ($isOAuthClient ? 'OAuth client_secret.json' : 'Service Account') . ' del proyecto "' . $proj . '"), NO a un archivo con reseñas. '
                    . 'Para extraer las reseñas automáticamente en 1 clic: 1) Abre Google Cloud Console en ese mismo proyecto, habilita "Places API (New)", '
                    . '2) Ve a Credenciales -> + Crear credenciales -> Clave de API (clave que empieza por AIza...), y '
                    . '3) Pega esa Clave de API en "Configurar API / Place ID" y pulsa "Extraer de Google Reviews". '
                    . 'En cambio, "Importar JSON Google" sirve para pegar reseñas exportadas (Google Takeout, Places, Outscraper o formato simple).',
            ];
        }

        // Extraer la lista de reseñas soportando múltiples estructuras
        $list = self::extractReviewArray($decoded);

        $normalized = [];
        foreach ($list as $row) {
            if (!is_array($row)) {
                continue;
            }

            $author = self::firstNonEmptyString([
                $row['author_name'] ?? null,
                $row['authorName'] ?? null,
                $row['author_title'] ?? null,
                $row['reviewer_name'] ?? null,
                $row['reviewerName'] ?? null,
                $row['authorAttribution']['displayName'] ?? null,
                $row['reviewer']['displayName'] ?? null,
                $row['user']['name'] ?? null,
                $row['author'] ?? null,
                $row['autor'] ?? null,
                $row['nombre'] ?? null,
                $row['cliente'] ?? null,
                // Usar `name` solo si NO parece un resource path de Places/GBP (`places/...` o `accounts/...`)
                (isset($row['name']) && is_string($row['name']) && !preg_match('#^(places|accounts)/#i', $row['name'])) ? $row['name'] : null,
            ]);

            $rawText = is_array($row['text'] ?? null)
                ? ($row['text']['text'] ?? '')
                : ($row['text'] ?? '');
            $rawOrigText = is_array($row['originalText'] ?? null)
                ? ($row['originalText']['text'] ?? '')
                : ($row['originalText'] ?? '');

            $comment = self::firstNonEmptyString([
                $row['comment'] ?? null,
                $row['comentario'] ?? null,
                $row['testimonio'] ?? null,
                $row['resena'] ?? null,
                $row['reseña'] ?? null,
                $rawText,
                $rawOrigText,
                $row['review_text'] ?? null,
                $row['review'] ?? null,
                $row['snippet'] ?? null,
                $row['body'] ?? null,
                $row['description'] ?? null,
                $row['textTranslated'] ?? null,
            ]);

            $rating = self::parseStarRating(
                $row['rating']
                ?? $row['starRating']
                ?? $row['review_rating']
                ?? $row['review_stars']
                ?? $row['stars']
                ?? $row['estrellas']
                ?? $row['calificacion']
                ?? null
            );

            // Permitir reseñas reales de Google que solo tienen calificación en estrellas sin texto
            if ($author !== '' && $comment === '' && $rating !== null) {
                $comment = 'Calificación verificada en Google (' . $rating . '/5 estrellas).';
            }

            if ($author === '' || $comment === '') {
                continue;
            }
            if ($rating === null) {
                $rating = 5;
            }

            $photo = self::firstNonEmptyString([
                $row['profile_photo_url'] ?? null,
                $row['author_photo'] ?? null,
                $row['author_image'] ?? null,
                $row['reviewer_photo_url'] ?? null,
                $row['authorAttribution']['photoUri'] ?? null,
                $row['reviewer']['profilePhotoUrl'] ?? null,
                $row['user']['thumbnail'] ?? null,
                $row['avatar'] ?? null,
                $row['foto'] ?? null,
            ]);
            $authorUrl = self::firstNonEmptyString([
                $row['author_url'] ?? null,
                $row['author_link'] ?? null,
                $row['review_link'] ?? null,
                $row['authorAttribution']['uri'] ?? null,
                $row['user']['link'] ?? null,
            ]);
            $relTime = self::firstNonEmptyString([
                $row['relative_time_description'] ?? null,
                $row['relativePublishTimeDescription'] ?? null,
                $row['date'] ?? null,
                $row['fecha_relativa'] ?? null,
            ]);

            $reviewedAt = self::parseReviewDate($row);

            $extId = self::firstNonEmptyString([
                $row['reviewId'] ?? null,
                $row['review_id'] ?? null,
                $row['google_review_id'] ?? null,
                (isset($row['name']) && is_string($row['name']) && preg_match('#^(places|accounts)/#i', $row['name'])) ? $row['name'] : null,
            ]);

            $normalized[] = [
                'google_review_id' => self::makeStableReviewId($extId, $author, $comment),
                'author_name' => $author,
                'author_photo' => $photo !== '' ? $photo : null,
                'author_url' => $authorUrl !== '' ? $authorUrl : null,
                'rating' => $rating,
                'comment' => $comment,
                'relative_time_description' => $relTime !== '' ? $relTime : null,
                'reviewed_at' => $reviewedAt,
            ];
        }

        if (empty($normalized)) {
            return [
                'ok' => false,
                'message' => 'No se encontraron reseñas válidas con autor y comentario dentro del JSON. Verifica que cada elemento incluya autor (ej. "author_name") y comentario (ej. "comment" o "text"), o pulsa "Cargar ejemplo JSON".',
            ];
        }

        $stats = self::upsertNormalizedReviews($normalized, $cfg);
        return [
            'ok' => true,
            'created' => $stats['created'],
            'updated' => $stats['updated'],
            'skipped' => $stats['skipped'],
            'message' => sprintf(
                'Importación completada: %d reseñas nuevas agregadas, %d actualizadas, %d omitidas.',
                $stats['created'],
                $stats['updated'],
                $stats['skipped']
            ),
        ];
    }

    private static function extractReviewArray(array $decoded): array
    {
        if (isset($decoded['result']['reviews']) && is_array($decoded['result']['reviews'])) {
            return $decoded['result']['reviews'];
        }
        if (isset($decoded['place_results']['reviews']) && is_array($decoded['place_results']['reviews'])) {
            return $decoded['place_results']['reviews'];
        }
        foreach (['reviews', 'data', 'items', 'results'] as $wrapperKey) {
            if (isset($decoded[$wrapperKey]) && is_array($decoded[$wrapperKey])) {
                $inner = $decoded[$wrapperKey];
                // Soportar Outscraper `data: [[ {...}, {...} ]]` o `[{ reviews_data: [...] }]`
                if (isset($inner[0]) && is_array($inner[0]) && isset($inner[0]['reviews_data']) && is_array($inner[0]['reviews_data'])) {
                    return $inner[0]['reviews_data'];
                }
                if (isset($inner[0]) && is_array($inner[0]) && isset($inner[0][0]) && is_array($inner[0][0])) {
                    return $inner[0];
                }
                return $inner;
            }
        }
        // Soportar array de lugares donde cada lugar tiene `reviews` o `reviews_data`
        if (isset($decoded[0]) && is_array($decoded[0])) {
            if (isset($decoded[0]['reviews_data']) && is_array($decoded[0]['reviews_data'])) {
                $merged = [];
                foreach ($decoded as $place) {
                    if (isset($place['reviews_data']) && is_array($place['reviews_data'])) {
                        $merged = array_merge($merged, $place['reviews_data']);
                    }
                }
                return $merged;
            }
            if (isset($decoded[0]['reviews']) && is_array($decoded[0]['reviews'])) {
                $merged = [];
                foreach ($decoded as $place) {
                    if (isset($place['reviews']) && is_array($place['reviews'])) {
                        $merged = array_merge($merged, $place['reviews']);
                    }
                }
                return $merged;
            }
            return $decoded;
        }
        // Soportar un único objeto de reseña `{ "author_name": "...", "comment": "..." }`
        return [$decoded];
    }

    private static function firstNonEmptyString(array $candidates): string
    {
        foreach ($candidates as $val) {
            if (is_string($val) || is_numeric($val)) {
                $s = trim((string) $val);
                if ($s !== '') {
                    return $s;
                }
            }
        }
        return '';
    }

    private static function parseStarRating($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            $n = (int) round((float) $value);
            return ($n >= 1 && $n <= 5) ? $n : null;
        }
        if (is_string($value)) {
            $up = strtoupper(trim($value));
            $map = [
                'ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5,
                'UNO' => 1, 'DOS' => 2, 'TRES' => 3, 'CUATRO' => 4, 'CINCO' => 5,
            ];
            if (isset($map[$up])) {
                return $map[$up];
            }
            if (preg_match('/([1-5])/', $up, $m)) {
                return (int) $m[1];
            }
        }
        return null;
    }

    private static function parseReviewDate(array $row): ?Carbon
    {
        foreach (['time', 'review_timestamp'] as $tsKey) {
            if (!empty($row[$tsKey]) && is_numeric($row[$tsKey])) {
                $ts = (int) $row[$tsKey];
                if ($ts > 1000000000000) {
                    $ts = (int) floor($ts / 1000);
                }
                try {
                    return Carbon::createFromTimestamp($ts);
                } catch (\Throwable $e) {
                }
            }
        }
        foreach (['publishTime', 'createTime', 'updateTime', 'reviewed_at', 'review_datetime_utc', 'publishedAtDate', 'fecha'] as $dKey) {
            if (!empty($row[$dKey]) && is_string($row[$dKey])) {
                try {
                    return Carbon::parse($row[$dKey]);
                } catch (\Throwable $e) {
                }
            }
        }
        return null;
    }

    private static function fetchViaPlacesNewV1(string $placeId, string $apiKey): array
    {
        $url = 'https://places.googleapis.com/v1/places/' . rawurlencode($placeId) . '?languageCode=es';
        $siteOrigin = rtrim((string) config('app.url', 'https://consultamisinmuebles.com'), '/');
        if ($siteOrigin === '' || stripos($siteOrigin, 'localhost') !== false || stripos($siteOrigin, '127.0.0.1') !== false) {
            $siteOrigin = 'https://consultamisinmuebles.com';
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_REFERER => $siteOrigin . '/',
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-Goog-Api-Key: ' . $apiKey,
                'X-Goog-FieldMask: id,displayName,rating,userRatingCount,googleMapsUri,reviews',
                'Accept: application/json',
                'Origin: ' . $siteOrigin,
            ],
        ]);
        $body = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($code !== 200 || $body === '') {
            return self::formatPlacesV1Error($code, $body, $err);
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            return ['ok' => false, 'error_code' => 'INVALID_JSON', 'message' => 'Respuesta JSON inválida desde Google Places API (New v1).'];
        }

        return self::parsePlacesV1PlaceObject($data, 'Places API (New v1)');
    }

    /**
     * Búsqueda automática de negocio y reseñas usando Google Places API (New v1) Text Search
     * como respaldo cuando el Place ID guardado necesite actualizarse.
     */
    private static function fetchViaPlacesSearchTextNewV1(string $textQuery, string $apiKey): array
    {
        $siteOrigin = rtrim((string) config('app.url', 'https://consultamisinmuebles.com'), '/');
        if ($siteOrigin === '' || stripos($siteOrigin, 'localhost') !== false || stripos($siteOrigin, '127.0.0.1') !== false) {
            $siteOrigin = 'https://consultamisinmuebles.com';
        }

        $payload = json_encode([
            'textQuery' => trim($textQuery),
            'languageCode' => 'es',
            'maxResultCount' => 1,
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init('https://places.googleapis.com/v1/places:searchText');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_REFERER => $siteOrigin . '/',
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-Goog-Api-Key: ' . $apiKey,
                'X-Goog-FieldMask: places.id,places.displayName,places.rating,places.userRatingCount,places.googleMapsUri,places.reviews',
                'Accept: application/json',
                'Origin: ' . $siteOrigin,
            ],
        ]);
        $body = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($code !== 200 || $body === '') {
            return self::formatPlacesV1Error($code, $body, $err);
        }

        $data = json_decode($body, true);
        $place = is_array($data['places'][0] ?? null) ? $data['places'][0] : null;
        if (!$place) {
            return ['ok' => false, 'error_code' => 'NOT_FOUND', 'message' => 'No se encontró el perfil del negocio en Google Places API (New v1).'];
        }

        return self::parsePlacesV1PlaceObject($place, 'Places API (New v1 · Search)');
    }

    private static function parsePlacesV1PlaceObject(array $data, string $apiVersion): array
    {
        $reviews = [];
        foreach (($data['reviews'] ?? []) as $rev) {
            $author = trim((string) ($rev['authorAttribution']['displayName'] ?? 'Cliente Google'));
            $comment = trim((string) ($rev['text']['text'] ?? ($rev['originalText']['text'] ?? '')));
            if ($comment === '') {
                $comment = 'Calificación verificada en Google (' . (int) ($rev['rating'] ?? 5) . '/5 estrellas).';
            }
            $reviewedAt = null;
            if (!empty($rev['publishTime'])) {
                try {
                    $reviewedAt = Carbon::parse((string) $rev['publishTime']);
                } catch (\Throwable $e) {
                }
            }
            $reviews[] = [
                'google_review_id' => self::makeStableReviewId((string) ($rev['name'] ?? ''), $author, $comment),
                'author_name' => $author,
                'author_photo' => $rev['authorAttribution']['photoUri'] ?? null,
                'author_url' => $rev['authorAttribution']['uri'] ?? null,
                'rating' => max(1, min(5, (int) ($rev['rating'] ?? 5))),
                'comment' => $comment,
                'relative_time_description' => $rev['relativePublishTimeDescription'] ?? null,
                'reviewed_at' => $reviewedAt,
            ];
        }

        return [
            'ok' => true,
            'api_version' => $apiVersion,
            'place_id' => $data['id'] ?? null,
            'business_name' => $data['displayName']['text'] ?? null,
            'rating' => isset($data['rating']) ? (float) $data['rating'] : null,
            'total_reviews' => isset($data['userRatingCount']) ? (int) $data['userRatingCount'] : null,
            'google_maps_uri' => $data['googleMapsUri'] ?? null,
            'reviews' => $reviews,
        ];
    }

    private static function formatPlacesV1Error(int $httpCode, string $body, string $curlErr): array
    {
        $decoded = json_decode($body, true);
        $rawMsg = trim((string) ($decoded['error']['message'] ?? ($curlErr ?: "HTTP {$httpCode}")));
        $status = strtoupper((string) ($decoded['error']['status'] ?? ''));
        $reason = '';

        foreach (($decoded['error']['details'] ?? []) as $det) {
            if (!empty($det['reason'])) {
                $reason = strtoupper((string) $det['reason']);
                break;
            }
        }

        if ($reason === 'SERVICE_DISABLED' || stripos($rawMsg, 'has not been used in project') !== false || stripos($rawMsg, 'is disabled') !== false) {
            return [
                'ok' => false,
                'error_code' => 'SERVICE_DISABLED',
                'message' => 'Places API (New) aún no está habilitada en tu proyecto de Google Cloud. Habilítala en https://console.cloud.google.com/apis/library/places.googleapis.com, espera 1 minuto y vuelve a pulsar "Extraer de Google Reviews". Detalle Google: ' . $rawMsg,
            ];
        }
        if ($reason === 'API_KEY_INVALID' || stripos($rawMsg, 'API key not valid') !== false) {
            return [
                'ok' => false,
                'error_code' => 'API_KEY_INVALID',
                'message' => 'La Google Places API Key no es válida. Verifica en Google Cloud -> Credenciales que hayas copiado la Clave de API completa (empieza por AIzaSy...) sin espacios.',
            ];
        }
        if ($reason === 'API_KEY_HTTP_REFERRER_BLOCKED' || stripos($rawMsg, 'referer') !== false) {
            return [
                'ok' => false,
                'error_code' => 'HTTP_REFERRER_BLOCKED',
                'message' => 'Tu API Key tiene restricción de sitios web (HTTP Referer) que bloquea llamadas del servidor. En Google Cloud -> Credenciales -> edita tu API Key -> Restricciones de aplicación: selecciona "Ninguna" (y en Restricciones de API marca solo "Places API (New)"). Detalle: ' . $rawMsg,
            ];
        }
        if ($reason === 'API_KEY_IP_ADDRESS_BLOCKED') {
            return [
                'ok' => false,
                'error_code' => 'IP_BLOCKED',
                'message' => 'Tu API Key tiene restricción por dirección IP y bloquea la IP del servidor. En Google Cloud -> Credenciales -> Restricciones de aplicación selecciona "Ninguna" o agrega la IP del servidor.',
            ];
        }
        if ($reason === 'API_KEY_SERVICE_BLOCKED' || stripos($rawMsg, 'not authorized to use this service') !== false) {
            return [
                'ok' => false,
                'error_code' => 'SERVICE_BLOCKED',
                'message' => 'Tu API Key tiene "Restricciones de API" y no incluye "Places API (New)". Edita la clave en Google Cloud -> Credenciales y añade "Places API (New)" en Restricciones de API.',
            ];
        }
        if ($reason === 'BILLING_DISABLED' || stripos($rawMsg, 'billing') !== false) {
            return [
                'ok' => false,
                'error_code' => 'BILLING_DISABLED',
                'message' => 'Google Cloud solicita vincular una cuenta de facturación al proyecto para activar Places API (New) (incluye crédito mensual gratuito de Google Maps Platform). Detalle: ' . $rawMsg,
            ];
        }
        if ($status === 'NOT_FOUND' || ($status === 'INVALID_ARGUMENT' && stripos($rawMsg, 'place') !== false)) {
            return [
                'ok' => false,
                'error_code' => $status === 'NOT_FOUND' ? 'NOT_FOUND' : 'PLACE_ID_INVALID',
                'message' => 'Google Places API (New v1): Place ID no encontrado (' . $rawMsg . ').',
            ];
        }

        return [
            'ok' => false,
            'error_code' => $reason ?: ($status ?: 'HTTP_' . $httpCode),
            'message' => 'Google Places API (New v1) [HTTP ' . $httpCode . ']: ' . $rawMsg,
        ];
    }

    private static function makeStableReviewId(string $externalId, string $author, string $comment): string
    {
        $seed = trim($externalId) !== ''
            ? $externalId
            : (mb_strtolower(trim($author), 'UTF-8') . '|' . mb_strtolower(mb_substr(trim($comment), 0, 120, 'UTF-8'), 'UTF-8'));
        return 'gr_' . substr(sha1($seed), 0, 32);
    }

    private static function upsertNormalizedReviews(array $reviews, array $cfg): array
    {
        $created = 0;
        $updated = 0;
        $skipped = 0;
        $minRating = max(1, min(5, (int) ($cfg['min_rating'] ?? 1)));
        $defaultActive = !empty($cfg['auto_publish']) ? 'Si' : 'No';
        $defaultPlacement = in_array($cfg['default_placement'] ?? 'both', ['home', 'nosotros', 'both'], true)
            ? $cfg['default_placement']
            : 'both';

        foreach ($reviews as $item) {
            if ((int) $item['rating'] < $minRating) {
                $skipped++;
                continue;
            }
            $existing = Review::withTrashed()
                ->where('google_review_id', $item['google_review_id'])
                ->first();

            if ($existing) {
                // Conservar el estado `active` / `placement` / `featured` elegido por el administrador
                $existing->author_name = $item['author_name'];
                if (!empty($item['author_photo'])) {
                    $existing->author_photo = $item['author_photo'];
                }
                if (!empty($item['author_url'])) {
                    $existing->author_url = $item['author_url'];
                }
                $existing->rating = $item['rating'];
                $existing->comment = $item['comment'];
                $existing->relative_time_description = $item['relative_time_description'];
                if ($item['reviewed_at']) {
                    $existing->reviewed_at = $item['reviewed_at'];
                }
                $existing->save();
                $updated++;
            } else {
                Review::create([
                    'source' => 'google',
                    'google_review_id' => $item['google_review_id'],
                    'author_name' => $item['author_name'],
                    'author_role' => 'Reseña Verificada de Google',
                    'author_photo' => $item['author_photo'],
                    'author_url' => $item['author_url'],
                    'rating' => $item['rating'],
                    'comment' => $item['comment'],
                    'relative_time_description' => $item['relative_time_description'],
                    'reviewed_at' => $item['reviewed_at'] ?: Carbon::now(),
                    'placement' => $defaultPlacement,
                    'featured' => $item['rating'] >= 5 ? 'Si' : 'No',
                    'display_order' => 50,
                    'active' => $defaultActive,
                    'created_by' => auth()->id() ?: 1,
                ]);
                $created++;
            }
        }

        return compact('created', 'updated', 'skipped');
    }
}
