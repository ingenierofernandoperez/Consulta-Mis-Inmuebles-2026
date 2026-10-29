<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypePeriod;
use App\Exports\TypePeriodExport;
use App\Imports\TypePeriodImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypePeriod\StoreRequest;
use App\Http\Requests\TypePeriod\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class TypePeriodController extends Controller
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
            $typeperiods = TypePeriod::all();
            return Datatables::of($typeperiods)->addIndexColumn()
                ->addColumn('action', function($typeperiod){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeperiod.show", $typeperiod).'" data-typeperiod="'.$typeperiod.'" data-code="'.$typeperiod->code.'" data-id="'.$typeperiod->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeperiod.edit", $typeperiod).'" data-typeperiod="'.$typeperiod.'" data-code="'.$typeperiod->code.'" data-id="'.$typeperiod->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeperiod->name.'" data-typeperiod="'.$typeperiod.'" data-id="'.$typeperiod->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeperiod.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypePeriod::class);
        return view('theme.backoffice.pages.typeperiod.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypePeriod $typeperiod)
    {
        $typeperiod = $typeperiod->store($request);
        $typeperiod->save();
        return redirect()->route('backoffice.typeperiod.show', $typeperiod);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypePeriod  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function show(TypePeriod $typeperiod)
    {
        $this->authorize('view',$typeperiod);
        return view('theme.backoffice.pages.typeperiod.show', [
            'typeperiod' => $typeperiod,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypePeriod  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(TypePeriod $typeperiod)
    {
        $this->authorize('update', $typeperiod);
        return view('theme.backoffice.pages.typeperiod.edit', [
            'typeperiod' => $typeperiod,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypePeriod  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypePeriod $typeperiod)
    {
        $typeperiod->my_update($request);
        $typeperiod->update();
        return redirect()->route('backoffice.typeperiod.show', $typeperiod);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypePeriod  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypePeriod $typeperiod)
    {
        $this->authorize('delete', $typeperiod);
        $typeperiod->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Período eliminado exitosamente."], 200);
    }

    public function restore(TypePeriod $typeperiod, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typeperiod.restore', [
            'typeperiods' => TypePeriod::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypePeriod $typeperiod, User $user)
    {
        $this->authorize('make-restore-typeperiod', $user);
        $typeperiod->restore();
        alert('Éxito','El tipo de período se ha restaurado','success');
        return redirect()->route('backoffice.typeperiod.index');
    }

    public function forcedelete(TypePeriod $typeperiod)
    {
        //
    }

    public function print(TypePeriod $typeperiod)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypePeriodExport, 'Tipo de Períodos.xlsx');
        return redirect()->route('backoffice.typeperiod.index');
        alert('Éxito','Tipo de Períodos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeperiod.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypePeriodImport, $request->file('excel'));
        return redirect()->route('backoffice.typeperiod.index');
        alert('Éxito','Tipo de Períodos importados','success');
    }
}
