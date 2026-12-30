<?php

namespace App\Services;

use App\Http\Controllers\SitemapController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Servicio Inteligente de Delegación y Transferencia de Autoría de Usuarios.
 *
 * - Permite atribuir de forma atómica y segura todos los registros publicados o gestionados
 *   por un usuario (activo, inactivo, en papelera o eliminado definitivamente / huérfano)
 *   al usuario de autoridad destino (por defecto ID #1: Fernando Andrés Pérez Alarcón).
 * - Inspecciona dinámicamente `information_schema.COLUMNS` para cubrir todas las tablas reales
 *   en producción (incluyendo columnas escalares y arrays JSON como `properties.agents_ids` y
 *   `agenda_appointments.agent_ids`), sin romper tablas de nómina personal, cuentas bancarias
 *   personales o partes contractuales de clientes salvo que se solicite explícitamente.
 */
class UserAuthorityTransferService
{
    public const DEFAULT_AUTHORITY_USER_ID = 1;
    public const AUDIT_FILE = 'cmi_authority_transfers.json';

    /** @var array<string, array<string, bool>>|null */
    protected static ?array $schemaCols = null;

    /** @var array<int, bool> Evita doble transferencia en el mismo request (Controller + Model hook) */
    protected static array $transferredInRequest = [];

    /** @var User|null Caché en memoria del usuario de autoridad principal (ID #1) */
    protected static ?User $defaultAuthorityCache = null;

    /**
     * Grupos funcionales visibles para el administrador en el modal de delegación/transferencia.
     */
    public const GROUPS = [
        'inmuebles' => [
            'label' => 'Inmuebles, Novedades y Copropiedades P.H.',
            'icon'  => 'domain',
            'color' => '#15803d',
        ],
        'noticias' => [
            'label' => 'Noticias, Blog y Comentarios',
            'icon'  => 'article',
            'color' => '#1d4ed8',
        ],
        'servicios' => [
            'label' => 'Servicios, Enseres y Cursos / Academia',
            'icon'  => 'school',
            'color' => '#d97706',
        ],
        'juridica' => [
            'label' => 'Jurídica, Contratos, Constancias, Firmas e Inventarios',
            'icon'  => 'gavel',
            'color' => '#9a3412',
        ],
        'agenda_crm' => [
            'label' => 'Agenda, CRM, PQRSF, FAQ, Encuestas, Reseñas y Banners',
            'icon'  => 'event_note',
            'color' => '#0369a1',
        ],
        'operacion_erp' => [
            'label' => 'Entidades, Tesorería, Contabilidad, RRHH, Sistemas y Catálogos',
            'icon'  => 'account_balance',
            'color' => '#4f46e5',
        ],
    ];

    /**
     * Tablas explícitas que NO deben incluirse en el escaneo genérico automático
     * (sesiones, tokens, tablas pivote de roles/permisos o auditoría histórica inmutable).
     */
    protected const EXCLUDED_GENERIC_TABLES = [
        'migrations',
        'failed_jobs',
        'password_resets',
        'personal_access_tokens',
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'model_has_roles',
        'model_has_permissions',
        'role_user',
        'permission_user',
        'position_user',
        'speciality_user',
        'sys_audit_logs',
        'system_notification_recipients',
        'course_enrollments',
    ];

    /**
     * Mapa explícito de tablas principales -> grupo, columnas escalares de autoría/gestión y columnas JSON.
     */
    protected static function explicitRegistry(bool $includePropertyParties = false): array
    {
        $propScalars = ['agent_id', 'creator_id', 'editor_id', 'deleter_id', 'referer_id'];
        $propJsons   = ['agents_ids', 'referers_ids'];
        if ($includePropertyParties) {
            $propScalars = array_merge($propScalars, ['owner_id', 'tenant_id', 'debtor_id']);
            $propJsons   = array_merge($propJsons, ['owners_ids', 'tenants_ids', 'debtors_ids']);
        }

        return [
            // 1. INMUEBLES Y PROPIEDAD HORIZONTAL
            'properties' => [
                'group'   => 'inmuebles',
                'scalars' => $propScalars,
                'jsons'   => $propJsons,
            ],
            'property_public_services' => [
                'group'   => 'inmuebles',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'property_novelties' => [
                'group'   => 'inmuebles',
                'scalars' => ['reported_by_user_id', 'agency_sent_by', 'owner_sent_by'],
                'jsons'   => [],
            ],
            'complexes' => [
                'group'   => 'inmuebles',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'indexes' => [
                'group'   => 'inmuebles',
                'scalars' => ['agent_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'inspections' => [
                'group'   => 'inmuebles',
                'scalars' => ['agent_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],

            // 2. NOTICIAS Y BLOG
            'posts' => [
                'group'   => 'noticias',
                'scalars' => ['author_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'category_posts' => [
                'group'   => 'noticias',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'attribute_posts' => [
                'group'   => 'noticias',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'tag_posts' => [
                'group'   => 'noticias',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'comment_posts' => [
                'group'   => 'noticias',
                'scalars' => ['user_id', 'author_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'comments' => [
                'group'   => 'noticias',
                'scalars' => ['user_id', 'author_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],

            // 3. SERVICIOS, ENSERES Y CURSOS / ACADEMIA
            'services' => [
                'group'   => 'servicios',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'type_services' => [
                'group'   => 'servicios',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'products' => [
                'group'   => 'servicios',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'type_products' => [
                'group'   => 'servicios',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'courses' => [
                'group'   => 'servicios',
                'scalars' => ['instructor_user_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'course_enrollments' => [
                'group'   => 'servicios',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],

            // 4. JURÍDICA, CONTRATOS, CONSTANCIAS, FIRMAS E INVENTARIOS
            'legal_contracts' => [
                'group'   => 'juridica',
                'scalars' => ['agent_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'legal_document_templates' => [
                'group'   => 'juridica',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'legal_certificates' => [
                'group'   => 'juridica',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'signature_envelopes' => [
                'group'   => 'juridica',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'contracts' => [
                'group'   => 'juridica',
                'scalars' => ['agent_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'leases' => [
                'group'   => 'juridica',
                'scalars' => ['agent_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'sales' => [
                'group'   => 'juridica',
                'scalars' => ['agent_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'inventories' => [
                'group'   => 'juridica',
                'scalars' => ['created_by', 'updated_by', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],

            // 5. AGENDA, CRM, PQRSF, FAQ, ENCUESTAS, RESEÑAS Y BANNERS
            'agenda_appointments' => [
                'group'   => 'agenda_crm',
                'scalars' => ['agent_id', 'created_by'],
                'jsons'   => ['agent_ids'],
            ],
            'appointments' => [
                'group'   => 'agenda_crm',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'contacts' => [
                'group'   => 'agenda_crm',
                'scalars' => ['agent_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'messages' => [
                'group'   => 'agenda_crm',
                'scalars' => ['agent_id', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'suggestions' => [
                'group'   => 'agenda_crm',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'pqrsfs' => [
                'group'   => 'agenda_crm',
                'scalars' => ['assigned_to', 'agent_id', 'created_by', 'updated_by', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'faqs' => [
                'group'   => 'agenda_crm',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'glossaries' => [
                'group'   => 'agenda_crm',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'surveys' => [
                'group'   => 'agenda_crm',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'reviews' => [
                'group'   => 'agenda_crm',
                'scalars' => ['created_by', 'updated_by', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'banners' => [
                'group'   => 'agenda_crm',
                'scalars' => ['created_by', 'updated_by', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'popup_banners' => [
                'group'   => 'agenda_crm',
                'scalars' => ['created_by', 'updated_by', 'creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'social_networks' => [
                'group'   => 'agenda_crm',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'system_notifications' => [
                'group'   => 'agenda_crm',
                'scalars' => ['created_by', 'creator_id', 'editor_id'],
                'jsons'   => [],
            ],

            // 6. ENTIDADES, TESORERÍA, CONTABILIDAD, RRHH, SISTEMAS Y AUDITORÍA 360°
            'entities' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'agencies' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'companies' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'bank_accounts' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'cash_receipts' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'payments' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'invoices' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'commissions' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'acc_journal_entries' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'acc_vouchers' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'hr_contracts' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'hr_payrolls' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'hr_leaves' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'hr_disciplinary_processes' => [
                'group'   => 'operacion_erp',
                'scalars' => ['instructor_id', 'created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'hr_work_regulations' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'sys_assets' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'sys_tickets' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'sys_settings' => [
                'group'   => 'operacion_erp',
                'scalars' => ['updated_by'],
                'jsons'   => [],
            ],
            'dynamic_variables' => [
                'group'   => 'operacion_erp',
                'scalars' => ['created_by', 'updated_by'],
                'jsons'   => [],
            ],
            'users' => [
                'group'   => 'operacion_erp',
                'scalars' => ['creator_id', 'editor_id', 'deleter_id'],
                'jsons'   => [],
            ],
            'cmi_user_activities' => [
                'group'   => 'operacion_erp',
                'scalars' => ['user_id'],
                'jsons'   => [],
            ],
        ];
    }

    /**
     * Carga todas las tablas y columnas reales de la base de datos en 1 sola consulta.
     *
     * @return array<string, array<string, bool>>
     */
    protected static function allTableColumns(): array
    {
        if (self::$schemaCols !== null) {
            return self::$schemaCols;
        }
        $map = [];
        try {
            $dbName = DB::getDatabaseName();
            if ($dbName) {
                $rows = DB::select(
                    'SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ?',
                    [$dbName]
                );
                foreach ($rows as $row) {
                    $t = (string) ($row->TABLE_NAME ?? $row->table_name ?? '');
                    $c = (string) ($row->COLUMN_NAME ?? $row->column_name ?? '');
                    if ($t !== '' && $c !== '') {
                        $map[$t][$c] = true;
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('UserAuthorityTransferService::allTableColumns warning: ' . $e->getMessage());
        }
        return self::$schemaCols = $map;
    }

    /**
     * Construye el mapa efectivo (tablas existentes + columnas existentes + escaneo genérico catch-all).
     */
    protected static function resolvedTargets(array $allowedGroups = [], bool $includePropertyParties = false): array
    {
        $schema = self::allTableColumns();
        if (empty($schema)) {
            return [];
        }

        $registry = self::explicitRegistry($includePropertyParties);
        $genericCols = ['creator_id', 'editor_id', 'deleter_id', 'created_by', 'updated_by', 'author_id'];
        $targets = [];

        // 1. Tablas explícitas
        foreach ($registry as $table => $cfg) {
            if (!isset($schema[$table])) {
                continue;
            }
            if (!empty($allowedGroups) && !in_array($cfg['group'], $allowedGroups, true)) {
                continue;
            }
            $scalars = array_values(array_filter($cfg['scalars'], fn ($c) => isset($schema[$table][$c])));
            $jsons   = array_values(array_filter($cfg['jsons'], fn ($c) => isset($schema[$table][$c])));
            if (!empty($scalars) || !empty($jsons)) {
                $targets[$table] = [
                    'group'   => $cfg['group'],
                    'scalars' => $scalars,
                    'jsons'   => $jsons,
                ];
            }
        }

        // 2. Escaneo catch-all sobre el resto de tablas con columnas estándar de autoría
        if (empty($allowedGroups) || in_array('operacion_erp', $allowedGroups, true)) {
            foreach ($schema as $table => $cols) {
                if (isset($registry[$table]) || in_array($table, self::EXCLUDED_GENERIC_TABLES, true)) {
                    continue;
                }
                $found = array_values(array_filter($genericCols, fn ($c) => isset($cols[$c])));
                if (!empty($found)) {
                    $targets[$table] = [
                        'group'   => 'operacion_erp',
                        'scalars' => $found,
                        'jsons'   => [],
                    ];
                }
            }
        }

        return $targets;
    }

    /**
     * Retorna el usuario de autoridad predeterminado (ID #1: Fernando Andrés Pérez Alarcón).
     */
    public static function resolveDefaultAuthorityUser(): ?User
    {
        if (self::$defaultAuthorityCache !== null) {
            return self::$defaultAuthorityCache;
        }
        try {
            $primary = User::where('id', self::DEFAULT_AUTHORITY_USER_ID)->first();
            if (!$primary) {
                $primary = User::withTrashed()->where('id', self::DEFAULT_AUTHORITY_USER_ID)->first();
            }
            if (!$primary) {
                $primary = User::where('active', 'Si')->orderBy('id', 'ASC')->first();
            }
            return self::$defaultAuthorityCache = $primary;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Resuelve el usuario efectivo de autoridad para un ID/modelo dado:
     * si el usuario está eliminado o no existe, atribuye inteligentemente a ID #1.
     */
    public static function resolveActiveOrDefault(?User $candidate, ?int $candidateId = null): ?User
    {
        if ($candidate && !$candidate->trashed() && ($candidate->active === 'Si' || (int) $candidate->id === self::DEFAULT_AUTHORITY_USER_ID)) {
            return $candidate;
        }
        if ($candidateId && $candidateId > 0) {
            try {
                $found = User::where('id', $candidateId)->where('active', 'Si')->first();
                if ($found) {
                    return $found;
                }
            } catch (\Throwable $e) {
            }
        }
        return self::resolveDefaultAuthorityUser();
    }

    /**
     * Lista de usuarios activos elegibles como destinatarios de delegación (siempre con ID #1 primero).
     */
    public static function eligibleDelegates(?int $excludeUserId = null): array
    {
        try {
            $query = User::with(['roles:id,name,slug', 'positions:id,name'])
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->where('active', 'Si')->orWhere('id', self::DEFAULT_AUTHORITY_USER_ID);
                });

            if ($excludeUserId !== null && $excludeUserId > 0) {
                $query->where('id', '!=', $excludeUserId);
            }

            $users = $query
                ->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END ASC', [self::DEFAULT_AUTHORITY_USER_ID])
                ->orderBy('fullname', 'ASC')
                ->get(['id', 'code', 'name', 'last_name', 'fullname', 'email', 'active']);

            return $users->map(function (User $u) {
                $name = trim((string) ($u->fullname ?: trim($u->name . ' ' . $u->last_name)));
                $role = optional($u->roles->first())->name ?: '';
                $pos  = optional($u->positions->first())->name ?: '';
                $meta = trim(implode(' · ', array_filter([$role, $pos])));
                $isDefault = (int) $u->id === self::DEFAULT_AUTHORITY_USER_ID;

                return [
                    'id'         => (int) $u->id,
                    'fullname'   => $name,
                    'email'      => (string) ($u->email ?? ''),
                    'meta'       => $meta,
                    'is_default' => $isDefault,
                    'label'      => 'ID #' . $u->id . ' — ' . $name
                        . ($meta !== '' ? (' (' . $meta . ')') : '')
                        . ($isDefault ? ' ★ Predeterminado' : ''),
                ];
            })->values()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function wasTransferredInRequest(int $sourceUserId): bool
    {
        return !empty(self::$transferredInRequest[$sourceUserId]);
    }

    public static function markTransferredInRequest(int $sourceUserId): void
    {
        self::$transferredInRequest[$sourceUserId] = true;
    }

    /**
     * Cuenta cuántos registros de autoría/gestión posee un usuario agrupados por módulo.
     */
    public static function inspectUserAuthority(int $sourceUserId, bool $includePropertyParties = false): array
    {
        $targets = self::resolvedTargets([], $includePropertyParties);
        $byGroup = [];
        foreach (self::GROUPS as $gk => $gMeta) {
            $byGroup[$gk] = [
                'key'    => $gk,
                'label'  => $gMeta['label'],
                'icon'   => $gMeta['icon'],
                'color'  => $gMeta['color'],
                'count'  => 0,
                'tables' => [],
            ];
        }

        $totalRecords = 0;

        foreach ($targets as $table => $spec) {
            $count = self::countMatchingRows($table, $spec['scalars'], $spec['jsons'], $sourceUserId);
            if ($count > 0) {
                $gk = $spec['group'];
                $byGroup[$gk]['count'] += $count;
                $byGroup[$gk]['tables'][$table] = $count;
                $totalRecords += $count;
            }
        }

        $sourceUser = User::withTrashed()->find($sourceUserId);

        return [
            'user_id'       => $sourceUserId,
            'fullname'      => $sourceUser ? ($sourceUser->fullname ?: trim($sourceUser->name . ' ' . $sourceUser->last_name)) : ('Usuario #' . $sourceUserId),
            'email'         => $sourceUser ? (string) $sourceUser->email : '',
            'is_deleted'    => $sourceUser ? (bool) $sourceUser->trashed() : true,
            'is_primary'    => $sourceUserId === self::DEFAULT_AUTHORITY_USER_ID,
            'total_records' => $totalRecords,
            'groups'        => array_values($byGroup),
        ];
    }

    /**
     * Cuenta las filas distintas de `$table` donde cualquiera de las columnas escalares o JSON contiene `$uid`.
     */
    protected static function countMatchingRows(string $table, array $scalars, array $jsons, int $uid): int
    {
        try {
            $q = DB::table($table)->where(function ($w) use ($scalars, $jsons, $uid) {
                foreach ($scalars as $col) {
                    $w->orWhere($col, $uid);
                }
                foreach ($jsons as $jCol) {
                    self::applyJsonMatch($w, $jCol, $uid);
                }
            });
            return (int) $q->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected static function applyJsonMatch($query, string $column, int $uid): void
    {
        $query->orWhere($column, (string) $uid)
            ->orWhere($column, 'LIKE', '%[' . $uid . ']%')
            ->orWhere($column, 'LIKE', '%[' . $uid . ',%')
            ->orWhere($column, 'LIKE', '%,' . $uid . ',%')
            ->orWhere($column, 'LIKE', '%,' . $uid . ']%')
            ->orWhere($column, 'LIKE', '%"' . $uid . '"%');
    }

    /**
     * Reemplaza `$sourceId` por `$targetId` dentro de un campo JSON array de IDs enteros, deduplicando.
     *
     * @return array{changed: bool, value: string}
     */
    protected static function replaceIdInJsonArray($raw, int $sourceId, int $targetId): array
    {
        if ($raw === null || $raw === '') {
            return ['changed' => false, 'value' => ''];
        }
        $decoded = is_array($raw) ? $raw : json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            if (is_numeric($raw) && (int) $raw === $sourceId) {
                return ['changed' => true, 'value' => json_encode([$targetId])];
            }
            return ['changed' => false, 'value' => (string) $raw];
        }

        $changed = false;
        $newList = [];
        foreach ($decoded as $item) {
            if (is_numeric($item)) {
                $intVal = (int) $item;
                if ($intVal === $sourceId) {
                    $changed = true;
                    $intVal = $targetId;
                }
                if ($intVal > 0 && !in_array($intVal, $newList, true)) {
                    $newList[] = $intVal;
                }
            }
        }

        return [
            'changed' => $changed,
            'value'   => json_encode(array_values($newList)),
        ];
    }

    /**
     * Transfiere atómicamente toda la autoridad/autoría de `$sourceUserId` a `$targetUserId` (por defecto ID #1).
     */
    public static function transferUserAuthority(
        int $sourceUserId,
        ?int $targetUserId = null,
        array $options = []
    ): array {
        $targetId = ($targetUserId && $targetUserId > 0) ? $targetUserId : self::DEFAULT_AUTHORITY_USER_ID;

        if ($sourceUserId <= 0) {
            return ['ok' => false, 'message' => 'ID de usuario origen inválido.', 'total_updated' => 0];
        }

        $targetUser = User::whereNull('deleted_at')->find($targetId);
        if (!$targetUser) {
            $targetUser = self::resolveDefaultAuthorityUser();
            $targetId = $targetUser ? (int) $targetUser->id : self::DEFAULT_AUTHORITY_USER_ID;
        }

        if (!$targetUser) {
            return ['ok' => false, 'message' => 'No se encontró un usuario activo de destino para delegar la autoridad.', 'total_updated' => 0];
        }

        if ($sourceUserId === $targetId) {
            return [
                'ok'            => true,
                'skipped'       => true,
                'message'       => 'El usuario origen y destino coinciden (ID #' . $targetId . '); no se requirió transferencia.',
                'total_updated' => 0,
                'tables_touched' => [],
                'by_group'      => [],
            ];
        }

        $allowedGroups = array_values(array_filter((array) ($options['groups'] ?? [])));
        $includePropertyParties = !empty($options['include_property_parties']);
        $reason = (string) ($options['reason'] ?? 'delegacion_manual');

        $sourceUser = User::withTrashed()->find($sourceUserId);
        $sourceName = $sourceUser
            ? trim((string) ($sourceUser->fullname ?: trim($sourceUser->name . ' ' . $sourceUser->last_name)))
            : ('Usuario eliminado #' . $sourceUserId);
        $targetName = trim((string) ($targetUser->fullname ?: trim($targetUser->name . ' ' . $targetUser->last_name)));

        $targets = self::resolvedTargets($allowedGroups, $includePropertyParties);
        $tablesTouched = [];
        $byGroup = [];
        $totalUpdated = 0;

        DB::transaction(function () use (
            $targets,
            $sourceUserId,
            $targetId,
            $sourceName,
            $targetName,
            &$tablesTouched,
            &$byGroup,
            &$totalUpdated
        ) {
            foreach ($targets as $table => $spec) {
                $tableChanges = 0;

                // 1. Columnas escalares
                foreach ($spec['scalars'] as $col) {
                    try {
                        // Caso especial `courses.instructor_user_id`: actualizar también instructor_name si coincidía
                        if ($table === 'courses' && $col === 'instructor_user_id') {
                            $updPayload = ['instructor_user_id' => $targetId];
                            $schemaCols = self::allTableColumns()[$table] ?? [];
                            if (isset($schemaCols['instructor_name'])) {
                                $updPayload['instructor_name'] = $targetName;
                            }
                            $affected = DB::table($table)->where($col, $sourceUserId)->update($updPayload);
                        } else {
                            $affected = DB::table($table)->where($col, $sourceUserId)->update([$col => $targetId]);
                        }
                        if ($affected > 0) {
                            $tableChanges += (int) $affected;
                        }
                    } catch (\Throwable $e) {
                        Log::warning("UserAuthorityTransferService scalar {$table}.{$col} error: " . $e->getMessage());
                    }
                }

                // 2. Columnas JSON arrays de IDs (ej: properties.agents_ids, agenda_appointments.agent_ids)
                foreach ($spec['jsons'] as $jCol) {
                    try {
                        $pkCol = isset(self::allTableColumns()[$table]['id']) ? 'id' : null;
                        if (!$pkCol) {
                            continue;
                        }
                        $rows = DB::table($table)
                            ->select([$pkCol, $jCol])
                            ->where(function ($w) use ($jCol, $sourceUserId) {
                                self::applyJsonMatch($w, $jCol, $sourceUserId);
                            })
                            ->get();

                        foreach ($rows as $r) {
                            $res = self::replaceIdInJsonArray($r->{$jCol}, $sourceUserId, $targetId);
                            if ($res['changed']) {
                                DB::table($table)->where($pkCol, $r->{$pkCol})->update([$jCol => $res['value']]);
                                $tableChanges++;
                            }
                        }
                    } catch (\Throwable $e) {
                        Log::warning("UserAuthorityTransferService json {$table}.{$jCol} error: " . $e->getMessage());
                    }
                }

                if ($tableChanges > 0) {
                    $tablesTouched[$table] = $tableChanges;
                    $gk = $spec['group'];
                    $byGroup[$gk] = ($byGroup[$gk] ?? 0) + $tableChanges;
                    $totalUpdated += $tableChanges;
                }
            }
        });

        self::markTransferredInRequest($sourceUserId);

        // Limpiar caché de Sitemap XML si hubo cambios (por ejemplo agentes o publicaciones)
        try {
            if ($totalUpdated > 0 && class_exists(SitemapController::class)) {
                SitemapController::clearCache();
            }
        } catch (\Throwable $e) {
        }

        // Guardar traza de auditoría
        if ($totalUpdated > 0 || $reason === 'before_delete') {
            self::recordAudit([
                'at'             => now()->format('Y-m-d H:i:s'),
                'actor_id'       => Auth::id() ?: self::DEFAULT_AUTHORITY_USER_ID,
                'actor_name'     => Auth::check() ? (Auth::user()->fullname ?: Auth::user()->name) : 'Sistema / CLI',
                'reason'         => $reason,
                'source_user_id' => $sourceUserId,
                'source_name'    => $sourceName,
                'target_user_id' => $targetId,
                'target_name'    => $targetName,
                'total_updated'  => $totalUpdated,
                'by_group'       => $byGroup,
                'tables_touched' => $tablesTouched,
            ]);
        }

        $msg = $totalUpdated > 0
            ? "Se transfirieron {$totalUpdated} referencia(s) de autoridad de \"{$sourceName}\" a \"{$targetName}\" (ID #{$targetId})."
            : "\"{$sourceName}\" no tenía registros de autoría pendientes por transferir hacia \"{$targetName}\" (ID #{$targetId}).";

        return [
            'ok'             => true,
            'message'        => $msg,
            'source_user_id' => $sourceUserId,
            'source_name'    => $sourceName,
            'target_user_id' => $targetId,
            'target_name'    => $targetName,
            'total_updated'  => $totalUpdated,
            'by_group'       => $byGroup,
            'tables_touched' => $tablesTouched,
        ];
    }

    /**
     * Escanea TODOS los usuarios eliminados (papelera) Y todos los IDs huérfanos
     * (usuarios borrados definitivamente que ya no existen en `users`) y transfiere
     * inteligentemente toda su autoría al usuario destino (por defecto ID #1).
     */
    public static function transferAllDeletedAndOrphanedTo(?int $targetUserId = null): array
    {
        $targetId = ($targetUserId && $targetUserId > 0) ? $targetUserId : self::DEFAULT_AUTHORITY_USER_ID;
        $targetUser = User::whereNull('deleted_at')->find($targetId) ?: self::resolveDefaultAuthorityUser();
        if (!$targetUser) {
            return ['ok' => false, 'message' => 'No existe usuario destino activo.', 'total_updated' => 0];
        }
        $targetId = (int) $targetUser->id;
        $targetName = trim((string) ($targetUser->fullname ?: trim($targetUser->name . ' ' . $targetUser->last_name)));

        $candidateIds = [];

        // 1. Todos los usuarios en papelera (soft-deleted)
        try {
            $trashedIds = User::onlyTrashed()
                ->where('id', '!=', $targetId)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
            foreach ($trashedIds as $tid) {
                if ($tid > 0) {
                    $candidateIds[$tid] = true;
                }
            }
        } catch (\Throwable $e) {
        }

        // 2. Detectar IDs huérfanos (hard-deleted: IDs que ya no existen en `users` en absoluto)
        $existingActiveOrAllIds = [];
        try {
            $existingActiveOrAllIds = DB::table('users')->pluck('id')->map(fn ($id) => (int) $id)->flip()->all();
        } catch (\Throwable $e) {
        }

        $targets = self::resolvedTargets([], false);
        foreach ($targets as $table => $spec) {
            foreach ($spec['scalars'] as $col) {
                try {
                    $distinctIds = DB::table($table)
                        ->whereNotNull($col)
                        ->where($col, '>', 0)
                        ->distinct()
                        ->pluck($col);
                    foreach ($distinctIds as $did) {
                        $intId = (int) $did;
                        if ($intId > 0 && $intId !== $targetId && !isset($existingActiveOrAllIds[$intId])) {
                            $candidateIds[$intId] = true;
                        }
                    }
                } catch (\Throwable $e) {
                }
            }
            foreach ($spec['jsons'] as $jCol) {
                try {
                    $vals = DB::table($table)->whereNotNull($jCol)->where($jCol, '!=', '')->pluck($jCol);
                    foreach ($vals as $raw) {
                        $dec = json_decode((string) $raw, true);
                        if (is_array($dec)) {
                            foreach ($dec as $item) {
                                if (is_numeric($item)) {
                                    $intId = (int) $item;
                                    if ($intId > 0 && $intId !== $targetId && !isset($existingActiveOrAllIds[$intId])) {
                                        $candidateIds[$intId] = true;
                                    }
                                }
                            }
                        }
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        $processedUsers = [];
        $grandTotal = 0;
        $byGroupTotal = [];
        $tablesTotal = [];

        foreach (array_keys($candidateIds) as $srcId) {
            $res = self::transferUserAuthority((int) $srcId, $targetId, [
                'reason' => 'limpieza_eliminados_huerfanos',
            ]);
            if (!empty($res['ok']) && (int) ($res['total_updated'] ?? 0) > 0) {
                $grandTotal += (int) $res['total_updated'];
                $processedUsers[] = [
                    'user_id'       => (int) $srcId,
                    'name'          => $res['source_name'],
                    'total_updated' => (int) $res['total_updated'],
                ];
                foreach (($res['by_group'] ?? []) as $gk => $cnt) {
                    $byGroupTotal[$gk] = ($byGroupTotal[$gk] ?? 0) + (int) $cnt;
                }
                foreach (($res['tables_touched'] ?? []) as $tbl => $cnt) {
                    $tablesTotal[$tbl] = ($tablesTotal[$tbl] ?? 0) + (int) $cnt;
                }
            }
        }

        $usersCount = count($processedUsers);
        $msg = $grandTotal > 0
            ? "Sincronización completada: se reasignaron {$grandTotal} registro(s) de {$usersCount} usuario(s) eliminados/huérfanos a \"{$targetName}\" (ID #{$targetId})."
            : "Todos los registros de usuarios eliminados y huérfanos ya se encuentran correctamente atribuidos a \"{$targetName}\" (ID #{$targetId}).";

        return [
            'ok'                => true,
            'message'           => $msg,
            'target_user_id'    => $targetId,
            'target_name'       => $targetName,
            'scanned_users'     => count($candidateIds),
            'affected_users'    => $processedUsers,
            'total_updated'     => $grandTotal,
            'by_group'          => $byGroupTotal,
            'tables_touched'    => $tablesTotal,
        ];
    }

    /**
     * Cuenta rápidamente cuántos usuarios eliminados/huérfanos aún tienen registros pendientes por reasignar.
     */
    public static function countPendingDeletedRecords(): array
    {
        $trashedIds = [];
        try {
            $trashedIds = User::onlyTrashed()
                ->where('id', '!=', self::DEFAULT_AUTHORITY_USER_ID)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        } catch (\Throwable $e) {
        }

        $pendingRecords = 0;
        $pendingUsers = 0;
        $keyTables = [
            'properties'          => ['scalars' => ['agent_id', 'creator_id', 'editor_id'], 'jsons' => ['agents_ids']],
            'posts'               => ['scalars' => ['author_id', 'creator_id'], 'jsons' => []],
            'services'            => ['scalars' => ['creator_id', 'editor_id'], 'jsons' => []],
            'courses'             => ['scalars' => ['instructor_user_id', 'creator_id'], 'jsons' => []],
            'products'            => ['scalars' => ['creator_id'], 'jsons' => []],
            'legal_contracts'     => ['scalars' => ['agent_id', 'created_by'], 'jsons' => []],
            'agenda_appointments' => ['scalars' => ['agent_id', 'created_by'], 'jsons' => ['agent_ids']],
            'property_novelties'  => ['scalars' => ['reported_by_user_id'], 'jsons' => []],
        ];
        $schema = self::allTableColumns();

        foreach ($trashedIds as $uid) {
            $uCount = 0;
            foreach ($keyTables as $tbl => $spec) {
                if (!isset($schema[$tbl])) {
                    continue;
                }
                $sc = array_values(array_filter($spec['scalars'], fn ($c) => isset($schema[$tbl][$c])));
                $js = array_values(array_filter($spec['jsons'], fn ($c) => isset($schema[$tbl][$c])));
                if (!empty($sc) || !empty($js)) {
                    $uCount += self::countMatchingRows($tbl, $sc, $js, $uid);
                }
            }
            if ($uCount > 0) {
                $pendingUsers++;
                $pendingRecords += $uCount;
            }
        }

        return [
            'trashed_total'   => count($trashedIds),
            'pending_users'   => $pendingUsers,
            'pending_records' => $pendingRecords,
        ];
    }

    /**
     * Registra trazabilidad en storage/app/cmi_authority_transfers.json y en sys_audit_logs (si existe).
     */
    protected static function recordAudit(array $entry): void
    {
        try {
            $path = storage_path('app/' . self::AUDIT_FILE);
            $log = [];
            if (is_file($path)) {
                $dec = json_decode((string) file_get_contents($path), true);
                if (is_array($dec)) {
                    $log = $dec;
                }
            }
            array_unshift($log, $entry);
            $log = array_slice($log, 0, 100);
            @file_put_contents($path, json_encode($log, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        } catch (\Throwable $e) {
            Log::warning('UserAuthorityTransferService::recordAudit file error: ' . $e->getMessage());
        }

        try {
            if (Schema::hasTable('sys_audit_logs')) {
                DB::table('sys_audit_logs')->insert([
                    'user_id'    => $entry['actor_id'] ?? null,
                    'user_name'  => $entry['actor_name'] ?? 'Sistema',
                    'module'     => 'Usuarios / Autoridad',
                    'action'     => 'Delegar Autoría (' . ($entry['reason'] ?? 'manual') . ')',
                    'severity'   => 'info',
                    'details'    => sprintf(
                        'Transferidos %d registro(s) de #%d (%s) → #%d (%s). Tablas: %s',
                        (int) ($entry['total_updated'] ?? 0),
                        (int) ($entry['source_user_id'] ?? 0),
                        (string) ($entry['source_name'] ?? ''),
                        (int) ($entry['target_user_id'] ?? 1),
                        (string) ($entry['target_name'] ?? ''),
                        json_encode($entry['tables_touched'] ?? [])
                    ),
                    'ip_address' => request() ? request()->ip() : '127.0.0.1',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Algunas instalaciones pueden tener columnas distintas en sys_audit_logs; ignorar silenciosamente
        }
    }

    public static function recentAuditLogs(int $limit = 15): array
    {
        try {
            $path = storage_path('app/' . self::AUDIT_FILE);
            if (!is_file($path)) {
                return [];
            }
            $dec = json_decode((string) file_get_contents($path), true);
            return is_array($dec) ? array_slice($dec, 0, $limit) : [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}
