@extends('theme.backoffice.layouts.admin')

@section('title', 'Simulador de Costos Laborales, Recargos y SENA 2026')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.rrhh.index') }}" style="color:black;">RRHH</a></li>
    <li class="breadcrumb-item active">Simulador 2026</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'calculate',
        'title' => 'Simulador de Costos Laborales, Recargos y Monetización SENA 2026',
        'subtitle' => 'Capítulos 3, 8 y 10 de la Cartilla del Trabajo 2026 · Calcula en tiempo real costo real empleador, neto trabajador, recargo nocturno 7pm (35%), dominical 90% y cuota SENA (1,5 SMMLV)',
        'actions' => [
            ['url' => route('backoffice.rrhh.payrolls'), 'label' => 'Ir a Nómina', 'icon' => 'payments', 'primary' => true],
            ['url' => route('backoffice.rrhh.index'), 'label' => 'Panel RRHH', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.rrhh.partials.subnav')

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:18px;align-items:start;">
        {{-- Panel de Entradas --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">tune</i> Parámetros del Escenario Laboral 2026</h6>
            </div>
            <div class="cmi-erp-card-body">
                <form id="cmiHrSimForm">
                    @csrf
                    <div class="cmi-erp-form-grid">
                        <div class="cmi-erp-field span-2">
                            <label>Vigencia Legal de Colombia (Parámetros Globales 2020–2026)</label>
                            <select name="fiscal_year" id="simFiscalYear" class="cmi-erp-sel browser-default">
                                @foreach(($yearsSummary ?? [2026 => $params]) as $yr => $yInfo)
                                    <option value="{{ $yr }}"
                                        data-smmlv="{{ $yInfo['smmlv'] }}"
                                        data-hours="{{ $yInfo['jornada_semanal'] ?? 42 }}"
                                        data-sunday="{{ $yInfo['recargo_dominical'] ?? 90 }}"
                                        {{ (int) $yr === (int) ($activeYear ?? 2026) ? 'selected' : '' }}>
                                        Año {{ $yr }} · SMMLV ${{ number_format($yInfo['smmlv'], 0, ',', '.') }} · {{ $yInfo['jornada_semanal'] ?? 42 }}h/sem · Dom {{ $yInfo['recargo_dominical'] ?? 90 }}%
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field span-2">
                            <label>Clase de Contrato</label>
                            <select name="contract_class" class="cmi-erp-sel browser-default">
                                @foreach($contractClasses as $k => $m)
                                    <option value="{{ $k }}">{{ $m['chapter'] }} · {{ $m['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Fase Aprendiz SENA</label>
                            <select name="apprenticeship_phase" class="cmi-erp-sel browser-default">
                                <option value="practica">Práctica (100% SMMLV)</option>
                                <option value="lectiva">Lectiva (75% SMMLV)</option>
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Modalidad Plataforma</label>
                            <select name="platform_relationship" class="cmi-erp-sel browser-default">
                                <option value="dependiente">Dependiente</option>
                                <option value="autonomo">Autónomo (60/40)</option>
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Salario Base Mensual (COP)</label>
                            <input type="number" name="base_salary" class="cmi-erp-inp browser-default" value="{{ $params['smmlv'] }}" step="10000">
                        </div>
                        <div class="cmi-erp-field">
                            <label>Tipo de Salario</label>
                            <select name="salary_type" class="cmi-erp-sel browser-default">
                                <option value="ordinario">Ordinario</option>
                                <option value="integral">Integral (≥ 13 SMMLV)</option>
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Jornada Semanal</label>
                            <select name="weekly_hours_regime" id="simWeeklyHours" class="cmi-erp-sel browser-default">
                                <option value="42" {{ ($params['weekly_hours_default'] ?? 42) == 42 ? 'selected' : '' }}>42h/sem (210h · 15 jul 2026)</option>
                                <option value="44" {{ ($params['weekly_hours_default'] ?? 42) == 44 ? 'selected' : '' }}>44h/sem (220h · Jul 2025 / H1 2026)</option>
                                <option value="46" {{ ($params['weekly_hours_default'] ?? 42) == 46 ? 'selected' : '' }}>46h/sem (230h · Jul 2024)</option>
                                <option value="47" {{ ($params['weekly_hours_default'] ?? 42) == 47 ? 'selected' : '' }}>47h/sem (235h · Jul 2023)</option>
                                <option value="48" {{ ($params['weekly_hours_default'] ?? 42) == 48 ? 'selected' : '' }}>48h/sem (240h · 2020–H1 2023)</option>
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Recargo Dominical</label>
                            <select name="sunday_rate_pct" id="simSundayRate" class="cmi-erp-sel browser-default">
                                <option value="75" {{ ($params['sunday_rate_default'] ?? 90) == 75 ? 'selected' : '' }}>75% (2020–Jun 2025 · Art. 179 CST)</option>
                                <option value="80" {{ ($params['sunday_rate_default'] ?? 90) == 80 ? 'selected' : '' }}>80% (Jul 2025 · Ley 2466/2025)</option>
                                <option value="90" {{ ($params['sunday_rate_default'] ?? 90) == 90 ? 'selected' : '' }}>90% (Jul 2026 · Ley 2466/2025)</option>
                                <option value="100" {{ ($params['sunday_rate_default'] ?? 90) == 100 ? 'selected' : '' }}>100% (Jul 2027 · Ley 2466/2025)</option>
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Nivel Riesgo ARL</label>
                            <select name="arl_risk_level" class="cmi-erp-sel browser-default">
                                @foreach($arlRates as $lvl => $ar)
                                    <option value="{{ $lvl }}">Nivel {{ $lvl }} ({{ $ar['pct'] }}%)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Exoneración Art. 114-1 E.T.</label>
                            <select name="exoneration_114_1" class="cmi-erp-sel browser-default">
                                <option value="Si" selected>Sí (&lt;10 SMMLV)</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>H. Extra Diurna (+25%)</label>
                            <input type="number" step="0.5" name="hed_hours" class="cmi-erp-inp browser-default" value="0">
                        </div>
                        <div class="cmi-erp-field">
                            <label>H. Extra Nocturna 7pm (+75%)</label>
                            <input type="number" step="0.5" name="hen_hours" class="cmi-erp-inp browser-default" value="0">
                        </div>
                        <div class="cmi-erp-field">
                            <label>H. Recargo Nocturno 7pm (+35%)</label>
                            <input type="number" step="0.5" name="rn_hours" class="cmi-erp-inp browser-default" value="0">
                        </div>
                        <div class="cmi-erp-field">
                            <label>H. Dominical/Festivo (+90%)</label>
                            <input type="number" step="0.5" name="rdf_hours" class="cmi-erp-inp browser-default" value="0">
                        </div>
                        <div class="cmi-erp-field">
                            <label>Comisiones (COP)</label>
                            <input type="number" step="10000" name="commissions" class="cmi-erp-inp browser-default" value="0">
                        </div>
                        <div class="cmi-erp-field">
                            <label>Planta Empresa (Cálculo SENA)</label>
                            <input type="number" name="company_employees" class="cmi-erp-inp browser-default" value="20" min="1">
                        </div>
                    </div>
                    <div style="margin-top:14px;">
                        <button type="submit" class="cmi-erp-btn is-green" style="width:100%;">
                            <i class="material-icons">play_arrow</i> Recalcular Costos Laborales 2026
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Panel de Resultados Discriminados (Cap. 10) --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">analytics</i> Desglose Discriminado de Costos Laborales 2026</h6>
            </div>
            <div class="cmi-erp-card-body" id="cmiHrSimResults">
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:14px;">
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px;">
                        <div style="font-size:0.72rem;font-weight:800;color:#166534;">NETO A RECIBIR TRABAJADOR</div>
                        <div id="simNetPay" style="font-size:1.35rem;font-weight:900;color:#14532d;">${{ number_format($defaultSim['net_pay'], 0, ',', '.') }}</div>
                    </div>
                    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px;">
                        <div style="font-size:0.72rem;font-weight:800;color:#1e40af;">COSTO REAL TOTAL EMPRESA</div>
                        <div id="simEmployerCost" style="font-size:1.35rem;font-weight:900;color:#0f172a;">${{ number_format($defaultSim['total_employer_cost'], 0, ',', '.') }}</div>
                        <div id="simMultiplier" style="font-size:0.74rem;color:#475569;">Factor carga real: {{ $defaultSim['cost_multiplier'] }}x · Hora ord.: ${{ number_format($defaultSim['hour_rate'], 0, ',', '.') }}</div>
                    </div>
                </div>

                <table class="cmi-erp-table">
                    <thead><tr><th>Concepto (Cap. 10 Cartilla 2026)</th><th style="text-align:right;">Valor Mensual (COP)</th></tr></thead>
                    <tbody id="simTableBody">
                        <tr><td>Salario básico devengado</td><td style="text-align:right;">${{ number_format($defaultSim['basic_salary_earned'], 0, ',', '.') }}</td></tr>
                        <tr><td>Auxilio de transporte / conectividad</td><td style="text-align:right;">${{ number_format($defaultSim['transport_allowance'], 0, ',', '.') }}</td></tr>
                        <tr><td>Horas extras y recargos (7pm / 90%)</td><td style="text-align:right;">${{ number_format($defaultSim['overtime_surcharges_total'], 0, ',', '.') }}</td></tr>
                        <tr><td><strong>Total Devengado</strong></td><td style="text-align:right;"><strong>${{ number_format($defaultSim['total_devengado'], 0, ',', '.') }}</strong></td></tr>
                        <tr><td style="color:#b91c1c;">(-) Deducciones trabajador (Salud 4%, Pensión 4%, FSP)</td><td style="text-align:right;color:#b91c1c;">-${{ number_format($defaultSim['total_deducciones'], 0, ',', '.') }}</td></tr>
                        <tr><td>(+) Salud Empleador (8,5% o exonerado Art. 114-1)</td><td style="text-align:right;">${{ number_format($defaultSim['health_employer'], 0, ',', '.') }}</td></tr>
                        <tr><td>(+) Pensión Empleador (12%)</td><td style="text-align:right;">${{ number_format($defaultSim['pension_employer'], 0, ',', '.') }}</td></tr>
                        <tr><td>(+) ARL Empleador</td><td style="text-align:right;">${{ number_format($defaultSim['arl_employer'], 0, ',', '.') }}</td></tr>
                        <tr><td>(+) Parafiscales (CCF 4% + SENA + ICBF)</td><td style="text-align:right;">${{ number_format($defaultSim['ccf_employer'] + $defaultSim['sena_employer'] + $defaultSim['icbf_employer'], 0, ',', '.') }}</td></tr>
                        <tr><td>(+) Prima de Servicios (8,33%)</td><td style="text-align:right;">${{ number_format($defaultSim['prima_provision'], 0, ',', '.') }}</td></tr>
                        <tr><td>(+) Cesantías (8,33%) + Intereses (12% anual)</td><td style="text-align:right;">${{ number_format($defaultSim['cesantias_provision'] + $defaultSim['intereses_cesantias_provision'], 0, ',', '.') }}</td></tr>
                        <tr><td>(+) Vacaciones (4,17%) + Dotación estimada</td><td style="text-align:right;">${{ number_format($defaultSim['vacaciones_provision'] + $defaultSim['dotacion_provision'], 0, ',', '.') }}</td></tr>
                    </tbody>
                </table>

                <div style="margin-top:14px;background:#f3e8ff;border:1px solid #d8b4fe;border-radius:10px;padding:12px;">
                    <strong style="color:#581c87;font-size:0.85rem;">Cuota SENA y Monetización (Cap. 3 · Ley 2466 de 2025)</strong>
                    <div id="simSenaBox" style="font-size:0.82rem;color:#3b0764;margin-top:4px;">
                        Para {{ $senaSample['employees_count'] }} trabajadores: <strong>{{ $senaSample['required_apprentices'] }} aprendiz(ces)</strong> ·
                        Monetización mensual (1,5 SMMLV): <strong>${{ number_format($senaSample['monetizacion_total_month'], 0, ',', '.') }}</strong> ·
                        Anual: <strong>${{ number_format($senaSample['monetizacion_total_year'], 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
(function () {
    var form = document.getElementById('cmiHrSimForm');
    if (!form) return;
    function fmt(v) {
        return '$' + Math.round(Number(v || 0)).toLocaleString('es-CO');
    }
    var yrSel = document.getElementById('simFiscalYear');
    if (yrSel) {
        yrSel.addEventListener('change', function () {
            var opt = this.options[this.selectedIndex];
            if (!opt) return;
            var salInp = form.querySelector('input[name="base_salary"]');
            var hrSel = document.getElementById('simWeeklyHours');
            var sunSel = document.getElementById('simSundayRate');
            if (salInp && opt.dataset.smmlv) salInp.value = opt.dataset.smmlv;
            if (hrSel && opt.dataset.hours) hrSel.value = opt.dataset.hours;
            if (sunSel && opt.dataset.sunday) sunSel.value = opt.dataset.sunday;
            form.dispatchEvent(new Event('submit', { cancelable: true }));
        });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var fd = new FormData(form);
        fetch('{{ route("backoffice.rrhh.simulator.calc") }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data || !data.ok) return;
            var p = data.payroll;
            var s = data.sena;
            document.getElementById('simNetPay').textContent = fmt(p.net_pay);
            document.getElementById('simEmployerCost').textContent = fmt(p.total_employer_cost);
            document.getElementById('simMultiplier').textContent = 'Factor carga real: ' + p.cost_multiplier + 'x · Hora ord.: ' + fmt(p.hour_rate) + ' (' + p.monthly_hours_divisor + 'h/mes)';
            document.getElementById('simTableBody').innerHTML =
                '<tr><td>Salario básico devengado</td><td style="text-align:right;">' + fmt(p.basic_salary_earned) + '</td></tr>' +
                '<tr><td>Auxilio de transporte / conectividad</td><td style="text-align:right;">' + fmt(p.transport_allowance) + '</td></tr>' +
                '<tr><td>Horas extras y recargos (7pm / ' + p.sunday_rate_pct + '%)</td><td style="text-align:right;">' + fmt(p.overtime_surcharges_total) + '</td></tr>' +
                '<tr><td>Comisiones y bonificaciones</td><td style="text-align:right;">' + fmt((p.commissions || 0) + (p.bonuses || 0)) + '</td></tr>' +
                '<tr><td><strong>Total Devengado</strong></td><td style="text-align:right;"><strong>' + fmt(p.total_devengado) + '</strong></td></tr>' +
                '<tr><td style="color:#b91c1c;">(-) Deducciones trabajador (Salud, Pensión, FSP)</td><td style="text-align:right;color:#b91c1c;">-' + fmt(p.total_deducciones) + '</td></tr>' +
                '<tr><td>(+) Salud Empleador' + (p.exoneration_applied ? ' (Exonerado Art. 114-1)' : '') + '</td><td style="text-align:right;">' + fmt(p.health_employer) + '</td></tr>' +
                '<tr><td>(+) Pensión Empleador</td><td style="text-align:right;">' + fmt(p.pension_employer) + '</td></tr>' +
                '<tr><td>(+) ARL Empleador (Clase ' + p.arl_level + ' · ' + p.arl_pct + '%)</td><td style="text-align:right;">' + fmt(p.arl_employer) + '</td></tr>' +
                '<tr><td>(+) Parafiscales (CCF + SENA + ICBF)</td><td style="text-align:right;">' + fmt(p.ccf_employer + p.sena_employer + p.icbf_employer) + '</td></tr>' +
                '<tr><td>(+) Prima de Servicios (8,33%)</td><td style="text-align:right;">' + fmt(p.prima_provision) + '</td></tr>' +
                '<tr><td>(+) Cesantías (8,33%) + Intereses (12% anual)</td><td style="text-align:right;">' + fmt(p.cesantias_provision + p.intereses_cesantias_provision) + '</td></tr>' +
                '<tr><td>(+) Vacaciones (4,17%) + Dotación estimada</td><td style="text-align:right;">' + fmt(p.vacaciones_provision + p.dotacion_provision) + '</td></tr>';

            document.getElementById('simSenaBox').innerHTML =
                'Vigencia <strong>' + (s.year || 2026) + '</strong> · Para ' + s.employees_count + ' trabajadores: <strong>' + s.required_apprentices + ' aprendiz(ces)</strong> · ' +
                'Monetización mensual (' + (s.monetizacion_factor || 1.5) + ' SMMLV): <strong>' + fmt(s.monetizacion_total_month) + '</strong> · ' +
                'Anual: <strong>' + fmt(s.monetizacion_total_year) + '</strong>';
        });
    });
})();
</script>
@endsection
