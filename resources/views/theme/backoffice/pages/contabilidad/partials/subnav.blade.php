<div class="cmi-erp-nav">
    <a href="{{ route('backoffice.contabilidad.index') }}" class="{{ request()->routeIs('backoffice.contabilidad.index') ? 'is-active' : '' }}">
        <i class="material-icons">account_balance</i> Panel Contable
    </a>
    <a href="{{ route('backoffice.contabilidad.puc') }}" class="{{ request()->routeIs('backoffice.contabilidad.puc*') ? 'is-active' : '' }}">
        <i class="material-icons">account_tree</i> Plan Único de Cuentas (PUC)
    </a>
    <a href="{{ route('backoffice.contabilidad.entries') }}" class="{{ request()->routeIs('backoffice.contabilidad.entries*') ? 'is-active' : '' }}">
        <i class="material-icons">menu_book</i> Libro Diario y Asientos
    </a>
    <a href="{{ route('backoffice.contabilidad.vouchers') }}" class="{{ request()->routeIs('backoffice.contabilidad.vouchers*') ? 'is-active' : '' }}">
        <i class="material-icons">receipt_long</i> Facturas, CxC y Gastos CxP
    </a>
    <a href="{{ route('backoffice.contabilidad.reports') }}" class="{{ request()->routeIs('backoffice.contabilidad.reports*') ? 'is-active' : '' }}">
        <i class="material-icons">assessment</i> Estados Financieros y Tributarios
    </a>
</div>
