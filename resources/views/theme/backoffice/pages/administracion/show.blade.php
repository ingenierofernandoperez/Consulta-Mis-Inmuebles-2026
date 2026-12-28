@extends('theme.backoffice.layouts.administracion')

@section('title', 'Panel de Administración')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <style>
        /* === DASHBOARD MODERNO CMI === */
        .cmi-dashboard {
            padding-top: 14px;
            padding-bottom: 24px;
        }
        .cmi-hero-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1b4332 100%);
            border-radius: 14px;
            padding: 22px 26px;
            color: #ffffff;
            margin-bottom: 22px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .cmi-hero-title {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }
        .cmi-hero-sub {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.78);
        }
        .cmi-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .cmi-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .cmi-hero-btn:hover { transform: translateY(-1px); }
        .cmi-hero-btn i { font-size: 18px; }
        .cmi-hero-btn-primary {
            background: #6EB04F;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(110, 176, 79, 0.35);
        }
        .cmi-hero-btn-ghost {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.22);
        }

        /* Títulos de sección */
        .cmi-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin: 22px 0 14px 0;
        }
        .cmi-section-heading h5 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .cmi-section-heading h5 i {
            color: #6EB04F;
            font-size: 22px;
        }
        .cmi-ga-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 11.5px;
            font-weight: 600;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .cmi-ga-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            display: inline-block;
        }

        /* Grids de KPIs */
        .cmi-kpi-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        .cmi-kpi-grid-5 {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        @media (max-width: 1200px) {
            .cmi-kpi-grid-5 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .cmi-kpi-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .cmi-kpi-grid-5,
            .cmi-kpi-grid-4 { grid-template-columns: 1fr; }
        }

        .cmi-kpi-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 18px 20px;
            border: 1px solid #edf2f7;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .cmi-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.09);
        }
        .cmi-kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-kpi-icon i { font-size: 26px; }
        .cmi-kpi-val {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
        }
        .cmi-kpi-lbl {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-top: 3px;
        }
        .cmi-kpi-sub {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* Tarjetas unificadas */
        .cmi-dash-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #edf2f7;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            height: 100%;
        }
        .cmi-dash-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #edf2f7;
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .cmi-dash-card-title-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .cmi-dash-icon-pill {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-dash-icon-pill i { font-size: 20px; }
        .cmi-dash-card-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }
        .cmi-dash-card-subtitle {
            margin: 2px 0 0 0;
            font-size: 12px;
            color: #64748b;
        }
        .cmi-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 9px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }
        .cmi-mini-stat {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f1f5f9;
            color: #334155;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }
        .cmi-mini-stat i { font-size: 15px; }

        /* Gráficas */
        .cmi-chart-grid-2 {
            display: grid;
            grid-template-columns: 7fr 5fr;
            gap: 18px;
            margin-bottom: 20px;
        }
        .cmi-chart-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }
        @media (max-width: 992px) {
            .cmi-chart-grid-2,
            .cmi-chart-grid-3 { grid-template-columns: 1fr; }
        }
        .cmi-chart-body {
            padding: 18px 20px;
        }
        .cmi-chart-canvas-wrap {
            position: relative;
            height: 290px;
            width: 100%;
        }

        /* Listas con barras de progreso (GA4 Fuentes / Países) */
        .cmi-rank-list {
            padding: 14px 20px 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .cmi-rank-item-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 5px;
        }
        .cmi-rank-name { font-weight: 600; color: #1e293b; }
        .cmi-rank-val {
            font-weight: 700;
            color: #0f172a;
            background: #f1f5f9;
            padding: 2px 9px;
            border-radius: 99px;
            font-size: 12px;
        }
        .cmi-rank-track {
            height: 7px;
            background: #e2e8f0;
            border-radius: 99px;
            overflow: hidden;
        }
        .cmi-rank-fill {
            height: 100%;
            border-radius: 99px;
            transition: width 0.4s ease;
        }

        /* Centro Unificado de DataTables (Tabs) */
        .cmi-dt-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .cmi-dt-tab-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            padding: 9px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }
        .cmi-dt-tab-btn i { font-size: 18px; }
        .cmi-dt-tab-btn:hover { border-color: #6EB04F; color: #1b5e20; }
        .cmi-dt-tab-btn.active {
            background: #6EB04F;
            color: #ffffff;
            border-color: #6EB04F;
            box-shadow: 0 3px 10px rgba(110, 176, 79, 0.28);
        }
        .cmi-dt-tab-btn .cmi-tab-count {
            background: rgba(15, 23, 42, 0.08);
            color: inherit;
            padding: 1px 8px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 700;
        }
        .cmi-dt-tab-btn.active .cmi-tab-count {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }
        .cmi-dt-panel {
            display: none;
            padding: 18px 20px;
        }
        .cmi-dt-panel.active {
            display: block;
        }
        .cmi-dt-table {
            width: 100% !important;
            border-collapse: collapse;
            display: table !important;
            background-color: #ffffff !important;
            color: #1e293b !important;
        }
        .cmi-dt-table thead th {
            background: #f8fafc !important;
            color: #334155 !important;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            border-bottom: 2px solid #e2e8f0 !important;
            white-space: nowrap;
        }
        .cmi-dt-table tbody tr {
            background-color: #ffffff !important;
            color: #1e293b !important;
        }
        .cmi-dt-table tbody tr:hover {
            background-color: #f8fafc !important;
        }
        .cmi-dt-table tbody td {
            font-size: 12.8px;
            color: #1e293b !important;
            vertical-align: middle;
        }
        .cmi-dt-table tbody td strong {
            color: #0f172a !important;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            color: #475569 !important;
            font-size: 13px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 0 10px !important;
            height: 34px !important;
            margin-left: 8px !important;
            background: #fff !important;
            box-shadow: none !important;
        }
        .dataTables_wrapper .dataTables_length select {
            display: inline-block !important;
            width: auto !important;
            height: 34px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            background: #fff !important;
            padding: 0 8px !important;
        }

        /* Widget de Notificaciones en Dashboard */
        .cmi-dash-notif-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .cmi-dash-notif-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            transition: box-shadow 0.15s ease;
        }
        .cmi-dash-notif-item.unread {
            background: #f8fff9;
            box-shadow: 0 2px 8px rgba(110, 176, 79, 0.1);
        }
        .cmi-dash-notif-left {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            flex: 1;
            min-width: 240px;
        }
        .cmi-dash-notif-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-dash-notif-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        /* Agentes recientes */
        .cmi-agents-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            padding: 18px 20px;
        }
        @media (max-width: 992px) {
            .cmi-agents-grid { grid-template-columns: 1fr; }
            .cmi-role-tables-grid { grid-template-columns: 1fr !important; }
        }
        .cmi-radar-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }
        @media (max-width: 1280px) {
            .cmi-radar-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .cmi-radar-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        .cmi-radar-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 13px 14px;
            text-decoration: none !important;
            display: flex;
            flex-direction: column;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .cmi-radar-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, .08);
        }
        .cmi-agent-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .cmi-agent-card img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #6EB04F;
            flex-shrink: 0;
        }
    </style>
@endsection

@section('content')
@php
    $dash = $roleDashboard ?? [];
    $dashMode = $dash['dashboard_mode'] ?? 'executive';
    $isExecutive = ($dashMode === 'executive');
    $isSistemas = ($dashMode === 'sistemas');
    $isAdmin = $isExecutive;
    $loggedUser = $userLogued ?? auth()->user();
    $hero = $dash['hero'] ?? [];
    $heroActions = $hero['actions'] ?? [];
    $heroGrad = $hero['gradient'] ?? 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #1b4332 100%)';
    $activeRoleDisplay = $dash['role_name'] ?? (($loggedUser && $loggedUser->roles) ? $loggedUser->roles->pluck('name')->implode(', ') : 'Usuario');
@endphp

<div class="cmi-dashboard">
    <!-- BANNER DE BIENVENIDA Y ACCIONES RÁPIDAS ESPECÍFICAS DEL ROL -->
    <div class="cmi-hero-banner" style="background: {{ $heroGrad }};">
        <div>
            <div style="display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.22);color:#fef08a;font-size:11px;font-weight:800;letter-spacing:.03em;margin-bottom:8px;">
                <i class="material-icons" style="font-size:14px;">{{ $dash['role_icon'] ?? 'dashboard' }}</i>
                {{ $hero['badge'] ?? $activeRoleDisplay }}
            </div>
            <h4 class="cmi-hero-title">
                Bienvenid{{ ($loggedUser && (int) $loggedUser->gender_id === 1) ? 'a' : 'o' }}, {{ optional($loggedUser)->fullname ?: optional($loggedUser)->name }}
            </h4>
            <p class="cmi-hero-sub">
                {{ optional($cmi)->name ?: 'Consulta Mis Inmuebles S.A.S.' }} · Rol activo: <strong>{{ $activeRoleDisplay }}</strong> · {{ \Carbon\Carbon::now()->translatedFormat('l, d \d\e F \d\e Y') }}
            </p>
            @if(!empty($hero['subtitle']))
                <p style="margin:6px 0 0;font-size:12.4px;color:rgba(255,255,255,.82);max-width:740px;">{{ $hero['subtitle'] }}</p>
            @endif
        </div>
        <div class="cmi-hero-actions">
            @foreach($heroActions as $__act)
                <a href="{{ $__act['url'] ?? '#' }}"
                   @if(!empty($__act['target'])) target="{{ $__act['target'] }}" rel="noopener" @endif
                   class="cmi-hero-btn {{ !empty($__act['primary']) ? 'cmi-hero-btn-primary' : 'cmi-hero-btn-ghost' }}">
                    <i class="material-icons">{{ $__act['icon'] ?? 'arrow_forward' }}</i> {{ $__act['label'] ?? '' }}
                </a>
            @endforeach
            <a href="{{ url('/') }}" target="_blank" class="cmi-hero-btn cmi-hero-btn-ghost">
                <i class="material-icons">public</i> Sitio Web
            </a>
        </div>
    </div>

    {{-- BARRA DE FILTROS POR PERÍODO Y AVISO DE PRIVACIDAD --}}
    @include('theme.backoffice.pages.administracion.partials.period-filter-bar')

    @if($isExecutive)
        {{-- RADAR EJECUTIVO DE LAS 5 ÁREAS (EXCLUSIVO GERENCIA Y ADMINISTRACIÓN) --}}
        @if(!empty($dash['executive_radar']))
            <div class="cmi-radar-grid">
                @foreach($dash['executive_radar'] as $__rad)
                    <a href="{{ $__rad['url'] ?? '#' }}" class="cmi-radar-card" style="border-top:3px solid {{ $__rad['color'] ?? '#15803d' }};">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                            <span style="font-size:11px;font-weight:800;color:#475569;text-transform:uppercase;">{{ $__rad['label'] }}</span>
                            <span style="width:28px;height:28px;border-radius:8px;background:{{ $__rad['bg'] }};color:{{ $__rad['color'] }};display:inline-flex;align-items:center;justify-content:center;">
                                <i class="material-icons" style="font-size:16px;">{{ $__rad['icon'] }}</i>
                            </span>
                        </div>
                        <div style="font-size:21px;font-weight:900;color:#0f172a;line-height:1.1;">{{ $__rad['value'] }}</div>
                        <div style="font-size:11px;color:#64748b;">{{ $__rad['sub'] }}</div>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- REPORTE GERENCIAL DE GESTIÓN CONSOLIDADA DE TODOS LOS USUARIOS (CON FILTROS DE PERÍODOS) --}}
        @include('theme.backoffice.pages.administracion.partials.executive-management-report')

        {{-- MONITOR DE ERRORES DE SISTEMAS (EXCLUSIVO SISTEMAS TI, ADMINISTRADORES Y GERENTES) --}}
        @include('theme.backoffice.pages.administracion.partials.system-errors-widget')

        {{-- CENTRO DE COMUNICADOS Y NOTIFICACIONES --}}
        @include('theme.backoffice.pages.administracion.partials.notifications-widget')

        {{-- AGENDA DE VISITAS Y GOOGLE CALENDAR --}}
        @include('theme.backoffice.pages.administracion.partials.appointments-widget')
    @elseif($isSistemas)
        {{-- DASHBOARD DEDICADO INGENIERÍA DE SISTEMAS / TI --}}
        @include('theme.backoffice.pages.administracion.partials.system-errors-widget')
        @include('theme.backoffice.pages.administracion.partials.role-specialized-dashboard')
        @include('theme.backoffice.pages.administracion.partials.notifications-widget')
    @else
        {{-- DASHBOARD ESPECÍFICO DEL ROL (SIN ERRORES DE SISTEMAS) --}}
        @include('theme.backoffice.pages.administracion.partials.role-specialized-dashboard')

        @if(!empty($dash['show_appointments']))
            @include('theme.backoffice.pages.administracion.partials.appointments-widget')
        @endif

        @include('theme.backoffice.pages.administracion.partials.notifications-widget')
    @endif

    @if($isExecutive)
        <!-- 1. RESUMEN INMOBILIARIO Y OPERATIVO -->
        <div class="cmi-section-heading">
            <h5><i class="material-icons">location_city</i> Resumen Inmobiliario y Operativo</h5>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <span class="cmi-mini-stat"><i class="material-icons">people</i> {{ $activeUsers->count() }} usuarios activos</span>
                <span class="cmi-mini-stat"><i class="material-icons">build</i> {{ $activeServices->count() }} servicios</span>
                <span class="cmi-mini-stat"><i class="material-icons">description</i> {{ $activePosts->count() }} noticias</span>
                <span class="cmi-mini-stat"><i class="material-icons">store</i> {{ $activeProducts->count() }} enseres</span>
            </div>
        </div>

        <div class="cmi-kpi-grid-4">
            <div class="cmi-kpi-card">
                <div>
                    <div class="cmi-kpi-val">{{ number_format($totalProperties) }}</div>
                    <div class="cmi-kpi-lbl">Total Inmuebles</div>
                    <div class="cmi-kpi-sub">Registrados en plataforma</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #f3e8ff; color: #7e22ce;">
                    <i class="material-icons">home</i>
                </div>
            </div>
            <div class="cmi-kpi-card">
                <div>
                    <div class="cmi-kpi-val" style="color: #15803d;">{{ number_format($totalActiveProperties) }}</div>
                    <div class="cmi-kpi-lbl">Inmuebles Activos</div>
                    <div class="cmi-kpi-sub">{{ $totalProperties > 0 ? round(($totalActiveProperties / $totalProperties) * 100, 1) : 0 }}% del inventario</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #dcfce7; color: #15803d;">
                    <i class="material-icons">check_circle</i>
                </div>
            </div>
            <div class="cmi-kpi-card">
                <div>
                    <div class="cmi-kpi-val" style="color: #1d4ed8;">{{ number_format($totalVenta) }}</div>
                    <div class="cmi-kpi-lbl">En Venta</div>
                    <div class="cmi-kpi-sub">Portafolio de ventas{{ !empty($totalDual) ? ' (incl. ' . number_format($totalDual) . ' duales)' : '' }}</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #dbeafe; color: #1d4ed8;">
                    <i class="material-icons">monetization_on</i>
                </div>
            </div>
            <div class="cmi-kpi-card">
                <div>
                    <div class="cmi-kpi-val" style="color: #be123c;">{{ number_format($totalArriendo) }}</div>
                    <div class="cmi-kpi-lbl">En Arriendo</div>
                    <div class="cmi-kpi-sub">Portafolio de arriendos{{ !empty($totalDual) ? ' (incl. ' . number_format($totalDual) . ' duales)' : '' }}</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #ffe4e6; color: #be123c;">
                    <i class="material-icons">vpn_key</i>
                </div>
            </div>
        </div>

        <!-- 2. GOOGLE ANALYTICS 4 (KPIs) -->
        <div class="cmi-section-heading">
            <h5><i class="material-icons">assessment</i> Google Analytics 4 (Últimos 30 días)</h5>
            <span class="cmi-ga-status-pill">
                <span class="cmi-ga-dot"></span> Conexión GA4 activa
            </span>
        </div>

        <div class="cmi-kpi-grid-5">
            <div class="cmi-kpi-card" style="border-top: 3px solid #2196f3;">
                <div>
                    <div class="cmi-kpi-val" style="color: #1565c0;">{{ number_format($gaStats['activeUsers'] ?? 0) }}</div>
                    <div class="cmi-kpi-lbl">Usuarios Activos</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #e3f2fd; color: #1976d2;">
                    <i class="material-icons">group</i>
                </div>
            </div>
            <div class="cmi-kpi-card" style="border-top: 3px solid #4caf50;">
                <div>
                    <div class="cmi-kpi-val" style="color: #2e7d32;">{{ number_format($gaStats['sessions'] ?? 0) }}</div>
                    <div class="cmi-kpi-lbl">Visitas Totales</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #e8f5e9; color: #2e7d32;">
                    <i class="material-icons">timeline</i>
                </div>
            </div>
            <div class="cmi-kpi-card" style="border-top: 3px solid #ff9800;">
                <div>
                    <div class="cmi-kpi-val" style="color: #e65100;">{{ number_format($gaStats['pageViews'] ?? 0) }}</div>
                    <div class="cmi-kpi-lbl">Vistas de Páginas</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #fff3e0; color: #ef6c00;">
                    <i class="material-icons">visibility</i>
                </div>
            </div>
            <div class="cmi-kpi-card" style="border-top: 3px solid #9c27b0;">
                <div>
                    <div class="cmi-kpi-val" style="color: #6a1b9a;">
                        {{ gmdate("i:s", (int) ($gaStats['averageSessionDuration'] ?? 0)) }}
                    </div>
                    <div class="cmi-kpi-lbl">Tiempo Medio</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #f3e5f5; color: #7b1fa2;">
                    <i class="material-icons">timer</i>
                </div>
            </div>
            <div class="cmi-kpi-card" style="border-top: 3px solid #f44336;">
                <div>
                    <div class="cmi-kpi-val" style="color: #c62828;">{{ number_format(($gaStats['engagementRate'] ?? 0) * 100, 1) }}%</div>
                    <div class="cmi-kpi-lbl">Interacción</div>
                </div>
                <div class="cmi-kpi-icon" style="background: #ffebee; color: #c62828;">
                    <i class="material-icons">touch_app</i>
                </div>
            </div>
        </div>

        <!-- 3. GRÁFICAS ESTADÍSTICAS: INVENTARIO DE INMUEBLES -->
        <div class="cmi-section-heading">
            <h5><i class="material-icons">assessment</i> Gráficas Estadísticas de Inventario y Audiencia</h5>
        </div>

        <div class="cmi-chart-grid-2">
            <!-- Gráfico por Categoría -->
            <div class="cmi-dash-card">
                <div class="cmi-dash-card-header">
                    <div class="cmi-dash-card-title-group">
                        <div class="cmi-dash-icon-pill" style="background: #e8f5e9; color: #2e7d32;">
                            <i class="material-icons">assessment</i>
                        </div>
                        <div>
                            <h6 class="cmi-dash-card-title">Inmuebles por Categoría</h6>
                            <p class="cmi-dash-card-subtitle">Distribución actual de inmuebles registrados</p>
                        </div>
                    </div>
                </div>
                <div class="cmi-chart-body">
                    <div class="cmi-chart-canvas-wrap">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Gráfico por Estado -->
            <div class="cmi-dash-card">
                <div class="cmi-dash-card-header">
                    <div class="cmi-dash-card-title-group">
                        <div class="cmi-dash-icon-pill" style="background: #fff3e0; color: #ef6c00;">
                            <i class="material-icons">donut_large</i>
                        </div>
                        <div>
                            <h6 class="cmi-dash-card-title">Inmuebles por Estado</h6>
                            <p class="cmi-dash-card-subtitle">Proporción de Venta, Arriendo y otros estados</p>
                        </div>
                    </div>
                </div>
                <div class="cmi-chart-body">
                    <div class="cmi-chart-canvas-wrap">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. GRÁFICAS Y RANKINGS DE GOOGLE ANALYTICS 4 -->
        @php
            $maxSourceSessions = !empty($gaTrafficSources) ? max(array_column($gaTrafficSources, 'sessions')) : 0;
            $maxCountrySessions = !empty($gaTopCountries) ? max(array_column($gaTopCountries, 'sessions')) : 0;
        @endphp

        <div class="cmi-chart-grid-3">
            <!-- Dispositivos GA4 -->
            <div class="cmi-dash-card">
                <div class="cmi-dash-card-header">
                    <div class="cmi-dash-card-title-group">
                        <div class="cmi-dash-icon-pill" style="background: #e3f2fd; color: #1976d2;">
                            <i class="material-icons">devices</i>
                        </div>
                        <div>
                            <h6 class="cmi-dash-card-title">Dispositivos (GA4)</h6>
                            <p class="cmi-dash-card-subtitle">Sesiones por tipo de dispositivo</p>
                        </div>
                    </div>
                </div>
                <div class="cmi-chart-body">
                    <div class="cmi-chart-canvas-wrap" style="height: 250px;">
                        <canvas id="gaDeviceChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Fuentes de Tráfico -->
            <div class="cmi-dash-card">
                <div class="cmi-dash-card-header">
                    <div class="cmi-dash-card-title-group">
                        <div class="cmi-dash-icon-pill" style="background: #e8f5e9; color: #2e7d32;">
                            <i class="material-icons">share</i>
                        </div>
                        <div>
                            <h6 class="cmi-dash-card-title">Top Fuentes de Tráfico</h6>
                            <p class="cmi-dash-card-subtitle">Canales de adquisición (GA4)</p>
                        </div>
                    </div>
                </div>
                <div class="cmi-rank-list">
                    @if(isset($gaTrafficSources) && count($gaTrafficSources) > 0)
                        @foreach ($gaTrafficSources as $source)
                            @php $pct = $maxSourceSessions > 0 ? round(($source['sessions'] / $maxSourceSessions) * 100) : 0; @endphp
                            <div>
                                <div class="cmi-rank-item-head">
                                    <span class="cmi-rank-name">{{ $source['source'] }}</span>
                                    <span class="cmi-rank-val">{{ number_format($source['sessions']) }}</span>
                                </div>
                                <div class="cmi-rank-track">
                                    <div class="cmi-rank-fill" style="width: {{ $pct }}%; background: linear-gradient(90deg, #43a047, #6EB04F);"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="center-align grey-text" style="padding: 40px 0;">Sin datos disponibles de Google Analytics.</p>
                    @endif
                </div>
            </div>

            <!-- Top Países -->
            <div class="cmi-dash-card">
                <div class="cmi-dash-card-header">
                    <div class="cmi-dash-card-title-group">
                        <div class="cmi-dash-icon-pill" style="background: #ede9fe; color: #6d28d9;">
                            <i class="material-icons">public</i>
                        </div>
                        <div>
                            <h6 class="cmi-dash-card-title">Top Países</h6>
                            <p class="cmi-dash-card-subtitle">Sesiones por ubicación geográfica (GA4)</p>
                        </div>
                    </div>
                </div>
                <div class="cmi-rank-list">
                    @if(isset($gaTopCountries) && count($gaTopCountries) > 0)
                        @foreach ($gaTopCountries as $country)
                            @php $pctC = $maxCountrySessions > 0 ? round(($country['sessions'] / $maxCountrySessions) * 100) : 0; @endphp
                            <div>
                                <div class="cmi-rank-item-head">
                                    <span class="cmi-rank-name">{{ $country['country'] }}</span>
                                    <span class="cmi-rank-val">{{ number_format($country['sessions']) }}</span>
                                </div>
                                <div class="cmi-rank-track">
                                    <div class="cmi-rank-fill" style="width: {{ $pctC }}%; background: linear-gradient(90deg, #6366f1, #8b5cf6);"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="center-align grey-text" style="padding: 40px 0;">Sin datos disponibles de Google Analytics.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- 5. CENTRO UNIFICADO DE DATATABLES (GA4 + INMUEBLES + USUARIOS) -->
        <div class="cmi-section-heading">
            <h5><i class="material-icons">view_list</i> Explorador de Datos y Tablas Dinámicas</h5>
        </div>

        <div class="cmi-dash-card" style="margin-bottom: 22px;">
            <div class="cmi-dt-tabs" role="tablist">
                <button type="button" class="cmi-dt-tab-btn active" data-tab="tab-ga-pages">
                    <i class="material-icons">star</i>
                    Páginas Más Visitadas (GA4)
                    <span class="cmi-tab-count">{{ isset($gaTopPages) ? count($gaTopPages) : 0 }}</span>
                </button>
                <button type="button" class="cmi-dt-tab-btn" data-tab="tab-properties">
                    <i class="material-icons">home</i>
                    Listado de Inmuebles
                    <span class="cmi-tab-count">{{ isset($properties) ? $properties->count() : 0 }}</span>
                </button>
                <button type="button" class="cmi-dt-tab-btn" data-tab="tab-users">
                    <i class="material-icons">people</i>
                    Listado de Usuarios
                    <span class="cmi-tab-count">{{ isset($users) ? $users->count() : 0 }}</span>
                </button>
            </div>

            <!-- TAB 1: GA4 TOP PAGES -->
            <div id="tab-ga-pages" class="cmi-dt-panel active">
                <div style="margin-bottom: 10px; font-size: 12.5px; color: #64748b;">
                    Todas las páginas más visitadas en Google Analytics 4 desde el inicio.
                </div>
                <table id="ga-pages-table" class="cmi-dt-table display hover">
                    <thead>
                        <tr>
                            <th>Título de la Página</th>
                            <th>Ruta</th>
                            <th class="center-align">Vistas (GA4)</th>
                            <th class="center-align">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($gaTopPages) && count($gaTopPages) > 0)
                            @foreach ($gaTopPages as $page)
                                <tr>
                                    <td><strong>{{ str_replace(' - Consulta Mis Inmuebles', '', $page['title']) }}</strong></td>
                                    <td>
                                        <a href="{{ url($page['path']) }}" target="_blank" class="blue-text text-darken-2" title="{{ $page['path'] }}">
                                            {{ \Illuminate\Support\Str::limit($page['path'], 55) }}
                                        </a>
                                    </td>
                                    <td class="center-align" data-order="{{ (int) $page['views'] }}">
                                        <span class="cmi-badge-pill" style="background: #e3f2fd; color: #1565c0; font-size: 12px; padding: 4px 10px;">
                                            {{ number_format($page['views']) }}
                                        </span>
                                    </td>
                                    <td class="center-align">
                                        <a href="{{ url($page['path']) }}" target="_blank" title="Abrir página" style="color: #334155;">
                                            <i class="material-icons">open_in_new</i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- TAB 2: LISTADO DE INMUEBLES -->
            <div id="tab-properties" class="cmi-dt-panel">
                <table id="listado-inmuebles" class="cmi-dt-table display hover">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Estado</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Estrato</th>
                            <th>Zona</th>
                            <th>País</th>
                            <th>Departamento</th>
                            <th>Ciudad</th>
                            <th>Barrio</th>
                            <th class="center-align">Activo</th>
                            <th class="center-align">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($properties as $property)
                            @php
                                $propIsDual = method_exists($property, 'isDualOperation') && $property->isDualOperation();
                                $propPriceNum = ($property->sale_price != 0 && ($propIsDual || (method_exists($property, 'isSaleOperation') && $property->isSaleOperation())))
                                    ? (float) $property->sale_price
                                    : (($property->rental_price != 0) ? (float) $property->rental_price : (float) $property->sale_price);
                                $propPriceFmt = method_exists($property, 'formattedPriceSummary')
                                    ? $property->formattedPriceSummary('auto')
                                    : (($property->rental_price != 0) ? '$' . $property->money_rental_price() : '$' . $property->money_sale_price());
                            @endphp
                            <tr>
                                <td><strong>{{ $property->code }}</strong></td>
                                <td>
                                    @if($propIsDual)
                                        <span class="cmi-badge-pill" style="background:linear-gradient(135deg,#0369a1,#15803d);color:#fff;">★ {{ optional($property->status)->name ?: 'Vendo y Arriendo' }}</span>
                                    @else
                                        {{ optional($property->status)->name ?: '—' }}
                                    @endif
                                </td>
                                <td>{{ optional($property->category)->name ?: '—' }}</td>
                                <td data-order="{{ $propPriceNum }}" style="white-space: nowrap;"><strong>{{ $propPriceFmt }}</strong></td>
                                <td>{{ optional($property->stratum)->name ?: '—' }}</td>
                                <td>{{ optional($property->zone)->name ?: '—' }}</td>
                                <td>{{ optional($property->country)->country_name ?: '—' }}</td>
                                <td>{{ optional($property->state)->state_name ?: '—' }}</td>
                                <td>{{ optional($property->city)->city_name ?: '—' }}</td>
                                <td>{{ optional($property->neighborhood)->neighborhood_name ?: '—' }}</td>
                                <td class="center-align">
                                    @if($property->active == 'Si')
                                        <span class="cmi-badge-pill" style="background: #dcfce7; color: #15803d;">Si</span>
                                    @else
                                        <span class="cmi-badge-pill" style="background: #fee2e2; color: #b91c1c;">No</span>
                                    @endif
                                </td>
                                <td class="center-align">
                                    <a href="{{ route('backoffice.property.show', $property) }}" title="Ver inmueble" style="color: #15803d;">
                                        <i class="material-icons">remove_red_eye</i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- TAB 3: LISTADO DE USUARIOS -->
            <div id="tab-users" class="cmi-dt-panel">
                <table id="listado-usuarios" class="cmi-dt-table display hover">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Documento</th>
                            <th>Dirección</th>
                            <th>País</th>
                            <th>Departamento</th>
                            <th>Ciudad</th>
                            <th>Barrio</th>
                            <th class="center-align">Activo</th>
                            <th class="center-align">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $listUser)
                            <tr>
                                <td><strong>{{ $listUser->code }}</strong></td>
                                <td>{{ $listUser->fullname }}</td>
                                <td>{{ $listUser->email }}</td>
                                <td>{{ $listUser->phone ?: '—' }}</td>
                                <td>{{ $listUser->document ?: '—' }}</td>
                                <td>{{ $listUser->fulladdress ?: '—' }}</td>
                                <td>{{ optional($listUser->country)->country_name ?: '—' }}</td>
                                <td>{{ optional($listUser->state)->state_name ?: '—' }}</td>
                                <td>{{ optional($listUser->city)->city_name ?: '—' }}</td>
                                <td>{{ optional($listUser->neighborhood)->neighborhood_name ?: '—' }}</td>
                                <td class="center-align">
                                    @if($listUser->active == 'Si')
                                        <span class="cmi-badge-pill" style="background: #dcfce7; color: #15803d;">Si</span>
                                    @else
                                        <span class="cmi-badge-pill" style="background: #fee2e2; color: #b91c1c;">No</span>
                                    @endif
                                </td>
                                <td class="center-align">
                                    <a href="{{ route('backoffice.user.show', $listUser) }}" title="Ver usuario" style="color: #1565c0;">
                                        <i class="material-icons">remove_red_eye</i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 6. AGENTES INMOBILIARIOS RECIENTES -->
        @if(isset($recentAgents) && $recentAgents->count() > 0)
            <div class="cmi-dash-card">
                <div class="cmi-dash-card-header">
                    <div class="cmi-dash-card-title-group">
                        <div class="cmi-dash-icon-pill" style="background: #e8f5e9; color: #2e7d32;">
                            <i class="material-icons">supervisor_account</i>
                        </div>
                        <div>
                            <h6 class="cmi-dash-card-title">Agentes Inmobiliarios Recientes</h6>
                            <p class="cmi-dash-card-subtitle">Últimos agentes activos registrados en la plataforma</p>
                        </div>
                    </div>
                    <a href="{{ route('backoffice.user.index') }}" class="btn-flat btn-small" style="color: #2e7d32; font-weight: 600; text-transform: none;">
                        Ver todos los usuarios →
                    </a>
                </div>
                <div class="cmi-agents-grid">
                    @foreach ($recentAgents as $recentAgent)
                        <div class="cmi-agent-card">
                            <img src="{{ $recentAgent->photo ? url('images/users/photos/' . $recentAgent->photo) : url('images/users/photos/photo_default.jpg') }}"
                                 alt="{{ $recentAgent->fullname }}">
                            <div style="min-width: 0; flex: 1;">
                                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $recentAgent->fullname }}
                                </div>
                                <div style="font-size: 11.5px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $recentAgent->email }}
                                </div>
                                <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">
                                    {{ $recentAgent->createdData() }}
                                </div>
                            </div>
                            <a href="{{ route('backoffice.user.show', $recentAgent) }}" title="Ver perfil" style="color: #6EB04F;">
                                <i class="material-icons">chevron_right</i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
@endsection

@section('foot')
    @php
        $__rdFoot = $roleDashboard ?? [];
        $__rdFootChart = $__rdFoot['chart'] ?? null;
        $__rdNeedPropCharts = !empty($__rdFoot['show_property_charts']);
        $__rdNeedGa4 = !empty($__rdFoot['show_ga4']);
        $__rdIsExec = (($__rdFoot['dashboard_mode'] ?? 'executive') === 'executive');
    @endphp
    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/chartjs/chart.min.js') }}"></script>
    @if($__rdIsExec)
    <script type="text/javascript" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    @endif

    <script>
        $(document).ready(function () {
            // Confirmación rápida de lectura desde el Widget del Dashboard
            $('body').on('click', '.btn-dash-confirm-read', function () {
                var btn = $(this);
                var item = btn.closest('.cmi-dash-notif-item');
                btn.prop('disabled', true);
                $.ajax({
                    url: btn.data('url'),
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (resp) {
                        if (resp && resp.success) {
                            item.removeClass('unread').addClass('read');
                            item.css('border-left-color', '#cbd5e1');
                            item.find('.dash-notif-status')
                                .css({ background: '#dcfce7', color: '#15803d' })
                                .text('✓ Confirmada');
                            btn.remove();
                            if (typeof window.cmiUpdateNotificationBadges === 'function') {
                                window.cmiUpdateNotificationBadges(resp.unread_count);
                            }
                            if (typeof M !== 'undefined' && M.toast) {
                                M.toast({ html: 'Lectura confirmada', classes: 'green darken-1' });
                            }
                        }
                    },
                    error: function () {
                        btn.prop('disabled', false);
                    }
                });
            });

            @if(!empty($__rdFootChart))
            // === GRÁFICA DEDICADA DEL ROL (CONTADOR / ABOGADO) ===
            var roleChartCfg = @json($__rdFootChart);
            if (document.getElementById('roleCustomChart') && roleChartCfg) {
                var rCtx = document.getElementById('roleCustomChart').getContext('2d');
                var isDoughnut = roleChartCfg.type === 'doughnut';
                new Chart(rCtx, {
                    type: isDoughnut ? 'doughnut' : 'bar',
                    data: {
                        labels: roleChartCfg.labels || [],
                        datasets: [{
                            label: roleChartCfg.title || 'Registros',
                            data: roleChartCfg.data || [],
                            backgroundColor: roleChartCfg.colors || ['#15803d', '#0284c7', '#7c3aed', '#d97706', '#0f766e'],
                            borderWidth: isDoughnut ? 2 : 1,
                            borderColor: isDoughnut ? '#ffffff' : 'rgba(15, 23, 42, 0.15)'
                        }]
                    },
                    options: isDoughnut ? {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutoutPercentage: 64,
                        legend: { position: 'bottom' }
                    } : {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: { display: false },
                        scales: {
                            yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 }, gridLines: { color: 'rgba(148, 163, 184, 0.18)' } }],
                            xAxes: [{ gridLines: { display: false } }]
                        }
                    }
                });
            }
            @endif

            @if($__rdNeedPropCharts)
            var statusLabels = {!! $statusLabels !!};
            var statusData = {!! $statusData !!};
            var categoryLabels = {!! $categoryLabels !!};
            var categoryData = {!! $categoryData !!};

            if (document.getElementById('categoryChart')) {
                var ctxCategory = document.getElementById('categoryChart').getContext('2d');
                new Chart(ctxCategory, {
                    type: 'bar',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            label: 'Cantidad de Inmuebles',
                            data: categoryData,
                            backgroundColor: 'rgba(110, 176, 79, 0.82)',
                            borderColor: 'rgba(46, 125, 50, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: { display: false },
                        scales: {
                            yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 }, gridLines: { color: 'rgba(148, 163, 184, 0.18)' } }],
                            xAxes: [{ gridLines: { display: false } }]
                        }
                    }
                });
            }

            if (document.getElementById('statusChart')) {
                var ctxStatus = document.getElementById('statusChart').getContext('2d');
                new Chart(ctxStatus, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusData,
                            backgroundColor: ['#4CAF50', '#FF9800', '#2196F3', '#F44336', '#9C27B0', '#009688'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutoutPercentage: 68,
                        legend: { position: 'bottom' }
                    }
                });
            }
            @endif

            @if($__rdNeedGa4)
            var gaDeviceLabels = {!! isset($gaDeviceLabels) ? $gaDeviceLabels : '[]' !!};
            var gaDeviceData = {!! isset($gaDeviceData) ? $gaDeviceData : '[]' !!};
            if (document.getElementById('gaDeviceChart') && gaDeviceLabels.length > 0) {
                var ctxGaDevice = document.getElementById('gaDeviceChart').getContext('2d');
                new Chart(ctxGaDevice, {
                    type: 'doughnut',
                    data: {
                        labels: gaDeviceLabels,
                        datasets: [{
                            data: gaDeviceData,
                            backgroundColor: ['#2196F3', '#6EB04F', '#FF9800', '#8B5CF6'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutoutPercentage: 68,
                        legend: { position: 'bottom' }
                    }
                });
            } else if (document.getElementById('gaDeviceChart')) {
                $('#gaDeviceChart').parent().html('<p class="center-align grey-text" style="padding-top: 80px;">Sin datos de dispositivos disponibles en GA4.</p>');
            }
            @endif

            @if($__rdIsExec)
            @php
                $__execProdChart = $__rdFoot['executive_report']['top_chart'] ?? ['labels' => [], 'data' => []];
            @endphp
            var execProdChartCfg = @json($__execProdChart);
            if (document.getElementById('execProductivityChart') && execProdChartCfg && (execProdChartCfg.labels || []).length > 0) {
                var epCtx = document.getElementById('execProductivityChart').getContext('2d');
                new Chart(epCtx, {
                    type: 'horizontalBar',
                    data: {
                        labels: execProdChartCfg.labels,
                        datasets: [{
                            label: 'Gestiones Realizadas',
                            data: execProdChartCfg.data,
                            backgroundColor: 'rgba(21, 128, 61, 0.85)',
                            borderColor: '#14532d',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: { display: false },
                        scales: {
                            xAxes: [{ ticks: { beginAtZero: true, stepSize: 1 }, gridLines: { color: 'rgba(148, 163, 184, 0.18)' } }],
                            yAxes: [{ gridLines: { display: false } }]
                        }
                    }
                });
            }

            // === DATATABLES UNIFICADOS POR PESTAÑAS ===
            var dtSpanishUrl = "{{ asset('assets/backoffice/js/scripts/es_es.json') }}";
            var dtInstances = {};

            function initDataTable(tabId) {
                if (!$.fn.DataTable) return;

                if (tabId === 'tab-ga-pages' && !dtInstances.gaPages && $('#ga-pages-table').length) {
                    dtInstances.gaPages = $('#ga-pages-table').DataTable({
                        pageLength: 10,
                        lengthMenu: [[10, 15, 25, 50, 100], ['10', '15', '25', '50', '100']],
                        order: [[2, 'desc']],
                        scrollX: true,
                        dom: 'Blfrtip',
                        buttons: [
                            { extend: 'excelHtml5', text: 'Excel', className: 'dt-button' },
                            { extend: 'print', text: 'Imprimir', className: 'dt-button' }
                        ],
                        language: { url: dtSpanishUrl },
                        columnDefs: [{ orderable: false, targets: [3] }]
                    });
                }

                if (tabId === 'tab-properties' && !dtInstances.properties && $('#listado-inmuebles').length) {
                    dtInstances.properties = $('#listado-inmuebles').DataTable({
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, 100, -1], ['10', '25', '50', '100', 'Todos']],
                        order: [[0, 'desc']],
                        scrollX: true,
                        dom: 'Blfrtip',
                        buttons: [
                            { extend: 'excelHtml5', text: 'Excel', className: 'dt-button' },
                            { extend: 'print', text: 'Imprimir', className: 'dt-button' },
                            { extend: 'colvis', text: 'Columnas', className: 'dt-button' }
                        ],
                        language: { url: dtSpanishUrl },
                        columnDefs: [{ orderable: false, targets: [11] }]
                    });
                }

                if (tabId === 'tab-users' && !dtInstances.users && $('#listado-usuarios').length) {
                    dtInstances.users = $('#listado-usuarios').DataTable({
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, 100, -1], ['10', '25', '50', '100', 'Todos']],
                        order: [[0, 'desc']],
                        scrollX: true,
                        dom: 'Blfrtip',
                        buttons: [
                            { extend: 'excelHtml5', text: 'Excel', className: 'dt-button' },
                            { extend: 'print', text: 'Imprimir', className: 'dt-button' },
                            { extend: 'colvis', text: 'Columnas', className: 'dt-button' }
                        ],
                        language: { url: dtSpanishUrl },
                        columnDefs: [{ orderable: false, targets: [11] }]
                    });
                }

                // Ajustar anchos al mostrar pestaña
                setTimeout(function () {
                    Object.keys(dtInstances).forEach(function (k) {
                        if (dtInstances[k]) {
                            dtInstances[k].columns.adjust();
                        }
                    });
                }, 40);
            }

            // Inicializar primera pestaña (GA4) al cargar
            initDataTable('tab-ga-pages');

            // Cambio de pestañas
            $('.cmi-dt-tab-btn').on('click', function () {
                var target = $(this).data('tab');
                $('.cmi-dt-tab-btn').removeClass('active');
                $(this).addClass('active');
                $('.cmi-dt-panel').removeClass('active');
                $('#' + target).addClass('active');
                initDataTable(target);
            });
            @endif
        });
    </script>
@endsection
