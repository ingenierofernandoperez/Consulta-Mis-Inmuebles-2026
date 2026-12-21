@extends('theme.backoffice.layouts.admin')

@section('title', 'Importar Bancos desde Excel')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.bank.index') }}" class="black-text">Bancos</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'cloud_upload',
        'title' => 'Importar Entidades Bancarias (Excel / CSV)',
        'subtitle' => 'Carga masiva o actualización sin duplicados usando el mismo formato de exportación del módulo.',
        'actions' => [
            ['label' => 'Descargar Plantilla Excel', 'url' => route('backoffice.bank.export'), 'icon' => 'file_download'],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.bank.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 15px;margin-bottom:18px;font-size:13px;color:#14532d;">
                <strong>Formato admitido:</strong> Columnas <code>Nombre</code>, <code>Codigo ACH/PSE</code>, <code>Tipo Entidad</code>, <code>Sitio Web</code>, <code>Activo (Si/No)</code>, <code>Descripcion</code> (o el archivo exacto generado por <em>Exportar Excel</em>).
            </div>

            <form method="POST" action="{{ route('backoffice.bank.make_import') }}" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom:16px;">
                    <label for="excel" style="font-weight:700;color:#0f172a;display:block;margin-bottom:6px;">Archivo Excel o CSV (.xlsx, .xls, .csv) *</label>
                    <input type="file" id="excel" name="excel" accept=".xlsx,.xls,.csv" required style="border:1.5px solid #cbd5e1;border-radius:10px;padding:10px;width:100%;background:#fff;">
                    @error('excel')
                        <div style="color:#dc2626;font-size:12.5px;margin-top:5px;"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>
                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <a href="{{ route('backoffice.bank.index') }}" class="btn grey lighten-2 black-text" style="border-radius:10px;box-shadow:none;text-transform:none;">Cancelar</a>
                    <button type="submit" class="btn green darken-3 white-text waves-effect waves-light" style="border-radius:10px;text-transform:none;font-weight:800;">
                        <i class="material-icons left">cloud_upload</i>Importar Entidades
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
