<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\TypeDirection;
use App\Exports\TypeDirectionExport;
use App\Imports\TypeDirectionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\TypeDirection\StoreRequest;
use App\Http\Requests\TypeDirection\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\DB;

class TypeDirectionController extends Controller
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
            $typeagencies = TypeDirection::all();
            return Datatables::of($typeagencies)->addIndexColumn()
                ->addColumn('action', function($typedirection){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.typedirection.show", $typedirection).'" data-typedirection="'.$typedirection.'" data-code="'.$typedirection->code.'" data-id="'.$typedirection->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.typedirection.edit", $typedirection).'" data-typedirection="'.$typedirection.'" data-code="'.$typedirection->code.'" data-id="'.$typedirection->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$typedirection->name.'" data-typedirection="'.$typedirection.'" data-id="'.$typedirection->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.typedirection.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',TypeDirection::class);
        return view('theme.backoffice.pages.typedirection.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, TypeDirection $typedirection)
    {
        $typedirection = $typedirection->store($request);
        $typedirection->save();
        return redirect()->route('backoffice.typedirection.show', $typedirection);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TypeDirection  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function show(TypeDirection $typedirection)
    {
        $this->authorize('view',$typedirection);
        return view('theme.backoffice.pages.typedirection.show', [
            'typedirection' => $typedirection,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TypeDirection  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(TypeDirection $typedirection)
    {
        $this->authorize('update', $typedirection);
        return view('theme.backoffice.pages.typedirection.edit', [
            'typedirection' => $typedirection,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TypeDirection  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, TypeDirection $typedirection)
    {
        $typedirection->my_update($request);
        $typedirection->update();
        return redirect()->route('backoffice.typedirection.show', $typedirection);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TypeDirection  $typeCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(TypeDirection $typedirection)
    {
        $this->authorize('delete', $typedirection);
        $typedirection->delete();
        return response()->json(['success' => true, 'message' => "Tipo de Dirección eliminada exitosamente."], 200);
    }

    public function restore(TypeDirection $typedirection, User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.typedirection.restore', [
            'typedirections' => TypeDirection::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(TypeDirection $typedirection, User $user)
    {
        $this->authorize('make-restore-typedirection', $user);
        $typedirection->restore();
        alert('Éxito','El tipo de agencia se ha restaurado','success');
        return redirect()->route('backoffice.typedirection.index');
    }

    public function forcedelete(TypeDirection $typedirection)
    {
        //
    }

    public function print(TypeDirection $typedirection)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeDirectionExport, 'Tipo de Direccións.xlsx');
        return redirect()->route('backoffice.typedirection.index');
        alert('Éxito','Tipo de Direccións exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typedirection.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeDirectionImport, $request->file('excel'));
        return redirect()->route('backoffice.typedirection.index');
        alert('Éxito','Tipo de Direccións importadas','success');
    }
}
