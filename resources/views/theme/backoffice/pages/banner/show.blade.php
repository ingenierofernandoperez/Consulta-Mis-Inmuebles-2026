@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Banners')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.banner.index') }}" class="black-text">Banners</a></li>
    <li class="breadcrumb-item active">Detalles del Banner</li>
@endsection

@section('content')
    <div class="section cmi-show-card">
        <div class="card">
            <div class="card-content">
                <h5 class="card-title">Datos del Banner: {{ $banner->name }}</h5>
                <div class="row">
                    <div class="col s12 m8">
                        <table class="striped responsive-table">
                            <tbody>
                                <tr>
                                    <td><strong>Código:</strong></td>
                                    <td>{{ $banner->code }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Título:</strong></td>
                                    <td>{{ $banner->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Subtítulo:</strong></td>
                                    <td>{{ $banner->subtitle }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Ubicación:</strong></td>
                                    <td>{{ $banner->city->city_name ?? '' }} - {{ $banner->state->state_name ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>URL Destino:</strong></td>
                                    <td><a href="{{ $banner->link }}" target="_blank">{{ $banner->link }}</a></td>
                                </tr>
                                <tr>
                                    <td><strong>Descripción:</strong></td>
                                    <td>{{ $banner->description }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col s12 m4 center">
                        @if ($banner->long_banner)
                            <p><strong>Vista Previa (Horizontal):</strong></p>
                            <img src="{{ asset('images/banners/long_banner/' . $banner->long_banner) }}"
                                class="responsive-img z-depth-1" style="max-height: 150px;">
                        @endif
                    </div>
                </div>
                <div class="row" style="margin-top: 20px;">
                    <div class="col s12">
                        <a href="{{ route('backoffice.banner.edit', $banner) }}" class="btn orange border-round">Editar</a>
                        <a href="{{ route('backoffice.banner.index') }}" class="btn grey border-round ml-2">Volver al
                            listado</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
