    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon" />
    <link rel="stylesheet" href='http://fonts.googleapis.com/css?family=Roboto:300,400,700' type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/fonts/font-awesome.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/bootstrap/css/bootstrap.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/bootstrap-select.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/jquery.slider.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/owl.carousel.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/owl.transitions.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/style.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/custom/custom.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/sweetalert2.min.css') }}" type="text/css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    {{-- Google Analytics --}}
    @if (app()->environment('production'))
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-XT065L7LJ8"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', 'G-XT065L7LJ8');
        </script>
    @endif
    <script src="https://www.googleoptimize.com/optimize.js?id=OPT-NNGTJWW"></script>
    <style>
        .floatWapp {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #35b729;
            color: #FFF !important;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .floatWapp:hover {
            color: #FFF !important;
            background-color: #2e9f23;
            text-decoration: none;
        }
        .my-floatWapp {
            /* Flexbox handles centering */
        }

        @media (max-width: 767px) {
            .floatWapp {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
                font-size: 25px;
            }
        }
    </style>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XT065L7LJ8"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-XT065L7LJ8');
    </script>
    @yield('head')
