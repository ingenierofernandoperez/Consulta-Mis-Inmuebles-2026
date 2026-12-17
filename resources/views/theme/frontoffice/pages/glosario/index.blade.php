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
    <meta name="google-adsense-account" content="ca-pub-2525109382075091"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/>
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com"/>
    <link rel="dns-prefetch" href="//www.googletagmanager.com"/>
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
    <link rel="canonical" href="{{ preg_replace('/^http:\/\//i', 'https://', url('glosario')) }}"/>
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
                <div class="form-group" style="margin-bottom: 30px;">
                    <input type="text" id="search-glossary" class="form-control" placeholder="Buscar en el glosario..." style="border: 1px solid #79B828; border-radius: 5px; padding: 10px;">
                </div>
                <div id="glossaries">
                @foreach ($glossaries as $glossary)
                    <article class="faq glossary-item" id="{{ $glossary->slug }}">
                        <figure class="icon">✔</figure>
                        <div class="wrapper">
                            <header class="green-text glossary-title" style="font-size:1.3em;">{{ $glossary->name }}<br /><small class="black-text">({{ $glossary->type_glossary }})</small></header>
                            <span class="justify black-text glossary-desc" style="text-align:justify !important; color:black !important;">{!! $glossary->description !!}</span>
                            <aside id="glossary-vote-{{ $glossary->id }}" style="margin-top: 15px; display: flex; align-items: center; flex-wrap: wrap;" class="black-text">
                                <span style="margin-right: 15px;">¿Te resultó útil esta respuesta?</span>
                                <a href="#" class="btn-glossary-vote" data-id="{{ $glossary->id }}" data-type="yes" style="position:relative; margin-right: 15px; text-decoration: none;">Si
                                    <span class="badge" id="vote-yes-{{ $glossary->id }}" style="position:absolute; top:-10px; right:-15px; background-color:#79B828; color:white; border-radius:50%; padding: 2px 6px; font-size:10px;">{{ $glossary->useful_yes }}</span>
                                </a>
                                <a href="#" class="btn-glossary-vote" data-id="{{ $glossary->id }}" data-type="no" style="position:relative; margin-right: 20px; text-decoration: none;">No
                                    <span class="badge" id="vote-no-{{ $glossary->id }}" style="position:absolute; top:-10px; right:-15px; background-color:#d9534f; color:white; border-radius:50%; padding: 2px 6px; font-size:10px;">{{ $glossary->useful_no }}</span>
                                </a>
                                <a href="https://api.whatsapp.com/send?text={{ urlencode('*'.$glossary->name."*\n\n".strip_tags(html_entity_decode($glossary->description))."\n\n- Consulta Mis Inmuebles S.A.S.") }}" target="_blank" class="btn-glossary-share" style="color: #25D366; text-decoration: none; border: 1px solid #25D366; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; margin-left: auto;">
                                    <i class="fa fa-whatsapp"></i> Compartir
                                </a>
                                <span style="margin-left: 15px;">| <span class="black-text">Fuente:</span> <a href="{{ $glossary->link }}" rel="follow"><span class="green-text">{{ $glossary->font }}</span></a></span>
                            </aside>
                        </div>
                    </article>
                @endforeach
                </div>
                <div class="text-center custom-pagination">
                    <style>
                        .custom-pagination .pagination {
                            display: inline-flex;
                            flex-wrap: wrap;
                            gap: 5px;
                            justify-content: center;
                        }
                        .custom-pagination .pagination > li > a,
                        .custom-pagination .pagination > li > span {
                            color: #79B828;
                            border-color: transparent;
                            background-color: #f3f3f3;
                            font-weight: bold;
                            width: 40px;
                            height: 40px;
                            line-height: 40px;
                            padding: 0;
                            text-align: center;
                            border-radius: 50% !important; /* Burbujas */
                            display: inline-block;
                            margin: 0 2px;
                            transition: all 0.3s;
                        }
                        .custom-pagination .pagination > li:first-child > a,
                        .custom-pagination .pagination > li:first-child > span,
                        .custom-pagination .pagination > li:last-child > a,
                        .custom-pagination .pagination > li:last-child > span {
                            width: auto;
                            border-radius: 20px !important;
                            padding: 0 15px;
                        }
                        .custom-pagination .pagination > .active > a,
                        .custom-pagination .pagination > .active > span,
                        .custom-pagination .pagination > .active > a:hover,
                        .custom-pagination .pagination > .active > span:hover {
                            background-color: #79B828;
                            border-color: #79B828;
                            color: white;
                        }
                        .custom-pagination .pagination > li > a:hover {
                            background-color: #79B828;
                            color: white;
                            opacity: 0.8;
                        }
                        /* Ocultar iconos svg de tailwind si intentan cargar */
                        .custom-pagination svg {
                            display: none;
                        }
                    </style>
                    {!! $glossaries->links('pagination::bootstrap-4') !!}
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
<!--[if gt IE 8]>
<script type="text/javascript" src="assets/js/ie.js"></script>
<![endif]-->
@include('theme.frontoffice.layouts.includes.foot')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#search-glossary').on('keyup', function() {
            var words = $(this).val().trim().split(/\s+/);
            var regexes = words.map(function(w) { return new RegExp(w, 'i'); });
            $('.glossary-item').filter(function() {
                var text = $(this).text();
                var match = regexes.every(function(regex) { return regex.test(text); });
                $(this).toggle(match);
            });
        });

        $('.btn-glossary-vote').on('click', function(e) {
            e.preventDefault();
            var btn = $(this);
            var id = btn.data('id');
            var type = btn.data('type');
            var parent = $('#glossary-vote-' + id);

            $.ajax({
                url: "{{ url('glosario') }}/" + id + "/vote",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    type: type
                },
                success: function(response) {
                    if(response.success) {
                        var counterSpan = btn.find('span.badge');
                        counterSpan.text(parseInt(counterSpan.text()) + 1);
                        btn.siblings('.btn-glossary-vote').css('pointer-events', 'none').css('opacity', '0.5');
                        btn.css('pointer-events', 'none');
                        var msg = $('<strong style="color: #79B828; margin-left: 10px;">¡Gracias por tu voto!</strong>');
                        btn.siblings('.btn-glossary-vote[data-type="no"]').after(msg);
                    }
                }
            });
        });
    });
</script>
</body>
</html>
