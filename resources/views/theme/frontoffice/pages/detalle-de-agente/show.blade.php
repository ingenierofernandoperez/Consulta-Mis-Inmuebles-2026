@php
    $agentObj = ($agente instanceof \App\Models\User) ? $agente : optional($inmueble ?? null)->agent;
    if ($agentObj instanceof \App\Models\User) {
        try { $agentObj->loadMissing('positions'); } catch (\Throwable $e) {}
    }
    $agentPositionNames = ($agentObj instanceof \App\Models\User && $agentObj->positions)
        ? $agentObj->positions->pluck('name')->filter()->values()->all()
        : [];
    $agentPrimaryPosition = !empty($agentPositionNames) ? $agentPositionNames[0] : 'Agente Inmobiliario';
    $agentFullname = optional($agentObj)->fullname ?: trim((optional($agentObj)->name ?? '') . ' ' . (optional($agentObj)->last_name ?? '')) ?: 'Agente Inmobiliario';
    $agentSlug = optional($agentObj)->slug ?: (optional($agentObj)->id ?? '');
    $agentPhoto = optional($agentObj)->photo ?? '';
    $agentPhotoRel = !empty($agentPhoto) ? ('images/users/photos/' . $agentPhoto) : null;
    $agentPhotoUrl = $agentPhotoRel
        ? asset($agentPhotoRel)
        : asset('properties/images/main_photo/image_default.png');
    $agentOgUrl = ($agentPhotoRel && is_file(public_path($agentPhotoRel)))
        ? preg_replace('/^http:\/\//i', 'https://', url($agentPhotoRel))
        : 'https://consultamisinmuebles.com/images/seo/og-agentes.jpg';
    $agentPhone = optional($agentObj)->phone ?? '';
    $agentPhoneTwo = optional($agentObj)->phone_two ?: ($agentPhone ?: '3157274378');
    $agentEmail = optional($agentObj)->email_two ?: (optional($agentObj)->email ?? 'contacto@consultamisinmuebles.com');
    $agentCode = optional($agentObj)->code ?? '';
    $agentDescription = optional($agentObj)->description ?? '';
    $agentBarcode = optional($agentObj)->barcode ?? '';
    $agentUrl = url('detalle-de-agente', $agentSlug);
    $isFernando = (mb_strtolower((string) $agentSlug, 'UTF-8') === 'fernando-a-perez-a');

    $metaDesc = $isFernando
        ? 'Técnico Laboral por Competencias en Avalúos, Diplomado en Gestión de Agencia Inmobiliaria, Diplomado en Derecho Inmobiliario, Diplomado en Avalúos Urbanos y Rurales, Administración de Propiedad Horizontal - Consulta Mis Inmuebles.'
        : ($agentDescription
            ? \Illuminate\Support\Str::limit(strip_tags($agentDescription), 260)
            : ('Perfil profesional del agente inmobiliario ' . $agentFullname . ' en ' . config('app.name') . '. Consulta sus inmuebles disponibles y agenda tu visita.'));

    // Línea oficial de WhatsApp (+57 3203052255) conservando el nombre y enlace del agente en el mensaje
    $waDirectUrl = 'https://wa.me/573203052255?text=' . rawurlencode("Hola {$agentFullname}, vi tu perfil de agente en Consulta Mis Inmuebles ({$agentUrl}) y deseo asesoría inmobiliaria.");

    $qrAgentSVGClean = '';
    try {
        $qrSvgRaw = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(135)->margin(1)->generate($agentUrl);
        $qrAgentSVGClean = preg_replace('/<\?xml.*?\?>\s*/', '', $qrSvgRaw);
    } catch (\Throwable $e) {
        $qrAgentSVGClean = '';
    }

    $agentProperties = $inmuebles ?? collect();
    $defaultPropertyImg = asset('properties/images/main_photo/image_default.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Agente Inmobiliario {{ $agentFullname . ' - ' . config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDesc }}"/>
    <meta name="keywords" content="Agente Inmobiliario, {{ $agentFullname }}, asesor propiedad raíz Ibagué, inmuebles en venta Tolima, inmuebles en arriendo Ibagué, {{ config('app.name') }}"/>
    <meta name="subject" content="{{ $agentFullname . ' - ' . config('app.name') }}"/>
    <meta name="site_title" content="{{ $agentFullname . ' - ' . config('app.name') }}"/>
    <meta property="og:image" content="{{ $agentOgUrl }}"/>
    <meta property="og:image:secure_url" content="{{ $agentOgUrl }}"/>
    <meta property="og:image:alt" content="Agente Inmobiliario {{ $agentFullname }} — Consulta Mis Inmuebles"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_CO"/>
    <meta property="og:type" content="profile"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="Agente Inmobiliario {{ $agentFullname . ' - ' . config('app.name') }}"/>
    <meta property="og:description" content="{{ $metaDesc }}"/>
    <meta property="og:url" content="{{ preg_replace('/^http:\/\//i', 'https://', $agentUrl) }}"/>
    <meta property="og:image:width" content="1200"/>
    <meta property="og:image:height" content="630"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:site" content="@InmueblesCMI"/>
    <meta name="twitter:title" content="Agente Inmobiliario {{ $agentFullname . ' - ' . config('app.name') }}"/>
    <meta name="twitter:description" content="{{ $metaDesc }}"/>
    <meta name="twitter:image" content="{{ $agentOgUrl }}"/>
    <meta name="twitter:image:alt" content="Agente Inmobiliario {{ $agentFullname }}"/>
    <meta property="article:author" content="{{ $agentFullname }}"/>
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles"/>
    @if(optional($agentObj)->created_at)
        <meta property="article:published_time" content="{{ $agentObj->created_at }}"/>
    @endif
    @if(optional($agentObj)->updated_at)
        <meta property="article:modified_time" content="{{ $agentObj->updated_at }}"/>
    @endif
    <meta name="author" content="Consulta Mis Inmuebles S.A.S."/>
    <meta name="creator" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com"/>
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="theme-color" content="#6EB04F"/>
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
    <link rel="canonical" href="{{ preg_replace('/^http:\/\//i', 'https://', $agentUrl) }}"/>
    <meta name="google-adsense-account" content="ca-pub-2525109382075091"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/>
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com"/>
    <link rel="dns-prefetch" href="//www.googletagmanager.com"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091" crossorigin="anonymous"></script>
    @php
        $agentCanonical = preg_replace('/^http:\/\//i', 'https://', $agentUrl);
        $agentSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Person',
                    'name' => (string) $agentFullname,
                    'jobTitle' => (string) $agentPrimaryPosition,
                    'description' => (string) $metaDesc,
                    'image' => $agentPhotoUrl,
                    'url' => $agentCanonical,
                    'worksFor' => [
                        '@type' => 'RealEstateAgent',
                        'name' => 'Consulta Mis Inmuebles S.A.S.',
                        'url' => 'https://consultamisinmuebles.com/',
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => 'https://consultamisinmuebles.com/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Agente Inmobiliario', 'item' => $agentCanonical],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($agentSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @include('theme.frontoffice.layouts.includes.head')
    <style>
        .cmi-agent-page { color: #1e293b; font-size: 14px; line-height: 1.6; }
        .cmi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 14px rgba(15, 23, 42, 0.05);
        }
        .cmi-agent-hero {
            border-top: 4px solid #6EB04F;
            display: grid;
            grid-template-columns: 160px 1fr 165px;
            gap: 22px;
            align-items: start;
        }
        @media (max-width: 767px) {
            .cmi-agent-hero { grid-template-columns: 1fr; text-align: center; }
        }
        .cmi-agent-photo {
            width: 155px;
            height: 155px;
            object-fit: cover;
            border-radius: 14px;
            border: 3px solid #6EB04F;
            box-shadow: 0 6px 16px rgba(27, 94, 32, 0.14);
            margin: 0 auto;
            display: block;
        }
        .cmi-agent-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #bbf7d0;
            padding: 3px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .cmi-agent-name {
            margin: 0 0 8px;
            font-size: 25px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }
        .cmi-agent-quote {
            font-style: italic;
            color: #475569;
            background: #f8fafc;
            border-left: 3px solid #6EB04F;
            padding: 8px 12px;
            border-radius: 0 8px 8px 0;
            margin: 0 0 14px;
            font-size: 13.5px;
            text-align: left;
        }
        .cmi-kv-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 7px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
        }
        .cmi-kv-row dt { font-weight: 600; color: #64748b; margin: 0; }
        .cmi-kv-row dd { font-weight: 700; color: #0f172a; margin: 0; text-align: right; }
        .cmi-act-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b !important;
        }
        .cmi-act-btn:hover { background: #f1f5f9; }
        .cmi-act-btn-wa {
            background: #25D366;
            border-color: #20ba5a;
            color: #ffffff !important;
        }
        .cmi-act-btn-wa:hover { background: #1ebe5d; color: #ffffff !important; }
        .cmi-section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0 0 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f1f5f9;
            font-size: 18px;
            font-weight: 800;
            color: #1b5e20;
        }
        .cmi-prop-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            background: #ffffff;
            margin-bottom: 20px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-prop-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.1);
        }
        .cmi-prop-card a { text-decoration: none !important; color: inherit; display: block; }
        .cmi-prop-img-wrap {
            position: relative;
            height: 195px;
            background: #0f172a;
            overflow: hidden;
        }
        .cmi-prop-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .cmi-prop-status {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(15, 23, 42, 0.84);
            color: #ffffff;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .cmi-prop-price {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(27, 94, 32, 0.94);
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 13.5px;
            font-weight: 800;
        }
        .cmi-prop-body { padding: 13px 14px; }
        .cmi-prop-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 5px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 38px;
        }
        .cmi-prop-loc {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cmi-prop-specs {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #f1f5f9;
            padding-top: 8px;
            font-size: 12px;
            color: #334155;
            font-weight: 600;
        }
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
        .cmi-submit-btn {
            background: #1b5e20 !important;
            border-color: #14532d !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            border-radius: 8px !important;
            padding: 10px 16px !important;
            width: 100%;
        }
        .cmi-submit-btn:hover { background: #14532d !important; }
        .zoom {
            transition: all 0.35s ease-in-out;
            cursor: zoom-in;
        }
        .zoom:hover {
            transform: scale(5.0);
            position: relative;
            z-index: 100;
        }
        .breadcrumb > li > a { color: #1b5e20 !important; font-weight: 600; }
    </style>
</head>
<body class="page-sub-page page-agent-detail" id="page-top">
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

    <div id="page-content" class="cmi-agent-page">
        <div class="container">
            <ol class="breadcrumb" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 15px;margin-bottom:18px;">
                <li><a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a></li>
                <li><a href="{{ url('/inmuebles') }}">Inmuebles</a></li>
                <li class="active">Agente: {{ $agentFullname }}</li>
            </ol>
        </div>

        <div class="container">
            <div class="row">
                {{-- ==================== COLUMNA PRINCIPAL (9 COLS) ==================== --}}
                <div class="col-md-9 col-sm-12">
                    <section id="agent-detail">

                        {{-- PERFIL DEL AGENTE ESPECIFICADO --}}
                        <div class="cmi-card cmi-agent-hero">
                            <div>
                                <img src="{{ $agentPhotoUrl }}"
                                    onerror="this.onerror=null;this.src='{{ $defaultPropertyImg }}';"
                                    alt="{{ $agentFullname }} - {{ config('app.name') }}"
                                    class="cmi-agent-photo">
                                @if(!empty($agentCode))
                                    <div style="text-align:center;margin-top:10px;">
                                        <span class="cmi-agent-badge"><i class="fa fa-id-badge"></i> Cód. {{ $agentCode }}</span>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:6px;">
                                    <span class="cmi-agent-badge" style="margin-bottom:0;"><i class="fa fa-briefcase"></i> {{ $agentPrimaryPosition }}</span>
                                    @foreach(array_slice($agentPositionNames, 1, 2) as $extraPos)
                                        <span class="cmi-agent-badge" style="margin-bottom:0;background:#f0f9ff;color:#0369a1;border-color:#bae6fd;"><i class="fa fa-check-circle"></i> {{ $extraPos }}</span>
                                    @endforeach
                                </div>
                                <h1 class="cmi-agent-name">{{ $agentFullname }}</h1>

                                @if(!empty($agentDescription))
                                    <p class="cmi-agent-quote">"{{ $agentDescription }}"</p>
                                @endif

                                <dl style="margin:0 0 14px;">
                                    <div class="cmi-kv-row">
                                        <dt><i class="fa fa-phone" style="color:#6EB04F;"></i> Celular</dt>
                                        <dd><a href="tel:{{ preg_replace('/\D+/', '', (string) $agentPhoneTwo) }}" style="color:#0f172a;">{{ $agentPhoneTwo }}</a></dd>
                                    </div>
                                    <div class="cmi-kv-row">
                                        <dt><i class="fa fa-envelope" style="color:#6EB04F;"></i> Correo</dt>
                                        <dd><a href="mailto:{{ $agentEmail }}" style="color:#1b5e20;">{{ $agentEmail }}</a></dd>
                                    </div>
                                    <div class="cmi-kv-row">
                                        <dt><i class="fa fa-building" style="color:#6EB04F;"></i> Inmuebles activos</dt>
                                        <dd>{{ $agentProperties->count() }}</dd>
                                    </div>
                                </dl>

                                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:12px;">
                                    <a href="{{ $waDirectUrl }}" target="_blank" rel="noopener" class="cmi-act-btn cmi-act-btn-wa">
                                        <i class="fa fa-whatsapp"></i> Escribir por WhatsApp
                                    </a>
                                    <a href="https://facebook.com/consultamisinmuebles" target="_blank" rel="noopener" class="cmi-act-btn" title="Facebook"><i class="fa fa-facebook"></i></a>
                                    <a href="https://instagram.com/consultamisinmuebles" target="_blank" rel="noopener" class="cmi-act-btn" title="Instagram"><i class="fa fa-instagram"></i></a>
                                    <a href="https://www.youtube.com/@consultamisinmuebles" target="_blank" rel="noopener" class="cmi-act-btn" title="YouTube"><i class="fa fa-youtube-play"></i></a>
                                    <a href="https://tiktok.com/@consultamisinmuebles" target="_blank" rel="noopener" class="cmi-act-btn" title="TikTok">@consultamisinmuebles</a>
                                </div>

                                @php
                                    $agentBarcodeData = \App\Support\BarcodeService::resolveForUser($agentObj instanceof \App\Models\User ? $agentObj : null);
                                @endphp
                                @if(!empty($agentBarcodeData['src']))
                                    <div style="margin-top:10px;display:inline-block;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:6px 10px;">
                                        <img src="{{ $agentBarcodeData['src'] }}" style="max-width:250px;height:auto;display:block;" alt="Código de barras {{ $agentFullname }} ({{ $agentBarcodeData['code'] }})">
                                    </div>
                                @endif
                            </div>

                            <div style="text-align:center;">
                                @if($qrAgentSVGClean !== '')
                                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px;display:inline-block;margin-bottom:12px;" title="QR {{ $agentFullname }}">
                                        <div style="font-size:11.5px;font-weight:700;color:#1b5e20;margin-bottom:6px;"><i class="fa fa-qrcode"></i> QR del Agente</div>
                                        {!! $qrAgentSVGClean !!}
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ url('/contactanos') }}" class="agency-logo">
                                        <img alt="Consulta Mis Inmuebles" src="{{ url('/images/agencies/long_logo/901575056-8.png') }}" style="max-width:145px;height:auto;">
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- FORMACIÓN ACADÉMICA EXCLUSIVA PARA FERNANDO PÉREZ --}}
                        @if ($isFernando)
                            <div class="cmi-card" id="about-us">
                                <h2 class="cmi-section-title">
                                    <span><i class="fa fa-graduation-cap" style="color:#6EB04F;margin-right:6px;"></i> Mi Formación Académica y Certificaciones</span>
                                </h2>
                                <div class="table-responsive">
                                    <table class="table table-striped" style="width:100%;vertical-align:middle;text-align:center;">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;width:4%;">#</th>
                                                <th style="text-align:left;width:46%;">Estudio</th>
                                                <th style="text-align:center;width:12%;">Diploma</th>
                                                <th style="text-align:center;width:24%;">Entidad</th>
                                                <th style="text-align:center;width:14%;">Fecha</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $certificates = [
                                                    ['Técnico Laboral por Competencias en Avalúos', 'certificates/tecnico-laboral-por-competencias-en-avaluos.jpg', 'Corporación Tecnológica Empresarial', '29-07-2023'],
                                                    ['Diplomado en Gestión de Agencia Inmobiliaria', 'certificates/gestion-de-agencia-inmobiliaria.jpg', 'U Edutin Academyc', '08-04-2022'],
                                                    ['Diplomado en Derecho Inmobiliario', 'certificates/derecho-inmobiliario.jpg', 'Corporación Tecnológica Empresarial', '29-07-2023'],
                                                    ['Diplomado en Avalúos Urbanos', 'certificates/avaluos-urbanos.jpg', 'Corporación Tecnológica Empresarial', '29-07-2023'],
                                                    ['Diplomado en Avalúos Rurales', 'certificates/avaluos-rurales.jpg', 'Corporación Tecnológica Empresarial', '29-07-2023'],
                                                    ['Diplomado en Avalúos de Edificaciones de Conservación Arqueológicas, Monumentos Históricos y Obras de Arte', 'certificates/avaluos-edificaciones-arqueologicas.jpg', 'Corporación Tecnológica Empresarial', '29-07-2023'],
                                                    ['Diplomado en Interventorías de Obras y Proyectos Civiles', 'certificates/interventoria-de-obras-y-proyectos-civiles.jpg', 'Corporación Tecnológica Empresarial', '29-07-2023'],
                                                    ['Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia', 'certificates/alquiler-de-inmuebles-turisticos-y-de-larga-distancia.jpg', 'Udemy', '29-12-2021'],
                                                    ['Seminario en Propiedades Horizontales', 'certificates/propiedades-horizontales.jpg', 'Academia Contabilidad desde Cero', '12-08-2023'],
                                                    ['40 Congreso Nacional de Avalúos y Propiedad Horizontal', 'certificates/40 Congreso Nacional de Avaluos y Propiedad Horizontal.jpg', 'La Lonja de Colombia', '09-09-2023'],
                                                    ['Certificado de Arrendamiento - Seguros Mundial', 'certificates/certificado-de-arrendamiento-seguros-mundial.jpg', 'Seguros Mundial', '25-09-2023'],
                                                    ['Certificado de Asistencia - 3er Congreso Legal Inmobiliario', 'certificates/certificado-de-asistencia-del-3er-congreso-legal-inmobiliario-version-Santa-Marta.jpg', 'Abogada Mafe Ruíz', '20-10-2023'],
                                                    ['Diplomado en Administración de Propiedad Horizontal', 'certificates/diplomado-en-administracion-de-propiedad-horizontal.jpg', 'La Lonja de Colombia', '13-02-2024'],
                                                    ['Certificado de Asistencia - 4to Congreso Legal Inmobiliario', 'certificates/certificado-de-asistencia-del-4er-congreso-legal-inmobiliario-version-Santa-Marta.jpg', 'Alexandra Suárez', '14-11-2024'],
                                                    ['Certificado Autodiagnóstico - Autorregulador Nacional de Avaluadores ANA', 'certificates/certificado-autodiagnostico-era-ana.jpg', 'Alexandra Suárez', '14-11-2024'],
                                                ];
                                            @endphp
                                            @foreach($certificates as $cIdx => $cert)
                                                <tr>
                                                    <td style="vertical-align:middle;font-weight:700;">{{ $cIdx + 1 }}</td>
                                                    <td style="vertical-align:middle;text-align:left;font-weight:700;color:#1b5e20;">{{ $cert[0] }}</td>
                                                    <td style="vertical-align:middle;">
                                                        <img class="thumbnail zoom" src="{{ asset($cert[1]) }}" alt="{{ $cert[0] }}" title="{{ $cert[0] }}" style="height:56px;width:auto;margin:0 auto;" />
                                                    </td>
                                                    <td style="vertical-align:middle;">{{ $cert[2] }}</td>
                                                    <td style="vertical-align:middle;white-space:nowrap;">{{ $cert[3] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        {{-- Banner AdSense horizontal no intrusivo --}}
                        @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '0 0 22px'])

                        {{-- INMUEBLES DISPONIBLES DE ESTE AGENTE --}}
                        <div class="cmi-card" id="agent-properties">
                            <h2 class="cmi-section-title">
                                <span><i class="fa fa-home" style="color:#6EB04F;margin-right:6px;"></i> Inmuebles Disponibles de {{ $agentFullname }}</span>
                                <span class="cmi-agent-badge" style="margin:0;">{{ $agentProperties->count() }} {{ $agentProperties->count() === 1 ? 'inmueble' : 'inmuebles' }}</span>
                            </h2>

                            @if($agentProperties->isNotEmpty())
                                <div class="row">
                                    @foreach ($agentProperties as $property)
                                        @php
                                            $propNb = method_exists($property, 'resolvedNeighborhood') ? $property->resolvedNeighborhood() : $property->neighborhood;
                                            $propLoc = implode(', ', array_filter([
                                                optional($propNb)->neighborhood_name,
                                                optional($property->city)->city_name,
                                                optional($property->state)->state_name,
                                            ]));
                                            $propCur = optional($property->currency)->symbol ?? '$';
                                            $propAreaSym = optional($property->type_area)->symbol ?? 'm²';
                                            $propPrice = method_exists($property, 'formattedPriceSummary')
                                                ? $property->formattedPriceSummary('auto', $propCur)
                                                : (((float) $property->rental_price > 0) ? ($propCur . $property->money_rental_price() . '/mes') : (((float) $property->sale_price > 0) ? ($propCur . $property->money_sale_price()) : 'Consultar'));
                                            $propImg = !empty($property->main_photo)
                                                ? url('properties/photos/' . $property->code . '/main/' . $property->main_photo)
                                                : $defaultPropertyImg;
                                            $propTag = trim((optional($property->status)->name ?? '') . ' ' . (optional($property->category)->name ?? ''));
                                        @endphp
                                        <div class="col-md-4 col-sm-6">
                                            <div class="cmi-prop-card">
                                                <a href="{{ url('detalle-de-inmueble', $property) }}">
                                                    <div class="cmi-prop-img-wrap">
                                                        <img src="{{ $propImg }}"
                                                            onerror="this.onerror=null;this.src='{{ $defaultPropertyImg }}';"
                                                            alt="{{ $property->title . ' - ' . config('app.name') }}" />
                                                        @if($propTag)
                                                            <span class="cmi-prop-status">{{ $propTag }}</span>
                                                        @endif
                                                        <span class="cmi-prop-price">{{ $propPrice }}</span>
                                                    </div>
                                                    <div class="cmi-prop-body">
                                                        <h4 class="cmi-prop-title">{{ $property->title }}</h4>
                                                        <div class="cmi-prop-loc">
                                                            <i class="fa fa-map-marker" style="color:#6EB04F;"></i> {{ $propLoc ?: 'Colombia' }}
                                                        </div>
                                                        <div class="cmi-prop-specs">
                                                            <span title="Área Total"><i class="fa fa-expand"></i> {{ $property->total_area ?: '-' }}{{ $propAreaSym }}</span>
                                                            <span title="Habitaciones"><i class="fa fa-bed"></i> {{ $property->bedrooms ?? 0 }}</span>
                                                            <span title="Baños"><i class="fa fa-tint"></i> {{ $property->bathrooms ?? 0 }}</span>
                                                            <span title="Garajes"><i class="fa fa-car"></i> {{ $property->garages ?? 0 }}</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div style="text-align:center;padding:30px 16px;background:#f8fafc;border-radius:10px;border:1px dashed #cbd5e1;">
                                    <i class="fa fa-home" style="font-size:32px;color:#94a3b8;margin-bottom:8px;"></i>
                                    <p style="margin:0 0 12px;color:#475569;font-weight:600;">Este agente aún no tiene inmuebles públicos activos en este momento.</p>
                                    <a href="{{ url('/inmuebles') }}" class="cmi-act-btn cmi-act-btn-wa">Ver todo el portafolio de inmuebles</a>
                                </div>
                            @endif
                        </div>

                    </section>
                </div>

                {{-- ==================== BARRA LATERAL (3 COLS) ==================== --}}
                <div class="col-md-3 col-sm-12">
                    <section id="sidebar">
                        <div class="cmi-sidebar-card" id="edit-search">
                            <h3><i class="fa fa-search"></i> Consulta de Inmuebles</h3>
                            <form role="form" id="form-sidebar" class="form-search" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET">
                                <div class="form-group">
                                    <select id="category_id" name="category_id" class="form-control">
                                        <option value="">Categoría</option>
                                        @foreach ($categories ?? [] as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="status_id" name="status_id" class="form-control">
                                        <option value="">Estado</option>
                                        @foreach ($status ?? [] as $statu)
                                            <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="condition_id" name="condition_id" class="form-control">
                                        <option value="">Condición</option>
                                        @foreach ($conditions ?? [] as $condition)
                                            <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="stratum_id" name="stratum_id" class="form-control">
                                        <option value="">Estrato</option>
                                        @foreach ($stratums ?? [] as $stratum)
                                            <option value="{{ $stratum->id }}">{{ $stratum->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select name="zone_id" class="form-control">
                                        <option value="">Zona</option>
                                        @foreach ($zones ?? [] as $zone)
                                            <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="country_id" name="country_id" class="form-control" data-placeholder="País">
                                        <option value="">País</option>
                                        @foreach ($countries ?? [] as $country)
                                            <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="state_id" name="state_id" class="form-control" data-placeholder="Departamento">
                                        <option value="">Departamento</option>
                                        @foreach ($states ?? [] as $state)
                                            <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="city_id" name="city_id" class="form-control"
                                        data-placeholder-empty="Selecciona un departamento..."
                                        data-placeholder-loaded="Todas las ciudades">
                                        <option value="">Selecciona un departamento...</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn cmi-submit-btn">
                                    <i class="fa fa-search"></i> Consultar Inmueble Ahora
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
</div>

@include('theme.frontoffice.layouts.includes.foot')
<script type="text/javascript">
    $('#form-sidebar').submit(function() {
        $(this).find(':input').filter(function() { return !this.value; }).attr('disabled', 'disabled');
        return true;
    });
    function display() {
        window.print();
    }
</script>
</body>
</html>
