@extends('theme.backoffice.layouts.admin')

@section('title', 'Sistemas · Matriz de Roles, Permisos, Cargos y Simulador de Acceso')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .rbac-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
        @media (max-width: 991px) { .rbac-kpis { grid-template-columns: repeat(2, 1fr); } }
        .rbac-kpi { background: linear-gradient(135deg, #0f291e, #1b4332); color: #fff; border-radius: 14px; padding: 15px 17px; }
        .rbac-kpi-v { font-size: 24px; font-weight: 900; line-height: 1.1; }
        .rbac-kpi-l { font-size: 11.5px; color: #bbf7d0; font-weight: 600; margin-top: 4px; }

        .rbac-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .rbac-tab {
            display: inline-flex; align-items: center; gap: 7px; padding: 10px 16px; border-radius: 11px;
            border: 1.5px solid #cbd5e1; background: #fff; color: #334155 !important; font-size: 13px; font-weight: 800;
            text-decoration: none; cursor: pointer;
        }
        .rbac-tab.active { background: #14532d; border-color: #14532d; color: #fff !important; box-shadow: 0 6px 16px rgba(20,83,45,.22); }
        .rbac-pane { display: none; }
        .rbac-pane.active { display: block; }

        .rbac-role-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        @media (max-width: 1200px) { .rbac-role-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 720px) { .rbac-role-grid { grid-template-columns: 1fr; } }

        .rbac-role-card {
            background: #fff; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 16px 18px;
            display: flex; flex-direction: column; justify-content: space-between;
            box-shadow: 0 4px 14px rgba(15,23,42,.04); transition: transform .16s ease, box-shadow .16s ease;
        }
        .rbac-role-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(15,23,42,.09); }
        .rbac-role-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; margin-bottom: 8px; }
        .rbac-role-ico { width: 42px; height: 42px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .rbac-mod-chips { display: flex; flex-wrap: wrap; gap: 5px; margin: 10px 0 12px; }
        .rbac-mod-chip { font-size: 10.6px; font-weight: 700; padding: 2px 8px; border-radius: 999px; border: 1px solid #e2e8f0; background: #f8fafc; color: #1e293b; }
        .rbac-mod-chip.is-full { background: #14532d; color: #fff; border-color: #14532d; }
        .rbac-mod-chip.is-manage { background: #dcfce7; color: #166534; border-color: #86efac; }
        .rbac-mod-chip.is-operate { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        .rbac-mod-chip.is-read { background: #e0f2fe; color: #0369a1; border-color: #7dd3fc; }

        .rbac-matrix-wrap { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px; overflow-x: auto; }
        .rbac-matrix-tbl { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 1120px; }
        .rbac-matrix-tbl th, .rbac-matrix-tbl td { border: 1px solid #e2e8f0; padding: 7px 8px; text-align: center; vertical-align: middle; }
        .rbac-matrix-tbl th { background: #0f291e; color: #fff; font-weight: 800; position: sticky; top: 0; z-index: 2; }
        .rbac-matrix-tbl td:first-child, .rbac-matrix-tbl th:first-child { text-align: left; min-width: 225px; position: sticky; left: 0; z-index: 3; }
        .rbac-matrix-tbl td:first-child { background: #f8fafc; font-weight: 700; color: #0f172a; }
        .rbac-area-row td { background: #ecfdf5 !important; color: #14532d !important; font-weight: 900 !important; text-transform: uppercase; font-size: 11.5px; letter-spacing: .04em; text-align: left !important; }
        .rbac-lvl-sel {
            width: 100%; min-width: 84px; height: 30px; border: 1px solid #cbd5e1; border-radius: 7px;
            font-size: 11px; font-weight: 800; padding: 0 5px; background: #fff; color: #0f172a;
        }
        .rbac-assoc-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; align-items: start; }
        @media (max-width: 1080px) { .rbac-assoc-grid { grid-template-columns: 1fr; } }
        .rbac-assoc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px; }
        .rbac-assoc-tbl { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        .rbac-assoc-tbl th, .rbac-assoc-tbl td { border-bottom: 1px solid #f1f5f9; padding: 8px 6px; text-align: left; }
        .rbac-assoc-tbl th { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 800; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:black;">Sistemas</a></li>
    <li class="breadcrumb-item active">Matriz de Roles y Simulador</li>
@endsection

@section('content')
@php
    $totalModules = count($modules);
    $coreRolesOrder = ['administrador', 'gerente', 'contador', 'abogado', 'secretario', 'agente', 'avaluador', 'administrador-ph', 'marketing', 'sistemas', 'profesional', 'propietario', 'arrendatario', 'referente', 'visitante'];
    $orderedProfiles = [];
    foreach ($coreRolesOrder as $k) {
        if (isset($profiles[$k])) $orderedProfiles[$k] = $profiles[$k];
    }
    foreach ($profiles as $k => $v) {
        if (!isset($orderedProfiles[$k])) $orderedProfiles[$k] = $v;
    }
@endphp
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'security',
        'title' => 'Matriz de Roles, Permisos, Cargos, Especialidades y Simulador de Acceso',
        'subtitle' => 'Audita y prueba la plataforma en vivo como cualquier rol (sin cerrar sesión), edita el acceso por módulo y asocia coherentemente Cargos y Especialidades.',
        'actions' => [
            ['label' => 'Gestionar Roles BD', 'url' => route('backoffice.role.index'), 'icon' => 'security'],
            ['label' => 'Gestionar Permisos BD', 'url' => route('backoffice.permission.index'), 'icon' => 'verified_user'],
            ['label' => 'Usuarios y Agentes', 'url' => route('backoffice.user.index'), 'icon' => 'group'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="rbac-kpis">
        <div class="rbac-kpi"><div class="rbac-kpi-v">{{ count($orderedProfiles) }}</div><div class="rbac-kpi-l">Perfiles de Rol Configurados ({{ $dbRolesCount }} en BD)</div></div>
        <div class="rbac-kpi"><div class="rbac-kpi-v">{{ $totalModules }}</div><div class="rbac-kpi-l">Módulos Protegidos (5 Áreas Corporativas)</div></div>
        <div class="rbac-kpi"><div class="rbac-kpi-v">{{ $positions->count() }} / {{ $specialities->count() }}</div><div class="rbac-kpi-l">Cargos / Especialidades Asociados</div></div>
        <div class="rbac-kpi"><div class="rbac-kpi-v">{{ $dbPermsCount }}</div><div class="rbac-kpi-l">Permisos Registrados en Base de Datos</div></div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
        <div class="rbac-tabs" style="margin-bottom:0;" id="rbacTabsBar">
            <button type="button" class="rbac-tab {{ $activeTab === 'simulator' ? 'active' : '' }}" data-tab="simulator">
                <i class="material-icons" style="font-size:18px;">visibility</i> 1. Probar Acceso por Rol (Simulador)
            </button>
            <button type="button" class="rbac-tab {{ $activeTab === 'matrix' ? 'active' : '' }}" data-tab="matrix">
                <i class="material-icons" style="font-size:18px;">grid_on</i> 2. Matriz Editable Roles × 26 Módulos
            </button>
            <button type="button" class="rbac-tab {{ $activeTab === 'associations' ? 'active' : '' }}" data-tab="associations">
                <i class="material-icons" style="font-size:18px;">work</i> 3. Asociación Cargos y Especialidades
            </button>
        </div>

        <form method="POST" action="{{ route('backoffice.sistemas.access_matrix.sync') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;">
                <i class="material-icons left">sync</i>Sincronizar Roles y Permisos en BD
            </button>
        </form>
    </div>

    {{-- TAB 1: SIMULADOR DE PRUEBAS POR ROL --}}
    <div class="rbac-pane {{ $activeTab === 'simulator' ? 'active' : '' }}" data-pane="simulator">
        <div class="card-panel" style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:14px;padding:14px 18px;margin-bottom:16px;color:#14532d;font-size:13px;">
            <strong><i class="material-icons tiny" style="vertical-align:middle;">info</i> ¿Cómo funciona el Simulador de Rol?</strong>
            Pulsa <strong>"Probar Plataforma"</strong> en cualquier rol (por ejemplo <em>Contador(a)</em>, <em>Abogado(a)</em>, <em>Agente</em> o <em>Propietario</em>). El menú lateral, el buscador rápido, las políticas y las rutas se restringirán en tiempo real exactamente como los ve ese rol — sin cerrar tu sesión — y podrás regresar a <strong>Administrador / Gerente</strong> en un clic desde la barra superior de simulación.
        </div>

        <div class="rbac-role-grid">
            @foreach($orderedProfiles as $rSlug => $prof)
                @php
                    $rMods = $prof['modules'] ?? [];
                    $activeModCount = count(array_filter($rMods, fn($l) => $l !== 'none'));
                    $isSuper = in_array($rSlug, \App\Services\AccessMatrixService::SUPER_ADMIN_SLUGS, true);
                    $uCount = $userCountsBySlug[$rSlug] ?? 0;
                    $inDb = !empty($prof['db_id']);
                    $linkedPos = $positions->filter(fn($p) => ($positionRoles[$p->id] ?? '') === $rSlug)->pluck('name')->all();
                    $linkedSp = $specialities->filter(fn($s) => ($specialityRoles[$s->id] ?? '') === $rSlug)->pluck('name')->all();
                @endphp
                <div class="rbac-role-card" style="{{ $activePreview === $rSlug ? 'border-color:#f59e0b;box-shadow:0 8px 22px rgba(245,158,11,.22);' : '' }}">
                    <div>
                        <div class="rbac-role-head">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <span class="rbac-role-ico" style="background:{{ $prof['bg'] ?? '#f1f5f9' }};color:{{ $prof['color'] ?? '#0f172a' }};">
                                    <i class="material-icons">{{ $prof['icon'] ?? 'person' }}</i>
                                </span>
                                <div>
                                    <div style="font-size:15px;font-weight:900;color:#0f172a;">{{ $prof['name'] }}</div>
                                    <div style="font-size:11px;color:#64748b;font-weight:700;">
                                        <code>{{ $rSlug }}</code> · {{ $prof['category'] ?? 'General' }}
                                    </div>
                                </div>
                            </div>
                            <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $isSuper ? '#14532d' : '#f1f5f9' }};color:{{ $isSuper ? '#fff' : '#0f172a' }};white-space:nowrap;">
                                {{ $activeModCount }}/{{ $totalModules }} mód.
                            </span>
                        </div>

                        <p style="margin:0 0 8px;font-size:12.2px;color:#475569;line-height:1.45;">{{ $prof['description'] ?? '' }}</p>

                        <div style="display:flex;gap:8px;flex-wrap:wrap;font-size:11px;margin-bottom:6px;">
                            <span style="padding:2px 8px;border-radius:999px;background:{{ $inDb ? '#dcfce7' : '#fef3c7' }};color:{{ $inDb ? '#166534' : '#92400e' }};font-weight:800;">
                                {{ $inDb ? '✓ Activo en BD (' . $uCount . ' usuarios)' : 'Pendiente sincronizar en BD' }}
                            </span>
                        </div>

                        @if($isSuper)
                            <div class="rbac-mod-chips">
                                <span class="rbac-mod-chip is-full">★ Acceso Total a las 5 Áreas Corporativas (26/26 módulos)</span>
                            </div>
                        @else
                            <div class="rbac-mod-chips">
                                @foreach($rMods as $mk => $lvl)
                                    @if($lvl !== 'none' && isset($modules[$mk]))
                                        <span class="rbac-mod-chip is-{{ $lvl }}" title="Nivel: {{ $levels[$lvl]['label'] ?? $lvl }}">
                                            {{ \Illuminate\Support\Str::limit($modules[$mk]['label'], 24) }} · {{ $levels[$lvl]['short'] ?? $lvl }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($linkedPos))
                            <div style="font-size:11px;color:#334155;margin-bottom:4px;">
                                <strong>Cargos:</strong> {{ \Illuminate\Support\Str::limit(implode(', ', $linkedPos), 90) }}
                            </div>
                        @endif
                        @if(!empty($linkedSp))
                            <div style="font-size:11px;color:#475569;margin-bottom:8px;">
                                <strong>Especialidades:</strong> {{ \Illuminate\Support\Str::limit(implode(', ', $linkedSp), 90) }}
                            </div>
                        @endif
                    </div>

                    <div style="padding-top:10px;border-top:1px solid #f1f5f9;display:flex;gap:8px;">
                        <a href="{{ route('backoffice.sistemas.access_matrix.preview_start', $rSlug) }}"
                           class="btn-small waves-effect waves-light white-text"
                           style="flex:1;background:{{ $prof['color'] ?? '#14532d' }};border-radius:9px;text-transform:none;font-weight:800;text-align:center;">
                            <i class="material-icons" style="font-size:16px;vertical-align:middle;margin-right:4px;">visibility</i>
                            Probar como {{ \Illuminate\Support\Str::words($prof['name'], 2, '') }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- TAB 2: MATRIZ EDITABLE ROLES × 26 MÓDULOS --}}
    <div class="rbac-pane {{ $activeTab === 'matrix' ? 'active' : '' }}" data-pane="matrix">
        <form method="POST" action="{{ route('backoffice.sistemas.access_matrix.save') }}">
            @csrf
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                <div style="display:flex;flex-wrap:wrap;gap:6px;font-size:11.5px;">
                    @foreach($levels as $lk => $lm)
                        <span style="padding:3px 9px;border-radius:999px;background:{{ $lm['bg'] }};color:{{ $lm['color'] }};font-weight:800;">{{ $lm['short'] }}: {{ $lm['label'] }}</span>
                    @endforeach
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;">
                        <i class="material-icons left">save</i>Guardar Matriz RBAC
                    </button>
                </div>
            </div>

            <div class="rbac-matrix-wrap">
                <table class="rbac-matrix-tbl">
                    <thead>
                        <tr>
                            <th>Módulo / Área Corporativa</th>
                            @foreach($orderedProfiles as $rSlug => $prof)
                                <th style="min-width:98px;">
                                    <div>{{ \Illuminate\Support\Str::limit($prof['name'], 16) }}</div>
                                    <small style="font-weight:500;color:#bbf7d0;">{{ $rSlug }}</small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($modulesByArea as $areaName => $areaMods)
                            <tr class="rbac-area-row">
                                <td colspan="{{ count($orderedProfiles) + 1 }}">{{ $areaName }}</td>
                            </tr>
                            @foreach($areaMods as $mKey => $mMeta)
                                <tr>
                                    <td>
                                        <div style="font-size:12.2px;font-weight:800;color:#0f172a;">{{ $mMeta['label'] }}</div>
                                        <div style="font-size:10.5px;color:#64748b;font-weight:500;">{{ \Illuminate\Support\Str::limit($mMeta['desc'], 56) }}</div>
                                    </td>
                                    @foreach($orderedProfiles as $rSlug => $prof)
                                        @php
                                            $isSuper = in_array($rSlug, \App\Services\AccessMatrixService::SUPER_ADMIN_SLUGS, true);
                                            $isAlways = !empty($mMeta['always_allowed']);
                                            $curLvl = $isSuper ? 'full' : ($isAlways ? 'manage' : ($prof['modules'][$mKey] ?? 'none'));
                                        @endphp
                                        <td>
                                            @if($isSuper)
                                                <span style="display:inline-block;padding:3px 8px;border-radius:7px;background:#14532d;color:#fff;font-size:10.5px;font-weight:800;">Total</span>
                                            @elseif($isAlways)
                                                <span style="display:inline-block;padding:3px 8px;border-radius:7px;background:#dcfce7;color:#166534;font-size:10.5px;font-weight:800;">Siempre</span>
                                            @else
                                                <select name="matrix[{{ $rSlug }}][{{ $mKey }}]" class="browser-default rbac-lvl-sel"
                                                        style="background:{{ $levels[$curLvl]['bg'] ?? '#fff' }};color:{{ $levels[$curLvl]['color'] ?? '#0f172a' }};">
                                                    @foreach(['none', 'read', 'operate', 'manage'] as $optLvl)
                                                        <option value="{{ $optLvl }}" {{ $curLvl === $optLvl ? 'selected' : '' }}>{{ $levels[$optLvl]['short'] }}</option>
                                                    @endforeach
                                                </select>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>

        <form method="POST" action="{{ route('backoffice.sistemas.access_matrix.reset') }}" style="margin-top:12px;text-align:right;">
            @csrf
            <button type="submit" class="btn-flat waves-effect" style="border:1px solid #fca5a5;color:#991b1b;border-radius:9px;text-transform:none;font-weight:700;">
                Restaurar Matriz Recomendada de Fábrica
            </button>
        </form>
    </div>

    {{-- TAB 3: ASOCIACIÓN DE CARGOS Y ESPECIALIDADES --}}
    <div class="rbac-pane {{ $activeTab === 'associations' ? 'active' : '' }}" data-pane="associations">
        <form method="POST" action="{{ route('backoffice.sistemas.access_matrix.save_associations') }}">
            @csrf
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <p style="margin:0;font-size:13px;color:#334155;">Asocia cada <strong>Cargo organizacional</strong> y cada <strong>Especialidad profesional</strong> con su <strong>Rol coherente</strong> en la plataforma.</p>
                <button type="submit" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;">
                    <i class="material-icons left">save</i>Guardar Asociaciones
                </button>
            </div>

            <div class="rbac-assoc-grid">
                <div class="rbac-assoc-card">
                    <h6 style="margin:0 0 12px;font-weight:900;color:#0f291e;display:flex;align-items:center;gap:7px;">
                        <i class="material-icons green-text text-darken-3">work</i> Cargos ({{ $positions->count() }}) ↔ Rol Coherente
                    </h6>
                    <table class="rbac-assoc-tbl">
                        <thead>
                            <tr>
                                <th>Cargo / Área</th>
                                <th style="width:65px;">Usuarios</th>
                                <th style="width:190px;">Rol Recomendado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($positions as $pos)
                                <tr>
                                    <td>
                                        <strong style="color:#0f172a;">{{ $pos->name }}</strong>
                                        <div style="font-size:11px;color:#64748b;">{{ $pos->area ?: 'General' }}</div>
                                    </td>
                                    <td><strong>{{ $pos->users_count ?? 0 }}</strong></td>
                                    <td>
                                        <select name="position_roles[{{ $pos->id }}]" class="browser-default rbac-lvl-sel" style="height:34px;font-size:12px;">
                                            @foreach($orderedProfiles as $rSlug => $prof)
                                                <option value="{{ $rSlug }}" {{ ($positionRoles[$pos->id] ?? '') === $rSlug ? 'selected' : '' }}>{{ $prof['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="color:#64748b;text-align:center;padding:18px;">No hay cargos registrados aún.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="rbac-assoc-card">
                    <h6 style="margin:0 0 12px;font-weight:900;color:#0f291e;display:flex;align-items:center;gap:7px;">
                        <i class="material-icons green-text text-darken-3">school</i> Especialidades ({{ $specialities->count() }}) ↔ Rol Coherente
                    </h6>
                    <table class="rbac-assoc-tbl">
                        <thead>
                            <tr>
                                <th>Especialidad</th>
                                <th style="width:65px;">Usuarios</th>
                                <th style="width:190px;">Rol Recomendado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($specialities as $sp)
                                <tr>
                                    <td>
                                        <strong style="color:#0f172a;">{{ $sp->name }}</strong>
                                    </td>
                                    <td><strong>{{ $sp->users_count ?? 0 }}</strong></td>
                                    <td>
                                        <select name="speciality_roles[{{ $sp->id }}]" class="browser-default rbac-lvl-sel" style="height:34px;font-size:12px;">
                                            @foreach($orderedProfiles as $rSlug => $prof)
                                                <option value="{{ $rSlug }}" {{ ($specialityRoles[$sp->id] ?? '') === $rSlug ? 'selected' : '' }}>{{ $prof['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="color:#64748b;text-align:center;padding:18px;">No hay especialidades registradas aún.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('foot')
<script>
(function () {
    document.querySelectorAll('#rbacTabsBar .rbac-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = this.getAttribute('data-tab');
            document.querySelectorAll('#rbacTabsBar .rbac-tab').forEach(function (b) { b.classList.toggle('active', b === btn); });
            document.querySelectorAll('.rbac-pane').forEach(function (p) { p.classList.toggle('active', p.getAttribute('data-pane') === target); });
        });
    });
})();
</script>
@endsection
