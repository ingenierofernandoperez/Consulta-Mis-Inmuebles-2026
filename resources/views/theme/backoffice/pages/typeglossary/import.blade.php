@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Tipos de Glosario')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.typeglossary.index') }}" class="black-text">Tipos de Glosario</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.export') }}">Exportar</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.typeglossary.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="section users-view">
    <div class="card">
        <div class="card-content">
            <h6 class="mb-2 mt-2 green-text"><i class="material-icons">file_upload</i> Importar Tipos de Glosario</h6>
            <form class="row" method="post" action="{{ route('backoffice.typeglossary.make_import') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="file-field input-field col s12 m6">
                        <div class="btn green darken-2">
                            <span>Excel</span>
                            <input type="file" id="excel" name="excel" accept=".xlsx,.xls,.csv" required />
                        </div>
                        <div class="file-path-wrapper">
                            <input class="file-path validate" type="text" placeholder="Selecciona archivo .xlsx, .xls o .csv">
                        </div>
                        @error('excel')<span class="red-text">{{ $message }}</span>@enderror
                    </div>
                    <div class="input-field col s12 m6">
                        <a href="{{ route('backoffice.typeglossary.index') }}" class="btn grey darken-1">Volver</a>
                        <button class="btn waves-effect waves-light right green darken-2" type="submit">
                            Importar <i class="material-icons right">send</i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
