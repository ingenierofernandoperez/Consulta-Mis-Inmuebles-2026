@extends('theme.frontoffice.layouts.template')

@section('title', 'Verificar Certificado Académico QR | ' . config('app.name'))
@section('meta_robots', 'noindex, nofollow')
@section('meta_description', 'Sistema oficial de verificación en línea de certificados académicos emitidos por Consulta Mis Inmuebles S.A.S. Valida autenticidad con el código único o QR.')
@section('meta_keywords', 'verificar certificado Consulta Mis Inmuebles, validar diploma inmobiliario QR, autenticidad certificado academico Colombia')
@section('meta_image', 'https://consultamisinmuebles.com/images/courses/academia-inmobiliaria-cmi.jpg')
@section('meta_image_alt', 'Verificador Oficial de Certificados — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-vc-wrap {
            max-width: 860px;
            margin: 0 auto;
        }
        .cmi-vc-hero {
            background: linear-gradient(135deg, #071e12 0%, #14532d 55%, #1b5e20 100%);
            color: #ffffff;
            border-radius: 20px;
            padding: 32px 30px;
            text-align: center;
            margin-bottom: 24px;
            box-shadow: 0 18px 36px rgba(7, 30, 18, 0.22);
        }
        .cmi-vc-hero h1 {
            margin: 0 0 8px !important;
            font-size: clamp(23px, 3vw, 31px) !important;
            font-weight: 900 !important;
            color: #ffffff !important;
        }
        .cmi-vc-hero p {
            margin: 0 auto 20px !important;
            max-width: 600px;
            font-size: 14.3px !important;
            color: #dcfce7 !important;
            line-height: 1.55;
        }
        .cmi-vc-search {
            display: flex;
            gap: 10px;
            max-width: 560px;
            margin: 0 auto;
        }
        .cmi-vc-input {
            flex: 1 1 auto;
            height: 46px;
            padding: 0 16px;
            border-radius: 12px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            background: #ffffff;
            color: #0f172a;
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .cmi-vc-input:focus {
            outline: none;
            border-color: #fde047;
        }
        .cmi-vc-btn {
            height: 46px;
            padding: 0 22px;
            border: none;
            border-radius: 12px;
            background: #f5c451;
            color: #1c1917 !important;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .cmi-vc-btn:hover { background: #fbbf24; }

        .cmi-vc-result-ok {
            background: #ffffff;
            border: 2px solid #22c55e;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 16px 38px rgba(22, 163, 74, 0.14);
        }
        .cmi-vc-ok-banner {
            background: linear-gradient(135deg, #ecfdf5, #dcfce7);
            padding: 22px 26px;
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid #bbf7d0;
        }
        .cmi-vc-ok-ico {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #16a34a;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(22, 163, 74, 0.30);
        }
        .cmi-vc-ok-banner h2 {
            margin: 0 0 3px !important;
            font-size: 19px !important;
            font-weight: 900 !important;
            color: #14532d !important;
        }
        .cmi-vc-ok-banner p {
            margin: 0 !important;
            font-size: 13.4px !important;
            color: #166534 !important;
            font-weight: 600;
        }
        .cmi-vc-details {
            padding: 24px 26px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .cmi-vc-field {
            padding: 13px 15px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .cmi-vc-field.is-full {
            grid-column: 1 / -1;
        }
        .cmi-vc-field small {
            display: block;
            font-size: 10.8px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .cmi-vc-field strong {
            display: block;
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.35;
        }

        .cmi-vc-result-err {
            background: #ffffff;
            border: 2px solid #fca5a5;
            border-radius: 18px;
            padding: 30px 26px;
            text-align: center;
        }
        .cmi-vc-info-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 26px;
            text-align: center;
        }
        @media (max-width: 640px) {
            .cmi-vc-search { flex-direction: column; }
            .cmi-vc-details { grid-template-columns: 1fr; }
            .cmi-vc-ok-banner { flex-direction: column; text-align: center; }
        }
    </style>
@endsection

@section('content')
@php
    $waDigits = preg_replace('/\D+/', '', (string) (optional($cmi)->movil ?: '3203052255'));
    if (strlen($waDigits) === 10) $waDigits = '57' . $waDigits;
    $maskedDoc = '';
    if ($enrollment && $enrollment->document_number) {
        $rawDoc = trim((string) $enrollment->document_number);
        $len = strlen($rawDoc);
        $maskedDoc = ($enrollment->document_type ?: 'C.C.') . ' ' . ($len > 4 ? str_repeat('•', $len - 4) . substr($rawDoc, -4) : $rawDoc);
    }
    $issuedLabel = 'Registrado';
    if ($enrollment && $enrollment->certificate_issued_at) {
        try {
            $issuedLabel = \Carbon\Carbon::parse($enrollment->certificate_issued_at)->format('d/m/Y');
        } catch (\Throwable $e) {
            $issuedLabel = (string) $enrollment->certificate_issued_at;
        }
    }
@endphp

<div class="cmi-mod-page">
    <div class="cmi-mod-container">
        <div class="cmi-vc-wrap">
            <section class="cmi-vc-hero">
                <div style="font-size:12px;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;color:#fde047;margin-bottom:8px;">
                    <i class="fa fa-shield"></i> Registro Público de Autenticidad Académica
                </div>
                <h1><i class="fa fa-qrcode"></i> Verificador Oficial de Certificados</h1>
                <p>Comprueba al instante la validez de cualquier certificado o diploma emitido por la Academia Inmobiliaria de Consulta Mis Inmuebles S.A.S.</p>
                <form method="GET" action="{{ route('frontoffice.cursos.verify_certificate') }}" class="cmi-vc-search">
                    <input type="text" name="codigo" value="{{ $searchCode }}" class="cmi-vc-input" placeholder="CERT-CMI-2026-0001-XXXX" required>
                    <button type="submit" class="cmi-vc-btn">
                        <i class="fa fa-search"></i> Verificar Ahora
                    </button>
                </form>
            </section>

            @if($searched && $enrollment)
                <section class="cmi-vc-result-ok">
                    <div class="cmi-vc-ok-banner">
                        <span class="cmi-vc-ok-ico"><i class="fa fa-check"></i></span>
                        <div>
                            <h2>CERTIFICADO AUTÉNTICO Y VERIFICADO</h2>
                            <p>Este documento se encuentra registrado oficialmente en la base académica de Consulta Mis Inmuebles S.A.S. (NIT 901575056-8).</p>
                        </div>
                    </div>

                    <div class="cmi-vc-details">
                        <div class="cmi-vc-field">
                            <small>Código de Certificado</small>
                            <strong style="color:#15803d;font-family:monospace;font-size:16px;">{{ $enrollment->certificate_code }}</strong>
                        </div>
                        <div class="cmi-vc-field">
                            <small>Fecha de Emisión</small>
                            <strong>{{ $issuedLabel }}</strong>
                        </div>
                        <div class="cmi-vc-field">
                            <small>Titular / Participante</small>
                            <strong>{{ $enrollment->full_name }}</strong>
                        </div>
                        <div class="cmi-vc-field">
                            <small>Documento de Identidad (Protegido Ley 1581)</small>
                            <strong>{{ $maskedDoc ?: 'Registrado' }}</strong>
                        </div>
                        <div class="cmi-vc-field is-full">
                            <small>Programa Académico Certificado</small>
                            <strong>
                                @if($enrollment->course)
                                    <a href="{{ route('frontoffice.cursos.show', $enrollment->course->slug) }}" style="color:#14532d;text-decoration:none;">
                                        {{ $enrollment->course->title }}
                                    </a>
                                @else
                                    Programa Academia Inmobiliaria CMI
                                @endif
                            </strong>
                        </div>
                        <div class="cmi-vc-field">
                            <small>Intensidad Horaria</small>
                            <strong>{{ optional($enrollment->course)->certificate_hours_label ?: ((int) optional($enrollment->course)->duration_hours . ' horas académicas') }}</strong>
                        </div>
                        <div class="cmi-vc-field">
                            <small>Estado Académico / Asistencia</small>
                            <strong>
                                {{ $enrollment->statusMeta()['label'] ?? 'Aprobado' }}
                                @if((int) $enrollment->attendance_pct > 0)
                                    · {{ (int) $enrollment->attendance_pct }}% de asistencia
                                @endif
                            </strong>
                        </div>
                        <div class="cmi-vc-field is-full" style="background:#f0fdf4;border-color:#bbf7d0;">
                            <small style="color:#166534;">Entidad Emisora y Firma Autorizada</small>
                            <strong style="color:#14532d;">Consulta Mis Inmuebles S.A.S. · NIT 901575056-8 · Fernando Andrés Pérez Alarcón (Gerente General)</strong>
                        </div>
                    </div>
                </section>
            @elseif($searched)
                <section class="cmi-vc-result-err">
                    <i class="fa fa-exclamation-triangle" style="font-size:42px;color:#dc2626;margin-bottom:10px;"></i>
                    <h2 style="margin:0 0 8px;font-size:20px;font-weight:900;color:#991b1b;">No encontramos un certificado válido para "{{ $searchCode }}"</h2>
                    <p style="margin:0 auto 18px;max-width:540px;font-size:14px;color:#475569;line-height:1.55;">
                        Verifica que el código esté escrito exactamente igual al que aparece en el diploma (incluyendo guiones). Si el curso finalizó recientemente, el certificado se activa cuando el área académica aprueba tu asistencia.
                    </p>
                    <a href="https://wa.me/{{ $waDigits }}?text={{ rawurlencode('Hola Consulta Mis Inmuebles S.A.S., solicito soporte para verificar el certificado código ' . $searchCode) }}"
                       target="_blank" rel="noopener noreferrer"
                       style="display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;background:#1b5e20;color:#ffffff;font-weight:800;font-size:13.4px;text-decoration:none;">
                        <i class="fa fa-whatsapp"></i> Consultar con Secretaría Académica
                    </a>
                </section>
            @else
                <section class="cmi-vc-info-card">
                    <i class="fa fa-certificate" style="font-size:42px;color:#1b5e20;margin-bottom:10px;"></i>
                    <h2 style="margin:0 0 8px;font-size:18.5px;font-weight:900;color:#0f172a;">¿Cómo validar un certificado?</h2>
                    <p style="margin:0 auto 18px;max-width:560px;font-size:13.8px;color:#475569;line-height:1.6;">
                        Escanea el código QR ubicado en la esquina inferior del certificado PDF o escribe el código alfanumérico (formato <strong>CERT-CMI-AAAA-XXXX-XXXX</strong>) en el buscador superior.
                    </p>
                    <a href="{{ route('frontoffice.cursos.index') }}" style="display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;background:#1b5e20;color:#ffffff;font-weight:800;font-size:13.4px;text-decoration:none;">
                        <i class="fa fa-graduation-cap"></i> Explorar Cursos y Capacitaciones
                    </a>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
