<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\Property;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
    // protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    // Login
    public function showLoginForm()
    {
        $pageConfigs = ['bodyCustomClass' => 'login-bg', 'isCustomizer' => false];
        $cmi = Agency::where('active', 'Si')
        ->orWhere('id', 1)
        ->first();
        $recentProperties = Property::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        $recentPosts = Post::where('active', 'Si')
        ->orderBy('created_at', 'DESC')
        ->orderBy(DB::raw('RAND()'))
        ->get()
        ->take(3);
        return view('/auth/login', [
            'pageConfigs' => $pageConfigs,
            'cmi' => $cmi,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
        ]);
    }
/*
    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }
*/
}
