@php
    $prodType = optional($producto->type_product)->name ?: 'Enser';
    $prodPlainDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $producto->description)))), 160);
    if (mb_strlen($prodPlainDesc) < 20) {
        $prodPlainDesc = trim($producto->name . ' — ' . $prodType . ' disponible en Consulta Mis Inmuebles S.A.S., Ibagué y el Tolima.');
    }
    $prodRelImg = !empty($producto->image) ? ('images/products/image/' . $producto->image) : null;
    $prodOgImg = ($prodRelImg && is_file(public_path($prodRelImg)))
        ? preg_replace('/^http:\/\//i', 'https://', url($prodRelImg))
        : 'https://consultamisinmuebles.com/images/seo/og-enseres.jpg';
    $prodCanonical = preg_replace('/^http:\/\//i', 'https://', url('detalle-de-enser', $producto));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $producto->name . ' | ' . $prodType . ' — ' . config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $prodPlainDesc }}"/>
    <meta name="keywords" content="{{ $producto->name }}, {{ $prodType }}, enseres Ibagué, muebles Tolima, Consulta Mis Inmuebles"/>
    <meta name="subject" content="{{ $producto->name }}"/>
    <meta name="site_title" content="{{ $producto->name . ' - ' . config('app.name') }}"/>
    <meta name="author" content="Consulta Mis Inmuebles S.A.S."/>
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="google-adsense-account" content="ca-pub-2525109382075091"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/>
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com"/>
    <link rel="dns-prefetch" href="//www.googletagmanager.com"/>
    <meta name="language" content="es-CO"/>
    <meta name="geo.placename" content="{{ optional(optional($cmi)->city)->city_name ?: 'Ibagué' }}"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_CO"/>
    <meta property="og:type" content="product"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $producto->name }} | {{ config('app.name') }}"/>
    <meta property="og:description" content="{{ $prodPlainDesc }}"/>
    <meta property="og:url" content="{{ $prodCanonical }}"/>
    <meta property="og:image" content="{{ $prodOgImg }}"/>
    <meta property="og:image:secure_url" content="{{ $prodOgImg }}"/>
    <meta property="og:image:alt" content="{{ $producto->name }} — {{ $prodType }}"/>
    <meta property="og:image:width" content="1200"/>
    <meta property="og:image:height" content="630"/>
    <meta property="og:image:type" content="image/jpeg"/>
    <meta name="theme-color" content="#1b5e20"/>
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="{{ $producto->name }}"/>
    <meta name="twitter:description" content="{{ $prodPlainDesc }}"/>
    <meta name="twitter:image" content="{{ $prodOgImg }}"/>
    <meta name="twitter:image:alt" content="{{ $producto->name }}"/>
    <meta name="twitter:creator" content="@InmueblesCMI"/>
    <meta name="twitter:site" content="@InmueblesCMI"/>
    <link rel="canonical" href="{{ $prodCanonical }}"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
     crossorigin="anonymous"></script>
    @include('theme.frontoffice.layouts.includes.head')
</head>
<body class="page-sub-page page-product-detail" id="page-top">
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
                <li class="active green-text">Detalle de Inmueble con Código {{ $producto->id }}</li>
            </ol>
        </div>--}}
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-sm-9">
                    <section id="content">
                        <header>
                            <h1 class="green-text">{{ $producto->name }}</h1>
                        </header>
                        <article class="blog-post">
                            <a href="{{ url('/') }}"><img src="{{ asset('images/products/image/'.$producto->image) }}"></a>
                            <figure class="meta">
                                <a href="#" class="link-icon"><i class="fa fa-user"></i>{{-- $cmi->ceo->fullname --}}</a>
                                <a href="#" class="link-icon"><i class="fa fa-calendar"></i>{{ $producto->createdData() }}</a>
                                &nbsp;&nbsp;<a id="url" rel="sidebar" style="cursor: pointer;" title="Agregar a favoritos" class="bookmark"><span class="title-added">Added</span> <span class="black-text-none">Agregar a favoritos</span></a>
                                &nbsp;&nbsp;<a href="javascript:void(0)" title="Imprimir producto" onclick="display()" class="fa fa-print"> <span class="black-text-none">Imprimir enser</span></a>
                                <div class="tags">
                                    <a href="#" class="tag article">{{ $producto->type_product->name }}</a>
                                </div>
                            </figure>
                            <h2 class="black-text">{{ $producto->type_product->name }}</h2>
                            <p class="black-texto">{!! $producto->description !!}</p>
                            @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'in-article', 'margin' => '20px auto'])
                            <section>
                                <h2 class="green-text">Comentar Enser</h2>
                                    <div class="fb-comments" data-href="{{ url('detalle-de-enser', $producto) }}" target="_self" rel="follow" data-width="100%" data-numposts="5"></div>
                            </section>
                        </article>
                        <hr class="thick">
                        {{--<section id="form">
                            <header><h3 class="green-text">Diligencia este formulario para solicitar este enser: <span class="black-text">{{ $producto->name }}</span></h3></header>
                            <form id="form-contact" action="{{ route('frontoffice.contact.store', $contact) }}" method="post" class="clearfix">
                                {{ csrf_field() }}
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
                                            <textarea class="form-control" id="message" rows="8" name="message" required>{{ old('name') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group clearfix">
                                    <input type="hidden" id="type_form_id" name="type_form_id" value="1"/>
                                    <input type="hidden" id="agency_id" name="agency_id" value="{{ $cmi->id }}"/>
                                    <input type="hidden" id="ceo_id" name="ceo_id" value="1"/>
                                    <input type="hidden" id="address_ip" name="address_ip" value="{{ Request::ip() }}"/>
                                    <input type="hidden" id="subject" name="subject" value="{{ $producto->name }}"/>
                                    <button type="submit" disabled class="btn pull-right btn-default" id="submitButton">Solicitar producto</button>
                                </div>
                                <div id="form-status"></div>
                            </form>
                        </section>--}}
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
                            <header><h3 class="green-text">Consultar Enser</h3></header>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Ingresar palabra">
                                <span class="input-group-btn"><button class="btn btn-default search" type="button"><i class="fa fa-search"></i></button></span>
                            </div><!-- /input-group -->
                        </aside>
                        <aside id="acercaproducto">
                            <header><h3 class="green-text">Compartir Enser</h3></header>
                            <a href="https://api.whatsapp.com/send?text=A%20Consulta%20Mis%20Inmuebles%20S.A.S.%20le%20encantar%C3%ADa%20recibir%20tus%20comentarios.%20Publica%20una%20opini%C3%B3n%20en%20nuestro%20perfil.%0Ahttps%3A%2F%2Fg.page%2Fr%2FCVA-AcfBy6w3EB0%2Freview" target="_blank" rel="follow"><img src="{{ url('/images/write-whatsapp.png') }}" style="width:60% !important; height:30px !important;" alt="Escríbenos en WhatsApp"/></a>
                            <br /><br />
                            <a href="whatsapp://send?text=Identificador%20Enser:%20{{ $producto->id }}%20https://consultamisinmuebles.com/detalle-de-enser/{{ $producto->slug }}?shared=whatsapp" target="_blank" rel="follow"><img src="{{ url('/images/share-whatsapp.png') }}" style="width:60% !important; height:30px !important;" alt="Compartir Enser en WhatsApp"/></a>
                            <br /><br />
                            <div class="fb-save" data-uri="https://consultamisinmuebles.com/detalle-de-enser/{{ $producto->slug }}" data-size="large"></div>
                            <br /><br />
                            <div class="fb-like" data-share="true" data-width="450" data-show-faces="true"></div>
                            <br /><br />
                            <a href="https://g.page/r/CVA-AcfBy6w3EB0/review" target="_blank" rel="follow"><img src="{{ url('/images/review-google.png') }}" style="width:60% !important; height:30px !important;" alt="Calificanos en Google"/></a>
                        </aside>
                        <aside id="categories">
                            <header><h3 class="green-text">Categorías de Enseres</h3></header>
                            <ul class="list-links">
                                @foreach ($categoriesproducts as $categoriesproduct)
                                    <li><a href="javascript:void(0)">{{ $categoriesproduct->name }}</a></li>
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
<script type="text/javascript">
    function display() {
        window.print();
    }
</script>
</body>
</html>
