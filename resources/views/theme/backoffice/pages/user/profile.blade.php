@extends('theme.backoffice.layouts.admin')

@section('title', 'Mi Perfil | ' . $user->fullname)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.user.index') }}" style="color:black;">Usuarios</a></li>
    <li class="breadcrumb-item active">Mi Perfil</li>
@endsection

@section('content')
@php
    $photoUrl = !empty($user->photo) ? url('images/users/photos/' . $user->photo) : url('images/users/photos/photo_default.jpg');
    $fallbackPhoto = url('images/users/photos/photo_default.jpg');
    $defaultPropImg = url('properties/images/main_photo/image_default.png');
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'account_circle',
        'title' => 'Mi Perfil: ' . ($user->fullname ?: $user->name),
        'subtitle' => ($user->list_roles() ?: 'Usuario') . ' · ' . ($user->email ?: ''),
        'actions' => [
            ['url' => route('backoffice.user.edit', $user), 'label' => 'Editar Datos', 'icon' => 'edit', 'primary' => true],
            ['url' => route('backoffice.user.profile_edit_password'), 'label' => 'Cambiar Contraseña', 'icon' => 'lock'],
            ['url' => route('backoffice.user.carnet', $user), 'label' => 'Mi Carnet PDF', 'icon' => 'contact_mail', 'blank' => true],
        ],
    ])

    <div class="cmi-detail-grid">
        <div class="card">
            <div class="card-content" style="text-align:center;">
                <img src="{{ $photoUrl }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" alt="{{ $user->fullname }}" class="cmi-avatar-lg" style="margin:0 auto 12px;display:block;">
                <h6 style="margin:0;font-weight:800;color:#0f172a;">{{ $user->fullname }}</h6>
                <p class="cmi-muted" style="font-size:0.84rem;margin:4px 0 12px;">{{ $user->email }}</p>

                <div style="margin-bottom:14px;">
                    @foreach($user->roles as $r)
                        <span class="cmi-badge-purple">{{ $r->name }}</span>
                    @endforeach
                    @foreach($user->positions as $p)
                        <span class="cmi-badge-green">{{ $p->name }}</span>
                    @endforeach
                </div>

                <table class="cmi-kv-table" style="text-align:left;">
                    <tr><th>Documento</th><td>{{ $user->document ?: '-' }}</td></tr>
                    <tr><th>Teléfono</th><td>{{ $user->phone ?: '-' }}</td></tr>
                    <tr><th>Ubicación</th><td>{{ implode(', ', array_filter([optional($user->city)->city_name, optional($user->state)->state_name, optional($user->country)->country_name])) ?: 'No definida' }}</td></tr>
                    <tr><th>Especialidades</th><td>{{ $user->list_specialities() ?: 'Ninguna' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">domain</i>
                    <div>
                        <h6>Mis Inmuebles Activos ({{ count($properties) }})</h6>
                        <p>Propiedades asignadas actualmente a tu cuenta como agente responsable.</p>
                    </div>
                </div>

                @if($properties->isEmpty())
                    <p class="cmi-muted" style="margin:0;">Aún no tienes inmuebles activos asignados.</p>
                @else
                    <div class="cmi-check-grid">
                        @foreach($properties as $property)
                            @php
                                $propImg = !empty($property->main_photo)
                                    ? url('properties/photos/' . $property->code . '/main/' . $property->main_photo)
                                    : $defaultPropImg;
                            @endphp
                            <a href="{{ url('detalle-de-inmueble', $property) }}" target="_blank" style="text-decoration:none;border:1px solid #e2e8f0;border-radius:11px;overflow:hidden;background:#fff;display:block;">
                                <img src="{{ $propImg }}" onerror="this.onerror=null;this.src='{{ $defaultPropImg }}';" alt="{{ $property->title }}" style="width:100%;height:135px;object-fit:cover;display:block;">
                                <div style="padding:10px 12px;">
                                    <span class="cmi-code-mini">{{ $property->code }}</span>
                                    <strong style="display:block;color:#0f172a;font-size:0.86rem;margin-top:4px;">{{ \Illuminate\Support\Str::limit($property->title, 52) }}</strong>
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
