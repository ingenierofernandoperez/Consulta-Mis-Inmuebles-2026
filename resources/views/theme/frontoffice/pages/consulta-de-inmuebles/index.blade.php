@extends('theme.frontoffice.layouts.template')

@section('title', 'Consulta Avanzada de Inmuebles | ' . config('app.name'))
@section('meta_description', 'Resultados personalizados de búsqueda de inmuebles en arriendo y venta en Consulta Mis Inmuebles S.A.S. Filtra por ciudad, barrio, categoría, estrato y presupuesto.')
@section('meta_keywords', 'buscar inmuebles Ibagué, consulta inmuebles Tolima, buscador propiedades Colombia, filtrar casas apartamentos arriendo venta')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-consulta.jpg')
@section('meta_image_alt', 'Consulta Avanzada de Inmuebles — Consulta Mis Inmuebles S.A.S.')
@section('meta_robots', 'noindex, follow')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.property-listing-styles')
@endsection

@section('content')
    @include('theme.frontoffice.layouts.includes.property-listing-view', [
        'items' => $searchs,
        'pageHeading' => 'Resultados de Consulta de Inmuebles',
        'breadcrumbLabel' => 'Consulta de Inmuebles',
        'pageSubtitle' => 'Propiedades filtradas según tus criterios de búsqueda. Ajusta los filtros en el panel lateral para refinar tus resultados.',
        'activeTab' => 'search',
        'priceMode' => 'auto',
        'defaultStatusId' => request('status_id', ''),
    ])
@endsection

@section('foot')
    @include('theme.frontoffice.layouts.includes.property-listing-scripts')
@endsection
