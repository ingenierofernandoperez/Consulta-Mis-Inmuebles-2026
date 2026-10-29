<?php

namespace App\Http\Controllers\Auth;

use App\Events\UserRegistered;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Models\Property;
use App\Models\Role;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    //protected $redirectTo = '/';
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'fullname' => ['nullable', 'text', 'max:255'],
            'slug' => ['nullable', 'text', 'max:255'],
            'dob' => ['nullable', 'text', 'max:10'],
            'code' => ['nullable', 'numeric'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'numeric', 'min:10'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'type_people_id' => ['nullable'],
            'type_document_id' => ['nullable'],
            'document' => ['nullable'],
            'type_direction_id' => ['nullable'],
            'complement' => ['nullable'],
            'numeral' => ['nullable'],
            'stripe' => ['nullable'],
            'neighborhood_id' => ['nullable'],
            'active' => ['nullable'],
        ]);
    }
    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $code = User::orderBy('code', 'DESC')->value('code');
        $newCode = $code+1;
        $user = User::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'fullname' => $data['name'].' '.$data['last_name'],
            'slug' => Str::slug($data['name'].' '.$data['last_name'], '-'),
            'dob' => $data['dob'],
            'code' => $newCode,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'gender_id' => '3',
            'type_people_id' => $data['type_people_id'],
            'type_document_id' => $data['type_document_id'],
            'document' => $data['document'],
            'type_direction_id' => $data['type_direction_id'],
            'complement' => $data['complement'],
            'numeral' => $data['numeral'],
            'stripe' => $data['stripe'],
            'neighborhood_id' => $data['neighborhood_id'],
            'active' => 'Si',
            'online' => '1',
            'password' => Hash::make($data['password']),
        ]);



        $visitante = config('app.visitante_role');
        $role = Role::where('slug', $visitante)->first();
        $permissions = $role->permissions;
        $user->roles()->attach($role);
        $user->permissions()->sync($permissions);
        event (new UserRegistered("consultamisinmuebles@gmail.com"));
        return $user;
    }

    // Register
    public function showRegistrationForm()
    {
        $pageConfigs = ['bodyCustomClass' => 'register-bg', 'isCustomizer' => false];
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
        return view('/auth/register', [
            'pageConfigs' => $pageConfigs,
            'cmi' => $cmi,
            'recentProperties' => $recentProperties,
            'recentPosts' => $recentPosts,
        ]);
    }
}
