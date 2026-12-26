<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TypeEntity extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'type_entities';

    protected $primaryKey = 'id';

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'slug',
        'prefix',
        'active',
        'show_in_frontend',
        'is_real_estate',
        'icon',
        'color',
        'description',
    ];

    protected static $schemaChecked = false;

    /**
     * Garantiza de forma idempotente que la tabla type_entities cuente con los campos
     * de visibilidad en frontend, clasificación inmobiliaria, ícono, color y descripción.
     */
    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('type_entities')) {
                return;
            }

            if (!Schema::hasColumn('type_entities', 'prefix')) {
                DB::statement("ALTER TABLE `type_entities` ADD COLUMN `prefix` VARCHAR(30) NULL AFTER `name`");
            }
            if (!Schema::hasColumn('type_entities', 'active')) {
                DB::statement("ALTER TABLE `type_entities` ADD COLUMN `active` VARCHAR(10) NOT NULL DEFAULT 'Si'");
            }
            if (!Schema::hasColumn('type_entities', 'show_in_frontend')) {
                DB::statement("ALTER TABLE `type_entities` ADD COLUMN `show_in_frontend` VARCHAR(10) NOT NULL DEFAULT 'No'");
            }
            if (!Schema::hasColumn('type_entities', 'is_real_estate')) {
                DB::statement("ALTER TABLE `type_entities` ADD COLUMN `is_real_estate` VARCHAR(10) NOT NULL DEFAULT 'No'");
            }
            if (!Schema::hasColumn('type_entities', 'icon')) {
                DB::statement("ALTER TABLE `type_entities` ADD COLUMN `icon` VARCHAR(60) NULL");
            }
            if (!Schema::hasColumn('type_entities', 'color')) {
                DB::statement("ALTER TABLE `type_entities` ADD COLUMN `color` VARCHAR(30) NULL");
            }
            if (!Schema::hasColumn('type_entities', 'description')) {
                DB::statement("ALTER TABLE `type_entities` ADD COLUMN `description` LONGTEXT NULL");
            } else {
                $col = DB::select("SHOW COLUMNS FROM `type_entities` LIKE 'description'");
                $type = isset($col[0]->Type) ? strtolower((string) $col[0]->Type) : '';
                if ($type !== '' && stripos($type, 'longtext') === false) {
                    DB::statement("ALTER TABLE `type_entities` MODIFY COLUMN `description` LONGTEXT NULL");
                }
            }
        } catch (\Throwable $e) {
            // Silencioso en entornos sin conexión activa a MySQL (p.ej. tests/compilación local)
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

    // RELACIONES

    public function entities()
    {
        return $this->hasMany(Entity::class, 'type_entity_id', 'id');
    }

    // SCOPES

    public function scopeActive($query)
    {
        return $query->where('active', 'Si');
    }

    public function scopeVisibleInFrontend($query)
    {
        return $query->where('active', 'Si')->where('show_in_frontend', 'Si');
    }

    public function scopeRealEstate($query)
    {
        return $query->where('is_real_estate', 'Si');
    }

    // HELPERS

    public function isVisibleInFrontend(): bool
    {
        return ($this->active ?? 'Si') === 'Si' && ($this->show_in_frontend ?? 'No') === 'Si';
    }

    public function isRealEstateCategory(): bool
    {
        return ($this->is_real_estate ?? 'No') === 'Si';
    }

    public function resolvedIcon(): string
    {
        if (!empty($this->icon)) {
            return $this->icon;
        }
        $n = mb_strtolower((string) $this->name, 'UTF-8');
        if (str_contains($n, 'notar')) return 'gavel';
        if (str_contains($n, 'curad')) return 'architecture';
        if (str_contains($n, 'registr') || str_contains($n, 'orip')) return 'assignment_turned_in';
        if (str_contains($n, 'justic') || str_contains($n, 'concil')) return 'balance';
        if (str_contains($n, 'catastr') || str_contains($n, 'igac') || str_contains($n, 'planeac')) return 'map';
        if (str_contains($n, 'lonja') || str_contains($n, 'aval')) return 'verified';
        if (str_contains($n, 'cámara') || str_contains($n, 'camara')) return 'business';
        if (str_contains($n, 'servicio')) return 'water_drop';
        if (str_contains($n, 'supermerc') || str_contains($n, 'hipermerc')) return 'shopping_cart';
        if (str_contains($n, 'droguer') || str_contains($n, 'farmac')) return 'local_pharmacy';
        if (str_contains($n, 'clínic') || str_contains($n, 'clinic') || str_contains($n, 'hospital')) return 'local_hospital';
        if (str_contains($n, 'gasolin') || str_contains($n, 'estacion')) return 'local_gas_station';
        if (str_contains($n, 'comercial')) return 'storefront';
        if (str_contains($n, 'banco') || str_contains($n, 'financ')) return 'account_balance';
        if (str_contains($n, 'univers')) return 'school';
        if (str_contains($n, 'coleg')) return 'menu_book';
        if (str_contains($n, 'parque')) return 'park';
        if (str_contains($n, 'aerop') || str_contains($n, 'terminal')) return 'flight_takeoff';
        if (str_contains($n, 'polic') || str_contains($n, 'cai')) return 'local_police';
        return 'place';
    }

    public function resolvedFontAwesomeIcon(): string
    {
        $n = mb_strtolower((string) $this->name, 'UTF-8');
        if (str_contains($n, 'notar')) return 'fa-gavel';
        if (str_contains($n, 'curad')) return 'fa-compass';
        if (str_contains($n, 'registr') || str_contains($n, 'orip')) return 'fa-file-text-o';
        if (str_contains($n, 'justic') || str_contains($n, 'concil')) return 'fa-balance-scale';
        if (str_contains($n, 'catastr') || str_contains($n, 'igac') || str_contains($n, 'planeac')) return 'fa-map';
        if (str_contains($n, 'lonja') || str_contains($n, 'aval')) return 'fa-certificate';
        if (str_contains($n, 'cámara') || str_contains($n, 'camara')) return 'fa-briefcase';
        if (str_contains($n, 'servicio')) return 'fa-tint';
        if (str_contains($n, 'nacional') || str_contains($n, 'alcald') || str_contains($n, 'hacienda')) return 'fa-university';
        if (str_contains($n, 'supermerc') || str_contains($n, 'hipermerc')) return 'fa-shopping-cart';
        if (str_contains($n, 'droguer') || str_contains($n, 'farmac')) return 'fa-medkit';
        if (str_contains($n, 'clínic') || str_contains($n, 'clinic') || str_contains($n, 'hospital')) return 'fa-hospital-o';
        if (str_contains($n, 'gasolin') || str_contains($n, 'estacion')) return 'fa-car';
        if (str_contains($n, 'comercial')) return 'fa-shopping-bag';
        if (str_contains($n, 'banco') || str_contains($n, 'financ')) return 'fa-bank';
        if (str_contains($n, 'univers') || str_contains($n, 'coleg')) return 'fa-graduation-cap';
        if (str_contains($n, 'parque')) return 'fa-tree';
        if (str_contains($n, 'aerop') || str_contains($n, 'terminal')) return 'fa-plane';
        if (str_contains($n, 'polic') || str_contains($n, 'cai')) return 'fa-shield';
        return 'fa-building';
    }

    public static function filterColumns(array $data): array
    {
        try {
            $cols = Schema::getColumnListing('type_entities');
            if (!empty($cols)) {
                return array_intersect_key($data, array_flip($cols));
            }
        } catch (\Throwable $e) {
        }
        return $data;
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        self::ensureSchemaReady();
        $name = trim((string) $request->input('name'));
        $prefix = trim((string) ($request->input('prefix') ?: $request->input('slug') ?: ''));
        if ($prefix === '') {
            $prefix = strtoupper(Str::substr(Str::slug($name, ''), 0, 5));
        }

        $payload = self::filterColumns([
            'name' => $name,
            'slug' => Str::slug($name),
            'prefix' => strtoupper($prefix),
            'active' => $request->input('active', 'Si') === 'No' ? 'No' : 'Si',
            'show_in_frontend' => $request->input('show_in_frontend', 'No') === 'Si' ? 'Si' : 'No',
            'is_real_estate' => $request->input('is_real_estate', 'No') === 'Si' ? 'Si' : 'No',
            'icon' => trim((string) $request->input('icon', '')) ?: null,
            'color' => trim((string) $request->input('color', '')) ?: '#15803d',
            'description' => trim((string) $request->input('description', '')) ?: null,
        ]);

        $typeentity = self::create($payload);
        alert()->success('Éxito', 'El tipo de entidad se ha creado correctamente.');
        return $typeentity;
    }

    public function my_update($request)
    {
        self::ensureSchemaReady();
        $name = trim((string) $request->input('name', $this->name));
        $prefix = trim((string) ($request->input('prefix') ?: $request->input('slug') ?: $this->prefix));
        if ($prefix === '') {
            $prefix = strtoupper(Str::substr(Str::slug($name, ''), 0, 5));
        }

        $payload = self::filterColumns([
            'name' => $name,
            'slug' => Str::slug($name),
            'prefix' => strtoupper($prefix),
            'active' => $request->input('active', $this->active ?? 'Si') === 'No' ? 'No' : 'Si',
            'show_in_frontend' => $request->input('show_in_frontend', $this->show_in_frontend ?? 'No') === 'Si' ? 'Si' : 'No',
            'is_real_estate' => $request->input('is_real_estate', $this->is_real_estate ?? 'No') === 'Si' ? 'Si' : 'No',
            'icon' => trim((string) $request->input('icon', $this->icon ?? '')) ?: null,
            'color' => trim((string) $request->input('color', $this->color ?? '#15803d')) ?: '#15803d',
            'description' => trim((string) $request->input('description', $this->description ?? '')) ?: null,
        ]);

        self::update($payload);
        alert()->success('Éxito', 'El tipo de entidad se ha actualizado correctamente.');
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
