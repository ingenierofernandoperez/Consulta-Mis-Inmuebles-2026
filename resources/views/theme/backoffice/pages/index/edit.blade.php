@extends('theme.backoffice.layouts.admin')

@section('title', (!empty($isCreate) ? 'Registrar' : 'Editar') . ' Mensaje de Contacto')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.index.index') }}" style="color:#0f172a;">Mensajes y Consultas Web</a></li>
    <li class="breadcrumb-item active">{{ !empty($isCreate) ? 'Registrar' : 'Editar #' . $index->id }}</li>
@endsection

@section('content')
@php
    $creating = !empty($isCreate);
    $formAction = $creating ? route('backoffice.index.store') : route('backoffice.index.update', $index->id);
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => $creating ? 'add_circle_outline' : 'edit',
        'title' => $creating ? 'Registrar Mensaje o Lead' : ('Editar Consulta #' . $index->id),
        'subtitle' => 'Actualiza los datos del solicitante, el agente asignado, la cita o el estado de seguimiento.',
        'actions' => array_values(array_filter([
            !$creating ? ['label' => 'Ver Detalle', 'url' => route('backoffice.index.show', $index->id), 'icon' => 'visibility'] : null,
            ['label' => 'Volver al Listado', 'url' => route('backoffice.index.index'), 'icon' => 'arrow_back'],
        ])),
    ])

    <div class="card">
        <div class="card-content">
            @if(isset($errors) && $errors->any())
                <div style="padding:12px 16px;border-radius:10px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;margin-bottom:16px;">
                    <strong>Revisa los siguientes campos:</strong>
                    <ul style="margin:6px 0 0;padding-left:18px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $formAction }}">
                @csrf
                @if(!$creating)
                    @method('PUT')
                @endif

                <div class="cmi-form-section-head">
                    <i class="material-icons">contact_mail</i>
                    <div>
                        <h6>Datos del Solicitante y Seguimiento</h6>
                        <p>Completa la información comercial y operativa de la consulta.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col s12 m6 l4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Nombre Completo *</label>
                        <input type="text" name="name" class="browser-default" required value="{{ old('name', $index->name) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m6 l4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Teléfono / WhatsApp</label>
                        <input type="text" name="phone" class="browser-default" value="{{ old('phone', $index->phone) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m6 l4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Correo Electrónico</label>
                        <input type="email" name="email" class="browser-default" value="{{ old('email', $index->email) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>

                    <div class="col s12 m6 l4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Tipo de Formulario</label>
                        <select name="type_form_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Seleccionar --</option>
                            @foreach(($typeForms ?? []) as $tf)
                                <option value="{{ $tf->id }}" {{ (string) old('type_form_id', $index->type_form_id) === (string) $tf->id ? 'selected' : '' }}>{{ $tf->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col s12 m6 l4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Agente Responsable</label>
                        <select name="agent_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Sin asignar --</option>
                            @foreach(($agents ?? []) as $ag)
                                <option value="{{ $ag->id }}" {{ (string) old('agent_id', $index->agent_id) === (string) $ag->id ? 'selected' : '' }}>{{ $ag->fullname ?: trim($ag->name . ' ' . $ag->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col s12 m6 l4" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Estado</label>
                        <select name="active" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="Si" {{ old('active', $index->active ?: 'Si') === 'Si' ? 'selected' : '' }}>Activo / Pendiente</option>
                            <option value="No" {{ old('active', $index->active) === 'No' ? 'selected' : '' }}>Atendido / Archivado</option>
                        </select>
                    </div>

                    <div class="col s12 m6 l6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Asunto</label>
                        <input type="text" name="subject" class="browser-default" value="{{ old('subject', $index->subject) }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m3 l3" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Fecha Cita (Opcional)</label>
                        <input type="date" name="date" class="browser-default" value="{{ old('date', $index->date) }}" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>
                    <div class="col s12 m3 l3" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Hora Cita (Opcional)</label>
                        <input type="time" name="time" class="browser-default" value="{{ old('time', $index->time) }}" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;">
                    </div>

                    <div class="col s12 m6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Inmueble Relacionado (Opcional)</label>
                        <select name="property_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Ninguno --</option>
                            @foreach(($properties ?? []) as $pr)
                                <option value="{{ $pr->id }}" {{ (string) old('property_id', $index->property_id) === (string) $pr->id ? 'selected' : '' }}>[{{ $pr->code }}] {{ \Illuminate\Support\Str::limit($pr->title, 65) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col s12 m6" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Servicio Relacionado (Opcional)</label>
                        <select name="service_id" class="browser-default" style="width:100%;height:42px;padding:0 10px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;">
                            <option value="">-- Ninguno --</option>
                            @foreach(($services ?? []) as $sr)
                                <option value="{{ $sr->id }}" {{ (string) old('service_id', $index->service_id) === (string) $sr->id ? 'selected' : '' }}>{{ $sr->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col s12" style="margin-bottom:14px;">
                        <label style="font-weight:700;color:#334155;font-size:0.82rem;">Mensaje / Notas de Seguimiento</label>
                        <textarea name="message" rows="5" class="browser-default" style="width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:9px;margin-top:4px;box-sizing:border-box;font-family:inherit;">{{ old('message', strip_tags((string) ($index->message ?? ''))) }}</textarea>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:10px;">
                    <a href="{{ route('backoffice.index.index') }}" class="btn grey lighten-3 black-text" style="border-radius:9px;">Cancelar</a>
                    <button type="submit" class="btn green darken-2" style="color:#ffffff !important;border-radius:9px;">
                        <i class="material-icons left">save</i>{{ $creating ? 'Guardar Registro' : 'Guardar Cambios' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
