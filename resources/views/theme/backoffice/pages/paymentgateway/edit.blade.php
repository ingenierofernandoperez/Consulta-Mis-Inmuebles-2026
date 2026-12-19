@extends('theme.backoffice.layouts.admin')

@section('title', 'Configurar Pasarela: ' . $paymentgateway->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.paymentgateway.index') }}" style="color:black;">Pasarelas de Pago</a></li>
    <li class="breadcrumb-item active">Configurar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'settings',
        'title' => 'Configurar: ' . $paymentgateway->name,
        'subtitle' => 'Actualiza llaves de API, entorno (Pruebas / Producción), datos de cuenta y visibilidad en /pagos.',
        'actions' => [
            ['label' => 'Ver Detalle', 'url' => route('backoffice.paymentgateway.show', $paymentgateway), 'icon' => 'visibility'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <form action="{{ route('backoffice.paymentgateway.update', $paymentgateway) }}" method="POST">
                @csrf
                @method('PUT')
                @include('theme.backoffice.pages.paymentgateway.partials.form', ['submitLabel' => 'Guardar Cambios'])
            </form>
        </div>
    </div>
</div>
@endsection
