@php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=31536000");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
@endphp
<!DOCTYPE html>
<html class="loading" lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-textdirection="ltr">
<head>
    <title>@yield('title')</title>
    @include('theme.backoffice.layouts.includes.meta')
    @include('theme.backoffice.layouts.includes.head')
</head>
<body class="vertical-layout page-header-light vertical-menu-collapsible vertical-menu-nav-dark preload-transitions 2-columns" data-open="click" data-menu="vertical-menu-nav-dark" data-col="2-columns">
    @include('theme.backoffice.layouts.includes.header')
    @include('theme.backoffice.layouts.includes.default-search-main')
    @include('theme.backoffice.layouts.includes.page-search-title')
    @include('theme.backoffice.layouts.includes.search-not-found')
    @include('theme.backoffice.layouts.includes.sidenav-main')
    <div id="main">
        <div class="row">
            <div class="content-wrapper-before blue-grey lighten-5"></div>
            <div class="col s12">
                <div class="container">
                    @include('theme.backoffice.layouts.includes.role-preview-bar')
                    @yield('content')
                    @include('theme.backoffice.layouts.includes.right-sidebar-nav')
                </div>
                <div class="content-overlay"></div>
            </div>
        </div>
    </div>
    @include('theme.backoffice.layouts.includes.footer')
    @include('theme.backoffice.layouts.includes.foot')
</body>
</html>
