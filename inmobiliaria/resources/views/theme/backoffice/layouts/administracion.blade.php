<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr" data-skin="default" data-bs-theme="light" data-assets-path="{{ asset('assets/') }}" data-template="horizontal-menu-template-no-customizer">
  <head>
    @include('theme.backoffice.layouts.includes.meta')
    <title>@yield('title')</title>
    @include('theme.backoffice.layouts.includes.link')
    @include('theme.backoffice.layouts.includes.script')
  </head>
  <body>
    <!-- Layout wrapper -->
        <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
            <div class="layout-container">
                @include('theme.backoffice.layouts.includes.navbar')
                <!-- Layout container -->
                    <div class="layout-page">
                        <!-- Content wrapper -->
                            <div class="content-wrapper">
                                @include('theme.backoffice.layouts.includes.menu')
                                @yield('content')
                                @include('theme.backoffice.layouts.includes.footer')
                                <div class="content-backdrop fade"></div>
                            </div>
                        <!--/ Content wrapper -->
                    </div>
                <!--/ Layout container -->
            </div>
        </div>
        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    <!--/ Layout wrapper -->
    @include('theme.backoffice.layouts.includes.foot')
  </body>
</html>