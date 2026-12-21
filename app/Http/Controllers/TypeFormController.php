<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Form;
use App\Models\TypeForm;
use App\Exports\TypeFormExport;
use App\Imports\TypeFormImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeForm\StoreRequest;
use App\Http\Requests\TypeForm\UpdateRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeDirection;
use DataTables;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;

class TypeFormController extends Controller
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
    public function index(Request $request, TypeForm $typeform)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $typeforms = TypeForm::all();
            return Datatables::of($typeforms)->addIndexColumn()
                ->addColumn('action', function($typeform){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeform.show", $typeform).'" data-typeform="'.$typeform.'" data-code="'.$typeform->code.'" data-id="'.$typeform->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeform.edit", $typeform).'" data-typeform="'.$typeform.'" data-code="'.$typeform->code.'" data-id="'.$typeform->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeform->name.'" data-typeform="'.$typeform.'" data-id="'.$typeform->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeform.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', TypeForm::class);
        return view('theme.backoffice.pages.typeform.create', [
            'type_forms' => TypeForm::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeForm $typeform)
    {
        $typeform = $typeform->store($request);
        return redirect()->route('backoffice.typeform.show', $typeform);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeForm  $typeform
     * @return \Illuminate\Http\Response
     */
    public function show(TypeForm $typeform)
    {
        $this->authorize('view', $typeform);
        return view('theme.backoffice.pages.typeform.show', [
            'typeform' => $typeform
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeForm  $typeform
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeForm $typeform)
    {
        $this->authorize('update', $typeform);
        return view('theme.backoffice.pages.typeform.edit', [
            'typeform' => $typeform
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeForm  $typeform
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeForm $typeform)
    {
        $typeform->my_update($request);
        return redirect()->route('backoffice.typeform.show',$typeform);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeForm  $typeform
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeForm $typeform)
    {
        $this->authorize('delete', $typeform);
        $typeform->delete();
        return response()->json(['success' => true, 'message' => "Tipo Formulario eliminado exitosamente."], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(\App\Models\TypeForm::class, 'Tipos de Formulario', 'backoffice.typeform.index', 'backoffice.typeform.make_restore');
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore($request, \App\Models\TypeForm::class, 'backoffice.typeform.index', 'Tipos de Formulario', $id);
    }

    public function forcedelete(TypeForm $typeform)
    {
        //
    }

    public function print()
    {
        return redirect()->route('backoffice.typeform.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.typeform.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeform.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeFormImport, $request->file('excel'));
        return redirect()->route('backoffice.typeform.index');
        alert('Éxito','Tipo de Formularioes importados','success');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeFormExport, 'Tipo de Formularios.xlsx');
        return redirect()->route('backoffice.typeform.index');
        alert('Éxito','Tipo de Formularioes exportados','success');
    }
}
