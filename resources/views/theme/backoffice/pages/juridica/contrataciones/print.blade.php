<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $contract->code }} · {{ $contract->title }}</title>
    <style>
        @page { size: letter; margin: 2.1cm 2.2cm; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #e2e8f0; color: #111827; font-family: Georgia, "Times New Roman", serif; font-size: 11.5pt; line-height: 1.62; }
        .no-print-bar {
            position: sticky; top: 0; z-index: 20; background: #0f291e; color: #fff;
            padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; gap: 12px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif; box-shadow: 0 4px 16px rgba(0,0,0,.25);
        }
        .no-print-bar button, .no-print-bar a {
            border: none; border-radius: 8px; padding: 8px 15px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-print-primary { background: #22c55e; color: #052e16; }
        .btn-print-word { background: #7c3aed; color: #fff; }
        .btn-print-back { background: rgba(255,255,255,.15); color: #fff; }

        .sheet {
            max-width: 820px; margin: 26px auto 44px; background: #fff; padding: 48px 56px;
            box-shadow: 0 14px 40px rgba(15,23,42,.18); border-radius: 6px;
        }
        .letterhead {
            display: flex; justify-content: space-between; align-items: center; gap: 18px;
            border-bottom: 2.5px solid #1b5e20; padding-bottom: 14px; margin-bottom: 24px;
            font-family: Arial, sans-serif;
        }
        .lh-brand { display: flex; align-items: center; gap: 12px; }
        .lh-brand img { height: 48px; width: auto; }
        .lh-name { font-size: 15px; font-weight: 900; color: #0f291e; }
        .lh-sub { font-size: 10.5px; color: #475569; line-height: 1.4; }
        .lh-meta { text-align: right; font-size: 10.5px; color: #334155; }
        .lh-code { font-family: monospace; font-size: 13px; font-weight: 900; color: #166534; }

        .doc-body h1, .doc-body h2, .doc-body h3 { font-family: Arial, sans-serif; color: #0f291e; margin-top: 16px; margin-bottom: 10px; }
        .doc-body p { text-align: justify; margin: 0 0 11pt; }
        .doc-body .jur-var-missing { background: none !important; border: none !important; color: #111 !important; font-weight: 400 !important; }

        .sig-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 38px 34px; margin-top: 46px;
            page-break-inside: avoid; font-family: Arial, sans-serif; font-size: 10pt;
        }
        .sig-box { padding-top: 38px; }
        .sig-line { border-top: 1.2px solid #111827; padding-top: 7px; }
        .sig-name { font-weight: 800; color: #0f172a; }
        .sig-doc { font-size: 9pt; color: #475569; margin-top: 2px; }
        .sig-role { font-size: 8.5pt; font-weight: 800; color: #166534; text-transform: uppercase; margin-top: 3px; }

        .seal-footer {
            margin-top: 40px; padding-top: 12px; border-top: 1px dashed #94a3b8;
            display: flex; justify-content: space-between; align-items: center; gap: 16px;
            font-family: Arial, sans-serif; font-size: 8.5pt; color: #475569; page-break-inside: avoid;
        }

        @media print {
            body { background: #fff; }
            .no-print-bar { display: none !important; }
            .sheet { max-width: none; margin: 0; padding: 0; box-shadow: none; border-radius: 0; }
        }
    </style>
</head>
<body>
@php
    $agencyName = optional($agency)->name ?: 'Consulta Mis Inmuebles S.A.S.';
    $agencyNit = optional($agency)->nit ?: '901.575.056-8';
    $agencyAddr = optional($agency)->address ?: 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Ibagué';
    $agencyPhone = optional($agency)->phone ?: '+57 320 305 2255';
    $agencyEmail = optional($agency)->email ?: 'info@consultamisinmuebles.com';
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
@endphp

<div class="no-print-bar">
    <div>
        <strong>Vista Notarial de Impresión / PDF</strong> · {{ $contract->code }}
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" class="btn-print-primary" onclick="window.print()">Imprimir / Guardar PDF</button>
        @if(empty($isQuickPreview) && $contract->exists)
            <a href="{{ route('backoffice.juridica.contrataciones.word', $contract->id) }}" class="btn-print-word">Descargar Word (.doc)</a>
            <a href="{{ route('backoffice.juridica.contrataciones.show', $contract->id) }}" class="btn-print-back">Volver al Expediente</a>
        @endif
    </div>
</div>

<div class="sheet">
    <div class="letterhead">
        <div class="lh-brand">
            <img src="{{ asset('assets/logo.png') }}" alt="{{ $agencyName }}">
            <div>
                <div class="lh-name">{{ $agencyName }}</div>
                <div class="lh-sub">
                    NIT {{ $agencyNit }} · {{ $agencyAddr }}<br>
                    WhatsApp: {{ $agencyPhone }} · {{ $agencyEmail }}
                </div>
            </div>
        </div>
        <div class="lh-meta">
            <div class="lh-code">{{ $contract->code }}</div>
            <div>{{ $tMeta['full_label'] }}</div>
            <div>Emitido: {{ date('d/m/Y') }}</div>
        </div>
    </div>

    <div class="doc-body">
        {!! $cleanHtml !!}
    </div>

    <div class="sig-grid">
        <div class="sig-box">
            <div class="sig-line">
                <div class="sig-name">{{ $p1['name'] ?? '____________________________________' }}</div>
                <div class="sig-doc">{{ ($p1['doc_type'] ?? 'C.C.') . ' No. ' . ($p1['doc_number'] ?? '________________________') }}</div>
                <div class="sig-role">{{ $p1['role'] ?? $tMeta['primary_role'] }}</div>
            </div>
        </div>
        <div class="sig-box">
            <div class="sig-line">
                <div class="sig-name">{{ $p2['name'] ?? (in_array($contract->contract_type, ['corretaje', 'avaluo']) ? $agencyName : '____________________________________') }}</div>
                <div class="sig-doc">{{ ($p2['doc_type'] ?? (in_array($contract->contract_type, ['corretaje', 'avaluo']) ? 'NIT' : 'C.C.')) . ' No. ' . ($p2['doc_number'] ?? (in_array($contract->contract_type, ['corretaje', 'avaluo']) ? $agencyNit : '________________________')) }}</div>
                <div class="sig-role">{{ $p2['role'] ?? $tMeta['secondary_role'] }}</div>
            </div>
        </div>

        @if(!empty($gu['name']))
            <div class="sig-box">
                <div class="sig-line">
                    <div class="sig-name">{{ $gu['name'] }}</div>
                    <div class="sig-doc">{{ ($gu['doc_type'] ?? 'C.C.') . ' No. ' . ($gu['doc_number'] ?? '________________________') }}</div>
                    <div class="sig-role">Deudor Solidario / Codeudor</div>
                </div>
            </div>
        @endif

        @if(in_array($contract->contract_type, ['venta', 'arriendo']))
            <div class="sig-box">
                <div class="sig-line">
                    <div class="sig-name">{{ $agencyName }}</div>
                    <div class="sig-doc">NIT {{ $agencyNit }} · Intermediación / Administración</div>
                    <div class="sig-role">Testigo / Agencia Inmobiliaria</div>
                </div>
            </div>
        @endif
    </div>

    <div class="seal-footer">
        <div style="flex:1;">
            <strong>Sello de Integridad Jurídica — Consulta Mis Inmuebles</strong><br>
            SHA-256: <span style="font-family:monospace;">{{ $contract->verification_hash ?: 'BORRADOR' }}</span><br>
            @if($template)
                Plantilla base: {{ $template->code }} (v{{ $template->version }}) · {{ $template->legal_basis }}
            @endif
        </div>
        @if(!empty($qrSvg))
            <div style="flex-shrink:0;">{!! $qrSvg !!}</div>
        @endif
    </div>
</div>
</body>
</html>
