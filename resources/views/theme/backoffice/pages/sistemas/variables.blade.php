@extends('theme.backoffice.layouts.admin')

@section('title', 'Centro Maestro de Variables Dinámicas Multi-Módulo · Sistemas')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .cmi-var-act-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            flex-wrap: nowrap;
        }
        .cmi-var-act-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 32px !important;
            height: 32px !important;
            min-width: 32px !important;
            padding: 0 !important;
            border: none !important;
            border-radius: 8px !important;
            cursor: pointer;
            text-decoration: none !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.14);
            transition: transform .12s ease, filter .12s ease;
        }
        .cmi-var-act-btn:hover { transform: translateY(-1px); filter: brightness(1.08); }
        .cmi-var-act-btn i.material-icons {
            font-size: 17px !important;
            line-height: 1 !important;
            color: #ffffff !important;
            margin: 0 !important;
            float: none !important;
            display: block !important;
        }
        .cmi-var-act-btn.is-copy { background: #0f766e !important; }
        .cmi-var-act-btn.is-edit { background: #1d4ed8 !important; }
        .cmi-var-act-btn.is-toggle-off { background: #d97706 !important; }
        .cmi-var-act-btn.is-toggle-on { background: #15803d !important; }
        .cmi-var-act-btn.is-delete { background: #dc2626 !important; }
        #cmiVariablesTable_wrapper { margin-top: 6px; }
        #cmiVariablesTable td { vertical-align: middle !important; }
        .cmi-var-tabs { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px; }
        .cmi-var-tab {
            display:inline-flex; align-items:center; gap:7px; padding:10px 16px; border-radius:12px;
            font-size:0.86rem; font-weight:800; text-decoration:none !important; cursor:pointer;
            border:1.5px solid #cbd5e1; background:#ffffff; color:#1e293b !important; transition:all .15s;
        }
        .cmi-var-tab:hover { border-color:#15803d; background:#f0fdf4; color:#14532d !important; }
        .cmi-var-tab.is-active {
            background:linear-gradient(135deg,#14532d,#15803d) !important;
            border-color:#14532d !important; color:#ffffff !important;
            box-shadow:0 4px 12px rgba(21,128,61,.26);
        }
        .cmi-mod-pills { display:flex; flex-wrap:wrap; gap:7px; margin-bottom:14px; }
        .cmi-mod-pill {
            display:inline-flex; align-items:center; gap:5px; padding:6px 11px; border-radius:999px;
            font-size:0.76rem; font-weight:800; text-decoration:none !important;
            border:1px solid #cbd5e1; background:#f8fafc; color:#1e293b !important;
        }
        .cmi-mod-pill.is-active { background:#0f172a !important; border-color:#0f172a !important; color:#ffffff !important; }
        .cmi-token-chip {
            display:inline-flex; align-items:center; gap:5px; padding:4px 9px; border-radius:8px;
            background:#f0fdf4; border:1px solid #86efac; color:#14532d;
            font-family:Consolas,monospace; font-size:0.78rem; font-weight:800; cursor:pointer;
        }
        .cmi-token-chip:hover { background:#15803d; color:#ffffff; border-color:#15803d; }
        .cmi-mod-check-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(230px,1fr)); gap:10px; margin-top:8px; align-items:stretch; }
        .cmi-mod-check {
            display:flex !important; align-items:flex-start !important; gap:9px; padding:10px 12px !important;
            border-radius:10px; border:1px solid #cbd5e1; background:#f8fafc; cursor:pointer;
            height:auto !important; min-height:42px; margin:0 !important; box-sizing:border-box;
            transition:border-color .15s, background .15s;
        }
        .cmi-mod-check:hover { border-color:#15803d; background:#f0fdf4; }
        .cmi-mod-check input[type="checkbox"] {
            position:static !important; opacity:1 !important; pointer-events:auto !important;
            width:16px !important; height:16px !important; margin:2px 0 0 0 !important;
            flex-shrink:0; accent-color:#15803d; cursor:pointer;
        }
        .cmi-mod-check .cmi-mod-check-lbl {
            position:static !important; display:block !important; height:auto !important;
            line-height:1.35 !important; padding:0 !important; margin:0 !important;
            font-size:0.8rem !important; font-weight:700 !important; color:#1e293b !important;
            white-space:normal !important; word-break:break-word;
        }
        .cmi-mod-check .cmi-mod-check-lbl::before,
        .cmi-mod-check .cmi-mod-check-lbl::after {
            display:none !important; content:none !important;
        }
        .cmi-comp-grid { display:grid; grid-template-columns:minmax(0,1.2fr) minmax(300px,0.8fr); gap:16px; align-items:start; }
        @media (max-width: 1080px) { .cmi-comp-grid { grid-template-columns:1fr; } }
        .cmi-comp-paper {
            background:#ffffff; border:1px solid #cbd5e1; border-radius:12px; padding:24px 28px;
            min-height:260px; font-family:Georgia,"Times New Roman",serif; font-size:14px; line-height:1.7; color:#111827;
        }
        .cmi-comp-vars-box { max-height:520px; overflow-y:auto; padding-right:4px; }
        .cmi-comp-grp { border:1px solid #e2e8f0; border-radius:10px; margin-bottom:8px; overflow:hidden; background:#fff; }
        .cmi-comp-grp-h {
            background:#f0fdf4; color:#14532d; padding:7px 10px; font-size:0.78rem; font-weight:800;
            display:flex; justify-content:space-between; align-items:center; cursor:pointer;
        }
        .cmi-comp-grp-b { padding:7px; display:flex; flex-wrap:wrap; gap:5px; }
        .cmi-modal-overlay {
            position:fixed; inset:0; background:rgba(15,23,42,.55); z-index:9999;
            display:none; align-items:center; justify-content:center; padding:16px;
        }
        .cmi-modal-card {
            background:#ffffff; border-radius:16px; max-width:780px; width:100%; max-height:90vh;
            overflow-y:auto; box-shadow:0 20px 50px rgba(15,23,42,.3);
        }
        .cmi-modal-head {
            background:linear-gradient(135deg,#14532d,#15803d); color:#fff; padding:14px 18px;
            display:flex; justify-content:space-between; align-items:center;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.sistemas.index') }}" style="color:black;">Sistemas</a></li>
    <li class="breadcrumb-item active">Variables Dinámicas Multi-Módulo</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'code',
        'title' => 'Centro Maestro de Variables Dinámicas ({{clave}})',
        'subtitle' => 'Alimenta, enlaza a tablas reales y adapta variables dinámicas para Jurídica, Inmuebles, Usuarios, Agencias, Nómina RRHH 2026, Contabilidad PUC, Inventarios, Servicios, CRM, Noticias y Parámetros Colombia 2020–2026',
        'actions' => [
            ['url' => route('backoffice.juridica.documentos.index'), 'label' => 'Modelos Jurídicos (658)', 'icon' => 'description', 'primary' => true],
            ['url' => route('backoffice.sistemas.settings'), 'label' => 'Parámetros 2020–2026', 'icon' => 'tune'],
            ['url' => route('backoffice.sistemas.index'), 'label' => 'Panel Sistemas', 'icon' => 'arrow_back'],
        ],
    ])

    @include('theme.backoffice.pages.sistemas.partials.subnav')

    {{-- KPIs --}}
    <div class="cmi-erp-kpi-grid" style="margin-bottom:16px;">
        <div class="cmi-erp-kpi">
            <div class="cmi-erp-kpi-lbl">Variables Activas</div>
            <div class="cmi-erp-kpi-val">{{ $totalActive }}</div>
            <div class="cmi-erp-kpi-sub">Disponibles en editores y plantillas</div>
        </div>
        <div class="cmi-erp-kpi is-blue">
            <div class="cmi-erp-kpi-lbl">Personalizadas Creadas</div>
            <div class="cmi-erp-kpi-val">{{ $totalCustom }}</div>
            <div class="cmi-erp-kpi-sub">Alimentadas por tu equipo</div>
        </div>
        <div class="cmi-erp-kpi is-purple">
            <div class="cmi-erp-kpi-lbl">Módulos Integrados</div>
            <div class="cmi-erp-kpi-val">11</div>
            <div class="cmi-erp-kpi-sub">Desde Jurídica hasta RRHH, PUC y CRM</div>
        </div>
        <div class="cmi-erp-kpi is-amber">
            <div class="cmi-erp-kpi-lbl">Parámetros Legales</div>
            <div class="cmi-erp-kpi-val">2020–{{ max($availableYears) }}</div>
            <div class="cmi-erp-kpi-sub">Vigencia activa: {{ $activeYear }} (SMMLV, UVT, IPC)</div>
        </div>
    </div>

    {{-- PESTAÑAS PRINCIPALES --}}
    <div class="cmi-var-tabs">
        <a href="{{ route('backoffice.sistemas.variables', ['tab' => 'catalog', 'module' => $moduleFilter]) }}"
           class="cmi-var-tab {{ $tab !== 'compiler' ? 'is-active' : '' }}">
            <i class="material-icons" style="font-size:18px;">list_alt</i> 1. Catálogo y Alimentación de Variables ({{ $variables->count() }})
        </a>
        <a href="{{ route('backoffice.sistemas.variables', ['tab' => 'compiler']) }}"
           class="cmi-var-tab {{ $tab === 'compiler' ? 'is-active' : '' }}">
            <i class="material-icons" style="font-size:18px;">auto_fix_high</i> 2. Compilador Universal Multi-Módulo (PDF / Word en Vivo)
        </a>

        <form method="POST" action="{{ route('backoffice.sistemas.variables.restore_defaults') }}" style="margin-left:auto;" onsubmit="return confirm('¿Sincronizar y restaurar las variables base oficiales de los 11 módulos? Tus variables personalizadas no se borrarán.');">
            @csrf
            <button type="submit" class="cmi-erp-btn is-slate" style="padding:9px 14px;font-size:0.8rem;">
                <i class="material-icons" style="font-size:17px;">sync</i> Sincronizar Catálogo Base
            </button>
        </form>
    </div>

    @if($tab !== 'compiler')
        {{-- FORMULARIO CREAR NUEVA VARIABLE DINÁMICA --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">add_circle</i> Crear / Alimentar Nueva Variable Dinámica</h6>
                <span class="cmi-erp-badge is-green">Se integra automáticamente en Jurídica y en el selector global de todos los módulos</span>
            </div>
            <div class="cmi-erp-card-body">
                <form method="POST" action="{{ route('backoffice.sistemas.variables.store') }}" id="cmiCreateVarForm">
                    @csrf
                    <div class="cmi-erp-form-grid">
                        <div class="cmi-erp-field">
                            <label>Clave de Variable (sin llaves) *</label>
                            <input type="text" name="var_key" class="cmi-erp-inp browser-default" required placeholder="Ej: contrato.clausula_penal o inmueble.torre" value="{{ old('var_key') }}">
                            <small style="color:#64748b;font-size:0.72rem;">Se usará como <code>&#123;&#123;clave&#125;&#125;</code> en plantillas y editores.</small>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Nombre Descriptivo (Etiqueta) *</label>
                            <input type="text" name="label" class="cmi-erp-inp browser-default" required placeholder="Ej: Cláusula Penal (%)" value="{{ old('label') }}">
                        </div>
                        <div class="cmi-erp-field">
                            <label>Módulo Origen *</label>
                            <select name="module_key" class="cmi-erp-sel browser-default" required>
                                @foreach($modulesMeta as $mKey => $mInfo)
                                    @if($mKey !== 'todos')
                                        <option value="{{ $mKey }}" {{ old('module_key', 'personalizada') === $mKey ? 'selected' : '' }}>{{ $mInfo['label'] }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Grupo en el Selector (opcional)</label>
                            <input type="text" name="group_name" class="cmi-erp-inp browser-default" placeholder="Ej: Cláusulas Especiales Inmobiliaria" value="{{ old('group_name') }}">
                        </div>
                        <div class="cmi-erp-field">
                            <label>Enlazar a Tabla Real de BD (opcional)</label>
                            <select name="source_table" id="cmiCreateSourceTable" class="cmi-erp-sel browser-default">
                                @foreach($sourceTables as $tKey => $tLbl)
                                    <option value="{{ $tKey }}">{{ $tLbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Columna de BD (resolución automática)</label>
                            <input type="text" name="source_column" id="cmiCreateSourceCol" list="cmiCreateColList" class="cmi-erp-inp browser-default" placeholder="Ej: sale_price, fullname, code...">
                            <datalist id="cmiCreateColList"></datalist>
                            <small id="cmiColHint" style="color:#64748b;font-size:0.72rem;">Al elegir una tabla se cargan sus columnas reales.</small>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Formato de Salida *</label>
                            <select name="value_type" class="cmi-erp-sel browser-default" required>
                                @foreach($valueTypes as $vtKey => $vtLbl)
                                    <option value="{{ $vtKey }}">{{ $vtLbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Valor Fijo o Por Defecto</label>
                            <input type="text" name="default_value" class="cmi-erp-inp browser-default" placeholder="Ej: 10% del valor total del contrato" value="{{ old('default_value') }}">
                        </div>
                        <div class="cmi-erp-field span-2">
                            <label>Descripción / Instrucción de uso</label>
                            <input type="text" name="description" class="cmi-erp-inp browser-default" placeholder="Explica cuándo y cómo usar esta variable en contratos, comunicados o fichas..." value="{{ old('description') }}">
                        </div>
                    </div>

                    <div style="margin-top:12px;">
                        <label style="display:block;font-size:0.78rem;font-weight:800;color:#1e293b;margin-bottom:4px;">
                            ¿En qué módulos estará disponible esta variable?
                        </label>
                        <div class="cmi-mod-check-grid">
                            @foreach($modulesMeta as $mKey => $mInfo)
                                <label class="cmi-mod-check">
                                    <input type="checkbox" name="applicable_modules[]" value="{{ $mKey }}" {{ $mKey === 'todos' ? 'checked' : '' }}>
                                    <span class="cmi-mod-check-lbl">{{ $mInfo['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div style="display:flex;justify-content:flex-end;margin-top:14px;">
                        <button type="submit" class="cmi-erp-btn is-green">
                            <i class="material-icons">save</i> Guardar Variable Dinámica
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- FILTROS Y LISTADO MAESTRO DE VARIABLES --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">tune</i> Catálogo Completo de Variables Dinámicas ({{ $variables->count() }})</h6>
                <form method="GET" action="{{ route('backoffice.sistemas.variables') }}" style="display:flex;gap:8px;align-items:center;">
                    <input type="hidden" name="module" value="{{ $moduleFilter }}">
                    <input type="text" name="q" value="{{ $search }}" class="cmi-erp-inp browser-default" style="width:240px;padding:6px 10px !important;" placeholder="Buscar clave, etiqueta o tabla...">
                    <button type="submit" class="cmi-erp-btn is-blue" style="padding:7px 12px;font-size:0.78rem;">
                        <i class="material-icons" style="font-size:16px;">search</i> Buscar
                    </button>
                </form>
            </div>
            <div class="cmi-erp-card-body">
                <div class="cmi-mod-pills">
                    <a href="{{ route('backoffice.sistemas.variables', ['module' => 'all', 'q' => $search]) }}"
                       class="cmi-mod-pill {{ $moduleFilter === 'all' ? 'is-active' : '' }}">
                        Todos ({{ array_sum($countsByModule) }})
                    </a>
                    @foreach($modulesMeta as $mKey => $mInfo)
                        @if($mKey !== 'todos')
                            <a href="{{ route('backoffice.sistemas.variables', ['module' => $mKey, 'q' => $search]) }}"
                               class="cmi-mod-pill {{ $moduleFilter === $mKey ? 'is-active' : '' }}">
                                {{ $mInfo['label'] }} ({{ $countsByModule[$mKey] ?? 0 }})
                            </a>
                        @endif
                    @endforeach
                </div>

                <div style="overflow-x:auto;">
                    <table id="cmiVariablesTable" class="cmi-erp-table display" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Etiqueta / Token</th>
                                <th>Nombre y Descripción</th>
                                <th>Módulo / Grupo</th>
                                <th>Origen BD / Valor Defecto</th>
                                <th>Formato</th>
                                <th>Alcance</th>
                                <th>Estado</th>
                                <th style="text-align:center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($variables as $v)
                                @php
                                    $mBadge = $modulesMeta[$v->module_key] ?? ['label' => $v->module_key, 'bg' => '#f1f5f9', 'color' => '#334155'];
                                    $applies = $v->applicableModulesArray();
                                @endphp
                                <tr>
                                    <td>
                                        <span class="cmi-token-chip" onclick="cmiCopyToken('{{ $v->token() }}', this)" title="Clic para copiar {{ $v->token() }}">
                                            <i class="material-icons" style="font-size:14px;">content_copy</i>
                                            {{ $v->token() }}
                                        </span>
                                        @if(!$v->is_system)
                                            <div style="font-size:0.68rem;color:#6d28d9;font-weight:800;margin-top:3px;">★ Personalizada</div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong style="color:#0f172a;">{{ $v->label }}</strong>
                                        @if($v->description)
                                            <div style="font-size:0.73rem;color:#64748b;">{{ $v->description }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="display:inline-block;padding:2px 8px;border-radius:999px;font-size:0.72rem;font-weight:800;background:{{ $mBadge['bg'] }};color:{{ $mBadge['color'] }};">
                                            {{ $mBadge['label'] }}
                                        </span>
                                        <div style="font-size:0.72rem;color:#475569;margin-top:3px;">{{ $v->group_name }}</div>
                                    </td>
                                    <td style="font-size:0.76rem;">
                                        @if($v->source_table && $v->source_column)
                                            <code style="background:#eff6ff;color:#1d4ed8;padding:2px 6px;border-radius:6px;font-weight:700;">{{ $v->source_table }}.{{ $v->source_column }}</code>
                                        @else
                                            <span style="color:#64748b;">Manual / Contexto</span>
                                        @endif
                                        @if($v->default_value !== null && trim((string) $v->default_value) !== '')
                                            <div style="color:#0f172a;margin-top:3px;">Def: <em>{{ \Illuminate\Support\Str::limit($v->default_value, 42) }}</em></div>
                                        @endif
                                    </td>
                                    <td style="font-size:0.76rem;">{{ $valueTypes[$v->value_type] ?? $v->value_type }}</td>
                                    <td style="font-size:0.74rem;">
                                        @if(in_array('todos', $applies, true))
                                            <span class="cmi-erp-badge is-green">Todos los módulos</span>
                                        @else
                                            {{ implode(', ', $applies) }}
                                        @endif
                                    </td>
                                    <td>
                                        <span class="cmi-erp-badge {{ $v->active === 'Si' ? 'is-green' : 'is-red' }}">
                                            {{ $v->active === 'Si' ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td style="text-align:center;white-space:nowrap;">
                                        @php
                                            $editVarData = [
                                                'id' => $v->id,
                                                'var_key' => $v->var_key,
                                                'label' => $v->label,
                                                'module_key' => $v->module_key,
                                                'group_name' => $v->group_name,
                                                'source_table' => $v->source_table,
                                                'source_column' => $v->source_column,
                                                'value_type' => $v->value_type,
                                                'default_value' => $v->default_value,
                                                'applicable_modules' => $applies,
                                                'description' => $v->description,
                                                'active' => $v->active,
                                            ];
                                        @endphp
                                        <div class="cmi-var-act-group">
                                            <button type="button" class="cmi-var-act-btn is-copy"
                                                onclick="cmiCopyTokenBtn('{{ $v->token() }}', this)"
                                                title="Copiar {{ $v->token() }}" aria-label="Copiar">
                                                <i class="material-icons">content_copy</i>
                                            </button>
                                            <button type="button" class="cmi-var-act-btn is-edit"
                                                data-var-json="{{ json_encode($editVarData, JSON_UNESCAPED_UNICODE) }}"
                                                onclick="cmiOpenEditVar(JSON.parse(this.getAttribute('data-var-json')))"
                                                title="Editar variable" aria-label="Editar">
                                                <i class="material-icons">edit</i>
                                            </button>
                                            <form method="POST" action="{{ route('backoffice.sistemas.variables.toggle', $v->id) }}" style="display:inline;margin:0;">
                                                @csrf
                                                <button type="submit" class="cmi-var-act-btn {{ $v->active === 'Si' ? 'is-toggle-off' : 'is-toggle-on' }}"
                                                    title="{{ $v->active === 'Si' ? 'Desactivar variable' : 'Activar variable' }}" aria-label="Cambiar estado">
                                                    <i class="material-icons">{{ $v->active === 'Si' ? 'visibility_off' : 'visibility' }}</i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('backoffice.sistemas.variables.destroy', $v->id) }}" style="display:inline;margin:0;" onsubmit="return confirm('¿Eliminar la variable {{ $v->token() }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cmi-var-act-btn is-delete" title="Eliminar variable" aria-label="Eliminar">
                                                    <i class="material-icons">delete</i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" style="text-align:center;color:#64748b;padding:24px;">No se encontraron variables con ese filtro.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        {{-- TAB 2: COMPILADOR UNIVERSAL MULTI-MÓDULO EN VIVO --}}
        <div class="cmi-erp-card">
            <div class="cmi-erp-card-head">
                <h6><i class="material-icons">auto_fix_high</i> Compilador Universal Multi-Módulo (Conecta Datos Reales de Toda la Plataforma)</h6>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button type="button" class="cmi-erp-btn is-slate" style="padding:6px 10px;font-size:0.74rem;" onclick="cmiLoadSample('inmueble')">Plantilla Ficha/Oferta Inmueble</button>
                    <button type="button" class="cmi-erp-btn is-blue" style="padding:6px 10px;font-size:0.74rem;" onclick="cmiLoadSample('rrhh')">Plantilla Certificación Laboral RRHH</button>
                    <button type="button" class="cmi-erp-btn is-green" style="padding:6px 10px;font-size:0.74rem;" onclick="cmiLoadSample('arriendo')">Plantilla Notificación Reajuste Ley 820</button>
                </div>
            </div>
            <div class="cmi-erp-card-body">
                <form id="cmiUniversalCompilerForm" method="POST" action="{{ route('backoffice.sistemas.variables.print') }}" target="_blank">
                    @csrf
                    <div class="cmi-erp-form-grid" style="margin-bottom:14px;">
                        <div class="cmi-erp-field">
                            <label>Título del Documento</label>
                            <input type="text" name="doc_title" id="compDocTitle" class="cmi-erp-inp browser-default" value="COMUNICADO / DOCUMENTO DINÁMICO CORPORATIVO">
                        </div>
                        <div class="cmi-erp-field">
                            <label>Vigencia Legal Colombia (Parámetros)</label>
                            <select name="fiscal_year" class="cmi-erp-sel browser-default">
                                @foreach($availableYears as $yr)
                                    <option value="{{ $yr }}" {{ (int) $yr === (int) $activeYear ? 'selected' : '' }}>Vigencia {{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Agencia / Inmobiliaria</label>
                            <select name="agency_id" class="cmi-erp-sel browser-default">
                                <option value="">Agencia principal activa</option>
                                @foreach($agencies as $ag)
                                    <option value="{{ $ag->id }}">{{ $ag->name }} ({{ $ag->nit }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Inmueble (Propiedades)</label>
                            <select name="property_id" class="cmi-erp-sel browser-default">
                                <option value="">— Seleccionar inmueble —</option>
                                @foreach($properties as $pr)
                                    <option value="{{ $pr->id }}">{{ $pr->code }} · {{ \Illuminate\Support\Str::limit($pr->title ?: $pr->address, 48) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Usuario / Agente / Cliente</label>
                            <select name="user_id" class="cmi-erp-sel browser-default">
                                <option value="">— Seleccionar usuario —</option>
                                @foreach($users as $us)
                                    <option value="{{ $us->id }}">{{ $us->fullname }} ({{ $us->document }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Contrato Jurídico</label>
                            <select name="contract_id" class="cmi-erp-sel browser-default">
                                <option value="">— Seleccionar contrato jurídico —</option>
                                @foreach($contracts as $ct)
                                    <option value="{{ $ct->id }}">{{ $ct->code }} · {{ \Illuminate\Support\Str::limit($ct->title, 42) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Contrato Laboral RRHH</label>
                            <select name="hr_contract_id" class="cmi-erp-sel browser-default">
                                <option value="">— Seleccionar contrato laboral —</option>
                                @foreach($hrContracts as $hc)
                                    <option value="{{ $hc->id }}">{{ $hc->code }} · {{ $hc->employee_name }} ({{ $hc->position_title }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cmi-erp-field">
                            <label>Servicio Profesional / Recibo</label>
                            <select name="service_id" class="cmi-erp-sel browser-default">
                                <option value="">— Seleccionar servicio —</option>
                                @foreach($services as $sv)
                                    <option value="{{ $sv->id }}">{{ $sv->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="cmi-comp-grid">
                        <div>
                            <label style="display:block;font-size:0.8rem;font-weight:800;color:#0f172a;margin-bottom:6px;">
                                Plantilla Dinámica (escribe o haz clic en las variables de la derecha para insertar)
                            </label>
                            <textarea name="template_html" id="compTemplateHtml" rows="12" class="cmi-erp-inp browser-default" style="font-family:Consolas,monospace;font-size:0.82rem;line-height:1.55;"><p><strong>@{{agencia.ciudad}}, @{{fecha.hoy}}</strong></p>
<p>Señor(a) <strong>@{{usuario.nombre}}</strong> (C.C. @{{usuario.documento}}):</p>
<p>Desde <strong>@{{agencia.nombre}}</strong> (NIT @{{agencia.nit}}), nos permitimos remitir información actualizada correspondiente al inmueble código <strong>@{{inmueble.codigo}}</strong> ubicado en <strong>@{{inmueble.direccion}}</strong>, barrio @{{inmueble.barrio}} (@{{inmueble.ciudad}}), con Matrícula Inmobiliaria No. <strong>@{{inmueble.matricula}}</strong>.</p>
<p>De conformidad con los parámetros legales vigentes en Colombia para el año <strong>@{{parametro.anio}}</strong> (SMMLV: <strong>@{{parametro.smmlv}}</strong> · UVT DIAN: <strong>@{{parametro.uvt}}</strong> · Tope reajuste arrendamiento Ley 820 de 2003: <strong>@{{parametro.ipc_arriendo}}</strong>), quedamos atentos a su confirmación en la línea @{{agencia.telefono}} o al correo @{{agencia.email}}.</p>
<p>Cordialmente,<br><strong>@{{agencia.representante}}</strong><br>@{{agencia.nombre}}</p></textarea>

                            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;margin-bottom:14px;">
                                <button type="button" id="btnCompPreview" class="cmi-erp-btn is-green">
                                    <i class="material-icons">play_arrow</i> Compilar Vista Previa en Vivo
                                </button>
                                <button type="submit" class="cmi-erp-btn is-blue">
                                    <i class="material-icons">print</i> Imprimir / PDF Membrete Oficial
                                </button>
                                <button type="button" id="btnCompWord" class="cmi-erp-btn is-slate">
                                    <i class="material-icons">description</i> Descargar Word (.doc)
                                </button>
                            </div>

                            <div id="compStatusBar" style="font-size:0.78rem;font-weight:700;color:#475569;margin-bottom:8px;"></div>
                            <div class="cmi-comp-paper" id="compResultPaper">
                                <em style="color:#64748b;">Haz clic en "Compilar Vista Previa en Vivo" para ver el documento resuelto con los registros reales seleccionados.</em>
                            </div>
                        </div>

                        <div>
                            <label style="display:block;font-size:0.8rem;font-weight:800;color:#0f172a;margin-bottom:6px;">
                                Variables Clic-e-Insertar (Todos los Módulos)
                            </label>
                            <input type="text" id="compVarSearch" class="cmi-erp-inp browser-default" style="margin-bottom:10px;" placeholder="Filtrar variable (ej: smmlv, inmueble, rrhh, recibo)...">
                            <div class="cmi-comp-vars-box">
                                @foreach($groupedVariables as $grpName => $grpItems)
                                    <div class="cmi-comp-grp">
                                        <div class="cmi-comp-grp-h" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === 'none' ? 'flex' : 'none';">
                                            <span>{{ $grpName }}</span>
                                            <span>{{ count($grpItems) }}</span>
                                        </div>
                                        <div class="cmi-comp-grp-b">
                                            @foreach($grpItems as $it)
                                                <button type="button" class="cmi-token-chip cmi-comp-pill" data-var="{{ $it['key'] }}" title="{{ $it['label'] }}" style="font-size:0.71rem;padding:3px 7px;">
                                                    &#123;&#123;{{ $it['key'] }}&#125;&#125;
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

{{-- MODAL DE EDICIÓN DE VARIABLE --}}
<div id="cmiEditVarModal" class="cmi-modal-overlay">
    <div class="cmi-modal-card">
        <div class="cmi-modal-head">
            <strong style="font-size:0.95rem;"><i class="material-icons" style="vertical-align:middle;margin-right:6px;">edit</i> Editar Variable <span id="editVarTokenTitle" style="font-family:monospace;"></span></strong>
            <button type="button" onclick="cmiCloseEditVar()" style="background:rgba(255,255,255,.2);border:none;color:#fff;border-radius:8px;padding:4px 8px;cursor:pointer;">✕</button>
        </div>
        <form method="POST" id="cmiEditVarForm" style="padding:18px;">
            @csrf
            @method('PUT')
            <input type="hidden" name="return_module" value="{{ $moduleFilter }}">
            <div class="cmi-erp-form-grid">
                <div class="cmi-erp-field">
                    <label>Nombre Descriptivo *</label>
                    <input type="text" name="label" id="editVarLabel" class="cmi-erp-inp browser-default" required>
                </div>
                <div class="cmi-erp-field">
                    <label>Módulo Origen *</label>
                    <select name="module_key" id="editVarModule" class="cmi-erp-sel browser-default" required>
                        @foreach($modulesMeta as $mKey => $mInfo)
                            @if($mKey !== 'todos')
                                <option value="{{ $mKey }}">{{ $mInfo['label'] }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="cmi-erp-field">
                    <label>Grupo en el Selector</label>
                    <input type="text" name="group_name" id="editVarGroup" class="cmi-erp-inp browser-default">
                </div>
                <div class="cmi-erp-field">
                    <label>Formato de Salida</label>
                    <select name="value_type" id="editVarType" class="cmi-erp-sel browser-default">
                        @foreach($valueTypes as $vtKey => $vtLbl)
                            <option value="{{ $vtKey }}">{{ $vtLbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cmi-erp-field">
                    <label>Tabla Origen BD</label>
                    <select name="source_table" id="editVarTable" class="cmi-erp-sel browser-default">
                        @foreach($sourceTables as $tKey => $tLbl)
                            <option value="{{ $tKey }}">{{ $tLbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cmi-erp-field">
                    <label>Columna BD</label>
                    <input type="text" name="source_column" id="editVarCol" list="cmiEditColList" class="cmi-erp-inp browser-default">
                    <datalist id="cmiEditColList"></datalist>
                </div>
                <div class="cmi-erp-field">
                    <label>Valor Fijo / Por Defecto</label>
                    <input type="text" name="default_value" id="editVarDefault" class="cmi-erp-inp browser-default">
                </div>
                <div class="cmi-erp-field">
                    <label>Estado</label>
                    <select name="active" id="editVarActive" class="cmi-erp-sel browser-default">
                        <option value="Si">Activa</option>
                        <option value="No">Inactiva</option>
                    </select>
                </div>
                <div class="cmi-erp-field span-2">
                    <label>Descripción</label>
                    <input type="text" name="description" id="editVarDesc" class="cmi-erp-inp browser-default">
                </div>
            </div>
            <div style="margin-top:12px;">
                <label style="display:block;font-size:0.78rem;font-weight:800;color:#1e293b;margin-bottom:4px;">Módulos donde aplica:</label>
                <div class="cmi-mod-check-grid" id="editVarAppliesWrap">
                    @foreach($modulesMeta as $mKey => $mInfo)
                        <label class="cmi-mod-check">
                            <input type="checkbox" name="applicable_modules[]" value="{{ $mKey }}">
                            <span class="cmi-mod-check-lbl">{{ $mInfo['label'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px;">
                <button type="button" onclick="cmiCloseEditVar()" class="cmi-erp-btn is-slate">Cancelar</button>
                <button type="submit" class="cmi-erp-btn is-green"><i class="material-icons">save</i> Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('foot')
<script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
<script>
function cmiCopyToken(token, el) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(token);
    }
    var old = el.innerHTML;
    el.innerHTML = '<i class="material-icons" style="font-size:14px;">check</i> Copiado';
    setTimeout(function () { el.innerHTML = old; }, 1100);
}

function cmiCopyTokenBtn(token, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(token);
    }
    var ico = btn.querySelector('i');
    if (ico) {
        var prev = ico.textContent;
        ico.textContent = 'check';
        setTimeout(function () { ico.textContent = prev; }, 1000);
    }
}

$(function () {
    if ($('#cmiVariablesTable').length && $.fn.DataTable) {
        $('#cmiVariablesTable').DataTable({
            responsive: true,
            destroy: true,
            dom: 'Bfrtip',
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], ['10', '25', '50', '100', 'Todas']],
            order: [],
            autoWidth: false,
            columnDefs: [
                { responsivePriority: 1, targets: 0 },
                { responsivePriority: 1, targets: 7, orderable: false, searchable: false },
                { responsivePriority: 2, targets: 1 },
                { responsivePriority: 3, targets: 2 },
                { responsivePriority: 4, targets: 6 }
            ],
            buttons: [
                { extend: 'copyHtml5', text: 'Copiar', className: 'dt-button' },
                { extend: 'excelHtml5', text: 'Excel', className: 'dt-button' },
                { extend: 'csvHtml5', text: 'CSV', className: 'dt-button' },
                { extend: 'pdfHtml5', text: 'PDF', className: 'dt-button' },
                { extend: 'print', text: 'Imprimir', className: 'dt-button' },
                'colvis',
                'pageLength'
            ],
            language: {
                url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
            }
        });
    }
});

function cmiLoadTableColumns(tableName, datalistId, hintId) {
    var dl = document.getElementById(datalistId);
    var hint = hintId ? document.getElementById(hintId) : null;
    if (!dl) return;
    dl.innerHTML = '';
    if (!tableName) {
        if (hint) hint.textContent = 'Sin tabla enlazada (usará valor por defecto o contexto manual).';
        return;
    }
    fetch('{{ route("backoffice.sistemas.variables.columns") }}?table=' + encodeURIComponent(tableName), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        var cols = (data && data.columns) ? data.columns : [];
        dl.innerHTML = cols.map(function (c) { return '<option value="' + c + '">'; }).join('');
        if (hint) hint.textContent = cols.length + ' columnas disponibles en ' + tableName + '.';
    })
    .catch(function () {});
}

function cmiOpenEditVar(v) {
    var modal = document.getElementById('cmiEditVarModal');
    var form = document.getElementById('cmiEditVarForm');
    form.action = '{{ url("/sistemas/variables") }}/' + v.id;
    document.getElementById('editVarTokenTitle').textContent = '\u007B\u007B' + v.var_key + '\u007D\u007D';
    document.getElementById('editVarLabel').value = v.label || '';
    document.getElementById('editVarModule').value = v.module_key || 'personalizada';
    document.getElementById('editVarGroup').value = v.group_name || '';
    document.getElementById('editVarType').value = v.value_type || 'text';
    document.getElementById('editVarTable').value = v.source_table || '';
    document.getElementById('editVarCol').value = v.source_column || '';
    document.getElementById('editVarDefault').value = v.default_value || '';
    document.getElementById('editVarActive').value = v.active || 'Si';
    document.getElementById('editVarDesc').value = v.description || '';
    var applies = Array.isArray(v.applicable_modules) ? v.applicable_modules : ['todos'];
    document.querySelectorAll('#editVarAppliesWrap input[type="checkbox"]').forEach(function (cb) {
        cb.checked = applies.indexOf(cb.value) !== -1;
    });
    if (v.source_table) cmiLoadTableColumns(v.source_table, 'cmiEditColList');
    modal.style.display = 'flex';
}

function cmiCloseEditVar() {
    document.getElementById('cmiEditVarModal').style.display = 'none';
}

function cmiLoadSample(kind) {
    var ta = document.getElementById('compTemplateHtml');
    var ti = document.getElementById('compDocTitle');
    if (!ta) return;
    if (kind === 'rrhh') {
        ti.value = 'CERTIFICACIÓN LABORAL — LEY 2466 DE 2025';
        ta.value = '<p><strong>@{{agencia.ciudad}}, @{{fecha.hoy}}</strong></p>\n'
            + '<h3 style="text-align:center;">CERTIFICACIÓN LABORAL</h3>\n'
            + '<p><strong>@{{agencia.nombre}}</strong>, identificada con NIT <strong>@{{agencia.nit}}</strong>, certifica que el(la) señor(a) <strong>@{{rrhh.empleado_nombre}}</strong>, identificado(a) con documento No. <strong>@{{rrhh.empleado_documento}}</strong>, se encuentra vinculado(a) mediante contrato <strong>@{{rrhh.clase_contrato}}</strong> (Código @{{rrhh.contrato_codigo}}) desde el <strong>@{{rrhh.fecha_ingreso}}</strong>, desempeñando el cargo de <strong>@{{rrhh.cargo}}</strong>.</p>\n'
            + '<p>Devenga un salario básico mensual de <strong>@{{rrhh.salario_base_letras}}</strong> (<strong>@{{rrhh.salario_base}}</strong>), con jornada pactada de @{{rrhh.jornada_semanal}} conforme a los parámetros legales vigentes @{{parametro.anio}} (SMMLV @{{parametro.smmlv}}, Auxilio de Transporte @{{parametro.auxilio_transporte}}).</p>\n'
            + '<p>Se expide a solicitud del interesado en @{{agencia.ciudad}}, @{{fecha.hoy_letras}}.</p>\n'
            + '<p><strong>@{{agencia.representante}}</strong><br>Representante Legal · @{{agencia.nombre}}</p>';
    } else if (kind === 'arriendo') {
        ti.value = 'NOTIFICACIÓN OFICIAL DE REAJUSTE DE CANON — LEY 820 DE 2003';
        ta.value = '<p><strong>@{{agencia.ciudad}}, @{{fecha.hoy}}</strong></p>\n'
            + '<p>Estimado(a) <strong>@{{usuario.nombre}}</strong>:<br>Dirección: @{{inmueble.direccion}} (@{{inmueble.barrio}})</p>\n'
            + '<p>De conformidad con el <strong>Artículo 20 de la Ley 820 de 2003</strong>, le notificamos que al cumplirse los doce (12) meses de ejecución del contrato sobre el inmueble código <strong>@{{inmueble.codigo}}</strong>, el reajuste máximo legal autorizado para la vigencia <strong>@{{parametro.anio}}</strong> corresponde al <strong>@{{parametro.ipc_arriendo}}</strong> (100% del IPC certificado por el DANE para el año inmediatamente anterior).</p>\n'
            + '<p>Canon actual de referencia: <strong>@{{inmueble.precio_arriendo}}</strong>. Los pagos continúan recibiéndose en <strong>@{{agencia.banco}}</strong> (@{{agencia.tipo_cuenta}} No. <strong>@{{agencia.numero_cuenta}}</strong>).</p>\n'
            + '<p>Cordialmente,<br><strong>@{{agencia.nombre}}</strong> · Tel. @{{agencia.telefono}}</p>';
    } else {
        ti.value = 'PROPUESTA COMERCIAL DE INMUEBLE';
        ta.value = '<h3 style="text-align:center;">FICHA Y PROPUESTA COMERCIAL · CÓDIGO @{{inmueble.codigo}}</h3>\n'
            + '<p><strong>@{{inmueble.titulo}}</strong></p>\n'
            + '<p>Ubicación: <strong>@{{inmueble.direccion}}</strong>, barrio @{{inmueble.barrio}}, @{{inmueble.ciudad}} (@{{inmueble.departamento}}) · Estrato @{{inmueble.estrato}} · Área total: @{{inmueble.area_total}} · Habitaciones: @{{inmueble.habitaciones}} · Baños: @{{inmueble.banos}}.</p>\n'
            + '<p>Valor de Venta: <strong>@{{inmueble.precio_venta}}</strong> (@{{inmueble.precio_venta_letras}}) · Canon Arriendo: <strong>@{{inmueble.precio_arriendo}}</strong> · Administración: @{{inmueble.administracion}}.</p>\n'
            + '<p>Referencia vivienda VIS @{{parametro.anio}}: hasta <strong>@{{parametro.vis_tope_cop}}</strong> (135 SMMLV). Ver detalles completos en: @{{inmueble.url}}.</p>\n'
            + '<p>Atentamente, <strong>@{{agencia.nombre}}</strong> · WhatsApp @{{agencia.telefono}}.</p>';
    }
    var btn = document.getElementById('btnCompPreview');
    if (btn) btn.click();
}

(function () {
    var srcSel = document.getElementById('cmiCreateSourceTable');
    if (srcSel) {
        srcSel.addEventListener('change', function () {
            cmiLoadTableColumns(this.value, 'cmiCreateColList', 'cmiColHint');
        });
    }
    var editSrcSel = document.getElementById('editVarTable');
    if (editSrcSel) {
        editSrcSel.addEventListener('change', function () {
            cmiLoadTableColumns(this.value, 'cmiEditColList');
        });
    }

    // Compilador Universal
    var form = document.getElementById('cmiUniversalCompilerForm');
    var btnPrev = document.getElementById('btnCompPreview');
    var btnWord = document.getElementById('btnCompWord');
    var ta = document.getElementById('compTemplateHtml');

    document.querySelectorAll('.cmi-comp-pill').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!ta) return;
            var token = '\u007B\u007B' + this.getAttribute('data-var') + '\u007D\u007D';
            var start = ta.selectionStart || 0;
            var end = ta.selectionEnd || 0;
            ta.value = ta.value.substring(0, start) + token + ta.value.substring(end);
            ta.selectionStart = ta.selectionEnd = start + token.length;
            ta.focus();
        });
    });

    var vs = document.getElementById('compVarSearch');
    if (vs) {
        vs.addEventListener('input', function () {
            var q = this.value.toLowerCase().trim();
            document.querySelectorAll('.cmi-comp-pill').forEach(function (p) {
                var txt = (p.getAttribute('data-var') + ' ' + p.getAttribute('title')).toLowerCase();
                p.style.display = (!q || txt.indexOf(q) !== -1) ? '' : 'none';
            });
        });
    }

    if (btnPrev && form) {
        btnPrev.addEventListener('click', function () {
            var fd = new FormData(form);
            fetch('{{ route("backoffice.sistemas.variables.compile") }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data || !data.ok) return;
                document.getElementById('compResultPaper').innerHTML = data.compiled_html;
                var st = document.getElementById('compStatusBar');
                if (st) {
                    var miss = (data.missing_keys || []).length;
                    st.innerHTML = 'Variables detectadas: <strong>' + data.used_count + '</strong> · '
                        + (miss === 0
                            ? '<span style="color:#15803d;">Todas resueltas correctamente</span>'
                            : '<span style="color:#b45309;">' + miss + ' sin dato en los registros elegidos (resaltadas en amarillo)</span>');
                }
            });
        });
    }

    if (btnWord && form) {
        btnWord.addEventListener('click', function () {
            var oldAction = form.action;
            form.action = '{{ route("backoffice.sistemas.variables.word") }}';
            form.submit();
            form.action = oldAction;
        });
    }
})();
</script>
@endsection
