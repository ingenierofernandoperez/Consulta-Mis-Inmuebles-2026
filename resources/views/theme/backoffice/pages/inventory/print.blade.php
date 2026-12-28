@extends('theme.backoffice.layouts.document-letterhead')

@section('doc_title', 'Inventario Inmueble · ' . ($inventory->property_code ?: $inventory->code))
@section('toolbar_title', 'Acta Oficial de Inventario · ' . ($inventory->code ?: ('INV-' . $inventory->id)))

@section('toolbar_actions')
    <a href="{{ route('backoffice.juridica.firmas.create', ['source' => 'inventario', 'id' => $inventory->id]) }}" class="cmi-doc-btn is-amber">Solicitar Firmas Electrónicas</a>
    <a href="{{ route('backoffice.inventory.show', $inventory->id) }}" class="cmi-doc-btn">Volver al Expediente</a>
@endsection

@section('doc_body')
@php
    $parties = $inventory->partiesArray();
    $spaces = $inventory->spacesArray();
    $utilities = $inventory->utilitiesArray();
    $keys = $inventory->keysArray();
    $evidences = $inventory->evidencesArray();
    $photos = $evidences['photos'] ?? [];

    $landlord = $parties['landlord'] ?? [];
    $tenant = $parties['tenant'] ?? [];
    $owner = $parties['owner'] ?? [];
    $agRecv = $parties['agency_receiver'] ?? [];
    $agDeliv = $parties['agency_deliverer'] ?? [];

    $agRep = optional(optional($agency)->ceo)->fullname ?: 'FERNANDO ANDRÉS PÉREZ ALARCÓN';
    $agName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agNit = optional($agency)->nit ?: '901575056-8';

    // Mapear firmantes electrónicos si existe sobre de firma vinculado
    $signedSigners = collect();
    if (!empty($latestEnvelope) && $latestEnvelope->signers) {
        $signedSigners = $latestEnvelope->signers;
    }

    $findSigner = function (array $keywords, int $fallbackIdx) use ($signedSigners) {
        foreach ($signedSigners as $s) {
            $lbl = mb_strtolower((string) $s->role_label);
            foreach ($keywords as $kw) {
                if (strpos($lbl, $kw) !== false) {
                    return $s;
                }
            }
        }
        return $signedSigners->values()->get($fallbackIdx);
    };

    $sigSlots = [
        [
            'header' => 'ENTREGA EN REPRESENTACIÓN DEL ARRENDADOR',
            'party' => $landlord,
            'signer' => $findSigner(['arrendador', 'propietario'], 0),
        ],
        [
            'header' => 'RECIBE EN REPRESENTACIÓN DE LOS ARRENDATARIOS',
            'party' => $tenant,
            'signer' => $findSigner(['arrendatario', 'inquilino', 'receptor'], 1),
        ],
        [
            'header' => 'RECIBE EL INMUEBLE POR LA AGENCIA INMOBILIARIA',
            'party' => $agRecv,
            'signer' => $findSigner(['recibe el inmueble', 'por la agencia'], 2),
        ],
        [
            'header' => 'ENTREGA EL INMUEBLE A LA AGENCIA INMOBILIARIA',
            'party' => $agDeliv,
            'signer' => $findSigner(['entrega el inmueble', 'a la agencia'], 3),
        ],
    ];
@endphp

<div class="cmi-doc-heading">
    INVENTARIO DEL BIEN INMUEBLE CON CÓDIGO No° {{ $inventory->property_code ?: $inventory->code }}
</div>

{{-- TABLA DE METADATOS EXACTA AL FORMATO INSTITUCIONAL --}}
<table class="cmi-inv-meta-table">
    <tr>
        <th style="width:17%;">FECHA INICIAL</th>
        <td style="width:33%;">{{ $inventory->initial_date ? date('d/m/Y', strtotime($inventory->initial_date)) : '' }}</td>
        <th style="width:17%;">FECHA FINAL</th>
        <td style="width:33%;">{{ $inventory->final_date ? date('d/m/Y', strtotime($inventory->final_date)) : '' }}</td>
    </tr>
    <tr>
        <th>INMUEBLE</th>
        <td>{{ $inventory->property_name ?: $inventory->name }}</td>
        <th>CÓDIGO ACTA / INM.</th>
        <td><strong>{{ $inventory->code }}</strong> @if($inventory->property_code) · Inm: {{ $inventory->property_code }} @endif</td>
    </tr>
    <tr>
        <th>DIRECCIÓN</th>
        <td colspan="3">{{ $inventory->property_address ?: optional($inventory->property)->address }}</td>
    </tr>
    <tr>
        <th>ARRENDADOR</th>
        <td>{{ $landlord['name'] ?? '' }}</td>
        <th>C.C. / TELÉFONO</th>
        <td>{{ $landlord['doc_number'] ?? '' }} @if(!empty($landlord['phone'])) · {{ $landlord['phone'] }} @endif</td>
    </tr>
    <tr>
        <th>ARRENDATARIO</th>
        <td>{{ $tenant['name'] ?? '' }}</td>
        <th>C.C. / TELÉFONO</th>
        <td>{{ $tenant['doc_number'] ?? '' }} @if(!empty($tenant['phone'])) · {{ $tenant['phone'] }} @endif</td>
    </tr>
    <tr>
        <th>PROPIETARIO</th>
        <td>{{ $owner['name'] ?? ($landlord['name'] ?? '') }}</td>
        <th>CONTRATO ASOC.</th>
        <td>{{ optional($inventory->contract)->code ?: '—' }}</td>
    </tr>
</table>

<div style="font-size:7.8pt;color:#334155;margin:-6px 0 9px;text-align:center;">
    <strong>Convenciones de Calificación:</strong> &nbsp;
    <strong style="color:#14532d;">B</strong> = Bueno / Óptimo &nbsp;|&nbsp;
    <strong style="color:#b45309;">R</strong> = Regular / Desgaste leve &nbsp;|&nbsp;
    <strong style="color:#b91c1c;">M</strong> = Malo / Dañado o Faltante
</div>

{{-- MATRIZ DINÁMICA DE 10 COLUMNAS POR CADA ESPACIO ACTIVADO --}}
@foreach($spaces as $sp)
    @if(!empty($sp['enabled']))
        <table class="cmi-inv-grid-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width:22%;">ESPACIO / ELEMENTO</th>
                    <th rowspan="2" style="width:5.5%;">CANT</th>
                    <th rowspan="2" style="width:11.5%;">MATERIAL</th>
                    <th colspan="4" style="width:30.5%;">ESTADO ENTREGA INICIAL</th>
                    <th colspan="4" style="width:30.5%;">ESTADO ENTREGA FINAL</th>
                </tr>
                <tr>
                    <th style="width:3.5%;">B</th>
                    <th style="width:3.5%;">R</th>
                    <th style="width:3.5%;">M</th>
                    <th style="width:20%;">OBSERVACIONES</th>
                    <th style="width:3.5%;">B</th>
                    <th style="width:3.5%;">R</th>
                    <th style="width:3.5%;">M</th>
                    <th style="width:20%;">OBSERVACIONES</th>
                </tr>
            </thead>
            <tbody>
                <tr class="cmi-inv-sec-row">
                    <td colspan="11">{{ $sp['name'] ?? 'ESPACIO' }}</td>
                </tr>
                @foreach(($sp['items'] ?? []) as $it)
                    @php
                        $is = strtoupper(trim((string) ($it['init_state'] ?? '')));
                        $fs = strtoupper(trim((string) ($it['final_state'] ?? '')));
                    @endphp
                    <tr>
                        <td class="{{ !empty($it['is_sub']) ? 'cmi-inv-sub-item' : '' }}" style="font-weight:{{ !empty($it['is_sub']) ? '500' : '700' }};">
                            {{ $it['name'] ?? '' }}
                        </td>
                        <td style="text-align:center;">{{ $it['qty'] ?? '' }}</td>
                        <td>{{ $it['material'] ?? '' }}</td>
                        <td class="cmi-check-mark">{{ $is === 'B' ? 'X' : '' }}</td>
                        <td class="cmi-check-mark cmi-check-r">{{ $is === 'R' ? 'X' : '' }}</td>
                        <td class="cmi-check-mark cmi-check-m">{{ $is === 'M' ? 'X' : '' }}</td>
                        <td style="font-size:7.6pt;">{{ $it['init_obs'] ?? '' }}</td>
                        <td class="cmi-check-mark">{{ $fs === 'B' ? 'X' : '' }}</td>
                        <td class="cmi-check-mark cmi-check-r">{{ $fs === 'R' ? 'X' : '' }}</td>
                        <td class="cmi-check-mark cmi-check-m">{{ $fs === 'M' ? 'X' : '' }}</td>
                        <td style="font-size:7.6pt;">{{ $it['final_obs'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endforeach

{{-- SERVICIOS PÚBLICOS Y LECTURAS DE MEDIDORES (LEY 820 DE 2003 ART. 15) --}}
<table class="cmi-inv-grid-table" style="page-break-inside:avoid;">
    <thead>
        <tr class="cmi-inv-sec-row">
            <td colspan="6">SERVICIOS PÚBLICOS DOMICILIARIOS Y LECTURAS DE MEDIDORES (ART. 15 LEY 820 DE 2003)</td>
        </tr>
        <tr>
            <th style="width:27%;">SERVICIO / OBLIGACIÓN</th>
            <th style="width:15%;">No. CUENTA / CONTRATO</th>
            <th style="width:13%;">LECTURA INICIAL</th>
            <th style="width:13%;">LECTURA FINAL</th>
            <th style="width:12%;">ESTADO</th>
            <th style="width:20%;">OBSERVACIONES</th>
        </tr>
    </thead>
    <tbody>
        @foreach($utilities as $u)
            <tr>
                <td style="font-weight:700;">{{ $u['name'] ?? '' }}</td>
                <td style="text-align:center;">{{ $u['account_no'] ?? '' }}</td>
                <td style="text-align:center;">{{ $u['initial_reading'] ?? '' }}</td>
                <td style="text-align:center;">{{ $u['final_reading'] ?? '' }}</td>
                <td style="text-align:center;font-weight:700;">{{ $u['status'] ?? '' }}</td>
                <td style="font-size:7.7pt;">{{ $u['observations'] ?? '' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- CONTROL DE LLAVES, CONTROLES Y ACCESOS --}}
<table class="cmi-inv-grid-table" style="page-break-inside:avoid;">
    <thead>
        <tr class="cmi-inv-sec-row">
            <td colspan="4">CONTROL DE LLAVES, CONTROLES Y ACCESOS ENTREGADOS</td>
        </tr>
        <tr>
            <th style="width:42%;">CONCEPTO / ACCESO</th>
            <th style="width:14%;">CANT. INICIAL</th>
            <th style="width:14%;">CANT. FINAL</th>
            <th style="width:30%;">OBSERVACIONES</th>
        </tr>
    </thead>
    <tbody>
        @foreach($keys as $k)
            <tr>
                <td style="font-weight:700;">{{ $k['name'] ?? '' }}</td>
                <td style="text-align:center;">{{ $k['qty_initial'] ?? '' }}</td>
                <td style="text-align:center;">{{ $k['qty_final'] ?? '' }}</td>
                <td style="font-size:7.7pt;">{{ $k['observations'] ?? '' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- OBSERVACIONES GENERALES Y REFERENCIA DE EVIDENCIA AUDIOVISUAL --}}
<table class="cmi-inv-grid-table" style="page-break-inside:avoid;">
    <thead>
        <tr class="cmi-inv-sec-row">
            <td>OBSERVACIONES GENERALES Y REGISTRO FOTOGRÁFICO / AUDIOVISUAL (ART. 243–244 CGP)</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="min-height:52px;vertical-align:top;padding:7px 8px;font-size:8.4pt;">
                @if($inventory->observations)
                    {!! nl2br(e($inventory->observations)) !!}
                @else
                    <span style="color:#64748b;">Sin observaciones adicionales registradas.</span>
                @endif
                @if(!empty($evidences['video_url']))
                    <div style="margin-top:6px;"><strong>Anexo Video / Tour 360°:</strong> {{ $evidences['video_url'] }}</div>
                @endif
                @if(!empty($photos))
                    <div style="margin-top:6px;"><strong>Anexo Fotográfico Incorporado:</strong> {{ count($photos) }} fotografía(s) verificada(s) en expediente digital {{ $inventory->code }}.</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;">
                        @foreach(array_slice($photos, 0, 8) as $ph)
                            <img src="{{ asset($ph['path']) }}" alt="Evidencia" style="width:78px;height:58px;object-fit:cover;border:1px solid #94a3b8;border-radius:3px;">
                        @endforeach
                    </div>
                @endif
            </td>
        </tr>
    </tbody>
</table>

{{-- CLÁUSULA LEGAL ACTUALIZADA --}}
<div class="cmi-legal-prose" style="font-size:8.9pt;line-height:1.45;margin:10px 0 14px;padding:10px 12px;border:1px solid #111827;background:rgba(255,255,255,0.75);page-break-inside:avoid;">
    {!! nl2br(e($inventory->legalClause())) !!}
</div>

{{-- TABLA OFICIAL DE 4 COLUMNAS DE FIRMAS (CON INTEGRACIÓN DE FIRMAS ELECTRÓNICAS EN VIVO) --}}
<table class="cmi-sig-official-table" style="page-break-inside:avoid;">
    <thead>
        <tr>
            @foreach($sigSlots as $slot)
                <th style="width:25%;">{{ $slot['header'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        <tr>
            @foreach($sigSlots as $slot)
                @php
                    $sg = $slot['signer'];
                    $pt = $slot['party'];
                    $isSigned = $sg && $sg->status === 'firmado';
                @endphp
                <td class="sig-area">
                    <div style="font-size:7pt;font-weight:700;color:#475569;margin-bottom:2px;">FIRMA:</div>
                    @if($isSigned)
                        @if($sg->signature_type === 'manuscrita' && $sg->signature_image)
                            <img src="{{ $sg->signature_image }}" alt="Firma electrónica" class="cmi-sig-img">
                        @else
                            <div style="font-family:Georgia,serif;font-style:italic;font-size:13pt;text-align:center;color:#0f291e;margin:10px 0 4px;">
                                {{ $sg->typed_signature ?: $sg->name }}
                            </div>
                        @endif
                        <div class="cmi-sig-meta-tiny">
                            Firmado electrónicamente<br>
                            {{ $sg->signed_at ? $sg->signed_at->format('d/m/Y H:i') : '' }} · IP {{ $sg->ip_address }}<br>
                            Hash: {{ substr((string) $sg->signer_hash, 0, 14) }}
                        </div>
                    @endif
                </td>
            @endforeach
        </tr>
        <tr>
            @foreach($sigSlots as $slot)
                @php
                    $sg = $slot['signer'];
                    $pt = $slot['party'];
                    $displayName = ($sg && $sg->name) ? $sg->name : ($pt['name'] ?? '');
                @endphp
                <td style="font-size:7.6pt;"><strong>NOMBRE:</strong> {{ $displayName }}</td>
            @endforeach
        </tr>
        <tr>
            @foreach($sigSlots as $slot)
                @php
                    $sg = $slot['signer'];
                    $pt = $slot['party'];
                    $displayDoc = ($sg && $sg->doc_number) ? ($sg->doc_type . ' ' . $sg->doc_number) : ($pt['doc_number'] ?? '');
                @endphp
                <td style="font-size:7.6pt;"><strong>C.C.:</strong> {{ $displayDoc }}</td>
            @endforeach
        </tr>
        <tr>
            @foreach($sigSlots as $slot)
                @php
                    $sg = $slot['signer'];
                    $pt = $slot['party'];
                    $displayPhone = ($sg && $sg->phone) ? $sg->phone : ($pt['phone'] ?? '');
                @endphp
                <td style="font-size:7.6pt;"><strong>TELÉFONO:</strong> {{ $displayPhone }}</td>
            @endforeach
        </tr>
    </tbody>
</table>

{{-- BLOQUE OFICIAL GERENCIA GENERAL (PÁGINA 11 DEL FORMATO) --}}
<div class="cmi-gerencia-block">
    <div style="width:270px;border-top:1px solid #111827;padding-top:5px;">
        <div style="font-weight:800;text-transform:uppercase;">{{ $agRep }}</div>
        <div style="font-size:9pt;color:#334155;">Gerente General y Representante Legal</div>
        <div style="font-size:8.5pt;color:#4d7c3f;font-weight:700;">{{ $agName }} · NIT {{ $agNit }}</div>
    </div>
</div>

{{-- SELLO DE INTEGRIDAD SHA-256 + QR + CÓDIGO DE BARRAS --}}
@php
    $invPrintBarcodeUri = \App\Support\BarcodeService::toDataUri(\App\Support\BarcodeService::inventoryBarcodeValue($inventory), 2, 34, true, 10, 5);
@endphp
<div class="cmi-seal-bar">
    <div style="flex:1;">
        <strong>Sello de Integridad Digital — {{ $agName }}</strong><br>
        Acta: <strong>{{ $inventory->code }}</strong> · Huella SHA-256: <span style="font-family:monospace;">{{ $inventory->verification_hash ?: 'BORRADOR' }}</span><br>
        @if(!empty($latestEnvelope))
            Sobre de Firma Electrónica: <strong>{{ $latestEnvelope->code }}</strong> ({{ $latestEnvelope->statusMeta()['label'] }}) · Verificación: {{ route('frontoffice.firma.verify', $latestEnvelope->code) }}
        @else
            Ley 820 de 2003 · Código Civil Arts. 1997–2005 · CGP Arts. 243, 244 y 422 · Ley 527 de 1999 · Decreto 2364 de 2012
        @endif
        @if(!empty($invPrintBarcodeUri))
            <div style="margin-top:6px;">
                <img src="{{ $invPrintBarcodeUri }}" style="max-width:190px;height:auto;border:1px solid #cbd5e1;border-radius:4px;background:#fff;" alt="Código de barras {{ $inventory->code }}">
            </div>
        @endif
    </div>
    @if(!empty($qrSvg))
        <div style="flex-shrink:0;">{!! $qrSvg !!}</div>
    @endif
</div>
@endsection
