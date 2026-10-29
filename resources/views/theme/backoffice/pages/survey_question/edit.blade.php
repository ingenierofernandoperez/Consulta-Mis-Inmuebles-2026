@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Editar Pregunta')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.survey.index') }}" style="color:black;">Encuestas</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.survey.show', $survey_question->survey_id) }}" style="color:black;">{{ $survey_question->survey->name }}</a></li>
    <li class="breadcrumb-item active">Editar Pregunta</li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <form method="POST" action="{{ route('backoffice.survey_question.update', $survey_question) }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col s12" style="margin-bottom: 20px;">
                            <label for="question" style="font-size: 1rem; color: #9e9e9e;">Pregunta</label><br /><br />
                            <textarea id="question" name="question" class="ckeditor" required>{{ old('question', $survey_question->question) }}</textarea>
                        </div>
                        <div class="input-field col s12">
                            <select name="type" id="type" required>
                                <option value="text" {{ $survey_question->type == 'text' ? 'selected' : '' }}>Texto Corto</option>
                                <option value="textarea" {{ $survey_question->type == 'textarea' ? 'selected' : '' }}>Texto Largo</option>
                                <option value="select" {{ $survey_question->type == 'select' ? 'selected' : '' }}>Lista Desplegable (Select)</option>
                                <option value="radio" {{ $survey_question->type == 'radio' ? 'selected' : '' }}>Única Respuesta (Radio)</option>
                                <option value="checkbox" {{ $survey_question->type == 'checkbox' ? 'selected' : '' }}>Múltiple Respuesta (Check)</option>
                            </select>
                            <label>Tipo de Pregunta</label>
                        </div>
                        <div class="input-field col s12" id="options_wrapper" style="{{ in_array($survey_question->type, ['select', 'radio', 'checkbox']) ? '' : 'display: none;' }}">
                            <input id="options" type="text" name="options" value="{{ old('options', $survey_question->options) }}" placeholder="Opción 1, Opción 2, Opción 3">
                            <label for="options" class="active">Opciones (Separadas por comas)</label>
                        </div>
                        <div class="input-field col s12">
                            <input id="section" type="text" name="section" value="{{ old('section', $survey_question->section) }}" placeholder="Ej. Información Personal">
                            <label for="section" class="active">Sección (Opcional)</label>
                        </div>
                        <div class="input-field col s12">
                            <input id="order" type="number" name="order" value="{{ old('order', $survey_question->order) }}">
                            <label for="order" class="active">Orden</label>
                        </div>
                        <div class="input-field col s12">
                            <p>
                              <label>
                                <input type="checkbox" name="is_required" class="filled-in" {{ $survey_question->is_required ? 'checked' : '' }} />
                                <span>¿Es obligatoria?</span>
                              </label>
                            </p>
                        </div>
                        <div class="col s12 mt-2">
                            <button class="btn waves-effect waves-light right green" type="submit">Actualizar Pregunta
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
    $(document).ready(function() {
        $('#type').on('change', function() {
            var val = $(this).val();
            if (val == 'select' || val == 'radio' || val == 'checkbox') {
                $('#options_wrapper').show();
            } else {
                $('#options_wrapper').hide();
                $('#options').val('');
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        if (typeof CKEDITOR !== 'undefined') {
            if (CKEDITOR.instances['question']) {
                CKEDITOR.instances['question'].destroy(true);
            }
            CKEDITOR.replace('question');
        } else {
            console.error("CKEditor no está cargado.");
        }
    });
</script>
@endsection
