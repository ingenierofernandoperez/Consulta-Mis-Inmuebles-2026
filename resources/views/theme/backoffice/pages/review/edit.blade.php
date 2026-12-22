@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Testimonio · ' . $review->author_name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.review.index') }}" style="color:black;">Reseñas y Testimonios</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Testimonio de ' . $review->author_name,
        'subtitle' => 'Actualiza texto, estrellas, ubicación en el sitio o visibilidad (Activo / Oculto).',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.review.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            @include('theme.backoffice.pages.review.partials.form', [
                'action' => route('backoffice.review.update', $review->id),
                'method' => 'PUT',
                'review' => $review,
            ])
        </div>
    </div>
</div>
@endsection
