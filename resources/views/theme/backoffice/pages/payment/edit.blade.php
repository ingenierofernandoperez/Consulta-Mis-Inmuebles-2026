@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Pago ' . ($payment->reference ?: '#' . $payment->id))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.payment.index') }}" style="color:black;">Pagos y Recaudos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Pago ' . ($payment->reference ?: '#' . $payment->id),
        'subtitle' => 'Actualiza estado, pasarela, comprobante o información del pagador.',
        'actions' => [
            ['label' => 'Ver Detalle', 'url' => route('backoffice.payment.show', $payment), 'icon' => 'visibility'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.payment.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <form method="POST" action="{{ route('backoffice.payment.update', $payment) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('theme.backoffice.pages.payment.partials.form', ['submitLabel' => 'Actualizar Pago'])
            </form>
        </div>
    </div>
</div>
@endsection
