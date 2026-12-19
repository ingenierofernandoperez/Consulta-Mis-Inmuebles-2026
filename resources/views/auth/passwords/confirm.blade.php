@extends('layouts.auth')

@section('title', 'Confirmar Contraseña | ' . config('app.name'))
@section('meta_description', 'Confirma tu contraseña por seguridad antes de continuar en Consulta Mis Inmuebles S.A.S.')

@section('content')
<div class="cmi-auth-wrap">
    <div class="cmi-auth-shell">
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-shield"></i> Verificación de Seguridad</span>
                <h2>Protegemos tus <span>acciones sensibles</span></h2>
                <p class="cmi-auth-lead">
                    Por tu seguridad, necesitamos confirmar brevemente tu contraseña antes de continuar hacia esta sección protegida de la plataforma.
                </p>

                <ul class="cmi-auth-benefits">
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-lock"></i></span>
                        <div>
                            <strong>Resguardo de tu información</strong>
                            <span>Evitamos accesos no autorizados en sesiones abiertas desde equipos compartidos.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-bolt"></i></span>
                        <div>
                            <strong>Confirmación instantánea</strong>
                            <span>Solo toma unos segundos y te lleva directamente a donde ibas.</span>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="cmi-auth-aside-foot">
                <div class="cmi-auth-trust-line">
                    <i class="fa fa-shield"></i>
                    <span>Consulta Mis Inmuebles S.A.S. · Seguridad activa</span>
                </div>
            </div>
        </aside>

        <section class="cmi-auth-main">
            <div class="cmi-auth-head">
                <span class="cmi-auth-head-tag"><i class="fa fa-lock"></i> Área Protegida</span>
                <h1>{{ __('Confirmar Contraseña') }}</h1>
                <p>{{ __('Por favor confirma tu contraseña antes de continuar.') }}</p>
            </div>

            @if ($errors->any())
                <div class="cmi-auth-alert is-error" role="alert">
                    <i class="fa fa-exclamation-circle"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="cmi-auth-field">
                    <label for="password">{{ __('Tu Contraseña Actual') }} <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-lock cmi-auth-input-icon"></i>
                        <input id="password" type="password" class="cmi-auth-input has-toggle @error('password') is-invalid @enderror"
                            name="password" placeholder="Ingresa tu contraseña" required autocomplete="current-password" autofocus>
                        <button type="button" class="cmi-auth-pw-toggle" data-target="password" aria-label="Mostrar contraseña">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="cmi-auth-submit" style="margin-top:10px;">
                    <i class="fa fa-check-circle"></i> {{ __('Confirmar y Continuar') }}
                </button>
            </form>

            @if (Route::has('password.request'))
                <div class="cmi-auth-footer-links">
                    <div><a href="{{ route('password.request') }}">{{ __('¿Olvidaste tu contraseña? Recupérala aquí') }}</a></div>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
