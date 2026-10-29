<div class="actions">
    {{--<a href="{{ url('/') }}" class="promoted" style="color: #fff; font-size:12px;"><strong>Crear Constructora</strong></a>
    <a href="{{ url('/') }}" class="promoted" style="color: #fff; font-size:12px;"><strong>Crear Agencia</strong></a>--}}
        {{--<a href="{{ route('register') }}" class="promoted" style="font-size:14px;"><strong style="color: #E3B41C;">Registrarse</strong></a>--}}
        <a href="{{ url('glosario') }}" style="font-size:12px;"><strong style="color: white;">Glosario</strong></a>
        <a href="{{ url('preguntas-frecuentes') }}" style="font-size:12px;"><strong style="color: white;">FAQ</strong></a>
        <a href="{{ route('login') }}" style="font-size:12px;"><strong style="color: #E3B41C;">Ingresar</strong></a>
    @if (!@Auth::guest())
        <a href="{{ route('backoffice.administracion.show') }}" target="_self" style="font-size:12px;"><strong style="color: #fff;">Administrar</strong></a>
    @endif
    @yield('actions')
</div>
