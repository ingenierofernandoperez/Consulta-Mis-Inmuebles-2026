@extends('theme.backoffice.layouts.admin')

@section('title', 'Crear Servicio Inmobiliario')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.service.index') }}" style="color:black;">Servicios</a></li>
    <li class="breadcrumb-item active">Crear</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_circle_outline',
        'title' => 'Registrar Nuevo Servicio Inmobiliario',
        'subtitle' => 'Define identidad comercial, fotografía creativa, marco legal colombiano, entregables, requisitos, proceso y preguntas frecuentes.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.service.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.service.store') }}" enctype="multipart/form-data">
        @csrf
        @include('theme.backoffice.pages.service.partials.form', ['submitLabel' => 'Crear Servicio'])
    </form>
</div>
@endsection
