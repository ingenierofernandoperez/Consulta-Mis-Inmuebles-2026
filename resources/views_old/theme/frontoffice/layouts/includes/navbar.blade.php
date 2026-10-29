<nav class="collapse navbar-collapse bs-navbar-collapse navbar-right" role="navigation">
    <ul class="nav navbar-nav black-text" style="font-size:15px !important;">
        <li class="active"><a href="{{ url('/') }}">Inicio</a></li>
        <li><a href="{{ url('nosotros') }}">Nosotros</a></li>
        <li class="has-child"><a href="{{ url('inmuebles') }}">Inmuebles</a>
            <ul class="child-navigation">
                <li><a href="{{ url('inmuebles-en-venta') }}">En Venta</a></li>
                <li><a href="{{ url('inmuebles-en-arriendo') }}">En Arriendo</a></li>
            </ul>
        </li>
        <li class="has-child"><a href="{{ url('servicios') }}">Servicios</a>
            <ul class="child-navigation">
                @foreach ($services as $service)
                    <li><a href="{{ url('detalle-de-servicio/'.$service->slug) }}">{{ $service->name }}</a></li>
                @endforeach
            </ul>
        </li>
        {{--<li class="has-child"><a href="{{ url('enseres') }}">Enseres</a>
            <ul class="child-navigation">
                <li><a href="{{ url('enseres-nuevos') }}">Nuevos</a></li>
                <li><a href="{{ url('enseres-usados') }}">Usados</a></li>
            </ul>
        </li>
        <li><a href="{{ url('/') }}">Profesionales</a></li>--}}
        <li><a href="{{ url('noticias') }}">Noticias</a></li>
        <li><a href="{{ url('contactanos') }}">Contáctanos</a></li>
    </ul>
</nav>
