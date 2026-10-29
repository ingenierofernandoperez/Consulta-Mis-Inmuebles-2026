@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Detalles de Encuesta')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.survey.index') }}" style="color:black;">Encuestas</a></li>
    <li class="breadcrumb-item active">Detalles y Preguntas</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.survey_response.index', $survey) }}">Ver Resultados</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.survey.edit', $survey) }}">Editar Encuesta</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Encuesta: {{ $survey->name }}</span>
                <div>{!! $survey->description !!}</div>
                <p><strong>Activa:</strong> {{ $survey->active }}</p>
                <p><strong>URL Pública:</strong> <a href="{{ url('encuestas/'.$survey->slug) }}" target="_blank">{{ url('encuestas/'.$survey->slug) }}</a></p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col s12 m4">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Añadir Pregunta</span>
                <form method="POST" action="{{ route('backoffice.survey_question.store') }}">
                    @csrf
                    <input type="hidden" name="survey_id" value="{{ $survey->id }}">
                    <div class="row">
                        <div class="col s12" style="margin-bottom: 20px;">
                            <label for="question" style="font-size: 1rem; color: #9e9e9e;">Pregunta</label><br /><br />
                            <textarea id="question" name="question" class="ckeditor" required>{{ old('question') }}</textarea>
                        </div>
                        <div class="input-field col s12">
                            <select name="type" id="type" required>
                                <option value="" disabled selected>Seleccione el tipo</option>
                                <option value="text">Texto Corto</option>
                                <option value="textarea">Texto Largo</option>
                                <option value="select">Lista Desplegable (Select)</option>
                                <option value="radio">Única Respuesta (Radio)</option>
                                <option value="checkbox">Múltiple Respuesta (Check)</option>
                            </select>
                            <label>Tipo de Pregunta</label>
                        </div>
                        <div class="input-field col s12" id="options_wrapper" style="display: none;">
                            <input id="options" type="text" name="options" placeholder="Opción 1, Opción 2, Opción 3">
                            <label for="options" class="active">Opciones (Separadas por comas)</label>
                        </div>
                        <div class="input-field col s12">
                            <input id="section" type="text" name="section" placeholder="Ej. Información Personal">
                            <label for="section" class="active">Sección (Opcional)</label>
                        </div>
                        <div class="input-field col s12">
                            <input id="order" type="number" name="order" value="0">
                            <label for="order" class="active">Orden</label>
                        </div>
                        <div class="input-field col s12">
                            <p>
                              <label>
                                <input type="checkbox" name="is_required" class="filled-in" />
                                <span>¿Es obligatoria?</span>
                              </label>
                            </p>
                        </div>
                        <div class="col s12 mt-2">
                            <button class="btn waves-effect waves-light right green" type="submit">Añadir Pregunta
                                <i class="material-icons right">add</i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Preguntas Configuradas</span>
                @if($questions->count() > 0)
                <ul class="collection">
                    @foreach($questions as $question)
                        <li class="collection-item avatar">
                            <i class="material-icons circle green">help_outline</i>
                            <span class="title"><strong>{!! $question->question !!}</strong> ({{ $question->type }})</span>
                            <p>Orden: {{ $question->order }} | Obligatoria: {{ $question->is_required ? 'Sí' : 'No' }}
                            @if($question->section)
                                <br>Sección: <strong>{{ $question->section }}</strong>
                            @endif
                            </p>
                            @if(in_array($question->type, ['select', 'radio', 'checkbox']))
                                <p>Opciones: {{ $question->options }}</p>
                            @endif
                            <div class="secondary-content" style="display:flex;">
                                <a href="{{ route('backoffice.survey_question.edit', $question) }}" class="btn-floating waves-effect waves-light blue" style="margin-right:5px;"><i class="material-icons">edit</i></a>
                                <form action="{{ route('backoffice.survey_question.destroy', $question) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-floating waves-effect waves-light red" onclick="return confirm('¿Seguro de eliminar esta pregunta?');"><i class="material-icons">delete</i></button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
                @else
                    <p>No hay preguntas configuradas para esta encuesta.</p>
                @endif
            </div>
        </div>
    </div>
</div>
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
