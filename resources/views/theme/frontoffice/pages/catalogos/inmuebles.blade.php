@extends('theme.frontoffice.layouts.flipbook-studio')

@php
    $isSale = ($mode ?? 'rental') === 'sale';
    $accent = $isSale ? 'sapphire' : 'emerald';
    $coverToneClass = $isSale ? 'fb-cover-sapphire' : '';
    $agencyName = optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi ?? null)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
    $defaultImg = asset('properties/images/main_photo/image_default.png');

    $propMainPhoto = function ($p) use ($defaultImg) {
        if (!empty($p->main_photo) && !empty($p->code)) {
            return url('properties/photos/' . $p->code . '/main/' . $p->main_photo);
        }
        return $defaultImg;
    };

    $propTitle = function ($p) {
        return trim((string) ($p->title ?: ($p->subtitle ?: ('Inmueble ' . ($p->code ?: ('#' . $p->id))))));
    };

    $propLocation = function ($p) {
        $nbObj = method_exists($p, 'resolvedNeighborhood') ? $p->resolvedNeighborhood() : $p->neighborhood;
        $parts = array_filter([
            optional($nbObj)->neighborhood_name,
            optional($p->city)->city_name,
            optional($p->state)->state_name,
        ]);
        return !empty($parts) ? implode(', ', $parts) : 'Ibagué, Tolima';
    };

    $propPriceData = function ($p) use ($isSale) {
        $sym = optional($p->currency)->symbol ?: '$';
        $main = 'Consultar precio';
        $old = null;
        $rebajado = false;
        if ($isSale) {
            if (is_numeric($p->sale_price) && (float) $p->sale_price > 0) {
                $main = $sym . $p->money_sale_price();
                if (is_numeric($p->sale_price_old) && (float) $p->sale_price_old > (float) $p->sale_price) {
                    $old = $sym . $p->money_sale_price_old();
                    $rebajado = true;
                }
            } elseif (is_numeric($p->rental_price) && (float) $p->rental_price > 0) {
                $main = $sym . $p->money_rental_price() . '/mes';
            }
        } else {
            if (is_numeric($p->rental_price) && (float) $p->rental_price > 0) {
                $main = $sym . $p->money_rental_price() . '/mes';
                if (is_numeric($p->rental_price_old) && (float) $p->rental_price_old > (float) $p->rental_price) {
                    $old = $sym . $p->money_rental_price_old();
                    $rebajado = true;
                }
            } elseif (is_numeric($p->sale_price) && (float) $p->sale_price > 0) {
                $main = $sym . $p->money_sale_price();
            }
        }
        $dualNote = null;
        if (method_exists($p, 'isDualOperation') && $p->isDualOperation()) {
            if ($isSale && is_numeric($p->rental_price) && (float) $p->rental_price > 0) {
                $dualNote = 'También Arriendo: ' . $sym . $p->money_rental_price() . '/mes';
            } elseif (!$isSale && is_numeric($p->sale_price) && (float) $p->sale_price > 0) {
                $dualNote = 'También Venta: ' . $sym . $p->money_sale_price();
            }
        }
        return ['main' => $main, 'old' => $old, 'rebajado' => $rebajado, 'sym' => $sym, 'dualNote' => $dualNote, 'isDual' => method_exists($p, 'isDualOperation') && $p->isDualOperation()];
    };

    $totalProps = $properties->count();
    $citiesCount = $properties->map(function ($p) {
        return optional($p->city)->city_name;
    })->filter()->unique()->count();
    $categoriesCount = $properties->map(function ($p) {
        return optional($p->category)->name;
    })->filter()->unique()->count();

    $collage = [];
    foreach ($properties->take(3) as $p) {
        $collage[] = $propMainPhoto($p);
    }
    while (count($collage) < 3) {
        $collage[] = $defaultImg;
    }

    $ogCover = $properties->first() ? $propMainPhoto($properties->first()) : $agencyLogo;

    // Distribución paginada equilibrada
    $tocPerPage = 10;
    $tocChunks = $totalProps > 0 ? $properties->values()->chunk($tocPerPage) : collect();
    $propsPerPage = $totalProps <= 12 ? 1 : 2;
    $propChunks = $totalProps > 0 ? $properties->values()->chunk($propsPerPage) : collect();

    $firstPropPage = 2 + $tocChunks->count();
    $contentPagesCount = max(1, $propChunks->count());
    $pagesBeforeBack = 1 + $tocChunks->count() + $contentPagesCount;
    // Garantizar número total par de páginas para StPageFlip con showCover=true
    $needInstitutionalPage = (($pagesBeforeBack + 1) % 2) !== 0;
    $totalCatalogPages = $pagesBeforeBack + ($needInstitutionalPage ? 1 : 0) + 1;

    $meses = [1=>'Ene',2=>'Feb',3=>'Mar',4=>'Abr',5=>'May',6=>'Jun',7=>'Jul',8=>'Ago',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dic'];
    $edicionLabel = ($meses[(int) date('n')] ?? date('M')) . ' ' . date('Y');
    $waNumber = '573203052255';
    $waCatalogMsg = 'Hola ' . $agencyName . ', estoy viendo el ' . $catalogTitle . ' 3D (' . $catalogUrl . ') y deseo asesoría personalizada.';
    $pageCounter = 1;
@endphp

@section('fb_title', $catalogTitle . ' | Revista 3D — ' . $agencyName)
@section('fb_topbar_title', $catalogShortTitle . ' · Revista 3D')
@section('fb_subtitle', $totalProps . ' inmuebles disponibles · Actualizado ' . $edicionLabel)
@section('fb_meta_desc', $catalogLead)
@section('fb_og_image', $ogCover)
@section('fb_share_url', $catalogUrl)
@section('fb_share_text', 'Mira nuestro ' . $catalogTitle . ' en formato revista interactiva 3D: ')
@section('fb_primary_url', $webListUrl)
@section('fb_primary_label', $webListLabel)
@section('fb_primary_icon', 'fa-building-o')
@section('fb_accent', $accent)

@section('fb_extra_styles')
<style>
    .fb-inst-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin: 8px 0; }
    .fb-inst-card {
        background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 11px;
    }
    .fb-inst-card h4 {
        margin: 0 0 4px; font-size: 11.5px; font-weight: 800; color: #1b5e20;
        display: flex; align-items: center; gap: 6px;
    }
    .fb-inst-card p { margin: 0; font-size: 10.3px; color: #475569; line-height: 1.45; }
    .fb-empty-box {
        flex: 1 1 auto; display: flex; flex-direction: column; align-items: center;
        justify-content: center; text-align: center; padding: 28px 18px;
        background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px;
    }
    .fb-empty-box i { font-size: 36px; color: #1b5e20; margin-bottom: 10px; }
    .fb-empty-box h3 { margin: 0 0 6px; font-size: 16px; font-weight: 800; color: #0f172a; }
    .fb-empty-box p { margin: 0 0 14px; font-size: 11.5px; color: #475569; max-width: 340px; line-height: 1.5; }
    .fb-prop-old-price {
        display: inline-block; margin-left: 5px; font-size: 10px; font-weight: 600;
        text-decoration: line-through; opacity: 0.82;
    }
</style>
@endsection

@section('fb_pages')
    {{-- ==================== PÁGINA 1: PORTADA DURA ==================== --}}
    <div class="fb-page fb-cover-front {{ $coverToneClass }}" data-density="hard" data-page-title="Portada · {{ $catalogShortTitle }}">
        <div class="fb-cover-inner">
            <div class="fb-cover-top">
                <div class="fb-cover-logo-box">
                    <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                </div>
                <span class="fb-cover-edition">EDICIÓN {{ strtoupper($edicionLabel) }}</span>
            </div>

            <div class="fb-cover-hero">
                <span class="fb-cover-badge"><i class="fa fa-book"></i> {{ $catalogBadge }}</span>
                <h1>{{ $catalogTitle }}</h1>
                <p class="fb-cover-lead">{{ $catalogLead }}</p>
            </div>

            <div class="fb-cover-collage">
                <img src="{{ $collage[0] }}" alt="{{ $catalogTitle }}" class="fb-cover-photo"
                    onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                <div class="fb-cover-collage-right">
                    <img src="{{ $collage[1] }}" alt="Inmueble destacado 2" class="fb-cover-photo"
                        onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                    <img src="{{ $collage[2] }}" alt="Inmueble destacado 3" class="fb-cover-photo"
                        onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                </div>
            </div>

            <div class="fb-cover-highlights">
                <div class="fb-cover-hl">
                    <strong>{{ $totalProps }}</strong>
                    <span>{{ $isSale ? 'En Venta' : 'En Arriendo' }}</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>{{ max(1, $citiesCount) }}</strong>
                    <span>{{ $citiesCount === 1 ? 'Ciudad' : 'Ciudades' }}</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>{{ $totalCatalogPages }}</strong>
                    <span>Páginas 3D</span>
                </div>
            </div>

            <div class="fb-cover-footer">
                <span class="fb-cover-url">consultamisinmuebles.com</span>
                <span class="fb-cover-cue">Pasa la página <i class="fa fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINAS DE ÍNDICE INTERACTIVO ==================== --}}
    @foreach($tocChunks as $tIdx => $tocItems)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Índice ({{ $tIdx + 1 }}/{{ $tocChunks->count() }})">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-p-kicker">ÍNDICE INTERACTIVO {{ $tocChunks->count() > 1 ? '(' . ($tIdx + 1) . '/' . $tocChunks->count() . ')' : '' }}</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <h2 class="fb-p-title">{{ $isSale ? 'Propiedades en Venta' : 'Propiedades en Arriendo' }}</h2>
                <p class="fb-p-intro">Pulsa cualquier inmueble para saltar directamente a su página en esta revista, o abre su brochure 3D individual.</p>

                <div class="fb-toc-list">
                    @foreach($tocItems as $globalIdx => $prop)
                        @php
                            $targetPage = $firstPropPage + (int) floor($globalIdx / $propsPerPage);
                            $pInfo = $propPriceData($prop);
                            $locShort = $propLocation($prop);
                        @endphp
                        <button type="button" class="fb-toc-row" data-goto-page="{{ $targetPage }}">
                            <span style="min-width:0;overflow:hidden;">
                                <span style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $prop->code ? '[' . $prop->code . '] ' : '' }}{{ \Illuminate\Support\Str::limit($propTitle($prop), 46) }}
                                </span>
                                <span class="toc-sub">
                                    {{ \Illuminate\Support\Str::limit($locShort, 36) }} · {{ $pInfo['main'] }}
                                </span>
                            </span>
                            <b>Pág. {{ $targetPage }}</b>
                        </button>
                    @endforeach
                </div>

                @if($loop->last)
                    <div class="fb-callout fb-callout-green">
                        <div class="fb-callout-title"><i class="fa fa-hand-pointer-o"></i> Navegación rápida</div>
                        Cada tarjeta incluye botón a su <strong>Revista 3D individual</strong> con todas las fotos, planos, atributos y condiciones comerciales.
                    </div>
                @endif

                <div class="fb-p-foot">
                    <span>{{ $catalogShortTitle }} · {{ $edicionLabel }}</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @endforeach

    {{-- ==================== PÁGINAS DE INMUEBLES ==================== --}}
    @if($propChunks->isEmpty())
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Disponibilidad actual">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-p-kicker">{{ $catalogBadge }}</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <div class="fb-empty-box">
                    <i class="fa fa-home"></i>
                    <h3>Estamos actualizando nuestra oferta</h3>
                    <p>En este momento no hay inmuebles activos publicados en esta categoría. Escríbenos por WhatsApp y te enviamos opciones personalizadas hoy mismo.</p>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waCatalogMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn wa" data-no-flip>
                        <i class="fa fa-whatsapp"></i> Consultar por WhatsApp (+57 320 305 2255)
                    </a>
                </div>
                <div class="fb-p-foot">
                    <span>{{ $catalogShortTitle }}</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @else
        @foreach($propChunks as $cIdx => $chunk)
            @php
                $pageCounter++;
                $isSolo = ($propsPerPage === 1);
                $firstInChunk = $chunk->first();
                $pageLabel = $isSolo
                    ? (($firstInChunk->code ? $firstInChunk->code . ' · ' : '') . \Illuminate\Support\Str::limit($propTitle($firstInChunk), 34))
                    : ('Inmuebles ' . ($cIdx * $propsPerPage + 1) . '–' . ($cIdx * $propsPerPage + $chunk->count()));
            @endphp
            <div class="fb-page" data-page-title="{{ $pageLabel }}">
                <div class="fb-page-inner">
                    <div class="fb-p-head">
                        <span class="fb-sec-tag">{{ $isSale ? 'VENTA' : 'ARRIENDO' }}</span>
                        <span class="fb-p-brand">Catálogo Oficial · {{ $agencyName }}</span>
                    </div>

                    <div class="fb-prop-stack">
                        @foreach($chunk as $prop)
                            @php
                                $pTitleText = $propTitle($prop);
                                $photoUrl = $propMainPhoto($prop);
                                $locText = $propLocation($prop);
                                $pInfo = $propPriceData($prop);
                                $brochureLink = route('frontoffice.catalogo.inmueble', $prop->slug ?: $prop->id) . '#page/1';
                                $webLink = url('detalle-de-inmueble', $prop);
                                $areaUnit = optional($prop->type_area)->symbol ?: 'm²';
                                $excerpt = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $prop->description))));
                                $propAgents = method_exists($prop, 'resolvedAgents')
                                    ? $prop->resolvedAgents()
                                    : collect([$prop->agent])->filter();
                                $waPropMsg = 'Hola ' . $agencyName . ', vi en el ' . $catalogShortTitle . ' 3D el inmueble código ' . ($prop->code ?: ('#' . $prop->id)) . ' (' . $pTitleText . '). Enlace: ' . $webLink . ' — Quisiera agendar visita o recibir más información.';
                            @endphp
                            <article class="fb-prop-card {{ $isSolo ? 'is-solo' : '' }}">
                                <div class="fb-prop-media">
                                    <img src="{{ $photoUrl }}" alt="{{ $pTitleText }}" loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                                    @if(!empty($prop->code))
                                        <span class="fb-prop-code">Cód. {{ $prop->code }}</span>
                                    @endif
                                    @if($pInfo['rebajado'])
                                        <span class="fb-prop-ribbon"><i class="fa fa-tag"></i> REBAJADO</span>
                                    @elseif(!empty($pInfo['isDual']))
                                        <span class="fb-prop-ribbon" style="background:linear-gradient(135deg,#0369a1,#15803d);"><i class="fa fa-exchange"></i> VENTA Y ARRIENDO</span>
                                    @elseif(($prop->featured ?? '') === 'Si')
                                        <span class="fb-prop-ribbon" style="background:#ca8a04;"><i class="fa fa-star"></i> DESTACADO</span>
                                    @endif
                                    <span class="fb-prop-price">
                                        {{ $pInfo['main'] }}
                                        @if($pInfo['old'])
                                            <span class="fb-prop-old-price">{{ $pInfo['old'] }}</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="fb-prop-body">
                                    <h3 class="fb-prop-title">{{ \Illuminate\Support\Str::limit($pTitleText, $isSolo ? 90 : 62) }}</h3>
                                    <div class="fb-prop-loc">
                                        <i class="fa fa-map-marker"></i>
                                        <span>{{ $locText }}</span>
                                        @if(optional($prop->category)->name)
                                            <span>· <strong>{{ $prop->category->name }}</strong></span>
                                        @endif
                                    </div>

                                    <div class="fb-prop-specs">
                                        @if(($prop->total_area ?? 0) > 0)
                                            <span><i class="fa fa-arrows-alt"></i> {{ $prop->total_area }} {{ $areaUnit }}</span>
                                        @endif
                                        @if(($prop->bedrooms ?? 0) > 0)
                                            <span><i class="fa fa-bed"></i> {{ $prop->bedrooms }} Alc.</span>
                                        @endif
                                        @if(($prop->bathrooms ?? 0) > 0)
                                            <span><i class="fa fa-tint"></i> {{ $prop->bathrooms }} Bañ.</span>
                                        @endif
                                        @if(($prop->garages ?? 0) > 0)
                                            <span><i class="fa fa-car"></i> {{ $prop->garages }} Gar.</span>
                                        @endif
                                        @if(optional($prop->stratum)->name)
                                            <span><i class="fa fa-signal"></i> Est. {{ $prop->stratum->name }}</span>
                                        @endif
                                        @if(is_numeric($prop->administration_price) && (float) $prop->administration_price > 0)
                                            <span><i class="fa fa-building"></i> Admon {{ $pInfo['sym'] }}{{ $prop->money_administration_price() }}</span>
                                        @endif
                                        @if(!empty($pInfo['dualNote']))
                                            <span style="background:#e0f2fe;color:#0369a1;border-color:#bae6fd;"><i class="fa fa-exchange"></i> {{ $pInfo['dualNote'] }}</span>
                                        @endif
                                    </div>

                                    @if($excerpt !== '')
                                        <p class="fb-prop-excerpt">{{ \Illuminate\Support\Str::limit($excerpt, $isSolo ? 240 : 105) }}</p>
                                    @endif

                                    @if($propAgents->isNotEmpty())
                                        <div style="font-size:10px;color:#14532d;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:6px;padding:3px 7px;margin-bottom:6px;line-height:1.35;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                            <i class="fa fa-user-circle" style="color:#15803d;"></i>
                                            <strong>{{ $propAgents->count() > 1 ? 'Agentes (' . $propAgents->count() . '):' : 'Agente:' }}</strong>
                                            @foreach($propAgents as $agIdx => $pAg)
                                                @php $pAgKey = $pAg->slug ?: $pAg->id; @endphp
                                                @if($pAgKey)
                                                    <a href="{{ url('detalle-de-agente', $pAgKey) }}" target="_blank" rel="noopener noreferrer" style="color:#14532d;font-weight:700;text-decoration:underline;" data-no-flip>{{ $pAg->fullname }}</a>@if($agIdx < $propAgents->count() - 1)<span> · </span>@endif
                                                @else
                                                    <span>{{ $pAg->fullname }}</span>@if($agIdx < $propAgents->count() - 1)<span> · </span>@endif
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="fb-prop-btns">
                                        <a href="{{ $brochureLink }}" class="fb-mini-btn primary" data-no-flip>
                                            <i class="fa fa-book"></i> Revista 3D
                                        </a>
                                        <a href="{{ $webLink }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn outline" data-no-flip>
                                            <i class="fa fa-external-link"></i> Ver Ficha
                                        </a>
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waPropMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn wa" data-no-flip>
                                            <i class="fa fa-whatsapp"></i> WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="fb-p-foot">
                        <span>{{ $catalogShortTitle }}</span>
                        <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- ==================== PÁGINA INSTITUCIONAL DE PARIDAD (SI ES NECESARIA) ==================== --}}
    @if($needInstitutionalPage)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Respaldo y Garantías">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-p-kicker">RESPALDO INSTITUCIONAL</span>
                    <span class="fb-p-brand">{{ $agencyName }}</span>
                </div>
                <h2 class="fb-p-title">¿Por qué {{ $isSale ? 'comprar' : 'arrendar' }} con nosotros?</h2>
                <p class="fb-p-intro">Acompañamiento integral en cada etapa del proceso inmobiliario con respaldo técnico, jurídico y comercial en Ibagué y el Tolima.</p>

                <div class="fb-inst-grid">
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-shield"></i> Inmuebles Verificados</h4>
                        <p>Validamos tradición, documentación, estado físico y condiciones reales antes de publicar cada propiedad.</p>
                    </div>
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-certificate"></i> Avalúos Certificados</h4>
                        <p>Técnicos avaluadores inscritos en el R.A.A. / A.N.A. para garantizar precios justos de mercado.</p>
                    </div>
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-file-text-o"></i> Seguridad Jurídica</h4>
                        <p>Contratos claros, estudio de documentación, inventario fotográfico y asesoría notarial.</p>
                    </div>
                    <div class="fb-inst-card">
                        <h4><i class="fa fa-headphones"></i> Atención Directa</h4>
                        <p>Visitas guiadas por agentes especializados y respuesta oportuna vía WhatsApp corporativo.</p>
                    </div>
                </div>

                <div class="fb-callout fb-callout-green">
                    <div class="fb-callout-title"><i class="fa fa-compass"></i> Explora también otros catálogos 3D</div>
                    Consulta nuestra oferta complementaria en
                    <a href="{{ $otherCatalogUrl }}#page/1" style="color:#15803d;font-weight:800;" data-no-flip>{{ $otherCatalogLabel }}</a>
                    y el
                    <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" style="color:#15803d;font-weight:800;" data-no-flip>Catálogo 3D de Servicios</a>.
                </div>

                <div class="fb-callout fb-callout-amber">
                    <div class="fb-callout-title"><i class="fa fa-building-o"></i> ¿Tienes un inmueble para consignar?</div>
                    Publicamos tu propiedad con fotografías profesionales, revista 3D interactiva, difusión digital y gestión comercial completa.
                </div>

                <div class="fb-p-foot">
                    <span>{{ $agencyName }} · NIT 901575056-8</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalCatalogPages }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== CONTRAPORTADA DURA ==================== --}}
    @php $pageCounter++; @endphp
    <div class="fb-page fb-cover-back {{ $coverToneClass }}" data-density="hard" data-page-title="Contraportada y Contacto">
        <div class="fb-back-inner">
            <div class="fb-cover-logo-box">
                <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                    onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
            </div>

            <div>
                <span class="fb-cover-badge"><i class="fa fa-check-circle"></i> TU NUEVO COMIENZO EMPIEZA HOY</span>
                <h2 style="margin:6px 0;font-size:20px;font-weight:900;color:#fff;">¿Te interesó algún inmueble?</h2>
                <p style="margin:0;font-size:11.5px;color:rgba(255,255,255,0.86);line-height:1.5;max-width:340px;">
                    Agenda una visita presencial o virtual con nuestros asesores inmobiliarios. Indícanos el código del inmueble y te atendemos de inmediato.
                </p>
            </div>

            @if(!empty($qrSvg))
                <div class="fb-qr-box">
                    {!! $qrSvg !!}
                    <span>ESCANEA ESTE CATÁLOGO 3D</span>
                </div>
            @endif

            <div class="fb-back-actions">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waCatalogMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-back-btn wa" data-no-flip>
                    <i class="fa fa-whatsapp"></i> Chatear por WhatsApp (+57 320 305 2255)
                </a>
                <a href="{{ $webListUrl }}" class="fb-back-btn primary" data-no-flip>
                    <i class="fa fa-search"></i> {{ $webListLabel }} con Filtros
                </a>
                <a href="{{ $otherCatalogUrl }}#page/1" class="fb-back-btn outline" data-no-flip>
                    <i class="fa fa-book"></i> Ir al {{ $otherCatalogLabel }}
                </a>
                <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" class="fb-back-btn outline" data-no-flip>
                    <i class="fa fa-briefcase"></i> Catálogo 3D de Servicios
                </a>
            </div>

            <button type="button" class="fb-back-replay" data-goto-page="1">
                <i class="fa fa-undo"></i> Volver a la portada
            </button>

            <div class="fb-back-meta">
                <strong>{{ $agencyName }}</strong> · NIT: 901575056-8<br>
                Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola · Ibagué, Tolima<br>
                info@consultamisinmuebles.com · www.consultamisinmuebles.com
            </div>
        </div>
    </div>
@endsection
