@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Acta · ' . ($inventory->code ?: ('INV-' . $inventory->id)))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.inventory.index') }}" style="color:black;">Inventarios</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.inventory.show', $inventory->id) }}" style="color:black;">{{ $inventory->code ?: ('INV-' . $inventory->id) }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Diligenciar / Editar Acta · ' . ($inventory->code ?: ('INV-' . $inventory->id)),
        'subtitle' => 'Actualiza entrega inicial o registra la inspección de restitución final comparando automáticamente deterioros y lecturas de medidores.',
        'actions' => [
            ['label' => 'Imprimir / PDF Oficial', 'url' => route('backoffice.inventory.print_item', $inventory->id), 'icon' => 'print', 'primary' => true, 'blank' => true],
            ['label' => 'Ver Expediente', 'url' => route('backoffice.inventory.show', $inventory->id), 'icon' => 'visibility'],
            ['label' => 'Volver', 'url' => route('backoffice.inventory.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <form id="inventoryMainForm" method="POST" action="{{ route('backoffice.inventory.update', $inventory->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('theme.backoffice.pages.inventory.partials.form', ['isEdit' => true])
    </form>
</div>
@endsection
