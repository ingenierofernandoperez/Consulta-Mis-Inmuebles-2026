<?php

namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Inspection;
use App\Models\User;
use App\Models\Neighborhood;
use App\Exports\NeighborhoodExport;
use App\Imports\NeighborhoodImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Neighborhood\StoreRequest;
use App\Http\Requests\Neighborhood\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class NeighborhoodController extends Controller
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
            $neighborhoods = Neighborhood::select(
                'neighborhoods.id',
                'neighborhoods.neighborhood_name',
                'neighborhoods.neighborhood_code',
                'neighborhoods.description',
                'neighborhoods.created_at',
                'neighborhoods.updated_at',
                'neighborhoods.deleted_at',
                'countries.country_name',
                'states.state_name',
                'cities.city_name',
            )
            ->join('countries', 'neighborhoods.country_code', '=', 'countries.country_code')
            ->join('states', 'neighborhoods.state_code', '=', 'states.state_code')
            ->join('cities', 'neighborhoods.city_code', '=', 'cities.city_code')
            ->orderBy('neighborhoods.neighborhood_name')
            ->get();
            return Datatables::of($neighborhoods)->addIndexColumn()
                ->addColumn('action', function($neighborhood){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.neighborhood.show", $neighborhood).'" data-neighborhood="'.$neighborhood.'" data-code="'.$neighborhood->code.'" data-id="'.$neighborhood->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.neighborhood.edit", $neighborhood).'" data-neighborhood="'.$neighborhood.'" data-code="'.$neighborhood->code.'" data-id="'.$neighborhood->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$neighborhood->neighborhood_name.'" data-neighborhood="'.$neighborhood.'" data-id="'.$neighborhood->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.neighborhood.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.neighborhood.create', [
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::orderBy('state_name', 'ASC')->get(),
            'cities' => collect(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Neighborhood $neighborhood)
    {
        $neighborhood = $neighborhood->store($request);
        return redirect()->route('backoffice.neighborhood.show', $neighborhood);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Http\Response
     */
    public function show(Neighborhood $neighborhood)
    {
        $this->authorize('view', $neighborhood);
        return view('theme.backoffice.pages.neighborhood.show', [
            'neighborhood' => $neighborhood,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::all(),
            'cities' => City::all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Http\Response
     */
    public function edit(Neighborhood $neighborhood)
    {
        $this->authorize('update', $neighborhood);
        return view('theme.backoffice.pages.neighborhood.edit', [
            'neighborhood' => $neighborhood,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::orderBy('state_name', 'ASC')->get(),
            'cities' => !empty($neighborhood->state_code)
                ? City::where('state_code', $neighborhood->state_code)->orderBy('city_name', 'ASC')->get()
                : collect(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Neighborhood $neighborhood)
    {
        $neighborhood->my_update($request);
        return redirect()->route('backoffice.neighborhood.show',$neighborhood);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Neighborhood  $neighborhood
     * @return \Illuminate\Http\Response
     */
    public function destroy(Neighborhood $neighborhood)
    {
        $this->authorize('delete', $neighborhood);
        $neighborhood->delete();
        return response()->json(['success' => true, 'message' => "Barrio eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Neighborhood::class, 'Barrios', 'backoffice.neighborhood.index', 'backoffice.neighborhood.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Neighborhood::class, 'backoffice.neighborhood.index', 'Barrios', $id);
    }

    public function forcedelete(Neighborhood $neighborhood)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.neighborhood.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.neighborhood.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.neighborhood.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new NeighborhoodImport, $request->file('excel'));
        return redirect()->route('backoffice.neighborhood.index');
        alert('Éxito','Barrios importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new NeighborhoodExport, 'Barrios.xlsx');
       return redirect()->route('backoffice.neighborhood.index');
        alert('Éxito','Barrios exportados','success');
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
}
