@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Categorías de Enseres / Productos')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeproduct.index') }}" class="black-text">Categorías de Enseres</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.edit', $typeproduct) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m8">
                <div class="display-flex media">
                    @if(!empty($typeproduct->icon) && file_exists(public_path('typeproducts/images/' . $typeproduct->icon)))
                        <img src="{{ asset('typeproducts/images/' . $typeproduct->icon) }}" class="z-depth-2 circle" height="70" width="70" style="object-fit:cover;margin-right:16px;" alt="{{ $typeproduct->name }}" />
                    @endif
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">{{ $typeproduct->name }}</span>
                            <span class="green-text"> · #{{ $typeproduct->id }}</span>
                        </h6>
                        <span class="green-text">Prefijo:</span>
                        <span class="black-text">{{ $typeproduct->slug }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m4 right-align">
                <a href="{{ route('backoffice.typeproduct.edit', $typeproduct) }}" class="btn-small green darken-2">Editar</a>
                <a href="{{ route('backoffice.typeproduct.index') }}" class="btn-small grey darken-1">Volver</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <h6 class="mb-2 mt-2 green-text"><i class="material-icons">shopping_basket</i> Información de la Categoría de Enseres</h6>
            <table class="striped responsive-table">
                <tbody class="black-text">
                    <tr><td><strong>ID:</strong></td><td>{{ $typeproduct->id }}</td></tr>
                    <tr><td><strong>Nombre:</strong></td><td>{{ $typeproduct->name }}</td></tr>
                    <tr><td><strong>Prefijo (Slug):</strong></td><td>{{ $typeproduct->slug }}</td></tr>
                    <tr><td><strong>Descripción:</strong></td><td>{!! nl2br(e($typeproduct->description ?: 'Sin descripción')) !!}</td></tr>
                    <tr><td><strong>Activo:</strong></td><td><span class="chip green lighten-5 green-text">{{ $typeproduct->active ?? 'Si' }}</span></td></tr>
                    <tr><td><strong>Registrado:</strong></td><td>{{ $typeproduct->created_at }}</td></tr>
                    <tr><td><strong>Actualizado:</strong></td><td>{{ $typeproduct->updated_at }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
