<?php
namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\User;
use App\Exports\CountryExport;
use App\Imports\CountryImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Country\StoreRequest;
use App\Http\Requests\Country\UpdateRequest;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class CountryController extends Controller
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
    public function index(Request $request, Country $country)
    {
        $this->authorize('index', Role::class);
        if ($request->ajax()) {
            $countries = Country::select(
                'countries.id',
                'countries.country_name',
                'countries.country_code',
                'countries.flag',
                'countries.created_at',
                'countries.updated_at',
                'countries.deleted_at',
                DB::raw('CONCAT("(",currencies.iso,")"," - ",currencies.name) AS moneda')
            )
            ->join('currencies', 'countries.country_code', '=', 'currencies.country_code')
            ->get();
            return Datatables::of($countries)->addIndexColumn()
                ->addColumn('action', function($country){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.country.show", $country).'" data-country="'.$country.'" data-code="'.$country->code.'" data-id="'.$country->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.country.edit", $country).'" data-country="'.$country.'" data-code="'.$country->code.'" data-id="'.$country->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$country->country_name.'" data-country="'.$country.'" data-id="'.$country->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.country.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Country::class);
        return view('theme.backoffice.pages.country.create', [
            'countries' => Country::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Country $country)
    {
        $country = $country->store($request);
        if ($request->hasFile('flag') && $request->file('flag')->isValid()) {
            $str = [' ',',','.','ñ','Ñ','ü','Ü','á','é','í','ó','ú'];
            $rplc = ['-','','','n','n','u','u','a','e','i','o','u'];
            $flag = $request->file('flag');
            $routeImageFlag = public_path('images/countries/flags');
            if (!\Illuminate\Support\Facades\File::isDirectory($routeImageFlag)) { \Illuminate\Support\Facades\File::makeDirectory($routeImageFlag, 0755, true); }
            $newNameFlag = strtolower(str_replace($str, $rplc, $country->country_name . '.' . $flag->getClientOriginalExtension()));
            $moved = $flag->move($routeImageFlag, $newNameFlag);
            \App\Support\BackofficeCrudHelper::safeResize($moved, 200, 100);
            $country->flag = $newNameFlag;
            $country->save();
        }
        alert()->success('Éxito', 'País creado correctamente.');
        return redirect()->route('backoffice.country.show', $country);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Country  $country
     * @return \Illuminate\Http\Response
     */
    public function show(Country $country)
    {
        $this->authorize('view', $country);
        return view('theme.backoffice.pages.country.show', [
            'country' => $country,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Country  $country
     * @return \Illuminate\Http\Response
     */
    public function edit(Country $country)
    {
        $this->authorize('update', $country);
        return view('theme.backoffice.pages.country.edit', [
            'country' => $country,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Country  $country
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Country $country)
    {
        $country->my_update($request);
        if ($request->hasFile('flag'))
        {
            $str = [' ',',','.','ñ','Ñ','ü','Ü','á','é','í','ó','ú'];
            $rplc =['-','','','n','n','u','u','a','e','i','o','u'];
            $flag = $request->file('flag');
            $routeImageFlag = 'images/countries/flags/';
            $extensionFlag = strtolower($flag->getClientOriginalExtension());
            $newNameFlag = strtolower(str_replace($str, $rplc, $country->country_name).".".$extensionFlag);
            $country->flag = $newNameFlag;
            $nameFlag = $flag->move($routeImageFlag, $newNameFlag);
            \App\Support\BackofficeCrudHelper::safeResize($nameFlag, 200, 100);
        }
        $country->update();
        return redirect()->route('backoffice.country.show',$country);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Country  $country
     * @return \Illuminate\Http\Response
     */
    public function destroy(Country $country)
    {
        $this->authorize('delete', $country);
        $country->delete();
        return response()->json(['success' => true, 'message' => "País eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Country::class, 'Países', 'backoffice.country.index', 'backoffice.country.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Country::class, 'backoffice.country.index', 'Países', $id);
    }

    public function forcedelete(Country $country)
    {
        /*
        $flag = $country->flag;
        $flag_path = 'images/countries/flags/'.$flag;
        if(File::exists($flag_path))
        {
            File::delete($flag_path);
        }
        */
    }

    public function print()
    {
        return redirect()->route('backoffice.country.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.country.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.country.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CountryImport, $request->file('excel'));
        return redirect()->route('backoffice.country.index');
        alert('Éxito','Países importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CountryExport, 'Países.xlsx');
        return redirect()->route('backoffice.country.index');
        alert('Éxito','Países exportados','success');
    }
}
