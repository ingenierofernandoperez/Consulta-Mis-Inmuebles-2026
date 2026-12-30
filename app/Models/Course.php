<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'courses';

    protected $fillable = [
        'code',
        'title',
        'slug',
        'subtitle',
        'category',
        'course_type',
        'modality',
        'level',
        'duration_hours',
        'sessions_count',
        'schedule_text',
        'start_date',
        'end_date',
        'location',
        'meeting_url',
        'instructor_user_id',
        'instructor_name',
        'instructor_title',
        'instructor_bio',
        'price',
        'promo_price',
        'price_note',
        'capacity',
        'certificate_included',
        'certificate_hours_label',
        'image',
        'brochure_file',
        'video_preview_url',
        'summary',
        'description',
        'objectives_json',
        'target_audience',
        'syllabus_json',
        'materials_json',
        'legal_framework_json',
        'faqs_json',
        'featured',
        'status',
        'active',
        'views',
        'creator_id',
        'editor_id',
        'deleter_id',
    ];

    protected $dates = ['start_date', 'end_date', 'deleted_at'];

    protected $casts = [
        'duration_hours' => 'integer',
        'sessions_count' => 'integer',
        'capacity' => 'integer',
        'price' => 'float',
        'promo_price' => 'float',
        'views' => 'integer',
    ];

    public const CATEGORIES = [
        'inmobiliario' => ['label' => 'Gestión Inmobiliaria', 'icon' => 'home', 'color' => '#15803d', 'bg' => '#dcfce7'],
        'propiedad_horizontal' => ['label' => 'Propiedad Horizontal', 'icon' => 'domain', 'color' => '#0369a1', 'bg' => '#e0f2fe'],
        'avaluos' => ['label' => 'Avalúos y Valuación R.A.A.', 'icon' => 'assessment', 'color' => '#b45309', 'bg' => '#fef3c7'],
        'juridico' => ['label' => 'Derecho Inmobiliario', 'icon' => 'gavel', 'color' => '#4338ca', 'bg' => '#e0e7ff'],
        'marketing_ventas' => ['label' => 'Ventas y Marketing PropTech', 'icon' => 'trending_up', 'color' => '#7e22ce', 'bg' => '#f3e8ff'],
        'financiero_tributario' => ['label' => 'Finanzas y Tributaria', 'icon' => 'account_balance', 'color' => '#0f766e', 'bg' => '#ccfbf1'],
        'mantenimiento_tecnico' => ['label' => 'Técnico y Mantenimiento', 'icon' => 'build', 'color' => '#c2410c', 'bg' => '#ffedd5'],
        'otro' => ['label' => 'Formación General', 'icon' => 'school', 'color' => '#475569', 'bg' => '#f1f5f9'],
    ];

    public const COURSE_TYPES = [
        'curso' => 'Curso Certificado',
        'diplomado' => 'Diplomado',
        'taller' => 'Taller Práctico',
        'seminario' => 'Seminario / Conferencia',
        'webinar' => 'Webinar en Vivo',
        'capacitacion_empresarial' => 'Capacitación Empresarial',
    ];

    public const MODALITIES = [
        'presencial' => ['label' => 'Presencial', 'icon' => 'place'],
        'virtual_en_vivo' => ['label' => 'Virtual en Vivo', 'icon' => 'videocam'],
        'hibrido' => ['label' => 'Híbrido (Presencial + Virtual)', 'icon' => 'devices'],
        'grabado_on_demand' => ['label' => 'Virtual Grabado (A tu ritmo)', 'icon' => 'play_circle_filled'],
    ];

    public const LEVELS = [
        'basico' => 'Básico / Inicial',
        'intermedio' => 'Intermedio',
        'avanzado' => 'Avanzado / Especializado',
        'ejecutivo' => 'Ejecutivo / Directivo',
    ];

    public const STATUSES = [
        'publicado' => ['label' => 'Inscripciones Abiertas', 'bg' => '#dcfce7', 'color' => '#166534'],
        'proximamente' => ['label' => 'Próximamente', 'bg' => '#fef3c7', 'color' => '#92400e'],
        'en_curso' => ['label' => 'En Curso', 'bg' => '#dbeafe', 'color' => '#1d4ed8'],
        'finalizado' => ['label' => 'Finalizado', 'bg' => '#f1f5f9', 'color' => '#475569'],
        'borrador' => ['label' => 'Borrador (Oculto)', 'bg' => '#fee2e2', 'color' => '#991b1b'],
    ];

    // RELACIONES

    public function instructorUser()
    {
        return $this->belongsTo(User::class, 'instructor_user_id', 'id');
    }

    /**
     * Devuelve el instructor activo o atribuye inteligentemente al usuario de autoridad ID #1.
     */
    public function resolvedInstructor(): ?User
    {
        return \App\Services\UserAuthorityTransferService::resolveActiveOrDefault(
            $this->instructorUser,
            (int) ($this->instructor_user_id ?? 0)
        );
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class, 'course_id', 'id')->orderByDesc('id');
    }

    public function activeEnrollments()
    {
        return $this->hasMany(CourseEnrollment::class, 'course_id', 'id')
            ->where('status', '!=', 'cancelado');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    // HELPERS

    public function categoryMeta(): array
    {
        return self::CATEGORIES[$this->category] ?? self::CATEGORIES['otro'];
    }

    public function modalityMeta(): array
    {
        return self::MODALITIES[$this->modality] ?? self::MODALITIES['virtual_en_vivo'];
    }

    public function statusMeta(): array
    {
        return self::STATUSES[$this->status] ?? self::STATUSES['publicado'];
    }

    public function typeLabel(): string
    {
        return self::COURSE_TYPES[$this->course_type] ?? 'Curso';
    }

    public function levelLabel(): string
    {
        return self::LEVELS[$this->level] ?? 'Todos los niveles';
    }

    public function isFree(): bool
    {
        $effective = $this->effectivePrice();
        return $effective <= 0;
    }

    public function effectivePrice(): float
    {
        if ($this->promo_price !== null && (float) $this->promo_price > 0 && (float) $this->promo_price < (float) $this->price) {
            return (float) $this->promo_price;
        }
        return (float) ($this->price ?? 0);
    }

    public function hasPromo(): bool
    {
        return $this->promo_price !== null
            && (float) $this->promo_price > 0
            && (float) $this->price > 0
            && (float) $this->promo_price < (float) $this->price;
    }

    public function formattedPrice(): string
    {
        if ($this->isFree()) {
            return 'GRATUITO';
        }
        return '$' . number_format($this->effectivePrice(), 0, ',', '.') . ' COP';
    }

    public function formattedRegularPrice(): string
    {
        return '$' . number_format((float) ($this->price ?? 0), 0, ',', '.') . ' COP';
    }

    public function enrolledCount(): int
    {
        if (isset($this->active_enrollments_count)) {
            return (int) $this->active_enrollments_count;
        }
        return (int) $this->activeEnrollments()->count();
    }

    public function seatsRemaining(): ?int
    {
        if ((int) ($this->capacity ?? 0) <= 0) {
            return null;
        }
        return max(0, (int) $this->capacity - $this->enrolledCount());
    }

    public function isFull(): bool
    {
        $rem = $this->seatsRemaining();
        return $rem !== null && $rem <= 0;
    }

    public function objectivesArray(): array
    {
        return self::decodeJson($this->objectives_json);
    }

    public function syllabusArray(): array
    {
        return self::decodeJson($this->syllabus_json);
    }

    public function materialsArray(): array
    {
        return self::decodeJson($this->materials_json);
    }

    public function legalFrameworkArray(): array
    {
        return self::decodeJson($this->legal_framework_json);
    }

    public function faqsArray(): array
    {
        return self::decodeJson($this->faqs_json);
    }

    public static function decodeJson($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $dec = json_decode($raw, true);
        return is_array($dec) ? $dec : [];
    }

    public function imageUrl(): string
    {
        $img = trim((string) ($this->image ?? ''));
        if ($img !== '') {
            if (preg_match('/^https?:\/\//i', $img)) {
                return $img;
            }
            foreach ([
                'images/courses/' . ltrim($img, '/'),
                'images/services/image/' . ltrim($img, '/'),
                ltrim($img, '/'),
            ] as $rel) {
                $full = public_path($rel);
                if (File::exists($full)) {
                    return asset($rel) . '?v=' . (@filemtime($full) ?: time());
                }
            }
        }
        $fallback = 'images/services/image/capacitaciones-inmobiliarias.png';
        if (File::exists(public_path($fallback))) {
            return asset($fallback);
        }
        return asset('assets/frontoffice/img/logo.png');
    }

    public function brochureUrl(): ?string
    {
        $f = trim((string) ($this->brochure_file ?? ''));
        if ($f === '') {
            return null;
        }
        $rel = 'archives/courses/' . ltrim($f, '/');
        if (File::exists(public_path($rel))) {
            return asset($rel);
        }
        return null;
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title, '-') ?: 'curso';
        $slug = $base;
        $i = 2;
        while (
            self::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public static function nextCode(): string
    {
        $next = ((int) self::withTrashed()->max('id')) + 1;
        $code = 'CMI-CUR-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        while (self::withTrashed()->where('code', $code)->exists()) {
            $next++;
            $code = 'CMI-CUR-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        }
        return $code;
    }
}
