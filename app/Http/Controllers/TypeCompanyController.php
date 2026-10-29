<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeCompany;
use App\Exports\TypeCompanyExport;
use App\Imports\TypeCompanyImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeCompany\StoreRequest;
use App\Http\Requests\TypeCompany\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TypeCompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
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
            $data = TypeCompany::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.typecompany.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.typecompany.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typecompany.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeCompany::class);
        return view('theme.backoffice.pages.typecompany.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeCompany $typecompany)
    {
        $typecompany = $typecompany->store($request);
        $typecompany->save();
        alert()->success('Éxito','El tipo de dirección se ha creado.');
        return redirect()->route('backoffice.typecompany.show', $typecompany);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeCompany  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function show(TypeCompany $typecompany)
    {
        $this->authorize('view',$typecompany);
        return view('theme.backoffice.pages.typecompany.show', [
            'typecompany' => $typecompany,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeCompany  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeCompany $typecompany)
    {
        $this->authorize('update', $typecompany);
        return view('theme.backoffice.pages.typecompany.edit', [
            'typecompany' => $typecompany,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeCompany  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeCompany $typecompany)
    {
        $typecompany->my_update($request);
        $typecompany->update();
        alert()->success('Éxito','El tipo de dirección se ha actualizado.');
        return redirect()->route('backoffice.typecompany.show', $typecompany);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeCompany  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeCompany $typecompany)
    {
        $this->authorize('delete', $typecompany);
        $typecompany->delete();
        return redirect()->route('backoffice.typecompany.index');
    }

    public function restore(TypeCompany $typecompany, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typecompany.restore', [
            'typecompanys' => TypeCompany::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeCompany $typecompany, User $user)
    {
        $this->authorize('make-restore-typecompany', $user);
        $typecompany->restore();
        alert('Éxito','Zona restaurada','success');
        return redirect()->route('backoffice.typecompany.index');
    }

    public function forcedelete(TypeCompany $typecompany)
    {
        //
    }

    public function print(TypeCompany $typecompany)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeCompanyExport, 'Tipo de Direcciones.xlsx');
        return redirect()->route('backoffice.typecompany.index');
        alert('Éxito','Tipo de Direcciones exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typecompany.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeCompanyImport, $request->file('excel'));
        return redirect()->route('backoffice.typecompany.index');
        alert('Éxito','Tipo de Direcciones importadas','success');
    }
}
