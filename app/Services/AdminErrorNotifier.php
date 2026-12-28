<?php

namespace App\Services;

use App\Models\Role;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Servicio centralizado de diagnóstico y notificación automática de errores
 * a los usuarios Administradores (en pantalla, en Notificaciones del Sistema y por correo).
 */
class AdminErrorNotifier
{
    protected static bool $busy = false;

    /**
     * Rutas comunes de bots / escáneres que generan 404 ruidosos y NO deben saturar a los administradores.
     */
    protected static array $ignored404Patterns = [
        'wp-login', 'wp-admin', 'wp-content', 'wp-includes', 'xmlrpc.php',
        'phpmyadmin', '.env', '.git', '.well-known', 'favicon.ico', 'robots.txt',
        'apple-touch-icon', '.map', 'ads.txt', 'cgi-bin', 'eval-stdin', 'vendor/phpunit',
    ];

    /**
     * Prefijos de rutas que corresponden al panel administrativo (Backoffice).
     */
    protected static array $backofficePrefixes = [
        'administracion', 'user', 'profile', 'role', 'permission', 'position', 'speciality',
        'property', 'inventory', 'juridica', 'agenda', 'notification', 'payment', 'paymentgateway',
        'cashreceipt', 'commission', 'bank', 'entity', 'typeentity', 'agency', 'company',
        'service', 'typeservice', 'product', 'typeproduct', 'post', 'categorypost', 'faq',
        'glossary', 'typeglossary', 'survey', 'reviews', 'pqrsf', 'banner', 'popup-banner',
        'contract', 'lease', 'sale', 'swap', 'index', 'management', 'category', 'condition',
        'status', 'stratum', 'zone', 'country', 'state', 'city', 'neighborhood', 'complex',
        'internalattribute', 'externalattribute', 'industryattribute', 'typepeople', 'business',
        'format', 'suggestion', 'message', 'module', 'currency', 'gender',
    ];

    /**
     * Captura un error HTTP o excepción, guarda el reporte en el contenedor de la petición
     * y notifica automáticamente a los administradores (con protección anti-spam y anti-recursión).
     */
    public static function captureAndNotify(?Throwable $e, ?Request $request, int $statusCode): array
    {
        $report = self::buildReport($e, $request, $statusCode);

        try {
            app()->instance('cmi.last_error_report', $report);
        } catch (\Throwable $ignore) {}

        if (self::$busy) {
            return $report;
        }

        if (!self::shouldNotifyAdmins($report, $e)) {
            return $report;
        }

        self::$busy = true;
        try {
            $dedupKey = 'cmi_admin_err_' . md5(
                $report['status'] . '|' . $report['path'] . '|' . $report['exception_short']
            );

            // Evita duplicar la misma alerta por 15 minutos
            $acquired = true;
            try {
                $acquired = Cache::add($dedupKey, now()->toDateTimeString(), now()->addMinutes(15));
            } catch (\Throwable $cacheErr) {
                $acquired = true;
            }

            if ($acquired) {
                $notifiedCount = self::dispatchSystemNotification($report);
                $report['notified_admins'] = $notifiedCount;

                // Para errores críticos del servidor (500 / 503), enviar también alerta por correo
                if ($report['status'] >= 500) {
                    self::dispatchAdminEmail($report);
                }

                try {
                    app()->instance('cmi.last_error_report', $report);
                } catch (\Throwable $ignore) {}
            } else {
                $report['notified_recently'] = true;
                try {
                    app()->instance('cmi.last_error_report', $report);
                } catch (\Throwable $ignore) {}
            }
        } catch (\Throwable $notifyErr) {
            try {
                Log::warning('AdminErrorNotifier fallo silencioso: ' . $notifyErr->getMessage());
            } catch (\Throwable $ignore) {}
        } finally {
            self::$busy = false;
        }

        return $report;
    }

    /**
     * Obtiene el reporte actual almacenado o construye uno mínimo desde la petición/excepción de la vista.
     */
    public static function currentReport(?Throwable $exception = null, int $fallbackStatus = 500): array
    {
        try {
            if (app()->bound('cmi.last_error_report')) {
                $stored = app('cmi.last_error_report');
                if (is_array($stored) && !empty($stored)) {
                    return $stored;
                }
            }
        } catch (\Throwable $ignore) {}

        $req = null;
        try {
            $req = request();
        } catch (\Throwable $ignore) {}

        return self::buildReport($exception, $req, $fallbackStatus);
    }

    /**
     * Determina de forma segura si el usuario autenticado actual puede ver diagnósticos
     * técnicos de errores (SOLO Ingenieros de Sistemas / TI, Administradores y Gerentes).
     */
    public static function isCurrentUserAdmin(): bool
    {
        try {
            if (!Auth::check()) {
                return false;
            }
            $user = Auth::user();
            if (!$user) {
                return false;
            }
            if (class_exists(AccessMatrixService::class)) {
                return AccessMatrixService::canViewSystemErrors($user);
            }
            return (int) $user->id === 1;
        } catch (\Throwable $e) {
            try {
                return Auth::check() && (int) Auth::id() === 1;
            } catch (\Throwable $ignore) {
                return false;
            }
        }
    }

    /**
     * Determina si el usuario está autenticado en el backoffice o si la URL corresponde al panel administrativo.
     */
    public static function isBackofficeContext(?Request $request = null): bool
    {
        try {
            $req = $request ?: request();
            if (!$req) {
                return false;
            }
            $routeName = (string) optional($req->route())->getName();
            if (str_starts_with($routeName, 'backoffice.')) {
                return true;
            }
            if (str_starts_with($routeName, 'frontoffice.')) {
                return false;
            }
            $firstSegment = strtolower((string) $req->segment(1));
            if ($firstSegment !== '' && in_array($firstSegment, self::$backofficePrefixes, true)) {
                return true;
            }
            $referer = (string) $req->headers->get('referer', '');
            if ($referer !== '') {
                $refPath = trim((string) parse_url($referer, PHP_URL_PATH), '/');
                $refFirst = strtolower(explode('/', $refPath)[0] ?? '');
                if ($refFirst !== '' && in_array($refFirst, self::$backofficePrefixes, true) && Auth::check()) {
                    return true;
                }
            }
        } catch (\Throwable $e) {}

        return false;
    }

    /**
     * Construye un diagnóstico completo y legible del error.
     */
    public static function buildReport(?Throwable $e, ?Request $request, int $statusCode): array
    {
        $status = $statusCode > 0 ? $statusCode : 500;
        if ($e instanceof HttpExceptionInterface) {
            $status = $e->getStatusCode();
        } elseif ($e instanceof ModelNotFoundException) {
            $status = 404;
        } elseif ($e instanceof AuthorizationException) {
            $status = 403;
        } elseif ($e instanceof AuthenticationException) {
            $status = 401;
        } elseif ($e instanceof TokenMismatchException) {
            $status = 419;
        }

        $root = $e;
        while ($root && $root->getPrevious() && get_class($root) === 'Facade\\Ignition\\Exceptions\\ViewException') {
            $root = $root->getPrevious();
        }

        $exceptionClass = $e ? get_class($e) : 'HttpException';
        $exceptionShort = class_basename($exceptionClass);
        $rawMessage = $e ? trim((string) $e->getMessage()) : '';
        $file = $e ? self::relativePath((string) $e->getFile()) : '';
        $line = $e ? (int) $e->getLine() : 0;

        $fullUrl = 'URL desconocida';
        $path = '/';
        $method = 'GET';
        $routeName = null;
        $ip = '—';
        $referer = '';
        $userAgent = '';

        if ($request) {
            try {
                $fullUrl = $request->fullUrl();
                $path = '/' . ltrim($request->path(), '/');
                $method = strtoupper($request->method());
                $routeName = optional($request->route())->getName();
                $ip = (string) ($request->ip() ?: '—');
                $referer = (string) $request->headers->get('referer', '');
                $userAgent = Str::limit((string) $request->userAgent(), 160);
            } catch (\Throwable $ignore) {}
        }

        $userLabel = 'Visitante no autenticado';
        $userId = null;
        try {
            if (Auth::check() && Auth::user()) {
                $u = Auth::user();
                $userId = (int) $u->id;
                $userLabel = trim(($u->fullname ?: $u->name) . ' (ID #' . $u->id . ($u->email ? ' · ' . $u->email : '') . ')');
            }
        } catch (\Throwable $ignore) {}

        $statusTitles = [
            401 => 'Autenticación requerida',
            403 => 'Acceso no autorizado',
            404 => 'Página o registro no encontrado',
            419 => 'Sesión o formulario expirado',
            429 => 'Límite de solicitudes excedido',
            500 => 'Error interno del servidor',
            503 => 'Servicio en mantenimiento temporal',
        ];

        $typeLabel = 'Error HTTP ' . $status . ' · ' . ($statusTitles[$status] ?? 'Incidencia');
        if ($e && $status >= 500) {
            $typeLabel .= ' (' . $exceptionShort . ')';
        }

        return [
            'status' => $status,
            'type_label' => $typeLabel,
            'exception_class' => $exceptionClass,
            'exception_short' => $exceptionShort,
            'message' => Str::limit($rawMessage !== '' ? $rawMessage : ($statusTitles[$status] ?? 'Sin detalle técnico adicional.'), 500),
            'file' => $file,
            'line' => $line,
            'location' => ($file !== '' && $line > 0) ? ($file . ':' . $line) : 'No disponible',
            'url' => $fullUrl,
            'path' => $path,
            'method' => $method,
            'route_name' => $routeName ?: 'Sin nombre de ruta',
            'referer' => $referer,
            'ip' => $ip,
            'user_agent' => $userAgent,
            'user_id' => $userId,
            'user_label' => $userLabel,
            'context' => self::isBackofficeContext($request) ? 'backoffice' : 'frontoffice',
            'occurred_at' => now()->format('d/m/Y H:i:s'),
            'suggestion' => self::suggestResolution($status, $exceptionClass, $rawMessage),
            'notified_admins' => 0,
            'notified_recently' => false,
        ];
    }

    protected static function shouldNotifyAdmins(array $report, ?Throwable $e): bool
    {
        if (app()->runningInConsole()) {
            return false;
        }
        $status = (int) ($report['status'] ?? 500);

        // Ignorar 401 (redirigido normalmente a login), 422 (validaciones de formulario) y 503 mantenimiento voluntario
        if (in_array($status, [401, 422, 503], true)) {
            return false;
        }

        // Ignorar 403 generados durante pruebas de simulación de rol (Modo Prueba RBAC)
        if ($status === 403 && class_exists(AccessMatrixService::class) && AccessMatrixService::isPreviewActive()) {
            return false;
        }

        // Para 404, ignorar ruido típico de bots y escáneres automáticos
        if ($status === 404) {
            $lowerPath = strtolower((string) ($report['path'] ?? ''));
            foreach (self::$ignored404Patterns as $pat) {
                if (str_contains($lowerPath, $pat)) {
                    return false;
                }
            }
            if (preg_match('/\.(php|asp|aspx|jsp|env|bak|sql|zip|tar|gz|ico|map|png|jpg|jpeg|gif|css|js|woff2?)$/i', $lowerPath)) {
                return false;
            }
            // Notificar 404 cuando proviene de backoffice, usuario autenticado o navegación interna (con referer del propio sitio)
            $isInternalReferer = !empty($report['referer']) && str_contains((string) $report['referer'], parse_url(config('app.url'), PHP_URL_HOST) ?: 'consultamisinmuebles');
            return $report['context'] === 'backoffice' || !empty($report['user_id']) || $isInternalReferer;
        }

        return $status >= 400;
    }

    /**
     * Crea una notificación en el módulo de Notificaciones del Sistema dirigida al rol Administrador.
     */
    protected static function dispatchSystemNotification(array $report): int
    {
        if (!SystemNotification::tablesReady()) {
            return 0;
        }

        $adminSlug = (string) config('app.administrador_role', 'administrador');
        $gerenteSlug = (string) config('app.gerente_role', 'gerente');
        $sistemasSlug = (string) config('app.sistemas_role', 'sistemas');
        $adminRoles = Role::whereIn('slug', array_unique([
            $adminSlug, 'administrador', 'admin',
            $gerenteSlug, 'gerente', 'ceo', 'director',
            $sistemasSlug, 'sistemas',
        ]))->pluck('id')->all();

        $adminUserIds = [];
        if (!empty($adminRoles)) {
            $adminUserIds = User::where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->whereHas('roles', function ($q) use ($adminRoles) {
                    $q->whereIn('roles.id', $adminRoles);
                })
                ->pluck('id')
                ->all();
        }
        if (empty($adminUserIds)) {
            $firstAdmin = User::where('id', 1)->first();
            if ($firstAdmin) {
                $adminUserIds = [$firstAdmin->id];
            }
        }
        if (empty($adminUserIds)) {
            return 0;
        }

        $status = (int) $report['status'];
        $isCritical = $status >= 500;
        $shortPath = Str::limit((string) $report['path'], 70);

        $title = "[Error {$status}] {$report['exception_short']} en {$shortPath}";

        $htmlMessage = '<div style="font-size:0.9rem;line-height:1.6;">'
            . '<p style="margin:0 0 8px;"><strong>Tipo de error:</strong> ' . e($report['type_label']) . '</p>'
            . '<p style="margin:0 0 8px;"><strong>URL del error:</strong> <code>' . e($report['method'] . ' ' . $report['url']) . '</code></p>'
            . '<p style="margin:0 0 8px;"><strong>Ruta / Contexto:</strong> ' . e($report['route_name']) . ' (' . strtoupper($report['context']) . ')</p>'
            . '<p style="margin:0 0 8px;"><strong>Usuario / IP:</strong> ' . e($report['user_label']) . ' · IP ' . e($report['ip']) . '</p>'
            . '<p style="margin:0 0 8px;"><strong>Origen técnico:</strong> <code>' . e($report['location']) . '</code></p>'
            . '<p style="margin:0 0 10px;padding:8px 10px;background:#fef2f2;border-left:3px solid #dc2626;border-radius:4px;color:#991b1b;"><strong>Detalle:</strong> ' . e($report['message']) . '</p>'
            . '<p style="margin:0;padding:8px 10px;background:#f0fdf4;border-left:3px solid #15803d;border-radius:4px;color:#14532d;"><strong>Acción sugerida:</strong> ' . e($report['suggestion']) . '</p>'
            . '</div>';

        $notif = SystemNotification::create([
            'title' => Str::limit($title, 185),
            'message' => $htmlMessage,
            'type' => $isCritical ? 'urgent' : 'warning',
            'priority' => $isCritical ? 'urgent' : 'high',
            'icon' => $isCritical ? 'bug_report' : 'report_problem',
            'action_label' => 'Abrir URL del Error',
            'action_url' => $report['url'],
            'target_type' => !empty($adminRoles) ? 'roles' : 'users',
            'target_role_ids' => !empty($adminRoles) ? $adminRoles : null,
            'show_on_dashboard' => true,
            'show_on_login_modal' => false,
            'require_read_confirmation' => false,
            'starts_at' => now(),
            'expires_at' => now()->addDays(14),
            'active' => 'Si',
            'created_by' => $report['user_id'] ?: ($adminUserIds[0] ?? null),
        ]);

        if (!empty($adminRoles)) {
            return $notif->syncRecipients($adminRoles, []);
        }
        return $notif->syncRecipients([], $adminUserIds);
    }

    /**
     * Envía alerta por correo a administradores para errores críticos 500/503 (throttled 30 min).
     */
    protected static function dispatchAdminEmail(array $report): void
    {
        try {
            if (!config('mail.default') || config('mail.default') === 'array') {
                return;
            }
            $mailKey = 'cmi_admin_err_mail_' . md5($report['status'] . '|' . $report['path'] . '|' . $report['exception_short']);
            if (!Cache::add($mailKey, true, now()->addMinutes(30))) {
                return;
            }

            $adminSlug = (string) config('app.administrador_role', 'administrador');
            $gerenteSlug = (string) config('app.gerente_role', 'gerente');
            $sistemasSlug = (string) config('app.sistemas_role', 'sistemas');
            $emails = User::where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->whereHas('roles', function ($q) use ($adminSlug, $gerenteSlug, $sistemasSlug) {
                    $q->whereIn('roles.slug', array_unique([
                        $adminSlug, 'administrador', 'admin',
                        $gerenteSlug, 'gerente', 'ceo', 'director',
                        $sistemasSlug, 'sistemas',
                    ]));
                })
                ->pluck('email')
                ->filter(fn($em) => is_string($em) && filter_var($em, FILTER_VALIDATE_EMAIL))
                ->unique()
                ->values()
                ->all();

            if (empty($emails)) {
                $emails = ['consultamisinmuebles@gmail.com'];
            }

            $subject = "[Alerta {$report['status']}] Error en " . $report['path'] . ' · Consulta Mis Inmuebles';
            $html = '<div style="font-family:Arial,sans-serif;max-width:640px;margin:0 auto;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">'
                . '<div style="background:#991b1b;color:#fff;padding:18px 22px;">'
                . '<h2 style="margin:0;font-size:18px;">Alerta Automática de Error · HTTP ' . e($report['status']) . '</h2>'
                . '<p style="margin:4px 0 0;font-size:13px;opacity:.9;">Consulta Mis Inmuebles S.A.S. · ' . e($report['occurred_at']) . '</p>'
                . '</div>'
                . '<div style="padding:20px 22px;color:#0f172a;font-size:14px;line-height:1.6;">'
                . '<p><strong>Tipo de error:</strong> ' . e($report['type_label']) . '</p>'
                . '<p><strong>URL afectada:</strong> <a href="' . e($report['url']) . '">' . e($report['method'] . ' ' . $report['url']) . '</a></p>'
                . '<p><strong>Ruta:</strong> ' . e($report['route_name']) . ' (' . strtoupper($report['context']) . ')</p>'
                . '<p><strong>Usuario / IP:</strong> ' . e($report['user_label']) . ' · IP ' . e($report['ip']) . '</p>'
                . '<p><strong>Archivo y línea:</strong> <code>' . e($report['location']) . '</code></p>'
                . '<div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px;color:#991b1b;margin:12px 0;"><strong>Detalle técnico:</strong><br>' . e($report['message']) . '</div>'
                . '<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px;color:#14532d;margin:12px 0;"><strong>Solución sugerida:</strong><br>' . e($report['suggestion']) . '</div>'
                . '</div></div>';

            Mail::html($html, function ($m) use ($emails, $subject) {
                $m->to($emails)->subject($subject);
            });
        } catch (\Throwable $e) {
            // Nunca bloquear la página de error por fallos de SMTP
        }
    }

    protected static function relativePath(string $path): string
    {
        if ($path === '') {
            return '';
        }
        $norm = str_replace('\\', '/', $path);
        $base = str_replace('\\', '/', base_path());
        if ($base !== '' && str_starts_with($norm, $base)) {
            return ltrim(substr($norm, strlen($base)), '/');
        }
        return basename($norm);
    }

    protected static function suggestResolution(int $status, string $exceptionClass, string $msg): string
    {
        $m = strtolower($msg);
        if ($status === 403) {
            return 'Verifica que el usuario tenga el rol o permiso requerido en Administración → Usuarios → Roles y Permisos.';
        }
        if ($status === 404) {
            return 'Comprueba si la URL cambió, si el registro fue enviado a la papelera o si el enlace origen contiene un ID/slug inválido.';
        }
        if ($status === 419) {
            return 'El token CSRF de la sesión expiró por inactividad. Recarga la página o limpia caché del navegador y vuelve a enviar el formulario.';
        }
        if ($status === 429) {
            return 'Se activó la protección anti-abuso por exceso de peticiones desde la misma IP. Espera 1 minuto y reintenta.';
        }
        if ($status === 503) {
            return 'La plataforma se encuentra en ventana de mantenimiento. Revisa el estado del servidor o ejecuta php artisan up.';
        }
        if (str_contains($m, 'sqlstate') || $exceptionClass === QueryException::class) {
            return 'Error de base de datos (columna/tabla/integridad). Verifica la estructura de la tabla en producción o los campos obligatorios enviados.';
        }
        if (str_contains($m, 'missing required parameter') || str_contains($m, 'route [')) {
            return 'Enlace o parámetro de ruta faltante en la vista o controlador. Verifica el slug/ID del registro y el nombre de la ruta en routes/web.php.';
        }
        if (str_contains($m, 'attempt to read property') || str_contains($m, 'on null') || str_contains($m, 'undefined variable')) {
            return 'Relación o variable nula en vista/controlador. Protege el acceso con optional() y verifica que el registro relacionado exista.';
        }
        if (str_contains($m, 'does not exist')) {
            return 'Método, clase o vista faltante tras un despliegue. Ejecuta /depurar para limpiar caché de vistas/rutas y verifica los archivos subidos.';
        }
        return 'Revisa el archivo y línea indicados, consulta storage/logs/laravel.log y ejecuta /depurar si corresponde a caché desactualizada.';
    }
}
