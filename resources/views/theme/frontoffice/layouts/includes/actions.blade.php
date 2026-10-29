<div class="actions">
        <a href="{{ url('atencion-al-cliente') }}" style="font-size:14px;"><strong style="color: white;">PQRSF</strong></a>
        <a href="{{ url('glosario') }}" style="font-size:14px;"><strong style="color: #E3B41C;">Glosario</strong></a>
        <a href="{{ url('encuestas') }}" style="font-size:14px;"><strong style="color: white;">Encuestas</strong></a>
        <a href="{{ url('preguntas-frecuentes') }}" style="font-size:14px;"><strong style="color: #E3B41C;">FAQ</strong></a>
    @guest
    <a href="javascript:void(0)" data-toggle="modal" data-target="#introModal" style="font-size:14px;"><strong style="color: white;">Suscribirme</strong></a>
        <a href="{{ route('register') }}" class="promoted" style="font-size:14px;"><strong style="color: #E3B41C;">Registrarme</strong></a>
        <a href="{{ route('login') }}" style="font-size:14px;"><strong style="color: white;">Ingresar</strong></a>
    @else
        <a href="{{ route('backoffice.administracion.show') }}" target="_self" style="font-size:14px;"><strong style="color: white;">Administrar</strong></a>
    @endguest
    @yield('actions')
</div>
