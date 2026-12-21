@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Servicios Inmobiliarios y Marco Legal')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .srv-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px; }
        @media (max-width: 991px) { .srv-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .srv-kpi-grid { grid-template-columns: 1fr; } }
        .srv-kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 15px 18px; display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 12px rgba(15,23,42,.04); }
        .srv-kpi-ico { width: 46px; height: 46px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .srv-kpi-num { font-size: 23px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .srv-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 2px; }
        .srv-legal-bar { background: linear-gradient(135deg, #0f172a 0%, #14532d 100%); color: #fff; border-radius: 14px; padding: 15px 20px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
        table.dataTable thead th { text-align: center !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Servicios</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'stars',
        'title' => 'Servicios Inmobiliarios · Contenido Legal y Editorial',
        'subtitle' => 'Administra el portafolio de servicios, marco normativo colombiano vigente (Ley 820, Ley 675, Ley 1673 R.A.A., Ley 1581, Ley 2300), entregables, FAQs y fotografía editorial.',
        'actions' => [
            ['label' => 'Nuevo Servicio', 'url' => route('backoffice.service.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Imprimir Portafolio', 'url' => route('backoffice.service.print'), 'icon' => 'print', 'blank' => true],
            ['label' => 'Catálogo 3D', 'url' => route('frontoffice.catalogo.servicios') . '#page/1', 'icon' => 'auto_stories', 'blank' => true],
            ['label' => 'Ver en Sitio Web', 'url' => route('frontoffice.servicios.index'), 'icon' => 'public', 'blank' => true],
        ],
    ])

    <div class="srv-kpi-grid">
        <div class="srv-kpi-card">
            <span class="srv-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">work_outline</i></span>
            <div><div class="srv-kpi-num">{{ $stats['total'] ?? 0 }}</div><div class="srv-kpi-lbl">Servicios Registrados</div></div>
        </div>
        <div class="srv-kpi-card">
            <span class="srv-kpi-ico" style="background:#dcfce7;color:#166534;"><i class="material-icons">public</i></span>
            <div><div class="srv-kpi-num">{{ $stats['active'] ?? 0 }}</div><div class="srv-kpi-lbl">Activos en Sitio Web</div></div>
        </div>
        <div class="srv-kpi-card">
            <span class="srv-kpi-ico" style="background:#fef9c3;color:#a16207;"><i class="material-icons">gavel</i></span>
            <div><div class="srv-kpi-num">{{ $stats['legal_ready'] ?? 0 }}</div><div class="srv-kpi-lbl">Con Marco Legal 2026</div></div>
        </div>
        <div class="srv-kpi-card">
            <span class="srv-kpi-ico" style="background:#f3e8ff;color:#6b21a8;"><i class="material-icons">picture_as_pdf</i></span>
            <div><div class="srv-kpi-num">{{ $stats['with_brochure'] ?? 0 }}</div><div class="srv-kpi-lbl">Con Brochure PDF</div></div>
        </div>
    </div>

    <div class="srv-legal-bar">
        <div style="font-size:13px;line-height:1.45;max-width:720px;">
            <strong style="color:#fde047;"><i class="material-icons tiny" style="vertical-align:middle;">verified_user</i> Motor Legal Colombiano Integrado:</strong>
            Sincroniza automáticamente todos los servicios con leyes colombianas actualizadas (Ley 675/2001, Ley 820/2003, Ley 1673/2013 R.A.A., Decreto 556/2014, CGP, Ley 1581/2012, Ley 2300/2023 y RAC 100), entregables, requisitos y FAQs SEO.
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <form method="POST" action="{{ route('backoffice.service.enrich_legal') }}" style="margin:0;">
                @csrf
                <input type="hidden" name="overwrite" value="0">
                <button type="submit" class="btn waves-effect waves-light amber darken-2 black-text" style="border-radius:10px;text-transform:none;font-weight:800;">
                    <i class="material-icons left">build</i>Completar Vacíos Legales
                </button>
            </form>
            <form method="POST" action="{{ route('backoffice.service.enrich_legal') }}" style="margin:0;" onsubmit="return confirm('¿Actualizar TODOS los servicios con el paquete legal colombiano 2026 completo?');">
                @csrf
                <input type="hidden" name="overwrite" value="1">
                <button type="submit" class="btn waves-effect waves-light green darken-2 white-text" style="border-radius:10px;text-transform:none;font-weight:800;">
                    <i class="material-icons left">gavel</i>Actualizar Todo (Legal 2026)
                </button>
            </form>
        </div>
    </div>

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div class="responsive-table">
                <table id="services" class="display black-text" style="width:100%">
                    <thead>
                        <tr class="green-text">
                            <th>#</th>
                            <th>Fotografía</th>
                            <th>Servicio · Respaldo Legal y Contenido</th>
                            <th>Distintivo Normativo</th>
                            <th>Tarifa</th>
                            <th>Estado Web</th>
                            <th>Acciones</th>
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
    <script src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script>
    $(function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        var table = $('#services').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 15,
            buttons: [
                { text: 'Nuevo Servicio', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.service.create') }}"; } },
                { text: 'Exportar Excel', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.service.export') }}"; } },
                { text: 'Papelera', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.service.restore') }}"; } },
                'pageLength'
            ],
            ajax: "{{ route('backoffice.service.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'id', className: 'dt-center', width: '36px' },
                { data: 'thumb', name: 'image', className: 'dt-center', orderable: false, searchable: false },
                { data: 'service_info', name: 'name' },
                { data: 'legal_badge', name: 'badge', className: 'dt-center' },
                { data: 'price_col', name: 'sale_price', className: 'dt-center' },
                { data: 'active_col', name: 'active', className: 'dt-center' },
                { data: 'action', name: 'action', className: 'dt-center', orderable: false, searchable: false },
            ],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });

        $('body').on('click', '.btnToggleActive', function () {
            var id = $(this).data('id');
            $.post('/service/' + id + '/toggle-active', function (resp) {
                if (resp.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                    table.ajax.reload(null, false);
                }
            });
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id'), name = $(this).data('name');
            Swal.fire({
                title: '¿Mover a papelera?',
                text: 'El servicio "' + name + '" dejará de mostrarse en el sitio web.',
                icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (r.isConfirmed) {
                    $.ajax({ url: '/service/' + id + '/destroy_ajax', method: 'DELETE', dataType: 'json' })
                        .done(function (resp) {
                            Swal.fire({ icon: 'success', title: 'Listo', text: resp.message, timer: 1700, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        });
                }
            });
        });

        $('body').on('click', '.botonRestaurar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.post('/service/' + id + '/restore_ajax', function (resp) {
                if (resp.success) {
                    Swal.fire({ icon: 'success', title: 'Restaurado', text: resp.message, timer: 1700, showConfirmButton: false });
                    table.ajax.reload(null, false);
                }
            });
        });
    });
    </script>
@endsection
