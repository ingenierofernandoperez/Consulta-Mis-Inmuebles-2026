<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $servicio->name.' | '.config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $servicio->description }}"/>
    <meta name="keywords" content="{{ $servicio->type_service->name }}"/>
    <meta name="subject" content="{{ $servicio->name }}"/>
    <meta name="site_title" content="{{ $servicio->name.' - '.config('app.name') }}"/>
    <meta name="author" content="{{ $cmi->ceo->fullname }}"/>
    <meta name="creator" content="{{ $cmi->ceo->fullname }} www.consultamisinmuebles.com"/>
    <meta name="designer" content="{{ $cmi->ceo->fullname }} www.consultamisinmuebles.com"/>
    <meta name="copyright" content="{{ $cmi->ceo->fullname }}"/>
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
    <meta name="geo.placename" content="{{ $cmi->city->city_name }}"/>
    <meta name="ICBM" content="{{ $cmi->latitude.', '.$cmi->longitude }}"/>
    <meta name="geo.position" content="{{ $cmi->latitude.';'.$cmi->longitude }}"/>
    <meta name="DC.title" content="Geo Tag Validator"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_ES"/>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $servicio->name }}"/>
    <meta property="og:description" content="{{ $servicio->description }}"/>
    <meta property="og:url" content="{{ url('detalle-de-servicio', $servicio) }}"/>
    <meta property="og:type" content="website"/>
    <meta property="og:image" content="{{ url('images/services/image/'.$servicio->image) }}"/>
    <meta property="og:image:width" content="400"/>
	<meta property="og:image:height" content="200"/>
    <meta property="og:image:type" content="image/jpeg"/>
    <meta property="article:author" content="{{ $servicio->ceo->fullname }}"/>
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles"/>
    <meta property="article:published_time" content="{{ $servicio->created_at }}"/>
    <meta property="article:modified_time" content="{{ $servicio->updated_at }}"/>
    <meta property="og:description" content="{{ $servicio->description }}"/>
    <meta name="theme-color" content="#6EB04F"/>
    <meta name="brand_video_player_color" content="#6EB04F"/>
    <meta name="googlebot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
	<meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
    <meta name="meta-category" content="{{ $servicio->type_service->name }}"/>
    <meta name="twitter:card" content="summary_large_image"/>
	<meta name="twitter:title" content="{{ $servicio->name }}"/>
	<meta name="twitter:description" content="{{ $servicio->description }}"/>
	<meta name="twitter:image" content="{{ url('images/services/image/'.$servicio->image) }}" />
	<meta name="twitter:creator" content="@InmueblesCMI"/>
	<meta name="twitter:site" content="@InmueblesCMI"/>
    <meta name="twitter:label1" content="Publicado por"/>
	<meta name="twitter:data1" content="{{ $cmi->ceo->fullname }}"/>
	<meta name="twitter:label2" content="{{ $servicio->name }}"/>
	<meta name="twitter:data2" content="3 minutos"/>
    <link rel="canonical" href="{{ url('detalle-de-servicio', $servicio) }}"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
     crossorigin="anonymous"></script>
    @include('theme.frontoffice.layouts.includes.head')
    <style>
        body, p, span, div, li, dd, dt, h1, h2, h3, h4, h5, h6, strong, i, em {
            color: #000000;
        }
        .green-text {
            color: #35b729 !important; /* Preserve green */
        }
        .white-text {
            color: #ffffff !important; /* Preserve white */
        }
    </style>
</head>
<body class="page-sub-page page-service-detail" id="page-top">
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
                <li class="active green-text">Detalle de Inmueble con Código {{ $servicio->id }}</li>
            </ol>
        </div>--}}
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-sm-9">
                    <section id="content">
                        <header>
                            <h1 class="green-text">{{ $servicio->name }}</h1>
                        </header>
                        <article class="blog-post">
                            <a href="{{ url('/') }}"><img src="{{ asset('images/services/image/'.$servicio->image) }}"></a>
                            <figure class="meta">
                                <a href="#" class="link-icon"><i class="fa fa-user"></i>{{ explode(' ', trim($cmi->ceo->fullname))[0] }}</a>
                                <a href="#" class="link-icon"><i class="fa fa-calendar"></i>{{ $servicio->createdData() }}</a>
                                &nbsp;&nbsp;<a id="url" rel="sidebar" style="cursor: pointer;" title="Agregar a favoritos" class="bookmark"><span class="title-added">Added</span> <span class="black-text-none">Agregar a favoritos</span></a>
                                &nbsp;&nbsp;<a href="javascript:void(0)" title="Imprimir servicio" onclick="display()" class="fa fa-print"> <span class="black-text-none">Imprimir servicio</span></a>
                                &nbsp;&nbsp;<a style="pointer-events: none; color: inherit; text-decoration: none;" title="Vistas GA4"><i class="fa fa-eye" style="color: green !important;"></i> {{ $servicio->views }} Vistas</a>
                                <div class="tags">
                                    <a href="#" class="tag article">{{ $servicio->type_service->name }}</a>
                                </div>
                            </figure>
                            <h2 class="black-text">{{ $servicio->type_service->name }}</h2>
                            <p class="black-texto">{!! $servicio->description !!}</p>
                            @if(!is_null($servicio->audio))
                            <h3>Audio o Podcast</h3>
                                <iframe width="100%" height="166" scrolling="no" frameborder="no" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/71654970&amp;color=ff5500&amp;auto_play=false&amp;hide_related=false&amp;show_artwork=true&amp;show_comments=true&amp;show_user=true&amp;show_reposts=false"></iframe>
                            @endif
                            <section>
                                <h2 class="green-text">Comentar Servicio</h2>
                                    <div class="fb-comments" data-href="{{ url('detalle-de-servicio', $servicio) }}" target="_self" rel="follow" data-width="100%" data-numposts="5"></div>
                            </section>
                        </article>
                        <hr class="thick">
                        <section id="form">
                            <header><h3 class="green-text">Diligencia este formulario para solicitar este servicio: <span class="black-text">{{ $servicio->name }}</span></h3></header>
                            <form id="form-contact-service" action="{{ route('frontoffice.detalle-de-servicio.store_service', $servicio) }}" method="POST" class="clearfix">
                                @csrf
                                @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'service'])
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name">Tu Nombre<em style="color: red;">*</em></label>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="phone">Tu Celular<em style="color: red;">*</em></label>
                                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="email">Tu Email<em style="color: red;">*</em></label>
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="message">Tu Mensaje<em style="color: red;">*</em></label>
                                            <textarea class="form-control" id="message" rows="8" name="message" required>{{ old('message') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group form-check">
                                            <label class="form-check-label" for="accepted"><input type="checkbox" class="form-check-input" id="accepted" name="accepted" required><em style="color: red;">*</em> <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" class="justify" style="font-weight: bold !important;">Acepto políticas protección de datos personales</a></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group clearfix">
                                    <input type="hidden" id="type_form_id" name="type_form_id" value="13"/>
                                    <input type="hidden" id="agency_id" name="agency_id" value="{{ $cmi->id }}"/>
                                    <input type="hidden" id="ceo_id" name="ceo_id" value="1"/>
                                    <input type="hidden" id="service_id" name="service_id" value="{{ $servicio->id }}"/>
                                    <input type="hidden" id="address_ip" name="address_ip" value="{{ Request::ip() }}"/>
                                    <input type="hidden" id="subject" name="subject" value="{{ $servicio->name }}"/>
                                    <button type="submit" class="g-recaptcha btn pull-right btn-default" id="submitButton" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-callback='onSubmit' data-action='submit'><strong>Solicitar servicio</strong></button>
                                </div>
                                <div id="form-status"></div>
                            </form>
                        </section>
                    </section>
                </div>

                <div class="col-md-3 col-sm-3">
                    <section id="sidebar">
                        <aside id="our-guides">
                            <header><h3 class="green-text">Nuestras Guías</h3></header>
                            <a href="#" class="universal-button">
                                <figure class="fa fa-home"></figure>
                                <span>Nuestros Manuales</span>
                                <span class="arrow fa fa-angle-right"></span>
                            </a><!-- /.universal-button -->
                            <a href="{{ url('/contactanos') }}" class="universal-button">
                                <figure class="fa fa-umbrella"></figure>
                                <span>Contáctanos</span>
                                <span class="arrow fa fa-angle-right"></span>
                            </a><!-- /.universal-button -->
                        </aside><!-- /#our-guide -->
                        <aside id="search">
                            <header><h3 class="green-text">Consultar Servicio</h3></header>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Ingresar palabra">
                                <span class="input-group-btn"><button class="btn btn-default search" type="button"><i class="fa fa-search"></i></button></span>
                            </div><!-- /input-group -->
                        </aside>
                        <aside id="acercaservicio">
                            <header><h3 class="green-text">Compartir Servicio</h3></header>
                            <a href="https://api.whatsapp.com/send?text=A%20Consulta%20Mis%20Inmuebles%20S.A.S.%20le%20encantar%C3%ADa%20recibir%20tus%20comentarios.%20Publica%20una%20opini%C3%B3n%20en%20nuestro%20perfil.%0Ahttps%3A%2F%2Fg.page%2Fr%2FCVA-AcfBy6w3EB0%2Freview" target="_blank" rel="follow"><img src="{{ url('/images/write-whatsapp.png') }}" style="width:60% !important; height:30px !important;" alt="Escríbenos en WhatsApp"/></a>
                            <br /><br />
                            <a href="whatsapp://send?text=Identificador%20Servicio:%20{{ $servicio->id }}%20https://consultamisinmuebles.com/detalle-de-servicio/{{ $servicio->slug }}?shared=whatsapp" target="_blank" rel="follow"><img src="{{ url('/images/share-whatsapp.png') }}" style="width:60% !important; height:30px !important;" alt="Compartir Servicio en WhatsApp"/></a>
                            <br /><br />
                            <div class="fb-save" data-uri="https://consultamisinmuebles.com/detalle-de-servicio/{{ $servicio->slug }}" data-size="large"></div>
                            <br /><br />
                            <div class="fb-like" data-share="true" data-width="450" data-show-faces="true"></div>
                            <br /><br />
                            <a href="https://g.page/r/CVA-AcfBy6w3EB0/review" target="_blank" rel="follow"><img src="{{ url('/images/review-google.png') }}" style="width:60% !important; height:30px !important;" alt="Calificanos en Google"/></a>
                        </aside>
                        <aside id="categories">
                            <header><h3 class="green-text">Categorías de Servicios</h3></header>
                            <ul class="list-links">
                                @foreach ($categoriesservices as $categoriesservice)
                                    <li><a href="javascript:void(0)">{{ $categoriesservice->name }}</a></li>
                                @endforeach
                            </ul>
                        </aside>
                        <aside id="fanspage">
                            <header><h3 class="green-text">Nuestra FanPage</h3></header>
                            <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/" data-tabs="timeline" data-width="" data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles S.A.S.</a></blockquote></div>
                        </aside>
                    </section>
                </div>
            </div>
        </div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
</div>
<!--[if gt IE 8]>
<script type="text/javascript" src="assets/js/ie.js"></script>
<![endif]-->
@include('theme.frontoffice.layouts.includes.foot')
<script src="https://www.google.com/recaptcha/api.js"></script>
<script type="text/javascript">
    function onSubmit(token) {
        var form = document.getElementById("form-contact-service");
        if (!form) return;
        if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
            return;
        }
        if (token) {
            var input = form.querySelector('input[name="g-recaptcha-response"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'g-recaptcha-response';
                form.appendChild(input);
            }
            input.value = token;
        }
        form.submit();
    }
    function display() {
        window.print();
    }
</script>
</body>
</html>
