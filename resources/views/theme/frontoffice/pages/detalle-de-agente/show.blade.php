<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>Agente Inmobiliario {{ $inmueble->agent->fullname.' - '.config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Técnico Laboral por Competencias en Avalúos, Diplomado en Gestión de Agencia Inmobiliaria,
    Diplomado en Derecho Inmobiliario, Diplomado en Avalúos Urbanos, Diplomado en Avalúos Rurales, Diplomado en Avalúos de Edificaciones de Conservación
    Arqueológicas, Monumentos Históricos y Obras de Arte, Diplomado en Interventorías de Obras y Proyectos Civiles,
    Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia, Seminario en Propiedades Horizontales,
    40 Congreso Nacional de Avalúos y Propiedad Horizontal, Certificado de Arrendamiento - Seguros Mundial,
    Certificado de Asistencia - 3er Congreso Legal Inmobiliario, Certificado de Asistencia - 4er Congreso Legal Inmobiliario,
    Diplomado en Administración de Propiedad Horizontal"/>
    <meta name="keywords" content="{{ $inmueble->status->name.' '.$inmueble->category->name.' en el Barrio '.$inmueble->neighborhood->neighborhood_name.' de '.$inmueble->city->city_name.' - '.$inmueble->state->state_name.' en '.$inmueble->country->country_name }}"/>
    <meta name="subject" content="{{ $inmueble->agent->fullname.' - '.config('app.name') }}"/>
    <meta name="site_title" content="{{ $inmueble->agent->fullname.' - '.config('app.name') }}"/>
    <meta property="og:image" content="{{ url('/images/users/photos/'.$inmueble->agent->photo )}}"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_ES"/>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $inmueble->agent->fullname.' - '.config('app.name') }}"/>
    <meta property="og:description" content="Técnico Laboral por Competencias en Avalúos, Diplomado en Gestión de Agencia Inmobiliaria,
    Diplomado en Derecho Inmobiliario, Diplomado en Avalúos Urbanos, Diplomado en Avalúos Rurales, Diplomado en Avalúos de Edificaciones de Conservación
    Arqueológicas, Monumentos Históricos y Obras de Arte, Diplomado en Interventorías de Obras y Proyectos Civiles,
    Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia, Seminario en Propiedades Horizontales,
    40 Congreso Nacional de Avalúos y Propiedad Horizontal, Certificado de Arrendamiento - Seguros Mundial,
    Certificado de Asistencia - 3er Congreso Legal Inmobiliario, Certificado de Asistencia - 4er Congreso Legal Inmobiliario,
    Diplomado en Administración de Propiedad Horizontal"/>
    <meta property="og:url" content="{{ url('detalle-de-agente', $inmueble->agent->slug) }}"/>
    <meta property="og:type" content="website"/>
    <meta property="og:image:width" content="512"/>
    <meta property="og:image:height" content="512"/>
    <meta property="og:image:type" content="image/jpeg"/>
    <meta property="article:author" content="{{ $inmueble->agent->fullname }}"/>
    <meta name="author" content="Ingeniero Fernando Pérez"/>
    <meta name="creator" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com"/>
    <meta name="designer" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com"/>
    <meta name="copyright" content="Ingeniero Fernando Pérez"/>
    <meta name="distribution" content="global"/>
    <meta name="resource-type" content="document"/>
    <meta name="audience" content="all"/>
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta http-equiv="cache-control" content="no-cache"/>
    <meta name="google-signin-scope" content="profile email"/>
    <meta name="revisit-after" content="2 days"/>
    <meta name="rating" content="General"/>
    <meta name="language" content="es"/>
    <meta name="apple-mobile-web-app-capable" content="yes"/>
    <meta name="google" content="translate"/>
    <meta name="classification" content="Business"/>
    <meta property="article:author" content="{{ $inmueble->agent->fullname }}"/>
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles"/>
    <meta property="article:published_time" content="{{ $inmueble->agent->created_at }}"/>
    <meta property="article:modified_time" content="{{ $inmueble->agent->updated_at }}"/>
    <meta property="og:description" content="{{ $inmueble->agent->fullname.': '.config('app.name') }}"/>
    <meta name="theme-color" content="#6EB04F"/>
    <meta name="brand_video_player_color" content="#6EB04F"/>
    <meta name="googlebot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
    <link rel="canonical" href="{{ url('detalle-de-agente', $inmueble->agent->slug) }}"/>
    {{--
        <meta name="description" content="{{ $inmueble->description }}"/>
        <meta name="keywords" content="{{ $inmueble->status->name.' '.$inmueble->category->name.' en el Barrio '.$inmueble->neighborhood->neighborhood_name.' de '.$inmueble->city->city_name.' - '.$inmueble->state->state_name.' en '.$inmueble->country->country_name }}"/>
        <meta name="subject" content="{{ $inmueble->title }}"/>
        <meta name="site_title" content="{{ $inmueble->title.' - '.config('app.name') }}"/>
        <meta name="author" content="Ingeniero Fernando Pérez"/>
        <meta name="creator" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com"/>
        <meta name="designer" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com"/>
        <meta name="copyright" content="Ingeniero Fernando Pérez"/>
        <meta name="distribution" content="global"/>
        <meta name="resource-type" content="document"/>
        <meta name="audience" content="all"/>
        <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
        <meta http-equiv="cache-control" content="no-cache"/>
        <meta name="google-signin-scope" content="profile email"/>
        <meta name="revisit-after" content="2 days"/>
        <meta name="rating" content="General"/>
        <meta name="language" content="es"/>
        <meta name="apple-mobile-web-app-capable" content="yes"/>
        <meta name="google" content="translate"/>
        <meta name="classification" content="Business"/>
        <meta name="geo.placename" content="{{ $inmueble->city->city_name }}"/>
        <meta name="ICBM" content="{{ $inmueble->latitude.', '.$inmueble->longitude }}"/>
        <meta name="geo.position" content="{{ $inmueble->latitude.';'.$inmueble->longitude }}"/>
        <meta name="DC.title" content="Geo Tag Validator"/>
        <meta property="fb:app_id" content="131647651863800"/>
        <meta property="og:locale" content="es_ES"/>
        <meta property="og:type" content="website"/>
        <meta property="og:site_name" content="{{ config('app.name') }}"/>
        <meta property="og:title" content="{{ $inmueble->title }}"/>
        <meta property="og:description" content="{{ $inmueble->description }}"/>
        <meta property="og:url" content="{{ url('detalle-de-inmueble', $inmueble) }}"/>
        <meta property="og:type" content="website"/>
        <meta property="og:image" content="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}"/>
        <meta property="og:image:width" content="400"/>
        <meta property="og:image:height" content="200"/>
        <meta property="og:image:type" content="image/jpeg"/>
        <meta property="article:author" content="{{ $inmueble->agent->fullname }}"/>
        <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles"/>
        <meta property="article:published_time" content="{{ $inmueble->created_at }}"/>
        <meta property="article:modified_time" content="{{ $inmueble->updated_at }}"/>
        <meta property="og:description" content="{{ $inmueble->title.': '.$inmueble->description }}"/>
        <meta name="theme-color" content="#6EB04F"/>
        <meta name="brand_video_player_color" content="#6EB04F"/>
        <meta name="googlebot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
        <meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
        <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
        <meta name="meta-category" content="{{ $inmueble->status->name.' '.$inmueble->category->name }}"/>
        <meta name="twitter:card" content="summary_large_image"/>
        <meta name="twitter:title" content="{{ $inmueble->title }}"/>
        <meta name="twitter:description" content="{{ $inmueble->description }}"/>
        <meta name="twitter:image" content="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" />
        <meta name="twitter:creator" content="@InmueblesCMI"/>
        <meta name="twitter:site" content="@InmueblesCMI"/>
        <meta name="twitter:label1" content="Publicado por"/>
        <meta name="twitter:data1" content="{{ $inmueble->agent->fullname }}"/>
        <meta name="twitter:label2" content="{{ $inmueble->title }}"/>
        <meta name="twitter:data2" content="3 minutos"/>
        <link rel="canonical" href="{{ url('detalle-de-inmueble', $inmueble) }}"/>
    --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
     crossorigin="anonymous"></script>
    @include('theme.frontoffice.layouts.includes.head')
    <style>
        .zoom {
            -webkit-transition: all 0.40s ease-in-out;
            -moz-transition: all 0.40s ease-in-out;
            transition: all 0.40s ease-in-out;
            cursor: -webkit-zoom-in;
            cursor: -moz-zoom-in;
            cursor: zoom-in;
            }
            .zoom:hover,
            .zoom:active,
            .zoom:focus {
            /**adjust scale to desired size,
            add browser prefixes**/
            -ms-transform: scale(9.0);
            -moz-transform: scale(9.0);
            -webkit-transform: scale(9.0);
            -o-transform: scale(9.0);
            transform: scale(9.0);
            position:relative;
            z-index:100;
        }
    </style>
</head>
<body class="page-sub-page page-agent-detail" id="page-top">
<div class="wrapper">
    <div class="navigation">
        <div class="secondary-navigation" style="background-color: #000000;">
            <div class="container">
                <div class="contact">
                    @include('theme.frontoffice.layouts.includes.contact')
                </div>
                <div class="user-area">
                    @include('theme.frontoffice.layouts.includes.actions')
                    @include('theme.frontoffice.layouts.includes.language-bar')
                </div>
            </div>
        </div>
        <div class="container">
            @include('theme.frontoffice.layouts.includes.header')
        </div>
    </div>
    <div id="page-content">
        {{--<div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li class="active green-text">Detalle de Inmueble con Código {{ $inmueble->code }}</li>
            </ol>
        </div>--}}
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-sm-9">
                    <section id="agent-detail">
                        <header><h1 class="green-text">Agente Inmobiliario {{ $inmueble->agent->fullname }}</h1></header>
                        <section id="agent-info">
                            <div class="row">
                                <div class="col-md-3 col-sm-3">
                                    <figure class="agent-image"><img alt="" src="{{ url('/images/users/photos/'.$inmueble->agent->photo )}}"></figure>
                                </div><!-- /.col-md-3 -->
                                <div class="col-md-5 col-sm-5">
                                    <h3><strong>Información de Contácto</strong></h3>
                                    <dl>
                                        <dt>Celular:</dt>
                                        <dd>{{ $inmueble->agent->phone_two }}</dd>
                                        <dt>Email:</dt>
                                        <dd><a href="mailto:{{ $inmueble->agent->email_two }}">{{ $inmueble->agent->email_two }}</a></dd>
                                        <dt>TikTok:</dt>
                                        <dd><a href="https://tiktok.com/@consultamisinmuebles" class="fa fa-tiktok btn btn-grey-dark">@consultamisinmuebles</a></dd>
                                    </dl>
                                </div><!-- /.col-md-5 -->
                                <div class="col-md-4 col-sm-4">
                                    <h3><strong>Mi Frase Celebre</strong></h3>
                                    <p>"<i>{{ $inmueble->agent->description }}</i>"</p>
                                </div><!-- /.col-md-4 -->
                            </div><!-- /.row -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-5 col-sm-offset-3 col-sm-5">
                                    <h3><strong>Agencia Inmobiliaria</strong></h3>
                                    <a href="{{ url('/contactanos') }}" class="agency-logo"><img alt="" src="{{ url('/images/agencies/long_logo/901575056-8.png')}}"></a>
                                </div><!-- /.col-md-5 -->
                                <div class="col-md-4 col-sm-4">
                                    <h3><strong>Mis Perfiles de Redes Sociales</strong></h3>
                                    <div class="agent-social">
                                        <a href="https://www.youtube.com/@consultamisinmuebles" class="fa fa-youtube btn btn-grey-dark"></a>
                                        <a href="https://facebook.com/consultamisinmuebles" class="fa fa-facebook btn btn-grey-dark"></a>
                                        <a href="https://instagram.com/consultamisinmuebles" class="fa fa-instagram btn btn-grey-dark"></a>
                                    </div>
                                </div><!-- /.col-md-4 -->
                            </div><!-- /.row -->
                        </section><!-- /#agent-info -->
                         @if (Request::url() == 'https://consultamisinmuebles.com/detalle-de-agente/fernando-a-perez-a')
                        <hr class="thick">
                        <section id="about-us" class="center">
                            <aside>
                                <header><h2 class="green-text">Mi Formación</h2></header>
                                <table class="table table-responsive table-striped" class="center" style="width:100% !important; vertical-align:middle !important; text-align:center !important;">
                                    <thead>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="col" class="center" style="vertical-align:middle !important; width:1% !important;"><h4 class="black-text">#</h4></th>
                                        <th scope="col" class="center" style="vertical-align:middle !important; width:40% !important;"><h4 class="black-text">Estudio</h4></th>
                                        <th scope="col" class="center" style="vertical-align:middle !important; width:5% !important;"><h4 class="black-text">Diploma</h4></th>
                                        <th scope="col" class="center" style="vertical-align:middle !important; width:20% !important;"><h4 class="black-text">Entidad</h4></th>
                                        <th scope="col" class="center" style="vertical-align:middle !important; width:10% !important;"><h4 class="black-text">Fecha</h4></th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">1</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Técnico Laboral por Competencias en Avalúos</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="Técnico Laboral por Competencias en Avalúos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/tecnico-laboral-por-competencias-en-avaluos.jpg') }}"
                                            title="Técnico Laboral por Competencias en Avalúos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Corporación Tecnológica Empresarial</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">29-07-2023</td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">2</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Diplomado en Gestión de Agencia Inmobiliaria</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="Diplomado en Gestión de Agencia Inmobiliaria - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/gestion-de-agencia-inmobiliaria.jpg') }}"
                                            title="Diplomado en Gestión de Agencia Inmobiliaria - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">U Edutin Academyc</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">08-04-2022</h4></td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">3</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Diplomado en Derecho Inmobiliario</h4></td>
                                        <td class="center" style="vertical-align:middle !important;"><img class="center thumbnail zoom"
                                            alt="Diplomado en Derecho Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/derecho-inmobiliario.jpg') }}"
                                            title="Diplomado en Derecho Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Corporación Tecnológica Empresarial</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">29-07-2023</h4></td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">4</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Diplomado en Avalúos Urbanos</h4></td>
                                        <td class="center" style="vertical-align:middle !important;"><img class="center thumbnail zoom"
                                            alt="Diplomado en Avalúos Urbanos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/avaluos-urbanos.jpg') }}"
                                            title="Diplomado en Avalúos Urbanos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Corporación Tecnológica Empresarial</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">29-07-2023</h4></td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">5</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Diplomado en Avalúos Rurales</h4></td>
                                        <td class="center" style="vertical-align:middle !important;"><img class="center thumbnail zoom"
                                            alt="Diplomado en Avalúos Rurales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/avaluos-rurales.jpg') }}"
                                            title="Diplomado en Avalúos Rurales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Corporación Tecnológica Empresarial</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">29-07-2023</h4></td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">6</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Diplomado en Avalúos de Edificaciones de Conservación<br />Arqueológicas, Monumentos Históricos y Obras de Arte</h4></td>
                                        <td class="center" style="vertical-align:middle !important;"><img class="center thumbnail zoom"
                                            alt="Diplomado en Avalúos de Edificaciones de Conservación Arqueológicas, Monumentos Históricos y Obras de Arte - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/avaluos-edificaciones-arqueologicas.jpg') }}"
                                            title="Diplomado en Avalúos de Edificaciones de Conservación Arqueológicas, Monumentos Históricos y Obras de Arte - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Corporación Tecnológica Empresarial</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">29-07-2023</h4></td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">7</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Diplomado en Interventorías de Obras y Proyectos Civiles</h4></td>
                                        <td class="center" style="vertical-align:middle !important;"><img class="center thumbnail zoom"
                                            alt="Diplomado en Interventorías de Obras y Proyectos Civiles - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/interventoria-de-obras-y-proyectos-civiles.jpg') }}"
                                            title="Diplomado en Interventorías de Obras y Proyectos Civiles - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Corporación Tecnológica Empresarial</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">29-07-2023</h4></td>

                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">8</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia</h4></td>
                                        <td class="center" style="vertical-align:middle !important;"><img class="center thumbnail zoom"
                                            alt="Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/alquiler-de-inmuebles-turisticos-y-de-larga-distancia.jpg') }}"
                                            title="Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Udemy</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">29-12-2021</h4></td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">9</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Seminario en Propiedades Horizontales</h4></td>
                                        <td class="center" style="vertical-align:middle !important;"><img class="center thumbnail zoom"
                                            alt="Seminario en Propiedades Horizontales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/propiedades-horizontales.jpg') }}"
                                            title="Seminario en Propiedades Horizontales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/tecnico-laboral-por-competencias-en-avaluos.jpg') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Academia Contabilidad desde Cero</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">12-08-2023</h4></td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">10</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">40 Congreso Nacional de Avalúos y Propiedad Horizontal</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="40 Congreso Nacional de Avalúos y Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/40 Congreso Nacional de Avaluos y Propiedad Horizontal.jpg') }}"
                                            title="40 Congreso Nacional de Avalúos y Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">La Lonja de Colombia</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">09-09-2023</td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">11</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Certificado de Arrendamiento - Seguros Mundial</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="Certificado de Arrendamiento - Seguros Mundial - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-de-arrendamiento-seguros-mundial.jpg') }}"
                                            title="Certificado de Arrendamiento - Seguros Mundial - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Seguros Mundial</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">25-09-2023</td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">12</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Certificado de Asistencia - 3er Congreso Legal Inmobiliario</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="Certificado de Asistencia - 3er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-de-asistencia-del-3er-congreso-legal-inmobiliario-version-Santa-Marta.jpg') }}"
                                            title="Certificado de Asistencia - 3er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Abogada Mafe Ruíz</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">20-10-2023</td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">13</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Diplomado en Administración de Propiedad Horizontal</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="Diplomado en Administración de Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/diplomado-en-administracion-de-propiedad-horizontal.jpg') }}"
                                            title="Diplomado en Administración de Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">La Lonja de Colombia</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">13-02-2024</td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">14</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Certificado de Asistencia - 4er Congreso Legal Inmobiliario</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="Certificado de Asistencia - 4er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-de-asistencia-del-4er-congreso-legal-inmobiliario-version-Santa-Marta.jpg') }}"
                                            title="Certificado de Asistencia - 4er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Alexandra Suárez</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">14-11-2024</td>
                                      </tr>
                                      <tr class="center" style="vertical-align:middle !important; text-align:center !important;">
                                        <th scope="row" class="center" style="vertical-align:middle !important;"><h4 class="black-text">15</h4></th>
                                        <td class="left" style="vertical-align:middle !important;"><h4 class="green-text">Certificado Autodiagnóstico - Autoregulador Nacional de Avaluadores ANA</h4></td>
                                        <td class="center" style="vertical-align:middle !important; text-align:center !important;"><img class="center thumbnail zoom"
                                            alt="Certificado Autodiagnóstico - Autoregulador Nacional de Avaluadores ANA - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-autodiagnostico-era-ana.jpg') }}"
                                            title="Certificado Autodiagnóstico - Autoregulador Nacional de Avaluadores ANA - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" /></td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">Alexandra Suárez</td>
                                        <td class="center" style="vertical-align:middle !important;"><h4 class="black-text">14-11-2024</td>
                                      </tr>
                                    </tbody>
                                  </table>
                            </aside>
                            {{--<section id="fun-facts" class="block counting-numbers">
                                <header class="center"><h2 class="no-border">Fun Facts</h2></header>
                                <div class="row">
                                    <div class="fun-facts">
                                        <div class="col-md-3">
                                            <div class="number-wrapper">
                                                <div class="number" data-from="1" data-to="136">136</div>
                                                <figure>Properties Listed</figure>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="number-wrapper">
                                                <div class="number" data-from="1" data-to="2145">2145</div>
                                                <figure>Satisfied Clients</figure>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="number-wrapper">
                                                <div class="number" data-from="1" data-to="468">468</div>
                                                <figure>Properties Sold</figure>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="number-wrapper">
                                                <div class="number" data-from="1" data-to="5475">5475</div>
                                                <figure>Day we are here</figure>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <section id="testimonials" class="block">
                                <header class="center"><h2 class="no-border">What other said about us</h2></header>
                                <div class="owl-carousel testimonials-carousel">
                                    <blockquote class="testimonial">
                                        <figure>
                                            <div class="image">
                                                <img alt="" src="assets/img/client-01.jpg">
                                            </div>
                                        </figure>
                                        <aside class="cite">
                                            <p>Fusce risus metus, placerat in consectetur eu, porttitor a est sed sed dolor lorem cras adipiscing</p>
                                            <footer>Natalie Jenkins</footer>
                                        </aside>
                                    </blockquote>
                                    <blockquote class="testimonial">
                                        <figure>
                                            <div class="image">
                                                <img alt="" src="assets/img/client-01.jpg">
                                            </div>
                                        </figure>
                                        <aside class="cite">
                                            <p>Fusce risus metus, placerat in consectetur eu, porttitor a est sed sed dolor lorem cras adipiscing</p>
                                            <footer>Natalie Jenkins</footer>
                                        </aside>
                                    </blockquote>
                                </div><!-- /.testimonials-carousel -->
                            </section>--}}
                        </section>
                        @endif
                        <section id="agent-properties">
                            <header><h3 class="green-text"><strong>Mis Inmuebles Disponibles ({{ $inmuebles->count() }})</strong></h3></header>
                            <div class="layout-expandable">
                                <div class="row">
                                    @foreach ($inmuebles as $property)
                                    <div class="col-md-4 col-sm-4">
                                        <div class="property">
                                            <a href="{{ url('detalle-de-inmueble', $property) }}" target="_self" rel="follow">
                                                <div class="property-image">
                                                    <img src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" alt="{{ $property->title.' - '.config('app.name') }}" class="image-responsive" style="width:100% !important; height:210px !important;" />
                                                </div>
                                                <div class="overlay">
                                                    <div class="info">
                                                        <figure class="tag status">{{ $property->status->name.' '.$property->category->nam }}</figure><br /><br />
                                                        <div class="tag price">{{ (($property->rental_price != 0)? '$'.$property->money_rental_price() : '$'.$property->money_sale_price()) }}</div>
                                                        <h3>{{ $property->state->state_name.','.$property->city->city_name.' / '.$property->country->country_name }}</h3>
                                                    </div>
                                                    <ul class="additional-info">
                                                        <li>
                                                            <header>Area:</header>
                                                            <figure>240m<sup>2</sup></figure>
                                                        </li>
                                                        <li>
                                                            <header>Beds:</header>
                                                            <figure>2</figure>
                                                        </li>
                                                        <li>
                                                            <header>Baths:</header>
                                                            <figure>2</figure>
                                                        </li>
                                                        <li>
                                                            <header>Garages:</header>
                                                            <figure>0</figure>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </a>
                                        </div><!-- /.property -->
                                    </div><!-- /.col-md-4 -->
                                    @endforeach
                                </div><!-- /.row-->
                            </div>
                            <div class="center">
                                <span class="show-all"><strong>Mostrar todos los inmuebles</strong></span>
                            </div>
                        </section>
                        <hr class="thick">
                        {{--<div class="row">
                            <div class="col-md-5">
                                <section id="agent-testimonials">
                                    <h3>Qué Dicen acerca de mi</h3>
                                    <div class="owl-carousel testimonials-carousel small">
                                        <blockquote class="testimonial">
                                            <figure>
                                                <div class="image">
                                                    <img alt="" src="assets/img/client-01.jpg">
                                                </div>
                                            </figure>
                                            <aside class="cite">
                                                <p>Fusce risus metus, placerat in consectetur eu, porttitor a est sed sed dolor lorem cras adipiscing</p>
                                                <footer>Natalie Jenkins</footer>
                                            </aside>
                                        </blockquote>
                                        <blockquote class="testimonial">
                                            <figure>
                                                <div class="image">
                                                    <img alt="" src="assets/img/client-01.jpg">
                                                </div>
                                            </figure>
                                            <aside class="cite">
                                                <p>Fusce risus metus, placerat in consectetur eu, porttitor a est sed sed dolor lorem cras adipiscing</p>
                                                <footer>Natalie Jenkins</footer>
                                            </aside>
                                        </blockquote>
                                    </div><!-- /.testimonials-carousel -->
                                </section><!-- /#agent-testimonial -->
                            </div><!-- /.col-md-5 -->
                            <div class="col-md-7">
                                <h3>Envíame un mensaje</h3>
                                <div class="agent-form">
                                    <form role="form" id="form-contact-agent" method="post"  class="clearfix">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="form-contact-agent-name">Your Name<em>*</em></label>
                                                    <input type="text" class="form-control" id="form-contact-agent-name" name="form-contact-agent-name" required>
                                                </div><!-- /.form-group -->
                                            </div><!-- /.col-md-6 -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="form-contact-agent-email">Your Email<em>*</em></label>
                                                    <input type="email" class="form-control" id="form-contact-agent-email" name="form-contact-agent-email" required>
                                                </div><!-- /.form-group -->
                                            </div><!-- /.col-md-6 -->
                                        </div><!-- /.row -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="form-contact-agent-message">Your Message<em>*</em></label>
                                                    <textarea class="form-control" id="form-contact-agent-message" rows="5" name="form-contact-agent-message" required></textarea>
                                                </div><!-- /.form-group -->
                                            </div><!-- /.col-md-12 -->
                                        </div><!-- /.row -->
                                        <div class="form-group clearfix">
                                            <button type="submit" class="btn pull-right btn-default" id="form-contact-agent-submit">Send a Message</button>
                                        </div><!-- /.form-group -->
                                        <div id="form-rating-status"></div>
                                    </form><!-- /#form-contact -->
                                </div><!-- /.rating-form -->
                            </div>
                        </div>--}}
                    </section>
                </div>

                <div class="col-md-3 col-sm-3">
                    <section id="sidebar">
                        <aside id="edit-search">
                            <header><h3 class="green-text">Consulta de Inmuebles</h3></header>
                            <form role="form" id="form-sidebar" class="form-search" action="properties-listing.html">
                                <div class="form-group">
                                    <select id="category_id" name="category_id">
                                        <option value="">Categoría</option>
                                        @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="status_id" name="status_id">
                                        <option value="">Estado</option>
                                        @foreach ($status as $statu)
                                            <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="condition_id" name="condition_id">
                                        <option value="">Condición</option>
                                        @foreach ($conditions as $condition)
                                            <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="stratum_id" name="stratum_id">
                                        <option value="">Estrato</option>
                                        @foreach ($stratums as $stratum)
                                            <option value="{{ $stratum->id }}">{{ $stratum->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select name="zone_id">
                                        <option value="">Zona</option>
                                        @foreach ($zones as $zone)
                                            <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="country_id" name="country_id">
                                        <option value="">País</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="state_id" name="state_id">
                                        <option value="">Departamento</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select id="city_id" name="city_id">
                                        <option value="">Ciudad</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                {{--
                                <div class="form-group">
                                    <div class="price-range">
                                        <input id="price-input" type="text" name="price" value="1000;299000">
                                    </div>
                                </div>
                                --}}
                                <div class="form-group">
                                    <button type="submit" class="btn btn-default" disabled>Consultar Inmueble Ahora</button>
                                </div>
                            </form>
                        </aside>
                        @include('theme.frontoffice.layouts.includes.similar-properties')
                        @include('theme.frontoffice.layouts.includes.featured-properties')
                        <aside id="our-guides">
                            <header><h3 class="green-text">Nuestra FanPage</h3></header>
                            <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/" data-tabs="timeline" data-width="" data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a></blockquote></div>
                        </aside>
                        {{--<aside id="our-guides">
                            <header class="green-text"><h3>Nuestras guías</h3></header>
                            <a href="#" class="universal-button">
                                <figure class="fa fa-home"></figure>
                                <span>Guía de compra</span>
                                <span class="arrow fa fa-angle-right"></span>
                            </a>
                            <a href="#" class="universal-button">
                                <figure class="fa fa-umbrella"></figure>
                                <span>Seguro adecuado para usted</span>
                                <span class="arrow fa fa-angle-right"></span>
                            </a>
                        </aside>--}}
                    </section>
                </div>
            </div>
        </div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
</div>

@include('theme.frontoffice.layouts.includes.foot')
<!--[if gt IE 8]>
<script type="text/javascript" src="assets/js/ie.js"></script>
<![endif]-->
<script type="text/javascript">
    function checkKey(evt) {
    if (evt.ctrlKey)
        alert("Lo sentimos,el boton Ctrl esta desactivado para evitar copias en nuestro sitio web.");
    }
    const app = document.getElementById('app');
    window.onload = function() {
    document.addEventListener("contextmenu", function(e){
        e.preventDefault();
    }, false);
    }
    /*app.addEventListener('click', () => {
    alert('Está prohibido el clíck derecho, para cortar, copiar o pegar')
    });*/
        $(document).ready(function () {
            //Disable cut copy paste
            $('body').bind('cut copy paste', function (e) {
                e.preventDefault();
            });

            //Disable mouse right click
            $("body").on("contextmenu",function(e){
                return false;
            });
        });
        document.addEventListener('keyup', (e) => {
    if (e.key == 'PrintScreen') {
        navigator.clipboard.writeText('');
        console.log('La captura de pantara está deshabilitada!');
    }
});

/** desactivar la combinacion CTRL+P **/
document.addEventListener('keydown', (e) => {
    if (e.ctrlKey && e.key == 'p') {
        alert('Está prohibido la opción de imprimir o capturar pantalla de nuestro sitio web');
        e.cancelBubble = true;
        e.preventDefault();
        e.stopImmediatePropagation();
    }
});

    var propertyId = 0;
    google.maps.event.addDomListener(window, 'load', initMap(propertyId));
    $(window).load(function(){
        initializeOwl(false);
    });
    function display() {
        window.print();
    }
</script>
</body>
</html>
