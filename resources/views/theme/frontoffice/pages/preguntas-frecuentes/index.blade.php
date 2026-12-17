@extends('theme.frontoffice.layouts.template')

@section('title', 'Preguntas Frecuentes Inmobiliarias | ' . config('app.name'))
@section('meta_description', 'Resuelve tus dudas sobre arriendos, requisitos, compra y venta de inmuebles, avalúos certificados y administración de propiedades en Consulta Mis Inmuebles S.A.S.')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9 col-sm-9">
            <section id="faq">
                <header><h1 class="center">Preguntas Frecuentes en La <strong>Agencia Inmobiliaria</strong><br /><span class="green-text">Consulta Mis Inmuebles S.A.S.</span></h1></header>
                <br />
                <div class="form-group" style="margin-bottom: 30px;">
                    <input type="text" id="search-faq" class="form-control" placeholder="Buscar en preguntas frecuentes..." style="border: 1px solid #79B828; border-radius: 5px; padding: 10px;">
                </div>
                @php $i = 1; @endphp
                @foreach($faqs as $faq)
                <article class="faq faq-item" id="faq-{{ $faq->id }}">
                    <figure class="icon">{{ $i++ }}</figure>
                    <div class="wrapper">
                        <header class="faq-title">{{ $faq->question }}</header>
                        <div class="justify faq-desc" style="text-align:justify;">{!! $faq->answer !!}</div>
                        <aside id="faq-vote-{{ $faq->id }}" style="margin-top: 15px; display: flex; align-items: center; flex-wrap: wrap;">
                            <span style="margin-right: 15px;">¿Te resultó útil esta respuesta?</span>
                            <a href="#" class="btn-faq-vote" data-id="{{ $faq->id }}" data-type="yes" style="position:relative; margin-right: 15px; text-decoration: none;">Si
                                <span class="badge" id="vote-yes-{{ $faq->id }}" style="position:absolute; top:-10px; right:-15px; background-color:#79B828; color:white; border-radius:50%; padding: 2px 6px; font-size:10px;">{{ $faq->useful_yes }}</span>
                            </a>
                            <a href="#" class="btn-faq-vote" data-id="{{ $faq->id }}" data-type="no" style="position:relative; margin-right: 20px; text-decoration: none;">No
                                <span class="badge" id="vote-no-{{ $faq->id }}" style="position:absolute; top:-10px; right:-15px; background-color:#d9534f; color:white; border-radius:50%; padding: 2px 6px; font-size:10px;">{{ $faq->useful_no }}</span>
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode('*'.$faq->question."*\n\n".strip_tags(html_entity_decode($faq->answer))."\n\n- Consulta Mis Inmuebles S.A.S.") }}" target="_blank" class="btn-faq-share" style="color: #25D366; text-decoration: none; border: 1px solid #25D366; padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; margin-left: auto;">
                                <i class="fa fa-whatsapp"></i> Compartir
                            </a>
                        </aside>
                    </div>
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
                    {!! $faqs->links('pagination::bootstrap-4') !!}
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
@endsection

@section('foot')
    <script>
        $(document).ready(function() {
            $('#search-faq').on('keyup', function() {
                var words = $(this).val().trim().split(/\s+/);
                var regexes = words.map(function(w) { return new RegExp(w, 'i'); });
                $('.faq-item').filter(function() {
                    var text = $(this).text();
                    var match = regexes.every(function(regex) { return regex.test(text); });
                    $(this).toggle(match);
                });
            });

            $('.btn-faq-vote').on('click', function(e) {
                e.preventDefault();
                var btn = $(this);
                var id = btn.data('id');
                var type = btn.data('type');
                var parent = $('#faq-vote-' + id);

                $.ajax({
                    url: "{{ url('preguntas-frecuentes') }}/" + id + "/vote",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        type: type
                    },
                    success: function(response) {
                        if(response.success) {
                            var counterSpan = btn.find('span.badge');
                            counterSpan.text(parseInt(counterSpan.text()) + 1);
                            btn.siblings('.btn-faq-vote').css('pointer-events', 'none').css('opacity', '0.5');
                            btn.css('pointer-events', 'none');
                            parent.append(' <strong style="color: #79B828; margin-left: 10px;">¡Gracias por tu voto!</strong>');
                        }
                    }
                });
            });
        });
    </script>
@endsection
