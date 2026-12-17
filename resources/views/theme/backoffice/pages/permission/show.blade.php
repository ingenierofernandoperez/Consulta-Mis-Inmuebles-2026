@extends('theme.backoffice.layouts.admin')

@section('title', 'Permiso: ' . $permission->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.permission.index') }}" style="color:black;">Permisos</a></li>
    <li class="breadcrumb-item active">{{ $permission->name }}</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'vpn_key',
        'title' => 'Permiso: ' . $permission->name,
        'subtitle' => 'Prefijo: ' . $permission->slug . ' · Rol: ' . (optional($permission->role)->name ?: 'Sin rol'),
        'actions' => [
            ['url' => route('backoffice.permission.edit', $permission), 'label' => 'Editar Permiso', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.permission.create', ['role_id' => $permission->role_id]), 'label' => 'Crear Otro', 'icon' => 'add'],
            ['url' => route('backoffice.permission.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    <div class="cmi-detail-grid">
        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">info</i>
                    <div><h6>Detalle del Permiso</h6></div>
                </div>
                <table class="cmi-kv-table">
                    <tr><th>ID</th><td>#{{ $permission->id }}</td></tr>
                    <tr><th>Permiso</th><td>{{ $permission->name }}</td></tr>
                    <tr><th>Prefijo</th><td><code class="cmi-code-pill">{{ $permission->slug }}</code></td></tr>
                    <tr>
                        <th>Rol Asociado</th>
                        <td>
                            @if($permission->role)
                                <a href="{{ route('backoffice.role.show', $permission->role) }}" class="cmi-badge-blue" style="text-decoration:none;">{{ $permission->role->name }}</a>
                            @else
                                <span class="cmi-muted">Sin rol</span>
                            @endif
                        </td>
                    </tr>
                    <tr><th>Estado</th><td>{!! $permission->deleted_at ? '<span class="cmi-badge-red">Eliminado</span>' : '<span class="cmi-badge-green">Activo</span>' !!}</td></tr>
                    <tr><th>Creado</th><td>{{ $permission->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $permission->updatedData() }}</td></tr>
                </table>
                @if(!empty(trim(strip_tags((string) $permission->description))))
                    <div style="margin-top:12px;padding:12px;background:#f8fafc;border-radius:9px;border:1px solid #e2e8f0;font-size:0.86rem;color:#334155;">
                        {!! $permission->description !!}
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">group</i>
                    <div>
                        <h6>Usuarios con este Permiso ({{ $permission->users->count() }})</h6>
                        <p>Cuentas que tienen habilitada esta acción actualmente.</p>
                    </div>
                </div>
                @if($permission->users->isEmpty())
                    <p class="cmi-muted">Ningún usuario tiene asignado este permiso todavía.</p>
                @else
                    <div class="cmi-check-grid">
                        @foreach($permission->users as $u)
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
