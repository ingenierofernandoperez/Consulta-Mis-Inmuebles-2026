@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Noticias')

@section('head')
    @include('theme.backoffice.layouts.includes.module-modern-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <style>
        .dt-head-center {
            text-align: center;
        }
        thead, th {
            text-align: center;
        }

    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.post.index') }}" style="color:black;">Noticias</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="1"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.create') }}">Ingresar</a></li>
    <li tabindex="2"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.print') }}">Imprimir</a></li>
    <li tabindex="3"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.import') }}">Importar</a></li>
    <li tabindex="4"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.export') }}">Exportar</a></li>
    <li tabindex="5"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.generate') }}">Pdf</a></li>
    <li class="divider" tabindex="-1"></li>
    <li tabindex="6"><a class="grey-text text-darken-2" href="{{ route('backoffice.post.restore') }}">Restaurar</a></li>
@endsection

@section('content')
<div class="cmi-bo-wrap">
    @include('theme.backoffice.layouts.includes.module-hero', [
        'icon' => 'description',
        'title' => 'Gestión de Noticias y Blog Inmobiliario',
        'subtitle' => 'Administra publicaciones, categorías, extractos, fuentes y estado editorial del portal.',
        'actions' => [
            ['label' => 'Nueva Noticia', 'url' => route('backoffice.post.create'), 'icon' => 'add_circle_outline', 'primary' => true],
            ['label' => 'Ver en Sitio Web', 'url' => route('frontoffice.noticias.index'), 'icon' => 'public', 'blank' => true],
            ['label' => 'Restaurar', 'url' => route('backoffice.post.restore'), 'icon' => 'restore'],
        ],
    ])
<section class="users-list-wrapper section">
    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="post" class="display black-text" role="grid" aria-describedby="post_info" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th>Id</th>
                                <th>Imagen</th>
                                <th>Título</th>
                                <th>Subtítulo</th>
                                <th>Categoría</th>
                                <th>Creado</th>
                                <th>Author</th>
                                <th>Activo</th>
                                <th>Acción</th>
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

</div>
@endsection

@section('foot')
    <script type="text/javascript" src="{{ asset('libs/DataTables/datatables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/jszip.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/pdfmake.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/vfs_fonts.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.print.min.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="{{ asset('assets/backoffice/js/scripts/buttons.html5.min.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            var table = $('#post').DataTable({
                "dom": 'Bfrtip',
                "processing": true,
                "serverSide": true,
                "ajax": "{{ route('backoffice.post.index') }}",
                "columns": [
                    {data: 'id', name: 'id'},
                    {data:'image', name:'image', className:'thumbnail zoom',
                        render:function (image,id,row,meta) {
                            var id = image.substr(0,image.length-4);
                            var imgsrc = image;
                            if(imgsrc != null)
                            {
                                return '<img class="thumbnail zoom z-depth-2" src="posts/images/'+id+'/main/'+imgsrc+'" title="" alt="" width="55px;" height="35px" />';
                            }
                            else
                            {
                                return '<img class="thumbnail zoom z-depth-2" src="posts/images/image_default.png" width="55px" height="35px" />';
                            }
                        }
                    },
                    {data: 'title', name: 'title'},
                    {data: 'subtitle', name: 'subtitle'},
                    {data: 'category', name: 'category'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'author', name: 'author'},
                    {data: 'active', name: 'active'},
                    {data: 'action', name: 'action', orderable: true, searchable: true},
                ],
                "responsive": true,
                "stateSave": false,
                "altEditor": true,
                "ordering": true,
                "paging": true,
                "targets": [0,1,2,3,4,5,6,7,8],
                "searching": true,
                "info": true,
                "autoWidth": false,
                "pageLength": 10,
                "select": false,
                "details": true,
                "buttons": [
                    {
                        "text": 'Crear',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.post.create') }}";
                        }
                    },
                    {
                        "text": 'Pdf',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.post.generate') }}";
                        }
                    },
                    {
                        "text": 'Exportar',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.post.export') }}";
                        }
                    },
                    {
                        "text": 'Importar',
                        action: function ( e, dt, node, config )
                        {
                            window.location = "{{ route('backoffice.post.import') }}";
                        }
                    },
                    'colvis',
                ],
                "language": {
                    "url": "{{ asset('assets/backoffice/js/scripts/es_es.json') }}"
                },
                "order": [
                    [0, 'desc']
                ],
                "columnDefs": [
                    {
                        "targets": 0,
                        "className": "dt-center",
                        autoWidth: true,
                        "width": "1%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": 1,
                        "className": "dt-center",
                        autoWidth: true,
                        "width": "3%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": 2,
                        "className": "dt-left",
                        autoWidth: true,
                        "width": "30%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": 3,
                        "className": "dt-left",
                        autoWidth: true,
                        "width": "15%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": 4,
                        "className": "dt-center",
                        autoWidth: true,
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": 5,
                        "className": "dt-center",
                        autoWidth: true,
                        "visible": false,
                        "searchable": false
                    },
                    {
                        "targets": 6,
                        "className": "dt-center",
                        autoWidth: true,
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": 7,
                        "className": "dt-center",
                        autoWidth: true,
                        "width": "1%",
                        "visible": true,
                        "searchable": true
                    },
                    {
                        "targets": 8,
                        "className": "dt-center",
                        autoWidth: true,
                        "width": "3%",
                        "visible": true,
                        "searchable": false
                    }
                ]
            }).ajax.reload(null, true);
        });
    </script>
@endsection
