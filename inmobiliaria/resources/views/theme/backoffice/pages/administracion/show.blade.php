@extends('theme.backoffice.layouts.administracion')

@section('title', 'Panel de Administración')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/chartist-js/chartist.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/chartist-js/chartist-plugin-tooltip.css') }}">
    <style>
        #listado-inmuebles{
           display:none;
        }
        #listado-usuarios{
           display:none;
        }
        </style>
@endsection

@section('content')
<!-- INICIO ADMINISTRADOR -->
@if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
    <div class="row vertical-modern-dashboard">
        <div class="col s12 m12 l12">
            <div class="card animate fadeLeft">
                <div class="card-content">
                    <h6 class="mb-0 mt-0 display-flex justify-content-between">Accesos Directos</h6>
                    <div class="card-content">
                        <div class="row" id="gradient-Analytics">
                            <a href="{{ route('backoffice.user.index') }}">
                                <div class="col s12 m6 l2 card-width">
                                    <div class="card row black white-text padding-4 mt-5">
                                        <div class="col s7 m7">
                                            <i class="material-icons background-round mt-5 mb-5">person</i>
                                            <p>Usuarios</p>
                                        </div>
                                        <div class="col s5 m5 right-align">
                                            <h5 class="mb-0 white-text">{{ $activeUsers->count() }}</h5>
                                            <p class="no-margin">Activos</p>
                                            <p>{{ $allUsers->count() }}&nbsp;Total</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('backoffice.property.index') }}">
                                <div class="col s12 m6 l2 card-width">
                                    <div class="card row green white-text padding-4 mt-5">
                                        <div class="col s7 m7">
                                            <i class="material-icons background-round mt-5 mb-5">home</i>
                                            <p>Inmuebles</p>
                                        </div>
                                        <div class="col s5 m5 right-align">
                                            <h5 class="mb-0 white-text">{{ $activeProperties->count() }}</h5>
                                            <p class="no-margin">Activos</p>
                                            <p>{{ $allProperties->count() }}&nbsp;Total</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('backoffice.product.index') }}">
                                <div class="col s12 m6 l2 card-width">
                                    <div class="card row red white-text padding-4 mt-5">
                                        <div class="col s7 m7">
                                            <i class="material-icons background-round mt-5 mb-5">filter_frames</i>
                                            <p>Productos</p>
                                        </div>
                                        <div class="col s5 m5 right-align">
                                            <h5 class="mb-0 white-text">{{ $activeProducts->count() }}</h5>
                                            <p class="no-margin">Activos</p>
                                            <p>{{ $allProducts->count() }}&nbsp;Total</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('backoffice.service.index') }}">
                                <div class="col s12 m6 l2 card-width">
                                    <div class="card row yellow black-text padding-4 mt-5">
                                        <div class="col s7 m7">
                                            <i class="material-icons background-round mt-5 mb-5">star</i>
                                            <p>Servicios</p>
                                        </div>
                                        <div class="col s5 m5 right-align">
                                            <h5 class="mb-0 black-text">{{ $activeServices->count() }}</h5>
                                            <p class="no-margin">Activos</p>
                                            <p>{{ $allServices->count() }}&nbsp;Total</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('backoffice.post.index') }}">
                                <div class="col s12 m6 l2 card-width">
                                    <div class="card row blue white-text padding-4 mt-5">
                                        <div class="col s7 m7">
                                            <i class="material-icons background-round mt-5 mb-5">fiber_new</i>
                                            <p>Noticias</p>
                                        </div>
                                        <div class="col s5 m5 right-align">
                                            <h5 class="mb-0 white-text">{{ $activePosts->count() }}</h5>
                                            <p class="no-margin">Activos</p>
                                            <p>{{ $allPosts->count() }}&nbsp;Total</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('backoffice.speciality.index') }}">
                                <div class="col s12 m6 l2 card-width">
                                    <div class="card row purple white-text padding-4 mt-5">
                                        <div class="col s7 m7">
                                            <i class="material-icons background-round mt-5 mb-5">accessibility</i>
                                            <p>Especialidades</p>
                                        </div>
                                        <div class="col s5 m5 right-align">
                                            <h5 class="mb-0 white-text">{{ $activeSpecialities->count() }}</h5>
                                            <p class="no-margin">Activos</p>
                                            <p>{{ $allSpecialities->count() }}&nbsp;Total</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- LISTADO DE INMUEBLES -->
    <div class="row vertical-modern-dashboard">
        <div class="col s12 m12 l12">
            <div class="card subscriber-list-card animate fadeLeft">
                <div class="card-content pb-1">
                    <div id="mostrar-inmuebles" style="cursor: pointer;"><i class="material-icons float-left">home</i><h6 class="mb-0 mt-0 display-flex justify-content-between"> Listado de Inmuebles</h6></div>
                </div>
                <table id="listado-inmuebles" class="subscription-table responsive-table highlight">
                    <thead>
                        <tr class="green-text">
                            <th>Código</th>
                            <th>Estado</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Estrato</th>
                            <th>Zona</th>
                            <th>País</th>
                            <th>Departamento</th>
                            <th>Ciudad</th>
                            <th>Barrio</th>
                            <th>Activo</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($properties as $property)
                        <tr>
                            <td><strong class="text-black">{{ $property->code }}</strong></td>
                            <td>{{ $property->status->name }}</td>
                            <td>{{ $property->category->name }}</td>
                            <td>{{ (($property->rental_price != 0)? '$'.$property->money_rental_price() : '$'.$property->money_sale_price()) }}</td>
                            <td>{{ $property->stratum->name }}</td>
                            <td>{{ $property->zone->name }}</td>
                            <td>{{ $property->country->country_name }}</td>
                            <td>{{ $property->state->state_name }}</td>
                            <td>{{ $property->city->city_name }}</td>
                            <td>{{ $property->neighborhood->neighborhood_name }}</td>
                            <td>@if($property->active == 'Si')
                                <span class="badge green lighten-5 green-text text-accent-4">Si</span>
                                @else
                                <span class="badge red lighten-5 red-text text-accent-2">No</span>
                                @endif
                            </td>
                            <td class="center-align" title="Ver inmueble"><a href="{{ route("backoffice.property.show", $property) }}"><i class="material-icons black-text">remove_red_eye</i></a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- LISTADO DE USUARIOS -->
    <div class="row vertical-modern-dashboard">
        <div class="col s12 m12 l12">
            <div class="card subscriber-list-card animate fadeLeft">
                <div class="card-content pb-1">
                    <div id="mostrar-usuarios" style="cursor: pointer;"><i class="material-icons float-left">person</i><h6 class="mb-0 mt-0 display-flex justify-content-between">Listado de Usuarios</h6></div>
                </div>
                <table id="listado-usuarios" class="subscription-table responsive-table highlight">
                    <thead>
                        <tr class="green-text">
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Documento</th>
                            <th>Dirección</th>
                            <th>País</th>
                            <th>Departamento</th>
                            <th>Ciudad</th>
                            <th>Barrio</th>
                            <th>Activo</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td><strong class="text-black">{{ $user->code }}</strong></td>
                            <td>{{ $user->fullname }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->document }}</td>
                            <td>{{ $user->fulladdress }}</td>
                            <td>{{ $user->country->country_name }}</td>
                            <td>{{ $user->state->state_name }}</td>
                            <td>{{ $user->city->city_name }}</td>
                            <td>{{ $user->neighborhood->neighborhood_name }}</td>
                            <td>@if($user->active == 'Si')
                                <span class="badge green lighten-5 green-text text-accent-4">Si</span>
                                @else
                                <span class="badge red lighten-5 red-text text-accent-2">No</span>
                                @endif
                            </td>
                            <td class="center-align" title="Ver inmueble"><a href="{{ route("backoffice.user.show", $property) }}"><i class="material-icons black-text">remove_red_eye</i></a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- FACTURACION -->
    <div class="row vertical-modern-dashboard">
        <div class="col s12 m4 l4">
            <div class="card animate fadeLeft">
                <div class="card-content">
                    <h6 class="mb-0 mt-0 display-flex justify-content-between">Saldo Actual <i class="material-icons float-right">more_vert</i>
                    </h6>
                    <p class="medium-small">Este ciclo de facturación</p>
                    <div class="current-balance-container">
                        <div id="current-balance-donut-chart" class="current-balance-shadow"></div>
                    </div>
                    <h5 class="center-align">$ 50,150.000</h5>
                    <p class="medium-small center-align">Saldo usado en este ciclo de facturación</p>
                </div>
            </div>
        </div>

        <div class="col s12 m8 l8 animate fadeRight">
            <div class="card">
                <div class="card-content">
                    <h4 class="card-title mb-0">Transacción Total <i class="material-icons float-right">more_vert</i></h4>
                    <p class="medium-small">Transacción de este mes</p>
                    <div class="total-transaction-container">
                        <div id="total-transaction-line-chart" class="total-transaction-shadow"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- VENTA DE BIENVENIDA -->
    <div id="intro">
        <div class="row">
            <div class="col s12">
                <div id="img-modal" class="modal white">
                    <div class="modal-content">
                        <div class="bg-img-div"></div>
                        <p class="modal-header right modal-close">
                            {{ __('Cerrar') }} <span class="right"><i class="material-icons right-align">clear</i></span>
                        </p>
                        <div class="carousel carousel-slider center intro-carousel">
                            <div class="carousel-fixed-item center middle-indicator">
                                <div class="left">
                                    <button class="movePrevCarousel middle-indicator-text btn btn-flat white-text waves-effect waves-light btn-prev" style="background-color:black;">
                                        <i class="material-icons">navigate_before</i> <span class="hide-on-small-only">Anterior</span>
                                    </button>
                                </div>
                                <div class="right">
                                    <button class=" moveNextCarousel middle-indicator-text btn btn-flat white-text waves-effect waves-light btn-next" style="background-color:black;">
                                        <span class="hide-on-small-only">Siguiente</span> <i class="material-icons">navigate_next</i>
                                    </button>
                                </div>
                            </div>
                            <div class="carousel-item slide-1">
                                <img src="{{ url('images/agencies/long_logo/'.$cmi->long_logo) }}" style="width:auto; height:150px;" alt="{{ config('app.name', 'Consulta Mis Inmuebles | Tu nuevo comienzo, empieza hoy!') }}" class="responsive-img animated fadeInUp slide-1-img" />
                                <h5 class="intro-step-title mt-7 center animated fadeInUp" style="color:black;">Bienvenid{{ (($user->gender_id != 1)? 'o' : 'a') }}, {{ $userLogued->fullname }}<br />a nuestro Sistema&nbsp;Integral&nbsp;Inmobiliario<br />{{ $cmi->name }}</h5>
                                <p class="intro-step-text mt-5 animated fadeInUp">"{{ $cmi->slogan }}"
                                Lo primero de nosotros que seguro te sorprenderá es la manera más fácil para crecer como agencia, agente, constructora o profesional independiente en áreas relacionadas.
                                <br /><br />En <strong>{{ $cmi->name }}</strong> estarás a cargo de tus inmuebles para comercializarlos fácilmente.</p>
                            </div>
                            <div class="carousel-item slide-2">
                                <img src="{{ asset('assets/backoffice/images/gallery/intro-features.png') }}" alt="" class="responsive-img slide-2-img">
                                <h5 class="intro-step-title mt-7 center">Example Request Information</h5>
                                <p class="intro-step-text mt-5">Lorem ipsum dolor sit amet consectetur,
                                    adipisicing elit.
                                    Aperiam deserunt nulla
                                    repudiandae odit quisquam incidunt, maxime explicabo.</p>
                                <div class="row">
                                    <div class="col s6">
                                        <div class="input-field">
                                            <label for="name">Nombres</label>
                                            <input placeholder="Nombres" id="name" type="text" class="validate">
                                        </div>
                                    </div>
                                    <div class="col s6">
                                        <div class="input-field">
                                            <select>
                                                <option value="" disabled selected>Choose your option</option>
                                                <option value="1">Option 1</option>
                                                <option value="2">Option 2</option>
                                                <option value="3">Option 3</option>
                                            </select>
                                            <label>Materialize Select</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item slide-3">
                                <img src="{{ asset('assets/backoffice/images/gallery/intro-app.png') }}" alt="" class="responsive-img slide-1-img">
                                <h5 class="intro-step-title mt-7 center">Showcase App Features</h5>
                                <div class="row">
                                    <div class="col m5 offset-m1 s12">
                                        <ul class="feature-list left-align">
                                            <li><i class="material-icons">check</i> Email Application</li>
                                            <li><i class="material-icons">check</i> Chat Application</li>
                                            <li><i class="material-icons">check</i> Todo Application</li>
                                        </ul>
                                    </div>
                                    <div class="col m6 s12">
                                        <ul class="feature-list left-align">
                                            <li><i class="material-icons">check</i>Contacts Application</li>
                                            <li><i class="material-icons">check</i>Full Calendar</li>
                                            <li><i class="material-icons">check</i> Ecommerce Application</li>
                                        </ul>
                                    </div>
                                    <div class="row">
                                        <div class="col s12 center">
                                            <button class="get-started btn waves-effect waves-light gradient-45deg-green-deep-orange mt-3 modal-close">Empieza administrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- FIN ADMINISTRADOR -->
<!-- INICIO VISITANTE -->
@elseif(auth()->check() && auth()->user()->has_role(config('app.visitante_role')))
<div id="intro">
    <div class="row">
        <div class="col s12">
            <div id="img-modal" class="modal white">
                <div class="modal-content">
                    <div class="bg-img-div"></div>
                    <p class="modal-header right modal-close">
                        {{ __('Cerrar') }} <span class="right"><i class="material-icons right-align">clear</i></span>
                    </p>
                    <div class="carousel carousel-slider center intro-carousel">
                        <div class="carousel-fixed-item center middle-indicator">
                            <div class="left">
                                <button class="movePrevCarousel middle-indicator-text btn btn-flat white-text waves-effect waves-light btn-prev" style="background-color:black;">
                                    <i class="material-icons">navigate_before</i> <span class="hide-on-small-only">Anterior</span>
                                </button>
                            </div>
                            <div class="right">
                                <button class=" moveNextCarousel middle-indicator-text btn btn-flat white-text waves-effect waves-light btn-next" style="background-color:black;">
                                    <span class="hide-on-small-only">Siguiente</span> <i class="material-icons">navigate_next</i>
                                </button>
                            </div>
                        </div>
                        <div class="carousel-item slide-1">
                            <img src="{{ url('images/agencies/long_logo/'.$cmi->long_logo) }}" style="width:auto; height:150px;" alt="{{ config('app.name', 'Consulta Mis Inmuebles | Tu nuevo comienzo, empieza hoy!') }}" class="responsive-img animated fadeInUp slide-1-img" />
                            <h5 class="intro-step-title mt-7 center animated fadeInUp" style="color:black;">Bienvenid{{ (($user->gender_id != 1)? 'o' : 'a') }}, {{ 'visitante '.$userLogued->fullname }}<br />a nuestro Sistema&nbsp;Integral&nbsp;Inmobiliario<br />{{ $cmi->name }}</h5>
                            <p class="intro-step-text mt-5 animated fadeInUp">Estamos muy contentos que te hayas registrado en nuestro sitio web!
                            <br /><br />En <strong>{{ $cmi->name }}</strong> estarás a cargo de tus inmuebles para comercializarlos fácilmente.</p>
                        </div>
                        <div class="carousel-item slide-2">
                            <img src="{{ asset('assets/backoffice/images/gallery/intro-features.png') }}" alt="" class="responsive-img slide-2-img">
                            <h5 class="intro-step-title mt-7 center">Example Request Information</h5>
                            <p class="intro-step-text mt-5">Lorem ipsum dolor sit amet consectetur,
                                adipisicing elit.
                                Aperiam deserunt nulla
                                repudiandae odit quisquam incidunt, maxime explicabo.</p>
                            <div class="row">
                                <div class="col s6">
                                    <div class="input-field">
                                        <label for="name">Nombres</label>
                                        <input placeholder="Nombres" id="name" type="text" class="validate">
                                    </div>
                                </div>
                                <div class="col s6">
                                    <div class="input-field">
                                        <select>
                                            <option value="" disabled selected>Choose your option</option>
                                            <option value="1">Option 1</option>
                                            <option value="2">Option 2</option>
                                            <option value="3">Option 3</option>
                                        </select>
                                        <label>Materialize Select</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item slide-3">
                            <img src="{{ asset('assets/backoffice/images/gallery/intro-app.png') }}" alt="" class="responsive-img slide-1-img">
                            <h5 class="intro-step-title mt-7 center">Showcase App Features</h5>
                            <div class="row">
                                <div class="col m5 offset-m1 s12">
                                    <ul class="feature-list left-align">
                                        <li><i class="material-icons">check</i> Email Application</li>
                                        <li><i class="material-icons">check</i> Chat Application</li>
                                        <li><i class="material-icons">check</i> Todo Application</li>
                                    </ul>
                                </div>
                                <div class="col m6 s12">
                                    <ul class="feature-list left-align">
                                        <li><i class="material-icons">check</i>Contacts Application</li>
                                        <li><i class="material-icons">check</i>Full Calendar</li>
                                        <li><i class="material-icons">check</i> Ecommerce Application</li>
                                    </ul>
                                </div>
                                <div class="row">
                                    <div class="col s12 center">
                                        <button class="get-started btn waves-effect waves-light gradient-45deg-green-deep-orange mt-3 modal-close">Empieza administrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FIN VISITANTE -->
@endif
@endsection

@section('foot')
    <script type="text/javascript"src="{{ asset('assets/backoffice/vendors/chartjs/chart.min.js') }}"></script>
    <script type="text/javascript"src="{{ asset('assets/backoffice/vendors/chartist-js/chartist.min.js') }}"></script>
    <script type="text/javascript"src="{{ asset('assets/backoffice/vendors/chartist-js/chartist-plugin-tooltip.js') }}"></script>
    <script type="text/javascript"src="{{ asset('assets/backoffice/vendors/chartist-js/chartist-plugin-fill-donut.min.js') }}"></script>
    <script>
        $('#mostrar-inmuebles').click(function(){
            $('#listado-inmuebles').toggle(1000);
        });
        $('#mostrar-usuarios').click(function(){
            $('#listado-usuarios').toggle(1000);
        });
        </script>
@endsection
