@extends('layouts.auth')

@section('content')
<div id="page-content">
    <div class="container">
        <header><h1>{{ __('Register') }}</h1></header>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-md-offset-4 col-sm-offset-3">
                <h3>{{ __('Register') }}</h3>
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
                        <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" required autocomplete="last_name" autofocus>
                        @error('last_name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="phone">{{ __('Celular') }}:</label>
                        <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autocomplete="phone" autofocus>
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
                        <button type="submit" class="btn pull-right btn-default" id="account-submit">Registrarme</button>
                    </div>
                </form>
                <hr>
                <div class="center">
                    <figure class="note">Al hacer clic en el botón "Registrarme", aceptas nuestros<br /><a href="terms-conditions.html">Términos y Condiciones</a></figure>
                </div>
            </div>
        </div>
    </div>
</div>


{{--
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Email') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="password" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Contraseña') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                                <label for="password-confirm" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                                <div class="col-md-2 col-lg-2 col-sm-6">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="name" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Nombres') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="name" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Apellidos') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" required autocomplete="last_name" autofocus>

                                @error('last_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="details" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Sobre Mi') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <textarea id="details" name="details" cols="10" rows="1" class="form-control @error('details') is-invalid @enderror" autocomplete="sobre-mi"></textarea>

                                @error('details')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="dob" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Fecha Nacimiento') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="dob" type="text" class="form-control" name="dob" required autocomplete="Fecha de nacimiento">
                            </div>

                                @error('dob')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            <label for="phone" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Celular') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="phone" type="number" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autocomplete="phone">

                                @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="photo" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Cargar Foto') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="photo" type="file" class="form-control @error('photo') is-invalid @enderror" name="photo" value="{{ old('photo') }}" data-default-file=".jpeg, .png, .jpg, .gif, .svg, .bmp" autocomplete="photo">

                                @error('photo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="type_document_id" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Tipo Documento') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <select id="type_document_id" name="type_document_id" class="form-control @error('type_document_id') is-invalid @enderror">
                                    <option value="" disabled="" selected="">{{ __('Seleccionar') }}</option>
                                    @foreach($type_documents as $type_document)
                                        <option value="{{ $type_document->id }}">{{ $type_document->name }}</option>
                                    @endforeach
                                </select>

                                @error('type_document_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="document" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Número Documento') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="document" type="text" class="form-control @error('document') is-invalid @enderror" name="document" required autocomplete="new-document">

                                @error('document')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="type_people_id" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Tipo Persona') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <select id="type_people_id" name="type_people_id" class="form-control @error('type_people_id') is-invalid @enderror">
                                    <option value="" disabled="" selected="">{{ __('Seleccionar') }}</option>
                                    @foreach($type_peoples as $type_people)
                                        <option value="{{ $type_people->id }}">{{ $type_people->name }}</option>
                                    @endforeach
                                </select>

                                @error('type_people_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>

                        <div class="form-group row">
                            <label for="gender_id" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Género') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <select id="gender_id" name="gender_id" class="form-control @error('gender_id') is-invalid @enderror">
                                    <option value="" disabled="" selected="">{{ __('Seleccionar') }}</option>
                                    @foreach($genders as $gender)
                                        <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                    @endforeach
                                </select>

                                @error('gender_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="country_id" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('País') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <select id="country_id" name="country_id" class="form-control @error('country_id') is-invalid @enderror">
                                    <option value="" disabled="" selected="">{{ __('Seleccionar') }}</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>

                                @error('country_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="state_id" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Departamento') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <select id="state_id" name="state_id" class="form-control @error('state_id') is-invalid @enderror">
                                    <option value="" disabled="" selected="">{{ __('Seleccionar') }}</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                    @endforeach
                                </select>

                                @error('state_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>

                        <div class="form-group row">
                            <label for="city_id" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Ciudad') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <select id="city_id" name="city_id" class="form-control @error('city_id') is-invalid @enderror">
                                    <option value="" disabled="" selected="">{{ __('Seleccionar') }}</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>

                                @error('city_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="address" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Dirección') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <textarea id="address" name="address" rows="1" class="form-control @error('address') is-invalid @enderror" autocomplete="new-address"></textarea>

                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <label for="zipcode" class="col-md-2 col-lg-2 col-sm-6 col-form-label text-md-right">{{ __('Código Postal') }}</label>

                            <div class="col-md-2 col-lg-2 col-sm-6">
                                <input id="zipcode" type="text" class="form-control @error('zipcode') is-invalid @enderror" name="zipcode" autocomplete="código postal">

                                @error('zipcode')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-10">
                                <input type="hidden" id="online" name="online" value="0" />
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Registrar') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
--}}
@endsection
