@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Contratación · ' . $contract->code)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.contrataciones.index') }}" style="color:black;">Jurídica · Contrataciones</a></li>
    <li class="breadcrumb-item active">{{ $contract->code }}</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit_document',
        'title' => 'Editar Contratación · ' . $contract->code,
        'subtitle' => $contract->title,
        'actions' => [
            ['label' => 'Ver Expediente', 'url' => route('backoffice.juridica.contrataciones.show', $contract->id), 'icon' => 'visibility', 'primary' => true],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.juridica.contrataciones.update', $contract->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.juridica.contrataciones.partials.form', ['submitLabel' => 'Actualizar Contratación'])
    </form>
</div>
@endsection
