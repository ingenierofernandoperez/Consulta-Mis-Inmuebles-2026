<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use DataTables;

class ContractController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewAny(Request $request, User $user)
    {
        $this->authorize('view-any-user', User::class);
        return view('index', [
            $users = User::all()
        ])->with('users', $users);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Contract $contract, User $user)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $auth = Auth::user();
            $contracts = Contract::withTrashed();
            if($auth->has_role(config('app.administrador_role')))
            {
                $contracts->select(
                    'contracts.id',
                    'contracts.title',
                    'contracts.subtitle',
                    'contracts.slug',
                    'contracts.image',
                    'contracts.rating',
                    'users.fullname AS author',
                    'contracts.active',
                    'contracts.created_at',
                    'contracts.deleted_at',
                    'category_contracts.name AS category'
                )
                ->join('category_contracts', 'contracts.categorycontract_id', '=', 'category_contracts.id')
                ->join('users', 'contracts.author_id', '=', 'users.id')
                ->orderBy('contracts.created_at', 'DESC')
                ->get();
            }elseif($auth->has_role(config('app.secretario_role')))
            {
                $contracts->select(
                    'contracts.id',
                    'contracts.title',
                    'contracts.subtitle',
                    'contracts.slug',
                    'contracts.image',
                    'contracts.rating',
                    'users.fullname AS author',
                    'contracts.active',
                    'contracts.created_at',
                    'contracts.deleted_at',
                    'category_contracts.name AS category'
                )
                ->join('category_contracts', 'contracts.categorycontract_id', '=', 'category_contracts.id')
                ->join('users', 'contracts.author_id', '=', 'users.id')
                ->orderBy('contracts.created_at', 'DESC')
                ->get();
            }elseif($auth->has_role(config('app.agente_role')))
            {
                $contracts->select(
                    'contracts.id',
                    'contracts.title',
                    'contracts.subtitle',
                    'contracts.slug',
                    'contracts.image',
                    'contracts.rating',
                    'users.fullname AS author',
                    'contracts.active',
                    'contracts.created_at',
                    'contracts.deleted_at',
                    'category_contracts.name AS category'
                )
                ->join('category_contracts', 'contracts.categorycontract_id', '=', 'category_contracts.id')
                ->join('users', 'contracts.author_id', '=', 'users.id')
                ->orderBy('contracts.created_at', 'DESC')
                ->get();
            }elseif($auth->has_role(config('app.cliente_role')))
            {
                $contracts->select(
                    'contracts.id',
                    'contracts.title',
                    'contracts.subtitle',
                    'contracts.slug',
                    'contracts.image',
                    'contracts.rating',
                    'users.fullname AS author',
                    'contracts.active',
                    'contracts.created_at',
                    'contracts.deleted_at',
                    'category_contracts.name AS category'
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
                $contracts->select(
                    'contracts.id',
                    'contracts.title',
                    'contracts.subtitle',
                    'contracts.slug',
                    'contracts.image',
                    'contracts.rating',
                    'users.fullname AS author',
                    'contracts.active',
                    'contracts.created_at',
                    'contracts.deleted_at',
                    'category_contracts.name AS category'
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
                $contracts->select(
                    'contracts.id',
                    'contracts.title',
                    'contracts.subtitle',
                    'contracts.slug',
                    'contracts.image',
                    'contracts.rating',
                    'users.fullname AS author',
                    'contracts.active',
                    'contracts.created_at',
                    'contracts.deleted_at',
                    'category_contracts.name AS category'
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
                $contracts->select(
                    'contracts.id',
                    'contracts.title',
                    'contracts.subtitle',
                    'contracts.slug',
                    'contracts.image',
                    'contracts.rating',
                    'users.fullname AS author',
                    'contracts.active',
                    'contracts.created_at',
                    'contracts.deleted_at',
                    'category_contracts.name AS category'
                )
                ->join('category_contracts', 'contracts.categorycontract_id', '=', 'category_contracts.id')
                ->join('users', 'contracts.author_id', '=', 'users.id')
                ->orderBy('contracts.created_at', 'DESC')
                ->where('users.id', $auth->id)
                ->get();
            }
            return DataTables::of($contracts)->addIndexColumn()->addColumn('action', function($contract) use ($auth) {
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.contract.show", $contract).'" data-contract="'.$contract.'" data-id="'.$contract->id.'" class="dt-button text-black" title="Ver"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                    $actions .= '<a href="'.route("backoffice.contract.edit", $contract).'" data-contract="'.$contract.'" data-id="'.$contract->id.'" class="dt-button text-black" title="Editar"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                    $actions .= '<a '.(($contract->deleted_at != NULL) ? 'href="'.route("backoffice.contract.restore", $contract->slug).'"' : 'javascript:void(0)').' data-contract="'.$contract.'" data-title="'.$contract->title.'" data-id="'.$contract->id.'" data-slug="'.$contract->slug.'" '.(($contract->deleted_at == NULL) ? 'class="dt-button text-black" disabled readonly' : 'class="dt-button text-black botonRestaurar"').'>'.(($contract->deleted_at != NULL) ? '<i class="material-icons" style="font-size: 15px;" title="Restaurar">restore</i>' : '<i class="material-icons" style="font-size: 15px;" title="Activo">check</i>').'</a>';
                    $actions .= '<a href="javascript:void(0)" data-title="'.$contract->title.'" data-contract="'.$contract.'" data-id="'.$contract->id.'" data-slug="'.$contract->slug.'" class="dt-button text-black botonEliminar"  title="Eliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.contract.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(User $user)
    {
        $this->authorize('create', $user);
        $auth = Auth::user()->id;
        return view('theme.backoffice.pages.contract.create', [
            'roles' => Auth::user()->visible_roles(),
            'properties' => Property::orderBy('code', 'ASC')->get(),
            'owners' => User::orderBy('fullname', 'ASC')->get(),
            'tenants' => User::orderBy('fullname', 'ASC')->get(),
            'debtors' => User::orderBy('fullname', 'ASC')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function show(Contract $contract)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function edit(Contract $contract)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Contract $contract)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Contract  $contract
     * @return \Illuminate\Http\Response
     */
    public function destroy(Contract $contract)
    {
        //
    }
}
