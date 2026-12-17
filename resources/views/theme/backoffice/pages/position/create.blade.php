@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Cargo | Módulo: Cargos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.position.index') }}" style="color:black;">Cargos</a></li>
    <li class="breadcrumb-item active">Nuevo Cargo</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'work_outline',
        'title' => 'Crear Nuevo Cargo',
        'subtitle' => 'Registra un cargo organizacional para asignarlo a los miembros del equipo.',
        'actions' => [
            ['url' => route('backoffice.position.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.position.store') }}">
        @csrf
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">work</i>
                <div>
                    <h6>Datos del Cargo</h6>
                    <p>Define el nombre, estado y funciones principales del cargo.</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre del Cargo <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name') }}" required maxlength="255" placeholder="Ej. Asesor Comercial Senior">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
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
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4" placeholder="Describe brevemente las funciones asociadas a este cargo...">{{ old('description') }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.position.index') }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cargo</button>
            </div>
        </div>
    </form>
</div>
@endsection
