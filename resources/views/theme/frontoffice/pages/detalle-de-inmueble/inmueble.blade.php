@php
    @ini_set('memory_limit', '512M');
    @set_time_limit(120);

    $helper = \App\Support\ImageUploadHelper::class;

    // Cargar relaciones/colecciones si no fueron inyectadas
    $internal_attributes = $internal_attributes ?? \App\Models\InternalAttribute::all();
    $external_attributes = $external_attributes ?? \App\Models\ExternalAttribute::all();
    $industry_attributes = $industry_attributes ?? \App\Models\IndustryAttribute::all();
    $entities = $entities ?? \App\Models\Entity::all();
    $cmi = $cmi ?? \App\Models\Agency::first();

    // Datos básicos seguros y sanitizados (sin emojis que generen "?")
    $pdfTitle = $helper::sanitizeForDomPdf($property->title ?? 'Ficha Técnica del Inmueble', false);
    $pdfCode = (string) ($property->code ?? $property->id);
    $pdfStatusName = optional($property->status)->name ?? '-';
    $pdfCategoryName = optional($property->category)->name ?? '-';
    $pdfConditionName = optional($property->condition)->name ?? '-';
    $pdfZoneName = optional($property->zone)->name ?? '-';
    $pdfStratumName = optional($property->stratum)->name ?? '-';
    $pdfCountryName = optional($property->country)->country_name ?? 'Colombia';
    $pdfStateName = optional($property->state)->state_name ?? '-';
    $pdfCityName = optional($property->city)->city_name ?? '-';
    $neighborhoodObj = method_exists($property, 'resolvedNeighborhood')
        ? $property->resolvedNeighborhood()
        : $property->neighborhood;
    $pdfNeighborhood = optional($neighborhoodObj)->neighborhood_name ?? '';
    $pdfComplexName = optional($property->complex)->complex_name ?? '';
    $pdfTypeComplex = optional($property->type_complex)->name ?? '';
    $pdfAreaSym = optional($property->type_area)->symbol ?? 'm²';
    $pdfCurrencySym = optional($property->currency)->symbol ?? '$';
    $pdfCurrencyIso = optional($property->currency)->iso ?? 'COP';
    $pdfAddress = $helper::sanitizeForDomPdf($property->address ?? '', false);

    $locationParts = array_filter([$pdfNeighborhood, $pdfCityName !== '-' ? $pdfCityName : null, $pdfStateName !== '-' ? $pdfStateName : null, $pdfCountryName]);
    $pdfLocationSummary = implode(', ', $locationParts) ?: 'Ibagué, Tolima, Colombia';

    // Agente(s) responsable(s) — principal + co-agentes en agents_ids
    $pdfAgents = method_exists($property, 'resolvedAgents')
        ? $property->resolvedAgents()
        : collect([$property->agent])->filter();
    $agent = $pdfAgents->first() ?: $property->agent;
    $pdfCoAgents = $pdfAgents->slice(1)->values();
    $pdfAgentsCount = $pdfAgents->count();

    $pdfAgentName = optional($agent)->fullname ?? 'Asesor Consulta Mis Inmuebles';
    $pdfAgentCode = optional($agent)->code ?? '';
    $pdfAgentPhone = optional($agent)->phone_two ?: (optional($agent)->phone ?? '320 305 2255');
    $pdfAgentEmail = optional($agent)->email_two ?: (optional($agent)->email ?? 'info@consultamisinmuebles.com');
    $agentPhotoRel = !empty(optional($agent)->photo) ? public_path('images/users/photos/' . $agent->photo) : null;
    $agentPhotoUri = $agentPhotoRel ? $helper::toDomPdfCoverDataUri($agentPhotoRel, 160, 160, 80) : null;

    $pdfCoAgentsData = [];
    foreach ($pdfCoAgents as $coAg) {
        $coPhotoRel = !empty($coAg->photo) ? public_path('images/users/photos/' . $coAg->photo) : null;
        $pdfCoAgentsData[] = [
            'name'  => $helper::sanitizeForDomPdf((string) ($coAg->fullname ?? 'Agente'), false),
            'code'  => (string) ($coAg->code ?? ''),
            'phone' => (string) ($coAg->phone_two ?: ($coAg->phone ?: '320 305 2255')),
            'email' => (string) ($coAg->email_two ?: ($coAg->email ?: 'info@consultamisinmuebles.com')),
            'photo' => $coPhotoRel ? $helper::toDomPdfCoverDataUri($coPhotoRel, 110, 110, 78) : null,
        ];
    }

    // Partes confidenciales (Propietarios, Arrendatarios, Deudores, Referentes): EXCLUSIVO BACKOFFICE
    $isBackofficePdfMode = !empty($isBackofficePdf);
    $pdfPrivatePartyGroups = [];
    if ($isBackofficePdfMode) {
        $partyDefs = [
            ['label' => 'Propietario(s)', 'color' => '#92400e', 'bg' => '#fef3c7', 'items' => method_exists($property, 'resolvedOwners') ? $property->resolvedOwners() : collect()],
            ['label' => 'Arrendatario(s)', 'color' => '#075985', 'bg' => '#e0f2fe', 'items' => method_exists($property, 'resolvedTenants') ? $property->resolvedTenants() : collect()],
            ['label' => 'Deudor(es) / Codeudor(es)', 'color' => '#991b1b', 'bg' => '#fee2e2', 'items' => method_exists($property, 'resolvedDebtors') ? $property->resolvedDebtors() : collect()],
            ['label' => 'Referente(s)', 'color' => '#5b21b6', 'bg' => '#ede9fe', 'items' => method_exists($property, 'resolvedReferers') ? $property->resolvedReferers() : collect()],
        ];
        foreach ($partyDefs as $pd) {
            if ($pd['items'] instanceof \Illuminate\Support\Collection && $pd['items']->isNotEmpty()) {
                $rows = [];
                foreach ($pd['items'] as $pItem) {
                    $rows[] = [
                        'name'     => $helper::sanitizeForDomPdf((string) ($pItem->fullname ?? 'Sin nombre'), false),
                        'document' => (string) ($pItem->document ?? ''),
                        'phone'    => (string) ($pItem->phone ?: ($pItem->phone_two ?: '')),
                        'email'    => (string) ($pItem->email ?: ($pItem->email_two ?: '')),
                    ];
                }
                $pdfPrivatePartyGroups[] = [
                    'label' => $pd['label'],
                    'color' => $pd['color'],
                    'bg'    => $pd['bg'],
                    'rows'  => $rows,
                ];
            }
        }
    }

    // Logos corporativos y marca de agua (Data-URIs seguros para DomPDF)
    $logoPath = !empty(optional($cmi)->long_logo)
        ? public_path('images/agencies/long_logo/' . $cmi->long_logo)
        : public_path('images/agencies/long_logo/901575056-8.png');
    if (!is_file($logoPath)) {
        $logoPath = public_path('assets/logo.png');
    }
    $logoUri = $helper::toDomPdfDataUri($logoPath, 380, 88);

    $watermarkPath = is_file(public_path('assets/logo.png'))
        ? public_path('assets/logo.png')
        : public_path('templates/Formato_Legal_Vertical_Marca_Agua.jpg');
    $watermarkUri = $helper::toDomPdfDataUri($watermarkPath, 600, 72);

    // Operación y precios
    $isDualOp = method_exists($property, 'isDualOperation') && $property->isDualOperation();
    $isSaleOp = method_exists($property, 'isSaleOperation') ? $property->isSaleOperation() : ((int) ($property->status_id ?? 0) === 2);
    $isRentalOp = method_exists($property, 'isRentalOperation') ? $property->isRentalOperation() : ((int) ($property->status_id ?? 0) === 1);

    $saleNum = is_numeric($property->sale_price) ? (float) $property->sale_price : 0.0;
    $rentNum = is_numeric($property->rental_price) ? (float) $property->rental_price : 0.0;
    $adminNum = is_numeric($property->administration_price) ? (float) $property->administration_price : 0.0;
    $swapNum = is_numeric($property->swap_price) ? (float) $property->swap_price : 0.0;
    $adminIncluded = (($property->admin_included ?? 'No') === 'Si');

    $showSalePrice = $saleNum > 0 && ($isSaleOp || !$rentNum);
    $showRentPrice = $rentNum > 0 && ($isRentalOp || !$saleNum);

    // Indicadores Colombia 2026 para estimación financiera rápida
    $cfgLaw = config('colombia_real_estate', []);
    $smmlv2026 = (float) ($cfgLaw['smmlv'] ?? 1750905);
    $ipc2026 = (float) ($cfgLaw['ipc_arriendo'] ?? 5.10);
    $visTopCop = ((float) ($cfgLaw['vis_smmlv'] ?? 135)) * $smmlv2026;

    $estIsVis = $saleNum > 0 && $saleNum <= $visTopCop;
    $estDownPct = $estIsVis ? 0.20 : 0.30;
    $estDownCop = $saleNum * $estDownPct;
    $estLoanCop = $saleNum - $estDownCop;
    $estMRate = pow(1 + 0.115, 1 / 12) - 1;
    $estMonths = 180;
    $estFactor = pow(1 + $estMRate, $estMonths);
    $estHipCuota = $estLoanCop > 0 ? (($estLoanCop * ($estMRate * $estFactor) / ($estFactor - 1)) + ($estLoanCop * 0.00055) + ($saleNum * 0.00022)) : 0;
    $estBuyerNotReg = $saleNum > 0 ? (($saleNum * 0.003 * ($estIsVis ? 0.5 : 1) + 195000) * 1.19 * 0.5) + ($saleNum * 0.015) : 0;

    $estTotalRentMonth = $rentNum + ($adminIncluded ? 0 : $adminNum);
    $estMinIncomeRent = $estTotalRentMonth * 2;
    $estPolicyAnnual = $estTotalRentMonth * 0.50 * 1.19;

    // Foto principal en proporción 4:3 perfecta (sin deformar)
    $mainPhotoPath = !empty($property->main_photo)
        ? public_path('properties/photos/' . $pdfCode . '/main/' . $property->main_photo)
        : null;
    $mainPhotoUri = $helper::toDomPdfCoverDataUri($mainPhotoPath, 520, 390, 82);
    if (!$mainPhotoUri) {
        $mainPhotoUri = $helper::toDomPdfCoverDataUri(public_path('properties/images/main_photo/image_default.png'), 520, 390, 80);
    }

    // Código QR escaneable hacia la ficha web + simuladores (PNG con respaldo SVG universal)
    $propertyUrl = preg_replace('/^http:\/\//i', 'https://', url('detalle-de-inmueble', $property->slug ?: $property->id));
    $qrBase64 = '';
    try {
        if (extension_loaded('imagick')) {
            $qrPng = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(220)->format('png')->margin(1)->generate($propertyUrl);
            $qrBase64 = 'data:image/png;base64,' . base64_encode($qrPng);
        }
    } catch (\Throwable $e) {
        $qrBase64 = '';
    }
    if ($qrBase64 === '') {
        $qrBase64 = \App\Support\BarcodeService::makeQrDataUri($propertyUrl, 200);
    }

    // Código de barras Code 128 nítido con zona silenciosa blanca
    $propertyBarcodeCode = \App\Support\BarcodeService::propertyBarcodeValue($property);
    $propertyBarcodeUri = \App\Support\BarcodeService::toDataUri($propertyBarcodeCode, 2, 36, true, 12, 6);

    // Textos enriquecidos sanitizados (cero "?" ni basura de Word)
    $cleanDescription = $helper::sanitizeForDomPdf($property->description ?? '', true);
    $hasDescription = trim(strip_tags($cleanDescription)) !== '';

    $cleanRequirements = $helper::sanitizeForDomPdf($property->requirements ?? '', true);
    $hasRequirements = trim(strip_tags($cleanRequirements)) !== '';

    $cleanInventory = $helper::sanitizeForDomPdf($property->inventory ?? '', true);
    $hasInventory = trim(strip_tags($cleanInventory)) !== '';

    // Condiciones comerciales y convivencia
    $commercialItems = [
        ['label' => 'Amoblado', 'yes' => ($property->furnished ?? 'No') === 'Si'],
        ['label' => 'Negociable', 'yes' => ($property->negotiable ?? 'No') === 'Si'],
    ];
    if ($isRentalOp && ($rentNum > 0 || $adminNum > 0 || $adminIncluded)) {
        $commercialItems[] = ['label' => 'Admon. Incluida', 'yes' => $adminIncluded];
    }
    if (method_exists(\App\Models\Property::class, 'commercialOptionsMeta')) {
        foreach (\App\Models\Property::commercialOptionsMeta() as $optKey => $optInfo) {
            if (empty($optInfo['public'])) continue;
            if (method_exists($property, 'optionAppliesToOperation') && !$property->optionAppliesToOperation($optInfo['scope'] ?? 'both')) continue;
            $valYes = ($property->{$optKey} ?? 'No') === 'Si';
            $alwaysShow = in_array($optKey, ['has_deposit', 'pets_allowed', 'coexistence_manual', 'valid_appraisal'], true);
            if ($alwaysShow || $valYes) {
                $commercialItems[] = [
                    'label' => $optInfo['short'] ?? $optInfo['label'],
                    'yes' => $valYes,
                ];
            }
        }
    }

    // Atributos seleccionados
    $selInt = array_map('intval', is_array($property->internal_attributes) ? $property->internal_attributes : []);
    $selExt = array_map('intval', is_array($property->external_attributes) ? $property->external_attributes : []);
    $selInd = array_map('intval', is_array($property->industry_attributes) ? $property->industry_attributes : []);
    $selEnt = array_map('intval', is_array($property->entities) ? $property->entities : []);

    $internalItems = $internal_attributes->filter(fn($a) => in_array((int) $a->id, $selInt, true))->pluck('name')->map(fn($n) => $helper::sanitizeForDomPdf($n, false))->filter()->values()->all();
    $externalItems = $external_attributes->filter(fn($a) => in_array((int) $a->id, $selExt, true))->pluck('name')->map(fn($n) => $helper::sanitizeForDomPdf($n, false))->filter()->values()->all();
    $industryItems = $industry_attributes->filter(fn($a) => in_array((int) $a->id, $selInd, true))->pluck('name')->map(fn($n) => $helper::sanitizeForDomPdf($n, false))->filter()->values()->all();
    $entityItems   = $entities->filter(fn($e) => in_array((int) $e->id, $selEnt, true))->pluck('name')->map(fn($n) => $helper::sanitizeForDomPdf($n, false))->filter()->values()->all();

    // Planos reales en disco
    $planUris = [];
    $mainPlanFile = trim((string) ($property->main_plan ?? ''), " \t\n\r\0\x0B\"'[]\\");
    if ($mainPlanFile !== '' && strpos($mainPlanFile, '.') !== false && !in_array(strtolower($mainPlanFile), ['null', 'undefined', 'none'], true)) {
        $mp = public_path('properties/plans/' . $pdfCode . '/main/' . basename($mainPlanFile));
        if (is_file($mp)) {
            $u = $helper::toDomPdfDataUri($mp, 900, 82);
            if ($u) $planUris[] = ['uri' => $u, 'label' => 'Plano Principal'];
        }
    }
    $otherPlans = method_exists($property, 'mediaList') ? $property->mediaList('plans') : [];
    foreach ($otherPlans as $pf) {
        $p1 = public_path('properties/plans/' . $pdfCode . '/others/' . $pf);
        $p2 = public_path('properties/plans/' . $pdfCode . '/' . $pf);
        $realP = is_file($p1) ? $p1 : (is_file($p2) ? $p2 : null);
        if ($realP) {
            $u = $helper::toDomPdfDataUri($realP, 900, 82);
            if ($u) $planUris[] = ['uri' => $u, 'label' => 'Plano ' . (count($planUris) + 1)];
        }
    }

    // Galería fotográfica adaptativa (sin deformación, optimizada para impresión y velocidad)
    $rawPhotoNames = method_exists($property, 'photoList')
        ? $property->photoList()
        : (is_array($property->photos) ? $property->photos : (json_decode((string) $property->photos, true) ?: []));

    $existingPhotoPaths = [];
    if (is_array($rawPhotoNames)) {
        foreach ($rawPhotoNames as $pn) {
            $cleanN = basename(str_replace(['?', '??'], '-', trim((string) $pn)));
            if ($cleanN === '' || strpos($cleanN, '.') === false) continue;
            $fp = public_path('properties/photos/' . $pdfCode . '/others/' . $cleanN);
            if (is_file($fp) && filesize($fp) > 100) {
                $existingPhotoPaths[] = $fp;
            }
        }
    }

    $totalPhotosCount = count($existingPhotoPaths);
    $maxRenderPhotos = 48; // Mantiene el PDF ligero, rápido e imprimible (hasta 3-4 páginas de galería)
    $photosToProcess = array_slice($existingPhotoPaths, 0, $maxRenderPhotos);
    $galleryCols = $totalPhotosCount > 24 ? 4 : 3;
    $thumbW = $galleryCols === 4 ? 300 : 380;
    $thumbH = $galleryCols === 4 ? 225 : 285;
    $thumbQ = $galleryCols === 4 ? 72 : 76;

    $galleryData = [];
    foreach ($photosToProcess as $idxP => $fp) {
        $uri = $helper::toDomPdfCoverDataUri($fp, $thumbW, $thumbH, $thumbQ);
        if ($uri) {
            $galleryData[] = ['uri' => $uri, 'num' => $idxP + 1];
        }
    }
    $renderedPhotosCount = count($galleryData);
    $remainingPhotosCount = max(0, $totalPhotosCount - $renderedPhotosCount);

    $rawAntiquityYear = method_exists($property, 'getRawOriginal')
        ? $property->getRawOriginal('antiquity')
        : ($property->getAttributes()['antiquity'] ?? null);
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ficha Técnica Inmueble Cód. {{ $pdfCode }} — Consulta Mis Inmuebles S.A.S.</title>
    <style>
        @page {
            size: letter portrait;
            margin: 25mm 12mm 19mm 12mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", Helvetica, Arial, sans-serif;
            font-size: 8.6pt;
            line-height: 1.42;
            color: #1e293b;
        }

        a {
            color: #14532d;
            text-decoration: underline;
        }

        /* ==================== MARCA DE AGUA FIJA EN TODAS LAS PÁGINAS ==================== */
        .cmi-watermark {
            position: fixed;
            top: 66mm;
            left: 34mm;
            width: 122mm;
            opacity: 0.055;
            z-index: -1000;
        }

        /* ==================== ENCABEZADO CORPORATIVO FIJO ==================== */
        .cmi-pdf-header {
            position: fixed;
            top: -20mm;
            left: 0;
            right: 0;
            height: 17mm;
            border-bottom: 2px solid #1b5e20;
            padding-bottom: 3px;
        }
        .cmi-hdr-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cmi-hdr-table td {
            vertical-align: middle;
            padding: 0;
            border: none;
        }
        .cmi-hdr-logo {
            height: 36px;
            width: auto;
        }
        .cmi-hdr-brand {
            font-size: 10pt;
            font-weight: bold;
            color: #14532d;
            letter-spacing: 0.2px;
        }
        .cmi-hdr-sub {
            font-size: 7pt;
            color: #64748b;
        }
        .cmi-hdr-pill {
            display: inline-block;
            background: #14532d;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            padding: 3px 9px;
            border-radius: 10px;
            letter-spacing: 0.3px;
        }
        .cmi-hdr-contact {
            font-size: 7pt;
            color: #334155;
            margin-top: 3px;
        }

        /* ==================== PIE DE PÁGINA CORPORATIVO FIJO ==================== */
        .cmi-pdf-footer {
            position: fixed;
            bottom: -14.5mm;
            left: 0;
            right: 0;
            height: 12mm;
            border-top: 1.5px solid #1b5e20;
            padding-top: 4px;
            font-size: 7pt;
            color: #475569;
        }
        .cmi-ftr-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cmi-ftr-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        /* ==================== TARJETA HERO PORTADA ==================== */
        .cmi-hero-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
        }
        .cmi-hero-box > tbody > tr > td {
            vertical-align: top;
            padding: 10px;
            border: none;
        }
        .cmi-hero-photo-cell {
            width: 44%;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0 !important;
        }
        .cmi-hero-photo {
            width: 100%;
            height: auto;
            display: block;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }
        .cmi-badge-strip {
            margin-top: 7px;
        }
        .cmi-badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 6.8pt;
            font-weight: bold;
            margin-right: 3px;
            margin-bottom: 3px;
        }
        .b-dark { background: #0f172a; color: #ffffff; }
        .b-green { background: #1b5e20; color: #ffffff; }
        .b-blue { background: #0369a1; color: #ffffff; }
        .b-soft { background: #e2e8f0; color: #1e293b; }
        .b-gold { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }

        .cmi-prop-title {
            margin: 0 0 5px;
            font-size: 11.5pt;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.28;
        }
        .cmi-prop-loc {
            font-size: 8.2pt;
            color: #475569;
            margin-bottom: 8px;
        }

        /* Caja destacada de precios */
        .cmi-price-banner {
            background: #14532d;
            color: #ffffff;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 8px;
        }
        .cmi-price-tbl {
            width: 100%;
            border-collapse: collapse;
        }
        .cmi-price-tbl td {
            border: none;
            padding: 1px 4px;
            vertical-align: middle;
        }
        .cmi-price-lbl {
            font-size: 6.8pt;
            text-transform: uppercase;
            color: #bbf7d0;
            letter-spacing: 0.4px;
        }
        .cmi-price-val {
            font-size: 13.5pt;
            font-weight: bold;
            color: #ffffff;
        }
        .cmi-price-sub {
            font-size: 7.2pt;
            color: #dcfce7;
        }

        /* Mini barra QR en portada */
        .cmi-qr-mini {
            width: 100%;
            border-collapse: collapse;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }
        .cmi-qr-mini td {
            border: none;
            padding: 6px 8px;
            vertical-align: middle;
        }

        /* ==================== TIRA DE ESPECIFICACIONES CLAVE ==================== */
        .cmi-specs-tbl {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4px 0;
            margin: 0 -4px 10px;
        }
        .cmi-spec-cell {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 5px;
            padding: 6px 4px;
            text-align: center;
            width: 16.66%;
        }
        .cmi-spec-num {
            font-size: 10.5pt;
            font-weight: bold;
            color: #14532d;
            display: block;
            line-height: 1.15;
        }
        .cmi-spec-lbl {
            font-size: 6.8pt;
            color: #475569;
            text-transform: uppercase;
            margin-top: 2px;
            display: block;
        }

        /* ==================== CAJA DE ESTIMACIÓN FINANCIERA 2026 ==================== */
        .cmi-fin-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-left: 4px solid #0369a1;
            border-radius: 5px;
            padding: 7px 10px;
            margin-bottom: 11px;
            page-break-inside: avoid;
        }
        .cmi-fin-title {
            font-size: 8pt;
            font-weight: bold;
            color: #0c4a6e;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .cmi-fin-tbl {
            width: 100%;
            border-collapse: collapse;
        }
        .cmi-fin-tbl td {
            border: none;
            padding: 2px 6px 2px 0;
            font-size: 7.8pt;
            color: #1e293b;
            vertical-align: top;
        }

        /* ==================== ENCABEZADOS DE SECCIÓN ==================== */
        .cmi-sec-head {
            background: #f0fdf4;
            border-left: 4px solid #1b5e20;
            border-bottom: 1px solid #bbf7d0;
            padding: 5px 10px;
            margin: 12px 0 8px;
            page-break-after: avoid;
        }
        .cmi-sec-head-title {
            font-size: 9.8pt;
            font-weight: bold;
            color: #14532d;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .cmi-sec-head-meta {
            float: right;
            font-size: 7.5pt;
            font-weight: bold;
            color: #15803d;
        }

        /* ==================== TEXTO ENRIQUECIDO (DESCRIPCIÓN / REQUISITOS / INVENTARIO) ==================== */
        .cmi-prose {
            font-size: 8.6pt;
            color: #1e293b;
            text-align: justify;
            line-height: 1.46;
            padding: 0 2px;
        }
        .cmi-prose p {
            margin: 0 0 6px;
        }
        .cmi-prose ul, .cmi-prose ol {
            margin: 4px 0 7px;
            padding-left: 16px;
        }
        .cmi-prose li {
            margin-bottom: 3px;
        }

        /* ==================== TABLAS DE DATOS TÉCNICOS ==================== */
        .cmi-data-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            page-break-inside: avoid;
        }
        .cmi-data-tbl th {
            background: #14532d;
            color: #ffffff;
            font-size: 7.4pt;
            font-weight: bold;
            text-align: center;
            padding: 5px 4px;
            border: 1px solid #14532d;
            text-transform: uppercase;
        }
        .cmi-data-tbl td {
            background: #ffffff;
            color: #0f172a;
            font-size: 8pt;
            text-align: center;
            padding: 5px 4px;
            border: 1px solid #cbd5e1;
        }

        /* ==================== CONDICIONES COMERCIALES (PILLS) ==================== */
        .cmi-cond-tbl {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4px;
            margin: 0 -4px 8px;
        }
        .cmi-cond-cell {
            width: 25%;
            padding: 5px 7px;
            border-radius: 4px;
            font-size: 7.6pt;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
        }
        .cmi-cond-cell.is-yes {
            background: #ecfdf5;
            border-color: #86efac;
            color: #14532d;
        }
        .cmi-cond-status {
            float: right;
            font-weight: bold;
            font-size: 7pt;
        }

        /* ==================== ATRIBUTOS EN FILAS PAGINABLES (NUNCA COLISIONAN CON FOOTER) ==================== */
        .cmi-attr-sub {
            font-size: 8.6pt;
            font-weight: bold;
            color: #14532d;
            margin: 8px 0 4px;
            padding-bottom: 2px;
            border-bottom: 1px solid #dcfce7;
            page-break-after: avoid;
        }
        .cmi-attr-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .cmi-attr-tbl tr {
            page-break-inside: avoid;
        }
        .cmi-attr-tbl td {
            width: 33.33%;
            padding: 2.5px 6px 2.5px 2px;
            font-size: 7.9pt;
            color: #1e293b;
            vertical-align: top;
            border: none;
        }
        .cmi-dot {
            color: #16a34a;
            font-weight: bold;
            margin-right: 4px;
        }

        /* ==================== GALERÍA FOTOGRÁFICA SIN DEFORMACIÓN ==================== */
        .cmi-gallery-tbl {
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px;
            margin: 0 -5px;
        }
        .cmi-gallery-tbl tr {
            page-break-inside: avoid;
        }
        .cmi-gallery-cell {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 4px;
            text-align: center;
            vertical-align: top;
        }
        .cmi-gallery-img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 3px;
        }
        .cmi-gallery-cap {
            font-size: 6.7pt;
            color: #64748b;
            margin-top: 3px;
            font-weight: bold;
        }

        /* ==================== TARJETA DE CONTACTO DEL AGENTE ==================== */
        .cmi-agent-card {
            margin-top: 12px;
            border: 1.5px solid #1b5e20;
            border-radius: 7px;
            background: #f8fafc;
            padding: 10px 12px;
            page-break-inside: avoid;
        }
        .cmi-agent-tbl {
            width: 100%;
            border-collapse: collapse;
        }
        .cmi-agent-tbl td {
            border: none;
            vertical-align: middle;
            padding: 0;
        }
        .cmi-agent-photo {
            width: 58px;
            height: 58px;
            border-radius: 29px;
            border: 2px solid #1b5e20;
            display: block;
        }
        .cmi-page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

    {{-- MARCA DE AGUA CORPORATIVA SUTIL EN TODAS LAS PÁGINAS --}}
    @if($watermarkUri)
        <img src="{{ $watermarkUri }}" class="cmi-watermark" alt="">
    @endif

    {{-- ENCABEZADO CORPORATIVO FIJO EN TODAS LAS PÁGINAS --}}
    <div class="cmi-pdf-header">
        <table class="cmi-hdr-table">
            <tr>
                <td style="width:66%;">
                    <table style="border-collapse:collapse;">
                        <tr>
                            @if($logoUri)
                                <td style="padding-right:8px;border:none;vertical-align:middle;">
                                    <img src="{{ $logoUri }}" class="cmi-hdr-logo" alt="Consulta Mis Inmuebles">
                                </td>
                            @endif
                            <td style="border:none;vertical-align:middle;">
                                <div class="cmi-hdr-brand">CONSULTA MIS INMUEBLES S.A.S.</div>
                                <div class="cmi-hdr-sub">NIT 901.575.056-8 &middot; Arriendos, Ventas, Aval&uacute;os R.A.A. y Asesor&iacute;a Legal</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width:34%;text-align:right;">
                    <span class="cmi-hdr-pill">FICHA T&Eacute;CNICA &middot; C&Oacute;D. {{ $pdfCode }}</span>
                    <div class="cmi-hdr-contact">
                        www.consultamisinmuebles.com &middot; +57 320 305 2255
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- PIE DE PÁGINA CORPORATIVO FIJO EN TODAS LAS PÁGINAS --}}
    <div class="cmi-pdf-footer">
        <table class="cmi-ftr-table">
            <tr>
                <td style="width:76%;">
                    <strong>Consulta Mis Inmuebles S.A.S.</strong> &middot; Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola, Ibagu&eacute;, Tolima<br>
                    info@consultamisinmuebles.com &middot; WhatsApp Oficial: +57 320 305 2255 &middot; Generado: {{ date('d/m/Y') }}
                </td>
                <td style="width:24%;text-align:right;">
                    {{-- Espacio reservado para "Página X de Y" vía DomPDF script --}}
                </td>
            </tr>
        </table>
    </div>

    {{-- ==================== 1. PORTADA EJECUTIVA DEL INMUEBLE ==================== --}}
    <table class="cmi-hero-box">
        <tbody>
            <tr>
                <td class="cmi-hero-photo-cell">
                    @if($mainPhotoUri)
                        <img src="{{ $mainPhotoUri }}" class="cmi-hero-photo" alt="Inmueble {{ $pdfCode }}">
                    @endif
                    <div class="cmi-badge-strip">
                        <span class="cmi-badge b-dark">C&Oacute;D. {{ $pdfCode }}</span>
                        <span class="cmi-badge {{ $isDualOp ? 'b-blue' : 'b-green' }}">{{ mb_strtoupper($pdfStatusName, 'UTF-8') }}</span>
                        <span class="cmi-badge b-soft">{{ $pdfCategoryName }}</span>
                        @if($pdfStratumName !== '-' && $pdfStratumName !== '')
                            <span class="cmi-badge b-soft">Estrato {{ $pdfStratumName }}</span>
                        @endif
                        @if(($property->exclusive ?? 'No') === 'Si')
                            <span class="cmi-badge b-gold">Exclusivo</span>
                        @endif
                        @if(($property->pets_allowed ?? 'No') === 'Si')
                            <span class="cmi-badge b-soft">Pet Friendly</span>
                        @endif
                    </div>
                </td>
                <td style="width:56%;">
                    <h1 class="cmi-prop-title">{{ $pdfTitle }}</h1>
                    <div class="cmi-prop-loc">
                        <strong>Ubicaci&oacute;n:</strong> {{ $pdfLocationSummary }}
                        @if($pdfComplexName !== '')
                            <br><strong>Complejo:</strong> {{ trim($pdfTypeComplex . ' ' . $pdfComplexName) }}
                        @endif
                        <br><strong>Publicado:</strong> {{ ucfirst($property->createdData()) }} &middot; <strong>Agente:</strong> {{ $pdfAgentName }}
                    </div>

                    {{-- BANNER DE PRECIOS --}}
                    <div class="cmi-price-banner">
                        <table class="cmi-price-tbl">
                            <tr>
                                @if($showSalePrice)
                                    <td style="{{ $showRentPrice ? 'border-right:1px solid #3f7f47;padding-right:8px;' : '' }}">
                                        <div class="cmi-price-lbl">Precio de Venta</div>
                                        <div class="cmi-price-val" style="{{ $showRentPrice ? 'font-size:11.5pt;' : '' }}">
                                            {{ $pdfCurrencySym }}{{ $property->money_sale_price() }} <span style="font-size:7.5pt;font-weight:normal;">{{ $pdfCurrencyIso }}</span>
                                        </div>
                                        @if(($property->negotiable ?? 'No') === 'Si')
                                            <div class="cmi-price-sub">Precio negociable</div>
                                        @endif
                                    </td>
                                @endif
                                @if($showRentPrice)
                                    <td style="{{ $showSalePrice ? 'padding-left:8px;' : '' }}">
                                        <div class="cmi-price-lbl">Canon de Arriendo</div>
                                        <div class="cmi-price-val" style="{{ $showSalePrice ? 'font-size:11.5pt;' : '' }}">
                                            {{ $pdfCurrencySym }}{{ $property->money_rental_price() }}<span style="font-size:7.5pt;font-weight:normal;">/mes</span>
                                        </div>
                                        <div class="cmi-price-sub">
                                            {{ $adminIncluded ? 'Administración incluida' : ($adminNum > 0 ? ('+ Admón. ' . $pdfCurrencySym . $property->money_administration_price()) : 'Ver condiciones') }}
                                        </div>
                                    </td>
                                @endif
                                @if(!$showSalePrice && !$showRentPrice)
                                    <td>
                                        <div class="cmi-price-lbl">Valor del Inmueble</div>
                                        <div class="cmi-price-val">Consultar con el Agente</div>
                                    </td>
                                @endif
                            </tr>
                        </table>
                        @if($adminNum > 0 && !$showRentPrice)
                            <div class="cmi-price-sub" style="margin-top:4px;border-top:1px solid #3f7f47;padding-top:3px;">
                                Administraci&oacute;n PH: {{ $pdfCurrencySym }}{{ $property->money_administration_price() }}/mes
                            </div>
                        @endif
                        @if($swapNum > 0)
                            <div class="cmi-price-sub" style="margin-top:2px;">
                                Valor en Permuta: {{ $pdfCurrencySym }}{{ $property->money_swap_price() }} {{ $pdfCurrencyIso }}
                            </div>
                        @endif
                    </div>

                    {{-- QR INTERACTIVO A FICHA ONLINE + SIMULADORES --}}
                    <table class="cmi-qr-mini">
                        <tr>
                            @if($qrBase64 !== '')
                                <td style="width:58px;">
                                    <img src="{{ $qrBase64 }}" style="width:52px;height:52px;display:block;border:1px solid #cbd5e1;padding:2px;background:#fff;" alt="QR">
                                </td>
                            @endif
                            <td>
                                <div style="font-size:7.8pt;font-weight:bold;color:#14532d;">Ficha Online, Mapa y Simuladores 2026</div>
                                <div style="font-size:6.9pt;color:#475569;margin-top:2px;">
                                    Escanea el c&oacute;digo QR para ver fotos HD, ubicaci&oacute;n en mapa y calcular cr&eacute;dito, escrituraci&oacute;n o requisitos de arriendo en vivo.
                                </div>
                                <div style="font-size:6.7pt;margin-top:2px;">
                                    <a href="{{ $propertyUrl }}">{{ \Illuminate\Support\Str::limit($propertyUrl, 64) }}</a>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    {{-- ==================== 2. INDICADORES FÍSICOS CLAVE ==================== --}}
    <table class="cmi-specs-tbl">
        <tr>
            <td class="cmi-spec-cell">
                <span class="cmi-spec-num">{{ (float) ($property->total_area ?: $property->area) > 0 ? number_format((float) ($property->total_area ?: $property->area), 0, ',', '.') . ' ' . $pdfAreaSym : '-' }}</span>
                <span class="cmi-spec-lbl">&Aacute;rea Total</span>
            </td>
            <td class="cmi-spec-cell">
                <span class="cmi-spec-num">{{ (float) $property->built_area > 0 ? number_format((float) $property->built_area, 0, ',', '.') . ' ' . $pdfAreaSym : '-' }}</span>
                <span class="cmi-spec-lbl">&Aacute;rea Const.</span>
            </td>
            <td class="cmi-spec-cell">
                <span class="cmi-spec-num">{{ (int) ($property->bedrooms ?? 0) }}</span>
                <span class="cmi-spec-lbl">Alcobas</span>
            </td>
            <td class="cmi-spec-cell">
                <span class="cmi-spec-num">{{ (int) ($property->bathrooms ?? 0) }}</span>
                <span class="cmi-spec-lbl">Ba&ntilde;os</span>
            </td>
            <td class="cmi-spec-cell">
                <span class="cmi-spec-num">{{ (int) ($property->garages ?? 0) }}</span>
                <span class="cmi-spec-lbl">Garajes</span>
            </td>
            <td class="cmi-spec-cell">
                <span class="cmi-spec-num">{{ $property->floors ?: '-' }}</span>
                <span class="cmi-spec-lbl">Piso(s)</span>
            </td>
        </tr>
    </table>

    {{-- ==================== 3. ESTIMACIÓN FINANCIERA REFERENCIAL COLOMBIA 2026 ==================== --}}
    @if($showSalePrice || $showRentPrice)
        <div class="cmi-fin-box">
            <div class="cmi-fin-title">Estimaci&oacute;n Financiera Referencial (Normativa Colombia 2026 &middot; SMMLV ${{ number_format($smmlv2026, 0, ',', '.') }})</div>
            <table class="cmi-fin-tbl">
                @if($showSalePrice)
                    <tr>
                        <td style="width:34%;"><strong>Compra ({{ $estIsVis ? 'VIS 80%' : 'No VIS 70%' }}):</strong> Inicial ${{ number_format($estDownCop, 0, ',', '.') }}</td>
                        <td style="width:34%;"><strong>Cuota Hipotecaria est. (15 a&ntilde;os):</strong> ${{ number_format($estHipCuota, 0, ',', '.') }}/mes</td>
                        <td style="width:32%;"><strong>Escrituraci&oacute;n Comprador aprox.:</strong> ${{ number_format($estBuyerNotReg, 0, ',', '.') }}</td>
                    </tr>
                @endif
                @if($showRentPrice)
                    <tr>
                        <td style="width:34%;"><strong>Desembolso Mensual:</strong> ${{ number_format($estTotalRentMonth, 0, ',', '.') }}/mes</td>
                        <td style="width:34%;"><strong>Ingreso M&iacute;n. Sugerido (2&times;):</strong> ${{ number_format($estMinIncomeRent, 0, ',', '.') }}/mes</td>
                        <td style="width:32%;"><strong>P&oacute;liza Anual est. (50%+IVA):</strong> ${{ number_format($estPolicyAnnual, 0, ',', '.') }}</td>
                    </tr>
                @endif
            </table>
        </div>
    @endif

    {{-- ==================== 4. DESCRIPCIÓN DEL INMUEBLE ==================== --}}
    @if($hasDescription)
        <div class="cmi-sec-head">
            <span class="cmi-sec-head-title">Descripci&oacute;n del Inmueble</span>
        </div>
        <div class="cmi-prose">
            {!! $cleanDescription !!}
        </div>
    @endif

    {{-- ==================== 5. FICHA TÉCNICA, CONDICIONES Y UBICACIÓN ==================== --}}
    <div class="cmi-sec-head">
        <span class="cmi-sec-head-title">Informaci&oacute;n Principal y Especificaciones T&eacute;cnicas</span>
    </div>

    <table class="cmi-data-tbl">
        <thead>
            <tr>
                <th>C&oacute;digo</th>
                <th>Categor&iacute;a</th>
                <th>Estado</th>
                <th>Condici&oacute;n</th>
                <th>Zona</th>
                <th>Estrato</th>
                <th>A&ntilde;o / Antig&uuml;edad</th>
                <th>&Aacute;rea Terreno</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>{{ $pdfCode }}</strong></td>
                <td>{{ $pdfCategoryName }}</td>
                <td>{{ $pdfStatusName }}</td>
                <td>{{ $pdfConditionName }}</td>
                <td>{{ $pdfZoneName }}</td>
                <td>{{ $pdfStratumName }}</td>
                <td>{{ !empty($rawAntiquityYear) ? ($rawAntiquityYear . ' (' . $property->antiquity() . ')') : $property->antiquity() }}</td>
                <td>{{ (float) $property->area > 0 ? number_format((float) $property->area, 0, ',', '.') . ' ' . $pdfAreaSym : '-' }}</td>
            </tr>
        </tbody>
    </table>

    <table class="cmi-data-tbl">
        <thead>
            <tr>
                <th style="width:28%;">Ubicaci&oacute;n</th>
                <th style="width:36%;">Direcci&oacute;n / Sector</th>
                <th style="width:22%;">Coordenadas GPS</th>
                <th style="width:14%;">Mapa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pdfLocationSummary }}</td>
                <td>{{ $pdfAddress !== '' ? $pdfAddress : ($pdfNeighborhood ?: '-') }}</td>
                <td>
                    @if(!empty($property->latitude) && !empty($property->longitude))
                        {{ number_format((float) $property->latitude, 5) }}, {{ number_format((float) $property->longitude, 5) }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if(!empty($property->map_link))
                        <a href="{{ $property->map_link }}">Ver Google Maps</a>
                    @elseif(!empty($property->latitude) && !empty($property->longitude))
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $property->latitude }},{{ $property->longitude }}">Abrir Mapa</a>
                    @else
                        -
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    {{-- CONDICIONES COMERCIALES Y DE CONVIVENCIA --}}
    @if(!empty($commercialItems))
        <div class="cmi-attr-sub">Condiciones Comerciales y de Convivencia</div>
        <table class="cmi-cond-tbl">
            @foreach(array_chunk($commercialItems, 4) as $cRow)
                <tr>
                    @foreach($cRow as $cItem)
                        <td class="cmi-cond-cell {{ $cItem['yes'] ? 'is-yes' : '' }}">
                            <span>{{ $cItem['label'] }}</span>
                            <span class="cmi-cond-status">{{ $cItem['yes'] ? 'SÍ' : 'NO' }}</span>
                        </td>
                    @endforeach
                    @for($pad = count($cRow); $pad < 4; $pad++)
                        <td style="border:none;background:transparent;"></td>
                    @endfor
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ==================== 6. CARACTERÍSTICAS Y ENTIDADES CERCANAS ==================== --}}
    @php
        $totalAttrCount = count($internalItems) + count($externalItems) + count($industryItems) + count($entityItems);
    @endphp
    @if($totalAttrCount > 0)
        <div class="cmi-sec-head">
            <span class="cmi-sec-head-meta">{{ $totalAttrCount }} atributos registrados</span>
            <span class="cmi-sec-head-title">Caracter&iacute;sticas del Inmueble y Entorno</span>
        </div>

        @foreach([
            ['title' => 'Caracter&iacute;sticas Internas', 'items' => $internalItems],
            ['title' => 'Caracter&iacute;sticas Externas y Zonas Comunes', 'items' => $externalItems],
            ['title' => 'Caracter&iacute;sticas del Sector', 'items' => $industryItems],
            ['title' => 'Entidades y Sitios de Inter&eacute;s Cercanos', 'items' => $entityItems],
        ] as $group)
            @if(!empty($group['items']))
                <div class="cmi-attr-sub">{!! $group['title'] !!} ({{ count($group['items']) }})</div>
                <table class="cmi-attr-tbl">
                    @foreach(array_chunk($group['items'], 3) as $aRow)
                        <tr>
                            @foreach($aRow as $itemName)
                                <td><span class="cmi-dot">&bull;</span>{{ $itemName }}</td>
                            @endforeach
                            @for($pad = count($aRow); $pad < 3; $pad++)
                                <td></td>
                            @endfor
                        </tr>
                    @endforeach
                </table>
            @endif
        @endforeach
    @endif

    {{-- ==================== 7. REQUISITOS (SOLO SI TIENE CONTENIDO) ==================== --}}
    @if($hasRequirements)
        <div class="cmi-sec-head">
            <span class="cmi-sec-head-title">Requisitos para Arriendo / Compra</span>
        </div>
        <div class="cmi-prose">
            {!! $cleanRequirements !!}
        </div>
    @endif

    {{-- ==================== 8. INVENTARIO (SOLO SI TIENE CONTENIDO — CERO PÁGINAS VACÍAS) ==================== --}}
    @if($hasInventory)
        <div class="cmi-sec-head">
            <span class="cmi-sec-head-title">Inventario del Inmueble (Muebles, Enseres y Electrodom&eacute;sticos)</span>
        </div>
        <div class="cmi-prose">
            {!! $cleanInventory !!}
        </div>
    @endif

    {{-- ==================== 9. PLANOS DEL INMUEBLE (SOLO SI EXISTEN EN DISCO) ==================== --}}
    @if(!empty($planUris))
        <div class="cmi-sec-head">
            <span class="cmi-sec-head-meta">{{ count($planUris) }} {{ count($planUris) === 1 ? 'plano' : 'planos' }}</span>
            <span class="cmi-sec-head-title">Planos del Inmueble</span>
        </div>
        <table class="cmi-gallery-tbl">
            @foreach(array_chunk($planUris, 2) as $pRow)
                <tr>
                    @foreach($pRow as $pl)
                        <td class="cmi-gallery-cell" style="width:50%;">
                            <img src="{{ $pl['uri'] }}" class="cmi-gallery-img" alt="{{ $pl['label'] }}">
                            <div class="cmi-gallery-cap">{{ $pl['label'] }}</div>
                        </td>
                    @endforeach
                    @if(count($pRow) === 1)
                        <td style="width:50%;border:none;background:transparent;"></td>
                    @endif
                </tr>
            @endforeach
        </table>
    @endif

    {{-- ==================== 10. GALERÍA FOTOGRÁFICA SIN DEFORMACIÓN ==================== --}}
    @if($renderedPhotosCount > 0)
        <div class="cmi-page-break"></div>
        <div class="cmi-sec-head" style="margin-top:0;">
            <span class="cmi-sec-head-meta">
                Mostrando {{ $renderedPhotosCount }} de {{ $totalPhotosCount }} {{ $totalPhotosCount === 1 ? 'foto' : 'fotos' }}
            </span>
            <span class="cmi-sec-head-title">Galer&iacute;a Fotogr&aacute;fica del Inmueble</span>
        </div>

        <table class="cmi-gallery-tbl">
            @foreach(array_chunk($galleryData, $galleryCols) as $gRow)
                <tr>
                    @foreach($gRow as $gPhoto)
                        <td class="cmi-gallery-cell" style="width:{{ $galleryCols === 4 ? '25%' : '33.33%' }};">
                            <img src="{{ $gPhoto['uri'] }}" class="cmi-gallery-img" alt="Foto {{ $gPhoto['num'] }}">
                            <div class="cmi-gallery-cap">Foto {{ $gPhoto['num'] }} de {{ $totalPhotosCount }}</div>
                        </td>
                    @endforeach
                    @for($pad = count($gRow); $pad < $galleryCols; $pad++)
                        <td style="width:{{ $galleryCols === 4 ? '25%' : '33.33%' }};border:none;background:transparent;"></td>
                    @endfor
                </tr>
            @endforeach
        </table>

        @if($remainingPhotosCount > 0)
            <div class="cmi-fin-box" style="margin-top:8px;border-left-color:#1b5e20;background:#f0fdf4;border-color:#bbf7d0;">
                <div style="font-size:8pt;color:#14532d;">
                    <strong>+ {{ $remainingPhotosCount }} fotograf&iacute;as adicionales disponibles en l&iacute;nea:</strong>
                    Escanea el c&oacute;digo QR o ingresa a <a href="{{ $propertyUrl }}">{{ $propertyUrl }}</a> para explorar la galer&iacute;a completa en HD, videos y simuladores interactivos.
                </div>
            </div>
        @endif
    @endif

    {{-- ==================== 11. TARJETA DE CIERRE — AGENTE(S) Y CONTACTO OFICIAL ==================== --}}
    <div class="cmi-agent-card">
        <table class="cmi-agent-tbl">
            <tr>
                @if($agentPhotoUri)
                    <td style="width:68px;padding-right:10px;">
                        <img src="{{ $agentPhotoUri }}" class="cmi-agent-photo" alt="{{ $pdfAgentName }}">
                    </td>
                @endif
                <td style="width:66%;">
                    <div style="font-size:7pt;font-weight:bold;color:#15803d;text-transform:uppercase;letter-spacing:0.4px;">
                        {{ $pdfAgentsCount > 1 ? 'Agente Inmobiliario Principal · Equipo (' . $pdfAgentsCount . ' Agentes a Cargo)' : 'Agente Inmobiliario Responsable' }}
                    </div>
                    <div style="font-size:10.5pt;font-weight:bold;color:#0f172a;margin:2px 0;">
                        {{ $pdfAgentName }} @if($pdfAgentCode !== '')<span style="font-size:7.5pt;color:#475569;">(C&oacute;d. {{ $pdfAgentCode }})</span>@endif
                    </div>
                    <div style="font-size:7.8pt;color:#334155;">
                        <strong>WhatsApp Oficial:</strong> +57 320 305 2255 &middot; <strong>Tel&eacute;fono:</strong> {{ $pdfAgentPhone }}<br>
                        <strong>Email:</strong> {{ $pdfAgentEmail }} &middot; <strong>Web:</strong> www.consultamisinmuebles.com
                    </div>
                    <div style="font-size:6.8pt;color:#64748b;margin-top:4px;">
                        <em>Informaci&oacute;n comercial sujeta a disponibilidad y verificaci&oacute;n final. Precios y condiciones pueden variar sin previo aviso.</em>
                    </div>
                    @if(!empty($propertyBarcodeUri))
                        <div style="margin-top:6px;">
                            <img src="{{ $propertyBarcodeUri }}" style="max-width:190px;height:auto;border:1px solid #e2e8f0;border-radius:4px;background:#ffffff;" alt="Código de barras {{ $propertyBarcodeCode }}">
                        </div>
                    @endif
                </td>
                @if($qrBase64 !== '')
                    <td style="width:74px;text-align:right;">
                        <img src="{{ $qrBase64 }}" style="width:62px;height:62px;border:1px solid #cbd5e1;padding:2px;background:#fff;" alt="QR">
                        <div style="font-size:6.3pt;color:#14532d;font-weight:bold;text-align:center;">Ver online</div>
                    </td>
                @endif
            </tr>
        </table>

        @if(!empty($pdfCoAgentsData))
            <div style="margin-top:9px;padding-top:8px;border-top:1px dashed #bbf7d0;">
                <div style="font-size:7pt;font-weight:bold;color:#14532d;text-transform:uppercase;letter-spacing:0.35px;margin-bottom:5px;">
                    Co-Agentes Inmobiliarios Asociados a este Inmueble ({{ count($pdfCoAgentsData) }})
                </div>
                <table style="width:100%;border-collapse:collapse;">
                    @foreach(array_chunk($pdfCoAgentsData, 2) as $coRow)
                        <tr>
                            @foreach($coRow as $coItem)
                                <td style="width:50%;padding:4px 6px 4px 0;vertical-align:top;border:none;">
                                    <table style="width:100%;border-collapse:collapse;background:#ffffff;border:1px solid #d1fae5;border-radius:4px;">
                                        <tr>
                                            @if(!empty($coItem['photo']))
                                                <td style="width:36px;padding:5px 0 5px 6px;vertical-align:middle;border:none;">
                                                    <img src="{{ $coItem['photo'] }}" style="width:30px;height:30px;border-radius:50%;border:1px solid #6EB04F;" alt="{{ $coItem['name'] }}">
                                                </td>
                                            @endif
                                            <td style="padding:5px 7px;vertical-align:middle;border:none;">
                                                <div style="font-size:8.2pt;font-weight:bold;color:#0f172a;">
                                                    {{ $coItem['name'] }}
                                                    @if($coItem['code'] !== '')
                                                        <span style="font-size:6.8pt;color:#475569;font-weight:normal;">(C&oacute;d. {{ $coItem['code'] }})</span>
                                                    @endif
                                                </div>
                                                <div style="font-size:7.1pt;color:#334155;">
                                                    Tel: {{ $coItem['phone'] }} &middot; {{ $coItem['email'] }}
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            @endforeach
                            @if(count($coRow) === 1)
                                <td style="width:50%;border:none;"></td>
                            @endif
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif
    </div>

    {{-- ==================== 12. PARTES VINCULADAS CONFIDENCIALES (EXCLUSIVO BACKOFFICE) ==================== --}}
    @if($isBackofficePdfMode && !empty($pdfPrivatePartyGroups))
        <div style="margin-top:10px;border:1px solid #fed7aa;border-left:4px solid #c2410c;border-radius:5px;background:#fff7ed;padding:8px 10px;page-break-inside:avoid;">
            <div style="font-size:7.4pt;font-weight:bold;color:#9a3412;text-transform:uppercase;letter-spacing:0.35px;margin-bottom:6px;">
                Partes Vinculadas al Inmueble &middot; Informaci&oacute;n Confidencial (Uso Exclusivo Backoffice &mdash; Ley 1581/2012)
            </div>
            <table style="width:100%;border-collapse:collapse;background:#ffffff;border:1px solid #fed7aa;">
                <thead>
                    <tr style="background:#ffedd5;">
                        <th style="width:22%;text-align:left;padding:4px 6px;font-size:7.2pt;color:#9a3412;border-bottom:1px solid #fdba74;">Rol</th>
                        <th style="width:30%;text-align:left;padding:4px 6px;font-size:7.2pt;color:#9a3412;border-bottom:1px solid #fdba74;">Nombre Completo</th>
                        <th style="width:16%;text-align:left;padding:4px 6px;font-size:7.2pt;color:#9a3412;border-bottom:1px solid #fdba74;">Documento</th>
                        <th style="width:32%;text-align:left;padding:4px 6px;font-size:7.2pt;color:#9a3412;border-bottom:1px solid #fdba74;">Contacto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pdfPrivatePartyGroups as $pg)
                        @foreach($pg['rows'] as $rIdx => $pRow)
                            <tr>
                                <td style="padding:4px 6px;font-size:7.2pt;font-weight:bold;color:{{ $pg['color'] }};background:{{ $pg['bg'] }};border-bottom:1px solid #f1f5f9;">
                                    {{ $pg['label'] }}{{ ($rIdx === 0 && count($pg['rows']) > 1) ? ' (Principal)' : '' }}
                                </td>
                                <td style="padding:4px 6px;font-size:7.5pt;font-weight:bold;color:#0f172a;border-bottom:1px solid #f1f5f9;">{{ $pRow['name'] }}</td>
                                <td style="padding:4px 6px;font-size:7.2pt;color:#334155;border-bottom:1px solid #f1f5f9;">{{ $pRow['document'] ?: 'N/D' }}</td>
                                <td style="padding:4px 6px;font-size:7.1pt;color:#334155;border-bottom:1px solid #f1f5f9;">
                                    @if($pRow['phone'] !== '')
                                        Tel: {{ $pRow['phone'] }}
                                    @endif
                                    @if($pRow['phone'] !== '' && $pRow['email'] !== '')
                                        &middot;
                                    @endif
                                    @if($pRow['email'] !== '')
                                        {{ $pRow['email'] }}
                                    @endif
                                    @if($pRow['phone'] === '' && $pRow['email'] === '')
                                        Sin contacto registrado
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- PAGINACIÓN AUTOMÁTICA ALINEADA AL PIE DE PÁGINA EN TODAS LAS HOJAS --}}
    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font("DejaVu Sans", "bold");
            if (!$font) {
                $font = $fontMetrics->get_font("Helvetica", "bold");
            }
            $pdf->page_text(503, 761, "Página {PAGE_NUM} de {PAGE_COUNT}", $font, 7.8, array(0.08, 0.33, 0.18));
        }
    </script>
</body>
</html>
