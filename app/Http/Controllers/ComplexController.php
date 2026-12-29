<?php

namespace App\Http\Controllers;

use App\Exports\ComplexExport;
use App\Http\Requests\Complex\StoreRequest;
use App\Http\Requests\Complex\UpdateRequest;
use App\Imports\ComplexImport;
use App\Models\City;
use App\Models\Complex;
use App\Models\Country;
use App\Models\Inspection;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\State;
use App\Models\TypeComplex;
use App\Models\User;
use App\Services\ColombiaCopropiedadesCatalogService;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ComplexController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    protected function ensureBootstrapped(): void
    {
        (new ColombiaCopropiedadesCatalogService())->ensureCatalogBootstrapped();
    }

    protected function resolveTolimaStateCode(): ?string
    {
        try {
            $st = State::where('state_name', 'LIKE', '%Tolima%')->first(['state_code']);
            return $st ? (string) $st->state_code : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function index(Request $request)
    {
        $this->ensureBootstrapped();

        $tolimaCode = $this->resolveTolimaStateCode();

        if ($request->ajax()) {
            $status = (string) $request->get('status', 'active');
            $stateFilter = trim((string) $request->get('state_code', ''));
            $cityFilter = trim((string) $request->get('city_code', ''));
            $regimeFilter = trim((string) $request->get('ph_regime', ''));
            $typeFilter = trim((string) $request->get('type_complex_id', ''));

            $query = ($status === 'trashed')
                ? Complex::onlyTrashed()
                : Complex::query();

            $hasPropCopCol = Schema::hasColumn('properties', 'copropiedad_id');
            $propCountSub = $hasPropCopCol
                ? '(SELECT COUNT(*) FROM properties p WHERE p.deleted_at IS NULL AND (p.copropiedad_id = complexes.id OR (complexes.complex_code IS NOT NULL AND complexes.complex_code <> "" AND p.complex_code = complexes.complex_code)))'
                : '(SELECT COUNT(*) FROM properties p WHERE p.deleted_at IS NULL AND complexes.complex_code IS NOT NULL AND complexes.complex_code <> "" AND p.complex_code = complexes.complex_code)';

            $query->select(
                'complexes.id',
                'complexes.complex_code',
                'complexes.complex_slug',
                'complexes.complex_name',
                'complexes.nit',
                'complexes.ph_regime',
                'complexes.is_ph',
                'complexes.address',
                'complexes.neighborhood_name_text',
                'complexes.stratum',
                'complexes.admin_name',
                'complexes.admin_type',
                'complexes.admin_phone',
                'complexes.admin_email',
                'complexes.source_origin',
                'complexes.active',
                'complexes.deleted_at',
                'complexes.state_code',
                'complexes.city_code',
                'countries.country_name',
                'states.state_name',
                'cities.city_name',
                'neighborhoods.neighborhood_name',
                'type_complexes.name AS type_name',
                DB::raw($propCountSub . ' AS properties_count')
            )
                ->leftJoin('countries', 'complexes.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'complexes.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'complexes.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'complexes.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
                ->leftJoin('type_complexes', 'complexes.type_complex_id', '=', 'type_complexes.id');

            if ($status === 'tolima' && $tolimaCode) {
                $query->where('complexes.state_code', $tolimaCode);
            } elseif ($status === 'other_states' && $tolimaCode) {
                $query->where(function ($q) use ($tolimaCode) {
                    $q->whereNull('complexes.state_code')->orWhere('complexes.state_code', '!=', $tolimaCode);
                });
            } elseif ($status === 'with_admin') {
                $query->whereNotNull('complexes.admin_name')->where('complexes.admin_name', '!=', '');
            } elseif ($status === 'with_properties') {
                $query->whereRaw($propCountSub . ' > 0');
            }

            if ($stateFilter !== '') {
                $query->where('complexes.state_code', $stateFilter);
            }
            if ($cityFilter !== '') {
                $query->where('complexes.city_code', $cityFilter);
            }
            if ($regimeFilter !== '') {
                $query->where('complexes.ph_regime', $regimeFilter);
            }
            if ($typeFilter !== '') {
                $query->where('complexes.type_complex_id', (int) $typeFilter);
            }

            // Priorizar Tolima / Ibagué primero, luego alfabético
            if ($tolimaCode) {
                $query->orderByRaw('CASE WHEN complexes.state_code = ? THEN 0 ELSE 1 END ASC', [$tolimaCode]);
            }
            $query->orderBy('complexes.complex_name', 'ASC');

            return Datatables::of($query)
                ->addIndexColumn()
                ->filterColumn('state_name', fn ($q, $k) => $q->where('states.state_name', 'like', "%{$k}%"))
                ->filterColumn('city_name', fn ($q, $k) => $q->where('cities.city_name', 'like', "%{$k}%"))
                ->filterColumn('type_name', fn ($q, $k) => $q->where('type_complexes.name', 'like', "%{$k}%"))
                ->addColumn('copropiedad_info', function ($row) {
                    $name = e($row->complex_name);
                    $showUrl = route('backoffice.complex.show', $row->id);
                    $nitHtml = !empty($row->nit)
                        ? '<span style="display:inline-block;background:#e0f2fe;color:#0369a1;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:700;margin-right:4px;">NIT ' . e($row->nit) . '</span>'
                        : '';
                    $typeHtml = !empty($row->type_name)
                        ? '<span style="display:inline-block;background:#f1f5f9;color:#334155;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:600;">' . e($row->type_name) . '</span>'
                        : '';
                    $addr = trim((string) ($row->address ?? ''));
                    $addrHtml = $addr !== ''
                        ? '<div style="font-size:11.5px;color:#475569;margin-top:2px;"><i class="material-icons" style="font-size:12px;vertical-align:middle;color:#15803d;">place</i> ' . e(Str::limit($addr, 65)) . '</div>'
                        : '';
                    return '<a href="' . $showUrl . '" style="font-weight:800;color:#0f291e;text-decoration:none;font-size:13px;">' . $name . '</a>'
                        . '<div style="margin-top:3px;">' . $nitHtml . $typeHtml . '</div>'
                        . $addrHtml;
                })
                ->addColumn('ubicacion_info', function ($row) {
                    $city = e($row->city_name ?: 'Sin ciudad');
                    $state = e($row->state_name ?: 'Colombia');
                    $nb = trim((string) ($row->neighborhood_name ?: $row->neighborhood_name_text ?: ''));
                    $nbHtml = $nb !== '' ? '<div style="font-size:11px;color:#64748b;">' . e(Str::limit($nb, 40)) . '</div>' : '';
                    return '<strong style="color:#0f172a;font-size:12.5px;">' . $city . '</strong><div style="font-size:11.5px;color:#15803d;font-weight:600;">' . $state . '</div>' . $nbHtml;
                })
                ->addColumn('admin_info', function ($row) {
                    $adm = trim((string) ($row->admin_name ?? ''));
                    $ph = trim((string) ($row->admin_phone ?? ''));
                    $em = trim((string) ($row->admin_email ?? ''));
                    if ($adm === '' && $ph === '' && $em === '') {
                        return '<span style="color:#94a3b8;font-size:11.5px;font-style:italic;">Por actualizar</span>';
                    }
                    $html = $adm !== ''
                        ? '<div style="font-weight:700;color:#0f172a;font-size:12.5px;">' . e($adm) . '</div>'
                        : '<div style="font-size:11.5px;color:#64748b;">Administración P.H.</div>';
                    if ($ph !== '') {
                        $html .= '<div style="font-size:11px;color:#15803d;font-weight:600;"><i class="material-icons" style="font-size:12px;vertical-align:middle;">call</i> ' . e($ph) . '</div>';
                    }
                    if ($em !== '') {
                        $html .= '<div style="font-size:11px;color:#334155;word-break:break-all;"><i class="material-icons" style="font-size:12px;vertical-align:middle;">mail</i> ' . e(Str::limit($em, 36)) . '</div>';
                    }
                    return $html;
                })
                ->addColumn('regime_badge', function ($row) {
                    $reg = $row->ph_regime ?: 'Residencial';
                    $colors = [
                        'Residencial' => ['#dcfce7', '#166534'],
                        'Comercial' => ['#e0f2fe', '#075985'],
                        'Mixto' => ['#ede9fe', '#5b21b6'],
                        'Campestre / Turístico' => ['#fef3c7', '#92400e'],
                        'Industrial / Logístico' => ['#f1f5f9', '#334155'],
                    ];
                    [$bg, $fg] = $colors[$reg] ?? ['#f1f5f9', '#334155'];
                    $props = (int) ($row->properties_count ?? 0);
                    $propBadge = $props > 0
                        ? '<div style="margin-top:4px;"><span style="display:inline-block;background:#14532d;color:#ffffff;padding:1px 7px;border-radius:999px;font-size:10.5px;font-weight:700;">' . $props . ' inmueble' . ($props === 1 ? '' : 's') . '</span></div>'
                        : '<div style="margin-top:3px;font-size:10.5px;color:#94a3b8;">0 inmuebles</div>';
                    return '<span style="display:inline-block;background:' . $bg . ';color:' . $fg . ';padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;">' . e($reg) . '</span>' . $propBadge;
                })
                ->addColumn('action', function ($row) {
                    $isTrashed = !is_null($row->deleted_at);
                    $nameEsc = e($row->complex_name);
                    $showUrl = route('backoffice.complex.show', $row->id);
                    $editUrl = route('backoffice.complex.edit', $row->id);
                    $destroyUrl = route('backoffice.complex.destroy', $row->id);
                    $restoreUrl = route('backoffice.complex.restore_ajax', $row->id);

                    $html = '<div class="divAcciones cmi-actions-wrap">';
                    if (!$isTrashed) {
                        $html .= '<a href="' . $showUrl . '" class="cmi-act-btn cmi-act-view" title="Ver expediente P.H."><i class="material-icons">visibility</i></a>';
                        $html .= '<a href="' . $editUrl . '" class="cmi-act-btn cmi-act-edit" title="Editar copropiedad / administrador"><i class="material-icons">edit</i></a>';
                        $html .= '<a href="javascript:void(0)" data-id="' . $row->id . '" data-url="' . e($destroyUrl) . '" data-complex_name="' . $nameEsc . '" class="cmi-act-btn cmi-act-delete botonEliminar" title="Enviar a papelera"><i class="material-icons">delete</i></a>';
                    } else {
                        $html .= '<a href="javascript:void(0)" data-id="' . $row->id . '" data-url="' . e($restoreUrl) . '" data-complex_name="' . $nameEsc . '" class="cmi-act-btn cmi-act-restore botonRestaurar" title="Restaurar copropiedad"><i class="material-icons">restore</i></a>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['copropiedad_info', 'ubicacion_info', 'admin_info', 'regime_badge', 'action'])
                ->make(true)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        // KPIs y filtros
        $activeCount = Complex::count();
        $tolimaCount = $tolimaCode ? Complex::where('state_code', $tolimaCode)->count() : 0;
        $otherStatesCount = max(0, $activeCount - $tolimaCount);
        $withAdminCount = Complex::whereNotNull('admin_name')->where('admin_name', '!=', '')->count();
        $withNitCount = Complex::whereNotNull('nit')->where('nit', '!=', '')->count();
        $trashedCount = Complex::onlyTrashed()->count();

        $hasPropCopCol = Schema::hasColumn('properties', 'copropiedad_id');
        $withPropsCount = 0;
        try {
            $withPropsCount = Complex::where(function ($q) use ($hasPropCopCol) {
                $q->whereExists(function ($sub) use ($hasPropCopCol) {
                    $sub->select(DB::raw(1))
                        ->from('properties')
                        ->whereNull('properties.deleted_at')
                        ->where(function ($w) use ($hasPropCopCol) {
                            if ($hasPropCopCol) {
                                $w->whereColumn('properties.copropiedad_id', 'complexes.id')
                                    ->orWhere(function ($w2) {
                                        $w2->whereNotNull('complexes.complex_code')
                                           ->where('complexes.complex_code', '!=', '')
                                           ->whereColumn('properties.complex_code', 'complexes.complex_code');
                                    });
                            } else {
                                $w->whereNotNull('complexes.complex_code')
                                  ->where('complexes.complex_code', '!=', '')
                                  ->whereColumn('properties.complex_code', 'complexes.complex_code');
                            }
                        });
                });
            })->count();
        } catch (\Throwable $e) {
            $withPropsCount = 0;
        }

        $states = State::whereIn('state_code', Complex::whereNotNull('state_code')->distinct()->pluck('state_code'))
            ->orderBy('state_name', 'ASC')
            ->get(['state_code', 'state_name']);

        $typeComplexes = TypeComplex::orderBy('name', 'ASC')->get(['id', 'name']);

        return view('theme.backoffice.pages.complex.index', [
            'activeCount'       => $activeCount,
            'tolimaCount'       => $tolimaCount,
            'otherStatesCount'  => $otherStatesCount,
            'withAdminCount'    => $withAdminCount,
            'withNitCount'      => $withNitCount,
            'withPropsCount'    => $withPropsCount,
            'trashedCount'      => $trashedCount,
            'states'            => $states,
            'typeComplexes'     => $typeComplexes,
            'phRegimes'         => Complex::PH_REGIMES,
            'openDataSources'   => ColombiaCopropiedadesCatalogService::OPEN_DATA_SOURCES,
            'tolimaStateCode'   => $tolimaCode,
            'initialStatus'     => (string) $request->get('status', 'active'),
        ]);
    }

    public function create()
    {
        $this->ensureBootstrapped();
        $tolimaCode = $this->resolveTolimaStateCode();
        $defaultCities = $tolimaCode
            ? City::where('state_code', $tolimaCode)->orderBy('city_name', 'ASC')->get(['city_code', 'city_name'])
            : collect();

        return view('theme.backoffice.pages.complex.create', [
            'complex'        => new Complex(['country_code' => 'COL', 'state_code' => $tolimaCode, 'is_ph' => 'Si', 'ph_regime' => 'Residencial', 'active' => 'Si']),
            'countries'      => Country::where('country_code', 'COL')->get(),
            'states'         => State::where('country_code', 'COL')->orderBy('state_name', 'ASC')->get(['state_code', 'state_name']),
            'cities'         => $defaultCities,
            'neighborhoods'  => collect(),
            'type_complexes' => TypeComplex::orderBy('name', 'ASC')->get(['id', 'name']),
            'phRegimes'      => Complex::PH_REGIMES,
            'adminTypes'     => Complex::ADMIN_TYPES,
            'petsPolicies'   => Complex::PETS_POLICIES,
            'amenitiesCat'   => Complex::AMENITIES_CATALOG,
        ]);
    }

    public function store(StoreRequest $request, Complex $complex)
    {
        $created = $complex->store($request);
        return redirect()
            ->route('backoffice.complex.show', $created->id)
            ->with('success', 'Copropiedad "' . $created->complex_name . '" registrada correctamente.');
    }

    public function show($complex)
    {
        $this->ensureBootstrapped();
        $model = $complex instanceof Complex
            ? $complex
            : Complex::withTrashed()->findOrFail($complex);

        $model->load(['type_complex', 'country', 'state', 'city', 'neighborhood']);
        $linkedProperties = $model->linkedProperties();

        return view('theme.backoffice.pages.complex.show', [
            'complex'          => $model,
            'linkedProperties' => $linkedProperties,
            'phRegimes'        => Complex::PH_REGIMES,
        ]);
    }

    public function edit($complex)
    {
        $this->ensureBootstrapped();
        $model = $complex instanceof Complex
            ? $complex
            : Complex::withTrashed()->findOrFail($complex);

        $cities = !empty($model->state_code)
            ? City::where('state_code', $model->state_code)->orderBy('city_name', 'ASC')->get(['city_code', 'city_name'])
            : collect();

        $neighborhoods = !empty($model->city_code)
            ? Neighborhood::where('city_code', $model->city_code)->orderBy('neighborhood_name', 'ASC')->get(['neighborhood_code', 'neighborhood_name'])
            : collect();

        return view('theme.backoffice.pages.complex.edit', [
            'complex'        => $model,
            'countries'      => Country::where('country_code', 'COL')->get(),
            'states'         => State::where('country_code', 'COL')->orderBy('state_name', 'ASC')->get(['state_code', 'state_name']),
            'cities'         => $cities,
            'neighborhoods'  => $neighborhoods,
            'type_complexes' => TypeComplex::orderBy('name', 'ASC')->get(['id', 'name']),
            'phRegimes'      => Complex::PH_REGIMES,
            'adminTypes'     => Complex::ADMIN_TYPES,
            'petsPolicies'   => Complex::PETS_POLICIES,
            'amenitiesCat'   => Complex::AMENITIES_CATALOG,
        ]);
    }

    public function update(UpdateRequest $request, $complex)
    {
        $model = $complex instanceof Complex
            ? $complex
            : Complex::withTrashed()->findOrFail($complex);

        $model->my_update($request);

        return redirect()
            ->route('backoffice.complex.show', $model->id)
            ->with('success', 'Copropiedad "' . $model->complex_name . '" actualizada correctamente.');
    }

    public function destroy($complex)
    {
        $model = $complex instanceof Complex
            ? $complex
            : Complex::findOrFail($complex);

        $model->delete();

        return response()->json([
            'success' => true,
            'message' => 'Copropiedad enviada a la papelera correctamente.',
        ], 200);
    }

    public function restoreAjax($id)
    {
        $model = Complex::withTrashed()->findOrFail($id);
        $model->restore();
        return response()->json([
            'success' => true,
            'message' => 'Copropiedad "' . $model->complex_name . '" restaurada con éxito.',
        ]);
    }

    public function restore(Request $request)
    {
        return \App\Support\BackofficeCrudHelper::renderRestoreView(
            Complex::class,
            'Copropiedades / Propiedad Horizontal',
            'backoffice.complex.index',
            'backoffice.complex.make_restore'
        );
    }

    public function make_restore(Request $request, $id = null)
    {
        return \App\Support\BackofficeCrudHelper::handleMakeRestore(
            $request,
            Complex::class,
            'backoffice.complex.index',
            'Copropiedades / Propiedad Horizontal',
            $id
        );
    }

    /**
     * Sincroniza el catálogo base (450+ registros reales) y opcionalmente importa registros en vivo desde datos.gov.co.
     */
    public function syncCatalog(Request $request)
    {
        @set_time_limit(180);
        @ini_set('memory_limit', '512M');

        try {
            $service = new ColombiaCopropiedadesCatalogService();
            $mode = (string) $request->input('mode', 'base');
            $sourceKey = (string) $request->input('source_key', 'all');
            $limit = (int) $request->input('limit', 60);

            $baseStats = $service->seedBaseCatalog();
            $openStats = ['created' => 0, 'enriched' => 0, 'failed' => 0, 'sources_synced' => [], 'errors' => []];

            if ($mode === 'opendata') {
                $openStats = $service->syncFromOpenData($sourceKey, $limit);
            }

            $totalCreated = ($baseStats['created'] ?? 0) + ($openStats['created'] ?? 0);
            $totalEnriched = ($baseStats['enriched'] ?? 0) + ($openStats['enriched'] ?? 0);
            $totalFailed = ($baseStats['failed'] ?? 0) + ($openStats['failed'] ?? 0);
            $allErrors = array_values(array_filter(array_merge(
                (array) ($baseStats['errors'] ?? []),
                (array) ($openStats['errors'] ?? [])
            )));

            $msg = "Sincronización completada: {$totalCreated} nuevas copropiedades incorporadas y {$totalEnriched} enriquecidas con datos oficiales (sin sobrescribir ediciones manuales).";
            if (!empty($openStats['sources_synced'])) {
                $msg .= ' Fuentes consultadas: ' . implode(', ', array_slice($openStats['sources_synced'], 0, 5)) . (count($openStats['sources_synced']) > 5 ? '...' : '') . '.';
            }
            if ($totalFailed > 0 && !empty($allErrors)) {
                $msg .= " ({$totalFailed} omitidas por restricción: " . $allErrors[0] . ')';
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'base' => $baseStats,
                    'opendata' => $openStats,
                ]);
            }

            return redirect()->route('backoffice.complex.index')->with('success', $msg);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('ComplexController::syncCatalog error: ' . $e->getMessage());
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al sincronizar copropiedades: ' . $e->getMessage(),
                ], 500);
            }
            return redirect()->route('backoffice.complex.index')->with('error', 'Error al sincronizar copropiedades: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint JSON para buscar/cargar copropiedades en Inmuebles, Constancias y Contratos.
     */
    public function lookup(Request $request)
    {
        $this->ensureBootstrapped();

        $cityCode = trim((string) $request->get('city_code', ''));
        $stateCode = trim((string) $request->get('state_code', ''));
        $q = trim((string) $request->get('q', ''));
        $limit = min(500, max(20, (int) $request->get('limit', 250)));

        $query = Complex::with(['type_complex', 'city', 'state', 'neighborhood'])
            ->where(function ($w) {
                $w->where('active', 'Si')->orWhereNull('active');
            });

        if ($cityCode !== '' && !$request->boolean('all_cities')) {
            $query->where('city_code', $cityCode);
        } elseif ($stateCode !== '' && !$request->boolean('all_cities')) {
            $query->where('state_code', $stateCode);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('complex_name', 'like', "%{$q}%")
                  ->orWhere('nit', 'like', "%{$q}%")
                  ->orWhere('admin_name', 'like', "%{$q}%")
                  ->orWhere('address', 'like', "%{$q}%");
            });
        }

        $tolimaCode = $this->resolveTolimaStateCode();
        if ($tolimaCode) {
            $query->orderByRaw('CASE WHEN state_code = ? THEN 0 ELSE 1 END ASC', [$tolimaCode]);
        }

        $items = $query->orderBy('complex_name', 'ASC')->limit($limit)->get();

        return response()->json([
            'success' => true,
            'count' => $items->count(),
            'items' => $items->map(fn (Complex $c) => $c->toPhSnapshot())->values(),
        ]);
    }

    /**
     * Creación rápida AJAX de una Copropiedad P.H. desde Inmuebles o Constancias.
     */
    public function quickStore(Request $request)
    {
        $this->ensureBootstrapped();

        $validated = $request->validate([
            'complex_name'    => ['required', 'string', 'max:255'],
            'nit'             => ['nullable', 'string', 'max:45'],
            'ph_regime'       => ['nullable', 'string', 'max:40'],
            'type_complex_id' => ['nullable', 'exists:type_complexes,id'],
            'country_code'    => ['nullable', 'string', 'max:10'],
            'state_code'      => ['nullable', 'string', 'max:15'],
            'city_code'       => ['nullable', 'string', 'max:15'],
            'neighborhood_code' => ['nullable', 'string', 'max:100'],
            'neighborhood_name_text' => ['nullable', 'string', 'max:150'],
            'address'         => ['nullable', 'string', 'max:255'],
            'admin_name'      => ['nullable', 'string', 'max:190'],
            'admin_phone'     => ['nullable', 'string', 'max:80'],
            'admin_email'     => ['nullable', 'email', 'max:160'],
            'admin_fee_approx'=> ['nullable', 'numeric', 'min:0'],
        ]);

        $cityCode = $validated['city_code'] ?? null;
        $stateCode = $validated['state_code'] ?? null;
        if (empty($stateCode)) {
            $stateCode = $this->resolveTolimaStateCode();
        }
        if (empty($cityCode) && $stateCode) {
            $ibague = City::where('state_code', $stateCode)->where('city_name', 'LIKE', '%Ibagu%')->first();
            $cityCode = $ibague ? $ibague->city_code : optional(City::where('state_code', $stateCode)->first())->city_code;
        }

        $typeId = $validated['type_complex_id'] ?? optional(TypeComplex::orderBy('id')->first())->id;
        $code = Complex::generateCode($cityCode);
        $slug = Str::slug($validated['complex_name'], '-') . '-' . substr(md5(uniqid('', true)), 0, 5);

        $created = Complex::create([
            'type_complex_id'        => $typeId,
            'complex_name'           => trim($validated['complex_name']),
            'complex_slug'           => $slug,
            'complex_code'           => $code,
            'nit'                    => trim((string) ($validated['nit'] ?? '')) ?: null,
            'ph_regime'              => $validated['ph_regime'] ?? 'Residencial',
            'is_ph'                  => 'Si',
            'country_code'           => $validated['country_code'] ?? 'COL',
            'state_code'             => $stateCode,
            'city_code'              => $cityCode,
            'neighborhood_code'      => $validated['neighborhood_code'] ?? null,
            'neighborhood_name_text' => $validated['neighborhood_name_text'] ?? null,
            'address'                => trim((string) ($validated['address'] ?? '')) ?: null,
            'admin_name'             => trim((string) ($validated['admin_name'] ?? '')) ?: null,
            'admin_type'             => 'Persona Natural',
            'admin_phone'            => trim((string) ($validated['admin_phone'] ?? '')) ?: null,
            'admin_email'            => strtolower(trim((string) ($validated['admin_email'] ?? ''))) ?: null,
            'admin_fee_approx'       => $validated['admin_fee_approx'] ?? null,
            'source_origin'          => 'Creación Rápida Backoffice',
            'verified_at'            => now(),
            'active'                 => 'Si',
        ]);

        $created->load(['type_complex', 'city', 'state', 'neighborhood']);

        return response()->json([
            'success' => true,
            'message' => 'Copropiedad creada y seleccionada correctamente.',
            'complex' => $created->toPhSnapshot(),
        ], 201);
    }

    public function print()
    {
        return redirect()->route('backoffice.complex.index', ['auto_print' => 1]);
    }

    public function generate()
    {
        return redirect()->route('backoffice.complex.index', ['auto_pdf' => 1]);
    }

    public function import(Request $request, User $user)
    {
        return view('theme.backoffice.pages.complex.import');
    }

    public function make_import(Request $request, User $user)
    {
        Excel::import(new ComplexImport, $request->file('excel'));
        return redirect()->route('backoffice.complex.index')->with('success', 'Copropiedades importadas correctamente.');
    }

    public function export(Request $request, User $user)
    {
        return Excel::download(new ComplexExport, 'Copropiedades-PH-' . date('Y-m-d') . '.xlsx');
    }

    // ==================== CASCADA GEOGRÁFICA CORREGIDA ====================

    public function states($country_code)
    {
        return State::where('country_code', $country_code)
            ->orderBy('state_name', 'ASC')
            ->get(['state_code', 'state_name']);
    }

    public function cities($state_code)
    {
        return City::where('state_code', $state_code)
            ->orderBy('city_name', 'ASC')
            ->get(['city_code', 'city_name']);
    }

    public function inspections($city_code)
    {
        return Inspection::where('city_code', $city_code)
            ->orderBy('inspection_name', 'ASC')
            ->get();
    }

    public function neighborhoods($city_code)
    {
        return Neighborhood::where('city_code', $city_code)
            ->orderBy('neighborhood_name', 'ASC')
            ->get(['neighborhood_code', 'neighborhood_name']);
    }
}
