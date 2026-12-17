<?php

namespace App\Http\Controllers;

use App\Exports\RoleExport;
use App\Http\Requests\Role\StoreRequest;
use App\Http\Requests\Role\UpdateRequest;
use App\Imports\RoleImport;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:' . config('app.administrador_role'), 'auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', Role::class);

        if ($request->ajax()) {
            $status = $request->input('status', 'active');
            $query = Role::query()->withCount(['permissions', 'users']);

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'all') {
                $query->withTrashed();
            }

            $roles = $query->orderBy('id', 'ASC')->get();

            return Datatables::of($roles)
                ->addIndexColumn()
                ->addColumn('slug_badge', function ($role) {
                    return '<code class="cmi-code-pill">' . e($role->slug) . '</code>';
                })
                ->addColumn('description', function ($role) {
                    $plain = trim(strip_tags(html_entity_decode((string) $role->description)));
                    return $plain !== '' ? e(Str::limit($plain, 90)) : '<span class="cmi-muted">Sin descripción</span>';
                })
                ->addColumn('permissions_badge', function ($role) {
                    $cnt = (int) ($role->permissions_count ?? 0);
                    return '<span class="cmi-badge-blue">' . $cnt . ' permiso' . ($cnt === 1 ? '' : 's') . '</span>';
                })
                ->addColumn('users_badge', function ($role) {
                    $cnt = (int) ($role->users_count ?? 0);
                    return '<span class="cmi-badge-green">' . $cnt . ' usuario' . ($cnt === 1 ? '' : 's') . '</span>';
                })
                ->addColumn('status_badge', function ($role) {
                    if ($role->deleted_at) {
                        return '<span class="cmi-badge-red">Eliminado</span>';
                    }
                    return '<span class="cmi-badge-green">Activo</span>';
                })
                ->addColumn('created_fmt', function ($role) {
                    return $role->created_at ? $role->created_at->format('d/m/Y') : '-';
                })
                ->addColumn('action', function ($role) {
                    $nameEsc = e($role->name);
                    $actions = '<div class="cmi-tbl-actions">';
                    if ($role->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $role->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar rol"><i class="material-icons">restore</i><span>Restaurar</span></a>';
                    } else {
                        $actions .= '<a href="' . route('backoffice.role.show', $role) . '" class="cmi-act-btn cmi-act-view" title="Ver detalle"><i class="material-icons">visibility</i></a>';
                        $actions .= '<a href="' . route('backoffice.role.edit', $role) . '" class="cmi-act-btn cmi-act-edit" title="Editar rol"><i class="material-icons">edit</i></a>';
                        if ($role->slug !== config('app.administrador_role')) {
                            $actions .= '<a href="javascript:void(0)" data-id="' . $role->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar rol"><i class="material-icons">delete</i></a>';
                        }
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['slug_badge', 'description', 'permissions_badge', 'users_badge', 'status_badge', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.role.index', [
            'activeCount' => Role::count(),
            'trashedCount' => Role::onlyTrashed()->count(),
            'totalPermissions' => Permission::count(),
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Role::class);
        return view('theme.backoffice.pages.role.create');
    }

    public function store(StoreRequest $request, Role $role)
    {
        $role = $role->store($request);
        return redirect()->route('backoffice.role.show', $role);
    }

    public function show(Role $role)
    {
        $this->authorize('view', $role);
        $role->load(['permissions' => function ($q) {
            $q->orderBy('name', 'ASC');
        }, 'users' => function ($q) {
            $q->orderBy('fullname', 'ASC');
        }]);

        return view('theme.backoffice.pages.role.show', [
            'role' => $role,
            'permissions' => $role->permissions,
            'users' => $role->users,
        ]);
    }

    public function edit(Role $role)
    {
        $this->authorize('update', $role);
        return view('theme.backoffice.pages.role.edit', [
            'role' => $role,
        ]);
    }

    public function update(UpdateRequest $request, Role $role)
    {
        $role->my_update($request);
        return redirect()->route('backoffice.role.show', $role);
    }

    public function destroy(Request $request, Role $role)
    {
        $this->authorize('delete', $role);
        if ($role->slug === config('app.administrador_role')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'El rol Administrador del sistema no puede eliminarse.'], 422);
            }
            alert('Aviso', 'El rol Administrador del sistema no puede eliminarse.', 'warning');
            return redirect()->route('backoffice.role.index');
        }

        $role->delete();
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Rol enviado a la papelera exitosamente.'], 200);
        }
        alert('Éxito', 'Rol eliminado exitosamente.', 'success');
        return redirect()->route('backoffice.role.index');
    }

    public function restore()
    {
        $this->authorize('restore', Role::class);
        return redirect()->route('backoffice.role.index', ['status' => 'trashed']);
    }

    public function restore_item($id)
    {
        $this->authorize('restore', Role::class);
        $role = Role::onlyTrashed()->findOrFail($id);
        $role->restore();
        return response()->json(['success' => true, 'message' => 'Rol restaurado exitosamente.'], 200);
    }

    public function make_restore(Request $request)
    {
        $this->authorize('restore', Role::class);
        $role = Role::onlyTrashed()->findOrFail($request->input('id'));
        $role->restore();
        alert('Éxito', 'Rol restaurado correctamente', 'success');
        return redirect()->route('backoffice.role.index');
    }

    public function export()
    {
        $this->authorize('export', Role::class);
        return Excel::download(new RoleExport, 'Roles-' . date('Y-m-d') . '.xlsx');
    }

    public function import()
    {
        $this->authorize('import', Role::class);
        return view('theme.backoffice.pages.role.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', Role::class);
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel.required' => 'Debes seleccionar un archivo Excel (.xlsx, .xls o .csv).',
            'excel.mimes' => 'Formato no soportado. Usa archivos .xlsx, .xls o .csv.',
        ]);

        try {
            Excel::import(new RoleImport, $request->file('excel'));
            alert('Éxito', 'Roles importados correctamente', 'success');
        } catch (\Throwable $e) {
            alert('Error', 'No se pudo importar el archivo: ' . $e->getMessage(), 'error');
            return back();
        }
        return redirect()->route('backoffice.role.index');
    }

    public function print()
    {
        $this->authorize('index', Role::class);
        return redirect()->route('backoffice.role.index');
    }

    public function generate()
    {
        $this->authorize('index', Role::class);
        return redirect()->route('backoffice.role.index');
    }
}
