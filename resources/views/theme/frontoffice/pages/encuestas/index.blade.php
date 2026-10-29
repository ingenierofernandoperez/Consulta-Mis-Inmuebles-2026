@extends('theme.frontoffice.layouts.template')

@section('title', 'Encuestas')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9 col-sm-9">
            <section id="faq">
                <header><h1 class="center">Encuestas de La <strong>Agencia Inmobiliaria</strong><br /><span class="green-text">Consulta Mis Inmuebles S.A.S.</span></h1></header>
                <br />
                <div class="form-group" style="margin-bottom: 30px;">
                    <input type="text" id="search-survey" class="form-control" placeholder="Buscar en encuestas..." style="border: 1px solid #79B828; border-radius: 5px; padding: 10px;">
                </div>
                @php $i = 1; @endphp
                @foreach($surveys as $survey)
                <article class="faq faq-item" id="survey-{{ $survey->id }}">
                    <figure class="icon">{{ $i++ }}</figure>
                    <div class="wrapper">
                        <header class="faq-title">{{ $survey->name }}</header>
                        <aside style="margin-top: 15px; display: flex; align-items: center; flex-wrap: wrap;">
                            <a href="{{ url('encuestas/' . $survey->slug) }}" class="btn" style="background-color: #79B828; color: white; border: none; padding: 5px 15px; border-radius: 4px;">Ver/Realizar encuesta</a>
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
                    {!! $surveys->links('pagination::bootstrap-4') !!}
                </div>
            </section>
        </div>
        <div class="col-md-3 col-sm-3">
            <section id="sidebar">
                @include('theme.frontoffice.layouts.includes.sidebar-index')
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
            $('#search-survey').on('keyup', function() {
                var words = $(this).val().trim().split(/\s+/);
                var regexes = words.map(function(w) { return new RegExp(w, 'i'); });
                $('.faq-item').filter(function() {
                    var text = $(this).text();
                    var match = regexes.every(function(regex) { return regex.test(text); });
                    $(this).toggle(match);
                });
            });
        });
    </script>
@endsection
