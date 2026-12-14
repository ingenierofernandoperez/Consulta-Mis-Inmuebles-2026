@extends('theme.frontoffice.layouts.template')

@section('title', 'Inmuebles en Venta | ' . config('app.name'))

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.property-listing-styles')
@endsection

@section('content')
    @include('theme.frontoffice.layouts.includes.property-listing-view', [
        'items' => $sale_properties,
        'pageHeading' => 'Inmuebles en Venta',
        'breadcrumbLabel' => 'Ventas',
        'pageSubtitle' => 'Explora casas, apartamentos, fincas, lotes y locales comerciales en venta con acompañamiento legal y comercial.',
        'activeTab' => 'sale',
        'priceMode' => 'sale',
        'defaultStatusId' => 2,
    ])
@endsection

@section('foot')
    @include('theme.frontoffice.layouts.includes.property-listing-scripts')
@endsection
