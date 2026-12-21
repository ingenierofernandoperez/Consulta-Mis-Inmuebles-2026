@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Tipo de Servicios')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeservice.index') }}" class="black-text">Tipo de Servicios</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeservice.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeservice.edit', $typeservice) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeservice.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeservice.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="javascript:window.print();">Pdf / Imprimir</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeservice.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <a href="javascript:void(0);" class="avatar">
                        @if ($typeservice->icon != NULL)
                            <img src="{{ url('typeservices/images/'.$typeservice->icon) }}" class="z-depth-2 circle" data-caption="{{ $typeservice->name }}" alt="{{ $typeservice->name }}" title="{{ $typeservice->name }}" height="80" width="80" />
                        @else
                            <img src="{{ url('typeservices/images/image_default.png') }}" class="z-depth-2 circle" data-caption="{{ $typeservice->name }}" alt="{{ $typeservice->name }}" title="{{ $typeservice->name }}" height="80" width="80" />
                        @endif
                    </a>
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $typeservice->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $typeservice->id }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;Descripción:</span>
                        <span class="users-view-id black-text">{{ $typeservice->description }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="{{ route('backoffice.typeservice.edit', $typeservice) }}" class="btn-small green">Editar</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="row">
                <div class="col s12 m3">
                    <table class="striped">
                        <tbody class="black-text">
                            <tr>
                                <td>Registrado:</td>
                                <td>{{ $typeservice->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $typeservice->updated_at }}</td>
                            </tr>
                            <tr>
                                <td>Estado:</td>
                                <td><span class=" users-view-status chip green lighten-5 green-text">Activo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="row">
                <div class="col s12">
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información del Tipo de Servicio</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Tipo de Servicio:</td>
                                <td>{{ $typeservice->name }}</td>
                            </tr>
                            <tr>
                                <td>Prefijo:</td>
                                <td>{{ $typeservice->slug }}</td>
                            </tr>
                            <tr>
                                <td>Descripción:</td>
                                <td>{{ $typeservice->description }}</td>
                            </tr>
                            <tr>
                                <td>Activo:</td>
                                <td>{{ $typeservice->active }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
@endsection
