@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Tipos de Glosario')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeglossary.index') }}" style="color:black;">Tipos de Glosario</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.show', $typeglossary) }}">Ver</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
    <div class="row">
        <div class="col s12">
            <div class="card">
                <div class="card-content">
                    <form class="row" method="post" action="{{ route('backoffice.typeglossary.update', $typeglossary) }}">
                        @csrf
                        @method('PUT')
                        <fieldset class="border p-2">
                            <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Editar Tipo de Glosario&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="input-field col s12 m5">
                                    <input id="name" type="text" name="name" value="{{ old('name', $typeglossary->name) }}" required>
                                    <label for="name" class="active">Tipo de Glosario <strong class="data-forced">*</strong></label>
                                    @error('name')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m4">
                                    <input id="slug" type="text" name="slug" value="{{ old('slug', $typeglossary->slug) }}">
                                    <label for="slug" class="active">Prefijo (Slug)</label>
                                    @error('slug')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m3">
                                    <select id="active" name="active" class="browser-default" required>
                                        <option value="Si" {{ old('active', $typeglossary->active) === 'Si' ? 'selected' : '' }}>Sí (Activo)</option>
                                        <option value="No" {{ old('active', $typeglossary->active) === 'No' ? 'selected' : '' }}>No (Inactivo)</option>
                                    </select>
                                    <label for="active" class="active">Activo <strong class="data-forced">*</strong></label>
                                    @error('active')<span class="red-text">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12">
                                    <a href="{{ route('backoffice.typeglossary.index') }}" class="btn grey darken-1">Cancelar</a>
                                    <button class="btn waves-effect waves-light right green darken-2" type="submit">
                                        Actualizar Tipo de Glosario <i class="material-icons right">save</i>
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
