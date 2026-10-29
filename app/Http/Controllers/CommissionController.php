<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Commission;
use App\Exports\CommissionExport;
use App\Imports\CommissionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Commission\StoreRequest;
use App\Http\Requests\Commission\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class CommissionController extends Controller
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
            $data = Commission::all();
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('action', function($row){
                    $btn = "<a href=".route('backoffice.commission.show', $row)."><i class='material-icons green-text' title='Ver'>remove_red_eye</i></a>
                        <a href=".route('backoffice.commission.edit', $row)."><i class='material-icons black-text' title='Editar'>edit</i></a>
                        <a href='javascript:void(0);' onclick='enviar_formulario();'><i class='material-icons red-text sweet-5' title='Eliminar'>delete</i></a>";
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.commission.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Commission::class);
        return view('theme.backoffice.pages.commission.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Commission $commission)
    {
        $commission = $commission->store($request);
        $commission->save();
        alert()->success('Éxito','La comisión se ha creado.');
        return redirect()->route('backoffice.commission.show', $commission);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function show(Commission $commission)
    {
        $this->authorize('view',$commission);
        return view('theme.backoffice.pages.commission.show', [
            'commission' => $commission,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function edit(Commission $commission)
    {
        $this->authorize('update', $commission);
        return view('theme.backoffice.pages.commission.edit', [
            'commission' => $commission,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Commission $commission)
    {
        $commission->my_update($request);
        $commission->update();
        alert()->success('Éxito','La comisión se ha actualizado.');
        return redirect()->route('backoffice.commission.show', $commission);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commission  $commission
     * @return \Illuminate\Http\Response
     */
    public function destroy(Commission $commission)
    {
        $this->authorize('delete', $commission);
        $commission->delete();
        return redirect()->route('backoffice.commission.index');
    }

    public function restore(Commission $commission, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.commission.restore', [
            'commissions' => Commission::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Commission $commission, User $user)
    {
        $this->authorize('make-restore-commission', $user);
        $commission->restore();
        alert('Éxito','Zona restaurada','success');
        return redirect()->route('backoffice.commission.index');
    }

    public function forcedelete(Commission $commission)
    {
        //
    }

    public function print(Commission $commission)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new CommissionExport, 'Comisiones.xlsx');
        return redirect()->route('backoffice.commission.index');
        alert('Éxito','Comisiones exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.commission.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new CommissionImport, $request->file('excel'));
        return redirect()->route('backoffice.commission.index');
        alert('Éxito','Comisiones importadas','success');
    }
}
