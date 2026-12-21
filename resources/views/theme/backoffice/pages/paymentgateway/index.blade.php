@extends('theme.backoffice.layouts.admin')

@section('title', 'Pasarelas de Pago de Colombia')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .pg-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
        @media (max-width: 991px) { .pg-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .pg-kpi-grid { grid-template-columns: 1fr; } }
        .pg-kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 12px rgba(15,23,42,.04); }
        .pg-kpi-ico { width: 46px; height: 46px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pg-kpi-num { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.1; }
        .pg-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 2px; }
        .pg-guide-bar { background: linear-gradient(135deg, #f0fdf4, #eff6ff); border: 1px solid #bbf7d0; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
        table.dataTable thead th { text-align: center !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Pasarelas de Pago</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'credit_card',
        'title' => 'Pasarelas de Pago — Colombia',
        'subtitle' => 'Administra Wompi (Bancolombia), ePayco, PayU Latam, Bold.co, Mercado Pago, Transferencia Bancaria, Nequi/Bre-B y Daviplata.',
        'actions' => [
            ['label' => 'Nueva Pasarela', 'url' => route('backoffice.paymentgateway.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Bancos Colombia', 'url' => route('backoffice.bank.index'), 'icon' => 'account_balance'],
            ['label' => 'Ir a Recaudos', 'url' => route('backoffice.payment.index'), 'icon' => 'payment'],
            ['label' => 'Ver /pagos Web', 'url' => route('frontoffice.pagos.index'), 'icon' => 'public', 'blank' => true],
        ],
    ])

    <div class="pg-kpi-grid">
        <div class="pg-kpi-card">
            <span class="pg-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">device_hub</i></span>
            <div><div class="pg-kpi-num">{{ $stats['total'] ?? 0 }}</div><div class="pg-kpi-lbl">Pasarelas Registradas</div></div>
        </div>
        <div class="pg-kpi-card">
            <span class="pg-kpi-ico" style="background:#ecfdf5;color:#15803d;"><i class="material-icons">visibility</i></span>
            <div><div class="pg-kpi-num">{{ $stats['active'] ?? 0 }}</div><div class="pg-kpi-lbl">Activas en /pagos</div></div>
        </div>
        <div class="pg-kpi-card">
            <span class="pg-kpi-ico" style="background:#f0fdf4;color:#166534;"><i class="material-icons">verified_user</i></span>
            <div><div class="pg-kpi-num">{{ $stats['ready'] ?? 0 }}</div><div class="pg-kpi-lbl">Listas para Cobro</div></div>
        </div>
        <div class="pg-kpi-card">
            <span class="pg-kpi-ico" style="background:#fef9c3;color:#a16207;"><i class="material-icons">flash_on</i></span>
            <div><div class="pg-kpi-num">{{ $stats['production'] ?? 0 }}</div><div class="pg-kpi-lbl">Activas en Producción</div></div>
        </div>
    </div>

    <div class="pg-guide-bar">
        <div style="font-size:13px;color:#14532d;line-height:1.45;">
            <strong><i class="material-icons tiny" style="vertical-align:middle;">info</i> Activación rápida:</strong>
            Haz clic en el botón de <strong>Configurar (⚙)</strong> de cualquier pasarela colombiana para pegar tus llaves (Wompi, ePayco, PayU, Bold, Mercado Pago) o editar los datos de Transferencia / Nequi / Daviplata. Puedes alternar <em>Pruebas / Producción</em> y <em>Activa / Inactiva</em> en 1 clic directamente en la tabla.
        </div>
        <form method="POST" action="{{ route('backoffice.paymentgateway.seed_colombia') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn waves-effect waves-light green darken-3" style="border-radius:10px;text-transform:none;font-weight:700;">
                <i class="material-icons left">stars</i>Cargar 8 Pasarelas Colombia
            </button>
        </form>
    </div>

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div class="responsive-table">
                <table id="gateways" class="display black-text" style="width:100%">
                    <thead>
                        <tr class="green-text">
                            <th>#</th>
                            <th>Pasarela / Medios Soportados</th>
                            <th>Credenciales</th>
                            <th>Entorno</th>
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
    <script src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
    $(function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        var table = $('#gateways').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('backoffice.paymentgateway.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'id', className: 'dt-center', width: '40px' },
                { data: 'provider_badge', name: 'name' },
                { data: 'readiness', name: 'readiness', className: 'dt-center', orderable: false, searchable: false },
                { data: 'mode_badge', name: 'test_mode', className: 'dt-center' },
                { data: 'active_badge', name: 'active', className: 'dt-center' },
                { data: 'action', name: 'action', className: 'dt-center', orderable: false, searchable: false },
            ],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });

        $('body').on('click', '.btnToggleActive', function () {
            var id = $(this).data('id');
            $.post('/paymentgateway/' + id + '/toggle-active', function (resp) {
                if (resp.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: resp.message, showConfirmButton: false, timer: 2200 });
                    table.ajax.reload(null, false);
                }
            });
        });

        $('body').on('click', '.btnToggleMode', function () {
            var id = $(this).data('id');
            $.post('/paymentgateway/' + id + '/toggle-mode', function (resp) {
                if (resp.success) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: resp.message, showConfirmButton: false, timer: 2400 });
                    table.ajax.reload(null, false);
                }
            });
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id'), name = $(this).data('name');
            Swal.fire({
                title: '¿Mover a papelera?',
                text: 'La pasarela "' + name + '" dejará de mostrarse en el sitio web.',
                icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (r.isConfirmed) {
                    $.ajax({ url: '/paymentgateway/' + id, method: 'DELETE', dataType: 'json' })
                        .done(function (resp) {
                            Swal.fire({ icon: 'success', title: 'Listo', text: resp.message, timer: 1800, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        });
                }
            });
        });

        $('body').on('click', '.botonRestaurar', function (e) {
            e.preventDefault();
            var id = $(this).data('id'), name = $(this).data('name');
            $.post('/paymentgateway/' + id + '/restore_ajax', function (resp) {
                if (resp.success) {
                    Swal.fire({ icon: 'success', title: 'Restaurada', text: resp.message, timer: 1800, showConfirmButton: false });
                    table.ajax.reload(null, false);
                }
            });
        });
    });
    </script>
@endsection
