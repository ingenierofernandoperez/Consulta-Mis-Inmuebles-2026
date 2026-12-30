<?php

namespace App\Http\Controllers;

use App\Events\UserRegistered;
use App\Exports\UserExport;
use App\Http\Requests\User\ChangePasswordRequest;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Imports\UserImport;
use App\Mail\AlertaUsuarioEliminado;
use App\Mail\AlertaUsuarioRestaurado;
use App\Models\Bank;
use App\Models\BankAccount;
use App\Models\City;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Gender;
use App\Models\Neighborhood;
use App\Models\Position;
use App\Models\Property;
use App\Models\Role;
use App\Models\Speciality;
use App\Models\State;
use App\Models\TypeDirection;
use App\Models\TypeDocument;
use App\Models\TypePeople;
use App\Models\User;
use App\Services\UserActivityService;
use App\Services\UserAuthorityTransferService;
use App\Services\UserCarnetService;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Picqer\Barcode\BarcodeGeneratorPNG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified'])->except(['states', 'cities', 'verifyCarnetPublic']);
    }

    public function viewAny()
    {
        $this->authorize('index', User::class);
        return redirect()->route('backoffice.user.index');
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        $auth = Auth::user();
        $isAdmin = $auth->has_role(config('app.administrador_role'));
        $isStaff = $isAdmin
            || $auth->has_role(config('app.secretario_role'))
            || $auth->has_role(config('app.agente_role'));

        if ($request->ajax()) {
            $status = $request->input('status', 'active');
            $roleId = $request->input('role_id');
            $positionId = $request->input('position_id');

            $query = User::query()
                ->with(['roles:id,name,slug', 'city:id,city_code,city_name', 'positions:id,name']);

            if ($isAdmin) {
                if ($status === 'trashed') {
                    $query->onlyTrashed();
                } elseif ($status === 'inactive') {
                    $query->where('active', '!=', 'Si');
                } elseif ($status === 'all') {
                    $query->withTrashed();
                } else {
                    $query->where('active', 'Si');
                }
            } elseif ($isStaff) {
                $query->where('active', 'Si');
            } else {
                $query->where('id', $auth->id);
            }

            if (!empty($roleId)) {
                $query->whereHas('roles', function ($q) use ($roleId) {
                    $q->where('roles.id', (int) $roleId);
                });
            }
            if (!empty($positionId)) {
                $query->whereHas('positions', function ($q) use ($positionId) {
                    $q->where('positions.id', (int) $positionId);
                });
            }

            $users = $query->orderBy('id', 'DESC')->get();

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('photo_html', function ($user) {
                    $photoUrl = !empty($user->photo)
                        ? url('images/users/photos/' . $user->photo)
                        : url('images/users/photos/photo_default.jpg');
                    $fallback = url('images/users/photos/photo_default.jpg');
                    return '<img src="' . e($photoUrl) . '" onerror="this.onerror=null;this.src=\'' . e($fallback) . '\';" alt="' . e($user->fullname) . '" class="cmi-avatar-sm" />';
                })
                ->addColumn('user_info', function ($user) {
                    $name = e($user->fullname ?: trim($user->name . ' ' . $user->last_name));
                    $email = e((string) $user->email);
                    $code = $user->code ? '<span class="cmi-code-mini">#' . e($user->code) . '</span> ' : '';
                    return '<div class="cmi-user-cell"><strong>' . $code . $name . '</strong><small>' . $email . '</small></div>';
                })
                ->addColumn('rol', function ($user) {
                    $rolesHtml = $user->roles->isEmpty()
                        ? '<span class="cmi-badge-slate">Sin rol</span>'
                        : $user->roles->map(function ($r) {
                            $cls = $r->slug === config('app.administrador_role') ? 'cmi-badge-purple' : 'cmi-badge-blue';
                            return '<span class="' . $cls . '">' . e($r->name) . '</span>';
                        })->implode(' ');

                    $posHtml = '';
                    if ($user->positions && $user->positions->isNotEmpty()) {
                        $posHtml = '<div style="margin-top:4px;">' . $user->positions->map(function ($p) {
                            return '<span class="cmi-badge-green" style="font-size:0.7rem;">' . e($p->name) . '</span>';
                        })->implode(' ') . '</div>';
                    }

                    return $rolesHtml . $posHtml;
                })
                ->addColumn('city_name', function ($user) {
                    return e(optional($user->city)->city_name ?: 'Sin ciudad');
                })
                ->addColumn('status_badge', function ($user) {
                    if ($user->deleted_at) {
                        return '<span class="cmi-badge-red">Eliminado</span>';
                    }
                    return ($user->active === 'Si')
                        ? '<span class="cmi-badge-green">Activo</span>'
                        : '<span class="cmi-badge-amber">Inactivo</span>';
                })
                ->addColumn('action', function ($user) use ($auth, $isAdmin) {
                    $nameEsc = e($user->fullname ?: trim($user->name . ' ' . $user->last_name));
                    $slugOrId = e($user->slug ?: $user->id);
                    $actions = '<div class="cmi-tbl-actions">';

                    if ($user->deleted_at) {
                        if ($isAdmin) {
                            $actions .= '<a href="javascript:void(0)" data-id="' . $user->id . '" data-slug="' . $slugOrId . '" data-fullname="' . $nameEsc . '" data-deleted="1" class="cmi-act-btn cmi-act-role botonTransferirAutoria" title="Delegar / Transferir autoría de sus registros"><i class="material-icons">swap_horiz</i></a>';
                            $actions .= '<a href="javascript:void(0)" data-id="' . $user->id . '" data-slug="' . $slugOrId . '" data-fullname="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar usuario"><i class="material-icons">restore</i><span>Restaurar</span></a>';
                        }
                    } else {
                        $actions .= '<a href="' . route('backoffice.user.carnet', $user) . '" target="_blank" class="cmi-act-btn cmi-act-card" title="Carnet PDF"><i class="material-icons">contact_mail</i></a>';
                        $actions .= '<a href="' . route('backoffice.user.show', $user) . '" class="cmi-act-btn cmi-act-view" title="Ver ficha"><i class="material-icons">visibility</i></a>';
                        $actions .= '<a href="' . route('backoffice.user.edit', $user) . '" class="cmi-act-btn cmi-act-edit" title="Editar"><i class="material-icons">edit</i></a>';
                        if ($isAdmin) {
                            $actions .= '<a href="' . route('backoffice.user.assign_role', $user) . '" class="cmi-act-btn cmi-act-role" title="Roles y Permisos"><i class="material-icons">security</i></a>';
                            $actions .= '<a href="javascript:void(0)" data-id="' . $user->id . '" data-slug="' . $slugOrId . '" data-fullname="' . $nameEsc . '" data-deleted="0" class="cmi-act-btn cmi-act-card botonTransferirAutoria" title="Delegar / Transferir autoría de sus registros"><i class="material-icons">swap_horiz</i></a>';
                        }
                        if ($isAdmin && (int) $user->id !== (int) $auth->id && (int) $user->id !== UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID) {
                            $actions .= '<a href="javascript:void(0)" data-id="' . $user->id . '" data-slug="' . $slugOrId . '" data-fullname="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar (con delegación de autoría)"><i class="material-icons">delete</i></a>';
                        }
                    }

                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['photo_html', 'user_info', 'rol', 'status_badge', 'action'])
                ->make(true)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        Position::ensureSchemaReady();
        $pendingDeletedAuthority = $isAdmin ? UserAuthorityTransferService::countPendingDeletedRecords() : ['trashed_total' => 0, 'pending_users' => 0, 'pending_records' => 0];
        $eligibleDelegates = $isAdmin ? UserAuthorityTransferService::eligibleDelegates() : [];
        $defaultAuthorityUser = UserAuthorityTransferService::resolveDefaultAuthorityUser();

        return view('theme.backoffice.pages.user.index', [
            'activeCount' => User::where('active', 'Si')->count(),
            'inactiveCount' => User::where('active', '!=', 'Si')->count(),
            'trashedCount' => User::onlyTrashed()->count(),
            'roles' => Role::orderBy('name', 'ASC')->get(),
            'positions' => Position::orderBy('name', 'ASC')->get(),
            'initialStatus' => $request->input('status', 'active'),
            'pendingDeletedAuthority' => $pendingDeletedAuthority,
            'eligibleDelegates' => $eligibleDelegates,
            'defaultAuthorityUser' => $defaultAuthorityUser,
        ]);
    }

    public function create(User $user)
    {
        $this->authorize('create', User::class);

        $countries = Country::where(function ($q) {
            $q->where('active', 'Si')->orWhereNull('active');
        })->orderBy('country_name', 'ASC')->get();
        $defaultCountry = old('country_id') ?: optional($countries->firstWhere('country_code', 'COL'))->country_code;
        $states = $defaultCountry
            ? State::where('country_code', $defaultCountry)->orderBy('state_name', 'ASC')->get()
            : collect();
        $cities = old('state_id')
            ? City::where('state_code', old('state_id'))->orderBy('city_name', 'ASC')->get()
            : collect();
        $neighborhoods = old('city_id')
            ? Neighborhood::where('city_code', old('city_id'))->orderBy('neighborhood_name', 'ASC')->get()
            : collect();

        BankAccount::ensureSchemaReady();
        $suggestedCode = User::suggestedNextCode();

        return view('theme.backoffice.pages.user.create', [
            'suggestedCode' => $suggestedCode,
            'roles' => Auth::user()->visible_roles(),
            'positions' => Auth::user()->visible_positions(),
            'specialities' => Speciality::orderBy('name', 'ASC')->get(),
            'type_documents' => TypeDocument::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_peoples' => TypePeople::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'genders' => Gender::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'countries' => $countries,
            'defaultCountry' => $defaultCountry,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'type_directions' => TypeDirection::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'banks' => (function () { Bank::seedColombiaBanks(false); return Bank::where('active', 'Si')->orderBy('name', 'ASC')->get(); })(),
            'currencies' => Currency::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'bank_accounts' => collect(),
            'bankAccounts' => collect(),
            'type_accounts_banks' => DB::table('type_accounts_banks')
                ->select('id', 'name')
                ->where('active', 'Si')
                ->orderBy('name', 'ASC')
                ->get(),
        ]);
    }

    public function store(StoreRequest $request, User $user)
    {
        $created = $user->store($request);
        $this->syncUserAssetsAndMetadata($created, $request, true);

        if ($request->has('bank_accounts_present') || $request->has('bank_accounts')) {
            BankAccount::syncForOwner(
                'user',
                (int) $created->id,
                (array) $request->input('bank_accounts', []),
                $request->input('bank_accounts_default'),
                $created
            );
        }

        try {
            if (config('mail.default') && config('mail.default') !== 'array') {
                event(new UserRegistered('consultamisinmuebles@gmail.com'));
            }
        } catch (\Throwable $e) {
            Log::warning('UserRegistered event warning: ' . $e->getMessage());
        }

        return redirect()->route('backoffice.user.show', $created);
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        $view = request()->query('view');

        $loadedUser = User::withTrashed()
            ->with([
                'roles.permissions',
                'permissions',
                'positions',
                'specialities',
                'gender',
                'typepeople',
                'typedocument',
                'typedirection',
                'country',
                'state',
                'city',
                'neighborhood',
            ])
            ->findOrFail($user->id);

        $userActivity = [
            'grand_total' => 0,
            'active_modules_count' => 0,
            'total_modules_count' => 23,
            'properties_total' => 0,
            'properties_active' => 0,
            'juridica_total' => 0,
            'contenidos_crm_total' => 0,
            'tabs' => [],
            'breakdown' => [],
            'recent_timeline' => [],
        ];
        try {
            $userActivity = (new UserActivityService())->buildForUser($loadedUser);
        } catch (\Throwable $e) {
            Log::warning('UserActivityService warning for user #' . $loadedUser->id . ': ' . $e->getMessage());
        }

        $propertiesCount = (int) ($userActivity['properties_total'] ?? 0);
        $activePropertiesCount = (int) ($userActivity['properties_active'] ?? 0);

        return view($loadedUser->user_show($view), [
            'user' => $loadedUser,
            'propertiesCount' => $propertiesCount,
            'activePropertiesCount' => $activePropertiesCount,
            'userActivity' => $userActivity,
            'bankAccounts' => BankAccount::forOwner('user', (int) $loadedUser->id, $loadedUser),
            'roles' => Role::orderBy('name', 'ASC')->get(),
            'positions' => Auth::user()->visible_positions(),
            'eligibleDelegates' => UserAuthorityTransferService::eligibleDelegates((int) $loadedUser->id),
            'defaultAuthorityUser' => UserAuthorityTransferService::resolveDefaultAuthorityUser(),
        ]);
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        $view = request()->query('view');

        $selectedCountry = old('country_id', $user->country_id);
        $selectedState = old('state_id', $user->state_id);
        $selectedCity = old('city_id', $user->city_id);

        $countries = Country::where(function ($q) {
            $q->where('active', 'Si')->orWhereNull('active');
        })->orderBy('country_name', 'ASC')->get();
        $states = $selectedCountry
            ? State::where('country_code', $selectedCountry)->orderBy('state_name', 'ASC')->get()
            : State::orderBy('state_name', 'ASC')->get();
        $cities = $selectedState
            ? City::where('state_code', $selectedState)->orderBy('city_name', 'ASC')->get()
            : collect();
        $neighborhoods = $selectedCity
            ? Neighborhood::where('city_code', $selectedCity)->orderBy('neighborhood_name', 'ASC')->get()
            : ($user->neighborhood_id ? Neighborhood::where('id', $user->neighborhood_id)->get() : collect());

        BankAccount::ensureSchemaReady();
        $bankAccounts = BankAccount::forOwner('user', (int) $user->id, $user);
        $typeAccountsBanks = collect();
        try {
            $typeAccountsBanks = DB::table('type_accounts_banks')
                ->select('id', 'name')
                ->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                })
                ->orderBy('name', 'ASC')
                ->get();
        } catch (\Throwable $e) {}

        Position::ensureSchemaReady();
        $user->load('positions:id');
        return view($user->edit_view($view), [
            'user' => $user,
            'positions' => Auth::user()->visible_positions(),
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'genders' => Gender::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_peoples' => TypePeople::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_documents' => TypeDocument::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_directions' => TypeDirection::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'banks' => (function () { Bank::seedColombiaBanks(false); return Bank::where('active', 'Si')->orderBy('name', 'ASC')->get(); })(),
            'currencies' => Currency::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'bank_accounts' => $bankAccounts,
            'bankAccounts' => $bankAccounts,
            'type_accounts_banks' => $typeAccountsBanks,
        ]);
    }

    public function update(UpdateRequest $request, User $user)
    {
        $user->my_update($request);
        $this->syncUserAssetsAndMetadata($user, $request, false);

        if ($request->has('bank_accounts_present') || $request->has('bank_accounts')) {
            BankAccount::syncForOwner(
                'user',
                (int) $user->id,
                (array) $request->input('bank_accounts', []),
                $request->input('bank_accounts_default'),
                $user
            );
        }

        return redirect()->route('backoffice.user.show', $user);
    }

    public function setDefaultBankAccount(Request $request, User $user, $account)
    {
        $this->authorize('update', $user);
        $updated = BankAccount::markAsDefault('user', (int) $user->id, (int) $account, $user);
        if ($updated) {
            alert('Éxito', 'Cuenta bancaria predeterminada del usuario actualizada.', 'success');
        } else {
            alert('Aviso', 'No se encontró la cuenta bancaria seleccionada.', 'warning');
        }
        return redirect()->route('backoffice.user.show', $user);
    }

    private function syncUserAssetsAndMetadata(User $user, Request $request, bool $isNew): void
    {
        if ($request->hasFile('photo')) {
            try {
                $photo = $request->file('photo');
                $safeDoc = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($request->document ?: $user->id));
                $photoDir = public_path('images/users/photos');
                $namePhoto = \App\Support\ImageUploadHelper::moveAndProcess($photo, $photoDir, $safeDoc . '_' . time(), [
                    'max_width' => null,
                    'max_height' => 600,
                    'quality' => 88,
                ]);
                $user->photo = $namePhoto;
            } catch (\Throwable $e) {
                Log::warning('Error procesando foto de usuario #' . $user->id . ': ' . $e->getMessage());
            }
        }

        $safeToken = preg_replace('/[^A-Za-z0-9_-]/', '', $user->id . '_' . ($user->document ?: $user->slug));

        try {
            \App\Support\BarcodeService::generateForUser($user, false);
        } catch (\Throwable $e) {
            Log::warning('No se pudo generar código de barras para usuario #' . $user->id . ': ' . $e->getMessage());
        }

        try {
            $qrSaved = \App\Support\BarcodeService::saveQrFile(
                url('detalle-de-agente/' . ($user->slug ?: $user->id)),
                'images/users/qrcodes',
                $safeToken,
                220
            );
            if ($qrSaved) {
                $user->qrcode = $qrSaved;
            }
        } catch (\Throwable $e) {
            Log::warning('No se pudo generar QR para usuario #' . $user->id . ': ' . $e->getMessage());
        }

        if ($isNew && empty($user->code)) {
            $user->code = User::sanitizeCodeForColumn($user->id, (int) $user->id, true);
        }

        $user->fullname = trim($user->name . ' ' . $user->last_name);

        $dirParts = [];
        $street = trim(implode(' ', array_filter([
            optional($user->typedirection)->name,
            $user->complement,
            $user->numeral ? '#' . $user->numeral : null,
            $user->stripe ? '- ' . $user->stripe : null,
        ])));
        if ($street !== '') {
            $dirParts[] = $street;
        }
        if ($user->neighborhood_id && optional($user->neighborhood)->neighborhood_name) {
            $dirParts[] = 'Barrio ' . $user->neighborhood->neighborhood_name;
        }
        if (!empty($user->additional)) {
            $dirParts[] = '(' . $user->additional . ')';
        }
        $loc = implode(', ', array_filter([
            optional($user->city)->city_name,
            optional($user->state)->state_name,
            optional($user->country)->country_name,
        ]));
        if ($loc !== '') {
            $dirParts[] = $loc;
        }
        if (!empty($dirParts)) {
            $user->fulladdress = implode(' · ', $dirParts);
        }

        $user->save();
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorize('delete', $user);

        if ((int) $user->id === UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID) {
            $msg = 'El usuario principal de autoridad corporativa (ID #' . UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID . ') no puede ser eliminado.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            alert('Aviso', $msg, 'warning');
            return redirect()->route('backoffice.user.index');
        }

        if ((int) $user->id === (int) Auth::id()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'No puedes eliminar tu propia cuenta activa.'], 422);
            }
            alert('Aviso', 'No puedes eliminar tu propia cuenta activa.', 'warning');
            return redirect()->route('backoffice.user.index');
        }

        // Delegación inteligente de autoridad ANTES de eliminar (por defecto a ID #1: Fernando Andrés Pérez Alarcón)
        $delegateToId = (int) $request->input('delegate_to_user_id', UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID);
        if ($delegateToId <= 0 || $delegateToId === (int) $user->id) {
            $delegateToId = UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID;
        }
        $transferResult = UserAuthorityTransferService::transferUserAuthority((int) $user->id, $delegateToId, [
            'reason'                   => 'before_delete',
            'groups'                   => (array) $request->input('groups', []),
            'include_property_parties' => $request->boolean('include_property_parties', false),
        ]);

        $user->active = 'No';
        $user->deleter_id = Auth::id();
        $user->save();
        $user->delete();

        try {
            if (config('mail.default') && config('mail.default') !== 'array') {
                Mail::to('consultamisinmuebles@gmail.com')->send(new AlertaUsuarioEliminado($user));
            }
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar AlertaUsuarioEliminado: ' . $e->getMessage());
        }

        $transferredCnt = (int) ($transferResult['total_updated'] ?? 0);
        $targetLabel = (string) ($transferResult['target_name'] ?? 'Fernando Andrés Pérez Alarcón');
        $targetIdUsed = (int) ($transferResult['target_user_id'] ?? UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID);
        $finalMsg = $transferredCnt > 0
            ? "Usuario enviado a la papelera exitosamente. Se delegaron {$transferredCnt} registro(s) de autoridad a {$targetLabel} (ID #{$targetIdUsed})."
            : "Usuario enviado a la papelera exitosamente. Autoridad delegada por defecto a {$targetLabel} (ID #{$targetIdUsed}).";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => $finalMsg,
                'transfer' => $transferResult,
            ], 200);
        }
        alert('Éxito', $finalMsg, 'success');
        return redirect()->route('backoffice.user.index');
    }

    /**
     * Devuelve el resumen de registros de autoría de un usuario (activo o eliminado) y los delegatarios elegibles.
     */
    public function authoritySummary(Request $request, $user)
    {
        $this->authorize('index', User::class);

        $target = User::withTrashed()
            ->where('slug', $user)
            ->orWhere('id', is_numeric($user) ? (int) $user : -1)
            ->firstOrFail();

        $summary = UserAuthorityTransferService::inspectUserAuthority(
            (int) $target->id,
            $request->boolean('include_property_parties', false)
        );
        $summary['delegates'] = UserAuthorityTransferService::eligibleDelegates((int) $target->id);
        $summary['default_target_id'] = UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID;

        return response()->json(['success' => true, 'data' => $summary]);
    }

    /**
     * Transfiere/delega la autoridad de registros de un usuario (activo o eliminado) hacia otro usuario (defecto ID #1).
     */
    public function transferAuthority(Request $request, $user)
    {
        $source = User::withTrashed()
            ->where('slug', $user)
            ->orWhere('id', is_numeric($user) ? (int) $user : -1)
            ->firstOrFail();

        $this->authorize('update', $source);

        $delegateToId = (int) $request->input('delegate_to_user_id', UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID);
        if ($delegateToId <= 0) {
            $delegateToId = UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID;
        }
        if ($delegateToId === (int) $source->id) {
            $msg = 'Selecciona un usuario destino diferente al usuario origen.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            alert('Aviso', $msg, 'warning');
            return redirect()->back();
        }

        $res = UserAuthorityTransferService::transferUserAuthority((int) $source->id, $delegateToId, [
            'reason'                   => 'delegacion_manual_panel',
            'groups'                   => (array) $request->input('groups', []),
            'include_property_parties' => $request->boolean('include_property_parties', false),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => !empty($res['ok']),
                'message' => $res['message'] ?? 'Transferencia procesada.',
                'data'    => $res,
            ], !empty($res['ok']) ? 200 : 422);
        }

        alert(!empty($res['ok']) ? 'Autoría Transferida' : 'Aviso', $res['message'] ?? '', !empty($res['ok']) ? 'success' : 'warning');
        return redirect()->back();
    }

    /**
     * Reasigna en lote TODOS los registros de usuarios eliminados y huérfanos hacia ID #1 (o el usuario indicado).
     */
    public function reassignAllDeletedAuthority(Request $request)
    {
        $this->authorize('index', User::class);
        if (!Auth::user()->has_role(config('app.administrador_role')) && !Auth::user()->has_role('gerente')) {
            abort(403, 'Solo Administrador o Gerente puede ejecutar la reasignación masiva de autoría.');
        }

        $delegateToId = (int) $request->input('delegate_to_user_id', UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID);
        $res = UserAuthorityTransferService::transferAllDeletedAndOrphanedTo($delegateToId);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => !empty($res['ok']),
                'message' => $res['message'] ?? 'Proceso finalizado.',
                'data'    => $res,
            ], !empty($res['ok']) ? 200 : 422);
        }

        alert('Autoría Sincronizada', $res['message'] ?? 'Proceso finalizado.', 'success');
        return redirect()->route('backoffice.user.index');
    }

    public function restore(Request $request, $user)
    {
        $this->authorize('restore', User::class);

        $restoredUser = User::withTrashed()
            ->where('slug', $user)
            ->orWhere('id', is_numeric($user) ? (int) $user : -1)
            ->firstOrFail();

        $restoredUser->restore();
        $restoredUser->active = 'Si';
        $restoredUser->save();

        try {
            if (config('mail.default') && config('mail.default') !== 'array') {
                Mail::to('consultamisinmuebles@gmail.com')->send(new AlertaUsuarioRestaurado($restoredUser));
            }
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar AlertaUsuarioRestaurado: ' . $e->getMessage());
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Usuario restaurado y activado exitosamente.'], 200);
        }
        alert('Éxito', 'Usuario restaurado exitosamente.', 'success');
        return redirect()->route('backoffice.user.index');
    }

    /**
     * Centro visual e interactivo de Carnets Corporativos (frente y reverso + configuración de firma y legales).
     */
    public function carnetsStudio(Request $request)
    {
        $this->authorize('index', User::class);

        $config = UserCarnetService::loadConfig();
        $sharedAssets = UserCarnetService::buildSharedAssets($config);

        $users = User::with(['roles', 'positions', 'specialities', 'typedocument', 'city', 'state'])
            ->where('active', 'Si')
            ->orderBy('fullname', 'ASC')
            ->get();

        $cards = $users->map(function (User $u) use ($config, $sharedAssets) {
            return UserCarnetService::buildCardData($u, $config, $sharedAssets);
        });

        $withPhotoCount = $users->filter(function (User $u) {
            return !empty($u->photo)
                && strtolower((string) $u->photo) !== 'photo_default.jpg'
                && is_file(public_path('images/users/photos/' . ltrim((string) $u->photo, '/')));
        })->count();

        $roles = Role::orderBy('name', 'ASC')->get();
        Position::ensureSchemaReady();
        $positions = Position::orderBy('name', 'ASC')->get();

        return view('theme.backoffice.pages.user.carnets-studio', compact(
            'cards',
            'config',
            'sharedAssets',
            'withPhotoCount',
            'roles',
            'positions'
        ));
    }

    /**
     * Guarda la configuración global de firma autorizada, vigencia e información legal de los carnets.
     */
    public function saveCarnetConfig(Request $request)
    {
        $this->authorize('index', User::class);

        UserCarnetService::saveConfig(
            $request->only([
                'company_name',
                'tagline',
                'nit',
                'website',
                'company_phone',
                'company_email',
                'company_address',
                'signer_name',
                'signer_title',
                'validity_months',
                'legal_bullet_1',
                'legal_bullet_2',
                'legal_bullet_3',
            ]),
            $request->file('signature_file'),
            $request->input('signature_drawn'),
            $request->boolean('clear_signature')
        );

        alert('Configuración guardada', 'La firma autorizada, vigencia e información legal de los carnets se actualizaron correctamente.', 'success');
        return redirect()->route('backoffice.user.carnets_studio');
    }

    /**
     * Genera el PDF oficial (frente + reverso) del carnet de un usuario individual.
     */
    public function generatePdf(Request $request, User $user)
    {
        $this->authorize('view', $user);

        $card = UserCarnetService::buildCardData($user);

        $pdf = PDF::loadView('theme.backoffice.pages.user.carnet', compact('card'))
            ->setPaper('a4', 'portrait')
            ->setWarnings(false)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
            ]);

        $safeSlug = Str::slug($card['fullname'] . '-' . $card['doc_number']);
        $fileName = 'Carnet-CMI-' . ($safeSlug ?: $user->id) . '.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($fileName);
        }
        return $pdf->stream($fileName);
    }

    /**
     * Genera el PDF en lote (2 carnets frente+reverso por hoja A4) de todos los usuarios activos o seleccionados.
     */
    public function listPdfs(Request $request)
    {
        $this->authorize('index', User::class);

        $config = UserCarnetService::loadConfig();
        $sharedAssets = UserCarnetService::buildSharedAssets($config);

        $query = User::with(['roles', 'positions', 'specialities', 'typedocument', 'city', 'state'])
            ->where('active', 'Si')
            ->orderBy('fullname', 'ASC');

        $idsRaw = trim((string) $request->input('ids', ''));
        if ($idsRaw !== '') {
            $ids = array_values(array_filter(array_map('intval', explode(',', $idsRaw))));
            if (!empty($ids)) {
                $query->whereIn('id', $ids);
            }
        }
        $posFilter = (int) $request->input('position_id', 0);
        if ($posFilter > 0) {
            $query->whereHas('positions', function ($q) use ($posFilter) {
                $q->where('positions.id', $posFilter);
            });
        }

        $users = $query->get();
        $cards = $users->map(function (User $u) use ($config, $sharedAssets) {
            return UserCarnetService::buildCardData($u, $config, $sharedAssets);
        });

        $pdf = PDF::loadView('theme.backoffice.pages.user.carnets', compact('cards', 'config'))
            ->setPaper('a4', 'portrait')
            ->setWarnings(false)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
            ]);

        $fileName = 'Carnets-Corporativos-CMI-' . date('Y-m-d') . '.pdf';
        if ($request->input('mode') === 'stream') {
            return $pdf->stream($fileName);
        }
        return $pdf->download($fileName);
    }

    /**
     * Página pública de verificación instantánea al escanear el código QR del carnet.
     */
    public function verifyCarnetPublic(string $identifier)
    {
        $clean = trim($identifier);
        $codeIsNumeric = User::codeColumnIsNumeric();
        $user = User::withTrashed()
            ->with(['roles', 'positions', 'specialities', 'typedocument', 'city', 'state'])
            ->where('slug', $clean)
            ->when(!$codeIsNumeric || ctype_digit($clean), function ($q) use ($clean, $codeIsNumeric) {
                $q->orWhere('code', $codeIsNumeric ? (int) $clean : $clean);
            })
            ->orWhere('document', $clean)
            ->when(ctype_digit($clean), function ($q) use ($clean) {
                $q->orWhere('id', (int) $clean);
            })
            ->firstOrFail();

        $card = UserCarnetService::buildCardData($user);
        return view('theme.frontoffice.pages.carnet.verify', compact('card'));
    }

    public function generate()
    {
        $this->authorize('index', User::class);
        return redirect()->route('backoffice.user.index');
    }

    public function forcedelete(User $user)
    {
        $this->authorize('forceDelete', $user);
        $user->withTrashed()->forceDelete();
        return redirect()->route('backoffice.user.index');
    }

    public function print()
    {
        $this->authorize('index', User::class);
        return redirect()->route('backoffice.user.index');
    }

    public function assign_role(User $user)
    {
        $this->authorize('assign_role', $user);
        $user->load('roles');
        return view('theme.backoffice.pages.user.assign_role', [
            'user' => $user,
            'roles' => Role::withCount('permissions')->orderBy('name', 'ASC')->get(),
        ]);
    }

    public function role_assignment(Request $request, User $user)
    {
        $this->authorize('assign_role', $user);
        $user->role_assignment($request);
        return redirect()->route('backoffice.user.show', $user);
    }

    public function assign_permission(User $user)
    {
        $this->authorize('assign_permission', $user);
        $user->load(['roles.permissions' => function ($q) {
            $q->orderBy('name', 'ASC');
        }, 'permissions']);

        return view('theme.backoffice.pages.user.assign_permission', [
            'user' => $user,
            'roles' => $user->roles,
        ]);
    }

    public function permission_assignment(Request $request, User $user)
    {
        $this->authorize('assign_permission', $user);
        $permissions = array_values(array_unique(array_filter((array) $request->input('permissions', []))));
        $user->permissions()->sync($permissions);
        alert('Éxito', 'Permisos actualizados correctamente', 'success');
        return redirect()->route('backoffice.user.show', $user);
    }

    public function assign_position(User $user)
    {
        $this->authorize('assign_position', $user);
        $user->load('positions');
        return view('theme.backoffice.pages.user.assign_position', [
            'user' => $user,
            'positions' => Position::orderBy('name', 'ASC')->get(),
        ]);
    }

    public function position_assignment(Request $request, User $user)
    {
        $this->authorize('assign_position', $user);
        $user->position_assignment($request);
        return redirect()->route('backoffice.user.show', $user);
    }

    public function assign_speciality(User $user)
    {
        $this->authorize('assign_speciality', $user);
        $user->load('specialities');
        return view('theme.backoffice.pages.user.assign_speciality', [
            'user' => $user,
            'specialities' => Speciality::orderBy('name', 'ASC')->get(),
        ]);
    }

    public function speciality_assignment(Request $request, User $user)
    {
        $this->authorize('assign_speciality', $user);
        $specialities = array_values(array_unique(array_filter((array) $request->input('specialities', []))));
        $user->specialities()->sync($specialities);
        alert('Éxito', 'Especialidades asignadas correctamente', 'success');
        return redirect()->route('backoffice.user.show', $user);
    }

    public function export()
    {
        $this->authorize('export', User::class);
        return Excel::download(new UserExport, 'Usuarios-' . date('Y-m-d') . '.xlsx');
    }

    public function import()
    {
        $this->authorize('import', User::class);
        return view('theme.backoffice.pages.user.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', User::class);
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel.required' => 'Debes seleccionar un archivo Excel (.xlsx, .xls o .csv).',
            'excel.mimes' => 'Formato no soportado. Usa archivos .xlsx, .xls o .csv.',
        ]);

        try {
            Excel::import(new UserImport, $request->file('excel'));
            alert('Éxito', 'Usuarios importados correctamente', 'success');
        } catch (\Throwable $e) {
            alert('Error', 'No se pudo importar el archivo: ' . $e->getMessage(), 'error');
            return back();
        }
        return redirect()->route('backoffice.user.index');
    }

    public function profile(Request $request)
    {
        $user = auth()->user();
        $user->load(['roles', 'positions', 'specialities', 'city', 'state', 'country']);

        $properties = collect();
        try {
            $properties = Property::where('agent_id', $user->id)
                ->where('active', 'Si')
                ->orderBy('id', 'DESC')
                ->take(12)
                ->get();
        } catch (\Throwable $e) {
            $properties = collect();
        }

        return view('theme.backoffice.pages.user.profile', [
            'user' => $user,
            'properties' => $properties,
        ]);
    }

    public function perfil(Request $request)
    {
        $user = auth()->user();
        return view('theme.frontoffice.pages.usuario.perfil', [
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
        $this->authorize('update_password', $user);
        return view('theme.backoffice.pages.user.edit_password', [
            'user' => $user,
        ]);
    }

    public function change_password(ChangePasswordRequest $request)
    {
        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->setRememberToken(\Illuminate\Support\Str::random(60));
        $user->save();
        alert('Éxito', 'Contraseña actualizada correctamente', 'success');
        return redirect()->route('backoffice.user.profile')
            ->with('status', 'Tu contraseña ha sido actualizada correctamente.');
    }

    public function states($country_id)
    {
        $raw = trim((string) $country_id);
        if ($raw === '') {
            return response()->json([]);
        }
        $country = is_numeric($raw) ? Country::find($raw) : null;
        $code = $country ? $country->country_code : $raw;

        $states = State::where('country_code', $code)
            ->orderBy('state_name', 'ASC')
            ->get();
        return response()->json($states);
    }

    public function cities($state_id)
    {
        $raw = trim((string) $state_id);
        if ($raw === '') {
            return response()->json([]);
        }

        $cities = City::where('state_code', $raw)
            ->orderBy('city_name', 'ASC')
            ->get();

        if ($cities->isEmpty() && ctype_digit($raw) && strlen($raw) === 1) {
            $padded = str_pad($raw, 2, '0', STR_PAD_LEFT);
            $cities = City::where('state_code', $padded)
                ->orderBy('city_name', 'ASC')
                ->get();
        }

        if ($cities->isEmpty() && ctype_digit($raw)) {
            $state = State::find($raw);
            if ($state && !empty($state->state_code)) {
                $cities = City::where('state_code', $state->state_code)
                    ->orderBy('city_name', 'ASC')
                    ->get();
            }
        }

        return response()->json($cities);
    }

    public function neighborhoods($city_id)
    {
        $raw = trim((string) $city_id);
        if ($raw === '') {
            return response()->json([]);
        }

        $neighborhoods = Neighborhood::where('city_code', $raw)
            ->orderBy('neighborhood_name', 'ASC')
            ->get();

        if ($neighborhoods->isEmpty() && ctype_digit($raw)) {
            $city = City::find($raw);
            if ($city && !empty($city->city_code)) {
                $neighborhoods = Neighborhood::where('city_code', $city->city_code)
                    ->orderBy('neighborhood_name', 'ASC')
                    ->get();
            }
        }

        return response()->json($neighborhoods);
    }
}
