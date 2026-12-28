<?php

namespace App\Services;

use App\Models\Property;
use App\Models\SystemNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Motor del Dashboard Especializado por Rol con:
 *  1. Privacidad estricta de errores técnicos de sistemas (SOLO TI, Administrador y Gerente).
 *  2. Reportes ejecutivos de gestión consolidada de TODOS los usuarios con filtros de períodos
 *     para Gerente y Administrador (con exportación CSV e impresión).
 *  3. Privacidad por usuario en cada rol (Agente ve sus propios inmuebles y gestiones, y en
 *     inmuebles de otros agentes ve claramente quién es el Agente Inmobiliario a cargo sin
 *     exponer datos privados ajenos; Propietario, Arrendatario, Profesional, Avaluador, etc.
 *     ven exclusivamente su propia gestión y registros vinculados).
 */
class RoleDashboardService
{
    protected static ?bool $dbUpCache = null;
    protected static array $tableExistsCache = [];
    protected static array $colExistsCache = [];

    /**
     * Construye el payload completo del dashboard para el usuario y período solicitado.
     */
    public static function build(User $user, ?Request $request = null): array
    {
        $roleSlug = AccessMatrixService::primaryRoleSlug($user);
        $profiles = AccessMatrixService::effectiveRoleProfiles();
        $profile = $profiles[$roleSlug] ?? [
            'name' => ucfirst(str_replace('-', ' ', $roleSlug)),
            'category' => 'Portal CMI',
            'color' => '#14532d',
            'bg' => '#dcfce7',
            'icon' => 'dashboard',
            'description' => 'Panel personalizado de gestión.',
        ];

        $isPreview = AccessMatrixService::isPreviewActive($user);
        $previewMeta = $isPreview ? AccessMatrixService::activePreviewMeta($user) : null;
        $roleName = $previewMeta['name'] ?? ($profile['name'] ?? ucfirst($roleSlug));

        $canViewErrors = AccessMatrixService::canViewSystemErrors($user);
        $isExecutive = in_array($roleSlug, ['administrador', 'gerente', 'ceo', 'director'], true);
        $mode = $isExecutive ? 'executive' : ($roleSlug === 'sistemas' ? 'sistemas' : 'specialized');

        $period = self::resolvePeriod($request);
        $filterUserId = ($isExecutive && $request && $request->filled('filter_user_id'))
            ? (int) $request->input('filter_user_id')
            : null;
        $period['filter_user_id'] = $filterUserId;

        $base = [
            'role_slug' => $roleSlug,
            'role_name' => $roleName,
            'role_category' => $profile['category'] ?? 'Panel Corporativo',
            'role_icon' => $profile['icon'] ?? 'dashboard',
            'is_preview' => $isPreview,
            'dashboard_mode' => $mode,
            'period' => $period,
            'show_period_filter' => ($roleSlug !== 'visitante'),
            'privacy_scope' => $isExecutive ? 'global' : 'personal',
            'privacy_notice' => null,
            'can_view_system_errors' => $canViewErrors,
            'show_system_errors' => $canViewErrors,
            'show_appointments' => false,
            'appointments_private' => !$isExecutive && $roleSlug !== 'secretario',
            'show_ga4' => false,
            'show_property_charts' => false,
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1b4332 100%)',
                'badge' => $roleName,
                'subtitle' => $profile['description'] ?? 'Panel de control personalizado.',
                'actions' => [],
            ],
            'kpis' => [],
            'chart' => null,
            'tables' => [],
            'quick_modules' => [],
            'callout' => null,
            'system_errors' => $canViewErrors ? self::collectSystemDiagnostics() : null,
            'executive_radar' => $isExecutive ? self::collectExecutiveRadar($period) : null,
            'executive_report' => $isExecutive ? self::collectExecutiveManagementReport($period, $filterUserId) : null,
        ];

        switch ($roleSlug) {
            case 'administrador':
            case 'gerente':
            case 'ceo':
            case 'director':
                $base['show_appointments'] = true;
                $base['show_ga4'] = true;
                $base['show_property_charts'] = true;
                $base['privacy_notice'] = 'Vista Gerencial Global: estás viendo la gestión consolidada de todos los usuarios de la plataforma filtrable por período y por colaborador.';
                $base['hero'] = [
                    'gradient' => 'linear-gradient(135deg, #0b2416 0%, #14532d 55%, #1e293b 100%)',
                    'badge' => $roleSlug === 'gerente' ? 'Gerencia General · Reportes 360°' : 'Administración General · Reportes 360°',
                    'subtitle' => 'Control gerencial completo: productividad de todo el equipo por período, inmuebles, jurídica, contabilidad PUC, nómina 2026 y sistemas TI.',
                    'actions' => self::filterActions($user, [
                        ['mod' => 'agenda', 'label' => 'Agenda Global', 'url' => self::safeRoute('backoffice.agenda.index'), 'icon' => 'event', 'primary' => true],
                        ['mod' => 'inmuebles', 'act' => 'create', 'label' => '+ Inmueble', 'url' => self::safeRoute('backoffice.property.create'), 'icon' => 'add_circle'],
                        ['mod' => 'juridica_contrataciones', 'act' => 'create', 'label' => 'Nuevo Contrato', 'url' => self::safeRoute('backoffice.juridica.contrataciones.create'), 'icon' => 'gavel'],
                        ['mod' => 'contabilidad_puc', 'label' => 'Contabilidad', 'url' => self::safeRoute('backoffice.contabilidad.index'), 'icon' => 'account_balance_wallet'],
                        ['mod' => 'seguridad_roles', 'label' => 'Probar Roles', 'url' => self::safeRoute('backoffice.sistemas.access_matrix'), 'icon' => 'admin_panel_settings'],
                    ]),
                ];
                return $base;

            case 'sistemas':
                return array_merge($base, self::buildSistemasDashboard($user, $base['system_errors'] ?? [], $period));

            case 'contador':
                return array_merge($base, self::buildContadorDashboard($user, $period));

            case 'abogado':
                return array_merge($base, self::buildAbogadoDashboard($user, $period));

            case 'secretario':
                return array_merge($base, self::buildSecretarioDashboard($user, $period));

            case 'agente':
                return array_merge($base, self::buildAgenteDashboard($user, $period));

            case 'avaluador':
                return array_merge($base, self::buildAvaluadorDashboard($user, $period));

            case 'administrador-ph':
                return array_merge($base, self::buildAdminPhDashboard($user, $period));

            case 'marketing':
                return array_merge($base, self::buildMarketingDashboard($user, $period));

            case 'profesional':
                return array_merge($base, self::buildProfesionalDashboard($user, $period));

            case 'propietario':
                return array_merge($base, self::buildPropietarioDashboard($user, $period));

            case 'arrendatario':
                return array_merge($base, self::buildArrendatarioDashboard($user, $period));

            case 'referente':
                return array_merge($base, self::buildReferenteDashboard($user, $period));

            default:
                return array_merge($base, self::buildVisitanteDashboard($user));
        }
    }

    // ==================== FILTRO DE PERÍODOS ====================

    public static function resolvePeriod(?Request $request = null): array
    {
        $key = $request ? strtolower(trim((string) $request->input('period', 'todo'))) : 'todo';
        $customFrom = $request ? trim((string) $request->input('date_from', '')) : '';
        $customTo = $request ? trim((string) $request->input('date_to', '')) : '';

        $now = Carbon::now();
        $from = null;
        $to = null;
        $label = 'Histórico completo';

        if ($customFrom !== '' || $customTo !== '') {
            $key = 'custom';
            try {
                $from = $customFrom !== '' ? Carbon::parse($customFrom)->startOfDay() : Carbon::create(2020, 1, 1)->startOfDay();
                $to = $customTo !== '' ? Carbon::parse($customTo)->endOfDay() : $now->copy()->endOfDay();
                if ($from->gt($to)) {
                    [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
                }
                $label = $from->format('d/m/Y') . ' – ' . $to->format('d/m/Y');
            } catch (\Throwable $e) {
                $key = 'todo';
                $from = null;
                $to = null;
            }
        } else {
            switch ($key) {
                case 'hoy':
                    $from = $now->copy()->startOfDay();
                    $to = $now->copy()->endOfDay();
                    $label = 'Hoy (' . $now->format('d/m/Y') . ')';
                    break;
                case 'semana':
                    $from = $now->copy()->subDays(6)->startOfDay();
                    $to = $now->copy()->endOfDay();
                    $label = 'Últimos 7 días (' . $from->format('d/m') . ' – ' . $to->format('d/m/Y') . ')';
                    break;
                case 'mes':
                    $from = $now->copy()->startOfMonth();
                    $to = $now->copy()->endOfMonth();
                    $label = 'Mes actual (' . Str::ucfirst($now->translatedFormat('F Y')) . ')';
                    break;
                case 'trimestre':
                    $from = $now->copy()->subMonths(2)->startOfMonth();
                    $to = $now->copy()->endOfDay();
                    $label = 'Último trimestre (' . $from->format('d/m/Y') . ' – ' . $to->format('d/m/Y') . ')';
                    break;
                case 'anio':
                    $from = $now->copy()->startOfYear();
                    $to = $now->copy()->endOfYear();
                    $label = 'Año ' . $now->format('Y');
                    break;
                default:
                    $key = 'todo';
                    $from = null;
                    $to = null;
                    $label = 'Histórico completo';
                    break;
            }
        }

        return [
            'key' => $key,
            'label' => $label,
            'from' => $from,
            'to' => $to,
            'from_input' => $from ? $from->format('Y-m-d') : '',
            'to_input' => $to ? $to->format('Y-m-d') : '',
            'presets' => [
                'hoy' => 'Hoy',
                'semana' => '7 días',
                'mes' => 'Este mes',
                'trimestre' => 'Trimestre',
                'anio' => 'Este año',
                'todo' => 'Histórico',
            ],
        ];
    }

    // ==================== REPORTE GERENCIAL CONSOLIDADO (TODOS LOS USUARIOS) ====================

    /**
     * Calcula la productividad y gestión consolidada de TODOS los usuarios en el período seleccionado.
     * Exclusivo para Gerente y Administrador.
     */
    public static function collectExecutiveManagementReport(array $period, ?int $filterUserId = null): array
    {
        $empty = [
            'period_label' => $period['label'] ?? 'Histórico completo',
            'filter_user_id' => $filterUserId,
            'users_options' => [],
            'totals' => [
                'properties' => 0,
                'appointments' => 0,
                'contracts' => 0,
                'certificates' => 0,
                'novelties' => 0,
                'finance_hr' => 0,
                'other_ops' => 0,
                'grand_total' => 0,
                'active_contributors' => 0,
            ],
            'rows' => [],
            'top_chart' => ['labels' => [], 'data' => []],
        ];

        if (!self::isDbAvailable() || !self::hasTable('users')) {
            return $empty;
        }

        try {
            $users = User::with('roles')
                ->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->orderBy('fullname')
                ->orderBy('name')
                ->get(['id', 'code', 'name', 'last_name', 'fullname', 'email', 'phone', 'photo', 'slug']);

            $stats = [];
            $usersOptions = [];

            foreach ($users as $u) {
                $uid = (int) $u->id;
                $fullName = trim((string) ($u->fullname ?: trim(($u->name ?? '') . ' ' . ($u->last_name ?? '')))) ?: ('Usuario #' . $uid);
                $roleLabel = $u->roles->pluck('name')->implode(', ') ?: 'Sin rol';
                $usersOptions[$uid] = $fullName . ' (' . $roleLabel . ')';

                $stats[$uid] = [
                    'id' => $uid,
                    'name' => $fullName,
                    'email' => (string) ($u->email ?? ''),
                    'phone' => (string) ($u->phone ?? ''),
                    'role' => $roleLabel,
                    'photo' => $u->photo ? url('images/users/photos/' . $u->photo) : url('images/users/photos/photo_default.jpg'),
                    'url' => self::safeRoute('backoffice.user.show', $u),
                    'properties' => 0,
                    'appointments' => 0,
                    'contracts' => 0,
                    'certificates' => 0,
                    'novelties' => 0,
                    'finance_hr' => 0,
                    'other_ops' => 0,
                    'total' => 0,
                ];
            }

            $bump = function (int $uid, string $bucket) use (&$stats) {
                if ($uid > 0 && isset($stats[$uid])) {
                    $stats[$uid][$bucket]++;
                }
            };

            // 1. Inmuebles publicados / a cargo en el período
            if (self::hasTable('properties')) {
                $cols = array_values(array_filter(
                    ['id', 'agent_id', 'agents_ids', 'creator_id', 'created_at'],
                    fn($c) => self::hasColumn('properties', $c)
                ));
                $q = DB::table('properties');
                if (self::hasColumn('properties', 'deleted_at')) {
                    $q->whereNull('deleted_at');
                }
                self::applyPeriod($q, 'properties', $period);
                foreach ($q->get($cols) as $p) {
                    $uids = self::extractPropertyAgentIds($p);
                    if (empty($uids) && !empty($p->creator_id)) {
                        $uids = [(int) $p->creator_id];
                    }
                    foreach (array_unique($uids) as $uid) {
                        $bump($uid, 'properties');
                    }
                }
            }

            // 2. Visitas y citas (cmi_appointments) — acredita a TODOS los agentes asociados al inmueble/cita
            if (self::hasTable('cmi_appointments')) {
                $q = DB::table('cmi_appointments');
                if (self::hasColumn('cmi_appointments', 'deleted_at')) {
                    $q->whereNull('deleted_at');
                }
                self::applyPeriod($q, 'cmi_appointments', $period, self::hasColumn('cmi_appointments', 'appointment_date') ? 'appointment_date' : 'created_at');
                $apptCols = array_values(array_filter(
                    ['agent_id', 'agent_ids', 'created_by'],
                    fn($c) => self::hasColumn('cmi_appointments', $c)
                ));
                foreach ($q->get($apptCols) as $row) {
                    $agIds = self::extractIdList($row->agent_id ?? null, $row->agent_ids ?? null);
                    if (empty($agIds) && !empty($row->created_by)) {
                        $agIds = [(int) $row->created_by];
                    }
                    foreach (array_unique($agIds) as $uid) {
                        $bump($uid, 'appointments');
                    }
                }
            }

            // 3. Contrataciones jurídicas
            if (self::hasTable('legal_contracts')) {
                $q = DB::table('legal_contracts');
                if (self::hasColumn('legal_contracts', 'deleted_at')) {
                    $q->whereNull('deleted_at');
                }
                self::applyPeriod($q, 'legal_contracts', $period);
                foreach ($q->get(['agent_id', 'created_by']) as $row) {
                    $actors = array_unique(array_filter([(int) ($row->agent_id ?? 0), (int) ($row->created_by ?? 0)]));
                    foreach ($actors as $uid) {
                        $bump($uid, 'contracts');
                    }
                }
            }

            // 4. Constancias y Paz y Salvos
            if (self::hasTable('legal_certificates')) {
                $q = DB::table('legal_certificates');
                if (self::hasColumn('legal_certificates', 'deleted_at')) {
                    $q->whereNull('deleted_at');
                }
                self::applyPeriod($q, 'legal_certificates', $period);
                foreach ($q->get(['created_by']) as $row) {
                    $bump((int) ($row->created_by ?? 0), 'certificates');
                }
            }

            // 5. Novedades de inmuebles
            if (self::hasTable('property_novelties')) {
                $q = DB::table('property_novelties');
                if (self::hasColumn('property_novelties', 'deleted_at')) {
                    $q->whereNull('deleted_at');
                }
                $dateCol = self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at';
                self::applyPeriod($q, 'property_novelties', $period, $dateCol);
                $repCol = self::hasColumn('property_novelties', 'reported_by_user_id') ? 'reported_by_user_id' : 'created_by';
                if (self::hasColumn('property_novelties', $repCol)) {
                    foreach ($q->get([$repCol]) as $row) {
                        $bump((int) ($row->{$repCol} ?? 0), 'novelties');
                    }
                }
            }

            // 6. Contabilidad y Nómina (asientos, facturas, nóminas, contratos RRHH)
            foreach (['acc_journal_entries', 'acc_vouchers', 'hr_payrolls', 'hr_contracts'] as $ft) {
                if (self::hasTable($ft) && self::hasColumn($ft, 'created_by')) {
                    $q = DB::table($ft);
                    if (self::hasColumn($ft, 'deleted_at')) {
                        $q->whereNull('deleted_at');
                    }
                    self::applyPeriod($q, $ft, $period);
                    foreach ($q->get(['created_by']) as $row) {
                        $bump((int) ($row->created_by ?? 0), 'finance_hr');
                    }
                }
            }

            // 7. Otras gestiones operativas (inventarios, firmas, cursos, noticias, notificaciones)
            $otherMap = [
                'inventories' => 'created_by',
                'signature_envelopes' => 'created_by',
                'courses' => 'creator_id',
                'posts' => 'creator_id',
                'services' => 'creator_id',
                'system_notifications' => 'created_by',
            ];
            foreach ($otherMap as $ot => $col) {
                if (self::hasTable($ot) && self::hasColumn($ot, $col)) {
                    $q = DB::table($ot);
                    if (self::hasColumn($ot, 'deleted_at')) {
                        $q->whereNull('deleted_at');
                    }
                    self::applyPeriod($q, $ot, $period);
                    foreach ($q->get([$col]) as $row) {
                        $bump((int) ($row->{$col} ?? 0), 'other_ops');
                    }
                }
            }

            // Consolidar totales
            $totals = $empty['totals'];
            $rows = [];
            foreach ($stats as $uid => $st) {
                if ($filterUserId && $uid !== $filterUserId) {
                    continue;
                }
                $st['total'] = $st['properties'] + $st['appointments'] + $st['contracts']
                    + $st['certificates'] + $st['novelties'] + $st['finance_hr'] + $st['other_ops'];

                $totals['properties'] += $st['properties'];
                $totals['appointments'] += $st['appointments'];
                $totals['contracts'] += $st['contracts'];
                $totals['certificates'] += $st['certificates'];
                $totals['novelties'] += $st['novelties'];
                $totals['finance_hr'] += $st['finance_hr'];
                $totals['other_ops'] += $st['other_ops'];
                $totals['grand_total'] += $st['total'];
                if ($st['total'] > 0) {
                    $totals['active_contributors']++;
                }
                if ($st['total'] > 0 || $filterUserId === $uid) {
                    $rows[] = $st;
                }
            }

            usort($rows, fn($a, $b) => $b['total'] <=> $a['total']);

            // Top 8 colaboradores para gráfica gerencial
            $topSlice = array_slice($rows, 0, 8);
            $topChart = [
                'labels' => array_map(fn($r) => Str::limit($r['name'], 22), $topSlice),
                'data' => array_map(fn($r) => $r['total'], $topSlice),
            ];

            return [
                'period_label' => $period['label'] ?? 'Histórico completo',
                'filter_user_id' => $filterUserId,
                'users_options' => $usersOptions,
                'totals' => $totals,
                'rows' => $rows,
                'top_chart' => $topChart,
            ];
        } catch (\Throwable $e) {
            return $empty;
        }
    }

    // ==================== 1. AGENTE INMOBILIARIO (PRIVACIDAD + AGENTE A CARGO) ====================

    protected static function buildAgenteDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $usersMap = self::loadUsersCompactMap();

        // Clasificar inmuebles activos entre "Mis Inmuebles" (a mi cargo / publicados por mí)
        // y "Portafolio de Otros Agentes" (mostrando claramente el Agente Inmobiliario a cargo)
        $myProps = [];
        $myPropIds = [];
        $otherAgentProps = [];
        $myPropsInPeriod = 0;

        if (self::isDbAvailable() && self::hasTable('properties')) {
            try {
                $props = Property::with(['category', 'status', 'city'])
                    ->where('active', 'Si')
                    ->orderByDesc('id')
                    ->get();

                foreach ($props as $p) {
                    $agentIds = self::extractPropertyAgentIds($p);
                    $isMine = in_array($uid, $agentIds, true) || ((int) ($p->creator_id ?? 0) === $uid);
                    $priceFmt = method_exists($p, 'formattedPriceSummary') ? $p->formattedPriceSummary('auto') : '—';
                    $inPeriod = self::dateInPeriod($p->created_at, $period);

                    if ($isMine) {
                        $myPropIds[] = (int) $p->id;
                        if ($inPeriod) {
                            $myPropsInPeriod++;
                        }
                        if (count($myProps) < 12 && ($period['key'] === 'todo' || $inPeriod)) {
                            $myProps[] = [
                                'col1' => (string) ($p->code ?: ('INM-' . $p->id)),
                                'col2' => Str::limit(trim((optional($p->category)->name ?: 'Inmueble') . ' · ' . (optional($p->city)->city_name ?: '')), 42),
                                'col3' => $priceFmt,
                                'col4' => '★ A mi cargo · ' . (optional($p->status)->name ?: 'Activo'),
                                'url' => self::safeRoute('backoffice.property.show', $p),
                            ];
                        }
                    } else {
                        if (count($otherAgentProps) < 12) {
                            $otherNames = self::formatResponsibleAgents($agentIds, (int) ($p->creator_id ?? 0), $usersMap);
                            $otherAgentProps[] = [
                                'col1' => (string) ($p->code ?: ('INM-' . $p->id)),
                                'col2' => Str::limit(trim((optional($p->category)->name ?: 'Inmueble') . ' · ' . (optional($p->city)->city_name ?: '')), 38),
                                'col3' => $priceFmt,
                                'col4' => 'Agente: ' . $otherNames,
                                'url' => self::safeRoute('backoffice.property.show', $p),
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {}
        }

        // Mis gestiones privadas en el período (incluye citas como principal, co-agente en `agent_ids` o sobre mis inmuebles)
        $myAppointmentsCount = self::safeCount('cmi_appointments', function ($q) use ($uid, $myPropIds, $period) {
            $q->where(function ($w) use ($uid, $myPropIds) {
                $w->where('agent_id', $uid)->orWhere('created_by', $uid);
                if (self::hasColumn('cmi_appointments', 'agent_ids')) {
                    $w->orWhere('agent_ids', 'LIKE', '[' . $uid . ']')
                      ->orWhere('agent_ids', 'LIKE', '[' . $uid . ',%')
                      ->orWhere('agent_ids', 'LIKE', '%,' . $uid . ',%')
                      ->orWhere('agent_ids', 'LIKE', '%,' . $uid . ']')
                      ->orWhere('agent_ids', 'LIKE', '%"' . $uid . '"%');
                }
                if (!empty($myPropIds)) {
                    $w->orWhereIn('property_id', $myPropIds);
                }
            });
            self::applyPeriod($q, 'cmi_appointments', $period, self::hasColumn('cmi_appointments', 'appointment_date') ? 'appointment_date' : 'created_at');
        });

        $myContractsRows = [];
        $myContractsCount = self::safeCount('legal_contracts', function ($q) use ($uid, $period) {
            $q->where(function ($w) use ($uid) {
                $w->where('agent_id', $uid)->orWhere('created_by', $uid);
            });
            self::applyPeriod($q, 'legal_contracts', $period);
        });
        foreach (self::safeRows('legal_contracts', function () use ($uid, $period) {
            $q = DB::table('legal_contracts')->whereNull('deleted_at')
                ->where(function ($w) use ($uid) {
                    $w->where('agent_id', $uid)->orWhere('created_by', $uid);
                });
            self::applyPeriod($q, 'legal_contracts', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $c) {
            $myContractsRows[] = [
                'col1' => $c->code ?? ('CTR-' . $c->id),
                'col2' => Str::limit((string) ($c->title ?? 'Contrato'), 44),
                'col3' => ucfirst(str_replace('_', ' ', (string) ($c->contract_type ?? 'general'))),
                'col4' => ucfirst((string) ($c->status ?? 'activo')),
                'url' => self::safeRoute('backoffice.juridica.contrataciones.show', $c->id),
            ];
        }

        $myCertsCount = self::safeCount('legal_certificates', function ($q) use ($uid, $period) {
            $q->where('created_by', $uid);
            self::applyPeriod($q, 'legal_certificates', $period);
        });

        $myNoveltiesCount = self::safeCount('property_novelties', function ($q) use ($uid, $myPropIds, $period) {
            $q->where(function ($w) use ($uid, $myPropIds) {
                if (self::hasColumn('property_novelties', 'reported_by_user_id')) {
                    $w->where('reported_by_user_id', $uid);
                }
                if (!empty($myPropIds)) {
                    $w->orWhereIn('property_id', $myPropIds);
                }
            });
            self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at');
        });

        $myNoveltyRows = self::recentNoveltyRows(6, $period, $uid, $myPropIds);

        return [
            'show_appointments' => true,
            'appointments_private' => true,
            'show_property_charts' => true,
            'privacy_notice' => 'Privacidad de Agente activa: ves exclusivamente tus propios inmuebles publicados, tus visitas, tus contratos, tus constancias y tus novedades. En el portafolio compartido solo se muestra el Agente Inmobiliario a cargo para coordinar co-corretaje.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #064e3b 0%, #15803d 55%, #166534 100%)',
                'badge' => 'Agente Inmobiliario · Mi Gestión Comercial',
                'subtitle' => 'Tus inmuebles publicados, tus visitas y contratos privados, más el portafolio compartido indicando el agente a cargo de cada propiedad.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'inmuebles', 'act' => 'create', 'label' => '+ Publicar Inmueble', 'url' => self::safeRoute('backoffice.property.create'), 'icon' => 'add_circle', 'primary' => true],
                    ['mod' => 'agenda', 'label' => 'Mis Visitas', 'url' => self::safeRoute('backoffice.agenda.index'), 'icon' => 'event'],
                    ['mod' => 'novedades', 'act' => 'create', 'label' => 'Registrar Novedad', 'url' => self::safeRoute('backoffice.novedades.create'), 'icon' => 'assignment_late'],
                    ['mod' => 'juridica_contrataciones', 'act' => 'create', 'label' => 'Nuevo Contrato', 'url' => self::safeRoute('backoffice.juridica.contrataciones.create'), 'icon' => 'gavel'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Mis Inmuebles a Cargo', 'value' => number_format(count($myPropIds)), 'sub' => $myPropsInPeriod . ' en período · ' . count($otherAgentProps) . ' de otros agentes', 'icon' => 'location_city', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.property.index')],
                ['label' => 'Mis Visitas y Citas', 'value' => number_format($myAppointmentsCount), 'sub' => 'Agenda privada (' . $period['label'] . ')', 'icon' => 'event', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.agenda.index')],
                ['label' => 'Mis Contratos y Constancias', 'value' => number_format($myContractsCount + $myCertsCount), 'sub' => $myContractsCount . ' contratos · ' . $myCertsCount . ' constancias', 'icon' => 'gavel', 'color' => '#4338ca', 'bg' => '#e0e7ff', 'url' => self::safeRoute('backoffice.juridica.contrataciones.index')],
                ['label' => 'Mis Novedades Reportadas', 'value' => number_format($myNoveltiesCount), 'sub' => 'Solo tus inmuebles y reportes', 'icon' => 'assignment_late', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.novedades.index')],
            ],
            'tables' => [
                [
                    'title' => 'Mis Inmuebles Publicados y a mi Cargo',
                    'subtitle' => 'Propiedades bajo tu responsabilidad directa (' . count($myPropIds) . ' activas)',
                    'icon' => 'verified',
                    'color' => '#15803d',
                    'bg' => '#dcfce7',
                    'headers' => ['Código', 'Inmueble / Ciudad', 'Precio', 'Responsable / Estado'],
                    'rows' => $myProps,
                    'empty' => 'Aún no tienes inmuebles asignados o publicados en este período.',
                    'more_url' => self::safeRoute('backoffice.property.index'),
                    'more_label' => 'Ir a Inmuebles →',
                ],
                [
                    'title' => 'Portafolio con Otro Agente Inmobiliario a Cargo',
                    'subtitle' => 'Propiedades activas gestionadas por otros compañeros (co-corretaje transparente)',
                    'icon' => 'supervisor_account',
                    'color' => '#0369a1',
                    'bg' => '#e0f2fe',
                    'headers' => ['Código', 'Inmueble / Ciudad', 'Precio', 'Agente a Cargo'],
                    'rows' => $otherAgentProps,
                    'empty' => 'No hay inmuebles asignados a otros agentes en este momento.',
                    'more_url' => self::safeRoute('backoffice.property.index'),
                    'more_label' => 'Ver portafolio →',
                ],
                [
                    'title' => 'Mis Contrataciones Realizadas',
                    'subtitle' => 'Solo contratos creados por ti o asignados a tu gestión (' . $period['label'] . ')',
                    'icon' => 'gavel',
                    'color' => '#4338ca',
                    'bg' => '#e0e7ff',
                    'headers' => ['Código', 'Contrato', 'Modalidad', 'Estado'],
                    'rows' => $myContractsRows,
                    'empty' => 'No registras contratos en el período seleccionado.',
                    'more_url' => self::safeRoute('backoffice.juridica.contrataciones.index'),
                    'more_label' => 'Ver Contrataciones →',
                ],
                [
                    'title' => 'Mis Novedades Registradas',
                    'subtitle' => 'Reportes realizados por ti o sobre tus inmuebles (' . $period['label'] . ')',
                    'icon' => 'assignment_late',
                    'color' => '#b45309',
                    'bg' => '#fef3c7',
                    'headers' => ['Fecha', 'Novedad', 'Prioridad', 'Estado'],
                    'rows' => $myNoveltyRows,
                    'empty' => 'No tienes novedades registradas en este período.',
                    'more_url' => self::safeRoute('backoffice.novedades.index'),
                    'more_label' => 'Ver Novedades →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'inmuebles', 'title' => 'Revista 3D · Arriendos', 'desc' => 'Catálogo interactivo para compartir con clientes.', 'icon' => 'vpn_key', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('frontoffice.catalogo.arriendos'), 'target' => '_blank'],
                ['mod' => 'inmuebles', 'title' => 'Revista 3D · Ventas', 'desc' => 'Portafolio interactivo de propiedades en venta.', 'icon' => 'home', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('frontoffice.catalogo.ventas'), 'target' => '_blank'],
                ['mod' => 'juridica_constancias', 'title' => 'Constancias y Paz y Salvos', 'desc' => 'Expedición rápida de certificados verificables.', 'icon' => 'verified_user', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
                ['mod' => 'inventarios_portales', 'title' => 'Actas de Inventario', 'desc' => 'Entrega y restitución de inmuebles.', 'icon' => 'assignment_turned_in', 'color' => '#6d28d9', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.inventory.index')],
            ]),
        ];
    }

    // ==================== 2. SISTEMAS / TI (INGENIERO DE SISTEMAS) ====================

    protected static function buildSistemasDashboard(User $user, array $sysDiag, array $period): array
    {
        $health = $sysDiag['health'] ?? [];
        $errCount = count($sysDiag['alerts'] ?? []);
        $logErrCount = count($sysDiag['log_errors'] ?? []);
        $openTickets = (int) ($health['open_tickets'] ?? 0);
        $assetsCount = (int) ($health['assets_count'] ?? 0);
        $varsCount = (int) ($health['variables_count'] ?? 0);

        $ticketRows = [];
        foreach (self::safeRows('sys_tickets', function () use ($period) {
            $q = DB::table('sys_tickets');
            self::applyPeriod($q, 'sys_tickets', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $t) {
            $ticketRows[] = [
                'col1' => $t->code ?? ('TK-' . $t->id),
                'col2' => Str::limit((string) ($t->title ?? 'Incidente TI'), 52),
                'col3' => strtoupper((string) ($t->priority ?? 'media')),
                'col4' => ucfirst(str_replace('_', ' ', (string) ($t->status ?? 'abierto'))),
                'url' => self::safeRoute('backoffice.sistemas.tickets'),
            ];
        }

        return [
            'show_appointments' => false,
            'privacy_notice' => 'Acceso Técnico TI Autorizado: eres uno de los únicos perfiles (junto a Administración y Gerencia) con acceso al Monitor de Errores de Sistemas y logs técnicos.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #0369a1 100%)',
                'badge' => 'Ingeniería de Sistemas · Centro TI & Monitoreo',
                'subtitle' => 'Monitoreo exclusivo de errores de sistemas, infraestructura, CMDB, mesa de ayuda, parámetros Colombia y matriz RBAC.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'sistemas_infra', 'label' => 'Salud e Infraestructura', 'url' => self::safeRoute('backoffice.sistemas.index'), 'icon' => 'dns', 'primary' => true],
                    ['mod' => 'sistemas_infra', 'label' => 'Auditoría y Logs', 'url' => self::safeRoute('backoffice.sistemas.audit'), 'icon' => 'bug_report'],
                    ['mod' => 'seguridad_roles', 'label' => 'Matriz RBAC', 'url' => self::safeRoute('backoffice.sistemas.access_matrix'), 'icon' => 'security'],
                    ['mod' => 'sistemas_parametros', 'label' => 'Variables Dinámicas', 'url' => self::safeRoute('backoffice.sistemas.variables'), 'icon' => 'code'],
                    ['mod' => 'sistemas_infra', 'label' => 'Depurar Caché', 'url' => url('/depurar'), 'icon' => 'cached'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Alertas de Errores Activas', 'value' => number_format($errCount), 'sub' => $logErrCount . ' líneas recientes en laravel.log', 'icon' => 'bug_report', 'color' => $errCount > 0 ? '#dc2626' : '#15803d', 'bg' => $errCount > 0 ? '#fee2e2' : '#dcfce7', 'url' => self::safeRoute('backoffice.sistemas.audit')],
                ['label' => 'Tickets TI Abiertos', 'value' => number_format($openTickets), 'sub' => 'Mesa de ayuda (' . $period['label'] . ')', 'icon' => 'support_agent', 'color' => '#d97706', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.sistemas.tickets')],
                ['label' => 'Activos TI y Licencias', 'value' => number_format($assetsCount), 'sub' => 'Inventario CMDB y SSL', 'icon' => 'devices', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.sistemas.assets')],
                ['label' => 'Variables Dinámicas', 'value' => number_format($varsCount), 'sub' => 'PHP ' . ($health['php'] ?? PHP_VERSION) . ' · Laravel ' . ($health['laravel'] ?? ''), 'icon' => 'code', 'color' => '#4338ca', 'bg' => '#e0e7ff', 'url' => self::safeRoute('backoffice.sistemas.variables')],
            ],
            'tables' => [
                [
                    'title' => 'Tickets de Mesa de Ayuda TI',
                    'subtitle' => 'Incidencias registradas (' . $period['label'] . ')',
                    'icon' => 'support_agent',
                    'color' => '#0369a1',
                    'bg' => '#e0f2fe',
                    'headers' => ['Código', 'Asunto', 'Prioridad', 'Estado'],
                    'rows' => $ticketRows,
                    'empty' => 'No hay tickets de mesa de ayuda en este período.',
                    'more_url' => self::safeRoute('backoffice.sistemas.tickets'),
                    'more_label' => 'Ir a Mesa de Ayuda TI →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'sistemas_infra', 'title' => 'Salud e Infraestructura', 'desc' => 'PHP, BD, caché y mantenimiento del servidor.', 'icon' => 'dns', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.sistemas.index')],
                ['mod' => 'sistemas_infra', 'title' => 'Activos TI, Dominios y SSL', 'desc' => 'Control CMDB de equipos, hosting y licencias.', 'icon' => 'devices', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.sistemas.assets')],
                ['mod' => 'sistemas_parametros', 'title' => 'Parámetros Colombia 2020–2026', 'desc' => 'SMMLV, UVT, UVB, IPC y tasas legales.', 'icon' => 'tune', 'color' => '#7c3aed', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.sistemas.settings')],
                ['mod' => 'seguridad_roles', 'title' => 'Matriz RBAC y Roles', 'desc' => 'Permisos por módulo, cargos y especialidades.', 'icon' => 'admin_panel_settings', 'color' => '#14532d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.sistemas.access_matrix')],
            ]),
        ];
    }

    // ==================== 3. CONTADOR(A) ====================

    protected static function buildContadorDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $pucCount = self::safeCount('acc_accounts');
        $entriesCount = self::safeCount('acc_journal_entries', fn($q) => self::applyPeriod($q, 'acc_journal_entries', $period));
        $myEntriesCount = self::safeCount('acc_journal_entries', function ($q) use ($uid, $period) {
            if (self::hasColumn('acc_journal_entries', 'created_by')) {
                $q->where('created_by', $uid);
            }
            self::applyPeriod($q, 'acc_journal_entries', $period);
        });
        $vouchersCount = self::safeCount('acc_vouchers', fn($q) => self::applyPeriod($q, 'acc_vouchers', $period));
        $paymentsCount = self::safeCount('payments', fn($q) => self::applyPeriod($q, 'payments', $period));
        $receiptsCount = self::safeCount('cash_receipts', fn($q) => self::applyPeriod($q, 'cash_receipts', $period));
        $payrollsCount = self::safeCount('hr_payrolls', fn($q) => self::applyPeriod($q, 'hr_payrolls', $period));
        $hrContractsCount = self::safeCount('hr_contracts');
        $commissionsCount = self::safeCount('commissions', fn($q) => self::applyPeriod($q, 'commissions', $period));
        $banksCount = self::safeCount('banks');

        $pendingVouchersTotal = self::safeSum('acc_vouchers', 'total', function ($q) use ($period) {
            if (self::hasColumn('acc_vouchers', 'status')) {
                $q->whereIn('status', ['pendiente', 'emitido', 'parcial']);
            }
            self::applyPeriod($q, 'acc_vouchers', $period);
        });

        $entryRows = [];
        foreach (self::safeRows('acc_journal_entries', function () use ($period) {
            $q = DB::table('acc_journal_entries');
            if (self::hasColumn('acc_journal_entries', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            self::applyPeriod($q, 'acc_journal_entries', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $e) {
            $entryRows[] = [
                'col1' => $e->entry_number ?? $e->code ?? ('AS-' . $e->id),
                'col2' => Str::limit((string) ($e->description ?? $e->concept ?? 'Asiento contable'), 46),
                'col3' => isset($e->total_debit) ? ('$' . number_format((float) $e->total_debit, 0, ',', '.')) : '—',
                'col4' => !empty($e->entry_date) ? Carbon::parse($e->entry_date)->format('d/m/Y') : (!empty($e->created_at) ? Carbon::parse($e->created_at)->format('d/m/Y') : '—'),
                'url' => self::safeRoute('backoffice.contabilidad.entries'),
            ];
        }

        $receiptRows = [];
        foreach (self::safeRows('cash_receipts', function () use ($period) {
            $q = DB::table('cash_receipts')->whereNull('deleted_at');
            self::applyPeriod($q, 'cash_receipts', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $r) {
            $amt = $r->payment ?? $r->total ?? 0;
            $receiptRows[] = [
                'col1' => 'RC-' . str_pad((string) $r->id, 4, '0', STR_PAD_LEFT),
                'col2' => Str::limit((string) (($r->received_from ?? '') . ' · ' . ($r->concept ?? 'Recibo de Caja')), 44),
                'col3' => is_numeric($amt) ? ('$' . number_format((float) $amt, 0, ',', '.')) : (string) $amt,
                'col4' => !empty($r->created_at) ? Carbon::parse($r->created_at)->format('d/m/Y') : '—',
                'url' => self::safeRoute('backoffice.cashreceipt.index'),
            ];
        }

        return [
            'show_appointments' => false,
            'privacy_notice' => 'Entorno Contable y Financiero Exclusivo: acceso enfocado en Contabilidad PUC, Tesorería, Recibos, Bancos y Nómina 2026 (' . $myEntriesCount . ' asientos registrados por ti en el período), sin alertas técnicas de sistemas.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #0c4a6e 0%, #0369a1 55%, #14532d 100%)',
                'badge' => 'Área Contable, Tesorería y Nómina (PUC NIIF Colombia)',
                'subtitle' => 'Control contable por período: asientos de partida doble, facturas CxC/CxP, recaudos, recibos de caja, bancos, comisiones y nómina 2026.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'contabilidad_puc', 'label' => 'Panel Contable PUC', 'url' => self::safeRoute('backoffice.contabilidad.index'), 'icon' => 'account_balance_wallet', 'primary' => true],
                    ['mod' => 'contabilidad_puc', 'label' => 'Libro Diario', 'url' => self::safeRoute('backoffice.contabilidad.entries'), 'icon' => 'menu_book'],
                    ['mod' => 'contabilidad_puc', 'label' => 'Estados Financieros', 'url' => self::safeRoute('backoffice.contabilidad.reports'), 'icon' => 'assessment'],
                    ['mod' => 'recibos_caja', 'label' => 'Recibos de Caja', 'url' => self::safeRoute('backoffice.cashreceipt.index'), 'icon' => 'receipt'],
                    ['mod' => 'rrhh_nomina', 'label' => 'Nómina 2026', 'url' => self::safeRoute('backoffice.rrhh.payrolls'), 'icon' => 'payments'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Asientos Contables', 'value' => number_format($entriesCount), 'sub' => $myEntriesCount . ' registrados por ti · ' . $pucCount . ' cuentas PUC', 'icon' => 'menu_book', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.contabilidad.entries')],
                ['label' => 'Facturas CxC / CxP', 'value' => number_format($vouchersCount), 'sub' => $pendingVouchersTotal > 0 ? ('Pendiente: $' . number_format($pendingVouchersTotal, 0, ',', '.')) : ('Período: ' . $period['label']), 'icon' => 'receipt_long', 'color' => '#7c3aed', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.contabilidad.vouchers')],
                ['label' => 'Recaudos y Recibos', 'value' => number_format($paymentsCount + $receiptsCount), 'sub' => $paymentsCount . ' recaudos · ' . $receiptsCount . ' recibos caja', 'icon' => 'receipt', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.cashreceipt.index')],
                ['label' => 'Nómina y RRHH 2026', 'value' => number_format($payrollsCount), 'sub' => $hrContractsCount . ' contratos laborales Ley 2466', 'icon' => 'payments', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.rrhh.index')],
            ],
            'chart' => [
                'title' => 'Volumen de Operación Financiera (' . $period['label'] . ')',
                'subtitle' => 'Registros por módulo contable, tesorería y nómina',
                'type' => 'bar',
                'labels' => ['Asientos PUC', 'Facturas CxC/CxP', 'Recaudos', 'Recibos Caja', 'Liquidac. Nómina', 'Comisiones'],
                'data' => [$entriesCount, $vouchersCount, $paymentsCount, $receiptsCount, $payrollsCount, $commissionsCount],
                'colors' => ['#0284c7', '#7c3aed', '#16a34a', '#0f766e', '#d97706', '#2563eb'],
            ],
            'tables' => [
                [
                    'title' => 'Asientos del Libro Diario',
                    'subtitle' => 'Partida doble (' . $period['label'] . ')',
                    'icon' => 'menu_book',
                    'color' => '#0369a1',
                    'bg' => '#e0f2fe',
                    'headers' => ['Comprobante', 'Concepto', 'Débito / Valor', 'Fecha'],
                    'rows' => $entryRows,
                    'empty' => 'Sin asientos contables en este período.',
                    'more_url' => self::safeRoute('backoffice.contabilidad.entries'),
                    'more_label' => 'Abrir Libro Diario →',
                ],
                [
                    'title' => 'Recibos de Caja Emitidos',
                    'subtitle' => 'Comprobantes de ingreso (' . $period['label'] . ')',
                    'icon' => 'receipt',
                    'color' => '#15803d',
                    'bg' => '#dcfce7',
                    'headers' => ['Consecutivo', 'Tercero / Concepto', 'Valor', 'Fecha'],
                    'rows' => $receiptRows,
                    'empty' => 'Sin recibos de caja en este período.',
                    'more_url' => self::safeRoute('backoffice.cashreceipt.index'),
                    'more_label' => 'Ver Recibos de Caja →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'contabilidad_puc', 'title' => 'Plan Único de Cuentas (PUC)', 'desc' => 'Catálogo NIIF PYMES Colombia.', 'icon' => 'account_tree', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.contabilidad.puc')],
                ['mod' => 'contabilidad_puc', 'title' => 'Estados Financieros (P&G / Balance)', 'desc' => 'Reportes contables listos para imprimir.', 'icon' => 'assessment', 'color' => '#14532d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.contabilidad.reports')],
                ['mod' => 'recaudos_pagos', 'title' => 'Recaudos y Pagos en Línea', 'desc' => 'Conciliación de pagos PSE/Wompi/ePayco.', 'icon' => 'payment', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.payment.index')],
                ['mod' => 'bancos_comisiones', 'title' => 'Bancos, Pasarelas y Comisiones', 'desc' => $banksCount . ' bancos · ' . $commissionsCount . ' comisiones.', 'icon' => 'account_balance', 'color' => '#4338ca', 'bg' => '#e0e7ff', 'url' => self::safeRoute('backoffice.bank.index')],
                ['mod' => 'juridica_constancias', 'title' => 'Paz y Salvos y Certificados DIAN', 'desc' => 'Certificados financieros y paz y salvos.', 'icon' => 'verified_user', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
                ['mod' => 'sistemas_parametros', 'title' => 'Parámetros Tributarios 2020–2026', 'desc' => 'SMMLV, UVT, UVB, IPC y topes legales.', 'icon' => 'tune', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.sistemas.settings')],
            ]),
        ];
    }

    // ==================== 4. ABOGADO(A) JURÍDICO ====================

    protected static function buildAbogadoDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $templatesCount = self::safeCount('legal_document_templates');
        $myContractsCount = self::safeCount('legal_contracts', function ($q) use ($uid, $period) {
            $q->where(function ($w) use ($uid) {
                $w->where('created_by', $uid)->orWhere('agent_id', $uid);
            });
            self::applyPeriod($q, 'legal_contracts', $period);
        });
        $myCertsCount = self::safeCount('legal_certificates', function ($q) use ($uid, $period) {
            $q->where('created_by', $uid);
            self::applyPeriod($q, 'legal_certificates', $period);
        });
        $myEnvelopesCount = self::safeCount('signature_envelopes', function ($q) use ($uid, $period) {
            if (self::hasColumn('signature_envelopes', 'created_by')) {
                $q->where('created_by', $uid);
            }
            self::applyPeriod($q, 'signature_envelopes', $period);
        });

        $byType = ['venta' => 0, 'arriendo' => 0, 'corretaje' => 0, 'avaluo' => 0, 'servicios_profesionales' => 0];
        if (self::isDbAvailable() && self::hasTable('legal_contracts') && self::hasColumn('legal_contracts', 'contract_type')) {
            try {
                $q = DB::table('legal_contracts')->whereNull('deleted_at')
                    ->where(function ($w) use ($uid) {
                        $w->where('created_by', $uid)->orWhere('agent_id', $uid);
                    });
                self::applyPeriod($q, 'legal_contracts', $period);
                foreach ($q->select('contract_type', DB::raw('COUNT(*) as c'))->groupBy('contract_type')->get() as $r) {
                    $k = (string) $r->contract_type;
                    if (isset($byType[$k])) {
                        $byType[$k] = (int) $r->c;
                    }
                }
            } catch (\Throwable $e) {}
        }

        $contractRows = [];
        foreach (self::safeRows('legal_contracts', function () use ($uid, $period) {
            $q = DB::table('legal_contracts')->whereNull('deleted_at')
                ->where(function ($w) use ($uid) {
                    $w->where('created_by', $uid)->orWhere('agent_id', $uid);
                });
            self::applyPeriod($q, 'legal_contracts', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $c) {
            $contractRows[] = [
                'col1' => $c->code ?? ('CTR-' . $c->id),
                'col2' => Str::limit((string) ($c->title ?? 'Contrato Jurídico'), 46),
                'col3' => ucfirst(str_replace('_', ' ', (string) ($c->contract_type ?? 'general'))),
                'col4' => ucfirst((string) ($c->status ?? 'borrador')),
                'url' => self::safeRoute('backoffice.juridica.contrataciones.show', $c->id),
            ];
        }

        $certRows = [];
        foreach (self::safeRows('legal_certificates', function () use ($uid, $period) {
            $q = DB::table('legal_certificates')->whereNull('deleted_at')->where('created_by', $uid);
            self::applyPeriod($q, 'legal_certificates', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $ct) {
            $certRows[] = [
                'col1' => $ct->code ?? ('CON-' . $ct->id),
                'col2' => Str::limit((string) ($ct->title ?? $ct->subject_name ?? 'Constancia Legal'), 44),
                'col3' => (($ct->has_ph ?? 'No') === 'Si') ? 'Con P.H. (Ley 675)' : 'Sin P.H.',
                'col4' => ucfirst((string) ($ct->status ?? 'emitida')),
                'url' => self::safeRoute('backoffice.juridica.constancias.show', $ct->id),
            ];
        }

        return [
            'show_appointments' => true,
            'appointments_private' => true,
            'privacy_notice' => 'Privacidad Jurídica activa: se muestran tus contratos, constancias, firmas electrónicas y citas jurídicas del período seleccionado.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #1e1b4b 0%, #3730a3 55%, #14532d 100%)',
                'badge' => 'Dirección Jurídica · Mi Gestión Legal',
                'subtitle' => 'Biblioteca de modelos dinámicos (658), tus contrataciones, constancias con/sin P.H. y sobres de firma electrónica Ley 527/1999.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'juridica_contrataciones', 'act' => 'create', 'label' => '+ Nueva Contratación', 'url' => self::safeRoute('backoffice.juridica.contrataciones.create'), 'icon' => 'gavel', 'primary' => true],
                    ['mod' => 'juridica_constancias', 'act' => 'create', 'label' => '+ Emitir Constancia', 'url' => self::safeRoute('backoffice.juridica.constancias.create'), 'icon' => 'verified_user'],
                    ['mod' => 'juridica_modelos', 'label' => 'Modelos (658)', 'url' => self::safeRoute('backoffice.juridica.documentos.index'), 'icon' => 'description'],
                    ['mod' => 'juridica_firmas', 'label' => 'Firmas Electrónicas', 'url' => self::safeRoute('backoffice.juridica.firmas.index'), 'icon' => 'border_color'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Modelos Dinámicos', 'value' => number_format($templatesCount), 'sub' => 'Biblioteca jurídica parametrizable', 'icon' => 'description', 'color' => '#4338ca', 'bg' => '#e0e7ff', 'url' => self::safeRoute('backoffice.juridica.documentos.index')],
                ['label' => 'Mis Contrataciones', 'value' => number_format($myContractsCount), 'sub' => 'Gestionadas por ti (' . $period['label'] . ')', 'icon' => 'gavel', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.juridica.contrataciones.index')],
                ['label' => 'Mis Constancias Emitidas', 'value' => number_format($myCertsCount), 'sub' => 'Con verificación QR (Con/Sin P.H.)', 'icon' => 'verified_user', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
                ['label' => 'Mis Sobres de Firma', 'value' => number_format($myEnvelopesCount), 'sub' => 'Firma electrónica Ley 527/1999', 'icon' => 'border_color', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.juridica.firmas.index')],
            ],
            'chart' => [
                'title' => 'Mis Contrataciones por Modalidad (' . $period['label'] . ')',
                'subtitle' => 'Contratos creados o gestionados por ti',
                'type' => 'doughnut',
                'labels' => ['Ventas y Promesas', 'Arrendamientos', 'Corretajes', 'Avalúos R.A.A.', 'Servicios Profesionales'],
                'data' => array_values($byType),
                'colors' => ['#15803d', '#0284c7', '#7c3aed', '#d97706', '#0f766e'],
            ],
            'tables' => [
                [
                    'title' => 'Mis Contrataciones Recientes',
                    'subtitle' => 'Contratos bajo tu gestión (' . $period['label'] . ')',
                    'icon' => 'gavel',
                    'color' => '#4338ca',
                    'bg' => '#e0e7ff',
                    'headers' => ['Código', 'Título', 'Modalidad', 'Estado'],
                    'rows' => $contractRows,
                    'empty' => 'No registras contrataciones en este período.',
                    'more_url' => self::safeRoute('backoffice.juridica.contrataciones.index'),
                    'more_label' => 'Ir a Contrataciones →',
                ],
                [
                    'title' => 'Mis Constancias y Paz y Salvos',
                    'subtitle' => 'Certificados emitidos por ti (' . $period['label'] . ')',
                    'icon' => 'verified_user',
                    'color' => '#0f766e',
                    'bg' => '#ccfbf1',
                    'headers' => ['Código', 'Documento / Beneficiario', 'Régimen P.H.', 'Estado'],
                    'rows' => $certRows,
                    'empty' => 'Sin constancias emitidas en este período.',
                    'more_url' => self::safeRoute('backoffice.juridica.constancias.index'),
                    'more_label' => 'Gestionar Constancias →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'juridica_modelos', 'title' => 'Modelos Dinámicos (658)', 'desc' => 'Minutas y documentos legales parametrizables.', 'icon' => 'description', 'color' => '#4338ca', 'bg' => '#e0e7ff', 'url' => self::safeRoute('backoffice.juridica.documentos.index')],
                ['mod' => 'crm_pqrsf', 'title' => 'PQRSF y Reclamaciones', 'desc' => 'Respuestas legales dentro de términos de ley.', 'icon' => 'headset_mic', 'color' => '#dc2626', 'bg' => '#fee2e2', 'url' => self::safeRoute('backoffice.pqrsf.index')],
                ['mod' => 'novedades', 'title' => 'Novedades de Inmuebles', 'desc' => 'Evidencias, actas y reportes fotográficos.', 'icon' => 'assignment_late', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.novedades.index')],
            ]),
        ];
    }

    // ==================== 5. SECRETARIO(A) ====================

    protected static function buildSecretarioDashboard(User $user, array $period): array
    {
        $pqrsfTotal = self::safeCount('pqrsfs', fn($q) => self::applyPeriod($q, 'pqrsfs', $period));
        $noveltiesCount = self::safeCount('property_novelties', fn($q) => self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at'));
        $receiptsCount = self::safeCount('cash_receipts', fn($q) => self::applyPeriod($q, 'cash_receipts', $period));
        $activeUsers = self::safeCount('users', fn($q) => $q->where('active', 'Si'));

        return [
            'show_appointments' => true,
            'appointments_private' => false,
            'privacy_notice' => 'Panel Operativo de Secretaría: coordinación de agenda, PQRSF, comunicados y soporte administrativo (' . $period['label'] . '), sin alertas técnicas de sistemas.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #134e4a 0%, #0f766e 55%, #166534 100%)',
                'badge' => 'Secretaría y Coordinación Administrativa',
                'subtitle' => 'Atención a clientes PQRSF, programación de agenda, comunicados internos, novedades, recibos de caja y soporte operativo.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'agenda', 'label' => 'Agenda y Visitas', 'url' => self::safeRoute('backoffice.agenda.index'), 'icon' => 'event', 'primary' => true],
                    ['mod' => 'crm_pqrsf', 'act' => 'create', 'label' => 'Enviar Comunicado', 'url' => self::safeRoute('backoffice.notification.create'), 'icon' => 'add_alert'],
                    ['mod' => 'crm_pqrsf', 'label' => 'Gestionar PQRSF', 'url' => self::safeRoute('backoffice.pqrsf.index'), 'icon' => 'headset_mic'],
                    ['mod' => 'recibos_caja', 'label' => 'Recibos de Caja', 'url' => self::safeRoute('backoffice.cashreceipt.index'), 'icon' => 'receipt'],
                ]),
            ],
            'kpis' => [
                ['label' => 'PQRSF en Período', 'value' => number_format($pqrsfTotal), 'sub' => $period['label'], 'icon' => 'headset_mic', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.pqrsf.index')],
                ['label' => 'Novedades de Inmuebles', 'value' => number_format($noveltiesCount), 'sub' => 'Reportes operativos y evidencias', 'icon' => 'assignment_late', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.novedades.index')],
                ['label' => 'Recibos de Caja', 'value' => number_format($receiptsCount), 'sub' => 'Comprobantes del período', 'icon' => 'receipt', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.cashreceipt.index')],
                ['label' => 'Usuarios y Clientes Activos', 'value' => number_format($activeUsers), 'sub' => 'Propietarios, arrendatarios y equipo', 'icon' => 'group', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.user.index')],
            ],
            'tables' => [
                [
                    'title' => 'Solicitudes PQRSF Recientes',
                    'subtitle' => 'Seguimiento a clientes (' . $period['label'] . ')',
                    'icon' => 'headset_mic',
                    'color' => '#0f766e',
                    'bg' => '#ccfbf1',
                    'headers' => ['Radicado', 'Solicitante / Asunto', 'Tipo', 'Estado'],
                    'rows' => self::recentPqrsfRows(6, $period),
                    'empty' => 'No hay solicitudes PQRSF en este período.',
                    'more_url' => self::safeRoute('backoffice.pqrsf.index'),
                    'more_label' => 'Ir al módulo PQRSF →',
                ],
                [
                    'title' => 'Novedades de Inmuebles',
                    'subtitle' => 'Reportes operativos (' . $period['label'] . ')',
                    'icon' => 'assignment_late',
                    'color' => '#b45309',
                    'bg' => '#fef3c7',
                    'headers' => ['Fecha', 'Novedad', 'Prioridad', 'Estado'],
                    'rows' => self::recentNoveltyRows(6, $period),
                    'empty' => 'No hay novedades en este período.',
                    'more_url' => self::safeRoute('backoffice.novedades.index'),
                    'more_label' => 'Ver Novedades →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'inmuebles', 'title' => 'Inmuebles (Propiedades)', 'desc' => 'Consulta y actualización del inventario.', 'icon' => 'location_city', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.property.index')],
                ['mod' => 'juridica_constancias', 'title' => 'Constancias y Paz y Salvos', 'desc' => 'Expedición rápida de certificados con QR.', 'icon' => 'verified_user', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
                ['mod' => 'cursos_academia', 'title' => 'Cursos e Inscritos', 'desc' => 'Seguimiento a participantes de la Academia CMI.', 'icon' => 'school', 'color' => '#7c3aed', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.cursos.enrollments')],
                ['mod' => 'recaudos_pagos', 'title' => 'Recaudos y Pagos', 'desc' => 'Verificación de pagos recibidos.', 'icon' => 'payment', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.payment.index')],
            ]),
        ];
    }

    // ==================== 6. AVALUADOR(A) R.A.A. ====================

    protected static function buildAvaluadorDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $avaluosCount = self::safeCount('legal_contracts', function ($q) use ($uid, $period) {
            if (self::hasColumn('legal_contracts', 'contract_type')) {
                $q->where('contract_type', 'avaluo');
            }
            $q->where(function ($w) use ($uid) {
                $w->where('agent_id', $uid)->orWhere('created_by', $uid);
            });
            self::applyPeriod($q, 'legal_contracts', $period);
        });
        $myNovelties = self::safeCount('property_novelties', function ($q) use ($uid, $period) {
            if (self::hasColumn('property_novelties', 'reported_by_user_id')) {
                $q->where('reported_by_user_id', $uid);
            }
            self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at');
        });
        $myCerts = self::safeCount('legal_certificates', function ($q) use ($uid, $period) {
            $q->where('created_by', $uid);
            self::applyPeriod($q, 'legal_certificates', $period);
        });
        $myAppts = self::safeCount('cmi_appointments', function ($q) use ($uid, $period) {
            $q->where(function ($w) use ($uid) {
                $w->where('agent_id', $uid)->orWhere('created_by', $uid);
            });
            self::applyPeriod($q, 'cmi_appointments', $period, self::hasColumn('cmi_appointments', 'appointment_date') ? 'appointment_date' : 'created_at');
        });

        $avaluoRows = [];
        foreach (self::safeRows('legal_contracts', function () use ($uid, $period) {
            $q = DB::table('legal_contracts')->whereNull('deleted_at')
                ->where('contract_type', 'avaluo')
                ->where(function ($w) use ($uid) {
                    $w->where('agent_id', $uid)->orWhere('created_by', $uid);
                });
            self::applyPeriod($q, 'legal_contracts', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $c) {
            $avaluoRows[] = [
                'col1' => $c->code ?? ('AVA-' . $c->id),
                'col2' => Str::limit((string) ($c->title ?? 'Contrato de Avalúo R.A.A.'), 50),
                'col3' => isset($c->amount) && $c->amount > 0 ? ('$' . number_format((float) $c->amount, 0, ',', '.')) : '—',
                'col4' => ucfirst((string) ($c->status ?? 'activo')),
                'url' => self::safeRoute('backoffice.juridica.contrataciones.show', $c->id),
            ];
        }

        return [
            'show_appointments' => true,
            'appointments_private' => true,
            'privacy_notice' => 'Privacidad Perito Avaluador: solo visualizas tus propios contratos de avalúos R.A.A., tus inspecciones agendadas y tus soportes técnicos.',
            'callout' => [
                'icon' => 'verified_user',
                'title' => 'Línea Corporativa de Avalúos Certificados R.A.A.',
                'text' => 'WhatsApp: +57 310 867 7862 · Correo: avaluadorfernandoperez@gmail.com · Web: www.avaluadorfernandoperez.com',
                'color' => '#6d28d9',
                'bg' => '#f5f3ff',
                'border' => '#ddd6fe',
            ],
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #3b0764 0%, #6d28d9 55%, #1e293b 100%)',
                'badge' => 'Perito Avaluador Certificado R.A.A.',
                'subtitle' => 'Tus inspecciones en campo, contratación de avalúos certificados, soportes fotográficos y firma electrónica.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'juridica_contrataciones', 'act' => 'create', 'label' => '+ Contrato de Avalúo', 'url' => self::safeRoute('backoffice.juridica.contrataciones.create', ['type' => 'avaluo']), 'icon' => 'verified_user', 'primary' => true],
                    ['mod' => 'agenda', 'label' => 'Mis Inspecciones', 'url' => self::safeRoute('backoffice.agenda.index'), 'icon' => 'event'],
                    ['mod' => 'novedades', 'act' => 'create', 'label' => 'Registrar Evidencia', 'url' => self::safeRoute('backoffice.novedades.create'), 'icon' => 'add_a_photo'],
                    ['mod' => 'juridica_firmas', 'label' => 'Firmas Electrónicas', 'url' => self::safeRoute('backoffice.juridica.firmas.index'), 'icon' => 'border_color'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Mis Avalúos R.A.A.', 'value' => number_format($avaluosCount), 'sub' => $period['label'], 'icon' => 'verified_user', 'color' => '#6d28d9', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.juridica.contrataciones.index', ['type' => 'avaluo'])],
                ['label' => 'Mis Inspecciones', 'value' => number_format($myAppts), 'sub' => 'Visitas técnicas agendadas', 'icon' => 'event', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.agenda.index')],
                ['label' => 'Mis Evidencias / Novedades', 'value' => number_format($myNovelties), 'sub' => 'Soportes técnicos cargados', 'icon' => 'assignment_late', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.novedades.index')],
                ['label' => 'Mis Constancias', 'value' => number_format($myCerts), 'sub' => 'Certificaciones emitidas por ti', 'icon' => 'description', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
            ],
            'tables' => [
                [
                    'title' => 'Mis Contratos de Avalúos R.A.A.',
                    'subtitle' => 'Encargos valuatorios asignados a tu gestión (' . $period['label'] . ')',
                    'icon' => 'verified_user',
                    'color' => '#6d28d9',
                    'bg' => '#ede9fe',
                    'headers' => ['Código', 'Descripción del Avalúo', 'Honorarios', 'Estado'],
                    'rows' => $avaluoRows,
                    'empty' => 'No registras contratos de avalúo en este período.',
                    'more_url' => self::safeRoute('backoffice.juridica.contrataciones.index', ['type' => 'avaluo']),
                    'more_label' => 'Ver todos los Avalúos →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'inmuebles', 'title' => 'Portafolio de Inmuebles', 'desc' => 'Consulta de fichas técnicas y comparables.', 'icon' => 'location_city', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.property.index')],
                ['mod' => 'servicios_enseres', 'title' => 'Catálogo de Servicios', 'desc' => 'Tarifas y ficha pública de Avalúos R.A.A.', 'icon' => 'star', 'color' => '#6d28d9', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.service.index')],
            ]),
        ];
    }

    // ==================== 7. ADMINISTRADOR(A) PROPIEDAD HORIZONTAL ====================

    protected static function buildAdminPhDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $noveltiesCount = self::safeCount('property_novelties', function ($q) use ($uid, $period) {
            if (self::hasColumn('property_novelties', 'reported_by_user_id')) {
                $q->where('reported_by_user_id', $uid);
            }
            self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at');
        });
        $phCertsCount = self::safeCount('legal_certificates', function ($q) use ($uid, $period) {
            if (self::hasColumn('legal_certificates', 'has_ph')) {
                $q->where('has_ph', 'Si');
            }
            $q->where('created_by', $uid);
            self::applyPeriod($q, 'legal_certificates', $period);
        });
        $inventoriesCount = self::safeCount('inventories', function ($q) use ($uid, $period) {
            if (self::hasColumn('inventories', 'created_by')) {
                $q->where('created_by', $uid);
            }
            self::applyPeriod($q, 'inventories', $period);
        });
        $pqrsfCount = self::safeCount('pqrsfs', fn($q) => self::applyPeriod($q, 'pqrsfs', $period));

        return [
            'show_appointments' => true,
            'appointments_private' => true,
            'privacy_notice' => 'Privacidad Administración P.H.: visualizas tus novedades, paz y salvos Ley 675, inventarios y citas bajo tu gestión en el período seleccionado.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #0f766e 100%)',
                'badge' => 'Propiedad Horizontal · Ley 675 de 2001',
                'subtitle' => 'Tus novedades en copropiedades, paz y salvos de administración P.H., autorizaciones de mudanza, inventarios y PQRSF.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'juridica_constancias', 'act' => 'create', 'label' => '+ Paz y Salvo / Mudanza P.H.', 'url' => self::safeRoute('backoffice.juridica.constancias.create'), 'icon' => 'verified_user', 'primary' => true],
                    ['mod' => 'novedades', 'act' => 'create', 'label' => '+ Novedad P.H.', 'url' => self::safeRoute('backoffice.novedades.create'), 'icon' => 'assignment_late'],
                    ['mod' => 'crm_pqrsf', 'label' => 'PQRSF Residentes', 'url' => self::safeRoute('backoffice.pqrsf.index'), 'icon' => 'headset_mic'],
                    ['mod' => 'inventarios_portales', 'label' => 'Inventarios', 'url' => self::safeRoute('backoffice.inventory.index'), 'icon' => 'assignment'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Mis Novedades P.H.', 'value' => number_format($noveltiesCount), 'sub' => $period['label'], 'icon' => 'assignment_late', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.novedades.index')],
                ['label' => 'Mis Constancias P.H.', 'value' => number_format($phCertsCount), 'sub' => 'Ley 675 · Paz y salvos y mudanzas', 'icon' => 'verified_user', 'color' => '#1d4ed8', 'bg' => '#dbeafe', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
                ['label' => 'Mis Inventarios', 'value' => number_format($inventoriesCount), 'sub' => 'Actas de entrega y restitución', 'icon' => 'assignment_turned_in', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.inventory.index')],
                ['label' => 'PQRSF del Período', 'value' => number_format($pqrsfCount), 'sub' => 'Atención y convivencia P.H.', 'icon' => 'headset_mic', 'color' => '#dc2626', 'bg' => '#fee2e2', 'url' => self::safeRoute('backoffice.pqrsf.index')],
            ],
            'tables' => [
                [
                    'title' => 'Mis Novedades P.H. Registradas',
                    'subtitle' => 'Incidencias bajo tu gestión (' . $period['label'] . ')',
                    'icon' => 'assignment_late',
                    'color' => '#1d4ed8',
                    'bg' => '#dbeafe',
                    'headers' => ['Fecha', 'Novedad', 'Prioridad', 'Estado'],
                    'rows' => self::recentNoveltyRows(6, $period, $uid),
                    'empty' => 'No tienes novedades P.H. en este período.',
                    'more_url' => self::safeRoute('backoffice.novedades.index'),
                    'more_label' => 'Ver todas las Novedades →',
                ],
                [
                    'title' => 'Solicitudes PQRSF Recientes',
                    'subtitle' => 'Casos de residentes y copropietarios (' . $period['label'] . ')',
                    'icon' => 'headset_mic',
                    'color' => '#0f766e',
                    'bg' => '#ccfbf1',
                    'headers' => ['Radicado', 'Solicitante / Asunto', 'Tipo', 'Estado'],
                    'rows' => self::recentPqrsfRows(6, $period),
                    'empty' => 'Sin PQRSF en este período.',
                    'more_url' => self::safeRoute('backoffice.pqrsf.index'),
                    'more_label' => 'Gestionar PQRSF →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'novedades', 'title' => 'Reportes Novedades (Día/Sem/Mes)', 'desc' => 'Consolidado imprimible y CSV para asambleas.', 'icon' => 'assessment', 'color' => '#1d4ed8', 'bg' => '#dbeafe', 'url' => self::safeRoute('backoffice.novedades.reports', ['group_by' => 'month'])],
                ['mod' => 'recibos_caja', 'title' => 'Recibos de Caja', 'desc' => 'Comprobantes de cuotas y conceptos.', 'icon' => 'receipt', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.cashreceipt.index')],
            ]),
        ];
    }

    // ==================== 8. MARKETING Y CONTENIDOS ====================

    protected static function buildMarketingDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $postsCount = self::safeCount('posts', fn($q) => self::applyPeriod($q, 'posts', $period));
        $myPostsCount = self::safeCount('posts', function ($q) use ($uid, $period) {
            if (self::hasColumn('posts', 'creator_id')) {
                $q->where('creator_id', $uid);
            }
            self::applyPeriod($q, 'posts', $period);
        });
        $reviewsCount = self::safeCount('cmi_reviews', fn($q) => self::applyPeriod($q, 'cmi_reviews', $period));
        $coursesCount = self::safeCount('courses');
        $enrollmentsCount = self::safeCount('course_enrollments', fn($q) => self::applyPeriod($q, 'course_enrollments', $period));
        $servicesCount = self::safeCount('services');

        $enrollRows = [];
        foreach (self::safeRows('course_enrollments', function () use ($period) {
            $q = DB::table('course_enrollments');
            self::applyPeriod($q, 'course_enrollments', $period);
            return $q->orderByDesc('id')->limit(6)->get();
        }) as $en) {
            $enrollRows[] = [
                'col1' => $en->enrollment_code ?? ('INS-' . $en->id),
                'col2' => Str::limit((string) ($en->full_name ?? 'Participante'), 44),
                'col3' => (string) ($en->email ?? '—'),
                'col4' => ucfirst((string) ($en->status ?? 'pendiente')),
                'url' => self::safeRoute('backoffice.cursos.enrollments'),
            ];
        }

        return [
            'show_appointments' => false,
            'show_ga4' => true,
            'privacy_notice' => 'Panel de Marketing y Contenidos: analítica digital GA4, publicaciones SEO (' . $myPostsCount . ' creadas por ti), reseñas y leads de Academia.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #581c87 0%, #9333ea 55%, #1d4ed8 100%)',
                'badge' => 'Marketing Digital, SEO, Portal Web y Academia',
                'subtitle' => 'Analítica Google Analytics 4, posicionamiento SEO, blog inmobiliario, reseñas Google, banners y cursos de la Academia CMI.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'marketing_web', 'act' => 'create', 'label' => '+ Nueva Noticia SEO', 'url' => self::safeRoute('backoffice.post.create'), 'icon' => 'dvr', 'primary' => true],
                    ['mod' => 'marketing_web', 'label' => 'Reseñas Google', 'url' => self::safeRoute('backoffice.review.index'), 'icon' => 'star_rate'],
                    ['mod' => 'cursos_academia', 'label' => 'Academia y Cursos', 'url' => self::safeRoute('backoffice.cursos.index'), 'icon' => 'school'],
                    ['mod' => 'marketing_web', 'label' => 'Banners y Popup', 'url' => self::safeRoute('backoffice.popup_banner.index'), 'icon' => 'announcement'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Noticias y Blog SEO', 'value' => number_format($postsCount), 'sub' => $myPostsCount . ' publicadas por ti (' . $period['label'] . ')', 'icon' => 'dvr', 'color' => '#9333ea', 'bg' => '#f3e8ff', 'url' => self::safeRoute('backoffice.post.index')],
                ['label' => 'Reseñas y Testimonios', 'value' => number_format($reviewsCount), 'sub' => 'Google Reviews verificadas', 'icon' => 'star_rate', 'color' => '#d97706', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.review.index')],
                ['label' => 'Inscritos Academia CMI', 'value' => number_format($enrollmentsCount), 'sub' => $coursesCount . ' programas publicados', 'icon' => 'school', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.cursos.enrollments')],
                ['label' => 'Servicios del Portafolio', 'value' => number_format($servicesCount), 'sub' => 'Páginas optimizadas para conversión', 'icon' => 'star', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.service.index')],
            ],
            'tables' => [
                [
                    'title' => 'Inscripciones en Academia CMI',
                    'subtitle' => 'Estudiantes registrados (' . $period['label'] . ')',
                    'icon' => 'school',
                    'color' => '#9333ea',
                    'bg' => '#f3e8ff',
                    'headers' => ['Código', 'Participante', 'Correo', 'Estado'],
                    'rows' => $enrollRows,
                    'empty' => 'Sin inscripciones en este período.',
                    'more_url' => self::safeRoute('backoffice.cursos.enrollments'),
                    'more_label' => 'Gestionar Inscritos →',
                ],
            ],
            'quick_modules' => self::filterQuickModules($user, [
                ['mod' => 'marketing_web', 'title' => 'Ventana Emergente (Popup)', 'desc' => 'Campañas promocionales al abrir el sitio.', 'icon' => 'announcement', 'color' => '#9333ea', 'bg' => '#f3e8ff', 'url' => self::safeRoute('backoffice.popup_banner.index')],
                ['mod' => 'marketing_web', 'title' => 'Banners Principales', 'desc' => 'Sliders y banners de la página de inicio.', 'icon' => 'panorama', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.banner.index')],
                ['mod' => 'marketing_web', 'title' => 'Glosario y Preguntas FAQ', 'desc' => 'Contenido educativo y SEO orgánico.', 'icon' => 'help_outline', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.faq.index')],
                ['mod' => 'crm_pqrsf', 'title' => 'Boletín y Suscriptores', 'desc' => 'Base de contactos suscritos.', 'icon' => 'mail_outline', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.subscription.index')],
            ]),
        ];
    }

    // ==================== 9. PROFESIONAL / TÉCNICO ALIADO ====================

    protected static function buildProfesionalDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $myNovelties = self::safeCount('property_novelties', function ($q) use ($uid, $period) {
            if (self::hasColumn('property_novelties', 'reported_by_user_id')) {
                $q->where('reported_by_user_id', $uid);
            }
            self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at');
        });
        $myContracts = self::safeCount('legal_contracts', function ($q) use ($uid, $period) {
            $q->where(function ($w) use ($uid) {
                $w->where('primary_party_user_id', $uid)
                  ->orWhere('secondary_party_user_id', $uid)
                  ->orWhere('created_by', $uid);
            });
            self::applyPeriod($q, 'legal_contracts', $period);
        });
        $myAppts = self::safeCount('cmi_appointments', function ($q) use ($uid, $period) {
            $q->where(function ($w) use ($uid) {
                $w->where('agent_id', $uid)->orWhere('created_by', $uid);
            });
            self::applyPeriod($q, 'cmi_appointments', $period, self::hasColumn('cmi_appointments', 'appointment_date') ? 'appointment_date' : 'created_at');
        });
        $mySignCount = self::countMySignatureEnvelopes($user, $period);

        return [
            'show_appointments' => true,
            'appointments_private' => true,
            'privacy_notice' => 'Privacidad Profesional/Técnico: solo ves tus propios reportes técnicos, tus órdenes/contratos de servicio, tus visitas y tus documentos para firma.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #7c2d12 0%, #c2410c 55%, #1e293b 100%)',
                'badge' => 'Profesional / Técnico Aliado · Mi Gestión',
                'subtitle' => 'Reporta avances y evidencias fotográficas de obra o mantenimiento, consulta exclusivamente tus órdenes de servicio y visitas.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'novedades', 'act' => 'create', 'label' => '+ Reportar Avance / Novedad', 'url' => self::safeRoute('backoffice.novedades.create'), 'icon' => 'add_a_photo', 'primary' => true],
                    ['mod' => 'agenda', 'label' => 'Mis Visitas', 'url' => self::safeRoute('backoffice.agenda.index'), 'icon' => 'event'],
                    ['mod' => 'juridica_contrataciones', 'label' => 'Mis Contratos', 'url' => self::safeRoute('backoffice.juridica.contrataciones.index', ['type' => 'servicios_profesionales']), 'icon' => 'work'],
                    ['mod' => 'notificaciones_propias', 'label' => 'Mi Perfil', 'url' => self::safeRoute('backoffice.user.profile'), 'icon' => 'person'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Mis Reportes / Novedades', 'value' => number_format($myNovelties), 'sub' => $period['label'], 'icon' => 'handyman', 'color' => '#c2410c', 'bg' => '#ffedd5', 'url' => self::safeRoute('backoffice.novedades.index')],
                ['label' => 'Mis Contratos de Servicio', 'value' => number_format($myContracts), 'sub' => 'Órdenes donde eres contratista', 'icon' => 'work', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.juridica.contrataciones.index', ['type' => 'servicios_profesionales'])],
                ['label' => 'Mis Visitas Agendadas', 'value' => number_format($myAppts), 'sub' => 'Inspecciones y entregas asignadas', 'icon' => 'event', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.agenda.index')],
                ['label' => 'Mis Documentos / Firmas', 'value' => number_format($mySignCount), 'sub' => 'Sobres electrónicos a tu nombre', 'icon' => 'border_color', 'color' => '#6d28d9', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.juridica.firmas.index')],
            ],
            'tables' => [
                [
                    'title' => 'Mis Reportes y Novedades Técnicas',
                    'subtitle' => 'Solo reportes registrados por ti (' . $period['label'] . ')',
                    'icon' => 'handyman',
                    'color' => '#c2410c',
                    'bg' => '#ffedd5',
                    'headers' => ['Fecha', 'Novedad / Obra', 'Prioridad', 'Estado'],
                    'rows' => self::recentNoveltyRows(6, $period, $uid),
                    'empty' => 'No tienes novedades técnicas registradas en este período.',
                    'more_url' => self::safeRoute('backoffice.novedades.index'),
                    'more_label' => 'Ver mis Novedades →',
                ],
            ],
            'quick_modules' => [],
        ];
    }

    // ==================== 10. PROPIETARIO / VENDEDOR ====================

    protected static function buildPropietarioDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $usersMap = self::loadUsersCompactMap();

        // SOLO los inmuebles del propio Propietario, mostrando el Agente Inmobiliario a cargo
        $myProps = [];
        $myPropIds = [];
        if (self::isDbAvailable() && self::hasTable('properties')) {
            try {
                foreach (Property::with(['category', 'status', 'city'])->orderByDesc('id')->get() as $p) {
                    $ownerIds = self::extractIdList($p->owner_id ?? null, $p->owners_ids ?? null);
                    if (in_array($uid, $ownerIds, true)) {
                        $myPropIds[] = (int) $p->id;
                        $agentIds = self::extractPropertyAgentIds($p);
                        $agentName = self::formatResponsibleAgents($agentIds, (int) ($p->creator_id ?? 0), $usersMap);
                        $priceFmt = method_exists($p, 'formattedPriceSummary') ? $p->formattedPriceSummary('auto') : '—';
                        $myProps[] = [
                            'col1' => (string) ($p->code ?: ('INM-' . $p->id)),
                            'col2' => Str::limit(trim((optional($p->category)->name ?: 'Inmueble') . ' · ' . (optional($p->city)->city_name ?: '')), 38),
                            'col3' => $priceFmt,
                            'col4' => 'Agente: ' . $agentName,
                            'url' => self::safeRoute('backoffice.property.show', $p),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        $myNoveltiesCount = self::safeCount('property_novelties', function ($q) use ($uid, $myPropIds, $period) {
            $q->where(function ($w) use ($uid, $myPropIds) {
                if (self::hasColumn('property_novelties', 'owner_user_id')) {
                    $w->where('owner_user_id', $uid);
                }
                if (!empty($myPropIds)) {
                    $w->orWhereIn('property_id', $myPropIds);
                }
            });
            self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at');
        });
        $myCertsCount = self::safeCount('legal_certificates', function ($q) use ($uid, $period) {
            $q->where('subject_user_id', $uid);
            self::applyPeriod($q, 'legal_certificates', $period);
        });
        $myPaymentsCount = self::safeCount('payments', function ($q) use ($uid, $period) {
            if (self::hasColumn('payments', 'user_id')) {
                $q->where('user_id', $uid);
            }
            self::applyPeriod($q, 'payments', $period);
        });

        $myNoveltyRows = self::recentNoveltyRows(6, $period, null, $myPropIds, $uid);

        return [
            'show_appointments' => false,
            'privacy_notice' => 'Privacidad de Propietario: ves únicamente tus inmuebles consignados (con su Agente Inmobiliario a cargo), las novedades de tus inmuebles, tus constancias y tus recaudos.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #78350f 0%, #b45309 55%, #14532d 100%)',
                'badge' => 'Portal Privado del Propietario / Inversionista',
                'subtitle' => 'Seguimiento transparente de tus inmuebles consignados, agente asignado a cada propiedad, reportes de novedades, constancias y pagos.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'inmuebles', 'label' => 'Mis Inmuebles', 'url' => self::safeRoute('backoffice.property.index'), 'icon' => 'location_city', 'primary' => true],
                    ['mod' => 'novedades', 'label' => 'Novedades', 'url' => self::safeRoute('backoffice.novedades.index'), 'icon' => 'assignment_late'],
                    ['mod' => 'juridica_constancias', 'label' => 'Constancias / Paz y Salvos', 'url' => self::safeRoute('backoffice.juridica.constancias.index'), 'icon' => 'verified_user'],
                    ['mod' => 'notificaciones_propias', 'label' => 'Mi Perfil', 'url' => self::safeRoute('backoffice.user.profile'), 'icon' => 'person'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Mis Inmuebles Consignados', 'value' => number_format(count($myPropIds)), 'sub' => 'Propiedades registradas a tu nombre', 'icon' => 'home', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.property.index')],
                ['label' => 'Novedades de mis Inmuebles', 'value' => number_format($myNoveltiesCount), 'sub' => $period['label'], 'icon' => 'assignment_late', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.novedades.index')],
                ['label' => 'Mis Constancias y Paz y Salvos', 'value' => number_format($myCertsCount), 'sub' => 'Emitidas a tu nombre con QR', 'icon' => 'verified_user', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
                ['label' => 'Mis Pagos / Recaudos', 'value' => number_format($myPaymentsCount), 'sub' => 'Movimientos vinculados a tu cuenta', 'icon' => 'payment', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.payment.index')],
            ],
            'tables' => [
                [
                    'title' => 'Mis Inmuebles y Agente Inmobiliario a Cargo',
                    'subtitle' => 'Solo propiedades donde figuras como propietario',
                    'icon' => 'home',
                    'color' => '#15803d',
                    'bg' => '#dcfce7',
                    'headers' => ['Código', 'Inmueble / Ciudad', 'Precio', 'Agente a Cargo'],
                    'rows' => array_slice($myProps, 0, 8),
                    'empty' => 'No tienes inmuebles vinculados como propietario aún.',
                    'more_url' => self::safeRoute('backoffice.property.index'),
                    'more_label' => 'Ver detalle →',
                ],
                [
                    'title' => 'Novedades de Mis Inmuebles',
                    'subtitle' => 'Reportes con evidencias (' . $period['label'] . ')',
                    'icon' => 'assignment_late',
                    'color' => '#b45309',
                    'bg' => '#fef3c7',
                    'headers' => ['Fecha', 'Novedad', 'Prioridad', 'Estado'],
                    'rows' => $myNoveltyRows,
                    'empty' => 'Sin novedades reportadas para tus inmuebles en este período.',
                    'more_url' => self::safeRoute('backoffice.novedades.index'),
                    'more_label' => 'Ver Novedades →',
                ],
            ],
            'quick_modules' => [],
        ];
    }

    // ==================== 11. ARRENDATARIO / CLIENTE / DEUDOR ====================

    protected static function buildArrendatarioDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $email = trim((string) ($user->email ?? ''));

        $myPayments = self::safeCount('payments', function ($q) use ($uid, $period) {
            if (self::hasColumn('payments', 'user_id')) {
                $q->where('user_id', $uid);
            }
            self::applyPeriod($q, 'payments', $period);
        });
        $myCerts = self::safeCount('legal_certificates', function ($q) use ($uid, $email, $period) {
            $q->where(function ($w) use ($uid, $email) {
                $w->where('subject_user_id', $uid);
                if ($email !== '' && self::hasColumn('legal_certificates', 'subject_email')) {
                    $w->orWhere('subject_email', $email);
                }
            });
            self::applyPeriod($q, 'legal_certificates', $period);
        });
        $myPqrsf = self::safeCount('pqrsfs', function ($q) use ($uid, $email, $period) {
            $q->where(function ($w) use ($uid, $email) {
                if (self::hasColumn('pqrsfs', 'user_id')) {
                    $w->where('user_id', $uid);
                }
                if ($email !== '' && self::hasColumn('pqrsfs', 'email')) {
                    $w->orWhere('email', $email);
                }
            });
            self::applyPeriod($q, 'pqrsfs', $period);
        });
        $unread = SystemNotification::unreadCountForUser($user);

        return [
            'show_appointments' => true,
            'appointments_private' => true,
            'privacy_notice' => 'Privacidad de Cliente/Arrendatario: toda la información visible corresponde exclusivamente a tus pagos, tus constancias, tus citas y tus solicitudes PQRSF.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #075985 0%, #0284c7 55%, #0f766e 100%)',
                'badge' => 'Portal Privado del Arrendatario / Cliente',
                'subtitle' => 'Consulta tus pagos, descarga tus constancias y paz y salvos, revisa tus citas o radica solicitudes PQRSF.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'recaudos_pagos', 'label' => 'Mis Pagos', 'url' => self::safeRoute('backoffice.payment.index'), 'icon' => 'payment', 'primary' => true],
                    ['mod' => 'juridica_constancias', 'label' => 'Mis Constancias', 'url' => self::safeRoute('backoffice.juridica.constancias.index'), 'icon' => 'verified_user'],
                    ['mod' => 'crm_pqrsf', 'label' => 'Mis PQRSF', 'url' => self::safeRoute('backoffice.pqrsf.index'), 'icon' => 'headset_mic'],
                    ['mod' => 'notificaciones_propias', 'label' => 'Mi Perfil', 'url' => self::safeRoute('backoffice.user.profile'), 'icon' => 'person'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Mis Pagos Registrados', 'value' => number_format($myPayments), 'sub' => $period['label'], 'icon' => 'payment', 'color' => '#0284c7', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.payment.index')],
                ['label' => 'Mis Constancias / Paz y Salvos', 'value' => number_format($myCerts), 'sub' => 'Buen arrendatario, paz y salvo y mudanza', 'icon' => 'verified_user', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.juridica.constancias.index')],
                ['label' => 'Mis Solicitudes PQRSF', 'value' => number_format($myPqrsf), 'sub' => 'Seguimiento en línea', 'icon' => 'headset_mic', 'color' => '#0f766e', 'bg' => '#ccfbf1', 'url' => self::safeRoute('backoffice.pqrsf.index')],
                ['label' => 'Mis Notificaciones', 'value' => number_format($unread), 'sub' => 'Comunicados pendientes de leer', 'icon' => 'inbox', 'color' => '#d97706', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.notification.inbox')],
            ],
            'tables' => [],
            'quick_modules' => [
                ['title' => 'Pagos en Línea (Sitio Público)', 'desc' => 'PSE, Nequi, Daviplata, Wompi y cuentas oficiales.', 'icon' => 'credit_card', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => url('/pagos'), 'target' => '_blank'],
                ['title' => 'Verificar Constancia por QR', 'desc' => 'Valida la autenticidad de cualquier paz y salvo.', 'icon' => 'qr_code_2', 'color' => '#0284c7', 'bg' => '#e0f2fe', 'url' => self::safeRoute('frontoffice.constancias.verificar'), 'target' => '_blank'],
                ['title' => 'Academia de Cursos CMI', 'desc' => 'Capacitaciones inmobiliarias certificadas.', 'icon' => 'school', 'color' => '#7c3aed', 'bg' => '#ede9fe', 'url' => self::safeRoute('frontoffice.cursos.index'), 'target' => '_blank'],
                ['title' => 'Cambiar mi Contraseña', 'desc' => 'Mantén segura tu cuenta personal.', 'icon' => 'lock_open', 'color' => '#334155', 'bg' => '#f1f5f9', 'url' => self::safeRoute('backoffice.user.profile_edit_password')],
            ],
        ];
    }

    // ==================== 12. REFERENTE / ALIADO COMERCIAL ====================

    protected static function buildReferenteDashboard(User $user, array $period): array
    {
        $uid = (int) $user->id;
        $usersMap = self::loadUsersCompactMap();
        $referredRows = [];
        $activeProps = 0;

        if (self::isDbAvailable() && self::hasTable('properties')) {
            try {
                $props = Property::with(['category', 'status', 'city'])->where('active', 'Si')->orderByDesc('id')->get();
                $activeProps = $props->count();
                foreach ($props as $p) {
                    $refIds = self::extractIdList($p->referer_id ?? null, $p->referers_ids ?? null);
                    if (in_array($uid, $refIds, true)) {
                        $agentIds = self::extractPropertyAgentIds($p);
                        $agentName = self::formatResponsibleAgents($agentIds, (int) ($p->creator_id ?? 0), $usersMap);
                        $referredRows[] = [
                            'col1' => (string) ($p->code ?: ('INM-' . $p->id)),
                            'col2' => Str::limit(trim((optional($p->category)->name ?: 'Inmueble') . ' · ' . (optional($p->city)->city_name ?: '')), 38),
                            'col3' => method_exists($p, 'formattedPriceSummary') ? $p->formattedPriceSummary('auto') : '—',
                            'col4' => 'Agente: ' . $agentName,
                            'url' => self::safeRoute('backoffice.property.show', $p),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        }

        $servicesCount = self::safeCount('services');
        $myAppts = self::safeCount('cmi_appointments', function ($q) use ($uid, $period) {
            $q->where('created_by', $uid);
            self::applyPeriod($q, 'cmi_appointments', $period, self::hasColumn('cmi_appointments', 'appointment_date') ? 'appointment_date' : 'created_at');
        });

        return [
            'show_appointments' => true,
            'appointments_private' => true,
            'privacy_notice' => 'Portal Aliado/Referente: visualizas los inmuebles que has referido (con el Agente a cargo) y los catálogos públicos 3D para compartir.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #1e293b 0%, #475569 55%, #15803d 100%)',
                'badge' => 'Aliado / Referente Comercial',
                'subtitle' => 'Consulta tus inmuebles referidos, el agente asignado a cada uno, comparte revistas 3D y coordina visitas.',
                'actions' => self::filterActions($user, [
                    ['mod' => 'inmuebles', 'label' => 'Portafolio de Inmuebles', 'url' => self::safeRoute('backoffice.property.index'), 'icon' => 'location_city', 'primary' => true],
                    ['mod' => 'agenda', 'label' => 'Mis Citas', 'url' => self::safeRoute('backoffice.agenda.index'), 'icon' => 'event'],
                    ['mod' => 'servicios_enseres', 'label' => 'Servicios', 'url' => self::safeRoute('backoffice.service.index'), 'icon' => 'star'],
                ]),
            ],
            'kpis' => [
                ['label' => 'Mis Inmuebles Referidos', 'value' => number_format(count($referredRows)), 'sub' => 'Con agente comercial asignado', 'icon' => 'handshake', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.property.index')],
                ['label' => 'Portafolio Disponible', 'value' => number_format($activeProps), 'sub' => 'Inmuebles activos para referir', 'icon' => 'location_city', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.property.index')],
                ['label' => 'Mis Citas Coordinadas', 'value' => number_format($myAppts), 'sub' => $period['label'], 'icon' => 'event', 'color' => '#6d28d9', 'bg' => '#ede9fe', 'url' => self::safeRoute('backoffice.agenda.index')],
                ['label' => 'Servicios Profesionales', 'value' => number_format($servicesCount), 'sub' => 'Avalúos, jurídica, seguros y obras', 'icon' => 'star', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.service.index')],
            ],
            'tables' => [
                [
                    'title' => 'Mis Inmuebles Referidos y Agente a Cargo',
                    'subtitle' => 'Seguimiento a propiedades referidas por ti',
                    'icon' => 'handshake',
                    'color' => '#15803d',
                    'bg' => '#dcfce7',
                    'headers' => ['Código', 'Inmueble / Ciudad', 'Precio', 'Agente a Cargo'],
                    'rows' => array_slice($referredRows, 0, 8),
                    'empty' => 'Aún no registras inmuebles referidos directamente.',
                    'more_url' => self::safeRoute('backoffice.property.index'),
                    'more_label' => 'Explorar portafolio →',
                ],
            ],
            'quick_modules' => [
                ['title' => 'Revista 3D · Arriendos', 'desc' => 'Comparte el catálogo de arriendos.', 'icon' => 'vpn_key', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('frontoffice.catalogo.arriendos'), 'target' => '_blank'],
                ['title' => 'Revista 3D · Ventas', 'desc' => 'Comparte el catálogo de ventas.', 'icon' => 'home', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('frontoffice.catalogo.ventas'), 'target' => '_blank'],
                ['title' => 'Catálogo 3D · Servicios', 'desc' => 'Presentación oficial de servicios.', 'icon' => 'star', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('frontoffice.catalogo.servicios'), 'target' => '_blank'],
                ['title' => 'Catálogo 3D · Entidades', 'desc' => 'Notarías, curadurías y entidades de Colombia.', 'icon' => 'account_balance', 'color' => '#4338ca', 'bg' => '#e0e7ff', 'url' => self::safeRoute('frontoffice.catalogo.entidades'), 'target' => '_blank'],
            ],
        ];
    }

    // ==================== 13. VISITANTE / SUSCRIPTOR ====================

    protected static function buildVisitanteDashboard(User $user): array
    {
        $unread = SystemNotification::unreadCountForUser($user);

        return [
            'show_appointments' => false,
            'privacy_notice' => 'Cuenta Personal: acceso privado únicamente a tu perfil, tus comunicados personales y los recursos públicos de Consulta Mis Inmuebles.',
            'hero' => [
                'gradient' => 'linear-gradient(135deg, #1e293b 0%, #334155 55%, #166534 100%)',
                'badge' => 'Mi Cuenta · Consulta Mis Inmuebles',
                'subtitle' => 'Bienvenido a tu espacio personal. Gestiona tu perfil, revisa tus comunicados y explora nuestros catálogos y academia.',
                'actions' => [
                    ['label' => 'Mi Perfil', 'url' => self::safeRoute('backoffice.user.profile'), 'icon' => 'person', 'primary' => true],
                    ['label' => 'Mis Notificaciones', 'url' => self::safeRoute('backoffice.notification.inbox'), 'icon' => 'inbox'],
                    ['label' => 'Ver Sitio Web', 'url' => url('/'), 'icon' => 'public', 'target' => '_blank'],
                ],
            ],
            'kpis' => [
                ['label' => 'Notificaciones sin Leer', 'value' => number_format($unread), 'sub' => 'Comunicados dirigidos a tu cuenta', 'icon' => 'inbox', 'color' => '#d97706', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.notification.inbox')],
                ['label' => 'Mi Perfil', 'value' => 'Activo', 'sub' => 'Actualiza tus datos personales', 'icon' => 'person', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.user.profile')],
                ['label' => 'Academia de Cursos', 'value' => 'Explorar', 'sub' => 'Cursos y capacitaciones certificadas', 'icon' => 'school', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('frontoffice.cursos.index')],
                ['label' => 'Catálogo Público', 'value' => 'Ver Portal', 'sub' => 'Inmuebles en venta y arriendo', 'icon' => 'public', 'color' => '#6d28d9', 'bg' => '#ede9fe', 'url' => url('/')],
            ],
            'tables' => [],
            'quick_modules' => [
                ['title' => 'Cambiar Contraseña', 'desc' => 'Actualiza tus credenciales de acceso.', 'icon' => 'lock_open', 'color' => '#334155', 'bg' => '#f1f5f9', 'url' => self::safeRoute('backoffice.user.profile_edit_password')],
                ['title' => 'Revista 3D · Arriendos', 'desc' => 'Explora inmuebles en arriendo.', 'icon' => 'vpn_key', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('frontoffice.catalogo.arriendos'), 'target' => '_blank'],
                ['title' => 'Revista 3D · Ventas', 'desc' => 'Explora inmuebles en venta.', 'icon' => 'home', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('frontoffice.catalogo.ventas'), 'target' => '_blank'],
                ['title' => 'Manual Operativo 3D', 'desc' => 'Guía interactiva de la plataforma.', 'icon' => 'import_contacts', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('frontoffice.manual.ingresar-inmueble'), 'target' => '_blank'],
            ],
        ];
    }

    // ==================== DIAGNÓSTICOS DE SISTEMAS (EXCLUSIVO TI / ADMIN / GERENTE) ====================

    protected static function collectSystemDiagnostics(): array
    {
        $alerts = self::isDbAvailable() ? SystemNotification::recentSystemErrors(8) : collect();
        $logErrors = self::tailLaravelLogErrors(6);

        $openTickets = self::safeCount('sys_tickets', function ($q) {
            if (self::hasColumn('sys_tickets', 'status')) {
                $q->whereNotIn('status', ['cerrado', 'resuelto', 'cancelado']);
            }
        });

        $diskPct = null;
        try {
            $total = @disk_total_space(base_path());
            $free = @disk_free_space(base_path());
            if ($total && $total > 0 && $free !== false) {
                $diskPct = round((($total - $free) / $total) * 100, 1);
            }
        } catch (\Throwable $e) {}

        return [
            'alerts' => $alerts,
            'log_errors' => $logErrors,
            'health' => [
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
                'disk_used_pct' => $diskPct,
                'open_tickets' => $openTickets,
                'assets_count' => self::safeCount('sys_assets'),
                'variables_count' => self::safeCount('sys_dynamic_variables'),
                'audit_count' => self::safeCount('sys_audit_logs'),
            ],
        ];
    }

    protected static function collectExecutiveRadar(array $period): array
    {
        return [
            ['label' => 'Contabilidad PUC', 'value' => number_format(self::safeCount('acc_journal_entries', fn($q) => self::applyPeriod($q, 'acc_journal_entries', $period))), 'sub' => self::safeCount('acc_vouchers', fn($q) => self::applyPeriod($q, 'acc_vouchers', $period)) . ' facturas CxC/CxP', 'icon' => 'account_balance_wallet', 'color' => '#0369a1', 'bg' => '#e0f2fe', 'url' => self::safeRoute('backoffice.contabilidad.index')],
            ['label' => 'Jurídica y Contratos', 'value' => number_format(self::safeCount('legal_contracts', fn($q) => self::applyPeriod($q, 'legal_contracts', $period))), 'sub' => self::safeCount('legal_certificates', fn($q) => self::applyPeriod($q, 'legal_certificates', $period)) . ' constancias QR', 'icon' => 'gavel', 'color' => '#4338ca', 'bg' => '#e0e7ff', 'url' => self::safeRoute('backoffice.juridica.contrataciones.index')],
            ['label' => 'Nómina 2026', 'value' => number_format(self::safeCount('hr_payrolls', fn($q) => self::applyPeriod($q, 'hr_payrolls', $period))), 'sub' => self::safeCount('hr_contracts') . ' contratos Ley 2466', 'icon' => 'payments', 'color' => '#b45309', 'bg' => '#fef3c7', 'url' => self::safeRoute('backoffice.rrhh.index')],
            ['label' => 'Novedades Inmuebles', 'value' => number_format(self::safeCount('property_novelties', fn($q) => self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at'))), 'sub' => $period['label'], 'icon' => 'assignment_late', 'color' => '#dc2626', 'bg' => '#fee2e2', 'url' => self::safeRoute('backoffice.novedades.index')],
            ['label' => 'Academia CMI', 'value' => number_format(self::safeCount('courses')), 'sub' => self::safeCount('course_enrollments', fn($q) => self::applyPeriod($q, 'course_enrollments', $period)) . ' inscritos', 'icon' => 'school', 'color' => '#15803d', 'bg' => '#dcfce7', 'url' => self::safeRoute('backoffice.cursos.index')],
            ['label' => 'Seguridad y TI', 'value' => number_format(self::safeCount('roles')), 'sub' => 'Roles · Matriz RBAC', 'icon' => 'admin_panel_settings', 'color' => '#0f172a', 'bg' => '#e2e8f0', 'url' => self::safeRoute('backoffice.sistemas.access_matrix')],
        ];
    }

    protected static function tailLaravelLogErrors(int $limit = 6): array
    {
        $logPath = storage_path('logs/laravel.log');
        if (!is_file($logPath) || !is_readable($logPath)) {
            return [];
        }
        try {
            $size = filesize($logPath);
            $readBytes = min($size, 65536);
            $fp = fopen($logPath, 'rb');
            if (!$fp) return [];
            if ($size > $readBytes) {
                fseek($fp, -$readBytes, SEEK_END);
            }
            $chunk = fread($fp, $readBytes);
            fclose($fp);

            $lines = preg_split('/\r\n|\r|\n/', (string) $chunk);
            $found = [];
            for ($i = count($lines) - 1; $i >= 0 && count($found) < $limit; $i--) {
                $line = trim($lines[$i]);
                if (preg_match('/^\[(\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2})\]\s+[^.]+\.(ERROR|CRITICAL|ALERT|EMERGENCY):\s*(.+)$/i', $line, $m)) {
                    $found[] = [
                        'time' => $m[1],
                        'level' => strtoupper($m[2]),
                        'message' => Str::limit($m[3], 150),
                    ];
                }
            }
            return $found;
        } catch (\Throwable $e) {
            return [];
        }
    }

    // ==================== HELPERS DE PRIVACIDAD, PERÍODO Y BD SEGURA ====================

    public static function extractPropertyAgentIds($property): array
    {
        return self::extractIdList($property->agent_id ?? null, $property->agents_ids ?? null);
    }

    protected static function extractIdList($scalarId, $jsonIds): array
    {
        $ids = [];
        if (is_numeric($scalarId) && (int) $scalarId > 0) {
            $ids[] = (int) $scalarId;
        }
        if (is_array($jsonIds)) {
            foreach ($jsonIds as $v) {
                if (is_numeric($v) && (int) $v > 0) {
                    $ids[] = (int) $v;
                }
            }
        } elseif (is_string($jsonIds) && trim($jsonIds) !== '') {
            $decoded = json_decode($jsonIds, true);
            if (is_array($decoded)) {
                foreach ($decoded as $v) {
                    if (is_numeric($v) && (int) $v > 0) {
                        $ids[] = (int) $v;
                    }
                }
            } elseif (preg_match_all('/\d+/', $jsonIds, $m)) {
                foreach ($m[0] as $v) {
                    if ((int) $v > 0) {
                        $ids[] = (int) $v;
                    }
                }
            }
        }
        return array_values(array_unique($ids));
    }

    protected static function loadUsersCompactMap(): array
    {
        if (!self::isDbAvailable() || !self::hasTable('users')) {
            return [];
        }
        try {
            $map = [];
            foreach (DB::table('users')->get(['id', 'fullname', 'name', 'last_name', 'phone']) as $u) {
                $full = trim((string) ($u->fullname ?: trim(($u->name ?? '') . ' ' . ($u->last_name ?? '')))) ?: ('Agente #' . $u->id);
                $map[(int) $u->id] = [
                    'name' => $full,
                    'phone' => trim((string) ($u->phone ?? '')),
                ];
            }
            return $map;
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected static function formatResponsibleAgents(array $agentIds, int $creatorId, array $usersMap): string
    {
        $ids = !empty($agentIds) ? $agentIds : ($creatorId > 0 ? [$creatorId] : []);
        if (empty($ids)) {
            return 'Inmobiliaria CMI';
        }
        $names = [];
        foreach ($ids as $aid) {
            if (isset($usersMap[$aid])) {
                $lbl = $usersMap[$aid]['name'];
                if (!empty($usersMap[$aid]['phone']) && count($ids) === 1) {
                    $lbl .= ' (' . $usersMap[$aid]['phone'] . ')';
                }
                $names[] = $lbl;
            }
        }
        return !empty($names) ? Str::limit(implode(', ', $names), 42) : 'Inmobiliaria CMI';
    }

    protected static function countMySignatureEnvelopes(User $user, array $period): int
    {
        $uid = (int) $user->id;
        $email = trim((string) ($user->email ?? ''));
        return self::safeCount('signature_envelopes', function ($q) use ($uid, $email, $period) {
            $q->where(function ($w) use ($uid, $email) {
                if (self::hasColumn('signature_envelopes', 'created_by')) {
                    $w->where('created_by', $uid);
                }
                if (self::hasTable('signature_signers')) {
                    $w->orWhereIn('id', function ($sub) use ($uid, $email) {
                        $sub->select('envelope_id')->from('signature_signers')
                            ->where('user_id', $uid);
                        if ($email !== '') {
                            $sub->orWhere('email', $email);
                        }
                    });
                }
            });
            self::applyPeriod($q, 'signature_envelopes', $period);
        });
    }

    protected static function applyPeriod($query, string $table, array $period, string $column = 'created_at'): void
    {
        $from = $period['from'] ?? null;
        $to = $period['to'] ?? null;
        if (!$from && !$to) {
            return;
        }
        if (!self::hasColumn($table, $column)) {
            $column = self::hasColumn($table, 'created_at') ? 'created_at' : '';
        }
        if ($column === '') {
            return;
        }
        if ($from) {
            $query->where($column, '>=', $from->toDateTimeString());
        }
        if ($to) {
            $query->where($column, '<=', $to->toDateTimeString());
        }
    }

    protected static function dateInPeriod($dt, array $period): bool
    {
        $from = $period['from'] ?? null;
        $to = $period['to'] ?? null;
        if (!$from && !$to) {
            return true;
        }
        if (!$dt) {
            return false;
        }
        try {
            $c = $dt instanceof Carbon ? $dt : Carbon::parse($dt);
            if ($from && $c->lt($from)) return false;
            if ($to && $c->gt($to)) return false;
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected static function recentNoveltyRows(int $limit = 6, array $period = [], ?int $reporterUid = null, ?array $propertyIds = null, ?int $ownerUid = null): array
    {
        $rows = self::safeRows('property_novelties', function () use ($limit, $period, $reporterUid, $propertyIds, $ownerUid) {
            $q = DB::table('property_novelties')->whereNull('deleted_at');
            if ($reporterUid !== null || $propertyIds !== null || $ownerUid !== null) {
                $q->where(function ($w) use ($reporterUid, $propertyIds, $ownerUid) {
                    $applied = false;
                    if ($reporterUid !== null && self::hasColumn('property_novelties', 'reported_by_user_id')) {
                        $w->where('reported_by_user_id', $reporterUid);
                        $applied = true;
                    }
                    if ($ownerUid !== null && self::hasColumn('property_novelties', 'owner_user_id')) {
                        $applied ? $w->orWhere('owner_user_id', $ownerUid) : $w->where('owner_user_id', $ownerUid);
                        $applied = true;
                    }
                    if (!empty($propertyIds)) {
                        $applied ? $w->orWhereIn('property_id', $propertyIds) : $w->whereIn('property_id', $propertyIds);
                        $applied = true;
                    }
                    if (!$applied) {
                        $w->whereRaw('1 = 0');
                    }
                });
            }
            if (!empty($period)) {
                self::applyPeriod($q, 'property_novelties', $period, self::hasColumn('property_novelties', 'occurred_at') ? 'occurred_at' : 'created_at');
            }
            return $q->orderByDesc('id')->limit($limit)->get();
        });

        $out = [];
        foreach ($rows as $n) {
            $dateStr = !empty($n->occurred_at)
                ? Carbon::parse($n->occurred_at)->format('d/m/Y')
                : (!empty($n->created_at) ? Carbon::parse($n->created_at)->format('d/m/Y') : '—');
            $out[] = [
                'col1' => $dateStr,
                'col2' => Str::limit((string) ($n->title ?? 'Novedad'), 46),
                'col3' => ucfirst((string) ($n->priority ?? 'media')),
                'col4' => ucfirst(str_replace('_', ' ', (string) ($n->status ?? 'abierta'))),
                'url' => self::safeRoute('backoffice.novedades.show', $n->id),
            ];
        }
        return $out;
    }

    protected static function recentPqrsfRows(int $limit = 6, array $period = []): array
    {
        $rows = self::safeRows('pqrsfs', function () use ($limit, $period) {
            $q = DB::table('pqrsfs');
            if (self::hasColumn('pqrsfs', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            if (!empty($period)) {
                self::applyPeriod($q, 'pqrsfs', $period);
            }
            return $q->orderByDesc('id')->limit($limit)->get();
        });
        $out = [];
        foreach ($rows as $p) {
            $out[] = [
                'col1' => $p->radicado ?? $p->code ?? ('PQ-' . $p->id),
                'col2' => Str::limit((string) (($p->name ?? $p->full_name ?? '') . ' · ' . ($p->subject ?? $p->asunto ?? 'Solicitud')), 46),
                'col3' => ucfirst((string) ($p->type ?? $p->tipo ?? 'PQRSF')),
                'col4' => ucfirst((string) ($p->status ?? $p->estado ?? 'pendiente')),
                'url' => self::safeRoute('backoffice.pqrsf.index'),
            ];
        }
        return $out;
    }

    public static function isDbAvailable(): bool
    {
        if (self::$dbUpCache !== null) {
            return self::$dbUpCache;
        }
        try {
            DB::connection()->getPdo();
            self::$dbUpCache = true;
        } catch (\Throwable $e) {
            self::$dbUpCache = false;
        }
        return self::$dbUpCache;
    }

    protected static function hasTable(string $table): bool
    {
        if (!self::isDbAvailable()) {
            return false;
        }
        if (!array_key_exists($table, self::$tableExistsCache)) {
            try {
                self::$tableExistsCache[$table] = Schema::hasTable($table);
            } catch (\Throwable $e) {
                self::$tableExistsCache[$table] = false;
            }
        }
        return self::$tableExistsCache[$table];
    }

    protected static function hasColumn(string $table, string $column): bool
    {
        if (!self::hasTable($table)) {
            return false;
        }
        $k = $table . '.' . $column;
        if (!array_key_exists($k, self::$colExistsCache)) {
            try {
                self::$colExistsCache[$k] = Schema::hasColumn($table, $column);
            } catch (\Throwable $e) {
                self::$colExistsCache[$k] = false;
            }
        }
        return self::$colExistsCache[$k];
    }

    protected static function safeCount(string $table, ?callable $modifier = null): int
    {
        if (!self::hasTable($table)) {
            return 0;
        }
        try {
            $q = DB::table($table);
            if (self::hasColumn($table, 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            if ($modifier) {
                $modifier($q);
            }
            return (int) $q->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected static function safeSum(string $table, string $column, ?callable $modifier = null): float
    {
        if (!self::hasColumn($table, $column)) {
            return 0.0;
        }
        try {
            $q = DB::table($table);
            if (self::hasColumn($table, 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            if ($modifier) {
                $modifier($q);
            }
            return (float) $q->sum($column);
        } catch (\Throwable $e) {
            return 0.0;
        }
    }

    protected static function safeRows(string $table, callable $queryFn)
    {
        if (!self::hasTable($table)) {
            return collect();
        }
        try {
            return $queryFn();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    protected static function safeRoute(string $name, $params = []): string
    {
        try {
            if (Route::has($name)) {
                return route($name, $params);
            }
        } catch (\Throwable $e) {}
        return url('/administracion');
    }

    protected static function filterActions(User $user, array $actions): array
    {
        $out = [];
        foreach ($actions as $a) {
            if (!empty($a['mod'])) {
                $act = $a['act'] ?? 'view';
                if (!AccessMatrixService::canPerformAction($user, $a['mod'], $act)) {
                    continue;
                }
            }
            $out[] = $a;
        }
        return $out;
    }

    protected static function filterQuickModules(User $user, array $items): array
    {
        $out = [];
        foreach ($items as $it) {
            if (!empty($it['mod']) && !AccessMatrixService::canAccessModule($user, $it['mod'])) {
                continue;
            }
            $out[] = $it;
        }
        return $out;
    }
}
