@extends('theme.frontoffice.layouts.template')

@section('title', 'Inmuebles en Arriendo en Ibagué y el Tolima 2026 | ' . config('app.name'))
@section('meta_description', 'Encuentra casas, apartamentos, locales comerciales, oficinas y fincas en arriendo en Ibagué y el Tolima. Inmuebles verificados con respaldo jurídico Ley 820 y póliza de arrendamiento.')
@section('meta_keywords', 'inmuebles en arriendo Ibagué, apartamentos en arriendo Ibagué, casas en arriendo Tolima, locales comerciales en arriendo Ibagué, arriendo seguro Ley 820, póliza arrendamiento Colombia, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-arriendos.jpg')
@section('meta_image_alt', 'Inmuebles en Arriendo en Ibagué y el Tolima — Consulta Mis Inmuebles S.A.S.')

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
