<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\InternalAttribute;
use App\Exports\InternalAttributeExport;
use App\Imports\InternalAttributeImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\InternalAttribute\StoreRequest;
use App\Http\Requests\InternalAttribute\UpdateRequest;
use App\Models\TypeInternalAttribute;
use Illuminate\Http\Request;
use DataTables;

class InternalAttributeController extends Controller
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
    public function index(Request $request, InternalAttribute $internalattribute)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $internalattributes = InternalAttribute::all();
            return Datatables::of($internalattributes)->addIndexColumn()
                ->addColumn('action', function($internalattribute){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.internalattribute.show", $internalattribute).'" data-internalattribute="'.$internalattribute.'" data-code="'.$internalattribute->code.'" data-id="'.$internalattribute->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.internalattribute.edit", $internalattribute).'" data-internalattribute="'.$internalattribute.'" data-code="'.$internalattribute->code.'" data-id="'.$internalattribute->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$internalattribute->name.'" data-internalattribute="'.$internalattribute.'" data-id="'.$internalattribute->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.internalattribute.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',InternalAttribute::class);
        return view('theme.backoffice.pages.internalattribute.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, InternalAttribute $internalattribute)
    {
        $internalattribute = $internalattribute->store($request);
        $internalattribute->save();
        alert()->success('Éxito','El atributo interno se ha creado.');
        return redirect()->route('backoffice.internalattribute.show', $internalattribute);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InternalAttribute  $internalattribute
     * @return \Illuminate\Http\Response
     */
    public function show(InternalAttribute $internalattribute)
    {
        $this->authorize('view',$internalattribute);
        return view('theme.backoffice.pages.internalattribute.show', [
            'internalattribute' => $internalattribute,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InternalAttribute  $internalattribute
     * @return \Illuminate\Http\Response
     */
    public function edit(InternalAttribute $internalattribute)
    {
        $this->authorize('update', $internalattribute);
        return view('theme.backoffice.pages.internalattribute.edit', [
            'internalattribute' => $internalattribute,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InternalAttribute  $internalattribute
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, InternalAttribute $internalattribute)
    {
        $internalattribute->my_update($request);
        $internalattribute->update();
        alert()->success('Éxito','El atributo interno se ha actualizado.');
        return redirect()->route('backoffice.internalattribute.show', $internalattribute);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InternalAttribute  $internalattribute
     * @return \Illuminate\Http\Response
     */
    public function destroy(InternalAttribute $internalattribute)
    {
        $this->authorize('delete', $internalattribute);
        $internalattribute->delete();
        return response()->json(['success' => true, 'message' => "Atributo Interno eliminado exitosamente."], 200);
    }

    public function restore(InternalAttribute $internalattribute, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.internalattribute.restore', [
            'attributes' => InternalAttribute::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(InternalAttribute $internalattribute, User $user)
    {
        $this->authorize('make-restore-attribute', $user);
        $internalattribute->restore();
        alert('Éxito','Atributo restaurado','success');
        return redirect()->route('backoffice.internalattribute.index');
    }

    public function forcedelete(InternalAttribute $internalattribute)
    {
        //
    }

    public function print(InternalAttribute $internalattribute)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new InternalAttributeExport, 'Atributos Internos.xlsx');
        return redirect()->route('backoffice.internalattribute.index');
        alert('Éxito','Atributos Internos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.internalattribute.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new InternalAttributeImport, $request->file('excel'));
        return redirect()->route('backoffice.internalattribute.index');
        alert('Éxito','Atributos Internos importados','success');
    }
}
