@extends('layouts.auth')

@section('title', 'Verifica tu Correo Electrónico | ' . config('app.name'))
@section('meta_description', 'Confirma tu dirección de correo electrónico para activar tu cuenta en Consulta Mis Inmuebles S.A.S.')

@section('content')
<div class="cmi-auth-wrap">
    <div class="cmi-auth-shell">
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-envelope-open-o"></i> ¡Último Paso!</span>
                <h2>Activa tu cuenta y <span>comienza a disfrutar</span> la plataforma</h2>
                <p class="cmi-auth-lead">
                    Verificar tu correo nos permite proteger tu identidad, garantizar que recibas alertas importantes y habilitar todas las funciones de tu perfil inmobiliario.
                </p>

                <div class="cmi-auth-steps">
                    <div class="cmi-auth-step">
                        <span class="cmi-auth-step-n">1</span>
                        <div>
                            <strong>Abre tu bandeja de entrada</strong>
                            <span>Busca un correo reciente de Consulta Mis Inmuebles S.A.S.</span>
                        </div>
                    </div>
                    <div class="cmi-auth-step">
                        <span class="cmi-auth-step-n">2</span>
                        <div>
                            <strong>Revisa Spam o Promociones</strong>
                            <span>A veces los proveedores de correo lo filtran allí; márcalo como "No es spam".</span>
                        </div>
                    </div>
                    <div class="cmi-auth-step">
                        <span class="cmi-auth-step-n">3</span>
                        <div>
                            <strong>Haz clic en "Verificar Correo"</strong>
                            <span>Entrarás de inmediato a tu panel administrativo y servicios exclusivos.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cmi-auth-aside-foot">
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, me registré y necesito ayuda con el correo de verificación.') }}"
                    target="_blank" rel="noopener noreferrer" class="cmi-auth-wa-pill">
                    <i class="fa fa-whatsapp"></i> ¿No te llegó el correo? Te ayudamos: +57 320 305 2255
                </a>
            </div>
        </aside>

        <section class="cmi-auth-main">
            <div class="cmi-auth-head">
                <span class="cmi-auth-head-tag"><i class="fa fa-check-circle-o"></i> Confirmación de Correo</span>
                <h1>{{ __('Verifica tu dirección de correo electrónico') }}</h1>
                <p>Antes de continuar, haz clic en el enlace de verificación que enviamos a tu correo registrado.</p>
            </div>

            @if (session('resent'))
                <div class="cmi-auth-alert is-success" role="alert">
                    <i class="fa fa-check-circle"></i>
                    <div>{{ __('Te hemos enviado un nuevo enlace de verificación a tu dirección de correo electrónico.') }}</div>
                </div>
            @endif

            <div class="cmi-auth-alert is-info" role="status">
                <i class="fa fa-envelope-o"></i>
                <div>
                    Si aún no ves el mensaje después de 1 minuto, revisa tu carpeta de correo no deseado (Spam) o solicita un nuevo envío con el botón de abajo.
                </div>
            </div>

            <form method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="cmi-auth-submit">
                    <i class="fa fa-paper-plane"></i> {{ __('Reenviar Enlace de Verificación') }}
                </button>
            </form>

            <div class="cmi-auth-footer-links">
                <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:4px;">
                    <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-auth-btn-outline">
                        <i class="fa fa-key"></i> Ver Arriendos
                    </a>
                    <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-auth-btn-outline">
                        <i class="fa fa-home"></i> Ver Ventas
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
