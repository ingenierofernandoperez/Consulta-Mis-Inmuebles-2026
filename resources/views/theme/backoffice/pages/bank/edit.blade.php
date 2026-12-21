@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Banco: ' . $bank->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.bank.index') }}" style="color:black;">Bancos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Entidad: ' . $bank->name,
        'subtitle' => 'Actualiza el código ACH/PSE, tipo de entidad, sitio web, logotipo o estado de disponibilidad.',
        'actions' => [
            ['label' => 'Ver Detalle', 'url' => route('backoffice.bank.show', $bank), 'icon' => 'visibility'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.bank.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <form method="POST" action="{{ route('backoffice.bank.update', $bank) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('theme.backoffice.pages.bank.partials.form', ['submitLabel' => 'Guardar Cambios'])
            </form>
        </div>
    </div>
</div>
@endsection
