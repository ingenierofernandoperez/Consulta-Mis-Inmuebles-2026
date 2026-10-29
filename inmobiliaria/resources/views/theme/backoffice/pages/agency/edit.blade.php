@extends('theme.backoffice.layouts.administracion')
@section('title')
    {{__('global.Module.Edit')}}  {{__('menu.Companies.Agency')}}
@endsection

@section('link')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/typeahead-js/typeahead.css') }}" />
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row g-12 mb-12">
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <input type="text" class="form-control" id="name" name="name" value="{{ $agency->name }}" placeholder="{{ $agency->name }}" aria-describedby="floatingInputHelp" />
                        <label for="name">Nombre<strong class="text-danger"> *</strong></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <select id="type_agency_id" name="type_agency_id" class="select2 form-select" data-allow-clear="true">
                            <option value="" disabled="" selected=""></option>
                            <option value="new-type-agency">➕ {{__('Add')}}</option>
                            @foreach($type_agencies as $type_agency)
                                @if($type_agency->id == $agency->type_agency_id)
                                <option value="{{ $type_agency->id }}" selected>{{ $type_agency->type_agency_name }}</option>
                                @else
                                <option value="{{ $type_agency->id }}">{{ $type_agency->type_agency_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <label for="type_agency_id" class="form-label">Tipo de Agencia<strong class="text-danger"> *</strong></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <select id="type_service_id" name="type_service_id" class="select2 form-select" data-allow-clear="true">
                            <option value="" disabled="" selected=""></option>
                            <option value="new-type-service">➕ {{__('Add')}}</option>
                            @foreach($type_services as $type_service)
                                @if($type_service->id == $service->type_service_id)
                                <option value="{{ $type_service->id }}" selected>{{ $type_service->type_service_name }}</option>
                                @else
                                <option value="{{ $type_service->id }}">{{ $type_service->type_service_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <label for="type_service_id" class="form-label">Tipo de Servicio<strong class="text-danger"> *</strong></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <input type="text" class="form-control" id="nit" name="nit" value="{{ $agency->nit }}" placeholder="{{ $agency->nit }}" aria-describedby="floatingInputHelp" />
                        <label for="nit">Nit</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-12 mb-12">
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <input type="text" class="form-control" id="slogan" name="slogan" value="{{ $agency->slogan }}" placeholder="{{ $agency->slogan }}" aria-describedby="floatingInputHelp" />
                        <label for="slogan">Eslogan</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <select id="country_id" name="country_id" class="select2 form-select" data-allow-clear="true">
                            <option value="" disabled="" selected=""></option>
                            <option value="new-country">➕ {{__('Add')}}</option>
                            @foreach($countries as $country)
                                @if($country->id == $agency->country_id)
                                <option value="{{ $country->id }}" selected>{{ $country->country_name }}</option>
                                @else
                                <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <label for="country_id" class="form-label">País<strong class="text-danger"> *</strong></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <select id="state_id" name="state_id" class="select2 form-select" data-allow-clear="true">
                            <option value="" disabled="" selected=""></option>
                            <option value="new-state">➕ {{__('Add')}}</option>
                            @foreach($states as $state)
                                @if($state->id == $agency->state_id)
                                    <option value="{{ $state->id }}" selected>{{ $state->state_name }}</option>
                                @else
                                    <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <label for="name" class="form-label">Departamento<strong class="text-danger"> *</strong></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <select id="city_id" name="city_id" class="select2 form-select" data-allow-clear="true">
                            <option value="" disabled="" selected=""></option>
                            <option value="new-city">➕ {{__('Add')}}</option>
                            @foreach($cities as $city)
                                @if($city->id == $agency->city_id)
                                    <option value="{{ $city->id }}" selected>{{ $city->city_name }}</option>
                                @else
                                    <option value="{{ $city->id }}">{{ $city->city_name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <label for="name" class="form-label">Ciudad<strong class="text-danger"> *</strong></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <select id="type_direction_id" name="type_direction_id" class="select2 form-select" data-allow-clear="true">
                            <option value="" disabled="" selected=""></option>
                            <option value="new-type-direction">➕ {{__('Add')}}</option>
                            @foreach($type_directions as $type_direction)
                                @if($type_direction->id == $agency->type_direction_id)
                                    <option value="{{ $type_direction->id }}" selected>{{ $type_direction->name }}</option>
                                @else
                                    <option value="{{ $type_direction->id }}">{{ $type_direction->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <label for="name" class="form-label">Tipo de Dirección<strong class="text-danger"> *</strong></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <div class="form-floating form-floating-outline">
                        <input type="text" class="form-control" id="contact" name="contact" value="{{ $agency->contact }}" placeholder="{{ $agency->contact }}" aria-describedby="floatingInputHelp" />
                        <label for="contact">Contacto</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{--
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.agency.update', $agency) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Agencia ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ $agency->name }}">
                                        <label for="name">{{ __('Agencia') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="slug" type="text" name="slug" value="{{ $agency->slug }}">
                                        <label for="slug">{{ __('Prefijo') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('slug'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('slug') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="nit" type="text" name="nit" value="{{ $agency->nit }}">
                                        <label for="nit">{{ __('Nit') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('nit'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('nit') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="slogan" type="text" name="slogan" value="{{ $agency->slogan }}">
                                        <label for="slogan">{{ __('Eslogan') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('slogan'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('slogan') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="contact_id" name="contact_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($contacts as $contact)
                                                @if($contact->id == $agency->contact_id)
                                                <option value="{{ $contact->id }}" selected>{{ $contact->name }}</option>
                                                @else
                                                <option value="{{ $contact->id }}">{{ $contact->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="contact_id">{{ __('Contacto') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('contact_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('contact_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_agency_id" name="type_agency_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_companies as $type_agency)
                                                @if($type_agency->id == $agency->type_agency_id)
                                                <option value="{{ $type_agency->id }}" selected>{{ $type_agency->name }}</option>
                                                @else
                                                <option value="{{ $type_agency->id }}">{{ $type_agency->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_agency_id">{{ __('Sede') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_agency_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_agency_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_id" name="country_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($countries as $country)
                                                @if($country->id == $agency->country_id)
                                                <option value="{{ $country->id }}" selected>{{ $country->country_name }}</option>
                                                @else
                                                <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="country_id">{{ __('País') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('country_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('country_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="state_id" name="state_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($states as $state)
                                                @if($state->id == $agency->state_id)
                                                <option value="{{ $state->id }}" selected>{{ $state->state_name }}</option>
                                                @else
                                                <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="state_id">{{ __('Departamento') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('state_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('state_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="city_id" name="city_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($cities as $city)
                                                @if($city->id == $agency->city_id)
                                                <option value="{{ $city->id }}" selected>{{ $city->city_name }}</option>
                                                @else
                                                <option value="{{ $city->id }}">{{ $city->city_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="city_id">{{ __('Ciudad') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('city_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('city_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_direction_id" name="type_direction_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_directions as $type_direction)
                                                @if($type_direction->id == $agency->type_direction_id)
                                                <option value="{{ $type_direction->id }}" selected>{{ $type_direction->name }}</option>
                                                @else
                                                <option value="{{ $type_direction->id }}">{{ $type_direction->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_direction_id">{{ __('Tipo Dirección') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_direction_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_direction_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="complement" type="text" name="complement" value="{{ $agency->complement }}">
                                        <label for="complement">{{ __('Complemento') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('complement'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('complement') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="numeral" type="text" name="numeral" value="{{ $agency->numeral }}">
                                        <label for="numeral">{{ __(' # ') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('numeral'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('numeral') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="stripe" type="text" name="stripe" value="{{ $agency->stripe }}">
                                        <label for="stripe">{{ __(' - ') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('stripe'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('stripe') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="address" name="address" class="materialize-textarea" rows="20" cols="500" data-length="2000">{{ $agency->address }}</textarea>
                                        <label for="address">{{ __('Dirección') }}</label>
                                        @if ($errors->has('address'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('address') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="phone" type="text" name="phone" value="{{ $agency->phone }}">
                                        <label for="phone">{{ __('Teléfono') }}</label>
                                        @if ($errors->has('phone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('phone') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="email" type="text" name="email" value="{{ $agency->email }}">
                                        <label for="email">{{ __('Email') }}</label>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="url" type="text" name="url" value="{{ $agency->url }}">
                                        <label for="url">{{ __('Sitio Web') }}</label>
                                        @if ($errors->has('url'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('url') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="zipcode" type="text" name="zipcode" value="{{ $agency->zipcode }}">
                                        <label for="zipcode">{{ __('Código Postal') }}</label>
                                        @if ($errors->has('zipcode'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('zipcode') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="map_link" type="text" name="map_link" value="{{ $agency->map_link }}">
                                        <label for="map_link">{{ __('Link Mapa') }}</label>
                                        @if ($errors->has('map_link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_link') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="latitude" type="text" name="latitude" value="{{ $agency->latitude }}">
                                        <label for="latitude">{{ __('Latitud') }}</label>
                                        @if ($errors->has('latitude'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('latitude') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="length" type="text" name="length" value="{{ $agency->length }}">
                                        <label for="length">{{ __('Longitud') }}</label>
                                        @if ($errors->has('length'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('length') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l2">
                                        <div class="btn">
                                            <label for="long_logo" class="text-white">{{ __('Logo') }}</label>
                                            <span>{{ __('Largo') }}</span>
                                            <input type="file" id="long_logo" name="long_logo" value="{{ $agency->long_logo }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('long_logo'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('long_logo') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l2">
                                        <div class="btn">
                                            <label for="short_logo" class="text-white">{{ __('Logo ') }}</label>
                                            <span>{{ __('Corto') }}</span>
                                            <input type="file" id="short_logo" name="short_logo" value="{{ $agency->short_logo }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('short_logo'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('short_logo') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l2">
                                        <div class="btn">
                                            <label for="rut" class="text-white">{{ __('Pdf ') }}</label>
                                            <span>{{ __('Rut') }}</span>
                                            <input type="file" id="rut" name="rut" value="{{ $agency->rut }}" accept="file/*" data-default-file=".pdf" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('rut'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('rut') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="description" name="description" class="materialize-textarea" data-length="100">{{ $agency->description }}</textarea>
                                        <label for="description">{{ __('Descripción') }}</label>
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <textarea id="map_code" name="map_code" class="materialize-textarea" cols="500" data-length="2000">{{ $agency->map_code }}</textarea>
                                        <label for="map_code">{{ __('Código Mapa') }}</label>
                                        @if ($errors->has('map_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="ceo_id" name="ceo_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($ceos as $ceo)
                                                @if($ceo->id == $agency->ceo_id)
                                                <option value="{{ $ceo->id }}" selected>{{ $ceo->fullname }}</option>
                                                @else
                                                <option value="{{ $ceo->id }}">{{ $ceo->fullname }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="ceo_id">{{ __('Gerente') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('ceo_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('ceo_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="bank_id" name="bank_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($banks as $bank)
                                                @if($bank->id == $agency->bank_id)
                                                <option value="{{ $bank->id }}" selected>{{ $bank->name }}</option>
                                                @else
                                                <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="bank_id">{{ __('Banco') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('bank_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('bank_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_account_bank_id" name="type_account_bank_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_accounts_banks as $type_account_type_account_bank_id)
                                                @if($type_account_type_account_bank_id->id == $agency->type_account_bank_id)
                                                <option value="{{ $type_account_type_account_bank_id->id }}" selected>{{ $type_account_type_account_bank_id->name }}</option>
                                                @else
                                                <option value="{{ $type_account_type_account_bank_id->id }}">{{ $type_account_type_account_bank_id->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_account_bank_id">{{ __('Tipo Cuenta') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_account_bank_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_account_bank_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Editar
                                            <i class="material-icons right">send</i>
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
	              	</div>
				</div>
			</div>
        </div>
	</div>
</div>
 --}}
 <!-- Modals -->
<div class="modal fade" id="modalTypeAgency" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-type-agency">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Tipo de Agencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type_agency_name">Nombre</label>
                        <input type="text" class="form-control" id="type_agency_name" name="type_agency_name" required>
                        <div class="invalid-feedback" id="error-name"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="active" name="active" value="Si">
                    <button type="submit" class="btn btn-primary">Agregar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="modalTypeService" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-type-service">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Tipo de Servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="type_service_name">Nombre</label>
                        <input type="text" class="form-control" id="type_service_name" name="type_service_name" required>
                        <div class="invalid-feedback" id="error-name"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="active" name="active" value="Si">
                    <button type="submit" class="btn btn-primary">Agregar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('foot')
    <script src="{{ asset('assets/js/form-basic-inputs.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/bloodhound/bloodhound.js') }}"></script>
    <script src="{{ asset('assets/js/forms-selects.js') }}"></script>
    <script src="{{ asset('assets/js/forms-tagify.js') }}"></script>
    <script src="{{ asset('assets/js/forms-typeahead.js') }}"></script>
    <script src="{{ asset('states/states.js') }}"></script>
    <script src="{{ asset('cities/cities.js') }}"></script>
    <script>
        $(function() {
            const modalTypeAgency = new bootstrap.Modal(document.getElementById('modalTypeAgency'));
            $('#type_agency_id').on('change', function () {
                if ($(this).val() === 'new-type-agency') {
                    modalTypeAgency.show();
                    $(this).val(''); // Limpia la selección
                }
            });
            $('#form-type-agency').on('submit', function (e) {
                e.preventDefault();
                let type_agency_name = $('#type_agency_name').val();
                let token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: '{{ route('backoffice.typeagency.store') }}',
                    method: 'POST',
                    data: { name: type_agency_name },
                    headers: { 'X-CSRF-TOKEN': token },
                    success: function (data) {
                        $('#type_agency_id').append(new Option(data.name, data.id, true, true));
                        modalTypeAgency.hide();
                        $('#form-type-agency')[0].reset();
                        $('#error-type_agency_name').text('').hide();
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            $('#error-type_agency_name').text(xhr.responseJSON.errors.name[0]).show();
                            $('#type_agency_id').addClass('is-invalid');
                        }
                    }
                });
            });
            const modalTypeService = new bootstrap.Modal(document.getElementById('modalTypeService'));
            $('#type_service_id').on('change', function () {
                if ($(this).val() === 'new-type-service') {
                    modalTypeService.show();
                    $(this).val(''); // Limpia la selección
                }
            });
            $('#form-type-service').on('submit', function (e) {
                e.preventDefault();
                let type_service_name = $('#type_service_name').val();
                let token = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: '{{ route('backoffice.typeservice.store') }}',
                    method: 'POST',
                    data: { name: type_service_name },
                    headers: { 'X-CSRF-TOKEN': token },
                    success: function (data) {
                        $('#type_service_id').append(new Option(data.name, data.id, true, true));
                        modalTypeService.hide();
                        $('#form-type-service')[0].reset();
                        $('#error-type_service_name').text('').hide();
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            $('#error-type_service_name').text(xhr.responseJSON.errors.name[0]).show();
                            $('#type_service_id').addClass('is-invalid');
                        }
                    }
                });
            });
        });
    </script>
@endsection