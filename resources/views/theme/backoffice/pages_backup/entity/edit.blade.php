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
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.show', $entity) }}">Mostrar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.export') }}">Exportar</a></li>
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
                        <form class="row" method="post" action="{{ route('backoffice.entity.update', $entity) }}">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Entidad ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ $entity->name }}">
                                        <label for="name">{{ __('Entidad *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_code" name="country_code" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($countries as $country)
                                                @if($country->country_code == $entity->country_code)
                                                <option value="{{ $country->country_code }}" selected>{{ $country->country_name }}</option>
                                                @else
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="country">{{ __('País *') }}</label>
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
                                                @if($state->state_code == $entity->state_code)
                                                <option value="{{ $state->state_code }}" selected>{{ $state->state_name }}</option>
                                                @else
                                                <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="state">{{ __('Departamento *') }}</label>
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
                                                @if($city->city_code == $entity->city_code)
                                                <option value="{{ $city->city_code }}" selected>{{ $city->city_name }}</option>
                                                @else
                                                <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="city">{{ __('Ciudad *') }}</label>
                                        @if ($errors->has('city_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('city_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="address" name="address" class="materialize-textarea" cols="500" data-length="500">{{ $entity->address }}</textarea>
                                        <label for="address">{{ __('Dirección') }}</label>
                                        @if ($errors->has('address'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('address') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="phone" type="text" name="phone" value="{{ $entity->phone }}">
                                        <label for="phone">{{ __('Teléfono') }}</label>
                                        @if ($errors->has('phone'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('phone') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="url" type="text" name="url" value="{{ $entity->url }}">
                                        <label for="url">{{ __('Sitio Web') }}</label>
                                        @if ($errors->has('url'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('url') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="email" type="text" name="email" value="{{ $entity->email }}">
                                        <label for="email">{{ __('Email') }}</label>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="latitude" type="text" name="latitude" value="{{ $entity->latitude }}">
                                        <label for="latitude">{{ __('Latitud *') }}</label>
                                        @if ($errors->has('latitude'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('latitude') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="length" type="text" name="length" value="{{ $entity->length }}">
                                        <label for="length">{{ __('Longitud *') }}</label>
                                        @if ($errors->has('length'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('length') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="map_link" type="text" name="map_link" value="{{ $entity->map_link }}">
                                        <label for="map_link">{{ __('Link Mapa') }}</label>
                                        @if ($errors->has('map_link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_link') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="map_code" name="map_code" class="materialize-textarea" cols="500" data-length="2000">{{ $entity->map_code }}</textarea>
                                        <label for="map_code">{{ __('Código Mapa') }}</label>
                                        @if ($errors->has('map_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <textarea id="description" name="description" class="materialize-textarea" cols="500" data-length="200">{{ $entity->description }}</textarea>
                                        <label for="description">{{ __('Descripción') }}</label>
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="file-field input-field col s12 m10 l2">
                                    <div class="btn">
                                        <label for="logo" class="text-white">{{ __('Cargar') }}</label>
                                        <span>{{ __('Logo') }}</span>
                                        <input type="file" id="logo" name="logo" value="{{ $entity->logo }}" accept="image/*" data-default-file=".jpg,.jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp,.avif" />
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

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <input type="hidden" id="entity_code" name="entity_code" value="{{ $entity->entity_code }}" />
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

<form method="post" action="{{ route('backoffice.entity.destroy', $entity) }}" name="delete_form">
	{{ csrf_field() }}
	{{ method_field('DELETE') }}
</form>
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

        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este entidad?",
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
