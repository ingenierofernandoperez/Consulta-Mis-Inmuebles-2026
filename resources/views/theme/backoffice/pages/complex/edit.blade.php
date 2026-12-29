@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Copropiedad: ' . $complex->complex_name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.complex.index') }}" style="color:#0f172a;">Copropiedades P.H.</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.complex.show', $complex->id) }}" style="color:#0f172a;">{{ \Illuminate\Support\Str::limit($complex->complex_name, 30) }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Copropiedad: ' . $complex->complex_name,
        'subtitle' => 'Actualiza el NIT, el administrador vigente, órganos de gobierno (Consejo / Revisor Fiscal), cuenta bancaria de cuotas y normas de convivencia.',
        'actions' => [
            ['url' => route('backoffice.complex.show', $complex->id), 'label' => 'Ver Expediente P.H.', 'icon' => 'visibility'],
            ['url' => route('backoffice.complex.index'), 'label' => 'Directorio P.H.', 'icon' => 'arrow_back'],
        ],
    ])

    <form method="POST" action="{{ route('backoffice.complex.update', $complex->id) }}">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.complex.partials.form')
    </form>
</div>
@endsection
