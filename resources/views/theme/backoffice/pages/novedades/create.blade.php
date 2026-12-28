@extends('theme.backoffice.layouts.admin')

@section('title', 'Registrar Novedad en Inmueble · Administración')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.novedades.index') }}" style="color:black;">Novedades</a></li>
    <li class="breadcrumb-item active">Registrar Novedad</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_circle',
        'title' => 'Registrar Nueva Novedad de Inmueble',
        'subtitle' => 'Diligencia fecha, hora, inmueble, propietario y adjunta o digitaliza fotos, documentos, evidencias y chats (sin envío automático)',
        'actions' => [
            ['url' => route('backoffice.novedades.index'), 'label' => 'Volver al Listado', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.novedades.partials.subnav')

    <form method="POST" action="{{ route('backoffice.novedades.store') }}" enctype="multipart/form-data">
        @csrf
        @include('theme.backoffice.pages.novedades.partials.form', ['submitLabel' => 'Guardar Novedad y Evidencias (Envío Manual Después)'])
    </form>
</div>
@endsection
