@extends('theme.backoffice.layouts.admin')

@section('title', 'Nueva Pasarela de Pago')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.paymentgateway.index') }}" style="color:black;">Pasarelas de Pago</a></li>
    <li class="breadcrumb-item active">Crear</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'credit_card',
        'title' => 'Configurar Nueva Pasarela de Pago',
        'subtitle' => 'Selecciona el proveedor colombiano e ingresa las llaves o datos de recaudo.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <form action="{{ route('backoffice.paymentgateway.store') }}" method="POST">
                @csrf
                @include('theme.backoffice.pages.paymentgateway.partials.form', ['submitLabel' => 'Crear Pasarela'])
            </form>
        </div>
    </div>
</div>
@endsection
