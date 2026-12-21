<?php
namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\State;
use App\Models\User;
use App\Models\City;
use App\Exports\CityExport;
use App\Imports\CityImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\City\StoreRequest;
use App\Http\Requests\City\UpdateRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use DataTables;

class CityController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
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
    public function index(Request $request, City $city)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $cities = City::withTrashed()->select(
                'cities.id',
                'cities.city_name',
                'cities.city_slug',
                'cities.city_code',
                'cities.flag',
                'cities.active',
                'cities.created_at',
                'cities.updated_at',
                'cities.deleted_at',
                'countries.country_name',
                'states.state_name',
            )
            ->join('countries', 'cities.country_code', '=', 'countries.country_code')
            ->join('states', 'cities.state_code', '=', 'states.state_code')
            ->get();
            return Datatables::of($cities)->addIndexColumn()
                ->addColumn('action', function($city){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.city.show", $city).'" data-city="'.$city.'" data-code="'.$city->code.'" data-id="'.$city->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.city.edit", $city).'" data-city="'.$city.'" data-code="'.$city->code.'" data-id="'.$city->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$city->city_name.'" data-city="'.$city.'" data-id="'.$city->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.city.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.city.create', [
            'cities' => City::all(),
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, City $city)
    {
        $city = $city->store($request);
        if ($request->hasFile('flag') && $request->file('flag')->isValid()) {
            $str = [' ',',','.','ñ','Ñ','ü','Ü','á','é','í','ó','ú'];
            $rplc = ['-','','','n','n','u','u','a','e','i','o','u'];
            $flag = $request->file('flag');
            $routeImageFlag = public_path('images/cities/flags');
            if (!\Illuminate\Support\Facades\File::isDirectory($routeImageFlag)) { \Illuminate\Support\Facades\File::makeDirectory($routeImageFlag, 0755, true); }
            $newNameFlag = strtolower(str_replace($str, $rplc, $city->city_name . '.' . $flag->getClientOriginalExtension()));
            $moved = $flag->move($routeImageFlag, $newNameFlag);
            \App\Support\BackofficeCrudHelper::safeResize($moved, 200, 100);
            $city->flag = $newNameFlag;
            $city->save();
        }
        alert()->success('Éxito', 'Ciudad creada correctamente.');
        return redirect()->route('backoffice.city.show', $city);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function show(City $city)
    {
        $this->authorize('view', $city);
        return view('theme.backoffice.pages.city.show', [
            'city' => $city,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function edit(City $city)
    {
        $this->authorize('update', $city);
        return view('theme.backoffice.pages.city.edit', [
            'city' => $city,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, City $city)
    {
        $city->my_update($request);
        if ($request->hasFile('flag'))
        {
            $str = [' ',',','.','ñ','Ñ','ü','Ü','á','é','í','ó','ú'];
            $rplc =['-','','','n','n','u','u','a','e','i','o','u'];
            $flag = $request->file('flag');
            $routeImageFlag = 'images/cities/flags/';
            $extensionFlag = strtolower($flag->getClientOriginalExtension());
            $newNameFlag = strtolower(str_replace($str, $rplc, $city->city_name).".".$extensionFlag);
            $city->flag = $newNameFlag;
            $nameFlag = $flag->move($routeImageFlag, $newNameFlag);
            \App\Support\BackofficeCrudHelper::safeResize($nameFlag, 200, 100);
        }
        $city->update();
        return redirect()->route('backoffice.city.show',$city);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\City  $city
     * @return \Illuminate\Http\Response
     */
    public function destroy(City $city)
    {
        $this->authorize('delete', $city);
        $city->delete();
        return response()->json(['success' => true, 'message' => "Ciudad eliminada exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\City::class, 'Ciudades', 'backoffice.city.index', 'backoffice.city.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\City::class, 'backoffice.city.index', 'Ciudades', $id);
    }

    public function forcedelete(City $city)
    {
        /*
        $flag = $city->flag;
        $flag_path = 'images/cities/flags/'.$flag;
        if(File::exists($flag_path))
        {
            File::delete($flag_path);
        }
        */
    }

    public function print()
    {
        return redirect()->route('backoffice.city.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.city.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.city.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CityImport, $request->file('excel'));
        return redirect()->route('backoffice.city.index');
        alert('Éxito','Ciudades importadas','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CityExport, 'Ciudades.xlsx');
        return redirect()->route('backoffice.city.index');
        alert('Éxito','Ciudades exportadas','success');
    }

    public function states($country_id)
    {
      $country_id = State::where('country_code', $country_id)->orderBy("inspection_name")->get();
      return $country_id;
    }

    public function cities($state_id)
    {
      $state_id = City::where('state_code', $state_id)->orderBy("city_name")->get();
      return $state_id;
    }

    public function cities_document($state_document_id)
    {
      $state_document_id = City::where('state_code', $state_document_id)->orderBy("city_name")->get();
      return $state_document_id;
    }
}
