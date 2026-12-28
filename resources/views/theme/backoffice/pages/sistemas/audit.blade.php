@extends('theme.backoffice.layouts.admin')

@section('title', 'Auditoría de Seguridad y Visor de Logs · Sistemas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:black;">Sistemas</a></li>
    <li class="breadcrumb-item active">Auditoría y Logs</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'security',
        'title' => 'Bitácora de Auditoría y Visor en Tiempo Real (laravel.log)',
        'subtitle' => 'Trazabilidad de acciones administrativas en RRHH, Contabilidad y Sistemas + eventos del servidor',
        'actions' => [
            ['url' => route('backoffice.sistemas.report.print'), 'label' => 'Imprimir Reporte Auditoría', 'icon' => 'print', 'primary' => true, 'blank' => true],
        ],
    ])

    @include('theme.backoffice.pages.sistemas.partials.subnav')

    {{-- Bitácora de Auditoría ERP --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">fact_check</i> Bitácora de Auditoría Interna ({{ $logs->count() }})</h6>
            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="{{ route('backoffice.sistemas.audit') }}" class="cmi-erp-btn {{ !$selectedModule ? 'is-dark' : 'is-light' }} is-sm">Todos</a>
                @foreach(['rrhh'=>'RRHH','contabilidad'=>'Contabilidad','sistemas'=>'Sistemas'] as $mk => $ml)
                    <a href="{{ route('backoffice.sistemas.audit', ['module' => $mk]) }}" class="cmi-erp-btn {{ $selectedModule === $mk ? 'is-green' : 'is-light' }} is-sm">{{ $ml }}</a>
                @endforeach
            </div>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead><tr><th>Fecha/Hora</th><th>Usuario</th><th>Módulo / Acción</th><th>Severidad</th><th>Descripción</th><th>IP</th></tr></thead>
                <tbody>
                    @forelse($logs as $lg)
                        <tr>
                            <td style="white-space:nowrap;">{{ optional($lg->created_at)->format('d/m/Y H:i:s') }}</td>
                            <td><strong>{{ $lg->user_name ?: 'Sistema' }}</strong></td>
                            <td><span class="cmi-erp-badge is-blue">{{ strtoupper($lg->module) }}</span> <code style="font-size:0.75rem;">{{ $lg->action }}</code></td>
                            <td><span class="cmi-erp-badge is-{{ $lg->severity === 'error' || $lg->severity === 'critical' ? 'red' : ($lg->severity === 'warning' ? 'amber' : 'green') }}">{{ strtoupper($lg->severity) }}</span></td>
                            <td>{{ $lg->description }}</td>
                            <td style="font-family:monospace;font-size:0.76rem;">{{ $lg->ip_address ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:#64748b;padding:20px;">Aún no hay eventos de auditoría registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Visor laravel.log --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">terminal</i> Últimos Eventos de storage/logs/laravel.log ({{ count($laravelLogs) }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead><tr><th>Timestamp</th><th>Nivel</th><th>Mensaje</th></tr></thead>
                <tbody>
                    @forelse($laravelLogs as $el)
                        <tr>
                            <td style="white-space:nowrap;font-family:monospace;font-size:0.76rem;">{{ $el['timestamp'] }}</td>
                            <td><span class="cmi-erp-badge is-{{ in_array($el['level'], ['ERROR','CRITICAL','EMERGENCY']) ? 'red' : ($el['level'] === 'WARNING' ? 'amber' : 'slate') }}">{{ $el['level'] }}</span></td>
                            <td style="font-family:monospace;font-size:0.76rem;word-break:break-word;">{{ $el['message'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center;color:#15803d;padding:20px;">Sin errores registrados en laravel.log.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
