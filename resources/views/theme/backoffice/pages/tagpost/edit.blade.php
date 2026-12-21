@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Etiquetas de Noticias')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.tagpost.index') }}" style="color:black;">Etiquetas de Noticias</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.tagpost.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.tagpost.show', $tagpost) }}">Ver</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.tagpost.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.tagpost.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.tagpost.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.tagpost.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
    <div class="row">
        <div class="col s12">
            <div class="card">
                <div class="card-content">
                    <form class="row" method="post" action="{{ route('backoffice.tagpost.update', $tagpost) }}">
                        @csrf
                        @method('PUT')
                        <fieldset class="border p-2">
                            <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Editar Etiqueta de Noticias&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="input-field col s12 m5">
                                    <input id="name" type="text" name="name" value="{{ old('name', $tagpost->name) }}" required>
                                    <label for="name" class="active">Nombre de la Etiqueta <strong class="data-forced">*</strong></label>
                                    @error('name')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m4">
                                    <input id="slug" type="text" name="slug" value="{{ old('slug', $tagpost->slug) }}">
                                    <label for="slug" class="active">Prefijo (Slug)</label>
                                    @error('slug')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m3">
                                    <select id="active" name="active" class="browser-default" required>
                                        <option value="Si" {{ old('active', $tagpost->active) === 'Si' ? 'selected' : '' }}>Sí (Activo)</option>
                                        <option value="No" {{ old('active', $tagpost->active) === 'No' ? 'selected' : '' }}>No (Inactivo)</option>
                                    </select>
                                    <label for="active" class="active">Activo <strong class="data-forced">*</strong></label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12">
                                    <a href="{{ route('backoffice.tagpost.index') }}" class="btn grey darken-1">Cancelar</a>
                                    <button class="btn waves-effect waves-light right green darken-2" type="submit">
                                        Actualizar Etiqueta <i class="material-icons right">save</i>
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
