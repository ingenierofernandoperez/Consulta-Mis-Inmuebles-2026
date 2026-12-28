<?php
namespace App\Http\Controllers;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\User;
use App\Models\Inspection;
use App\Exports\InspectionExport;
use App\Imports\InspectionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Inspection\StoreRequest;
use App\Http\Requests\Inspection\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\DB;

class InspectionController extends Controller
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
    public function index(Request $request, Inspection $inspection)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $inspections = Inspection::select(
                'inspections.id',
                'inspections.inspection_name',
                'inspections.inspection_code',
                'inspections.created_at',
                'inspections.updated_at',
                'inspections.deleted_at',
                'countries.country_name',
                'states.state_name',
                'cities.city_name',
            )
            ->join('countries', 'inspections.country_code', '=', 'countries.country_code')
            ->join('states', 'inspections.state_code', '=', 'states.state_code')
            ->join('cities', 'inspections.city_code', '=', 'cities.city_code')
            ->orderBy('inspections.inspection_name')
            ->get();
            return Datatables::of($inspections)->addIndexColumn()
                ->addColumn('action', function($inspection){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.inspection.show", $inspection).'" data-inspection="'.$inspection.'" data-code="'.$inspection->code.'" data-id="'.$inspection->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.inspection.edit", $inspection).'" data-inspection="'.$inspection.'" data-code="'.$inspection->code.'" data-id="'.$inspection->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$inspection->inspection_name.'" data-inspection="'.$inspection.'" data-id="'.$inspection->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.inspection.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);
        return view('theme.backoffice.pages.inspection.create', [
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::orderBy('state_name', 'ASC')->get(),
            'cities' => collect(),
            'inspections' => Inspection::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Inspection $inspection)
    {
        $inspection = $inspection->store($request);
        return redirect()->route('backoffice.inspection.show', $inspection);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function show(Inspection $inspection)
    {
        $this->authorize('view', $inspection);
        return view('theme.backoffice.pages.inspection.show', [
            'inspection' => $inspection,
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
     * @param  \App\Models\Inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function edit(Inspection $inspection)
    {
        $this->authorize('update', $inspection);
        return view('theme.backoffice.pages.inspection.edit', [
            'inspection' => $inspection,
            'countries' => DB::table('countries')
            ->where('country_code', '=', 'COL')
            ->limit(1)
            ->get(),
            'states' => State::orderBy('state_name', 'ASC')->get(),
            'cities' => !empty($inspection->state_code)
                ? City::where('state_code', $inspection->state_code)->orderBy('city_name', 'ASC')->get()
                : collect(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Inspection $inspection)
    {
        $inspection->my_update($request);
        return redirect()->route('backoffice.inspection.show',$inspection);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function destroy(Inspection $inspection)
    {
        $this->authorize('delete', $inspection);
        $inspection->delete();
        return response()->json(['success' => true, 'message' => "Corregimiento eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Inspection::class, 'Comunas / Inspecciones', 'backoffice.inspection.index', 'backoffice.inspection.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Inspection::class, 'backoffice.inspection.index', 'Comunas / Inspecciones', $id);
    }

    public function forcedelete(Inspection $inspection)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.inspection.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.inspection.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.inspection.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new InspectionImport, $request->file('excel'));
        return redirect()->route('backoffice.inspection.index');
        alert('Éxito','Corregimientos importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new InspectionExport, 'Corregimientos.xlsx');
        return redirect()->route('backoffice.inspection.index');
        alert('Éxito','Corregimientos exportados','success');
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

    public function inspections($city_id)
    {
      $city_id = City::where('city_code', $city_id)->orderBy("inspection_name")->get();
      return $city_id;
    }
}
