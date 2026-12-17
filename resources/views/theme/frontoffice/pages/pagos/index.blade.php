@extends('theme.frontoffice.layouts.template')

@section('title', 'Pagos de Cánones y Otros Conceptos en Línea | ' . config('app.name'))
@section('meta_description', 'Realiza y reporta el pago de tu canon de arrendamiento, administración u otros conceptos inmobiliarios de forma segura con Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <link href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v=2026" rel="stylesheet" />
    <style>
        .cmi-pay-step-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 20px;
        }
        .cmi-pay-step-title {
            font-size: 13.5px;
            font-weight: 800;
            color: #92400e;
            margin: 0 0 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cmi-pay-notice {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            margin-bottom: 24px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
            background: #ffffff;
        }
    </style>
@endsection

@section('content')
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Pagos</span>
                    </nav>
                    <h1>Pagos de Cánones y Otros Conceptos</h1>
                    <p class="cmi-mod-hero-sub">Valida tu documento de identidad como arrendatario o deudor y registra tu pago de forma rápida y segura.</p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <span class="cmi-hero-chip"><i class="fa fa-lock"></i> Conexión Segura TLS</span>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, necesito ayuda con un pago de canon o factura.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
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
                    {{-- AVISO: SECCIÓN EN CONSTRUCCIÓN (CONSERVADO) --}}
                    <div id="pagos-en-construccion" class="cmi-pay-notice">
                        <img src="{{ asset('assets/frontoffice/img/pagos-en-construccion.jpg') }}?v={{ @filemtime(public_path('assets/frontoffice/img/pagos-en-construccion.jpg')) }}"
                            alt="Sección en construcción - No se realizan pagos, estamos en pruebas"
                            title="Sección en construcción - No se realizan pagos, estamos en pruebas"
                            class="img-responsive"
                            style="display:block;width:100%;height:auto;">
                    </div>

                    {{-- FORMULARIO DE PAGO MODERNO Y BLINDADO --}}
                    <section class="cmi-surface" id="form">
                        <div class="cmi-surface-head">
                            <h2><i class="fa fa-credit-card"></i> Formulario de Registro de Pago</h2>
                            <span style="font-size:12px;font-weight:700;color:#1b5e20;background:#ecfdf5;padding:4px 10px;border-radius:999px;">
                                <i class="fa fa-shield"></i> Verificación de identidad
                            </span>
                        </div>

                        <form id="form-contact" action="{{ route('frontoffice.pagos.store') }}"
                            method="POST" enctype="multipart/form-data" class="cmi-form-modern clearfix">
                            @csrf
                            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'payment', 'withSlider' => true, 'sliderTokenId' => 'cmi_slider_token_pay'])

                            {{-- Paso 1: Validación de Documento --}}
                            <div class="cmi-pay-step-box">
                                <div class="cmi-pay-step-title">
                                    <i class="fa fa-id-card-o"></i> Paso 1: Valida tu documento para cargar tus datos
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group cmi-select-wrap" style="margin-bottom:0;">
                                            <label for="type_document">Tipo de Documento <em style="color:#dc2626;">*</em></label>
                                            <select id="type_document" name="type_document" class="form-control cmi-native-select" required>
                                                <option value="" disabled selected>Seleccionar...</option>
                                                <option value="CC">C.C.</option>
                                                <option value="CE">C.E.</option>
                                                <option value="NIT">NIT</option>
                                                <option value="Pasaporte">Pasaporte</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <label for="document_number">Número de Documento <em style="color:#dc2626;">*</em></label>
                                            <input type="text" class="form-control" id="document_number" name="document_number" placeholder="Ej: 1110456789" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <label class="hidden-xs">&nbsp;</label>
                                            <button type="button" id="btnValidate" class="cmi-btn-amber" style="height:43px;">
                                                <i class="fa fa-check-circle"></i> Validar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Paso 2: Datos del Pagador y Concepto --}}
                            <div class="cmi-form-divider">
                                <i class="fa fa-money"></i> Paso 2: Datos del Titular y Detalle del Pago
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nombre Completo <em style="color:#dc2626;">*</em></label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="off" required readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Número Celular <em style="color:#dc2626;">*</em></label>
                                        <input type="number" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="off" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Correo Electrónico <em style="color:#dc2626;">*</em></label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" autocomplete="off" required readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group cmi-select-wrap">
                                        <label for="concepto">Concepto de Pago <em style="color:#dc2626;">*</em></label>
                                        <select id="concepto" name="concepto" class="form-control cmi-native-select" required>
                                            <option value="" disabled selected>Seleccionar concepto</option>
                                            <option value="Cánones">Cánones</option>
                                            <option value="Facturas">Facturas</option>
                                            <option value="Corretajes">Corretajes</option>
                                            <option value="Asesorías">Asesorías</option>
                                            <option value="Foto Estudio">Foto Estudio</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="amount">Monto a Pagar (COP) <em style="color:#dc2626;">*</em></label>
                                        <input type="number" class="form-control" id="amount" name="amount" value="{{ old('amount') }}" placeholder="Ej: 1200000" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="message">Observaciones o Referencia del Pago <em style="color:#dc2626;">*</em></label>
                                <textarea class="form-control" id="message" rows="4" name="message" placeholder="Indica mes del canon, inmueble o referencia..." required>{{ old('message') }}</textarea>
                            </div>

                            <div class="form-group form-check">
                                <label class="form-check-label" for="accepted" style="font-weight:normal;cursor:pointer;">
                                    <input type="checkbox" class="form-check-input" id="accepted" name="accepted" required>
                                    <em style="color:#dc2626;">*</em>
                                    <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}"
                                        target="_blank" style="font-weight:700;color:#1b5e20;">
                                        Acepto políticas de protección de datos personales (Documento PDF)
                                    </a>
                                </label>
                            </div>

                            <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-top:16px;padding-top:16px;border-top:1px solid #f1f5f9;">
                                <input type="hidden" id="type_form_id" name="type_form_id" value="1" />
                                <input type="hidden" id="agency_id" name="agency_id" value="{{ optional($cmi)->id ?? 1 }}" />
                                <input type="hidden" id="ceo_id" name="ceo_id" value="1" />
                                <input type="hidden" id="address_ip" name="address_ip" value="{{ Request::ip() }}" />
                                <input type="hidden" id="subject" name="subject" value="Formulario De Pago" />

                                <div class="slidercaptcha card" id="captcha-container" style="max-width:320px;margin:0;">
                                    <div class="card-header" style="background-color:#f8fafc;padding:10px;font-weight:800;border:1px solid #e2e8f0;border-radius:10px 10px 0 0;text-align:center;color:#0f172a;">
                                        <span><i class="fa fa-puzzle-piece" style="color:#1b5e20;"></i> Desliza el rompecabezas</span>
                                    </div>
                                    <div class="card-body" style="padding:10px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 10px 10px;background:#ffffff;">
                                        <div id="captcha-slider" style="width:280px;margin:0 auto;"></div>
                                    </div>
                                </div>

                                <button type="submit" class="cmi-btn-emerald" id="submitButton" disabled style="padding:13px 28px;font-size:14.5px;">
                                    <i class="fa fa-check-circle"></i> Enviar Pago
                                </button>
                            </div>
                            <div id="form-status"></div>
                        </form>
                    </section>
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => false,
                    'waText' => 'Hola Consulta Mis Inmuebles, necesito soporte con el módulo de Pagos.',
                ])
            </div>
        </div>
    </section>
</div>
@endsection

@section('foot')
    <script src="{{ asset('assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js') }}?v={{ time() }}"></script>
    <script type="text/javascript">
        (function() {
            function restoreSelects() {
                if (!window.jQuery || !jQuery.fn.selectpicker) return;
                jQuery('.cmi-native-select').each(function() {
                    var $el = jQuery(this);
                    if ($el.data('selectpicker')) { try { $el.selectpicker('destroy'); } catch (e) {} }
                });
            }

            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(restoreSelects, 60);
                setTimeout(function() {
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
                            setSrc: function() {
                                return 'https://picsum.photos/280/150/?image=' + Math.round(Math.random() * 99);
                            },
                            onSuccess: function() {
                                var st = document.getElementById('cmi_slider_token_pay');
                                if (st) st.value = st.getAttribute('data-proof') || '';
                                document.getElementById('submitButton').removeAttribute('disabled');
                            },
                            onFail: function() {
                                var st = document.getElementById('cmi_slider_token_pay');
                                if (st) st.value = '';
                                document.getElementById('submitButton').setAttribute('disabled', 'disabled');
                            },
                            onRefresh: function() {
                                var st = document.getElementById('cmi_slider_token_pay');
                                if (st) st.value = '';
                                document.getElementById('submitButton').setAttribute('disabled', 'disabled');
                            }
                        });
                    } catch (e) {
                        console.error('Error al iniciar SliderCaptcha:', e);
                    }
                }, 400);
            });

            if (window.jQuery) {
                jQuery(window).on('load', restoreSelects);
                jQuery(document).ready(function($) {
                    $('#btnValidate').click(function(e) {
                        e.preventDefault();
                        var docNumber = $('#document_number').val();
                        if (!docNumber) {
                            alert('Por favor, ingresa el número de documento primero.');
                            return;
                        }
                        $('#btnValidate').attr('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Validando...');
                        $.ajax({
                            url: '{{ route("frontoffice.pagos.validate_user") }}',
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                document_number: docNumber
                            },
                            success: function(response) {
                                $('#btnValidate').attr('disabled', false).html('<i class="fa fa-check-circle"></i> Validar');
                                if (response.success) {
                                    $('#name').val(response.user.name);
                                    $('#email').val(response.user.email);
                                    $('#phone').val(response.user.phone);
                                    alert('Usuario encontrado. Sus datos han sido cargados.');
                                } else {
                                    alert(response.message);
                                    $('#name').val('');
                                    $('#email').val('');
                                    $('#phone').val('');
                                }
                            },
                            error: function() {
                                $('#btnValidate').attr('disabled', false).html('<i class="fa fa-check-circle"></i> Validar');
                                alert('Ocurrió un error al validar el usuario. Inténtalo de nuevo.');
                            }
                        });
                    });
                });
            }
        })();
    </script>
@endsection
