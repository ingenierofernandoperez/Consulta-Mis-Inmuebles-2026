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
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.generate') }}">Pdf</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form method="post" action="{{ route('backoffice.user.store') }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de usuario ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="role" name="role" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="role">{{ __('Rol') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('role'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('role') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_people_id" name="type_people_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($type_peoples as $type_people)
                                                <option value="{{ $type_people->id }}">{{ $type_people->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_people_id">{{ __('Tipo Persona') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_people_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('type_people_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="phone" type="number" name="phone" value="{{ old('phone') }}">
                                        <label for="phone">{{ __('Celular') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('phone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('phone') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div id="exclu" class="input-field col s12 m10 l2">
                                        <span>Es&nbsp;WhatsApp <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" class="with-gap" id="is_whatsapp" name="is_whatsapp" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" class="with-gap" id="is_whatsapp" name="is_whatsapp" value="No">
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
                                        <input id="phone_two" type="number" name="phone_two" value="{{ old('phone_two') }}">
                                        <label for="phone_two">Celular&nbsp;Corporativo</label>
                                        @if ($errors->has('phone_two'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('phone_two') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div id="exclu" class="input-field col s12 m10 l2">
                                        <span>Es&nbsp;WhatsApp<br />
                                            <label>
                                                <input type="radio" class="with-gap" id="is_whatsapp_two" name="is_whatsapp_two" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" class="with-gap" id="is_whatsapp_two" name="is_whatsapp_two" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('is_whatsapp_two'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('is_whatsapp_two') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="email_two" type="email" name="email_two" value="{{ old('email_two') }}">
                                        <label for="email_two">Email&nbsp;Corporativo</label>
                                        @if ($errors->has('email_two'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('email_two') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="email" type="email" name="email" value="{{ old('email') }}">
                                        <label for="email">Email&nbsp;Particular<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="password" type="password" name="password">
                                        <label for="password">{{ __('Nueva Contraseña') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('password'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('password') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="password_confirmation" type="password" name="password_confirmation">
                                        <label for="password_confirmation">{{ __('Confirma contraseña') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('password_confirmation'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('password_confirmation') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="currency_id" name="currency_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($currencies as $currency)
                                                <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="currency_id">{{ __('Moneda del Usuario') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('currency_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('currency_id') }}</strong>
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
                                        <input id="name" type="text" name="name" value="{{ old('name') }}">
                                        <label for="name">{{ __('Nombres') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}">
                                        <label for="last_name">{{ __('Apellidos') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('last_name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('last_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="dob" type="date" class="datepicker" name="dob" value="{{ old('dob') }}" />
                                        <label for="dob">{{ __('Fecha Nacimiento') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('dob'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('dob') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="gender_id" name="gender_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($genders as $gender)
                                                <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="gender_id">{{ __('Género') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('gender_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('gender_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_document_id" name="type_document_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($type_documents as $type_document)
                                                <option value="{{ $type_document->id }}">{{ $type_document->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_document_id">{{ __('Tipo Documento') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_document_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('type_document_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="document" type="number" name="document" value="{{ old('document') }}">
                                        <label for="document">{{ __('Número Documento') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('document'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('document') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_id" name="country_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="country_id">{{ __('País Domicilio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('country_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('country_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="state_id" name="state_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                        </select>
                                        <label for="state_id">{{ __('Departamento Domicilio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('state_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('state_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="city_id" name="city_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                        </select>
                                        <label for="city_id">{{ __('Ciudad Domicilio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('city_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('city_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_direction_id" name="type_direction_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($type_directions as $type_direction)
                                                <option value="{{ $type_direction->id }}">{{ $type_direction->name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_direction_id">{{ __('Tipo Dirección') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_direction_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('type_direction_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="complement" type="text" name="complement" value="{{ old('complement') }}">
                                        <label for="complement">{{ __('Complemento') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('complement'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('complement') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="numeral" type="text" name="numeral" value="{{ old('numeral') }}">
                                        <label for="numeral">{{ __(' # ') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('numeral'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('numeral') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l1">
                                        <input id="stripe" type="text" name="stripe" value="{{ old('stripe') }}">
                                        <label for="stripe">{{ __(' - ') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('stripe'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('stripe') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="neighborhood_id" name="neighborhood_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            @foreach($neighborhoods as $neighborhood)
                                                <option value="{{ $neighborhood->id }}">{{ $neighborhood->neighborhood_name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="neighborhood_id">{{ __('Barrio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('neighborhood_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('neighborhood_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="additional" type="text" name="additional" value="{{ old('additional') }}">
                                        <label for="additional">{{ __('Adicional') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('additional'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('additional') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="zipcode" type="number" name="zipcode" value="{{ old('zipcode') }}">
                                        <label for="zipcode">{{ __('Código Postal') }}</label>
                                        @if ($errors->has('zipcode'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('zipcode') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description') }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Tu mejor frase') }}</label><br /><br />
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="active" name="active" class="select2 browser-default">
                                            <option value="" disabled="" selected="">Selecciona</option>
                                            <option value="Si" selected='selected'> {{ __('Si') }}</option>
                                            <option value="No" selected='selected'> {{ __('No') }}</option>
                                        </select>
                                    <label for="active">{{ __('Activo') }}<strong class="data-forced"> *</strong></label>
                                    @if ($errors->has('active'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                        </span>
                                    @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l2">
                                        <div class="btn">
                                            <span>{{ __('Cargar') }}</span>
                                            <input type="file" id="photo" name="photo" value="{{ old('photo') }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                            <label for="photo" class="text-white">{{ __('Foto') }}</label>
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                        </div>
                                        @if ($errors->has('photo'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong class="text-red">{{ $errors->first('photo') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field right col s12 m10 l8">
                                        <input type="hidden" id="online" name="online" value="0">
                                        <button class="btn waves-effect waves-light right" type="submit">Ingresar</button>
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
    <script type="text/javascript" src="{{ asset('neighborhoods/neighborhoods.js') }}"></script>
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
