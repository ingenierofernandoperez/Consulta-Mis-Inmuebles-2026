<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserRegistered;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Inicio de sesión y registro con proveedores externos (Google, etc.).
 * Para agregar otro proveedor: añadirlo a $providers y configurar config/services.php.
 */
class SocialAuthController extends Controller
{
    /** Proveedores habilitados. */
    protected $providers = ['google'];

    /** Rol asignado a quien se registra por primera vez con un proveedor externo. */
    protected $defaultRole = 'interesado';

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Redirige al usuario a la pantalla de autorización del proveedor.
     */
    public function redirect(string $provider)
    {
        $this->ensureProviderIsAllowed($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Recibe la respuesta del proveedor, crea o vincula la cuenta e inicia sesión.
     */
    public function callback(string $provider)
    {
        $this->ensureProviderIsAllowed($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            Log::warning("Social login [{$provider}] falló: " . $e->getMessage());
            return redirect()->route('login')
                ->withErrors(['email' => 'No fue posible iniciar sesión con ' . ucfirst($provider) . '. Intenta de nuevo.']);
        }

        $email = Str::lower(trim((string) $socialUser->getEmail()));
        if ($email === '') {
            return redirect()->route('login')
                ->withErrors(['email' => 'Tu cuenta de ' . ucfirst($provider) . ' no tiene un correo disponible.']);
        }

        // 1) Buscar por proveedor, 2) por correo (incluye eliminados para no duplicar el email único).
        $user = User::withTrashed()
            ->where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first()
            ?? User::withTrashed()->where('email', $email)->first();

        if ($user && ($user->trashed() || $user->active === 'No')) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Tu cuenta está inactiva. Comunícate con nosotros para reactivarla.']);
        }

        if ($user) {
            $this->linkExistingUser($user, $provider, $socialUser);
        } else {
            $user = $this->createUser($provider, $socialUser, $email);
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Vincula un usuario existente (registrado con correo/contraseña) con el proveedor.
     */
    protected function linkExistingUser(User $user, string $provider, $socialUser): void
    {
        if (!$user->provider_id) {
            $user->provider = $provider;
            $user->provider_id = $socialUser->getId();
        }
        // El proveedor ya verificó el correo.
        if (!$user->email_verified_at) {
            $user->email_verified_at = now();
        }
        $user->online = 1;
        $user->save();
    }

    /**
     * Crea un usuario nuevo replicando el flujo de RegisterController::create().
     */
    protected function createUser(string $provider, $socialUser, string $email): User
    {
        $raw = $socialUser->user ?? [];
        $name = trim($raw['given_name'] ?? '') ?: (Str::before((string) $socialUser->getName(), ' ') ?: Str::before($email, '@'));
        $lastName = trim($raw['family_name'] ?? '') ?: trim(Str::after((string) $socialUser->getName(), ' '));
        if ($lastName === '' || $lastName === $name) {
            $lastName = '-';
        }
        $name = Str::limit($name, 60, '');
        $lastName = Str::limit($lastName, 60, '');

        return DB::transaction(function () use ($provider, $socialUser, $email, $name, $lastName) {
            $code = User::withTrashed()->orderBy('code', 'DESC')->value('code');

            $user = User::create([
                'name' => $name,
                'last_name' => $lastName,
                'fullname' => trim($name . ' ' . ($lastName === '-' ? '' : $lastName)),
                'slug' => Str::slug($name . ' ' . $lastName, '-'),
                'code' => $code + 1,
                'email' => $email,
                'phone' => null,
                'gender_id' => '3',
                'country_id' => '170',
                'active' => 'Si',
                'online' => '1',
                // Contraseña aleatoria: el usuario puede definir una con "¿Olvidaste tu contraseña?".
                'password' => Hash::make(Str::random(40)),
            ]);

            $user->provider = $provider;
            $user->provider_id = $socialUser->getId();
            $user->email_verified_at = now();
            $user->save();

            $role = Role::where('slug', $this->defaultRole)->first();
            if ($role) {
                $user->roles()->attach($role);
                $user->permissions()->sync($role->permissions);
            } else {
                Log::error("Social login: no existe el rol '{$this->defaultRole}'.");
            }

            event(new UserRegistered('consultamisinmuebles@gmail.com'));

            return $user;
        });
    }

    protected function ensureProviderIsAllowed(string $provider): void
    {
        abort_unless(in_array($provider, $this->providers, true), 404);
    }
}
