@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Servicio: ' . $service->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.service.index') }}" style="color:black;">Servicios</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Servicio: ' . $service->name,
        'subtitle' => 'Personaliza el marco legal vigente, entregables, requisitos, preguntas frecuentes y estilo creativo de la fotografía.',
        'actions' => [
            ['label' => 'Ver Ficha', 'url' => route('backoffice.service.show', $service), 'icon' => 'visibility'],
            ['label' => 'Ver en Web', 'url' => url('detalle-de-servicio/' . $service->slug), 'icon' => 'public', 'blank' => true],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.service.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div style="font-size:12.5px;color:#14532d;">
            <strong><i class="material-icons tiny" style="vertical-align:middle;">gavel</i> Plantilla Legal Colombia 2026:</strong>
            ¿Deseas cargar o restablecer automáticamente las leyes, entregables, requisitos y FAQs actualizadas para <strong>{{ $service->name }}</strong>?
        </div>
        <form method="POST" action="{{ route('backoffice.service.enrich_single', $service->id) }}" style="margin:0;" onsubmit="return confirm('¿Sobreescribir los textos actuales de este servicio con la plantilla legal Colombia 2026?');">
            @csrf
            <button type="submit" class="btn-small green darken-3 white-text" style="border-radius:8px;text-transform:none;font-weight:700;">
                <i class="material-icons left" style="margin-right:5px;">auto_fix_high</i>Cargar Plantilla Legal 2026
            </button>
        </form>
    </div>

    <form method="POST" action="{{ route('backoffice.service.update', $service) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.service.partials.form', ['submitLabel' => 'Guardar Cambios'])
    </form>
</div>
@endsection
