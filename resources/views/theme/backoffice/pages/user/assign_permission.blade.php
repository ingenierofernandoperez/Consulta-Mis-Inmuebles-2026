@extends('theme.backoffice.layouts.admin')

@section('title', 'Asignar Permisos | ' . $user->fullname)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.show', $user) }}" style="color:black;">{{ $user->fullname }}</a></li>
    <li class="breadcrumb-item active">Permisos</li>
@endsection

@section('content')
@php
    $totalAvailable = 0;
    foreach ($roles as $r) {
        $totalAvailable += $r->permissions->count();
    }
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'vpn_key',
        'title' => 'Asignación de Permisos: ' . $user->fullname,
        'subtitle' => 'Todos los permisos de sus roles activos en una sola vista sin pérdidas por paginación.',
        'actions' => [
            ['url' => route('backoffice.user.assign_role', $user), 'label' => 'Gestionar Roles', 'icon' => 'security'],
            ['url' => route('backoffice.user.show', $user), 'label' => 'Volver a la Ficha', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-subnav-tabs">
        <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-subnav-tab"><i class="material-icons">person</i> Ficha General</a>
        <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-subnav-tab"><i class="material-icons">security</i> Roles</a>
        <a href="{{ route('backoffice.user.assign_permission', $user) }}" class="cmi-subnav-tab is-active"><i class="material-icons">vpn_key</i> Permisos</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="cmi-subnav-tab"><i class="material-icons">work_outline</i> Cargos</a>
        <a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="cmi-subnav-tab"><i class="material-icons">school</i> Especialidades</a>
    </div>

    @if($roles->isEmpty() || $totalAvailable === 0)
        <div class="card">
            <div class="card-content" style="text-align:center;padding:34px 20px !important;">
                <i class="material-icons" style="font-size:46px;color:#94a3b8;">lock_outline</i>
                <h6 style="font-weight:800;color:#0f172a;margin:8px 0 4px;">No hay permisos disponibles para los roles actuales</h6>
                <p class="cmi-muted" style="margin:0 0 16px;">Asigna primero al menos un rol con permisos configurados a este usuario.</p>
                <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-btn-save"><i class="material-icons">security</i> Asignar Roles</a>
            </div>
        </div>
    @else
        <form method="post" action="{{ route('backoffice.user.permission_assignment', $user) }}">
            @csrf
            <div class="card">
                <div class="card-content">
                    <div class="cmi-filter-bar" style="margin-bottom:0;padding-bottom:0;border-bottom:none;">
                        <div>
                            <strong style="color:#0f172a;font-size:0.95rem;">Control Masivo de Permisos</strong>
                            <span class="cmi-badge-green" id="permSelectedCounter" style="margin-left:8px;">0 / {{ $totalAvailable }} activos</span>
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                            <input type="text" id="searchPermBox" class="cmi-filter-select browser-default" placeholder="Buscar permiso o prefijo..." style="min-width:240px;">
                            <button type="button" class="cmi-btn-cancel" id="btnAllPermOn" style="padding:6px 12px;font-size:0.8rem;">Marcar todos</button>
                            <button type="button" class="cmi-btn-cancel" id="btnAllPermOff" style="padding:6px 12px;font-size:0.8rem;">Desmarcar todos</button>
                            <button type="submit" class="cmi-btn-save" style="padding:8px 16px;font-size:0.84rem;"><i class="material-icons" style="font-size:17px;">save</i> Guardar Permisos</button>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($roles as $role)
                <div class="cmi-form-section perm-role-group" data-role-group="{{ $role->id }}">
                    <div class="cmi-form-section-head" style="justify-content:space-between;flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <i class="material-icons">security</i>
                            <div>
                                <h6>Rol: {{ $role->name }} <span class="cmi-badge-blue" style="margin-left:6px;">{{ $role->permissions->count() }} permisos</span></h6>
                                <p>Prefijo del rol: <code class="cmi-code-pill">{{ $role->slug }}</code></p>
                            </div>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <button type="button" class="cmi-btn-cancel btn-group-on" data-group="{{ $role->id }}" style="padding:5px 11px;font-size:0.78rem;">Marcar grupo</button>
                            <button type="button" class="cmi-btn-cancel btn-group-off" data-group="{{ $role->id }}" style="padding:5px 11px;font-size:0.78rem;">Limpiar grupo</button>
                        </div>
                    </div>

                    @if($role->permissions->isEmpty())
                        <p class="cmi-muted" style="margin:0;">Este rol no tiene permisos creados todavía.</p>
                    @else
                        <div class="cmi-check-grid">
                            @foreach($role->permissions as $permission)
                                @php $hasPerm = $user->has_permission($permission->id); @endphp
                                <label class="cmi-check-card {{ $hasPerm ? 'is-checked' : '' }}" data-search="{{ mb_strtolower($permission->name . ' ' . $permission->slug . ' ' . strip_tags((string) $permission->description) . ' ' . $role->name, 'UTF-8') }}">
                                    <input type="checkbox" class="perm-chk" data-group="{{ $role->id }}" name="permissions[]" value="{{ $permission->id }}" {{ $hasPerm ? 'checked' : '' }}>
                                    <div class="cmi-check-card-body">
                                        <strong>{{ $permission->name }}</strong>
                                        <small><code class="cmi-code-pill">{{ $permission->slug }}</code></small>
                                        @if(!empty(trim(strip_tags((string) $permission->description))))
                                            <small>{{ \Illuminate\Support\Str::limit(strip_tags((string) $permission->description), 75) }}</small>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Permisos Asignados</button>
            </div>
        </form>
    @endif
</div>
@endsection

@section('foot')
<script type="text/javascript">
$(function () {
    var total = $('.perm-chk').length;
    function refreshPermCount() {
        var checked = $('.perm-chk:checked').length;
        $('#permSelectedCounter').text(checked + ' / ' + total + ' activos');
    }

    $('.perm-chk').on('change', function () {
        $(this).closest('.cmi-check-card').toggleClass('is-checked', this.checked);
        refreshPermCount();
    });

    $('#btnAllPermOn').on('click', function () {
        $('.cmi-check-card:visible .perm-chk').prop('checked', true).trigger('change');
    });
    $('#btnAllPermOff').on('click', function () {
        $('.perm-chk').prop('checked', false).trigger('change');
    });
    $('.btn-group-on').on('click', function () {
        var g = $(this).data('group');
        $('.perm-role-group[data-role-group="' + g + '"] .cmi-check-card:visible .perm-chk').prop('checked', true).trigger('change');
    });
    $('.btn-group-off').on('click', function () {
        var g = $(this).data('group');
        $('.perm-role-group[data-role-group="' + g + '"] .perm-chk').prop('checked', false).trigger('change');
    });

    $('#searchPermBox').on('input', function () {
        var q = $(this).val().toLowerCase().trim();
        $('.perm-role-group').each(function () {
            var visibleInGroup = 0;
            $(this).find('.cmi-check-card').each(function () {
                var match = !q || ($(this).data('search') || '').indexOf(q) !== -1;
                $(this).toggle(match);
                if (match) visibleInGroup++;
            });
            $(this).toggle(!q || visibleInGroup > 0);
        });
    });

    refreshPermCount();
});
</script>
@endsection
