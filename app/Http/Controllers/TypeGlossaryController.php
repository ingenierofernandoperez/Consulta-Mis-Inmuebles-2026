<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Glossary;
use App\Models\TypeGlossary;
use App\Exports\TypeGlossaryExport;
use App\Imports\TypeGlossaryImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeGlossary\StoreRequest;
use App\Http\Requests\TypeGlossary\UpdateRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeDirection;
use DataTables;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;

class TypeGlossaryController extends Controller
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
    public function index(Request $request, TypeGlossary $typeglossary)
    {
        $this->authorize('index', User::class);
        TypeGlossary::ensureTableExists();
        if ($request->ajax()) {
            $typeglossaries = TypeGlossary::all();
            return Datatables::of($typeglossaries)->addIndexColumn()
                ->addColumn('action', function($typeglossary){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeglossary.show", $typeglossary).'" data-typeglossary="'.$typeglossary.'" data-code="'.$typeglossary->code.'" data-id="'.$typeglossary->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeglossary.edit", $typeglossary).'" data-typeglossary="'.$typeglossary.'" data-code="'.$typeglossary->code.'" data-id="'.$typeglossary->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeglossary->name.'" data-typeglossary="'.$typeglossary.'" data-id="'.$typeglossary->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeglossary.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', TypeGlossary::class);
        return view('theme.backoffice.pages.typeglossary.create', [
            'type_glossaries' => TypeGlossary::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeGlossary $typeglossary)
    {
        $typeglossary = $typeglossary->store($request);
        return redirect()->route('backoffice.typeglossary.show', $typeglossary);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeGlossary  $typeglossary
     * @return \Illuminate\Http\Response
     */
    public function show(TypeGlossary $typeglossary)
    {
        $this->authorize('view', $typeglossary);
        return view('theme.backoffice.pages.typeglossary.show', [
            'typeglossary' => $typeglossary
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeGlossary  $typeglossary
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeGlossary $typeglossary)
    {
        $this->authorize('update', $typeglossary);
        return view('theme.backoffice.pages.typeglossary.edit', [
            'typeglossary' => $typeglossary
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeGlossary  $typeglossary
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeGlossary $typeglossary)
    {
        $typeglossary->my_update($request);
        return redirect()->route('backoffice.typeglossary.show',$typeglossary);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeGlossary  $typeglossary
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeGlossary $typeglossary)
    {
        $this->authorize('delete', $typeglossary);
        $typeglossary->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Glosario eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\TypeGlossary::class, 'Tipos de Glosario', 'backoffice.typeglossary.index', 'backoffice.typeglossary.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\TypeGlossary::class, 'backoffice.typeglossary.index', 'Tipos de Glosario', $id);
    }

    public function forcedelete(TypeGlossary $typeglossary)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.typeglossary.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.typeglossary.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeglossary.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeGlossaryImport, $request->file('excel'));
        return redirect()->route('backoffice.typeglossary.index');
        alert('Éxito','Tipo de Entidades importadas','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeGlossaryExport, 'Tipo de Entidades.xlsx');
        return redirect()->route('backoffice.typeglossary.index');
        alert('Éxito','Tipo de Entidades exportadas','success');
    }
}
