@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Suscripciones')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.subscription.index') }}" style="color:black;">Suscripciones</a></li>
    <li class="breadcrumb-item active">Ver</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.subscription.index') }}">Listar</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col s12 m12 l12">
        <div id="basic-form" class="card card card-default scrollspy">
            <div class="card-content">
                <div class="card-title">
                    <div class="row">
                        <div class="col s12 m6 l6">
                            <h4 class="card-title">Detalle de Suscripción</h4>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col s12 m12 l12">
                        <table class="striped">
                            <tbody>
                                <tr>
                                    <th>ID</th>
                                    <td>{{ $subscription->id }}</td>
                                </tr>
                                <tr>
                                    <th>Nombre</th>
                                    <td>{{ $subscription->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $subscription->email }}</td>
                                </tr>
                                <tr>
                                    <th>Activo</th>
                                    <td>{{ $subscription->active }}</td>
                                </tr>
                                <tr>
                                    <th>Fecha de Creación</th>
                                    <td>{{ $subscription->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Fecha de Actualización</th>
                                    <td>{{ $subscription->updated_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row mt-4" style="margin-top: 20px;">
                    <div class="col s12">
                        <a href="{{ route('backoffice.subscription.edit', $subscription->id) }}" class="btn waves-effect waves-light orange">Editar
                            <i class="material-icons right">edit</i>
                        </a>
                        <a href="{{ route('backoffice.subscription.index') }}" class="btn waves-effect waves-light grey">Volver
                            <i class="material-icons right">arrow_back</i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
