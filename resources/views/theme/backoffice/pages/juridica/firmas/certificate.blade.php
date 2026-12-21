@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Certificado Oficial de Firma Electrónica · ' . $envelope->code)
@section('toolbar_title', 'Certificado Oficial de Firma Electrónica y Evidencia Forense · ' . $envelope->code)

@section('toolbar_actions')
    <a href="{{ route('frontoffice.firma.verify', $envelope->code) }}" target="_blank" class="cmi-doc-btn is-purple">Verificar QR Público</a>
    <a href="{{ route('backoffice.juridica.firmas.show', $envelope->id) }}" class="cmi-doc-btn">Volver al Sobre</a>
@endsection

@section('doc_body')
@php
    $stMeta = $envelope->statusMeta();
    $dtMeta = $envelope->docTypeMeta();
@endphp

<div class="cmi-doc-heading">
    CERTIFICADO DE FIRMA ELECTRÓNICA Y EVIDENCIA PROBATORIA DIGITAL<br>
    <span style="font-size:9.5pt;color:#4d7c3f;">RADICADO No. {{ $envelope->code }} · {{ strtoupper($stMeta['label']) }}</span>
</div>

<table class="cmi-inv-meta-table">
    <tr>
        <th style="width:24%;">DOCUMENTO CERTIFICADO</th>
        <td style="width:76%;" colspan="3"><strong>{{ $envelope->title }}</strong></td>
    </tr>
    <tr>
        <th>TIPO DE DOCUMENTO</th>
        <td style="width:26%;">{{ $dtMeta['label'] }}</td>
        <th style="width:22%;">ESTADO DEL SOBRE</th>
        <td style="width:28%;"><strong>{{ $stMeta['label'] }}</strong> ({{ $envelope->signedCount() }}/{{ $envelope->totalSignersCount() }} firmantes)</td>
    </tr>
    <tr>
        <th>FECHA DE CREACIÓN</th>
        <td>{{ $envelope->created_at ? $envelope->created_at->format('d/m/Y H:i:s') : '—' }}</td>
        <th>FECHA SELLADO FINAL</th>
        <td>{{ $envelope->completed_at ? $envelope->completed_at->format('d/m/Y H:i:s') : 'En curso' }}</td>
    </tr>
    <tr>
        <th>DOBLE FACTOR OTP</th>
        <td>{{ $envelope->require_otp ? 'Habilitado (Decreto 2364/2012)' : 'Identificación por token + documento + IP' }}</td>
        <th>URL VERIFICACIÓN QR</th>
        <td style="font-size:7.6pt;word-break:break-all;">{{ route('frontoffice.firma.verify', $envelope->code) }}</td>
    </tr>
    <tr>
        <th>SHA-256 DOCUMENTO INICIAL</th>
        <td colspan="3" style="font-family:monospace;font-size:7.6pt;word-break:break-all;">{{ $envelope->document_hash }}</td>
    </tr>
    <tr>
        <th>SHA-256 SELLO DE CIERRE</th>
        <td colspan="3" style="font-family:monospace;font-size:7.6pt;word-break:break-all;color:#14532d;font-weight:700;">{{ $envelope->final_hash ?: 'Se generará automáticamente al completar el 100% de las firmas' }}</td>
    </tr>
</table>

<div class="cmi-legal-prose" style="font-size:8.6pt;line-height:1.42;margin:10px 0 12px;padding:9px 11px;border:1px solid #cbd5e1;background:rgba(248,250,252,0.85);">
    <strong>MARCO NORMATIVO DE VALIDEZ JURÍDICA EN COLOMBIA:</strong> El presente certificado acredita la existencia, autenticidad, integridad y no repudio del mensaje de datos y las firmas electrónicas recolectadas, conforme a la <strong>Ley 527 de 1999</strong> (Arts. 2, 7, 8, 9 y 10 — principio de equivalencia funcional y admisibilidad probatoria), el <strong>Decreto 2364 de 2012</strong> (compilado en el Decreto 1074 de 2015 — confiabilidad y apropiabilidad de la firma electrónica), los <strong>Artículos 243, 244 y 247 del Código General del Proceso (Ley 1564 de 2012)</strong> (presunción de autenticidad de documentos electrónicos y mensajes de datos) y la <strong>Ley 1581 de 2012</strong> (protección de datos personales).
</div>

{{-- TABLA DE FIRMANTES CON RÚBRICAS Y METADATOS FORENSES --}}
<table class="cmi-inv-grid-table">
    <thead>
        <tr class="cmi-inv-sec-row">
            <td colspan="5">DETALLE DE FIRMANTES Y EVIDENCIA INDIVIDUAL</td>
        </tr>
        <tr>
            <th style="width:22%;">FIRMANTE Y ROL</th>
            <th style="width:16%;">IDENTIFICACIÓN</th>
            <th style="width:22%;">RÚBRICA ELECTRÓNICA</th>
            <th style="width:20%;">FECHA, IP Y OTP</th>
            <th style="width:20%;">HASH SHA-256 FIRMANTE</th>
        </tr>
    </thead>
    <tbody>
        @foreach($envelope->signers as $sg)
            <tr>
                <td>
                    <strong>{{ $sg->name }}</strong><br>
                    <span style="font-size:7.5pt;color:#4d7c3f;font-weight:700;">{{ $sg->role_label }}</span><br>
                    <span style="font-size:7.2pt;color:#475569;">{{ $sg->email }} {{ $sg->phone ? ('· ' . $sg->phone) : '' }}</span>
                </td>
                <td style="text-align:center;">
                    <strong>{{ $sg->doc_type }} {{ $sg->doc_number ?: '—' }}</strong><br>
                    <span style="font-size:7.5pt;font-weight:800;color:{{ $sg->status === 'firmado' ? '#166534' : '#b45309' }};">
                        {{ strtoupper($sg->status) }}
                    </span>
                </td>
                <td style="text-align:center;">
                    @if($sg->status === 'firmado')
                        @if($sg->signature_type === 'manuscrita' && $sg->signature_image)
                            <img src="{{ $sg->signature_image }}" alt="Firma" style="max-height:46px;max-width:135px;object-fit:contain;">
                        @else
                            <div style="font-family:Georgia,serif;font-style:italic;font-size:12pt;color:#0f291e;">{{ $sg->typed_signature ?: $sg->name }}</div>
                        @endif
                    @else
                        <span style="color:#94a3b8;font-size:7.5pt;">Pendiente</span>
                    @endif
                </td>
                <td style="font-size:7.4pt;">
                    @if($sg->signed_at)
                        <strong>Firmado:</strong> {{ $sg->signed_at->format('d/m/Y H:i:s') }}<br>
                        <strong>IP:</strong> {{ $sg->ip_address }}<br>
                        <strong>OTP:</strong> {{ $sg->otp_verified_at ? 'Verificado' : 'No requerido' }}
                    @else
                        Sin firma aún
                    @endif
                </td>
                <td style="font-family:monospace;font-size:6.8pt;word-break:break-all;">
                    {{ $sg->signer_hash ?: '—' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- BITÁCORA CRONOLÓGICA INMUTABLE --}}
<table class="cmi-inv-grid-table">
    <thead>
        <tr class="cmi-inv-sec-row">
            <td colspan="4">BITÁCORA CRONOLÓGICA DE AUDITORÍA FORENSE</td>
        </tr>
        <tr>
            <th style="width:16%;">FECHA / HORA</th>
            <th style="width:18%;">EVENTO</th>
            <th style="width:44%;">DESCRIPCIÓN</th>
            <th style="width:22%;">IP / HASH EVENTO</th>
        </tr>
    </thead>
    <tbody>
        @foreach($envelope->auditLogs as $log)
            <tr>
                <td style="font-family:monospace;font-size:7.4pt;text-align:center;">{{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '' }}</td>
                <td style="font-weight:700;font-size:7.5pt;text-transform:uppercase;">{{ str_replace('_', ' ', $log->event_type) }}</td>
                <td style="font-size:7.6pt;">{{ $log->description }}</td>
                <td style="font-family:monospace;font-size:6.8pt;word-break:break-all;">
                    IP: {{ $log->ip_address }}<br>{{ substr((string) $log->event_hash, 0, 24) }}…
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="cmi-seal-bar">
    <div style="flex:1;">
        <strong>Verificación Pública de Autenticidad · Consulta Mis Inmuebles S.A.S.</strong><br>
        Escanea el código QR o ingresa a: <strong>{{ route('frontoffice.firma.verify', $envelope->code) }}</strong><br>
        Emitido el {{ date('d/m/Y H:i:s') }} · NIT 901575056-8 · Ibagué, Colombia
    </div>
    @if(!empty($qrSvg))
        <div style="flex-shrink:0;">{!! $qrSvg !!}</div>
    @endif
</div>
@endsection
