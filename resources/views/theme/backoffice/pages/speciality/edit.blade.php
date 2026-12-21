@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Especialidad: ' . $speciality->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.speciality.index') }}" style="color:black;">Especialidades</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Especialidad: ' . $speciality->name,
        'subtitle' => 'Actualiza el nombre, estado o descripción de esta especialidad.',
        'actions' => [
            ['url' => route('backoffice.speciality.show', $speciality), 'label' => 'Ver Detalle', 'icon' => 'visibility'],
            ['url' => route('backoffice.speciality.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.speciality.update', $speciality) }}">
        @csrf
        @method('PUT')
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">school</i>
                <div>
                    <h6>Información de la Especialidad</h6>
                    <p>ID #{{ $speciality->id }} · Registrada {{ $speciality->createdData() }}</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre de la Especialidad <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name', $speciality->name) }}" required maxlength="255">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="active">Estado</label>
                    <select id="active" name="active" class="cmi-select browser-default">
                        <option value="Si" {{ old('active', $speciality->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activa (Sí)</option>
                        <option value="No" {{ old('active', $speciality->active) === 'No' ? 'selected' : '' }}>Inactiva (No)</option>
                    </select>
                </div>
                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción detallada <small style="color:#64748b;font-weight:500;">(sin límite de 255 caracteres — soporta textos extensos y saltos de línea)</small></label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="8">{{ old('description', trim(strip_tags(html_entity_decode((string) $speciality->description)))) }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.speciality.show', $speciality) }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cambios</button>
            </div>
        </div>
    </form>
</div>
@endsection
