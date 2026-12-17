@extends('theme.backoffice.layouts.admin')

@section('title', 'Cargo: ' . $position->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.position.index') }}" style="color:black;">Cargos</a></li>
    <li class="breadcrumb-item active">{{ $position->name }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'work_outline',
        'title' => 'Cargo: ' . $position->name,
        'subtitle' => ($users ?? collect())->count() . ' usuario(s) con este cargo asignado.',
        'actions' => [
            ['url' => route('backoffice.position.edit', $position), 'label' => 'Editar Cargo', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.position.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-detail-grid">
        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">info</i>
                    <div><h6>Detalle del Cargo</h6></div>
                </div>
                <table class="cmi-kv-table">
                    <tr><th>ID</th><td>#{{ $position->id }}</td></tr>
                    <tr><th>Cargo</th><td>{{ $position->name }}</td></tr>
                    <tr><th>Estado</th><td>{!! $position->deleted_at ? '<span class="cmi-badge-red">Eliminado</span>' : (($position->active ?? 'Si') === 'Si' ? '<span class="cmi-badge-green">Activo</span>' : '<span class="cmi-badge-amber">Inactivo</span>') !!}</td></tr>
                    <tr><th>Creado</th><td>{{ $position->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $position->updatedData() }}</td></tr>
                </table>
                @if(!empty(trim(strip_tags((string) $position->description))))
                    <div style="margin-top:12px;padding:12px;background:#f8fafc;border-radius:9px;border:1px solid #e2e8f0;font-size:0.86rem;color:#334155;">
                        {!! $position->description !!}
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">group</i>
                    <div>
                        <h6>Usuarios con este Cargo ({{ ($users ?? collect())->count() }})</h6>
                        <p>Colaboradores asignados actualmente a {{ $position->name }}.</p>
                    </div>
                </div>
                @if(empty($users) || $users->isEmpty())
                    <p class="cmi-muted">Ningún usuario tiene asignado este cargo todavía.</p>
                @else
                    <div class="cmi-check-grid">
                        @foreach($users as $u)
                            <a href="{{ route('backoffice.user.show', $u) }}" class="cmi-check-card" style="text-decoration:none;align-items:center;">
                                <i class="material-icons" style="color:#1b5e20;">person</i>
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
