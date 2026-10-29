<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>{{ config('app.name', 'Inmobiliaria en Ibagué: Arriendos, Ventas y Avalúos | Consulta Mis Inmuebles') }}
    </title>
    @include('theme.frontoffice.layouts.includes.meta')
    @include('theme.frontoffice.layouts.includes.head')
</head>

<body class="page-homepage navigation-fixed-top page-slider page-slider-search-box" id="page-top" data-spy="scroll"
    data-target=".navigation" data-offset="100">
    <div id="fb-root"></div>
    <div class="wrapper">
        <div class="navigation">
            <div class="secondary-navigation color-black">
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
        {{--  @include('theme.frontoffice.layouts.includes.slider')
        @include('theme.frontoffice.layouts.includes.search-box-wrapper') --}}
        <div id="page-content">
            @yield('content')
            @include('theme.frontoffice.layouts.includes.banner')
            @include('theme.frontoffice.layouts.includes.our-services')
            @include('theme.frontoffice.layouts.includes.advertising')
            @include('theme.frontoffice.layouts.includes.price-drop')
            @include('theme.frontoffice.layouts.includes.testimonials')
            @include('theme.frontoffice.layouts.includes.advertisements')
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
                crossorigin="anonymous"></script>
            <ins class="adsbygoogle" style="display:block" data-ad-format="fluid" data-ad-layout-key="-86+eo+0+2-1"
                data-ad-client="ca-pub-2525109382075091" data-ad-slot="6681435050"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
            {{--
        @include('theme.frontoffice.layouts.includes.partners')
        @include('theme.frontoffice.layouts.includes.builders') --}}
        </div>
        @include('theme.frontoffice.layouts.includes.page-footer')
        @include('theme.frontoffice.layouts.includes.foot')
    </div>
    <div id="overlay"></div>
</body>

</html>
