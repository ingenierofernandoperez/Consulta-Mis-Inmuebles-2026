@extends('theme.frontoffice.layouts.template')

@section('title', $course->title . ' | Academia ' . config('app.name'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($course->summary ?: $course->subtitle ?: $course->description)), 160))
@section('meta_keywords', $course->title . ', ' . ($course->categoryMeta()['label'] ?? 'Cursos Inmobiliarios') . ', capacitación certificada Colombia, ' . config('app.name'))
@section('meta_image', $course->imageUrl())
@section('meta_image_alt', $course->title . ' — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    @php
        $objectives = $course->objectivesArray();
        $syllabus = $course->syllabusArray();
        $materials = $course->materialsArray();
        $legalItems = $course->legalFrameworkArray();
        $faqs = $course->faqsArray();

        $courseSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $course->title,
            'description' => strip_tags((string) ($course->summary ?: $course->subtitle ?: $course->description)),
            'courseCode' => $course->code,
            'image' => $course->imageUrl(),
            'provider' => [
                '@type' => 'Organization',
                'name' => 'Consulta Mis Inmuebles S.A.S.',
                'sameAs' => url('/'),
            ],
            'offers' => [
                '@type' => 'Offer',
                'price' => $course->isFree() ? '0' : (string) $course->effectivePrice(),
                'priceCurrency' => 'COP',
                'availability' => $course->isFull() ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
                'url' => route('frontoffice.cursos.show', $course->slug),
            ],
        ];
        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Cursos y Capacitaciones', 'item' => route('frontoffice.cursos.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $course->title, 'item' => route('frontoffice.cursos.show', $course->slug)],
            ],
        ];
        $faqSchema = null;
        if (count($faqs) > 0) {
            $faqEntities = [];
            foreach ($faqs as $fq) {
                $qTxt = trim((string) ($fq['q'] ?? ''));
                $aTxt = trim((string) ($fq['a'] ?? ''));
                if ($qTxt !== '' && $aTxt !== '') {
                    $faqEntities[] = [
                        '@type' => 'Question',
                        'name' => $qTxt,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $aTxt],
                    ];
                }
            }
            if (count($faqEntities) > 0) {
                $faqSchema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqEntities,
                ];
            }
        }
    @endphp
    <script type="application/ld+json">@json($courseSchema)</script>
    <script type="application/ld+json">@json($breadcrumbSchema)</script>
    @if($faqSchema)
        <script type="application/ld+json">@json($faqSchema)</script>
    @endif
    <style>
        .cmi-cd-crumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12.6px;
            color: #64748b;
            margin-bottom: 18px;
        }
        .cmi-cd-crumb a {
            color: #1b5e20 !important;
            font-weight: 700;
            text-decoration: none !important;
        }
        .cmi-cd-crumb a:hover { text-decoration: underline !important; }

        .cmi-cd-alert-ok {
            background: linear-gradient(135deg, #ecfdf5, #dcfce7);
            border: 2px solid #22c55e;
            border-radius: 16px;
            padding: 20px 22px;
            margin-bottom: 22px;
            color: #14532d;
            box-shadow: 0 10px 24px rgba(34, 197, 94, 0.14);
        }
        .cmi-cd-alert-ok h3 {
            margin: 0 0 6px !important;
            font-size: 18px !important;
            font-weight: 900 !important;
            color: #14532d !important;
        }
        .cmi-cd-code-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: #14532d;
            color: #ffffff;
            font-weight: 900;
            font-size: 13px;
            letter-spacing: 0.04em;
        }
        .cmi-cd-alert-err {
            background: #fef2f2;
            border: 1.5px solid #f87171;
            border-radius: 14px;
            padding: 15px 18px;
            margin-bottom: 20px;
            color: #991b1b;
            font-size: 13.4px;
        }
        .cmi-cd-alert-err ul { margin: 6px 0 0 18px; padding: 0; }

        .cmi-cd-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.68fr) minmax(320px, 0.92fr);
            gap: 26px;
            align-items: start;
        }
        .cmi-cd-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 24px 26px;
            margin-bottom: 22px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .cmi-cd-hero-card {
            padding: 0;
            overflow: hidden;
        }
        .cmi-cd-cover {
            position: relative;
            aspect-ratio: 16 / 8.2;
            background: #071f12;
            overflow: hidden;
        }
        .cmi-cd-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .cmi-cd-cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(7, 25, 16, 0.45) 0%, rgba(7, 25, 16, 0.12) 45%, rgba(7, 25, 16, 0.88) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 18px 24px 22px;
        }
        .cmi-cd-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .cmi-cd-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11.4px;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.24);
        }
        .cmi-cd-cover-title h1 {
            margin: 0 0 6px !important;
            font-size: clamp(22px, 2.5vw, 31px) !important;
            font-weight: 900 !important;
            line-height: 1.2 !important;
            color: #ffffff !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.55);
        }
        .cmi-cd-cover-title p {
            margin: 0 !important;
            font-size: 14.2px !important;
            color: #e2e8f0 !important;
            line-height: 1.48 !important;
        }
        .cmi-cd-facts {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
        .cmi-cd-fact {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .cmi-cd-fact-ico {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #dcfce7;
            color: #166534;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .cmi-cd-fact small {
            display: block;
            font-size: 10.6px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.04em;
        }
        .cmi-cd-fact strong {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }

        .cmi-cd-sec-title {
            margin: 0 0 14px !important;
            font-size: 18.5px !important;
            font-weight: 900 !important;
            color: #0f172a !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f1f5f9;
        }
        .cmi-cd-sec-title span {
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }
        .cmi-cd-sec-title i { color: #1b5e20; }
        .cmi-cd-rich {
            font-size: 14.5px;
            line-height: 1.72;
            color: #334155;
        }
        .cmi-cd-rich p { margin-bottom: 12px; }
        .cmi-cd-target-box {
            margin-top: 16px;
            padding: 14px 16px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #14532d;
            font-size: 13.5px;
            line-height: 1.55;
        }

        .cmi-cd-check-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px 16px;
        }
        .cmi-cd-check-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 13.6px;
            line-height: 1.5;
            color: #1e293b;
        }
        .cmi-cd-check-item i {
            color: #16a34a;
            margin-top: 3px;
            flex-shrink: 0;
        }

        /* Acordeón temario */
        .cmi-cd-mod-item {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 10px;
            overflow: hidden;
            background: #ffffff;
        }
        .cmi-cd-mod-head {
            width: 100%;
            border: none;
            background: #f8fafc;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            text-align: left;
            cursor: pointer;
            font-size: 14.2px;
            font-weight: 800;
            color: #0f172a;
        }
        .cmi-cd-mod-head:hover { background: #f0fdf4; color: #14532d; }
        .cmi-cd-mod-hrs {
            background: #dcfce7;
            color: #166534;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.4px;
            font-weight: 800;
            white-space: nowrap;
        }
        .cmi-cd-mod-body {
            display: none;
            padding: 12px 18px 14px;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .cmi-cd-mod-item.is-open .cmi-cd-mod-body { display: block; }
        .cmi-cd-mod-item.is-open .cmi-cd-mod-chevron { transform: rotate(180deg); }
        .cmi-cd-mod-chevron { transition: transform 0.2s ease; color: #64748b; }
        .cmi-cd-mod-body ul {
            margin: 0;
            padding-left: 18px;
            font-size: 13.5px;
            line-height: 1.65;
            color: #334155;
        }
        .cmi-cd-mod-body li { margin-bottom: 4px; }

        /* Marco legal */
        .cmi-cd-law-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .cmi-cd-law-box {
            padding: 12px 14px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #1b5e20;
        }
        .cmi-cd-law-box strong {
            display: block;
            font-size: 13px;
            font-weight: 800;
            color: #14532d;
            margin-bottom: 2px;
        }
        .cmi-cd-law-box span {
            font-size: 12.5px;
            color: #475569;
        }

        /* Docente */
        .cmi-cd-inst-box {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }
        .cmi-cd-inst-avatar {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #ffffff;
            font-size: 22px;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(27, 94, 32, 0.22);
        }

        /* Sidebar sticky inscripción */
        .cmi-cd-sidebar {
            position: sticky;
            top: 96px;
        }
        .cmi-cd-enroll-card {
            background: #ffffff;
            border: 2px solid #bbf7d0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.10);
        }
        .cmi-cd-price-header {
            background: linear-gradient(135deg, #0b2c1a 0%, #1b5e20 100%);
            color: #ffffff;
            padding: 20px 22px;
        }
        .cmi-cd-price-lbl {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #bbf7d0;
            margin-bottom: 4px;
        }
        .cmi-cd-price-big {
            font-size: 28px;
            font-weight: 900;
            line-height: 1.1;
            color: #ffffff;
        }
        .cmi-cd-price-strike {
            font-size: 13.5px;
            color: #cbd5e1;
            text-decoration: line-through;
            margin-left: 8px;
            font-weight: 600;
        }
        .cmi-cd-price-note {
            margin-top: 7px;
            font-size: 12.2px;
            color: #fef08a;
            font-weight: 700;
        }
        .cmi-cd-seats-bar {
            margin-top: 12px;
            background: rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            height: 7px;
            overflow: hidden;
        }
        .cmi-cd-seats-fill {
            height: 100%;
            background: linear-gradient(90deg, #4ade80, #fde047);
            border-radius: 999px;
        }
        .cmi-cd-seats-txt {
            margin-top: 6px;
            font-size: 11.8px;
            color: #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-weight: 700;
        }

        .cmi-cd-form-body {
            padding: 20px 22px 22px;
        }
        .cmi-cd-form-title {
            margin: 0 0 14px !important;
            font-size: 16px !important;
            font-weight: 900 !important;
            color: #0f172a !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cmi-cd-fg {
            margin-bottom: 12px;
        }
        .cmi-cd-fg label {
            display: block;
            font-size: 11.8px;
            font-weight: 800;
            color: #334155;
            margin-bottom: 4px;
        }
        .cmi-cd-input,
        .cmi-cd-select,
        .cmi-cd-textarea {
            width: 100% !important;
            border: 1.5px solid #cbd5e1 !important;
            border-radius: 10px !important;
            padding: 9px 12px !important;
            font-size: 13.5px !important;
            color: #0f172a !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            outline: none !important;
            box-sizing: border-box;
        }
        .cmi-cd-input {
            height: 41px !important;
        }
        select.cmi-cd-select {
            height: 41px !important;
            padding: 0 34px 0 12px !important;
            line-height: 38px !important;
        }
        .cmi-cd-input:focus,
        .cmi-cd-select:focus,
        .cmi-cd-textarea:focus {
            border-color: #1b5e20 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.14) !important;
        }
        .cmi-cd-row-2 {
            display: grid;
            grid-template-columns: 0.9fr 1.3fr;
            gap: 10px;
        }
        .cmi-cd-habeas {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px 12px;
            border-radius: 11px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            font-size: 11.7px;
            line-height: 1.48;
            color: #1e293b;
            margin-bottom: 14px;
            cursor: pointer;
        }
        .cmi-cd-habeas input {
            width: 16px;
            height: 16px;
            margin-top: 2px;
            accent-color: #1b5e20;
            flex-shrink: 0;
        }
        .cmi-cd-habeas a {
            color: #14532d !important;
            font-weight: 800;
            text-decoration: underline !important;
        }
        .cmi-cd-submit-btn {
            width: 100%;
            padding: 13px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            color: #ffffff !important;
            font-size: 14.5px;
            font-weight: 900;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 22px rgba(27, 94, 32, 0.28);
            transition: transform 0.16s ease, filter 0.18s ease;
        }
        .cmi-cd-submit-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
        }
        .cmi-cd-side-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }
        .cmi-cd-wa-btn {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #14532d !important;
            font-size: 13px;
            font-weight: 800;
            text-align: center;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }
        .cmi-cd-wa-btn:hover {
            background: #bbf7d0;
            color: #14532d !important;
        }

        /* Relacionados */
        .cmi-cd-rel-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 14px;
        }
        .cmi-cd-rel-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            text-decoration: none !important;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .cmi-cd-rel-card:hover {
            transform: translateY(-3px);
            border-color: #86efac;
        }
        .cmi-cd-rel-card img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            display: block;
        }
        .cmi-cd-rel-body {
            padding: 13px 15px;
        }
        .cmi-cd-rel-body h4 {
            margin: 0 0 6px !important;
            font-size: 14px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.32 !important;
        }
        .cmi-cd-rel-meta {
            font-size: 12px;
            font-weight: 800;
            color: #15803d;
        }

        @media (max-width: 980px) {
            .cmi-cd-layout { grid-template-columns: 1fr; }
            .cmi-cd-sidebar { position: static; }
            .cmi-cd-facts { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .cmi-cd-facts,
            .cmi-cd-check-grid,
            .cmi-cd-law-grid,
            .cmi-cd-rel-grid,
            .cmi-cd-row-2 { grid-template-columns: 1fr; }
            .cmi-cd-card { padding: 18px 16px; }
            .cmi-cd-cover-overlay { padding: 14px 16px; }
        }
    </style>
@endsection

@section('content')
@php
    $catMeta = $course->categoryMeta();
    $modMeta = $course->modalityMeta();
    $stMeta = $course->statusMeta();
    $enrolledCount = $course->enrolledCount();
    $remSeats = $course->seatsRemaining();
    $cap = (int) ($course->capacity ?? 0);
    $fillPct = $cap > 0 ? min(100, (int) round(($enrolledCount / $cap) * 100)) : 25;
    $instInitials = strtoupper(substr(trim((string) ($course->instructor_name ?: 'CMI')), 0, 2));
    $brochureUrl = $course->brochureUrl();

    $waDigits = preg_replace('/\D+/', '', (string) (optional($cmi)->movil ?: '3203052255'));
    if (strlen($waDigits) === 10) $waDigits = '57' . $waDigits;
    $waAskUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hola Consulta Mis Inmuebles S.A.S., solicito información del programa "' . $course->title . '" (' . $course->code . ').');
    $habeasPdfUrl = url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf');
    $enrolledFlash = session('course_enrolled');
@endphp

<div class="cmi-mod-page">
    <div class="cmi-mod-container">
        <nav class="cmi-cd-crumb" aria-label="Ruta de navegación">
            <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
            <span>/</span>
            <a href="{{ route('frontoffice.cursos.index') }}">Cursos y Capacitaciones</a>
            <span>/</span>
            <span>{{ \Illuminate\Support\Str::limit($course->title, 70) }}</span>
        </nav>

        @if(is_array($enrolledFlash))
            @php
                $confirmWa = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hola Consulta Mis Inmuebles S.A.S., acabo de inscribirme al curso "' . $course->title . '" con código ' . ($enrolledFlash['code'] ?? '') . '. Mi nombre es ' . ($enrolledFlash['name'] ?? '') . '.');
            @endphp
            <div class="cmi-cd-alert-ok" role="status">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:8px;">
                    <h3>
                        <i class="fa fa-check-circle"></i>
                        {{ !empty($enrolledFlash['already']) ? '¡Ya tienes una inscripción activa en este programa!' : '¡Inscripción registrada exitosamente!' }}
                    </h3>
                    <span class="cmi-cd-code-chip"><i class="fa fa-ticket"></i> {{ $enrolledFlash['code'] ?? '' }}</span>
                </div>
                <p style="margin:0 0 12px;font-size:14px;line-height:1.55;">
                    Hola <strong>{{ $enrolledFlash['name'] ?? 'Participante' }}</strong>, tu cupo en <strong>{{ $course->title }}</strong> fue registrado correctamente. Conserva tu código de inscripción para asistencia y emisión de tu certificado verificable.
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="{{ $confirmWa }}" target="_blank" rel="noopener noreferrer" class="cmi-cd-wa-btn" style="width:auto;padding:9px 16px;background:#16a34a;color:#ffffff !important;border-color:#15803d;">
                        <i class="fa fa-whatsapp"></i> Confirmar cupo por WhatsApp
                    </a>
                    @if(!$course->isFree())
                        <a href="{{ url('pagos') }}" style="display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;background:#f59e0b;color:#1c1917 !important;font-weight:900;font-size:13px;text-decoration:none;">
                            <i class="fa fa-credit-card"></i> Realizar pago en línea (PSE / Wompi / Nequi)
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="cmi-cd-alert-err" role="alert">
                <strong><i class="fa fa-exclamation-triangle"></i> Por favor revisa los datos de tu inscripción:</strong>
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="cmi-cd-layout">
            {{-- COLUMNA IZQUIERDA: CONTENIDO ACADÉMICO COMPLETO --}}
            <div>
                <section class="cmi-cd-card cmi-cd-hero-card">
                    <div class="cmi-cd-cover">
                        <img src="{{ $course->imageUrl() }}" alt="{{ $course->title }}">
                        <div class="cmi-cd-cover-overlay">
                            <div class="cmi-cd-badges">
                                <span class="cmi-cd-pill" style="background:{{ $stMeta['bg'] }};color:{{ $stMeta['color'] }};">
                                    <i class="fa fa-circle" style="font-size:8px;"></i> {{ $stMeta['label'] }}
                                </span>
                                <span class="cmi-cd-pill" style="background:{{ $catMeta['bg'] }};color:{{ $catMeta['color'] }};">
                                    {{ $catMeta['label'] }}
                                </span>
                                <span class="cmi-cd-pill" style="background:rgba(255,255,255,0.92);color:#0f172a;">
                                    {{ $course->typeLabel() }}
                                </span>
                                <span class="cmi-cd-pill" style="background:rgba(15,23,42,0.82);color:#f8fafc;">
                                    Código: {{ $course->code }}
                                </span>
                            </div>
                            <div class="cmi-cd-cover-title">
                                <h1>{{ $course->title }}</h1>
                                @if($course->subtitle)
                                    <p>{{ $course->subtitle }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="cmi-cd-facts">
                        <div class="cmi-cd-fact">
                            <span class="cmi-cd-fact-ico"><i class="fa fa-clock-o"></i></span>
                            <div>
                                <small>Intensidad Horaria</small>
                                <strong>{{ (int) $course->duration_hours }} horas · {{ (int) $course->sessions_count }} sesiones</strong>
                            </div>
                        </div>
                        <div class="cmi-cd-fact">
                            <span class="cmi-cd-fact-ico"><i class="fa fa-laptop"></i></span>
                            <div>
                                <small>Modalidad y Nivel</small>
                                <strong>{{ $modMeta['label'] }} · {{ $course->levelLabel() }}</strong>
                            </div>
                        </div>
                        <div class="cmi-cd-fact">
                            <span class="cmi-cd-fact-ico"><i class="fa fa-calendar"></i></span>
                            <div>
                                <small>Fecha de Inicio</small>
                                <strong>{{ $course->start_date ? $course->start_date->format('d/m/Y') : 'Acceso / Inicio Flexible' }}</strong>
                            </div>
                        </div>
                        <div class="cmi-cd-fact">
                            <span class="cmi-cd-fact-ico"><i class="fa fa-calendar-check-o"></i></span>
                            <div>
                                <small>Horario</small>
                                <strong>{{ $course->schedule_text ?: 'Por confirmar con cohorte' }}</strong>
                            </div>
                        </div>
                        <div class="cmi-cd-fact">
                            <span class="cmi-cd-fact-ico"><i class="fa fa-map-marker"></i></span>
                            <div>
                                <small>Lugar / Plataforma</small>
                                <strong>{{ $course->location ?: 'Sede Ibagué / Zoom en Vivo' }}</strong>
                            </div>
                        </div>
                        <div class="cmi-cd-fact">
                            <span class="cmi-cd-fact-ico"><i class="fa fa-certificate"></i></span>
                            <div>
                                <small>Certificación</small>
                                <strong>{{ $course->certificate_included === 'Si' ? ($course->certificate_hours_label ?: 'Incluida con QR verificable') : 'Constancia de asistencia' }}</strong>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- DESCRIPCIÓN Y PÚBLICO OBJETIVO --}}
                <section class="cmi-cd-card">
                    <h2 class="cmi-cd-sec-title">
                        <span><i class="fa fa-info-circle"></i> Acerca de este Programa</span>
                    </h2>
                    <div class="cmi-cd-rich">
                        {!! $course->description ?: '<p>' . e($course->summary) . '</p>' !!}
                    </div>
                    @if($course->target_audience)
                        <div class="cmi-cd-target-box">
                            <strong><i class="fa fa-users"></i> ¿A quién está dirigido?</strong><br>
                            {{ $course->target_audience }}
                        </div>
                    @endif
                </section>

                {{-- OBJETIVOS DE APRENDIZAJE --}}
                @if(count($objectives) > 0)
                    <section class="cmi-cd-card">
                        <h2 class="cmi-cd-sec-title">
                            <span><i class="fa fa-bullseye"></i> ¿Qué aprenderás en este curso?</span>
                        </h2>
                        <div class="cmi-cd-check-grid">
                            @foreach($objectives as $obj)
                                <div class="cmi-cd-check-item">
                                    <i class="fa fa-check-circle"></i>
                                    <span>{{ is_array($obj) ? ($obj['text'] ?? '') : $obj }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- PLAN DE ESTUDIOS / TEMARIO --}}
                @if(count($syllabus) > 0)
                    <section class="cmi-cd-card">
                        <h2 class="cmi-cd-sec-title">
                            <span><i class="fa fa-list-alt"></i> Plan de Estudios ({{ count($syllabus) }} módulos)</span>
                            <button type="button" id="cmiToggleAllModules" style="border:1px solid #cbd5e1;background:#f8fafc;color:#334155;border-radius:8px;padding:5px 11px;font-size:11.8px;font-weight:700;cursor:pointer;">
                                Expandir todo
                            </button>
                        </h2>
                        <div id="cmiSyllabusList">
                            @foreach($syllabus as $sIdx => $mod)
                                @php
                                    $mTitle = $mod['module_title'] ?? ('Módulo ' . ($sIdx + 1));
                                    $mHours = $mod['hours'] ?? null;
                                    $mTopics = isset($mod['topics']) && is_array($mod['topics']) ? $mod['topics'] : [];
                                @endphp
                                <div class="cmi-cd-mod-item {{ $sIdx === 0 ? 'is-open' : '' }}">
                                    <button type="button" class="cmi-cd-mod-head" data-mod-toggle>
                                        <span>{{ $mTitle }}</span>
                                        <span style="display:inline-flex;align-items:center;gap:8px;">
                                            @if($mHours)
                                                <span class="cmi-cd-mod-hrs">{{ $mHours }} h</span>
                                            @endif
                                            <i class="fa fa-chevron-down cmi-cd-mod-chevron"></i>
                                        </span>
                                    </button>
                                    @if(count($mTopics) > 0)
                                        <div class="cmi-cd-mod-body">
                                            <ul>
                                                @foreach($mTopics as $topic)
                                                    <li>{{ $topic }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- MATERIALES Y ENTREGABLES --}}
                @if(count($materials) > 0 || $brochureUrl)
                    <section class="cmi-cd-card">
                        <h2 class="cmi-cd-sec-title">
                            <span><i class="fa fa-folder-open"></i> Materiales y Beneficios Incluidos</span>
                            @if($brochureUrl)
                                <a href="{{ $brochureUrl }}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:9px;background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;font-size:12px;font-weight:800;text-decoration:none;">
                                    <i class="fa fa-file-pdf-o"></i> Descargar Brochure PDF
                                </a>
                            @endif
                        </h2>
                        @if(count($materials) > 0)
                            <div class="cmi-cd-check-grid">
                                @foreach($materials as $mat)
                                    <div class="cmi-cd-check-item">
                                        <i class="fa fa-gift" style="color:#1b5e20;"></i>
                                        <span>{{ is_array($mat) ? ($mat['text'] ?? '') : $mat }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif

                {{-- MARCO LEGAL COLOMBIANO --}}
                @if(count($legalItems) > 0)
                    <section class="cmi-cd-card">
                        <h2 class="cmi-cd-sec-title">
                            <span><i class="fa fa-balance-scale"></i> Marco Normativo Colombiano Aplicado</span>
                        </h2>
                        <div class="cmi-cd-law-grid">
                            @foreach($legalItems as $law)
                                <div class="cmi-cd-law-box">
                                    <strong>{{ $law['law'] ?? 'Normativa vigente' }}</strong>
                                    <span>{{ $law['title'] ?? '' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- DOCENTE / CONFERENCISTA --}}
                @if($course->instructor_name)
                    <section class="cmi-cd-card">
                        <h2 class="cmi-cd-sec-title">
                            <span><i class="fa fa-user-circle"></i> Docente / Conferencista Principal</span>
                        </h2>
                        <div class="cmi-cd-inst-box">
                            <div class="cmi-cd-inst-avatar">{{ $instInitials }}</div>
                            <div>
                                <h3 style="margin:0 0 4px;font-size:17px;font-weight:900;color:#0f172a;">{{ $course->instructor_name }}</h3>
                                @if($course->instructor_title)
                                    <div style="font-size:13px;font-weight:700;color:#15803d;margin-bottom:8px;">{{ $course->instructor_title }}</div>
                                @endif
                                @if($course->instructor_bio)
                                    <p style="margin:0;font-size:13.6px;line-height:1.6;color:#475569;">{{ $course->instructor_bio }}</p>
                                @endif
                            </div>
                        </div>
                    </section>
                @endif

                {{-- PREGUNTAS FRECUENTES --}}
                @if(count($faqs) > 0)
                    <section class="cmi-cd-card">
                        <h2 class="cmi-cd-sec-title">
                            <span><i class="fa fa-question-circle"></i> Preguntas Frecuentes del Programa</span>
                        </h2>
                        @foreach($faqs as $fIdx => $fq)
                            <div class="cmi-cd-mod-item {{ $fIdx === 0 ? 'is-open' : '' }}">
                                <button type="button" class="cmi-cd-mod-head" data-mod-toggle>
                                    <span>{{ $fq['q'] ?? '' }}</span>
                                    <i class="fa fa-chevron-down cmi-cd-mod-chevron"></i>
                                </button>
                                <div class="cmi-cd-mod-body" style="font-size:13.6px;line-height:1.6;color:#334155;">
                                    {{ $fq['a'] ?? '' }}
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endif
            </div>

            {{-- COLUMNA DERECHA STICKY: INVERSIÓN + FORMULARIO DE INSCRIPCIÓN --}}
            <aside class="cmi-cd-sidebar" id="inscripcion">
                <div class="cmi-cd-enroll-card">
                    <div class="cmi-cd-price-header">
                        <div class="cmi-cd-price-lbl">Inversión Académica</div>
                        <div>
                            <span class="cmi-cd-price-big">{{ $course->formattedPrice() }}</span>
                            @if($course->hasPromo())
                                <span class="cmi-cd-price-strike">{{ $course->formattedRegularPrice() }}</span>
                            @endif
                        </div>
                        @if($course->price_note)
                            <div class="cmi-cd-price-note"><i class="fa fa-tag"></i> {{ $course->price_note }}</div>
                        @endif
                        @if($cap > 0)
                            <div class="cmi-cd-seats-bar">
                                <div class="cmi-cd-seats-fill" style="width:{{ $fillPct }}%;"></div>
                            </div>
                            <div class="cmi-cd-seats-txt">
                                <span><i class="fa fa-users"></i> {{ $enrolledCount }} inscritos</span>
                                <span>{{ $remSeats > 0 ? $remSeats . ' cupos disponibles' : 'Cupos agotados' }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="cmi-cd-form-body">
                        <h3 class="cmi-cd-form-title">
                            <i class="fa fa-pencil-square-o" style="color:#1b5e20;"></i> Inscríbete en Línea
                        </h3>

                        @if($course->isFull())
                            <div style="padding:14px;border-radius:12px;background:#fef3c7;border:1px solid #fcd34d;color:#92400e;font-size:13px;line-height:1.5;margin-bottom:14px;">
                                <strong>Cupos completos para esta cohorte.</strong> Escríbenos por WhatsApp para reservarte cupo prioritario en la próxima apertura.
                            </div>
                            <a href="{{ $waAskUrl }}" target="_blank" rel="noopener noreferrer" class="cmi-cd-submit-btn" style="text-decoration:none;background:#16a34a;">
                                <i class="fa fa-whatsapp"></i> Lista Prioritaria por WhatsApp
                            </a>
                        @else
                            <form method="POST" action="{{ route('frontoffice.cursos.enroll', $course->slug) }}">
                                @csrf
                                @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'course_enroll_' . $course->id])

                                <div class="cmi-cd-fg">
                                    <label for="enrollFullName">Nombre Completo (como aparecerá en el certificado) *</label>
                                    @php
                                        $__prefillName = auth()->check()
                                            ? (auth()->user()->fullname ?: trim((auth()->user()->name ?? '') . ' ' . (auth()->user()->last_name ?? '')))
                                            : '';
                                        $__prefillDoc = auth()->check()
                                            ? (auth()->user()->document ?? auth()->user()->document_number ?? '')
                                            : '';
                                        $__prefillPhone = auth()->check()
                                            ? (auth()->user()->phone ?? auth()->user()->movil ?? '')
                                            : '';
                                    @endphp
                                    <input type="text" id="enrollFullName" name="full_name" class="cmi-cd-input" required minlength="3" maxlength="180" value="{{ old('full_name', $__prefillName) }}" placeholder="Ej: Laura Camila Gómez Rojas">
                                </div>

                                <div class="cmi-cd-row-2">
                                    <div class="cmi-cd-fg">
                                        <label for="enrollDocType">Tipo Doc.</label>
                                        <select id="enrollDocType" name="document_type" class="cmi-cd-select cmi-native-select" data-native-select="true">
                                            @foreach(['C.C.', 'C.E.', 'NIT', 'Pasaporte'] as $dt)
                                                <option value="{{ $dt }}" {{ old('document_type', 'C.C.') === $dt ? 'selected' : '' }}>{{ $dt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="cmi-cd-fg">
                                        <label for="enrollDocNum">Número de Documento *</label>
                                        <input type="text" id="enrollDocNum" name="document_number" class="cmi-cd-input" required minlength="4" maxlength="40" value="{{ old('document_number', $__prefillDoc) }}" placeholder="Ej: 1110520340">
                                    </div>
                                </div>

                                <div class="cmi-cd-fg">
                                    <label for="enrollEmail">Correo Electrónico *</label>
                                    <input type="email" id="enrollEmail" name="email" class="cmi-cd-input" required maxlength="160" value="{{ old('email', auth()->check() ? auth()->user()->email : '') }}" placeholder="tu.correo@ejemplo.com">
                                </div>

                                <div class="cmi-cd-fg">
                                    <label for="enrollPhone">Celular / WhatsApp *</label>
                                    <input type="tel" id="enrollPhone" name="phone" class="cmi-cd-input" required minlength="7" maxlength="40" value="{{ old('phone', $__prefillPhone) }}" placeholder="Ej: 320 305 2255">
                                </div>

                                <div class="cmi-cd-row-2">
                                    <div class="cmi-cd-fg">
                                        <label for="enrollCity">Ciudad</label>
                                        <input type="text" id="enrollCity" name="city" class="cmi-cd-input" maxlength="100" value="{{ old('city', 'Ibagué') }}" placeholder="Ibagué">
                                    </div>
                                    <div class="cmi-cd-fg">
                                        <label for="enrollRole">Empresa / Perfil</label>
                                        <input type="text" id="enrollRole" name="company_or_role" class="cmi-cd-input" maxlength="160" value="{{ old('company_or_role') }}" placeholder="Ej: Admin P.H. / Agente">
                                    </div>
                                </div>

                                @if($course->modality === 'hibrido')
                                    <div class="cmi-cd-fg">
                                        <label for="enrollModChoice">¿Cómo prefieres asistir?</label>
                                        <select id="enrollModChoice" name="modality_choice" class="cmi-cd-select cmi-native-select" data-native-select="true">
                                            <option value="presencial" {{ old('modality_choice') === 'presencial' ? 'selected' : '' }}>Presencial (Sede Ibagué)</option>
                                            <option value="virtual_en_vivo" {{ old('modality_choice', 'virtual_en_vivo') === 'virtual_en_vivo' ? 'selected' : '' }}>Virtual en Vivo (Zoom / Meet)</option>
                                        </select>
                                    </div>
                                @else
                                    <input type="hidden" name="modality_choice" value="{{ $course->modality }}">
                                @endif

                                <div class="cmi-cd-fg">
                                    <label for="enrollNotes">Comentarios o inquietudes (opcional)</label>
                                    <textarea id="enrollNotes" name="notes" rows="2" class="cmi-cd-textarea" maxlength="800" placeholder="Cuéntanos si requieres factura electrónica o inscripción grupal...">{{ old('notes') }}</textarea>
                                </div>

                                <label class="cmi-cd-habeas">
                                    <input type="checkbox" name="accepted_habeas_data" value="1" required {{ old('accepted_habeas_data') ? 'checked' : '' }}>
                                    <span>
                                        Autorizo de manera previa, expresa e informada a <strong>Consulta Mis Inmuebles S.A.S.</strong> para el tratamiento de mis datos personales con fines académicos, administrativos y de emisión de certificados conforme a la <strong>Ley 1581 de 2012</strong> y la <a href="{{ url('proteccion-de-datos') }}" target="_blank" rel="noopener">Política de Protección de Datos</a> (<a href="{{ $habeasPdfUrl }}" target="_blank" rel="noopener">PDF</a>).
                                    </span>
                                </label>

                                <button type="submit" class="cmi-cd-submit-btn">
                                    <i class="fa fa-check-circle"></i>
                                    {{ $course->isFree() ? 'Reservar mi Cupo Gratuito' : 'Enviar Inscripción y Apartar Cupo' }}
                                </button>
                            </form>
                        @endif

                        <div class="cmi-cd-side-links">
                            <a href="{{ $waAskUrl }}" target="_blank" rel="noopener noreferrer" class="cmi-cd-wa-btn">
                                <i class="fa fa-whatsapp"></i> Consultar asesor por WhatsApp
                            </a>
                            <a href="{{ route('frontoffice.cursos.verify_certificate') }}" style="text-align:center;font-size:12.4px;font-weight:700;color:#475569;text-decoration:none;padding:4px 0;">
                                <i class="fa fa-qrcode" style="color:#1b5e20;"></i> ¿Ya cursaste? Verifica tu certificado aquí
                            </a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- CURSOS RELACIONADOS --}}
        @if($relatedCourses->count() > 0)
            <section style="margin-top:16px;">
                <h2 class="cmi-cd-sec-title">
                    <span><i class="fa fa-graduation-cap"></i> Otros Programas de Nuestra Academia</span>
                    <a href="{{ route('frontoffice.cursos.index') }}" style="font-size:13px;font-weight:800;color:#1b5e20;text-decoration:none;">
                        Ver catálogo completo <i class="fa fa-arrow-right"></i>
                    </a>
                </h2>
                <div class="cmi-cd-rel-grid">
                    @foreach($relatedCourses as $rel)
                        <a href="{{ route('frontoffice.cursos.show', $rel->slug) }}" class="cmi-cd-rel-card">
                            <img src="{{ $rel->imageUrl() }}" alt="{{ $rel->title }}" loading="lazy">
                            <div class="cmi-cd-rel-body">
                                <div style="font-size:11px;font-weight:800;color:#64748b;margin-bottom:4px;">{{ $rel->typeLabel() }} · {{ (int) $rel->duration_hours }} h</div>
                                <h4>{{ \Illuminate\Support\Str::limit($rel->title, 78) }}</h4>
                                <div class="cmi-cd-rel-meta">{{ $rel->formattedPrice() }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>

<script>
(function () {
    document.querySelectorAll('[data-mod-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('.cmi-cd-mod-item');
            if (item) item.classList.toggle('is-open');
        });
    });
    var toggleAllBtn = document.getElementById('cmiToggleAllModules');
    if (toggleAllBtn) {
        toggleAllBtn.addEventListener('click', function () {
            var list = document.getElementById('cmiSyllabusList');
            if (!list) return;
            var items = list.querySelectorAll('.cmi-cd-mod-item');
            var anyClosed = false;
            items.forEach(function (it) { if (!it.classList.contains('is-open')) anyClosed = true; });
            items.forEach(function (it) { it.classList.toggle('is-open', anyClosed); });
            toggleAllBtn.textContent = anyClosed ? 'Contraer todo' : 'Expandir todo';
        });
    }
})();
</script>
@endsection
