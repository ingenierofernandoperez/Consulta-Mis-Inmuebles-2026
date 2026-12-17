@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Pasarelas de Pago')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.paymentgateway.index') }}" style="color:black;">Pasarelas de Pago</a></li>
    <li class="breadcrumb-item active">Ver</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.paymentgateway.edit', $paymentgateway) }}">Editar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'visibility',
        'title' => 'Detalle de Pasarela de Pago',
        'subtitle' => 'Revisa la configuración activa de la pasarela seleccionada.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
    <div class="row">
        <div class="col s12 m12 l12">
            <div id="basic-form" class="card card card-default scrollspy">
                <div class="card-content">
                    <h4 class="card-title">Detalles de Pasarela de Pago</h4>
                    <div class="row">
                        <div class="col s12 m6">
                            <p><strong>Nombre:</strong> {{ $paymentgateway->name }}</p>
                        </div>
                        <div class="col s12 m6">
                            <p><strong>Tipo:</strong> {{ $paymentgateway->type }}</p>
                        </div>
                        <div class="col s12 m6">
                            <p><strong>Llave Pública:</strong> {{ $paymentgateway->public_key }}</p>
                        </div>
                        <div class="col s12 m6">
                            <p><strong>Llave Privada:</strong> {{ $paymentgateway->private_key }}</p>
                        </div>
                        <div class="col s12 m6">
                            <p><strong>Llave Extra:</strong> {{ $paymentgateway->extra_key }}</p>
                        </div>
                        <div class="col s12 m6">
                            <p><strong>Modo Pruebas:</strong> {{ $paymentgateway->test_mode }}</p>
                        </div>
                        <div class="col s12 m6">
                            <p><strong>Activo:</strong> {{ $paymentgateway->active }}</p>
                        </div>
                        <div class="col s12 m12">
                            <p><strong>Descripción:</strong> {{ $paymentgateway->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
@endsection

@section('foot')
@endsection
