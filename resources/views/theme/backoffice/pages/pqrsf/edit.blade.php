@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar PQRSF')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.pqrsf.index') }}" style="color:black;">PQRSF</a></li>
    <li class="breadcrumb-item active">Editar Estado</li>
@endsection

@section('content')
<div class="row">
    <div class="col s12 m6 offset-m3">
        <div class="card">
            <div class="card-content">
                <span class="card-title">Cambiar estado de PQRSF #{{ $pqrsf->id }}</span>
                <form action="{{ route('backoffice.pqrsf.update', $pqrsf) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="input-field col s12">
                            <select name="status" id="status" required>
                                <option value="Pendiente" {{ $pqrsf->status == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="En Proceso" {{ $pqrsf->status == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                                <option value="Resuelto" {{ $pqrsf->status == 'Resuelto' ? 'selected' : '' }}>Resuelto</option>
                            </select>
                            <label for="status">Estado</label>
                            @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col s12">
                            <button type="submit" class="btn green waves-effect waves-light">Guardar Cambios</button>
                            <a href="{{ route('backoffice.pqrsf.index') }}" class="btn grey">Cancelar</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('select');
        var instances = M.FormSelect.init(elems);
    });
</script>
@endsection
