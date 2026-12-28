<?php
namespace App\Http\Controllers;
use App\Models\City;
use App\Models\Agency;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeDirection;
use App\Models\User;
use App\Exports\AgencyExport;
use App\Imports\AgencyImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Agency\StoreRequest;
use App\Http\Requests\Agency\UpdateRequest;
use App\Models\Bank;
use App\Models\TypeAgency;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class AgencyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewAny()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Agency $agency)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $agencies = Agency::select(
                'agencies.id',
                'agencies.code',
                'agencies.name',
                'agencies.nit',
                'agencies.movil',
                'agencies.phone',
                'agencies.email',
                'agencies.url',
                'agencies.long_logo',
                'agencies.short_logo',
                'agencies.rut',
                'agencies.deleted_at'
            )
            ->get();
            return Datatables::of($agencies)->addIndexColumn()
                ->addColumn('action', function($agency){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.agency.show", $agency).'" data-agency="'.$agency.'" data-code="'.$agency->code.'" data-id="'.$agency->id.'" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                    $actions .= '<a href="'.route("backoffice.agency.edit", $agency).'" data-agency="'.$agency.'" data-code="'.$agency->code.'" data-id="'.$agency->id.'" class="dt-button text-black"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                    $actions .= '<a '.(($agency->deleted_at != null) ? 'href="'.route("backoffice.agency.restore", $agency).'"' : 'javascript:void(0)').' data-agency="'.$agency.'" data-code="'.$agency->code.'" data-slug="'.$agency->slug.'" data-id="'.$agency->id.'" data="'.$agency.'" data-agent="'.$agency->agent.'" data-main_photo="'.$agency->main_photo.'"
                '.(($agency->deleted_at == NULL) ? 'class="dt-button text-black" disabled readonly' : 'class="dt-button text-black botonRestaurar"').' data-slug="'.$agency->slug.'" data-agent="'.$agency->agent.'" data-main_photo="'.$agency->main_photo.'">'.(($agency->deleted_at != NULL) ? '<i class="material-icons" style="font-size: 15px;" title="Restaurar">restore</i>' : '<i class="material-icons" style="font-size: 15px;" title="Activo">check</i>').'</a>';
                $actions .= '<a href="javascript:void(0)" data-code="'.$agency->code.'" data-agency="'.$agency.'" data-id="'.$agency->id.'" data-slug="'.$agency->slug.'" data-agent="'.$agency->agent.'" data-main_photo="'.$agency->main_photo.'" title="Eliminar" class="dt-button text-black botonEliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
                $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.agency.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Agency::class);
        Bank::seedColombiaBanks(false);
        return view('theme.backoffice.pages.agency.create', [
            'ceos' => User::where('active', '=', 'Si')->get(),
            'countries' => DB::table('countries')
            ->select('country_name', 'country_code', 'flag')
            ->where('country_code', '=', 'COL')
            ->orWhere('active', '=', 'Si')
            ->limit(1)
            ->get(),
            'states' => State::where('active', '=', 'Si')->get(),
            'cities' => City::where('active', '=', 'Si')->get(),
            'banks' => Bank::where('active', '=', 'Si')->orderBy('name', 'ASC')->get(),
            'type_agencies' => TypeAgency::where('active', '=', 'Si')->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')->get(),
            'type_accounts_banks' => DB::table('type_accounts_banks')->where('active', '=', 'Si')->get(),
            'contacts' => User::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Agency $agency)
    {
        $agency = $agency->store($request);
        if ($request->hasFile('long_logo'))
        {
            $mainLong_Logo = $request->file('long_logo');
            $nameLong_Logo = $request->nit.'.'.$mainLong_Logo->getClientOriginalExtension();
            $routeImageLong_Logo = 'images/agencies/long_logo/';
            $agencyLong_Logo = $mainLong_Logo->move($routeImageLong_Logo, $nameLong_Logo);
            \App\Support\BackofficeCrudHelper::safeResize($agencyLong_Logo, 300, null);
            $agency->long_logo = $nameLong_Logo;
        }
        if ($request->hasFile('short_logo'))
        {
            $mainShort_Logo = $request->file('short_logo');
            $nameShort_Logo = $request->nit.'.'.$mainShort_Logo->getClientOriginalExtension();
            $routeImageShort_Logo = 'images/agencies/short_logo/';
            $agencyShort_Logo = $mainShort_Logo->move($routeImageShort_Logo, $nameShort_Logo);
            \App\Support\BackofficeCrudHelper::safeResize($agencyShort_Logo, 300, null);
            $agency->short_logo = $nameShort_Logo;
        }
        if ($request->hasFile('rut'))
        {
            $mainRut = $request->file('rut');
            $nameRut = $request->nit.'.'.$mainRut->getClientOriginalExtension();
            $routeImageRut = 'archives/agencies/rut/';
            $agencyRut = $mainRut->move($routeImageRut, $nameRut);
            $agency->rut = $nameRut;
        }
        $agency->save();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.agency.show', $agency);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function show($agency)
    {
        $record = ($agency instanceof Agency)
            ? $agency
            : Agency::withTrashed()->findOrFail((int) $agency);

        $this->authorize('view', $record);

        $record->loadMissing([
            'country',
            'state',
            'city',
            'bank',
            'type_account_bank',
            'type_direction',
            'ceo',
            'type_agency',
            'contact_user',
        ]);

        $stats = [
            'properties_active' => 0,
            'properties_total' => 0,
            'contracts_total' => 0,
            'signatures_total' => 0,
            'inventories_total' => 0,
            'gateways_active' => 0,
            'agents_active' => 0,
        ];

        try {
            $stats['properties_total'] = \App\Models\Property::count();
            $stats['properties_active'] = \App\Models\Property::where('active', 'Si')->count();
        } catch (\Throwable $e) {}
        try {
            $stats['contracts_total'] = \App\Models\LegalContract::where(function ($q) use ($record) {
                $q->where('agency_id', $record->id)->orWhereNull('agency_id');
            })->count();
        } catch (\Throwable $e) {}
        try {
            $stats['signatures_total'] = \App\Models\SignatureEnvelope::where(function ($q) use ($record) {
                $q->where('agency_id', $record->id)->orWhereNull('agency_id');
            })->count();
        } catch (\Throwable $e) {}
        try {
            $stats['inventories_total'] = \App\Models\Inventory::where(function ($q) use ($record) {
                $q->where('agency_id', $record->id)->orWhereNull('agency_id');
            })->count();
        } catch (\Throwable $e) {}
        try {
            $stats['gateways_active'] = \App\Models\PaymentGateway::where('active', 'Si')->count();
        } catch (\Throwable $e) {}
        try {
            $stats['agents_active'] = User::where('active', 'Si')
                ->whereHas('roles', function ($q) {
                    $q->where('roles.slug', config('app.agente_role', 'agente'));
                })->count();
        } catch (\Throwable $e) {}

        return view('theme.backoffice.pages.agency.show', [
            'agency' => $record,
            'stats' => $stats,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function edit(Agency $agency)
    {
        $this->authorize('update', $agency);
        Bank::seedColombiaBanks(false);
        return view('theme.backoffice.pages.agency.edit', [
            'agency' => $agency,
            'ceos' => User::where('active', '=', 'Si')->get(),
            'countries' => DB::table('countries')
            ->select('country_name', 'country_code', 'flag')
            ->where('country_code', '=', 'COL')
            ->orWhere('active', '=', 'Si')
            ->limit(1)
            ->get(),
            'states' => State::where('active', '=', 'Si')->get(),
            'cities' => City::where('active', '=', 'Si')->get(),
            'banks' => Bank::where('active', '=', 'Si')->orderBy('name', 'ASC')->get(),
            'type_agencies' => TypeAgency::where('active', '=', 'Si')->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')->get(),
            'type_accounts_banks' => DB::table('type_accounts_banks')->where('active', '=', 'Si')->get(),
            'contacts' => User::where('active', '=', 'Si')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Agency $agency)
    {
        $agency->my_update($request);
        if ($request->hasFile('long_logo'))
        {
            $mainLong_Logo = $request->file('long_logo');
            $nameLong_Logo = $request->nit.'.'.$mainLong_Logo->getClientOriginalExtension();
            $routeImageLong_Logo = 'images/agencies/long_logo/';
            $agencyLong_Logo = $mainLong_Logo->move($routeImageLong_Logo, $nameLong_Logo);
            \App\Support\BackofficeCrudHelper::safeResize($agencyLong_Logo, 300, null);
            $agency->long_logo = $nameLong_Logo;
        }
        if ($request->hasFile('short_logo'))
        {
            $mainShort_Logo = $request->file('short_logo');
            $nameShort_Logo = $request->nit.'.'.$mainShort_Logo->getClientOriginalExtension();
            $routeImageShort_Logo = 'images/agencies/short_logo/';
            $agencyShort_Logo = $mainShort_Logo->move($routeImageShort_Logo, $nameShort_Logo);
            \App\Support\BackofficeCrudHelper::safeResize($agencyShort_Logo, 300, null);
            $agency->short_logo = $nameShort_Logo;
        }
        if ($request->hasFile('rut'))
        {
            $mainRut = $request->file('rut');
            $nameRut = $request->nit.'.'.$mainRut->getClientOriginalExtension();
            $routeImageRut = 'archives/agencies/rut/';
            $agencyRut = $mainRut->move($routeImageRut, $nameRut);
            $agency->rut = $nameRut;
        }
        $agency->update();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.agency.show',$agency);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function destroy(Agency $agency)
    {
        $this->authorize('delete', $agency);
        $agency->delete();
        return response()->json(['success' => true, 'message' => "Agencia eliminada exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Agency::class, 'Agencias', 'backoffice.agency.index', 'backoffice.agency.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Agency::class, 'backoffice.agency.index', 'Agencias', $id);
    }

    public function forcedelete(Agency $agency)
    {
        $this->authorize('forcedelete', $agency);
        $long_logo = $agency->long_logo;
        $long_logo_path = 'images/agencies/long_logo/'.$long_logo;
        if(File::exists($long_logo_path))
        {
            File::delete($long_logo_path);
        }
        $short_logo = $agency->short_logo;
        $short_logo_path = 'images/agencies/short_logo/'.$short_logo;
        if(File::exists($short_logo_path))
        {
            File::delete($short_logo_path);
        }
        $rut = $agency->rut;
        $rut_path = 'archives/agencies/rut/'.$rut;
        if(File::exists($rut_path))
        {
            File::delete($rut_path);
        }
        $agency->delete();
        alert('Éxito','Agencia eliminada', 'success')->showConfirmButton();
        return redirect()->route('backoffice.agency.index');
    }

    public function print()
    {
        return redirect()->route('backoffice.agency.index', ['auto_print' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.agency.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new AgencyImport, $request->file('excel'));
        return redirect()->route('backoffice.agency.index');
        alert('Éxito','Agencias importadas','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new AgencyExport, 'Agencias.xlsx');
        return redirect()->route('backoffice.agency.index');
        alert('Éxito','Agencias exportadas','success');
    }

    public function states($country_id)
    {
      $country_id = State::where('country_code', $country_id)->orderBy("state_name")->get();
      return $country_id;
    }

    public function cities($state_id)
    {
      $state_id = City::where('state_code', $state_id)->orderBy("city_name")->get();
      return $state_id;
    }
}
