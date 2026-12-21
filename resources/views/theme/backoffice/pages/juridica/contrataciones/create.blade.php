@extends('theme.backoffice.layouts.admin')

@section('title', 'Nueva Contratación Jurídica')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.contrataciones.index') }}" style="color:black;">Jurídica · Contrataciones</a></li>
    <li class="breadcrumb-item active">Nueva Contratación</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'gavel',
        'title' => 'Asistente de Nueva Contratación Jurídica',
        'subtitle' => 'Selecciona el pilar (Venta, Arriendo, Corretaje o Avalúo R.A.A.), vincula inmueble y partes desde la BD y compila el documento legal al instante.',
        'actions' => [
            ['label' => 'Volver a Contrataciones', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'arrow_back'],
            ['label' => 'Biblioteca de Modelos', 'url' => route('backoffice.juridica.documentos.index'), 'icon' => 'import_contacts'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.juridica.contrataciones.store') }}" enctype="multipart/form-data">
        @csrf
        @include('theme.backoffice.pages.juridica.contrataciones.partials.form', ['submitLabel' => 'Guardar y Radicar Contratación'])
    </form>
</div>
@endsection
