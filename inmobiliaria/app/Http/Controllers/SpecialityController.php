<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Speciality;
use App\Exports\SpecialityExport;
use App\Imports\SpecialityImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Speciality\StoreRequest;
use App\Http\Requests\Speciality\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;

class SpecialityController extends Controller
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

    public function index(Request $request, Speciality $speciality)
    {
        $this->authorize('index', Role::class);
        if ($request->ajax()) {
            $specialities = Speciality::select(
                'specialities.id',
                'specialities.name',
                'specialities.description',
                'specialities.created_at',
                'specialities.updated_at',
                'specialities.deleted_at',
                'users.fullname AS usuario',
            )
            ->leftJoin('speciality_user', 'specialities.id', '=', 'speciality_user.speciality_id')
            ->leftJoin('users', 'speciality_user.user_id', '=', 'users.id')
            ->get();
            return Datatables::of($specialities)->addIndexColumn()
                ->addColumn('action', function($speciality){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.speciality.show", $speciality).'" data-speciality="'.$speciality.'" data-code="'.$speciality->code.'" data-id="'.$speciality->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.speciality.edit", $speciality).'" data-speciality="'.$speciality.'" data-code="'.$speciality->code.'" data-id="'.$speciality->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$speciality->name.'" data-speciality="'.$speciality.'" data-id="'.$speciality->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.speciality.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('theme.backoffice.pages.speciality.create', [
            'specialities' => Speciality::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Speciality $speciality)
    {
        $speciality = $speciality->store($request);
        return redirect()->route('backoffice.speciality.show',$speciality);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Speciality  $speciality
     * @return \Illuminate\Http\Response
     */
    public function show(Speciality $speciality)
    {
        $this->authorize('view',$speciality);
        return view('theme.backoffice.pages.speciality.show', [
            'speciality' => Speciality::withTrashed()->find($speciality->id),
            'users' => $speciality->users
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Speciality  $speciality
     * @return \Illuminate\Http\Response
     */
    public function edit(Speciality $speciality)
    {
        $this->authorize('update', $speciality);
        return view('theme.backoffice.pages.speciality.edit', [
            'speciality' => $speciality,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Speciality  $speciality
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Speciality $speciality)
    {
        $speciality->my_update($request);
        return redirect()->route('backoffice.speciality.show', $speciality);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Speciality  $speciality
     * @return \Illuminate\Http\Response
     */
    public function destroy(Speciality $speciality)
    {
        $this->authorize('delete', $speciality);
        $speciality->delete();
        return response()->json(['success' => true, 'message' => "Especialidad eliminada exitosamente."], 200);
    }

    public function restore(Speciality $speciality)
    {
        //
    }

    public function forcedelete(Speciality $speciality)
    {
        //
    }

    public function print(Speciality $speciality)
    {
        //
    }

    public function generate(Speciality $speciality)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new SpecialityExport, 'Especialidades.xlsx');
        return redirect()->route('backoffice.speciality.index');
        alert('Éxito','Especialidades exportadas','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.speciality.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new SpecialityImport, $request->file('excel'));
        return redirect()->route('backoffice.speciality.index');
        alert('Éxito','Especialidades importadas','success');
    }
}
