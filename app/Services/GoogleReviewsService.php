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

        // Intento 1: Google Places API (New v1)
        $fetched = self::fetchViaPlacesNewV1($placeId, $apiKey);

        // Intento 2 (fallback): Google Places API (Legacy Details)
        if (!$fetched['ok']) {
            $legacy = self::fetchViaPlacesLegacy($placeId, $apiKey);
            if ($legacy['ok']) {
                $fetched = $legacy;
            } else {
                $errMsg = $legacy['message'] ?: $fetched['message'];
                self::saveConfig(['last_sync_status' => 'Error: ' . $errMsg]);
                return ['ok' => false, 'message' => $errMsg];
            }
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
     * Importa reseñas en lote desde un JSON (Google Places, Google Takeout, Outscraper o formato simple).
     */
    public static function importFromJson(string $rawJson, ?array $overrideCfg = null): array
    {
        Review::seedLegacyFrontendTestimonials();
        $cfg = $overrideCfg ? array_merge(self::loadConfig(), $overrideCfg) : self::loadConfig();

        $decoded = json_decode(trim($rawJson), true);
        if (!is_array($decoded)) {
            return ['ok' => false, 'message' => 'El texto pegado no es un JSON válido.'];
        }

        // Soportar tanto raíz array `[...]` como objeto `{ "reviews": [...] }` o `{ "result": { "reviews": [...] } }`
        $list = $decoded;
        if (isset($decoded['result']['reviews']) && is_array($decoded['result']['reviews'])) {
            $list = $decoded['result']['reviews'];
        } elseif (isset($decoded['reviews']) && is_array($decoded['reviews'])) {
            $list = $decoded['reviews'];
        }

        $normalized = [];
        foreach ($list as $row) {
            if (!is_array($row)) {
                continue;
            }
            $author = trim((string) (
                $row['author_name']
                ?? $row['authorName']
                ?? ($row['authorAttribution']['displayName'] ?? '')
                ?? ($row['reviewer']['displayName'] ?? '')
                ?? $row['author']
                ?? $row['name']
                ?? ''
            ));
            $rawText = is_array($row['text'] ?? null)
                ? ($row['text']['text'] ?? '')
                : ($row['text'] ?? '');
            $rawOrigText = is_array($row['originalText'] ?? null)
                ? ($row['originalText']['text'] ?? '')
                : ($row['originalText'] ?? '');
            $comment = trim((string) (
                $row['comment']
                ?? ($rawText !== '' ? $rawText : null)
                ?? ($rawOrigText !== '' ? $rawOrigText : null)
                ?? $row['review_text']
                ?? ''
            ));
            if ($author === '' || $comment === '') {
                continue;
            }
            $rating = (int) ($row['rating'] ?? $row['starRating'] ?? $row['stars'] ?? 5);
            if ($rating < 1 || $rating > 5) {
                $rating = 5;
            }

            $photo = trim((string) (
                $row['profile_photo_url']
                ?? $row['author_photo']
                ?? ($row['authorAttribution']['photoUri'] ?? '')
                ?? ($row['reviewer']['profilePhotoUrl'] ?? '')
                ?? ''
            ));
            $authorUrl = trim((string) (
                $row['author_url']
                ?? ($row['authorAttribution']['uri'] ?? '')
                ?? ''
            ));
            $relTime = trim((string) (
                $row['relative_time_description']
                ?? $row['relativePublishTimeDescription']
                ?? ''
            ));

            $reviewedAt = null;
            if (!empty($row['time']) && is_numeric($row['time'])) {
                $reviewedAt = Carbon::createFromTimestamp((int) $row['time']);
            } elseif (!empty($row['publishTime'])) {
                try {
                    $reviewedAt = Carbon::parse((string) $row['publishTime']);
                } catch (\Throwable $e) {
                }
            } elseif (!empty($row['reviewed_at'])) {
                try {
                    $reviewedAt = Carbon::parse((string) $row['reviewed_at']);
                } catch (\Throwable $e) {
                }
            }

            $extId = trim((string) ($row['name'] ?? $row['review_id'] ?? $row['google_review_id'] ?? ''));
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
            return ['ok' => false, 'message' => 'No se encontraron reseñas válidas con autor y comentario dentro del JSON.'];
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

    private static function fetchViaPlacesNewV1(string $placeId, string $apiKey): array
    {
        $url = 'https://places.googleapis.com/v1/places/' . rawurlencode($placeId) . '?languageCode=es';
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'X-Goog-Api-Key: ' . $apiKey,
                'X-Goog-FieldMask: displayName,rating,userRatingCount,googleMapsUri,reviews',
                'Accept: application/json',
            ],
        ]);
        $body = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($code !== 200 || $body === '') {
            $decoded = json_decode($body, true);
            $apiErr = $decoded['error']['message'] ?? ($err ?: "HTTP {$code}");
            return ['ok' => false, 'message' => 'Places API v1: ' . $apiErr];
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            return ['ok' => false, 'message' => 'Respuesta JSON inválida desde Places API v1.'];
        }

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
            'api_version' => 'Places API New v1',
            'business_name' => $data['displayName']['text'] ?? null,
            'rating' => isset($data['rating']) ? (float) $data['rating'] : null,
            'total_reviews' => isset($data['userRatingCount']) ? (int) $data['userRatingCount'] : null,
            'google_maps_uri' => $data['googleMapsUri'] ?? null,
            'reviews' => $reviews,
        ];
    }

    private static function fetchViaPlacesLegacy(string $placeId, string $apiKey): array
    {
        $url = 'https://maps.googleapis.com/maps/api/place/details/json?' . http_build_query([
            'place_id' => $placeId,
            'fields' => 'name,rating,user_ratings_total,reviews,url',
            'language' => 'es',
            'reviews_sort' => 'newest',
            'key' => $apiKey,
        ]);
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $body = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($code !== 200 || $body === '') {
            return ['ok' => false, 'message' => 'Places API Legacy: ' . ($err ?: "HTTP {$code}")];
        }

        $data = json_decode($body, true);
        if (!is_array($data) || ($data['status'] ?? '') !== 'OK') {
            $status = $data['status'] ?? 'UNKNOWN';
            $msg = $data['error_message'] ?? $status;
            return ['ok' => false, 'message' => 'Google Places API (' . $status . '): ' . $msg];
        }

        $res = $data['result'] ?? [];
        $reviews = [];
        foreach (($res['reviews'] ?? []) as $rev) {
            $author = trim((string) ($rev['author_name'] ?? 'Cliente Google'));
            $comment = trim((string) ($rev['text'] ?? ''));
            if ($comment === '') {
                $comment = 'Calificación verificada en Google (' . (int) ($rev['rating'] ?? 5) . '/5 estrellas).';
            }
            $reviewedAt = !empty($rev['time']) && is_numeric($rev['time'])
                ? Carbon::createFromTimestamp((int) $rev['time'])
                : null;
            $reviews[] = [
                'google_review_id' => self::makeStableReviewId((string) (($rev['author_url'] ?? '') . '|' . ($rev['time'] ?? '')), $author, $comment),
                'author_name' => $author,
                'author_photo' => $rev['profile_photo_url'] ?? null,
                'author_url' => $rev['author_url'] ?? null,
                'rating' => max(1, min(5, (int) ($rev['rating'] ?? 5))),
                'comment' => $comment,
                'relative_time_description' => $rev['relative_time_description'] ?? null,
                'reviewed_at' => $reviewedAt,
            ];
        }

        return [
            'ok' => true,
            'api_version' => 'Places API Legacy',
            'business_name' => $res['name'] ?? null,
            'rating' => isset($res['rating']) ? (float) $res['rating'] : null,
            'total_reviews' => isset($res['user_ratings_total']) ? (int) $res['user_ratings_total'] : null,
            'google_maps_uri' => $res['url'] ?? null,
            'reviews' => $reviews,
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
