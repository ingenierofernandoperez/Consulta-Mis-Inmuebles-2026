@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Inmuebles')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/backoffice/css/custom/custom.css') }}">
    <style>
        .swal2-icon, .no-border, .swal2-icon-show, .swal2-icon-content {
            text-decoration: none !important;
            border: 0 !important;
        }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.property.index') }}" style="color:black;">Inmuebles</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.property.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="!#">Restaurar</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="properties" cellpadding="0" cellspacing="0" class="display black-text" role="grid" aria-describedby="properties_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Foto</th>
                                <th class="centraTh">Código</th>
                                <th class="centraTh">Estado</th>
                                <th class="centraTh">Categoría</th>
                                <th class="centraTh">Departamento</th>
                                <th class="centraTh">Ciudad</th>
                                <th class="centraTh">Condición</th>
                                <th class="centraTh">Zona</th>
                                <th class="centraTh">Estrato</th>
                                <th class="centraTh">Exclusivo</th>
                                <th class="centraTh">Destacado</th>
                                <th class="centraTh">Agente</th>
                                <th class="centraTh">Activo</th>
                                <th class="centraTh">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('foot')
    <script src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('libs/DataTables/alt-string.js') }}"></script>
    <script src="{{ asset('vendors/data-tables/extensions/responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script>
    $('body').on('click', '.botonEliminar', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var slug = $(this).data('slug');
        var title = "<br><b class='green-text'><u><i>"+$(this).data('title')+"</i></u></b><br><br>";
        var property = $(this).data('property');
        var code = "<b class='black-text'><u>"+$(this).data('code')+"</u></b><br><br>";
        var agent = "<br><b class='green-text'><u>"+$(this).data('agent')+"</u></b>";
        var main_photo = $(this).data('main_photo');
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            html:'<img src="https://consultamisinmuebles.com/properties/photos/'+$(this).data('code')+'/main/'+main_photo+'" style="width:50%; height:200;" /><br>¿Está seguro de eliminar este inmueble con código: '+code+' publicado como: '+title+' del agente inmobiliario: '+agent+'?',
            iconHtml: '<img src="https://consultamisinmuebles.com/assets/logoalerta.png" width="380" height="99" /><hr />',
            customClass: {
                icon: 'no-border'
            },
            showCancelButton:true,
            confirmButtonColor:'green',
            cancelButtonColor:'red',
            confirmButtonText:'Si, eliminar',
            cancelButtonText:'Cancelar',
            width:400,
            allowOutsideClick:false,
            reverseButtons:true
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    url:'property/'+slug+'/destroy',
                    method:'DELETE',
                    dataType:'json',
                    success:function(resp) {
                        if (resp.success) {
                            Swal.fire({
                                text:resp.message,
                                icon:'success',
                                confirmButtonColor:'green',
                                confirmButtonText:'Aceptar',
                                width:400,
                                allowOutsideClick:false,
                                reverseButtons:true
                            }).then(function(result) {
                                if (result.value) {
                                    $("#fila"+slug).remove();
                                    window.location.reload();
                                }
                            });
                        } else {
                            toastr.error(resp.message);
                        }
                    },
                    error:function(response, status, xhr) {
                        Swal.fire({
                            text:response.responseJSON.message,
                            icon:'warning',
                            confirmButtonText:'Aceptar',
                        }).then(() => {
                            $("#fila"+slug).remove();
                            //window.location.reload();
                        });
                    }
                });
            }
        });
    });
    $('body').on('click', '.botonRestaurar', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var slug = $(this).data('slug');
        var title = "<br><b class='green-text'><u><i>"+$(this).data('title')+"</i></u></b><br><br>";
        var property = $(this).data('property');
        var code = "<b class='black-text'><u>"+$(this).data('code')+"</u></b><br><br>";
        var agent = "<br><b class='green-text'><u>"+$(this).data('agent')+"</u></b>";
        var main_photo = $(this).data('main_photo');
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });
        Swal.fire({
            html:'<img src="https://consultamisinmuebles.com/properties/photos/'+$(this).data('code')+'/main/'+main_photo+'" style="width:50%; height:200;" /><br>¿Está seguro de restaurar este inmueble con código: '+code+' publicado como: '+title+' del agente inmobiliario: '+agent+'?',
            iconHtml: '<img src="https://consultamisinmuebles.com/assets/logoalerta.png" width="380" height="99" /><hr>',
            customClass: {
                icon: 'no-border'
            },
            showCancelButton:true,
            confirmButtonColor:'green',
            cancelButtonColor:'red',
            confirmButtonText:'Si, restaurar',
            cancelButtonText:'Cancelar',
            width:400,
            allowOutsideClick:false,
            reverseButtons:true,
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    url:'property/'+slug+'/restore',
                    method:'GET',
                    dataType:'json',
                    success:function(resp) {
                        if (resp.success) {
                            Swal.fire({
                                text:resp.message,
                                icon:'success',
                                confirmButtonColor:'green',
                                confirmButtonText:'Aceptar',
                                width:400,
                                allowOutsideClick: false,
                                reverseButtons: true
                            }).then(function(result) {
                                if (result.value) {
                                    $("#fila"+slug).remove();
                                    window.location.reload();
                                }
                            });
                        } else {
                            toastr.error(resp.message);
                        }
                    },
                    error: function(response, status, xhr) {
                        Swal.fire({
                            text: response.responseJSON.message,
                            icon: 'warning',
                            confirmButtonText: 'Aceptar',
                        }).then(() => {
                            $("#fila"+slug).remove();
                            //window.location.reload();
                        });
                    }
                });
            }
        });
    });
    $(function () {
        var table = $('#properties').DataTable({
            responsive:true,
            destroy:true,
            restore:true,
            dom:'Bfrtip',
            rowId:'id',
            processing:true,
            serverSide:true,
            stateSave:false,
            altEditor:true,
            ordering:true,
            paging:true,
            fixedColumns:true,
            searching:true,
            info:true,
            type:'POST',
            renderer:'bootstrap',
            autoWidth:true,
            lengthMenu:[
                [10,25,50,-1],
                ['10','25','50','Todos'],
            ],
            pageLength:10,
            select:true,
            pagingType:'full_numbers',
            ajax:"{{ route('backoffice.property.index') }}",
            columns:[
                {data:'id', name:'id'},
                {data:'main_photo', name:'main_photo', className:'thumbnail zoom',
                    render:function (main_photo,type,row,meta) {
                        var default_img = '/properties/images/main_photo/image_default.png';
                        var base_url = '/properties/photos';
                        if(main_photo != null && main_photo !== '')
                        {
                            var imgcode = row.code;
                            return '<img class="thumbnail zoom z-depth-2" src="'+base_url+'/'+imgcode+'/main/'+main_photo+'" onerror="this.onerror=null;this.src=\''+default_img+'\';" title="" alt="" width="55px;" height="35px" />';
                        }
                        else
                        {
                            return '<img class="thumbnail zoom z-depth-2" src="'+default_img+'" width="55px" height="35px" />';
                        }
                    }
                },
                {data:'code', name:'code'},
                {data:'statusName', name:'statusName'},
                {data:'categoryName', name:'categoryName'},
                {data:'stateName', name:'stateName'},
                {data:'cityName', name:'cityName'},
                {data:'conditionName', name:'conditionName'},
                {data:'zoneName', name:'zone'},
                {data:'stratum', name:'stratum'},
                {data:'exclusive', name:'exclusive'},
                {data:'featured', name:'featured'},
                {data:'agent', name:'agent'},
                {data: 'active', name: 'active',
                    render: function (active) {
                        var active = active;
                        if(active == 'Si')
                        {
                            return '<span class="badge green lighten-5 green-text text-accent-4">'+active+'</span>';
                        }
                        else
                        {
                            return '<span class="badge pink lighten-5 pink-text text-accent-2">'+active+'</span>';
                        }
                    }
                },
                {data:'action', name:'action', orderable:false, searchable:false},
            ],
            targets:[0,1,2,3,4,5,6,7,8,9,10,11,12,13,14],
            buttons:[
                {
                    text:'<i class="material-icons" style="font-size:10px;">add</i>',
                    className:'dt-button',
                    key:{
                        key:'i',
                        altKey:true
                    },
                    action:function (e,dt,node,config)
                    {
                        window.location = "{{ route('backoffice.property.create') }}";
                    }
                },
                {
                    extend:'pdfHtml5',
                    className:'dt-button',
                    text:'Pd<u>f</u>',
                    key:{
                        key:'f',
                        altKey:true
                    }
                },
                {
                    extend:'csvHtml5',
                    className:'dt-button',
                    text:'Cs<u>v</u>',
                    key:{
                        key:'v',
                        altKey:true
                    }
                },
                {
                    text:'E<u>x</u>portar',
                    className:'dt-button',
                    key:{
                        key:'x',
                        altKey:true
                    },
                    action:function (e,dt,node,config)
                    {
                        window.location = "{{ route('backoffice.property.export') }}";
                    }
                },
                {
                    text:'Impo<u>r</u>tar',
                    className:'dt-button',
                    key:{
                        key:'r',
                        altKey:true
                    },
                    action:function (e,dt,node,config)
                    {
                        window.location = "{{ route('backoffice.property.import') }}";
                    }
                },
                {
                    extend:'print',
                    className:'dt-button',
                    text:'Im<u>p</u>rimir',
                    exportOptions:{
                        columns:':visible'
                    },
                    autoPrint:true,
                    key:{
                        key:'p',
                        altKey:true
                    },
                    customize:function (win) {
                    $(win.document.body)
                        .css('font-size','10pt')
                        .prepend(
                            '<img src="https://consultamisinmuebles.com/assets/frontoffice/img/logo.png" style="position:absolute; top:0; left:0;" /><br />'
                        );

                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size','inherit');
                    }
                },
                {
                    extend:'copyHtml5',
                    text:'C<u>o</u>piar',
                    className:'dt-button copyButton',
                    key:{
                        key:'o',
                        altKey:true
                    }
                },
                {
                    extend:'excelHtml5',
                    className:'dt-button',
                    text:'<u>E</u>xcel',
                    key:{
                        key:'e',
                        altKey:true
                    }
                },
                'colvis',
                'pageLength',
        ],
        language:{
            url:"{{ asset('assets/backoffice/js/scripts/es_es.json') }}",
            decimal:',',
            thousands:'.'
        },
        order:[
            [0,'desc']
        ],
        columnDefs:[
            { // ID
                targets:0,
                className:'dt-center text-green cursorManito',
                autoWidth:false,
                width:'1%',
                visible:true,
                searchable:true
            },
            { // PHOTO
                targets:1,
                className:'dt-center',
                autoWidth:false,
                width:'2%',
                visible:true,
                searchable:true
            },
            { // CODE
                type:'alt-string',
                targets:2,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // STATUS
                targets:3,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // CATEGORY
                targets:4,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // STATE
                targets:5,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // CITY
                targets:6,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // STRATUM
                targets:7,
                className:'dt-center',
                autoWidth:true,
                visible:false,
                searchable:true
            },
            { // EXCLUSIVE
                targets:8,
                className:'dt-center',
                autoWidth:false,
                width:'1%',
                visible:true,
                searchable:true
            },
            { // FEATURED
                targets:9,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // AGENT
                targets:10,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            {
                targets:11,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // CITY
                targets:12,
                className:'dt-center',
                autoWidth:true,
                visible:true,
                searchable:true
            },
            { // ACTIVE
                targets:13,
                className:'dt-center',
                autoWidth:false,
                width:'1%',
                visible:true,
                searchable:true
            },
            { // ACTION
                targets:14,
                className:'dt-center',
                autoWidth:false,
                width:'3%',
                visible:true,
                searchable:false
            }
        ]
        }).ajax.reload(null, true);
    });
    </script>
@endsection
