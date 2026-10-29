@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Editar Encuesta')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.survey.index') }}" style="color:black;">Encuestas</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <form method="POST" action="{{ route('backoffice.survey.update', $survey) }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="input-field col s12 m6">
                            <input id="name" type="text" name="name" value="{{ old('name', $survey->name) }}" required>
                            <label for="name">Nombre de la Encuesta</label>
                            @error('name')
                                <span class="red-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="input-field col s12 m6">
                            <select name="active" id="active">
                                <option value="Si" {{ $survey->active == 'Si' ? 'selected' : '' }}>Si</option>
                                <option value="No" {{ $survey->active == 'No' ? 'selected' : '' }}>No</option>
                            </select>
                            <label>Activa</label>
                        </div>
                        <div class="col s12" style="margin-bottom: 20px;">
                            <label for="description" style="font-size: 1rem; color: #9e9e9e;">Descripción (Opcional)</label><br /><br />
                            <textarea id="description" name="description" class="ckeditor" cols="50" rows="10">{{ old('description', $survey->description) }}</textarea>
                        </div>
                        <div class="col s12 mt-2">
                            <button class="btn waves-effect waves-light right green" type="submit">Actualizar
                                <i class="material-icons right">send</i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@section('foot')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof CKEDITOR !== 'undefined') {
            if (CKEDITOR.instances['description']) {
                CKEDITOR.instances['description'].destroy(true);
            }
            CKEDITOR.replace('description');
        } else {
            console.error("CKEditor no está cargado.");
        }
    });
</script>
@endsection
