@extends('theme.frontoffice.layouts.template')

@section('title', 'Error 403 - Acceso no autorizado | ' . config('app.name'))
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
                        <h3><i class="material-icons">error</i> Error 403 - Acceso no autorizado</h3>
                        <div class="row">
                            <div class="col s6 m6">
                                <p><a href="{{ url('/') }}">Regresar a la página de inicio</a></p>
                            </div>

                            <div class="col s6 m6">
                                <p><a href="javascript:history.back(1)">Regresar a la página anterior</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
@endsection
