@extends('layouts.auth')

@section('content')
<div id="page-content">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6 col-md-offset-4 col-sm-offset-3">
                <p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>
                <h3 class="green-text">{{ __('Verifica tu dirección de correo electrónico') }}</h3>
                @if (session('resent'))
                    <div class="alert alert-success" role="alert">
                        {{ __('Te hemos enviado un nuevo enlace de verificación a tu dirección de correo electrónico.') }}
                    </div>
                @endif
                <hr>
                {{ __('Antes de continuar, verifica tu correo electrónico para obtener un enlace de verificación.') }}
                    {{ __('Si no recibiste el correo electrónico') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn pull-right btn-default">{{ __('Has clic aquí para solicitar otro') }}</button>.
                    </form>
            </div>
        </div>
    </div>
</div>
@endsection
