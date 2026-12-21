<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Bank extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'banks';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'slug',
        'code',
        'entity_type',
        'image',
        'website',
        'color',
        'description',
        'active',
    ];

    protected $dates = [
        'deleted_at',
    ];

    public const ENTITY_TYPES = [
        'Banco' => [
            'bg' => '#dcfce7',
            'color' => '#166534',
            'icon' => 'account_balance',
        ],
        'Billetera Digital' => [
            'bg' => '#fce7f3',
            'color' => '#9d174d',
            'icon' => 'smartphone',
        ],
        'Neobanco / Fintech' => [
            'bg' => '#ede9fe',
            'color' => '#5b21b6',
            'icon' => 'flash_on',
        ],
        'Cooperativa Financiera' => [
            'bg' => '#dbeafe',
            'color' => '#1e40af',
            'icon' => 'group',
        ],
    ];

    protected static bool $schemaChecked = false;

    public function setNameAttribute($valor)
    {
        $clean = trim((string) $valor);
        $this->attributes['name'] = $clean !== '' ? ucfirst($clean) : $clean;
    }

    public function getNameAttribute($valor)
    {
        $clean = trim((string) $valor);
        return $clean !== '' ? ucfirst($clean) : $clean;
    }

    // RELACIONES

    public function properties()
    {
        return $this->belongsToMany(Property::class)->withTimestamps();
    }

    public function agencies()
    {
        return $this->hasMany(Agency::class, 'bank_id', 'id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'bank_account_id', 'id');
    }

    public function relatedGateways()
    {
        if (!Schema::hasTable('payment_gateways')) {
            return collect();
        }
        $needle = mb_strtolower(trim((string) $this->name), 'UTF-8');
        if ($needle === '') {
            return collect();
        }
        $shortNeedle = preg_replace('/^banco\s+(de\s+)?/u', '', $needle);

        return PaymentGateway::withTrashed()
            ->where(function ($q) use ($needle, $shortNeedle) {
                $q->whereRaw('LOWER(COALESCE(bank_name, "")) LIKE ?', ['%' . $needle . '%'])
                    ->orWhereRaw('LOWER(COALESCE(name, "")) LIKE ?', ['%' . $needle . '%']);
                if ($shortNeedle !== '' && mb_strlen($shortNeedle, 'UTF-8') >= 4 && $shortNeedle !== $needle) {
                    $q->orWhereRaw('LOWER(COALESCE(bank_name, "")) LIKE ?', ['%' . $shortNeedle . '%'])
                        ->orWhereRaw('LOWER(COALESCE(name, "")) LIKE ?', ['%' . $shortNeedle . '%']);
                }
            })
            ->orderBy('display_order', 'ASC')
            ->get();
    }

    // ESQUEMA Y CATÁLOGO OFICIAL COLOMBIA

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('banks')) {
                Schema::create('banks', function (Blueprint $table) {
                    $table->id();
                    $table->string('name')->nullable();
                    $table->string('slug', 191)->nullable()->index();
                    $table->string('code', 30)->nullable();
                    $table->string('entity_type', 40)->default('Banco');
                    $table->string('image', 255)->nullable();
                    $table->string('website', 255)->nullable();
                    $table->string('color', 20)->nullable();
                    $table->text('description')->nullable();
                    $table->string('active', 10)->default('Si');
                    $table->softDeletes();
                    $table->timestamps();
                });
            } else {
                $missing = [
                    'slug' => fn(Blueprint $t) => $t->string('slug', 191)->nullable(),
                    'code' => fn(Blueprint $t) => $t->string('code', 30)->nullable(),
                    'entity_type' => fn(Blueprint $t) => $t->string('entity_type', 40)->default('Banco'),
                    'image' => fn(Blueprint $t) => $t->string('image', 255)->nullable(),
                    'website' => fn(Blueprint $t) => $t->string('website', 255)->nullable(),
                    'color' => fn(Blueprint $t) => $t->string('color', 20)->nullable(),
                    'description' => fn(Blueprint $t) => $t->text('description')->nullable(),
                    'active' => fn(Blueprint $t) => $t->string('active', 10)->default('Si'),
                    'deleted_at' => fn(Blueprint $t) => $t->softDeletes(),
                ];

                $toAdd = [];
                foreach ($missing as $col => $callback) {
                    if (!Schema::hasColumn('banks', $col)) {
                        $toAdd[$col] = $callback;
                    }
                }

                if (!empty($toAdd)) {
                    Schema::table('banks', function (Blueprint $table) use ($toAdd) {
                        foreach ($toAdd as $callback) {
                            $callback($table);
                        }
                    });
                }
            }
        } catch (\Throwable $e) {
            // Do not crash the request if DB user lacks DDL privileges
        }
    }

    public static function resetSchemaCache(): void
    {
        self::$schemaChecked = false;
    }

    public static function colombiaCatalog(): array
    {
        return [
            [
                'name' => 'Bancolombia',
                'slug' => 'bancolombia',
                'code' => '1007',
                'entity_type' => 'Banco',
                'image' => 'bancolombia.jpg',
                'website' => 'https://www.bancolombia.com',
                'color' => '#eab308',
                'description' => 'Principal entidad bancaria privada de Colombia. Compatible con PSE, transferencias ACH, QR Bancolombia, Wompi y Botón Bancolombia.',
            ],
            [
                'name' => 'Banco Davivienda',
                'slug' => 'banco-davivienda',
                'code' => '1051',
                'entity_type' => 'Banco',
                'image' => 'banco-davivienda.png',
                'website' => 'https://www.davivienda.com',
                'color' => '#dc2626',
                'description' => 'Banco colombiano con cobertura nacional, créditos hipotecarios, cuentas de ahorro/corriente, PSE y ecosistema Daviplata.',
            ],
            [
                'name' => 'Banco de Bogotá',
                'slug' => 'banco-de-bogota',
                'code' => '1001',
                'entity_type' => 'Banco',
                'image' => 'banco-de-bogota.jpg',
                'website' => 'https://www.bancodebogota.com',
                'color' => '#1d4ed8',
                'description' => 'Entidad del Grupo Aval con amplia red nacional, transferencias PSE/ACH, recaudo empresarial y financiación de vivienda.',
            ],
            [
                'name' => 'BBVA Colombia',
                'slug' => 'bbva-colombia',
                'code' => '1013',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bbva.com.co',
                'color' => '#004481',
                'description' => 'Banca digital y tradicional en Colombia con PSE, transferencias interbancarias, créditos hipotecarios y leasing habitacional.',
            ],
            [
                'name' => 'Banco de Occidente',
                'slug' => 'banco-de-occidente',
                'code' => '1023',
                'entity_type' => 'Banco',
                'image' => 'banco-de-occidente.jpeg',
                'website' => 'https://www.bancodeoccidente.com.co',
                'color' => '#0284c7',
                'description' => 'Banco del Grupo Aval especializado en empresas, personas, recaudos PSE y soluciones financieras inmobiliarias.',
            ],
            [
                'name' => 'Banco Popular',
                'slug' => 'banco-popular',
                'code' => '1002',
                'entity_type' => 'Banco',
                'image' => 'banco-popular.png',
                'website' => 'https://www.bancopopular.com.co',
                'color' => '#047857',
                'description' => 'Entidad del Grupo Aval con cobertura en todo el país, cuentas de ahorro y corriente, y pagos por PSE.',
            ],
            [
                'name' => 'Banco AV Villas',
                'slug' => 'banco-av-villas',
                'code' => '1052',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.avvillas.com.co',
                'color' => '#b91c1c',
                'description' => 'Banco del Grupo Aval enfocado en vivienda, banca digital, transferencias ACH y recaudos por PSE.',
            ],
            [
                'name' => 'Banco Agrario de Colombia',
                'slug' => 'banco-agrario-de-colombia',
                'code' => '1040',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bancoagrario.gov.co',
                'color' => '#15803d',
                'description' => 'Banco estatal con presencia en todos los municipios de Colombia, ideal para pagos y consignaciones rurales y urbanas.',
            ],
            [
                'name' => 'Banco Caja Social',
                'slug' => 'banco-caja-social',
                'code' => '1032',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bancocajasocial.com',
                'color' => '#0369a1',
                'description' => 'Banco de la Fundación Grupo Social enfocado en familias, vivienda VIS/No VIS, microempresas y recaudos PSE.',
            ],
            [
                'name' => 'Scotiabank Colpatria',
                'slug' => 'scotiabank-colpatria',
                'code' => '1019',
                'entity_type' => 'Banco',
                'image' => 'scotiabank.png',
                'website' => 'https://www.scotiabankcolpatria.com',
                'color' => '#dc2626',
                'description' => 'Entidad financiera internacional en Colombia con cuentas cero costos, tarjetas de crédito, créditos hipotecarios y PSE.',
            ],
            [
                'name' => 'Banco Itaú Colombia',
                'slug' => 'banco-itau-colombia',
                'code' => '1006',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://banco.itau.co',
                'color' => '#ea580c',
                'description' => 'Banca personal, patrimonial y empresarial con transferencias ACH, PSE y financiación de inmuebles.',
            ],
            [
                'name' => 'Banco Falabella',
                'slug' => 'banco-falabella',
                'code' => '1062',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bancofalabella.com.co',
                'color' => '#16a34a',
                'description' => 'Entidad bancaria con cuentas de ahorro, tarjetas de crédito y pagos electrónicos PSE.',
            ],
            [
                'name' => 'Banco Pichincha',
                'slug' => 'banco-pichincha',
                'code' => '1060',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bancopichincha.com.co',
                'color' => '#ca8a04',
                'description' => 'Banco comercial en Colombia con cuentas digitales, CDT, créditos y pagos PSE.',
            ],
            [
                'name' => 'Bancoomeva',
                'slug' => 'bancoomeva',
                'code' => '1061',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bancoomeva.com.co',
                'color' => '#15803d',
                'description' => 'Banco cooperativo colombiano con soluciones de ahorro, crédito hipotecario y transferencias PSE.',
            ],
            [
                'name' => 'Banco Finandina',
                'slug' => 'banco-finandina',
                'code' => '1063',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bancofinandina.com',
                'color' => '#0f766e',
                'description' => 'Banco digital colombiano con transferencias sin costo, cuentas de ahorro y recaudo electrónico PSE.',
            ],
            [
                'name' => 'Bancamía',
                'slug' => 'bancamia',
                'code' => '1059',
                'entity_type' => 'Banco',
                'image' => null,
                'website' => 'https://www.bancamia.com.co',
                'color' => '#be123c',
                'description' => 'Banco de las Microfinanzas en Colombia con cobertura urbana y rural y soporte PSE.',
            ],
            [
                'name' => 'Nequi',
                'slug' => 'nequi',
                'code' => '1507',
                'entity_type' => 'Billetera Digital',
                'image' => null,
                'website' => 'https://www.nequi.com.co',
                'color' => '#da0081',
                'description' => 'Billetera digital líder en Colombia con pagos inmediatos por número celular, QR, PSE, Transfiya y Llaves Bre-B.',
            ],
            [
                'name' => 'Daviplata',
                'slug' => 'daviplata',
                'code' => '1551',
                'entity_type' => 'Billetera Digital',
                'image' => null,
                'website' => 'https://www.daviplata.com',
                'color' => '#e11d48',
                'description' => 'Billetera electrónica de Davivienda para transferencias rápidas por celular, QR, PSE y llaves interbancarias.',
            ],
            [
                'name' => 'Nu Colombia',
                'slug' => 'nu-colombia',
                'code' => '1809',
                'entity_type' => 'Neobanco / Fintech',
                'image' => null,
                'website' => 'https://nu.com.co',
                'color' => '#820ad1',
                'description' => 'Entidad 100% digital en Colombia con Cuenta Nu, cajitas de ahorro, PSE y transferencias interbancarias.',
            ],
            [
                'name' => 'Lulo Bank',
                'slug' => 'lulo-bank',
                'code' => '1070',
                'entity_type' => 'Neobanco / Fintech',
                'image' => null,
                'website' => 'https://www.lulobank.com',
                'color' => '#0f172a',
                'description' => 'Primer banco 100% digital licenciado en Colombia con Lulo Cuenta, transferencias ACH gratuitas y pagos PSE.',
            ],
            [
                'name' => 'Dale!',
                'slug' => 'dale',
                'code' => '1097',
                'entity_type' => 'Billetera Digital',
                'image' => null,
                'website' => 'https://www.dale.com.co',
                'color' => '#2563eb',
                'description' => 'Billetera digital del Grupo Aval compatible con transferencias inmediatas, llaves Bre-B y PSE.',
            ],
            [
                'name' => 'RappiPay',
                'slug' => 'rappipay',
                'code' => '1151',
                'entity_type' => 'Neobanco / Fintech',
                'image' => null,
                'website' => 'https://www.rappipay.co',
                'color' => '#ff441f',
                'description' => 'Cuenta digital y tarjeta RappiCard respaldada por Davivienda con soporte PSE y transferencias interbancarias.',
            ],
        ];
    }

    public static function seedColombiaBanks(bool $force = false): array
    {
        self::ensureSchemaReady();
        $accountTypesCreated = TypeAccountBank::ensureDefaults();

        $catalog = self::colombiaCatalog();
        $existingAll = self::withTrashed()->get();
        $created = 0;
        $updated = 0;

        // Backfill missing slugs/metadata on existing rows first (no duplicates)
        foreach ($existingAll as $row) {
            $dirty = false;
            if (empty($row->slug) && !empty($row->name)) {
                $row->slug = self::generateUniqueSlug($row->name, $row->id);
                $dirty = true;
            }
            if (empty($row->entity_type)) {
                $row->entity_type = 'Banco';
                $dirty = true;
            }
            if (empty($row->active)) {
                $row->active = 'Si';
                $dirty = true;
            }
            // Match with Colombia catalog to enrich missing code/website/color/logo
            $rowSlug = Str::slug((string) $row->name);
            foreach ($catalog as $item) {
                $itemShort = Str::slug(preg_replace('/^banco\s+/i', '', $item['name']));
                if ($rowSlug === $item['slug'] || $rowSlug === $itemShort || str_contains($rowSlug, $item['slug'])) {
                    if (empty($row->code)) {
                        $row->code = $item['code'];
                        $dirty = true;
                    }
                    if (empty($row->website)) {
                        $row->website = $item['website'];
                        $dirty = true;
                    }
                    if (empty($row->color)) {
                        $row->color = $item['color'];
                        $dirty = true;
                    }
                    if (empty($row->description)) {
                        $row->description = $item['description'];
                        $dirty = true;
                    }
                    if ($row->entity_type === 'Banco' && $item['entity_type'] !== 'Banco') {
                        $row->entity_type = $item['entity_type'];
                        $dirty = true;
                    }
                    if (
                        (empty($row->image) || $row->image === '.png' || $row->image === 'image_default.png')
                        && !empty($item['image'])
                        && File::exists(public_path('images/banks/images/' . $item['image']))
                    ) {
                        $row->image = $item['image'];
                        $dirty = true;
                    }
                    break;
                }
            }
            if ($dirty) {
                $row->save();
                $updated++;
            }
        }

        // Only auto-insert full catalog when explicitly requested OR table has fewer than 5 records
        if ($force || $existingAll->count() < 5) {
            foreach ($catalog as $item) {
                $itemSlug = $item['slug'];
                $itemShort = Str::slug(preg_replace('/^banco\s+/i', '', $item['name']));
                $already = self::withTrashed()
                    ->where(function ($q) use ($item, $itemSlug, $itemShort) {
                        $q->where('slug', $itemSlug)
                            ->orWhere('slug', $itemShort)
                            ->orWhereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($item['name'], 'UTF-8')]);
                        if (!empty($item['code'])) {
                            $q->orWhere('code', $item['code']);
                        }
                    })
                    ->first();

                if ($already) {
                    continue;
                }

                $logo = null;
                if (!empty($item['image']) && File::exists(public_path('images/banks/images/' . $item['image']))) {
                    $logo = $item['image'];
                }

                self::create([
                    'name' => $item['name'],
                    'slug' => self::generateUniqueSlug($item['name']),
                    'code' => $item['code'],
                    'entity_type' => $item['entity_type'],
                    'image' => $logo,
                    'website' => $item['website'],
                    'color' => $item['color'],
                    'description' => $item['description'],
                    'active' => 'Si',
                ]);
                $created++;
            }
        }

        return [
            'created' => $created,
            'updated' => $updated,
            'account_types_created' => $accountTypesCreated,
            'total' => self::withTrashed()->count(),
        ];
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name, '-');
        if ($base === '') {
            $base = 'banco';
        }
        $slug = $base;
        $counter = 2;

        while (
            self::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    // PRESENTACIÓN / HELPERS

    public function logoUrl(): ?string
    {
        $img = trim((string) $this->image);
        if ($img === '' || str_starts_with($img, '.') || $img === 'image_default.png') {
            return null;
        }
        $relative = 'images/banks/images/' . ltrim($img, '/');
        if (!File::exists(public_path($relative))) {
            return null;
        }
        return asset($relative);
    }

    public function initials(): string
    {
        $clean = trim(preg_replace('/^banco\s+(de\s+)?/iu', '', (string) $this->name));
        if ($clean === '') {
            $clean = (string) $this->name;
        }
        $parts = preg_split('/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY);
        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1, 'UTF-8') . mb_substr($parts[1], 0, 1, 'UTF-8'), 'UTF-8');
        }
        return mb_strtoupper(mb_substr($clean, 0, 2, 'UTF-8'), 'UTF-8') ?: 'BK';
    }

    public function brandColor(): string
    {
        $c = trim((string) $this->color);
        if (preg_match('/^#[0-9a-fA-F]{3,8}$/', $c)) {
            return $c;
        }
        return '#1b5e20';
    }

    public function entityBadge(): array
    {
        $type = $this->entity_type ?: 'Banco';
        return self::ENTITY_TYPES[$type] ?? self::ENTITY_TYPES['Banco'];
    }

    // ALMACENAMIENTO

    public function store($request)
    {
        self::ensureSchemaReady();
        $data = [
            'name' => trim((string) $request->input('name')),
            'slug' => self::generateUniqueSlug((string) $request->input('name')),
            'code' => trim((string) $request->input('code')) ?: null,
            'entity_type' => $request->input('entity_type') ?: 'Banco',
            'website' => trim((string) $request->input('website')) ?: null,
            'color' => trim((string) $request->input('color')) ?: '#1b5e20',
            'description' => $request->input('description'),
            'active' => in_array($request->input('active'), ['Si', 'No'], true) ? $request->input('active') : 'Si',
        ];

        return self::create($data);
    }

    public function my_update($request)
    {
        self::ensureSchemaReady();
        $data = [
            'name' => trim((string) $request->input('name')),
            'slug' => self::generateUniqueSlug((string) $request->input('name'), $this->id),
            'code' => trim((string) $request->input('code')) ?: null,
            'entity_type' => $request->input('entity_type') ?: ($this->entity_type ?: 'Banco'),
            'website' => trim((string) $request->input('website')) ?: null,
            'color' => trim((string) $request->input('color')) ?: ($this->color ?: '#1b5e20'),
            'description' => $request->input('description'),
            'active' => in_array($request->input('active'), ['Si', 'No'], true) ? $request->input('active') : ($this->active ?: 'Si'),
        ];

        $this->update($data);
    }

    // RECUPERACION FECHAS

    public function createdData()
    {
        if (!is_null($this->created_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $created = Carbon::parse($this->created_at);
            return 'El día ' . $created->format('d') . ' de ' . $months[((int) $created->format('n')) - 1] . ' de ' . $created->format('Y');
        }
        return 'Indefinido';
    }

    public function updatedData()
    {
        if (!is_null($this->updated_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $updated = Carbon::parse($this->updated_at);
            return 'El día ' . $updated->format('d') . ' de ' . $months[((int) $updated->format('n')) - 1] . ' de ' . $updated->format('Y');
        }
        return 'Indefinido';
    }

    public function deletedData()
    {
        if (!is_null($this->deleted_at)) {
            $months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            $deleted = Carbon::parse($this->deleted_at);
            return 'El día ' . $deleted->format('d') . ' de ' . $months[((int) $deleted->format('n')) - 1] . ' de ' . $deleted->format('Y');
        }
        return 'Indefinido';
    }
}
