<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeAgency;
use App\Exports\TypeAgencyExport;
use App\Imports\TypeAgencyImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeAgency\StoreRequest;
use App\Http\Requests\TypeAgency\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class TypeAgencyController extends Controller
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
            $typeagencies = TypeAgency::all();
            return Datatables::of($typeagencies)->addIndexColumn()
                ->addColumn('action', function($typeagency){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typeagency.show", $typeagency).'" data-typeagency="'.$typeagency.'" data-code="'.$typeagency->code.'" data-id="'.$typeagency->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typeagency.edit", $typeagency).'" data-typeagency="'.$typeagency.'" data-code="'.$typeagency->code.'" data-id="'.$typeagency->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typeagency->name.'" data-typeagency="'.$typeagency.'" data-id="'.$typeagency->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typeagency.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeAgency::class);
        return view('theme.backoffice.pages.typeagency.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, TypeAgency $typeagency)
    {
        $typeagency = $typeagency->store($request);
        $typeagency->save();
        return response()->json($typeagency);
        //return redirect()->route('backoffice.typeagency.show', $typeagency);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeAgency  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function show(TypeAgency $typeagency)
    {
        $this->authorize('view',$typeagency);
        return view('theme.backoffice.pages.typeagency.show', [
            'typeagency' => $typeagency,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeAgency  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeAgency $typeagency)
    {
        $this->authorize('update', $typeagency);
        return view('theme.backoffice.pages.typeagency.edit', [
            'typeagency' => $typeagency,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeAgency  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeAgency $typeagency)
    {
        $typeagency->my_update($request);
        $typeagency->update();
        return redirect()->route('backoffice.typeagency.show', $typeagency);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeAgency  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeAgency $typeagency)
    {
        $this->authorize('delete', $typeagency);
        $typeagency->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Agencia eliminada exitosamente."], 200);
    }

    public function restore(TypeAgency $typeagency, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typeagency.restore', [
            'typeagencys' => TypeAgency::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeAgency $typeagency, User $user)
    {
        $this->authorize('make-restore-typeagency', $user);
        $typeagency->restore();
        alert('Éxito','El tipo de agencia se ha restaurado','success');
        return redirect()->route('backoffice.typeagency.index');
    }

    public function forcedelete(TypeAgency $typeagency)
    {
        //
    }

    public function print(TypeAgency $typeagency)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeAgencyExport, 'Tipo de Agencias.xlsx');
        return redirect()->route('backoffice.typeagency.index');
        alert('Éxito','Tipo de Agencias exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeagency.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeAgencyImport, $request->file('excel'));
        return redirect()->route('backoffice.typeagency.index');
        alert('Éxito','Tipo de Agencias importadas','success');
    }
}
