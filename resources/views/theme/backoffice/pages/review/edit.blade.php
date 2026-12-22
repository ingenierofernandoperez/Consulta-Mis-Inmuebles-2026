@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Testimonio · ' . $review->author_name)

@section('breadcrumbs')
    <li><a href="{{ route('backoffice.administracion.show') }}">Administración</a></li>
    <li><a href="{{ route('backoffice.review.index') }}">Reseñas y Testimonios</a></li>
    <li class="active">Editar</li>
@endsection

@section('content')
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Testimonio de ' . $review->author_name,
        'subtitle' => 'Actualiza texto, estrellas, ubicación en el sitio o visibilidad (Activo / Oculto).',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.review.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 4px 16px rgba(15,23,42,.05);">
        <div class="card-content">
            @include('theme.backoffice.pages.review.partials.form', [
                'action' => route('backoffice.review.update', $review->id),
                'method' => 'PUT',
                'review' => $review,
            ])
        </div>
    </div>
@endsection
