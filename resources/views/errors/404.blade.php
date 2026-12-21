@extends('theme.frontoffice.layouts.template')

@section('title', 'Error 404 - Página no encontrada | ' . config('app.name'))
@section('meta_robots', 'noindex, nofollow')
@section('disable_adsense', '1')

@section('head')
@endsection

@section('content')
<div class="section">
  <div class="container">
        <div class="row">
            <div class="col s12 m12">
                <div class="card" style="text-align: center; padding: 50px; margin: 40px 0; border: 1px solid #ddd; border-radius: 8px; background: #fff;">
                    <div class="card-content">
                        <span class="card-title"></span>
                        <h3><i class="material-icons">error</i> Error 404 - Página no encontrada</h3>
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
