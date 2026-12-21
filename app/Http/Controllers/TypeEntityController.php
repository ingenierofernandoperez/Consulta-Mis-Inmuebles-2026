<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Entity;
use App\Models\TypeEntity;
use App\Exports\TypeEntityExport;
use App\Imports\TypeEntityImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeEntity\StoreRequest;
use App\Http\Requests\TypeEntity\UpdateRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeDirection;
use DataTables;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;

class TypeEntityController extends Controller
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
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, TypeEntity $typeentity)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $typeentities = TypeEntity::all();
            return Datatables::of($typeentities)->addIndexColumn()
                ->addColumn('action', function($typeentity){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeentity.show", $typeentity).'" data-typeentity="'.$typeentity.'" data-code="'.$typeentity->code.'" data-id="'.$typeentity->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeentity.edit", $typeentity).'" data-typeentity="'.$typeentity.'" data-code="'.$typeentity->code.'" data-id="'.$typeentity->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeentity->name.'" data-typeentity="'.$typeentity.'" data-id="'.$typeentity->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeentity.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', TypeEntity::class);
        return view('theme.backoffice.pages.typeentity.create', [
            'type_entities' => TypeEntity::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeEntity $typeentity)
    {
        $typeentity = $typeentity->store($request);
        return redirect()->route('backoffice.typeentity.show', $typeentity);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeEntity  $typeentity
     * @return \Illuminate\Http\Response
     */
    public function show(TypeEntity $typeentity)
    {
        $this->authorize('view', $typeentity);
        return view('theme.backoffice.pages.typeentity.show', [
            'typeentity' => $typeentity
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeEntity  $typeentity
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeEntity $typeentity)
    {
        $this->authorize('update', $typeentity);
        return view('theme.backoffice.pages.typeentity.edit', [
            'typeentity' => $typeentity
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeEntity  $typeentity
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeEntity $typeentity)
    {
        $typeentity->my_update($request);
        return redirect()->route('backoffice.typeentity.show',$typeentity);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeEntity  $typeentity
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeEntity $typeentity)
    {
        $this->authorize('delete', $typeentity);
        $typeentity->delete();
        return response()->json(['success' => true, 'message' => "Tipo Entidad eliminada exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\TypeEntity::class, 'Tipos de Entidad', 'backoffice.typeentity.index', 'backoffice.typeentity.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\TypeEntity::class, 'backoffice.typeentity.index', 'Tipos de Entidad', $id);
    }

    public function forcedelete(TypeEntity $typeentity)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.typeentity.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.typeentity.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeentity.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeEntityImport, $request->file('excel'));
        return redirect()->route('backoffice.typeentity.index');
        alert('Éxito','Tipo de Entidades importadas','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeEntityExport, 'Tipo de Entidades.xlsx');
        return redirect()->route('backoffice.typeentity.index');
        alert('Éxito','Tipo de Entidades exportadas','success');
    }
}
