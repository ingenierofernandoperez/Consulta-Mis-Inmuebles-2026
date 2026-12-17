@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Rol: ' . $role->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.role.index') }}" style="color:black;">Roles</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
@php
    $isSystemAdmin = ($role->slug === config('app.administrador_role'));
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Rol: ' . $role->name,
        'subtitle' => 'Actualiza el nombre, prefijo técnico o descripción del rol.',
        'actions' => [
            ['url' => route('backoffice.role.show', $role), 'label' => 'Ver Detalle', 'icon' => 'visibility'],
            ['url' => route('backoffice.role.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.role.update', $role) }}">
        @csrf
        @method('PUT')
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">security</i>
                <div>
                    <h6>Información del Rol</h6>
                    <p>ID #{{ $role->id }} · Registrado {{ $role->createdData() }}</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre del Rol <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name', $role->name) }}" required maxlength="255">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="slug">Prefijo (Slug)</label>
                    <input id="slug" type="text" name="slug" class="cmi-input browser-default" value="{{ old('slug', $role->slug) }}" maxlength="255" {{ $isSystemAdmin ? 'readonly' : '' }}>
                    @if($isSystemAdmin)
                        <span class="cmi-help">El prefijo del rol Administrador está protegido para preservar el acceso del sistema.</span>
                    @endif
                    @error('slug')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4">{{ old('description', strip_tags(html_entity_decode((string) $role->description))) }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.role.show', $role) }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cambios</button>
            </div>
        </div>
    </form>
</div>
@endsection
