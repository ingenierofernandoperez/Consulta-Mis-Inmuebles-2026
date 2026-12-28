@extends('theme.frontoffice.layouts.template')

@section('title', 'Academia Inmobiliaria: Cursos, Diplomados y Capacitaciones Certificadas | ' . config('app.name'))
@section('meta_description', 'Cursos, diplomados, talleres y webinars certificados en Propiedad Horizontal (Ley 675), Arrendamientos (Ley 820), Avalúos R.A.A. (Ley 1673), Derecho Inmobiliario y Ventas PropTech en Colombia con verificación QR.')
@section('meta_keywords', 'cursos inmobiliarios Colombia, diplomado propiedad horizontal Ley 675, curso arrendamientos Ley 820, capacitacion avaluos RAA, academia inmobiliaria Ibague, cursos certificados QR, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/courses/academia-inmobiliaria-cmi.jpg')
@section('meta_image_alt', 'Academia Inmobiliaria — Cursos y Capacitaciones Certificadas Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    @php
        $courseListItems = [];
        $pos = 1;
        foreach ($courses as $cItem) {
            $courseListItems[] = [
                '@type' => 'ListItem',
                'position' => $pos++,
                'item' => [
                    '@type' => 'Course',
                    'name' => $cItem->title,
                    'description' => strip_tags((string) ($cItem->summary ?: $cItem->subtitle ?: $cItem->title)),
                    'url' => route('frontoffice.cursos.show', $cItem->slug),
                    'provider' => [
                        '@type' => 'Organization',
                        'name' => 'Consulta Mis Inmuebles S.A.S.',
                        'sameAs' => url('/'),
                    ],
                ],
            ];
        }
        $academySchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Academia Inmobiliaria — Cursos y Capacitaciones Consulta Mis Inmuebles S.A.S.',
            'description' => 'Programas de formación continua certificada para el sector inmobiliario colombiano.',
            'url' => route('frontoffice.cursos.index'),
            'numberOfItems' => count($courseListItems),
            'itemListElement' => $courseListItems,
        ];
    @endphp
    <script type="application/ld+json">@json($academySchema)</script>
    <style>
        .cmi-ac-hero {
            position: relative;
            border-radius: 22px;
            overflow: hidden;
            margin-bottom: 26px;
            background: #071e12;
            color: #fff;
            box-shadow: 0 20px 44px rgba(7, 30, 18, 0.24);
        }
        .cmi-ac-hero-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0.28;
            transform: scale(1.02);
        }
        .cmi-ac-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, rgba(7, 31, 18, 0.96) 0%, rgba(16, 62, 34, 0.88) 52%, rgba(7, 31, 18, 0.92) 100%);
        }
        .cmi-ac-hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(290px, 0.78fr);
            gap: 28px;
            align-items: center;
            padding: 36px 34px;
        }
        .cmi-ac-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 13px;
            border-radius: 999px;
            background: rgba(250, 204, 21, 0.16);
            border: 1px solid rgba(250, 204, 21, 0.48);
            color: #fef08a;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 12px;
        }
        .cmi-ac-hero h1 {
            margin: 0 0 12px !important;
            font-size: clamp(25px, 3.2vw, 37px) !important;
            font-weight: 900 !important;
            line-height: 1.18 !important;
            color: #ffffff !important;
        }
        .cmi-ac-hero h1 span {
            color: #86efac;
        }
        .cmi-ac-hero-sub {
            margin: 0 0 18px !important;
            font-size: 15px !important;
            line-height: 1.6 !important;
            color: #e2e8f0 !important;
            max-width: 680px;
        }
        .cmi-ac-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .cmi-ac-stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #f8fafc;
            font-size: 12.2px;
            font-weight: 700;
        }
        .cmi-ac-stat-pill i {
            color: #fde047;
        }
        .cmi-ac-verify-card {
            background: rgba(255, 255, 255, 0.97);
            color: #0f172a;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(134, 239, 172, 0.4);
        }
        .cmi-ac-verify-card h3 {
            margin: 0 0 6px !important;
            font-size: 15.5px !important;
            font-weight: 800 !important;
            color: #14532d !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cmi-ac-verify-card p {
            margin: 0 0 12px !important;
            font-size: 12.6px !important;
            line-height: 1.48 !important;
            color: #475569 !important;
        }
        .cmi-ac-verify-form {
            display: flex;
            gap: 8px;
        }
        .cmi-ac-verify-input {
            flex: 1 1 auto;
            min-width: 0;
            height: 40px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            font-size: 12.8px;
            font-weight: 700;
            color: #0f172a;
            background: #f8fafc;
            text-transform: uppercase;
        }
        .cmi-ac-verify-input:focus {
            outline: none;
            border-color: #1b5e20;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.14);
        }
        .cmi-ac-verify-btn {
            height: 40px;
            padding: 0 15px;
            border: none;
            border-radius: 10px;
            background: #1b5e20;
            color: #ffffff !important;
            font-size: 12.6px;
            font-weight: 800;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.18s ease;
        }
        .cmi-ac-verify-btn:hover {
            background: #14532d;
            color: #ffffff !important;
        }

        /* Barra de filtros */
        .cmi-ac-filters {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .cmi-ac-filter-row {
            display: grid;
            grid-template-columns: minmax(210px, 1.4fr) repeat(3, minmax(150px, 1fr)) auto;
            gap: 12px;
            align-items: end;
        }
        .cmi-ac-field label {
            display: block;
            font-size: 11.4px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #334155;
            margin-bottom: 5px;
        }
        .cmi-ac-input,
        .cmi-ac-select {
            width: 100% !important;
            height: 41px !important;
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 10px !important;
            padding: 0 12px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            outline: none !important;
            box-sizing: border-box;
        }
        select.cmi-ac-select {
            padding: 0 34px 0 12px !important;
            line-height: 38px !important;
        }
        .cmi-ac-input:focus,
        .cmi-ac-select:focus {
            border-color: #1b5e20 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.14) !important;
        }
        .cmi-ac-filter-actions {
            display: flex;
            gap: 8px;
        }
        .cmi-ac-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 41px;
            padding: 0 18px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none !important;
            cursor: pointer;
            transition: transform 0.16s ease, box-shadow 0.18s ease;
        }
        .cmi-ac-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(27, 94, 32, 0.28);
            color: #ffffff !important;
        }
        .cmi-ac-btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 41px;
            padding: 0 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155 !important;
            font-size: 12.8px;
            font-weight: 700;
            text-decoration: none !important;
            cursor: pointer;
        }
        .cmi-ac-btn-ghost:hover {
            border-color: #1b5e20;
            color: #1b5e20 !important;
            background: #f0fdf4;
        }
        .cmi-ac-cat-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }
        .cmi-ac-cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155 !important;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.16s ease;
        }
        .cmi-ac-cat-pill:hover {
            border-color: #1b5e20;
            color: #1b5e20 !important;
            background: #f0fdf4;
        }
        .cmi-ac-cat-pill.is-active {
            background: #1b5e20;
            border-color: #1b5e20;
            color: #ffffff !important;
        }

        /* Grid de cursos */
        .cmi-ac-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 28px;
        }
        .cmi-ac-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .cmi-ac-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.13);
            border-color: #86efac;
        }
        .cmi-ac-media {
            position: relative;
            aspect-ratio: 16 / 9;
            background: #0f291a;
            overflow: hidden;
            display: block;
        }
        .cmi-ac-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }
        .cmi-ac-card:hover .cmi-ac-media img {
            transform: scale(1.06);
        }
        .cmi-ac-media-grad {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(7, 25, 16, 0.55) 0%, rgba(7, 25, 16, 0.08) 48%, rgba(7, 25, 16, 0.78) 100%);
            pointer-events: none;
        }
        .cmi-ac-badges-top {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            flex-wrap: wrap;
        }
        .cmi-ac-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
        }
        .cmi-ac-badge-featured {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
            color: #1c1917;
        }
        .cmi-ac-media-bottom {
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 11px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .cmi-ac-type-tag {
            background: rgba(255, 255, 255, 0.94);
            color: #0f172a;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 10.8px;
            font-weight: 800;
        }
        .cmi-ac-mod-tag {
            background: rgba(15, 23, 42, 0.80);
            color: #f8fafc;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 10.8px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .cmi-ac-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }
        .cmi-ac-cat-label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.2px;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 8px;
            align-self: flex-start;
            margin-bottom: 9px;
        }
        .cmi-ac-title {
            margin: 0 0 8px !important;
            font-size: 16.5px !important;
            font-weight: 800 !important;
            line-height: 1.32 !important;
            color: #0f172a !important;
        }
        .cmi-ac-title a {
            color: #0f172a !important;
            text-decoration: none !important;
        }
        .cmi-ac-title a:hover {
            color: #1b5e20 !important;
        }
        .cmi-ac-summary {
            margin: 0 0 14px !important;
            font-size: 13.1px !important;
            line-height: 1.55 !important;
            color: #475569 !important;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .cmi-ac-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px 10px;
            padding: 10px 12px;
            border-radius: 11px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 14px;
            font-size: 11.8px;
            color: #334155;
        }
        .cmi-ac-meta-grid span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cmi-ac-meta-grid i {
            color: #1b5e20;
            flex-shrink: 0;
        }
        .cmi-ac-instructor {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: #475569;
            margin-bottom: 14px;
        }
        .cmi-ac-instructor-dot {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #dcfce7;
            color: #166534;
            font-weight: 800;
            font-size: 11.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-ac-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .cmi-ac-price-box {
            display: flex;
            flex-direction: column;
        }
        .cmi-ac-price-old {
            font-size: 11.4px;
            color: #94a3b8;
            text-decoration: line-through;
            font-weight: 600;
        }
        .cmi-ac-price-now {
            font-size: 16.5px;
            font-weight: 900;
            color: #14532d;
            line-height: 1.15;
        }
        .cmi-ac-price-free {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: 900;
        }
        .cmi-ac-card-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 10px;
            background: #1b5e20;
            color: #ffffff !important;
            font-size: 12.5px;
            font-weight: 800;
            text-decoration: none !important;
            white-space: nowrap;
            transition: background 0.18s ease, transform 0.16s ease;
        }
        .cmi-ac-card-cta:hover {
            background: #14532d;
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        /* Banner capacitaciones empresariales */
        .cmi-ac-corp-band {
            background: linear-gradient(135deg, #0b2c1a 0%, #164e2e 55%, #1b5e20 100%);
            color: #ffffff;
            border-radius: 20px;
            padding: 28px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            box-shadow: 0 16px 34px rgba(11, 44, 26, 0.22);
            margin-top: 12px;
        }
        .cmi-ac-corp-band h2 {
            margin: 0 0 6px !important;
            font-size: 21px !important;
            font-weight: 900 !important;
            color: #ffffff !important;
        }
        .cmi-ac-corp-band p {
            margin: 0 !important;
            font-size: 13.8px !important;
            color: #dcfce7 !important;
            max-width: 680px;
            line-height: 1.55;
        }
        .cmi-ac-corp-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .cmi-ac-btn-wa {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 11px 18px;
            border-radius: 12px;
            background: #25d366;
            color: #052e16 !important;
            font-size: 13.2px;
            font-weight: 900;
            text-decoration: none !important;
            box-shadow: 0 8px 18px rgba(37, 211, 102, 0.30);
        }
        .cmi-ac-btn-wa:hover {
            background: #22c55e;
            color: #052e16 !important;
        }
        .cmi-ac-btn-outline-light {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 11px 18px;
            border-radius: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            background: rgba(255, 255, 255, 0.10);
            color: #ffffff !important;
            font-size: 13.2px;
            font-weight: 800;
            text-decoration: none !important;
        }
        .cmi-ac-btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.20);
            color: #ffffff !important;
        }

        @media (max-width: 1100px) {
            .cmi-ac-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cmi-ac-filter-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 860px) {
            .cmi-ac-hero-grid { grid-template-columns: 1fr; padding: 26px 20px; }
        }
        @media (max-width: 640px) {
            .cmi-ac-grid { grid-template-columns: 1fr; }
            .cmi-ac-filter-row { grid-template-columns: 1fr; }
            .cmi-ac-verify-form { flex-direction: column; }
            .cmi-ac-corp-band { padding: 22px 18px; }
        }
    </style>
@endsection

@section('content')
@php
    $heroImg = asset('images/courses/academia-inmobiliaria-cmi.jpg');
    $faModality = [
        'presencial' => 'fa-map-marker',
        'virtual_en_vivo' => 'fa-video-camera',
        'hibrido' => 'fa-laptop',
        'grabado_on_demand' => 'fa-play-circle',
    ];
    $faCategory = [
        'inmobiliario' => 'fa-home',
        'propiedad_horizontal' => 'fa-building-o',
        'avaluos' => 'fa-certificate',
        'juridico' => 'fa-balance-scale',
        'marketing_ventas' => 'fa-line-chart',
        'financiero_tributario' => 'fa-university',
        'mantenimiento_tecnico' => 'fa-wrench',
        'otro' => 'fa-graduation-cap',
    ];
    $waDigits = preg_replace('/\D+/', '', (string) (optional($cmi)->movil ?: '3203052255'));
    if (strlen($waDigits) === 10) $waDigits = '57' . $waDigits;
    $waCorpUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hola Consulta Mis Inmuebles S.A.S., deseo cotizar una capacitación empresarial / in-house de Academia Inmobiliaria.');
    $hasActiveFilter = ($selectedCat !== '' || $selectedModality !== '' || $selectedPrice !== '' || $search !== '');
@endphp

<div class="cmi-mod-page">
    <div class="cmi-mod-container">
        {{-- HERO ACADEMIA INMOBILIARIA --}}
        <section class="cmi-ac-hero">
            <div class="cmi-ac-hero-bg" style="background-image:url('{{ $heroImg }}');"></div>
            <div class="cmi-ac-hero-overlay"></div>
            <div class="cmi-ac-hero-grid">
                <div>
                    <span class="cmi-ac-kicker">
                        <i class="fa fa-graduation-cap"></i> Academia Inmobiliaria · Consulta Mis Inmuebles S.A.S.
                    </span>
                    <h1>Cursos, Diplomados y <span>Capacitaciones Certificadas</span></h1>
                    <p class="cmi-ac-hero-sub">
                        Formación práctica y actualizada a la normativa colombiana 2026 en Propiedad Horizontal (Ley 675), Arrendamientos (Ley 820), Avalúos R.A.A. (Ley 1673), Derecho Inmobiliario, Ventas PropTech y Finanzas. Todos nuestros programas emiten certificado digital con código QR verificable.
                    </p>
                    <div class="cmi-ac-stats">
                        <span class="cmi-ac-stat-pill"><i class="fa fa-book"></i> {{ $totalActive }} programas activos</span>
                        @if($totalFree > 0)
                            <span class="cmi-ac-stat-pill"><i class="fa fa-gift"></i> {{ $totalFree }} webinars / talleres gratuitos</span>
                        @endif
                        <span class="cmi-ac-stat-pill"><i class="fa fa-qrcode"></i> Certificado oficial con QR</span>
                        <span class="cmi-ac-stat-pill"><i class="fa fa-shield"></i> Normativa Colombia 2026</span>
                    </div>
                </div>

                <div class="cmi-ac-verify-card">
                    <h3><i class="fa fa-certificate"></i> Verificar Certificado</h3>
                    <p>¿Tienes un certificado emitido por Consulta Mis Inmuebles S.A.S.? Valida su autenticidad y vigencia ingresando el código impreso junto al QR.</p>
                    <form method="GET" action="{{ route('frontoffice.cursos.verify_certificate') }}" class="cmi-ac-verify-form">
                        <input type="text" name="codigo" class="cmi-ac-verify-input" placeholder="Ej: CERT-CMI-2026-0001" required>
                        <button type="submit" class="cmi-ac-verify-btn">
                            <i class="fa fa-search"></i> Validar
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- FILTROS Y BÚSQUEDA --}}
        <section class="cmi-ac-filters" aria-label="Filtrar cursos y capacitaciones">
            <form method="GET" action="{{ route('frontoffice.cursos.index') }}">
                <div class="cmi-ac-filter-row">
                    <div class="cmi-ac-field">
                        <label for="cmiCourseSearch">Buscar curso, tema o docente</label>
                        <input type="text" id="cmiCourseSearch" name="q" value="{{ $search }}" class="cmi-ac-input" placeholder="Ej: Propiedad Horizontal, Ley 820, Avalúos...">
                    </div>
                    <div class="cmi-ac-field">
                        <label for="cmiCourseCat">Área Temática</label>
                        <select id="cmiCourseCat" name="categoria" class="cmi-ac-select cmi-native-select" data-native-select="true">
                            <option value="">Todas las áreas</option>
                            @foreach($categories as $cKey => $cMeta)
                                <option value="{{ $cKey }}" {{ $selectedCat === $cKey ? 'selected' : '' }}>{{ $cMeta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-ac-field">
                        <label for="cmiCourseMod">Modalidad</label>
                        <select id="cmiCourseMod" name="modalidad" class="cmi-ac-select cmi-native-select" data-native-select="true">
                            <option value="">Todas las modalidades</option>
                            @foreach($modalities as $mKey => $mMeta)
                                <option value="{{ $mKey }}" {{ $selectedModality === $mKey ? 'selected' : '' }}>{{ $mMeta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-ac-field">
                        <label for="cmiCoursePrice">Inversión</label>
                        <select id="cmiCoursePrice" name="precio" class="cmi-ac-select cmi-native-select" data-native-select="true">
                            <option value="">Todos</option>
                            <option value="gratis" {{ $selectedPrice === 'gratis' ? 'selected' : '' }}>Gratuitos / Webinars</option>
                            <option value="pago" {{ $selectedPrice === 'pago' ? 'selected' : '' }}>Programas con inversión</option>
                        </select>
                    </div>
                    <div class="cmi-ac-filter-actions">
                        <button type="submit" class="cmi-ac-btn-primary">
                            <i class="fa fa-filter"></i> Filtrar
                        </button>
                        @if($hasActiveFilter)
                            <a href="{{ route('frontoffice.cursos.index') }}" class="cmi-ac-btn-ghost" title="Limpiar filtros">
                                <i class="fa fa-times"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="cmi-ac-cat-pills">
                <a href="{{ route('frontoffice.cursos.index') }}" class="cmi-ac-cat-pill {{ $selectedCat === '' ? 'is-active' : '' }}">
                    <i class="fa fa-th-large"></i> Todos ({{ $totalActive }})
                </a>
                @foreach($categories as $cKey => $cMeta)
                    <a href="{{ route('frontoffice.cursos.index', array_filter(['categoria' => $cKey, 'modalidad' => $selectedModality, 'precio' => $selectedPrice, 'q' => $search])) }}"
                       class="cmi-ac-cat-pill {{ $selectedCat === $cKey ? 'is-active' : '' }}">
                        <i class="fa {{ $faCategory[$cKey] ?? 'fa-graduation-cap' }}"></i> {{ $cMeta['label'] }}
                    </a>
                @endforeach
            </div>
        </section>

        {{-- LISTADO DE CURSOS --}}
        @if($courses->count() > 0)
            <section class="cmi-ac-grid">
                @foreach($courses as $course)
                    @php
                        $catMeta = $course->categoryMeta();
                        $modMeta = $course->modalityMeta();
                        $stMeta = $course->statusMeta();
                        $remSeats = $course->seatsRemaining();
                        $instInitials = strtoupper(substr(trim((string) ($course->instructor_name ?: 'CMI')), 0, 2));
                    @endphp
                    <article class="cmi-ac-card">
                        <a href="{{ route('frontoffice.cursos.show', $course->slug) }}" class="cmi-ac-media">
                            <img src="{{ $course->imageUrl() }}" alt="{{ $course->title }}" loading="lazy" decoding="async">
                            <div class="cmi-ac-media-grad"></div>
                            <div class="cmi-ac-badges-top">
                                <span class="cmi-ac-badge" style="background:{{ $stMeta['bg'] }};color:{{ $stMeta['color'] }};">
                                    <i class="fa fa-circle" style="font-size:8px;"></i> {{ $stMeta['label'] }}
                                </span>
                                @if($course->featured === 'Si')
                                    <span class="cmi-ac-badge cmi-ac-badge-featured">
                                        <i class="fa fa-star"></i> Destacado
                                    </span>
                                @endif
                            </div>
                            <div class="cmi-ac-media-bottom">
                                <span class="cmi-ac-type-tag">{{ $course->typeLabel() }}</span>
                                <span class="cmi-ac-mod-tag">
                                    <i class="fa {{ $faModality[$course->modality] ?? 'fa-laptop' }}"></i> {{ $modMeta['label'] }}
                                </span>
                            </div>
                        </a>

                        <div class="cmi-ac-body">
                            <span class="cmi-ac-cat-label" style="background:{{ $catMeta['bg'] }};color:{{ $catMeta['color'] }};">
                                <i class="fa {{ $faCategory[$course->category] ?? 'fa-graduation-cap' }}"></i> {{ $catMeta['label'] }}
                            </span>

                            <h2 class="cmi-ac-title">
                                <a href="{{ route('frontoffice.cursos.show', $course->slug) }}">{{ $course->title }}</a>
                            </h2>

                            <p class="cmi-ac-summary">
                                {{ $course->summary ?: $course->subtitle ?: \Illuminate\Support\Str::limit(strip_tags((string) $course->description), 160) }}
                            </p>

                            <div class="cmi-ac-meta-grid">
                                <span><i class="fa fa-clock-o"></i> {{ (int) $course->duration_hours }} horas ({{ (int) $course->sessions_count }} ses.)</span>
                                <span>
                                    <i class="fa fa-calendar"></i>
                                    {{ $course->start_date ? $course->start_date->format('d/m/Y') : 'Inicio flexible' }}
                                </span>
                                <span><i class="fa fa-signal"></i> {{ $course->levelLabel() }}</span>
                                <span>
                                    <i class="fa fa-users"></i>
                                    @if($remSeats === null)
                                        Cupos abiertos
                                    @elseif($remSeats <= 0)
                                        Cupos completos
                                    @else
                                        {{ $remSeats }} cupos disp.
                                    @endif
                                </span>
                            </div>

                            @if($course->instructor_name)
                                <div class="cmi-ac-instructor">
                                    <span class="cmi-ac-instructor-dot">{{ $instInitials }}</span>
                                    <span><strong>Docente:</strong> {{ $course->instructor_name }}</span>
                                </div>
                            @endif

                            <div class="cmi-ac-footer">
                                <div class="cmi-ac-price-box">
                                    @if($course->isFree())
                                        <span class="cmi-ac-price-free"><i class="fa fa-check-circle"></i> GRATUITO</span>
                                    @else
                                        @if($course->hasPromo())
                                            <span class="cmi-ac-price-old">{{ $course->formattedRegularPrice() }}</span>
                                        @endif
                                        <span class="cmi-ac-price-now">{{ $course->formattedPrice() }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('frontoffice.cursos.show', $course->slug) }}" class="cmi-ac-card-cta">
                                    Ver programa <i class="fa fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            @if($courses->hasPages())
                <div style="display:flex;justify-content:center;margin:10px 0 28px;">
                    {{ $courses->links() }}
                </div>
            @endif
        @else
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:42px 24px;text-align:center;margin-bottom:28px;">
                <i class="fa fa-graduation-cap" style="font-size:44px;color:#94a3b8;margin-bottom:12px;"></i>
                <h3 style="margin:0 0 8px;color:#0f172a;font-weight:800;">No encontramos cursos con esos filtros</h3>
                <p style="margin:0 0 18px;color:#64748b;font-size:14px;">Prueba limpiando los filtros para explorar todo el portafolio de nuestra Academia Inmobiliaria.</p>
                <a href="{{ route('frontoffice.cursos.index') }}" class="cmi-ac-btn-primary">
                    <i class="fa fa-refresh"></i> Ver todos los cursos
                </a>
            </div>
        @endif

        {{-- CAPACITACIONES EMPRESARIALES IN-HOUSE --}}
        <section class="cmi-ac-corp-band">
            <div>
                <h2><i class="fa fa-building"></i> ¿Necesitas una capacitación privada para tu equipo o copropiedad?</h2>
                <p>Diseñamos talleres presenciales y virtuales a la medida para Consejos de Administración, Inmobiliarias, Constructoras y Equipos Comerciales en Ibagué, el Tolima y toda Colombia, con material normativo 2026 y certificación oficial con QR.</p>
            </div>
            <div class="cmi-ac-corp-btns">
                <a href="{{ $waCorpUrl }}" target="_blank" rel="noopener noreferrer" class="cmi-ac-btn-wa">
                    <i class="fa fa-whatsapp"></i> Cotizar por WhatsApp
                </a>
                <a href="{{ url('contactanos') }}" class="cmi-ac-btn-outline-light">
                    <i class="fa fa-envelope-o"></i> Solicitar propuesta
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
