@extends('theme.frontoffice.layouts.template')

@section('title', 'Atención al Cliente y Sistema PQRSF | ' . config('app.name'))
@section('meta_description', 'Radica peticiones, quejas, reclamos, sugerencias o felicitaciones (PQRSF) ante Consulta Mis Inmuebles S.A.S. Atención rápida, trazable y transparente en Ibagué y el Tolima.')
@section('meta_keywords', 'PQRSF inmobiliaria Ibagué, atención al cliente Consulta Mis Inmuebles, radicar petición queja reclamo inmobiliaria, servicio al cliente Tolima')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-pqrsf.jpg')
@section('meta_image_alt', 'Atención al Cliente y Sistema PQRSF — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
    <link href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v=2026" rel="stylesheet" />
    <style>
        .cmi-pqrsf-types {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 22px;
        }
        @media (max-width: 900px) { .cmi-pqrsf-types { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .cmi-pqrsf-types { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .cmi-pqrsf-type-card {
            border: 2px solid #e2e8f0;
            border-radius: 13px;
            padding: 13px 10px;
            background: #f8fafc;
            cursor: pointer;
            text-align: center;
            transition: all 0.18s ease;
            user-select: none;
        }
        .cmi-pqrsf-type-card:hover {
            border-color: #6eb04f;
            background: #f0fdf4;
            transform: translateY(-2px);
        }
        .cmi-pqrsf-type-card.is-selected {
            border-color: #1b5e20;
            background: linear-gradient(145deg, #ecfdf5, #dcfce7);
            box-shadow: 0 8px 20px rgba(27, 94, 32, 0.14);
        }
        .cmi-pqrsf-type-ico {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #ffffff;
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 7px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.08);
        }
        .cmi-pqrsf-type-card.is-selected .cmi-pqrsf-type-ico {
            background: #1b5e20;
            color: #ffffff;
        }
        .cmi-pqrsf-type-card strong { display: block; font-size: 13px; font-weight: 800; color: #0f172a; }
        .cmi-pqrsf-type-card small { display: block; font-size: 11px; color: #64748b; margin-top: 3px; line-height: 1.3; }

        .cmi-pqrsf-sla-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }
        @media (max-width: 720px) { .cmi-pqrsf-sla-strip { grid-template-columns: 1fr; } }
        .cmi-pqrsf-sla {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 13px 15px;
            display: flex;
            align-items: center;
            gap: 11px;
        }
        .cmi-pqrsf-sla i {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #ecfdf5;
            color: #1b5e20;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }
        .cmi-pqrsf-sla strong { display: block; font-size: 13px; color: #0f172a; }
        .cmi-pqrsf-sla span { display: block; font-size: 11.5px; color: #64748b; }

        .cmi-captcha-shell {
            max-width: 340px;
            margin: 18px auto 14px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        }
        .cmi-captcha-head {
            background: linear-gradient(135deg, #0f2d1d, #1b5e20);
            color: #ffffff;
            padding: 10px 14px;
            font-size: 12.5px;
            font-weight: 800;
            text-align: center;
        }
        .cmi-captcha-body { padding: 14px 12px 12px; }
        #captcha-slider { touch-action: none; height: 195px !important; width: 280px; margin: 0 auto; }
        #captcha-slider canvas {
            position: absolute !important; top: 0 !important; left: 0; margin: 0 !important;
            padding: 0 !important; border: none !important; max-width: none !important; box-shadow: none !important;
        }
        #captcha-slider canvas.block { background: transparent !important; }
        #captcha-slider .sliderContainer { position: absolute !important; top: 150px !important; left: 0 !important; width: 100% !important; }

        #form-pqrsf-submit:disabled { opacity: 0.52; cursor: not-allowed; filter: grayscale(0.2); }
    </style>
@endsection

@section('content')
@php
    $pqrsfTypes = [
        ['val' => 'Petición', 'icon' => 'fa-file-text-o', 'hint' => 'Solicitud de información o gestión'],
        ['val' => 'Queja', 'icon' => 'fa-exclamation-circle', 'hint' => 'Inconformidad con la atención'],
        ['val' => 'Reclamo', 'icon' => 'fa-gavel', 'hint' => 'Revisión sobre un servicio o contrato'],
        ['val' => 'Sugerencia', 'icon' => 'fa-lightbulb-o', 'hint' => 'Ideas para mejorar nuestros procesos'],
        ['val' => 'Felicitación', 'icon' => 'fa-star', 'hint' => 'Reconocimiento a nuestro equipo'],
    ];
    $oldType = old('type', '');
@endphp
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Atención al Cliente (PQRSF)</span>
                    </nav>
                    <h1>Atención al Cliente y Radicación PQRSF</h1>
                    <p class="cmi-mod-hero-sub">
                        Canal oficial para Peticiones, Quejas, Reclamos, Sugerencias y Felicitaciones. Garantizamos trato respetuoso, seguimiento formal y respuesta oportuna conforme a la Ley 1755 de 2015.
                    </p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.preguntas-frecuentes.index') }}" class="cmi-hero-chip"><i class="fa fa-question-circle"></i> Preguntas Frecuentes</a>
                    <a href="{{ route('frontoffice.encuestas.index') }}" class="cmi-hero-chip"><i class="fa fa-check-square-o"></i> Encuestas</a>
                    <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, deseo atención al cliente.') }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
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
                    {{-- Garantías de atención --}}
                    <div class="cmi-pqrsf-sla-strip">
                        <div class="cmi-pqrsf-sla">
                            <i class="fa fa-clock-o"></i>
                            <div>
                                <strong>Respuesta Oportuna</strong>
                                <span>Hasta 15 días hábiles (Ley 1755)</span>
                            </div>
                        </div>
                        <div class="cmi-pqrsf-sla">
                            <i class="fa fa-shield"></i>
                            <div>
                                <strong>Trazabilidad Total</strong>
                                <span>Registro oficial en nuestro panel</span>
                            </div>
                        </div>
                        <div class="cmi-pqrsf-sla">
                            <i class="fa fa-lock"></i>
                            <div>
                                <strong>Protección de Datos</strong>
                                <span>Cumplimiento Ley 1581 de 2012</span>
                            </div>
                        </div>
                    </div>

                    {{-- Tarjeta principal del formulario --}}
                    <article class="cmi-surface" id="form">
                        <div class="cmi-surface-head">
                            <h2><i class="fa fa-headphones"></i> Radicar Solicitud PQRSF</h2>
                            <span style="font-size:12px;color:#64748b;font-weight:700;">Campos con <em style="color:#dc2626;">*</em> son obligatorios</span>
                        </div>

                        <form id="form-pqrsf" action="{{ route('frontoffice.atencion-al-cliente.store') }}" method="POST" class="cmi-form-modern clearfix">
                            @csrf
                            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'pqrsf', 'withSlider' => true, 'sliderTokenId' => 'cmi_slider_token_pqrsf'])

                            {{-- Selector visual interactivo de tipo PQRSF --}}
                            <div class="form-group">
                                <label for="type">1. Selecciona el tipo de solicitud <em style="color:#dc2626;">*</em></label>
                                <div class="cmi-pqrsf-types" role="radiogroup" aria-label="Tipo de solicitud PQRSF">
                                    @foreach($pqrsfTypes as $pt)
                                        <div class="cmi-pqrsf-type-card {{ $oldType === $pt['val'] ? 'is-selected' : '' }}" data-pqrsf-type="{{ $pt['val'] }}" tabindex="0" role="button">
                                            <div class="cmi-pqrsf-type-ico"><i class="fa {{ $pt['icon'] }}"></i></div>
                                            <strong>{{ $pt['val'] }}</strong>
                                            <small>{{ $pt['hint'] }}</small>
                                        </div>
                                    @endforeach
                                </div>
                                <select id="type" name="type" class="form-control cmi-native-select" required>
                                    <option value="" disabled {{ $oldType === '' ? 'selected' : '' }}>Seleccione el tipo de solicitud...</option>
                                    @foreach($pqrsfTypes as $pt)
                                        <option value="{{ $pt['val'] }}" {{ $oldType === $pt['val'] ? 'selected' : '' }}>{{ $pt['val'] }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <span class="text-danger" style="font-size:12px;font-weight:700;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nombre completo <em style="color:#dc2626;">*</em></label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Ej: María Fernanda Gómez" autocomplete="name" required>
                                        @error('name')
                                            <span class="text-danger" style="font-size:12px;font-weight:700;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Correo electrónico <em style="color:#dc2626;">*</em></label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="tu-correo@ejemplo.com" autocomplete="email" required>
                                        @error('email')
                                            <span class="text-danger" style="font-size:12px;font-weight:700;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Número celular / WhatsApp</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Ej: 3203052255" autocomplete="tel">
                                        @error('phone')
                                            <span class="text-danger" style="font-size:12px;font-weight:700;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="subject">Asunto o código de inmueble</label>
                                        <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Ej: Solicitud sobre inmueble cód. 00125" autocomplete="off">
                                        @error('subject')
                                            <span class="text-danger" style="font-size:12px;font-weight:700;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="message">Descripción detallada de tu solicitud <em style="color:#dc2626;">*</em></label>
                                <textarea class="form-control" id="message" rows="6" name="message" placeholder="Cuéntanos claramente los hechos, fechas, inmueble involucrado o sugerencia para brindarte la mejor respuesta..." required>{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="text-danger" style="font-size:12px;font-weight:700;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group form-check" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;">
                                <label class="form-check-label" for="accepted" style="margin:0;cursor:pointer;display:flex;align-items:flex-start;gap:9px;font-weight:600;color:#334155;">
                                    <input type="checkbox" class="form-check-input" id="accepted" name="accepted" required style="margin-top:3px;flex-shrink:0;">
                                    <span>
                                        <em style="color:#dc2626;">*</em> Acepto las
                                        <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" style="font-weight:800;color:#1b5e20;text-decoration:underline;">
                                            políticas de protección de datos personales (PDF)
                                        </a>
                                        para el trámite de mi solicitud PQRSF.
                                    </span>
                                </label>
                            </div>

                            <div class="cmi-captcha-shell" id="captcha-container">
                                <div class="cmi-captcha-head"><i class="fa fa-shield"></i> Verificación de Seguridad — Desliza el rompecabezas</div>
                                <div class="cmi-captcha-body">
                                    <div id="captcha-slider"></div>
                                </div>
                            </div>

                            <div style="display:flex;justify-content:flex-end;margin-top:16px;">
                                <button type="submit" class="cmi-btn-emerald" id="form-pqrsf-submit" style="padding:12px 28px;font-size:14.5px;" disabled>
                                    <i class="fa fa-paper-plane"></i> Enviar Solicitud PQRSF
                                </button>
                            </div>
                            <div id="form-status"></div>
                        </form>
                    </article>
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, deseo asistencia por el canal de Atención al Cliente (PQRSF).',
                ])
            </div>
        </div>
    </section>
</div>
@endsection

@section('foot')
<script src="{{ asset('assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js') }}?v={{ time() }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Restaurar select nativo frente a bootstrap-select
        function restoreNativeSelects() {
            if (!window.jQuery || !jQuery.fn.selectpicker) return;
            jQuery('.cmi-native-select').each(function() {
                var $el = jQuery(this);
                if ($el.data('selectpicker')) { try { $el.selectpicker('destroy'); } catch (e) {} }
            });
        }
        setTimeout(restoreNativeSelects, 60);

        // Sincronizar tarjetas visuales con el select #type
        var typeSelect = document.getElementById('type');
        var cards = document.querySelectorAll('[data-pqrsf-type]');
        function syncCards(val) {
            cards.forEach(function(c) {
                c.classList.toggle('is-selected', c.getAttribute('data-pqrsf-type') === val);
            });
        }
        cards.forEach(function(card) {
            var selectIt = function() {
                var val = card.getAttribute('data-pqrsf-type');
                if (typeSelect) typeSelect.value = val;
                syncCards(val);
            };
            card.addEventListener('click', selectIt);
            card.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); selectIt(); }
            });
        });
        if (typeSelect) {
            typeSelect.addEventListener('change', function() { syncCards(this.value); });
        }

        // Inicializar SliderCaptcha
        setTimeout(function() {
            if (typeof sliderCaptcha === 'undefined') {
                console.error('ALERTA: sliderCaptcha no está definido.');
                return;
            }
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
                        var st = document.getElementById('cmi_slider_token_pqrsf');
                        if (st) st.value = st.getAttribute('data-proof') || '';
                        document.getElementById('form-pqrsf-submit').removeAttribute('disabled');
                    },
                    onFail: function() {
                        var st = document.getElementById('cmi_slider_token_pqrsf');
                        if (st) st.value = '';
                        document.getElementById('form-pqrsf-submit').setAttribute('disabled', 'disabled');
                    },
                    onRefresh: function() {
                        var st = document.getElementById('cmi_slider_token_pqrsf');
                        if (st) st.value = '';
                        document.getElementById('form-pqrsf-submit').setAttribute('disabled', 'disabled');
                    }
                });
            } catch (e) {
                console.error("Error inicializando sliderCaptcha: ", e);
            }
        }, 400);
    });
</script>
@endsection
