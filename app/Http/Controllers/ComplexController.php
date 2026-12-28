<?php

namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Neighborhood;
use App\Models\TypeComplex;
use App\Models\Complex;
use App\Models\User;
use App\Exports\ComplexExport;
use App\Imports\ComplexImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Complex\StoreRequest;
use App\Http\Requests\Complex\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class ComplexController extends Controller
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
    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $complexes = Complex::select(
                'complexes.id',
                'complexes.complex_code',
                'complexes.active',
                'complexes.deleted_at',
                'countries.country_name',
                'states.state_name',
                'cities.city_name',
                'neighborhoods.neighborhood_name',
                'type_complexes.name AS type',
                'complexes.complex_name'
            )
            ->join('countries', 'complexes.country_code', '=', 'countries.country_code')
            ->join('states', 'complexes.state_code', '=', 'states.state_code')
            ->join('cities', 'complexes.city_code', '=', 'cities.city_code')
            ->join('neighborhoods', 'complexes.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
            ->join('type_complexes', 'complexes.type_complex_id', '=', 'type_complexes.id')
            ->orderBy('complexes.complex_name', 'ASC')
            ->get();
            return Datatables::of($complexes)->addIndexColumn()
                ->addColumn('action', function($complex){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.complex.show", $complex).'" data-complex"'.$complex.'" data-code="'.$complex->complex_code.'" data-id="'.$complex->id.'" class="dt-button text-black" title="Ver"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                    $actions .= '<a href="'.route("backoffice.complex.edit", $complex).'" data-complex"'.$complex.'" data-code="'.$complex->complex_code.'" data-id="'.$complex->id.'" class="dt-button text-black" title="Editar"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                    $actions .= '<a '.(($complex->deleted_at != NULL) ? 'href="'.route("backoffice.complex.restore", $complex->slug).'"' : 'javascript:void(0)').' data-complex"'.$complex.'" data-fullname="'.$complex->fullname.'" data-code="'.$complex->complex_code.'" data-id="'.$complex->id.'" data-slug="'.$complex->slug.'" '.(($complex->deleted_at == NULL) ? 'class="dt-button text-black" disabled readonly' : 'class="dt-button text-black botonRestaurar"').'>'.(($complex->deleted_at != NULL) ? '<i class="material-icons" style="font-size: 15px;" title="Restaurar">restore</i>' : '<i class="material-icons" style="font-size: 15px;" title="Activo">check</i>').'</a>';
                    $actions .= '<a href="javascript:void(0)" data-complex_name="'.$complex->complex_name.'" data-complex"'.$complex.'" data-id="'.$complex->id.'" data-slug="'.$complex->slug.'" class="dt-button text-black botonEliminar"  title="Eliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])->make(true)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }
        return view('theme.backoffice.pages.complex.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.complex.create', [
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::orderBy('state_name', 'ASC')->get(),
            'cities' => collect(),
            'neighborhoods' => Neighborhood::select('neighborhood_name','neighborhood_code','id')->orderBy('neighborhood_name', 'ASC')->get(),
            'type_complexes' => TypeComplex::select('name', 'id')->orderBy('name', 'ASC')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Complex $complex)
    {
        $complex = $complex->store($request);
        return redirect()->route('backoffice.complex.show', $complex);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Http\Response
     */
    public function show(Complex $complex)
    {
        $this->authorize('view', $complex);
        return view('theme.backoffice.pages.complex.show', [
            'complex' => $complex,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::all(),
            'cities' => City::all(),
            'neighborhoods' => Neighborhood::all(),
            'type_complexes' => TypeComplex::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Http\Response
     */
    public function edit(Complex $complex)
    {
        $this->authorize('update', $complex);
        return view('theme.backoffice.pages.complex.edit', [
            'complex' => $complex,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::orderBy('state_name', 'ASC')->get(),
            'cities' => !empty($complex->state_code)
                ? City::where('state_code', $complex->state_code)->orderBy('city_name', 'ASC')->get()
                : collect(),
            'neighborhoods' => Neighborhood::select('neighborhood_name','neighborhood_code','id')->orderBy('neighborhood_name', 'ASC')->get(),
            'type_complexes' => TypeComplex::select('name', 'id')->orderBy('name', 'ASC')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Complex $complex)
    {
        $complex->my_update($request);
        return redirect()->route('backoffice.complex.show',$complex);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Http\Response
     */
    public function destroy(Complex $complex)
    {
        $this->authorize('delete', $complex);
        $complex->delete();
        return response()->json(['success' => true, 'message' => "Complejo eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Complex::class, 'Conjuntos y Complejos', 'backoffice.complex.index', 'backoffice.complex.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Complex::class, 'backoffice.complex.index', 'Conjuntos y Complejos', $id);
    }

    public function forcedelete(Complex $complex)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.complex.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.complex.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.complex.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ComplexImport, $request->file('excel'));
        return redirect()->route('backoffice.complex.index');
        alert('Éxito','Complejos importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ComplexExport, 'Complejos.xlsx');
       return redirect()->route('backoffice.complex.index');
        alert('Éxito','Complejos exportados','success');
    }

    public function states($country_id)
    {
      $country_id = State::where('country_code', $country_id)->orderBy("country_name")->get();
      return $country_id;
    }

    public function cities($state_id)
    {
      $state_id = City::where('state_code', $state_id)->orderBy("city_name")->get();
      return $state_id;
    }

    public function inspections($city_id)
    {
      $city_id = Inspection::where('city_code', $city_id)->orderBy("inspection_name")->get();
      return $city_id;
    }

    public function neighborhoods($neighborhood_id)
    {
      $neighborhood_id = Neighborhood::where('inspection_code', $inspection_id)->orderBy("neighborhood_name")->get();
      return $neighborhood_id;
    }
}
