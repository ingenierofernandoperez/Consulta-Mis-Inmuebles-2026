<?php

namespace App\Http\Controllers;

use App\Exports\PermissionExport;
use App\Http\Requests\Permission\StoreRequest;
use App\Http\Requests\Permission\UpdateRequest;
use App\Imports\PermissionImport;
use App\Models\Permission;
use App\Models\Role;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:' . config('app.administrador_role'), 'auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', Permission::class);

        if ($request->ajax()) {
            $status = $request->input('status', 'active');
            $roleId = $request->input('role_id');

            $query = Permission::query()
                ->with(['role' => function ($q) {
                    $q->withTrashed();
                }])
                ->withCount('users');

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'all') {
                $query->withTrashed();
            }

            if (!empty($roleId)) {
                $query->where('role_id', (int) $roleId);
            }

            $permissions = $query->orderBy('role_id', 'ASC')->orderBy('name', 'ASC')->get();

            return Datatables::of($permissions)
                ->addIndexColumn()
                ->addColumn('slug_badge', function ($permission) {
                    return '<code class="cmi-code-pill">' . e($permission->slug) . '</code>';
                })
                ->addColumn('rol', function ($permission) {
                    $roleName = optional($permission->role)->name ?: 'Sin rol';
                    return '<span class="cmi-badge-blue">' . e($roleName) . '</span>';
                })
                ->addColumn('description', function ($permission) {
                    $plain = trim(strip_tags(html_entity_decode((string) $permission->description)));
                    return $plain !== '' ? e(Str::limit($plain, 85)) : '<span class="cmi-muted">Sin descripción</span>';
                })
                ->addColumn('users_badge', function ($permission) {
                    $cnt = (int) ($permission->users_count ?? 0);
                    return '<span class="cmi-badge-green">' . $cnt . '</span>';
                })
                ->addColumn('status_badge', function ($permission) {
                    return $permission->deleted_at
                        ? '<span class="cmi-badge-red">Eliminado</span>'
                        : '<span class="cmi-badge-green">Activo</span>';
                })
                ->addColumn('created_fmt', function ($permission) {
                    return $permission->created_at ? $permission->created_at->format('d/m/Y') : '-';
                })
                ->addColumn('action', function ($permission) {
                    $nameEsc = e($permission->name);
                    $actions = '<div class="cmi-tbl-actions">';
                    if ($permission->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $permission->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar permiso"><i class="material-icons">restore</i><span>Restaurar</span></a>';
                    } else {
                        $actions .= '<a href="' . route('backoffice.permission.show', $permission) . '" class="cmi-act-btn cmi-act-view" title="Ver detalle"><i class="material-icons">visibility</i></a>';
                        $actions .= '<a href="' . route('backoffice.permission.edit', $permission) . '" class="cmi-act-btn cmi-act-edit" title="Editar permiso"><i class="material-icons">edit</i></a>';
                        $actions .= '<a href="javascript:void(0)" data-id="' . $permission->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar permiso"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['slug_badge', 'rol', 'description', 'users_badge', 'status_badge', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.permission.index', [
            'activeCount' => Permission::count(),
            'trashedCount' => Permission::onlyTrashed()->count(),
            'roles' => Role::orderBy('name', 'ASC')->get(),
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    public function create(Request $request)
    {
        $this->authorize('create', Permission::class);
        return view('theme.backoffice.pages.permission.create', [
            'roles' => Role::orderBy('name', 'ASC')->get(),
            'permissions' => Permission::orderBy('name', 'ASC')->get(),
            'preselectedRoleId' => $request->input('role_id'),
        ]);
    }

    public function store(StoreRequest $request, Permission $permission)
    {
        $created = $permission->store($request);
        if ($request->input('save_and_new') === '1') {
            return redirect()->route('backoffice.permission.create', ['role_id' => $created->role_id]);
        }
        return redirect()->route('backoffice.permission.show', $created);
    }

    public function show(Permission $permission)
    {
        $this->authorize('view', $permission);
        $permission->load(['role' => function ($q) {
            $q->withTrashed();
        }, 'users' => function ($q) {
            $q->orderBy('fullname', 'ASC');
        }]);

        return view('theme.backoffice.pages.permission.show', [
            'permission' => $permission,
        ]);
    }

    public function edit(Permission $permission)
    {
        $this->authorize('update', $permission);
        return view('theme.backoffice.pages.permission.edit', [
            'permission' => $permission,
            'roles' => Role::orderBy('name', 'ASC')->get(),
            'permissions' => Permission::orderBy('name', 'ASC')->get(),
        ]);
    }

    public function update(UpdateRequest $request, Permission $permission)
    {
        $permission->my_update($request);
        return redirect()->route('backoffice.permission.show', $permission);
    }

    public function destroy(Request $request, Permission $permission)
    {
        $this->authorize('delete', $permission);
        $permission->delete();
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Permiso enviado a la papelera exitosamente.'], 200);
        }
        alert('Éxito', 'Permiso eliminado exitosamente.', 'success');
        return redirect()->route('backoffice.permission.index');
    }

    public function restore()
    {
        $this->authorize('restore', Permission::class);
        return redirect()->route('backoffice.permission.index', ['status' => 'trashed']);
    }

    public function restore_item($id)
    {
        $this->authorize('restore', Permission::class);
        $permission = Permission::onlyTrashed()->findOrFail($id);
        $permission->restore();
        return response()->json(['success' => true, 'message' => 'Permiso restaurado exitosamente.'], 200);
    }

    public function make_restore(Request $request)
    {
        $this->authorize('restore', Permission::class);
        $permission = Permission::onlyTrashed()->findOrFail($request->input('id'));
        $permission->restore();
        alert('Éxito', 'Permiso restaurado correctamente', 'success');
        return redirect()->route('backoffice.permission.index');
    }

    public function export()
    {
        $this->authorize('export', Permission::class);
        return Excel::download(new PermissionExport, 'Permisos-' . date('Y-m-d') . '.xlsx');
    }

    public function import()
    {
        $this->authorize('import', Permission::class);
        return view('theme.backoffice.pages.permission.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', Permission::class);
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel.required' => 'Debes seleccionar un archivo Excel (.xlsx, .xls o .csv).',
            'excel.mimes' => 'Formato no soportado. Usa archivos .xlsx, .xls o .csv.',
        ]);

        try {
            Excel::import(new PermissionImport, $request->file('excel'));
            alert('Éxito', 'Permisos importados correctamente', 'success');
        } catch (\Throwable $e) {
            alert('Error', 'No se pudo importar el archivo: ' . $e->getMessage(), 'error');
            return back();
        }
        return redirect()->route('backoffice.permission.index');
    }

    public function print()
    {
        $this->authorize('index', Permission::class);
        return redirect()->route('backoffice.permission.index');
    }

    public function generate()
    {
        $this->authorize('index', Permission::class);
        return redirect()->route('backoffice.permission.index');
    }
}
