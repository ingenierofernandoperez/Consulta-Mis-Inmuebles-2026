@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Estados Financieros ' . $from . ' a ' . $to)
@section('toolbar_title', 'Estados Financieros Oficiales · ' . $from . ' al ' . $to)

@section('toolbar_actions')
    <a href="{{ route('backoffice.contabilidad.reports', ['from' => $from, 'to' => $to]) }}" class="cmi-doc-btn">Volver a Reportes</a>
@endsection

@section('doc_body')
@php
    $is = $statements['income_statement'];
    $bs = $statements['balance_sheet'];
@endphp
<div class="cmi-doc-heading">ESTADOS FINANCIEROS OFICIALES · CORTE {{ $from }} AL {{ $to }}</div>

<table class="cmi-inv-grid-table">
    <thead><tr><th colspan="2">1. ESTADO DE RESULTADOS INTEGRAL (P&amp;G)</th></tr></thead>
    <tbody>
        <tr><td>Ingresos Operacionales (Clase 4)</td><td style="text-align:right;font-weight:bold;">${{ number_format($is['ingresos'], 2, ',', '.') }}</td></tr>
        <tr><td>(-) Costos Directos (Clase 6)</td><td style="text-align:right;">-${{ number_format($is['costos'], 2, ',', '.') }}</td></tr>
        <tr><td>(-) Gastos Administrativos, Nómina y Operación (Clase 5)</td><td style="text-align:right;">-${{ number_format($is['gastos'], 2, ',', '.') }}</td></tr>
        <tr class="cmi-inv-sec-row"><td>UTILIDAD / RESULTADO NETO DEL PERÍODO</td><td style="text-align:right !important;">${{ number_format($is['utilidad_neta'], 2, ',', '.') }}</td></tr>
    </tbody>
</table>

<table class="cmi-inv-grid-table">
    <thead><tr><th colspan="2">2. ESTADO DE SITUACIÓN FINANCIERA (BALANCE GENERAL)</th></tr></thead>
    <tbody>
        <tr><td><strong>TOTAL ACTIVO (Clase 1)</strong></td><td style="text-align:right;font-weight:bold;">${{ number_format($bs['activos'], 2, ',', '.') }}</td></tr>
        <tr><td>Total Pasivo (Clase 2)</td><td style="text-align:right;">${{ number_format($bs['pasivos'], 2, ',', '.') }}</td></tr>
        <tr><td>Patrimonio + Resultado del Ejercicio (Clase 3)</td><td style="text-align:right;">${{ number_format($bs['patrimonio_total'], 2, ',', '.') }}</td></tr>
        <tr class="cmi-inv-sec-row"><td>TOTAL PASIVO + PATRIMONIO</td><td style="text-align:right !important;">${{ number_format($bs['pasivo_mas_patrimonio'], 2, ',', '.') }}</td></tr>
    </tbody>
</table>

<table class="cmi-inv-grid-table">
    <thead>
        <tr><th colspan="5">3. BALANCE DE PRUEBA DETALLADO (PUC COLOMBIA)</th></tr>
        <tr><th>Código</th><th>Cuenta</th><th style="text-align:right;">Débitos</th><th style="text-align:right;">Créditos</th><th style="text-align:right;">Saldo</th></tr>
    </thead>
    <tbody>
        @foreach($statements['trial_balance'] as $row)
            <tr>
                <td style="font-family:monospace;">{{ $row['code'] }}</td>
                <td>{{ $row['name'] }}</td>
                <td style="text-align:right;">${{ number_format($row['debit'], 2, ',', '.') }}</td>
                <td style="text-align:right;">${{ number_format($row['credit'], 2, ',', '.') }}</td>
                <td style="text-align:right;font-weight:bold;">${{ number_format($row['balance'], 2, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr class="cmi-inv-sec-row">
            <td colspan="2" style="text-align:right !important;">TOTALES:</td>
            <td style="text-align:right !important;">${{ number_format($statements['sum_debit'], 2, ',', '.') }}</td>
            <td style="text-align:right !important;">${{ number_format($statements['sum_credit'], 2, ',', '.') }}</td>
            <td></td>
        </tr>
    </tbody>
</table>

<div class="cmi-seal-bar">
    <div>
        <strong>Certificación Contable NIIF Pymes · Consulta Mis Inmuebles S.A.S.</strong><br>
        Reporte: <strong>{{ $reportCode }}</strong> · Emitido: {{ date('d/m/Y H:i') }}
    </div>
    @if(!empty($barcodeUri))
        <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
    @endif
</div>
@endsection
