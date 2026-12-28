@extends('theme.backoffice.layouts.admin')

@section('title', 'Estados Financieros · Contabilidad Colombia')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.contabilidad.index') }}" style="color:black;">Contabilidad</a></li>
    <li class="breadcrumb-item active">Estados Financieros</li>
@endsection

@section('content')
@php
    $is = $statements['income_statement'];
    $bs = $statements['balance_sheet'];
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assessment',
        'title' => 'Estados Financieros Oficiales (Balance General · P&G · Balance de Prueba)',
        'subtitle' => 'Período ' . $from . ' al ' . $to . ' · Normas Internacionales NIIF Pymes y PUC Colombia',
        'actions' => [
            ['url' => route('backoffice.contabilidad.reports.print', ['from' => $from, 'to' => $to]), 'label' => 'Imprimir PDF Oficial', 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['url' => route('backoffice.contabilidad.index'), 'label' => 'Panel Contable', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.contabilidad.partials.subnav')

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-body">
            <form method="GET" action="{{ route('backoffice.contabilidad.reports') }}" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                <div class="cmi-erp-field"><label>Desde</label><input type="date" name="from" class="cmi-erp-inp browser-default" value="{{ $from }}"></div>
                <div class="cmi-erp-field"><label>Hasta</label><input type="date" name="to" class="cmi-erp-inp browser-default" value="{{ $to }}"></div>
                <button type="submit" class="cmi-erp-btn is-dark"><i class="material-icons">refresh</i> Generar Corte</button>
                <a href="{{ route('backoffice.contabilidad.reports.print', ['from' => $from, 'to' => $to]) }}" target="_blank" class="cmi-erp-btn is-green"><i class="material-icons">print</i> Imprimir Papelería Oficial</a>
            </form>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:16px;">
        {{-- Estado de Resultados (P&G) --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">trending_up</i> Estado de Resultados (P&amp;G)</h6>
            </div>
            <div class="cmi-erp-table-wrap">
                <table class="cmi-erp-table">
                    <tbody>
                        <tr><td><strong>(+) Ingresos Operacionales (Clase 4)</strong></td><td style="text-align:right;color:#15803d;"><strong>${{ number_format($is['ingresos'], 0, ',', '.') }}</strong></td></tr>
                        <tr><td>(-) Costos Directos (Clase 6)</td><td style="text-align:right;">-${{ number_format($is['costos'], 0, ',', '.') }}</td></tr>
                        <tr><td><strong>(=) Utilidad Bruta</strong></td><td style="text-align:right;"><strong>${{ number_format($is['utilidad_bruta'], 0, ',', '.') }}</strong></td></tr>
                        <tr><td>(-) Gastos Administrativos y Nómina (Clase 5)</td><td style="text-align:right;color:#b45309;">-${{ number_format($is['gastos'], 0, ',', '.') }}</td></tr>
                        <tr style="background:#f0fdf4;">
                            <td><strong>(=) UTILIDAD / PÉRDIDA NETA DEL PERÍODO</strong></td>
                            <td style="text-align:right;"><strong style="font-size:1.05rem;color:{{ $is['utilidad_neta'] >= 0 ? '#14532d' : '#b91c1c' }};">${{ number_format($is['utilidad_neta'], 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Balance General --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">balance</i> Estado de Situación Financiera (Balance General)</h6>
                <span class="cmi-erp-badge is-{{ $bs['ecuacion_cuadrada'] ? 'green' : 'red' }}">
                    {{ $bs['ecuacion_cuadrada'] ? 'Ecuación Cuadrada ✓' : 'Revisar Cuadre' }}
                </span>
            </div>
            <div class="cmi-erp-table-wrap">
                <table class="cmi-erp-table">
                    <tbody>
                        <tr><td><strong>TOTAL ACTIVO (Clase 1)</strong></td><td style="text-align:right;"><strong>${{ number_format($bs['activos'], 0, ',', '.') }}</strong></td></tr>
                        <tr><td>Total Pasivo (Clase 2)</td><td style="text-align:right;">${{ number_format($bs['pasivos'], 0, ',', '.') }}</td></tr>
                        <tr><td>Patrimonio Base (Clase 3)</td><td style="text-align:right;">${{ number_format($bs['patrimonio_base'], 0, ',', '.') }}</td></tr>
                        <tr><td>Resultado del Ejercicio</td><td style="text-align:right;">${{ number_format($bs['resultado_ejercicio'], 0, ',', '.') }}</td></tr>
                        <tr style="background:#eff6ff;">
                            <td><strong>TOTAL PASIVO + PATRIMONIO</strong></td>
                            <td style="text-align:right;"><strong style="font-size:1.05rem;">${{ number_format($bs['pasivo_mas_patrimonio'], 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Balance de Prueba --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">fact_check</i> Balance de Prueba por Cuenta PUC</h6>
            <span class="cmi-erp-badge is-{{ $statements['is_balanced'] ? 'green' : 'red' }}">
                Débitos: ${{ number_format($statements['sum_debit'], 0, ',', '.') }} · Créditos: ${{ number_format($statements['sum_credit'], 0, ',', '.') }}
            </span>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cuenta PUC</th>
                        <th>Naturaleza</th>
                        <th style="text-align:right;">Débitos</th>
                        <th style="text-align:right;">Créditos</th>
                        <th style="text-align:right;">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statements['trial_balance'] as $row)
                        <tr>
                            <td><strong style="font-family:monospace;">{{ $row['code'] }}</strong></td>
                            <td>{{ $row['name'] }}</td>
                            <td>{{ strtoupper($row['nature']) }}</td>
                            <td style="text-align:right;">${{ number_format($row['debit'], 0, ',', '.') }}</td>
                            <td style="text-align:right;">${{ number_format($row['credit'], 0, ',', '.') }}</td>
                            <td style="text-align:right;"><strong>${{ number_format($row['balance'], 0, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:#64748b;padding:22px;">Sin movimientos contabilizados en el período seleccionado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
