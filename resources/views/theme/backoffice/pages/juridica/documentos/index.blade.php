@extends('theme.backoffice.layouts.admin')

@section('title', 'Jurídica · Biblioteca de Documentos (Modelos Dinámicos)')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .jur-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px; }
        @media (max-width: 991px) { .jur-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .jur-kpi-grid { grid-template-columns: 1fr; } }
        .jur-kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 15px 18px; display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 14px rgba(15,23,42,.04); }
        .jur-kpi-ico { width: 48px; height: 48px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .jur-kpi-num { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .jur-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 2px; }

        .jur-banner { background: linear-gradient(135deg, #0f291e 0%, #1b5e20 65%, #166534 100%); color: #fff; border-radius: 16px; padding: 18px 22px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; box-shadow: 0 10px 24px rgba(15,41,30,.16); }
        .jur-banner p { margin: 4px 0 0; font-size: 13px; color: #dcfce7; line-height: 1.5; max-width: 760px; }

        .jur-filter-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; margin-bottom: 18px; box-shadow: 0 4px 12px rgba(15,23,42,.03); }
        .jur-chip-row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 12px; }
        .jur-chip { border: 1px solid #cbd5e1; background: #f8fafc; color: #1e293b; border-radius: 999px; padding: 6px 13px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all .15s ease; }
        .jur-chip:hover { border-color: #15803d; color: #15803d; background: #f0fdf4; }
        .jur-chip.active { background: #14532d; border-color: #14532d; color: #fff; box-shadow: 0 4px 10px rgba(20,83,45,.2); }
        .jur-chip .jur-cnt { background: rgba(15,23,42,.08); padding: 1px 7px; border-radius: 999px; font-size: 11px; }
        .jur-chip.active .jur-cnt { background: rgba(255,255,255,.22); color: #fff; }

        .jur-filters-grid { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 12px; align-items: end; }
        @media (max-width: 900px) { .jur-filters-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 575px) { .jur-filters-grid { grid-template-columns: 1fr; } }
        .jur-select-native { display: block !important; width: 100%; height: 40px; border: 1px solid #cbd5e1; border-radius: 10px; padding: 0 12px; font-size: 13px; font-weight: 600; color: #0f172a; background: #fff; }
        .jur-lbl-sm { display: block; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: .3px; }
        table.dataTable thead th { text-align: left !important; font-size: 12px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Jurídica · Documentos Dinámicos</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'gavel',
        'title' => 'Jurídica · Biblioteca de Documentos (Modelos Dinámicos)',
        'subtitle' => 'Índice General completo de Práctica General de Derecho (11 Partes + Anexo Avalúos R.A.A.) listo para cargar, parametrizar variables {{...}} y generar contratos oficiales.',
        'actions' => [
            ['label' => 'Nuevo Modelo', 'url' => route('backoffice.juridica.documentos.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Variables Dinámicas', 'url' => route('backoffice.sistemas.variables'), 'icon' => 'code'],
            ['label' => 'Módulo de Contrataciones', 'url' => route('backoffice.juridica.contrataciones.index'), 'icon' => 'assignment_turned_in'],
        ],
    ])

    @if(session('success'))
        <div class="card-panel green lighten-5 green-text text-darken-4" style="border-radius:12px;border:1px solid #bbf7d0;padding:12px 16px;font-weight:700;">
            <i class="material-icons tiny" style="vertical-align:middle;margin-right:6px;">check_circle</i>{{ session('success') }}
        </div>
    @endif

    <div class="jur-kpi-grid">
        <div class="jur-kpi-card">
            <span class="jur-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">import_contacts</i></span>
            <div>
                <div class="jur-kpi-num">{{ $stats['total'] ?? 0 }}</div>
                <div class="jur-kpi-lbl">Títulos en Índice Jurídico</div>
            </div>
        </div>
        <div class="jur-kpi-card">
            <span class="jur-kpi-ico" style="background:#dcfce7;color:#166534;"><i class="material-icons">verified_user</i></span>
            <div>
                <div class="jur-kpi-num">{{ $stats['listos'] ?? 0 }}</div>
                <div class="jur-kpi-lbl">Modelos Dinámicos Listos</div>
            </div>
        </div>
        <div class="jur-kpi-card">
            <span class="jur-kpi-ico" style="background:#fef3c7;color:#92400e;"><i class="material-icons">hourglass_empty</i></span>
            <div>
                <div class="jur-kpi-num">{{ $stats['pendientes'] ?? 0 }}</div>
                <div class="jur-kpi-lbl">Pendientes de Parametrizar</div>
            </div>
        </div>
        <div class="jur-kpi-card">
            <span class="jur-kpi-ico" style="background:#f3e8ff;color:#6d28d9;"><i class="material-icons">star</i></span>
            <div>
                <div class="jur-kpi-num">{{ $stats['core'] ?? 0 }}</div>
                <div class="jur-kpi-lbl">Inmobiliarios y Notariales</div>
            </div>
        </div>
    </div>

    <div class="jur-banner">
        <div>
            <div style="font-size:15.5px;font-weight:800;display:flex;align-items:center;gap:8px;">
                <i class="material-icons" style="color:#fde047;">stars</i>
                Flujo de Dinamización Progresiva de Modelos
            </div>
            <p>
                Todos los títulos del PDF <strong>Índice General de Práctica de Derecho</strong> están indexados por Parte, Título, Subsección y Página exacta.
                Pulsa <strong>Cargar / Dinamizar</strong> en cualquier registro para pegar el texto jurídico, insertar variables <code>@{{inmueble.direccion}}</code>, <code>@{{parte1.nombre}}</code>, <code>@{{contrato.valor_letras}}</code> y dejarlo listo para <strong>Contrataciones</strong>.
            </p>
        </div>
        <form method="POST" action="{{ route('backoffice.juridica.documentos.sync_index') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn waves-effect waves-light amber darken-2 black-text" style="border-radius:10px;text-transform:none;font-weight:800;box-shadow:0 4px 12px rgba(0,0,0,.2);">
                <i class="material-icons left">sync</i>Sincronizar Índice Completo
            </button>
        </form>
    </div>

    <div class="jur-filter-card">
        <div class="jur-chip-row" id="jurQuickChips">
            <button type="button" class="jur-chip active" data-preset="all">
                <i class="material-icons" style="font-size:15px;">apps</i> Todos
                <span class="jur-cnt">{{ $stats['total'] ?? 0 }}</span>
            </button>
            <button type="button" class="jur-chip" data-preset="ready">
                <i class="material-icons" style="font-size:15px;">verified_user</i> Dinámicos Listos
                <span class="jur-cnt">{{ $stats['listos'] ?? 0 }}</span>
            </button>
            <button type="button" class="jur-chip" data-preset="core">
                <i class="material-icons" style="font-size:15px;">star</i> ★ Inmobiliarios y Notariales
                <span class="jur-cnt">{{ $stats['core'] ?? 0 }}</span>
            </button>
            @foreach($contractTypes as $typeKey => $meta)
                <button type="button" class="jur-chip" data-preset="cat:{{ $typeKey }}">
                    <i class="material-icons" style="font-size:15px;">{{ $meta['icon'] }}</i> {{ $meta['label'] }}
                    <span class="jur-cnt">{{ $stats['by_category'][$typeKey] ?? 0 }}</span>
                </button>
            @endforeach
            <button type="button" class="jur-chip" data-preset="pending">
                <i class="material-icons" style="font-size:15px;">hourglass_empty</i> Pendientes
                <span class="jur-cnt">{{ $stats['pendientes'] ?? 0 }}</span>
            </button>
            @if(($stats['trashed'] ?? 0) > 0)
                <button type="button" class="jur-chip" data-preset="trashed" style="border-color:#fca5a5;color:#991b1b;">
                    <i class="material-icons" style="font-size:15px;">delete</i> Papelera
                    <span class="jur-cnt">{{ $stats['trashed'] }}</span>
                </button>
            @endif
        </div>

        <div class="jur-filters-grid">
            <div>
                <label class="jur-lbl-sm" for="filterPart">Parte del Índice General (1 a 12)</label>
                <select id="filterPart" class="browser-default jur-select-native">
                    <option value="all">Todas las Partes ({{ $stats['total'] ?? 0 }} modelos)</option>
                    @foreach($parts as $pNum => $pName)
                        <option value="{{ $pNum }}">{{ $pName }} ({{ $stats['by_part'][$pNum] ?? 0 }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="jur-lbl-sm" for="filterStatus">Estado de Parametrización</label>
                <select id="filterStatus" class="browser-default jur-select-native">
                    <option value="all">Todos los estados</option>
                    @foreach($statusMeta as $stKey => $st)
                        <option value="{{ $stKey }}">{{ $st['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="jur-lbl-sm" for="filterCategory">Tipo de Contratación</label>
                <select id="filterCategory" class="browser-default jur-select-native">
                    <option value="all">Todas las categorías</option>
                    @foreach($contractTypes as $typeKey => $meta)
                        <option value="{{ $typeKey }}">{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="button" id="btnResetFilters" class="btn-flat waves-effect" style="height:40px;border:1px solid #cbd5e1;border-radius:10px;text-transform:none;font-weight:700;color:#334155;">
                    <i class="material-icons">clear_all</i><span>Limpiar</span>
                </button>
            </div>
        </div>
    </div>

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div class="responsive-table">
                <table id="jurTemplatesTable" class="display black-text" style="width:100%">
                    <thead>
                        <tr class="green-text">
                            <th style="width:36px;">#</th>
                            <th style="width:115px;">Código / Pág.</th>
                            <th>Título del Modelo y Ubicación en el Índice</th>
                            <th style="width:140px;">Área / Categoría</th>
                            <th style="width:155px;">Estado / Variables</th>
                            <th style="width:80px;">Versión</th>
                            <th style="width:195px;text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('foot')
    <script src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
    $(function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        var state = {
            part_number: 'all',
            status: 'all',
            contracting_category: 'all',
            core_only: '0',
            trashed: '0'
        };

        var table = $('#jurTemplatesTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 25,
            lengthMenu: [[15, 25, 50, 100, -1], ['15', '25', '50', '100', 'Todos']],
            buttons: [
                { text: 'Nuevo Modelo', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.juridica.documentos.create') }}"; } },
                { extend: 'pdfHtml5', className: 'dt-button', text: 'PDF' },
                { extend: 'excelHtml5', className: 'dt-button', text: 'Excel' },
                { extend: 'csvHtml5', className: 'dt-button', text: 'CSV' },
                { extend: 'print', className: 'dt-button', text: 'Imprimir' },
                { extend: 'copyHtml5', className: 'dt-button', text: 'Copiar' },
                'colvis',
                'pageLength'
            ],
            ajax: {
                url: "{{ route('backoffice.juridica.documentos.index') }}",
                data: function (d) {
                    d.part_number = state.part_number;
                    d.status = state.status;
                    d.contracting_category = state.contracting_category;
                    d.core_only = state.core_only;
                    d.trashed = state.trashed;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                { data: 'code_col', name: 'code' },
                { data: 'title_col', name: 'title' },
                { data: 'category_col', name: 'area_tag' },
                { data: 'status_col', name: 'status' },
                { data: 'usage_col', name: 'version' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });

        function reloadTable() {
            table.ajax.reload();
        }

        $('#jurQuickChips').on('click', '.jur-chip', function () {
            $('#jurQuickChips .jur-chip').removeClass('active');
            $(this).addClass('active');
            var preset = $(this).data('preset');

            state.part_number = 'all';
            state.status = 'all';
            state.contracting_category = 'all';
            state.core_only = '0';
            state.trashed = '0';

            if (preset === 'ready') {
                state.status = 'ready';
            } else if (preset === 'pending') {
                state.status = 'pendiente_modelo';
            } else if (preset === 'core') {
                state.core_only = '1';
            } else if (preset === 'trashed') {
                state.trashed = '1';
            } else if (String(preset).indexOf('cat:') === 0) {
                state.contracting_category = String(preset).split(':')[1];
            }

            $('#filterPart').val(state.part_number);
            $('#filterStatus').val(state.status);
            $('#filterCategory').val(state.contracting_category);
            reloadTable();
        });

        $('#filterPart').on('change', function () { state.part_number = $(this).val(); reloadTable(); });
        $('#filterStatus').on('change', function () { state.status = $(this).val(); reloadTable(); });
        $('#filterCategory').on('change', function () { state.contracting_category = $(this).val(); reloadTable(); });

        $('#btnResetFilters').on('click', function () {
            state = { part_number: 'all', status: 'all', contracting_category: 'all', core_only: '0', trashed: '0' };
            $('#filterPart').val('all');
            $('#filterStatus').val('all');
            $('#filterCategory').val('all');
            $('#jurQuickChips .jur-chip').removeClass('active').first().addClass('active');
            table.search('').draw();
        });

        $('body').on('click', '.btnDuplicateTemplate', function () {
            var id = $(this).data('id');
            $.post("{{ url('juridica/documentos') }}/" + id + "/duplicate", function (resp) {
                if (resp.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2500 });
                    reloadTable();
                }
            });
        });

        $('body').on('click', '.btnDeleteTemplate', function () {
            var id = $(this).data('id'), title = $(this).data('title');
            Swal.fire({
                title: '¿Enviar modelo a papelera?',
                text: title,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (r.isConfirmed || r.value) {
                    $.ajax({
                        url: "{{ url('juridica/documentos') }}/" + id,
                        type: 'DELETE',
                        success: function (resp) {
                            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                            reloadTable();
                        }
                    });
                }
            });
        });

        $('body').on('click', '.btnRestoreTemplate', function () {
            var id = $(this).data('id');
            $.post("{{ url('juridica/documentos') }}/" + id + "/restore_ajax", function (resp) {
                if (resp.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                    reloadTable();
                }
            });
        });
    });
    </script>
@endsection
