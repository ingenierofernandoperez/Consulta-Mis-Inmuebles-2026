<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('doc_title', 'Documento Oficial · Consulta Mis Inmuebles S.A.S.')</title>
    <style>
        /* ============================================================================
           PAPELERÍA CORPORATIVA OFICIAL — CONSULTA MIS INMUEBLES S.A.S.
           Encabezado oficial + Marca de agua central + Pie de página con paginación
           Usada en Inventarios, Contratos, Modelos Jurídicos y Certificados de Firma
           ============================================================================ */
        @page {
            size: letter portrait;
            margin: 12mm 13mm 14mm 13mm;
            @bottom-center {
                content: "Página " counter(page) " de " counter(pages);
                font-family: Arial, Helvetica, sans-serif;
                font-size: 8pt;
                font-weight: 700;
                color: #1e293b;
            }
        }

        * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }

        body {
            margin: 0;
            background: #e2e8f0;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.45;
        }

        .cmi-doc-toolbar {
            position: sticky;
            top: 0;
            z-index: 90;
            background: linear-gradient(90deg, #091712, #14532d);
            color: #ffffff;
            padding: 11px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        .cmi-doc-toolbar-title {
            font-size: 13.5px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cmi-doc-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .cmi-doc-btn {
            border: none;
            border-radius: 9px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.14);
        }
        .cmi-doc-btn:hover { background: rgba(255, 255, 255, 0.24); }
        .cmi-doc-btn.is-primary { background: #22c55e; color: #052e16; }
        .cmi-doc-btn.is-primary:hover { background: #16a34a; color: #ffffff; }
        .cmi-doc-btn.is-purple { background: #6d28d9; color: #ffffff; }
        .cmi-doc-btn.is-amber { background: #f59e0b; color: #0f172a; }

        /* Contenedor de hoja en pantalla */
        .cmi-doc-sheet {
            position: relative;
            max-width: 850px;
            margin: 22px auto 40px;
            background: #ffffff;
            padding: 24px 34px 28px;
            border-radius: 6px;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        /* Marca de agua central fija (aparece detrás en pantalla y en TODA hoja al imprimir) */
        .cmi-watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 490px;
            height: 490px;
            background-image: url("{{ asset('assets/logo.png') }}");
            background-repeat: no-repeat;
            background-position: center center;
            background-size: contain;
            opacity: 0.11;
            pointer-events: none;
            z-index: 0;
        }

        @media screen {
            .cmi-watermark {
                position: absolute;
                top: 48%;
                left: 50%;
                width: 520px;
                height: 520px;
            }
        }

        /* Tabla maestra para repetir encabezado y pie de página en TODAS las páginas al imprimir */
        .cmi-print-frame {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 2;
        }

        .cmi-print-frame > thead { display: table-header-group; }
        .cmi-print-frame > tfoot { display: table-footer-group; }
        .cmi-print-frame > thead > tr > td,
        .cmi-print-frame > tfoot > tr > td,
        .cmi-print-frame > tbody > tr > td {
            border: none !important;
            padding: 0 !important;
            background: transparent !important;
        }

        /* ENCABEZADO OFICIAL IDÉNTICO AL FORMATO CORPORATIVO */
        .cmi-lh-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 4px 0 12px;
            margin-bottom: 6px;
        }

        .cmi-lh-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .cmi-lh-wordmark {
            text-align: right;
            line-height: 1.15;
        }

        .cmi-lh-title-row {
            font-size: 21pt;
            font-weight: 400;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .cmi-lh-title-green { color: #4d7c3f; font-weight: 500; }
        .cmi-lh-title-dark { color: #2f3538; font-weight: 400; }

        .cmi-lh-slogan {
            font-size: 9.5pt;
            font-weight: 600;
            color: #d4a62a;
            letter-spacing: 0.4px;
            margin-top: 3px;
            text-transform: uppercase;
        }

        .cmi-lh-nit {
            font-size: 8.2pt;
            color: #555555;
            margin-top: 2px;
            font-weight: 600;
        }

        /* PIE DE PÁGINA OFICIAL IDÉNTICO AL FORMATO CORPORATIVO */
        .cmi-lh-footer {
            margin-top: 16px;
            padding-top: 7px;
            border-top: 1px solid #334155;
            text-align: center;
            font-size: 8.5pt;
            color: #111827;
            line-height: 1.38;
        }

        .cmi-lh-footer-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 3px;
            padding: 0 8px;
        }

        .cmi-lh-footer-links a {
            color: #4d7c3f;
            text-decoration: underline;
            font-weight: 600;
            font-size: 8.5pt;
        }

        .cmi-lh-page-counter {
            margin-top: 3px;
            font-size: 8pt;
            font-weight: 700;
            color: #1e293b;
        }

        /* Estilos comunes para tablas oficiales del formato */
        .cmi-doc-heading {
            text-align: center;
            font-size: 11.5pt;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            margin: 4px 0 12px;
            letter-spacing: 0.3px;
        }

        .cmi-inv-meta-table,
        .cmi-inv-grid-table,
        .cmi-sig-official-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            background: transparent;
        }

        .cmi-inv-meta-table td,
        .cmi-inv-meta-table th,
        .cmi-inv-grid-table td,
        .cmi-inv-grid-table th,
        .cmi-sig-official-table td,
        .cmi-sig-official-table th {
            border: 1px solid #111827;
            padding: 4px 6px;
            font-size: 8.4pt;
            vertical-align: middle;
        }

        .cmi-inv-meta-table th {
            background: rgba(226, 239, 218, 0.85);
            color: #0f172a;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .cmi-inv-grid-table thead th {
            background: rgba(226, 239, 218, 0.88);
            color: #0f172a;
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
        }

        .cmi-inv-sec-row td {
            background: rgba(226, 239, 218, 0.88) !important;
            color: #0f172a;
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            font-size: 8.8pt;
            padding: 5px 6px !important;
        }

        .cmi-inv-sub-item {
            text-align: right;
            padding-right: 10px !important;
            font-size: 8pt !important;
        }

        .cmi-check-mark {
            font-weight: 900;
            font-size: 9.5pt;
            color: #14532d;
            text-align: center;
        }

        .cmi-check-r { color: #b45309; }
        .cmi-check-m { color: #b91c1c; }

        .cmi-legal-prose {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 10.5pt;
            line-height: 1.58;
            color: #111827;
            text-align: justify;
        }

        .cmi-legal-prose h1, .cmi-legal-prose h2, .cmi-legal-prose h3 {
            font-family: Arial, Helvetica, sans-serif;
            color: #0f291e;
            text-align: center;
        }

        .cmi-legal-prose p { margin: 0 0 10pt; text-align: justify; }

        .cmi-sig-official-table th {
            background: rgba(226, 239, 218, 0.88);
            font-weight: 800;
            text-align: center;
            font-size: 7.8pt;
            line-height: 1.25;
            padding: 6px 5px;
        }

        .cmi-sig-official-table .sig-area {
            height: 76px;
            vertical-align: top;
            padding: 4px 6px;
            position: relative;
        }

        .cmi-sig-img {
            max-height: 54px;
            max-width: 155px;
            display: block;
            margin: 4px auto 2px;
            object-fit: contain;
        }

        .cmi-sig-meta-tiny {
            font-size: 6.7pt;
            color: #166534;
            font-family: monospace;
            text-align: center;
            line-height: 1.2;
        }

        .cmi-gerencia-block {
            margin-top: 26px;
            page-break-inside: avoid;
            font-size: 10pt;
            color: #111827;
        }

        .cmi-seal-bar {
            margin-top: 16px;
            padding: 9px 12px;
            border: 1px dashed #64748b;
            border-radius: 8px;
            background: rgba(248, 250, 252, 0.85);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            font-size: 7.8pt;
            color: #334155;
            page-break-inside: avoid;
        }

        @media print {
            body { background: #ffffff !important; }
            .cmi-doc-toolbar { display: none !important; }
            .cmi-doc-sheet {
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                overflow: visible !important;
            }
            .cmi-lh-page-counter-screen { display: none !important; }
            tr { page-break-inside: avoid; }
        }

        @yield('doc_styles')
    </style>
</head>
<body>
@php
    $__ag = isset($agency) && $agency ? $agency : \App\Models\Agency::where('active', 'Si')->orWhere('id', 1)->first();
    $__agName = optional($__ag)->name ?: 'CONSULTA MIS INMUEBLES S.A.S';
    $__agSlogan = optional($__ag)->slogan ?: 'TU NUEVO COMIENZO EMPIEZA HOY !';
    $__agNit = optional($__ag)->nit ?: '901575056-8';
    $__agAddress = optional($__ag)->address ?: 'Carrera 3 # 8-39 Edificio El Escorial Oficina T6. Barrio La Pola. Ibagué, Colombia';
    $__agPhone = optional($__ag)->phone ?: '+57 320 305 2255';
    $__agEmail = optional($__ag)->email ?: 'info@consultamisinmuebles.com';
    $__agWeb = 'www.consultamisinmuebles.com';
@endphp

<div class="cmi-doc-toolbar">
    <div class="cmi-doc-toolbar-title">
        <span>@yield('toolbar_title', 'Documento Corporativo Oficial · Consulta Mis Inmuebles S.A.S.')</span>
    </div>
    <div class="cmi-doc-toolbar-actions">
        <button type="button" class="cmi-doc-btn is-primary" onclick="window.print()">Imprimir / Guardar PDF</button>
        @yield('toolbar_actions')
    </div>
</div>

<div class="cmi-doc-sheet">
    <div class="cmi-watermark" aria-hidden="true"></div>

    <table class="cmi-print-frame">
        <thead>
            <tr>
                <td>
                    <div class="cmi-lh-header">
                        <img src="{{ asset('assets/logo.png') }}" alt="{{ $__agName }}" class="cmi-lh-logo">
                        <div class="cmi-lh-wordmark">
                            <div class="cmi-lh-title-row">
                                <span class="cmi-lh-title-green">CONSULTA</span>
                                <span class="cmi-lh-title-dark">MIS INMUEBLES S.A.S</span>
                            </div>
                            <div class="cmi-lh-slogan">{{ $__agSlogan }}</div>
                            <div class="cmi-lh-nit">NIT &nbsp;{{ $__agNit }}</div>
                        </div>
                    </div>
                </td>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    @yield('doc_body')
                </td>
            </tr>
        </tbody>

        <tfoot>
            <tr>
                <td>
                    <div class="cmi-lh-footer">
                        <div>{{ $__agAddress }}</div>
                        <div>WhatsApp {{ $__agPhone }}</div>
                        <div class="cmi-lh-footer-links">
                            <a href="https://{{ $__agWeb }}" target="_blank">{{ $__agWeb }}</a>
                            <a href="mailto:{{ $__agEmail }}">{{ $__agEmail }}</a>
                        </div>
                        <div class="cmi-lh-page-counter cmi-lh-page-counter-screen">
                            Documento oficial paginado automáticamente al imprimir / guardar en PDF
                        </div>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

@yield('doc_scripts')
</body>
</html>
