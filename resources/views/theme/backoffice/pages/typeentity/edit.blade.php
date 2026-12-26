@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Categoría: ' . $typeentity->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeentity.index') }}" style="color:black;">Tipos de Entidades</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Categoría: ' . $typeentity->name,
        'subtitle' => 'Ajusta la clasificación, visibilidad en el Directorio Público Frontend, color y descripción.',
        'actions' => [
            ['url' => route('backoffice.typeentity.show', $typeentity), 'label' => 'Ver Detalle', 'icon' => 'visibility'],
            ['url' => route('backoffice.typeentity.index'), 'label' => 'Volver al Listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            <form method="POST" action="{{ route('backoffice.typeentity.update', $typeentity) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col s12 m6">
                        <label style="font-weight:700;color:#0f172a;">Nombre de la Categoría *</label>
                        <input type="text" name="name" value="{{ old('name', $typeentity->name) }}" required class="browser-default" style="width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px;margin-top:6px;">
                        @error('name') <small style="color:#dc2626;font-weight:700;">{{ $message }}</small> @enderror
                    </div>

                    <div class="col s12 m3">
                        <label style="font-weight:700;color:#0f172a;">Prefijo / Sigla</label>
                        <input type="text" name="prefix" value="{{ old('prefix', $typeentity->prefix) }}" maxlength="20" class="browser-default" style="width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px;margin-top:6px;text-transform:uppercase;">
                    </div>

                    <div class="col s12 m3">
                        <label style="font-weight:700;color:#0f172a;">Color distintivo</label>
                        <input type="color" name="color" value="{{ old('color', $typeentity->color ?: '#15803d') }}" style="width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:4px;margin-top:6px;cursor:pointer;">
                    </div>
                </div>

                <div class="row" style="margin-top:14px;">
                    <div class="col s12 m3">
                        <label style="font-weight:700;color:#0f172a;">¿Mostrar en Frontend Web? *</label>
                        <select name="show_in_frontend" class="browser-default" style="width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px;margin-top:6px;">
                            <option value="Si" {{ old('show_in_frontend', $typeentity->show_in_frontend ?? 'No') === 'Si' ? 'selected' : '' }}>Sí — Visible en Frontend</option>
                            <option value="No" {{ old('show_in_frontend', $typeentity->show_in_frontend ?? 'No') === 'No' ? 'selected' : '' }}>No — Solo Panel Interno</option>
                        </select>
                    </div>

                    <div class="col s12 m3">
                        <label style="font-weight:700;color:#0f172a;">Clasificación</label>
                        <select name="is_real_estate" class="browser-default" style="width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px;margin-top:6px;">
                            <option value="Si" {{ old('is_real_estate', $typeentity->is_real_estate ?? 'No') === 'Si' ? 'selected' : '' }}>Gestión Inmobiliaria</option>
                            <option value="No" {{ old('is_real_estate', $typeentity->is_real_estate ?? 'No') === 'No' ? 'selected' : '' }}>Entorno Cercano</option>
                        </select>
                    </div>

                    <div class="col s12 m3">
                        <label style="font-weight:700;color:#0f172a;">Estado</label>
                        <select name="active" class="browser-default" style="width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px;margin-top:6px;">
                            <option value="Si" {{ old('active', $typeentity->active ?? 'Si') === 'Si' ? 'selected' : '' }}>Activa</option>
                            <option value="No" {{ old('active', $typeentity->active ?? 'Si') === 'No' ? 'selected' : '' }}>Inactiva</option>
                        </select>
                    </div>

                    <div class="col s12 m3">
                        <label style="font-weight:700;color:#0f172a;">Ícono Material</label>
                        <input type="text" name="icon" value="{{ old('icon', $typeentity->icon) }}" placeholder="Ej: gavel, place" class="browser-default" style="width:100%;height:42px;border:1px solid #cbd5e1;border-radius:10px;padding:0 12px;margin-top:6px;">
                    </div>
                </div>

                <div class="row" style="margin-top:14px;">
                    <div class="col s12">
                        <label style="font-weight:700;color:#0f172a;">Descripción</label>
                        <textarea name="description" rows="4" class="browser-default" style="width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:10px 12px;margin-top:6px;">{{ old('description', $typeentity->description) }}</textarea>
                    </div>
                </div>

                <div class="row" style="margin-top:18px;">
                    <div class="col s12" style="display:flex;justify-content:flex-end;gap:10px;">
                        <a href="{{ route('backoffice.typeentity.index') }}" class="btn" style="background:#f1f5f9;color:#1e293b !important;box-shadow:none;border-radius:10px;text-transform:none;font-weight:700;">Cancelar</a>
                        <button type="submit" class="btn" style="background:#15803d;color:#ffffff !important;border-radius:10px;text-transform:none;font-weight:700;">
                            <i class="material-icons left">save</i> Actualizar Categoría
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
