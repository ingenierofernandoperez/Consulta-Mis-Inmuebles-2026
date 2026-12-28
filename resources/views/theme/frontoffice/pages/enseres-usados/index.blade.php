@extends('theme.frontoffice.layouts.template')

@section('title', 'Enseres Usados en Excelente Estado | ' . config('app.name'))
@section('meta_description', 'Descubre enseres usados, muebles y electrodomésticos en excelente estado disponibles en Ibagué y el Tolima con Consulta Mis Inmuebles S.A.S.')
@section('meta_keywords', 'enseres usados Ibagué, muebles segunda mano Tolima, electrodomésticos usados Colombia, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-enseres.jpg')
@section('meta_image_alt', 'Enseres Usados en Excelente Estado — Consulta Mis Inmuebles S.A.S.')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9 col-sm-9">
            <section id="results">
                <header><h1 class="green-text">Enseres en Permuta</h1></header>
                <section id="search-filter">
                    <figure><h3><i class="fa fa-search"></i>Resultados de la búsqueda:</h3>
                        <span class="search-count">{{ $renta_properties->count() }}</span>
                        <div class="sorting">
                            <div class="form-group">
                                <select name="sorting">
                                    <option value="">Ordenar por</option>
                                    <option value="1">El precio más bajo primero</option>
                                    <option value="2">El precio más alto primero</option>
                                    <option value="3">Fecha de publicación</option>
                                </select>
                            </div>
                        </div>
                    </figure>
                </section>
                <section id="properties">
                <div class="grid">
                @foreach ($renta_properties as $inmueble)
                <div class="property masonry">
                    <div class="inner">
                        <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow">
                            <div class="property-image">
                                <figure class="tag status">{{ $inmueble->status->name }}</figure>
                                <figure class="type" title="{{ $inmueble->title }}"></figure>
                                <div class="overlay">
                                    <div class="info">
                                        <div class="tag price">{{ (($inmueble->rental_price != 0)? '$'.$inmueble->money_rental_price() : '$'.$inmueble->money_sale_price()) }}</div>
                                    </div>
                                </div>
                                    <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" alt="{{ $inmueble->title.' - '.config('app.name') }}" class="image-responsive" style="width:100% !important; height:210px !important;" />
                            </div>
                        </a>
                        <aside>
                            <header>
                                <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow"><h3 class="green-text">{{ $inmueble->code.', '.$inmueble->status->name.' '.$inmueble->category->name }}</h3></a>
                                <figure>{{ $inmueble->state->state_name.','.$inmueble->city->city_name.' / '.$inmueble->country->country_name }}</figure>
                            </header>
                            <p><strong class="black-text">Agente Inmobiliario: {{ $inmueble->agent->fullname }}</strong></p>
                            <dl>
                                <dt>Estado:</dt>
                                <dd>{{ $inmueble->status->name }}</dd>
                                <dt>Área:</dt>
                                <dd>{{ $inmueble->total_area }} m<sup>2</sup></dd>
                                <dt>Cuartos:</dt>
                                <dd>{{ $inmueble->bedrooms }}</dd>
                                <dt>Baños:</dt>
                                <dd>{{ $inmueble->bathrooms }}</dd>
                                <dt>Garajes:</dt>
                                <dd>{{ $inmueble->garages }}</dd>
                            </dl>
                            <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow" class="link-arrow">Ver Más</a>
                        </aside>
                    </div>
                </div>
                @endforeach
                </div><!-- /js-masonry-->
                    <!-- Pagination -->
                    {{--<div class="center">
                        <ul class="pagination">
                            <li class="active"><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li><a href="#">5</a></li>
                        </ul><!-- /.pagination-->
                    </div>--}}<!-- /.center-->
                </section><!-- /#properties-->
            </section><!-- /#results -->
        </div><!-- /.col-md-9 -->
        <!-- end Results -->

        <!-- sidebar -->
        <div class="col-md-3 col-sm-3">
            <section id="sidebar">
                <aside id="edit-search">
                    <header><h3 class="green-text">Consultar Inmuebles</h3></header>
                        <form role="form" id="form-sidebar" class="form-search" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET">
                            <div class="form-group">
                                <input type="text" class="form-control" id="code" name="code" placeholder="Código">
                            </div>
                            <div class="form-group">
                                <select name="status_id">
                                    <option value="">Servicio</option>
                                    @foreach ($status as $statu)
                                        <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="category_id">
                                    <option value="">Categoría</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="country_id">
                                    <option value="">País</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="state_id">
                                    <option value="">Departamento</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="city_id"
                                    data-placeholder-empty="Selecciona un departamento..."
                                    data-placeholder-loaded="Todas las ciudades">
                                    <option value="">Selecciona un departamento...</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="price-range">
                                    <input id="price-input" type="text" name="price" value="1000;299000">
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-default">Consultar Inmueble</button>
                            </div>
                        </form>
                </aside>
                {{--@include('theme.frontoffice.layouts.includes.featured-properties')--}}
                <aside id="our-guides">
                    <header><h3 class="green-text">Nuestra FanPage</h3></header>
                    <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/" data-tabs="timeline" data-width="" data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a></blockquote></div>
                </aside>
                {{--<aside id="our-guides">
                    <header><h3>Our Guides</h3></header>
                    <a href="#" class="universal-button">
                        <figure class="fa fa-home"></figure>
                        <span>Buying Guide</span>
                        <span class="arrow fa fa-angle-right"></span>
                    </a><!-- /.universal-button -->
                    <a href="#" class="universal-button">
                        <figure class="fa fa-umbrella"></figure>
                        <span>Right Insurance for You</span>
                        <span class="arrow fa fa-angle-right"></span>
                    </a><!-- /.universal-button -->
                </aside>--}}
            </section>
        </div>
    </div>
</div>
@endsection

@section('foot')
@endsection
