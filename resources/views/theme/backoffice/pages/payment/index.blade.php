@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Pagos y Recaudos')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .pay-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
        @media (max-width: 991px) { .pay-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 575px) { .pay-kpi-grid { grid-template-columns: 1fr; } }
        .pay-kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 12px rgba(15,23,42,.04); }
        .pay-kpi-ico { width: 46px; height: 46px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pay-kpi-num { font-size: 20px; font-weight: 800; color: #0f172a; line-height: 1.15; }
        .pay-kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 2px; }
        .pay-filter-bar { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; padding: 12px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; }
        .pay-filter-select { border: 1.5px solid #cbd5e1 !important; border-radius: 9px !important; padding: 7px 12px !important; background: #fff !important; font-size: 13px !important; height: auto !important; min-width: 190px; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item active">Pagos y Recaudos</li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'payment',
        'title' => 'Módulo de Pagos y Recaudos',
        'subtitle' => 'Controla recaudos de cánones, avalúos, administraciones, transferencias y pagos en línea de pasarelas de Colombia.',
        'actions' => [
            ['label' => 'Registrar Pago', 'url' => route('backoffice.payment.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Pasarelas Colombia', 'url' => route('backoffice.paymentgateway.index'), 'icon' => 'credit_card'],
            ['label' => 'Bancos Colombia', 'url' => route('backoffice.bank.index'), 'icon' => 'account_balance'],
            ['label' => 'Recibos de Caja', 'url' => route('backoffice.cashreceipt.index'), 'icon' => 'receipt'],
            ['label' => 'Ver /pagos Web', 'url' => route('frontoffice.pagos.index'), 'icon' => 'public', 'blank' => true],
        ],
    ])

    <div class="pay-kpi-grid">
        <div class="pay-kpi-card">
            <span class="pay-kpi-ico" style="background:#dcfce7;color:#166534;"><i class="material-icons">account_balance_wallet</i></span>
            <div>
                <div class="pay-kpi-num">${{ number_format($stats['approved_total'] ?? 0, 0, ',', '.') }}</div>
                <div class="pay-kpi-lbl">Total Aprobado ({{ $stats['approved_count'] ?? 0 }} pagos)</div>
            </div>
        </div>
        <div class="pay-kpi-card">
            <span class="pay-kpi-ico" style="background:#eff6ff;color:#1d4ed8;"><i class="material-icons">date_range</i></span>
            <div>
                <div class="pay-kpi-num">${{ number_format($stats['month_total'] ?? 0, 0, ',', '.') }}</div>
                <div class="pay-kpi-lbl">Recaudo del Mes Actual</div>
            </div>
        </div>
        <div class="pay-kpi-card">
            <span class="pay-kpi-ico" style="background:#fef3c7;color:#92400e;"><i class="material-icons">hourglass_empty</i></span>
            <div>
                <div class="pay-kpi-num">{{ $stats['in_review_count'] ?? 0 }}</div>
                <div class="pay-kpi-lbl">Por Verificar (Transferencia/Nequi)</div>
            </div>
        </div>
        <div class="pay-kpi-card">
            <span class="pay-kpi-ico" style="background:#f1f5f9;color:#334155;"><i class="material-icons">schedule</i></span>
            <div>
                <div class="pay-kpi-num">{{ $stats['pending_count'] ?? 0 }}</div>
                <div class="pay-kpi-lbl">Pendientes ({{ $stats['total_count'] ?? 0 }} totales)</div>
            </div>
        </div>
    </div>

    <div class="card" style="border-radius:14px;">
        <div class="card-content">
            <div class="pay-filter-bar">
                <strong style="color:#0f172a;font-size:13px;"><i class="material-icons tiny" style="vertical-align:middle;">filter_list</i> Filtrar:</strong>
                <select id="filterStatus" class="pay-filter-select browser-default">
                    <option value="all">Todos los estados</option>
                    <option value="approved">Aprobados</option>
                    <option value="in_review">En verificación</option>
                    <option value="pending">Pendientes</option>
                    <option value="rejected">Rechazados</option>
                    <option value="cancelled">Anulados</option>
                </select>
                <select id="filterGateway" class="pay-filter-select browser-default">
                    <option value="all">Todas las pasarelas</option>
                    @foreach($gateways as $gw)
                        <option value="{{ $gw->id }}">{{ $gw->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="responsive-table">
                <table id="receiptstable" class="display black-text" style="width:100%">
                    <thead>
                        <tr class="green-text">
                            <th>Referencia</th>
                            <th>Pagador</th>
                            <th>Concepto</th>
                            <th>Pasarela / Soporte</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th>Fecha</th>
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

        var table = $('#receiptstable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            dom: 'Bfrtip',
            buttons: [
                { text: 'Excel', extend: 'excelHtml5', className: 'dt-button' },
                'pageLength'
            ],
            pageLength: 15,
            ajax: {
                url: "{{ route('backoffice.payment.index') }}",
                data: function (d) {
                    d.status = $('#filterStatus').val();
                    d.gateway_id = $('#filterGateway').val();
                }
            },
            columns: [
                { data: 'reference_col', name: 'reference' },
                { data: 'payer_col', name: 'name' },
                { data: 'concept_col', name: 'concept' },
                { data: 'gateway_col', name: 'gateway_code', className: 'dt-center' },
                { data: 'amount_col', name: 'amount', className: 'dt-center' },
                { data: 'status_col', name: 'status', className: 'dt-center' },
                { data: 'date_col', name: 'payment_date', className: 'dt-center' },
                { data: 'action', name: 'action', className: 'dt-center', orderable: false, searchable: false },
            ],
            order: [[6, 'desc']],
            language: { url: "{{ asset('assets/backoffice/js/scripts/es_es.json') }}" }
        });

        $('#filterStatus, #filterGateway').on('change', function () {
            table.ajax.reload();
        });

        $('body').on('click', '.btnQuickStatus', function () {
            var id = $(this).data('id'), st = $(this).data('status');
            Swal.fire({
                title: '¿Aprobar este pago?',
                text: 'Quedará marcado como Aprobado y si tiene Recibo de Caja vinculado descontará automáticamente su saldo.',
                icon: 'question', showCancelButton: true,
                confirmButtonColor: '#15803d', cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, aprobar', cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (r.isConfirmed) {
                    $.post('/payment/' + id + '/status', { status: st }, function (resp) {
                        if (resp.success) {
                            Swal.fire({ icon: 'success', title: '¡Aprobado!', text: resp.message, timer: 1800, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        }
                    });
                }
            });
        });

        $('body').on('click', '.botonEliminar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            Swal.fire({
                title: '¿Eliminar este recaudo?',
                text: 'Se moverá a la papelera y podrás restaurarlo después.',
                icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
            }).then(function (r) {
                if (r.isConfirmed) {
                    $.ajax({ url: '/payment/' + id, method: 'DELETE', dataType: 'json' })
                        .done(function (resp) {
                            Swal.fire({ icon: 'success', title: 'Eliminado', text: resp.message, timer: 1600, showConfirmButton: false });
                            table.ajax.reload(null, false);
                        });
                }
            });
        });

        $('body').on('click', '.botonRestaurar', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.post('/payment/' + id + '/restore_ajax', function (resp) {
                if (resp.success) {
                    Swal.fire({ icon: 'success', title: 'Restaurado', text: resp.message, timer: 1600, showConfirmButton: false });
                    table.ajax.reload(null, false);
                }
            });
        });
    });
    </script>
@endsection
