<?php

namespace App\Http\Controllers;

use App\Exports\PositionExport;
use App\Http\Requests\Position\StoreRequest;
use App\Http\Requests\Position\UpdateRequest;
use App\Imports\PositionImport;
use App\Models\Position;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

        if ($request->ajax()) {
            $status = $request->input('status', 'active');
            $query = Position::query()
                ->with(['users' => function ($q) {
                    $q->select('users.id', 'users.fullname', 'users.name', 'users.last_name')->orderBy('users.fullname', 'ASC');
                }])
                ->withCount('users');

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'all') {
                $query->withTrashed();
            }

            $positions = $query->orderBy('name', 'ASC')->get();

            return Datatables::of($positions)
                ->addIndexColumn()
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
                    return ($position->active ?? 'Si') === 'Si'
                        ? '<span class="cmi-badge-green">Activo</span>'
                        : '<span class="cmi-badge-amber">Inactivo</span>';
                })
                ->addColumn('created_fmt', function ($position) {
                    return $position->created_at ? $position->created_at->format('d/m/Y') : '-';
                })
                ->addColumn('action', function ($position) {
                    $nameEsc = e($position->name);
                    $actions = '<div class="cmi-tbl-actions">';
                    if ($position->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $position->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar cargo"><i class="material-icons">restore</i><span>Restaurar</span></a>';
                    } else {
                        $actions .= '<a href="' . route('backoffice.position.show', $position) . '" class="cmi-act-btn cmi-act-view" title="Ver detalle"><i class="material-icons">visibility</i></a>';
                        $actions .= '<a href="' . route('backoffice.position.edit', $position) . '" class="cmi-act-btn cmi-act-edit" title="Editar cargo"><i class="material-icons">edit</i></a>';
                        $actions .= '<a href="javascript:void(0)" data-id="' . $position->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar cargo"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['description', 'users_summary', 'status_badge', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.position.index', [
            'activeCount' => Position::count(),
            'trashedCount' => Position::onlyTrashed()->count(),
            'assignedCount' => Position::has('users')->count(),
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Position::class);
        return view('theme.backoffice.pages.position.create');
    }

    public function store(StoreRequest $request, Position $position)
    {
        $created = $position->store($request);
        return redirect()->route('backoffice.position.show', $created);
    }

    public function show(Position $position)
    {
        $this->authorize('view', $position);
        $position->load(['users' => function ($q) {
            $q->orderBy('fullname', 'ASC');
        }]);

        return view('theme.backoffice.pages.position.show', [
            'position' => $position,
            'users' => $position->users,
        ]);
    }

    public function edit(Position $position)
    {
        $this->authorize('update', $position);
        return view('theme.backoffice.pages.position.edit', [
            'position' => $position,
        ]);
    }

    public function update(UpdateRequest $request, Position $position)
    {
        $position->my_update($request);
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
        return view('theme.backoffice.pages.position.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', Position::class);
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
