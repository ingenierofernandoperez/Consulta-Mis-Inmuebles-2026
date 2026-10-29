@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: FAQ')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.faq.index') }}" style="color:black;">FAQ</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.faq.index') }}">Listar</a></li>
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.faq.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.faq.show', $faq) }}">Mostrar</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col s12 m12 l12">
        <div id="basic-form" class="card card card-default scrollspy">
            <div class="card-content">
                <div class="card-title">
                    <div class="row">
                        <div class="col s12 m6 l6">
                            <h4 class="card-title">Editar FAQ</h4>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <form class="row" method="post" action="{{ route('backoffice.faq.update', $faq) }}">
                        @csrf
                        @method('PUT')
                        <div class="col s12 m12 l12">
                            <div class="row">
                                <div class="col s12 m12 l12" style="margin-bottom: 20px;">
                                    <div>
                                        <label for="question" style="font-size: 1rem; color: #9e9e9e;">{{ __('Pregunta') }}<strong class="data-forced"> *</strong></label>
                                        <textarea id="question" name="question" class="ckeditor" cols="50" rows="10">{{ $faq->question }}</textarea>
                                        @if ($errors->has('question'))
                                            <span class="help-block">
                                                <strong style="color:red;">{{ $errors->first('question') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col s12 m12 l12" style="margin-bottom: 20px;">
                                    <div>
                                        <label for="answer" style="font-size: 1rem; color: #9e9e9e;">{{ __('Respuesta') }}<strong class="data-forced"> *</strong></label>
                                        <textarea id="answer" name="answer" class="ckeditor" cols="50" rows="10">{{ $faq->answer }}</textarea>
                                        @if ($errors->has('answer'))
                                            <span class="help-block">
                                                <strong style="color:red;">{{ $errors->first('answer') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col s12 m12 l12" style="margin-bottom: 20px;">
                                    <div>
                                        <label for="active" style="font-size: 1rem; color: #9e9e9e;">{{ __('Activo') }}<strong class="data-forced"> *</strong></label>
                                        <br>
                                        <label>
                                            <input type="radio" class="with-gap" id="active_si" name="active" value="Si" @if($faq->active == 'Si') checked='checked' @endif>
                                            <span>Si</span>
                                        </label>
                                        <label>
                                            <input type="radio" class="with-gap" id="active_no" name="active" value="No" @if($faq->active == 'No') checked='checked' @endif>
                                            <span>No</span>
                                        </label>
                                        @if ($errors->has('active'))
                                            <span class="help-block">
                                                <strong style="color:red;">{{ $errors->first('active') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="input-field col s12">
                                    <button class="btn waves-effect waves-light right mt-2 green" type="submit">Actualizar
                                        <i class="material-icons right">save</i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('question', { versionCheck: false });
        CKEDITOR.replace('answer', { versionCheck: false });
    </script>
@endsection
