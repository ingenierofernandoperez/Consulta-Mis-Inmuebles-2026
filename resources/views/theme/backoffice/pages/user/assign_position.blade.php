@extends('theme.backoffice.layouts.admin')

@section('title', 'Asignar Cargos | ' . $user->fullname)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.show', $user) }}" style="color:black;">{{ $user->fullname }}</a></li>
    <li class="breadcrumb-item active">Cargos</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'work',
        'title' => 'Asignación de Cargos: ' . $user->fullname,
        'subtitle' => 'Selecciona los cargos organizacionales que desempeña este usuario sin alterar sus permisos.',
        'actions' => [
            ['url' => route('backoffice.position.create'), 'label' => 'Nuevo Cargo', 'icon' => 'add'],
            ['url' => route('backoffice.user.show', $user), 'label' => 'Volver a la Ficha', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-subnav-tabs">
        <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-subnav-tab"><i class="material-icons">person</i> Ficha General</a>
        <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-subnav-tab"><i class="material-icons">security</i> Roles</a>
        <a href="{{ route('backoffice.user.assign_permission', $user) }}" class="cmi-subnav-tab"><i class="material-icons">vpn_key</i> Permisos</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="cmi-subnav-tab is-active"><i class="material-icons">work</i> Cargos</a>
        <a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="cmi-subnav-tab"><i class="material-icons">school</i> Especialidades</a>
    </div>

    <div class="card">
        <div class="card-content">
            <form method="post" action="{{ route('backoffice.user.position_assignment', $user) }}">
                @csrf
                <div class="cmi-filter-bar">
                    <div>
                        <strong style="color:#0f172a;font-size:0.95rem;">Cargos disponibles</strong>
                        <span class="cmi-badge-green" id="posCounter" style="margin-left:8px;">0 seleccionados</span>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                        <input type="text" id="searchPosBox" class="cmi-filter-select browser-default" placeholder="Buscar cargo...">
                        <button type="button" class="btn btn-small green darken-3 white-text" style="border-radius:8px;" onclick="cmiOpenQuickPosModal()">+ Nuevo Cargo</button>
                        <button type="button" class="cmi-btn-cancel" id="btnPosAll" style="padding:6px 12px;font-size:0.8rem;">Marcar todos</button>
                        <button type="button" class="cmi-btn-cancel" id="btnPosNone" style="padding:6px 12px;font-size:0.8rem;">Limpiar</button>
                    </div>
                </div>

                @if($positions->isEmpty())
                    <p class="cmi-muted">No hay cargos registrados. Crea uno primero desde el módulo de Cargos.</p>
                @else
                    <div class="cmi-check-grid" id="posCardsGrid">
                        @foreach($positions as $position)
                            @php $checked = $user->has_position($position->id); @endphp
                            <label class="cmi-check-card {{ $checked ? 'is-checked' : '' }}" data-search="{{ mb_strtolower($position->name . ' ' . strip_tags((string) $position->description), 'UTF-8') }}">
                                <input type="checkbox" class="pos-chk" name="positions[]" value="{{ $position->id }}" {{ $checked ? 'checked' : '' }}>
                                <div class="cmi-check-card-body">
                                    <strong>{{ $position->name }}</strong>
                                    @if(!empty(trim(strip_tags((string) $position->description))))
                                        <small>{{ \Illuminate\Support\Str::limit(strip_tags((string) $position->description), 85) }}</small>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="cmi-form-footer" style="margin-top:20px;">
                    <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-btn-cancel">Cancelar</a>
                    <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cargos Asignados</button>
                </div>
            </form>
        </div>
    </div>
    @include('theme.backoffice.pages.position.partials.quick-create-modal')
</div>
@endsection

@section('foot')
<script type="text/javascript">
$(function () {
    function refreshPos() {
        var c = $('.pos-chk:checked').length;
        $('#posCounter').text(c + (c === 1 ? ' seleccionado' : ' seleccionados'));
    }
    $('.pos-chk').on('change', function () {
        $(this).closest('.cmi-check-card').toggleClass('is-checked', this.checked);
        refreshPos();
    });
    $('#btnPosAll').on('click', function () {
        $('#posCardsGrid .cmi-check-card:visible .pos-chk').prop('checked', true).trigger('change');
    });
    $('#btnPosNone').on('click', function () {
        $('.pos-chk').prop('checked', false).trigger('change');
    });
    $('#searchPosBox').on('input', function () {
        var q = $(this).val().toLowerCase().trim();
        $('#posCardsGrid .cmi-check-card').each(function () {
            $(this).toggle(!q || ($(this).data('search') || '').indexOf(q) !== -1);
        });
    });
    refreshPos();
});
</script>
@endsection
