@extends('theme.frontoffice.layouts.template')

@section('title', 'Inmuebles en Arriendo | ' . config('app.name'))

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.property-listing-styles')
@endsection

@section('content')
    @include('theme.frontoffice.layouts.includes.property-listing-view', [
        'items' => $renta_properties,
        'pageHeading' => 'Inmuebles en Arriendo',
        'breadcrumbLabel' => 'Arriendos',
        'pageSubtitle' => 'Encuentra casas, apartamentos, locales comerciales y oficinas verificadas disponibles para arriendo inmediato.',
        'activeTab' => 'rental',
        'priceMode' => 'rental',
        'defaultStatusId' => 1,
    ])
@endsection

@section('foot')
    @include('theme.frontoffice.layouts.includes.property-listing-scripts')
@endsection
