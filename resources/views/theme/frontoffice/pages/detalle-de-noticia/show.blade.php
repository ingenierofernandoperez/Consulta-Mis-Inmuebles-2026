<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $noticia->title.' - '.config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $noticias->subtitle.' '.$noticia->extract }}"/>
    <meta name="keywords" content="{{ $noticia->category_post->name }}"/>
    <meta name="subject" content="{{ $noticia->title }}"/>
    <meta name="site_title" content="{{ $noticia->title.' - '.config('app.name') }}"/>
    <meta name="author" content="{{ $noticia->author->fullname }}"/>
    <meta name="creator" content="{{ $noticia->author->fullname }} www.consultamisinmuebles.com"/>
    <meta name="designer" content="{{ $noticia->author->fullname }} www.consultamisinmuebles.com"/>
    <meta name="copyright" content="{{ $noticia->author->fullname }}"/>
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
    <meta property="og:title" content="{{ $noticia->title }}"/>
    <meta property="og:description" content="{{ $noticias->subtitle.' '.$noticia->extract }}"/>
    <meta property="og:url" content="{{ url('detalle-de-noticia', $noticia) }}"/>
    <meta property="og:type" content="website"/>
    <meta property="og:image" content="{{ url('posts/images/'.$noticia->id.'/'.'main/'.$noticia->image) }}"/>
    <meta property="og:image:width" content="400"/>
	<meta property="og:image:height" content="200"/>
    <meta property="og:image:type" content="image/jpeg"/>
    <meta property="article:author" content="{{ $noticia->author->fullname }}"/>
    <meta property="article:publisher" content="https://facebook.com/consultamisinmuebles"/>
    <meta property="article:published_time" content="{{ $noticia->created_at }}"/>
    <meta property="article:modified_time" content="{{ $noticia->updated_at }}"/>
    <meta property="og:description" content="{{ $noticias->subtitle.' '.$noticia->extract }}"/>
    <meta name="theme-color" content="#6EB04F"/>
    <meta name="brand_video_player_color" content="#6EB04F"/>
    <meta name="googlebot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
	<meta name="bingbot" content="index, follow, all, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
    <meta name="meta-category" content="{{ $noticia->category_post->name }}"/>
    <meta name="twitter:card" content="summary_large_image"/>
	<meta name="twitter:title" content="{{ $noticia->title }}"/>
	<meta name="twitter:description" content="{{ $noticias->subtitle.' '.$noticia->extract }}"/>
	<meta name="twitter:image" content="{{ url('posts/images/'.$noticia->id.'/'.'main/'.$noticia->image) }}" />
	<meta name="twitter:creator" content="@InmueblesCMI"/>
	<meta name="twitter:site" content="@InmueblesCMI"/>
    <meta name="twitter:label1" content="Publicado por"/>
	<meta name="twitter:data1" content="{{ $noticia->author->fullname }}"/>
	<meta name="twitter:label2" content="{{ $noticia->title }}"/>
	<meta name="twitter:data2" content="3 minutos"/>
    <link rel="canonical" href="{{ url('detalle-de-noticia', $noticia) }}"/>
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
<body class="page-sub-page page-blog-detail" id="page-top">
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
                <li class="active green-text">Detalle de Inmueble con Código {{ $noticia->id }}</li>
            </ol>
        </div>--}}
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-sm-9">
                    <section id="content">
                        <header>
                            <h1 class="green-text">{{ $noticia->title }}</h1>
                        </header>
                        <article class="blog-post">
                            <img src="{{ asset('posts/images/'.$noticia->id.'/'.'main/'.$noticia->image) }}" style="width:100% !important; height:auto !important;" />
                            <figure class="meta">
                                <a href="#" class="link-icon"><i class="fa fa-user"></i>{{ explode(' ', trim($noticia->author->fullname))[0] }}</a>
                                <a href="#" class="link-icon"><i class="fa fa-calendar"></i>{{ $noticia->createdData() }}</a>
                                &nbsp;&nbsp;<a id="url" rel="sidebar" style="cursor: pointer;" title="Agregar a favoritos" class="bookmark"><span class="title-added">Added</span> <span class="black-text-none">Agregar a favoritos</span></a>
                                &nbsp;&nbsp;<a href="javascript:void(0)" title="Imprimir noticia" onclick="display()" class="fa fa-print"> <span class="black-text-none">Imprimir noticia</span></a>
                                &nbsp;&nbsp;<a style="pointer-events: none; color: inherit; text-decoration: none;" title="Vistas GA4"><i class="fa fa-eye" style="color: green !important;"></i> {{ $noticia->views }} Vistas</a>
                                <div class="tags">
                                    <a href="#" class="tag article">{{ $noticia->category_post->name }}</a>
                                </div>
                            </figure>
                            <h2 class="black-text">{{ $noticia->subtitle }}</h2>
                            <p class="black-texto">{!! $noticia->description !!}</p>
                            <h4 class="black-text">Fuente:</h4> <a href="{{ $noticia->link }}" class="reply" target="_blank" rel="follow"><span class="fa fa-reply"> </span> {{ $noticia->source }}</a>
                            <hr />
                            @if(!is_null($noticia->audio))
                            <h3>Audio o Podcast</h3>
                                <iframe width="100%" height="166" scrolling="no" frameborder="no" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/71654970&amp;color=ff5500&amp;auto_play=false&amp;hide_related=false&amp;show_artwork=true&amp;show_comments=true&amp;show_user=true&amp;show_reposts=false"></iframe>
                            @endif
                        </article>
                        <section id="property-gallery">
                            @if(!is_null($noticia->photos) || !empty($noticia->photos) || $noticia->photos != '')
                                <h2 class="green-text">Galería de imágenes</h2>
                            @endif
                            <div class="owl-carousel property-carousel">
                                @if(!is_null($noticia->images) || !empty($noticia->images))
                                    @php $count = 1; @endphp
                                        @foreach (glob('posts/images/'.$noticia->id.'/others'.'/*') as $images)
                                            <div class="property-slide">
                                                <img src="{{ asset('posts/images/'.$noticia->id.'/'.'others/'.$noticia->id.'-'.$count.'.jpg') }}" alt="{{ $noticia->title.' | '.config('app.name') }}" class="image-popup image-responsive" style="width:100%; height:auto;" />
                                            </div>
                                        @php $count = $count + 1; @endphp
                                        @endforeach
                                @else
                                    <div class="property-slide">
                                        <img src="{{ url('posts/images/'.$noticia->id.'/'.'main/'.$noticia->image) }}" class="image-popup img-responsive" style="width:100% !important; height:auto !important;" />
                                    </div>
                                @endif
                            </div>
                        </section>
                        <br />
                        <section>
                            <h2 class="green-text">Comentar Noticia</h2>
                                <div class="fb-comments" data-href="{{ url('detalle-de-noticia', $noticia) }}" target="_self" rel="follow" data-width="100%" data-numposts="5"></div>
                        </section>
                        <section id="about-author">
                            <header><h3 class="green-text">Acerca {{ (($noticia->author->gender == 1)? 'del Autor': 'de la Autora')}}</h3></header>
                            <div class="post-author">
                                <img src="{{ asset('images/users/photos/'.$noticia->author->photo) }}" class="thumbnail zoom" style="width:100px !important; height:100px !important;" alt="{{ $noticia->author->fullname.' | '.config('app.name') }}" title="{{ $noticia->author->fullname.' | '.config('app.name') }}" />
                                <div class="wrapper">
                                    <header class="black-text">{{ $noticia->author->fullname }}</header>
                                    <p><i class="green-text">{{ $noticia->author->description }}</i></p>
                                </div>
                            </div>
                        </section>
                    {{--<section id="comments">
                        <header class="green-text"><h2 class="no-border">Comentarios</h2></header>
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
                    <section id="leave-reply">
                        <header><h2 class="no-border">Leave a Reply</h2></header>
                        <form role="form" id="form-blog-reply" method="post"  class="clearfix">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="form-blog-reply-name">Your Name<em>*</em></label>
                                        <input type="text" class="form-control" id="form-blog-reply-name" name="form-blog-reply-name" required>
                                    </div><!-- /.form-group -->
                                </div><!-- /.col-md-6 -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="form-blog-reply-email">Your Email<em>*</em></label>
                                        <input type="email" class="form-control" id="form-blog-reply-email" name="form-blog-reply-email" required>
                                    </div><!-- /.form-group -->
                                </div><!-- /.col-md-6 -->
                            </div><!-- /.row -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="form-blog-reply-message">Your Message<em>*</em></label>
                                        <textarea class="form-control" id="form-blog-reply-message" rows="5" name="form-blog-reply-message" required></textarea>
                                    </div><!-- /.form-group -->
                                </div><!-- /.col-md-12 -->
                            </div><!-- /.row -->
                            <div class="form-group clearfix">
                                <button type="submit" class="btn pull-right btn-default" id="form-blog-reply-submit">Leave a Reply</button>
                            </div><!-- /.form-group -->
                            <div id="form-rating-status"></div>
                        </form><!-- /#form-contact -->
                    </section>--}}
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
                            <header><h3 class="green-text">Consultar Noticia</h3></header>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Ingresar palabra">
                                <span class="input-group-btn"><button class="btn btn-default search" type="button"><i class="fa fa-search"></i></button></span>
                            </div><!-- /input-group -->
                        </aside>
                        <aside id="acercanoticia">
                            <header><h3 class="green-text">Compartir Noticia</h3></header>
                            <a href="https://api.whatsapp.com/send?text=A%20Consulta%20Mis%20Inmuebles%20S.A.S.%20le%20encantar%C3%ADa%20recibir%20tus%20comentarios.%20Publica%20una%20opini%C3%B3n%20en%20nuestro%20perfil.%0Ahttps%3A%2F%2Fg.page%2Fr%2FCVA-AcfBy6w3EB0%2Freview" target="_blank" rel="follow"><img src="{{ url('/images/write-whatsapp.png') }}" style="width:60% !important; height:30px !important;" alt="Escríbenos en WhatsApp"/></a>
                            <br /><br />
                            <a href="whatsapp://send?text=Identificador%20Noticia:%20{{ $noticia->id }}%20https://consultamisinmuebles.com/detalle-de-noticia/{{ $noticia->slug }}?shared=whatsapp" target="_blank" rel="follow"><img src="{{ url('/images/share-whatsapp.png') }}" style="width:60% !important; height:30px !important;" alt="Compartir Noticia en WhatsApp"/></a>
                            <br /><br />
                            <div class="fb-save" data-uri="https://consultamisinmuebles.com/detalle-de-noticia/{{ $noticia->slug }}" data-size="large"></div>
                            <br /><br />
                            <div class="fb-like" data-share="true" data-width="450" data-show-faces="true"></div>
                            <br /><br />
                            <a href="https://g.page/r/CVA-AcfBy6w3EB0/review" target="_blank" rel="follow"><img src="{{ url('/images/review-google.png') }}" style="width:60% !important; height:30px !important;" alt="Calificanos en Google"/></a>
                        </aside>
                        <aside id="post-archive">
                            <header><h3 class="green-text">Noticias Archivadas</h3></header>
                            <ul class="list-links">
                                <li><a href="#">Enero 2023</a></li>
                                <li><a href="#">Febrero 2023</a></li>
                                <li><a href="#">Marzo 2023</a></li>
                                <li><a href="#">Junio 2023</a></li>
                            </ul>
                        </aside><!-- /#post-archive -->
                        <aside id="categories">
                            <header><h3 class="green-text">Categorías de Noticias</h3></header>
                            <ul class="list-links">
                                @foreach ($categoriesposts as $categoriespost)
                                    <li><a href="#">{{ $categoriespost->name }}</a></li>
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
