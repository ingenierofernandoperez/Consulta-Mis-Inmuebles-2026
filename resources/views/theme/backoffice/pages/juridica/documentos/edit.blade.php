@extends('theme.backoffice.layouts.admin')

@section('title', 'Parametrizar Modelo · ' . ($template->code ?: ''))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.documentos.index') }}" style="color:black;">Jurídica · Documentos</a></li>
    <li class="breadcrumb-item active">{{ $template->code }}</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'tune',
        'title' => 'Dinamizar Modelo · ' . $template->code,
        'subtitle' => $template->title . ($template->source_page ? (' · Referencia Índice Pág. ' . $template->source_page) : ''),
        'actions' => [
            ['label' => 'Ver Ficha y Simulador', 'url' => route('backoffice.juridica.documentos.show', $template->id), 'icon' => 'visibility', 'primary' => true],
            ['label' => 'Volver a Biblioteca', 'url' => route('backoffice.juridica.documentos.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.juridica.documentos.update', $template->id) }}">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.juridica.documentos.partials.form', ['submitLabel' => 'Guardar Cambios y Parametrización'])
    </form>
</div>
@endsection
