@extends('theme.backoffice.layouts.admin')

@section('title', 'Importar Agencias')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.agency.index') }}" style="color:#0f172a;">Agencias</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'file_upload',
        'title' => 'Importación Masiva de Agencias',
        'subtitle' => 'Carga múltiples agencias o sedes desde un archivo Excel (.xlsx, .xls) o CSV.',
        'actions' => [
            ['label' => 'Exportar Plantilla Actual', 'url' => route('backoffice.agency.export'), 'icon' => 'file_download', 'primary' => true],
            ['label' => 'Volver al Listado', 'url' => route('backoffice.agency.index'), 'icon' => 'arrow_back'],
        ],
    ])

    <div class="card" style="border-radius:16px;border:1px solid #e2e8f0;">
        <div class="card-content">
            @if(isset($errors) && $errors->any())
                <div style="padding:12px 16px;border-radius:10px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;margin-bottom:16px;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <div class="cmi-form-section-head">
                <i class="material-icons">table_chart</i>
                <div>
                    <h6>Seleccionar Archivo Excel / CSV</h6>
                    <p>Recomendamos exportar primero el archivo actual para usar exactamente las columnas soportadas.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('backoffice.agency.make_import') }}" enctype="multipart/form-data">
                @csrf
                <div style="padding:26px;border:2px dashed #cbd5e1;border-radius:14px;background:#f8fafc;text-align:center;margin-bottom:18px;">
                    <i class="material-icons" style="font-size:44px;color:#15803d;display:block;margin-bottom:8px;">cloud_upload</i>
                    <strong style="display:block;color:#0f172a;font-size:0.95rem;margin-bottom:6px;">Adjunta tu archivo de agencias</strong>
                    <p class="cmi-muted" style="margin:0 0 14px;font-size:0.82rem;">Formatos permitidos: <code>.xlsx</code>, <code>.xls</code> y <code>.csv</code> (máx. 10 MB)</p>
                    <input type="file" id="excel" name="excel" required accept=".xlsx,.xls,.csv" style="max-width:340px;margin:0 auto;display:block;">
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('backoffice.agency.index') }}" class="btn grey lighten-3 black-text" style="border-radius:10px;">Cancelar</a>
                    <button type="submit" class="btn green darken-2" style="color:#ffffff !important;border-radius:10px;">
                        <i class="material-icons left">file_upload</i>Importar Agencias
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
