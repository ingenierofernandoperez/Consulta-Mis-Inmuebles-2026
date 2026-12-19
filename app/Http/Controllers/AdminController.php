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
        //$this->authorize('view', $admin);
        $user = Auth::user();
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
            'role_user.role_id',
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
            'role_user.role_id',
        )
        ->get()
        ->take(3);
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $userLogued = Auth::user();
        $activeUsers = User::where('active', 'Si')->get();
        $allUsers = User::withTrashed();
        $activeProperties = Property::where('active', 'Si')->get();
        $allProperties = Property::withTrashed();
        $activeProducts = Product::where('active', 'Si')->get();
        $allProducts = Product::withTrashed();
        $activeServices = Service::where('active', 'Si')->get();
        $allServices = Service::withTrashed();
        $activePosts = Post::where('active', 'Si')->get();
        $allPosts = Post::withTrashed();
        $activeSpecialities = Speciality::where('active', 'Si')->get();
        $allSpecialities = Speciality::withTrashed();

        // ESTADISTICAS DE INMUEBLES PARA GRAFICOS
        $totalProperties = Property::count();
        $totalActiveProperties = Property::where('active', 'Si')->count();
        $totalArriendo = Property::forRental()->count();
        $totalVenta = Property::forSale()->count();
        $totalDual = Property::forDual()->count();

        // Google Analytics Stats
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

        // Prepare GA Device data for Chart.js
        $gaDeviceLabels = [];
        $gaDeviceData = [];
        foreach ($gaDeviceCategories as $device) {
            $gaDeviceLabels[] = $device['device'];
            $gaDeviceData[] = $device['sessions'];
        }

        $visitors = $gaStats['activeUsers'] ?? 0;

        // Datos para Grafico de Dona (Por Estado)
        $statusLabels = [];
        $statusData = [];
        foreach (Status::all() as $status) {
            $count = Property::where('status_id', $status->id)->count();
            if ($count > 0) {
                $statusLabels[] = $status->name;
                $statusData[] = $count;
            }
        }

        // Datos para Grafico de Barras o Torta (Por Categoria)
        $categoryLabels = [];
        $categoryData = [];
        foreach (Category::all() as $cat) {
            $count = Property::where('category_id', $cat->id)->count();
            if ($count > 0) {
                $categoryLabels[] = $cat->name;
                $categoryData[] = $count;
            }
        }

        // Notificaciones del sistema para el Dashboard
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
            $dashboardNotifications = SystemNotification::forUserDashboard($user, 8);
            $unreadNotificationsCount = SystemNotification::unreadCountForUser($user);

            if ($user->has_any_role([config('app.administrador_role'), config('app.secretario_role')])) {
                $totalNotif = SystemNotification::count();
                $activeNotif = SystemNotification::published()->count();
                $deliveriesNotif = SystemNotificationRecipient::whereHas('notification')->count();
                $readNotif = SystemNotificationRecipient::whereHas('notification')->where('is_read', true)->count();
                $notificationAdminStats = [
                    'total' => $totalNotif,
                    'active' => $activeNotif,
                    'deliveries' => $deliveriesNotif,
                    'read' => $readNotif,
                    'read_rate' => $deliveriesNotif > 0 ? round(($readNotif / $deliveriesNotif) * 100, 1) : 0,
                ];
            }
        }

        $dashboardUsers = $user->visible_users();
        if ($dashboardUsers instanceof \Illuminate\Database\Eloquent\Collection) {
            $dashboardUsers->loadMissing(['country', 'state', 'city', 'neighborhood']);
        }

        return view('theme.backoffice.pages.administracion.show', [
            'visitors' => $visitors,
            'user' => $user,
            'recentAgents' => $recentAgents,
            'cmi' => $cmi,
            'userLogued' => $userLogued,
            'users' => $dashboardUsers,
            'categories' => Category::all(),
            'agencies' => Agency::all(),
            'countries' => Country::all(),
            'states' => State::all(),
            'cities' => City::all(),
            'genders' => Gender::all(),
            'properties' => Property::withTrashed()
                ->with(['status', 'category', 'stratum', 'zone', 'country', 'state', 'city', 'neighborhood'])
                ->orderBy('created_at', 'DESC')
                ->get(),
            'type_documents' => TypeDocument::all(),
            'type_peoples' => TypePeople::all(),
            'services' => Service::all(),
            'activeUsers' => $activeUsers,
            'allUsers' => $allUsers,
            'activeProperties' => $activeProperties,
            'allProperties' => $allProperties,
            'activeProducts' => $activeProducts,
            'allProducts' => $allProducts,
            'activeServices' => $activeServices,
            'allServices' => $allServices,
            'activePosts' => $activePosts,
            'allPosts' => $allPosts,
            'activeSpecialities' => $activeSpecialities,
            'allSpecialities' => $allSpecialities,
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
}
