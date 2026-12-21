@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Publicaciones de Inmuebles')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/vendors/select2/select2-materialize.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.publication.index') }}" style="color:black;">Publicaciones</a></li>
    <li class="breadcrumb-item active">Editar #{{ $publication->id }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.show', $publication) }}">Ver</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.publication.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
    <div class="row">
        <div class="col s12">
            <div class="card">
                <div class="card-content">
                    <form class="row" method="post" action="{{ route('backoffice.publication.update', $publication) }}">
                        @csrf
                        @method('PUT')
                        <fieldset class="border p-2">
                            <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Editar Publicación #{{ $publication->id }}&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="input-field col s12 m6">
                                    <select id="property_id" name="property_id" class="select2 browser-default" required>
                                        <option value="" disabled>Selecciona un inmueble...</option>
                                        @foreach(($properties ?? []) as $prop)
                                            <option value="{{ $prop->id }}" {{ old('property_id', $publication->property_id) == $prop->id ? 'selected' : '' }}>
                                                [{{ $prop->code }}] {{ \Illuminate\Support\Str::limit($prop->title, 70) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="property_id" class="active">Inmueble <strong class="data-forced">*</strong></label>
                                    @error('property_id')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m6">
                                    <select id="type_publication_id" name="type_publication_id" class="select2 browser-default" required>
                                        <option value="" disabled>Selecciona el tipo de publicación...</option>
                                        @foreach(($type_publications ?? []) as $tp)
                                            <option value="{{ $tp->id }}" {{ old('type_publication_id', $publication->type_publication_id) == $tp->id ? 'selected' : '' }}>{{ $tp->name }}</option>
                                        @endforeach
                                    </select>
                                    <label for="type_publication_id" class="active">Tipo de Publicación <strong class="data-forced">*</strong></label>
                                    @error('type_publication_id')<span class="red-text">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12 m6">
                                    <input id="websites" type="text" name="websites" value="{{ old('websites', $publication->websites) }}" placeholder="Ej: FincaRaíz, MetroCuadrado, Ciencuadras">
                                    <label for="websites" class="active">Portales / Sitios Web</label>
                                    @error('websites')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m3">
                                    <select id="on_real_state" name="on_real_state" class="browser-default">
                                        <option value="1" {{ old('on_real_state', $publication->on_real_state) ? 'selected' : '' }}>Sí, visible en portal</option>
                                        <option value="0" {{ !old('on_real_state', $publication->on_real_state) ? 'selected' : '' }}>No</option>
                                    </select>
                                    <label for="on_real_state" class="active">Visible en Portal Inmobiliario</label>
                                </div>

                                <div class="input-field col s12 m3">
                                    <select id="agents_share" name="agents_share" class="browser-default">
                                        <option value="1" {{ old('agents_share', $publication->agents_share) ? 'selected' : '' }}>Sí, compartir con agentes</option>
                                        <option value="0" {{ !old('agents_share', $publication->agents_share) ? 'selected' : '' }}>No</option>
                                    </select>
                                    <label for="agents_share" class="active">Compartir en Red de Agentes</label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12">
                                    <textarea id="description" name="description" class="materialize-textarea" rows="4">{{ old('description', $publication->description) }}</textarea>
                                    <label for="description" class="active">Descripción / Observaciones</label>
                                    @error('description')<span class="red-text">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12">
                                    <a href="{{ route('backoffice.publication.index') }}" class="btn grey darken-1">Cancelar</a>
                                    <button class="btn waves-effect waves-light right green darken-2" type="submit">
                                        Actualizar Publicación <i class="material-icons right">save</i>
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
@endsection

@section('foot')
    <script src="{{ asset('assets/backoffice/vendors/select2/select2.full.min.js') }}"></script>
    <script>
        $(function(){ $('.select2').select2({ width: '100%' }); });
    </script>
@endsection
