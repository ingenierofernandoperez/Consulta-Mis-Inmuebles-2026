@extends('theme.backoffice.layouts.admin')

@section('title', 'Centro SEO, robots.txt, Sitemap XML y Google Search Console')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .seo-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 18px; }
        @media (max-width: 980px) { .seo-grid-2 { grid-template-columns: minmax(0, 1fr); } }
        .seo-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            margin-bottom: 18px;
        }
        .seo-card-h {
            margin: 0 0 12px;
            font-size: 14.5px;
            font-weight: 800;
            color: #0f291e;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .seo-card-h .lhs { display: inline-flex; align-items: center; gap: 7px; }
        .seo-card-h i { font-size: 20px; color: #1b5e20; }
        .seo-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }
        .seo-badge.ok { background: #dcfce7; color: #166534; }
        .seo-badge.warn { background: #fef3c7; color: #92400e; }
        .seo-badge.err { background: #fee2e2; color: #991b1b; }
        .seo-badge.info { background: #e0f2fe; color: #075985; }
        .seo-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 9px;
            border: none;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .seo-btn i.material-icons { user-select: none; }
        .seo-btn-green { background: #1b5e20; color: #ffffff !important; }
        .seo-btn-green:hover { background: #14532d; }
        .seo-btn-blue { background: #0369a1; color: #ffffff !important; }
        .seo-btn-blue:hover { background: #075985; }
        .seo-btn-amber { background: #d97706; color: #ffffff !important; }
        .seo-btn-amber:hover { background: #b45309; }
        .seo-btn-outline { background: #f8fafc; color: #0f172a !important; border: 1px solid #cbd5e1; }
        .seo-btn-outline:hover { background: #e2e8f0; }
        .seo-f label { display: block; font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 5px; }
        .seo-f input[type="text"],
        .seo-f input[type="url"],
        .seo-f textarea {
            width: 100%;
            border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important;
            padding: 9px 12px !important;
            font-size: 13px !important;
            color: #0f172a !important;
            background: #ffffff !important;
            box-sizing: border-box !important;
            margin: 0 !important;
            box-shadow: none !important;
        }
        .seo-f textarea.code-box {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
            font-size: 12px !important;
            line-height: 1.5 !important;
            min-height: 220px;
            background: #0f172a !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }
        .seo-pill-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
        .seo-stat-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
        }
        .seo-stat-chip span { color: #15803d; font-weight: 800; margin-left: 4px; }
        .seo-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        .seo-table th { background: #f8fafc; color: #334155; font-weight: 800; padding: 8px 10px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        .seo-table td { padding: 7px 10px; border-bottom: 1px solid #f1f5f9; color: #0f172a; vertical-align: middle; }
        .seo-chk {
            position: static !important;
            opacity: 1 !important;
            pointer-events: auto !important;
            width: 16px !important;
            height: 16px !important;
            accent-color: #1b5e20;
            margin: 0 !important;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:#0f172a;">Sistemas</a></li>
    <li class="breadcrumb-item active">SEO &amp; Google Search Console</li>
@endsection

@section('content')
@php
    $gscConnected = ($diag['gsc_status'] ?? '') === 'connected';
    $idxConnected = ($diag['indexing_status'] ?? '') === 'connected';
    $counts = $health['counts'] ?? [];
@endphp

<div class="section cmi-bo-wrap">
    @if(session('success'))
        <div style="background:#dcfce7;border:1px solid #86efac;border-left:4px solid #15803d;border-radius:10px;padding:12px 16px;margin-bottom:14px;color:#14532d;font-weight:600;font-size:13px;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:#fef2f2;border:1px solid #fecaca;border-left:4px solid #dc2626;border-radius:10px;padding:12px 16px;margin-bottom:14px;color:#991b1b;font-weight:600;font-size:13px;line-height:1.5;">
            <div>{{ session('error') }}</div>
            @if(session('error_action_url'))
                <div style="margin-top:8px;">
                    <a href="{{ session('error_action_url') }}" target="_blank" rel="noopener"
                       style="display:inline-flex;align-items:center;gap:6px;background:#0369a1;color:#ffffff !important;padding:7px 13px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">
                        {{ session('error_action_label', 'Abrir enlace de configuración') }} →
                    </a>
                </div>
            @endif
        </div>
    @endif

    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'travel_explore',
        'title' => 'Centro SEO, robots.txt, Sitemap XML y Google Search Console',
        'subtitle' => 'Controla la indexación de inmuebles, cursos, entidades, servicios, noticias y catálogos 3D en Google Search Console, Google Indexing API e IndexNow (Bing/Yandex).',
        'actions' => [
            ['url' => $sitemapUrl, 'label' => 'Ver sitemap.xml', 'icon' => 'account_tree', 'primary' => true],
            ['url' => $robotsUrl, 'label' => 'Ver robots.txt', 'icon' => 'smart_toy'],
            ['url' => 'https://search.google.com/search-console?resource_id=' . urlencode($cfg['site_url'] ?? 'https://consultamisinmuebles.com/'), 'label' => 'Abrir Google Search Console', 'icon' => 'open_in_new'],
        ],
    ])

    {{-- KPIS SEO --}}
    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">link</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $health['total_urls'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">URLs en Sitemap XML</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico {{ $gscConnected ? 'is-green' : 'is-amber' }}"><i class="material-icons">search</i></div>
            <div>
                <div class="cmi-kpi-val" style="font-size:16px;">{{ $gscConnected ? 'Conectado' : 'Pendiente API' }}</div>
                <div class="cmi-kpi-lbl">Google Search Console API</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">bolt</i></div>
            <div>
                <div class="cmi-kpi-val" style="font-size:16px;">Activo</div>
                <div class="cmi-kpi-lbl">IndexNow (Bing / Yandex)</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">verified</i></div>
            <div>
                <div class="cmi-kpi-val" style="font-size:16px;">{{ ($health['robots_exists'] && $health['has_sitemap_ref'] && $health['blocks_private']) ? '100% Óptimo' : 'Revisar' }}</div>
                <div class="cmi-kpi-lbl">Salud robots.txt 2026</div>
            </div>
        </div>
    </div>

    {{-- CONEXIÓN GOOGLE SEARCH CONSOLE + ACCIONES 1-CLIC --}}
    <div class="seo-grid-2">
        <div class="seo-card" style="margin-bottom:0;border-left:4px solid {{ $gscConnected ? '#15803d' : '#d97706' }};">
            <div class="seo-card-h">
                <span class="lhs"><i class="material-icons">cloud_done</i> Estado Google Search Console &amp; Indexing API</span>
                <span class="seo-badge {{ $gscConnected ? 'ok' : 'warn' }}">{{ $gscConnected ? 'API Conectada' : 'Activación Requerida' }}</span>
            </div>

            <div style="font-size:12.5px;color:#334155;line-height:1.5;margin-bottom:12px;">
                <div><strong>Proyecto Google Cloud:</strong> <code>{{ $diag['project_id'] ?: 'No detectado' }}</code></div>
                <div>
                    <strong>Cuenta de Servicio (Service Account):</strong>
                    <code id="saEmailCode" style="word-break:break-all;">{{ $diag['client_email'] ?: 'Sin archivo credentials.json' }}</code>
                    @if(!empty($diag['client_email']))
                        <button type="button" id="btnCopySaEmail" style="border:1px solid #cbd5e1;background:#f8fafc;border-radius:6px;padding:2px 7px;font-size:11px;font-weight:700;cursor:pointer;margin-left:4px;">Copiar</button>
                    @endif
                </div>
                <div style="margin-top:6px;">
                    <strong>Search Console API:</strong>
                    <span class="seo-badge {{ $gscConnected ? 'ok' : 'warn' }}">{{ $gscConnected ? 'Activa (' . ($diag['matched_site_url'] ?? '') . ')' : $diag['gsc_status'] }}</span>
                    @if(!empty($diag['gsc_permission_level']))
                        <span class="seo-badge {{ $diag['gsc_permission_level'] === 'siteOwner' ? 'ok' : 'info' }}" style="margin-left:4px;">
                            Permiso: {{ $diag['gsc_permission_level'] === 'siteOwner' ? 'Propietario (siteOwner)' : 'Completo (' . $diag['gsc_permission_level'] . ')' }}
                        </span>
                    @endif
                </div>
                <div style="margin-top:4px;">
                    <strong>Web Search Indexing API:</strong>
                    <span class="seo-badge {{ $idxConnected ? 'ok' : 'warn' }}">{{ $idxConnected ? 'Activa (Propietario verificado)' : ($diag['indexing_status'] === 'needs_owner' ? 'Requiere Propietario delegado' : $diag['indexing_status']) }}</span>
                </div>
            </div>

            @if(!$gscConnected || !$idxConnected)
                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:11px 13px;font-size:12px;color:#78350f;margin-bottom:12px;">
                    @if($gscConnected && ($diag['indexing_status'] ?? '') === 'needs_owner')
                        <strong>Último paso (30 segundos) para habilitar Google Web Search Indexing API:</strong>
                        <p style="margin:5px 0 6px;line-height:1.5;">
                            Google Search Console ya está <strong>conectado</strong> (el envío de Sitemap y la analítica funcionan al 100%), pero tu cuenta de servicio tiene permiso <code>{{ $diag['gsc_permission_level'] ?: 'siteFullUser' }}</code> (Completo) y <strong>Google Indexing API exige Propietario delegado (<code>siteOwner</code>)</strong>:
                        </p>
                        <ol style="margin:4px 0 0 18px;padding:0;line-height:1.55;">
                            <li>Abre <a href="{{ $diag['owner_delegation_url'] ?? 'https://www.google.com/webmasters/verification/details?hl=es&domain=consultamisinmuebles.com' }}" target="_blank" rel="noopener" style="color:#0369a1;font-weight:800;text-decoration:underline;">Google Webmaster Central → Propietarios verificados de consultamisinmuebles.com →</a></li>
                            <li>Haz clic en <strong>"Añadir un propietario"</strong> y pega <code>{{ $diag['client_email'] }}</code>.</li>
                            <li>Recarga esta página y pulsa <strong>"Notificar a Google Indexing API"</strong>.</li>
                        </ol>
                    @else
                        <strong>Pasos únicos en tu cuenta de Google (2 minutos):</strong>
                        <ol style="margin:6px 0 0 18px;padding:0;line-height:1.55;">
                            @if(!empty($diag['gsc_activation_url']))
                                <li>Activa <strong>Google Search Console API</strong>: <a href="{{ $diag['gsc_activation_url'] }}" target="_blank" rel="noopener" style="color:#0369a1;font-weight:800;text-decoration:underline;">Habilitar Search Console API →</a></li>
                            @endif
                            @if(!empty($diag['indexing_activation_url']))
                                <li>Activa <strong>Web Search Indexing API</strong>: <a href="{{ $diag['indexing_activation_url'] }}" target="_blank" rel="noopener" style="color:#0369a1;font-weight:800;text-decoration:underline;">Habilitar Indexing API →</a></li>
                            @endif
                            <li>Agrega <code>{{ $diag['client_email'] }}</code> como <strong>Propietario delegado</strong> en <a href="{{ $diag['owner_delegation_url'] ?? 'https://www.google.com/webmasters/verification/details?hl=es&domain=consultamisinmuebles.com' }}" target="_blank" rel="noopener" style="color:#0369a1;font-weight:800;text-decoration:underline;">Google Webmaster Central → Propietarios verificados →</a></li>
                        </ol>
                    @endif
                </div>
            @endif

            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <form method="POST" action="{{ route('backoffice.sistemas.seo.refresh_sitemap') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="seo-btn seo-btn-outline"><i class="material-icons" style="font-size:16px;">refresh</i> Regenerar Sitemap</button>
                </form>
                <form method="POST" action="{{ route('backoffice.sistemas.seo.sync_gsc_sitemap') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="seo-btn seo-btn-green"><i class="material-icons" style="font-size:16px;">cloud_upload</i> Enviar Sitemap a Google</button>
                </form>
                <form method="POST" action="{{ route('backoffice.sistemas.seo.submit_indexnow') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="seo-btn seo-btn-blue"><i class="material-icons" style="font-size:16px;">bolt</i> Enviar Todo a IndexNow</button>
                </form>
            </div>

            @if(!empty($cfg['last_sitemap_sync']) || !empty($cfg['last_indexnow_sync']))
                <div style="margin-top:12px;padding-top:10px;border-top:1px dashed #cbd5e1;font-size:11.5px;color:#475569;">
                    @if(!empty($cfg['last_sitemap_sync']))
                        <div><strong>Último envío Sitemap GSC:</strong> {{ $cfg['last_sitemap_sync'] }} · {{ $cfg['last_sitemap_status'] }}</div>
                    @endif
                    @if(!empty($cfg['last_indexnow_sync']))
                        <div><strong>Último envío IndexNow:</strong> {{ $cfg['last_indexnow_sync'] }} · {{ $cfg['last_indexnow_status'] }}</div>
                    @endif
                    @if(!empty($cfg['last_indexing_sync']))
                        <div><strong>Último Google Indexing API:</strong> {{ $cfg['last_indexing_sync'] }} · {{ $cfg['last_indexing_status'] }}</div>
                    @endif
                </div>
            @endif
        </div>

        {{-- INSPECTOR DE URL EN VIVO + RESUMEN DEL SITEMAP --}}
        <div class="seo-card" style="margin-bottom:0;">
            <div class="seo-card-h">
                <span class="lhs"><i class="material-icons">manage_search</i> Desglose del Sitemap XML e Inspector de URLs</span>
                <span class="seo-badge info">{{ $health['total_urls'] }} URLs + Imágenes</span>
            </div>

            <div class="seo-pill-row">
                <div class="seo-stat-chip">Páginas Base<span>{{ $counts['core'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Inmuebles<span>{{ $counts['inmuebles'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Catálogos 3D<span>{{ $counts['catalogos'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Cursos<span>{{ $counts['cursos'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Servicios<span>{{ $counts['servicios'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Simuladores<span>{{ $counts['simuladores'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Noticias<span>{{ $counts['noticias'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Agentes<span>{{ $counts['agentes'] ?? 0 }}</span></div>
                <div class="seo-stat-chip">Enseres<span>{{ $counts['enseres'] ?? 0 }}</span></div>
            </div>

            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;margin-bottom:12px;">
                <label for="inspectUrlInput" style="display:block;font-size:12px;font-weight:800;color:#0f291e;margin-bottom:6px;">
                    Inspeccionar URL en Google Search Console (URL Inspection API)
                </label>
                <div style="display:flex;gap:8px;">
                    <input type="url" id="inspectUrlInput" value="{{ \App\Http\Controllers\SitemapController::baseUrl() }}/cursos-y-capacitaciones"
                        style="flex:1;height:38px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;font-size:12.5px;color:#0f172a;background:#fff;">
                    <button type="button" id="btnInspectUrl" class="seo-btn seo-btn-blue" style="height:38px;padding:0 14px;">
                        <i class="material-icons" style="font-size:16px;">search</i> Inspeccionar
                    </button>
                </div>
                <div id="inspectUrlResult" style="display:none;margin-top:8px;font-size:12px;padding:8px 10px;border-radius:8px;"></div>
            </div>

            <div style="font-size:12px;color:#475569;line-height:1.5;">
                <strong>Verificación IndexNow activa:</strong>
                <a href="{{ \App\Http\Controllers\SitemapController::baseUrl() }}/{{ $health['indexnow_key'] }}.txt" target="_blank" rel="noopener" style="color:#1b5e20;font-weight:700;">
                    /{{ $health['indexnow_key'] }}.txt
                </a>
                <br>
                <strong>Etiquetas SEO activas en todas las páginas públicas:</strong> Canonical limpio HTTPS, <code>hreflang="es-CO"</code>, Open Graph 1200×630, Twitter Cards, Schema.org JSON-LD (<code>RealEstateAgent</code>, <code>WebSite</code>, <code>Course</code>, <code>Service</code>, <code>NewsArticle</code>, <code>FAQPage</code>, <code>CreativeWork</code>) y <code>noindex</code> en tokens privados QR.
            </div>
        </div>
    </div>

    {{-- INDEXAR NUEVAS PÁGINAS EN LOTE (GOOGLE INDEXING API + INDEXNOW) --}}
    <div class="seo-card">
        <div class="seo-card-h">
            <span class="lhs"><i class="material-icons">rocket_launch</i> Indexar Nuevas Páginas Prioritarias (Cursos, Entidades, Catálogos 3D, Inmuebles y Servicios)</span>
            <span class="seo-badge ok">Selección rápida en lote</span>
        </div>

        <form id="batchIndexForm" method="POST" action="{{ route('backoffice.sistemas.seo.submit_indexnow') }}">
            @csrf
            <div style="max-height:280px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:12px;">
                <table class="seo-table">
                    <thead>
                        <tr>
                            <th style="width:36px;"><input type="checkbox" id="chkAllSeoUrls" class="seo-chk" checked></th>
                            <th style="width:110px;">Sección</th>
                            <th>URL Pública</th>
                            <th style="width:85px;">Prioridad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($featuredUrls as $fu)
                            <tr>
                                <td><input type="checkbox" name="urls[]" value="{{ $fu['loc'] }}" class="seo-chk seo-url-chk" checked></td>
                                <td><span class="seo-badge info">{{ strtoupper($fu['group']) }}</span></td>
                                <td style="word-break:break-all;"><a href="{{ $fu['loc'] }}" target="_blank" rel="noopener" style="color:#0f291e;font-weight:600;text-decoration:none;">{{ $fu['loc'] }}</a></td>
                                <td><strong>{{ $fu['priority'] }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="seo-f" style="margin-bottom:12px;">
                <label for="manual_urls">URLs adicionales para solicitar indexación (una por línea, opcional)</label>
                <textarea id="manual_urls" name="manual_urls" rows="2" placeholder="https://consultamisinmuebles.com/curso/..."></textarea>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <button type="submit" class="seo-btn seo-btn-blue" formaction="{{ route('backoffice.sistemas.seo.submit_indexnow') }}">
                    <i class="material-icons" aria-hidden="true" style="font-size:16px;">bolt</i> Enviar Seleccionadas a IndexNow (Bing / Yandex)
                </button>
                <button type="submit" class="seo-btn seo-btn-green" formaction="{{ route('backoffice.sistemas.seo.submit_gsc_indexing') }}">
                    <i class="material-icons" aria-hidden="true" style="font-size:16px;">send</i> Notificar a Google Indexing API
                </button>
            </div>
        </form>
    </div>

    {{-- CONFIGURACIÓN GOOGLE SEARCH CONSOLE META TAG + EDITOR ROBOTS.TXT --}}
    <div class="seo-card">
        <div class="seo-card-h">
            <span class="lhs"><i class="material-icons">tune</i> Verificación HTML de Google Search Console y Editor de robots.txt</span>
        </div>
        <form method="POST" action="{{ route('backoffice.sistemas.seo.save_config') }}">
            @csrf
            <div class="seo-grid-2" style="margin-bottom:12px;">
                <div class="seo-f">
                    <label for="site_url">Propiedad en Google Search Console</label>
                    <input type="text" id="site_url" name="site_url" value="{{ old('site_url', $cfg['site_url'] ?? 'https://consultamisinmuebles.com/') }}" placeholder="https://consultamisinmuebles.com/ o sc-domain:consultamisinmuebles.com" required>
                </div>
                <div class="seo-f">
                    <label for="google_site_verification">Meta Tag <code>google-site-verification</code> (pega el código o toda la etiqueta &lt;meta&gt;)</label>
                    <input type="text" id="google_site_verification" name="google_site_verification" value="{{ old('google_site_verification', $cfg['google_site_verification'] ?? '') }}" placeholder="Ej: AbCdEf123456... (se inyecta automáticamente en todo el portal)">
                </div>
            </div>

            <div class="seo-f" style="margin-bottom:12px;">
                <label for="robots_content">Contenido actual de <code>public/robots.txt</code></label>
                <textarea id="robots_content" name="robots_content" class="code-box">{{ old('robots_content', $health['robots_content']) }}</textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;">
                <button type="submit" class="seo-btn seo-btn-green">
                    <i class="material-icons" style="font-size:16px;">save</i> Guardar Configuración SEO y robots.txt
                </button>
            </div>
        </form>
    </div>

    {{-- HISTORIAL DE SINCRONIZACIONES Y RENDIMIENTO GSC --}}
    @if(!empty($analyticsGsc['ok']) && !empty($analyticsGsc['rows']))
        <div class="seo-card">
            <div class="seo-card-h">
                <span class="lhs"><i class="material-icons">insights</i> Rendimiento Orgánico Google Search Console (Últimos 28 días)</span>
            </div>
            <table class="seo-table">
                <thead>
                    <tr>
                        <th>Página</th>
                        <th>Clics</th>
                        <th>Impresiones</th>
                        <th>CTR</th>
                        <th>Posición Media</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($analyticsGsc['rows'] as $row)
                        <tr>
                            <td style="word-break:break-all;">{{ $row['keys'][0] ?? '-' }}</td>
                            <td><strong>{{ number_format((int) ($row['clicks'] ?? 0)) }}</strong></td>
                            <td>{{ number_format((int) ($row['impressions'] ?? 0)) }}</td>
                            <td>{{ number_format(((float) ($row['ctr'] ?? 0)) * 100, 1) }}%</td>
                            <td>{{ number_format((float) ($row['position'] ?? 0), 1) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if(!empty($cfg['history']))
        <div class="seo-card">
            <div class="seo-card-h">
                <span class="lhs"><i class="material-icons">history</i> Historial de Sincronizaciones de Indexación</span>
            </div>
            <table class="seo-table">
                <thead>
                    <tr>
                        <th style="width:155px;">Fecha</th>
                        <th style="width:180px;">Canal</th>
                        <th style="width:90px;">Estado</th>
                        <th>Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cfg['history'] as $h)
                        <tr>
                            <td>{{ $h['at'] ?? '' }}</td>
                            <td><strong>{{ $h['channel'] ?? '' }}</strong></td>
                            <td><span class="seo-badge {{ ($h['status'] ?? '') === 'OK' ? 'ok' : 'err' }}">{{ $h['status'] ?? '' }}</span></td>
                            <td>{{ $h['detail'] ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@section('foot')
<script>
(function () {
    var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    var chkAll = document.getElementById('chkAllSeoUrls');
    if (chkAll) {
        chkAll.addEventListener('change', function () {
            document.querySelectorAll('.seo-url-chk').forEach(function (cb) { cb.checked = chkAll.checked; });
        });
    }

    var btnCopy = document.getElementById('btnCopySaEmail');
    if (btnCopy) {
        btnCopy.addEventListener('click', function () {
            var txt = document.getElementById('saEmailCode')?.textContent || '';
            if (navigator.clipboard && txt) {
                navigator.clipboard.writeText(txt);
                btnCopy.textContent = '¡Copiado!';
                setTimeout(function () { btnCopy.textContent = 'Copiar'; }, 2000);
            }
        });
    }

    var btnInspect = document.getElementById('btnInspectUrl');
    if (btnInspect) {
        btnInspect.addEventListener('click', function () {
            var url = (document.getElementById('inspectUrlInput')?.value || '').trim();
            var box = document.getElementById('inspectUrlResult');
            if (!url || !box) return;
            box.style.display = 'block';
            box.style.background = '#f1f5f9';
            box.style.color = '#334155';
            box.textContent = 'Consultando Google URL Inspection API...';
            btnInspect.disabled = true;

            fetch("{{ route('backoffice.sistemas.seo.inspect_url') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ url: url })
            })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                btnInspect.disabled = false;
                if (d && d.ok) {
                    box.style.background = '#dcfce7';
                    box.style.color = '#14532d';
                    box.innerHTML = '<strong>Veredicto:</strong> ' + (d.verdict || '-') +
                        ' · <strong>Estado:</strong> ' + (d.coverage_state || d.indexing_state || '-') +
                        ' · <strong>Último rastreo:</strong> ' + (d.last_crawl || 'Pendiente') +
                        ' · <strong>Robots:</strong> ' + (d.robots_state || '-');
                } else {
                    box.style.background = '#fef2f2';
                    box.style.color = '#991b1b';
                    box.textContent = (d && d.message) ? d.message : 'No se pudo inspeccionar la URL.';
                }
            })
            .catch(function () {
                btnInspect.disabled = false;
                box.style.background = '#fef2f2';
                box.style.color = '#991b1b';
                box.textContent = 'Error de conexión al inspeccionar la URL.';
            });
        });
    }
})();
</script>
@endsection
