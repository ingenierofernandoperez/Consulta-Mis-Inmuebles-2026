@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Permiso | Módulo: Permisos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.permission.index') }}" style="color:black;">Permisos</a></li>
    <li class="breadcrumb-item active">Nuevo Permiso</li>
@endsection

@section('content')
@php
    $selectedRole = old('role_id', $preselectedRoleId ?? '');
    $uniqueTemplates = ($permissions ?? collect())->unique('slug')->values();
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'vpn_key',
        'title' => 'Crear Nuevo Permiso',
        'subtitle' => 'Asocia un permiso nuevo o reutiliza una plantilla existente para otro rol.',
        'actions' => [
            ['url' => route('backoffice.permission.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="post" action="{{ route('backoffice.permission.store') }}">
        @csrf
        <input type="hidden" name="save_and_new" id="saveAndNewFlag" value="0">

        <div class="cmi-form-section">
            <div class="cmi-form-section-head">
                <i class="material-icons">vpn_key</i>
                <div>
                    <h6>Datos del Permiso</h6>
                    <p>Puedes elegir una plantilla de permiso existente para copiar su nombre y prefijo en un clic.</p>
                </div>
            </div>

            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="role_id">Rol al que pertenece <span class="req">*</span></label>
                    <select id="role_id" name="role_id" class="cmi-select select2 browser-default" required>
                        <option value="">Selecciona un rol...</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $selectedRole == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="permTemplate">Copiar desde permiso existente (Opcional)</label>
                    <select id="permTemplate" class="cmi-select select2 browser-default">
                        <option value="">— Escribir manualmente —</option>
                        @foreach($uniqueTemplates as $tpl)
                            <option value="{{ $tpl->slug }}" data-name="{{ $tpl->name }}" data-slug="{{ $tpl->slug }}" data-desc="{{ strip_tags((string) $tpl->description) }}">
                                {{ $tpl->name }} ({{ $tpl->slug }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="name">Nombre del Permiso <span class="req">*</span></label>
                    <input id="name" type="text" name="name" class="cmi-input browser-default" value="{{ old('name') }}" required maxlength="255" placeholder="Ej. Listar Inmuebles">
                    @error('name')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl" for="slug">Prefijo técnico (Slug)</label>
                    <input id="slug" type="text" name="slug" class="cmi-input browser-default" value="{{ old('slug') }}" maxlength="255" placeholder="Ej. index-property">
                    <span class="cmi-help">Debe coincidir con el prefijo usado por las Policies del sistema (ej. <code>index-user</code>, <code>create-role</code>).</span>
                    @error('slug')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>

                <div class="cmi-field span-full">
                    <label class="cmi-lbl" for="description">Descripción</label>
                    <textarea id="description" name="description" class="cmi-textarea browser-default" rows="3" placeholder="Explica brevemente qué acción habilita este permiso...">{{ old('description') }}</textarea>
                    @error('description')<span class="cmi-err">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.permission.index') }}" class="cmi-btn-cancel">Cancelar</a>
                <button type="submit" class="cmi-btn-cancel" onclick="document.getElementById('saveAndNewFlag').value='1';" style="border-color:#1b5e20;color:#1b5e20 !important;">
                    <i class="material-icons" style="font-size:17px;">add</i> Guardar y Crear Otro
                </button>
                <button type="submit" class="cmi-btn-save" onclick="document.getElementById('saveAndNewFlag').value='0';">
                    <i class="material-icons">save</i> Guardar Permiso
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('foot')
<script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
<script type="text/javascript">
$(function () {
    $('.select2').select2({ width: '100%' });

    var manualSlug = false;
    $('#slug').on('input', function () { manualSlug = $(this).val().trim().length > 0; });

    $('#name').on('input', function () {
        if (manualSlug) return;
        var s = $(this).val().toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        $('#slug').val(s);
    });

    $('#permTemplate').on('change', function () {
        var opt = $(this).find('option:selected');
        if (!opt.val()) return;
        $('#name').val(opt.data('name') || '');
        $('#slug').val(opt.data('slug') || '');
        if (!$('#description').val()) {
            $('#description').val(opt.data('desc') || '');
        }
        manualSlug = true;
    });
});
</script>
@endsection
