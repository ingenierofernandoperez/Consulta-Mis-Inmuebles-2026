@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Complejos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.complex.index') }}" style="color:black;">Complejos</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.show', $complex) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.complex.export') }}">Exportar</a></li>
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
                        <form class="row" method="post" action="{{ route('backoffice.complex.update', $complex) }}">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Complejo ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_code" name="country_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($countries as $country)
                                                @if($country->country_code == $complex->country_code)
                                                <option value="{{ $country->country_code }}" selected>{{ $country->country_name }}</option>
                                                @else
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                                @endif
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
                                            @foreach($states as $state)
                                                @if($state->state_code == $complex->state_code)
                                                <option value="{{ $state->state_code }}" selected>{{ $state->state_name }}</option>
                                                @else
                                                <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                                @endif
                                            @endforeach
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
                                            @foreach($cities as $city)
                                                @if($city->city_code == $complex->city_code)
                                                <option value="{{ $city->city_code }}" selected>{{ $city->city_name }}</option>
                                                @else
                                                <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="city_code">{{ __('Ciudad') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('city_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('city_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="neighborhood_code" name="neighborhood_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($neighborhoods as $neighborhood)
                                                @if($neighborhood->neighborhood_code == $complex->neighborhood_code)
                                                <option value="{{ $neighborhood->neighborhood_code }}" selected>{{ $neighborhood->neighborhood_name }}</option>
                                                @else
                                                <option value="{{ $neighborhood->neighborhood_code }}">{{ $neighborhood->neighborhood_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="neighborhood_code">{{ __('Barrio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('neighborhood_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('neighborhood_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_complex_id" name="type_complex_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_complexes as $type_complex)
                                                @if($type_complex->id == $complex->type_complex_id)
                                                <option value="{{ $type_complex->id }}" selected>{{ $type_complex->name }}</option>
                                                @else
                                                <option value="{{ $type_complex->id }}">{{ $type_complex->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_complex_id">{{ __('Tipo Complejo') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_complex_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_complex_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="complex_name" type="text" name="complex_name" value="{{ $complex->complex_name }}">
                                        <label for="complex_name">{{ __('Nombre Complejo') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('complex_name'))
                                            <span class="invalid-feedback" complex="alert">
                                                <strong style="color:red;">{{ $errors->first('complex_name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="complex_code" type="text" name="complex_code" disabled readonly value="{{ $complex->complex_code }}">
                                        <label for="complex_code">{{ __('Código') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('complex_code'))
                                            <span class="invalid-feedback" complex="alert">
                                                <strong style="color:red;">{{ $errors->first('complex_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <span>{{ __('Activo') }} <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" @if($complex->active == 'Si') checked='checked' @endif class="with-gap" id="active" name="active" value="Si">
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" @if($complex->active == 'No') checked='checked' @endif class="with-gap" id="active" name="active" value="No">
                                                <span>No</span>
                                            </label>
                                        </span>
                                        @if ($errors->has('active'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Descripción') }}</label><br /><br />
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ $complex->description }}</textarea>
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
		              	        </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Editar</button>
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
<form method="post" action="{{ route('backoffice.complex.destroy', $complex) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
@endsection

@section('foot')
    <script>
        
    </script>

    <script type="text/javascript" src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/backoffice/js/scripts/form-select2.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('states/states.js') }}"></script>
    <script type="text/javascript" src="{{ asset('cities/cities.js') }}"></script>
    <script type="text/javascript" src="{{ asset('inspections/inspections.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
        });

        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este barrio?",
                text: "Esta acción no se puede deshacer",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                cancelButtonText: "No, cancelar",
            }).then((result) => {
                if(result.value) {
                    document.delete_form.submit();
                }else{
                    swal(
                        'Operación cancelada',
                        'Registro no eliminado',
                        'error'
                    )
                }
            });
        }
        </script>
@endsection
