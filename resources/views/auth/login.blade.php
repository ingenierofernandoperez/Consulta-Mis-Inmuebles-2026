@extends('layouts.auth')

@section('title', 'Ingresar a la Plataforma | ' . config('app.name'))
@section('meta_description', 'Inicia sesión en Consulta Mis Inmuebles S.A.S. para gestionar tus inmuebles, arriendos, pagos, notificaciones y fichas PDF/3D.')

@section('content')
@php
    $propsCount = $authStats['properties'] ?? 0;
    $svcsCount = $authStats['services'] ?? 0;
@endphp
<div class="cmi-auth-wrap">
    <nav class="cmi-auth-switcher" aria-label="Accesos de comunidad">
        <a href="{{ route('frontoffice.suscribirme') }}" class="cmi-auth-sw-link">
            <i class="fa fa-bell"></i> Suscribirme
        </a>
        <a href="{{ route('register') }}" class="cmi-auth-sw-link">
            <i class="fa fa-user-plus"></i> Registrarme
        </a>
        <a href="{{ route('login') }}" class="cmi-auth-sw-link is-active">
            <i class="fa fa-sign-in"></i> Ingresar
        </a>
        <a href="{{ route('password.request') }}" class="cmi-auth-sw-link">
            <i class="fa fa-key"></i> Recuperar Clave
        </a>
    </nav>

    <div class="cmi-auth-shell">
        {{-- PANEL IZQUIERDO PERSUASIVO: INGRESAR --}}
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-shield"></i> Acceso Seguro a tu Panel</span>
                <h2>¡Bienvenido de vuelta a <span>tu centro inmobiliario</span>!</h2>
                <p class="cmi-auth-lead">
                    Accede de forma rápida y segura a tu cuenta de propietario, arrendatario, agente o cliente para gestionar tus propiedades, consultar novedades y cerrar negocios más rápido.
                </p>

                <ul class="cmi-auth-benefits">
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-building-o"></i></span>
                        <div>
                            <strong>Gestión integral de inmuebles en un solo lugar</strong>
                            <span>Administra propiedades en arriendo, venta o modalidad dual con galería HD, fichas PDF y Revistas 3D.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-bell-o"></i></span>
                        <div>
                            <strong>Notificaciones y seguimiento en tiempo real</strong>
                            <span>Mantente al día con comunicados del equipo, visitas agendadas, estado de tus inmuebles y pagos.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-line-chart"></i></span>
                        <div>
                            <strong>Respaldo jurídico, comercial y técnico R.A.A.</strong>
                            <span>Acompañamiento directo de Consulta Mis Inmuebles S.A.S. en avalúos, contratos y trámites.</span>
                        </div>
                    </li>
                </ul>

                <div class="cmi-auth-metrics">
                    <div class="cmi-auth-metric">
                        <strong>{{ $propsCount > 0 ? $propsCount . '+' : '100%' }}</strong>
                        <small>Inmuebles activos</small>
                    </div>
                    <div class="cmi-auth-metric">
                        <strong>{{ $svcsCount > 0 ? $svcsCount . '+' : '13' }}</strong>
                        <small>Servicios expertos</small>
                    </div>
                    <div class="cmi-auth-metric">
                        <strong>24/7</strong>
                        <small>Acceso en línea</small>
                    </div>
                </div>
            </div>

            <div class="cmi-auth-aside-foot">
                <div class="cmi-auth-trust-line">
                    <i class="fa fa-lock"></i>
                    <span>Conexión cifrada y protección activa con Google reCAPTCHA.</span>
                </div>
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, necesito ayuda para ingresar a mi cuenta en la plataforma.') }}"
                    target="_blank" rel="noopener noreferrer" class="cmi-auth-wa-pill">
                    <i class="fa fa-whatsapp"></i> ¿Necesitas ayuda para acceder? +57 320 305 2255
                </a>
            </div>
        </aside>

        {{-- PANEL DERECHO: FORMULARIO DE INICIO DE SESIÓN --}}
        <section class="cmi-auth-main">
            <div class="cmi-auth-head">
                <span class="cmi-auth-head-tag"><i class="fa fa-sign-in"></i> Portal de Usuarios</span>
                <h1>{{ __('Ingresar') }}</h1>
                <p>Ingresa con tu correo registrado y contraseña para continuar tu experiencia.</p>
            </div>

            @if (session('status'))
                <div class="cmi-auth-alert is-success" role="alert">
                    <i class="fa fa-check-circle"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="cmi-auth-alert is-error" role="alert">
                    <i class="fa fa-exclamation-circle"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form role="form" id="form-create-account" class="login-form" method="POST" action="{{ route('login') }}">
                {{ csrf_field() }}

                <div class="cmi-auth-field">
                    <label for="email">{{ __('Correo Electrónico') }} <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-envelope-o cmi-auth-input-icon"></i>
                        <input type="email" class="cmi-auth-input @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email') }}"
                            placeholder="tucorreo@ejemplo.com" required autocomplete="email" autofocus>
                    </div>
                    @error('email') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                <div class="cmi-auth-field">
                    <label for="password">{{ __('Contraseña') }} <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-lock cmi-auth-input-icon"></i>
                        <input type="password" class="cmi-auth-input has-toggle @error('password') is-invalid @enderror"
                            id="password" name="password" placeholder="Ingresa tu contraseña"
                            required autocomplete="current-password">
                        <button type="button" class="cmi-auth-pw-toggle" data-target="password" aria-label="Mostrar contraseña">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                <div class="cmi-auth-row-between">
                    <label class="cmi-auth-check" for="remember">
                        <input class="remember" type="checkbox" name="remember" id="remember" {{ old('remember', true) ? 'checked' : '' }} />
                        <span>{{ __('Mantener mi sesión iniciada') }}</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="cmi-auth-inline-link">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                </div>

                @include('auth.partials.habeas-data-checkbox', [
                    'id' => 'login_accepted',
                    'checked' => true,
                    'text' => 'Acepto el tratamiento de mis datos personales para el acceso seguro a la plataforma de Consulta Mis Inmuebles S.A.S. (Ley 1581 de 2012)',
                ])

                <button type="submit" class="g-recaptcha cmi-auth-submit" id="account-submit"
                    data-sitekey="6LdVvwYqAAAAALgsFZcPT8Xtl8amyRVc5ucRpLd7"
                    data-callback="onSubmit" data-action="submit">
                    <i class="fa fa-sign-in"></i> {{ __('Acceder a mi Cuenta') }}
                </button>
            </form>

            @include('auth.partials.social-buttons', ['label' => 'o ingresa en un clic con', 'buttonText' => 'Ingresar con Google'])

            <div class="cmi-auth-footer-links">
                <div>¿Aún no tienes cuenta? <a href="{{ route('register') }}">Registrarme gratis ahora →</a></div>
                <div>¿Solo quieres recibir ofertas de inmuebles? <a href="{{ route('frontoffice.suscribirme') }}">Suscribirme al boletín</a></div>
            </div>
        </section>
    </div>

    <div class="cmi-auth-bottom-strip">
        <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-auth-strip-link"><i class="fa fa-key"></i> Ver Arriendos</a>
        <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-auth-strip-link"><i class="fa fa-home"></i> Ver Ventas</a>
        <a href="{{ route('frontoffice.pagos.index') }}" class="cmi-auth-strip-link"><i class="fa fa-credit-card"></i> Pagos en Línea</a>
        <a href="{{ route('frontoffice.servicios.index') }}" class="cmi-auth-strip-link"><i class="fa fa-briefcase"></i> Catálogo de Servicios</a>
    </div>
</div>
@endsection

@section('auth_scripts')
<script src="https://www.google.com/recaptcha/api.js"></script>
<script>
    function onSubmit(token) {
        var f = document.getElementById("form-create-account");
        if (!f) return;
        if (typeof f.reportValidity === 'function' && !f.reportValidity()) {
            if (window.grecaptcha) {
                try { grecaptcha.reset(); } catch (e) {}
            }
            return;
        }
        f.submit();
    }
</script>
@endsection
