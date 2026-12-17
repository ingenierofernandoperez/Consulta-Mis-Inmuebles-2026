@if (isset($banners) && count($banners) > 0)
    <section id="banner" class="cmi-hero-banner">
        <div id="homepage-banners" class="carousel slide" data-ride="carousel" data-interval="5500">
            @if (count($banners) > 1)
                <ol class="carousel-indicators cmi-hero-indicators">
                    @foreach ($banners as $key => $banner)
                        <li data-target="#homepage-banners" data-slide-to="{{ $key }}"
                            class="{{ $key == 0 ? 'active' : '' }}"></li>
                    @endforeach
                </ol>
            @endif

            <div class="carousel-inner" role="listbox">
                @foreach ($banners as $key => $banner)
                    @php
                        $bannerSrc = asset('images/banners/long_banner/' . $banner->long_banner);
                        $bannerHref = !empty($banner->url) ? $banner->url : (!empty($banner->link) ? $banner->link : 'javascript:void(0)');
                    @endphp
                    <div class="item {{ $key == 0 ? 'active' : '' }}">
                        <div class="cmi-hero-slide">
                            <div class="cmi-hero-backdrop" style="background-image: url('{{ $bannerSrc }}');"></div>
                            <a href="{{ $bannerHref }}"
                                target="{{ $bannerHref !== 'javascript:void(0)' ? '_blank' : '_self' }}"
                                class="cmi-hero-slide-link">
                                <img src="{{ $bannerSrc }}" alt="{{ $banner->name ?? config('app.name') }}"
                                    class="cmi-hero-img"
                                    decoding="async"
                                    @if($key == 0) fetchpriority="high" @else loading="lazy" @endif>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (count($banners) > 1)
                <a class="left carousel-control cmi-hero-ctrl" href="#homepage-banners" role="button" data-slide="prev"
                    aria-label="Banner anterior">
                    <span class="cmi-hero-arrow"><i class="fa fa-chevron-left"></i></span>
                </a>
                <a class="right carousel-control cmi-hero-ctrl" href="#homepage-banners" role="button" data-slide="next"
                    aria-label="Banner siguiente">
                    <span class="cmi-hero-arrow"><i class="fa fa-chevron-right"></i></span>
                </a>
            @endif
        </div>
    </section>
@else
    <section id="banner" class="cmi-hero-banner cmi-hero-fallback">
        <div class="cmi-fluid">
            <div class="cmi-hero-fallback-inner">
                <span class="cmi-hero-pill"><i class="fa fa-shield"></i> Agencia Inmobiliaria Certificada</span>
                <h1>Consulta Mis Inmuebles S.A.S.</h1>
                <p>Arriendos, ventas, administración de propiedades y avalúos certificados R.A.A. / A.N.A. — <strong>¡Tu nuevo comienzo empieza hoy!</strong></p>
                <div class="cmi-hero-fallback-actions">
                    <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-btn-primary">
                        <i class="fa fa-key"></i> Ver Arriendos
                    </a>
                    <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-btn-gold">
                        <i class="fa fa-home"></i> Ver Ventas
                    </a>
                </div>
            </div>
        </div>
    </section>
@endif
