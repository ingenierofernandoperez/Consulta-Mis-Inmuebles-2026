@extends('theme.backoffice.layouts.admin')

@section('title', 'Emitir Constancia / Paz y Salvo · Jurídica')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.constancias.index') }}" style="color:black;">Constancias y Paz y Salvos</a></li>
    <li class="breadcrumb-item active">Emitir Nueva</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'verified_user',
        'title' => 'Emitir Nueva Constancia / Certificado / Paz y Salvo',
        'subtitle' => 'Selecciona el tipo de documento, define si aplica Propiedad Horizontal (Ley 675/2001), enlaza inmueble/contrato/servicios públicos y genera la redacción jurídica oficial con QR.',
        'actions' => [
            ['label' => 'Volver al listado', 'url' => route('backoffice.juridica.constancias.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.juridica.constancias.store') }}">
        @csrf
        @include('theme.backoffice.pages.juridica.constancias.partials.form', ['submitLabel' => 'Emitir y Guardar Constancia'])
    </form>
</div>
@endsection
