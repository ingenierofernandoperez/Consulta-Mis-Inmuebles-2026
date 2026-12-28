<?php

namespace App\Models;

use App\Services\InventoryCatalogService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventories';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'code',
        'sale_price',
        'stock',
        'type_inventory_id',
        'slug',
        'image',
        'file',
        'barcode',
        'qrcode',
        'description',
        'active',
        // Campos modernos de Acta Dinámica de Inventario Inmobiliario
        'property_id',
        'contract_id',
        'agency_id',
        'landlord_user_id',
        'tenant_user_id',
        'owner_user_id',
        'inventory_type',
        'initial_date',
        'final_date',
        'property_name',
        'property_code',
        'property_address',
        'parties_json',
        'spaces_json',
        'utilities_json',
        'keys_json',
        'evidences_json',
        'legal_clause_text',
        'observations',
        'status',
        'verification_hash',
        'created_by',
        'updated_by',
    ];

    protected $dates = ['deleted_at'];

    public const STATUS_META = [
        'borrador' => ['label' => 'Borrador', 'bg' => '#f1f5f9', 'color' => '#475569', 'icon' => 'edit'],
        'entrega_inicial' => ['label' => 'Entrega Inicial', 'bg' => '#dbeafe', 'color' => '#1d4ed8', 'icon' => 'vpn_key'],
        'en_firma' => ['label' => 'En Firma Electrónica', 'bg' => '#fef3c7', 'color' => '#92400e', 'icon' => 'border_color'],
        'firmado' => ['label' => 'Firmado / Vigente', 'bg' => '#dcfce7', 'color' => '#166534', 'icon' => 'verified_user'],
        'restitucion' => ['label' => 'En Restitución / Final', 'bg' => '#ede9fe', 'color' => '#6d28d9', 'icon' => 'assignment_return'],
        'cerrado' => ['label' => 'Cerrado / Paz y Salvo', 'bg' => '#e0e7ff', 'color' => '#3730a3', 'icon' => 'check_circle'],
    ];

    protected static bool $schemaChecked = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('inventories')) {
                Schema::create('inventories', function (Blueprint $table) {
                    $table->id();
                    $table->string('code', 40)->nullable()->index();
                    $table->string('name', 255);
                    $table->string('slug', 255)->nullable()->unique();
                    $table->unsignedBigInteger('type_inventory_id')->nullable();
                    $table->decimal('sale_price', 15, 2)->nullable()->default(0);
                    $table->integer('stock')->nullable()->default(0);
                    $table->string('image')->nullable();
                    $table->string('file')->nullable();
                    $table->string('barcode')->nullable();
                    $table->string('qrcode')->nullable();
                    $table->longText('description')->nullable();
                    $table->string('active', 10)->default('Si');
                    $table->softDeletes();
                    $table->timestamps();
                });
            }

            $cols = [
                'property_id' => fn(Blueprint $t) => $t->unsignedBigInteger('property_id')->nullable()->index(),
                'contract_id' => fn(Blueprint $t) => $t->unsignedBigInteger('contract_id')->nullable()->index(),
                'agency_id' => fn(Blueprint $t) => $t->unsignedBigInteger('agency_id')->nullable()->index(),
                'landlord_user_id' => fn(Blueprint $t) => $t->unsignedBigInteger('landlord_user_id')->nullable(),
                'tenant_user_id' => fn(Blueprint $t) => $t->unsignedBigInteger('tenant_user_id')->nullable(),
                'owner_user_id' => fn(Blueprint $t) => $t->unsignedBigInteger('owner_user_id')->nullable(),
                'inventory_type' => fn(Blueprint $t) => $t->string('inventory_type', 40)->default('entrega_inicial'),
                'initial_date' => fn(Blueprint $t) => $t->date('initial_date')->nullable(),
                'final_date' => fn(Blueprint $t) => $t->date('final_date')->nullable(),
                'property_name' => fn(Blueprint $t) => $t->string('property_name', 255)->nullable(),
                'property_code' => fn(Blueprint $t) => $t->string('property_code', 60)->nullable(),
                'property_address' => fn(Blueprint $t) => $t->string('property_address', 255)->nullable(),
                'parties_json' => fn(Blueprint $t) => $t->longText('parties_json')->nullable(),
                'spaces_json' => fn(Blueprint $t) => $t->longText('spaces_json')->nullable(),
                'utilities_json' => fn(Blueprint $t) => $t->longText('utilities_json')->nullable(),
                'keys_json' => fn(Blueprint $t) => $t->longText('keys_json')->nullable(),
                'evidences_json' => fn(Blueprint $t) => $t->longText('evidences_json')->nullable(),
                'legal_clause_text' => fn(Blueprint $t) => $t->longText('legal_clause_text')->nullable(),
                'observations' => fn(Blueprint $t) => $t->longText('observations')->nullable(),
                'status' => fn(Blueprint $t) => $t->string('status', 30)->default('borrador')->index(),
                'verification_hash' => fn(Blueprint $t) => $t->string('verification_hash', 64)->nullable()->index(),
                'created_by' => fn(Blueprint $t) => $t->unsignedBigInteger('created_by')->nullable(),
                'updated_by' => fn(Blueprint $t) => $t->unsignedBigInteger('updated_by')->nullable(),
            ];

            $missing = [];
            foreach ($cols as $col => $def) {
                if (!Schema::hasColumn('inventories', $col)) {
                    $missing[$col] = $def;
                }
            }
            if (!empty($missing)) {
                Schema::table('inventories', function (Blueprint $table) use ($missing) {
                    foreach ($missing as $def) {
                        $def($table);
                    }
                });
            }

            if (DB::getDriverName() === 'mysql') {
                try {
                    DB::statement('ALTER TABLE `inventories` MODIFY `type_inventory_id` BIGINT UNSIGNED NULL');
                    DB::statement('ALTER TABLE `inventories` MODIFY `sale_price` DECIMAL(15,2) NULL DEFAULT 0');
                    DB::statement('ALTER TABLE `inventories` MODIFY `stock` INT NULL DEFAULT 0');
                } catch (\Throwable $e) {
                }
            }
        } catch (\Throwable $e) {
        }
    }

    public static function resetSchemaCache(): void
    {
        self::$schemaChecked = false;
    }

    // Permite resolver enlaces tanto por ID numérico como por slug
    public function resolveRouteBinding($value, $field = null)
    {
        if (ctype_digit((string) $value)) {
            $found = $this->withTrashed()->where('id', (int) $value)->first();
            if ($found) return $found;
        }
        return $this->withTrashed()->where('slug', $value)->firstOrFail();
    }

    public function getRouteKeyName()
    {
        return 'id';
    }

    // RELACIONES

    public function type_inventory()
    {
        return $this->belongsTo(TypeInventory::class, 'type_inventory_id', 'id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function contract()
    {
        return $this->belongsTo(LegalContract::class, 'contract_id');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function landlordUser()
    {
        return $this->belongsTo(User::class, 'landlord_user_id');
    }

    public function tenantUser()
    {
        return $this->belongsTo(User::class, 'tenant_user_id');
    }

    public function ownerUser()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function signatureEnvelopes()
    {
        return $this->hasMany(SignatureEnvelope::class, 'signable_id')
            ->where('signable_type', self::class)
            ->latest('id');
    }

    // HELPERS

    public function statusMeta(): array
    {
        return self::STATUS_META[$this->status ?: 'borrador'] ?? self::STATUS_META['borrador'];
    }

    public function partiesArray(): array
    {
        $d = json_decode((string) ($this->parties_json ?? ''), true);
        return is_array($d) ? $d : [];
    }

    public function spacesArray(): array
    {
        $d = json_decode((string) ($this->spaces_json ?? ''), true);
        return (is_array($d) && !empty($d)) ? $d : InventoryCatalogService::defaultSpaces();
    }

    public function utilitiesArray(): array
    {
        $d = json_decode((string) ($this->utilities_json ?? ''), true);
        if (is_array($d) && !empty($d)) {
            return $d;
        }
        if (!empty($this->property_id)) {
            $fromProp = PropertyPublicService::toInventoryUtilities((int) $this->property_id);
            if (!empty($fromProp)) {
                return $fromProp;
            }
        }
        return InventoryCatalogService::defaultUtilities();
    }

    public function keysArray(): array
    {
        $d = json_decode((string) ($this->keys_json ?? ''), true);
        return (is_array($d) && !empty($d)) ? $d : InventoryCatalogService::defaultKeys();
    }

    public function evidencesArray(): array
    {
        $d = json_decode((string) ($this->evidences_json ?? ''), true);
        return is_array($d) ? $d : [];
    }

    public function summaryMetrics(): array
    {
        return InventoryCatalogService::computeSummary($this->spacesArray());
    }

    public function legalClause(): string
    {
        $txt = trim((string) ($this->legal_clause_text ?? ''));
        return $txt !== '' ? $txt : InventoryCatalogService::defaultLegalClause();
    }

    public static function generateCode(): string
    {
        $prefix = 'INV-' . date('Y') . '-';
        $count = self::withTrashed()->where('code', 'LIKE', $prefix . '%')->count() + 1;
        do {
            $code = $prefix . str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $exists = self::withTrashed()->where('code', $code)->exists();
            $count++;
        } while ($exists);
        return $code;
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title, '-'), 180, '') ?: ('inventario-' . time());
        $slug = $base;
        $i = 2;
        while (self::withTrashed()->where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = Str::limit($base, 170, '') . '-' . $i;
            $i++;
        }
        return $slug;
    }

    public function refreshVerificationHash(): string
    {
        $payload = implode('|', [
            (string) $this->code,
            (string) $this->property_code,
            (string) $this->initial_date,
            (string) $this->final_date,
            sha1((string) $this->spaces_json),
            sha1((string) $this->utilities_json),
            sha1((string) $this->parties_json),
        ]);
        $this->verification_hash = hash('sha256', $payload . '|' . config('app.key', 'cmi-inv'));
        return $this->verification_hash;
    }

    public function createdData(): string
    {
        if (!$this->created_at) return 'Indefinido';
        $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $c = Carbon::parse($this->created_at);
        return 'El día ' . $c->format('d') . ' de ' . $months[((int) $c->format('n')) - 1] . ' de ' . $c->format('Y');
    }
}
