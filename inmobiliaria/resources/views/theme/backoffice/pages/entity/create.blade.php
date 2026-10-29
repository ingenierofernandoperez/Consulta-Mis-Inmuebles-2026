@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Entidades')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.entity.index') }}" style="color:black;">Entidades</a></li>
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.entity.store') }}">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Entidad ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ old('name') }}">
                                        <label for="name">{{ __('Entidad') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="nit" type="text" name="nit" value="{{ old('nit') }}">
                                        <label for="nit">{{ __('Nit') }}</label>
                                        @if ($errors->has('nit'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('nit') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_entity_id" name="type_entity_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_entities as $type_entity)
                                                <option value="{{ $type_entity->id }}">{{ $type_entity->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_entity_id">{{ __('Tipo Entidad') }}</label>
                                        @if ($errors->has('type_entity_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('type_entity_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_code" name="country_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="country_code">{{ __('País') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('country_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('country_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="state_code" name="state_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                        </select>
                                        <label for="state_code">{{ __('Departamento') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('state_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('state_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="city_code" name="city_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                        </select>
                                        <label for="city_code">{{ __('Ciudad') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('city_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('city_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="neighborhood_code" name="neighborhood_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                        </select>
                                        <label for="neighborhood_code">{{ __('Barrio') }}</label>
                                        @if ($errors->has('neighborhood_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('neighborhood_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="contact_id" name="contact_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($contacts as $contact)
                                                <option value="{{ $contact->id }}">{{ $contact->fullname }}</option>
                                            @endforeach
                                        </select>
                                        <label for="contact_id">{{ __('Contacto') }}</label>
                                        @if ($errors->has('contact_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('contact_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_direction_id" name="type_direction_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_directions as $type_direction)
                                                <option value="{{ $type_direction->id }}">{{ $type_direction->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_direction_id">{{ __('Tipo Dirección') }}</label>
                                        @if ($errors->has('type_direction_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_direction_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="complement" type="text" name="complement" value="{{ old('complement') }}">
                                        <label for="complement">{{ __('Complemento') }}</label>
                                        @if ($errors->has('complement'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('complement') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="numeral" type="text" name="numeral" value="{{ old('numeral') }}">
                                        <label for="numeral">{{ __(' # ') }}</label>
                                        @if ($errors->has('numeral'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('numeral') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="stripe" type="text" name="stripe" value="{{ old('stripe') }}">
                                        <label for="stripe">{{ __(' - ') }}</label>
                                        @if ($errors->has('stripe'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('stripe') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="address" name="address" class="materialize-textarea" cols="500" data-length="500">{{ old('address') }}</textarea>
                                        <label for="address">{{ __('Dirección') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('address'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('address') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="zipcode" type="text" name="zipcode" value="{{ old('zipcode') }}">
                                        <label for="zipcode">{{ __('Código Postal') }}</label>
                                        @if ($errors->has('zipcode'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('zipcode') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}">
                                        <label for="phone">{{ __('Teléfono') }}</label>
                                        @if ($errors->has('phone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('phone') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="url" type="text" name="url" value="{{ old('url') }}">
                                        <label for="url">{{ __('Sitio Web') }}</label>
                                        @if ($errors->has('url'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('url') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="email" type="text" name="email" value="{{ old('email') }}">
                                        <label for="email">{{ __('Email') }}</label>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="latitude" type="text" name="latitude" value="{{ old('latitude') }}">
                                        <label for="latitude">{{ __('Latitud') }}</label>
                                        @if ($errors->has('latitude'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('latitude') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="longitude" type="text" name="longitude" value="{{ old('longitude') }}">
                                        <label for="longitude">{{ __('Longitud') }}</label>
                                        @if ($errors->has('longitude'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('longitude') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="map_link" type="text" name="map_link" value="{{ old('map_link') }}">
                                        <label for="map_link">{{ __('Link Mapa') }}</label>
                                        @if ($errors->has('map_link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_link') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="map_code" name="map_code" class="materialize-textarea" cols="500" data-length="2000">{{ old('map_code') }}</textarea>
                                        <label for="map_code">{{ __('Código Mapa') }}</label>
                                        @if ($errors->has('map_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="description" name="description" class="materialize-textarea" cols="500" data-length="200">{{ old('description') }}</textarea>
                                        <label for="description">{{ __('Descripción') }}</label>
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l2">
                                        <div class="btn">
                                            <label for="logo" class="text-white">{{ __('Cargar') }}</label>
                                            <span>{{ __('Logo') }}</span>
                                            <input type="file" id="logo" name="logo" value="{{ old('logo') }}" accept="image/*" data-default-file=".jpg,.jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp,.avif" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('logo'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('logo') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Activo <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" class="with-gap" id="active" name="active" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" class="with-gap" id="active" name="active" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('active'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Ingresar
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
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('states/states.js') }}"></script>
    <script type="text/javascript" src="{{ asset('cities/cities.js') }}"></script>
    <script type="text/javascript" src="{{ asset('neighborhoods/neighborhoods.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
            $('input#address, textarea#address').characterCounter();
            $('input#description, textarea#description').characterCounter();
            $('input#map_code, textarea#map_code').characterCounter();
        });
    </script>
@endsection
