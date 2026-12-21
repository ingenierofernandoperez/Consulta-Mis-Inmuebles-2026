@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Bancos y Billeteras de Colombia')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .bk-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px; }
        @media (max-width: 991px) { .bk-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .bk-kpi-grid { grid-template-columns: 1fr; } }
        .bk-kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 15px 18px; display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 12px rgba(15,23,42,.04); }
        .bk-kpi-ico { width: 46px; height: 46px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .bk-kpi-num { font-size: 23px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .bk-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 2px; }
        .bk-seed-bar { background: linear-gradient(135deg, #f0fdf4, #eff6ff); border: 1px solid #bbf7d0; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
        .bk-types-strip { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; margin-top: 8px; }
        .bk-type-chip { background: #fff; border: 1px solid #cbd5e1; color: #1e293b; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        table.dataTable thead th { text-align: center !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Bancos</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'account_balance',
        'title' => 'Catálogo de Bancos y Billeteras — Colombia',
        'subtitle' => 'Integrado con Pasarelas de Pago, Recaudos, Agencias y Usuarios (códigos ACH/PSE y tipos de cuenta bancarios colombianos).',
        'actions' => [
            ['label' => 'Nueva Entidad', 'url' => route('backoffice.bank.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Pasarelas de Pago', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'credit_card'],
            ['label' => 'Directorio Imprimible', 'url' => route('backoffice.bank.print'), 'icon' => 'print', 'blank' => true],
            ['label' => 'Papelera', 'url' => route('backoffice.bank.restore'), 'icon' => 'restore'],
        ],
    ])

    <div class="bk-kpi-grid">
        <div class="bk-kpi-card">
            <span class="bk-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">account_balance</i></span>
            <div><div class="bk-kpi-num">{{ $stats['total'] ?? 0 }}</div><div class="bk-kpi-lbl">Entidades Registradas</div></div>
        </div>
        <div class="bk-kpi-card">
            <span class="bk-kpi-ico" style="background:#dcfce7;color:#166534;"><i class="material-icons">business</i></span>
            <div><div class="bk-kpi-num">{{ $stats['bancos'] ?? 0 }}</div><div class="bk-kpi-lbl">Bancos Tradicionales</div></div>
        </div>
        <div class="bk-kpi-card">
            <span class="bk-kpi-ico" style="background:#fce7f3;color:#9d174d;"><i class="material-icons">smartphone</i></span>
            <div><div class="bk-kpi-num">{{ $stats['digitales'] ?? 0 }}</div><div class="bk-kpi-lbl">Billeteras / Fintech</div></div>
        </div>
        <div class="bk-kpi-card">
            <span class="bk-kpi-ico" style="background:#fef9c3;color:#a16207;"><i class="material-icons">verified_user</i></span>
            <div><div class="bk-kpi-num">{{ $stats['active'] ?? 0 }}</div><div class="bk-kpi-lbl">Activas en Selectores</div></div>
        </div>
    </div>

    <div class="bk-seed-bar">
        <div style="font-size:13px;color:#14532d;line-height:1.45;max-width:740px;">
            <strong><i class="material-icons tiny" style="vertical-align:middle;">stars</i> Catálogo Oficial Colombia (ACH / PSE):</strong>
            Carga o actualiza con 1 clic los <strong>22 bancos, billeteras digitales y neobancos</strong> principales de Colombia (Bancolombia, Davivienda, Bogotá, BBVA, Occidente, Popular, AV Villas, Agrario, Caja Social, Scotiabank, Itaú, Falabella, Nequi, Daviplata, Nu, Lulo, Dale!, RappiPay...) y sus tipos de cuenta.
            @if(isset($accountTypes) && $accountTypes->isNotEmpty())
                <div class="bk-types-strip">
                    <span style="font-size:11.5px;font-weight:800;color:#14532d;">Tipos de cuenta activos:</span>
                    @foreach($accountTypes as $at)
                        <span class="bk-type-chip">{{ $at->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>
        <form method="POST" action="{{ route('backoffice.bank.seed_colombia') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn waves-effect waves-light green darken-3 white-text" style="border-radius:10px;text-transform:none;font-weight:800;">
                <i class="material-icons left">sync</i>Cargar 22 Bancos de Colombia
            </button>
        </form>
    </div>

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div class="responsive-table">
                <table id="banks" class="display black-text" style="width:100%">
                    <thead>
                        <tr class="green-text">
                            <th>#</th>
                            <th>Entidad Bancaria / Billetera</th>
                            <th>Tipo</th>
                            <th>Cód. ACH/PSE</th>
                            <th>Integraciones</th>
                            <th>Estado</th>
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
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
    $(function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        var table = $('#banks').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            pageLength: 25,
            buttons: [
                { text: 'Nueva Entidad', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.bank.create') }}"; } },
                { text: 'Exportar Excel', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.bank.export') }}"; } },
                { text: 'Importar', className: 'dt-button', action: function () { window.location = "{{ route('backoffice.bank.import') }}"; } },
                'pageLength'
            ],
            ajax: "{{ route('backoffice.bank.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'id', className: 'dt-center', width: '36px' },
                { data: 'entity_col', name: 'name' },
                { data: 'type_col', name: 'entity_type', className: 'dt-center' },
                { data: 'code_col', name: 'code', className: 'dt-center' },
                { data: 'usage_col', name: 'usage_col', className: 'dt-center', orderable: false, searchable: false },
                { data: 'active_col', name: 'active', className: 'dt-center' },
                { data: 'action', name: 'action', className: 'dt-center', orderable: false, searchable: false },
            ],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });

        $('body').on('click', '.btnToggleActive', function () {
            var id = $(this).data('id');
            $.post('/bank/' + id + '/toggle-active', function (resp) {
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
                text: 'La entidad "' + name + '" dejará de aparecer en los selectores de Agencias, Usuarios y Pasarelas.',
                icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (r.isConfirmed) {
                    $.ajax({ url: '/bank/' + id, method: 'DELETE', dataType: 'json' })
                        .done(function (resp) {
                            Swal.fire({ icon: 'success', title: 'Listo', text: resp.message, timer: 1600, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        });
                }
            });
        });

        $('body').on('click', '.botonRestaurar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.post('/bank/' + id + '/restore_ajax', function (resp) {
                if (resp.success) {
                    Swal.fire({ icon: 'success', title: 'Restaurada', text: resp.message, timer: 1600, showConfirmButton: false });
                    table.ajax.reload(null, false);
                }
            });
        });
    });
    </script>
@endsection
