@extends('theme.backoffice.layouts.admin')

@section('title', 'Centro de Parámetros Globales Colombia (2020–2026) · Sistemas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
    <style>
        .cmi-yr-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .cmi-yr-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 800;
            text-decoration: none !important;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b !important;
            transition: all .15s ease;
        }
        .cmi-yr-pill:hover {
            border-color: #15803d;
            background: #f0fdf4;
            color: #14532d !important;
        }
        .cmi-yr-pill.is-selected {
            background: linear-gradient(135deg, #14532d, #15803d) !important;
            border-color: #14532d !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.28);
        }
        .cmi-yr-pill .cmi-yr-dot {
            font-size: 0.65rem;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.22);
            color: inherit;
        }
        .cmi-yr-pill:not(.is-selected) .cmi-yr-dot {
            background: #dcfce7;
            color: #166534;
        }
        .cmi-legal-banner {
            background: linear-gradient(135deg, #0f172a 0%, #14532d 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 18px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14);
        }
        .cmi-legal-banner h5 {
            margin: 0 0 8px 0;
            font-size: 1.08rem;
            font-weight: 900;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cmi-legal-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        .cmi-legal-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.14);
            color: #f0fdf4 !important;
            border: 1px solid rgba(255, 255, 255, 0.22);
        }
        .cmi-legal-milestones {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 10px;
            margin-top: 12px;
        }
        .cmi-legal-ms {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.78rem;
            line-height: 1.45;
            color: #e2e8f0;
        }
        .cmi-legal-ms strong {
            display: block;
            color: #86efac;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 3px;
        }
        .cmi-param-kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        @media (max-width: 1100px) {
            .cmi-param-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .cmi-param-kpi-grid { grid-template-columns: 1fr; }
        }
        .cmi-param-kpi {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            gap: 4px;
            min-width: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            border-left: 4px solid #15803d;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            box-sizing: border-box;
        }
        .cmi-param-kpi.is-blue { border-left-color: #1d4ed8; }
        .cmi-param-kpi.is-amber { border-left-color: #d97706; }
        .cmi-param-kpi.is-purple { border-left-color: #7c3aed; }
        .cmi-param-kpi.is-teal { border-left-color: #0f766e; }
        .cmi-param-kpi.is-slate { border-left-color: #334155; }
        .cmi-param-kpi-lbl {
            font-size: 0.72rem;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            line-height: 1.25;
        }
        .cmi-param-kpi-val {
            font-size: 1.28rem;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.25;
            word-break: break-word;
        }
        .cmi-param-kpi-sub {
            font-size: 0.77rem;
            color: #475569;
            line-height: 1.45;
            word-break: break-word;
            width: 100%;
        }
        .cmi-matrix-wrap {
            overflow-x: auto;
        }
        .cmi-matrix-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.78rem;
            min-width: 980px;
        }
        .cmi-matrix-table th {
            background: #0f172a;
            color: #ffffff;
            padding: 9px 10px;
            text-align: right;
            font-weight: 800;
            white-space: nowrap;
        }
        .cmi-matrix-table th:first-child {
            text-align: left;
        }
        .cmi-matrix-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: right;
            color: #1e293b;
            white-space: nowrap;
        }
        .cmi-matrix-table td:first-child {
            text-align: left;
            font-weight: 800;
            white-space: nowrap;
        }
        .cmi-matrix-table tr.is-current td {
            background: #f0fdf4;
            font-weight: 700;
        }
        .cmi-matrix-table tr:hover td {
            background: #f8fafc;
        }
        .cmi-matrix-table tr.is-current:hover td {
            background: #dcfce7;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:black;">Sistemas</a></li>
    <li class="breadcrumb-item active">Parámetros Globales ({{ min($availableYears) }}–{{ max($availableYears) }})</li>
@endsection

@section('content')
@php
    $meta = $yearSummary['meta'] ?? [];
    $fmtCop = fn ($v) => '$' . number_format((float) $v, 0, ',', '.');
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'tune',
        'title' => 'Centro de Parámetros Globales de Colombia (' . min($availableYears) . ' – ' . max($availableYears) . ')',
        'subtitle' => 'Catálogo histórico y vigente conforme a los Decretos del Ministerio del Trabajo, Resoluciones DIAN (UVT), MinHacienda (UVB), IPC DANE (Ley 820/2003), Ley 2101/2021, Ley 2277/2022 y Reforma Laboral Ley 2466/2025',
        'actions' => [
            ['url' => route('backoffice.sistemas.settings.print'), 'label' => 'Anuario PDF 2020–' . max($availableYears), 'icon' => 'print', 'primary' => true],
            ['url' => route('backoffice.sistemas.settings.print', ['year' => $selectedYear]), 'label' => 'Ficha PDF ' . $selectedYear, 'icon' => 'picture_as_pdf'],
            ['url' => route('backoffice.sistemas.index'), 'label' => 'Panel Sistemas', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.sistemas.partials.subnav')

    {{-- SELECTOR DE VIGENCIAS ANUALES 2020 - 2026+ --}}
    <div class="cmi-yr-bar">
        <span style="font-size:0.78rem;font-weight:800;color:#334155;text-transform:uppercase;letter-spacing:0.04em;margin-right:4px;">
            <i class="material-icons" style="font-size:16px;vertical-align:middle;color:#15803d;">calendar_today</i> Vigencia Legal:
        </span>
        @foreach($availableYears as $yr)
            <a href="{{ route('backoffice.sistemas.settings', ['year' => $yr]) }}"
               class="cmi-yr-pill {{ (int) $yr === (int) $selectedYear ? 'is-selected' : '' }}">
                <span>{{ $yr }}</span>
                @if((int) $yr === (int) $activeYear)
                    <span class="cmi-yr-dot">Activa</span>
                @endif
            </a>
        @endforeach

        <button type="button" id="cmiToggleNewYearBtn" class="cmi-erp-btn is-slate" style="margin-left:auto;padding:7px 12px;font-size:0.78rem;">
            <i class="material-icons" style="font-size:16px;">add_circle</i> Crear Vigencia Futura
        </button>
    </div>

    {{-- FORMULARIO COLAPSABLE PARA CREAR NUEVA VIGENCIA (EJ. 2027) --}}
    <div id="cmiNewYearPanel" class="cmi-erp-card" style="display:none;border-color:#15803d;">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">event_note</i> Crear Nueva Vigencia Anual (Ej. {{ max($availableYears) + 1 }})</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.sistemas.settings.create_year') }}" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
                @csrf
                <div class="cmi-erp-field" style="min-width:170px;">
                    <label>Año de Nueva Vigencia</label>
                    <input type="number" name="new_year" class="cmi-erp-inp browser-default" value="{{ max($availableYears) + 1 }}" min="2015" max="2040" required>
                </div>
                <div class="cmi-erp-field" style="min-width:220px;">
                    <label>Clonar Base Normativa Desde</label>
                    <select name="copy_from_year" class="cmi-erp-sel browser-default">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ (int) $yr === (int) $selectedYear ? 'selected' : '' }}>Vigencia {{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="cmi-erp-btn is-green">
                    <i class="material-icons">add</i> Generar Vigencia
                </button>
            </form>
        </div>
    </div>

    {{-- BANNER NORMATIVO OFICIAL DEL AÑO SELECCIONADO --}}
    <div class="cmi-legal-banner">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:12px;">
            <div>
                <h5>
                    <i class="material-icons" style="color:#86efac;">gavel</i>
                    {{ $meta['headline'] ?? ('Vigencia Legal ' . $selectedYear) }}
                </h5>
                <div class="cmi-legal-chips">
                    <span class="cmi-legal-chip"><i class="material-icons" style="font-size:14px;">payments</i> {{ $meta['smmlv_decree'] ?? '' }}</span>
                    <span class="cmi-legal-chip"><i class="material-icons" style="font-size:14px;">directions_bus</i> {{ $meta['auxilio_decree'] ?? '' }}</span>
                    <span class="cmi-legal-chip"><i class="material-icons" style="font-size:14px;">account_balance</i> {{ $meta['uvt_resolution'] ?? '' }}</span>
                    <span class="cmi-legal-chip"><i class="material-icons" style="font-size:14px;">straighten</i> {{ $meta['uvb_resolution'] ?? '' }}</span>
                </div>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                @if(!empty($yearSummary['is_official']))
                    <form method="POST" action="{{ route('backoffice.sistemas.settings.restore') }}" onsubmit="return confirm('¿Restaurar los valores oficiales de la ley colombiana para el año {{ $selectedYear }}?');">
                        @csrf
                        <input type="hidden" name="scope" value="year">
                        <input type="hidden" name="fiscal_year" value="{{ $selectedYear }}">
                        <button type="submit" class="cmi-erp-btn" style="background:rgba(255,255,255,0.16);color:#ffffff !important;border:1px solid rgba(255,255,255,0.32);font-size:0.78rem;padding:7px 12px;">
                            <i class="material-icons" style="font-size:16px;">restore</i> Restaurar Ley {{ $selectedYear }}
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('backoffice.sistemas.settings.restore') }}" onsubmit="return confirm('¿Restaurar TODOS los parámetros oficiales de Colombia (2020 a 2026) a sus decretos vigentes?');">
                    @csrf
                    <input type="hidden" name="scope" value="all">
                    <input type="hidden" name="fiscal_year" value="{{ $selectedYear }}">
                    <button type="submit" class="cmi-erp-btn" style="background:#b45309;color:#ffffff !important;font-size:0.78rem;padding:7px 12px;">
                        <i class="material-icons" style="font-size:16px;">verified</i> Restaurar Todo 2020–2026
                    </button>
                </form>
            </div>
        </div>

        <div class="cmi-legal-milestones">
            <div class="cmi-legal-ms">
                <strong>Marco Laboral {{ $selectedYear }}</strong>
                {{ $meta['labor_milestone'] ?? '' }}
            </div>
            <div class="cmi-legal-ms">
                <strong>Marco Tributario y DIAN {{ $selectedYear }}</strong>
                {{ $meta['tax_milestone'] ?? '' }}
            </div>
            <div class="cmi-legal-ms">
                <strong>Marco Inmobiliario y Vivienda {{ $selectedYear }}</strong>
                {{ $meta['real_estate_milestone'] ?? '' }}
            </div>
        </div>
    </div>

    {{-- 6 KPIs LEGALES DERIVADOS EN TIEMPO REAL PARA EL AÑO SELECCIONADO --}}
    <div class="cmi-param-kpi-grid">
        <div class="cmi-param-kpi">
            <div class="cmi-param-kpi-lbl">SMMLV {{ $selectedYear }}</div>
            <div class="cmi-param-kpi-val">{{ $fmtCop($yearSummary['smmlv']) }}</div>
            <div class="cmi-param-kpi-sub">
                Integral mín. (13x): <strong>{{ $fmtCop($yearSummary['salario_integral_min']) }}</strong><br>
                Día ord.: {{ $fmtCop($yearSummary['dia_ordinario_smmlv']) }} · Hora: {{ $fmtCop($yearSummary['hora_ordinaria_smmlv']) }}
            </div>
        </div>
        <div class="cmi-param-kpi is-teal">
            <div class="cmi-param-kpi-lbl">Aux. Transporte {{ $selectedYear }}</div>
            <div class="cmi-param-kpi-val">{{ $fmtCop($yearSummary['auxilio_transporte']) }}</div>
            <div class="cmi-param-kpi-sub">
                Tope 2 SMMLV: <strong>{{ $fmtCop($yearSummary['tope_auxilio_transporte']) }}</strong><br>
                Exoneración Art. 114-1 (&lt;10x): {{ $fmtCop($yearSummary['exoneration_limit']) }}
            </div>
        </div>
        <div class="cmi-param-kpi is-blue">
            <div class="cmi-param-kpi-lbl">Jornada y Recargos {{ $selectedYear }}</div>
            <div class="cmi-param-kpi-val">{{ $yearSummary['jornada_semanal'] }}h/sem · {{ $yearSummary['recargo_dominical'] }}% Dom</div>
            <div class="cmi-param-kpi-sub">
                Divisor: <strong>{{ $yearSummary['horas_mes_divisor'] }}h/mes</strong> · Nocturno: <strong>{{ $yearSummary['recargo_nocturno_inicio'] }}</strong> (+{{ $yearSummary['recargo_nocturno_pct'] }}%)<br>
                SENA monetiz. ({{ $yearSummary['monetizacion_sena_smmlv'] }}x): {{ $fmtCop($yearSummary['monetizacion_sena_valor']) }}
            </div>
        </div>
        <div class="cmi-param-kpi is-purple">
            <div class="cmi-param-kpi-lbl">UVT DIAN y UVB {{ $selectedYear }}</div>
            <div class="cmi-param-kpi-val">{{ $fmtCop($yearSummary['uvt']) }}</div>
            <div class="cmi-param-kpi-sub">
                Sanción mín. (10 UVT): <strong>{{ $fmtCop($yearSummary['sancion_minima_dian']) }}</strong><br>
                UVB MinHacienda: <strong>{{ $yearSummary['uvb'] > 0 ? $fmtCop($yearSummary['uvb']) : 'No vigente' }}</strong>
            </div>
        </div>
        <div class="cmi-param-kpi is-amber">
            <div class="cmi-param-kpi-lbl">Impuestos y Timbre {{ $selectedYear }}</div>
            <div class="cmi-param-kpi-val">Renta {{ $yearSummary['renta_pj_pct'] }}% · G.Oc {{ $yearSummary['ganancia_ocasional_pct'] }}%</div>
            <div class="cmi-param-kpi-sub">
                Exención vivienda ({{ number_format($yearSummary['exencion_vivienda_uvt'], 0, ',', '.') }} UVT): <strong>{{ $fmtCop($yearSummary['exencion_vivienda_cop']) }}</strong><br>
                Timbre &gt;20k UVT ({{ $fmtCop($yearSummary['timbre_umbral_20k_cop']) }}): <strong>{{ $yearSummary['timbre_inmuebles_pct'] }}%</strong>
            </div>
        </div>
        <div class="cmi-param-kpi is-slate">
            <div class="cmi-param-kpi-lbl">Arriendo y Vivienda {{ $selectedYear }}</div>
            <div class="cmi-param-kpi-val">IPC {{ number_format($yearSummary['ipc_arriendo'], 2, ',', '.') }}%</div>
            <div class="cmi-param-kpi-sub">
                VIP (90x): <strong>{{ $fmtCop($yearSummary['vip_tope_cop']) }}</strong><br>
                VIS (135x): {{ $fmtCop($yearSummary['vis_tope_cop']) }} · Aglom.: {{ $fmtCop($yearSummary['vis_aglomeracion_cop']) }}
            </div>
        </div>
    </div>

    {{-- FORMULARIO EDITABLE PARA LA VIGENCIA SELECCIONADA + PARÁMETROS GLOBALES --}}
    <form method="POST" action="{{ route('backoffice.sistemas.settings.update') }}">
        @csrf
        <input type="hidden" name="fiscal_year" value="{{ $selectedYear }}">

        @php
            $yearGroupMeta = [
                "laboral_{$selectedYear}" => [
                    'icon' => 'work',
                    'title' => "1. Parámetros Laborales y de Nómina Colombia {$selectedYear}",
                    'badge' => 'CST · Ley 2101 · Ley 2466',
                ],
                "tributario_{$selectedYear}" => [
                    'icon' => 'account_balance',
                    'title' => "2. Parámetros Tributarios, Contables y DIAN {$selectedYear}",
                    'badge' => 'Estatuto Tributario · DIAN · PUC',
                ],
                "inmobiliario_{$selectedYear}" => [
                    'icon' => 'home_work',
                    'title' => "3. Parámetros Inmobiliarios, Arriendos y Vivienda {$selectedYear}",
                    'badge' => 'Ley 820/2003 · Ley 1955/2019',
                ],
            ];
        @endphp

        @foreach($yearSettingsByGroup as $groupKey => $items)
            @if(!empty($items))
                @php $gm = $yearGroupMeta[$groupKey] ?? ['icon' => 'settings', 'title' => strtoupper($groupKey), 'badge' => (string) $selectedYear]; @endphp
                <div class="cmi-erp-card">
                    <div class="cmi-erp-card-head">
                        <h6><i class="material-icons">{{ $gm['icon'] }}</i> {{ $gm['title'] }}</h6>
                        <span class="cmi-erp-badge is-green">{{ $gm['badge'] }}</span>
                    </div>
                    <div class="cmi-erp-card-body">
                        <div class="cmi-erp-form-grid">
                            @foreach($items as $st)
                                <div class="cmi-erp-field">
                                    <label>{{ $st->label }}</label>
                                    <input type="{{ $st->value_type === 'number' ? 'number' : 'text' }}"
                                           step="any"
                                           name="settings[{{ $st->setting_key }}]"
                                           class="cmi-erp-inp browser-default"
                                           value="{{ $st->setting_value }}">
                                    @if($st->description)
                                        <small style="color:#64748b;font-size:0.72rem;line-height:1.3;">{{ $st->description }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        {{-- PARÁMETROS TRANSVERSALES DE PLATAFORMA Y SEGURIDAD --}}
        @php
            $globalGroupLabels = [
                'general' => '4. Configuración Global de Plataforma y Vigencia Activa',
                'seguridad' => '5. Seguridad, Retención de Logs y Alertas Administrativas',
            ];
        @endphp
        @foreach(['general', 'seguridad'] as $gKey)
            @if(isset($globalSettingsByGroup[$gKey]) && $globalSettingsByGroup[$gKey]->count() > 0)
                <div class="cmi-erp-card">
                    <div class="cmi-erp-card-head">
                        <h6><i class="material-icons">{{ $gKey === 'seguridad' ? 'security' : 'public' }}</i> {{ $globalGroupLabels[$gKey] }}</h6>
                        <span class="cmi-erp-badge is-slate">Aplica a toda la plataforma</span>
                    </div>
                    <div class="cmi-erp-card-body">
                        <div class="cmi-erp-form-grid">
                            @foreach($globalSettingsByGroup[$gKey] as $st)
                                <div class="cmi-erp-field">
                                    <label>{{ $st->label }}</label>
                                    @if($st->setting_key === 'vigencia_activa_anio')
                                        <select name="settings[{{ $st->setting_key }}]" class="cmi-erp-sel browser-default">
                                            @foreach($availableYears as $yr)
                                                <option value="{{ $yr }}" {{ (int) $st->setting_value === (int) $yr ? 'selected' : '' }}>Vigencia {{ $yr }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="{{ $st->value_type === 'number' ? 'number' : 'text' }}"
                                               step="any"
                                               name="settings[{{ $st->setting_key }}]"
                                               class="cmi-erp-inp browser-default"
                                               value="{{ $st->setting_value }}">
                                    @endif
                                    @if($st->description)
                                        <small style="color:#64748b;font-size:0.72rem;line-height:1.3;">{{ $st->description }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-bottom:22px;flex-wrap:wrap;">
            <a href="{{ route('backoffice.sistemas.settings.print', ['year' => $selectedYear]) }}" target="_blank" class="cmi-erp-btn is-slate">
                <i class="material-icons">picture_as_pdf</i> Imprimir Ficha {{ $selectedYear }}
            </a>
            <button type="submit" class="cmi-erp-btn is-green">
                <i class="material-icons">save</i> Guardar Parámetros de Vigencia {{ $selectedYear }} y Globales
            </button>
        </div>
    </form>

    {{-- TABLA COMPARATIVA HISTÓRICA OFICIAL COLOMBIA (2020 - 2026+) --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">table_chart</i> Matriz Histórica Oficial de Colombia ({{ min($availableYears) }} – {{ max($availableYears) }})</h6>
            <a href="{{ route('backoffice.sistemas.settings.print') }}" target="_blank" class="cmi-erp-btn is-blue" style="padding:6px 12px;font-size:0.76rem;">
                <i class="material-icons" style="font-size:16px;">print</i> Imprimir Anuario Completo
            </a>
        </div>
        <div class="cmi-erp-card-body" style="padding:0;">
            <div class="cmi-matrix-wrap">
                <table class="cmi-matrix-table">
                    <thead>
                        <tr>
                            <th>Año</th>
                            <th>SMMLV</th>
                            <th>Aux. Transp.</th>
                            <th>Integral (13x)</th>
                            <th>Jornada / Div.</th>
                            <th>Nocturno</th>
                            <th>Dom./Fest.</th>
                            <th>SENA</th>
                            <th>UVT DIAN</th>
                            <th>UVB</th>
                            <th>Renta PJ</th>
                            <th>G. Oc.</th>
                            <th>Timbre &gt;20k</th>
                            <th>IPC Arr.</th>
                            <th>Tope VIS (135x)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allYearsSummary as $yr => $row)
                            <tr class="{{ (int) $yr === (int) $selectedYear ? 'is-current' : '' }}">
                                <td>
                                    <a href="{{ route('backoffice.sistemas.settings', ['year' => $yr]) }}" style="color:#14532d;text-decoration:none;display:inline-flex;align-items:center;gap:5px;">
                                        <strong>{{ $yr }}</strong>
                                        @if((int) $yr === (int) $activeYear)
                                            <span style="background:#15803d;color:#fff;font-size:0.62rem;padding:1px 6px;border-radius:999px;">ACTIVA</span>
                                        @endif
                                    </a>
                                </td>
                                <td><strong>{{ $fmtCop($row['smmlv']) }}</strong></td>
                                <td>{{ $fmtCop($row['auxilio_transporte']) }}</td>
                                <td>{{ $fmtCop($row['salario_integral_min']) }}</td>
                                <td>{{ $row['jornada_semanal'] }}h ({{ $row['horas_mes_divisor'] }}h)</td>
                                <td>{{ $row['recargo_nocturno_inicio'] }}</td>
                                <td>{{ $row['recargo_dominical'] }}%</td>
                                <td>{{ $row['monetizacion_sena_smmlv'] }}x</td>
                                <td><strong>{{ $fmtCop($row['uvt']) }}</strong></td>
                                <td>{{ $row['uvb'] > 0 ? $fmtCop($row['uvb']) : 'N/A' }}</td>
                                <td>{{ $row['renta_pj_pct'] }}%</td>
                                <td>{{ $row['ganancia_ocasional_pct'] }}%</td>
                                <td>{{ $row['timbre_inmuebles_pct'] > 0 ? ($row['timbre_inmuebles_pct'] . '%') : '0%' }}</td>
                                <td><strong>{{ number_format($row['ipc_arriendo'], 2, ',', '.') }}%</strong></td>
                                <td>{{ $fmtCop($row['vis_tope_cop']) }}</td>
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
<script>
(function () {
    var btn = document.getElementById('cmiToggleNewYearBtn');
    var panel = document.getElementById('cmiNewYearPanel');
    if (btn && panel) {
        btn.addEventListener('click', function () {
            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
        });
    }
})();
</script>
@endsection
