@extends('theme.backoffice.layouts.admin')

@section('title', 'Módulo: Suscripciones')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/DataTables/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/data-tables/extensions/responsive/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backoffice/css/custom/custom.css') }}">
    <style>
        .select-checkbox { cursor: pointer; }
        .modal { width: 40% !important; max-height: 80% !important; }
    </style>
@endsection

@section('breadcrumbs-inline')
    <li class="breadcrumb-item"><a href="{{ route('backoffice.administracion.show') }}" style="color:black;">Administración</a></li>
    <li class="breadcrumb-item"><a href="{{ route('backoffice.subscription.index') }}" style="color:black;">Suscripciones</a></li>
    <li class="breadcrumb-item active">Listar</li>
@endsection

@section('dropdowns')
    <li tabindex="0"><a class="grey-text text-darken-2" href="{{ route('backoffice.subscription.create') }}">Crear Suscripción</a></li>
@endsection

@section('content')
<section class="users-list-wrapper section">

    <div class="row">
        <div class="col s12 m12 l12 right-align">
            <a href="#massEmailModal" class="btn modal-trigger waves-effect waves-light green" style="margin-bottom: 15px;">
                <i class="material-icons left">email</i> Redactar Mensaje
            </a>
        </div>
    </div>

    <div class="users-list-table">
        <div class="card">
            <div class="card-content">
                <div class="responsive-table">
                    <table id="subscriptions-table" class="display black-text" role="grid" style="width:100%">
                        <thead>
                            <tr class="green-text">
                                <th class="centraTh" style="width: 50px;">
                                    <label>
                                        <input type="checkbox" id="selectAll" />
                                        <span></span>
                                    </label>
                                </th>
                                <th class="centraTh">Id</th>
                                <th class="centraTh">Nombre</th>
                                <th class="centraTh">Email</th>
                                <th class="centraTh">Fecha de Registro</th>
                                <th class="centraTh">Activo</th>
                                <th class="centraTh">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subscriptions as $subscription)
                            <tr>
                                <td class="dt-center">
                                    <label>
                                        <input type="checkbox" class="sub-checkbox" value="{{ $subscription->id }}" />
                                        <span></span>
                                    </label>
                                </td>
                                <td class="dt-center">{{ $subscription->id }}</td>
                                <td>{{ $subscription->name }}</td>
                                <td>{{ $subscription->email }}</td>
                                <td class="dt-center">{{ $subscription->created_at->format('d/m/Y H:i') }}</td>
                                <td class="dt-center">
                                    @if($subscription->active == 'Si')
                                        <span class="badge green lighten-5 green-text text-accent-4 toggle-active-btn" data-id="{{ $subscription->id }}" style="cursor:pointer;" title="Clic para inactivar">Sí</span>
                                    @else
                                        <span class="badge pink lighten-5 pink-text text-accent-2 toggle-active-btn" data-id="{{ $subscription->id }}" style="cursor:pointer;" title="Clic para activar">No</span>
                                    @endif
                                </td>
                                <td class="dt-center">
                                    <a href="{{ route('backoffice.subscription.show', $subscription->id) }}" class="btn-floating mb-1 waves-effect waves-light grey">
                                        <i class="material-icons">visibility</i>
                                    </a>
                                    <a href="{{ route('backoffice.subscription.edit', $subscription->id) }}" class="btn-floating mb-1 waves-effect waves-light orange">
                                        <i class="material-icons">edit</i>
                                    </a>

                                    @if($subscription->trashed())
                                        <a href="{{ route('backoffice.subscription.restore', $subscription->id) }}" class="btn-floating mb-1 waves-effect waves-light blue" title="Restaurar" onclick="return confirm('¿Seguro de restaurar esta suscripción?');">
                                            <i class="material-icons">restore</i>
                                        </a>
                                    @else
                                        <form action="{{ route('backoffice.subscription.destroy', $subscription) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de eliminar esta suscripción?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-floating mb-1 waves-effect waves-light red">
                                                <i class="material-icons">delete</i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Envío Masivo -->
<div id="massEmailModal" class="modal">
    <div class="modal-content">
        <h4>Enviar Correo Masivo</h4>
        <p>Selecciona el tipo de contenido que deseas enviar a los suscriptores elegidos.</p>

        <form id="massEmailForm">
            @csrf

            <div class="row">
                <div class="input-field col s12">
                    <label>
                        <input type="checkbox" id="send_to_all" name="send_to_all" value="yes" />
                        <span>Enviar a TODOS los suscriptores (Ignorar selección)</span>
                    </label>
                </div>
            </div>

            <div class="row" style="margin-top: 30px;">
                <div class="input-field col s12">
                    <select name="type" id="emailType" required>
                        <option value="" disabled selected>Elige un tipo de contenido</option>
                        <option value="glossary">Término del Glosario (¿Sabías qué?)</option>
                        <option value="faq">Pregunta Frecuente (FAQ)</option>
                        <option value="property">Inmueble (Incluye Ficha PDF)</option>
                        <option value="post">Noticia</option>
                        <option value="service">Servicio</option>
                        <option value="custom">Mensaje Personalizado</option>
                    </select>
                    <label>Tipo de Contenido</label>
                </div>
            </div>

            <div class="row" id="glossaryRow" style="display:none;">
                <div class="input-field col s12">
                    <select name="glossary_id">
                        <option value="" disabled selected>Selecciona el término del glosario</option>
                        @foreach($glossaries as $glossary)
                            <option value="{{ $glossary->id }}">{{ $glossary->name }}</option>
                        @endforeach
                    </select>
                    <label>Glosario</label>
                </div>
            </div>

            <div class="row" id="faqRow" style="display:none;">
                <div class="input-field col s12">
                    <select name="faq_id">
                        <option value="" disabled selected>Selecciona una FAQ</option>
                        @foreach($faqs as $faq)
                            <option value="{{ $faq->id }}">{{ $faq->question }}</option>
                        @endforeach
                    </select>
                    <label>Pregunta Frecuente</label>
                </div>
            </div>

            <div class="row" id="propertyRow" style="display:none;">
                <div class="input-field col s12">
                    <select name="property_id">
                        <option value="" disabled selected>Selecciona un inmueble</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}">[{{ $property->code }}] {{ $property->category->name ?? 'Sin categoría' }} - {{ $property->status->name ?? 'Sin estado' }} - {{ $property->title }}</option>
                        @endforeach
                    </select>
                    <label>Inmueble</label>
                </div>
            </div>

            <div class="row" id="postRow" style="display:none;">
                <div class="input-field col s12">
                    <select name="post_id">
                        <option value="" disabled selected>Selecciona una noticia</option>
                        @foreach($posts as $post)
                            <option value="{{ $post->id }}">{{ $post->name }}</option>
                        @endforeach
                    </select>
                    <label>Noticia</label>
                </div>
            </div>

            <div class="row" id="serviceRow" style="display:none;">
                <div class="input-field col s12">
                    <select name="service_id">
                        <option value="" disabled selected>Selecciona un servicio</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                    <label>Servicio</label>
                </div>
            </div>

            <div class="row" id="customRow" style="display:none;">
                <div class="input-field col s12">
                    <input type="text" id="custom_title" name="custom_title" placeholder="Ej: ¡Gran Promoción de Verano!">
                    <label for="custom_title">Título del Mensaje</label><br />
                </div>
                <div class="input-field col s12" style="margin-top: 20px;">
                    <textarea id="custom_message" name="custom_message" class="ckeditor" rows="4"></textarea>
                    <label for="custom_message" class="active">Mensaje Personalizado</label><br />
                </div>
                <div class="file-field input-field col s12" style="margin-top: 20px;">
                    <div class="btn green">
                        <span>Adjuntar Archivo</span>
                        <input type="file" id="custom_attachment" name="custom_attachment" accept=".pdf,image/*,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.dng,.DNG">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path validate" type="text" placeholder="Opcional: PDF, Word, Excel, Imagen...">
                    </div>
                </div>
            </div>

        </form>
        <div id="massEmailFeedback" style="margin-top:15px; font-weight:bold; text-align:center;"></div>
    </div>
    <div class="modal-footer">
        <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
        <button type="button" id="btnSendMassEmail" class="waves-effect waves-green btn green">Enviar Ahora</button>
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
    <script type="text/javascript" charset="utf8">
    $(document).ready(function() {
        // Inicializar DataTable
        var table = $('#subscriptions-table').DataTable({
            responsive:true,
            destroy:true,
            dom:'Bfrtip',
            buttons:[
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

        // Inicializar Modales y Selects
        $('.modal').modal();
        $('select').formSelect();

        // Colorear de negro solo el código del inmueble en el select
        $('#propertyRow ul.select-dropdown li span').each(function() {
            var text = $(this).html();
            if (text.includes('[')) {
                $(this).html(text.replace(/\[(.*?)\]/, '<span style="color: black;">[$1]</span>'));
            }
        });

        // Lógica del Select All
        $('#selectAll').on('click', function() {
            var isChecked = $(this).prop('checked');
            $('.sub-checkbox').prop('checked', isChecked);
        });

        $('.sub-checkbox').on('click', function() {
            if ($('.sub-checkbox:checked').length == $('.sub-checkbox').length) {
                $('#selectAll').prop('checked', true);
            } else {
                $('#selectAll').prop('checked', false);
            }
        });

        // Lógica de mostrar inputs según Tipo
        $('#emailType').on('change', function() {
            var val = $(this).val();
            $('#glossaryRow').hide();
            $('#faqRow').hide();
            $('#propertyRow').hide();
            $('#postRow').hide();
            $('#serviceRow').hide();
            $('#customRow').hide();

            if(val === 'glossary') $('#glossaryRow').show();
            if(val === 'faq') $('#faqRow').show();
            if(val === 'property') $('#propertyRow').show();
            if(val === 'post') $('#postRow').show();
            if(val === 'service') $('#serviceRow').show();
            if(val === 'custom') $('#customRow').show();
        });

        // Toggle AJAX Activo/Inactivo
        $('#subscriptions-table tbody').on('click', '.toggle-active-btn', function() {
            var badge = $(this);
            var id = badge.data('id');
            var baseUrl = "{{ route('backoffice.subscription.toggle_active', 'ID_PLACEHOLDER') }}";
            var url = baseUrl.replace('ID_PLACEHOLDER', id);

            // Guardar estado original por si falla
            var originalHtml = badge.html();
            badge.html('...');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    if(res.success) {
                        if(res.active === 'Si') {
                            badge.removeClass('pink pink-text text-accent-2')
                                 .addClass('green green-text text-accent-4')
                                 .attr('title', 'Clic para inactivar')
                                 .html('Sí');
                        } else {
                            badge.removeClass('green green-text text-accent-4')
                                 .addClass('pink pink-text text-accent-2')
                                 .attr('title', 'Clic para activar')
                                 .html('No');
                        }
                    } else {
                        badge.html(originalHtml);
                        M.toast({html: 'No se pudo actualizar el estado', classes: 'red rounded'});
                    }
                },
                error: function(err) {
                    badge.html(originalHtml);
                    M.toast({html: 'Error de conexión', classes: 'red rounded'});
                }
            });
        });

        // Envío AJAX
        $('#btnSendMassEmail').on('click', function() {
            var btn = $(this);
            var feedback = $('#massEmailFeedback');
            var form = $('#massEmailForm');
            var type = $('#emailType').val();

            if(!type) {
                feedback.html('<span class="red-text">Selecciona el tipo de contenido.</span>');
                return;
            }

            var ids = [];
            $('.sub-checkbox:checked').each(function() {
                ids.push($(this).val());
            });

            var sendToAll = $('#send_to_all').is(':checked');

            if(!sendToAll && ids.length === 0) {
                feedback.html('<span class="red-text">Selecciona al menos un destinatario o marca "Enviar a todos".</span>');
                return;
            }

            // Preparar datos
            var formData = new FormData(form[0]);
            ids.forEach(function(id) {
                formData.append("ids[]", id);
            });

            if (type === 'custom' && typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['custom_message']) {
                formData.set('custom_message', CKEDITOR.instances['custom_message'].getData());
            }

            // Loading state
            btn.prop('disabled', true).text('Enviando...');
            feedback.html('<span class="blue-text">Procesando y enviando, por favor espera...</span>');

            $.ajax({
                url: "{{ route('backoffice.subscription.mass_email') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if(res.success) {
                        feedback.html('<span class="green-text">' + res.message + '</span>');
                        setTimeout(function(){
                            var instance = M.Modal.getInstance(document.getElementById('massEmailModal'));
                            instance.close();
                            // Reset form and feedback
                            form[0].reset();
                            $('select').formSelect();
                            $('#emailType').trigger('change');
                            feedback.html('');
                            btn.prop('disabled', false).text('Enviar Ahora');
                            $('.sub-checkbox').prop('checked', false);
                            $('#selectAll').prop('checked', false);
                        }, 2500);
                    } else {
                        feedback.html('<span class="red-text">' + res.message + '</span>');
                        btn.prop('disabled', false).text('Enviar Ahora');
                    }
                },
                error: function(err) {
                    console.log(err);
                    feedback.html('<span class="red-text">Ocurrió un error en el servidor. Intenta de nuevo.</span>');
                    btn.prop('disabled', false).text('Enviar Ahora');
                }
            });
        });
    });
    </script>
@endsection
