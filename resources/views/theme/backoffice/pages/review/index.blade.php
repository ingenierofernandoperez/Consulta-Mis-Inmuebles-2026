@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Reseñas y Testimonios')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .cmi-rv-kpis {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }
        @media (max-width: 1150px) { .cmi-rv-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .cmi-rv-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .cmi-rv-kpi {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 14px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-width: 0;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        }
        .cmi-rv-kpi-val { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .cmi-rv-kpi-lbl { font-size: 11.5px; font-weight: 700; color: #64748b; margin-top: 3px; }
        .cmi-rv-kpi-ico {
            width: 40px; height: 40px; border-radius: 11px;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        .cmi-rv-google-card {
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-left: 5px solid #1d4ed8;
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 18px;
            box-shadow: 0 4px 16px rgba(29, 78, 216, 0.07);
        }
        .cmi-rv-ghead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .cmi-rv-gbadge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #93c5fd;
            color: #1e40af;
            font-size: 12px;
            font-weight: 800;
        }
        .cmi-rv-drawer {
            display: none;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px dashed #cbd5e1;
        }
        .cmi-rv-drawer.is-open { display: block; }
        .cmi-rv-callout {
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 12.5px;
            line-height: 1.5;
            margin-bottom: 12px;
        }
        .cmi-rv-callout.is-blue {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
        }
        .cmi-rv-callout.is-amber {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #78350f;
        }
        .cmi-rv-form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 960px) { .cmi-rv-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .cmi-rv-form-grid { grid-template-columns: minmax(0, 1fr); } }
        .cmi-rv-field label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .cmi-rv-input, .cmi-rv-select, .cmi-rv-textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 7px 10px !important;
            font-size: 13px !important;
            color: #0f172a !important;
            background: #ffffff !important;
            height: 38px !important;
            margin: 0 !important;
            display: block !important;
        }
        .cmi-rv-textarea {
            height: 125px !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 12px !important;
            line-height: 1.45;
            resize: vertical;
        }

        /* Contenedor de DataTable blindado contra desbordamiento horizontal */
        .cmi-rv-table-wrap {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .cmi-rv-table-wrap .dataTables_wrapper {
            width: 100% !important;
            max-width: 100% !important;
        }
        table.cmi-rv-table {
            width: 100% !important;
            max-width: 100% !important;
            border-collapse: collapse !important;
            table-layout: auto;
        }
        table.cmi-rv-table thead th {
            white-space: nowrap !important;
            font-size: 11.5px !important;
            padding: 11px 9px !important;
            letter-spacing: 0.3px;
        }
        table.cmi-rv-table tbody td {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            vertical-align: middle !important;
            padding: 10px 9px !important;
            font-size: 12.8px;
            color: #1e293b;
        }
        .cmi-rv-author-box {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            min-width: 170px;
            max-width: 230px;
        }
        .cmi-rv-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #86efac;
            flex-shrink: 0;
        }
        .cmi-rv-initials {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #1b5e20;
            color: #ffffff;
            font-weight: 800;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-rv-comment {
            min-width: 200px;
            max-width: 380px;
            line-height: 1.45;
            color: #334155;
            font-size: 12.5px;
        }
        .cmi-rv-stars { color: #f59e0b; font-size: 13.5px; letter-spacing: 0.5px; white-space: nowrap; display: block; }
        .cmi-rv-pill {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            white-space: nowrap;
            line-height: 1.4;
        }
        .cmi-rv-toggle-btn {
            border-radius: 999px;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
            transition: all 0.16s ease;
        }
        .cmi-rv-toggle-btn.is-on { background: #dcfce7; color: #15803d !important; border: 1px solid #86efac; }
        .cmi-rv-toggle-btn.is-on:hover { background: #15803d; color: #ffffff !important; }
        .cmi-rv-toggle-btn.is-off { background: #fee2e2; color: #b91c1c !important; border: 1px solid #fca5a5; }
        .cmi-rv-toggle-btn.is-off:hover { background: #b91c1c; color: #ffffff !important; }

        .cmi-rv-actions-cell {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            flex-wrap: nowrap;
        }
        .cmi-rv-act-btn {
            width: 31px;
            height: 31px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none !important;
            padding: 0;
            transition: all 0.15s ease;
        }
        .cmi-rv-act-btn i { font-size: 16px; line-height: 1; }
        .cmi-rv-act-btn.is-view { border-color: #86efac; background: #f0fdf4; color: #15803d !important; }
        .cmi-rv-act-btn.is-view:hover { background: #15803d; color: #ffffff !important; }
        .cmi-rv-act-btn.is-edit { border-color: #93c5fd; background: #eff6ff; color: #1d4ed8 !important; }
        .cmi-rv-act-btn.is-edit:hover { background: #1d4ed8; color: #ffffff !important; }
        .cmi-rv-act-btn.is-star { border-color: #fde68a; background: #fffbeb; color: #b45309 !important; }
        .cmi-rv-act-btn.is-star.is-active, .cmi-rv-act-btn.is-star:hover { background: #d97706; border-color: #d97706; color: #ffffff !important; }
        .cmi-rv-act-btn.is-del { border-color: #fca5a5; background: #fef2f2; color: #b91c1c !important; }
        .cmi-rv-act-btn.is-del:hover { background: #dc2626; color: #ffffff !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Reseñas y Testimonios</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.review.create') }}">Nuevo testimonio</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.review.restore') }}">Papelera ({{ $kpis['trashed'] }})</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ $googleCfg['review_url'] }}" target="_blank" rel="noopener">Abrir Google Reviews</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'star_rate',
        'title' => 'Reseñas y Testimonios (Google Reviews + Manuales)',
        'subtitle' => 'Extrae reseñas reales desde Google Business Profile, gestiona testimonios manuales y activa u oculta cada testimonio en 1 clic.',
        'actions' => [
            ['label' => 'Nuevo Testimonio', 'url' => route('backoffice.review.create'), 'icon' => 'add_circle', 'primary' => true],
            ['label' => 'Perfil Google Reviews', 'url' => $googleCfg['review_url'], 'icon' => 'open_in_new', 'blank' => true],
            ['label' => 'Papelera (' . $kpis['trashed'] . ')', 'url' => route('backoffice.review.restore'), 'icon' => 'restore_from_trash'],
        ],
    ])

    {{-- KPIs --}}
    <div class="cmi-rv-kpis">
        <div class="cmi-rv-kpi">
            <div>
                <div class="cmi-rv-kpi-val" id="kpiRvTotal">{{ $kpis['total'] }}</div>
                <div class="cmi-rv-kpi-lbl">Total Testimonios</div>
            </div>
            <span class="cmi-rv-kpi-ico" style="background:#f1f5f9;color:#0f172a;"><i class="material-icons">forum</i></span>
        </div>
        <div class="cmi-rv-kpi">
            <div>
                <div class="cmi-rv-kpi-val" id="kpiRvActive" style="color:#15803d;">{{ $kpis['active'] }}</div>
                <div class="cmi-rv-kpi-lbl">Activos (Visibles)</div>
            </div>
            <span class="cmi-rv-kpi-ico" style="background:#dcfce7;color:#15803d;"><i class="material-icons">visibility</i></span>
        </div>
        <div class="cmi-rv-kpi">
            <div>
                <div class="cmi-rv-kpi-val" id="kpiRvHidden" style="color:#b91c1c;">{{ $kpis['hidden'] }}</div>
                <div class="cmi-rv-kpi-lbl">Ocultos</div>
            </div>
            <span class="cmi-rv-kpi-ico" style="background:#fee2e2;color:#b91c1c;"><i class="material-icons">visibility_off</i></span>
        </div>
        <div class="cmi-rv-kpi">
            <div>
                <div class="cmi-rv-kpi-val" style="color:#1d4ed8;">{{ $kpis['google'] }}</div>
                <div class="cmi-rv-kpi-lbl">De Google Reviews</div>
            </div>
            <span class="cmi-rv-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">public</i></span>
        </div>
        <div class="cmi-rv-kpi">
            <div>
                <div class="cmi-rv-kpi-val" style="color:#d97706;">{{ number_format($googleCfg['official_rating'] ?? $kpis['avg_rating'], 1) }} ★</div>
                <div class="cmi-rv-kpi-lbl">{{ $googleCfg['official_total_reviews'] ? ($googleCfg['official_total_reviews'] . ' en Google') : 'Calificación Prom.' }}</div>
            </div>
            <span class="cmi-rv-kpi-ico" style="background:#fef3c7;color:#d97706;"><i class="material-icons">star</i></span>
        </div>
    </div>

    {{-- PANEL DE EXTRACCIÓN Y CONFIGURACIÓN DE GOOGLE REVIEWS --}}
    <div class="cmi-rv-google-card">
        <div class="cmi-rv-ghead">
            <div style="min-width:0;flex:1 1 320px;">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
                    <span class="cmi-rv-gbadge">
                        <i class="material-icons" style="font-size:15px;">verified</i> Integración Google Reviews
                    </span>
                    <span style="font-size:12px;color:#475569;font-weight:700;">
                        Place ID: <code style="background:#f1f5f9;padding:2px 6px;border-radius:5px;color:#0f172a;">{{ $googleCfg['place_id'] }}</code>
                    </span>
                    @if(!empty($googleCfg['api_key']))
                        <span class="cmi-rv-pill" style="background:#dcfce7;color:#15803d;">API Key configurada</span>
                    @else
                        <span class="cmi-rv-pill" style="background:#fef3c7;color:#92400e;">Falta API Key (AIza...)</span>
                    @endif
                    @if(!empty($googleCfg['last_synced_at']))
                        <span style="font-size:11.5px;color:#15803d;font-weight:700;">Última sincronización: {{ $googleCfg['last_synced_at'] }}</span>
                    @endif
                </div>
                <div style="font-size:12.5px;color:#475569;">
                    @if(!empty($googleCfg['last_sync_status']))
                        @php $isSyncErr = stripos((string) $googleCfg['last_sync_status'], 'Error:') === 0; @endphp
                        @if($isSyncErr)
                            <div style="margin-top:6px;padding:8px 12px;border-radius:9px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:12.2px;line-height:1.45;">
                                <strong>Estado:</strong> {{ $googleCfg['last_sync_status'] }}
                            </div>
                        @else
                            <div style="margin-top:4px;color:#15803d;font-weight:700;">
                                Estado: {{ $googleCfg['last_sync_status'] }}
                            </div>
                        @endif
                    @else
                        Conecta tu <strong>Google Places API Key</strong> (<code>AIza...</code>) para extraer reseñas automáticamente vía <strong>Places API (New v1)</strong> o importa un JSON de reseñas.
                    @endif
                </div>
            </div>

            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <form method="POST" action="{{ route('backoffice.review.sync_google') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-small blue darken-2 white-text" style="border-radius:9px;">
                        <i class="material-icons left" style="font-size:17px;margin-right:5px;">sync</i>Extraer de Google Reviews
                    </button>
                </form>
                <button type="button" class="btn btn-small green darken-3 white-text" style="border-radius:9px;" onclick="cmiToggleRvDrawer('drawerGConfig')">
                    <i class="material-icons left" style="font-size:17px;margin-right:5px;">settings</i>Configurar API / Place ID
                </button>
                <button type="button" class="btn btn-small purple darken-2 white-text" style="border-radius:9px;" onclick="cmiToggleRvDrawer('drawerGImport')">
                    <i class="material-icons left" style="font-size:17px;margin-right:5px;">upload_file</i>Importar JSON Google
                </button>
            </div>
        </div>

        {{-- Drawer 1: Configuración de Google Places API --}}
        <div class="cmi-rv-drawer" id="drawerGConfig">
            <div class="cmi-rv-callout is-blue">
                <strong>¿Cómo obtener tu Google Places API Key (en menos de 1 minuto)?</strong>
                <span style="display:block;margin-top:3px;">
                    Nota: el archivo <code>client_secret_*.json</code> es una credencial OAuth y <strong>no</strong> sirve para Places API. En tu mismo proyecto de Google Cloud:
                    1) Habilita <a href="https://console.cloud.google.com/apis/library/places.googleapis.com" target="_blank" rel="noopener" style="font-weight:800;text-decoration:underline;color:#1d4ed8;">Places API (New)</a>,
                    2) Abre <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener" style="font-weight:800;text-decoration:underline;color:#1d4ed8;">Credenciales → + Crear credenciales → Clave de API</a>,
                    3) Copia la clave (empieza por <code>AIzaSy...</code>), pégala abajo y pulsa <strong>Guardar</strong> y luego <strong>Extraer de Google Reviews</strong>.
                </span>
            </div>

            <form method="POST" action="{{ route('backoffice.review.google_config') }}">
                @csrf
                <div class="cmi-rv-form-grid">
                    <div class="cmi-rv-field">
                        <label for="gr_place_id">Google Place ID del Negocio *</label>
                        <input type="text" id="gr_place_id" name="place_id" class="cmi-rv-input browser-default"
                            value="{{ $googleCfg['place_id'] }}" placeholder="ChIJFSPet4TFOI4RUD4Bx8HLrDc" required>
                    </div>
                    <div class="cmi-rv-field">
                        <label for="gr_api_key">Google Places API Key (empieza por AIzaSy...)</label>
                        <input type="text" id="gr_api_key" name="api_key" class="cmi-rv-input browser-default"
                            value="{{ $googleCfg['api_key'] }}" placeholder="AIzaSy...">
                    </div>
                    <div class="cmi-rv-field">
                        <label for="gr_review_url">Enlace Oficial "Dejar Reseña en Google"</label>
                        <input type="url" id="gr_review_url" name="review_url" class="cmi-rv-input browser-default"
                            value="{{ $googleCfg['review_url'] }}" placeholder="https://g.page/r/CVA-AcfBy6w3EB0/review">
                    </div>
                    <div class="cmi-rv-field">
                        <label for="gr_placement">Ubicación por Defecto al Extraer</label>
                        <select id="gr_placement" name="default_placement" class="cmi-rv-select browser-default">
                            @foreach($placementOptions as $k => $lbl)
                                <option value="{{ $k }}" {{ ($googleCfg['default_placement'] ?? 'both') === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-rv-field">
                        <label for="gr_min_rating">Estrellas Mínimas a Importar</label>
                        <select id="gr_min_rating" name="min_rating" class="cmi-rv-select browser-default">
                            @for($r = 1; $r <= 5; $r++)
                                <option value="{{ $r }}" {{ (int) ($googleCfg['min_rating'] ?? 1) === $r ? 'selected' : '' }}>Desde {{ $r }} {{ $r === 1 ? 'estrella (todas)' : 'estrellas' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="cmi-rv-field">
                        <label>Calificación / Total Oficial (opcional si no usas API)</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                            <input type="number" step="0.1" min="1" max="5" name="official_rating" class="cmi-rv-input browser-default"
                                value="{{ $googleCfg['official_rating'] }}" placeholder="Ej: 4.9">
                            <input type="number" min="0" name="official_total_reviews" class="cmi-rv-input browser-default"
                                value="{{ $googleCfg['official_total_reviews'] }}" placeholder="Total reseñas">
                        </div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:12px;">
                    <label style="display:inline-flex;align-items:center;gap:7px;cursor:pointer;font-size:12.5px;font-weight:700;color:#14532d;margin:0;">
                        <input type="checkbox" name="auto_publish" value="1" {{ !empty($googleCfg['auto_publish']) ? 'checked' : '' }}
                            style="position:static;opacity:1;pointer-events:auto;width:16px;height:16px;accent-color:#1b5e20;">
                        <span>Activar automáticamente reseñas recién extraídas de Google (si se desmarca, llegan ocultas para moderación)</span>
                    </label>
                    <button type="submit" class="btn btn-small green darken-3 white-text" style="border-radius:8px;">Guardar Configuración</button>
                </div>
            </form>
        </div>

        {{-- Drawer 2: Importador JSON masivo de Google Reviews --}}
        <div class="cmi-rv-drawer" id="drawerGImport">
            <div class="cmi-rv-callout is-amber">
                <strong>Importante:</strong> Aquí se importan <strong>reseñas exportadas en JSON</strong> (Google Takeout <code>reviews.json</code>, Google Places API, Outscraper, Apify o formato simple con <code>author_name</code>, <code>rating</code> y <code>comment</code>).
                <strong>No</strong> subas aquí tu credencial <code>client_secret_*.json</code> de Google Cloud (para conexión automática usa tu Clave de API <code>AIza...</code> en <em>Configurar API / Place ID</em>).
            </div>

            <form method="POST" action="{{ route('backoffice.review.import_json') }}" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:1fr auto;gap:10px;align-items:end;margin-bottom:10px;">
                    <div class="cmi-rv-field">
                        <label for="reviews_json_file">Opción A: Subir archivo <code>.json</code> de reseñas</label>
                        <input type="file" id="reviews_json_file" name="reviews_json_file" accept=".json,application/json" class="browser-default" style="font-size:12.5px;padding:6px 0;">
                    </div>
                    <button type="button" class="btn btn-small grey darken-3 white-text" style="border-radius:8px;" onclick="cmiFillSampleJson()">
                        <i class="material-icons left" style="font-size:16px;margin-right:4px;">code</i>Cargar ejemplo JSON
                    </button>
                </div>

                <div class="cmi-rv-field" style="margin-bottom:10px;">
                    <label for="reviews_json">Opción B: Pegar contenido JSON de reseñas</label>
                    <textarea id="reviews_json" name="reviews_json" class="cmi-rv-textarea browser-default" placeholder='[{"author_name":"María Gómez","rating":5,"comment":"Excelente asesoría inmobiliaria en Ibagué.","relative_time_description":"hace 2 semanas"}]'></textarea>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                        <select name="import_placement" class="cmi-rv-select browser-default" style="width:auto;">
                            @foreach($placementOptions as $k => $lbl)
                                <option value="{{ $k }}" {{ $k === 'both' ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;font-size:12.5px;font-weight:700;color:#14532d;margin:0;">
                            <input type="checkbox" name="import_auto_publish" value="1" checked style="position:static;opacity:1;pointer-events:auto;width:16px;height:16px;accent-color:#1b5e20;">
                            <span>Publicar activas inmediatamente</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-small purple darken-2 white-text" style="border-radius:8px;">Importar Reseñas JSON</button>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLA PRINCIPAL CRUD ESTANDARIZADA Y SIN DESBORDAMIENTO --}}
    <div class="card">
        <div class="card-content">
            <div class="cmi-filter-bar" style="margin-bottom:14px;">
                <div class="cmi-pill-group" id="rvFilterTabs">
                    <button type="button" class="cmi-pill-btn is-active" data-rv-filter="all">
                        Todos <span class="cmi-pill-cnt" id="tabCntAll">{{ $kpis['total'] }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn" data-rv-filter="active">
                        Activos <span class="cmi-pill-cnt" id="tabCntActive">{{ $kpis['active'] }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn" data-rv-filter="hidden">
                        Ocultos <span class="cmi-pill-cnt" id="tabCntHidden">{{ $kpis['hidden'] }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn" data-rv-filter="google">
                        Google Reviews <span class="cmi-pill-cnt">{{ $kpis['google'] }}</span>
                    </button>
                    <button type="button" class="cmi-pill-btn" data-rv-filter="manual">
                        Manuales <span class="cmi-pill-cnt">{{ $kpis['manual'] }}</span>
                    </button>
                </div>
            </div>

            <div class="cmi-rv-table-wrap">
                <table id="reviews-table" class="display cmi-rv-table" style="width:100%;">
                    <thead>
                        <tr>
                            <th style="width:46px;text-align:center;">#</th>
                            <th>Autor y Origen</th>
                            <th style="width:92px;text-align:center;">Calif.</th>
                            <th>Testimonio y Ubicación</th>
                            <th style="width:124px;text-align:center;">Visibilidad</th>
                            <th style="width:148px;text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $rv)
                            @php
                                $sm = $rv->sourceMeta();
                                $photo = $rv->photoUrl();
                                $placementShort = $rv->placement === 'both' ? 'Inicio y Nosotros' : ($rv->placement === 'home' ? 'Inicio' : 'Nosotros');
                            @endphp
                            <tr data-rv-source="{{ $rv->source }}" data-rv-active="{{ $rv->active === 'Si' ? 'active' : 'hidden' }}">
                                <td style="text-align:center;font-weight:800;color:#475569;">{{ $rv->display_order }}</td>
                                <td>
                                    <div class="cmi-rv-author-box">
                                        @if($photo)
                                            <img src="{{ $photo }}" alt="{{ $rv->author_name }}" class="cmi-rv-avatar" onerror="this.style.display='none';">
                                        @else
                                            <span class="cmi-rv-initials">{{ $rv->authorInitials() }}</span>
                                        @endif
                                        <div style="min-width:0;">
                                            <strong style="color:#0f172a;display:block;line-height:1.25;">{{ $rv->author_name }}</strong>
                                            <small style="color:#64748b;display:block;line-height:1.25;margin-bottom:4px;">{{ $rv->author_role ?: 'Cliente Verificado' }}</small>
                                            <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                                <span class="cmi-rv-pill" style="background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">{{ $rv->isGoogle() ? 'Google' : 'Manual' }}</span>
                                                @if($rv->featured === 'Si')
                                                    <span class="cmi-rv-pill" style="background:#fef3c7;color:#92400e;">★ Dest.</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td data-order="{{ $rv->rating }}" style="text-align:center;">
                                    <span class="cmi-rv-stars" title="{{ $rv->rating }} de 5 estrellas">
                                        @for($i = 1; $i <= 5; $i++){{ $i <= $rv->rating ? '★' : '☆' }}@endfor
                                    </span>
                                    <small style="color:#475569;font-weight:800;">{{ $rv->rating }}.0 / 5</small>
                                </td>
                                <td>
                                    <div class="cmi-rv-comment">
                                        “{{ \Illuminate\Support\Str::limit($rv->comment, 130) }}”
                                        <div style="margin-top:5px;display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                            <span class="cmi-rv-pill" style="background:#f1f5f9;color:#334155;">{{ $placementShort }}</span>
                                            @if($rv->relative_time_description || $rv->reviewed_at)
                                                <small style="color:#64748b;font-size:11px;">{{ $rv->relative_time_description ?: optional($rv->reviewed_at)->format('d/m/Y') }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align:center;">
                                    <button type="button"
                                        class="cmi-rv-toggle-btn {{ $rv->active === 'Si' ? 'is-on' : 'is-off' }}"
                                        data-rv-toggle-id="{{ $rv->id }}"
                                        data-rv-toggle-url="{{ route('backoffice.review.toggle_active', $rv->id) }}"
                                        title="Clic para cambiar entre Visible y Oculto">
                                        <i class="material-icons" style="font-size:15px;">{{ $rv->active === 'Si' ? 'visibility' : 'visibility_off' }}</i>
                                        <span>{{ $rv->active === 'Si' ? 'Activo' : 'Oculto' }}</span>
                                    </button>
                                </td>
                                <td style="text-align:center;">
                                    <div class="cmi-rv-actions-cell">
                                        <a href="{{ route('backoffice.review.show', $rv->id) }}" class="cmi-rv-act-btn is-view" title="Ver detalle">
                                            <i class="material-icons">visibility</i>
                                        </a>
                                        <a href="{{ route('backoffice.review.edit', $rv->id) }}" class="cmi-rv-act-btn is-edit" title="Editar testimonio">
                                            <i class="material-icons">edit</i>
                                        </a>
                                        <form method="POST" action="{{ route('backoffice.review.toggle_featured', $rv->id) }}" style="margin:0;display:inline;">
                                            @csrf
                                            <button type="submit" class="cmi-rv-act-btn is-star {{ $rv->featured === 'Si' ? 'is-active' : '' }}" title="{{ $rv->featured === 'Si' ? 'Quitar destacado' : 'Marcar como destacado' }}">
                                                <i class="material-icons">{{ $rv->featured === 'Si' ? 'star' : 'star_border' }}</i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('backoffice.review.destroy', $rv->id) }}" onsubmit="return confirm('¿Enviar este testimonio a la papelera?');" style="margin:0;display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cmi-rv-act-btn is-del" title="Enviar a papelera">
                                                <i class="material-icons">delete</i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
    <script>
    (function () {
        var CSRF = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : @json(csrf_token());
        var activeFilter = 'all';

        window.cmiToggleRvDrawer = function (id) {
            ['drawerGConfig', 'drawerGImport'].forEach(function (d) {
                var el = document.getElementById(d);
                if (!el) return;
                if (d === id) el.classList.toggle('is-open');
                else el.classList.remove('is-open');
            });
        };

        window.cmiFillSampleJson = function () {
            var sample = [
                {
                    "author_name": "Carlos Andrés Mejía",
                    "rating": 5,
                    "comment": "Excelente acompañamiento en la compra de nuestro apartamento en Ibagué. Muy transparentes y puntuales.",
                    "relative_time_description": "hace 2 semanas"
                },
                {
                    "author_name": "Laura Patricia Rojas",
                    "rating": 5,
                    "comment": "Arrendaron mi casa rápido y con póliza de cumplimiento. Recomendados 100%.",
                    "relative_time_description": "hace 1 mes"
                }
            ];
            var ta = document.getElementById('reviews_json');
            if (ta) {
                ta.value = JSON.stringify(sample, null, 2);
                ta.focus();
            }
        };

        function recalcActiveCounters(dt) {
            var active = 0;
            var hidden = 0;
            if (dt) {
                dt.rows().every(function () {
                    var node = this.node();
                    if (!node) return;
                    if (node.getAttribute('data-rv-active') === 'active') active++;
                    else hidden++;
                });
            }
            var elA = document.getElementById('kpiRvActive');
            var elH = document.getElementById('kpiRvHidden');
            var tA = document.getElementById('tabCntActive');
            var tH = document.getElementById('tabCntHidden');
            if (elA) elA.textContent = String(active);
            if (elH) elH.textContent = String(hidden);
            if (tA) tA.textContent = String(active);
            if (tH) tH.textContent = String(hidden);
        }

        jQuery(function ($) {
            var dt = null;
            if ($.fn.DataTable) {
                $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                    if (!settings.nTable || settings.nTable.id !== 'reviews-table') return true;
                    if (activeFilter === 'all') return true;
                    var rowNode = settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
                    if (!rowNode) return true;
                    var src = rowNode.getAttribute('data-rv-source');
                    var act = rowNode.getAttribute('data-rv-active');
                    return (activeFilter === src) || (activeFilter === act);
                });

                dt = $('#reviews-table').DataTable({
                    responsive: false,
                    autoWidth: false,
                    order: [[0, 'asc']],
                    pageLength: 15,
                    lengthMenu: [[10, 15, 25, 50, -1], ['10', '15', '25', '50', 'Todos']],
                    dom: 'Bfrtip',
                    columnDefs: [
                        { orderable: false, searchable: false, targets: [5] }
                    ],
                    buttons: [
                        {
                            text: '+ Nuevo Testimonio',
                            action: function () { window.location = "{{ route('backoffice.review.create') }}"; }
                        },
                        { extend: 'pdfHtml5', text: 'PDF', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                        { extend: 'excelHtml5', text: 'Excel', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                        { extend: 'csvHtml5', text: 'CSV', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                        { extend: 'print', text: 'Imprimir', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                        { extend: 'copyHtml5', text: 'Copiar', exportOptions: { columns: [0, 1, 2, 3, 4] } },
                        { extend: 'colvis', text: 'Columnas' },
                        { extend: 'pageLength', text: 'Filas' }
                    ],
                    language: {
                        sProcessing: 'Cargando testimonios...',
                        sLengthMenu: 'Mostrar _MENU_ registros',
                        sZeroRecords: 'No se encontraron testimonios con esos filtros',
                        sEmptyTable: 'No hay testimonios registrados',
                        sInfo: 'Mostrando _START_ a _END_ de _TOTAL_ testimonios',
                        sInfoEmpty: 'Sin registros para mostrar',
                        sInfoFiltered: '(filtrado de _MAX_ totales)',
                        sSearch: 'Buscar:',
                        oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
                    }
                });
            }

            $('#rvFilterTabs').on('click', '[data-rv-filter]', function () {
                activeFilter = $(this).attr('data-rv-filter') || 'all';
                $('#rvFilterTabs [data-rv-filter]').removeClass('is-active');
                $(this).addClass('is-active');
                if (dt) dt.draw();
            });

            // Delegación para activar/ocultar en 1 clic en cualquier página del DataTable
            $('#reviews-table').on('click', '[data-rv-toggle-url]', function () {
                var btn = this;
                var url = btn.getAttribute('data-rv-toggle-url');
                btn.disabled = true;
                fetch(url, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    btn.disabled = false;
                    if (!data || !data.ok) return;
                    var isOn = (data.active === 'Si');
                    btn.classList.toggle('is-on', isOn);
                    btn.classList.toggle('is-off', !isOn);
                    btn.innerHTML = '<i class="material-icons" style="font-size:15px;">' + (isOn ? 'visibility' : 'visibility_off') + '</i><span>' + (isOn ? 'Activo' : 'Oculto') + '</span>';
                    var tr = btn.closest('tr');
                    if (tr) tr.setAttribute('data-rv-active', isOn ? 'active' : 'hidden');
                    recalcActiveCounters(dt);
                    if (dt && (activeFilter === 'active' || activeFilter === 'hidden')) {
                        dt.draw(false);
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: isOn ? 'Testimonio Activado' : 'Testimonio Ocultado', text: data.message, timer: 1700, showConfirmButton: false });
                    }
                })
                .catch(function () { btn.disabled = false; });
            });
        });
    })();
    </script>
@endsection
