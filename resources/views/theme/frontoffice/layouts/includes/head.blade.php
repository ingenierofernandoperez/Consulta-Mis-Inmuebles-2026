    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,700&display=swap" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/bootstrap/css/bootstrap.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/bootstrap-select.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/jquery.slider.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/owl.carousel.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/owl.transitions.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/style.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/frontoffice/css/custom/custom.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/backoffice/css/sweetalert2.min.css') }}" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    {{-- Google Analytics 4 (carga única asíncrona) --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XT065L7LJ8"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XT065L7LJ8');
    </script>
    <style>
        .floatWapp,
        .floatWapp:link,
        .floatWapp:visited {
            position: fixed !important;
            width: 60px;
            height: 60px;
            bottom: 28px;
            right: 28px;
            background-color: #25D366 !important;
            color: #FFFFFF !important;
            border: none;
            border-radius: 50% !important;
            text-align: center;
            text-decoration: none !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.28);
            z-index: 9990 !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .floatWapp:hover,
        .floatWapp:focus,
        .floatWapp:active {
            color: #FFFFFF !important;
            background-color: #1EBE57 !important;
            text-decoration: none !important;
            outline: none;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.34);
        }
        .floatWapp .my-floatWapp,
        .floatWapp svg {
            width: 32px;
            height: 32px;
            display: block;
            color: #FFFFFF !important;
            fill: #FFFFFF !important;
            flex-shrink: 0;
        }
        .floatWapp svg path {
            fill: #FFFFFF !important;
        }
        .floatWapp .floatWapp-tooltip {
            position: absolute;
            right: 72px;
            top: 50%;
            transform: translateY(-50%) translateX(6px);
            background-color: #1F2937 !important;
            color: #FFFFFF !important;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            padding: 8px 12px;
            border-radius: 6px;
            white-space: nowrap;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.22);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
        }
        .floatWapp .floatWapp-tooltip::after {
            content: "";
            position: absolute;
            top: 50%;
            right: -6px;
            margin-top: -6px;
            border-width: 6px 0 6px 6px;
            border-style: solid;
            border-color: transparent transparent transparent #1F2937;
        }
        .floatWapp:hover .floatWapp-tooltip,
        .floatWapp:focus .floatWapp-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateY(-50%) translateX(0);
        }

        @media (max-width: 767px) {
            .floatWapp,
            .floatWapp:link,
            .floatWapp:visited {
                width: 48px;
                height: 48px;
                bottom: calc(14px + env(safe-area-inset-bottom, 0px));
                right: 12px;
            }
            .floatWapp .my-floatWapp,
            .floatWapp svg {
                width: 25px;
                height: 25px;
            }
            .floatWapp .floatWapp-tooltip {
                display: none !important;
            }
        }
        @media (max-width: 380px) {
            .floatWapp,
            .floatWapp:link,
            .floatWapp:visited {
                width: 44px;
                height: 44px;
                right: 10px;
            }
            .floatWapp .my-floatWapp,
            .floatWapp svg {
                width: 22px;
                height: 22px;
            }
        }

        @media print {
            .floatWapp {
                display: none !important;
            }
        }

        /* =====================================================================
           GARANTÍA GLOBAL DE CONTRASTE EN LISTAS SELECT Y BOOTSTRAP-SELECT
           Evita texto blanco/invisible sobre fondos claros en todo el portal
           ===================================================================== */
        select:not(.goog-te-combo) {
            color: #0f172a !important;
            background-color: #ffffff;
        }
        select:not(.goog-te-combo) option {
            color: #0f172a !important;
            background-color: #ffffff !important;
        }
        .bootstrap-select > button.dropdown-toggle,
        .bootstrap-select > button.dropdown-toggle.btn-default,
        .bootstrap-select > button.dropdown-toggle.btn {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border: 1.5px solid #cbd5e1 !important;
            text-shadow: none !important;
            box-shadow: none !important;
            opacity: 1 !important;
        }
        .bootstrap-select > button.dropdown-toggle .filter-option,
        .bootstrap-select > button.dropdown-toggle .filter-option-inner,
        .bootstrap-select > button.dropdown-toggle .filter-option-inner-inner,
        .bootstrap-select > button.dropdown-toggle .bs-caret,
        .bootstrap-select > button.dropdown-toggle .caret {
            color: #0f172a !important;
            opacity: 1 !important;
        }
        .bootstrap-select > button.dropdown-toggle:hover,
        .bootstrap-select > button.dropdown-toggle:focus,
        .bootstrap-select.open > button.dropdown-toggle {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #1b5e20 !important;
        }
        .bootstrap-select .dropdown-menu {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14) !important;
        }
        .bootstrap-select .dropdown-menu li a,
        .bootstrap-select .dropdown-menu li a span.text {
            color: #0f172a !important;
            font-weight: 600;
        }
        .bootstrap-select .dropdown-menu li.selected a,
        .bootstrap-select .dropdown-menu li.selected a span.text,
        .bootstrap-select .dropdown-menu li.active a,
        .bootstrap-select .dropdown-menu li.active a span.text,
        .bootstrap-select .dropdown-menu li a:hover,
        .bootstrap-select .dropdown-menu li a:hover span.text {
            background-color: #1b5e20 !important;
            color: #ffffff !important;
        }
    </style>
    @include('theme.frontoffice.layouts.includes.header-styles')
    @yield('head')
