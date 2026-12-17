@extends('theme.backoffice.layouts.admin')

@section('title', 'Usuario: ' . $user->fullname)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">{{ $user->fullname }}</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.edit', $user) }}">Editar</a></li>
    @if(auth()->check() && auth()->user()->has_role(config('app.administrador_role')))
        <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_role', $user) }}">Asignar roles</a></li>
        <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_permission', $user) }}">Asignar permisos</a></li>
        <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_position', $user) }}">Asignar cargos</a></li>
        <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.assign_speciality', $user) }}">Asignar especialidades</a></li>
    @endif
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.user.carnet', $user) }}" target="_blank">Carnet PDF</a></li>
@endsection

@section('content')
@php
    $isAdmin = auth()->check() && auth()->user()->has_role(config('app.administrador_role'));
    $photoUrl = !empty($user->photo) ? url('images/users/photos/' . $user->photo) : url('images/users/photos/photo_default.jpg');
    $fallbackPhoto = url('images/users/photos/photo_default.jpg');
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'person',
        'title' => $user->fullname ?: trim($user->name . ' ' . $user->last_name),
        'subtitle' => 'Documento: ' . ($user->document ?: 'Sin documento') . ' · Correo: ' . ($user->email ?: 'Sin correo'),
        'actions' => [
            ['url' => route('backoffice.user.edit', $user), 'label' => 'Editar Usuario', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.user.carnet', $user), 'label' => 'Carnet PDF', 'icon' => 'badge', 'blank' => true],
            ['url' => route('backoffice.user.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ],
    ])

    @if($isAdmin)
    <div class="cmi-subnav-tabs">
        <a href="{{ route('backoffice.user.show', $user) }}" class="cmi-subnav-tab is-active"><i class="material-icons">person</i> Ficha General</a>
        <a href="{{ route('backoffice.user.assign_role', $user) }}" class="cmi-subnav-tab"><i class="material-icons">security</i> Roles ({{ $user->roles->count() }})</a>
        <a href="{{ route('backoffice.user.assign_permission', $user) }}" class="cmi-subnav-tab"><i class="material-icons">vpn_key</i> Permisos ({{ $user->permissions->count() }})</a>
        <a href="{{ route('backoffice.user.assign_position', $user) }}" class="cmi-subnav-tab"><i class="material-icons">work_outline</i> Cargos ({{ $user->positions->count() }})</a>
        <a href="{{ route('backoffice.user.assign_speciality', $user) }}" class="cmi-subnav-tab"><i class="material-icons">school</i> Especialidades ({{ $user->specialities->count() }})</a>
    </div>
    @endif

    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">home_work</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $activePropertiesCount ?? 0 }}</div>
                <div class="cmi-kpi-lbl">Inmuebles Activos ({{ $propertiesCount ?? 0 }} total)</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">security</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $user->roles->count() }}</div>
                <div class="cmi-kpi-lbl">Roles Asignados</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">vpn_key</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $user->permissions->count() }}</div>
                <div class="cmi-kpi-lbl">Permisos Activos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">workspace_premium</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $user->positions->count() + $user->specialities->count() }}</div>
                <div class="cmi-kpi-lbl">Cargos y Especialidades</div>
            </div>
        </div>
    </div>

    <div class="cmi-detail-grid">
        {{-- Columna lateral: Avatar y Resumen --}}
        <div class="card">
            <div class="card-content" style="text-align:center;">
                <img src="{{ $photoUrl }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" alt="{{ $user->fullname }}" class="cmi-avatar-lg" style="margin:0 auto 12px;display:block;">
                <h6 style="margin:0;font-weight:800;color:#0f172a;">{{ $user->fullname }}</h6>
                <p class="cmi-muted" style="margin:4px 0 12px;font-size:0.84rem;">ID #{{ $user->id }} @if($user->code) · Cód. {{ $user->code }} @endif</p>

                <div style="margin-bottom:14px;">
                    @if($user->deleted_at)
                        <span class="cmi-badge-red">En Papelera</span>
                    @elseif($user->active === 'Si')
                        <span class="cmi-badge-green">Cuenta Activa</span>
                    @else
                        <span class="cmi-badge-amber">Cuenta Inactiva</span>
                    @endif
                    @if($user->email_verified_at)
                        <span class="cmi-badge-blue">Email Verificado</span>
                    @else
                        <span class="cmi-badge-slate">Sin Verificar</span>
                    @endif
                </div>

                <table class="cmi-kv-table" style="text-align:left;margin-top:12px;">
                    <tr><th>Registrado</th><td>{{ $user->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $user->updatedData() }}</td></tr>
                    @if($user->deleted_at)
                        <tr><th>Eliminado</th><td>{{ $user->deletedData() }}</td></tr>
                    @endif
                    <tr><th>Tipo Persona</th><td>{{ optional($user->typepeople)->name ?: 'Sin definir' }}</td></tr>
                    <tr><th>Género</th><td>{{ optional($user->gender)->name ?: 'Sin definir' }}</td></tr>
                    <tr><th>Nacimiento</th><td>{{ $user->happy() }} @if($user->dob) ({{ $user->age() }}) @endif</td></tr>
                </table>

                @if(!empty($user->qrcode) && file_exists(public_path('images/users/qrcodes/' . $user->qrcode)))
                    <div style="margin-top:16px;padding-top:14px;border-top:1px solid #f1f5f9;">
                        <small class="cmi-muted" style="display:block;margin-bottom:8px;font-weight:700;">Código QR del Perfil</small>
                        <img src="{{ url('images/users/qrcodes/' . $user->qrcode) }}" alt="QR {{ $user->fullname }}" style="width:130px;height:130px;border-radius:8px;border:1px solid #e2e8f0;padding:4px;">
                    </div>
                @endif
            </div>
        </div>

        {{-- Columna principal: Datos completos y Permisos/Roles reales --}}
        <div>
            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">contact_mail</i>
                        <div>
                            <h6>Información Personal y Contacto</h6>
                            <p>Datos verificados de identificación, teléfono, correo y domicilio.</p>
                        </div>
                    </div>
                    <div class="cmi-form-grid cols-2">
                        <table class="cmi-kv-table">
                            <tr><th>Tipo Documento</th><td>{{ optional($user->typedocument)->name ?: 'No registrado' }}</td></tr>
                            <tr><th>Documento</th><td>{{ $user->document ?: 'No registrado' }}</td></tr>
                            <tr><th>Email Particular</th><td>@if($user->email)<a href="mailto:{{ $user->email }}" style="color:#1b5e20;">{{ $user->email }}</a>@else - @endif</td></tr>
                            <tr><th>Email Corporativo</th><td>@if($user->email_two)<a href="mailto:{{ $user->email_two }}" style="color:#1b5e20;">{{ $user->email_two }}</a>@else - @endif</td></tr>
                            <tr><th>Celular Particular</th><td>{{ $user->phone ?: '-' }} @if($user->is_whatsapp === 'Si')<span class="cmi-badge-green">WhatsApp</span>@endif</td></tr>
                            <tr><th>Celular Corporativo</th><td>{{ $user->phone_two ?: '-' }} @if($user->is_whatsapp_two === 'Si')<span class="cmi-badge-green">WhatsApp</span>@endif</td></tr>
                        </table>
                        <table class="cmi-kv-table">
                            <tr><th>País</th><td>{{ optional($user->country)->country_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Departamento</th><td>{{ optional($user->state)->state_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Ciudad</th><td>{{ optional($user->city)->city_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Barrio</th><td>{{ optional($user->neighborhood)->neighborhood_name ?: 'No registrado' }}</td></tr>
                            <tr><th>Dirección</th><td>{{ $user->fulladdress ?: ($user->address ?: 'No registrada') }}</td></tr>
                            <tr><th>Código Postal</th><td>{{ $user->zipcode ?: '-' }}</td></tr>
                        </table>
                    </div>

                    @if(!empty(trim(strip_tags((string) $user->description))))
                        <div style="margin-top:16px;padding:12px 15px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;">
                            <small style="font-weight:700;color:#475569;display:block;margin-bottom:4px;">Biografía / Frase profesional</small>
                            <div style="color:#1e293b;font-size:0.88rem;">{!! $user->description !!}</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-content">
                    <div class="cmi-form-section-head">
                        <i class="material-icons">admin_panel_settings</i>
                        <div>
                            <h6>Roles, Cargos, Especialidades y Permisos Asignados</h6>
                            <p>Control de acceso y perfil organizacional activo para este usuario.</p>
                        </div>
                    </div>

                    <div style="margin-bottom:14px;">
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Roles:</strong>
                        @forelse($user->roles as $role)
                            <a href="{{ route('backoffice.role.show', $role) }}" class="cmi-badge-purple" style="text-decoration:none;">{{ $role->name }}</a>
                        @empty
                            <span class="cmi-muted">Sin roles asignados</span>
                        @endforelse
                    </div>

                    <div style="margin-bottom:14px;">
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Cargos:</strong>
                        @forelse($user->positions as $pos)
                            <a href="{{ route('backoffice.position.show', $pos) }}" class="cmi-badge-green" style="text-decoration:none;">{{ $pos->name }}</a>
                        @empty
                            <span class="cmi-muted">Sin cargos asignados</span>
                        @endforelse
                    </div>

                    <div style="margin-bottom:14px;">
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Especialidades:</strong>
                        @forelse($user->specialities as $spec)
                            <a href="{{ route('backoffice.speciality.show', $spec) }}" class="cmi-badge-amber" style="text-decoration:none;">{{ $spec->name }}</a>
                        @empty
                            <span class="cmi-muted">Sin especialidades asignadas</span>
                        @endforelse
                    </div>

                    <div>
                        <strong style="font-size:0.82rem;color:#475569;display:block;margin-bottom:6px;">Permisos activos ({{ $user->permissions->count() }}):</strong>
                        @if($user->permissions->isNotEmpty())
                            <div style="max-height:190px;overflow-y:auto;padding:10px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;">
                                @foreach($user->permissions as $perm)
                                    <span class="cmi-badge-blue" title="{{ $perm->slug }}">{{ $perm->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <span class="cmi-muted">Sin permisos directos asignados</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
