<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeCommission;
use App\Exports\TypeCommissionExport;
use App\Imports\TypeCommissionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeCommission\StoreRequest;
use App\Http\Requests\TypeCommission\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class TypeCommissionController extends Controller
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
            $data = TypeCommission::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.typecommission.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.typecommission.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typecommission.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeCommission::class);
        return view('theme.backoffice.pages.typecommission.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeCommission $typecommission)
    {
        $typecommission = $typecommission->store($request);
        $typecommission->save();
        alert()->success('Éxito','El tipo de comisión se ha creado.');
        return redirect()->route('backoffice.typecommission.show', $typecommission);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeCommission  $typecommission
     * @return \Illuminate\Http\Response
     */
    public function show(TypeCommission $typecommission)
    {
        $this->authorize('view',$typecommission);
        return view('theme.backoffice.pages.typecommission.show', [
            'typecommission' => $typecommission,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeCommission  $typecommission
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeCommission $typecommission)
    {
        $this->authorize('update', $typecommission);
        return view('theme.backoffice.pages.typecommission.edit', [
            'typecommission' => $typecommission,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeCommission  $typecommission
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeCommission $typecommission)
    {
        $typecommission->my_update($request);
        $typecommission->update();
        alert()->success('Éxito','El tipo de comisión se ha actualizado.');
        return redirect()->route('backoffice.typecommission.show', $typecommission);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeCommission  $typecommission
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeCommission $typecommission)
    {
        $this->authorize('delete', $typecommission);
        $typecommission->delete();
        return redirect()->route('backoffice.typecommission.index');
    }

    public function restore(TypeCommission $typecommission, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typecommission.restore', [
            'typecommissions' => TypeCommission::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeCommission $typecommission, User $user)
    {
        $this->authorize('make-restore-typecommission', $user);
        $typecommission->restore();
        alert('Éxito','Zona restaurada','success');
        return redirect()->route('backoffice.typecommission.index');
    }

    public function forcedelete(TypeCommission $typecommission)
    {
        //
    }

    public function print(TypeCommission $typecommission)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeCommissionExport, 'Tipo de Comisiones.xlsx');
        return redirect()->route('backoffice.typecommission.index');
        alert('Éxito','Tipo de Comisiones exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typecommission.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeCommissionImport, $request->file('excel'));
        return redirect()->route('backoffice.typecommission.index');
        alert('Éxito','Tipo de Comisiones importadas','success');
    }
}
