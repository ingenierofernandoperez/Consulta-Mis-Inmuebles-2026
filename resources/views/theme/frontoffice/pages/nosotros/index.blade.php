@extends('theme.frontoffice.layouts.template')

@section('title', 'Nosotros - Agencia Inmobiliaria en Ibagué | ' . config('app.name'))
@section('meta_description', 'Conoce a Consulta Mis Inmuebles S.A.S. (NIT 901.575.056-8), agencia inmobiliaria en Ibagué experta en arriendos seguros, ventas, administración de propiedades y avalúos certificados R.A.A. / A.N.A.')
@section('meta_keywords', 'Consulta Mis Inmuebles SAS, inmobiliaria Ibagué Tolima, Fernando Pérez avaluador, peritos avaluadores RAA ANA, quiénes somos inmobiliaria Colombia, historia misión visión inmobiliaria')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-nosotros.jpg')
@section('meta_image_alt', 'Consulta Mis Inmuebles S.A.S. — Quiénes Somos')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-mv-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 28px;
        }
        @media (max-width: 820px) { .cmi-mv-grid { grid-template-columns: 1fr; } }

        .cmi-mv-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #1b5e20;
            border-radius: 14px;
            padding: 26px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .cmi-mv-card.vision { border-top-color: #eab308; }
        .cmi-mv-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }
        .cmi-mv-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ecfdf5;
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .cmi-mv-card.vision .cmi-mv-icon { background: #fefce8; color: #a16207; }
        .cmi-mv-head h2 { margin: 0 !important; border: none !important; padding: 0 !important; font-size: 22px !important; font-weight: 900 !important; color: #0f172a !important; }
        .cmi-mv-card p { margin: 0; font-size: 14.5px; color: #334155; line-height: 1.7; text-align: justify; }

        /* 10 Valores Corporativos */
        .cmi-values-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1180px) { .cmi-values-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 680px) { .cmi-values-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .cmi-val-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px 14px;
            display: flex;
            align-items: center;
            gap: 11px;
            transition: transform 0.18s ease, border-color 0.18s ease;
        }
        .cmi-val-card:hover { transform: translateY(-2px); border-color: #86efac; background: #f0fdf4; }
        .cmi-val-num {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #1b5e20;
            color: #ffffff;
            font-size: 13px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-val-card span { font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.3; }

        /* Gerencia Card */
        .cmi-ceo-card {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 28px;
            align-items: center;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
        }
        @media (max-width: 820px) {
            .cmi-ceo-card { grid-template-columns: 1fr; text-align: center; }
        }
        .cmi-ceo-photo {
            width: 220px;
            height: 220px;
            border-radius: 18px;
            object-fit: cover;
            border: 4px solid #6eb04f;
            box-shadow: 0 12px 26px rgba(27, 94, 32, 0.18);
            display: block;
            margin: 0 auto;
        }
        .cmi-ceo-quote {
            font-size: 15px;
            font-style: italic;
            color: #14532d;
            background: #f0fdf4;
            border-left: 4px solid #6eb04f;
            padding: 10px 15px;
            border-radius: 0 10px 10px 0;
            margin: 10px 0 16px;
            text-align: left;
        }
        .cmi-cred-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        @media (max-width: 820px) { .cmi-cred-pills { justify-content: center; } }
        .cmi-cred-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
        }
        .cmi-cred-pill i { color: #1b5e20; }

        /* Testimonios */
        .cmi-about-test-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }
        @media (max-width: 1200px) { .cmi-about-test-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 620px) { .cmi-about-test-grid { grid-template-columns: 1fr; } }
        .cmi-about-tcard {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .cmi-about-tcard p {
            margin: 0;
            font-size: 13px;
            color: #334155;
            line-height: 1.6;
            font-style: italic;
            flex: 1 1 auto;
        }
        .cmi-about-tauthor {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
        }
        .cmi-about-tauthor img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #6eb04f;
            flex-shrink: 0;
            background: #e2e8f0;
        }

        /* Certificados Grid */
        .cmi-cert-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }
        @media (max-width: 1100px) { .cmi-cert-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .cmi-cert-grid { grid-template-columns: 1fr; } }
        .cmi-cert-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.18s ease, box-shadow 0.2s ease;
        }
        .cmi-cert-card:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(15, 23, 42, 0.09); }
        .cmi-cert-thumb {
            position: relative;
            height: 165px;
            background: #f1f5f9;
            overflow: hidden;
            cursor: zoom-in;
            border: none;
            padding: 0;
            width: 100%;
        }
        .cmi-cert-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .cmi-cert-zoom-tag {
            position: absolute;
            right: 10px;
            bottom: 10px;
            background: rgba(15, 23, 42, 0.8);
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .cmi-cert-body {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1 1 auto;
        }
        .cmi-cert-num {
            display: inline-block;
            background: #ecfdf5;
            color: #1b5e20;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
            width: fit-content;
        }
        .cmi-cert-body h4 {
            margin: 0 !important;
            font-size: 14px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.35;
        }
        .cmi-cert-meta {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
@php
    $ceo = optional($cmi)->ceo;
    $ceoName = optional($ceo)->fullname ?: 'Fernando Andrés Pérez Alarcón';
    $ceoPhoto = !empty(optional($ceo)->photo)
        ? asset('images/users/photos/' . $ceo->photo)
        : asset('images/users/photos/photo_default.jpg');

    $valores = [
        'Integridad',
        'Compromiso con el cliente',
        'Profesionalismo',
        'Empatía',
        'Trabajo en equipo',
        'Innovación',
        'Responsabilidad social y ambiental',
        'Excelencia',
        'Confianza y confidencialidad',
        'Aprendizaje continuo',
    ];

    $testimonios = [
        ['name' => 'Alexander Torres', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/alexander-torres-280x280.jpg', 'text' => 'Puedo decir que conozco al Ingeniero Fernando Pérez de hace años y es una persona muy íntegra, dedicada a su familia y profesión; confiable, responsable, honesto y siempre atento a las necesidades de sus clientes.'],
        ['name' => 'Javier J. López', 'img' => asset('/images/testimonials/joselopez.jpg'), 'text' => 'Excelente atención, capacidad de respuesta inmediata, sin duda los mejores. Cubrieron todas mis expectativas.'],
        ['name' => 'Gloria Negro', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/gloria-negro-280x280.jpg', 'text' => 'Doy testimonio del profesionalismo en la agencia inmobiliaria que dirige, en el desarrollo de aplicaciones y páginas web.'],
        ['name' => 'Claudia Zapata', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/claudia-zapata-280x280.jpg', 'text' => 'El Ingeniero Fernando es una persona amable, respetuosa, responsable, confiable, puntual y muy acertada en la prestación de su servicio; todos sus servicios son óptimos y garantizados. 100% recomendado.'],
        ['name' => 'George Sánchez', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/george-sanchez-280x280.jpg', 'text' => 'El Ing. Fernando Pérez es una persona honorable, responsable y honesta en su labor y como persona. ¡Un gran profesional!'],
        ['name' => 'Federico Vega', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/federico-vega-280x280.jpg', 'text' => 'Es un gran amigo contemporáneo, muy trabajador y con un gran talento como gerente inmobiliario y en el desarrollo de soluciones digitales para su sector.'],
        ['name' => 'Hugo Carranza', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/hugo-carranza-280x280.jpg', 'text' => 'El Ing. Fernando Pérez es un excelente profesional y persona. Comprometido siempre con sus labores encomendadas y el cumplimiento responsable de todos sus deberes.'],
        ['name' => 'Edgar Urrea', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/edgar-urrea.jpg', 'text' => 'Profesional en sistemas íntegro, confiable y honesto; hemos trabajado juntos durante años en múltiples proyectos y siempre han salido perfectos.'],
        ['name' => 'Stella Alarcón', 'img' => 'https://ingenierofernandoperez.com/wp-content/uploads/2020/12/stella-alarcon-280x280.jpg', 'text' => 'Mi hijo: es mi vida, es mi todo, es una película diáfana y transparente. Igual que su vida y sus costumbres.'],
    ];

    $certificados = [
        ['num' => 1, 'title' => 'Técnico Laboral por Competencias en Avalúos', 'entity' => 'Corporación Tecnológica Empresarial', 'date' => '29-07-2023', 'img' => 'certificates/tecnico-laboral-por-competencias-en-avaluos.jpg'],
        ['num' => 2, 'title' => 'Diplomado en Gestión de Agencia Inmobiliaria', 'entity' => 'U Edutin Academy', 'date' => '08-04-2022', 'img' => 'certificates/gestion-de-agencia-inmobiliaria.jpg'],
        ['num' => 3, 'title' => 'Diplomado en Derecho Inmobiliario', 'entity' => 'Corporación Tecnológica Empresarial', 'date' => '29-07-2023', 'img' => 'certificates/derecho-inmobiliario.jpg'],
        ['num' => 4, 'title' => 'Diplomado en Avalúos Urbanos', 'entity' => 'Corporación Tecnológica Empresarial', 'date' => '29-07-2023', 'img' => 'certificates/avaluos-urbanos.jpg'],
        ['num' => 5, 'title' => 'Diplomado en Avalúos Rurales', 'entity' => 'Corporación Tecnológica Empresarial', 'date' => '29-07-2023', 'img' => 'certificates/avaluos-rurales.jpg'],
        ['num' => 6, 'title' => 'Diplomado en Avalúos de Edificaciones de Conservación Arqueológicas y Monumentos Históricos', 'entity' => 'Corporación Tecnológica Empresarial', 'date' => '29-07-2023', 'img' => 'certificates/avaluos-edificaciones-arqueologicas.jpg'],
        ['num' => 7, 'title' => 'Diplomado en Interventorías de Obras y Proyectos Civiles', 'entity' => 'Corporación Tecnológica Empresarial', 'date' => '29-07-2023', 'img' => 'certificates/interventoria-de-obras-y-proyectos-civiles.jpg'],
        ['num' => 8, 'title' => 'Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia', 'entity' => 'Udemy', 'date' => '29-12-2021', 'img' => 'certificates/alquiler-de-inmuebles-turisticos-y-de-larga-distancia.jpg'],
        ['num' => 9, 'title' => 'Seminario en Propiedades Horizontales', 'entity' => 'Academia Contabilidad desde Cero', 'date' => '12-08-2023', 'img' => 'certificates/propiedades-horizontales.jpg'],
        ['num' => 10, 'title' => '40 Congreso Nacional de Avalúos y Propiedad Horizontal', 'entity' => 'La Lonja de Colombia', 'date' => '09-09-2023', 'img' => 'certificates/40 Congreso Nacional de Avaluos y Propiedad Horizontal.jpg'],
        ['num' => 11, 'title' => 'Certificado de Arrendamiento - Seguros Mundial', 'entity' => 'Seguros Mundial', 'date' => '25-09-2023', 'img' => 'certificates/certificado-de-arrendamiento-seguros-mundial.jpg'],
        ['num' => 12, 'title' => 'Certificado de Asistencia - 3er Congreso Legal Inmobiliario', 'entity' => 'Abogada Mafe Ruíz', 'date' => '20-10-2023', 'img' => 'certificates/certificado-de-asistencia-del-3er-congreso-legal-inmobiliario-version-Santa-Marta.jpg'],
        ['num' => 13, 'title' => 'Diplomado en Administración de Propiedad Horizontal', 'entity' => 'La Lonja de Colombia', 'date' => '13-02-2024', 'img' => 'certificates/diplomado-en-administracion-de-propiedad-horizontal.jpg'],
        ['num' => 14, 'title' => 'Certificado de Asistencia - 4to Congreso Legal Inmobiliario', 'entity' => 'Alexandra Suárez', 'date' => '14-11-2024', 'img' => 'certificates/certificado-de-asistencia-del-4er-congreso-legal-inmobiliario-version-Santa-Marta.jpg'],
        ['num' => 15, 'title' => 'Certificado Autodiagnóstico - Autorregulador Nacional de Avaluadores ANA', 'entity' => 'Autorregulador Nacional de Avaluadores ANA', 'date' => '14-11-2024', 'img' => 'certificates/certificado-autodiagnostico-era-ana.jpg'],
    ];
@endphp

<div class="cmi-mod-page" id="app">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Nosotros</span>
                    </nav>
                    <h1>Acerca de Nosotros</h1>
                    <p class="cmi-mod-hero-sub">{{ optional($cmi)->slogan ?: 'Tu nuevo comienzo empieza hoy!' }} — Intermediación inmobiliaria, avalúos certificados R.A.A. / A.N.A. y asesoría integral con respaldo ético y profesional.</p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="#gerencia" class="cmi-hero-chip"><i class="fa fa-user"></i> Gerencia</a>
                    <a href="#logros" class="cmi-hero-chip"><i class="fa fa-certificate"></i> 15 Certificaciones</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, quiero conocer más sobre sus servicios.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> Contáctanos
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            {{-- Misión y Visión --}}
            <div class="cmi-mv-grid">
                <article class="cmi-mv-card">
                    <div class="cmi-mv-head">
                        <span class="cmi-mv-icon"><i class="fa fa-bullseye"></i></span>
                        <h2>Nuestra Misión</h2>
                    </div>
                    <p>Nos dedicamos a facilitar los sueños y aspiraciones de nuestros clientes en el ámbito inmobiliario. Nuestra misión es proporcionar servicios de intermediación y asesoría especializada en bienes raíces, conectando a compradores, arrendatarios y propietarios con inmuebles que satisfagan sus necesidades y superen sus expectativas, ofreciendo un servicio transparente, ético y de alta calidad basado en la experiencia, la confianza y la excelencia profesional.</p>
                </article>

                <article class="cmi-mv-card vision">
                    <div class="cmi-mv-head">
                        <span class="cmi-mv-icon"><i class="fa fa-eye"></i></span>
                        <h2>Nuestra Visión</h2>
                    </div>
                    <p>Para el año 2030 ser la agencia inmobiliaria líder y de confianza en la industria, brindando soluciones innovadoras y personalizadas para satisfacer las necesidades inmobiliarias de nuestros clientes. Aspiramos a convertirnos en el referente del mercado, estableciendo estándares excepcionales de servicio al cliente, profesionalismo y ética, superando las expectativas en cada transacción.</p>
                </article>
            </div>

            {{-- 10 Valores --}}
            <div class="cmi-surface">
                <div class="cmi-surface-head">
                    <h2><i class="fa fa-diamond"></i> Nuestros 10 Valores Corporativos</h2>
                </div>
                <div class="cmi-values-grid">
                    @foreach($valores as $i => $val)
                        <div class="cmi-val-card">
                            <span class="cmi-val-num">{{ $i + 1 }}</span>
                            <span>{{ $val }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Talento Humano / Gerencia --}}
            <div class="cmi-surface" id="gerencia">
                <div class="cmi-surface-head">
                    <h2><i class="fa fa-users"></i> Talento Humano y Gerencia</h2>
                    <span style="font-size:13px;font-weight:800;color:#b45309;">{{ optional($cmi)->slogan ?: '¡Tu nuevo comienzo empieza hoy!' }}</span>
                </div>
                <div class="cmi-ceo-card">
                    <div>
                        <img class="cmi-ceo-photo" src="{{ $ceoPhoto }}"
                            alt="Gerente General & Representante Legal {{ $ceoName }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/users/photos/photo_default.jpg') }}';">
                    </div>
                    <div>
                        <span style="display:inline-block;background:#ecfdf5;color:#1b5e20;padding:4px 12px;border-radius:999px;font-size:12px;font-weight:800;margin-bottom:8px;">
                            Gerente General &amp; Representante Legal
                        </span>
                        <h3 style="margin:0 !important;font-size:24px !important;font-weight:900 !important;color:#0f172a !important;">{{ $ceoName }}</h3>
                        <div class="cmi-ceo-quote">“La lealtad es de ambas partes; si te lo pido a ti, la recibirás de mí.”</div>
                        <div class="cmi-cred-pills">
                            <span class="cmi-cred-pill"><i class="fa fa-certificate"></i> Avaluador Certificado R.A.A. y A.N.A.</span>
                            <span class="cmi-cred-pill"><i class="fa fa-laptop"></i> Ingeniero de Sistemas (Software)</span>
                            <span class="cmi-cred-pill"><i class="fa fa-building"></i> Administrador de Propiedad Horizontal</span>
                            <span class="cmi-cred-pill"><i class="fa fa-balance-scale"></i> Abogado en Formación</span>
                            <span class="cmi-cred-pill"><i class="fa fa-shield"></i> Agente de Seguros Certificado</span>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:10px;">
                            <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Fernando, quiero comunicarme con la Gerencia de Consulta Mis Inmuebles S.A.S.') }}" target="_blank" rel="noopener noreferrer" class="cmi-btn-emerald">
                                <i class="fa fa-whatsapp"></i> +57 320 305 2255
                            </a>
                            <a href="mailto:gerente@consultamisinmuebles.com" class="cmi-btn-wa-soft" style="border-color:#cbd5e1;color:#0f172a !important;background:#ffffff;">
                                <i class="fa fa-envelope-o"></i> gerente@consultamisinmuebles.com
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Testimonios --}}
            <div class="cmi-surface" id="testimonios">
                <div class="cmi-surface-head">
                    <h2><i class="fa fa-comments"></i> Qué Dicen Sobre Nuestra Agencia</h2>
                </div>
                <div class="cmi-about-test-grid">
                    @foreach($testimonios as $t)
                        <article class="cmi-about-tcard">
                            <div style="color:#f59e0b;font-size:13px;letter-spacing:2px;">
                                <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                            </div>
                            <p>“{{ $t['text'] }}”</p>
                            <div class="cmi-about-tauthor">
                                <img src="{{ $t['img'] }}" alt="{{ $t['name'] }}" loading="lazy"
                                    onerror="this.style.display='none';">
                                <div>
                                    <strong style="display:block;font-size:13.5px;color:#0f172a;">{{ $t['name'] }}</strong>
                                    <span style="font-size:11.5px;color:#1b5e20;font-weight:700;">Testimonio Verificado</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Logros y Certificaciones --}}
            <div class="cmi-surface" id="logros">
                <div class="cmi-surface-head">
                    <h2><i class="fa fa-graduation-cap"></i> Logros Obtenidos y Certificaciones ({{ count($certificados) }})</h2>
                    <span style="font-size:12.5px;color:#64748b;font-weight:600;"><i class="fa fa-search-plus"></i> Haz clic en cualquier diploma para ampliarlo</span>
                </div>
                <div class="cmi-cert-grid">
                    @foreach($certificados as $cert)
                        <article class="cmi-cert-card">
                            <button type="button" class="cmi-cert-thumb"
                                data-lb-src="{{ asset($cert['img']) }}"
                                data-lb-title="{{ $cert['title'] }} — {{ $cert['entity'] }} ({{ $cert['date'] }})">
                                <img src="{{ asset($cert['img']) }}" alt="{{ $cert['title'] }}" loading="lazy">
                                <span class="cmi-cert-zoom-tag"><i class="fa fa-search-plus"></i> Ampliar</span>
                            </button>
                            <div class="cmi-cert-body">
                                <span class="cmi-cert-num">Certificado #{{ $cert['num'] }}</span>
                                <h4>{{ $cert['title'] }}</h4>
                                <div class="cmi-cert-meta">
                                    <span><i class="fa fa-university" style="color:#6eb04f;"></i> {{ $cert['entity'] }}</span>
                                    <span><i class="fa fa-calendar"></i> {{ $cert['date'] }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Banner AdSense horizontal no intrusivo al pie de Nosotros --}}
            @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '24px auto 0'])
        </div>
    </section>
</div>

{{-- Lightbox para Certificados --}}
<div class="cmi-lightbox" id="cmiCertLightbox" aria-hidden="true">
    <button type="button" class="cmi-lightbox-close" id="cmiCertLbClose" aria-label="Cerrar">&times;</button>
    <div class="cmi-lightbox-inner">
        <img id="cmiCertLbImg" src="" alt="Certificado">
        <div class="cmi-lightbox-caption" id="cmiCertLbCaption"></div>
    </div>
</div>
@endsection

@section('foot')
<script>
    (function() {
        var lb = document.getElementById('cmiCertLightbox');
        var lbImg = document.getElementById('cmiCertLbImg');
        var lbCap = document.getElementById('cmiCertLbCaption');
        var lbClose = document.getElementById('cmiCertLbClose');
        if (!lb) return;

        function closeLb() {
            lb.classList.remove('open');
            lb.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-lb-src]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                lbImg.src = this.getAttribute('data-lb-src');
                lbCap.textContent = this.getAttribute('data-lb-title') || '';
                lb.classList.add('open');
                lb.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });
        });

        lbClose.addEventListener('click', closeLb);
        lb.addEventListener('click', function(e) { if (e.target === lb) closeLb(); });
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape' && lb.classList.contains('open')) closeLb(); });
    })();
</script>
@endsection
