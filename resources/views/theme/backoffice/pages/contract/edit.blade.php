@extends('theme.backoffice.layouts.admin')

@section('title', (!empty($isCreate) ? 'Crear' : 'Editar') . ' Contrato')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.contract.index') }}" style="color:#0f172a;">Contratos</a></li>
    <li class="breadcrumb-item active">{{ !empty($isCreate) ? 'Crear' : 'Editar #' . $contract->id }}</li>
@endsection

@section('content')
@php
    $creating = !empty($isCreate);
    $actionUrl = $creating ? route('backoffice.contract.store') : route('backoffice.contract.update', $contract->id);
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $creating ? 'add_circle_outline' : 'edit',
        'title' => $creating ? 'Nuevo Contrato' : ('Editar Contrato #' . $contract->id),
        'subtitle' => 'Asocia el inmueble, fechas de vigencia y las partes responsables.',
        'actions' => array_values(array_filter([
            !$creating ? ['label' => 'Ver Detalle', 'url' => route('backoffice.contract.show', $contract->id), 'icon' => 'visibility'] : null,
            ['label' => 'Volver al Listado', 'url' => route('backoffice.contract.index'), 'icon' => 'arrow_back'],
        ])),
    ])

    <div class="card">
        <div class="card-content">
            <form method="POST" action="{{ $actionUrl }}">
                @csrf
                @if(!$creating) @method('PUT') @endif

                <div class="row">
                    <div class="col s12 m6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Nombre / Título del Contrato *</label>
                        <input type="text" name="name" required class="browser-default" value="{{ old('name', $contract->name) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m3" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Código / Símbolo</label>
                        <input type="text" name="symbol" class="browser-default" value="{{ old('symbol', $contract->symbol) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m3" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Estado</label>
                        <select name="active" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="Si" {{ old('active', $contract->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo</option>
                            <option value="No" {{ old('active', $contract->active) === 'No' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col s12 m6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Fecha Inicio</label>
                        <input type="date" name="date_ini" class="browser-default" value="{{ old('date_ini', $contract->date_ini) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Fecha Fin</label>
                        <input type="date" name="date_end" class="browser-default" value="{{ old('date_end', $contract->date_end) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Inmueble</label>
                        <select name="property_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Ninguno --</option>
                            @foreach(($properties ?? []) as $p)
                                <option value="{{ $p->id }}" {{ (string) old('property_id', $contract->property_id) === (string) $p->id ? 'selected' : '' }}>[{{ $p->code }}] {{ \Illuminate\Support\Str::limit($p->title, 65) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col s12 m6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Agente</label>
                        <select name="agent_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Sin asignar --</option>
                            @foreach(($agents ?? []) as $u)
                                <option value="{{ $u->id }}" {{ (string) old('agent_id', $contract->agent_id) === (string) $u->id ? 'selected' : '' }}>{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col s12 m4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Propietario</label>
                        <select name="owner_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Sin asignar --</option>
                            @foreach(($owners ?? []) as $u)
                                <option value="{{ $u->id }}" {{ (string) old('owner_id', $contract->owner_id) === (string) $u->id ? 'selected' : '' }}>{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col s12 m4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Arrendatario</label>
                        <select name="tenant_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Sin asignar --</option>
                            @foreach(($tenants ?? []) as $u)
                                <option value="{{ $u->id }}" {{ (string) old('tenant_id', $contract->tenant_id) === (string) $u->id ? 'selected' : '' }}>{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col s12 m4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Codeudor</label>
                        <select name="debot_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Sin asignar --</option>
                            @foreach(($debtors ?? []) as $u)
                                <option value="{{ $u->id }}" {{ (string) old('debot_id', $contract->debot_id) === (string) $u->id ? 'selected' : '' }}>{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:10px;">
                    <a href="{{ route('backoffice.contract.index') }}" class="btn grey lighten-3 black-text" style="border-radius:9px;">Cancelar</a>
                    <button type="submit" class="btn green darken-2" style="color:#ffffff !important;border-radius:9px;">
                        <i class="material-icons left">save</i>{{ $creating ? 'Guardar Contrato' : 'Actualizar Contrato' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
