@extends('theme.backoffice.layouts.admin')

@section('title', 'Editar Estado PQRSF #' . $pqrsf->id)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.pqrsf.index') }}" style="color:black;">PQRSF</a></li>
    <li class="breadcrumb-item active">Editar Estado #{{ $pqrsf->id }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'edit',
        'title' => 'Actualizar Estado — PQRSF #' . $pqrsf->id,
        'subtitle' => $pqrsf->type . ' de ' . $pqrsf->name . ' (' . $pqrsf->email . ')',
        'actions' => [
            ['url' => route('backoffice.pqrsf.show', $pqrsf), 'label' => 'Ver Detalle', 'icon' => 'visibility'],
            ['url' => route('backoffice.pqrsf.index'), 'label' => 'Volver', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-form-section">
        <div class="cmi-form-section-head">
            <i class="material-icons">tune</i>
            <div>
                <h6>Gestión de Estado del Radicado</h6>
                <p>Selecciona el estado actual de atención para esta solicitud PQRSF.</p>
            </div>
        </div>

        <form action="{{ route('backoffice.pqrsf.update', $pqrsf) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="cmi-form-grid cols-2">
                <div class="cmi-field">
                    <label class="cmi-lbl" for="status">Estado de la Solicitud <span class="req">*</span></label>
                    <select name="status" id="status" class="cmi-select browser-default" required>
                        <option value="Pendiente" {{ old('status', $pqrsf->status) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="En Proceso" {{ old('status', $pqrsf->status) == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="Resuelto" {{ old('status', $pqrsf->status) == 'Resuelto' ? 'selected' : '' }}>Resuelto</option>
                    </select>
                    @error('status')
                        <span class="cmi-err">{{ $message }}</span>
                    @enderror
                </div>

                <div class="cmi-field">
                    <label class="cmi-lbl">Resumen del Asunto</label>
                    <input type="text" class="cmi-input" value="{{ $pqrsf->subject ?: ($pqrsf->type . ' — ' . $pqrsf->name) }}" readonly>
                </div>

                <div class="cmi-field span-full">
                    <label class="cmi-lbl">Mensaje Original del Remitente</label>
                    <textarea class="cmi-textarea" readonly rows="4">{{ $pqrsf->message }}</textarea>
                </div>
            </div>

            <div class="cmi-form-footer">
                <a href="{{ route('backoffice.pqrsf.index') }}" class="cmi-btn-cancel">
                    <i class="material-icons" style="font-size:17px;">arrow_back</i> Cancelar
                </a>
                <button type="submit" class="cmi-btn-save">
                    <i class="material-icons" style="font-size:17px;">save</i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
