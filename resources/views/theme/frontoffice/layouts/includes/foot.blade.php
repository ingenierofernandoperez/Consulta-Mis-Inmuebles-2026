    <script type="text/javascript" src="{{ asset('assets/frontoffice/js/jquery-2.1.0.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/frontoffice/js/custom-cmi.js') }}"></script>
    <script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery-migrate-1.2.1.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/smoothscroll.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/owl.carousel.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/bootstrap-select.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.validate.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.placeholder.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/icheck.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.vanillabox-0.1.5.min.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/retina-1.1.0.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jshashtable-2.1_src.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.numberformatter-1.2.3.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/tmpl.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.dependClass-0.1.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/draggable-0.1.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/jquery.slider.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/frontoffice/assets/js/custom.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/sweetalert2@11.js') }}"></script>
    @include('sweetalert::alert')
    <!--[if gt IE 8]>
    <script type="text/javascript" src="{{-- asset('assets/frontoffice/js/ie.js') --}}"></script>
    <![endif]-->
    <script type="text/javascript">
        $(window).load(function() {
            initializeOwl(false);
        });
        $(document).ready(function() {
            try {
                var $slider = $(".homepage-slider");
                if ($slider.length) {
                    $slider.owlCarousel({
                        items: 1,
                        loop: true,
                        autoplay: true,
                        autoplayTimeout: 5000,
                        nav: true
                    });
                    console.log("Slider inicializado correctamente");
                }
            } catch (e) {
                console.error("Error en OwlCarousel: ", e);
                // Si falla, mostramos el contenedor manualmente
                $(".homepage-slider").show();
            }
        });
    </script>
    <script async
        src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v15.0&appId=131647651863800&autoLogAppEvents=1"
        nonce="EWBYf2HG"></script>
    <script type="text/javascript">
        var chatbox = document.getElementById('fb-customer-chat');
        if (chatbox) {
            chatbox.setAttribute("page_id", "576802862996299");
            chatbox.setAttribute("attribution", "biz_inbox");
        }
    </script>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'es',
                includedLanguages: 'en,es,ca,eu,gl,fr,it,pt,de',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                gaTrack: true
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MWC5KBX" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-174924021-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-174924021-1');
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
        crossorigin="anonymous"></script>
    <!-- End Google Tag Manager (noscript) -->
    @include('theme.frontoffice.layouts.includes.whatsapp-float')
    @if(auth()->check() && session()->get('show_login_notifications_modal', false))
        @include('theme.backoffice.layouts.includes.notifications-modal')
    @endif
    @yield('foot')
