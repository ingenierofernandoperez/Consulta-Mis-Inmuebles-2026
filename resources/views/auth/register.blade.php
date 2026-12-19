@extends('layouts.auth')

@section('title', 'Crear Cuenta Gratis | ' . config('app.name'))
@section('meta_description', 'Regístrate gratis en Consulta Mis Inmuebles S.A.S. como propietario, arrendatario, agente, comprador o inversionista y accede a herramientas inmobiliarias profesionales.')

@section('auth_head')
<link href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v={{ time() }}" rel="stylesheet" />
<style>
    .cmi-captcha-shell {
        max-width: 326px;
        margin: 18px auto 20px;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    }
    .cmi-captcha-head {
        background: linear-gradient(135deg, #f0fdf4, #eff6ff);
        padding: 10px 14px;
        font-size: 12.5px;
        font-weight: 800;
        color: #14532d;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .cmi-captcha-body {
        padding: 12px 10px 10px;
        background: #ffffff;
    }
    #captcha-slider {
        touch-action: none;
        height: 195px !important;
        width: 280px;
        margin: 0 auto;
        position: relative;
    }
    #captcha-slider canvas {
        position: absolute !important;
        top: 0 !important;
        left: 0;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        max-width: none !important;
        vertical-align: top !important;
        box-shadow: none !important;
    }
    #captcha-slider canvas.block {
        background: transparent !important;
    }
    #captcha-slider .sliderContainer {
        position: absolute !important;
        top: 150px !important;
        left: 0 !important;
        width: 100% !important;
    }
</style>
@endsection

@section('content')
@php
    $propsCount = $authStats['properties'] ?? 0;
    $svcsCount = $authStats['services'] ?? 0;
@endphp
<div class="cmi-auth-wrap is-wide">
    <nav class="cmi-auth-switcher" aria-label="Accesos de comunidad">
        <a href="{{ route('frontoffice.suscribirme') }}" class="cmi-auth-sw-link">
            <i class="fa fa-bell"></i> Suscribirme
        </a>
        <a href="{{ route('register') }}" class="cmi-auth-sw-link is-active">
            <i class="fa fa-user-plus"></i> Registrarme
        </a>
        <a href="{{ route('login') }}" class="cmi-auth-sw-link">
            <i class="fa fa-sign-in"></i> Ingresar
        </a>
        <a href="{{ route('password.request') }}" class="cmi-auth-sw-link">
            <i class="fa fa-key"></i> Recuperar Clave
        </a>
    </nav>

    <div class="cmi-auth-shell is-register">
        {{-- PANEL IZQUIERDO PERSUASIVO: REGISTRARME --}}
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-rocket"></i> Registro 100% Gratuito</span>
                <h2>Tu próximo <span>gran paso inmobiliario</span> empieza hoy</h2>
                <p class="cmi-auth-lead">
                    Únete a la comunidad de propietarios, arrendatarios, compradores y agentes de Consulta Mis Inmuebles S.A.S. y accede a un ecosistema digital transparente y seguro.
                </p>

                <ul class="cmi-auth-benefits">
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-home"></i></span>
                        <div>
                            <strong>Para Propietarios y Comitentes</strong>
                            <span>Consigna tus inmuebles con fotografía optimizada, difusión en Google, fichas PDF/QR y Revistas 3D.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-key"></i></span>
                        <div>
                            <strong>Para Arrendatarios e Interesados</strong>
                            <span>Agenda visitas ágiles, consulta requisitos claros, realiza pagos en línea y recibe asesoría personalizada.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-handshake-o"></i></span>
                        <div>
                            <strong>Para Agentes y Aliados</strong>
                            <span>Gestiona tu portafolio en arriendo, venta o modalidad dual, comparte fichas y haz colegaje efectivo.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-certificate"></i></span>
                        <div>
                            <strong>Respaldo Profesional Certificado</strong>
                            <span>Avaluadores inscritos en A.N.A. / R.A.A., asesoría jurídica y experiencia comprobada en el Tolima y Colombia.</span>
                        </div>
                    </li>
                </ul>

                <div class="cmi-auth-metrics">
                    <div class="cmi-auth-metric">
                        <strong>{{ $propsCount > 0 ? $propsCount . '+' : '100%' }}</strong>
                        <small>Propiedades</small>
                    </div>
                    <div class="cmi-auth-metric">
                        <strong>{{ $svcsCount > 0 ? $svcsCount . '+' : '13' }}</strong>
                        <small>Servicios</small>
                    </div>
                    <div class="cmi-auth-metric">
                        <strong>Gratis</strong>
                        <small>Sin comisiones ocultas</small>
                    </div>
                </div>
            </div>

            <div class="cmi-auth-aside-foot">
                <div class="cmi-auth-trust-line">
                    <i class="fa fa-shield"></i>
                    <span>Datos protegidos conforme a la Ley 1581 de 2012 (Habeas Data).</span>
                </div>
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, quiero registrarme en la plataforma y tengo una consulta.') }}"
                    target="_blank" rel="noopener noreferrer" class="cmi-auth-wa-pill">
                    <i class="fa fa-whatsapp"></i> ¿Dudas al registrarte? +57 320 305 2255
                </a>
            </div>
        </aside>

        {{-- PANEL DERECHO: FORMULARIO DE REGISTRO --}}
        <section class="cmi-auth-main">
            <div class="cmi-auth-head">
                <span class="cmi-auth-head-tag"><i class="fa fa-user-plus"></i> Nueva Cuenta</span>
                <h1>{{ __('Crear mi Cuenta Gratuita') }}</h1>
                <p>Completa tus datos en menos de 2 minutos o regístrate en un clic con Google.</p>
            </div>

            @if ($errors->any())
                <div class="cmi-auth-alert is-error" role="alert">
                    <i class="fa fa-exclamation-circle"></i>
                    <div>
                        <strong>Revisa los siguientes campos:</strong>
                        <ul style="margin:6px 0 0 18px;padding:0;">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @include('auth.partials.social-buttons', ['showTopDivider' => false, 'buttonText' => 'Registrarme rápido con Google'])
            @if (config('services.google.client_id') && \Illuminate\Support\Facades\Route::has('social.redirect'))
                <div class="social-login__divider"><span>o completa tu registro manual</span></div>
            @endif

            <form role="form" id="form-create-account" class="login-form" method="POST" action="{{ route('register') }}">
                {{ csrf_field() }}

                {{-- PASO 1: IDENTIFICACIÓN Y PERFIL --}}
                <div class="cmi-auth-section-title">
                    <span class="cmi-auth-section-num">1</span> Datos Personales y Tipo de Usuario
                </div>

                <div class="cmi-auth-grid-2">
                    <div class="cmi-auth-field">
                        <label for="name">{{ __('Nombres') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-user cmi-auth-input-icon"></i>
                            <input type="text" class="cmi-auth-input @error('name') is-invalid @enderror"
                                id="name" name="name" value="{{ old('name') }}" placeholder="Tus nombres" required autofocus>
                        </div>
                        @error('name') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="last_name">{{ __('Apellidos') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-user-o cmi-auth-input-icon"></i>
                            <input type="text" class="cmi-auth-input @error('last_name') is-invalid @enderror"
                                id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="Tus apellidos" required>
                        </div>
                        @error('last_name') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="type_document_id">{{ __('Tipo de Documento') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-id-card-o cmi-auth-input-icon"></i>
                            <select class="cmi-auth-select cmi-native-auth @error('type_document_id') is-invalid @enderror"
                                id="type_document_id" name="type_document_id" required>
                                <option value="">Seleccione tipo...</option>
                                @foreach($type_documents ?? [] as $td)
                                    <option value="{{ $td->id }}" {{ old('type_document_id') == $td->id ? 'selected' : '' }}>{{ $td->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('type_document_id') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="document">{{ __('Número de Documento') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-hashtag cmi-auth-input-icon"></i>
                            <input type="number" class="cmi-auth-input @error('document') is-invalid @enderror"
                                id="document" name="document" value="{{ old('document') }}" placeholder="Sin puntos ni guiones" required>
                        </div>
                        @error('document') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="dob">{{ __('Fecha de Nacimiento') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-calendar cmi-auth-input-icon"></i>
                            <input type="date" class="cmi-auth-input @error('dob') is-invalid @enderror"
                                id="dob" name="dob" value="{{ old('dob') }}" required>
                        </div>
                        @error('dob') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="role">{{ __('¿Cómo deseas participar?') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-briefcase cmi-auth-input-icon"></i>
                            <select class="cmi-auth-select cmi-native-auth @error('role') is-invalid @enderror"
                                id="role" name="role" required>
                                <option value="">Selecciona tu perfil...</option>
                                <option value="interesado" {{ old('role') == 'interesado' ? 'selected' : '' }}>Interesado (Busco arrendar o comprar)</option>
                                <option value="comitente" {{ old('role') == 'comitente' ? 'selected' : '' }}>Comitente / Propietario</option>
                                <option value="arrendatario" {{ old('role') == 'arrendatario' ? 'selected' : '' }}>Arrendatario</option>
                                <option value="deudor" {{ old('role') == 'deudor' ? 'selected' : '' }}>Deudor / Codeudor</option>
                                <option value="agente" {{ old('role') == 'agente' ? 'selected' : '' }}>Agente Inmobiliario</option>
                                <option value="suscriptor" {{ old('role') == 'suscriptor' ? 'selected' : '' }}>Suscriptor de Novedades</option>
                            </select>
                        </div>
                        @error('role') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- Beneficio dinámico según el perfil elegido --}}
                <div class="cmi-role-perk-box" id="cmiRolePerkBox" style="display:none;">
                    <i class="fa fa-check-circle"></i>
                    <div>
                        <strong id="cmiRolePerkTitle">Tu beneficio personalizado</strong>
                        <span id="cmiRolePerkDesc"></span>
                    </div>
                </div>

                {{-- PASO 2: UBICACIÓN Y CONTACTO --}}
                <div class="cmi-auth-section-title">
                    <span class="cmi-auth-section-num">2</span> Ubicación y Datos de Contacto
                </div>

                <div class="cmi-auth-grid-2">
                    <div class="cmi-auth-field">
                        <label for="country_id">{{ __('País') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-globe cmi-auth-input-icon"></i>
                            <select class="cmi-auth-select cmi-native-auth @error('country_id') is-invalid @enderror"
                                id="country_id" name="country_id" required>
                                <option value="">Seleccione país...</option>
                                @foreach($countries ?? [] as $country)
                                    <option value="{{ $country->country_code }}" {{ (old('country_id', 'COL') == $country->country_code) ? 'selected' : '' }}>{{ $country->country_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('country_id') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="state_id">{{ __('Departamento') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-map-o cmi-auth-input-icon"></i>
                            <select class="cmi-auth-select cmi-native-auth @error('state_id') is-invalid @enderror"
                                id="state_id" name="state_id" required>
                                <option value="">Seleccione primero un país...</option>
                            </select>
                        </div>
                        @error('state_id') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="city_id">{{ __('Ciudad / Municipio') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-map-marker cmi-auth-input-icon"></i>
                            <select class="cmi-auth-select cmi-native-auth @error('city_id') is-invalid @enderror"
                                id="city_id" name="city_id" required>
                                <option value="">Seleccione primero un departamento...</option>
                            </select>
                        </div>
                        @error('city_id') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="fulladdress">{{ __('Dirección de Domicilio') }} <small style="color:#64748b;">(Opcional)</small></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-home cmi-auth-input-icon"></i>
                            <input type="text" class="cmi-auth-input @error('fulladdress') is-invalid @enderror"
                                id="fulladdress" name="fulladdress" value="{{ old('fulladdress') }}" placeholder="Ej: Cra 3 # 8-39 Barrio La Pola">
                        </div>
                        @error('fulladdress') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="email">{{ __('Correo Electrónico') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-envelope-o cmi-auth-input-icon"></i>
                            <input type="email" class="cmi-auth-input @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" placeholder="tucorreo@ejemplo.com" required>
                        </div>
                        @error('email') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="phone">{{ __('Celular / WhatsApp') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-phone cmi-auth-input-icon"></i>
                            <input type="text" class="cmi-auth-input @error('phone') is-invalid @enderror"
                                id="phone" name="phone" value="{{ old('phone') }}" placeholder="Ej: 3203052255" required>
                        </div>
                        @error('phone') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- PASO 3: SEGURIDAD Y CAPTCHA --}}
                <div class="cmi-auth-section-title">
                    <span class="cmi-auth-section-num">3</span> Contraseña y Verificación Humana
                </div>

                <div class="cmi-auth-grid-2">
                    <div class="cmi-auth-field">
                        <label for="password">{{ __('Contraseña') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-lock cmi-auth-input-icon"></i>
                            <input type="password" class="cmi-auth-input has-toggle @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="Mínimo 8 caracteres" required autocomplete="new-password">
                            <button type="button" class="cmi-auth-pw-toggle" data-target="password" aria-label="Mostrar contraseña">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        @error('password') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                    </div>

                    <div class="cmi-auth-field">
                        <label for="password-confirm">{{ __('Confirmar Contraseña') }} <span class="req">*</span></label>
                        <div class="cmi-auth-input-wrap">
                            <i class="fa fa-check-circle-o cmi-auth-input-icon"></i>
                            <input type="password" class="cmi-auth-input has-toggle"
                                id="password-confirm" name="password_confirmation" placeholder="Repite tu contraseña" required autocomplete="new-password">
                            <button type="button" class="cmi-auth-pw-toggle" data-target="password-confirm" aria-label="Mostrar confirmación">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @include('auth.partials.habeas-data-checkbox', [
                    'id' => 'reg_accepted',
                    'text' => 'Autorizo el tratamiento de mis datos personales para la creación y gestión de mi cuenta en Consulta Mis Inmuebles S.A.S. (Ley 1581 de 2012)',
                ])

                <div class="cmi-captcha-shell" id="captcha-container">
                    <div class="cmi-captcha-head">
                        <i class="fa fa-shield"></i> Desliza la pieza para completar el registro
                    </div>
                    <div class="cmi-captcha-body">
                        <div id="captcha-slider"></div>
                    </div>
                </div>

                <button type="submit" class="cmi-auth-submit" id="account-submit" disabled>
                    <i class="fa fa-user-plus"></i> {{ __('Crear mi Cuenta Ahora') }}
                </button>
            </form>

            <div class="cmi-auth-footer-links">
                <div>¿Ya tienes una cuenta con nosotros? <a href="{{ route('login') }}">Iniciar sesión →</a></div>
                <div>¿Solo deseas recibir ofertas por correo? <a href="{{ route('frontoffice.suscribirme') }}">Suscribirme al boletín gratuito</a></div>
            </div>
        </section>
    </div>

    <div class="cmi-auth-bottom-strip">
        <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-auth-strip-link"><i class="fa fa-key"></i> Explorar Arriendos</a>
        <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-auth-strip-link"><i class="fa fa-home"></i> Explorar Ventas</a>
        <a href="{{ route('frontoffice.servicios.index') }}" class="cmi-auth-strip-link"><i class="fa fa-briefcase"></i> Avalúos y Servicios</a>
        <a href="{{ url('preguntas-frecuentes') }}" class="cmi-auth-strip-link"><i class="fa fa-question-circle"></i> Preguntas Frecuentes</a>
    </div>
</div>
@endsection

@section('auth_scripts')
<script src="{{ asset('assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js') }}?v={{ time() }}"></script>
<script>
(function () {
    // Beneficio dinámico según el perfil seleccionado
    var roleMessages = {
        interesado: {
            title: 'Ideal para encontrar tu inmueble perfecto',
            desc: 'Guarda tu perfil, agenda visitas con prioridad y recibe opciones verificadas en arriendo, venta o permuta.'
        },
        comitente: {
            title: 'Impulsa la venta o arriendo de tu propiedad',
            desc: 'Accede a seguimiento comercial, fichas PDF/QR, difusión en portales y asesoría jurídica y de avalúo certificado.'
        },
        arrendatario: {
            title: 'Control claro de tu contrato y pagos',
            desc: 'Consulta tu información de arrendamiento, accede a pagos en línea y recibe soporte directo de tu asesor.'
        },
        deudor: {
            title: 'Transparencia total en tu respaldo contractual',
            desc: 'Mantén tus datos verificados y comunicación ágil con el equipo administrativo de Consulta Mis Inmuebles.'
        },
        agente: {
            title: 'Herramientas comerciales de alto rendimiento',
            desc: 'Publica inmuebles en arriendo, venta o modalidad dual, genera títulos persuasivos, Revistas 3D y fichas PDF.'
        },
        suscriptor: {
            title: 'Actualidad inmobiliaria y oportunidades exclusivas',
            desc: 'Recibe lanzamientos, rebajas de precio, noticias del sector, encuestas y guías de propiedad horizontal.'
        }
    };

    function updateRolePerk() {
        var sel = document.getElementById('role');
        var box = document.getElementById('cmiRolePerkBox');
        var titleEl = document.getElementById('cmiRolePerkTitle');
        var descEl = document.getElementById('cmiRolePerkDesc');
        if (!sel || !box) return;
        var info = roleMessages[sel.value];
        if (info) {
            titleEl.textContent = info.title;
            descEl.textContent = info.desc;
            box.style.display = 'flex';
        } else {
            box.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var roleEl = document.getElementById('role');
        if (roleEl) {
            roleEl.addEventListener('change', updateRolePerk);
            updateRolePerk();
        }

        // Asegurar selects nativos limpios si Bootstrap-select intenta envolverlos
        if (window.jQuery && jQuery.fn.selectpicker) {
            jQuery('.cmi-native-auth').each(function () {
                if (jQuery(this).data('selectpicker')) {
                    try { jQuery(this).selectpicker('destroy'); } catch (err) {}
                }
            });
        }

        setTimeout(function () {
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
                    setSrc: function () {
                        return 'https://picsum.photos/280/150/?image=' + Math.round(Math.random() * 99);
                    },
                    onSuccess: function () {
                        document.getElementById('account-submit').removeAttribute('disabled');
                    },
                    onFail: function () {
                        document.getElementById('account-submit').setAttribute('disabled', 'disabled');
                    },
                    onRefresh: function () {
                        document.getElementById('account-submit').setAttribute('disabled', 'disabled');
                    }
                });
            } catch (e) {
                console.error('Error inicializando sliderCaptcha: ', e);
            }
        }, 400);

        if (window.jQuery) {
            var oldState = @json(old('state_id', ''));
            var oldCity = @json(old('city_id', ''));

            jQuery('#country_id').on('change', function () {
                var country_id = jQuery(this).val();
                if (!country_id) return;
                jQuery.get('/public-states/' + encodeURIComponent(country_id), function (data) {
                    var html_select = '<option value="">Seleccione departamento...</option>';
                    for (var i = 0; i < data.length; ++i) {
                        var selected = (oldState && String(oldState) === String(data[i].state_code)) ? ' selected' : '';
                        html_select += '<option value="' + data[i].state_code + '"' + selected + '>' + data[i].state_name + '</option>';
                    }
                    jQuery('#state_id').html(html_select);
                    jQuery('#city_id').html('<option value="">Seleccione primero un departamento...</option>');
                    if (oldState) {
                        jQuery('#state_id').trigger('change');
                        oldState = '';
                    }
                });
            });

            jQuery('#state_id').on('change', function () {
                var state_id = jQuery(this).val();
                if (!state_id) return;
                jQuery.get('/public-cities/' + encodeURIComponent(state_id), function (data) {
                    var html_select = '<option value="">Seleccione ciudad / municipio...</option>';
                    for (var i = 0; i < data.length; ++i) {
                        var selected = (oldCity && String(oldCity) === String(data[i].city_code)) ? ' selected' : '';
                        html_select += '<option value="' + data[i].city_code + '"' + selected + '>' + data[i].city_name + '</option>';
                    }
                    jQuery('#city_id').html(html_select);
                    oldCity = '';
                });
            });

            if (jQuery('#country_id').val() !== '') {
                jQuery('#country_id').trigger('change');
            }
        }
    });
})();
</script>
@endsection
