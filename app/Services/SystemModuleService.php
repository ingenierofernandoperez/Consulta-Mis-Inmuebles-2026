<?php

namespace App\Services;

use App\Models\SysAsset;
use App\Models\SysAuditLog;
use App\Models\SysSetting;
use App\Models\SysTicket;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Servicio central del Módulo de Sistemas, Infraestructura, Auditoría, Inventario TI y Parámetros.
 */
class SystemModuleService
{
    protected static bool $bootstrapped = false;
    protected static array $settingsCache = [];

    public static function ensureSchemaReady(): void
    {
        if (self::$bootstrapped) {
            return;
        }

        if (!Schema::hasTable('sys_audit_logs')) {
            Schema::create('sys_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_name', 160)->nullable();
                $table->string('module', 60)->index(); // rrhh | contabilidad | sistemas | seguridad | propiedades | juridica
                $table->string('action', 80)->index();
                $table->string('severity', 20)->default('info')->index(); // info | warning | error | critical
                $table->text('description');
                $table->string('url', 255)->nullable();
                $table->string('method', 12)->nullable();
                $table->string('ip_address', 60)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->longText('payload_json')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sys_assets')) {
            Schema::create('sys_assets', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('asset_type', 40)->default('hardware')->index(); // hardware | software_licencia | dominio_ssl | hosting_servidor | api_integracion | correo_corporativo | red_seguridad
                $table->string('name', 180);
                $table->string('brand_model', 160)->nullable();
                $table->string('serial_or_key', 180)->nullable();
                $table->unsignedBigInteger('assigned_user_id')->nullable()->index();
                $table->string('provider_name', 160)->nullable();
                $table->date('purchase_date')->nullable();
                $table->date('renewal_date')->nullable()->index();
                $table->decimal('annual_cost', 14, 2)->default(0);
                $table->string('status', 30)->default('activo')->index(); // activo | mantenimiento | por_vencer | baja
                $table->text('notes')->nullable();
                $table->string('barcode', 120)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('sys_tickets')) {
            Schema::create('sys_tickets', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('title', 200);
                $table->string('category', 50)->default('plataforma_web')->index(); // plataforma_web | hardware | correo | seguridad | base_datos | integracion_api | capacitacion
                $table->string('priority', 25)->default('media')->index(); // baja | media | alta | critica
                $table->string('status', 30)->default('abierto')->index(); // abierto | en_progreso | espera_usuario | resuelto | cerrado
                $table->unsignedBigInteger('requester_user_id')->nullable()->index();
                $table->unsignedBigInteger('assigned_user_id')->nullable()->index();
                $table->text('description');
                $table->text('resolution_notes')->nullable();
                $table->unsignedSmallInteger('sla_hours')->default(24);
                $table->timestamp('resolved_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('sys_settings')) {
            Schema::create('sys_settings', function (Blueprint $table) {
                $table->id();
                $table->string('setting_key', 100)->unique();
                $table->string('label', 180);
                $table->string('setting_group', 50)->default('general')->index();
                $table->string('value_type', 25)->default('string'); // string | number | boolean | text
                $table->text('setting_value')->nullable();
                $table->string('description', 255)->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        self::$bootstrapped = true;
        self::seedDefaultSettings();
        self::seedDefaultAssets();
    }

    protected static function seedDefaultSettings(): void
    {
        try {
            $defaults = [
                // Laboral Colombia 2026 (Cartilla del Trabajo 2026 · Ley 2466 de 2025)
                ['smmlv_2026', 'SMMLV Colombia 2026 (COP)', 'laboral_2026', 'number', '1750905', 'Salario Mínimo Legal Mensual Vigente para el año 2026.'],
                ['auxilio_transporte_2026', 'Auxilio de Transporte / Conectividad 2026 (COP)', 'laboral_2026', 'number', '249095', 'Aplica para trabajadores con salario <= 2 SMMLV ($3.501.810).'],
                ['jornada_semanal_horas', 'Jornada Laboral Máxima Semanal (Horas)', 'laboral_2026', 'number', '42', 'Rebaja Ley 2101/2021 y Ley 2466/2025: 44h hasta 14 jul 2026 -> 42h desde 15 jul 2026.'],
                ['recargo_nocturno_inicio', 'Inicio Jornada Nocturna (Ley 2466/2025)', 'laboral_2026', 'string', '19:00', 'Desde las 7:00 p.m. hasta las 6:00 a.m. (+35% recargo).'],
                ['recargo_dominical_2026', 'Recargo Dominical y Festivo 2026 (%)', 'laboral_2026', 'number', '90', 'Escala Ley 2466/2025: 80% jul 2025 · 90% jul 2026 · 100% jul 2027.'],
                ['monetizacion_sena_smmlv', 'Monetización SENA por Aprendiz (SMMLV)', 'laboral_2026', 'number', '1.5', 'Reforma Laboral Ley 2466/2025: 1,5 SMMLV por cada aprendiz no contratado.'],
                ['plazo_descargos_dias', 'Plazo Mínimo Citación Descargos (Días Hábiles)', 'laboral_2026', 'number', '5', 'Garantía de defensa Art. 115 CST modificado por Ley 2466 de 2025.'],

                // Tributario & Contabilidad 2026
                ['uvt_2026', 'UVT Colombia 2026 — DIAN (COP)', 'tributario_2026', 'number', '52374', 'Resolución DIAN 000238 de diciembre de 2025.'],
                ['iva_general_pct', 'Tarifa General IVA Colombia (%)', 'tributario_2026', 'number', '19', 'Tarifa estándar del Impuesto sobre las Ventas (Art. 468 E.T.).'],
                ['retefuente_servicios_pct', 'Retención en la Fuente Servicios (%)', 'tributario_2026', 'number', '4', '4% declarantes / 6% no declarantes; honorarios 10% u 11%.'],
                ['reteica_ibague_mil', 'Tarifa Referencia ReteICA Ibagué (por mil)', 'tributario_2026', 'number', '8', 'Tarifa actividades inmobiliarias y servicios profesionales (8x1000).'],

                // Sistemas y Seguridad
                ['backup_retention_days', 'Retención de Respaldos y Logs (Días)', 'seguridad', 'number', '30', 'Política de conservación de auditoría y respaldos técnicos.'],
                ['admin_alert_email', 'Correo de Alertas Críticas del Sistema', 'seguridad', 'string', 'ingenierofernandoperez@gmail.com', 'Destinatario de alertas 5xx y eventos de seguridad.'],
                ['maintenance_contact_wa', 'WhatsApp Soporte TI Interno', 'general', 'string', '+57 320 305 2255', 'Canal directo para incidentes tecnológicos prioritarios.'],
            ];

            foreach ($defaults as $d) {
                SysSetting::firstOrCreate(
                    ['setting_key' => $d[0]],
                    [
                        'label' => $d[1],
                        'setting_group' => $d[2],
                        'value_type' => $d[3],
                        'setting_value' => $d[4],
                        'description' => $d[5],
                    ]
                );
            }
        } catch (\Throwable $e) {
        }
    }

    protected static function seedDefaultAssets(): void
    {
        try {
            if (SysAsset::count() > 0) {
                return;
            }
            $seeds = [
                [
                    'code' => 'TI-2026-0001',
                    'asset_type' => 'dominio_ssl',
                    'name' => 'Dominio Principal consultamisinmuebles.com + Certificado SSL',
                    'brand_model' => 'DNS + TLS 1.3 HTTPS',
                    'provider_name' => 'Hostinger / Cloud',
                    'renewal_date' => date('Y-12-31'),
                    'status' => 'activo',
                    'notes' => 'Dominio corporativo oficial y portal inmobiliario principal.',
                ],
                [
                    'code' => 'TI-2026-0002',
                    'asset_type' => 'hosting_servidor',
                    'name' => 'Servidor Web PHP / MySQL Producción (Hostinger)',
                    'brand_model' => 'Laravel 8 + PHP ' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION,
                    'provider_name' => 'Hostinger Cloud / HCDN',
                    'renewal_date' => date('Y-12-31'),
                    'status' => 'activo',
                    'notes' => 'Alojamiento principal de la plataforma, API pública y backoffice ERP.',
                ],
                [
                    'code' => 'TI-2026-0003',
                    'asset_type' => 'api_integracion',
                    'name' => 'Integraciones Google (Calendar, Analytics, Places Reviews, AdSense)',
                    'brand_model' => 'Google Cloud Platform',
                    'provider_name' => 'Google LLC',
                    'status' => 'activo',
                    'notes' => 'Agendamiento de visitas, analítica web y gestión de reseñas.',
                ],
            ];
            foreach ($seeds as $s) {
                SysAsset::firstOrCreate(['code' => $s['code']], $s);
            }
        } catch (\Throwable $e) {
        }
    }

    public static function getSetting(string $key, $default = null)
    {
        if (array_key_exists($key, self::$settingsCache)) {
            return self::$settingsCache[$key];
        }
        try {
            if (!Schema::hasTable('sys_settings')) {
                return $default;
            }
            $row = SysSetting::where('setting_key', $key)->first();
            $val = $row ? $row->setting_value : $default;
            self::$settingsCache[$key] = $val;
            return $val;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function clearSettingsCache(): void
    {
        self::$settingsCache = [];
    }

    /**
     * Registra un evento en la bitácora de auditoría sin romper nunca la petición principal.
     */
    public static function log(string $module, string $action, string $description, string $severity = 'info', array $payload = []): void
    {
        try {
            self::ensureSchemaReady();
            $user = auth()->user();
            SysAuditLog::create([
                'user_id' => $user ? $user->id : null,
                'user_name' => $user ? ($user->fullname ?: trim($user->name . ' ' . $user->last_name)) : 'Sistema',
                'module' => $module,
                'action' => $action,
                'severity' => $severity,
                'description' => $description,
                'url' => request() ? substr((string) request()->fullUrl(), 0, 250) : null,
                'method' => request() ? request()->method() : 'CLI',
                'ip_address' => request() ? request()->ip() : null,
                'user_agent' => request() ? substr((string) request()->userAgent(), 0, 250) : null,
                'payload_json' => !empty($payload) ? json_encode($payload, JSON_UNESCAPED_UNICODE) : null,
            ]);
        } catch (\Throwable $e) {
        }
    }

    /**
     * Recolecta diagnóstico completo en tiempo real del servidor, PHP, Laravel, BD e integraciones.
     */
    public static function collectSystemHealth(): array
    {
        $extensions = ['pdo_mysql', 'gd', 'mbstring', 'openssl', 'curl', 'zip', 'json', 'intl', 'bcmath', 'fileinfo', 'imagick'];
        $extStatus = [];
        foreach ($extensions as $ext) {
            $extStatus[$ext] = extension_loaded($ext);
        }

        $diskTotal = @disk_total_space(base_path()) ?: 0;
        $diskFree = @disk_free_space(base_path()) ?: 0;
        $diskUsed = max(0, $diskTotal - $diskFree);
        $diskUsedPct = $diskTotal > 0 ? round(($diskUsed / $diskTotal) * 100, 1) : 0;

        // Inventario real de tablas MySQL
        $dbTables = [];
        $dbTotalMb = 0.0;
        $dbTotalRows = 0;
        $dbVersion = 'N/D';
        $dbConnected = false;

        try {
            $dbName = config('database.connections.' . config('database.default') . '.database');
            $vRow = DB::selectOne('SELECT VERSION() as v');
            $dbVersion = $vRow->v ?? 'MySQL';
            $dbConnected = true;

            $tables = DB::select(
                'SELECT TABLE_NAME as name, TABLE_ROWS as row_count, ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024, 2) as size_mb, ENGINE as engine
                 FROM information_schema.TABLES
                 WHERE TABLE_SCHEMA = ?
                 ORDER BY (DATA_LENGTH + INDEX_LENGTH) DESC',
                [$dbName]
            );
            foreach ($tables as $t) {
                $mb = (float) ($t->size_mb ?? 0);
                $rows = (int) ($t->row_count ?? 0);
                $dbTotalMb += $mb;
                $dbTotalRows += $rows;
                $dbTables[] = [
                    'name' => $t->name,
                    'rows' => $rows,
                    'size_mb' => $mb,
                    'engine' => $t->engine ?? 'InnoDB',
                ];
            }
        } catch (\Throwable $e) {
            $dbConnected = false;
        }

        // Chequeo de integraciones clave
        $logPath = storage_path('logs/laravel.log');
        $logSizeMb = is_file($logPath) ? round(filesize($logPath) / 1048576, 2) : 0;

        $integrations = [
            ['name' => 'Base de Datos MySQL', 'ok' => $dbConnected, 'detail' => $dbConnected ? ($dbVersion . ' · ' . count($dbTables) . ' tablas') : 'Sin conexión'],
            ['name' => 'Motor Códigos de Barras (Picqer + GD)', 'ok' => class_exists(\Picqer\Barcode\BarcodeGeneratorPNG::class) && extension_loaded('gd'), 'detail' => extension_loaded('gd') ? 'PNG HD + SVG activo' : 'Solo SVG'],
            ['name' => 'Generador QR Vectorial (SimpleQrCode)', 'ok' => class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class), 'detail' => 'SVG universal listo'],
            ['name' => 'Motor PDF (DomPDF)', 'ok' => class_exists(\Barryvdh\DomPDF\Facade::class) || class_exists(\Dompdf\Dompdf::class), 'detail' => 'Papelería oficial activa'],
            ['name' => 'Notificador de Errores Admin', 'ok' => class_exists(AdminErrorNotifier::class), 'detail' => 'Alertas in-app + email 5xx'],
            ['name' => 'Correo SMTP Saliente', 'ok' => !empty(config('mail.mailers.smtp.host', config('mail.host'))), 'detail' => (string) (config('mail.mailers.smtp.host', config('mail.host')) ?: 'No configurado')],
            ['name' => 'HTTPS / Seguridad de Producción', 'ok' => str_starts_with((string) config('app.url'), 'https://') && !config('app.debug'), 'detail' => 'APP_ENV=' . config('app.env') . ' · DEBUG=' . (config('app.debug') ? 'ON' : 'OFF')],
            ['name' => 'Escritura en storage/ y public/', 'ok' => is_writable(storage_path()) && is_writable(public_path()), 'detail' => 'Permisos de directorio verificados'],
        ];

        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env' => config('app.env'),
            'app_debug' => (bool) config('app.debug'),
            'app_url' => config('app.url'),
            'timezone' => config('app.timezone'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_driver' => config('queue.default'),
            'memory_limit' => ini_get('memory_limit'),
            'memory_usage_mb' => round(memory_get_usage(true) / 1048576, 1),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'max_execution_time' => ini_get('max_execution_time'),
            'disk_total_gb' => round($diskTotal / 1073741824, 2),
            'disk_free_gb' => round($diskFree / 1073741824, 2),
            'disk_used_gb' => round($diskUsed / 1073741824, 2),
            'disk_used_pct' => $diskUsedPct,
            'log_size_mb' => $logSizeMb,
            'extensions' => $extStatus,
            'db_connected' => $dbConnected,
            'db_version' => $dbVersion,
            'db_tables_count' => count($dbTables),
            'db_total_mb' => round($dbTotalMb, 2),
            'db_total_rows' => $dbTotalRows,
            'db_tables' => $dbTables,
            'integrations' => $integrations,
        ];
    }

    /**
     * Lee de forma segura las últimas entradas de storage/logs/laravel.log sin agotar memoria.
     */
    public static function tailLaravelLog(int $maxEntries = 35): array
    {
        $path = storage_path('logs/laravel.log');
        if (!is_file($path) || !is_readable($path)) {
            return [];
        }

        $size = filesize($path);
        $readBytes = min($size, 180000); // últimos ~180 KB
        $fh = @fopen($path, 'rb');
        if (!$fh) {
            return [];
        }
        if ($size > $readBytes) {
            fseek($fh, $size - $readBytes);
        }
        $chunk = (string) fread($fh, $readBytes);
        fclose($fh);

        $pattern = '/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]\s+([a-zA-Z0-9_-]+)\.([A-Z]+):\s+(.*)$/m';
        preg_match_all($pattern, $chunk, $matches, PREG_OFFSET_CAPTURE);

        $entries = [];
        $count = count($matches[0]);
        for ($i = max(0, $count - $maxEntries); $i < $count; $i++) {
            $entries[] = [
                'timestamp' => $matches[1][$i][0],
                'env' => $matches[2][$i][0],
                'level' => $matches[3][$i][0],
                'message' => mb_substr(trim($matches[4][$i][0]), 0, 260, 'UTF-8'),
            ];
        }

        return array_reverse($entries);
    }
}
