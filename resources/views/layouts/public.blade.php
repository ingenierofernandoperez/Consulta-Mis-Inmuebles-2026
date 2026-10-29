@php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ config('app.name', 'Consulta Mis Inmuebles S.A.S. | Tu nuevo comienzo empieza hoy!') }}</title>
    @include('theme.frontoffice.layouts.includes.meta')
    @include('theme.frontoffice.layouts.includes.head')
</head>
<body class="page-homepage navigation-fixed-top page-slider page-slider-search-box" id="page-top" data-spy="scroll" data-target=".navigation" data-offset="90">
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v15.0&appId=131647651863800&autoLogAppEvents=1" nonce="EWBYf2HG"></script>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v15.0&appId=131647651863800&autoLogAppEvents=1" nonce="j8cWUBDI"></script>
    <script>
        window.fbAsyncInit = function() {
          FB.init({
            appId      : '131647651863800',
            xfbml      : true,
            version    : 'v15.0'
          });
          FB.AppEvents.logPageView();
        };

        (function(d, s, id){
           var js, fjs = d.getElementsByTagName(s)[0];
           if (d.getElementById(id)) {return;}
           js = d.createElement(s); js.id = id;
           js.src = "https://connect.facebook.net/en_US/sdk.js";
           fjs.parentNode.insertBefore(js, fjs);
         }(document, 'script', 'facebook-jssdk'));
      </script>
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
    @include('theme.frontoffice.layouts.includes.slider')
    {{--@include('theme.frontoffice.layouts.includes.search-box-wrapper')--}}
    <div id="page-content">
        @yield('content')
        @include('theme.frontoffice.layouts.includes.banner')
        @include('theme.frontoffice.layouts.includes.our-services')
        @include('theme.frontoffice.layouts.includes.price-drop')
        @include('theme.frontoffice.layouts.includes.advertising')
        {{--@include('theme.frontoffice.layouts.includes.new-properties')
        @include('theme.frontoffice.layouts.includes.partners')
        @include('theme.frontoffice.layouts.includes.testimonials')
        @include('theme.frontoffice.layouts.includes.builders')--}}
        <div class="fb-comments" data-href="https://developers.facebook.com/docs/plugins/comments#configurator" data-width="" data-numposts="5"></div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
</div>
<div id="overlay"></div>
@include('theme.frontoffice.layouts.includes.foot')
</body>
</html>
