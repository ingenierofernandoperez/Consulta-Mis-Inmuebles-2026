@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Banners')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.banner.index') }}" style="color:black;">Banners</a></li>
    <li class="breadcrumb-item active">Ingresar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.import') }}">Importar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.export') }}">Exportar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.restore') }}" enctype="multipart/form-data">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
	<div id="basic-form" class="section">
		<div class="row">
			<div class="col s12 m12 l12">
				<div class="card">
					<div class="card-content">
                        <form class="row" method="post" action="{{ route('backoffice.banner.store') }}" enctype="multipart/form-data">
                            {{ csrf_field() }}
						    <fieldset class="border p-2">
                                <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;{{ __(' Datos de Banner ') }}&nbsp;&nbsp;&nbsp;</h6></legend>
                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="name" type="text" name="name" value="{{ old('name') }}">
                                        <label for="name">{{ __('Título') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle') }}">
                                        <label for="subtitle">{{ __('Subtítulo') }}</label>
                                        @if ($errors->has('subtitle'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('subtitle') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="type_banner_id" name="type_banner_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($type_banners as $type_banner)
                                                <option value="{{ $type_banner->id }}">{{ $type_banner->name.' '.$type_banner->width.' x '.$type_banner->height }}</option>
                                            @endforeach
                                        </select>
                                        <label for="type_banner_id">{{ __('Tipo Banner') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('type_banner_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('type_banner_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="country_id" name="country_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
                                            @foreach($countries as $country)
                                                <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                            @endforeach
                                        </select>
                                        <label for="country_id">{{ __('País') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('country_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red !important;">{{ $errors->first('country_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <select id="state_id" name="state_id" class="select2 browser-default">
                                            <option value="" disabled="" selected="">{{ __('Selecciona') }}</option>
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
                                        </select>
                                        <label for="city_id">{{ __('Ciudad') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('city_id'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('city_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="address" name="address" class="ckeditor" cols="50" rows="10">{{ old('address') }}</textarea>
                                        <label for="address" style="font-size: 1rem; color: #9e9e9e;">{{ __('Dirección') }}</label><br /><br />
                                        @if ($errors->has('address'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('address') }}</strong>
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
                                        <input id="email" type="text" name="email" value="{{ old('email') }}">
                                        <label for="email">{{ __('Email') }}</label>
                                        @if ($errors->has('email'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('email') }}</strong>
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
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description') }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">{{ __('Descripción') }}</label><br /><br />
                                        @if ($errors->has('description'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('description') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l2">
                                        <input id="link" type="text" name="link" value="{{ old('link') }}">
                                        <label for="link">{{ __('Link Personalizado') }}</label>
                                        @if ($errors->has('link'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('link') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="input-field col s12 m10 l2">
                                        <input id="link_youtube" type="text" name="link_youtube" value="{{ old('link_youtube') }}">
                                        <label for="link_youtube">{{ __('Link YouTube') }}</label>
                                        @if ($errors->has('link_youtube'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('link_youtube') }}</strong>
                                            </span>
                                        @endif
                                    </div>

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
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="map_code" name="map_code" class="ckeditor" cols="50" rows="10">{{ old('map_code') }}</textarea>
                                        <label for="map_code" style="font-size: 1rem; color: #9e9e9e;">Código Mapa</label><br /><br />
                                        @if ($errors->has('map_code'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('map_code') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="file-field input-field col s12 m10 l4">
                                        <div class="btn">
                                            <label for="long_banner" class="text-white">{{ __('Banner ') }}</label>
                                            <span>{{ __('Largo') }}</span>
                                            <input type="file" id="long_banner" name="long_banner" value="{{ old('long_banner') }}" accept="image/*,.dng,.DNG" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp,.dng" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('long_banner'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('long_banner') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l4">
                                        <div class="btn">
                                            <label for="short_banner" class="text-white">{{ __('Banner ') }}</label>
                                            <span>{{ __('Corto') }}</span>
                                            <input type="file" id="short_banner" name="short_banner" value="{{ old('short_banner') }}" accept="image/*,.dng,.DNG" data-default-file=".jpeg,.png,.jpg,.gif,.bmp,.svg,.webp,.tiff,.wbmp,.dng" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('short_banner'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('short_banner') }}</strong>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="file-field input-field col s12 m10 l4">
                                        <div class="btn">
                                            <label for="pdf" class="text-white">{{ __('Pdf ') }}</label>
                                            <span>{{ __('Archivo') }}</span>
                                            <input type="file" id="pdf" name="pdf" value="{{ old('pdf') }}" accept="file/*" data-default-file=".pdf" />
                                          </div>
                                          <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text">
                                          </div>
                                        @if ($errors->has('pdf'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong style="color:red;">{{ $errors->first('pdf') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m10 l12">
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
    <script type="text/javascript">
        $(function() {
            $(".select2").select2({
                dropdownAutoWidth: true,
                width: '100%'
            });
        });
    </script>
@endsection
