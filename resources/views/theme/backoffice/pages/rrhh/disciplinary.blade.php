@extends('theme.backoffice.layouts.admin')

@section('title', 'Procesos Disciplinarios Obligatorios · RRHH 2026')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.rrhh.index') }}" style="color:black;">RRHH</a></li>
    <li class="breadcrumb-item active">Procesos Disciplinarios</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'gavel',
        'title' => 'Procesos Disciplinarios y Trámite Obligatorio (Art. 115 CST)',
        'subtitle' => 'Capítulo 6 · Ley 2466 de 2025: citación escrita con pruebas, plazo mínimo de 5 días hábiles, descargos y contradicción, decisión motivada, doble instancia y sello SHA-256',
        'actions' => [
            ['url' => route('backoffice.rrhh.regulations'), 'label' => 'Ver Reglamento RIT', 'icon' => 'menu_book'],
            ['url' => route('backoffice.rrhh.index'), 'label' => 'Panel RRHH', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.rrhh.partials.subnav')

    <div class="cmi-erp-alert is-blue">
        <i class="material-icons">verified_user</i>
        <div>
            <strong>Trámite Obligatorio — Ley 2466 de 2025 (Art. 115 CST):</strong>
            Ninguna sanción disciplinaria ni despido con justa causa por conducta disciplinaria es válido sin: (1) Citación escrita detallando hechos, norma del RIT y pruebas; (2) Mínimo <strong>5 días hábiles</strong> para preparar defensa; (3) Diligencia de descargos con contradicción y acompañamiento; (4) Decisión escrita motivada; (5) Recurso de impugnación / doble instancia.
        </div>
    </div>

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">add_circle</i> Abrir Nuevo Expediente Disciplinario</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.rrhh.disciplinary.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field">
                        <label>Colaborador *</label>
                        <select name="user_id" class="cmi-erp-sel browser-default" required>
                            <option value="">Selecciona colaborador...</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->fullname ?: ($u->name . ' ' . $u->last_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Gravedad Presunta *</label>
                        <select name="fault_severity" class="cmi-erp-sel browser-default" required>
                            <option value="leve">Falta Leve</option>
                            <option value="grave">Falta Grave</option>
                            <option value="gravisima">Falta Gravísima (Justa Causa)</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Artículo del RIT / CST Presuntamente Infringido</label>
                        <input type="text" name="rit_article_ref" class="cmi-erp-inp browser-default" placeholder="Ej: RIT Art. 10 · CST Art. 58 y 62">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha de Apertura *</label>
                        <input type="date" name="opening_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Citación Escrita</label>
                        <input type="date" name="citation_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha Audiencia Descargos (mín. +5 días hábiles)</label>
                        <input type="datetime-local" name="hearing_date" class="cmi-erp-inp browser-default" value="{{ now()->addWeekdays(5)->format('Y-m-d\T09:00') }}">
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Descripción Concreta de los Hechos (Modo, Tiempo y Lugar) *</label>
                        <textarea name="facts_description" class="cmi-erp-txt browser-default" rows="3" required placeholder="Relata con objetividad las circunstancias de tiempo, modo y lugar..."></textarea>
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Pruebas Trasladadas al Trabajador (Requisito Ley 2466/2025)</label>
                        <textarea name="evidence_summary" class="cmi-erp-txt browser-default" rows="2" placeholder="Correos, registros de asistencia, actas, testimonios entregados en copia..."></textarea>
                    </div>
                </div>
                <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">gavel</i> Abrir Expediente y Generar Citación</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Expedientes Registrados --}}
    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">folder_special</i> Expedientes Disciplinarios ({{ $processes->count() }})</h6>
        </div>
        <div class="cmi-erp-card-body">
            @forelse($processes as $pr)
                <div style="border:1px solid #e2e8f0;border-radius:12px;padding:15px;margin-bottom:14px;background:#ffffff;">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
                        <div>
                            <strong style="font-size:1rem;color:#0f172a;">{{ $pr->code }}</strong> ·
                            <strong>{{ optional($pr->user)->fullname ?: 'Usuario #' . $pr->user_id }}</strong>
                            <span class="cmi-erp-badge is-{{ $pr->fault_severity === 'gravisima' ? 'red' : ($pr->fault_severity === 'grave' ? 'amber' : 'blue') }}">{{ strtoupper($pr->fault_severity) }}</span>
                            <span class="cmi-erp-badge is-slate">Etapa: {{ strtoupper($pr->status) }}</span>
                        </div>
                        <a href="{{ route('backoffice.rrhh.disciplinary.print', $pr->id) }}" target="_blank" class="cmi-erp-btn is-dark is-sm">
                            <i class="material-icons">print</i> Imprimir Expediente / Acta PDF
                        </a>
                    </div>

                    <p style="margin:0 0 10px;font-size:0.84rem;color:#334155;">
                        <strong>Hechos ({{ optional($pr->opening_date)->format('d/m/Y') }}):</strong> {{ $pr->facts_description }}
                    </p>

                    <form method="POST" action="{{ route('backoffice.rrhh.disciplinary.update', $pr->id) }}">
                        @csrf
                        <div class="cmi-erp-form-grid">
                            <div class="cmi-erp-field">
                                <label>Etapa del Trámite</label>
                                <select name="status" class="cmi-erp-sel browser-default">
                                    @foreach(['apertura'=>'1. Apertura','citado'=>'2. Citado a Descargos','en_descargos'=>'3. En Descargos','decidido'=>'4. Decisión Notificada','en_apelacion'=>'5. En Impugnación / Doble Instancia','cerrado'=>'6. Cerrado en Firme','archivado'=>'Archivado sin Sanción'] as $sk => $sl)
                                        <option value="{{ $sk }}" {{ $pr->status === $sk ? 'selected' : '' }}>{{ $sl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="cmi-erp-field">
                                <label>Decisión Adoptada</label>
                                <select name="decision_type" class="cmi-erp-sel browser-default">
                                    <option value="">Pendiente de decisión</option>
                                    <option value="archivo" {{ $pr->decision_type === 'archivo' ? 'selected' : '' }}>Archivo (Sin sanción)</option>
                                    <option value="llamado_atencion" {{ $pr->decision_type === 'llamado_atencion' ? 'selected' : '' }}>Llamado de Atención Escrito</option>
                                    <option value="multa_rit" {{ $pr->decision_type === 'multa_rit' ? 'selected' : '' }}>Multa según RIT (Art. 113 CST)</option>
                                    <option value="suspension" {{ $pr->decision_type === 'suspension' ? 'selected' : '' }}>Suspensión Disciplinaria</option>
                                    <option value="terminacion_justa_causa" {{ $pr->decision_type === 'terminacion_justa_causa' ? 'selected' : '' }}>Terminación con Justa Causa</option>
                                </select>
                            </div>
                            <div class="cmi-erp-field">
                                <label>Días Suspensión</label>
                                <input type="number" name="suspension_days" class="cmi-erp-inp browser-default" value="{{ $pr->suspension_days }}" min="0" max="60">
                            </div>
                            <div class="cmi-erp-field">
                                <label>¿Presentó Impugnación (Doble Instancia)?</label>
                                <select name="appeal_submitted" class="cmi-erp-sel browser-default">
                                    <option value="No" {{ $pr->appeal_submitted !== 'Si' ? 'selected' : '' }}>No</option>
                                    <option value="Si" {{ $pr->appeal_submitted === 'Si' ? 'selected' : '' }}>Sí — Recurso presentado</option>
                                </select>
                            </div>
                            <div class="cmi-erp-field span-2">
                                <label>Acta de Descargos / Defensa del Trabajador</label>
                                <textarea name="employee_defense" class="cmi-erp-txt browser-default" rows="2">{{ $pr->employee_defense }}</textarea>
                            </div>
                            <div class="cmi-erp-field span-2">
                                <label>Motivación de la Decisión / Resolución de Apelación</label>
                                <textarea name="decision_rationale" class="cmi-erp-txt browser-default" rows="2">{{ $pr->decision_rationale }}</textarea>
                            </div>
                        </div>
                        <div style="margin-top:10px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                            <small style="font-family:monospace;color:#64748b;">SHA-256: {{ substr((string) $pr->verification_hash, 0, 28) }}...</small>
                            <button type="submit" class="cmi-erp-btn is-blue is-sm"><i class="material-icons">save</i> Actualizar Etapa</button>
                        </div>
                    </form>
                </div>
            @empty
                <p style="text-align:center;color:#64748b;margin:16px 0;">No existen expedientes disciplinarios abiertos.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
