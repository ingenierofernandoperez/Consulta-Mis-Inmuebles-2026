@extends('theme.backoffice.layouts.admin')

@section('title', 'Importar Usuarios')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'upload_file',
        'title' => 'Importar Usuarios desde Excel',
        'subtitle' => 'Carga masiva de usuarios mediante archivo .xlsx, .xls o .csv.',
        'actions' => [
            ['url' => route('backoffice.user.export'), 'label' => 'Descargar Plantilla/Actual', 'icon' => 'file_download'],
            ['url' => route('backoffice.user.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card">
        <div class="card-content">
            <form method="post" action="{{ route('backoffice.user.make_import') }}" enctype="multipart/form-data">
                @csrf
                <div class="cmi-form-section" style="margin-bottom:0;">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">table_view</i>
                        <div>
                            <h6>Seleccionar Archivo Excel</h6>
                            <p>Asegúrate de respetar el formato de columnas de la exportación de usuarios (máximo 5 MB).</p>
                        </div>
                    </div>
                    <div class="cmi-form-grid cols-2">
                        <div class="cmi-field span-full">
                            <label class="cmi-lbl" for="excel">Archivo Excel (.xlsx, .xls, .csv) <span class="req">*</span></label>
                            <input type="file" id="excel" name="excel" class="cmi-input browser-default" style="padding-top:8px !important;" accept=".xlsx,.xls,.csv" required>
                            @error('excel')<span class="cmi-err">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="cmi-form-footer">
                        <a href="{{ route('backoffice.user.index') }}" class="cmi-btn-cancel">Cancelar</a>
                        <button type="submit" class="cmi-btn-save"><i class="material-icons">cloud_upload</i> Importar Usuarios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
