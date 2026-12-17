@extends('theme.frontoffice.layouts.template')

@section('title', 'Atención al Cliente y PQRSF | ' . config('app.name'))
@section('meta_description', 'Radica peticiones, quejas, reclamos, sugerencias o felicitaciones (PQRSF) ante Consulta Mis Inmuebles S.A.S. Atención rápida y transparente.')

@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/frontoffice/css/custom/custom.css') }}">
    <link href="{{ asset('assets/frontoffice/assets/slidercaptcha/slidercaptcha.min.css') }}?v=2026" rel="stylesheet" />
    <style>
        #captcha-slider {
            touch-action: none;
            height: 195px !important; 
        }
        #captcha-slider canvas {
            position: absolute !important;
            top: 0 !important;
            left: 0;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            max-width: none !important;
            box-shadow: none !important;
        }
        #captcha-slider canvas.block {
            background: transparent !important;
        }
        #captcha-slider .sliderContainer {
            position: absolute !important;
            top: 150px !important;
            left: 0 !important;
            width: 100% !important;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-8 col-md-offset-2 col-sm-offset-2" style="margin-top: 40px; margin-bottom: 40px;">
                <section id="form">
                    <header>
                        <h1 class="green-text">Atención al Cliente (PQRSF)</h1>
                        <p>Diligencie este formulario para enviar una Petición, Queja, Reclamo, Sugerencia o Felicitación.</p>
                    </header>
                    <form id="form-pqrsf" action="{{ route('frontoffice.atencion-al-cliente.store') }}" method="POST" class="clearfix">
                        @csrf
                        @include('theme.frontoffice.layouts.includes.spam-shield-fields', ['formKey' => 'pqrsf', 'withSlider' => true, 'sliderTokenId' => 'cmi_slider_token_pqrsf'])
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Tipo de solicitud<em style="color: red;">*</em></label>
                                    <select id="type" name="type" class="form-control" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <option value="Petición">Petición</option>
                                        <option value="Queja">Queja</option>
                                        <option value="Reclamo">Reclamo</option>
                                        <option value="Sugerencia">Sugerencia</option>
                                        <option value="Felicitación">Felicitación</option>
                                    </select>
                                    @error('type')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nombre completo<em style="color: red;">*</em></label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" autocomplete="off" required>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Correo electrónico<em style="color: red;">*</em></label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" autocomplete="off" required>
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Número celular</label>
                                    <input type="number" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="off">
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="subject">Asunto</label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}" autocomplete="off">
                                    @error('subject')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message">Mensaje<em style="color: red;">*</em></label>
                                    <textarea class="form-control" id="message" rows="8" name="message" required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-check">
                                    <label class="form-check-label" for="accepted"><input type="checkbox" class="form-check-input" id="accepted" name="accepted" required><em style="color: red;">*</em> <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" class="justify" style="font-weight: bold !important;">Acepto políticas protección de datos personales (Documento en formato PDF)</a></label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-center d-flex justify-content-center">
                                <div class="slidercaptcha card" id="captcha-container" style="max-width:320px; margin: 20px auto;">
                                    <div class="card-header" style="background-color: #f3f3f3; padding: 10px; font-weight: bold; border-radius: 10px 10px 0 0; text-align: center;">
                                        <span>Desliza el rompecabezas</span>
                                    </div>
                                    <div class="card-body" style="padding: 10px; border: 1px solid #ddd; border-top: none; border-radius: 0 0 10px 10px;">
                                        <div id="captcha-slider" style="width: 280px; margin: 0 auto;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group clearfix">
                            <button type="submit" class="btn pull-right" id="form-pqrsf-submit" style="background-color: green; color: white;" disabled>Enviar Solicitud</button>
                        </div>
                        <div id="form-status"></div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('foot')
<script src="{{ asset('assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js') }}?v={{ time() }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            if (typeof sliderCaptcha === 'undefined') {
                console.error('ALERTA: sliderCaptcha no está definido.');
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
                        var st = document.getElementById('cmi_slider_token_pqrsf');
                        if (st) st.value = st.getAttribute('data-proof') || '';
                        document.getElementById('form-pqrsf-submit').removeAttribute('disabled');
                    },
                    onFail: function() {
                        var st = document.getElementById('cmi_slider_token_pqrsf');
                        if (st) st.value = '';
                        document.getElementById('form-pqrsf-submit').setAttribute('disabled', 'disabled');
                    },
                    onRefresh: function() {
                        var st = document.getElementById('cmi_slider_token_pqrsf');
                        if (st) st.value = '';
                        document.getElementById('form-pqrsf-submit').setAttribute('disabled', 'disabled');
                    }
                });
            } catch (e) {
                console.error("Error inicializando sliderCaptcha: ", e);
            }
        }, 500);
    });
</script>
@endsection
