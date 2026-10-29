@extends('theme.frontoffice.layouts.public')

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
                        <h3><i class="material-icons">error</i> Error 404 - Página no encontrada FrontOffice</h3>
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
