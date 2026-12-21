@php
    $__pu = auth()->user();
@endphp
<ul class="dropdown-content" id="profile-dropdown">
    <li style="padding:12px 16px;background:linear-gradient(135deg,#0f291e,#166534);color:#fff;pointer-events:none;">
        <div style="font-weight:800;font-size:13.5px;line-height:1.25;">{{ optional($__pu)->fullname ?: optional($__pu)->name ?: 'Administrador' }}</div>
        <div style="font-size:11px;color:#bbf7d0;margin-top:2px;">{{ optional($__pu)->email }}</div>
    </li>
    <li><a href="{{ route('backoffice.user.profile') }}"><i class="material-icons">person_outline</i> Mi Perfil</a></li>
    <li><a href="{{ route('backoffice.user.profile_edit_password') }}"><i class="material-icons">lock_open</i> Cambiar Contraseña</a></li>
    <li><a href="{{ route('backoffice.notification.inbox') }}"><i class="material-icons">notifications_active</i> Mis Notificaciones</a></li>
    <li><a href="{{ route('frontoffice.manual.ingresar-inmueble') }}" target="_blank"><i class="material-icons">import_contacts</i> Manual Operativo 3D</a></li>
    <li class="divider"></li>
    <li><a href="{{ url('/') }}" target="_blank"><i class="material-icons">public</i> Ver Sitio Web</a></li>
    <li><a href="{{ url('/depurar') }}"><i class="material-icons">cached</i> Depurar Caché</a></li>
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
