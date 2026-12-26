<?php

namespace App\Http\Controllers;

use App\Exports\PositionExport;
use App\Http\Requests\Position\StoreRequest;
use App\Http\Requests\Position\UpdateRequest;
use App\Imports\PositionImport;
use App\Models\Position;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class PositionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', Position::class);
        Position::ensureSchemaReady();

        $hasActive = Position::hasColumnSafe('active');
        $hasArea = Position::hasColumnSafe('area');
        $hasOrder = Position::hasColumnSafe('hierarchy_order');

        if ($request->ajax()) {
            $status = $request->input('status', 'active');
            $areaFilter = trim((string) $request->input('area', ''));

            $query = Position::query()
                ->with(['users' => function ($q) {
                    $q->select('users.id', 'users.fullname', 'users.name', 'users.last_name', 'users.slug')
                        ->orderBy('users.fullname', 'ASC');
                }])
                ->withCount('users');

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'inactive' && $hasActive) {
                $query->where('active', '!=', 'Si');
            } elseif ($status === 'all') {
                $query->withTrashed();
            } elseif ($hasActive) {
                $query->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                });
            }

            if ($areaFilter !== '' && $hasArea) {
                $query->where('area', $areaFilter);
            }

            if ($hasOrder) {
                $query->orderBy('hierarchy_order', 'ASC');
            }
            $positions = $query->orderBy('name', 'ASC')->get();

            return Datatables::of($positions)
                ->addIndexColumn()
                ->addColumn('position_info', function ($position) {
                    $name = e($position->name);
                    $area = e($position->area ?: 'General');
                    $order = (int) ($position->hierarchy_order ?? 50);
                    return '<div><strong style="color:#0f172a;display:block;">' . $name . '</strong>'
                        . '<span class="cmi-badge-slate" style="font-size:0.72rem;margin-top:3px;">' . $area . '</span>'
                        . ' <small style="color:#64748b;font-size:0.72rem;">Orden #' . $order . '</small></div>';
                })
                ->addColumn('description', function ($position) {
                    $plain = trim(strip_tags(html_entity_decode((string) $position->description)));
                    return $plain !== '' ? e(Str::limit($plain, 95)) : '<span class="cmi-muted">Sin descripción</span>';
                })
                ->addColumn('users_summary', function ($position) {
                    $cnt = (int) ($position->users_count ?? 0);
                    if ($cnt === 0) {
                        return '<span class="cmi-badge-slate">0 usuarios</span>';
                    }
                    $preview = $position->users->take(2)->map(function ($u) {
                        return $u->fullname ?: trim($u->name . ' ' . $u->last_name);
                    })->filter()->implode(', ');
                    $extra = $cnt > 2 ? ' +' . ($cnt - 2) : '';
                    return '<span class="cmi-badge-green">' . $cnt . '</span> <span class="cmi-muted" style="font-size:0.82rem;">' . e($preview . $extra) . '</span>';
                })
                ->addColumn('status_badge', function ($position) {
                    if ($position->deleted_at) {
                        return '<span class="cmi-badge-red">Eliminado</span>';
                    }
                    $isOn = ($position->active ?? 'Si') === 'Si';
                    $cls = $isOn ? 'cmi-badge-green' : 'cmi-badge-amber';
                    $lbl = $isOn ? 'Activo' : 'Inactivo';
                    return '<button type="button" class="' . $cls . ' botonToggleEstado" data-id="' . $position->id . '" data-url="' . route('backoffice.position.toggle_active', $position) . '" style="border:none;cursor:pointer;" title="Clic para activar o inactivar">' . $lbl . '</button>';
                })
                ->addColumn('created_fmt', function ($position) {
                    return $position->created_at ? $position->created_at->format('d/m/Y') : '-';
                })
                ->addColumn('action', function ($position) {
                    $nameEsc = e($position->name);
                    $actions = '<div class="cmi-tbl-actions">';
                    if ($position->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $position->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar cargo"><i class="material-icons">restore</i><span>Restaurar</span></a>';
                        $actions .= '<a href="javascript:void(0)" data-id="' . $position->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminarDefinitivo" title="Eliminar definitivamente"><i class="material-icons">delete_forever</i></a>';
                    } else {
                        if ((int) ($position->users_count ?? 0) > 0) {
                            $actions .= '<a href="' . route('backoffice.user.carnets', ['position_id' => $position->id]) . '" target="_blank" class="cmi-act-btn cmi-act-card" title="Carnets PDF de este cargo"><i class="material-icons">badge</i></a>';
                        }
                        $actions .= '<a href="' . route('backoffice.position.show', $position) . '" class="cmi-act-btn cmi-act-view" title="Ver detalle y asignar usuarios"><i class="material-icons">visibility</i></a>';
                        $actions .= '<a href="' . route('backoffice.position.edit', $position) . '" class="cmi-act-btn cmi-act-edit" title="Editar cargo"><i class="material-icons">edit</i></a>';
                        $actions .= '<a href="javascript:void(0)" data-id="' . $position->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Enviar a papelera"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['position_info', 'description', 'users_summary', 'status_badge', 'action'])
                ->make(true);
        }

        $activeCount = $hasActive
            ? Position::where(function ($q) { $q->where('active', 'Si')->orWhereNull('active'); })->count()
            : Position::count();
        $inactiveCount = $hasActive ? Position::where('active', '!=', 'Si')->count() : 0;

        return view('theme.backoffice.pages.position.index', [
            'activeCount' => $activeCount,
            'inactiveCount' => $inactiveCount,
            'trashedCount' => Position::onlyTrashed()->count(),
            'assignedCount' => Position::has('users')->count(),
            'areas' => Position::areaOptions(),
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Position::class);
        Position::ensureSchemaReady();

        $allUsers = User::where('active', 'Si')
            ->orderBy('fullname', 'ASC')
            ->get(['id', 'name', 'last_name', 'fullname', 'email', 'document']);

        return view('theme.backoffice.pages.position.create', [
            'areas' => Position::areaOptions(),
            'templates' => Position::suggestedTemplates(),
            'allUsers' => $allUsers,
        ]);
    }

    public function store(StoreRequest $request, Position $position)
    {
        $created = $position->store($request);
        return redirect()->route('backoffice.position.show', $created);
    }

    /**
     * Creación rápida AJAX (+ Nuevo Cargo) desde modales integrados en Usuarios / Asignación.
     */
    public function quickStore(Request $request)
    {
        $this->authorize('create', Position::class);
        Position::ensureSchemaReady();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('positions', 'name')->whereNull('deleted_at'),
            ],
            'area' => 'nullable|string|max:120',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Ingresa el nombre del cargo.',
            'name.unique' => 'Ya existe un cargo activo con ese nombre.',
        ]);

        $name = trim($validated['name']);
        $candidate = [
            'name' => $name,
            'slug' => Position::generateUniqueSlug($name),
            'area' => trim((string) ($validated['area'] ?? 'Comercial e Inmobiliaria')) ?: 'Comercial e Inmobiliaria',
            'hierarchy_order' => 50,
            'description' => $validated['description'] ?? null,
            'active' => 'Si',
        ];
        $safe = array_intersect_key($candidate, array_flip(Position::tableColumns()));
        try {
            $created = Position::create($safe);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'No se pudo guardar el cargo: ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Cargo "' . $created->name . '" creado correctamente.',
            'position' => [
                'id' => $created->id,
                'name' => $created->name,
                'area' => $created->area ?: 'General',
            ],
        ], 201);
    }

    public function show(Position $position)
    {
        $this->authorize('view', $position);
        Position::ensureSchemaReady();

        $position->load(['users' => function ($q) {
            $q->with(['roles:id,name', 'city:id,city_code,city_name'])
                ->orderBy('fullname', 'ASC');
        }]);

        $allUsers = User::with('roles:id,name')
            ->where('active', 'Si')
            ->orderBy('fullname', 'ASC')
            ->get(['id', 'name', 'last_name', 'fullname', 'email', 'document', 'photo', 'slug']);

        return view('theme.backoffice.pages.position.show', [
            'position' => $position,
            'users' => $position->users,
            'allUsers' => $allUsers,
        ]);
    }

    public function edit(Position $position)
    {
        $this->authorize('update', $position);
        Position::ensureSchemaReady();
        $position->load('users:id');

        $allUsers = User::where('active', 'Si')
            ->orderBy('fullname', 'ASC')
            ->get(['id', 'name', 'last_name', 'fullname', 'email', 'document']);

        return view('theme.backoffice.pages.position.edit', [
            'position' => $position,
            'areas' => Position::areaOptions(),
            'allUsers' => $allUsers,
            'assignedUserIds' => $position->users->pluck('id')->all(),
        ]);
    }

    public function update(UpdateRequest $request, Position $position)
    {
        $position->my_update($request);
        return redirect()->route('backoffice.position.show', $position);
    }

    /**
     * Activar / Inactivar un cargo en 1 clic.
     */
    public function toggleActive(Request $request, Position $position)
    {
        $this->authorize('update', $position);
        Position::ensureSchemaReady();

        if (Position::hasColumnSafe('active')) {
            $position->active = (($position->active ?? 'Si') === 'Si') ? 'No' : 'Si';
            $position->save();
        }

        $isOn = ($position->active ?? 'Si') === 'Si';
        $msg = $isOn ? 'Cargo activado correctamente.' : 'Cargo marcado como inactivo.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'active' => $position->active ?? 'Si', 'message' => $msg]);
        }
        alert('Estado actualizado', $msg, 'success');
        return redirect()->back();
    }

    /**
     * Sincronizar usuarios asignados directamente desde el detalle de un Cargo.
     */
    public function syncUsers(Request $request, Position $position)
    {
        $this->authorize('update', $position);
        $userIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('users', [])))));
        $position->users()->sync($userIds);

        alert('Colaboradores actualizados', 'Se sincronizaron ' . count($userIds) . ' usuario(s) en el cargo "' . $position->name . '".', 'success');
        return redirect()->route('backoffice.position.show', $position);
    }

    public function destroy(Request $request, Position $position)
    {
        $this->authorize('delete', $position);
        $position->delete();
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Cargo enviado a la papelera exitosamente.'], 200);
        }
        alert('Éxito', 'Cargo eliminado exitosamente.', 'success');
        return redirect()->route('backoffice.position.index');
    }

    public function restore()
    {
        $this->authorize('restore', Position::class);
        return redirect()->route('backoffice.position.index', ['status' => 'trashed']);
    }

    public function restore_item($id)
    {
        $this->authorize('restore', Position::class);
        $position = Position::onlyTrashed()->findOrFail($id);
        $position->restore();
        return response()->json(['success' => true, 'message' => 'Cargo restaurado exitosamente.'], 200);
    }

    public function force_delete(Request $request, $id)
    {
        $position = Position::onlyTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $position);
        $position->users()->detach();
        $position->forceDelete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Cargo eliminado definitivamente.'], 200);
        }
        alert('Eliminado', 'Cargo eliminado permanentemente.', 'success');
        return redirect()->route('backoffice.position.index', ['status' => 'trashed']);
    }

    public function make_restore(Request $request)
    {
        $this->authorize('restore', Position::class);
        $position = Position::onlyTrashed()->findOrFail($request->input('id'));
        $position->restore();
        alert('Éxito', 'Cargo restaurado correctamente', 'success');
        return redirect()->route('backoffice.position.index');
    }

    public function export()
    {
        $this->authorize('export', Position::class);
        return Excel::download(new PositionExport, 'Cargos-' . date('Y-m-d') . '.xlsx');
    }

    public function import()
    {
        $this->authorize('import', Position::class);
        Position::ensureSchemaReady();
        return view('theme.backoffice.pages.position.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', Position::class);
        Position::ensureSchemaReady();
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel.required' => 'Debes seleccionar un archivo Excel (.xlsx, .xls o .csv).',
            'excel.mimes' => 'Formato no soportado. Usa archivos .xlsx, .xls o .csv.',
        ]);

        try {
            Excel::import(new PositionImport, $request->file('excel'));
            alert('Éxito', 'Cargos importados correctamente', 'success');
        } catch (\Throwable $e) {
            alert('Error', 'No se pudo importar el archivo: ' . $e->getMessage(), 'error');
            return back();
        }
        return redirect()->route('backoffice.position.index');
    }

    public function print()
    {
        $this->authorize('index', Position::class);
        return redirect()->route('backoffice.position.index');
    }

    public function generate()
    {
        $this->authorize('index', Position::class);
        return redirect()->route('backoffice.position.index');
    }
}
