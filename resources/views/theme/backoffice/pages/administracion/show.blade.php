@extends('theme.backoffice.layouts.administracion')

@section('title', 'Panel de Administración')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/chartist-js/chartist.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/chartist-js/chartist-plugin-tooltip.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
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
    <!-- ESTADISTICAS DE GOOGLE ANALYTICS -->
    <div class="row">
        <div class="col s12 m12">
            <h5 class="mb-3">Google Analytics 4 (Últimos 30 días)</h5>
        </div>
        <div class="col s6 m4 l2 offset-l1">
            <div class="card padding-4 animate fadeLeft" style="padding: 15px; background: #e3f2fd;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons mt-5 mb-5 blue-text" style="font-size: 3rem;">groups</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0 blue-text" style="font-weight: bold;">{{ number_format($gaStats['activeUsers'] ?? 0) }}</h5>
                        <p class="no-margin blue-text text-darken-2" style="font-size: 11px;">Usuarios Activos</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s6 m4 l2">
            <div class="card padding-4 animate fadeUp" style="padding: 15px; background: #e8f5e9;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons mt-5 mb-5 green-text" style="font-size: 3rem;">timeline</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0 green-text" style="font-weight: bold;">{{ number_format($gaStats['sessions'] ?? 0) }}</h5>
                        <p class="no-margin green-text text-darken-2" style="font-size: 11px;">Visitas Totales</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s6 m4 l2">
            <div class="card padding-4 animate fadeRight" style="padding: 15px; background: #fff3e0;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons mt-5 mb-5 orange-text" style="font-size: 3rem;">visibility</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0 orange-text" style="font-weight: bold;">{{ number_format($gaStats['pageViews'] ?? 0) }}</h5>
                        <p class="no-margin orange-text text-darken-2" style="font-size: 11px;">Vistas Páginas</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s6 m6 l2">
            <div class="card padding-4 animate fadeLeft" style="padding: 15px; background: #f3e5f5;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons mt-5 mb-5 purple-text" style="font-size: 3rem;">timer</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0 purple-text" style="font-weight: bold;">
                            @php
                                $seconds = $gaStats['averageSessionDuration'] ?? 0;
                                echo gmdate("i:s", (int)$seconds);
                            @endphp
                        </h5>
                        <p class="no-margin purple-text text-darken-2" style="font-size: 11px;">Tiempo Medio</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s12 m6 l2">
            <div class="card padding-4 animate fadeRight" style="padding: 15px; background: #ffebee;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons mt-5 mb-5 red-text" style="font-size: 3rem;">touch_app</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0 red-text" style="font-weight: bold;">{{ number_format(($gaStats['engagementRate'] ?? 0) * 100, 1) }}%</h5>
                        <p class="no-margin red-text text-darken-2" style="font-size: 11px;">Interacción</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INMUEBLES MAS VISITADOS (GA4) -->
    <div class="row vertical-modern-dashboard">
        <div class="col s12 m12 l12">
            <div class="card animate fadeUp" style="background: #ffffff;">
                <div class="card-content pb-1">
                    <div style="cursor: pointer;"><i class="material-icons float-left">star</i><h6 class="mb-0 mt-0 display-flex justify-content-between"> Todas las Páginas Más Visitadas (Desde el inicio)</h6></div>
                </div>
                <table id="ga-pages-table" class="responsive-table highlight" style="background-color: #f5f5f5;">
                    <thead>
                        <tr class="black-text">
                            <th>Título de la Página</th>
                            <th>Ruta</th>
                            <th class="center-align">Vistas (GA4)</th>
                            <th class="center-align">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($gaTopPages) && count($gaTopPages) > 0)
                            @foreach ($gaTopPages as $page)
                            <tr>
                                <td><strong class="black-text">{{ str_replace(' - Consulta Mis Inmuebles', '', $page['title']) }}</strong></td>
                                <td><a href="{{ url($page['path']) }}" target="_blank" class="blue-text" title="{{ $page['path'] }}">{{ \Illuminate\Support\Str::limit($page['path'], 45) }}</a></td>
                                <td class="center-align">
                                    <span class="badge black-text" style="background-color: #ffffff; font-size: 1.1em; padding: 4px 10px;">{{ number_format($page['views']) }}</span>
                                </td>
                                <td class="center-align" title="Ver página"><a href="{{ url($page['path']) }}" target="_blank"><i class="material-icons black-text">open_in_new</i></a></td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="center-align">No hay datos de Google Analytics disponibles o faltan credenciales.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- NUEVAS ESTADISTICAS GA4 -->
    <div class="row vertical-modern-dashboard">
        <!-- Dispositivos -->
        <div class="col s12 m4 l4 animate fadeLeft">
            <div class="card">
                <div class="card-content">
                    <h4 class="card-title mb-0 black-text">Dispositivos (GA4)</h4>
                    <p class="medium-small black-text">Sesiones por dispositivo</p>
                    <div style="position: relative; height:300px; width:100%; margin-top:20px;">
                        <canvas id="gaDeviceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fuentes de Trafico -->
        <div class="col s12 m4 l4 animate fadeUp">
            <div class="card" style="background: #ffffff; min-height: 400px;">
                <div class="card-content pb-1">
                    <h4 class="card-title mb-0 black-text">Top Fuentes de Tráfico</h4>
                </div>
                <table class="responsive-table highlight" style="background-color: #f5f5f5;">
                    <thead>
                        <tr class="black-text">
                            <th>Fuente / Medio</th>
                            <th class="center-align">Sesiones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($gaTrafficSources) && count($gaTrafficSources) > 0)
                            @foreach ($gaTrafficSources as $source)
                            <tr>
                                <td><strong class="black-text">{{ $source['source'] }}</strong></td>
                                <td class="center-align"><span class="badge black-text" style="background-color: #ffffff; font-size: 1.1em; padding: 4px 10px;">{{ number_format($source['sessions']) }}</span></td>
                            </tr>
                            @endforeach
                        @else
                            <tr><td colspan="2" class="center-align">Sin datos</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paises -->
        <div class="col s12 m4 l4 animate fadeRight">
            <div class="card" style="background: #ffffff; min-height: 400px;">
                <div class="card-content pb-1">
                    <h4 class="card-title mb-0 black-text">Top Países</h4>
                </div>
                <table class="responsive-table highlight" style="background-color: #f5f5f5;">
                    <thead>
                        <tr class="black-text">
                            <th>País</th>
                            <th class="center-align">Sesiones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($gaTopCountries) && count($gaTopCountries) > 0)
                            @foreach ($gaTopCountries as $country)
                            <tr>
                                <td><strong class="black-text">{{ $country['country'] }}</strong></td>
                                <td class="center-align"><span class="badge black-text" style="background-color: #ffffff; font-size: 1.1em; padding: 4px 10px;">{{ number_format($country['sessions']) }}</span></td>
                            </tr>
                            @endforeach
                        @else
                            <tr><td colspan="2" class="center-align">Sin datos</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- LISTADO DE INMUEBLES -->
    <div class="row vertical-modern-dashboard">
        <div class="col s12 m12 l12">
            <div class="card animate fadeLeft">
                <div class="card-content pb-1">
                    <div id="mostrar-inmuebles" style="cursor: pointer;"><i class="material-icons float-left">home</i><h6 class="mb-0 mt-0 display-flex justify-content-between"> Listado de Inmuebles</h6></div>
                </div>
                <table id="listado-inmuebles" class="responsive-table highlight" style="background-color: #f5f5f5;">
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
            <div class="card animate fadeLeft">
                <div class="card-content pb-1">
                    <div id="mostrar-usuarios" style="cursor: pointer;"><i class="material-icons float-left">person</i><h6 class="mb-0 mt-0 display-flex justify-content-between">Listado de Usuarios</h6></div>
                </div>
                <table id="listado-usuarios" class="responsive-table highlight" style="background-color: #f5f5f5;">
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
    <!-- ESTADISTICAS DE INMUEBLES -->
    <div class="row">
        <div class="col s12 m3">
            <div class="card padding-4 animate fadeLeft" style="padding: 15px;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons background-round mt-5 mb-5 gradient-45deg-purple-amber gradient-shadow white-text" style="padding: 10px; border-radius: 50%;">home</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0" style="font-weight: bold;">{{ $totalProperties }}</h5>
                        <p class="no-margin" style="font-size: 12px;">Total Inmuebles</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s12 m3">
            <div class="card padding-4 animate fadeLeft" style="padding: 15px;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons background-round mt-5 mb-5 gradient-45deg-green-teal gradient-shadow white-text" style="padding: 10px; border-radius: 50%;">check_circle</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0" style="font-weight: bold;">{{ $totalActiveProperties }}</h5>
                        <p class="no-margin" style="font-size: 12px;">Activos</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s12 m3">
            <div class="card padding-4 animate fadeRight" style="padding: 15px;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons background-round mt-5 mb-5 gradient-45deg-indigo-light-blue gradient-shadow white-text" style="padding: 10px; border-radius: 50%;">monetization_on</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0" style="font-weight: bold;">{{ $totalVenta }}</h5>
                        <p class="no-margin" style="font-size: 12px;">En Venta</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col s12 m3">
            <div class="card padding-4 animate fadeRight" style="padding: 15px;">
                <div class="row" style="margin-bottom: 0;">
                    <div class="col s5 m5"><i class="material-icons background-round mt-5 mb-5 gradient-45deg-red-pink gradient-shadow white-text" style="padding: 10px; border-radius: 50%;">vpn_key</i></div>
                    <div class="col s7 m7 right-align">
                        <h5 class="mb-0" style="font-weight: bold;">{{ $totalArriendo }}</h5>
                        <p class="no-margin" style="font-size: 12px;">En Arriendo</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRAFICOS DE INMUEBLES -->
    <div class="row vertical-modern-dashboard">
        <!-- Gráfico por Categoría (Barras) -->
        <div class="col s12 m8 l8 animate fadeLeft">
            <div class="card">
                <div class="card-content">
                    <h4 class="card-title mb-0">Inmuebles por Categoría</h4>
                    <p class="medium-small">Distribución de inmuebles registrados</p>
                    <div style="position: relative; height:300px; width:100%; margin-top:20px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico por Estado (Dona) -->
        <div class="col s12 m4 l4 animate fadeRight">
            <div class="card">
                <div class="card-content">
                    <h4 class="card-title mb-0">Inmuebles por Estado</h4>
                    <p class="medium-small">Proporción de Venta, Arriendo, etc.</p>
                    <div style="position: relative; height:300px; width:100%; margin-top:20px;">
                        <canvas id="statusChart"></canvas>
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
    <script src="{{ asset('assets/backoffice/vendors/chartist-js/chartist-plugin-fill-donut.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script>
        // Data passed from controller
        var statusLabels = {!! $statusLabels !!};
        var statusData = {!! $statusData !!};
        var categoryLabels = {!! $categoryLabels !!};
        var categoryData = {!! $categoryData !!};

        // Render Category Bar Chart
        var ctxCategory = document.getElementById('categoryChart').getContext('2d');
        var categoryChart = new Chart(ctxCategory, {
            type: 'bar',
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: 'Cantidad de Inmuebles',
                    data: categoryData,
                    backgroundColor: 'rgba(76, 175, 80, 0.7)',
                    borderColor: 'rgba(76, 175, 80, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            stepSize: 1
                        }
                    }]
                }
            }
        });

        // Render Status Doughnut Chart
        var ctxStatus = document.getElementById('statusChart').getContext('2d');
        var statusChart = new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: [
                        '#4CAF50', // Verde
                        '#FF9800', // Naranja
                        '#2196F3', // Azul
                        '#F44336', // Rojo
                        '#9C27B0'  // Morado
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 70,
                legend: {
                    position: 'bottom'
                }
            }
        });

        $('#mostrar-inmuebles').click(function(){
            $('#listado-inmuebles').toggle(1000);
        });
        $('#mostrar-usuarios').click(function(){
            $('#listado-usuarios').toggle(1000);
        });

        // DataTable for GA4 Pages
        $(document).ready(function() {
            if ($.fn.DataTable) {
                $('#ga-pages-table').DataTable({
                    "pageLength": 15,
                    "lengthChange": false,
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
                    },
                    "order": [[ 2, "desc" ]] // Order by views descending
                });
            }
        });

        // GA4 Additional Charts
        var gaDeviceLabels = {!! isset($gaDeviceLabels) ? $gaDeviceLabels : '[]' !!};
        var gaDeviceData = {!! isset($gaDeviceData) ? $gaDeviceData : '[]' !!};

        if (gaDeviceLabels.length > 0) {
            var ctxGaDevice = document.getElementById('gaDeviceChart').getContext('2d');
            new Chart(ctxGaDevice, {
                type: 'doughnut',
                data: {
                    labels: gaDeviceLabels,
                    datasets: [{
                        data: gaDeviceData,
                        backgroundColor: ['#2196F3', '#FF9800', '#4CAF50', '#9C27B0'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 70,
                    legend: { position: 'bottom' }
                }
            });
        }
    </script>
@endsection
