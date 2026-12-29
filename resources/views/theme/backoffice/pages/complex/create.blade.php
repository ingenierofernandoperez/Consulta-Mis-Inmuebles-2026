@extends('theme.backoffice.layouts.admin')

@section('title', 'Nueva Copropiedad / Propiedad Horizontal (Ley 675/2001)')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.complex.index') }}" style="color:#0f172a;">Copropiedades P.H.</a></li>
    <li class="breadcrumb-item active">Nueva Copropiedad</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_business',
        'title' => 'Registrar Nueva Copropiedad / Propiedad Horizontal',
        'subtitle' => 'Crea un conjunto residencial, edificio, condominio o centro comercial bajo Ley 675 de 2001 con su NIT, ubicación y administrador actual para vincularlo a inmuebles y constancias.',
        'actions' => [
            ['url' => route('backoffice.complex.index'), 'label' => 'Volver al Directorio P.H.', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.complex.store') }}">
        @csrf
        @include('theme.backoffice.pages.complex.partials.form')
    </form>
</div>
@endsection
