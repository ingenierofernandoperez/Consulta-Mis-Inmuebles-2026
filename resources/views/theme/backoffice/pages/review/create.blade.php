@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Testimonio / Reseña')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.review.index') }}" style="color:black;">Reseñas y Testimonios</a></li>
    <li class="breadcrumb-item active">Nuevo</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'rate_review',
        'title' => 'Registrar Nuevo Testimonio o Reseña',
        'subtitle' => 'Agrega un testimonio manual de un cliente o registra una reseña verificada de Google Reviews.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.review.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            @include('theme.backoffice.pages.review.partials.form', [
                'action' => route('backoffice.review.store'),
                'method' => 'POST',
                'review' => null,
            ])
        </div>
    </div>
</div>
@endsection
