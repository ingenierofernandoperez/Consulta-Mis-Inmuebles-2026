<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\AgendaAppointment;
use App\Models\Appointment;
use App\Models\Banner;
use App\Models\CashReceipt;
use App\Models\Commission;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Contract;
use App\Models\Entity;
use App\Models\Faq;
use App\Models\Glossary;
use App\Models\Index;
use App\Models\Inventory;
use App\Models\Lease;
use App\Models\LegalContract;
use App\Models\LegalDocumentTemplate;
use App\Models\Payment;
use App\Models\PopupBanner;
use App\Models\Post;
use App\Models\Pqrsf;
use App\Models\Product;
use App\Models\Property;
use App\Models\Review;
use App\Models\Sale;
use App\Models\Service;
use App\Models\SignatureEnvelope;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\SystemNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Servicio agregador 360° de actividad y registros relacionados con un Usuario.
 *
 * Combina de forma segura (verificando tablas, columnas y SoftDeletes en tiempo real):
 * 1. Todas las relaciones directas en base de datos (FKs, columnas JSON, tablas pivote,
 *    correo y documento en módulos financieros/jurídicos).
 * 2. El historial automático de auditoría (cmi_user_activities) para creación, edición,
 *    eliminación o restauración en módulos como Servicios, FAQ, Glosario, Encuestas,
 *    Productos/Enseres, Recibos de Caja, Entidades, Banners, etc.
 */
class UserActivityService
{
    /** @var array<string, array<string, bool>> */
    protected $columnsCache = [];

    protected bool $schemaPreloaded = false;

    protected function preloadAllTableCols(): void
    {
        if ($this->schemaPreloaded) {
            return;
        }
        $this->schemaPreloaded = true;
        try {
            $dbName = DB::getDatabaseName();
            if (!$dbName) {
                return;
            }
            $rows = DB::select(
                'SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ?',
                [$dbName]
            );
            foreach ($rows as $row) {
                $t = (string) ($row->TABLE_NAME ?? $row->table_name ?? '');
                $c = (string) ($row->COLUMN_NAME ?? $row->column_name ?? '');
                if ($t !== '' && $c !== '') {
                    $this->columnsCache[$t][$c] = true;
                }
            }
        } catch (\Throwable $e) {
            // Si la BD no responde, marcar vacío para evitar 23 reintentos
            $this->columnsCache = [];
        }
    }

    protected function tableCols(string $table): array
    {
        $this->preloadAllTableCols();
        if (isset($this->columnsCache[$table])) {
            return $this->columnsCache[$table];
        }
        return [];
    }

    protected function modelQuery(string $modelClass)
    {
        if (in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)) {
            return $modelClass::withTrashed();
        }
        return $modelClass::query();
    }

    protected function safeRoute(string $name, $params = []): ?string
    {
        try {
            if (!Route::has($name)) {
                return null;
            }
            return route($name, $params);
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function formatDate($value): string
    {
        if (empty($value)) {
            return '—';
        }
        try {
            return Carbon::parse($value)->format('d/m/Y H:i');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }

    protected function sortTimestamp($value): int
    {
        if (empty($value)) {
            return 0;
        }
        try {
            return Carbon::parse($value)->timestamp;
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected function applyJsonIdMatch($query, string $column, int $uid): void
    {
        $query->orWhere($column, (string) $uid)
            ->orWhere($column, 'LIKE', '%[' . $uid . ']%')
            ->orWhere($column, 'LIKE', '%[' . $uid . ',%')
            ->orWhere($column, 'LIKE', '%,' . $uid . ',%')
            ->orWhere($column, 'LIKE', '%,' . $uid . ']%')
            ->orWhere($column, 'LIKE', '%"' . $uid . '"%');
    }

    protected function idInJsonOrScalar($val, int $uid): bool
    {
        if (is_numeric($val) && (int) $val === $uid) {
            return true;
        }
        if (is_array($val)) {
            return in_array($uid, array_map('intval', $val), true);
        }
        if (is_string($val) && trim($val) !== '') {
            $dec = json_decode($val, true);
            if (is_array($dec)) {
                return in_array($uid, array_map('intval', $dec), true);
            }
        }
        return false;
    }

    /**
     * Construye el resumen 360° completo para la vista show de un usuario.
     *
     * @return array<string, mixed>
     */
    public function buildForUser(User $user): array
    {
        $uid = (int) $user->id;
        $userEmail = trim(mb_strtolower((string) ($user->email ?? ''), 'UTF-8'));
        $userEmail2 = trim(mb_strtolower((string) ($user->email_two ?? ''), 'UTF-8'));
        $userEmails = array_values(array_unique(array_filter([$userEmail, $userEmail2])));
        $userDocRaw = trim((string) ($user->document ?? ''));
        $userDoc = preg_replace('/\D+/', '', $userDocRaw);

        // 1. Cargar registros auditados en cmi_user_activities (si existe)
        $trackedByModule = $this->loadTrackedActivities($uid);

        // 2. Recolectar cada módulo (DB directa + mezcla con auditoría)
        $properties = $this->collectProperties($uid, $trackedByModule['property'] ?? []);
        $legalContracts = $this->collectLegalContracts($uid, $trackedByModule['legal_contract'] ?? []);
        $legacyContracts = $this->collectLegacyContracts(
            $uid,
            $trackedByModule['contract'] ?? [],
            $trackedByModule['lease'] ?? [],
            $trackedByModule['sale'] ?? []
        );
        $signatures = $this->collectSignatures($uid, $userEmails, $userDoc, $userDocRaw, $trackedByModule['signature'] ?? []);
        $legalTemplates = $this->collectLegalTemplates($uid, $trackedByModule['legal_template'] ?? []);
        $inventories = $this->collectInventories($uid, $trackedByModule['inventory'] ?? []);
        $appointments = $this->collectAppointments($uid, $userEmails, $trackedByModule['appointment'] ?? []);
        $posts = $this->collectPosts($uid, $trackedByModule['post'] ?? []);
        $services = $this->collectServices($uid, $trackedByModule['service'] ?? []);
        $products = $this->collectProducts($uid, $trackedByModule['product'] ?? []);
        $faqs = $this->collectFaqs($uid, $trackedByModule['faq'] ?? []);
        $glossaries = $this->collectGlossaries($uid, $trackedByModule['glossary'] ?? []);
        $surveys = $this->collectSurveys($uid, $userEmails, $trackedByModule['survey'] ?? []);
        $reviews = $this->collectReviews($uid, $trackedByModule['review'] ?? []);
        $payments = $this->collectPayments($uid, $userEmails, $userDoc, $userDocRaw, $trackedByModule['payment'] ?? []);
        $cashReceipts = $this->collectCashReceipts($uid, $userEmails, $userDoc, $userDocRaw, $trackedByModule['cash_receipt'] ?? []);
        $commissions = $this->collectCommissions($uid, $trackedByModule['commission'] ?? []);
        $pqrsfs = $this->collectPqrsfs($uid, $userEmails, $trackedByModule['pqrsf'] ?? []);
        $contacts = $this->collectContactsAndLeads($uid, $userEmails, $trackedByModule['contact'] ?? []);
        $entities = $this->collectEntitiesAndCompanies(
            $uid,
            $trackedByModule['entity'] ?? [],
            $trackedByModule['agency'] ?? [],
            $trackedByModule['company'] ?? []
        );
        $banners = $this->collectBanners($uid, $trackedByModule['popup_banner'] ?? [], $trackedByModule['banner'] ?? []);
        $notifications = $this->collectNotifications($uid, $trackedByModule['notification'] ?? []);
        $managedUsers = $this->collectManagedUsers($uid, $trackedByModule['user'] ?? []);

        // 3. Agrupaciones por pestañas funcionales
        $tabGroups = [
            'inmuebles' => [
                'label' => 'Inmuebles',
                'icon' => 'domain',
                'color' => '#15803d',
                'items' => $properties['items'],
                'total' => $properties['total'],
            ],
            'juridica' => [
                'label' => 'Contratos y Jurídica',
                'icon' => 'gavel',
                'color' => '#9a3412',
                'items' => $this->mergeSorted([$legalContracts['items'], $legacyContracts['items'], $signatures['items'], $legalTemplates['items']]),
                'total' => $legalContracts['total'] + $legacyContracts['total'] + $signatures['total'] + $legalTemplates['total'],
            ],
            'operacion' => [
                'label' => 'Inventarios y Agenda',
                'icon' => 'event_note',
                'color' => '#0369a1',
                'items' => $this->mergeSorted([$inventories['items'], $appointments['items']]),
                'total' => $inventories['total'] + $appointments['total'],
            ],
            'contenidos' => [
                'label' => 'Noticias, Servicios y Enseres',
                'icon' => 'article',
                'color' => '#1d4ed8',
                'items' => $this->mergeSorted([$posts['items'], $services['items'], $products['items']]),
                'total' => $posts['total'] + $services['total'] + $products['total'],
            ],
            'conocimiento' => [
                'label' => 'FAQ, Glosario, Encuestas y Reseñas',
                'icon' => 'help_outline',
                'color' => '#6d28d9',
                'items' => $this->mergeSorted([$faqs['items'], $glossaries['items'], $surveys['items'], $reviews['items']]),
                'total' => $faqs['total'] + $glossaries['total'] + $surveys['total'] + $reviews['total'],
            ],
            'tesoreria' => [
                'label' => 'Pagos, Recibos y Comisiones',
                'icon' => 'payments',
                'color' => '#0f766e',
                'items' => $this->mergeSorted([$payments['items'], $cashReceipts['items'], $commissions['items']]),
                'total' => $payments['total'] + $cashReceipts['total'] + $commissions['total'],
            ],
            'crm' => [
                'label' => 'CRM, PQRSF, Entidades y Usuarios',
                'icon' => 'hub',
                'color' => '#b45309',
                'items' => $this->mergeSorted([$pqrsfs['items'], $contacts['items'], $entities['items'], $banners['items'], $notifications['items'], $managedUsers['items']]),
                'total' => $pqrsfs['total'] + $contacts['total'] + $entities['total'] + $banners['total'] + $notifications['total'] + $managedUsers['total'],
            ],
        ];

        // 4. Desglose granular de los 23 módulos individuales
        $modulesBreakdown = [
            ['tab' => 'inmuebles', 'module' => 'Inmueble', 'label' => 'Inmuebles', 'icon' => 'domain', 'color' => '#15803d', 'count' => $properties['total'], 'active' => $properties['active']],
            ['tab' => 'juridica', 'module' => 'Contratación Jurídica', 'label' => 'Contrataciones Jurídicas', 'icon' => 'gavel', 'color' => '#9a3412', 'count' => $legalContracts['total']],
            ['tab' => 'juridica', 'module' => 'Contrato', 'label' => 'Contratos / Arriendos / Ventas', 'icon' => 'assignment', 'color' => '#c2410c', 'count' => $legacyContracts['total']],
            ['tab' => 'juridica', 'module' => 'Firma Electrónica', 'label' => 'Firmas Electrónicas', 'icon' => 'border_color', 'color' => '#0f766e', 'count' => $signatures['total']],
            ['tab' => 'juridica', 'module' => 'Modelo Jurídico', 'label' => 'Modelos Dinámicos', 'icon' => 'description', 'color' => '#334155', 'count' => $legalTemplates['total']],
            ['tab' => 'operacion', 'module' => 'Inventario', 'label' => 'Inventarios de Inmuebles', 'icon' => 'assignment_turned_in', 'color' => '#0369a1', 'count' => $inventories['total']],
            ['tab' => 'operacion', 'module' => 'Agenda / Cita', 'label' => 'Agenda y Visitas', 'icon' => 'event', 'color' => '#0284c7', 'count' => $appointments['total']],
            ['tab' => 'contenidos', 'module' => 'Noticia / Blog', 'label' => 'Noticias / Blog', 'icon' => 'dvr', 'color' => '#1d4ed8', 'count' => $posts['total']],
            ['tab' => 'contenidos', 'module' => 'Servicio', 'label' => 'Servicios Profesionales', 'icon' => 'star', 'color' => '#d97706', 'count' => $services['total']],
            ['tab' => 'contenidos', 'module' => 'Producto / Enser', 'label' => 'Productos / Enseres', 'icon' => 'shopping_basket', 'color' => '#ea580c', 'count' => $products['total']],
            ['tab' => 'conocimiento', 'module' => 'FAQ', 'label' => 'Preguntas Frecuentes (FAQ)', 'icon' => 'help_outline', 'color' => '#6d28d9', 'count' => $faqs['total']],
            ['tab' => 'conocimiento', 'module' => 'Glosario', 'label' => 'Glosario Inmobiliario', 'icon' => 'menu_book', 'color' => '#7c3aed', 'count' => $glossaries['total']],
            ['tab' => 'conocimiento', 'module' => 'Encuesta', 'label' => 'Encuestas y Respuestas', 'icon' => 'poll', 'color' => '#9333ea', 'count' => $surveys['total']],
            ['tab' => 'conocimiento', 'module' => 'Reseña / Testimonio', 'label' => 'Reseñas y Testimonios', 'icon' => 'star_rate', 'color' => '#ca8a04', 'count' => $reviews['total']],
            ['tab' => 'tesoreria', 'module' => 'Pago', 'label' => 'Pagos en Línea', 'icon' => 'payment', 'color' => '#0f766e', 'count' => $payments['total']],
            ['tab' => 'tesoreria', 'module' => 'Recibo de Caja', 'label' => 'Recibos de Caja', 'icon' => 'receipt', 'color' => '#047857', 'count' => $cashReceipts['total']],
            ['tab' => 'tesoreria', 'module' => 'Comisión', 'label' => 'Comisiones', 'icon' => 'trending_up', 'color' => '#15803d', 'count' => $commissions['total']],
            ['tab' => 'crm', 'module' => 'PQRSF', 'label' => 'PQRSF', 'icon' => 'headset_mic', 'color' => '#dc2626', 'count' => $pqrsfs['total']],
            ['tab' => 'crm', 'module' => 'Contacto / Lead', 'label' => 'Contactos y Consultas Web', 'icon' => 'mail_outline', 'color' => '#2563eb', 'count' => $contacts['total']],
            ['tab' => 'crm', 'module' => 'Entidad', 'label' => 'Entidades, Agencias y Empresas', 'icon' => 'account_balance', 'color' => '#0d9488', 'count' => $entities['total']],
            ['tab' => 'crm', 'module' => 'Banner / Popup', 'label' => 'Banners y Popups', 'icon' => 'announcement', 'color' => '#db2777', 'count' => $banners['total']],
            ['tab' => 'crm', 'module' => 'Notificación', 'label' => 'Notificaciones', 'icon' => 'notifications_active', 'color' => '#4f46e5', 'count' => $notifications['total']],
            ['tab' => 'crm', 'module' => 'Usuario Gestionado', 'label' => 'Usuarios Registrados / Editados', 'icon' => 'group_add', 'color' => '#475569', 'count' => $managedUsers['total']],
        ];

        $activeModulesCount = count(array_filter($modulesBreakdown, function ($m) {
            return (int) ($m['count'] ?? 0) > 0;
        }));

        $allItems = $this->mergeSorted(array_column($tabGroups, 'items'));
        $grandTotal = array_sum(array_column($tabGroups, 'total'));

        return [
            'grand_total' => $grandTotal,
            'active_modules_count' => $activeModulesCount,
            'total_modules_count' => count($modulesBreakdown),
            'properties_total' => $properties['total'],
            'properties_active' => $properties['active'],
            'juridica_total' => $tabGroups['juridica']['total'] + $inventories['total'],
            'contenidos_crm_total' => $tabGroups['contenidos']['total'] + $tabGroups['conocimiento']['total'] + $tabGroups['tesoreria']['total'] + $tabGroups['crm']['total'] + $appointments['total'],
            'tabs' => $tabGroups,
            'breakdown' => $modulesBreakdown,
            'recent_timeline' => array_slice($allItems, 0, 30),
        ];
    }

    /**
     * Lee cmi_user_activities agrupado por module_key => [model_id => ['actions' => [...], 'last_at' => ..., 'title' => ..., 'code' => ...]].
     */
    protected function loadTrackedActivities(int $uid): array
    {
        $out = [];
        try {
            if (empty($this->tableCols(UserActivityTracker::TABLE))) {
                return [];
            }
            $rows = DB::table(UserActivityTracker::TABLE)
                ->where('user_id', $uid)
                ->orderBy('updated_at', 'DESC')
                ->limit(600)
                ->get();

            foreach ($rows as $row) {
                $mk = (string) $row->module_key;
                $mid = (int) $row->model_id;
                if (!isset($out[$mk][$mid])) {
                    $out[$mk][$mid] = [
                        'actions' => [],
                        'last_at' => $row->updated_at ?: $row->created_at,
                        'title' => $row->record_title,
                        'code' => $row->record_code,
                    ];
                }
                $label = $this->actionToRoleLabel((string) $row->action);
                if (!in_array($label, $out[$mk][$mid]['actions'], true)) {
                    $out[$mk][$mid]['actions'][] = $label;
                }
            }
        } catch (\Throwable $e) {
            return [];
        }
        return $out;
    }

    protected function actionToRoleLabel(string $action): string
    {
        switch ($action) {
            case 'created': return 'Creador';
            case 'updated': return 'Editor';
            case 'deleted': return 'Eliminó';
            case 'restored': return 'Restauró';
            default: return 'Gestionó';
        }
    }

    protected function mergeTrackedRoles(array $roles, array $trackedMap, int $modelId): array
    {
        if (isset($trackedMap[$modelId]['actions'])) {
            foreach ($trackedMap[$modelId]['actions'] as $actLabel) {
                if (!in_array($actLabel, $roles, true)) {
                    $roles[] = $actLabel;
                }
            }
        }
        return array_values(array_unique(array_filter($roles)));
    }

    protected function mergeSorted(array $lists): array
    {
        $merged = [];
        foreach ($lists as $list) {
            foreach ($list as $item) {
                $merged[] = $item;
            }
        }
        usort($merged, function ($a, $b) {
            return ($b['sort_ts'] ?? 0) <=> ($a['sort_ts'] ?? 0);
        });
        return $merged;
    }

    protected function collectProperties(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('properties');
        if (empty($cols)) {
            return ['items' => [], 'total' => 0, 'active' => 0];
        }

        try {
            $singleCols = array_values(array_intersect(
                ['agent_id', 'owner_id', 'tenant_id', 'debtor_id', 'referer_id', 'reference_id', 'creator_id', 'editor_id', 'deleter_id', 'user_id'],
                array_keys($cols)
            ));
            $jsonCols = array_values(array_intersect(
                ['agents_ids', 'owners_ids', 'tenants_ids', 'debtors_ids', 'referers_ids', 'references_ids'],
                array_keys($cols)
            ));
            $trackedIds = array_keys($tracked);

            if (empty($singleCols) && empty($jsonCols) && empty($trackedIds)) {
                return ['items' => [], 'total' => 0, 'active' => 0];
            }

            $q = $this->modelQuery(Property::class)
                ->with(['status', 'category', 'city'])
                ->where(function ($w) use ($singleCols, $jsonCols, $trackedIds, $uid) {
                    foreach ($singleCols as $c) {
                        $w->orWhere($c, $uid);
                    }
                    foreach ($jsonCols as $jc) {
                        $this->applyJsonIdMatch($w, $jc, $uid);
                    }
                    if (!empty($trackedIds)) {
                        $w->orWhereIn('id', $trackedIds);
                    }
                });

            $total = (clone $q)->count();
            $active = (clone $q)->whereNull('deleted_at')->where('active', 'Si')->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(100)->get();

            $items = [];
            foreach ($rows as $p) {
                $roles = [];
                if ((int) ($p->agent_id ?? 0) === $uid || $this->idInJsonOrScalar($p->agents_ids ?? null, $uid)) $roles[] = 'Agente';
                if ((int) ($p->owner_id ?? 0) === $uid || $this->idInJsonOrScalar($p->owners_ids ?? null, $uid)) $roles[] = 'Propietario';
                if ((int) ($p->tenant_id ?? 0) === $uid || $this->idInJsonOrScalar($p->tenants_ids ?? null, $uid)) $roles[] = 'Arrendatario';
                if ((int) ($p->debtor_id ?? 0) === $uid || $this->idInJsonOrScalar($p->debtors_ids ?? null, $uid)) $roles[] = 'Codeudor';
                if ((int) ($p->referer_id ?? $p->reference_id ?? 0) === $uid || $this->idInJsonOrScalar($p->referers_ids ?? $p->references_ids ?? null, $uid)) $roles[] = 'Referente';
                if ((int) ($p->creator_id ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($p->editor_id ?? 0) === $uid) $roles[] = 'Editor';
                if ((int) ($p->deleter_id ?? 0) === $uid) $roles[] = 'Eliminó';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $p->id);
                if (empty($roles)) $roles[] = 'Asociado';

                $price = method_exists($p, 'formattedPriceSummary') ? $p->formattedPriceSummary('auto') : '';
                $thumb = !empty($p->main_photo)
                    ? url('properties/photos/' . $p->code . '/main/' . $p->main_photo)
                    : url('properties/images/main_photo/image_default.png');

                $statusLabel = $p->deleted_at ? 'Papelera' : (($p->active === 'Si') ? 'Activo' : 'Inactivo');
                $statusClass = $p->deleted_at ? 'is-red' : (($p->active === 'Si') ? 'is-green' : 'is-amber');

                $metaParts = array_filter([
                    optional($p->status)->name,
                    optional($p->category)->name,
                    optional($p->city)->city_name,
                    $price,
                ]);

                $items[] = [
                    'module' => 'Inmueble',
                    'module_icon' => 'domain',
                    'module_color' => '#15803d',
                    'code' => $p->code ? ('Cód. ' . $p->code) : ('#' . $p->id),
                    'title' => $p->title ?: ('Inmueble #' . $p->id),
                    'subtitle' => implode(' · ', $metaParts),
                    'roles' => $roles,
                    'status_label' => $statusLabel,
                    'status_class' => $statusClass,
                    'thumb' => $thumb,
                    'date' => $this->formatDate($p->updated_at ?: $p->created_at),
                    'sort_ts' => $this->sortTimestamp($p->updated_at ?: $p->created_at),
                    'show_url' => $this->safeRoute('backoffice.property.show', $p->slug ?: $p->id),
                    'edit_url' => $this->safeRoute('backoffice.property.edit', $p->slug ?: $p->id),
                    'public_url' => (!$p->deleted_at && $p->active === 'Si') ? url('detalle-de-inmueble/' . ($p->slug ?: $p->id)) : null,
                ];
            }

            return ['items' => $items, 'total' => $total, 'active' => $active];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0, 'active' => 0];
        }
    }

    protected function collectLegalContracts(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('legal_contracts');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $matchCols = array_values(array_intersect(
                ['agent_id', 'primary_party_user_id', 'secondary_party_user_id', 'guarantor_user_id', 'created_by', 'updated_by'],
                array_keys($cols)
            ));
            $trackedIds = array_keys($tracked);
            if (empty($matchCols) && empty($trackedIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(LegalContract::class)->where(function ($w) use ($matchCols, $trackedIds, $uid) {
                foreach ($matchCols as $c) $w->orWhere($c, $uid);
                if (!empty($trackedIds)) $w->orWhereIn('id', $trackedIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(60)->get();

            $items = [];
            foreach ($rows as $c) {
                $roles = [];
                if ((int) ($c->agent_id ?? 0) === $uid) $roles[] = 'Agente';
                if ((int) ($c->primary_party_user_id ?? 0) === $uid) $roles[] = 'Parte Principal';
                if ((int) ($c->secondary_party_user_id ?? 0) === $uid) $roles[] = 'Contraparte';
                if ((int) ($c->guarantor_user_id ?? 0) === $uid) $roles[] = 'Codeudor';
                if ((int) ($c->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($c->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $c->id);

                $amt = is_numeric($c->amount ?? null) && (float) $c->amount > 0
                    ? (' · $' . number_format((float) $c->amount, 0, ',', '.'))
                    : '';

                $items[] = [
                    'module' => 'Contratación Jurídica',
                    'module_icon' => 'gavel',
                    'module_color' => '#9a3412',
                    'code' => $c->code ?: ('#' . $c->id),
                    'title' => $c->title ?: ('Contratación #' . $c->id),
                    'subtitle' => strtoupper((string) ($c->contract_type ?? 'Jurídica')) . $amt,
                    'roles' => $roles ?: ['Asociado'],
                    'status_label' => ucfirst((string) ($c->status ?? 'Activo')),
                    'status_class' => in_array(strtolower((string) ($c->status ?? '')), ['firmado', 'activo', 'vigente', 'completado'], true) ? 'is-green' : 'is-blue',
                    'date' => $this->formatDate($c->updated_at ?: $c->created_at),
                    'sort_ts' => $this->sortTimestamp($c->updated_at ?: $c->created_at),
                    'show_url' => $this->safeRoute('backoffice.juridica.contrataciones.show', $c->id),
                    'edit_url' => $this->safeRoute('backoffice.juridica.contrataciones.edit', $c->id),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectLegacyContracts(int $uid, array $trackedContracts = [], array $trackedLeases = [], array $trackedSales = []): array
    {
        $items = [];
        $total = 0;

        // 1. contracts
        $cols = $this->tableCols('contracts');
        if (!empty($cols)) {
            try {
                $mCols = array_values(array_intersect(['owner_id', 'agent_id', 'tenant_id', 'debot_id', 'debtor_id', 'creator_id', 'editor_id', 'user_id'], array_keys($cols)));
                $tIds = array_keys($trackedContracts);
                if (!empty($mCols) || !empty($tIds)) {
                    $q = $this->modelQuery(Contract::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(40)->get() as $ct) {
                        $roles = [];
                        if ((int) ($ct->agent_id ?? 0) === $uid) $roles[] = 'Agente';
                        if ((int) ($ct->owner_id ?? 0) === $uid) $roles[] = 'Propietario';
                        if ((int) ($ct->tenant_id ?? 0) === $uid) $roles[] = 'Arrendatario';
                        if ((int) ($ct->debot_id ?? $ct->debtor_id ?? 0) === $uid) $roles[] = 'Codeudor';
                        if ((int) ($ct->creator_id ?? 0) === $uid) $roles[] = 'Creador';
                        $roles = $this->mergeTrackedRoles($roles, $trackedContracts, (int) $ct->id);

                        $items[] = [
                            'module' => 'Contrato',
                            'module_icon' => 'assignment',
                            'module_color' => '#c2410c',
                            'code' => $ct->code ?? ('#' . $ct->id),
                            'title' => $ct->name ?? $ct->title ?? ('Contrato #' . $ct->id),
                            'subtitle' => !empty($ct->date_ini) ? ('Vigencia: ' . $ct->date_ini . (!empty($ct->date_end) ? (' al ' . $ct->date_end) : '')) : 'Contrato inmobiliario registrado',
                            'roles' => $roles ?: ['Asociado'],
                            'status_label' => ($ct->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
                            'status_class' => ($ct->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($ct->updated_at ?: $ct->created_at),
                            'sort_ts' => $this->sortTimestamp($ct->updated_at ?: $ct->created_at),
                            'show_url' => $this->safeRoute('backoffice.contract.show', $ct),
                            'edit_url' => $this->safeRoute('backoffice.contract.edit', $ct),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 2. leases (arriendos)
        $lCols = $this->tableCols('leases');
        if (!empty($lCols)) {
            try {
                $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'agent_id', 'owner_id', 'tenant_id'], array_keys($lCols)));
                $jCols = array_values(array_intersect(['owners', 'tenants', 'debtors', 'agents', 'referers'], array_keys($lCols)));
                $tIds = array_keys($trackedLeases);
                if (!empty($mCols) || !empty($jCols) || !empty($tIds)) {
                    $q = $this->modelQuery(Lease::class)->where(function ($w) use ($mCols, $jCols, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        foreach ($jCols as $jc) $this->applyJsonIdMatch($w, $jc, $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(40)->get() as $l) {
                        $roles = [];
                        if ((int) ($l->creator_id ?? 0) === $uid) $roles[] = 'Creador';
                        if ($this->idInJsonOrScalar($l->agents ?? null, $uid)) $roles[] = 'Agente';
                        if ($this->idInJsonOrScalar($l->owners ?? null, $uid)) $roles[] = 'Propietario';
                        if ($this->idInJsonOrScalar($l->tenants ?? null, $uid)) $roles[] = 'Arrendatario';
                        if ($this->idInJsonOrScalar($l->debtors ?? null, $uid)) $roles[] = 'Codeudor';
                        if ($this->idInJsonOrScalar($l->referers ?? null, $uid)) $roles[] = 'Referente';
                        $roles = $this->mergeTrackedRoles($roles, $trackedLeases, (int) $l->id);

                        $canon = is_numeric($l->canon ?? null) && (float) $l->canon > 0
                            ? ('Canon: $' . number_format((float) $l->canon, 0, ',', '.'))
                            : 'Operación de arrendamiento';

                        $items[] = [
                            'module' => 'Contrato',
                            'module_icon' => 'vpn_key',
                            'module_color' => '#0284c7',
                            'code' => $l->code_lease ?: ('ARR-' . $l->id),
                            'title' => 'Arriendo ' . ($l->code_lease ?: ('#' . $l->id)),
                            'subtitle' => $canon . (!empty($l->date_ini) ? (' · Inicio ' . $l->date_ini) : ''),
                            'roles' => $roles ?: ['Gestor'],
                            'status_label' => ($l->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
                            'status_class' => ($l->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($l->updated_at ?: $l->created_at),
                            'sort_ts' => $this->sortTimestamp($l->updated_at ?: $l->created_at),
                            'show_url' => $this->safeRoute('backoffice.lease.show', $l),
                            'edit_url' => $this->safeRoute('backoffice.lease.edit', $l),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 3. sales (ventas)
        $sCols = $this->tableCols('sales');
        if (!empty($sCols)) {
            try {
                $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'agent_id', 'owner_id', 'buyer_id'], array_keys($sCols)));
                $tIds = array_keys($trackedSales);
                if (!empty($mCols) || !empty($tIds)) {
                    $q = $this->modelQuery(Sale::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(30)->get() as $s) {
                        $roles = $this->mergeTrackedRoles([], $trackedSales, (int) $s->id);
                        $items[] = [
                            'module' => 'Contrato',
                            'module_icon' => 'sell',
                            'module_color' => '#15803d',
                            'code' => 'VTA-' . $s->id,
                            'title' => $s->name ?? $s->title ?? ('Venta #' . $s->id),
                            'subtitle' => Str::limit(strip_tags((string) ($s->description ?? 'Operación de venta registrada')), 80),
                            'roles' => $roles ?: ['Gestor'],
                            'status_label' => ($s->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
                            'status_class' => ($s->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($s->updated_at ?: $s->created_at),
                            'sort_ts' => $this->sortTimestamp($s->updated_at ?: $s->created_at),
                            'show_url' => $this->safeRoute('backoffice.sale.show', $s),
                            'edit_url' => $this->safeRoute('backoffice.sale.edit', $s),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        return ['items' => $items, 'total' => $total];
    }

    protected function collectSignatures(int $uid, array $emails, string $doc, string $docRaw, array $tracked = []): array
    {
        $envCols = $this->tableCols('signature_envelopes');
        if (empty($envCols)) return ['items' => [], 'total' => 0];

        try {
            $signerEnvIds = [];
            $sigCols = $this->tableCols('signature_signers');
            if (!empty($sigCols)) {
                $hasSigCond = isset($sigCols['user_id'])
                    || isset($sigCols['signer_user_id'])
                    || (!empty($emails) && isset($sigCols['email']))
                    || ($doc !== '' && (isset($sigCols['doc_number']) || isset($sigCols['document_number'])));

                if ($hasSigCond) {
                    $sq = DB::table('signature_signers')->select('envelope_id')->where(function ($w) use ($sigCols, $uid, $emails, $doc, $docRaw) {
                        if (isset($sigCols['user_id'])) $w->orWhere('user_id', $uid);
                        if (isset($sigCols['signer_user_id'])) $w->orWhere('signer_user_id', $uid);
                        if (!empty($emails) && isset($sigCols['email'])) {
                            $w->orWhereIn(DB::raw('LOWER(email)'), $emails);
                        }
                        if ($doc !== '' && isset($sigCols['doc_number'])) {
                            $w->orWhere('doc_number', $doc);
                            if ($docRaw !== '' && $docRaw !== $doc) $w->orWhere('doc_number', $docRaw);
                        }
                        if ($doc !== '' && isset($sigCols['document_number'])) {
                            $w->orWhere('document_number', $doc);
                            if ($docRaw !== '' && $docRaw !== $doc) $w->orWhere('document_number', $docRaw);
                        }
                    });
                    $signerEnvIds = $sq->pluck('envelope_id')->unique()->all();
                }
            }

            $trackedIds = array_keys($tracked);
            $hasEnvCond = isset($envCols['created_by']) || isset($envCols['updated_by']) || !empty($signerEnvIds) || !empty($trackedIds);
            if (!$hasEnvCond) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(SignatureEnvelope::class)->where(function ($w) use ($envCols, $uid, $signerEnvIds, $trackedIds) {
                if (isset($envCols['created_by'])) $w->orWhere('created_by', $uid);
                if (isset($envCols['updated_by'])) $w->orWhere('updated_by', $uid);
                if (!empty($signerEnvIds)) $w->orWhereIn('id', $signerEnvIds);
                if (!empty($trackedIds)) $w->orWhereIn('id', $trackedIds);
            });

            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $env) {
                $roles = [];
                if ((int) ($env->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if (in_array($env->id, $signerEnvIds, true)) $roles[] = 'Firmante';
                if ((int) ($env->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $env->id);

                $st = strtolower((string) ($env->status ?? 'pendiente'));
                $items[] = [
                    'module' => 'Firma Electrónica',
                    'module_icon' => 'border_color',
                    'module_color' => '#0f766e',
                    'code' => $env->code ?: ('#' . $env->id),
                    'title' => $env->title ?: ('Sobre de Firma #' . $env->id),
                    'subtitle' => strtoupper((string) ($env->document_type ?? 'Documento')) . ' · Ley 527 de 1999',
                    'roles' => $roles ?: ['Asociado'],
                    'status_label' => ucfirst($st),
                    'status_class' => in_array($st, ['completado', 'firmado', 'completed'], true) ? 'is-green' : ($st === 'rechazado' || $st === 'anulado' ? 'is-red' : 'is-amber'),
                    'date' => $this->formatDate($env->updated_at ?: $env->created_at),
                    'sort_ts' => $this->sortTimestamp($env->updated_at ?: $env->created_at),
                    'show_url' => $this->safeRoute('backoffice.juridica.firmas.show', $env->id),
                    'edit_url' => null,
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectLegalTemplates(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('legal_document_templates');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['created_by', 'updated_by'], array_keys($cols)));
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(LegalDocumentTemplate::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $tpl) {
                $roles = [];
                if ((int) ($tpl->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($tpl->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $tpl->id);

                $items[] = [
                    'module' => 'Modelo Jurídico',
                    'module_icon' => 'description',
                    'module_color' => '#334155',
                    'code' => $tpl->code ?: ('#' . $tpl->id),
                    'title' => $tpl->title ?: ('Modelo #' . $tpl->id),
                    'subtitle' => trim(implode(' · ', array_filter([$tpl->area_tag ?? null, $tpl->part_name ?? null]))) ?: 'Plantilla dinámica jurídica',
                    'roles' => $roles ?: ['Gestor'],
                    'status_label' => ($tpl->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
                    'status_class' => ($tpl->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($tpl->updated_at ?: $tpl->created_at),
                    'sort_ts' => $this->sortTimestamp($tpl->updated_at ?: $tpl->created_at),
                    'show_url' => $this->safeRoute('backoffice.juridica.documentos.show', $tpl->id),
                    'edit_url' => $this->safeRoute('backoffice.juridica.documentos.edit', $tpl->id),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectInventories(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('inventories');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(
                ['landlord_user_id', 'tenant_user_id', 'owner_user_id', 'created_by', 'updated_by', 'creator_id', 'editor_id', 'user_id'],
                array_keys($cols)
            ));
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Inventory::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $inv) {
                $roles = [];
                if ((int) ($inv->landlord_user_id ?? 0) === $uid) $roles[] = 'Arrendador';
                if ((int) ($inv->tenant_user_id ?? 0) === $uid) $roles[] = 'Arrendatario';
                if ((int) ($inv->owner_user_id ?? 0) === $uid) $roles[] = 'Propietario';
                if ((int) ($inv->created_by ?? $inv->creator_id ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($inv->updated_by ?? $inv->editor_id ?? 0) === $uid) $roles[] = 'Editor';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $inv->id);

                $items[] = [
                    'module' => 'Inventario',
                    'module_icon' => 'assignment_turned_in',
                    'module_color' => '#0369a1',
                    'code' => $inv->code ?: ('INV-' . $inv->id),
                    'title' => $inv->name ?: ($inv->property_name ?: ($inv->property_address ?: ('Inventario #' . $inv->id))),
                    'subtitle' => trim(implode(' · ', array_filter([$inv->inventory_type ?? 'Acta de Inventario', $inv->property_address ?? null, $inv->initial_date ?? null]))),
                    'roles' => $roles ?: ['Asociado'],
                    'status_label' => ucfirst((string) ($inv->status ?? (($inv->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo'))),
                    'status_class' => 'is-blue',
                    'date' => $this->formatDate($inv->updated_at ?: $inv->created_at),
                    'sort_ts' => $this->sortTimestamp($inv->updated_at ?: $inv->created_at),
                    'show_url' => $this->safeRoute('backoffice.inventory.show', $inv),
                    'edit_url' => $this->safeRoute('backoffice.inventory.edit', $inv),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectAppointments(int $uid, array $emails, array $tracked = []): array
    {
        $items = [];
        $total = 0;

        // 1. Agenda moderna (cmi_appointments)
        $cols = $this->tableCols('cmi_appointments');
        if (!empty($cols)) {
            try {
                $tIds = array_keys($tracked);
                $hasCond = isset($cols['agent_id']) || isset($cols['client_user_id']) || isset($cols['created_by'])
                    || isset($cols['attendees_ids']) || (!empty($emails) && isset($cols['client_email'])) || !empty($tIds);

                if ($hasCond) {
                    $q = $this->modelQuery(AgendaAppointment::class)->where(function ($w) use ($cols, $uid, $emails, $tIds) {
                        if (isset($cols['agent_id'])) $w->orWhere('agent_id', $uid);
                        if (isset($cols['client_user_id'])) $w->orWhere('client_user_id', $uid);
                        if (isset($cols['created_by'])) $w->orWhere('created_by', $uid);
                        if (isset($cols['attendees_ids'])) $this->applyJsonIdMatch($w, 'attendees_ids', $uid);
                        if (!empty($emails) && isset($cols['client_email'])) {
                            $w->orWhereIn(DB::raw('LOWER(client_email)'), $emails);
                        }
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });

                    $total += (clone $q)->count();
                    $orderCol = isset($cols['appointment_date']) ? 'appointment_date' : 'created_at';
                    foreach ($q->orderBy($orderCol, 'DESC')->limit(60)->get() as $ap) {
                        $roles = [];
                        if ((int) ($ap->agent_id ?? 0) === $uid) $roles[] = 'Agente';
                        if ((int) ($ap->client_user_id ?? 0) === $uid) $roles[] = 'Cliente';
                        if ((int) ($ap->created_by ?? 0) === $uid) $roles[] = 'Organizador';
                        if ($this->idInJsonOrScalar($ap->attendees_ids ?? null, $uid)) $roles[] = 'Asistente';
                        $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $ap->id);

                        $whenRaw = trim((string) ($ap->appointment_date ?? '') . ' ' . (string) ($ap->start_time ?? ''));
                        $st = strtolower((string) ($ap->status ?? 'programada'));

                        $items[] = [
                            'module' => 'Agenda / Cita',
                            'module_icon' => 'event',
                            'module_color' => '#0284c7',
                            'code' => $ap->code ?: ($whenRaw !== '' ? Str::limit($whenRaw, 16, '') : ('#' . $ap->id)),
                            'title' => $ap->title ?: ('Cita #' . $ap->id),
                            'subtitle' => trim(implode(' · ', array_filter([$ap->appointment_type ?? null, $ap->client_name ?? null, $ap->location_address ?? null]))),
                            'roles' => $roles ?: ['Participante'],
                            'status_label' => ucfirst($st),
                            'status_class' => in_array($st, ['confirmada', 'realizada', 'completada'], true) ? 'is-green' : ($st === 'cancelada' ? 'is-red' : 'is-amber'),
                            'date' => $this->formatDate($whenRaw !== '' ? $whenRaw : $ap->created_at),
                            'sort_ts' => $this->sortTimestamp($whenRaw !== '' ? $whenRaw : $ap->created_at),
                            'show_url' => $this->safeRoute('backoffice.agenda.index'),
                            'edit_url' => null,
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 2. Citas heredadas (appointments)
        $aCols = $this->tableCols('appointments');
        if (!empty($aCols)) {
            try {
                $mCols = array_values(array_intersect(['user_id', 'agente_id', 'agent_id'], array_keys($aCols)));
                if (!empty($mCols)) {
                    $q = $this->modelQuery(Appointment::class)->where(function ($w) use ($mCols, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('created_at', 'DESC')->limit(30)->get() as $ap) {
                        $roles = [];
                        if ((int) ($ap->agente_id ?? $ap->agent_id ?? 0) === $uid) $roles[] = 'Agente';
                        if ((int) ($ap->user_id ?? 0) === $uid) $roles[] = 'Cliente';
                        $items[] = [
                            'module' => 'Agenda / Cita',
                            'module_icon' => 'event',
                            'module_color' => '#0284c7',
                            'code' => 'CITA-' . $ap->id,
                            'title' => 'Cita programada #' . $ap->id,
                            'subtitle' => !empty($ap->date) ? ('Fecha: ' . $ap->date) : 'Cita histórica en agenda',
                            'roles' => $roles ?: ['Participante'],
                            'status_label' => ucfirst((string) ($ap->status ?? 'Registrada')),
                            'status_class' => 'is-blue',
                            'date' => $this->formatDate($ap->date ?: $ap->created_at),
                            'sort_ts' => $this->sortTimestamp($ap->date ?: $ap->created_at),
                            'show_url' => $this->safeRoute('backoffice.agenda.index'),
                            'edit_url' => null,
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        return ['items' => $items, 'total' => $total];
    }

    protected function collectPosts(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('posts');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['author_id', 'creator_id', 'editor_id', 'user_id', 'created_by', 'updated_by'], array_keys($cols)));
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Post::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $post) {
                $roles = [];
                if ((int) ($post->author_id ?? 0) === $uid) $roles[] = 'Autor';
                if ((int) ($post->creator_id ?? $post->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($post->editor_id ?? $post->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $post->id);

                $items[] = [
                    'module' => 'Noticia / Blog',
                    'module_icon' => 'dvr',
                    'module_color' => '#1d4ed8',
                    'code' => '#' . $post->id,
                    'title' => $post->title ?: ('Noticia #' . $post->id),
                    'subtitle' => Str::limit(strip_tags((string) ($post->extract ?? $post->subtitle ?? $post->description ?? '')), 90),
                    'roles' => $roles ?: ['Autor'],
                    'status_label' => $post->deleted_at ? 'Papelera' : (($post->active ?? 'Si') === 'Si' ? 'Publicada' : 'Borrador'),
                    'status_class' => $post->deleted_at ? 'is-red' : (($post->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber'),
                    'date' => $this->formatDate($post->updated_at ?: $post->created_at),
                    'sort_ts' => $this->sortTimestamp($post->updated_at ?: $post->created_at),
                    'show_url' => $this->safeRoute('backoffice.post.show', $post->slug ?: $post->id),
                    'edit_url' => $this->safeRoute('backoffice.post.edit', $post->slug ?: $post->id),
                    'public_url' => (!$post->deleted_at && ($post->active ?? 'Si') === 'Si') ? url('detalle-de-noticia/' . ($post->slug ?: $post->id)) : null,
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectServices(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('services');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'created_by', 'updated_by', 'agent_id'], array_keys($cols)));
            $pivotIds = !empty($this->tableCols('service_user'))
                ? DB::table('service_user')->where('user_id', $uid)->pluck('service_id')->all()
                : [];
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($pivotIds) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Service::class)->where(function ($w) use ($mCols, $pivotIds, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($pivotIds)) $w->orWhereIn('id', $pivotIds);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $srv) {
                $roles = [];
                if ((int) ($srv->creator_id ?? $srv->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($srv->editor_id ?? $srv->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                if (in_array($srv->id, $pivotIds, true) || (int) ($srv->agent_id ?? 0) === $uid) $roles[] = 'Responsable';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $srv->id);

                $items[] = [
                    'module' => 'Servicio',
                    'module_icon' => 'star',
                    'module_color' => '#d97706',
                    'code' => $srv->code ?: ('#' . $srv->id),
                    'title' => $srv->name ?: ('Servicio #' . $srv->id),
                    'subtitle' => Str::limit(strip_tags((string) ($srv->subtitle ?? $srv->description ?? '')), 90),
                    'roles' => $roles ?: ['Gestor'],
                    'status_label' => $srv->deleted_at ? 'Papelera' : (($srv->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo'),
                    'status_class' => $srv->deleted_at ? 'is-red' : (($srv->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber'),
                    'date' => $this->formatDate($srv->updated_at ?: $srv->created_at),
                    'sort_ts' => $this->sortTimestamp($srv->updated_at ?: $srv->created_at),
                    'show_url' => $this->safeRoute('backoffice.service.show', $srv->slug ?: $srv->id),
                    'edit_url' => $this->safeRoute('backoffice.service.edit', $srv->slug ?: $srv->id),
                    'public_url' => (!$srv->deleted_at && ($srv->active ?? 'Si') === 'Si') ? url('detalle-de-servicio/' . ($srv->slug ?: $srv->id)) : null,
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectProducts(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('products');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'created_by', 'updated_by', 'agent_id', 'owner_id'], array_keys($cols)));
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Product::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(40)->get();

            $items = [];
            foreach ($rows as $pr) {
                $roles = [];
                if ((int) ($pr->creator_id ?? $pr->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($pr->editor_id ?? $pr->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                if ((int) ($pr->owner_id ?? $pr->user_id ?? 0) === $uid) $roles[] = 'Propietario';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $pr->id);

                $items[] = [
                    'module' => 'Producto / Enser',
                    'module_icon' => 'shopping_basket',
                    'module_color' => '#ea580c',
                    'code' => $pr->code ?? ('#' . $pr->id),
                    'title' => $pr->name ?? $pr->title ?? ('Producto #' . $pr->id),
                    'subtitle' => Str::limit(strip_tags((string) ($pr->description ?? '')), 85),
                    'roles' => $roles ?: ['Gestor'],
                    'status_label' => ($pr->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
                    'status_class' => ($pr->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($pr->updated_at ?: $pr->created_at),
                    'sort_ts' => $this->sortTimestamp($pr->updated_at ?: $pr->created_at),
                    'show_url' => $this->safeRoute('backoffice.product.show', $pr->slug ?: $pr->id),
                    'edit_url' => $this->safeRoute('backoffice.product.edit', $pr->slug ?: $pr->id),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectFaqs(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('faqs');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'created_by', 'updated_by'], array_keys($cols)));
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Faq::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $faq) {
                $roles = [];
                if ((int) ($faq->creator_id ?? $faq->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($faq->editor_id ?? $faq->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $faq->id);

                $items[] = [
                    'module' => 'FAQ',
                    'module_icon' => 'help_outline',
                    'module_color' => '#6d28d9',
                    'code' => '#' . $faq->id,
                    'title' => $faq->question ?? $faq->name ?? ('FAQ #' . $faq->id),
                    'subtitle' => Str::limit(strip_tags((string) ($faq->answer ?? '')), 90),
                    'roles' => $roles ?: ['Autor'],
                    'status_label' => ($faq->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
                    'status_class' => ($faq->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($faq->updated_at ?: $faq->created_at),
                    'sort_ts' => $this->sortTimestamp($faq->updated_at ?: $faq->created_at),
                    'show_url' => $this->safeRoute('backoffice.faq.show', $faq),
                    'edit_url' => $this->safeRoute('backoffice.faq.edit', $faq),
                    'public_url' => url('preguntas-frecuentes'),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectGlossaries(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('glossaries');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'created_by', 'updated_by'], array_keys($cols)));
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Glossary::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $gl) {
                $roles = [];
                if ((int) ($gl->creator_id ?? $gl->created_by ?? 0) === $uid) $roles[] = 'Creador';
                if ((int) ($gl->editor_id ?? $gl->updated_by ?? 0) === $uid) $roles[] = 'Editor';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $gl->id);

                $items[] = [
                    'module' => 'Glosario',
                    'module_icon' => 'menu_book',
                    'module_color' => '#7c3aed',
                    'code' => '#' . $gl->id,
                    'title' => $gl->name ?? ('Término #' . $gl->id),
                    'subtitle' => Str::limit(strip_tags((string) ($gl->description ?? '')), 90),
                    'roles' => $roles ?: ['Autor'],
                    'status_label' => ($gl->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
                    'status_class' => ($gl->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($gl->updated_at ?: $gl->created_at),
                    'sort_ts' => $this->sortTimestamp($gl->updated_at ?: $gl->created_at),
                    'show_url' => $this->safeRoute('backoffice.glossary.show', $gl),
                    'edit_url' => $this->safeRoute('backoffice.glossary.edit', $gl),
                    'public_url' => url('glosario'),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectSurveys(int $uid, array $emails, array $tracked = []): array
    {
        $items = [];
        $total = 0;

        // 1. Encuestas creadas / editadas
        $cols = $this->tableCols('surveys');
        if (!empty($cols)) {
            try {
                $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'created_by', 'updated_by'], array_keys($cols)));
                $tIds = array_keys($tracked);
                if (!empty($mCols) || !empty($tIds)) {
                    $q = $this->modelQuery(Survey::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(50)->get() as $sv) {
                        $roles = $this->mergeTrackedRoles([], $tracked, (int) $sv->id);
                        $items[] = [
                            'module' => 'Encuesta',
                            'module_icon' => 'poll',
                            'module_color' => '#9333ea',
                            'code' => '#' . $sv->id,
                            'title' => $sv->name ?? $sv->title ?? ('Encuesta #' . $sv->id),
                            'subtitle' => Str::limit(strip_tags((string) ($sv->description ?? '')), 85),
                            'roles' => $roles ?: ['Creador / Gestor'],
                            'status_label' => ($sv->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
                            'status_class' => ($sv->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($sv->updated_at ?: $sv->created_at),
                            'sort_ts' => $this->sortTimestamp($sv->updated_at ?: $sv->created_at),
                            'show_url' => $this->safeRoute('backoffice.survey.show', $sv),
                            'edit_url' => $this->safeRoute('backoffice.survey.edit', $sv),
                            'public_url' => url('encuestas'),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 2. Respuestas enviadas por el usuario en encuestas
        $rCols = $this->tableCols('survey_responses');
        if (!empty($rCols)) {
            try {
                $hasCond = isset($rCols['user_id']) || (!empty($emails) && isset($rCols['email']));
                if ($hasCond) {
                    $q = SurveyResponse::with('survey')->where(function ($w) use ($rCols, $uid, $emails) {
                        if (isset($rCols['user_id'])) $w->orWhere('user_id', $uid);
                        if (!empty($emails) && isset($rCols['email'])) {
                            $w->orWhereIn(DB::raw('LOWER(email)'), $emails);
                        }
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('created_at', 'DESC')->limit(30)->get() as $sr) {
                        $sv = $sr->survey;
                        $items[] = [
                            'module' => 'Encuesta',
                            'module_icon' => 'how_to_vote',
                            'module_color' => '#7e22ce',
                            'code' => 'RESP-' . $sr->id,
                            'title' => optional($sv)->name ?: ('Respuesta de Encuesta #' . $sr->id),
                            'subtitle' => 'Participación registrada en encuesta de la plataforma',
                            'roles' => ['Encuestado'],
                            'status_label' => 'Respondida',
                            'status_class' => 'is-blue',
                            'date' => $this->formatDate($sr->created_at),
                            'sort_ts' => $this->sortTimestamp($sr->created_at),
                            'show_url' => $sv ? $this->safeRoute('backoffice.survey_response.show', [$sv->id, $sr->id]) : null,
                            'edit_url' => null,
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        return ['items' => $items, 'total' => $total];
    }

    protected function collectReviews(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('cmi_reviews');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['created_by', 'creator_id', 'user_id'], array_keys($cols)));
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Review::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(40)->get();

            $items = [];
            foreach ($rows as $rv) {
                $roles = [];
                if ((int) ($rv->created_by ?? 0) === $uid) $roles[] = 'Creador';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $rv->id);

                $items[] = [
                    'module' => 'Reseña / Testimonio',
                    'module_icon' => 'star_rate',
                    'module_color' => '#ca8a04',
                    'code' => str_repeat('★', max(1, min(5, (int) ($rv->rating ?? 5)))),
                    'title' => $rv->author_name ?: ('Reseña #' . $rv->id),
                    'subtitle' => Str::limit(strip_tags((string) ($rv->comment ?? '')), 90),
                    'roles' => $roles ?: ['Registrado por'],
                    'status_label' => ($rv->active ?? 'Si') === 'Si' ? 'Visible' : 'Oculta',
                    'status_class' => ($rv->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($rv->updated_at ?: $rv->created_at),
                    'sort_ts' => $this->sortTimestamp($rv->updated_at ?: $rv->created_at),
                    'show_url' => $this->safeRoute('backoffice.review.show', $rv->id),
                    'edit_url' => $this->safeRoute('backoffice.review.edit', $rv->id),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectPayments(int $uid, array $emails, string $doc, string $docRaw, array $tracked = []): array
    {
        $cols = $this->tableCols('payments');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $tIds = array_keys($tracked);
            $hasCond = isset($cols['user_id']) || isset($cols['creator_id']) || isset($cols['created_by'])
                || (!empty($emails) && (isset($cols['email']) || isset($cols['payer_email'])))
                || ($doc !== '' && (isset($cols['document_number']) || isset($cols['payer_document'])))
                || !empty($tIds);

            if (!$hasCond) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Payment::class)->where(function ($w) use ($cols, $uid, $emails, $doc, $docRaw, $tIds) {
                if (isset($cols['user_id'])) $w->orWhere('user_id', $uid);
                if (isset($cols['creator_id'])) $w->orWhere('creator_id', $uid);
                if (isset($cols['created_by'])) $w->orWhere('created_by', $uid);
                if (!empty($emails) && isset($cols['email'])) $w->orWhereIn(DB::raw('LOWER(email)'), $emails);
                if (!empty($emails) && isset($cols['payer_email'])) $w->orWhereIn(DB::raw('LOWER(payer_email)'), $emails);
                if ($doc !== '' && isset($cols['document_number'])) {
                    $w->orWhere('document_number', $doc);
                    if ($docRaw !== '' && $docRaw !== $doc) $w->orWhere('document_number', $docRaw);
                }
                if ($doc !== '' && isset($cols['payer_document'])) {
                    $w->orWhere('payer_document', $doc);
                }
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });

            $total = (clone $q)->count();
            $rows = $q->orderBy('created_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $pay) {
                $roles = [];
                if ((int) ($pay->user_id ?? 0) === $uid) $roles[] = 'Titular / Gestor';
                else $roles[] = 'Pagador';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $pay->id);

                $amt = is_numeric($pay->amount ?? null) ? ('$' . number_format((float) $pay->amount, 0, ',', '.')) : '';
                $items[] = [
                    'module' => 'Pago',
                    'module_icon' => 'payment',
                    'module_color' => '#0f766e',
                    'code' => $pay->reference ?? ('#' . $pay->id),
                    'title' => trim(($pay->concept ?? 'Pago registrado') . ($amt ? (' · ' . $amt) : '')),
                    'subtitle' => trim(implode(' · ', array_filter([$pay->name ?? null, $pay->gateway_code ?? null, $pay->payment_method ?? null]))),
                    'roles' => $roles,
                    'status_label' => ucfirst((string) ($pay->status ?? 'Registrado')),
                    'status_class' => in_array(strtolower((string) ($pay->status ?? '')), ['aprobado', 'pagado', 'approved', 'completed'], true) ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($pay->paid_at ?: $pay->payment_date ?: $pay->created_at),
                    'sort_ts' => $this->sortTimestamp($pay->paid_at ?: $pay->payment_date ?: $pay->created_at),
                    'show_url' => $this->safeRoute('backoffice.payment.show', $pay),
                    'edit_url' => $this->safeRoute('backoffice.payment.edit', $pay),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectCashReceipts(int $uid, array $emails, string $doc, string $docRaw, array $tracked = []): array
    {
        $cols = $this->tableCols('cash_receipts');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['user_id', 'creator_id', 'editor_id', 'created_by', 'agent_id', 'client_id', 'owner_id'], array_keys($cols)));
            $tIds = array_keys($tracked);
            $hasCond = !empty($mCols)
                || (!empty($emails) && isset($cols['email']))
                || ($doc !== '' && (isset($cols['document_number']) || isset($cols['document'])))
                || !empty($tIds);

            if (!$hasCond) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(CashReceipt::class)->where(function ($w) use ($mCols, $cols, $uid, $emails, $doc, $docRaw, $tIds) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($emails) && isset($cols['email'])) $w->orWhereIn(DB::raw('LOWER(email)'), $emails);
                if ($doc !== '' && isset($cols['document_number'])) {
                    $w->orWhere('document_number', $doc);
                    if ($docRaw !== '' && $docRaw !== $doc) $w->orWhere('document_number', $docRaw);
                }
                if ($doc !== '' && isset($cols['document'])) {
                    $w->orWhere('document', $doc);
                }
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('created_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $cr) {
                $roles = $this->mergeTrackedRoles([], $tracked, (int) $cr->id);
                if (empty($roles)) {
                    $roles[] = ($doc !== '' && preg_replace('/\D+/', '', (string) ($cr->document_number ?? '')) === $doc)
                        ? 'Titular del Recibo'
                        : 'Asociado';
                }

                $rawVal = $cr->payment ?? $cr->total ?? $cr->amount ?? null;
                $val = is_numeric($rawVal) ? ('$' . number_format((float) $rawVal, 0, ',', '.')) : '';
                $items[] = [
                    'module' => 'Recibo de Caja',
                    'module_icon' => 'receipt',
                    'module_color' => '#047857',
                    'code' => 'RC-' . str_pad((string) $cr->id, 4, '0', STR_PAD_LEFT),
                    'title' => trim(($cr->concept ?? ('Recibo de Caja #' . $cr->id)) . ($val ? (' · ' . $val) : '')),
                    'subtitle' => trim(implode(' · ', array_filter([$cr->received_from ?? null, $cr->document_number ? ('Doc. ' . $cr->document_number) : null]))),
                    'roles' => $roles,
                    'status_label' => $cr->deleted_at ? 'Anulado' : 'Emitido',
                    'status_class' => $cr->deleted_at ? 'is-red' : 'is-green',
                    'date' => $this->formatDate($cr->date ?: $cr->created_at),
                    'sort_ts' => $this->sortTimestamp($cr->date ?: $cr->created_at),
                    'show_url' => $this->safeRoute('backoffice.cashreceipt.show', $cr),
                    'edit_url' => $this->safeRoute('backoffice.cashreceipt.edit', $cr),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectCommissions(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('commissions');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['user_id', 'agent_id', 'creator_id', 'editor_id'], array_keys($cols)));
            $pivotIds = !empty($this->tableCols('commission_user'))
                ? DB::table('commission_user')->where('user_id', $uid)->pluck('commission_id')->all()
                : [];
            $tIds = array_keys($tracked);
            if (empty($mCols) && empty($pivotIds) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Commission::class)->where(function ($w) use ($mCols, $pivotIds, $tIds, $uid) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($pivotIds)) $w->orWhereIn('id', $pivotIds);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(40)->get();

            $items = [];
            foreach ($rows as $cm) {
                $roles = [];
                if ((int) ($cm->user_id ?? 0) === $uid || in_array($cm->id, $pivotIds, true)) $roles[] = 'Beneficiario';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $cm->id);

                $amt = is_numeric($cm->amount ?? null) ? (' · $' . number_format((float) $cm->amount, 0, ',', '.')) : '';
                $items[] = [
                    'module' => 'Comisión',
                    'module_icon' => 'trending_up',
                    'module_color' => '#15803d',
                    'code' => '#' . $cm->id,
                    'title' => ($cm->title ?? $cm->type_concept ?? ('Comisión #' . $cm->id)) . $amt,
                    'subtitle' => Str::limit(strip_tags((string) ($cm->description ?? '')), 85),
                    'roles' => $roles ?: ['Beneficiario'],
                    'status_label' => ($cm->paid ?? 'No') === 'Si' ? 'Pagada' : (($cm->approved ?? 'No') === 'Si' ? 'Aprobada' : 'Pendiente'),
                    'status_class' => ($cm->paid ?? 'No') === 'Si' ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($cm->date ?: $cm->updated_at ?: $cm->created_at),
                    'sort_ts' => $this->sortTimestamp($cm->date ?: $cm->updated_at ?: $cm->created_at),
                    'show_url' => $this->safeRoute('backoffice.commission.show', $cm),
                    'edit_url' => $this->safeRoute('backoffice.commission.edit', $cm),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectPqrsfs(int $uid, array $emails, array $tracked = []): array
    {
        $cols = $this->tableCols('pqrsfs');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['user_id', 'agent_id', 'creator_id', 'editor_id', 'assigned_to'], array_keys($cols)));
            $tIds = array_keys($tracked);
            $hasCond = !empty($mCols) || (!empty($emails) && isset($cols['email'])) || !empty($tIds);
            if (!$hasCond) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(Pqrsf::class)->where(function ($w) use ($mCols, $cols, $uid, $emails, $tIds) {
                foreach ($mCols as $c) $w->orWhere($c, $uid);
                if (!empty($emails) && isset($cols['email'])) $w->orWhereIn(DB::raw('LOWER(email)'), $emails);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('created_at', 'DESC')->limit(40)->get();

            $items = [];
            foreach ($rows as $pq) {
                $roles = $this->mergeTrackedRoles([], $tracked, (int) $pq->id);
                if (empty($roles)) $roles[] = 'Solicitante / Gestor';

                $items[] = [
                    'module' => 'PQRSF',
                    'module_icon' => 'headset_mic',
                    'module_color' => '#dc2626',
                    'code' => strtoupper((string) ($pq->type ?? 'PQRSF')) . ' #' . $pq->id,
                    'title' => $pq->subject ?? $pq->name ?? ('Solicitud PQRSF #' . $pq->id),
                    'subtitle' => Str::limit(strip_tags((string) ($pq->message ?? '')), 90),
                    'roles' => $roles,
                    'status_label' => ucfirst((string) ($pq->status ?? 'Abierta')),
                    'status_class' => in_array(strtolower((string) ($pq->status ?? '')), ['resuelta', 'cerrada'], true) ? 'is-green' : 'is-amber',
                    'date' => $this->formatDate($pq->updated_at ?: $pq->created_at),
                    'sort_ts' => $this->sortTimestamp($pq->updated_at ?: $pq->created_at),
                    'show_url' => $this->safeRoute('backoffice.pqrsf.show', $pq),
                    'edit_url' => $this->safeRoute('backoffice.pqrsf.edit', $pq),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectContactsAndLeads(int $uid, array $emails, array $tracked = []): array
    {
        $items = [];
        $total = 0;

        // 1. contacts
        $cols = $this->tableCols('contacts');
        if (!empty($cols)) {
            try {
                $mCols = array_values(array_intersect(['agent_id', 'user_id', 'creator_id', 'editor_id', 'ceo_id'], array_keys($cols)));
                $tIds = array_keys($tracked);
                $hasCond = !empty($mCols) || (!empty($emails) && isset($cols['email'])) || !empty($tIds);
                if ($hasCond) {
                    $q = $this->modelQuery(Contact::class)->where(function ($w) use ($mCols, $cols, $uid, $emails, $tIds) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($emails) && isset($cols['email'])) $w->orWhereIn(DB::raw('LOWER(email)'), $emails);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('created_at', 'DESC')->limit(40)->get() as $ct) {
                        $roles = [];
                        if ((int) ($ct->agent_id ?? 0) === $uid) $roles[] = 'Agente Asignado';
                        if ((int) ($ct->ceo_id ?? 0) === $uid) $roles[] = 'Gerencia';
                        $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $ct->id);
                        if (empty($roles)) $roles[] = 'Contacto';

                        $items[] = [
                            'module' => 'Contacto / Lead',
                            'module_icon' => 'mail_outline',
                            'module_color' => '#2563eb',
                            'code' => 'CNT-' . $ct->id,
                            'title' => $ct->name ?? $ct->subject ?? ('Mensaje #' . $ct->id),
                            'subtitle' => Str::limit(strip_tags((string) ($ct->message ?? $ct->subject ?? $ct->email ?? '')), 90),
                            'roles' => $roles,
                            'status_label' => ($ct->active ?? 'Si') === 'Si' ? 'Activo' : 'Archivado',
                            'status_class' => 'is-blue',
                            'date' => $this->formatDate($ct->created_at),
                            'sort_ts' => $this->sortTimestamp($ct->created_at),
                            'show_url' => $this->safeRoute('backoffice.contact.show', $ct),
                            'edit_url' => $this->safeRoute('backoffice.contact.edit', $ct),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 2. indexes (consultas web de inmuebles/servicios/contáctenos)
        $iCols = $this->tableCols('indexes');
        if (!empty($iCols)) {
            try {
                $mCols = array_values(array_intersect(['agent_id', 'ceo_id', 'user_id'], array_keys($iCols)));
                $hasCond = !empty($mCols) || (!empty($emails) && isset($iCols['email']));
                if ($hasCond) {
                    $q = $this->modelQuery(Index::class)->where(function ($w) use ($mCols, $iCols, $uid, $emails) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($emails) && isset($iCols['email'])) $w->orWhereIn(DB::raw('LOWER(email)'), $emails);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('created_at', 'DESC')->limit(40)->get() as $ix) {
                        $roles = [];
                        if ((int) ($ix->agent_id ?? 0) === $uid) $roles[] = 'Agente Asignado';
                        if ((int) ($ix->ceo_id ?? 0) === $uid) $roles[] = 'Gerencia';
                        if (empty($roles)) $roles[] = 'Remitente Web';

                        $items[] = [
                            'module' => 'Contacto / Lead',
                            'module_icon' => 'contact_phone',
                            'module_color' => '#1d4ed8',
                            'code' => 'WEB-' . $ix->id,
                            'title' => trim(($ix->name ?: 'Consulta Web') . (!empty($ix->subject) ? (' · ' . $ix->subject) : '')),
                            'subtitle' => Str::limit(strip_tags((string) ($ix->message ?? $ix->phone ?? $ix->email ?? '')), 90),
                            'roles' => $roles,
                            'status_label' => ($ix->active ?? 'Si') === 'Si' ? 'Activa' : 'Atendida',
                            'status_class' => 'is-blue',
                            'date' => $this->formatDate($ix->created_at),
                            'sort_ts' => $this->sortTimestamp($ix->created_at),
                            'show_url' => $this->safeRoute('backoffice.index.show', $ix->id),
                            'edit_url' => $this->safeRoute('backoffice.index.edit', $ix->id),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        return ['items' => $items, 'total' => $total];
    }

    protected function collectEntitiesAndCompanies(int $uid, array $trackedEnt = [], array $trackedAg = [], array $trackedComp = []): array
    {
        $items = [];
        $total = 0;

        // 1. entities
        $cols = $this->tableCols('entities');
        if (!empty($cols)) {
            try {
                $mCols = array_values(array_intersect(['contact_id', 'creator_id', 'editor_id', 'user_id'], array_keys($cols)));
                $pivotIds = !empty($this->tableCols('entity_user'))
                    ? DB::table('entity_user')->where('user_id', $uid)->pluck('entity_id')->all()
                    : [];
                $tIds = array_keys($trackedEnt);
                if (!empty($mCols) || !empty($pivotIds) || !empty($tIds)) {
                    $q = $this->modelQuery(Entity::class)->with('type_entity')->where(function ($w) use ($mCols, $pivotIds, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($pivotIds)) $w->orWhereIn('id', $pivotIds);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(40)->get() as $ent) {
                        $roles = [];
                        if ((int) ($ent->contact_id ?? 0) === $uid) $roles[] = 'Contacto Interno';
                        $roles = $this->mergeTrackedRoles($roles, $trackedEnt, (int) $ent->id);
                        $items[] = [
                            'module' => 'Entidad',
                            'module_icon' => 'account_balance',
                            'module_color' => '#0d9488',
                            'code' => optional($ent->type_entity)->name ?: ('#' . $ent->id),
                            'title' => $ent->name,
                            'subtitle' => Str::limit((string) ($ent->plain_address ?? $ent->representative_name ?? ''), 85),
                            'roles' => $roles ?: ['Asociado'],
                            'status_label' => ($ent->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
                            'status_class' => ($ent->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($ent->updated_at ?: $ent->created_at),
                            'sort_ts' => $this->sortTimestamp($ent->updated_at ?: $ent->created_at),
                            'show_url' => $this->safeRoute('backoffice.entity.show', $ent),
                            'edit_url' => $this->safeRoute('backoffice.entity.edit', $ent),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 2. agencies
        $aCols = $this->tableCols('agencies');
        if (!empty($aCols)) {
            try {
                $mCols = array_values(array_intersect(['ceo_id', 'contact_id', 'creator_id', 'editor_id'], array_keys($aCols)));
                $tIds = array_keys($trackedAg);
                if (!empty($mCols) || !empty($tIds)) {
                    $q = $this->modelQuery(Agency::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(20)->get() as $ag) {
                        $roles = [];
                        if ((int) ($ag->ceo_id ?? 0) === $uid) $roles[] = 'Gerente / CEO';
                        if ((int) ($ag->contact_id ?? 0) === $uid) $roles[] = 'Contacto Principal';
                        $roles = $this->mergeTrackedRoles($roles, $trackedAg, (int) $ag->id);
                        $items[] = [
                            'module' => 'Entidad',
                            'module_icon' => 'business',
                            'module_color' => '#0f766e',
                            'code' => $ag->nit ? ('NIT ' . $ag->nit) : ('AG-' . $ag->id),
                            'title' => $ag->name ?: ('Inmobiliaria #' . $ag->id),
                            'subtitle' => $ag->slogan ?: 'Agencia / Inmobiliaria asociada',
                            'roles' => $roles ?: ['Asociado'],
                            'status_label' => ($ag->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
                            'status_class' => ($ag->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($ag->updated_at ?: $ag->created_at),
                            'sort_ts' => $this->sortTimestamp($ag->updated_at ?: $ag->created_at),
                            'show_url' => $this->safeRoute('backoffice.agency.show', $ag),
                            'edit_url' => $this->safeRoute('backoffice.agency.edit', $ag),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 3. companies
        $cCols = $this->tableCols('companies');
        if (!empty($cCols)) {
            try {
                $mCols = array_values(array_intersect(['contact_id', 'creator_id', 'editor_id'], array_keys($cCols)));
                $tIds = array_keys($trackedComp);
                if (!empty($mCols) || !empty($tIds)) {
                    $q = $this->modelQuery(Company::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(20)->get() as $cp) {
                        $roles = [];
                        if ((int) ($cp->contact_id ?? 0) === $uid) $roles[] = 'Contacto';
                        $roles = $this->mergeTrackedRoles($roles, $trackedComp, (int) $cp->id);
                        $items[] = [
                            'module' => 'Entidad',
                            'module_icon' => 'apartment',
                            'module_color' => '#0d9488',
                            'code' => $cp->nit ? ('NIT ' . $cp->nit) : ('EMP-' . $cp->id),
                            'title' => $cp->name ?: ('Empresa #' . $cp->id),
                            'subtitle' => $cp->slogan ?: 'Empresa registrada',
                            'roles' => $roles ?: ['Asociado'],
                            'status_label' => ($cp->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
                            'status_class' => ($cp->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($cp->updated_at ?: $cp->created_at),
                            'sort_ts' => $this->sortTimestamp($cp->updated_at ?: $cp->created_at),
                            'show_url' => $this->safeRoute('backoffice.company.show', $cp),
                            'edit_url' => $this->safeRoute('backoffice.company.edit', $cp),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        return ['items' => $items, 'total' => $total];
    }

    protected function collectBanners(int $uid, array $trackedPopups = [], array $trackedBanners = []): array
    {
        $items = [];
        $total = 0;

        $pCols = $this->tableCols('popup_banners');
        if (!empty($pCols)) {
            $tIds = array_keys($trackedPopups);
            $hasCond = isset($pCols['created_by']) || !empty($tIds);
            if ($hasCond) {
                try {
                    $q = $this->modelQuery(PopupBanner::class)->where(function ($w) use ($pCols, $tIds, $uid) {
                        if (isset($pCols['created_by'])) $w->orWhere('created_by', $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(20)->get() as $pb) {
                        $roles = [];
                        if ((int) ($pb->created_by ?? 0) === $uid) $roles[] = 'Creador';
                        $roles = $this->mergeTrackedRoles($roles, $trackedPopups, (int) $pb->id);
                        $items[] = [
                            'module' => 'Banner / Popup',
                            'module_icon' => 'announcement',
                            'module_color' => '#db2777',
                            'code' => 'POP-' . $pb->id,
                            'title' => $pb->title ?: ($pb->name ?: ('Popup #' . $pb->id)),
                            'subtitle' => trim((string) ($pb->subtitle ?? '')),
                            'roles' => $roles ?: ['Gestor'],
                            'status_label' => ($pb->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
                            'status_class' => ($pb->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($pb->updated_at ?: $pb->created_at),
                            'sort_ts' => $this->sortTimestamp($pb->updated_at ?: $pb->created_at),
                            'show_url' => $this->safeRoute('backoffice.popup_banner.edit', $pb->id),
                            'edit_url' => $this->safeRoute('backoffice.popup_banner.edit', $pb->id),
                        ];
                    }
                } catch (\Throwable $e) {}
            }
        }

        $bCols = $this->tableCols('banners');
        if (!empty($bCols)) {
            $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'user_id', 'created_by'], array_keys($bCols)));
            $tIds = array_keys($trackedBanners);
            if (!empty($mCols) || !empty($tIds)) {
                try {
                    $q = $this->modelQuery(Banner::class)->where(function ($w) use ($mCols, $tIds, $uid) {
                        foreach ($mCols as $c) $w->orWhere($c, $uid);
                        if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                    });
                    $total += (clone $q)->count();
                    foreach ($q->orderBy('updated_at', 'DESC')->limit(20)->get() as $bn) {
                        $roles = $this->mergeTrackedRoles([], $trackedBanners, (int) $bn->id);
                        $items[] = [
                            'module' => 'Banner / Popup',
                            'module_icon' => 'panorama',
                            'module_color' => '#be185d',
                            'code' => $bn->code ?: ('BN-' . $bn->id),
                            'title' => $bn->name ?: ('Banner #' . $bn->id),
                            'subtitle' => Str::limit(strip_tags((string) ($bn->description ?? '')), 85),
                            'roles' => $roles ?: ['Gestor'],
                            'status_label' => ($bn->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo',
                            'status_class' => ($bn->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber',
                            'date' => $this->formatDate($bn->updated_at ?: $bn->created_at),
                            'sort_ts' => $this->sortTimestamp($bn->updated_at ?: $bn->created_at),
                            'show_url' => $this->safeRoute('backoffice.banner.show', $bn),
                            'edit_url' => $this->safeRoute('backoffice.banner.edit', $bn),
                        ];
                    }
                } catch (\Throwable $e) {}
            }
        }

        return ['items' => $items, 'total' => $total];
    }

    protected function collectNotifications(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('system_notifications');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $recIds = !empty($this->tableCols('system_notification_recipients'))
                ? DB::table('system_notification_recipients')->where('user_id', $uid)->pluck('system_notification_id')->all()
                : [];
            $tIds = array_keys($tracked);
            $hasCond = isset($cols['created_by']) || !empty($recIds) || !empty($tIds);
            if (!$hasCond) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(SystemNotification::class)->where(function ($w) use ($cols, $recIds, $tIds, $uid) {
                if (isset($cols['created_by'])) $w->orWhere('created_by', $uid);
                if (!empty($recIds)) $w->orWhereIn('id', $recIds);
                if (!empty($tIds)) $w->orWhereIn('id', $tIds);
            });
            $total = (clone $q)->count();
            $rows = $q->orderBy('created_at', 'DESC')->limit(40)->get();

            $items = [];
            foreach ($rows as $nt) {
                $roles = [];
                if ((int) ($nt->created_by ?? 0) === $uid) $roles[] = 'Emisor';
                if (in_array($nt->id, $recIds, true)) $roles[] = 'Destinatario';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $nt->id);

                $items[] = [
                    'module' => 'Notificación',
                    'module_icon' => 'notifications_active',
                    'module_color' => '#4f46e5',
                    'code' => strtoupper((string) ($nt->type ?? 'INFO')),
                    'title' => $nt->title ?: ('Notificación #' . $nt->id),
                    'subtitle' => Str::limit(strip_tags((string) ($nt->message ?? '')), 90),
                    'roles' => $roles ?: ['Asociado'],
                    'status_label' => ($nt->active ?? 'Si') === 'Si' ? 'Activa' : 'Inactiva',
                    'status_class' => 'is-blue',
                    'date' => $this->formatDate($nt->created_at),
                    'sort_ts' => $this->sortTimestamp($nt->created_at),
                    'show_url' => $this->safeRoute('backoffice.notification.show', $nt) ?: $this->safeRoute('backoffice.notification.index'),
                    'edit_url' => $this->safeRoute('backoffice.notification.edit', $nt),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }

    protected function collectManagedUsers(int $uid, array $tracked = []): array
    {
        $cols = $this->tableCols('users');
        if (empty($cols)) return ['items' => [], 'total' => 0];

        try {
            $mCols = array_values(array_intersect(['creator_id', 'editor_id', 'deleter_id'], array_keys($cols)));
            $tIds = array_values(array_diff(array_keys($tracked), [$uid]));
            if (empty($mCols) && empty($tIds)) return ['items' => [], 'total' => 0];

            $q = $this->modelQuery(User::class)
                ->where('id', '!=', $uid)
                ->where(function ($w) use ($mCols, $tIds, $uid) {
                    foreach ($mCols as $c) $w->orWhere($c, $uid);
                    if (!empty($tIds)) $w->orWhereIn('id', $tIds);
                });
            $total = (clone $q)->count();
            $rows = $q->orderBy('updated_at', 'DESC')->limit(50)->get();

            $items = [];
            foreach ($rows as $u) {
                $roles = [];
                if ((int) ($u->creator_id ?? 0) === $uid) $roles[] = 'Registró este usuario';
                if ((int) ($u->editor_id ?? 0) === $uid) $roles[] = 'Editó este usuario';
                if ((int) ($u->deleter_id ?? 0) === $uid) $roles[] = 'Eliminó este usuario';
                $roles = $this->mergeTrackedRoles($roles, $tracked, (int) $u->id);

                $items[] = [
                    'module' => 'Usuario Gestionado',
                    'module_icon' => 'group_add',
                    'module_color' => '#475569',
                    'code' => $u->document ?: ('ID #' . $u->id),
                    'title' => $u->fullname ?: trim($u->name . ' ' . $u->last_name),
                    'subtitle' => trim(implode(' · ', array_filter([$u->email ?? null, $u->phone ?? null]))),
                    'roles' => $roles ?: ['Gestionado'],
                    'status_label' => $u->deleted_at ? 'Papelera' : (($u->active ?? 'Si') === 'Si' ? 'Activo' : 'Inactivo'),
                    'status_class' => $u->deleted_at ? 'is-red' : (($u->active ?? 'Si') === 'Si' ? 'is-green' : 'is-amber'),
                    'date' => $this->formatDate($u->updated_at ?: $u->created_at),
                    'sort_ts' => $this->sortTimestamp($u->updated_at ?: $u->created_at),
                    'show_url' => $this->safeRoute('backoffice.user.show', $u->slug ?: $u->id),
                    'edit_url' => $this->safeRoute('backoffice.user.edit', $u->slug ?: $u->id),
                ];
            }
            return ['items' => $items, 'total' => $total];
        } catch (\Throwable $e) {
            return ['items' => [], 'total' => 0];
        }
    }
}
