@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Desprendible de Nómina ' . $payroll->code)
@section('toolbar_title', 'Desprendible Oficial de Nómina · ' . $payroll->code)

@section('toolbar_actions')
    <a href="{{ route('backoffice.rrhh.payrolls') }}" class="cmi-doc-btn">Volver a Nómina</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">DESPRENDIBLE DE NÓMINA Y LIQUIDACIÓN DE COSTOS LABORALES (LEY 2466 DE 2025)</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Comprobante</th>
        <td><strong>{{ $payroll->code }}</strong></td>
        <th>Período</th>
        <td><strong>{{ $payroll->periodLabel() }}</strong></td>
        <th>Días / Jornada</th>
        <td>{{ $payroll->days_worked }} días · {{ $payroll->weekly_hours_regime }}h/sem</td>
    </tr>
    <tr>
        <th>Trabajador(a)</th>
        <td colspan="3"><strong>{{ optional($payroll->user)->fullname }}</strong></td>
        <th>Documento</th>
        <td>{{ optional(optional($payroll->user)->typedocument)->prefix ?: 'C.C.' }} {{ optional($payroll->user)->document }}</td>
    </tr>
    <tr>
        <th>Salario Base</th>
        <td>${{ number_format($payroll->base_salary_snapshot, 0, ',', '.') }}</td>
        <th>Recargo Dom.</th>
        <td>{{ $payroll->sunday_rate_pct }}% (Noct. 7pm: 35%)</td>
        <th>Asiento PUC</th>
        <td>{{ optional($payroll->journalEntry)->code ?: 'Pendiente' }}</td>
    </tr>
</table>

<table class="cmi-inv-grid-table">
    <thead>
        <tr>
            <th style="width:50%;">DEVENGADOS</th>
            <th style="width:50%;">DEDUCCIONES TRABAJADOR</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="vertical-align:top;">
                <div style="display:flex;justify-content:space-between;"><span>Salario básico ({{ $payroll->days_worked }} días)</span><strong>${{ number_format($payroll->basic_salary_earned, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span>Auxilio transporte / conectividad</span><strong>${{ number_format($payroll->transport_allowance, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span>Horas extras y recargos (Ley 2466)</span><strong>${{ number_format($payroll->overtime_surcharges_total, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span>Comisiones y bonificaciones</span><strong>${{ number_format($payroll->commissions + $payroll->bonuses, 0, ',', '.') }}</strong></div>
                <hr style="margin:6px 0;border:none;border-top:1px solid #cbd5e1;">
                <div style="display:flex;justify-content:space-between;"><strong>TOTAL DEVENGADO</strong><strong>${{ number_format($payroll->total_devengado, 0, ',', '.') }}</strong></div>
            </td>
            <td style="vertical-align:top;">
                <div style="display:flex;justify-content:space-between;"><span>Aporte Salud (4%)</span><strong>${{ number_format($payroll->health_employee, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span>Aporte Pensión (4%)</span><strong>${{ number_format($payroll->pension_employee, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span>Fondo Solidaridad Pensional</span><strong>${{ number_format($payroll->fsp_employee, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;"><span>Retención en la Fuente / Otros</span><strong>${{ number_format($payroll->retencion_fuente + $payroll->other_deductions, 0, ',', '.') }}</strong></div>
                <hr style="margin:6px 0;border:none;border-top:1px solid #cbd5e1;">
                <div style="display:flex;justify-content:space-between;"><strong>TOTAL DEDUCCIONES</strong><strong>${{ number_format($payroll->total_deducciones, 0, ',', '.') }}</strong></div>
            </td>
        </tr>
        <tr class="cmi-inv-sec-row">
            <td colspan="2">NETO A PAGAR AL TRABAJADOR: ${{ number_format($payroll->net_pay, 0, ',', '.') }} COP</td>
        </tr>
    </tbody>
</table>

<table class="cmi-inv-grid-table">
    <thead>
        <tr><th colspan="4">DISCRIMINACIÓN DE APORTES EMPLEADOR Y PROVISIONES (CAP. 10 CARTILLA 2026)</th></tr>
        <tr><th>Seguridad Social &amp; Parafiscales</th><th>Valor</th><th>Provisiones Prestaciones</th><th>Valor</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>Salud Empleador (8,5% / Art. 114-1)</td><td style="text-align:right;">${{ number_format($payroll->health_employer, 0, ',', '.') }}</td>
            <td>Prima de Servicios (8,33%)</td><td style="text-align:right;">${{ number_format($payroll->prima_provision, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pensión Empleador (12%)</td><td style="text-align:right;">${{ number_format($payroll->pension_employer, 0, ',', '.') }}</td>
            <td>Cesantías (8,33%)</td><td style="text-align:right;">${{ number_format($payroll->cesantias_provision, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>ARL Empleador</td><td style="text-align:right;">${{ number_format($payroll->arl_employer, 0, ',', '.') }}</td>
            <td>Intereses Cesantías (12% anual)</td><td style="text-align:right;">${{ number_format($payroll->intereses_cesantias_provision, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>CCF (4%) + SENA + ICBF</td><td style="text-align:right;">${{ number_format($payroll->ccf_employer + $payroll->sena_employer + $payroll->icbf_employer, 0, ',', '.') }}</td>
            <td>Vacaciones (4,17%) + Dotación</td><td style="text-align:right;">${{ number_format($payroll->vacaciones_provision + $payroll->dotacion_provision, 0, ',', '.') }}</td>
        </tr>
        <tr class="cmi-inv-sec-row">
            <td colspan="4">COSTO LABORAL TOTAL EMPRESA: ${{ number_format($payroll->total_employer_cost, 0, ',', '.') }} COP</td>
        </tr>
    </tbody>
</table>

<div class="cmi-seal-bar">
    <div>
        <strong>Liquidación Verificada · Cartilla del Trabajo 2026 (Ley 2466/2025)</strong><br>
        Comprobante: <strong>{{ $payroll->code }}</strong> · Período: {{ $payroll->periodLabel() }} · Fecha emisión: {{ date('d/m/Y H:i') }}
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        @if(!empty($barcodeUri))
            <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
        @endif
        @if(!empty($qrUri))
            <img src="{{ $qrUri }}" style="width:58px;height:58px;border:1px solid #cbd5e1;background:#fff;padding:2px;" alt="QR">
        @endif
    </div>
</div>
@endsection
