@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Curso · ' . $course->title)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cursos.index') }}" style="color:#0f172a;">Cursos y Capacitaciones</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.cursos.show', $course->id) }}" style="color:#0f172a;">{{ $course->code ?: ('#' . $course->id) }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Programa: ' . $course->title,
        'subtitle' => 'Actualiza horarios, temario, inversión, docente, portada y preguntas frecuentes.',
        'actions' => [
            ['label' => 'Ver Ficha e Inscritos', 'url' => route('backoffice.cursos.show', $course->id), 'icon' => 'visibility', 'primary' => true],
            ['label' => 'Ver en Sitio Web', 'url' => route('frontoffice.cursos.show', $course->slug), 'icon' => 'public', 'blank' => true],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.cursos.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.cursos.partials.form', [
        'formAction' => route('backoffice.cursos.update', $course->id),
        'isEditMode' => true,
    ])
</div>
@endsection
