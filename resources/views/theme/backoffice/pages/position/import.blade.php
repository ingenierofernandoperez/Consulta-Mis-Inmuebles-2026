@extends('theme.backoffice.layouts.admin')

@section('title', 'Importar Cargos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.position.index') }}" style="color:black;">Cargos</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'cloud_upload',
        'title' => 'Importar Cargos desde Excel',
        'subtitle' => 'Carga masiva de cargos en formato .xlsx, .xls o .csv (actualiza duplicados automáticamente).',
        'actions' => [
            ['url' => route('backoffice.position.export'), 'label' => 'Exportar actual', 'icon' => 'file_download'],
            ['url' => route('backoffice.position.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])
    <div class="card">
        <div class="card-content">
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 15px;margin-bottom:16px;font-size:0.85rem;color:#14532d;">
                <strong>Columnas esperadas (en orden):</strong> <code>Cargo</code> | <code>Área Organizacional</code> | <code>Descripción</code> | <code>Estado (Si/No)</code>. Si un cargo ya existe, se actualiza sin duplicarlo.
            </div>
            <form method="post" action="{{ route('backoffice.position.make_import') }}" enctype="multipart/form-data">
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
                        <a href="{{ route('backoffice.position.index') }}" class="cmi-btn-cancel">Cancelar</a>
                        <button type="submit" class="cmi-btn-save"><i class="material-icons">cloud_upload</i> Importar Cargos</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
