@php
    if (!headers_sent()) {
        header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
    }

    if (!isset($cmi) || !$cmi) {
        try {
            $cmi = \App\Models\Agency::with(['city', 'state', 'country'])
                ->where('active', 'Si')
                ->orWhere('id', 1)
                ->first();
        } catch (\Throwable $e) {
            $cmi = null;
        }
    }

    if (!isset($authStats)) {
        try {
            $authStats = [
                'properties' => \App\Models\Property::where('active', 'Si')->count(),
                'services' => \App\Models\Service::where('active', 'Si')->count(),
            ];
        } catch (\Throwable $e) {
            $authStats = ['properties' => 0, 'services' => 0];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>@yield('title', config('app.name', 'Consulta Mis Inmuebles S.A.S.') . ' | Acceso y Comunidad')</title>
    <meta name="description" content="@yield('meta_description', 'Ingresa, regístrate o suscríbete en Consulta Mis Inmuebles S.A.S. Descubre inmuebles en arriendo y venta, avalúos certificados y asesoría inmobiliaria en Ibagué, el Tolima y Colombia.')">
    @include('theme.frontoffice.layouts.includes.meta')
    @include('theme.frontoffice.layouts.includes.head')
    @include('auth.partials.auth-styles')
    @yield('auth_head')
</head>
<body class="page-sub-page navigation-fixed-top cmi-auth-body" id="page-top" data-spy="scroll" data-target=".navigation" data-offset="90">
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v15.0&appId=131647651863800&autoLogAppEvents=1"></script>
    <div class="wrapper">
        <div class="navigation">
            <div class="secondary-navigation" style="background-color: #000000;">
                <div class="container">
                    <div class="contact">
                        @include('theme.frontoffice.layouts.includes.contact')
                    </div>
                    <div class="user-area" style="background-color: #000000;">
                        @include('theme.frontoffice.layouts.includes.actions')
                        @include('theme.frontoffice.layouts.includes.language-bar')
                    </div>
                </div>
            </div>
            <div class="container">
                @include('theme.frontoffice.layouts.includes.header')
            </div>
        </div>

        <main id="page-content" class="cmi-auth-stage">
            @yield('content')
        </main>

        @include('theme.frontoffice.layouts.includes.page-footer')
    </div>
    <div id="overlay"></div>
    @include('theme.frontoffice.layouts.includes.foot')
    <script>
        (function () {
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.cmi-auth-pw-toggle');
                if (!btn) return;
                var targetId = btn.getAttribute('data-target');
                var input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;
                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                var icon = btn.querySelector('i');
                if (icon) {
                    icon.className = isPassword ? 'fa fa-eye-slash' : 'fa fa-eye';
                }
                btn.setAttribute('aria-label', isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
            });
        })();
    </script>
    @yield('auth_scripts')
</body>
</html>
