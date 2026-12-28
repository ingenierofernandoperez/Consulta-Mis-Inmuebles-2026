@if(!empty($roleDashboard['show_system_errors']) && !empty($roleDashboard['system_errors']))
@php
    $__sysDiag = $roleDashboard['system_errors'];
    $__sysAlerts = $__sysDiag['alerts'] ?? collect();
    $__sysLogs = $__sysDiag['log_errors'] ?? [];
    $__sysHealth = $__sysDiag['health'] ?? [];
    $__sysMode = $roleDashboard['dashboard_mode'] ?? 'executive';
    $__alertsCount = is_countable($__sysAlerts) ? count($__sysAlerts) : 0;
@endphp

<div class="cmi-dash-card" style="margin-bottom:22px;border:1px solid {{ $__alertsCount > 0 ? '#fecaca' : '#bbf7d0' }};">
    <div class="cmi-dash-card-header" style="background:{{ $__alertsCount > 0 ? '#fef2f2' : '#f0fdf4' }};border-bottom:1px solid {{ $__alertsCount > 0 ? '#fecaca' : '#bbf7d0' }};">
        <div class="cmi-dash-card-title-group">
            <div class="cmi-dash-icon-pill" style="background:{{ $__alertsCount > 0 ? '#dc2626' : '#15803d' }};color:#ffffff;">
                <i class="material-icons">{{ $__alertsCount > 0 ? 'bug_report' : 'verified_user' }}</i>
            </div>
            <div>
                <h6 class="cmi-dash-card-title" style="color:{{ $__alertsCount > 0 ? '#991b1b' : '#14532d' }};">
                    Monitor de Errores de Sistemas y Salud TI
                    <span class="cmi-badge-pill" style="background:#0f172a;color:#fde047;margin-left:8px;font-size:10.5px;">
                        Exclusivo Sistemas · Admin · Gerencia
                    </span>
                    @if($__alertsCount > 0)
                        <span class="cmi-badge-pill" style="background:#dc2626;color:#fff;margin-left:6px;">
                            {{ $__alertsCount }} alerta(s)
                        </span>
                    @endif
                </h6>
                <p class="cmi-dash-card-subtitle" style="color:{{ $__alertsCount > 0 ? '#7f1d1d' : '#166534' }};">
                    Otros roles de la plataforma NO ven estas alertas ni diagnósticos técnicos de errores.
                </p>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
            @if(\Illuminate\Support\Facades\Route::has('backoffice.sistemas.audit'))
            <a href="{{ route('backoffice.sistemas.audit') }}" class="btn btn-small waves-effect" style="background:#0f172a;color:#fff !important;border-radius:8px;text-transform:none;font-weight:700;">
                <i class="material-icons left">security</i>Auditoría y Logs
            </a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('backoffice.sistemas.index'))
            <a href="{{ route('backoffice.sistemas.index') }}" class="btn btn-small waves-effect white black-text" style="border:1px solid #cbd5e1;box-shadow:none;border-radius:8px;text-transform:none;font-weight:700;">
                <i class="material-icons left">dns</i>Salud TI
            </a>
            @endif
            <a href="{{ url('/depurar') }}" class="btn btn-small waves-effect white black-text" style="border:1px solid #cbd5e1;box-shadow:none;border-radius:8px;text-transform:none;font-weight:700;">
                <i class="material-icons left">cached</i>Depurar Caché
            </a>
        </div>
    </div>

    <div style="padding:14px 20px;">
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
            <span class="cmi-mini-stat"><i class="material-icons" style="color:#0369a1;">code</i> PHP {{ $__sysHealth['php'] ?? PHP_VERSION }}</span>
            <span class="cmi-mini-stat"><i class="material-icons" style="color:#dc2626;">layers</i> Laravel {{ $__sysHealth['laravel'] ?? '' }}</span>
            @if(!is_null($__sysHealth['disk_used_pct'] ?? null))
                <span class="cmi-mini-stat"><i class="material-icons" style="color:#0f766e;">storage</i> Disco usado: {{ $__sysHealth['disk_used_pct'] }}%</span>
            @endif
            <span class="cmi-mini-stat"><i class="material-icons" style="color:#d97706;">support_agent</i> Tickets TI abiertos: {{ $__sysHealth['open_tickets'] ?? 0 }}</span>
            <span class="cmi-mini-stat"><i class="material-icons" style="color:#4338ca;">devices</i> Activos CMDB: {{ $__sysHealth['assets_count'] ?? 0 }}</span>
            <span class="cmi-mini-stat"><i class="material-icons" style="color:#15803d;">tune</i> Variables Dinámicas: {{ $__sysHealth['variables_count'] ?? 0 }}</span>
        </div>

        @if($__alertsCount > 0)
            <div style="display:flex;flex-direction:column;gap:8px;">
                @foreach($__sysAlerts->take($__sysMode === 'sistemas' ? 8 : 4) as $__errNotif)
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:10px 14px;border-radius:10px;border:1px solid #fecaca;border-left:4px solid #dc2626;background:#fff;">
                        <div style="min-width:0;flex:1;">
                            <div style="font-size:13px;font-weight:800;color:#991b1b;">
                                {{ $__errNotif->title }}
                            </div>
                            <div style="font-size:11.8px;color:#475569;margin-top:2px;">
                                {{ \Illuminate\Support\Str::limit(strip_tags(html_entity_decode((string) $__errNotif->message)), 145) }}
                            </div>
                            <div style="font-size:11px;color:#94a3b8;margin-top:3px;">
                                {{ $__errNotif->created_at ? $__errNotif->created_at->diffForHumans() : '' }}
                            </div>
                        </div>
                        <a href="{{ route('backoffice.notification.show', $__errNotif->id) }}"
                           style="display:inline-flex;align-items:center;gap:4px;padding:6px 12px;border-radius:8px;background:#fef2f2;color:#991b1b !important;border:1px solid #fecaca;font-size:12px;font-weight:800;text-decoration:none;white-space:nowrap;">
                            <i class="material-icons" style="font-size:15px;">visibility</i> Ver diagnóstico
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div style="padding:12px 14px;border-radius:10px;background:#f0fdf4;border:1px solid #bbf7d0;color:#14532d;font-size:13px;font-weight:700;display:flex;align-items:center;gap:8px;">
                <i class="material-icons" style="color:#15803d;">check_circle</i>
                Sin alertas de errores HTTP recientes. La plataforma está operando normalmente.
            </div>
        @endif

        @if($__sysMode === 'sistemas' && !empty($__sysLogs))
            <div style="margin-top:14px;background:#0f172a;border-radius:10px;padding:12px 14px;color:#e2e8f0;">
                <div style="font-size:11.5px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;color:#fde047;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;">
                    <span><i class="material-icons" style="font-size:15px;vertical-align:middle;margin-right:4px;">terminal</i>Últimos registros ERROR / CRITICAL en laravel.log</span>
                    <a href="{{ route('backoffice.sistemas.audit') }}" style="color:#93c5fd !important;text-decoration:underline;font-size:11px;">Abrir visor completo</a>
                </div>
                @foreach($__sysLogs as $__lg)
                    <div style="font-family:monospace;font-size:11.5px;line-height:1.45;padding:4px 0;border-bottom:1px solid rgba(255,255,255,.07);">
                        <span style="color:#94a3b8;">[{{ $__lg['time'] }}]</span>
                        <span style="color:#f87171;font-weight:800;">{{ $__lg['level'] }}:</span>
                        <span>{{ $__lg['message'] }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endif
