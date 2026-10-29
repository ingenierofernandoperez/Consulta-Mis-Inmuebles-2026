<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $survey->name.' - '.config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{ url('encuestas', $survey->slug) }}"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('theme.frontoffice.layouts.includes.head')
    <style>
        body, p, span, div, li, dd, dt, h1, h2, h3, h4, h5, h6, strong, i, em {
            color: #000000;
        }
        .green-text {
            color: #35b729 !important; /* Preserve green */
        }
        .white-text {
            color: #ffffff !important; /* Preserve white */
        }
    </style>
</head>
<body class="page-sub-page page-blog-detail" id="page-top">
<div class="wrapper">
    <div class="navigation">
        <div class="secondary-navigation" style="background-color: #000000;">
            <div class="container">
                <div class="contact">
                    @include('theme.frontoffice.layouts.includes.contact')
                </div>
                <div class="user-area">
                    @include('theme.frontoffice.layouts.includes.actions')
                    @include('theme.frontoffice.layouts.includes.language-bar')
                </div>
            </div>
        </div>
        <div class="container">
            @include('theme.frontoffice.layouts.includes.header')
        </div>
    </div>
    <div id="page-content">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ url('/') }}">Inicio</a></li>
                <li class="active">{{ $survey->name }}</li>
            </ol>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-sm-9">
                    <section id="content">
                        <header><h1>{{ $survey->name }}</h1></header>
                        <article class="blog-post">
                            <div>{!! $survey->description !!}</div>
                            <hr>
                            <form action="{{ route('frontoffice.encuestas.store', $survey->id) }}" method="POST" id="form-survey">
                                @csrf
                                @php $currentSection = null; @endphp
                                @foreach($questions as $question)
                                    @if($question->section && $question->section != $currentSection)
                                        <h3 style="margin-top: 30px; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; color: #35b729;">{{ $question->section }}</h3>
                                        @php $currentSection = $question->section; @endphp
                                    @endif
                                    <div class="form-group" style="margin-bottom: 30px;">
                                        <label style="font-weight: bold; font-size: 16px;">
                                            {!! $question->question !!}
                                            @if($question->is_required)
                                                <span style="color: red;">*</span>
                                            @endif
                                        </label>

                                        @if($question->type == 'text')
                                            <input type="text" name="question_{{ $question->id }}" class="form-control" {{ $question->is_required ? 'required' : '' }}>
                                        @elseif($question->type == 'textarea')
                                            <textarea name="question_{{ $question->id }}" class="form-control ckeditor" rows="4" {{ $question->is_required ? 'required' : '' }}></textarea>
                                        @elseif($question->type == 'select')
                                            @php
                                                $options = explode(',', $question->options);
                                            @endphp
                                            <select name="question_{{ $question->id }}" class="form-control" {{ $question->is_required ? 'required' : '' }}>
                                                <option value="" disabled selected>Seleccione una opción</option>
                                                @foreach($options as $option)
                                                    <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                                                @endforeach
                                            </select>
                                        @elseif($question->type == 'radio')
                                            @php
                                                $options = explode(',', $question->options);
                                            @endphp
                                            <div>
                                                @foreach($options as $option)
                                                    <div class="radio">
                                                        <label>
                                                            <input type="radio" name="question_{{ $question->id }}" value="{{ trim($option) }}" {{ $question->is_required ? 'required' : '' }}>
                                                            {{ trim($option) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif($question->type == 'checkbox')
                                            @php
                                                $options = explode(',', $question->options);
                                            @endphp
                                            <div>
                                                @foreach($options as $option)
                                                    <div class="checkbox">
                                                        <label>
                                                            <input type="checkbox" name="question_{{ $question->id }}[]" value="{{ trim($option) }}">
                                                            {{ trim($option) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                                @if($question->is_required)
                                                    <small style="color:red;">Seleccione al menos una opción</small>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                                <button type="submit" class="btn btn-success" style="background-color: #35b729;">Enviar Encuesta</button>
                            </form>
                        </article>
                    </section>
                </div>
                <div class="col-md-3 col-sm-3">
                    <section id="sidebar">
                        @include('theme.frontoffice.layouts.includes.sidebar-index')
                    </section>
                </div>
            </div>
        </div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')

</div>
@include('theme.frontoffice.layouts.includes.foot')
@include('sweetalert::alert')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    // Disable CKEditor version check warning
    var CKEDITOR_BASEPATH = '/';
    window.CKEDITOR_BASEPATH = '/';
</script>
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        if(typeof CKEDITOR !== 'undefined') {
            CKEDITOR.config.versionCheck = false;
        }
    });
</script>
<script>
    $('#form-survey').on('submit', function(e) {
        // Simple client-side validation for checkboxes since required on checkbox array doesn't work out of the box in HTML
        var valid = true;
        $('[type="checkbox"]').each(function() {
            var name = $(this).attr('name');
            var group = $('[name="'+name+'"]');
            var isRequired = $(this).closest('.form-group').find('label span').length > 0;

            if(isRequired && group.filter(':checked').length === 0) {
                valid = false;
            }
        });

        if(!valid) {
            e.preventDefault();
            alert('Por favor complete las opciones múltiples requeridas.');
        }
    });
</script>
</body>
</html>
