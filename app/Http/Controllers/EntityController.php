<?php

namespace App\Http\Controllers;

use App\Exports\EntityExport;
use App\Http\Requests\Entity\StoreRequest;
use App\Http\Requests\Entity\UpdateRequest;
use App\Imports\EntityImport;
use App\Models\Agency;
use App\Models\City;
use App\Models\Country;
use App\Models\Entity;
use App\Models\Neighborhood;
use App\Models\State;
use App\Models\TypeDirection;
use App\Models\TypeEntity;
use App\Models\User;
use App\Services\ColombiaEntitiesCatalogService;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class EntityController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified'])->except([
            'publicDirectory',
            'publicData',
            'publicCities',
        ]);
    }

    public function viewany()
    {
        return redirect()->route('backoffice.entity.index');
    }

    /**
     * Listado moderno del módulo Entidades en Backoffice con filtros, KPIs y switches 1 clic.
     */
    public function index(Request $request)
    {
        $this->authorize('index', User::class);

        $catalogService = new ColombiaEntitiesCatalogService();
        $catalogService->ensureCatalogBootstrapped();

        if ($request->ajax()) {
            $status = (string) $request->input('status', 'active');
            $typeId = $request->input('type_entity_id');
            $stateCode = $request->input('state_code');
            $cityCode = $request->input('city_code');

            $query = Entity::query()
                ->select([
                    'entities.id',
                    'entities.name',
                    'entities.nit',
                    'entities.type_entity_id',
                    'entities.representative_name',
                    'entities.representative_title',
                    'entities.country_code',
                    'entities.state_code',
                    'entities.city_code',
                    'entities.address',
                    'entities.phone',
                    'entities.whatsapp',
                    'entities.email',
                    'entities.url',
                    'entities.schedule',
                    'entities.latitude',
                    'entities.longitude',
                    'entities.active',
                    'entities.show_in_frontend',
                    'entities.deleted_at',
                    'type_entities.name AS type_entity_name',
                    'type_entities.color AS type_entity_color',
                    'type_entities.is_real_estate AS type_is_real_estate',
                    'type_entities.show_in_frontend AS type_show_in_frontend',
                    'states.state_name AS state_name',
                    'cities.city_name AS city_name',
                ])
                ->leftJoin('type_entities', 'entities.type_entity_id', '=', 'type_entities.id')
                ->leftJoin('states', 'entities.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'entities.city_code', '=', 'cities.city_code');

            if ($status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($status === 'all') {
                $query->withTrashed();
            } elseif ($status === 'inactive') {
                $query->where('entities.active', 'No');
            } elseif ($status === 'frontend') {
                $query->where('entities.active', 'Si')
                    ->where('entities.show_in_frontend', 'Si')
                    ->where('type_entities.active', 'Si')
                    ->where('type_entities.show_in_frontend', 'Si');
            } elseif ($status === 'real_estate') {
                $query->where('entities.active', 'Si')
                    ->where('type_entities.is_real_estate', 'Si');
            } elseif ($status === 'entorno') {
                $query->where('entities.active', 'Si')
                    ->where(function ($q) {
                        $q->where('type_entities.is_real_estate', 'No')
                            ->orWhereNull('type_entities.is_real_estate');
                    });
            } else {
                $query->where(function ($q) {
                    $q->where('entities.active', 'Si')->orWhereNull('entities.active');
                });
            }

            if (!empty($typeId)) {
                $query->where('entities.type_entity_id', (int) $typeId);
            }
            if (!empty($stateCode)) {
                $query->where('entities.state_code', $stateCode);
            }
            if (!empty($cityCode)) {
                $query->where('entities.city_code', $cityCode);
            }

            return Datatables::of($query)
                ->addColumn('entity_info', function ($row) {
                    $name = e($row->name);
                    $nit = $row->nit ? '<span style="font-size:11px;color:#64748b;display:inline-block;margin-left:6px;">NIT ' . e($row->nit) . '</span>' : '';
                    $plainAddr = trim(strip_tags((string) $row->address));
                    $addrHtml = $plainAddr !== ''
                        ? '<div style="font-size:11.5px;color:#475569;margin-top:2px;max-width:290px;white-space:normal;line-height:1.35;">' . e(Str::limit($plainAddr, 90)) . '</div>'
                        : '';
                    return '<div style="font-weight:700;color:#0f172a;line-height:1.3;">' . $name . $nit . '</div>' . $addrHtml;
                })
                ->addColumn('type_badge', function ($row) {
                    $typeName = $row->type_entity_name ?: 'Sin categoría';
                    $color = $row->type_entity_color ?: '#15803d';
                    $scopeTag = ($row->type_is_real_estate === 'Si')
                        ? '<div style="font-size:10.5px;color:#15803d;font-weight:700;margin-top:3px;">Gestión Inmobiliaria</div>'
                        : '<div style="font-size:10.5px;color:#64748b;font-weight:600;margin-top:3px;">Entorno Cercano</div>';
                    return '<span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:700;background:' . e($color) . '18;color:' . e($color) . ';border:1px solid ' . e($color) . '40;">'
                        . e($typeName) . '</span>' . $scopeTag;
                })
                ->addColumn('representative', function ($row) {
                    if (empty($row->representative_name)) {
                        return '<span style="color:#94a3b8;font-size:12px;">Sin asignar</span>';
                    }
                    $title = $row->representative_title
                        ? '<div style="font-size:11px;color:#64748b;margin-top:2px;">' . e($row->representative_title) . '</div>'
                        : '';
                    return '<div style="font-weight:700;color:#1e293b;font-size:12.5px;">' . e($row->representative_name) . '</div>' . $title;
                })
                ->addColumn('location', function ($row) {
                    $city = $row->city_name ?: '—';
                    $state = $row->state_name ?: '';
                    $hasGps = !empty($row->latitude) && !empty($row->longitude);
                    $gps = $hasGps
                        ? '<span style="display:inline-block;margin-top:2px;font-size:10.5px;color:#0f766e;font-weight:700;">● GPS listo</span>'
                        : '';
                    return '<div style="font-weight:700;color:#0f172a;font-size:12.5px;">' . e($city) . '</div>'
                        . ($state ? '<div style="font-size:11.5px;color:#64748b;">' . e($state) . '</div>' : '')
                        . $gps;
                })
                ->addColumn('contact', function ($row) {
                    $lines = [];
                    if (!empty($row->phone)) {
                        $lines[] = '<div style="font-size:12px;color:#0f172a;font-weight:600;">☎ ' . e(Str::limit($row->phone, 36)) . '</div>';
                    }
                    if (!empty($row->email)) {
                        $lines[] = '<div style="font-size:11.2px;color:#475569;word-break:break-all;">✉ ' . e(Str::limit($row->email, 38)) . '</div>';
                    }
                    if (!empty($row->url)) {
                        $href = preg_match('#^https?://#i', $row->url) ? $row->url : 'https://' . ltrim($row->url, '/');
                        $lines[] = '<div style="font-size:11.2px;"><a href="' . e($href) . '" target="_blank" rel="noopener" style="color:#15803d;font-weight:700;text-decoration:underline;">🌐 Sitio web</a></div>';
                    }
                    return !empty($lines) ? implode('', $lines) : '<span style="color:#94a3b8;font-size:12px;">Sin datos</span>';
                })
                ->addColumn('frontend_toggle', function ($row) {
                    if ($row->deleted_at) {
                        return '<span class="cmi-badge is-red">Papelera</span>';
                    }
                    $entVisible = ($row->show_in_frontend ?? 'Si') === 'Si';
                    $catVisible = ($row->type_show_in_frontend ?? 'No') === 'Si';
                    $isPublicNow = $entVisible && $catVisible && (($row->active ?? 'Si') === 'Si');

                    $btnStyle = $entVisible
                        ? 'background:#dcfce7;color:#166534;border:1px solid #86efac;'
                        : 'background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;';
                    $btnLabel = $entVisible ? '✓ Sí (Entidad)' : '✕ No (Oculta)';

                    $hint = '';
                    if ($entVisible && !$catVisible) {
                        $hint = '<div style="font-size:10px;color:#b45309;margin-top:3px;font-weight:700;" title="Activa la categoría en Tipos de Entidades para publicarla en el frontend">Categoría oculta</div>';
                    } elseif ($isPublicNow) {
                        $hint = '<div style="font-size:10px;color:#15803d;margin-top:3px;font-weight:700;">● Pública en Web</div>';
                    }

                    return '<button type="button" class="btn-toggle-frontend" data-id="' . $row->id . '" style="cursor:pointer;padding:4px 10px;border-radius:999px;font-size:11.2px;font-weight:700;' . $btnStyle . '">' . $btnLabel . '</button>' . $hint;
                })
                ->addColumn('action', function ($row) {
                    if ($row->deleted_at) {
                        return '<div class="divAcciones">'
                            . '<button type="button" class="cmi-act-btn is-restore btn-restore-entity" data-id="' . $row->id . '" data-name="' . e($row->name) . '" title="Restaurar"><i class="material-icons">restore</i></button>'
                            . '</div>';
                    }
                    $showUrl = route('backoffice.entity.show', $row->id);
                    $editUrl = route('backoffice.entity.edit', $row->id);
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="' . $showUrl . '" class="cmi-act-btn is-view" title="Ver ficha"><i class="material-icons">visibility</i></a>';
                    $actions .= '<a href="' . $editUrl . '" class="cmi-act-btn is-edit" title="Editar"><i class="material-icons">edit</i></a>';
                    $actions .= '<a href="javascript:void(0)" data-name="' . e($row->name) . '" data-id="' . $row->id . '" class="cmi-act-btn is-del botonEliminar" title="Eliminar"><i class="material-icons">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->filterColumn('entity_info', function ($q, $kw) {
                    $q->where(function ($sub) use ($kw) {
                        $sub->where('entities.name', 'LIKE', "%{$kw}%")
                            ->orWhere('entities.nit', 'LIKE', "%{$kw}%")
                            ->orWhere('entities.address', 'LIKE', "%{$kw}%");
                    });
                })
                ->filterColumn('type_badge', function ($q, $kw) {
                    $q->where('type_entities.name', 'LIKE', "%{$kw}%");
                })
                ->filterColumn('representative', function ($q, $kw) {
                    $q->where(function ($sub) use ($kw) {
                        $sub->where('entities.representative_name', 'LIKE', "%{$kw}%")
                            ->orWhere('entities.representative_title', 'LIKE', "%{$kw}%");
                    });
                })
                ->filterColumn('location', function ($q, $kw) {
                    $q->where(function ($sub) use ($kw) {
                        $sub->where('cities.city_name', 'LIKE', "%{$kw}%")
                            ->orWhere('states.state_name', 'LIKE', "%{$kw}%");
                    });
                })
                ->filterColumn('contact', function ($q, $kw) {
                    $q->where(function ($sub) use ($kw) {
                        $sub->where('entities.phone', 'LIKE', "%{$kw}%")
                            ->orWhere('entities.email', 'LIKE', "%{$kw}%")
                            ->orWhere('entities.url', 'LIKE', "%{$kw}%");
                    });
                })
                ->rawColumns(['entity_info', 'type_badge', 'representative', 'location', 'contact', 'frontend_toggle', 'action'])
                ->make(true);
        }

        $activeCount = Entity::where(function ($q) {
            $q->where('active', 'Si')->orWhereNull('active');
        })->count();
        $realEstateCount = Entity::where('entities.active', 'Si')
            ->join('type_entities', 'entities.type_entity_id', '=', 'type_entities.id')
            ->where('type_entities.is_real_estate', 'Si')
            ->count();
        $entornoCount = max(0, $activeCount - $realEstateCount);
        $frontendVisibleCount = Entity::visibleInFrontend()->count();
        $trashedCount = Entity::onlyTrashed()->count();

        $typeEntities = TypeEntity::where('active', 'Si')
            ->orderByRaw("CASE WHEN is_real_estate = 'Si' THEN 0 ELSE 1 END, name ASC")
            ->get();

        $states = State::whereIn('state_code', function ($q) {
            $q->select('state_code')->from('entities')->whereNotNull('state_code');
        })->orderBy('state_name', 'ASC')->get();

        if ($states->isEmpty()) {
            $states = State::where('country_code', 'COL')->orderBy('state_name', 'ASC')->get();
        }

        return view('theme.backoffice.pages.entity.index', [
            'activeCount' => $activeCount,
            'realEstateCount' => $realEstateCount,
            'entornoCount' => $entornoCount,
            'frontendVisibleCount' => $frontendVisibleCount,
            'trashedCount' => $trashedCount,
            'typeEntities' => $typeEntities,
            'states' => $states,
            'initialStatus' => $request->input('status', 'active'),
        ]);
    }

    /**
     * Cambia en 1 clic si una entidad se muestra en el directorio público frontend.
     */
    public function toggleFrontend(Request $request, Entity $entity)
    {
        $this->authorize('update', $entity);
        Entity::ensureSchemaReady();

        $next = ($entity->show_in_frontend ?? 'Si') === 'Si' ? 'No' : 'Si';
        $entity->show_in_frontend = $next;
        $entity->save();

        return response()->json([
            'success' => true,
            'show_in_frontend' => $next,
            'message' => $next === 'Si'
                ? 'Entidad habilitada para mostrarse en el directorio público (si su categoría también está habilitada).'
                : 'Entidad ocultada del directorio público (sigue disponible en el panel interno).',
        ]);
    }

    /**
     * Sincroniza y enriquece todo el catálogo colombiano de entidades inmobiliarias y de entorno.
     */
    public function syncCatalog(Request $request)
    {
        $this->authorize('index', User::class);

        $service = new ColombiaEntitiesCatalogService();
        $stats = $service->seedAll();

        $msg = sprintf(
            'Catálogo Colombia sincronizado: %d categorías nuevas, %d categorías actualizadas, %d entidades nuevas, %d enriquecidas y %d registros previos normalizados.',
            $stats['categories_created'],
            $stats['categories_updated'],
            $stats['entities_created'],
            $stats['entities_enriched'],
            $stats['existing_normalized']
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'message' => $msg,
            ]);
        }

        alert()->success('Catálogo Actualizado', $msg);
        return redirect()->route('backoffice.entity.index');
    }

    public function create()
    {
        $this->authorize('create', User::class);
        Entity::ensureSchemaReady();

        $countries = Country::where('active', 'Si')->orderBy('country_name', 'ASC')->get();
        $defaultCountry = 'COL';
        $states = State::where('country_code', $defaultCountry)->orderBy('state_name', 'ASC')->get();
        if ($states->isEmpty()) {
            $states = State::where('active', 'Si')->orderBy('state_name', 'ASC')->get();
        }
        $tolima = $states->first(function ($s) {
            return stripos((string) $s->state_name, 'tolima') !== false;
        });
        $defaultStateCode = $tolima ? $tolima->state_code : optional($states->first())->state_code;

        $cities = $defaultStateCode
            ? City::where('state_code', $defaultStateCode)->orderBy('city_name', 'ASC')->get()
            : collect();

        $ibague = $cities->first(function ($c) {
            return stripos((string) $c->city_name, 'ibag') !== false;
        });
        $defaultCityCode = $ibague ? $ibague->city_code : optional($cities->first())->city_code;

        $neighborhoods = $defaultCityCode
            ? Neighborhood::where('city_code', $defaultCityCode)->orderBy('neighborhood_name', 'ASC')->get()
            : collect();

        return view('theme.backoffice.pages.entity.create', [
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'defaultCountryCode' => $defaultCountry,
            'defaultStateCode' => $defaultStateCode,
            'defaultCityCode' => $defaultCityCode,
            'type_directions' => TypeDirection::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_entities' => TypeEntity::where('active', 'Si')
                ->orderByRaw("CASE WHEN is_real_estate = 'Si' THEN 0 ELSE 1 END, name ASC")
                ->get(),
            'contacts' => User::where('active', 'Si')->orderBy('fullname', 'ASC')->get(),
        ]);
    }

    public function store(StoreRequest $request, Entity $entity)
    {
        $entity = $entity->store($request);

        if ($request->hasFile('logo')) {
            $this->saveEntityLogo($request->file('logo'), $entity);
        }

        $entity->entity_code = trim(implode('-', array_filter([
            $entity->country_code,
            $entity->state_code,
            $entity->city_code,
            $entity->neighborhood_code,
            $entity->id,
        ])));
        $entity->save();

        alert()->success('Éxito', 'La entidad se ha creado correctamente.');
        return redirect()->route('backoffice.entity.show', $entity);
    }

    public function show(Entity $entity)
    {
        $this->authorize('view', $entity);
        Entity::ensureSchemaReady();
        $entity->load(['type_entity', 'country', 'state', 'city', 'neighborhood', 'type_direction', 'contact_user']);

        return view('theme.backoffice.pages.entity.show', [
            'entity' => $entity,
        ]);
    }

    public function edit(Entity $entity)
    {
        $this->authorize('update', $entity);
        Entity::ensureSchemaReady();

        $countries = Country::where('active', 'Si')->orderBy('country_name', 'ASC')->get();
        $selectedCountry = $entity->country_code ?: 'COL';
        $states = State::where('country_code', $selectedCountry)->orderBy('state_name', 'ASC')->get();
        if ($states->isEmpty()) {
            $states = State::where('active', 'Si')->orderBy('state_name', 'ASC')->get();
        }
        $cities = $entity->state_code
            ? City::where('state_code', $entity->state_code)->orderBy('city_name', 'ASC')->get()
            : collect();
        $neighborhoods = $entity->city_code
            ? Neighborhood::where('city_code', $entity->city_code)->orderBy('neighborhood_name', 'ASC')->get()
            : collect();

        return view('theme.backoffice.pages.entity.edit', [
            'entity' => $entity,
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'type_directions' => TypeDirection::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_entities' => TypeEntity::where('active', 'Si')
                ->orderByRaw("CASE WHEN is_real_estate = 'Si' THEN 0 ELSE 1 END, name ASC")
                ->get(),
            'contacts' => User::where('active', 'Si')->orderBy('fullname', 'ASC')->get(),
        ]);
    }

    public function update(UpdateRequest $request, Entity $entity)
    {
        $entity->my_update($request);

        if ($request->hasFile('logo')) {
            $this->saveEntityLogo($request->file('logo'), $entity);
        }

        $entity->entity_code = trim(implode('-', array_filter([
            $entity->country_code,
            $entity->state_code,
            $entity->city_code,
            $entity->neighborhood_code,
            $entity->id,
        ])));
        $entity->save();

        alert()->success('Éxito', 'La entidad se ha actualizado correctamente.');
        return redirect()->route('backoffice.entity.show', $entity);
    }

    protected function saveEntityLogo($file, Entity $entity): void
    {
        $dir = public_path('images/entities/images/logo');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $nameLogo = 'entity-' . $entity->id . '-' . time() . '.' . $ext;
        $moved = $file->move($dir, $nameLogo);
        if ($ext !== 'dng' && $ext !== 'svg') {
            \App\Support\BackofficeCrudHelper::safeResize($moved, null, 320);
        }
        $entity->logo = $nameLogo;
    }

    public function destroy(Entity $entity)
    {
        $this->authorize('delete', $entity);
        $entity->delete();
        return response()->json(['success' => true, 'message' => 'Entidad eliminada exitosamente.'], 200);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(
            Entity::class,
            'Entidades Inmobiliarias y Cercanas',
            'backoffice.entity.index',
            'backoffice.entity.make_restore'
        );
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore(
            $request,
            Entity::class,
            'backoffice.entity.index',
            'Entidades Inmobiliarias y Cercanas',
            $id
        );
    }

    public function forcedelete(Entity $entity)
    {
        $this->authorize('forceDelete', $entity);
        $entity->forceDelete();
        return response()->json(['success' => true, 'message' => 'Entidad eliminada definitivamente.'], 200);
    }

    public function print()
    {
        return redirect()->route('backoffice.entity.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.entity.index', ['auto_pdf' => 1]);
    }

    public function export(Request $request, User $user)
    {
        $this->authorize('export', $user);
        return Excel::download(new EntityExport, 'Entidades.xlsx');
    }

    public function import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        return view('theme.backoffice.pages.entity.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new EntityImport, $request->file('excel'));
        alert('Éxito', 'Entidades importadas', 'success');
        return redirect()->route('backoffice.entity.index');
    }

    public function states($country_id)
    {
        $raw = trim((string) $country_id);
        if ($raw === '') {
            return response()->json([]);
        }
        $country = is_numeric($raw) ? Country::find($raw) : null;
        $code = $country ? $country->country_code : $raw;

        return State::where('country_code', $code)
            ->orderBy('state_name', 'ASC')
            ->get();
    }

    public function cities($state_id)
    {
        $raw = trim((string) $state_id);
        if ($raw === '') {
            return response()->json([]);
        }

        $cities = City::where('state_code', $raw)
            ->orderBy('city_name', 'ASC')
            ->get();

        if ($cities->isEmpty() && ctype_digit($raw) && strlen($raw) === 1) {
            $cities = City::where('state_code', str_pad($raw, 2, '0', STR_PAD_LEFT))
                ->orderBy('city_name', 'ASC')
                ->get();
        }

        if ($cities->isEmpty() && ctype_digit($raw)) {
            $state = State::find($raw);
            if ($state && !empty($state->state_code)) {
                $cities = City::where('state_code', $state->state_code)
                    ->orderBy('city_name', 'ASC')
                    ->get();
            }
        }

        return $cities;
    }

    public function neighborhoods($city_id)
    {
        $raw = trim((string) $city_id);
        if ($raw === '') {
            return response()->json([]);
        }

        $neighborhoods = Neighborhood::where('city_code', $raw)
            ->orderBy('neighborhood_name', 'ASC')
            ->get();

        if ($neighborhoods->isEmpty() && ctype_digit($raw)) {
            $city = City::find($raw);
            if ($city && !empty($city->city_code)) {
                $neighborhoods = Neighborhood::where('city_code', $city->city_code)
                    ->orderBy('neighborhood_name', 'ASC')
                    ->get();
            }
        }

        return $neighborhoods;
    }

    // =========================================================================
    // DIRECTORIO PÚBLICO DE ENTIDADES INMOBILIARIAS EN FRONTEND (/entidades)
    // =========================================================================

    public function publicDirectory(Request $request)
    {
        $catalogService = new ColombiaEntitiesCatalogService();
        $catalogService->ensureCatalogBootstrapped();

        $categories = TypeEntity::where('active', 'Si')
            ->where('show_in_frontend', 'Si')
            ->withCount(['entities' => function ($q) {
                $q->where('active', 'Si')->where('show_in_frontend', 'Si');
            }])
            ->orderByRaw("CASE WHEN is_real_estate = 'Si' THEN 0 ELSE 1 END, name ASC")
            ->get()
            ->filter(function ($cat) {
                return (int) $cat->entities_count > 0;
            })
            ->values();

        $visibleIdsQuery = Entity::visibleInFrontend();

        $totalEntities = (clone $visibleIdsQuery)->count();
        $stateCodes = (clone $visibleIdsQuery)->whereNotNull('state_code')->distinct()->pluck('state_code');
        $cityCodes = (clone $visibleIdsQuery)->whereNotNull('city_code')->distinct()->pluck('city_code');

        $states = State::whereIn('state_code', $stateCodes)
            ->orderBy('state_name', 'ASC')
            ->get(['state_code', 'state_name']);

        $cities = City::whereIn('city_code', $cityCodes)
            ->orderBy('city_name', 'ASC')
            ->get(['city_code', 'city_name', 'state_code']);

        $cmi = null;
        try {
            $cmi = Agency::with(['city', 'state', 'country'])
                ->where('active', 'Si')
                ->orWhere('id', 1)
                ->first();
        } catch (\Throwable $e) {
        }

        return view('theme.frontoffice.pages.entidades.index', [
            'cmi' => $cmi,
            'categories' => $categories,
            'states' => $states,
            'cities' => $cities,
            'totalEntities' => $totalEntities,
            'totalCategories' => $categories->count(),
            'totalStates' => $states->count(),
            'totalCities' => $cities->count(),
        ]);
    }

    public function publicData(Request $request)
    {
        $catalogService = new ColombiaEntitiesCatalogService();
        $catalogService->ensureCatalogBootstrapped();

        $query = Entity::query()
            ->with(['type_entity', 'state', 'city'])
            ->visibleInFrontend();

        if ($request->filled('type_entity_id')) {
            $query->where('entities.type_entity_id', (int) $request->input('type_entity_id'));
        }
        if ($request->filled('state_code')) {
            $query->where('entities.state_code', (string) $request->input('state_code'));
        }
        if ($request->filled('city_code')) {
            $query->where('entities.city_code', (string) $request->input('city_code'));
        }
        if ($request->filled('scope')) {
            $scope = (string) $request->input('scope');
            if ($scope === 'real_estate') {
                $query->whereHas('type_entity', function ($q) {
                    $q->where('is_real_estate', 'Si');
                });
            } elseif ($scope === 'entorno') {
                $query->whereHas('type_entity', function ($q) {
                    $q->where('is_real_estate', 'No');
                });
            }
        }

        $items = $query
            ->orderByRaw("CASE WHEN entities.city_code IN (SELECT city_code FROM cities WHERE LOWER(city_name) LIKE '%ibag%') THEN 0 ELSE 1 END")
            ->orderBy('entities.name', 'ASC')
            ->get();

        $data = $items->map(function (Entity $e) {
            $type = $e->type_entity;
            return [
                'id' => (int) $e->id,
                'name' => $e->name,
                'nit' => $e->nit ?: '',
                'type_entity_id' => $e->type_entity_id ? (int) $e->type_entity_id : null,
                'type_entity_name' => $type ? $type->name : 'General',
                'type_entity_color' => ($type && $type->color) ? $type->color : '#15803d',
                'type_entity_fa' => $type ? $type->resolvedFontAwesomeIcon() : 'fa-building',
                'is_real_estate' => $type && $type->is_real_estate === 'Si',
                'representative_name' => $e->representative_name ?: '',
                'representative_title' => $e->representative_title ?: '',
                'state_code' => $e->state_code ?: '',
                'state_name' => optional($e->state)->state_name ?: 'Colombia',
                'city_code' => $e->city_code ?: '',
                'city_name' => optional($e->city)->city_name ?: 'Nacional',
                'address' => $e->plain_address,
                'phone' => $e->phone ?: '',
                'whatsapp' => $e->whatsapp ?: '',
                'whatsapp_url' => $e->whatsapp_url ?: '',
                'email' => $e->email ?: '',
                'url' => $e->url ?: '',
                'clean_url' => $e->clean_url ?: '',
                'schedule' => $e->schedule ?: '',
                'latitude' => $e->latitude ?: '',
                'longitude' => $e->longitude_value ?: '',
                'maps_url' => $e->google_maps_url ?: '',
                'description' => $e->plain_description,
                'verified_at' => $e->verified_at ? $e->verified_at->format('Y-m-d') : ($e->updated_at ? $e->updated_at->format('Y-m-d') : ''),
            ];
        })->values();

        return response()->json([
            'total' => $data->count(),
            'data' => $data,
        ]);
    }

    public function publicCities(string $stateCode)
    {
        $cityCodes = Entity::visibleInFrontend()
            ->where('state_code', $stateCode)
            ->whereNotNull('city_code')
            ->distinct()
            ->pluck('city_code');

        return City::whereIn('city_code', $cityCodes)
            ->orderBy('city_name', 'ASC')
            ->get(['city_code', 'city_name']);
    }
}
