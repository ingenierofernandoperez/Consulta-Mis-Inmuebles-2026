<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FormSpamShield
{
    /**
     * Genera los campos criptográficos firmados para insertar en cualquier formulario público.
     */
    public static function generateTokenData(string $formKey): array
    {
        $ts = time();
        $nonce = Str::random(20);
        $sig = self::sign($formKey, $ts, $nonce);
        $sliderProof = self::signSlider($formKey, $ts, $nonce);

        return [
            'form_key' => $formKey,
            'ts' => $ts,
            'nonce' => $nonce,
            'sig' => $sig,
            'slider_proof' => $sliderProof,
        ];
    }

    public static function sign(string $formKey, int $ts, string $nonce): string
    {
        $secret = (string) (config('app.key') ?: env('APP_KEY', 'cmi-shield-fallback'));
        return hash_hmac('sha256', $formKey . '|' . $ts . '|' . $nonce, $secret);
    }

    public static function signSlider(string $formKey, int $ts, string $nonce): string
    {
        $secret = (string) (config('app.key') ?: env('APP_KEY', 'cmi-shield-fallback'));
        return hash_hmac('sha256', 'slider|' . $formKey . '|' . $ts . '|' . $nonce, $secret);
    }

    /**
     * Evalúa una petición pública y devuelve:
     *   ['allowed' => true]
     * o bien:
     *   ['allowed' => false, 'silent' => bool, 'reason' => string, 'user_message' => string]
     *
     * silent = true  -> bot claro (descarte silencioso sin guardar BD ni enviar correo)
     * silent = false -> error recuperable de usuario humano (mostrar mensaje amigable)
     */
    public static function inspect(Request $request, string $formKey, array $options = []): array
    {
        $requireSlider = (bool) ($options['require_slider'] ?? false);
        $requireRecaptcha = (bool) ($options['require_recaptcha'] ?? false);
        $requireMessage = (bool) ($options['require_message'] ?? true);
        $requirePhone = (bool) ($options['require_phone'] ?? false);
        $minSeconds = (int) ($options['min_seconds'] ?? 3);

        $ip = (string) $request->ip();

        // 0. IP previamente bloqueada por intentos reiterados de spam (ban automático 24h)
        if ($ip !== '' && Cache::has('cmi_spam_ban:' . $ip)) {
            self::logBlocked($request, $formKey, 'ip_banned_24h', true);
            return self::deny(true, 'ip_banned_24h', 'Solicitud bloqueada por seguridad.');
        }

        // 1. Trampas Honeypot (clásica + señuelos ocultos fuera de pantalla)
        foreach (['honeypot_agent_name', 'website_url', 'company_fax'] as $trap) {
            if (trim((string) $request->input($trap, '')) !== '') {
                self::recordStrike($ip);
                self::logBlocked($request, $formKey, 'honeypot:' . $trap, true);
                return self::deny(true, 'honeypot:' . $trap, 'Solicitud bloqueada.');
            }
        }

        // 2. Verificación de firma HMAC + ventana de tiempo + nonce de un solo uso
        $ts = (int) $request->input('_cmi_ts', 0);
        $nonce = trim((string) $request->input('_cmi_nonce', ''));
        $sig = trim((string) $request->input('_cmi_sig', ''));

        if ($ts <= 0 || $nonce === '' || $sig === '') {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'missing_shield_token', true);
            return self::deny(true, 'missing_shield_token', 'Token de seguridad ausente.');
        }

        $expectedSig = self::sign($formKey, $ts, $nonce);
        if (!hash_equals($expectedSig, $sig)) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'invalid_shield_signature', true);
            return self::deny(true, 'invalid_shield_signature', 'Token de seguridad inválido.');
        }

        $elapsed = time() - $ts;
        if ($elapsed < $minSeconds) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'submitted_too_fast:' . $elapsed . 's', true);
            return self::deny(true, 'submitted_too_fast', 'Envío demasiado rápido.');
        }

        if ($elapsed > 14400) {
            self::logBlocked($request, $formKey, 'expired_form_token:' . $elapsed . 's', false);
            return self::deny(false, 'expired_form_token', 'El formulario expiró por inactividad. Por favor recarga la página e inténtalo de nuevo.');
        }

        // Nonce de un solo uso (impide reenvío automatizado con el mismo token)
        if (!Cache::add('cmi_spam_nonce:' . sha1($formKey . '|' . $nonce), 1, 14400)) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'replayed_nonce', true);
            return self::deny(true, 'replayed_nonce', 'Este formulario ya fue enviado.');
        }

        // 3. Verificación servidor-lado de SliderCaptcha (cuando el formulario lo usa)
        if ($requireSlider) {
            $sliderToken = trim((string) $request->input('_cmi_slider_token', ''));
            $expectedSlider = self::signSlider($formKey, $ts, $nonce);
            if ($sliderToken === '' || !hash_equals($expectedSlider, $sliderToken)) {
                self::recordStrike($ip);
                self::logBlocked($request, $formKey, 'slider_captcha_unverified', false);
                return self::deny(false, 'slider_captcha_unverified', 'Por favor desliza y completa el rompecabezas de verificación antes de enviar el mensaje.');
            }
        }

        // 4. Verificación servidor-lado de Google reCAPTCHA (cuando existe secret y se solicita)
        if ($requireRecaptcha) {
            $secretKey = (string) (config('services.recaptcha.secret_key') ?: env('RECAPTCHA_SECRET_KEY', ''));
            $recaptchaResponse = trim((string) $request->input('g-recaptcha-response', ''));

            if ($secretKey !== '') {
                if ($recaptchaResponse === '') {
                    self::recordStrike($ip);
                    self::logBlocked($request, $formKey, 'recaptcha_missing', false);
                    return self::deny(false, 'recaptcha_missing', 'No se pudo validar la verificación anti-robots (reCAPTCHA). Recarga la página e inténtalo nuevamente.');
                }

                $rcResult = self::verifyGoogleRecaptcha($secretKey, $recaptchaResponse, $ip);
                if ($rcResult['verified'] === false) {
                    self::recordStrike($ip);
                    self::logBlocked($request, $formKey, 'recaptcha_failed:' . $rcResult['reason'], true);
                    return self::deny(true, 'recaptcha_failed', 'Verificación anti-robots rechazada.');
                }
            }
        }

        // 5. Extracción y análisis profundo de contenido (Anti-Phishing / Anti-Spam)
        $nameField = (string) ($options['name_field'] ?? '');
        $name = trim((string) ($nameField !== '' ? $request->input($nameField, '') : ''));
        if ($name === '') {
            foreach (['name', 'full_name', 'fullname', 'nombre'] as $nf) {
                $cand = trim((string) $request->input($nf, ''));
                if ($cand !== '') {
                    $name = $cand;
                    break;
                }
            }
        }
        $email = trim((string) $request->input('email', ''));
        $phone = trim((string) ($request->input('phone') ?: ($request->input('movil') ?: $request->input('celular', ''))));
        $subject = trim((string) $request->input('subject', ''));
        $message = trim((string) ($request->input('message') ?: ($request->input('notes') ?: $request->input('comments', ''))));
        $date = trim((string) $request->input('date', ''));

        // 5a. Inyección de cabeceras de correo (CRLF / BCC / CC)
        $headerCheck = $name . ' ' . $email . ' ' . $subject;
        if (preg_match('/(\r|\n|%0a|%0d|\bbcc\s*:|\bcc\s*:|\bcontent-type\s*:|\bmime-version\s*:)/i', $headerCheck)) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'email_header_injection', true);
            return self::deny(true, 'email_header_injection', 'Contenido no permitido.');
        }

        // 5b. Email válido y bloqueo de dominios de spam/desechables conocidos
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return self::deny(false, 'invalid_email', 'Por favor ingresa un correo electrónico válido.');
        }

        $emailDomain = strtolower((string) substr(strrchr($email, '@') ?: '', 1));
        $blockedDomains = [
            'mail.ru', 'bk.ru', 'inbox.ru', 'list.ru', 'internet.ru', 'yandex.ru', 'ya.ru', 'rambler.ru',
            'mailinator.com', 'guerrillamail.com', 'tempmail.com', '10minutemail.com', 'yopmail.com',
            'sharklasers.com', 'trashmail.com', 'dispostable.com', 'fakeinbox.com', 'getnada.com',
            'maildrop.cc', 'throwawaymail.com', 'mohmal.com', 'temp-mail.org', 'nadukeo.buzz',
        ];
        if (in_array($emailDomain, $blockedDomains, true) || preg_match('/\.(ru|su|buzz|xyz|top|click|loan|gq|tk|ml|cf|pw|cfd|sbs|cyou)$/i', $emailDomain)) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'blocked_email_domain:' . $emailDomain, true);
            return self::deny(true, 'blocked_email_domain', 'Dominio de correo no permitido.');
        }

        // 5c. Bloqueo de alfabetos no latinos (cirílico ruso, árabe, chino, japonés, coreano, griego, hebreo, tailandés)
        $fullText = $name . "\n" . $subject . "\n" . $message;
        if (preg_match('/[\x{0400}-\x{04FF}\x{0500}-\x{052F}\x{0600}-\x{06FF}\x{0370}-\x{03FF}\x{0590}-\x{05FF}\x{4E00}-\x{9FFF}\x{3040}-\x{30FF}\x{AC00}-\x{D7AF}\x{0E00}-\x{0E7F}]/u', $fullText)) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'non_latin_script_detected', true);
            return self::deny(true, 'non_latin_script_detected', 'Mensaje rechazado por seguridad.');
        }

        // 5d. Bloqueo de URLs, enlaces acortados, HTML y TLDs de phishing en formularios de contacto
        if (self::containsPhishingOrUrls($fullText)) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'url_or_phishing_link', true);
            return self::deny(true, 'url_or_phishing_link', 'Por seguridad no se permiten enlaces web ni código HTML en el mensaje.');
        }

        // 5e. Palabras clave típicas de phishing, estafas y bots de spam
        if (self::containsSpamKeywords($fullText)) {
            self::recordStrike($ip);
            self::logBlocked($request, $formKey, 'spam_phishing_keywords', true);
            return self::deny(true, 'spam_phishing_keywords', 'Mensaje bloqueado por filtro anti-spam.');
        }

        // 5f. Validación de nombre real
        if (mb_strlen($name, 'UTF-8') < 2 || mb_strlen($name, 'UTF-8') > 180 || !preg_match('/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]/u', $name)) {
            return self::deny(false, 'invalid_name', 'Por favor ingresa un nombre válido.');
        }

        // 5g. Validación de teléfono (evitar números basura de bots)
        if ($requirePhone || $phone !== '') {
            $digits = preg_replace('/\D+/', '', $phone);
            if (strlen($digits) < 7 || strlen($digits) > 13 || preg_match('/^(\d)\1{6,}$/', $digits)) {
                return self::deny(false, 'invalid_phone', 'Por favor ingresa un número de celular o teléfono válido (ej: 3203052255).');
            }
            // Detectar números de 11 dígitos típicos de bots rusos (87..., 89..., 79...) sin código +57
            if (strlen($digits) === 11 && preg_match('/^(87|88|89|79)/', $digits)) {
                self::recordStrike($ip);
                self::logBlocked($request, $formKey, 'suspicious_bot_phone:' . $digits, true);
                return self::deny(true, 'suspicious_bot_phone', 'Número de teléfono no válido.');
            }
        }

        // 5h. Validación de mensaje (si el formulario lo requiere)
        if ($requireMessage) {
            if (mb_strlen($message, 'UTF-8') < 6 || mb_strlen($message, 'UTF-8') > 4000) {
                return self::deny(false, 'invalid_message_length', 'Por favor escribe un mensaje claro de al menos 6 caracteres.');
            }
        }

        // 5i. Validación de fecha de cita (bloquea fechas absurdas como 1987-08-07!)
        if ($date !== '') {
            try {
                $parsedDate = Carbon::parse($date)->startOfDay();
                $minDate = Carbon::today()->subDay();
                $maxDate = Carbon::today()->addYears(2);
                if ($parsedDate->lt($minDate) || $parsedDate->gt($maxDate)) {
                    if ($parsedDate->year < 2020) {
                        self::recordStrike($ip);
                        self::logBlocked($request, $formKey, 'absurd_bot_date:' . $date, true);
                        return self::deny(true, 'absurd_bot_date', 'Fecha de cita inválida.');
                    }
                    return self::deny(false, 'invalid_appointment_date', 'La fecha de la cita debe ser actual o futura.');
                }
            } catch (\Throwable $e) {
                self::recordStrike($ip);
                self::logBlocked($request, $formKey, 'malformed_date:' . $date, true);
                return self::deny(true, 'malformed_date', 'Formato de fecha inválido.');
            }
        }

        // 6. Control de duplicados y frecuencia por IP (máx 3 envíos válidos cada 15 min por IP)
        if ($ip !== '') {
            $rateKey = 'cmi_form_rate:' . $ip;
            $hits = (int) Cache::get($rateKey, 0);
            if ($hits >= 3) {
                self::logBlocked($request, $formKey, 'ip_rate_limit_15m', false);
                return self::deny(false, 'ip_rate_limit_15m', 'Has enviado varios mensajes recientemente. Por favor espera unos minutos o escríbenos directamente por WhatsApp.');
            }
            Cache::put($rateKey, $hits + 1, 900);
        }

        $dupHash = sha1(strtolower($email) . '|' . strtolower(preg_replace('/\s+/', ' ', $message)));
        if (!Cache::add('cmi_form_dup:' . $dupHash, 1, 1800)) {
            self::logBlocked($request, $formKey, 'duplicate_submission', true);
            return self::deny(true, 'duplicate_submission', 'Mensaje duplicado.');
        }

        return ['allowed' => true];
    }

    protected static function containsPhishingOrUrls(string $text): bool
    {
        $patterns = [
            '/https?:\/\//i',
            '/\bwww\.[a-z0-9\-]+\.[a-z]{2,}/i',
            '/\[url\b|<a\s+href|<script|<iframe/i',
            '/\b[a-z0-9\-]{2,}\.(buzz|ru|su|xyz|top|click|loan|gq|tk|ml|cf|pw|work|online|site|icu|vip|cfd|sbs|shop|cyou|monster|info|biz|cc|me|ly|gl|to)\b(\/|\s|$)/i',
            '/\b(bit\.ly|tinyurl\.com|t\.me|rb\.gy|cutt\.ly|shorturl\.at|ow\.ly|goo\.gl|is\.gd)\b/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return true;
            }
        }

        return false;
    }

    protected static function containsSpamKeywords(string $text): bool
    {
        $lower = mb_strtolower($text, 'UTF-8');
        $keywords = [
            'bitcoin', 'usdt', 'ethereum', 'crypto', 'cryptocurrency', 'binance', 'forex', 'binary option',
            'casino', 'slot machine', 'jackpot', 'lottery', 'million dollars', 'inheritance',
            'viagra', 'cialis', 'porn', 'xxx', 'escort', 'adult dating', 'onlyfans',
            'seo service', 'buy backlinks', 'rank #1', 'google ranking', 'traffic to your website',
            'whatsapp hack', 'spy phone', 'loan offer', 'instant loan', 'click here to claim',
            'transferencia bloqueada', 'has ganado un premio', 'reclama tu premio', 'gana dinero desde casa',
            'telegram @', 'telegram:', 't.me/',
        ];

        foreach ($keywords as $kw) {
            if (mb_strpos($lower, $kw) !== false) {
                return true;
            }
        }

        return false;
    }

    protected static function verifyGoogleRecaptcha(string $secret, string $token, string $ip): array
    {
        try {
            $response = Http::asForm()->timeout(4)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ip,
            ]);

            if (!$response->ok()) {
                // Falla de red transitoria con Google: no bloquear humanos si pasaron las demás capas
                return ['verified' => true, 'reason' => 'network_soft_pass'];
            }

            $body = $response->json();
            if (!is_array($body)) {
                return ['verified' => true, 'reason' => 'malformed_soft_pass'];
            }

            if (empty($body['success'])) {
                $codes = implode(',', (array) ($body['error-codes'] ?? ['unknown']));
                return ['verified' => false, 'reason' => $codes];
            }

            if (isset($body['score']) && (float) $body['score'] < 0.45) {
                return ['verified' => false, 'reason' => 'low_score_' . $body['score']];
            }

            return ['verified' => true, 'reason' => 'ok'];
        } catch (\Throwable $e) {
            return ['verified' => true, 'reason' => 'timeout_soft_pass'];
        }
    }

    protected static function recordStrike(string $ip): void
    {
        if ($ip === '' || $ip === '127.0.0.1' || $ip === '::1') {
            return;
        }
        $key = 'cmi_spam_strikes:' . $ip;
        $strikes = (int) Cache::get($key, 0) + 1;
        Cache::put($key, $strikes, 86400);
        if ($strikes >= 2) {
            Cache::put('cmi_spam_ban:' . $ip, 1, 86400);
        }
    }

    protected static function logBlocked(Request $request, string $formKey, string $reason, bool $silent): void
    {
        try {
            $line = sprintf(
                "[%s] BLOCKED form=%s reason=%s silent=%s ip=%s email=%s name=%s msg=%s\n",
                now()->toDateTimeString(),
                $formKey,
                $reason,
                $silent ? 'yes' : 'no',
                (string) $request->ip(),
                str_replace(["\r", "\n"], ' ', (string) $request->input('email', '')),
                str_replace(["\r", "\n"], ' ', mb_substr((string) $request->input('name', ''), 0, 60)),
                str_replace(["\r", "\n"], ' ', mb_substr((string) $request->input('message', ''), 0, 140))
            );
            @file_put_contents(storage_path('logs/spam_blocked.log'), $line, FILE_APPEND | LOCK_EX);
        } catch (\Throwable $e) {
            // No interrumpir respuesta si el log no es escribible
        }
    }

    protected static function deny(bool $silent, string $reason, string $userMessage): array
    {
        return [
            'allowed' => false,
            'silent' => $silent,
            'reason' => $reason,
            'user_message' => $userMessage,
        ];
    }
}
