@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Servicios')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.service.index') }}" style="color:black;">Servicios</a></li>
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.service.restore') }}" enctype="multipart/form-data">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'add_circle_outline',
        'title' => 'Registrar Nuevo Servicio',
        'subtitle' => 'Agrega imagen, categoría, descripción comercial y tarifa del nuevo servicio.',
        'actions' => [
            ['label' => 'Listado de Servicios', 'url' => route('backoffice.service.index'), 'icon' => 'arrow_back'],
        ],
    ])
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.service.store', $service) }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Servicio ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ old('name') }}">
                                        <label for="name">{{ __('Servicio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_service_id" name="type_service_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_services as $type_service)
                                                @if($type_service->id == $service->type_service_id)
                                                <option value="{{ $type_service->id }}" selected>{{ $type_service->name }}</option>
                                                @else
                                                <option value="{{ $type_service->id }}">{{ $type_service->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <label for="type_service_id">{{ __('Tipo de Servicio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_service_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('type_service_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l4">
                                        <div class="btn">
                                            <label for="image" class="text-white">{{ __('Cargar ') }}</label>
                                            <span>{{ __('Imagen') }}</span>
                                            <input type="file" id="image" name="image" value="{{ old('image') }}" accept="image/*" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text" placeholder="Resolución de imagen 1920 x 1080 pixeles">
                                          </div>
                                        @if ($errors->has('image'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('image') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l4">
                                        <div class="btn">
                                            <label for="file" class="text-white">{{ __('Cargar') }}</label>
                                            <span>{{ __('Documento') }}</span>
                                            <input type="file" id="file" name="file" value="{{ old('file') }}" accept="file/*" data-default-file=".pdf" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text" placeholder="Formato de documento en pdf">
                                          </div>
                                        @if ($errors->has('file'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('file') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description') }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Descripción') }}</label><br /><br />
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="sale_price" type="number" name="sale_price" value="{{ old('sale_price') }}" placeholder="($ Número entero)">
                                        <label for="sale_price">{{ __('Precio') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('sale_price'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('sale_price') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="active" name="active" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            <option value="Si" @if($service->active == 'Si') selected='selected' @endif> {{ __('Si') }}</option>
                                            <option value="No" @if($service->active == 'No') selected='selected' @endif> {{ __('No') }}</option>
                                        </select>
                                    <label for="active">{{ __('Activo') }}<strong class="data-forced"> *</strong></label>
                                    @if ($errors->has('active'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                        </span>
                                    @endif
                                    </div>
		              	        </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
                                        <button class="btn waves-effect waves-light right" type="submit">Crear</button>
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
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
        });
    </script>
@endsection
