@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Atributos del Sector de Inmuebles')

@section('head')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.industryattribute.index') }}" class="black-text">Atributos del Sector</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.industryattribute.create') }}">Crear</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.industryattribute.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.industryattribute.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="#!">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="#!">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card">
        <div class="card-content">
            <div class="row">
                <div class="col s12">
                    <h6 class="mb-2 mt-2 green-text"><i class="material-icons">error_outline</i> Importar Atributos del Sector</h6>
                    <form class="row" method="post" action="{{ route('backoffice.industryattribute.make_import') }}" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="file-field input-field col s12 m10 l4">
                                <div class="btn">
                                    <span>{{ __('Excel') }}</span>
                                    <input type="file" id="excel" name="excel" value="{{ old('excel') }}" accept="xlsx, xls" data-default-file=".jpeg, .png, .jpg, .gif, .svg, .bmp" />
                                    <label for="excel">{{ __('Buscar') }}</label>
                                  </div>
                                  <div class="file-path-wrapper">
                                    <input class="file-path validate" type="text">
                                  </div>
                                @if ($errors->has('excel'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color:red;">{{ $errors->first('excel') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="input-field col s12 m10 l8">
                                <input type="hidden" id="online" name="online" value="0" />
                                <button class="btn waves-effect waves-light right" type="submit">Importar
                                    <i class="material-icons right">send</i>
                                </button>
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
@endsection
