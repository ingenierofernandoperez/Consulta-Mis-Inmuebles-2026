@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Rol | Módulo: Roles')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.role.index') }}" style="color:black;">Roles</a></li>
    <li class="breadcrumb-item active">Nuevo Rol</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_moderator',
        'title' => 'Crear Nuevo Rol',
        'subtitle' => 'Define el nombre, prefijo técnico (slug) y alcance funcional del rol.',
        'actions' => [
            ['url' => route('backoffice.role.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.role.store') }}">
        @csrf
        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">security</i>
                <div>
                    <h6>Datos del Rol</h6>
                    <p>El prefijo se genera automáticamente y puedes ajustarlo si lo necesitas.</p>
                </div>
            </div>
            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre del Rol <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name') }}" required maxlength="255" placeholder="Ej. Supervisor Comercial">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field">
                    <label class="cmi-lbl" for="slug">Prefijo (Slug)</label>
                    <input id="slug" type="text" name="slug" class="cmi-input browser-default" value="{{ old('slug') }}" maxlength="255" placeholder="supervisor-comercial">
                    <span class="cmi-help">Se usa internamente para identificar el rol en las reglas de seguridad.</span>
                    @error('slug')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="4" placeholder="Describe las responsabilidades y alcance de este rol...">{{ old('description') }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.role.index') }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Rol</button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script type="text/javascript">
$(function () {
    var manualSlug = false;
    $('#slug').on('input', function () { manualSlug = $(this).val().trim().length > 0; });
    $('#name').on('input', function () {
        if (manualSlug) return;
        var s = $(this).val().toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        $('#slug').val(s);
    });
});
</script>
@endsection
