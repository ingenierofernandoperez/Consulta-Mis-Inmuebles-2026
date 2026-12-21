<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PopupBanner extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'popup_banners';

    protected $fillable = [
        'name',
        'badge',
        'title',
        'subtitle',
        'description',
        'module_type',
        'target_id',
        'target_key',
        'image',
        'theme_style',
        'layout_style',
        'show_countdown',
        'primary_btn_text',
        'primary_btn_url',
        'secondary_btn_text',
        'secondary_btn_url',
        'show_flipbook_btn',
        'show_whatsapp_btn',
        'whatsapp_text',
        'show_subscription_form',
        'show_dismiss_today',
        'frequency',
        'delay_seconds',
        'starts_at',
        'ends_at',
        'priority',
        'active',
        'views_count',
        'clicks_count',
        'created_by',
    ];

    protected $casts = [
        'show_countdown' => 'boolean',
        'show_flipbook_btn' => 'boolean',
        'show_whatsapp_btn' => 'boolean',
        'show_subscription_form' => 'boolean',
        'show_dismiss_today' => 'boolean',
        'delay_seconds' => 'integer',
        'priority' => 'integer',
        'views_count' => 'integer',
        'clicks_count' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public static function moduleOptions(): array
    {
        return [
            'property_sale' => [
                'label' => 'Inmueble en Venta',
                'icon' => 'home',
                'fa' => 'fa-home',
                'desc' => 'Destaca un inmueble activo en venta con precio, foto, ficha y Revista 3D.',
            ],
            'property_rental' => [
                'label' => 'Inmueble en Arriendo',
                'icon' => 'vpn_key',
                'fa' => 'fa-key',
                'desc' => 'Destaca una propiedad en arriendo con canon mensual, atributos y Revista 3D.',
            ],
            'service' => [
                'label' => 'Servicio Específico',
                'icon' => 'business_center',
                'fa' => 'fa-briefcase',
                'desc' => 'Promociona un servicio (avalúos, administración, asesoría) con Brochure 3D.',
            ],
            'post' => [
                'label' => 'Noticia / Artículo',
                'icon' => 'description',
                'fa' => 'fa-newspaper-o',
                'desc' => 'Muestra una noticia o artículo del portal inmobiliario.',
            ],
            'survey' => [
                'label' => 'Encuesta Interactiva',
                'icon' => 'poll',
                'fa' => 'fa-check-square-o',
                'desc' => 'Invita a los visitantes a participar en una encuesta activa.',
            ],
            'catalog' => [
                'label' => 'Catálogo 3D (Flipbook)',
                'icon' => 'import_contacts',
                'fa' => 'fa-book',
                'desc' => 'Enlaza directamente a la revista 3D de Arriendos, Ventas o Servicios.',
            ],
            'glossary' => [
                'label' => '¿Sabías Qué? (Glosario)',
                'icon' => 'lightbulb_outline',
                'fa' => 'fa-lightbulb-o',
                'desc' => 'Muestra un término inmobiliario aleatorio del glosario con suscripción.',
            ],
            'custom' => [
                'label' => 'Evento / Anuncio Libre',
                'icon' => 'announcement',
                'fa' => 'fa-bullhorn',
                'desc' => 'Campaña personalizada, jornada de puertas abiertas, feria o promoción.',
            ],
        ];
    }

    public static function frequencyOptions(): array
    {
        return [
            'always' => 'Cada visita a la página inicial',
            'once_session' => 'Una vez por sesión del navegador',
            'once_day' => 'Una vez cada 24 horas (Recomendado)',
            'every_3_days' => 'Una vez cada 3 días',
            'once_week' => 'Una vez a la semana (7 días)',
            'once_ever' => 'Solo una vez por visitante',
        ];
    }

    public static function themeOptions(): array
    {
        return [
            'emerald' => ['label' => 'Verde Esmeralda Corporativo', 'swatch' => 'linear-gradient(135deg,#0f2d1d,#1b5e20)'],
            'midnight' => ['label' => 'Ejecutivo Oscuro & Dorado', 'swatch' => 'linear-gradient(135deg,#0b1320,#1e293b)'],
            'sapphire' => ['label' => 'Zafiro Inversión', 'swatch' => 'linear-gradient(135deg,#0c2d48,#1d4ed8)'],
            'gold' => ['label' => 'Dorado Premium / Avalúos', 'swatch' => 'linear-gradient(135deg,#1c1917,#a16207)'],
            'light' => ['label' => 'Editorial Claro Minimalista', 'swatch' => 'linear-gradient(135deg,#f8fafc,#e2e8f0)'],
        ];
    }

    public static function layoutOptions(): array
    {
        return [
            'split' => 'Editorial Dividido (Imagen izquierda + Contenido derecha)',
            'hero_top' => 'Banner Superior Amplio + Tarjeta de Contenido',
            'overlay' => 'Fondo Fotográfico Inmersivo con Cristal Elegante',
        ];
    }

    public static function catalogTargets(): array
    {
        return [
            'arriendos' => [
                'label' => 'Catálogo 3D de Inmuebles en Arriendo',
                'badge' => 'REVISTA INTERACTIVA 3D · ARRIENDOS',
                'desc' => 'Explora nuestra revista interactiva 3D con todos los inmuebles disponibles en arriendo, precios actualizados y acceso directo a WhatsApp.',
                'route' => 'frontoffice.catalogo.arriendos',
            ],
            'ventas' => [
                'label' => 'Catálogo 3D de Inmuebles en Venta',
                'badge' => 'REVISTA INTERACTIVA 3D · VENTAS',
                'desc' => 'Descubre casas, apartamentos, lotes y fincas en venta en formato revista interactiva 3D con avalúos certificados y asesoría integral.',
                'route' => 'frontoffice.catalogo.ventas',
            ],
            'servicios' => [
                'label' => 'Catálogo 3D de Servicios Inmobiliarios',
                'badge' => 'PORTAFOLIO 3D · SERVICIOS',
                'desc' => 'Conoce nuestro portafolio de avalúos certificados R.A.A. / A.N.A., administración de arriendos, corretaje y asesoría jurídica.',
                'route' => 'frontoffice.catalogo.servicios',
            ],
        ];
    }

    public static function ensureTable(): bool
    {
        try {
            if (!Schema::hasTable('popup_banners')) {
                Schema::create('popup_banners', function (Blueprint $table) {
                    $table->id();
                    $table->string('name', 180);
                    $table->string('badge', 80)->nullable();
                    $table->string('title', 200)->nullable();
                    $table->string('subtitle', 255)->nullable();
                    $table->text('description')->nullable();
                    $table->string('module_type', 40)->default('custom');
                    $table->unsignedBigInteger('target_id')->nullable();
                    $table->string('target_key', 100)->nullable();
                    $table->string('image', 255)->nullable();
                    $table->string('theme_style', 30)->default('emerald');
                    $table->string('layout_style', 30)->default('split');
                    $table->boolean('show_countdown')->default(false);
                    $table->string('primary_btn_text', 90)->nullable();
                    $table->string('primary_btn_url', 500)->nullable();
                    $table->string('secondary_btn_text', 90)->nullable();
                    $table->string('secondary_btn_url', 500)->nullable();
                    $table->boolean('show_flipbook_btn')->default(true);
                    $table->boolean('show_whatsapp_btn')->default(true);
                    $table->string('whatsapp_text', 255)->nullable();
                    $table->boolean('show_subscription_form')->default(false);
                    $table->boolean('show_dismiss_today')->default(true);
                    $table->string('frequency', 30)->default('once_day');
                    $table->unsignedSmallInteger('delay_seconds')->default(3);
                    $table->timestamp('starts_at')->nullable();
                    $table->timestamp('ends_at')->nullable();
                    $table->integer('priority')->default(10);
                    $table->string('active', 2)->default('Si');
                    $table->unsignedBigInteger('views_count')->default(0);
                    $table->unsignedBigInteger('clicks_count')->default(0);
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->timestamps();
                    $table->softDeletes();
                });
            }
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function isCurrentlyScheduled(): bool
    {
        if ($this->active !== 'Si') {
            return false;
        }
        $now = Carbon::now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }
        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }
        return true;
    }

    public function ctrPercent(): float
    {
        if (($this->views_count ?? 0) <= 0) {
            return 0.0;
        }
        return round(($this->clicks_count / $this->views_count) * 100, 1);
    }

    public static function activeForHomepage(): ?self
    {
        if (!self::ensureTable()) {
            return null;
        }

        try {
            $now = Carbon::now();
            return self::where('active', 'Si')
                ->where(function ($q) use ($now) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($q) use ($now) {
                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                })
                ->orderBy('priority', 'DESC')
                ->orderBy('updated_at', 'DESC')
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Resuelve los datos finales a renderizar en la ventana emergente
     * combinando la configuración del administrador con el registro enlazado.
     */
    public function resolvePayload($agency = null): array
    {
        $agencyName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
        $defaultImg = asset('properties/images/main_photo/image_default.png');
        $customImgUrl = !empty($this->image) ? asset('images/popups/' . $this->image) : null;

        $moduleMeta = self::moduleOptions()[$this->module_type] ?? self::moduleOptions()['custom'];

        $resolved = [
            'id' => $this->id,
            'version_key' => $this->id . '_' . ($this->updated_at ? $this->updated_at->timestamp : 1),
            'module_type' => $this->module_type,
            'module_label' => $moduleMeta['label'],
            'module_fa' => $moduleMeta['fa'],
            'badge' => trim((string) $this->badge),
            'title' => trim((string) $this->title),
            'subtitle' => trim((string) $this->subtitle),
            'description' => trim((string) $this->description),
            'image' => $customImgUrl ?: $defaultImg,
            'price_display' => null,
            'old_price_display' => null,
            'meta_pills' => [],
            'primary_btn_text' => trim((string) $this->primary_btn_text),
            'primary_btn_url' => trim((string) $this->primary_btn_url),
            'secondary_btn_text' => trim((string) $this->secondary_btn_text),
            'secondary_btn_url' => trim((string) $this->secondary_btn_url),
            'show_whatsapp_btn' => (bool) $this->show_whatsapp_btn,
            'whatsapp_url' => null,
            'show_subscription_form' => (bool) $this->show_subscription_form,
            'show_dismiss_today' => (bool) $this->show_dismiss_today,
            'show_countdown' => (bool) $this->show_countdown && $this->ends_at !== null,
            'ends_at_iso' => $this->ends_at ? $this->ends_at->toIso8601String() : null,
            'theme_style' => $this->theme_style ?: 'emerald',
            'layout_style' => $this->layout_style ?: 'split',
            'frequency' => $this->frequency ?: 'once_day',
            'delay_seconds' => max(0, min(30, (int) $this->delay_seconds)),
        ];

        $waDefaultMsg = 'Hola ' . $agencyName . ', vi el anuncio "' . ($resolved['title'] ?: $this->name) . '" en su página principal y deseo más información.';

        // 1. INMUEBLE EN VENTA O ARRIENDO
        if (in_array($this->module_type, ['property_sale', 'property_rental'], true) && $this->target_id) {
            try {
                $prop = Property::with(['status', 'category', 'city', 'state', 'neighborhood', 'neighborhoodByCode', 'currency', 'type_area', 'stratum'])
                    ->find($this->target_id);
                if ($prop) {
                    $isDual = method_exists($prop, 'isDualOperation') && $prop->isDualOperation();
                    $isSale = $this->module_type === 'property_sale' || (method_exists($prop, 'isSaleOperation') && $prop->isSaleOperation() && !$prop->isRentalOperation());
                    $sym = optional($prop->currency)->symbol ?: '$';
                    $areaSym = optional($prop->type_area)->symbol ?: 'm²';
                    $nb = method_exists($prop, 'resolvedNeighborhood') ? $prop->resolvedNeighborhood() : $prop->neighborhood;
                    $loc = implode(', ', array_filter([
                        optional($nb)->neighborhood_name,
                        optional($prop->city)->city_name,
                        optional($prop->state)->state_name,
                    ]));

                    $hasSale = is_numeric($prop->sale_price) && (float) $prop->sale_price > 0;
                    $hasRental = is_numeric($prop->rental_price) && (float) $prop->rental_price > 0;

                    if ($isDual && $hasSale && $hasRental) {
                        $resolved['price_display'] = 'Venta: ' . $sym . $prop->money_sale_price() . ' · Arriendo: ' . $sym . $prop->money_rental_price() . '/mes';
                    } elseif ($isSale && $hasSale) {
                        $resolved['price_display'] = $sym . $prop->money_sale_price();
                        if (is_numeric($prop->sale_price_old) && (float) $prop->sale_price_old > (float) $prop->sale_price) {
                            $resolved['old_price_display'] = $sym . $prop->money_sale_price_old();
                        }
                    } elseif ($hasRental) {
                        $resolved['price_display'] = $sym . $prop->money_rental_price() . '/mes';
                        if (is_numeric($prop->rental_price_old) && (float) $prop->rental_price_old > (float) $prop->rental_price) {
                            $resolved['old_price_display'] = $sym . $prop->money_rental_price_old() . '/mes';
                        }
                    } elseif ($hasSale) {
                        $resolved['price_display'] = $sym . $prop->money_sale_price();
                    }

                    if ($resolved['badge'] === '') {
                        if ($isDual) {
                            $resolved['badge'] = 'VENTA Y ARRIENDO';
                        } else {
                            $resolved['badge'] = $isSale ? 'DESTACADO EN VENTA' : 'DESTACADO EN ARRIENDO';
                        }
                        if (!empty($prop->code)) {
                            $resolved['badge'] .= ' · CÓD. ' . $prop->code;
                        }
                    }
                    if ($resolved['title'] === '') {
                        $resolved['title'] = $prop->title ?: ('Inmueble ' . $prop->code);
                    }
                    if ($resolved['subtitle'] === '' && $loc !== '') {
                        $resolved['subtitle'] = $loc;
                    }
                    if ($resolved['description'] === '') {
                        $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $prop->description))));
                        $resolved['description'] = Str::limit($plain, 210);
                    }
                    if (!$customImgUrl && !empty($prop->main_photo) && !empty($prop->code)) {
                        $resolved['image'] = url('properties/photos/' . $prop->code . '/main/' . $prop->main_photo);
                    }

                    if (($prop->total_area ?? 0) > 0) {
                        $resolved['meta_pills'][] = ['icon' => 'fa-arrows-alt', 'text' => $prop->total_area . ' ' . $areaSym];
                    }
                    if (($prop->bedrooms ?? 0) > 0) {
                        $resolved['meta_pills'][] = ['icon' => 'fa-bed', 'text' => $prop->bedrooms . ' Alcobas'];
                    }
                    if (($prop->bathrooms ?? 0) > 0) {
                        $resolved['meta_pills'][] = ['icon' => 'fa-tint', 'text' => $prop->bathrooms . ' Baños'];
                    }
                    if (($prop->garages ?? 0) > 0) {
                        $resolved['meta_pills'][] = ['icon' => 'fa-car', 'text' => $prop->garages . ' Garajes'];
                    }
                    if (optional($prop->stratum)->name) {
                        $resolved['meta_pills'][] = ['icon' => 'fa-signal', 'text' => 'Estrato ' . $prop->stratum->name];
                    }

                    $webUrl = url('detalle-de-inmueble', $prop);
                    if ($resolved['primary_btn_url'] === '') {
                        $resolved['primary_btn_url'] = $webUrl;
                    }
                    if ($resolved['primary_btn_text'] === '') {
                        $resolved['primary_btn_text'] = 'Ver Ficha del Inmueble';
                    }
                    if ($this->show_flipbook_btn && $resolved['secondary_btn_url'] === '') {
                        $resolved['secondary_btn_url'] = route('frontoffice.catalogo.inmueble', $prop->slug ?: $prop->id) . '#page/1';
                        $resolved['secondary_btn_text'] = $resolved['secondary_btn_text'] ?: 'Ver Revista 3D';
                    }

                    $waDefaultMsg = 'Hola ' . $agencyName . ', vi el inmueble destacado código ' . ($prop->code ?: ('#' . $prop->id)) . ' (' . $resolved['title'] . ') en el anuncio inicial. Enlace: ' . $webUrl;
                }
            } catch (\Throwable $e) {}
        }

        // 2. SERVICIO ESPECÍFICO
        elseif ($this->module_type === 'service' && $this->target_id) {
            try {
                $srv = Service::with(['type_service', 'type_period'])->find($this->target_id);
                if ($srv) {
                    $typeName = optional($srv->type_service)->name ?: 'Servicio Especializado';
                    $rawPrice = method_exists($srv, 'getRawOriginal') ? $srv->getRawOriginal('sale_price') : ($srv->getAttributes()['sale_price'] ?? null);
                    if ($rawPrice !== null && $rawPrice !== '' && is_numeric($rawPrice) && (float) $rawPrice > 0) {
                        $resolved['price_display'] = '$' . number_format((float) $rawPrice, 0, ',', '.');
                    }
                    if ($resolved['badge'] === '') {
                        $resolved['badge'] = strtoupper($typeName);
                    }
                    if ($resolved['title'] === '') {
                        $resolved['title'] = $srv->name;
                    }
                    if ($resolved['subtitle'] === '') {
                        $resolved['subtitle'] = 'Respaldo técnico, jurídico y comercial · ' . $agencyName;
                    }
                    if ($resolved['description'] === '') {
                        $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $srv->description))));
                        $resolved['description'] = Str::limit($plain, 220);
                    }
                    if (!$customImgUrl && !empty($srv->image)) {
                        $resolved['image'] = asset('images/services/image/' . $srv->image);
                    }
                    $resolved['meta_pills'][] = ['icon' => 'fa-briefcase', 'text' => $typeName];
                    $resolved['meta_pills'][] = ['icon' => 'fa-certificate', 'text' => 'R.A.A. / A.N.A.'];

                    $webUrl = url('detalle-de-servicio', $srv);
                    if ($resolved['primary_btn_url'] === '') {
                        $resolved['primary_btn_url'] = $webUrl;
                    }
                    if ($resolved['primary_btn_text'] === '') {
                        $resolved['primary_btn_text'] = 'Conocer Servicio';
                    }
                    if ($this->show_flipbook_btn && $resolved['secondary_btn_url'] === '') {
                        $resolved['secondary_btn_url'] = route('frontoffice.catalogo.servicio', $srv->slug ?: $srv->id) . '#page/1';
                        $resolved['secondary_btn_text'] = $resolved['secondary_btn_text'] ?: 'Ver Brochure 3D';
                    }

                    $waDefaultMsg = 'Hola ' . $agencyName . ', vi el servicio destacado "' . $srv->name . '" en el anuncio inicial y deseo solicitar cotización. Enlace: ' . $webUrl;
                }
            } catch (\Throwable $e) {}
        }

        // 3. NOTICIA / ARTÍCULO
        elseif ($this->module_type === 'post' && $this->target_id) {
            try {
                $post = Post::with('category_post')->find($this->target_id);
                if ($post) {
                    $catName = optional($post->category_post)->name ?: 'Actualidad Inmobiliaria';
                    if ($resolved['badge'] === '') {
                        $resolved['badge'] = 'NOTICIA · ' . strtoupper($catName);
                    }
                    if ($resolved['title'] === '') {
                        $resolved['title'] = $post->title ?? $post->name ?? 'Noticia Inmobiliaria';
                    }
                    if ($resolved['subtitle'] === '' && $post->created_at) {
                        $resolved['subtitle'] = $post->subtitle ?: ('Publicado el ' . $post->created_at->format('d/m/Y'));
                    }
                    if ($resolved['description'] === '') {
                        $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) ($post->extract ?: $post->description)))));
                        $resolved['description'] = Str::limit($plain, 220);
                    }
                    if (!$customImgUrl && !empty($post->image)) {
                        $resolved['image'] = asset('posts/images/' . $post->id . '/main/' . $post->image);
                    }
                    $resolved['meta_pills'][] = ['icon' => 'fa-newspaper-o', 'text' => $catName];

                    $webUrl = url('detalle-de-noticia', $post);
                    if ($resolved['primary_btn_url'] === '') {
                        $resolved['primary_btn_url'] = $webUrl;
                    }
                    if ($resolved['primary_btn_text'] === '') {
                        $resolved['primary_btn_text'] = 'Leer Noticia Completa';
                    }
                    $waDefaultMsg = 'Hola ' . $agencyName . ', leí sobre la noticia "' . $resolved['title'] . '" (' . $webUrl . ') y quisiera asesoría.';
                }
            } catch (\Throwable $e) {}
        }

        // 4. ENCUESTA INTERACTIVA
        elseif ($this->module_type === 'survey' && $this->target_id) {
            try {
                $survey = Survey::withCount('questions')->find($this->target_id);
                if ($survey) {
                    if ($resolved['badge'] === '') {
                        $resolved['badge'] = 'TU OPINIÓN CUENTA · ENCUESTA';
                    }
                    if ($resolved['title'] === '') {
                        $resolved['title'] = $survey->name;
                    }
                    if ($resolved['subtitle'] === '') {
                        $resolved['subtitle'] = 'Participa en menos de 2 minutos y ayúdanos a mejorar.';
                    }
                    if ($resolved['description'] === '') {
                        $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $survey->description))));
                        $resolved['description'] = Str::limit($plain, 220);
                    }
                    $resolved['meta_pills'][] = ['icon' => 'fa-list-ul', 'text' => ($survey->questions_count ?? 0) . ' Preguntas'];
                    $resolved['meta_pills'][] = ['icon' => 'fa-clock-o', 'text' => '~2 min'];

                    $webUrl = url('encuestas/' . $survey->slug);
                    if ($resolved['primary_btn_url'] === '') {
                        $resolved['primary_btn_url'] = $webUrl;
                    }
                    if ($resolved['primary_btn_text'] === '') {
                        $resolved['primary_btn_text'] = 'Participar en la Encuesta';
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 5. CATÁLOGO 3D (FLIPBOOK)
        elseif ($this->module_type === 'catalog') {
            $targets = self::catalogTargets();
            $key = isset($targets[$this->target_key]) ? $this->target_key : 'arriendos';
            $catInfo = $targets[$key];
            if ($resolved['badge'] === '') {
                $resolved['badge'] = $catInfo['badge'];
            }
            if ($resolved['title'] === '') {
                $resolved['title'] = $catInfo['label'];
            }
            if ($resolved['description'] === '') {
                $resolved['description'] = $catInfo['desc'];
            }
            $resolved['meta_pills'][] = ['icon' => 'fa-book', 'text' => 'Revista Interactiva 3D'];
            $resolved['meta_pills'][] = ['icon' => 'fa-mobile', 'text' => 'Móvil y Escritorio'];

            if ($resolved['primary_btn_url'] === '') {
                $resolved['primary_btn_url'] = route($catInfo['route']) . '#page/1';
            }
            if ($resolved['primary_btn_text'] === '') {
                $resolved['primary_btn_text'] = 'Abrir Revista 3D';
            }
        }

        // 6. GLOSARIO ("¿SABÍAS QUÉ?")
        elseif ($this->module_type === 'glossary') {
            try {
                $term = Glossary::where('active', 'Si')->inRandomOrder()->first();
                if ($term) {
                    if ($resolved['badge'] === '') {
                        $resolved['badge'] = 'GLOSARIO INMOBILIARIO · ¿SABÍAS QUÉ?';
                    }
                    if ($resolved['title'] === '') {
                        $resolved['title'] = '¿Sabías qué es ' . $term->name . '?';
                    }
                    if ($resolved['description'] === '') {
                        $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $term->description))));
                        $resolved['description'] = Str::limit($plain, 250);
                    }
                    if ($resolved['primary_btn_url'] === '') {
                        $resolved['primary_btn_url'] = route('frontoffice.glosario.index') . '#' . $term->slug;
                    }
                    if ($resolved['primary_btn_text'] === '') {
                        $resolved['primary_btn_text'] = 'Explorar Glosario Completo';
                    }
                }
            } catch (\Throwable $e) {}
        }

        // Defaults seguros si algún campo sigue vacío
        if ($resolved['badge'] === '') {
            $resolved['badge'] = 'ANUNCIO DESTACADO · ' . strtoupper($agencyName);
        }
        if ($resolved['title'] === '') {
            $resolved['title'] = $this->name;
        }
        if ($resolved['primary_btn_url'] !== '' && $resolved['primary_btn_text'] === '') {
            $resolved['primary_btn_text'] = 'Ver Más Información';
        }
        if ($resolved['secondary_btn_url'] !== '' && $resolved['secondary_btn_text'] === '') {
            $resolved['secondary_btn_text'] = 'Explorar';
        }

        $waMessage = trim((string) $this->whatsapp_text) !== '' ? trim((string) $this->whatsapp_text) : $waDefaultMsg;
        $resolved['whatsapp_url'] = 'https://wa.me/573203052255?text=' . rawurlencode($waMessage);

        return $resolved;
    }
}
