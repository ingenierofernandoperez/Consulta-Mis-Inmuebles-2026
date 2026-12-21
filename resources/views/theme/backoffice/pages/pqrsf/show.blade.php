@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de PQRSF #' . $pqrsf->id)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.pqrsf.index') }}" style="color:black;">PQRSF</a></li>
    <li class="breadcrumb-item active">Radicado #{{ $pqrsf->id }}</li>
@endsection

@section('content')
@php
    $statusCls = $pqrsf->status === 'Resuelto' ? 'cmi-badge-green' : ($pqrsf->status === 'En Proceso' ? 'cmi-badge-blue' : 'cmi-badge-amber');
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'headset_mic',
        'title' => 'Radicado PQRSF #' . $pqrsf->id . ' — ' . $pqrsf->type,
        'subtitle' => 'Remitido por ' . $pqrsf->name . ' el ' . ($pqrsf->created_at ? $pqrsf->created_at->format('d/m/Y H:i') : '—'),
        'actions' => [
            ['url' => route('backoffice.pqrsf.index'), 'label' => 'Volver al Listado', 'icon' => 'arrow_back'],
            ['url' => route('backoffice.pqrsf.edit', $pqrsf), 'label' => 'Cambiar Estado', 'icon' => 'edit', 'primary' => true],
        ],
    ])

    <div class="cmi-show-dossier-grid">
        <div class="card">
            <div class="card-content">
                <h6 class="cmi-show-section-hdr"><i class="material-icons">person</i><span>Datos del Remitente</span></h6>
                <table class="striped">
                    <tbody>
                        <tr><td>Radicado</td><td><strong>#{{ $pqrsf->id }}</strong></td></tr>
                        <tr><td>Tipo</td><td><span class="cmi-badge-purple">{{ $pqrsf->type }}</span></td></tr>
                        <tr><td>Estado</td><td><span class="{{ $statusCls }}">{{ $pqrsf->status }}</span></td></tr>
                        <tr><td>Nombre</td><td>{{ $pqrsf->name }}</td></tr>
                        <tr><td>Correo</td><td><a href="mailto:{{ $pqrsf->email }}" style="color:#15803d;font-weight:700;">{{ $pqrsf->email }}</a></td></tr>
                        <tr><td>Teléfono</td><td>{{ $pqrsf->phone ?: 'No registrado' }}</td></tr>
                        <tr><td>Fecha</td><td>{{ $pqrsf->created_at ? $pqrsf->created_at->format('d/m/Y H:i') : '—' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <h6 class="cmi-show-section-hdr"><i class="material-icons">description</i><span>Contenido de la Solicitud</span></h6>
                <p style="margin:0 0 12px;font-size:14px;color:#0f172a;">
                    <strong>Asunto:</strong> {{ $pqrsf->subject ?: 'Sin asunto especificado' }}
                </p>
                <div style="background:#f8fafc;border:1px solid #e2e8f0;padding:16px 18px;border-radius:12px;color:#1e293b;line-height:1.65;font-size:13.8px;">
                    {!! nl2br(e($pqrsf->message)) !!}
                </div>

                <div class="cmi-form-footer" style="margin-top:20px;">
                    <a href="{{ route('backoffice.pqrsf.index') }}" class="cmi-btn-cancel">
                        <i class="material-icons" style="font-size:17px;">arrow_back</i> Volver
                    </a>
                    <a href="{{ route('backoffice.pqrsf.edit', $pqrsf) }}" class="cmi-btn-save">
                        <i class="material-icons" style="font-size:17px;">edit</i> Actualizar Estado
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
