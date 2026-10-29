@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de Respuesta de Encuesta')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.survey.index') }}" style="color:black;">Encuestas</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.survey.show', $survey) }}" style="color:black;">{{ $survey->name }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.survey_response.index', $survey) }}" style="color:black;">Resultados</a></li>
    <li class="breadcrumb-item active">Detalle</li>
@endsection

@section('content')
<div class="row">
    <div class="col s12 m4">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Respuesta #{{ $survey_response->id }}</span>
                <p><strong>Encuesta:</strong> {{ $survey->name }}</p>
                <p><strong>Fecha de envío:</strong> {{ $survey_response->created_at->format('d/m/Y h:i A') }}</p>
            </div>
            <div class="card-action">
                <a href="{{ route('backoffice.survey_response.index', $survey) }}">Volver a Resultados</a>
            </div>
        </div>
    </div>
    <div class="col s12 m8">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Respuestas enviadas</span>
                @if($answers->count() > 0)
                <ul class="collection">
                    @foreach($answers as $answer)
                        <li class="collection-item">
                            <span class="title"><strong>{!! $answer->question->question !!}</strong></span>
                            <p style="margin-top: 10px; font-size: 16px;">
                                {{ $answer->answer }}
                            </p>
                        </li>
                    @endforeach
                </ul>
                @else
                    <p>No se encontraron respuestas registradas.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
