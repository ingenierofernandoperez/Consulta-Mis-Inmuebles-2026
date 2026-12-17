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
        'subtitle' => 'Actualiza el nombre, estado o descripción del cargo.',
        'actions' => [
            ['url' => route('backoffice.position.show', $position), 'label' => 'Ver Detalle', 'icon' => 'visibility'],
            ['url' => route('backoffice.position.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.position.update', $position) }}">
        @csrf
        @method('PUT')
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">work</i>
                <div>
                    <h6>Información del Cargo</h6>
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
            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.position.show', $position) }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cambios</button>
            </div>
        </div>
    </form>
</div>
@endsection
