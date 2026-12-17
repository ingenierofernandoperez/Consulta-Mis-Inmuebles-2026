@extends('theme.backoffice.layouts.admin')

@section('title', 'Rol: ' . $role->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.role.index') }}" style="color:black;">Roles</a></li>
    <li class="breadcrumb-item active">{{ $role->name }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'security',
        'title' => 'Rol: ' . $role->name,
        'subtitle' => 'Prefijo técnico: ' . $role->slug . ' · ' . $permissions->count() . ' permisos · ' . ($users ?? collect())->count() . ' usuarios asignados.',
        'actions' => [
            ['url' => route('backoffice.permission.create', ['role_id' => $role->id]), 'label' => '+ Nuevo Permiso', 'icon' => 'vpn_key', 'primary' => true],
            ['url' => route('backoffice.role.edit', $role), 'label' => 'Editar Rol', 'icon' => 'edit'],
            ['url' => route('backoffice.role.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-detail-grid">
        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">info</i>
                    <div><h6>Resumen del Rol</h6></div>
                </div>
                <table class="cmi-kv-table">
                    <tr><th>ID</th><td>#{{ $role->id }}</td></tr>
                    <tr><th>Nombre</th><td>{{ $role->name }}</td></tr>
                    <tr><th>Prefijo</th><td><code class="cmi-code-pill">{{ $role->slug }}</code></td></tr>
                    <tr><th>Estado</th><td>{!! $role->deleted_at ? '<span class="cmi-badge-red">Eliminado</span>' : '<span class="cmi-badge-green">Activo</span>' !!}</td></tr>
                    <tr><th>Creado</th><td>{{ $role->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $role->updatedData() }}</td></tr>
                </table>
                @if(!empty(trim(strip_tags((string) $role->description))))
                    <div style="margin-top:12px;padding:12px;background:#f8fafc;border-radius:9px;border:1px solid #e2e8f0;font-size:0.86rem;color:#334155;">
                        {!! $role->description !!}
                    </div>
                @endif
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head" style="justify-content:space-between;flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <i class="material-icons">vpn_key</i>
                            <div>
                                <h6>Permisos de este Rol ({{ $permissions->count() }})</h6>
                                <p>Listado real de permisos configurados para {{ $role->name }}.</p>
                            </div>
                        </div>
                        <a href="{{ route('backoffice.permission.create', ['role_id' => $role->id]) }}" class="cmi-btn-save" style="padding:7px 13px;font-size:0.8rem;">+ Agregar Permiso</a>
                    </div>

                    @if($permissions->isEmpty())
                        <p class="cmi-muted">Este rol aún no tiene permisos registrados.</p>
                    @else
                        <div class="cmi-check-grid">
                            @foreach($permissions as $perm)
                                <a href="{{ route('backoffice.permission.show', $perm) }}" class="cmi-check-card" style="text-decoration:none;">
                                    <i class="material-icons" style="color:#1b5e20;font-size:20px;">check_circle</i>
                                    <div class="cmi-check-card-body">
                                        <strong>{{ $perm->name }}</strong>
                                        <small><code class="cmi-code-pill">{{ $perm->slug }}</code></small>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">group</i>
                        <div>
                            <h6>Usuarios con este Rol ({{ ($users ?? collect())->count() }})</h6>
                            <p>Personas que tienen actualmente asignado este perfil.</p>
                        </div>
                    </div>
                    @if(empty($users) || $users->isEmpty())
                        <p class="cmi-muted">Ningún usuario tiene asignado este rol todavía.</p>
                    @else
                        <div class="cmi-check-grid">
                            @foreach($users as $u)
                                <a href="{{ route('backoffice.user.show', $u) }}" class="cmi-check-card" style="text-decoration:none;align-items:center;">
                                    <i class="material-icons" style="color:#1d4ed8;">person</i>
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
</div>
@endsection
