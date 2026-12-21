<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeArea;
use App\Exports\TypeAreaExport;
use App\Imports\TypeAreaImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeArea\StoreRequest;
use App\Http\Requests\TypeArea\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TypeAreaController extends Controller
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
            $typeareas = TypeArea::all();
            return Datatables::of($typeareas)->addIndexColumn()
                ->addColumn('action', function($typearea){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typearea.show", $typearea).'" data-typearea="'.$typearea.'" data-code="'.$typearea->code.'" data-id="'.$typearea->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typearea.edit", $typearea).'" data-typearea="'.$typearea.'" data-code="'.$typearea->code.'" data-id="'.$typearea->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typearea->name.'" data-typearea="'.$typearea.'" data-id="'.$typearea->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typearea.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeArea::class);
        return view('theme.backoffice.pages.typearea.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeArea $typearea)
    {
        $typearea = $typearea->store($request);
        $typearea->save();
        alert()->success('Éxito','El tipo de dirección se ha creado.');
        return redirect()->route('backoffice.typearea.show', $typearea);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeArea  $typeArea
     * @return \Illuminate\Http\Response
     */
    public function show(TypeArea $typearea)
    {
        $this->authorize('view',$typearea);
        return view('theme.backoffice.pages.typearea.show', [
            'typearea' => $typearea,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeArea  $typeArea
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeArea $typearea)
    {
        $this->authorize('update', $typearea);
        return view('theme.backoffice.pages.typearea.edit', [
            'typearea' => $typearea,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeArea  $typeArea
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeArea $typearea)
    {
        $typearea->my_update($request);
        $typearea->update();
        alert()->success('Éxito','El tipo de dirección se ha actualizado.');
        return redirect()->route('backoffice.typearea.show', $typearea);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeArea  $typeArea
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeArea $typearea)
    {
        $this->authorize('delete', $typearea);
        $typearea->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Área eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\TypeArea::class, 'Tipos de Área', 'backoffice.typearea.index', 'backoffice.typearea.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\TypeArea::class, 'backoffice.typearea.index', 'Tipos de Área', $id);
    }

    public function forcedelete(TypeArea $typearea)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.typearea.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeAreaExport, 'Tipo de Direcciones.xlsx');
        return redirect()->route('backoffice.typearea.index');
        alert('Éxito','Tipo de Direcciones exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typearea.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeAreaImport, $request->file('excel'));
        return redirect()->route('backoffice.typearea.index');
        alert('Éxito','Tipo de Direcciones importadas','success');
    }
}
