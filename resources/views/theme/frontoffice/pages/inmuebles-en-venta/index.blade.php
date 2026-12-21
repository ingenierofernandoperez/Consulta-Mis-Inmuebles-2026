@extends('theme.frontoffice.layouts.template')

@section('title', 'Inmuebles en Venta en Ibagué y el Tolima 2026 | ' . config('app.name'))
@section('meta_description', 'Compra casas, apartamentos VIS y No VIS, lotes, fincas y locales comerciales en venta en Ibagué y el Tolima. Estudio de títulos, simulador hipotecario 2026 y avalúos certificados.')
@section('meta_keywords', 'inmuebles en venta Ibagué, casas en venta Ibagué, apartamentos en venta Tolima, lotes y fincas en venta Tolima, vivienda VIS No VIS 2026, comprar propiedad raíz Colombia, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-ventas.jpg')
@section('meta_image_alt', 'Inmuebles en Venta en Ibagué y el Tolima — Consulta Mis Inmuebles S.A.S.')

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
