<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $inmueble->title.' - '.config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $inmueble->title.'. '.$inmueble->description }}"/>
    {{--<meta name="keywords" content="{{ $inmueble->status->name.' '.$inmueble->category->name.' '.$inmueble->neighborhood->neighborhood_name.' '.$inmueble->city->city_name.', '.$inmueble->state->state_name.' - '.$inmueble->country->country_name }}"/>--}}
    <meta name="author" content="Ingeniero Fernando Pérez"/>
    <meta name="copyright" content="Ingeniero Fernando Pérez"/>
    <meta name="robots" content="all, index, follow"/>
    <meta name="revisit-after" content="4 days"/>
    <meta name="rating" content="General"/>
    <meta name="language" content="es"/>
    <meta name="classification" content="Business"/>
    <meta property="og:locale" content="es_ES"/>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $inmueble->title.' - '.config('app.name') }}"/>
    <meta property="og:description" content="{{ $inmueble->title.'. '.$inmueble->description }}"/>
    <meta property="og:url" content="{{ url('detalle-de-inmueble', $recentProperty) }}"/>
    <meta property="og:type" content="website"/>
    <meta property="og:image" content="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}"/>
    <meta name="theme-color" content="#6EB04F">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('theme.frontoffice.layouts.includes.head')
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
        {{--<div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li class="active green-text">Detalle de Inmueble con Código {{ $inmueble->code }}</li>
            </ol>
        </div>--}}
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-sm-9">
                    <section id="property-detail">
                        <header class="property-title">
                            <h2>{{ $inmueble->title }}</h2>
                        </header>
                        <section id="property-gallery">
                            <div class="owl-carousel property-carousel">
                                @if(!is_null($inmueble->photos))
                                    @php $count = 1; @endphp
                                        @foreach (glob('properties/photos/'.$inmueble->code.'/others'.'/*') as $photos)
                                            <div class="property-slide">
                                                <img src="{{ asset('properties/photos/'.$inmueble->code.'/'.'others/'.$inmueble->code.'-'.$count.'.jpg') }}" alt="{{ $inmueble->title.' | '.config('app.name') }}" class="image-popup" style="width:100%; height:600px;" />
                                            </div>
                                        @php $count = $count + 1; @endphp
                                        @endforeach
                                @else
                                    <div class="property-slide">
                                        <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" class="image-popup" />
                                    </div>
                                @endif
                            </div>
                            <figure><i><strong>Publicado:</strong> {{ $inmueble->createdData() }}</i></figure>
                        </section>
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <section id="quick-summary" class="clearfix">
                                    <header><h2 class="green-text">Detalle Rápido</h2></header>
                                    <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" alt="{{ $inmueble->title.' | '.config('app.name') }}" style="width:100% !important; height:200px !important;" />
                                    <br /><br />
                                    <dl>
                                        <dt>Código:</dt>
                                            <dd>{{ $inmueble->code }}</dd>
                                        <dt>Ubicación</dt>
                                            <dd>{{ $inmueble->country->country_name.', '.$inmueble->state->state_name.', '.$inmueble->city->city_name }}</dd>
                                        <dt>Precio</dt>
                                            <dd><span class="tag price">{{ (($inmueble->rental_price != 0)? '$'.$inmueble->money_rental_price() : '$'.$inmueble->money_sale_price()) }}</span></dd>
                                        <dt>Categoría:</dt>
                                            <dd>{{ $inmueble->category->name }}</dd>
                                        <dt>Estado:</dt>
                                            <dd>{{ $inmueble->status->name }}</dd>
                                        <dt>Área:</dt>
                                            <dd title="{{ $inmueble->type_area->name }}">{{ $inmueble->total_area }} {{ $inmueble->type_area->symbol }}</dd>
                                        <dt>Zona:</dt>
                                            <dd>{{ $inmueble->zone->name }}</dd>
                                        <dt>Estrato:</dt>
                                            <dd>{{ $inmueble->stratum->name }}</dd>
                                        <dt>Condición:</dt>
                                            <dd>{{ $inmueble->condition->name }}</dd>
                                        <dt>Piso(s):</dt>
                                            <dd>{{ $inmueble->floors }}</dd>
                                        <dt>Cuartos:</dt>
                                            <dd>{{ $inmueble->bedrooms }}</dd>
                                        <dt>Baños:</dt>
                                            <dd>{{ $inmueble->bathrooms }}</dd>
                                        <dt>Garajes:</dt>
                                            <dd>{{ $inmueble->garages }}</dd>
                                        <dt>Antigüedad:</dt>
                                            <dd>{{ $inmueble->antiquity() }}</dd>
                                        <dt>Exclusivo:</dt>
                                            <dd>{{ $inmueble->exclusive }}</dd>
                                        <dt>Destacado:</dt>
                                            <dd>{{ $inmueble->featured }}</dd>
                                        <dt>Amoblado:</dt>
                                            <dd>{{ $inmueble->furnished }}</dd>
                                        <dt>Negociable:</dt>
                                            <dd>{{ $inmueble->furnished }}</dd>
                                        @if(($inmueble->latitude != NULL) || ($inmueble->latitude != 0))
                                        <dt>Latitud:</dt>
                                            <dd>{{ $inmueble->latitude }}</dd>
                                        @endif
                                        @if(($inmueble->longitude != NULL) || ($inmueble->longitude != 0))
                                        <dt>Longitud:</dt>
                                            <dd>{{ $inmueble->longitude }}</dd>
                                        @endif
                                        <dt>Acciones:</dt>
                                            <dd>
                                                <span class="actions">
                                                    <a href="javascript:void(0)" class="bookmark" data-bookmark-state="empty"><span class="title-add">Agregar a favoritos</span></a>
                                                    <a href="javascript:void(0)" onclick="display()" class="fa fa-print"></a>
                                                </span>
                                            </dd>
                                        <dt>Calificación:</dt>
                                            <dd><div class="rating rating-overall" data-score="4"></div></dd>
                                    </dl>
                                </section>
                            </div>
                            <div class="col-md-8 col-sm-12">
                                <section id="description">
                                    <header><h2 class="green-text">Descripción del Inmueble</h2></header>
                                    <p class="black-text">{{ $inmueble->description }}</p>
                                </section>
                                <section id="property-features">
                                    <header><h2 class="green-text">Características del Inmueble</h2></header>
                                    <h3 class="black-text">Internas</h3>
                                    <ul class="list-unstyled property-features-list">
                                        @if (is_array($inmueble->internal_attributes))
                                            @foreach ($internal_attributes as $internal_attribute)
                                                @if (in_array($internal_attribute->id, $inmueble->internal_attributes))
                                                    <li>{{ $internal_attribute->name }}</li>
                                                @endif
                                            @endforeach
                                        @else
                                            <li>No se seleccionaron características internas</li>
                                        @endif
                                    </ul>
                                    <h3 class="black-text">Externas</h3>
                                    <ul class="list-unstyled property-features-list">
                                        @if (is_array($inmueble->external_attributes))
                                            @foreach ($external_attributes as $external_attribute)
                                                @if (in_array($external_attribute->id, $inmueble->external_attributes))
                                                    <li>{{ $external_attribute->name }}</li>
                                                @endif
                                            @endforeach
                                        @else
                                            <li>No se seleccionaron características externas</li>
                                        @endif
                                    </ul>
                                    <h3 class="black-text">Sector</h3>
                                    <ul class="list-unstyled property-features-list">
                                        @if (is_array($inmueble->industry_attributes))
                                            @foreach ($industry_attributes as $industry_attribute)
                                                @if (in_array($industry_attribute->id, $inmueble->industry_attributes))
                                                    <li>{{ $industry_attribute->name }}</li>
                                                @endif
                                            @endforeach
                                        @else
                                            <li>No se seleccionaron características del sector</li>
                                        @endif
                                    </ul>
                                    <h3 class="black-text">Entidades</h3>
                                    <ul class="list-unstyled property-features-list">
                                        @if (is_array($inmueble->entities))
                                            @foreach ($entities as $entity)
                                                @if (in_array($entity->id, $inmueble->entities))
                                                    <li>{{ $entity->name }}</li>
                                                @endif
                                            @endforeach
                                        @else
                                            <li>No se seleccionaron entidades cercanas</li>
                                        @endif
                                    </ul>
                                </section>
                                {{--<section id="floor-plans">
                                    <div class="floor-plans">
                                        <header><h2>Planos</h2></header>
                                        <a href="assets/img/properties/floor-plan-big.jpg" class="image-popup"><img alt="" src="assets/img/properties/floor-plan-01.jpg"></a>
                                        <a href="assets/img/properties/floor-plan-big.jpg" class="image-popup"><img alt="" src="assets/img/properties/floor-plan-02.jpg"></a>
                                    </div>
                                </section>--}}
                                @if(!is_null($inmueble->map_code))
                                <section id="property-map">
                                    <header><h2 class="green-text">Google Maps</h2></header>
                                    <div class="property-detail-map-wrapper">
                                        <div class="property-detail-map" style="width:550px !important;">{!! $inmueble->map_code !!}</div>
                                    </div>
                                </section>
                                @endif
                                <p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>
                                {{--<section id="property-rating">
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
                                                        <label for="form-rating-name">Nombre<em>*</em></label>
                                                        <input type="text" class="form-control" id="form-rating-name" name="form-rating-name" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="form-rating-email">Email<em>*</em></label>
                                                        <input type="email" class="form-control" id="form-rating-email" name="form-rating-email" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="form-rating-message">Mensaje<em>*</em></label>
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
                                </section>--}}
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <section id="contact-agent">
                                    <header><h2 class="green-text">Agente Inmobiliario</h2></header>
                                    <div class="row">
                                        <section class="agent-form">
                                            <div class="col-md-7 col-sm-12">
                                                <aside class="agent-info clearfix">
                                                    <figure><a href="#{{-- agent-detail.html --}}"><img src="{{ asset('images/users/photos/'.$inmueble->agent->photo) }}" class="thumbnail zoom" style="width:130px !important; height:140px !important;" alt="{{ $inmueble->agent->fullname.' | '.config('app.name') }}" title="{{ $inmueble->agent->fullname.' | '.config('app.name') }}" /></a></figure>
                                                    <div class="agent-contact-info">
                                                        <h3 class="black-text">{{ $inmueble->agent->fullname }}</h3>
                                                        <p><i>"{{ $inmueble->agent->description }}"</i></p>
                                                        <dl>
                                                            <dt>Código:</dt>
                                                            <dd>{{ $inmueble->agent->code }}</dd>
                                                            <dt>Celular:</dt>
                                                            <dd><a href="tel:57{{ $inmueble->agent->phone }}" target="_blank" rel="follow">{{ $inmueble->agent->phone }}</a> o <a href="https://wa.me/57{{ $inmueble->agent->phone }}?text=Hola%20{{ $inmueble->agent->name }},%20me%20interesa%20el%20inmueble%20con%20código%20{{ $inmueble->code }}...Este%20es%20el%20link:%20https://consultamisinmuebles.com/detalle-de-inmueble/{{ $inmueble->id }}" target="_blank" rel="follow">Enviar mensaje por WhatsApp</a></dd>
                                                            <dt>Email:</dt>
                                                            <dd><a href="mailto:{{ $inmueble->agent->email }}">{{ $inmueble->agent->email }}</a></dd>
                                                            <dt>Facebook:</dt>
                                                            <dd><a href="https://www.facebook.com/consultamisinmuebles" target="_blank" rel="follow" title="Síguenos en Facebook">@consultamisinmuebles</a></dd>
                                                            <dt>Instagram:</dt>
                                                            <dd><a href="https://www.instagram.com/consultamisinmuebles" target="_blank" rel="follow" title="Síguenos en Instagram">@consultamisinmuebles</a></dd>
                                                        </dl>
                                                        <hr>
                                                        <a href="#{{-- agent-detail.html --}}" class="link-arrow">Perfil Completo</a>
                                                    </div>
                                                </aside>
                                            </div>
                                            <div class="col-md-5 col-sm-12">
                                                <div class="agent-form">
                                                    <form role="form" id="form-contact-agent" method="post"  class="clearfix">
                                                        {{ csrf_field() }}
                                                        <div class="form-group">
                                                            <label for="form-contact-agent-name">Nombre<em>*</em></label>
                                                            <input type="text" class="form-control" id="form-contact-agent-name" name="form-contact-agent-name" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="form-contact-agent-email">Email<em>*</em></label>
                                                            <input type="email" class="form-control" id="form-contact-agent-email" name="form-contact-agent-email" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="form-contact-agent-phone">Celular<em>*</em></label>
                                                            <input type="number" class="form-control" id="form-contact-agent-phone" name="form-contact-agent-phone" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="form-contact-agent-message">Mensaje<em>*</em></label>
                                                            <textarea class="form-control" id="form-contact-agent-message" rows="2" name="form-contact-agent-message" required></textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <button type="submit" class="btn pull-right btn-default" id="form-contact-agent-submit">Enviar un Mensaje</button>
                                                        </div>
                                                        <div id="form-contact-agent-status"></div>
                                                    </form>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </section>
                                <hr class="thick">
                                <section id="similar-properties">
                                    <header><h2 class="no-border green-text">Inmuebles Similares</h2></header>
                                    <div class="row">
                                        @foreach ($similarProperties as $property)
                                            <div class="col-md-4 col-sm-6">
                                                <div class="property">
                                                    <a href="{{ url('detalle-de-inmueble', $property) }}">
                                                        <div class="property-image">
                                                            <img alt="{{ $property->title.' | '.config('app.name') }}" src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}" style="width: 300px; height:200px;">
                                                        </div>
                                                        <div class="overlay">
                                                            <div class="info">
                                                                <div class="tag price">{{ (($property->rental_price != 0)? '$'.$property->money_rental_price() : '$'.$property->money_sale_price()) }}</div>
                                                                <h3>{{ $property->status->name.' '.$property->category->name }}</h3>
                                                                <figure>en {{ $property->neighborhood->neighborhood_name.' de '.$property->state->state_name.', '.$property->city->city_name }}</figure>
                                                            </div>
                                                            <ul class="additional-info">
                                                                <li>
                                                                    <header>Área:</header>
                                                                    <figure>{{ $property->total_area }}<sup>2</sup></figure>
                                                                </li>
                                                                <li>
                                                                    <header>Piso(s):</header>
                                                                    <figure>{{ $property->floors }}</figure>
                                                                </li>
                                                                <li>
                                                                    <header>Cuartos:</header>
                                                                    <figure>{{ $property->bedrooms }}</figure>
                                                                </li>
                                                                <li>
                                                                    <header>Baños:</header>
                                                                    <figure>{{ $property->bathrooms }}</figure>
                                                                </li>
                                                                <li>
                                                                    <header>Garajes:</header>
                                                                    <figure>{{ $property->garages }}</figure>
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
                            <header><h3 class="green-text">Consulta de Inmuebles</h3></header>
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
                                    <select id="city_id" name="city_id"
                                        data-placeholder-empty="Selecciona un departamento..."
                                        data-placeholder-loaded="Todas las ciudades">
                                        <option value="">Selecciona un departamento...</option>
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
                                    <button type="submit" class="btn btn-default">Consultar Inmueble Ahora</button>
                                </div>
                            </form>
                        </aside>
                        @include('theme.frontoffice.layouts.includes.similar-properties')
                        @include('theme.frontoffice.layouts.includes.featured-properties')
                        {{--<aside id="our-guides">
                            <header><h3>Nuestras guías</h3></header>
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
