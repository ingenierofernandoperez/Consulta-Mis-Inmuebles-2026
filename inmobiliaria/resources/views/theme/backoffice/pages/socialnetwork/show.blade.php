@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Redes Sociales')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.socialnetwork.index') }}" class="black-text">Redes Sociales</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.socialnetwork.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.socialnetwork.edit', $socialnetwork) }}">Editar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.socialnetwork.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.socialnetwork.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card-panel">
        <div class="row">
            <div class="col s12 m7">
                <div class="display-flex media">
                    <div class="media-body">
                        <h6 class="media-heading">
                            <span class="users-view-name black-text">&nbsp;&nbsp;&nbsp;{{ $socialnetwork->name }} </span>
                            <span class="green-text">@</span>
                            <span class="users-view-username black-text">{{ $socialnetwork->username }}</span>
                        </h6>
                        <span class="green-text">&nbsp;&nbsp;&nbsp;URL:</span>
                        <span class="users-view-id black-text">{{ $socialnetwork->url }}</span>
                    </div>
                </div>
            </div>
            <div class="col s12 m5 quick-action-btns display-flex justify-content-end align-items-center pt-2">
                <a href="app-email.html" class="btn-small btn-light-green"><i class="material-icons">mail_outline</i></a>
                <a href="{{ route('backoffice.socialnetwork.edit', $socialnetwork) }}" class="btn-small green">Editar</a>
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
                                <td>{{ $socialnetwork->created_at }}</td>
                            </tr>
                            <tr>
                                <td>Actualizado:</td>
                                <td class="users-view-latest-activity black-text">{{ $socialnetwork->updated_at }}</td>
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
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Información de la Red Social</h6>
                    <table class="striped responsive">
                        <tbody class="black-text">
                            <tr>
                                <td>Red Social:</td>
                                <td>{{ $socialnetwork->name }}</td>
                            </tr>
                            <tr>
                                <td>Usuario:</td>
                                <td>{{ $socialnetwork->username }}</td>
                            </tr>
                            <tr>
                                <td>Dirección Url:</td>
                                <td>{{ $socialnetwork->url }}</td>
                            </tr>
                            <tr>
                                <td>Dirección de {{ $socialnetwork->name }}:</td>
                                <td><a href="{{ $socialnetwork->url.$socialnetwork->username }}" target="_blank">{{ $socialnetwork->url.$socialnetwork->username }}</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<form method="post" action="{{ route('backoffice.socialnetwork.destroy', $socialnetwork) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
@endsection
