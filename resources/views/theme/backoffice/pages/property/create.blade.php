@extends('theme.backoffice.layouts.admin')

@section('title', 'Ingresar Inmueble')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
    @include('theme.backoffice.pages.property.partials.form-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" style="color:black;">Inmuebles</a></li>
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.index') }}">Listar Inmuebles</a></li>
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.import') }}">Importar Excel</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.export') }}">Exportar Excel</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.generate') }}">Catálogo PDF</a></li>
@endsection

@section('content')
<div class="section">
    <div class="prop-page-header">
        <div>
            <h5><i class="material-icons">add_circle_outline</i> Registrar Nuevo Inmueble</h5>
            <p>Diligencia las secciones en orden o salta directamente a cualquier bloque desde la barra superior.</p>
        </div>
        <div class="prop-header-actions">
            <a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank" class="prop-header-btn" title="Abrir guía interactiva paso a paso">
                <i class="material-icons">import_contacts</i> Manual Interactivo
            </a>
            <a href="{{ route('backoffice.property.index') }}" class="prop-header-btn">
                <i class="material-icons">list</i> Listado de Inmuebles
            </a>
        </div>
    </div>

    @include('theme.backoffice.pages.property.partials.form', ['mode' => 'create'])
</div>
@endsection

@section('foot')
    @include('theme.backoffice.pages.property.partials.form-scripts')
@endsection
