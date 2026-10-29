<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>{{ $inmueble->title . ' - ' . config('app.name') }}</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ Str::limit(strip_tags(html_entity_decode($inmueble->description)), 360) }}" />
    <meta name="keywords"
        content="{{ $inmueble->status->name . ' ' . $inmueble->category->name . ' en ' . $inmueble->city->city_name . ' ' . $inmueble->state->state_name . ' ' . $inmueble->country->country_name }}" />
    <meta name="subject" content="{{ $inmueble->title }}" />
    <meta name="site_title" content="{{ $inmueble->title . ' - ' . config('app.name') }}" />
    <meta name="author" content="Consulta Mis Inmuebles S.A.S." />
    <meta name="creator" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com" />
    <meta name="designer" content="Ingeniero Fernando Pérez www.ingenierofernandoperez.com" />
    <meta name="copyright" content="Ingeniero Fernando Pérez" />
    <meta name="distribution" content="global" />
    <meta name="resource-type" content="document" />
    <meta name="audience" content="all" />
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta name="google-signin-scope" content="profile email" />
    <meta name="revisit-after" content="2 days" />
    <meta name="rating" content="General" />
    <meta name="language" content="es" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="google" content="translate" />
    <meta name="classification" content="Business" />
    <meta name="geo.placename" content="{{ $inmueble->city->city_name }}" />
    <meta name="ICBM" content="{{ $inmueble->latitude . ', ' . $inmueble->longitude }}" />
    <meta name="geo.position" content="{{ $inmueble->latitude . ';' . $inmueble->longitude }}" />
    <meta name="DC.title" content="Geo Tag Validator" />
    <meta property="fb:app_id" content="131647651863800" />
    <meta property="og:locale" content="es_ES" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ config('app.name') }}" />
    <meta property="og:title" content="{{ $inmueble->title }}" />
    <meta property="og:description"
        content="{{ Str::limit(strip_tags(html_entity_decode($inmueble->description)), 360) }}" />
    <meta property="og:url" content="{{ url('detalle-de-inmueble', $inmueble) }}" />
    <meta property="og:type" content="website" />
    <meta property="og:image"
        content="{{ url('properties/photos/' . $inmueble->code . '/' . 'main/' . $inmueble->main_photo) }}" />
    <meta property="og:image:width" content="400" />
    <meta property="og:image:height" content="200" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="article:author" content="{{ $inmueble->agent->fullname }}" />
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles" />
    <meta property="article:published_time" content="{{ $inmueble->created_at }}" />
    <meta property="article:modified_time" content="{{ $inmueble->updated_at }}" />
    <meta property="og:description"
        content="{{ Str::limit(strip_tags(html_entity_decode($inmueble->description)), 360) }}" />
    <meta name="theme-color" content="#6EB04F" />
    <meta name="brand_video_player_color" content="#6EB04F" />
    <meta name="googlebot"
        content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa" />
    <meta name="meta-category" content="{{ $inmueble->status->name . ' ' . $inmueble->category->name }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $inmueble->title }}" />
    <meta name="twitter:description"
        content="{{ Str::limit(strip_tags(html_entity_decode($inmueble->description)), 360) }}" />
    <meta name="twitter:image"
        content="{{ url('properties/photos/' . $inmueble->code . '/' . 'main/' . $inmueble->main_photo) }}" />
    <meta name="twitter:creator" content="@InmueblesCMI" />
    <meta name="twitter:site" content="@InmueblesCMI" />
    <meta name="twitter:label1" content="Publicado por" />
    <meta name="twitter:data1" content="{{ $inmueble->agent->fullname }}" />
    <meta name="twitter:label2" content="{{ $inmueble->title }}" />
    <meta name="twitter:data2" content="3 minutos" />
    <link rel="canonical" href="{{ url('detalle-de-inmueble', $inmueble) }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
        crossorigin="anonymous"></script>
    @include('theme.frontoffice.layouts.includes.head')
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/backoffice/vendors/magnific-popup/magnific-popup.css') }}">
    {{-- <style>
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
    </style> --}}
    <style>
        /* Force default text color to black, effectively removing the grey */
        body, p, span, div, li, dd, dt, h1, h2, h3, h4, h5, h6, strong, i, em {
            color: #000000;
        }

        /* Preserve specific colors from theme */
        .green-text, .green-text *, .active.green-text a { color: #6EB04F !important; }
        .white-text, .white-text * { color: #ffffff !important; }
        .blue-text, .blue-text * { color: #2196F3 !important; }
        .red-text, .red-text * { color: #F44336 !important; }
        .black-text, .black-text * { color: #000000 !important; }

        /* Links in navbar/footer might need to inherit or use specific colors */
        .navigation a, .footer a { color: inherit; }
        .breadcrumb > li > a { color: #6EB04F !important; }
    </style>
</head>

<body class="page-sub-page page-property-detail" id="page-top">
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
            <div class="container">
                <ol class="breadcrumb">
                    <li class="active green-text"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="active green-text"><a href="{{ url('/inmuebles') }}">Inmuebles</a></li>
                    <li class="active black-text">Detalle de Inmueble con Código {{ $inmueble->code }}</li>
                </ol>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-md-9 col-sm-9">
                        <section id="property-detail">
                            <header class="property-title"><br />
                                <h1 class="green-text">{{ $inmueble->title }}</h1>
                                <figure><a href="javascript:void(0)" title="Imprimir esta página web"
                                        onclick="display()" class="fa fa-print"></a>
                                    <a id="url" rel="sidebar" style="cursor: pointer;"
                                        title="Agregar a favoritos" class="bookmark">
                                        <span class="title-add">Agregar a favoritos</span><span
                                            class="title-added">Added</span>
                                    </a>&nbsp;<i><strong>Publicado:</strong> {{ 'El ' . $inmueble->createdData() }}</i>
                                    <div class="green-text">
                                        Este inmueble ha sido visto <span
                                            class="black-text"><strong>{{ $inmueble->views }}</span> 👀</strong> veces
                                    </div>
                                    <div class="green-text">
                                        Descargar <span class="black-text"><a
                                                href="{{ url('/detalle-de-inmueble/' . $inmueble->slug . '/inmueble') }}"
                                                class="black-text">📗 Catálogo de inmueble {{ $inmueble->code }}
                                                Pdf</strong></a>
                                    </div>
                                </figure>
                            </header>

                            <section id="property-gallery">
                                <header>
                                    <h2 class="green-text">Galería de Fotos</h2>
                                </header>
                                <div class="owl-carousel property-carousel">
                                    @php
                                        $photos = [];
                                        if (!empty($inmueble->photos)) {
                                            if (is_array($inmueble->photos)) {
                                                $photos = $inmueble->photos;
                                            } else {
                                                // Intenta decodificar el JSON primero
                                                $decoded = json_decode($inmueble->photos, true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                    $photos = $decoded;
                                                } else {
                                                    // Si no es JSON válido, asume que es separado por comas (legacy)
                                                    $photos = explode(',', $inmueble->photos);
                                                }
                                            }
                                        }
                                    @endphp

                                    @if (!empty($photos) && count($photos) > 0)
                                        @foreach ($photos as $photo)
                                            {{-- La limpieza debe ir ADENTRO del ciclo foreach --}}
                                            @php
                                                $cleanPhotoName = trim(str_replace(['"', '[', ']', '\\'], '', $photo));
                                            @endphp

                                            @if (!empty($cleanPhotoName))
                                                <div class="property-slide">
                                                    <img src="{{ asset('properties/photos/' . $inmueble->code . '/others/' . $cleanPhotoName) }}"
                                                        alt="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                        class="image-popup image-responsive"
                                                        style="width:100% !important; height:auto !important;" />
                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        {{-- Si no hay fotos extra, muestra la foto principal --}}
                                        <div class="property-slide">
                                            <img src="{{ url('properties/photos/' . $inmueble->code . '/' . 'main/' . $inmueble->main_photo) }}"
                                                alt="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                title="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                class="image-popup img-responsive"
                                                style="width:100% !important; height:auto !important;" />
                                        </div>
                                    @endif
                                </div>
                            </section>
                            <div class="row">
                                <div class="col-md-4 col-sm-12">
                                    <section id="quick-summary" class="clearfix">
                                        <header>
                                            <h2 class="green-text">Detalle Rápido</h2>
                                        </header>
                                        <div class="property">
                                            @if ($inmueble->sale_price_old != 0 || $inmueble->rental_price_old != 0)
                                                <figure class="ribbon black-text" style="background-color:gold;">
                                                    Rebajado</figure>
                                                <div class="property-image">
                                                    <img src="{{ url('properties/photos/' . $inmueble->code . '/' . 'main/' . $inmueble->main_photo) }}"
                                                        alt="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                        title="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                        class="image-popup image-responsive"
                                                        style="width:100% !important; height:auto !important;" />
                                                </div>
                                            @else
                                                <div class="property-image">
                                                    <img src="{{ url('properties/photos/' . $inmueble->code . '/' . 'main/' . $inmueble->main_photo) }}"
                                                        alt="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                        title="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                        class="image-popup image-responsive"
                                                        style="width:100% !important; height:auto !important;" />
                                                </div>
                                            @endif
                                        </div>
                                        <dl>
                                            <dt>Código:</dt>
                                            <dd class="green-text">{{ $inmueble->code }}</dd>
                                            <dt>Ubicación:</dt>
                                            <dd>{{ $inmueble->country->country_name . ', ' . $inmueble->state->state_name . ', ' . $inmueble->city->city_name }}
                                            </dd>
                                            @if ($inmueble->rental_price != 0)
                                                <dt>Precio de
                                                    Canon{{ $inmueble->rental_price != 0 && $inmueble->furnished == 'Si' ? 'Amoblado:' : ':' }}
                                                </dt>
                                                <dd><span
                                                        class="tag price">{{ '$' . $inmueble->money_rental_price() }}</span>
                                                </dd>
                                            @endif
                                            @if ($inmueble->rental_price_range != 0)
                                                <dt>Precio de
                                                    Canon{{ $inmueble->rental_price_range != 0 ? 'Desocupado:' : ':' }}
                                                </dt>
                                                <dd><span
                                                        class="tag price">{{ '$' . $inmueble->money_rental_price_range() }}</span>
                                                </dd>
                                            @endif
                                            @if ($inmueble->sale_price != 0)
                                                <dt>Precio
                                                    {{ $inmueble->rental_price != 0 ? 'de Canon' : 'de Venta' }}:
                                                </dt>
                                                <dd><span
                                                        class="tag price">{{ $inmueble->rental_price != 0 ? '$' . $inmueble->money_rental_price() : '$' . $inmueble->money_sale_price() }}</span>
                                                </dd>
                                            @endif
                                            @if ($inmueble->administration_price != null || $inmueble->administration_price != 0)
                                                <dt>Administración Precio:</dt>
                                                <dd>{{ '$' . $inmueble->money_administration_price() }}</dd>
                                                <dt>Administración Incluida:</dt>
                                                <dd>{{ $inmueble->admin_included }}</dd>
                                            @endif
                                            <dt>Negociable:</dt>
                                            <dd>{{ $inmueble->negotiable }}</dd>
                                            <dt>Amoblado:</dt>
                                            <dd>{{ $inmueble->furnished }}</dd>
                                            <dt>Categoría:</dt>
                                            <dd>{{ $inmueble->category->name }}</dd>
                                            <dt>Estado:</dt>
                                            <dd>{{ $inmueble->status->name }}</dd>
                                            <dt>Área&nbsp;Terreno:</dt>
                                            <dd title="{{ $inmueble->type_area->name }}">{{ $inmueble->area }}
                                                {{ $inmueble->type_area->symbol }}</dd>
                                            <dt>Área&nbsp;Construcción:</dt>
                                            <dd title="{{ $inmueble->type_area->name }}">{{ $inmueble->built_area }}
                                                {{ $inmueble->type_area->symbol }}</dd>
                                            <dt>Área&nbsp;Total:</dt>
                                            <dd title="{{ $inmueble->type_area->name }}">{{ $inmueble->total_area }}
                                                {{ $inmueble->type_area->symbol }}</dd>
                                            <dt>Zona:</dt>
                                            <dd>{{ $inmueble->zone->name }}</dd>
                                            <dt>Estrato:</dt>
                                            <dd>{{ $inmueble->stratum->name }}</dd>
                                            <dt>Condición:</dt>
                                            <dd>{{ $inmueble->condition->name }}</dd>
                                            <dt>Construido:</dt>
                                            <dd>{{ 'Año ' . $inmueble->antiquity }}</dd>
                                            <dt>Antigüedad:</dt>
                                            <dd>{{ $inmueble->antiquity() }}</dd>
                                            <dt>Piso(s):</dt>
                                            <dd>{{ $inmueble->floors }}</dd>
                                            <dt>Cuartos:</dt>
                                            <dd>{{ $inmueble->bedrooms }}</dd>
                                            <dt>Baños:</dt>
                                            <dd>{{ $inmueble->bathrooms }}</dd>
                                            <dt>Garajes:</dt>
                                            <dd>{{ $inmueble->garages }}</dd>
                                            <dt>Exclusivo:</dt>
                                            <dd>{{ $inmueble->exclusive }}</dd>
                                            <dt>Destacado:</dt>
                                            <dd>{{ $inmueble->featured }}</dd>
                                            @if ($inmueble->map_link != null || $inmueble->map_link != 0)
                                                <dt>Mapa:</dt>
                                                <dd><a href="{{ $inmueble->map_link }}" target="_blank"
                                                        rel="follow">Google Map</a></dd>
                                            @endif
                                            @if ($inmueble->latitude != null || $inmueble->latitude != 0)
                                                <dt>Latitud:</dt>
                                                <dd>{{ $inmueble->latitude }}</dd>
                                            @endif
                                            @if ($inmueble->longitude != null || $inmueble->longitude != 0)
                                                <dt>Longitud:</dt>
                                                <dd>{{ $inmueble->longitude }}</dd>
                                            @endif
                                            <dt>Acciones:</dt>
                                            <dd>
                                                <span class="actions">
                                                    <a id="url" rel="sidebar" style="cursor: pointer;"
                                                        title="Agregar a favoritos" class="bookmark"><span
                                                            class="title-add">Agregar a favoritos</span><span
                                                            class="title-added">Added</span></a>
                                                    <a href="javascript:void(0)" onclick="display()"
                                                        title="Imprimir esta página web" class="fa fa-print"></a>
                                                </span>
                                            </dd>
                                            <dt>Calificación:</dt>
                                            <dd>
                                                <div class="rating rating-overall" data-score="4"></div>
                                            </dd><br /><br />
                                            <strong>Te gusta este inmueble?</strong><br /><br />
                                            <a href="https://api.whatsapp.com/send?text=A%20Consulta%20Mis%20Inmuebles%20S.A.S.%20le%20encantar%C3%ADa%20recibir%20tus%20comentarios.%20Publica%20una%20opini%C3%B3n%20en%20nuestro%20perfil.%0Ahttps%3A%2F%2Fg.page%2Fr%2FCVA-AcfBy6w3EB0%2Freview"
                                                target="_blank" rel="follow"><img
                                                    src="{{ url('/images/write-whatsapp.png') }}"
                                                    style="width:60% !important; height:30px !important;"
                                                    alt="Escríbenos en WhatsApp" /></a>
                                            <br /><br />
                                            <a href="whatsapp://send?text=-%20Agente:%20{{ $inmueble->agent->fullname }}%0A-%20Código:%20{{ $inmueble->code }}%0A-%20Categoría:%20{{ $inmueble->category->name }}%0A-%20Estado:%20{{ $inmueble->status->name }}%0A-%20Precio:%20{{ $inmueble->rental_price != 0 ? '$' . $inmueble->money_rental_price() : '$' . $inmueble->money_sale_price() }}%0A-%20Negociable:%20{{ $inmueble->negotiable }}%0A-%20Área%20Terreno:%20{{ $inmueble->area }} {{ $inmueble->type_area->symbol }}%0A-%20Área%20Construcción:%20{{ $inmueble->built_area }} {{ $inmueble->type_area->symbol }}%0A-%20Zona:%20{{ $inmueble->zone->name }}%0A-%20Piso(s):%20{{ $inmueble->floors }}%0A-%20Habitaciones:%20{{ $inmueble->bedrooms }}%0A-%20Baños:%20{{ $inmueble->bathrooms }}%0A-%20Garaje(s):%20{{ $inmueble->garages }}%0A-%20Amoblado:%20{{ $inmueble->furnished }}%0A-%20Estrato:%20{{ $inmueble->stratum->name }}%0A-%20Condición:%20{{ $inmueble->condition->name }}%0A-%20Antigüedad:%20{{ $inmueble->antiquity() }}%0A%0AClíc%20en%20el%20texto%20azul%20para%20más%20información%20y%20ver%20fotos:%20https://consultamisinmuebles.com/detalle-de-inmueble/{{ $inmueble->slug }}?shared=whatsapp"
                                                target="_blank" rel="follow"><img
                                                    src="{{ url('/images/share-whatsapp.png') }}"
                                                    style="width:60% !important; height:30px !important;"
                                                    alt="Compartir Inmueble en WhatsApp" /></a>
                                            <br /><br />
                                            <div class="fb-save"
                                                data-uri="https://consultamisinmuebles.com/detalle-de-inmueble/{{ $inmueble->slug }}"
                                                data-size="large"></div>
                                            <br /><br />
                                            <div class="fb-like" data-share="true" data-width="450"
                                                data-show-faces="true"></div>
                                            <br /><br />
                                            <a href="https://g.page/r/CVA-AcfBy6w3EB0/review" target="_blank"
                                                rel="follow"><img src="{{ url('/images/review-google.png') }}"
                                                    style="width:60% !important; height:30px !important;"
                                                    alt="Calificanos en Google" /></a>
                                            <br /><br />
                                            <dt class="green-text">Código QR del Inmueble</dt><br /><br />
                                            @php
                                                $propertyUrl = url('detalle-de-inmueble', $inmueble->slug);
                                                $qrPropertySVGClean = '';
                                                try {
                                                    $qrSvg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->margin(1)->generate($propertyUrl);
                                                    $qrPropertySVGClean = preg_replace('/<\?xml.*?\?>\s*/', '', $qrSvg);
                                                } catch (\Exception $e) {
                                                    $errorMsg = $e->getMessage();
                                                }
                                            @endphp
                                            @if ($qrPropertySVGClean != '')
                                                <div style="display:block; margin: 10px 0;">
                                                    <a href="{{ $propertyUrl }}"
                                                        rel="follow" target="_blank" title="{{ $inmueble->title }}" style="display:inline-block;">
                                                        {!! $qrPropertySVGClean !!}
                                                    </a>
                                                </div>
                                            @else
                                                <h4 class="danger">No se pudo generar el código qr del inmueble: {{ isset($errorMsg) ? $errorMsg : '' }}</h4>
                                            @endif
                                        </dl>
                                    </section>
                                    <section class="clearfix hidden-md hidden-lg">
                                        <div class="agent-form">
                                            <h3 class="black-text">Contactar Agente Inmobiliario</h3>
                                            <br />
                                            <form id="form-contact-agent-mobile" method="POST"
                                                action="{{ route('frontoffice.detalle-de-inmueble.store_agent', $inmueble) }}"
                                                class="clearfix">
                                                @csrf
                                                <div class="form-group" style="display:none;">
                                                    <input type="text" name="honeypot_agent_name" value="" autocomplete="off" tabindex="-1">
                                                </div>
                                                <div class="form-group">
                                                    <label for="name_mobile">Nombre<em style="color: red;">*</em></label>
                                                    <input type="text" class="form-control" id="name_mobile"
                                                        name="name" value="{{ old('name') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="email_mobile">Email<em style="color: red;">*</em></label>
                                                    <input type="email" class="form-control" id="email_mobile"
                                                        name="email" value="{{ old('email') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="phone_mobile">Celular<em
                                                            style="color: red;">*</em></label>
                                                    <input type="number" class="form-control" id="phone_mobile"
                                                        name="phone" value="{{ old('phone') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="message_mobile">Mensaje<em
                                                            style="color: red;">*</em></label>
                                                    <textarea class="form-control" id="message_mobile" rows="2" name="message" required>{{ old('message') }}</textarea>
                                                </div>
                                                <div class="form-group">
                                                    Agendar visita al inmueble <em class="green-text">(Requerido)</em>
                                                    <h4 class="green-text">Agendar visita con 24 Horas de anterioridad
                                                    </h4>
                                                </div>
                                                <div class="form-group">
                                                    <label for="date_mobile">Fecha<em style="color: red;">*</em></label>
                                                    <input type="date" class="form-control" id="date_mobile"
                                                        name="date" value="{{ old('date') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="time_mobile">Hora<em style="color: red;">*</em></label>
                                                    <input type="time" class="form-control" id="time_mobile"
                                                        name="time" value="{{ old('time') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group" style="text-align: center; background-color: #000000 !important;">
                                                    <button type="button" class="btn-sm" style="background-color: #000000 !important; border-color: #000000 !important; color: white; width: 100%; font-weight: bold; margin-bottom: 10px;" onclick="openGoogleCalendar('form-contact-agent-mobile')">
                                                        <i class="fa fa-calendar" style="color: white !important;"></i> Guardar en Google Calendario
                                                    </button>
                                                </div>
                                                <div class="form-group form-check">
                                                    <label class="form-check-label" for="accepted_mobile"><input
                                                            type="checkbox" class="form-check-input" id="accepted_mobile"
                                                            name="accepted" required><em style="color: red;">*</em> <a
                                                            href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}"
                                                            target="_blank" class="justify"
                                                            style="font-weight: bold !important;">Acepto políticas
                                                            protección de datos personales</a></label>
                                                </div>
                                                <div class="form-group">
                                                    <input type="hidden" id="type_form_id_mobile" name="type_form_id"
                                                        value="12" />
                                                    <input type="hidden" id="property_id_mobile" name="property_id"
                                                        value="{{ $inmueble->id }}" />
                                                    <input type="hidden" id="agent_id_mobile" name="agent_id"
                                                        value="{{ $inmueble->agent->id }}" />
                                                    <input type="hidden" id="agency_id_mobile" name="agency_id"
                                                        value="{{ $cmi->id }}" />
                                                    <input type="hidden" id="ceo_id_mobile" name="ceo_id"
                                                        value="1" />
                                                    <input type="hidden" id="address_ip_mobile" name="address_ip"
                                                        value="{{ Request::ip() }}" />
                                                    <input type="hidden" id="subject_mobile" name="subject"
                                                        value="Código del Inmueble: {{ $inmueble->code }}" />
                                                    <button type="submit"
                                                        class="g-recaptcha btn pull-right btn-default"
                                                        id="submitButtonMobile"
                                                        data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"
                                                        data-callback='onSubmitMobile' data-action='submit'>Enviar
                                                        Mensaje</button>
                                                </div>
                                            </form>
                                        </div>
                                    </section>
                                    <section class="clearfix">
                                        <header>
                                            <h3 class="green-text">Anuncio Publicitario</h3>
                                        </header>
                                        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
                                            crossorigin="anonymous"></script>
                                        <ins class="adsbygoogle" style="display:block; text-align:center;"
                                            data-ad-layout="in-article" data-ad-format="fluid"
                                            data-ad-client="ca-pub-2525109382075091" data-ad-slot="3384940803"></ins>
                                        <script>
                                            (adsbygoogle = window.adsbygoogle || []).push({});
                                        </script>
                                    </section>
                                </div>
                                <div class="col-md-8 col-sm-12">
                                    <section id="description">
                                        <header>
                                            <h2 class="green-text">Descripción del Inmueble</h2>
                                        </header>
                                        <p id="short-text-description"
                                            style="text-align: justify !important; color: black !important; font-color: black !important;">
                                            {!! $inmueble->description !!}</p>
                                    </section>
                                    @if ($inmueble->main_audio != null)
                                        <header>
                                            <h2 class="green-text">Audio Principal del Inmueble</h2>
                                        </header>
                                        <p class="black-texto" id="short-text-description"
                                            style="text-align: justify !important;">
                                            <audio controls>
                                                <source
                                                    src="{{ url('/properties/audios/' . $inmueble->code . '/main/' . $inmueble->main_audio) }}"
                                                    type="audio/mp3">
                                                Tu navegador no soporta el elemento de audio.
                                            </audio>
                                        </p>
                                    @endif
                                    @if ($inmueble->requirements != null)
                                        <section id="requirement">
                                            <header>
                                                <h2 class="green-text">Requisitos del Inmueble</h2>
                                            </header>
                                            <p class="black-texto" id="short-text-requirements"
                                                style="text-align: justify !important;">{!! $inmueble->requirements !!}</p>
                                        </section>
                                    @endif
                                    @if ($inmueble->inventory != null)
                                        <section id="inventory">
                                            <header>
                                                <h2 class="green-text">Inventario del Inmueble</h2>
                                            </header>
                                            <p class="black-texto" id="short-text-inventory"
                                                style="text-align: justify !important;">{!! $inmueble->inventory !!}</p>
                                            <br />
                                            <a href="javascript:void(0)" id="view-more-inventory"
                                                style="cursor:pointer;"><span class="highlight"><strong> [Mostrar
                                                        más]</strong></span></a>
                                            <p class="black-texto" id="full-text-inventory"
                                                style="display: none !important; text-align: justify !important;">
                                                {!! $inmueble->inventory_br() !!}<br />
                                                <a href="javascript:void(0)" id="view-less-inventory"
                                                    style="cursor:pointer;"><span class="highlight"><strong> [Mostrar
                                                            menos]</strong></span></a>
                                            </p>
                                        </section>
                                    @endif
                                    <section id="property-features">
                                        <header>
                                            <h2 class="green-text">Características del Inmueble</h2>
                                        </header>
                                        <h3 class="black-text">Internas</h3>
                                        <ul class="lista-ul list-unstyled property-features-list">
                                            @if (is_array($inmueble->internal_attributes))
                                                @foreach ($internal_attributes as $internal_attribute)
                                                    @if (in_array($internal_attribute->id, $inmueble->internal_attributes))
                                                        <li class="lista-chulo"><span
                                                                class="black-texto">{{ $internal_attribute->name }}</span>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            @else
                                                <li>No se seleccionaron características internas</li>
                                            @endif
                                        </ul>
                                        <h3 class="black-text">Externas</h3>
                                        <ul class="lista-ul list-unstyled property-features-list">
                                            @if (is_array($inmueble->external_attributes))
                                                @foreach ($external_attributes as $external_attribute)
                                                    @if (in_array($external_attribute->id, $inmueble->external_attributes))
                                                        <li class="lista-chulo"><span
                                                                class="black-texto">{{ $external_attribute->name }}</span>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            @else
                                                <li>No se seleccionaron características externas</li>
                                            @endif
                                        </ul>
                                        <h3 class="black-text">Sector</h3>
                                        <ul class="lista-ul list-unstyled property-features-list">
                                            @if (is_array($inmueble->industry_attributes))
                                                @foreach ($industry_attributes as $industry_attribute)
                                                    @if (in_array($industry_attribute->id, $inmueble->industry_attributes))
                                                        <li class="lista-chulo"><span
                                                                class="black-texto">{{ $industry_attribute->name }}</span>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            @else
                                                <li>No se seleccionaron características del sector</li>
                                            @endif
                                        </ul>
                                        <h3 class="black-text">Entidades</h3>
                                        <ul class="lista-ul list-unstyled property-features-list">
                                            @if (is_array($inmueble->entities))
                                                @foreach ($entities as $entity)
                                                    @if (in_array($entity->id, $inmueble->entities))
                                                        <li class="lista-chulo"><span
                                                                class="black-texto">{{ $entity->name }}</span></li>
                                                    @endif
                                                @endforeach
                                            @else
                                                <li>No se seleccionaron entidades cercanas</li>
                                            @endif
                                        </ul>
                                    </section>

                                    <!-- INICIO SECCIÓN TIPOS DE CRÉDITO (Full ancho dentro del contenedor, 3 columnas) -->
                                    <section id="tipos-de-credito" class="clearfix" style="margin-top: 40px; margin-bottom: 40px; width: 100%;">
                                        <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; margin-bottom: 30px; display: flex; align-items: center;">
                                            <i class="fa fa-info-circle" style="font-size: 24px; margin-right: 15px; color: #555;"></i>
                                            <p style="margin: 0; color: #555; font-size: 13px; text-align: justify; line-height: 1.4;">El resultado de la simulación mostrará las posibles opciones de crédito de nuestros aliados bancarios. Valor referencial. Sujeto a las políticas de crédito y riesgo de la entidad financiera. No incluyen costos adicionales.</p>
                                        </div>

                                        <header>
                                            <h2 style="font-weight: bold; color: black; font-size: 24px; margin-bottom: 25px;">Conoce sobre los diferentes tipos de crédito</h2>
                                        </header>

                                        <div class="row">
                                            <!-- Crédito hipotecario -->
                                            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                                    <div style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                                        <i class="fa fa-home" style="font-size: 24px; color: #0f5132;"></i>
                                                    </div>
                                                    <h4 style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">Crédito hipotecario</h4>
                                                </div>
                                                <p style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                                    Financiación a mediano o largo plazo para la compra de vivienda, puedes financiar hasta el 70% del valor del inmueble que deseas comprar quedando este como garantía de pago.
                                                </p>
                                                <a href="{{ route('frontoffice.simulador-hipotecario') }}" style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                                    Simula tu crédito &nbsp; >
                                                </a>
                                            </div>

                                            <!-- Leasing habitacional -->
                                            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                                    <div style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                                        <i class="fa fa-building" style="font-size: 24px; color: #0f5132;"></i>
                                                    </div>
                                                    <h4 style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">Leasing habitacional</h4>
                                                </div>
                                                <p style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                                    Financiación de vivienda a mediano o largo plazo a través de un contrato de arrendamiento con opción de compra, puedes financiar hasta el 80% del valor del inmueble.
                                                </p>
                                                <a href="{{ route('frontoffice.simulador-leasing') }}" style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                                    Simula tu crédito &nbsp; >
                                                </a>
                                            </div>

                                            <!-- Compra de cartera hipotecaria -->
                                            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                                    <div style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                                        <i class="fa fa-exchange" style="font-size: 24px; color: #0f5132;"></i>
                                                    </div>
                                                    <h4 style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">Compra de cartera hipotecaria</h4>
                                                </div>
                                                <p style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                                    Reduce tu cuota mensual y mejora tus tasas de interés con solo un clic. ¡Simula y solicita tu compra de cartera ahora, descubre cuánto puedes ahorrar!
                                                </p>
                                                <a href="{{ route('frontoffice.simulador-cartera') }}" style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                                    Simula tu compra de cartera &nbsp; >
                                                </a>
                                            </div>

                                            <!-- Simulador de gastos notariales -->
                                            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                                    <div style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                                        <i class="fa fa-file-text-o" style="font-size: 24px; color: #0f5132;"></i>
                                                    </div>
                                                    <h4 style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">Simulador de gastos notariales</h4>
                                                </div>
                                                <p style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                                    Nuestro simulador te muestra los costos legales al comprar un inmueble. Ahorra dinero y evita confusiones en el proceso de compra.
                                                </p>
                                                <a href="{{ route('frontoffice.simulador-gastos') }}" style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                                    Simula tus gastos notariales &nbsp; >
                                                </a>
                                            </div>

                                            <!-- Libre inversión -->
                                            <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                                    <div style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                                        <i class="fa fa-money" style="font-size: 24px; color: #0f5132;"></i>
                                                    </div>
                                                    <h4 style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">Libre inversión</h4>
                                                </div>
                                                <p style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                                    Préstamo de dinero a corto plazo con cuotas fijas en pesos, que te permitirá financiar gastos o proyectos para tu inmueble.
                                                </p>
                                                <a href="javascript:void(0)" class="text-muted" style="border: 1px solid #ccc; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; cursor: default; color: #999;">
                                                    Próximamente &nbsp; >
                                                </a>
                                            </div>
                                        </div>
                                    </section>
                                    <!-- FIN SECCIÓN TIPOS DE CRÉDITO -->
                                    @if (!is_null($inmueble->main_plan))
                                        @php $planos = 1; @endphp
                                        <section id="floor-plans">
                                            <div class="floor-plans">
                                                <header>
                                                    <h2 class="green-text">Plano Principal del Inmueble</h2>
                                                </header>
                                                <img src="{{ url('properties/plans/' . $inmueble->code . '/' . 'main/' . $inmueble->main_plan) }}"
                                                    alt="{{ $inmueble->title . ' | ' . config('app.name') }}"
                                                    class="image-popup image-responsive"
                                                    style="width:100% !important; height:400px !important;" />
                                            </div>
                                        </section>
                                    @endif
                                    @if ($planos == 1)
                                        <section id="floor-plans">
                                            <div class="floor-plans">
                                                <header>
                                                    <h2 class="green-text">Planos del Inmueble</h2>
                                                </header>
                                                <div class="row container d-flex justify-content-center">
                                                    <div class="col s12 m12 l12">
                                                        <table class="striped responsive">
                                                            <tbody class="black-text">
                                                                <div class="masonry-gallery-wrapper">
                                                                    <div class="popup-gallery">
                                                                        <div class="gallery-sizer"></div>
                                                                        <div class="row">
                                                                            <div
                                                                                class="col s12 m12 l12 list-order-by-asc-vertical container d-flex justify-content-center">
                                                                                @if (!is_null($inmueble->plans))
                                                                                    <div class="row">
                                                                                        @php $count = 1; @endphp
                                                                                        @foreach (glob('properties/plans/' . $inmueble->code . '/others' . '/*') as $plan)
                                                                                            @for ($i = 2; $i <= count(glob('properties/plans/' . $inmueble->code . '/others' . '/*')); $i++)
                                                                                                @if ($i % 3 == 0)
                                                                                                    <a href="{{ url('properties/plans/' . $inmueble->code . '/' . 'others/' . $inmueble->code . '-' . $count . '.jpg') }}"
                                                                                                        class="listOrderByAscVertical"
                                                                                                        alt="{{ $inmueble->title }}"
                                                                                                        title="{{ $inmueble->title }}">
                                                                                                        <img src="{{ url('properties/plans/' . $inmueble->code . '/' . 'others/' . $inmueble->code . '-' . $count . '.jpg') }}"
                                                                                                            class="img-fluid"
                                                                                                            alt="{{ $inmueble->code . '(' . $count . ')' }}"
                                                                                                            style="margin-left: 10px; margin-right: 10px; margin-top: 10px; margin-bottom: 10px; width:90px !important; height:90px !important;" />
                                                                                                    </a>
                                                                                                @endif
                                                                                            @endfor
                                                                                            @php $count = $count + 1; @endphp
                                                                                        @endforeach
                                                                                    </div>
                                                                                @else
                                                                                    <strong
                                                                                        style="text-align:left !important;"
                                                                                        class="data-forced">No se
                                                                                        adjuntaron planos del
                                                                                        inmueble</strong>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                    </div>
                                                    </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                </div>
                        </section>
                        {{-- <section id="floor-plans2">
                                    <div class="floor-plans2">
                                        <header><h2 class="green-text">Planos del Inmueble</h2></header>
                                        @php $count = 1; @endphp
                                        @foreach (glob('properties/plans/' . $inmueble->code . '/others' . '/*') as $plans)
                                            <div class="property-slide2">
                                                <img src="{{ asset('properties/plans/'.$inmueble->code.'/'.'others/'.$inmueble->code.'-'.$count.'.jpg') }}" alt="{{ $inmueble->title.' | '.config('app.name') }}" class="image-popup image-responsive" height="468" style="width:100%; height:468px;" />
                                            </div>
                                        @php $count = $count + 1; @endphp
                                        @endforeach
                                    </div>
                                </section> --}}
                        @endif
                        @if (!is_null($inmueble->main_video))
                            <section>
                                <h2 class="green-text">Video del Inmueble</h2>
                                <video controls muted autoplay preload="auto"
                                    poster="{{ url('properties/photos/' . $inmueble->code . '/' . 'main/' . $inmueble->main_photo) }}"
                                    style="width:100%; height:360px;" height="360"
                                    title="{{ $inmueble->title . ' | ' . config('app.name') }}">
                                    <source
                                        src="{{ url('properties/videos/' . $inmueble->code . '/' . 'main/' . $inmueble->main_video) }}"
                                        type="video/mp4" />
                                    {{-- <source src="{{ $inmueble->main_video }}" type="video/webm" />
                                        <source src="{{ $inmueble->main_video }}" type="video/ogg" /> --}}
                                    Tu navegador no soporta HTML5 Video
                                </video>
                            </section>
                        @endif
                        @if (!is_null($inmueble->link_youtube))
                            <section>
                                <h2 class="green-text">Video de YouTube</h2>
                                <iframe style="width:100% !important; height:305px !important;" height="305"
                                    src="https://www.youtube.com/embed/{{ substr($inmueble->link_youtube, 17) }}"
                                    title="{{ $inmueble->title . ' | ' . config('app.name') }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen></iframe>
                            </section>
                        @endif
                        @if (!is_null($inmueble->link_facebook))
                            <section>
                                <h2 class="green-text">Video de Facebook</h2>
                                <div class="fb-video" data-href="{!! $inmueble->link_facebook !!}" data-width="550"
                                    data-show-text="true">
                                    <blockquote cite="{!! $inmueble->link_facebook !!}" class="fb-xfbml-parse-ignore"><a
                                            href="{!! $inmueble->link_facebook !!}">Compartir a tus amigos</a>
                                        <p>Compartir a tus amigos en facebook.</p>Publicado por <a
                                            href="{!! $inmueble->link_facebook !!}">Facebook</a>
                                        {{ $inmueble->createdData() }}
                                    </blockquote>
                                </div>
                            </section>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                        @endif
                        @if (!is_null($inmueble->map_code))
                            <section id="property-map">
                                <header>
                                    <h2 class="green-text">Google Maps del Inmueble</h2>
                                </header>
                                <div class="property-detail-map-wrapper">
                                    <div class="property-detail-map"
                                        style="width:100% !important; height:400px !important;">{!! $inmueble->map_code !!}
                                    </div>
                                </div>
                            </section>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <section id="property-map">
                                <header>
                                    <h2 class="green-text">Waze Maps del Inmueble</h2>
                                </header>
                                <div class="property-detail-map-wrapper" style="width:100% !important;">
                                    <div class="property-detail-map"
                                        style="width:100% !important; height:500px !important;"><iframe style="width:100% !important;"
                                            src="https://embed.waze.com/es/iframe?zoom=16&lat={{ $inmueble->latitude }}&lon={{ $inmueble->longitude }}&pin=1"
                                             height="500"></iframe></div>
                                </div>
                            </section>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                            <p>&nbsp;</p>
                        @endif
                        {{--<section>
                            <header>
                                <h2 class="green-text">Código de Barras del Inmueble</h2>
                            </header>
                            @if (!is_null($inmueble->barcode))
                                <a href="{{ $inmueble->fullUrl }}" rel="follow" target="_blank"><img
                                        src="{{ asset('properties/codes/barcodes/' . $inmueble->barcode) }}"
                                        width="550" height="80" alt="{{ $inmueble->title }}"
                                        title="{{ $inmueble->title }}" /></a>
                            @else
                                <h4 class="danger">No se generó el código de barras del inmueble...</h4>
                            @endif
                        </section>
                        <section>
                            <h2 class="green-text">Comentar el Inmueble</h2>
                            <div class="fb-comments"
                                data-href="{{ url('https://consultamisinmuebles.com/detalle-de-inmueble', $inmueble) }}"
                                target="_self" rel="follow" data-width="" data-numposts="5"></div>
                        </section>

                        <section id="property-rating">
                                    <header><h2>Calificación</h2></header>
                                    <div class="clearfix">
                                        <aside>
                                            <header>Su Calificación</header>
                                            <div class="rating rating-user">
                                                <div class="inner"></div>
                                            </div>
                                        </aside>
                                        <figure>
                                            <header>Calificación General</header>
                                            <div class="rating rating-overall" data-score="4"></div>
                                        </figure>
                                    </div>
                                    <div class="rating-form">
                                        <header>¡Gracias! Por favor describa su calificación</header>
                                        <form role="form" id="form-rating" method="post"  class="clearfix">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="form-rating-name">Nombre<em style="color: red;">*</em></label>
                                                        <input type="text" class="form-control" id="form-rating-name" name="form-rating-name" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="form-rating-email">Email<em style="color: red;">*</em></label>
                                                        <input type="email" class="form-control" id="form-rating-email" name="form-rating-email" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="form-rating-message">Mensaje<em style="color: red;">*</em></label>
                                                        <textarea class="form-control" id="form-rating-message" rows="6" name="form-rating-message" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="btn pull-right btn-default" id="form-rating-submit">Enviar un mensaje</button>
                                            </div>
                                            <div id="form-rating-status"></div>
                                        </form>
                                    </div>
                        </section>

                        <section id="video-presentation">
                            <header><h2>Video de Presentación</h2></header>
                            <div class="video">
                                <iframe src="//player.vimeo.com/video/34741214?title=0&amp;byline=0&amp;portrait=0&amp;color=ffffff" width="500" height="281" ></iframe>
                            </div>
                        </section>
                         --}}
                    </div>
                    <div class="col-md-12 col-sm-12">
                        <section id="contact-agent">
                            <header>
                                <h2 class="green-text">Agente Inmobiliario</h2>
                            </header>
                            <div class="row">
                                <section class="agent-form">
                                    <div class="col-md-7 col-sm-12">
                                        <aside class="agent-info clearfix">
                                            <figure style="text-align: left;">
                                                <a href="{{ url('detalle-de-agente', $inmueble->agent->slug) }}"><img
                                                        src="{{ asset('images/users/photos/' . $inmueble->agent->photo) }}"
                                                        class="thumbnail zoom"
                                                        style="width:130px !important; height:130px !important;"
                                                        alt="{{ $inmueble->agent->fullname . ' | ' . config('app.name') }}"
                                                        title="{{ $inmueble->agent->fullname . ' | ' . config('app.name') }}" />
                                                    <h3 class="black-text">{{ $inmueble->agent->fullname }}</h3>
                                                    <h4 class="green-text" style="text-align: left;">Código QR del
                                                        Agente</h4><br />
                                                    @php
                                                        $agentUrl = url('detalle-de-agente', $inmueble->agent->slug);
                                                        $qrAgentSVGClean = '';
                                                        try {
                                                            $qrSvg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(130)->margin(1)->generate($agentUrl);
                                                            $qrAgentSVGClean = preg_replace('/<\?xml.*?\?>\s*/', '', $qrSvg);
                                                        } catch (\Exception $e) {
                                                            $errorMsgAgent = $e->getMessage();
                                                        }
                                                    @endphp
                                                    @if ($qrAgentSVGClean != '')
                                                        <div style="text-align: left; margin: 10px 0;" title="{{ $inmueble->agent->fullname }}">
                                                            {!! $qrAgentSVGClean !!}
                                                        </div>
                                                    @else
                                                        <h4 class="danger" style="text-align: left;">No se pudo generar el código qr del agente: {{ isset($errorMsgAgent) ? $errorMsgAgent : '' }}</h4>
                                                    @endif
                                                </a>
                                            </figure>
                                            <div class="agent-contact-info">
                                                <h3 class="black-text">{{ $inmueble->agent->fullname }}</h3>
                                                <p><i>"{{ $inmueble->agent->description }}"</i></p>
                                                <dl>
                                                    <dt>Código:</dt>
                                                    <dd class="green-text">
                                                        <strong>{{ $inmueble->agent->code }}</strong>
                                                    </dd>
                                                    <dt>Celular:</dt>
                                                    <dd><span id="myphone"
                                                            style="font-weight:bold;">{{ $inmueble->agent->phone_two }}</span>
                                                        <a id="show-hide" href="javascript:void(0)"
                                                            class="tag price">Mostrar número</a>
                                                    </dd>
                                                    <dt>Email:</dt>
                                                    <dd><a
                                                            href="mailto:{{ $inmueble->agent->email_two }}">{{ $inmueble->agent->email_two }}</a>
                                                    </dd>
                                                    <hr />
                                                    <dt>WhatsApp:</dt>
                                                    <dd><span class="tag price"><a
                                                                href="https://wa.me/57{{ $inmueble->agent->phone }}?text=Hola%20{{ $inmueble->agent->fullname }},%20me%20interesa%20el%20inmueble%20con%20código%20{{ $inmueble->code }}...Este%20es%20el%20link:%20https://consultamisinmuebles.com/detalle-de-inmueble/{{ $inmueble->slug }}"
                                                                target="_blank" style="color: white"
                                                                rel="follow">Enviar mensaje</a></span></dd>
                                                    <dt>Facebook:</dt>
                                                    <dd><a href="https://www.facebook.com/consultamisinmuebles"
                                                            target="_blank" rel="follow"
                                                            title="Síguenos en Facebook">@consultamisinmuebles</a></dd>
                                                    <dt>Instagram:</dt>
                                                    <dd><a href="https://www.instagram.com/consultamisinmuebles"
                                                            target="_blank" rel="follow"
                                                            title="Síguenos en Instagram">@consultamisinmuebles</a>
                                                    </dd>
                                                    <dt>YouTube:</dt>
                                                    <dd><a href="https://www.youtube.com/@consultamisinmuebles"
                                                            target="_blank" rel="follow"
                                                            title="Síguenos en YouTube">@consultamisinmuebles</a></dd>
                                                    <dt>TikTok:</dt>
                                                    <dd><a href="https://www.tiktok.com/consultamisinmuebles"
                                                            target="_blank" rel="follow"
                                                            title="Síguenos en TikTok">@consultamisinmuebles</a></dd>
                                                </dl>
                                                <hr>
                                                {{-- <a href="#{{ url('detalle-de-agente', $inmueble->agent->slug) }}" class="link-arrow"><strong>Ver Perfil Completo</strong></a> --}}
                                                <br /><br /><strong>Código de Barras del Agente</strong>
                                                @if (!is_null($inmueble->agent->barcode))
                                                    <img src="{{ asset('images/users/barcodes/' . $inmueble->agent->barcode) }}"
                                                        width="350" height="60"
                                                        alt="{{ $inmueble->agent->fullname }}"
                                                        title="{{ $inmueble->agent->fullname }}" />
                                                @else
                                                    <h4 class="danger">No se generó el código de barras del agente...
                                                    </h4>
                                                @endif
                                            </div>
                                        </aside>
                                    </div>
                                    <div class="col-md-5 col-sm-12 hidden-xs hidden-sm">
                                        <div class="agent-form">
                                            <h3 class="black-text">Contactar Agente Inmobiliario</h3>
                                            <br />
                                            <form id="form-contact-agent" method="POST"
                                                action="{{ route('frontoffice.detalle-de-inmueble.store_agent', $inmueble) }}"
                                                class="clearfix">
                                                @csrf
                                                <div class="form-group" style="display:none;">
                                                    <input type="text" name="honeypot_agent_name" value="" autocomplete="off" tabindex="-1">
                                                </div>
                                                <div class="form-group">
                                                    <label for="name">Nombre<em style="color: red;">*</em></label>
                                                    <input type="text" class="form-control" id="name"
                                                        name="name" value="{{ old('name') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="email">Email<em style="color: red;">*</em></label>
                                                    <input type="email" class="form-control" id="email"
                                                        name="email" value="{{ old('email') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="phone">Celular<em
                                                            style="color: red;">*</em></label>
                                                    <input type="number" class="form-control" id="phone"
                                                        name="phone" value="{{ old('phone') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="message">Mensaje<em
                                                            style="color: red;">*</em></label>
                                                    <textarea class="form-control" id="message" rows="2" name="message" required>{{ old('message') }}</textarea>
                                                </div>
                                                <div class="form-group">
                                                    Agendar visita al inmueble <em class="green-text">(Requerido)</em>
                                                    <h4 class="green-text">Agendar visita con 24 Horas de anterioridad
                                                    </h4>
                                                </div>
                                                <div class="form-group">
                                                    <label for="date">Fecha<em style="color: red;">*</em></label>
                                                    <input type="date" class="form-control" id="date"
                                                        name="date" value="{{ old('date') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group">
                                                    <label for="time">Hora<em style="color: red;">*</em></label>
                                                    <input type="time" class="form-control" id="time"
                                                        name="time" value="{{ old('time') }}" required
                                                        autocomplete="off">
                                                </div>
                                                <div class="form-group" style="text-align: center;">
                                                    <button type="button" class="btn btn-primary btn-sm" style="background-color: #000000 !important; border-color: #000000 !important; color: white; width: 100%; font-weight: bold; margin-bottom: 10px;" onclick="openGoogleCalendar('form-contact-agent')">
                                                        <i class="fa fa-calendar" style="color: white !important;"></i> Guardar en Google Calendar
                                                    </button>
                                                </div>
                                                <div class="form-group form-check">
                                                    <label class="form-check-label" for="accepted"><input
                                                            type="checkbox" class="form-check-input" id="accepted"
                                                            name="accepted" required><em style="color: red;">*</em> <a
                                                            href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}"
                                                            target="_blank" class="justify"
                                                            style="font-weight: bold !important;">Acepto políticas
                                                            protección de datos personales</a></label>
                                                </div>
                                                <div class="form-group">
                                                    <input type="hidden" id="type_form_id" name="type_form_id"
                                                        value="12" />
                                                    <input type="hidden" id="property_id" name="property_id"
                                                        value="{{ $inmueble->id }}" />
                                                    <input type="hidden" id="agent_id" name="agent_id"
                                                        value="{{ $inmueble->agent->id }}" />
                                                    <input type="hidden" id="agency_id" name="agency_id"
                                                        value="{{ $cmi->id }}" />
                                                    <input type="hidden" id="ceo_id" name="ceo_id"
                                                        value="1" />
                                                    <input type="hidden" id="address_ip" name="address_ip"
                                                        value="{{ Request::ip() }}" />
                                                    <input type="hidden" id="subject" name="subject"
                                                        value="Código del Inmueble: {{ $inmueble->code }}" />
                                                    {{-- <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response"> --}}
                                                    <button type="submit"
                                                        class="g-recaptcha btn pull-right btn-default"
                                                        id="submitButton"
                                                        data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"
                                                        data-callback='onSubmit' data-action='submit'>Enviar
                                                        Mensaje</button>
                                                </div>{{--
                                                        @if (Session::has('success'))
                                                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                                                            <div id="form-contact-agent-status">{{ Session::get('success') }}</div>
                                                        @endif --}}
                                            </form>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </section>
                        <hr class="thick">
                        <section id="similar-properties">
                            <header>
                                <h2 class="no-border green-text">Inmuebles Similares</h2>
                            </header>
                            <div class="row">
                                @foreach ($similarProperties as $similarProperty)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="property">
                                            <a href="{{ url('detalle-de-inmueble', $similarProperty) }}" target="_self"
                                                rel="follow">
                                                <div class="property-image">
                                                    <img alt="{{ $similarProperty->title . ' | ' . config('app.name') }}"
                                                        src="{{ url('properties/photos/' . $similarProperty->code . '/' . 'main/' . $similarProperty->main_photo) }}"
                                                        class="image-popup image-responsive"
                                                        style="width:100% !important; height:200px !important;">
                                                </div>
                                                <div class="overlay">
                                                    <div class="info">
                                                        <div class="tag price">
                                                            {{ $similarProperty->rental_price != 0 ? '$' . $similarProperty->money_rental_price() : '$' . $similarProperty->money_sale_price() }}
                                                        </div>
                                                        <h3>{{ $similarProperty->status->name . ' ' . $similarProperty->category->name }}
                                                        </h3>
                                                        <figure>en
                                                            {{ $similarProperty->neighborhood->neighborhood_name . ' de ' . $similarProperty->state->state_name . ', ' . $similarProperty->city->city_name }}
                                                        </figure>
                                                    </div>
                                                    <ul class="additional-info">
                                                        <li>
                                                            <header>Área:</header>
                                                            <figure title="{{ $similarProperty->type_area->name }}">
                                                                {{ $similarProperty->total_area }}{{ $similarProperty->type_area->symbol }}
                                                            </figure>
                                                        </li>
                                                        <li>
                                                            <header>Piso(s):</header>
                                                            <figure>{{ $similarProperty->floors }}</figure>
                                                        </li>
                                                        <li>
                                                            <header>Cuartos:</header>
                                                            <figure>{{ $similarProperty->bedrooms }}</figure>
                                                        </li>
                                                        <li>
                                                            <header>Baños:</header>
                                                            <figure>{{ $similarProperty->bathrooms }}</figure>
                                                        </li>
                                                        <li>
                                                            <header>Garajes:</header>
                                                            <figure>{{ $similarProperty->garages }}</figure>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                        <hr class="thick">
                        {{--
                                <section id="comments">
                                    <header><h2 class="no-border">Comentarios</h2></header>
                                    <ul class="comments">
                                        <li class="comment">
                                            <figure>
                                                <div class="image">
                                                    <img alt="" src="assets/img/client-01.jpg">
                                                </div>
                                            </figure>
                                            <div class="comment-wrapper">
                                                <div class="name pull-left">Catherine Brown</div>
                                                <span class="date pull-right"><span class="fa fa-calendar"></span>12.05.2014</span>
                                                <div class="rating rating-individual" data-score="4"></div>
                                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla vestibulum, sem ut sollicitudin consectetur,
                                                    augue diam ornare massa, ac vehicula leo turpis eget purus. Nunc pellentesque vestibulum mauris, eget suscipit
                                                    mauris imperdiet vel. Nulla et massa metus. Nam porttitor quam eget ante elementum consectetur. Aenean ac nisl
                                                    et nulla placerat suscipit eu a mauris. Curabitur quis augue condimentum, varius mi in, ultricies velit.
                                                    Suspendisse potenti.
                                                </p>
                                                <a href="#" class="reply"><span class="fa fa-reply"></span>Reply</a>
                                                <hr>
                                            </div>
                                        </li>
                                        <li>
                                            <ul class="comments-child">
                                                <li class="comment">
                                                    <figure>
                                                        <div class="image">
                                                            <img alt="" src="assets/img/agent-01.jpg">
                                                        </div>
                                                    </figure>
                                                    <div class="comment-wrapper">
                                                        <div class="name">John Doe</div>
                                                        <span class="date"><span class="fa fa-calendar"></span>24.06.2014</span>
                                                        <div class="rating rating-individual" data-score="3"></div>
                                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla vestibulum, sem ut sollicitudin consectetur,
                                                            augue diam ornare massa, ac vehicula leo turpis eget purus. Nunc pellentesque vestibulum mauris, eget suscipit
                                                            mauris.
                                                        </p>
                                                        <a href="#" class="reply"><span class="fa fa-reply"></span>Reply</a>
                                                        <hr>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="comment">
                                            <figure>
                                                <div class="image">
                                                    <img alt="" src="assets/img/user-02.jpg">
                                                </div>
                                            </figure>
                                            <div class="comment-wrapper">
                                                <div class="name">John Doe</div>
                                                <span class="date"><span class="fa fa-calendar"></span>08.05.2014</span>
                                                <div class="rating rating-individual" data-score="5"></div>
                                                <p>Quisque iaculis neque at dui cursus posuere. Sed tristique pharetra orci, eu malesuada ante tempus nec.
                                                    Phasellus enim odio, facilisis et ante vel, tempor congue sapien. Praesent eget ligula
                                                    eu libero cursus facilisis vel non arcu. Sed vitae quam enim.
                                                </p>
                                                <a href="#" class="reply"><span class="fa fa-reply"></span>Reply</a>
                                                <hr>
                                            </div>
                                        </li>
                                    </ul>
                                </section>
                                --}}
                    </div>
                </div>
                </section>
            </div>

            <div class="col-md-3 col-sm-3">
                <section id="sidebar">
                    <aside id="edit-search">
                        <div class="agent-form">
                            <h3 class="black-text">Contactar Agente Inmobiliario</h3>
                            <br />
                            <form id="form-contact-agent-sidebar" method="POST"
                                action="{{ route('frontoffice.detalle-de-inmueble.store_agent', $inmueble) }}"
                                class="clearfix">
                                @csrf
                                  <div class="form-group" style="display:none;">
                                      <input type="text" name="honeypot_agent_name" value="" autocomplete="off" tabindex="-1">
                                  </div>
                                <div class="form-group">
                                    <label for="name">Nombre<em style="color: red;">*</em></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name') }}" required autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email<em style="color: red;">*</em></label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email') }}" required autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="phone">Celular<em style="color: red;">*</em></label>
                                    <input type="number" class="form-control" id="phone" name="phone"
                                        value="{{ old('phone') }}" required autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="message">Mensaje<em style="color: red;">*</em></label>
                                    <textarea class="form-control" id="message" rows="2" name="message" required>{{ old('message') }}</textarea>
                                </div>
                                <div class="form-group">
                                    Agendar visita al inmueble <em class="green-text">(Requerido)</em>
                                    <h4 class="green-text">Agendar visita con 24 Horas de anterioridad</h4>
                                </div>
                                <div class="form-group">
                                    <label for="date">Fecha<em style="color: red;">*</em></label>
                                    <input type="date" class="form-control" id="date" name="date"
                                        value="{{ old('date') }}" required autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="time">Hora<em style="color: red;">*</em></label>
                                    <input type="time" class="form-control" id="time" name="time"
                                        value="{{ old('time') }}" required autocomplete="off">
                                </div>
                                <div class="form-group" style="text-align: center;">
                                    <button type="button" class="btn btn-primary btn-sm" style="background-color: #000000 !important; border-color: #000000 !important; color: white; width: 100%; font-weight: bold; margin-bottom: 10px;" onclick="openGoogleCalendar('form-contact-agent-sidebar')">
                                        <i class="fa fa-calendar" style="color: white !important;"></i> Guardar en Google Calendar
                                    </button>
                                </div>
                                <div class="form-group form-check">
                                    <label class="form-check-label" for="accepted"><input type="checkbox"
                                            class="form-check-input" id="accepted" name="accepted" required><em
                                            style="color: red;">*</em> <a
                                            href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}"
                                            target="_blank" class="justify"
                                            style="font-weight: bold !important;">Acepto políticas protección de datos
                                            personales</a></label>
                                </div>
                                <div class="form-group">
                                    <input type="hidden" id="type_form_id" name="type_form_id" value="12" />
                                    <input type="hidden" id="property_id" name="property_id"
                                        value="{{ $inmueble->id }}" />
                                    <input type="hidden" id="agent_id" name="agent_id"
                                        value="{{ $inmueble->agent->id }}" />
                                    <input type="hidden" id="agency_id" name="agency_id"
                                        value="{{ $cmi->id }}" />
                                    <input type="hidden" id="ceo_id" name="ceo_id" value="1" />
                                    <input type="hidden" id="address_ip" name="address_ip"
                                        value="{{ Request::ip() }}" />
                                    <input type="hidden" id="subject" name="subject"
                                        value="Código del Inmueble: {{ $inmueble->code }}" />
                                    {{-- <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response"> --}}
                                    <button type="submit" class="g-recaptcha btn pull-right btn-default"
                                        id="submitButtonSidebar" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"
                                        data-callback='onSubmitSidebar' data-action='submit'>Enviar Mensaje</button>
                                </div>{{--
                                    @if (Session::has('success'))
                                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                                        <div id="form-contact-agent-status">{{ Session::get('success') }}</div>
                                    @endif --}}
                            </form>
                        </div>
                        <br />
                        <h3 class="black-text">Consulta de Inmuebles</h3>
                        <form role="form" id="form-sidebar" class="form-search" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET">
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
                                        <option value="{{ $country->country_code }}">{{ $country->country_name }}
                                        </option>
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
                                <button type="submit" class="btn btn-default">Consultar Inmueble
                                    Ahora</button>
                            </div>
                        </form>
                    </aside>
                    @include('theme.frontoffice.layouts.includes.similar-properties')
                    @include('theme.frontoffice.layouts.includes.featured-properties')
                    <aside id="our-guides">
                        <header>
                            <h3 class="green-text">Nuestra FanPage</h3>
                        </header>
                        <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/"
                            data-tabs="timeline" data-width="" data-height="" data-small-header="true"
                            data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                            <blockquote cite="https://www.facebook.com/consultamisinmuebles/"
                                class="fb-xfbml-parse-ignore"><a
                                    href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a>
                            </blockquote>
                        </div>
                    </aside>
                    {{-- <aside id="our-guides">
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
                        </aside> --}}
                </section>
            </div>
        </div>
    </div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
    <span style="display:none;">{{ $fullUrl = Request::fullUrl() }}</span>
    </div>
    <!--[if gt IE 8]>
<script type="text/javascript" src="assets/js/ie.js"></script>
<![endif]-->
    @include('theme.frontoffice.layouts.includes.foot')
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/js/clipboard.min.js') }}"></script>
    <script type="text/javascript" charset="utf8"
        src="{{ asset('assets/backoffice/vendors/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/vendors/imagesloaded.pkgd.min.js') }}">
    </script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/js/scripts/media-gallery-page.min.js') }}">
    </script>
    <script type="text/javascript" charset="utf8" src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>
    <script type="text/javascript" charset="utf8">
        function trackLeadEvent() {
            if (typeof gtag === 'function') {
                gtag('event', 'generate_lead', {
                    'event_category': 'Engagement',
                    'event_label': 'Contact Agent'
                });
            }
        }
        function onSubmit(token) {
            trackLeadEvent();
            document.getElementById("form-contact-agent").submit();
        }
        function onSubmitSidebar(token) {
            trackLeadEvent();
            document.getElementById("form-contact-agent-sidebar").submit();
        }
        function onSubmitMobile(token) {
            trackLeadEvent();
            document.getElementById("form-contact-agent-mobile").submit();
        }
        $("#myphone").hide();
        $('#show-hide').click(function() {
            $('#myphone').toggle();
            var textoEnlace = $('#myphone').is(':visible') ? 'Ocultar número' : 'Mostrar número';
            $(this).text(textoEnlace);
            event.preventDefault();
        });
        var boton = document.getElementById("copiador");
        boton.addEventListener("click", copiarAlPortapapeles, false);

        function copiarAlPortapapeles() {
            var enlace = document.getElementById("enlace");
            var inputFalso = document.createElement("input");
            inputFalso.setAttribute("value", enlace.innerHTML);
            document.body.appendChild(inputFalso);
            inputFalso.select();
            document.execCommand("copy");
            document.body.removeChild(inputFalso);
            alert("Copiado al portapapeles!");
        }
        var propertyId = 0;
        google.maps.event.addDomListener(window, 'load', initMap(propertyId));
        $(window).load(function() {
            initializeOwl(false);
        });

        function display() {
            window.print();
        }
        CKEDITOR.replace('short-text-description');

        // Limpiar URL de campos vacíos en el buscador
        $('#form-sidebar').submit(function() {
            $(this).find(':input').filter(function() { return !this.value; }).attr('disabled', 'disabled');
            return true;
        });

        // Add to Google Calendar Logic
        function openGoogleCalendar(formId) {
            var form = document.getElementById(formId);
            var dateInput = form.querySelector('input[type="date"]').value;
            var timeInput = form.querySelector('input[type="time"]').value;

            if (!dateInput || !timeInput) {
                alert("Por favor, selecciona una fecha y una hora para generar tu recordatorio en Google Calendar.");
                return;
            }

            var startStr = dateInput.replace(/-/g, '') + 'T' + timeInput.replace(/:/g, '') + '00';
            var hour = parseInt(timeInput.split(':')[0]);
            var endHour = hour + 1;
            var endTimeStr = (endHour < 10 ? '0' : '') + endHour + ':' + timeInput.split(':')[1];
            var endStr = dateInput.replace(/-/g, '') + 'T' + endTimeStr.replace(/:/g, '') + '00';

            var title = encodeURIComponent("Visita a Inmueble: {{ $inmueble->title }}");
            var details = encodeURIComponent("Inmueble: {{ $inmueble->code }}\nEnlace: {{ url()->current() }}");
            var location = encodeURIComponent("{{ $inmueble->city->city_name ?? '' }}, {{ $inmueble->state->state_name ?? '' }}");

            var url = "https://calendar.google.com/calendar/render?action=TEMPLATE&text=" + title + "&dates=" + startStr + "/" + endStr + "&details=" + details + "&location=" + location;
            window.open(url, '_blank');
        }

        // Google Analytics View Item Tracking
        $(document).ready(function() {
            if (typeof gtag === 'function') {
                gtag('event', 'view_item', {
                    'currency': 'COP',
                    'value': {{ $inmueble->sale_price ?? ($inmueble->rental_price ?? 0) }},
                    'items': [{
                        'item_id': '{{ $inmueble->code }}',
                        'item_name': '{{ $inmueble->title }}',
                        'item_category': '{!! $inmueble->category->name ?? "" !!}',
                        'price': {{ $inmueble->sale_price ?? ($inmueble->rental_price ?? 0) }}
                    }]
                });
            }
        });
    </script>
</body>

</html>
