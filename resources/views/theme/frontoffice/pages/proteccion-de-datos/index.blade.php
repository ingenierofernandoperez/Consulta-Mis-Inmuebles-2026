@extends('theme.frontoffice.layouts.template')

@section('title', 'Política de Protección de Datos Personales (Ley 1581) | ' . config('app.name'))
@section('meta_description', 'Política de tratamiento y protección de datos personales y Habeas Data (Ley 1581 de 2012 y Decreto 1377 de 2013) de Consulta Mis Inmuebles S.A.S.')
@section('meta_keywords', 'protección de datos personales Ley 1581, Habeas Data Colombia, política tratamiento datos Consulta Mis Inmuebles, privacidad inmobiliaria')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-legal.jpg')
@section('meta_image_alt', 'Política de Protección de Datos Personales — Consulta Mis Inmuebles S.A.S.')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9 col-sm-9">
            <section id="about-us">
                <header><h1 class="center">Protección de Datos de La <strong>Agencia Inmobiliaria</strong><br /><span class="green-text">Consulta Mis Inmuebles S.A.S.</span></h1></header>
                <br />
                <i>Última actualización:</i> <strong>14-02-2024</strong>
                <br /><br />
                <p class="justify" style="color:black;">La Agencia Inmobiliaria <strong>Consulta Mis Inmuebles S.A.S.</strong> (en adelante, "Nosotros", "Nuestra", o "La Agencia")
                se compromete a proteger los datos de sus usuarios y clientes. Esta Protección de Datos describe cómo
                recopilamos, usamos y compartimos información personal cuando visitas nuestro sitio web (<a href="{{ url('/') }}" style="font-weight: bold !important;">www.consultamisinmuebles.com</a>),
                utilizas nuestros servicios o nos proporcionas información personal. Al utilizar nuestros servicios, aceptas las prácticas descritas en esta política.
                </p>
                <img src="{{ url('/images/monopoly.jpg') }}" style="width:100% !important; height:auto !important;" alt="Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles" title="Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles" /><br /><br />
                <strong>DESCARGAR</strong> <a href="{{ url('/documents/Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles.pdf') }}" target="_blank" class="justify" style="font-weight: bold !important;">Protección de Datos de Agencia Inmobiliaria Consulta Mis Inmuebles</a>
                {{--<p class="justify" style="color:black;">
                    <span class="left"><strong>1.	Información que Recopilamos</strong></span>
                    <br /><br />
                    <span class="left"><strong>1.1.	Información Personal: </strong></span> <span class="justify">Podemos recopilar información personal identificable, como nombres, direcciones de correo electrónico,
                    números de teléfono, direcciones de correspondencia y otros datos relevantes cuando los usuarios visitan nuestro sitio web o se comunican con nosotros.
                    <br /><br />
                    <span class="left"><strong>1.2.	Información de Uso: </strong></span> <span class="justify">Recopilamos información sobre cómo interactúas con nuestro sitio web y servicios, como las páginas que visitas,
                    la fecha y hora de acceso, el tipo de navegador que utilizas y la dirección IP de tu dispositivo.</span>
                    <br /><br />
                    <span class="left"><strong>2.	Uso de la Información</strong></span>
                    <br /><br />
                    <span class="left"><strong>2.1. Propósitos Principales: </strong></span> <span class="justify">Utilizamos la información personal para los siguientes propósitos:
                    <br />
                    - Facilitar y mejorar nuestros servicios.
                    <br />
                    - Personalizar la experiencia del usuario.
                    <br />
                    - Comunicarnos contigo, responder a tus consultas y proporcionar asistencia.
                    <br />
                    - Enviar información relevante sobre inmuebles y ofertas inmobiliarias.
                    <br />
                    - Cumplir con nuestras obligaciones legales.</span>
                    <br /><br />
                    <span class="left"><strong>2.2. Consentimiento: </strong></span> <span class="justify">Cuando sea necesario, obtendremos tu consentimiento antes de utilizar tu información personal con fines distintos
                    de los establecidos en esta política.</span>
                    <br /><br />
                    <span class="left"><strong>3.	Compartir Información</strong></span>
                    <br /><br />
                    <span class="justify">No compartimos tu información personal con terceros a menos que sea necesario para proporcionar nuestros servicios o cumplir con obligaciones legales.</span>
                    <br /><br />
                    <span class="left"><strong>4.	Seguridad de Datos</strong></span>
                    <br /><br />
                    <span class="justify">Tomamos medidas razonables para proteger la información personal contra accesos no autorizados, pérdida, uso indebido o divulgación. </span>
                    <br /><br />
                    <span class="left"><strong>5. Tus Derechos</strong></span>
                    <br /><br />
                    <span class="justify">Tienes derecho a acceder, corregir o eliminar tu información personal en cualquier momento. Puedes ejercer estos derechos contactándonos a través de los datos de contacto proporcionados al final de esta política.</span>
                    <br /><br />
                    <span class="left"><strong>6.	Cambios en esta Política de Privacidad</strong></span>
                    <br /><br />
                    <span class="justify">Nos reservamos el derecho de actualizar o modificar esta Política de Privacidad en cualquier momento. La fecha de la última actualización se indicará al principio y final del documento.</span>
                    <br /><br />
                    <span class="left"><strong>7.	Contacto</strong></span>
                    <br /><br />
                    <span class="justify">Si tienes alguna pregunta o inquietud sobre esta Política de Privacidad o el uso de tu información personal, no dudes en contactarnos:</span>
                    <br /><br />
                    <strong>Consulta Mis Inmuebles S.A.S.</strong>
                    <br />
                    <span class="left">Carrera 3 # 8-39 Edificio El Escorial – Oficina T6, Barrio La Pola, Ibagué, Colombia</span>
                    <br />
                    <span class="left"><a href="https://api.whatsapp.com/send?phone=573203052255" style="font-weight: bold !important;" target="_blank" rel="follow" title="Nuestro WhatsApp">+57 320 305 2255</a></span>
                    <br />
                    <span class="left"><a href="mailto:protecciondedatos@consultamisinmuebles.com" style="font-weight: bold !important;" target="_blank" rel="follow" title="Nuestro Email">protecciondedatos@consultamisinmuebles.com</a>
                    <br /><br />
                    <i>Fecha de la última actualización:</i> <strong>15-09-2023</strong>
                </p>--}}
                <br /><br />
                <!--<div class="fb-comments" data-href="{{-- url('politicas-de-privacidad') --}}" data-width="100%" data-numposts="5"></div>-->
            </section>
        </div>
        <div class="col-md-3 col-sm-3">
            <section id="sidebar">
                <aside id="edit-search">
                    <header><h3 class="green-text">Consulta de Inmuebles</h3></header>
                    <form role="form" id="form-sidebar" class="form-search" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET">
                        <div class="form-group">
                            <select id="category_id" name="category_id">
                                <option value="">Categoría</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select id="status_id" name="status_id">
                                <option value="">Estado</option>
                                @foreach ($status as $statu)
                                    <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select id="condition_id" name="condition_id">
                                <option value="">Condición</option>
                                @foreach ($conditions as $condition)
                                    <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select id="stratum_id" name="stratum_id">
                                <option value="">Estrato</option>
                                @foreach ($stratums as $stratum)
                                    <option value="{{ $stratum->id }}">{{ $stratum->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select name="zone_id">
                                <option value="">Zona</option>
                                @foreach ($zones as $zone)
                                    <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select id="country_id" name="country_id">
                                <option value="">País</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->country_code }}">{{ $country->country_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select id="state_id" name="state_id">
                                <option value="">Departamento</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select id="city_id" name="city_id"
                                data-placeholder-empty="Selecciona un departamento..."
                                data-placeholder-loaded="Todas las ciudades">
                                <option value="">Selecciona un departamento...</option>
                            </select>
                        </div>
                        {{--
                        <div class="form-group">
                            <div class="price-range">
                                <input id="price-input" type="text" name="price" value="1000;299000">
                            </div>
                        </div>
                        --}}
                        <div class="form-group">
                            <button type="submit" class="btn btn-default">Consultar Inmueble Ahora</button>
                        </div>
                    </form>
                </aside>
                <aside id="our-guides">
                    <header><h3 class="green-text">Nuestra FanPage</h3></header>
                    <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/" data-tabs="timeline" data-width="" data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a></blockquote></div>
                </aside>
                {{--<aside id="our-guides">
                    <header class="green-text"><h3>Nuestras guías</h3></header>
                    <a href="#" class="universal-button">
                        <figure class="fa fa-home"></figure>
                        <span>Guía de compra</span>
                        <span class="arrow fa fa-angle-right"></span>
                    </a>
                    <a href="#" class="universal-button">
                        <figure class="fa fa-umbrella"></figure>
                        <span>Seguro adecuado para usted</span>
                        <span class="arrow fa fa-angle-right"></span>
                    </a>
                </aside>--}}
            </section>
        </div>
    </div>
</div>
@endsection

@section('foot')
@endsection
