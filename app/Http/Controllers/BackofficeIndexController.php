<?php

namespace App\Http\Controllers;

use App\Models\Index;
use App\Models\Property;
use App\Models\Service;
use App\Models\TypeForm;
use App\Models\User;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Controlador Backoffice dedicado para Mensajes de Contáctanos, Consultas Web y Solicitudes (tabla `indexes`).
 */
class BackofficeIndexController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function resolveRecord($identifier): Index
    {
        $query = Index::withTrashed()->with(['type_form', 'property', 'service', 'agency', 'agent', 'ceo']);
        if (is_numeric($identifier)) {
            $found = (clone $query)->where('id', (int) $identifier)->first();
            if ($found) {
                return $found;
            }
        }
        if (Schema::hasColumn('indexes', 'slug')) {
            $bySlug = (clone $query)->where('slug', (string) $identifier)->first();
            if ($bySlug) {
                return $bySlug;
            }
        }
        abort(404, 'Registro de contacto no encontrado.');
    }

    protected function formLookups(): array
    {
        $typeForms = collect();
        $agents = collect();
        $properties = collect();
        $services = collect();

        try {
            $typeForms = TypeForm::where('active', 'Si')->orderBy('name', 'ASC')->get();
        } catch (\Throwable $e) {}
        try {
            $agents = User::where('active', 'Si')->orderBy('fullname', 'ASC')->get(['id', 'fullname', 'name', 'last_name', 'email']);
        } catch (\Throwable $e) {}
        try {
            $properties = Property::where('active', 'Si')->orderBy('id', 'DESC')->limit(200)->get(['id', 'code', 'title']);
        } catch (\Throwable $e) {}
        try {
            $services = Service::where('active', 'Si')->orderBy('name', 'ASC')->get(['id', 'name']);
        } catch (\Throwable $e) {}

        return compact('typeForms', 'agents', 'properties', 'services');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Index::withTrashed()
                ->with(['type_form'])
                ->orderBy('id', 'DESC');

            return DataTables::of($query)
                ->addColumn('type_form', function ($row) {
                    return e(optional($row->type_form)->name ?: 'Formulario Web');
                })
                ->editColumn('message', function ($row) {
                    return e(Str::limit(strip_tags((string) ($row->message ?? '')), 90));
                })
                ->editColumn('active', function ($row) {
                    if ($row->deleted_at) {
                        return '<span class="cmi-badge-red">Eliminado</span>';
                    }
                    return ($row->active ?? 'Si') === 'Si'
                        ? '<span class="cmi-badge-green">Activo</span>'
                        : '<span class="cmi-badge-slate">Atendido</span>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('d/m/Y H:i') : '—';
                })
                ->editColumn('updated_at', function ($row) {
                    return $row->updated_at ? $row->updated_at->format('d/m/Y H:i') : '—';
                })
                ->editColumn('deleted_at', function ($row) {
                    return $row->deleted_at ? $row->deleted_at->format('d/m/Y H:i') : '—';
                })
                ->addColumn('action', function ($row) {
                    $showUrl = route('backoffice.index.show', $row->id);
                    $editUrl = route('backoffice.index.edit', $row->id);
                    $actions = '<div class="cmi-tbl-actions">';
                    $actions .= '<a href="' . $showUrl . '" class="cmi-act-btn cmi-act-view" title="Ver detalle"><i class="material-icons">visibility</i></a>';
                    $actions .= '<a href="' . $editUrl . '" class="cmi-act-btn cmi-act-edit" title="Editar"><i class="material-icons">edit</i></a>';
                    if ($row->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $row->id . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar"><i class="material-icons">restore</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $row->id . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['active', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.index.index');
    }

    public function create()
    {
        return view('theme.backoffice.pages.index.edit', array_merge([
            'index' => new Index(['active' => 'Si']),
            'isCreate' => true,
        ], $this->formLookups()));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_form_id' => 'nullable|integer',
            'name' => 'required|string|max:190',
            'phone' => 'nullable|string|max:60',
            'email' => 'nullable|email|max:190',
            'subject' => 'nullable|string|max:255',
            'date' => 'nullable|string|max:40',
            'time' => 'nullable|string|max:40',
            'message' => 'nullable|string|max:5000',
            'agent_id' => 'nullable|integer',
            'property_id' => 'nullable|integer',
            'service_id' => 'nullable|integer',
            'active' => 'nullable|in:Si,No',
        ]);

        $validated['active'] = $validated['active'] ?? 'Si';
        $validated['address_ip'] = $request->ip();
        $validated['agent_id'] = $validated['agent_id'] ?? Auth::id();

        $record = Index::create($validated);
        alert('Éxito', 'Mensaje de contacto registrado correctamente.', 'success');
        return redirect()->route('backoffice.index.show', $record->id);
    }

    public function show($index)
    {
        $record = $this->resolveRecord($index);

        return view('theme.backoffice.pages.index.show', [
            'index' => $record,
        ]);
    }

    public function edit($index)
    {
        $record = $this->resolveRecord($index);

        return view('theme.backoffice.pages.index.edit', array_merge([
            'index' => $record,
            'isCreate' => false,
        ], $this->formLookups()));
    }

    public function update(Request $request, $index)
    {
        $record = $this->resolveRecord($index);

        $validated = $request->validate([
            'type_form_id' => 'nullable|integer',
            'name' => 'required|string|max:190',
            'phone' => 'nullable|string|max:60',
            'email' => 'nullable|email|max:190',
            'subject' => 'nullable|string|max:255',
            'date' => 'nullable|string|max:40',
            'time' => 'nullable|string|max:40',
            'message' => 'nullable|string|max:5000',
            'agent_id' => 'nullable|integer',
            'property_id' => 'nullable|integer',
            'service_id' => 'nullable|integer',
            'active' => 'nullable|in:Si,No',
        ]);

        $record->update($validated);
        alert('Éxito', 'Registro de contacto actualizado correctamente.', 'success');
        return redirect()->route('backoffice.index.show', $record->id);
    }

    public function destroy(Request $request, $index)
    {
        $record = $this->resolveRecord($index);
        $record->delete();

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Mensaje eliminado correctamente.']);
        }
        alert('Éxito', 'Mensaje enviado a la papelera.', 'success');
        return redirect()->route('backoffice.index.index');
    }

    public function restore()
    {
        $trashed = Index::onlyTrashed()->with(['type_form', 'agent'])->orderBy('deleted_at', 'DESC')->limit(200)->get();
        return view('theme.backoffice.pages.index.restore', [
            'records' => $trashed,
        ]);
    }

    public function make_restore(Request $request, $id = null)
    {
        $targetId = $id ?: $request->input('id');
        $record = Index::onlyTrashed()->findOrFail((int) $targetId);
        $record->restore();

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Mensaje restaurado correctamente.']);
        }
        alert('Éxito', 'Mensaje restaurado correctamente.', 'success');
        return redirect()->route('backoffice.index.show', $record->id);
    }

    public function export()
    {
        $rows = Index::with('type_form')->orderBy('id', 'DESC')->limit(2000)->get();
        $filename = 'Mensajes_Contacto_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['ID', 'Tipo Formulario', 'Nombre', 'Teléfono', 'Email', 'Asunto', 'Mensaje', 'Fecha Cita', 'Hora', 'IP', 'Estado', 'Creado']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id,
                    optional($r->type_form)->name,
                    $r->name,
                    $r->phone,
                    $r->email,
                    $r->subject,
                    strip_tags((string) $r->message),
                    $r->date,
                    $r->time,
                    $r->address_ip,
                    $r->active,
                    optional($r->created_at)->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function import()
    {
        return redirect()->route('backoffice.index.index');
    }

    public function make_import(Request $request)
    {
        return redirect()->route('backoffice.index.index');
    }

    public function print()
    {
        return redirect()->route('backoffice.index.index');
    }

    public function generate()
    {
        return $this->export();
    }
}
