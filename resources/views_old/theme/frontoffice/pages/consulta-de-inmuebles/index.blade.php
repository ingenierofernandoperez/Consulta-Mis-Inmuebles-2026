@extends('theme.frontoffice.layouts.template')

@section('title', 'Políticas de Privacidad')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9 col-sm-9">
            <section id="results">
                <header><h1><strong class="green-text">Listado de inmuebles consultados</strong></h1></header>
                <section id="search-filter">
                    <figure><h3><i class="fa fa-search"></i>Resultados de la consulta:</h3>
                        <span class="search-count">{{ $searchs->count() }}</span>
                        <div class="sorting">
                            <div class="form-group">
                                <select name="sorting">
                                    <option value="">Ordenar por</option>
                                    <option value="1">Precio más bajo</option>
                                    <option value="2">Precio más alto</option>
                                    <option value="3">Fecha publicado</option>
                                </select>
                            </div>
                        </div>
                    </figure>
                </section>
                <section id="properties" class="display-lines">
                    @foreach ($searchs as $inmueble)
                    <div class="property">
                        <figure class="tag status">{{ $inmueble->status->name }}</figure>
                        <figure class="type" title="Apartment"><img src="assets/img/property-types/apartment.png" alt=""></figure>
                        <div class="property-image">
                            <figure class="ribbon">Rebajado</figure>
                            <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow">
                                <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" alt="{{ $inmueble->title.' - '.config('app.name') }}" class="image-responsive" style="width:100% !important; height:210px !important;" />
                            </a>
                        </div>
                        <div class="info">
                            <header>
                                <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow"><h3>{{ $inmueble->title }}</h3></a>
                                <figure>{{ $inmueble->subtitle }}</figure>
                            </header>
                            <div class="tag price">{{ (($inmueble->rental_price != 0)? '$'.$inmueble->money_rental_price() : '$'.$inmueble->money_sale_price()) }}</div>
                            <aside>
                                <p>{{ $inmueble->description }}</p>
                                <dl>
                                    <dt>Estado:</dt>
                                        <dd>{{ $inmueble->status->name }}</dd>
                                    <dt>Área Terreno:</dt>
                                        <dd>{{ $inmueble->area.' '.$inmueble->type_area->symbol }}</dd>
                                    <dt>Área Construida:</dt>
                                        <dd>{{ $inmueble->built_area.' '.$inmueble->type_area->symbol }}</dd>
                                    <dt>Alcobas:</dt>
                                        <dd>{{ $inmueble->bedrooms }}</dd>
                                    <dt>Baños:</dt>
                                        <dd>{{ $inmueble->bathrooms }}</dd>
                                    <dt>Garajes:</dt>
                                        <dd>{{ $inmueble->garages }}</dd>
                                </dl>
                            </aside>
                            <a href="{{ url('detalle-de-inmueble', $inmueble) }}" class="link-arrow" target="_self" rel="follow">Ver inmueble</a>
                        </div>
                    </div>
                    @endforeach
                    {{--
                    <div class="property">
                        <figure class="type" title="House Boat"><img src="assets/img/property-types/houseboat.png" alt=""></figure>
                        <div class="property-image">
                            <a href="property-detail.html">
                                <img alt="" src="assets/img/properties/property-03.jpg">
                            </a>
                        </div>
                        <div class="info">
                            <header>
                                <a href="property-detail.html"><h3>987 Cantebury Drive</h3></a>
                                <figure>Golden Valley, MN 55427</figure>
                            </header>
                            <div class="tag price">$ 38,000</div>
                            <aside>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum,
                                    bibendum purus sit amet, vulputate mauris. Ut adipiscing gravida tincidunt...
                                </p>
                                <dl>
                                    <dt>Status:</dt>
                                    <dd>Sale</dd>
                                    <dt>Area:</dt>
                                    <dd>860 m<sup>2</sup></dd>
                                    <dt>Beds:</dt>
                                    <dd>3</dd>
                                    <dt>Baths:</dt>
                                    <dd>2</dd>

                                </dl>
                            </aside>
                            <a href="property-detail.html" class="link-arrow">Ver inmueble</a>
                        </div>
                    </div><!-- /.property -->
                    <div class="property no-border">
                        <figure class="type" title="Single Family"><img src="assets/img/property-types/single-family.png" alt=""></figure>
                        <figure class="tag status">En arriendo</figure>
                        <div class="property-image">
                            <a href="property-detail.html">
                                <img alt="" src="assets/img/properties/property-02.jpg">
                            </a>
                        </div>
                        <div class="info">
                            <header>
                                <a href="property-detail.html"><h3>2479 Murphy Court</h3></a>
                                <figure>Minneapolis, MN 55402 </figure>
                            </header>
                            <div class="tag price">$ 100,000</div>
                            <aside>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum,
                                    bibendum purus sit amet, vulputate mauris. Ut adipiscing gravida tincidunt...
                                </p>
                                <dl>
                                    <dt>Status:</dt>
                                    <dd>Sale</dd>
                                    <dt>Area:</dt>
                                    <dd>860 m<sup>2</sup></dd>
                                    <dt>Beds:</dt>
                                    <dd>3</dd>
                                    <dt>Baths:</dt>
                                    <dd>2</dd>

                                </dl>
                            </aside>
                            <a href="property-detail.html" class="link-arrow">Ver inmueble</a>
                        </div>
                    </div><!-- /.property -->
                    --}}
                    <section id="advertising">
                        <a href="submit.html">
                            <div class="banner">
                                <div class="wrapper">
                                    <span class="title">Do you want your property to be listed here?</span>
                                    <span class="submit">Submit it now! <i class="fa fa-plus-square"></i></span>
                                </div>
                            </div><!-- /.banner-->
                        </a>
                    </section><!-- /#adveritsing-->
                    {{--
                    <div class="property">
                        <figure class="tag status">En venta</figure>
                        <figure class="type" title="Garage"><img src="assets/img/property-types/garage.png" alt=""></figure>
                        <div class="property-image">
                            <a href="property-detail.html">
                                <img alt="" src="assets/img/properties/property-05.jpg">
                            </a>
                        </div>
                        <div class="info">
                            <header>
                                <a href="property-detail.html"><h3>3542 Bryan Street</h3></a>
                                <figure>Lexington, NC 27292 </figure>
                            </header>
                            <div class="tag price">$ 75,000</div>
                            <aside>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum,
                                    bibendum purus sit amet, vulputate mauris. Ut adipiscing gravida tincidunt...
                                </p>
                                <dl>
                                    <dt>Status:</dt>
                                    <dd>Sale</dd>
                                    <dt>Area:</dt>
                                    <dd>860 m<sup>2</sup></dd>
                                    <dt>Beds:</dt>
                                    <dd>3</dd>
                                    <dt>Baths:</dt>
                                    <dd>2</dd>
                                </dl>
                            </aside>
                            <a href="property-detail.html" class="link-arrow">Ver inmueble</a>
                        </div>
                    </div><!-- /.property -->
                    <div class="property">
                        <figure class="tag status">En venta</figure>
                        <figure class="type" title="Apartment"><img src="assets/img/property-types/apartment.png" alt=""></figure>
                        <div class="property-image">
                            <a href="property-detail.html">
                                <img alt="" src="assets/img/properties/property-06.jpg">
                            </a>
                        </div>
                        <div class="info">
                            <header>
                                <a href="property-detail.html"><h3>2186 Rinehart Road</h3></a>
                                <figure>Doral, FL 33178</figure>
                            </header>
                            <div class="tag price">$ 238,000</div>
                            <aside>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum,
                                    bibendum purus sit amet, vulputate mauris. Ut adipiscing gravida tincidunt...
                                </p>
                                <dl>
                                    <dt>Status:</dt>
                                    <dd>Sale</dd>
                                    <dt>Area:</dt>
                                    <dd>860 m<sup>2</sup></dd>
                                    <dt>Beds:</dt>
                                    <dd>3</dd>
                                    <dt>Baths:</dt>
                                    <dd>2</dd>
                                </dl>
                            </aside>
                            <a href="property-detail.html" class="link-arrow">Ver inmueble</a>
                        </div>
                    </div><!-- /.property -->
                    <div class="property">
                        <figure class="type" title="Villa"><img src="assets/img/property-types/villa.png" alt=""></figure>
                        <div class="property-image">
                            <a href="property-detail.html">
                                <img alt="" src="assets/img/properties/property-08.jpg">
                            </a>
                        </div>
                        <div class="info">
                            <header>
                                <a href="property-detail.html"><h3>1949 Tennessee Avenue</h3></a>
                                <figure>Westland, MI 48185 </figure>
                            </header>
                            <div class="tag price">$ 38,000</div>
                            <aside>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras et dui vestibulum,
                                    bibendum purus sit amet, vulputate mauris. Ut adipiscing gravida tincidunt...
                                </p>
                                <dl>
                                    <dt>Status:</dt>
                                    <dd>Sale</dd>
                                    <dt>Area:</dt>
                                    <dd>860 m<sup>2</sup></dd>
                                    <dt>Beds:</dt>
                                    <dd>3</dd>
                                    <dt>Baths:</dt>
                                    <dd>2</dd>

                                </dl>
                            </aside>
                            <a href="property-detail.html" class="link-arrow">Ver inmueble</a>
                        </div>
                    </div><!-- /.property -->
                    --}}
                    <!-- Pagination -->
                    <div class="center">
                        <ul class="pagination">
                            <li class="active"><a href="#">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                            <li><a href="#">5</a></li>
                        </ul><!-- /.pagination-->
                    </div><!-- /.center-->
                </section><!-- /#properties-->
            </section><!-- /#results -->
        </div>
        <div class="col-md-3 col-sm-3">
            <section id="sidebar">
                <aside id="edit-search">
                    <header><h3 class="green-text">Consulta de Inmuebles</h3></header>
                    <form role="form" id="form-sidebar" method="GET" class="form-search" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}">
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
                            <button type="submit" class="btn btn-default">Consultar Inmueble</button>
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
@endsection

@section('foot')
@endsection
