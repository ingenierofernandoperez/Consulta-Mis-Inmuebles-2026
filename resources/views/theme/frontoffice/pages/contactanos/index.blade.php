@extends('theme.frontoffice.layouts.template')

@section('title', 'Contáctanos - Asesoría Inmobiliaria y Avalúos en Ibagué | ' . config('app.name'))
@section('meta_description', 'Comunícate con Consulta Mis Inmuebles S.A.S. en Ibagué (Edificio El Escorial Of. T6, La Pola). Solicita asesoría para arrendar, vender, comprar o avaluar tu inmueble por WhatsApp +57 320 305 2255.')
@section('meta_keywords', 'contacto inmobiliaria Ibagué, teléfono Consulta Mis Inmuebles, WhatsApp inmobiliaria Tolima, cotizar avalúo Ibagué, consignar inmueble en arriendo o venta, agendar cita inmobiliaria')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-contactanos.jpg')
@section('meta_image_alt', 'Contáctanos — Consulta Mis Inmuebles S.A.S. Ibagué')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <link href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v=2026" rel="stylesheet" />
    <style>
        .cmi-contact-top {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 22px;
            margin-bottom: 24px;
        }
        @media (max-width: 900px) { .cmi-contact-top { grid-template-columns: 1fr; } }

        .cmi-ch-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 14px 0 18px;
        }
        .cmi-ch-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: #1e293b;
        }
        .cmi-ch-item i {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #ecfdf5;
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cmi-ch-item a {
            color: #1b5e20 !important;
            font-weight: 700;
            text-decoration: none;
        }
        .cmi-social-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .cmi-social-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #1e293b !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            text-decoration: none !important;
            transition: all 0.16s ease;
        }
        .cmi-social-btn:hover {
            background: #1b5e20;
            border-color: #1b5e20;
            color: #ffffff !important;
            transform: translateY(-2px);
        }
    </style>
@endsection

@section('content')
@php
    $cmiPhone = optional($cmi)->movil ?: '3203052255';
    $cmiEmail = optional($cmi)->email ?: 'info@consultamisinmuebles.com';
    $cmiLocation = implode(', ', array_filter([
        optional(optional($cmi)->city)->city_name,
        optional(optional($cmi)->state)->state_name,
        optional(optional($cmi)->country)->country_name,
    ]));
@endphp

<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Contáctanos</span>
                    </nav>
                    <h1>Contáctanos</h1>
                    <p class="cmi-mod-hero-sub">Escríbenos, agenda una visita a nuestra oficina o solicita asesoría en arriendos, ventas y avalúos certificados.</p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="tel:57{{ $cmiPhone }}" class="cmi-hero-chip"><i class="fa fa-phone"></i> +57 {{ $cmiPhone }}</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, deseo contactarlos.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                        <i class="fa fa-whatsapp"></i> WhatsApp Directo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    {{-- Canales Directos + Mapa --}}
                    <div class="cmi-contact-top">
                        <div class="cmi-surface" style="margin-bottom:0;">
                            <div class="cmi-surface-head">
                                <h3><i class="fa fa-building-o"></i> Oficina y Canales</h3>
                            </div>
                            <strong style="display:block;font-size:15px;color:#0f172a;">{{ optional($cmi)->name ?: 'Consulta Mis Inmuebles S.A.S.' }}</strong>
                            @if(!empty(optional($cmi)->nit))
                                <div style="font-size:12.5px;color:#64748b;font-weight:700;margin-top:2px;">NIT: {{ $cmi->nit }}</div>
                            @endif

                            <div class="cmi-ch-list">
                                <div class="cmi-ch-item">
                                    <i class="fa fa-map-marker"></i>
                                    <span>{{ optional($cmi)->address }}<br><small style="color:#64748b;">{{ $cmiLocation }}</small></span>
                                </div>
                                <div class="cmi-ch-item">
                                    <i class="fa fa-phone"></i>
                                    <a href="tel:57{{ $cmiPhone }}">+57 {{ $cmiPhone }}</a>
                                </div>
                                <div class="cmi-ch-item">
                                    <i class="fa fa-whatsapp"></i>
                                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles') }}" target="_blank" rel="noopener noreferrer">WhatsApp +57 320 305 2255</a>
                                </div>
                                <div class="cmi-ch-item">
                                    <i class="fa fa-envelope-o"></i>
                                    <a href="mailto:{{ $cmiEmail }}">{{ $cmiEmail }}</a>
                                </div>
                                <div class="cmi-ch-item">
                                    <i class="fa fa-paper-plane-o"></i>
                                    <a href="https://t.me/57{{ $cmiPhone }}" target="_blank" rel="noopener noreferrer">Telegram +57 {{ $cmiPhone }}</a>
                                </div>
                            </div>

                            <div style="margin:14px 0 16px;padding:12px 13px;border-radius:11px;background:linear-gradient(135deg,#faf5ff,#fefce8);border:1px solid #d8b4fe;">
                                <div style="font-size:11.5px;font-weight:800;color:#581c87;text-transform:uppercase;margin-bottom:6px;">
                                    <i class="fa fa-certificate"></i> Avalúos Certificados R.A.A.
                                </div>
                                <div style="font-size:12.5px;line-height:1.65;color:#1e293b;">
                                    <div><i class="fa fa-whatsapp" style="color:#16a34a;"></i> <a href="{{ \App\Support\AppraisalContact::whatsappUrl() }}" target="_blank" rel="noopener noreferrer" style="color:#15803d !important;font-weight:800;text-decoration:none;">+57 310 867 7862</a></div>
                                    <div><i class="fa fa-envelope-o" style="color:#7e22ce;"></i> <a href="mailto:{{ \App\Support\AppraisalContact::EMAIL }}" style="color:#581c87 !important;font-weight:700;text-decoration:none;word-break:break-all;">avaluadorfernandoperez@gmail.com</a></div>
                                    <div><i class="fa fa-globe" style="color:#1d4ed8;"></i> <a href="{{ \App\Support\AppraisalContact::WEBSITE_URL }}" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8 !important;font-weight:800;text-decoration:none;">www.avaluadorfernandoperez.com</a></div>
                                </div>
                            </div>

                            <div style="font-size:12px;font-weight:800;color:#64748b;text-transform:uppercase;margin-bottom:8px;">Redes Sociales</div>
                            <div class="cmi-social-row">
                                <a href="https://facebook.com/consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-social-btn" title="Facebook"><i class="fa fa-facebook"></i></a>
                                <a href="https://instagram.com/consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-social-btn" title="Instagram"><i class="fa fa-instagram"></i></a>
                                <a href="https://youtube.com/@consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-social-btn" title="YouTube"><i class="fa fa-youtube-play"></i></a>
                                <a href="https://www.linkedin.com/in/consulta-mis-inmuebles-s-a-s-64a896201" target="_blank" rel="noopener noreferrer" class="cmi-social-btn" title="LinkedIn"><i class="fa fa-linkedin"></i></a>
                                <a href="https://twitter.com/InmueblesCMI" target="_blank" rel="noopener noreferrer" class="cmi-social-btn" title="X / Twitter"><i class="fa fa-twitter"></i></a>
                                <a href="https://co.pinterest.com/consultamisinmuebles" target="_blank" rel="noopener noreferrer" class="cmi-social-btn" title="Pinterest"><i class="fa fa-pinterest"></i></a>
                            </div>
                        </div>

                        <div class="cmi-surface" style="margin-bottom:0;">
                            <div class="cmi-surface-head">
                                <h3><i class="fa fa-map-o"></i> Nosotros Estamos Aquí</h3>
                            </div>
                            <div class="cmi-map-embed">
                                {!! optional($cmi)->map_code !!}
                            </div>
                        </div>
                    </div>

                    {{-- Formulario Contáctanos Blindado --}}
                    <section class="cmi-surface" id="form">
                        <div class="cmi-surface-head">
                            <h2><i class="fa fa-envelope-o"></i> Envíanos un Mensaje</h2>
                            <span style="font-size:12px;font-weight:700;color:#1b5e20;background:#ecfdf5;padding:4px 10px;border-radius:999px;">
                                <i class="fa fa-shield"></i> Formulario protegido contra spam
                            </span>
                        </div>

                        <form id="form-contact" action="{{ route('frontoffice.contactanos.store_contact', $contact ?? null) }}"
                            method="POST" enctype="multipart/form-data" class="cmi-form-modern clearfix">
                            @csrf
                            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'contact', 'withSlider' => true, 'sliderTokenId' => 'cmi_slider_token'])

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nombre Completo <em style="color:#dc2626;">*</em></label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name') }}" placeholder="Ej: María Fernanda Gómez" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Número Celular / WhatsApp <em style="color:#dc2626;">*</em></label>
                                        <input type="number" class="form-control" id="phone" name="phone"
                                            value="{{ old('phone') }}" placeholder="Ej: 3101234567" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Correo Electrónico <em style="color:#dc2626;">*</em></label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ old('email') }}" placeholder="correo@ejemplo.com" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group cmi-select-wrap">
                                        <label for="service_id">Seleccionar Servicio <em style="color:#dc2626;">*</em></label>
                                        <select id="service_id" name="service_id" class="form-control cmi-native-select" required>
                                            <option value="" disabled selected>Seleccionar asunto / servicio</option>
                                            @foreach ($services ?? [] as $service)
                                                <option value="{{ $service->id }}"
                                                    data-appraisal="{{ \App\Support\AppraisalContact::isAppraisalService($service) ? '1' : '0' }}"
                                                    {{ (string) old('service_id') === (string) $service->id ? 'selected' : '' }}>
                                                    {{ $service->id . ' - ' . $service->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div id="cmiContactAppraisalBanner" style="display:none;margin:0 0 14px;padding:12px 15px;border-radius:11px;background:linear-gradient(135deg,#faf5ff,#fefce8);border:1px solid #d8b4fe;color:#4c1d95;font-size:13px;line-height:1.55;">
                                <strong><i class="fa fa-certificate"></i> Servicio de Avalúos Certificados R.A.A. — Atención Directa con el Avaluador Fernando Pérez:</strong><br>
                                WhatsApp: <a href="{{ \App\Support\AppraisalContact::whatsappUrl('Hola Avaluador Fernando Pérez, solicito cotización de un Avalúo Certificado desde Contáctanos.') }}" target="_blank" rel="noopener noreferrer" style="color:#15803d;font-weight:800;">+57 310 867 7862</a> ·
                                Correo: <a href="mailto:avaluadorfernandoperez@gmail.com" style="color:#581c87;font-weight:800;">avaluadorfernandoperez@gmail.com</a> ·
                                Web: <a href="https://www.avaluadorfernandoperez.com" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;font-weight:800;">www.avaluadorfernandoperez.com</a>
                            </div>

                            @include('theme.frontoffice.layouts.includes.appointment-scheduler-fields', [
                                'formId' => 'form-contact',
                                'submitBtnId' => 'submitButton',
                                'serviceSelectId' => 'service_id',
                                'defaultLocation' => 'oficina',
                                'sectionTitle' => 'Agendar Cita (Oficina, Inmueble / Otro Lugar o Virtual)',
                                'sectionSubtitle' => 'Opcional — validamos en vivo que no se cruce con otra visita o cita y guardamos en Google Calendar.',
                            ])

                            <div class="form-group">
                                <label for="message">Tu Mensaje <em style="color:#dc2626;">*</em></label>
                                <textarea class="form-control" id="message" rows="5" name="message" placeholder="Cuéntanos cómo podemos ayudarte..." required>{{ old('message') }}</textarea>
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
                                <input type="hidden" id="subject" name="subject" value="Formulario De Contáctenos" />

                                <div class="slidercaptcha card" id="captcha-container" style="max-width:320px;margin:0;">
                                    <div class="card-header" style="background-color:#f8fafc;padding:10px;font-weight:800;border:1px solid #e2e8f0;border-radius:10px 10px 0 0;text-align:center;color:#0f172a;">
                                        <span><i class="fa fa-puzzle-piece" style="color:#1b5e20;"></i> Desliza el rompecabezas</span>
                                    </div>
                                    <div class="card-body" style="padding:10px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 10px 10px;background:#ffffff;">
                                        <div id="captcha-slider" style="width:280px;margin:0 auto;"></div>
                                    </div>
                                </div>

                                <button type="submit" class="cmi-btn-emerald" id="submitButton" disabled style="padding:13px 28px;font-size:14.5px;">
                                    <i class="fa fa-paper-plane"></i> Enviar Mensaje
                                </button>
                            </div>
                            <div id="form-status"></div>
                        </form>
                    </section>
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => false,
                    'waText' => 'Hola Consulta Mis Inmuebles, estoy en la página de Contáctanos y necesito ayuda.',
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
                var svcSel = document.getElementById('service_id');
                var appBan = document.getElementById('cmiContactAppraisalBanner');
                function toggleAppraisalBanner() {
                    if (!svcSel || !appBan) return;
                    var opt = svcSel.options[svcSel.selectedIndex];
                    var isApp = !!(opt && opt.getAttribute('data-appraisal') === '1');
                    appBan.style.display = isApp ? 'block' : 'none';
                }
                if (svcSel) {
                    svcSel.addEventListener('change', toggleAppraisalBanner);
                    toggleAppraisalBanner();
                }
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
                                var st = document.getElementById('cmi_slider_token');
                                if (st) st.value = st.getAttribute('data-proof') || '';
                                document.getElementById('submitButton').removeAttribute('disabled');
                            },
                            onFail: function() {
                                var st = document.getElementById('cmi_slider_token');
                                if (st) st.value = '';
                                document.getElementById('submitButton').setAttribute('disabled', 'disabled');
                            },
                            onRefresh: function() {
                                var st = document.getElementById('cmi_slider_token');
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
                jQuery("#phone").on('keydown', function(event) {
                    if (event.keyCode == 46 || event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 27 || event.keyCode == 13 ||
                        (event.keyCode == 65 && event.ctrlKey === true) ||
                        (event.keyCode == 67 && event.ctrlKey === true) ||
                        (event.keyCode == 88 && event.ctrlKey === true) ||
                        (event.keyCode >= 35 && event.keyCode <= 39)) {
                        return;
                    }
                    if (event.shiftKey || (event.keyCode < 48 || event.keyCode > 57) && (event.keyCode < 96 || event.keyCode > 105)) {
                        event.preventDefault();
                    }
                });
            }
        })();
    </script>
@endsection
