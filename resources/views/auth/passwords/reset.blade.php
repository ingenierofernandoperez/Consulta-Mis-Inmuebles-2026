@extends('layouts.auth')

@section('title', 'Crear Nueva Contraseña | ' . config('app.name'))
@section('meta_description', 'Define una nueva contraseña segura para acceder nuevamente a tu cuenta de Consulta Mis Inmuebles S.A.S.')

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
            <i class="fa fa-key"></i> Nueva Clave
        </a>
    </nav>

    <div class="cmi-auth-shell">
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-shield"></i> Protección de Cuenta</span>
                <h2>Protege tu cuenta con una <span>nueva contraseña</span> segura</h2>
                <p class="cmi-auth-lead">
                    Estás a un paso de recuperar el control completo de tu cuenta inmobiliaria. Usa una combinación fácil de recordar para ti y difícil de adivinar para terceros.
                </p>

                <ul class="cmi-auth-benefits">
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-check"></i></span>
                        <div>
                            <strong>Mínimo 8 caracteres</strong>
                            <span>Combina letras mayúsculas, minúsculas y números para mayor seguridad.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-refresh"></i></span>
                        <div>
                            <strong>Acceso inmediato al finalizar</strong>
                            <span>En cuanto guardes tu nueva clave, podrás ingresar directamente a tu panel.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-lock"></i></span>
                        <div>
                            <strong>Encriptación profesional</strong>
                            <span>Tu contraseña nunca se almacena en texto plano ni es visible para nadie.</span>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="cmi-auth-aside-foot">
                <div class="cmi-auth-trust-line">
                    <i class="fa fa-shield"></i>
                    <span>Consulta Mis Inmuebles S.A.S. · Plataforma protegida</span>
                </div>
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, tengo una duda al cambiar mi contraseña.') }}"
                    target="_blank" rel="noopener noreferrer" class="cmi-auth-wa-pill">
                    <i class="fa fa-whatsapp"></i> Soporte inmediato: +57 320 305 2255
                </a>
            </div>
        </aside>

        <section class="cmi-auth-main">
            <div class="cmi-auth-head">
                <span class="cmi-auth-head-tag"><i class="fa fa-key"></i> Actualizar Clave</span>
                <h1>{{ __('Crear Nueva Contraseña') }}</h1>
                <p>Confirma tu correo electrónico y escribe tu nueva contraseña dos veces.</p>
            </div>

            @if ($errors->any())
                <div class="cmi-auth-alert is-error" role="alert">
                    <i class="fa fa-exclamation-circle"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form role="form" method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="cmi-auth-field">
                    <label for="email">{{ __('Correo Electrónico') }} <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-envelope-o cmi-auth-input-icon"></i>
                        <input id="email" type="email" class="cmi-auth-input @error('email') is-invalid @enderror"
                            name="email" value="{{ $email ?? old('email') }}" placeholder="tucorreo@ejemplo.com"
                            required autocomplete="email" autofocus>
                    </div>
                    @error('email') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                <div class="cmi-auth-field">
                    <label for="password">{{ __('Nueva Contraseña') }} <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-lock cmi-auth-input-icon"></i>
                        <input id="password" type="password" class="cmi-auth-input has-toggle @error('password') is-invalid @enderror"
                            name="password" placeholder="Mínimo 8 caracteres" required autocomplete="new-password">
                        <button type="button" class="cmi-auth-pw-toggle" data-target="password" aria-label="Mostrar contraseña">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                <div class="cmi-auth-field">
                    <label for="password-confirm">{{ __('Confirmar Nueva Contraseña') }} <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-check-circle-o cmi-auth-input-icon"></i>
                        <input id="password-confirm" type="password" class="cmi-auth-input has-toggle"
                            name="password_confirmation" placeholder="Repite la nueva contraseña" required autocomplete="new-password">
                        <button type="button" class="cmi-auth-pw-toggle" data-target="password-confirm" aria-label="Mostrar confirmación">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>

                @include('auth.partials.habeas-data-checkbox', [
                    'id' => 'reset_pw_accepted',
                    'checked' => true,
                    'text' => 'Confirmo y autorizo el tratamiento seguro de mis datos personales para la actualización de mi contraseña (Ley 1581 de 2012)',
                ])

                <button type="submit" class="cmi-auth-submit" style="margin-top:8px;">
                    <i class="fa fa-check-circle"></i> {{ __('Guardar Nueva Contraseña') }}
                </button>
            </form>

            <div class="cmi-auth-footer-links">
                <div>¿Ya puedes ingresar? <a href="{{ route('login') }}">Ir a Iniciar Sesión →</a></div>
            </div>
        </section>
    </div>
</div>
@endsection
