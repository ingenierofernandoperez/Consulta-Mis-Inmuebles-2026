@extends('layouts.auth')

@section('content')
<div id="page-content">
    <div class="container"><br /><br />
        <header><h1 class="text-green">{{ __('Ingresar') }}</h1></header>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-md-offset-4 col-sm-offset-3">
                <h3 class="green-text">{{ __('Formulario de Inicio de Sesión') }}</h3>
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif
                <form role="form" id="form-create-account" class="login-form" method="POST" action="{{ route('login') }}">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="email">{{ __('Email') }} <em style="color: red;">*</em></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    </div>
                    <div class="form-group">
                        <label for="password">{{ __('Contraseña') }} <em style="color: red;">*</em></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
                    </div>
                    <div class="checkbox pull-left">
                        <label>
                            <input class="remember" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} />
                            <span>{{ __('Recordarme') }}</span>
                        </label>
                    </div>
                    <div class="form-group clearfix">
                        <button type="submit" class="g-recaptcha btn pull-right btn-default" id="account-submit" data-sitekey="6LdVvwYqAAAAALgsFZcPT8Xtl8amyRVc5ucRpLd7" data-callback='onSubmit' data-action='submit'>{{ __('Acceder') }}</button>
                    </div>
                </form>
                @include('auth.partials.social-buttons', ['label' => 'o ingresa con', 'buttonText' => 'Ingresar con Google'])
                <hr>
                <div class="center">Si aún no te has registrado puedes hacer clic en <a href="{{ route('register') }}">Registrarme</a><br />Si deseas recuperar tu contraseña puedes hacer clíc en <a href="{{ route('password.request') }}">{{ __('Olvidaste tu contraseña?') }}</a></div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="{{ asset('assets/frontoffice/js/jquery-2.1.0.min.js') }}"></script>
<script src="https://www.google.com/recaptcha/api.js"></script>
<script>
    $(document).ready(function() {
        $(".remember").prop('checked', true);
    });
    function onSubmit(token) {
        document.getElementById("form-create-account").submit();
    }
</script>
@endsection
