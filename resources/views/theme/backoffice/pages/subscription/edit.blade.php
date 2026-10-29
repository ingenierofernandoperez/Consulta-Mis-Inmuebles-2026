@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Suscripciones')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.subscription.index') }}" style="color:black;">Suscripciones</a></li>
    <li class="breadcrumb-item active">Editar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.subscription.index') }}">Listar</a></li>
@endsection

@section('content')
<div class="row">
    <div class="col s12 m12 l12">
        <div id="basic-form" class="card card card-default scrollspy">
            <div class="card-content">
                <div class="card-title">
                    <div class="row">
                        <div class="col s12 m6 l6">
                            <h4 class="card-title">Editar Suscripción</h4>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <form class="row" method="post" action="{{ route('backoffice.subscription.update', $subscription->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="col s12 m12 l12">
                            <div class="row">
                                <div class="col s12 m12 l6" style="margin-bottom: 20px;">
                                    <div class="input-field">
                                        <input id="name" type="text" name="name" value="{{ old('name', $subscription->name) }}" required>
                                        <label for="name">{{ __('Nombre') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('name'))
                                            <span class="help-block">
                                                <strong style="color:red;">{{ $errors->first('name') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col s12 m12 l6" style="margin-bottom: 20px;">
                                    <div class="input-field">
                                        <input id="email" type="email" name="email" value="{{ old('email', $subscription->email) }}" required>
                                        <label for="email">{{ __('Email') }}<strong class="data-forced"> *</strong></label>
                                        @if ($errors->has('email'))
                                            <span class="help-block">
                                                <strong style="color:red;">{{ $errors->first('email') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col s12 m12 l12" style="margin-bottom: 20px;">
                                    <div>
                                        <label for="active" style="font-size: 1rem; color: #9e9e9e;">{{ __('Activo') }}<strong class="data-forced"> *</strong></label>
                                        <br>
                                        <label>
                                            <input type="radio" class="with-gap" id="active_si" name="active" value="Si" @if(old('active', $subscription->active) === 'Si') checked="checked" @endif>
                                            <span>Si</span>
                                        </label>
                                        <label>
                                            <input type="radio" class="with-gap" id="active_no" name="active" value="No" @if(old('active', $subscription->active) === 'No') checked="checked" @endif>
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
