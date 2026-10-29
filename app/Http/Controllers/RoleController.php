<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Role;
use App\Exports\RoleExport;
use App\Imports\RoleImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Role\StoreRequest;
use App\Http\Requests\Role\UpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DataTables;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:' . config('app.administrador_role'), 'auth', 'verified']);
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

    public function index(Request $request)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $roles = Role::all();
            return Datatables::of($roles)->addIndexColumn()
                ->addColumn('description', function($role){
                    return strip_tags(html_entity_decode($role->description));
                })
                ->addColumn('action', function($role){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.role.show", $role).'" data-code="'.$role->code.'" data-id="'.$role->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.role.edit", $role).'" data-code="'.$role->code.'" data-id="'.$role->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$role->name.'" data-id="'.$role->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.role.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Role::class);
        return view('theme.backoffice.pages.role.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Role $role)
    {
        $role = $role->store($request);
        return redirect()->route('backoffice.role.show', $role);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function show(Role $role)
    {
        $this->authorize('view',$role);
        return view('theme.backoffice.pages.role.show', [
            'role' => $role,
            'permissions' => $role->permissions,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function edit(Role $role)
    {
        $this->authorize('update', $role);
        return view('theme.backoffice.pages.role.edit', [
            'role' => $role,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Role $role)
    {
        $role->my_update($request);
        return redirect()->route('backoffice.role.show', $role);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $role)
    {
        $this->authorize('delete', $role);
        $role->delete();
        return response()->json(['success' => true, 'message' => "Rol eliminado exitosamente."], 200);
    }

    public function restore(User $user)
    {
        $this->authorize('restore', $user);
        return view('backoffice.role.restore', [
            'roles' => Role::onlyTrashed()->get(),
        ]);
    }

    public function make_restore(Role $role, User $user)
    {
        $this->authorize('make-restore-user', $user);
        $role->restore();
        alert('Éxito','Rol restaurado','success');
        return redirect()->route('backoffice.role.index');
    }

    public function forcedelete(Role $role)
    {
        //
    }

    public function print(Role $role)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new RoleExport, 'Roles.xlsx');
        return redirect()->route('backoffice.role.index');
        alert('Éxito','Roles exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.role.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new RoleImport, $request->file('excel'));
        return redirect()->route('backoffice.role.index');
        alert('Éxito','Roles importados','success');
    }
}
