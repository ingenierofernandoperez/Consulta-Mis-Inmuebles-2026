<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\City;
use App\Models\Entity;
use App\Models\ExternalAttribute;
use App\Models\IndustryAttribute;
use App\Models\InternalAttribute;
use App\Models\Property;
use App\Models\Service;
use App\Models\State;
use App\Models\TypeEntity;
use App\Services\ColombiaEntitiesCatalogService;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CatalogFlipbookController extends Controller
{
    private function getAgency()
    {
        return Agency::where('active', 'Si')->orWhere('id', 1)->first();
    }

    private function propertyCardRelations(): array
    {
        return [
            'status',
            'category',
            'condition',
            'zone',
            'stratum',
            'country',
            'state',
            'city',
            'neighborhood',
            'neighborhoodByCode',
            'complex',
            'type_complex',
            'type_area',
            'currency',
            'agent',
        ];
    }

    private function makeQrSvg(string $url, int $size = 130): string
    {
        try {
            $raw = (string) QrCode::size($size)->margin(1)->generate($url);
            return (string) preg_replace('/<\?xml.*?\?>\s*/', '', $raw);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Catálogo Flipbook 3D: Inmuebles en Arriendo
     */
    public function arriendos()
    {
        $cmi = $this->getAgency();
        $properties = Property::with($this->propertyCardRelations())
            ->where('active', 'Si')
            ->forRental()
            ->orderBy('featured', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get();

        $catalogUrl = route('frontoffice.catalogo.arriendos');

        return view('theme.frontoffice.pages.catalogos.inmuebles', [
            'mode' => 'rental',
            'cmi' => $cmi,
            'properties' => $properties,
            'catalogTitle' => 'Catálogo de Inmuebles en Arriendo',
            'catalogShortTitle' => 'Catálogo de Arriendos',
            'catalogBadge' => 'CATÁLOGO OFICIAL · ARRIENDOS',
            'catalogLead' => 'Explora nuestra selección actualizada de casas, apartamentos, locales comerciales, oficinas y fincas verificadas en arriendo en Ibagué, el Tolima y Colombia.',
            'webListUrl' => route('frontoffice.index.inmuebles-en-arriendo'),
            'webListLabel' => 'Ver Arriendos en Web',
            'otherCatalogUrl' => route('frontoffice.catalogo.ventas'),
            'otherCatalogLabel' => 'Catálogo de Ventas 3D',
            'catalogUrl' => $catalogUrl,
            'qrSvg' => $this->makeQrSvg($catalogUrl, 130),
        ]);
    }

    /**
     * Catálogo Flipbook 3D: Inmuebles en Venta
     */
    public function ventas()
    {
        $cmi = $this->getAgency();
        $properties = Property::with($this->propertyCardRelations())
            ->where('active', 'Si')
            ->forSale()
            ->orderBy('featured', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get();

        $catalogUrl = route('frontoffice.catalogo.ventas');

        return view('theme.frontoffice.pages.catalogos.inmuebles', [
            'mode' => 'sale',
            'cmi' => $cmi,
            'properties' => $properties,
            'catalogTitle' => 'Catálogo de Inmuebles en Venta',
            'catalogShortTitle' => 'Catálogo de Ventas',
            'catalogBadge' => 'CATÁLOGO OFICIAL · VENTAS',
            'catalogLead' => 'Descubre oportunidades inmobiliarias exclusivas en venta: casas, apartamentos, lotes, fincas y locales con acompañamiento jurídico, comercial y avalúos certificados.',
            'webListUrl' => route('frontoffice.index.inmuebles-en-venta'),
            'webListLabel' => 'Ver Ventas en Web',
            'otherCatalogUrl' => route('frontoffice.catalogo.arriendos'),
            'otherCatalogLabel' => 'Catálogo de Arriendos 3D',
            'catalogUrl' => $catalogUrl,
            'qrSvg' => $this->makeQrSvg($catalogUrl, 130),
        ]);
    }

    /**
     * Revista / Brochure Flipbook 3D Completo de un Inmueble Individual
     */
    public function inmueble($identifier)
    {
        $cmi = $this->getAgency();

        $inmueble = Property::with($this->propertyCardRelations())
            ->where(function ($q) use ($identifier) {
                $q->where('slug', $identifier)
                  ->orWhere('code', $identifier);
                if (is_numeric($identifier)) {
                    $q->orWhere('id', (int) $identifier);
                }
            })
            ->firstOrFail();

        $selInternalIds = array_values(array_filter(array_map('intval', is_array($inmueble->internal_attributes) ? $inmueble->internal_attributes : [])));
        $selExternalIds = array_values(array_filter(array_map('intval', is_array($inmueble->external_attributes) ? $inmueble->external_attributes : [])));
        $selIndustryIds = array_values(array_filter(array_map('intval', is_array($inmueble->industry_attributes) ? $inmueble->industry_attributes : [])));
        $selEntityIds = array_values(array_filter(array_map('intval', is_array($inmueble->entities) ? $inmueble->entities : [])));

        $matchedInternal = !empty($selInternalIds)
            ? InternalAttribute::whereIn('id', $selInternalIds)->orderBy('name', 'ASC')->get()
            : collect();
        $matchedExternal = !empty($selExternalIds)
            ? ExternalAttribute::whereIn('id', $selExternalIds)->orderBy('name', 'ASC')->get()
            : collect();
        $matchedIndustry = !empty($selIndustryIds)
            ? IndustryAttribute::whereIn('id', $selIndustryIds)->orderBy('name', 'ASC')->get()
            : collect();

        $propLat = is_numeric($inmueble->latitude) ? (float) $inmueble->latitude : null;
        $propLng = is_numeric($inmueble->longitude) ? (float) $inmueble->longitude : null;
        $matchedEntities = !empty($selEntityIds)
            ? Entity::with('type_entity')->whereIn('id', $selEntityIds)->get()->map(function ($e) use ($propLat, $propLng) {
                $distKm = null;
                if ($propLat !== null && $propLng !== null && is_numeric($e->latitude) && is_numeric($e->longitude)) {
                    $eLat = (float) $e->latitude;
                    $eLng = (float) $e->longitude;
                    $dLat = deg2rad($eLat - $propLat);
                    $dLng = deg2rad($eLng - $propLng);
                    $a = sin($dLat / 2) ** 2 + cos(deg2rad($propLat)) * cos(deg2rad($eLat)) * sin($dLng / 2) ** 2;
                    $distKm = 6371.0 * (2 * atan2(sqrt($a), sqrt(max(0, 1 - $a))));
                }
                $e->_distance_km = $distKm;
                return $e;
            })->sortBy(function ($e) {
                return $e->_distance_km !== null ? $e->_distance_km : 999999;
            })->values()
            : collect();

        $brochureUrl = route('frontoffice.catalogo.inmueble', $inmueble->slug ?: $inmueble->id);
        $webDetailUrl = url('detalle-de-inmueble', $inmueble);

        return view('theme.frontoffice.pages.catalogos.inmueble-detalle', [
            'cmi' => $cmi,
            'inmueble' => $inmueble,
            'matchedInternal' => $matchedInternal,
            'matchedExternal' => $matchedExternal,
            'matchedIndustry' => $matchedIndustry,
            'matchedEntities' => $matchedEntities,
            'brochureUrl' => $brochureUrl,
            'webDetailUrl' => $webDetailUrl,
            'qrSvg' => $this->makeQrSvg($brochureUrl, 136),
        ]);
    }

    /**
     * Catálogo Flipbook 3D: Portafolio Completo de Servicios
     */
    public function servicios()
    {
        Service::ensureSchemaReady();
        $cmi = $this->getAgency();
        $services = Service::with(['type_service', 'type_period'])
            ->where('active', 'Si')
            ->orderBy('name', 'ASC')
            ->get();

        $catalogUrl = route('frontoffice.catalogo.servicios');

        return view('theme.frontoffice.pages.catalogos.servicios', [
            'cmi' => $cmi,
            'services' => $services,
            'catalogUrl' => $catalogUrl,
            'qrSvg' => $this->makeQrSvg($catalogUrl, 130),
        ]);
    }

    /**
     * Brochure Flipbook 3D Completo de un Servicio Individual
     */
    public function servicio($identifier)
    {
        Service::ensureSchemaReady();
        $cmi = $this->getAgency();

        $servicio = Service::with(['type_service', 'type_period'])
            ->where(function ($q) use ($identifier) {
                $q->where('slug', $identifier);
                if (is_numeric($identifier)) {
                    $q->orWhere('id', (int) $identifier);
                }
            })
            ->firstOrFail();

        $relatedServices = Service::with(['type_service', 'type_period'])
            ->where('active', 'Si')
            ->where('id', '!=', $servicio->id)
            ->orderBy('name', 'ASC')
            ->take(6)
            ->get();

        $brochureUrl = route('frontoffice.catalogo.servicio', $servicio->slug ?: $servicio->id);
        $webDetailUrl = url('detalle-de-servicio', $servicio);

        return view('theme.frontoffice.pages.catalogos.servicio-detalle', [
            'cmi' => $cmi,
            'servicio' => $servicio,
            'relatedServices' => $relatedServices,
            'brochureUrl' => $brochureUrl,
            'webDetailUrl' => $webDetailUrl,
            'qrSvg' => $this->makeQrSvg($brochureUrl, 136),
        ]);
    }

    /**
     * Catálogo Flipbook 3D: Directorio Nacional de Entidades Inmobiliarias de Colombia
     */
    public function entidades(Request $request)
    {
        $catalogService = new ColombiaEntitiesCatalogService();
        $catalogService->ensureCatalogBootstrapped();

        $cmi = $this->getAgency();

        $selectedStateCode = trim((string) $request->query('departamento', ''));
        $selectedCategoryId = $request->query('categoria') ? (int) $request->query('categoria') : null;

        $query = Entity::query()
            ->with(['type_entity', 'state', 'city'])
            ->visibleInFrontend();

        if ($selectedStateCode !== '') {
            $query->where('entities.state_code', $selectedStateCode);
        }
        if ($selectedCategoryId) {
            $query->where('entities.type_entity_id', $selectedCategoryId);
        }

        $entities = $query
            ->orderByRaw("CASE WHEN entities.city_code IN (SELECT city_code FROM cities WHERE LOWER(city_name) LIKE '%ibag%') THEN 0 ELSE 1 END")
            ->orderBy('entities.name', 'ASC')
            ->get();

        // Ordenar categorías: Notarías, Curadurías, ORIP, Casas de Justicia, Catastro, Lonjas, Cámaras, Servicios Públicos, Nacionales, Alcaldías, luego resto
        $priorityOrder = [
            'notar' => 1,
            'curad' => 2,
            'registr' => 3,
            'orip' => 3,
            'justic' => 4,
            'catastr' => 5,
            'lonja' => 6,
            'cámara' => 7,
            'camara' => 7,
            'servicio' => 8,
            'nacional' => 9,
            'alcald' => 10,
        ];

        $grouped = $entities->groupBy(function (Entity $e) {
            return $e->type_entity_id ?: 0;
        })->map(function ($group) use ($priorityOrder) {
            $type = $group->first()->type_entity;
            $name = $type ? $type->name : 'Otras Entidades';
            $low = mb_strtolower($name, 'UTF-8');
            $weight = 50;
            foreach ($priorityOrder as $needle => $w) {
                if (str_contains($low, $needle)) {
                    $weight = $w;
                    break;
                }
            }
            return [
                'type' => $type,
                'name' => $name,
                'color' => ($type && $type->color) ? $type->color : '#15803d',
                'fa' => $type ? $type->resolvedFontAwesomeIcon() : 'fa-building',
                'description' => $type ? trim((string) $type->description) : '',
                'weight' => $weight,
                'entities' => $group->values(),
            ];
        })->sortBy(function ($g) {
            return sprintf('%03d_%s', $g['weight'], $g['name']);
        })->values();

        $selectedStateObj = $selectedStateCode !== ''
            ? State::where('state_code', $selectedStateCode)->first()
            : null;
        $selectedCategoryObj = $selectedCategoryId
            ? TypeEntity::find($selectedCategoryId)
            : null;

        // Opciones rápidas de filtro (Tolima + Departamentos con entidades publicadas)
        $availableStateCodes = Entity::visibleInFrontend()->whereNotNull('state_code')->distinct()->pluck('state_code');
        $availableStates = State::whereIn('state_code', $availableStateCodes)
            ->orderBy('state_name', 'ASC')
            ->get(['state_code', 'state_name']);

        $tolimaState = $availableStates->first(function ($s) {
            return stripos((string) $s->state_name, 'tolima') !== false;
        });

        $catalogUrl = route('frontoffice.catalogo.entidades', array_filter([
            'departamento' => $selectedStateCode ?: null,
            'categoria' => $selectedCategoryId ?: null,
        ]));

        return view('theme.frontoffice.pages.catalogos.entidades', [
            'cmi' => $cmi,
            'entities' => $entities,
            'groupedCategories' => $grouped,
            'availableStates' => $availableStates,
            'tolimaState' => $tolimaState,
            'selectedState' => $selectedStateObj,
            'selectedCategory' => $selectedCategoryObj,
            'totalEntities' => $entities->count(),
            'totalCategories' => $grouped->count(),
            'totalStates' => $entities->pluck('state_code')->filter()->unique()->count(),
            'totalCities' => $entities->pluck('city_code')->filter()->unique()->count(),
            'catalogUrl' => $catalogUrl,
            'qrSvg' => $this->makeQrSvg($catalogUrl, 132),
        ]);
    }
}
