@extends('theme.frontoffice.layouts.template')

@section('title', 'Pagos en Línea — PSE, Wompi, ePayco, PayU, Nequi y Transferencia | ' . config('app.name'))
@section('meta_description', 'Paga tu canon de arrendamiento, avalúo certificado R.A.A., administración o servicios inmobiliarios en línea en Colombia con PSE, tarjetas, Wompi, ePayco, PayU, Nequi, Daviplata o transferencia bancaria.')
@section('meta_keywords', 'pagos en línea inmobiliaria, pagar arriendo PSE Ibagué, pagar avalúo Colombia, Wompi ePayco PayU Nequi Bancolombia, portal pagos Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-pagos.jpg')
@section('meta_image_alt', 'Pagos en Línea Seguros PSE, Tarjetas y Nequi — Consulta Mis Inmuebles S.A.S.')
@section('disable_adsense', '1')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <link href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v=2026" rel="stylesheet" />
    <style>
        .cmi-pay-trust-strip {
            display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
            background: linear-gradient(135deg, #f0fdf4, #eff6ff); border: 1px solid #bbf7d0;
            border-radius: 14px; padding: 14px 18px; margin-bottom: 20px;
        }
        .cmi-pay-methods-row { display: flex; flex-wrap: wrap; gap: 7px; align-items: center; }
        .cmi-pay-method-tag {
            display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px;
            border-radius: 999px; background: #ffffff; border: 1px solid #cbd5e1;
            font-size: 11.8px; font-weight: 800; color: #0f172a;
        }
        .cmi-pay-method-tag i { color: #1b5e20; }

        /* Consulta rápida de estado */
        .cmi-pay-lookup {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 16px 18px; margin-bottom: 22px; box-shadow: 0 4px 14px rgba(15,23,42,.04);
        }
        .cmi-pay-lookup-row { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
        .cmi-pay-lookup-row input { flex: 1; min-width: 220px; height: 42px; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 0 14px; font-size: 13.5px; }
        .cmi-pay-lookup-res { margin-top: 12px; display: none; }

        /* Pasos del formulario */
        .cmi-pay-step-card {
            background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 14px;
            padding: 18px 20px; margin-bottom: 20px;
        }
        .cmi-pay-step-head {
            display: flex; align-items: center; gap: 10px; margin-bottom: 14px;
            font-size: 14.5px; font-weight: 800; color: #0f172a;
        }
        .cmi-pay-step-num {
            width: 28px; height: 28px; border-radius: 9px;
            background: linear-gradient(135deg, #1b5e20, #6eb04f); color: #ffffff;
            display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 900; flex-shrink: 0;
        }
        .cmi-pay-receipts-box {
            display: none; margin-top: 14px; padding: 12px 14px; border-radius: 11px;
            background: #ecfdf5; border: 1px solid #86efac;
        }
        .cmi-pay-receipt-item {
            display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
            padding: 8px 10px; background: #fff; border: 1px solid #bbf7d0; border-radius: 9px; margin-top: 8px;
        }

        /* Selector visual de Pasarelas de Colombia */
        .cmi-gw-grid {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;
        }
        @media (max-width: 767px) { .cmi-gw-grid { grid-template-columns: 1fr; } }
        .cmi-gw-card {
            position: relative; display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 15px; border-radius: 14px; border: 2px solid #cbd5e1;
            background: #ffffff; cursor: pointer; margin: 0; transition: all 0.2s ease;
        }
        .cmi-gw-card:hover { border-color: #6eb04f; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(15,23,42,.06); }
        .cmi-gw-card.is-selected {
            border-color: #1b5e20; background: #f0fdf4;
            box-shadow: 0 10px 24px rgba(27,94,32,.14);
        }
        .cmi-gw-card input[type="radio"] {
            position: absolute; top: 14px; right: 14px; width: 18px; height: 18px; accent-color: #1b5e20; cursor: pointer;
        }
        .cmi-gw-ico {
            width: 44px; height: 44px; border-radius: 12px; color: #ffffff;
            display: inline-flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0;
        }
        .cmi-gw-body { flex: 1; min-width: 0; padding-right: 24px; }
        .cmi-gw-name { font-size: 14px; font-weight: 800; color: #0f172a; line-height: 1.25; }
        .cmi-gw-note { font-size: 11.8px; font-weight: 700; color: #166534; margin-top: 3px; }
        .cmi-gw-pills { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 7px; }
        .cmi-gw-pill {
            font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 999px;
            background: #f1f5f9; color: #334155;
        }
        .cmi-gw-test-tag {
            display: inline-block; margin-left: 5px; font-size: 10px; font-weight: 800;
            padding: 1px 6px; border-radius: 999px; background: #fef3c7; color: #92400e; vertical-align: middle;
        }

        /* Caja dinámica de cuenta bancaria / Nequi / Daviplata + comprobante */
        .cmi-manual-box {
            display: none; margin-top: 16px; padding: 18px; border-radius: 14px;
            background: linear-gradient(135deg, #071910, #113521); color: #ffffff;
            box-shadow: 0 12px 26px rgba(7,25,16,.2);
        }
        .cmi-manual-box.is-open { display: block; }
        .cmi-manual-acc-grid {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 12px 0;
        }
        @media (max-width: 640px) { .cmi-manual-acc-grid { grid-template-columns: 1fr; } }
        .cmi-manual-acc-item {
            background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
            border-radius: 10px; padding: 10px 12px;
        }
        .cmi-manual-acc-item small { display: block; font-size: 10.5px; color: #bbf7d0; font-weight: 700; text-transform: uppercase; }
        .cmi-manual-acc-item strong { font-size: 14px; color: #ffffff; word-break: break-word; }
        .cmi-manual-upload {
            margin-top: 14px; padding: 14px; border-radius: 12px;
            background: #ffffff; color: #0f172a;
        }
        .cmi-amount-preview {
            margin-top: 6px; font-size: 13px; font-weight: 800; color: #166534;
        }
    </style>
@endsection

@section('content')
@php
    $selectedGwId = old('payment_gateway_id', optional($gateways->first())->id);
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Pagos en Línea</span>
                    </nav>
                    <h1>Pagos en Línea y Recaudos — Colombia</h1>
                    <p class="cmi-mod-hero-sub">Paga tu canon de arrendamiento, administración, avalúo certificado R.A.A. o servicios inmobiliarios con pasarelas certificadas en Colombia, Nequi, Bre-B o transferencia bancaria.</p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <span class="cmi-hero-chip"><i class="fa fa-lock"></i> Transacción Encriptada TLS</span>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles S.A.S., necesito soporte para realizar un pago en línea.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> Soporte de Pagos
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    {{-- CINTA DE CONFIANZA MEDIOS COLOMBIA --}}
                    <div class="cmi-pay-trust-strip">
                        <div style="font-size:13px;font-weight:800;color:#14532d;">
                            <i class="fa fa-shield"></i> Medios disponibles en Colombia (COP):
                        </div>
                        <div class="cmi-pay-methods-row">
                            <span class="cmi-pay-method-tag"><i class="fa fa-university"></i> PSE</span>
                            <span class="cmi-pay-method-tag"><i class="fa fa-credit-card"></i> Visa / Mastercard</span>
                            <span class="cmi-pay-method-tag"><i class="fa fa-mobile"></i> Nequi / Bre-B</span>
                            <span class="cmi-pay-method-tag"><i class="fa fa-exchange"></i> Daviplata</span>
                            <span class="cmi-pay-method-tag"><i class="fa fa-check-circle"></i> Bancolombia</span>
                        </div>
                    </div>

                    {{-- CONSULTA RÁPIDA DE ESTADO DE PAGO --}}
                    <div class="cmi-pay-lookup">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                            <strong style="font-size:14px;color:#0f172a;"><i class="fa fa-search" style="color:#1b5e20;"></i> ¿Ya realizaste un pago? Consulta el estado o descarga tu comprobante</strong>
                            <span style="font-size:11.5px;color:#64748b;">Por referencia CMI-... o número de documento</span>
                        </div>
                        <div class="cmi-pay-lookup-row">
                            <input type="text" id="cmiLookupQuery" placeholder="Ej: CMI-20261219-XXXXXX o tu cédula...">
                            <button type="button" id="cmiLookupBtn" class="cmi-btn-emerald" style="padding:0 20px;height:42px;">
                                <i class="fa fa-search"></i> Consultar Pago
                            </button>
                        </div>
                        <div id="cmiLookupRes" class="cmi-pay-lookup-res"></div>
                    </div>

                    {{-- FORMULARIO PRINCIPAL DE PAGO --}}
                    <section class="cmi-surface" id="form">
                        <div class="cmi-surface-head">
                            <h2><i class="fa fa-credit-card"></i> Realizar o Reportar Pago</h2>
                            <span style="font-size:12px;font-weight:700;color:#1b5e20;background:#ecfdf5;padding:4px 10px;border-radius:999px;">
                                <i class="fa fa-check-circle"></i> Moneda: Pesos Colombianos (COP)
                            </span>
                        </div>

                        @if ($errors->any())
                            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:18px;">
                                <strong>Por favor revisa los siguientes campos:</strong>
                                <ul style="margin:6px 0 0 18px;">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="form-payment" action="{{ route('frontoffice.pagos.store') }}" method="POST" enctype="multipart/form-data" class="cmi-form-modern clearfix">
                            @csrf
                            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'payment', 'withSlider' => true, 'sliderTokenId' => 'cmi_slider_token_pay'])
                            <input type="hidden" name="cash_receipt_id" id="cash_receipt_id" value="{{ old('cash_receipt_id') }}">
                            <input type="hidden" name="property_id" id="property_id" value="{{ old('property_id') }}">

                            {{-- PASO 1: IDENTIFICACIÓN DEL PAGADOR --}}
                            <div class="cmi-pay-step-card">
                                <div class="cmi-pay-step-head">
                                    <span class="cmi-pay-step-num">1</span>
                                    <span>Identificación del Pagador <small style="font-weight:500;color:#64748b;">(Si ya eres cliente, valida tu documento para autocompletar)</small></span>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group cmi-select-wrap">
                                            <label for="type_document">Tipo de Documento <em style="color:#dc2626;">*</em></label>
                                            <select id="type_document" name="type_document" class="form-control cmi-native-select" required>
                                                <option value="CC" {{ old('type_document', 'CC') === 'CC' ? 'selected' : '' }}>Cédula de Ciudadanía (C.C.)</option>
                                                <option value="CE" {{ old('type_document') === 'CE' ? 'selected' : '' }}>Cédula de Extranjería (C.E.)</option>
                                                <option value="NIT" {{ old('type_document') === 'NIT' ? 'selected' : '' }}>NIT Empresarial</option>
                                                <option value="Pasaporte" {{ old('type_document') === 'Pasaporte' ? 'selected' : '' }}>Pasaporte</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="document_number">Número de Documento <em style="color:#dc2626;">*</em></label>
                                            <input type="text" class="form-control" id="document_number" name="document_number" value="{{ old('document_number') }}" placeholder="Ej: 1110456789" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="hidden-xs">&nbsp;</label>
                                            <button type="button" id="btnValidate" class="cmi-btn-amber" style="height:43px;width:100%;">
                                                <i class="fa fa-search"></i> Validar
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div id="cmiValidateFeedback" style="display:none;margin-bottom:12px;padding:9px 12px;border-radius:9px;font-size:12.5px;font-weight:700;"></div>
                                <div id="cmiPendingReceiptsBox" class="cmi-pay-receipts-box"></div>

                                <div class="row" style="margin-top:8px;">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name">Nombre Completo / Razón Social <em style="color:#dc2626;">*</em></label>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Nombre del pagador" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="phone">Celular / WhatsApp <em style="color:#dc2626;">*</em></label>
                                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Ej: 3203052255" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="email">Correo Electrónico <em style="color:#dc2626;">*</em></label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="tucorreo@ejemplo.com" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- PASO 2: CONCEPTO Y MONTO --}}
                            <div class="cmi-pay-step-card">
                                <div class="cmi-pay-step-head">
                                    <span class="cmi-pay-step-num">2</span>
                                    <span>Concepto y Valor a Pagar (COP)</span>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group cmi-select-wrap">
                                            <label for="concept">Concepto de Pago <em style="color:#dc2626;">*</em></label>
                                            <select id="concept" name="concept" class="form-control cmi-native-select" required>
                                                <option value="" disabled {{ old('concept') ? '' : 'selected' }}>Selecciona el concepto...</option>
                                                @foreach($concepts as $cLabel)
                                                    <option value="{{ $cLabel }}" {{ old('concept') === $cLabel ? 'selected' : '' }}>{{ $cLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="amount">Valor a Pagar en Pesos (COP) <em style="color:#dc2626;">*</em></label>
                                            <input type="number" class="form-control" id="amount" name="amount" min="1000" step="100" value="{{ old('amount') }}" placeholder="Ej: 1200000" required>
                                            <div id="cmiAmountPreview" class="cmi-amount-preview"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom:0;">
                                    <label for="message">Observaciones, Mes del Canon o Código del Inmueble</label>
                                    <textarea class="form-control" id="message" rows="2" name="message" placeholder="Ej: Pago canon mes de diciembre, Apto 402 Cód. 00096...">{{ old('message') }}</textarea>
                                </div>
                            </div>

                            {{-- PASO 3: SELECCIÓN DE PASARELA DE COLOMBIA --}}
                            <div class="cmi-pay-step-card">
                                <div class="cmi-pay-step-head">
                                    <span class="cmi-pay-step-num">3</span>
                                    <span>Selecciona tu Pasarela o Medio de Pago en Colombia</span>
                                </div>

                                @if($gateways->isEmpty())
                                    <div style="padding:14px;background:#fef3c7;border:1px solid #fde68a;border-radius:10px;color:#92400e;font-size:13px;">
                                        No hay pasarelas activas configuradas en este momento. Contáctanos por WhatsApp al <strong>+57 320 305 2255</strong> para recibir los datos de pago inmediatos.
                                    </div>
                                @else
                                    <div class="cmi-gw-grid" id="cmiGwGrid">
                                        @foreach($gateways as $gw)
                                            @php
                                                $meta = $gw->providerMeta();
                                                $isManual = $gw->isManualGateway();
                                                $isChecked = (string) $selectedGwId === (string) $gw->id;
                                            @endphp
                                            <label class="cmi-gw-card {{ $isChecked ? 'is-selected' : '' }}"
                                                data-gw-id="{{ $gw->id }}"
                                                data-gw-name="{{ $gw->name }}"
                                                data-gw-code="{{ $gw->resolvedCode() }}"
                                                data-gw-manual="{{ $isManual ? '1' : '0' }}"
                                                data-gw-bank="{{ $gw->bank_name ?: ($meta['name'] ?? '') }}"
                                                data-gw-acctype="{{ $gw->account_type ?: '' }}"
                                                data-gw-accnum="{{ $gw->account_id ?: '' }}"
                                                data-gw-holder="{{ $gw->account_holder ?: 'Consulta Mis Inmuebles S.A.S. — NIT 901.575.056-8' }}"
                                                data-gw-instructions="{{ $gw->instructions ?: ($meta['instructions'] ?? '') }}">
                                                <input type="radio" name="payment_gateway_id" value="{{ $gw->id }}" {{ $isChecked ? 'checked' : '' }} required>
                                                <span class="cmi-gw-ico" style="background:{{ $meta['color'] }};">
                                                    <i class="fa {{ $meta['icon'] ?? 'fa-credit-card' }}"></i>
                                                </span>
                                                <div class="cmi-gw-body">
                                                    <div class="cmi-gw-name">
                                                        {{ $gw->name }}
                                                        @if(!$isManual && $gw->test_mode === 'Si')
                                                            <span class="cmi-gw-test-tag">Sandbox</span>
                                                        @endif
                                                    </div>
                                                    <div class="cmi-gw-note">{{ $gw->commission_note ?: ($meta['commission_note'] ?? '') }}</div>
                                                    <div class="cmi-gw-pills">
                                                        @foreach(array_slice($gw->methodsList(), 0, 4) as $mPill)
                                                            <span class="cmi-gw-pill">{{ $mPill }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>

                                    {{-- TARJETA DINÁMICA PARA TRANSFERENCIA / NEQUI / DAVIPLATA --}}
                                    <div id="cmiManualDetailsBox" class="cmi-manual-box">
                                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                                            <strong style="font-size:15px;color:#fde68a;"><i class="fa fa-university"></i> Datos oficiales para tu transferencia (<span id="cmiManTitle"></span>)</strong>
                                            <span style="font-size:11.5px;background:rgba(134,239,172,.2);color:#dcfce7;padding:3px 10px;border-radius:999px;font-weight:700;">0% Comisión</span>
                                        </div>
                                        <p id="cmiManInstr" style="font-size:12.5px;color:#cbd5e1;margin:8px 0 0;"></p>
                                        <div class="cmi-manual-acc-grid">
                                            <div class="cmi-manual-acc-item">
                                                <small>Entidad / Plataforma</small>
                                                <strong id="cmiManBank">—</strong>
                                            </div>
                                            <div class="cmi-manual-acc-item">
                                                <small>Tipo de Cuenta / Llave</small>
                                                <strong id="cmiManType">—</strong>
                                            </div>
                                            <div class="cmi-manual-acc-item">
                                                <small>Número de Cuenta / Celular / Bre-B</small>
                                                <div style="display:flex;align-items:center;gap:8px;margin-top:2px;">
                                                    <strong id="cmiManAcc">—</strong>
                                                    <button type="button" id="cmiCopyAccBtn" style="border:1px solid rgba(255,255,255,.3);background:rgba(255,255,255,.12);color:#fff;border-radius:7px;padding:2px 8px;font-size:11px;font-weight:700;cursor:pointer;">Copiar</button>
                                                </div>
                                            </div>
                                            <div class="cmi-manual-acc-item">
                                                <small>Titular y NIT</small>
                                                <strong id="cmiManHolder">—</strong>
                                            </div>
                                        </div>

                                        <div class="cmi-manual-upload">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group" style="margin-bottom:8px;">
                                                        <label for="gateway_reference">Número de Comprobante / CUS / Aprobación</label>
                                                        <input type="text" class="form-control" id="gateway_reference" name="gateway_reference" value="{{ old('gateway_reference') }}" placeholder="Ej: 000489212 o CUS PSE">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group" style="margin-bottom:8px;">
                                                        <label for="receipt_file">Adjuntar Soporte (JPG, PNG o PDF — máx. 5MB)</label>
                                                        <input type="file" class="form-control" id="receipt_file" name="receipt_file" accept=".jpg,.jpeg,.png,.webp,.pdf,.dng,.DNG" style="padding:8px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- PROTECCIÓN DE DATOS LEY 1581 --}}
                            <div style="margin:14px 0;padding:12px 15px;border-radius:12px;background:#f8fafc;border:1.5px solid #cbd5e1;">
                                <label for="accepted" style="display:flex;align-items:flex-start;gap:10px;margin:0;cursor:pointer;font-size:12.8px;color:#334155;line-height:1.5;font-weight:500;">
                                    <input type="checkbox" id="accepted" name="accepted" value="Si" {{ old('accepted') ? 'checked' : '' }} required style="width:17px;height:17px;margin-top:2px;accent-color:#1b5e20;flex-shrink:0;">
                                    <span>
                                        <em style="color:#dc2626;font-style:normal;font-weight:800;">*</em>
                                        Autorizo de manera previa y expresa el tratamiento de mis datos personales para el procesamiento y soporte de este pago conforme a la
                                        <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" rel="noopener" style="font-weight:700;color:#1b5e20;text-decoration:underline;">Política de Protección de Datos (Ley 1581 de 2012)</a>
                                        y <a href="{{ url('politicas-de-privacidad') }}" target="_blank" rel="noopener" style="font-weight:700;color:#1b5e20;text-decoration:underline;">Políticas de Privacidad</a>.
                                    </span>
                                </label>
                            </div>

                            {{-- CAPTCHA + BOTÓN ENVIAR --}}
                            <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-top:16px;padding-top:16px;border-top:1px solid #f1f5f9;">
                                <div class="slidercaptcha card" id="captcha-container" style="max-width:320px;margin:0;">
                                    <div class="card-header" style="background-color:#f8fafc;padding:10px;font-weight:800;border:1px solid #e2e8f0;border-radius:10px 10px 0 0;text-align:center;color:#0f172a;">
                                        <span><i class="fa fa-puzzle-piece" style="color:#1b5e20;"></i> Desliza el rompecabezas para habilitar el pago</span>
                                    </div>
                                    <div class="card-body" style="padding:10px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 10px 10px;background:#ffffff;">
                                        <div id="captcha-slider" style="width:280px;margin:0 auto;"></div>
                                    </div>
                                </div>

                                <button type="submit" class="cmi-btn-emerald" id="submitButton" disabled style="padding:14px 30px;font-size:15px;">
                                    <i class="fa fa-lock"></i> <span id="submitBtnLabel">Continuar al Pago Seguro</span>
                                </button>
                            </div>
                        </form>
                    </section>
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => false,
                    'waText' => 'Hola Consulta Mis Inmuebles S.A.S., necesito orientación con el módulo de Pagos en Línea.',
                ])
            </div>
        </div>
    </section>
</div>
@endsection

@section('foot')
<script src="{{ asset('assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js') }}?v={{ time() }}"></script>
<script>
(function () {
    function restoreSelects() {
        if (!window.jQuery || !jQuery.fn.selectpicker) return;
        jQuery('.cmi-native-select').each(function () {
            var $el = jQuery(this);
            if ($el.data('selectpicker')) { try { $el.selectpicker('destroy'); } catch (e) {} }
        });
    }

    function formatCop(val) {
        var n = parseFloat(val);
        if (isNaN(n) || n <= 0) return '';
        return '$ ' + Math.round(n).toLocaleString('es-CO') + ' COP';
    }

    function syncSelectedGateway() {
        var checked = document.querySelector('#cmiGwGrid input[type="radio"]:checked');
        var cards = document.querySelectorAll('#cmiGwGrid .cmi-gw-card');
        cards.forEach(function (c) { c.classList.remove('is-selected'); });
        var manualBox = document.getElementById('cmiManualDetailsBox');
        var btnLbl = document.getElementById('submitBtnLabel');

        if (!checked) {
            if (manualBox) manualBox.classList.remove('is-open');
            return;
        }
        var card = checked.closest('.cmi-gw-card');
        if (!card) return;
        card.classList.add('is-selected');

        var isManual = card.getAttribute('data-gw-manual') === '1';
        var gwName = card.getAttribute('data-gw-name') || 'Pasarela';

        if (isManual && manualBox) {
            manualBox.classList.add('is-open');
            document.getElementById('cmiManTitle').textContent = gwName;
            document.getElementById('cmiManInstr').textContent = card.getAttribute('data-gw-instructions') || '';
            document.getElementById('cmiManBank').textContent = card.getAttribute('data-gw-bank') || gwName;
            document.getElementById('cmiManType').textContent = card.getAttribute('data-gw-acctype') || 'Cuenta Empresarial';
            document.getElementById('cmiManAcc').textContent = card.getAttribute('data-gw-accnum') || 'Consultar WhatsApp +57 320 305 2255';
            document.getElementById('cmiManHolder').textContent = card.getAttribute('data-gw-holder') || 'Consulta Mis Inmuebles S.A.S.';
            if (btnLbl) btnLbl.textContent = 'Registrar Pago y Comprobante';
        } else {
            if (manualBox) manualBox.classList.remove('is-open');
            if (btnLbl) btnLbl.textContent = 'Ir a Pagar con ' + gwName;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(restoreSelects, 60);

        // Formato de monto COP en vivo
        var amountInp = document.getElementById('amount');
        var amountPrev = document.getElementById('cmiAmountPreview');
        function updateAmountPreview() {
            if (amountInp && amountPrev) {
                amountPrev.textContent = formatCop(amountInp.value);
            }
        }
        if (amountInp) {
            amountInp.addEventListener('input', updateAmountPreview);
            updateAmountPreview();
        }

        // Selección de pasarela
        document.querySelectorAll('#cmiGwGrid input[type="radio"]').forEach(function (rad) {
            rad.addEventListener('change', syncSelectedGateway);
        });
        syncSelectedGateway();

        // Copiar número de cuenta / Nequi
        var copyBtn = document.getElementById('cmiCopyAccBtn');
        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                var txt = (document.getElementById('cmiManAcc').textContent || '').trim();
                if (!txt) return;
                if (navigator.clipboard) navigator.clipboard.writeText(txt);
                copyBtn.textContent = '¡Copiado!';
                setTimeout(function () { copyBtn.textContent = 'Copiar'; }, 1500);
            });
        }

        // SliderCaptcha
        setTimeout(function () {
            if (typeof sliderCaptcha === 'undefined') return;
            try {
                sliderCaptcha({
                    id: 'captcha-slider',
                    width: 280,
                    height: 150,
                    sliderL: 42,
                    sliderR: 9,
                    offset: 5,
                    loadingText: 'Cargando...',
                    failedText: 'Inténtalo de nuevo',
                    barText: 'Desliza el rompecabezas',
                    repeatIcon: 'fa fa-redo',
                    setSrc: function () {
                        return 'https://picsum.photos/280/150/?image=' + Math.round(Math.random() * 99);
                    },
                    onSuccess: function () {
                        var st = document.getElementById('cmi_slider_token_pay');
                        if (st) st.value = st.getAttribute('data-proof') || '';
                        document.getElementById('submitButton').removeAttribute('disabled');
                    },
                    onFail: function () {
                        var st = document.getElementById('cmi_slider_token_pay');
                        if (st) st.value = '';
                        document.getElementById('submitButton').setAttribute('disabled', 'disabled');
                    },
                    onRefresh: function () {
                        var st = document.getElementById('cmi_slider_token_pay');
                        if (st) st.value = '';
                        document.getElementById('submitButton').setAttribute('disabled', 'disabled');
                    }
                });
            } catch (e) { console.error(e); }
        }, 350);

        // Validar documento (AJAX)
        var btnVal = document.getElementById('btnValidate');
        var fb = document.getElementById('cmiValidateFeedback');
        var recBox = document.getElementById('cmiPendingReceiptsBox');
        if (btnVal) {
            btnVal.addEventListener('click', function () {
                var docNum = (document.getElementById('document_number').value || '').trim();
                if (!docNum) {
                    fb.style.display = 'block';
                    fb.style.background = '#fef2f2'; fb.style.color = '#991b1b';
                    fb.textContent = 'Por favor ingresa tu número de documento primero.';
                    return;
                }
                btnVal.disabled = true;
                btnVal.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Buscando...';
                var fd = new FormData();
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('document_number', docNum);

                fetch('{{ route("frontoffice.pagos.validate_user") }}', {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    fb.style.display = 'block';
                    if (res.success && res.user) {
                        if (res.user.name) document.getElementById('name').value = res.user.name;
                        if (res.user.email) document.getElementById('email').value = res.user.email;
                        if (res.user.phone) document.getElementById('phone').value = res.user.phone;
                        fb.style.background = '#dcfce7'; fb.style.color = '#14532d';
                        fb.innerHTML = '<i class="fa fa-check-circle"></i> ' + (res.message || ('¡Datos cargados! Perfil: ' + (res.user.roles || 'Cliente')));

                        if (Array.isArray(res.receipts) && res.receipts.length) {
                            var html = '<strong style="font-size:12.5px;color:#14532d;"><i class="fa fa-file-text-o"></i> Recibos de Caja con saldo pendiente:</strong>';
                            res.receipts.forEach(function (rc) {
                                html += '<div class="cmi-pay-receipt-item">'
                                    + '<div><strong style="font-size:13px;color:#0f172a;">Recibo #' + rc.id + ' — ' + rc.concept + '</strong><div style="font-size:12px;color:#166534;font-weight:700;">Saldo: ' + rc.balance_formatted + '</div></div>'
                                    + '<button type="button" class="cmi-btn-emerald cmiUseReceipt" data-rid="' + rc.id + '" data-bal="' + rc.balance + '" data-concept="' + rc.concept.replace(/"/g, '&quot;') + '" style="padding:6px 12px;font-size:12px;">Cargar saldo</button>'
                                    + '</div>';
                            });
                            recBox.innerHTML = html;
                            recBox.style.display = 'block';
                            recBox.querySelectorAll('.cmiUseReceipt').forEach(function (b) {
                                b.addEventListener('click', function () {
                                    document.getElementById('cash_receipt_id').value = b.getAttribute('data-rid');
                                    document.getElementById('amount').value = b.getAttribute('data-bal');
                                    document.getElementById('concept').value = 'Factura / Recibo de Caja';
                                    document.getElementById('message').value = 'Pago saldo Recibo #' + b.getAttribute('data-rid') + ' (' + b.getAttribute('data-concept') + ')';
                                    updateAmountPreview();
                                });
                            });
                        } else {
                            recBox.style.display = 'none';
                        }
                    } else {
                        fb.style.background = '#fffbeb'; fb.style.color = '#92400e';
                        fb.innerHTML = '<i class="fa fa-info-circle"></i> ' + (res.message || 'Puedes diligenciar tus datos manualmente abajo.');
                        recBox.style.display = 'none';
                    }
                })
                .catch(function () {
                    fb.style.display = 'block';
                    fb.style.background = '#fef2f2'; fb.style.color = '#991b1b';
                    fb.textContent = 'No se pudo consultar en este momento. Puedes ingresar tus datos manualmente.';
                })
                .finally(function () {
                    btnVal.disabled = false;
                    btnVal.innerHTML = '<i class="fa fa-search"></i> Validar';
                });
            });
        }

        // Consulta rápida de estado de pagos
        var lookupBtn = document.getElementById('cmiLookupBtn');
        var lookupInp = document.getElementById('cmiLookupQuery');
        var lookupRes = document.getElementById('cmiLookupRes');
        if (lookupBtn && lookupInp) {
            lookupBtn.addEventListener('click', function () {
                var q = (lookupInp.value || '').trim();
                if (q.length < 3) return;
                lookupBtn.disabled = true;
                var fd = new FormData();
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('query', q);

                fetch('{{ route("frontoffice.pagos.lookup") }}', {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    lookupRes.style.display = 'block';
                    if (res.success && Array.isArray(res.payments) && res.payments.length) {
                        var h = '';
                        res.payments.forEach(function (p) {
                            h += '<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:10px 12px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;margin-top:8px;">'
                                + '<div><strong style="font-family:monospace;color:#0f172a;">' + p.reference + '</strong> · <span style="font-weight:700;color:#14532d;">' + p.amount + '</span><div style="font-size:12px;color:#64748b;">' + p.concept + ' · ' + p.gateway + ' · ' + p.date + '</div></div>'
                                + '<div style="display:flex;align-items:center;gap:8px;"><span style="background:' + p.badge_bg + ';color:' + p.badge_color + ';padding:4px 10px;border-radius:999px;font-size:11.5px;font-weight:800;">' + p.status_label + '</span>'
                                + (p.url ? '<a href="' + p.url + '" class="cmi-btn-emerald" style="padding:5px 12px;font-size:12px;">Ver comprobante</a>' : '')
                                + '</div></div>';
                        });
                        lookupRes.innerHTML = h;
                    } else {
                        lookupRes.innerHTML = '<div style="padding:10px 12px;border-radius:9px;background:#fffbeb;color:#92400e;font-size:12.5px;font-weight:700;">' + (res.message || 'Sin resultados para esa búsqueda.') + '</div>';
                    }
                })
                .finally(function () { lookupBtn.disabled = false; });
            });
        }
    });
})();
</script>
@endsection
