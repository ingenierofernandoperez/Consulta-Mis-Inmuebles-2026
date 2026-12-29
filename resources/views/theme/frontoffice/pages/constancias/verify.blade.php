@extends('theme.frontoffice.layouts.template')

@section('title', 'Verificar Constancia / Paz y Salvo QR | ' . config('app.name'))
@section('meta_robots', 'noindex, nofollow')
@section('meta_description', 'Sistema oficial de verificación en línea de Constancias, Certificados y Paz y Salvos inmobiliarios emitidos por Consulta Mis Inmuebles S.A.S.')
@section('meta_keywords', 'verificar paz y salvo Consulta Mis Inmuebles, validar constancia arrendamiento QR, certificado buen arrendatario Colombia')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-servicios.jpg')
@section('meta_image_alt', 'Verificador Oficial de Constancias y Paz y Salvos — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <style>
        .cmi-vc-wrap { max-width: 880px; margin: 0 auto; }
        .cmi-vc-hero {
            background: linear-gradient(135deg, #071e12 0%, #14532d 55%, #1b5e20 100%);
            color: #ffffff; border-radius: 20px; padding: 32px 28px; text-align: center;
            margin-bottom: 24px; box-shadow: 0 18px 36px rgba(7, 30, 18, 0.22);
        }
        .cmi-vc-hero h1 { margin: 0 0 8px !important; font-size: clamp(22px, 3vw, 30px) !important; font-weight: 900 !important; color: #ffffff !important; }
        .cmi-vc-hero p { margin: 0 auto 20px !important; max-width: 620px; font-size: 14px !important; color: #dcfce7 !important; line-height: 1.55; }
        .cmi-vc-search { display: flex; gap: 10px; max-width: 560px; margin: 0 auto; }
        .cmi-vc-input {
            flex: 1 1 auto; height: 46px !important; padding: 0 16px !important; border-radius: 12px !important;
            border: 2px solid rgba(255, 255, 255, 0.35) !important; background: #ffffff !important;
            color: #0f172a !important; font-size: 14.5px !important; font-weight: 800 !important;
            text-transform: uppercase; letter-spacing: 0.04em;
        }
        .cmi-vc-btn {
            height: 46px; padding: 0 22px; border: none; border-radius: 12px; background: #f5c451;
            color: #1c1917 !important; font-size: 14px; font-weight: 900; cursor: pointer;
            white-space: nowrap; display: inline-flex; align-items: center; gap: 7px;
        }
        .cmi-vc-btn:hover { background: #fbbf24; }
        .cmi-vc-card { background: #ffffff; border: 2px solid #22c55e; border-radius: 20px; overflow: hidden; box-shadow: 0 16px 38px rgba(22, 163, 74, 0.14); }
        .cmi-vc-card.is-revoked { border-color: #dc2626; box-shadow: 0 14px 32px rgba(220, 38, 38, 0.14); }
        .cmi-vc-banner { background: linear-gradient(135deg, #ecfdf5, #dcfce7); padding: 22px 26px; display: flex; align-items: center; gap: 16px; border-bottom: 1px solid #bbf7d0; }
        .cmi-vc-card.is-revoked .cmi-vc-banner { background: linear-gradient(135deg, #fef2f2, #fee2e2); border-bottom-color: #fecaca; }
        .cmi-vc-ico { width: 56px; height: 56px; border-radius: 50%; background: #16a34a; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 25px; flex-shrink: 0; }
        .cmi-vc-card.is-revoked .cmi-vc-ico { background: #dc2626; }
        .cmi-vc-grid { padding: 24px 26px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .cmi-vc-box { padding: 13px 15px; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .cmi-vc-box.full { grid-column: 1 / -1; }
        .cmi-vc-box small { display: block; font-size: 10.6px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 4px; }
        .cmi-vc-box strong { display: block; font-size: 14.5px; font-weight: 800; color: #0f172a; line-height: 1.38; }
        @media (max-width: 640px) {
            .cmi-vc-search { flex-direction: column; }
            .cmi-vc-grid { grid-template-columns: 1fr; }
            .cmi-vc-banner { flex-direction: column; text-align: center; }
        }
    </style>
@endsection

@section('content')
@php
    $waDigits = preg_replace('/\D+/', '', (string) (optional($cmi)->movil ?: '3203052255'));
    if (strlen($waDigits) === 10) $waDigits = '57' . $waDigits;
@endphp

<div class="cmi-mod-page">
    <div class="cmi-mod-container">
        <div class="cmi-vc-wrap">
            <section class="cmi-vc-hero">
                <div style="font-size:12px;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;color:#fde047;margin-bottom:8px;">
                    <i class="fa fa-shield"></i> Sistema Oficial de Verificación Documental · Consulta Mis Inmuebles S.A.S.
                </div>
                <h1><i class="fa fa-qrcode"></i> Verificador de Constancias y Paz y Salvos</h1>
                <p>Comprueba al instante la autenticidad, vigencia y huella SHA-256 de cualquier Paz y Salvo, Certificado de Buen Arrendatario, Autorización de Mudanza o Constancia emitida por nuestra inmobiliaria.</p>
                <form method="GET" action="{{ route('frontoffice.constancia.verify') }}" class="cmi-vc-search">
                    <input type="text" name="codigo" value="{{ $searchCode }}" class="cmi-vc-input" placeholder="Ej: VER-CMI-2026-0001-XXXX" required>
                    <button type="submit" class="cmi-vc-btn">
                        <i class="fa fa-search"></i> Validar Ahora
                    </button>
                </form>
            </section>

            @if($searched && $certificate)
                @php
                    $isRevoked = ($certificate->status === 'anulado');
                    $isDraft = ($certificate->status === 'borrador');
                    $tMeta = $certificate->typeMeta();
                    $sub = $certificate->subjectArray();
                    $prop = $certificate->propertyArray();
                    $rawDoc = trim((string) ($sub['doc_number'] ?? ''));
                    $maskedDoc = $rawDoc !== ''
                        ? (($sub['doc_type'] ?? 'C.C.') . ' ' . (strlen($rawDoc) > 4 ? str_repeat('•', strlen($rawDoc) - 4) . substr($rawDoc, -4) : $rawDoc))
                        : 'Registrado';
                @endphp
                <section class="cmi-vc-card {{ $isRevoked ? 'is-revoked' : '' }}">
                    <div class="cmi-vc-banner">
                        <span class="cmi-vc-ico">
                            <i class="fa {{ $isRevoked ? 'fa-ban' : ($isDraft ? 'fa-clock-o' : 'fa-check') }}"></i>
                        </span>
                        <div>
                            <h2 style="margin:0 0 3px !important;font-size:19px !important;font-weight:900 !important;color:{{ $isRevoked ? '#991b1b' : '#14532d' }} !important;">
                                @if($isRevoked)
                                    DOCUMENTO ANULADO — SIN VALIDEZ
                                @elseif($isDraft)
                                    DOCUMENTO EN BORRADOR (PENDIENTE DE EMISIÓN)
                                @else
                                    CONSTANCIA AUTÉNTICA Y VERIFICADA
                                @endif
                            </h2>
                            <p style="margin:0 !important;font-size:13.3px !important;color:{{ $isRevoked ? '#b91c1c' : '#166534' }} !important;font-weight:600;">
                                Emitida y registrada oficialmente por {{ optional($certificate->agency)->name ?: 'Consulta Mis Inmuebles S.A.S.' }} (NIT {{ optional($certificate->agency)->nit ?: '901.575.056-8' }}).
                            </p>
                        </div>
                    </div>

                    <div class="cmi-vc-grid">
                        <div class="cmi-vc-box">
                            <small>Radicado / Código de Verificación</small>
                            <strong style="font-family:monospace;color:#15803d;">{{ $certificate->code }} · {{ $certificate->verification_code }}</strong>
                        </div>
                        <div class="cmi-vc-box">
                            <small>Fecha de Emisión / Vigencia</small>
                            <strong>
                                {{ $certificate->issued_date ? date('d/m/Y', strtotime($certificate->issued_date)) : '—' }}
                                @if($certificate->valid_until)
                                    · Vigente hasta {{ date('d/m/Y', strtotime($certificate->valid_until)) }}
                                @endif
                            </strong>
                        </div>
                        <div class="cmi-vc-box full">
                            <small>Tipo de Constancia y Régimen Propiedad Horizontal</small>
                            <strong>
                                {{ $certificate->title }}
                                <span style="display:inline-block;margin-left:6px;padding:2px 9px;border-radius:999px;font-size:11.5px;background:{{ $certificate->has_ph === 'Si' ? '#e0f2fe' : '#f1f5f9' }};color:{{ $certificate->has_ph === 'Si' ? '#0369a1' : '#334155' }};">
                                    {{ $certificate->has_ph === 'Si' ? 'CON Propiedad Horizontal (Ley 675/2001)' : 'SIN Propiedad Horizontal' }}
                                </span>
                            </strong>
                        </div>
                        <div class="cmi-vc-box">
                            <small>Titular / Beneficiario</small>
                            <strong>{{ $sub['name'] ?? 'Registrado' }}</strong>
                        </div>
                        <div class="cmi-vc-box">
                            <small>Documento (Protegido Ley 1581/2012)</small>
                            <strong>{{ $maskedDoc }}</strong>
                        </div>
                        @if(!empty($prop['city']) || !empty($prop['category']))
                            <div class="cmi-vc-box">
                                <small>Inmueble Referenciado</small>
                                <strong>{{ trim(($prop['category'] ?? 'Inmueble') . ' · ' . ($prop['city'] ?? 'Ibagué') . (!empty($prop['code']) ? ' (Cód. ' . $prop['code'] . ')' : '')) }}</strong>
                            </div>
                        @endif
                        <div class="cmi-vc-box">
                            <small>Firmante Autorizado</small>
                            <strong>{{ $certificate->signer_name ?: \App\Services\CorporateSignatureService::MANAGER_NAME }}</strong>
                        </div>
                        <div class="cmi-vc-box full" style="background:#f0fdf4;border-color:#bbf7d0;">
                            <small style="color:#166534;">Marco Legal y Huella Criptográfica SHA-256</small>
                            <strong style="font-size:12.5px;color:#14532d;">{{ $certificate->legal_basis ?: $tMeta['law'] }}</strong>
                            <div style="font-family:monospace;font-size:11.2px;color:#475569;margin-top:4px;word-break:break-all;">SHA-256: {{ $certificate->verification_hash }}</div>
                        </div>
                    </div>
                </section>
            @elseif($searched)
                <section style="background:#ffffff;border:2px solid #fca5a5;border-radius:18px;padding:30px 26px;text-align:center;">
                    <i class="fa fa-exclamation-triangle" style="font-size:42px;color:#dc2626;margin-bottom:10px;"></i>
                    <h2 style="margin:0 0 8px;font-size:19.5px;font-weight:900;color:#991b1b;">No encontramos una constancia registrada para "{{ $searchCode }}"</h2>
                    <p style="margin:0 auto 18px;max-width:540px;font-size:14px;color:#475569;line-height:1.55;">
                        Verifica que el código (formato <strong>VER-CMI-AAAA-XXXX-XXXX</strong> o radicado <strong>CONST-...</strong>) esté digitado exactamente como aparece en el pie del documento PDF.
                    </p>
                    <a href="https://wa.me/{{ $waDigits }}?text={{ rawurlencode('Hola Consulta Mis Inmuebles S.A.S., solicito confirmar la validez de la constancia código ' . $searchCode) }}"
                       target="_blank" rel="noopener noreferrer"
                       style="display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;background:#1b5e20;color:#ffffff;font-weight:800;font-size:13.4px;text-decoration:none;">
                        <i class="fa fa-whatsapp"></i> Confirmar por WhatsApp Oficial
                    </a>
                </section>
            @else
                <section style="background:#ffffff;border:1px solid #e2e8f0;border-radius:18px;padding:26px;text-align:center;">
                    <i class="fa fa-file-text-o" style="font-size:40px;color:#1b5e20;margin-bottom:10px;"></i>
                    <h2 style="margin:0 0 8px;font-size:18px;font-weight:900;color:#0f172a;">¿Cómo validar una constancia o paz y salvo?</h2>
                    <p style="margin:0 auto;max-width:560px;font-size:13.8px;color:#475569;line-height:1.6;">
                        Escanea el código QR impreso en la parte inferior derecha del documento PDF o ingresa el código de verificación (<strong>VER-CMI-...</strong>) o radicado (<strong>CONST-...</strong>) en el buscador superior.
                    </p>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
