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

    $agent = $inmueble->agent;
    $agentId = optional($agent)->id ?? 1;
    $agentFullname = optional($agent)->fullname ?? 'Asesor Consulta Mis Inmuebles';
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

    // Galería de fotos limpia (filtrando archivos válidos)
    $galleryPhotos = method_exists($inmueble, 'photoList') ? $inmueble->photoList() : [];

    // Planos limpios (verificando existencia real del archivo en disco para evitar imágenes rotas)
    $otherPlans = method_exists($inmueble, 'mediaList') ? $inmueble->mediaList('plans') : [];
    $allPlans = [];
    $mainPlanFile = trim((string) ($inmueble->main_plan ?? ''), " \t\n\r\0\x0B\"'[]\\");
    if ($mainPlanFile !== '' && strpos($mainPlanFile, '.') !== false && !in_array(strtolower($mainPlanFile), ['null', 'undefined', 'none'], true)) {
        $mainPlanRel = 'properties/plans/' . $inmueble->code . '/main/' . basename($mainPlanFile);
        if (is_file(public_path($mainPlanRel))) {
            $allPlans[] = [
                'url' => asset($mainPlanRel),
                'label' => 'Plano Principal',
            ];
        }
    }
    foreach ($otherPlans as $planFile) {
        $relOthers = 'properties/plans/' . $inmueble->code . '/others/' . $planFile;
        $relRoot = 'properties/plans/' . $inmueble->code . '/' . $planFile;
        $resolvedRel = is_file(public_path($relOthers)) ? $relOthers : (is_file(public_path($relRoot)) ? $relRoot : null);
        if ($resolvedRel !== null) {
            $allPlans[] = [
                'url' => asset($resolvedRel),
                'label' => 'Plano ' . (count($allPlans) + 1),
            ];
        }
    }

    // Audio y video principal verificando existencia real del archivo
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

    // Opciones comerciales y de convivencia (públicas y coherentes con el estado de gestión)
    $allCommercialMeta = \App\Models\Property::commercialOptionsMeta();
    $publicCommercialCards = [
        [
            'key' => 'furnished',
            'label' => 'Amoblado',
            'fa_icon' => 'fa-home',
            'value' => ($inmueble->furnished ?? 'No') === 'Si',
            'always_show' => true,
        ],
        [
            'key' => 'negotiable',
            'label' => 'Precio Negociable',
            'fa_icon' => 'fa-tags',
            'value' => ($inmueble->negotiable ?? 'No') === 'Si',
            'always_show' => true,
        ],
    ];
    if ($isRentalOp && ($hasRentalPrice || $hasAdminPrice || ($inmueble->admin_included ?? 'No') === 'Si')) {
        $publicCommercialCards[] = [
            'key' => 'admin_included',
            'label' => 'Admon Incluida',
            'fa_icon' => 'fa-building-o',
            'value' => ($inmueble->admin_included ?? 'No') === 'Si',
            'always_show' => true,
        ];
    }
    foreach ($allCommercialMeta as $optKey => $optInfo) {
        if (empty($optInfo['public'])) {
            continue;
        }
        if (method_exists($inmueble, 'optionAppliesToOperation') && !$inmueble->optionAppliesToOperation($optInfo['scope'] ?? 'both')) {
            continue;
        }
        $isActiveOpt = ($inmueble->{$optKey} ?? 'No') === 'Si';
        // Mostrar siempre Depósito, Mascotas, Manual de Convivencia y Avalúo Vigente (cuando aplica al servicio); las demás si están activas en Sí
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

    // Atributos seleccionados del inmueble
    $selInternalIds = array_map('intval', is_array($inmueble->internal_attributes) ? $inmueble->internal_attributes : []);
    $selExternalIds = array_map('intval', is_array($inmueble->external_attributes) ? $inmueble->external_attributes : []);
    $selIndustryIds = array_map('intval', is_array($inmueble->industry_attributes) ? $inmueble->industry_attributes : []);
    $selEntityIds = array_map('intval', is_array($inmueble->entities) ? $inmueble->entities : []);

    $matchedInternal = ($internal_attributes ?? collect())->filter(fn($a) => in_array((int) $a->id, $selInternalIds, true))->values();
    $matchedExternal = ($external_attributes ?? collect())->filter(fn($a) => in_array((int) $a->id, $selExternalIds, true))->values();
    $matchedIndustry = ($industry_attributes ?? collect())->filter(fn($a) => in_array((int) $a->id, $selIndustryIds, true))->values();

    // Entidades cercanas enriquecidas con distancia Haversine (si hay GPS en ambos)
    $propLat = is_numeric($inmueble->latitude) ? (float) $inmueble->latitude : null;
    $propLng = is_numeric($inmueble->longitude) ? (float) $inmueble->longitude : null;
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

    // Extractor robusto de ID de YouTube (soporta youtu.be, watch?v=, shorts/, embed/)
    $youtubeEmbedId = null;
    if (!empty($inmueble->link_youtube)) {
        if (preg_match('/(?:youtube\.com\/(?:watch\?.*v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', (string) $inmueble->link_youtube, $ytMatch)) {
            $youtubeEmbedId = $ytMatch[1];
        }
    }

    // QR del inmueble
    $qrPropertySVGClean = '';
    try {
        $qrSvgRaw = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(160)->margin(1)->generate($propertyUrl);
        $qrPropertySVGClean = preg_replace('/<\?xml.*?\?>\s*/', '', $qrSvgRaw);
    } catch (\Throwable $e) {
        $qrPropertySVGClean = '';
    }

    // QR del agente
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

    // Mensajes WhatsApp enriquecidos (siempre dirigido a la línea oficial +57 3203052255)
    $waOfficialNumber = '573203052255';
    $waDirectText = rawurlencode("Hola {$agentFullname}, me interesa el inmueble con código {$inmueble->code} ({$inmueble->title}). Enlace: {$propertyUrl}");
    $waDirectUrl = "https://wa.me/{$waOfficialNumber}?text={$waDirectText}";

    $waShareLines = [
        "🏡 *{$inmueble->title}*",
        "• Código: {$inmueble->code}",
        "• Categoría / Estado: " . trim("{$categoryName} - {$statusName}", ' -'),
        "• Ubicación: " . ($locationSummary ?: 'Consultar'),
        "• Precio: {$primaryPriceDisplay}",
        "• Negociable: " . ($inmueble->negotiable ?: 'No'),
        "• Área Total: " . ($inmueble->total_area ?? '-') . " {$areaSymbol}",
        "• Habitaciones: " . ($inmueble->bedrooms ?? 0) . " | Baños: " . ($inmueble->bathrooms ?? 0) . " | Garajes: " . ($inmueble->garages ?? 0),
        "• Estrato: " . ($stratumName ?: '-') . " | Antigüedad: " . $inmueble->antiquity(),
        "• Amoblado: " . ($inmueble->furnished ?: 'No') . " | Mascotas: " . (($inmueble->pets_allowed ?? 'No') === 'Si' ? 'Sí' : 'No') . " | Depósito: " . (($inmueble->has_deposit ?? 'No') === 'Si' ? 'Sí' : 'No'),
        "• Agente: {$agentFullname}",
        "",
        "Ver fotos y ficha completa aquí: {$propertyUrl}?shared=whatsapp",
    ];
    $waShareUrl = 'https://api.whatsapp.com/send?text=' . rawurlencode(implode("\n", $waShareLines));

    $hasDescription = !empty(trim(strip_tags((string) $inmueble->description)));
    $hasInventory = !empty(trim(strip_tags((string) $inmueble->inventory)));
    $hasRequirements = !empty(trim(strip_tags((string) $inmueble->requirements)));
    $hasCoords = $propLat !== null && $propLng !== null && ($propLat != 0 || $propLng != 0);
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
    <meta name="site_title" content="{{ $inmueble->title . ' - ' . config('app.name') }}" />
    <meta name="author" content="Consulta Mis Inmuebles S.A.S." />
    <meta name="creator" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com" />
    <meta name="designer" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com" />
    <meta name="copyright" content="Ingeniero Fernando Pérez" />
    <meta name="distribution" content="global" />
    <meta name="resource-type" content="document" />
    <meta name="audience" content="all" />
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="google-adsense-account" content="ca-pub-2525109382075091" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com" />
    <link rel="dns-prefetch" href="//www.googletagmanager.com" />
    <meta name="google-signin-scope" content="profile email" />
    <meta name="revisit-after" content="2 days" />
    <meta name="rating" content="General" />
    <meta name="language" content="es" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="google" content="translate" />
    <meta name="classification" content="Business" />
    <meta name="geo.placename" content="{{ $cityName }}" />
    @if($hasCoords)
        <meta name="ICBM" content="{{ $inmueble->latitude . ', ' . $inmueble->longitude }}" />
        <meta name="geo.position" content="{{ $inmueble->latitude . ';' . $inmueble->longitude }}" />
    @endif
    <meta name="DC.title" content="Geo Tag Validator" />
    <meta property="fb:app_id" content="131647651863800" />
    <meta property="og:locale" content="es_CO" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ config('app.name') }}" />
    <meta property="og:title" content="{{ $inmueble->title }}" />
    <meta property="og:description" content="{{ $cleanMetaDesc }}" />
    <meta property="og:url" content="{{ $propertyUrl }}" />
    <meta property="og:image" content="{{ $ogPhotoUrl }}" />
    <meta property="og:image:alt" content="{{ $inmueble->title }} — Cód. {{ $inmueble->code }} | Consulta Mis Inmuebles" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="article:author" content="{{ $agentFullname }}" />
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles" />
    <meta property="article:published_time" content="{{ $inmueble->created_at }}" />
    <meta property="article:modified_time" content="{{ $inmueble->updated_at }}" />
    <meta name="theme-color" content="#6EB04F" />
    <meta name="brand_video_player_color" content="#6EB04F" />
    <meta name="googlebot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa" />
    <meta name="meta-category" content="{{ trim($statusName . ' ' . $categoryName) }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $inmueble->title }}" />
    <meta name="twitter:description" content="{{ $cleanMetaDesc }}" />
    <meta name="twitter:image" content="{{ $ogPhotoUrl }}" />
    <meta name="twitter:image:alt" content="{{ $inmueble->title }} — Cód. {{ $inmueble->code }}" />
    <meta name="twitter:creator" content="@InmueblesCMI" />
    <meta name="twitter:site" content="@InmueblesCMI" />
    <meta name="twitter:label1" content="Publicado por" />
    <meta name="twitter:data1" content="{{ $agentFullname }}" />
    <meta name="twitter:label2" content="{{ $inmueble->title }}" />
    <meta name="twitter:data2" content="3 minutos" />
    <link rel="canonical" href="{{ preg_replace('/^http:\/\//i', 'https://', $propertyUrl) }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
        crossorigin="anonymous"></script>
    @php
        $ldCanonical = preg_replace('/^http:\/\//i', 'https://', $propertyUrl);
        $ldSeller = [
            '@type' => 'RealEstateAgent',
            'name' => 'Consulta Mis Inmuebles S.A.S.',
            'url' => 'https://consultamisinmuebles.com/',
            'telephone' => '+573203052255',
        ];
        $ldBaseOffer = [
            '@type' => 'Offer',
            'url' => $ldCanonical,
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
            'url' => $ldCanonical,
            'image' => $mainPhotoUrl,
            'datePosted' => optional($inmueble->created_at)->toIso8601String(),
            'offers' => count($ldOffers) === 1 ? $ldOffers[0] : $ldOffers,
        ];
        $ldPlace = [
            '@type' => 'Place',
            'name' => $locationSummary ?: ($cityName ?: 'Ibagué, Tolima'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $cityName ?: 'Ibagué',
                'addressRegion' => $stateName ?: 'Tolima',
                'addressCountry' => 'CO',
            ],
        ];
        if (!empty($neighborhoodName)) {
            $ldPlace['address']['streetAddress'] = $neighborhoodName;
        }
        if ($hasCoords) {
            $ldPlace['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $inmueble->latitude,
                'longitude' => (float) $inmueble->longitude,
            ];
        }
        $ldListing['contentLocation'] = $ldPlace;
        if (!empty($inmueble->total_area) && is_numeric($inmueble->total_area)) {
            $ldListing['floorSize'] = [
                '@type' => 'QuantitativeValue',
                'value' => (float) $inmueble->total_area,
                'unitText' => $areaSymbol ?: 'm²',
            ];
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
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Inicio',
                    'item' => 'https://consultamisinmuebles.com/',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $hasRentalPrice ? 'Inmuebles en Arriendo' : 'Inmuebles en Venta',
                    'item' => $hasRentalPrice ? 'https://consultamisinmuebles.com/inmuebles-en-arriendo' : 'https://consultamisinmuebles.com/inmuebles-en-venta',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => (string) $inmueble->title,
                    'item' => $ldCanonical,
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode(['@context' => 'https://schema.org', '@graph' => [$ldListing, $ldBreadcrumbs]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
    @include('theme.frontoffice.layouts.includes.head')
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/backoffice/vendors/magnific-popup/magnific-popup.css') }}">

    <style>
        /* ==================== ESTILOS MODERNOS DETALLE DE INMUEBLE (SCOPED) ==================== */
        .cmi-detail-page {
            color: #1e293b;
            font-size: 14px;
            line-height: 1.6;
        }
        .cmi-detail-page a {
            transition: all 0.18s ease;
        }
        .cmi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 14px rgba(15, 23, 42, 0.05);
        }
        .cmi-card-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin: 0 0 16px;
            padding-bottom: 11px;
            border-bottom: 2px solid #f1f5f9;
            font-size: 18px;
            font-weight: 700;
            color: #1b5e20;
        }
        .cmi-card-title .cmi-title-left {
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }
        .cmi-card-title .fa {
            color: #6EB04F;
            font-size: 18px;
        }
        .cmi-count-pill {
            background: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #c8e6c9;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        /* Hero Header */
        .cmi-hero-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-top: 4px solid #6EB04F;
        }
        .cmi-badges-row {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 12px;
        }
        .cmi-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        .cmi-badge-primary { background: #1b5e20; color: #ffffff; }
        .cmi-badge-green { background: #6EB04F; color: #ffffff; }
        .cmi-badge-dark { background: #0f172a; color: #ffffff; }
        .cmi-badge-amber { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .cmi-badge-blue { background: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
        .cmi-badge-soft { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }

        .cmi-hero-title {
            margin: 0 0 8px;
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.25;
        }
        .cmi-hero-location {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            color: #475569;
            font-size: 14px;
            margin-bottom: 14px;
        }
        .cmi-hero-location .fa {
            color: #6EB04F;
            margin-right: 4px;
        }
        .cmi-action-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }
        .cmi-act-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none !important;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b !important;
            cursor: pointer;
        }
        .cmi-act-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a !important;
        }
        .cmi-act-btn-wa {
            background: #25D366;
            border-color: #20ba5a;
            color: #ffffff !important;
        }
        .cmi-act-btn-wa:hover {
            background: #1ebe5d;
            color: #ffffff !important;
        }
        .cmi-act-btn-pdf {
            background: #1b5e20;
            border-color: #14532d;
            color: #ffffff !important;
        }
        .cmi-act-btn-pdf:hover {
            background: #14532d;
            color: #ffffff !important;
        }
        .cmi-act-btn-3d,
        .cmi-act-btn-3d:link,
        .cmi-act-btn-3d:visited {
            background: linear-gradient(135deg, #0f2d1d, #1b5e20);
            border-color: #1b5e20;
            color: #ffffff !important;
        }
        .cmi-act-btn-3d i {
            color: #fde68a !important;
        }
        .cmi-act-btn-3d:hover,
        .cmi-act-btn-3d:focus {
            background: linear-gradient(135deg, #14532d, #2e7d32);
            border-color: #2e7d32;
            color: #ffffff !important;
        }

        /* ==================== GALERÍA / SLIDER MODERNO DE FOTOS ==================== */
        .cmi-slider-stage {
            position: relative;
            width: 100%;
            height: 480px;
            background: #0f172a;
            border-radius: 10px;
            overflow: hidden;
            user-select: none;
            -webkit-user-select: none;
        }
        @media (max-width: 767px) {
            .cmi-slider-stage { height: 300px; }
        }
        .cmi-slider-track {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.36s cubic-bezier(0.22, 0.61, 0.36, 1);
            will-change: transform;
        }
        .cmi-slide-item {
            flex: 0 0 100%;
            width: 100%;
            height: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            overflow: hidden;
        }
        .cmi-slide-item img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            cursor: zoom-in;
        }
        /* Barra superior de la galería: contador a la izquierda, ampliar a la derecha (nunca choca con flechas) */
        .cmi-slider-topbar {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            z-index: 6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            pointer-events: none;
        }
        .cmi-gallery-counter {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(15, 23, 42, 0.82);
            backdrop-filter: blur(4px);
            color: #ffffff;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }
        .cmi-gallery-counter .fa {
            color: #86efac;
        }
        .cmi-gallery-zoom-btn {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(15, 23, 42, 0.82);
            backdrop-filter: blur(4px);
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.18);
            cursor: pointer;
            transition: background 0.18s ease, transform 0.15s ease;
        }
        .cmi-gallery-zoom-btn:hover {
            background: #1b5e20;
            border-color: #6EB04F;
        }
        /* Flechas deslizantes centradas verticalmente a izquierda y derecha */
        .cmi-slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 6;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(15, 23, 42, 0.72);
            color: #ffffff;
            font-size: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.18s ease, transform 0.15s ease, box-shadow 0.18s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.32);
        }
        .cmi-slider-arrow:hover {
            background: #1b5e20;
            border-color: #6EB04F;
            transform: translateY(-50%) scale(1.06);
        }
        .cmi-slider-arrow.is-prev { left: 14px; }
        .cmi-slider-arrow.is-next { right: 14px; }
        @media (max-width: 600px) {
            .cmi-slider-arrow { width: 36px; height: 36px; font-size: 17px; }
            .cmi-slider-arrow.is-prev { left: 8px; }
            .cmi-slider-arrow.is-next { right: 8px; }
        }
        /* Tira de miniaturas interactivas */
        .cmi-slider-thumbs {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 10px 2px 4px;
            scrollbar-width: thin;
            scrollbar-color: #6EB04F #f1f5f9;
        }
        .cmi-thumb-btn {
            flex: 0 0 auto;
            width: 82px;
            height: 60px;
            padding: 0;
            border: 2px solid transparent;
            border-radius: 7px;
            overflow: hidden;
            background: #0f172a;
            cursor: pointer;
            opacity: 0.62;
            transition: opacity 0.16s ease, border-color 0.16s ease, transform 0.14s ease;
        }
        .cmi-thumb-btn:hover { opacity: 0.92; }
        .cmi-thumb-btn.is-active {
            opacity: 1;
            border-color: #6EB04F;
            box-shadow: 0 0 0 2px rgba(110, 176, 79, 0.28);
            transform: translateY(-1px);
        }
        .cmi-thumb-btn img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        /* Lightbox pantalla completa */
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
        .cmi-lightbox-img {
            max-width: 92vw;
            max-height: 84vh;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.55);
        }
        .cmi-lightbox-close {
            position: fixed;
            top: 18px;
            right: 22px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(15, 23, 42, 0.8);
            color: #ffffff;
            font-size: 22px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            z-index: 100001;
        }
        .cmi-lightbox-close:hover { background: #dc2626; border-color: #dc2626; }
        .cmi-lightbox-counter {
            position: fixed;
            top: 22px;
            left: 22px;
            background: rgba(15, 23, 42, 0.82);
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            z-index: 100001;
        }

        /* Strip de precios + KPIs clave */
        .cmi-price-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        .cmi-price-box {
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            color: #ffffff;
            border-radius: 10px;
            padding: 14px 16px;
        }
        .cmi-price-box.is-secondary {
            background: #f8fafc;
            color: #0f172a;
            border: 1px solid #cbd5e1;
        }
        .cmi-price-label {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.9;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .cmi-price-box.is-secondary .cmi-price-label {
            color: #64748b;
        }
        .cmi-price-old {
            font-size: 13px;
            text-decoration: line-through;
            opacity: 0.78;
            display: block;
        }
        .cmi-price-main {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.2;
        }
        .cmi-price-sub {
            font-size: 11.5px;
            margin-top: 4px;
            opacity: 0.92;
        }

        .cmi-specs-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 576px) {
            .cmi-specs-strip {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .cmi-spec-tile {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 10px;
            text-align: center;
        }
        .cmi-spec-tile .fa {
            font-size: 19px;
            color: #6EB04F;
            margin-bottom: 5px;
            display: block;
        }
        .cmi-spec-val {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }
        .cmi-spec-lbl {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 3px;
            font-weight: 600;
        }

        /* Condiciones Comerciales y Convivencia */
        .cmi-options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
            gap: 10px;
        }
        .cmi-opt-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 13px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .cmi-opt-pill.is-yes {
            background: #f0fdf4;
            border-color: #86efac;
        }
        .cmi-opt-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e2e8f0;
            color: #64748b;
            flex-shrink: 0;
            font-size: 15px;
        }
        .cmi-opt-pill.is-yes .cmi-opt-icon {
            background: #1b5e20;
            color: #ffffff;
        }
        .cmi-opt-text strong {
            display: block;
            font-size: 12.5px;
            color: #0f172a;
            line-height: 1.25;
        }
        .cmi-opt-text span {
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
        }
        .cmi-opt-pill.is-yes .cmi-opt-text span {
            color: #15803d;
        }

        /* Resumen técnico + QR */
        .cmi-summary-layout {
            display: grid;
            grid-template-columns: 1fr 220px;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 767px) {
            .cmi-summary-layout { grid-template-columns: 1fr; }
        }
        .cmi-kv-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 18px;
        }
        @media (max-width: 600px) {
            .cmi-kv-grid { grid-template-columns: 1fr; }
        }
        .cmi-kv-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
        }
        .cmi-kv-row dt {
            font-weight: 600;
            color: #64748b;
            margin: 0;
        }
        .cmi-kv-row dd {
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            text-align: right;
        }
        .cmi-qr-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 12px;
            text-align: center;
        }
        .cmi-qr-box h5 {
            margin: 0 0 10px;
            font-size: 13px;
            font-weight: 700;
            color: #1b5e20;
        }

        /* Atributos en pestañas limpias */
        .cmi-attr-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
        .cmi-attr-tab {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .cmi-attr-tab.active {
            background: #1b5e20;
            border-color: #1b5e20;
            color: #ffffff;
        }
        .cmi-attr-group-block {
            margin-bottom: 16px;
        }
        .cmi-attr-group-block:last-child {
            margin-bottom: 0;
        }
        .cmi-attr-subtitle {
            font-size: 13.5px;
            font-weight: 700;
            color: #1b5e20;
            margin: 0 0 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .cmi-chip-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(205px, 1fr));
            gap: 8px;
        }
        .cmi-attr-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 13px;
            color: #1e293b;
            font-weight: 600;
        }
        .cmi-attr-chip .fa {
            color: #6EB04F;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* Entidades Cercanas enriquecidas */
        .cmi-entity-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 12px;
        }
        .cmi-entity-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #6EB04F;
            border-radius: 10px;
            padding: 13px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .cmi-entity-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .cmi-entity-type {
            display: inline-block;
            background: #e8f5e9;
            color: #1b5e20;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .cmi-entity-dist {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #e0f2fe;
            color: #0369a1;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .cmi-entity-name {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .cmi-entity-meta {
            font-size: 12px;
            color: #64748b;
            line-height: 1.4;
        }
        .cmi-entity-map-link {
            font-size: 12px;
            font-weight: 700;
            color: #1b5e20 !important;
            text-decoration: none;
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .cmi-entity-map-link:hover { text-decoration: underline; }

        /* Planos y multimedia */
        .cmi-plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 14px;
        }
        .cmi-plan-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            background: #f8fafc;
        }
        .cmi-plan-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        .cmi-plan-cap {
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            text-align: center;
        }
        .cmi-map-frame iframe {
            width: 100% !important;
            min-height: 360px;
            border: 0;
            border-radius: 10px;
        }
        .cmi-video-wrap {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 10px;
            background: #000000;
        }
        .cmi-video-wrap iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Simuladores */
        .cmi-sim-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 640px) {
            .cmi-sim-grid { grid-template-columns: 1fr; }
        }
        .cmi-sim-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }
        .cmi-sim-head {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cmi-sim-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #e8f5e9;
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .cmi-sim-head h4 {
            margin: 0;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .cmi-sim-card p {
            margin: 0;
            font-size: 12.5px;
            color: #475569;
            line-height: 1.5;
        }
        .cmi-sim-btn {
            display: inline-block;
            text-align: center;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #1b5e20;
            color: #1b5e20 !important;
            font-weight: 700;
            font-size: 12.5px;
            text-decoration: none !important;
        }
        .cmi-sim-btn:hover {
            background: #1b5e20;
            color: #ffffff !important;
        }

        /* Tarjeta de Agente y Formularios */
        .cmi-agent-box {
            display: grid;
            grid-template-columns: 140px 1fr 160px;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 767px) {
            .cmi-agent-box { grid-template-columns: 1fr; }
        }
        .cmi-agent-avatar {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid #6EB04F;
            display: block;
            margin: 0 auto 10px;
        }
        .cmi-agent-form-divider {
            margin: 22px 0 18px;
            border: 0;
            border-top: 2px solid #f1f5f9;
        }
        .cmi-form-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px 22px;
        }
        .cmi-form-card h3 {
            margin: 0 0 14px;
            font-size: 17px;
            font-weight: 800;
            color: #1b5e20;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cmi-form-card .form-control {
            border-radius: 7px;
            border: 1px solid #cbd5e1;
            box-shadow: none;
            color: #0f172a;
            height: 40px;
        }
        .cmi-form-card textarea.form-control {
            height: auto;
        }
        .cmi-form-card label {
            color: #334155;
            font-weight: 600;
            font-size: 13px;
        }
        .cmi-form-footer-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 10px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }
        .cmi-submit-btn {
            background: #1b5e20 !important;
            border-color: #14532d !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            border-radius: 8px !important;
            padding: 10px 18px !important;
            width: 100%;
        }
        .cmi-submit-btn:hover {
            background: #14532d !important;
        }
        .cmi-cal-btn {
            background: #0f172a !important;
            border-color: #0f172a !important;
            color: #ffffff !important;
            width: 100%;
            font-weight: 700;
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 8px;
        }
        .cmi-cal-btn:hover {
            background: #1e293b !important;
        }
        .cmi-richtext {
            color: #1e293b;
            font-size: 14.5px;
            line-height: 1.7;
            overflow-wrap: break-word;
        }
        .cmi-richtext p { color: #1e293b; }

        /* Sidebar cards */
        .cmi-sidebar-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        }
        .cmi-sidebar-card h3 {
            margin: 0 0 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f1f5f9;
            font-size: 16px;
            font-weight: 800;
            color: #1b5e20;
        }

        /* Similar properties card polish */
        .cmi-similar-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
            margin-bottom: 18px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-similar-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
        }
        .cmi-similar-card a { text-decoration: none !important; color: inherit; display: block; }
        .cmi-similar-img-wrap {
            position: relative;
            height: 185px;
            overflow: hidden;
            background: #0f172a;
        }
        .cmi-similar-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .cmi-similar-price {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(27, 94, 32, 0.92);
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 800;
        }
        .cmi-similar-body {
            padding: 12px 14px;
        }
        .cmi-similar-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cmi-similar-loc {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cmi-similar-specs {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #f1f5f9;
            padding-top: 8px;
            font-size: 12px;
            color: #334155;
            font-weight: 600;
        }

        /* Breadcrumb & theme helpers */
        .green-text, .green-text * { color: #6EB04F; }
        .breadcrumb > li > a { color: #1b5e20 !important; font-weight: 600; }

        @media print {
            .navigation, #sidebar, .cmi-action-bar, #contact-agent, #similar-properties, footer { display: none !important; }
        }
    </style>
</head>

<body class="page-sub-page page-property-detail" id="page-top">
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

        <div id="page-content" class="cmi-detail-page">
            <div class="container">
                <ol class="breadcrumb" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 15px;margin-bottom:18px;">
                    <li><a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a></li>
                    <li><a href="{{ url('/inmuebles') }}">Inmuebles</a></li>
                    @if($cityName)
                        <li><a href="{{ route('frontoffice.consulta-de-inmuebles.search', ['city_id' => $inmueble->city_code]) }}">{{ $cityName }}</a></li>
                    @endif
                    <li class="active">Código {{ $inmueble->code }}</li>
                </ol>
            </div>

            <div class="container">
                <div class="row">
                    {{-- ==================== COLUMNA PRINCIPAL (9 COLS) ==================== --}}
                    <div class="col-md-9 col-sm-12">
                        <section id="property-detail">

                            {{-- 1. HERO HEADER DEL INMUEBLE --}}
                            <div class="cmi-card cmi-hero-card">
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
                                    @if($isSaleOp && ($inmueble->is_new_project ?? 'No') === 'Si')
                                        <span class="cmi-badge cmi-badge-blue"><i class="fa fa-certificate"></i> Para Estrenar</span>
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
                                    <span><i class="fa fa-calendar"></i> Publicado: {{ $inmueble->createdData() }}</span>
                                    <span><i class="fa fa-eye"></i> <strong>{{ number_format((int) ($inmueble->views ?? 0), 0, ',', '.') }}</strong> vistas</span>
                                </div>

                                <div class="cmi-action-bar">
                                    <a href="{{ $waDirectUrl }}" target="_blank" rel="noopener" class="cmi-act-btn cmi-act-btn-wa">
                                        <i class="fa fa-whatsapp"></i> Consultar por WhatsApp
                                    </a>
                                    <a href="{{ url('/detalle-de-inmueble/' . $inmueble->slug . '/inmueble') }}" target="_blank" class="cmi-act-btn cmi-act-btn-pdf">
                                        <i class="fa fa-file-pdf-o"></i> Descargar Ficha PDF
                                    </a>
                                    <a href="{{ route('frontoffice.catalogo.inmueble', $inmueble->slug ?: $inmueble->id) }}#page/1" target="_blank" rel="noopener" class="cmi-act-btn cmi-act-btn-3d"
                                        style="background:linear-gradient(135deg,#0f2d1d,#1b5e20);color:#ffffff !important;border-color:#1b5e20;">
                                        <i class="fa fa-book"></i> Revista 3D (Flipbook)
                                    </a>
                                    <button type="button" onclick="if(window.cmiJumpToSimulator){window.cmiJumpToSimulator();}else{location.hash='#credit-simulators';}" class="cmi-act-btn"
                                        style="background:linear-gradient(135deg,#0369a1,#0f4c81);color:#ffffff !important;border-color:#0369a1;">
                                        <i class="fa fa-calculator" style="color:#fde047;"></i> Simuladores ({{ $isDualOp ? 10 : ($isSaleOp ? 7 : 4) }})
                                    </button>
                                    <a href="{{ $waShareUrl }}" target="_blank" rel="noopener" class="cmi-act-btn">
                                        <i class="fa fa-share-alt"></i> Compartir WhatsApp
                                    </a>
                                    <button type="button" id="copiador" class="cmi-act-btn">
                                        <i class="fa fa-link"></i> Copiar enlace
                                    </button>
                                    <span id="enlace" style="display:none;">{{ $propertyUrl }}</span>
                                    <button type="button" onclick="display()" class="cmi-act-btn">
                                        <i class="fa fa-print"></i> Imprimir
                                    </button>
                                </div>
                            </div>

                            {{-- 2. GALERÍA DE FOTOS (SLIDER MODERNO CON MINIATURAS Y LIGHTBOX) --}}
                            @php
                                $sliderUrls = [];
                                if (!empty($galleryPhotos)) {
                                    foreach ($galleryPhotos as $photo) {
                                        $sliderUrls[] = asset('properties/photos/' . $inmueble->code . '/others/' . $photo);
                                    }
                                } else {
                                    $sliderUrls[] = $mainPhotoUrl;
                                }
                                $totalGalleryCount = count($sliderUrls);
                            @endphp
                            <div class="cmi-card" id="property-gallery" style="padding:14px;">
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
                                            <div class="cmi-slide-item" data-slide-index="{{ $idxSlide }}">
                                                <img src="{{ $slideSrc }}"
                                                    onerror="this.onerror=null;this.src='{{ $idxSlide === 0 ? $defaultPhoto : $mainPhotoUrl }}';"
                                                    alt="{{ $inmueble->title }} - Foto {{ $idxSlide + 1 }} | {{ config('app.name') }}"
                                                    loading="{{ $idxSlide === 0 ? 'eager' : 'lazy' }}"
                                                    fetchpriority="{{ $idxSlide === 0 ? 'high' : 'low' }}"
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

                            {{-- Lightbox de pantalla completa para la galería --}}
                            <div class="cmi-lightbox" id="cmiGalleryLightbox" aria-hidden="true">
                                <span class="cmi-lightbox-counter" id="cmiLightboxCounter"><i class="fa fa-camera" style="color:#86efac;margin-right:6px;"></i> 1 / {{ $totalGalleryCount }}</span>
                                <button type="button" class="cmi-lightbox-close" id="cmiLightboxClose" aria-label="Cerrar">&times;</button>
                                @if($totalGalleryCount > 1)
                                    <button type="button" class="cmi-slider-arrow is-prev" id="cmiLightboxPrev" style="position:fixed;z-index:100001;" aria-label="Foto anterior">
                                        <i class="fa fa-chevron-left"></i>
                                    </button>
                                    <button type="button" class="cmi-slider-arrow is-next" id="cmiLightboxNext" style="position:fixed;z-index:100001;" aria-label="Foto siguiente">
                                        <i class="fa fa-chevron-right"></i>
                                    </button>
                                @endif
                                <img src="{{ $sliderUrls[0] }}" id="cmiLightboxImg" class="cmi-lightbox-img" alt="{{ $inmueble->title }}" />
                            </div>

                            {{-- 3. PRECIOS Y ESPECIFICACIONES CLAVE --}}
                            <div class="cmi-card">
                                @if($isDualOp)
                                    <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;margin-bottom:14px;background:linear-gradient(135deg,#f0f9ff,#ecfdf5);border:1px solid #bae6fd;color:#0c4a6e;font-size:13px;font-weight:700;">
                                        <i class="fa fa-exchange" style="font-size:16px;color:#0284c7;"></i>
                                        <span><strong>Disponibilidad Dual:</strong> Este inmueble está disponible simultáneamente en modalidad de <strong>Venta</strong> y <strong>Arriendo</strong>.</span>
                                    </div>
                                @endif
                                <div class="cmi-price-grid">
                                    @if($showSalePriceBox)
                                        <div class="cmi-price-box" @if($isDualOp) style="background:linear-gradient(135deg,#0f4c81,#0369a1);" @endif>
                                            <div class="cmi-price-label"><i class="fa fa-home"></i> Precio de Venta</div>
                                            @if($hasSalePriceOld)
                                                <span class="cmi-price-old">{{ $currencySymbol }} {{ $inmueble->money_sale_price_old() }} {{ $currencyIso }}</span>
                                            @endif
                                            <div class="cmi-price-main">{{ $currencySymbol }} {{ $inmueble->money_sale_price() }} <small style="color:#e0f2fe;font-size:13px;">{{ $currencyIso }}</small></div>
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
                                            <div class="cmi-price-main">{{ $currencySymbol }} {{ $inmueble->money_rental_price() }} <small style="color:#dcfce7;font-size:13px;">{{ $currencyIso }} / mes</small></div>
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

                                    @if($hasAdminPrice)
                                        <div class="cmi-price-box is-secondary">
                                            <div class="cmi-price-label">Valor Administración</div>
                                            <div class="cmi-price-main" style="font-size:18px;">{{ $currencySymbol }} {{ $inmueble->money_administration_price() }} <small style="color:#64748b;font-size:12px;">{{ $currencyIso }}</small></div>
                                            <div class="cmi-price-sub" style="color:#15803d;font-weight:700;">
                                                @if($isRentalOp)
                                                    {{ $inmueble->admin_included === 'Si' ? 'Incluida en el canon' : 'No incluida en el canon' }}
                                                @else
                                                    Cuota mensual de administración (PH)
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if($showSwapPriceBox)
                                        <div class="cmi-price-box is-secondary">
                                            <div class="cmi-price-label">Valor en Permuta</div>
                                            <div class="cmi-price-main" style="font-size:18px;">{{ $currencySymbol }} {{ $inmueble->money_swap_price() }} <small style="color:#64748b;font-size:12px;">{{ $currencyIso }}</small></div>
                                        </div>
                                    @endif
                                </div>

                                {{-- BARRA DE ACCESO RÁPIDO A SIMULADORES APLICADOS A ESTE INMUEBLE --}}
                                @php
                                    $qSaleVal = is_numeric($inmueble->sale_price) && (float) $inmueble->sale_price > 0 ? (float) $inmueble->sale_price : 0;
                                    $qRentVal = is_numeric($inmueble->rental_price) && (float) $inmueble->rental_price > 0 ? (float) $inmueble->rental_price : 0;
                                    $qAdminVal = (($inmueble->admin_included ?? 'No') === 'Si') ? 0 : (is_numeric($inmueble->administration_price) ? (float) $inmueble->administration_price : 0);
                                    $qEstHipCuota = $qSaleVal > 0 ? round(($qSaleVal * 0.70) * 0.0114) : 0;
                                    $qEstMinIncome = $qRentVal > 0 ? round(($qRentVal + $qAdminVal) * 2) : 0;
                                @endphp
                                <div style="margin:14px 0 16px;padding:12px 14px;border-radius:11px;background:linear-gradient(135deg,#f0fdf4,#f0f9ff);border:1px solid #bbf7d0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                                    <div style="font-size:12.5px;color:#0f172a;line-height:1.45;">
                                        <strong style="color:#14532d;"><i class="fa fa-calculator" style="color:#1b5e20;"></i> Simula este inmueble al instante:</strong>
                                        @if($isSaleOp && $qSaleVal > 0)
                                            <span>Cuota hipotecaria aprox. desde <strong style="color:#0369a1;">${{ number_format($qEstHipCuota, 0, ',', '.') }}/mes</strong></span>
                                        @endif
                                        @if($isDualOp && $qSaleVal > 0 && $qRentVal > 0)
                                            <span> · </span>
                                        @endif
                                        @if($isRentalOp && $qRentVal > 0)
                                            <span>Ingreso mín. arriendo (2×): <strong style="color:#15803d;">${{ number_format($qEstMinIncome, 0, ',', '.') }}/mes</strong></span>
                                        @endif
                                    </div>
                                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                        @if($isSaleOp)
                                            <button type="button" onclick="window.cmiJumpToSimulator('hipotecario')" class="cmi-act-btn" style="padding:5px 10px;font-size:11.5px;background:#1b5e20;color:#ffffff !important;border-color:#14532d;">
                                                <i class="fa fa-university"></i> Crédito
                                            </button>
                                            <button type="button" onclick="window.cmiJumpToSimulator('gastos')" class="cmi-act-btn" style="padding:5px 10px;font-size:11.5px;">
                                                <i class="fa fa-balance-scale"></i> Escrituración
                                            </button>
                                            <button type="button" onclick="window.cmiJumpToSimulator('capacidad')" class="cmi-act-btn" style="padding:5px 10px;font-size:11.5px;">
                                                <i class="fa fa-check-circle"></i> ¿Me alcanza?
                                            </button>
                                        @endif
                                        @if($isRentalOp)
                                            <button type="button" onclick="window.cmiJumpToSimulator('requisitos')" class="cmi-act-btn" style="padding:5px 10px;font-size:11.5px;background:#1b5e20;color:#ffffff !important;border-color:#14532d;">
                                                <i class="fa fa-shield"></i> Requisitos y Póliza
                                            </button>
                                            <button type="button" onclick="window.cmiJumpToSimulator('arriendo')" class="cmi-act-btn" style="padding:5px 10px;font-size:11.5px;">
                                                <i class="fa fa-line-chart"></i> IPC 5,10%
                                            </button>
                                            <button type="button" onclick="window.cmiJumpToSimulator('canon_ley820')" class="cmi-act-btn" style="padding:5px 10px;font-size:11.5px;">
                                                <i class="fa fa-gavel"></i> Prorrateo
                                            </button>
                                        @endif
                                        <button type="button" onclick="window.cmiJumpToSimulator('rentabilidad')" class="cmi-act-btn" style="padding:5px 10px;font-size:11.5px;">
                                            <i class="fa fa-pie-chart"></i> ROI / Comprar vs Arrendar
                                        </button>
                                    </div>
                                </div>

                                <div class="cmi-specs-strip">
                                    <div class="cmi-spec-tile" title="{{ $areaUnitName }}">
                                        <i class="fa fa-expand"></i>
                                        <div class="cmi-spec-val">{{ $inmueble->total_area ?: ($inmueble->area ?: '-') }} {{ $areaSymbol }}</div>
                                        <div class="cmi-spec-lbl">Área Total</div>
                                    </div>
                                    @if(!empty($inmueble->built_area) && (float) $inmueble->built_area > 0)
                                        <div class="cmi-spec-tile" title="{{ $areaUnitName }}">
                                            <i class="fa fa-object-group"></i>
                                            <div class="cmi-spec-val">{{ $inmueble->built_area }} {{ $areaSymbol }}</div>
                                            <div class="cmi-spec-lbl">Construida</div>
                                        </div>
                                    @endif
                                    <div class="cmi-spec-tile">
                                        <i class="fa fa-bed"></i>
                                        <div class="cmi-spec-val">{{ $inmueble->bedrooms ?? 0 }}</div>
                                        <div class="cmi-spec-lbl">Habitaciones</div>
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
                                        <i class="fa fa-bars"></i>
                                        <div class="cmi-spec-val">{{ $inmueble->floors ?? 0 }}</div>
                                        <div class="cmi-spec-lbl">Pisos</div>
                                    </div>
                                    @if($stratumName)
                                        <div class="cmi-spec-tile">
                                            <i class="fa fa-signal"></i>
                                            <div class="cmi-spec-val">{{ $stratumName }}</div>
                                            <div class="cmi-spec-lbl">Estrato</div>
                                        </div>
                                    @endif
                                    <div class="cmi-spec-tile">
                                        <i class="fa fa-clock-o"></i>
                                        <div class="cmi-spec-val" style="font-size:13.5px;">{{ $inmueble->antiquity() }}</div>
                                        <div class="cmi-spec-lbl">Antigüedad</div>
                                    </div>
                                </div>
                            </div>

                            {{-- 4. CONDICIONES COMERCIALES, DEPÓSITO, MASCOTAS Y CONVIVENCIA --}}
                            @if(!empty($publicCommercialCards))
                                <div class="cmi-card" id="commercial-options">
                                    <h2 class="cmi-card-title">
                                        <span class="cmi-title-left"><i class="fa fa-sliders"></i> Condiciones Comerciales, Servicios y Convivencia</span>
                                    </h2>
                                    <div class="cmi-options-grid">
                                        @foreach($publicCommercialCards as $cardOpt)
                                            <div class="cmi-opt-pill {{ $cardOpt['value'] ? 'is-yes' : '' }}" title="{{ $cardOpt['hint'] ?? '' }}">
                                                <span class="cmi-opt-icon"><i class="fa {{ $cardOpt['fa_icon'] }}"></i></span>
                                                <div class="cmi-opt-text">
                                                    <strong>{{ $cardOpt['label'] }}</strong>
                                                    <span>
                                                        @if($cardOpt['value'])
                                                            <i class="fa fa-check-circle"></i> Sí disponible
                                                        @else
                                                            <i class="fa fa-times-circle-o"></i> No
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- 5. FORMULARIO MÓVIL DE CONTACTO (SOLO XS/SM) --}}
                            <div class="cmi-card visible-xs visible-sm">
                                <div class="cmi-form-card" style="background:#ffffff;border:none;padding:0;">
                                    <h3><i class="fa fa-envelope" style="color:#6EB04F;"></i> Contactar al Agente / Agendar Visita</h3>
                                    <form id="form-contact-agent-mobile" method="POST"
                                        action="{{ route('frontoffice.detalle-de-inmueble.store_agent', $inmueble) }}"
                                        class="clearfix">
                                        @csrf
                                        <div class="form-group" style="display:none;">
                                            <input type="text" name="honeypot_agent_name" value="" autocomplete="off" tabindex="-1">
                                        </div>
                                        <div class="row">
                                            <div class="col-xs-12 form-group">
                                                <label for="mobile_name">Nombre <em style="color:#dc2626;">*</em></label>
                                                <input type="text" class="form-control" id="mobile_name" name="name" value="{{ old('name') }}" required autocomplete="off">
                                            </div>
                                            <div class="col-xs-12 form-group">
                                                <label for="mobile_email">Email <em style="color:#dc2626;">*</em></label>
                                                <input type="email" class="form-control" id="mobile_email" name="email" value="{{ old('email') }}" required autocomplete="off">
                                            </div>
                                            <div class="col-xs-12 form-group">
                                                <label for="mobile_phone">Celular <em style="color:#dc2626;">*</em></label>
                                                <input type="number" class="form-control" id="mobile_phone" name="phone" value="{{ old('phone') }}" required autocomplete="off">
                                            </div>
                                            <div class="col-xs-12 form-group">
                                                <label for="mobile_message">Mensaje <em style="color:#dc2626;">*</em></label>
                                                <textarea class="form-control" id="mobile_message" rows="2" name="message" required>{{ old('message') }}</textarea>
                                            </div>
                                            <div class="col-xs-12">
                                                <p style="font-size:12.5px;color:#1b5e20;font-weight:700;margin-bottom:8px;">
                                                    <i class="fa fa-calendar-check-o"></i> Agendar visita (con 24 horas de anterioridad)
                                                </p>
                                            </div>
                                            <div class="col-xs-6 form-group">
                                                <label for="mobile_date">Fecha <em style="color:#dc2626;">*</em></label>
                                                <input type="date" class="form-control" id="mobile_date" name="date" value="{{ old('date') }}" required autocomplete="off">
                                            </div>
                                            <div class="col-xs-6 form-group">
                                                <label for="mobile_time">Hora <em style="color:#dc2626;">*</em></label>
                                                <input type="time" class="form-control" id="mobile_time" name="time" value="{{ old('time') }}" required autocomplete="off">
                                            </div>
                                        </div>
                                        <button type="button" class="btn cmi-cal-btn" onclick="openGoogleCalendar('form-contact-agent-mobile')">
                                            <i class="fa fa-calendar"></i> Guardar en Google Calendar
                                        </button>
                                        <div class="form-group form-check" style="margin-top:8px;">
                                            <label class="form-check-label" for="mobile_accepted" style="font-weight:normal;">
                                                <input type="checkbox" class="form-check-input" id="mobile_accepted" name="accepted" required>
                                                <em style="color:#dc2626;">*</em>
                                                <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" style="font-weight:700;color:#1b5e20;">
                                                    Acepto políticas de protección de datos personales
                                                </a>
                                            </label>
                                        </div>
                                        <input type="hidden" name="type_form_id" value="12" />
                                        <input type="hidden" name="property_id" value="{{ $inmueble->id }}" />
                                        <input type="hidden" name="agent_id" value="{{ $agentId }}" />
                                        <input type="hidden" name="agency_id" value="{{ $agencyId }}" />
                                        <input type="hidden" name="ceo_id" value="1" />
                                        <input type="hidden" name="address_ip" value="{{ Request::ip() }}" />
                                        <input type="hidden" name="subject" value="Código del Inmueble: {{ $inmueble->code }}" />
                                        <button type="submit" class="g-recaptcha btn cmi-submit-btn" id="submitButtonMobile"
                                            data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback="onSubmitMobile" data-action="submit">
                                            <i class="fa fa-paper-plane"></i> Enviar Mensaje
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- 6. RESUMEN DETALLADO + QR --}}
                            <div class="cmi-card" id="quick-summary">
                                <h2 class="cmi-card-title">
                                    <span class="cmi-title-left"><i class="fa fa-list-alt"></i> Ficha Técnica y Resumen</span>
                                </h2>
                                <div class="cmi-summary-layout">
                                    <dl class="cmi-kv-grid" style="margin:0;">
                                        <div class="cmi-kv-row"><dt>Código</dt><dd>{{ $inmueble->code }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Estado de gestión</dt><dd>{{ $statusName ?: 'Indefinido' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Categoría</dt><dd>{{ $categoryName ?: 'Indefinido' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Condición</dt><dd>{{ $conditionName ?: 'Indefinido' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Zona</dt><dd>{{ $zoneName ?: 'Indefinido' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Estrato</dt><dd>{{ $stratumName ?: 'Indefinido' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>País</dt><dd>{{ $countryName ?: '-' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Departamento</dt><dd>{{ $stateName ?: '-' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Ciudad / Municipio</dt><dd>{{ $cityName ?: '-' }}</dd></div>
                                        @if($neighborhoodName)
                                            <div class="cmi-kv-row"><dt>Barrio / Sector</dt><dd>{{ $neighborhoodName }}</dd></div>
                                        @endif
                                        @if($complexName)
                                            <div class="cmi-kv-row"><dt>Complejo</dt><dd>{{ trim($typeComplexName . ' ' . $complexName) }}</dd></div>
                                        @endif
                                        <div class="cmi-kv-row"><dt>Área de Terreno</dt><dd>{{ !empty($inmueble->area) ? $inmueble->area . ' ' . $areaSymbol : '-' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Área Construida</dt><dd>{{ !empty($inmueble->built_area) ? $inmueble->built_area . ' ' . $areaSymbol : '-' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Área Total</dt><dd>{{ !empty($inmueble->total_area) ? $inmueble->total_area . ' ' . $areaSymbol : '-' }}</dd></div>
                                        @php $rawAntiquityYear = $inmueble->getRawOriginal('antiquity'); @endphp
                                        <div class="cmi-kv-row"><dt>Año / Antigüedad</dt><dd>{{ $rawAntiquityYear ? $rawAntiquityYear . ' (' . $inmueble->antiquity() . ')' : '-' }}</dd></div>
                                        <div class="cmi-kv-row"><dt>Moneda</dt><dd>{{ $currencyIso }}</dd></div>
                                    </dl>

                                    <div class="cmi-qr-box">
                                        <h5><i class="fa fa-qrcode"></i> Escanea este Inmueble</h5>
                                        @if ($qrPropertySVGClean !== '')
                                            <div style="display:inline-block;background:#fff;padding:8px;border-radius:8px;border:1px solid #e2e8f0;" title="{{ $inmueble->title }}">
                                                {!! $qrPropertySVGClean !!}
                                            </div>
                                        @endif
                                        <div style="margin-top:10px;">
                                            <a href="https://api.whatsapp.com/send?text=A%20Consulta%20Mis%20Inmuebles%20S.A.S.%20le%20encantar%C3%ADa%20recibir%20tus%20comentarios.%20Publica%20una%20opini%C3%B3n%20en%20nuestro%20perfil.%0Ahttps%3A%2F%2Fg.page%2Fr%2FCVA-AcfBy6w3EB0%2Freview"
                                                target="_blank" rel="noopener" style="font-size:12px;color:#1b5e20;font-weight:700;">
                                                <i class="fa fa-star"></i> Califica nuestra atención
                                            </a>
                                        </div>
                                        <div style="margin-top:8px;">
                                            <div class="fb-like" data-share="true" data-width="180" data-layout="button_count" data-show-faces="false"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- BLOQUE ADSENSE NO INTRUSIVO (altura reservada sin CLS) --}}
                            @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'in-article', 'margin' => '0 0 22px'])

                            {{-- 7. DESCRIPCIÓN, AUDIO, REQUISITOS E INVENTARIO --}}
                            @if($hasDescription || $hasMainAudio || $hasRequirements || $hasInventory)
                                <div class="cmi-card" id="description">
                                    @if($hasDescription)
                                        <h2 class="cmi-card-title">
                                            <span class="cmi-title-left"><i class="fa fa-align-left"></i> Descripción del Inmueble</span>
                                        </h2>
                                        <div class="cmi-richtext">
                                            {!! $inmueble->description !!}
                                        </div>
                                    @endif

                                    @if ($hasMainAudio)
                                        <div style="margin-top:20px;padding:14px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;">
                                            <div style="font-weight:700;color:#1b5e20;margin-bottom:8px;">
                                                <i class="fa fa-volume-up"></i> Audio descriptivo del inmueble
                                            </div>
                                            <audio controls style="width:100%;">
                                                <source src="{{ asset($mainAudioRel) }}" type="audio/mp3">
                                                Tu navegador no soporta el elemento de audio.
                                            </audio>
                                        </div>
                                    @endif

                                    @if($hasRequirements)
                                        <div style="margin-top:22px;padding-top:18px;border-top:1px solid #e2e8f0;">
                                            <h3 class="cmi-card-title" style="font-size:16px;margin-bottom:12px;">
                                                <span class="cmi-title-left"><i class="fa fa-file-text-o"></i> Requisitos para Arriendo / Compra</span>
                                            </h3>
                                            <div class="cmi-richtext">{!! $inmueble->requirements !!}</div>
                                        </div>
                                    @endif

                                    @if($hasInventory)
                                        <div style="margin-top:22px;padding-top:18px;border-top:1px solid #e2e8f0;">
                                            <h3 class="cmi-card-title" style="font-size:16px;margin-bottom:12px;">
                                                <span class="cmi-title-left"><i class="fa fa-check-square-o"></i> Inventario del Inmueble</span>
                                            </h3>
                                            <div class="cmi-richtext">{!! $inmueble->inventory !!}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- 7B. SIMULADORES FINANCIEROS DINÁMICOS APLICADOS A ESTE INMUEBLE CON GRÁFICAS INTERACTIVAS (2026) --}}
                            @include('theme.frontoffice.pages.detalle-de-inmueble.partials.property-simulators')

                            {{-- 8. ATRIBUTOS INTERNOS, EXTERNOS Y DEL SECTOR --}}
                            @php
                                $totalAttrsCount = $matchedInternal->count() + $matchedExternal->count() + $matchedIndustry->count();
                            @endphp
                            @if($totalAttrsCount > 0)
                                <div class="cmi-card" id="property-features">
                                    <h2 class="cmi-card-title">
                                        <span class="cmi-title-left"><i class="fa fa-check-circle"></i> Características y Comodidades</span>
                                        <span class="cmi-count-pill">{{ $totalAttrsCount }} características</span>
                                    </h2>

                                    <div class="cmi-attr-tabs" id="cmiAttrFilterTabs">
                                        <button type="button" class="cmi-attr-tab active" data-attr-tab="all">
                                            <i class="fa fa-th-large"></i> Todas ({{ $totalAttrsCount }})
                                        </button>
                                        @if($matchedInternal->isNotEmpty())
                                            <button type="button" class="cmi-attr-tab" data-attr-tab="internal">
                                                <i class="fa fa-home"></i> Internas ({{ $matchedInternal->count() }})
                                            </button>
                                        @endif
                                        @if($matchedExternal->isNotEmpty())
                                            <button type="button" class="cmi-attr-tab" data-attr-tab="external">
                                                <i class="fa fa-tree"></i> Externas / Zonas Comunes ({{ $matchedExternal->count() }})
                                            </button>
                                        @endif
                                        @if($matchedIndustry->isNotEmpty())
                                            <button type="button" class="cmi-attr-tab" data-attr-tab="industry">
                                                <i class="fa fa-map-signs"></i> Del Sector ({{ $matchedIndustry->count() }})
                                            </button>
                                        @endif
                                    </div>

                                    @if($matchedInternal->isNotEmpty())
                                        <div class="cmi-attr-group-block" data-attr-panel="internal">
                                            <h3 class="cmi-attr-subtitle"><i class="fa fa-home"></i> Características Internas</h3>
                                            <div class="cmi-chip-grid">
                                                @foreach($matchedInternal as $attr)
                                                    <div class="cmi-attr-chip"><i class="fa fa-check"></i><span>{{ $attr->name }}</span></div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($matchedExternal->isNotEmpty())
                                        <div class="cmi-attr-group-block" data-attr-panel="external">
                                            <h3 class="cmi-attr-subtitle"><i class="fa fa-tree"></i> Características Externas y Zonas Comunes</h3>
                                            <div class="cmi-chip-grid">
                                                @foreach($matchedExternal as $attr)
                                                    <div class="cmi-attr-chip"><i class="fa fa-check"></i><span>{{ $attr->name }}</span></div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($matchedIndustry->isNotEmpty())
                                        <div class="cmi-attr-group-block" data-attr-panel="industry">
                                            <h3 class="cmi-attr-subtitle"><i class="fa fa-map-signs"></i> Características del Sector</h3>
                                            <div class="cmi-chip-grid">
                                                @foreach($matchedIndustry as $attr)
                                                    <div class="cmi-attr-chip"><i class="fa fa-check"></i><span>{{ $attr->name }}</span></div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- 9. ENTIDADES CERCANAS (CON TIPO, UBICACIÓN, DISTANCIA GPS Y MAPA) --}}
                            @if($matchedEntities->isNotEmpty())
                                <div class="cmi-card" id="nearby-entities">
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
                                                $distText = null;
                                                if ($ent->_distance_km !== null) {
                                                    $distText = $ent->_distance_km < 1
                                                        ? round($ent->_distance_km * 1000) . ' m'
                                                        : number_format($ent->_distance_km, 1, ',', '.') . ' km';
                                                }
                                                $entMapUrl = !empty($ent->map_link)
                                                    ? $ent->map_link
                                                    : ((is_numeric($ent->latitude) && is_numeric($ent->longitude))
                                                        ? ('https://www.google.com/maps/search/?api=1&query=' . $ent->latitude . ',' . $ent->longitude)
                                                        : null);
                                            @endphp
                                            <div class="cmi-entity-card">
                                                <div class="cmi-entity-top">
                                                    <span class="cmi-entity-type">{{ $entType }}</span>
                                                    @if($distText)
                                                        <span class="cmi-entity-dist"><i class="fa fa-location-arrow"></i> {{ $distText }}</span>
                                                    @endif
                                                </div>
                                                <h4 class="cmi-entity-name">{{ $ent->name }}</h4>
                                                @if(!empty($ent->address) || $entPlace)
                                                    <div class="cmi-entity-meta">
                                                        @if(!empty($ent->address))
                                                            <div><i class="fa fa-road"></i> {{ $ent->address }}</div>
                                                        @endif
                                                        @if($entPlace)
                                                            <div><i class="fa fa-map-o"></i> {{ $entPlace }}</div>
                                                        @endif
                                                    </div>
                                                @endif
                                                @if($entMapUrl)
                                                    <a href="{{ $entMapUrl }}" target="_blank" rel="noopener" class="cmi-entity-map-link">
                                                        <i class="fa fa-external-link"></i> Ver ubicación en mapa
                                                    </a>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- 10. PLANOS DEL INMUEBLE --}}
                            @if(!empty($allPlans))
                                <div class="cmi-card" id="floor-plans">
                                    <h2 class="cmi-card-title">
                                        <span class="cmi-title-left"><i class="fa fa-map"></i> Planos del Inmueble</span>
                                        <span class="cmi-count-pill">{{ count($allPlans) }}</span>
                                    </h2>
                                    <div class="cmi-plans-grid">
                                        @foreach($allPlans as $planItem)
                                            <div class="cmi-plan-card">
                                                <a href="{{ $planItem['url'] }}" target="_blank" rel="noopener">
                                                    <img src="{{ $planItem['url'] }}"
                                                        onerror="var card=this.closest('.cmi-plan-card');if(card)card.style.display='none';"
                                                        alt="{{ $planItem['label'] }} - {{ $inmueble->title }}" class="image-popup">
                                                </a>
                                                <div class="cmi-plan-cap">{{ $planItem['label'] }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- 11. VIDEOS (HTML5, YOUTUBE Y FACEBOOK) --}}
                            @if($hasMainVideo || $youtubeEmbedId || !empty($inmueble->link_facebook))
                                <div class="cmi-card" id="property-videos">
                                    <h2 class="cmi-card-title">
                                        <span class="cmi-title-left"><i class="fa fa-video-camera"></i> Recorrido en Video</span>
                                    </h2>

                                    @if($hasMainVideo)
                                        <div style="margin-bottom:18px;">
                                            <video controls preload="metadata" poster="{{ $mainPhotoUrl }}"
                                                style="width:100%;max-height:420px;border-radius:10px;background:#000;"
                                                title="{{ $inmueble->title . ' | ' . config('app.name') }}">
                                                <source src="{{ asset($mainVideoRel) }}" type="video/mp4" />
                                                Tu navegador no soporta HTML5 Video.
                                            </video>
                                        </div>
                                    @endif

                                    @if($youtubeEmbedId)
                                        <div class="cmi-video-wrap" style="margin-bottom:18px;">
                                            <iframe src="https://www.youtube.com/embed/{{ $youtubeEmbedId }}"
                                                title="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                allowfullscreen></iframe>
                                        </div>
                                    @endif

                                    @if(!empty($inmueble->link_facebook))
                                        <div style="text-align:center;">
                                            <div class="fb-video" data-href="{{ $inmueble->link_facebook }}" data-width="550" data-show-text="true">
                                                <blockquote cite="{{ $inmueble->link_facebook }}" class="fb-xfbml-parse-ignore">
                                                    <a href="{{ $inmueble->link_facebook }}">Ver video en Facebook</a>
                                                </blockquote>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- 12. MAPAS DE UBICACIÓN (GOOGLE MAPS Y WAZE) --}}
                            @if(!empty($inmueble->map_code) || $hasCoords)
                                <div class="cmi-card" id="property-map">
                                    <h2 class="cmi-card-title">
                                        <span class="cmi-title-left"><i class="fa fa-globe"></i> Ubicación en Mapa</span>
                                        @if(!empty($inmueble->map_link))
                                            <a href="{{ $inmueble->map_link }}" target="_blank" rel="noopener" class="cmi-act-btn" style="font-size:12px;padding:4px 10px;">
                                                <i class="fa fa-external-link"></i> Abrir Google Maps
                                            </a>
                                        @endif
                                    </h2>

                                    @if(!empty($inmueble->map_code))
                                        <div class="cmi-map-frame" style="margin-bottom:{{ $hasCoords ? '18px' : '0' }};">
                                            {!! $inmueble->map_code !!}
                                        </div>
                                    @endif

                                    @if($hasCoords)
                                        <div style="margin-top:6px;">
                                            <h3 class="cmi-attr-subtitle" style="margin-bottom:10px;"><i class="fa fa-car"></i> Cómo llegar con Waze</h3>
                                            <div class="cmi-map-frame">
                                                <iframe src="https://embed.waze.com/es/iframe?zoom=16&lat={{ $inmueble->latitude }}&lon={{ $inmueble->longitude }}&pin=1"
                                                    height="380" allowfullscreen></iframe>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- BLOQUE ADSENSE COMPLEMENTARIO LIMPIO --}}
                            @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '0 0 22px'])

                            {{-- 14. AGENTE INMOBILIARIO Y FORMULARIO ABAJO (ANCHO COMPLETO) --}}
                            <div class="cmi-card" id="contact-agent">
                                <h2 class="cmi-card-title">
                                    <span class="cmi-title-left"><i class="fa fa-user-circle"></i> Agente Inmobiliario Responsable</span>
                                </h2>

                                {{-- Perfil del agente arriba --}}
                                <div class="cmi-agent-box">
                                    <div style="text-align:center;">
                                        <a href="{{ $agentUrl }}">
                                            @if($agentPhoto)
                                                <img src="{{ asset('images/users/photos/' . $agentPhoto) }}"
                                                    class="cmi-agent-avatar"
                                                    alt="{{ $agentFullname . ' | ' . config('app.name') }}"
                                                    title="{{ $agentFullname }}" />
                                            @endif
                                        </a>
                                    </div>

                                    <div>
                                        <h3 style="margin:0 0 6px;font-size:20px;font-weight:800;color:#0f172a;">
                                            <a href="{{ $agentUrl }}" style="color:#0f172a;text-decoration:none;">{{ $agentFullname }}</a>
                                        </h3>
                                        @if($agentDescription)
                                            <p style="font-style:italic;color:#475569;margin-bottom:12px;font-size:13.5px;">"{{ $agentDescription }}"</p>
                                        @endif

                                        <dl style="margin:0 0 14px;">
                                            @if($agentCode)
                                                <div class="cmi-kv-row"><dt>Código Agente</dt><dd style="color:#1b5e20;">{{ $agentCode }}</dd></div>
                                            @endif
                                            <div class="cmi-kv-row">
                                                <dt>Celular</dt>
                                                <dd>
                                                    <span id="myphone" style="font-weight:800;margin-right:6px;">{{ $agentPhoneTwo }}</span>
                                                    <a id="show-hide" href="javascript:void(0)" class="cmi-badge cmi-badge-green" style="text-decoration:none;">Mostrar número</a>
                                                </dd>
                                            </div>
                                            <div class="cmi-kv-row">
                                                <dt>Email</dt>
                                                <dd><a href="mailto:{{ $agentEmailTwo }}" style="color:#1b5e20;">{{ $agentEmailTwo }}</a></dd>
                                            </div>
                                        </dl>

                                        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
                                            <a href="{{ $waDirectUrl }}" target="_blank" rel="noopener" class="cmi-act-btn cmi-act-btn-wa">
                                                <i class="fa fa-whatsapp"></i> Chatear con {{ explode(' ', $agentFullname)[0] }}
                                            </a>
                                            <a href="https://www.facebook.com/consultamisinmuebles" target="_blank" rel="noopener" class="cmi-act-btn" title="Facebook"><i class="fa fa-facebook"></i></a>
                                            <a href="https://www.instagram.com/consultamisinmuebles" target="_blank" rel="noopener" class="cmi-act-btn" title="Instagram"><i class="fa fa-instagram"></i></a>
                                            <a href="https://www.youtube.com/@consultamisinmuebles" target="_blank" rel="noopener" class="cmi-act-btn" title="YouTube"><i class="fa fa-youtube-play"></i></a>
                                        </div>

                                        @if(!empty($agentBarcode))
                                            <div style="margin-top:8px;">
                                                <div style="font-size:11.5px;font-weight:700;color:#64748b;margin-bottom:4px;">Código de Barras del Agente</div>
                                                <img src="{{ asset('images/users/barcodes/' . $agentBarcode) }}" style="max-width:260px;height:44px;" alt="{{ $agentFullname }}" />
                                            </div>
                                        @endif
                                    </div>

                                    <div style="text-align:center;">
                                        @if($qrAgentSVGClean !== '')
                                            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px;display:inline-block;" title="QR {{ $agentFullname }}">
                                                <div style="font-size:11.5px;font-weight:700;color:#1b5e20;margin-bottom:6px;"><i class="fa fa-qrcode"></i> QR del Agente</div>
                                                {!! $qrAgentSVGClean !!}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <hr class="cmi-agent-form-divider">

                                {{-- Formulario Contactar Agente debajo, amplio y ordenado --}}
                                <div class="cmi-form-card">
                                    <h3><i class="fa fa-envelope-o" style="color:#6EB04F;"></i> Contactar Agente Inmobiliario y Agendar Visita</h3>
                                    <form id="form-contact-agent" method="POST"
                                        action="{{ route('frontoffice.detalle-de-inmueble.store_agent', $inmueble) }}"
                                        class="clearfix">
                                        @csrf
                                        @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'agent'])

                                        <div class="row">
                                            <div class="col-md-4 col-sm-12 form-group">
                                                <label for="main_name">Nombre Completo <em style="color:#dc2626;">*</em></label>
                                                <input type="text" class="form-control" id="main_name" name="name" value="{{ old('name') }}" placeholder="Tu nombre" required autocomplete="off">
                                            </div>
                                            <div class="col-md-4 col-sm-6 form-group">
                                                <label for="main_email">Correo Electrónico <em style="color:#dc2626;">*</em></label>
                                                <input type="email" class="form-control" id="main_email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com" required autocomplete="off">
                                            </div>
                                            <div class="col-md-4 col-sm-6 form-group">
                                                <label for="main_phone">Celular / WhatsApp <em style="color:#dc2626;">*</em></label>
                                                <input type="number" class="form-control" id="main_phone" name="phone" value="{{ old('phone') }}" placeholder="Ej: 3101234567" required autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="main_message">Mensaje <em style="color:#dc2626;">*</em></label>
                                            <textarea class="form-control" id="main_message" rows="3" name="message" placeholder="Cuéntanos tus inquietudes sobre el inmueble código {{ $inmueble->code }}..." required>{{ old('message') }}</textarea>
                                        </div>

                                        <p style="font-size:12.5px;color:#1b5e20;font-weight:700;margin:8px 0 10px;">
                                            <i class="fa fa-calendar-check-o"></i> Agendar visita al inmueble (requerido con 24 horas de anterioridad)
                                        </p>

                                        <div class="row">
                                            <div class="col-md-4 col-sm-6 form-group">
                                                <label for="main_date">Fecha de visita <em style="color:#dc2626;">*</em></label>
                                                <input type="date" class="form-control" id="main_date" name="date" min="{{ date('Y-m-d') }}" value="{{ old('date') }}" required autocomplete="off">
                                            </div>
                                            <div class="col-md-4 col-sm-6 form-group">
                                                <label for="main_time">Hora de visita <em style="color:#dc2626;">*</em></label>
                                                <input type="time" class="form-control" id="main_time" name="time" value="{{ old('time') }}" required autocomplete="off">
                                            </div>
                                            <div class="col-md-4 col-sm-12 form-group">
                                                <label class="hidden-xs">&nbsp;</label>
                                                <button type="button" class="btn cmi-cal-btn" style="height:40px;margin-bottom:0;" onclick="openGoogleCalendar('form-contact-agent')">
                                                    <i class="fa fa-calendar"></i> Guardar en Google Calendar
                                                </button>
                                            </div>
                                        </div>

                                        <div class="cmi-form-footer-bar">
                                            <label class="form-check-label" for="main_accepted" style="font-weight:normal;font-size:12.5px;margin:0;cursor:pointer;">
                                                <input type="checkbox" class="form-check-input" id="main_accepted" name="accepted" required style="margin-right:5px;">
                                                <em style="color:#dc2626;">*</em>
                                                <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" style="font-weight:700;color:#1b5e20;">
                                                    Acepto políticas de protección de datos personales
                                                </a>
                                            </label>

                                            <div style="min-width:210px;">
                                                <input type="hidden" name="type_form_id" value="12" />
                                                <input type="hidden" name="property_id" value="{{ $inmueble->id }}" />
                                                <input type="hidden" name="agent_id" value="{{ $agentId }}" />
                                                <input type="hidden" name="agency_id" value="{{ $agencyId }}" />
                                                <input type="hidden" name="ceo_id" value="1" />
                                                <input type="hidden" name="address_ip" value="{{ Request::ip() }}" />
                                                <input type="hidden" name="subject" value="Código del Inmueble: {{ $inmueble->code }}" />
                                                <button type="submit" class="g-recaptcha btn cmi-submit-btn" id="submitButton"
                                                    data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback="onSubmit" data-action="submit">
                                                    <i class="fa fa-paper-plane"></i> Enviar Mensaje
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- 15. INMUEBLES SIMILARES (100% NULL-SAFE) --}}
                            @if(isset($similarProperties) && $similarProperties->isNotEmpty())
                                <div class="cmi-card" id="similar-properties">
                                    <h2 class="cmi-card-title">
                                        <span class="cmi-title-left"><i class="fa fa-th-large"></i> Inmuebles Similares</span>
                                    </h2>
                                    <div class="row">
                                        @foreach ($similarProperties as $similarProperty)
                                            @php
                                                $simNeighborhood = method_exists($similarProperty, 'resolvedNeighborhood')
                                                    ? $similarProperty->resolvedNeighborhood()
                                                    : $similarProperty->neighborhood;
                                                $simLoc = implode(', ', array_filter([
                                                    optional($simNeighborhood)->neighborhood_name,
                                                    optional($similarProperty->city)->city_name,
                                                    optional($similarProperty->state)->state_name,
                                                ]));
                                                $simCur = optional($similarProperty->currency)->symbol ?? '$';
                                                $simAreaSym = optional($similarProperty->type_area)->symbol ?? 'm²';
                                                $simPrice = method_exists($similarProperty, 'formattedPriceSummary')
                                                    ? $similarProperty->formattedPriceSummary('auto', $simCur)
                                                    : (((float) $similarProperty->rental_price > 0) ? ($simCur . $similarProperty->money_rental_price() . '/mes') : (((float) $similarProperty->sale_price > 0) ? ($simCur . $similarProperty->money_sale_price()) : 'Consultar'));
                                                $simImg = !empty($similarProperty->main_photo)
                                                    ? url('properties/photos/' . $similarProperty->code . '/main/' . $similarProperty->main_photo)
                                                    : $defaultPhoto;
                                            @endphp
                                            <div class="col-md-4 col-sm-6">
                                                <div class="cmi-similar-card">
                                                    <a href="{{ url('detalle-de-inmueble', $similarProperty) }}">
                                                        <div class="cmi-similar-img-wrap">
                                                            <img src="{{ $simImg }}"
                                                                onerror="this.onerror=null;this.src='{{ $defaultPhoto }}';"
                                                                alt="{{ $similarProperty->title . ' | ' . config('app.name') }}" />
                                                            <span class="cmi-similar-price">{{ $simPrice }}</span>
                                                        </div>
                                                        <div class="cmi-similar-body">
                                                            <h4 class="cmi-similar-title">
                                                                {{ trim((optional($similarProperty->status)->name ?? '') . ' ' . (optional($similarProperty->category)->name ?? '')) ?: $similarProperty->title }}
                                                            </h4>
                                                            <div class="cmi-similar-loc">
                                                                <i class="fa fa-map-marker" style="color:#6EB04F;"></i> {{ $simLoc ?: 'Colombia' }}
                                                            </div>
                                                            <div class="cmi-similar-specs">
                                                                <span title="Área"><i class="fa fa-expand"></i> {{ $similarProperty->total_area ?: '-' }}{{ $simAreaSym }}</span>
                                                                <span title="Habitaciones"><i class="fa fa-bed"></i> {{ $similarProperty->bedrooms ?? 0 }}</span>
                                                                <span title="Baños"><i class="fa fa-tint"></i> {{ $similarProperty->bathrooms ?? 0 }}</span>
                                                                <span title="Garajes"><i class="fa fa-car"></i> {{ $similarProperty->garages ?? 0 }}</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </section>
                    </div>

                    {{-- ==================== BARRA LATERAL (3 COLS) ==================== --}}
                    <div class="col-md-3 col-sm-12">
                        <section id="sidebar">
                            {{-- Contacto rápido sidebar --}}
                            <div class="cmi-sidebar-card hidden-xs hidden-sm">
                                <h3><i class="fa fa-envelope-o"></i> Contactar Agente</h3>
                                <form id="form-contact-agent-sidebar" method="POST"
                                    action="{{ route('frontoffice.detalle-de-inmueble.store_agent', $inmueble) }}"
                                    class="clearfix">
                                    @csrf
                                    @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'agent'])
                                    <div class="form-group">
                                        <label for="side_name">Nombre <em style="color:#dc2626;">*</em></label>
                                        <input type="text" class="form-control" id="side_name" name="name" value="{{ old('name') }}" required autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="side_email">Email <em style="color:#dc2626;">*</em></label>
                                        <input type="email" class="form-control" id="side_email" name="email" value="{{ old('email') }}" required autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="side_phone">Celular <em style="color:#dc2626;">*</em></label>
                                        <input type="number" class="form-control" id="side_phone" name="phone" value="{{ old('phone') }}" required autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="side_message">Mensaje <em style="color:#dc2626;">*</em></label>
                                        <textarea class="form-control" id="side_message" rows="2" name="message" required>{{ old('message') }}</textarea>
                                    </div>
                                    <p style="font-size:12px;color:#1b5e20;font-weight:700;margin:6px 0;">
                                        <i class="fa fa-calendar-check-o"></i> Agendar visita (24h previas)
                                    </p>
                                    <div class="form-group">
                                        <label for="side_date">Fecha <em style="color:#dc2626;">*</em></label>
                                        <input type="date" class="form-control" id="side_date" name="date" min="{{ date('Y-m-d') }}" value="{{ old('date') }}" required autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="side_time">Hora <em style="color:#dc2626;">*</em></label>
                                        <input type="time" class="form-control" id="side_time" name="time" value="{{ old('time') }}" required autocomplete="off">
                                    </div>
                                    <button type="button" class="btn cmi-cal-btn" onclick="openGoogleCalendar('form-contact-agent-sidebar')">
                                        <i class="fa fa-calendar"></i> Google Calendar
                                    </button>
                                    <div class="form-group form-check" style="margin-top:6px;">
                                        <label class="form-check-label" for="side_accepted" style="font-weight:normal;font-size:12px;">
                                            <input type="checkbox" class="form-check-input" id="side_accepted" name="accepted" required>
                                            <em style="color:#dc2626;">*</em>
                                            <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" style="font-weight:700;color:#1b5e20;">
                                                Acepto políticas de datos
                                            </a>
                                        </label>
                                    </div>
                                    <input type="hidden" name="type_form_id" value="12" />
                                    <input type="hidden" name="property_id" value="{{ $inmueble->id }}" />
                                    <input type="hidden" name="agent_id" value="{{ $agentId }}" />
                                    <input type="hidden" name="agency_id" value="{{ $agencyId }}" />
                                    <input type="hidden" name="ceo_id" value="1" />
                                    <input type="hidden" name="address_ip" value="{{ Request::ip() }}" />
                                    <input type="hidden" name="subject" value="Código del Inmueble: {{ $inmueble->code }}" />
                                    <button type="submit" class="g-recaptcha btn cmi-submit-btn" id="submitButtonSidebar"
                                        data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback="onSubmitSidebar" data-action="submit">
                                        <i class="fa fa-paper-plane"></i> Enviar Mensaje
                                    </button>
                                </form>
                            </div>

                            {{-- Buscador de Inmuebles --}}
                            <div class="cmi-sidebar-card" id="edit-search">
                                <h3><i class="fa fa-search"></i> Consulta de Inmuebles</h3>
                                <form role="form" id="form-sidebar" class="form-search" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET">
                                    <div class="form-group">
                                        <select id="category_id" name="category_id" class="form-control">
                                            <option value="">Categoría</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select id="status_id" name="status_id" class="form-control">
                                            <option value="">Estado</option>
                                            @foreach ($status as $statu)
                                                <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select id="condition_id" name="condition_id" class="form-control">
                                            <option value="">Condición</option>
                                            @foreach ($conditions as $condition)
                                                <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select id="stratum_id" name="stratum_id" class="form-control">
                                            <option value="">Estrato</option>
                                            @foreach ($stratums as $stratum)
                                                <option value="{{ $stratum->id }}">{{ $stratum->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select name="zone_id" class="form-control">
                                            <option value="">Zona</option>
                                            @foreach ($zones as $zone)
                                                <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select id="country_id" name="country_id" class="form-control">
                                            <option value="">País</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select id="state_id" name="state_id" class="form-control">
                                            <option value="">Departamento</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select id="city_id" name="city_id" class="form-control">
                                            <option value="">Ciudad</option>
                                            @foreach ($cities as $city)
                                                <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit" class="btn cmi-submit-btn">
                                        <i class="fa fa-search"></i> Consultar Ahora
                                    </button>
                                </form>
                            </div>

                            @include('theme.frontoffice.layouts.includes.similar-properties')
                            @include('theme.frontoffice.layouts.includes.featured-properties')

                            <aside id="our-guides" class="cmi-sidebar-card">
                                <h3><i class="fa fa-facebook-square"></i> Nuestra FanPage</h3>
                                <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/"
                                    data-tabs="timeline" data-width="" data-height="" data-small-header="true"
                                    data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                                    <blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore">
                                        <a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a>
                                    </blockquote>
                                </div>
                            </aside>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        @include('theme.frontoffice.layouts.includes.page-footer')
        <span style="display:none;">{{ $fullUrl = Request::fullUrl() }}</span>
    </div>

    @include('theme.frontoffice.layouts.includes.foot')
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/js/clipboard.min.js') }}"></script>
    <script type="text/javascript" charset="utf8"
        src="{{ asset('assets/backoffice/vendors/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
    <script type="text/javascript" charset="utf8"
        src="{{ asset('assets/backoffice/vendors/imagesloaded.pkgd.min.js') }}"></script>
    <script type="text/javascript" charset="utf8"
        src="{{ asset('assets/js/scripts/media-gallery-page.min.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>
    <script type="text/javascript" charset="utf8">
        function trackLeadEvent() {
            if (typeof gtag === 'function') {
                gtag('event', 'generate_lead', {
                    'event_category': 'Engagement',
                    'event_label': 'Contact Agent'
                });
            }
        }
        function submitFormWithRecaptcha(formId, token) {
            var form = document.getElementById(formId);
            if (!form) return;
            if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                return;
            }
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
            trackLeadEvent();
            form.submit();
        }
        function onSubmit(token) {
            submitFormWithRecaptcha("form-contact-agent", token);
        }
        function onSubmitSidebar(token) {
            submitFormWithRecaptcha("form-contact-agent-sidebar", token);
        }
        function onSubmitMobile(token) {
            submitFormWithRecaptcha("form-contact-agent-mobile", token);
        }

        $("#myphone").hide();
        $('#show-hide').on('click', function(event) {
            event.preventDefault();
            $('#myphone').toggle();
            var textoEnlace = $('#myphone').is(':visible') ? 'Ocultar número' : 'Mostrar número';
            $(this).text(textoEnlace);
        });

        var boton = document.getElementById("copiador");
        if (boton) {
            boton.addEventListener("click", copiarAlPortapapeles, false);
        }

        function copiarAlPortapapeles() {
            var enlace = document.getElementById("enlace");
            if (!enlace) return;
            var texto = enlace.textContent || enlace.innerText || window.location.href;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(texto).then(function () {
                    alert("¡Enlace copiado al portapapeles!");
                }).catch(function () {
                    fallbackCopy(texto);
                });
            } else {
                fallbackCopy(texto);
            }
        }

        function fallbackCopy(texto) {
            var inputFalso = document.createElement("input");
            inputFalso.setAttribute("value", texto);
            document.body.appendChild(inputFalso);
            inputFalso.select();
            document.execCommand("copy");
            document.body.removeChild(inputFalso);
            alert("¡Enlace copiado al portapapeles!");
        }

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

            function getSlideSrc(idx) {
                var img = slides[idx] ? slides[idx].querySelector('img') : null;
                return img ? (img.currentSrc || img.src) : '';
            }

            function goToSlide(idx) {
                if (total <= 0) return;
                currentIdx = ((idx % total) + total) % total;
                track.style.transform = 'translateX(-' + (currentIdx * 100) + '%)';
                if (currentEl) currentEl.textContent = String(currentIdx + 1);

                thumbs.forEach(function (t, i) {
                    var active = (i === currentIdx);
                    t.classList.toggle('is-active', active);
                    if (active && typeof t.scrollIntoView === 'function') {
                        t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                    }
                });

                if (lb && lb.classList.contains('is-open')) {
                    if (lbImg) lbImg.src = getSlideSrc(currentIdx);
                    if (lbCounter) lbCounter.innerHTML = '<i class="fa fa-camera" style="color:#86efac;margin-right:6px;"></i> ' + (currentIdx + 1) + ' / ' + total;
                }
            }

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

            if (lb) {
                lb.addEventListener('click', function (e) {
                    if (e.target === lb) closeLightbox();
                });
            }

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

            // Soporte táctil (swipe móvil)
            var touchStartX = 0;
            stage.addEventListener('touchstart', function (e) {
                if (e.touches && e.touches.length) touchStartX = e.touches[0].clientX;
            }, { passive: true });
            stage.addEventListener('touchend', function (e) {
                if (!e.changedTouches || !e.changedTouches.length) return;
                var diff = touchStartX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 40) {
                    goToSlide(diff > 0 ? currentIdx + 1 : currentIdx - 1);
                }
            }, { passive: true });

            // Teclado en lightbox (Esc / Izquierda / Derecha)
            document.addEventListener('keydown', function (e) {
                if (!lb || !lb.classList.contains('is-open')) return;
                if (e.key === 'Escape') closeLightbox();
                else if (e.key === 'ArrowLeft') goToSlide(currentIdx - 1);
                else if (e.key === 'ArrowRight') goToSlide(currentIdx + 1);
            });
        })();

        // Filtro interactivo de pestañas en Características (Todas / Internas / Externas / Sector)
        document.querySelectorAll('#cmiAttrFilterTabs .cmi-attr-tab').forEach(function (tabBtn) {
            tabBtn.addEventListener('click', function () {
                var target = this.getAttribute('data-attr-tab');
                document.querySelectorAll('#cmiAttrFilterTabs .cmi-attr-tab').forEach(function (b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');
                document.querySelectorAll('[data-attr-panel]').forEach(function (panel) {
                    if (target === 'all' || panel.getAttribute('data-attr-panel') === target) {
                        panel.style.display = 'block';
                    } else {
                        panel.style.display = 'none';
                    }
                });
            });
        });

        if (typeof google !== 'undefined' && google.maps && typeof initMap === 'function') {
            var propertyId = 0;
            google.maps.event.addDomListener(window, 'load', function () { initMap(propertyId); });
        }
        $(window).on('load', function() {
            if (typeof initializeOwl === 'function') {
                initializeOwl(false);
            }
        });

        function display() {
            window.print();
        }

        // Limpiar URL de campos vacíos en el buscador
        $('#form-sidebar').submit(function() {
            $(this).find(':input').filter(function() { return !this.value; }).attr('disabled', 'disabled');
            return true;
        });

        // Add to Google Calendar Logic
        function openGoogleCalendar(formId) {
            var form = document.getElementById(formId);
            if (!form) return;
            var dateInput = form.querySelector('input[type="date"]').value;
            var timeInput = form.querySelector('input[type="time"]').value;

            if (!dateInput || !timeInput) {
                alert("Por favor, selecciona una fecha y una hora para generar tu recordatorio en Google Calendar.");
                return;
            }

            var startStr = dateInput.replace(/-/g, '') + 'T' + timeInput.replace(/:/g, '') + '00';
            var hour = parseInt(timeInput.split(':')[0], 10);
            var endHour = (hour + 1) % 24;
            var endTimeStr = (endHour < 10 ? '0' : '') + endHour + ':' + timeInput.split(':')[1];
            var endStr = dateInput.replace(/-/g, '') + 'T' + endTimeStr.replace(/:/g, '') + '00';

            var title = encodeURIComponent(@json('Visita a Inmueble: ' . $inmueble->title));
            var details = encodeURIComponent(@json("Inmueble: {$inmueble->code}\nEnlace: " . url()->current()));
            var location = encodeURIComponent(@json(trim($cityName . ($stateName ? ', ' . $stateName : ''))));

            var url = "https://calendar.google.com/calendar/render?action=TEMPLATE&text=" + title + "&dates=" + startStr + "/" + endStr + "&details=" + details + "&location=" + location;
            window.open(url, '_blank');
        }

        // Google Analytics View Item Tracking
        $(document).ready(function() {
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
