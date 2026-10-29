<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\Property;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    public function showResetForm(Request $request, $token = null)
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
        return view('auth.passwords.reset')->with([
            'pageConfigs' => $pageConfigs,
            'cmi' => $cmi,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
            'token' => $token,
            'email' => $request->email
        ]);
    }
}
