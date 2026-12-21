@extends('theme.backoffice.layouts.admin')

@section('title', 'Importar Permisos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.permission.index') }}" style="color:black;">Permisos</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'cloud_upload',
        'title' => 'Importar Permisos desde Excel',
        'subtitle' => 'Carga masiva de permisos en formato .xlsx, .xls o .csv.',
        'actions' => [
            ['url' => route('backoffice.permission.export'), 'label' => 'Exportar actual', 'icon' => 'file_download'],
            ['url' => route('backoffice.permission.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])
    <div class="card">
        <div class="card-content">
            <form method="post" action="{{ route('backoffice.permission.make_import') }}" enctype="multipart/form-data">
                @csrf
                <div class="cmi-form-section" style="margin-bottom:0;">
                    <div class="cmi-form-grid cols-2">
                        <div class="cmi-field span-full">
                            <label class="cmi-lbl" for="excel">Archivo Excel (.xlsx, .xls, .csv) <span class="req">*</span></label>
                            <input type="file" id="excel" name="excel" class="cmi-input browser-default" style="padding-top:8px !important;" accept=".xlsx,.xls,.csv" required>
                            @error('excel')<span class="cmi-err">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="cmi-form-footer">
                        <a href="{{ route('backoffice.permission.index') }}" class="cmi-btn-cancel">Cancelar</a>
                        <button type="submit" class="cmi-btn-save"><i class="material-icons">cloud_upload</i> Importar Permisos</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
