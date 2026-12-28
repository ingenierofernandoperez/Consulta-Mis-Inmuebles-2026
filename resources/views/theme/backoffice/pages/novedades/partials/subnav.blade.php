<div class="cmi-erp-nav">
    <a href="{{ route('backoffice.novedades.index') }}" class="{{ request()->routeIs('backoffice.novedades.index') ? 'is-active' : '' }}">
        <i class="material-icons">list_alt</i> Listado de Novedades
    </a>
    <a href="{{ route('backoffice.novedades.create') }}" class="{{ request()->routeIs('backoffice.novedades.create') ? 'is-active' : '' }}">
        <i class="material-icons">add_circle</i> Registrar Novedad
    </a>
    <a href="{{ route('backoffice.novedades.reports', ['group_by' => 'day']) }}" class="{{ request()->routeIs('backoffice.novedades.reports*') && request('group_by', 'day') === 'day' ? 'is-active' : '' }}">
        <i class="material-icons">today</i> Reporte por Día
    </a>
    <a href="{{ route('backoffice.novedades.reports', ['group_by' => 'week']) }}" class="{{ request()->routeIs('backoffice.novedades.reports*') && request('group_by') === 'week' ? 'is-active' : '' }}">
        <i class="material-icons">date_range</i> Reporte por Semana
    </a>
    <a href="{{ route('backoffice.novedades.reports', ['group_by' => 'month']) }}" class="{{ request()->routeIs('backoffice.novedades.reports*') && request('group_by') === 'month' ? 'is-active' : '' }}">
        <i class="material-icons">calendar_month</i> Reporte por Mes
    </a>
    <a href="{{ route('backoffice.novedades.reports', ['group_by' => 'year']) }}" class="{{ request()->routeIs('backoffice.novedades.reports*') && request('group_by') === 'year' ? 'is-active' : '' }}">
        <i class="material-icons">event_note</i> Reporte por Año
    </a>
</div>
