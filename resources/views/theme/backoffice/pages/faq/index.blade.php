@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: FAQ')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.faq.index') }}" style="color:black;">FAQ</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.faq.create') }}">Ingresar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="faqs" class="display black-text" role="grid" aria-describedby="faqs_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Pregunta</th>
                                <th class="centraTh">Activo</th>
                                <th class="centraTh">Util Sí</th>
                                <th class="centraTh">Util No</th>
                                <th class="centraTh">Acción</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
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
    <script type="text/javascript" charset="utf8">
    function eliminarFaq(id, question) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            text: "¿Está seguro de eliminar la pregunta: "+ question +"?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'green',
            cancelButtonColor: 'red',
            confirmButtonText: 'Si, eliminar',
            cancelButtonText: 'Cancelar',
            width: 400,
            allowOutsideClick: false,
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed || result.value) {
                $.ajax({
                    url: '/faq/' + id + '/destroy',
                    method: 'DELETE',
                    dataType:'json',
                    success: function(resp) {
                        if (resp.success) {
                            Swal.fire({
                                text: resp.message,
                                icon: 'success',
                                confirmButtonColor: 'green',
                                confirmButtonText: 'Aceptar',
                                width: 400,
                                allowOutsideClick: false,
                                reverseButtons: true
                            }).then(function(result) {
                                if (result.isConfirmed || result.value) {
                                    $('#faqs').DataTable().ajax.reload();
                                }
                            });
                        }
                    },
                    error: function(resp) {
                        Swal.fire({
                            text: resp.responseJSON.message,
                            icon: 'error',
                            confirmButtonColor: 'red',
                            confirmButtonText: 'Aceptar',
                            width: 400,
                            allowOutsideClick: false,
                            reverseButtons: true
                        });
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        $('#faqs').DataTable({
            responsive:true,
            destroy:true,
            dom:'Bfrtip',
            rowId:'id',
            "processing": true,
            "serverSide": true,
            "ajax": "{{ route('backoffice.faq.index') }}",
            "columns": [
                {"data": 'id', "name": 'id', "className": 'dt-center text-green cursorManito'},
                {"data": 'question', "name": 'question'},
                {"data": 'active', "name": 'active', "className": 'dt-center', render: function (active) {
                    if(active == 'Si') {
                        return '<span class="badge green lighten-5 green-text text-accent-4">'+active+'</span>';
                    } else {
                        return '<span class="badge pink lighten-5 pink-text text-accent-2">'+active+'</span>';
                    }
                }},
                {"data": 'useful_yes', "name": 'useful_yes', "className": 'dt-center'},
                {"data": 'useful_no', "name": 'useful_no', "className": 'dt-center'},
                {"data": 'btn', "name": 'btn', "orderable": false, "className": 'dt-center'}
            ],
            buttons:[
                {
                    text:'<i class="material-icons" style="font-size:10px;">add</i>',
                    className:'dt-button',
                    key:{ key:'i', altKey:true },
                    action:function (e,dt,node,config) {
                        window.location = "{{ route('backoffice.faq.create') }}";
                    }
                },
                {
                    extend:'pdfHtml5',
                    className:'dt-button',
                    text:'Pd<u>f</u>',
                    key:{ key:'f', altKey:true }
                },
                {
                    extend:'csvHtml5',
                    className:'dt-button',
                    text:'Cs<u>v</u>',
                    key:{ key:'v', altKey:true }
                },
                {
                    extend:'print',
                    className:'dt-button',
                    text:'Im<u>p</u>rimir',
                    exportOptions:{ columns:':visible' },
                    autoPrint:true,
                    key:{ key:'p', altKey:true },
                    customize:function (win) {
                        $(win.document.body).css('font-size','10pt').prepend('<img src="https://consultamisinmuebles.com/assets/frontoffice/img/logo.png" style="position:absolute; top:0; left:0;" /><br />');
                        $(win.document.body).find('table').addClass('compact').css('font-size','inherit');
                    }
                },
                {
                    extend:'copyHtml5',
                    text:'C<u>o</u>piar',
                    className:'dt-button copyButton',
                    key:{ key:'o', altKey:true }
                },
                {
                    extend:'excelHtml5',
                    className:'dt-button',
                    text:'<u>E</u>xcel',
                    key:{ key:'e', altKey:true }
                },
                'colvis',
                'pageLength',
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json"
            }
        });
    });
    </script>
@endsection
