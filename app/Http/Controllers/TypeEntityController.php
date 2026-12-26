<?php

namespace App\Http\Controllers;

use App\Exports\TypeEntityExport;
use App\Http\Requests\TypeEntity\StoreRequest;
use App\Http\Requests\TypeEntity\UpdateRequest;
use App\Imports\TypeEntityImport;
use App\Models\TypeEntity;
use App\Models\User;
use App\Services\ColombiaEntitiesCatalogService;
use DataTables;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TypeEntityController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewany()
    {
        return redirect()->route('backoffice.typeentity.index');
    }

    public function index(Request $request)
    {
        $this->authorize('index', User::class);

        $catalogService = new ColombiaEntitiesCatalogService();
        $catalogService->ensureCatalogBootstrapped();

        if ($request->ajax()) {
            $status = (string) $request->input('status', 'active');
            $query = TypeEntity::query()->withCount('entities');

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'all') {
                $query->withTrashed();
            } elseif ($status === 'frontend') {
                $query->where('active', 'Si')->where('show_in_frontend', 'Si');
            } elseif ($status === 'real_estate') {
                $query->where('active', 'Si')->where('is_real_estate', 'Si');
            } elseif ($status === 'entorno') {
                $query->where('active', 'Si')->where(function ($q) {
                    $q->where('is_real_estate', 'No')->orWhereNull('is_real_estate');
                });
            } else {
                $query->where(function ($q) {
                    $q->where('active', 'Si')->orWhereNull('active');
                });
            }

            return Datatables::of($query)
                ->addColumn('name_badge', function (TypeEntity $te) {
                    $color = $te->color ?: '#15803d';
                    $icon = $te->resolvedIcon();
                    $prefix = $te->prefix ? '<span style="margin-left:8px;padding:2px 7px;border-radius:6px;background:#f1f5f9;color:#475569;font-size:10.5px;font-weight:800;">' . e($te->prefix) . '</span>' : '';
                    $desc = $te->description
                        ? '<div style="font-size:11.5px;color:#64748b;margin-top:3px;max-width:340px;white-space:normal;line-height:1.35;">' . e(\Illuminate\Support\Str::limit(strip_tags((string) $te->description), 95)) . '</div>'
                        : '';
                    return '<div style="display:flex;align-items:flex-start;gap:10px;">'
                        . '<span style="width:32px;height:32px;border-radius:9px;background:' . e($color) . '1a;color:' . e($color) . ';display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="material-icons" style="font-size:18px;">' . e($icon) . '</i></span>'
                        . '<div><div style="font-weight:700;color:#0f172a;">' . e($te->name) . $prefix . '</div>' . $desc . '</div>'
                        . '</div>';
                })
                ->addColumn('scope_badge', function (TypeEntity $te) {
                    if ($te->isRealEstateCategory()) {
                        return '<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;background:#ecfdf5;color:#166534;border:1px solid #86efac;font-size:11.5px;font-weight:700;">🏛 Gestión Inmobiliaria</span>';
                    }
                    return '<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;font-size:11.5px;font-weight:700;">📍 Entorno Cercano</span>';
                })
                ->addColumn('entities_count_badge', function (TypeEntity $te) {
                    $cnt = (int) ($te->entities_count ?? 0);
                    $url = route('backoffice.entity.index', ['type_entity_id' => $te->id]);
                    return '<a href="' . $url . '" style="display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;font-size:12px;font-weight:800;text-decoration:none;">' . $cnt . ' entidades</a>';
                })
                ->addColumn('frontend_toggle', function (TypeEntity $te) {
                    if ($te->deleted_at) {
                        return '<span class="cmi-badge is-red">Papelera</span>';
                    }
                    $on = ($te->show_in_frontend ?? 'No') === 'Si';
                    $style = $on
                        ? 'background:#15803d;color:#ffffff;border:1px solid #15803d;'
                        : 'background:#f8fafc;color:#475569;border:1px solid #cbd5e1;';
                    $label = $on ? '✓ Visible en Frontend' : '✕ Solo Panel Interno';
                    return '<button type="button" class="btn-toggle-cat-frontend" data-id="' . $te->id . '" style="cursor:pointer;padding:5px 12px;border-radius:999px;font-size:11.5px;font-weight:700;' . $style . '">' . $label . '</button>';
                })
                ->addColumn('action', function (TypeEntity $te) {
                    if ($te->deleted_at) {
                        return '<div class="divAcciones">'
                            . '<button type="button" class="cmi-act-btn is-restore btn-restore-cat" data-id="' . $te->id . '" data-name="' . e($te->name) . '" title="Restaurar"><i class="material-icons">restore</i></button>'
                            . '</div>';
                    }
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="' . route('backoffice.typeentity.show', $te) . '" class="cmi-act-btn is-view" title="Ver"><i class="material-icons">visibility</i></a>';
                    $actions .= '<a href="' . route('backoffice.typeentity.edit', $te) . '" class="cmi-act-btn is-edit" title="Editar"><i class="material-icons">edit</i></a>';
                    $actions .= '<a href="javascript:void(0)" data-name="' . e($te->name) . '" data-id="' . $te->id . '" class="cmi-act-btn is-del botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->filterColumn('name_badge', function ($q, $kw) {
                    $q->where(function ($sub) use ($kw) {
                        $sub->where('name', 'LIKE', "%{$kw}%")
                            ->orWhere('prefix', 'LIKE', "%{$kw}%")
                            ->orWhere('description', 'LIKE', "%{$kw}%");
                    });
                })
                ->rawColumns(['name_badge', 'scope_badge', 'entities_count_badge', 'frontend_toggle', 'action'])
                ->make(true);
        }

        return view('theme.backoffice.pages.typeentity.index', [
            'activeCount' => TypeEntity::where(function ($q) {
                $q->where('active', 'Si')->orWhereNull('active');
            })->count(),
            'frontendCount' => TypeEntity::where('active', 'Si')->where('show_in_frontend', 'Si')->count(),
            'realEstateCount' => TypeEntity::where('active', 'Si')->where('is_real_estate', 'Si')->count(),
            'entornoCount' => TypeEntity::where('active', 'Si')->where(function ($q) {
                $q->where('is_real_estate', 'No')->orWhereNull('is_real_estate');
            })->count(),
            'trashedCount' => TypeEntity::onlyTrashed()->count(),
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    /**
     * Activa o desactiva en 1 clic la publicación de una categoría completa en el frontend (/entidades).
     */
    public function toggleFrontend(Request $request, TypeEntity $typeentity)
    {
        $this->authorize('update', $typeentity);
        TypeEntity::ensureSchemaReady();

        $next = ($typeentity->show_in_frontend ?? 'No') === 'Si' ? 'No' : 'Si';
        $typeentity->show_in_frontend = $next;
        $typeentity->save();

        return response()->json([
            'success' => true,
            'show_in_frontend' => $next,
            'message' => $next === 'Si'
                ? "La categoría «{$typeentity->name}» ahora es visible en el Directorio Público Frontend."
                : "La categoría «{$typeentity->name}» ahora es solo de uso interno (oculta en el frontend).",
        ]);
    }

    public function create()
    {
        $this->authorize('create', TypeEntity::class);
        TypeEntity::ensureSchemaReady();
        return view('theme.backoffice.pages.typeentity.create', [
            'type_entities' => TypeEntity::orderBy('name', 'ASC')->get(),
        ]);
    }

    public function store(StoreRequest $request, TypeEntity $typeentity)
    {
        $typeentity = $typeentity->store($request);
        return redirect()->route('backoffice.typeentity.show', $typeentity);
    }

    public function show(TypeEntity $typeentity)
    {
        $this->authorize('view', $typeentity);
        TypeEntity::ensureSchemaReady();
        $typeentity->loadCount('entities');
        $sampleEntities = $typeentity->entities()->with(['city', 'state'])->orderBy('name', 'ASC')->take(25)->get();

        return view('theme.backoffice.pages.typeentity.show', [
            'typeentity' => $typeentity,
            'sampleEntities' => $sampleEntities,
        ]);
    }

    public function edit(TypeEntity $typeentity)
    {
        $this->authorize('update', $typeentity);
        TypeEntity::ensureSchemaReady();
        return view('theme.backoffice.pages.typeentity.edit', [
            'typeentity' => $typeentity,
        ]);
    }

    public function update(UpdateRequest $request, TypeEntity $typeentity)
    {
        $typeentity->my_update($request);
        return redirect()->route('backoffice.typeentity.show', $typeentity);
    }

    public function destroy(TypeEntity $typeentity)
    {
        $this->authorize('delete', $typeentity);
        $typeentity->delete();
        return response()->json(['success' => true, 'message' => 'Tipo de entidad eliminado exitosamente.'], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(
            TypeEntity::class,
            'Tipos de Entidad',
            'backoffice.typeentity.index',
            'backoffice.typeentity.make_restore'
        );
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore(
            $request,
            TypeEntity::class,
            'backoffice.typeentity.index',
            'Tipos de Entidad',
            $id
        );
    }

    public function forcedelete(TypeEntity $typeentity)
    {
        $this->authorize('forceDelete', $typeentity);
        $typeentity->forceDelete();
        return response()->json(['success' => true, 'message' => 'Tipo de entidad eliminado definitivamente.'], 200);
    }

    public function print()
    {
        return redirect()->route('backoffice.typeentity.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.typeentity.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.typeentity.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new TypeEntityImport, $request->file('excel'));
        alert('Éxito', 'Tipos de entidad importados', 'success');
        return redirect()->route('backoffice.typeentity.index');
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new TypeEntityExport, 'Tipo de Entidades.xlsx');
    }
}
