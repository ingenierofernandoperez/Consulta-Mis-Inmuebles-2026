@extends('theme.backoffice.layouts.admin')

@section('title', 'Detalle de PQRSF')

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.pqrsf.index') }}" style="color:black;">PQRSF</a></li>
    <li class="breadcrumb-item active">Detalle</li>
@endsection

@section('content')
<div class="row">
    <div class="col s12 m8 offset-m2">
        <div class="card">
            <div class="card-content">
                <span class="card-title">PQRSF #{{ $pqrsf->id }} - {{ $pqrsf->type }}</span>
                <p><strong>Nombre:</strong> {{ $pqrsf->name }}</p>
                <p><strong>Email:</strong> {{ $pqrsf->email }}</p>
                <p><strong>Teléfono:</strong> {{ $pqrsf->phone ?? 'N/A' }}</p>
                <p><strong>Asunto:</strong> {{ $pqrsf->subject ?? 'N/A' }}</p>
                <p><strong>Estado:</strong> {{ $pqrsf->status }}</p>
                <p><strong>Fecha de creación:</strong> {{ $pqrsf->created_at }}</p>
                
                <h6 style="margin-top:20px; font-weight:bold;">Mensaje:</h6>
                <div style="background-color:#f9f9f9; padding:15px; border-radius:5px; margin-top:10px;">
                    {!! nl2br(e($pqrsf->message)) !!}
                </div>
            </div>
            <div class="card-action">
                <a href="{{ route('backoffice.pqrsf.index') }}" class="btn grey">Volver</a>
                <a href="{{ route('backoffice.pqrsf.edit', $pqrsf) }}" class="btn green">Cambiar Estado</a>
            </div>
        </div>
    </div>
</div>
@endsection
