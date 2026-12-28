@extends('theme.backoffice.layouts.admin')

@section('title', 'Reportes Agrupados de Novedades (Día · Semana · Mes · Año)')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
    <style>
        .cmi-rep-bar-row { display:flex; align-items:center; gap:10px; margin-bottom:8px; font-size:0.8rem; }
        .cmi-rep-bar-lbl { width:190px; flex-shrink:0; font-weight:700; color:#0f172a; }
        .cmi-rep-bar-track { flex:1; background:#e2e8f0; border-radius:999px; height:12px; overflow:hidden; }
        .cmi-rep-bar-fill { height:100%; background:linear-gradient(90deg,#14532d,#22c55e); border-radius:999px; }
        .cmi-rep-bar-val { width:56px; text-align:right; font-weight:800; color:#14532d; }
        .cmi-grp-card { border:1px solid #cbd5e1; border-radius:12px; margin-bottom:14px; overflow:hidden; background:#ffffff; }
        .cmi-grp-head {
            background:linear-gradient(135deg,#0f172a,#14532d); color:#ffffff; padding:12px 16px;
            display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;
        }
        .cmi-grp-stats { display:flex; flex-wrap:wrap; gap:7px; }
        .cmi-grp-pill {
            padding:3px 9px; border-radius:999px; font-size:0.72rem; font-weight:800;
            background:rgba(255,255,255,0.16); color:#ffffff; border:1px solid rgba(255,255,255,0.25);
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.novedades.index') }}" style="color:black;">Novedades</a></li>
    <li class="breadcrumb-item active">Reportes Agrupados</li>
@endsection

@section('content')
@php
    $groupLabels = ['day' => 'Día', 'week' => 'Semana', 'month' => 'Mes', 'year' => 'Año'];
    $curGroup = $report['group_by'];
    $kpis = $report['kpis'];
    $groups = $report['groups'];
    $maxGroupTotal = max(1, (int) collect($groups)->max('total'));
    $queryStr = array_filter($filters, fn ($v) => $v !== null && $v !== '');
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assessment',
        'title' => 'Reportes de Novedades Agrupados por ' . ($groupLabels[$curGroup] ?? 'Período'),
        'subtitle' => 'Consolida, filtra y exporta informes diarios, semanales, mensuales y anuales por inmueble, propietario, categoría o estado de envío',
        'actions' => [
            ['url' => route('backoffice.novedades.reports.print', $queryStr), 'label' => 'Imprimir / PDF Oficial', 'icon' => 'print', 'primary' => true],
            ['url' => route('backoffice.novedades.reports.csv', $queryStr), 'label' => 'Exportar Excel / CSV', 'icon' => 'download'],
            ['url' => route('backoffice.novedades.create'), 'label' => 'Nueva Novedad', 'icon' => 'add_circle'],
        ],
    ])

    @include('theme.backoffice.pages.novedades.partials.subnav')

    {{-- FILTROS DEL REPORTE --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">tune</i> Configuración y Filtros del Reporte</h6>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                @foreach($groupLabels as $gk => $gl)
                    <a href="{{ route('backoffice.novedades.reports', array_merge($queryStr, ['group_by' => $gk])) }}"
                       class="cmi-erp-btn {{ $curGroup === $gk ? 'is-green' : 'is-light' }} is-sm">
                        Por {{ $gl }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="cmi-erp-card-body">
            <form method="GET" action="{{ route('backoffice.novedades.reports') }}">
                <input type="hidden" name="group_by" value="{{ $curGroup }}">
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Inmueble</label>
                        <select name="property_id" class="cmi-erp-sel browser-default">
                            <option value="">Todos los inmuebles</option>
                            @foreach($properties as $pr)
                                <option value="{{ $pr->id }}" {{ (string) $filters['property_id'] === (string) $pr->id ? 'selected' : '' }}>
                                    {{ $pr->code }} · {{ \Illuminate\Support\Str::limit($pr->title ?: $pr->address, 42) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Propietario</label>
                        <select name="owner_user_id" class="cmi-erp-sel browser-default">
                            <option value="">Todos los propietarios</option>
                            @foreach($owners as $ow)
                                <option value="{{ $ow->id }}" {{ (string) $filters['owner_user_id'] === (string) $ow->id ? 'selected' : '' }}>
                                    {{ $ow->fullname }} ({{ $ow->document }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Categoría</label>
                        <select name="category" class="cmi-erp-sel browser-default">
                            <option value="all">Todas</option>
                            @foreach($categories as $ck => $cm)
                                <option value="{{ $ck }}" {{ $filters['category'] === $ck ? 'selected' : '' }}>{{ $cm['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Estado</label>
                        <select name="status" class="cmi-erp-sel browser-default">
                            <option value="all">Todos</option>
                            @foreach($statuses as $sk => $sm)
                                <option value="{{ $sk }}" {{ $filters['status'] === $sk ? 'selected' : '' }}>{{ $sm['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Desde</label>
                        <input type="date" name="date_from" class="cmi-erp-inp browser-default" value="{{ $filters['date_from'] }}">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Hasta</label>
                        <input type="date" name="date_to" class="cmi-erp-inp browser-default" value="{{ $filters['date_to'] }}">
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                    <a href="{{ route('backoffice.novedades.reports', ['group_by' => $curGroup]) }}" class="cmi-erp-btn is-light">Limpiar</a>
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">assessment</i> Generar Reporte</button>
                </div>
            </form>
        </div>
    </div>

    {{-- KPIs EJECUTIVOS --}}
    <div class="cmi-erp-kpi-grid">
        <div class="cmi-erp-kpi">
            <div class="cmi-erp-kpi-lbl">Total Novedades</div>
            <div class="cmi-erp-kpi-val">{{ $kpis['total'] }}</div>
            <div class="cmi-erp-kpi-sub">{{ count($groups) }} período(s) agrupados por {{ strtolower($groupLabels[$curGroup] ?? '') }}</div>
        </div>
        <div class="cmi-erp-kpi is-red">
            <div class="cmi-erp-kpi-lbl">Urgentes / Altas</div>
            <div class="cmi-erp-kpi-val">{{ $kpis['urgentes_altas'] }}</div>
            <div class="cmi-erp-kpi-sub">{{ $kpis['abiertas'] }} abiertas · {{ $kpis['resueltas'] }} resueltas</div>
        </div>
        <div class="cmi-erp-kpi is-amber">
            <div class="cmi-erp-kpi-lbl">Pendientes Envío Manual</div>
            <div class="cmi-erp-kpi-val">{{ $kpis['pendiente_propietario'] }} Prop · {{ $kpis['pendiente_inmobiliaria'] }} Inm</div>
            <div class="cmi-erp-kpi-sub">{{ $kpis['total_evidencias'] }} evidencias adjuntas</div>
        </div>
        <div class="cmi-erp-kpi is-blue">
            <div class="cmi-erp-kpi-lbl">Costo Estimado Acumulado</div>
            <div class="cmi-erp-kpi-val">${{ number_format((float) $kpis['costo_estimado_total'], 0, ',', '.') }}</div>
            <div class="cmi-erp-kpi-sub">COP en novedades del rango</div>
        </div>
    </div>

    {{-- GRÁFICAS DE BARRAS COMPARATIVAS --}}
    @if(!empty($groups))
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;margin-bottom:16px;">
            <div class="cmi-erp-card" style="margin-bottom:0;">
                <div class="cmi-erp-card-head"><h6><i class="material-icons">bar_chart</i> Volumen por {{ $groupLabels[$curGroup] ?? 'Período' }}</h6></div>
                <div class="cmi-erp-card-body">
                    @foreach(array_slice($groups, 0, 12) as $g)
                        <div class="cmi-rep-bar-row">
                            <div class="cmi-rep-bar-lbl">{{ $g['short_label'] }}</div>
                            <div class="cmi-rep-bar-track">
                                <div class="cmi-rep-bar-fill" style="width:{{ round(($g['total'] / $maxGroupTotal) * 100) }}%;"></div>
                            </div>
                            <div class="cmi-rep-bar-val">{{ $g['total'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="cmi-erp-card" style="margin-bottom:0;">
                <div class="cmi-erp-card-head"><h6><i class="material-icons">pie_chart</i> Distribución por Categoría</h6></div>
                <div class="cmi-erp-card-body">
                    @php $maxCat = max(1, (int) (collect($report['by_category'])->max() ?: 1)); @endphp
                    @foreach($report['by_category'] as $ck => $cnt)
                        <div class="cmi-rep-bar-row">
                            <div class="cmi-rep-bar-lbl">{{ $categories[$ck]['label'] ?? $ck }}</div>
                            <div class="cmi-rep-bar-track">
                                <div class="cmi-rep-bar-fill" style="width:{{ round(($cnt / $maxCat) * 100) }}%;background:{{ $categories[$ck]['color'] ?? '#1d4ed8' }};"></div>
                            </div>
                            <div class="cmi-rep-bar-val">{{ $cnt }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- BLOQUES DETALLADOS POR PERÍODO AGRUPADO --}}
    @forelse($groups as $grp)
        <div class="cmi-grp-card">
            <div class="cmi-grp-head">
                <div>
                    <strong style="font-size:1rem;">{{ $grp['label'] }}</strong>
                </div>
                <div class="cmi-grp-stats">
                    <span class="cmi-grp-pill">{{ $grp['total'] }} novedad(es)</span>
                    <span class="cmi-grp-pill">{{ $grp['evidencias'] }} evidencia(s)</span>
                    <span class="cmi-grp-pill">Pend. Prop: {{ $grp['pendiente_propietario'] }}</span>
                    <span class="cmi-grp-pill">Pend. Inmob: {{ $grp['pendiente_inmobiliaria'] }}</span>
                    @if($grp['costo_estimado'] > 0)
                        <span class="cmi-grp-pill">${{ number_format($grp['costo_estimado'], 0, ',', '.') }} COP</span>
                    @endif
                </div>
            </div>
            <div class="cmi-erp-table-wrap">
                <table class="cmi-erp-table">
                    <thead>
                        <tr>
                            <th>Código / Hora</th>
                            <th>Inmueble</th>
                            <th>Propietario</th>
                            <th>Categoría y Asunto</th>
                            <th>Prioridad / Estado</th>
                            <th>Soportes</th>
                            <th>Envío Manual</th>
                            <th style="text-align:center;">Ver</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grp['items'] as $nov)
                            @php
                                $cm = $categories[$nov->category] ?? ['label' => $nov->category, 'bg' => '#f1f5f9', 'color' => '#334155'];
                                $pm = $priorities[$nov->priority] ?? ['label' => $nov->priority, 'bg' => '#f1f5f9', 'color' => '#334155'];
                                $sm = $statuses[$nov->status] ?? ['label' => $nov->status, 'bg' => '#f1f5f9', 'color' => '#334155'];
                            @endphp
                            <tr>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('backoffice.novedades.show', $nov->id) }}" style="font-family:monospace;font-weight:800;color:#14532d;">{{ $nov->code }}</a>
                                    <div style="font-size:0.72rem;color:#64748b;">{{ optional($nov->event_date)->format('d/m/Y') }} {{ $nov->event_time }}</div>
                                </td>
                                <td>
                                    <strong>{{ optional($nov->property)->code ?: ('#' . $nov->property_id) }}</strong>
                                    <div style="font-size:0.72rem;color:#475569;">{{ \Illuminate\Support\Str::limit(optional($nov->property)->title ?: optional($nov->property)->address, 34) }}</div>
                                </td>
                                <td style="font-size:0.78rem;">{{ $nov->owner_name ?: '—' }}</td>
                                <td>
                                    <strong>{{ $nov->title }}</strong>
                                    <div style="font-size:0.71rem;color:{{ $cm['color'] }};font-weight:700;">{{ $cm['label'] }}</div>
                                </td>
                                <td style="white-space:nowrap;">
                                    <span style="padding:2px 7px;border-radius:999px;font-size:0.7rem;font-weight:800;background:{{ $pm['bg'] }};color:{{ $pm['color'] }};">{{ $pm['label'] }}</span>
                                    <span style="padding:2px 7px;border-radius:999px;font-size:0.7rem;font-weight:800;background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">{{ $sm['label'] }}</span>
                                </td>
                                <td style="text-align:center;">{{ $nov->evidences->count() }}</td>
                                <td style="font-size:0.72rem;white-space:nowrap;">
                                    Inm: <strong>{{ $nov->agency_sent_at ? '✓' : 'Pend.' }}</strong> · Prop: <strong>{{ $nov->owner_sent_at ? '✓' : 'Pend.' }}</strong>
                                </td>
                                <td style="text-align:center;">
                                    <a href="{{ route('backoffice.novedades.show', $nov->id) }}" class="cmi-erp-btn is-green is-sm" title="Abrir y enviar manualmente">
                                        <i class="material-icons">open_in_new</i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-body" style="text-align:center;padding:36px;color:#64748b;">
                <i class="material-icons" style="font-size:44px;color:#94a3b8;">event_busy</i>
                <p style="margin:8px 0 14px;">No hay novedades registradas para los filtros seleccionados.</p>
                <a href="{{ route('backoffice.novedades.create') }}" class="cmi-erp-btn is-green">
                    <i class="material-icons">add_circle</i> Registrar Primera Novedad
                </a>
            </div>
        </div>
    @endforelse
</div>
@endsection
