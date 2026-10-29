@extends('layouts.auth')

@section('content')
<div id="page-content">
    <div class="container"><br /><br />
        <header><h1 class="text-green">{{ __('Registrarme') }}</h1></header>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-md-offset-4 col-sm-offset-3">
                <h3 class="green-text">{{ __('Formulario de Registro') }}</h3>
                <form role="form" id="form-create-account" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-group">
                        <label for="name">{{ __('Nombres') }}:</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="last_name">{{ __('Apellidos') }}:</label>
                        <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" required autocomplete="last_name">
                        @error('last_name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="phone">{{ __('Celular') }}:</label>
                        <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autocomplete="phone">
                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="email">{{ __('Email') }}:</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Nueva Contraseña:</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label for="password-confirm">Confirma Contraseña:</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group clearfix">
                        <input type="hidden" id="online" name="online" value="0" />
                        <button type="submit" class="g-recaptcha btn pull-right btn-default" id="account-submit" data-sitekey="6LdVvwYqAAAAALgsFZcPT8Xtl8amyRVc5ucRpLd7" data-callback='onSubmit' data-action='submit'>Registrarme</button>
                    </div>
                </form>
                <hr>
                <div class="center">
                    <figure class="note black-text">Si ya estás registrado puedes hacer clíc aquí en <a href="{{ route('login') }}" class="green-text" style="font-weight: 900 !important;">Ingresar</a><br />Al hacer clic en el botón "Registrar", aceptas nuestros<br /><a href="#" style="font-weight: 900 !important;">Términos y Condiciones</a></figure>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://www.google.com/recaptcha/api.js"></script>
<script>
    function onSubmit(token) {
        document.getElementById("form-create-account").submit();
    }
</script>
@endsection
