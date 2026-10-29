@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Entidades')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.entity.index') }}" style="color:black;">Entidades</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.entity.create') }}">Crear</a></li>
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
                                    <div class="input-field col s12 m10 l4">
                                        <input id="name" type="text" name="name" value="{{ $entity->name }}">
                                        <label for="name">{{ __('Entidad *') }}</label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="entity_code" type="text" name="entity_code" value="{{ $entity->entity_code }}">
                                        <label for="entity_code">{{ __('Código *') }}</label>
                                        @if ($errors->has('entity_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('entity_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <select id="country_code" name="country_code">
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
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l4">
                                        <select id="state_code" name="state_code">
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

                                    <div class="input-field col s12 m10 l4">
                                        <select id="city_code" name="city_code">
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

                                    <div class="input-field col s12 m10 l4">
                                        <select id="inspection_code" name="inspection_code">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($inspections as $inspection)
                                                @if($inspection->inspection_code == $entity->inspection_code)
                                                <option value="{{ $inspection->inspection_code }}" selected>{{ $inspection->inspection_name }}</option>
                                                @else
                                                <option value="{{ $inspection->inspection_code }}">{{ $inspection->inspection_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="inspection">{{ __('Corregimiento *') }}</label>
                                        @if ($errors->has('inspection_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('inspection_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l4">
                                        <select id="neighborhood_code" name="neighborhood_code">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($neighborhoods as $neighborhood)
                                                @if($neighborhood->neighborhood_code == $entity->neighborhood_code)
                                                <option value="{{ $neighborhood->neighborhood_code }}" selected>{{ $neighborhood->neighborhood_name }}</option>
                                                @else
                                                <option value="{{ $neighborhood->neighborhood_code }}">{{ $neighborhood->neighborhood_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="neighborhood">{{ __('Barrio *') }}</label>
                                        @if ($errors->has('neighborhood_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('neighborhood_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <textarea id="address" name="address" class="materialize-textarea" cols="500" data-length="500">{{ $entity->address }}</textarea>
                                        <label for="address">{{ __('Dirección') }}</label>
                                        @if ($errors->has('address'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('address') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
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
                                    <div class="input-field col s12 m10 l4">
                                        <input id="url" type="text" name="url" placeholder="https://" value="{{ $entity->url }}">
                                        <label for="url">{{ __('Sitio Web') }}</label>
                                        @if ($errors->has('url'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('url') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="latitude" type="text" name="latitude" value="{{ $entity->latitude }}">
                                        <label for="latitude">{{ __('Latitud *') }}</label>
                                        @if ($errors->has('latitude'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('latitude') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="length" type="text" name="length" value="{{ $entity->length }}">
                                        <label for="length">{{ __('Longitud *') }}</label>
                                        @if ($errors->has('length'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('length') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l4">
                                        <textarea id="map_code" name="map_code" class="materialize-textarea" cols="500" data-length="2000">{{ $entity->map_code }}</textarea>
                                        <label for="map_code">{{ __('Código Mapa') }}</label>
                                        @if ($errors->has('map_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <input id="map_link" type="text" name="map_link" placeholder="https://" value="{{ $entity->map_link }}">
                                        <label for="map_link">{{ __('Link Mapa') }}</label>
                                        @if ($errors->has('map_link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_link') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l4">
                                        <textarea id="description" name="description" class="materialize-textarea" cols="500" data-length="200">{{ $entity->description }}</textarea>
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
    <script type="text/javascript" src="{{ asset('states/states.js') }}"></script>
    <script type="text/javascript" src="{{ asset('cities/cities.js') }}"></script>
    <script type="text/javascript" src="{{ asset('inspections/inspections.js') }}"></script>
    <script type="text/javascript" src="{{ asset('neighborhoods/neighborhoods.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $('input#address, textarea#address').characterCounter();
            $('input#description, textarea#description').characterCounter();
            $('input#map_code, textarea#map_code').characterCounter();
        });
    </script>
    <script type="text/javascript">
        function enviar_formulario()
        {
            swal({
                title: "Deseas eliminar este categoría?",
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
