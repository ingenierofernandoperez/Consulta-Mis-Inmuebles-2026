@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Cargo: ' . $position->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.position.index') }}" style="color:black;">Cargos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Cargo: ' . $position->name,
        'subtitle' => 'Actualiza nombre, área, orden jerárquico, estado, responsabilidades y colaboradores asignados.',
        'actions' => [
            ['url' => route('backoffice.position.show', $position), 'label' => 'Ver Detalle', 'icon' => 'visibility'],
            ['url' => route('backoffice.position.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    @if($errors->any())
        <div class="card-panel" style="background:#fef2f2 !important;border:1px solid #fecaca !important;color:#991b1b !important;margin-bottom:16px;padding:14px 18px !important;">
            <strong style="display:block;margin-bottom:6px;">Por favor revisa los siguientes campos:</strong>
            <ul style="margin:0;padding-left:18px;list-style:disc;">
                @foreach($errors->all() as $err)
                    <li style="font-size:0.85rem;">{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('backoffice.position.update', $position) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="sync_users_flag" value="1">

        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">work</i>
                <div>
                    <h6>1. Información del Cargo</h6>
                    <p>ID #{{ $position->id }} · Registrado {{ $position->createdData() }}</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre del Cargo <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name', $position->name) }}" required maxlength="255">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="area">Área Organizacional</label>
                    <select id="area" name="area" class="cmi-select browser-default">
                        @foreach($areas ?? [] as $k => $lbl)
                            <option value="{{ $k }}" {{ old('area', $position->area ?: 'Comercial e Inmobiliaria') === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="hierarchy_order">Orden Jerárquico</label>
                    <input id="hierarchy_order" type="number" name="hierarchy_order" min="0" max="9999" class="cmi-input browser-default" value="{{ old('hierarchy_order', $position->hierarchy_order ?? 50) }}">
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="active">Estado</label>
                    <select id="active" name="active" class="cmi-select browser-default">
                        <option value="Si" {{ old('active', $position->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo (Sí)</option>
                        <option value="No" {{ old('active', $position->active) === 'No' ? 'selected' : '' }}>Inactivo (No)</option>
                    </select>
                </div>
                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción y Responsabilidades</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4">{{ old('description', strip_tags(html_entity_decode((string) $position->description))) }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">group</i>
                <div>
                    <h6>2. Colaboradores Asignados a este Cargo</h6>
                    <p>Marca o desmarca los usuarios vinculados a {{ $position->name }}.</p>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <input type="text" id="filterPosUsersEdit" class="cmi-input browser-default" style="max-width:340px;" placeholder="Filtrar colaboradores por nombre o documento...">
            </div>
            @php $selectedIds = old('sync_users_flag') ? (array) old('users', []) : ($assignedUserIds ?? []); @endphp
            <div class="cmi-check-grid" id="posUsersGridEdit">
                @foreach($allUsers ?? [] as $u)
                    @php
                        $uName = $u->fullname ?: trim($u->name . ' ' . $u->last_name);
                        $isSel = in_array((int) $u->id, array_map('intval', $selectedIds), true);
                    @endphp
                    <label class="cmi-check-card {{ $isSel ? 'is-checked' : '' }}" data-search="{{ mb_strtolower($uName . ' ' . $u->document . ' ' . $u->email, 'UTF-8') }}">
                        <input type="checkbox" class="pos-u-chk" name="users[]" value="{{ $u->id }}" {{ $isSel ? 'checked' : '' }}>
                        <div class="cmi-check-card-body">
                            <strong>{{ $uName }}</strong>
                            <small>{{ $u->document ? ('Doc. ' . $u->document . ' · ') : '' }}{{ $u->email }}</small>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="cmi-form-footer" style="margin-top:20px;">
                <a href="{{ route('backoffice.position.show', $position) }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cambios</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script>
(function () {
    document.querySelectorAll('.pos-u-chk').forEach(function (chk) {
        chk.addEventListener('change', function () {
            var card = this.closest('.cmi-check-card');
            if (card) card.classList.toggle('is-checked', this.checked);
        });
    });
    var flt = document.getElementById('filterPosUsersEdit');
    if (flt) {
        flt.addEventListener('input', function () {
            var q = (this.value || '').toLowerCase().trim();
            document.querySelectorAll('#posUsersGridEdit .cmi-check-card').forEach(function (c) {
                var hay = c.getAttribute('data-search') || '';
                c.style.display = (!q || hay.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
})();
</script>
@endsection
