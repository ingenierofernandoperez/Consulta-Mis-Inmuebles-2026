<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Permission;
use App\Models\Role;
use App\Exports\PermissionExport;
use App\Imports\PermissionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Permission\StoreRequest;
use App\Http\Requests\Permission\UpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DataTables;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:' . config('app.administrador_role'));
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

    public function index(Request $request, Permission $permission)
    {
        $this->authorize('index', Role::class);
        if ($request->ajax()) {
            $permissions = Permission::select(
                'permissions.id',
                'permissions.name',
                'permissions.slug',
                'permissions.description',
                'permissions.created_at',
                'permissions.updated_at',
                'permissions.deleted_at',
                'roles.name AS rol'
            )
            ->join('roles', 'permissions.role_id', '=', 'roles.id')
            ->get();
            return Datatables::of($permissions)->addIndexColumn()
                ->addColumn('action', function($permission){
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.permission.show", $permission).'" data-permission="'.$permission.'" data-code="'.$permission->code.'" data-id="'.$permission->id.'" class="dt-button text-black">Ver</a>';
                    $actions .= '<a href="'.route("backoffice.permission.edit", $permission).'" data-permission="'.$permission.'" data-code="'.$permission->code.'" data-id="'.$permission->id.'" class="dt-button text-black">Editar</a>';
                    $actions .= '<a href="javascript:void(0)" data-name="'.$permission->name.'" data-permission="'.$permission.'" data-id="'.$permission->id.'" class="dt-button text-black botonEliminar">Eliminar</a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.permission.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Role::class);
        return view('theme.backoffice.pages.permission.create',[
            'roles' => Role::all(),
            'permissions' => Permission::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Permission $permission)
    {
        $permission = $permission->store($request);
        return redirect()->route('backoffice.permission.create');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Permission  $permission
     * @return \Illuminate\Http\Response
     */
    public function show(Permission $permission)
    {
        $this->authorize('view', $permission);
        return view('theme.backoffice.pages.permission.show',[
            'permission' => $permission,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Permission  $permission
     * @return \Illuminate\Http\Response
     */
    public function edit(Permission $permission)
    {
        $this->authorize('update', $permission);
        return view('theme.backoffice.pages.permission.edit',[
            'permission' => $permission,
            'roles' => Role::all(),
            'permissions' => Permission::all(),
            'permissionstwo' => Permission::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Permission  $permission
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Permission $permission)
    {
        $permission->my_update($request);
        return redirect()->route('backoffice.permission.show', $permission);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Permission  $permission
     * @return \Illuminate\Http\Response
     */
    public function destroy(Permission $permission)
    {
        $this->authorize('delete', $permission);
        $role = $permission->role;
        $permission->delete();
        return response()->json(['success' => true, 'message' => "Permiso eliminado exitosamente."], 200);
    }

    public function restore(Permission $permission)
    {
        //
    }

    public function forcedelete(Permission $permission)
    {
        //
    }

    public function print(Permission $permission)
    {
        //
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new PermissionExport, 'Permisos.xlsx');
        return redirect()->route('backoffice.permission.index');
        alert('Éxito','Permisos exportados','success');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.permission.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new PermissionImport, $request->file('excel'));
        return redirect()->route('backoffice.permission.index');
        alert('Éxito','Permisos importados','success');
    }
}
