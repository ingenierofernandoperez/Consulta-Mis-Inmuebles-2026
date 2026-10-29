<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeAttribute;
use App\Exports\TypeAttributeExport;
use App\Imports\TypeAttributeImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeAttribute\StoreRequest;
use App\Http\Requests\TypeAttribute\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TypeAttributeController extends Controller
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
            $typeattributes = TypeAttribute::all();
            return Datatables::of($typeattributes)->addIndexColumn()
                ->addColumn('action', function($typeattribute){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeattribute.show", $typeattribute).'" data-typeattribute="'.$typeattribute.'" data-code="'.$typeattribute->code.'" data-id="'.$typeattribute->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeattribute.edit", $typeattribute).'" data-typeattribute="'.$typeattribute.'" data-code="'.$typeattribute->code.'" data-id="'.$typeattribute->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeattribute->name.'" data-typeattribute="'.$typeattribute.'" data-id="'.$typeattribute->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeattribute.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeAttribute::class);
        return view('theme.backoffice.pages.typeattribute.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeAttribute $typeattribute)
    {
        $typeattribute = $typeattribute->store($request);
        $typeattribute->save();
        alert()->success('Éxito','El tipo de atributo se ha creado.');
        return redirect()->route('backoffice.typeattribute.show', $typeattribute);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeAttribute  $typeAttribute
     * @return \Illuminate\Http\Response
     */
    public function show(TypeAttribute $typeattribute)
    {
        $this->authorize('view',$typeattribute);
        return view('theme.backoffice.pages.typeattribute.show', [
            'typeattribute' => $typeattribute,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeAttribute  $typeAttribute
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeAttribute $typeattribute)
    {
        $this->authorize('update', $typeattribute);
        return view('theme.backoffice.pages.typeattribute.edit', [
            'typeattribute' => $typeattribute,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeAttribute  $typeAttribute
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeAttribute $typeattribute)
    {
        $typeattribute->my_update($request);
        $typeattribute->update();
        alert()->success('Éxito','El tipo de atributo se ha actualizado.');
        return redirect()->route('backoffice.typeattribute.show', $typeattribute);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeAttribute  $typeAttribute
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeAttribute $typeattribute)
    {
        $this->authorize('delete', $typeattribute);
        $typeattribute->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Atributo eliminado exitosamente."], 200);
    }

    public function restore(TypeAttribute $typeattribute, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typeattribute.restore', [
            'typeattributes' => TypeAttribute::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeAttribute $typeattribute, User $user)
    {
        $this->authorize('make-restore-typeattribute', $user);
        $typeattribute->restore();
        alert('Éxito','Tipo de Atributo restaurado','success');
        return redirect()->route('backoffice.typeattribute.index');
    }

    public function forcedelete(TypeAttribute $typeattribute)
    {
        //
    }

    public function print(TypeAttribute $typeattribute)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeAttributeExport, 'Tipo de Atributos.xlsx');
        return redirect()->route('backoffice.typeattribute.index');
        alert('Éxito','Tipo de Atributos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeattribute.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeAttributeImport, $request->file('excel'));
        return redirect()->route('backoffice.typeattribute.index');
        alert('Éxito','Tipo de Atributos importados','success');
    }
}
