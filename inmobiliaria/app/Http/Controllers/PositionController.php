<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Position;
use App\Models\Role;
use App\Exports\PositionExport;
use App\Imports\PositionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Position\StoreRequest;
use App\Http\Requests\Position\UpdateRequest;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Str;

class PositionController extends Controller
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

    public function index(Request $request, Position $position)
    {
        $this->authorize('index', Role::class);
        if ($request->ajax()) {
            $positions = Position::select(
                'positions.id',
                'positions.name',
                'positions.description',
                'positions.created_at',
                'positions.updated_at',
                'positions.deleted_at',
                'users.fullname AS usuario',
            )
            ->leftJoin('position_user', 'positions.id', '=', 'position_user.position_id')
            ->leftJoin('users', 'position_user.user_id', '=', 'users.id')
            ->get();
            return Datatables::of($positions)->addIndexColumn()
                ->addColumn('action', function($position){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.position.show", $position).'" data-position="'.$position.'" data-code="'.$position->code.'" data-id="'.$position->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.position.edit", $position).'" data-position="'.$position.'" data-code="'.$position->code.'" data-id="'.$position->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$position->name.'" data-position="'.$position.'" data-id="'.$position->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.position.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('theme.backoffice.pages.position.create', [
            'positions' => Position::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Position $position)
    {
        $position = $position->store($request);
        //$position->slug = Str::slug($request->name, '-');
        return redirect()->route('backoffice.position.show',$position);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function show(Position $position)
    {
        $this->authorize('view',$position);
        return view('theme.backoffice.pages.position.show', [
            'position' => Position::withTrashed()->find($position->id),
            'users' => $position->users
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function edit(Position $position)
    {
        $this->authorize('update', $position);
        return view('theme.backoffice.pages.position.edit', [
            'position' => $position,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Position $position)
    {
        $position->my_update($request);
        return redirect()->route('backoffice.position.show', $position);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Position  $position
     * @return \Illuminate\Http\Response
     */
    public function destroy(Position $position)
    {
        $this->authorize('delete', $position);
        $position->delete();
        return response()->json(['success' => true, 'message' => "Cargo eliminado exitosamente."], 200);
    }

    public function restore(Position $position)
    {
        //
    }

    public function forcedelete(Position $position)
    {
        //
    }

    public function print(Position $position)
    {
        //
    }

    public function generate(Position $position)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new PositionExport, 'Cargos.xlsx');
        return redirect()->route('backoffice.position.index');
        alert('Éxito','Cargos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.position.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new PositionImport, $request->file('excel'));
        return redirect()->route('backoffice.position.index');
        alert('Éxito','Cargos importados','success');
    }
}
