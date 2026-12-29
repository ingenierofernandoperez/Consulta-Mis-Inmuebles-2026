<?php

namespace App\Services;

use App\Models\City;
use App\Models\Complex;
use App\Models\Country;
use App\Models\State;
use App\Models\TypeComplex;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Catálogo oficial de Copropiedades / Propiedad Horizontal de Colombia (Ley 675 de 2001),
 * con prioridad en Tolima / Ibagué (Cámara de Comercio de Ibagué, Curadurías Urbanas, Alcaldías
 * de El Espinal, Melgar, Flandes y Honda) y registros oficiales de otros departamentos y ciudades
 * (Villavicencio, Ricaurte, Cajicá, Funza, Zipaquirá, Mosquera, Neiva, Pereira, Armenia,
 * Barranquilla, Bucaramanga, Valledupar, Bogotá D.C., Medellín, Cali, Cartagena, Santa Marta y Manizales).
 *
 * Incluye sincronización en vivo con Datos Abiertos Colombia (datos.gov.co - API Socrata).
 */
class ColombiaCopropiedadesCatalogService
{
    public const OPEN_DATA_SOURCES = [
        'cci_ibague' => [
            'label' => 'Ibagué / Tolima — Cámara de Comercio de Ibagué (2026)',
            'dataset' => 'gwqv-sqvs',
            'state' => 'Tolima',
            'city' => 'Ibagué',
            'has_admin' => true,
        ],
        'espinal_tolima' => [
            'label' => 'El Espinal / Tolima — Alcaldía Municipal',
            'dataset' => 'bm69-5m9v',
            'state' => 'Tolima',
            'city' => 'Espinal',
            'has_admin' => false,
        ],
        'villavicencio' => [
            'label' => 'Villavicencio / Meta — NIT + Representante Legal (459)',
            'dataset' => 'a9yz-vh6j',
            'state' => 'Meta',
            'city' => 'Villavicencio',
            'has_admin' => true,
        ],
        'ricaurte' => [
            'label' => 'Ricaurte / Cundinamarca — Administrador Actual (97)',
            'dataset' => 'jdhy-vhhj',
            'state' => 'Cundinamarca',
            'city' => 'Ricaurte',
            'has_admin' => true,
        ],
        'cajica' => [
            'label' => 'Cajicá / Cundinamarca — Administrador Actual (183)',
            'dataset' => 'q9gn-x9rk',
            'state' => 'Cundinamarca',
            'city' => 'Cajicá',
            'has_admin' => true,
        ],
        'funza' => [
            'label' => 'Funza / Cundinamarca — Representante + Teléfono (115)',
            'dataset' => 'xip9-wzwa',
            'state' => 'Cundinamarca',
            'city' => 'Funza',
            'has_admin' => true,
        ],
        'zipaquira' => [
            'label' => 'Zipaquirá / Cundinamarca — Administrador + Revisor Fiscal (162)',
            'dataset' => '8ghr-zqjp',
            'state' => 'Cundinamarca',
            'city' => 'Zipaquirá',
            'has_admin' => true,
        ],
        'mosquera' => [
            'label' => 'Mosquera / Cundinamarca — Directorio P.H. con GPS (136)',
            'dataset' => '7nqq-3qnk',
            'state' => 'Cundinamarca',
            'city' => 'Mosquera',
            'has_admin' => false,
        ],
        'neiva' => [
            'label' => 'Neiva / Huila — Base Oficial P.H. con NIT (331)',
            'dataset' => 'gzqa-jtks',
            'state' => 'Huila',
            'city' => 'Neiva',
            'has_admin' => false,
        ],
        'pereira' => [
            'label' => 'Pereira / Risaralda — Registro P.H. (1.114)',
            'dataset' => 'hzv2-eed9',
            'state' => 'Risaralda',
            'city' => 'Pereira',
            'has_admin' => false,
        ],
        'bucaramanga' => [
            'label' => 'Bucaramanga / Santander — Directorio P.H. (1.577)',
            'dataset' => 'aqq4-hmf7',
            'state' => 'Santander',
            'city' => 'Bucaramanga',
            'has_admin' => false,
        ],
        'barranquilla' => [
            'label' => 'Barranquilla / Atlántico — Registro P.H.',
            'dataset' => 'j6w9-gezc',
            'state' => 'Atlántico',
            'city' => 'Barranquilla',
            'has_admin' => false,
        ],
        'armenia' => [
            'label' => 'Armenia / Quindío — Propiedad Horizontal',
            'dataset' => 'yt69-qmjq',
            'state' => 'Quindío',
            'city' => 'Armenia',
            'has_admin' => false,
        ],
        'valledupar' => [
            'label' => 'Valledupar / Cesar — Registro P.H. (181)',
            'dataset' => 'jnxz-xs2c',
            'state' => 'Cesar',
            'city' => 'Valledupar',
            'has_admin' => false,
        ],
    ];

    protected string $colombiaCode = 'COL';

    /** @var array<string, array{state_code:string,state_name:string}> */
    protected array $statesByNorm = [];

    /** @var array<string, array<int, array{city_code:string,city_name:string,state_code:string}>> */
    protected array $citiesByNorm = [];

    /** @var array<string, array{city_code:string,city_name:string,state_code:string}> */
    protected array $firstCityByState = [];

    /** @var array<string, TypeComplex> */
    protected array $typesByNorm = [];

    /** @var array<string, Complex> */
    protected array $existingByKey = [];

    /** @var array<string, array<string, string>> city_code => [norm_nb_name => neighborhood_code] */
    protected array $neighborhoodsByCity = [];

    /** @var array<string, string> city_code => first neighborhood_code */
    protected array $firstNbByCity = [];

    protected ?string $anyFallbackNbCode = null;

    protected bool $nbIsNullable = true;

    /** @var array<int, string> */
    protected array $rowErrors = [];

    /**
     * Garantiza el esquema y siembra el catálogo base verificado si aún no se ha cargado.
     */
    public function ensureCatalogBootstrapped(): void
    {
        try {
            Complex::ensureSchemaReady();
            \App\Models\Property::ensurePhSchemaReady();

            if (!Schema::hasTable('complexes') || !Schema::hasTable('type_complexes')) {
                return;
            }

            $seededCount = Complex::whereNotNull('source_origin')
                ->where('source_origin', '!=', '')
                ->count();

            if ($seededCount < 50) {
                $this->seedBaseCatalog();
            }
        } catch (\Throwable $e) {
            Log::error('ColombiaCopropiedadesCatalogService::ensureCatalogBootstrapped error: ' . $e->getMessage());
        }
    }

    /**
     * Siembra/enriquece todas las copropiedades reales desde database/data/colombia_copropiedades_ph.json.
     *
     * @return array<string, int>
     */
    public function seedBaseCatalog(): array
    {
        Complex::ensureSchemaReady();
        \App\Models\Property::ensurePhSchemaReady();

        $stats = [
            'types_created' => 0,
            'created' => 0,
            'enriched' => 0,
            'skipped' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        $this->rowErrors = [];
        $this->nbIsNullable = Complex::isNeighborhoodCodeNullable();
        $this->loadGeoAndTypes($stats);
        $this->loadExistingComplexes();

        $jsonPath = database_path('data/colombia_copropiedades_ph.json');
        if (!is_file($jsonPath)) {
            return $stats;
        }

        $items = json_decode((string) file_get_contents($jsonPath), true);
        if (!is_array($items)) {
            return $stats;
        }

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            try {
                $res = $this->upsertCopropiedad($item);
                $stats[$res] = ($stats[$res] ?? 0) + 1;
            } catch (\Throwable $e) {
                $stats['failed']++;
                if (count($this->rowErrors) < 5) {
                    $this->rowErrors[] = ($item['name'] ?? 'Copropiedad') . ': ' . $e->getMessage();
                }
            }
        }
        $stats['errors'] = $this->rowErrors;

        return $stats;
    }

    /**
     * Sincroniza en vivo registros adicionales directamente desde el API público de Datos Abiertos Colombia (datos.gov.co).
     *
     * @return array<string, mixed>
     */
    public function syncFromOpenData(string $sourceKey = 'all', int $limitPerSource = 60): array
    {
        Complex::ensureSchemaReady();
        $stats = [
            'types_created' => 0,
            'created' => 0,
            'enriched' => 0,
            'skipped' => 0,
            'sources_synced' => [],
            'errors' => [],
        ];

        $this->rowErrors = [];
        $this->nbIsNullable = Complex::isNeighborhoodCodeNullable();
        $this->loadGeoAndTypes($stats);
        $this->loadExistingComplexes();

        $targets = ($sourceKey === 'all' || !isset(self::OPEN_DATA_SOURCES[$sourceKey]))
            ? array_keys(self::OPEN_DATA_SOURCES)
            : [$sourceKey];

        $limit = max(10, min(250, $limitPerSource));

        foreach ($targets as $key) {
            try {
                $rows = $this->fetchOpenDataRows($key, $limit);
                foreach ($rows as $item) {
                    try {
                        $res = $this->upsertCopropiedad($item);
                        $stats[$res] = ($stats[$res] ?? 0) + 1;
                    } catch (\Throwable $rowEx) {
                        $stats['failed'] = ($stats['failed'] ?? 0) + 1;
                        if (count($stats['errors']) < 5) {
                            $stats['errors'][] = ($item['name'] ?? $key) . ': ' . $rowEx->getMessage();
                        }
                    }
                }
                $stats['sources_synced'][] = self::OPEN_DATA_SOURCES[$key]['label'] . ' (' . count($rows) . ')';
            } catch (\Throwable $e) {
                $stats['errors'][] = $key . ': ' . $e->getMessage();
            }
        }

        return $stats;
    }

    protected function fetchOpenDataRows(string $sourceKey, int $limit): array
    {
        $items = [];

        if ($sourceKey === 'cci_ibague') {
            $w = rawurlencode("organizacion = 'ENTIDAD SIN ANIMO DE LUCRO' AND (upper(razon_social) like '%COPROPI%' OR upper(razon_social) like '%CONJUNTO%' OR upper(razon_social) like '%CONDOMINIO%' OR upper(razon_social) like '%RESIDENCIAL%' OR upper(razon_social) like '%EDIFICIO%')");
            $rows = $this->socrataGet("https://www.datos.gov.co/resource/gwqv-sqvs.json?\$select=razon_social,nit,direccion_comercial,barrio_comercial,municipio_comercial,email_comercial,representante_legal&\$where={$w}&\$limit={$limit}");
            foreach ($rows as $r) {
                $rs = $this->cleanVal($r['razon_social'] ?? '');
                if ($rs === '' || stripos($rs, 'TAXI') !== false || stripos($rs, 'VOLQUETA') !== false) {
                    continue;
                }
                $items[] = [
                    'name' => $this->titleCaseEs($rs),
                    'nit' => $this->formatNit($r['nit'] ?? ''),
                    'state' => 'Tolima',
                    'city' => stripos((string) ($r['municipio_comercial'] ?? ''), 'CAJAMARCA') !== false ? 'Cajamarca' : 'Ibagué',
                    'address' => $this->cleanVal($r['direccion_comercial'] ?? ''),
                    'admin_name' => $this->titleCaseEs($r['representante_legal'] ?? ''),
                    'admin_email' => strtolower($this->cleanVal($r['email_comercial'] ?? '')),
                    'source' => 'Cámara de Comercio de Ibagué (datos.gov.co · gwqv-sqvs)',
                ];
            }
            return $items;
        }

        if ($sourceKey === 'espinal_tolima') {
            $w = rawurlencode("upper(vereda_barrio_conjunto) like '%CONJUNTO%' OR upper(nombre) like '%CONJUNTO%' OR upper(nombre) like '%CONDOMINIO%'");
            $rows = $this->socrataGet("https://www.datos.gov.co/resource/bm69-5m9v.json?\$where={$w}&\$limit={$limit}");
            foreach ($rows as $r) {
                $n = $this->titleCaseEs($r['nombre'] ?? '');
                if ($n === '') continue;
                if (stripos($n, 'Conjunto') === false && stripos($n, 'Condominio') === false) {
                    $n = 'Conjunto Residencial ' . $n;
                }
                $items[] = [
                    'name' => $n . ' P.H.',
                    'state' => 'Tolima',
                    'city' => 'Espinal',
                    'neighborhood' => $this->cleanVal($r['comuna'] ?? ''),
                    'source' => 'Alcaldía de El Espinal (datos.gov.co · bm69-5m9v)',
                ];
            }
            return $items;
        }

        $meta = self::OPEN_DATA_SOURCES[$sourceKey];
        $ds = $meta['dataset'];
        $rows = $this->socrataGet("https://www.datos.gov.co/resource/{$ds}.json?\$limit={$limit}");

        foreach ($rows as $r) {
            if ($sourceKey === 'villavicencio') {
                $email = preg_split('/\s+/', $this->cleanVal($r['correo_electronico'] ?? ''))[0] ?? '';
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre'] ?? ''),
                    'nit' => $this->formatNit($r['nit'] ?? ''),
                    'state' => 'Meta',
                    'city' => 'Villavicencio',
                    'neighborhood' => $this->titleCaseEs($r['barrio_o_vereda'] ?? ''),
                    'address' => $this->cleanVal($r['direccion'] ?? ''),
                    'admin_name' => $this->titleCaseEs($r['representante_legal'] ?? ''),
                    'admin_email' => strtolower($email),
                    'source' => 'Alcaldía de Villavicencio (datos.gov.co · a9yz-vh6j)',
                ];
            } elseif ($sourceKey === 'ricaurte') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_de_la_copropiedad'] ?? ''),
                    'state' => 'Cundinamarca',
                    'city' => 'Ricaurte',
                    'address' => $this->cleanVal($r['direcci_n'] ?? ''),
                    'admin_name' => $this->titleCaseEs($r['administrador_y_o'] ?? ''),
                    'admin_email' => strtolower($this->cleanVal($r['correo_electronico'] ?? '')),
                    'source' => 'Alcaldía de Ricaurte (datos.gov.co · jdhy-vhhj)',
                ];
            } elseif ($sourceKey === 'cajica') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_de_la_copropiedad'] ?? ''),
                    'state' => 'Cundinamarca',
                    'city' => 'Cajicá',
                    'address' => $this->cleanVal($r['direcci_n'] ?? ''),
                    'admin_name' => $this->titleCaseEs($r['actual_administrador'] ?? ''),
                    'personhood_date' => $this->cleanVal($r['fecha_de_registro'] ?? ''),
                    'source' => 'Alcaldía de Cajicá (datos.gov.co · q9gn-x9rk)',
                ];
            } elseif ($sourceKey === 'funza') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_de_copropiedad'] ?? ''),
                    'state' => 'Cundinamarca',
                    'city' => 'Funza',
                    'address' => $this->cleanVal($r['direcci_n'] ?? ''),
                    'admin_name' => $this->titleCaseEs($r['nombre_del_representante'] ?? ''),
                    'admin_phone' => $this->cleanVal($r['telefono_de_conjunto'] ?? ''),
                    'admin_email' => strtolower($this->cleanVal($r['correo'] ?? '')),
                    'source' => 'Alcaldía de Funza (datos.gov.co · xip9-wzwa)',
                ];
            } elseif ($sourceKey === 'zipaquira') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_copropiedad'] ?? ''),
                    'state' => 'Cundinamarca',
                    'city' => 'Zipaquirá',
                    'address' => $this->cleanVal($r['direcci_n'] ?? ''),
                    'admin_name' => $this->titleCaseEs($r['nombre_del_administrador'] ?? ''),
                    'fiscal_reviewer' => $this->titleCaseEs($r['revisor_fiscaly_o_contador'] ?? ''),
                    'source' => 'Alcaldía de Zipaquirá (datos.gov.co · 8ghr-zqjp)',
                ];
            } elseif ($sourceKey === 'mosquera') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['conjunto'] ?? ''),
                    'state' => 'Cundinamarca',
                    'city' => 'Mosquera',
                    'address' => $this->cleanVal($r['direccion'] ?? ''),
                    'admin_phone' => $this->cleanVal($r['telefono'] ?? ''),
                    'admin_email' => strtolower($this->cleanVal($r['correo'] ?? '')),
                    'latitude' => $this->cleanVal($r['latitud'] ?? ''),
                    'longitude' => $this->cleanVal($r['longitud'] ?? ''),
                    'source' => 'Alcaldía de Mosquera (datos.gov.co · 7nqq-3qnk)',
                ];
            } elseif ($sourceKey === 'neiva') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_copropiedad'] ?? ''),
                    'nit' => $this->formatNit($r['nit'] ?? ''),
                    'state' => 'Huila',
                    'city' => 'Neiva',
                    'neighborhood' => !empty($r['comuna']) ? ('Comuna ' . $this->cleanVal($r['comuna'])) : '',
                    'address' => $this->cleanVal($r['direccion'] ?? ''),
                    'source' => 'Alcaldía de Neiva (datos.gov.co · gzqa-jtks)',
                ];
            } elseif ($sourceKey === 'pereira') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_de_la_persona_juridica'] ?? ''),
                    'state' => $this->titleCaseEs($r['departamento'] ?? 'Risaralda') ?: 'Risaralda',
                    'city' => $this->titleCaseEs($r['ciudad'] ?? 'Pereira') ?: 'Pereira',
                    'address' => $this->cleanVal($r['direccion'] ?? ''),
                    'personhood_date' => $this->cleanVal($r['a_o'] ?? ''),
                    'source' => 'Alcaldía de Pereira (datos.gov.co · hzv2-eed9)',
                ];
            } elseif ($sourceKey === 'bucaramanga') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_edificio_o_conjunto'] ?? ''),
                    'state' => 'Santander',
                    'city' => 'Bucaramanga',
                    'address' => $this->cleanVal($r['direccion'] ?? ''),
                    'admin_email' => strtolower($this->cleanVal($r['email_edificio'] ?? '')),
                    'source' => 'Alcaldía de Bucaramanga (datos.gov.co · aqq4-hmf7)',
                ];
            } elseif ($sourceKey === 'barranquilla') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_edif'] ?? ''),
                    'state' => 'Atlántico',
                    'city' => 'Barranquilla',
                    'neighborhood' => $this->titleCaseEs($r['barrio'] ?? ''),
                    'address' => $this->cleanVal($r['direccion_edif'] ?? ''),
                    'personhood' => $this->cleanVal($r['personeria'] ?? ''),
                    'personhood_date' => substr($this->cleanVal($r['fecha_personeria'] ?? ''), 0, 10),
                    'source' => 'Alcaldía de Barranquilla (datos.gov.co · j6w9-gezc)',
                ];
            } elseif ($sourceKey === 'armenia') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['propiedad_horizontal'] ?? ''),
                    'state' => 'Quindío',
                    'city' => 'Armenia',
                    'address' => $this->cleanVal($r['direcci_n'] ?? ''),
                    'personhood' => $this->cleanVal($r['no_exp'] ?? ''),
                    'source' => 'Alcaldía de Armenia (datos.gov.co · yt69-qmjq)',
                ];
            } elseif ($sourceKey === 'valledupar') {
                $items[] = [
                    'name' => $this->titleCaseEs($r['nombre_edificio'] ?? ''),
                    'state' => 'Cesar',
                    'city' => 'Valledupar',
                    'address' => $this->cleanVal($r['direccion_inmueble'] ?? ''),
                    'personhood' => $this->cleanVal($r['num_registro'] ?? ''),
                    'source' => 'Alcaldía de Valledupar (datos.gov.co · jnxz-xs2c)',
                ];
            }
        }

        return $items;
    }

    protected function upsertCopropiedad(array $item): string
    {
        $name = $this->cleanVal($item['name'] ?? '');
        if ($name === '' || mb_strlen($name, 'UTF-8') < 4) {
            return 'skipped';
        }

        [$stateCode, $cityCode] = $this->resolveStateAndCity($item['state'] ?? 'Tolima', $item['city'] ?? 'Ibagué');
        if ($stateCode === '' || $cityCode === '') {
            return 'skipped';
        }

        $key = $this->normKey($name) . '|' . $cityCode;
        $typeModel = $this->resolveTypeComplex($item['type_complex'] ?? 'Conjunto Residencial');

        if (isset($this->existingByKey[$key])) {
            $existing = $this->existingByKey[$key];
            $dirty = false;
            $fillIfEmpty = [
                'nit'                     => $this->formatNit($item['nit'] ?? ''),
                'ph_regime'               => $this->cleanVal($item['ph_regime'] ?? '') ?: 'Residencial',
                'is_ph'                   => 'Si',
                'address'                 => $this->cleanVal($item['address'] ?? ''),
                'neighborhood_name_text'  => $this->cleanVal($item['neighborhood'] ?? ''),
                'stratum'                 => $this->cleanVal($item['stratum'] ?? ''),
                'admin_name'              => $this->cleanVal($item['admin_name'] ?? ''),
                'admin_type'              => $this->cleanVal($item['admin_type'] ?? ''),
                'admin_phone'             => $this->cleanVal($item['admin_phone'] ?? ''),
                'admin_email'             => strtolower($this->cleanVal($item['admin_email'] ?? '')),
                'fiscal_reviewer'         => $this->cleanVal($item['fiscal_reviewer'] ?? ''),
                'legal_personhood_number' => $this->cleanVal($item['personhood'] ?? ''),
                'legal_personhood_date'   => $this->cleanVal($item['personhood_date'] ?? ''),
                'latitude'                => $this->cleanVal($item['latitude'] ?? ''),
                'longitude'               => $this->cleanVal($item['longitude'] ?? ''),
                'source_origin'           => $this->cleanVal($item['source'] ?? ''),
            ];
            foreach ($fillIfEmpty as $col => $val) {
                if ($val !== '' && empty($existing->{$col})) {
                    $existing->{$col} = $val;
                    $dirty = true;
                }
            }
            if ($dirty) {
                $existing->verified_at = now();
                $existing->save();
                return 'enriched';
            }
            return 'skipped';
        }

        $nbCode = $this->resolveNeighborhoodCode($cityCode, $this->cleanVal($item['neighborhood'] ?? ''));

        $code = Complex::generateCode($cityCode);
        $slug = Str::slug($name, '-') . '-' . strtolower(substr(md5($key), 0, 5));
        $created = Complex::create([
            'type_complex_id'         => $typeModel ? $typeModel->id : null,
            'complex_name'            => $name,
            'complex_slug'            => $slug,
            'complex_code'            => $code,
            'nit'                     => $this->formatNit($item['nit'] ?? '') ?: null,
            'ph_regime'               => $this->cleanVal($item['ph_regime'] ?? '') ?: 'Residencial',
            'is_ph'                   => 'Si',
            'country_code'            => $this->colombiaCode,
            'state_code'              => $stateCode,
            'city_code'               => $cityCode,
            'neighborhood_code'       => $nbCode,
            'neighborhood_name_text'  => $this->cleanVal($item['neighborhood'] ?? '') ?: null,
            'address'                 => $this->cleanVal($item['address'] ?? '') ?: null,
            'stratum'                 => $this->cleanVal($item['stratum'] ?? '') ?: null,
            'admin_name'              => $this->cleanVal($item['admin_name'] ?? '') ?: null,
            'admin_type'              => $this->cleanVal($item['admin_type'] ?? '') ?: 'Persona Natural',
            'admin_phone'             => $this->cleanVal($item['admin_phone'] ?? '') ?: null,
            'admin_email'             => strtolower($this->cleanVal($item['admin_email'] ?? '')) ?: null,
            'fiscal_reviewer'         => $this->cleanVal($item['fiscal_reviewer'] ?? '') ?: null,
            'legal_personhood_number' => $this->cleanVal($item['personhood'] ?? '') ?: null,
            'legal_personhood_date'   => $this->cleanVal($item['personhood_date'] ?? '') ?: null,
            'latitude'                => $this->cleanVal($item['latitude'] ?? '') ?: null,
            'longitude'               => $this->cleanVal($item['longitude'] ?? '') ?: null,
            'source_origin'           => $this->cleanVal($item['source'] ?? 'Registro Oficial P.H.'),
            'verified_at'             => now(),
            'active'                  => 'Si',
        ]);

        $this->existingByKey[$key] = $created;
        return 'created';
    }

    protected function loadGeoAndTypes(array &$stats): void
    {
        $col = Country::where('country_code', 'COL')
            ->orWhere('country_name', 'LIKE', '%Colombia%')
            ->first();
        $this->colombiaCode = $col ? (string) $col->country_code : 'COL';

        $this->statesByNorm = [];
        foreach (State::where('country_code', $this->colombiaCode)->get(['state_code', 'state_name']) as $st) {
            $this->statesByNorm[$this->normKey($st->state_name)] = [
                'state_code' => (string) $st->state_code,
                'state_name' => (string) $st->state_name,
            ];
        }

        $this->citiesByNorm = [];
        $this->firstCityByState = [];
        foreach (City::where('country_code', $this->colombiaCode)->get(['city_code', 'city_name', 'state_code']) as $ct) {
            $row = [
                'city_code' => (string) $ct->city_code,
                'city_name' => (string) $ct->city_name,
                'state_code' => (string) $ct->state_code,
            ];
            $this->citiesByNorm[$this->normKey($ct->city_name)][] = $row;
            if (!isset($this->firstCityByState[$row['state_code']])) {
                $this->firstCityByState[$row['state_code']] = $row;
            }
        }

        // Precargar barrios existentes por ciudad para enlazar automáticamente cuando coincidan
        $this->neighborhoodsByCity = [];
        $this->firstNbByCity = [];
        $this->anyFallbackNbCode = null;
        try {
            if (Schema::hasTable('neighborhoods')) {
                foreach (DB::table('neighborhoods')->select('city_code', 'neighborhood_code', 'neighborhood_name')->get() as $nb) {
                    $cc = (string) ($nb->city_code ?? '');
                    $nc = (string) ($nb->neighborhood_code ?? '');
                    if ($nc === '') continue;
                    if ($this->anyFallbackNbCode === null) {
                        $this->anyFallbackNbCode = $nc;
                    }
                    if ($cc !== '') {
                        if (!isset($this->firstNbByCity[$cc])) {
                            $this->firstNbByCity[$cc] = $nc;
                        }
                        $nn = $this->normKey((string) ($nb->neighborhood_name ?? ''));
                        if ($nn !== '') {
                            $this->neighborhoodsByCity[$cc][$nn] = $nc;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
        }

        // Asegurar los tipos base de Propiedad Horizontal
        $defaultTypes = [
            'Conjunto Residencial',
            'Condominio Campestre',
            'Edificio',
            'Unidad / Parque Residencial',
            'Multifamiliar',
            'Centro Comercial / Empresarial',
            'Edificio / Complejo Mixto',
            'Parque Industrial / Bodegas',
        ];
        $this->typesByNorm = [];
        foreach (TypeComplex::withTrashed()->get() as $tc) {
            $this->typesByNorm[$this->normKey($tc->name)] = $tc;
        }
        foreach ($defaultTypes as $tName) {
            $tk = $this->normKey($tName);
            if (!isset($this->typesByNorm[$tk])) {
                $tc = TypeComplex::create([
                    'name' => $tName,
                    'slug' => Str::slug($tName, '-'),
                    'active' => 'Si',
                ]);
                $this->typesByNorm[$tk] = $tc;
                $stats['types_created'] = ($stats['types_created'] ?? 0) + 1;
            }
        }
    }

    protected function loadExistingComplexes(): void
    {
        $this->existingByKey = [];
        foreach (Complex::withTrashed()->get() as $c) {
            $k = $this->normKey((string) $c->complex_name) . '|' . (string) $c->city_code;
            $this->existingByKey[$k] = $c;
        }
    }

    protected function resolveNeighborhoodCode(string $cityCode, string $neighborhoodText): ?string
    {
        if ($cityCode !== '' && $neighborhoodText !== '' && !empty($this->neighborhoodsByCity[$cityCode])) {
            $norm = $this->normKey($neighborhoodText);
            if ($norm !== '') {
                if (isset($this->neighborhoodsByCity[$cityCode][$norm])) {
                    return $this->neighborhoodsByCity[$cityCode][$norm];
                }
                foreach ($this->neighborhoodsByCity[$cityCode] as $nk => $nc) {
                    if (strlen($nk) >= 4 && (strpos($nk, $norm) !== false || strpos($norm, $nk) !== false)) {
                        return $nc;
                    }
                }
            }
        }
        if ($this->nbIsNullable) {
            return null;
        }
        return $this->firstNbByCity[$cityCode] ?? $this->anyFallbackNbCode;
    }

    protected function resolveTypeComplex(string $name): ?TypeComplex
    {
        $k = $this->normKey($name);
        if (isset($this->typesByNorm[$k])) {
            return $this->typesByNorm[$k];
        }
        foreach ($this->typesByNorm as $tk => $model) {
            if (strpos($tk, $k) !== false || strpos($k, $tk) !== false) {
                return $model;
            }
        }
        return reset($this->typesByNorm) ?: null;
    }

    protected function resolveStateAndCity(string $stateName, string $cityName): array
    {
        $sn = $this->normKey($stateName);
        $cn = $this->normKey($cityName);

        // Aliases comunes en Colombia
        $stateAliases = [
            'bogotadc' => 'bogota',
            'distritocapital' => 'bogota',
            'santafedebogota' => 'bogota',
            'valle' => 'valledelcauca',
            'nortedesantander' => 'nortedesantander',
        ];
        if (isset($stateAliases[$sn])) {
            $sn = $stateAliases[$sn];
        }

        $stateCode = '';
        if (isset($this->statesByNorm[$sn])) {
            $stateCode = $this->statesByNorm[$sn]['state_code'];
        } else {
            foreach ($this->statesByNorm as $k => $st) {
                if (strpos($k, $sn) !== false || strpos($sn, $k) !== false) {
                    $stateCode = $st['state_code'];
                    break;
                }
            }
        }

        $cityAliases = [
            'bogota' => ['bogota', 'bogotadc', 'santafedebogota'],
            'espinal' => ['espinal', 'elespinal'],
            'cartagena' => ['cartagena', 'cartagenadeindias'],
            'santamarta' => ['santamarta'],
            'cali' => ['cali', 'santiagodecali'],
        ];
        $candidates = $cityAliases[$cn] ?? [$cn];

        $cityCode = '';
        foreach ($candidates as $cand) {
            if (!empty($this->citiesByNorm[$cand])) {
                foreach ($this->citiesByNorm[$cand] as $ct) {
                    if ($stateCode === '' || $ct['state_code'] === $stateCode) {
                        $cityCode = $ct['city_code'];
                        $stateCode = $ct['state_code'];
                        break 2;
                    }
                }
            }
        }

        if ($cityCode === '') {
            foreach ($this->citiesByNorm as $ck => $list) {
                if (strpos($ck, $cn) !== false || strpos($cn, $ck) !== false) {
                    foreach ($list as $ct) {
                        if ($stateCode === '' || $ct['state_code'] === $stateCode) {
                            $cityCode = $ct['city_code'];
                            $stateCode = $ct['state_code'];
                            break 2;
                        }
                    }
                }
            }
        }

        if ($cityCode === '' && $stateCode !== '' && isset($this->firstCityByState[$stateCode])) {
            $cityCode = $this->firstCityByState[$stateCode]['city_code'];
        }

        return [$stateCode, $cityCode];
    }

    protected function socrataGet(string $url): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'CMI-PropiedadHorizontal/1.0',
        ]);
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($raw === false) {
            throw new \RuntimeException($err ?: 'Sin respuesta de datos.gov.co');
        }
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    protected function normKey(string $s): string
    {
        $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        if ($ascii === false) {
            $ascii = $s;
        }
        return strtolower(preg_replace('/[^a-z0-9]+/i', '', $ascii));
    }

    protected function cleanVal(?string $s): string
    {
        $s = trim(preg_replace('/\s+/u', ' ', (string) $s));
        if (in_array(mb_strtoupper($s, 'UTF-8'), ['NO APLICA', 'NO REPORTA', 'SIN DATO', 'N/A', 'NINGUNO', '/', '-', 'NO APORTAN NOMBRE DEL REVISOR FISCAL', 'NO APORTA'], true)) {
            return '';
        }
        return $s;
    }

    protected function formatNit(?string $raw): string
    {
        $raw = $this->cleanVal($raw);
        if ($raw === '') return '';
        $raw = str_replace([',', ' '], ['.', ''], $raw);
        $digits = preg_replace('/\D+/', '', $raw);
        if (strlen($digits) === 10 && strpos($raw, '-') === false) {
            return substr($digits, 0, 3) . '.' . substr($digits, 3, 3) . '.' . substr($digits, 6, 3) . '-' . substr($digits, 9, 1);
        }
        return $raw;
    }

    protected function titleCaseEs(?string $s): string
    {
        $s = $this->cleanVal($s);
        if ($s === '') return '';
        if (mb_strtoupper($s, 'UTF-8') === $s && mb_strlen($s, 'UTF-8') > 4) {
            $s = mb_convert_case(mb_strtolower($s, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
            $replacements = [
                ' De ' => ' de ', ' Del ' => ' del ', ' La ' => ' la ', ' Las ' => ' las ',
                ' Los ' => ' los ', ' El ' => ' el ', ' En ' => ' en ', ' Y ' => ' y ',
                ' P.h.' => ' P.H.', ' P.h' => ' P.H.', ' Ph' => ' P.H.', ' S.a.s' => ' S.A.S.',
                ' Ii' => ' II', ' Iii' => ' III', ' Iv' => ' IV', ' Vi' => ' VI',
            ];
            $s = str_replace(array_keys($replacements), array_values($replacements), $s);
        }
        return trim($s);
    }
}
