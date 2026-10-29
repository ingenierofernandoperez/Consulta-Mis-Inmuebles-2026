<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ 'Glosario Inmobiliario - '.config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nuestro glosario inmobiliario es una recopilación de términos y conceptos clave relacionados
    con el sector de bienes raíces. Este recurso sirve como una guía útil para personas que trabajan en el campo inmobiliario, así
    como para aquellos que están buscando comprar, vender o alquilar una propiedad. Incluye definiciones claras y concisas de términos
    como hipoteca, avalúo, plusvalía, arrendamiento, entre otros, lo que ayuda a aclarar dudas y a comprender mejor el proceso y el
    lenguaje utilizado en transacciones inmobiliarias. Un glosario inmobiliario bien elaborado puede ser una herramienta invaluable para
    mejorar la comunicación y facilitar la comprensión en el mercado inmobiliario."/>
    <meta name="keywords" content="{{ $inmueble->status->name.' '.$inmueble->category->name.' en el Barrio '.$inmueble->neighborhood->neighborhood_name.' de '.$inmueble->city->city_name.' - '.$inmueble->state->state_name.' en '.$inmueble->country->country_name }}"/>
    <meta name="subject" content="{{ 'Glosario Inmobiliario - '.config('app.name') }}"/>
    <meta name="site_title" content="{{ 'Glosario Inmobiliario - '.config('app.name') }}"/>
    <meta name="author" content="Consulta Mis Inmuebles S.A.S."/>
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
    <meta name="ICBM" content="4.445966272512654, -75.24363185767082"/>
    <meta name="geo.position" content="4.445966272512654, -75.24363185767082"/>
    <meta name="DC.title" content="Geo Tag Validator"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_ES"/>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ 'Glosario Inmobiliario - '.config('app.name') }}"/>
    <meta property="og:description" content="Nuestro glosario inmobiliario es una recopilación de términos y conceptos clave relacionados
    con el sector de bienes raíces. Este recurso sirve como una guía útil para personas que trabajan en el campo inmobiliario, así
    como para aquellos que están buscando comprar, vender o alquilar una propiedad. Incluye definiciones claras y concisas de términos
    como hipoteca, avalúo, plusvalía, arrendamiento, entre otros, lo que ayuda a aclarar dudas y a comprender mejor el proceso y el
    lenguaje utilizado en transacciones inmobiliarias. Un glosario inmobiliario bien elaborado puede ser una herramienta invaluable para
    mejorar la comunicación y facilitar la comprensión en el mercado inmobiliario."/>
    <meta property="og:url" content="{{ url('glosario') }}"/>
    <meta property="og:type" content="website"/>
    <meta property="og:image" content="{{ url('https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png') }}"/>
    <meta property="og:image:width" content="600"/>
	<meta property="og:image:height" content="153"/>
    <meta property="og:image:type" content="image/png"/>
    <meta property="article:author" content="{{ $user->ceo->fullname }}"/>
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles"/>
    <meta property="article:published_time" content="{{ $inmueble->created_at }}"/>
    <meta property="article:modified_time" content="{{ $inmueble->updated_at }}"/>
    <meta property="og:description" content="Nuestro glosario inmobiliario es una recopilación de términos y conceptos clave relacionados
    con el sector de bienes raíces. Este recurso sirve como una guía útil para personas que trabajan en el campo inmobiliario, así
    como para aquellos que están buscando comprar, vender o alquilar una propiedad. Incluye definiciones claras y concisas de términos
    como hipoteca, avalúo, plusvalía, arrendamiento, entre otros, lo que ayuda a aclarar dudas y a comprender mejor el proceso y el
    lenguaje utilizado en transacciones inmobiliarias. Un glosario inmobiliario bien elaborado puede ser una herramienta invaluable para
    mejorar la comunicación y facilitar la comprensión en el mercado inmobiliario."/>
    <meta name="theme-color" content="#6EB04F"/>
    <meta name="brand_video_player_color" content="#6EB04F"/>
    <meta name="googlebot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
	<meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
    <meta name="meta-category" content="{{ $inmueble->status->name.' '.$inmueble->category->name }}"/>
    <meta name="twitter:card" content="summary_large_image"/>
	<meta name="twitter:title" content="{{ 'Glosario Inmobiliario - '.config('app.name') }}"/>
	<meta name="twitter:description" content="Nuestro glosario inmobiliario es una recopilación de términos y conceptos clave relacionados
    con el sector de bienes raíces. Este recurso sirve como una guía útil para personas que trabajan en el campo inmobiliario, así
    como para aquellos que están buscando comprar, vender o alquilar una propiedad. Incluye definiciones claras y concisas de términos
    como hipoteca, avalúo, plusvalía, arrendamiento, entre otros, lo que ayuda a aclarar dudas y a comprender mejor el proceso y el
    lenguaje utilizado en transacciones inmobiliarias. Un glosario inmobiliario bien elaborado puede ser una herramienta invaluable para
    mejorar la comunicación y facilitar la comprensión en el mercado inmobiliario."/>
	<meta name="twitter:image" content="{{ url('https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png') }}" />
	<meta name="twitter:creator" content="@InmueblesCMI"/>
	<meta name="twitter:site" content="@InmueblesCMI"/>
    <meta name="twitter:label1" content="Publicado por"/>
	<meta name="twitter:data1" content="{{ $user->ceo->fullname }}"/>
	<meta name="twitter:label2" content="{{ 'Glosario Inmobiliario - '.config('app.name') }}"/>
	<meta name="twitter:data2" content="3 minutos"/>
    <link rel="canonical" href="{{ url('glosario') }}"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
     crossorigin="anonymous"></script>
    @include('theme.frontoffice.layouts.includes.head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/magnific-popup/magnific-popup.css') }}">
    {{--<style>
        .row {
  display: flex;
  flex-wrap: wrap;
  padding: 0 4px;
}

/* Create four equal columns that sits next to each other */
.column {
  flex: 25%;
  max-width: 25%;
  padding: 0 4px;
}

.column img {
  margin-top: 8px;
  vertical-align: middle;
  width: 100%;
}

/* Responsive layout - makes a two column-layout instead of four columns */
@media screen and (max-width: 800px) {
  .column {
    flex: 50%;
    max-width: 50%;
  }
}

/* Responsive layout - makes the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
  .column {
    flex: 100%;
    max-width: 100%;
  }
}
    </style>--}}
</head>

<body class="page-sub-page page-faq" id="page-top">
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
            <section id="faq">
                <header><h1 class="center">Glosario de La <strong>Agencia Inmobiliaria</strong><br /><span class="green-text">Consulta Mis Inmuebles S.A.S.</span></h1></header>
                <br />
                <div id="glossaries">
                @foreach ($glossaries as $glossary)
                    <article class="faq">
                        <figure class="icon">✔</figure>
                        <div class="wrapper">
                            <header class="green-text" style="font-size:1.3em;">{{ $glossary->name }}<br /><small class="black-text">({{ $glossary->type_glossary }})</small></header>
                            <span class="justify black-text" style="text-align:justify !important; color:black !important;">{!! $glossary->description !!}</span>
                            <aside class="black-text">¿Te resultó útil esta respuesta?<a href="#">Si</a><a href="#">No</a> | <span class="black-text">Fuente:</span> <a href="{{ $glossary->link }}" rel="follow"><span class="green-text">{{ $glossary->font }}</span></a></aside>
                        </div>
                    </article>
                @endforeach
                </div>
                <div class="d-flex justify-content-center">
                    {!! $glossaries->links() !!}
                </div>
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
                            <button type="submit" class="btn btn-default" disabled>Consultar Inmueble</button>
                        </div>
                    </form>
                </aside>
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
    </div>
</body>
<!--[if gt IE 8]>
<script type="text/javascript" src="assets/js/ie.js"></script>
<![endif]-->
@include('theme.frontoffice.layouts.includes.foot')
@section('foot')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        cargarGlosarios();

        $(document).on('click', '.pagination a', function(event) {
            event.preventDefault();
            var page = $(this).attr('href').split('/')[1];
            cargarGlosarios(page);
        });
    });

    function cargarGlosarios(page = 1) {
        $.ajax({
            url: '/glosario/resultados/' + page,
            type: 'GET',
            success: function(response) {
                $('#glossaries').html(response);
            }
        });
    }
</script>
</body>
</html>
