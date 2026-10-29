<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\IndustryAttribute;
use App\Exports\IndustryAttributeExport;
use App\Imports\IndustryAttributeImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\IndustryAttribute\StoreRequest;
use App\Http\Requests\IndustryAttribute\UpdateRequest;
use App\Models\TypeIndustryAttribute;
use Illuminate\Http\Request;
use DataTables;

class IndustryAttributeController extends Controller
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
    public function index(Request $request, IndustryAttribute $industryattribute)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $industryattributes = IndustryAttribute::all();
            return Datatables::of($industryattributes)->addIndexColumn()
                ->addColumn('action', function($industryattribute){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.industryattribute.show", $industryattribute).'" data-industryattribute="'.$industryattribute.'" data-code="'.$industryattribute->code.'" data-id="'.$industryattribute->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.industryattribute.edit", $industryattribute).'" data-industryattribute="'.$industryattribute.'" data-code="'.$industryattribute->code.'" data-id="'.$industryattribute->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$industryattribute->name.'" data-industryattribute="'.$industryattribute.'" data-id="'.$industryattribute->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.industryattribute.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',IndustryAttribute::class);
        return view('theme.backoffice.pages.industryattribute.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, IndustryAttribute $industryattribute)
    {
        $industryattribute = $industryattribute->store($request);
        $industryattribute->save();
        alert()->success('Éxito','El atributo del sector se ha creado.');
        return redirect()->route('backoffice.industryattribute.show', $industryattribute);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\IndustryAttribute  $industryattribute
     * @return \Illuminate\Http\Response
     */
    public function show(IndustryAttribute $industryattribute)
    {
        $this->authorize('view',$industryattribute);
        return view('theme.backoffice.pages.industryattribute.show', [
            'industryattribute' => $industryattribute,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\IndustryAttribute  $industryattribute
     * @return \Illuminate\Http\Response
     */
    public function edit(IndustryAttribute $industryattribute)
    {
        $this->authorize('update', $industryattribute);
        return view('theme.backoffice.pages.industryattribute.edit', [
            'industryattribute' => $industryattribute,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\IndustryAttribute  $industryattribute
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, IndustryAttribute $industryattribute)
    {
        $industryattribute->my_update($request);
        $industryattribute->update();
        alert()->success('Éxito','El atributo del sector se ha actualizado.');
        return redirect()->route('backoffice.industryattribute.show', $industryattribute);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\IndustryAttribute  $industryattribute
     * @return \Illuminate\Http\Response
     */
    public function destroy(IndustryAttribute $industryattribute)
    {
        $this->authorize('delete', $industryattribute);
        $industryattribute->delete();
        return response()->json(['success' => true, 'message' => "Atributo del Sector eliminado exitosamente."], 200);
    }

    public function restore(IndustryAttribute $industryattribute, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.industryattribute.restore', [
            'attributes' => IndustryAttribute::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(IndustryAttribute $industryattribute, User $user)
    {
        $this->authorize('make-restore-attribute', $user);
        $industryattribute->restore();
        alert('Éxito','Atributo restaurado','success');
        return redirect()->route('backoffice.industryattribute.index');
    }

    public function forcedelete(IndustryAttribute $industryattribute)
    {
        //
    }

    public function print(IndustryAttribute $industryattribute)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new IndustryAttributeExport, 'Atributos del Sector.xlsx');
        return redirect()->route('backoffice.industryattribute.index');
        alert('Éxito','Atributos del Sector exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.industryattribute.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new IndustryAttributeImport, $request->file('excel'));
        return redirect()->route('backoffice.industryattribute.index');
        alert('Éxito','Atributos del Sector importados','success');
    }
}
