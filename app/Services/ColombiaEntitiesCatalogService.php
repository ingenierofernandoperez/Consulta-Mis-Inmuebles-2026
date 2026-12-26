<?php

namespace App\Services;

use App\Models\City;
use App\Models\Country;
use App\Models\Entity;
use App\Models\State;
use App\Models\TypeEntity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Catálogo institucional inmobiliario y de entorno urbano de Colombia (actualizado 2025-2026).
 *
 * - Crea y clasifica categorías (`type_entities`) con bandera `show_in_frontend` e `is_real_estate`.
 * - Enriquece los registros ya existentes en `entities` sin sobreescribir datos editados manualmente.
 * - Siembra Notarías, Curadurías Urbanas, ORIP, Casas de Justicia, Catastro/IGAC, Lonjas/Avaluadores,
 *   Cámaras de Comercio, Servicios Públicos, Alcaldías/Predial, Entidades Nacionales de Control y
 *   más de 100 entidades de entorno (Supermercados, Droguerías, Clínicas, Bombas de Gasolina,
 *   Centros Comerciales, Bancos, Universidades, Colegios, Parques, Aeropuertos/Terminales, Policía/CAI y Gimnasios).
 */
class ColombiaEntitiesCatalogService
{
    /** @var array<string, array{state_code:string,state_name:string}> */
    protected $statesByNorm = [];

    /** @var array<string, array<int, array{city_code:string,city_name:string,state_code:string}>> */
    protected $citiesByNorm = [];

    /** @var array<string, array{city_code:string,city_name:string,state_code:string}> */
    protected $firstCityByState = [];

    /** @var string */
    protected $colombiaCode = 'COL';

    /** @var array<string, TypeEntity> */
    protected $typesByKey = [];

    /** @var array<string, Entity> */
    protected $existingByNormKey = [];

    /** @var array<string, Entity> */
    protected $existingByNormName = [];

    /**
     * Ejecuta el bootstrap automático una única vez si aún no está poblado el catálogo inmobiliario.
     */
    public function ensureCatalogBootstrapped(): void
    {
        try {
            TypeEntity::ensureSchemaReady();
            Entity::ensureSchemaReady();

            if (!Schema::hasTable('entities') || !Schema::hasTable('type_entities')) {
                return;
            }

            $hasCoreNotaria = Entity::where('name', 'LIKE', '%Notaría Primera de Ibagué%')
                ->whereNotNull('representative_name')
                ->exists();
            $hasNearby = TypeEntity::where('name', 'LIKE', '%Estaciones de Servicio%')->exists();
            $visibleTypesCount = TypeEntity::where('show_in_frontend', 'Si')->count();

            if (!$hasCoreNotaria || !$hasNearby || $visibleTypesCount < 5) {
                $this->seedAll();
            }
        } catch (\Throwable $e) {
            Log::error('ColombiaEntitiesCatalogService::ensureCatalogBootstrapped error: ' . $e->getMessage());
        }
    }

    /**
     * Sincroniza categorías, enriquece entidades existentes y siembra todo el catálogo de Colombia.
     *
     * @return array<string, int>
     */
    public function seedAll(): array
    {
        TypeEntity::ensureSchemaReady();
        Entity::ensureSchemaReady();

        $stats = [
            'categories_created' => 0,
            'categories_updated' => 0,
            'entities_created' => 0,
            'entities_enriched' => 0,
            'existing_normalized' => 0,
        ];

        $this->loadGeoCache();
        $this->syncCategories($stats);
        $this->loadExistingEntitiesCache();

        $catalog = array_merge(
            $this->realEstateNationalAndIbagueCatalog(),
            $this->realEstateRegionalCitiesCatalog(),
            $this->nearbyEntornoCatalog()
        );

        foreach ($catalog as $item) {
            $this->upsertEntityItem($item, $stats);
        }

        $this->normalizeRemainingExistingEntities($stats);

        return $stats;
    }

    protected function normalize(?string $value): string
    {
        $str = trim((string) $value);
        if ($str === '') {
            return '';
        }
        $str = mb_strtolower($str, 'UTF-8');
        $str = Str::ascii($str);
        $str = preg_replace('/[^a-z0-9]+/', ' ', $str);
        return trim((string) $str);
    }

    protected function loadGeoCache(): void
    {
        try {
            $col = Country::where('country_code', 'COL')
                ->orWhereRaw('LOWER(country_name) LIKE ?', ['%colombia%'])
                ->first();
            if ($col && !empty($col->country_code)) {
                $this->colombiaCode = (string) $col->country_code;
            }
        } catch (\Throwable $e) {
        }

        $states = State::where('country_code', $this->colombiaCode)->get();
        if ($states->isEmpty()) {
            $states = State::all();
        }
        foreach ($states as $st) {
            $norm = $this->normalize($st->state_name);
            if ($norm !== '') {
                $entry = [
                    'state_code' => (string) $st->state_code,
                    'state_name' => (string) $st->state_name,
                ];
                $this->statesByNorm[$norm] = $entry;
                // Aliases comunes de DANE Colombia
                if (str_contains($norm, 'bogota')) {
                    $this->statesByNorm['bogota'] = $entry;
                    $this->statesByNorm['bogota d c'] = $entry;
                    $this->statesByNorm['bogota dc'] = $entry;
                    $this->statesByNorm['distrito capital'] = $entry;
                }
                if (str_contains($norm, 'valle')) {
                    $this->statesByNorm['valle del cauca'] = $entry;
                    $this->statesByNorm['valle'] = $entry;
                }
                if (str_contains($norm, 'norte de santander')) {
                    $this->statesByNorm['norte de santander'] = $entry;
                }
                if (str_contains($norm, 'san andres')) {
                    $this->statesByNorm['san andres'] = $entry;
                }
            }
        }

        $cities = City::all();
        foreach ($cities as $ct) {
            $norm = $this->normalize($ct->city_name);
            $sc = (string) $ct->state_code;
            $entry = [
                'city_code' => (string) $ct->city_code,
                'city_name' => (string) $ct->city_name,
                'state_code' => $sc,
            ];
            if (!isset($this->firstCityByState[$sc])) {
                $this->firstCityByState[$sc] = $entry;
            }
            if ($norm !== '') {
                $this->citiesByNorm[$norm][] = $entry;
                if (str_contains($norm, 'bogota')) {
                    $this->citiesByNorm['bogota'][] = $entry;
                    $this->citiesByNorm['bogota d c'][] = $entry;
                }
                if (str_contains($norm, 'cartagena')) {
                    $this->citiesByNorm['cartagena'][] = $entry;
                }
                if (str_contains($norm, 'cucuta')) {
                    $this->citiesByNorm['cucuta'][] = $entry;
                }
                if (str_contains($norm, 'pasto')) {
                    $this->citiesByNorm['pasto'][] = $entry;
                }
                if ($norm === 'espinal' || $norm === 'el espinal') {
                    $this->citiesByNorm['espinal'][] = $entry;
                    $this->citiesByNorm['el espinal'][] = $entry;
                }
                if (str_contains($norm, 'santa marta')) {
                    $this->citiesByNorm['santa marta'][] = $entry;
                }
            }
        }
    }

    /**
     * Resuelve `country_code`, `state_code` y `city_code` reales en MySQL a partir de nombres en español.
     *
     * @return array{country_code:string,state_code:?string,city_code:?string}
     */
    protected function resolveLocation(string $stateName, string $cityName): array
    {
        $stateNorm = $this->normalize($stateName);
        $cityNorm = $this->normalize($cityName);

        $stateCode = null;
        if (isset($this->statesByNorm[$stateNorm])) {
            $stateCode = $this->statesByNorm[$stateNorm]['state_code'];
        } else {
            foreach ($this->statesByNorm as $k => $st) {
                if ($stateNorm !== '' && (str_contains($k, $stateNorm) || str_contains($stateNorm, $k))) {
                    $stateCode = $st['state_code'];
                    break;
                }
            }
        }

        $cityCode = null;
        $candidates = $this->citiesByNorm[$cityNorm] ?? [];
        if (empty($candidates) && $cityNorm !== '') {
            foreach ($this->citiesByNorm as $k => $list) {
                if (str_contains($k, $cityNorm) || str_contains($cityNorm, $k)) {
                    $candidates = array_merge($candidates, $list);
                }
            }
        }

        if (!empty($candidates)) {
            // Priorizar coincidencia exacta con el departamento resuelto
            if ($stateCode !== null) {
                foreach ($candidates as $c) {
                    if ($c['state_code'] === $stateCode) {
                        $cityCode = $c['city_code'];
                        break;
                    }
                }
            }
            if ($cityCode === null) {
                $cityCode = $candidates[0]['city_code'];
                if ($stateCode === null) {
                    $stateCode = $candidates[0]['state_code'];
                }
            }
        }

        // Caso especial: Bogotá en tablas donde figura bajo Cundinamarca
        if ($cityCode === null && str_contains($cityNorm, 'bogota') && isset($this->citiesByNorm['bogota'][0])) {
            $cityCode = $this->citiesByNorm['bogota'][0]['city_code'];
            $stateCode = $this->citiesByNorm['bogota'][0]['state_code'];
        }

        if ($cityCode === null && $stateCode !== null && isset($this->firstCityByState[$stateCode])) {
            $cityCode = $this->firstCityByState[$stateCode]['city_code'];
        }

        return [
            'country_code' => $this->colombiaCode,
            'state_code' => $stateCode,
            'city_code' => $cityCode,
        ];
    }

    /**
     * Definición de las 22 categorías institucionales inmobiliarias y de entorno urbano.
     *
     * @return array<string, array<string, mixed>>
     */
    public function categoryDefinitions(): array
    {
        return [
            // === 10 CATEGORÍAS DE GESTIÓN INMOBILIARIA (VISIBLES EN FRONTEND POR DEFECTO) ===
            'notarias' => [
                'name' => 'Notarías',
                'prefix' => 'NOT',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'gavel',
                'color' => '#15803d',
                'aliases' => ['notaria', 'notarias', 'notaria publica'],
                'description' => 'Despachos notariales encargados de escrituración pública, compraventas, hipotecas, sucesiones, reglamentos de propiedad horizontal y autenticación en Colombia.',
            ],
            'curadurias' => [
                'name' => 'Curadurías Urbanas',
                'prefix' => 'CUR',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'architecture',
                'color' => '#0369a1',
                'aliases' => ['curaduria', 'curadurias', 'curaduria urbana', 'curadurias urbanas'],
                'description' => 'Curadores urbanos autorizados para expedir licencias de construcción, urbanización, subdivisión, parcelación, reconocimiento de edificaciones y vistos buenos de propiedad horizontal.',
            ],
            'orip' => [
                'name' => 'Oficinas de Registro (ORIP)',
                'prefix' => 'ORIP',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'assignment_turned_in',
                'color' => '#9a3412',
                'aliases' => ['orip', 'registro de instrumentos publicos', 'oficina de registro', 'instrumentos publicos'],
                'description' => 'Oficinas de Registro de Instrumentos Públicos de la SNR para inscripción de escrituras, certificados de tradición y libertad, folios de matrícula inmobiliaria y gravámenes.',
            ],
            'casas_justicia' => [
                'name' => 'Casas de Justicia y Conciliación',
                'prefix' => 'CJUS',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'balance',
                'color' => '#6d28d9',
                'aliases' => ['casa de justicia', 'casas de justicia', 'centro de conciliacion', 'conciliacion'],
                'description' => 'Centros multiagencia de orientación jurídica, conciliación en equidad y en derecho para resolución pacífica de conflictos de arrendamiento, propiedad horizontal y vecindad.',
            ],
            'catastro' => [
                'name' => 'Catastro, IGAC y Planeación',
                'prefix' => 'CAT',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'map',
                'color' => '#0f766e',
                'aliases' => ['catastro', 'igac', 'planeacion', 'secretaria de planeacion'],
                'description' => 'Gestores catastrales, direcciones territoriales del IGAC y secretarías de planeación para certificados catastrales, avalúo catastral, estrato socioeconómico, uso de suelo y normas POT.',
            ],
            'lonjas' => [
                'name' => 'Lonjas y Avaluadores',
                'prefix' => 'LONJ',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'verified',
                'color' => '#b45309',
                'aliases' => ['lonja', 'lonjas', 'avaluadores', 'propiedad raiz', 'raa'],
                'description' => 'Lonjas de Propiedad Raíz, federaciones gremiales y entidades autorreguladoras del Registro Abierto de Avaluadores (R.A.A.) bajo la Ley 1673 de 2013.',
            ],
            'camaras_comercio' => [
                'name' => 'Cámaras de Comercio y Gremios',
                'prefix' => 'CCOM',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'business',
                'color' => '#1d4ed8',
                'aliases' => ['camara de comercio', 'camaras de comercio', 'gremio', 'camacol'],
                'description' => 'Cámaras de comercio y gremios constructores para matrícula mercantil, certificados de existencia, arbitraje, conciliación comercial y apoyo al sector edificador.',
            ],
            'servicios_publicos' => [
                'name' => 'Empresas de Servicios Públicos',
                'prefix' => 'ESP',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'water_drop',
                'color' => '#0284c7',
                'aliases' => ['servicios publicos', 'acueducto', 'energia', 'gas natural', 'aseo'],
                'description' => 'Empresas de acueducto, energía, gas natural y aseo indispensables para trámites de paz y salvo, cambio de suscriptor, disponibilidad de servicios y entrega de inmuebles.',
            ],
            'entidades_nacionales' => [
                'name' => 'Entidades Nacionales de Control Inmobiliario',
                'prefix' => 'ENAC',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'account_balance',
                'color' => '#14532d',
                'aliases' => ['supernotariado', 'ministerio de vivienda', 'entidad nacional', 'entidad gubernamental'],
                'description' => 'Organismos nacionales rectores de vivienda, registro, notariado, vigilancia inmobiliaria y financiación habitacional en Colombia.',
            ],
            'alcaldias_hacienda' => [
                'name' => 'Alcaldías, Hacienda y Predial',
                'prefix' => 'ALC',
                'is_real_estate' => 'Si',
                'show_in_frontend' => 'Si',
                'icon' => 'location_city',
                'color' => '#4338ca',
                'aliases' => ['alcaldia', 'hacienda', 'predial', 'impuesto predial', 'cam'],
                'description' => 'Administraciones municipales y secretarías de hacienda para liquidación y paz y salvo de Impuesto Predial Unificado, valorización y registro de propiedad horizontal.',
            ],

            // === 12 CATEGORÍAS DE ENTORNO URBANO / CERCANÍA A INMUEBLES ===
            'supermercados' => [
                'name' => 'Supermercados e Hipermercados',
                'prefix' => 'SUP',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'shopping_cart',
                'color' => '#ea580c',
                'aliases' => ['supermercado', 'supermercados', 'hipermercado', 'tienda', 'mercado'],
                'description' => 'Cadenas de supermercados, hipermercados y tiendas de conveniencia cercanas a los inmuebles.',
            ],
            'droguerias' => [
                'name' => 'Droguerías y Farmacias',
                'prefix' => 'DRO',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'local_pharmacy',
                'color' => '#0d9488',
                'aliases' => ['drogueria', 'droguerias', 'farmacia', 'farmacias'],
                'description' => 'Droguerías, farmacias 24 horas y puntos dispensadores de medicamentos en el entorno.',
            ],
            'clinicas' => [
                'name' => 'Clínicas y Hospitales',
                'prefix' => 'CLI',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'local_hospital',
                'color' => '#dc2626',
                'aliases' => ['clinica', 'clinicas', 'hospital', 'hospitales', 'salud', 'ips', 'centro medico'],
                'description' => 'Instituciones prestadoras de salud, clínicas de alta complejidad, hospitales y centros de urgencias.',
            ],
            'gasolineras' => [
                'name' => 'Estaciones de Servicio y Bombas de Gasolina',
                'prefix' => 'EDS',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'local_gas_station',
                'color' => '#d97706',
                'aliases' => ['bomba de gasolina', 'bombas de gasolina', 'gasolinera', 'estacion de servicio', 'estaciones de servicio', 'eds'],
                'description' => 'Estaciones de servicio (EDS), bombas de gasolina, GNV y puntos de carga vehicular.',
            ],
            'centros_comerciales' => [
                'name' => 'Centros Comerciales',
                'prefix' => 'CC',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'storefront',
                'color' => '#9333ea',
                'aliases' => ['centro comercial', 'centros comerciales', 'mall', 'plaza comercial'],
                'description' => 'Centros comerciales, plazas de entretenimiento, gastronomía y zonas comerciales estratégicas.',
            ],
            'bancos' => [
                'name' => 'Bancos y Entidades Financieras',
                'prefix' => 'BAN',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'savings',
                'color' => '#166534',
                'aliases' => ['banco', 'bancos', 'entidad financiera', 'cajero'],
                'description' => 'Sucursales bancarias, oficinas de crédito hipotecario, leasing habitacional y cajeros automáticos.',
            ],
            'universidades' => [
                'name' => 'Universidades y Educación Superior',
                'prefix' => 'UNI',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'school',
                'color' => '#2563eb',
                'aliases' => ['universidad', 'universidades', 'educacion superior', 'sena'],
                'description' => 'Campus universitarios, instituciones tecnológicas y centros de formación superior.',
            ],
            'colegios' => [
                'name' => 'Colegios e Instituciones Educativas',
                'prefix' => 'COL',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'menu_book',
                'color' => '#0891b2',
                'aliases' => ['colegio', 'colegios', 'escuela', 'jardin infantil', 'institucion educativa'],
                'description' => 'Colegios bilingües, instituciones educativas públicas y privadas y jardines infantiles.',
            ],
            'parques' => [
                'name' => 'Parques y Zonas Recreativas',
                'prefix' => 'PAR',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'park',
                'color' => '#16a34a',
                'aliases' => ['parque', 'parques', 'zona verde', 'jardin botanico'],
                'description' => 'Parques urbanos, escenarios deportivos, senderos ecológicos y zonas de recreación familiar.',
            ],
            'transporte' => [
                'name' => 'Terminales y Aeropuertos',
                'prefix' => 'TRA',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'flight_takeoff',
                'color' => '#475569',
                'aliases' => ['aeropuerto', 'terminal', 'transporte', 'estacion'],
                'description' => 'Aeropuertos nacionales e internacionales, terminales de transporte terrestre y nodos de movilidad.',
            ],
            'seguridad' => [
                'name' => 'Estaciones de Policía y CAI',
                'prefix' => 'POL',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'local_police',
                'color' => '#1e3a8a',
                'aliases' => ['policia', 'cai', 'estacion de policia', 'bomberos', 'seguridad'],
                'description' => 'Comandos de Atención Inmediata (CAI), estaciones de policía y organismos de seguridad ciudadana.',
            ],
            'gimnasios' => [
                'name' => 'Gimnasios y Centros Deportivos',
                'prefix' => 'GIM',
                'is_real_estate' => 'No',
                'show_in_frontend' => 'No',
                'icon' => 'fitness_center',
                'color' => '#db2777',
                'aliases' => ['gimnasio', 'gimnasios', 'club deportivo', 'estadio'],
                'description' => 'Gimnasios, clubes deportivos y centros de acondicionamiento físico del sector.',
            ],
        ];
    }

    protected function syncCategories(array &$stats): void
    {
        $defs = $this->categoryDefinitions();
        $existingAll = TypeEntity::withTrashed()->get();

        foreach ($defs as $key => $def) {
            $match = null;
            $targetNorm = $this->normalize($def['name']);
            $aliases = array_map([$this, 'normalize'], $def['aliases'] ?? []);

            foreach ($existingAll as $ex) {
                $exNorm = $this->normalize($ex->name);
                if ($exNorm === $targetNorm || in_array($exNorm, $aliases, true)) {
                    $match = $ex;
                    break;
                }
            }

            if ($match) {
                if ($match->trashed()) {
                    $match->restore();
                }
                $dirty = false;
                if (empty($match->prefix)) {
                    $match->prefix = $def['prefix'];
                    $dirty = true;
                }
                if (empty($match->active)) {
                    $match->active = 'Si';
                    $dirty = true;
                }
                if (empty($match->icon)) {
                    $match->icon = $def['icon'];
                    $dirty = true;
                }
                if (empty($match->color)) {
                    $match->color = $def['color'];
                    $dirty = true;
                }
                if (empty($match->description)) {
                    $match->description = $def['description'];
                    $dirty = true;
                }
                if ($def['is_real_estate'] === 'Si' && ($match->is_real_estate ?? 'No') !== 'Si') {
                    $match->is_real_estate = 'Si';
                    $dirty = true;
                }
                // Solo activar show_in_frontend automáticamente si es categoría inmobiliaria y aún está en valor inicial No
                if ($def['show_in_frontend'] === 'Si' && ($match->show_in_frontend ?? 'No') !== 'Si') {
                    $match->show_in_frontend = 'Si';
                    $dirty = true;
                }
                if ($dirty) {
                    $match->save();
                    $stats['categories_updated']++;
                }
                $this->typesByKey[$key] = $match;
            } else {
                $created = TypeEntity::create(TypeEntity::filterColumns([
                    'name' => $def['name'],
                    'slug' => Str::slug($def['name']),
                    'prefix' => $def['prefix'],
                    'active' => 'Si',
                    'show_in_frontend' => $def['show_in_frontend'],
                    'is_real_estate' => $def['is_real_estate'],
                    'icon' => $def['icon'],
                    'color' => $def['color'],
                    'description' => $def['description'],
                ]));
                $this->typesByKey[$key] = $created;
                $existingAll->push($created);
                $stats['categories_created']++;
            }
        }
    }

    protected function loadExistingEntitiesCache(): void
    {
        $all = Entity::withTrashed()->get();
        foreach ($all as $ent) {
            $nName = $this->normalize($ent->name);
            $cCode = (string) ($ent->city_code ?? '');
            if ($nName !== '') {
                $this->existingByNormKey[$nName . '|' . $cCode] = $ent;
                if (!isset($this->existingByNormName[$nName])) {
                    $this->existingByNormName[$nName] = $ent;
                }
            }
        }
    }

    protected function upsertEntityItem(array $item, array &$stats): void
    {
        $catKey = $item['cat'];
        $type = $this->typesByKey[$catKey] ?? null;
        if (!$type) {
            return;
        }

        $loc = $this->resolveLocation($item['state'], $item['city']);
        $normName = $this->normalize($item['name']);
        $cityKey = $normName . '|' . ((string) ($loc['city_code'] ?? ''));

        $existing = $this->existingByNormKey[$cityKey] ?? ($this->existingByNormName[$normName] ?? null);

        $defaultShowFrontend = $item['show_in_frontend'] ?? 'Si';

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }

            $updates = [];
            $fillIfEmpty = [
                'nit' => $item['nit'] ?? null,
                'type_entity_id' => $type->id,
                'representative_name' => $item['rep'] ?? null,
                'representative_title' => $item['rep_title'] ?? null,
                'country_code' => $loc['country_code'],
                'state_code' => $loc['state_code'],
                'city_code' => $loc['city_code'],
                'address' => $item['address'] ?? null,
                'phone' => $item['phone'] ?? null,
                'whatsapp' => $item['whatsapp'] ?? null,
                'email' => $item['email'] ?? null,
                'url' => $item['url'] ?? null,
                'schedule' => $item['schedule'] ?? null,
                'latitude' => isset($item['lat']) ? (string) $item['lat'] : null,
                'longitude' => isset($item['lng']) ? (string) $item['lng'] : null,
                'description' => $item['desc'] ?? null,
            ];

            foreach ($fillIfEmpty as $col => $val) {
                if ($val === null || $val === '') {
                    continue;
                }
                $curr = $col === 'longitude' ? $existing->longitude_value : ($existing->{$col} ?? null);
                if ($curr === null || trim((string) $curr) === '') {
                    $updates[$col] = $val;
                }
            }

            if (empty($existing->active)) {
                $updates['active'] = 'Si';
            }
            if (empty($existing->verified_at)) {
                $updates['verified_at'] = now();
            }
            if (empty($existing->entity_code)) {
                $updates['entity_code'] = trim(implode('-', array_filter([
                    $existing->country_code ?: $loc['country_code'],
                    $existing->state_code ?: $loc['state_code'],
                    $existing->city_code ?: $loc['city_code'],
                    $existing->id,
                ])));
            }

            if (!empty($updates)) {
                $existing->update(Entity::buildSafePayload($updates));
                $stats['entities_enriched']++;
            }
            return;
        }

        $tempCode = trim(implode('-', array_filter([
            $loc['country_code'],
            $loc['state_code'],
            $loc['city_code'],
            strtoupper(Str::random(6)),
        ])));

        $payload = Entity::buildSafePayload([
            'name' => $item['name'],
            'slug' => Str::slug($item['name'] . '-' . $item['city']),
            'entity_code' => $tempCode,
            'nit' => $item['nit'] ?? null,
            'type_entity_id' => $type->id,
            'representative_name' => $item['rep'] ?? null,
            'representative_title' => $item['rep_title'] ?? null,
            'country_code' => $loc['country_code'],
            'state_code' => $loc['state_code'],
            'city_code' => $loc['city_code'],
            'address' => $item['address'] ?? ($item['city'] . ', ' . $item['state']),
            'phone' => $item['phone'] ?? null,
            'whatsapp' => $item['whatsapp'] ?? null,
            'email' => $item['email'] ?? null,
            'url' => $item['url'] ?? null,
            'schedule' => $item['schedule'] ?? 'Lunes a Viernes 8:00 a.m. - 5:00 p.m.',
            'latitude' => isset($item['lat']) ? (string) $item['lat'] : null,
            'longitude' => isset($item['lng']) ? (string) $item['lng'] : null,
            'description' => $item['desc'] ?? null,
            'active' => 'Si',
            'show_in_frontend' => $defaultShowFrontend,
            'verified_at' => now(),
        ], true);

        try {
            $created = Entity::create($payload);
            $created->entity_code = trim(implode('-', array_filter([
                $created->country_code,
                $created->state_code,
                $created->city_code,
                $created->id,
            ])));
            $created->save();

            $this->existingByNormKey[$cityKey] = $created;
            $this->existingByNormName[$normName] = $created;
            $stats['entities_created']++;
        } catch (\Throwable $e) {
            Log::warning('ColombiaEntitiesCatalogService::upsertEntityItem (' . ($item['name'] ?? '') . '): ' . $e->getMessage());
        }
    }

    /**
     * Completa campos básicos faltantes en entidades antiguas preexistentes en la BD.
     */
    protected function normalizeRemainingExistingEntities(array &$stats): void
    {
        $entities = Entity::with(['type_entity', 'city', 'state'])->get();
        foreach ($entities as $ent) {
            $updates = [];
            if (empty($ent->country_code)) {
                $updates['country_code'] = $this->colombiaCode;
            }
            if (empty($ent->active)) {
                $updates['active'] = 'Si';
            }
            if (empty($ent->entity_code)) {
                $updates['entity_code'] = trim(implode('-', array_filter([
                    $ent->country_code ?: $this->colombiaCode,
                    $ent->state_code,
                    $ent->city_code,
                    $ent->id,
                ])));
            }
            if (empty($ent->description)) {
                $typeName = optional($ent->type_entity)->name ?: 'Entidad';
                $cityName = optional($ent->city)->city_name ?: 'Colombia';
                $updates['description'] = "{$ent->name} — {$typeName} ubicada en {$cityName}, registrada en el directorio de Consulta Mis Inmuebles S.A.S.";
            }
            if (empty($ent->schedule)) {
                $updates['schedule'] = 'Consultar horario en sede o canales oficiales';
            }
            if ($ent->type_entity && ($ent->show_in_frontend === null || $ent->show_in_frontend === '')) {
                $updates['show_in_frontend'] = $ent->type_entity->show_in_frontend === 'Si' ? 'Si' : 'No';
            }
            if (!empty($updates)) {
                $ent->update(Entity::buildSafePayload($updates));
                $stats['existing_normalized']++;
            }
        }
    }

    /**
     * Bloque 1: Cobertura exhaustiva de Ibagué, Tolima y Entidades Nacionales de Gestión Inmobiliaria.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function realEstateNationalAndIbagueCatalog(): array
    {
        return [
            // === NOTARÍAS DE IBAGUÉ (1 A 8 — 100% ACTUALIZADAS) ===
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Primera de Ibagué',
                'rep' => 'Doris Mora Orrego', 'rep_title' => 'Notaria Primera Titular',
                'address' => 'Calle 10A # 3-19, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 2553016 / (608) 2632785',
                'email' => 'primeraibague@supernotariado.gov.co',
                'url' => 'https://www.notaria1ibague.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 12:30 p.m. y 2:00 p.m. - 5:30 p.m.',
                'lat' => '4.4446', 'lng' => '-75.2422',
                'desc' => 'Despacho del Círculo Notarial de Ibagué especializado en escrituración de compraventa, hipotecas, cancelación de gravámenes, sucesiones, fideicomisos y reglamentos de propiedad horizontal.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Segunda de Ibagué',
                'rep' => 'César Augusto Alvarado Gaitán', 'rep_title' => 'Notario Segundo del Círculo',
                'address' => 'Calle 9 # 3-50, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 5153505', 'whatsapp' => '3134096020',
                'email' => 'segundaibague@supernotariado.gov.co',
                'url' => 'https://notaria2ibague.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m. · Sáb 8:00 a.m. - 12:00 m.',
                'lat' => '4.4452', 'lng' => '-75.2435',
                'desc' => 'Notaría del Círculo de Ibagué con trámites de escrituración inmobiliaria, autenticación biométrica, registro civil y constitución de patrimonio de familia.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Tercera de Ibagué',
                'rep' => 'Bladimiro Molina Vergel', 'rep_title' => 'Notario Tercero Titular',
                'address' => 'Calle 13 # 2-35, Local 102, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 2765929 / (608) 2610384', 'whatsapp' => '3153195869',
                'email' => 'terceraibague@supernotariado.gov.co',
                'url' => 'https://notaria3deibague.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 12:30 p.m. y 2:00 p.m. - 5:30 p.m.',
                'lat' => '4.4430', 'lng' => '-75.2402',
                'desc' => 'Servicios notariales integrales para compraventa de bienes inmuebles, permutas, desenglobe, englobe, poderes generales y especiales.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Cuarta de Ibagué',
                'rep' => 'Teresa Pava Santos', 'rep_title' => 'Notaria Cuarta Titular',
                'address' => 'Carrera 5 # 68-28, Barrio Niza, Ibagué, Tolima',
                'phone' => '(608) 2774369', 'whatsapp' => '3164526334',
                'email' => 'cuartaibague@supernotariado.gov.co',
                'url' => 'https://notaria4ibague.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m. (Jornada continua)',
                'lat' => '4.4384', 'lng' => '-75.1972',
                'desc' => 'Ubicada sobre el eje comercial de la Carrera Quinta (zona Milla de Oro), atiende escrituración de proyectos nuevos, leasing habitacional, hipotecas y autenticaciones.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Quinta de Ibagué',
                'rep' => 'Hilda Marleny González Pedraza', 'rep_title' => 'Notaria Quinta Titular',
                'address' => 'Carrera 5 # 31-136, Barrio Cádiz (frente al Colegio San Simón), Ibagué, Tolima',
                'phone' => '(608) 2766025 / (608) 2766026',
                'email' => 'quintaibague@supernotariado.gov.co',
                'url' => 'https://notaria5ibague.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 12:30 p.m. y 2:00 p.m. - 5:30 p.m.',
                'lat' => '4.4398', 'lng' => '-75.2229',
                'desc' => 'Despacho notarial en el sector Cádiz de Ibagué para escrituras públicas, donaciones, afectación a vivienda familiar y trámites societarios.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Sexta de Ibagué',
                'rep' => 'Teresa de Jesús Aldana Ortiz', 'rep_title' => 'Notaria Sexta Titular',
                'address' => 'Calle 12 # 3-49, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 2611713 / (608) 2610872',
                'email' => 'sextaibague@supernotariado.gov.co',
                'url' => 'https://notaria6ibague.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 12:30 p.m. y 2:00 p.m. - 5:30 p.m.',
                'lat' => '4.4437', 'lng' => '-75.2414',
                'desc' => 'Notaría céntrica del Círculo de Ibagué para escrituración inmobiliaria, sucesiones notariales, divorcios de mutuo acuerdo y diligencias de reconocimiento de firmas.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Séptima de Ibagué',
                'rep' => 'Héctor Julio Cruz Casallas', 'rep_title' => 'Notario Séptimo Titular',
                'address' => 'Carrera 5 # 62-04, Barrio Jordán I Etapa, Ibagué, Tolima',
                'phone' => '(608) 2626507', 'whatsapp' => '3134422899',
                'email' => 'septimaibague@supernotariado.gov.co',
                'url' => 'https://notaria7ibague.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m.',
                'lat' => '4.4391', 'lng' => '-75.2025',
                'desc' => 'Ubicada estratégicamente en el sector Jordán / Calle 60, presta servicios de fe pública, escrituración digital, biometría en línea y protocolizaciones.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Notaría Octava de Ibagué',
                'rep' => 'Esperanza Rodríguez Acosta', 'rep_title' => 'Notaria Octava Titular',
                'address' => 'Carrera 5A # 31-08, Barrio San Simón, Ibagué, Tolima',
                'phone' => '(608) 2782108', 'whatsapp' => '3138173891',
                'email' => 'octavaibague@supernotariado.gov.co',
                'url' => 'https://notaria8ibague.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 12:30 p.m. y 2:00 p.m. - 5:30 p.m.',
                'lat' => '4.4404', 'lng' => '-75.2233',
                'desc' => 'Despacho notarial de Ibagué para escrituras de compraventa, hipotecas abiertas y cerradas, contratos de fiducia, autenticación de contratos de arrendamiento y poderes.',
            ],

            // === NOTARÍAS DEL TOLIMA Y CORREDOR GIRARDOT ===
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Espinal',
                'name' => 'Notaría Primera de El Espinal',
                'rep' => 'Despacho Notarial Primera de El Espinal', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Carrera 5 # 10-44, Centro, El Espinal, Tolima',
                'phone' => '(608) 2390651', 'whatsapp' => '3106700346',
                'email' => 'primeraespinal@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 12:00 m. y 2:00 p.m. - 6:00 p.m.',
                'lat' => '4.1492', 'lng' => '-74.8842',
                'desc' => 'Notaría del Círculo de El Espinal para escrituración de predios urbanos y rurales del centro del Tolima.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Espinal',
                'name' => 'Notaría Segunda de El Espinal',
                'rep' => 'Despacho Notarial Segunda de El Espinal', 'rep_title' => 'Notario Segundo del Círculo',
                'address' => 'Calle 9 # 3-92, Centro, El Espinal, Tolima',
                'phone' => '(608) 2394749', 'whatsapp' => '3133466621',
                'email' => 'segundaespinal@supernotariado.gov.co',
                'url' => 'https://notaria2espinal.net',
                'schedule' => 'Lun-Vie 8:00 a.m. - 12:00 m. y 2:00 p.m. - 6:00 p.m.',
                'lat' => '4.1485', 'lng' => '-74.8831',
                'desc' => 'Trámites de compraventa, englobe, hipotecas y autenticaciones en El Espinal y municipios aledaños.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Melgar',
                'name' => 'Notaría Única de Melgar',
                'rep' => 'Despacho Notaría Única de Melgar', 'rep_title' => 'Notario Único del Círculo',
                'address' => 'Carrera 30 # 5-100, Barrio Sicomoro, Melgar, Tolima',
                'phone' => '(608) 2452273', 'whatsapp' => '3203452728',
                'email' => 'unicamelgar@supernotariado.gov.co',
                'url' => 'https://notariaunicamelgar.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.2048', 'lng' => '-74.6408',
                'desc' => 'Notaría del corredor turístico de Melgar, Carmen de Apicalá y Cunday para escrituración de condominios, quintas y predios recreacionales.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Honda',
                'name' => 'Notaría Única de Honda',
                'rep' => 'Despacho Notaría Única de Honda', 'rep_title' => 'Notario Único del Círculo',
                'address' => 'Calle 10 # 13A-36, Barrio Alto del Rosario, Honda, Tolima',
                'phone' => '(608) 2517154', 'whatsapp' => '3136554134',
                'email' => 'unicahonda@supernotariado.gov.co',
                'url' => 'https://notariahonda.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 12:00 m. y 2:00 p.m. - 6:00 p.m.',
                'lat' => '5.2072', 'lng' => '-74.7364',
                'desc' => 'Servicios notariales del norte del Tolima para predios patrimoniales, urbanos y rurales en Honda y Mariquita.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Líbano',
                'name' => 'Notaría Única de Líbano',
                'rep' => 'Despacho Notaría Única de Líbano', 'rep_title' => 'Notario Único del Círculo',
                'address' => 'Carrera 10 # 5-60, Centro, Líbano, Tolima',
                'phone' => '(608) 2563299', 'whatsapp' => '3188181471',
                'email' => 'unicalibano@supernotariado.gov.co',
                'url' => 'https://notarialibano.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 12:00 m. y 2:00 p.m. - 6:00 p.m.',
                'lat' => '4.9222', 'lng' => '-75.0631',
                'desc' => 'Despacho notarial de la zona cafetera del norte del Tolima.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Tolima', 'city' => 'Chaparral',
                'name' => 'Notaría Única de Chaparral',
                'rep' => 'Despacho Notaría Única de Chaparral', 'rep_title' => 'Notario Único del Círculo',
                'address' => 'Carrera 8 # 2-40, Centro, Chaparral, Tolima',
                'phone' => '(608) 2461234', 'whatsapp' => '3218979417',
                'email' => 'unicachaparral@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 12:00 m. y 2:00 p.m. - 6:00 p.m.',
                'lat' => '3.7232', 'lng' => '-75.4832',
                'desc' => 'Despacho notarial del sur del Tolima para escrituración urbana y rural.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Cundinamarca', 'city' => 'Girardot',
                'name' => 'Notaría Primera de Girardot',
                'rep' => 'Despacho Notaría Primera de Girardot', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle 16 # 11A-51, Camellón del Comercio, Girardot, Cundinamarca',
                'phone' => '(601) 8884780 / (601) 8330340',
                'email' => 'primeragirardot@supernotariado.gov.co',
                'url' => 'https://notaria1girardot.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.3017', 'lng' => '-74.8058',
                'desc' => 'Notaría del Círculo de Girardot, Ricaurte y Flandes con amplia gestión de condominios y proyectos vacacionales.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Cundinamarca', 'city' => 'Girardot',
                'name' => 'Notaría Segunda de Girardot',
                'rep' => 'Despacho Notaría Segunda de Girardot', 'rep_title' => 'Notario Segundo del Círculo',
                'address' => 'Carrera 10 # 19-87, Centro Comercial Oasis, Girardot, Cundinamarca',
                'phone' => '3127980510', 'whatsapp' => '3106669453',
                'email' => 'notaria2girardotcundinamarca@ucnc.com.co',
                'url' => 'https://notaria2girardot.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.3052', 'lng' => '-74.8035',
                'desc' => 'Servicios notariales de compraventa, hipotecas y propiedad horizontal en el Alto Magdalena.',
            ],

            // === CURADURÍAS URBANAS, REGISTRO, CATASTRO, LONJA, CÁMARA, JUSTICIA Y SERVICIOS DE IBAGUÉ ===
            [
                'cat' => 'curadurias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Curaduría Urbana N.° 1 de Ibagué',
                'rep' => 'Arq. Manuel Medina Espinosa', 'rep_title' => 'Curador Urbano N.° 1',
                'address' => 'Carrera 4 # 44-19, Barrio Piedra Pintada Parte Alta, Ibagué, Tolima',
                'phone' => '(608) 2762367 / (608) 2762229', 'whatsapp' => '3188787148',
                'email' => 'info@curaduriaunoibague.com',
                'url' => 'https://curaduriaunoibague.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.4426', 'lng' => '-75.2148',
                'desc' => 'Expedición de licencias urbanísticas de construcción, urbanización, subdivisión, parcelación, reconocimiento de edificaciones y aprobación de planos de propiedad horizontal en Ibagué.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Curaduría Urbana N.° 2 de Ibagué',
                'rep' => 'Arq. Sandra del Pilar Pardo Suárez', 'rep_title' => 'Curadora Urbana N.° 2',
                'address' => 'Carrera 5 # 41-16, Local 204, Edificio F25, Ibagué, Tolima',
                'phone' => '(608) 5157199', 'whatsapp' => '3012851076',
                'email' => 'info@curaduriadosibague.com',
                'url' => 'https://curaduriadosibague.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.4414', 'lng' => '-75.2175',
                'desc' => 'Estudio, trámite y expedición de licencias de construcción, demolición, reforzamiento estructural, cerramiento y conceptos de norma urbanística en Ibagué.',
            ],
            [
                'cat' => 'orip', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Oficina de Registro de Instrumentos Públicos (ORIP) Ibagué',
                'nit' => '899999007-0',
                'rep' => 'Bertha Fanny Hurtado Arango', 'rep_title' => 'Registradora Principal de Instrumentos Públicos',
                'address' => 'Avenida Ferrocarril # 42-111, Ibagué, Tolima',
                'phone' => '(608) 2645540 / (608) 2645930',
                'email' => 'ofiregisibague@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m. (Jornada continua)',
                'lat' => '4.4357', 'lng' => '-75.2179',
                'desc' => 'Registro de títulos traslaticios de dominio, certificados de tradición y libertad (CTL), inscripción de hipotecas, embargos, desenglobes y actualización de folios de matrícula inmobiliaria del círculo de Ibagué.',
            ],
            [
                'cat' => 'catastro', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'IGAC — Dirección Territorial Tolima',
                'nit' => '899999004-9',
                'rep' => 'Javier Iván Briñez Carvajal', 'rep_title' => 'Director Territorial Tolima',
                'address' => 'Calle 13 # 3A-22, Barrio Centro, Ibagué, Tolima',
                'phone' => '(601) 6531888',
                'email' => 'contactenos@igac.gov.co',
                'url' => 'https://www.igac.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 3:45 p.m. (Jornada continua)',
                'lat' => '4.4432', 'lng' => '-75.2408',
                'desc' => 'Instituto Geográfico Agustín Codazzi sede Tolima: certificados catastrales, fichas prediales, rectificación de áreas y linderos, avalúos especiales y cartografía oficial.',
            ],
            [
                'cat' => 'catastro', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Secretaría de Planeación Municipal de Ibagué',
                'nit' => '800113389-7',
                'rep' => 'Despacho Secretaría de Planeación de Ibagué', 'rep_title' => 'Secretario(a) de Planeación Municipal',
                'address' => 'Carrera 5 con Calle 30, Edificio Colmédica Piso 4 / CAM Parque Galarza, Ibagué, Tolima',
                'phone' => '(608) 2770788',
                'email' => 'planeacion@ibague.gov.co',
                'url' => 'https://www.ibague.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 12:00 m. y 2:00 p.m. - 5:30 p.m.',
                'lat' => '4.4406', 'lng' => '-75.2244',
                'desc' => 'Certificados de estratificación socioeconómica, nomenclatura urbana, conceptos de uso de suelo, normas del Plan de Ordenamiento Territorial (POT) y gestión catastral municipal.',
            ],
            [
                'cat' => 'alcaldias_hacienda', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Secretaría de Hacienda de Ibagué — Impuesto Predial',
                'nit' => '800113389-7',
                'rep' => 'Despacho Secretaría de Hacienda de Ibagué', 'rep_title' => 'Secretario(a) de Hacienda Municipal',
                'address' => 'Carrera 2 # 17-34, Edificio CAM Parque Galarza, Ibagué, Tolima',
                'phone' => '(608) 2770788',
                'email' => 'hacienda@ibague.gov.co',
                'url' => 'https://www.ibague.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 3:30 p.m.',
                'lat' => '4.4418', 'lng' => '-75.2371',
                'desc' => 'Liquidación de Impuesto Predial Unificado, emisión de paz y salvos prediales obligatorios para escrituración, acuerdos de pago y trámites de Industria y Comercio.',
            ],
            [
                'cat' => 'lonjas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Corporación Lonja de Propiedad Raíz del Tolima',
                'rep' => 'Presidencia Junta Directiva Lonja del Tolima', 'rep_title' => 'Presidente / Representante Legal',
                'address' => 'Calle 14A # 2A-04, Oficina 412, Edificio Bancolombia, Ibagué, Tolima',
                'phone' => '3108611140 / 3192192684', 'whatsapp' => '3108611140',
                'email' => 'lonja@lonjadepropiedadraiz.com',
                'url' => 'https://lonjadepropiedadraiz.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 12:00 m. y 2:00 p.m. - 6:00 p.m.',
                'lat' => '4.4423', 'lng' => '-75.2398',
                'desc' => 'Entidad gremial de avaluadores y profesionales inmobiliarios del Tolima afiliada a Fedelonjas; avalúos comerciales urbanos, rurales y asesoría gremial.',
            ],
            [
                'cat' => 'camaras_comercio', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Cámara de Comercio de Ibagué',
                'nit' => '890700160-8',
                'rep' => 'Presidencia Ejecutiva Cámara de Comercio de Ibagué', 'rep_title' => 'Presidente Ejecutivo',
                'address' => 'Calle 10 # 3-76, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 2772000',
                'email' => 'ccibague@ccibague.org',
                'url' => 'https://ccibague.org',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.4449', 'lng' => '-75.2426',
                'desc' => 'Registro mercantil, certificados de existencia y representación legal, registro de establecimientos comerciales y Centro de Conciliación y Arbitraje en Ibagué.',
            ],
            [
                'cat' => 'casas_justicia', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Casa de Justicia de Ibagué — Ciudadela Simón Bolívar',
                'rep' => 'Coordinación Casa de Justicia de Ibagué', 'rep_title' => 'Coordinador(a) General',
                'address' => 'Ciudadela Simón Bolívar, Comuna 8, Ibagué, Tolima',
                'phone' => '3143750265', 'whatsapp' => '3143750265',
                'email' => 'atencionalciudadano@ibague.gov.co',
                'url' => 'https://www.ibague.gov.co',
                'schedule' => 'Lun-Jue 7:00 a.m. - 3:30 p.m. · Vie 7:30 a.m. - 3:00 p.m.',
                'lat' => '4.4328', 'lng' => '-75.1740',
                'desc' => 'Centro integral de justicia, Personería Municipal, Comisaría de Familia, Inspección de Policía y conciliación en equidad para conflictos de convivencia y arrendamiento.',
            ],
            [
                'cat' => 'casas_justicia', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Centro de Conciliación y Arbitraje — Cámara de Comercio de Ibagué',
                'rep' => 'Dirección Centro de Conciliación CCI', 'rep_title' => 'Director(a) Centro de Conciliación',
                'address' => 'Calle 10 # 3-76, Piso 2, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 2772000',
                'email' => 'conciliacion@ccibague.org',
                'url' => 'https://ccibague.org',
                'schedule' => 'Lun-Vie 8:00 a.m. - 12:00 m. y 2:00 p.m. - 5:30 p.m.',
                'lat' => '4.4449', 'lng' => '-75.2426',
                'desc' => 'Conciliaciones extrajudiciales en derecho con mérito ejecutivo y tránsito a cosa juzgada para restitución de inmuebles arrendados, promesas de compraventa y contratos inmobiliarios.',
            ],
            [
                'cat' => 'alcaldias_hacienda', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'CAM El Salado — Punto de Atención Municipal Ibagué',
                'rep' => 'Coordinación CAM El Salado', 'rep_title' => 'Coordinador(a) Punto de Atención',
                'address' => 'Calle 144 # 8D-82, Barrio El Salado, Ibagué, Tolima',
                'phone' => '(608) 2770788',
                'email' => 'atencionalciudadano@ibague.gov.co',
                'url' => 'https://www.ibague.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 3:00 p.m. · Sáb 8:30 a.m. - 11:30 a.m.',
                'lat' => '4.4518', 'lng' => '-75.1578',
                'desc' => 'Sede desconcentrada de la Alcaldía de Ibagué en la Comuna 7 para trámites de predial, SISBÉN, planeación y atención ciudadana.',
            ],
            [
                'cat' => 'servicios_publicos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'IBAL S.A. E.S.P. Oficial (Acueducto y Alcantarillado de Ibagué)',
                'nit' => '800089809-6',
                'rep' => 'Gerencia General IBAL S.A. E.S.P.', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 3 # 1-04 Barrio La Pola (Admin) / Carrera 5 # 40-12 Edificio Caracolí (Atención)',
                'phone' => '(608) 2756000', 'whatsapp' => '3176037777',
                'email' => 'atencionalusuario@ibal.gov.co',
                'url' => 'https://www.ibal.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:00 p.m.',
                'lat' => '4.4420', 'lng' => '-75.2185',
                'desc' => 'Empresa Ibaguereña de Acueducto y Alcantarillado: disponibilidad hidrosanitaria, paz y salvo de acueducto, independización de medidores y cambio de suscriptor.',
            ],
            [
                'cat' => 'servicios_publicos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Celsia Tolima — Centro de Experiencia Ibagué (Energía)',
                'nit' => '800249860-1',
                'rep' => 'Líder Regional Tolima Celsia', 'rep_title' => 'Director(a) Regional Tolima',
                'address' => 'Carrera 5 # 41-90, Sector Calle 41, Ibagué, Tolima',
                'phone' => '018000 112115',
                'email' => 'servicioalcliente@celsia.com',
                'url' => 'https://www.celsia.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.4413', 'lng' => '-75.2170',
                'desc' => 'Operador de energía eléctrica en el Tolima: factibilidad eléctrica, matrículas nuevas, independización de cuentas, revisión de medidores y paz y salvos.',
            ],
            [
                'cat' => 'servicios_publicos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Alcanos de Colombia S.A. E.S.P. — Oficina Ibagué (Gas Natural)',
                'nit' => '891101577-4',
                'rep' => 'Gerencia Regional Alcanos Tolima', 'rep_title' => 'Gerente Regional',
                'address' => 'Carrera 5 # 39-50, Ibagué, Tolima',
                'phone' => '018000 954141 / (601) 5806041',
                'email' => 'alcanos@alcanosesp.com',
                'url' => 'https://www.alcanosesp.com',
                'schedule' => 'Lun-Jue 7:30 a.m. - 4:00 p.m. · Vie 8:00 a.m. - 1:30 p.m.',
                'lat' => '4.4411', 'lng' => '-75.2194',
                'desc' => 'Distribuidora de gas natural domiciliario en Ibagué y el Tolima: revisión periódica obligatoria, reconexiones, cambio de titularidad y paz y salvos.',
            ],
            [
                'cat' => 'servicios_publicos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Interaseo S.A.S. E.S.P. — Sede Ibagué',
                'nit' => '819000939-1',
                'rep' => 'Gerencia Regional Interaseo Tolima', 'rep_title' => 'Gerente Regional',
                'address' => 'Calle 60 con Carrera 5, Ibagué, Tolima',
                'phone' => '018000 423711',
                'email' => 'pqr.ibague@interaseo.com.co',
                'url' => 'https://www.interaseo.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.4395', 'lng' => '-75.2041',
                'desc' => 'Servicio público de aseo en Ibagué: certificados de predio desocupado para descuento tarifario, facturación y paz y salvos.',
            ],

            // === ENTIDADES NACIONALES CLAVE DEL SECTOR INMOBILIARIO ===
            [
                'cat' => 'entidades_nacionales', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Superintendencia de Notariado y Registro (SNR)',
                'nit' => '899999007-0',
                'rep' => 'Despacho Superintendente de Notariado y Registro', 'rep_title' => 'Superintendente Nacional',
                'address' => 'Calle 26 # 13-49, Interior 201, Bogotá D.C.',
                'phone' => '(601) 5140313 / 018000 911616',
                'email' => 'atencionalciudadano@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:30 p.m.',
                'lat' => '4.6143', 'lng' => '-74.0725',
                'desc' => 'Entidad rectora que orienta, inspecciona, vigila y controla a todas las Notarías y Oficinas de Registro de Instrumentos Públicos (ORIP) del país. Emite Certificados de Tradición en línea.',
            ],
            [
                'cat' => 'catastro', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Instituto Geográfico Agustín Codazzi (IGAC) — Sede Central',
                'nit' => '899999004-9',
                'rep' => 'Dirección General IGAC', 'rep_title' => 'Director(a) General Nacional',
                'address' => 'Carrera 30 # 48-51, Bogotá D.C.',
                'phone' => '(601) 6531888',
                'email' => 'contactenos@igac.gov.co',
                'url' => 'https://www.igac.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '4.6401', 'lng' => '-74.0804',
                'desc' => 'Autoridad catastral, cartográfica y agrológica de Colombia. Regula la metodología de avalúos (Resolución 620 de 2008) y el Catastro Multipropósito nacional.',
            ],
            [
                'cat' => 'lonjas', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Fedelonjas — Federación Colombiana de Lonjas de Propiedad Raíz',
                'nit' => '860040533-3',
                'rep' => 'Mario Andrés Ramírez Peña', 'rep_title' => 'Presidente Ejecutivo',
                'address' => 'Calle 72A # 6-44, Oficina 801, Edificio APA, Bogotá D.C.',
                'phone' => '3123529045', 'whatsapp' => '3123529045',
                'email' => 'info@fedelonjas.org.co',
                'url' => 'https://www.fedelonjas.org.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '4.6552', 'lng' => '-74.0535',
                'desc' => 'Federación gremial que representa a las Lonjas de Propiedad Raíz, inmobiliarias y avaluadores de Colombia ante el Gobierno Nacional.',
            ],
            [
                'cat' => 'lonjas', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'A.N.A. — Autorregulador Nacional de Avaluadores (R.A.A.)',
                'nit' => '900834156-2',
                'rep' => 'Dirección Ejecutiva A.N.A.', 'rep_title' => 'Director(a) Ejecutivo',
                'address' => 'Carrera 7 # 80-49, Oficina 501, Bogotá D.C.',
                'phone' => '(601) 3559740 / 018000 423640',
                'email' => 'info@ana.org.co',
                'url' => 'https://www.ana.org.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.6639', 'lng' => '-74.0513',
                'desc' => 'Entidad Reconocida de Autorregulación (ERA) administradora del Registro Abierto de Avaluadores (R.A.A.) en cumplimiento de la Ley 1673 de 2013; permite validar la vigencia de cualquier avaluador certificado en Colombia.',
            ],
            [
                'cat' => 'camaras_comercio', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'CAMACOL — Cámara Colombiana de la Construcción',
                'nit' => '860006687-4',
                'rep' => 'Guillermo Herrera Castaño', 'rep_title' => 'Presidente Ejecutivo Nacional',
                'address' => 'Carrera 19 # 90-10, Pisos 2 y 3, Bogotá D.C.',
                'phone' => '(601) 7430265',
                'email' => 'contacto@camacol.co',
                'url' => 'https://camacol.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '4.6766', 'lng' => '-74.0556',
                'desc' => 'Asociación gremial nacional que agrupa constructores, promotores inmobiliarios y proveedores del sector edificador en Colombia.',
            ],
            [
                'cat' => 'entidades_nacionales', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Ministerio de Vivienda, Ciudad y Territorio (MinVivienda)',
                'nit' => '900463725-2',
                'rep' => 'Despacho Ministerio de Vivienda', 'rep_title' => 'Ministro(a) de Vivienda',
                'address' => 'Calle 18 # 7-59, Bogotá D.C.',
                'phone' => '(601) 9142174 / 018000 413664',
                'email' => 'correspondencia@minvivienda.gov.co',
                'url' => 'https://www.minvivienda.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:30 p.m.',
                'lat' => '4.6042', 'lng' => '-74.0706',
                'desc' => 'Formula la política habitacional, subsidios de vivienda VIS/VIP (Mi Casa Ya), normativa de ordenamiento territorial, propiedad horizontal y arrendamiento urbano.',
            ],
            [
                'cat' => 'entidades_nacionales', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Fondo Nacional del Ahorro (FNA) — Sede Principal',
                'nit' => '899999284-7',
                'rep' => 'Presidencia Fondo Nacional del Ahorro', 'rep_title' => 'Presidente(a) FNA',
                'address' => 'Carrera 65 # 11-83, Bogotá D.C.',
                'phone' => '(601) 3077070 / 018000 527070',
                'email' => 'contactenos@fna.gov.co',
                'url' => 'https://www.fna.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.6305', 'lng' => '-74.1156',
                'desc' => 'Entidad estatal líder en administración de cesantías, ahorro voluntario contractual y créditos hipotecarios y de leasing habitacional en pesos y UVR.',
            ],
        ];
    }

    /**
     * Bloque 2: Entidades de Gestión Inmobiliaria en las principales capitales de Colombia.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function realEstateRegionalCitiesCatalog(): array
    {
        return [
            // ================= BOGOTÁ D.C. =================
            [
                'cat' => 'notarias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Notaría Primera de Bogotá',
                'rep' => 'Hermann Pieschacón Fonrodona', 'rep_title' => 'Notario Primero Titular',
                'address' => 'Calle 16 # 4-62, Centro, Bogotá D.C.',
                'phone' => '(601) 3902513 / (601) 4812211',
                'email' => 'primerabogota@supernotariado.gov.co',
                'url' => 'https://notaria1bogota.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.6024', 'lng' => '-74.0704',
                'desc' => 'Histórico despacho notarial del centro de Bogotá con servicios de escrituración pública, hipotecas, sucesiones y trámites digitales.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Notaría Dieciséis de Bogotá',
                'rep' => 'Beatriz Vargas de Rohenes', 'rep_title' => 'Notaria Dieciséis Titular',
                'address' => 'Carrera 9 # 69A-06, Barrio Quinta Camacho, Bogotá D.C.',
                'phone' => '(601) 7425746 / (601) 3106636',
                'email' => 'dieciseisbogota@supernotariado.gov.co',
                'url' => 'https://www.notaria16.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '4.6537', 'lng' => '-74.0581',
                'desc' => 'Notaría del sector financiero de Chapinero especializada en negocios inmobiliarios, propiedad horizontal y fiducias.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Notaría Diecinueve de Bogotá',
                'rep' => 'José Miguel Rojas Cristancho', 'rep_title' => 'Notario Diecinueve Titular',
                'address' => 'Calle 63 # 9A-83, C.C. Lourdes, Bogotá D.C.',
                'phone' => '(601) 7454100',
                'email' => 'diecinuevebogota@supernotariado.gov.co',
                'url' => 'https://notaria19bogota.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m. · Sáb 8:30 a.m. - 12:30 p.m.',
                'lat' => '4.6495', 'lng' => '-74.0628',
                'desc' => 'Despacho notarial de amplia trayectoria en escrituración inmobiliaria y comercial en Bogotá.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Notaría Veintinueve de Bogotá',
                'rep' => 'Daniel Ricardo Palacios Rubio', 'rep_title' => 'Notario Veintinueve Titular',
                'address' => 'Carrera 13 # 33-42, Bogotá D.C.',
                'phone' => '(601) 7462929 / (601) 7462930',
                'email' => 'veintinuevebogota@supernotariado.gov.co',
                'url' => 'https://notaria29.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '4.6215', 'lng' => '-74.0691',
                'desc' => 'Trámites de escrituración, compraventas, levantamiento de gravámenes y biometría en el Centro Internacional de Bogotá.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Notaría Treinta y Ocho de Bogotá',
                'rep' => 'Eduardo Durán Gómez', 'rep_title' => 'Notario Treinta y Ocho Titular',
                'address' => 'Carrera 7 # 33-13, Bogotá D.C.',
                'phone' => '(601) 7421560',
                'email' => 'treintayochobogota@supernotariado.gov.co',
                'url' => 'https://notaria38bogota.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.6203', 'lng' => '-74.0663',
                'desc' => 'Notaría sobre la Carrera Séptima especializada en compraventa, hipoteca y propiedad horizontal.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Notaría Setenta y Dos de Bogotá',
                'rep' => 'Patricia Téllez Lombana', 'rep_title' => 'Notaria Setenta y Dos Titular',
                'address' => 'Carrera 11 # 71-73, Piso 2, Bogotá D.C.',
                'phone' => '(601) 6062929',
                'email' => 'setentaydosbogota@supernotariado.gov.co',
                'url' => 'https://notaria72.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '4.6562', 'lng' => '-74.0569',
                'desc' => 'Notaría de la zona financiera de la Calle 72 de Bogotá para grandes operaciones inmobiliarias, fiducias y constructoras.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Curaduría Urbana N.° 1 de Bogotá',
                'rep' => 'Arq. Ana María Cadena Tobón', 'rep_title' => 'Curadora Urbana N.° 1',
                'address' => 'Autopista Norte # 95-31, Bogotá D.C.',
                'phone' => '(601) 5804455 / (601) 2411111',
                'email' => 'atencionalciudadano@curaduria1.com.co',
                'url' => 'https://www.curaduria1.com.co',
                'schedule' => 'Lun-Vie 7:00 a.m. - 4:30 p.m.',
                'lat' => '4.6829', 'lng' => '-74.0578',
                'desc' => 'Licencias de construcción, urbanización, subdivisión y propiedad horizontal en Bogotá D.C.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Curaduría Urbana N.° 2 de Bogotá',
                'rep' => 'Arq. Germán Moreno Galindo', 'rep_title' => 'Curador Urbano N.° 2',
                'address' => 'Carrera 13A # 96-24, Barrio Chicó, Bogotá D.C.',
                'phone' => '(601) 4414573',
                'email' => 'contacto@curaduria2bogota.com',
                'url' => 'https://curaduria2bogota.com',
                'schedule' => 'Lun-Vie 7:00 a.m. - 4:30 p.m.',
                'lat' => '4.6815', 'lng' => '-74.0493',
                'desc' => 'Estudio y expedición de licencias urbanísticas y trámites de norma del POT en Bogotá.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Curaduría Urbana N.° 3 de Bogotá',
                'rep' => 'Arq. Juana Sanz Montaño', 'rep_title' => 'Curadora Urbana N.° 3',
                'address' => 'Calle 97 # 13-55, Bogotá D.C.',
                'phone' => '3168184509', 'whatsapp' => '3185356736',
                'email' => 'info@curaduria3bogota.com',
                'url' => 'https://www.curaduria3bogota.com',
                'schedule' => 'Lun-Vie 7:00 a.m. - 4:30 p.m.',
                'lat' => '4.6820', 'lng' => '-74.0487',
                'desc' => 'Licencias de construcción, modificación, ampliación y reconocimiento de edificaciones en Bogotá.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Curaduría Urbana N.° 4 de Bogotá',
                'rep' => 'Arq. Mauro Arturo Baquero Castro', 'rep_title' => 'Curador Urbano N.° 4',
                'address' => 'Autopista Norte (AK 45) # 93-07, Bogotá D.C.',
                'phone' => '(601) 5552993',
                'email' => 'contacto@curaduria4bogota.com',
                'url' => 'https://www.curaduria4bogota.com',
                'schedule' => 'Lun-Vie 7:00 a.m. - 4:30 p.m.',
                'lat' => '4.6808', 'lng' => '-74.0583',
                'desc' => 'Trámites de licenciamiento urbanístico y planos de propiedad horizontal en Bogotá D.C.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Curaduría Urbana N.° 5 de Bogotá',
                'rep' => 'Arq. Adriana López Moncayo', 'rep_title' => 'Curadora Urbana N.° 5',
                'address' => 'Calle 95 # 11A-94, Bogotá D.C.',
                'phone' => '(601) 3164900',
                'email' => 'contacto@curaduria5bogota.com.co',
                'url' => 'https://www.curaduria5bogota.com.co',
                'schedule' => 'Lun-Vie 7:00 a.m. - 4:30 p.m.',
                'lat' => '4.6793', 'lng' => '-74.0468',
                'desc' => 'Expedición de licencias urbanísticas, vistos buenos de propiedad horizontal y conceptos de uso en Bogotá.',
            ],
            [
                'cat' => 'orip', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'ORIP Bogotá — Zona Norte',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal Zona Norte', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 74 # 13-40, Bogotá D.C.',
                'phone' => '(601) 3282121',
                'email' => 'ofiregisbogotanorte@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '4.6601', 'lng' => '-74.0596',
                'desc' => 'Oficina de Registro de Instrumentos Públicos de Bogotá para predios con matrícula 50N.',
            ],
            [
                'cat' => 'orip', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'ORIP Bogotá — Zona Centro',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal Zona Centro', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 26 # 13-49, Interior 201, Bogotá D.C.',
                'phone' => '(601) 3282121',
                'email' => 'ofiregisbogotacentro@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '4.6143', 'lng' => '-74.0725',
                'desc' => 'Oficina de Registro de Instrumentos Públicos de Bogotá para predios con matrícula 50C.',
            ],
            [
                'cat' => 'orip', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'ORIP Bogotá — Zona Sur',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal Zona Sur', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 45A Sur # 52C-71, Barrio Venecia, Bogotá D.C.',
                'phone' => '(601) 3282121',
                'email' => 'ofiregisbogotasur@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '4.5931', 'lng' => '-74.1387',
                'desc' => 'Oficina de Registro de Instrumentos Públicos de Bogotá para predios con matrícula 50S.',
            ],
            [
                'cat' => 'catastro', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'UAECD — Catastro Distrital de Bogotá',
                'nit' => '899999061-9',
                'rep' => 'Olga Lucía López Morales', 'rep_title' => 'Directora General UAECD',
                'address' => 'Avenida Carrera 30 # 25-90, Torre B Piso 2 (SuperCADE CAD), Bogotá D.C.',
                'phone' => '(601) 2347600',
                'email' => 'atencionalciudadano@catastrobogota.gov.co',
                'url' => 'https://www.catastrobogota.gov.co',
                'schedule' => 'Lun-Vie 7:00 a.m. - 4:30 p.m.',
                'lat' => '4.6238', 'lng' => '-74.0846',
                'desc' => 'Gestor catastral oficial de Bogotá D.C.: certificados catastrales, avalúos catastrales, CHIP predial, mutaciones y revisión de áreas.',
            ],
            [
                'cat' => 'lonjas', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Lonja de Propiedad Raíz de Bogotá',
                'nit' => '860006822-2',
                'rep' => 'Andrés Martínez', 'rep_title' => 'Presidente Ejecutivo',
                'address' => 'Calle 71 # 10-40, Bogotá D.C.',
                'phone' => '(601) 5185400',
                'email' => 'contacto@lonjadebogota.org.co',
                'url' => 'https://www.lonjadebogota.org.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '4.6558', 'lng' => '-74.0571',
                'desc' => 'Gremio inmobiliario y valuatorio de Bogotá y Cundinamarca con estándares técnicos de avalúo comercial y estudios de mercado.',
            ],
            [
                'cat' => 'camaras_comercio', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Cámara de Comercio de Bogotá — Sede Salitre',
                'nit' => '860007322-9',
                'rep' => 'Ovidio Claros Polanco', 'rep_title' => 'Presidente Ejecutivo',
                'address' => 'Avenida El Dorado # 68D-35, Bogotá D.C.',
                'phone' => '(601) 3830330',
                'email' => 'contactenos@ccb.org.co',
                'url' => 'https://www.ccb.org.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.6612', 'lng' => '-74.1112',
                'desc' => 'Registro mercantil, Centro de Arbitraje y Conciliación y servicios empresariales para el sector inmobiliario en Bogotá y la región.',
            ],
            [
                'cat' => 'casas_justicia', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Casa de Justicia Los Mártires — Bogotá',
                'rep' => 'Coordinación Casa de Justicia Los Mártires', 'rep_title' => 'Coordinador(a) Distrital',
                'address' => 'Carrera 21 # 14-75, Bogotá D.C.',
                'phone' => '(601) 3779595',
                'email' => 'casasdejusticia@scj.gov.co',
                'url' => 'https://scj.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:00 p.m.',
                'lat' => '4.6114', 'lng' => '-74.0882',
                'desc' => 'Orientación jurídica gratuita, conciliación en equidad y resolución de conflictos de arrendamiento y copropiedad en Bogotá.',
            ],
            [
                'cat' => 'servicios_publicos', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Empresa de Acueducto y Alcantarillado de Bogotá (EAAB)',
                'nit' => '899999094-1',
                'rep' => 'Gerencia General EAAB', 'rep_title' => 'Gerente General',
                'address' => 'Avenida Calle 24 # 37-15, Bogotá D.C.',
                'phone' => '(601) 3447000 / Línea 116',
                'email' => 'notificaciones.electronicas@acueducto.com.co',
                'url' => 'https://www.acueducto.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.6295', 'lng' => '-74.0913',
                'desc' => 'Disponibilidad de acueducto, paz y salvos y cambio de propietario en Bogotá.',
            ],

            // ================= MEDELLÍN (ANTIOQUIA) =================
            [
                'cat' => 'notarias', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Notaría Primera de Medellín',
                'rep' => 'Nelson Ospina Gómez', 'rep_title' => 'Notario Primero Titular',
                'address' => 'Calle 44 # 71-103, Sector San Juan / Laureles, Medellín, Antioquia',
                'phone' => '(604) 4116255',
                'email' => 'primeramedellin@supernotariado.gov.co',
                'url' => 'https://www.notaria1medellin.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '6.2478', 'lng' => '-75.5910',
                'desc' => 'Notaría del Círculo de Medellín especializada en compraventa, hipotecas y trámites de propiedad raíz.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Notaría Tercera de Medellín',
                'rep' => 'Luis David Echeverri Duque', 'rep_title' => 'Notario Tercero Titular',
                'address' => 'Carrera 48 # 20-114, Torre 3, Ciudad del Río, Medellín, Antioquia',
                'phone' => '(604) 3228221',
                'email' => 'terceramedellin@supernotariado.gov.co',
                'url' => 'https://www.notaria3medellin.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '6.2237', 'lng' => '-75.5750',
                'desc' => 'Escrituración de proyectos inmobiliarios, fiducias y propiedad horizontal en El Poblado y Ciudad del Río.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Notaría Catorce de Medellín',
                'rep' => 'Juan Jorge Tascón Villa', 'rep_title' => 'Notario Catorce Titular',
                'address' => 'Calle 49B # 64B-61, Medellín, Antioquia',
                'phone' => '(604) 2603062',
                'email' => 'catorcemedellin@supernotariado.gov.co',
                'url' => 'https://www.notaria14medellin.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '6.2564', 'lng' => '-75.5819',
                'desc' => 'Servicios notariales, escrituración pública y autenticaciones en el occidente de Medellín.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Curaduría Urbana Primera de Medellín',
                'rep' => 'Arq. Marco Antonio Jaramillo Ospina', 'rep_title' => 'Curador Urbano Primero',
                'address' => 'Centro Comercial Gran Plaza, Calle 45 # 53-50, Of. 917, Medellín, Antioquia',
                'phone' => '(604) 3229133', 'whatsapp' => '3145917860',
                'email' => 'contacto@curaduria1medellin.com.co',
                'url' => 'https://www.curaduria1medellin.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '6.2454', 'lng' => '-75.5714',
                'desc' => 'Expedición de licencias de construcción, subdivisión y propiedad horizontal en Medellín.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Curaduría Urbana Segunda de Medellín',
                'rep' => 'Arq. Ángela María Restrepo Uribe', 'rep_title' => 'Curadora Urbana Segunda',
                'address' => 'Edificio del Café, Piso 5, Calle 49 # 50-21, Medellín, Antioquia',
                'phone' => '(604) 6047463', 'whatsapp' => '3004681051',
                'email' => 'info@c2medellin.co',
                'url' => 'https://c2medellin.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '6.2491', 'lng' => '-75.5681',
                'desc' => 'Trámites de licenciamiento urbanístico y conceptos de norma del POT de Medellín.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Curaduría Urbana Tercera de Medellín',
                'rep' => 'Ing. Wilmar Adolfo Serna Montoya', 'rep_title' => 'Curador Urbano Tercero',
                'address' => 'C.C. Punto Clave, Calle 27 # 46-70, Local 302, Medellín, Antioquia',
                'phone' => '(604) 4480303', 'whatsapp' => '3012115996',
                'email' => 'contacto@curaduria3medellin.com.co',
                'url' => 'https://curaduria3medellin.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '6.2291', 'lng' => '-75.5735',
                'desc' => 'Licencias de construcción, obra nueva, adecuación y reconocimientos estructurales en Medellín.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Curaduría Urbana Cuarta de Medellín',
                'rep' => 'Dra. Janeth Arango Castaño', 'rep_title' => 'Curadora Urbana Cuarta',
                'address' => 'Edificio Colpatria, Piso 9, Diagonal 50 # 49-84, Medellín, Antioquia',
                'phone' => '(604) 4901397', 'whatsapp' => '3107011548',
                'email' => 'info@curadora4medellin.co',
                'url' => 'https://curadora4medellin.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '6.2504', 'lng' => '-75.5665',
                'desc' => 'Gestión de licencias urbanísticas y vistos buenos de propiedad horizontal en Medellín.',
            ],
            [
                'cat' => 'orip', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'ORIP Medellín — Zona Norte y Zona Sur',
                'nit' => '899999007-0',
                'rep' => 'Registradores Principales de Medellín', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Carrera 49 # 52-141 (Norte) / Carrera 52 # 42-73 (Sur), Medellín, Antioquia',
                'phone' => '(604) 5117090',
                'email' => 'ofiregismedellinnorte@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '6.2518', 'lng' => '-75.5658',
                'desc' => 'Registro de instrumentos públicos y certificados de tradición para matrículas 01N y 001 en Medellín y el Valle de Aburrá.',
            ],
            [
                'cat' => 'lonjas', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'La Lonja — Gremio Inmobiliario de Medellín y Antioquia',
                'nit' => '890905246-5',
                'rep' => 'Federico Estrada García', 'rep_title' => 'Gerente General',
                'address' => 'Calle 5A # 39-194, Torre 3 Piso 7, El Poblado, Medellín, Antioquia',
                'phone' => '(604) 4485678',
                'email' => 'info@lonja.org.co',
                'url' => 'https://www.lonja.org.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '6.2073', 'lng' => '-75.5718',
                'desc' => 'Referente nacional en avalúos corporativos, investigación inmobiliaria y capacitación profesional en Antioquia.',
            ],
            [
                'cat' => 'camaras_comercio', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Cámara de Comercio de Medellín para Antioquia',
                'nit' => '890905080-3',
                'rep' => 'Lina Vélez de Nicholls', 'rep_title' => 'Presidenta Ejecutiva',
                'address' => 'Calle 53 # 45-77, Centro Empresarial El Poblado / Centro, Medellín, Antioquia',
                'phone' => '(604) 3602262',
                'email' => 'contacto@camaramedellin.com.co',
                'url' => 'https://www.camaramedellin.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '6.2513', 'lng' => '-75.5621',
                'desc' => 'Registros públicos y Centro de Conciliación y Arbitraje de Medellín.',
            ],
            [
                'cat' => 'casas_justicia', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Casa de Justicia El Bosque — Medellín',
                'rep' => 'Coordinación Casas de Justicia de Medellín', 'rep_title' => 'Coordinador(a) Municipal',
                'address' => 'Carrera 52 # 71-84, Sector Carabobo Norte, Medellín, Antioquia',
                'phone' => '(604) 3855555',
                'email' => 'atencion.ciudadana@medellin.gov.co',
                'url' => 'https://www.medellin.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '6.2692', 'lng' => '-75.5663',
                'desc' => 'Centro de conciliación, inspecciones de policía y asesoría en conflictos de convivencia y vivienda.',
            ],
            [
                'cat' => 'servicios_publicos', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'EPM — Empresas Públicas de Medellín E.S.P.',
                'nit' => '890904996-1',
                'rep' => 'Gerencia General EPM', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 58 # 42-125, Edificio Inteligente EPM, Medellín, Antioquia',
                'phone' => '(604) 4444115',
                'email' => 'epm@epm.com.co',
                'url' => 'https://www.epm.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m.',
                'lat' => '6.2435', 'lng' => '-75.5764',
                'desc' => 'Servicios integrados de energía, acueducto, alcantarillado y gas natural en el Valle de Aburrá.',
            ],

            // ================= CALI (VALLE DEL CAUCA) =================
            [
                'cat' => 'notarias', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Notaría Primera de Cali',
                'rep' => 'Héctor Enrique Barragán Valencia', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle 11 # 4-30, Edificio Bolívar, Centro, Cali, Valle del Cauca',
                'phone' => '(602) 8838531',
                'email' => 'primeracali@supernotariado.gov.co',
                'url' => 'https://www.notaria1cali.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '3.4519', 'lng' => '-76.5326',
                'desc' => 'Despacho notarial principal del Círculo de Cali para escrituras públicas, hipotecas, sucesiones y propiedad horizontal.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Curaduría Urbana N.° 1 de Cali',
                'rep' => 'Despacho Curaduría Urbana N.° 1 de Cali', 'rep_title' => 'Curador(a) Urbano N.° 1',
                'address' => 'Calle 4A # 35-32, Barrio San Fernando, Cali, Valle del Cauca',
                'phone' => '(602) 5145766', 'whatsapp' => '3153050181',
                'email' => 'contacto@cu1cali.com.co',
                'url' => 'https://cu1cali.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:30 p.m.',
                'lat' => '3.4317', 'lng' => '-76.5441',
                'desc' => 'Expedición de licencias urbanísticas y trámites de construcción en Santiago de Cali.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Curaduría Urbana N.° 2 de Cali',
                'rep' => 'Arq. Gerardo Lozano Victoria', 'rep_title' => 'Curador Urbano N.° 2',
                'address' => 'Avenida 4 Norte # 10N-130, Edificio Paseo Bolívar Of. 201, Barrio Granada, Cali',
                'phone' => '(602) 6536447 / (602) 6686358',
                'email' => 'info@curaduria2cali.com',
                'url' => 'https://www.curaduria2cali.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:30 p.m.',
                'lat' => '3.4573', 'lng' => '-76.5359',
                'desc' => 'Licencias de construcción, subdivisiones y propiedad horizontal en Cali.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Curaduría Urbana N.° 3 de Cali',
                'rep' => 'Despacho Curaduría Urbana N.° 3 de Cali', 'rep_title' => 'Curador(a) Urbano N.° 3',
                'address' => 'Carrera 56 # 1B-261, Cali, Valle del Cauca',
                'phone' => '(602) 5524287',
                'email' => 'info@cu3cali.com',
                'url' => 'https://www.cu3cali.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:30 p.m.',
                'lat' => '3.4092', 'lng' => '-76.5476',
                'desc' => 'Estudio y otorgamiento de licencias urbanísticas y reconocimientos en Santiago de Cali.',
            ],
            [
                'cat' => 'orip', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'ORIP Cali — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Cali', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Carrera 56 # 11A-201, Barrio Santa Anita, Cali, Valle del Cauca',
                'phone' => '(602) 3394911',
                'email' => 'ofiregiscali@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '3.4041', 'lng' => '-76.5422',
                'desc' => 'Oficina de registro para matrículas inmobiliarias 370 del Círculo Registral de Cali.',
            ],
            [
                'cat' => 'lonjas', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Lonja de Propiedad Raíz de Cali y Valle del Cauca',
                'rep' => 'Presidencia Ejecutiva Lonja de Cali', 'rep_title' => 'Presidente Ejecutivo',
                'address' => 'Calle 23N # 3N-57, Barrio Versalles, Cali, Valle del Cauca',
                'phone' => '(602) 6602200',
                'email' => 'info@lonjacali.com',
                'url' => 'https://www.lonjacali.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '3.4628', 'lng' => '-76.5301',
                'desc' => 'Gremio de avaluadores e inmobiliarias del suroccidente colombiano.',
            ],
            [
                'cat' => 'casas_justicia', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Casa de Justicia Alfonso López — Cali',
                'rep' => 'Coordinación Casa de Justicia Cali', 'rep_title' => 'Coordinador(a) Distrital',
                'address' => 'Carrera 7L Bis # 76-00, Barrio Alfonso López, Cali, Valle del Cauca',
                'phone' => '(602) 6627550',
                'email' => 'casasdejusticia@cali.gov.co',
                'url' => 'https://www.cali.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '3.4629', 'lng' => '-76.4841',
                'desc' => 'Resolución alternativa de conflictos, conciliación y orientación jurídica ciudadana en Cali.',
            ],

            // ================= BARRANQUILLA (ATLÁNTICO) =================
            [
                'cat' => 'notarias', 'state' => 'Atlántico', 'city' => 'Barranquilla',
                'name' => 'Notaría Primera de Barranquilla',
                'rep' => 'Carlos José Puche Mogollón', 'rep_title' => 'Notario Primero Titular',
                'address' => 'Calle 40 # 44-30, Centro, Barranquilla, Atlántico',
                'phone' => '(605) 3411234',
                'email' => 'primerabarranquilla@supernotariado.gov.co',
                'url' => 'https://notaria1barranquilla.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '10.9839', 'lng' => '-74.7822',
                'desc' => 'Despacho notarial titular del Círculo de Barranquilla para negocios inmobiliarios y fe pública.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Atlántico', 'city' => 'Barranquilla',
                'name' => 'Curaduría Urbana N.° 1 de Barranquilla',
                'rep' => 'Guillermo Enrique Ávila Barragán', 'rep_title' => 'Curador Urbano N.° 1',
                'address' => 'Vía 40 # 73-290, Locales 15 y 16, Centro de Negocios Mix, Barranquilla',
                'phone' => '(605) 3091679 / (605) 3693555',
                'email' => 'contacto@curaduria1barranquilla.com',
                'url' => 'https://curaduria1barranquilla.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '11.0124', 'lng' => '-74.7916',
                'desc' => 'Licencias de construcción, urbanización y propiedad horizontal en Barranquilla.',
            ],
            [
                'cat' => 'orip', 'state' => 'Atlántico', 'city' => 'Barranquilla',
                'name' => 'ORIP Barranquilla — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Barranquilla', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Carrera 42 # 44-35, Barranquilla, Atlántico',
                'phone' => '(605) 3401475',
                'email' => 'ofiregisbarranquilla@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '10.9857', 'lng' => '-74.7851',
                'desc' => 'Registro de propiedad inmobiliaria y certificados de tradición del círculo de Barranquilla (matrículas 040).',
            ],
            [
                'cat' => 'lonjas', 'state' => 'Atlántico', 'city' => 'Barranquilla',
                'name' => 'Lonja de Propiedad Raíz de Barranquilla',
                'rep' => 'Dirección Ejecutiva Lonja de Barranquilla', 'rep_title' => 'Director(a) Ejecutivo',
                'address' => 'Carrera 53 # 79-279, Oficina 3B, Barranquilla, Atlántico',
                'phone' => '(605) 3566033',
                'email' => 'info@lonjabarranquilla.com',
                'url' => 'https://www.lonjabarranquilla.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:30 p.m.',
                'lat' => '11.0046', 'lng' => '-74.8124',
                'desc' => 'Gremio inmobiliario y de avaluadores del Caribe colombiano.',
            ],

            // ================= BUCARAMANGA (SANTANDER) =================
            [
                'cat' => 'notarias', 'state' => 'Santander', 'city' => 'Bucaramanga',
                'name' => 'Notaría Primera de Bucaramanga',
                'rep' => 'John Marcos Torres Cabezas', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle 35 # 10-35, Oficina 201, Centro, Bucaramanga, Santander',
                'phone' => '(607) 6422211',
                'email' => 'primerabucaramanga@supernotariado.gov.co',
                'url' => 'https://notaria1bucaramanga.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m.',
                'lat' => '7.1193', 'lng' => '-73.1286',
                'desc' => 'Servicios notariales y escrituración inmobiliaria en el Área Metropolitana de Bucaramanga.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Santander', 'city' => 'Bucaramanga',
                'name' => 'Curaduría Urbana N.° 1 de Bucaramanga',
                'rep' => 'Arq. Luis Carlos Parra Salazar', 'rep_title' => 'Curador Urbano N.° 1',
                'address' => 'Calle 36 # 31-39, Centro Empresarial Chicamocha, Locales 101-102, Bucaramanga',
                'phone' => '(607) 6803596', 'whatsapp' => '3162795010',
                'email' => 'curaduriaurbana1@gmail.com',
                'url' => 'https://curaduria1bucaramanga.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '7.1204', 'lng' => '-73.1128',
                'desc' => 'Licencias urbanísticas de construcción y vistos buenos de propiedad horizontal en Bucaramanga.',
            ],
            [
                'cat' => 'orip', 'state' => 'Santander', 'city' => 'Bucaramanga',
                'name' => 'ORIP Bucaramanga — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Bucaramanga', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Carrera 20 # 34-01, Bucaramanga, Santander',
                'phone' => '(607) 6304166',
                'email' => 'ofiregisbucaramanga@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '7.1211', 'lng' => '-73.1225',
                'desc' => 'Registro de matrículas inmobiliarias 300 en Santander.',
            ],
            [
                'cat' => 'casas_justicia', 'state' => 'Santander', 'city' => 'Bucaramanga',
                'name' => 'Casa de Justicia del Norte — Bucaramanga',
                'rep' => 'Coordinación Casa de Justicia Bucaramanga', 'rep_title' => 'Coordinador(a) Municipal',
                'address' => 'Calle 7N # 19-34, Barrio La Juventud, Bucaramanga, Santander',
                'phone' => '(607) 6337000',
                'email' => 'contactenos@bucaramanga.gov.co',
                'url' => 'https://www.bucaramanga.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:00 p.m.',
                'lat' => '7.1455', 'lng' => '-73.1272',
                'desc' => 'Conciliación en equidad y resolución de conflictos vecinales e inmobiliarios en Bucaramanga.',
            ],

            // ================= CARTAGENA (BOLÍVAR) =================
            [
                'cat' => 'notarias', 'state' => 'Bolívar', 'city' => 'Cartagena',
                'name' => 'Notaría Primera de Cartagena',
                'rep' => 'Giovanni Castro', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle de la Moneda # 7-18, Centro Histórico, Cartagena, Bolívar',
                'phone' => '(605) 6643210',
                'email' => 'primeracartagena@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '10.4256', 'lng' => '-75.5498',
                'desc' => 'Despacho notarial del Centro Histórico de Cartagena para escrituración de bienes patrimoniales, turísticos y residenciales.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Bolívar', 'city' => 'Cartagena',
                'name' => 'Curaduría Urbana N.° 1 de Cartagena',
                'rep' => 'Despacho Curaduría Urbana N.° 1 de Cartagena', 'rep_title' => 'Curador(a) Urbano N.° 1',
                'address' => 'Centro, La Matuna, Av. Venezuela, Edif. Banco de Colombia Of. 101, Cartagena',
                'phone' => '(605) 6520431', 'whatsapp' => '3003824713',
                'email' => 'info@curaduria1cartagena.com.co',
                'url' => 'https://curaduria1cartagena.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:30 p.m.',
                'lat' => '10.4237', 'lng' => '-75.5476',
                'desc' => 'Expedición de licencias de construcción, intervención y propiedad horizontal en Cartagena de Indias.',
            ],
            [
                'cat' => 'orip', 'state' => 'Bolívar', 'city' => 'Cartagena',
                'name' => 'ORIP Cartagena — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Cartagena', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Barrio Manga, Avenida Jiménez # 21-150, Cartagena, Bolívar',
                'phone' => '(605) 6604192',
                'email' => 'ofiregiscartagena@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '10.4139', 'lng' => '-75.5378',
                'desc' => 'Oficina de registro para folios de matrícula inmobiliaria 060 en Cartagena y Bolívar.',
            ],

            // ================= EJE CAFETERO (PEREIRA, MANIZALES, ARMENIA) =================
            [
                'cat' => 'notarias', 'state' => 'Risaralda', 'city' => 'Pereira',
                'name' => 'Notaría Primera de Pereira',
                'rep' => 'Julio César Villamil Hernández', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Carrera 7 # 18-37, Edificio Olaya, Centro, Pereira, Risaralda',
                'phone' => '(606) 3351234',
                'email' => 'primerapereira@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.8136', 'lng' => '-75.6946',
                'desc' => 'Notaría principal del Círculo de Pereira para escrituración inmobiliaria en Risaralda.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Risaralda', 'city' => 'Pereira',
                'name' => 'Curaduría Urbana N.° 1 de Pereira',
                'rep' => 'Orlando Bedoya Giraldo', 'rep_title' => 'Curador Urbano N.° 1',
                'address' => 'Calle 19 # 6-48, C.C. Alcides Arévalo, Piso 3 Of. 305, Pereira, Risaralda',
                'phone' => '(606) 3354513', 'whatsapp' => '3156315529',
                'email' => 'curaduria1@curaduria1pereira.com',
                'url' => 'https://curaduria1pereira.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.8139', 'lng' => '-75.6939',
                'desc' => 'Licencias urbanísticas, subdivisión de lotes y propiedad horizontal en Pereira.',
            ],
            [
                'cat' => 'orip', 'state' => 'Risaralda', 'city' => 'Pereira',
                'name' => 'ORIP Pereira — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Pereira', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 19 # 9-75, Pereira, Risaralda',
                'phone' => '(606) 3251076',
                'email' => 'ofiregispereira@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '4.8147', 'lng' => '-75.6975',
                'desc' => 'Registro de propiedad raíz y certificados de tradición (matrículas 290) en Pereira.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Caldas', 'city' => 'Manizales',
                'name' => 'Notaría Primera de Manizales',
                'rep' => 'Jorge Noel Osorio Cardona', 'rep_title' => 'Notario Primero Titular',
                'address' => 'Carrera 22 # 21-26, Centro, Manizales, Caldas',
                'phone' => '(606) 8841234',
                'email' => 'primeramanizales@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m.',
                'lat' => '5.0686', 'lng' => '-75.5174',
                'desc' => 'Despacho notarial principal del Círculo de Manizales, Caldas.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Caldas', 'city' => 'Manizales',
                'name' => 'Curaduría Urbana N.° 1 de Manizales',
                'rep' => 'Ing. Leonardo Fabio Cortés Cortés', 'rep_title' => 'Curador Urbano N.° 1',
                'address' => 'Calle 33B # 20-03, C.C. Fundadores, Nivel -3, Local 9601, Manizales, Caldas',
                'phone' => '(606) 8961726', 'whatsapp' => '3217004352',
                'email' => 'ventanilla@curadorunomanizales.com',
                'url' => 'https://curadorunomanizales.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '5.0659', 'lng' => '-75.5074',
                'desc' => 'Estudio y expedición de licencias urbanísticas y reconocimientos en Manizales.',
            ],
            [
                'cat' => 'orip', 'state' => 'Caldas', 'city' => 'Manizales',
                'name' => 'ORIP Manizales — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Manizales', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 21 # 23-22, Edificio Seguros Atlas, Manizales, Caldas',
                'phone' => '(606) 8841821',
                'email' => 'ofiregismanizales@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '5.0679', 'lng' => '-75.5180',
                'desc' => 'Registro de instrumentos públicos del círculo de Manizales (matrículas 100).',
            ],
            [
                'cat' => 'notarias', 'state' => 'Quindío', 'city' => 'Armenia',
                'name' => 'Notaría Primera de Armenia',
                'rep' => 'Javier Ocampo Cano', 'rep_title' => 'Notario Primero Titular',
                'address' => 'Carrera 14 # 21-39, Centro, Armenia, Quindío',
                'phone' => '(606) 7412345',
                'email' => 'primeraarmenia@supernotariado.gov.co',
                'url' => 'https://notaria1armenia.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '4.5339', 'lng' => '-75.6725',
                'desc' => 'Servicios notariales del Círculo de Armenia para propiedades urbanas, campestres y fincas cafeteras.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Quindío', 'city' => 'Armenia',
                'name' => 'Curaduría Urbana N.° 1 de Armenia',
                'rep' => 'Arq. y Abg. Margarita María Pino Ramírez', 'rep_title' => 'Curadora Urbana N.° 1',
                'address' => 'Calle 18 # 13-34, Centro, Armenia, Quindío',
                'phone' => '(606) 7328210', 'whatsapp' => '3104109810',
                'email' => 'info@curaduria1armenia.com',
                'url' => 'https://curaduria1armenia.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.5364', 'lng' => '-75.6712',
                'desc' => 'Expedición de licencias de construcción, urbanización y reglamentos de propiedad horizontal en Armenia.',
            ],
            [
                'cat' => 'orip', 'state' => 'Quindío', 'city' => 'Armenia',
                'name' => 'ORIP Armenia — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Armenia', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Carrera 16 # 19-30, Armenia, Quindío',
                'phone' => '(606) 7411572',
                'email' => 'ofiregisarmenia@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '4.5349', 'lng' => '-75.6749',
                'desc' => 'Registro de matrículas inmobiliarias 280 del departamento del Quindío.',
            ],

            // ================= NEIVA (HUILA) =================
            [
                'cat' => 'notarias', 'state' => 'Huila', 'city' => 'Neiva',
                'name' => 'Notaría Primera de Neiva',
                'rep' => 'Luis Ignacio Vivas Cedeño', 'rep_title' => 'Notario Primero Titular',
                'address' => 'Calle 7 # 4-65, Centro, Neiva, Huila',
                'phone' => '(608) 8712345',
                'email' => 'primeraneiva@supernotariado.gov.co',
                'url' => 'https://notaria1neiva.com.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m.',
                'lat' => '2.9273', 'lng' => '-75.2898',
                'desc' => 'Despacho notarial principal del Círculo de Neiva, Huila.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Huila', 'city' => 'Neiva',
                'name' => 'Curaduría Urbana N.° 1 de Neiva',
                'rep' => 'Arq. Mauricio Vargas Cuéllar', 'rep_title' => 'Curador Urbano N.° 1',
                'address' => 'Carrera 5 # 9-53, Edificio San Jorge, Interior 105, Neiva, Huila',
                'phone' => '3125002884', 'whatsapp' => '3125002884',
                'email' => 'curador1@curaduria1neiva.com',
                'url' => 'https://curaduria1neiva.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '2.9295', 'lng' => '-75.2891',
                'desc' => 'Licencias urbanísticas de construcción, subdivisión y propiedad horizontal en Neiva.',
            ],
            [
                'cat' => 'orip', 'state' => 'Huila', 'city' => 'Neiva',
                'name' => 'ORIP Neiva — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Neiva', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 8 # 5-48, Neiva, Huila',
                'phone' => '(608) 8713191',
                'email' => 'ofiregisneiva@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '2.9284', 'lng' => '-75.2889',
                'desc' => 'Registro de propiedad raíz y certificados de tradición (matrículas 200) en el Huila.',
            ],

            // ================= VILLAVICENCIO (META) =================
            [
                'cat' => 'notarias', 'state' => 'Meta', 'city' => 'Villavicencio',
                'name' => 'Notaría Primera de Villavicencio',
                'rep' => 'Despacho Notaría Primera de Villavicencio', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle 39 # 31-29, Centro, Villavicencio, Meta',
                'phone' => '(608) 6621234',
                'email' => 'primeravillavicencio@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 7:30 a.m. - 5:00 p.m.',
                'lat' => '4.1518', 'lng' => '-73.6377',
                'desc' => 'Despacho notarial de Villavicencio para compraventa urbana y predios agropecuarios de los Llanos Orientales.',
            ],
            [
                'cat' => 'curadurias', 'state' => 'Meta', 'city' => 'Villavicencio',
                'name' => 'Curaduría Urbana N.° 1 de Villavicencio',
                'rep' => 'Arq. Andrea Yalena Atehortúa Orjuela', 'rep_title' => 'Curadora Urbana N.° 1',
                'address' => 'Avenida 40 # 20-42, Barrio Teusacá, Villavicencio, Meta',
                'phone' => '(608) 6814886', 'whatsapp' => '3223007000',
                'email' => 'contacto@curaduria1villavicencio.com',
                'url' => 'https://curaduria1villavicencio.com',
                'schedule' => 'Lun-Vie 7:30 a.m. - 4:30 p.m.',
                'lat' => '4.1422', 'lng' => '-73.6368',
                'desc' => 'Expedición de licencias de construcción, parcelación y urbanismo en Villavicencio.',
            ],
            [
                'cat' => 'orip', 'state' => 'Meta', 'city' => 'Villavicencio',
                'name' => 'ORIP Villavicencio — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Villavicencio', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 38 # 31-62, Villavicencio, Meta',
                'phone' => '(608) 6624279',
                'email' => 'ofiregisvillavicencio@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '4.1513', 'lng' => '-73.6382',
                'desc' => 'Oficina de registro de instrumentos públicos para el Meta (matrículas 230).',
            ],

            // ================= OTRAS CAPITALES DE COLOMBIA =================
            [
                'cat' => 'notarias', 'state' => 'Magdalena', 'city' => 'Santa Marta',
                'name' => 'Notaría Primera de Santa Marta',
                'rep' => 'Rafael Enrique Manjarrez Mendoza', 'rep_title' => 'Notario Primero Titular',
                'address' => 'Calle 15 # 3-76, Centro Histórico, Santa Marta, Magdalena',
                'phone' => '(605) 4211722',
                'email' => 'primerasantamarta@supernotariado.gov.co',
                'url' => 'https://notaria1santamarta.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '11.2439', 'lng' => '-74.2116',
                'desc' => 'Despacho notarial titular del Círculo de Santa Marta para inmuebles turísticos, hoteleros y residenciales.',
            ],
            [
                'cat' => 'orip', 'state' => 'Magdalena', 'city' => 'Santa Marta',
                'name' => 'ORIP Santa Marta — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Santa Marta', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Carrera 4 # 24-40, Santa Marta, Magdalena',
                'phone' => '(605) 4213188',
                'email' => 'ofiregissantamarta@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '11.2392', 'lng' => '-74.2102',
                'desc' => 'Oficina de registro de propiedad raíz de Santa Marta y Magdalena (matrículas 080).',
            ],
            [
                'cat' => 'notarias', 'state' => 'Norte de Santander', 'city' => 'Cúcuta',
                'name' => 'Notaría Primera de Cúcuta',
                'rep' => 'Despacho Notaría Primera de Cúcuta', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Avenida 4 # 10-48, Centro, Cúcuta, Norte de Santander',
                'phone' => '(607) 5712855',
                'email' => 'primeracucuta@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '7.8891', 'lng' => '-72.5028',
                'desc' => 'Escrituración pública, hipotecas y trámites de propiedad raíz en San José de Cúcuta.',
            ],
            [
                'cat' => 'orip', 'state' => 'Norte de Santander', 'city' => 'Cúcuta',
                'name' => 'ORIP Cúcuta — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Cúcuta', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Avenida 0 # 9-25, Cúcuta, Norte de Santander',
                'phone' => '(607) 5716678',
                'email' => 'ofiregiscucuta@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '7.8902', 'lng' => '-72.4981',
                'desc' => 'Oficina de registro de instrumentos públicos de Cúcuta (matrículas 260).',
            ],
            [
                'cat' => 'notarias', 'state' => 'Nariño', 'city' => 'Pasto',
                'name' => 'Notaría Primera de Pasto',
                'rep' => 'Mabel Martínez Vargas', 'rep_title' => 'Notaria Primera Titular',
                'address' => 'Calle 19 # 22-45, Frente a la Iglesia Cristo Rey, Pasto, Nariño',
                'phone' => '(602) 7235081',
                'email' => 'primerapasto@supernotariado.gov.co',
                'url' => 'https://notaria1pasto.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '1.2141', 'lng' => '-77.2797',
                'desc' => 'Notaría titular del Círculo de San Juan de Pasto, Nariño.',
            ],
            [
                'cat' => 'orip', 'state' => 'Nariño', 'city' => 'Pasto',
                'name' => 'ORIP Pasto — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Pasto', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 18 # 23-24, Pasto, Nariño',
                'phone' => '(602) 7235611',
                'email' => 'ofiregispasto@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '1.2134', 'lng' => '-77.2782',
                'desc' => 'Registro de matrículas inmobiliarias 240 en el departamento de Nariño.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Boyacá', 'city' => 'Tunja',
                'name' => 'Notaría Primera de Tunja',
                'rep' => 'Orlando Efrén Cuervo Pinzón', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Carrera 10 # 20-50, Centro, Tunja, Boyacá',
                'phone' => '(608) 7422156',
                'email' => 'primeratunja@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '5.5353', 'lng' => '-73.3615',
                'desc' => 'Servicios notariales y escrituración inmobiliaria en Tunja, Boyacá.',
            ],
            [
                'cat' => 'orip', 'state' => 'Boyacá', 'city' => 'Tunja',
                'name' => 'ORIP Tunja — Oficina de Registro de Instrumentos Públicos',
                'nit' => '899999007-0',
                'rep' => 'Registrador Principal de Tunja', 'rep_title' => 'Registrador Principal ORIP',
                'address' => 'Calle 20 # 9-54, Tunja, Boyacá',
                'phone' => '(608) 7422312',
                'email' => 'ofiregistunja@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.',
                'lat' => '5.5349', 'lng' => '-73.3621',
                'desc' => 'Oficina de registro de instrumentos públicos del círculo de Tunja (matrículas 070).',
            ],
            [
                'cat' => 'notarias', 'state' => 'Córdoba', 'city' => 'Montería',
                'name' => 'Notaría Primera de Montería',
                'rep' => 'Despacho Notaría Primera de Montería', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle 29 # 3-44, Centro, Montería, Córdoba',
                'phone' => '(604) 7823110',
                'email' => 'primeramonteria@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '8.7559', 'lng' => '-75.8878',
                'desc' => 'Escrituración de predios urbanos y ganaderos en Montería y Córdoba.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Cauca', 'city' => 'Popayán',
                'name' => 'Notaría Primera de Popayán',
                'rep' => 'Despacho Notaría Primera de Popayán', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle 4 # 6-72, Sector Histórico, Popayán, Cauca',
                'phone' => '(602) 8241362',
                'email' => 'primerapopayan@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '2.4419', 'lng' => '-76.6063',
                'desc' => 'Despacho notarial principal del Círculo de Popayán, Cauca.',
            ],
            [
                'cat' => 'notarias', 'state' => 'Cesar', 'city' => 'Valledupar',
                'name' => 'Notaría Primera de Valledupar',
                'rep' => 'Despacho Notaría Primera de Valledupar', 'rep_title' => 'Notario Primero del Círculo',
                'address' => 'Calle 16 # 7-42, Centro, Valledupar, Cesar',
                'phone' => '(605) 5742318',
                'email' => 'primeravalledupar@supernotariado.gov.co',
                'url' => 'https://www.supernotariado.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 5:00 p.m.',
                'lat' => '10.4742', 'lng' => '-73.2496',
                'desc' => 'Escrituración inmobiliaria y fe pública en Valledupar, Cesar.',
            ],
        ];
    }

    /**
     * Bloque 3: Entidades de Entorno Urbano (Supermercados, Droguerías, Clínicas, Bombas de Gasolina,
     * Centros Comerciales, Bancos, Universidades, Colegios, Parques, Aeropuertos/Terminales, Policía/CAI y Gimnasios).
     *
     * @return array<int, array<string, mixed>>
     */
    protected function nearbyEntornoCatalog(): array
    {
        return [
            // ================= SUPERMERCADOS E HIPERMERCADOS =================
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Mercacentro No. 1 (Centro)',
                'nit' => '809004966-1', 'rep' => 'Grupo Empresarial Mercacentro', 'rep_title' => 'Administración de Punto',
                'address' => 'Carrera 1 # 13-71, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 5151438', 'url' => 'https://www.mercacentro.com',
                'schedule' => 'Todos los días 7:00 a.m. - 9:00 p.m.', 'lat' => '4.4426', 'lng' => '-75.2392',
                'desc' => 'Supermercado tradicional ibaguereño en el corazón comercial del centro de Ibagué.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Mercacentro No. 4 (Avenida Guabinal)',
                'nit' => '809004966-1', 'rep' => 'Grupo Empresarial Mercacentro', 'rep_title' => 'Administración de Punto',
                'address' => 'Avenida Guabinal con Calle 53, Ibagué, Tolima',
                'phone' => '(608) 5152424', 'url' => 'https://www.mercacentro.com',
                'schedule' => 'Todos los días 7:00 a.m. - 9:30 p.m.', 'lat' => '4.4437', 'lng' => '-75.2072',
                'desc' => 'Hipermercado Mercacentro de gran formato sobre la Avenida Guabinal.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Mercacentro No. 5 (El Jardín)',
                'nit' => '809004966-1', 'rep' => 'Grupo Empresarial Mercacentro', 'rep_title' => 'Administración de Punto',
                'address' => 'Carrera 5 con Calle 100 Esquina, Barrio Jardín, Ibagué, Tolima',
                'phone' => '(608) 5152358', 'url' => 'https://www.mercacentro.com',
                'schedule' => 'Todos los días 7:00 a.m. - 9:30 p.m.', 'lat' => '4.4419', 'lng' => '-75.1786',
                'desc' => 'Supermercado Mercacentro del corredor norte Carrera Quinta — El Jardín.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Mercacentro No. 10 — El Poblado (Sede Principal)',
                'nit' => '809004966-1', 'rep' => 'Dirección General Mercacentro', 'rep_title' => 'Gerencia General',
                'address' => 'Carrera 16 Sur # 96-48, Sector El Poblado / Mirolindo, Ibagué, Tolima',
                'phone' => '(608) 5152424', 'url' => 'https://www.mercacentro.com',
                'schedule' => 'Todos los días 7:00 a.m. - 10:00 p.m.', 'lat' => '4.4216', 'lng' => '-75.1748',
                'desc' => 'Hipermercado y centro logístico principal de Mercacentro en la zona de expansión sur-oriental de Ibagué.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Almacenes Éxito Ibagué (Calle 80)',
                'nit' => '890900608-9', 'rep' => 'Grupo Éxito S.A.', 'rep_title' => 'Gerente de Almacén',
                'address' => 'Calle 80 # 19-148, Sector Mirolindo / Calle 80, Ibagué, Tolima',
                'phone' => '018000 428800', 'url' => 'https://www.exito.com',
                'schedule' => 'Todos los días 7:30 a.m. - 9:30 p.m.', 'lat' => '4.4326', 'lng' => '-75.1889',
                'desc' => 'Hipermercado Éxito de Ibagué con mercado, hogar, tecnología y plazoleta de comidas.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Supermercados Metro Ibagué (Mirolindo)',
                'nit' => '900155107-1', 'rep' => 'Cencosud Colombia S.A.', 'rep_title' => 'Gerente de Tienda',
                'address' => 'Avenida Mirolindo con Calle 60, Ibagué, Tolima',
                'phone' => '018000 120320', 'url' => 'https://www.tiendasmetro.co',
                'schedule' => 'Todos los días 7:00 a.m. - 9:30 p.m.', 'lat' => '4.4342', 'lng' => '-75.2028',
                'desc' => 'Hipermercado Metro de Cencosud ubicado en zona estratégica de Mirolindo y Calle 60.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Surtiplaza Acqua y El Salado (Ibagué)',
                'rep' => 'Administración Surtiplaza Ibagué', 'rep_title' => 'Gerente Regional',
                'address' => 'Calle 60 # 8-37 (Acqua) / Barrio El Salado, Ibagué, Tolima',
                'phone' => '(608) 2795171', 'url' => 'https://www.surtiplaza.co',
                'schedule' => 'Todos los días 7:00 a.m. - 9:30 p.m.', 'lat' => '4.4424', 'lng' => '-75.2036',
                'desc' => 'Cadena regional de supermercados con amplia oferta de mercado fresco y abarrotes.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Supertiendas Olímpica Ibagué',
                'nit' => '890107487-3', 'rep' => 'Olímpica S.A.', 'rep_title' => 'Administración de Punto',
                'address' => 'Carrera 5 # 37-15 / Sector Cádiz y Jordán, Ibagué, Tolima',
                'phone' => '018000 510510', 'url' => 'https://www.olimpica.com',
                'schedule' => 'Todos los días 7:00 a.m. - 9:30 p.m.', 'lat' => '4.4407', 'lng' => '-75.2202',
                'desc' => 'Supermercado y droguería Olímpica en Ibagué.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Tiendas D1 — Red Urbana Ibagué',
                'nit' => '900276962-1', 'rep' => 'D1 S.A.S.', 'rep_title' => 'Gerencia Regional Tolima',
                'address' => 'Sedes en La Pola, Cádiz, Piedra Pintada, Jordán, Samaria y Salado, Ibagué',
                'phone' => '018000 120201', 'url' => 'https://tiendasd1.com',
                'schedule' => 'Todos los días 8:00 a.m. - 9:00 p.m.', 'lat' => '4.4431', 'lng' => '-75.2195',
                'desc' => 'Tiendas de descuento duro (hard discount) presentes en la mayoría de barrios residenciales de Ibagué.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Tiendas Ara — Red Urbana Ibagué',
                'nit' => '900480569-0', 'rep' => 'Jerónimo Martins Colombia S.A.S.', 'rep_title' => 'Gerencia Regional',
                'address' => 'Sedes en Piedra Pintada, La Samaria, Ambalá, Jordán y Picaleña, Ibagué',
                'phone' => '018000 521888', 'url' => 'https://aratiendas.com',
                'schedule' => 'Todos los días 7:00 a.m. - 9:00 p.m.', 'lat' => '4.4362', 'lng' => '-75.1820',
                'desc' => 'Tiendas de proximidad con panadería, frutas, verduras y canasta familiar en Ibagué.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Tiendas Ísimo — Ibagué',
                'rep' => 'Planeta Rica / Grupo Olímpica', 'rep_title' => 'Administración Regional',
                'address' => 'Corredores Carrera 5, Avenida Ambalá y Jordán, Ibagué, Tolima',
                'phone' => '018000 510510', 'url' => 'https://www.tiendasisimo.com',
                'schedule' => 'Todos los días 7:30 a.m. - 9:00 p.m.', 'lat' => '4.4420', 'lng' => '-75.2121',
                'desc' => 'Supermercados de conveniencia y precios bajos en sectores residenciales.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Homecenter & Constructor Ibagué',
                'nit' => '800242106-2', 'rep' => 'Sodimac Colombia S.A.', 'rep_title' => 'Gerente de Tienda',
                'address' => 'Avenida Mirolindo con Calle 64, Ibagué, Tolima',
                'phone' => '018000 127373', 'url' => 'https://www.homecenter.com.co',
                'schedule' => 'Lun-Sáb 7:00 a.m. - 8:30 p.m. · Dom 8:00 a.m. - 8:00 p.m.', 'lat' => '4.4317', 'lng' => '-75.1983',
                'desc' => 'Gran superficie de mejoramiento del hogar, acabados, ferretería y remodelación de inmuebles.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Éxito Wow Country / Carulla — Bogotá',
                'nit' => '890900608-9', 'rep' => 'Grupo Éxito S.A.', 'rep_title' => 'Gerencia Regional Bogotá',
                'address' => 'Calle 134 # 9-51, Bogotá D.C.',
                'phone' => '018000 428800', 'url' => 'https://www.exito.com',
                'schedule' => 'Todos los días 7:00 a.m. - 10:00 p.m.', 'lat' => '4.7155', 'lng' => '-74.0347',
                'desc' => 'Hipermercado insignia de Grupo Éxito en el norte de Bogotá.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Éxito Wow Envigado / El Poblado — Medellín',
                'nit' => '890900608-9', 'rep' => 'Grupo Éxito S.A.', 'rep_title' => 'Gerencia Regional Antioquia',
                'address' => 'Calle 10 # 43E-135, El Poblado, Medellín, Antioquia',
                'phone' => '(604) 6049696', 'url' => 'https://www.exito.com',
                'schedule' => 'Todos los días 7:00 a.m. - 10:00 p.m.', 'lat' => '6.2108', 'lng' => '-75.5731',
                'desc' => 'Supermercado de gran superficie en El Poblado, Medellín.',
            ],
            [
                'cat' => 'supermercados', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Supermercados Jumbo / PriceSmart — Cali',
                'nit' => '900155107-1', 'rep' => 'Cencosud / PriceSmart Cali', 'rep_title' => 'Gerencia Regional',
                'address' => 'Avenida 6N # 37N-25, Chipichape, Cali, Valle del Cauca',
                'phone' => '018000 120320', 'url' => 'https://www.tiendasjumbo.co',
                'schedule' => 'Todos los días 7:00 a.m. - 9:30 p.m.', 'lat' => '3.4763', 'lng' => '-76.5276',
                'desc' => 'Hipermercado de referencia en el norte de Santiago de Cali.',
            ],

            // ================= DROGUERÍAS Y FARMACIAS =================
            [
                'cat' => 'droguerias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Droguerías Cruz Verde — Ibagué (Cádiz / La Estación)',
                'nit' => '800149695-1', 'rep' => 'Droguerías y Farmacias Cruz Verde S.A.S.', 'rep_title' => 'Administración Regional',
                'address' => 'Carrera 5 # 32-12 (Cádiz) y Calle 60 # 12-223 (C.C. La Estación), Ibagué, Tolima',
                'phone' => '018000 910545', 'url' => 'https://www.cruzverde.com.co',
                'schedule' => 'Todos los días 7:00 a.m. - 10:00 p.m.', 'lat' => '4.4402', 'lng' => '-75.2225',
                'desc' => 'Cadena farmacéutica nacional con dispensación de medicamentos, dermocosmética y servicio a domicilio.',
            ],
            [
                'cat' => 'droguerias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Farmatodo — Ibagué (Calle 60 / Av. Quinta)',
                'nit' => '900205107-8', 'rep' => 'Farmatodo Colombia S.A.', 'rep_title' => 'Gerente de Tienda',
                'address' => 'Carrera 5 con Calle 60, Sector Milla de Oro, Ibagué, Tolima',
                'phone' => '018000 126162', 'url' => 'https://www.farmatodo.com.co',
                'schedule' => 'Abierto 24 horas (sedes principales)', 'lat' => '4.4393', 'lng' => '-75.2039',
                'desc' => 'Farmacia de autoservicio 24 horas con medicamentos, cuidado personal y conveniencia.',
            ],
            [
                'cat' => 'droguerias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Drogas La Rebaja — Ibagué (24 Horas)',
                'nit' => '890300318-1', 'rep' => 'Copservir / La Rebaja', 'rep_title' => 'Administración de Punto',
                'address' => 'Carrera 3 # 12-40 (Centro) / Carrera 5 # 37-30 / Jordán, Ibagué, Tolima',
                'phone' => '(608) 2610101', 'url' => 'https://www.larebajavirtual.com',
                'schedule' => 'Servicio 24 horas en puntos principales', 'lat' => '4.4435', 'lng' => '-75.2409',
                'desc' => 'Red de droguerías con amplia cobertura barrial y servicio domiciliario nocturno en Ibagué.',
            ],
            [
                'cat' => 'droguerias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Droguería Colsubsidio — Ibagué',
                'nit' => '860007336-1', 'rep' => 'Colsubsidio', 'rep_title' => 'Administración Regional',
                'address' => 'Carrera 5 # 41-55, Sector Cádiz / Piedra Pintada, Ibagué, Tolima',
                'phone' => '018000 910500', 'url' => 'https://www.drogueriascolsubsidio.com',
                'schedule' => 'Lun-Sáb 7:00 a.m. - 9:00 p.m.', 'lat' => '4.4414', 'lng' => '-75.2173',
                'desc' => 'Farmacia institucional con entregas EPS y venta al público.',
            ],
            [
                'cat' => 'droguerias', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Droguería Pasteur — Ibagué',
                'rep' => 'Farmacias Pasteur S.A.S.', 'rep_title' => 'Administración de Punto',
                'address' => 'Carrera 5 # 30-18, Barrio Cádiz, Ibagué, Tolima',
                'phone' => '018000 510010', 'url' => 'https://www.farmaciaspasteur.com.co',
                'schedule' => 'Todos los días 7:00 a.m. - 9:00 p.m.', 'lat' => '4.4406', 'lng' => '-75.2241',
                'desc' => 'Droguería en la zona médica de Cádiz cercana a clínicas y consultorios.',
            ],
            [
                'cat' => 'droguerias', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Farmatodo / Droguerías Cafam — Bogotá',
                'rep' => 'Red Farmacéutica Bogotá', 'rep_title' => 'Administración',
                'address' => 'Calle 85 # 15-30, Bogotá D.C.',
                'phone' => '(601) 3077011', 'url' => 'https://www.drogueriascafam.com.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.6708', 'lng' => '-74.0546',
                'desc' => 'Servicio farmacéutico permanente 24 horas en el norte de Bogotá.',
            ],

            // ================= CLÍNICAS Y HOSPITALES =================
            [
                'cat' => 'clinicas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Clínica Tolima S.A.',
                'nit' => '890700297-9', 'rep' => 'Gerencia General Clínica Tolima', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 1 # 12-22, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 2708000', 'url' => 'https://www.clinicatolima.com',
                'schedule' => 'Urgencias 24 horas · Consulta externa Lun-Sáb', 'lat' => '4.4436', 'lng' => '-75.2400',
                'desc' => 'Institución hospitalaria de alta complejidad y urgencias 24 horas en el centro de Ibagué.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Clínica Medicádiz — Sede Cádiz',
                'nit' => '900370620-4', 'rep' => 'Gerencia General Medicádiz S.A.S.', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 5 # 31-114, Barrio Cádiz, Ibagué, Tolima',
                'phone' => '(608) 2650573 / (608) 2739857', 'url' => 'https://www.medicadiz.co',
                'schedule' => 'Atención 24 horas', 'lat' => '4.4399', 'lng' => '-75.2231',
                'desc' => 'Clínica privada de mediana y alta complejidad en la zona médica de Cádiz.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Clínica Medicádiz — Sede La Samaria',
                'nit' => '900370620-4', 'rep' => 'Gerencia General Medicádiz S.A.S.', 'rep_title' => 'Director(a) Sede Samaria',
                'address' => 'Carrera 12 Sur # 93-21, Barrio La Samaria, Ibagué, Tolima',
                'phone' => '(608) 2771186 / (608) 2596422', 'url' => 'https://www.medicadiz.co',
                'schedule' => 'Urgencias y hospitalización 24 horas', 'lat' => '4.4241', 'lng' => '-75.1778',
                'desc' => 'Moderna sede hospitalaria de alta complejidad en el sector de La Samaria, Ibagué.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Hospital Federico Lleras Acosta E.S.E. (Sede La Francia)',
                'nit' => '890706833-9', 'rep' => 'Gerencia Hospital Federico Lleras Acosta', 'rep_title' => 'Gerente General',
                'address' => 'Calle 33 # 4A-50, Barrio La Francia, Ibagué, Tolima',
                'phone' => '(608) 2739805 / (608) 2739806', 'url' => 'https://www.hflleras.gov.co',
                'schedule' => 'Urgencias 24 horas', 'lat' => '4.4375', 'lng' => '-75.2215',
                'desc' => 'Principal hospital público de tercer y cuarto nivel del departamento del Tolima.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Clínica Avidanti Ibagué',
                'nit' => '901189871-0', 'rep' => 'Dirección Médica Avidanti Ibagué', 'rep_title' => 'Gerente de Sede',
                'address' => 'Calle 103 # 20-80 Sur, Fracción Aparco, Vía Picaleña, Ibagué, Tolima',
                'phone' => '(608) 2770702 / (608) 2739880', 'url' => 'https://www.avidanti.com',
                'schedule' => 'Urgencias y UCI 24 horas', 'lat' => '4.4158', 'lng' => '-75.1669',
                'desc' => 'Clínica de alta complejidad especializada en cardiología, neurocirugía y trauma en la vía a Picaleña.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Clínica Ibagué S.A.',
                'rep' => 'Gerencia Clínica Ibagué', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 5 # 37-04, Barrio Magisterio / Cádiz, Ibagué, Tolima',
                'phone' => '(608) 2641515', 'url' => 'https://www.clinicaibague.com',
                'schedule' => 'Urgencias 24 horas', 'lat' => '4.4408', 'lng' => '-75.2201',
                'desc' => 'Clínica de urgencias, consulta especializada y cirugía sobre la Carrera Quinta.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Clínica Nuestra Ibagué',
                'rep' => 'Gerencia Clínica Nuestra', 'rep_title' => 'Director(a) Médico',
                'address' => 'Avenida Guabinal con Calle 60, Ibagué, Tolima',
                'phone' => '(608) 2770990', 'url' => 'https://www.clinicanuestra.com',
                'schedule' => 'Atención 24 horas', 'lat' => '4.4446', 'lng' => '-75.2029',
                'desc' => 'Centro hospitalario y de urgencias ubicado en el corredor de la Avenida Guabinal.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Hospital Universitario Fundación Santa Fe de Bogotá',
                'nit' => '860037950-2', 'rep' => 'Henry Gallardo', 'rep_title' => 'Director General',
                'address' => 'Calle 119 # 7-75, Usaquén, Bogotá D.C.',
                'phone' => '(601) 6030303', 'url' => 'https://www.fundacionsantafedebogota.com',
                'schedule' => 'Urgencias 24 horas', 'lat' => '4.6941', 'lng' => '-74.0319',
                'desc' => 'Hospital universitario de referencia internacional en Bogotá.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Hospital Pablo Tobón Uribe — Medellín',
                'nit' => '890901826-2', 'rep' => 'Dirección General HPTU', 'rep_title' => 'Director General',
                'address' => 'Calle 78B # 69-240, Robledo, Medellín, Antioquia',
                'phone' => '(604) 4459000', 'url' => 'https://www.hptu.org.co',
                'schedule' => 'Urgencias 24 horas', 'lat' => '6.2781', 'lng' => '-75.5798',
                'desc' => 'Hospital de alta complejidad líder en Antioquia.',
            ],
            [
                'cat' => 'clinicas', 'state' => 'Valle del Cauca', 'city' => 'Cali',
                'name' => 'Fundación Valle del Lili / Centro Médico Imbanaco — Cali',
                'nit' => '890324177-5', 'rep' => 'Dirección Médica Valle del Lili', 'rep_title' => 'Director General',
                'address' => 'Carrera 98 # 18-49, Cali, Valle del Cauca',
                'phone' => '(602) 3319090', 'url' => 'https://valledellili.org',
                'schedule' => 'Urgencias 24 horas', 'lat' => '3.3725', 'lng' => '-76.5262',
                'desc' => 'Complejo hospitalario de alta complejidad referente en Latinoamérica.',
            ],

            // ================= ESTACIONES DE SERVICIO Y BOMBAS DE GASOLINA =================
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Terpel Mirolindo (Ibagué)',
                'nit' => '830095213-0', 'rep' => 'Organización Terpel S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Avenida Mirolindo con Calle 60, Ibagué, Tolima',
                'phone' => '018000 518555', 'url' => 'https://www.terpel.com',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4337', 'lng' => '-75.2016',
                'desc' => 'Estación de servicio Terpel con gasolina corriente, extra, ACPM, GNV y tienda Altoque 24 horas.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Terpel El Jardín (Ibagué)',
                'nit' => '830095213-0', 'rep' => 'Organización Terpel S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Carrera 5 # 103-10, Sector Jardín / Salado, Ibagué, Tolima',
                'phone' => '018000 518555', 'url' => 'https://www.terpel.com',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4430', 'lng' => '-75.1746',
                'desc' => 'Bomba de gasolina Terpel en el eje vial norte hacia El Salado y Alvarado.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Primax Carrera Quinta (Ibagué)',
                'nit' => '860002554-8', 'rep' => 'Primax Colombia S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Carrera 5 # 42-05, Sector Piedra Pintada, Ibagué, Tolima',
                'phone' => '018000 110110', 'url' => 'https://primax.com.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4415', 'lng' => '-75.2163',
                'desc' => 'Estación de servicio Primax con combustibles aditivados G-Prix y tienda Listo!.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Primax Picaleña / Vía Aeropuerto (Ibagué)',
                'nit' => '860002554-8', 'rep' => 'Primax Colombia S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Vía Picaleña Km 3, Sector Arboleda del Campestre, Ibagué, Tolima',
                'phone' => '018000 110110', 'url' => 'https://primax.com.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4170', 'lng' => '-75.1544',
                'desc' => 'Bomba de gasolina estratégica en la salida hacia Bogotá, Aeropuerto Perales y Parque Deportivo.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Biomax Avenida Ambalá (Ibagué)',
                'nit' => '830136799-1', 'rep' => 'Biomax Biocombustibles S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Avenida Ambalá con Calle 60, Ibagué, Tolima',
                'phone' => '018000 112629', 'url' => 'https://www.biomax.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4494', 'lng' => '-75.2039',
                'desc' => 'Estación de servicio Biomax en el corredor de la Avenida Ambalá.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Texaco Calle 37 (Ibagué)',
                'rep' => 'Chevron / Texaco Colombia', 'rep_title' => 'Administración de Estación',
                'address' => 'Calle 37 con Carrera 5, Ibagué, Tolima',
                'phone' => '018000 110025', 'url' => 'https://www.texaco.com.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4408', 'lng' => '-75.2206',
                'desc' => 'Bomba de gasolina Texaco con combustible Techron en el sector céntrico de la Calle 37.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Petrobras Variante Ibagué',
                'rep' => 'Petrobras Colombia Combustibles S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Variante Ibagué — Glorieta Mirolindo / Boquerón, Ibagué, Tolima',
                'phone' => '018000 112202', 'url' => 'https://www.petrobras.com.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4201', 'lng' => '-75.2094',
                'desc' => 'Estación de servicio para tráfico liviano y pesado sobre la Variante de Ibagué.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'EDS Zeuss Carrera Quinta (Ibagué)',
                'rep' => 'Zeuss Petroleum S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Carrera 5 # 25-40, Sector Estación / Centro, Ibagué, Tolima',
                'phone' => '018000 415555', 'url' => 'https://www.zeuss.com.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4405', 'lng' => '-75.2288',
                'desc' => 'Bomba de gasolina y centro de lubricación en el corredor tradicional de Ibagué.',
            ],
            [
                'cat' => 'gasolineras', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'EDS Terpel Autopista Norte — Bogotá',
                'nit' => '830095213-0', 'rep' => 'Organización Terpel S.A.', 'rep_title' => 'Administración de Estación',
                'address' => 'Autopista Norte # 127-50, Bogotá D.C.',
                'phone' => '018000 518555', 'url' => 'https://www.terpel.com',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.7073', 'lng' => '-74.0537',
                'desc' => 'Estación de servicio 24 horas y carga eléctrica Voltex en el norte de Bogotá.',
            ],

            // ================= CENTROS COMERCIALES =================
            [
                'cat' => 'centros_comerciales', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Centro Comercial La Estación (Ibagué)',
                'rep' => 'Gerencia Centro Comercial La Estación', 'rep_title' => 'Gerente General',
                'address' => 'Calle 60 # 12-223, Ibagué, Tolima',
                'phone' => '(608) 2707536', 'whatsapp' => '3158339124',
                'url' => 'https://laestacioncentrocomercial.com',
                'schedule' => 'Todos los días 9:00 a.m. - 9:00 p.m.', 'lat' => '4.4379', 'lng' => '-75.2007',
                'desc' => 'Principal centro comercial de Ibagué en la Milla de Oro con cines, bancos, restaurantes y marcas internacionales.',
            ],
            [
                'cat' => 'centros_comerciales', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Centro Comercial Multicentro (Ibagué)',
                'rep' => 'Gerencia Centro Comercial Multicentro', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 5 # 60-123, Ibagué, Tolima',
                'phone' => '(608) 2743366', 'whatsapp' => '3176669457',
                'url' => 'https://multicentroibague.com',
                'schedule' => 'Todos los días 9:00 a.m. - 9:00 p.m.', 'lat' => '4.4388', 'lng' => '-75.2030',
                'desc' => 'Centro comercial tradicional en la Calle 60 con Carrera Quinta, bancos, cine, gimnasio y gastronomía.',
            ],
            [
                'cat' => 'centros_comerciales', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Acqua Power Center — World Trade Center Ibagué',
                'rep' => 'Gerencia Acqua Power Center', 'rep_title' => 'Gerente General',
                'address' => 'Calle 60 # 8-37, Avenida Guabinal con Calle 60, Ibagué, Tolima',
                'phone' => '(608) 2795171', 'url' => 'https://acquapowercenter.com',
                'schedule' => 'Todos los días 9:00 a.m. - 9:00 p.m.', 'lat' => '4.4424', 'lng' => '-75.2036',
                'desc' => 'Complejo comercial, empresarial y hotelero (Sonesta) en el corazón de la Milla de Oro de Ibagué.',
            ],
            [
                'cat' => 'centros_comerciales', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Centro Comercial Arkacentro (Ibagué)',
                'rep' => 'Administración C.C. Arkacentro', 'rep_title' => 'Administrador(a)',
                'address' => 'Carrera 5 con Calle 69, Ibagué, Tolima',
                'phone' => '(608) 2746200', 'url' => 'https://www.arkacentro.com',
                'schedule' => 'Todos los días 8:00 a.m. - 8:30 p.m.', 'lat' => '4.4381', 'lng' => '-75.1965',
                'desc' => 'Centro comercial y empresarial del sector Jordán / Niza en Ibagué.',
            ],
            [
                'cat' => 'centros_comerciales', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Centro Comercial Combeima (Ibagué)',
                'rep' => 'Administración C.C. Combeima', 'rep_title' => 'Administrador(a)',
                'address' => 'Carrera 3 # 12-54, Barrio Centro, Ibagué, Tolima',
                'phone' => '(608) 2612100', 'url' => 'https://www.facebook.com/cccombeima',
                'schedule' => 'Lun-Sáb 8:00 a.m. - 7:30 p.m.', 'lat' => '4.4435', 'lng' => '-75.2407',
                'desc' => 'Tradicional centro comercial en el paseo peatonal de la Carrera Tercera.',
            ],
            [
                'cat' => 'centros_comerciales', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Centro Comercial Andino / Unicentro — Bogotá',
                'rep' => 'Administración C.C. Andino', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 11 # 82-71, Zona Rosa, Bogotá D.C.',
                'phone' => '(601) 6213111', 'url' => 'https://www.centroandino.com.co',
                'schedule' => 'Todos los días 10:00 a.m. - 9:00 p.m.', 'lat' => '4.6669', 'lng' => '-74.0527',
                'desc' => 'Referente comercial y de alta valorización inmobiliaria en la Zona T de Bogotá.',
            ],
            [
                'cat' => 'centros_comerciales', 'state' => 'Antioquia', 'city' => 'Medellín',
                'name' => 'Parque Comercial El Tesoro / Santafé — Medellín',
                'rep' => 'Gerencia El Tesoro', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 25A # 1A Sur-45, El Poblado, Medellín, Antioquia',
                'phone' => '(604) 3211010', 'url' => 'https://eltesoro.com.co',
                'schedule' => 'Todos los días 10:00 a.m. - 9:00 p.m.', 'lat' => '6.1973', 'lng' => '-75.5587',
                'desc' => 'Principal parque comercial de El Poblado en Medellín.',
            ],

            // ================= BANCOS Y ENTIDADES FINANCIERAS (IBAGUÉ) =================
            [
                'cat' => 'bancos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Bancolombia — Sucursal Principal Ibagué',
                'nit' => '890903938-8', 'rep' => 'Gerencia Regional Tolima Bancolombia', 'rep_title' => 'Gerente de Oficina',
                'address' => 'Carrera 3 # 14-10 (Centro) y C.C. La Estación / Multicentro, Ibagué, Tolima',
                'phone' => '018000 912345', 'url' => 'https://www.bancolombia.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m. · Sáb (C.C.) 9:00 a.m. - 1:00 p.m.', 'lat' => '4.4424', 'lng' => '-75.2397',
                'desc' => 'Oficinas bancarias con asesoría de crédito hipotecario, leasing habitacional y pagos inmobiliarios.',
            ],
            [
                'cat' => 'bancos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Banco Davivienda — Sede Principal Ibagué',
                'nit' => '860034313-7', 'rep' => 'Gerencia Regional Davivienda Tolima', 'rep_title' => 'Gerente de Oficina',
                'address' => 'Carrera 3 # 11-55 (Centro) y Calle 60 C.C. Multicentro, Ibagué, Tolima',
                'phone' => '018000 123838', 'url' => 'https://www.davivienda.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.', 'lat' => '4.4441', 'lng' => '-75.2414',
                'desc' => 'Entidad líder en financiación de vivienda VIS/No VIS y crédito hipotecario en Colombia.',
            ],
            [
                'cat' => 'bancos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Banco de Bogotá — Sucursal Principal Ibagué',
                'nit' => '860002964-4', 'rep' => 'Gerencia Regional Banco de Bogotá', 'rep_title' => 'Gerente de Oficina',
                'address' => 'Carrera 3 # 11-28 (Centro) y Carrera 5 Calle 60, Ibagué, Tolima',
                'phone' => '018000 518877', 'url' => 'https://www.bancodebogota.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.', 'lat' => '4.4442', 'lng' => '-75.2417',
                'desc' => 'Servicios bancarios, créditos hipotecarios y depósitos judiciales/comerciales en Ibagué.',
            ],
            [
                'cat' => 'bancos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'BBVA Colombia — Sucursal Ibagué',
                'nit' => '860003020-1', 'rep' => 'Gerencia Regional BBVA Tolima', 'rep_title' => 'Gerente de Oficina',
                'address' => 'Carrera 3 # 10-49 (Centro) y C.C. Acqua, Ibagué, Tolima',
                'phone' => '018000 912227', 'url' => 'https://www.bbva.com.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.', 'lat' => '4.4448', 'lng' => '-75.2421',
                'desc' => 'Banco especializado en crédito de vivienda nueva, usada y leasing habitacional.',
            ],
            [
                'cat' => 'bancos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Banco Agrario de Colombia — Regional Tolima',
                'nit' => '800037800-8', 'rep' => 'Gerencia Regional Tolima Banco Agrario', 'rep_title' => 'Gerente Regional',
                'address' => 'Calle 11 # 2-46, Centro, Ibagué, Tolima',
                'phone' => '018000 915000', 'url' => 'https://www.bancoagrario.gov.co',
                'schedule' => 'Lun-Vie 8:00 a.m. - 3:30 p.m.', 'lat' => '4.4441', 'lng' => '-75.2407',
                'desc' => 'Financiación rural, vivienda rural y depósitos judiciales (consignaciones de arrendamiento Ley 820).',
            ],
            [
                'cat' => 'bancos', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Banco Caja Social — Sucursal Ibagué',
                'nit' => '860007335-4', 'rep' => 'Gerencia Oficina Ibagué', 'rep_title' => 'Gerente de Oficina',
                'address' => 'Carrera 3 # 12-10, Centro, Ibagué, Tolima',
                'phone' => '018000 910038', 'url' => 'https://www.bancocajasocial.com',
                'schedule' => 'Lun-Vie 8:00 a.m. - 4:00 p.m.', 'lat' => '4.4437', 'lng' => '-75.2412',
                'desc' => 'Entidad de ahorro y crédito hipotecario con enfoque en vivienda de interés social y familia.',
            ],

            // ================= UNIVERSIDADES Y COLEGIOS (IBAGUÉ) =================
            [
                'cat' => 'universidades', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Universidad del Tolima — Campus Santa Helena',
                'nit' => '890700640-7', 'rep' => 'Rectoría Universidad del Tolima', 'rep_title' => 'Rector(a)',
                'address' => 'Barrio Santa Helena Parte Alta, Calle 42 con Carrera 1, Ibagué, Tolima',
                'phone' => '(608) 2771212', 'url' => 'https://www.ut.edu.co',
                'schedule' => 'Lun-Sáb 6:00 a.m. - 9:00 p.m.', 'lat' => '4.4272', 'lng' => '-75.2143',
                'desc' => 'Principal universidad pública del departamento del Tolima, polo de alta demanda de arriendos estudiantiles.',
            ],
            [
                'cat' => 'universidades', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Universidad de Ibagué',
                'nit' => '890704382-1', 'rep' => 'Rectoría Universidad de Ibagué', 'rep_title' => 'Rector(a)',
                'address' => 'Carrera 22 Calle 67, Barrio Ambalá, Ibagué, Tolima',
                'phone' => '(608) 2760010', 'url' => 'https://www.unibague.edu.co',
                'schedule' => 'Lun-Sáb 7:00 a.m. - 9:00 p.m.', 'lat' => '4.4501', 'lng' => '-75.1973',
                'desc' => 'Universidad privada acreditada de alta calidad ubicada en el sector Ambalá de Ibagué.',
            ],
            [
                'cat' => 'universidades', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Universidad Cooperativa de Colombia (UCC) — Campus Ibagué',
                'nit' => '860029924-7', 'rep' => 'Dirección Campus Ibagué - Espinal', 'rep_title' => 'Director(a) de Campus',
                'address' => 'Calle 10 # 1-64, Barrio Centro / La Pola, Ibagué, Tolima',
                'phone' => '(608) 2739400', 'url' => 'https://www.ucc.edu.co',
                'schedule' => 'Lun-Sáb 7:00 a.m. - 9:00 p.m.', 'lat' => '4.4447', 'lng' => '-75.2414',
                'desc' => 'Campus universitario y consultorio jurídico gratuito en el centro histórico de Ibagué.',
            ],
            [
                'cat' => 'universidades', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'SENA — Regional Tolima (Ibagué)',
                'nit' => '899999034-1', 'rep' => 'Dirección Regional Tolima SENA', 'rep_title' => 'Director(a) Regional',
                'address' => 'Transversal 1 # 42-244, Avenida Ferrocarril, Ibagué, Tolima',
                'phone' => '(608) 2709600', 'url' => 'https://www.sena.edu.co',
                'schedule' => 'Lun-Sáb 6:00 a.m. - 9:00 p.m.', 'lat' => '4.4352', 'lng' => '-75.2173',
                'desc' => 'Centro de Industria y Construcción y Centro de Comercio y Servicios del SENA en Ibagué.',
            ],
            [
                'cat' => 'colegios', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Institución Educativa Colegio San Simón (Ibagué)',
                'rep' => 'Rectoría Colegio San Simón', 'rep_title' => 'Rector(a)',
                'address' => 'Carrera 5 # 32-50, Barrio Cádiz, Ibagué, Tolima',
                'phone' => '(608) 2642555', 'url' => 'https://www.colegiosansimon.edu.co',
                'schedule' => 'Lun-Vie 6:30 a.m. - 6:00 p.m.', 'lat' => '4.4404', 'lng' => '-75.2221',
                'desc' => 'Emblemático colegio bicentenario de Ibagué ubicado en la Carrera Quinta.',
            ],
            [
                'cat' => 'colegios', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Colegio Inglés de Ibagué',
                'rep' => 'Rectoría Colegio Inglés', 'rep_title' => 'Rector(a)',
                'address' => 'Calle 67 # 14-80, Sector Vergel / Ambalá, Ibagué, Tolima',
                'phone' => '(608) 2746900', 'url' => 'https://colegioingles.edu.co',
                'schedule' => 'Lun-Vie 7:00 a.m. - 3:30 p.m.', 'lat' => '4.4547', 'lng' => '-75.2030',
                'desc' => 'Institución educativa bilingüe de alto prestigio en la zona norte de Ibagué.',
            ],
            [
                'cat' => 'colegios', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Colegio Champagnat de Ibagué',
                'rep' => 'Rectoría Colegio Champagnat', 'rep_title' => 'Rector(a)',
                'address' => 'Carrera 5 # 40-100, Barrio Piedra Pintada, Ibagué, Tolima',
                'phone' => '(608) 2642126', 'url' => 'https://champagnatibague.edu.co',
                'schedule' => 'Lun-Vie 6:45 a.m. - 3:30 p.m.', 'lat' => '4.4416', 'lng' => '-75.2179',
                'desc' => 'Tradicional colegio Marista ubicado en zona residencial y central de Ibagué.',
            ],
            [
                'cat' => 'colegios', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Colegio Santa Teresa de Jesús (Ibagué)',
                'rep' => 'Rectoría Santa Teresa de Jesús', 'rep_title' => 'Rector(a)',
                'address' => 'Carrera 4 # 34-60, Barrio Cádiz / Magisterio, Ibagué, Tolima',
                'phone' => '(608) 2643038', 'url' => 'https://www.iesantateresadejesus.edu.co',
                'schedule' => 'Lun-Vie 6:30 a.m. - 5:00 p.m.', 'lat' => '4.4391', 'lng' => '-75.2211',
                'desc' => 'Institución educativa reconocida por su excelencia académica en Ibagué.',
            ],

            // ================= PARQUES, TRANSPORTE, SEGURIDAD Y GIMNASIOS =================
            [
                'cat' => 'parques', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Parque Centenario de Ibagué',
                'rep' => 'Alcaldía de Ibagué — IMDRI / Infibagué', 'rep_title' => 'Administración Pública',
                'address' => 'Calle 10 entre Carreras 5 y 6, Barrio Belén / Centro, Ibagué, Tolima',
                'phone' => '(608) 2770788', 'url' => 'https://www.ibague.gov.co',
                'schedule' => 'Abierto todos los días', 'lat' => '4.4470', 'lng' => '-75.2414',
                'desc' => 'Pulmón verde emblemático en el centro de Ibagué con concha acústica Garzón y Collazos.',
            ],
            [
                'cat' => 'parques', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Parque Deportivo de Ibagué',
                'rep' => 'IMDRI — Instituto Municipal para el Deporte', 'rep_title' => 'Gerencia IMDRI',
                'address' => 'Kilómetro 2 Vía Aeropuerto Perales, Sector Picaleña, Ibagué, Tolima',
                'phone' => '(608) 2770788', 'url' => 'https://www.imdri.gov.co',
                'schedule' => 'Todos los días 5:00 a.m. - 9:00 p.m.', 'lat' => '4.4211', 'lng' => '-75.1583',
                'desc' => 'Complejo deportivo y recreativo de talla internacional (estadio de atletismo, piscinas, patinódromo y coliseo mayor).',
            ],
            [
                'cat' => 'parques', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Parque Manuel Murillo Toro (Ibagué)',
                'rep' => 'Alcaldía de Ibagué', 'rep_title' => 'Administración Municipal',
                'address' => 'Carrera 3 entre Calles 10 y 11, Centro, Ibagué, Tolima',
                'phone' => '(608) 2770788', 'url' => 'https://www.ibague.gov.co',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4445', 'lng' => '-75.2419',
                'desc' => 'Plaza principal administrativa y comercial de Ibagué frente a la Gobernación del Tolima.',
            ],
            [
                'cat' => 'transporte', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Aeropuerto Nacional Perales (Ibagué — IBE)',
                'rep' => 'Aeronáutica Civil de Colombia', 'rep_title' => 'Administrador(a) Aeroportuario',
                'address' => 'Vía Picaleña Km 11, Ibagué, Tolima',
                'phone' => '(608) 2750112', 'url' => 'https://www.aerocivil.gov.co',
                'schedule' => 'Operación diaria 6:00 a.m. - 9:00 p.m.', 'lat' => '4.4216', 'lng' => '-75.1333',
                'desc' => 'Terminal aérea de Ibagué con vuelos comerciales directos hacia Bogotá y Medellín.',
            ],
            [
                'cat' => 'transporte', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Terminal de Transportes de Ibagué',
                'nit' => '890704927-7', 'rep' => 'Gerencia Terminal de Transportes de Ibagué S.A.', 'rep_title' => 'Gerente General',
                'address' => 'Carrera 2 # 20-86, Barrio La Estación, Ibagué, Tolima',
                'phone' => '(608) 2635325', 'url' => 'https://www.terminaldeibague.com',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.4383', 'lng' => '-75.2356',
                'desc' => 'Principal terminal intermunicipal del Tolima conectada con Bogotá, Eje Cafetero, Cali y Neiva.',
            ],
            [
                'cat' => 'transporte', 'state' => 'Bogotá D.C.', 'city' => 'Bogotá D.C.',
                'name' => 'Aeropuerto Internacional El Dorado (BOG)',
                'rep' => 'OPAIN S.A.', 'rep_title' => 'Gerencia General',
                'address' => 'Calle 26 # 103-09, Fontibón, Bogotá D.C.',
                'phone' => '(601) 2662000', 'url' => 'https://eldorado.aero',
                'schedule' => 'Abierto 24 horas', 'lat' => '4.7016', 'lng' => '-74.1469',
                'desc' => 'Principal aeropuerto internacional de Colombia y hub aéreo de Latinoamérica.',
            ],
            [
                'cat' => 'seguridad', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Comando Policía Metropolitana de Ibagué (METIB)',
                'rep' => 'Comandante Policía Metropolitana de Ibagué', 'rep_title' => 'Comandante METIB',
                'address' => 'Carrera 48 Sur # 157-199, Sector Picaleña, Ibagué, Tolima',
                'phone' => 'Línea 123 / (608) 2708100', 'url' => 'https://www.policia.gov.co',
                'schedule' => 'Atención 24 horas', 'lat' => '4.4163', 'lng' => '-75.1592',
                'desc' => 'Comando central de seguridad ciudadana y línea de emergencias 123 para Ibagué y su área metropolitana.',
            ],
            [
                'cat' => 'seguridad', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'CAI La Pola (Policía Nacional — Ibagué)',
                'rep' => 'Comandante CAI La Pola', 'rep_title' => 'Comandante de CAI',
                'address' => 'Calle 7 con Carrera 3, Barrio La Pola, Ibagué, Tolima',
                'phone' => 'Línea 123', 'url' => 'https://www.policia.gov.co',
                'schedule' => 'Atención 24 horas', 'lat' => '4.4472', 'lng' => '-75.2454',
                'desc' => 'Comando de Atención Inmediata de seguridad ciudadana para los barrios La Pola y Centro.',
            ],
            [
                'cat' => 'seguridad', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'CAI Estadio / Cádiz (Policía Nacional — Ibagué)',
                'rep' => 'Comandante CAI Estadio', 'rep_title' => 'Comandante de CAI',
                'address' => 'Carrera 4 Estadio con Calle 36, Barrio La Francia / Cádiz, Ibagué, Tolima',
                'phone' => 'Línea 123', 'url' => 'https://www.policia.gov.co',
                'schedule' => 'Atención 24 horas', 'lat' => '4.4366', 'lng' => '-75.2194',
                'desc' => 'Puesto policial de atención inmediata del sector Estadio, Cádiz y Piedra Pintada.',
            ],
            [
                'cat' => 'seguridad', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'CAI Mirolindo (Policía Nacional — Ibagué)',
                'rep' => 'Comandante CAI Mirolindo', 'rep_title' => 'Comandante de CAI',
                'address' => 'Glorieta Mirolindo, Avenida Mirolindo, Ibagué, Tolima',
                'phone' => 'Línea 123', 'url' => 'https://www.policia.gov.co',
                'schedule' => 'Atención 24 horas', 'lat' => '4.4265', 'lng' => '-75.1905',
                'desc' => 'Punto de seguridad ciudadana para el corredor de Mirolindo, La Samaria y Picaleña.',
            ],
            [
                'cat' => 'gimnasios', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Bodytech Multicentro — Ibagué',
                'rep' => 'Club Médico Deportivo Bodytech', 'rep_title' => 'Administración de Sede',
                'address' => 'Carrera 5 # 60-123, C.C. Multicentro, Ibagué, Tolima',
                'phone' => '(608) 2743366', 'url' => 'https://bodytech.com.co',
                'schedule' => 'Lun-Vie 5:00 a.m. - 10:00 p.m. · Sáb-Dom 7:00 a.m. - 5:00 p.m.', 'lat' => '4.4388', 'lng' => '-75.2030',
                'desc' => 'Centro médico deportivo y gimnasio de alto estándar en la Milla de Oro de Ibagué.',
            ],
            [
                'cat' => 'gimnasios', 'state' => 'Tolima', 'city' => 'Ibagué',
                'name' => 'Smart Fit La Estación / Acqua — Ibagué',
                'rep' => 'Smart Fit Colombia', 'rep_title' => 'Administración de Sede',
                'address' => 'Calle 60 # 12-223 (La Estación) / Calle 60 # 8-37 (Acqua), Ibagué, Tolima',
                'phone' => '018000 180500', 'url' => 'https://www.smartfit.com.co',
                'schedule' => 'Lun-Vie 5:00 a.m. - 10:00 p.m. · Sáb-Dom 7:00 a.m. - 5:00 p.m.', 'lat' => '4.4379', 'lng' => '-75.2007',
                'desc' => 'Gimnasio moderno de cadena internacional en la Calle 60 de Ibagué.',
            ],
        ];
    }
}
