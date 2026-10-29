<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Condition;
use App\Exports\ConditionExport;
use App\Imports\ConditionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Condition\StoreRequest;
use App\Http\Requests\Condition\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class ConditionController extends Controller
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
    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $conditions = Condition::all();
            return Datatables::of($conditions)->addIndexColumn()
                ->addColumn('action', function($condition){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.condition.show", $condition).'" data-condition="'.$condition.'" data-code="'.$condition->code.'" data-id="'.$condition->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.condition.edit", $condition).'" data-condition="'.$condition.'" data-code="'.$condition->code.'" data-id="'.$condition->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$condition->name.'" data-condition="'.$condition.'" data-id="'.$condition->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.condition.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Condition::class);
        return view('theme.backoffice.pages.condition.create');
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Condition $condition)
    {
        $condition = $condition->store($request);
        $condition->save();
        alert()->success('Éxito','la condición se ha creado.');
        return redirect()->route('backoffice.condition.show', $condition);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Condition  $condition
     * @return \Illuminate\Http\Response
     */
    public function show(Condition $condition)
    {
        $this->authorize('view',$condition);
        return view('theme.backoffice.pages.condition.show', [
            'condition' => $condition,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Condition  $condition
     * @return \Illuminate\Http\Response
     */
    public function edit(Condition $condition)
    {
        $this->authorize('update', $condition);
        return view('theme.backoffice.pages.condition.edit', [
            'condition' => $condition,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Condition  $condition
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Condition $condition)
    {
        $condition->my_update($request);
        $condition->update();
        alert()->success('Éxito','la condición se ha actualizado.');
        return redirect()->route('backoffice.condition.show', $condition);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Condition  $condition
     * @return \Illuminate\Http\Response
     */
    public function destroy(Condition $condition)
    {
        $this->authorize('delete', $condition);
        $condition->delete();
        return response()->json(['success' => true, 'message' => "Condición eliminada exitosamente."], 200);
    }

    public function restore(Condition $condition, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.condition.restore', [
            'conditions' => Condition::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Condition $condition, User $user)
    {
        $this->authorize('make-restore-condition', $user);
        $condition->restore();
        alert('Éxito','Condición restaurada','success');
        return redirect()->route('backoffice.condition.index');
    }

    public function forcedelete(Condition $condition)
    {
        //
    }

    public function print(Condition $condition)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new ConditionExport, 'Condiciones.xlsx');
        return redirect()->route('backoffice.condition.index');
        alert('Éxito','Condiciones exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.condition.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new ConditionImport, $request->file('excel'));
        return redirect()->route('backoffice.condition.index');
        alert('Éxito','Condiciones importadas','success');
    }
}
