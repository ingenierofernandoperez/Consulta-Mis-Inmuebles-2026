<?php

namespace App\Http\Controllers;

use App\Exports\SpecialityExport;
use App\Http\Requests\Speciality\StoreRequest;
use App\Http\Requests\Speciality\UpdateRequest;
use App\Imports\SpecialityImport;
use App\Models\Speciality;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class SpecialityController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index(Request $request)
    {
        $this->authorize('index', Speciality::class);
        Speciality::ensureSchemaReady();

        if ($request->ajax()) {
            $status = $request->input('status', 'active');
            $query = Speciality::query()
                ->with(['users' => function ($q) {
                    $q->select('users.id', 'users.fullname', 'users.name', 'users.last_name')->orderBy('users.fullname', 'ASC');
                }])
                ->withCount('users');

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'all') {
                $query->withTrashed();
            }

            $specialities = $query->orderBy('name', 'ASC')->get();

            return Datatables::of($specialities)
                ->addIndexColumn()
                ->addColumn('description', function ($speciality) {
                    $plain = trim(strip_tags(html_entity_decode((string) $speciality->description)));
                    return $plain !== '' ? e(Str::limit($plain, 95)) : '<span class="cmi-muted">Sin descripción</span>';
                })
                ->addColumn('users_summary', function ($speciality) {
                    $cnt = (int) ($speciality->users_count ?? 0);
                    if ($cnt === 0) {
                        return '<span class="cmi-badge-slate">0 usuarios</span>';
                    }
                    $preview = $speciality->users->take(2)->map(function ($u) {
                        return $u->fullname ?: trim($u->name . ' ' . $u->last_name);
                    })->filter()->implode(', ');
                    $extra = $cnt > 2 ? ' +' . ($cnt - 2) : '';
                    return '<span class="cmi-badge-green">' . $cnt . '</span> <span class="cmi-muted" style="font-size:0.82rem;">' . e($preview . $extra) . '</span>';
                })
                ->addColumn('status_badge', function ($speciality) {
                    if ($speciality->deleted_at) {
                        return '<span class="cmi-badge-red">Eliminado</span>';
                    }
                    $isActive = ($speciality->active ?? 'Si') === 'Si';
                    $cls = $isActive ? 'cmi-badge-green' : 'cmi-badge-amber';
                    $lbl = $isActive ? 'Activa' : 'Inactiva';
                    return '<button type="button" class="btnToggleSpeciality ' . $cls . '" data-id="' . $speciality->id . '" title="Clic para cambiar estado" style="border:none;cursor:pointer;">' . $lbl . '</button>';
                })
                ->addColumn('created_fmt', function ($speciality) {
                    return $speciality->created_at ? $speciality->created_at->format('d/m/Y') : '-';
                })
                ->addColumn('action', function ($speciality) {
                    $nameEsc = e($speciality->name);
                    $actions = '<div class="cmi-tbl-actions">';
                    if ($speciality->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $speciality->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar especialidad"><i class="material-icons">restore</i><span>Restaurar</span></a>';
                    } else {
                        $actions .= '<a href="' . route('backoffice.speciality.show', $speciality) . '" class="cmi-act-btn cmi-act-view" title="Ver detalle"><i class="material-icons">visibility</i></a>';
                        $actions .= '<a href="' . route('backoffice.speciality.edit', $speciality) . '" class="cmi-act-btn cmi-act-edit" title="Editar especialidad"><i class="material-icons">edit</i></a>';
                        $actions .= '<a href="javascript:void(0)" data-id="' . $speciality->id . '" data-name="' . $nameEsc . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar especialidad"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['description', 'users_summary', 'status_badge', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.speciality.index', [
            'activeCount' => Speciality::count(),
            'trashedCount' => Speciality::onlyTrashed()->count(),
            'assignedCount' => Speciality::has('users')->count(),
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Speciality::class);
        Speciality::ensureSchemaReady();
        return view('theme.backoffice.pages.speciality.create');
    }

    public function store(StoreRequest $request, Speciality $speciality)
    {
        Speciality::ensureSchemaReady();
        $created = $speciality->store($request);
        return redirect()->route('backoffice.speciality.show', $created);
    }

    public function show(Speciality $speciality)
    {
        $this->authorize('view', $speciality);
        Speciality::ensureSchemaReady();
        $speciality->load(['users' => function ($q) {
            $q->orderBy('fullname', 'ASC');
        }]);

        return view('theme.backoffice.pages.speciality.show', [
            'speciality' => $speciality,
            'users' => $speciality->users,
        ]);
    }

    public function edit(Speciality $speciality)
    {
        $this->authorize('update', $speciality);
        Speciality::ensureSchemaReady();
        return view('theme.backoffice.pages.speciality.edit', [
            'speciality' => $speciality,
        ]);
    }

    public function update(UpdateRequest $request, Speciality $speciality)
    {
        Speciality::ensureSchemaReady();
        $speciality->my_update($request);
        return redirect()->route('backoffice.speciality.show', $speciality);
    }

    public function toggleActive($id)
    {
        Speciality::ensureSchemaReady();
        $speciality = Speciality::findOrFail($id);
        $this->authorize('update', $speciality);
        $speciality->active = ($speciality->active ?? 'Si') === 'Si' ? 'No' : 'Si';
        $speciality->save();

        return response()->json([
            'success' => true,
            'active' => $speciality->active,
            'message' => $speciality->active === 'Si' ? 'Especialidad activada.' : 'Especialidad desactivada.',
        ]);
    }

    public function destroy(Request $request, Speciality $speciality)
    {
        $this->authorize('delete', $speciality);
        $speciality->delete();
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Especialidad enviada a la papelera exitosamente.'], 200);
        }
        alert('Éxito', 'Especialidad eliminada exitosamente.', 'success');
        return redirect()->route('backoffice.speciality.index');
    }

    public function restore()
    {
        $this->authorize('restore', Speciality::class);
        return redirect()->route('backoffice.speciality.index', ['status' => 'trashed']);
    }

    public function restore_item($id)
    {
        $this->authorize('restore', Speciality::class);
        $speciality = Speciality::onlyTrashed()->findOrFail($id);
        $speciality->restore();
        return response()->json(['success' => true, 'message' => 'Especialidad restaurada exitosamente.'], 200);
    }

    public function make_restore(Request $request)
    {
        $this->authorize('restore', Speciality::class);
        $speciality = Speciality::onlyTrashed()->findOrFail($request->input('id'));
        $speciality->restore();
        alert('Éxito', 'Especialidad restaurada correctamente', 'success');
        return redirect()->route('backoffice.speciality.index');
    }

    public function export()
    {
        $this->authorize('export', Speciality::class);
        return Excel::download(new SpecialityExport, 'Especialidades-' . date('Y-m-d') . '.xlsx');
    }

    public function import()
    {
        $this->authorize('import', Speciality::class);
        return view('theme.backoffice.pages.speciality.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', Speciality::class);
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel.required' => 'Debes seleccionar un archivo Excel (.xlsx, .xls o .csv).',
            'excel.mimes' => 'Formato no soportado. Usa archivos .xlsx, .xls o .csv.',
        ]);

        try {
            Excel::import(new SpecialityImport, $request->file('excel'));
            alert('Éxito', 'Especialidades importadas correctamente', 'success');
        } catch (\Throwable $e) {
            alert('Error', 'No se pudo importar el archivo: ' . $e->getMessage(), 'error');
            return back();
        }
        return redirect()->route('backoffice.speciality.index');
    }

    public function print()
    {
        $this->authorize('index', Speciality::class);
        return redirect()->route('backoffice.speciality.index');
    }

    public function generate()
    {
        $this->authorize('index', Speciality::class);
        return redirect()->route('backoffice.speciality.index');
    }
}
