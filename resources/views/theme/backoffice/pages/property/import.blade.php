@extends('theme.backoffice.layouts.admin')

@section('title', 'Importar Inmuebles')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" class="black-text">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" class="black-text">Inmuebles</a></li>
    <li class="breadcrumb-item active">Importar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Ingresar Nuevo</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.index') }}">Listar Inmuebles</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.export') }}">Exportar Excel</a></li>
@endsection

@section('content')
<div class="section">
    <div class="card" style="border-radius:12px;">
        <div class="card-content">
            <h5 class="green-text text-darken-2" style="margin-top:0;font-weight:700;display:flex;align-items:center;gap:8px;">
                <i class="material-icons">file_upload</i> Importar Inmuebles desde Excel
            </h5>
            <p class="grey-text text-darken-1">Selecciona un archivo <strong>.xlsx</strong>, <strong>.xls</strong> o <strong>.csv</strong> con la estructura exportada del módulo de inmuebles.</p>

            @if ($errors->any())
                <div class="card-panel red lighten-5 red-text text-darken-3" style="border-radius:8px;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('backoffice.property.make_import') }}" enctype="multipart/form-data" style="margin-top:18px;">
                @csrf
                <div class="row" style="margin-bottom:0;">
                    <div class="col s12 m8">
                        <label for="excel" style="display:block;font-weight:700;color:#1e293b;margin-bottom:6px;">Archivo Excel / CSV</label>
                        <input type="file" id="excel" name="excel" accept=".xlsx,.xls,.csv" required style="width:100%;padding:12px;border:1px dashed #94a3b8;border-radius:8px;background:#f8fafc;" />
                    </div>
                    <div class="col s12 m4" style="display:flex;align-items:flex-end;gap:10px;padding-top:24px;">
                        <button type="submit" class="btn green darken-2 waves-effect waves-light" style="border-radius:8px;">
                            <i class="material-icons left">send</i> Importar
                        </button>
                        <a href="{{ route('backoffice.property.index') }}" class="btn grey lighten-2 black-text" style="border-radius:8px;">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
