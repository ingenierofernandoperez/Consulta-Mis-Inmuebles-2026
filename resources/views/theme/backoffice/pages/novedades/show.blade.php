@extends('theme.backoffice.layouts.admin')

@section('title', 'Novedad ' . $novelty->code . ' · Evidencias y Envío Manual')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
    <style>
        .cmi-send-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:16px; }
        .cmi-send-box {
            border:1.5px solid #cbd5e1; border-radius:12px; padding:16px; background:#f8fafc;
        }
        .cmi-send-box.is-sent { border-color:#86efac; background:#f0fdf4; }
        .cmi-ev-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:12px; }
        .cmi-ev-card {
            border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#ffffff;
            display:flex; flex-direction:column; box-shadow:0 2px 8px rgba(15,23,42,.04);
        }
        .cmi-ev-thumb {
            height:155px; background:#f1f5f9; display:flex; align-items:center; justify-content:center;
            overflow:hidden; position:relative;
        }
        .cmi-ev-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
        .cmi-ev-body { padding:10px 12px; flex:1; display:flex; flex-direction:column; gap:5px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.novedades.index') }}" style="color:black;">Novedades</a></li>
    <li class="breadcrumb-item active">{{ $novelty->code }}</li>
@endsection

@section('content')
@php
    $cm = $categories[$novelty->category] ?? ['label' => $novelty->category, 'bg' => '#f1f5f9', 'color' => '#334155'];
    $pm = $priorities[$novelty->priority] ?? ['label' => $novelty->priority, 'bg' => '#f1f5f9', 'color' => '#334155'];
    $sm = $statuses[$novelty->status] ?? ['label' => $novelty->status, 'bg' => '#f1f5f9', 'color' => '#334155'];
    $logs = $novelty->deliveryLogs();
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'assignment_late',
        'title' => $novelty->code . ' · ' . $novelty->title,
        'subtitle' => ($novelty->property ? ('Inmueble Cód. ' . $novelty->property->code . ' · ' . ($novelty->property->title ?: $novelty->property->address) . ' · ') : '') . optional($novelty->event_date)->format('d/m/Y') . ' ' . $novelty->event_time,
        'actions' => [
            ['url' => route('backoffice.novedades.print', $novelty->id), 'label' => 'Ficha PDF Oficial', 'icon' => 'print', 'primary' => true],
            ['url' => route('backoffice.novedades.edit', $novelty->id), 'label' => 'Editar', 'icon' => 'edit'],
            ['url' => route('backoffice.novedades.index'), 'label' => 'Listado', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.novedades.partials.subnav')

    {{-- RESUMEN Y CAMBIO RÁPIDO DE ESTADO --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">info</i> Ficha de la Novedad</h6>
            <form method="POST" action="{{ route('backoffice.novedades.status', $novelty->id) }}" style="display:flex;align-items:center;gap:8px;">
                @csrf
                <select name="status" class="cmi-erp-sel browser-default" style="width:170px !important;height:34px !important;padding:4px 8px !important;">
                    @foreach($statuses as $sk => $st)
                        <option value="{{ $sk }}" {{ $novelty->status === $sk ? 'selected' : '' }}>{{ $st['label'] }}</option>
                    @endforeach
                </select>
                <button type="submit" class="cmi-erp-btn is-dark is-sm">Actualizar Estado</button>
            </form>
        </div>
        <div class="cmi-erp-card-body">
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
                <span style="padding:4px 11px;border-radius:999px;font-size:0.78rem;font-weight:800;background:{{ $cm['bg'] }};color:{{ $cm['color'] }};">{{ $cm['label'] }}</span>
                <span style="padding:4px 11px;border-radius:999px;font-size:0.78rem;font-weight:800;background:{{ $pm['bg'] }};color:{{ $pm['color'] }};">Prioridad: {{ $pm['label'] }}</span>
                <span style="padding:4px 11px;border-radius:999px;font-size:0.78rem;font-weight:800;background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">Estado: {{ $sm['label'] }}</span>
                @if((float) $novelty->estimated_cost > 0)
                    <span class="cmi-erp-badge is-amber">Costo Estimado: ${{ number_format((float) $novelty->estimated_cost, 0, ',', '.') }} COP</span>
                @endif
            </div>

            <div class="cmi-erp-form-grid" style="margin-bottom:14px;">
                <div>
                    <strong style="font-size:0.76rem;color:#64748b;display:block;">INMUEBLE</strong>
                    @if($novelty->property)
                        <a href="{{ route('backoffice.property.show', $novelty->property) }}" style="font-weight:800;color:#14532d;">
                            Cód. {{ $novelty->property->code }} · {{ $novelty->property->title ?: $novelty->property->address }}
                        </a>
                        <div style="font-size:0.78rem;color:#475569;">{{ $novelty->property->address }}</div>
                    @else
                        <span>Inmueble #{{ $novelty->property_id }}</span>
                    @endif
                </div>
                <div>
                    <strong style="font-size:0.76rem;color:#64748b;display:block;">PROPIETARIO DESTINATARIO</strong>
                    <strong>{{ $novelty->owner_name ?: 'No especificado' }}</strong>
                    <div style="font-size:0.78rem;color:#475569;">
                        {{ $novelty->owner_email ?: 'Sin correo' }} · {{ $novelty->owner_phone ?: 'Sin teléfono' }}
                    </div>
                </div>
                <div>
                    <strong style="font-size:0.76rem;color:#64748b;display:block;">FECHA Y HORA DEL EVENTO</strong>
                    <strong>{{ optional($novelty->event_date)->format('d/m/Y') }} · {{ $novelty->event_time }}</strong>
                    <div style="font-size:0.78rem;color:#475569;">Reportó: {{ optional($novelty->reporter)->fullname ?: 'Sistema' }}</div>
                </div>
            </div>

            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px;margin-bottom:12px;">
                <strong style="font-size:0.8rem;color:#14532d;display:block;margin-bottom:6px;">Detalle de la Novedad:</strong>
                <div style="font-size:0.9rem;color:#0f172a;line-height:1.65;">{!! nl2br(e($novelty->description)) !!}</div>
            </div>

            @if(!empty($novelty->action_required))
                <div class="cmi-erp-alert is-blue" style="margin-bottom:12px;">
                    <i class="material-icons">assignment_turned_in</i>
                    <div><strong>Acción Requerida / Seguimiento:</strong> {{ $novelty->action_required }}</div>
                </div>
            @endif

            @if(!empty($novelty->chat_transcript))
                <div style="background:#f0fdfa;border:1px solid #99f6e4;border-left:4px solid #0f766e;border-radius:10px;padding:13px 15px;">
                    <strong style="font-size:0.82rem;color:#115e59;display:block;margin-bottom:6px;">
                        <i class="material-icons" style="font-size:16px;vertical-align:middle;">forum</i> Transcripción / Evidencia de Chat:
                    </strong>
                    <div style="font-family:Consolas,monospace;font-size:0.8rem;color:#134e4a;white-space:pre-wrap;line-height:1.55;">{{ $novelty->chat_transcript }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- CENTRO DE ENVÍO MANUAL (INMOBILIARIA Y PROPIETARIO) --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">send</i> Centro de Envío Manual (Sin Envío Automático)</h6>
            <span class="cmi-erp-badge is-amber">Tú decides cuándo y por qué canal reportar</span>
        </div>
        <div class="cmi-erp-card-body">
            <div class="cmi-send-grid">
                {{-- BLOQUE INMOBILIARIA --}}
                <div class="cmi-send-box {{ $novelty->agency_sent_at ? 'is-sent' : '' }}">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <strong style="font-size:0.92rem;color:#0f172a;"><i class="material-icons" style="font-size:18px;vertical-align:middle;color:#15803d;">business</i> Reporte a la Inmobiliaria</strong>
                        <span class="cmi-erp-badge {{ $novelty->agency_sent_at ? 'is-green' : 'is-amber' }}">
                            {{ $novelty->agency_sent_at ? ('Enviado ' . $novelty->agency_sent_at->format('d/m/Y H:i')) : 'Pendiente Manual' }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('backoffice.novedades.send_manual', $novelty->id) }}">
                        @csrf
                        <input type="hidden" name="recipient" value="agency">
                        <div class="cmi-erp-field" style="margin-bottom:8px;">
                            <label>Correo Destino Inmobiliaria</label>
                            <input type="email" name="target_email" class="cmi-erp-inp browser-default" value="{{ $agencyEmail }}" placeholder="gerente@consultamisinmuebles.com">
                        </div>
                        <div class="cmi-erp-field" style="margin-bottom:10px;">
                            <label>Nota adicional (opcional)</label>
                            <input type="text" name="custom_note" class="cmi-erp-inp browser-default" placeholder="Ej: Para revisión urgente de gerencia...">
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:7px;">
                            <button type="submit" name="channel" value="email" class="cmi-erp-btn is-green is-sm" onclick="return confirm('¿Enviar manualmente este reporte por correo a la Inmobiliaria?');">
                                <i class="material-icons">email</i> Enviar Correo Ahora
                            </button>
                            <a href="{{ $waAgencyUrl }}" target="_blank" rel="noopener" class="cmi-erp-btn is-blue is-sm">
                                <i class="material-icons">chat</i> Abrir WhatsApp
                            </a>
                            <button type="submit" name="channel" value="whatsapp" class="cmi-erp-btn is-slate is-sm" title="Marcar que ya se envió manualmente por WhatsApp">
                                <i class="material-icons">done_all</i> Marcar Enviado WA
                            </button>
                        </div>
                    </form>
                </div>

                {{-- BLOQUE PROPIETARIO --}}
                <div class="cmi-send-box {{ $novelty->owner_sent_at ? 'is-sent' : '' }}">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <strong style="font-size:0.92rem;color:#0f172a;"><i class="material-icons" style="font-size:18px;vertical-align:middle;color:#1d4ed8;">person</i> Reporte al Propietario</strong>
                        <span class="cmi-erp-badge {{ $novelty->owner_sent_at ? 'is-green' : 'is-amber' }}">
                            {{ $novelty->owner_sent_at ? ('Enviado ' . $novelty->owner_sent_at->format('d/m/Y H:i')) : 'Pendiente Manual' }}
                        </span>
                    </div>
                    <div style="font-size:0.78rem;color:#475569;margin-bottom:8px;">
                        Destinatario: <strong>{{ $novelty->owner_name ?: 'Sin propietario definido' }}</strong>
                        @if($novelty->owner_phone) · Tel: <strong>{{ $novelty->owner_phone }}</strong> @endif
                    </div>
                    <form method="POST" action="{{ route('backoffice.novedades.send_manual', $novelty->id) }}">
                        @csrf
                        <input type="hidden" name="recipient" value="owner">
                        <div class="cmi-erp-field" style="margin-bottom:8px;">
                            <label>Correo Destino Propietario</label>
                            <input type="email" name="target_email" class="cmi-erp-inp browser-default" value="{{ $novelty->owner_email }}" placeholder="propietario@correo.com">
                        </div>
                        <div class="cmi-erp-field" style="margin-bottom:10px;">
                            <label>Mensaje / Nota al Propietario (opcional)</label>
                            <input type="text" name="custom_note" class="cmi-erp-inp browser-default" placeholder="Ej: Quedamos atentos a su autorización...">
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:7px;">
                            <button type="submit" name="channel" value="email" class="cmi-erp-btn is-green is-sm" onclick="return confirm('¿Enviar manualmente este reporte por correo al Propietario?');">
                                <i class="material-icons">email</i> Enviar Correo Ahora
                            </button>
                            <a href="{{ $waOwnerUrl }}" target="_blank" rel="noopener" class="cmi-erp-btn is-blue is-sm">
                                <i class="material-icons">chat</i> Abrir WhatsApp
                            </a>
                            <button type="submit" name="channel" value="whatsapp" class="cmi-erp-btn is-slate is-sm" title="Marcar que ya se envió manualmente por WhatsApp al propietario">
                                <i class="material-icons">done_all</i> Marcar Enviado WA
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if(!empty($logs))
                <div style="margin-top:16px;">
                    <strong style="font-size:0.82rem;color:#0f172a;display:block;margin-bottom:6px;">Historial de Envíos Manuales Realizados:</strong>
                    <div class="cmi-erp-table-wrap">
                        <table class="cmi-erp-table">
                            <thead><tr><th>Fecha / Hora</th><th>Destinatario</th><th>Canal</th><th>Destino</th><th>Enviado por</th><th>Nota</th></tr></thead>
                            <tbody>
                                @foreach($logs as $lg)
                                    <tr>
                                        <td style="white-space:nowrap;">{{ $lg['sent_at'] ?? '' }}</td>
                                        <td><strong>{{ $lg['recipient'] ?? '' }}</strong></td>
                                        <td>{{ $lg['channel'] ?? '' }}</td>
                                        <td>{{ $lg['target'] ?? '' }}</td>
                                        <td>{{ $lg['sent_by'] ?? '' }}</td>
                                        <td>{{ $lg['note'] ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- GALERÍA DE EVIDENCIAS Y CARGA ADICIONAL --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">collections</i> Evidencias, Fotos, Documentos Digitalizados y Chats ({{ $novelty->evidences->count() }})</h6>
        </div>
        <div class="cmi-erp-card-body">
            @if($novelty->evidences->isNotEmpty())
                <div class="cmi-ev-grid" style="margin-bottom:18px;">
                    @foreach($novelty->evidences as $ev)
                        @php $et = $evidenceTypes[$ev->evidence_type] ?? ['label' => $ev->evidence_type, 'icon' => 'attach_file', 'bg' => '#f1f5f9', 'color' => '#334155']; @endphp
                        <div class="cmi-ev-card">
                            <div class="cmi-ev-thumb">
                                @if($ev->isImage())
                                    <a href="{{ $ev->publicUrl() }}" target="_blank" style="width:100%;height:100%;display:block;">
                                        <img src="{{ $ev->publicUrl() }}" alt="{{ $ev->title ?: $ev->original_name }}">
                                    </a>
                                @else
                                    <a href="{{ $ev->publicUrl() }}" target="_blank" style="text-align:center;text-decoration:none;color:{{ $et['color'] }};">
                                        <i class="material-icons" style="font-size:48px;">{{ $ev->isPdf() ? 'picture_as_pdf' : $et['icon'] }}</i>
                                        <div style="font-size:0.74rem;font-weight:800;text-transform:uppercase;">.{{ $ev->extension ?: 'archivo' }}</div>
                                    </a>
                                @endif
                            </div>
                            <div class="cmi-ev-body">
                                <span style="align-self:flex-start;padding:2px 7px;border-radius:999px;font-size:0.68rem;font-weight:800;background:{{ $et['bg'] }};color:{{ $et['color'] }};">
                                    {{ $et['label'] }}
                                </span>
                                <strong style="font-size:0.8rem;color:#0f172a;word-break:break-word;">{{ $ev->title ?: $ev->original_name }}</strong>
                                <div style="font-size:0.71rem;color:#64748b;">{{ $ev->formattedSize() }} · {{ optional($ev->created_at)->format('d/m/Y H:i') }}</div>
                                @if($ev->notes)
                                    <div style="font-size:0.72rem;color:#475569;">{{ $ev->notes }}</div>
                                @endif
                                <div style="display:flex;gap:6px;margin-top:auto;padding-top:6px;">
                                    <a href="{{ $ev->publicUrl() }}" target="_blank" class="cmi-erp-btn is-blue is-sm" style="flex:1;">Abrir</a>
                                    <a href="{{ $ev->publicUrl() }}" download="{{ $ev->original_name }}" class="cmi-erp-btn is-green is-sm" title="Descargar">
                                        <i class="material-icons">download</i>
                                    </a>
                                    <form method="POST" action="{{ route('backoffice.novedades.evidences.destroy', [$novelty->id, $ev->id]) }}" style="margin:0;" onsubmit="return confirm('¿Eliminar esta evidencia?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cmi-erp-btn is-red is-sm" title="Eliminar"><i class="material-icons">delete</i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align:center;padding:20px;color:#64748b;margin-bottom:14px;">Aún no hay archivos adjuntos en esta novedad. Puedes cargar o digitalizar soportes abajo.</div>
            @endif

            {{-- FORMULARIO RÁPIDO PARA AGREGAR MÁS EVIDENCIAS --}}
            <div style="border-top:1px solid #e2e8f0;padding-top:14px;">
                <strong style="font-size:0.85rem;color:#0f172a;display:block;margin-bottom:10px;">
                    <i class="material-icons" style="font-size:18px;vertical-align:middle;color:#15803d;">add_a_photo</i> Agregar / Digitalizar Más Evidencias
                </strong>
                <form method="POST" action="{{ route('backoffice.novedades.evidences.store', $novelty->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="cmi-erp-form-grid">
                        <div class="cmi-erp-field">
                            <label>Tipo de Evidencia</label>
                            <select name="evidence_type" class="cmi-erp-sel browser-default">
                                @foreach($evidenceTypes as $ek => $em)
                                    <option value="{{ $ek }}">{{ $em['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Título / Etiqueta (opcional)</label>
                            <input type="text" name="evidence_title" class="cmi-erp-inp browser-default" placeholder="Ej: Factura arreglo tubería / Chat propietario">
                        </div>
                        <div class="cmi-erp-field">
                            <label>Archivos (Fotos, .DNG, PDF, Word, Excel, Chats, Audio/Video)</label>
                            <input type="file" name="evidences[]" multiple accept="image/*,.dng,.DNG,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip,audio/*,video/*" required style="width:100%;max-width:100%;box-sizing:border-box;overflow:hidden;font-size:0.78rem;padding:6px 8px;border:1.5px solid #cbd5e1;border-radius:9px;background:#fff;">
                        </div>
                        <div class="cmi-erp-field" style="justify-content:flex-end;">
                            <button type="submit" class="cmi-erp-btn is-green">
                                <i class="material-icons">cloud_upload</i> Subir Soportes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
