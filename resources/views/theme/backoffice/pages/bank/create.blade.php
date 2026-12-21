@extends('theme.backoffice.layouts.admin')

@section('title', 'Nueva Entidad Bancaria')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.bank.index') }}" style="color:black;">Bancos</a></li>
    <li class="breadcrumb-item active">Crear</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_business',
        'title' => 'Registrar Entidad Bancaria o Billetera',
        'subtitle' => 'Agrega un banco, billetera digital, fintech o cooperativa para usarla en Agencias, Usuarios y Pasarelas de Pago.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.bank.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <form method="POST" action="{{ route('backoffice.bank.store') }}" enctype="multipart/form-data">
                @csrf
                @include('theme.backoffice.pages.bank.partials.form', ['submitLabel' => 'Crear Entidad'])
            </form>
        </div>
    </div>
</div>
@endsection
