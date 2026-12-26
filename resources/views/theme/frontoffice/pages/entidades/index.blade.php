@extends('theme.frontoffice.layouts.template')

@section('title', 'Directorio de Entidades Inmobiliarias de Colombia: Notarías, Curadurías, ORIP y Casas de Justicia | ' . config('app.name'))
@section('meta_description', 'Consulta el directorio actualizado de entidades inmobiliarias en Colombia por departamento y ciudad: Notarías con Notario titular, Curadurías Urbanas con Curador, Oficinas de Registro ORIP, Casas de Justicia, Catastro IGAC, Lonjas de Propiedad Raíz y Servicios Públicos.')
@section('meta_keywords', 'directorio notarias Colombia, notarias Ibague notarios, curadurias urbanas Colombia, curadores urbanos Ibague Bogota Medellin Cali, ORIP registro instrumentos publicos, casas de justicia Colombia, IGAC catastro, lonjas propiedad raiz, entidades inmobiliarias Colombia')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-servicios.jpg')
@section('meta_image_alt', 'Directorio Nacional de Entidades Inmobiliarias — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @php
        $dirSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Directorio Nacional de Entidades Inmobiliarias de Colombia',
            'description' => 'Directorio interactivo y actualizado de notarías, curadurías urbanas, oficinas de registro ORIP, casas de justicia, catastro, lonjas y empresas de servicios públicos por departamento y ciudad en Colombia.',
            'url' => url('entidades'),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Consulta Mis Inmuebles S.A.S.',
                'url' => 'https://consultamisinmuebles.com',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($dirSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    <style>
        .cmi-dir-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 22px;
        }
        .cmi-dir-kpi {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(134, 239, 172, 0.28);
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            backdrop-filter: blur(6px);
        }
        .cmi-dir-kpi-ico {
            width: 44px; height: 44px; border-radius: 12px;
            background: linear-gradient(135deg, rgba(110, 176, 79, 0.35), rgba(245, 196, 81, 0.25));
            color: #fde68a;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 19px; flex-shrink: 0;
        }
        .cmi-dir-kpi-val { font-size: 23px; font-weight: 900; color: #ffffff; line-height: 1.1; }
        .cmi-dir-kpi-lbl { font-size: 11.8px; color: #cbd5e1; font-weight: 600; margin-top: 2px; }

        .cmi-dir-shell {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 22px 24px;
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.07);
            margin-top: -24px;
            position: relative;
            z-index: 3;
        }

        /* Pills de Categorías */
        .cmi-dir-pills-head {
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; flex-wrap: wrap; margin-bottom: 12px;
        }
        .cmi-dir-pills-title {
            font-size: 13px; font-weight: 800; color: #0f3d21;
            text-transform: uppercase; letter-spacing: 0.05em;
            display: inline-flex; align-items: center; gap: 7px;
        }
        .cmi-dir-pills {
            display: flex; flex-wrap: wrap; gap: 8px;
            margin-bottom: 18px; padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .cmi-cat-pill {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 7px 13px; border-radius: 999px;
            border: 1.5px solid #e2e8f0; background: #f8fafc;
            color: #1e293b; font-size: 12.4px; font-weight: 700;
            cursor: pointer; transition: all 0.18s ease;
        }
        .cmi-cat-pill:hover {
            border-color: #15803d; background: #f0fdf4; color: #14532d;
            transform: translateY(-1px);
        }
        .cmi-cat-pill.is-active {
            background: linear-gradient(135deg, #0f3d21, #15803d);
            border-color: #0f3d21; color: #ffffff !important;
            box-shadow: 0 6px 16px rgba(21, 128, 61, 0.25);
        }
        .cmi-cat-pill .cmi-pill-badge {
            padding: 1px 7px; border-radius: 999px; font-size: 11px; font-weight: 800;
            background: rgba(15, 23, 42, 0.08); color: #334155;
        }
        .cmi-cat-pill.is-active .cmi-pill-badge {
            background: rgba(255, 255, 255, 0.22); color: #ffffff;
        }

        /* Barra de filtros geográficos */
        .cmi-dir-filters {
            display: grid;
            grid-template-columns: 1fr 1fr 1.25fr auto;
            gap: 12px;
            align-items: end;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }
        .cmi-dir-fgroup label {
            display: block; font-size: 11.5px; font-weight: 800; color: #334155;
            text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 5px;
        }
        .cmi-dir-select, .cmi-dir-search-inp {
            width: 100%; height: 42px; border-radius: 10px;
            border: 1.5px solid #cbd5e1; background: #ffffff;
            color: #0f172a; font-size: 13.5px; font-weight: 600;
            padding: 0 12px; transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-dir-select:focus, .cmi-dir-search-inp:focus {
            outline: none; border-color: #15803d;
            box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.14);
        }
        .cmi-dir-reset-btn {
            height: 42px; padding: 0 16px; border-radius: 10px;
            border: 1px solid #cbd5e1; background: #ffffff; color: #1e293b;
            font-size: 13px; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; gap: 6px;
            white-space: nowrap; transition: all 0.18s ease;
        }
        .cmi-dir-reset-btn:hover {
            background: #0f3d21; border-color: #0f3d21; color: #ffffff;
        }

        /* Estilo Premium de DataTable en Frontend */
        #cmiPublicEntities_wrapper .dt-buttons {
            display: flex !important; flex-wrap: wrap; gap: 7px;
            margin-bottom: 14px; float: none !important;
        }
        #cmiPublicEntities_wrapper .dt-button {
            border-radius: 9px !important;
            padding: 7px 13px !important;
            font-size: 12.2px !important;
            font-weight: 700 !important;
            border: none !important;
            display: inline-flex !important;
            align-items: center; gap: 6px;
            background-image: none !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08) !important;
            transition: transform 0.15s ease, filter 0.15s ease !important;
            line-height: 1.3 !important;
            margin: 0 !important;
        }
        #cmiPublicEntities_wrapper .dt-button:hover {
            transform: translateY(-1px); filter: brightness(1.07);
        }
        #cmiPublicEntities_wrapper .dt-button.cmi-dt-pdf { background: #dc2626 !important; color: #ffffff !important; }
        #cmiPublicEntities_wrapper .dt-button.cmi-dt-excel { background: #15803d !important; color: #ffffff !important; }
        #cmiPublicEntities_wrapper .dt-button.cmi-dt-csv { background: #0f766e !important; color: #ffffff !important; }
        #cmiPublicEntities_wrapper .dt-button.cmi-dt-print { background: #1e293b !important; color: #ffffff !important; }
        #cmiPublicEntities_wrapper .dt-button.cmi-dt-copy { background: #4f46e5 !important; color: #ffffff !important; }
        #cmiPublicEntities_wrapper .dt-button.cmi-dt-reload { background: #0284c7 !important; color: #ffffff !important; }
        #cmiPublicEntities_wrapper .dt-button.buttons-collection,
        #cmiPublicEntities_wrapper .dt-button.buttons-colvis,
        #cmiPublicEntities_wrapper .dt-button.buttons-page-length {
            background: #ffffff !important; color: #0f172a !important;
            border: 1.5px solid #cbd5e1 !important;
        }
        #cmiPublicEntities_wrapper .dataTables_filter {
            display: none !important; /* Usamos nuestro buscador integrado arriba */
        }
        #cmiPublicEntities {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: 100% !important;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }
        #cmiPublicEntities thead th {
            background: linear-gradient(135deg, #0b2e19, #155e2c) !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 800 !important;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 13px 12px !important;
            border-bottom: none !important;
            white-space: nowrap;
        }
        #cmiPublicEntities tbody td {
            padding: 12px !important;
            vertical-align: top !important;
            border-bottom: 1px solid #f1f5f9 !important;
            font-size: 13px;
            color: #1e293b;
        }
        #cmiPublicEntities tbody tr:hover td {
            background: #f0fdf4 !important;
        }
        .cmi-ent-name {
            font-weight: 800; color: #0f172a; font-size: 13.8px; line-height: 1.3;
        }
        .cmi-ent-ver {
            display: inline-flex; align-items: center; gap: 3px;
            margin-left: 6px; padding: 1px 7px; border-radius: 999px;
            background: #dcfce7; color: #166534; font-size: 10.2px; font-weight: 800;
            vertical-align: middle;
        }
        .cmi-ent-addr {
            font-size: 12px; color: #475569; margin-top: 4px; line-height: 1.4;
        }
        .cmi-ent-rep-name {
            font-weight: 800; color: #0f3d21; font-size: 13px; line-height: 1.3;
        }
        .cmi-ent-rep-title {
            display: inline-block; margin-top: 3px; padding: 2px 8px;
            border-radius: 6px; background: #f1f5f9; color: #475569;
            font-size: 11px; font-weight: 700;
        }
        .cmi-ent-cat-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 999px;
            font-size: 11.5px; font-weight: 800; white-space: nowrap;
        }
        .cmi-ent-contact-line {
            font-size: 12.2px; color: #1e293b; margin-bottom: 3px; line-height: 1.35;
        }
        .cmi-ent-contact-line a {
            color: #15803d; font-weight: 700; text-decoration: none;
        }
        .cmi-ent-contact-line a:hover { text-decoration: underline; }
        .cmi-ent-act-group {
            display: flex; flex-wrap: wrap; gap: 5px;
        }
        .cmi-ent-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 5px;
            padding: 6px 10px; border-radius: 8px; font-size: 11.6px; font-weight: 700;
            border: none; cursor: pointer; text-decoration: none !important;
            transition: transform 0.14s ease, filter 0.14s ease;
            white-space: nowrap;
        }
        .cmi-ent-btn:hover { transform: translateY(-1px); filter: brightness(1.07); }
        .cmi-ent-btn.is-detail { background: #0f3d21; color: #ffffff !important; }
        .cmi-ent-btn.is-map { background: #0369a1; color: #ffffff !important; }
        .cmi-ent-btn.is-wa { background: #16a34a; color: #ffffff !important; }
        .cmi-ent-btn.is-web { background: #475569; color: #ffffff !important; }

        /* Paginación DataTable */
        #cmiPublicEntities_wrapper .dataTables_paginate {
            margin-top: 14px;
        }
        #cmiPublicEntities_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important;
            font-weight: 700 !important;
            font-size: 12.5px !important;
            padding: 6px 11px !important;
            border: 1px solid #e2e8f0 !important;
            margin: 0 2px !important;
        }
        #cmiPublicEntities_wrapper .dataTables_paginate .paginate_button.current,
        #cmiPublicEntities_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #15803d !important; color: #ffffff !important; border-color: #15803d !important;
        }
        #cmiPublicEntities_wrapper .dataTables_info {
            font-size: 12.5px; color: #475569; font-weight: 600; padding-top: 16px;
        }

        /* Modal Detalle de Entidad */
        .cmi-emodal-backdrop {
            position: fixed; inset: 0; z-index: 99990;
            background: rgba(7, 25, 16, 0.72);
            backdrop-filter: blur(4px);
            display: none; align-items: center; justify-content: center;
            padding: 18px;
        }
        .cmi-emodal-backdrop.is-open { display: flex; }
        .cmi-emodal-box {
            background: #ffffff; border-radius: 20px; width: 100%; max-width: 780px;
            max-height: 90vh; overflow-y: auto;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.35);
            animation: cmiModalIn 0.2s ease;
        }
        @keyframes cmiModalIn {
            from { opacity: 0; transform: translateY(14px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .cmi-emodal-head {
            background: linear-gradient(135deg, #071f11, #14532d);
            color: #ffffff; padding: 20px 24px;
            display: flex; align-items: flex-start; justify-content: space-between; gap: 14px;
        }
        .cmi-emodal-close {
            width: 36px; height: 36px; border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.12); color: #ffffff;
            font-size: 18px; cursor: pointer; flex-shrink: 0;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .cmi-emodal-close:hover { background: rgba(255, 255, 255, 0.24); }
        .cmi-emodal-body { padding: 22px 24px; }
        .cmi-emodal-rep {
            display: flex; align-items: center; gap: 12px;
            padding: 13px 16px; border-radius: 12px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
            margin-bottom: 16px;
        }
        .cmi-emodal-rep-ico {
            width: 42px; height: 42px; border-radius: 11px;
            background: #15803d; color: #ffffff;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .cmi-emodal-grid {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px; margin-bottom: 16px;
        }
        .cmi-emodal-item {
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 11px; padding: 11px 13px;
        }
        .cmi-emodal-item small {
            display: block; font-size: 10.8px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.04em; color: #64748b;
            margin-bottom: 3px;
        }
        .cmi-emodal-item div { font-size: 13.2px; font-weight: 700; color: #0f172a; word-break: break-word; }
        .cmi-emodal-desc {
            font-size: 13.5px; line-height: 1.65; color: #334155;
            background: #ffffff; border-left: 4px solid #6eb04f;
            padding: 10px 14px; margin-bottom: 16px;
        }
        .cmi-emodal-map {
            border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;
            margin-bottom: 16px;
        }
        .cmi-emodal-actions {
            display: flex; flex-wrap: wrap; gap: 9px; justify-content: flex-end;
        }

        /* CTA Inferior */
        .cmi-dir-cta {
            margin-top: 26px;
            background: linear-gradient(135deg, #071e11 0%, #14532d 100%);
            border-radius: 18px;
            padding: 26px 28px;
            color: #ffffff;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px; flex-wrap: wrap;
        }
        .cmi-dir-cta h3 { margin: 0 0 6px !important; color: #ffffff !important; font-size: 20px !important; font-weight: 800 !important; }
        .cmi-dir-cta p { margin: 0 !important; color: #d1fae5 !important; font-size: 13.8px; max-width: 680px; }
        .cmi-dir-cta-btns { display: flex; gap: 10px; flex-wrap: wrap; }
        .cmi-dir-cta-btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 11px 18px; border-radius: 11px; font-size: 13.5px; font-weight: 800;
            text-decoration: none !important;
        }
        .cmi-dir-cta-btn.is-wa { background: #22c55e; color: #ffffff !important; }
        .cmi-dir-cta-btn.is-ghost { background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.3); color: #ffffff !important; }

        @media (max-width: 1024px) {
            .cmi-dir-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .cmi-dir-filters { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .cmi-dir-kpis { grid-template-columns: 1fr 1fr; gap: 10px; }
            .cmi-dir-filters { grid-template-columns: 1fr; }
            .cmi-dir-shell { padding: 14px; }
            .cmi-emodal-grid { grid-template-columns: 1fr; }
        }
    </style>
@endsection

@section('content')
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div class="cmi-mod-breadcrumb">
                    <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                    <span>/</span>
                    <span>Directorio de Entidades Inmobiliarias</span>
                </div>
                <span class="cmi-mod-kicker">
                    <i class="fa fa-university"></i> Directorio Nacional Actualizado · Colombia
                </span>
                <h1>Entidades para la <span>Gestión Inmobiliaria</span> en Colombia</h1>
                <p>
                    Consulta en un solo lugar las <strong>Notarías</strong> (con Notario titular), <strong>Curadurías Urbanas</strong> (con Curador),
                    <strong>Oficinas de Registro ORIP</strong>, <strong>Casas de Justicia</strong>, <strong>IGAC / Catastro</strong>, <strong>Lonjas de Propiedad Raíz</strong>,
                    <strong>Cámaras de Comercio</strong> y <strong>Empresas de Servicios Públicos</strong> por departamento y ciudad, listas para filtrar, ubicar en mapa o exportar a PDF y Excel.
                </p>

                <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px;">
                    <a href="{{ route('frontoffice.catalogo.entidades') }}#page/1" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:11px;background:linear-gradient(135deg,#f5c451,#d97706);color:#0f172a !important;font-size:13.2px;font-weight:800;text-decoration:none;box-shadow:0 8px 20px rgba(245,196,81,0.28);">
                        <i class="fa fa-book"></i> Abrir Catálogo Flipbook 3D
                    </a>
                    <a href="{{ route('frontoffice.catalogo.entidades', ['departamento' => '73']) }}#page/1" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:11px;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.3);color:#ffffff !important;font-size:13px;font-weight:700;text-decoration:none;">
                        <i class="fa fa-map-marker"></i> Flipbook 3D · Tolima / Ibagué
                    </a>
                </div>

                <div class="cmi-dir-kpis">
                    <div class="cmi-dir-kpi">
                        <span class="cmi-dir-kpi-ico"><i class="fa fa-building"></i></span>
                        <div>
                            <div class="cmi-dir-kpi-val">{{ $totalEntities ?? 0 }}</div>
                            <div class="cmi-dir-kpi-lbl">Entidades Verificadas</div>
                        </div>
                    </div>
                    <div class="cmi-dir-kpi">
                        <span class="cmi-dir-kpi-ico"><i class="fa fa-th-list"></i></span>
                        <div>
                            <div class="cmi-dir-kpi-val">{{ $totalCategories ?? 0 }}</div>
                            <div class="cmi-dir-kpi-lbl">Categorías Oficiales</div>
                        </div>
                    </div>
                    <div class="cmi-dir-kpi">
                        <span class="cmi-dir-kpi-ico"><i class="fa fa-map-o"></i></span>
                        <div>
                            <div class="cmi-dir-kpi-val">{{ $totalStates ?? 0 }}</div>
                            <div class="cmi-dir-kpi-lbl">Departamentos</div>
                        </div>
                    </div>
                    <div class="cmi-dir-kpi">
                        <span class="cmi-dir-kpi-ico"><i class="fa fa-map-marker"></i></span>
                        <div>
                            <div class="cmi-dir-kpi-val">{{ $totalCities ?? 0 }}</div>
                            <div class="cmi-dir-kpi-lbl">Ciudades Cubiertas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-fluid" style="padding-bottom:50px;">
        <div class="cmi-dir-shell">
            {{-- PILLS DE CATEGORÍAS --}}
            <div class="cmi-dir-pills-head">
                <span class="cmi-dir-pills-title">
                    <i class="fa fa-filter"></i> Filtrar por Categoría de Entidad
                </span>
                <span id="cmiDirResultBadge" style="font-size:12.5px;font-weight:700;color:#15803d;">
                    Mostrando {{ $totalEntities ?? 0 }} entidades
                </span>
            </div>

            <div class="cmi-dir-pills" id="cmiDirCategoryPills">
                <button type="button" class="cmi-cat-pill is-active" data-cat="">
                    <i class="fa fa-globe"></i> Todas
                    <span class="cmi-pill-badge">{{ $totalEntities ?? 0 }}</span>
                </button>
                @foreach($categories as $cat)
                    <button type="button" class="cmi-cat-pill" data-cat="{{ $cat->id }}">
                        <i class="fa {{ $cat->resolvedFontAwesomeIcon() }}"></i>
                        {{ $cat->name }}
                        <span class="cmi-pill-badge">{{ $cat->entities_count }}</span>
                    </button>
                @endforeach
            </div>

            {{-- FILTROS GEOGRÁFICOS Y BUSCADOR --}}
            <div class="cmi-dir-filters">
                <div class="cmi-dir-fgroup">
                    <label for="cmiDirState"><i class="fa fa-map"></i> Departamento</label>
                    <select id="cmiDirState" class="cmi-dir-select">
                        <option value="">Todos los departamentos ({{ $totalStates ?? 0 }})</option>
                        @foreach($states as $st)
                            <option value="{{ $st->state_code }}">{{ $st->state_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-dir-fgroup">
                    <label for="cmiDirCity"><i class="fa fa-map-marker"></i> Ciudad / Municipio</label>
                    <select id="cmiDirCity" class="cmi-dir-select">
                        <option value="">Todas las ciudades ({{ $totalCities ?? 0 }})</option>
                        @foreach($cities as $ct)
                            <option value="{{ $ct->city_code }}" data-state="{{ $ct->state_code }}">{{ $ct->city_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-dir-fgroup">
                    <label for="cmiDirSearch"><i class="fa fa-search"></i> Buscar entidad, notario, curador, dirección o teléfono</label>
                    <input type="text" id="cmiDirSearch" class="cmi-dir-search-inp" placeholder="Ej: Notaría 1 Ibagué, Curaduría, ORIP, Doris Mora, Bogotá, Medellín...">
                </div>

                <div>
                    <button type="button" id="cmiDirReset" class="cmi-dir-reset-btn">
                        <i class="fa fa-refresh"></i> Limpiar
                    </button>
                </div>
            </div>

            {{-- DATATABLE COMPLETO Y RESPONSIVO --}}
            <div style="width:100%;overflow-x:auto;">
                <table id="cmiPublicEntities" class="display responsive" style="width:100%">
                    <thead>
                        <tr>
                            <th>Entidad y Dirección</th>
                            <th>Categoría</th>
                            <th>Representante / Titular</th>
                            <th>Ubicación</th>
                            <th>Contacto y Horario</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        {{-- CTA ASESORÍA INMOBILIARIA Y TRÁMITES --}}
        <div class="cmi-dir-cta">
            <div>
                <h3>¿Necesitas acompañamiento en escrituración, avalúos R.A.A. o estudio de títulos?</h3>
                <p>
                    En <strong>Consulta Mis Inmuebles S.A.S.</strong> gestionamos tus trámites ante Notarías, ORIP, Curadurías Urbanas, IGAC, Catastro y Secretaría de Hacienda en Ibagué, Tolima y toda Colombia.
                </p>
            </div>
            <div class="cmi-dir-cta-btns">
                <a href="{{ route('frontoffice.catalogo.entidades') }}#page/1" target="_blank" rel="noopener" class="cmi-dir-cta-btn is-ghost">
                    <i class="fa fa-book"></i> Ver Catálogo Flipbook 3D
                </a>
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles S.A.S., necesito asesoría con trámites inmobiliarios ante entidades.') }}" target="_blank" rel="noopener" class="cmi-dir-cta-btn is-wa">
                    <i class="fa fa-whatsapp"></i> Asesoría por WhatsApp
                </a>
                <a href="{{ url('servicios') }}" class="cmi-dir-cta-btn is-ghost">
                    <i class="fa fa-briefcase"></i> Ver Nuestros Servicios
                </a>
            </div>
        </div>
    </section>
</div>

{{-- MODAL DETALLE COMPLETO DE LA ENTIDAD --}}
<div id="cmiEntModal" class="cmi-emodal-backdrop" role="dialog" aria-modal="true" aria-labelledby="cmiEntModalTitle">
    <div class="cmi-emodal-box">
        <div class="cmi-emodal-head">
            <div>
                <div id="cmiEntModalCat" style="font-size:11.5px;font-weight:800;color:#fde68a;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:5px;"></div>
                <h3 id="cmiEntModalTitle" style="margin:0;font-size:20px;font-weight:800;color:#ffffff;line-height:1.25;"></h3>
                <div id="cmiEntModalSub" style="font-size:12.5px;color:#cbd5e1;margin-top:4px;"></div>
            </div>
            <button type="button" id="cmiEntModalClose" class="cmi-emodal-close" aria-label="Cerrar">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="cmi-emodal-body">
            <div id="cmiEntModalRepWrap" class="cmi-emodal-rep" style="display:none;">
                <span class="cmi-emodal-rep-ico"><i class="fa fa-id-badge"></i></span>
                <div>
                    <div id="cmiEntModalRepTitle" style="font-size:11px;font-weight:800;text-transform:uppercase;color:#166534;"></div>
                    <div id="cmiEntModalRepName" style="font-size:16px;font-weight:800;color:#0f172a;"></div>
                </div>
            </div>

            <div class="cmi-emodal-grid">
                <div class="cmi-emodal-item">
                    <small><i class="fa fa-map-marker"></i> Ubicación y Dirección</small>
                    <div id="cmiEntModalAddress"></div>
                </div>
                <div class="cmi-emodal-item">
                    <small><i class="fa fa-clock-o"></i> Horario de Atención</small>
                    <div id="cmiEntModalSchedule"></div>
                </div>
                <div class="cmi-emodal-item">
                    <small><i class="fa fa-phone"></i> Teléfono / WhatsApp</small>
                    <div id="cmiEntModalPhones"></div>
                </div>
                <div class="cmi-emodal-item">
                    <small><i class="fa fa-envelope-o"></i> Correo y Sitio Web</small>
                    <div id="cmiEntModalDigital"></div>
                </div>
            </div>

            <div id="cmiEntModalDesc" class="cmi-emodal-desc" style="display:none;"></div>
            <div id="cmiEntModalMap" class="cmi-emodal-map" style="display:none;"></div>

            <div class="cmi-emodal-actions" id="cmiEntModalActions"></div>
        </div>
    </div>
</div>
@endsection

@section('foot')
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript">
    (function ($) {
        var allCitiesMaster = @json($cities);
        var selectedCategory = '';
        var entitiesIndexById = {};

        function esc(str) {
            return String(str == null ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function stripExportHtml(data) {
            var tmp = document.createElement('div');
            tmp.innerHTML = String(data == null ? '' : data);
            return (tmp.textContent || tmp.innerText || '').replace(/\s+/g, ' ').trim();
        }

        var exportOpts = {
            columns: [0, 1, 2, 3, 4],
            format: {
                body: function (data) { return stripExportHtml(data); }
            }
        };

        var table = $('#cmiPublicEntities').DataTable({
            responsive: true,
            processing: true,
            deferRender: true,
            dom: 'Brtip',
            pageLength: 15,
            lengthMenu: [[10, 15, 25, 50, 100, -1], ['10 filas', '15 filas', '25 filas', '50 filas', '100 filas', 'Todas']],
            ajax: {
                url: "{{ route('frontoffice.entidades.data') }}",
                data: function (d) {
                    d.type_entity_id = selectedCategory;
                    d.state_code = $('#cmiDirState').val() || '';
                    d.city_code = $('#cmiDirCity').val() || '';
                },
                dataSrc: function (json) {
                    var rows = (json && Array.isArray(json.data)) ? json.data : [];
                    entitiesIndexById = {};
                    rows.forEach(function (r) { entitiesIndexById[r.id] = r; });
                    $('#cmiDirResultBadge').text('Mostrando ' + rows.length + ' ' + (rows.length === 1 ? 'entidad verificada' : 'entidades verificadas'));
                    return rows;
                }
            },
            columns: [
                {
                    data: 'name',
                    render: function (data, type, row) {
                        if (type !== 'display') {
                            return [row.name, row.nit ? 'NIT ' + row.nit : '', row.address].filter(Boolean).join(' - ');
                        }
                        var nit = row.nit ? '<span style="display:inline-block;margin-left:6px;font-size:11px;color:#64748b;font-weight:700;">NIT ' + esc(row.nit) + '</span>' : '';
                        var addr = row.address ? '<div class="cmi-ent-addr"><i class="fa fa-map-marker" style="color:#15803d;margin-right:4px;"></i>' + esc(row.address) + '</div>' : '';
                        return '<div class="cmi-ent-name">' + esc(row.name) + '<span class="cmi-ent-ver"><i class="fa fa-check"></i> Verificada</span>' + nit + '</div>' + addr;
                    }
                },
                {
                    data: 'type_entity_name',
                    render: function (data, type, row) {
                        if (type !== 'display') return row.type_entity_name || '';
                        var c = row.type_entity_color || '#15803d';
                        var fa = row.type_entity_fa || 'fa-building';
                        return '<span class="cmi-ent-cat-pill" style="background:' + esc(c) + '18;color:' + esc(c) + ';border:1px solid ' + esc(c) + '45;">'
                            + '<i class="fa ' + esc(fa) + '"></i> ' + esc(row.type_entity_name) + '</span>';
                    }
                },
                {
                    data: 'representative_name',
                    render: function (data, type, row) {
                        if (type !== 'display') {
                            return [row.representative_name, row.representative_title].filter(Boolean).join(' - ');
                        }
                        if (!row.representative_name) {
                            return '<span style="color:#94a3b8;font-size:12px;">Consultar despacho</span>';
                        }
                        var t = row.representative_title ? '<div><span class="cmi-ent-rep-title">' + esc(row.representative_title) + '</span></div>' : '';
                        return '<div class="cmi-ent-rep-name">' + esc(row.representative_name) + '</div>' + t;
                    }
                },
                {
                    data: 'city_name',
                    render: function (data, type, row) {
                        if (type !== 'display') {
                            return [row.city_name, row.state_name].filter(Boolean).join(', ');
                        }
                        return '<div style="font-weight:800;color:#0f172a;">' + esc(row.city_name || 'Nacional') + '</div>'
                            + '<div style="font-size:11.8px;color:#64748b;font-weight:600;">' + esc(row.state_name || 'Colombia') + '</div>';
                    }
                },
                {
                    data: 'phone',
                    render: function (data, type, row) {
                        if (type !== 'display') {
                            return [row.phone, row.whatsapp ? 'WA: ' + row.whatsapp : '', row.email, row.clean_url, row.schedule].filter(Boolean).join(' | ');
                        }
                        var html = '';
                        if (row.phone) {
                            html += '<div class="cmi-ent-contact-line"><i class="fa fa-phone" style="color:#15803d;width:14px;"></i> ' + esc(row.phone) + '</div>';
                        }
                        if (row.whatsapp && row.whatsapp_url) {
                            html += '<div class="cmi-ent-contact-line"><i class="fa fa-whatsapp" style="color:#16a34a;width:14px;"></i> <a href="' + esc(row.whatsapp_url) + '" target="_blank" rel="noopener">' + esc(row.whatsapp) + '</a></div>';
                        }
                        if (row.email) {
                            html += '<div class="cmi-ent-contact-line" style="word-break:break-all;"><i class="fa fa-envelope-o" style="color:#0369a1;width:14px;"></i> <a href="mailto:' + esc(row.email) + '">' + esc(row.email) + '</a></div>';
                        }
                        if (row.schedule) {
                            html += '<div style="font-size:11.2px;color:#64748b;margin-top:3px;"><i class="fa fa-clock-o"></i> ' + esc(row.schedule) + '</div>';
                        }
                        return html || '<span style="color:#94a3b8;">Ver ficha</span>';
                    }
                },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        var btns = '<div class="cmi-ent-act-group">';
                        btns += '<button type="button" class="cmi-ent-btn is-detail js-open-entity" data-id="' + row.id + '"><i class="fa fa-eye"></i> Ficha</button>';
                        if (row.maps_url) {
                            btns += '<a href="' + esc(row.maps_url) + '" target="_blank" rel="noopener" class="cmi-ent-btn is-map" title="Ver en Google Maps"><i class="fa fa-map-marker"></i> Mapa</a>';
                        }
                        if (row.clean_url) {
                            btns += '<a href="' + esc(row.clean_url) + '" target="_blank" rel="noopener" class="cmi-ent-btn is-web" title="Sitio Web Oficial"><i class="fa fa-external-link"></i></a>';
                        }
                        btns += '</div>';
                        return btns;
                    }
                }
            ],
            order: [],
            buttons: [
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i> PDF',
                    className: 'cmi-dt-pdf',
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    title: 'Directorio de Entidades Inmobiliarias de Colombia — Consulta Mis Inmuebles S.A.S.',
                    exportOptions: exportOpts
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i> Excel',
                    className: 'cmi-dt-excel',
                    title: 'Directorio_Entidades_Inmobiliarias_Colombia_CMI',
                    exportOptions: exportOpts
                },
                {
                    extend: 'csvHtml5',
                    text: '<i class="fa fa-file-text-o"></i> CSV',
                    className: 'cmi-dt-csv',
                    title: 'Directorio_Entidades_Inmobiliarias_Colombia_CMI',
                    exportOptions: exportOpts
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> Imprimir',
                    className: 'cmi-dt-print',
                    title: 'Directorio de Entidades Inmobiliarias de Colombia — Consulta Mis Inmuebles S.A.S.',
                    exportOptions: exportOpts
                },
                {
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-copy"></i> Copiar',
                    className: 'cmi-dt-copy',
                    exportOptions: exportOpts
                },
                {
                    extend: 'colvis',
                    text: '<i class="fa fa-columns"></i> Columnas'
                },
                {
                    extend: 'pageLength',
                    text: '<i class="fa fa-list-ol"></i> Filas'
                },
                {
                    text: '<i class="fa fa-refresh"></i> Recargar',
                    className: 'cmi-dt-reload',
                    action: function (e, dt) { dt.ajax.reload(); }
                }
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
            }
        });

        // Categorías (pills)
        $('#cmiDirCategoryPills').on('click', '.cmi-cat-pill', function () {
            $('#cmiDirCategoryPills .cmi-cat-pill').removeClass('is-active');
            $(this).addClass('is-active');
            selectedCategory = String($(this).data('cat') || '');
            table.ajax.reload();
        });

        // Departamento -> Ciudades dinámicas
        $('#cmiDirState').on('change', function () {
            var st = $(this).val();
            var $city = $('#cmiDirCity');
            $city.html('<option value="">Todas las ciudades</option>');
            allCitiesMaster.forEach(function (c) {
                if (!st || String(c.state_code) === String(st)) {
                    $city.append('<option value="' + esc(c.city_code) + '">' + esc(c.city_name) + '</option>');
                }
            });
            table.ajax.reload();
        });

        $('#cmiDirCity').on('change', function () {
            table.ajax.reload();
        });

        // Búsqueda instantánea
        $('#cmiDirSearch').on('input', function () {
            table.search(this.value).draw();
        });

        // Limpiar todos los filtros
        $('#cmiDirReset').on('click', function () {
            selectedCategory = '';
            $('#cmiDirCategoryPills .cmi-cat-pill').removeClass('is-active').first().addClass('is-active');
            $('#cmiDirState').val('');
            var $city = $('#cmiDirCity');
            $city.html('<option value="">Todas las ciudades</option>');
            allCitiesMaster.forEach(function (c) {
                $city.append('<option value="' + esc(c.city_code) + '">' + esc(c.city_name) + '</option>');
            });
            $('#cmiDirSearch').val('');
            table.search('');
            table.ajax.reload();
        });

        // Modal Detalle de Entidad
        function openEntityModal(row) {
            if (!row) return;
            $('#cmiEntModalCat').html('<i class="fa ' + esc(row.type_entity_fa || 'fa-building') + '"></i> ' + esc(row.type_entity_name || 'Entidad'));
            $('#cmiEntModalTitle').text(row.name || '');
            var subParts = [row.city_name, row.state_name, row.nit ? 'NIT ' + row.nit : ''].filter(Boolean);
            $('#cmiEntModalSub').text(subParts.join(' · '));

            if (row.representative_name) {
                $('#cmiEntModalRepTitle').text(row.representative_title || 'Representante / Titular');
                $('#cmiEntModalRepName').text(row.representative_name);
                $('#cmiEntModalRepWrap').show();
            } else {
                $('#cmiEntModalRepWrap').hide();
            }

            $('#cmiEntModalAddress').text(row.address || (row.city_name + ', ' + row.state_name));
            $('#cmiEntModalSchedule').text(row.schedule || 'Consultar horario en sede oficial');

            var phoneHtml = [];
            if (row.phone) phoneHtml.push('<div><i class="fa fa-phone" style="color:#15803d;"></i> ' + esc(row.phone) + '</div>');
            if (row.whatsapp && row.whatsapp_url) phoneHtml.push('<div><i class="fa fa-whatsapp" style="color:#16a34a;"></i> <a href="' + esc(row.whatsapp_url) + '" target="_blank" rel="noopener" style="color:#15803d;">' + esc(row.whatsapp) + '</a></div>');
            $('#cmiEntModalPhones').html(phoneHtml.length ? phoneHtml.join('') : 'No registrado');

            var digHtml = [];
            if (row.email) digHtml.push('<div><a href="mailto:' + esc(row.email) + '" style="color:#0369a1;">' + esc(row.email) + '</a></div>');
            if (row.clean_url) digHtml.push('<div><a href="' + esc(row.clean_url) + '" target="_blank" rel="noopener" style="color:#15803d;">' + esc(row.clean_url) + '</a></div>');
            $('#cmiEntModalDigital').html(digHtml.length ? digHtml.join('') : 'No registrado');

            if (row.description) {
                $('#cmiEntModalDesc').text(row.description).show();
            } else {
                $('#cmiEntModalDesc').hide();
            }

            if (row.latitude && row.longitude) {
                var src = 'https://maps.google.com/maps?q=' + encodeURIComponent(row.latitude + ',' + row.longitude) + '&z=16&output=embed';
                $('#cmiEntModalMap').html('<iframe width="100%" height="230" style="border:0;display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="' + src + '"></iframe>').show();
            } else if (row.address) {
                var q = encodeURIComponent((row.name || '') + ', ' + row.address + ', ' + (row.city_name || '') + ', Colombia');
                var src2 = 'https://maps.google.com/maps?q=' + q + '&z=15&output=embed';
                $('#cmiEntModalMap').html('<iframe width="100%" height="230" style="border:0;display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="' + src2 + '"></iframe>').show();
            } else {
                $('#cmiEntModalMap').hide().empty();
            }

            var actHtml = '';
            if (row.maps_url) {
                actHtml += '<a href="' + esc(row.maps_url) + '" target="_blank" rel="noopener" class="cmi-ent-btn is-map"><i class="fa fa-map-marker"></i> Cómo llegar (Google Maps)</a>';
            }
            if (row.clean_url) {
                actHtml += '<a href="' + esc(row.clean_url) + '" target="_blank" rel="noopener" class="cmi-ent-btn is-web"><i class="fa fa-globe"></i> Sitio Web Oficial</a>';
            }
            if (row.whatsapp_url) {
                actHtml += '<a href="' + esc(row.whatsapp_url) + '" target="_blank" rel="noopener" class="cmi-ent-btn is-wa"><i class="fa fa-whatsapp"></i> WhatsApp Entidad</a>';
            }
            var cmiWa = 'https://wa.me/573203052255?text=' + encodeURIComponent('Hola Consulta Mis Inmuebles S.A.S., necesito asesoría con un trámite en ' + row.name + ' (' + row.city_name + ').');
            actHtml += '<a href="' + cmiWa + '" target="_blank" rel="noopener" class="cmi-ent-btn is-detail"><i class="fa fa-briefcase"></i> Asesoría con CMI</a>';
            $('#cmiEntModalActions').html(actHtml);

            $('#cmiEntModal').addClass('is-open');
            $('body').css('overflow', 'hidden');
        }

        function closeEntityModal() {
            $('#cmiEntModal').removeClass('is-open');
            $('body').css('overflow', '');
            $('#cmiEntModalMap').empty();
        }

        $('#cmiPublicEntities').on('click', '.js-open-entity', function () {
            var id = $(this).data('id');
            openEntityModal(entitiesIndexById[id]);
        });
        $('#cmiEntModalClose').on('click', closeEntityModal);
        $('#cmiEntModal').on('click', function (e) {
            if (e.target === this) closeEntityModal();
        });
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $('#cmiEntModal').hasClass('is-open')) closeEntityModal();
        });
    })(jQuery);
    </script>
@endsection
