<?php
namespace App\Http\Controllers;
use App\Models\City;
use App\Models\Company;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeDirection;
use App\Models\User;
use App\Exports\CompanyExport;
use App\Imports\CompanyImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Company\StoreRequest;
use App\Http\Requests\Company\UpdateRequest;
use App\Models\TypeCompany;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewany()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Company $company)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $companies = Company::select(
                'companies.id',
                'companies.name',
                'companies.slug',
                'companies.nit',
                'companies.slogan',
                'companies.complement',
                'companies.numeral',
                'companies.stripe',
                'companies.address',
                'companies.latitude',
                'companies.longitude',
                'companies.map_link',
                'companies.map_code',
                'companies.phone',
                'companies.email',
                'companies.url',
                'companies.zipcode',
                'companies.description',
                'companies.long_logo',
                'companies.short_logo',
                'companies.rut',
                'type_companies.name AS typecompany',
                'users.name AS contact',
                'companies.created_at',
                'companies.updated_at',
                'companies.deleted_at',
                'countries.country_name',
                'states.state_name',
                'cities.city_name',
                'type_directions.name AS typedirection'
            )
            ->join('type_companies', 'companies.type_company_id', '=', 'type_companies.id')
            ->join('users', 'companies.contact_id', '=', 'users.id')
            ->join('countries', 'companies.country_id', '=', 'countries.country_code')
            ->join('states', 'companies.state_id', '=', 'states.state_code')
            ->join('cities', 'companies.city_id', '=', 'cities.city_code')
            ->join('type_directions', 'companies.type_direction_id', '=', 'type_directions.id')
            ->get();
            return Datatables::of($companies)->addIndexColumn()
                ->addColumn('action', function($company){
                    $actions = '<div class="divAcciones"><a href="'.route("backoffice.company.show", $company->id).'"><button class="dt-button text-green" tabindex="0" aria-controls="companies" type="button"><span>Ver</span></button></a>';
                    $actions .= '<a href="'.route("backoffice.company.edit", $company->id).'"><button class="dt-button text-black" tabindex="1" aria-controls="companies" type="button"><span>Editar</span></button></a>';
                    $actions .= '<a href="javascript:void(0)"><button onclick="javascript:enviar_formulario()" id="'.$company->id.'" name="delete-company" class="dt-button text-red" tabindex="2" aria-controls="companies" type="button"><span>Eliminar</span></button></a></div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.company.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Company::class);
        return view('theme.backoffice.pages.company.create', [
            'companies' => DB::table('countries')
            ->select('country_name', 'country_code', 'flag')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'countries' => Country::all(),
            'states' => State::all(),
            'cities' => City::all(),
            'type_companies' => TypeCompany::all(),
            'type_directions' => TypeDirection::all(),
            'contacts' => User::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Company $company)
    {
        $company = $company->store($request);
        if ($request->hasFile('long_logo'))
        {
            $mainLong_Logo = $request->file('long_logo');
            $nameLong_Logo = $request->nit.'.'.$mainLong_Logo->getClientOriginalExtension();
            $routeImageLong_Logo = 'images/companies/long_logo/';
            $companyLong_Logo = $mainLong_Logo->move($routeImageLong_Logo, $nameLong_Logo);
            Image::make($companyLong_Logo)->resize(1920, 1080, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($companyLong_Logo);
            $company->long_logo = $nameLong_Logo;
        }
        if ($request->hasFile('short_logo'))
        {
            $mainShort_Logo = $request->file('short_logo');
            $nameShort_Logo = $request->nit.'.'.$mainShort_Logo->getClientOriginalExtension();
            $routeImageShort_Logo = 'images/companies/short_logo/';
            $companyShort_Logo = $mainShort_Logo->move($routeImageShort_Logo, $nameShort_Logo);
            Image::make($companyShort_Logo)->resize(640, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($companyShort_Logo);
            $company->short_logo = $nameShort_Logo;
        }
        if ($request->hasFile('rut'))
        {
            $mainRut = $request->file('rut');
            $nameRut = $request->nit.'.'.$mainRut->getClientOriginalExtension();
            $routeImageRut = 'archives/companies/archives/rut/';
            $companyRut = $mainRut->move($routeImageRut, $nameRut);
            $company->rut = $nameRut;
        }
        $company->save();
        alert()->success('Éxito','La compañía se ha creado.');
        return redirect()->route('backoffice.company.show', $company);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function show(Company $company)
    {
        $this->authorize('view', $company);
        return view('theme.backoffice.pages.company.show', [
            'company' => $company,
            'countries' => Country::all(),
            'states' => State::all(),
            'cities' => City::all(),
            'type_companies' => TypeCompany::all(),
            'type_directions' => TypeDirection::all(),
            'contacts' => User::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function edit(Company $company)
    {
        $this->authorize('update', $company);
        return view('theme.backoffice.pages.company.edit', [
            'company' => $company,
            'countries' => Country::all(),
            'states' => State::all(),
            'cities' => City::all(),
            'type_companies' => TypeCompany::all(),
            'type_directions' => TypeDirection::all(),
            'contacts' => User::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Company $company)
    {
        $company->my_update($request);
        if ($request->hasFile('long_logo'))
        {
            $mainLong_Logo = $request->file('long_logo');
            $nameLong_Logo = $request->nit.'.'.$mainLong_Logo->getClientOriginalExtension();
            $routeImageLong_Logo = 'images/companies/long_logo/';
            $companyLong_Logo = $mainLong_Logo->move($routeImageLong_Logo, $nameLong_Logo);
            Image::make($companyLong_Logo)->resize(1920, 1080, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($companyLong_Logo);
            $company->long_logo = $nameLong_Logo;
        }
        if ($request->hasFile('short_logo'))
        {
            $mainShort_Logo = $request->file('short_logo');
            $nameShort_Logo = $request->nit.'.'.$mainShort_Logo->getClientOriginalExtension();
            $routeImageShort_Logo = 'images/companies/short_logo/';
            $companyShort_Logo = $mainShort_Logo->move($routeImageShort_Logo, $nameShort_Logo);
            Image::make($companyShort_Logo)->resize(640, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($companyShort_Logo);
            $company->short_logo = $nameShort_Logo;
        }
        if ($request->hasFile('rut'))
        {
            $mainRut = $request->file('rut');
            $nameRut = $request->nit.'.'.$mainRut->getClientOriginalExtension();
            $routeImageRut = 'archives/companies/rut/';
            $companyRut = $mainRut->move($routeImageRut, $nameRut);
            $company->rut = $nameRut;
        }
        $company->update();
        $view = (isset($_GET['view'])) ? $_GET['view'] : null;
        return redirect()->route('backoffice.company.show',$company);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);
        $company->delete();
        alert('Éxito','Compañía eliminada', 'success')->showConfirmButton();
        return redirect()->route('backoffice.company.index');
    }

    public function restore(Company $company)
    {
        //
    }

    public function forcedelete(Company $company)
    {
        $this->authorize('forcedelete', $company);
        $long_logo = $company->long_logo;
        $long_logo_path = 'images/companies/long_logo/'.$long_logo;
        if(File::exists($long_logo_path))
        {
            File::delete($long_logo_path);
        }
        $short_logo = $company->short_logo;
        $short_logo_path = 'images/companies/short_logo/'.$short_logo;
        if(File::exists($short_logo_path))
        {
            File::delete($short_logo_path);
        }
        $rut = $company->rut;
        $rut_path = 'archives/companies/rut/'.$rut;
        if(File::exists($rut_path))
        {
            File::delete($rut_path);
        }
        $company->delete();
        alert('Éxito','Compañía eliminada', 'success')->showConfirmButton();
        return redirect()->route('backoffice.company.index');
    }

    public function print(Company $company)
    {
        //
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.company.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CompanyImport, $request->file('excel'));
        return redirect()->route('backoffice.company.index');
        alert('Éxito','Compañías importadas','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CompanyExport, 'Compañía.xlsx');
        return redirect()->route('backoffice.company.index');
        alert('Éxito','Compañías exportadas','success');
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
