@extends('theme.backoffice.layouts.admin')

@section('title', 'Sistemas, Infraestructura y Auditoría TI')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Sistemas e Infraestructura</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'memory',
        'title' => 'Centro de Control de Sistemas, Infraestructura y Seguridad TI',
        'subtitle' => 'Monitoreo en tiempo real de servidor PHP ' . $health['php_version'] . ', Laravel ' . $health['laravel_version'] . ', MySQL (' . $health['db_tables_count'] . ' tablas), CMDB TI, Mesa de Ayuda y Auditoría',
        'actions' => [
            ['url' => route('backoffice.sistemas.report.print'), 'label' => 'Reporte Oficial PDF', 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['url' => route('backoffice.sistemas.settings'), 'label' => 'Parámetros 2026', 'icon' => 'tune'],
        ],
    ])

    @include('theme.backoffice.pages.sistemas.partials.subnav')

    {{-- KPIs de Salud del Servidor --}}
    <div class="cmi-erp-kpi-grid">
        <div class="cmi-erp-kpi">
            <div class="cmi-erp-kpi-lbl">Entorno PHP / Laravel</div>
            <div class="cmi-erp-kpi-val">PHP {{ $health['php_version'] }}</div>
            <div class="cmi-erp-kpi-sub">Laravel {{ $health['laravel_version'] }} · {{ strtoupper($health['app_env']) }} · Memoria {{ $health['memory_usage_mb'] }}MB / {{ $health['memory_limit'] }}</div>
        </div>
        <div class="cmi-erp-kpi is-blue">
            <div class="cmi-erp-kpi-lbl">Base de Datos MySQL</div>
            <div class="cmi-erp-kpi-val">{{ $health['db_tables_count'] }} tablas</div>
            <div class="cmi-erp-kpi-sub">{{ $health['db_total_mb'] }} MB · {{ number_format($health['db_total_rows'], 0, ',', '.') }} registros · v{{ $health['db_version'] }}</div>
        </div>
        <div class="cmi-erp-kpi is-teal">
            <div class="cmi-erp-kpi-lbl">Almacenamiento en Disco</div>
            <div class="cmi-erp-kpi-val">{{ $health['disk_free_gb'] }} GB libres</div>
            <div class="cmi-erp-kpi-sub">Uso: {{ $health['disk_used_pct'] }}% de {{ $health['disk_total_gb'] }} GB · Log: {{ $health['log_size_mb'] }} MB</div>
        </div>
        <div class="cmi-erp-kpi {{ $assetsExpiring > 0 ? 'is-amber' : 'is-purple' }}">
            <div class="cmi-erp-kpi-lbl">Activos TI / Licencias / SSL</div>
            <div class="cmi-erp-kpi-val">{{ $assetsCount }} activos</div>
            <div class="cmi-erp-kpi-sub">Por renovar (≤45d): {{ $assetsExpiring }} · Tickets abiertos: {{ $openTickets }}</div>
        </div>
    </div>

    {{-- Consola de Mantenimiento en 1 Clic --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">build</i> Consola de Mantenimiento y Respaldo Rápido</h6>
        </div>
        <div class="cmi-erp-card-body" style="display:flex;flex-wrap:wrap;gap:10px;">
            <form method="POST" action="{{ route('backoffice.sistemas.maintenance') }}">
                @csrf <input type="hidden" name="action" value="clear_all_cache">
                <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">cached</i> Limpiar Caché, Vistas y Rutas</button>
            </form>
            <form method="POST" action="{{ route('backoffice.sistemas.maintenance') }}">
                @csrf <input type="hidden" name="action" value="regenerate_barcodes">
                <button type="submit" class="cmi-erp-btn is-blue"><i class="material-icons">qr_code_scanner</i> Regenerar Todos los Códigos de Barras</button>
            </form>
            <form method="POST" action="{{ route('backoffice.sistemas.maintenance') }}">
                @csrf <input type="hidden" name="action" value="export_snapshot">
                <button type="submit" class="cmi-erp-btn is-dark"><i class="material-icons">download</i> Descargar Snapshot Técnico (JSON)</button>
            </form>
            <form method="POST" action="{{ route('backoffice.sistemas.maintenance') }}">
                @csrf <input type="hidden" name="action" value="clear_log">
                <button type="submit" class="cmi-erp-btn is-amber" onclick="return confirm('¿Rotar y limpiar storage/logs/laravel.log?')"><i class="material-icons">cleaning_services</i> Limpiar laravel.log ({{ $health['log_size_mb'] }} MB)</button>
            </form>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:16px;">
        {{-- Integraciones y Servicios --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">hub</i> Estado de Integraciones y Servicios</h6>
            </div>
            <div class="cmi-erp-table-wrap">
                <table class="cmi-erp-table">
                    <thead><tr><th>Componente</th><th>Estado</th><th>Detalle</th></tr></thead>
                    <tbody>
                        @foreach($health['integrations'] as $ig)
                            <tr>
                                <td><strong>{{ $ig['name'] }}</strong></td>
                                <td><span class="cmi-erp-badge is-{{ $ig['ok'] ? 'green' : 'amber' }}">{{ $ig['ok'] ? 'OPERATIVO' : 'REVISAR' }}</span></td>
                                <td style="font-size:0.78rem;color:#475569;">{{ $ig['detail'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Extensiones PHP y Límites --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">extension</i> Extensiones PHP y Configuración</h6>
            </div>
            <div class="cmi-erp-card-body">
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px;">
                    @foreach($health['extensions'] as $ext => $loaded)
                        <span class="cmi-erp-badge is-{{ $loaded ? 'green' : 'slate' }}">
                            {{ $loaded ? '✓' : '×' }} {{ $ext }}
                        </span>
                    @endforeach
                </div>
                <table class="cmi-erp-table">
                    <tbody>
                        <tr><td>Subida máxima (upload_max_filesize / post_max_size)</td><td><strong>{{ $health['upload_max_filesize'] }} / {{ $health['post_max_size'] }}</strong></td></tr>
                        <tr><td>Tiempo máximo ejecución</td><td><strong>{{ $health['max_execution_time'] }}s</strong></td></tr>
                        <tr><td>Drivers (Caché / Sesión / Cola)</td><td><strong>{{ $health['cache_driver'] }} / {{ $health['session_driver'] }} / {{ $health['queue_driver'] }}</strong></td></tr>
                        <tr><td>Zona Horaria</td><td><strong>{{ $health['timezone'] }}</strong></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Tablas Base de Datos --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">storage</i> Inventario de Tablas MySQL (Top 15 por tamaño)</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead><tr><th>Tabla</th><th>Motor</th><th style="text-align:right;">Registros aprox.</th><th style="text-align:right;">Tamaño (MB)</th></tr></thead>
                <tbody>
                    @foreach(array_slice($health['db_tables'], 0, 15) as $tb)
                        <tr>
                            <td><code style="font-weight:700;">{{ $tb['name'] }}</code></td>
                            <td>{{ $tb['engine'] }}</td>
                            <td style="text-align:right;">{{ number_format($tb['rows'], 0, ',', '.') }}</td>
                            <td style="text-align:right;"><strong>{{ number_format($tb['size_mb'], 2) }} MB</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
