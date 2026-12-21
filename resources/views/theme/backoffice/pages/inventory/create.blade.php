@extends('theme.backoffice.layouts.admin')

@section('title', 'Nueva Acta Dinámica de Inventario')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.inventory.index') }}" style="color:black;">Inventarios</a></li>
    <li class="breadcrumb-item active">Nueva Acta</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'note_add',
        'title' => 'Crear Nueva Acta Dinámica de Inventario',
        'subtitle' => 'Selecciona el inmueble para autocompletar espacios y datos, diligencia el estado de entrega inicial/final y genera el PDF oficial con membrete y firma electrónica.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.inventory.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form id="inventoryMainForm" method="POST" action="{{ route('backoffice.inventory.store') }}" enctype="multipart/form-data">
        @csrf
        @include('theme.backoffice.pages.inventory.partials.form', ['isEdit' => false])
    </form>
</div>
@endsection
