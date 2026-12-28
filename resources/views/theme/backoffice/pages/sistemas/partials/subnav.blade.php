<div class="cmi-erp-nav">
    <a href="{{ route('backoffice.sistemas.index') }}" class="{{ request()->routeIs('backoffice.sistemas.index') ? 'is-active' : '' }}">
        <i class="material-icons">memory</i> Salud e Infraestructura
    </a>
    <a href="{{ route('backoffice.sistemas.assets') }}" class="{{ request()->routeIs('backoffice.sistemas.assets*') ? 'is-active' : '' }}">
        <i class="material-icons">devices</i> Activos TI, Licencias y SSL
    </a>
    <a href="{{ route('backoffice.sistemas.tickets') }}" class="{{ request()->routeIs('backoffice.sistemas.tickets*') ? 'is-active' : '' }}">
        <i class="material-icons">support_agent</i> Mesa de Ayuda TI
    </a>
    <a href="{{ route('backoffice.sistemas.audit') }}" class="{{ request()->routeIs('backoffice.sistemas.audit*') ? 'is-active' : '' }}">
        <i class="material-icons">security</i> Auditoría y Logs
    </a>
    <a href="{{ route('backoffice.sistemas.settings') }}" class="{{ request()->routeIs('backoffice.sistemas.settings*') ? 'is-active' : '' }}">
        <i class="material-icons">tune</i> Parámetros Globales (2020–2026)
    </a>
    <a href="{{ route('backoffice.sistemas.variables') }}" class="{{ request()->routeIs('backoffice.sistemas.variables*') ? 'is-active' : '' }}">
        <i class="material-icons">code</i> Variables Dinámicas (Todos los Módulos)
    </a>
</div>
