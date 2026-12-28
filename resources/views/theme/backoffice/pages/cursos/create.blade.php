@extends('theme.backoffice.layouts.admin')

@section('title', 'Nuevo Curso o Capacitación')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cursos.index') }}" style="color:#0f172a;">Cursos y Capacitaciones</a></li>
    <li class="breadcrumb-item active">Nuevo Programa</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_circle_outline',
        'title' => 'Crear Nuevo Curso o Capacitación',
        'subtitle' => 'Configura el temario, modalidad, docente, inversión, cupos y certificación con QR verificable.',
        'actions' => [
            ['label' => 'Volver al Catálogo', 'url' => route('backoffice.cursos.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.cursos.partials.form', [
        'formAction' => route('backoffice.cursos.store'),
        'isEditMode' => false,
    ])
</div>
@endsection
