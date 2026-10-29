<link rel="apple-touch-icon" href="{{ asset('assets/backoffice/images/favicon/apple-touch-icon-152x152.png') }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.png') }}">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/vendors.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/custom/custom.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/animate-css/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/themes/vertical-menu-nav-dark-template/materialize.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/themes/vertical-menu-nav-dark-template/style.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/dashboard-modern.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/intro.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/sweetalert2.min.css') }}" />
<style>
    body {
        overflow: auto !important;
        }
</style>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MWC5KBX');
</script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    });
</script>
<!-- End Google Tag Manager -->
@yield('head')
