@extends('theme.backoffice.layouts.admin')

@section('title', 'Cargo: ' . $position->name)

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.position.index') }}" style="color:black;">Cargos</a></li>
    <li class="breadcrumb-item active">{{ $position->name }}</li>
@endsection

@section('content')
@php
    $assignedIds = ($users ?? collect())->pluck('id')->all();
    $isOn = ($position->active ?? 'Si') === 'Si';
@endphp
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'work',
        'title' => 'Cargo: ' . $position->name,
        'subtitle' => ($position->area ?: 'General') . ' · ' . ($users ?? collect())->count() . ' colaborador(es) asignado(s).',
        'actions' => array_values(array_filter([
            ['url' => route('backoffice.position.edit', $position), 'label' => 'Editar Cargo', 'icon' => 'edit', 'primary' => true],
            ($users ?? collect())->count() > 0
                ? ['url' => route('backoffice.user.carnets', ['position_id' => $position->id]), 'label' => 'Carnets PDF de este Cargo', 'icon' => 'badge', 'blank' => true]
                : null,
            ['url' => route('backoffice.position.index'), 'label' => 'Volver al listado', 'icon' => 'arrow_back'],
        ])),
    ])

    <div class="cmi-detail-grid">
        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">info</i>
                    <div><h6>Detalle del Cargo</h6></div>
                </div>
                <table class="cmi-kv-table">
                    <tr><th>ID</th><td>#{{ $position->id }}</td></tr>
                    <tr><th>Cargo</th><td><strong>{{ $position->name }}</strong></td></tr>
                    <tr><th>Área</th><td><span class="cmi-badge-blue">{{ $position->area ?: 'General' }}</span></td></tr>
                    <tr><th>Orden Jerárquico</th><td>#{{ $position->hierarchy_order ?? 50 }}</td></tr>
                    <tr><th>Estado</th><td>{!! $position->deleted_at ? '<span class="cmi-badge-red">Eliminado</span>' : ($isOn ? '<span class="cmi-badge-green">Activo</span>' : '<span class="cmi-badge-amber">Inactivo</span>') !!}</td></tr>
                    <tr><th>Creado</th><td>{{ $position->createdData() }}</td></tr>
                    <tr><th>Actualizado</th><td>{{ $position->updatedData() }}</td></tr>
                </table>

                @if(!empty(trim(strip_tags((string) $position->description))))
                    <div style="margin-top:12px;padding:12px;background:#f8fafc;border-radius:9px;border:1px solid #e2e8f0;font-size:0.86rem;color:#334155;">
                        <strong style="display:block;color:#14532d;margin-bottom:4px;">Descripción y Responsabilidades:</strong>
                        {!! nl2br(e(strip_tags(html_entity_decode((string) $position->description)))) !!}
                    </div>
                @endif

                <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap;">
                    <form method="POST" action="{{ route('backoffice.position.toggle_active', $position) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-small {{ $isOn ? 'orange darken-3' : 'green darken-3' }} white-text" style="border-radius:8px;">
                            {{ $isOn ? 'Marcar como Inactivo' : 'Activar Cargo' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-content">
                <div class="cmi-form-section-head">
                    <i class="material-icons">group</i>
                    <div>
                        <h6>Colaboradores Asignados ({{ ($users ?? collect())->count() }})</h6>
                        <p>Acceso directo a ficha y carnet corporativo de cada colaborador con este cargo.</p>
                    </div>
                </div>
                @if(empty($users) || $users->isEmpty())
                    <p class="cmi-muted">Ningún usuario tiene asignado este cargo todavía. Usa el panel inferior para asignarlos en 1 clic.</p>
                @else
                    <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(250px, 1fr));gap:10px;">
                        @foreach($users as $u)
                            @php $uName = $u->fullname ?: trim($u->name . ' ' . $u->last_name); @endphp
                            <div style="border:1px solid #e2e8f0;border-radius:11px;padding:11px 12px;background:#f8fafc;display:flex;flex-direction:column;gap:7px;">
                                <div style="display:flex;align-items:center;gap:9px;">
                                    <i class="material-icons" style="color:#1b5e20;">person</i>
                                    <div style="min-width:0;">
                                        <strong style="display:block;color:#0f172a;font-size:0.88rem;">{{ $uName }}</strong>
                                        <small style="color:#64748b;display:block;word-break:break-word;">{{ $u->email }}</small>
                                    </div>
                                </div>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ route('backoffice.user.show', $u) }}" class="btn btn-small green darken-3 white-text" style="height:26px;line-height:26px;padding:0 10px;font-size:11px;border-radius:7px;">Ficha</a>
                                    <a href="{{ route('backoffice.user.carnet', $u) }}" target="_blank" class="btn btn-small blue darken-2 white-text" style="height:26px;line-height:26px;padding:0 10px;font-size:11px;border-radius:7px;">Carnet PDF</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Asignación masiva directa de usuarios a este cargo --}}
    <div class="card" style="margin-top:18px;">
        <div class="card-content">
            <form method="POST" action="{{ route('backoffice.position.sync_users', $position) }}">
                @csrf
                <div class="cmi-filter-bar" style="margin-bottom:12px;">
                    <div>
                        <strong style="color:#0f172a;font-size:0.95rem;">Asignar o quitar usuarios en «{{ $position->name }}»</strong>
                        <span class="cmi-badge-green" id="syncPosCount" style="margin-left:8px;">{{ count($assignedIds) }} seleccionados</span>
                    </div>
                    <input type="text" id="syncPosSearch" class="cmi-filter-select browser-default" placeholder="Buscar usuario...">
                </div>

                <div class="cmi-check-grid" id="syncPosUsersGrid">
                    @foreach($allUsers ?? [] as $u)
                        @php
                            $uName = $u->fullname ?: trim($u->name . ' ' . $u->last_name);
                            $checked = in_array($u->id, $assignedIds, true);
                        @endphp
                        <label class="cmi-check-card {{ $checked ? 'is-checked' : '' }}" data-search="{{ mb_strtolower($uName . ' ' . $u->document . ' ' . $u->email, 'UTF-8') }}">
                            <input type="checkbox" class="sync-pos-chk" name="users[]" value="{{ $u->id }}" {{ $checked ? 'checked' : '' }}>
                            <div class="cmi-check-card-body">
                                <strong>{{ $uName }}</strong>
                                <small>{{ $u->document ? ('Doc. ' . $u->document . ' · ') : '' }}{{ $u->email }}</small>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="cmi-form-footer" style="margin-top:18px;">
                    <button type="submit" class="cmi-btn-save"><i class="material-icons">save</i> Guardar Colaboradores del Cargo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
(function () {
    function refreshCnt() {
        var c = document.querySelectorAll('.sync-pos-chk:checked').length;
        var el = document.getElementById('syncPosCount');
        if (el) el.textContent = c + (c === 1 ? ' seleccionado' : ' seleccionados');
    }
    document.querySelectorAll('.sync-pos-chk').forEach(function (chk) {
        chk.addEventListener('change', function () {
            var card = this.closest('.cmi-check-card');
            if (card) card.classList.toggle('is-checked', this.checked);
            refreshCnt();
        });
    });
    var search = document.getElementById('syncPosSearch');
    if (search) {
        search.addEventListener('input', function () {
            var q = (this.value || '').toLowerCase().trim();
            document.querySelectorAll('#syncPosUsersGrid .cmi-check-card').forEach(function (c) {
                var hay = c.getAttribute('data-search') || '';
                c.style.display = (!q || hay.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }
})();
</script>
@endsection
