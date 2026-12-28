@php
    $topSubscribeUrl = \Illuminate\Support\Facades\Route::has('frontoffice.suscribirme')
        ? route('frontoffice.suscribirme')
        : url('suscribirme');
@endphp
<div class="actions">
    <a href="{{ url('cursos-y-capacitaciones') }}" class="cmi-top-link is-gold {{ request()->is('cursos*') || request()->is('curso/*') || request()->is('verificar-certificado*') ? 'is-active' : '' }}">Cursos</a>
    <a href="{{ url('entidades') }}" class="cmi-top-link {{ request()->is('entidades*') || request()->is('directorio-inmobiliario*') ? 'is-active' : '' }}">Entidades</a>
    <a href="{{ url('atencion-al-cliente') }}" class="cmi-top-link {{ request()->is('atencion-al-cliente*') ? 'is-active' : '' }}">PQRSF</a>
    <a href="{{ url('glosario') }}" class="cmi-top-link is-gold {{ request()->is('glosario*') ? 'is-active' : '' }}">Glosario</a>
    <a href="{{ url('encuestas') }}" class="cmi-top-link {{ request()->is('encuestas*') ? 'is-active' : '' }}">Encuestas</a>
    <a href="{{ url('preguntas-frecuentes') }}" class="cmi-top-link is-gold {{ request()->is('preguntas-frecuentes*') ? 'is-active' : '' }}">FAQ</a>
    <span class="cmi-top-sep" aria-hidden="true"></span>
    @guest
        <a href="{{ $topSubscribeUrl }}" class="cmi-top-cta is-sub"><i class="fa fa-bell-o" aria-hidden="true"></i> Suscribirme</a>
        <a href="{{ route('register') }}" class="cmi-top-cta is-reg promoted"><i class="fa fa-user-plus" aria-hidden="true"></i> Registrarme</a>
        <a href="{{ route('login') }}" class="cmi-top-cta is-login"><i class="fa fa-sign-in" aria-hidden="true"></i> Ingresar</a>
    @else
        <a href="{{ route('backoffice.administracion.show') }}" target="_self" class="cmi-top-cta is-login">
            <i class="fa fa-tachometer" aria-hidden="true"></i>
            {{ \Illuminate\Support\Str::words(auth()->user()->name ?? 'Administrar', 1, '') }} · Panel
        </a>
    @endguest
    @yield('actions')
</div>
