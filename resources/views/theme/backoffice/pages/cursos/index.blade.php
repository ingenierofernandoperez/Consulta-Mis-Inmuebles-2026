@extends('theme.backoffice.layouts.admin')

@section('title', 'Cursos y Capacitaciones · Academia CMI')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    @include('theme.backoffice.layouts.includes.erp-module-styles')
    <style>
        .cmi-cur-thumb {
            width: 78px;
            height: 48px;
            border-radius: 9px;
            object-fit: cover;
            border: 1.5px solid #cbd5e1;
            display: block;
            margin: 0 auto;
            background: #0f172a;
        }
        .cmi-cur-act-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }
        .cmi-cur-ico-btn {
            width: 32px !important;
            height: 32px !important;
            padding: 0 !important;
            border-radius: 8px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: 1px solid transparent !important;
            cursor: pointer;
            text-decoration: none !important;
            transition: transform .14s ease, opacity .14s ease;
        }
        .cmi-cur-ico-btn:hover { transform: translateY(-1px); opacity: .92; }
        .cmi-cur-ico-btn i { font-size: 17px !important; line-height: 1 !important; margin: 0 !important; }
        .cmi-cur-ico-btn.is-view { background: #ecfdf5 !important; border-color: #86efac !important; color: #166534 !important; }
        .cmi-cur-ico-btn.is-edit { background: #eff6ff !important; border-color: #93c5fd !important; color: #1d4ed8 !important; }
        .cmi-cur-ico-btn.is-pdf  { background: #fef3c7 !important; border-color: #fcd34d !important; color: #92400e !important; }
        .cmi-cur-ico-btn.is-web  { background: #f0fdfa !important; border-color: #5eead4 !important; color: #0f766e !important; }
        .cmi-cur-ico-btn.is-del  { background: #fef2f2 !important; border-color: #fca5a5 !important; color: #b91c1c !important; }
        .cmi-cur-ico-btn.is-rest { background: #15803d !important; border-color: #15803d !important; color: #ffffff !important; }
        .cmi-cur-ico-btn.is-view:hover { background: #15803d !important; color: #ffffff !important; }
        .cmi-cur-ico-btn.is-edit:hover { background: #1d4ed8 !important; color: #ffffff !important; }
        .cmi-cur-ico-btn.is-pdf:hover  { background: #b45309 !important; color: #ffffff !important; }
        .cmi-cur-ico-btn.is-web:hover  { background: #0f766e !important; color: #ffffff !important; }
        .cmi-cur-ico-btn.is-del:hover  { background: #dc2626 !important; color: #ffffff !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:#0f172a;">Administración</a></li>
    <li class="breadcrumb-item active">Cursos y Capacitaciones</li>
@endsection

@section('content')
<div class="section cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'school',
        'title' => 'Cursos y Capacitaciones · Academia Inmobiliaria CMI',
        'subtitle' => 'Gestiona diplomados, cursos, talleres, seminarios, temarios, inscritos y certificados oficiales con QR verificable.',
        'actions' => [
            ['label' => 'Nuevo Curso / Capacitación', 'url' => route('backoffice.cursos.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Inscritos y Certificados', 'url' => route('backoffice.cursos.enrollments'), 'icon' => 'people'],
            ['label' => 'Ver Portal Público', 'url' => route('frontoffice.cursos.index'), 'icon' => 'public', 'blank' => true],
        ],
    ])

    {{-- KPIs --}}
    <div class="cmi-kpi-grid">
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-green"><i class="material-icons">school</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['total'] }}</div>
                <div class="cmi-kpi-lbl">Programas Registrados</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-blue"><i class="material-icons">public</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['published'] }}</div>
                <div class="cmi-kpi-lbl">Activos en Portal Web</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-purple"><i class="material-icons">groups</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['enrollments_total'] }}</div>
                <div class="cmi-kpi-lbl">Participantes Inscritos</div>
            </div>
        </div>
        <div class="cmi-kpi-box">
            <div class="cmi-kpi-ico is-amber"><i class="material-icons">verified_user</i></div>
            <div>
                <div class="cmi-kpi-val">{{ $stats['certificates_issued'] }}</div>
                <div class="cmi-kpi-lbl">Certificados Emitidos</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            {{-- Barra de filtros --}}
            <div class="cmi-filter-bar">
                <div class="cmi-pill-group">
                    <a href="{{ route('backoffice.cursos.index', ['scope' => 'all', 'category' => $selectedCategory]) }}" class="cmi-pill-btn {{ $scope === 'all' ? 'is-active' : '' }}" style="text-decoration:none;">Todos <span class="cmi-pill-cnt">{{ $stats['total'] }}</span></a>
                    <a href="{{ route('backoffice.cursos.index', ['scope' => 'published', 'category' => $selectedCategory]) }}" class="cmi-pill-btn {{ $scope === 'published' ? 'is-active' : '' }}" style="text-decoration:none;">Publicados <span class="cmi-pill-cnt">{{ $stats['published'] }}</span></a>
                    <a href="{{ route('backoffice.cursos.index', ['scope' => 'free', 'category' => $selectedCategory]) }}" class="cmi-pill-btn {{ $scope === 'free' ? 'is-active' : '' }}" style="text-decoration:none;">Gratuitos</a>
                    <a href="{{ route('backoffice.cursos.index', ['scope' => 'draft', 'category' => $selectedCategory]) }}" class="cmi-pill-btn {{ $scope === 'draft' ? 'is-active' : '' }}" style="text-decoration:none;">Ocultos / Borrador</a>
                    <a href="{{ route('backoffice.cursos.index', ['scope' => 'trashed']) }}" class="cmi-pill-btn {{ $scope === 'trashed' ? 'is-active' : '' }}" style="text-decoration:none;">Papelera <span class="cmi-pill-cnt">{{ $stats['trashed'] }}</span></a>
                </div>

                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <form method="GET" action="{{ route('backoffice.cursos.index') }}" style="margin:0;display:flex;gap:8px;align-items:center;">
                        <input type="hidden" name="scope" value="{{ $scope }}">
                        <select name="category" class="browser-default cmi-filter-select" onchange="this.form.submit()">
                            <option value="all">Todas las categorías</option>
                            @foreach($categories as $ck => $cm)
                                <option value="{{ $ck }}" {{ $selectedCategory === $ck ? 'selected' : '' }}>{{ $cm['label'] }}</option>
                            @endforeach
                        </select>
                    </form>
                    <form method="POST" action="{{ route('backoffice.cursos.seed') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="cmi-erp-btn is-slate" title="Sincronizar cursos base del catálogo inmobiliario">
                            <i class="material-icons">sync</i> Cargar Catálogo Base
                        </button>
                    </form>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table id="cmiCoursesTable" class="display responsive nowrap" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Portada</th>
                            <th>Código / Programa</th>
                            <th>Modalidad e Intensidad</th>
                            <th>Inversión</th>
                            <th>Inscritos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $c)
                            @php
                                $catM = $c->categoryMeta();
                                $modM = $c->modalityMeta();
                                $stM = $c->statusMeta();
                                $enrolled = $c->enrolledCount();
                            @endphp
                            <tr>
                                <td style="text-align:center;">
                                    <img src="{{ $c->imageUrl() }}" alt="{{ $c->title }}" class="cmi-cur-thumb">
                                </td>
                                <td style="text-align:left;min-width:240px;">
                                    <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                        <span class="cmi-code-pill">{{ $c->code ?: ('CUR-' . $c->id) }}</span>
                                        <span style="padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:800;background:{{ $catM['bg'] }};color:{{ $catM['color'] }};">{{ $catM['label'] }}</span>
                                        @if($c->featured === 'Si')
                                            <span class="cmi-badge-amber">★ Destacado</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('backoffice.cursos.show', $c->id) }}" style="display:block;font-weight:800;color:#0f172a;font-size:0.89rem;margin-top:4px;text-decoration:none;">
                                        {{ $c->title }}
                                    </a>
                                    <small style="color:#64748b;">{{ $c->typeLabel() }} · Docente: {{ $c->instructor_name ?: 'Equipo CMI' }}</small>
                                </td>
                                <td style="text-align:center;">
                                    <strong style="color:#0f172a;font-size:0.83rem;display:block;">{{ $modM['label'] }}</strong>
                                    <small style="color:#475569;">{{ $c->duration_hours }}h · {{ $c->sessions_count }} sesiones</small>
                                    @if($c->start_date)
                                        <div style="font-size:11px;color:#15803d;font-weight:700;margin-top:2px;">Inicio: {{ $c->start_date->format('d/m/Y') }}</div>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    @if($c->isFree())
                                        <span class="cmi-badge-green">GRATUITO</span>
                                    @else
                                        <strong style="color:#14532d;font-size:0.88rem;display:block;">{{ $c->formattedPrice() }}</strong>
                                        @if($c->hasPromo())
                                            <small style="color:#94a3b8;text-decoration:line-through;">{{ $c->formattedRegularPrice() }}</small>
                                        @endif
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    <a href="{{ route('backoffice.cursos.show', $c->id) }}#inscritos" style="text-decoration:none;">
                                        <strong style="font-size:1rem;color:#1d4ed8;">{{ $enrolled }}</strong>
                                        <small style="color:#64748b;display:block;">{{ $c->capacity > 0 ? ('de ' . $c->capacity . ' cupos') : 'Sin límite' }}</small>
                                    </a>
                                </td>
                                <td style="text-align:center;">
                                    <span style="display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:800;background:{{ $stM['bg'] }};color:{{ $stM['color'] }};">
                                        {{ $stM['label'] }}
                                    </span>
                                    <div style="font-size:11px;margin-top:3px;font-weight:700;color:{{ $c->active === 'Si' ? '#15803d' : '#94a3b8' }};">
                                        {{ $c->active === 'Si' ? '● Visible Web' : '○ Oculto' }}
                                    </div>
                                </td>
                                <td style="text-align:center;">
                                    <div class="cmi-cur-act-wrap">
                                        <a href="{{ route('backoffice.cursos.show', $c->id) }}" class="cmi-cur-ico-btn is-view" title="Ver ficha e inscritos">
                                            <i class="material-icons">visibility</i>
                                        </a>
                                        @if(!$c->trashed())
                                            <a href="{{ route('backoffice.cursos.edit', $c->id) }}" class="cmi-cur-ico-btn is-edit" title="Editar curso y temario">
                                                <i class="material-icons">edit</i>
                                            </a>
                                            <a href="{{ route('backoffice.cursos.print_course', $c->id) }}" target="_blank" class="cmi-cur-ico-btn is-pdf" title="Ficha Oficial PDF">
                                                <i class="material-icons">picture_as_pdf</i>
                                            </a>
                                            <a href="{{ route('frontoffice.cursos.show', $c->slug) }}" target="_blank" class="cmi-cur-ico-btn is-web" title="Ver en Sitio Web">
                                                <i class="material-icons">public</i>
                                            </a>
                                            <form method="POST" action="{{ route('backoffice.cursos.destroy', $c->id) }}" style="margin:0;display:inline;" onsubmit="return confirm('¿Enviar este curso a la papelera?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cmi-cur-ico-btn is-del" title="Mover a papelera">
                                                    <i class="material-icons">delete</i>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('backoffice.cursos.restore', $c->id) }}" style="margin:0;display:inline;">
                                                @csrf
                                                <button type="submit" class="cmi-cur-ico-btn is-rest" title="Restaurar curso">
                                                    <i class="material-icons">restore</i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
<script>
$(function () {
    if ($.fn.DataTable && $('#cmiCoursesTable').length) {
        $('#cmiCoursesTable').DataTable({
            responsive: true,
            pageLength: 15,
            order: [],
            dom: 'Bfrtip',
            buttons: window.cmiStandardDtButtons ? window.cmiStandardDtButtons('Cursos_y_Capacitaciones_CMI', [1, 2, 3, 4, 5]) : ['copy', 'excel', 'pdf', 'print'],
            columnDefs: [
                { targets: [0, 6], orderable: false, searchable: false },
                { targets: 6, responsivePriority: 1 },
                { targets: 1, responsivePriority: 2 }
            ],
            language: window.cmiDtSpanish || {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ cursos',
                zeroRecords: 'No se encontraron cursos con ese criterio.',
                paginate: { next: 'Siguiente', previous: 'Anterior' }
            }
        });
    }
});
</script>
@endsection
