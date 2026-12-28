@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Expediente Disciplinario ' . $proc->code)
@section('toolbar_title', 'Expediente Disciplinario Art. 115 CST · ' . $proc->code)

@section('toolbar_actions')
    <a href="{{ route('backoffice.rrhh.disciplinary') }}" class="cmi-doc-btn">Volver a Disciplinarios</a>
@endsection

@section('doc_body')
<div class="cmi-doc-heading">EXPEDIENTE DE PROCESO DISCIPLINARIO · TRÁMITE OBLIGATORIO LEY 2466 DE 2025 (ART. 115 CST)</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th>Expediente</th><td><strong>{{ $proc->code }}</strong></td>
        <th>Gravedad</th><td><strong>{{ strtoupper($proc->fault_severity) }}</strong></td>
        <th>Etapa Actual</th><td><strong>{{ strtoupper($proc->status) }}</strong></td>
    </tr>
    <tr>
        <th>Trabajador(a)</th><td colspan="3"><strong>{{ optional($proc->user)->fullname }}</strong></td>
        <th>Documento</th><td>{{ optional($proc->user)->document }}</td>
    </tr>
    <tr>
        <th>Fecha Apertura</th><td>{{ optional($proc->opening_date)->format('d/m/Y') }}</td>
        <th>Fecha Citación</th><td>{{ optional($proc->citation_date)->format('d/m/Y') ?: 'Pendiente' }}</td>
        <th>Audiencia Descargos</th><td>{{ optional($proc->hearing_date)->format('d/m/Y H:i') ?: 'Pendiente' }}</td>
    </tr>
    <tr>
        <th>Norma RIT / CST</th><td colspan="5">{{ $proc->rit_article_ref ?: 'Reglamento Interno de Trabajo · Art. 58, 60 y 115 CST (Ley 2466/2025)' }}</td>
    </tr>
</table>

<div class="cmi-legal-prose">
    <p><strong>1. HECHOS QUE MOTIVAN LA APERTURA Y CITACIÓN:</strong><br>{!! nl2br(e($proc->facts_description)) !!}</p>
    <p><strong>2. PRUEBAS TRASLADADAS PARA GARANTÍA DE CONTRADICCIÓN:</strong><br>{!! nl2br(e($proc->evidence_summary ?: 'Se adjuntan soportes documentales al expediente físico/digital.')) !!}</p>
    <p><strong>3. ACTA DE DESCARGOS Y DEFENSA DEL TRABAJADOR:</strong><br>{!! nl2br(e($proc->employee_defense ?: 'Pendiente de realización de diligencia de descargos con plazo mínimo de cinco (5) días hábiles conforme a la Ley 2466 de 2025.')) !!}</p>
    <p><strong>4. DECISIÓN MOTIVADA Y PROPORCIONALIDAD:</strong><br>
        <strong>Determinación:</strong> {{ strtoupper((string) ($proc->decision_type ?: 'EN TRÁMITE')) }}
        @if($proc->suspension_days > 0) ({{ $proc->suspension_days }} días) @endif<br>
        {!! nl2br(e($proc->decision_rationale ?: 'Pendiente de fallo motivado.')) !!}
    </p>
    <p><strong>5. DOBLE INSTANCIA / RECURSO DE IMPUGNACIÓN:</strong> ¿Impugnado?: <strong>{{ $proc->appeal_submitted }}</strong>. {{ $proc->appeal_resolution ?: 'El trabajador cuenta con derecho legal de impugnación ante la Gerencia General.' }}</p>
</div>

<table class="cmi-sig-official-table" style="margin-top:20px;">
    <thead>
        <tr><th style="width:50%;">INSTRUCTOR / EMPLEADOR</th><th style="width:50%;">TRABAJADOR CITADO / ACOMPAÑAMIENTO</th></tr>
    </thead>
    <tbody>
        <tr><td class="sig-area"></td><td class="sig-area"></td></tr>
        <tr>
            <td><strong>{{ optional($proc->instructor)->fullname ?: 'Gerencia / Talento Humano' }}</strong></td>
            <td><strong>{{ optional($proc->user)->fullname }}</strong> · C.C. {{ optional($proc->user)->document }}</td>
        </tr>
    </tbody>
</table>

<div class="cmi-seal-bar">
    <div>
        <strong>Trazabilidad de Debido Proceso · Art. 115 CST (Ley 2466 de 2025)</strong><br>
        Expediente: <strong>{{ $proc->code }}</strong> · SHA-256: <span style="font-family:monospace;">{{ $proc->verification_hash }}</span>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        @if(!empty($barcodeUri))
            <img src="{{ $barcodeUri }}" style="max-width:170px;height:auto;border:1px solid #cbd5e1;background:#fff;" alt="Barcode">
        @endif
        @if(!empty($qrUri))
            <img src="{{ $qrUri }}" style="width:58px;height:58px;border:1px solid #cbd5e1;background:#fff;padding:2px;" alt="QR">
        @endif
    </div>
</div>
@endsection
