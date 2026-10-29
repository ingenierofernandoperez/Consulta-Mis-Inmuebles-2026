@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Inmuebles')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" style="color:black;">Inmuebles</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Crear</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.show', $property) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.property.update', $property) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Datos de Geolocalización&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_code" name="country_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($countries as $country)
                                                @if($property->country_code == $country->country_code)
                                                    <option value="{{ $country->country_code }}" selected>{{ $country->country_name }}</option>
                                                @else
                                                    <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="country_code">País<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('country_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('country_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="state_code" name="state_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Automático</option>
                                            @foreach($states as $state)
                                                @if($property->state_code == $state->state_code)
                                                    <option value="{{ $state->state_code }}" selected>{{ $state->state_name }}</option>
                                                @else
                                                    <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="state_code">Departamento<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('state_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('state_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="city_code" name="city_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Automático</option>
                                            @foreach($cities as $city)
                                                @if($property->city_code == $city->city_code)
                                                    <option value="{{ $city->city_code }}" selected>{{ $city->city_name }}</option>
                                                @else
                                                    <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="city_code">Ciudad<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('city_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('city_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="latitude" type="text" name="latitude" value="{{ $property->latitude }}">
                                        <label for="latitude">Latitud</label>
                                        @if ($errors->has('latitude'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('latitude') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="longitude" type="text" name="longitude" value="{{ $property->longitude }}">
                                        <label for="longitude">Longitud</label>
                                        @if ($errors->has('longitude'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('longitude') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="map_link" type="text" name="map_link" value="{{ $property->map_link }}">
                                        <label for="map_link">Link Mapa</label>
                                        @if ($errors->has('map_link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_link') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <textarea id="map_code" name="map_code" class="materialize-textarea" cols="500" data-length="2000">{{ $property->map_code }}</textarea>
                                        <label for="map_code">Código Mapa</label>
                                        @if ($errors->has('map_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Datos de Privacidad&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_direction_id" name="type_direction_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($type_directions as $type_direction)
                                                @if($property->type_direction_id == $type_direction->id)
                                                    <option value="{{ $type_direction->id }}" selected>{{ $type_direction->name }}</option>
                                                @else
                                                    <option value="{{ $type_direction->id }}">{{ $type_direction->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_direction_id">Tipo Dirección</label>
                                        @if ($errors->has('type_direction_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('type_direction_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="complement" type="text" name="complement" value="{{ $property->complement }}">
                                        <label for="complement">Complemento</label>
                                        @if ($errors->has('complement'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('complement') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="numeral" type="text" name="numeral" value="{{ $property->numeral }}">
                                        <label for="numeral"> # </label>
                                        @if ($errors->has('numeral'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('numeral') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="stripe" type="text" name="stripe" value="{{ $property->stripe }}">
                                        <label for="stripe"> - </label>
                                        @if ($errors->has('stripe'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('stripe') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="neighborhood_code" name="neighborhood_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($neighborhoods as $neighborhood)
                                                @if($property->neighborhood_code == $neighborhood->neighborhood_code)
                                                    <option value="{{ $neighborhood->neighborhood_code }}" selected>{{ $neighborhood->neighborhood_name }}</option>
                                                @else
                                                    <option value="{{ $neighborhood->neighborhood_code }}">{{ $neighborhood->neighborhood_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="neighborhood_code">Barrio</label>
                                        @if ($errors->has('neighborhood_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('neighborhood_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="additional" type="text" name="additional" value="{{ $property->additional }}">
                                        <label for="additional">Adicional</label>
                                        @if ($errors->has('additional'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('additional') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="zipcode" type="number" name="zipcode" value="{{ $property->zipcode }}">
                                        <label for="zipcode">Código Postal</label>
                                        @if ($errors->has('zipcode'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('zipcode') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_complex_id" name="type_complex_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($type_complexes as $type_complex)
                                                @if($property->type_complex_id == $type_complex->id)
                                                    <option value="{{ $type_complex->id }}" selected>{{ $type_complex->name }}</option>
                                                @else
                                                    <option value="{{ $type_complex->id }}">{{ $type_complex->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_complex_id">Tipo Complejo</label>
                                        @if ($errors->has('type_complex_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('type_complex_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="complex_code" name="complex_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($complexes as $complex)
                                                @if($property->complex_code == $complex->complex_code)
                                                    <option value="{{ $complex->complex_code }}" selected>{{ $complex->complex_name }}</option>
                                                @else
                                                    <option value="{{ $complex->complex_code }}">{{ $complex->complex_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="complex_code">Nombre Complejo</label>
                                        @if ($errors->has('complex_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('complex_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Datos del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="category_id" name="category_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($categories as $category)
                                                @if($property->category_id == $category->id)
                                                    <option value="{{ $category->id }}" selected>{{ $category->name }}</option>
                                                @else
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="category_id">Categoría<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('category_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('category_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">@php $idcode=$id+1; @endphp
                                        <input id="code" type="text" name="code" readonly value="{{ $property->code }}" placeholder="Código único">
                                        <label for="code">Código Inmueble<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="enrollment" type="text" name="enrollment" value="{{ $property->enrollment }}">
                                        <label for="enrollment">Matrícula Inmobiliaria</label>
                                        @if ($errors->has('enrollment'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('enrollment') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="bedrooms" type="number" min="0" max="100" name="bedrooms" value="{{ $property->bedrooms }}">
                                        <label for="bedrooms">Habitaciones</label>
                                        @if ($errors->has('bedrooms'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('bedrooms') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="bathrooms" type="number" min="0" max="100" name="bathrooms" value="{{ $property->bathrooms }}">
                                        <label for="bathrooms">Baños</label>
                                        @if ($errors->has('bathrooms'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('bathrooms') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="garages" type="number" min="0" max="100" name="garages" value="{{ $property->garages }}">
                                        <label for="garages">Garajes</label>
                                        @if ($errors->has('garages'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('garages') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="zone_id" name="zone_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($zones as $zone)
                                                @if($property->zone_id == $zone->id)
                                                    <option value="{{ $zone->id }}" selected>{{ $zone->name }}</option>
                                                @else
                                                    <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="zone_id">Zona<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('zone_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('zone_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="stratum_id" name="stratum_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($stratums as $stratum)
                                                @if($property->stratum_id == $stratum->id)
                                                    <option value="{{ $stratum->number }}" selected>{{ $stratum->name }}</option>
                                                @else
                                                    <option value="{{ $stratum->number }}">{{ $stratum->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="stratum_id">Estrato<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('stratum_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('stratum_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="status_id" name="status_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($status as $statu)
                                                @if($property->status_id == $statu->id)
                                                    <option value="{{ $statu->id }}" selected>{{ $statu->name }}</option>
                                                @else
                                                    <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="status_id">Estado<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('status_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('status_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="condition_id" name="condition_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($conditions as $condition)
                                                @if($property->condition_id == $condition->id)
                                                    <option value="{{ $condition->id }}" selected>{{ $condition->name }}</option>
                                                @else
                                                    <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="condition_id">Condición<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('condition_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('condition_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="currency_id" name="currency_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($currencies as $currency)
                                                @if($property->currency_id == $currency->id)
                                                    <option value="{{ $currency->id }}" selected>{{ $currency->iso.' - '.$currency->name }}</option>
                                                @else
                                                    <option value="{{ $currency->id }}">{{ $currency->iso.' - '.$currency->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="currency_id">Moneda<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('currency_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('currency_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="sale_price_old" type="text" name="sale_price_old" value="{{ $property->sale_price_old }}">
                                        <label for="sale_price_old">Precio Venta Anterior</label>
                                        @if ($errors->has('sale_price_old'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('sale_price_old') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="sale_price_range" type="text" name="sale_price_range" value="{{ $property->sale_price_range }}">
                                        <label for="sale_price_range">Rango de Precio Venta</label>
                                        @if ($errors->has('sale_price_range'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('sale_price_range') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="sale_price" type="text" name="sale_price" value="{{ $property->sale_price }}">
                                        <label for="sale_price">Precio Venta</label>
                                        @if ($errors->has('sale_price'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('sale_price') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="rental_price_old" type="text" name="rental_price_old" value="{{ $property->rental_price_old }}">
                                        <label for="rental_price_old">Precio Arriendo Anterior</label>
                                        @if ($errors->has('rental_price_old'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('rental_price_old') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="rental_price_range" type="text" name="rental_price_range" value="{{ $property->rental_price_range }}">
                                        <label for="rental_price_range">Rango de Precio Arriendo</label>
                                        @if ($errors->has('rental_price_range'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('rental_price_range') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="rental_price" type="text" name="rental_price" value="{{ $property->rental_price }}">
                                        <label for="rental_price">Precio Arriendo</label>
                                        @if ($errors->has('rental_price'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('rental_price') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="administration_price" type="text" name="administration_price" value="{{ $property->administration_price }}">
                                        <label for="administration_price">Precio Administración</label>
                                        @if ($errors->has('administration_price'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('administration_price') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="swap_price" type="text" name="swap_price" value="{{ $property->swap_price }}">
                                        <label for="swap_price">Precio Permuta</label>
                                        @if ($errors->has('swap_price'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('swap_price') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="area" type="number" min="0" max="10000000" name="area" value="{{ $property->area }}">
                                        <label for="area">Área Terreno</label>
                                        @if ($errors->has('area'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('area') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="built_area" type="number" min="0" max="10000000" name="built_area" value="{{ $property->built_area }}">
                                        <label for="built_area">Área Construida</label>
                                        @if ($errors->has('built_area'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('built_area') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="total_area" type="number" min="0" max="10000000" name="total_area" value="{{ $property->total_area }}">
                                        <label for="total_area">Total Área<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('total_area'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('total_area') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_area_id" name="type_area_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($type_areas as $type_area)
                                                @if($property->type_area_id == $type_area->id)
                                                    <option value="{{ $type_area->id }}" selected>{{ $type_area->symbol.' - '.$type_area->name }}</option>
                                                @else
                                                    <option value="{{ $type_area->id }}">{{ $type_area->symbol.' - '.$type_area->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_area_id">Tipo Área<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_area_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_area_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="antiquity" type="number" name="antiquity" min="1900" max="{{ date('Y') }}" value="{{ $property->antiquity }}">
                                        <label for="antiquity">Año Construcción<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('antiquity'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('antiquity') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <span>Exclusivo <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($property->exclusive == 'Si') checked='checked' @endif class="with-gap" id="exclusive" name="exclusive" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($property->exclusive == 'No') checked='checked' @endif class="with-gap" id="exclusive" name="exclusive" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                    @if ($errors->has('exclusive'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('exclusive') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Destacado <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($property->featured == 'Si') checked='checked' @endif class="with-gap" id="featured" name="featured" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($property->featured == 'No') checked='checked' @endif class="with-gap" id="featured" name="featured" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                    @if ($errors->has('featured'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('featured') }}</strong>
                                        </span>
                                    @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Negociable <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($property->negotiable == 'Si') checked='checked' @endif class="with-gap" id="negotiable" name="negotiable" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($property->negotiable == 'No') checked='checked' @endif class="with-gap" id="negotiable" name="negotiable" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('negotiable'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('negotiable') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Amoblado <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($property->furnished == 'Si') checked='checked' @endif class="with-gap" id="furnished" name="furnished" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($property->furnished == 'No') checked='checked' @endif class="with-gap" id="furnished" name="furnished" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                    @if ($errors->has('furnished'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('furnished') }}</strong>
                                        </span>
                                    @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Activo <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($property->active == 'Si') checked='checked' @endif class="with-gap" id="active" name="active" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($property->active == 'No') checked='checked' @endif class="with-gap" id="active" name="active" value="No">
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
                                    <div class="input-field col s12 m10 l4">
                                        <label for="description">Descripción Manual</label>
                                        <textarea id="description" name="description" style="height: 150px; margin-top:50px;">{{ $property->description }}</textarea>
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <label for="inventory">Inventario Manual</label>
                                        <textarea id="inventory" name="inventory" style="height: 150px; margin-top:50px;">{{ $property->inventory }}</textarea>
                                        @if ($errors->has('inventory'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('inventory') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <label for="requirements">Requisitos Manual</label>
                                        <textarea id="requirements" name="requirements" style="height: 150px; margin-top:50px;">{{ $property->requirements }}</textarea>
                                        @if ($errors->has('requirements'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('requirements') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Absoluta Reserva&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <label for="private_notes">Notas Privadas</label>
                                        <textarea id="private_notes" name="private_notes" style="height: 150px; margin-top:50px;">{{ $property->private_notes }}</textarea>
                                        @if ($errors->has('private_notes'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('private_notes') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Atributos Internos&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <ul class="collapsible">
                                            <li class="active">
                                                <div class="collapsible-body">
                                                    <span class="list-order-by-asc-vertical">
                                                        @if (is_array($property->internal_attributes))
                                                            @foreach($internal_attributes as $internal_attribute)
                                                                @if (in_array($internal_attribute->id, $property->internal_attributes))
                                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                    <input type="checkbox" class="filled-in" id="internal_attributes" name="internal_attributes[]" value="{{ $internal_attribute->id }}" checked="checked" />
                                                                    <span class="black-text">{{ $internal_attribute->name }}</span>
                                                                </label>
                                                                @else
                                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                    <input type="checkbox" class="filled-in" id="internal_attributes" name="internal_attributes[]" value="{{ $internal_attribute->id }}" />
                                                                    <span class="black-text">{{ $internal_attribute->name }}</span>
                                                                </label>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            @foreach ($internal_attributes as $internal_attribute)
                                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                    <input type="checkbox" class="filled-in" id="internal_attribute" name="internal_attribute[]" value="{{ $internal_attribute->id }}" />
                                                                    <span class="black-text">{{ $internal_attribute->name }}</span>
                                                                </label>
                                                            @endforeach
                                                        @endif
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Atributos Externos&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <ul class="collapsible">
                                            <li class="active">
                                                <div class="collapsible-body">
                                                    <span class="list-order-by-asc-vertical">
                                                        @if (is_array($property->external_attributes))
                                                            @foreach ($external_attributes as $external_attribute)
                                                                @if (in_array($external_attribute->id, $property->external_attributes))
                                                                    <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                        <input type="checkbox" class="filled-in" id="external_attributes" name="external_attributes[]" value="{{ $external_attribute->id }}" checked="checked" />
                                                                        <span class="black-text">{{ $external_attribute->name }}</span>
                                                                    </label>
                                                                @else
                                                                    <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                        <input type="checkbox" class="filled-in" id="external_attributes" name="external_attributes[]" value="{{ $external_attribute->id }}" />
                                                                        <span class="black-text">{{ $external_attribute->name }}</span>
                                                                    </label>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            @foreach ($external_attributes as $external_attribute)
                                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                    <input type="checkbox" class="filled-in" id="external_attribute" name="external_attribute[]" value="{{ $external_attribute->id }}" />
                                                                    <span class="black-text">{{ $external_attribute->name }}</span>
                                                                </label>
                                                            @endforeach
                                                        @endif
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Atributos del Sector&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <ul class="collapsible">
                                            <li class="active">
                                                <div class="collapsible-body">
                                                    <span class="list-order-by-asc-vertical">
                                                        @if (is_array($property->industry_attributes))
                                                            @foreach ($industry_attributes as $industry_attribute)
                                                                @if (in_array($industry_attribute->id, $property->industry_attributes))
                                                                    <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                        <input type="checkbox" class="filled-in" id="industry_attributes" name="industry_attributes[]" value="{{ $industry_attribute->id }}" checked="checked" />
                                                                        <span class="black-text">{{ $industry_attribute->name }}</span>
                                                                    </label>
                                                                @else
                                                                    <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                        <input type="checkbox" class="filled-in" id="industry_attributes" name="industry_attributes[]" value="{{ $industry_attribute->id }}" />
                                                                        <span class="black-text">{{ $industry_attribute->name }}</span>
                                                                    </label>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            @foreach ($industry_attributes as $industry_attribute)
                                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                    <input type="checkbox" class="filled-in" id="industry_attribute" name="industry_attribute[]" value="{{ $industry_attribute->id }}" />
                                                                    <span class="black-text">{{ $industry_attribute->name }}</span>
                                                                </label>
                                                            @endforeach
                                                        @endif
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Entidades Cercanas&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <ul class="collapsible">
                                            <li class="active">
                                                <div class="collapsible-body">
                                                    <span class="list-order-by-asc-vertical">
                                                        @if (is_array($property->entities))
                                                            @foreach ($entities as $entity)
                                                                @if (in_array($entity->id, $property->entities))
                                                                    <label class="col s12 m10 l6 listOrderByAscVertical">
                                                                        <input type="checkbox" class="filled-in" id="entities" name="entities[]" value="{{ $entity->id }}" checked="checked" />
                                                                        <span class="black-text">{{ $entity->name }}</span>
                                                                    </label>
                                                                @else
                                                                    <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                        <input type="checkbox" class="filled-in" id="entities" name="entities[]" value="{{ $entity->id }}" />
                                                                        <span class="black-text">{{ $entity->name }}</span>
                                                                    </label>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            @foreach ($entities as $entity)
                                                                <label class="col s12 m10 l4 listOrderByAscVertical">
                                                                    <input type="checkbox" class="filled-in" id="entities" name="entities[]" value="{{ $entity->id }}" />
                                                                    <span class="black-text">{{ $entity->name }}</span>
                                                                </label>
                                                            @endforeach
                                                        @endif
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Documentos del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>Cargar</span>
                                            <input type="file" id="main_document" name="main_document" value="{{ $property->main_document }}" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" data-default-file=".txt, .doc, .docx, .xls, .xlsx, .pdf" />
                                            <label for="main_document" class="text-white">Documento Principal</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('main_document'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('main_document') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>Cargar más</span>
                                            <input type="file" id="documents" name="documents[]" value="{{ strval($property->documents) }}" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" data-default-file=".txt,.doc,.docx,.xls,.xlsx,.pdf" multiple />
                                            <label for="documents" class="text-white">Documentos</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('documents'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('documents') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Fotos del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>Cargar</span>
                                            <input type="file" id="main_photo" name="main_photo" value="{{ $property->main_photo }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                            <label for="main_photo" class="text-white">Foto Principal</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('main_photo'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('main_photo') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>Cargar más</span>
                                            <input type="file" id="photos" name="photos[]" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" multiple />
                                            <label for="photos" class="text-white">Fotos</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('photos'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('photos') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Planos del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>Cargar</span>
                                            <input type="file" id="main_plan" name="main_plan" value="{{ $property->main_plan }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                            <label for="main_plan" class="text-white">Plano Principal</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('main_plan'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('main_plan') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="file-field input-field col s12 m10 l3">
                                        <div class="btn">
                                            <span>Cargar más</span>
                                            <input type="file" id="plans" name="plans[]" value="{{ strval($property->plans) }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" multiple />
                                            <label for="plans" class="text-white">Planos</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('plans'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('plans') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Videos del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>Cargar</span>
                                        <input type="file" id="main_video" name="main_video" value="{{ $property->main_video }}" accept="video/*" data-default-file=".mp4,.avi,.mpg,.mpeg,.mkv,.flv,.mov,.wmv,.h.264,.xvid,.rm,.webm" />
                                        <label for="main_video" class="text-white">Video Principal</label>
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                    </div>
                                    @if ($errors->has('main_video'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('main_video') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>Cargar más</span>
                                        <input type="file" id="videos" name="videos[]" value="{{ strval($property->videos) }}" accept="video/*" data-default-file=".mp4,.avi,.mkv,.flv,.mov,.wmv,.h.264,.xvid,.rm" multiple />
                                        <label for="videos" class="text-white">Videos</label>
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                    </div>
                                    @if ($errors->has('videos'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('videos') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="input-field col s12 m10 l2">
                                    <input id="link_facebook" type="text" name="link_facebook" value="{{ $property->link_facebook }}">
                                    <label for="link_facebook">Link Facebook</label>
                                    @if ($errors->has('link_facebook'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('link_facebook') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="input-field col s12 m10 l2">
                                    <input id="link_youtube" type="text" name="link_youtube" value="{{ $property->link_youtube }}">
                                    <label for="link_youtube">Link Youtube</label>
                                    @if ($errors->has('link_youtube'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('link_youtube') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Audios del Inmueble&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>Cargar</span>
                                        <input type="file" id="main_audio" name="main_audio" value="{{ $property->main_audio }}" accept="audio/*" data-default-file=".mp3,.wav,.aiff,.pcm,.flac,.alac,.wma,.ogg,.m4a" />
                                        <label for="main_audio" class="text-white">Audio Principal</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                        </div>
                                    @if ($errors->has('main_audio'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('main_audio') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="file-field input-field col s12 m10 l3">
                                    <div class="btn">
                                        <span>Cargar más</span>
                                        <input type="file" id="audios" name="audios[]" value="{{ strval($property->audios) }}" accept="audio/*" data-default-file=".mp3,.wav,.aiff,.pcm,.flac,.alac,.wma,.ogg,.m4a" multiple />
                                        <label for="audios" class="text-white">Audios</label>
                                    </div>
                                    <div class="file-path-wrapper">
                                        <input class="file-path validate" type="text">
                                    </div>
                                    @if ($errors->has('audios'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('audios') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </fieldset>

                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Datos de Personas&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="agent_id" name="agent_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($agents as $agent)
                                                @if($property->agent_id == $agent->id)
                                                    <option value="{{ $agent->id }}" selected>{{ $agent->fullname.' - '.$agent->document }}</option>
                                                @else
                                                    <option value="{{ $agent->id }}">{{ $agent->fullname.' - '.$agent->document }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="agent_id">Agente del Inmueble<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('agent_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('agent_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="referer_id" name="referer_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($referers as $referer)
                                                @if($property->referer_id == $referer->id)
                                                    <option value="{{ $referer->id }}" selected>{{ $referer->fullname.' - '.$referer->document }}</option>
                                                @else
                                                    <option value="{{ $referer->id }}">{{ $referer->fullname.' - '.$referer->document }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="referer_id">Referente del Inmueble<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('referer_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('referer_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="owner_id" name="owner_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($owners as $owner)
                                                @if($property->owner_id == $owner->id)
                                                <option value="{{ $owner->id }}" selected>{{ $owner->fullname.' - '.$owner->document }}</option>
                                                @else
                                                    <option value="{{ $owner->id }}">{{ $owner->fullname.' - '.$owner->document }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="owner_id">Propietario del Inmueble</label>
                                        @if ($errors->has('owner_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('owner_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="tenant_id" name="tenant_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($tenants as $tenant)
                                                @if($property->tenant_id == $tenant->id)
                                                <option value="{{ $tenant->id }}" selected>{{ $tenant->fullname.' - '.$tenant->document }}</option>
                                                @else
                                                    <option value="{{ $tenant->id }}">{{ $tenant->fullname.' - '.$tenant->document }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="tenant_id">Arrendatario del Inmueble</label>
                                        @if ($errors->has('tenant_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('tenant_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="debtor_id" name="debtor_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($debtors as $debtor)
                                                @if($property->debtor_id == $debtor->id)
                                                <option value="{{ $debtor->id }}" selected>{{ $debtor->fullname.' - '.$debtor->document }}</option>
                                                @else
                                                    <option value="{{ $debtor->id }}">{{ $debtor->fullname.' - '.$debtor->document }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="debtor_id">Deudor del Inmueble</label>
                                        @if ($errors->has('debtor_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('debtor_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </fieldset>

                            <div class="row">
                                <div class="input-field col s12 m10 l12">
                                    <button class="btn waves-effect black waves-light right" type="submit">Editar</button>
                                </div>
                            </div>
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
    <script type="text/javascript" src="{{ asset('inspections/inspections.js') }}"></script>
    <script type="text/javascript" src="{{ asset('neighborhoods/neighborhoods.js') }}"></script>
    <script type="text/javascript" charset="utf8">
        $(function() {
            $('input#description, textarea#description').characterCounter();
            $('input#inventory, textarea#inventory').characterCounter();
            $('input#requirements, textarea#requirements').characterCounter();
            $('input#private_notes, textarea#private_notes').characterCounter();
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
        });
    </script>
@endsection
