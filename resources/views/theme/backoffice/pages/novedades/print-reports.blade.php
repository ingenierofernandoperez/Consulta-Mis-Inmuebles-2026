@extends('theme.backoffice.layouts.document-letterhead')

@php
    $groupLabels = ['day' => 'DÍA', 'week' => 'SEMANA', 'month' => 'MES', 'year' => 'AÑO'];
    $gLbl = $groupLabels[$report['group_by']] ?? 'PERÍODO';
@endphp

@section('doc_title', 'Reporte de Novedades Agrupado por ' . $gLbl . ' · ' . $reportCode)
@section('toolbar_title', 'Informe Consolidado de Novedades por ' . $gLbl . ' · ' . $reportCode)

@section('toolbar_actions')
    <a href="{{ route('backoffice.novedades.reports', array_filter($filters)) }}" class="cmi-doc-btn">Volver a Reportes</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">INFORME CONSOLIDADO DE NOVEDADES EN INMUEBLES — AGRUPADO POR {{ $gLbl }}</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Código Informe</th><td><strong>{{ $reportCode }}</strong></td>
        <th>Agrupación</th><td><strong>Por {{ ucfirst(strtolower($gLbl)) }}</strong></td>
        <th>Fecha Emisión</th><td>{{ date('d/m/Y H:i') }}</td>
    </tr>
    <tr>
        <th>Inmueble</th>
        <td colspan="2">{{ $selectedProperty ? ('Cód. ' . $selectedProperty->code . ' · ' . ($selectedProperty->title ?: $selectedProperty->address)) : 'Todos los inmuebles' }}</td>
        <th>Rango Fechas</th>
        <td colspan="2">{{ $filters['date_from'] ?: 'Inicio' }} al {{ $filters['date_to'] ?: 'Hoy' }}</td>
    </tr>
    <tr>
        <th>Total Novedades</th><td><strong>{{ $report['kpis']['total'] }}</strong></td>
        <th>Evidencias</th><td><strong>{{ $report['kpis']['total_evidencias'] }}</strong></td>
        <th>Costo Estimado</th><td><strong>${{ number_format((float) $report['kpis']['costo_estimado_total'], 0, ',', '.') }} COP</strong></td>
    </tr>
</table>

<table class="cmi-inv-grid-table">
    <thead>
        <tr><th colspan="7">1. RESUMEN EJECUTIVO POR {{ $gLbl }}</th></tr>
        <tr><th>Período</th><th>Total</th><th>Urg/Alta</th><th>Abiertas</th><th>Resueltas</th><th>Evidencias</th><th>Costo Estimado</th></tr>
    </thead>
    <tbody>
        @foreach($report['groups'] as $g)
            <tr>
                <td><strong>{{ $g['label'] }}</strong></td>
                <td style="text-align:center;font-weight:bold;">{{ $g['total'] }}</td>
                <td style="text-align:center;">{{ $g['urgentes_altas'] }}</td>
                <td style="text-align:center;">{{ $g['abiertas'] }}</td>
                <td style="text-align:center;">{{ $g['resueltas'] }}</td>
                <td style="text-align:center;">{{ $g['evidencias'] }}</td>
                <td style="text-align:right;">${{ number_format((float) $g['costo_estimado'], 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@foreach($report['groups'] as $g)
    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="6">{{ strtoupper($g['label']) }} ({{ $g['total'] }} NOVEDADES · {{ $g['evidencias'] }} EVIDENCIAS)</th></tr>
            <tr><th>Código / Fecha</th><th>Inmueble</th><th>Propietario</th><th>Categoría y Asunto</th><th>Estado</th><th>Envíos</th></tr>
        </thead>
        <tbody>
            @foreach($g['items'] as $nov)
                <tr>
                    <td style="white-space:nowrap;"><strong>{{ $nov->code }}</strong><br>{{ optional($nov->event_date)->format('d/m/Y') }} {{ $nov->event_time }}</td>
                    <td>{{ optional($nov->property)->code ?: ('#' . $nov->property_id) }}</td>
                    <td>{{ $nov->owner_name ?: '—' }}</td>
                    <td><strong>{{ $nov->title }}</strong><br>{{ $categories[$nov->category]['label'] ?? $nov->category }}</td>
                    <td>{{ $statuses[$nov->status]['label'] ?? $nov->status }} ({{ $priorities[$nov->priority]['label'] ?? $nov->priority }})</td>
                    <td>Inm: {{ $nov->agency_sent_at ? 'Sí' : 'Pend.' }} / Prop: {{ $nov->owner_sent_at ? 'Sí' : 'Pend.' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endforeach

<div class="cmi-seal-bar">
    <div>
        <strong>Administración Inmobiliaria · Consulta Mis Inmuebles S.A.S.</strong><br>
        Informe: <strong>{{ $reportCode }}</strong> · Generado: {{ date('d/m/Y H:i') }}
    </div>
    @if(!empty($barcodeUri))
        <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
    @endif
</div>
@endsection
