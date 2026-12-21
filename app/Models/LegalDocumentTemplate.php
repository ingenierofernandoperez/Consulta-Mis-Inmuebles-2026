<?php

namespace App\Models;

use App\Services\LegalTemplateEngine;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LegalDocumentTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'legal_document_templates';

    protected $fillable = [
        'code',
        'title',
        'slug',
        'part_number',
        'part_name',
        'title_section',
        'sub_section',
        'item_number',
        'source_page',
        'area_tag',
        'contracting_category',
        'is_real_estate_core',
        'status',
        'legal_basis',
        'body_html',
        'variables_schema',
        'notes',
        'version',
        'usage_count',
        'active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_real_estate_core' => 'boolean',
        'part_number' => 'integer',
        'source_page' => 'integer',
        'version' => 'integer',
        'usage_count' => 'integer',
    ];

    public const STATUS_META = [
        'pendiente_modelo' => ['label' => 'Pendiente de Modelo', 'bg' => '#fef3c7', 'color' => '#92400e', 'icon' => 'hourglass_empty'],
        'parametrizado' => ['label' => 'Parametrizado', 'bg' => '#dbeafe', 'color' => '#1e40af', 'icon' => 'tune'],
        'publicado' => ['label' => 'Dinámico Listo', 'bg' => '#dcfce7', 'color' => '#166534', 'icon' => 'verified_user'],
    ];

    public const PARTS = [
        1 => 'Primera Parte · Derecho Civil y Procesal Civil',
        2 => 'Segunda Parte · Derecho Comercial y Mercantil',
        3 => 'Tercera Parte · Derecho de Familia',
        4 => 'Cuarta Parte · Derecho Laboral y Procedimiento Laboral',
        5 => 'Quinta Parte · Procedimiento Penal Acusatorio',
        6 => 'Sexta Parte · Derecho Penitenciario',
        7 => 'Séptima Parte · Derecho Administrativo y Procesal Administrativo',
        8 => 'Octava Parte · Derecho Agrario y Minero',
        9 => 'Novena Parte · Derecho Constitucional y Acciones Constitucionales',
        10 => 'Décima Parte · Derecho Notarial',
        11 => 'Décima Primera Parte · Servicios Públicos Domiciliarios',
        12 => 'Anexo Inmobiliario · Avalúos R.A.A. y Gestión Especial',
    ];

    protected static bool $schemaChecked = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('legal_document_templates')) {
                Schema::create('legal_document_templates', function (Blueprint $table) {
                    $table->id();
                    $table->string('code', 32)->nullable()->index();
                    $table->string('title', 350);
                    $table->string('slug', 220)->unique();
                    $table->unsignedTinyInteger('part_number')->default(1)->index();
                    $table->string('part_name', 180)->nullable();
                    $table->string('title_section', 200)->nullable();
                    $table->string('sub_section', 220)->nullable();
                    $table->string('item_number', 30)->nullable();
                    $table->unsignedInteger('source_page')->nullable();
                    $table->string('area_tag', 80)->nullable()->index();
                    $table->string('contracting_category', 40)->nullable()->index();
                    $table->boolean('is_real_estate_core')->default(false)->index();
                    $table->string('status', 30)->default('pendiente_modelo')->index();
                    $table->string('legal_basis', 255)->nullable();
                    $table->longText('body_html')->nullable();
                    $table->longText('variables_schema')->nullable();
                    $table->text('notes')->nullable();
                    $table->unsignedInteger('version')->default(1);
                    $table->unsignedInteger('usage_count')->default(0);
                    $table->string('active', 10)->default('Si');
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->unsignedBigInteger('updated_by')->nullable();
                    $table->softDeletes();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Do not crash if DB user lacks DDL privilege
        }
    }

    public static function resetSchemaCache(): void
    {
        self::$schemaChecked = false;
    }

    public function contracts()
    {
        return $this->hasMany(LegalContract::class, 'template_id');
    }

    public function statusMeta(): array
    {
        return self::STATUS_META[$this->status] ?? self::STATUS_META['pendiente_modelo'];
    }

    public function variablesArray(): array
    {
        if (!empty($this->variables_schema)) {
            $decoded = json_decode((string) $this->variables_schema, true);
            if (is_array($decoded) && !empty($decoded)) {
                return $decoded;
            }
        }
        return LegalTemplateEngine::extractVariables($this->body_html);
    }

    public function hasBody(): bool
    {
        return trim(strip_tags((string) ($this->body_html ?? ''))) !== '';
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title, '-'), 190, '');
        if ($base === '') {
            $base = 'modelo-juridico';
        }
        $slug = $base;
        $counter = 2;
        while (
            self::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = Str::limit($base, 180, '') . '-' . $counter;
            $counter++;
        }
        return $slug;
    }
}
