<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ config('app.name') }}</title>
    @include('theme.frontoffice.layouts.includes.meta')
    @include('theme.frontoffice.layouts.includes.head')
</head>
<body class="page-sub-page" id="page-top">
<div class="wrapper">
    <div class="navigation">
        <div class="secondary-navigation" style="background-color: #000000;">
            <div class="container-fluid">
                <div class="contact">
                    @include('theme.frontoffice.layouts.includes.contact')
                </div>
                <div class="user-area">
                    @include('theme.frontoffice.layouts.includes.actions')
                    @include('theme.frontoffice.layouts.includes.language-bar')
                </div>
            </div>
        </div>
        <div class="container-fluid">
            @include('theme.frontoffice.layouts.includes.header')
        </div>
    </div>
    <div id="page-content">
        @yield('content')
        @include('theme.frontoffice.layouts.includes.advertising')
        {{--@include('theme.frontoffice.layouts.includes.new-properties')
        @include('theme.frontoffice.layouts.includes.partners')
        @include('theme.frontoffice.layouts.includes.testimonials')
        @include('theme.frontoffice.layouts.includes.builders')--}}
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
</div>
<div id="overlay"></div>
@include('theme.frontoffice.layouts.includes.foot')
</body>
</html>
