@extends('theme.backoffice.layouts.admin')

@section('title', 'Especialidad: ' . $speciality->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.speciality.index') }}" style="color:black;">Especialidades</a></li>
    <li class="breadcrumb-item active">{{ $speciality->name }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'school',
        'title' => 'Especialidad: ' . $speciality->name,
        'subtitle' => ($users ?? collect())->count() . ' usuario(s) con esta especialidad asignada.',
        'actions' => [
            ['url' => route('backoffice.speciality.edit', $speciality), 'label' => 'Editar Especialidad', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.speciality.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-detail-grid">
        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">info</i>
                    <div><h6>Detalle de la Especialidad</h6></div>
                </div>
                <table class="cmi-kv-table">
                    <tr><th>ID</th><td>#{{ $speciality->id }}</td></tr>
                    <tr><th>Especialidad</th><td>{{ $speciality->name }}</td></tr>
                    <tr><th>Estado</th><td>{!! $speciality->deleted_at ? '<span class="cmi-badge-red">Eliminada</span>' : (($speciality->active ?? 'Si') === 'Si' ? '<span class="cmi-badge-green">Activa</span>' : '<span class="cmi-badge-amber">Inactiva</span>') !!}</td></tr>
                    <tr><th>Creada</th><td>{{ $speciality->createdData() }}</td></tr>
                    <tr><th>Actualizada</th><td>{{ $speciality->updatedData() }}</td></tr>
                </table>
                @if(!empty(trim(strip_tags((string) $speciality->description))))
                    @php
                        $rawDesc = (string) $speciality->description;
                        $isPlain = strip_tags($rawDesc) === $rawDesc;
                    @endphp
                    <div style="margin-top:14px;padding:15px 16px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;font-size:0.9rem;line-height:1.65;color:#1e293b;">
                        {!! $isPlain ? nl2br(e($rawDesc)) : $rawDesc !!}
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">group</i>
                    <div>
                        <h6>Usuarios con esta Especialidad ({{ ($users ?? collect())->count() }})</h6>
                        <p>Profesionales asignados actualmente a {{ $speciality->name }}.</p>
                    </div>
                </div>
                @if(empty($users) || $users->isEmpty())
                    <p class="cmi-muted">Ningún usuario tiene asignada esta especialidad todavía.</p>
                @else
                    <div class="cmi-check-grid">
                        @foreach($users as $u)
                            <a href="{{ route('backoffice.user.show', $u) }}" class="cmi-check-card" style="text-decoration:none;align-items:center;">
                                <i class="material-icons" style="color:#b45309;">person</i>
                                <div class="cmi-check-card-body">
                                    <strong>{{ $u->fullname ?: trim($u->name . ' ' . $u->last_name) }}</strong>
                                    <small>{{ $u->email }}</small>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
