@if(!empty($roleDashboard['executive_report']))
@php
    $__er = $roleDashboard['executive_report'];
    $__erTotals = $__er['totals'] ?? [];
    $__erRows = $__er['rows'] ?? [];
    $__erMax = !empty($__erRows) ? max(1, (int) ($__erRows[0]['total'] ?? 1)) : 1;
    $__erCsvUrl = route('backoffice.administracion.management_report_csv', request()->query());
@endphp

<div class="cmi-section-heading">
    <h5>
        <i class="material-icons">leaderboard</i>
        Reporte Gerencial de Gestión Consolidada por Usuario
    </h5>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <span class="cmi-mini-stat" style="background:#dcfce7;color:#14532d;">
            <i class="material-icons">date_range</i> {{ $__er['period_label'] ?? 'Histórico completo' }}
        </span>
        <a href="{{ $__erCsvUrl }}" class="btn btn-small waves-effect" style="background:#15803d;color:#fff !important;border-radius:8px;text-transform:none;font-weight:700;">
            <i class="material-icons left">file_download</i>Exportar CSV (Excel)
        </a>
        <button type="button" onclick="window.print()" class="btn btn-small waves-effect white black-text" style="border:1px solid #cbd5e1;box-shadow:none;border-radius:8px;text-transform:none;font-weight:700;">
            <i class="material-icons left">print</i>Imprimir
        </button>
    </div>
</div>

{{-- Resumen de Gestiones en el Período --}}
<div class="cmi-kpi-grid-4" style="margin-bottom:18px;">
    <div class="cmi-kpi-card" style="border-top:3px solid #14532d;">
        <div>
            <div class="cmi-kpi-val" style="color:#14532d;">{{ number_format((int) ($__erTotals['grand_total'] ?? 0)) }}</div>
            <div class="cmi-kpi-lbl">Gestiones Totales en Período</div>
            <div class="cmi-kpi-sub">{{ (int) ($__erTotals['active_contributors'] ?? 0) }} colaborador(es) con actividad</div>
        </div>
        <div class="cmi-kpi-icon" style="background:#dcfce7;color:#14532d;"><i class="material-icons">trending_up</i></div>
    </div>
    <div class="cmi-kpi-card" style="border-top:3px solid #0369a1;">
        <div>
            <div class="cmi-kpi-val" style="color:#0369a1;">{{ number_format((int) ($__erTotals['properties'] ?? 0)) }}</div>
            <div class="cmi-kpi-lbl">Inmuebles Publicados / Asignados</div>
            <div class="cmi-kpi-sub">{{ number_format((int) ($__erTotals['appointments'] ?? 0)) }} visitas y citas atendidas</div>
        </div>
        <div class="cmi-kpi-icon" style="background:#e0f2fe;color:#0369a1;"><i class="material-icons">location_city</i></div>
    </div>
    <div class="cmi-kpi-card" style="border-top:3px solid #4338ca;">
        <div>
            <div class="cmi-kpi-val" style="color:#4338ca;">{{ number_format((int) ($__erTotals['contracts'] ?? 0) + (int) ($__erTotals['certificates'] ?? 0)) }}</div>
            <div class="cmi-kpi-lbl">Contratos y Constancias QR</div>
            <div class="cmi-kpi-sub">{{ (int) ($__erTotals['contracts'] ?? 0) }} contratos · {{ (int) ($__erTotals['certificates'] ?? 0) }} constancias</div>
        </div>
        <div class="cmi-kpi-icon" style="background:#e0e7ff;color:#4338ca;"><i class="material-icons">gavel</i></div>
    </div>
    <div class="cmi-kpi-card" style="border-top:3px solid #b45309;">
        <div>
            <div class="cmi-kpi-val" style="color:#b45309;">{{ number_format((int) ($__erTotals['novelties'] ?? 0) + (int) ($__erTotals['finance_hr'] ?? 0)) }}</div>
            <div class="cmi-kpi-lbl">Novedades, Contabilidad y Nómina</div>
            <div class="cmi-kpi-sub">{{ (int) ($__erTotals['novelties'] ?? 0) }} novedades · {{ (int) ($__erTotals['finance_hr'] ?? 0) }} reg. contab./RRHH</div>
        </div>
        <div class="cmi-kpi-icon" style="background:#fef3c7;color:#b45309;"><i class="material-icons">assignment_late</i></div>
    </div>
</div>

{{-- Gráfica de Productividad + Tabla Detallada de Todos los Usuarios --}}
<div class="cmi-dash-card" style="margin-bottom:24px;">
    @if(!empty($__er['top_chart']['labels']))
        <div style="padding:16px 20px;border-bottom:1px solid #edf2f7;">
            <div style="font-size:13.5px;font-weight:800;color:#0f172a;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                <i class="material-icons" style="font-size:18px;color:#15803d;">bar_chart</i>
                Ranking de Productividad por Colaborador ({{ $__er['period_label'] ?? '' }})
            </div>
            <div style="position:relative;height:210px;width:100%;">
                <canvas id="execProductivityChart"></canvas>
            </div>
        </div>
    @endif

    <div style="padding:14px 18px;overflow-x:auto;">
        @if(empty($__erRows))
            <div style="text-align:center;padding:28px 12px;color:#64748b;font-size:13.5px;">
                No se registraron gestiones de usuarios en el período seleccionado (<strong>{{ $__er['period_label'] ?? '' }}</strong>). Prueba seleccionando <em>Este mes</em>, <em>Este año</em> o <em>Histórico</em>.
            </div>
        @else
            <table style="width:100%;border-collapse:collapse;font-size:12.6px;">
                <thead>
                    <tr>
                        <th style="text-align:left;padding:9px 10px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Colaborador / Rol</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Inmuebles</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Visitas</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Contratos</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Constancias</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Novedades</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Contab./RRHH</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Otras Ops.</th>
                        <th style="text-align:left;padding:9px 10px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;min-width:130px;">Total Gestión</th>
                        <th style="text-align:center;padding:9px 8px;background:#f8fafc;color:#334155;font-size:11px;font-weight:800;text-transform:uppercase;border-bottom:2px solid #e2e8f0;">Auditar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($__erRows as $__r)
                        @php $__pctBar = round((($__r['total'] ?? 0) / $__erMax) * 100); @endphp
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:10px;">
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <img src="{{ $__r['photo'] }}" alt="{{ $__r['name'] }}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid #6EB04F;flex-shrink:0;">
                                    <div>
                                        <div style="font-weight:800;color:#0f172a;font-size:13px;">{{ $__r['name'] }}</div>
                                        <div style="font-size:11px;color:#64748b;">{{ $__r['role'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="text-align:center;padding:8px;font-weight:700;color:{{ $__r['properties'] > 0 ? '#15803d' : '#94a3b8' }};">{{ $__r['properties'] }}</td>
                            <td style="text-align:center;padding:8px;font-weight:700;color:{{ $__r['appointments'] > 0 ? '#0369a1' : '#94a3b8' }};">{{ $__r['appointments'] }}</td>
                            <td style="text-align:center;padding:8px;font-weight:700;color:{{ $__r['contracts'] > 0 ? '#4338ca' : '#94a3b8' }};">{{ $__r['contracts'] }}</td>
                            <td style="text-align:center;padding:8px;font-weight:700;color:{{ $__r['certificates'] > 0 ? '#0f766e' : '#94a3b8' }};">{{ $__r['certificates'] }}</td>
                            <td style="text-align:center;padding:8px;font-weight:700;color:{{ $__r['novelties'] > 0 ? '#b45309' : '#94a3b8' }};">{{ $__r['novelties'] }}</td>
                            <td style="text-align:center;padding:8px;font-weight:700;color:{{ $__r['finance_hr'] > 0 ? '#7c3aed' : '#94a3b8' }};">{{ $__r['finance_hr'] }}</td>
                            <td style="text-align:center;padding:8px;font-weight:700;color:{{ $__r['other_ops'] > 0 ? '#334155' : '#94a3b8' }};">{{ $__r['other_ops'] }}</td>
                            <td style="padding:8px 10px;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span class="cmi-badge-pill" style="background:#14532d;color:#ffffff;min-width:32px;justify-content:center;">{{ $__r['total'] }}</span>
                                    <div style="flex:1;height:7px;background:#e2e8f0;border-radius:999px;overflow:hidden;">
                                        <div style="width:{{ $__pctBar }}%;height:100%;background:linear-gradient(90deg,#15803d,#6EB04F);"></div>
                                    </div>
                                </div>
                            </td>
                            <td style="text-align:center;padding:8px;">
                                <a href="{{ $__r['url'] }}" title="Ver historial completo del usuario"
                                   style="display:inline-flex;align-items:center;gap:3px;padding:5px 10px;border-radius:7px;background:#f0fdf4;color:#15803d !important;border:1px solid #bbf7d0;font-size:11.5px;font-weight:700;text-decoration:none;white-space:nowrap;">
                                    <i class="material-icons" style="font-size:14px;">visibility</i> Historial
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endif
