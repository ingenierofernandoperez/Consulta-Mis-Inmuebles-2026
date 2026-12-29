<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Modelo unificado de Copropiedades / Propiedad Horizontal (Ley 675 de 2001) y Complejos Inmobiliarios.
 * Respalda tanto la tabla histórica `complexes` (vinculada por `complex_code` y `copropiedad_id` a `properties`)
 * como toda la gestión jurídica y administrativa de Propiedad Horizontal en Colombia.
 */
class Complex extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'complexes';

    protected $primaryKey = 'id';

    public const PH_REGIMES = [
        'Residencial'           => 'Uso Residencial (Ley 675 Art. 3)',
        'Comercial'             => 'Uso Comercial / Empresarial',
        'Mixto'                 => 'Uso Mixto (Residencial + Comercial)',
        'Campestre / Turístico' => 'Condominio Campestre / Vacacional',
        'Industrial / Logístico'=> 'Parque Industrial / Bodegas P.H.',
    ];

    public const ADMIN_TYPES = [
        'Persona Natural'                 => 'Persona Natural (Administrador independiente)',
        'Persona Jurídica (Empresa P.H.)' => 'Persona Jurídica (Empresa Administradora P.H.)',
        'Consejo / Provisional'           => 'Administración Provisional / Constructora',
    ];

    public const PETS_POLICIES = [
        'Permitidas'        => 'Permitidas (con reglamento de tenencia responsable)',
        'Con Restricciones' => 'Con restricciones de tamaño / razas / áreas comunes',
        'No Permitidas'     => 'No permitidas en la copropiedad',
    ];

    public const AMENITIES_CATALOG = [
        'Portería y Vigilancia 24/7',
        'Circuito Cerrado de TV (CCTV)',
        'Piscina Adultos / Niños',
        'Salón Social / Eventos',
        'Gimnasio Dotado',
        'Parque Infantil',
        'Zona BBQ / Quiosco',
        'Cancha Múltiple / Sintética',
        'Parqueadero de Visitantes',
        'Ascensor(es)',
        'Planta Eléctrica de Emergencia',
        'Tanque de Reserva de Agua',
        'Sauna / Turco / Jacuzzi',
        'Senderos Ecológicos / Zonas Verdes',
        'Coworking / Sala de Juntas',
        'Zona de Mascotas (Pet Park)',
        'Shut de Basuras / Cuarto Técnico',
        'Citofonía / Control Biométrico',
    ];

    protected $fillable = [
        'type_complex_id',
        'complex_name',
        'complex_slug',
        'complex_code',
        'nit',
        'ph_regime',
        'is_ph',
        'country_code',
        'state_code',
        'city_code',
        'neighborhood_code',
        'neighborhood_name_text',
        'address',
        'stratum',
        'total_units',
        'towers_blocks',
        'admin_fee_approx',
        'admin_name',
        'admin_type',
        'admin_document',
        'admin_phone',
        'admin_email',
        'admin_office_hours',
        'admin_term_end',
        'council_president',
        'fiscal_reviewer',
        'legal_personhood_number',
        'legal_personhood_date',
        'website',
        'bank_info',
        'amenities_json',
        'pets_policy',
        'moving_rules',
        'source_origin',
        'verified_at',
        'latitude',
        'longitude',
        'description',
        'active',
    ];

    protected $dates = [
        'deleted_at',
    ];

    protected static bool $schemaChecked = false;

    /**
     * Garantiza idempotentemente que la tabla `complexes` cuente con todas las columnas
     * de Propiedad Horizontal (Ley 675 de 2001) y compatibilidad nula para barrios opcionales.
     */
    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('complexes')) {
                return;
            }

            $columnsToAdd = [
                'nit'                     => fn (Blueprint $t) => $t->string('nit', 45)->nullable()->after('complex_code'),
                'ph_regime'               => fn (Blueprint $t) => $t->string('ph_regime', 40)->nullable()->default('Residencial')->after('nit'),
                'is_ph'                   => fn (Blueprint $t) => $t->string('is_ph', 5)->nullable()->default('Si')->after('ph_regime'),
                'neighborhood_name_text'  => fn (Blueprint $t) => $t->string('neighborhood_name_text', 150)->nullable()->after('neighborhood_code'),
                'address'                 => fn (Blueprint $t) => $t->string('address', 255)->nullable()->after('neighborhood_name_text'),
                'stratum'                 => fn (Blueprint $t) => $t->string('stratum', 25)->nullable()->after('address'),
                'total_units'             => fn (Blueprint $t) => $t->unsignedInteger('total_units')->nullable()->after('stratum'),
                'towers_blocks'           => fn (Blueprint $t) => $t->string('towers_blocks', 90)->nullable()->after('total_units'),
                'admin_fee_approx'        => fn (Blueprint $t) => $t->decimal('admin_fee_approx', 14, 2)->nullable()->after('towers_blocks'),
                'admin_name'              => fn (Blueprint $t) => $t->string('admin_name', 190)->nullable()->after('admin_fee_approx'),
                'admin_type'              => fn (Blueprint $t) => $t->string('admin_type', 45)->nullable()->default('Persona Natural')->after('admin_name'),
                'admin_document'          => fn (Blueprint $t) => $t->string('admin_document', 45)->nullable()->after('admin_type'),
                'admin_phone'             => fn (Blueprint $t) => $t->string('admin_phone', 80)->nullable()->after('admin_document'),
                'admin_email'             => fn (Blueprint $t) => $t->string('admin_email', 160)->nullable()->after('admin_phone'),
                'admin_office_hours'      => fn (Blueprint $t) => $t->string('admin_office_hours', 160)->nullable()->after('admin_email'),
                'admin_term_end'          => fn (Blueprint $t) => $t->date('admin_term_end')->nullable()->after('admin_office_hours'),
                'council_president'       => fn (Blueprint $t) => $t->string('council_president', 170)->nullable()->after('admin_term_end'),
                'fiscal_reviewer'         => fn (Blueprint $t) => $t->string('fiscal_reviewer', 170)->nullable()->after('council_president'),
                'legal_personhood_number' => fn (Blueprint $t) => $t->string('legal_personhood_number', 90)->nullable()->after('fiscal_reviewer'),
                'legal_personhood_date'   => fn (Blueprint $t) => $t->string('legal_personhood_date', 50)->nullable()->after('legal_personhood_number'),
                'website'                 => fn (Blueprint $t) => $t->string('website', 220)->nullable()->after('legal_personhood_date'),
                'bank_info'               => fn (Blueprint $t) => $t->string('bank_info', 255)->nullable()->after('website'),
                'amenities_json'          => fn (Blueprint $t) => $t->text('amenities_json')->nullable()->after('bank_info'),
                'pets_policy'             => fn (Blueprint $t) => $t->string('pets_policy', 45)->nullable()->after('amenities_json'),
                'moving_rules'            => fn (Blueprint $t) => $t->text('moving_rules')->nullable()->after('pets_policy'),
                'source_origin'           => fn (Blueprint $t) => $t->string('source_origin', 180)->nullable()->after('moving_rules'),
                'verified_at'             => fn (Blueprint $t) => $t->timestamp('verified_at')->nullable()->after('source_origin'),
                'latitude'                => fn (Blueprint $t) => $t->string('latitude', 32)->nullable()->after('verified_at'),
                'longitude'               => fn (Blueprint $t) => $t->string('longitude', 32)->nullable()->after('latitude'),
            ];

            $missing = [];
            foreach ($columnsToAdd as $col => $callback) {
                if (!Schema::hasColumn('complexes', $col)) {
                    $missing[$col] = $callback;
                }
            }

            if (!empty($missing)) {
                Schema::table('complexes', function (Blueprint $table) use ($missing) {
                    foreach ($missing as $callback) {
                        $callback($table);
                    }
                });
            }

            // Hacer `neighborhood_code`, `description` y `complex_code` nulables respetando su tipo/FK exacto en MySQL
            self::makeColumnNullableSafe('complexes', 'neighborhood_code', true);
            self::makeColumnNullableSafe('complexes', 'description', false);
            self::makeColumnNullableSafe('complexes', 'complex_code', false);
        } catch (\Throwable $e) {
            Log::warning('Complex::ensureSchemaReady error: ' . $e->getMessage());
        }
    }

    /**
     * Cambia una columna a NULL usando su COLUMN_TYPE / CHARACTER SET / COLLATION exactos de MySQL.
     * Si una llave foránea bloquea el cambio, la elimina y reintenta de forma segura.
     */
    protected static function makeColumnNullableSafe(string $table, string $column, bool $allowDropFk = false): void
    {
        try {
            $dbName = DB::getDatabaseName();
            $colInfo = DB::selectOne(
                'SELECT COLUMN_TYPE, IS_NULLABLE, CHARACTER_SET_NAME, COLLATION_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
                [$dbName, $table, $column]
            );
            if (!$colInfo || strtoupper((string) ($colInfo->IS_NULLABLE ?? '')) === 'YES') {
                return;
            }

            $typeDef = (string) $colInfo->COLUMN_TYPE;
            $charsetSql = !empty($colInfo->CHARACTER_SET_NAME) ? (' CHARACTER SET ' . $colInfo->CHARACTER_SET_NAME) : '';
            $collateSql = !empty($colInfo->COLLATION_NAME) ? (' COLLATE ' . $colInfo->COLLATION_NAME) : '';
            $alterSql = "ALTER TABLE `{$table}` MODIFY `{$column}` {$typeDef}{$charsetSql}{$collateSql} NULL DEFAULT NULL";

            try {
                DB::statement($alterSql);
                return;
            } catch (\Throwable $firstErr) {
                if (!$allowDropFk) {
                    return;
                }
                // Buscar y soltar FKs sobre esa columna para permitir NULL en copropiedades de cualquier municipio
                $fks = DB::select(
                    'SELECT DISTINCT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
                    [$dbName, $table, $column]
                );
                foreach ($fks as $fk) {
                    if (!empty($fk->CONSTRAINT_NAME)) {
                        try {
                            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
                        } catch (\Throwable $dropErr) {
                        }
                    }
                }
                DB::statement($alterSql);
            }
        } catch (\Throwable $e) {
            Log::warning("Complex::makeColumnNullableSafe({$table}.{$column}) error: " . $e->getMessage());
        }
    }

    public static function isNeighborhoodCodeNullable(): bool
    {
        try {
            $dbName = DB::getDatabaseName();
            $colInfo = DB::selectOne(
                'SELECT IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
                [$dbName, 'complexes', 'neighborhood_code']
            );
            return !$colInfo || strtoupper((string) ($colInfo->IS_NULLABLE ?? '')) === 'YES';
        } catch (\Throwable $e) {
            return true;
        }
    }

    /**
     * Genera un código único legible para nuevas copropiedades (ej: PH-73001-0142).
     */
    public static function generateCode(?string $cityCode = null): string
    {
        $prefix = 'PH';
        $cityTag = preg_replace('/[^A-Za-z0-9]/', '', (string) $cityCode);
        if ($cityTag !== '') {
            $prefix .= '-' . substr($cityTag, 0, 8);
        }
        $next = (int) (self::withTrashed()->max('id') ?? 0) + 1;
        $candidate = $prefix . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        while (self::withTrashed()->where('complex_code', $candidate)->exists()) {
            $next++;
            $candidate = $prefix . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        }
        return $candidate;
    }

    // ==================== RELACIONES ====================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function type_complex()
    {
        return $this->belongsTo(TypeComplex::class, 'type_complex_id', 'id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'complex_code', 'complex_code');
    }

    /**
     * Retorna todos los inmuebles vinculados a esta copropiedad (ya sea por `copropiedad_id` o `complex_code`).
     */
    public function linkedProperties()
    {
        $hasCopCol = Schema::hasColumn('properties', 'copropiedad_id');
        return Property::with(['category', 'status', 'city', 'agent'])
            ->where(function ($q) use ($hasCopCol) {
                if ($hasCopCol) {
                    $q->where('copropiedad_id', $this->id);
                }
                if (!empty($this->complex_code)) {
                    $hasCopCol
                        ? $q->orWhere('complex_code', $this->complex_code)
                        : $q->where('complex_code', $this->complex_code);
                }
            })
            ->orderByDesc('id')
            ->get();
    }

    public function linkedPropertiesCount(): int
    {
        try {
            $hasCopCol = Schema::hasColumn('properties', 'copropiedad_id');
            return Property::where(function ($q) use ($hasCopCol) {
                if ($hasCopCol) {
                    $q->where('copropiedad_id', $this->id);
                }
                if (!empty($this->complex_code)) {
                    $hasCopCol
                        ? $q->orWhere('complex_code', $this->complex_code)
                        : $q->where('complex_code', $this->complex_code);
                }
            })->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code', 'country_code');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_code', 'state_code');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_code', 'city_code');
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class, 'neighborhood_code', 'neighborhood_code');
    }

    // ==================== HELPERS DE PRESENTACIÓN ====================

    public function amenitiesList(): array
    {
        $raw = $this->amenities_json;
        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw)));
        }
        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }
        }
        return [];
    }

    public function resolvedNeighborhoodName(): string
    {
        $fromRel = trim((string) optional($this->neighborhood)->neighborhood_name);
        if ($fromRel !== '') {
            return $fromRel;
        }
        return trim((string) ($this->neighborhood_name_text ?? ''));
    }

    public function formattedLocation(): string
    {
        $parts = array_filter([
            $this->resolvedNeighborhoodName(),
            optional($this->city)->city_name,
            optional($this->state)->state_name,
        ]);
        return implode(', ', $parts) ?: 'Colombia';
    }

    public function adminWhatsappUrl(?string $message = null): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->admin_phone ?? ''));
        if (strlen($digits) === 10 && str_starts_with($digits, '3')) {
            $digits = '57' . $digits;
        } elseif (strlen($digits) < 10) {
            return null;
        }
        $msg = $message ?: ('Hola, me comunico desde Consulta Mis Inmuebles S.A.S. respecto a la copropiedad ' . $this->complex_name . '.');
        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($msg);
    }

    /**
     * Snapshot estructurado para auto-relleno en Inmuebles, Constancias y Contratos.
     */
    public function toPhSnapshot(): array
    {
        return [
            'id'           => (int) $this->id,
            'complex_code' => (string) ($this->complex_code ?? ''),
            'name'         => (string) ($this->complex_name ?? ''),
            'nit'          => (string) ($this->nit ?? ''),
            'ph_regime'    => (string) ($this->ph_regime ?: 'Residencial'),
            'is_ph'        => (string) ($this->is_ph ?: 'Si'),
            'type_complex' => (string) (optional($this->type_complex)->name ?? ''),
            'type_complex_id' => $this->type_complex_id ? (int) $this->type_complex_id : null,
            'address'      => (string) ($this->address ?? ''),
            'neighborhood' => $this->resolvedNeighborhoodName(),
            'city'         => (string) (optional($this->city)->city_name ?? ''),
            'city_code'    => (string) ($this->city_code ?? ''),
            'state'        => (string) (optional($this->state)->state_name ?? ''),
            'state_code'   => (string) ($this->state_code ?? ''),
            'stratum'      => (string) ($this->stratum ?? ''),
            'admin_name'   => (string) ($this->admin_name ?? ''),
            'admin_type'   => (string) ($this->admin_type ?? ''),
            'admin_phone'  => (string) ($this->admin_phone ?? ''),
            'admin_email'  => (string) ($this->admin_email ?? ''),
            'admin_fee'    => $this->admin_fee_approx ? (float) $this->admin_fee_approx : 0,
            'council_president' => (string) ($this->council_president ?? ''),
            'fiscal_reviewer'   => (string) ($this->fiscal_reviewer ?? ''),
            'bank_info'    => (string) ($this->bank_info ?? ''),
            'pets_policy'  => (string) ($this->pets_policy ?? ''),
            'moving_rules' => (string) ($this->moving_rules ?? ''),
        ];
    }

    // ==================== COMPATIBILIDAD LEGADA ====================

    public function setNameAttribute($valor)
    {
        $this->attributes['complex_name'] = ucfirst(ucwords((string) $valor));
    }

    public function store($request)
    {
        self::ensureSchemaReady();
        $slug = Str::slug((string) $request->complex_name, '-') . '-' . substr(md5(uniqid('', true)), 0, 5);
        $code = trim((string) ($request->complex_code ?? '')) ?: self::generateCode($request->city_code ?? null);
        $data = $request->except(['_token', '_method', 'amenities']);
        $data['complex_slug'] = $slug;
        $data['complex_code'] = $code;
        if ($request->has('amenities')) {
            $data['amenities_json'] = json_encode(array_values(array_filter((array) $request->input('amenities', []))), JSON_UNESCAPED_UNICODE);
        }
        if (empty($data['country_code'])) {
            $data['country_code'] = 'COL';
        }
        if (empty($data['active'])) {
            $data['active'] = 'Si';
        }
        if (empty($data['is_ph'])) {
            $data['is_ph'] = 'Si';
        }
        if (empty($data['source_origin'])) {
            $data['source_origin'] = 'Registro Manual Backoffice';
        }
        $data['verified_at'] = now();

        return self::create($data);
    }

    public function my_update($request)
    {
        self::ensureSchemaReady();
        $data = $request->except(['_token', '_method', 'amenities']);
        if (!empty($request->complex_name)) {
            $data['complex_slug'] = Str::slug((string) $request->complex_name, '-') . '-' . $this->id;
        }
        if ($request->has('amenities') || $request->has('amenities_present')) {
            $data['amenities_json'] = json_encode(array_values(array_filter((array) $request->input('amenities', []))), JSON_UNESCAPED_UNICODE);
        }
        if (empty($this->complex_code) && empty($data['complex_code'])) {
            $data['complex_code'] = self::generateCode($data['city_code'] ?? $this->city_code);
        }
        $data['verified_at'] = now();
        $this->update($data);
    }

    public function edit_view($view = null)
    {
        $auth = auth()->user();

        if (!is_null($view) && $view == 'frontoffice') {
            return 'theme.frontoffice.pages.complex.edit';
        } elseif ($auth && $auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
        ])) {
            return 'theme.backoffice.pages.complex.edit';
        }

        return 'theme.frontoffice.pages.complex.edit';
    }

    public function user_show($view = null)
    {
        $auth = auth()->user();

        if (!is_null($view) && $view == 'frontoffice') {
            return 'frontoffice.complex.profile';
        } elseif ($auth && $auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
        ])) {
            return 'backoffice.complex.show';
        }

        return 'frontoffice.complex.profile';
    }

    public function createdData()
    {
        if (!is_null($this->created_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $created = Carbon::parse($this->created_at);
            return 'El día ' . $created->format('d') . ' de ' . $months[$created->format('n') - 1] . ' de ' . $created->format('Y');
        }
        return 'Indefinido';
    }

    public function updatedData()
    {
        if (!is_null($this->updated_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $updated = Carbon::parse($this->updated_at);
            return 'El día ' . $updated->format('d') . ' de ' . $months[$updated->format('n') - 1] . ' de ' . $updated->format('Y');
        }
        return 'Indefinido';
    }

    public function deletedData()
    {
        if (!is_null($this->deleted_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $deleted = Carbon::parse($this->deleted_at);
            return 'El día ' . $deleted->format('d') . ' de ' . $months[$deleted->format('n') - 1] . ' de ' . $deleted->format('Y');
        }
        return 'Indefinido';
    }
}
