@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: FAQ')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.faq.index') }}" style="color:black;">FAQ</a></li>
    <li class="breadcrumb-item active">Mostrar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.faq.index') }}">Listar</a></li>
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.faq.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.faq.edit', $faq) }}">Editar</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col s12 m12 l12">
        <div id="basic-form" class="card card card-default scrollspy">
            <div class="card-content">
                <div class="card-title">
                    <div class="row">
                        <div class="col s12 m6 l6">
                            <h4 class="card-title">Detalle de FAQ</h4>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col s12 m12 l12">
                        <table class="striped">
                            <tbody>
                                <tr>
                                    <th>Id</th>
                                    <td>{{ $faq->id }}</td>
                                </tr>
                                <tr>
                                    <th>Pregunta</th>
                                    <td>{!! $faq->question !!}</td>
                                </tr>
                                <tr>
                                    <th>Respuesta</th>
                                    <td>{!! $faq->answer !!}</td>
                                </tr>
                                <tr>
                                    <th>Activo</th>
                                    <td>{{ $faq->active }}</td>
                                </tr>
                                <tr>
                                    <th>Creado</th>
                                    <td>{{ $faq->created_at }}</td>
                                </tr>
                                <tr>
                                    <th>Actualizado</th>
                                    <td>{{ $faq->updated_at }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
