@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Permiso: ' . $permission->name)

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.permission.index') }}" style="color:black;">Permisos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Permiso: ' . $permission->name,
        'subtitle' => 'Modifica el rol asociado, nombre, prefijo técnico o descripción.',
        'actions' => [
            ['url' => route('backoffice.permission.show', $permission), 'label' => 'Ver Detalle', 'icon' => 'visibility'],
            ['url' => route('backoffice.permission.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.permission.update', $permission) }}">
        @csrf
        @method('PUT')
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">vpn_key</i>
                <div>
                    <h6>Información del Permiso</h6>
                    <p>ID #{{ $permission->id }} · Registrado {{ $permission->createdData() }}</p>
                </div>
            </div>
            <div class="cmi-form-grid">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="role_id">Rol Asociado <span class="req">*</span></label>
                    <select id="role_id" name="role_id" class="cmi-select select2 browser-default" required>
                        <option value="">Selecciona un rol...</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $permission->role_id) == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre del Permiso <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name', $permission->name) }}" required maxlength="255">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="slug">Prefijo técnico (Slug)</label>
                    <input id="slug" type="text" name="slug" class="cmi-input browser-default" value="{{ old('slug', $permission->slug) }}" maxlength="255">
                    @error('slug')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4">{{ old('description', strip_tags(html_entity_decode((string) $permission->description))) }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.permission.show', $permission) }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Cambios</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
<script type="text/javascript">$(function () { $('.select2').select2({ width: '100%' }); });</script>
@endsection
