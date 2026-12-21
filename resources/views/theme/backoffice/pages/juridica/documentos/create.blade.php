@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Modelo Jurídico Dinámico')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.documentos.index') }}" style="color:black;">Jurídica · Documentos</a></li>
    <li class="breadcrumb-item active">Nuevo Modelo</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'post_add',
        'title' => 'Crear Nuevo Modelo Jurídico Dinámico',
        'subtitle' => 'Registra un título jurídico adicional o parametriza de inmediato una plantilla con variables inteligentes.',
        'actions' => [
            ['label' => 'Volver a Biblioteca', 'url' => route('backoffice.juridica.documentos.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.juridica.documentos.store') }}">
        @csrf
        @include('theme.backoffice.pages.juridica.documentos.partials.form', ['submitLabel' => 'Guardar Modelo Jurídico'])
    </form>
</div>
@endsection
