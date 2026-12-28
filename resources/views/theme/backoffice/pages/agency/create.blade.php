@extends('theme.backoffice.layouts.admin')

@section('title', 'Registrar Nueva Agencia')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.index') }}" style="color:#0f172a;">Agencias</a></li>
    <li class="breadcrumb-item active">Registrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.index') }}">Listar Agencias</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.import') }}">Importar Excel</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.export') }}">Exportar Excel</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.restore') }}">Papelera / Restaurar</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_business',
        'title' => 'Registrar Nueva Agencia Inmobiliaria',
        'subtitle' => 'Completa los datos tributarios, contacto, ubicación geográfica, cuenta bancaria, logotipos y RUT.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.agency.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.agency._form', [
        'formAction' => route('backoffice.agency.store'),
        'isEditMode' => false,
    ])
</div>
@endsection
