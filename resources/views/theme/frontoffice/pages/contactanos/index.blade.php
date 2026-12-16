@extends('theme.frontoffice.layouts.template')

@section('title', 'Contactanos')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/frontoffice/css/custom/custom.css') }}">
    <style>
        #captcha-slider {
            touch-action: none;
        }

        #captcha-slider canvas {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            max-width: none !important;
            vertical-align: top !important;
            box-shadow: none !important;
        }

        #captcha-slider canvas.block {
            position: absolute !important;
            left: 0;
            top: 0 !important;
            background: transparent !important;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-9 col-sm-9">
                <section id="agent-detail">
                    <header>
                        <h1 class="green-text">Contactanos</h1>
                    </header>
                    <section id="contact-information">
                        <div class="row">
                            <div class="col-md-4 col-sm-5">
                                <section id="address">
                                    <header>
                                        <h3 class="black-text">Dirección</h3>
                                    </header>
                                    <address>
                                        <strong>{{ $cmi->name }}</strong><br>
                                        <strong>Nit: </strong>{{ $cmi->nit }}<br>
                                        {{ $cmi->zipcode . ' ' . $cmi->city->city_name . ', ' . $cmi->state->state_name . ' / ' . $cmi->country->country_name }}<br>
                                        {{ $cmi->address }}
                                    </address>
                                    <strong>Celular: </strong><a href="tel:57{{ $cmi->movil }}" target="_blank"
                                        rel="follow">+57 {{ $cmi->movil }}</a><br>
                                    <strong>Email: </strong><a href="mailto:{{ $cmi->email }}"
                                        rel="follow">{{ $cmi->email }}</a><br>
                                    <strong>WhatsApp: </strong><a
                                        href="https://wa.me/57{{ $cmi->movil }}?text=Hola%20{{ $cmi->name }}"
                                        rel="follow">+57 {{ $cmi->movil }}</a><br />
                                    <strong>Telegram: </strong><a
                                        href="https://t.me/57{{ $cmi->movil }}?text=Hola%20{{ $cmi->name }}"
                                        rel="follow">+57 {{ $cmi->movil }}</a><br />
                                    <strong>Facebook: </strong><a href="https://facebook.com/consultamisinmuebles"
                                        rel="follow">@consultamisinmuebles</a><br />
                                    <strong>Instagram: </strong><a href="https://instagram.com/consultamisinmuebles"
                                        rel="follow">@consultamisinmuebles</a><br />
                                    <strong>YouTube: </strong><a href="https://youtube.com/@consultamisinmuebles"
                                        rel="follow">@consultamisinmuebles</a><br />
                                    <strong>TikTok: </strong><a href="https://tiktok.com/consultamisinmuebles"
                                        rel="follow">@consultamisinmuebles</a>
                                </section><br />
                                <section id="social">
                                    <header>
                                        <h3 class="black-text">Perfiles sociales</h3>
                                    </header>
                                    <div class="agent-social">
                                        <a href="https://facebook.com/consultamisinmuebles" target="_blank" rel="follow"
                                            class="fa fa-facebook btn btn-grey-dark"></a>
                                        <a href="https://instagram.com/consultamisinmuebles" target="_blank" rel="follow"
                                            class="fa fa-instagram btn btn-grey-dark"></a>
                                        <a href="https://youtube.com/@consultamisinmuebles"
                                            class="fa fa-youtube btn btn-grey-dark" target="_blank" rel="follow"></a>
                                        <a href="https://www.linkedin.com/in/consulta-mis-inmuebles-s-a-s-64a896201"
                                            class="fa fa-linkedin btn btn-grey-dark" target="_blank" rel="follow"></a>
                                        <a href="https://twitter.com/InmueblesCMI" class="fa fa-twitter btn btn-grey-dark"
                                            target="_blank" rel="follow"></a>
                                        <a href="https://co.pinterest.com/consultamisinmuebles"
                                            class="fa fa-pinterest btn btn-grey-dark" target="_blank" rel="follow"></a>
                                    </div>
                                </section>
                            </div>
                            <div class="col-md-8 col-sm-7">
                                <header>
                                    <h3 class="black-text">Nosotros estamos aquí</h3>
                                </header>
                                {!! $cmi->map_code !!}
                            </div>
                        </div>
                    </section>
                    <hr class="thick">
                    <section id="form">
                        <header>
                            <h3 class="green-text">Envíanos un mensaje</h3>
                        </header>
                        <form id="form-contact" action="{{ route('frontoffice.contactanos.store_contact', $contact) }}"
                            method="POST" enctype="multipart/form-data" class="clearfix">
                            @csrf
                            @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'contact', 'withSlider' => true, 'sliderTokenId' => 'cmi_slider_token'])
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Nombre completo<em style="color: red;">*</em></label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name') }}" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Número celular<em style="color: red;">*</em></label>
                                        <input type="number" class="form-control" id="phone" name="phone"
                                            value="{{ old('phone') }}" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Correo electrónico<em style="color: red;">*</em></label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ old('email') }}" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="service_id">Seleccionar servicio<em style="color: red;">*</em></label>
                                        <select id="service_id" name="service_id" class="form-control">
                                            <option value="" disabled="" selected="">Seleccionar asunto
                                            </option>
                                            @foreach ($services as $service)
                                                <option value="{{ $service->id }}">
                                                    {{ $service->id . ' - ' . $service->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 center"><strong>
                                        <hr />Agendar visita a la inmobiliaria <em style="color: green;">(Opcional)</em>
                                        <hr />
                                    </strong></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date">Fecha</label>
                                        <input type="date" class="form-control datepicker" id="date"
                                            name="date" min="{{ date('Y-m-d') }}" value="{{ old('date') }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="time">Hora</label>
                                        <input type="time" class="form-control timepicker" id="time"
                                            name="time" value="{{ old('time') }}" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="message">Tu mensaje lo más importante<em
                                                style="color: red;">*</em></label>
                                        <textarea class="form-control" id="message" rows="8" name="message" required>{{ old('message') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-check">
                                        <label class="form-check-label" for="accepted"><input type="checkbox"
                                                class="form-check-input" id="accepted" name="accepted" required><em
                                                style="color: red;">*</em> <a
                                                href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}"
                                                target="_blank" class="justify"
                                                style="font-weight: bold !important;">Acepto políticas protección de datos
                                                personales (Documento en formato PDF)</a></label>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message">Adjuntar archivo(s)<em style="color: green;">(Opcional)</em></label>
                                    <input type="file" id="attachments" name="attachments[]" value="{{ old('attachments') }}" multiple target="_blank" />
                                </div>
                            </div>
                        </div> --}}
                            <div class="form-group clearfix">
                                <input type="hidden" id="type_form_id" name="type_form_id" value="1" />
                                <input type="hidden" id="agency_id" name="agency_id" value="{{ $cmi->id }}" />
                                <input type="hidden" id="ceo_id" name="ceo_id" value="1" />
                                <input type="hidden" id="address_ip" name="address_ip" value="{{ Request::ip() }}" />
                                <input type="hidden" id="subject" name="subject" value="Formulario De Contáctenos" />

                                <link
                                    href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v={{ time() }}"
                                    rel="stylesheet" />
                                <div class="slidercaptcha card" id="captcha-container"
                                    style="max-width:320px; margin: 20px 0;">
                                    <div class="card-header"
                                        style="background-color: #f3f3f3; padding: 10px; font-weight: bold; border-radius: 10px 10px 0 0; text-align: center;">
                                        <span>Desliza el rompecabezas</span>
                                    </div>
                                    <div class="card-body"
                                        style="padding: 10px; border: 1px solid #ddd; border-top: none; border-radius: 0 0 10px 10px;">
                                        <div id="captcha-slider" style="width: 280px; margin: 0 auto;"></div>
                                    </div>
                                </div>
                                <button type="submit" class="btn pull-right btn-default" id="submitButton"
                                    disabled>Enviar mensaje</button>
                            </div>
                            <div id="form-status"></div>
                        </form>
                    </section>
                </section>
            </div>

            <div class="col-md-3 col-sm-3">
                <section id="sidebar">
                    <aside id="edit-search">
                        <header>
                            <h3 class="green-text">Siguenos en FaceBook</h3>
                        </header>
                        <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/"
                            data-tabs="timeline" data-width="" data-height="" data-small-header="true"
                            data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                            <blockquote cite="https://www.facebook.com/consultamisinmuebles/"
                                class="fb-xfbml-parse-ignore"><a
                                    href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a>
                            </blockquote>
                        </div>
                        {{-- <form role="form" id="form-sidebar" class="form-search" action="">
                            <div class="form-group">
                                <input type="text" class="form-control" id="code" name="code"
                                    placeholder="Código">
                            </div>
                            <div class="form-group">
                                <select name="status_id">
                                    <option value="">Servicio</option>
                                    @foreach ($status as $statu)
                                        <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="category_id">
                                    <option value="">Categoría</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="country_id">
                                    <option value="">País</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->country_code }}">{{ $country->country_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="state_id">
                                    <option value="">Departamento</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="city_id">
                                    <option value="">Ciudad</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="price-range">
                                    <input id="price-input" type="text" name="price" value="1000;299000">
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="submit" disabled class="btn btn-default">Consultar Inmueble</button>
                            </div>
                        </form> --}}
                    </aside>
                    @include('theme.frontoffice.layouts.includes.featured-properties')
                </section>
            </div>
        </div>
    </div>
@endsection

@section('foot')
    <script
        src="{{ asset('assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js') }}?v={{ time() }}">
    </script>
    <script type="text/javascript">
        // Usamos puro Vanilla JS para evitar dependencias cruzadas con el layout base
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                // Validación rápida: si la librería sigue sin existir, lanzamos un error claro
                if (typeof sliderCaptcha === 'undefined') {
                    console.error(
                        'ALERTA: sliderCaptcha no está definido. Tu archivo longbow.slidercaptcha.min.js sigue dando Error 404.'
                    );
                    return;
                }

                try {
                    sliderCaptcha({
                        id: 'captcha-slider',
                        width: 280,
                        height: 150,
                        sliderL: 42,
                        sliderR: 9,
                        offset: 5,
                        loadingText: 'Cargando...',
                        failedText: 'Inténtalo de nuevo',
                        barText: 'Desliza el rompecabezas',
                        repeatIcon: 'fa fa-redo',
                        setSrc: function() {
                            return 'https://picsum.photos/280/150/?image=' + Math.round(Math.random() * 99);
                        },
                        onSuccess: function() {
                            var st = document.getElementById('cmi_slider_token');
                            if (st) st.value = st.getAttribute('data-proof') || '';
                            document.getElementById('submitButton').removeAttribute('disabled');
                        },
                        onFail: function() {
                            var st = document.getElementById('cmi_slider_token');
                            if (st) st.value = '';
                            document.getElementById('submitButton').setAttribute('disabled',
                                'disabled');
                        },
                        onRefresh: function() {
                            var st = document.getElementById('cmi_slider_token');
                            if (st) st.value = '';
                            document.getElementById('submitButton').setAttribute('disabled',
                                'disabled');
                        }
                    });
                    console.log('SliderCaptcha inicializado correctamente');
                } catch (e) {
                    console.error('Error al iniciar SliderCaptcha:', e);
                    alert('Error interno en rompecabezas: ' + e.message);
                }
            }, 500);
        });

        $('.datepicker').datepicker({
            container: '#date',
            firstDay: true,
            autoClose: false,
            isOpen: true,
            format: 'dd/mm/yyyy',
            i18n: {
                monthsFull: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto',
                    'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ],
                months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto",
                    "Septiembre", "Octubre", "Noviembre", "Diciembre"
                ],
                monthsShort: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto",
                    "Septiembre", "Octubre", "Noviembre", "Diciembre"
                ],
                weekdays: ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                weekdaysFull: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes',
                    'Sábado'
                ],
                weekdaysShort: ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes",
                    "Sábado"
                ],
                weekdaysAbbrev: ["D", "L", "M", "M", "J", "V", "S"],
                selectMonths: true,
                selectYears: 100,
                cancel: 'Cancelar',
                done: 'OK',
                today: 'Hoy',
                clear: 'Limpiar',
                close: 'Ok',
                labelMonthNext: 'Siguiente mes',
                labelMonthPrev: 'Mes anterior',
                labelMonthSelect: 'Seleccionar mes',
                labelYearSelect: 'Seleccionar año',
                formatSubmit: 'yyyy-mm-dd'
            }
        });
        $("#phone").keydown(function(event) {
            // Permitir solo la tecla de retroceso (para eliminar) y las teclas de número
            if (event.keyCode == 46 || event.keyCode == 8 || event.keyCode == 9 || event.keyCode ==
                27 || event.keyCode == 13 ||
                // Permitir: Ctrl+A
                (event.keyCode == 65 && event.ctrlKey === true) ||
                // Permitir: Ctrl+C
                (event.keyCode == 67 && event.ctrlKey === true) ||
                // Permitir: Ctrl+X
                (event.keyCode == 88 && event.ctrlKey === true) ||
                // Permitir: home, end, izquierda, derecha
                (event.keyCode >= 35 && event.keyCode <= 39)) {
                // permitir la entrada de números
                return;
            } else {
                // asegúrate de que es un número
                if (event.shiftKey || (event.keyCode < 48 || event.keyCode > 57) && (event.keyCode <
                        96 || event.keyCode > 105)) {
                    event.preventDefault();
                }
            }
        });
    </script>
    <!--[if gt IE 8]>
                                                                                                                                                                                                                                                    <script type="text/javascript" src="assets/js/ie.js"></script>
                                                                                                                                                                                                                                                    <![endif]-->
    <!--<script type="text/javascript" charset="utf8" src="{{-- asset('assets/js/clipboard.min.js') --}}"></script>
                                                                                                                                                                                                                                                    <script type="text/javascript">
                                                                                                                                                                                                                                                        $(function() {
                                                                                                                                                                                                                                                            $('#form-contact').submit(function(e) {
                                                                                                                                                                                                                                                                e.preventDefault();
                                                                                                                                                                                                                                                                let url = $(this).attr('action');
                                                                                                                                                                                                                                                                $('#submitButton').attr('disabled', true);
                                                                                                                                                                                                                                                                $.post(url, {
                                                                                                                                                                                                                                                                    '_token': $("#token").val(),
                                                                                                                                                                                                                                                                    name: $('#name').val(),
                                                                                                                                                                                                                                                                    email: $('#email').val(),
                                                                                                                                                                                                                                                                    phone: $('#phone').val(),
                                                                                                                                                                                                                                                                    message: $('#message').val(),
                                                                                                                                                                                                                                                                    type_form_id: $('#type_form_id').val(),
                                                                                                                                                                                                                                                                    property_id: $('#property_id').val(),
                                                                                                                                                                                                                                                                    agent_id: $('#agent_id').val(),
                                                                                                                                                                                                                                                                    agency_id: $('#agency_id').val(),
                                                                                                                                                                                                                                                                    ceo_id: $('#ceo_id').val(),
                                                                                                                                                                                                                                                                    address_ip: $('#address_ip').val(),
                                                                                                                                                                                                                                                                    subject: $('#subject').val(),
                                                                                                                                                                                                                                                                }, function(response) {
                                                                                                                                                                                                                                                                    if (response.code == 400) {
                                                                                                                                                                                                                                                                        $('#submitButton').attr('disabled', false);
                                                                                                                                                                                                                                                                        let error = '<span class="alert alert-danger">' + response.msg + '></span>';
                                                                                                                                                                                                                                                                        $("#res").html(error);
                                                                                                                                                                                                                                                                    } else if (response.code == 200) {
                                                                                                                                                                                                                                                                        $('#submitButton').attr('disabled', false);
                                                                                                                                                                                                                                                                        let success = '<span class="alert alert-success">' + response.msg +
                                                                                                                                                                                                                                                                            '></span>';
                                                                                                                                                                                                                                                                        $("#res").html(success);
                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                });
                                                                                                                                                                                                                                                            });
                                                                                                                                                                                                                                                        });
                                                                                                                                                                                                                                                        var propertyId = 0;
                                                                                                                                                                                                                                                        google.maps.event.addDomListener(window, 'load', initMap(propertyId));
                                                                                                                                                                                                                                                        $(window).load(function() {
                                                                                                                                                                                                                                                            initializeOwl(false);
                                                                                                                                                                                                                                                        });

                                                                                                                                                                                                                                                        function display() {
                                                                                                                                                                                                                                                            window.print();
                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                        var boton = document.getElementById("copiador");
                                                                                                                                                                                                                                                        boton.addEventListener("click", copiarAlPortapapeles, false);

                                                                                                                                                                                                                                                        function copiarAlPortapapeles() {
                                                                                                                                                                                                                                                            var enlace = document.getElementById("enlace");
                                                                                                                                                                                                                                                            var inputFalso = document.createElement("input");
                                                                                                                                                                                                                                                            inputFalso.setAttribute("value", enlace.innerHTML);
                                                                                                                                                                                                                                                            document.body.appendChild(inputFalso);
                                                                                                                                                                                                                                                            inputFalso.select();
                                                                                                                                                                                                                                                            document.execCommand("copy");
                                                                                                                                                                                                                                                            document.body.removeChild(inputFalso);
                                                                                                                                                                                                                                                            alert("Copiado al portapapeles!");
                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                    </script>-->
@endsection
