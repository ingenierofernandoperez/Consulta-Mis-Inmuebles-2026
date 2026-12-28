@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', ($certificate->code ?: 'CONST') . ' · ' . $certificate->title)
@section('toolbar_title', 'Constancia Oficial · ' . ($certificate->code ?: 'CMI'))

@section('toolbar_actions')
    <a href="{{ route('backoffice.juridica.constancias.word', $certificate->id) }}" class="cmi-doc-btn is-purple">Descargar Word (.doc)</a>
    <a href="{{ route('backoffice.juridica.firmas.create', ['source' => 'constancia', 'id' => $certificate->id]) }}" class="cmi-doc-btn is-amber">Firma Electrónica</a>
    <a href="{{ route('backoffice.juridica.constancias.show', $certificate->id) }}" class="cmi-doc-btn">Volver al Expediente</a>
@endsection

@section('doc_styles')
    .cns-meta-bar {
        display: flex; justify-content: space-between; align-items: center; gap: 12px;
        border-top: 1px solid #cbd5e1; border-bottom: 1px solid #cbd5e1;
        padding: 6px 8px; margin-bottom: 14px; font-size: 8.4pt; color: #334155;
        background: rgba(226, 239, 218, 0.55);
    }
    .cns-meta-bar strong { color: #0f291e; }
    .cns-sig-wrap {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 26px;
        margin-top: 28px; page-break-inside: avoid; font-size: 9pt;
    }
    .cns-sig-box { display: flex; flex-direction: column; justify-content: flex-end; min-height: 112px; }
    .cns-sig-vis { min-height: 62px; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; padding-bottom: 4px; }
    .cns-sig-vis img { max-height: 68px; max-width: 230px; object-fit: contain; }
    .cns-sig-line { border-top: 1.2px solid #111827; padding-top: 6px; }
    .cns-sig-name { font-weight: 800; color: #0f172a; }
    .cns-sig-role { font-size: 8.2pt; color: #166534; font-weight: 700; margin-top: 2px; }
    .cns-revoked-stamp {
        border: 2.5px solid #dc2626; color: #dc2626; padding: 6px 14px; border-radius: 8px;
        font-weight: 900; text-align: center; letter-spacing: 1px; margin-bottom: 12px;
        background: #fef2f2; font-size: 10pt;
    }
@endsection

@section('doc_body')
@php
    $agencyName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyNit = optional($agency)->nit ?: '901.575.056-8';
    $tMeta = $certificate->typeMeta();
    $sub = $certificate->subjectArray();
    $signerName = $certificate->signer_name ?: ($corpSig['signer_name'] ?? \App\Services\CorporateSignatureService::MANAGER_NAME);
    $signerTitle = $certificate->signer_title ?: ($corpSig['signer_title'] ?? \App\Services\CorporateSignatureService::MANAGER_TITLE);
    $sigDataUri = ($certificate->include_manager_signature === 'Si' && !empty($corpSig['signature_data_uri']))
        ? $corpSig['signature_data_uri']
        : null;

    $showSecondPartySig = in_array($certificate->certificate_type, ['entrega_restitucion_inmueble', 'constancia_visita_corretaje', 'notificacion_preaviso_canon'], true);
    $codeVal = \App\Support\BarcodeService::sanitizeCode((string) ($certificate->code ?: 'CONST'));
    $barcodeUri = \App\Support\BarcodeService::toDataUri($codeVal, 2, 32, true, 10, 5);
@endphp

@if($certificate->status === 'anulado')
    <div class="cns-revoked-stamp">DOCUMENTO ANULADO — SIN VALIDEZ JURÍDICA</div>
@endif

<div class="cns-meta-bar">
    <div>
        <strong>RADICADO:</strong> <span style="font-family:monospace;">{{ $certificate->code }}</span>
        · {{ $tMeta['short'] }}
        · <strong>{{ $certificate->has_ph === 'Si' ? 'CON P.H. (Ley 675/2001)' : 'SIN P.H.' }}</strong>
    </div>
    <div><strong>CÓDIGO QR:</strong> <span style="font-family:monospace;">{{ $certificate->verification_code }}</span></div>
</div>

<div class="cmi-legal-prose">
    {!! $certificate->body_html !!}
</div>

<div class="cns-sig-wrap" style="{{ $showSecondPartySig ? '' : 'grid-template-columns: 320px;' }}">
    <div class="cns-sig-box">
        <div class="cns-sig-vis">
            @if($sigDataUri)
                <img src="{{ $sigDataUri }}" alt="Firma Gerente General">
            @endif
        </div>
        <div class="cns-sig-line">
            <div class="cns-sig-name">{{ $signerName }}</div>
            <div class="cns-sig-role">{{ $signerTitle }}</div>
            <div style="font-size:8pt;color:#475569;margin-top:2px;">{{ $agencyName }} · NIT {{ $agencyNit }}</div>
        </div>
    </div>

    @if($showSecondPartySig)
        <div class="cns-sig-box">
            <div class="cns-sig-vis"></div>
            <div class="cns-sig-line">
                <div class="cns-sig-name">{{ $sub['name'] ?? '____________________________________' }}</div>
                <div style="font-size:8.2pt;color:#475569;margin-top:2px;">{{ ($sub['doc_type'] ?? 'C.C.') . ' No. ' . ($sub['doc_number'] ?? '______________________') }}</div>
                <div class="cns-sig-role">{{ $sub['role'] ?? $tMeta['subject_role'] }} · Recibí / Aceptación</div>
            </div>
        </div>
    @endif
</div>

<div class="cmi-seal-bar">
    <div style="flex:1;">
        <strong>Sello de Verificación Pública — {{ $agencyName }}</strong><br>
        Código de Autenticidad: <span style="font-family:monospace;font-weight:800;">{{ $certificate->verification_code }}</span>
        · Validar en: <span>{{ $certificate->publicVerifyUrl() }}</span><br>
        Huella SHA-256: <span style="font-family:monospace;">{{ $certificate->verification_hash ?: 'PENDIENTE' }}</span><br>
        <span style="font-size:7.6pt;color:#475569;">Marco Legal: {{ $certificate->legal_basis ?: $tMeta['law'] }}</span>
        @if(!empty($barcodeUri))
            <div style="margin-top:5px;">
                <img src="{{ $barcodeUri }}" style="max-width:190px;height:auto;border:1px solid #cbd5e1;border-radius:4px;background:#fff;" alt="Código de barras {{ $codeVal }}">
            </div>
        @endif
    </div>
    @if(!empty($qrSvg))
        <div style="flex-shrink:0;text-align:center;">
            {!! $qrSvg !!}
            <div style="font-size:7pt;font-weight:800;color:#14532d;margin-top:2px;">ESCANEAR QR</div>
        </div>
    @endif
</div>
@endsection
