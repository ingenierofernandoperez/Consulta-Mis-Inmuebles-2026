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
<body class="vertical-layout page-header-dark vertical-menu-collapsible vertical-menu-nav-dark preload-transitions 2-columns" data-open="click" data-menu="vertical-menu-nav-dark" data-col="2-columns">
    @include('theme.backoffice.layouts.includes.header')
    @include('theme.backoffice.layouts.includes.default-search-main')
    @include('theme.backoffice.layouts.includes.page-search-title')
    @include('theme.backoffice.layouts.includes.search-not-found')
    @include('theme.backoffice.layouts.includes.sidenav-main')
    <div id="main">
        <div class="row">
            <div class="content-wrapper-before black-grey darken-5"></div>
            <div class="col s12">
                <div class="container">
                    @include('theme.backoffice.layouts.includes.breadcrumbs-inline')
                    @include('theme.backoffice.layouts.includes.role-preview-bar')
                    @yield('content')
                    {{--<div class="section">
                        @include('theme.backoffice.layouts.includes.row-vertical-modern-dashboard')
                        <div class="row">
                            <div class="col s12 l5">
                                @include('theme.backoffice.layouts.includes.card-user-statistics-card')
                            </div>
                            <div class="col s12 l4">
                                @include('theme.backoffice.layouts.includes.card-recent-buyers-card')
                            </div>
                            <div class="col s12 l3">
                                @include('theme.backoffice.layouts.includes.card-animate-fadeRight')
                            </div>
                        </div>
                        <div class="row">
                            <div class="col s12 m6 l4">
                                @include('theme.backoffice.layouts.includes.card-padding-4-animate-fadeLeft')
                                @include('theme.backoffice.layouts.includes.chartjs')
                            </div>
                            <div class="col s12 m6 l8">
                                @include('theme.backoffice.layouts.includes.card-subscriber-list-card')
                            </div>
                        </div>
                    </div>--}}
                    @include('theme.backoffice.layouts.includes.right-sidebar-nav')
                    {{--@include('theme.backoffice.layouts.includes.intro')--}}
                </div>
                <div class="content-overlay"></div>
            </div>
        </div>
    </div>
    @include('theme.backoffice.layouts.includes.footer')
    @include('theme.backoffice.layouts.includes.foot')
</body>
{{--
<script type="text/javascript">
    function storageChange (event) {
      if(localStorage.logeado=="false"){
         window.location.replace("/login"); //si el usuario hizo logout
      }else
         window.location.reload(true); //si el usuario se logueo
      }

    window.addEventListener('storage', storageChange, false);
</script>
--}}
<script type="text/javascript">window.localStorage.setItem('logeado', true);</script>
</html>
