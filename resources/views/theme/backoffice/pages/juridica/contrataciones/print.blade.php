@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', ($contract->code ?: 'DOC') . ' · ' . $contract->title)
@section('toolbar_title', 'Documento Jurídico Oficial · ' . ($contract->code ?: 'VISTA PREVIA'))

@section('toolbar_actions')
    @if(empty($isQuickPreview) && $contract->exists)
        <a href="{{ route('backoffice.juridica.firmas.create', ['source' => 'contrato', 'id' => $contract->id]) }}" class="cmi-doc-btn is-amber">Solicitar Firmas Electrónicas</a>
        <a href="{{ route('backoffice.juridica.contrataciones.word', $contract->id) }}" class="cmi-doc-btn is-purple">Descargar Word (.doc)</a>
        <a href="{{ route('backoffice.juridica.contrataciones.show', $contract->id) }}" class="cmi-doc-btn">Volver al Expediente</a>
    @endif
@endsection

@section('doc_styles')
    .cmi-contract-meta {
        display: flex; justify-content: space-between; align-items: center; gap: 12px;
        border-top: 1px solid #cbd5e1; border-bottom: 1px solid #cbd5e1;
        padding: 6px 8px; margin-bottom: 14px; font-size: 8.5pt; color: #334155;
        background: rgba(226, 239, 218, 0.55);
    }
    .cmi-contract-meta strong { color: #0f291e; }
    .cmi-legal-prose .jur-var-missing { background: none !important; border: none !important; color: #111 !important; font-weight: 400 !important; }
    .cmi-ctr-sig-grid {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 26px 28px;
        margin-top: 30px; page-break-inside: avoid; font-size: 9pt;
    }
    .cmi-ctr-sig-box { display: flex; flex-direction: column; justify-content: flex-end; min-height: 112px; }
    .cmi-ctr-sig-visual { min-height: 58px; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; padding-bottom: 4px; }
    .cmi-ctr-sig-line { border-top: 1.2px solid #111827; padding-top: 6px; }
    .cmi-ctr-sig-name { font-weight: 800; color: #0f172a; }
    .cmi-ctr-sig-doc { font-size: 8.4pt; color: #475569; margin-top: 2px; }
    .cmi-ctr-sig-role { font-size: 8pt; font-weight: 800; color: #4d7c3f; text-transform: uppercase; margin-top: 3px; }
@endsection

@section('doc_body')
@php
    $agencyName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyNit = optional($agency)->nit ?: '901.575.056-8';
    $tMeta = $contract->typeMeta();
    $parties = $contract->partiesArray();
    $p1 = $parties['primary'] ?? [];
    $p2 = $parties['secondary'] ?? [];
    $gu = $parties['guarantor'] ?? [];

    $cleanHtml = preg_replace(
        '/<span class="jur-var-missing"[^>]*>\[[^\]]+\]<\/span>/',
        '_______________________',
        (string) ($contract->rendered_html ?? '')
    );

    $envSigners = (!empty($latestEnvelope) && $latestEnvelope->signers) ? $latestEnvelope->signers->values() : collect();
    $getSigned = function (int $idx, ?string $matchName = null) use ($envSigners) {
        if ($matchName) {
            $needle = mb_strtolower(trim($matchName));
            foreach ($envSigners as $s) {
                if ($s->status === 'firmado' && $needle !== '' && strpos(mb_strtolower((string) $s->name), $needle) !== false) {
                    return $s;
                }
            }
        }
        $cand = $envSigners->get($idx);
        return ($cand && $cand->status === 'firmado') ? $cand : null;
    };

    $isAgencyFallback = in_array($contract->contract_type, ['corretaje', 'avaluo', 'servicios_profesionales'], true);
    $p2HasName = trim((string) ($p2['name'] ?? '')) !== '';
    $sigBlocks = [
        [
            'name' => $p1['name'] ?? '____________________________________',
            'doc' => ($p1['doc_type'] ?? 'C.C.') . ' No. ' . ($p1['doc_number'] ?? '________________________'),
            'role' => $p1['role'] ?? $tMeta['primary_role'],
            'signer' => $getSigned(0, $p1['name'] ?? null),
        ],
        [
            'name' => $p2HasName ? $p2['name'] : ($isAgencyFallback ? $agencyName : '____________________________________'),
            'doc' => ($p2['doc_type'] ?? ($isAgencyFallback && !$p2HasName ? 'NIT' : 'C.C.')) . ' No. ' . (trim((string) ($p2['doc_number'] ?? '')) !== '' ? $p2['doc_number'] : ($isAgencyFallback && !$p2HasName ? $agencyNit : '________________________')),
            'role' => $p2['role'] ?? $tMeta['secondary_role'],
            'signer' => $getSigned(1, $p2HasName ? $p2['name'] : ($isAgencyFallback ? $agencyName : null)),
        ],
    ];

    if (!empty($gu['name'])) {
        $sigBlocks[] = [
            'name' => $gu['name'],
            'doc' => ($gu['doc_type'] ?? 'C.C.') . ' No. ' . ($gu['doc_number'] ?? '________________________'),
            'role' => 'Deudor Solidario / Codeudor',
            'signer' => $getSigned(2, $gu['name']),
        ];
    }

    if (in_array($contract->contract_type, ['venta', 'arriendo'], true) || ($contract->contract_type === 'servicios_profesionales' && $p2HasName)) {
        $sigBlocks[] = [
            'name' => $agencyName,
            'doc' => 'NIT ' . $agencyNit . ' · ' . ($contract->contract_type === 'servicios_profesionales' ? 'Coordinación / Gestión' : 'Intermediación / Administración'),
            'role' => $contract->contract_type === 'servicios_profesionales' ? 'Agencia Coordinadora / Testigo' : 'Testigo / Agencia Inmobiliaria',
            'signer' => $getSigned(count($sigBlocks), $agencyName),
        ];
    }
@endphp

<div class="cmi-contract-meta">
    <div><strong>RADICADO:</strong> <span style="font-family:monospace;">{{ $contract->code ?: 'VISTA-PREVIA' }}</span> · {{ $tMeta['full_label'] }}</div>
    <div><strong>EMITIDO:</strong> {{ date('d/m/Y') }}</div>
</div>

<div class="cmi-legal-prose">
    {!! $cleanHtml !!}
</div>

<div class="cmi-ctr-sig-grid">
    @foreach($sigBlocks as $blk)
        @php $sg = $blk['signer']; @endphp
        <div class="cmi-ctr-sig-box">
            <div class="cmi-ctr-sig-visual">
                @if($sg)
                    @if($sg->signature_type === 'manuscrita' && $sg->signature_image)
                        <img src="{{ $sg->signature_image }}" alt="Firma electrónica" class="cmi-sig-img">
                    @else
                        <div style="font-family:Georgia,serif;font-style:italic;font-size:15pt;color:#0f291e;">{{ $sg->typed_signature ?: $sg->name }}</div>
                    @endif
                    <div class="cmi-sig-meta-tiny">
                        Firmado electrónicamente · {{ $sg->signed_at ? $sg->signed_at->format('d/m/Y H:i') : '' }} · IP {{ $sg->ip_address }} · Hash {{ substr((string) $sg->signer_hash, 0, 12) }}
                    </div>
                @endif
            </div>
            <div class="cmi-ctr-sig-line">
                <div class="cmi-ctr-sig-name">{{ $blk['name'] }}</div>
                <div class="cmi-ctr-sig-doc">{{ $blk['doc'] }}</div>
                <div class="cmi-ctr-sig-role">{{ $blk['role'] }}</div>
            </div>
        </div>
    @endforeach
</div>

@php
    $ctrCodeVal = \App\Support\BarcodeService::sanitizeCode((string) ($contract->code ?: ('CTR-' . ($contract->id ?? '0'))));
    $ctrBarcodeUri = \App\Support\BarcodeService::toDataUri($ctrCodeVal, 2, 34, true, 10, 5);
@endphp
<div class="cmi-seal-bar">
    <div style="flex:1;">
        <strong>Sello de Integridad Jurídica — {{ $agencyName }}</strong><br>
        SHA-256: <span style="font-family:monospace;">{{ $contract->verification_hash ?: 'BORRADOR' }}</span><br>
        @if(!empty($latestEnvelope))
            Sobre de Firma Electrónica: <strong>{{ $latestEnvelope->code }}</strong> ({{ $latestEnvelope->statusMeta()['label'] }}) · Verificación: {{ route('frontoffice.firma.verify', $latestEnvelope->code) }}
        @elseif(!empty($template))
            Plantilla base: {{ $template->code }} (v{{ $template->version }}) · {{ $template->legal_basis }}
        @endif
        @if(!empty($ctrBarcodeUri))
            <div style="margin-top:6px;">
                <img src="{{ $ctrBarcodeUri }}" style="max-width:190px;height:auto;border:1px solid #cbd5e1;border-radius:4px;background:#fff;" alt="Código de barras {{ $ctrCodeVal }}">
            </div>
        @endif
    </div>
    @if(!empty($qrSvg))
        <div style="flex-shrink:0;">{!! $qrSvg !!}</div>
    @endif
</div>
@endsection
