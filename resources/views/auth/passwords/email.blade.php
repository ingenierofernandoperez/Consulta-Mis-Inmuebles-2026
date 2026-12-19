@extends('layouts.auth')

@section('title', 'Recuperar Contraseña | ' . config('app.name'))
@section('meta_description', 'Recupera el acceso a tu cuenta en Consulta Mis Inmuebles S.A.S. de forma segura en menos de un minuto.')

@section('content')
<div class="cmi-auth-wrap">
    <nav class="cmi-auth-switcher" aria-label="Accesos de comunidad">
        <a href="{{ route('frontoffice.suscribirme') }}" class="cmi-auth-sw-link">
            <i class="fa fa-bell"></i> Suscribirme
        </a>
        <a href="{{ route('register') }}" class="cmi-auth-sw-link">
            <i class="fa fa-user-plus"></i> Registrarme
        </a>
        <a href="{{ route('login') }}" class="cmi-auth-sw-link">
            <i class="fa fa-sign-in"></i> Ingresar
        </a>
        <a href="{{ route('password.request') }}" class="cmi-auth-sw-link is-active">
            <i class="fa fa-key"></i> Recuperar Clave
        </a>
    </nav>

    <div class="cmi-auth-shell">
        {{-- PANEL IZQUIERDO: REASEGURAMIENTO Y PASOS --}}
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-lock"></i> Recuperación Segura</span>
                <h2>¿Olvidaste tu clave? <span>Recupérala</span> en menos de 1 minuto</h2>
                <p class="cmi-auth-lead">
                    No pierdas el acceso a tus propiedades, contratos, notificaciones ni favoritos. Te enviaremos un enlace temporal y cifrado directamente a tu correo electrónico.
                </p>

                <div class="cmi-auth-steps">
                    <div class="cmi-auth-step">
                        <span class="cmi-auth-step-n">1</span>
                        <div>
                            <strong>Escribe tu correo registrado</strong>
                            <span>Verifica que sea el mismo email con el que creaste tu cuenta en la plataforma.</span>
                        </div>
                    </div>
                    <div class="cmi-auth-step">
                        <span class="cmi-auth-step-n">2</span>
                        <div>
                            <strong>Abre el correo de restablecimiento</strong>
                            <span>Revisa tu bandeja de entrada o la carpeta de Spam / Promociones si tarda unos segundos.</span>
                        </div>
                    </div>
                    <div class="cmi-auth-step">
                        <span class="cmi-auth-step-n">3</span>
                        <div>
                            <strong>Define tu nueva contraseña</strong>
                            <span>Ingresa de inmediato a tu panel y continúa gestionando con total seguridad.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cmi-auth-aside-foot">
                <div class="cmi-auth-trust-line">
                    <i class="fa fa-shield"></i>
                    <span>El enlace de recuperación expira automáticamente para proteger tu cuenta.</span>
                </div>
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, necesito ayuda para recuperar el acceso a mi cuenta.') }}"
                    target="_blank" rel="noopener noreferrer" class="cmi-auth-wa-pill">
                    <i class="fa fa-whatsapp"></i> ¿Ya no tienes acceso a tu correo? +57 320 305 2255
                </a>
            </div>
        </aside>

        {{-- PANEL DERECHO: FORMULARIO DE ENVÍO DE ENLACE --}}
        <section class="cmi-auth-main">
            <div class="cmi-auth-head">
                <span class="cmi-auth-head-tag"><i class="fa fa-key"></i> Restablecimiento</span>
                <h1>{{ __('Restablecer Contraseña') }}</h1>
                <p>Ingresa tu correo electrónico y te enviaremos las instrucciones para crear una nueva contraseña.</p>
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

            <form role="form" method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="cmi-auth-field">
                    <label for="email">{{ __('Correo Electrónico Registrado') }} <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-envelope-o cmi-auth-input-icon"></i>
                        <input id="email" type="email" class="cmi-auth-input @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" placeholder="tucorreo@ejemplo.com"
                            required autocomplete="email" autofocus>
                    </div>
                    @error('email') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                @include('auth.partials.habeas-data-checkbox', [
                    'id' => 'reset_email_accepted',
                    'checked' => true,
                    'text' => 'Autorizo el uso de mi correo electrónico para enviarme el enlace de recuperación de cuenta conforme a la Ley 1581 de 2012',
                ])

                <button type="submit" class="cmi-auth-submit" style="margin-top:8px;">
                    <i class="fa fa-paper-plane"></i> {{ __('Enviar Enlace de Recuperación') }}
                </button>
            </form>

            <div class="cmi-auth-footer-links">
                <div>¿Ya recordaste tu contraseña? <a href="{{ route('login') }}">Volver a Iniciar Sesión →</a></div>
                <div>¿Aún no eres miembro? <a href="{{ route('register') }}">Crear cuenta gratuita</a></div>
            </div>
        </section>
    </div>
</div>
@endsection
