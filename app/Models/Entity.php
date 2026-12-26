<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Entity extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'entities';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'slug',
        'nit',
        'entity_code',
        'type_entity_id',
        'representative_name',
        'representative_title',
        'country_code',
        'state_code',
        'city_code',
        'inspection_code',
        'neighborhood_code',
        'type_direction_id',
        'complement',
        'numeral',
        'stripe',
        'additional',
        'address',
        'latitude',
        'longitude',
        'length',
        'map_code',
        'map_link',
        'contact_id',
        'phone',
        'whatsapp',
        'schedule',
        'url',
        'zipcode',
        'email',
        'description',
        'active',
        'show_in_frontend',
        'verified_at',
        'logo',
    ];

    protected $dates = [
        'deleted_at',
        'verified_at',
    ];

    protected static $schemaChecked = false;

    /** @var array<string, object>|null */
    protected static $columnMetaCache = null;

    /**
     * Garantiza de forma idempotente todas las columnas modernas de `entities`
     * (representante/notario/curador, cargo, horario, WhatsApp, flag show_in_frontend,
     * coordenadas y campos de texto amplios sin truncamiento).
     */
    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            TypeEntity::ensureSchemaReady();

            if (!Schema::hasTable('entities')) {
                return;
            }

            if (!Schema::hasColumn('entities', 'representative_name')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `representative_name` VARCHAR(191) NULL AFTER `type_entity_id`");
            }
            if (!Schema::hasColumn('entities', 'representative_title')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `representative_title` VARCHAR(150) NULL AFTER `representative_name`");
            }
            if (!Schema::hasColumn('entities', 'whatsapp')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `whatsapp` VARCHAR(60) NULL AFTER `phone`");
            }
            if (!Schema::hasColumn('entities', 'schedule')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `schedule` VARCHAR(255) NULL");
            }
            if (!Schema::hasColumn('entities', 'show_in_frontend')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `show_in_frontend` VARCHAR(10) NOT NULL DEFAULT 'Si'");
            }
            if (!Schema::hasColumn('entities', 'verified_at')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `verified_at` TIMESTAMP NULL DEFAULT NULL");
            }
            if (!Schema::hasColumn('entities', 'longitude')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `longitude` VARCHAR(60) NULL AFTER `latitude`");
            }
            if (!Schema::hasColumn('entities', 'active')) {
                DB::statement("ALTER TABLE `entities` ADD COLUMN `active` VARCHAR(10) NOT NULL DEFAULT 'Si'");
            }

            // Ensanchar columnas de texto que históricamente eran TINYTEXT o VARCHAR corto
            $colChecks = [
                'description' => "ALTER TABLE `entities` MODIFY COLUMN `description` LONGTEXT NULL",
                'address' => "ALTER TABLE `entities` MODIFY COLUMN `address` TEXT NULL",
                'map_code' => "ALTER TABLE `entities` MODIFY COLUMN `map_code` LONGTEXT NULL",
                'map_link' => "ALTER TABLE `entities` MODIFY COLUMN `map_link` TEXT NULL",
            ];
            foreach ($colChecks as $colName => $alterSql) {
                if (Schema::hasColumn('entities', $colName)) {
                    $col = DB::select("SHOW COLUMNS FROM `entities` LIKE '{$colName}'");
                    $type = isset($col[0]->Type) ? strtolower((string) $col[0]->Type) : '';
                    $target = ($colName === 'description' || $colName === 'map_code') ? 'longtext' : 'text';
                    if ($type !== '' && ($type === 'tinytext' || stripos($type, 'varchar') !== false || ($target === 'longtext' && stripos($type, 'longtext') === false))) {
                        try {
                            DB::statement($alterSql);
                        } catch (\Throwable $e) {
                        }
                    }
                }
            }

            // Garantizar que columnas opcionales legacy (ej. neighborhood_code, inspection_code, etc.) acepten NULL
            // preservando su tipo exacto para compatibilidad 100% con llaves foráneas MySQL
            $optionalCols = [
                'neighborhood_code', 'inspection_code', 'type_direction_id', 'contact_id',
                'state_code', 'city_code', 'country_code', 'nit', 'entity_code', 'logo',
                'zipcode', 'complement', 'numeral', 'stripe', 'additional',
                'phone', 'email', 'url', 'latitude', 'longitude', 'length',
            ];
            $allMeta = DB::select('SHOW COLUMNS FROM `entities`');
            foreach ($allMeta as $colInfo) {
                $field = (string) ($colInfo->Field ?? '');
                $isNotNull = strtoupper((string) ($colInfo->Null ?? 'YES')) === 'NO';
                $colType = (string) ($colInfo->Type ?? '');
                if ($isNotNull && $colType !== '' && in_array($field, $optionalCols, true)) {
                    try {
                        DB::statement("ALTER TABLE `entities` MODIFY COLUMN `{$field}` {$colType} NULL DEFAULT NULL");
                    } catch (\Throwable $e) {
                    }
                }
            }

            $varcharWiden = [
                'phone' => 120,
                'email' => 191,
                'url' => 255,
                'nit' => 60,
                'entity_code' => 120,
                'latitude' => 60,
                'longitude' => 60,
            ];
            foreach ($varcharWiden as $colName => $minLen) {
                if (Schema::hasColumn('entities', $colName)) {
                    $col = DB::select("SHOW COLUMNS FROM `entities` LIKE '{$colName}'");
                    $type = isset($col[0]->Type) ? strtolower((string) $col[0]->Type) : '';
                    if (preg_match('/varchar\((\d+)\)/', $type, $m) && (int) $m[1] < $minLen) {
                        try {
                            DB::statement("ALTER TABLE `entities` MODIFY COLUMN `{$colName}` VARCHAR({$minLen}) NULL DEFAULT NULL");
                        } catch (\Throwable $e) {
                        }
                    }
                }
            }
            self::$columnMetaCache = null;
        } catch (\Throwable $e) {
            // Silencioso si no hay conexión DB disponible en contexto local
        }
    }

    public function setNameAttribute($valor)
    {
        $this->attributes['name'] = trim((string) $valor);
    }

    public function getNameAttribute($valor)
    {
        return trim((string) $valor);
    }

    public function getLongitudeValueAttribute(): ?string
    {
        $lng = $this->attributes['longitude'] ?? null;
        if ($lng !== null && trim((string) $lng) !== '') {
            return trim((string) $lng);
        }
        $len = $this->attributes['length'] ?? null;
        if ($len !== null && trim((string) $len) !== '') {
            return trim((string) $len);
        }
        return null;
    }

    public function getCleanUrlAttribute(): ?string
    {
        $url = trim((string) ($this->attributes['url'] ?? ''));
        if ($url === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        return 'https://' . ltrim($url, '/');
    }

    public function getGoogleMapsUrlAttribute(): ?string
    {
        $link = trim((string) ($this->attributes['map_link'] ?? ''));
        if ($link !== '') {
            return preg_match('#^https?://#i', $link) ? $link : 'https://' . ltrim($link, '/');
        }
        $lat = trim((string) ($this->attributes['latitude'] ?? ''));
        $lng = $this->longitude_value;
        if ($lat !== '' && $lng !== null && is_numeric(str_replace(',', '.', $lat)) && is_numeric(str_replace(',', '.', $lng))) {
            return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(str_replace(',', '.', $lat) . ',' . str_replace(',', '.', $lng));
        }
        $plainAddr = trim(strip_tags((string) ($this->attributes['address'] ?? '')));
        $cityName = optional($this->city)->city_name;
        $stateName = optional($this->state)->state_name;
        $parts = array_filter([$this->name, $plainAddr, $cityName, $stateName, 'Colombia']);
        if (!empty($parts)) {
            return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(implode(', ', $parts));
        }
        return null;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $raw = trim((string) ($this->attributes['whatsapp'] ?? ''));
        if ($raw === '') {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $raw);
        if (!$digits || strlen($digits) < 7) {
            return null;
        }
        if (strlen($digits) === 10 && str_starts_with($digits, '3')) {
            $digits = '57' . $digits;
        }
        return 'https://wa.me/' . $digits;
    }

    public function getPlainAddressAttribute(): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) ($this->attributes['address'] ?? '')))));
    }

    public function getPlainDescriptionAttribute(): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) ($this->attributes['description'] ?? '')))));
    }

    // RELACIONES

    public function type_direction()
    {
        return $this->belongsTo(TypeDirection::class, 'type_direction_id', 'id');
    }

    public function type_entity()
    {
        return $this->belongsTo(TypeEntity::class, 'type_entity_id', 'id');
    }

    public function properties()
    {
        return $this->belongsToMany(Property::class)->withTimestamps();
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class, 'neighborhood_code', 'neighborhood_code');
    }

    public function contact_user()
    {
        return $this->belongsTo(User::class, 'contact_id', 'id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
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

    // SCOPES

    public function scopeVisibleInFrontend($query)
    {
        return $query->where('entities.active', 'Si')
            ->where('entities.show_in_frontend', 'Si')
            ->whereHas('type_entity', function ($q) {
                $q->where('active', 'Si')->where('show_in_frontend', 'Si');
            });
    }

    // ALMACENAMIENTO

    public static function getColumnMeta(): array
    {
        if (self::$columnMetaCache !== null) {
            return self::$columnMetaCache;
        }
        $meta = [];
        try {
            $rows = DB::select('SHOW COLUMNS FROM `entities`');
            foreach ($rows as $r) {
                $meta[$r->Field] = $r;
            }
        } catch (\Throwable $e) {
        }
        self::$columnMetaCache = $meta;
        return $meta;
    }

    public static function buildSafePayload(array $raw, bool $forCreate = false): array
    {
        $meta = self::getColumnMeta();
        $cols = array_keys($meta);
        if (empty($cols)) {
            try {
                $cols = Schema::getColumnListing('entities');
            } catch (\Throwable $e) {
            }
        }

        // Sincronizar longitude <-> length
        if (array_key_exists('longitude', $raw) || array_key_exists('length', $raw)) {
            $lng = $raw['longitude'] ?? $raw['length'] ?? null;
            if (is_string($lng)) {
                $lng = trim($lng) === '' ? null : trim($lng);
            }
            $raw['longitude'] = $lng;
            $raw['length'] = $lng;
        }

        $nullableStrings = [
            'nit', 'representative_name', 'representative_title', 'neighborhood_code',
            'inspection_code', 'type_direction_id', 'complement', 'numeral', 'stripe',
            'additional', 'latitude', 'longitude', 'length', 'map_code', 'map_link',
            'contact_id', 'phone', 'whatsapp', 'schedule', 'url', 'zipcode', 'email', 'description',
        ];
        foreach ($nullableStrings as $field) {
            if (array_key_exists($field, $raw) && is_string($raw[$field])) {
                $trimmed = trim($raw[$field]);
                $raw[$field] = ($trimmed === '') ? null : $trimmed;
            }
        }

        if (array_key_exists('name', $raw)) {
            $raw['name'] = trim((string) $raw['name']);
        }
        if (array_key_exists('active', $raw)) {
            $raw['active'] = ($raw['active'] === 'No') ? 'No' : 'Si';
        }
        if (array_key_exists('show_in_frontend', $raw)) {
            $raw['show_in_frontend'] = ($raw['show_in_frontend'] === 'No') ? 'No' : 'Si';
        }

        // En creación, garantizar defaults seguros para columnas NOT NULL sin valor por defecto
        if ($forCreate && !empty($meta)) {
            $fkColumns = [
                'type_entity_id', 'country_code', 'state_code', 'city_code',
                'inspection_code', 'neighborhood_code', 'type_direction_id', 'contact_id',
            ];
            foreach ($meta as $colName => $info) {
                if (in_array($colName, ['id', 'created_at', 'updated_at', 'deleted_at'], true)) {
                    continue;
                }
                $isNotNull = strtoupper((string) ($info->Null ?? 'YES')) === 'NO';
                $hasDefault = ($info->Default !== null);
                $val = $raw[$colName] ?? null;
                if ($isNotNull && !$hasDefault && ($val === null || $val === '')) {
                    if ($colName === 'entity_code') {
                        $raw['entity_code'] = trim(implode('-', array_filter([
                            $raw['country_code'] ?? 'COL',
                            $raw['state_code'] ?? null,
                            $raw['city_code'] ?? null,
                            strtoupper(Str::random(6)),
                        ])));
                    } elseif ($colName === 'slug' && !empty($raw['name'])) {
                        $raw['slug'] = Str::slug($raw['name']) . '-' . strtolower(Str::random(4));
                    } elseif ($colName === 'active' || $colName === 'show_in_frontend') {
                        $raw[$colName] = 'Si';
                    } elseif (!in_array($colName, $fkColumns, true)) {
                        $typeStr = strtolower((string) ($info->Type ?? ''));
                        if (str_contains($typeStr, 'int') || str_contains($typeStr, 'decimal') || str_contains($typeStr, 'float')) {
                            $raw[$colName] = 0;
                        } else {
                            $raw[$colName] = '';
                        }
                    }
                }
            }
        }

        if (!empty($cols)) {
            return array_intersect_key($raw, array_flip($cols));
        }

        return $raw;
    }

    public function store($request)
    {
        self::ensureSchemaReady();
        $data = $request->except(['_token', '_method', 'logo']);
        if (empty($data['active'])) {
            $data['active'] = 'Si';
        }
        if (!array_key_exists('show_in_frontend', $data) || $data['show_in_frontend'] === null) {
            $type = !empty($data['type_entity_id']) ? TypeEntity::find($data['type_entity_id']) : null;
            $data['show_in_frontend'] = ($type && $type->show_in_frontend === 'Si') ? 'Si' : 'No';
        }
        if (empty($data['country_code'])) {
            $data['country_code'] = 'COL';
        }
        if (empty($data['entity_code'])) {
            $data['entity_code'] = trim(implode('-', array_filter([
                $data['country_code'] ?? 'COL',
                $data['state_code'] ?? null,
                $data['city_code'] ?? null,
                strtoupper(Str::random(6)),
            ])));
        }
        $data['verified_at'] = now();

        $entity = self::create(self::buildSafePayload($data, true));
        alert('Éxito', 'Entidad creada con éxito', 'success');
        return $entity;
    }

    public function my_update($request)
    {
        self::ensureSchemaReady();
        $data = $request->except(['_token', '_method', 'logo']);
        $data['verified_at'] = now();
        self::update(self::buildSafePayload($data));
        alert('Éxito', 'Entidad actualizada con éxito', 'success');
    }

    // RECUPERACION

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
