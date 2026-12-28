@extends('theme.backoffice.layouts.admin')

@section('title', 'Mesa de Ayuda TI y Tickets · Sistemas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:black;">Sistemas</a></li>
    <li class="breadcrumb-item active">Mesa de Ayuda TI</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'support_agent',
        'title' => 'Mesa de Ayuda TI · Incidentes, Cambios y Mantenimiento',
        'subtitle' => 'Gestión interna de requerimientos tecnológicos con prioridad, SLA y trazabilidad de resolución',
        'actions' => [
            ['url' => route('backoffice.sistemas.index'), 'label' => 'Panel Sistemas', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.sistemas.partials.subnav')

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Crear Nuevo Ticket de Soporte TI</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.sistemas.tickets.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field span-2">
                        <label>Asunto del Ticket *</label>
                        <input type="text" name="title" class="cmi-erp-inp browser-default" placeholder="Ej: Configurar correo corporativo / Ajustar integración pasarela..." required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Categoría *</label>
                        <select name="category" class="cmi-erp-sel browser-default" required>
                            <option value="plataforma_web">Plataforma Web / ERP</option>
                            <option value="hardware">Hardware / Equipos</option>
                            <option value="correo">Correo Corporativo</option>
                            <option value="seguridad">Seguridad / Accesos</option>
                            <option value="base_datos">Base de Datos / Respaldos</option>
                            <option value="integracion_api">Integraciones / APIs</option>
                            <option value="capacitacion">Capacitación Interna</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Prioridad *</label>
                        <select name="priority" class="cmi-erp-sel browser-default" required>
                            <option value="baja">Baja</option>
                            <option value="media" selected>Media</option>
                            <option value="alta">Alta</option>
                            <option value="critica">Crítica</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Asignar a Técnico / Responsable</label>
                        <select name="assigned_user_id" class="cmi-erp-sel browser-default">
                            <option value="">Sin asignar</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->fullname ?: ($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>SLA Objetivo (Horas)</label>
                        <input type="number" name="sla_hours" class="cmi-erp-inp browser-default" value="24" min="1">
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Descripción Detallada *</label>
                        <textarea name="description" class="cmi-erp-txt browser-default" rows="2" required></textarea>
                    </div>
                </div>
                <div style="margin-top:12px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">send</i> Abrir Ticket TI</button>
                </div>
            </form>
        </div>
    </div>

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">list</i> Tickets Registrados ({{ $tickets->count() }})</h6>
        </div>
        <div class="cmi-erp-card-body">
            @forelse($tickets as $tk)
                <div style="border:1px solid #e2e8f0;border-radius:11px;padding:13px 15px;margin-bottom:12px;">
                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:6px;">
                        <div>
                            <strong>{{ $tk->code }}</strong> · <strong>{{ $tk->title }}</strong>
                            <span class="cmi-erp-badge is-{{ $tk->priority === 'critica' ? 'red' : ($tk->priority === 'alta' ? 'amber' : 'blue') }}">{{ strtoupper($tk->priority) }}</span>
                            <span class="cmi-erp-badge is-{{ in_array($tk->status, ['resuelto','cerrado']) ? 'green' : 'slate' }}">{{ strtoupper(str_replace('_',' ',$tk->status)) }}</span>
                        </div>
                        <small style="color:#64748b;">SLA: {{ $tk->sla_hours }}h · {{ optional($tk->created_at)->format('d/m/Y H:i') }}</small>
                    </div>
                    <p style="margin:0 0 8px;font-size:0.84rem;color:#334155;">{{ $tk->description }}</p>
                    <form method="POST" action="{{ route('backoffice.sistemas.tickets.update', $tk->id) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                        @csrf
                        <select name="status" class="cmi-erp-sel browser-default" style="max-width:190px;">
                            @foreach(['abierto'=>'Abierto','en_progreso'=>'En Progreso','espera_usuario'=>'Espera Usuario','resuelto'=>'Resuelto','cerrado'=>'Cerrado'] as $sk => $sl)
                                <option value="{{ $sk }}" {{ $tk->status === $sk ? 'selected' : '' }}>{{ $sl }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="resolution_notes" class="cmi-erp-inp browser-default" style="flex:1;min-width:200px;" value="{{ $tk->resolution_notes }}" placeholder="Nota de diagnóstico o solución aplicada...">
                        <button type="submit" class="cmi-erp-btn is-blue is-sm">Guardar</button>
                    </form>
                </div>
            @empty
                <p style="text-align:center;color:#64748b;margin:14px 0;">No hay tickets abiertos en la Mesa de Ayuda TI.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
