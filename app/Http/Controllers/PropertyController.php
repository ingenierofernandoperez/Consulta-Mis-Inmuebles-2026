<?php

namespace App\Http\Controllers;

use App\Events\PropertyPublished;
use App\Events\PropertyUpdated;
use App\Exports\PropertyExport;
use App\Http\Requests\Property\StoreRequest;
use App\Http\Requests\Property\UpdateRequest;
use App\Imports\PropertyImport;
use App\Mail\AlertaInmuebleEliminado;
use App\Mail\AlertaInmuebleRestaurado;
use App\Models\Agency;
use App\Models\Category;
use App\Models\City;
use App\Models\Complex;
use App\Models\Condition;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Entity;
use App\Models\ExternalAttribute;
use App\Models\Index;
use App\Models\IndustryAttribute;
use App\Models\InternalAttribute;
use App\Models\Neighborhood;
use App\Models\Property;
use App\Models\PropertyPublicService;
use App\Models\Role;
use App\Models\State;
use App\Models\Status;
use App\Models\Stratum;
use App\Models\SystemNotification;
use App\Models\TypeArea;
use App\Models\TypeComplex;
use App\Models\TypeDirection;
use App\Models\TypeEntity;
use App\Models\User;
use App\Models\Zone;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;
use Picqer\Barcode\BarcodeGeneratorPNG;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Resuelve un inmueble por instancia, slug o ID (incluyendo papelera en backoffice).
     */
    protected function resolveProperty($identifier, bool $withTrashed = true): Property
    {
        if ($identifier instanceof Property) {
            return $identifier;
        }

        $query = $withTrashed ? Property::withTrashed() : Property::query();

        $property = (clone $query)->where('slug', $identifier)->first();
        if ($property) {
            return $property;
        }

        if (is_numeric($identifier)) {
            $property = (clone $query)->where('id', (int) $identifier)->first();
            if ($property) {
                return $property;
            }
        }

        $property = (clone $query)->where('code', $identifier)->first();
        if ($property) {
            return $property;
        }

        abort(404, 'Inmueble no encontrado.');
    }

    protected function watermarkPath(): ?string
    {
        $candidates = [
            public_path('images/watermarks/12-09-2025/MarcaAgua2025CentroColor.png'),
            public_path('images/watermarks/MarcaAgua2025CentroColor.png'),
            public_path('images/watermarks/MarcaAgua.png'),
        ];

        foreach ($candidates as $path) {
            if (File::exists($path)) {
                return $path;
            }
        }

        return null;
    }

    protected function adminNotificationEmail(): string
    {
        return config('mail.admin_address', 'consultamisinmuebles@gmail.com');
    }

    public function viewAny(Property $property)
    {
        $this->authorize('view-any', $property);

        $properties = Property::select(
            'properties.id',
            'properties.code',
            'properties.main_photo',
            'properties.sale_price',
            'status.name AS statusName',
            'status.slug AS status',
            'categories.name AS categoryName',
            'categories.slug AS category',
            'zones.name AS zoneName',
            'zones.slug AS zone',
            'conditions.name AS conditionName',
            'conditions.slug AS condition',
            'stratums.name AS stratum',
            'properties.exclusive',
            'properties.featured',
            'users.fullname AS agent',
            'properties.antiquity',
            'countries.country_name AS countryName',
            'countries.country_slug AS country',
            'states.state_name AS stateName',
            'states.state_slug AS state',
            'cities.city_name AS cityName',
            'cities.city_slug AS city',
            'neighborhoods.neighborhood_name AS neighborhoodName',
            'neighborhoods.neighborhood_slug AS neighborhood',
            'properties.active'
        )
            ->leftJoin('status', 'properties.status_id', '=', 'status.id')
            ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
            ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
            ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
            ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
            ->leftJoin('users', 'properties.agent_id', '=', 'users.id')
            ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
            ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
            ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
            ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code')
            ->get();

        return view('theme.frontoffice.pages.index', [
            'properties' => $properties,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Property $property)
    {
        $this->authorize('index', $property);

        $auth = Auth::user();
        $isAdmin = $auth->has_role(config('app.administrador_role'));

        if ($request->ajax()) {
            $properties = $isAdmin ? Property::withTrashed() : Property::query();

            $selectCols = [
                'properties.id',
                'properties.slug',
                'properties.code',
                'properties.main_photo',
                'properties.agent_id',
                'status.name AS statusName',
                'status.slug AS status',
                'categories.name AS categoryName',
                'categories.slug AS category',
                'zones.name AS zoneName',
                'zones.slug AS zone',
                'conditions.name AS conditionName',
                'conditions.slug AS condition',
                'stratums.name AS stratum',
                'properties.exclusive',
                'properties.featured',
                'agents.fullname AS agent',
                'referers.fullname AS referer',
                'owners.fullname AS owner',
                'creators.fullname AS creator',
                'editors.fullname AS editor',
                'deleters.fullname AS deleter',
                'properties.antiquity',
                'countries.country_name AS countryName',
                'countries.country_slug AS country',
                'states.state_name AS stateName',
                'states.state_slug AS state',
                'cities.city_name AS cityName',
                'cities.city_slug AS city',
                'neighborhoods.neighborhood_name AS neighborhoodName',
                'neighborhoods.neighborhood_slug AS neighborhood',
                'properties.title',
                'properties.sale_price',
                'properties.rental_price',
                'properties.active',
                'properties.created_at',
                'properties.updated_at',
                'properties.deleted_at',
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('properties', 'agents_ids')) {
                $selectCols[] = 'properties.agents_ids';
            }

            $properties->select($selectCols)
                ->leftJoin('status', 'properties.status_id', '=', 'status.id')
                ->leftJoin('categories', 'properties.category_id', '=', 'categories.id')
                ->leftJoin('conditions', 'properties.condition_id', '=', 'conditions.id')
                ->leftJoin('zones', 'properties.zone_id', '=', 'zones.id')
                ->leftJoin('stratums', 'properties.stratum_id', '=', 'stratums.id')
                ->leftJoin('users AS agents', 'properties.agent_id', '=', 'agents.id')
                ->leftJoin('users AS referers', 'properties.referer_id', '=', 'referers.id')
                ->leftJoin('users AS owners', 'properties.owner_id', '=', 'owners.id')
                ->leftJoin('users AS creators', 'properties.creator_id', '=', 'creators.id')
                ->leftJoin('users AS editors', 'properties.editor_id', '=', 'editors.id')
                ->leftJoin('users AS deleters', 'properties.deleter_id', '=', 'deleters.id')
                ->leftJoin('countries', 'properties.country_code', '=', 'countries.country_code')
                ->leftJoin('states', 'properties.state_code', '=', 'states.state_code')
                ->leftJoin('cities', 'properties.city_code', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'properties.neighborhood_code', '=', 'neighborhoods.neighborhood_code');

            if (!$isAdmin) {
                $uid = (int) $auth->id;
                $properties->where(function ($q) use ($uid) {
                    $q->where('properties.creator_id', $uid)
                        ->orWhere('properties.agent_id', $uid)
                        ->orWhere('properties.owner_id', $uid)
                        ->orWhere('properties.referer_id', $uid)
                        ->orWhere('properties.tenant_id', $uid)
                        ->orWhere('properties.debtor_id', $uid);
                    foreach (['agents_ids', 'owners_ids', 'referers_ids', 'tenants_ids', 'debtors_ids'] as $jsonCol) {
                        if (\Illuminate\Support\Facades\Schema::hasColumn('properties', $jsonCol)) {
                            $q->orWhere('properties.' . $jsonCol, 'LIKE', '[' . $uid . ']')
                              ->orWhere('properties.' . $jsonCol, 'LIKE', '[' . $uid . ',%')
                              ->orWhere('properties.' . $jsonCol, 'LIKE', '%,' . $uid . ',%')
                              ->orWhere('properties.' . $jsonCol, 'LIKE', '%,' . $uid . ']')
                              ->orWhere('properties.' . $jsonCol, 'LIKE', '%"' . $uid . '"%');
                        }
                    }
                });
            }

            // Filtros opcionales del panel
            $scopeFilter = $request->get('scope_filter');
            if ($scopeFilter === 'active') {
                $properties->whereNull('properties.deleted_at')->where('properties.active', 'Si');
            } elseif ($scopeFilter === 'inactive') {
                $properties->whereNull('properties.deleted_at')->where(function ($q) {
                    $q->where('properties.active', 'No')->orWhereNull('properties.active');
                });
            } elseif ($scopeFilter === 'trashed' && $isAdmin) {
                $properties->whereNotNull('properties.deleted_at');
            }

            if ($request->filled('status_filter')) {
                $properties->matchingStatusFilter($request->get('status_filter'));
            }

            if ($request->filled('category_filter')) {
                $properties->where('properties.category_id', $request->get('category_filter'));
            }

            return Datatables::of($properties)
                ->addIndexColumn()
                ->filterColumn('statusName', function ($query, $keyword) {
                    $query->where('status.name', 'like', "%{$keyword}%");
                })
                ->filterColumn('categoryName', function ($query, $keyword) {
                    $query->where('categories.name', 'like', "%{$keyword}%");
                })
                ->filterColumn('stateName', function ($query, $keyword) {
                    $query->where('states.state_name', 'like', "%{$keyword}%");
                })
                ->filterColumn('cityName', function ($query, $keyword) {
                    $query->where('cities.city_name', 'like', "%{$keyword}%");
                })
                ->filterColumn('conditionName', function ($query, $keyword) {
                    $query->where('conditions.name', 'like', "%{$keyword}%");
                })
                ->filterColumn('zoneName', function ($query, $keyword) {
                    $query->where('zones.name', 'like', "%{$keyword}%");
                })
                ->filterColumn('stratum', function ($query, $keyword) {
                    $query->where('stratums.name', 'like', "%{$keyword}%");
                })
                ->filterColumn('agent', function ($query, $keyword) {
                    $query->where(function ($sub) use ($keyword) {
                        $sub->where('agents.fullname', 'like', "%{$keyword}%");
                        if (\Illuminate\Support\Facades\Schema::hasColumn('properties', 'agents_ids')) {
                            $matchedIds = User::where('fullname', 'like', "%{$keyword}%")->pluck('id')->all();
                            foreach ($matchedIds as $mid) {
                                $mid = (int) $mid;
                                $sub->orWhere('properties.agents_ids', 'LIKE', '[' . $mid . ']')
                                    ->orWhere('properties.agents_ids', 'LIKE', '[' . $mid . ',%')
                                    ->orWhere('properties.agents_ids', 'LIKE', '%,' . $mid . ',%')
                                    ->orWhere('properties.agents_ids', 'LIKE', '%,' . $mid . ']')
                                    ->orWhere('properties.agents_ids', 'LIKE', '%"' . $mid . '"%');
                            }
                        }
                    });
                })
                ->editColumn('agent', function ($row) {
                    $rawIds = $row->agents_ids ?? null;
                    $hasMulti = is_array($rawIds) ? count($rawIds) > 1 : (!empty($rawIds) && str_contains((string) $rawIds, ','));
                    if ($hasMulti && method_exists($row, 'resolvedAgentNames')) {
                        $all = $row->resolvedAgentNames(', ');
                        if ($all !== '') {
                            return $all;
                        }
                    }
                    return $row->agent ?: 'Sin asignar';
                })
                ->filterColumn('neighborhoodName', function ($query, $keyword) {
                    $query->where('neighborhoods.neighborhood_name', 'like', "%{$keyword}%");
                })
                ->addColumn('action', function ($row) use ($auth) {
                    $routeKey = !empty($row->slug) ? $row->slug : $row->id;
                    $isTrashed = !is_null($row->deleted_at);
                    $titleEsc = e($row->title ?? ('Inmueble ' . $row->code));
                    $agentEsc = e($row->agent ?? 'Sin asignar');
                    $codeEsc = e($row->code ?? '');
                    $photoEsc = e($row->main_photo ?? '');
                    $slugEsc = e($routeKey);

                    $showUrl = route('backoffice.property.show', $routeKey);
                    $editUrl = route('backoffice.property.edit', $routeKey);
                    $pdfUrl = route('backoffice.property.catalog', $routeKey);
                    $destroyUrl = route('backoffice.property.destroy', $routeKey);
                    $restoreUrl = route('backoffice.property.restore', $routeKey);

                    $actions = '<div class="divAcciones prop-actions-wrap">';
                    $actions .= '<a href="' . $showUrl . '" title="Ver detalle" class="prop-act-btn prop-act-view"><i class="material-icons">visibility</i></a>';

                    if ($auth->can('update', $row)) {
                        $actions .= '<a href="' . $editUrl . '" title="Editar inmueble" class="prop-act-btn prop-act-edit"><i class="material-icons">edit</i></a>';
                    }

                    $actions .= '<a href="' . $pdfUrl . '" target="_blank" title="Ficha PDF" class="prop-act-btn prop-act-pdf"><i class="material-icons">picture_as_pdf</i></a>';

                    if ($isTrashed) {
                        if ($auth->can('restore', $row)) {
                            $actions .= '<a href="javascript:void(0)" data-url="' . e($restoreUrl) . '" data-id="' . $row->id . '" data-code="' . $codeEsc . '" data-slug="' . $slugEsc . '" data-title="' . $titleEsc . '" data-agent="' . $agentEsc . '" data-main_photo="' . $photoEsc . '" title="Restaurar inmueble" class="prop-act-btn prop-act-restore botonRestaurar"><i class="material-icons">restore</i></a>';
                        }
                    } else {
                        if ($auth->can('delete', $row)) {
                            $actions .= '<a href="javascript:void(0)" data-url="' . e($destroyUrl) . '" data-id="' . $row->id . '" data-code="' . $codeEsc . '" data-slug="' . $slugEsc . '" data-title="' . $titleEsc . '" data-agent="' . $agentEsc . '" data-main_photo="' . $photoEsc . '" title="Eliminar inmueble" class="prop-act-btn prop-act-delete botonEliminar"><i class="material-icons">delete</i></a>';
                        }
                    }

                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        // Resumen rápido para tarjetas KPI y filtros
        $baseScope = $isAdmin ? Property::withTrashed() : Property::where(function ($q) use ($auth) {
            $uid = (int) $auth->id;
            $q->where('creator_id', $uid)
                ->orWhere('agent_id', $uid)
                ->orWhere('owner_id', $uid)
                ->orWhere('referer_id', $uid)
                ->orWhere('tenant_id', $uid)
                ->orWhere('debtor_id', $uid);
            foreach (['agents_ids', 'owners_ids', 'referers_ids', 'tenants_ids', 'debtors_ids'] as $jsonCol) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('properties', $jsonCol)) {
                    $q->orWhere($jsonCol, 'LIKE', '[' . $uid . ']')
                      ->orWhere($jsonCol, 'LIKE', '[' . $uid . ',%')
                      ->orWhere($jsonCol, 'LIKE', '%,' . $uid . ',%')
                      ->orWhere($jsonCol, 'LIKE', '%,' . $uid . ']')
                      ->orWhere($jsonCol, 'LIKE', '%"' . $uid . '"%');
                }
            }
        });

        $stats = [
            'total' => (clone $baseScope)->count(),
            'active' => (clone $baseScope)->whereNull('deleted_at')->where('active', 'Si')->count(),
            'inactive' => (clone $baseScope)->whereNull('deleted_at')->where(function ($q) {
                $q->where('active', 'No')->orWhereNull('active');
            })->count(),
            'trashed' => $isAdmin ? Property::onlyTrashed()->count() : 0,
        ];

        return view('theme.backoffice.pages.property.index', [
            'stats' => $stats,
            'isAdmin' => $isAdmin,
            'statuses' => Status::where('active', 'Si')->orderBy('name', 'ASC')->get(['id', 'name']),
            'categories' => Category::where('active', 'Si')->orderBy('name', 'ASC')->get(['id', 'name']),
        ]);
    }

    public function verifyCaptcha(Request $request)
    {
        $token = $request->input('g-recaptcha-response');

        if (!$token) {
            return back()->withErrors(['captcha' => 'reCAPTCHA es obligatorio.']);
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $token,
        ]);
        $result = $response->json();
        if (empty($result['success']) || ($result['score'] ?? 0) < 0.5) {
            return back()->withErrors(['captcha' => 'Falló la verificación del reCAPTCHA.']);
        }

        return back()->with('success', 'Formulario enviado correctamente.');
    }

    public function search(Request $request, Property $property)
    {
        $this->authorize('search', $property);

        $query = Property::select('id', 'code', 'slug', 'title', 'sale_price', 'rental_price')
            ->where('active', 'Si');

        if ($request->filled('textSearch')) {
            $textSearch = trim($request->textSearch);
            $query->where(function ($q) use ($textSearch) {
                $q->where('id', 'LIKE', "%{$textSearch}%")
                    ->orWhere('code', 'LIKE', "%{$textSearch}%")
                    ->orWhere('slug', 'LIKE', "%{$textSearch}%")
                    ->orWhere('title', 'LIKE', "%{$textSearch}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('service')) {
            $query->where('service_id', $request->service);
        }

        if ($request->filled('country')) {
            $query->where('country_code', $request->country);
        }

        if ($request->filled('state')) {
            $query->where('state_code', $request->state);
        }

        if ($request->filled('cities')) {
            $query->where('city_code', $request->cities);
        }

        if ($request->filled('inspections')) {
            $query->where('inspection_code', $request->inspections);
        }

        if ($request->filled('neighborhoods')) {
            $nbVal = $request->neighborhoods;
            $query->where(function ($q) use ($nbVal) {
                $q->where('neighborhood_code', $nbVal);
                if (Schema::hasColumn('properties', 'neighborhood_id') && is_numeric($nbVal)) {
                    $q->orWhere('neighborhood_id', (int) $nbVal);
                }
            });
        }

        return response()->json($query->get());
    }

    /**
     * Carga catálogos comunes optimizados para formularios de creación/edición.
     */
    protected function loadFormData(?Property $property = null): array
    {
        $selectedCountry = old('country_code', optional($property)->country_code);
        $selectedState = old('state_code', optional($property)->state_code);
        $selectedCity = old('city_code', optional($property)->city_code);
        $selectedNeighborhood = old('neighborhood_code', optional($property)->neighborhood_code);

        // Si en edición solo existía neighborhood_id heredado, resolvemos su neighborhood_code
        if (empty($selectedNeighborhood) && $property && !empty($property->neighborhood_id)) {
            $nbLegacy = Neighborhood::find($property->neighborhood_id);
            if ($nbLegacy) {
                $selectedNeighborhood = $nbLegacy->neighborhood_code;
            }
        }

        $countries = Country::where(function ($q) {
            $q->where('active', 'Si')->orWhereNull('active');
        })->orderBy('country_name', 'ASC')->get();
        if ($countries->isEmpty()) {
            $countries = Country::orderBy('country_name', 'ASC')->get();
        }

        // Por defecto si estamos creando y existe Colombia (COL), pre-seleccionar para agilizar
        if (!$property && empty($selectedCountry)) {
            $colombia = $countries->firstWhere('country_code', 'COL');
            if ($colombia) {
                $selectedCountry = $colombia->country_code;
            }
        }

        // Cargar todos los departamentos, ciudades y barrios del padre (sin excluir municipios con active='No')
        $states = $selectedCountry
            ? State::where('country_code', $selectedCountry)->orderBy('state_name', 'ASC')->get()
            : collect();

        if (!empty($selectedState) && !$states->contains('state_code', $selectedState)) {
            $currentState = State::withTrashed()->where('state_code', $selectedState)->first();
            if ($currentState) {
                $states->push($currentState);
            }
        }

        $cities = $selectedState
            ? City::where('state_code', $selectedState)->orderBy('city_name', 'ASC')->get()
            : collect();

        if (!empty($selectedCity) && !$cities->contains('city_code', $selectedCity)) {
            $currentCity = City::withTrashed()->where('city_code', $selectedCity)->first();
            if ($currentCity) {
                $cities->push($currentCity);
            }
        }

        $neighborhoods = $selectedCity
            ? Neighborhood::where('city_code', $selectedCity)->orderBy('neighborhood_name', 'ASC')->get()
            : collect();

        // Garantizar que el barrio actual del inmueble siempre aparezca en el listado al editar
        if (!empty($selectedNeighborhood) && !$neighborhoods->contains('neighborhood_code', $selectedNeighborhood)) {
            $currentNb = Neighborhood::withTrashed()->where('neighborhood_code', $selectedNeighborhood)->first();
            if ($currentNb) {
                $neighborhoods->push($currentNb);
            }
        }

        (new \App\Services\ColombiaCopropiedadesCatalogService())->ensureCatalogBootstrapped();
        Property::ensurePhSchemaReady();

        $tolimaCode = optional(State::where('state_name', 'LIKE', '%Tolima%')->first(['state_code']))->state_code;
        $complexesQuery = Complex::with(['city', 'state', 'type_complex'])
            ->where(function ($w) {
                $w->where('active', 'Si')->orWhereNull('active');
            });
        if ($tolimaCode) {
            $complexesQuery->orderByRaw('CASE WHEN state_code = ? THEN 0 ELSE 1 END ASC', [$tolimaCode]);
        }
        $complexes = $complexesQuery->orderBy('complex_name', 'ASC')->get();

        $selectedComplex = old('complex_code', optional($property)->complex_code);
        $selectedCopId = old('copropiedad_id', optional($property)->copropiedad_id);
        if (!empty($selectedComplex) && !$complexes->contains('complex_code', $selectedComplex)) {
            $currentComplex = Complex::withTrashed()->with(['city', 'state', 'type_complex'])->where('complex_code', $selectedComplex)->first();
            if ($currentComplex) {
                $complexes->push($currentComplex);
            }
        }
        if (!empty($selectedCopId) && !$complexes->contains('id', (int) $selectedCopId)) {
            $currentComplexById = Complex::withTrashed()->with(['city', 'state', 'type_complex'])->find((int) $selectedCopId);
            if ($currentComplexById) {
                $complexes->push($currentComplexById);
            }
        }

        $copropiedadesMap = [];
        foreach ($complexes as $cmp) {
            $snap = $cmp->toPhSnapshot();
            $snap['show_url'] = route('backoffice.complex.show', $cmp->id);
            $snap['edit_url'] = route('backoffice.complex.edit', $cmp->id);
            if (!empty($cmp->complex_code)) {
                $copropiedadesMap[$cmp->complex_code] = $snap;
            }
            $copropiedadesMap['id_' . $cmp->id] = $snap;
        }

        // Una sola consulta de usuarios con foto, documento y nombre completo
        $users = User::withTrashed()->orderBy('fullname', 'ASC')->get(['id', 'name', 'last_name', 'fullname', 'document', 'email', 'phone', 'photo']);

        PropertyPublicService::ensureSchemaReady();
        $propertyPublicServices = ($property && $property->exists)
            ? PropertyPublicService::forProperty((int) $property->id)
            : collect();

        return [
            'categories' => Category::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'countries' => $countries,
            'states' => $states,
            'cities' => $cities,
            'neighborhoods' => $neighborhoods,
            'type_complexes' => TypeComplex::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'complexes' => $complexes,
            'copropiedadesMap' => $copropiedadesMap,
            'phRegimes' => Complex::PH_REGIMES,
            'type_directions' => TypeDirection::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'currencies' => Currency::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'conditions' => Condition::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'stratums' => Stratum::where('active', 'Si')->orderBy('id', 'ASC')->get(),
            'status' => Status::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'zones' => Zone::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_areas' => TypeArea::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'type_entities' => TypeEntity::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'entities' => Entity::withTrashed()->with(['type_entity', 'city', 'state', 'neighborhood'])->orderBy('name', 'ASC')->get(),
            'internal_attributes' => InternalAttribute::withTrashed()->orderBy('name', 'ASC')->get(),
            'external_attributes' => ExternalAttribute::withTrashed()->orderBy('name', 'ASC')->get(),
            'industry_attributes' => IndustryAttribute::withTrashed()->orderBy('name', 'ASC')->get(),
            'agents' => $users,
            'referers' => $users,
            'referes' => $users,
            'owners' => $users,
            'tenants' => $users,
            'debtors' => $users,
            'roles' => Role::orderBy('name', 'ASC')->get(['id', 'name', 'slug']),
            'defaultCountryCode' => $selectedCountry,
            'resolvedNeighborhoodCode' => $selectedNeighborhood,
            'propertyPublicServices' => $propertyPublicServices,
            'publicServiceTypes' => PropertyPublicService::SERVICE_TYPES,
            'publicServiceProviders' => PropertyPublicService::colombiaProvidersCatalog(),
        ];
    }

    public function create(Request $request, Property $property)
    {
        Property::ensureExtendedCommercialColumnsExist();
        Property::ensurePhSchemaReady();
        $this->authorize('create', $property);

        $prefill = [
            'title_flag' => 'No',
            'exclusive' => 'No',
            'featured' => 'No',
            'negotiable' => 'Si',
            'furnished' => 'No',
            'admin_included' => 'No',
            'has_deposit' => 'No',
            'pets_allowed' => 'No',
            'coexistence_manual' => 'No',
            'utilities_included' => 'No',
            'private_security' => 'No',
            'accepts_financing' => 'No',
            'accepts_swap' => 'No',
            'immediate_delivery' => 'No',
            'is_new_project' => 'No',
            'short_term_rental' => 'No',
            'deed_ready' => 'No',
            'valid_appraisal' => 'No',
            'shared_commission' => 'No',
            'active' => 'Si',
            'bedrooms' => 0,
            'bathrooms' => 0,
            'garages' => 0,
            'floors' => 1,
            'antiquity' => date('Y'),
            'agent_id' => Auth::id(),
        ];

        // Pre-llenado desde el módulo de Copropiedades P.H. (?copropiedad_id=)
        if ($request->filled('copropiedad_id')) {
            Complex::ensureSchemaReady();
            $prefCop = Complex::find((int) $request->get('copropiedad_id'));
            if ($prefCop) {
                $prefill['is_ph'] = 'Si';
                $prefill['copropiedad_id'] = $prefCop->id;
                $prefill['complex_code'] = $prefCop->complex_code;
                if ($prefCop->type_complex_id) {
                    $prefill['type_complex_id'] = $prefCop->type_complex_id;
                }
                if ($prefCop->country_code) {
                    $prefill['country_code'] = $prefCop->country_code;
                }
                if ($prefCop->state_code) {
                    $prefill['state_code'] = $prefCop->state_code;
                }
                if ($prefCop->city_code) {
                    $prefill['city_code'] = $prefCop->city_code;
                }
                if ($prefCop->neighborhood_code) {
                    $prefill['neighborhood_code'] = $prefCop->neighborhood_code;
                }
                if ($prefCop->admin_fee_approx && (float) $prefCop->admin_fee_approx > 0) {
                    $prefill['administration_price'] = (float) $prefCop->admin_fee_approx;
                }
            }
        }

        $newProperty = new Property($prefill);

        $codeUnico = Property::nextUniqueCode();

        return view('theme.backoffice.pages.property.create', array_merge(
            $this->loadFormData($newProperty),
            [
                'property' => $newProperty,
                'photos' => [],
                'id' => (int) Property::withTrashed()->max('id'),
                'code' => $codeUnico,
                'codeUnico' => $codeUnico,
            ]
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, Property $property)
    {
        @ini_set('memory_limit', '512M');
        @set_time_limit(180);

        $isAjaxForm = $request->expectsJson() || $request->header('X-CMI-Ajax-Form') === '1';

        try {
            $property = $property->store($request);

            // 1. Procesar multimedia (foto principal, galería con orden/rotación, docs, planos, videos, audios)
            $this->processMainPhoto($request, $property, false);
            $this->processGalleryPhotos($request, $property, false);
            $this->processSecondaryMedia($request, $property, false);

            // 2. Sincronizar barrio, dirección, título, subtítulo y slug único
            $this->syncLocationAndMetadata($request, $property, false);

            $property->creator_id = Auth::id();
            $property->save();

            // 2.5 Sincronizar Servicios Públicos Domiciliarios vinculados al inmueble
            if ($request->has('_public_services_submitted') || $request->has('public_services')) {
                PropertyPublicService::syncForProperty($property, (array) $request->input('public_services', []));
            }

            // 3. Generar código de barras y QR con el slug definitivo
            $this->generateCodes($property);
            $property->save();

            $this->notifyInApp('created', $property, Auth::user());

            // 4. Despachar correo al finalizar la respuesta HTTP para nunca bloquear al usuario
            $adminEmail = $this->adminNotificationEmail();
            $actor = Auth::user();
            app()->terminating(function () use ($property, $adminEmail, $actor) {
                try {
                    event(new PropertyPublished($property, $adminEmail, $actor));
                } catch (\Throwable $e) {
                    Log::warning('Error despachando PropertyPublished: ' . $e->getMessage(), ['property_id' => $property->id]);
                }
            });

            $redirectUrl = route('backoffice.property.show', $property);
            $msg = 'El inmueble con código ' . $property->code . ' se ha creado correctamente.';
            alert()->success('Éxito', $msg);

            if ($isAjaxForm) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'redirect' => $redirectUrl,
                ], 200);
            }

            return redirect()->to($redirectUrl);
        } catch (\Throwable $e) {
            Log::error('ERROR FATAL EN STORE INMUEBLE: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            if ($isAjaxForm) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hubo un problema al registrar el inmueble: ' . $e->getMessage(),
                ], 500);
            }
            alert('Error', 'Hubo un problema al registrar el inmueble: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($property)
    {
        Property::ensureExtendedCommercialColumnsExist();
        $property = $this->resolveProperty($property, true);
        $this->authorize('view', $property);

        $sessionVisitsKey = 'session_visits_property_' . $property->id;
        if (!session()->has($sessionVisitsKey)) {
            session([$sessionVisitsKey => rand(46, 100000)]);
        } else {
            session([$sessionVisitsKey => session($sessionVisitsKey) + 1]);
        }

        return view('theme.backoffice.pages.property.show', [
            'property' => $property,
            'visits' => session($sessionVisitsKey),
            'internal_attributes' => InternalAttribute::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'external_attributes' => ExternalAttribute::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'industry_attributes' => IndustryAttribute::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'entities' => Entity::where('active', 'Si')->orderBy('name', 'ASC')->get(),
            'complexes' => Complex::where('active', 'Si')->orderBy('complex_name', 'ASC')->get(),
            'agente' => $property->agent_id ? Property::where('agent_id', $property->agent_id)->get() : collect(),
            'propertyPublicServices' => PropertyPublicService::forProperty((int) $property->id),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($property)
    {
        Property::ensureExtendedCommercialColumnsExist();
        $property = $this->resolveProperty($property, true);
        $this->authorize('update', $property);

        $photos = [];
        foreach ($property->photoList() as $index => $photo) {
            $photos[] = [
                'id' => $index + 1,
                'path' => asset('properties/photos/' . $property->code . '/others/' . $photo),
                'filename' => $photo,
                'rotation' => 0,
            ];
        }

        return view('theme.backoffice.pages.property.edit', array_merge(
            $this->loadFormData($property),
            [
                'property' => $property,
                'photos' => $photos,
                'id' => $property->id,
                'codeUnico' => $property->code,
            ]
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $property)
    {
        @ini_set('memory_limit', '512M');
        @set_time_limit(180);

        $isAjaxForm = $request->expectsJson() || $request->header('X-CMI-Ajax-Form') === '1';

        try {
            Property::ensureExtendedCommercialColumnsExist();
            $property = $this->resolveProperty($property, true);
            $this->authorize('update', $property);

            // 1. Actualizar atributos escalares (excluyendo archivos y controles auxiliares)
            $updatePayload = Property::stripMissingExtendedColumns($request->except([
                '_token', '_method', 'auto_title_style', '_people_multi_submitted',
                '_public_services_submitted', 'public_services',
                'main_photo', 'photos', 'order',
                'main_document', 'documents', 'remove_documents',
                'main_plan', 'plans', 'remove_plans',
                'main_video', 'videos', 'remove_videos',
                'main_audio', 'audios', 'remove_audios',
            ]));

            // Normalizar explícitamente las 13 opciones comerciales / convivencia (Si / No)
            foreach (Property::extendedCommercialColumns() as $optCol) {
                if (Schema::hasColumn('properties', $optCol) && $request->has($optCol)) {
                    $updatePayload[$optCol] = ($request->input($optCol) === 'Si') ? 'Si' : 'No';
                }
            }

            // Sincronizar selección múltiple de Personas Asociadas (y limpiar si quedan vacías)
            foreach (Property::extendedPeopleMap() as $roleKey => $cols) {
                $arrCol = $cols['array'];
                $scalarCol = $cols['scalar'];
                $rawArr = $request->input($arrCol);
                $ids = [];
                if (is_array($rawArr)) {
                    foreach ($rawArr as $v) {
                        if (is_numeric($v) && (int) $v > 0) {
                            $ids[] = (int) $v;
                        }
                    }
                } elseif (!$request->has('_people_multi_submitted') && $request->filled($scalarCol) && is_numeric($request->input($scalarCol))) {
                    $ids[] = (int) $request->input($scalarCol);
                }
                $ids = array_values(array_unique($ids));
                if ($roleKey === 'agent' && empty($ids) && !empty($property->agent_id)) {
                    $ids = [(int) $property->agent_id];
                }
                $updatePayload[$scalarCol] = $ids[0] ?? null;
                if (Schema::hasColumn('properties', $arrCol)) {
                    $updatePayload[$arrCol] = !empty($ids) ? $ids : null;
                }
            }

            $property->fill($updatePayload);

            // Garantizar que si se desmarcan todos los checkboxes, se limpien correctamente
            $property->internal_attributes = $request->filled('internal_attributes')
                ? array_values((array) $request->input('internal_attributes'))
                : null;
            $property->external_attributes = $request->filled('external_attributes')
                ? array_values((array) $request->input('external_attributes'))
                : null;
            $property->industry_attributes = $request->filled('industry_attributes')
                ? array_values((array) $request->input('industry_attributes'))
                : null;
            $property->entities = $request->filled('entities')
                ? array_values((array) $request->input('entities'))
                : null;

            // Defaults seguros en campos numéricos y precios (evita SQLSTATE 1048 Column cannot be null en MySQL)
            foreach ([
                'sale_price', 'sale_price_old', 'sale_price_range',
                'rental_price', 'rental_price_old', 'rental_price_range',
                'administration_price', 'swap_price',
            ] as $moneyCol) {
                if ($property->{$moneyCol} === null || $property->{$moneyCol} === '') {
                    $property->{$moneyCol} = 0;
                }
            }
            if ($property->area === null || $property->area === '') {
                $property->area = (int) ($property->total_area ?? 0);
            }
            if ($property->built_area === null || $property->built_area === '') {
                $property->built_area = 0;
            }
            if ($property->total_area === null || $property->total_area === '') {
                $property->total_area = 0;
            }
            if ($property->bedrooms === null || $property->bedrooms === '') {
                $property->bedrooms = 0;
            }
            if ($property->bathrooms === null || $property->bathrooms === '') {
                $property->bathrooms = 0;
            }
            if ($property->garages === null || $property->garages === '') {
                $property->garages = 0;
            }
            if ($property->floors === null || $property->floors === '') {
                $property->floors = 0;
            }

            $property->editor_id = Auth::id();

            // 2. Limpiar relaciones cacheadas y recalcular ubicación, título y slug único
            $property->unsetRelations();
            $this->syncLocationAndMetadata($request, $property, true);

            // 3. Procesar toda la multimedia (foto principal, galería, documentos, planos, videos, audios)
            $this->processMainPhoto($request, $property, true);
            $this->processGalleryPhotos($request, $property, true);
            $this->processSecondaryMedia($request, $property, true);

            // 4. Guardar cambios y regenerar QR / Código de Barras
            $property->save();
            $this->generateCodes($property);
            $property->save();

            // 4.5 Sincronizar Servicios Públicos Domiciliarios del inmueble
            if ($request->has('_public_services_submitted') || $request->has('public_services')) {
                PropertyPublicService::syncForProperty($property, (array) $request->input('public_services', []));
            }

            // 5. Enviar notificación por correo al terminar la respuesta HTTP (evita bloqueos por SMTP)
            $adminEmail = $this->adminNotificationEmail();
            $actor = Auth::user();
            app()->terminating(function () use ($property, $adminEmail, $actor) {
                try {
                    event(new PropertyUpdated($property, $adminEmail, $actor));
                } catch (\Throwable $e) {
                    Log::warning('Error despachando PropertyUpdated: ' . $e->getMessage(), ['property_id' => $property->id]);
                }
            });

            $redirectUrl = route('backoffice.property.show', $property);
            alert('Éxito', 'Inmueble actualizado correctamente.', 'success');

            if ($isAjaxForm) {
                return response()->json([
                    'success' => true,
                    'message' => 'Inmueble actualizado correctamente.',
                    'redirect' => $redirectUrl,
                ], 200);
            }

            return redirect()->to($redirectUrl);
        } catch (\Throwable $e) {
            Log::error('ERROR FATAL EN UPDATE INMUEBLE: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            if ($isAjaxForm) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hubo un problema al guardar los cambios: ' . $e->getMessage(),
                ], 500);
            }
            alert('Error', 'Hubo un problema al guardar los cambios: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage (SoftDelete).
     */
    public function destroy(Request $request, $property)
    {
        $property = $this->resolveProperty($property, true);
        $this->authorize('delete', $property);

        if ($property->trashed()) {
            $msg = 'El inmueble ya se encontraba eliminado.';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $msg], 200)
                : redirect()->route('backoffice.property.index');
        }

        $property->active = 'No';
        $property->deleter_id = Auth::id();
        $property->save();
        $property->delete();

        $this->sendSafeLifecycleMail('deleted', $property, Auth::user());
        $this->notifyInApp('deleted', $property, Auth::user());

        $message = 'Inmueble con código ' . $property->code . ' eliminado exitosamente.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $message], 200);
        }

        alert('Éxito', $message, 'success');
        return redirect()->route('backoffice.property.index');
    }

    /**
     * Restore a soft-deleted property.
     */
    public function restore(Request $request, $property)
    {
        $propertyModel = $this->resolveProperty($property, true);
        $this->authorize('restore', $propertyModel);

        if ($propertyModel->trashed()) {
            $propertyModel->restore();
        }

        $propertyModel->active = 'Si';
        $propertyModel->deleter_id = null;
        $propertyModel->editor_id = Auth::id();
        $propertyModel->save();

        $this->sendSafeLifecycleMail('restored', $propertyModel, Auth::user());
        $this->notifyInApp('restored', $propertyModel, Auth::user());

        $message = 'Inmueble con código ' . $propertyModel->code . ' restaurado exitosamente.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $message], 200);
        }

        alert('Éxito', $message, 'success');
        return redirect()->route('backoffice.property.show', $propertyModel);
    }

    public function forcedelete($property)
    {
        $property = $this->resolveProperty($property, true);
        $this->authorize('force-delete', $property);
        $property->forceDelete();

        return response()->json(['success' => true, 'message' => 'Inmueble eliminado definitivamente.'], 200);
    }

    public function print()
    {
        $this->authorize('print', new Property());

        $properties = Property::with(['category', 'status', 'city', 'state', 'agent'])
            ->orderBy('id', 'desc')
            ->get();

        return view('theme.backoffice.pages.property.print', [
            'properties' => $properties,
            'cmi' => Agency::first(),
        ]);
    }

    public function generate()
    {
        return $this->listPdfs();
    }

    public function generatePdf($property)
    {
        $property = $this->resolveProperty($property, true);
        $property->loadMissing(['status', 'category', 'condition', 'zone', 'stratum', 'country', 'state', 'city', 'neighborhood', 'neighborhoodByCode', 'complex', 'type_complex', 'type_area', 'currency', 'agent']);
        $user = auth()->user();
        $cmi = Agency::first();
        $index = Index::first();
        $internal_attributes = InternalAttribute::all();
        $external_attributes = ExternalAttribute::all();
        $industry_attributes = IndustryAttribute::all();
        $entities = Entity::all();

        $isBackofficePdf = true;
        $pdf = Pdf::loadView('theme.frontoffice.pages.detalle-de-inmueble.inmueble', compact([
            'property', 'user', 'cmi', 'index', 'isBackofficePdf',
            'internal_attributes', 'external_attributes', 'industry_attributes', 'entities',
        ]))
            ->setPaper('letter', 'portrait')
            ->setWarnings(false)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
                'dpi' => 96,
            ]);

        return $pdf->stream('Ficha-Tecnica-Inmueble-Codigo-' . $property->code . '-Consulta-Mis-Inmuebles.pdf');
    }

    public function technicalSheet($property)
    {
        $property = $this->resolveProperty($property, true);
        $property->loadMissing(['status', 'category', 'condition', 'zone', 'stratum', 'country', 'state', 'city', 'neighborhood', 'neighborhoodByCode', 'complex', 'type_complex', 'type_area', 'currency', 'agent']);
        $user = auth()->user();
        $cmi = Agency::first();
        $index = Index::first();
        $internal_attributes = InternalAttribute::all();
        $external_attributes = ExternalAttribute::all();
        $industry_attributes = IndustryAttribute::all();
        $entities = Entity::all();

        $isBackofficePdf = true;
        $pdf = Pdf::loadView('theme.frontoffice.pages.detalle-de-inmueble.inmueble', compact([
            'property', 'user', 'cmi', 'index', 'isBackofficePdf',
            'internal_attributes', 'external_attributes', 'industry_attributes', 'entities',
        ]))
            ->setPaper('letter', 'portrait')
            ->setWarnings(false)
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'isPhpEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
                'dpi' => 96,
            ]);

        return $pdf->stream('Ficha-Tecnica-Inmueble-Codigo-' . $property->code . '-Consulta-Mis-Inmuebles.pdf');
    }

    public function listPdfs()
    {
        $this->authorize('index', new Property());
        $user = auth()->user();
        $properties = Property::with(['category', 'status', 'city', 'state', 'agent'])
            ->where('active', 'Si')
            ->orderBy('id', 'desc')
            ->get();

        $pdf = Pdf::loadView('theme.backoffice.pages.property.print', [
            'properties' => $properties,
            'cmi' => Agency::first(),
            'user' => $user,
            'isPdf' => true,
        ])
            ->setPaper('letter', 'landscape')
            ->setOption('margin-top', 10)
            ->setOption('margin-right', 10)
            ->setOption('margin-bottom', 10)
            ->setOption('margin-left', 10);

        return $pdf->download('Catalogo-Inmuebles-' . date('Y-m-d') . '.pdf');
    }

    public function export(Request $request)
    {
        $this->authorize('export', new Property());
        return Excel::download(new PropertyExport, 'Inmuebles-' . date('Y-m-d') . '.xlsx');
    }

    public function import(Request $request)
    {
        $this->authorize('import', new Property());
        return view('theme.backoffice.pages.property.import');
    }

    public function make_import(Request $request)
    {
        $this->authorize('import', new Property());

        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ], [
            'excel.required' => 'Debes seleccionar un archivo Excel o CSV.',
            'excel.mimes' => 'El archivo debe ser formato .xlsx, .xls o .csv.',
        ]);

        try {
            Excel::import(new PropertyImport, $request->file('excel'));
            alert('Éxito', 'Inmuebles importados correctamente.', 'success');
            return redirect()->route('backoffice.property.index');
        } catch (\Throwable $e) {
            Log::error('Error importando inmuebles: ' . $e->getMessage());
            alert('Error', 'No se pudo importar el archivo: ' . $e->getMessage(), 'error');
            return redirect()->back();
        }
    }

    // ==================== ENDPOINTS DE UBICACIÓN EN CASCADA ====================

    public function states($country_id)
    {
        return State::where('country_code', trim((string) $country_id))
            ->orderBy('state_name', 'ASC')
            ->get(['id', 'state_code', 'state_name', 'country_code']);
    }

    public function cities($state_id)
    {
        return City::where('state_code', trim((string) $state_id))
            ->orderBy('city_name', 'ASC')
            ->get(['id', 'city_code', 'city_name', 'state_code']);
    }

    public function neighborhoods($city_id)
    {
        return Neighborhood::where('city_code', trim((string) $city_id))
            ->orderBy('neighborhood_name', 'ASC')
            ->get(['id', 'neighborhood_code', 'neighborhood_name', 'city_code']);
    }

    public function complexes($neighborhood_id)
    {
        return Complex::where('neighborhood_code', trim((string) $neighborhood_id))
            ->orderBy('complex_name', 'ASC')
            ->get(['id', 'complex_code', 'complex_name', 'type_complex_id', 'neighborhood_code']);
    }

    /**
     * Creación rápida de un barrio desde el formulario de inmuebles (AJAX).
     */
    public function quickStoreNeighborhood(Request $request)
    {
        $this->authorize('create', Property::class);

        $validated = $request->validate([
            'neighborhood_name' => 'required|string|max:120',
            'country_code' => 'required|string|max:3|exists:countries,country_code',
            'state_code' => 'required|string|max:3|exists:states,state_code',
            'city_code' => 'required|string|max:6|exists:cities,city_code',
        ], [
            'neighborhood_name.required' => 'Escribe el nombre del barrio.',
            'country_code.required' => 'Selecciona primero el país.',
            'state_code.required' => 'Selecciona primero el departamento.',
            'city_code.required' => 'Selecciona primero la ciudad.',
        ]);

        $name = ucwords(mb_strtolower(trim($validated['neighborhood_name']), 'UTF-8'));

        $existing = Neighborhood::where('city_code', $validated['city_code'])
            ->whereRaw('LOWER(neighborhood_name) = ?', [mb_strtolower($name, 'UTF-8')])
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'existing' => true,
                'neighborhood' => $existing,
                'message' => 'El barrio ya existía y fue seleccionado automáticamente.',
            ]);
        }

        $baseCode = $validated['city_code'] . '-' . strtoupper(Str::slug(Str::limit($name, 20, ''), ''));
        $code = $baseCode;
        $counter = 1;
        while (Neighborhood::withTrashed()->where('neighborhood_code', $code)->exists()) {
            $code = $baseCode . $counter;
            $counter++;
        }

        $data = [
            'neighborhood_name' => $name,
            'neighborhood_slug' => Str::slug($name, '-'),
            'neighborhood_code' => $code,
            'city_code' => $validated['city_code'],
            'state_code' => $validated['state_code'],
            'country_code' => $validated['country_code'],
            'active' => 'Si',
        ];

        $neighborhood = Neighborhood::create($data);

        return response()->json([
            'success' => true,
            'existing' => false,
            'neighborhood' => $neighborhood,
            'message' => 'Barrio creado y seleccionado correctamente.',
        ]);
    }

    /**
     * Creación rápida de una Copropiedad / Propiedad Horizontal (Ley 675/2001) desde el formulario de inmuebles (AJAX).
     */
    public function quickStoreComplex(Request $request)
    {
        $this->authorize('create', Property::class);
        Complex::ensureSchemaReady();

        $validated = $request->validate([
            'complex_name'      => 'required|string|max:180',
            'type_complex_id'   => 'nullable|exists:type_complexes,id',
            'country_code'      => 'required|string|max:10',
            'state_code'        => 'required|string|max:15',
            'city_code'         => 'required|string|max:15',
            'neighborhood_code' => 'nullable|string|max:100',
            'nit'               => 'nullable|string|max:45',
            'ph_regime'         => 'nullable|string|max:40',
            'address'           => 'nullable|string|max:255',
            'admin_name'        => 'nullable|string|max:190',
            'admin_phone'       => 'nullable|string|max:80',
            'admin_email'       => 'nullable|email|max:160',
        ], [
            'complex_name.required' => 'Escribe el nombre de la copropiedad, conjunto o edificio.',
            'city_code.required'    => 'Selecciona primero País, Departamento y Ciudad.',
        ]);

        $name = trim($validated['complex_name']);

        $existing = Complex::where('city_code', $validated['city_code'])
            ->whereRaw('LOWER(complex_name) = ?', [mb_strtolower($name, 'UTF-8')])
            ->first();

        if ($existing) {
            $snap = $existing->toPhSnapshot();
            $snap['show_url'] = route('backoffice.complex.show', $existing->id);
            $snap['edit_url'] = route('backoffice.complex.edit', $existing->id);
            return response()->json([
                'success' => true,
                'existing' => true,
                'complex' => $existing,
                'snapshot' => $snap,
                'message' => 'La copropiedad ya existía y fue seleccionada automáticamente.',
            ]);
        }

        $code = Complex::generateCode($validated['city_code']);

        $complex = Complex::create([
            'type_complex_id'   => $validated['type_complex_id'] ?? optional(TypeComplex::orderBy('id')->first())->id,
            'complex_name'      => $name,
            'complex_slug'      => Str::slug($name, '-') . '-' . substr(md5(uniqid('', true)), 0, 5),
            'complex_code'      => $code,
            'nit'               => trim((string) ($validated['nit'] ?? '')) ?: null,
            'ph_regime'         => $validated['ph_regime'] ?? 'Residencial',
            'is_ph'             => 'Si',
            'neighborhood_code' => !empty($validated['neighborhood_code']) ? $validated['neighborhood_code'] : null,
            'city_code'         => $validated['city_code'],
            'state_code'        => $validated['state_code'],
            'country_code'      => $validated['country_code'],
            'address'           => trim((string) ($validated['address'] ?? '')) ?: null,
            'admin_name'        => trim((string) ($validated['admin_name'] ?? '')) ?: null,
            'admin_type'        => 'Persona Natural',
            'admin_phone'       => trim((string) ($validated['admin_phone'] ?? '')) ?: null,
            'admin_email'       => strtolower(trim((string) ($validated['admin_email'] ?? ''))) ?: null,
            'source_origin'     => 'Creación Rápida desde Inmuebles',
            'verified_at'       => now(),
            'active'            => 'Si',
        ]);

        $complex->load(['city', 'state', 'type_complex']);
        $snap = $complex->toPhSnapshot();
        $snap['show_url'] = route('backoffice.complex.show', $complex->id);
        $snap['edit_url'] = route('backoffice.complex.edit', $complex->id);

        return response()->json([
            'success' => true,
            'existing' => false,
            'complex' => $complex,
            'snapshot' => $snap,
            'message' => 'Copropiedad P.H. creada y seleccionada correctamente.',
        ]);
    }

    // ==================== HELPERS INTERNOS DE PROCESAMIENTO ====================

    protected function syncLocationAndMetadata(Request $request, Property $property, bool $isUpdate): void
    {
        // Sincronizar neighborhood_code y neighborhood_id si existe la columna heredada
        $hasNbIdCol = Schema::hasColumn('properties', 'neighborhood_id');
        if ($request->filled('neighborhood_code')) {
            $nb = Neighborhood::withTrashed()
                ->where('neighborhood_code', $request->input('neighborhood_code'))
                ->first();
            $property->neighborhood_code = $request->input('neighborhood_code');
            if ($hasNbIdCol) {
                $property->neighborhood_id = $nb ? $nb->id : null;
            }
        } else {
            $property->neighborhood_code = null;
            if ($hasNbIdCol) {
                $property->neighborhood_id = null;
            }
        }

        // Sincronizar Copropiedad / Propiedad Horizontal (Ley 675/2001): is_ph + copropiedad_id + complex_code
        Property::ensurePhSchemaReady();
        $hasCopIdCol = Schema::hasColumn('properties', 'copropiedad_id');
        $hasIsPhCol  = Schema::hasColumn('properties', 'is_ph');
        $reqIsPh     = $request->input('is_ph');
        $reqCopId    = $request->filled('copropiedad_id') ? (int) $request->input('copropiedad_id') : null;
        $reqCmpCode  = trim((string) $request->input('complex_code', ''));

        $matchedCop = null;
        if ($reqIsPh === 'No') {
            $property->complex_code = null;
            if ($hasCopIdCol) $property->copropiedad_id = null;
            if ($hasIsPhCol) $property->is_ph = 'No';
        } else {
            if ($reqCmpCode !== '') {
                $matchedCop = Complex::withTrashed()->where('complex_code', $reqCmpCode)->first();
            } elseif ($reqCopId) {
                $matchedCop = Complex::withTrashed()->find($reqCopId);
            }
            if ($matchedCop) {
                $property->complex_code = $matchedCop->complex_code;
                if ($hasCopIdCol) $property->copropiedad_id = $matchedCop->id;
                if ($hasIsPhCol) $property->is_ph = 'Si';
                if (empty($property->type_complex_id) && $matchedCop->type_complex_id) {
                    $property->type_complex_id = $matchedCop->type_complex_id;
                }
            } else {
                if ($hasCopIdCol) $property->copropiedad_id = $reqCopId ?: null;
                if ($hasIsPhCol && in_array($reqIsPh, ['Si', 'No'], true)) {
                    $property->is_ph = $reqIsPh;
                }
            }
        }

        // Auto-activar departamento, ciudad y barrio seleccionados si estaban en 'No' para consistencia global
        try {
            if (!empty($property->state_code) && Schema::hasColumn('states', 'active')) {
                State::where('state_code', $property->state_code)->where('active', '!=', 'Si')->update(['active' => 'Si']);
            }
            if (!empty($property->city_code) && Schema::hasColumn('cities', 'active')) {
                City::where('city_code', $property->city_code)->where('active', '!=', 'Si')->update(['active' => 'Si']);
            }
            if (!empty($property->neighborhood_code) && Schema::hasColumn('neighborhoods', 'active')) {
                Neighborhood::where('neighborhood_code', $property->neighborhood_code)->where('active', '!=', 'Si')->update(['active' => 'Si']);
            }
        } catch (\Throwable $e) {
            // No bloquear el guardado si la columna active no existe en alguna tabla
        }

        $property->unsetRelations();

        $neighborhoodObj = $property->resolvedNeighborhood();
        $neighborhoodName = $neighborhoodObj ? $neighborhoodObj->neighborhood_name : '';
        $cityName = $property->city ? $property->city->city_name : '';
        $stateName = $property->state ? $property->state->state_name : '';
        $countryName = $property->country ? $property->country->country_name : '';
        $typeDirName = $property->type_direction ? $property->type_direction->name : '';

        // Armado limpio de dirección evitando espacios o símbolos colgantes
        $streetParts = [];
        if ($typeDirName !== '') {
            $streetParts[] = $typeDirName;
        }
        if (!empty($property->complement)) {
            $streetParts[] = trim((string) $property->complement);
        }
        $numSegment = '';
        if (!empty($property->numeral) && !empty($property->stripe)) {
            $numSegment = '# ' . trim((string) $property->numeral) . ' - ' . trim((string) $property->stripe);
        } elseif (!empty($property->numeral)) {
            $numSegment = '# ' . trim((string) $property->numeral);
        }
        if ($numSegment !== '') {
            $streetParts[] = $numSegment;
        }
        if (!empty($property->additional)) {
            $streetParts[] = trim((string) $property->additional);
        }

        $locationSuffix = [];
        if ($neighborhoodName !== '') {
            $locationSuffix[] = 'Barrio ' . $neighborhoodName;
        }
        $cityState = trim(implode(', ', array_filter([$cityName, $stateName])));
        if ($cityState !== '') {
            $locationSuffix[] = ($neighborhoodName !== '' ? 'en ' : '') . $cityState;
        }
        if ($countryName !== '') {
            $locationSuffix[] = '- ' . $countryName;
        }

        $address = trim(implode(' ', array_merge($streetParts, $locationSuffix)));
        $property->address = preg_replace('/\s+/', ' ', $address);

        $statusName = $property->status ? $property->status->name : '';
        $catName = $property->category ? $property->category->name : '';
        $complexName = ($property->type_complex_id && $property->type_complex && $property->complex)
            ? $property->type_complex->name . ' ' . $property->complex->complex_name
            : ($property->complex ? $property->complex->complex_name : '');

        if ($request->input('title_flag') === 'Si' && $request->filled('title')) {
            $property->title = trim((string) $request->input('title'));
        } else {
            $property->title_flag = 'No';
            $titleStyle = (string) $request->input('auto_title_style', 'persuasive');
            $property->title = $property->buildPersuasiveTitle($titleStyle);
        }

        $agentName = $property->agent ? $property->agent->fullname : 'Sin Asignar';
        $property->subtitle = 'Agente Inmobiliario ' . $agentName;

        // Slug único garantizado incluyendo el código del inmueble (corto y limpio para SEO)
        $baseSlugSource = ($property->title_flag === 'Si')
            ? ('codigo ' . $property->code . ' ' . $property->title)
            : ('codigo ' . $property->code . ' ' . $statusName . ' ' . $catName . ' ' . $neighborhoodName . ' ' . $cityName . ' ' . $stateName . ' ' . $countryName);

        $baseSlug = Str::limit(Str::slug($baseSlugSource, '-'), 160, '');
        $baseSlug = rtrim($baseSlug, '-');
        if ($baseSlug === '') {
            $baseSlug = 'inmueble-' . Str::slug((string) $property->code, '-');
        }

        $slug = $baseSlug;
        $suffix = 1;
        while (
            Property::withTrashed()
                ->where('slug', $slug)
                ->where('id', '!=', $property->id ?? 0)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }
        $property->slug = $slug;
    }

    protected function processMainPhoto(Request $request, Property $property, bool $isUpdate): void
    {
        if (!$request->hasFile('main_photo')) {
            return;
        }

        $photo = $request->file('main_photo');
        if (!$photo->isValid()) {
            return;
        }

        $route = 'properties/photos/' . $property->code . '/main/';
        $dirPath = public_path($route);
        if (!File::exists($dirPath)) {
            File::makeDirectory($dirPath, 0755, true);
        }

        $oldFile = ($isUpdate && !empty($property->main_photo)) ? basename($property->main_photo) : null;
        $baseName = strtolower($property->code . '-' . time() . '-' . Str::random(3));

        $namePhoto = \App\Support\ImageUploadHelper::moveAndProcess($photo, $dirPath, $baseName, [
            'max_width' => 1280,
            'max_height' => null,
            'watermark' => $this->watermarkPath(),
            'watermark_pos' => 'center-center',
            'watermark_x' => 5,
            'watermark_y' => 5,
            'quality' => 88,
            'force_jpg' => true,
        ]);

        // Eliminar foto principal anterior solo después de guardar correctamente la nueva
        if ($oldFile && $oldFile !== $namePhoto && File::exists($dirPath . $oldFile)) {
            @File::delete($dirPath . $oldFile);
        }

        $property->main_photo = $namePhoto;
    }

    protected function processGalleryPhotos(Request $request, Property $property, bool $isUpdate): void
    {
        $route = 'properties/photos/' . $property->code . '/others/';
        $directoryPath = public_path($route);

        if (!File::exists($directoryPath)) {
            File::makeDirectory($directoryPath, 0755, true);
        }

        $files = $request->hasFile('photos') ? $request->file('photos') : [];
        if (!is_array($files) && $files instanceof \Illuminate\Http\UploadedFile) {
            $files = [$files];
        }
        $files = array_values(array_filter($files, function ($file) {
            return $file instanceof \Illuminate\Http\UploadedFile && $file->isValid();
        }));

        $hasOrderParam = $request->has('order') && $request->input('order') !== null && $request->input('order') !== '';
        $wm = $this->watermarkPath();

        if ($hasOrderParam) {
            $rawOrder = $request->input('order');
            $order = is_string($rawOrder) ? json_decode($rawOrder, true) : $rawOrder;
            if (!is_array($order)) {
                $order = [];
            }

            $oldPhotosArray = $isUpdate ? $property->photoList() : [];
            $newPhotosArray = [];
            $uploadedIndex = 0;

            foreach ($order as $position => $item) {
                if (!is_array($item) || empty($item['type'])) {
                    continue;
                }

                $rotation = isset($item['rotation']) ? (int) $item['rotation'] : 0;

                if ($item['type'] === 'new' && isset($files[$uploadedIndex])) {
                    $photo = $files[$uploadedIndex];
                    $baseName = strtolower($property->code . '-' . time() . '-' . $position . '-' . Str::random(4));
                    $name = \App\Support\ImageUploadHelper::moveAndProcess($photo, $directoryPath, $baseName, [
                        'max_width' => 1280,
                        'max_height' => null,
                        'rotation' => $rotation,
                        'watermark' => $wm,
                        'watermark_pos' => 'center-center',
                        'watermark_x' => 5,
                        'watermark_y' => 5,
                        'quality' => 88,
                        'force_jpg' => true,
                    ]);

                    $newPhotosArray[] = $name;
                    $uploadedIndex++;
                } elseif ($isUpdate && $item['type'] === 'existing' && !empty($item['filename'])) {
                    $existingName = basename((string) $item['filename']);
                    if ($existingName !== '' && $existingName !== '[object Object]') {
                        $fullPath = $directoryPath . $existingName;
                        if (File::exists($fullPath) && ($rotation % 360 !== 0)) {
                            $newName = strtolower($property->code . '-' . time() . '-' . $position . '-' . Str::random(4) . '.jpg');
                            $newPath = $directoryPath . $newName;
                            try {
                                Image::make($fullPath)
                                    ->rotate(-$rotation)
                                    ->encode('jpg', 90)
                                    ->save($newPath);
                                File::delete($fullPath);
                                $newPhotosArray[] = $newName;
                            } catch (\Throwable $e) {
                                Log::warning('Error rotando foto existente: ' . $e->getMessage());
                                $newPhotosArray[] = $existingName;
                            }
                        } else {
                            $newPhotosArray[] = $existingName;
                        }
                    }
                }
            }

            // Limpiar del servidor las fotos existentes que el usuario quitó de la galería
            if ($isUpdate && !empty($oldPhotosArray)) {
                $photosToDelete = array_diff($oldPhotosArray, $newPhotosArray);
                foreach ($photosToDelete as $photoToDelete) {
                    $pathToDelete = $directoryPath . basename($photoToDelete);
                    if (File::exists($pathToDelete)) {
                        File::delete($pathToDelete);
                    }
                }
            }

            $property->photos = empty($newPhotosArray) ? null : array_values($newPhotosArray);
        } elseif (!empty($files)) {
            $photosArray = $isUpdate ? $property->photoList() : [];

            foreach ($files as $position => $photo) {
                $baseName = strtolower($property->code . '-' . time() . '-' . $position . '-' . Str::random(4));
                $name = \App\Support\ImageUploadHelper::moveAndProcess($photo, $directoryPath, $baseName, [
                    'max_width' => 1280,
                    'max_height' => null,
                    'watermark' => $wm,
                    'watermark_pos' => 'center-center',
                    'watermark_x' => 5,
                    'watermark_y' => 5,
                    'quality' => 88,
                    'force_jpg' => true,
                ]);

                $photosArray[] = $name;
            }

            $property->photos = empty($photosArray) ? null : array_values($photosArray);
        }
    }

    protected function processSecondaryMedia(Request $request, Property $property, bool $isUpdate): void
    {
        $code = $property->code;
        $wm = $this->watermarkPath();

        // --- Documento Principal ---
        if ($request->hasFile('main_document') && $request->file('main_document')->isValid()) {
            $doc = $request->file('main_document');
            $dir = public_path('properties/documents/' . $code . '/main/');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($isUpdate && !empty($property->main_document) && File::exists($dir . basename($property->main_document))) {
                File::delete($dir . basename($property->main_document));
            }
            $name = $code . '-' . time() . '.' . strtolower($doc->getClientOriginalExtension());
            $doc->move($dir, $name);
            $property->main_document = $name;
        }

        // --- Documentos Adicionales ---
        $this->syncMultiFileField($request, $property, 'documents', 'remove_documents', 'properties/documents/' . $code . '/others/', false, $isUpdate);

        // --- Plano Principal ---
        if ($request->hasFile('main_plan') && $request->file('main_plan')->isValid()) {
            $plan = $request->file('main_plan');
            $dir = public_path('properties/plans/' . $code . '/main/');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $oldPlan = ($isUpdate && !empty($property->main_plan)) ? basename($property->main_plan) : null;
            $baseName = strtolower($code . '-' . time() . '-' . Str::random(3));
            $name = \App\Support\ImageUploadHelper::moveAndProcess($plan, $dir, $baseName, [
                'max_width' => 1280,
                'max_height' => null,
                'watermark' => $wm,
                'watermark_pos' => 'bottom-right',
                'watermark_x' => 10,
                'watermark_y' => 10,
                'quality' => 88,
                'force_jpg' => true,
            ]);
            if ($oldPlan && $oldPlan !== $name && File::exists($dir . $oldPlan)) {
                @File::delete($dir . $oldPlan);
            }
            $property->main_plan = $name;
        }

        // --- Planos Adicionales ---
        $this->syncMultiFileField($request, $property, 'plans', 'remove_plans', 'properties/plans/' . $code . '/others/', true, $isUpdate);

        // --- Video Principal ---
        if ($request->hasFile('main_video') && $request->file('main_video')->isValid()) {
            $video = $request->file('main_video');
            $dir = public_path('properties/videos/' . $code . '/main/');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($isUpdate && !empty($property->main_video) && File::exists($dir . basename($property->main_video))) {
                File::delete($dir . basename($property->main_video));
            }
            $name = $code . '-' . time() . '.' . strtolower($video->getClientOriginalExtension());
            $video->move($dir, $name);
            $property->main_video = $name;
        }

        // --- Videos Adicionales ---
        $this->syncMultiFileField($request, $property, 'videos', 'remove_videos', 'properties/videos/' . $code . '/others/', false, $isUpdate);

        // --- Audio Principal ---
        if ($request->hasFile('main_audio') && $request->file('main_audio')->isValid()) {
            $audio = $request->file('main_audio');
            $dir = public_path('properties/audios/' . $code . '/main/');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($isUpdate && !empty($property->main_audio) && File::exists($dir . basename($property->main_audio))) {
                File::delete($dir . basename($property->main_audio));
            }
            $name = $code . '-' . time() . '.' . strtolower($audio->getClientOriginalExtension());
            $audio->move($dir, $name);
            $property->main_audio = $name;
        }

        // --- Audios Adicionales ---
        $this->syncMultiFileField($request, $property, 'audios', 'remove_audios', 'properties/audios/' . $code . '/others/', false, $isUpdate);
    }

    protected function syncMultiFileField(
        Request $request,
        Property $property,
        string $field,
        string $removeField,
        string $relativeDir,
        bool $isImagePlan,
        bool $isUpdate
    ): void {
        $dir = public_path($relativeDir);
        $currentList = $isUpdate ? $property->mediaList($field) : [];
        $changed = false;

        // 1. Eliminar archivos marcados para borrar
        $toRemove = (array) $request->input($removeField, []);
        if (!empty($toRemove) && !empty($currentList)) {
            $toRemoveClean = array_map('basename', array_filter($toRemove, 'is_string'));
            foreach ($toRemoveClean as $rm) {
                $path = $dir . $rm;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
            $currentList = array_values(array_diff($currentList, $toRemoveClean));
            $changed = true;
        }

        // 2. Subir archivos nuevos
        if ($request->hasFile($field)) {
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $uploads = $request->file($field);
            if (!is_array($uploads)) {
                $uploads = [$uploads];
            }

            $wm = $isImagePlan ? $this->watermarkPath() : null;
            $idx = count($currentList);

            foreach ($uploads as $file) {
                if (!($file instanceof \Illuminate\Http\UploadedFile) || !$file->isValid()) {
                    continue;
                }
                $idx++;
                if ($isImagePlan) {
                    $baseName = strtolower($property->code . '-' . time() . '-' . $idx . '-' . Str::random(3));
                    $name = \App\Support\ImageUploadHelper::moveAndProcess($file, $dir, $baseName, [
                        'max_width' => 1280,
                        'max_height' => null,
                        'watermark' => $wm,
                        'watermark_pos' => 'bottom-right',
                        'watermark_x' => 10,
                        'watermark_y' => 10,
                        'quality' => 88,
                        'force_jpg' => true,
                    ]);
                } else {
                    $ext = strtolower($file->getClientOriginalExtension());
                    $name = strtolower($property->code . '-' . time() . '-' . $idx . '-' . Str::random(3) . '.' . $ext);
                    $file->move($dir, $name);
                }

                $currentList[] = $name;
                $changed = true;
            }
        }

        if ($changed) {
            $property->{$field} = empty($currentList) ? null : implode(',', $currentList);
        }
    }

    protected function generateCodes(Property $property): void
    {
        $safeCode = preg_replace('/[^A-Za-z0-9\-_]/', '', (string) $property->code) ?: ('prop-' . $property->id);

        // Código de barras Code 128 nítido 1:1 con zona silenciosa blanca y etiqueta legible
        try {
            \App\Support\BarcodeService::generateForProperty($property, false);
        } catch (\Throwable $e) {
            Log::warning('Error generando código de barras: ' . $e->getMessage(), ['property_code' => $property->code]);
        }

        // Código QR apuntando a la ruta pública del inmueble (PNG si existe Imagick, o SVG vectorial limpio)
        try {
            $qrcodeUrl = route('frontoffice.detalle-de-inmueble.show', $property);
            $qrSaved = \App\Support\BarcodeService::saveQrFile(
                $qrcodeUrl,
                'properties/codes/qrcodes',
                'qr-' . $safeCode,
                240
            );
            if ($qrSaved) {
                $property->qrcode = $qrSaved;
            }
        } catch (\Throwable $e) {
            Log::warning('Error generando código QR: ' . $e->getMessage(), ['property_code' => $property->code]);
        }
    }

    protected function sendSafeLifecycleMail(string $action, Property $property, ?User $actor = null): void
    {
        try {
            $adminEmail = $this->adminNotificationEmail();
            $mail = Mail::to($adminEmail);

            $agentEmail = optional($property->agent)->email;
            if ($agentEmail && filter_var($agentEmail, FILTER_VALIDATE_EMAIL) && strtolower($agentEmail) !== strtolower($adminEmail)) {
                $mail->cc($agentEmail);
            }

            if ($action === 'deleted') {
                $mail->send(new AlertaInmuebleEliminado($property, $actor));
            } elseif ($action === 'restored') {
                $mail->send(new AlertaInmuebleRestaurado($property, $actor));
            }
        } catch (\Throwable $e) {
            Log::warning("Error enviando correo de inmueble ({$action}): " . $e->getMessage(), [
                'property_id' => $property->id,
                'code' => $property->code,
            ]);
        }
    }

    /**
     * Registra una notificación interna discreta en el panel (sin interrumpir el inicio de sesión)
     * para administradores y el agente asignado en eventos clave del inmueble.
     */
    protected function notifyInApp(string $action, Property $property, ?User $actor = null): void
    {
        try {
            if (!SystemNotification::tablesReady()) {
                return;
            }

            $actorName = $actor ? ($actor->fullname ?: $actor->name) : 'Sistema';
            $metaMap = [
                'created' => [
                    'title' => 'Nuevo inmueble registrado (Código ' . $property->code . ')',
                    'message' => "{$actorName} registró el inmueble \"{$property->title}\" (Código {$property->code}).",
                    'type' => 'success',
                    'priority' => 'normal',
                    'icon' => 'home',
                ],
                'deleted' => [
                    'title' => 'Inmueble enviado a papelera (Código ' . $property->code . ')',
                    'message' => "{$actorName} eliminó el inmueble \"{$property->title}\" (Código {$property->code}). Puede restaurarse desde el módulo de Inmuebles.",
                    'type' => 'warning',
                    'priority' => 'high',
                    'icon' => 'delete',
                ],
                'restored' => [
                    'title' => 'Inmueble restaurado (Código ' . $property->code . ')',
                    'message' => "{$actorName} restauró el inmueble \"{$property->title}\" (Código {$property->code}) y volvió a estado activo.",
                    'type' => 'info',
                    'priority' => 'normal',
                    'icon' => 'restore',
                ],
            ];

            if (!isset($metaMap[$action])) {
                return;
            }

            $meta = $metaMap[$action];

            // Destinatarios: administradores + agente asignado
            $adminRole = Role::where('slug', config('app.administrador_role'))->first();
            $recipientIds = [];
            if ($adminRole) {
                $recipientIds = User::whereHas('roles', function ($q) use ($adminRole) {
                    $q->where('roles.id', $adminRole->id);
                })->pluck('id')->toArray();
            }
            if (!empty($property->agent_id)) {
                $recipientIds[] = (int) $property->agent_id;
            }
            $recipientIds = array_values(array_unique(array_filter(array_map('intval', $recipientIds))));

            if (empty($recipientIds)) {
                return;
            }

            $notification = SystemNotification::create([
                'title' => $meta['title'],
                'message' => $meta['message'],
                'type' => $meta['type'],
                'priority' => $meta['priority'],
                'icon' => $meta['icon'],
                'action_label' => 'Ver inmueble',
                'action_url' => route('backoffice.property.show', $property),
                'target_type' => 'users',
                'target_role_ids' => null,
                'show_on_dashboard' => true,
                'show_on_login_modal' => false,
                'require_read_confirmation' => false,
                'active' => 'Si',
                'created_by' => $actor ? $actor->id : null,
            ]);

            $notification->syncRecipients([], $recipientIds);
        } catch (\Throwable $e) {
            Log::warning("No se pudo crear notificación interna de inmueble ({$action}): " . $e->getMessage());
        }
    }
}
