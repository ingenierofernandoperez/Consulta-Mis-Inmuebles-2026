<?php
namespace App\Http\Controllers;

use App\Events\UserRegistered;
use App\Models\User;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\Entity;
use App\Models\Gender;
use App\Models\Position;
use App\Models\Role;
use App\Models\Speciality;
use App\Models\TypePeople;
use App\Models\TypeDocument;
use App\Exports\UserExport;
use App\Imports\UserImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Mail\AlertaUsuarioEliminado;
use App\Mail\AlertaUsuarioRegistrado;
use App\Mail\AlertaUsuarioRestaurado;
use App\Models\Bank;
use App\Models\Currency;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\TypeDirection;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use DataTables;
use PDF;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified'])->except(['states', 'cities']);
    }

    public function viewAny(Request $request, User $user)
    {
        //$this->authorize('view-any-user', User::class);
        return view('index', [
            $users = User::all()
        ])->with('users', $users);
    }

    public function index(Request $request, User $user)
    {
        $this->authorize('index', User::class);
        if ($request->ajax())
        {
            $auth = Auth::user();
            $users = User::withTrashed();
            if($auth->has_role(config('app.administrador_role')))
            {
                $users->select(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'users.active',
                    'users.deleted_at',
                    'cities.city_name'
                )
                ->selectRaw('GROUP_CONCAT(DISTINCT roles.name ORDER BY roles.name ASC SEPARATOR ", ") AS rol')
                ->join('countries', 'users.country_id', '=', 'countries.country_code')
                ->join('states', 'users.state_id', '=', 'states.state_code')
                ->join('cities', 'users.city_id', '=', 'cities.city_code')
                ->join('role_user', 'users.id', '=', 'role_user.user_id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->orderBy('users.active', 'DESC')
                ->orderBy('users.id', 'ASC')
                ->groupBy(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'users.active',
                    'users.deleted_at',
                    'cities.city_name'
                )
                ->get();
            }elseif($auth->has_role(config('app.secretario_role')))
            {
                $users->select(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.name',
                    'users.last_name',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'genders.name AS genero',
                    'users.created_at',
                    'users.updated_at',
                    'users.deleted_at',
                    'countries.country_name',
                    'states.state_name',
                    'cities.city_name',
                    'neighborhoods.neighborhood_name',
                    'roles.name AS rol'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->get();
            }elseif($auth->has_role(config('app.agente_role')))
            {
                $users->select(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.name',
                    'users.last_name',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'genders.name AS genero',
                    'users.created_at',
                    'users.updated_at',
                    'users.deleted_at',
                    'countries.country_name',
                    'states.state_name',
                    'cities.city_name',
                    'neighborhoods.neighborhood_name',
                    'roles.name AS rol'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->get();
            }elseif($auth->has_role(config('app.cliente_role')))
            {
                $users->select(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.name',
                    'users.last_name',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'genders.name AS genero',
                    'users.created_at',
                    'users.updated_at',
                    'users.deleted_at',
                    'countries.country_name',
                    'states.state_name',
                    'cities.city_name',
                    'neighborhoods.neighborhood_name',
                    'roles.name AS rol'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id', $auth->id)
                ->get();
            }elseif($auth->has_role(config('app.referente_role')))
            {
                $users->select(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.name',
                    'users.last_name',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'genders.name AS genero',
                    'users.created_at',
                    'users.updated_at',
                    'users.deleted_at',
                    'countries.country_name',
                    'states.state_name',
                    'cities.city_name',
                    'neighborhoods.neighborhood_name',
                    'roles.name AS rol'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id', $auth->id)
                ->get();
            }elseif($auth->has_role(config('app.propietario_role')))
            {
                $users->select(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.name',
                    'users.last_name',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'genders.name AS genero',
                    'users.created_at',
                    'users.updated_at',
                    'users.deleted_at',
                    'countries.country_name',
                    'states.state_name',
                    'cities.city_name',
                    'neighborhoods.neighborhood_name',
                    'roles.name AS rol'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id', $auth->id)
                ->get();
            }elseif($auth->has_role(config('app.visitante_role')))
            {
                $users->select(
                    'users.id',
                    'users.slug',
                    'users.code',
                    'users.photo',
                    'users.name',
                    'users.last_name',
                    'users.dob',
                    'users.fullname',
                    'users.document',
                    'users.email',
                    'users.phone',
                    'genders.name AS genero',
                    'users.created_at',
                    'users.updated_at',
                    'users.deleted_at',
                    'countries.country_name',
                    'states.state_name',
                    'cities.city_name',
                    'neighborhoods.neighborhood_name',
                    'roles.name AS rol'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id', $auth->id)
                ->get();
            }
            return DataTables::eloquent($users)
                ->addIndexColumn()
                ->addColumn('rol', function($row){
                    return $row->rol;
                })
                ->addColumn('city_name', function($row){
                    return $row->city_name;
                })
                ->addColumn('action', function($user) use ($auth) {
                    $actions = '<div class="divAcciones">';
                    $actions .= (($user->deleted_at == NULL) ? '<a href="'.route('backoffice.user.carnet', $user).'" target="_blank" data-user="'.$user.'" data-fullname="'.$user->fullname.'" data-id="'.$user->id.'" class="dt-button text-black" title="Carnet"><i class="material-icons" style="font-size: 15px;">contacts</i></a>' : '<a href="javascript:void(0);" data-fullname="'.$user->fullname.'" data-user="'.$user.'" data-id="'.$user->id.'" class="dt-button text-silver" title="No puede generar carnet"><i class="material-icons" style="font-size: 15px;">contacts</i></a>');
                    $actions .= '<a href="'.route("backoffice.user.show", $user).'" data-user="'.$user.'" data-code="'.$user->code.'" data-id="'.$user->id.'" class="dt-button text-black" title="Ver"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                    $actions .= '<a href="'.route("backoffice.user.edit", $user).'" data-user="'.$user.'" data-code="'.$user->code.'" data-id="'.$user->id.'" class="dt-button text-black" title="Editar"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                    $actions .= '<a '.(($user->deleted_at != NULL) ? 'href="'.route("backoffice.user.restore", $user->slug).'"' : 'javascript:void(0)').' data-user="'.$user.'" data-fullname="'.$user->fullname.'" data-code="'.$user->code.'" data-id="'.$user->id.'" data-slug="'.$user->slug.'" '.(($user->deleted_at == NULL) ? 'class="dt-button text-black" disabled readonly' : 'class="dt-button text-black botonRestaurar"').'>'.(($user->deleted_at != NULL) ? '<i class="material-icons" style="font-size: 15px;" title="Restaurar">restore</i>' : '<i class="material-icons" style="font-size: 15px;" title="Activo">check</i>').'</a>';
                    $actions .= '<a href="javascript:void(0)" data-fullname="'.$user->fullname.'" data-user="'.$user.'" data-id="'.$user->id.'" data-slug="'.$user->slug.'" class="dt-button text-black botonEliminar"  title="Eliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }
        return view('theme.backoffice.pages.user.index');
    }

    public function create(User $user)
    {
        $this->authorize('create', $user);
        return view('theme.backoffice.pages.user.create', [
            'roles' => Auth::user()->visible_roles(),
            'positions' => Auth::user()->visible_positions(),
            'type_documents' => TypeDocument::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_peoples' => TypePeople::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'genders' => Gender::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'countries' => Country::where('active', '=', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', '=', 'Si')
            ->orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::where('active', '=', 'Si')
            ->orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::where('active', '=', 'Si')
            ->orderBy('neighborhood_name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'banks' => Bank::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'currencies' => Currency::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'bank_accounts' => DB::table('bank_accounts')
            ->join('users', 'bank_accounts.user_id', '=', 'users.id')
            ->where('bank_accounts.user_id', '=', auth()->user()->id)
            ->where('bank_accounts.active', '=', 'Si')
            ->orderBy('bank_accounts.default_account', 'DESC')
            ->get(),
            'type_accounts_banks' => DB::table('type_accounts_banks')
            ->select('type_accounts_banks.id', 'type_accounts_banks.name')
            ->where('type_accounts_banks.active', 'Si')
            ->orderBy('type_accounts_banks.name', 'ASC')
            ->get(),
        ]);
    }

    public function store(StoreRequest $request, User $user)
    {
        $user = $user->store($request);
        if ($request->hasFile('photo'))
        {
            $photo = $request->file('photo');
            $namePhoto = $request->document.'.'.$photo->getClientOriginalExtension();
            $routeImagePhoto = 'images/users/photos/';
            $userPhoto = $photo->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 600, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $user->photo = $namePhoto;
        }
        $barcode = new BarcodeGeneratorPNG();
        $barcodecreated = $user->id.$user->slug.$user->type_document_id.$user->document.$user->gender_id.$user->dob.$user->phone;
        $image = $barcode->getBarcode($barcodecreated, $barcode::TYPE_CODE_128);
        $image = Image::make($image)->resize(null, 300, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $image->save(public_path('images/users/barcodes/'.$barcodecreated.'.png'));
        $user->barcode = $barcodecreated.'.png';
        $qrcodecreated = $user->id.$user->slug.$user->type_document_id.$user->document.$user->gender_id.$user->dob.$user->phone;
        QrCode::size(200)->format('png')->generate($qrcodecreated, public_path('images/users/qrcodes/'.$qrcodecreated.'.png'));
        $user->qrcode = $qrcodecreated.'.png';
        $user->neighborhood_id = 1;
        $user->code = Auth::user()->id+1;
        $user->fullname = trim($user->name.' '.$user->last_name);
        $user->fulladdress = trim($user->typedirection->name.' '.$user->complement.' #'.$user->numeral.'-'.$user->stripe.' '.'Barrio '.$user->neighborhood->neighborhood_name.' ('.$user->additional.')'.' en '.$user->city->city_name.', '.$user->state->state_name.' - '.$user->country->country_name);
        $user->save();
        event (new UserRegistered("consultamisinmuebles@gmail.com"));
        return redirect()->route('backoffice.user.show', $user);
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view($user->user_show($view), [
            'user' => User::withTrashed()->find($user->id),
            'countries' => Country::orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::orderBy('neighborhood_name', 'ASC')
            ->get(),
            'genders' => Gender::orderBy('name', 'ASC')
            ->get(),
            'roles' => Role::orderBy('name', 'ASC')
            ->get(),
            'positions' => Auth::user()->visible_positions(),
            'type_peoples' => TypePeople::orderBy('name', 'ASC')
            ->get(),
            'type_documents' => TypeDocument::orderBy('name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::orderBy('name', 'ASC')
            ->get(),
            'banks' => Bank::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'currencies' => Currency::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'bank_accounts' => DB::table('bank_accounts')
            ->join('users', 'bank_accounts.user_id', '=', 'users.id')
            ->where('bank_accounts.user_id', '=', auth()->user()->id)
            ->where('bank_accounts.active', '=', 'Si')
            ->orderBy('bank_accounts.default_account', 'DESC')
            ->get(),
            'type_accounts_banks' => DB::table('type_accounts_banks')
            ->select('type_accounts_banks.id', 'type_accounts_banks.name')
            ->where('type_accounts_banks.active', 'Si')
            ->orderBy('type_accounts_banks.name', 'ASC')
            ->get(),
        ]);
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return view($user->edit_view($view), [
            'user' => $user,
            'positions' => Position::orderBy('id', 'ASC')
            ->get(),
            'countries' => Country::where('active', '=', 'Si')
            ->orderBy('country_name', 'ASC')
            ->get(),
            'states' => State::where('active', '=', 'Si')
            ->orderBy('state_name', 'ASC')
            ->get(),
            'cities' => City::where('active', '=', 'Si')
            ->orderBy('city_name', 'ASC')
            ->get(),
            'neighborhoods' => Neighborhood::where('active', '=', 'Si')
            ->orderBy('neighborhood_name', 'ASC')
            ->get(),
            'genders' => Gender::where('active', '=', 'Si')
            ->orderBy('id', 'ASC')
            ->get(),
            'type_peoples' => TypePeople::where('active', '=', 'Si')
            ->orderBy('id', 'ASC')
            ->get(),
            'type_documents' => TypeDocument::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'banks' => Bank::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'currencies' => Currency::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'bank_accounts' => DB::table('bank_accounts')
            ->join('users', 'bank_accounts.user_id', '=', 'users.id')
            ->where('bank_accounts.user_id', '=', auth()->user()->id)
            ->where('bank_accounts.active', '=', 'Si')
            ->orderBy('bank_accounts.default_account', 'DESC')
            ->get(),
            'type_accounts_banks' => DB::table('type_accounts_banks')
            ->select('type_accounts_banks.id', 'type_accounts_banks.name')
            ->where('type_accounts_banks.active', 'Si')
            ->orderBy('type_accounts_banks.name', 'ASC')
            ->get(),
        ]);
    }

    public function update(UpdateRequest $request, User $user)
    {
        $user->my_update($request);
        if ($request->hasFile('photo'))
        {
            $photo = $request->file('photo');
            $namePhoto = $request->document.'.'.$photo->getClientOriginalExtension();
            $routeImagePhoto = 'images/users/photos/';
            $userPhoto = $photo->move($routeImagePhoto, $namePhoto);
            Image::make($userPhoto)->resize(null, 600, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($userPhoto);
            $user->photo = $namePhoto;
        }
        $barcode = new BarcodeGeneratorPNG();
        $barcodecreated = $user->id.$user->slug.$user->type_document_id.$user->document.$user->gender_id.$user->dob.$user->phone;
        $image = $barcode->getBarcode($barcodecreated, $barcode::TYPE_CODE_128);
        $image = Image::make($image)->resize(null, 300, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $image->save(public_path('images/users/barcodes/'.$barcodecreated.'.png'));
        $user->barcode = $barcodecreated.'.png';
        $qrcodecreated = $user->id.$user->slug.$user->type_document_id.$user->document.$user->gender_id.$user->dob.$user->phone;
        QrCode::size(200)->format('png')->generate($qrcodecreated, public_path('images/users/qrcodes/'.$qrcodecreated.'.png'));
        $user->qrcode = $qrcodecreated.'.png';
        $user->fullname = trim($user->name.' '.$user->last_name);
        $user->fulladdress = trim($user->typedirection->name.' '.$user->complement.' #'.$user->numeral.'-'.$user->stripe.' '.'Barrio '.$user->neighborhood->neighborhood_name.' ('.$user->additional.')'.' en '.$user->city->city_name.', '.$user->state->state_name.' - '.$user->country->country_name);
        $user->update();
        return redirect()->route('backoffice.user.show',$user);
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $user->active = 'No';
        $user->deleter_id = Auth::user()->id;
        $user->update();
        $user->delete();
        Mail::to('consultamisinmuebles@gmail.com')->send(new AlertaUsuarioEliminado($user));
        return response()->json(['success' => true, 'message' => "Usuario eliminado exitosamente."], 200);
    }

    public function restore($user)
    {
        User::where('slug', $user)->withTrashed()->restore();
        User::where('slug', $user)->update(['active' => 'Si']);
        Mail::to('consultamisinmuebles@gmail.com')->send(new AlertaUsuarioRestaurado($user));
        return response()->json(['success' => true, 'message' => "Usuario restaurado exitosamente."], 200);
    }

    public function generatePdf(User $user)
    {
        $pdf = PDF::loadView('theme.backoffice.pages.user.carnet', compact('user'))
        ->setPaper('A4', 'landscape')
        ->setOption('margin-top', 1)
        ->setOption('margin-right', 1)
        ->setOption('margin-bottom', 1)
        ->setOption('margin-left', 1);
        $pdf->render();
        return $pdf->stream('Carnet-'.ucfirst($user->fullname).'-'.$user->document.'.pdf');
    }

    public function listPdfs()
    {
        $users = User::where('active', 'Si')->get();
        $pdf = PDF::loadView('theme.backoffice.pages.user.carnets', compact('users'))
        ->setPaper('A4', 'landscape')
        ->setOption('margin-top', 1)
        ->setOption('margin-right', 1)
        ->setOption('margin-bottom', 1)
        ->setOption('margin-left', 1);
        return $pdf->download('Carnets-'.date('Y-m-d').'.pdf');
    }

    public function generate(User $user)
    {
        $this->authorize('view', $user);
        return view('theme.backoffice.user.generate', [
            'users' => User::all(),
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::all(),
            'cities' => City::all(),
            'genders' => Gender::all(),
            'roles' => Role::all(),
            'type_peoples' => TypePeople::all(),
            'type_documents' => TypeDocument::all(),
        ]);
    }

    public function forcedelete(User $user)
    {
        $this->authorize('force-delete', $user);
        $user->withTrashed()->forceDelete();
    }

    public function print(User $user)
    {
        $this->authorize('print', $user);
        return view('theme.backoffice.pages.user.print', [
            'user' => $user,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::all(),
            'cities' => City::all(),
            'genders' => Gender::all(),
            'roles' => Role::all(),
            'type_peoples' => TypePeople::all(),
            'type_documents' => TypeDocument::all(),
        ]);
    }

    public function assign_role(User $user)
    {
        $this->authorize('assign_role', $user);
        return view('theme.backoffice.pages.user.assign_role', [
            'user' => $user,
            'roles' => Role::all(),
        ]);
    }

    public function assign_position(User $user)
    {
        $this->authorize('assign_position', $user);
        return view('theme.backoffice.pages.user.assign_position', [
            'user' => $user,
            'positions' => Position::all(),
        ]);
    }

    public function role_assignment(Request $request, User $user)
    {
        $this->authorize('assign_role', $user);
        $user->role_assignment($request);
        return redirect()->route('backoffice.user.show',$user);
    }

    public function assign_permission(User $user)
    {
        $this->authorize('assign_permission', $user);
        return view('theme.backoffice.pages.user.assign_permission', [
            'user' => $user,
            'roles' => $user->roles,
        ]);
    }

    public function assign_speciality(User $user)
    {
        return view('theme.backoffice.pages.user.assign_speciality', [
            'user' => $user,
            'specialities' => Speciality::all(),
        ]);
    }

    public function speciality_assignment(Request $request, User $user)
    {
        $user->specialities()->sync($request->specialities);
        alert('Éxito','Especialidades asignadas', 'success');
        return redirect()->route('backoffice.user.show', $user);
    }

    public function permission_assignment(Request $request, User $user)
    {
        $this->authorize('assign_permission', $user);
        $user->permissions()->sync($request->permissions);
        alert('Éxito','Permisos asignados', 'success');
        return redirect()->route('backoffice.user.show',$user);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new UserExport, 'Usuarios.xlsx');
        return redirect()->route('backoffice.user.index');
        alert('Éxito','Usuarios exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.user.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new UserImport, $request->file('excel'));
        return redirect()->route('backoffice.user.index');
        alert('Éxito','Usuarios importados','success');
    }

    public function profile(Request $request, User $user)
    {
        $this->authorize('view-profile-user', $user);
        $user = auth()->user();
        return view('theme.backoffice.pages.user.profile',[
            'user' => $user,
            'properties' => Property::whereIn('agent_id', [$user->id])
            ->where('active', '=', 'Si')
            ->orderBy('id', 'DESC')
            ->get(),
        ]);
    }

    public function perfil(Request $request, User $user)
    {
        $this->authorize('view-profile-user', $user);
        $user = auth()->user();
        return view('theme.frontoffice.pages.usuario.perfil',[
            'user' => $user,
        ]);
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('login');
    }

    public function edit_password()
    {
        $user = auth()->user();
        $this->authorize('update_password', auth()->user());
        return view('theme.backoffice.pages.user.edit_password',[
            'user' => $user,
        ]);
    }

    public function change_password(ChangePasswordRequest $request)
    {
        $request->user()->password = Hash::make($request->password);
        $request->user()->save();
        alert('Éxito', 'contraseña actualizada', 'success');
        return redirect()->route('backoffice.user.index');
    }

    public function states($country_id)
    {
      $country = \App\Models\Country::find($country_id);
      $code = $country ? $country->country_code : $country_id;

      $states = State::where('country_code', '=', $code)
      ->orderBy('state_name', 'ASC')
      ->get();
      return response()->json($states);
    }

    public function cities($state_id)
    {
      $cities = City::where('state_code', '=', $state_id)
      ->orderBy('city_name', 'ASC')
      ->get();
      return response()->json($cities);
    }

    public function neighborhoods($city_id)
    {
      $city_id = Neighborhood::where('city_code', '=', $city_id)
      ->orWhere('active', '=', 'Si')
      ->orderBy('neighborhood_name', 'ASC')
      ->get();
      return $city_id;
    }
}
