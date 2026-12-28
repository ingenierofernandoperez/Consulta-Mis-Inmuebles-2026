@extends('theme.backoffice.layouts.admin')

@section('title', (!empty($isCreate) ? 'Crear ' : 'Editar ') . $meta['singular'])

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.' . $meta['route_prefix'] . '.index') }}" style="color:#0f172a;">{{ $meta['plural'] }}</a></li>
    <li class="breadcrumb-item active">{{ !empty($isCreate) ? 'Crear' : 'Editar #' . $record->id }}</li>
@endsection

@section('content')
@php
    $rp = $meta['route_prefix'];
    $cf = $meta['code_field'];
    $creating = !empty($isCreate);
    $actionUrl = $creating ? route("backoffice.{$rp}.store") : route("backoffice.{$rp}.update", $record->id);
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $creating ? 'add_circle_outline' : 'edit',
        'title' => ($creating ? 'Nuevo ' : 'Editar ') . $meta['singular'],
        'subtitle' => 'Administra los parámetros del catálogo ' . $meta['plural'] . '.',
        'actions' => array_values(array_filter([
            !$creating ? ['label' => 'Ver Detalle', 'url' => route("backoffice.{$rp}.show", $record->id), 'icon' => 'visibility'] : null,
            ['label' => 'Volver al Listado', 'url' => route("backoffice.{$rp}.index"), 'icon' => 'arrow_back'],
        ])),
    ])

    <div class="card">
        <div class="card-content">
            <form method="POST" action="{{ $actionUrl }}">
                @csrf
                @if(!$creating) @method('PUT') @endif

                <div class="row">
                    <div class="col s12 m5" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Nombre *</label>
                        <input type="text" name="name" required class="browser-default" value="{{ old('name', $record->name) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">{{ $meta['code_label'] }}</label>
                        <input type="text" name="{{ $cf }}" class="browser-default" value="{{ old($cf, $record->{$cf}) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m3" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Estado</label>
                        <select name="active" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="Si" {{ old('active', $record->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo</option>
                            <option value="No" {{ old('active', $record->active) === 'No' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:10px;">
                    <a href="{{ route("backoffice.{$rp}.index") }}" class="btn grey lighten-3 black-text" style="border-radius:9px;">Cancelar</a>
                    <button type="submit" class="btn green darken-2" style="color:#ffffff !important;border-radius:9px;">
                        <i class="material-icons left">save</i>{{ $creating ? 'Guardar' : 'Actualizar' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
