<nav class="collapse navbar-collapse bs-navbar-collapse navbar-right" role="navigation">
    <ul class="nav navbar-nav black-text" style="font-size:14px !important;">
        <li class="active"><a href="{{ url('/') }}" style="font-size:14px;"><i class="fa fa-home" style="color: #79B828; margin-right: 5px;"></i>Inicio</a></li>
        <li><a href="{{ url('nosotros') }}" style="font-size:14px;"><i class="fa fa-users" style="color: #79B828; margin-right: 5px;"></i>Nosotros</a></li>
        <li class="has-child"><a href="{{ url('inmuebles') }}" style="font-size:14px;"><i class="fa fa-building" style="color: #79B828; margin-right: 5px;"></i>Inmuebles</a>
            <ul class="child-navigation">
                <li><a href="{{ url('inmuebles-en-venta') }}" style="font-size:14px;">En Venta</a></li>
                <li><a href="{{ url('inmuebles-en-arriendo') }}" style="font-size:14px;">En Arriendo</a></li>
            </ul>
        </li>
        <li class="has-child"><a href="{{ url('servicios') }}" style="font-size:14px;"><i class="fa fa-cogs" style="color: #79B828; margin-right: 5px;"></i>Servicios</a>
            <ul class="child-navigation">
                @foreach ($services as $service)
                    <li><a href="{{ url('detalle-de-servicio/'.$service->slug) }}" style="font-size:14px;">{{ $service->name }}</a></li>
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
        <li><a href="{{ url('noticias') }}" style="font-size:14px;"><i class="fa fa-newspaper-o" style="color: #79B828; margin-right: 5px;"></i>Noticias</a></li>
        <li><a href="{{ url('contactanos') }}" style="font-size:14px;"><i class="fa fa-envelope" style="color: #79B828; margin-right: 5px;"></i>Contáctanos</a></li>
        <li style="border-radius: 5px; margin-left: 5px;" class="color-yellow-background"><a href="{{ url('pagos') }}" style="color: blackgr !important;"><i class="fa fa-credit-card green-text" style="margin-right: 5px;"></i>Pagos</a></li>
    </ul>
</nav>
