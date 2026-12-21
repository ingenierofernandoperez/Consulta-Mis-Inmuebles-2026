<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Zone;
use App\Exports\ZoneExport;
use App\Imports\ZoneImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Zone\StoreRequest;
use App\Http\Requests\Zone\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class ZoneController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function viewany()
    {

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
            $zones = Zone::all();
            return Datatables::of($zones)->addIndexColumn()
                ->addColumn('action', function($zone){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.zone.show", $zone).'" data-zone="'.$zone.'" data-code="'.$zone->code.'" data-id="'.$zone->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.zone.edit", $zone).'" data-zone="'.$zone.'" data-code="'.$zone->code.'" data-id="'.$zone->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$zone->name.'" data-zone="'.$zone.'" data-id="'.$zone->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.zone.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Zone::class);
        return view('theme.backoffice.pages.zone.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Zone $zone)
    {
        $zone = $zone->store($request);
        $zone->save();
        alert()->success('Éxito','La zona se ha creado.');
        return redirect()->route('backoffice.zone.show', $zone);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Zone  $zone
     * @return \Illuminate\Http\Response
     */
    public function show(Zone $zone)
    {
        $this->authorize('view',$zone);
        return view('theme.backoffice.pages.zone.show', [
            'zone' => $zone,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Zone  $zone
     * @return \Illuminate\Http\Response
     */
    public function edit(Zone $zone)
    {
        $this->authorize('update', $zone);
        return view('theme.backoffice.pages.zone.edit', [
            'zone' => $zone,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Zone  $zone
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Zone $zone)
    {
        $zone->my_update($request);
        $zone->update();
        alert()->success('Éxito','La zona se ha actualizado.');
        return redirect()->route('backoffice.zone.show', $zone);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Zone  $zone
     * @return \Illuminate\Http\Response
     */
    public function destroy(Zone $zone)
    {
        $this->authorize('delete', $zone);
        $zone->delete();
        return response()->json(['success' => true, 'message' => "Zona eliminada exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\Zone::class, 'Zonas', 'backoffice.zone.index', 'backoffice.zone.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\Zone::class, 'backoffice.zone.index', 'Zonas', $id);
    }

    public function forcedelete(Zone $zone)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.zone.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ZoneExport, 'Zonas.xlsx');
        return redirect()->route('backoffice.zone.index');
        alert('Éxito','Zonas exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.zone.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ZoneImport, $request->file('excel'));
        return redirect()->route('backoffice.zone.index');
        alert('Éxito','Zonas importadas','success');
    }
}
