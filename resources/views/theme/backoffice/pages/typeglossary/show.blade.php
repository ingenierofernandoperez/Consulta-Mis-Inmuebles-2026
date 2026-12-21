@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Tipos de Glosario')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeglossary.index') }}" class="black-text">Tipos de Glosario</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.edit', $typeglossary) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m8">
                <h6 class="media-heading">
                    <span class="users-view-name black-text">{{ $typeglossary->name }}</span>
                    <span class="green-text"> · #{{ $typeglossary->id }}</span>
                </h6>
                <span class="green-text">Prefijo:</span>
                <span class="black-text">{{ $typeglossary->slug }}</span>
            </div>
            <div class="col s12 m4 right-align">
                <a href="{{ route('backoffice.typeglossary.edit', $typeglossary) }}" class="btn-small green darken-2">Editar</a>
                <a href="{{ route('backoffice.typeglossary.index') }}" class="btn-small grey darken-1">Volver</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <h6 class="mb-2 mt-2 green-text"><i class="material-icons">import_contacts</i> Información del Tipo de Glosario</h6>
            <table class="striped responsive-table">
                <tbody class="black-text">
                    <tr><td><strong>ID:</strong></td><td>{{ $typeglossary->id }}</td></tr>
                    <tr><td><strong>Nombre:</strong></td><td>{{ $typeglossary->name }}</td></tr>
                    <tr><td><strong>Prefijo (Slug):</strong></td><td>{{ $typeglossary->slug }}</td></tr>
                    <tr><td><strong>Activo:</strong></td><td><span class="chip green lighten-5 green-text">{{ $typeglossary->active ?? 'Si' }}</span></td></tr>
                    <tr><td><strong>Registrado:</strong></td><td>{{ $typeglossary->created_at }}</td></tr>
                    <tr><td><strong>Actualizado:</strong></td><td>{{ $typeglossary->updated_at }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
