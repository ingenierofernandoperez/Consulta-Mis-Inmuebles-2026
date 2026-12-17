@extends('theme.backoffice.layouts.admin')

@section('title', 'Asignar Roles | ' . $user->fullname)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.show', $user) }}" style="color:black;">{{ $user->fullname }}</a></li>
    <li class="breadcrumb-item active">Roles</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'security',
        'title' => 'Asignación de Roles: ' . $user->fullname,
        'subtitle' => 'Al asignar un nuevo rol se heredan automáticamente sus permisos base.',
        'actions' => [
            ['url' => route('backoffice.user.show', $user), 'label' => 'Volver a la Ficha', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-subnav-tabs">
        <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-subnav-tab"><i class="material-icons">person</i> Ficha General</a>
        <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-subnav-tab is-active"><i class="material-icons">security</i> Roles</a>
        <a href="{{ route('backoffice.user.assign_permission', $user) }}" class="cmi-subnav-tab"><i class="material-icons">vpn_key</i> Permisos</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="cmi-subnav-tab"><i class="material-icons">work_outline</i> Cargos</a>
        <a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="cmi-subnav-tab"><i class="material-icons">school</i> Especialidades</a>
    </div>

    <div class="card">
        <div class="card-content">
            <form method="post" action="{{ route('backoffice.user.role_assignment', $user) }}">
                @csrf
                <div class="cmi-filter-bar">
                    <div>
                        <strong style="color:#0f172a;font-size:0.95rem;">Selecciona uno o más roles</strong>
                        <span class="cmi-badge-green" id="selectedCounter" style="margin-left:8px;">0 seleccionados</span>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                        <input type="text" id="searchRoleBox" class="cmi-filter-select browser-default" placeholder="Filtrar roles...">
                        <button type="button" class="cmi-btn-cancel" id="btnCheckAll" style="padding:6px 12px;font-size:0.8rem;">Marcar todos</button>
                        <button type="button" class="cmi-btn-cancel" id="btnUncheckAll" style="padding:6px 12px;font-size:0.8rem;">Limpiar</button>
                    </div>
                </div>

                <div class="cmi-check-grid" id="roleCardsGrid">
                    @foreach($roles as $role)
                        @php $checked = $user->has_role($role->id); @endphp
                        <label class="cmi-check-card {{ $checked ? 'is-checked' : '' }}" data-search="{{ mb_strtolower($role->name . ' ' . $role->slug . ' ' . strip_tags((string) $role->description), 'UTF-8') }}">
                            <input type="checkbox" class="role-chk" name="roles[]" value="{{ $role->id }}" {{ $checked ? 'checked' : '' }}>
                            <div class="cmi-check-card-body">
                                <strong>{{ $role->name }}</strong>
                                <small><code class="cmi-code-pill">{{ $role->slug }}</code> · {{ $role->permissions_count ?? $role->permissions->count() }} permisos</small>
                                @if(!empty(trim(strip_tags((string) $role->description))))
                                    <small>{{ \Illuminate\Support\Str::limit(strip_tags((string) $role->description), 80) }}</small>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="cmi-form-footer" style="margin-top:20px;">
                    <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-btn-cancel">Cancelar</a>
                    <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Roles Asignados</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script type="text/javascript">
$(function () {
    function refreshCount() {
        var c = $('.role-chk:checked').length;
        $('#selectedCounter').text(c + (c === 1 ? ' seleccionado' : ' seleccionados'));
    }
    $('.role-chk').on('change', function () {
        $(this).closest('.cmi-check-card').toggleClass('is-checked', this.checked);
        refreshCount();
    });
    $('#btnCheckAll').on('click', function () {
        $('#roleCardsGrid .cmi-check-card:visible .role-chk').prop('checked', true).trigger('change');
    });
    $('#btnUncheckAll').on('click', function () {
        $('.role-chk').prop('checked', false).trigger('change');
    });
    $('#searchRoleBox').on('input', function () {
        var q = $(this).val().toLowerCase().trim();
        $('#roleCardsGrid .cmi-check-card').each(function () {
            $(this).toggle(!q || ($(this).data('search') || '').indexOf(q) !== -1);
        });
    });
    refreshCount();
});
</script>
@endsection
