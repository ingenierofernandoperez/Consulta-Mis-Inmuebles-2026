@extends('theme.backoffice.layouts.admin')

@section('title')

@section('head')
@endsection

@section('content')
<div class="section">
  <div class="container">
        <div class="row">
            <div class="col s12 m12">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title"></span>
                        <h3><i class="material-icons">warning</i> Estado 503 - Sitio Web en Manetenimiento</h3>
                        <h4>Estamos mejorando nuestra plataforma, para prestarle un mejor servicio online. Gracias</h4>
                        <p><a href="{{ url('/') }}">Regresar a la página de inicio</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
@endsection
