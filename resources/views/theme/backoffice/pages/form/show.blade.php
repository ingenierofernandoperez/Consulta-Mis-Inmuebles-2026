@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Formularios Web')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.form.index') }}" class="black-text">Formularios Web</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.edit', $form) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m8">
                <h6 class="media-heading">
                    <span class="users-view-name black-text">{{ $form->name }}</span>
                    <span class="green-text"> · #{{ $form->id }}</span>
                </h6>
                <span class="green-text">Código / Símbolo:</span>
                <span class="black-text">{{ $form->symbol ?: '—' }}</span>
            </div>
            <div class="col s12 m4 right-align">
                <a href="{{ route('backoffice.form.edit', $form) }}" class="btn-small green darken-2">Editar</a>
                <a href="{{ route('backoffice.form.index') }}" class="btn-small grey darken-1">Volver</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <h6 class="mb-2 mt-2 green-text"><i class="material-icons">storage</i> Información del Formulario Web</h6>
            <table class="striped responsive-table">
                <tbody class="black-text">
                    <tr><td><strong>ID:</strong></td><td>{{ $form->id }}</td></tr>
                    <tr><td><strong>Nombre:</strong></td><td>{{ $form->name }}</td></tr>
                    <tr><td><strong>Símbolo / Código:</strong></td><td>{{ $form->symbol ?: '—' }}</td></tr>
                    <tr><td><strong>Activo:</strong></td><td><span class="chip green lighten-5 green-text">{{ $form->active ?? 'Si' }}</span></td></tr>
                    <tr><td><strong>Registrado:</strong></td><td>{{ $form->created_at }}</td></tr>
                    <tr><td><strong>Actualizado:</strong></td><td>{{ $form->updated_at }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
