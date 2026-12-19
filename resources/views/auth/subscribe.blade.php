@extends('layouts.auth')

@section('title', 'Suscribirme a Oportunidades Inmobiliarias | ' . config('app.name'))
@section('meta_description', 'Suscríbete gratis a Consulta Mis Inmuebles S.A.S. y recibe antes que nadie alertas de inmuebles en arriendo y venta, rebajas exclusivas, Revistas 3D y guías de avalúos en Ibagué y el Tolima.')

@section('content')
@php
    $propsCount = $totalActiveProperties ?? ($authStats['properties'] ?? 0);
    $svcsCount = $totalActiveServices ?? ($authStats['services'] ?? 0);
@endphp
<div class="cmi-auth-wrap">
    {{-- Navegación rápida entre páginas de acceso y comunidad --}}
    <nav class="cmi-auth-switcher" aria-label="Accesos de comunidad">
        <a href="{{ route('frontoffice.suscribirme') }}" class="cmi-auth-sw-link is-active">
            <i class="fa fa-bell"></i> Suscribirme
        </a>
        <a href="{{ route('register') }}" class="cmi-auth-sw-link">
            <i class="fa fa-user-plus"></i> Registrarme
        </a>
        <a href="{{ route('login') }}" class="cmi-auth-sw-link">
            <i class="fa fa-sign-in"></i> Ingresar
        </a>
        <a href="{{ route('password.request') }}" class="cmi-auth-sw-link">
            <i class="fa fa-key"></i> Recuperar Clave
        </a>
    </nav>

    <div class="cmi-auth-shell">
        {{-- PANEL IZQUIERDO PERSUASIVO: SUSCRIBIRME --}}
        <aside class="cmi-auth-aside">
            <div>
                <span class="cmi-auth-kicker"><i class="fa fa-star"></i> Boletín VIP Gratuito</span>
                <h2>Entérate <span>primero</span> de las mejores oportunidades inmobiliarias</h2>
                <p class="cmi-auth-lead">
                    Las mejores casas, apartamentos, locales y fincas se arriendan o venden en cuestión de días.
                    Al suscribirte recibes lanzamientos, rebajas de precio y nuestras Revistas 3D directamente en tu correo.
                </p>

                <ul class="cmi-auth-benefits">
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-bolt"></i></span>
                        <div>
                            <strong>Alertas anticipadas de Arriendos y Ventas</strong>
                            <span>Conoce nuevos inmuebles verificados en Ibagué, el Tolima y Colombia antes de que se agoten.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-tag"></i></span>
                        <div>
                            <strong>Rebajas de precio y propiedades exclusivas</strong>
                            <span>Recibe oportunidades con precio negociable, modalidad dual (Venta y Arriendo) y avalúo vigente.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-book"></i></span>
                        <div>
                            <strong>Revistas Interactivas 3D y Guías Jurídicas</strong>
                            <span>Accede a nuestros catálogos digitales, tips de propiedad horizontal, avalúos R.A.A. y créditos.</span>
                        </div>
                    </li>
                    <li>
                        <span class="cmi-auth-ben-icon"><i class="fa fa-shield"></i></span>
                        <div>
                            <strong>100% Gratis, cero spam y baja en 1 clic</strong>
                            <span>Protegemos tus datos bajo la Ley 1581 de 2012 y solo enviamos contenido realmente útil.</span>
                        </div>
                    </li>
                </ul>

                <div class="cmi-auth-metrics">
                    <div class="cmi-auth-metric">
                        <strong>{{ $propsCount > 0 ? $propsCount . '+' : '100%' }}</strong>
                        <small>Inmuebles verificados</small>
                    </div>
                    <div class="cmi-auth-metric">
                        <strong>{{ $svcsCount > 0 ? $svcsCount . '+' : '13' }}</strong>
                        <small>Servicios expertos</small>
                    </div>
                    <div class="cmi-auth-metric">
                        <strong>$0</strong>
                        <small>Suscripción gratuita</small>
                    </div>
                </div>
            </div>

            <div class="cmi-auth-aside-foot">
                <div class="cmi-auth-trust-line">
                    <i class="fa fa-check-circle"></i>
                    <span>Consulta Mis Inmuebles S.A.S. · NIT 901575056-8 · Avaluadores R.A.A. / A.N.A.</span>
                </div>
                <a href="https://wa.me/573203052255?text={{ rawurlencode('Hola Consulta Mis Inmuebles, quiero recibir alertas personalizadas de inmuebles disponibles.') }}"
                    target="_blank" rel="noopener noreferrer" class="cmi-auth-wa-pill">
                    <i class="fa fa-whatsapp"></i> ¿Prefieres alertas por WhatsApp? +57 320 305 2255
                </a>
            </div>
        </aside>

        {{-- PANEL DERECHO: FORMULARIO DE SUSCRIPCIÓN --}}
        <section class="cmi-auth-main">
            <div class="cmi-auth-head">
                <span class="cmi-auth-head-tag"><i class="fa fa-envelope-open-o"></i> Únete en 15 segundos</span>
                <h1>Suscribirme Gratis</h1>
                <p>Déjanos tu nombre y correo para enviarte las mejores opciones en arriendo, venta, avalúos y noticias del sector.</p>
            </div>

            <div class="cmi-sub-chips" aria-label="Temas incluidos en el boletín">
                <span class="cmi-sub-chip"><i class="fa fa-key"></i> Arriendos</span>
                <span class="cmi-sub-chip"><i class="fa fa-home"></i> Ventas</span>
                <span class="cmi-sub-chip"><i class="fa fa-exchange"></i> Venta y Arriendo</span>
                <span class="cmi-sub-chip"><i class="fa fa-certificate"></i> Avalúos R.A.A.</span>
                <span class="cmi-sub-chip"><i class="fa fa-newspaper-o"></i> Guías y Noticias</span>
            </div>

            @if (session('success'))
                <div class="cmi-auth-alert is-success" role="alert">
                    <i class="fa fa-check-circle"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="cmi-auth-alert is-error" role="alert">
                    <i class="fa fa-exclamation-circle"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <div id="public-sub-feedback" class="cmi-auth-alert" style="display:none;" role="alert"></div>

            <form id="public-subscription-form" method="POST" action="{{ route('frontoffice.subscription.store') }}">
                @csrf
                @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'subscription'])
                <input type="hidden" name="source" value="public">
                <input type="hidden" name="active" value="Si">

                <div class="cmi-auth-field">
                    <label for="sub_name">Nombre Completo <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-user cmi-auth-input-icon"></i>
                        <input type="text" id="sub_name" name="name" value="{{ old('name') }}"
                            class="cmi-auth-input @error('name') is-invalid @enderror"
                            placeholder="Ej: María Fernanda Gómez" required autofocus autocomplete="name">
                    </div>
                    @error('name') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                <div class="cmi-auth-field">
                    <label for="sub_email">Correo Electrónico <span class="req">*</span></label>
                    <div class="cmi-auth-input-wrap">
                        <i class="fa fa-envelope-o cmi-auth-input-icon"></i>
                        <input type="email" id="sub_email" name="email" value="{{ old('email') }}"
                            class="cmi-auth-input @error('email') is-invalid @enderror"
                            placeholder="tucorreo@ejemplo.com" required autocomplete="email">
                    </div>
                    @error('email') <span class="cmi-auth-err">{{ $message }}</span> @enderror
                </div>

                <div style="margin: 14px 0 18px; font-size: 12.2px; color: #64748b; line-height: 1.5;">
                    <i class="fa fa-lock" style="color:#15803d;"></i>
                    Al suscribirte aceptas nuestra
                    <a href="{{ url('politicas-de-privacidad') }}" target="_blank" class="cmi-auth-inline-link">Política de Privacidad</a>
                    y <a href="{{ url('proteccion-de-datos') }}" target="_blank" class="cmi-auth-inline-link">Protección de Datos</a>.
                    Puedes cancelar tu suscripción en cualquier momento.
                </div>

                <button type="submit" id="public-sub-submit" class="cmi-auth-submit">
                    <i class="fa fa-paper-plane"></i> Quiero Recibir Oportunidades Gratis
                </button>
            </form>

            <div class="cmi-auth-footer-links">
                <div>¿Quieres publicar inmuebles o acceder a tu panel? <a href="{{ route('register') }}">Crear cuenta gratuita →</a></div>
                <div>¿Ya tienes cuenta en nuestra plataforma? <a href="{{ route('login') }}">Ingresar ahora</a></div>
            </div>
        </section>
    </div>

    <div class="cmi-auth-bottom-strip">
        <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-auth-strip-link"><i class="fa fa-key"></i> Inmuebles en Arriendo</a>
        <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-auth-strip-link"><i class="fa fa-home"></i> Inmuebles en Venta</a>
        <a href="{{ route('frontoffice.catalogo.arriendos') }}#page/1" target="_blank" class="cmi-auth-strip-link"><i class="fa fa-book"></i> Revista 3D Arriendos</a>
        <a href="{{ route('frontoffice.catalogo.ventas') }}#page/1" target="_blank" class="cmi-auth-strip-link"><i class="fa fa-book"></i> Revista 3D Ventas</a>
        <a href="{{ route('frontoffice.servicios.index') }}" class="cmi-auth-strip-link"><i class="fa fa-briefcase"></i> Servicios y Avalúos</a>
    </div>
</div>
@endsection

@section('auth_scripts')
<script>
(function () {
    var form = document.getElementById('public-subscription-form');
    if (!form || !window.fetch) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var btn = document.getElementById('public-sub-submit');
        var box = document.getElementById('public-sub-feedback');
        var originalHtml = btn ? btn.innerHTML : '';

        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Activando tu suscripción...';
        }
        if (box) {
            box.style.display = 'none';
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(form)
        })
        .then(function (resp) {
            return resp.json().then(function (data) {
                return { ok: resp.ok, data: data };
            });
        })
        .then(function (res) {
            if (box) {
                box.style.display = 'flex';
                if (res.ok && res.data && res.data.success) {
                    box.className = 'cmi-auth-alert is-success';
                    box.innerHTML = '<i class="fa fa-check-circle"></i><div>' + (res.data.message || '¡Gracias por suscribirte!') + '</div>';
                    form.reset();
                } else {
                    var errMsg = (res.data && res.data.message) ? res.data.message : 'Revisa tus datos e inténtalo nuevamente.';
                    if (res.data && res.data.errors) {
                        var firstKey = Object.keys(res.data.errors)[0];
                        if (firstKey && res.data.errors[firstKey][0]) {
                            errMsg = res.data.errors[firstKey][0];
                        }
                    }
                    box.className = 'cmi-auth-alert is-error';
                    box.innerHTML = '<i class="fa fa-exclamation-circle"></i><div>' + errMsg + '</div>';
                }
            }
        })
        .catch(function () {
            form.submit();
        })
        .finally(function () {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        });
    });
})();
</script>
@endsection
