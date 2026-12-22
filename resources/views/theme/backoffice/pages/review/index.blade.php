@extends('theme.backoffice.layouts.admin')

@section('title', 'Reseñas y Testimonios · Google Reviews')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .cmi-rv-kpis {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 18px;
        }
        @media (max-width: 1100px) { .cmi-rv-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .cmi-rv-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .cmi-rv-kpi {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 15px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
        }
        .cmi-rv-kpi-val { font-size: 23px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .cmi-rv-kpi-lbl { font-size: 11.5px; font-weight: 700; color: #64748b; margin-top: 3px; }
        .cmi-rv-kpi-ico {
            width: 42px; height: 42px; border-radius: 11px;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        .cmi-rv-google-card {
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-left: 5px solid #1d4ed8;
            border-radius: 14px;
            padding: 18px 20px;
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
            gap: 7px;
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
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
        }
        .cmi-rv-drawer.is-open { display: block; }
        .cmi-rv-form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 900px) { .cmi-rv-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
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
        .cmi-rv-textarea { height: 110px !important; font-family: monospace; font-size: 12px !important; }

        .cmi-rv-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        }
        .cmi-rv-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 15px;
        }
        .cmi-rv-tab {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155 !important;
            border-radius: 999px;
            padding: 6px 13px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .cmi-rv-tab.is-active {
            background: #1b5e20 !important;
            border-color: #14532d !important;
            color: #ffffff !important;
        }
        .cmi-rv-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #86efac;
            flex-shrink: 0;
        }
        .cmi-rv-initials {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1b5e20;
            color: #ffffff;
            font-weight: 800;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-rv-stars { color: #f59e0b; font-size: 14px; white-space: nowrap; }
        .cmi-rv-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }
        .cmi-rv-toggle-btn {
            border: none;
            border-radius: 999px;
            padding: 5px 11px;
            font-size: 11.5px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.16s ease;
        }
        .cmi-rv-toggle-btn.is-on { background: #dcfce7; color: #15803d !important; border: 1px solid #86efac; }
        .cmi-rv-toggle-btn.is-on:hover { background: #15803d; color: #ffffff !important; }
        .cmi-rv-toggle-btn.is-off { background: #fee2e2; color: #b91c1c !important; border: 1px solid #fca5a5; }
        .cmi-rv-toggle-btn.is-off:hover { background: #b91c1c; color: #ffffff !important; }
    </style>
@endsection

@section('breadcrumbs')
    <li><a href="{{ route('backoffice.administracion.show') }}">Administración</a></li>
    <li class="active">Reseñas y Testimonios</li>
@endsection

@section('content')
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
                <div class="cmi-rv-kpi-val">{{ $kpis['total'] }}</div>
                <div class="cmi-rv-kpi-lbl">Total Testimonios</div>
            </div>
            <span class="cmi-rv-kpi-ico" style="background:#f1f5f9;color:#0f172a;"><i class="material-icons">forum</i></span>
        </div>
        <div class="cmi-rv-kpi">
            <div>
                <div class="cmi-rv-kpi-val" style="color:#15803d;">{{ $kpis['active'] }}</div>
                <div class="cmi-rv-kpi-lbl">Activos (Visibles)</div>
            </div>
            <span class="cmi-rv-kpi-ico" style="background:#dcfce7;color:#15803d;"><i class="material-icons">visibility</i></span>
        </div>
        <div class="cmi-rv-kpi">
            <div>
                <div class="cmi-rv-kpi-val" style="color:#b91c1c;">{{ $kpis['hidden'] }}</div>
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
            <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
                    <span class="cmi-rv-gbadge">
                        <i class="material-icons" style="font-size:15px;">verified</i> Integración Google Reviews
                    </span>
                    <span style="font-size:12px;color:#475569;font-weight:700;">
                        Place ID: <code style="background:#f1f5f9;padding:2px 6px;border-radius:5px;color:#0f172a;">{{ $googleCfg['place_id'] }}</code>
                    </span>
                    @if(!empty($googleCfg['last_synced_at']))
                        <span style="font-size:11.5px;color:#15803d;font-weight:700;">Última sincronización: {{ $googleCfg['last_synced_at'] }}</span>
                    @endif
                </div>
                <div style="font-size:12.5px;color:#475569;">
                    @if(!empty($googleCfg['last_sync_status']))
                        Estado: <strong>{{ $googleCfg['last_sync_status'] }}</strong>
                    @else
                        Conecta tu <strong>Google Places API Key</strong> para extraer reseñas automáticamente o importa reseñas de Google en JSON sin API Key.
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
            <form method="POST" action="{{ route('backoffice.review.google_config') }}">
                @csrf
                <div class="cmi-rv-form-grid">
                    <div class="cmi-rv-field">
                        <label for="gr_place_id">Google Place ID del Negocio *</label>
                        <input type="text" id="gr_place_id" name="place_id" class="cmi-rv-input browser-default"
                            value="{{ $googleCfg['place_id'] }}" placeholder="ChIJFSPet4TFOI4RUD4Bx8HLrDc" required>
                    </div>
                    <div class="cmi-rv-field">
                        <label for="gr_api_key">Google Places API Key (Cloud Console)</label>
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
                        <span>Activar automáticamente reseñas recién extraídas de Google (si se desmarca, llegan ocultas para moderación previa)</span>
                    </label>
                    <div style="display:flex;gap:8px;">
                        <button type="submit" class="btn btn-small green darken-3 white-text" style="border-radius:8px;">Guardar Configuración</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Drawer 2: Importador JSON masivo de Google Reviews --}}
        <div class="cmi-rv-drawer" id="drawerGImport">
            <form method="POST" action="{{ route('backoffice.review.import_json') }}">
                @csrf
                <div class="cmi-rv-field" style="margin-bottom:10px;">
                    <label for="reviews_json">Pega aquí el JSON exportado de Google Reviews (Google Places, Takeout o formato <code>[{"author_name":"...","rating":5,"comment":"..."}]</code>)</label>
                    <textarea id="reviews_json" name="reviews_json" class="cmi-rv-textarea browser-default" required placeholder='[{"author_name":"María Gómez","rating":5,"comment":"Excelente asesoría inmobiliaria en Ibagué.","relative_time_description":"hace 2 semanas"}]'></textarea>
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

    {{-- TABLA PRINCIPAL CRUD CON ACTIVAR / OCULTAR EN 1 CLIC --}}
    <div class="cmi-rv-panel">
        <div class="cmi-rv-tabs" id="rvFilterTabs">
            <button type="button" class="cmi-rv-tab is-active" data-rv-filter="all">Todos ({{ $kpis['total'] }})</button>
            <button type="button" class="cmi-rv-tab" data-rv-filter="active">Activos / Visibles ({{ $kpis['active'] }})</button>
            <button type="button" class="cmi-rv-tab" data-rv-filter="hidden">Ocultos ({{ $kpis['hidden'] }})</button>
            <button type="button" class="cmi-rv-tab" data-rv-filter="google">Google Reviews ({{ $kpis['google'] }})</button>
            <button type="button" class="cmi-rv-tab" data-rv-filter="manual">Manuales ({{ $kpis['manual'] }})</button>
        </div>

        <table id="reviews-table" class="display responsive nowrap" style="width:100%;">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Autor</th>
                    <th>Origen</th>
                    <th>Calificación</th>
                    <th>Testimonio</th>
                    <th>Ubicación</th>
                    <th>Visibilidad (Activar / Ocultar)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviews as $rv)
                    @php
                        $sm = $rv->sourceMeta();
                        $photo = $rv->photoUrl();
                    @endphp
                    <tr data-rv-source="{{ $rv->source }}" data-rv-active="{{ $rv->active === 'Si' ? 'active' : 'hidden' }}">
                        <td><strong>{{ $rv->display_order }}</strong></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                @if($photo)
                                    <img src="{{ $photo }}" alt="{{ $rv->author_name }}" class="cmi-rv-avatar" onerror="this.style.display='none';">
                                @else
                                    <span class="cmi-rv-initials">{{ $rv->authorInitials() }}</span>
                                @endif
                                <div>
                                    <strong style="color:#0f172a;display:block;">{{ $rv->author_name }}</strong>
                                    <small style="color:#64748b;">{{ $rv->author_role ?: 'Cliente Verificado' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="cmi-rv-pill" style="background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">{{ $sm['label'] }}</span>
                            @if($rv->featured === 'Si')
                                <span class="cmi-rv-pill" style="background:#fef3c7;color:#92400e;">★ Destacado</span>
                            @endif
                        </td>
                        <td data-order="{{ $rv->rating }}">
                            <span class="cmi-rv-stars" title="{{ $rv->rating }} de 5 estrellas">
                                @for($i = 1; $i <= 5; $i++){{ $i <= $rv->rating ? '★' : '☆' }}@endfor
                            </span>
                            <small style="color:#475569;font-weight:700;">({{ $rv->rating }}/5)</small>
                        </td>
                        <td style="white-space:normal;min-width:240px;max-width:340px;font-size:12.5px;color:#334155;">
                            “{{ \Illuminate\Support\Str::limit($rv->comment, 115) }}”
                        </td>
                        <td>
                            <span class="cmi-rv-pill" style="background:#f1f5f9;color:#334155;">{{ $placementOptions[$rv->placement] ?? $rv->placement }}</span>
                        </td>
                        <td>
                            <button type="button"
                                class="cmi-rv-toggle-btn {{ $rv->active === 'Si' ? 'is-on' : 'is-off' }}"
                                onclick="cmiToggleReviewActive(this, {{ $rv->id }}, '{{ route('backoffice.review.toggle_active', $rv->id) }}')"
                                title="Clic para cambiar entre Visible y Oculto">
                                <i class="material-icons" style="font-size:15px;">{{ $rv->active === 'Si' ? 'visibility' : 'visibility_off' }}</i>
                                <span>{{ $rv->active === 'Si' ? 'Activo (Visible)' : 'Oculto' }}</span>
                            </button>
                        </td>
                        <td>
                            <div style="display:inline-flex;gap:5px;flex-wrap:wrap;">
                                <a href="{{ route('backoffice.review.show', $rv->id) }}" class="btn btn-small green darken-3 white-text" style="padding:0 9px;height:28px;line-height:28px;">Ver</a>
                                <a href="{{ route('backoffice.review.edit', $rv->id) }}" class="btn btn-small blue darken-2 white-text" style="padding:0 9px;height:28px;line-height:28px;">Editar</a>
                                <form method="POST" action="{{ route('backoffice.review.toggle_featured', $rv->id) }}" style="margin:0;display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-small amber darken-3 white-text" style="padding:0 8px;height:28px;line-height:28px;" title="Destacar / Quitar destacado">★</button>
                                </form>
                                <form method="POST" action="{{ route('backoffice.review.destroy', $rv->id) }}" onsubmit="return confirm('¿Enviar este testimonio a la papelera?');" style="margin:0;display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small red darken-2 white-text" style="padding:0 9px;height:28px;line-height:28px;">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('foot')
    <script src="{{ asset('libs/DataTables/datatables.min.js') }}"></script>
    <script>
    (function () {
        var CSRF = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : @json(csrf_token());

        window.cmiToggleRvDrawer = function (id) {
            ['drawerGConfig', 'drawerGImport'].forEach(function (d) {
                var el = document.getElementById(d);
                if (!el) return;
                if (d === id) el.classList.toggle('is-open');
                else el.classList.remove('is-open');
            });
        };

        window.cmiToggleReviewActive = function (btn, id, url) {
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
                btn.innerHTML = '<i class="material-icons" style="font-size:15px;">' + (isOn ? 'visibility' : 'visibility_off') + '</i><span>' + (isOn ? 'Activo (Visible)' : 'Oculto') + '</span>';
                var tr = btn.closest('tr');
                if (tr) tr.setAttribute('data-rv-active', isOn ? 'active' : 'hidden');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'success', title: isOn ? 'Testimonio Activado' : 'Testimonio Ocultado', text: data.message, timer: 1800, showConfirmButton: false });
                }
            })
            .catch(function () { btn.disabled = false; });
        };

        document.addEventListener('DOMContentLoaded', function () {
            var dt = null;
            if (window.jQuery && jQuery.fn.DataTable) {
                dt = jQuery('#reviews-table').DataTable({
                    responsive: true,
                    order: [[0, 'asc']],
                    pageLength: 15,
                    dom: 'Bfrtip',
                    buttons: ['pdfHtml5', 'excelHtml5', 'csvHtml5', 'print', 'copyHtml5']
                });
            }

            document.querySelectorAll('#rvFilterTabs [data-rv-filter]').forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var flt = this.getAttribute('data-rv-filter');
                    document.querySelectorAll('#rvFilterTabs [data-rv-filter]').forEach(function (b) { b.classList.remove('is-active'); });
                    this.classList.add('is-active');

                    document.querySelectorAll('#reviews-table tbody tr').forEach(function (tr) {
                        var src = tr.getAttribute('data-rv-source');
                        var act = tr.getAttribute('data-rv-active');
                        var show = (flt === 'all') || (flt === src) || (flt === act);
                        tr.style.display = show ? '' : 'none';
                    });
                });
            });
        });
    })();
    </script>
@endsection
