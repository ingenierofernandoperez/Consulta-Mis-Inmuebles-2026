@extends('theme.backoffice.layouts.admin')

@section('title', 'Registrar Pago / Recaudo')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.payment.index') }}" style="color:black;">Pagos y Recaudos</a></li>
    <li class="breadcrumb-item active">Registrar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'credit_card',
        'title' => 'Registrar Nuevo Pago / Recaudo',
        'subtitle' => 'Asocia pagador, inmueble, pasarela colombiana, soporte y estado del pago.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.payment.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <form method="POST" action="{{ route('backoffice.payment.store') }}" enctype="multipart/form-data">
                @csrf
                @include('theme.backoffice.pages.payment.partials.form', ['submitLabel' => 'Registrar Pago'])
            </form>
        </div>
    </div>
</div>
@endsection
