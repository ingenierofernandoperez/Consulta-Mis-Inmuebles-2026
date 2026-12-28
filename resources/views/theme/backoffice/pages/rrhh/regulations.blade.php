@extends('theme.backoffice.layouts.admin')

@section('title', 'Reglamento Interno de Trabajo (RIT) · RRHH 2026')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.rrhh.index') }}" style="color:black;">RRHH</a></li>
    <li class="breadcrumb-item active">Reglamento Interno de Trabajo</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'menu_book',
        'title' => 'Reglamento Interno de Trabajo (RIT) · Ley 2466 de 2025',
        'subtitle' => 'Capítulo 7 · Versionamiento corporativo actualizado a Reforma Laboral 2025/2026, desconexión laboral (Ley 2191), acoso laboral (Ley 1010) y trámite disciplinario obligatorio',
        'actions' => [
            ['url' => route('backoffice.rrhh.index'), 'label' => 'Panel RRHH', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.rrhh.partials.subnav')

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">verified</i> Versiones del Reglamento Interno de Trabajo ({{ $regulations->count() }})</h6>
        </div>
        <div class="cmi-erp-table-wrap">
            <table class="cmi-erp-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Título y Marco Normativo</th>
                        <th>Versión</th>
                        <th>Vigencia</th>
                        <th>Estado</th>
                        <th>Imprimir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($regulations as $r)
                        <tr>
                            <td><strong>{{ $r->code }}</strong></td>
                            <td>
                                <strong>{{ $r->title }}</strong>
                                <div style="font-size:0.74rem;color:#475569;">{{ $r->legal_framework }}</div>
                            </td>
                            <td><span class="cmi-erp-badge is-blue">v{{ $r->version }}</span></td>
                            <td>{{ optional($r->effective_date)->format('d/m/Y') }}</td>
                            <td>
                                <span class="cmi-erp-badge is-{{ $r->status === 'vigente' ? 'green' : 'slate' }}">{{ strtoupper($r->status) }}</span>
                            </td>
                            <td>
                                <a href="{{ route('backoffice.rrhh.regulations.print', $r->id) }}" target="_blank" class="cmi-erp-btn is-dark is-sm">
                                    <i class="material-icons">print</i> Imprimir PDF Oficial
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="cmi-erp-card">
        <div class="cmi-erp-card-head">
            <h6><i class="material-icons">post_add</i> Publicar Nueva Versión del Reglamento Interno de Trabajo</h6>
        </div>
        <div class="cmi-erp-card-body">
            <form method="POST" action="{{ route('backoffice.rrhh.regulations.store') }}">
                @csrf
                <div class="cmi-erp-form-grid">
                    <div class="cmi-erp-field span-2">
                        <label>Título del Reglamento *</label>
                        <input type="text" name="title" class="cmi-erp-inp browser-default" value="Reglamento Interno de Trabajo — Consulta Mis Inmuebles S.A.S." required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Versión *</label>
                        <input type="text" name="version" class="cmi-erp-inp browser-default" value="2026.2" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Fecha de Vigencia *</label>
                        <input type="date" name="effective_date" class="cmi-erp-inp browser-default" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="cmi-erp-field">
                        <label>Resolución / Acta de Aprobación</label>
                        <input type="text" name="approval_act" class="cmi-erp-inp browser-default" placeholder="Resolución Gerencia General No. ...">
                    </div>
                    <div class="cmi-erp-field">
                        <label>Estado *</label>
                        <select name="status" class="cmi-erp-sel browser-default" required>
                            <option value="vigente">Vigente (reemplaza la versión actual)</option>
                            <option value="borrador">Borrador</option>
                        </select>
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Marco Legal</label>
                        <input type="text" name="legal_framework" class="cmi-erp-inp browser-default" value="CST, Ley 2466 de 2025, Ley 2101 de 2021, Ley 1010 de 2006, Ley 2191 de 2022">
                    </div>
                    <div class="cmi-erp-field span-full">
                        <label>Contenido HTML / Articulado del Reglamento *</label>
                        <textarea name="content_html" class="cmi-erp-txt browser-default" rows="10" required>{{ optional($regulations->first())->content_html }}</textarea>
                    </div>
                </div>
                <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                    <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">save</i> Publicar Versión del RIT</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
