@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Reporte Oficial de Sistemas y Auditoría TI · ' . $reportCode)
@section('toolbar_title', 'Reporte de Infraestructura, Activos y Auditoría TI · ' . $reportCode)

@section('toolbar_actions')
    <a href="{{ route('backoffice.sistemas.index') }}" class="cmi-doc-btn">Volver a Sistemas</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">INFORME OFICIAL DE INFRAESTRUCTURA, SEGURIDAD Y AUDITORÍA TI</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Código Informe</th><td><strong>{{ $reportCode }}</strong></td>
        <th>Fecha Emisión</th><td>{{ date('d/m/Y H:i') }}</td>
        <th>Entorno</th><td>PHP {{ $health['php_version'] }} · Laravel {{ $health['laravel_version'] }}</td>
    </tr>
    <tr>
        <th>Base de Datos</th><td>MySQL {{ $health['db_version'] }} ({{ $health['db_tables_count'] }} tablas · {{ $health['db_total_mb'] }} MB)</td>
        <th>Disco Libre</th><td>{{ $health['disk_free_gb'] }} GB / {{ $health['disk_total_gb'] }} GB</td>
        <th>Tickets Abiertos</th><td>{{ $openTickets->count() }}</td>
    </tr>
</table>

<table class="cmi-inv-grid-table">
    <thead><tr><th colspan="3">1. VERIFICACIÓN DE SERVICIOS E INTEGRACIONES</th></tr><tr><th>Componente</th><th>Estado</th><th>Detalle</th></tr></thead>
    <tbody>
        @foreach($health['integrations'] as $ig)
            <tr>
                <td><strong>{{ $ig['name'] }}</strong></td>
                <td style="text-align:center;font-weight:bold;">{{ $ig['ok'] ? 'OPERATIVO' : 'REVISAR' }}</td>
                <td>{{ $ig['detail'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="cmi-inv-grid-table">
    <thead><tr><th colspan="4">2. INVENTARIO DE ACTIVOS TECNOLÓGICOS Y LICENCIAS ({{ $assets->count() }})</th></tr><tr><th>Código</th><th>Activo</th><th>Proveedor / Responsable</th><th>Renovación / Estado</th></tr></thead>
    <tbody>
        @foreach($assets as $as)
            <tr>
                <td style="font-family:monospace;">{{ $as->code }}</td>
                <td>{{ $as->name }}</td>
                <td>{{ $as->provider_name ?: '—' }} / {{ optional($as->assignedUser)->fullname ?: 'General' }}</td>
                <td>{{ optional($as->renewal_date)->format('d/m/Y') ?: 'N/A' }} · {{ strtoupper($as->status) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="cmi-seal-bar">
    <div>
        <strong>Dirección de Sistemas y Tecnología · Consulta Mis Inmuebles S.A.S.</strong><br>
        Informe: <strong>{{ $reportCode }}</strong> · Generado: {{ date('d/m/Y H:i') }}
    </div>
    @if(!empty($barcodeUri))
        <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
    @endif
</div>
@endsection
