@extends('layouts.auth')

@section('content')
<div id="page-content">
    <div class="container"><br /><br />
        <header><h1 class="text-green">{{ __('Registro') }}</h1></header>
        <div class="row">
            <div class="col-md-8 col-sm-10 col-md-offset-2 col-sm-offset-1">
                <h3 class="green-text">{{ __('Crear nueva cuenta') }}</h3>
                @include('auth.partials.social-buttons', ['label' => 'regístrate en un clic', 'buttonText' => 'Registrarme con Google'])
                @if (config('services.google.client_id'))
                    <div class="social-login__divider"><span>o completa el formulario</span></div>
                @endif
                <form role="form" id="form-create-account" class="login-form" method="POST" action="{{ route('register') }}">
                    {{ csrf_field() }}
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Nombres') }}: <em style="color: red;">*</em></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
                                @error('name')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name">{{ __('Apellidos') }}: <em style="color: red;">*</em></label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                                @error('last_name')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="type_document_id">{{ __('Tipo de Documento') }}: <em style="color: red;">*</em></label>
                                <select class="form-control @error('type_document_id') is-invalid @enderror" id="type_document_id" name="type_document_id" required>
                                    <option value="">Seleccione</option>
                                    @foreach($type_documents as $td)
                                        <option value="{{ $td->id }}" {{ old('type_document_id') == $td->id ? 'selected' : '' }}>{{ $td->name }}</option>
                                    @endforeach
                                </select>
                                @error('type_document_id')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document">{{ __('Número de Documento') }}: <em style="color: red;">*</em></label>
                                <input type="number" class="form-control @error('document') is-invalid @enderror" id="document" name="document" value="{{ old('document') }}" required>
                                @error('document')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dob">{{ __('Fecha de Nacimiento') }}: <em style="color: red;">*</em></label>
                                <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob') }}" required>
                                @error('dob')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role">{{ __('Tipo de Usuario') }}: <em style="color: red;">*</em></label>
                                <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
                                    <option value="">Seleccione</option>
                                    <option value="arrendatario" {{ old('role') == 'arrendatario' ? 'selected' : '' }}>Arrendatario</option>
                                    <option value="deudor" {{ old('role') == 'deudor' ? 'selected' : '' }}>Deudor</option>
                                    <option value="comitente" {{ old('role') == 'comitente' ? 'selected' : '' }}>Comitente</option>
                                    <option value="agente" {{ old('role') == 'agente' ? 'selected' : '' }}>Agente</option>
                                    <option value="interesado" {{ old('role') == 'interesado' ? 'selected' : '' }}>Interesado</option>
                                    <option value="suscriptor" {{ old('role') == 'suscriptor' ? 'selected' : '' }}>Suscriptor</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country_id">{{ __('País') }}: <em style="color: red;">*</em></label>
                                <select class="form-control @error('country_id') is-invalid @enderror" id="country_id" name="country_id" required>
                                    <option value="">Seleccione</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->country_code }}" {{ (old('country_id', 'COL') == $country->country_code) ? 'selected' : '' }}>{{ $country->country_name }}</option>
                                    @endforeach
                                </select>
                                @error('country_id')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="state_id">{{ __('Departamento') }}: <em style="color: red;">*</em></label>
                                <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id" required>
                                    <option value="">Seleccione primero un país</option>
                                </select>
                                @error('state_id')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city_id">{{ __('Ciudad') }}: <em style="color: red;">*</em></label>
                                <select class="form-control @error('city_id') is-invalid @enderror" id="city_id" name="city_id" required>
                                    <option value="">Seleccione primero un departamento</option>
                                </select>
                                @error('city_id')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fulladdress">{{ __('Dirección de Domicilio') }}: (Opcional)</label>
                                <input type="text" class="form-control @error('fulladdress') is-invalid @enderror" id="fulladdress" name="fulladdress" value="{{ old('fulladdress') }}">
                                @error('fulladdress')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">{{ __('Email') }}: <em style="color: red;">*</em></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">{{ __('Teléfono') }}: <em style="color: red;">*</em></label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">{{ __('Contraseña') }}: <em style="color: red;">*</em></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                @error('password')
                                    <span class="invalid-feedback text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password-confirm">{{ __('Confirmar Contraseña') }}: <em style="color: red;">*</em></label>
                                <input type="password" class="form-control" id="password-confirm" name="password_confirmation" required>
                            </div>
                        </div>
                    </div>

                    <link href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v={{ time() }}" rel="stylesheet" />
                    <div class="row">
                        <div class="col-md-12 text-center d-flex justify-content-center">
                            <style>
                                #captcha-slider { touch-action: none; }
                                #captcha-slider canvas {
                                    margin: 0 !important;
                                    padding: 0 !important;
                                    border: none !important;
                                    max-width: none !important;
                                    vertical-align: top !important;
                                    box-shadow: none !important;
                                }
                                #captcha-slider canvas.block {
                                    position: absolute !important;
                                    left: 0;
                                    top: 0 !important;
                                    background: transparent !important;
                                }
                            </style>
                            <div class="slidercaptcha card" id="captcha-container" style="max-width:320px; margin: 20px auto;">
                        <div class="card-header" style="background-color: #f3f3f3; padding: 10px; font-weight: bold; border-radius: 10px 10px 0 0; text-align: center;">
                            <span>Desliza el rompecabezas</span>
                        </div>
                        <div class="card-body" style="padding: 10px; border: 1px solid #ddd; border-top: none; border-radius: 0 0 10px 10px;">
                            <div id="captcha-slider" style="width: 280px; margin: 0 auto;"></div>
                        </div>
                    </div>
                        </div>
                    </div>
                    <div class="form-group clearfix">
                        <button type="submit" class="btn pull-right btn-default" id="account-submit" disabled>{{ __('Registrarme') }}</button>
                    </div>
                </form>
                <hr>
                <div class="center">Si ya tienes una cuenta, puedes hacer clic en <a href="{{ route('login') }}">Iniciar Sesión</a></div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="{{ asset('assets/frontoffice/js/jquery-2.1.0.min.js') }}"></script>
<script src="{{ asset('assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js') }}?v={{ time() }}"></script>

<style>
    #captcha-slider {
        touch-action: none;
    }

    #captcha-slider {
        height: 195px !important; 
    }
    #captcha-slider canvas {
        position: absolute !important;
        top: 0 !important;
        left: 0;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        max-width: none !important;
        box-shadow: none !important;
    }
    #captcha-slider canvas.block {
        background: transparent !important;
    }
    #captcha-slider .sliderContainer {
        position: absolute !important;
        top: 150px !important;
        left: 0 !important;
        width: 100% !important;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            if (typeof sliderCaptcha === 'undefined') {
                console.error('ALERTA: sliderCaptcha no está definido.');
                return;
            }

            try {
                sliderCaptcha({
                    id: 'captcha-slider',
                    width: 280,
                    height: 150,
                    sliderL: 42,
                    sliderR: 9,
                    offset: 5,
                    loadingText: 'Cargando...',
                    failedText: 'Inténtalo de nuevo',
                    barText: 'Desliza el rompecabezas',
                    repeatIcon: 'fa fa-redo',
                    setSrc: function() {
                        return 'https://picsum.photos/280/150/?image=' + Math.round(Math.random() * 99);
                    },
                    onSuccess: function() {
                        document.getElementById('account-submit').removeAttribute('disabled');
                    },
                    onFail: function() {
                        document.getElementById('account-submit').setAttribute('disabled', 'disabled');
                    },
                    onRefresh: function() {
                        document.getElementById('account-submit').setAttribute('disabled', 'disabled');
                    }
                });
            } catch (e) {
                console.error("Error inicializando sliderCaptcha: ", e);
            }
        }, 500);
    });

    $(document).ready(function() {
        $('#country_id').on('change', function(){
            var country_id = $(this).val();
            if (country_id) {
                $.get('/public-states/'+country_id, function(data){
                    var html_select = '<option value="">Seleccione</option>';
                    for (var i=0; i<data.length; ++i) {
                        html_select += '<option value="'+data[i].state_code+'">'+data[i].state_name+'</option>';
                    }
                    $('#state_id').html(html_select);
                    if (typeof $.fn.selectpicker !== 'undefined') {
                        $('#state_id').selectpicker('refresh');
                    }
                    $('#city_id').html('<option value="">Seleccione primero un departamento</option>');
                    if (typeof $.fn.selectpicker !== 'undefined') {
                        $('#city_id').selectpicker('refresh');
                    }
                });
            }
        });

        $('#state_id').on('change', function(){
            var state_id = $(this).val();
            if (state_id) {
                $.get('/public-cities/'+state_id, function(data){
                    var html_select = '<option value="">Seleccione</option>';
                    for (var i=0; i<data.length; ++i) {
                        html_select += '<option value="'+data[i].city_code+'">'+data[i].city_name+'</option>';
                    }
                    $('#city_id').html(html_select);
                    if (typeof $.fn.selectpicker !== 'undefined') {
                        $('#city_id').selectpicker('refresh');
                    }
                });
            }
        });

        if ($('#country_id').val() != '') {
            $('#country_id').trigger('change');
        }
    });
</script>
@endsection
