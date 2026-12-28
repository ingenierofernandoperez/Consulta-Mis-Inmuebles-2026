@extends('theme.frontoffice.layouts.template')

@section('title', 'Resultados del Glosario Inmobiliario | ' . config('app.name'))
@section('meta_description', 'Resultados de búsqueda en el glosario inmobiliario, jurídico y de avalúos de Consulta Mis Inmuebles S.A.S.')
@section('meta_keywords', 'glosario inmobiliario, términos bienes raíces Colombia, diccionario avalúos, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-glosario.jpg')
@section('meta_robots', 'noindex, follow')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9 col-sm-9">
            <section id="faq">
                <header><h1 class="center">Glosario de La <strong>Agencia Inmobiliaria</strong><br /><span class="green-text">Consulta Mis Inmuebles S.A.S.</span></h1></header>
                <br />
                <div id="glossaries">
                @foreach ($glossaries as $glossary)
                    <article class="faq">
                        <figure class="icon">{{ $count = $count+1; }}</figure>
                        <div class="wrapper">
                            <header class="green-text">{{ $glossary->name }} <span class="black-text">({{ $glossary->type_glossary }})</span></header>
                            <p class="justify black-text" style="text-align:justify !important; color:black !important;">{!! $glossary->description !!}</p>
                            <aside class="black-text">¿Te resultó útil esta respuesta?<a href="#">Si</a><a href="#">No</a> | <span class="black-text">Fuente:</span> <a href="{{ $glossary->link }}" rel="follow"><span class="green-text">{{ $glossary->font }}</span></a></aside>
                        </div>
                    </article>
                @endforeach
                </div>
                <div id="pagination">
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
<script>
function cargarRegistros(pagina = 1) {
    $.ajax({
        url: "{{ route('glosario.resultados') }}",
        type: 'GET',
        data: { page: pagina },
        success: function(response) {
            $('#glossaries').html(response);
        }
    });
}

$(document).ready(function() {
    cargarRegistros();

    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
        var pagina = $(this).attr('href').split('pagina=')[1];
        cargarRegistros(pagina);
    });
});
</script>
@endsection
