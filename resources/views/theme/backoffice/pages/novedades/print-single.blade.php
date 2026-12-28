@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Reporte de Novedad · ' . $novelty->code)
@section('toolbar_title', 'Ficha Oficial de Novedad · ' . $novelty->code)

@section('toolbar_actions')
    <a href="{{ route('backoffice.novedades.show', $novelty->id) }}" class="cmi-doc-btn">Volver a Novedad</a>
@endsection

@section('doc_body')
@php
    $catLbl = $categories[$novelty->category]['label'] ?? $novelty->category;
    $priLbl = $priorities[$novelty->priority]['label'] ?? $novelty->priority;
    $stLbl = $statuses[$novelty->status]['label'] ?? $novelty->status;
    $imgEvidences = $novelty->evidences->filter(fn ($e) => $e->isImage());
@endphp

<div class="cmi-doc-heading">INFORME OFICIAL DE NOVEDAD EN INMUEBLE · {{ $novelty->code }}</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Radicado</th><td><strong>{{ $novelty->code }}</strong></td>
        <th>Fecha / Hora Evento</th><td>{{ optional($novelty->event_date)->format('d/m/Y') }} · {{ $novelty->event_time }}</td>
        <th>Estado / Prioridad</th><td>{{ $stLbl }} / {{ $priLbl }}</td>
    </tr>
    <tr>
        <th>Inmueble</th>
        <td colspan="3">
            <strong>{{ optional($novelty->property)->code ?: ('#' . $novelty->property_id) }}</strong> —
            {{ optional($novelty->property)->title ?: optional($novelty->property)->address }}
            @if(optional($novelty->property)->address) ({{ $novelty->property->address }}) @endif
        </td>
        <th>Categoría</th><td>{{ $catLbl }}</td>
    </tr>
    <tr>
        <th>Propietario</th><td colspan="2">{{ $novelty->owner_name ?: 'No especificado' }} ({{ $novelty->owner_email ?: 'Sin email' }} · {{ $novelty->owner_phone ?: 'Sin tel.' }})</td>
        <th>Reportó</th><td>{{ optional($novelty->reporter)->fullname ?: 'Administración' }}</td>
        <th>Costo Est.</th><td>{{ (float) $novelty->estimated_cost > 0 ? ('$' . number_format((float) $novelty->estimated_cost, 0, ',', '.')) : 'N/A' }}</td>
    </tr>
</table>

<table class="cmi-inv-grid-table">
    <thead><tr><th>1. ASUNTO Y DESCRIPCIÓN DE LA NOVEDAD</th></tr></thead>
    <tbody>
        <tr><td><strong>{{ $novelty->title }}</strong></td></tr>
        <tr><td style="text-align:justify;line-height:1.6;">{!! nl2br(e($novelty->description)) !!}</td></tr>
        @if(!empty($novelty->action_required))
            <tr><td><strong>Acción Requerida / Seguimiento:</strong> {{ $novelty->action_required }}</td></tr>
        @endif
    </tbody>
</table>

@if(!empty($novelty->chat_transcript))
    <table class="cmi-inv-grid-table">
        <thead><tr><th>2. TRANSCRIPCIÓN / EVIDENCIA DE CHAT Y MENSAJERÍA</th></tr></thead>
        <tbody>
            <tr><td style="font-family:Consolas,monospace;font-size:8.5pt;white-space:pre-wrap;">{{ $novelty->chat_transcript }}</td></tr>
        </tbody>
    </table>
@endif

@if($novelty->evidences->isNotEmpty())
    <table class="cmi-inv-grid-table">
        <thead>
            <tr><th colspan="4">3. RELACIÓN DE EVIDENCIAS Y DOCUMENTOS DIGITALIZADOS ({{ $novelty->evidences->count() }})</th></tr>
            <tr><th>Tipo</th><th>Título / Archivo</th><th>Tamaño</th><th>Fecha Carga</th></tr>
        </thead>
        <tbody>
            @foreach($novelty->evidences as $ev)
                <tr>
                    <td>{{ $evidenceTypes[$ev->evidence_type]['label'] ?? $ev->evidence_type }}</td>
                    <td><strong>{{ $ev->title ?: $ev->original_name }}</strong> ({{ $ev->original_name }})</td>
                    <td style="text-align:right;">{{ $ev->formattedSize() }}</td>
                    <td>{{ optional($ev->created_at)->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if($imgEvidences->isNotEmpty())
    <div style="margin-top:10px;">
        <strong style="font-size:9.5pt;color:#14532d;display:block;margin-bottom:6px;">REGISTRO FOTOGRÁFICO Y CAPTURAS ADJUNTAS:</strong>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            @foreach($imgEvidences->take(8) as $img)
                <div style="width:48%;border:1px solid #cbd5e1;padding:5px;box-sizing:border-box;text-align:center;">
                    <img src="{{ $img->publicUrl() }}" style="max-width:100%;max-height:185px;object-fit:contain;" alt="{{ $img->title }}">
                    <div style="font-size:8pt;color:#334155;margin-top:3px;">{{ $img->title ?: $img->original_name }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<table class="cmi-inv-meta-table" style="margin-top:12px;">
    <tr>
        <th>Envío a Inmobiliaria</th>
        <td>{{ $novelty->agency_sent_at ? ('Enviado ' . $novelty->agency_sent_at->format('d/m/Y H:i') . ' (' . $novelty->agency_send_channel . ')') : 'Pendiente envío manual' }}</td>
        <th>Envío a Propietario</th>
        <td>{{ $novelty->owner_sent_at ? ('Enviado ' . $novelty->owner_sent_at->format('d/m/Y H:i') . ' (' . $novelty->owner_send_channel . ')') : 'Pendiente envío manual' }}</td>
    </tr>
</table>

<div class="cmi-seal-bar">
    <div>
        <strong>Gestión de Novedades en Inmuebles · Consulta Mis Inmuebles S.A.S.</strong><br>
        Radicado: <strong>{{ $novelty->code }}</strong> · Impreso: {{ date('d/m/Y H:i') }}
    </div>
    @if(!empty($barcodeUri))
        <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
    @endif
</div>
@endsection
