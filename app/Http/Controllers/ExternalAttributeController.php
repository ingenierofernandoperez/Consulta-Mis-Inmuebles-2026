<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\ExternalAttribute;
use App\Exports\ExternalAttributeExport;
use App\Imports\ExternalAttributeImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\ExternalAttribute\StoreRequest;
use App\Http\Requests\ExternalAttribute\UpdateRequest;
use App\Models\TypeExternalAttribute;
use Illuminate\Http\Request;
use DataTables;

class ExternalAttributeController extends Controller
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
    public function index(Request $request, ExternalAttribute $externalattribute)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $externalattributes = ExternalAttribute::all();
            return Datatables::of($externalattributes)->addIndexColumn()
                ->addColumn('action', function($externalattribute){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.externalattribute.show", $externalattribute).'" data-externalattribute="'.$externalattribute.'" data-code="'.$externalattribute->code.'" data-id="'.$externalattribute->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.externalattribute.edit", $externalattribute).'" data-externalattribute="'.$externalattribute.'" data-code="'.$externalattribute->code.'" data-id="'.$externalattribute->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$externalattribute->name.'" data-externalattribute="'.$externalattribute.'" data-id="'.$externalattribute->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.externalattribute.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',ExternalAttribute::class);
        return view('theme.backoffice.pages.externalattribute.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, ExternalAttribute $externalattribute)
    {
        $externalattribute = $externalattribute->store($request);
        $externalattribute->save();
        alert()->success('Éxito','El atributo externo se ha creado.');
        return redirect()->route('backoffice.externalattribute.show', $externalattribute);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ExternalAttribute  $externalattribute
     * @return \Illuminate\Http\Response
     */
    public function show(ExternalAttribute $externalattribute)
    {
        $this->authorize('view',$externalattribute);
        return view('theme.backoffice.pages.externalattribute.show', [
            'externalattribute' => $externalattribute,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ExternalAttribute  $externalattribute
     * @return \Illuminate\Http\Response
     */
    public function edit(ExternalAttribute $externalattribute)
    {
        $this->authorize('update', $externalattribute);
        return view('theme.backoffice.pages.externalattribute.edit', [
            'externalattribute' => $externalattribute,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ExternalAttribute  $externalattribute
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, ExternalAttribute $externalattribute)
    {
        $externalattribute->my_update($request);
        $externalattribute->update();
        alert()->success('Éxito','El atributo externo se ha actualizado.');
        return redirect()->route('backoffice.externalattribute.show', $externalattribute);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ExternalAttribute  $externalattribute
     * @return \Illuminate\Http\Response
     */
    public function destroy(ExternalAttribute $externalattribute)
    {
        $this->authorize('delete', $externalattribute);
        $externalattribute->delete();
        return response()->json(['success' => true, 'message' => "Atributo Externo eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\ExternalAttribute::class, 'Atributos Externos', 'backoffice.externalattribute.index', 'backoffice.externalattribute.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\ExternalAttribute::class, 'backoffice.externalattribute.index', 'Atributos Externos', $id);
    }

    public function forcedelete(ExternalAttribute $externalattribute)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.externalattribute.index', ['auto_print' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ExternalAttributeExport, 'Atributos Externos.xlsx');
        return redirect()->route('backoffice.externalattribute.index');
        alert('Éxito','Atributos Externos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.externalattribute.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ExternalAttributeImport, $request->file('excel'));
        return redirect()->route('backoffice.externalattribute.index');
        alert('Éxito','Atributos Externos importados','success');
    }
}
