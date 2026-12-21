@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Categorías de Enseres / Productos')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeproduct.index') }}" style="color:black;">Categorías de Enseres</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.show', $typeproduct) }}">Ver</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeproduct.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
    <div class="row">
        <div class="col s12">
            <div class="card">
                <div class="card-content">
                    <form class="row" method="post" action="{{ route('backoffice.typeproduct.update', $typeproduct) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <fieldset class="border p-2">
                            <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Editar Categoría de Enseres&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="input-field col s12 m5">
                                    <input id="name" type="text" name="name" value="{{ old('name', $typeproduct->name) }}" required>
                                    <label for="name" class="active">Nombre de la Categoría <strong class="data-forced">*</strong></label>
                                    @error('name')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m4">
                                    <div class="file-field">
                                        <div class="btn green darken-2">
                                            <span>Imagen / Ícono</span>
                                            <input type="file" id="icon" name="icon" accept="image/*,.dng,.DNG" />
                                        </div>
                                        <div class="file-path-wrapper">
                                            <input class="file-path validate" type="text" placeholder="{{ $typeproduct->icon ?: 'Opcional (JPG, PNG, WEBP, DNG)' }}">
                                        </div>
                                    </div>
                                    @error('icon')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m3">
                                    <select id="active" name="active" class="browser-default" required>
                                        <option value="Si" {{ old('active', $typeproduct->active) === 'Si' ? 'selected' : '' }}>Sí (Activo)</option>
                                        <option value="No" {{ old('active', $typeproduct->active) === 'No' ? 'selected' : '' }}>No (Inactivo)</option>
                                    </select>
                                    <label for="active" class="active">Activo <strong class="data-forced">*</strong></label>
                                    @error('active')<span class="red-text">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12">
                                    <textarea id="description" name="description" class="materialize-textarea" rows="4">{{ old('description', $typeproduct->description) }}</textarea>
                                    <label for="description" class="active">Descripción</label>
                                    @error('description')<span class="red-text">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12">
                                    <a href="{{ route('backoffice.typeproduct.index') }}" class="btn grey darken-1">Cancelar</a>
                                    <button class="btn waves-effect waves-light right green darken-2" type="submit">
                                        Actualizar Categoría <i class="material-icons right">save</i>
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
