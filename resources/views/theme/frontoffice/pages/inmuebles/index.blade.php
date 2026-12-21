@extends('theme.frontoffice.layouts.template')

@section('title', 'Catálogo de Inmuebles en Arriendo y Venta en Ibagué y Tolima | ' . config('app.name'))
@section('meta_description', 'Explora el catálogo actualizado 2026 de inmuebles en arriendo y venta en Ibagué, Tolima y Colombia. Casas, apartamentos, locales, lotes y fincas verificadas con respaldo jurídico.')
@section('meta_keywords', 'catálogo inmuebles Ibagué, propiedades en venta y arriendo Tolima, casas Ibagué, apartamentos Ibagué, lotes y fincas Tolima, inmobiliaria verificada Colombia, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-inmuebles.jpg')
@section('meta_image_alt', 'Catálogo General de Inmuebles en Arriendo y Venta — Consulta Mis Inmuebles S.A.S.')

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
