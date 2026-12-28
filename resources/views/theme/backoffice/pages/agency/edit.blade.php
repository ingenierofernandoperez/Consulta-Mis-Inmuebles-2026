@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Agencia: ' . ($agency->name ?: '#' . $agency->id))

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.index') }}" style="color:#0f172a;">Agencias</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.show', $agency) }}" style="color:#0f172a;">{{ $agency->name ?: '#' . $agency->id }}</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.show', $agency) }}">Ver Ficha</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.create') }}">Nueva Agencia</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.import') }}">Importar Excel</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.export') }}">Exportar Excel</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.agency.restore') }}">Papelera / Restaurar</a></li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Editar Agencia: ' . ($agency->name ?: '#' . $agency->id),
        'subtitle' => 'Actualiza datos institucionales, gerencia, ubicación, cuenta bancaria, logotipos, RUT y mapa.',
        'actions' => [
            ['label' => 'Ver Ficha', 'url' => route('backoffice.agency.show', $agency), 'icon' => 'visibility', 'primary' => true],
            ['label' => 'Ver Nosotros (Web)', 'url' => route('frontoffice.nosotros.index'), 'icon' => 'public', 'blank' => true],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.agency.index'), 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.agency._form', [
        'formAction' => route('backoffice.agency.update', $agency),
        'isEditMode' => true,
    ])

    <form method="POST" action="{{ route('backoffice.agency.destroy', $agency) }}" id="cmiDeleteAgencyForm" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection

@section('foot')
<script>
function cmiConfirmDeleteAgency() {
    Swal.fire({
        title: '¿Enviar esta agencia a la papelera?',
        text: 'Podrás restaurarla posteriormente desde la papelera de agencias.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b91c1c',
        cancelButtonColor: '#475569',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then(function(result) {
        if (result.isConfirmed || result.value) {
            document.getElementById('cmiDeleteAgencyForm').submit();
        }
    });
}
</script>
@endsection
