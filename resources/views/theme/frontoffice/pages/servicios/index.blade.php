@extends('theme.frontoffice.layouts.template')

@section('title', 'Servicios')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-sm-8">
            <section id="content">
                <header><h1 style="color:black;">Nuestros Servicios</h1></header>
                @foreach ($services as $service)
                <article class="our-service">
                    <header><a href="{{ url('detalle-de-servicio/'.$service->slug) }}"><h2 class="green-text">{{ $service->name }}</h2></a></header>
                    <a href="{{ url('detalle-de-servicio/'.$service->slug) }}"><img src="{{ asset('images/services/image/'.$service->image) }}" style="width:100%; height:auto;"></a>
                    <p class="black-text" style="text-align: justify;">{!! $service->description !!}</p>
                    <aside style="margin-top: 15px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                        <a href="{{ url('detalle-de-servicio/'.$service->slug) }}" class="link-arrow" style="margin-bottom: 0;">Leer más</a>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode('*'.$service->name."*\n\n".strip_tags(html_entity_decode($service->description))."\n\n- Consulta Mis Inmuebles S.A.S.") }}" target="_blank" class="btn-faq-share" style="color: #25D366; text-decoration: none; border: 1px solid #25D366; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                            <i class="fa fa-whatsapp"></i> Compartir
                        </a>
                    </aside>
                </article>
                @endforeach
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
                    {!! $services->links('pagination::bootstrap-4') !!}
                </div>
            </section>
        </div>
        <div class="col-md-4 col-sm-4">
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
@endsection

@section('foot')
@endsection
