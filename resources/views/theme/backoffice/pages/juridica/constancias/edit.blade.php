@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Constancia · ' . $certificate->code)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.juridica.constancias.index') }}" style="color:black;">Constancias y Paz y Salvos</a></li>
    <li class="breadcrumb-item active">Editar {{ $certificate->code }}</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Constancia · ' . $certificate->code,
        'subtitle' => $certificate->title . ' · Código QR: ' . $certificate->verification_code,
        'actions' => [
            ['label' => 'Ver Expediente', 'url' => route('backoffice.juridica.constancias.show', $certificate->id), 'icon' => 'visibility'],
            ['label' => 'Imprimir PDF', 'url' => route('backoffice.juridica.constancias.print', $certificate->id), 'icon' => 'print', 'blank' => true],
            ['label' => 'Volver', 'url' => route('backoffice.juridica.constancias.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.juridica.constancias.update', $certificate->id) }}">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.juridica.constancias.partials.form', ['submitLabel' => 'Guardar Cambios y Actualizar Huella'])
    </form>
</div>
@endsection
