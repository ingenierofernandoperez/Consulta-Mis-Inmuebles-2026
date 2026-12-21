@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Formularios Web')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.form.index') }}" style="color:black;">Formularios Web</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.show', $form) }}">Ver</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.form.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section">
    <div class="row">
        <div class="col s12">
            <div class="card">
                <div class="card-content">
                    <form class="row" method="post" action="{{ route('backoffice.form.update', $form) }}">
                        @csrf
                        @method('PUT')
                        <fieldset class="border p-2">
                            <legend class="w-auto"><h6 class="green-text">&nbsp;&nbsp;&nbsp;Editar Formulario Web&nbsp;&nbsp;&nbsp;</h6></legend>
                            <div class="row">
                                <div class="input-field col s12 m5">
                                    <input id="name" type="text" name="name" value="{{ old('name', $form->name) }}" required>
                                    <label for="name" class="active">Nombre del Formulario <strong class="data-forced">*</strong></label>
                                    @error('name')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m4">
                                    <input id="symbol" type="text" name="symbol" value="{{ old('symbol', $form->symbol) }}">
                                    <label for="symbol" class="active">Símbolo / Código</label>
                                    @error('symbol')<span class="red-text">{{ $message }}</span>@enderror
                                </div>

                                <div class="input-field col s12 m3">
                                    <select id="active" name="active" class="browser-default" required>
                                        <option value="Si" {{ old('active', $form->active) === 'Si' ? 'selected' : '' }}>Sí (Activo)</option>
                                        <option value="No" {{ old('active', $form->active) === 'No' ? 'selected' : '' }}>No (Inactivo)</option>
                                    </select>
                                    <label for="active" class="active">Activo <strong class="data-forced">*</strong></label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="input-field col s12">
                                    <a href="{{ route('backoffice.form.index') }}" class="btn grey darken-1">Cancelar</a>
                                    <button class="btn waves-effect waves-light right green darken-2" type="submit">
                                        Actualizar Formulario <i class="material-icons right">save</i>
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
