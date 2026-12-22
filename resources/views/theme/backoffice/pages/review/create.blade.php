@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Testimonio / Reseña')

@section('breadcrumbs')
    <li><a href="{{ route('backoffice.administracion.show') }}">Administración</a></li>
    <li><a href="{{ route('backoffice.review.index') }}">Reseñas y Testimonios</a></li>
    <li class="active">Nuevo</li>
@endsection

@section('content')
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'rate_review',
        'title' => 'Registrar Nuevo Testimonio o Reseña',
        'subtitle' => 'Agrega un testimonio manual de un cliente o registra una reseña verificada de Google Reviews.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.review.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 4px 16px rgba(15,23,42,.05);">
        <div class="card-content">
            @include('theme.backoffice.pages.review.partials.form', [
                'action' => route('backoffice.review.store'),
                'method' => 'POST',
                'review' => null,
            ])
        </div>
    </div>
@endsection
