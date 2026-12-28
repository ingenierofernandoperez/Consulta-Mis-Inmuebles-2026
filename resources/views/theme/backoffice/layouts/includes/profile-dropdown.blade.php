@php
    $__pu = auth()->user();
    $__pIsRealSuper = $__pu ? \App\Services\AccessMatrixService::realUserIsSuperAdmin($__pu) : false;
    $__pIsPreview = $__pu ? \App\Services\AccessMatrixService::isPreviewActive($__pu) : false;
    $__pPreviewMeta = $__pIsPreview ? \App\Services\AccessMatrixService::activePreviewMeta($__pu) : null;
    $__pEffectiveSlugs = $__pu ? \App\Services\AccessMatrixService::effectiveRoleSlugs($__pu) : [];
    $__pRoleLabel = $__pIsPreview
        ? ('Simulando: ' . ($__pPreviewMeta['name'] ?? 'Rol'))
        : (count($__pEffectiveSlugs) ? ucfirst(str_replace('-', ' ', $__pEffectiveSlugs[0])) : 'Usuario');
@endphp
<ul class="dropdown-content" id="profile-dropdown">
    <li style="padding:12px 16px;background:linear-gradient(135deg,#0f291e,#166534);color:#fff;pointer-events:none;">
        <div style="font-weight:800;font-size:13.5px;line-height:1.25;">{{ optional($__pu)->fullname ?: optional($__pu)->name ?: 'Administrador' }}</div>
        <div style="font-size:11px;color:#bbf7d0;margin-top:2px;">{{ optional($__pu)->email }}</div>
        <div style="margin-top:5px;">
            <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:800;background:{{ $__pIsPreview ? '#f59e0b' : 'rgba(255,255,255,.16)' }};color:{{ $__pIsPreview ? '#0f172a' : '#fff' }};">
                {{ $__pRoleLabel }}
            </span>
        </div>
    </li>
    <li><a href="{{ route('backoffice.user.profile') }}"><i class="material-icons">person_outline</i> Mi Perfil</a></li>
    <li><a href="{{ route('backoffice.user.profile_edit_password') }}"><i class="material-icons">lock_open</i> Cambiar Contraseña</a></li>
    <li><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">notifications_active</i> Mis Notificaciones</a></li>
    <li><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i> Manual Operativo 3D</a></li>
    @if($__pIsRealSuper)
    <li class="divider"></li>
        @if($__pIsPreview)
        <li><a href="{{ route('backoffice.sistemas.access_matrix.preview_stop') }}" style="color:#b45309 !important;font-weight:700;"><i class="material-icons" style="color:#d97706 !important;">logout</i> Salir Modo Prueba</a></li>
        @else
        <li><a href="{{ route('backoffice.sistemas.access_matrix') }}"><i class="material-icons">admin_panel_settings</i> Probar Acceso por Rol</a></li>
        @endif
    @endif
    <li class="divider"></li>
    <li><a href="{{ url('/') }}" target="_blank"><i class="material-icons">public</i> Ver Sitio Web</a></li>
    @if($__pu && \App\Services\AccessMatrixService::canAccessModule($__pu, 'sistemas_infra'))
    <li><a href="{{ url('/depurar') }}"><i class="material-icons">cached</i> Depurar Caché</a></li>
    @endif
    <li class="divider"></li>
    <li>
        <a href="{{ route('logout') }}" style="color:#b91c1c !important;" onclick="event.preventDefault(); document.getElementById('logout').submit();">
            <i class="material-icons" style="color:#dc2626 !important;">exit_to_app</i> Cerrar Sesión
        </a>
    </li>
</ul>
<form id="logout" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
</form>
