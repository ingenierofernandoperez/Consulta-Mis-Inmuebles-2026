@if (isset($banners) && count($banners) > 0)
    <style>
        .dynamic-banner-section {
            width: 100%;
            overflow: hidden;
            margin-top: 153px !important;
            /* Espacio para el menú fijo en desktop (basado en el slider original) */
        }

        .dynamic-banner-section .carousel-inner>.item {
            background-color: #f5f5f5;
            /* Fondo sutil para llenar los espacios si la imagen es más angosta o más corta */
        }

        .dynamic-banner-section .carousel-inner>.item>a>img,
        .dynamic-banner-section .carousel-inner>.item>img {
            width: 100%;
            height: 500px;
            /* Alto fijo sugerido para PC */
            object-fit: contain;
            /* Cambiado a contain para mostrar toda la imagen sin cortes */
            display: block;
            margin: 0 auto;
            /* Centrar la imagen dentro del contenedor */
        }

        @media (max-width: 991px) {
            .dynamic-banner-section {
                margin-top: 95px !important;
            }

            .dynamic-banner-section .carousel-inner>.item>a>img,
            .dynamic-banner-section .carousel-inner>.item>img {
                height: 350px;
                /* Alto fijo para tablets */
            }
        }

        @media (max-width: 768px) {
            .dynamic-banner-section {
                margin-top: 20px !important;
            }

            .dynamic-banner-section .carousel-inner>.item>a>img,
            .dynamic-banner-section .carousel-inner>.item>img {
                height: 250px;
                /* Alto fijo para móviles */
            }
        }

        @media (max-width: 480px) {
            .dynamic-banner-section {
                margin-top: 0px !important;
            }

            .dynamic-banner-section .carousel-inner>.item>a>img,
            .dynamic-banner-section .carousel-inner>.item>img {
                height: 200px;
                /* Alto fijo para móviles pequeños */
            }
        }
    </style>
    <section id="banner" class="dynamic-banner-section">
        <div id="homepage-banners" class="carousel slide" data-ride="carousel" data-interval="5000">
            <!-- Indicators -->
            @if (count($banners) > 1)
                <ol class="carousel-indicators">
                    @foreach ($banners as $key => $banner)
                        <li data-target="#homepage-banners" data-slide-to="{{ $key }}"
                            class="{{ $key == 0 ? 'active' : '' }}"></li>
                    @endforeach
                </ol>
            @endif

            <!-- Wrapper for slides -->
            <div class="carousel-inner" role="listbox">
                @foreach ($banners as $key => $banner)
                    <div class="item {{ $key == 0 ? 'active' : '' }}">
                        <a href="javascript:void(0){{-- $banner->url ?? ($banner->link ?? 'javascript:void(0)') --}}" target="_self"
                            style="display: block; width: 100%;">
                            <img src="{{ asset('images/banners/long_banner/' . $banner->long_banner) }}"
                                alt="{{ $banner->name }}">
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Controls -->
            @if (count($banners) > 1)
                <a class="left carousel-control" href="#homepage-banners" role="button" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="right carousel-control" href="#homepage-banners" role="button" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            @endif
        </div>
    </section>
@else
    {{-- Fallback: Banner estático en caso de que no haya banners activos en la Base de Datos --}}
    <section id="banner" style="margin-top: 120px !important;">
        <div class="block has-dark-background background-color-default-darker center text-banner"
            style="width:100% !important; height:100% !important; background-position: 50% 50% !important; top:50% !important; bottom:50% !important;">
            <div class="container-fluid">
                <h1 class="no-bottom-margin no-border" style="font-weight: bold; font-size: 20px;"><span
                        style="color:#CCC;">Agencia&nbsp;Inmobiliaria
                    </span>Consulta&nbsp;Mis&nbsp;Inmuebles&nbsp;S.A.S.
                    <span style="color:#ecb40f;">Tu&nbsp;nuevo&nbsp;comienzo&nbsp;empieza&nbsp;hoy!</span>
                </h1>
            </div>
        </div>
    </section>
@endif
