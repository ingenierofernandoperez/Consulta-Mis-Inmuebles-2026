@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Publicaciones de Inmuebles')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.publication.index') }}" class="black-text">Publicaciones</a></li>
    <li class="breadcrumb-item active">Detalle #{{ $publication->id }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.edit', $publication) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m8">
                <h6 class="media-heading">
                    <span class="users-view-name black-text">Publicación #{{ $publication->id }}</span>
                    <span class="green-text"> · </span>
                    <span class="black-text">{{ optional($publication->type_publication)->name ?? 'Publicación de Portal' }}</span>
                </h6>
                <span class="green-text">Inmueble:</span>
                <span class="black-text">
                    @if($publication->property)
                        [{{ $publication->property->code }}] {{ $publication->property->title }}
                    @else
                        ID #{{ $publication->property_id }}
                    @endif
                </span>
            </div>
            <div class="col s12 m4 right-align">
                <a href="{{ route('backoffice.publication.edit', $publication) }}" class="btn-small green darken-2">Editar</a>
                <a href="{{ route('backoffice.publication.index') }}" class="btn-small grey darken-1">Volver</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <h6 class="mb-2 mt-2 green-text"><i class="material-icons">publish</i> Información de la Publicación</h6>
            <table class="striped responsive-table">
                <tbody class="black-text">
                    <tr><td><strong>ID:</strong></td><td>{{ $publication->id }}</td></tr>
                    <tr><td><strong>Inmueble:</strong></td><td>{{ optional($publication->property)->code ? '[' . $publication->property->code . '] ' . $publication->property->title : ('#' . $publication->property_id) }}</td></tr>
                    <tr><td><strong>Tipo de Publicación:</strong></td><td>{{ optional($publication->type_publication)->name ?? ('#' . $publication->type_publication_id) }}</td></tr>
                    <tr><td><strong>Portales / Web:</strong></td><td>{{ $publication->websites ?: '—' }}</td></tr>
                    <tr><td><strong>Visible en Portal Inmobiliario:</strong></td><td>{{ $publication->on_real_state ? 'Sí' : 'No' }}</td></tr>
                    <tr><td><strong>Compartido en Red de Agentes:</strong></td><td>{{ $publication->agents_share ? 'Sí' : 'No' }}</td></tr>
                    <tr><td><strong>Descripción:</strong></td><td>{!! nl2br(e($publication->description ?: 'Sin observaciones')) !!}</td></tr>
                    <tr><td><strong>Registrado:</strong></td><td>{{ $publication->created_at }}</td></tr>
                    <tr><td><strong>Actualizado:</strong></td><td>{{ $publication->updated_at }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
