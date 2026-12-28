@php
    $__rd = $roleDashboard ?? [];
    $__rdKpis = $__rd['kpis'] ?? [];
    $__rdChart = $__rd['chart'] ?? null;
    $__rdTables = $__rd['tables'] ?? [];
    $__rdQuick = $__rd['quick_modules'] ?? [];
    $__rdCallout = $__rd['callout'] ?? null;
@endphp

@if($__rdCallout)
    <div style="margin-bottom:18px;padding:14px 18px;border-radius:12px;background:{{ $__rdCallout['bg'] ?? '#f0fdf4' }};border:1px solid {{ $__rdCallout['border'] ?? '#bbf7d0' }};color:{{ $__rdCallout['color'] ?? '#14532d' }};display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <div style="width:40px;height:40px;border-radius:10px;background:#fff;color:{{ $__rdCallout['color'] ?? '#14532d' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 8px rgba(0,0,0,.06);">
            <i class="material-icons">{{ $__rdCallout['icon'] ?? 'info' }}</i>
        </div>
        <div>
            <div style="font-weight:800;font-size:13.8px;">{{ $__rdCallout['title'] ?? '' }}</div>
            <div style="font-size:12.6px;margin-top:2px;color:#334155;">{{ $__rdCallout['text'] ?? '' }}</div>
        </div>
    </div>
@endif

{{-- 1. KPIs ESPECÍFICOS DEL ROL --}}
@if(!empty($__rdKpis))
    <div class="cmi-section-heading">
        <h5>
            <i class="material-icons">{{ $__rd['role_icon'] ?? 'dashboard' }}</i>
            Indicadores Clave · {{ $__rd['role_name'] ?? 'Mi Rol' }}
        </h5>
        <span class="cmi-mini-stat">{{ $__rd['role_category'] ?? 'Panel Especializado' }}</span>
    </div>

    <div class="cmi-kpi-grid-4">
        @foreach($__rdKpis as $__k)
            <a href="{{ $__k['url'] ?? '#' }}" class="cmi-kpi-card" style="text-decoration:none;border-top:3px solid {{ $__k['color'] ?? '#15803d' }};">
                <div>
                    <div class="cmi-kpi-val" style="color:{{ $__k['color'] ?? '#0f172a' }};">{{ $__k['value'] ?? '0' }}</div>
                    <div class="cmi-kpi-lbl">{{ $__k['label'] ?? '' }}</div>
                    @if(!empty($__k['sub']))
                        <div class="cmi-kpi-sub">{{ $__k['sub'] }}</div>
                    @endif
                </div>
                <div class="cmi-kpi-icon" style="background:{{ $__k['bg'] ?? '#f1f5f9' }};color:{{ $__k['color'] ?? '#0f172a' }};">
                    <i class="material-icons">{{ $__k['icon'] ?? 'insights' }}</i>
                </div>
            </a>
        @endforeach
    </div>
@endif

{{-- 2. GRÁFICA ESPECÍFICA DEL ROL (Contador / Abogado) --}}
@if(!empty($__rdChart))
    <div class="cmi-dash-card" style="margin-bottom:22px;">
        <div class="cmi-dash-card-header">
            <div class="cmi-dash-card-title-group">
                <div class="cmi-dash-icon-pill" style="background:#e8f5e9;color:#15803d;">
                    <i class="material-icons">{{ ($__rdChart['type'] ?? 'bar') === 'doughnut' ? 'donut_large' : 'bar_chart' }}</i>
                </div>
                <div>
                    <h6 class="cmi-dash-card-title">{{ $__rdChart['title'] ?? 'Resumen Gráfico' }}</h6>
                    <p class="cmi-dash-card-subtitle">{{ $__rdChart['subtitle'] ?? '' }}</p>
                </div>
            </div>
        </div>
        <div class="cmi-chart-body">
            <div class="cmi-chart-canvas-wrap" style="height:260px;">
                <canvas id="roleCustomChart"></canvas>
            </div>
        </div>
    </div>
@endif

{{-- 3. GRÁFICAS INMOBILIARIAS PARA AGENTE --}}
@if(!empty($__rd['show_property_charts']))
    <div class="cmi-chart-grid-2">
        <div class="cmi-dash-card">
            <div class="cmi-dash-card-header">
                <div class="cmi-dash-card-title-group">
                    <div class="cmi-dash-icon-pill" style="background:#e8f5e9;color:#2e7d32;">
                        <i class="material-icons">assessment</i>
                    </div>
                    <div>
                        <h6 class="cmi-dash-card-title">Inmuebles por Categoría</h6>
                        <p class="cmi-dash-card-subtitle">Distribución actual del portafolio comercial</p>
                    </div>
                </div>
            </div>
            <div class="cmi-chart-body">
                <div class="cmi-chart-canvas-wrap" style="height:240px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>

        <div class="cmi-dash-card">
            <div class="cmi-dash-card-header">
                <div class="cmi-dash-card-title-group">
                    <div class="cmi-dash-icon-pill" style="background:#fff3e0;color:#ef6c00;">
                        <i class="material-icons">donut_large</i>
                    </div>
                    <div>
                        <h6 class="cmi-dash-card-title">Inmuebles por Estado</h6>
                        <p class="cmi-dash-card-subtitle">Proporción de Venta, Arriendo y Duales</p>
                    </div>
                </div>
            </div>
            <div class="cmi-chart-body">
                <div class="cmi-chart-canvas-wrap" style="height:240px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- 4. ANALÍTICA GA4 PARA MARKETING Y CONTENIDOS --}}
@if(!empty($__rd['show_ga4']))
    <div class="cmi-section-heading">
        <h5><i class="material-icons">assessment</i> Google Analytics 4 · Rendimiento Digital (30 días)</h5>
        <span class="cmi-ga-status-pill"><span class="cmi-ga-dot"></span> Conexión GA4 activa</span>
    </div>
    <div class="cmi-kpi-grid-5">
        <div class="cmi-kpi-card" style="border-top:3px solid #2196f3;">
            <div>
                <div class="cmi-kpi-val" style="color:#1565c0;">{{ number_format($gaStats['activeUsers'] ?? 0) }}</div>
                <div class="cmi-kpi-lbl">Usuarios Activos</div>
            </div>
            <div class="cmi-kpi-icon" style="background:#e3f2fd;color:#1976d2;"><i class="material-icons">group</i></div>
        </div>
        <div class="cmi-kpi-card" style="border-top:3px solid #4caf50;">
            <div>
                <div class="cmi-kpi-val" style="color:#2e7d32;">{{ number_format($gaStats['sessions'] ?? 0) }}</div>
                <div class="cmi-kpi-lbl">Visitas Totales</div>
            </div>
            <div class="cmi-kpi-icon" style="background:#e8f5e9;color:#2e7d32;"><i class="material-icons">timeline</i></div>
        </div>
        <div class="cmi-kpi-card" style="border-top:3px solid #ff9800;">
            <div>
                <div class="cmi-kpi-val" style="color:#e65100;">{{ number_format($gaStats['pageViews'] ?? 0) }}</div>
                <div class="cmi-kpi-lbl">Vistas de Páginas</div>
            </div>
            <div class="cmi-kpi-icon" style="background:#fff3e0;color:#ef6c00;"><i class="material-icons">visibility</i></div>
        </div>
        <div class="cmi-kpi-card" style="border-top:3px solid #9c27b0;">
            <div>
                <div class="cmi-kpi-val" style="color:#6a1b9a;">{{ gmdate("i:s", (int) ($gaStats['averageSessionDuration'] ?? 0)) }}</div>
                <div class="cmi-kpi-lbl">Tiempo Medio</div>
            </div>
            <div class="cmi-kpi-icon" style="background:#f3e5f5;color:#7b1fa2;"><i class="material-icons">timer</i></div>
        </div>
        <div class="cmi-kpi-card" style="border-top:3px solid #f44336;">
            <div>
                <div class="cmi-kpi-val" style="color:#c62828;">{{ number_format(($gaStats['engagementRate'] ?? 0) * 100, 1) }}%</div>
                <div class="cmi-kpi-lbl">Interacción</div>
            </div>
            <div class="cmi-kpi-icon" style="background:#ffebee;color:#c62828;"><i class="material-icons">touch_app</i></div>
        </div>
    </div>

    @php
        $__mkMaxSrc = !empty($gaTrafficSources) ? max(array_column($gaTrafficSources, 'sessions')) : 0;
        $__mkMaxCtry = !empty($gaTopCountries) ? max(array_column($gaTopCountries, 'sessions')) : 0;
    @endphp
    <div class="cmi-chart-grid-3">
        <div class="cmi-dash-card">
            <div class="cmi-dash-card-header">
                <div class="cmi-dash-card-title-group">
                    <div class="cmi-dash-icon-pill" style="background:#e3f2fd;color:#1976d2;"><i class="material-icons">devices</i></div>
                    <div>
                        <h6 class="cmi-dash-card-title">Dispositivos (GA4)</h6>
                        <p class="cmi-dash-card-subtitle">Sesiones por dispositivo</p>
                    </div>
                </div>
            </div>
            <div class="cmi-chart-body">
                <div class="cmi-chart-canvas-wrap" style="height:230px;"><canvas id="gaDeviceChart"></canvas></div>
            </div>
        </div>
        <div class="cmi-dash-card">
            <div class="cmi-dash-card-header">
                <div class="cmi-dash-card-title-group">
                    <div class="cmi-dash-icon-pill" style="background:#e8f5e9;color:#2e7d32;"><i class="material-icons">share</i></div>
                    <div>
                        <h6 class="cmi-dash-card-title">Fuentes de Tráfico</h6>
                        <p class="cmi-dash-card-subtitle">Canales de adquisición</p>
                    </div>
                </div>
            </div>
            <div class="cmi-rank-list">
                @forelse(($gaTrafficSources ?? []) as $source)
                    @php $__pS = $__mkMaxSrc > 0 ? round(($source['sessions'] / $__mkMaxSrc) * 100) : 0; @endphp
                    <div>
                        <div class="cmi-rank-item-head">
                            <span class="cmi-rank-name">{{ $source['source'] }}</span>
                            <span class="cmi-rank-val">{{ number_format($source['sessions']) }}</span>
                        </div>
                        <div class="cmi-rank-track"><div class="cmi-rank-fill" style="width:{{ $__pS }}%;background:#22c55e;"></div></div>
                    </div>
                @empty
                    <p class="center-align grey-text" style="padding:30px 0;">Sin datos GA4.</p>
                @endforelse
            </div>
        </div>
        <div class="cmi-dash-card">
            <div class="cmi-dash-card-header">
                <div class="cmi-dash-card-title-group">
                    <div class="cmi-dash-icon-pill" style="background:#ede9fe;color:#6d28d9;"><i class="material-icons">public</i></div>
                    <div>
                        <h6 class="cmi-dash-card-title">Top Países</h6>
                        <p class="cmi-dash-card-subtitle">Ubicación de visitantes</p>
                    </div>
                </div>
            </div>
            <div class="cmi-rank-list">
                @forelse(($gaTopCountries ?? []) as $country)
                    @php $__pC = $__mkMaxCtry > 0 ? round(($country['sessions'] / $__mkMaxCtry) * 100) : 0; @endphp
                    <div>
                        <div class="cmi-rank-item-head">
                            <span class="cmi-rank-name">{{ $country['country'] }}</span>
                            <span class="cmi-rank-val">{{ number_format($country['sessions']) }}</span>
                        </div>
                        <div class="cmi-rank-track"><div class="cmi-rank-fill" style="width:{{ $__pC }}%;background:#7c3aed;"></div></div>
                    </div>
                @empty
                    <p class="center-align grey-text" style="padding:30px 0;">Sin datos GA4.</p>
                @endforelse
            </div>
        </div>
    </div>
@endif

{{-- 5. TABLAS DE ACTIVIDAD RECIENTE ESPECÍFICAS DEL ROL --}}
@if(!empty($__rdTables))
    <div style="display:grid;grid-template-columns:repeat({{ count($__rdTables) > 1 ? 2 : 1 }}, minmax(0, 1fr));gap:18px;margin-bottom:22px;" class="cmi-role-tables-grid">
        @foreach($__rdTables as $__tbl)
            <div class="cmi-dash-card">
                <div class="cmi-dash-card-header">
                    <div class="cmi-dash-card-title-group">
                        <div class="cmi-dash-icon-pill" style="background:{{ $__tbl['bg'] ?? '#e8f5e9' }};color:{{ $__tbl['color'] ?? '#15803d' }};">
                            <i class="material-icons">{{ $__tbl['icon'] ?? 'list_alt' }}</i>
                        </div>
                        <div>
                            <h6 class="cmi-dash-card-title">{{ $__tbl['title'] ?? '' }}</h6>
                            <p class="cmi-dash-card-subtitle">{{ $__tbl['subtitle'] ?? '' }}</p>
                        </div>
                    </div>
                    @if(!empty($__tbl['more_url']))
                        <a href="{{ $__tbl['more_url'] }}" style="font-size:12px;font-weight:700;color:{{ $__tbl['color'] ?? '#15803d' }};text-decoration:none;">
                            {{ $__tbl['more_label'] ?? 'Ver todos →' }}
                        </a>
                    @endif
                </div>
                <div style="padding:12px 16px;overflow-x:auto;">
                    @if(empty($__tbl['rows']))
                        <div style="text-align:center;padding:24px 10px;color:#64748b;font-size:13px;">
                            {{ $__tbl['empty'] ?? 'Sin registros recientes.' }}
                        </div>
                    @else
                        <table style="width:100%;border-collapse:collapse;font-size:12.6px;">
                            <thead>
                                <tr>
                                    @foreach(($__tbl['headers'] ?? []) as $__th)
                                        <th style="text-align:left;padding:8px 10px;background:#f8fafc;color:#475569;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">{{ $__th }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($__tbl['rows'] as $__row)
                                    <tr style="border-bottom:1px solid #f1f5f9;">
                                        <td style="padding:9px 10px;font-weight:800;color:#0f172a;white-space:nowrap;">
                                            <a href="{{ $__row['url'] ?? '#' }}" style="color:#0f172a;text-decoration:none;">{{ $__row['col1'] ?? '' }}</a>
                                        </td>
                                        <td style="padding:9px 10px;color:#334155;">{{ $__row['col2'] ?? '' }}</td>
                                        <td style="padding:9px 10px;color:#0f172a;font-weight:700;white-space:nowrap;">{{ $__row['col3'] ?? '' }}</td>
                                        <td style="padding:9px 10px;white-space:nowrap;">
                                            <span class="cmi-badge-pill" style="background:{{ $__tbl['bg'] ?? '#f1f5f9' }};color:{{ $__tbl['color'] ?? '#334155' }};">{{ $__row['col4'] ?? '' }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- 6. ACCESOS DIRECTOS Y MÓDULOS CLAVE DEL ROL --}}
@if(!empty($__rdQuick))
    <div class="cmi-section-heading">
        <h5><i class="material-icons">apps</i> Accesos Rápidos de tu Rol ({{ $__rd['role_name'] ?? '' }})</h5>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(250px, 1fr));gap:14px;margin-bottom:22px;">
        @foreach($__rdQuick as $__qm)
            <a href="{{ $__qm['url'] ?? '#' }}"
               @if(!empty($__qm['target'])) target="{{ $__qm['target'] }}" rel="noopener" @endif
               class="cmi-kpi-card" style="text-decoration:none;align-items:flex-start;justify-content:flex-start;gap:13px;">
                <div class="cmi-kpi-icon" style="width:42px;height:42px;background:{{ $__qm['bg'] ?? '#f1f5f9' }};color:{{ $__qm['color'] ?? '#0f172a' }};">
                    <i class="material-icons" style="font-size:22px;">{{ $__qm['icon'] ?? 'arrow_forward' }}</i>
                </div>
                <div style="min-width:0;flex:1;">
                    <div style="font-size:13.6px;font-weight:800;color:#0f172a;line-height:1.25;">{{ $__qm['title'] ?? '' }}</div>
                    <div style="font-size:12px;color:#64748b;margin-top:3px;line-height:1.4;">{{ $__qm['desc'] ?? '' }}</div>
                </div>
            </a>
        @endforeach
    </div>
@endif
