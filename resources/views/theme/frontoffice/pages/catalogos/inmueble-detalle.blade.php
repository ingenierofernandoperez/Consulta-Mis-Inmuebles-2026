@extends('theme.frontoffice.layouts.flipbook-studio')

@php
    $agencyName = optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi ?? null)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
    $defaultImg = asset('properties/images/main_photo/image_default.png');

    $statusName = optional($inmueble->status)->name ?? '';
    $categoryName = optional($inmueble->category)->name ?? '';
    $conditionName = optional($inmueble->condition)->name ?? '';
    $zoneName = optional($inmueble->zone)->name ?? '';
    $stratumName = optional($inmueble->stratum)->name ?? '';
    $countryName = optional($inmueble->country)->country_name ?? '';
    $stateName = optional($inmueble->state)->state_name ?? '';
    $cityName = optional($inmueble->city)->city_name ?? '';
    $neighborhoodObj = method_exists($inmueble, 'resolvedNeighborhood') ? $inmueble->resolvedNeighborhood() : $inmueble->neighborhood;
    $neighborhoodName = optional($neighborhoodObj)->neighborhood_name ?? '';
    $complexName = optional($inmueble->complex)->complex_name ?? '';
    $typeComplexName = optional($inmueble->type_complex)->name ?? '';
    $currencySymbol = optional($inmueble->currency)->symbol ?: '$';
    $currencyIso = optional($inmueble->currency)->iso ?: 'COP';
    $areaSymbol = optional($inmueble->type_area)->symbol ?: 'm²';

    $opMode = method_exists($inmueble, 'operationMode') ? $inmueble->operationMode() : 'other';
    $isDual = method_exists($inmueble, 'isDualOperation') && $inmueble->isDualOperation();
    $isSale = method_exists($inmueble, 'isSaleOperation') ? $inmueble->isSaleOperation() : (((int) ($inmueble->status_id ?? 0) === 2) || (stripos($statusName, 'venta') !== false));
    $isRental = method_exists($inmueble, 'isRentalOperation') ? $inmueble->isRentalOperation() : ((int) ($inmueble->status_id ?? 0) === 1);
    $accent = ($isSale && !$isRental) ? 'sapphire' : 'emerald';
    $coverToneClass = ($isSale && !$isRental) ? 'fb-cover-sapphire' : '';

    $propTitle = trim((string) ($inmueble->title ?: ($inmueble->subtitle ?: ('Inmueble ' . ($inmueble->code ?: ('#' . $inmueble->id))))));
    $locationParts = array_filter([$neighborhoodName, $cityName, $stateName, $countryName]);
    $locationSummary = !empty($locationParts) ? implode(', ', $locationParts) : 'Ibagué, Tolima';

    $mainPhotoUrl = (!empty($inmueble->main_photo) && !empty($inmueble->code))
        ? url('properties/photos/' . $inmueble->code . '/main/' . $inmueble->main_photo)
        : $defaultImg;

    // Precios coherentes por modalidad de operación
    $hasRental = is_numeric($inmueble->rental_price) && (float) $inmueble->rental_price > 0;
    $hasRentalOld = is_numeric($inmueble->rental_price_old) && (float) $inmueble->rental_price_old > (float) ($inmueble->rental_price ?? 0);
    $hasSale = is_numeric($inmueble->sale_price) && (float) $inmueble->sale_price > 0;
    $hasSaleOld = is_numeric($inmueble->sale_price_old) && (float) $inmueble->sale_price_old > (float) ($inmueble->sale_price ?? 0);
    $hasAdmin = is_numeric($inmueble->administration_price) && (float) $inmueble->administration_price > 0;
    $hasSwap = is_numeric($inmueble->swap_price) && (float) $inmueble->swap_price > 0;

    $showSalePrice = $hasSale && ($isSale || $opMode === 'other' || $opMode === 'swap' || !$hasRental);
    $showRentalPrice = $hasRental && ($isRental || $opMode === 'other' || !$hasSale);
    $showSwapPrice = $hasSwap && ($isSale || $opMode === 'swap' || $opMode === 'other');

    if ($isDual && $showSalePrice && $showRentalPrice) {
        $primaryPriceDisplay = 'Venta: ' . $currencySymbol . $inmueble->money_sale_price() . ' · Arr: ' . $currencySymbol . $inmueble->money_rental_price() . '/mes';
    } elseif ($showSalePrice && !$showRentalPrice) {
        $primaryPriceDisplay = $currencySymbol . $inmueble->money_sale_price() . ' ' . $currencyIso;
    } elseif ($showRentalPrice) {
        $primaryPriceDisplay = $currencySymbol . $inmueble->money_rental_price() . ' ' . $currencyIso . ' / mes';
    } elseif ($showSalePrice) {
        $primaryPriceDisplay = $currencySymbol . $inmueble->money_sale_price() . ' ' . $currencyIso;
    } else {
        $primaryPriceDisplay = 'Consultar precio';
    }

    // Opciones comerciales y de convivencia (públicas y coherentes con el estado)
    $allCommercialMeta = \App\Models\Property::commercialOptionsMeta();
    $commercialCards = [
        ['label' => 'Amoblado', 'icon' => 'fa-home', 'yes' => ($inmueble->furnished ?? 'No') === 'Si'],
        ['label' => 'Precio Negociable', 'icon' => 'fa-tags', 'yes' => ($inmueble->negotiable ?? 'No') === 'Si'],
    ];
    if ($isRental && ($hasRental || $hasAdmin || ($inmueble->admin_included ?? 'No') === 'Si')) {
        $commercialCards[] = ['label' => 'Admon Incluida', 'icon' => 'fa-building-o', 'yes' => ($inmueble->admin_included ?? 'No') === 'Si'];
    }
    foreach ($allCommercialMeta as $optKey => $optInfo) {
        if (empty($optInfo['public'])) continue;
        if (method_exists($inmueble, 'optionAppliesToOperation') && !$inmueble->optionAppliesToOperation($optInfo['scope'] ?? 'both')) continue;
        $isYes = ($inmueble->{$optKey} ?? 'No') === 'Si';
        $alwaysShow = in_array($optKey, ['has_deposit', 'pets_allowed', 'coexistence_manual', 'valid_appraisal'], true);
        if ($alwaysShow || $isYes) {
            $commercialCards[] = [
                'label' => $optInfo['short'] ?? $optInfo['label'],
                'icon' => $optInfo['fa_icon'] ?? 'fa-check-circle',
                'yes' => $isYes,
            ];
        }
    }

    // Textos enriquecidos seguros
    $formatSafeText = function ($raw) {
        $str = trim((string) $raw);
        if ($str === '') return '';
        if (preg_match('/<(p|br|ul|ol|li|div|h[1-6])\b/i', $str)) {
            return strip_tags($str, '<p><br><ul><ol><li><strong><b><em><i><h3><h4>');
        }
        return nl2br(e($str));
    };

    $descHtml = $formatSafeText($inmueble->description ?? '');
    $reqHtml = $formatSafeText($inmueble->requirements ?? '');
    $invHtml = $formatSafeText($inmueble->inventory ?? '');
    $cleanMetaDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $inmueble->description)))), 155)
        ?: ($propTitle . ' en ' . $locationSummary . ' — ' . $primaryPriceDisplay);

    // Galería fotográfica completa
    $galleryPhotos = method_exists($inmueble, 'photoList') ? $inmueble->photoList() : [];
    $galleryChunks = !empty($galleryPhotos) ? collect($galleryPhotos)->values()->chunk(4) : collect();

    // Planos reales verificados en disco
    $otherPlans = method_exists($inmueble, 'mediaList') ? $inmueble->mediaList('plans') : [];
    $allPlans = [];
    $mainPlanFile = trim((string) ($inmueble->main_plan ?? ''), " \t\n\r\0\x0B\"'[]\\");
    if ($mainPlanFile !== '' && strpos($mainPlanFile, '.') !== false && !in_array(strtolower($mainPlanFile), ['null', 'undefined', 'none'], true)) {
        $mainPlanRel = 'properties/plans/' . $inmueble->code . '/main/' . basename($mainPlanFile);
        if (is_file(public_path($mainPlanRel))) {
            $allPlans[] = ['url' => asset($mainPlanRel), 'label' => 'Plano Principal'];
        }
    }
    foreach ($otherPlans as $planFile) {
        $relOthers = 'properties/plans/' . $inmueble->code . '/others/' . $planFile;
        $relRoot = 'properties/plans/' . $inmueble->code . '/' . $planFile;
        $resolvedRel = is_file(public_path($relOthers)) ? $relOthers : (is_file(public_path($relRoot)) ? $relRoot : null);
        if ($resolvedRel !== null) {
            $allPlans[] = ['url' => asset($resolvedRel), 'label' => 'Plano ' . (count($allPlans) + 1)];
        }
    }
    $planChunks = !empty($allPlans) ? collect($allPlans)->chunk(2) : collect();

    // Ubicación GPS y enlaces
    $propLat = is_numeric($inmueble->latitude) ? (float) $inmueble->latitude : null;
    $propLng = is_numeric($inmueble->longitude) ? (float) $inmueble->longitude : null;
    $hasCoords = $propLat !== null && $propLng !== null && ($propLat != 0 || $propLng != 0);
    $mapsUrl = $hasCoords
        ? ('https://www.google.com/maps/search/?api=1&query=' . $propLat . ',' . $propLng)
        : (!empty($inmueble->map_link) ? $inmueble->map_link : null);

    // Agente(s) responsable(s) — principal + co-agentes en agents_ids
    $inmuebleAgents = method_exists($inmueble, 'resolvedAgents')
        ? $inmueble->resolvedAgents()
        : collect([$inmueble->agent])->filter();
    $agent = $inmuebleAgents->first() ?: $inmueble->agent;
    $coBrochureAgents = $inmuebleAgents->slice(1)->values();
    $agentFullname = trim((string) (optional($agent)->fullname ?: (is_object($agent) && method_exists($agent, 'getRawOriginal') ? $agent->getRawOriginal('fullname') : '')))
        ?: 'Asesor Consulta Mis Inmuebles';
    $agentEmail = optional($agent)->email_two ?: (optional($agent)->email ?: 'info@consultamisinmuebles.com');
    $agentPhotoFile = optional($agent)->photo ?: '';
    $agentPhotoUrl = $agentPhotoFile ? asset('images/users/photos/' . $agentPhotoFile) : asset('favicon.png');
    $agentRouteKey = optional($agent)->slug ?: optional($agent)->id;
    $agentProfileUrl = $agentRouteKey ? url('detalle-de-agente', $agentRouteKey) : null;

    // Cálculo exacto de páginas (garantizando total PAR para StPageFlip)
    // Pág 1: Portada | Pág 2: Ficha Técnica y Condiciones | Pág 3: Descripción, Requisitos e Inventario | Pág 4: Atributos y Entidades
    // + Galería ($galleryChunks->count()) + Planos ($planChunks->count())
    // + Página Ubicación y Guía de Visita si hace falta paridad (o si no hay galería ni planos)
    // + Contraportada
    $pagesBeforeBack = 4 + $galleryChunks->count() + $planChunks->count();
    $needLocationGuidePage = (($pagesBeforeBack + 1) % 2) !== 0;
    $totalDossierPages = $pagesBeforeBack + ($needLocationGuidePage ? 1 : 0) + 1;

    $waNumber = '573203052255';
    $waMsg = 'Hola ' . $agencyName . ', acabo de revisar la Revista 3D del inmueble código ' . ($inmueble->code ?: ('#' . $inmueble->id)) . ' (' . $propTitle . '). Enlace: ' . $brochureUrl . ' — Deseo agendar una visita o recibir más información.';
    $parentCatalogUrl = $isSale ? route('frontoffice.catalogo.ventas') : route('frontoffice.catalogo.arriendos');
    $parentCatalogLabel = $isSale ? 'Catálogo 3D de Ventas' : 'Catálogo 3D de Arriendos';
    $pageCounter = 1;
@endphp

@section('fb_title', ($inmueble->code ? '[' . $inmueble->code . '] ' : '') . $propTitle . ' | Revista 3D — ' . $agencyName)
@section('fb_topbar_title', ($inmueble->code ? 'Cód. ' . $inmueble->code . ' · ' : '') . \Illuminate\Support\Str::limit($propTitle, 44))
@section('fb_subtitle', $locationSummary . ' · ' . $primaryPriceDisplay)
@section('fb_meta_desc', $cleanMetaDesc)
@section('fb_og_image', $mainPhotoUrl)
@section('fb_share_url', $brochureUrl)
@section('fb_share_text', 'Mira esta revista interactiva 3D del inmueble ' . ($inmueble->code ? 'Cód. ' . $inmueble->code . ' ' : '') . $propTitle . ' (' . $primaryPriceDisplay . '): ')
@section('fb_primary_url', $webDetailUrl)
@section('fb_primary_label', 'Ver Ficha Web')
@section('fb_primary_icon', 'fa-external-link')
@section('fb_accent', $accent)

@section('fb_extra_styles')
<style>
    .fb-meta-strip {
        display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 8px;
    }
    .fb-meta-pill {
        display: inline-flex; align-items: center; gap: 4px;
        background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px;
        padding: 3px 7px; font-size: 9.8px; font-weight: 700; color: #334155;
    }
    .fb-meta-pill i { color: #1b5e20; }
    .fb-cover-tags { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 6px; }
    .fb-cover-tag {
        font-size: 9.5px; font-weight: 800; color: #ecfdf5;
        background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.24);
        padding: 2.5px 8px; border-radius: 999px;
    }
    .fb-step-row {
        display: flex; align-items: flex-start; gap: 9px; background: #f8fafc;
        border: 1px solid #e2e8f0; border-radius: 9px; padding: 8px 10px; margin-bottom: 6px;
    }
    .fb-step-num {
        width: 22px; height: 22px; border-radius: 50%; background: #1b5e20; color: #fff;
        font-size: 11px; font-weight: 900; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .fb-step-row strong { display: block; font-size: 11px; color: #0f172a; margin-bottom: 1px; }
    .fb-step-row span { display: block; font-size: 10px; color: #475569; line-height: 1.4; }
</style>
@endsection

@section('fb_pages')
    {{-- ==================== PÁGINA 1: PORTADA DEL INMUEBLE ==================== --}}
    <div class="fb-page fb-cover-front {{ $coverToneClass }}" data-density="hard" data-page-title="Portada · {{ $inmueble->code ?: 'Inmueble' }}">
        <div class="fb-cover-inner">
            <div class="fb-cover-top">
                <div class="fb-cover-logo-box">
                    <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                </div>
                <span class="fb-cover-edition">CÓDIGO {{ $inmueble->code ?: ('#' . $inmueble->id) }}</span>
            </div>

            <div class="fb-cover-hero">
                <span class="fb-cover-badge">
                    <i class="fa fa-home"></i>
                    {{ strtoupper(trim(($statusName ?: ($isSale ? 'Venta' : 'Arriendo')) . ($categoryName ? ' · ' . $categoryName : ''))) }}
                </span>
                <h1 style="font-size:20px;">{{ \Illuminate\Support\Str::limit($propTitle, 88) }}</h1>
                <p class="fb-cover-lead"><i class="fa fa-map-marker"></i> {{ $locationSummary }}</p>
                <div class="fb-cover-price-pill">{{ $primaryPriceDisplay }}</div>
            </div>

            <img src="{{ $mainPhotoUrl }}" alt="{{ $propTitle }}" class="fb-cover-single-photo"
                onerror="this.onerror=null;this.src='{{ $defaultImg }}';">

            <div>
                <div class="fb-cover-highlights">
                    <div class="fb-cover-hl">
                        <strong>{{ ($inmueble->total_area ?? 0) > 0 ? ($inmueble->total_area . ' ' . $areaSymbol) : 'N/D' }}</strong>
                        <span>Área Total</span>
                    </div>
                    <div class="fb-cover-hl">
                        <strong>{{ ($inmueble->bedrooms ?? 0) }} / {{ ($inmueble->bathrooms ?? 0) }}</strong>
                        <span>Alcobas / Baños</span>
                    </div>
                    <div class="fb-cover-hl">
                        <strong>{{ $stratumName ?: (($inmueble->garages ?? 0) . ' Gar.') }}</strong>
                        <span>{{ $stratumName ? 'Estrato' : 'Garajes' }}</span>
                    </div>
                </div>

                <div class="fb-cover-tags">
                    @if($isDual)<span class="fb-cover-tag" style="background:rgba(2,132,199,0.5);border-color:#7dd3fc;"><i class="fa fa-exchange"></i> Venta y Arriendo</span>@endif
                    @if(($inmueble->negotiable ?? 'No') === 'Si')<span class="fb-cover-tag"><i class="fa fa-check"></i> Negociable</span>@endif
                    @if(($inmueble->furnished ?? 'No') === 'Si')<span class="fb-cover-tag"><i class="fa fa-check"></i> Amoblado</span>@endif
                    @if(($inmueble->pets_allowed ?? 'No') === 'Si')<span class="fb-cover-tag"><i class="fa fa-paw"></i> Acepta Mascotas</span>@endif
                    @if($isSale && ($inmueble->valid_appraisal ?? 'No') === 'Si')<span class="fb-cover-tag"><i class="fa fa-certificate"></i> Avalúo Vigente</span>@endif
                    @if($isRental && ($inmueble->admin_included ?? 'No') === 'Si')<span class="fb-cover-tag"><i class="fa fa-building"></i> Admon Incluida</span>@endif
                    @if(count($galleryPhotos) > 0)<span class="fb-cover-tag"><i class="fa fa-camera"></i> {{ count($galleryPhotos) + 1 }} Fotos</span>@endif
                </div>
            </div>

            <div class="fb-cover-footer">
                <span class="fb-cover-url">Brochure Oficial 3D · {{ $totalDossierPages }} Páginas</span>
                <span class="fb-cover-cue">Abrir revista <i class="fa fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINA 2: FICHA TÉCNICA Y CONDICIONES COMERCIALES ==================== --}}
    @php $pageCounter++; @endphp
    <div class="fb-page" data-page-title="Ficha Técnica y Condiciones">
        <div class="fb-page-inner">
            <div class="fb-p-head">
                <span class="fb-sec-tag">FICHA TÉCNICA</span>
                <span class="fb-p-brand">Cód. {{ $inmueble->code ?: ('#' . $inmueble->id) }}</span>
            </div>
            <h2 class="fb-p-title">Valores, Medidas y Condiciones</h2>
            <p class="fb-p-intro">Información comercial, especificaciones arquitectónicas y condiciones de convivencia del inmueble.</p>

            {{-- Banda de Precios --}}
            <div class="fb-price-band">
                @if($showSalePrice)
                    <div class="fb-price-item">
                        <small>Valor de Venta</small>
                        <strong>{{ $currencySymbol }}{{ $inmueble->money_sale_price() }}</strong>
                        @if($hasSaleOld)<del>{{ $currencySymbol }}{{ $inmueble->money_sale_price_old() }}</del>@endif
                    </div>
                @endif
                @if($showRentalPrice)
                    <div class="fb-price-item">
                        <small>Canon Arriendo</small>
                        <strong>{{ $currencySymbol }}{{ $inmueble->money_rental_price() }}/mes</strong>
                        @if($hasRentalOld)<del>{{ $currencySymbol }}{{ $inmueble->money_rental_price_old() }}</del>@endif
                    </div>
                @endif
                @if($hasAdmin)
                    <div class="fb-price-item">
                        <small>Administración</small>
                        <strong>{{ $currencySymbol }}{{ $inmueble->money_administration_price() }}</strong>
                        @if($isRental && ($inmueble->admin_included ?? 'No') === 'Si')<small style="color:#15803d;">Incluida</small>@endif
                    </div>
                @endif
                @if($showSwapPrice)
                    <div class="fb-price-item">
                        <small>Valor Permuta</small>
                        <strong>{{ $currencySymbol }}{{ $inmueble->money_swap_price() }}</strong>
                    </div>
                @endif
                @if(!$showRentalPrice && !$showSalePrice)
                    <div class="fb-price-item">
                        <small>Precio</small>
                        <strong>Consultar con asesor</strong>
                    </div>
                @endif
            </div>

            {{-- Grilla 4x2 de Especificaciones --}}
            <div class="fb-spec-grid">
                <div class="fb-spec-item">
                    <i class="fa fa-arrows-alt"></i>
                    <strong>{{ ($inmueble->total_area ?? 0) > 0 ? ($inmueble->total_area . ' ' . $areaSymbol) : 'N/D' }}</strong>
                    <span>Área Total</span>
                </div>
                <div class="fb-spec-item">
                    <i class="fa fa-expand"></i>
                    <strong>{{ ($inmueble->built_area ?? 0) > 0 ? ($inmueble->built_area . ' ' . $areaSymbol) : 'N/D' }}</strong>
                    <span>Construida</span>
                </div>
                <div class="fb-spec-item">
                    <i class="fa fa-bed"></i>
                    <strong>{{ $inmueble->bedrooms ?? 0 }}</strong>
                    <span>Habitaciones</span>
                </div>
                <div class="fb-spec-item">
                    <i class="fa fa-tint"></i>
                    <strong>{{ $inmueble->bathrooms ?? 0 }}</strong>
                    <span>Baños</span>
                </div>
                <div class="fb-spec-item">
                    <i class="fa fa-car"></i>
                    <strong>{{ $inmueble->garages ?? 0 }}</strong>
                    <span>Garajes</span>
                </div>
                <div class="fb-spec-item">
                    <i class="fa fa-bars"></i>
                    <strong>{{ $inmueble->floors ?? 'N/D' }}</strong>
                    <span>Pisos / Nivel</span>
                </div>
                <div class="fb-spec-item">
                    <i class="fa fa-signal"></i>
                    <strong>{{ $stratumName ?: 'N/D' }}</strong>
                    <span>Estrato</span>
                </div>
                <div class="fb-spec-item">
                    <i class="fa fa-clock-o"></i>
                    <strong>{{ $inmueble->antiquity() }}</strong>
                    <span>Antigüedad</span>
                </div>
            </div>

            {{-- Metadatos complementarios --}}
            <div class="fb-meta-strip">
                @if($categoryName)<span class="fb-meta-pill"><i class="fa fa-tag"></i> {{ $categoryName }}</span>@endif
                @if($conditionName)<span class="fb-meta-pill"><i class="fa fa-star-o"></i> {{ $conditionName }}</span>@endif
                @if($zoneName)<span class="fb-meta-pill"><i class="fa fa-compass"></i> Zona {{ $zoneName }}</span>@endif
                @if($complexName)<span class="fb-meta-pill"><i class="fa fa-building"></i> {{ trim($typeComplexName . ' ' . $complexName) }}</span>@endif
                @if(!empty($inmueble->zipcode))<span class="fb-meta-pill"><i class="fa fa-envelope-o"></i> C.P. {{ $inmueble->zipcode }}</span>@endif
            </div>

            {{-- Condiciones Comerciales, Servicios y Convivencia --}}
            <h3 class="fb-attr-block-title" style="margin-top:4px;"><i class="fa fa-check-square-o"></i> Condiciones Comerciales y Convivencia</h3>
            <div class="fb-cond-grid">
                @foreach($commercialCards as $cc)
                    <div class="fb-cond-pill">
                        <span><i class="fa {{ $cc['icon'] }}" style="color:#1b5e20;margin-right:4px;"></i>{{ $cc['label'] }}</span>
                        <span class="{{ $cc['yes'] ? 'yes' : 'no' }}">{{ $cc['yes'] ? 'Sí' : 'No' }}</span>
                    </div>
                @endforeach
            </div>

            <div class="fb-p-foot">
                <span>{{ \Illuminate\Support\Str::limit($propTitle, 38) }}</span>
                <span class="fb-p-num">{{ $pageCounter }} / {{ $totalDossierPages }}</span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINA 3: DESCRIPCIÓN, REQUISITOS E INVENTARIO ==================== --}}
    @php $pageCounter++; @endphp
    <div class="fb-page" data-page-title="Descripción, Requisitos e Inventario">
        <div class="fb-page-inner">
            <div class="fb-p-head">
                <span class="fb-sec-tag">DESCRIPCIÓN COMPLETA</span>
                <span class="fb-p-brand">Cód. {{ $inmueble->code ?: ('#' . $inmueble->id) }}</span>
            </div>
            <h2 class="fb-p-title">{{ \Illuminate\Support\Str::limit($propTitle, 74) }}</h2>
            @if(!empty($inmueble->subtitle))
                <p class="fb-p-intro"><strong>{{ $inmueble->subtitle }}</strong></p>
            @endif

            <div class="fb-rich-box">
                @if($descHtml !== '')
                    {!! $descHtml !!}
                @else
                    <p>Inmueble disponible en <strong>{{ $locationSummary }}</strong> gestionado directamente por {{ $agencyName }}. Contáctanos para recibir información detallada y programar tu visita.</p>
                @endif
            </div>

            @if($reqHtml !== '')
                <div class="fb-callout fb-callout-green">
                    <div class="fb-callout-title"><i class="fa fa-clipboard"></i> Requisitos</div>
                    <div>{!! $reqHtml !!}</div>
                </div>
            @endif

            @if($invHtml !== '')
                <div class="fb-callout fb-callout-amber">
                    <div class="fb-callout-title"><i class="fa fa-list-alt"></i> Inventario y Dotación</div>
                    <div>{!! $invHtml !!}</div>
                </div>
            @endif

            @if(!empty($inmueble->link_youtube) || !empty($inmueble->link_facebook) || $mapsUrl)
                <div class="fb-prop-btns" style="margin-top:8px;">
                    @if(!empty($inmueble->link_youtube))
                        <a href="{{ $inmueble->link_youtube }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn outline" data-no-flip>
                            <i class="fa fa-youtube-play" style="color:#dc2626;"></i> Ver Video YouTube
                        </a>
                    @endif
                    @if(!empty($inmueble->link_facebook))
                        <a href="{{ $inmueble->link_facebook }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn outline" data-no-flip>
                            <i class="fa fa-facebook-square" style="color:#2563eb;"></i> Video / Reel
                        </a>
                    @endif
                    @if($mapsUrl)
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn primary" data-no-flip>
                            <i class="fa fa-map-marker"></i> Ver en Google Maps
                        </a>
                    @endif
                </div>
            @endif

            <div class="fb-p-foot">
                <span>Publicado: {{ method_exists($inmueble, 'createdData') ? $inmueble->createdData() : '' }}</span>
                <span class="fb-p-num">{{ $pageCounter }} / {{ $totalDossierPages }}</span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINA 4: ATRIBUTOS Y ENTIDADES CERCANAS ==================== --}}
    @php
        $pageCounter++;
        $hasAnyAttr = $matchedInternal->isNotEmpty() || $matchedExternal->isNotEmpty() || $matchedIndustry->isNotEmpty() || $matchedEntities->isNotEmpty();
    @endphp
    <div class="fb-page" data-page-title="Atributos y Entidades Cercanas">
        <div class="fb-page-inner">
            <div class="fb-p-head">
                <span class="fb-sec-tag">CARACTERÍSTICAS Y ENTORNO</span>
                <span class="fb-p-brand">Cód. {{ $inmueble->code ?: ('#' . $inmueble->id) }}</span>
            </div>
            <h2 class="fb-p-title">Atributos y Sitios de Interés Cercanos</h2>
            <p class="fb-p-intro">Comodidades internas, beneficios de la copropiedad, entorno del sector y puntos de referencia cercanos.</p>

            @if($matchedInternal->isNotEmpty())
                <div class="fb-attr-block">
                    <h3 class="fb-attr-block-title"><i class="fa fa-home"></i> Atributos Internos ({{ $matchedInternal->count() }})</h3>
                    <div class="fb-attr-chips">
                        @foreach($matchedInternal as $attr)
                            <span class="fb-attr-chip green"><i class="fa fa-check"></i> {{ $attr->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($matchedExternal->isNotEmpty())
                <div class="fb-attr-block">
                    <h3 class="fb-attr-block-title"><i class="fa fa-tree"></i> Atributos Externos ({{ $matchedExternal->count() }})</h3>
                    <div class="fb-attr-chips">
                        @foreach($matchedExternal as $attr)
                            <span class="fb-attr-chip blue"><i class="fa fa-check"></i> {{ $attr->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($matchedIndustry->isNotEmpty())
                <div class="fb-attr-block">
                    <h3 class="fb-attr-block-title"><i class="fa fa-map-signs"></i> Atributos del Sector ({{ $matchedIndustry->count() }})</h3>
                    <div class="fb-attr-chips">
                        @foreach($matchedIndustry as $attr)
                            <span class="fb-attr-chip amber"><i class="fa fa-check"></i> {{ $attr->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($matchedEntities->isNotEmpty())
                <div class="fb-attr-block">
                    <h3 class="fb-attr-block-title"><i class="fa fa-map-pin"></i> Entidades Cercanas ({{ $matchedEntities->count() }})</h3>
                    <div class="fb-attr-chips">
                        @foreach($matchedEntities as $ent)
                            @php
                                $distStr = '';
                                if (isset($ent->_distance_km) && $ent->_distance_km !== null) {
                                    $distStr = $ent->_distance_km < 1
                                        ? (' · ' . round($ent->_distance_km * 1000) . ' m')
                                        : (' · ' . number_format($ent->_distance_km, 1) . ' km');
                                }
                            @endphp
                            <span class="fb-attr-chip">
                                <i class="fa fa-building-o" style="color:#1b5e20;"></i>
                                {{ $ent->name }}@if(optional($ent->type_entity)->name) ({{ $ent->type_entity->name }})@endif{{ $distStr }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!$hasAnyAttr)
                <div class="fb-callout fb-callout-green">
                    <div class="fb-callout-title"><i class="fa fa-map-marker"></i> Ubicación estratégica</div>
                    Propiedad ubicada en <strong>{{ $locationSummary }}</strong>{{ $complexName ? (' — ' . trim($typeComplexName . ' ' . $complexName)) : '' }}.
                    Solicita con nuestro asesor el detalle completo de zonas comunes, transporte cercano y servicios del sector.
                </div>
            @endif

            <div class="fb-p-foot">
                <span>{{ $locationSummary }}</span>
                <span class="fb-p-num">{{ $pageCounter }} / {{ $totalDossierPages }}</span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINAS DE GALERÍA FOTOGRÁFICA COMPLETA ==================== --}}
    @foreach($galleryChunks as $gIdx => $photoGroup)
        @php
            $pageCounter++;
            $startPhotoNum = $gIdx * 4 + 1;
            $endPhotoNum = $startPhotoNum + $photoGroup->count() - 1;
        @endphp
        <div class="fb-page" data-page-title="Galería Fotográfica ({{ $startPhotoNum }}–{{ $endPhotoNum }})">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-sec-tag">GALERÍA FOTOGRÁFICA</span>
                    <span class="fb-p-brand">Fotos {{ $startPhotoNum }}–{{ $endPhotoNum }} de {{ count($galleryPhotos) }}</span>
                </div>

                <div class="fb-gallery-grid {{ $photoGroup->count() === 1 ? 'single' : '' }}">
                    @foreach($photoGroup as $fileName)
                        @php
                            $gUrl = url('properties/photos/' . $inmueble->code . '/others/' . $fileName);
                            $photoIdxDisplay = $startPhotoNum + $loop->index;
                        @endphp
                        <figure class="fb-gallery-tile" style="margin:0;">
                            <img src="{{ $gUrl }}" alt="{{ $propTitle }} - Foto {{ $photoIdxDisplay }}" loading="lazy"
                                onerror="this.onerror=null;this.src='{{ $defaultImg }}';">
                            <figcaption class="fb-gallery-cap">Foto {{ $photoIdxDisplay }} / {{ count($galleryPhotos) }}</figcaption>
                        </figure>
                    @endforeach
                </div>

                <div class="fb-p-foot">
                    <span>Cód. {{ $inmueble->code ?: ('#' . $inmueble->id) }} · Galería Oficial</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalDossierPages }}</span>
                </div>
            </div>
        </div>
    @endforeach

    {{-- ==================== PÁGINAS DE PLANOS (SI EXISTEN EN DISCO) ==================== --}}
    @foreach($planChunks as $plIdx => $planGroup)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Planos Arquitectónicos {{ $planChunks->count() > 1 ? '(' . ($plIdx + 1) . ')' : '' }}">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-sec-tag">PLANOS DEL INMUEBLE</span>
                    <span class="fb-p-brand">Cód. {{ $inmueble->code ?: ('#' . $inmueble->id) }}</span>
                </div>
                <h2 class="fb-p-title">Distribución Arquitectónica</h2>
                <div class="fb-gallery-grid {{ $planGroup->count() === 1 ? 'single' : '' }}" style="margin-top:6px;">
                    @foreach($planGroup as $planItem)
                        <figure class="fb-gallery-tile" style="margin:0;background:#ffffff;">
                            <img src="{{ $planItem['url'] }}" alt="{{ $planItem['label'] }} - {{ $propTitle }}" loading="lazy"
                                style="object-fit:contain;background:#f8fafc;">
                            <figcaption class="fb-gallery-cap">{{ $planItem['label'] }}</figcaption>
                        </figure>
                    @endforeach
                </div>
                <div class="fb-p-foot">
                    <span>Planos oficiales · {{ $agencyName }}</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalDossierPages }}</span>
                </div>
            </div>
        </div>
    @endforeach

    {{-- ==================== PÁGINA DE UBICACIÓN Y GUÍA DE VISITA (PARIDAD) ==================== --}}
    @if($needLocationGuidePage)
        @php $pageCounter++; @endphp
        <div class="fb-page" data-page-title="Ubicación y Cómo Agendar Visita">
            <div class="fb-page-inner">
                <div class="fb-p-head">
                    <span class="fb-sec-tag">UBICACIÓN Y VISITA</span>
                    <span class="fb-p-brand">Cód. {{ $inmueble->code ?: ('#' . $inmueble->id) }}</span>
                </div>
                <h2 class="fb-p-title">Ubicación y Siguiente Paso</h2>
                <p class="fb-p-intro">Conoce el sector del inmueble y coordina tu visita guiada en tres simples pasos.</p>

                <div class="fb-rich-box">
                    <p><strong>Ubicación:</strong> {{ $locationSummary }}</p>
                    @if($complexName)<p><strong>Conjunto / Edificio:</strong> {{ trim($typeComplexName . ' ' . $complexName) }}</p>@endif
                    @if($zoneName)<p><strong>Zona:</strong> {{ $zoneName }}</p>@endif
                    @if($mapsUrl)
                        <p style="margin-top:6px;">
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn primary" data-no-flip>
                                <i class="fa fa-map-marker"></i> Abrir ubicación en Google Maps
                            </a>
                        </p>
                    @endif
                </div>

                <h3 class="fb-attr-block-title"><i class="fa fa-calendar-check-o"></i> Cómo agendar tu visita</h3>
                <div class="fb-step-row">
                    <span class="fb-step-num">1</span>
                    <div>
                        <strong>Indícanos el código {{ $inmueble->code ?: ('#' . $inmueble->id) }}</strong>
                        <span>Escríbenos directamente a nuestro WhatsApp oficial (+57 320 305 2255) o pulsa el botón en la contraportada.</span>
                    </div>
                </div>
                <div class="fb-step-row">
                    <span class="fb-step-num">2</span>
                    <div>
                        <strong>Coordinamos día y horario</strong>
                        <span>Nuestro asesor confirma disponibilidad y te acompaña presencialmente o mediante recorrido virtual.</span>
                    </div>
                </div>
                <div class="fb-step-row">
                    <span class="fb-step-num">3</span>
                    <div>
                        <strong>Asesoría jurídica y cierre seguro</strong>
                        <span>Te guiamos con estudio de documentos, condiciones comerciales, pólizas o trámite notarial.</span>
                    </div>
                </div>

                <div class="fb-p-foot">
                    <span>{{ $agencyName }} · Atención personalizada</span>
                    <span class="fb-p-num">{{ $pageCounter }} / {{ $totalDossierPages }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== CONTRAPORTADA DURA CON AGENTE Y QR ==================== --}}
    @php $pageCounter++; @endphp
    <div class="fb-page fb-cover-back {{ $coverToneClass }}" data-density="hard" data-page-title="Agente Responsable y Contacto">
        <div class="fb-back-inner">
            <div class="fb-cover-logo-box">
                <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                    onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
            </div>

            <div class="fb-agent-card">
                <img src="{{ $agentPhotoUrl }}" alt="{{ $agentFullname }}"
                    onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                <div style="min-width:0;">
                    <span style="font-size:9.5px;text-transform:uppercase;letter-spacing:0.06em;color:#fde047;font-weight:800;">
                        {{ $coBrochureAgents->isNotEmpty() ? 'Agente Principal · Equipo (' . $inmuebleAgents->count() . ')' : 'Agente Responsable' }}
                    </span>
                    <strong>{{ $agentFullname }}</strong>
                    <span><i class="fa fa-envelope-o"></i> {{ $agentEmail }}</span>
                    @if($agentProfileUrl)
                        <a href="{{ $agentProfileUrl }}" target="_blank" rel="noopener noreferrer"
                            style="display:inline-block;margin-top:4px;font-size:10px;color:#86efac;font-weight:700;text-decoration:underline;" data-no-flip>
                            Ver perfil del agente →
                        </a>
                    @endif
                </div>
            </div>

            @if($coBrochureAgents->isNotEmpty())
                <div style="width:100%;max-width:340px;margin:-4px auto 8px;display:flex;flex-direction:column;gap:5px;text-align:left;">
                    <div style="font-size:9px;text-transform:uppercase;letter-spacing:0.06em;color:#fde047;font-weight:800;text-align:center;">
                        Co-Agentes a Cargo ({{ $coBrochureAgents->count() }})
                    </div>
                    @foreach($coBrochureAgents->take(3) as $coB)
                        @php
                            $coBKey = $coB->slug ?: $coB->id;
                            $coBUrl = $coBKey ? url('detalle-de-agente', $coBKey) : null;
                            $coBPhoto = !empty($coB->photo) ? asset('images/users/photos/' . $coB->photo) : asset('favicon.png');
                            $coBEmail = $coB->email_two ?: ($coB->email ?: 'info@consultamisinmuebles.com');
                        @endphp
                        <div style="display:flex;align-items:center;gap:8px;padding:6px 9px;border-radius:10px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.22);">
                            <img src="{{ $coBPhoto }}" alt="{{ $coB->fullname }}"
                                style="width:28px;height:28px;border-radius:50%;object-fit:cover;border:1.5px solid #86efac;flex-shrink:0;"
                                onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                            <div style="min-width:0;flex:1;line-height:1.25;">
                                <div style="font-size:11px;font-weight:800;color:#ffffff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $coB->fullname }}</div>
                                <div style="font-size:9.5px;color:#d1fae5;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $coBEmail }}</div>
                            </div>
                            @if($coBUrl)
                                <a href="{{ $coBUrl }}" target="_blank" rel="noopener noreferrer"
                                    style="font-size:9.5px;color:#fde047;font-weight:800;text-decoration:underline;flex-shrink:0;" data-no-flip>Perfil →</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if(!empty($qrSvg))
                <div class="fb-qr-box">
                    {!! $qrSvg !!}
                    <span>ESCANEA ESTA REVISTA 3D</span>
                </div>
            @endif

            <div class="fb-back-actions">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-back-btn wa" data-no-flip>
                    <i class="fa fa-whatsapp"></i> Agendar Visita (+57 320 305 2255)
                </a>
                <a href="{{ $webDetailUrl }}" class="fb-back-btn primary" data-no-flip>
                    <i class="fa fa-external-link"></i> Ver Ficha Web Completa
                </a>
                @if($isDual)
                    <a href="{{ route('frontoffice.catalogo.ventas') }}#page/1" class="fb-back-btn outline" data-no-flip>
                        <i class="fa fa-book"></i> Catálogo 3D de Ventas
                    </a>
                    <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" class="fb-back-btn outline" data-no-flip>
                        <i class="fa fa-book"></i> Catálogo 3D de Arriendos
                    </a>
                @else
                    <a href="{{ $parentCatalogUrl }}#page/1" class="fb-back-btn outline" data-no-flip>
                        <i class="fa fa-book"></i> Volver al {{ $parentCatalogLabel }}
                    </a>
                @endif
            </div>

            <button type="button" class="fb-back-replay" data-goto-page="1">
                <i class="fa fa-undo"></i> Volver a la portada
            </button>

            <div class="fb-back-meta">
                <strong>{{ $agencyName }}</strong> · Cód. {{ $inmueble->code ?: ('#' . $inmueble->id) }}<br>
                Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola · Ibagué, Tolima
            </div>
        </div>
    </div>
@endsection
