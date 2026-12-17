@extends('theme.backoffice.layouts.admin')

@section('title', 'Asignar Especialidades | ' . $user->fullname)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.show', $user) }}" style="color:black;">{{ $user->fullname }}</a></li>
    <li class="breadcrumb-item active">Especialidades</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'school',
        'title' => 'Asignación de Especialidades: ' . $user->fullname,
        'subtitle' => 'Define las áreas de especialidad profesional de este usuario.',
        'actions' => [
            ['url' => route('backoffice.speciality.create'), 'label' => 'Nueva Especialidad', 'icon' => 'add'],
            ['url' => route('backoffice.user.show', $user), 'label' => 'Volver a la Ficha', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-subnav-tabs">
        <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-subnav-tab"><i class="material-icons">person</i> Ficha General</a>
        <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-subnav-tab"><i class="material-icons">security</i> Roles</a>
        <a href="{{ route('backoffice.user.assign_permission', $user) }}" class="cmi-subnav-tab"><i class="material-icons">vpn_key</i> Permisos</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="cmi-subnav-tab"><i class="material-icons">work_outline</i> Cargos</a>
        <a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="cmi-subnav-tab is-active"><i class="material-icons">school</i> Especialidades</a>
    </div>

    <div class="card">
        <div class="card-content">
            <form method="post" action="{{ route('backoffice.user.speciality_assignment', $user) }}">
                @csrf
                <div class="cmi-filter-bar">
                    <div>
                        <strong style="color:#0f172a;font-size:0.95rem;">Especialidades disponibles</strong>
                        <span class="cmi-badge-green" id="specCounter" style="margin-left:8px;">0 seleccionadas</span>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                        <input type="text" id="searchSpecBox" class="cmi-filter-select browser-default" placeholder="Buscar especialidad...">
                        <button type="button" class="cmi-btn-cancel" id="btnSpecAll" style="padding:6px 12px;font-size:0.8rem;">Marcar todas</button>
                        <button type="button" class="cmi-btn-cancel" id="btnSpecNone" style="padding:6px 12px;font-size:0.8rem;">Limpiar</button>
                    </div>
                </div>

                @if($specialities->isEmpty())
                    <p class="cmi-muted">No hay especialidades registradas. Crea una primero desde el módulo de Especialidades.</p>
                @else
                    <div class="cmi-check-grid" id="specCardsGrid">
                        @foreach($specialities as $speciality)
                            @php $checked = $user->has_speciality($speciality->id); @endphp
                            <label class="cmi-check-card {{ $checked ? 'is-checked' : '' }}" data-search="{{ mb_strtolower($speciality->name . ' ' . strip_tags((string) $speciality->description), 'UTF-8') }}">
                                <input type="checkbox" class="spec-chk" name="specialities[]" value="{{ $speciality->id }}" {{ $checked ? 'checked' : '' }}>
                                <div class="cmi-check-card-body">
                                    <strong>{{ $speciality->name }}</strong>
                                    @if(!empty(trim(strip_tags((string) $speciality->description))))
                                        <small>{{ \Illuminate\Support\Str::limit(strip_tags((string) $speciality->description), 85) }}</small>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="cmi-form-footer" style="margin-top:20px;">
                    <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-btn-cancel">Cancelar</a>
                    <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Especialidades</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script type="text/javascript">
$(function () {
    function refreshSpec() {
        var c = $('.spec-chk:checked').length;
        $('#specCounter').text(c + (c === 1 ? ' seleccionada' : ' seleccionadas'));
    }
    $('.spec-chk').on('change', function () {
        $(this).closest('.cmi-check-card').toggleClass('is-checked', this.checked);
        refreshSpec();
    });
    $('#btnSpecAll').on('click', function () {
        $('#specCardsGrid .cmi-check-card:visible .spec-chk').prop('checked', true).trigger('change');
    });
    $('#btnSpecNone').on('click', function () {
        $('.spec-chk').prop('checked', false).trigger('change');
    });
    $('#searchSpecBox').on('input', function () {
        var q = $(this).val().toLowerCase().trim();
        $('#specCardsGrid .cmi-check-card').each(function () {
            $(this).toggle(!q || ($(this).data('search') || '').indexOf(q) !== -1);
        });
    });
    refreshSpec();
});
</script>
@endsection
