<div class="cmi-erp-nav">
    <a href="{{ route('backoffice.rrhh.index') }}" class="{{ request()->routeIs('backoffice.rrhh.index') ? 'is-active' : '' }}">
        <i class="material-icons">dashboard</i> Panel RRHH 2026
    </a>
    <a href="{{ route('backoffice.rrhh.contracts') }}" class="{{ request()->routeIs('backoffice.rrhh.contracts*') ? 'is-active' : '' }}">
        <i class="material-icons">assignment</i> Contratos (8 Clases)
    </a>
    <a href="{{ route('backoffice.rrhh.payrolls') }}" class="{{ request()->routeIs('backoffice.rrhh.payrolls*') ? 'is-active' : '' }}">
        <i class="material-icons">payments</i> Nómina y Costos
    </a>
    <a href="{{ route('backoffice.rrhh.leaves') }}" class="{{ request()->routeIs('backoffice.rrhh.leaves*') ? 'is-active' : '' }}">
        <i class="material-icons">event_available</i> Licencias Remuneradas
    </a>
    <a href="{{ route('backoffice.rrhh.disciplinary') }}" class="{{ request()->routeIs('backoffice.rrhh.disciplinary*') ? 'is-active' : '' }}">
        <i class="material-icons">gavel</i> Disciplinarios (Art. 115)
    </a>
    <a href="{{ route('backoffice.rrhh.regulations') }}" class="{{ request()->routeIs('backoffice.rrhh.regulations*') ? 'is-active' : '' }}">
        <i class="material-icons">menu_book</i> Reglamento (RIT)
    </a>
    <a href="{{ route('backoffice.rrhh.simulator') }}" class="{{ request()->routeIs('backoffice.rrhh.simulator*') ? 'is-active' : '' }}">
        <i class="material-icons">calculate</i> Simulador Costos y SENA
    </a>
</div>
