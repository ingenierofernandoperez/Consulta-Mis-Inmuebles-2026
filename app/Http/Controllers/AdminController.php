<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use App\Models\Agency;
use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Gender;
use App\Models\Post;
use App\Models\Product;
use App\Models\Property;
use App\Models\Service;
use App\Models\Status;
use App\Models\Speciality;
use App\Models\SystemNotification;
use App\Models\SystemNotificationRecipient;
use App\Models\TypeDocument;
use App\Models\TypePeople;
use App\Models\User;
use Carbon\Carbon;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use \Milon\Barcode\DNS1D;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Spatie\Analytics\Analytics as AnalyticsAnalytics;

class AdminController extends Controller
{
    public function __construct()
	{
        $this->middleware('auth');
	}

    public function show(Request $request, Admin $admin, User $user)
    {
        $user = Auth::user();
        $userLogued = $user;
        $cmi = Agency::where('active', 'Si')
            ->orWhere('id', 1)
            ->first();

        // Dashboard específico según el rol activo (o simulado en Modo Prueba RBAC) y período seleccionado
        $roleDashboard = \App\Services\RoleDashboardService::build($user, $request);
        $isExecutive = ($roleDashboard['dashboard_mode'] ?? '') === 'executive';
        $needsGa4 = !empty($roleDashboard['show_ga4']);
        $needsPropertyCharts = !empty($roleDashboard['show_property_charts']);
        $canViewSystemErrors = !empty($roleDashboard['can_view_system_errors']);

        // KPIs base de inmuebles (livianos)
        $totalProperties = Property::count();
        $totalActiveProperties = Property::where('active', 'Si')->count();
        $totalArriendo = Property::forRental()->count();
        $totalVenta = Property::forSale()->count();
        $totalDual = Property::forDual()->count();

        // Datos pesados solo cuando el dashboard del rol los necesita
        $recentAgents = collect();
        $dashboardUsers = collect();
        $propertiesList = collect();
        $activeUsers = collect();
        $activeProperties = collect();
        $activeProducts = collect();
        $activeServices = collect();
        $activePosts = collect();
        $activeSpecialities = collect();

        if ($isExecutive) {
            $recentAgents = User::select(
                'users.id',
                'users.code',
                'users.name',
                'users.last_name',
                'users.fullname',
                'users.slug',
                'users.email',
                'users.phone',
                'users.photo',
                'users.active',
                'users.created_at',
                'role_user.role_id'
            )
            ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
            ->leftJoin('roles', 'role_user.id', '=', 'roles.id')
            ->where('users.active', '=', 'Si')
            ->orWhere('role_user.role_id', '=', '3')
            ->orderBy('users.created_at', 'DESC')
            ->groupBy(
                'users.id',
                'users.code',
                'users.name',
                'users.last_name',
                'users.fullname',
                'users.slug',
                'users.email',
                'users.phone',
                'users.photo',
                'users.active',
                'users.created_at',
                'role_user.role_id'
            )
            ->get()
            ->take(3);

            $activeUsers = User::where('active', 'Si')->get(['id']);
            $activeProperties = Property::where('active', 'Si')->get(['id']);
            $activeProducts = Product::where('active', 'Si')->get(['id']);
            $activeServices = Service::where('active', 'Si')->get(['id']);
            $activePosts = Post::where('active', 'Si')->get(['id']);
            $activeSpecialities = Speciality::where('active', 'Si')->get(['id']);

            $dashboardUsers = $user->visible_users();
            if ($dashboardUsers instanceof \Illuminate\Database\Eloquent\Collection) {
                $dashboardUsers->loadMissing(['country', 'state', 'city', 'neighborhood']);
            }

            $propertiesList = Property::withTrashed()
                ->with(['status', 'category', 'stratum', 'zone', 'country', 'state', 'city', 'neighborhood'])
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        // Google Analytics 4 (solo para Dirección/Gerencia/Admin y Marketing)
        $gaStats = [];
        $gaTopPages = [];
        $gaTopCountries = [];
        $gaTrafficSources = [];
        $gaDeviceLabels = [];
        $gaDeviceData = [];
        $visitors = 0;

        if ($needsGa4) {
            try {
                $gaStats = \Cache::remember('admin_ga_stats', 43200, function () {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    return $gaService->getDashboardStats();
                });

                $gaTopPages = \Cache::remember('admin_ga_top_pages', 43200, function () {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    return $gaService->getTopPages(1000);
                });

                $gaTopCountries = \Cache::remember('admin_ga_top_countries', 43200, function () {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    return $gaService->getTopCountries(5);
                });

                $gaTrafficSources = \Cache::remember('admin_ga_traffic_sources', 43200, function () {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    return $gaService->getTrafficSources(5);
                });

                $gaDeviceCategories = \Cache::remember('admin_ga_device_categories', 43200, function () {
                    $gaService = new \App\Services\GoogleAnalyticsService();
                    return $gaService->getDeviceCategories();
                });

                foreach ($gaDeviceCategories as $device) {
                    $gaDeviceLabels[] = $device['device'];
                    $gaDeviceData[] = $device['sessions'];
                }
                $visitors = $gaStats['activeUsers'] ?? 0;
            } catch (\Throwable $e) {
            }
        }

        // Gráficas de Inmuebles (para Dirección/Gerencia/Admin y Agente)
        $statusLabels = [];
        $statusData = [];
        $categoryLabels = [];
        $categoryData = [];

        if ($needsPropertyCharts) {
            foreach (Status::all() as $status) {
                $count = Property::where('status_id', $status->id)->count();
                if ($count > 0) {
                    $statusLabels[] = $status->name;
                    $statusData[] = $count;
                }
            }
            foreach (Category::all() as $cat) {
                $count = Property::where('category_id', $cat->id)->count();
                if ($count > 0) {
                    $categoryLabels[] = $cat->name;
                    $categoryData[] = $count;
                }
            }
        }

        // Notificaciones del sistema para el Dashboard (comunicados; los errores técnicos TI van en su panel exclusivo)
        $dashboardNotifications = collect();
        $unreadNotificationsCount = 0;
        $notificationAdminStats = [
            'total' => 0,
            'active' => 0,
            'deliveries' => 0,
            'read' => 0,
            'read_rate' => 0,
        ];

        if (SystemNotification::tablesReady()) {
            SystemNotification::syncForUser($user);
            // Excluir alertas técnicas de errores de la bandeja de comunicados generales
            // (los roles TI/Admin/Gerente las ven organizadas en el Monitor de Errores de Sistemas; los demás roles NUNCA las ven)
            $dashboardNotifications = SystemNotification::forUserDashboard($user, 8, true);
            $unreadNotificationsCount = SystemNotification::unreadCountForUser($user);

            if (\App\Services\AccessMatrixService::canPerformAction($user, 'crm_pqrsf', 'create')) {
                $baseNotifQ = SystemNotification::query();
                if (!$canViewSystemErrors) {
                    $baseNotifQ->excludingSystemErrors();
                }
                $totalNotif = (clone $baseNotifQ)->count();
                $activeNotif = (clone $baseNotifQ)->published()->count();
                $deliveriesNotif = SystemNotificationRecipient::whereHas('notification', function ($q) use ($canViewSystemErrors) {
                    if (!$canViewSystemErrors) {
                        $q->excludingSystemErrors();
                    }
                })->count();
                $readNotif = SystemNotificationRecipient::where('is_read', true)->whereHas('notification', function ($q) use ($canViewSystemErrors) {
                    if (!$canViewSystemErrors) {
                        $q->excludingSystemErrors();
                    }
                })->count();
                $notificationAdminStats = [
                    'total' => $totalNotif,
                    'active' => $activeNotif,
                    'deliveries' => $deliveriesNotif,
                    'read' => $readNotif,
                    'read_rate' => $deliveriesNotif > 0 ? round(($readNotif / $deliveriesNotif) * 100, 1) : 0,
                ];
            }
        }

        return view('theme.backoffice.pages.administracion.show', [
            'roleDashboard' => $roleDashboard,
            'visitors' => $visitors,
            'user' => $user,
            'recentAgents' => $recentAgents,
            'cmi' => $cmi,
            'userLogued' => $userLogued,
            'users' => $dashboardUsers,
            'properties' => $propertiesList,
            'activeUsers' => $activeUsers,
            'activeProperties' => $activeProperties,
            'activeProducts' => $activeProducts,
            'activeServices' => $activeServices,
            'activePosts' => $activePosts,
            'activeSpecialities' => $activeSpecialities,
            'totalProperties' => $totalProperties,
            'totalActiveProperties' => $totalActiveProperties,
            'totalArriendo' => $totalArriendo,
            'totalVenta' => $totalVenta,
            'totalDual' => $totalDual,
            'statusLabels' => json_encode($statusLabels),
            'statusData' => json_encode($statusData),
            'categoryLabels' => json_encode($categoryLabels),
            'categoryData' => json_encode($categoryData),
            'gaStats' => $gaStats,
            'gaTopPages' => $gaTopPages,
            'gaTopCountries' => $gaTopCountries,
            'gaTrafficSources' => $gaTrafficSources,
            'gaDeviceLabels' => json_encode($gaDeviceLabels),
            'gaDeviceData' => json_encode($gaDeviceData),
            'dashboardNotifications' => $dashboardNotifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'notificationAdminStats' => $notificationAdminStats,
        ]);
    }

    /**
     * Exporta en CSV (compatible con Excel) el Reporte Gerencial de Gestión por Usuario y Período.
     * Exclusivo para Gerente y Administrador.
     */
    public function exportManagementReportCsv(Request $request)
    {
        $user = Auth::user();
        if (!\App\Services\AccessMatrixService::isFullAccess($user)) {
            abort(403, 'Solo Gerente y Administrador pueden exportar el reporte gerencial consolidado.');
        }

        $period = \App\Services\RoleDashboardService::resolvePeriod($request);
        $filterUserId = $request->filled('filter_user_id') ? (int) $request->input('filter_user_id') : null;
        $report = \App\Services\RoleDashboardService::collectExecutiveManagementReport($period, $filterUserId);

        $filename = 'reporte_gestion_cmi_' . ($period['key'] ?? 'todo') . '_' . date('Ymd_Hi') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream(function () use ($report) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 para tildes en Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['REPORTE GERENCIAL DE GESTION POR USUARIO - CONSULTA MIS INMUEBLES S.A.S.']);
            fputcsv($out, ['Periodo:', $report['period_label'] ?? 'Historico completo', 'Generado:', now()->format('d/m/Y H:i')]);
            fputcsv($out, []);
            fputcsv($out, [
                'Usuario',
                'Correo',
                'Rol',
                'Inmuebles',
                'Visitas y Citas',
                'Contratos',
                'Constancias QR',
                'Novedades',
                'Contab. y Nomina',
                'Otras Gestiones',
                'Total Gestiones',
            ]);
            foreach (($report['rows'] ?? []) as $row) {
                fputcsv($out, [
                    $row['name'],
                    $row['email'],
                    $row['role'],
                    $row['properties'],
                    $row['appointments'],
                    $row['contracts'],
                    $row['certificates'],
                    $row['novelties'],
                    $row['finance_hr'],
                    $row['other_ops'],
                    $row['total'],
                ]);
            }
            $t = $report['totals'] ?? [];
            fputcsv($out, []);
            fputcsv($out, [
                'TOTAL CONSOLIDADO',
                '',
                ($t['active_contributors'] ?? 0) . ' colaborador(es)',
                $t['properties'] ?? 0,
                $t['appointments'] ?? 0,
                $t['contracts'] ?? 0,
                $t['certificates'] ?? 0,
                $t['novelties'] ?? 0,
                $t['finance_hr'] ?? 0,
                $t['other_ops'] ?? 0,
                $t['grand_total'] ?? 0,
            ]);
            fclose($out);
        }, 200, $headers);
    }
}
