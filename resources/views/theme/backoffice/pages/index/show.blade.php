@extends('theme.backoffice.layouts.admin')

@section('title', 'Consulta Web #' . $index->id)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.index.index') }}" style="color:#0f172a;">Mensajes y Consultas Web</a></li>
    <li class="breadcrumb-item active">#{{ $index->id }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.create') }}">Registrar Contacto</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.edit', $index->id) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.export') }}">Exportar CSV</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="javascript:window.print()">Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.index.restore') }}">Papelera / Restaurar</a></li>
@endsection

@section('content')
@php
    $cleanPhone = preg_replace('/\D+/', '', (string) ($index->phone ?? ''));
    if (strlen($cleanPhone) === 10 && str_starts_with($cleanPhone, '3')) {
        $cleanPhone = '57' . $cleanPhone;
    }
    $waUrl = $cleanPhone !== ''
        ? 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode('Hola ' . ($index->name ?: '') . ', te saludamos desde Consulta Mis Inmuebles S.A.S. en respuesta a tu consulta #' . $index->id . '.')
        : null;

    $attachmentsList = [];
    if (is_array($index->attachments)) {
        $attachmentsList = array_filter($index->attachments);
    } elseif (is_string($index->attachments) && trim($index->attachments) !== '') {
        $dec = json_decode($index->attachments, true);
        if (is_array($dec)) {
            $attachmentsList = array_filter($dec);
        }
    }

    $heroActions = [
        ['label' => 'Editar Registro', 'url' => route('backoffice.index.edit', $index->id), 'icon' => 'edit', 'primary' => true],
    ];
    if ($waUrl) {
        $heroActions[] = ['label' => 'Responder WhatsApp', 'url' => $waUrl, 'icon' => 'chat', 'blank' => true];
    }
    $heroActions[] = ['label' => 'Volver al Listado', 'url' => route('backoffice.index.index'), 'icon' => 'arrow_back'];
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'mark_email_read',
        'title' => ($index->name ?: 'Consulta Web') . ' · #' . $index->id,
        'subtitle' => (optional($index->type_form)->name ?: 'Formulario Web') . ' · Recibido el ' . ($index->created_at ? $index->created_at->format('d/m/Y H:i') : 'Sin fecha'),
        'actions' => $heroActions,
    ])

    <div class="cmi-detail-grid">
        {{-- Columna lateral: Estado y metadatos --}}
        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">info</i>
                    <div>
                        <h6>Resumen de la Solicitud</h6>
                        <p>Estado actual y trazabilidad de origen.</p>
                    </div>
                </div>

                <div style="margin-bottom:14px;">
                    @if($index->deleted_at)
                        <span class="cmi-badge-red">En Papelera</span>
                    @elseif(($index->active ?? 'Si') === 'Si')
                        <span class="cmi-badge-green">Activo / Pendiente</span>
                    @else
                        <span class="cmi-badge-blue">Atendido / Archivado</span>
                    @endif
                    <span class="cmi-badge-purple">{{ optional($index->type_form)->name ?: 'Formulario Web' }}</span>
                </div>

                <table class="cmi-kv-table">
                    <tr><th>ID Registro</th><td><strong>#{{ $index->id }}</strong></td></tr>
                    <tr><th>Recibido</th><td>{{ $index->createdData() }} @if($index->created_at) <small class="cmi-muted">({{ $index->created_at->format('H:i') }})</small> @endif</td></tr>
                    <tr><th>Actualizado</th><td>{{ $index->updatedData() }}</td></tr>
                    @if($index->deleted_at)
                        <tr><th>Eliminado</th><td>{{ $index->deletedData() }}</td></tr>
                    @endif
                    <tr><th>Dirección IP</th><td><code>{{ $index->address_ip ?: 'No registrada' }}</code></td></tr>
                    @if(!empty($index->date) || !empty($index->time))
                        <tr><th>Cita Solicitada</th><td><strong>{{ $index->date ?: '—' }} {{ $index->time ?: '' }}</strong></td></tr>
                    @endif
                </table>

                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:16px;padding-top:14px;border-top:1px solid #f1f5f9;">
                    @if($index->deleted_at)
                        <form method="POST" action="{{ route('backoffice.index.make_restore', $index->id) }}">
                            @csrf
                            <button type="submit" class="btn green darken-2" style="color:#ffffff !important;border-radius:9px;">
                                <i class="material-icons left">restore</i>Restaurar
                            </button>
                        </form>
                    @else
                        <button type="button" onclick="cmiDeleteIndex()" class="btn red darken-2" style="color:#ffffff !important;border-radius:9px;">
                            <i class="material-icons left">delete</i>Eliminar
                        </button>
                    @endif
                    @if(!empty($index->email))
                        <a href="mailto:{{ $index->email }}?subject={{ rawurlencode('Re: ' . ($index->subject ?: 'Consulta Mis Inmuebles')) }}" class="btn blue darken-2" style="color:#ffffff !important;border-radius:9px;">
                            <i class="material-icons left">mail</i>Correo
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Columna principal: Datos del remitente, mensaje y entidades vinculadas --}}
        <div>
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">person_pin</i>
                        <div>
                            <h6>Datos del Remitente y Mensaje</h6>
                            <p>Información capturada en el formulario del portal web.</p>
                        </div>
                    </div>

                    <div class="cmi-form-grid cols-2">
                        <table class="cmi-kv-table">
                            <tr><th>Nombre Completo</th><td><strong>{{ $index->name ?: 'No suministrado' }}</strong></td></tr>
                            <tr>
                                <th>Teléfono / Celular</th>
                                <td>
                                    {{ $index->phone ?: 'No registrado' }}
                                    @if($waUrl)
                                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="cmi-badge-green" style="text-decoration:none;margin-left:6px;">WhatsApp ↗</a>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Correo Electrónico</th>
                                <td>
                                    @if(!empty($index->email))
                                        <a href="mailto:{{ $index->email }}" style="color:#14532d;font-weight:700;">{{ $index->email }}</a>
                                    @else
                                        No registrado
                                    @endif
                                </td>
                            </tr>
                        </table>

                        <table class="cmi-kv-table">
                            <tr><th>Asunto</th><td>{{ $index->subject ?: 'Sin asunto especificado' }}</td></tr>
                            <tr>
                                <th>Agente Asignado</th>
                                <td>
                                    @if($index->agent)
                                        <a href="{{ route('backoffice.user.show', $index->agent) }}" style="color:#14532d;font-weight:700;">{{ $index->agent->fullname ?: $index->agent->name }}</a>
                                    @else
                                        <span class="cmi-muted">Sin asignar</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Inmueble / Servicio</th>
                                <td>
                                    @if($index->property)
                                        <a href="{{ route('backoffice.property.show', $index->property) }}" style="color:#1d4ed8;font-weight:700;">[Cód. {{ $index->property->code }}] {{ $index->property->title }}</a>
                                    @elseif($index->service)
                                        <a href="{{ route('backoffice.service.show', $index->service) }}" style="color:#1d4ed8;font-weight:700;">{{ $index->service->name }}</a>
                                    @else
                                        <span class="cmi-muted">Consulta general</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div style="margin-top:18px;padding:16px 18px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;">
                        <strong style="display:block;font-size:0.8rem;color:#475569;text-transform:uppercase;letter-spacing:.04em;margin-bottom:8px;">
                            <i class="material-icons" style="font-size:15px;vertical-align:middle;margin-right:4px;">chat_bubble_outline</i>Mensaje Recibido
                        </strong>
                        <div style="color:#0f172a;font-size:0.93rem;line-height:1.65;white-space:pre-line;">{{ trim(strip_tags((string) ($index->message ?? ''))) ?: 'El remitente no dejó texto adicional en el mensaje.' }}</div>
                    </div>

                    @if(!empty($attachmentsList))
                        <div style="margin-top:16px;padding:14px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;">
                            <strong style="display:block;font-size:0.8rem;color:#14532d;margin-bottom:8px;">Archivos Adjuntos ({{ count($attachmentsList) }})</strong>
                            <ul style="margin:0;padding-left:18px;">
                                @foreach($attachmentsList as $att)
                                    @if(is_string($att) && $att !== '')
                                        <li><a href="{{ url($att) }}" target="_blank" rel="noopener" style="color:#14532d;font-weight:600;">{{ basename($att) }}</a></li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('backoffice.index.destroy', $index->id) }}" id="cmiDeleteIndexForm" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

@section('foot')
<script>
function cmiDeleteIndex() {
    Swal.fire({
        title: '¿Enviar este mensaje a la papelera?',
        text: 'Podrás restaurarlo posteriormente desde la papelera de contactos.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b91c1c',
        cancelButtonColor: '#475569',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(function(res) {
        if (res.isConfirmed || res.value) {
            document.getElementById('cmiDeleteIndexForm').submit();
        }
    });
}
</script>
@endsection
