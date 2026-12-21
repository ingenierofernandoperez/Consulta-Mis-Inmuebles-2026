@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Inmueble #' . $property->code)

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
    @include('theme.backoffice.pages.property.partials.form-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" style="color:black;">Inmuebles</a></li>
    <li class="breadcrumb-item active">Editar #{{ $property->code }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Nuevo Inmueble</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.show', $property) }}">Ver Detalle</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.catalog', $property) }}" target="_blank">Ficha PDF</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.index') }}">Listar Inmuebles</a></li>
@endsection

@section('content')
<div class="section">
    <div class="prop-page-header">
        <div>
            <h5>
                <i class="material-icons">edit</i>
                Editar Inmueble — Código {{ $property->code }}
                @if($property->trashed())
                    <span style="background:#dc2626;color:#fff;font-size:0.74rem;padding:3px 10px;border-radius:999px;font-weight:700;">EN PAPELERA</span>
                @elseif($property->active === 'No')
                    <span style="background:#f59e0b;color:#fff;font-size:0.74rem;padding:3px 10px;border-radius:999px;font-weight:700;">INACTIVO</span>
                @else
                    <span style="background:rgba(255,255,255,0.22);color:#fff;font-size:0.74rem;padding:3px 10px;border-radius:999px;font-weight:700;">ACTIVO</span>
                @endif
            </h5>
            <p>{{ $property->title }}</p>
        </div>
        <div class="prop-header-actions">
            <a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank" class="prop-header-btn" title="Abrir guía interactiva paso a paso">
                <i class="material-icons">import_contacts</i> Manual Interactivo
            </a>
            <a href="{{ route('backoffice.property.show', $property) }}" class="prop-header-btn">
                <i class="material-icons">visibility</i> Ver Detalle
            </a>
            <a href="{{ route('backoffice.property.catalog', $property) }}" target="_blank" class="prop-header-btn">
                <i class="material-icons">picture_as_pdf</i> Ficha PDF
            </a>
            <a href="{{ route('backoffice.property.index') }}" class="prop-header-btn">
                <i class="material-icons">arrow_back</i> Volver
            </a>
        </div>
    </div>

    @include('theme.backoffice.pages.property.partials.form', ['mode' => 'edit'])
</div>
@endsection

@section('foot')
    @include('theme.backoffice.pages.property.partials.form-scripts')
@endsection
