<?php

namespace App\Models;

use App\Services\ServiceLegalCatalogService;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'services';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'slug',
        'code',
        'sale_price',
        'stock',
        'type_service_id',
        'type_period_id',
        'image',
        'file',
        'barcode',
        'qrcode',
        'description',
        'subtitle',
        'badge',
        'legal_framework',
        'deliverables',
        'requirements',
        'process_steps',
        'faqs',
        'coverage',
        'estimated_time',
        'target_audience',
        'price_note',
        'cta_text',
        'legal_updated_at',
        'image_style',
        'image_caption',
        'accepted',
        'active',
        'creator_id',
        'editor_id',
        'deleter_id',
    ];

    protected $dates = [
        'deleted_at',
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

    public function sale_price()
    {
        $raw = $this->getRawOriginal('sale_price');
        if ($raw !== null && $raw !== '' && is_numeric($raw) && (float) $raw > 0) {
            return '$' . number_format((float) $raw, 0, ',', '.');
        }
        return 'A cotizar';
    }

    // ESQUEMA IDEMPOTENTE EN RUNTIME

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('services')) {
                return;
            }

            $columns = [
                'subtitle' => fn(Blueprint $t) => $t->string('subtitle', 255)->nullable(),
                'badge' => fn(Blueprint $t) => $t->string('badge', 100)->nullable(),
                'legal_framework' => fn(Blueprint $t) => $t->longText('legal_framework')->nullable(),
                'deliverables' => fn(Blueprint $t) => $t->longText('deliverables')->nullable(),
                'requirements' => fn(Blueprint $t) => $t->longText('requirements')->nullable(),
                'process_steps' => fn(Blueprint $t) => $t->longText('process_steps')->nullable(),
                'faqs' => fn(Blueprint $t) => $t->longText('faqs')->nullable(),
                'coverage' => fn(Blueprint $t) => $t->string('coverage', 180)->nullable(),
                'estimated_time' => fn(Blueprint $t) => $t->string('estimated_time', 140)->nullable(),
                'target_audience' => fn(Blueprint $t) => $t->string('target_audience', 255)->nullable(),
                'price_note' => fn(Blueprint $t) => $t->string('price_note', 180)->nullable(),
                'cta_text' => fn(Blueprint $t) => $t->string('cta_text', 120)->nullable(),
                'legal_updated_at' => fn(Blueprint $t) => $t->date('legal_updated_at')->nullable(),
                'image_style' => fn(Blueprint $t) => $t->string('image_style', 40)->nullable(),
                'image_caption' => fn(Blueprint $t) => $t->string('image_caption', 255)->nullable(),
            ];

            $missing = [];
            foreach ($columns as $col => $callback) {
                if (!Schema::hasColumn('services', $col)) {
                    $missing[$col] = $callback;
                }
            }

            if (!empty($missing)) {
                Schema::table('services', function (Blueprint $table) use ($missing) {
                    foreach ($missing as $callback) {
                        $callback($table);
                    }
                });
            }

            ServiceLegalCatalogService::ensureBuiltinServicesExist();
        } catch (\Throwable $e) {
            // Silently ignore if DB user lacks ALTER privilege
        }
    }

    public static function resetSchemaCache(): void
    {
        self::$schemaChecked = false;
    }

    // RELACIONES

    public function type_service()
    {
        return $this->belongsTo(TypeService::class, 'type_service_id', 'id');
    }

    public function type_period()
    {
        return $this->belongsTo(TypePeriod::class, 'type_period_id', 'id');
    }

    // PERFIL LEGAL Y MULTIMEDIA

    public function legalProfile(): array
    {
        return ServiceLegalCatalogService::resolveFor($this);
    }

    public function imageUrl(): string
    {
        $img = trim((string) ($this->image ?? ''));
        if ($img !== '' && $img !== 'image_default.png') {
            $relative = 'images/services/image/' . ltrim($img, '/');
            $full = public_path($relative);
            if (File::exists($full)) {
                $ver = @filemtime($full) ?: time();
                return asset($relative) . '?v=' . $ver;
            }
            return asset($relative);
        }

        // Fallback inteligente por slug si el archivo existe en disco
        if (!empty($this->slug)) {
            foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
                $candidate = 'images/services/image/' . $this->slug . '.' . $ext;
                $full = public_path($candidate);
                if (File::exists($full)) {
                    $ver = @filemtime($full) ?: time();
                    return asset($candidate) . '?v=' . $ver;
                }
            }
        }

        return url('properties/images/main_photo/image_default.png');
    }

    public function fileUrl(): ?string
    {
        $file = trim((string) ($this->file ?? ''));
        if ($file === '') {
            return null;
        }
        $candidates = [
            'archives/services/file/' . ltrim($file, '/'),
            'images/services/file/' . ltrim($file, '/'),
        ];
        foreach ($candidates as $rel) {
            if (File::exists(public_path($rel))) {
                return asset($rel);
            }
        }
        return null;
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name, '-');
        if ($base === '') {
            $base = 'servicio';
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

    public static function buildStructuredPayload($request, ?int $ignoreId = null): array
    {
        $name = trim((string) $request->input('name'));
        $slug = $request->filled('slug')
            ? Str::slug((string) $request->input('slug'), '-')
            : self::generateUniqueSlug($name, $ignoreId);

        // Parsear Normativa Legal (arreglos paralelos o líneas "Ley | Título | Resumen")
        $legalItems = [];
        $laws = (array) $request->input('legal_law', []);
        $titles = (array) $request->input('legal_title', []);
        $summaries = (array) $request->input('legal_summary', []);
        $countLegal = max(count($laws), count($titles), count($summaries));
        for ($i = 0; $i < $countLegal; $i++) {
            $law = trim((string) ($laws[$i] ?? ''));
            $title = trim((string) ($titles[$i] ?? ''));
            $summary = trim((string) ($summaries[$i] ?? ''));
            if ($law !== '' || $title !== '' || $summary !== '') {
                $legalItems[] = [
                    'law' => $law ?: 'Normativa Vigente',
                    'title' => $title ?: $law,
                    'summary' => $summary,
                ];
            }
        }

        // Parsear Entregables (una línea por ítem)
        $deliverables = self::parseLineList($request->input('deliverables_text', $request->input('deliverables')));
        $requirements = self::parseLineList($request->input('requirements_text', $request->input('requirements')));

        // Parsear Etapas del proceso
        $steps = [];
        $stepTitles = (array) $request->input('step_title', []);
        $stepDetails = (array) $request->input('step_detail', []);
        $countSteps = max(count($stepTitles), count($stepDetails));
        $stepNum = 1;
        for ($i = 0; $i < $countSteps; $i++) {
            $stTitle = trim((string) ($stepTitles[$i] ?? ''));
            $stDetail = trim((string) ($stepDetails[$i] ?? ''));
            if ($stTitle !== '' || $stDetail !== '') {
                $steps[] = [
                    'step' => (string) $stepNum++,
                    'title' => $stTitle ?: ('Paso ' . ($stepNum - 1)),
                    'detail' => $stDetail,
                ];
            }
        }

        // Parsear FAQs legales
        $faqs = [];
        $faqQs = (array) $request->input('faq_q', []);
        $faqAs = (array) $request->input('faq_a', []);
        $countFaqs = max(count($faqQs), count($faqAs));
        for ($i = 0; $i < $countFaqs; $i++) {
            $q = trim((string) ($faqQs[$i] ?? ''));
            $a = trim((string) ($faqAs[$i] ?? ''));
            if ($q !== '' && $a !== '') {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }

        $salePrice = $request->input('sale_price');
        $salePrice = ($salePrice === '' || $salePrice === null) ? null : $salePrice;

        $payload = [
            'name' => $name,
            'slug' => $slug,
            'type_service_id' => $request->input('type_service_id') ?: null,
            'type_period_id' => $request->input('type_period_id') ?: null,
            'sale_price' => $salePrice,
            'stock' => $request->input('stock') !== '' ? $request->input('stock') : null,
            'description' => $request->input('description'),
            'subtitle' => trim((string) $request->input('subtitle')) ?: null,
            'badge' => trim((string) $request->input('badge')) ?: null,
            'coverage' => trim((string) $request->input('coverage')) ?: null,
            'estimated_time' => trim((string) $request->input('estimated_time')) ?: null,
            'target_audience' => trim((string) $request->input('target_audience')) ?: null,
            'price_note' => trim((string) $request->input('price_note')) ?: null,
            'cta_text' => trim((string) $request->input('cta_text')) ?: null,
            'legal_updated_at' => $request->filled('legal_updated_at') ? $request->input('legal_updated_at') : date('Y-m-d'),
            'image_style' => $request->input('image_style') ?: 'editorial-emerald',
            'image_caption' => trim((string) $request->input('image_caption')) ?: null,
            'active' => in_array($request->input('active'), ['Si', 'No'], true) ? $request->input('active') : 'Si',
        ];

        if ($request->has('legal_section_submitted') || !empty($legalItems)) {
            $payload['legal_framework'] = !empty($legalItems) ? json_encode($legalItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        }
        if ($request->has('deliverables_text') || $request->has('deliverables')) {
            $payload['deliverables'] = !empty($deliverables) ? json_encode($deliverables, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        }
        if ($request->has('requirements_text') || $request->has('requirements')) {
            $payload['requirements'] = !empty($requirements) ? json_encode($requirements, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        }
        if ($request->has('steps_section_submitted') || !empty($steps)) {
            $payload['process_steps'] = !empty($steps) ? json_encode($steps, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        }
        if ($request->has('faqs_section_submitted') || !empty($faqs)) {
            $payload['faqs'] = !empty($faqs) ? json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        }

        // Filtrar a las columnas existentes por seguridad ante entornos sin migrar
        try {
            $existingCols = Schema::getColumnListing('services');
            if (!empty($existingCols)) {
                $payload = array_intersect_key($payload, array_flip($existingCols));
            }
        } catch (\Throwable $e) {
            // keep payload as built
        }

        return $payload;
    }

    private static function parseLineList($raw): array
    {
        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw), fn($v) => $v !== ''));
        }
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map('trim', $decoded), fn($v) => $v !== ''));
        }
        $lines = preg_split('/\r\n|\r|\n/', $raw);
        return array_values(array_filter(array_map(function ($line) {
            return trim(ltrim(trim((string) $line), "-*•\t "));
        }, $lines), fn($v) => $v !== ''));
    }

    // RECUPERACION

    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function resolveRouteBinding($value, $field = null)
    {
        self::ensureSchemaReady();
        if ($field) {
            return $this->where($field, $value)->firstOrFail();
        }
        if (ctype_digit((string) $value)) {
            $byId = $this->withTrashed()->where('id', (int) $value)->first();
            if ($byId) return $byId;
        }
        return $this->where('slug', $value)->firstOrFail();
    }


    // ALMACENAMIENTO

    public function store($request)
    {
        self::ensureSchemaReady();
        $payload = self::buildStructuredPayload($request);
        $created = self::create($payload);
        alert()->success('Éxito', 'El servicio se ha creado correctamente.');
        return $created;
    }

    public function my_update($request)
    {
        self::ensureSchemaReady();
        $payload = self::buildStructuredPayload($request, $this->id);
        $this->update($payload);
        alert()->success('Éxito', 'El servicio se ha actualizado con su contenido legal y visual.');
    }

    // VISTAS

    public function edit_view($view = null)
    {
        $auth = Auth::user();
        if (!is_null($view) && $view == 'frontoffice') {
            return 'service';
        }
        if ($auth && $auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ])) {
            return 'theme.backoffice.pages.service.edit';
        }
        return 'servicios';
    }

    public function user_show($view = null)
    {
        $auth = Auth::user();
        if (!is_null($view) && $view == 'frontoffice') {
            return 'service';
        }
        if ($auth && $auth->has_any_role([
            config('app.administrador_role'),
            config('app.secretario_role'),
            config('app.agente_role'),
            config('app.referente_role'),
            config('app.cliente_role'),
            config('app.propietario_role'),
            config('app.vendedor_role'),
            config('app.comprador_role'),
            config('app.profesional_role'),
            config('app.agencia_role'),
            config('app.constructora_role'),
        ])) {
            return 'theme.backoffice.pages.service.show';
        }
        return 'servicios';
    }

    // FECHAS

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
