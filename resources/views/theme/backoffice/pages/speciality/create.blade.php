@extends('theme.backoffice.layouts.admin')

@section('title', 'Nueva Especialidad | Módulo: Especialidades')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.speciality.index') }}" style="color:black;">Especialidades</a></li>
    <li class="breadcrumb-item active">Nueva Especialidad</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'school',
        'title' => 'Crear Nueva Especialidad',
        'subtitle' => 'Registra una especialidad inmobiliaria, jurídica o técnica para el equipo.',
        'actions' => [
            ['url' => route('backoffice.speciality.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.speciality.store') }}">
        @csrf
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">school</i>
                <div>
                    <h6>Datos de la Especialidad</h6>
                    <p>Define el nombre, estado y alcance técnico de esta especialidad.</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre de la Especialidad <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name') }}" required maxlength="255" placeholder="Ej. Avalúos Urbanos y Rurales">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="active">Estado</label>
                    <select id="active" name="active" class="cmi-select browser-default">
                        <option value="Si" {{ old('active', 'Si') === 'Si' ? 'selected' : '' }}>Activa (Sí)</option>
                        <option value="No" {{ old('active') === 'No' ? 'selected' : '' }}>Inactiva (No)</option>
                    </select>
                </div>
                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción detallada <small style="color:#64748b;font-weight:500;">(soporta perfiles profesionales extensos, registros R.A.A. / A.N.A. y normativas)</small></label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="7" placeholder="Describe en qué consiste esta área de especialidad, registros habilitantes y alcances profesionales...">{{ old('description') }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.speciality.index') }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Especialidad</button>
            </div>
        </div>
    </form>
</div>
@endsection
