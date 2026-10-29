<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeComplex;
use App\Exports\TypeComplexExport;
use App\Imports\TypeComplexImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeComplex\StoreRequest;
use App\Http\Requests\TypeComplex\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TypeComplexController extends Controller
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
            $typecomplexes = TypeComplex::all();
            return Datatables::of($typecomplexes)->addIndexColumn()
                ->addColumn('action', function($typecomplex){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typecomplex.show", $typecomplex).'" data-typecomplex="'.$typecomplex.'" data-code="'.$typecomplex->code.'" data-id="'.$typecomplex->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typecomplex.edit", $typecomplex).'" data-typecomplex="'.$typecomplex.'" data-code="'.$typecomplex->code.'" data-id="'.$typecomplex->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typecomplex->name.'" data-typecomplex="'.$typecomplex.'" data-id="'.$typecomplex->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typecomplex.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeComplex::class);
        return view('theme.backoffice.pages.typecomplex.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeComplex $typecomplex)
    {
        $typecomplex = $typecomplex->store($request);
        $typecomplex->save();
        alert()->success('Éxito','El tipo de complejo se ha creado.');
        return redirect()->route('backoffice.typecomplex.show', $typecomplex);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeComplex  $typeComplex
     * @return \Illuminate\Http\Response
     */
    public function show(TypeComplex $typecomplex)
    {
        $this->authorize('view',$typecomplex);
        return view('theme.backoffice.pages.typecomplex.show', [
            'typecomplex' => $typecomplex,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeComplex  $typeComplex
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeComplex $typecomplex)
    {
        $this->authorize('update', $typecomplex);
        return view('theme.backoffice.pages.typecomplex.edit', [
            'typecomplex' => $typecomplex,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeComplex  $typeComplex
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeComplex $typecomplex)
    {
        $typecomplex->my_update($request);
        $typecomplex->update();
        alert()->success('Éxito','El tipo de complejo se ha actualizado.');
        return redirect()->route('backoffice.typecomplex.show', $typecomplex);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeComplex  $typeComplex
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeComplex $typecomplex)
    {
        $this->authorize('delete', $typecomplex);
        $typecomplex->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Complejo eliminado exitosamente."], 200);
    }

    public function restore(TypeComplex $typecomplex, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typecomplex.restore', [
            'typecomplexes' => TypeComplex::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeComplex $typecomplex, User $user)
    {
        $this->authorize('make-restore-typecomplex', $user);
        $typecomplex->restore();
        alert('Éxito','Tipo de Complejo','success');
        return redirect()->route('backoffice.typecomplex.index');
    }

    public function forcedelete(TypeComplex $typecomplex)
    {
        //
    }

    public function print(TypeComplex $typecomplex)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeComplexExport, 'Tipo de Complejos.xlsx');
        return redirect()->route('backoffice.typecomplex.index');
        alert('Éxito','Tipo de Complejos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typecomplex.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeComplexImport, $request->file('excel'));
        return redirect()->route('backoffice.typecomplex.index');
        alert('Éxito','Tipo de Complejos importados','success');
    }
}
