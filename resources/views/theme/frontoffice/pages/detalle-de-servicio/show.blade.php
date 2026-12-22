@php
    $p = $servicio->legalProfile();
    $styleMeta = $p['image_style_meta'] ?? \App\Services\ServiceLegalCatalogService::IMAGE_STYLES['editorial-emerald'];
    $srvPlainDesc = \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode((string) ($p['subtitle'] ?: $p['description'])))), 160);
    $srvTypeName = optional($servicio->type_service)->name ?: 'Servicio Inmobiliario';
    $ceoFullname = optional(optional($cmi)->ceo)->fullname ?: config('app.name');
    $srvAuthorFirst = explode(' ', trim($ceoFullname))[0] ?: 'Equipo';
    $srvImg = $servicio->imageUrl();
    $srvOgImg = !empty($srvImg)
        ? preg_replace('/^http:\/\//i', 'https://', $srvImg)
        : 'https://consultamisinmuebles.com/images/seo/og-servicios.jpg';
    $srvFileUrl = $servicio->fileUrl();
    $laws = $p['legal_framework'] ?? [];
    $deliverables = $p['deliverables'] ?? [];
    $requirements = $p['requirements'] ?? [];
    $steps = $p['process_steps'] ?? [];
    $faqs = $p['faqs'] ?? [];
    $srvChannels = \App\Support\AppraisalContact::resolveChannels($servicio);
    $isAppraisalSrv = !empty($srvChannels['is_appraisal']);
    $srvWaHref = 'https://wa.me/' . $srvChannels['whatsapp_e164'] . '?text=' . rawurlencode(
        ($isAppraisalSrv
            ? 'Hola Avaluador Fernando Pérez, deseo asesoría y cotización sobre el servicio: '
            : 'Hola Consulta Mis Inmuebles, deseo asesoría y cotización sobre el servicio: ')
        . $servicio->name . ' (' . url('detalle-de-servicio', $servicio) . ')'
    );
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $servicio->name . ' | Marco Legal y Cotización — ' . config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $srvPlainDesc }}"/>
    <meta name="keywords" content="{{ $srvTypeName }}, {{ $servicio->name }}, Colombia, Ibagué, Tolima, {{ implode(', ', array_slice(array_column($laws, 'law'), 0, 3)) }}"/>
    <meta name="subject" content="{{ $servicio->name }}"/>
    <meta name="author" content="{{ $ceoFullname }}"/>
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="language" content="es"/>
    <meta name="geo.placename" content="{{ optional(optional($cmi)->city)->city_name ?: 'Ibagué' }}"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_CO"/>
    <meta property="og:type" content="article"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $servicio->name }} — {{ config('app.name') }}"/>
    <meta property="og:description" content="{{ $srvPlainDesc }}"/>
    <meta property="og:url" content="{{ preg_replace('/^http:\/\//i', 'https://', url('detalle-de-servicio', $servicio)) }}"/>
    <meta property="og:image" content="{{ $srvOgImg }}"/>
    <meta property="og:image:secure_url" content="{{ $srvOgImg }}"/>
    <meta property="og:image:alt" content="{{ $servicio->name }} — {{ $srvTypeName }} | Consulta Mis Inmuebles"/>
    <meta property="og:image:width" content="1200"/>
    <meta property="og:image:height" content="630"/>
    <meta name="theme-color" content="#1b5e20"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:site" content="@InmueblesCMI"/>
    <meta name="twitter:title" content="{{ $servicio->name }}"/>
    <meta name="twitter:description" content="{{ $srvPlainDesc }}"/>
    <meta name="twitter:image" content="{{ $srvOgImg }}"/>
    <meta name="twitter:image:alt" content="{{ $servicio->name }}"/>
    <link rel="canonical" href="{{ preg_replace('/^http:\/\//i', 'https://', url('detalle-de-servicio', $servicio)) }}"/>
    <meta name="google-adsense-account" content="ca-pub-2525109382075091"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/>
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com"/>
    <link rel="dns-prefetch" href="//www.googletagmanager.com"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091" crossorigin="anonymous"></script>
    @php
        $srvCanonical = preg_replace('/^http:\/\//i', 'https://', url('detalle-de-servicio', $servicio));
        $graph = [
            [
                '@type' => 'Service',
                'name' => (string) $servicio->name,
                'serviceType' => (string) $srvTypeName,
                'description' => (string) $srvPlainDesc,
                'image' => $srvImg,
                'url' => $srvCanonical,
                'areaServed' => [
                    '@type' => 'AdministrativeArea',
                    'name' => $p['coverage'] ?: 'Ibagué, Tolima, Colombia',
                ],
                'provider' => [
                    '@type' => 'RealEstateAgent',
                    'name' => $srvChannels['brand'],
                    'url' => $srvChannels['website_url'],
                    'telephone' => '+' . $srvChannels['whatsapp_e164'],
                    'email' => $srvChannels['email'],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => 'https://consultamisinmuebles.com/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Servicios', 'item' => 'https://consultamisinmuebles.com/servicios'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => (string) $servicio->name, 'item' => $srvCanonical],
                ],
            ],
        ];
        if (!empty($faqs)) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn($fq) => [
                    '@type' => 'Question',
                    'name' => (string) ($fq['q'] ?? ''),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => (string) ($fq['a'] ?? ''),
                    ],
                ], $faqs),
            ];
        }
        $srvSchema = ['@context' => 'https://schema.org', '@graph' => $graph];
    @endphp
    <script type="application/ld+json">{!! json_encode($srvSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @include('theme.frontoffice.layouts.includes.head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-sd-showcase {
            position: relative; border-radius: 16px; overflow: hidden; margin-bottom: 22px;
            background: #0f172a; box-shadow: 0 16px 38px rgba(15,23,42,.18); cursor: zoom-in;
            border: 2px solid {{ $styleMeta['ring'] }};
        }
        .cmi-sd-showcase img {
            width: 100%; aspect-ratio: 16 / 9; max-height: 490px; object-fit: cover; display: block;
            transition: transform .5s ease;
        }
        .cmi-sd-showcase:hover img { transform: scale(1.03); }
        .cmi-sd-showcase-overlay {
            position: absolute; inset: 0; background: {{ $styleMeta['overlay'] }};
            display: flex; flex-direction: column; justify-content: space-between; padding: 20px 22px;
        }
        .cmi-sd-badge {
            align-self: flex-start; display: inline-flex; align-items: center; gap: 6px;
            background: {{ $styleMeta['badge_bg'] }}; color: {{ $styleMeta['badge_color'] }};
            padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 800;
            box-shadow: 0 6px 18px rgba(0,0,0,.30);
        }
        .cmi-sd-caption-box { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
        .cmi-sd-caption-text { color: #fff; max-width: 680px; }
        .cmi-sd-caption-text strong { display: block; font-size: 20px; font-weight: 900; text-shadow: 0 2px 10px rgba(0,0,0,.55); line-height: 1.2; }
        .cmi-sd-caption-text span { display: block; font-size: 13px; color: rgba(255,255,255,.92); margin-top: 4px; text-shadow: 0 1px 6px rgba(0,0,0,.5); }
        .cmi-sd-zoom-pill {
            background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.32);
            color: #fff; padding: 6px 12px; border-radius: 999px; font-size: 11.5px; font-weight: 700;
            backdrop-filter: blur(5px);
        }

        .cmi-sd-facts {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 22px;
        }
        @media (max-width: 991px) { .cmi-sd-facts { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 520px) { .cmi-sd-facts { grid-template-columns: 1fr; } }
        .cmi-sd-fact {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 13px 14px;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .cmi-sd-fact-ico {
            width: 36px; height: 36px; border-radius: 10px; background: #dcfce7; color: #166534;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px;
        }
        .cmi-sd-fact small { display: block; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .03em; }
        .cmi-sd-fact strong { display: block; font-size: 13px; font-weight: 800; color: #0f172a; line-height: 1.35; margin-top: 2px; }

        /* Legal Framework Showcase */
        .cmi-legal-box {
            background: #fff; border: 1px solid #bbf7d0; border-radius: 16px; overflow: hidden;
            margin-bottom: 24px; box-shadow: 0 8px 24px rgba(20,83,45,.07);
        }
        .cmi-legal-head {
            background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
            color: #fff; padding: 18px 22px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
        }
        .cmi-legal-head h3 { margin: 0 !important; padding: 0 !important; border: none !important; color: #fff !important; font-size: 18.5px !important; font-weight: 900 !important; display: flex; align-items: center; gap: 9px; }
        .cmi-legal-head h3 i { color: #fde047; }
        .cmi-legal-rev {
            background: rgba(253,224,71,.16); border: 1px solid rgba(253,224,71,.45); color: #fde047;
            padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 800;
        }
        .cmi-legal-body { padding: 20px 22px; }
        .cmi-law-card {
            background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #1b5e20;
            border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; transition: border-color .18s ease, background .18s ease;
        }
        .cmi-law-card:hover { background: #f0fdf4; border-color: #86efac; border-left-color: #15803d; }
        .cmi-law-statute {
            display: inline-flex; align-items: center; gap: 5px; background: #0f172a; color: #fde047;
            padding: 3px 10px; border-radius: 7px; font-size: 11.5px; font-weight: 800; margin-bottom: 6px;
        }
        .cmi-law-card h4 { margin: 0 0 5px; font-size: 14.5px; font-weight: 800; color: #0f172a; }
        .cmi-law-card p { margin: 0; font-size: 13.3px; color: #475569; line-height: 1.58; }
        .cmi-legal-note {
            margin-top: 12px; padding: 10px 13px; background: #fefce8; border: 1px solid #fde047;
            border-radius: 10px; font-size: 12px; color: #713f12; line-height: 1.5;
        }

        /* Deliverables & Requirements 2-col */
        .cmi-two-col-cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px; }
        @media (max-width: 767px) { .cmi-two-col-cards { grid-template-columns: 1fr; } }
        .cmi-check-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px;
            box-shadow: 0 4px 14px rgba(15,23,42,.04);
        }
        .cmi-check-card h3 { margin: 0 0 14px !important; padding-bottom: 10px; border-bottom: 2px solid #f1f5f9; font-size: 16.5px !important; font-weight: 800 !important; display: flex; align-items: center; gap: 8px; }
        .cmi-check-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px; }
        .cmi-check-list li { display: flex; align-items: flex-start; gap: 9px; font-size: 13.5px; color: #334155; line-height: 1.5; }
        .cmi-check-list li i { margin-top: 3px; flex-shrink: 0; }

        /* Process Stepper */
        .cmi-steps-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        @media (max-width: 991px) { .cmi-steps-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 540px) { .cmi-steps-grid { grid-template-columns: 1fr; } }
        .cmi-step-card {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 15px;
            position: relative;
        }
        .cmi-step-num {
            width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #fff; font-weight: 900; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px;
        }
        .cmi-step-card strong { display: block; font-size: 13.5px; font-weight: 800; color: #0f172a; margin-bottom: 5px; }
        .cmi-step-card p { margin: 0; font-size: 12.5px; color: #475569; line-height: 1.5; }

        /* Legal FAQ Accordion */
        .cmi-faq-item {
            border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 10px; background: #f8fafc; overflow: hidden;
        }
        .cmi-faq-item[open] { background: #fff; border-color: #86efac; box-shadow: 0 4px 12px rgba(22,163,74,.08); }
        .cmi-faq-item summary {
            padding: 13px 16px; font-weight: 800; font-size: 14px; color: #0f172a; cursor: pointer;
            list-style: none; display: flex; align-items: center; justify-content: space-between; gap: 10px;
        }
        .cmi-faq-item summary::-webkit-details-marker { display: none; }
        .cmi-faq-item summary::after { content: '+'; font-size: 18px; color: #1b5e20; font-weight: 900; flex-shrink: 0; }
        .cmi-faq-item[open] summary::after { content: '−'; }
        .cmi-faq-answer { padding: 0 16px 14px; font-size: 13.5px; color: #475569; line-height: 1.62; border-top: 1px solid #f1f5f9; padding-top: 10px; }
    </style>
</head>
<body class="page-sub-page page-service-detail cmi-fullwidth-page" id="page-top">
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

    <div id="page-content">
        <div class="cmi-mod-page">
            <section class="cmi-mod-hero">
                <div class="cmi-fluid">
                    <div class="cmi-mod-hero-inner">
                        <div>
                            <nav class="cmi-mod-crumb">
                                <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                                <span>/</span>
                                <a href="{{ route('frontoffice.servicios.index') }}">Servicios</a>
                                <span>/</span>
                                <span>{{ $srvTypeName }}</span>
                            </nav>
                            <h1>{{ $servicio->name }}</h1>
                            @if(!empty($p['subtitle']))
                                <p class="cmi-mod-hero-sub">{{ $p['subtitle'] }}</p>
                            @endif
                            <div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:11px;font-size:12.5px;color:rgba(255,255,255,0.9);font-weight:600;">
                                <span><i class="fa fa-balance-scale" style="color:#fde047;"></i> {{ $p['badge'] }}</span>
                                <span><i class="fa fa-tag" style="color:#86efac;"></i> {{ $srvTypeName }}</span>
                                <span><i class="fa fa-user" style="color:#86efac;"></i> {{ $srvAuthorFirst }}</span>
                                <span><i class="fa fa-eye" style="color:#86efac;"></i> {{ $servicio->views ?? 0 }} Vistas</span>
                            </div>
                        </div>
                        <div class="cmi-mod-hero-pills">
                            <a href="{{ route('frontoffice.catalogo.servicio', $servicio->slug ?: $servicio->id) }}#page/1" target="_blank" rel="noopener" class="cmi-hero-chip cmi-hero-chip-gold">
                                <i class="fa fa-book"></i> Brochure 3D
                            </a>
                            <a href="#solicitar-servicio" class="cmi-hero-chip"><i class="fa fa-paper-plane"></i> {{ $p['cta_text'] ?: 'Solicitar Servicio' }}</a>
                            <a href="javascript:void(0)" onclick="display()" class="cmi-hero-chip"><i class="fa fa-print"></i> Imprimir</a>
                            <a href="{{ $srvWaHref }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                                <i class="fa fa-whatsapp"></i> {{ $isAppraisalSrv ? 'WhatsApp Avalúos (+57 310 867 7862)' : 'Cotizar por WhatsApp' }}
                            </a>
                            @if($isAppraisalSrv)
                                <a href="{{ \App\Support\AppraisalContact::WEBSITE_URL }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip">
                                    <i class="fa fa-globe"></i> www.avaluadorfernandoperez.com
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <section class="cmi-mod-body">
                <div class="cmi-fluid">
                    <div class="cmi-mod-layout">
                        <div>
                            {{-- Portada Creativa + Ficha Rápida + Descripción Ejecutiva --}}
                            <article class="cmi-surface">
                                <div class="cmi-sd-showcase" id="cmiServiceLightboxTrigger" title="Clic para ampliar imagen">
                                    <img src="{{ $srvImg }}" alt="{{ $servicio->name }} — Consulta Mis Inmuebles"
                                        fetchpriority="high" decoding="async"
                                        onerror="this.onerror=null;this.src='{{ url('properties/images/main_photo/image_default.png') }}';">
                                    <div class="cmi-sd-showcase-overlay">
                                        <span class="cmi-sd-badge"><i class="fa fa-shield"></i> {{ $p['badge'] }}</span>
                                        <div class="cmi-sd-caption-box">
                                            <div class="cmi-sd-caption-text">
                                                <strong>{{ $servicio->name }}</strong>
                                                @if(!empty($p['image_caption']))
                                                    <span>{{ $p['image_caption'] }}</span>
                                                @endif
                                            </div>
                                            <span class="cmi-sd-zoom-pill"><i class="fa fa-search-plus"></i> Ver en grande</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="cmi-sd-facts">
                                    <div class="cmi-sd-fact">
                                        <span class="cmi-sd-fact-ico"><i class="fa fa-map-marker"></i></span>
                                        <div><small>Cobertura</small><strong>{{ $p['coverage'] }}</strong></div>
                                    </div>
                                    <div class="cmi-sd-fact">
                                        <span class="cmi-sd-fact-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="fa fa-clock-o"></i></span>
                                        <div><small>Tiempo Estimado</small><strong>{{ $p['estimated_time'] }}</strong></div>
                                    </div>
                                    <div class="cmi-sd-fact">
                                        <span class="cmi-sd-fact-ico" style="background:#fef9c3;color:#a16207;"><i class="fa fa-money"></i></span>
                                        <div>
                                            <small>Tarifa / Modalidad</small>
                                            <strong>{{ $servicio->sale_price() }}</strong>
                                            <span style="display:block;font-size:11px;color:#64748b;margin-top:2px;">{{ \Illuminate\Support\Str::limit($p['price_note'], 48) }}</span>
                                        </div>
                                    </div>
                                    <div class="cmi-sd-fact">
                                        <span class="cmi-sd-fact-ico" style="background:#f3e8ff;color:#6b21a8;"><i class="fa fa-gavel"></i></span>
                                        <div>
                                            <small>Respaldo Legal</small>
                                            <strong>{{ count($laws) }} Normas Vigentes</strong>
                                            <span style="display:block;font-size:11px;color:#64748b;margin-top:2px;">Rev. {{ $p['legal_updated_at'] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="cmi-surface-head">
                                    <h2><i class="fa fa-briefcase"></i> Alcance Profesional del Servicio</h2>
                                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                        @if($srvFileUrl)
                                            <a href="{{ $srvFileUrl }}" target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft" style="background:#eff6ff;border-color:#93c5fd;color:#1d4ed8 !important;">
                                                <i class="fa fa-file-pdf-o"></i> Descargar Brochure PDF
                                            </a>
                                        @endif
                                        <a href="https://api.whatsapp.com/send?text={{ urlencode('Te comparto este servicio de Consulta Mis Inmuebles: ' . $servicio->name . ' - ' . url('detalle-de-servicio', $servicio)) }}" target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft">
                                            <i class="fa fa-share-alt"></i> Compartir
                                        </a>
                                    </div>
                                </div>
                                <div class="cmi-richtext">
                                    {!! $p['description'] !!}
                                </div>
                                @if($isAppraisalSrv)
                                    <div style="margin-top:18px;padding:18px 20px;border-radius:14px;background:linear-gradient(135deg,#0f172a 0%,#3b0764 55%,#14532d 100%);color:#ffffff;border:1px solid #d8b4fe;box-shadow:0 10px 26px rgba(15,23,42,.16);">
                                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                                            <div>
                                                <span style="display:inline-block;padding:3px 10px;border-radius:999px;background:rgba(253,224,71,.18);border:1px solid rgba(253,224,71,.45);color:#fde047;font-size:11px;font-weight:800;margin-bottom:5px;">
                                                    <i class="fa fa-certificate"></i> CANAL OFICIAL DE AVALÚOS CERTIFICADOS R.A.A.
                                                </span>
                                                <h3 style="margin:0 !important;padding:0 !important;border:none !important;color:#ffffff !important;font-size:18px !important;font-weight:900 !important;">
                                                    Avaluador Fernando Pérez · Perito Certificado R.A.A.
                                                </h3>
                                            </div>
                                            <a href="{{ \App\Support\AppraisalContact::WEBSITE_URL }}" target="_blank" rel="noopener noreferrer"
                                                style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:9px;background:#fde047;color:#0f172a !important;font-size:12.5px;font-weight:800;text-decoration:none;">
                                                <i class="fa fa-globe"></i> Visitar www.avaluadorfernandoperez.com
                                            </a>
                                        </div>
                                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;">
                                            <a href="{{ $srvWaHref }}" target="_blank" rel="noopener noreferrer"
                                                style="display:flex;align-items:center;gap:10px;padding:10px 13px;border-radius:10px;background:rgba(37,211,102,.18);border:1px solid rgba(74,222,128,.45);color:#ffffff !important;text-decoration:none;">
                                                <i class="fa fa-whatsapp" style="font-size:22px;color:#4ade80;"></i>
                                                <div><small style="display:block;color:#bbf7d0;font-size:10.5px;font-weight:700;">WHATSAPP DIRECTO AVALÚOS</small><strong style="font-size:14px;">+57 310 867 7862</strong></div>
                                            </a>
                                            <a href="mailto:{{ \App\Support\AppraisalContact::EMAIL }}"
                                                style="display:flex;align-items:center;gap:10px;padding:10px 13px;border-radius:10px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.22);color:#ffffff !important;text-decoration:none;">
                                                <i class="fa fa-envelope-o" style="font-size:19px;color:#fde047;"></i>
                                                <div style="min-width:0;"><small style="display:block;color:#e2e8f0;font-size:10.5px;font-weight:700;">CORREO OFICIAL AVALÚOS</small><strong style="font-size:12.5px;word-break:break-all;">avaluadorfernandoperez@gmail.com</strong></div>
                                            </a>
                                            <a href="{{ \App\Support\AppraisalContact::WEBSITE_URL }}" target="_blank" rel="noopener noreferrer"
                                                style="display:flex;align-items:center;gap:10px;padding:10px 13px;border-radius:10px;background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.22);color:#ffffff !important;text-decoration:none;">
                                                <i class="fa fa-external-link" style="font-size:18px;color:#93c5fd;"></i>
                                                <div style="min-width:0;"><small style="display:block;color:#e2e8f0;font-size:10.5px;font-weight:700;">SITIO WEB ESPECIALIZADO</small><strong style="font-size:12.5px;word-break:break-all;">www.avaluadorfernandoperez.com</strong></div>
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                @if(!empty($p['target_audience']))
                                    <div style="margin-top:16px;padding:12px 15px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:11px;font-size:13.2px;color:#14532d;">
                                        <strong><i class="fa fa-users"></i> Ideal para:</strong> {{ $p['target_audience'] }}
                                    </div>
                                @endif
                            </article>

                            {{-- MARCO LEGAL COLOMBIANO ACTUALIZADO --}}
                            @if(!empty($laws))
                                <section class="cmi-legal-box" id="marco-legal">
                                    <div class="cmi-legal-head">
                                        <h3><i class="fa fa-gavel"></i> Marco Legal Colombiano Aplicable</h3>
                                        <span class="cmi-legal-rev"><i class="fa fa-check-circle"></i> Actualizado Colombia · {{ $p['legal_updated_at'] }}</span>
                                    </div>
                                    <div class="cmi-legal-body">
                                        @foreach($laws as $law)
                                            <div class="cmi-law-card">
                                                <span class="cmi-law-statute"><i class="fa fa-book"></i> {{ $law['law'] ?? 'Normatividad Vigente' }}</span>
                                                <h4>{{ $law['title'] ?? '' }}</h4>
                                                <p>{{ $law['summary'] ?? '' }}</p>
                                            </div>
                                        @endforeach
                                        <div class="cmi-legal-note">
                                            <i class="fa fa-info-circle"></i> <strong>Nota jurídica:</strong> La ejecución de este servicio se ajusta a la normatividad colombiana vigente y a las particularidades documentales de cada caso, garantizando protección patrimonial y tratamiento seguro de datos personales (Ley 1581 de 2012).
                                        </div>
                                    </div>
                                </section>
                            @endif

                            {{-- ENTREGABLES Y REQUISITOS --}}
                            @if(!empty($deliverables) || !empty($requirements))
                                <div class="cmi-two-col-cards">
                                    @if(!empty($deliverables))
                                        <section class="cmi-check-card">
                                            <h3 style="color:#14532d !important;"><i class="fa fa-check-circle" style="color:#16a34a;"></i> ¿Qué Entregamos?</h3>
                                            <ul class="cmi-check-list">
                                                @foreach($deliverables as $item)
                                                    <li><i class="fa fa-check" style="color:#16a34a;"></i> <span>{{ $item }}</span></li>
                                                @endforeach
                                            </ul>
                                        </section>
                                    @endif
                                    @if(!empty($requirements))
                                        <section class="cmi-check-card">
                                            <h3 style="color:#1e3a8a !important;"><i class="fa fa-folder-open" style="color:#2563eb;"></i> Requisitos y Documentos</h3>
                                            <ul class="cmi-check-list">
                                                @foreach($requirements as $req)
                                                    <li><i class="fa fa-file-text-o" style="color:#2563eb;"></i> <span>{{ $req }}</span></li>
                                                @endforeach
                                            </ul>
                                        </section>
                                    @endif
                                </div>
                            @endif

                            {{-- PASO A PASO DEL PROCESO --}}
                            @if(!empty($steps))
                                <section class="cmi-surface">
                                    <div class="cmi-surface-head">
                                        <h3><i class="fa fa-tasks"></i> ¿Cómo Trabajamos Paso a Paso?</h3>
                                    </div>
                                    <div class="cmi-steps-grid">
                                        @foreach($steps as $st)
                                            <div class="cmi-step-card">
                                                <span class="cmi-step-num">{{ $st['step'] ?? $loop->iteration }}</span>
                                                <strong>{{ $st['title'] ?? '' }}</strong>
                                                <p>{{ $st['detail'] ?? '' }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </section>
                            @endif

                            {{-- PREGUNTAS FRECUENTES JURÍDICAS Y TÉCNICAS --}}
                            @if(!empty($faqs))
                                <section class="cmi-surface">
                                    <div class="cmi-surface-head">
                                        <h3><i class="fa fa-question-circle"></i> Preguntas Frecuentes sobre {{ $servicio->name }}</h3>
                                    </div>
                                    @foreach($faqs as $fq)
                                        <details class="cmi-faq-item" {{ $loop->first ? 'open' : '' }}>
                                            <summary>{{ $fq['q'] ?? '' }}</summary>
                                            <div class="cmi-faq-answer">{{ $fq['a'] ?? '' }}</div>
                                        </details>
                                    @endforeach
                                </section>
                            @endif

                            {{-- Formulario de Solicitud Blindado --}}
                            <section class="cmi-surface" id="solicitar-servicio">
                                <div class="cmi-surface-head">
                                    <h3><i class="fa fa-envelope-o"></i> {{ $p['cta_text'] ?: ('Solicitar Servicio: ' . $servicio->name) }}</h3>
                                </div>
                                <form id="form-contact-service" action="{{ route('frontoffice.detalle-de-servicio.store_service', $servicio) }}" method="POST" class="cmi-form-modern clearfix">
                                    @csrf
                                    @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'service'])
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">Tu Nombre Completo <em style="color:#dc2626;">*</em></label>
                                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Ej: Carlos Rodríguez" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="phone">Tu Celular / WhatsApp <em style="color:#dc2626;">*</em></label>
                                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Ej: 3203052255" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="email">Correo Electrónico <em style="color:#dc2626;">*</em></label>
                                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="message">Cuéntanos tu caso o necesidad <em style="color:#dc2626;">*</em></label>
                                        <textarea class="form-control" id="message" rows="5" name="message" placeholder="Describe tu inmueble, ciudad y lo que necesitas respecto a {{ $servicio->name }}..." required>{{ old('message') }}</textarea>
                                    </div>

                                    @include('theme.frontoffice.layouts.includes.appointment-scheduler-fields', [
                                        'formId' => 'form-contact-service',
                                        'submitBtnId' => 'submitButton',
                                        'fixedServiceId' => $servicio->id,
                                        'defaultLocation' => $isAppraisalSrv ? 'otro_lugar' : 'oficina',
                                        'sectionTitle' => $isAppraisalSrv ? 'Agendar Inspección de Avalúo o Cita (Opcional)' : 'Agendar Cita para este Servicio (Opcional)',
                                        'sectionSubtitle' => 'En nuestra oficina, en el inmueble/otro lugar o virtual — sin cruces en agenda y con Google Calendar.',
                                    ])

                                    <div class="form-group form-check">
                                        <label class="form-check-label" for="accepted" style="font-weight:normal;cursor:pointer;">
                                            <input type="checkbox" class="form-check-input" id="accepted" name="accepted" required>
                                            <em style="color:#dc2626;">*</em>
                                            <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" style="font-weight:700;color:#1b5e20;">
                                                Autorizo el tratamiento de mis datos personales conforme a la Ley 1581 de 2012 (PDF)
                                            </a>
                                        </label>
                                    </div>
                                    <div style="display:flex;justify-content:flex-end;">
                                        <input type="hidden" id="type_form_id" name="type_form_id" value="13"/>
                                        <input type="hidden" id="agency_id" name="agency_id" value="{{ optional($cmi)->id ?? 1 }}"/>
                                        <input type="hidden" id="ceo_id" name="ceo_id" value="1"/>
                                        <input type="hidden" id="service_id" name="service_id" value="{{ $servicio->id }}"/>
                                        <input type="hidden" id="address_ip" name="address_ip" value="{{ Request::ip() }}"/>
                                        <input type="hidden" id="subject" name="subject" value="{{ $servicio->name }}"/>
                                        <button type="submit" class="g-recaptcha cmi-btn-emerald" id="submitButton"
                                            data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback="onSubmit" data-action="submit"
                                            style="padding:12px 24px;font-size:14px;">
                                            <i class="fa fa-paper-plane"></i> {{ $p['cta_text'] ?: 'Solicitar Servicio' }}
                                        </button>
                                    </div>
                                </form>
                            </section>

                            {{-- Banner AdSense no intrusivo antes de comentarios --}}
                            @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'in-article', 'margin' => '0 0 22px'])

                            {{-- Comentarios Facebook --}}
                            <section class="cmi-surface">
                                <div class="cmi-surface-head">
                                    <h3><i class="fa fa-comments-o"></i> Comentar Servicio</h3>
                                </div>
                                <div class="fb-comments" data-href="{{ url('detalle-de-servicio', $servicio) }}" data-width="100%" data-numposts="5"></div>
                            </section>
                        </div>

                        <aside>
                            <div class="cmi-side-wa">
                                <div style="width:46px;height:46px;border-radius:50%;background:#25d366;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:22px;">
                                    <i class="fa fa-whatsapp"></i>
                                </div>
                                <h4>{{ $isAppraisalSrv ? 'Avaluador Fernando Pérez R.A.A.' : 'Atención Especializada' }}</h4>
                                <p>¿Prefieres cotizar ahora mismo <strong>{{ $servicio->name }}</strong> {{ $isAppraisalSrv ? 'directamente con nuestro Perito Avaluador' : 'con nuestro equipo' }}?</p>
                                <a href="{{ $srvWaHref }}" target="_blank" rel="noopener noreferrer">
                                    <i class="fa fa-whatsapp"></i> {{ $srvChannels['whatsapp_display'] }}
                                </a>
                                @if($isAppraisalSrv)
                                    <div style="margin-top:10px;font-size:12px;color:#e2e8f0;line-height:1.55;">
                                        <div><i class="fa fa-envelope-o" style="color:#fde047;"></i> <a href="mailto:{{ \App\Support\AppraisalContact::EMAIL }}" style="background:none;padding:0;color:#fef08a !important;font-weight:700;">{{ \App\Support\AppraisalContact::EMAIL }}</a></div>
                                        <div><i class="fa fa-globe" style="color:#86efac;"></i> <a href="{{ \App\Support\AppraisalContact::WEBSITE_URL }}" target="_blank" rel="noopener noreferrer" style="background:none;padding:0;color:#bbf7d0 !important;font-weight:700;">{{ \App\Support\AppraisalContact::WEBSITE_DISPLAY }}</a></div>
                                    </div>
                                @endif
                            </div>

                            <div class="cmi-side-box">
                                <h3><i class="fa fa-compass"></i> Accesos Rápidos</h3>
                                <div style="display:flex;flex-direction:column;gap:9px;">
                                    <a href="#marco-legal" class="cmi-btn-wa-soft" style="border-color:#bbf7d0;color:#14532d !important;background:#f0fdf4;justify-content:space-between;">
                                        <span><i class="fa fa-gavel" style="color:#1b5e20;"></i> Ver Marco Legal ({{ count($laws) }} normas)</span>
                                        <i class="fa fa-angle-down"></i>
                                    </a>
                                    <a href="{{ route('frontoffice.catalogo.servicio', $servicio->slug ?: $servicio->id) }}#page/1" target="_blank" rel="noopener" class="cmi-btn-wa-soft" style="border-color:#fde047;color:#854d0e !important;background:#fefce8;justify-content:space-between;">
                                        <span><i class="fa fa-book" style="color:#ca8a04;"></i> Brochure 3D de este Servicio</span>
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                    <a href="{{ route('frontoffice.catalogo.servicios') }}#page/1" target="_blank" rel="noopener" class="cmi-btn-wa-soft" style="border-color:#cbd5e1;color:#0f172a !important;background:#f8fafc;justify-content:space-between;">
                                        <span><i class="fa fa-book" style="color:#1b5e20;"></i> Catálogo 3D Completo</span>
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                    <a href="{{ route('frontoffice.servicios.index') }}" class="cmi-btn-wa-soft" style="border-color:#cbd5e1;color:#0f172a !important;background:#f8fafc;justify-content:space-between;">
                                        <span><i class="fa fa-briefcase" style="color:#1b5e20;"></i> Todos los Servicios</span>
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                    <a href="https://g.page/r/CVA-AcfBy6w3EB0/review" target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft" style="border-color:#fde047;color:#854d0e !important;background:#fefce8;justify-content:space-between;">
                                        <span><i class="fa fa-star" style="color:#eab308;"></i> Califícanos en Google</span>
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                </div>
                            </div>

                            @if(isset($relatedServices) && $relatedServices->isNotEmpty())
                                <div class="cmi-side-box">
                                    <h3><i class="fa fa-th-large"></i> Otros Servicios Especializados</h3>
                                    <div class="cmi-mini-list">
                                        @foreach($relatedServices as $rel)
                                            @php $rp = $rel->legalProfile(); @endphp
                                            <a href="{{ url('detalle-de-servicio/' . $rel->slug) }}" class="cmi-mini-item">
                                                <img src="{{ $rel->imageUrl() }}" alt="{{ $rel->name }}" loading="lazy"
                                                    onerror="this.onerror=null;this.src='{{ url('properties/images/main_photo/image_default.png') }}';">
                                                <div style="min-width:0;flex:1;">
                                                    <strong>{{ $rel->name }}</strong>
                                                    <span>{{ $rp['badge'] }}</span>
                                                    <em>Ver detalle →</em>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Espacio publicitario lateral armonizado --}}
                            @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'sidebar', 'margin' => '0 0 20px'])

                            @if(isset($categoriesservices) && count($categoriesservices) > 0)
                                <div class="cmi-side-box">
                                    <h3><i class="fa fa-folder-open-o"></i> Categorías de Servicios</h3>
                                    <div class="cmi-ed-tags" style="margin:0;">
                                        @foreach ($categoriesservices as $categoriesservice)
                                            <span class="cmi-ed-tag" style="padding:5px 11px;font-size:12px;">{{ $categoriesservice->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </aside>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Lightbox para ver fotografía editorial en tamaño completo --}}
    <div class="cmi-lightbox" id="cmiServiceLightbox">
        <button type="button" class="cmi-lightbox-close" id="cmiServiceLightboxClose" aria-label="Cerrar">&times;</button>
        <div class="cmi-lightbox-inner">
            <img src="{{ $srvImg }}" alt="{{ $servicio->name }}">
            <div class="cmi-lightbox-caption">{{ $servicio->name }} — {{ $p['badge'] }}</div>
        </div>
    </div>

    @include('theme.frontoffice.layouts.includes.page-footer')
</div>
@include('theme.frontoffice.layouts.includes.foot')
<script src="https://www.google.com/recaptcha/api.js"></script>
<script type="text/javascript">
    function onSubmit(token) {
        var form = document.getElementById("form-contact-service");
        if (!form) return;
        if (typeof window.cmiPubScheduleCanSubmit === 'function' && !window.cmiPubScheduleCanSubmit()) {
            return;
        }
        if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
            return;
        }
        if (typeof window.cmiPubScheduleOpenGcal === 'function') {
            window.cmiPubScheduleOpenGcal();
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
        form.submit();
    }
    function display() { window.print(); }
    document.addEventListener('DOMContentLoaded', function () {
        var trg = document.getElementById('cmiServiceLightboxTrigger');
        var box = document.getElementById('cmiServiceLightbox');
        var cls = document.getElementById('cmiServiceLightboxClose');
        if (trg && box) {
            trg.addEventListener('click', function () { box.classList.add('open'); });
            box.addEventListener('click', function (e) { if (e.target === box) box.classList.remove('open'); });
            if (cls) cls.addEventListener('click', function () { box.classList.remove('open'); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') box.classList.remove('open'); });
        }
    });
</script>
</body>
</html>
