<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Stratum;
use App\Exports\StratumExport;
use App\Imports\StratumImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Stratum\StoreRequest;
use App\Http\Requests\Stratum\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class StratumController extends Controller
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
            $stratums = Stratum::all();
            return Datatables::of($stratums)->addIndexColumn()
                ->addColumn('action', function($stratum){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.stratum.show", $stratum).'" data-stratum="'.$stratum.'" data-code="'.$stratum->code.'" data-id="'.$stratum->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.stratum.edit", $stratum).'" data-stratum="'.$stratum.'" data-code="'.$stratum->code.'" data-id="'.$stratum->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$stratum->name.'" data-stratum="'.$stratum.'" data-id="'.$stratum->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.stratum.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Stratum::class);
        return view('theme.backoffice.pages.stratum.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Stratum $stratum)
    {
        $stratum = $stratum->store($request);
        $stratum->save();
        alert()->success('Éxito','El estrato se ha creado.');
        return redirect()->route('backoffice.stratum.show', $stratum);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Stratum  $stratum
     * @return \Illuminate\Http\Response
     */
    public function show(Stratum $stratum)
    {
        $this->authorize('view',$stratum);
        return view('theme.backoffice.pages.stratum.show', [
            'stratum' => $stratum,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Stratum  $stratum
     * @return \Illuminate\Http\Response
     */
    public function edit(Stratum $stratum)
    {
        $this->authorize('update', $stratum);
        return view('theme.backoffice.pages.stratum.edit', [
            'stratum' => $stratum,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Stratum  $stratum
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Stratum $stratum)
    {
        $stratum->my_update($request);
        $stratum->update();
        alert()->success('Éxito','El estrato se ha actualizado.');
        return redirect()->route('backoffice.stratum.show', $stratum);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Stratum  $stratum
     * @return \Illuminate\Http\Response
     */
    public function destroy(Stratum $stratum)
    {
        $this->authorize('delete', $stratum);
        $stratum->delete();
        return response()->json(['success' => true, 'message' => "Estrato eliminado exitosamente."], 200);
    }

    public function restore(Stratum $stratum, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.stratum.restore', [
            'stratums' => Stratum::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Stratum $stratum, User $user)
    {
        $this->authorize('make-restore-stratum', $user);
        $stratum->restore();
        alert('Éxito','Estrato restaurado','success');
        return redirect()->route('backoffice.stratum.index');
    }

    public function forcedelete(Stratum $stratum)
    {
        //
    }

    public function print(Stratum $stratum)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new StratumExport, 'Estratos.xlsx');
        return redirect()->route('backoffice.stratum.index');
        alert('Éxito','Estratos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.stratum.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new StratumImport, $request->file('excel'));
        return redirect()->route('backoffice.stratum.index');
        alert('Éxito','Estratos importados','success');
    }
}
