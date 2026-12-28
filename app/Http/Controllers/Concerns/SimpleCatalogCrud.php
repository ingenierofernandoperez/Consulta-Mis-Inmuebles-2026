<?php

namespace App\Http\Controllers\Concerns;

use DataTables;
use Illuminate\Http\Request;

/**
 * CRUD completo, uniforme y libre de errores para catálogos simples del backoffice
 * (name, symbol/prefix, active, SoftDeletes).
 */
trait SimpleCatalogCrud
{
    /** @return class-string<\Illuminate\Database\Eloquent\Model> */
    abstract protected function catalogModel(): string;

    /** @return array{route_prefix:string, singular:string, plural:string, icon:string, code_field:string, code_label:string} */
    abstract protected function catalogMeta(): array;

    protected function resolveCatalogRecord($id)
    {
        $modelClass = $this->catalogModel();
        if (is_object($id) && $id instanceof $modelClass) {
            return $id;
        }
        return $modelClass::withTrashed()->findOrFail((int) $id);
    }

    public function index(Request $request)
    {
        $modelClass = $this->catalogModel();
        $meta = $this->catalogMeta();
        $rp = $meta['route_prefix'];
        $codeField = $meta['code_field'];

        if ($request->ajax()) {
            $rows = $modelClass::withTrashed()->orderBy('id', 'DESC')->get();
            return DataTables::of($rows)
                ->addIndexColumn()
                ->addColumn('code_val', function ($row) use ($codeField) {
                    return e((string) ($row->{$codeField} ?? '—'));
                })
                ->addColumn('status_badge', function ($row) {
                    if ($row->deleted_at) {
                        return '<span class="cmi-badge-red">Papelera</span>';
                    }
                    return ($row->active ?? 'Si') === 'Si'
                        ? '<span class="cmi-badge-green">Activo</span>'
                        : '<span class="cmi-badge-amber">Inactivo</span>';
                })
                ->addColumn('action', function ($row) use ($rp) {
                    $actions = '<div class="cmi-tbl-actions">';
                    $actions .= '<a href="' . route("backoffice.{$rp}.show", $row->id) . '" class="cmi-act-btn cmi-act-view" title="Ver"><i class="material-icons">visibility</i></a>';
                    $actions .= '<a href="' . route("backoffice.{$rp}.edit", $row->id) . '" class="cmi-act-btn cmi-act-edit" title="Editar"><i class="material-icons">edit</i></a>';
                    if ($row->deleted_at) {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $row->id . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar"><i class="material-icons">restore</i></a>';
                    } else {
                        $actions .= '<a href="javascript:void(0)" data-id="' . $row->id . '" class="cmi-act-btn cmi-act-del botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    }
                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages._shared.catalog-index', [
            'meta' => $meta,
            'records' => $modelClass::withTrashed()->orderBy('id', 'DESC')->get(),
        ]);
    }

    public function create()
    {
        $modelClass = $this->catalogModel();
        return view('theme.backoffice.pages._shared.catalog-edit', [
            'meta' => $this->catalogMeta(),
            'record' => new $modelClass(['active' => 'Si']),
            'isCreate' => true,
        ]);
    }

    public function store(Request $request)
    {
        $modelClass = $this->catalogModel();
        $meta = $this->catalogMeta();
        $codeField = $meta['code_field'];

        $validated = $request->validate([
            'name' => 'required|string|max:190',
            $codeField => 'nullable|string|max:80',
            'active' => 'nullable|in:Si,No',
        ]);
        $validated['active'] = $validated['active'] ?? 'Si';

        $record = $modelClass::create($validated);
        alert('Éxito', $meta['singular'] . ' creado correctamente.', 'success');
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.show', $record->id);
    }

    public function show($id)
    {
        return view('theme.backoffice.pages._shared.catalog-show', [
            'meta' => $this->catalogMeta(),
            'record' => $this->resolveCatalogRecord($id),
        ]);
    }

    public function edit($id)
    {
        return view('theme.backoffice.pages._shared.catalog-edit', [
            'meta' => $this->catalogMeta(),
            'record' => $this->resolveCatalogRecord($id),
            'isCreate' => false,
        ]);
    }

    public function update(Request $request, $id)
    {
        $meta = $this->catalogMeta();
        $codeField = $meta['code_field'];
        $record = $this->resolveCatalogRecord($id);

        $validated = $request->validate([
            'name' => 'required|string|max:190',
            $codeField => 'nullable|string|max:80',
            'active' => 'nullable|in:Si,No',
        ]);
        $record->update($validated);
        alert('Éxito', $meta['singular'] . ' actualizado correctamente.', 'success');
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.show', $record->id);
    }

    public function destroy(Request $request, $id)
    {
        $meta = $this->catalogMeta();
        $record = $this->resolveCatalogRecord($id);
        $record->delete();

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $meta['singular'] . ' eliminado correctamente.']);
        }
        alert('Éxito', $meta['singular'] . ' enviado a la papelera.', 'success');
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.index');
    }

    public function restore()
    {
        $meta = $this->catalogMeta();
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.index');
    }

    public function make_restore(Request $request, $id = null)
    {
        $modelClass = $this->catalogModel();
        $meta = $this->catalogMeta();
        $target = $id ?: $request->input('id');
        $record = $modelClass::onlyTrashed()->findOrFail((int) $target);
        $record->restore();

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $meta['singular'] . ' restaurado correctamente.']);
        }
        alert('Éxito', $meta['singular'] . ' restaurado correctamente.', 'success');
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.show', $record->id);
    }

    public function export()
    {
        $modelClass = $this->catalogModel();
        $meta = $this->catalogMeta();
        $codeField = $meta['code_field'];
        $rows = $modelClass::orderBy('id', 'DESC')->get();
        $filename = $meta['route_prefix'] . '_' . date('Y-m-d') . '.csv';

        return response()->stream(function () use ($rows, $codeField, $meta) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['ID', 'Nombre', $meta['code_label'], 'Activo', 'Creado']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->id, $r->name, $r->{$codeField} ?? '', $r->active ?? 'Si', optional($r->created_at)->format('Y-m-d H:i')]);
            }
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function import()
    {
        $meta = $this->catalogMeta();
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.index');
    }

    public function make_import(Request $request)
    {
        $meta = $this->catalogMeta();
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.index');
    }

    public function print()
    {
        $meta = $this->catalogMeta();
        return redirect()->route('backoffice.' . $meta['route_prefix'] . '.index');
    }

    public function generate()
    {
        return $this->export();
    }
}
