@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Cita ' . ($appointment->code ?: ('#' . $appointment->id)))

@section('breadcrumbs')
    <li><a href="{{ route('backoffice.administracion.show') }}">Administración</a></li>
    <li><a href="{{ route('backoffice.agenda.index') }}">Agenda de Visitas y Citas</a></li>
    <li class="active">{{ $appointment->code ?: ('#' . $appointment->id) }}</li>
@endsection

@section('content')
@php
    $tm = $appointment->typeMeta();
    $sm = $appointment->statusMeta();
    $pm = $appointment->priorityMeta();
    $gcalUrl = $appointment->googleCalendarUrl();
    $waClient = $appointment->whatsappClientUrl();
@endphp

@include('theme.backoffice.layouts.includes.module-hero', [
    'icon' => 'event_note',
    'title' => ($appointment->code ? ($appointment->code . ' · ') : '') . $appointment->title,
    'subtitle' => $tm['label'] . ' · ' . $appointment->dateString() . ' de ' . $appointment->start_time . ' a ' . $appointment->resolvedEndTime(),
    'actions' => array_filter([
        ['label' => 'Volver al Calendario', 'url' => route('backoffice.agenda.index'), 'icon' => 'calendar_month'],
        $gcalUrl ? ['label' => 'Abrir en Google Calendar', 'url' => $gcalUrl, 'icon' => 'event', 'primary' => true, 'blank' => true] : null,
    ]),
])

<div class="row">
    <div class="col s12 m8">
        <div class="card" style="border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 4px 16px rgba(15,23,42,.05);">
            <div class="card-content">
                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                    <span style="padding:4px 12px;border-radius:999px;font-size:12px;font-weight:800;background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">Estado: {{ $sm['label'] }}</span>
                    <span style="padding:4px 12px;border-radius:999px;font-size:12px;font-weight:800;background:{{ $tm['bg'] }};color:{{ $tm['color'] }};border:1px solid {{ $tm['border'] }};">{{ $tm['label'] }}</span>
                    <span style="padding:4px 12px;border-radius:999px;font-size:12px;font-weight:800;background:{{ $pm['bg'] }};color:{{ $pm['color'] }};">Prioridad: {{ $pm['label'] }}</span>
                    <span style="padding:4px 12px;border-radius:999px;font-size:12px;font-weight:700;background:#f1f5f9;color:#334155;">Origen: {{ ucfirst($appointment->source) }}</span>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;margin-bottom:18px;">
                    <div>
                        <small style="color:#64748b;font-weight:700;display:block;">FECHA Y HORARIO</small>
                        <strong style="font-size:15px;color:#0f172a;">{{ $appointment->dateString() }} · {{ $appointment->start_time }} – {{ $appointment->resolvedEndTime() }}</strong>
                        <div style="font-size:12px;color:#475569;">Duración: {{ $appointment->duration_minutes ?: 60 }} minutos</div>
                    </div>
                    <div>
                        <small style="color:#64748b;font-weight:700;display:block;">LUGAR ({{ \App\Models\AgendaAppointment::locationOptions()[$appointment->location_type] ?? $appointment->location_type }})</small>
                        <strong style="font-size:14px;color:#0f172a;">{{ $appointment->resolvedLocationAddress() }}</strong>
                    </div>
                    <div>
                        <small style="color:#64748b;font-weight:700;display:block;">CONTACTO / CLIENTE</small>
                        <strong style="font-size:14.5px;color:#0f172a;">{{ $appointment->resolvedClientDisplay() }}</strong>
                        @if($appointment->resolvedClientPhone())
                            <div style="font-size:12.5px;color:#15803d;font-weight:700;">Tel: {{ $appointment->resolvedClientPhone() }}</div>
                        @endif
                        @if($appointment->resolvedClientEmail())
                            <div style="font-size:12px;color:#475569;">{{ $appointment->resolvedClientEmail() }}</div>
                        @endif
                    </div>
                    <div>
                        <small style="color:#64748b;font-weight:700;display:block;">AGENTE(S) ASOCIADOS AL INMUEBLE / CITA</small>
                        @php $__agCol = $resolvedAgents ?? $appointment->resolvedAgents(); @endphp
                        @if($__agCol->isNotEmpty())
                            @foreach($__agCol as $__agItem)
                                <div style="margin-top:3px;">
                                    <strong style="font-size:13.8px;color:#0f172a;">{{ $__agItem->fullname ?: $__agItem->name }}</strong>
                                    @if(!empty($__agItem->phone))
                                        <span style="font-size:11.8px;color:#15803d;font-weight:700;">· {{ $__agItem->phone }}</span>
                                    @endif
                                    @if(!empty($__agItem->email))
                                        <div style="font-size:11.5px;color:#475569;">{{ $__agItem->email }}</div>
                                    @endif
                                </div>
                            @endforeach
                            <div style="font-size:11px;color:#15803d;font-weight:700;margin-top:4px;">✓ Pre-invitados automáticamente en Google Calendar</div>
                        @else
                            <strong style="font-size:14.5px;color:#0f172a;">{{ optional($appointment->agent)->fullname ?: optional($appointment->agent)->name ?: 'Sin asignar' }}</strong>
                        @endif
                    </div>
                </div>

                @if($appointment->property)
                    <div style="padding:14px 16px;background:#ecfdf5;border:1px solid #86efac;border-radius:11px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                        <div>
                            <small style="color:#15803d;font-weight:800;display:block;">INMUEBLE RELACIONADO</small>
                            <strong style="color:#0f172a;font-size:14.5px;">Cód. {{ $appointment->property->code }} — {{ $appointment->property->title }}</strong>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ url('detalle-de-inmueble/' . $appointment->property->slug) }}" target="_blank" class="btn btn-small green darken-3 white-text">Ver en Web</a>
                            <a href="{{ route('backoffice.property.edit', $appointment->property) }}" class="btn btn-small blue darken-2 white-text">Editar Inmueble</a>
                        </div>
                    </div>
                @endif

                @if($appointment->service)
                    <div style="padding:14px 16px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:11px;margin-bottom:14px;">
                        <small style="color:#1d4ed8;font-weight:800;display:block;">SERVICIO RELACIONADO</small>
                        <strong style="color:#0f172a;font-size:14.5px;">{{ $appointment->service->name }}</strong>
                    </div>
                @endif

                @if($channels['is_appraisal'])
                    <div style="padding:14px 16px;background:linear-gradient(135deg,#faf5ff,#fefce8);border:1px solid #d8b4fe;border-radius:11px;margin-bottom:14px;">
                        <strong style="color:#581c87;display:block;margin-bottom:4px;">Canal Directo de Avalúos Certificados R.A.A.</strong>
                        <div style="font-size:13px;color:#1e293b;">
                            WhatsApp: <a href="{{ \App\Support\AppraisalContact::whatsappUrl() }}" target="_blank" style="color:#15803d;font-weight:800;">{{ $channels['whatsapp_display'] }}</a> ·
                            Correo: <a href="mailto:{{ $channels['email'] }}" style="color:#581c87;font-weight:800;">{{ $channels['email'] }}</a> ·
                            Sitio Web: <a href="{{ $channels['website_url'] }}" target="_blank" style="color:#1d4ed8;font-weight:800;">{{ $channels['website_display'] }}</a>
                        </div>
                    </div>
                @endif

                @if($attendees->isNotEmpty())
                    <div style="margin-bottom:14px;">
                        <strong style="font-size:13px;color:#334155;display:block;margin-bottom:6px;">Personas Participantes:</strong>
                        <div style="display:flex;flex-wrap:wrap;gap:6px;">
                            @foreach($attendees as $att)
                                <span style="padding:4px 10px;border-radius:999px;background:#f1f5f9;border:1px solid #cbd5e1;font-size:12px;font-weight:700;color:#0f172a;">
                                    {{ $att->fullname ?: $att->name }} ({{ $att->email }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($appointment->notes))
                    <div style="padding:14px 16px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;">
                        <strong style="display:block;margin-bottom:6px;color:#0f172a;">Observaciones / Notas:</strong>
                        <div style="white-space:pre-line;color:#334155;font-size:13.5px;">{{ $appointment->notes }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col s12 m4">
        <div class="card" style="border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 4px 16px rgba(15,23,42,.05);">
            <div class="card-content">
                <h6 style="margin:0 0 14px;font-weight:800;color:#14532d;">Acciones Rápidas</h6>
                <div style="display:flex;flex-direction:column;gap:9px;">
                    @foreach(['confirmada' => ['Confirmar Cita', 'green darken-3'], 'realizada' => ['Marcar como Realizada', 'blue darken-2'], 'cancelada' => ['Cancelar Cita', 'orange darken-3']] as $stKey => $stBtn)
                        @if($appointment->status !== $stKey)
                            <form method="POST" action="{{ route('backoffice.agenda.status', $appointment->id) }}" style="margin:0;">
                                @csrf
                                <input type="hidden" name="status" value="{{ $stKey }}">
                                <input type="hidden" name="notify" value="1">
                                <button type="submit" class="btn {{ $stBtn[1] }} white-text" style="width:100%;border-radius:9px;">{{ $stBtn[0] }}</button>
                            </form>
                        @endif
                    @endforeach

                    <form method="POST" action="{{ route('backoffice.agenda.status', $appointment->id) }}" style="margin:0;">
                        @csrf
                        <input type="hidden" name="action" value="remind">
                        <button type="submit" class="btn purple darken-2 white-text" style="width:100%;border-radius:9px;">Enviar Recordatorio Interno</button>
                    </form>

                    @if($waClient)
                        <a href="{{ $waClient }}" target="_blank" rel="noopener" class="btn green accent-4 white-text" style="width:100%;border-radius:9px;">Confirmar por WhatsApp</a>
                    @endif

                    @if($gcalUrl)
                        <a href="{{ $gcalUrl }}" target="_blank" rel="noopener" class="btn teal darken-2 white-text" style="width:100%;border-radius:9px;">Abrir en Google Calendar</a>
                    @endif

                    <form method="POST" action="{{ route('backoffice.agenda.destroy', $appointment->id) }}" onsubmit="return confirm('¿Enviar esta cita a la papelera y liberar el horario?');" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn red darken-2 white-text" style="width:100%;border-radius:9px;">Enviar a Papelera</button>
                    </form>
                </div>

                @if($appointment->notification)
                    @php $stats = $appointment->notification->readStats(); @endphp
                    <div style="margin-top:18px;padding-top:14px;border-top:1px solid #e2e8f0;">
                        <strong style="display:block;font-size:13px;color:#14532d;margin-bottom:6px;">Seguimiento de Notificación Interna</strong>
                        <div style="font-size:12.5px;color:#475569;">
                            Confirmadas de lectura: <strong>{{ $stats['read'] }} / {{ $stats['total'] }}</strong> ({{ $stats['percentage'] }}%)
                        </div>
                        <a href="{{ route('backoffice.notification.show', $appointment->notification->id) }}" style="font-size:12.5px;font-weight:700;color:#1b5e20;">Ver detalle de lectura →</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
