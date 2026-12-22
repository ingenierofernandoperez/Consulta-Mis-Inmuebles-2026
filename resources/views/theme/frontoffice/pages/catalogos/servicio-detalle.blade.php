@extends('theme.frontoffice.layouts.flipbook-studio')

@php
    $agencyName = optional($cmi ?? null)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyLogo = !empty(optional($cmi ?? null)->long_logo)
        ? url('images/agencies/long_logo/' . $cmi->long_logo)
        : asset('favicon.png');
    $defaultImg = asset('properties/images/main_photo/image_default.png');

    $srvProfile = $servicio->legalProfile();
    $srvImg = $servicio->imageUrl();
    $srvTypeName = optional($servicio->type_service)->name ?: 'Servicio Inmobiliario';
    $srvPeriodName = optional($servicio->type_period)->name ?: '';

    // Lectura segura del atributo crudo sale_price (evita colisión con método Service::sale_price())
    $rawSalePrice = method_exists($servicio, 'getRawOriginal')
        ? $servicio->getRawOriginal('sale_price')
        : ($servicio->getAttributes()['sale_price'] ?? null);
    $formattedPrice = ($rawSalePrice !== null && $rawSalePrice !== '' && is_numeric($rawSalePrice) && (float) $rawSalePrice > 0)
        ? ('$' . number_format((float) $rawSalePrice, 0, ',', '.'))
        : null;

    $rawDesc = trim((string) ($srvProfile['description'] ?: ($servicio->description ?? '')));
    if ($rawDesc !== '' && preg_match('/<(p|br|ul|ol|li|div|h[1-6])\b/i', $rawDesc)) {
        $descHtml = strip_tags($rawDesc, '<p><br><ul><ol><li><strong><b><em><i><h3><h4>');
    } elseif ($rawDesc !== '') {
        $descHtml = nl2br(e($rawDesc));
    } else {
        $descHtml = '<p>Servicio especializado prestado por <strong>' . e($agencyName) . '</strong> con acompañamiento integral técnico, comercial y jurídico.</p>';
    }

    $cleanMetaDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($srvProfile['subtitle'] ?: $rawDesc)))), 155)
        ?: ($servicio->name . ' — ' . $srvTypeName . ' | ' . $agencyName);

    $fileUrl = $servicio->fileUrl();
    $lawsList = $srvProfile['legal_framework'] ?? [];
    $stepsList = $srvProfile['process_steps'] ?? [];
    $deliverablesList = $srvProfile['deliverables'] ?? [];

    $fbChannels = \App\Support\AppraisalContact::resolveChannels($servicio);
    $fbIsAppraisal = !empty($fbChannels['is_appraisal']);
    $waNumber = $fbChannels['whatsapp_e164'];
    $waDisplay = $fbChannels['whatsapp_display'];
    $waMsg = 'Hola ' . ($fbIsAppraisal ? 'Avaluador Fernando Pérez' : $agencyName) . ', revisé el Brochure 3D del servicio "' . $servicio->name . '" (' . $brochureUrl . ') y deseo solicitar información y cotización.';
    $totalPages = 4; // Portada (1) + Alcance y Detalle (2) + Proceso y Otros Servicios (3) + Contraportada (4) => Siempre PAR
@endphp

@section('fb_title', $servicio->name . ' | Brochure 3D — ' . $agencyName)
@section('fb_topbar_title', \Illuminate\Support\Str::limit($servicio->name, 46) . ' · Brochure 3D')
@section('fb_subtitle', $srvTypeName . ($formattedPrice ? ' · ' . $formattedPrice : ' · Cotización personalizada'))
@section('fb_meta_desc', $cleanMetaDesc)
@section('fb_og_image', $srvImg)
@section('fb_share_url', $brochureUrl)
@section('fb_share_text', 'Mira este brochure interactivo 3D del servicio "' . $servicio->name . '" de ' . $agencyName . ': ')
@section('fb_primary_url', $webDetailUrl)
@section('fb_primary_label', 'Solicitar en Web')
@section('fb_primary_icon', 'fa-paper-plane')
@section('fb_accent', 'gold')

@section('fb_extra_styles')
<style>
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
    .fb-rel-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 6px; margin-top: 6px; }
    .fb-rel-link {
        display: flex; align-items: center; justify-content: space-between; gap: 6px;
        padding: 7px 9px; border-radius: 8px; background: #f8fafc; border: 1px solid #e2e8f0;
        text-decoration: none; color: #0f172a; font-size: 10px; font-weight: 700; transition: all 0.15s ease;
    }
    .fb-rel-link:hover { background: #ecfdf5; border-color: #6eb04f; color: #1b5e20; }
    .fb-meta-strip { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 9px; }
    .fb-meta-pill {
        display: inline-flex; align-items: center; gap: 4px; background: #f1f5f9;
        border: 1px solid #e2e8f0; border-radius: 6px; padding: 3px 8px;
        font-size: 9.8px; font-weight: 700; color: #334155;
    }
    .fb-meta-pill i { color: #1b5e20; }
</style>
@endsection

@section('fb_pages')
    {{-- ==================== PÁGINA 1: PORTADA DEL SERVICIO ==================== --}}
    <div class="fb-page fb-cover-front fb-cover-gold" data-density="hard" data-page-title="Portada · {{ \Illuminate\Support\Str::limit($servicio->name, 34) }}">
        <div class="fb-cover-inner">
            <div class="fb-cover-top">
                <div class="fb-cover-logo-box">
                    <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                </div>
                <span class="fb-cover-edition">{{ !empty($servicio->code) ? 'CÓD. ' . $servicio->code : 'BROCHURE OFICIAL' }}</span>
            </div>

            <div class="fb-cover-hero">
                <span class="fb-cover-badge"><i class="fa fa-gavel"></i> {{ strtoupper($srvProfile['badge'] ?: $srvTypeName) }}</span>
                <h1 style="font-size:21px;">{{ $servicio->name }}</h1>
                <p class="fb-cover-lead">{{ \Illuminate\Support\Str::limit($cleanMetaDesc, 130) }}</p>
                <div class="fb-cover-price-pill">
                    @if($formattedPrice)
                        {{ $formattedPrice }}{{ $srvPeriodName ? (' / ' . $srvPeriodName) : '' }}
                    @else
                        Cotización Personalizada
                    @endif
                </div>
            </div>

            <img src="{{ $srvImg }}" alt="{{ $servicio->name }}" class="fb-cover-single-photo"
                onerror="this.onerror=null;this.src='{{ $defaultImg }}';">

            <div class="fb-cover-highlights">
                <div class="fb-cover-hl">
                    <strong>R.A.A.</strong>
                    <span>Respaldo Técnico</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>100%</strong>
                    <span>Asesoría Integral</span>
                </div>
                <div class="fb-cover-hl">
                    <strong>Tolima</strong>
                    <span>y Toda Colombia</span>
                </div>
            </div>

            <div class="fb-cover-footer">
                <span class="fb-cover-url">Brochure Oficial 3D · {{ $totalPages }} Páginas</span>
                <span class="fb-cover-cue">Abrir brochure <i class="fa fa-arrow-right"></i></span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINA 2: DESCRIPCIÓN Y ALCANCE COMPLETO ==================== --}}
    <div class="fb-page" data-page-title="Descripción y Alcance Completo">
        <div class="fb-page-inner">
            <div class="fb-p-head">
                <span class="fb-sec-tag">DESCRIPCIÓN Y ALCANCE</span>
                <span class="fb-p-brand">{{ $agencyName }}</span>
            </div>
            <h2 class="fb-p-title">{{ $servicio->name }}</h2>

            <div class="fb-meta-strip">
                <span class="fb-meta-pill"><i class="fa fa-tag"></i> {{ $srvTypeName }}</span>
                @if(!empty($servicio->code))
                    <span class="fb-meta-pill"><i class="fa fa-barcode"></i> Cód. {{ $servicio->code }}</span>
                @endif
                @if($formattedPrice)
                    <span class="fb-meta-pill"><i class="fa fa-money"></i> Tarifa ref.: {{ $formattedPrice }}{{ $srvPeriodName ? (' / ' . $srvPeriodName) : '' }}</span>
                @endif
                @if($srvPeriodName && !$formattedPrice)
                    <span class="fb-meta-pill"><i class="fa fa-calendar"></i> {{ $srvPeriodName }}</span>
                @endif
            </div>

            <div class="fb-rich-box" style="flex:1 1 auto;">
                {!! $descHtml !!}
            </div>

            @if($fileUrl)
                <div class="fb-prop-btns" style="margin-bottom:6px;">
                    <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="fb-mini-btn primary" data-no-flip>
                        <i class="fa fa-file-pdf-o"></i> Descargar Ficha / Documento Adjunto
                    </a>
                </div>
            @endif

            <div class="fb-callout fb-callout-green">
                <div class="fb-callout-title"><i class="fa fa-gavel"></i> Marco Legal Aplicable (Colombia {{ substr((string) ($srvProfile['legal_updated_at'] ?? '2026'), 0, 4) }})</div>
                @if(!empty($lawsList))
                    {{ implode(' · ', array_slice(array_column($lawsList, 'law'), 0, 4)) }}.
                @else
                    Atención liderada por profesionales certificados, cumplimiento normativo y acompañamiento permanente de principio a fin.
                @endif
            </div>

            <div class="fb-p-foot">
                <span>{{ $srvTypeName }}</span>
                <span class="fb-p-num">2 / {{ $totalPages }}</span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINA 3: PROCESO DE SOLICITUD Y SERVICIOS RELACIONADOS ==================== --}}
    <div class="fb-page" data-page-title="Cómo Solicitarlo y Otros Servicios">
        <div class="fb-page-inner">
            <div class="fb-p-head">
                <span class="fb-sec-tag">PROCESO DE ATENCIÓN</span>
                <span class="fb-p-brand">{{ $agencyName }}</span>
            </div>
            <h2 class="fb-p-title">Proceso y Respaldo Jurídico</h2>
            <p class="fb-p-intro">Ejecución clara paso a paso · {{ $srvProfile['estimated_time'] ?? 'Atención oportuna en Ibagué y toda Colombia.' }}</p>

            @if(!empty($stepsList))
                @foreach(array_slice($stepsList, 0, 4) as $st)
                    <div class="fb-step-row">
                        <span class="fb-step-num">{{ $st['step'] ?? $loop->iteration }}</span>
                        <div>
                            <strong>{{ $st['title'] ?? '' }}</strong>
                            <span>{{ $st['detail'] ?? '' }}</span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="fb-step-row">
                    <span class="fb-step-num">1</span>
                    <div>
                        <strong>Envíanos tu consulta o solicitud</strong>
                        <span>Escríbenos por WhatsApp (+57 320 305 2255) o diligencia el formulario en la ficha web del servicio.</span>
                    </div>
                </div>
                <div class="fb-step-row">
                    <span class="fb-step-num">2</span>
                    <div>
                        <strong>Diagnóstico y propuesta clara</strong>
                        <span>Revisamos los detalles de tu caso, requisitos técnicos o legales y te entregamos cotización y tiempos exactos.</span>
                    </div>
                </div>
                <div class="fb-step-row">
                    <span class="fb-step-num">3</span>
                    <div>
                        <strong>Ejecución profesional y entrega</strong>
                        <span>Desarrollamos el servicio con seguimiento continuo y entrega de soportes, informes o contratos formales.</span>
                    </div>
                </div>
            @endif

            @if(isset($relatedServices) && $relatedServices->isNotEmpty())
                <h3 class="fb-attr-block-title" style="margin-top:10px;">
                    <i class="fa fa-book"></i> Otros Brochures 3D de Servicios
                </h3>
                <div class="fb-rel-grid">
                    @foreach($relatedServices as $rel)
                        <a href="{{ route('frontoffice.catalogo.servicio', $rel->slug ?: $rel->id) }}#page/1" class="fb-rel-link" data-no-flip>
                            <span style="min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                {{ \Illuminate\Support\Str::limit($rel->name, 28) }}
                            </span>
                            <i class="fa fa-arrow-right" style="color:#1b5e20;flex-shrink:0;"></i>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="fb-p-foot">
                <span>{{ $agencyName }} · Atención personalizada</span>
                <span class="fb-p-num">3 / {{ $totalPages }}</span>
            </div>
        </div>
    </div>

    {{-- ==================== PÁGINA 4: CONTRAPORTADA DURA ==================== --}}
    <div class="fb-page fb-cover-back fb-cover-gold" data-density="hard" data-page-title="Contraportada y Solicitud">
        <div class="fb-back-inner">
            <div class="fb-cover-logo-box">
                <img src="{{ $agencyLogo }}" alt="{{ $agencyName }}"
                    onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
            </div>

            <div>
                <span class="fb-cover-badge"><i class="fa fa-check-circle"></i> ASESORÍA CERTIFICADA</span>
                <h2 style="margin:6px 0;font-size:19px;font-weight:900;color:#fff;">¿Deseas contratar {{ \Illuminate\Support\Str::limit($servicio->name, 42) }}?</h2>
                <p style="margin:0;font-size:11.5px;color:rgba(255,255,255,0.86);line-height:1.5;max-width:340px;">
                    Escanea el código QR o utiliza los accesos directos para cotizar y programar tu atención hoy mismo.
                </p>
            </div>

            @if(!empty($qrSvg))
                <div class="fb-qr-box">
                    {!! $qrSvg !!}
                    <span>ESCANEA ESTE BROCHURE 3D</span>
                </div>
            @endif

            <div class="fb-back-actions">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waMsg) }}" target="_blank" rel="noopener noreferrer" class="fb-back-btn wa" data-no-flip>
                    <i class="fa fa-whatsapp"></i> Cotizar por WhatsApp ({{ $waDisplay }})
                </a>
                @if($fbIsAppraisal)
                    <a href="{{ \App\Support\AppraisalContact::WEBSITE_URL }}" target="_blank" rel="noopener noreferrer" class="fb-back-btn outline" data-no-flip>
                        <i class="fa fa-globe"></i> Visitar {{ \App\Support\AppraisalContact::WEBSITE_DISPLAY }}
                    </a>
                @endif
                <a href="{{ $webDetailUrl }}#solicitar-servicio" class="fb-back-btn primary" data-no-flip>
                    <i class="fa fa-paper-plane"></i> Solicitar Servicio en Web
                </a>
                <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" class="fb-back-btn outline" data-no-flip>
                    <i class="fa fa-book"></i> Ver Catálogo Completo de Servicios 3D
                </a>
            </div>

            <button type="button" class="fb-back-replay" data-goto-page="1">
                <i class="fa fa-undo"></i> Volver a la portada
            </button>

            <div class="fb-back-meta">
                <strong>{{ $fbIsAppraisal ? \App\Support\AppraisalContact::BRAND_NAME : $agencyName }}</strong> · NIT: 901575056-8<br>
                Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola · Ibagué, Tolima<br>
                {{ $fbChannels['email'] }} · {{ $fbChannels['website_display'] }}
            </div>
        </div>
    </div>
@endsection
