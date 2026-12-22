<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cmi_reviews';

    protected $fillable = [
        'source',
        'google_review_id',
        'author_name',
        'author_role',
        'author_photo',
        'author_url',
        'rating',
        'comment',
        'relative_time_description',
        'reviewed_at',
        'placement',
        'featured',
        'display_order',
        'active',
        'created_by',
    ];

    protected $casts = [
        'rating' => 'integer',
        'display_order' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    protected $dates = ['deleted_at', 'reviewed_at'];

    protected static bool $schemaChecked = false;
    protected static bool $seededChecked = false;

    public static function ensureSchemaReady(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            if (!Schema::hasTable('cmi_reviews')) {
                Schema::create('cmi_reviews', function (Blueprint $table) {
                    $table->id();
                    $table->string('source', 20)->default('manual');
                    $table->string('google_review_id', 120)->nullable()->unique();
                    $table->string('author_name', 180);
                    $table->string('author_role', 140)->nullable()->default('Cliente Verificado');
                    $table->string('author_photo', 500)->nullable();
                    $table->string('author_url', 500)->nullable();
                    $table->unsignedTinyInteger('rating')->default(5);
                    $table->longText('comment');
                    $table->string('relative_time_description', 120)->nullable();
                    $table->timestamp('reviewed_at')->nullable();
                    $table->string('placement', 20)->default('both');
                    $table->string('featured', 5)->default('No');
                    $table->integer('display_order')->default(100);
                    $table->string('active', 5)->default('Si');
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->timestamps();
                    $table->softDeletes();
                    $table->index(['active', 'placement', 'display_order']);
                    $table->index(['source', 'active']);
                });
            }
        } catch (\Throwable $e) {
            // Fallo silencioso si DB no está disponible
        }
    }

    /**
     * Conserva automáticamente los testimonios originales del frontend (Inicio y Nosotros)
     * cuando la tabla está recién creada y vacía.
     */
    public static function seedLegacyFrontendTestimonials(): void
    {
        if (self::$seededChecked) {
            return;
        }
        self::$seededChecked = true;
        self::ensureSchemaReady();

        try {
            if (!Schema::hasTable('cmi_reviews')) {
                return;
            }
            if (self::withTrashed()->count() > 0) {
                return;
            }

            $seedItems = [
                // 4 Testimonios originales de la página de Inicio (conservados íntegramente)
                [
                    'source' => 'manual',
                    'author_name' => 'Alexandra Ubillus',
                    'author_role' => 'Cliente Verificada',
                    'author_photo' => '/images/testimonials/alexandra.jpg',
                    'rating' => 5,
                    'comment' => 'Excelente atención, súper recomendado. Tenía mis reservas con las inmobiliarias, pero este equipo ha sido bastante colaborador con mis necesidades.',
                    'placement' => 'home',
                    'featured' => 'Si',
                    'display_order' => 1,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'María del Rosario',
                    'author_role' => 'Arrendataria Verificada',
                    'author_photo' => '/images/testimonials/rosario.jpg',
                    'rating' => 5,
                    'comment' => 'Tuve la necesidad de arrendar una casa grande, cerca a mi trabajo, en un barrio tranquilo y la encontré en esta inmobiliaria, que desde el primer momento siempre ha estado pendiente de nuestra estadía allí.',
                    'placement' => 'home',
                    'featured' => 'Si',
                    'display_order' => 2,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Javier J. López',
                    'author_role' => 'Cliente Verificado',
                    'author_photo' => '/images/testimonials/joselopez.jpg',
                    'rating' => 5,
                    'comment' => 'Excelente atención, capacidad de respuesta inmediata, sin duda los mejores. Cubrieron todas mis expectativas.',
                    'placement' => 'both',
                    'featured' => 'Si',
                    'display_order' => 3,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Javier J. López',
                    'author_role' => 'Cliente Verificado',
                    'author_photo' => '/images/testimonials/joselopez.jpg',
                    'rating' => 5,
                    'comment' => 'Excelente servicio y siempre atentos, cabe destacar que se nota en esencia su profesionalismo, ampliamente recomendados.',
                    'placement' => 'home',
                    'featured' => 'Si',
                    'display_order' => 4,
                    'active' => 'Si',
                ],

                // 8 Testimonios originales de la página Nosotros (conservados íntegramente)
                [
                    'source' => 'manual',
                    'author_name' => 'Alexander Torres',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/alexander-torres-280x280.jpg',
                    'rating' => 5,
                    'comment' => 'Puedo decir que conozco al Ingeniero Fernando Pérez de hace años y es una persona muy íntegra, dedicada a su familia y profesión; confiable, responsable, honesto y siempre atento a las necesidades de sus clientes.',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 10,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Gloria Negro',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/gloria-negro-280x280.jpg',
                    'rating' => 5,
                    'comment' => 'Doy testimonio del profesionalismo en la agencia inmobiliaria que dirige, en el desarrollo de aplicaciones y páginas web.',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 11,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Claudia Zapata',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/claudia-zapata-280x280.jpg',
                    'rating' => 5,
                    'comment' => 'El Ingeniero Fernando es una persona amable, respetuosa, responsable, confiable, puntual y muy acertada en la prestación de su servicio; todos sus servicios son óptimos y garantizados. 100% recomendado.',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 12,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'George Sánchez',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/george-sanchez-280x280.jpg',
                    'rating' => 5,
                    'comment' => 'El Ing. Fernando Pérez es una persona honorable, responsable y honesta en su labor y como persona. ¡Un gran profesional!',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 13,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Federico Vega',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/federico-vega-280x280.jpg',
                    'rating' => 5,
                    'comment' => 'Es un gran amigo contemporáneo, muy trabajador y con un gran talento como gerente inmobiliario y en el desarrollo de soluciones digitales para su sector.',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 14,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Hugo Carranza',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/hugo-carranza-280x280.jpg',
                    'rating' => 5,
                    'comment' => 'El Ing. Fernando Pérez es un excelente profesional y persona. Comprometido siempre con sus labores encomendadas y el cumplimiento responsable de todos sus deberes.',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 15,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Edgar Urrea',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/edgar-urrea.jpg',
                    'rating' => 5,
                    'comment' => 'Profesional en sistemas íntegro, confiable y honesto; hemos trabajado juntos durante años en múltiples proyectos y siempre han salido perfectos.',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 16,
                    'active' => 'Si',
                ],
                [
                    'source' => 'manual',
                    'author_name' => 'Stella Alarcón',
                    'author_role' => 'Testimonio Verificado',
                    'author_photo' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/stella-alarcon-280x280.jpg',
                    'rating' => 5,
                    'comment' => 'Mi hijo: es mi vida, es mi todo, es una película diáfana y transparente. Igual que su vida y sus costumbres.',
                    'placement' => 'nosotros',
                    'featured' => 'No',
                    'display_order' => 17,
                    'active' => 'Si',
                ],
            ];

            foreach ($seedItems as $item) {
                self::create($item + ['created_by' => 1]);
            }
        } catch (\Throwable $e) {
            // no-op
        }
    }

    public static function placementOptions(): array
    {
        return [
            'both' => 'Inicio y Nosotros (Ambos)',
            'home' => 'Solo Página de Inicio',
            'nosotros' => 'Solo Página Nosotros',
        ];
    }

    public static function sourceOptions(): array
    {
        return [
            'manual' => ['label' => 'Manual / Agencia', 'color' => '#1b5e20', 'bg' => '#ecfdf5'],
            'google' => ['label' => 'Google Reviews', 'color' => '#1d4ed8', 'bg' => '#eff6ff'],
        ];
    }

    /**
     * Obtiene los testimonios activos para una ubicación del frontend (`home` o `nosotros`).
     */
    public static function publishedFor(string $placement = 'home', ?int $limit = null)
    {
        self::seedLegacyFrontendTestimonials();
        try {
            $query = self::query()
                ->where('active', 'Si')
                ->whereIn('placement', [$placement, 'both'])
                ->orderByRaw("CASE WHEN featured = 'Si' THEN 0 ELSE 1 END ASC")
                ->orderBy('display_order', 'ASC')
                ->orderBy('reviewed_at', 'DESC')
                ->orderBy('id', 'ASC');

            if ($limit !== null && $limit > 0) {
                $query->limit($limit);
            }
            return $query->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function photoUrl(): ?string
    {
        $raw = trim((string) ($this->author_photo ?? ''));
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^https?:\/\//i', $raw)) {
            return $raw;
        }
        if (strpos($raw, '/') === 0) {
            return asset(ltrim($raw, '/'));
        }
        return asset('images/testimonials/' . $raw);
    }

    public function authorInitials(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->author_name));
        $first = mb_substr($parts[0] ?? 'C', 0, 1, 'UTF-8');
        $second = mb_substr($parts[1] ?? '', 0, 1, 'UTF-8');
        return mb_strtoupper($first . $second, 'UTF-8');
    }

    public function isGoogle(): bool
    {
        return $this->source === 'google';
    }

    public function isActive(): bool
    {
        return $this->active === 'Si';
    }

    public function sourceMeta(): array
    {
        $opts = self::sourceOptions();
        return $opts[$this->source] ?? $opts['manual'];
    }
}
