@extends('theme.frontoffice.layouts.template')

@section('title', 'Catálogo de Inmuebles | ' . config('app.name'))

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.property-listing-styles')
@endsection

@section('content')
    @include('theme.frontoffice.layouts.includes.property-listing-view', [
        'items' => $properties,
        'pageHeading' => 'Catálogo General de Inmuebles',
        'breadcrumbLabel' => 'Inmuebles',
        'pageSubtitle' => 'Consulta todo nuestro portafolio activo de propiedades disponibles en arriendo y venta.',
        'activeTab' => 'all',
        'priceMode' => 'auto',
        'defaultStatusId' => '',
    ])
@endsection

@section('foot')
    @include('theme.frontoffice.layouts.includes.property-listing-scripts')
@endsection
