@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Banners')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/pages/form-select2.min.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}"
            style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.banner.index') }}" style="color:black;">Banners</a></li>
    <li class="breadcrumb-item active">Editar Banner</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.create') }}">Ingresar</a></li>
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.banner.index') }}">Listar</a></li>
@endsection

@section('content')
    <div class="section">
        <div class="card">
            <div class="card-content">
                <div class="row">
                    <div class="col s12">
                        <form method="POST" action="{{ route('backoffice.banner.update', $banner) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <fieldset>
                                <legend><strong>Editar datos del Banner: {{ $banner->name }}</strong></legend>

                                <div class="row">
                                    <div class="input-field col s12 m6">
                                        <input id="name" type="text" name="name"
                                            value="{{ old('name', $banner->name) }}" required>
                                        <label for="name">Nombre del Banner *</label>
                                        @error('name')
                                            <span class="red-text"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                    <div class="input-field col s12 m6">
                                        <input id="subtitle" type="text" name="subtitle"
                                            value="{{ old('subtitle', $banner->subtitle) }}">
                                        <label for="subtitle">Subtítulo</label>
                                        @error('subtitle')
                                            <span class="red-text"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m4">
                                        <select name="type_banner_id" class="select2 browser-default" required>
                                            <option value="" disabled>Seleccione Tipo de Banner</option>
                                            @foreach ($type_banners as $type)
                                                <option value="{{ $type->id }}"
                                                    {{ old('type_banner_id', $banner->type_banner_id) == $type->id ? 'selected' : '' }}>
                                                    {{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('type_banner_id')
                                            <span class="red-text"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <select id="country_id" name="country_id" class="select2 browser-default" required>
                                            <option value="" disabled>Seleccione País</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->country_code }}"
                                                    {{ (string) old('country_id', $banner->country_id) === (string) $country->country_code || (isset($country->id) && (string) old('country_id', $banner->country_id) === (string) $country->id) ? 'selected' : '' }}>
                                                    {{ $country->country_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <select id="state_id" name="state_id" class="select2 browser-default" required>
                                            <option value="">Seleccione Departamento</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->state_code }}"
                                                    {{ (string) old('state_id', $banner->state_id) === (string) $state->state_code || (string) old('state_id', $banner->state_id) === (string) $state->id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m4">
                                        <select id="city_id" name="city_id" class="select2 browser-default" required>
                                            <option value="">Seleccione Ciudad</option>
                                            @foreach ($cities as $city)
                                                <option value="{{ $city->city_code }}"
                                                    {{ (string) old('city_id', $banner->city_id) === (string) $city->city_code || (string) old('city_id', $banner->city_id) === (string) $city->id ? 'selected' : '' }}>
                                                    {{ $city->city_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="input-field col s12 m8">
                                        <input id="address" type="text" name="address"
                                            value="{{ old('address', $banner->address) }}">
                                        <label for="address">Dirección</label>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m4">
                                        <input id="url" type="text" name="url"
                                            value="{{ old('url', $banner->url) }}">
                                        <label for="url">Sitio Web</label>
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <input id="latitude" type="text" name="latitude"
                                            value="{{ old('latitude', $banner->latitude) }}">
                                        <label for="latitude">Latitud</label>
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <input id="longitude" type="text" name="longitude"
                                            value="{{ old('longitude', $banner->longitude) }}">
                                        <label for="longitude">Longitud</label>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m4">
                                        <input id="phone" type="text" name="phone"
                                            value="{{ old('phone', $banner->phone) }}">
                                        <label for="phone">Teléfono de Contacto</label>
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <input id="email" type="email" name="email"
                                            value="{{ old('email', $banner->email) }}">
                                        <label for="email">Correo Electrónico</label>
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <input id="link" type="text" name="link"
                                            value="{{ old('link', $banner->link) }}">
                                        <label for="link">Enlace de Destino (Link Personalizado)</label>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="input-field col s12 m4">
                                        <input id="link_youtube" type="text" name="link_youtube"
                                            value="{{ old('link_youtube', $banner->link_youtube) }}">
                                        <label for="link_youtube">Link YouTube</label>
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <input id="map_link" type="text" name="map_link"
                                            value="{{ old('map_link', $banner->map_link) }}">
                                        <label for="map_link">Link Mapa</label>
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <span>Activo <strong class="data-forced"> *</strong><br />
                                            <label>
                                                <input type="radio" class="with-gap" id="active_si" name="active" value="Si" {{ old('active', $banner->active) == 'Si' ? 'checked' : '' }}>
                                                <span>Si</span>
                                            </label>
                                            <label>
                                                <input type="radio" class="with-gap" id="active_no" name="active" value="No" {{ old('active', $banner->active) == 'No' ? 'checked' : '' }}>
                                                <span>No</span>
                                            </label>
                                        </span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="map_code" name="map_code" class="ckeditor" cols="50" rows="10">{{ old('map_code', $banner->map_code) }}</textarea>
                                        <label for="map_code" style="font-size: 1rem; color: #9e9e9e;">Código Mapa</label><br /><br />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class=" col s12 m12 l12" style="margin-bottom: 20px;">
                                        <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description', $banner->description) }}</textarea>
                                        <label for="description" style="font-size: 1rem; color: #9e9e9e;">Descripción / Texto publicitario</label><br /><br />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col s12 m4">
                                        <label>Banner Horizontal Actual</label>
                                        @if ($banner->long_banner)
                                            <div class="mb-2">
                                                <img src="{{ asset('images/banners/long_banner/' . $banner->long_banner) }}"
                                                    style="max-width: 100%; height: 100px; object-fit: cover;">
                                            </div>
                                        @endif
                                        <div class="file-field input-field">
                                            <div class="btn"><span>Subir</span><input type="file"
                                                    name="long_banner" accept="image/*,.dng,.DNG"></div>
                                            <div class="file-path-wrapper"><input class="file-path validate"
                                                    type="text" placeholder="Imagen horizontal"></div>
                                        </div>
                                    </div>

                                    <div class="col s12 m4">
                                        <label>Banner Corto Actual</label>
                                        @if ($banner->short_banner)
                                            <div class="mb-2">
                                                <img src="{{ asset('images/banners/short_banner/' . $banner->short_banner) }}"
                                                    style="max-width: 100%; height: 100px; object-fit: cover;">
                                            </div>
                                        @endif
                                        <div class="file-field input-field">
                                            <div class="btn"><span>Subir</span><input type="file"
                                                    name="short_banner" accept="image/*,.dng,.DNG"></div>
                                            <div class="file-path-wrapper"><input class="file-path validate"
                                                    type="text" placeholder="Imagen móvil"></div>
                                        </div>
                                    </div>

                                    <div class="col s12 m4">
                                        <label>PDF Actual</label>
                                        @if ($banner->pdf)
                                            <div class="mb-2">
                                                <a href="{{ asset('archives/banners/pdf/' . $banner->pdf) }}" target="_blank" class="btn-flat"><i class="material-icons left">picture_as_pdf</i> Ver PDF</a>
                                            </div>
                                        @else
                                            <div class="mb-2">
                                                <span class="grey-text">No hay PDF cargado</span>
                                            </div>
                                        @endif
                                        <div class="file-field input-field">
                                            <div class="btn"><span>Subir PDF</span><input type="file"
                                                    name="pdf" accept=".pdf"></div>
                                            <div class="file-path-wrapper"><input class="file-path validate"
                                                    type="text" placeholder="Actualizar PDF"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" style="margin-top: 20px;">
                                    <div class="input-field col s12">
                                        <button class="btn waves-effect waves-light rightblue border-round right"
                                            type="submit">Actualizar Banner</button>
                                        <a href="{{ route('backoffice.banner.index') }}"
                                            class="btn waves-effect waves-light grey left border-round">Cancelar</a>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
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
