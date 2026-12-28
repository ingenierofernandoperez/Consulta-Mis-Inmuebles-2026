<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado {{ $enrollment->certificate_code }} · {{ $enrollment->full_name }}</title>
    <style>
        @page { size: letter landscape; margin: 10mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 18px;
            background: #e2e8f0;
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            color: #0f172a;
        }
        .cert-toolbar {
            max-width: 1040px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            background: #0f172a;
            color: #ffffff;
            padding: 10px 16px;
            border-radius: 10px;
        }
        .cert-toolbar button, .cert-toolbar a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: #ffffff;
        }
        .cert-btn-print { background: #15803d; }
        .cert-btn-back { background: #334155; }

        .cert-sheet {
            position: relative;
            width: 1040px;
            min-height: 700px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 18px 46px rgba(15, 23, 42, .22);
            padding: 26px;
            overflow: hidden;
        }
        .cert-border-outer {
            position: relative;
            border: 5px solid #14532d;
            padding: 10px;
            min-height: 648px;
            display: flex;
            flex-direction: column;
        }
        .cert-border-inner {
            position: relative;
            border: 2px solid #ca8a04;
            padding: 26px 42px 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 2;
        }
        .cert-watermark {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.055;
            pointer-events: none;
            z-index: 1;
        }
        .cert-watermark img { width: 420px; height: auto; }
        .cert-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1.5px solid #dcfce7;
            padding-bottom: 12px;
        }
        .cert-logo { height: 64px; width: auto; }
        .cert-org { text-align: right; font-size: 11px; color: #475569; line-height: 1.45; }
        .cert-org strong { display: block; font-size: 13.5px; color: #14532d; letter-spacing: .04em; }

        .cert-body {
            text-align: center;
            padding: 16px 10px 10px;
        }
        .cert-kicker {
            display: inline-block;
            padding: 4px 16px;
            border-radius: 999px;
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #14532d;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .cert-heading {
            font-size: 32px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin: 2px 0 8px;
        }
        .cert-sub {
            font-size: 13.5px;
            color: #475569;
            margin: 0 0 10px;
        }
        .cert-student {
            font-size: 30px;
            font-weight: 900;
            color: #14532d;
            border-bottom: 2px solid #ca8a04;
            display: inline-block;
            padding: 0 24px 5px;
            margin: 2px 0 6px;
        }
        .cert-doc {
            font-size: 12.5px;
            color: #334155;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .cert-course-lead {
            font-size: 13.5px;
            color: #334155;
            margin: 0 0 6px;
        }
        .cert-course-title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            max-width: 820px;
            margin: 0 auto 10px;
            line-height: 1.3;
        }
        .cert-details {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.55;
            max-width: 780px;
            margin: 0 auto;
        }

        .cert-footer {
            display: grid;
            grid-template-columns: 1fr 180px 1fr;
            gap: 18px;
            align-items: end;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }
        .cert-sig-box { text-align: center; }
        .cert-sig-img { height: 58px; width: auto; display: block; margin: 0 auto -6px; }
        .cert-sig-line { border-top: 1.5px solid #0f172a; padding-top: 5px; margin: 0 18px; }
        .cert-sig-name { font-size: 12.5px; font-weight: 800; color: #0f172a; display: block; }
        .cert-sig-role { font-size: 10.5px; color: #475569; display: block; }

        .cert-qr-box { text-align: center; }
        .cert-qr-box img { width: 88px; height: 88px; border: 1px solid #cbd5e1; padding: 3px; border-radius: 6px; background: #fff; }
        .cert-qr-code { font-family: Consolas, monospace; font-size: 9.5px; font-weight: 800; color: #14532d; margin-top: 3px; display: block; }
        .cert-qr-hint { font-size: 8.5px; color: #64748b; display: block; }

        @media print {
            body { background: #ffffff; padding: 0; }
            .cert-toolbar { display: none !important; }
            .cert-sheet { width: 100%; box-shadow: none; padding: 0; border-radius: 0; }
        }
    </style>
</head>
<body>
@php
    $issuedDate = $enrollment->certificate_issued_at ?: now();
    $monthsEs = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $dateHuman = $issuedDate->format('d') . ' de ' . $monthsEs[((int) $issuedDate->format('n')) - 1] . ' de ' . $issuedDate->format('Y');
    $courseTitle = optional($course)->title ?: 'Programa de Formación Inmobiliaria';
    $hours = optional($course)->duration_hours ?: 8;
    $modalityLbl = $course ? $course->modalityMeta()['label'] : 'Virtual / Presencial';
    $hoursLabel = optional($course)->certificate_hours_label ?: ($hours . ' horas académicas');
@endphp

<div class="cert-toolbar">
    <div><strong>Certificado Oficial · {{ $enrollment->certificate_code }}</strong> · {{ $enrollment->full_name }}</div>
    <div style="display:flex;gap:8px;">
        <button type="button" class="cert-btn-print" onclick="window.print()">Imprimir / Guardar como PDF</button>
        <a href="{{ route('frontoffice.cursos.verify_certificate', ['code' => $enrollment->certificate_code]) }}" target="_blank" class="cert-btn-back">Ver Verificación Web</a>
    </div>
</div>

<div class="cert-sheet">
    <div class="cert-border-outer">
        @if(!empty($logoDataUri))
            <div class="cert-watermark"><img src="{{ $logoDataUri }}" alt=""></div>
        @endif
        <div class="cert-border-inner">
            <div class="cert-top">
                <div>
                    @if(!empty($logoDataUri))
                        <img src="{{ $logoDataUri }}" alt="Consulta Mis Inmuebles S.A.S." class="cert-logo">
                    @else
                        <strong style="font-size:18px;color:#14532d;">CONSULTA MIS INMUEBLES S.A.S.</strong>
                    @endif
                </div>
                <div class="cert-org">
                    <strong>{{ $signature['company_name'] }}</strong>
                    {{ $signature['nit'] }} · Academia Inmobiliaria y Educación Continua<br>
                    Ibagué, Tolima · Colombia · www.consultamisinmuebles.com
                </div>
            </div>

            <div class="cert-body">
                <div class="cert-kicker">Educación Continua Inmobiliaria · Colombia</div>
                <h1 class="cert-heading">Certificado de Aprobación</h1>
                <p class="cert-sub"><strong>CONSULTA MIS INMUEBLES S.A.S.</strong> otorga el presente reconocimiento a:</p>

                <div class="cert-student">{{ mb_strtoupper($enrollment->full_name, 'UTF-8') }}</div>
                <div class="cert-doc">{{ $enrollment->document_type ?: 'C.C.' }} {{ $enrollment->document_number ?: 'Verificado en registro' }}</div>

                <p class="cert-course-lead">Por haber cursado y aprobado satisfactoriamente el programa académico:</p>
                <div class="cert-course-title">“{{ $courseTitle }}”</div>

                <div class="cert-details">
                    Con una intensidad de <strong>{{ $hoursLabel }}</strong> en modalidad <strong>{{ $modalityLbl }}</strong>@if($enrollment->grade) · Calificación: <strong>{{ number_format((float) $enrollment->grade, 1) }}/5.0</strong>@endif.<br>
                    Expedido en Ibagué, Tolima — Colombia, a los <strong>{{ $dateHuman }}</strong>.
                </div>
            </div>

            <div class="cert-footer">
                <div class="cert-sig-box">
                    @if(!empty($signature['signature_data_uri']))
                        <img src="{{ $signature['signature_data_uri'] }}" alt="Firma Gerente General" class="cert-sig-img">
                    @endif
                    <div class="cert-sig-line">
                        <span class="cert-sig-name">{{ $signature['signer_name'] }}</span>
                        <span class="cert-sig-role">{{ $signature['signer_title'] }} · {{ $signature['company_name'] }}</span>
                    </div>
                </div>

                <div class="cert-qr-box">
                    @if(!empty($qrDataUri))
                        <img src="{{ $qrDataUri }}" alt="QR Verificación Certificado">
                    @endif
                    <span class="cert-qr-code">{{ $enrollment->certificate_code }}</span>
                    <span class="cert-qr-hint">Escanea para verificar autenticidad</span>
                </div>

                <div class="cert-sig-box">
                    <div style="height:52px;display:flex;align-items:flex-end;justify-content:center;font-style:italic;color:#14532d;font-weight:700;font-size:13px;padding-bottom:6px;">
                        {{ optional($course)->instructor_name ?: 'Dirección Académica CMI' }}
                    </div>
                    <div class="cert-sig-line">
                        <span class="cert-sig-name">{{ optional($course)->instructor_name ?: 'Dirección Académica' }}</span>
                        <span class="cert-sig-role">Docente / Director del Programa · {{ optional($course)->code ?: 'Academia CMI' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
