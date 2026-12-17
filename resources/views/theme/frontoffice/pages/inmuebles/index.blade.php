@extends('theme.frontoffice.layouts.template')

@section('title', 'Catálogo de Inmuebles en Arriendo y Venta | ' . config('app.name'))
@section('meta_description', 'Explora todo el catálogo actualizado de inmuebles en arriendo y venta en Ibagué, Tolima y Colombia. Filtra por tipo de propiedad, ciudad, precio y características.')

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
