@extends('theme.backoffice.layouts.admin')

@section('title', 'Usuario: ' . $user->fullname)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        /* === Centro de Registros y Gestión 360° del Usuario === */
        .cmi-kpi-box.is-clickable {
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .cmi-kpi-box.is-clickable:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
            border-color: #86efac;
        }
        .cmi-ua-card {
            margin-top: 22px;
            border-radius: 16px !important;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .05) !important;
            overflow: hidden;
        }
        .cmi-ua-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 18px 22px;
            background: linear-gradient(135deg, #0f3d1e 0%, #14532d 55%, #166534 100%);
            color: #ffffff;
        }
        .cmi-ua-header-title {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }
        .cmi-ua-header-ico {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .15);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
        }
        .cmi-ua-header h5 {
            margin: 0;
            font-size: 1.12rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
        }
        .cmi-ua-header p {
            margin: 3px 0 0;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, .86);
        }
        .cmi-ua-header-tools {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .cmi-ua-total-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .28);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .cmi-ua-search-wrap {
            position: relative;
            min-width: 240px;
            max-width: 320px;
            width: 100%;
        }
        .cmi-ua-search-wrap .cmi-ua-s-ico {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #64748b;
            pointer-events: none;
        }
        input.cmi-ua-search-input {
            width: 100% !important;
            height: 38px !important;
            line-height: 38px !important;
            margin: 0 !important;
            padding: 0 34px 0 36px !important;
            border: 1px solid rgba(255, 255, 255, .25) !important;
            border-radius: 10px !important;
            background: #ffffff !important;
            color: #0f172a !important;
            font-size: 0.84rem !important;
            box-shadow: none !important;
            box-sizing: border-box !important;
        }
        input.cmi-ua-search-input:focus {
            border-color: #86efac !important;
            box-shadow: 0 0 0 3px rgba(134, 239, 172, .35) !important;
        }
        .cmi-ua-search-clear {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            display: none;
            padding: 2px;
            line-height: 1;
        }
        .cmi-ua-search-clear.is-visible {
            display: inline-flex;
        }

        /* Pestañas de navegación */
        .cmi-ua-tabs-bar {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 8px;
            padding: 12px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
        }
        .cmi-ua-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-size: 0.81rem;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: all .16s ease;
            flex-shrink: 0;
        }
        .cmi-ua-tab-btn i.material-icons {
            font-size: 17px;
            color: inherit;
        }
        .cmi-ua-tab-btn:hover {
            border-color: #15803d;
            background: #f0fdf4;
            color: #14532d;
        }
        .cmi-ua-tab-btn.is-active {
            background: #14532d;
            border-color: #14532d;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(20, 83, 45, .24);
        }
        .cmi-ua-tab-cnt {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            background: #e2e8f0;
            color: #334155;
        }
        .cmi-ua-tab-cnt.has-items {
            background: #dcfce7;
            color: #14532d;
        }
        .cmi-ua-tab-btn.is-active .cmi-ua-tab-cnt {
            background: rgba(255, 255, 255, .24);
            color: #ffffff;
        }

        .cmi-ua-body {
            padding: 20px 22px;
            background: #ffffff;
        }
        .cmi-ua-panel {
            display: none;
        }
        .cmi-ua-panel.is-active {
            display: block;
        }

        /* Resumen general: matriz de 23 módulos */
        .cmi-ua-section-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }
        .cmi-ua-section-bar h6 {
            margin: 0;
            font-size: 0.94rem;
            font-weight: 800;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .cmi-ua-filter-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .cmi-ua-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s ease;
        }
        .cmi-ua-chip:hover {
            border-color: #15803d;
            color: #14532d;
        }
        .cmi-ua-chip.is-active {
            background: #14532d;
            border-color: #14532d;
            color: #ffffff;
        }

        .cmi-ua-mod-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
            gap: 11px;
            margin-bottom: 24px;
        }
        .cmi-ua-mod-card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 13px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            text-align: left;
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }
        .cmi-ua-mod-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, .07);
            border-color: #86efac;
        }
        .cmi-ua-mod-card.is-empty {
            background: #f8fafc;
            opacity: .72;
        }
        .cmi-ua-mod-card.is-empty:hover {
            opacity: 1;
        }
        .cmi-ua-mod-card.is-hidden {
            display: none !important;
        }
        .cmi-ua-mod-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            flex-shrink: 0;
        }
        .cmi-ua-mod-ico i.material-icons {
            font-size: 20px;
        }
        .cmi-ua-mod-info {
            min-width: 0;
            flex: 1;
        }
        .cmi-ua-mod-name {
            font-size: 0.79rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cmi-ua-mod-sub {
            font-size: 0.71rem;
            color: #64748b;
            margin-top: 2px;
        }
        .cmi-ua-mod-val {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
            min-width: 28px;
            text-align: right;
            flex-shrink: 0;
        }
        .cmi-ua-mod-card.is-empty .cmi-ua-mod-val {
            color: #94a3b8;
        }

        /* Tabla responsiva de registros */
        .cmi-ua-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            -webkit-overflow-scrolling: touch;
        }
        table.cmi-ua-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            min-width: 720px;
        }
        table.cmi-ua-table thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
            padding: 11px 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            white-space: nowrap;
        }
        table.cmi-ua-table tbody td {
            padding: 12px 13px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            font-size: 0.84rem;
            color: #1e293b;
        }
        table.cmi-ua-table tbody tr:last-child td {
            border-bottom: none;
        }
        table.cmi-ua-table tbody tr:hover {
            background: #f8fafc;
        }
        table.cmi-ua-table tbody tr.is-hidden {
            display: none !important;
        }

        .cmi-ua-mod-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 8px;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .cmi-ua-mod-pill i.material-icons {
            font-size: 14px;
            color: #ffffff;
        }

        .cmi-ua-rec-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 240px;
        }
        .cmi-ua-prop-thumb {
            width: 64px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
            background: #f1f5f9;
        }
        .cmi-ua-rec-title {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
            font-size: 0.85rem;
        }
        .cmi-ua-rec-code {
            display: inline-block;
            font-size: 0.71rem;
            font-weight: 800;
            color: #14532d;
            background: #dcfce7;
            padding: 1px 6px;
            border-radius: 5px;
            margin-right: 5px;
        }
        .cmi-ua-rec-sub {
            font-size: 0.76rem;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.35;
        }

        .cmi-ua-roles-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }
        .cmi-ua-role-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 0.71rem;
            font-weight: 700;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #c7d2fe;
            white-space: nowrap;
        }
        .cmi-ua-role-badge.is-agent { background: #dcfce7; color: #14532d; border-color: #bbf7d0; }
        .cmi-ua-role-badge.is-owner { background: #fef3c7; color: #92400e; border-color: #fde68a; }
        .cmi-ua-role-badge.is-creator { background: #dbeafe; color: #1e40af; border-color: #bfdbfe; }
        .cmi-ua-role-badge.is-signer { background: #ccfbf1; color: #115e59; border-color: #99f6e4; }

        .cmi-ua-status {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            white-space: nowrap;
        }
        .cmi-ua-status.is-green { background: #dcfce7; color: #14532d; }
        .cmi-ua-status.is-amber { background: #fef3c7; color: #92400e; }
        .cmi-ua-status.is-red { background: #fee2e2; color: #991b1b; }
        .cmi-ua-status.is-blue { background: #dbeafe; color: #1e40af; }

        .cmi-ua-actions {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }
        a.cmi-ua-btn {
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px;
            padding: 5px 10px !important;
            border-radius: 7px !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            text-decoration: none !important;
            line-height: 1.2 !important;
            transition: opacity .15s ease, transform .15s ease;
        }
        a.cmi-ua-btn:hover {
            opacity: .9;
            transform: translateY(-1px);
        }
        a.cmi-ua-btn i.material-icons {
            font-size: 14px !important;
            line-height: 1 !important;
        }
        a.cmi-ua-btn.is-view {
            background: #15803d !important;
            color: #ffffff !important;
        }
        a.cmi-ua-btn.is-edit {
            background: #1d4ed8 !important;
            color: #ffffff !important;
        }
        a.cmi-ua-btn.is-web {
            background: #0f172a !important;
            color: #ffffff !important;
        }

        .cmi-ua-empty {
            text-align: center;
            padding: 36px 18px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            color: #475569;
        }
        .cmi-ua-empty i.material-icons {
            font-size: 40px;
            color: #94a3b8;
            display: block;
            margin-bottom: 8px;
        }
        .cmi-ua-empty h6 {
            margin: 0 0 4px;
            font-weight: 800;
            color: #1e293b;
            font-size: 0.94rem;
        }
        .cmi-ua-empty p {
            margin: 0;
            font-size: 0.82rem;
            color: #64748b;
        }

        .cmi-ua-no-match {
            display: none;
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 0.84rem;
            background: #f8fafc;
            border-radius: 10px;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .cmi-ua-header {
                padding: 15px 14px;
            }
            .cmi-ua-body {
                padding: 14px;
            }
            .cmi-ua-search-wrap {
                max-width: 100%;
                min-width: 100%;
            }
            .cmi-ua-mod-grid {
                grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
            }
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">{{ $user->fullname }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.edit', $user) }}">Editar</a></li>
    @if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
        <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_role', $user) }}">Asignar roles</a></li>
        <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_permission', $user) }}">Asignar permisos</a></li>
        <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_position', $user) }}">Asignar cargos</a></li>
        <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_speciality', $user) }}">Asignar especialidades</a></li>
    @endif
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.carnet', $user) }}" target="_blank">Carnet PDF</a></li>
@endsection

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->has_role(config('app.administrador_role'));
    $photoUrl = !empty($user->photo) ? url('images/users/photos/' . $user->photo) : url('images/users/photos/photo_default.jpg');
    $fallbackPhoto = url('images/users/photos/photo_default.jpg');
    $fallbackPropImg = url('properties/images/main_photo/image_default.png');

    $ua = $userActivity ?? [
        'grand_total' => 0,
        'active_modules_count' => 0,
        'total_modules_count' => 23,
        'properties_total' => $propertiesCount ?? 0,
        'properties_active' => $activePropertiesCount ?? 0,
        'juridica_total' => 0,
        'contenidos_crm_total' => 0,
        'tabs' => [],
        'breakdown' => [],
        'recent_timeline' => [],
    ];
    $uaTabs = $ua['tabs'] ?? [];
    $uaBreakdown = $ua['breakdown'] ?? [];
    $uaTimeline = $ua['recent_timeline'] ?? [];

    $heroActions = [
        ['url' => route('backoffice.user.edit', $user), 'label' => 'Editar Usuario', 'icon' => 'edit', 'primary' => true],
        ['url' => route('backoffice.user.carnet', $user), 'label' => 'Carnet PDF', 'icon' => 'contact_mail', 'blank' => true],
    ];
    if (!$user->deleted_at && $user->active === 'Si' && $user->roles->contains('slug', config('app.agente_role'))) {
        $heroActions[] = ['url' => url('detalle-de-agente/' . ($user->slug ?: $user->id)), 'label' => 'Perfil Web Agente', 'icon' => 'public', 'blank' => true];
    }
    $heroActions[] = ['url' => route('backoffice.user.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'];

    $roleClassFn = function (string $roleLabel): string {
        $r = mb_strtolower($roleLabel, 'UTF-8');
        if (str_contains($r, 'agente') || str_contains($r, 'responsable')) return 'is-agent';
        if (str_contains($r, 'propietario') || str_contains($r, 'arrendador') || str_contains($r, 'gerente')) return 'is-owner';
        if (str_contains($r, 'creador') || str_contains($r, 'autor') || str_contains($r, 'registr')) return 'is-creator';
        if (str_contains($r, 'firmante')) return 'is-signer';
        return '';
    };
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'person',
        'title' => $user->fullname ?: trim($user->name . ' ' . $user->last_name),
        'subtitle' => 'Documento: ' . ($user->document ?: 'Sin documento') . ' · Correo: ' . ($user->email ?: 'Sin correo'),
        'actions' => $heroActions,
    ])

    @if($isAdmin)
    <div class="cmi-subnav-tabs">
        <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-subnav-tab is-active"><i class="material-icons">person</i> Ficha General</a>
        <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-subnav-tab"><i class="material-icons">security</i> Roles ({{ $user->roles->count() }})</a>
        <a href="{{ route('backoffice.user.assign_permission', $user) }}" class="cmi-subnav-tab"><i class="material-icons">vpn_key</i> Permisos ({{ $user->permissions->count() }})</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="cmi-subnav-tab"><i class="material-icons">work</i> Cargos ({{ $user->positions->count() }})</a>
        <a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="cmi-subnav-tab"><i class="material-icons">school</i> Especialidades ({{ $user->specialities->count() }})</a>
    </div>
    @endif

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box is-clickable" onclick="cmiUaJump('resumen')">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">analytics</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $ua['grand_total'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Registros Gestionados ({{ $ua['active_modules_count'] ?? 0 }}/{{ $ua['total_modules_count'] ?? 23 }} módulos)</div>
            </div>
        </div>
        <div class="cmi-kpi-box is-clickable" onclick="cmiUaJump('inmuebles')">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">domain</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $ua['properties_total'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Inmuebles Relacionados ({{ $ua['properties_active'] ?? 0 }} activos)</div>
            </div>
        </div>
        <div class="cmi-kpi-box is-clickable" onclick="cmiUaJump('juridica')">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">gavel</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $ua['juridica_total'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Contratos, Firmas e Inventarios</div>
            </div>
        </div>
        <div class="cmi-kpi-box is-clickable" onclick="cmiUaJump('contenidos')">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">hub</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $ua['contenidos_crm_total'] ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Noticias, Servicios, FAQ, Pagos y CRM</div>
            </div>
        </div>
    </div>

    <div class="cmi-detail-grid">
        {{-- Columna lateral: Avatar y Resumen --}}
        <div class="card">
            <div class="card-content" style="text-align:center;">
                <img src="{{ $photoUrl }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" alt="{{ $user->fullname }}" class="cmi-avatar-lg" style="margin:0 auto 12px;display:block;">
                <h6 style="margin:0;font-weight:800;color:#0f172a;">{{ $user->fullname }}</h6>
                <p class="cmi-muted" style="margin:4px 0 12px;font-size:0.84rem;">ID #{{ $user->id }} @if($user->code) · Cód. {{ $user->code }} @endif</p>

                <div style="margin-bottom:14px;">
                    @if($user->deleted_at)
                        <span class="cmi-badge-red">En Papelera</span>
                    @elseif($user->active === 'Si')
                        <span class="cmi-badge-green">Cuenta Activa</span>
                    @else
                        <span class="cmi-badge-amber">Cuenta Inactiva</span>
                    @endif
                    @if($user->email_verified_at)
                        <span class="cmi-badge-blue">Email Verificado</span>
                    @else
                        <span class="cmi-badge-slate">Sin Verificar</span>
                    @endif
                </div>

                @if($isAdmin)
                <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px;">
                    <button type="button"
                            class="botonTransferirAutoria"
                            data-id="{{ $user->id }}"
                            data-slug="{{ $user->slug ?: $user->id }}"
                            data-fullname="{{ $user->fullname ?: trim($user->name . ' ' . $user->last_name) }}"
                            data-deleted="{{ $user->deleted_at ? '1' : '0' }}"
                            style="display:inline-flex;align-items:center;justify-content:center;gap:6px;width:100%;padding:9px 12px;border-radius:10px;border:1px solid #bbf7d0;background:#f0fdf4;color:#14532d;font-size:12.5px;font-weight:700;cursor:pointer;">
                        <i class="material-icons" style="font-size:17px;">swap_horiz</i> Delegar / Transferir Autoría
                    </button>
                    @if(!$user->deleted_at && (int) $user->id !== (int) auth()->id() && (int) $user->id !== \App\Services\UserAuthorityTransferService::DEFAULT_AUTHORITY_USER_ID)
                        <button type="button"
                                class="botonEliminar"
                                data-id="{{ $user->id }}"
                                data-slug="{{ $user->slug ?: $user->id }}"
                                data-fullname="{{ $user->fullname ?: trim($user->name . ' ' . $user->last_name) }}"
                                data-redirect="{{ route('backoffice.user.index') }}"
                                style="display:inline-flex;align-items:center;justify-content:center;gap:6px;width:100%;padding:9px 12px;border-radius:10px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b;font-size:12.5px;font-weight:700;cursor:pointer;">
                            <i class="material-icons" style="font-size:17px;">delete</i> Eliminar (Delegar Autoría)
                        </button>
                    @endif
                </div>
                @endif

                <table class="cmi-kv-table" style="text-align:left;margin-top:12px;">
                    <tr><th>Registrado</th><td>{{ $user->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $user->updatedData() }}</td></tr>
                    @if($user->deleted_at)
                        <tr><th>Eliminado</th><td>{{ $user->deletedData() }}</td></tr>
                    @endif
                    <tr><th>Tipo Persona</th><td>{{ optional($user->typepeople)->name ?: 'Sin definir' }}</td></tr>
                    <tr><th>Género</th><td>{{ optional($user->gender)->name ?: 'Sin definir' }}</td></tr>
                    <tr><th>Nacimiento</th><td>{{ $user->happy() }} @if($user->dob) ({{ $user->age() }}) @endif</td></tr>
                </table>

                @php
                    $userQrFile = (!empty($user->qrcode) && is_file(public_path('images/users/qrcodes/' . $user->qrcode)))
                        ? url('images/users/qrcodes/' . $user->qrcode)
                        : \App\Support\BarcodeService::makeQrDataUri(url('detalle-de-agente/' . ($user->slug ?: $user->id)), 160);
                    $userBarcodeData = \App\Support\BarcodeService::resolveForUser($user);
                @endphp

                <div style="margin-top:16px;padding-top:14px;border-top:1px solid #f1f5f9;">
                    @if($userQrFile)
                        <div style="margin-bottom:14px;">
                            <small class="cmi-muted" style="display:block;margin-bottom:8px;font-weight:700;">Código QR del Perfil</small>
                            <img src="{{ $userQrFile }}" alt="QR {{ $user->fullname }}" style="width:130px;height:130px;border-radius:10px;border:1px solid #e2e8f0;padding:5px;background:#ffffff;">
                        </div>
                    @endif

                    @if(!empty($userBarcodeData['src']))
                        <div>
                            <small class="cmi-muted" style="display:block;margin-bottom:8px;font-weight:700;">Código de Barras (Code 128)</small>
                            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:8px;display:inline-block;max-width:100%;">
                                <img src="{{ $userBarcodeData['src'] }}" alt="Código de barras {{ $userBarcodeData['code'] }}" style="max-width:100%;height:auto;display:block;margin:0 auto;">
                            </div>
                            @if(!empty($userBarcodeData['url']))
                                <div style="margin-top:6px;">
                                    <a href="{{ $userBarcodeData['url'] }}" download="codigo-barras-{{ $userBarcodeData['code'] }}.png" style="font-size:0.75rem;font-weight:700;color:#15803d;text-decoration:none;">
                                        <i class="material-icons" style="font-size:14px;vertical-align:middle;">download</i> Descargar PNG
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Columna principal: Datos completos y Permisos/Roles reales --}}
        <div>
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">contact_mail</i>
                        <div>
                            <h6>Información Personal y Contacto</h6>
                            <p>Datos verificados de identificación, teléfono, correo y domicilio.</p>
                        </div>
                    </div>
                    <div class="cmi-form-grid cols-2">
                        <table class="cmi-kv-table">
                            <tr><th>Tipo Documento</th><td>{{ optional($user->typedocument)->name ?: 'No registrado' }}</td></tr>
                            <tr><th>Documento</th><td>{{ $user->document ?: 'No registrado' }}</td></tr>
                            <tr><th>Email Particular</th><td>@if($user->email)<a href="mailto:{{ $user->email }}" style="color:#1b5e20;">{{ $user->email }}</a>@else - @endif</td></tr>
                            <tr><th>Email Corporativo</th><td>@if($user->email_two)<a href="mailto:{{ $user->email_two }}" style="color:#1b5e20;">{{ $user->email_two }}</a>@else - @endif</td></tr>
                            <tr><th>Celular Particular</th><td>{{ $user->phone ?: '-' }} @if($user->is_whatsapp === 'Si')<span class="cmi-badge-green">WhatsApp</span>@endif</td></tr>
                            <tr><th>Celular Corporativo</th><td>{{ $user->phone_two ?: '-' }} @if($user->is_whatsapp_two === 'Si')<span class="cmi-badge-green">WhatsApp</span>@endif</td></tr>
                        </table>
                        <table class="cmi-kv-table">
                            <tr><th>País</th><td>{{ optional($user->country)->country_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Departamento</th><td>{{ optional($user->state)->state_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Ciudad</th><td>{{ optional($user->city)->city_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Barrio</th><td>{{ optional($user->neighborhood)->neighborhood_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Dirección</th><td>{{ $user->fulladdress ?: ($user->address ?: 'No registrada') }}</td></tr>
                            <tr><th>Código Postal</th><td>{{ $user->zipcode ?: '-' }}</td></tr>
                        </table>
                    </div>

                    @if(!empty(trim(strip_tags((string) $user->description))))
                        <div style="margin-top:16px;padding:12px 15px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;">
                            <small style="font-weight:700;color:#475569;display:block;margin-bottom:4px;">Biografía / Frase profesional</small>
                            <div style="color:#1e293b;font-size:0.88rem;">{!! $user->description !!}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Cuentas Bancarias Múltiples del Usuario --}}
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head" style="justify-content:space-between;flex-wrap:wrap;gap:10px;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <i class="material-icons">account_balance</i>
                            <div>
                                <h6>Cuentas Bancarias Registradas ({{ ($bankAccounts ?? collect())->count() }})</h6>
                                <p>Cuentas de abono, transferencia o billeteras digitales vinculadas a este usuario.</p>
                            </div>
                        </div>
                        <a href="{{ route('backoffice.user.edit', $user) }}#cmi-bank-accounts" class="cmi-ua-btn is-view" style="padding:7px 12px !important;">
                            <i class="material-icons">add_circle_outline</i> Gestionar Cuentas
                        </a>
                    </div>

                    @include('theme.backoffice.layouts.includes.bank-accounts-show-cards', [
                        'bankAccounts' => $bankAccounts ?? collect(),
                        'editUrl' => route('backoffice.user.edit', $user) . '#cmi-bank-accounts',
                        'defaultRouteName' => 'backoffice.user.bank_account_default',
                        'ownerRouteParam' => $user->slug ?: $user->id,
                    ])
                </div>
            </div>

            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">security</i>
                        <div>
                            <h6>Roles, Cargos, Especialidades y Permisos Asignados</h6>
                            <p>Control de acceso y perfil organizacional activo para este usuario.</p>
                        </div>
                    </div>

                    <div style="margin-bottom:14px;">
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Roles ({{ $user->roles->count() }}):</strong>
                        @forelse($user->roles as $role)
                            <a href="{{ route('backoffice.role.show', $role) }}" class="cmi-badge-purple" style="text-decoration:none;">{{ $role->name }}</a>
                        @empty
                            <span class="cmi-muted">Sin roles asignados</span>
                        @endforelse
                    </div>

                    <div style="margin-bottom:14px;">
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Cargos ({{ $user->positions->count() }}):</strong>
                        @forelse($user->positions as $pos)
                            <a href="{{ route('backoffice.position.show', $pos) }}" class="cmi-badge-green" style="text-decoration:none;">{{ $pos->name }}</a>
                        @empty
                            <span class="cmi-muted">Sin cargos asignados</span>
                        @endforelse
                    </div>

                    <div style="margin-bottom:14px;">
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Especialidades ({{ $user->specialities->count() }}):</strong>
                        @forelse($user->specialities as $spec)
                            <a href="{{ route('backoffice.speciality.show', $spec) }}" class="cmi-badge-amber" style="text-decoration:none;">{{ $spec->name }}</a>
                        @empty
                            <span class="cmi-muted">Sin especialidades asignadas</span>
                        @endforelse
                    </div>

                    <div>
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Permisos activos ({{ $user->permissions->count() }}):</strong>
                        @if($user->permissions->isNotEmpty())
                            <div style="max-height:175px;overflow-y:auto;padding:10px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;">
                                @foreach($user->permissions as $perm)
                                    <span class="cmi-badge-blue" title="{{ $perm->slug }}">{{ $perm->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <span class="cmi-muted">Sin permisos directos asignados</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         CENTRO DE REGISTROS Y GESTIÓN 360° DEL USUARIO
         ===================================================================== --}}
    <div id="cmi-user-activity" class="card cmi-ua-card">
        <div class="cmi-ua-header">
            <div class="cmi-ua-header-title">
                <span class="cmi-ua-header-ico"><i class="material-icons">folder_shared</i></span>
                <div>
                    <h5>Registros Realizados y Gestionados (Vista 360°)</h5>
                    <p>Inmuebles, contratos, firmas, inventarios, agenda, noticias, servicios, FAQ, glosario, encuestas, pagos, recibos y CRM asociados a {{ $user->fullname }}.</p>
                </div>
            </div>
            <div class="cmi-ua-header-tools">
                <span class="cmi-ua-total-pill">
                    <i class="material-icons" style="font-size:15px;">layers</i>
                    {{ $ua['grand_total'] ?? 0 }} registros totales
                </span>
                <div class="cmi-ua-search-wrap">
                    <i class="material-icons cmi-ua-s-ico">search</i>
                    <input type="text" id="cmiUaSearch" class="cmi-ua-search-input browser-default" placeholder="Buscar por título, código, rol o módulo..." autocomplete="off">
                    <button type="button" id="cmiUaSearchClear" class="cmi-ua-search-clear" title="Limpiar búsqueda">
                        <i class="material-icons" style="font-size:17px;">close</i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Barra de Pestañas --}}
        <div class="cmi-ua-tabs-bar" role="tablist">
            <button type="button" class="cmi-ua-tab-btn is-active" data-ua-tab="resumen" role="tab" aria-selected="true">
                <i class="material-icons">dashboard</i>
                <span>Resumen General</span>
                <span class="cmi-ua-tab-cnt {{ ($ua['grand_total'] ?? 0) > 0 ? 'has-items' : '' }}">{{ $ua['grand_total'] ?? 0 }}</span>
            </button>
            @foreach($uaTabs as $tabKey => $tab)
                <button type="button" class="cmi-ua-tab-btn" data-ua-tab="{{ $tabKey }}" role="tab" aria-selected="false">
                    <i class="material-icons">{{ $tab['icon'] ?? 'folder' }}</i>
                    <span>{{ $tab['label'] ?? ucfirst($tabKey) }}</span>
                    <span class="cmi-ua-tab-cnt {{ ($tab['total'] ?? 0) > 0 ? 'has-items' : '' }}">{{ $tab['total'] ?? 0 }}</span>
                </button>
            @endforeach
        </div>

        <div class="cmi-ua-body">
            {{-- PANEL 0: RESUMEN GENERAL --}}
            <div class="cmi-ua-panel is-active" data-ua-panel="resumen">
                <div class="cmi-ua-section-bar">
                    <h6><i class="material-icons" style="font-size:19px;color:#15803d;">apps</i> Cobertura por Módulo ({{ $ua['active_modules_count'] ?? 0 }} con registros de {{ $ua['total_modules_count'] ?? 23 }})</h6>
                    <div class="cmi-ua-filter-chips">
                        <button type="button" class="cmi-ua-chip is-active" data-mod-mode="all">Todos ({{ count($uaBreakdown) }})</button>
                        <button type="button" class="cmi-ua-chip" data-mod-mode="active">Solo con registros ({{ $ua['active_modules_count'] ?? 0 }})</button>
                    </div>
                </div>

                <div class="cmi-ua-mod-grid" id="cmiUaBreakdownGrid">
                    @foreach($uaBreakdown as $mod)
                        @php $cnt = (int) ($mod['count'] ?? 0); @endphp
                        <button type="button"
                                class="cmi-ua-mod-card {{ $cnt === 0 ? 'is-empty' : '' }}"
                                data-has-count="{{ $cnt > 0 ? '1' : '0' }}"
                                data-jump-tab="{{ $mod['tab'] }}"
                                data-jump-mod="{{ $mod['module'] ?? '' }}"
                                title="Clic para ver {{ $mod['label'] }}">
                            <span class="cmi-ua-mod-ico" style="background:{{ $mod['color'] ?? '#15803d' }};">
                                <i class="material-icons">{{ $mod['icon'] ?? 'folder' }}</i>
                            </span>
                            <span class="cmi-ua-mod-info">
                                <span class="cmi-ua-mod-name" style="display:block;">{{ $mod['label'] }}</span>
                                <span class="cmi-ua-mod-sub" style="display:block;">
                                    @if(isset($mod['active']) && $cnt > 0)
                                        {{ $mod['active'] }} activos · Ver listado
                                    @elseif($cnt > 0)
                                        Ver registros →
                                    @else
                                        Sin registros aún
                                    @endif
                                </span>
                            </span>
                            <span class="cmi-ua-mod-val">{{ $cnt }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="cmi-ua-section-bar" style="margin-top:6px;">
                    <h6><i class="material-icons" style="font-size:19px;color:#0369a1;">history</i> Actividad Reciente Consolidada ({{ count($uaTimeline) }})</h6>
                </div>

                @if(!empty($uaTimeline))
                    <div class="cmi-ua-table-wrap">
                        <table class="cmi-ua-table">
                            <thead>
                                <tr>
                                    <th>Módulo</th>
                                    <th>Registro / Detalle</th>
                                    <th>Rol / Relación</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th style="text-align:right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($uaTimeline as $item)
                                    @php
                                        $searchHaystack = mb_strtolower(implode(' ', [
                                            $item['module'] ?? '',
                                            $item['code'] ?? '',
                                            $item['title'] ?? '',
                                            $item['subtitle'] ?? '',
                                            implode(' ', $item['roles'] ?? []),
                                            $item['status_label'] ?? '',
                                        ]), 'UTF-8');
                                    @endphp
                                    <tr class="cmi-ua-row" data-search="{{ $searchHaystack }}" data-module="{{ $item['module'] ?? '' }}">
                                        <td>
                                            <span class="cmi-ua-mod-pill" style="background:{{ $item['module_color'] ?? '#15803d' }};">
                                                <i class="material-icons">{{ $item['module_icon'] ?? 'folder' }}</i>
                                                {{ $item['module'] ?? 'Registro' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="cmi-ua-rec-cell">
                                                @if(!empty($item['thumb']))
                                                    <img src="{{ $item['thumb'] }}" onerror="this.onerror=null;this.src='{{ $fallbackPropImg }}';" alt="" class="cmi-ua-prop-thumb">
                                                @endif
                                                <div>
                                                    <div class="cmi-ua-rec-title">
                                                        @if(!empty($item['code']))<span class="cmi-ua-rec-code">{{ $item['code'] }}</span>@endif
                                                        {{ $item['title'] }}
                                                    </div>
                                                    @if(!empty($item['subtitle']))
                                                        <div class="cmi-ua-rec-sub">{{ $item['subtitle'] }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="cmi-ua-roles-wrap">
                                                @foreach(($item['roles'] ?? []) as $rl)
                                                    <span class="cmi-ua-role-badge {{ $roleClassFn($rl) }}">{{ $rl }}</span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <span class="cmi-ua-status {{ $item['status_class'] ?? 'is-blue' }}">{{ $item['status_label'] ?? 'Activo' }}</span>
                                        </td>
                                        <td style="white-space:nowrap;font-size:0.78rem;color:#475569;">{{ $item['date'] ?? '—' }}</td>
                                        <td style="text-align:right;">
                                            <div class="cmi-ua-actions">
                                                @if(!empty($item['show_url']))
                                                    <a href="{{ $item['show_url'] }}" class="cmi-ua-btn is-view" title="Ver detalle"><i class="material-icons">visibility</i> Ver</a>
                                                @endif
                                                @if(!empty($item['edit_url']))
                                                    <a href="{{ $item['edit_url'] }}" class="cmi-ua-btn is-edit" title="Editar registro"><i class="material-icons">edit</i> Editar</a>
                                                @endif
                                                @if(!empty($item['public_url']))
                                                    <a href="{{ $item['public_url'] }}" target="_blank" rel="noopener" class="cmi-ua-btn is-web" title="Ver en sitio público"><i class="material-icons">open_in_new</i> Web</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="cmi-ua-no-match">No se encontraron registros que coincidan con tu búsqueda en esta vista.</div>
                @else
                    <div class="cmi-ua-empty">
                        <i class="material-icons">inventory_2</i>
                        <h6>Aún no hay registros asociados a este usuario</h6>
                        <p>Cuando {{ $user->fullname }} sea asignado como agente, propietario, arrendatario, firmante o cree/edite inmuebles, contratos, noticias, servicios, FAQ o cualquier otro módulo, aparecerán automáticamente aquí.</p>
                    </div>
                @endif
            </div>

            {{-- PANELES 1..7: CADA PESTAÑA FUNCIONAL --}}
            @foreach($uaTabs as $tabKey => $tab)
                @php
                    $items = $tab['items'] ?? [];
                    $tabModules = array_values(array_unique(array_filter(array_column($items, 'module'))));
                    $tabRoles = [];
                    if ($tabKey === 'inmuebles') {
                        foreach ($items as $it) {
                            foreach (($it['roles'] ?? []) as $r) $tabRoles[$r] = ($tabRoles[$r] ?? 0) + 1;
                        }
                    }
                @endphp
                <div class="cmi-ua-panel" data-ua-panel="{{ $tabKey }}">
                    <div class="cmi-ua-section-bar">
                        <h6>
                            <i class="material-icons" style="font-size:20px;color:{{ $tab['color'] ?? '#15803d' }};">{{ $tab['icon'] ?? 'folder' }}</i>
                            {{ $tab['label'] }} ({{ $tab['total'] ?? count($items) }})
                        </h6>

                        @if($tabKey === 'inmuebles' && count($tabRoles) > 1)
                            <div class="cmi-ua-filter-chips" data-subfilter-group="{{ $tabKey }}">
                                <button type="button" class="cmi-ua-chip is-active" data-subfilter-type="role" data-subfilter-val="all">Todos ({{ count($items) }})</button>
                                @foreach($tabRoles as $roleName => $rCount)
                                    <button type="button" class="cmi-ua-chip" data-subfilter-type="role" data-subfilter-val="{{ $roleName }}">{{ $roleName }} ({{ $rCount }})</button>
                                @endforeach
                            </div>
                        @elseif(count($tabModules) > 1)
                            <div class="cmi-ua-filter-chips" data-subfilter-group="{{ $tabKey }}">
                                <button type="button" class="cmi-ua-chip is-active" data-subfilter-type="module" data-subfilter-val="all">Todos ({{ count($items) }})</button>
                                @foreach($tabModules as $mName)
                                    @php $mCnt = count(array_filter($items, fn($x) => ($x['module'] ?? '') === $mName)); @endphp
                                    <button type="button" class="cmi-ua-chip" data-subfilter-type="module" data-subfilter-val="{{ $mName }}">{{ $mName }} ({{ $mCnt }})</button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if(!empty($items))
                        <div class="cmi-ua-table-wrap">
                            <table class="cmi-ua-table">
                                <thead>
                                    <tr>
                                        @if($tabKey !== 'inmuebles')
                                            <th>Módulo</th>
                                        @endif
                                        <th>{{ $tabKey === 'inmuebles' ? 'Inmueble / Detalles' : 'Código y Registro' }}</th>
                                        <th>Rol / Relación del Usuario</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th style="text-align:right;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        @php
                                            $rolesList = $item['roles'] ?? [];
                                            $searchHaystack = mb_strtolower(implode(' ', [
                                                $item['module'] ?? '',
                                                $item['code'] ?? '',
                                                $item['title'] ?? '',
                                                $item['subtitle'] ?? '',
                                                implode(' ', $rolesList),
                                                $item['status_label'] ?? '',
                                            ]), 'UTF-8');
                                        @endphp
                                        <tr class="cmi-ua-row"
                                            data-search="{{ $searchHaystack }}"
                                            data-module="{{ $item['module'] ?? '' }}"
                                            data-roles="{{ implode('|', $rolesList) }}">
                                            @if($tabKey !== 'inmuebles')
                                                <td>
                                                    <span class="cmi-ua-mod-pill" style="background:{{ $item['module_color'] ?? '#15803d' }};">
                                                        <i class="material-icons">{{ $item['module_icon'] ?? 'folder' }}</i>
                                                        {{ $item['module'] ?? 'Registro' }}
                                                    </span>
                                                </td>
                                            @endif
                                            <td>
                                                <div class="cmi-ua-rec-cell">
                                                    @if(!empty($item['thumb']))
                                                        <img src="{{ $item['thumb'] }}" onerror="this.onerror=null;this.src='{{ $fallbackPropImg }}';" alt="" class="cmi-ua-prop-thumb">
                                                    @endif
                                                    <div>
                                                        <div class="cmi-ua-rec-title">
                                                            @if(!empty($item['code']))<span class="cmi-ua-rec-code">{{ $item['code'] }}</span>@endif
                                                            {{ $item['title'] }}
                                                        </div>
                                                        @if(!empty($item['subtitle']))
                                                            <div class="cmi-ua-rec-sub">{{ $item['subtitle'] }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="cmi-ua-roles-wrap">
                                                    @foreach($rolesList as $rl)
                                                        <span class="cmi-ua-role-badge {{ $roleClassFn($rl) }}">{{ $rl }}</span>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td>
                                                <span class="cmi-ua-status {{ $item['status_class'] ?? 'is-blue' }}">{{ $item['status_label'] ?? 'Activo' }}</span>
                                            </td>
                                            <td style="white-space:nowrap;font-size:0.78rem;color:#475569;">{{ $item['date'] ?? '—' }}</td>
                                            <td style="text-align:right;">
                                                <div class="cmi-ua-actions">
                                                    @if(!empty($item['show_url']))
                                                        <a href="{{ $item['show_url'] }}" class="cmi-ua-btn is-view" title="Ver detalle"><i class="material-icons">visibility</i> Ver</a>
                                                    @endif
                                                    @if(!empty($item['edit_url']))
                                                        <a href="{{ $item['edit_url'] }}" class="cmi-ua-btn is-edit" title="Editar"><i class="material-icons">edit</i> Editar</a>
                                                    @endif
                                                    @if(!empty($item['public_url']))
                                                        <a href="{{ $item['public_url'] }}" target="_blank" rel="noopener" class="cmi-ua-btn is-web" title="Abrir en web"><i class="material-icons">open_in_new</i> Web</a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="cmi-ua-no-match">No se encontraron registros que coincidan con el filtro actual.</div>
                    @else
                        <div class="cmi-ua-empty">
                            <i class="material-icons">{{ $tab['icon'] ?? 'folder_open' }}</i>
                            <h6>Sin registros en {{ $tab['label'] }}</h6>
                            <p>Este usuario aún no registra creación, edición ni participación directa en los módulos de esta sección.</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
(function() {
    var root = document.getElementById('cmi-user-activity');
    if (!root) return;

    var tabBtns = root.querySelectorAll('[data-ua-tab]');
    var panels = root.querySelectorAll('[data-ua-panel]');
    var searchInput = document.getElementById('cmiUaSearch');
    var clearBtn = document.getElementById('cmiUaSearchClear');
    var activeSubFilters = {}; // panelKey => { type: 'module'|'role', val: 'all'|string }

    function setActiveTab(tabKey, preselectModule) {
        tabBtns.forEach(function(btn) {
            var match = btn.getAttribute('data-ua-tab') === tabKey;
            btn.classList.toggle('is-active', match);
            btn.setAttribute('aria-selected', match ? 'true' : 'false');
        });
        panels.forEach(function(p) {
            var match = p.getAttribute('data-ua-panel') === tabKey;
            p.classList.toggle('is-active', match);
        });

        if (preselectModule && tabKey !== 'resumen') {
            var group = root.querySelector('[data-subfilter-group="' + tabKey + '"]');
            if (group) {
                var targetChip = group.querySelector('[data-subfilter-val="' + preselectModule.replace(/"/g, '\\"') + '"]');
                if (targetChip) {
                    applySubFilterChip(tabKey, targetChip);
                    return;
                }
            }
        }
        applyFilters();
    }

    function applySubFilterChip(panelKey, chipEl) {
        var group = chipEl.closest('[data-subfilter-group]');
        if (group) {
            group.querySelectorAll('.cmi-ua-chip').forEach(function(c) {
                c.classList.toggle('is-active', c === chipEl);
            });
        }
        activeSubFilters[panelKey] = {
            type: chipEl.getAttribute('data-subfilter-type') || 'module',
            val: chipEl.getAttribute('data-subfilter-val') || 'all'
        };
        applyFilters();
    }

    function applyFilters() {
        var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        if (clearBtn) clearBtn.classList.toggle('is-visible', q.length > 0);

        var activePanel = root.querySelector('.cmi-ua-panel.is-active');
        if (!activePanel) return;
        var panelKey = activePanel.getAttribute('data-ua-panel');
        var sub = activeSubFilters[panelKey] || { type: 'module', val: 'all' };

        var rows = activePanel.querySelectorAll('tr.cmi-ua-row');
        if (!rows.length) return;

        var visibleCount = 0;
        rows.forEach(function(row) {
            var ok = true;
            if (q !== '') {
                var hay = row.getAttribute('data-search') || '';
                if (hay.indexOf(q) === -1) ok = false;
            }
            if (ok && sub.val !== 'all') {
                if (sub.type === 'role') {
                    var rolesStr = (row.getAttribute('data-roles') || '').split('|');
                    if (rolesStr.indexOf(sub.val) === -1) ok = false;
                } else {
                    if ((row.getAttribute('data-module') || '') !== sub.val) ok = false;
                }
            }
            row.classList.toggle('is-hidden', !ok);
            if (ok) visibleCount++;
        });

        var noMatch = activePanel.querySelector('.cmi-ua-no-match');
        if (noMatch) {
            noMatch.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    tabBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            setActiveTab(btn.getAttribute('data-ua-tab'));
        });
    });

    // Tarjetas del desglose -> saltan a su pestaña (y subfiltro)
    root.querySelectorAll('[data-jump-tab]').forEach(function(card) {
        card.addEventListener('click', function() {
            var t = card.getAttribute('data-jump-tab');
            var m = card.getAttribute('data-jump-mod');
            setActiveTab(t, m);
            root.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Filtro de tarjetas en Resumen General (Todos vs Solo con registros)
    root.querySelectorAll('[data-mod-mode]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var mode = btn.getAttribute('data-mod-mode');
            root.querySelectorAll('[data-mod-mode]').forEach(function(b) {
                b.classList.toggle('is-active', b === btn);
            });
            root.querySelectorAll('#cmiUaBreakdownGrid .cmi-ua-mod-card').forEach(function(card) {
                var has = card.getAttribute('data-has-count') === '1';
                card.classList.toggle('is-hidden', mode === 'active' && !has);
            });
        });
    });

    // Subfiltros por módulo o rol dentro de cada pestaña
    root.querySelectorAll('[data-subfilter-group] .cmi-ua-chip').forEach(function(chip) {
        chip.addEventListener('click', function() {
            var group = chip.closest('[data-subfilter-group]');
            var panelKey = group ? group.getAttribute('data-subfilter-group') : '';
            applySubFilterChip(panelKey, chip);
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            applyFilters();
            searchInput.focus();
        });
    }

    window.cmiUaJump = function(tabKey) {
        setActiveTab(tabKey);
        root.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
})();
</script>
@if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
    @include('theme.backoffice.pages.user.partials.authority-delegation-modal')
@endif
@endsection
