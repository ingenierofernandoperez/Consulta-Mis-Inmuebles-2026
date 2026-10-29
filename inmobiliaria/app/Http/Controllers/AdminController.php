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
use App\Models\Speciality;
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
        $userLogued = User::where('active', 'Si')
        ->orWhere('id', Auth::user()->id)
        ->first();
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
        return view('theme.backoffice.pages.administracion.show', [
            'user' => $user,
            'recentAgents' => $recentAgents,
            'cmi' => $cmi,
            'userLogued' => $userLogued,
            'users' => $user->visible_users(),
            'categories' => Category::all(),
            'agencies' => Agency::all(),
            'countries' => Country::all(),
            'states' => State::all(),
            'cities' => City::all(),
            'genders' => Gender::all(),
            'properties' => Property::withTrashed()->orderBy('created_at', 'DESC')->get(),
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
        ]);
    }
}
