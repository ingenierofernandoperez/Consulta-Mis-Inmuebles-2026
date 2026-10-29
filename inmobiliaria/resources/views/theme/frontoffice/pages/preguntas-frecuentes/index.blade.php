@extends('theme.frontoffice.layouts.template')

@section('title', 'Preguntas Frecuentes')

@section('head')
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9 col-sm-9">
            <section id="faq">
                <header><h1 class="center">Preguntas Frecuentes en La <strong>Agencia Inmobiliaria</strong><br /><span class="green-text">Consulta Mis Inmuebles S.A.S.</span></h1></header>
                <br /><br /><br />
                <article class="faq">
                    <figure class="icon">1</figure>
                    <div class="wrapper">
                        <header>¿Qué servicios ofrece la agencia inmobiliaria?</header>
                        <p class="justify" style="text-align:justify;">En La Agencia Inmobiliaria Consulta Mis Inmuebles S.A.S., ofrecemos una amplia gama de servicios relacionados con bienes raíces. Esto incluye la compra, venta, arriendo y avalúos de inmuebles residenciales y comerciales. También brindamos asesoramiento en inversiones inmobiliarias y servicios de gestión de inmuebles.</p>
                        A continuación nuestros servicios:
                        <br />
                        <ul>
                        @foreach ($services as $service)
                            <option>{{ $service->id.'. '.$service->name  }}</option>
                        @endforeach
                        </ul>
                        <aside>¿Te resultó útil esta respuesta?<a href="#">Si</a><a href="#">No</a></aside>
                    </div>
                </article>
                <article class="faq">
                    <figure class="icon">2</figure>
                    <div class="wrapper">
                        <header>¿Cómo puedo consultar inmuebles en el sitio web? <i style="color:red;"><small>(Estamos mejorando nuestro motor de consultas)</small></i></header>
                        <p class="justify" style="text-align:justify;">Puedes consultar inmuebles en nuestro sitio web utilizando diferentes filtros, como ubicación, tipo de inmueble, precio, número de habitaciones, entre otros. También puedes ponerse en contacto con uno de nuestros agentes inmobiliarios para obtener asistencia personalizada en tu consulta.</p>
                        <aside>¿Te resultó útil esta respuesta?<a href="#">Si</a><a href="#">No</a></aside>
                    </div>
                </article>
                <article class="faq">
                    <figure class="icon">3</figure>
                    <div class="wrapper">
                        <header>¿Cuál es el proceso para vender mi inmueble a través de la agencia?</header>
                        <p class="justify" style="text-align:justify;"><i><u>El proceso de venta de un inmueble implica los siguientes pasos:</u></i><br />
                            <br/>
                            <strong>1. Exclusividad del inmueble:</strong> <span class="justify">"Estamos seguros de que somos la agencia inmobiliaria adecuada para vender su inmueble de manera rápida y efectiva. Permítanos demostrarle cómo podemos superar sus expectativas y hacer que esta venta sea un éxito exclusivo para usted."</span>
                            <br/><br/>
                            <strong>2. Estudio del inmueble:</strong> <span class="justify">Nuestro equipo realiza un estudio detallado del inmueble para determinar su valor en el mercado.</span>
                            <br/><br/>
                            <strong>3. Marketing Digital: </strong> <span class="justify">Promocionamos el inmueble a través de nuestro sitio web, redes sociales y otros canales de marketing.
                            Mostramos el inmueble a compradores interesados.</span>
                            <br/><br/>
                            <strong>4. Negociación: </strong> <span class="justify">Ayudamos en la negociación de ofertas y términos de venta.</span>
                            <br/><br/>
                            <strong>5. Cierre de la negociación: </strong> <span class="justify">Facilitamos la documentación y el proceso de cierre.</span>
                            </p>
                        <aside>¿Te resultó útil esta respuesta?<a href="#">Si</a><a href="#">No</a></aside>
                    </div>
                </article>
                <article class="faq">
                    <figure class="icon">3</figure>
                    <div class="wrapper">
                        <header>¿Como actuar ante protocolizacion de mejoras en proceso sucesoral en Colombia?</header>
                        <p class="justify" style="text-align:justify;">
                            La protocolización de mejoras en un proceso sucesoral en Colombia es un procedimiento legal que busca incorporar formalmente las mejoras realizadas en un bien inmueble dentro del inventario sucesoral. Esto es importante para garantizar una distribución justa del patrimonio entre los herederos y evitar disputas futuras.
                        </p>
                            <strong>Pasos para actuar en este proceso:</strong>
                        <br /><br />
                        <strong>1. Identificar las mejoras realizadas</strong>
                        <br />
                        <p class="justify" style="text-align:justify;">
                            - Determinar cuáles mejoras se han efectuado en el bien inmueble objeto de la sucesión. Las mejoras pueden incluir construcciones, ampliaciones, remodelaciones o cualquier incremento en el valor del bien.
                            - Reunir evidencia como recibos, contratos de obra, permisos de construcción, fotografías o cualquier otro documento que respalde la existencia y el costo de las mejoras.
                        </p>
                        <strong>2. Evaluar el impacto de las mejoras</strong>
                        <br />
                        <p class="justify" style="text-align:justify;">
                            - Solicitar un avalúo técnico por parte de un perito autorizado para establecer el valor actual de las mejoras y su impacto en el valor total del inmueble.
                        </p>
                        <strong>3. Incorporar las mejoras en el proceso sucesoral</strong>
                        <br />
                        <p class="justify" style="text-align:justify;">
                            - Informar al juez o notario que lleva el proceso de sucesión sobre la existencia de las mejoras, presentando la documentación y el avalúo correspondiente.
                            Si las mejoras fueron realizadas por uno de los herederos, este deberá demostrar que las ejecutó con su propio dinero o recursos, con el fin de que se le reconozca ese valor dentro de la distribución de la herencia.
                        </p>
                        <strong>4. Protocolización de las mejoras</strong>
                        <br />
                        <p class="justify" style="text-align:justify;">
                        - Realizar la protocolización ante un notario público para formalizar las mejoras. Esto implica:<br />
                        - Preparar una escritura pública que incorpore las mejoras al título de propiedad del bien.<br />
                        - Anexar los documentos soporte, como planos, licencias y el avalúo.
                        </p>
                        <strong>5. Registrar las mejoras</strong>
                        <br />
                        <p class="justify" style="text-align:justify;">
                        - Presentar la escritura protocolizada ante la Oficina de Registro de Instrumentos Públicos para actualizar el folio de matrícula inmobiliaria del inmueble.
                        </p>
                        <strong>6. Ajustar la partición de bienes</strong>
                        <br />
                        <p class="justify" style="text-align:justify;">
                            - Incorporar el valor de las mejoras en el inventario del proceso sucesoral.<br />
                            - Si las mejoras fueron realizadas por un heredero, solicitar que se compense su aporte mediante un ajuste en la distribución de los bienes o mediante un pago equivalente por parte de los demás herederos.<br /><br />
                            <strong> <i>Consideraciones legales:</i></strong><br />
                            Acuerdo entre herederos: Es ideal que los herederos lleguen a un acuerdo sobre el reconocimiento de las mejoras y su distribución. Si no hay consenso, el juez o notario tomará una decisión basada en la ley y la evidencia presentada.
                            Gastos de protocolización: Los costos asociados a la protocolización y registro de las mejoras deben ser asumidos por la sucesión o el heredero que ejecutó las mejoras, según lo determine el acuerdo o fallo.<br />
                            <strong><i>Importancia:</i></strong><br />
                            - Realizar la protocolización de mejoras asegura que estas sean reconocidas oficialmente, evitando futuros conflictos entre los herederos y garantizando una sucesión transparente y equitativa.
                        </p>
                        <aside>¿Te resultó útil esta respuesta?<a href="#">Si</a><a href="#">No</a></aside>
                    </div>
                </article>
            </section>
        </div>
        <div class="col-md-3 col-sm-3">
            <section id="sidebar">
                <aside id="edit-search">
                    <header><h3 class="green-text">Consulta de Inmuebles</h3></header>
                    <form role="form" id="form-sidebar" class="form-search" action="properties-listing.html">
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
                            <select id="city_id" name="city_id">
                                <option value="">Ciudad</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->city_code }}">{{ $city->city_name }}</option>
                                @endforeach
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
                            <button type="submit" class="btn btn-default" disabled>Consultar Inmueble</button>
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
