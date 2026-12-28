<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Servicios Públicos Domiciliarios y Complementarios vinculados a cada Inmueble.
 * Compatible con Ley 142 de 1994 y Art. 15 Ley 820 de 2003 (Colombia).
 */
class PropertyPublicService extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'property_public_services';

    protected $fillable = [
        'property_id',
        'service_type',
        'provider_entity_id',
        'provider_name',
        'account_code',
        'meter_number',
        'meter_type',
        'stratum_or_tariff',
        'holder_name',
        'responsible_party',
        'billing_cycle',
        'due_day',
        'average_monthly_cost',
        'payment_status',
        'last_reading',
        'provider_phone',
        'payment_portal_url',
        'notes',
        'sort_order',
        'creator_id',
        'editor_id',
        'deleter_id',
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'property_id' => 'integer',
        'provider_entity_id' => 'integer',
        'average_monthly_cost' => 'float',
        'sort_order' => 'integer',
    ];

    protected static bool $schemaChecked = false;

    /**
     * Tipos de servicios públicos domiciliarios y complementarios (solo iconos Material Icons clásicos).
     */
    public const SERVICE_TYPES = [
        'acueducto' => [
            'label' => 'Acueducto y Alcantarillado (Agua)',
            'short' => 'Agua / Acueducto',
            'icon' => 'opacity',
            'color' => '#0369a1',
            'bg' => '#e0f2fe',
            'border' => '#7dd3fc',
            'code_label' => 'Matrícula / Cuenta Contrato',
            'code_placeholder' => 'Ej: Matrícula 045821 o Cuenta 1029384',
            'reading_placeholder' => 'Ej: 1.428 m³',
        ],
        'energia' => [
            'label' => 'Energía Eléctrica',
            'short' => 'Energía Eléctrica',
            'icon' => 'flash_on',
            'color' => '#b45309',
            'bg' => '#fef3c7',
            'border' => '#fcd34d',
            'code_label' => 'Código Cliente / NIC / NIU',
            'code_placeholder' => 'Ej: NIC 1029384 o Código 456789',
            'reading_placeholder' => 'Ej: 38.920 kWh',
        ],
        'gas' => [
            'label' => 'Gas Natural / GLP',
            'short' => 'Gas Natural',
            'icon' => 'whatshot',
            'color' => '#c2410c',
            'bg' => '#ffedd5',
            'border' => '#fdba74',
            'code_label' => 'Código de Usuario / Contrato',
            'code_placeholder' => 'Ej: Código 60845123',
            'reading_placeholder' => 'Ej: 812 m³',
        ],
        'aseo' => [
            'label' => 'Aseo y Recolección de Basuras',
            'short' => 'Aseo / Basuras',
            'icon' => 'delete_sweep',
            'color' => '#15803d',
            'bg' => '#dcfce7',
            'border' => '#86efac',
            'code_label' => 'Código de Suscriptor / Factura',
            'code_placeholder' => 'Ej: Suscriptor 73001234',
            'reading_placeholder' => 'No aplica / Frecuencia 3x sem.',
        ],
        'internet' => [
            'label' => 'Internet / Fibra Óptica',
            'short' => 'Internet / Fibra',
            'icon' => 'wifi',
            'color' => '#4338ca',
            'bg' => '#e0e7ff',
            'border' => '#a5b4fc',
            'code_label' => 'Referencia de Pago / Contrato',
            'code_placeholder' => 'Ej: Ref. 9012345678',
            'reading_placeholder' => 'Ej: Plan 300 Mbps Fibra',
        ],
        'television' => [
            'label' => 'Televisión / Cable',
            'short' => 'Televisión',
            'icon' => 'tv',
            'color' => '#7e22ce',
            'bg' => '#f3e8ff',
            'border' => '#d8b4fe',
            'code_label' => 'Contrato / Suscriptor TV',
            'code_placeholder' => 'Ej: Cuenta 88342190',
            'reading_placeholder' => 'Ej: 2 decodificadores HD',
        ],
        'telefonia' => [
            'label' => 'Telefonía Fija',
            'short' => 'Telefonía Fija',
            'icon' => 'phone',
            'color' => '#0f766e',
            'bg' => '#ccfbf1',
            'border' => '#5eead4',
            'code_label' => 'Número de Línea / Cuenta',
            'code_placeholder' => 'Ej: 608 2610000',
            'reading_placeholder' => 'Ej: Línea activa',
        ],
        'administracion' => [
            'label' => 'Administración Propiedad Horizontal (PH)',
            'short' => 'Administración PH',
            'icon' => 'domain',
            'color' => '#334155',
            'bg' => '#f1f5f9',
            'border' => '#cbd5e1',
            'code_label' => 'Referencia / Apto / Unidad PH',
            'code_placeholder' => 'Ej: Torre 2 - Apto 501',
            'reading_placeholder' => 'Ej: Paz y salvo vigente',
        ],
        'otro' => [
            'label' => 'Otro Servicio Público / Complementario',
            'short' => 'Otro Servicio',
            'icon' => 'settings',
            'color' => '#475569',
            'bg' => '#f8fafc',
            'border' => '#cbd5e1',
            'code_label' => 'Código / Referencia',
            'code_placeholder' => 'Ej: Código de contrato o referencia',
            'reading_placeholder' => 'Ej: Lectura o estado actual',
        ],
    ];

    public const METER_TYPES = [
        'Independiente',
        'Compartido',
        'Interno / Submedidor',
        'Prepago',
        'Comunitario / Veredal',
        'No aplica',
    ];

    public const RESPONSIBLE_PARTIES = [
        'Arrendatario',
        'Propietario',
        'Inmobiliaria',
        'Incluido en Canon',
        'Incluido en Administración',
        'Compartido (Propietario / Arrendatario)',
    ];

    public const PAYMENT_STATUSES = [
        'Al día',
        'Con saldo pendiente',
        'En acuerdo de pago',
        'Suspendido / Cortado',
        'En trámite de conexión',
        'No aplica',
    ];

    public const BILLING_CYCLES = [
        'Mensual',
        'Bimestral',
        'Trimestral',
        'Prepago',
        'Anual',
        'Otro',
    ];

    // RELACIONES

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

    public function providerEntity()
    {
        return $this->belongsTo(Entity::class, 'provider_entity_id', 'id');
    }

    // METADATOS Y CATÁLOGO COLOMBIA

    public static function serviceTypeMeta(?string $type): array
    {
        $key = strtolower(trim((string) $type));
        return self::SERVICE_TYPES[$key] ?? self::SERVICE_TYPES['otro'];
    }

    /**
     * Catálogo de empresas prestadoras de servicios públicos de Colombia (con prioridad Tolima/Ibagué y cobertura nacional).
     */
    public static function colombiaProvidersCatalog(): array
    {
        return [
            // TOLIMA / IBAGUÉ
            ['service_type' => 'acueducto', 'name' => 'IBAL S.A. E.S.P. Oficial (Ibagué)', 'regions' => ['tolima', 'ibague'], 'code_label' => 'Matrícula IBAL', 'phone' => '608 2756000 / Línea 116', 'portal_url' => 'https://www.ibal.gov.co/'],
            ['service_type' => 'energia', 'name' => 'Celsia Tolima S.A. E.S.P.', 'regions' => ['tolima', 'ibague', 'melgar', 'espinal', 'valle'], 'code_label' => 'Código Cliente / NIC Celsia', 'phone' => '018000 112 115 / Línea 115', 'portal_url' => 'https://www.celsia.com/'],
            ['service_type' => 'gas', 'name' => 'Alcanos de Colombia S.A. E.S.P.', 'regions' => ['tolima', 'ibague', 'huila', 'boyaca', 'cundinamarca', 'cauca'], 'code_label' => 'Código de Usuario Alcanos', 'phone' => '018000 954 141 / Emerg. 164', 'portal_url' => 'https://www.alcanosesp.com/'],
            ['service_type' => 'aseo', 'name' => 'Interaseo S.A.S. E.S.P. (Ibagué)', 'regions' => ['tolima', 'ibague'], 'code_label' => 'Código Suscriptor Interaseo', 'phone' => '018000 423 711', 'portal_url' => 'https://www.interaseo.com.co/'],
            ['service_type' => 'acueducto', 'name' => 'Empumelgar E.S.P. (Melgar)', 'regions' => ['tolima', 'melgar'], 'code_label' => 'Código Suscriptor', 'phone' => '608 2450328', 'portal_url' => ''],
            ['service_type' => 'acueducto', 'name' => 'EAPI E.S.P. (Espinal)', 'regions' => ['tolima', 'espinal'], 'code_label' => 'Matrícula / Suscriptor', 'phone' => '608 2483030', 'portal_url' => ''],
            ['service_type' => 'acueducto', 'name' => 'Acueducto Comunitario / Veredal', 'regions' => ['nacional', 'tolima'], 'code_label' => 'Código / Matrícula Usuario', 'phone' => '', 'portal_url' => ''],

            // BOGOTÁ Y CUNDINAMARCA
            ['service_type' => 'acueducto', 'name' => 'Empresa de Acueducto y Alcantarillado de Bogotá (EAAB)', 'regions' => ['bogota', 'cundinamarca'], 'code_label' => 'Cuenta Contrato EAAB', 'phone' => 'Línea 116 / 601 3447000', 'portal_url' => 'https://www.acueducto.com.co/'],
            ['service_type' => 'energia', 'name' => 'Enel Colombia (antes Codensa)', 'regions' => ['bogota', 'cundinamarca'], 'code_label' => 'Número de Cliente / Cuenta Enel', 'phone' => 'Línea 115 / 601 7115115', 'portal_url' => 'https://www.enel.com.co/'],
            ['service_type' => 'gas', 'name' => 'Vanti S.A. E.S.P. (Gas Natural)', 'regions' => ['bogota', 'cundinamarca', 'boyaca', 'santander'], 'code_label' => 'Cuenta Contrato Vanti', 'phone' => '601 3078121 / Emerg. 164', 'portal_url' => 'https://www.grupovanti.com/'],
            ['service_type' => 'aseo', 'name' => 'Promoambiental / Lime / Ciudad Limpia / Área Limpia', 'regions' => ['bogota', 'cundinamarca'], 'code_label' => 'Cuenta Contrato Aseo', 'phone' => 'Línea 110', 'portal_url' => ''],

            // MEDELLÍN Y ANTIOQUIA
            ['service_type' => 'acueducto', 'name' => 'EPM - Empresas Públicas de Medellín (Agua)', 'regions' => ['antioquia', 'medellin'], 'code_label' => 'Contrato EPM', 'phone' => '604 4444115 / 018000 415 115', 'portal_url' => 'https://www.epm.com.co/'],
            ['service_type' => 'energia', 'name' => 'EPM - Empresas Públicas de Medellín (Energía)', 'regions' => ['antioquia', 'medellin'], 'code_label' => 'Contrato EPM', 'phone' => '604 4444115 / 018000 415 115', 'portal_url' => 'https://www.epm.com.co/'],
            ['service_type' => 'gas', 'name' => 'EPM - Empresas Públicas de Medellín (Gas)', 'regions' => ['antioquia', 'medellin'], 'code_label' => 'Contrato EPM', 'phone' => '604 4444115 / Emerg. 164', 'portal_url' => 'https://www.epm.com.co/'],
            ['service_type' => 'aseo', 'name' => 'Emvarias Grupo EPM', 'regions' => ['antioquia', 'medellin'], 'code_label' => 'Contrato Emvarias / EPM', 'phone' => '604 4445636', 'portal_url' => 'https://www.emvarias.com.co/'],

            // CALI Y VALLE DEL CAUCA
            ['service_type' => 'acueducto', 'name' => 'EMCALI E.I.C.E. E.S.P. (Acueducto)', 'regions' => ['valle', 'cali'], 'code_label' => 'Contrato EMCALI', 'phone' => 'Línea 177 / 602 5240177', 'portal_url' => 'https://www.emcali.com.co/'],
            ['service_type' => 'energia', 'name' => 'EMCALI E.I.C.E. E.S.P. (Energía)', 'regions' => ['valle', 'cali'], 'code_label' => 'Contrato EMCALI', 'phone' => 'Línea 177 / 602 5240177', 'portal_url' => 'https://www.emcali.com.co/'],
            ['service_type' => 'gas', 'name' => 'Gases de Occidente S.A. E.S.P.', 'regions' => ['valle', 'cali', 'cauca'], 'code_label' => 'Contrato GdO', 'phone' => '602 4187333 / Emerg. 164', 'portal_url' => 'https://www.gdo.com.co/'],
            ['service_type' => 'aseo', 'name' => 'Veolia / Promoambiental / Ciudad Limpia Valle', 'regions' => ['valle', 'cali'], 'code_label' => 'Código Suscriptor Aseo', 'phone' => '018000 950 096', 'portal_url' => ''],

            // CARIBE, SANTANDER, EJE CAFETERO, HUILA Y META
            ['service_type' => 'acueducto', 'name' => 'Triple A de Barranquilla S.A. E.S.P.', 'regions' => ['atlantico', 'barranquilla'], 'code_label' => 'Póliza Triple A', 'phone' => 'Línea 116 / 605 3614000', 'portal_url' => 'https://www.aaa.com.co/'],
            ['service_type' => 'acueducto', 'name' => 'Aguas de Cartagena S.A. E.S.P.', 'regions' => ['bolivar', 'cartagena'], 'code_label' => 'Póliza Acuacar', 'phone' => 'Línea 116 / 605 6943337', 'portal_url' => 'https://www.acuacar.com/'],
            ['service_type' => 'energia', 'name' => 'Air-e S.A.S. E.S.P.', 'regions' => ['atlantico', 'barranquilla', 'magdalena', 'guajira'], 'code_label' => 'NIC Air-e', 'phone' => 'Línea 115 / 605 3225016', 'portal_url' => 'https://www.air-e.com/'],
            ['service_type' => 'energia', 'name' => 'Afinia Grupo EPM', 'regions' => ['bolivar', 'cartagena', 'cordoba', 'sucre', 'cesar'], 'code_label' => 'NIC Afinia', 'phone' => 'Línea 115 / 018000 919 191', 'portal_url' => 'https://www.afinia.com.co/'],
            ['service_type' => 'gas', 'name' => 'Gases del Caribe S.A. E.S.P.', 'regions' => ['atlantico', 'barranquilla', 'magdalena', 'cesar'], 'code_label' => 'Contrato Gases del Caribe', 'phone' => '605 3227000 / Emerg. 164', 'portal_url' => 'https://gascaribe.com/'],
            ['service_type' => 'gas', 'name' => 'Surtigas S.A. E.S.P.', 'regions' => ['bolivar', 'cartagena', 'cordoba', 'sucre'], 'code_label' => 'Contrato Surtigas', 'phone' => '018000 910 164 / Emerg. 164', 'portal_url' => 'https://www.surtigas.com.co/'],
            ['service_type' => 'acueducto', 'name' => 'Acueducto Metropolitano de Bucaramanga (AMB)', 'regions' => ['santander', 'bucaramanga'], 'code_label' => 'Código Suscriptor AMB', 'phone' => '607 6320220', 'portal_url' => 'https://www.amb.com.co/'],
            ['service_type' => 'energia', 'name' => 'ESSA Grupo EPM (Santander)', 'regions' => ['santander', 'bucaramanga'], 'code_label' => 'Cuenta ESSA', 'phone' => '018000 971 903 / Línea 115', 'portal_url' => 'https://www.essa.com.co/'],
            ['service_type' => 'acueducto', 'name' => 'Aguas y Aguas de Pereira / EPA / Aguas de Manizales', 'regions' => ['risaralda', 'pereira', 'quindio', 'armenia', 'caldas', 'manizales'], 'code_label' => 'Matrícula / Suscriptor', 'phone' => 'Línea 116', 'portal_url' => ''],
            ['service_type' => 'energia', 'name' => 'CHEC / EDEQ / Energía de Pereira', 'regions' => ['risaralda', 'pereira', 'quindio', 'armenia', 'caldas', 'manizales'], 'code_label' => 'Cuenta / NIU', 'phone' => 'Línea 115', 'portal_url' => ''],
            ['service_type' => 'gas', 'name' => 'Efigas S.A. E.S.P. (Eje Cafetero)', 'regions' => ['risaralda', 'pereira', 'quindio', 'armenia', 'caldas', 'manizales'], 'code_label' => 'Contrato Efigas', 'phone' => '018000 966 344 / Emerg. 164', 'portal_url' => 'https://www.efigas.com.co/'],
            ['service_type' => 'energia', 'name' => 'Electrohuila S.A. E.S.P.', 'regions' => ['huila', 'neiva'], 'code_label' => 'NIU Electrohuila', 'phone' => '018000 952 115 / Línea 115', 'portal_url' => 'https://www.electrohuila.com.co/'],
            ['service_type' => 'energia', 'name' => 'EMSA E.S.P. (Meta)', 'regions' => ['meta', 'villavicencio'], 'code_label' => 'Código Cliente EMSA', 'phone' => '018000 918 615 / Línea 115', 'portal_url' => 'https://www.electrificadoradelmeta.com.co/'],
            ['service_type' => 'gas', 'name' => 'Llanogas S.A. E.S.P.', 'regions' => ['meta', 'villavicencio'], 'code_label' => 'Código de Usuario Llanogas', 'phone' => '018000 932 222 / Emerg. 164', 'portal_url' => 'https://www.llanogas.com/'],
            ['service_type' => 'aseo', 'name' => 'Veolia Colombia E.S.P.', 'regions' => ['nacional'], 'code_label' => 'Código Suscriptor Veolia', 'phone' => '018000 950 096', 'portal_url' => 'https://www.veolia.com.co/'],

            // INTERNET, TV Y TELEFONÍA (NACIONAL)
            ['service_type' => 'internet', 'name' => 'Claro Hogar Colombia', 'regions' => ['nacional'], 'code_label' => 'Referencia de Pago Claro', 'phone' => '018000 341 818 / *611', 'portal_url' => 'https://www.claro.com.co/'],
            ['service_type' => 'internet', 'name' => 'Movistar Fibra Colombia', 'regions' => ['nacional'], 'code_label' => 'Referencia de Pago Movistar', 'phone' => '018000 930 930 / *611', 'portal_url' => 'https://www.movistar.com.co/'],
            ['service_type' => 'internet', 'name' => 'Tigo Hogar / UNE', 'regions' => ['nacional'], 'code_label' => 'Contrato / Referencia Tigo', 'phone' => '018000 422 222 / *300', 'portal_url' => 'https://www.tigo.com.co/'],
            ['service_type' => 'internet', 'name' => 'ETB Fibra Óptica', 'regions' => ['bogota', 'cundinamarca', 'nacional'], 'code_label' => 'Cuenta Facturación ETB', 'phone' => '601 3777777', 'portal_url' => 'https://etb.com/'],
            ['service_type' => 'internet', 'name' => 'Somos Internet / Movistar / Starlink / Proveedor Local', 'regions' => ['nacional'], 'code_label' => 'Contrato / ID Suscriptor', 'phone' => '', 'portal_url' => ''],
            ['service_type' => 'television', 'name' => 'Claro TV / DIRECTV / Movistar TV / Tigo TV', 'regions' => ['nacional'], 'code_label' => 'Cuenta / Referencia TV', 'phone' => '', 'portal_url' => ''],
            ['service_type' => 'telefonia', 'name' => 'Claro / Movistar / Tigo / ETB Telefonía Fija', 'regions' => ['nacional'], 'code_label' => 'Número de Línea / Cuenta', 'phone' => '', 'portal_url' => ''],

            // ADMINISTRACIÓN PH
            ['service_type' => 'administracion', 'name' => 'Administración del Conjunto / Edificio PH', 'regions' => ['nacional'], 'code_label' => 'Unidad / Torre / Apto / Ref. Pago', 'phone' => '', 'portal_url' => ''],
        ];
    }

    /**
     * Crea o actualiza la tabla `property_public_services` de forma idempotente.
     */
    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('property_public_services')) {
                Schema::create('property_public_services', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('property_id')->index();
                    $table->string('service_type', 40)->default('acueducto')->index();
                    $table->unsignedBigInteger('provider_entity_id')->nullable()->index();
                    $table->string('provider_name', 180)->nullable();
                    $table->string('account_code', 100)->nullable()->index();
                    $table->string('meter_number', 80)->nullable();
                    $table->string('meter_type', 40)->nullable();
                    $table->string('stratum_or_tariff', 60)->nullable();
                    $table->string('holder_name', 160)->nullable();
                    $table->string('responsible_party', 60)->nullable();
                    $table->string('billing_cycle', 40)->nullable();
                    $table->string('due_day', 40)->nullable();
                    $table->decimal('average_monthly_cost', 14, 2)->nullable();
                    $table->string('payment_status', 50)->default('Al día');
                    $table->string('last_reading', 80)->nullable();
                    $table->string('provider_phone', 80)->nullable();
                    $table->string('payment_portal_url', 255)->nullable();
                    $table->text('notes')->nullable();
                    $table->integer('sort_order')->default(0);
                    $table->unsignedBigInteger('creator_id')->nullable();
                    $table->unsignedBigInteger('editor_id')->nullable();
                    $table->unsignedBigInteger('deleter_id')->nullable();
                    $table->timestamps();
                    $table->softDeletes();
                });
                return;
            }

            $existing = array_flip(Schema::getColumnListing('property_public_services'));
            $toAdd = [
                'provider_entity_id' => fn(Blueprint $t) => $t->unsignedBigInteger('provider_entity_id')->nullable()->index(),
                'provider_name' => fn(Blueprint $t) => $t->string('provider_name', 180)->nullable(),
                'account_code' => fn(Blueprint $t) => $t->string('account_code', 100)->nullable()->index(),
                'meter_number' => fn(Blueprint $t) => $t->string('meter_number', 80)->nullable(),
                'meter_type' => fn(Blueprint $t) => $t->string('meter_type', 40)->nullable(),
                'stratum_or_tariff' => fn(Blueprint $t) => $t->string('stratum_or_tariff', 60)->nullable(),
                'holder_name' => fn(Blueprint $t) => $t->string('holder_name', 160)->nullable(),
                'responsible_party' => fn(Blueprint $t) => $t->string('responsible_party', 60)->nullable(),
                'billing_cycle' => fn(Blueprint $t) => $t->string('billing_cycle', 40)->nullable(),
                'due_day' => fn(Blueprint $t) => $t->string('due_day', 40)->nullable(),
                'average_monthly_cost' => fn(Blueprint $t) => $t->decimal('average_monthly_cost', 14, 2)->nullable(),
                'payment_status' => fn(Blueprint $t) => $t->string('payment_status', 50)->default('Al día'),
                'last_reading' => fn(Blueprint $t) => $t->string('last_reading', 80)->nullable(),
                'provider_phone' => fn(Blueprint $t) => $t->string('provider_phone', 80)->nullable(),
                'payment_portal_url' => fn(Blueprint $t) => $t->string('payment_portal_url', 255)->nullable(),
                'notes' => fn(Blueprint $t) => $t->text('notes')->nullable(),
                'sort_order' => fn(Blueprint $t) => $t->integer('sort_order')->default(0),
                'creator_id' => fn(Blueprint $t) => $t->unsignedBigInteger('creator_id')->nullable(),
                'editor_id' => fn(Blueprint $t) => $t->unsignedBigInteger('editor_id')->nullable(),
                'deleter_id' => fn(Blueprint $t) => $t->unsignedBigInteger('deleter_id')->nullable(),
                'deleted_at' => fn(Blueprint $t) => $t->softDeletes(),
            ];

            $missing = [];
            foreach ($toAdd as $col => $cb) {
                if (!isset($existing[$col])) {
                    $missing[$col] = $cb;
                }
            }
            if (!empty($missing)) {
                Schema::table('property_public_services', function (Blueprint $table) use ($missing) {
                    foreach ($missing as $cb) {
                        $cb($table);
                    }
                });
            }
        } catch (\Throwable $e) {
            // Silencioso si no hay conexión a BD activa
        }
    }

    /**
     * Obtiene los servicios públicos registrados de un inmueble ordenados.
     */
    public static function forProperty(int $propertyId): Collection
    {
        self::ensureSchemaReady();
        try {
            if (!Schema::hasTable('property_public_services')) {
                return collect();
            }
            return self::with(['providerEntity'])
                ->where('property_id', $propertyId)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Sincroniza la lista de servicios públicos enviados desde el formulario create/edit de inmuebles.
     *
     * @param  array<int|string, array<string, mixed>>  $rawRows
     */
    public static function syncForProperty(Property $property, array $rawRows): Collection
    {
        self::ensureSchemaReady();
        if (!Schema::hasTable('property_public_services')) {
            return collect();
        }

        $propertyId = (int) $property->id;
        $actorId = null;
        try {
            $actorId = auth()->id() ? (int) auth()->id() : null;
        } catch (\Throwable $e) {}

        $cleanRows = [];
        $order = 0;
        foreach ($rawRows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $serviceType = strtolower(trim((string) ($row['service_type'] ?? 'otro')));
            if (!isset(self::SERVICE_TYPES[$serviceType])) {
                $serviceType = 'otro';
            }

            $providerName = trim((string) ($row['provider_name'] ?? ''));
            $accountCode = trim((string) ($row['account_code'] ?? ''));
            $meterNumber = trim((string) ($row['meter_number'] ?? ''));
            $notes = trim((string) ($row['notes'] ?? ''));
            $providerEntityId = !empty($row['provider_entity_id']) && is_numeric($row['provider_entity_id'])
                ? (int) $row['provider_entity_id']
                : null;

            // Omitir filas completamente vacías
            if ($providerName === '' && $accountCode === '' && $meterNumber === '' && $notes === '' && $providerEntityId === null) {
                continue;
            }

            $rawCost = trim((string) ($row['average_monthly_cost'] ?? ''));
            $cost = null;
            if ($rawCost !== '') {
                $digits = preg_replace('/[^\d]/', '', $rawCost);
                if ($digits !== '') {
                    $cost = (float) $digits;
                }
            }

            $portalUrl = trim((string) ($row['payment_portal_url'] ?? ''));
            if ($portalUrl !== '' && !preg_match('/^https?:\/\//i', $portalUrl)) {
                $portalUrl = 'https://' . $portalUrl;
            }

            $cleanRows[] = [
                'id' => !empty($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null,
                'property_id' => $propertyId,
                'service_type' => $serviceType,
                'provider_entity_id' => $providerEntityId,
                'provider_name' => $providerName !== '' ? mb_substr($providerName, 0, 180, 'UTF-8') : self::serviceTypeMeta($serviceType)['short'],
                'account_code' => $accountCode !== '' ? mb_substr($accountCode, 0, 100, 'UTF-8') : null,
                'meter_number' => $meterNumber !== '' ? mb_substr($meterNumber, 0, 80, 'UTF-8') : null,
                'meter_type' => trim((string) ($row['meter_type'] ?? '')) ?: null,
                'stratum_or_tariff' => trim((string) ($row['stratum_or_tariff'] ?? '')) ?: null,
                'holder_name' => trim((string) ($row['holder_name'] ?? '')) ?: null,
                'responsible_party' => trim((string) ($row['responsible_party'] ?? '')) ?: null,
                'billing_cycle' => trim((string) ($row['billing_cycle'] ?? '')) ?: null,
                'due_day' => trim((string) ($row['due_day'] ?? '')) ?: null,
                'average_monthly_cost' => $cost,
                'payment_status' => trim((string) ($row['payment_status'] ?? '')) ?: 'Al día',
                'last_reading' => trim((string) ($row['last_reading'] ?? '')) ?: null,
                'provider_phone' => trim((string) ($row['provider_phone'] ?? '')) ?: null,
                'payment_portal_url' => $portalUrl !== '' ? mb_substr($portalUrl, 0, 255, 'UTF-8') : null,
                'notes' => $notes !== '' ? $notes : null,
                'sort_order' => $order++,
            ];
        }

        $keptIds = [];
        DB::transaction(function () use ($propertyId, $cleanRows, $actorId, &$keptIds) {
            foreach ($cleanRows as $r) {
                $existingId = $r['id'];
                unset($r['id']);

                $model = null;
                if ($existingId) {
                    $model = self::withTrashed()
                        ->where('id', $existingId)
                        ->where('property_id', $propertyId)
                        ->first();
                    if ($model) {
                        if ($model->deleted_at) {
                            $model->restore();
                        }
                        if ($actorId !== null) {
                            $r['editor_id'] = $actorId;
                        }
                        $model->update($r);
                    }
                }
                if (!$model) {
                    if ($actorId !== null) {
                        $r['creator_id'] = $actorId;
                    }
                    $model = self::create($r);
                }
                $keptIds[] = $model->id;
            }

            $removeQ = self::where('property_id', $propertyId);
            if (!empty($keptIds)) {
                $removeQ->whereNotIn('id', $keptIds);
            }
            if ($actorId !== null) {
                try {
                    (clone $removeQ)->update(['deleter_id' => $actorId]);
                } catch (\Throwable $ignore) {}
            }
            $removeQ->delete();
        });

        return self::forProperty($propertyId);
    }

    /**
     * Convierte los servicios públicos del inmueble al formato de Actas de Inventario (`utilities_json`).
     */
    public static function toInventoryUtilities(int $propertyId): array
    {
        $rows = self::forProperty($propertyId);
        if ($rows->isEmpty()) {
            return [];
        }

        $out = [];
        foreach ($rows as $svc) {
            $meta = self::serviceTypeMeta($svc->service_type);
            $label = mb_strtoupper($meta['short'], 'UTF-8');
            if (!empty($svc->provider_name)) {
                $label .= ' — ' . $svc->provider_name;
            }
            $accountParts = array_filter([
                $svc->account_code ? ('Cód: ' . $svc->account_code) : null,
                $svc->meter_number ? ('Medidor: ' . $svc->meter_number) : null,
            ]);
            $obsParts = array_filter([
                $svc->meter_type ? ('Medidor ' . $svc->meter_type) : null,
                $svc->responsible_party ? ('Paga: ' . $svc->responsible_party) : null,
                $svc->notes ?: null,
            ]);

            $out[] = [
                'name' => $label,
                'account_no' => implode(' · ', $accountParts),
                'initial_reading' => (string) ($svc->last_reading ?? ''),
                'final_reading' => '',
                'status' => (string) ($svc->payment_status ?: 'Al día'),
                'observations' => implode(' | ', $obsParts),
            ];
        }

        return $out;
    }

    /**
     * Resumen textual limpio para contratos jurídicos, variables dinámicas y WhatsApp.
     */
    public static function formatSummaryForDocuments(int $propertyId): string
    {
        $rows = self::forProperty($propertyId);
        if ($rows->isEmpty()) {
            return 'Sin servicios públicos registrados en ficha del inmueble.';
        }

        $lines = [];
        foreach ($rows as $svc) {
            $meta = self::serviceTypeMeta($svc->service_type);
            $parts = [$meta['short'] . ': ' . ($svc->provider_name ?: 'Empresa no especificada')];
            if (!empty($svc->account_code)) {
                $parts[] = 'Código/Contrato: ' . $svc->account_code;
            }
            if (!empty($svc->meter_number)) {
                $parts[] = 'Medidor: ' . $svc->meter_number . ($svc->meter_type ? ' (' . $svc->meter_type . ')' : '');
            }
            if (!empty($svc->responsible_party)) {
                $parts[] = 'Responsable: ' . $svc->responsible_party;
            }
            if (!empty($svc->payment_status)) {
                $parts[] = 'Estado: ' . $svc->payment_status;
            }
            $lines[] = '• ' . implode(' | ', $parts);
        }

        return implode("\n", $lines);
    }

    public function formattedAverageCost(): ?string
    {
        if ($this->average_monthly_cost === null || (float) $this->average_monthly_cost <= 0) {
            return null;
        }
        return '$' . number_format((float) $this->average_monthly_cost, 0, ',', '.');
    }

    public function statusBadgeColors(): array
    {
        $st = mb_strtolower(trim((string) $this->payment_status), 'UTF-8');
        if (str_contains($st, 'suspend') || str_contains($st, 'cortad')) {
            return ['bg' => '#fee2e2', 'color' => '#991b1b', 'border' => '#fecaca'];
        }
        if (str_contains($st, 'saldo') || str_contains($st, 'acuerdo') || str_contains($st, 'trámite') || str_contains($st, 'tramite')) {
            return ['bg' => '#fef3c7', 'color' => '#92400e', 'border' => '#fde68a'];
        }
        if (str_contains($st, 'no aplica')) {
            return ['bg' => '#f1f5f9', 'color' => '#475569', 'border' => '#cbd5e1'];
        }
        return ['bg' => '#dcfce7', 'color' => '#166534', 'border' => '#bbf7d0'];
    }
}
