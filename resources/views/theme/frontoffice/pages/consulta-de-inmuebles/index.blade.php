@extends('theme.frontoffice.layouts.template')

@section('title', 'Consulta de Inmuebles | ' . config('app.name'))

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
