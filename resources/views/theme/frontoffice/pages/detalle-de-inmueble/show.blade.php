@php
    $statusName = optional($inmueble->status)->name ?? '';
    $categoryName = optional($inmueble->category)->name ?? '';
    $conditionName = optional($inmueble->condition)->name ?? '';
    $zoneName = optional($inmueble->zone)->name ?? '';
    $stratumName = optional($inmueble->stratum)->name ?? '';
    $countryName = optional($inmueble->country)->country_name ?? '';
    $stateName = optional($inmueble->state)->state_name ?? '';
    $cityName = optional($inmueble->city)->city_name ?? '';
    $neighborhoodObj = method_exists($inmueble, 'resolvedNeighborhood')
        ? $inmueble->resolvedNeighborhood()
        : $inmueble->neighborhood;
    $neighborhoodName = optional($neighborhoodObj)->neighborhood_name ?? '';
    $complexName = optional($inmueble->complex)->complex_name ?? '';
    $typeComplexName = optional($inmueble->type_complex)->name ?? '';
    $currencySymbol = optional($inmueble->currency)->symbol ?? '$';
    $currencyIso = optional($inmueble->currency)->iso ?? 'COP';
    $areaSymbol = optional($inmueble->type_area)->symbol ?? 'm²';
    $areaUnitName = optional($inmueble->type_area)->name ?? 'Metros Cuadrados';

    $propertyAgents = method_exists($inmueble, 'resolvedAgents')
        ? $inmueble->resolvedAgents()
        : collect([$inmueble->agent])->filter();
    $agent = $propertyAgents->first() ?: $inmueble->agent;
    $coAgents = $propertyAgents->slice(1)->values();
    $agentsCount = $propertyAgents->count();

    $agentId = optional($agent)->id ?? 1;
    $agentFullname = optional($agent)->fullname ?? 'Asesor Consulta Mis Inmuebles';
    $allAgentNamesStr = (method_exists($inmueble, 'resolvedAgentNames') && $inmueble->resolvedAgentNames(', ') !== '')
        ? $inmueble->resolvedAgentNames(', ')
        : $agentFullname;
    $agentFirstName = explode(' ', trim($agentFullname))[0] ?: 'Asesor';
    $agentSlug = optional($agent)->slug ?? '';
    $agentPhone = optional($agent)->phone ?? '3157274378';
    $agentPhoneTwo = optional($agent)->phone_two ?: $agentPhone;
    $agentEmailTwo = optional($agent)->email_two ?: (optional($agent)->email ?? 'contacto@consultamisinmuebles.com');
    $agentCode = optional($agent)->code ?? '';
    $agentDescription = optional($agent)->description ?? '';
    $agentPhoto = optional($agent)->photo ?? '';
    $agentBarcode = optional($agent)->barcode ?? '';
    $agencyId = optional($cmi ?? null)->id ?? 1;

    // Ubicación resumida legible
    $locationParts = array_filter([$neighborhoodName, $cityName, $stateName, $countryName]);
    $locationSummary = implode(', ', $locationParts);

    // Modo de operación del inmueble (Arriendo / Venta / Vendo y Arriendo)
    $opMode = method_exists($inmueble, 'operationMode') ? $inmueble->operationMode() : 'other';
    $isDualOp = method_exists($inmueble, 'isDualOperation') && $inmueble->isDualOperation();
    $isRentalOp = method_exists($inmueble, 'isRentalOperation') ? $inmueble->isRentalOperation() : ((int) ($inmueble->status_id ?? 0) === 1);
    $isSaleOp = method_exists($inmueble, 'isSaleOperation') ? $inmueble->isSaleOperation() : ((int) ($inmueble->status_id ?? 0) === 2);

    // Precios numéricos y visibilidad coherente por servicio
    $hasSalePrice = is_numeric($inmueble->sale_price) && (float) $inmueble->sale_price > 0;
    $hasSalePriceOld = is_numeric($inmueble->sale_price_old) && (float) $inmueble->sale_price_old > 0;
    $hasRentalPrice = is_numeric($inmueble->rental_price) && (float) $inmueble->rental_price > 0;
    $hasRentalPriceOld = is_numeric($inmueble->rental_price_old) && (float) $inmueble->rental_price_old > 0;
    $hasAdminPrice = is_numeric($inmueble->administration_price) && (float) $inmueble->administration_price > 0;
    $hasSwapPrice = is_numeric($inmueble->swap_price) && (float) $inmueble->swap_price > 0;

    $showSalePriceBox = $hasSalePrice && ($isSaleOp || $opMode === 'other' || $opMode === 'swap' || !$hasRentalPrice);
    $showRentalPriceBox = $hasRentalPrice && ($isRentalOp || $opMode === 'other' || !$hasSalePrice);
    $showSwapPriceBox = $hasSwapPrice && ($isSaleOp || $opMode === 'swap' || $opMode === 'other');

    if ($isDualOp && $showSalePriceBox && $showRentalPriceBox) {
        $primaryPriceDisplay = 'Venta: ' . $currencySymbol . $inmueble->money_sale_price() . ' ' . $currencyIso
            . ' | Arriendo: ' . $currencySymbol . $inmueble->money_rental_price() . ' ' . $currencyIso . ' / mes';
    } elseif ($showRentalPriceBox) {
        $primaryPriceDisplay = $currencySymbol . $inmueble->money_rental_price() . ' ' . $currencyIso . ' / mes';
    } elseif ($showSalePriceBox) {
        $primaryPriceDisplay = $currencySymbol . $inmueble->money_sale_price() . ' ' . $currencyIso;
    } else {
        $primaryPriceDisplay = 'Consultar precio';
    }

    // Estimación instantánea para el panel superior de conversión
    $qSaleVal = $hasSalePrice ? (float) $inmueble->sale_price : 0;
    $qRentVal = $hasRentalPrice ? (float) $inmueble->rental_price : 0;
    $qAdminVal = (($inmueble->admin_included ?? 'No') === 'Si') ? 0 : ($hasAdminPrice ? (float) $inmueble->administration_price : 0);
    $qEstHipCuota = $qSaleVal > 0 ? round(($qSaleVal * 0.70) * 0.0114) : 0;
    $qEstMinIncome = $qRentVal > 0 ? round(($qRentVal + $qAdminVal) * 2) : 0;
    $simCountBadge = $isDualOp ? 10 : ($isSaleOp ? 7 : 4);

    // SEO e imágenes OG referenciales HTTPS
    $defaultPhoto = asset('properties/images/main_photo/image_default.png');
    $seoFallbackOg = 'https://consultamisinmuebles.com/images/seo/' . ($isRentalOp && !$isSaleOp ? 'og-arriendos.jpg' : ($isSaleOp && !$isRentalOp ? 'og-ventas.jpg' : 'og-inmuebles.jpg'));
    $mainPhotoRel = !empty($inmueble->main_photo) ? ('properties/photos/' . $inmueble->code . '/main/' . $inmueble->main_photo) : null;
    $mainPhotoUrl = $mainPhotoRel
        ? preg_replace('/^http:\/\//i', 'https://', url($mainPhotoRel))
        : $defaultPhoto;
    $ogPhotoUrl = ($mainPhotoRel && is_file(public_path($mainPhotoRel)))
        ? preg_replace('/^http:\/\//i', 'https://', url($mainPhotoRel))
        : $seoFallbackOg;
    $propertyUrl = preg_replace('/^http:\/\//i', 'https://', url('detalle-de-inmueble', $inmueble));

    $cleanMetaDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $inmueble->description)))), 160);
    if (mb_strlen($cleanMetaDesc) < 40) {
        $cleanMetaDesc = \Illuminate\Support\Str::limit(trim("{$statusName} {$categoryName} en {$locationSummary}. {$primaryPriceDisplay}. Código {$inmueble->code} — Consulta Mis Inmuebles S.A.S."), 160);
    }
    $seoPropKeywords = implode(', ', array_filter([
        trim($statusName . ' ' . $categoryName),
        $categoryName ? ($categoryName . ' en ' . ($cityName ?: 'Ibagué')) : null,
        $neighborhoodName ? ($neighborhoodName . ' ' . $cityName) : null,
        $cityName ? ('inmuebles en ' . $cityName) : null,
        $stateName ?: 'Tolima',
        $stratumName ? ('estrato ' . $stratumName) : null,
        'código ' . $inmueble->code,
        $isSaleOp ? 'crédito hipotecario 2026' : null,
        $isSaleOp ? 'gastos notariales Colombia' : null,
        $isRentalOp ? 'arriendo seguro Ley 820' : null,
        'inmobiliaria Ibagué',
        'Consulta Mis Inmuebles',
    ]));

    // Galería de fotos limpia
    $galleryPhotos = method_exists($inmueble, 'photoList') ? $inmueble->photoList() : [];
    $sliderUrls = [];
    if (!empty($galleryPhotos)) {
        foreach ($galleryPhotos as $photo) {
            $sliderUrls[] = asset('properties/photos/' . $inmueble->code . '/others/' . $photo);
        }
    } else {
        $sliderUrls[] = $mainPhotoUrl;
    }
    $totalGalleryCount = count($sliderUrls);

    // Planos reales en disco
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

    // Audio y video reales en disco
    $mainAudioFile = trim((string) ($inmueble->main_audio ?? ''), " \t\n\r\0\x0B\"'[]\\");
    $mainAudioRel = ($mainAudioFile !== '' && strpos($mainAudioFile, '.') !== false)
        ? ('properties/audios/' . $inmueble->code . '/main/' . basename($mainAudioFile))
        : null;
    $hasMainAudio = $mainAudioRel !== null && is_file(public_path($mainAudioRel));

    $mainVideoFile = trim((string) ($inmueble->main_video ?? ''), " \t\n\r\0\x0B\"'[]\\");
    $mainVideoRel = ($mainVideoFile !== '' && strpos($mainVideoFile, '.') !== false)
        ? ('properties/videos/' . $inmueble->code . '/main/' . basename($mainVideoFile))
        : null;
    $hasMainVideo = $mainVideoRel !== null && is_file(public_path($mainVideoRel));

    // Opciones comerciales y de convivencia
    $allCommercialMeta = \App\Models\Property::commercialOptionsMeta();
    $publicCommercialCards = [
        ['key' => 'furnished', 'label' => 'Amoblado', 'fa_icon' => 'fa-home', 'value' => ($inmueble->furnished ?? 'No') === 'Si', 'always_show' => true],
        ['key' => 'negotiable', 'label' => 'Precio Negociable', 'fa_icon' => 'fa-tags', 'value' => ($inmueble->negotiable ?? 'No') === 'Si', 'always_show' => true],
    ];
    if ($isRentalOp && ($hasRentalPrice || $hasAdminPrice || ($inmueble->admin_included ?? 'No') === 'Si')) {
        $publicCommercialCards[] = ['key' => 'admin_included', 'label' => 'Admon. Incluida', 'fa_icon' => 'fa-building-o', 'value' => ($inmueble->admin_included ?? 'No') === 'Si', 'always_show' => true];
    }
    foreach ($allCommercialMeta as $optKey => $optInfo) {
        if (empty($optInfo['public'])) continue;
        if (method_exists($inmueble, 'optionAppliesToOperation') && !$inmueble->optionAppliesToOperation($optInfo['scope'] ?? 'both')) continue;
        $isActiveOpt = ($inmueble->{$optKey} ?? 'No') === 'Si';
        $alwaysShow = in_array($optKey, ['has_deposit', 'pets_allowed', 'coexistence_manual', 'valid_appraisal'], true);
        if ($alwaysShow || $isActiveOpt) {
            $publicCommercialCards[] = [
                'key' => $optKey,
                'label' => $optInfo['label'],
                'short' => $optInfo['short'],
                'fa_icon' => $optInfo['fa_icon'],
                'value' => $isActiveOpt,
                'always_show' => $alwaysShow,
                'hint' => $optInfo['hint'],
            ];
        }
    }

    // Atributos y Entidades cercanas
    $selInternalIds = array_map('intval', is_array($inmueble->internal_attributes) ? $inmueble->internal_attributes : []);
    $selExternalIds = array_map('intval', is_array($inmueble->external_attributes) ? $inmueble->external_attributes : []);
    $selIndustryIds = array_map('intval', is_array($inmueble->industry_attributes) ? $inmueble->industry_attributes : []);
    $selEntityIds = array_map('intval', is_array($inmueble->entities) ? $inmueble->entities : []);

    $matchedInternal = ($internal_attributes ?? collect())->filter(fn($a) => in_array((int) $a->id, $selInternalIds, true))->values();
    $matchedExternal = ($external_attributes ?? collect())->filter(fn($a) => in_array((int) $a->id, $selExternalIds, true))->values();
    $matchedIndustry = ($industry_attributes ?? collect())->filter(fn($a) => in_array((int) $a->id, $selIndustryIds, true))->values();
    $totalAttrsCount = $matchedInternal->count() + $matchedExternal->count() + $matchedIndustry->count();

    $propLat = is_numeric($inmueble->latitude) ? (float) $inmueble->latitude : null;
    $propLng = is_numeric($inmueble->longitude) ? (float) $inmueble->longitude : null;
    $hasCoords = $propLat !== null && $propLng !== null && ($propLat != 0 || $propLng != 0);

    $matchedEntities = ($entities ?? collect())
        ->filter(fn($e) => in_array((int) $e->id, $selEntityIds, true))
        ->map(function ($e) use ($propLat, $propLng) {
            $distKm = null;
            if ($propLat !== null && $propLng !== null && is_numeric($e->latitude) && is_numeric($e->longitude)) {
                $eLat = (float) $e->latitude;
                $eLng = (float) $e->longitude;
                $dLat = deg2rad($eLat - $propLat);
                $dLng = deg2rad($eLng - $propLng);
                $a = sin($dLat / 2) ** 2 + cos(deg2rad($propLat)) * cos(deg2rad($eLat)) * sin($dLng / 2) ** 2;
                $distKm = 6371.0 * (2 * atan2(sqrt($a), sqrt(max(0, 1 - $a))));
            }
            $e->_distance_km = $distKm;
            return $e;
        })
        ->sortBy(fn($e) => $e->_distance_km !== null ? $e->_distance_km : 999999)
        ->values();

    // Extractor YouTube
    $youtubeEmbedId = null;
    if (!empty($inmueble->link_youtube)) {
        if (preg_match('/(?:youtube\.com\/(?:watch\?.*v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', (string) $inmueble->link_youtube, $ytMatch)) {
            $youtubeEmbedId = $ytMatch[1];
        }
    }

    // QR del inmueble y del agente
    $qrPropertySVGClean = '';
    try {
        $qrSvgRaw = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(135)->margin(1)->generate($propertyUrl);
        $qrPropertySVGClean = preg_replace('/<\?xml.*?\?>\s*/', '', $qrSvgRaw);
    } catch (\Throwable $e) {
        $qrPropertySVGClean = '';
    }

    $agentRouteKey = $agentSlug ?: (optional($agent)->id ?? null);
    $agentUrl = $agentRouteKey ? url('detalle-de-agente', $agentRouteKey) : url('/');
    $qrAgentSVGClean = '';
    if ($agentRouteKey) {
        try {
            $qrAgentSvgRaw = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->margin(1)->generate($agentUrl);
            $qrAgentSVGClean = preg_replace('/<\?xml.*?\?>\s*/', '', $qrAgentSvgRaw);
        } catch (\Throwable $e) {
            $qrAgentSVGClean = '';
        }
    }

    // WhatsApp oficial (+57 3203052255)
    $waOfficialNumber = '573203052255';
    $waDirectText = rawurlencode("Hola {$agentFullname}, me interesa el inmueble con código {$inmueble->code} ({$inmueble->title}). Enlace: {$propertyUrl}");
    $waDirectUrl = "https://wa.me/{$waOfficialNumber}?text={$waDirectText}";

    $waShareLines = [
        "🏡 *{$inmueble->title}*",
        "• Código: {$inmueble->code}",
        "• Categoría / Estado: " . trim("{$categoryName} - {$statusName}", ' -'),
        "• Ubicación: " . ($locationSummary ?: 'Consultar'),
        "• Precio: {$primaryPriceDisplay}",
        "• Área Total: " . ($inmueble->total_area ?? '-') . " {$areaSymbol} | Alcobas: " . ($inmueble->bedrooms ?? 0) . " | Baños: " . ($inmueble->bathrooms ?? 0),
        "• " . ($agentsCount > 1 ? "Agentes" : "Agente") . ": {$allAgentNamesStr}",
        "",
        "Ver fotos y ficha completa aquí: {$propertyUrl}?shared=whatsapp",
    ];
    $waShareUrl = 'https://api.whatsapp.com/send?text=' . rawurlencode(implode("\n", $waShareLines));

    $hasDescription = !empty(trim(strip_tags((string) $inmueble->description)));
    $hasInventory = !empty(trim(strip_tags((string) $inmueble->inventory)));
    $hasRequirements = !empty(trim(strip_tags((string) $inmueble->requirements)));
    $hasVideos = $hasMainVideo || $youtubeEmbedId || !empty($inmueble->link_facebook);
    $hasMaps = !empty($inmueble->map_code) || $hasCoords;
    $minVisitDate = date('Y-m-d', strtotime('+1 day'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>{{ $inmueble->title . ' - ' . config('app.name') }}</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $cleanMetaDesc }}" />
    <meta name="keywords" content="{{ $seoPropKeywords }}" />
    <meta name="subject" content="{{ $inmueble->title }}" />
    <meta name="author" content="Consulta Mis Inmuebles S.A.S." />
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="googlebot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="google-adsense-account" content="ca-pub-2525109382075091" />
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa" />
    <meta name="theme-color" content="#1b5e20" />
    <meta name="language" content="es-CO" />
    <meta name="geo.placename" content="{{ $cityName ?: 'Ibagué' }}" />
    @if($hasCoords)
        <meta name="ICBM" content="{{ $inmueble->latitude . ', ' . $inmueble->longitude }}" />
        <meta name="geo.position" content="{{ $inmueble->latitude . ';' . $inmueble->longitude }}" />
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com" />
    <link rel="dns-prefetch" href="//www.googletagmanager.com" />

    {{-- Open Graph --}}
    <meta property="fb:app_id" content="131647651863800" />
    <meta property="og:locale" content="es_CO" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ config('app.name') }}" />
    <meta property="og:title" content="{{ $inmueble->title }}" />
    <meta property="og:description" content="{{ $cleanMetaDesc }}" />
    <meta property="og:url" content="{{ $propertyUrl }}" />
    <meta property="og:image" content="{{ $ogPhotoUrl }}" />
    <meta property="og:image:secure_url" content="{{ $ogPhotoUrl }}" />
    <meta property="og:image:alt" content="{{ $inmueble->title }} — Cód. {{ $inmueble->code }} | Consulta Mis Inmuebles" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="article:author" content="{{ $allAgentNamesStr }}" />
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles" />
    <meta property="article:published_time" content="{{ $inmueble->created_at }}" />
    <meta property="article:modified_time" content="{{ $inmueble->updated_at }}" />

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $inmueble->title }}" />
    <meta name="twitter:description" content="{{ $cleanMetaDesc }}" />
    <meta name="twitter:image" content="{{ $ogPhotoUrl }}" />
    <meta name="twitter:image:alt" content="{{ $inmueble->title }} — Cód. {{ $inmueble->code }}" />
    <meta name="twitter:creator" content="@InmueblesCMI" />
    <meta name="twitter:site" content="@InmueblesCMI" />

    @php
        $propGscVerify = class_exists(\App\Services\GoogleSearchConsoleService::class)
            ? \App\Services\GoogleSearchConsoleService::getVerificationToken()
            : '';
    @endphp
    @if($propGscVerify !== '')
    <meta name="google-site-verification" content="{{ $propGscVerify }}" />
    @endif
    <link rel="canonical" href="{{ $propertyUrl }}" />
    <link rel="alternate" hreflang="es-CO" href="{{ $propertyUrl }}" />
    <link rel="alternate" hreflang="x-default" href="{{ $propertyUrl }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091" crossorigin="anonymous"></script>

    @php
        $ldSeller = [
            '@type' => 'RealEstateAgent',
            'name' => 'Consulta Mis Inmuebles S.A.S.',
            'url' => 'https://consultamisinmuebles.com/',
            'telephone' => '+573203052255',
        ];
        $ldBaseOffer = [
            '@type' => 'Offer',
            'url' => $propertyUrl,
            'priceCurrency' => $currencyIso ?: 'COP',
            'availability' => 'https://schema.org/InStock',
            'seller' => $ldSeller,
        ];
        $ldOffers = [];
        if ($showSalePriceBox) {
            $ldOffers[] = array_merge($ldBaseOffer, [
                'name' => 'Precio de Venta',
                'price' => (float) $inmueble->sale_price,
                'businessFunction' => 'http://purl.org/goodrelations/v1#Sell',
            ]);
        }
        if ($showRentalPriceBox) {
            $ldOffers[] = array_merge($ldBaseOffer, [
                'name' => 'Canon de Arriendo Mensual',
                'price' => (float) $inmueble->rental_price,
                'businessFunction' => 'http://purl.org/goodrelations/v1#LeaseOut',
            ]);
        }
        if (empty($ldOffers)) {
            $ldOffers[] = $ldBaseOffer;
        }
        $ldListing = [
            '@type' => 'RealEstateListing',
            'name' => (string) $inmueble->title,
            'description' => (string) $cleanMetaDesc,
            'url' => $propertyUrl,
            'image' => $ogPhotoUrl,
            'datePosted' => optional($inmueble->created_at)->toIso8601String(),
            'offers' => count($ldOffers) === 1 ? $ldOffers[0] : $ldOffers,
            'contentLocation' => [
                '@type' => 'Place',
                'name' => $locationSummary ?: ($cityName ?: 'Ibagué, Tolima'),
                'address' => array_filter([
                    '@type' => 'PostalAddress',
                    'streetAddress' => $neighborhoodName ?: null,
                    'addressLocality' => $cityName ?: 'Ibagué',
                    'addressRegion' => $stateName ?: 'Tolima',
                    'addressCountry' => 'CO',
                ]),
            ],
        ];
        if ($hasCoords) {
            $ldListing['contentLocation']['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $inmueble->latitude,
                'longitude' => (float) $inmueble->longitude,
            ];
        }
        if (!empty($inmueble->total_area) && is_numeric($inmueble->total_area)) {
            $ldListing['floorSize'] = ['@type' => 'QuantitativeValue', 'value' => (float) $inmueble->total_area, 'unitText' => $areaSymbol ?: 'm²'];
        }
        if (!empty($inmueble->bedrooms) && is_numeric($inmueble->bedrooms)) {
            $ldListing['numberOfRooms'] = (int) $inmueble->bedrooms;
        }
        if (!empty($inmueble->bathrooms) && is_numeric($inmueble->bathrooms)) {
            $ldListing['numberOfBathroomsTotal'] = (int) $inmueble->bathrooms;
        }
        $ldBreadcrumbs = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => 'https://consultamisinmuebles.com/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $isRentalOp && !$isSaleOp ? 'Inmuebles en Arriendo' : 'Inmuebles en Venta', 'item' => $isRentalOp && !$isSaleOp ? 'https://consultamisinmuebles.com/inmuebles-en-arriendo' : 'https://consultamisinmuebles.com/inmuebles-en-venta'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => (string) $inmueble->title, 'item' => $propertyUrl],
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode(['@context' => 'https://schema.org', '@graph' => [$ldListing, $ldBreadcrumbs]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>

    @include('theme.frontoffice.layouts.includes.head')
    @include('theme.frontoffice.layouts.includes.property-card-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/magnific-popup/magnific-popup.css') }}">

    <style>
        /* =====================================================================
           CMI DETALLE DE INMUEBLE — FULL-WIDTH EXECUTIVE EDITION 2026
           Sin columna lateral redundante · Cero duplicaciones · 100% Responsivo
           ===================================================================== */
        body.cmi-detail-body {
            background: #f4f7f5;
            color: #1e293b;
            overflow-x: clip;
        }
        .cmi-detail-page {
            color: #1e293b;
            font-size: 14px;
            line-height: 1.62;
            padding-top: 14px;
            padding-bottom: 42px;
            width: 100%;
            max-width: 100%;
        }
        .cmi-detail-page a { transition: all 0.18s ease; }

        /* Barra superior: Breadcrumb + Navegación rápida de anclas */
        .cmi-top-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 16px;
            margin-bottom: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            max-width: 100%;
        }
        .cmi-top-crumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
            min-width: 0;
            max-width: 100%;
        }
        .cmi-top-crumb a { color: #1b5e20 !important; text-decoration: none; }
        .cmi-top-crumb a:hover { text-decoration: underline; }
        .cmi-jump-nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            max-width: 100%;
        }
        .cmi-jump-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #1e293b !important;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none !important;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .cmi-jump-pill:hover {
            background: #1b5e20;
            border-color: #1b5e20;
            color: #ffffff !important;
        }
        .cmi-jump-pill.is-cta {
            background: #1b5e20;
            border-color: #14532d;
            color: #ffffff !important;
        }
        .cmi-jump-pill.is-cta:hover { background: #14532d; }
        @media (max-width: 767px) {
            .cmi-detail-page { padding-top: 10px; padding-bottom: 28px; }
            .cmi-top-strip { padding: 9px 12px; margin-bottom: 12px; gap: 8px; }
            .cmi-top-crumb { font-size: 11.8px; }
            .cmi-jump-nav {
                flex-wrap: nowrap;
                overflow-x: auto;
                width: 100%;
                padding-bottom: 2px;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .cmi-jump-nav::-webkit-scrollbar { display: none; }
            .cmi-jump-pill { padding: 5px 10px; font-size: 11.5px; }
        }

        /* Tarjetas maestras */
        .cmi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            scroll-margin-top: 110px;
            min-width: 0;
            max-width: 100%;
            box-sizing: border-box;
        }
        @media (max-width: 600px) { .cmi-card { padding: 14px; border-radius: 12px; margin-bottom: 16px; } }
        .cmi-card-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px 10px;
            margin: 0 0 16px;
            padding-bottom: 11px;
            border-bottom: 2px solid #f1f5f9;
            font-size: 19px;
            font-weight: 800;
            color: #14532d;
            overflow-wrap: break-word;
        }
        @media (max-width: 600px) { .cmi-card-title { font-size: 16.5px; margin-bottom: 13px; } }
        .cmi-card-title .cmi-title-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }
        .cmi-card-title .fa { color: #6EB04F; font-size: 18px; flex-shrink: 0; }
        .cmi-count-pill {
            background: #ecfdf5;
            color: #14532d;
            border: 1px solid #bbf7d0;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        /* ==================== SECCIÓN 1: SHOWCASE FULL-WIDTH (GALERÍA + PANEL CONVERSIÓN) ==================== */
        .cmi-showcase-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(340px, 1fr);
            gap: 22px;
            align-items: start;
            margin-bottom: 22px;
            width: 100%;
            max-width: 100%;
        }
        .cmi-showcase-grid > *,
        .cmi-split-2col > *,
        .cmi-maps-grid > *,
        .cmi-contact-unified > *,
        .cmi-social-grid > * {
            min-width: 0;
            max-width: 100%;
        }
        @media (max-width: 1080px) {
            .cmi-showcase-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
        }

        .cmi-badges-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
            max-width: 100%;
        }
        .cmi-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.8px;
            font-weight: 700;
            max-width: 100%;
        }
        @media (max-width: 600px) {
            .cmi-badge { padding: 3px 8px; font-size: 11px; }
        }
        .cmi-badge-primary { background: #1b5e20; color: #ffffff; }
        .cmi-badge-green { background: #6EB04F; color: #ffffff; }
        .cmi-badge-dark { background: #0f172a; color: #ffffff; }
        .cmi-badge-amber { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .cmi-badge-blue { background: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
        .cmi-badge-soft { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }

        .cmi-hero-title {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.24;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        @media (max-width: 600px) { .cmi-hero-title { font-size: 18.5px; line-height: 1.28; } }
        .cmi-hero-location {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 14px;
            color: #475569;
            font-size: 13px;
            margin-bottom: 12px;
            max-width: 100%;
        }
        .cmi-hero-location > span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            min-width: 0;
            overflow-wrap: break-word;
        }
        .cmi-hero-location .fa { color: #6EB04F; flex-shrink: 0; }
        @media (max-width: 600px) {
            .cmi-hero-location { font-size: 12px; gap: 5px 10px; }
        }

        /* Slider moderno de fotos */
        .cmi-slider-stage {
            position: relative;
            width: 100%;
            max-width: 100%;
            height: 485px;
            background: #0f172a;
            border-radius: 12px;
            overflow: hidden;
            user-select: none;
            touch-action: pan-y;
        }
        @media (max-width: 991px) { .cmi-slider-stage { height: 390px; } }
        @media (max-width: 767px) { .cmi-slider-stage { height: 270px; border-radius: 10px; } }
        @media (max-width: 420px) { .cmi-slider-stage { height: 235px; } }
        .cmi-slider-track {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.34s cubic-bezier(0.22, 0.61, 0.36, 1);
            will-change: transform;
        }
        .cmi-slide-item {
            position: relative;
            flex: 0 0 100%;
            width: 100%;
            min-width: 100%;
            max-width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            overflow: hidden;
        }
        .cmi-slide-item.is-loading::after {
            content: "";
            position: absolute;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.22);
            border-top-color: #86efac;
            animation: cmiSpin 0.75s linear infinite;
            z-index: 2;
        }
        @keyframes cmiSpin {
            to { transform: rotate(360deg); }
        }
        .cmi-slide-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            cursor: zoom-in;
            transition: opacity 0.2s ease;
        }
        .cmi-slide-item.is-loading img {
            opacity: 0;
        }
        .cmi-slider-topbar {
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            z-index: 6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            pointer-events: none;
        }
        .cmi-gallery-counter,
        .cmi-gallery-zoom-btn {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(15, 23, 42, 0.84);
            backdrop-filter: blur(4px);
            color: #ffffff;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.18);
            white-space: nowrap;
        }
        @media (max-width: 600px) {
            .cmi-gallery-counter,
            .cmi-gallery-zoom-btn { padding: 4px 10px; font-size: 11px; }
        }
        .cmi-gallery-counter .fa { color: #86efac; }
        .cmi-gallery-zoom-btn { cursor: pointer; }
        .cmi-gallery-zoom-btn:hover { background: #1b5e20; border-color: #6EB04F; }

        .cmi-slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 6;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(15, 23, 42, 0.72);
            color: #ffffff;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.32);
        }
        .cmi-slider-arrow:hover { background: #1b5e20; border-color: #6EB04F; }
        .cmi-slider-arrow.is-prev { left: 12px; }
        .cmi-slider-arrow.is-next { right: 12px; }
        @media (max-width: 600px) {
            .cmi-slider-arrow { width: 34px; height: 34px; font-size: 15px; }
            .cmi-slider-arrow.is-prev { left: 8px; }
            .cmi-slider-arrow.is-next { right: 8px; }
        }
        .cmi-slider-thumbs {
            display: flex;
            gap: 8px;
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior-x: contain;
            padding: 10px 2px 4px;
            scrollbar-width: thin;
            scrollbar-color: #6EB04F #f1f5f9;
        }
        .cmi-thumb-btn {
            flex: 0 0 auto;
            width: 82px;
            height: 58px;
            padding: 0;
            border: 2px solid transparent;
            border-radius: 8px;
            overflow: hidden;
            background: #0f172a;
            cursor: pointer;
            opacity: 0.62;
        }
        @media (max-width: 600px) {
            .cmi-slider-thumbs { gap: 6px; padding-top: 8px; }
            .cmi-thumb-btn { width: 66px; height: 48px; border-radius: 7px; }
        }
        .cmi-thumb-btn:hover { opacity: 0.92; }
        .cmi-thumb-btn.is-active {
            opacity: 1;
            border-color: #6EB04F;
            box-shadow: 0 0 0 2px rgba(110, 176, 79, 0.28);
        }
        .cmi-thumb-btn img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* Lightbox */
        .cmi-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(15, 23, 42, 0.94);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .cmi-lightbox.is-open { display: flex; }
        .cmi-lightbox-img { max-width: 92vw; max-height: 84vh; object-fit: contain; border-radius: 8px; }
        .cmi-lightbox-close {
            position: fixed; top: 18px; right: 22px; width: 42px; height: 42px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.3); background: rgba(15,23,42,0.8); color: #fff;
            font-size: 22px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; z-index: 100001;
        }
        .cmi-lightbox-close:hover { background: #dc2626; }
        .cmi-lightbox-counter {
            position: fixed; top: 22px; left: 22px; background: rgba(15,23,42,0.82); color: #fff;
            padding: 6px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; z-index: 100001;
        }

        /* Panel Derecho de Decisión y Conversión (Above the Fold) */
        .cmi-decision-card {
            background: #ffffff;
            border: 1px solid #d1e7d6;
            border-top: 4px solid #1b5e20;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 8px 26px rgba(15, 23, 42, 0.07);
            position: sticky;
            top: 96px;
        }
        @media (max-width: 1080px) { .cmi-decision-card { position: static; } }
        @media (max-width: 600px) {
            .cmi-decision-card { padding: 15px; border-radius: 12px; }
            .cmi-price-main { font-size: 21px; }
            .cmi-mini-specs { gap: 6px; }
            .cmi-spec-tile { padding: 8px 4px; }
            .cmi-spec-val { font-size: 13px; }
            .cmi-act-btn { font-size: 11.5px; padding: 8px 6px; }
        }
        @media (max-width: 350px) {
            .cmi-mini-specs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        .cmi-price-stack {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }
        .cmi-price-box {
            background: linear-gradient(135deg, #14532d 0%, #1b5e20 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .cmi-price-box.is-sale-dual { background: linear-gradient(135deg, #0f4c81 0%, #0369a1 100%); }
        .cmi-price-box.is-secondary {
            background: #f8fafc;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
        }
        .cmi-price-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            opacity: 0.9;
        }
        .cmi-price-main {
            font-size: 24px;
            font-weight: 900;
            line-height: 1.15;
            margin-top: 2px;
        }
        .cmi-price-old {
            display: block;
            font-size: 12px;
            text-decoration: line-through;
            opacity: 0.78;
        }
        .cmi-price-sub { font-size: 12px; margin-top: 3px; opacity: 0.92; }

        /* 6 Indicadores compactos en el panel superior */
        .cmi-mini-specs {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 14px;
        }
        .cmi-spec-tile {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 9px 6px;
            text-align: center;
        }
        .cmi-spec-tile .fa { color: #1b5e20; font-size: 15px; margin-bottom: 2px; }
        .cmi-spec-val { font-size: 14px; font-weight: 800; color: #0f172a; line-height: 1.15; }
        .cmi-spec-lbl { font-size: 10.5px; color: #64748b; font-weight: 600; margin-top: 2px; }

        /* Botones de conversión y acciones */
        .cmi-cta-primary-stack {
            display: grid;
            grid-template-columns: 1fr;
            gap: 9px;
            margin-bottom: 12px;
        }
        .cmi-btn-big {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none !important;
            border: none;
            cursor: pointer;
        }
        .cmi-btn-wa-big {
            background: #25D366;
            color: #ffffff !important;
            box-shadow: 0 5px 16px rgba(37, 211, 102, 0.28);
        }
        .cmi-btn-wa-big:hover { background: #1ebe5d; color: #ffffff !important; }
        .cmi-btn-visit-big {
            background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
            color: #ffffff !important;
        }
        .cmi-btn-visit-big:hover { background: #14532d; color: #ffffff !important; }

        .cmi-quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
            margin-bottom: 14px;
        }
        .cmi-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none !important;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b !important;
            cursor: pointer;
        }
        .cmi-act-btn:hover { background: #f1f5f9; border-color: #94a3b8; color: #0f172a !important; }
        .cmi-act-btn-pdf { background: #1b5e20; border-color: #14532d; color: #ffffff !important; }
        .cmi-act-btn-pdf:hover { background: #14532d; color: #ffffff !important; }
        .cmi-act-btn-3d { background: linear-gradient(135deg, #0f2d1d, #1b5e20); border-color: #1b5e20; color: #ffffff !important; }
        .cmi-act-btn-3d i { color: #fde68a !important; }
        .cmi-act-btn-sim { background: linear-gradient(135deg, #0369a1, #0f4c81); border-color: #0369a1; color: #ffffff !important; }
        .cmi-act-btn-sim i { color: #fde047 !important; }

        /* Mini tarjeta del agente en el panel superior */
        .cmi-agent-mini-bar {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }
        .cmi-agent-mini-bar img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #6EB04F;
            flex-shrink: 0;
        }
        .cmi-agent-avatars-stack {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
        }
        .cmi-agent-avatars-stack a {
            display: inline-block;
            margin-left: -12px;
        }
        .cmi-agent-avatars-stack a:first-child { margin-left: 0; }
        .cmi-agent-avatars-stack img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 2px #6EB04F;
            background: #ffffff;
        }
        .cmi-coagents-box {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px dashed #cbd5e1;
            text-align: left;
        }
        .cmi-coagent-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 8px;
        }
        .cmi-coagent-item:last-child { margin-bottom: 0; }
        .cmi-coagent-item img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #6EB04F;
            flex-shrink: 0;
        }

        /* ==================== SECCIÓN 2: DESCRIPCIÓN + FICHA TÉCNICA LADO A LADO ==================== */
        .cmi-split-2col {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }
        @media (max-width: 1024px) { .cmi-split-2col { grid-template-columns: minmax(0, 1fr); gap: 16px; } }

        .cmi-kv-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 18px;
            margin: 0;
        }
        @media (max-width: 576px) { .cmi-kv-grid { grid-template-columns: minmax(0, 1fr); } }
        .cmi-kv-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .cmi-kv-row dt { color: #64748b; font-weight: 600; margin: 0; }
        .cmi-kv-row dd { color: #0f172a; font-weight: 700; margin: 0; text-align: right; overflow-wrap: break-word; }

        /* Condiciones Comerciales */
        .cmi-options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 165px), 1fr));
            gap: 8px;
            margin-top: 14px;
        }
        .cmi-opt-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .cmi-opt-pill.is-yes { background: #ecfdf5; border-color: #86efac; }
        .cmi-opt-icon {
            width: 30px; height: 30px; border-radius: 8px; background: #e2e8f0; color: #475569;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 14px;
        }
        .cmi-opt-pill.is-yes .cmi-opt-icon { background: #1b5e20; color: #ffffff; }
        .cmi-opt-text strong { display: block; font-size: 12px; color: #0f172a; line-height: 1.2; }
        .cmi-opt-text span { font-size: 11px; color: #64748b; font-weight: 600; }
        .cmi-opt-pill.is-yes .cmi-opt-text span { color: #15803d; }

        .cmi-richtext { color: #1e293b; font-size: 14.5px; line-height: 1.72; overflow-wrap: break-word; }
        .cmi-richtext p { color: #1e293b; }

        /* ==================== ATRIBUTOS Y ENTIDADES FULL-WIDTH ==================== */
        .cmi-attr-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .cmi-attr-tab {
            display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 999px;
            border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 12.5px; font-weight: 700; cursor: pointer;
        }
        .cmi-attr-tab.active, .cmi-attr-tab:hover { background: #1b5e20; border-color: #14532d; color: #ffffff; }
        .cmi-attr-subtitle { font-size: 15px; font-weight: 800; color: #14532d; margin: 14px 0 10px; }
        .cmi-chip-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 200px), 1fr));
            gap: 8px;
        }
        .cmi-attr-chip {
            display: flex; align-items: flex-start; gap: 8px; padding: 8px 12px; border-radius: 9px;
            background: #f8fafc; border: 1px solid #e2e8f0; font-size: 13px; color: #1e293b; font-weight: 600;
            line-height: 1.35; overflow-wrap: break-word; min-width: 0;
        }
        .cmi-attr-chip .fa { color: #16a34a; margin-top: 3px; flex-shrink: 0; }

        .cmi-entity-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 245px), 1fr));
            gap: 12px;
        }
        .cmi-entity-card {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 11px; padding: 14px;
            display: flex; flex-direction: column; justify-content: space-between; gap: 8px; min-width: 0;
        }
        .cmi-entity-top { display: flex; justify-content: space-between; align-items: center; gap: 6px; }
        .cmi-entity-type { background: #dcfce7; color: #14532d; font-size: 11px; font-weight: 800; padding: 2px 9px; border-radius: 999px; }
        .cmi-entity-dist { font-size: 11.5px; font-weight: 800; color: #0369a1; }
        .cmi-entity-name { margin: 0; font-size: 14.5px; font-weight: 800; color: #0f172a; }
        .cmi-entity-meta { font-size: 12px; color: #475569; }
        .cmi-entity-map-link { font-size: 12px; font-weight: 700; color: #1b5e20 !important; text-decoration: none; }

        /* Planos, Videos y Mapas 2-col */
        .cmi-plans-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 245px), 1fr)); gap: 14px; }
        .cmi-plan-card { border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; background: #fff; text-align: center; }
        .cmi-plan-card img { width: 100%; height: 220px; object-fit: contain; background: #f8fafc; padding: 8px; }
        .cmi-plan-cap { padding: 8px; font-weight: 700; font-size: 13px; color: #14532d; border-top: 1px solid #f1f5f9; }
        .cmi-video-wrap { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 10px; background: #000; }
        .cmi-video-wrap iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
        .cmi-maps-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .cmi-maps-grid.is-single { grid-template-columns: minmax(0, 1fr); }
        @media (max-width: 900px) { .cmi-maps-grid { grid-template-columns: minmax(0, 1fr); } }
        .cmi-map-frame iframe { width: 100% !important; height: 340px !important; border: 0; border-radius: 10px; display: block; }
        @media (max-width: 600px) { .cmi-map-frame iframe { height: 260px !important; } }

        /* ==================== SECCIÓN UNIFICADA AGENTE + FORMULARIO ==================== */
        .cmi-contact-unified {
            display: grid;
            grid-template-columns: minmax(280px, 0.85fr) minmax(0, 1.55fr);
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 991px) { .cmi-contact-unified { grid-template-columns: minmax(0, 1fr); gap: 16px; } }
        .cmi-agent-profile-panel {
            background: linear-gradient(180deg, #f8fafc 0%, #f0fdf4 100%);
            border: 1px solid #bbf7d0;
            border-radius: 13px;
            padding: 20px;
            text-align: center;
        }
        .cmi-agent-avatar {
            width: 124px; height: 124px; object-fit: cover; border-radius: 50%;
            border: 4px solid #6EB04F; display: block; margin: 0 auto 12px;
            box-shadow: 0 6px 18px rgba(27, 94, 32, 0.16);
        }
        .cmi-form-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 22px 24px;
        }
        @media (max-width: 600px) { .cmi-form-panel { padding: 16px; } }
        .cmi-form-panel .form-control {
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            box-shadow: none;
            color: #0f172a;
            height: 42px;
            background: #ffffff;
        }
        .cmi-form-panel .form-control:focus {
            border-color: #1b5e20;
            box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.12);
        }
        .cmi-form-panel textarea.form-control { height: auto; }
        .cmi-form-panel label { color: #1e293b; font-weight: 700; font-size: 13px; }
        .cmi-cal-toggle-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 10px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            margin-bottom: 12px;
            cursor: pointer;
        }
        .cmi-cal-toggle-box input { margin-top: 3px; width: 17px; height: 17px; accent-color: #1b5e20; flex-shrink: 0; }
        .cmi-habeas-box {
            padding: 12px 14px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            margin-bottom: 14px;
            font-size: 12.5px;
            color: #334155;
            line-height: 1.5;
        }
        .cmi-habeas-box label {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-weight: 600 !important;
            margin: 0;
            cursor: pointer;
        }
        .cmi-habeas-box input { margin-top: 3px; width: 17px; height: 17px; accent-color: #1b5e20; flex-shrink: 0; }
        .cmi-submit-unified {
            background: linear-gradient(135deg, #14532d 0%, #1b5e20 100%) !important;
            border: 1px solid #14532d !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            font-size: 15px !important;
            border-radius: 11px !important;
            padding: 13px 24px !important;
            width: 100%;
            box-shadow: 0 6px 18px rgba(27, 94, 32, 0.28);
            cursor: pointer;
        }
        .cmi-submit-unified:hover { background: #0f3f21 !important; color: #ffffff !important; }
        .cmi-submit-unified.is-blocked,
        .cmi-submit-unified:disabled {
            background: #64748b !important;
            border-color: #475569 !important;
            color: #ffffff !important;
            box-shadow: none !important;
            cursor: not-allowed !important;
            opacity: 0.82;
        }
        .cmi-avail-box {
            margin-top: 10px;
            padding: 10px 13px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 12.5px;
            line-height: 1.45;
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }
        .cmi-avail-box > i { margin-top: 2px; font-size: 15px; flex-shrink: 0; }
        .cmi-avail-box.is-loading { background: #f8fafc; border-color: #cbd5e1; color: #334155; }
        .cmi-avail-box.is-ok { background: #ecfdf5; border-color: #86efac; color: #14532d; }
        .cmi-avail-box.is-shared { background: #f0fdf4; border-color: #22c55e; color: #14532d; box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.14); }
        .cmi-avail-box.is-suggest { background: #eff6ff; border-color: #93c5fd; color: #1e3a8a; }
        .cmi-avail-box.is-conflict { background: #fef2f2; border-color: #fca5a5; color: #991b1b; box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.12); }
        .cmi-unify-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 7px;
            padding: 5px 11px;
            border-radius: 7px;
            border: 1px solid #14532d;
            background: #1b5e20;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }
        .cmi-unify-btn:hover { background: #14532d; }
        .cmi-slots-wrap {
            margin-top: 10px;
            padding-top: 9px;
            border-top: 1px dashed #d1e7d6;
        }
        .cmi-slots-head {
            font-size: 11.5px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
        }
        .cmi-slots-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .cmi-slot-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .cmi-slot-chip:hover { border-color: #1b5e20; background: #ecfdf5; color: #14532d; }
        .cmi-slot-chip.is-same-prop {
            background: #ecfdf5;
            border-color: #16a34a;
            color: #14532d;
            font-weight: 800;
        }
        .cmi-slot-chip.is-selected {
            background: #1b5e20 !important;
            border-color: #14532d !important;
            color: #ffffff !important;
        }
        .cmi-busy-badges {
            margin-top: 6px;
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .cmi-busy-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            font-size: 11px;
            font-weight: 700;
        }
        .cmi-cal-toggle-box.is-disabled {
            opacity: 0.55;
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* ==================== SECCIÓN REDES SOCIALES 3 COLUMNAS (FB + IG + TIKTOK) ==================== */
        .cmi-social-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            align-items: stretch;
        }
        @media (max-width: 1120px) { .cmi-social-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 720px) { .cmi-social-grid { grid-template-columns: minmax(0, 1fr); } }
        .cmi-social-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-width: 0;
            max-width: 100%;
        }
        .cmi-social-body .fb-page,
        .cmi-social-body .fb-page > span,
        .cmi-social-body .fb-page iframe,
        .cmi-social-body .tiktok-embed,
        .cmi-social-body .tiktok-embed iframe {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }
        .cmi-social-head {
            padding: 13px 16px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .cmi-social-head.is-fb { background: linear-gradient(135deg, #1877F2, #0d47a1); }
        .cmi-social-head.is-ig { background: linear-gradient(135deg, #833AB4, #FD1D1D 55%, #F77737); }
        .cmi-social-head.is-tt { background: linear-gradient(135deg, #0f172a, #1e293b); }
        .cmi-social-head strong { font-size: 14.5px; font-weight: 800; display: flex; align-items: center; gap: 8px; }
        .cmi-social-follow {
            padding: 4px 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff !important;
            font-size: 11.5px;
            font-weight: 800;
            text-decoration: none !important;
            white-space: nowrap;
        }
        .cmi-social-follow:hover { background: rgba(255, 255, 255, 0.3); }
        .cmi-social-body {
            padding: 12px;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 410px;
            background: #ffffff;
            overflow: hidden;
        }
        .cmi-ig-embed {
            width: 100%;
            height: 410px;
            border: 0;
            border-radius: 8px;
        }

        @media print {
            .navigation, .cmi-top-strip, .cmi-cta-primary-stack, .cmi-quick-actions-grid, #contact-agent, #similar-properties, #social-community, footer { display: none !important; }
        }
    </style>
</head>

<body class="page-sub-page page-property-detail cmi-fullwidth-page cmi-detail-body" id="page-top">
    <div id="fb-root"></div>
    <div class="wrapper">
        <div class="navigation">
            <div class="secondary-navigation" style="background-color: #000000;">
                <div class="container">
                    <div class="contact">
                        @include('theme.frontoffice.layouts.includes.contact')
                    </div>
                    <div class="user-area">
                        @include('theme.frontoffice.layouts.includes.actions')
                        @include('theme.frontoffice.layouts.includes.language-bar')
                    </div>
                </div>
            </div>
            <div class="container">
                @include('theme.frontoffice.layouts.includes.header')
            </div>
        </div>

        <main id="page-content" class="cmi-detail-page">
            <div class="cmi-fluid">

                {{-- BARRA SUPERIOR: MIGAS DE PAN + ANCLAS RÁPIDAS --}}
                <div class="cmi-top-strip">
                    <nav class="cmi-top-crumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <a href="{{ $isRentalOp && !$isSaleOp ? route('frontoffice.index.inmuebles-en-arriendo') : ($isSaleOp && !$isRentalOp ? route('frontoffice.index.inmuebles-en-venta') : route('frontoffice.inmuebles.index')) }}">
                            {{ $isRentalOp && !$isSaleOp ? 'Arriendos' : ($isSaleOp && !$isRentalOp ? 'Ventas' : 'Inmuebles') }}
                        </a>
                        @if($cityName)
                            <span>/</span>
                            <a href="{{ route('frontoffice.consulta-de-inmuebles.search', ['city_id' => $inmueble->city_code]) }}">{{ $cityName }}</a>
                        @endif
                        <span>/</span>
                        <strong style="color:#0f172a;">Código {{ $inmueble->code }}</strong>
                    </nav>

                    <div class="cmi-jump-nav" role="navigation" aria-label="Secciones del inmueble">
                        <a href="#property-overview" class="cmi-jump-pill"><i class="fa fa-list-alt"></i> Ficha</a>
                        <a href="#credit-simulators" class="cmi-jump-pill"><i class="fa fa-calculator"></i> Simuladores ({{ $simCountBadge }})</a>
                        @if($totalAttrsCount > 0)
                            <a href="#property-features" class="cmi-jump-pill"><i class="fa fa-check-circle"></i> Características</a>
                        @endif
                        @if($hasMaps)
                            <a href="#property-map" class="cmi-jump-pill"><i class="fa fa-map-marker"></i> Mapa</a>
                        @endif
                        <a href="#similar-properties" class="cmi-jump-pill"><i class="fa fa-th-large"></i> Similares</a>
                        <a href="#contact-agent" class="cmi-jump-pill is-cta"><i class="fa fa-calendar-check-o"></i> Agendar Visita</a>
                    </div>
                </div>

                {{-- ==================== 1. ABOVE-THE-FOLD SHOWCASE (GALERÍA + PANEL DE DECISIÓN) ==================== --}}
                <section class="cmi-showcase-grid" aria-label="Galería y resumen principal">
                    {{-- Columna izquierda (62%): Título + Slider + Miniaturas --}}
                    <div class="cmi-card" style="margin-bottom:0;padding:18px;">
                        <div class="cmi-badges-row">
                            <span class="cmi-badge cmi-badge-dark"><i class="fa fa-barcode"></i> Cód. {{ $inmueble->code }}</span>
                            @if($isDualOp)
                                <span class="cmi-badge" style="background:linear-gradient(135deg,#0369a1,#15803d);color:#fff;">
                                    <i class="fa fa-exchange"></i> {{ $statusName ?: 'Venta y Arriendo' }}
                                </span>
                            @elseif($statusName)
                                <span class="cmi-badge cmi-badge-primary"><i class="fa fa-tag"></i> {{ $statusName }}</span>
                            @endif
                            @if($categoryName)
                                <span class="cmi-badge cmi-badge-green"><i class="fa fa-building"></i> {{ $categoryName }}</span>
                            @endif
                            @if($conditionName)
                                <span class="cmi-badge cmi-badge-soft">{{ $conditionName }}</span>
                            @endif
                            @if($inmueble->exclusive === 'Si')
                                <span class="cmi-badge cmi-badge-amber"><i class="fa fa-star"></i> Exclusivo</span>
                            @endif
                            @if($inmueble->featured === 'Si')
                                <span class="cmi-badge cmi-badge-amber"><i class="fa fa-bolt"></i> Destacado</span>
                            @endif
                            @if(($inmueble->pets_allowed ?? 'No') === 'Si')
                                <span class="cmi-badge cmi-badge-blue"><i class="fa fa-paw"></i> Pet Friendly</span>
                            @endif
                            @if($isSaleOp && ($inmueble->valid_appraisal ?? 'No') === 'Si')
                                <span class="cmi-badge cmi-badge-blue"><i class="fa fa-line-chart"></i> Avalúo Vigente</span>
                            @endif
                        </div>

                        <h1 class="cmi-hero-title">{{ $inmueble->title }}</h1>

                        <div class="cmi-hero-location">
                            @if($locationSummary)
                                <span><i class="fa fa-map-marker"></i> <strong>{{ $locationSummary }}</strong></span>
                            @endif
                            @if($complexName)
                                <span><i class="fa fa-building-o"></i> {{ trim($typeComplexName . ' ' . $complexName) }}</span>
                            @endif
                            <span><i class="fa fa-calendar"></i> {{ $inmueble->createdData() }}</span>
                            <span><i class="fa fa-eye"></i> <strong>{{ number_format((int) ($inmueble->views ?? 0), 0, ',', '.') }}</strong> vistas</span>
                        </div>

                        <div class="cmi-slider-stage" id="cmiPhotoSlider" data-total="{{ $totalGalleryCount }}">
                            <div class="cmi-slider-topbar">
                                <span class="cmi-gallery-counter" id="cmiGalleryCounter">
                                    <i class="fa fa-camera"></i>
                                    <span id="cmiSlideCurrent">1</span> / {{ $totalGalleryCount }} {{ $totalGalleryCount === 1 ? 'foto' : 'fotos' }}
                                </span>
                                <button type="button" class="cmi-gallery-zoom-btn" id="cmiOpenLightboxBtn" title="Ver en pantalla completa">
                                    <i class="fa fa-expand"></i> Ampliar
                                </button>
                            </div>

                            @if($totalGalleryCount > 1)
                                <button type="button" class="cmi-slider-arrow is-prev" id="cmiSliderPrev" aria-label="Foto anterior">
                                    <i class="fa fa-chevron-left"></i>
                                </button>
                                <button type="button" class="cmi-slider-arrow is-next" id="cmiSliderNext" aria-label="Foto siguiente">
                                    <i class="fa fa-chevron-right"></i>
                                </button>
                            @endif

                            <div class="cmi-slider-track" id="cmiSliderTrack">
                                @foreach ($sliderUrls as $idxSlide => $slideSrc)
                                    @php $isEagerSlide = $idxSlide < 3; @endphp
                                    <div class="cmi-slide-item {{ $isEagerSlide ? '' : 'is-loading' }}" data-slide-index="{{ $idxSlide }}">
                                        <img
                                            @if($isEagerSlide)
                                                src="{{ $slideSrc }}"
                                                loading="eager"
                                            @else
                                                src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                                                data-src="{{ $slideSrc }}"
                                            @endif
                                            data-fallback="{{ $idxSlide === 0 ? $defaultPhoto : $mainPhotoUrl }}"
                                            onerror="var fb=this.getAttribute('data-fallback');if(fb&&this.src!==fb){this.onerror=null;this.src=fb;}if(this.parentNode)this.parentNode.classList.remove('is-loading');"
                                            alt="{{ $inmueble->title }} - Foto {{ $idxSlide + 1 }} | {{ config('app.name') }}"
                                            fetchpriority="{{ $idxSlide === 0 ? 'high' : 'auto' }}"
                                            decoding="async" />
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if($totalGalleryCount > 1)
                            <div class="cmi-slider-thumbs" id="cmiSliderThumbs">
                                @foreach ($sliderUrls as $idxThumb => $thumbSrc)
                                    <button type="button" class="cmi-thumb-btn {{ $idxThumb === 0 ? 'is-active' : '' }}" data-go-slide="{{ $idxThumb }}" aria-label="Ver foto {{ $idxThumb + 1 }}">
                                        <img src="{{ $thumbSrc }}"
                                            onerror="this.onerror=null;this.src='{{ $mainPhotoUrl }}';"
                                            alt="Miniatura {{ $idxThumb + 1 }}" loading="lazy" />
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Columna derecha (38%): Panel Ejecutivo de Precios, Especificaciones y Conversión --}}
                    <aside class="cmi-decision-card" aria-label="Resumen de precio y acciones rápidas">
                        @if($isDualOp)
                            <div style="display:flex;align-items:center;gap:8px;padding:8px 11px;border-radius:9px;margin-bottom:11px;background:linear-gradient(135deg,#f0f9ff,#ecfdf5);border:1px solid #bae6fd;color:#0c4a6e;font-size:12px;font-weight:700;">
                                <i class="fa fa-exchange" style="color:#0284c7;"></i>
                                <span><strong>Disponibilidad Dual:</strong> Venta y Arriendo simultáneos.</span>
                            </div>
                        @endif

                        <div class="cmi-price-stack">
                            @if($showSalePriceBox)
                                <div class="cmi-price-box {{ $isDualOp ? 'is-sale-dual' : '' }}">
                                    <div class="cmi-price-label"><i class="fa fa-home"></i> Precio de Venta</div>
                                    @if($hasSalePriceOld)
                                        <span class="cmi-price-old">{{ $currencySymbol }} {{ $inmueble->money_sale_price_old() }} {{ $currencyIso }}</span>
                                    @endif
                                    <div class="cmi-price-main">{{ $currencySymbol }} {{ $inmueble->money_sale_price() }} <small style="font-size:12.5px;color:#e0f2fe;">{{ $currencyIso }}</small></div>
                                    @if($inmueble->negotiable === 'Si')
                                        <div class="cmi-price-sub"><i class="fa fa-check-circle"></i> Precio negociable</div>
                                    @endif
                                </div>
                            @endif

                            @if($showRentalPriceBox)
                                <div class="cmi-price-box">
                                    <div class="cmi-price-label"><i class="fa fa-key"></i> Canon de Arriendo</div>
                                    @if($hasRentalPriceOld)
                                        <span class="cmi-price-old">{{ $currencySymbol }} {{ $inmueble->money_rental_price_old() }} {{ $currencyIso }}</span>
                                    @endif
                                    <div class="cmi-price-main">{{ $currencySymbol }} {{ $inmueble->money_rental_price() }} <small style="font-size:12.5px;color:#dcfce7;">{{ $currencyIso }}/mes</small></div>
                                    @if($inmueble->admin_included === 'Si')
                                        <div class="cmi-price-sub"><i class="fa fa-check-circle"></i> Administración incluida</div>
                                    @endif
                                </div>
                            @endif

                            @if(!$showSalePriceBox && !$showRentalPriceBox)
                                <div class="cmi-price-box">
                                    <div class="cmi-price-label">Precio del Inmueble</div>
                                    <div class="cmi-price-main">Consultar con el agente</div>
                                </div>
                            @endif

                            @if($hasAdminPrice || $showSwapPriceBox)
                                <div style="display:grid;grid-template-columns:{{ ($hasAdminPrice && $showSwapPriceBox) ? '1fr 1fr' : '1fr' }};gap:8px;">
                                    @if($hasAdminPrice)
                                        <div class="cmi-price-box is-secondary">
                                            <div class="cmi-price-label" style="color:#64748b;">Administración</div>
                                            <div style="font-size:15px;font-weight:800;color:#0f172a;">{{ $currencySymbol }} {{ $inmueble->money_administration_price() }}</div>
                                            <div style="font-size:11px;color:#15803d;font-weight:700;">{{ $isRentalOp ? ($inmueble->admin_included === 'Si' ? 'Incluida' : 'Adicional') : 'Cuota PH/mes' }}</div>
                                        </div>
                                    @endif
                                    @if($showSwapPriceBox)
                                        <div class="cmi-price-box is-secondary">
                                            <div class="cmi-price-label" style="color:#64748b;">Valor Permuta</div>
                                            <div style="font-size:15px;font-weight:800;color:#0f172a;">{{ $currencySymbol }} {{ $inmueble->money_swap_price() }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- 6 Especificaciones clave arriba del pliegue --}}
                        <div class="cmi-mini-specs">
                            <div class="cmi-spec-tile" title="{{ $areaUnitName }}">
                                <i class="fa fa-expand"></i>
                                <div class="cmi-spec-val">{{ $inmueble->total_area ?: ($inmueble->area ?: '-') }} {{ $areaSymbol }}</div>
                                <div class="cmi-spec-lbl">Área Total</div>
                            </div>
                            <div class="cmi-spec-tile">
                                <i class="fa fa-bed"></i>
                                <div class="cmi-spec-val">{{ $inmueble->bedrooms ?? 0 }}</div>
                                <div class="cmi-spec-lbl">Alcobas</div>
                            </div>
                            <div class="cmi-spec-tile">
                                <i class="fa fa-tint"></i>
                                <div class="cmi-spec-val">{{ $inmueble->bathrooms ?? 0 }}</div>
                                <div class="cmi-spec-lbl">Baños</div>
                            </div>
                            <div class="cmi-spec-tile">
                                <i class="fa fa-car"></i>
                                <div class="cmi-spec-val">{{ $inmueble->garages ?? 0 }}</div>
                                <div class="cmi-spec-lbl">Garajes</div>
                            </div>
                            <div class="cmi-spec-tile">
                                <i class="fa fa-signal"></i>
                                <div class="cmi-spec-val">{{ $stratumName ?: '-' }}</div>
                                <div class="cmi-spec-lbl">Estrato</div>
                            </div>
                            <div class="cmi-spec-tile">
                                <i class="fa fa-clock-o"></i>
                                <div class="cmi-spec-val" style="font-size:12.5px;">{{ $inmueble->antiquity() }}</div>
                                <div class="cmi-spec-lbl">Antigüedad</div>
                            </div>
                        </div>

                        {{-- Estimado financiero instantáneo + salto a simuladores --}}
                        @if(($isSaleOp && $qSaleVal > 0) || ($isRentalOp && $qRentVal > 0))
                            <div style="padding:10px 12px;border-radius:10px;background:#f0fdf4;border:1px solid #bbf7d0;margin-bottom:13px;font-size:12px;color:#0f172a;">
                                @if($isSaleOp && $qSaleVal > 0)
                                    <div><i class="fa fa-university" style="color:#1b5e20;"></i> Cuota hipotecaria est.: <strong style="color:#0369a1;">${{ number_format($qEstHipCuota, 0, ',', '.') }}/mes</strong></div>
                                @endif
                                @if($isRentalOp && $qRentVal > 0)
                                    <div><i class="fa fa-shield" style="color:#1b5e20;"></i> Ingreso mín. arriendo (2×): <strong style="color:#15803d;">${{ number_format($qEstMinIncome, 0, ',', '.') }}/mes</strong></div>
                                @endif
                                <div style="margin-top:6px;display:flex;flex-wrap:wrap;gap:5px;">
                                    @if($isSaleOp)
                                        <button type="button" onclick="window.cmiJumpToSimulator('hipotecario')" class="cmi-act-btn" style="padding:3px 8px;font-size:11px;">Crédito</button>
                                        <button type="button" onclick="window.cmiJumpToSimulator('gastos')" class="cmi-act-btn" style="padding:3px 8px;font-size:11px;">Escrituración</button>
                                        <button type="button" onclick="window.cmiJumpToSimulator('capacidad')" class="cmi-act-btn" style="padding:3px 8px;font-size:11px;">¿Me alcanza?</button>
                                    @endif
                                    @if($isRentalOp)
                                        <button type="button" onclick="window.cmiJumpToSimulator('requisitos')" class="cmi-act-btn" style="padding:3px 8px;font-size:11px;">Requisitos</button>
                                        <button type="button" onclick="window.cmiJumpToSimulator('arriendo')" class="cmi-act-btn" style="padding:3px 8px;font-size:11px;">IPC 5,10%</button>
                                    @endif
                                    <button type="button" onclick="window.cmiJumpToSimulator('rentabilidad')" class="cmi-act-btn" style="padding:3px 8px;font-size:11px;">ROI</button>
                                </div>
                            </div>
                        @endif

                        {{-- Botones principales de conversión --}}
                        <div class="cmi-cta-primary-stack">
                            <a href="{{ $waDirectUrl }}" target="_blank" rel="noopener" class="cmi-btn-big cmi-btn-wa-big">
                                <i class="fa fa-whatsapp" style="font-size:18px;"></i> Consultar por WhatsApp
                            </a>
                            <a href="#contact-agent" class="cmi-btn-big cmi-btn-visit-big">
                                <i class="fa fa-calendar-check-o" style="color:#fde047;"></i> Agendar Visita / Contactar Agente
                            </a>
                        </div>

                        <div class="cmi-quick-actions-grid">
                            <a href="{{ url('/detalle-de-inmueble/' . $inmueble->slug . '/inmueble') }}" target="_blank" class="cmi-act-btn cmi-act-btn-pdf">
                                <i class="fa fa-file-pdf-o"></i> Ficha PDF
                            </a>
                            @if(!empty($inmueble->slug) || !empty($inmueble->id))
                                <a href="{{ route('frontoffice.catalogo.inmueble', $inmueble->slug ?: $inmueble->id) }}#page/1" target="_blank" rel="noopener" class="cmi-act-btn cmi-act-btn-3d">
                                    <i class="fa fa-book"></i> Revista 3D
                                </a>
                            @endif
                            <button type="button" onclick="if(window.cmiJumpToSimulator){window.cmiJumpToSimulator();}else{location.hash='#credit-simulators';}" class="cmi-act-btn cmi-act-btn-sim">
                                <i class="fa fa-calculator"></i> Simuladores ({{ $simCountBadge }})
                            </button>
                            <a href="{{ $waShareUrl }}" target="_blank" rel="noopener" class="cmi-act-btn">
                                <i class="fa fa-share-alt"></i> Compartir
                            </a>
                            <button type="button" id="copiador" class="cmi-act-btn">
                                <i class="fa fa-link"></i> Copiar enlace
                            </button>
                            <button type="button" onclick="window.print()" class="cmi-act-btn">
                                <i class="fa fa-print"></i> Imprimir
                            </button>
                            <span id="enlace" style="display:none;">{{ $propertyUrl }}</span>
                        </div>

                        {{-- Mini tarjeta del agente o equipo de agentes responsables --}}
                        <div class="cmi-agent-mini-bar">
                            @if($agentsCount > 1)
                                <div class="cmi-agent-avatars-stack">
                                    @foreach($propertyAgents->take(3) as $agMini)
                                        @php
                                            $agMiniKey = $agMini->slug ?: $agMini->id;
                                            $agMiniUrl = $agMiniKey ? url('detalle-de-agente', $agMiniKey) : '#contact-agent';
                                            $agMiniPhoto = !empty($agMini->photo) ? asset('images/users/photos/' . $agMini->photo) : asset('favicon.png');
                                        @endphp
                                        <a href="{{ $agMiniUrl }}" title="{{ $agMini->fullname }}">
                                            <img src="{{ $agMiniPhoto }}" alt="{{ $agMini->fullname }}">
                                        </a>
                                    @endforeach
                                </div>
                                <div style="min-width:0;flex:1;">
                                    <div style="font-size:11px;font-weight:700;color:#15803d;text-transform:uppercase;">
                                        Agentes Responsables ({{ $agentsCount }})
                                    </div>
                                    <div style="font-size:13px;font-weight:800;color:#0f172a;line-height:1.35;">
                                        @foreach($propertyAgents as $idxAg => $agMini)
                                            @php
                                                $agMiniKey = $agMini->slug ?: $agMini->id;
                                                $agMiniUrl = $agMiniKey ? url('detalle-de-agente', $agMiniKey) : '#contact-agent';
                                            @endphp
                                            <a href="{{ $agMiniUrl }}" style="color:#0f172a;text-decoration:none;">{{ $agMini->fullname }}</a>@if($idxAg < $agentsCount - 1)<span style="color:#94a3b8;"> · </span>@endif
                                        @endforeach
                                    </div>
                                    <div style="font-size:11.5px;color:#64748b;">Equipo asignado · Respaldo jurídico CMI</div>
                                </div>
                            @else
                                @if($agentPhoto)
                                    <a href="{{ $agentUrl }}">
                                        <img src="{{ asset('images/users/photos/' . $agentPhoto) }}" alt="{{ $agentFullname }}">
                                    </a>
                                @endif
                                <div style="min-width:0;flex:1;">
                                    <div style="font-size:11px;font-weight:700;color:#15803d;text-transform:uppercase;">Agente Responsable</div>
                                    <a href="{{ $agentUrl }}" style="display:block;font-size:14px;font-weight:800;color:#0f172a;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        {{ $agentFullname }}
                                    </a>
                                    <div style="font-size:11.5px;color:#64748b;">Respuesta rápida · Respaldo jurídico CMI</div>
                                </div>
                            @endif
                            <a href="#contact-agent" class="cmi-act-btn" style="padding:6px 10px;font-size:11.5px;">Escribir</a>
                        </div>
                    </aside>
                </section>

                {{-- Lightbox de pantalla completa --}}
                <div class="cmi-lightbox" id="cmiGalleryLightbox" aria-hidden="true">
                    <span class="cmi-lightbox-counter" id="cmiLightboxCounter"><i class="fa fa-camera" style="color:#86efac;margin-right:6px;"></i> 1 / {{ $totalGalleryCount }}</span>
                    <button type="button" class="cmi-lightbox-close" id="cmiLightboxClose" aria-label="Cerrar">&times;</button>
                    @if($totalGalleryCount > 1)
                        <button type="button" class="cmi-slider-arrow is-prev" id="cmiLightboxPrev" style="position:fixed;z-index:100001;" aria-label="Foto anterior"><i class="fa fa-chevron-left"></i></button>
                        <button type="button" class="cmi-slider-arrow is-next" id="cmiLightboxNext" style="position:fixed;z-index:100001;" aria-label="Foto siguiente"><i class="fa fa-chevron-right"></i></button>
                    @endif
                    <img src="{{ $sliderUrls[0] }}" id="cmiLightboxImg" class="cmi-lightbox-img" alt="{{ $inmueble->title }}" />
                </div>

                {{-- ==================== 2. DESCRIPCIÓN + FICHA TÉCNICA & CONDICIONES (2 COLS FULL-WIDTH) ==================== --}}
                <section id="property-overview" class="cmi-split-2col">
                    {{-- Descripción, Audio, Requisitos e Inventario --}}
                    <div class="cmi-card" id="description">
                        <h2 class="cmi-card-title">
                            <span class="cmi-title-left"><i class="fa fa-align-left"></i> Descripción del Inmueble</span>
                        </h2>
                        @if($hasDescription)
                            <div class="cmi-richtext">{!! $inmueble->description !!}</div>
                        @else
                            <p style="color:#64748b;margin:0;">Contáctanos para recibir información detallada y agendar tu visita personalizada a este inmueble.</p>
                        @endif

                        @if ($hasMainAudio)
                            <div style="margin-top:18px;padding:14px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;">
                                <div style="font-weight:700;color:#1b5e20;margin-bottom:8px;"><i class="fa fa-volume-up"></i> Audio descriptivo del inmueble</div>
                                <audio controls style="width:100%;"><source src="{{ asset($mainAudioRel) }}" type="audio/mp3"></audio>
                            </div>
                        @endif

                        @if($hasRequirements)
                            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0;">
                                <h3 class="cmi-card-title" style="font-size:16px;margin-bottom:10px;">
                                    <span class="cmi-title-left"><i class="fa fa-file-text-o"></i> Requisitos para Arriendo / Compra</span>
                                </h3>
                                <div class="cmi-richtext">{!! $inmueble->requirements !!}</div>
                            </div>
                        @endif

                        @if($hasInventory)
                            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0;">
                                <h3 class="cmi-card-title" style="font-size:16px;margin-bottom:10px;">
                                    <span class="cmi-title-left"><i class="fa fa-check-square-o"></i> Inventario del Inmueble</span>
                                </h3>
                                <div class="cmi-richtext">{!! $inmueble->inventory !!}</div>
                            </div>
                        @endif
                    </div>

                    {{-- Ficha Técnica + Condiciones Comerciales + QR --}}
                    <div class="cmi-card" id="quick-summary">
                        <h2 class="cmi-card-title">
                            <span class="cmi-title-left"><i class="fa fa-list-alt"></i> Ficha Técnica y Condiciones</span>
                        </h2>

                        <dl class="cmi-kv-grid">
                            <div class="cmi-kv-row"><dt>Código</dt><dd>{{ $inmueble->code }}</dd></div>
                            <div class="cmi-kv-row"><dt>Gestión</dt><dd>{{ $statusName ?: '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Tipo</dt><dd>{{ $categoryName ?: '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Condición</dt><dd>{{ $conditionName ?: '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Zona</dt><dd>{{ $zoneName ?: '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Estrato</dt><dd>{{ $stratumName ?: '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Departamento</dt><dd>{{ $stateName ?: '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Ciudad</dt><dd>{{ $cityName ?: '-' }}</dd></div>
                            @if($neighborhoodName)
                                <div class="cmi-kv-row"><dt>Barrio / Sector</dt><dd>{{ $neighborhoodName }}</dd></div>
                            @endif
                            @if($complexName)
                                <div class="cmi-kv-row"><dt>Complejo</dt><dd>{{ trim($typeComplexName . ' ' . $complexName) }}</dd></div>
                            @endif
                            <div class="cmi-kv-row"><dt>Área Terreno</dt><dd>{{ !empty($inmueble->area) ? $inmueble->area . ' ' . $areaSymbol : '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Área Construida</dt><dd>{{ !empty($inmueble->built_area) ? $inmueble->built_area . ' ' . $areaSymbol : '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Área Total</dt><dd>{{ !empty($inmueble->total_area) ? $inmueble->total_area . ' ' . $areaSymbol : '-' }}</dd></div>
                            <div class="cmi-kv-row"><dt>Pisos</dt><dd>{{ $inmueble->floors ?? 0 }}</dd></div>
                            @php $rawAntiquityYear = $inmueble->getRawOriginal('antiquity'); @endphp
                            <div class="cmi-kv-row"><dt>Antigüedad</dt><dd>{{ $rawAntiquityYear ? $rawAntiquityYear . ' (' . $inmueble->antiquity() . ')' : $inmueble->antiquity() }}</dd></div>
                            <div class="cmi-kv-row"><dt>Moneda</dt><dd>{{ $currencyIso }}</dd></div>
                        </dl>

                        @if(!empty($publicCommercialCards))
                            <h3 class="cmi-attr-subtitle" style="margin-top:18px;"><i class="fa fa-sliders"></i> Condiciones Comerciales y Convivencia</h3>
                            <div class="cmi-options-grid">
                                @foreach($publicCommercialCards as $cardOpt)
                                    <div class="cmi-opt-pill {{ $cardOpt['value'] ? 'is-yes' : '' }}" title="{{ $cardOpt['hint'] ?? '' }}">
                                        <span class="cmi-opt-icon"><i class="fa {{ $cardOpt['fa_icon'] }}"></i></span>
                                        <div class="cmi-opt-text">
                                            <strong>{{ $cardOpt['label'] }}</strong>
                                            <span>{!! $cardOpt['value'] ? '<i class="fa fa-check-circle"></i> Sí' : '<i class="fa fa-times-circle-o"></i> No' !!}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- QR del Inmueble compacto + Google Review --}}
                        @if ($qrPropertySVGClean !== '')
                            <div style="margin-top:18px;padding:12px 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:11px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                                <div style="background:#fff;padding:6px;border-radius:8px;border:1px solid #cbd5e1;flex-shrink:0;" title="{{ $inmueble->title }}">
                                    {!! $qrPropertySVGClean !!}
                                </div>
                                <div style="flex:1;min-width:170px;">
                                    <strong style="display:block;color:#14532d;font-size:13.5px;margin-bottom:3px;"><i class="fa fa-qrcode"></i> Escanea o comparte este inmueble</strong>
                                    <p style="margin:0 0 8px;font-size:12px;color:#475569;">Abre la ficha directamente en tu celular para consultarla durante tu visita.</p>
                                    <a href="https://g.page/r/CVA-AcfBy6w3EB0/review" target="_blank" rel="noopener" style="font-size:12px;color:#1b5e20;font-weight:700;">
                                        <i class="fa fa-star" style="color:#eab308;"></i> Califica nuestra atención en Google
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

                {{-- BLOQUE ADSENSE #1 (LIMPIO Y SIN CLS) --}}
                @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'in-article', 'margin' => '0 auto 22px', 'maxWidth' => '1560px'])

                {{-- ==================== 3. SIMULADORES INTERACTIVOS CON GRÁFICAS (ANCHO COMPLETO) ==================== --}}
                @include('theme.frontoffice.pages.detalle-de-inmueble.partials.property-simulators')

                {{-- ==================== 4. CARACTERÍSTICAS Y COMODIDADES (4 COLUMNAS ADAPTATIVAS) ==================== --}}
                @if($totalAttrsCount > 0)
                    <section class="cmi-card" id="property-features">
                        <h2 class="cmi-card-title">
                            <span class="cmi-title-left"><i class="fa fa-check-circle"></i> Características y Comodidades</span>
                            <span class="cmi-count-pill">{{ $totalAttrsCount }} características</span>
                        </h2>

                        <div class="cmi-attr-tabs" id="cmiAttrFilterTabs">
                            <button type="button" class="cmi-attr-tab active" data-attr-tab="all"><i class="fa fa-th-large"></i> Todas ({{ $totalAttrsCount }})</button>
                            @if($matchedInternal->isNotEmpty())
                                <button type="button" class="cmi-attr-tab" data-attr-tab="internal"><i class="fa fa-home"></i> Internas ({{ $matchedInternal->count() }})</button>
                            @endif
                            @if($matchedExternal->isNotEmpty())
                                <button type="button" class="cmi-attr-tab" data-attr-tab="external"><i class="fa fa-tree"></i> Externas / Zonas Comunes ({{ $matchedExternal->count() }})</button>
                            @endif
                            @if($matchedIndustry->isNotEmpty())
                                <button type="button" class="cmi-attr-tab" data-attr-tab="industry"><i class="fa fa-map-signs"></i> Del Sector ({{ $matchedIndustry->count() }})</button>
                            @endif
                        </div>

                        @if($matchedInternal->isNotEmpty())
                            <div data-attr-panel="internal">
                                <h3 class="cmi-attr-subtitle"><i class="fa fa-home"></i> Características Internas</h3>
                                <div class="cmi-chip-grid">
                                    @foreach($matchedInternal as $attr)
                                        <div class="cmi-attr-chip"><i class="fa fa-check"></i><span>{{ $attr->name }}</span></div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($matchedExternal->isNotEmpty())
                            <div data-attr-panel="external">
                                <h3 class="cmi-attr-subtitle"><i class="fa fa-tree"></i> Características Externas y Zonas Comunes</h3>
                                <div class="cmi-chip-grid">
                                    @foreach($matchedExternal as $attr)
                                        <div class="cmi-attr-chip"><i class="fa fa-check"></i><span>{{ $attr->name }}</span></div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($matchedIndustry->isNotEmpty())
                            <div data-attr-panel="industry">
                                <h3 class="cmi-attr-subtitle"><i class="fa fa-map-signs"></i> Características del Sector</h3>
                                <div class="cmi-chip-grid">
                                    @foreach($matchedIndustry as $attr)
                                        <div class="cmi-attr-chip"><i class="fa fa-check"></i><span>{{ $attr->name }}</span></div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                @endif

                {{-- ==================== 5. ENTIDADES CERCANAS, PLANOS, VIDEOS Y MAPAS ==================== --}}
                @if($matchedEntities->isNotEmpty())
                    <section class="cmi-card" id="nearby-entities">
                        <h2 class="cmi-card-title">
                            <span class="cmi-title-left"><i class="fa fa-map-marker"></i> Entidades y Sitios de Interés Cercanos</span>
                            <span class="cmi-count-pill">{{ $matchedEntities->count() }} {{ $matchedEntities->count() === 1 ? 'sitio' : 'sitios' }}</span>
                        </h2>
                        <div class="cmi-entity-grid">
                            @foreach($matchedEntities as $ent)
                                @php
                                    $entType = optional($ent->type_entity)->name ?? 'Sitio de interés';
                                    $entCity = optional($ent->city)->city_name ?? '';
                                    $entNeighborhood = optional($ent->neighborhood)->neighborhood_name ?? '';
                                    $entPlace = implode(' • ', array_filter([$entNeighborhood, $entCity]));
                                    $distText = $ent->_distance_km !== null
                                        ? ($ent->_distance_km < 1 ? round($ent->_distance_km * 1000) . ' m' : number_format($ent->_distance_km, 1, ',', '.') . ' km')
                                        : null;
                                    $entMapUrl = !empty($ent->map_link)
                                        ? $ent->map_link
                                        : ((is_numeric($ent->latitude) && is_numeric($ent->longitude)) ? ('https://www.google.com/maps/search/?api=1&query=' . $ent->latitude . ',' . $ent->longitude) : null);
                                @endphp
                                <div class="cmi-entity-card">
                                    <div>
                                        <div class="cmi-entity-top">
                                            <span class="cmi-entity-type">{{ $entType }}</span>
                                            @if($distText)<span class="cmi-entity-dist"><i class="fa fa-location-arrow"></i> {{ $distText }}</span>@endif
                                        </div>
                                        <h4 class="cmi-entity-name" style="margin-top:6px;">{{ $ent->name }}</h4>
                                        @if(!empty($ent->address) || $entPlace)
                                            <div class="cmi-entity-meta">
                                                @if(!empty($ent->address))<div><i class="fa fa-road"></i> {{ $ent->address }}</div>@endif
                                                @if($entPlace)<div><i class="fa fa-map-o"></i> {{ $entPlace }}</div>@endif
                                            </div>
                                        @endif
                                    </div>
                                    @if($entMapUrl)
                                        <a href="{{ $entMapUrl }}" target="_blank" rel="noopener" class="cmi-entity-map-link">
                                            <i class="fa fa-external-link"></i> Ver ubicación en mapa
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if(!empty($allPlans))
                    <section class="cmi-card" id="floor-plans">
                        <h2 class="cmi-card-title">
                            <span class="cmi-title-left"><i class="fa fa-map"></i> Planos del Inmueble</span>
                            <span class="cmi-count-pill">{{ count($allPlans) }}</span>
                        </h2>
                        <div class="cmi-plans-grid">
                            @foreach($allPlans as $planItem)
                                <div class="cmi-plan-card">
                                    <a href="{{ $planItem['url'] }}" target="_blank" rel="noopener">
                                        <img src="{{ $planItem['url'] }}" onerror="var c=this.closest('.cmi-plan-card');if(c)c.style.display='none';" alt="{{ $planItem['label'] }} - {{ $inmueble->title }}" loading="lazy">
                                    </a>
                                    <div class="cmi-plan-cap">{{ $planItem['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if($hasVideos)
                    <section class="cmi-card" id="property-videos">
                        <h2 class="cmi-card-title">
                            <span class="cmi-title-left"><i class="fa fa-video-camera"></i> Recorrido en Video</span>
                        </h2>
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));gap:18px;">
                            @if($hasMainVideo)
                                <video controls preload="metadata" poster="{{ $mainPhotoUrl }}" style="width:100%;max-height:420px;border-radius:10px;background:#000;">
                                    <source src="{{ asset($mainVideoRel) }}" type="video/mp4" />
                                </video>
                            @endif
                            @if($youtubeEmbedId)
                                <div class="cmi-video-wrap">
                                    <iframe src="https://www.youtube.com/embed/{{ $youtubeEmbedId }}" title="{{ $inmueble->title }}" loading="lazy" allowfullscreen></iframe>
                                </div>
                            @endif
                            @if(!empty($inmueble->link_facebook))
                                <div style="text-align:center;">
                                    <div class="fb-video" data-href="{{ $inmueble->link_facebook }}" data-width="500" data-show-text="true"></div>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                @if($hasMaps)
                    <section class="cmi-card" id="property-map">
                        <h2 class="cmi-card-title">
                            <span class="cmi-title-left"><i class="fa fa-globe"></i> Ubicación y Cómo Llegar</span>
                            @if(!empty($inmueble->map_link))
                                <a href="{{ $inmueble->map_link }}" target="_blank" rel="noopener" class="cmi-act-btn" style="font-size:12px;padding:5px 12px;">
                                    <i class="fa fa-external-link"></i> Abrir en Google Maps
                                </a>
                            @endif
                        </h2>
                        <div class="cmi-maps-grid {{ (!empty($inmueble->map_code) && $hasCoords) ? '' : 'is-single' }}">
                            @if(!empty($inmueble->map_code))
                                <div>
                                    <div style="font-size:13px;font-weight:800;color:#14532d;margin-bottom:8px;"><i class="fa fa-map-o"></i> Google Maps</div>
                                    <div class="cmi-map-frame">{!! $inmueble->map_code !!}</div>
                                </div>
                            @endif
                            @if($hasCoords)
                                <div>
                                    <div style="font-size:13px;font-weight:800;color:#0369a1;margin-bottom:8px;"><i class="fa fa-car"></i> Navegación Waze</div>
                                    <div class="cmi-map-frame">
                                        <iframe src="https://embed.waze.com/es/iframe?zoom=16&lat={{ $inmueble->latitude }}&lon={{ $inmueble->longitude }}&pin=1" loading="lazy" allowfullscreen></iframe>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                {{-- ==================== 6. AGENTE(S) RESPONSABLE(S) + FORMULARIO UNIFICADO (1 SOLA ACCIÓN: ENVIAR + GOOGLE CALENDAR + HABEAS DATA) ==================== --}}
                <section class="cmi-card" id="contact-agent">
                    <h2 class="cmi-card-title">
                        <span class="cmi-title-left"><i class="fa fa-calendar-check-o"></i> Contactar {{ $agentsCount > 1 ? 'a los Agentes (' . $agentsCount . ')' : 'al Agente' }} y Agendar Visita</span>
                        <span class="cmi-count-pill"><i class="fa fa-shield"></i> Atención directa y segura</span>
                    </h2>

                    <div class="cmi-contact-unified">
                        {{-- Panel izquierdo: Perfil completo del Agente Principal + Co-Agentes --}}
                        <div class="cmi-agent-profile-panel">
                            @if($agentPhoto)
                                <a href="{{ $agentUrl }}">
                                    <img src="{{ asset('images/users/photos/' . $agentPhoto) }}" class="cmi-agent-avatar" alt="{{ $agentFullname }}" loading="lazy" />
                                </a>
                            @endif
                            <span class="cmi-badge cmi-badge-primary" style="margin-bottom:6px;">
                                {{ $coAgents->isNotEmpty() ? 'Agente Principal' : 'Agente Responsable' }}
                            </span>
                            <h3 style="margin:4px 0 6px;font-size:20px;font-weight:800;color:#0f172a;">
                                <a href="{{ $agentUrl }}" style="color:#0f172a;text-decoration:none;">{{ $agentFullname }}</a>
                            </h3>
                            @if($agentDescription)
                                <p style="font-style:italic;color:#475569;font-size:13px;margin:0 0 14px;">"{{ $agentDescription }}"</p>
                            @endif

                            <div style="text-align:left;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px;margin-bottom:14px;">
                                @if($agentCode)
                                    <div class="cmi-kv-row"><dt>Código Agente</dt><dd style="color:#1b5e20;">{{ $agentCode }}</dd></div>
                                @endif
                                <div class="cmi-kv-row">
                                    <dt>Teléfono</dt>
                                    <dd>
                                        <span id="myphone" style="font-weight:800;margin-right:6px;">{{ $agentPhoneTwo }}</span>
                                        <a id="show-hide" href="javascript:void(0)" class="cmi-badge cmi-badge-green" style="text-decoration:none;font-size:11px;">Ver número</a>
                                    </dd>
                                </div>
                                <div class="cmi-kv-row" style="border-bottom:none;">
                                    <dt>Correo</dt>
                                    <dd style="word-break:break-all;"><a href="mailto:{{ $agentEmailTwo }}" style="color:#1b5e20;">{{ $agentEmailTwo }}</a></dd>
                                </div>
                            </div>

                            <a href="{{ $waDirectUrl }}" target="_blank" rel="noopener" class="cmi-btn-big cmi-btn-wa-big" style="margin-bottom:12px;">
                                <i class="fa fa-whatsapp" style="font-size:18px;"></i> Chatear con {{ $agentFirstName }}
                            </a>

                            @if($qrAgentSVGClean !== '')
                                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:10px;display:inline-block;" title="QR {{ $agentFullname }}">
                                    <div style="font-size:11px;font-weight:700;color:#1b5e20;margin-bottom:5px;"><i class="fa fa-qrcode"></i> Perfil Digital del Agente</div>
                                    {!! $qrAgentSVGClean !!}
                                </div>
                            @endif

                            @php
                                $agentBarcodeData = \App\Support\BarcodeService::resolveForUser($agent instanceof \App\Models\User ? $agent : null);
                            @endphp
                            @if(!empty($agentBarcodeData['src']))
                                <div style="margin-top:10px;display:inline-block;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:6px 10px;">
                                    <img src="{{ $agentBarcodeData['src'] }}" style="max-width:230px;height:auto;display:block;" alt="Código de barras {{ $agentFullname }} ({{ $agentBarcodeData['code'] }})" loading="lazy" />
                                </div>
                            @endif

                            @if($coAgents->isNotEmpty())
                                <div class="cmi-coagents-box">
                                    <div style="font-size:11.5px;font-weight:800;color:#14532d;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:8px;">
                                        <i class="fa fa-users" style="color:#6EB04F;"></i> Co-Agentes a Cargo ({{ $coAgents->count() }})
                                    </div>
                                    @foreach($coAgents as $coAg)
                                        @php
                                            $coKey = $coAg->slug ?: $coAg->id;
                                            $coUrl = $coKey ? url('detalle-de-agente', $coKey) : '#contact-agent';
                                            $coPhoto = !empty($coAg->photo) ? asset('images/users/photos/' . $coAg->photo) : asset('favicon.png');
                                            $coPhone = $coAg->phone_two ?: ($coAg->phone ?: '3203052255');
                                            $coDigits = preg_replace('/\D+/', '', (string) $coPhone);
                                            if (strlen($coDigits) === 10) {
                                                $coDigits = '57' . $coDigits;
                                            } elseif (strlen($coDigits) < 10) {
                                                $coDigits = $waOfficialNumber;
                                            }
                                            $coEmail = $coAg->email_two ?: ($coAg->email ?: 'info@consultamisinmuebles.com');
                                            $coWaMsg = rawurlencode("Hola {$coAg->fullname}, me interesa el inmueble con código {$inmueble->code} ({$inmueble->title}). Enlace: {$propertyUrl}");
                                        @endphp
                                        <div class="cmi-coagent-item">
                                            <a href="{{ $coUrl }}">
                                                <img src="{{ $coPhoto }}" alt="{{ $coAg->fullname }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                                            </a>
                                            <div style="min-width:0;flex:1;">
                                                <a href="{{ $coUrl }}" style="display:block;font-size:13.5px;font-weight:800;color:#0f172a;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                    {{ $coAg->fullname }}
                                                </a>
                                                <div style="font-size:11.5px;color:#475569;word-break:break-all;">
                                                    @if(!empty($coAg->code))<span style="color:#15803d;font-weight:700;">Cód. {{ $coAg->code }}</span> · @endif
                                                    <a href="mailto:{{ $coEmail }}" style="color:#475569;text-decoration:none;">{{ $coEmail }}</a>
                                                </div>
                                                <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:4px;">
                                                    <a href="{{ $coUrl }}" style="font-size:11px;font-weight:700;color:#14532d;text-decoration:underline;">Ver perfil</a>
                                                    <span style="color:#cbd5e1;">·</span>
                                                    <a href="https://wa.me/{{ $coDigits }}?text={{ $coWaMsg }}" target="_blank" rel="noopener" style="font-size:11px;font-weight:700;color:#16a34a;text-decoration:none;">
                                                        <i class="fa fa-whatsapp"></i> WhatsApp
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Panel derecho: Formulario Único Unificado (Enviar + Calendar en 1 sola acción + Políticas de Datos) --}}
                        <div class="cmi-form-panel">
                            <div style="margin-bottom:16px;">
                                <h3 style="margin:0 0 4px;font-size:18px;font-weight:800;color:#14532d;">
                                    <i class="fa fa-envelope-o" style="color:#6EB04F;"></i> Solicita información o agenda tu visita en 1 paso
                                </h3>
                                <p style="margin:0;font-size:13px;color:#475569;">
                                    @if($agentsCount > 1)
                                        Envía tu solicitud al equipo de agentes (<strong>{{ $allAgentNamesStr }}</strong>) para el inmueble <strong>Cód. {{ $inmueble->code }}</strong> y guarda automáticamente la cita en tu Google Calendar en una sola acción.
                                    @else
                                        Envía tu solicitud al agente <strong>{{ $agentFullname }}</strong> para el inmueble <strong>Cód. {{ $inmueble->code }}</strong> y guarda automáticamente la cita en tu Google Calendar en una sola acción.
                                    @endif
                                </p>
                            </div>

                            <form id="form-contact-agent" method="POST" action="{{ route('frontoffice.detalle-de-inmueble.store_agent', $inmueble) }}">
                                @csrf
                                @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'agent'])

                                <div class="row">
                                    <div class="col-md-4 col-sm-12 form-group">
                                        <label for="main_name">Nombre Completo <em style="color:#dc2626;">*</em></label>
                                        <input type="text" class="form-control" id="main_name" name="name" value="{{ old('name') }}" placeholder="Ej: Carlos Andrés Gómez" required autocomplete="name">
                                    </div>
                                    <div class="col-md-4 col-sm-6 form-group">
                                        <label for="main_phone">Celular / WhatsApp <em style="color:#dc2626;">*</em></label>
                                        <input type="tel" class="form-control" id="main_phone" name="phone" value="{{ old('phone') }}" placeholder="Ej: 3101234567" required autocomplete="tel">
                                    </div>
                                    <div class="col-md-4 col-sm-6 form-group">
                                        <label for="main_email">Correo Electrónico <em style="color:#dc2626;">*</em></label>
                                        <input type="email" class="form-control" id="main_email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com" required autocomplete="email">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="main_message">Tu Mensaje o Consulta <em style="color:#dc2626;">*</em></label>
                                    <textarea class="form-control" id="main_message" rows="3" name="message" placeholder="Hola {{ $agentFirstName }}, estoy interesado(a) en el inmueble Código {{ $inmueble->code }} ({{ $categoryName }} en {{ $cityName }}). Quisiera agendar una visita y conocer condiciones." required>{{ old('message') }}</textarea>
                                </div>

                                <div style="background:#ffffff;border:1px solid #d1e7d6;border-radius:10px;padding:13px 15px;margin-bottom:13px;">
                                    <div style="font-size:12.5px;font-weight:800;color:#14532d;margin-bottom:10px;">
                                        <i class="fa fa-calendar" style="color:#1b5e20;"></i> Programa tu Visita al Inmueble <span style="font-weight:600;color:#64748b;">(agendar con al menos 24 horas de anticipación)</span>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-6 form-group" style="margin-bottom:6px;">
                                            <label for="main_date">Fecha de Visita <em style="color:#dc2626;">*</em></label>
                                            <input type="date" class="form-control" id="main_date" name="date" min="{{ date('Y-m-d') }}" value="{{ old('date', $minVisitDate) }}" required>
                                        </div>
                                        <div class="col-sm-6 form-group" style="margin-bottom:6px;">
                                            <label for="main_time">Hora Preferida <em style="color:#dc2626;">*</em></label>
                                            <input type="time" class="form-control" id="main_time" name="time" value="{{ old('time', '10:00') }}" required>
                                        </div>
                                    </div>
                                    <div id="cmiVisitAvailabilityBox" class="cmi-avail-box is-loading" role="status" aria-live="polite">
                                        <i class="fa fa-spinner fa-spin"></i>
                                        <span>Verificando disponibilidad en agenda para evitar cruces con otros inmuebles...</span>
                                    </div>
                                    <div id="cmiVisitSlotsWrap" class="cmi-slots-wrap" style="display:none;"></div>
                                </div>

                                {{-- Opción integrada de Google Calendar en una sola acción --}}
                                <label class="cmi-cal-toggle-box" id="cmiCalToggleLabel" for="main_add_gcal">
                                    <input type="checkbox" id="main_add_gcal" checked>
                                    <span style="font-size:12.5px;color:#1e3a8a;line-height:1.45;">
                                        <strong><i class="fa fa-google"></i> Guardar también el recordatorio en mi Google Calendar al enviar</strong><br>
                                        <span style="color:#475569;">Al pulsar el botón inferior, enviaremos tu mensaje al agente y abriremos automáticamente tu cita precargada en Google Calendar.</span>
                                    </span>
                                </label>

                                {{-- Política de Protección de Datos Personales (Ley 1581 de 2012 / Habeas Data) --}}
                                <div class="cmi-habeas-box">
                                    <label for="main_accepted">
                                        <input type="checkbox" id="main_accepted" name="accepted" value="1" required>
                                        <span>
                                            <em style="color:#dc2626;">*</em> Autorizo de manera libre, previa y expresa a <strong>Consulta Mis Inmuebles S.A.S.</strong> para recolectar y tratar mis datos personales conforme a la <strong>Ley 1581 de 2012 (Habeas Data)</strong> con el fin de atender mi solicitud y coordinar visitas comerciales. Consulta nuestra
                                            <a href="{{ url('/proteccion-de-datos') }}" target="_blank" style="color:#1b5e20;font-weight:800;">Política de Protección de Datos</a>,
                                            <a href="{{ url('/politicas-de-privacidad') }}" target="_blank" style="color:#1b5e20;font-weight:800;">Políticas de Privacidad</a> y el
                                            <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" style="color:#1b5e20;font-weight:800;">Documento Oficial PDF</a>.
                                        </span>
                                    </label>
                                </div>

                                <input type="hidden" name="type_form_id" value="12" />
                                <input type="hidden" name="property_id" value="{{ $inmueble->id }}" />
                                <input type="hidden" name="agent_id" value="{{ $agentId }}" />
                                <input type="hidden" name="agency_id" value="{{ $agencyId }}" />
                                <input type="hidden" name="ceo_id" value="1" />
                                <input type="hidden" name="address_ip" value="{{ Request::ip() }}" />
                                <input type="hidden" name="subject" value="Código del Inmueble: {{ $inmueble->code }}" />

                                <button type="submit" class="g-recaptcha btn cmi-submit-unified" id="submitButton"
                                    data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback="onSubmitUnified" data-action="submit">
                                    <i class="fa fa-paper-plane"></i> Enviar Mensaje y Agendar Visita
                                </button>
                            </form>
                        </div>
                    </div>
                </section>

                {{-- BLOQUE ADSENSE #2 (LIMPIO Y SIN CLS) --}}
                @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '0 auto 22px', 'maxWidth' => '1560px'])

                {{-- ==================== 7. INMUEBLES SIMILARES (ESTRICTAMENTE TIPO + GESTIÓN + DEPTO + CIUDAD) ==================== --}}
                <section class="cmi-card" id="similar-properties">
                    <div class="cmi-card-title" style="margin-bottom:14px;">
                        <span class="cmi-title-left"><i class="fa fa-th-large"></i> Inmuebles Similares Recomendados</span>
                        <div style="display:flex;flex-wrap:wrap;gap:6px;align-items:center;">
                            @if($categoryName)<span class="cmi-count-pill"><i class="fa fa-building"></i> {{ $categoryName }}</span>@endif
                            @if($statusName)<span class="cmi-count-pill"><i class="fa fa-tag"></i> {{ $statusName }}</span>@endif
                            @if($cityName || $stateName)<span class="cmi-count-pill"><i class="fa fa-map-marker"></i> {{ implode(', ', array_filter([$cityName, $stateName])) }}</span>@endif
                        </div>
                    </div>

                    @if(isset($similarProperties) && $similarProperties->isNotEmpty())
                        <div class="cmi-pgrid-4">
                            @foreach ($similarProperties as $similarProperty)
                                @include('theme.frontoffice.layouts.includes.property-card', [
                                    'inmueble' => $similarProperty,
                                    'priceMode' => $isDualOp ? 'auto' : ($isRentalOp ? 'rental' : ($isSaleOp ? 'sale' : 'auto')),
                                ])
                            @endforeach
                        </div>
                    @else
                        <div style="text-align:center;padding:28px 16px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;">
                            <i class="fa fa-home" style="font-size:30px;color:#1b5e20;margin-bottom:8px;"></i>
                            <h4 style="margin:0 0 6px;font-weight:800;color:#0f172a;">Esta propiedad es única en su categoría y ubicación</h4>
                            <p style="margin:0 0 14px;font-size:13.5px;color:#475569;">
                                Actualmente no tenemos otros inmuebles del mismo tipo (<strong>{{ $categoryName ?: 'Inmueble' }}</strong> en <strong>{{ $statusName ?: 'esta gestión' }}</strong>) disponibles en <strong>{{ implode(', ', array_filter([$cityName, $stateName])) ?: 'esta ciudad' }}</strong>.
                            </p>
                            <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:10px;">
                                <a href="{{ route('frontoffice.consulta-de-inmuebles.search', array_filter(['category_id' => $inmueble->category_id, 'state_id' => $inmueble->state_code])) }}" class="cmi-act-btn cmi-act-btn-pdf" style="padding:9px 16px;">
                                    <i class="fa fa-search"></i> Ver más {{ $categoryName }} en {{ $stateName ?: 'Colombia' }}
                                </a>
                                <a href="{{ $waDirectUrl }}" target="_blank" rel="noopener" class="cmi-act-btn" style="padding:9px 16px;background:#25D366;border-color:#1da851;color:#fff !important;">
                                    <i class="fa fa-whatsapp"></i> Recibir opciones similares por WhatsApp
                                </a>
                            </div>
                        </div>
                    @endif

                    <div style="margin-top:18px;padding-top:14px;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                        <span style="font-size:13px;color:#475569;font-weight:600;">¿Buscas un inmueble con otras especificaciones o presupuesto?</span>
                        <a href="{{ route('frontoffice.consulta-de-inmuebles.search') }}" class="cmi-act-btn cmi-act-btn-pdf" style="padding:8px 16px;">
                            <i class="fa fa-sliders"></i> Abrir Buscador Avanzado de Inmuebles
                        </a>
                    </div>
                </section>

                {{-- ==================== 8. COMUNIDAD Y REDES SOCIALES (FACEBOOK FANPAGE + INSTAGRAM + TIKTOK) ==================== --}}
                <section class="cmi-card" id="social-community">
                    <h2 class="cmi-card-title">
                        <span class="cmi-title-left"><i class="fa fa-share-alt-square"></i> Síguenos y Descubre Recorridos en Video</span>
                        <span class="cmi-count-pill">@consultamisinmuebles</span>
                    </h2>

                    <div class="cmi-social-grid">
                        {{-- 1. Facebook FanPage --}}
                        <div class="cmi-social-card">
                            <div class="cmi-social-head is-fb">
                                <strong><i class="fa fa-facebook-square" style="font-size:18px;"></i> Facebook FanPage</strong>
                                <a href="https://www.facebook.com/consultamisinmuebles/" target="_blank" rel="noopener noreferrer" class="cmi-social-follow">Seguir →</a>
                            </div>
                            <div class="cmi-social-body">
                                <div class="fb-page"
                                    data-href="https://www.facebook.com/consultamisinmuebles/"
                                    data-tabs="timeline"
                                    data-width="380"
                                    data-height="400"
                                    data-small-header="true"
                                    data-adapt-container-width="true"
                                    data-hide-cover="false"
                                    data-show-facepile="true">
                                    <blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore">
                                        <a href="https://www.facebook.com/consultamisinmuebles/" target="_blank" rel="noopener">Consulta Mis Inmuebles S.A.S.</a>
                                    </blockquote>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Instagram Oficial --}}
                        <div class="cmi-social-card">
                            <div class="cmi-social-head is-ig">
                                <strong><i class="fa fa-instagram" style="font-size:18px;"></i> Instagram</strong>
                                <a href="https://www.instagram.com/consultamisinmuebles/" target="_blank" rel="noopener noreferrer" class="cmi-social-follow">Seguir →</a>
                            </div>
                            <div class="cmi-social-body">
                                <iframe class="cmi-ig-embed"
                                    src="https://www.instagram.com/consultamisinmuebles/embed"
                                    title="Instagram Consulta Mis Inmuebles"
                                    loading="lazy"
                                    scrolling="no"
                                    allowtransparency="true"></iframe>
                            </div>
                        </div>

                        {{-- 3. TikTok Oficial --}}
                        <div class="cmi-social-card">
                            <div class="cmi-social-head is-tt">
                                <strong><i class="fa fa-music" style="font-size:17px;"></i> TikTok</strong>
                                <a href="https://www.tiktok.com/@consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-social-follow">Seguir →</a>
                            </div>
                            <div class="cmi-social-body" id="cmiTiktokContainer" style="justify-content:center;">
                                <blockquote class="tiktok-embed"
                                    cite="https://www.tiktok.com/@consultamisinmuebles"
                                    data-unique-id="consultamisinmuebles"
                                    data-embed-type="creator"
                                    style="width:100%;max-width:100%;min-width:0;margin:0;">
                                    <section>
                                        <a target="_blank" rel="noopener noreferrer" href="https://www.tiktok.com/@consultamisinmuebles?refer=creator_embed" style="font-weight:800;color:#0f172a;">
                                            @consultamisinmuebles en TikTok
                                        </a>
                                    </section>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </main>

        @include('theme.frontoffice.layouts.includes.page-footer')
    </div>

    @include('theme.frontoffice.layouts.includes.foot')
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/js/clipboard.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/vendors/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>

    <script type="text/javascript" charset="utf8">
        var cmiCalendarOpenedForSubmit = false;
        var cmiAvailabilityUrl = @json(route('frontoffice.detalle-de-inmueble.availability', $inmueble));
        var cmiVisitState = {
            checked: false,
            loading: false,
            available: true,
            status: 'pending',
            message: '',
            calendarUrl: null,
            reqId: 0
        };

        function cmiEscapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, function (m) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
            });
        }

        @php
            $__propCalAgents = \App\Models\AgendaAppointment::resolvePropertyAgents($inmueble);
            $__propCalAgentLabels = [];
            $__propCalAgentEmails = [];
            foreach ($__propCalAgents as $__pca) {
                $__pcName = trim((string) ($__pca->fullname ?: $__pca->name));
                $__pcPhone = trim((string) ($__pca->phone ?? ''));
                if ($__pcName !== '') {
                    $__propCalAgentLabels[] = $__pcName . ($__pcPhone !== '' ? (' (' . $__pcPhone . ')') : '');
                }
                $__pcMail = trim((string) ($__pca->email ?? ''));
                if ($__pcMail !== '' && filter_var($__pcMail, FILTER_VALIDATE_EMAIL)) {
                    $__propCalAgentEmails[] = strtolower($__pcMail);
                }
            }
            $__propCalAgentsStr = !empty($__propCalAgentLabels) ? implode(' · ', $__propCalAgentLabels) : $agentFullname;
            $__propCalAgentEmails = array_values(array_unique($__propCalAgentEmails));
        @endphp
        var cmiPropAgentEmails = @json($__propCalAgentEmails);

        function buildGoogleCalendarUrl(form) {
            if (cmiVisitState.calendarUrl) return cmiVisitState.calendarUrl;
            if (!form) return null;
            var dateInput = (form.querySelector('input[type="date"]') || {}).value || '';
            var timeInput = (form.querySelector('input[type="time"]') || {}).value || '';
            if (!dateInput || !timeInput) return null;

            var startStr = dateInput.replace(/-/g, '') + 'T' + timeInput.replace(/:/g, '') + '00';
            var parts = timeInput.split(':');
            var hour = parseInt(parts[0], 10);
            var endHour = (hour + 1) % 24;
            var endTimeStr = (endHour < 10 ? '0' : '') + endHour + ':' + (parts[1] || '00');
            var endStr = dateInput.replace(/-/g, '') + 'T' + endTimeStr.replace(/:/g, '') + '00';

            var title = encodeURIComponent(@json('Visita a Inmueble Cód. ' . $inmueble->code . ': ' . $inmueble->title));
            var details = encodeURIComponent(@json("Inmueble Código: {$inmueble->code}\nAgente(s) a cargo: {$__propCalAgentsStr}\nWhatsApp: +57 320 305 2255\nEnlace: {$propertyUrl}"));
            var location = encodeURIComponent(@json(trim($locationSummary ?: ($cityName . ($stateName ? ', ' . $stateName : '')))));

            var guests = Array.isArray(cmiPropAgentEmails) ? cmiPropAgentEmails.slice() : [];
            var visitorMail = ((form.querySelector('input[name="email"]') || {}).value || '').trim().toLowerCase();
            if (visitorMail && visitorMail.indexOf('@') > 0 && guests.indexOf(visitorMail) === -1) {
                guests.push(visitorMail);
            }
            var addPart = guests.length > 0 ? ('&add=' + encodeURIComponent(guests.join(','))) : '';

            return "https://calendar.google.com/calendar/render?action=TEMPLATE&text=" + title + "&dates=" + startStr + "/" + endStr + "&ctz=America%2FBogota&details=" + details + "&location=" + location + addPart;
        }

        function cmiUpdateSubmitUi() {
            var btn = document.getElementById('submitButton');
            var calLabel = document.getElementById('cmiCalToggleLabel');
            if (!btn) return;

            if (cmiVisitState.loading) {
                btn.disabled = true;
                btn.classList.add('is-blocked');
                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Verificando disponibilidad en agenda...';
                if (calLabel) calLabel.classList.add('is-disabled');
                return;
            }

            if (!cmiVisitState.available) {
                btn.disabled = true;
                btn.classList.add('is-blocked');
                var labelText = (cmiVisitState.status === 'conflict_other_property')
                    ? 'Horario ocupado por otro inmueble — elige otra hora'
                    : 'Selecciona una fecha y hora disponibles';
                btn.innerHTML = '<i class="fa fa-ban"></i> ' + labelText;
                if (calLabel) calLabel.classList.add('is-disabled');
                return;
            }

            btn.disabled = false;
            btn.classList.remove('is-blocked');
            if (calLabel) calLabel.classList.remove('is-disabled');
            if (cmiVisitState.status === 'shared_same_property') {
                btn.innerHTML = '<i class="fa fa-calendar-check-o"></i> Enviar y Agendar a la Misma Hora (Mismo Inmueble)';
            } else {
                btn.innerHTML = '<i class="fa fa-paper-plane"></i> Enviar Mensaje y Agendar Visita';
            }
        }

        function cmiRenderAvailability(data, selectedTime) {
            var box = document.getElementById('cmiVisitAvailabilityBox');
            var slotsWrap = document.getElementById('cmiVisitSlotsWrap');
            if (!box || !slotsWrap) return;

            box.classList.remove('is-loading', 'is-ok', 'is-shared', 'is-suggest', 'is-conflict');

            var iconClass = 'fa-check-circle';
            var stateClass = 'is-ok';
            var extraHtml = '';

            if (!data.available) {
                stateClass = 'is-conflict';
                iconClass = 'fa-exclamation-triangle';
                if (Array.isArray(data.busy_other_slots) && data.busy_other_slots.length > 0) {
                    extraHtml += '<div class="cmi-busy-badges">';
                    data.busy_other_slots.forEach(function (b) {
                        extraHtml += '<span class="cmi-busy-badge"><i class="fa fa-lock"></i> Ocupado otro inmueble: ' + cmiEscapeHtml(b.label) + '</span>';
                    });
                    extraHtml += '</div>';
                }
            } else if (data.status === 'shared_same_property') {
                stateClass = 'is-shared';
                iconClass = 'fa-users';
            } else if (data.status === 'suggest_same_property_hour') {
                stateClass = 'is-suggest';
                iconClass = 'fa-clock-o';
                if (data.recommended_time && data.recommended_label) {
                    extraHtml += '<div><button type="button" class="cmi-unify-btn" data-pick-time="' + cmiEscapeHtml(data.recommended_time) + '"><i class="fa fa-check-circle"></i> Agendar a la misma hora (' + cmiEscapeHtml(data.recommended_label) + ')</button></div>';
                }
            } else {
                stateClass = 'is-ok';
                iconClass = 'fa-check-circle';
                if (Array.isArray(data.same_property_slots) && data.same_property_slots.length > 0) {
                    extraHtml += '<div style="margin-top:4px;font-weight:700;color:#15803d;">★ Este inmueble ya tiene visita programada ese día: también puedes unirte en los horarios marcados con ★.</div>';
                }
            }

            box.classList.add(stateClass);
            box.innerHTML = '<i class="fa ' + iconClass + '"></i><div><div>' + cmiEscapeHtml(data.message) + '</div>' + extraHtml + '</div>';

            // Botón 1-clic de unificación a misma hora del mismo inmueble
            var unifyBtn = box.querySelector('[data-pick-time]');
            if (unifyBtn) {
                unifyBtn.addEventListener('click', function () {
                    var t = this.getAttribute('data-pick-time');
                    var timeEl = document.getElementById('main_time');
                    if (timeEl && t) {
                        timeEl.value = t;
                        cmiCheckVisitAvailability();
                    }
                });
            }

            // Chips de franjas horarias disponibles (y resaltado de horas del mismo inmueble)
            var slots = Array.isArray(data.suggested_slots) ? data.suggested_slots : [];
            if (slots.length > 0) {
                var normSelected = String(selectedTime || '').slice(0, 5);
                var hasSameProp = slots.some(function (s) { return !!s.same_property; });
                var html = '<div class="cmi-slots-head">'
                    + '<span><i class="fa fa-clock-o" style="color:#1b5e20;"></i> Horarios disponibles ese día (haz clic para elegir):</span>'
                    + (hasSameProp ? '<span style="color:#15803d;">★ = Visita activa en este mismo inmueble (misma hora permitida)</span>' : '')
                    + '</div><div class="cmi-slots-list">';
                slots.forEach(function (slot) {
                    var cls = 'cmi-slot-chip';
                    if (slot.same_property) cls += ' is-same-prop';
                    if (slot.time === normSelected) cls += ' is-selected';
                    html += '<button type="button" class="' + cls + '" data-slot-time="' + cmiEscapeHtml(slot.time) + '" title="' + (slot.same_property ? 'Mismo inmueble — permitido agendar a la misma hora' : 'Franja libre sin cruces') + '">'
                        + (slot.same_property ? '★ ' : '') + cmiEscapeHtml(slot.label)
                        + '</button>';
                });
                html += '</div>';
                slotsWrap.innerHTML = html;
                slotsWrap.style.display = 'block';

                slotsWrap.querySelectorAll('[data-slot-time]').forEach(function (chip) {
                    chip.addEventListener('click', function () {
                        var picked = this.getAttribute('data-slot-time');
                        var timeEl = document.getElementById('main_time');
                        if (timeEl && picked) {
                            timeEl.value = picked;
                            cmiCheckVisitAvailability();
                        }
                    });
                });
            } else if (!data.available && data.status === 'conflict_other_property') {
                slotsWrap.innerHTML = '<div style="font-size:12px;color:#991b1b;font-weight:700;"><i class="fa fa-calendar-times-o"></i> No quedan franjas libres ese día; por favor selecciona otra fecha.</div>';
                slotsWrap.style.display = 'block';
            } else {
                slotsWrap.innerHTML = '';
                slotsWrap.style.display = 'none';
            }
        }

        function cmiCheckVisitAvailability() {
            var dateEl = document.getElementById('main_date');
            var timeEl = document.getElementById('main_time');
            var box = document.getElementById('cmiVisitAvailabilityBox');
            if (!dateEl || !timeEl || !box) return;

            var dateVal = (dateEl.value || '').trim();
            var timeVal = (timeEl.value || '').trim();
            if (!dateVal || !timeVal) {
                cmiVisitState.checked = true;
                cmiVisitState.loading = false;
                cmiVisitState.available = false;
                cmiVisitState.status = 'invalid';
                cmiVisitState.calendarUrl = null;
                cmiRenderAvailability({
                    available: false,
                    status: 'invalid',
                    message: 'Selecciona una fecha y hora para comprobar disponibilidad en la agenda.',
                    suggested_slots: []
                }, '');
                cmiUpdateSubmitUi();
                return;
            }

            var myReq = ++cmiVisitState.reqId;
            cmiVisitState.loading = true;
            cmiVisitState.checked = false;
            cmiVisitState.calendarUrl = null;
            box.className = 'cmi-avail-box is-loading';
            box.innerHTML = '<i class="fa fa-spinner fa-spin"></i><span>Comprobando que no haya cruce con visitas de otros inmuebles...</span>';
            cmiUpdateSubmitUi();

            var url = cmiAvailabilityUrl + '?date=' + encodeURIComponent(dateVal) + '&time=' + encodeURIComponent(timeVal);
            fetch(url, {
                method: 'GET',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(function (resp) {
                if (!resp.ok) throw new Error('HTTP ' + resp.status);
                return resp.json();
            })
            .then(function (data) {
                if (myReq !== cmiVisitState.reqId) return;
                cmiVisitState.loading = false;
                cmiVisitState.checked = true;
                cmiVisitState.available = !!data.available;
                cmiVisitState.status = data.status || (data.available ? 'available' : 'conflict_other_property');
                cmiVisitState.message = data.message || '';
                cmiVisitState.calendarUrl = data.calendar_url || null;
                cmiRenderAvailability(data, timeVal);
                cmiUpdateSubmitUi();
            })
            .catch(function () {
                if (myReq !== cmiVisitState.reqId) return;
                // Ante fallo transitorio de red, no bloquear el formulario; el servidor validará antes de guardar
                cmiVisitState.loading = false;
                cmiVisitState.checked = true;
                cmiVisitState.available = true;
                cmiVisitState.status = 'fallback';
                cmiVisitState.calendarUrl = null;
                box.className = 'cmi-avail-box is-suggest';
                box.innerHTML = '<i class="fa fa-info-circle"></i><span>La disponibilidad de tu horario se confirmará automáticamente al enviar la solicitud.</span>';
                cmiUpdateSubmitUi();
            });
        }

        function maybeOpenGoogleCalendar(form) {
            var chk = document.getElementById('main_add_gcal');
            if (!chk || !chk.checked || cmiCalendarOpenedForSubmit) return;
            if (!cmiVisitState.checked || cmiVisitState.loading || !cmiVisitState.available) return;
            var calUrl = buildGoogleCalendarUrl(form);
            if (calUrl) {
                cmiCalendarOpenedForSubmit = true;
                window.open(calUrl, '_blank', 'noopener');
            }
        }

        // Acción unificada + comprobación en tiempo real de agenda sin cruces con otros inmuebles
        (function () {
            var btn = document.getElementById('submitButton');
            var form = document.getElementById('form-contact-agent');
            var dateEl = document.getElementById('main_date');
            var timeEl = document.getElementById('main_time');
            var debounceTimer = null;

            function scheduleCheck() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(cmiCheckVisitAvailability, 180);
            }
            if (dateEl) dateEl.addEventListener('change', scheduleCheck);
            if (timeEl) {
                timeEl.addEventListener('change', scheduleCheck);
                timeEl.addEventListener('input', scheduleCheck);
            }
            // Verificar disponibilidad inmediatamente al cargar la página
            cmiCheckVisitAvailability();

            if (!btn || !form) return;

            btn.addEventListener('click', function (e) {
                cmiCalendarOpenedForSubmit = false;
                if (cmiVisitState.loading || !cmiVisitState.available) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    var box = document.getElementById('cmiVisitAvailabilityBox');
                    if (box && typeof box.scrollIntoView === 'function') {
                        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }
                if (typeof form.checkValidity === 'function' && form.checkValidity()) {
                    maybeOpenGoogleCalendar(form);
                }
            });
        })();

        function onSubmitUnified(token) {
            var form = document.getElementById('form-contact-agent');
            if (!form) return;
            if (cmiVisitState.loading || !cmiVisitState.available) {
                var box = document.getElementById('cmiVisitAvailabilityBox');
                if (box && typeof box.scrollIntoView === 'function') {
                    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }
            if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                return;
            }
            maybeOpenGoogleCalendar(form);
            if (token) {
                var input = form.querySelector('input[name="g-recaptcha-response"]');
                if (!input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'g-recaptcha-response';
                    form.appendChild(input);
                }
                input.value = token;
            }
            if (typeof gtag === 'function') {
                gtag('event', 'generate_lead', {
                    'event_category': 'Engagement',
                    'event_label': 'Unified Contact Agent & Calendar'
                });
            }
            form.submit();
        }

        // Mostrar/ocultar número del agente
        $("#myphone").hide();
        $('#show-hide').on('click', function (e) {
            e.preventDefault();
            $('#myphone').toggle();
            $(this).text($('#myphone').is(':visible') ? 'Ocultar' : 'Ver número');
        });

        // Copiar enlace del inmueble
        (function () {
            var btn = document.getElementById('copiador');
            if (!btn) return;
            btn.addEventListener('click', function () {
                var enlace = document.getElementById('enlace');
                var texto = (enlace && (enlace.textContent || enlace.innerText)) || window.location.href;
                var done = function () {
                    var orig = btn.innerHTML;
                    btn.innerHTML = '<i class="fa fa-check" style="color:#16a34a;"></i> ¡Copiado!';
                    setTimeout(function () { btn.innerHTML = orig; }, 2200);
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(texto).then(done).catch(done);
                } else {
                    var ta = document.createElement('input');
                    ta.value = texto;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    done();
                }
            });
        })();

        // Slider moderno de galería de fotos + miniaturas + swipe + lightbox
        (function () {
            var stage = document.getElementById('cmiPhotoSlider');
            var track = document.getElementById('cmiSliderTrack');
            if (!stage || !track) return;

            var slides = Array.prototype.slice.call(track.querySelectorAll('.cmi-slide-item'));
            var thumbs = Array.prototype.slice.call(document.querySelectorAll('#cmiSliderThumbs .cmi-thumb-btn'));
            var currentEl = document.getElementById('cmiSlideCurrent');
            var prevBtn = document.getElementById('cmiSliderPrev');
            var nextBtn = document.getElementById('cmiSliderNext');
            var openLbBtn = document.getElementById('cmiOpenLightboxBtn');

            var lb = document.getElementById('cmiGalleryLightbox');
            var lbImg = document.getElementById('cmiLightboxImg');
            var lbCounter = document.getElementById('cmiLightboxCounter');
            var lbClose = document.getElementById('cmiLightboxClose');
            var lbPrev = document.getElementById('cmiLightboxPrev');
            var lbNext = document.getElementById('cmiLightboxNext');

            var total = slides.length;
            var currentIdx = 0;
            var thumbsBar = document.getElementById('cmiSliderThumbs');

            function ensureSlideLoaded(idx) {
                if (total <= 0) return;
                var norm = ((idx % total) + total) % total;
                var slide = slides[norm];
                if (!slide) return;
                var img = slide.querySelector('img');
                if (!img) return;
                var pending = img.getAttribute('data-src');
                if (pending) {
                    slide.classList.add('is-loading');
                    img.addEventListener('load', function onLd() {
                        slide.classList.remove('is-loading');
                        img.removeEventListener('load', onLd);
                    });
                    img.setAttribute('loading', 'eager');
                    img.src = pending;
                    img.removeAttribute('data-src');
                }
                if (img.complete && img.naturalWidth > 0) {
                    slide.classList.remove('is-loading');
                }
            }

            function getSlideSrc(idx) {
                ensureSlideLoaded(idx);
                var img = slides[idx] ? slides[idx].querySelector('img') : null;
                return img ? (img.getAttribute('data-src') || img.src || img.currentSrc) : '';
            }
            function goToSlide(idx) {
                if (total <= 0) return;
                currentIdx = ((idx % total) + total) % total;
                // Precargar foto actual, anterior y 2 siguientes (evita cuadros vacíos en iOS/Android)
                ensureSlideLoaded(currentIdx);
                ensureSlideLoaded(currentIdx + 1);
                ensureSlideLoaded(currentIdx + 2);
                ensureSlideLoaded(currentIdx - 1);

                track.style.transform = 'translateX(-' + (currentIdx * 100) + '%)';
                if (currentEl) currentEl.textContent = String(currentIdx + 1);
                thumbs.forEach(function (t, i) {
                    var active = (i === currentIdx);
                    t.classList.toggle('is-active', active);
                    if (active && thumbsBar) {
                        var targetLeft = t.offsetLeft - (thumbsBar.clientWidth / 2) + (t.offsetWidth / 2);
                        if (typeof thumbsBar.scrollTo === 'function') {
                            thumbsBar.scrollTo({ left: Math.max(0, targetLeft), behavior: 'smooth' });
                        } else {
                            thumbsBar.scrollLeft = Math.max(0, targetLeft);
                        }
                    }
                });
                if (lb && lb.classList.contains('is-open')) {
                    if (lbImg) lbImg.src = getSlideSrc(currentIdx);
                    if (lbCounter) lbCounter.innerHTML = '<i class="fa fa-camera" style="color:#86efac;margin-right:6px;"></i> ' + (currentIdx + 1) + ' / ' + total;
                }
            }
            // Precargar inmediatamente las primeras fotos
            ensureSlideLoaded(0);
            ensureSlideLoaded(1);
            ensureSlideLoaded(2);
            function openLightbox() {
                if (!lb || !lbImg) return;
                lbImg.src = getSlideSrc(currentIdx);
                if (lbCounter) lbCounter.innerHTML = '<i class="fa fa-camera" style="color:#86efac;margin-right:6px;"></i> ' + (currentIdx + 1) + ' / ' + total;
                lb.classList.add('is-open');
                lb.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function closeLightbox() {
                if (!lb) return;
                lb.classList.remove('is-open');
                lb.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            if (prevBtn) prevBtn.addEventListener('click', function () { goToSlide(currentIdx - 1); });
            if (nextBtn) nextBtn.addEventListener('click', function () { goToSlide(currentIdx + 1); });
            if (openLbBtn) openLbBtn.addEventListener('click', openLightbox);
            if (lbClose) lbClose.addEventListener('click', closeLightbox);
            if (lbPrev) lbPrev.addEventListener('click', function (e) { e.stopPropagation(); goToSlide(currentIdx - 1); });
            if (lbNext) lbNext.addEventListener('click', function (e) { e.stopPropagation(); goToSlide(currentIdx + 1); });
            if (lb) lb.addEventListener('click', function (e) { if (e.target === lb) closeLightbox(); });

            slides.forEach(function (s) {
                var img = s.querySelector('img');
                if (img) img.addEventListener('click', openLightbox);
            });
            thumbs.forEach(function (t) {
                t.addEventListener('click', function () {
                    var targetIdx = parseInt(this.getAttribute('data-go-slide'), 10);
                    if (!isNaN(targetIdx)) goToSlide(targetIdx);
                });
            });

            var touchStartX = 0;
            stage.addEventListener('touchstart', function (e) { if (e.touches && e.touches.length) touchStartX = e.touches[0].clientX; }, { passive: true });
            stage.addEventListener('touchend', function (e) {
                if (!e.changedTouches || !e.changedTouches.length) return;
                var diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 40) goToSlide(diff > 0 ? currentIdx + 1 : currentIdx - 1);
            }, { passive: true });

            document.addEventListener('keydown', function (e) {
                if (!lb || !lb.classList.contains('is-open')) return;
                if (e.key === 'Escape') closeLightbox();
                else if (e.key === 'ArrowLeft') goToSlide(currentIdx - 1);
                else if (e.key === 'ArrowRight') goToSlide(currentIdx + 1);
            });
        })();

        // Filtro interactivo de pestañas en Características
        document.querySelectorAll('#cmiAttrFilterTabs .cmi-attr-tab').forEach(function (tabBtn) {
            tabBtn.addEventListener('click', function () {
                var target = this.getAttribute('data-attr-tab');
                document.querySelectorAll('#cmiAttrFilterTabs .cmi-attr-tab').forEach(function (b) { b.classList.remove('active'); });
                this.classList.add('active');
                document.querySelectorAll('[data-attr-panel]').forEach(function (panel) {
                    panel.style.display = (target === 'all' || panel.getAttribute('data-attr-panel') === target) ? 'block' : 'none';
                });
            });
        });

        // Carga diferida del widget oficial de TikTok (solo cuando el visitante se acerca a la sección de redes para no afectar LCP)
        (function () {
            var ttBox = document.getElementById('cmiTiktokContainer');
            if (!ttBox) return;
            var loaded = false;
            function loadTikTok() {
                if (loaded) return;
                loaded = true;
                var s = document.createElement('script');
                s.src = 'https://www.tiktok.com/embed.js';
                s.async = true;
                document.body.appendChild(s);
            }
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    if (entries.some(function (en) { return en.isIntersecting; })) {
                        loadTikTok();
                        io.disconnect();
                    }
                }, { rootMargin: '300px 0px' });
                io.observe(ttBox);
            } else {
                setTimeout(loadTikTok, 1800);
            }
        })();

        // Google Analytics 4 View Item Tracking
        $(document).ready(function () {
            if (typeof gtag === 'function') {
                gtag('event', 'view_item', {
                    'currency': @json($currencyIso),
                    'value': {{ (float) ($inmueble->sale_price ?: ($inmueble->rental_price ?: 0)) }},
                    'items': [{
                        'item_id': @json($inmueble->code),
                        'item_name': @json($inmueble->title),
                        'item_category': @json($categoryName),
                        'price': {{ (float) ($inmueble->sale_price ?: ($inmueble->rental_price ?: 0)) }}
                    }]
                });
            }
        });
    </script>
</body>

</html>
