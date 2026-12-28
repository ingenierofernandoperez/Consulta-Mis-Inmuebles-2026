@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Novedad · ' . $novelty->code)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.novedades.index') }}" style="color:black;">Novedades</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.novedades.show', $novelty->id) }}" style="color:black;">{{ $novelty->code }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Novedad · ' . $novelty->code,
        'subtitle' => $novelty->title,
        'actions' => [
            ['url' => route('backoffice.novedades.show', $novelty->id), 'label' => 'Ver Ficha y Envíos', 'icon' => 'visibility', 'primary' => true],
            ['url' => route('backoffice.novedades.index'), 'label' => 'Listado', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.novedades.partials.subnav')

    <form method="POST" action="{{ route('backoffice.novedades.update', $novelty->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.novedades.partials.form', ['submitLabel' => 'Guardar Cambios y Evidencias Adicionales'])
    </form>
</div>
@endsection
