@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Pasarelas de Pago')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.paymentgateway.index') }}" style="color:black;">Pasarelas de Pago</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'settings',
        'title' => 'Editar Pasarela de Pago',
        'subtitle' => 'Actualiza el entorno (pruebas/producción), credenciales y estado activo.',
        'actions' => [
            ['label' => 'Volver al Listado', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
    <div class="row">
        <div class="col s12 m12 l12">
            <div id="basic-form" class="card card card-default scrollspy">
                <div class="card-content">
                    <h4 class="card-title">Editar Pasarela de Pago</h4>
                    <form action="{{ route('backoffice.paymentgateway.update', $paymentgateway) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="input-field col s12 m6">
                                <input type="text" id="name" name="name" value="{{ $paymentgateway->name }}" required>
                                <label for="name">Nombre</label>
                            </div>
                            <div class="input-field col s12 m6">
                                <input type="text" id="type" name="type" value="{{ $paymentgateway->type }}">
                                <label for="type">Tipo</label>
                            </div>
                            <div class="input-field col s12 m6">
                                <input type="text" id="public_key" name="public_key" value="{{ $paymentgateway->public_key }}">
                                <label for="public_key">Llave Pública</label>
                            </div>
                            <div class="input-field col s12 m6">
                                <input type="text" id="private_key" name="private_key" value="{{ $paymentgateway->private_key }}">
                                <label for="private_key">Llave Privada</label>
                            </div>
                            <div class="input-field col s12 m12">
                                <input type="text" id="extra_key" name="extra_key" value="{{ $paymentgateway->extra_key }}">
                                <label for="extra_key">Llave Extra (Ej: P_KEY)</label>
                            </div>
                            <div class="input-field col s12 m6">
                                <select name="test_mode" required>
                                    <option value="Si" @if($paymentgateway->test_mode == 'Si') selected @endif>Si</option>
                                    <option value="No" @if($paymentgateway->test_mode == 'No') selected @endif>No</option>
                                </select>
                                <label>Modo Pruebas (Test)</label>
                            </div>
                            <div class="input-field col s12 m6">
                                <select name="active" required>
                                    <option value="Si" @if($paymentgateway->active == 'Si') selected @endif>Si</option>
                                    <option value="No" @if($paymentgateway->active == 'No') selected @endif>No</option>
                                </select>
                                <label>Activo</label>
                            </div>
                            <div class="input-field col s12 m12">
                                <textarea id="description" name="description" class="materialize-textarea">{{ $paymentgateway->description }}</textarea>
                                <label for="description">Descripción</label>
                            </div>
                            <div class="input-field col s12">
                                <button class="btn waves-effect waves-light right" type="submit">Actualizar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
@endsection

@section('foot')
@endsection
