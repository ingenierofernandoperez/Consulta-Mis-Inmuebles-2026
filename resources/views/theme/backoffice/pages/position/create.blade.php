@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Cargo | Módulo: Cargos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <style>
        .cmi-pos-tpl-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 8px;
        }
        .cmi-pos-tpl-chip {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #14532d !important;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .cmi-pos-tpl-chip:hover {
            background: #1b5e20;
            border-color: #14532d;
            color: #ffffff !important;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.position.index') }}" style="color:black;">Cargos</a></li>
    <li class="breadcrumb-item active">Nuevo Cargo</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'work',
        'title' => 'Crear Nuevo Cargo',
        'subtitle' => 'Registra un cargo organizacional para Usuarios, Carnets Corporativos, Perfil de Agentes y Agenda.',
        'actions' => [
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

    {{-- Plantillas sugeridas en 1 clic --}}
    <div class="cmi-form-section" style="margin-bottom:16px;">
        <div class="cmi-form-section-head" style="margin-bottom:6px;">
            <i class="material-icons">auto_fix_high</i>
            <div>
                <h6>Plantillas Rápidas de Cargos Inmobiliarios</h6>
                <p>Pulsa cualquier sugerencia para precargar nombre, área, orden jerárquico y responsabilidades.</p>
            </div>
        </div>
        <div class="cmi-pos-tpl-bar">
            @foreach($templates ?? [] as $tpl)
                <button type="button" class="cmi-pos-tpl-chip"
                    data-name="{{ $tpl['name'] }}"
                    data-area="{{ $tpl['area'] }}"
                    data-order="{{ $tpl['order'] }}"
                    data-desc="{{ $tpl['desc'] }}">
                    + {{ $tpl['name'] }}
                </button>
            @endforeach
        </div>
    </div>

    <form method="post" action="{{ route('backoffice.position.store') }}">
        @csrf
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">work</i>
                <div>
                    <h6>1. Datos del Cargo</h6>
                    <p>Define el nombre, área organizacional, jerarquía, estado y funciones principales.</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre del Cargo <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name') }}" required maxlength="255" placeholder="Ej. Agente Inmobiliario Superior (Senior)">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="area">Área Organizacional</label>
                    <select id="area" name="area" class="cmi-select browser-default">
                        @foreach($areas ?? [] as $k => $lbl)
                            <option value="{{ $k }}" {{ old('area', 'Comercial e Inmobiliaria') === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="hierarchy_order">Orden Jerárquico (menor = mayor prioridad)</label>
                    <input id="hierarchy_order" type="number" name="hierarchy_order" min="0" max="9999" class="cmi-input browser-default" value="{{ old('hierarchy_order', 20) }}">
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="active">Estado</label>
                    <select id="active" name="active" class="cmi-select browser-default">
                        <option value="Si" {{ old('active', 'Si') === 'Si' ? 'selected' : '' }}>Activo (Sí)</option>
                        <option value="No" {{ old('active') === 'No' ? 'selected' : '' }}>Inactivo (No)</option>
                    </select>
                </div>
                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción y Responsabilidades</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4" placeholder="Describe las funciones, alcance comercial o responsabilidades de este cargo...">{{ old('description') }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- 2. Asignación opcional inmediata de usuarios --}}
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">group_add</i>
                <div>
                    <h6>2. Asignar Colaboradores a este Cargo (Opcional)</h6>
                    <p>Selecciona los usuarios activos que desempeñan este cargo (se reflejará en su ficha, carnet y perfil).</p>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <input type="text" id="filterPosUsers" class="cmi-input browser-default" style="max-width:340px;" placeholder="Filtrar colaboradores por nombre o documento...">
            </div>
            @php $oldUsers = (array) old('users', []); @endphp
            <div class="cmi-check-grid" id="posUsersGrid">
                @foreach($allUsers ?? [] as $u)
                    @php
                        $uName = $u->fullname ?: trim($u->name . ' ' . $u->last_name);
                        $isSel = in_array((string) $u->id, array_map('strval', $oldUsers), true);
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
                <a href="{{ route('backoffice.position.index') }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cargo</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script>
(function () {
    document.querySelectorAll('.cmi-pos-tpl-chip').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('name').value = this.getAttribute('data-name') || '';
            document.getElementById('area').value = this.getAttribute('data-area') || 'Comercial e Inmobiliaria';
            document.getElementById('hierarchy_order').value = this.getAttribute('data-order') || '20';
            document.getElementById('description').value = this.getAttribute('data-desc') || '';
            document.getElementById('name').focus();
        });
    });

    document.querySelectorAll('.pos-u-chk').forEach(function (chk) {
        chk.addEventListener('change', function () {
            var card = this.closest('.cmi-check-card');
            if (card) card.classList.toggle('is-checked', this.checked);
        });
    });

    var flt = document.getElementById('filterPosUsers');
    if (flt) {
        flt.addEventListener('input', function () {
            var q = (this.value || '').toLowerCase().trim();
            document.querySelectorAll('#posUsersGrid .cmi-check-card').forEach(function (c) {
                var hay = c.getAttribute('data-search') || '';
                c.style.display = (!q || hay.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
})();
</script>
@endsection
