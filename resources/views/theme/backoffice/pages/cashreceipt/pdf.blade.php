<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Caja N.° {{ str_pad((string) $cashreceipt->id, 5, '0', STR_PAD_LEFT) }} · Consulta Mis Inmuebles S.A.S.</title>
    <style>
        @page {
            size: letter portrait;
            margin: 8mm 11mm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            color: #0f172a;
            background: #ffffff;
        }
        .rc-sheet {
            border: 0.45mm solid #14532d;
            border-radius: 3mm;
            overflow: hidden;
            margin-bottom: 5mm;
            page-break-inside: avoid;
        }
        .rc-topbar {
            background: #14532d;
            border-top: 0.9mm solid #d4a62a;
            color: #ffffff;
            padding: 1.8mm 4mm;
            font-size: 7pt;
            font-weight: bold;
        }
        .rc-topbar-tbl {
            width: 100%;
            border-collapse: collapse;
        }
        .rc-topbar-tbl td {
            vertical-align: middle;
        }
        .rc-inner {
            padding: 3.5mm 4.5mm 3mm 4.5mm;
        }
        .rc-head-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2.8mm;
        }
        .rc-head-tbl td {
            vertical-align: middle;
        }
        .rc-logo {
            max-width: 52mm;
            max-height: 15mm;
            display: block;
        }
        .rc-company {
            text-align: right;
            font-size: 6.8pt;
            line-height: 1.32;
            color: #334155;
        }
        .rc-company strong {
            color: #14532d;
        }
        .rc-num-pill {
            display: inline-block;
            background: #ecfdf5;
            border: 0.35mm solid #6eb04f;
            color: #14532d;
            font-size: 8.2pt;
            font-weight: bold;
            padding: 1mm 3mm;
            border-radius: 2mm;
            margin-bottom: 1.2mm;
        }
        .rc-body-box {
            border: 0.35mm solid #cbd5e1;
            border-radius: 2.2mm;
            padding: 2.6mm 3.5mm;
            background: #ffffff;
            margin-bottom: 2.5mm;
        }
        .rc-field-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.6mm;
        }
        .rc-field-tbl td {
            vertical-align: top;
            padding: 0.9mm 0;
            font-size: 7.6pt;
            line-height: 1.3;
        }
        .rc-lbl {
            width: 32mm;
            font-weight: bold;
            color: #14532d;
            white-space: nowrap;
            padding-right: 2.5mm;
        }
        .rc-val {
            border-bottom: 0.25mm solid #64748b;
            color: #0f172a;
            padding-left: 1.5mm;
            padding-bottom: 0.6mm;
        }
        .rc-totals-tbl {
            width: 100%;
            border-collapse: separate;
            border-spacing: 2mm 0;
            margin-top: 2mm;
        }
        .rc-totals-tbl td {
            width: 25%;
            text-align: center;
            vertical-align: top;
        }
        .rc-tot-lbl {
            font-size: 6.4pt;
            font-weight: bold;
            color: #14532d;
            margin-bottom: 0.8mm;
            text-transform: uppercase;
        }
        .rc-tot-box {
            border: 0.4mm solid #14532d;
            border-radius: 1.8mm;
            padding: 1.4mm 1mm;
            font-size: 8pt;
            font-weight: bold;
            color: #0f172a;
            background: #f8fafc;
        }
        .rc-tot-box.is-pay {
            background: #ecfdf5;
            color: #14532d;
            border-color: #1b5e20;
        }

        /* Bloque dual de firmas con firma oficial siempre visible de Fernando Pérez */
        .rc-sigs-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2mm;
        }
        .rc-sigs-tbl td {
            width: 50%;
            vertical-align: bottom;
            text-align: center;
            padding: 0 4mm;
        }
        .rc-sig-img-wrap {
            height: 15.5mm;
            vertical-align: bottom;
            text-align: center;
        }
        .rc-sig-img {
            max-width: 54mm;
            max-height: 14.8mm;
            display: block;
            margin: 0 auto;
        }
        .rc-sig-line {
            border-top: 0.35mm solid #334155;
            margin: 0.8mm auto 1mm auto;
            width: 66mm;
        }
        .rc-sig-title {
            font-size: 7.2pt;
            font-weight: bold;
            color: #14532d;
            line-height: 1.15;
        }
        .rc-sig-sub {
            font-size: 5.9pt;
            color: #475569;
            margin-top: 0.3mm;
        }
        .rc-foot {
            background: #f0fdf4;
            border-top: 0.25mm solid #bbf7d0;
            padding: 1.4mm 4mm;
            font-size: 6.2pt;
            color: #14532d;
        }
        .rc-foot-tbl {
            width: 100%;
            border-collapse: collapse;
        }
        .rc-cut-divider {
            border-top: 0.35mm dashed #94a3b8;
            margin: 3.5mm 0 4.5mm 0;
            text-align: center;
            font-size: 5.8pt;
            color: #64748b;
        }
    </style>
</head>
<body>
@php
    $fecha = \Carbon\Carbon::parse($cashreceipt->date ?: now());
    $numRecibo = str_pad((string) $cashreceipt->id, 5, '0', STR_PAD_LEFT);
    $copies = ['ORIGINAL · CLIENTE', 'COPIA · ARCHIVO INMOBILIARIA'];
    $sig = $managerSig ?? \App\Services\CorporateSignatureService::payload();
    $logo = $logoDataUri ?? \App\Services\CorporateSignatureService::longLogoDataUri();
@endphp

@foreach($copies as $copyIdx => $copyLabel)
    <div class="rc-sheet">
        <div class="rc-topbar">
            <table class="rc-topbar-tbl">
                <tr>
                    <td style="text-align:left;">CONSULTA MIS INMUEBLES S.A.S. · NIT 901.575.056-8</td>
                    <td style="text-align:right;color:#fde047;">{{ $copyLabel }}</td>
                </tr>
            </table>
        </div>

        <div class="rc-inner">
            <table class="rc-head-tbl">
                <tr>
                    <td style="width:48%;">
                        @if(!empty($logo))
                            <img src="{{ $logo }}" alt="Consulta Mis Inmuebles" class="rc-logo">
                        @else
                            <strong style="font-size:11pt;color:#14532d;">CONSULTA MIS INMUEBLES S.A.S.</strong>
                        @endif
                    </td>
                    <td style="width:52%;" class="rc-company">
                        <div class="rc-num-pill">RECIBO DE CAJA N.° {{ $numRecibo }}</div><br>
                        <strong>Dirección:</strong> Cra 3 # 8-39 Edif. El Escorial Of. T6 · Ibagué, Tolima<br>
                        <strong>Celular / WhatsApp:</strong> +57 320 305 2255 · <strong>NIT:</strong> 901.575.056-8<br>
                        <strong>Email:</strong> info@consultamisinmuebles.com
                    </td>
                </tr>
            </table>

            <div class="rc-body-box">
                <table class="rc-field-tbl">
                    <tr>
                        <td class="rc-lbl">RECIBÍ DE:</td>
                        <td class="rc-val"><strong>{{ $cashreceipt->received_from }}</strong></td>
                        <td class="rc-lbl" style="width:16mm;padding-left:3mm;">C.C. / NIT:</td>
                        <td class="rc-val" style="width:36mm;">{{ $cashreceipt->document_number }}</td>
                    </tr>
                </table>
                <table class="rc-field-tbl" style="margin-bottom:0.8mm;">
                    <tr>
                        <td class="rc-lbl">POR CONCEPTO DE:</td>
                        <td class="rc-val">{{ $cashreceipt->concept }}</td>
                    </tr>
                </table>

                <table class="rc-totals-tbl">
                    <tr>
                        <td>
                            <div class="rc-tot-lbl">Fecha</div>
                            <div class="rc-tot-box">{{ $fecha->format('d/m/Y') }}</div>
                        </td>
                        <td>
                            <div class="rc-tot-lbl">Valor Total</div>
                            <div class="rc-tot-box">$ {{ number_format((float) $cashreceipt->total, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            <div class="rc-tot-lbl">Abono Recibido</div>
                            <div class="rc-tot-box is-pay">$ {{ number_format((float) $cashreceipt->payment, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            <div class="rc-tot-lbl">Saldo Pendiente</div>
                            <div class="rc-tot-box">$ {{ number_format((float) $cashreceipt->balance, 0, ',', '.') }}</div>
                        </td>
                    </tr>
                </table>
            </div>

            <table class="rc-sigs-tbl">
                <tr>
                    <td>
                        <div class="rc-sig-img-wrap"></div>
                        <div class="rc-sig-line"></div>
                        <div class="rc-sig-title">FIRMA DEL CLIENTE / PAGADOR</div>
                        <div class="rc-sig-sub">{{ $cashreceipt->received_from }} · Doc. {{ $cashreceipt->document_number }}</div>
                    </td>
                    <td>
                        <div class="rc-sig-img-wrap">
                            @if(!empty($sig['signature_data_uri']))
                                <img src="{{ $sig['signature_data_uri'] }}" alt="Firma Gerente General" class="rc-sig-img">
                            @endif
                        </div>
                        <div class="rc-sig-line"></div>
                        <div class="rc-sig-title">{{ $sig['signer_name'] }}</div>
                        <div class="rc-sig-sub">{{ $sig['signer_title'] }} · Firma Autorizada</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="rc-foot">
            <table class="rc-foot-tbl">
                <tr>
                    <td><strong>Sitio Web:</strong> www.consultamisinmuebles.com · <strong>Tel:</strong> +57 320 305 2255</td>
                    <td style="text-align:right;font-family:monospace;font-size:5.6pt;color:#475569;">Firma Gerencial SHA-256: {{ substr((string) ($sig['signature_hash'] ?? ''), 0, 16) }}</td>
                </tr>
            </table>
        </div>
    </div>

    @if($copyIdx === 0)
        <div class="rc-cut-divider">✂ &nbsp; Cortar por la línea punteada &nbsp; ✂</div>
    @endif
@endforeach
</body>
</html>
