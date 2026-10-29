@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Usuarios')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.show', $user) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    @if(auth()->check() && Auth::user()->has_role(config('app.administrador_role')))
    <li tabindex="3"><a class="red-text text-darken-2" href="javascript::void(0)" onclick="enviar_formulario()">Eliminar</a></li>
    @endif
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.user.update', $user) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de usuario ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_people_id" name="type_people_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_peoples as $type_people)
                                                @if($type_people->id == $user->type_people_id)
                                                <option value="{{ $type_people->id }}" selected>{{ $type_people->name }}</option>
                                                @else
                                                <option value="{{ $type_people->id }}">{{ $type_people->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_people_id">{{ __('Tipo Persona') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_people_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_people_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="phone" type="number" name="phone" value="{{ $user->phone }}">
                                        <label for="phone">Celular&nbsp;Particular<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('phone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('phone') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Es&nbsp;WhatsApp <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($user->is_whatsapp == 'Si') checked='checked' @endif class="with-gap" id="is_whatsapp" name="is_whatsapp" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($user->is_whatsapp == 'No') checked='checked' @endif class="with-gap" id="is_whatsapp" name="is_whatsapp" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('is_whatsapp'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('is_whatsapp') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="phone_two" type="number" name="phone_two" value="{{ $user->phone_two }}">
                                        <label for="phone_two">Celular&nbsp;Corporativo</label>
                                        @if ($errors->has('phone_two'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('phone_two') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Es&nbsp;WhatsApp<br />
                                            <label>
                                                <input type="radio" @if($user->is_whatsapp_two == 'Si') checked='checked' @endif class="with-gap" id="is_whatsapp_two" name="is_whatsapp_two" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($user->is_whatsapp_two == 'No') checked='checked' @endif class="with-gap" id="is_whatsapp_two" name="is_whatsapp_two" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('is_whatsapp_two'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('is_whatsapp_two') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="email" type="email" name="email" value="{{ $user->email }}">
                                        <label for="email">{{ __('Email Particular') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="email_two" type="email" name="email_two" value="{{ $user->email_two }}">
                                        <label for="email_two">Email&nbsp;Corporativo</label>
                                        @if ($errors->has('email_two'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('email_two') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="currency_id" name="currency_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($currencies as $currency)
                                                @if($user->currency_id == $currency->id)
                                                    <option value="{{ $currency->id }}" selected>{{ $currency->name }}</option>
                                                @else
                                                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="currency_id">Moneda del Usuario</label>
                                        @if ($errors->has('currency_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('currency_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="bank_account_id" name="bank_account_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($bank_accounts as $bank_account)
                                                @if($user->bank_account_id == $bank_account->id)
                                                    <option value="{{ $bank_account->id }}" selected>{{ $bank_account->bank_account_number }}</option>
                                                @else
                                                    <option value="{{ $bank_account->id }}">{{ $bank_account->bank_account_number }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="bank_account_id">Cuenta Bancaria</label>
                                        @if ($errors->has('bank_account_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('bank_account_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Vivo <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($user->alive == 'Si') checked='checked' @endif class="with-gap" id="alive" name="alive" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($user->alive == 'No') checked='checked' @endif class="with-gap" id="alive" name="alive" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('alive'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('alive') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </fieldset>
                            <p>&nbsp;</p>
                            <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Información básica ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ $user->name }}">
                                        <label for="name">{{ __('Nombres *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="last_name" type="text" name="last_name" value="{{ $user->last_name }}">
                                        <label for="last_name">{{ __('Apellidos *') }}</label>
                                        @if ($errors->has('last_name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('last_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="datepicker" type="date" class="datepicker" name="dob" max="10" value="{{ (($user->dob == NULL)? '0000-00-00' : $user->dob->format('Y-m-d')) }}">
                                        <label for="dob">{{ __('Fecha Nacimiento *') }}</label>
                                        @if ($errors->has('dob'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('dob') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="gender_id" name="gender_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($genders as $gender)
                                                @if($gender->id == $user->gender_id)
                                                <option value="{{ $gender->id }}" selected>{{ $gender->name }}</option>
                                                @else
                                                <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="gender_id">{{ __('Género *') }}</label>
                                        @if ($errors->has('gender_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('gender_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_document_id" name="type_document_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach ($type_documents as $type_document)
                                                @if($type_document->id == $user->type_document_id)
                                                <option value="{{ $type_document->id }}" selected>{{ $type_document->name }}</option>
                                                @else
                                                <option value="{{ $type_document->id }}">{{ $type_document->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_document_id">{{ __('Tipo Documento *') }}</label>
                                        @if ($errors->has('type_document_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_document_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="document" type="number" name="document" value="{{ $user->document }}">
                                        <label for="document">{{ __('Número Documento *') }}</label>
                                        @if ($errors->has('document'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('document') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_id" name="country_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($countries as $country)
                                                @if($country->country_code == $user->country_id)
                                                <option value="{{ $country->country_code }}" selected>{{ $country->country_name }}</option>
                                                @else
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="country_id">{{ __('País Domicilio *') }}</label>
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
                                                @if($state->state_code == $user->state_id)
                                                <option value="{{ $state->state_code }}" selected>{{ $state->state_name }}</option>
                                                @else
                                                <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="state_id">{{ __('Departamento Domicilio *') }}</label>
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
                                                @if($city->city_code === $user->city_id)
                                                <option value="{{ $city->city_code }}" selected>{{ $city->city_name }}</option>
                                                @else
                                                <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="city_id">{{ __('Ciudad Domicilio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('city_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('city_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_direction_id" name="type_direction_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach ($type_directions as $type_direction)
                                                @if($type_direction->id == $user->type_direction_id)
                                                <option value="{{ $type_direction->id }}" selected>{{ $type_direction->name }}</option>
                                                @else
                                                <option value="{{ $type_direction->id }}">{{ $type_direction->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_direction_id">{{ __('Tipo Dirección *') }}</label>
                                        @if ($errors->has('type_direction_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_direction_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="complement" type="text" name="complement" value="{{ $user->complement }}">
                                        <label for="complement">{{ __('Complemento') }}</label>
                                        @if ($errors->has('complement'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('complement') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="numeral" type="text" name="numeral" value="{{ $user->numeral }}">
                                        <label for="numeral">{{ __(' # ') }}</label>
                                        @if ($errors->has('numeral'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('numeral') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="stripe" type="text" name="stripe" value="{{ $user->stripe }}">
                                        <label for="stripe">{{ __(' - ') }}</label>
                                        @if ($errors->has('stripe'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('stripe') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="neighborhood_id" name="neighborhood_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($neighborhoods as $neighborhood)
                                                @if($neighborhood->id == $user->neighborhood_id)
                                                <option value="{{ $neighborhood->id }}" selected>{{ $neighborhood->neighborhood_name }}</option>
                                                @else
                                                <option value="{{ $neighborhood->id }}">{{ $neighborhood->neighborhood_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="neighborhood_id">{{ __('Barrio *') }}</label>
                                        @if ($errors->has('neighborhood_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('neighborhood_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="additional" type="text" name="additional" value="{{ $user->additional }}">
                                        <label for="additional">{{ __('Adicional') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('additional'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('additional') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="zipcode" type="number" name="zipcode" value="{{ $user->zipcode }}">
                                        <label for="zipcode">{{ __('Código Postal') }}</label>
                                        @if ($errors->has('zipcode'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('zipcode') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ $user->description }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Tu mejor frase') }}</label><br /><br />
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l2">
                                        <div class="btn">
                                            <span>{{ __('Cambiar') }}</span>
                                            <input type="file" id="photo" name="photo" value="{{ $user->photo }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                            <label for="photo" class="text-white">{{ __('Foto') }}</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('photo'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('photo') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>Activo <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($user->active == 'Si') checked='checked' @endif class="with-gap" id="active" name="active" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($user->active == 'No') checked='checked' @endif class="with-gap" id="active" name="active" value="No">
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
                                    <div class="input-field col s12 m10 l2">
                                        <label>{{ __('Foto Cargada') }}</label><br /><br />
                                        <div class="display-flex media">
                                            <a href="javascript:void(0);" class="avatar">
                                                @if ($user->photo != NULL)
                                                    <img src="{{ url('images/users/photos/'.$user->photo) }}" class="img-responsive" data-caption="{{ $user->fullname }}" alt="{{ $user->fullname }}" title="{{ $user->fullname }}" style="width:auto; height:250px;"  />
                                                @else
                                                    <img src="{{ url('images/users/photos/photo_default.jpg') }}" class="img-responsive" data-caption="{{ $user->fullname }}" alt="{{ $user->fullname }}" title="{{ $user->fullname }}" style="width:auto; height:250px;"  />
                                                @endif
                                            </a>
                                        </div>
                                    </div>

                                    <div class="input-field col s12 m10 l6">
                                        <label>{{ __('Código de Barras') }}</label><br /><br />
                                        <div class="display-flex media">
                                            <a href="javascript:void(0);" class="avatar">
                                                @if ($user->barcode != NULL)
                                                    <img src="{{ url('images/users/barcodes/'.$user->barcode) }}" class="img-responsive" data-caption="{{ $user->barcode }}" alt="{{ $user->barcode }}" title="{{ $user->barcode }}" style="width:auto; height:20px;"  />
                                                @else
                                                    <img src="{{ url('images/users/barcodes/photo_default.jpg') }}" class="img-responsive" data-caption="{{ $user->barcode }}" alt="{{ $user->barcode }}" title="{{ $user->barcode }}" style="width:auto; height:20px;"  />
                                                @endif
                                            </a>
                                        </div>
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <label>{{ __('Código QR') }}</label><br /><br />
                                        <div class="display-flex media">
                                            <a href="javascript:void(0);" class="avatar">
                                                @if ($user->qrcode != NULL)
                                                    <img src="{{ url('images/users/qrcodes/'.$user->qrcode) }}" class="img-responsive" data-caption="{{ $user->qrcode }}" alt="{{ $user->qrcode }}" title="{{ $user->qrcode }}" style="width:auto; height:250px;"  />
                                                @else
                                                    <img src="{{ url('images/users/qrcodes/photo_default.jpg') }}" class="img-responsive" data-caption="{{ $user->qrcode }}" alt="{{ $user->qrcode }}" title="{{ $user->qrcode }}" style="width:auto; height:250px;"  />
                                                @endif
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field right col s12 m10 l8">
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
@endsection

@section('foot')
    <script>
        
    </script>

    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('states/states.js') }}"></script>
    <script type="text/javascript" src="{{ asset('cities/cities.js') }}"></script>
    <script type="text/javascript">
    $(function(){
        $(".select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
        $('.datepicker').datepicker({
            container: '#dob',
            firstDay: true,
            autoClose: false,
            isOpen: true,
            format: 'dd/mm/yyyy',
            i18n: {
                monthsFull: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                monthsShort: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                weekdays: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                weekdaysFull: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                weekdaysShort: ["Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                weekdaysAbbrev: ["D","L", "M", "M", "J", "V", "S"],
                selectMonths: true,
                selectYears: 100,
                cancel: 'Cancelar',
                done: 'OK',
                today: 'Hoy',
                clear: 'Limpiar',
                close: 'Ok',
                labelMonthNext: 'Siguiente mes',
                labelMonthPrev: 'Mes anterior',
                labelMonthSelect: 'Seleccionar mes',
                labelYearSelect: 'Seleccionar año',
                formatSubmit: 'yyyy-mm-dd'
            }

        });
    });
    </script>
@endsection
