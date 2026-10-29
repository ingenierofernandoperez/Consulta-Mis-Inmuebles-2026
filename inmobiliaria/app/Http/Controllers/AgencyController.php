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
use App\Models\TypeService;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\Auth;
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
            $auth = Auth::user();
            $agencies = Agency::select(
                'agencies.id',
                'agencies.slug',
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
            )->withTrashed();
            return Datatables::of($agencies)
                ->addIndexColumn()
                ->addColumn('slug', function($row){
                    return $row->slug;
                })
                ->addColumn('action', function($agency) use ($auth) {
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.agency.show", $agency).' data-slug='.$agency->slug.'" data-agency="'.$agency.'" data-code="'.$agency->code.'" data-id="'.$agency->id.'" title="Mostrar" class="text-black"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M1.182 12C2.122 6.88 6.608 3 12 3s9.878 3.88 10.819 9c-.94 5.12-5.427 9-10.819 9s-9.878-3.88-10.818-9M12 17a5 5 0 1 0 0-10a5 5 0 0 0 0 10m0-2a3 3 0 1 1 0-6a3 3 0 0 1 0 6"/></svg></a>';
                    $actions .= '<a href="'.route("backoffice.agency.edit", $agency).' data-slug='.$agency->slug.'" data-agency="'.$agency.'" data-code="'.$agency->code.'" data-id="'.$agency->id.'" title="Editar" class="text-black"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="m16.757 2.997l-7.466 7.466l.008 4.247l4.238-.008L21 7.24v12.758a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-16a1 1 0 0 1 1-1zm3.728-.9L21.9 3.511l-9.193 9.193l-1.412.002l-.002-1.416z"/></svg></a>';
                    $actions .= '<a '.(($agency->deleted_at != null) ? 'href="'.route("backoffice.agency.restore", $agency).'"' : 'javascript:void(0)').' title="Restaurar" data-agency="'.$agency.'" data-code="'.$agency->code.'" data-slug="'.$agency->slug.'" data-id="'.$agency->id.'" data="'.$agency.'" data-agent="'.$agency->agent.'" data-main_photo="'.$agency->main_photo.'"
                '.(($agency->deleted_at == NULL) ? 'class="text-black" disabled readonly' : 'class="text-black botonRestaurar"').' data-slug="'.$agency->slug.'" data-agent="'.$agency->agent.'" data-main_photo="'.$agency->main_photo.'">'.(($agency->deleted_at != NULL) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M4 3a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1zm4 5h8.414l-3.5 3.5l3.793 3.793l-1.414 1.414l-3.793-3.793l-3.5 3.5z"/></svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M4 3h16a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1m7.003 13l7.07-7.071l-1.413-1.414l-5.657 5.657l-2.829-2.829l-1.414 1.414z"/></svg>').'</a>';
                    $actions .= '<a href="javascript:void(0)" data-slug='.$agency->slug.'" data-code="'.$agency->code.'" data-agency="'.$agency.'" data-id="'.$agency->id.'" data-slug="'.$agency->slug.'" data-agent="'.$agency->agent.'" data-main_photo="'.$agency->main_photo.'" title="Eliminar" class="botonEliminar text-black"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M7 6V3a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v3h5v2h-2v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V8H2V6zm6.414 8l1.768-1.768l-1.414-1.414L12 12.586l-1.768-1.768l-1.414 1.414L10.586 14l-1.768 1.768l1.414 1.414L12 15.414l1.768 1.768l1.414-1.414zM9 4v2h6V4z"/></svg></a>';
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
        return view('theme.backoffice.pages.agency.create', [
            'ceos' => User::where('active', 'Si')->get(),
            'countries' => Country::where('active', 'Si')->get(),
            'states' => State::where('active', 'Si')->get(),
            'cities' => City::where('active', 'Si')->get(),
            'type_agencies' => TypeAgency::where('active', 'Si')->get(),
            'type_directions' => TypeDirection::where('active', 'Si')->get(),
            'contacts' => User::where('active', 'Si')->get(),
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
            Image::make($agencyLong_Logo)->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($agencyLong_Logo);
            $agency->long_logo = $nameLong_Logo;
        }
        if ($request->hasFile('short_logo'))
        {
            $mainShort_Logo = $request->file('short_logo');
            $nameShort_Logo = $request->nit.'.'.$mainShort_Logo->getClientOriginalExtension();
            $routeImageShort_Logo = 'images/agencies/short_logo/';
            $agencyShort_Logo = $mainShort_Logo->move($routeImageShort_Logo, $nameShort_Logo);
            Image::make($agencyShort_Logo)->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($agencyShort_Logo);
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
    public function show(Agency $agency)
    {
        $this->authorize('view', $agency);
        return view('theme.backoffice.pages.agency.show', [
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
            'type_agencies' => TypeAgency::where('active', '=', 'Si')->get(),
            'type_directions' => TypeDirection::where('active', '=', 'Si')->get(),
            'contacts' => User::where('active', '=', 'Si')->get(),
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
        return view('theme.backoffice.pages.agency.edit', [
            'agency' => $agency,
            'ceos' => User::where('active', 'Si')->get(),
            'countries' => Country::where('active', 'Si')->get(),
            'states' => State::where('active', 'Si')->get(),
            'cities' => City::where('active', 'Si')->get(),
            'banks' => Bank::where('active', 'Si')->get(),
            'type_agencies' => TypeAgency::where('active', 'Si')->get(),
            'type_services' => TypeService::where('active', 'Si')->get(),
            'type_directions' => TypeDirection::where('active', 'Si')->get(),
            'type_accounts_banks' => DB::table('type_accounts_banks')->where('active', 'Si')->get(),
            'contacts' => User::where('active', 'Si')->get(),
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
            Image::make($agencyLong_Logo)->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($agencyLong_Logo);
            $agency->long_logo = $nameLong_Logo;
        }
        if ($request->hasFile('short_logo'))
        {
            $mainShort_Logo = $request->file('short_logo');
            $nameShort_Logo = $request->nit.'.'.$mainShort_Logo->getClientOriginalExtension();
            $routeImageShort_Logo = 'images/agencies/short_logo/';
            $agencyShort_Logo = $mainShort_Logo->move($routeImageShort_Logo, $nameShort_Logo);
            Image::make($agencyShort_Logo)->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($agencyShort_Logo);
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

    public function restore(Agency $agency)
    {
        //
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

    public function print(Agency $agency)
    {
        //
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
