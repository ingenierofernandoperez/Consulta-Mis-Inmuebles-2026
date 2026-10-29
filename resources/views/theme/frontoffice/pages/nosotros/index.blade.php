@extends('theme.frontoffice.layouts.template')

@section('title', 'Nosotros')

@section('head')
    <style>
        .zoom {
            -webkit-transition: all 0.40s ease-in-out;
            -moz-transition: all 0.40s ease-in-out;
            transition: all 0.40s ease-in-out;
            cursor: -webkit-zoom-in;
            cursor: -moz-zoom-in;
            cursor: zoom-in;
        }

        .zoom:hover,
        .zoom:active,
        .zoom:focus {
            /**adjust scale to desired size,
                add browser prefixes**/
            -ms-transform: scale(9.0);
            -moz-transform: scale(9.0);
            -webkit-transform: scale(9.0);
            -o-transform: scale(9.0);
            transform: scale(9.0);
            position: relative;
            z-index: 100;
        }
    </style>
@endsection

@section('content')
    <div id="app" class="container">
        <div class="row">
            <!-- About Us -->
            <div class="col-md-12 col-sm-12">
                <section id="our-services" class="block">
                    <div class="container">
                        <header class="section-title center">
                            <h1 class="green-text">Acerca de nosotros</h1>
                        </header>
                        <div class="row">
                            <div class="col-md-4 col-sm-4">
                                <div class="feature-box equal-height">
                                    <aside class="description">
                                        <header class="center">
                                            <h2 class="green-text">Misión</h2>
                                        </header>
                                        <p class="black-text" style="font-size:14px !important; text-align:justify;">
                                            "Nos dedicamos a facilitar los sueños y aspiraciones de nuestros clientes en el
                                            ámbito inmobiliario. Nuestra misión es proporcionar servicios de intermediación
                                            y asesoría especializada en bienes raíces, conectando a compradores y vendedores
                                            con inmuebles que satisfagan sus necesidades y superen sus expectativas. Nos
                                            esforzamos por ofrecer un servicio transparente, ético y de alta calidad, basado
                                            en la experiencia, la confianza y la excelencia profesional."
                                        </p>
                                        {{-- <br /><br />
                                        1. Facilitar sueños y aspiraciones: Destaca que la agencia inmobiliaria se dedica a ayudar a los clientes a alcanzar sus metas y sueños relacionados con la compra, venta o arriendo de inmuebles.
                                        <br />
                                        2. Servicios de intermediación y asesoría especializada: Describe las principales actividades de la agencia, que incluyen brindar servicios de intermediación y asesoramiento profesional en el mercado inmobiliario.
                                        <br />
                                        3. Conexión de compradores y vendedores: Enfatiza el papel de la agencia como mediador para conectar a compradores y vendedores de inmuebles, creando relaciones mutuamente beneficiosas.
                                        <br />
                                        4. Satisfacción de necesidades y superación de expectativas: Subraya el compromiso de la agencia para encontrar inmuebles que satisfagan las necesidades específicas de cada cliente y superen sus expectativas.
                                        <br />
                                        5. Transparencia, ética y alta calidad: Destaca los valores fundamentales en los que se basa el servicio de la agencia, resaltando la importancia de actuar con transparencia, ética y brindar un servicio de alta calidad en todas las interacciones.
                                        <br />
                                        6. Experiencia, confianza y excelencia profesional: Menciona los atributos que hacen que la agencia sea única y confiable, como la experiencia del equipo, la confianza que genera en los clientes y su compromiso con la excelencia profesional.
                                    <a href="#" class="link-arrow">Ver más</a> --}}
                                    </aside>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="feature-box">
                                    <aside class="description">
                                        <header class="center">
                                            <h2 class="green-text">Visión</h2>
                                        </header>
                                        <p class="black-text" style="font-size:14px !important; text-align:justify;">"Para
                                            el año 2030 ser la agencia inmobiliaria líder y de confianza en la industria,
                                            brindando soluciones innovadoras y personalizadas para satisfacer las
                                            necesidades inmobiliarias de nuestros clientes. Aspiramos a convertirnos en el
                                            referente del mercado, estableciendo estándares excepcionales de servicio al
                                            cliente, profesionalismo y ética, y superando las expectativas en cada
                                            transacción".</p>
                                        {{-- <br /><br />
                                        1. Liderazgo en el mercado: Destaca tu objetivo de convertirte en el líder indiscutible del mercado inmobiliario. Esto implica ser reconocidos por la excelencia en todos los aspectos de tu negocio.
                                        <br />
                                        2. Confianza y credibilidad: Subraya la importancia de construir una relación sólida de confianza con tus clientes. La credibilidad y la transparencia son pilares esenciales para el éxito a largo plazo.
                                        <br />
                                        3. Soluciones innovadoras y personalizadas: Destaca tu enfoque en la innovación para ofrecer soluciones personalizadas y adaptadas a las necesidades específicas de cada cliente.
                                        <br />
                                        4. Servicio al cliente excepcional: Hace hincapié en que el servicio al cliente es una prioridad máxima y que siempre te esforzarás por superar las expectativas de tus clientes en cada interacción.
                                        <br />
                                        5. Profesionalismo y ética: Asegura que tu agencia se guiará por los más altos estándares de profesionalismo y ética en todas las transacciones y operaciones.
                                        <br />
                                        6. Excelencia en cada transacción: Demuestra tu compromiso de brindar un servicio de calidad superior en cada proceso de compra, venta o arriendo de inmuebles.
                                    <a href="#" class="link-arrow">Ver todos</a> --}}
                                    </aside>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4">
                                <div class="feature-box">
                                    <aside class="description">
                                        <header class="center">
                                            <h2 class="green-text">Valores</h2>
                                        </header>
                                        <p class="black-text" style="font-size:14px !important; text-align:left;">1.
                                            Integridad{{-- : Actuar con honestidad, transparencia y ética en todas nuestras transacciones y relaciones con clientes, colegas y socios. --}}
                                            <br />
                                            2. Compromiso con el cliente{{-- : Colocar siempre las necesidades y los intereses de nuestros clientes en el centro de nuestras operaciones y esforzarnos por superar sus expectativas. --}}
                                            <br />
                                            3. Profesionalismo{{-- : Mantener los más altos estándares de calidad en nuestros servicios, mantenernos actualizados con las tendencias del mercado y actuar con profesionalismo en todo momento. --}}
                                            <br />
                                            4. Empatía{{-- : Escuchar activamente a nuestros clientes para comprender sus necesidades y preocupaciones, y brindar un servicio personalizado y comprensivo. --}}
                                            <br />
                                            5. Trabajo en equipo{{-- : Fomentar un ambiente colaborativo y respetuoso donde cada miembro del equipo aporte su experiencia y habilidades únicas para lograr objetivos comunes. --}}
                                            <br />
                                            6. Innovación{{-- : Buscar constantemente soluciones creativas y novedosas para mejorar nuestros servicios y adaptarnos a las cambiantes demandas del mercado. --}}
                                            <br />
                                            7. Responsabilidad social y ambiental{{-- : Contribuir positivamente a la comunidad y al medio ambiente, siendo responsables con nuestras acciones y decisiones. --}}
                                            <br />
                                            8. Excelencia{{-- : Buscar la excelencia en todo lo que hacemos, desde la atención al cliente hasta el marketing y la gestión de inmuebles. --}}
                                            <br />
                                            9. Confianza y confidencialidad{{-- : Generar confianza en nuestros clientes al manejar de manera confidencial la información relacionada con sus transacciones y necesidades inmobiliarias. --}}
                                            <br />
                                            10. Aprendizaje continuo{{-- : Fomentar un ambiente que promueva el crecimiento profesional y el aprendizaje constante para mejorar nuestros servicios y habilidades. --}}
                                        </p>
                                        {{-- <a href="#" class="link-arrow">Saber más</a> --}}
                                    </aside>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="about-us">
                    <header class="center">
                        <h2 class="green-text">Talento Humano</h2>
                    </header>
                    <section id="ceo-section" class="center">
                        <header class="center">
                            <div class="cite-title" style="color: #E3B41C;">{{ $cmi->slogan }}</div>
                        </header>
                        <header class="center">
                            <h2 class="no-border"><strong>Gerencia</strong></h2>
                        </header>
                        <div class="cite">“La lealtad es de ambas partes, si te lo pido a ti, la recibirás de mi.”</div>
                        <hr class="divider">
                        <a href="#" class="image avatar"><img class="circle"
                                alt="Gerente General & Representante Legal {{ $cmi->ceo->fullname . ' de ' . config('app.name') }}"
                                title="Gerente General & Representante Legal {{ $cmi->ceo->fullname . ' de ' . config('app.name') }}"
                                src="{{ asset('images/users/photos/' . $cmi->ceo->photo) }}"
                                style="width:auto; height:250px;"></a>
                        <a href="#">
                            <h3>{{ $cmi->ceo->fullname }}</h3>
                        </a>
                        <figure class="subtitle">Gerente General & Representante Legal<br />
                            Avaluador Certificado en el R.A.A. y A.N.A.<br />Ingeniero de Sistemas (en Software)<br />
                            Administrador de Propiedad Horizontal<br />Abogado en Formación actualmente<br />Agente de Seguros Certificado
                            <br />
                            <strong>Celular: <a href="tel:573203052255" target="_blank" rel="follow">+57 320 305
                                    2255</a></strong><br />
                            <strong>Email: <a href="mailto:gerente@consultamisinmuebles.com" target="_blank"
                                    rel="follow">gerente@consultamisinmuebles.com</a></strong>
                        </figure>
                        <div class="background-image"><img alt="" src="assets/img/about-us-bg.jpg"></div>
                    </section>
                    <div class="divider-image center"><img alt="" src="assets/img/sine-wave.png"></div>
                    {{-- <hr />
                <section id="our-team" class="center">
                    <div class="container">
                        <div class="row">
                            <!-- ADMINISTRACIÓN -->
                            <div class="col-md-6 col-sm-6 center">
                                <header class="center"><h2 class="no-border"><strong>Administración</strong></h2></header>
                                <section class="center" style="padding: 20px;">
                                    <div class="cite" style="min-height: 60px;">“Si tienes el Por qué adecuado, borras todos los peros y encuentras el cómo.<br />Siempre encuentras el cómo.”</div>
                                    <hr class="divider">
                                    <a href="#" class="image avatar"><img class="circle" alt="Administrador de {{ ' de '.config('app.name') }}" title="Administrador de {{ ' de '.config('app.name') }}" src="{{ asset('images/users/photos/1005815777.jpeg') }}" style="width:auto; height:250px; border-radius: 50%;"></a>
                                    <a href="#"><h3>Cristian Johany Devia</h3></a>
                                    <figure class="subtitle">Administrador {{ ' de '.config('app.name') }}<br />
                                        <strong>Celular: <a href="tel:573203052255" target="_blank" rel="follow">+57 320 305 2255</a></strong><br />
                                        <strong>Email: <a href="mailto:administracion@consultamisinmuebles.com" target="_blank" rel="follow">administracion@consultamisinmuebles.com</a></strong>
                                    </figure>
                                </section>
                            </div>

                            <!-- CONTABILIDAD -->
                            <div class="col-md-6 col-sm-6 center">
                                <header class="center"><h2 class="no-border"><strong>Contabilidad</strong></h2></header>
                                <section class="center" style="padding: 20px;">
                                    <div class="cite" style="min-height: 60px;">“La claridad en los números es el cimiento sólido sobre el cual se construyen los sueños de cada nuevo hogar.”</div>
                                    <hr class="divider">
                                    <a href="#" class="image avatar"><img class="circle" alt="Contadora de {{ ' de '.config('app.name') }}" title="Contadora de {{ ' de '.config('app.name') }}" src="{{ asset('images/users/photos/contadora.jpg') }}" style="width:auto; height:250px; border-radius: 50%;"></a>
                                    <a href="#"><h3>Dayana Michell Montealegre</h3></a>
                                    <figure class="subtitle">Contadora de Consulta Mis Inmuebles S.A.S. | Tu nuevo comienzo empieza hoy!<br />
                                        <strong>Celular: <a href="tel:573203052255" target="_blank" rel="follow">+57 320 305 2255</a></strong><br />
                                        <strong>Email: <a href="mailto:contabilidad@consultamisinmuebles.com" target="_blank" rel="follow">contabilidad@consultamisinmuebles.com</a></strong>
                                    </figure>
                                </section>
                            </div>
                        </div>
                    </div>
                </section>
               <hr />
                <section id="our-team" class="center">
                    <header class="center"><h2 class="no-border"><strong>Jurídica</strong></h2></header>
                    <section id="ceo-section" class="center">
                        <div class="cite">“Pendiente por registrar”</div>
                        <hr class="divider">
                        <a href="#" class="image avatar"><img class="circle" alt="Abogada Experta en Administrativo, Civil y Laboral & Agente Superior Ivonne Pérez {{ ' de '.config('app.name') }}" title="Abogada Experta en Administrativo, Civil y Laboral & Agente Superior Ivonne Pérez {{ ' de '.config('app.name') }}" src="{{ asset('images/users/photos/1110457735.jpg') }}" style="width:auto; height:250px;"></a>
                        <a href="#"><h3>Jenny Bonilla</h3></a>
                        <figure class="subtitle">Abogada Experta en Administrativo, Civil y Laboral & Agente Superior<br />
                            <strong>Celular: <a href="tel:573196915004" target="_blank" rel="follow">+57 319 691 5004</a></strong><br />
                            <strong>Email: <a href="mailto:juridica@consultamisinmuebles.com" target="_blank" rel="follow">juridica@consultamisinmuebles.com</a></strong>
                        </figure>
                        <div class="background-image"><img alt="" src="assets/img/about-us-bg.jpg"></div>
                    </section>
                </section>
                <hr />
                <section id="our-team">
                    <header class="center"><h2 class="no-border"><strong>Agentes</strong></h2></header>
                    <div class="col-md-7 col-sm-7 center">
                        <div class="member center">
                            <a href="#" class="image avatar"><img class="circle" alt="Agente Inmobiliaria Johana Galvis {{ ' de '.config('app.name') }}" src="{{ asset('images/users/photos/28538615.jpeg') }}"title="Agente Inmobiliaria Johana Galvis {{ ' de '.config('app.name') }}" style="width:auto; height:250px;"></a>
                            <div class="tag"><strong>Agente</strong></div>
                            <div class="wrapper">
                                <a href="#"><h3>Johana Galvis</h3></a>
                                <figure class="subtitle">Agente Inmobiliaria</figure>
                                <div class="cite"><small>“Sé el cambio que deseas ver en el mundo..”</small></div>
                                <dl>
                                    <dt>Celular:</dt>
                                    <dd><strong><a href="tel:573123043065" target="_blank" rel="follow">+57 312 304 3065</a></strong></dd>
                                    <dt>Email:</dt>
                                    <dd><strong><a href="mailto:agente@consultamisinmuebles.com" target="_blank" rel="follow">agente@consultamisinmuebles.com</a></strong></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </section>
            --}}
                </section>
            </div>
            <div class="col-md-12 col-sm-12">
                <section id="testimonials" class="block">
                    <header class="center">
                        <h2 class="green-text">Que dicen sobre la agencia inmobiliaria</h2>
                    </header>
                    <div class="owl-carousel testimonials-carousel">
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Alexander Torres, opinó sobre {{ config('app.name') }}"
                                        title="Alexander Torres, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/alexander-torres-280x280.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>Puedo decir que conozco al Ingeniero Fernando Pérez de hace años y es una persona muy
                                    integra, dedicada a su familia y profesión, puedo decir que es una persona confiable,
                                    responsable y muy honesto y siempre está atento a las necesidades de sus clientes,
                                    amigos y familia.</h3>
                                <footer>Alexander Torres</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Javier J. López, opinó sobre {{ config('app.name') }}"
                                        title="Javier J. López, opinó sobre {{ config('app.name') }}"
                                        src="https://scontent-bog1-1.xx.fbcdn.net/v/t39.30808-6/358415151_657320749772537_6020883665421896894_n.jpg?_nc_cat=102&ccb=1-7&_nc_sid=09cbfe&_nc_eui2=AeE123WSGek4TSwW0XZiAJuU36_gIHoebzXfr-Ageh5vNb2zQvI63-8nwOpdFac95Y8rYlm8D9KWq4PCgoTQy6uJ&_nc_ohc=B_ziGNgbHzUAX92q5LH&_nc_ht=scontent-bog1-1.xx&oh=00_AfAfhM-SpkQh0MqcVAmw6MSt9wRUEA436SFk0kulwKgWJg&oe=64F18BD9"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>Excelente atención, capacidad de respuesta inmediata, sin duda los mejores. Cubrieron
                                    todas mis espectativas.</h3>
                                <footer>Javier J. López</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Gloria Negro, opinó sobre {{ config('app.name') }}"
                                        title="Gloria Negro, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/gloria-negro-280x280.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>Doy testimonio del profesionalismo en la agencia inmobiliaria que dirije, en el
                                    desarrollo de aplicaciones y páginas web.</h3>
                                <footer>Gloria Negro</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Claudia Zapata, opinó sobre {{ config('app.name') }}"
                                        title="Claudia Zapata, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/claudia-zapata-280x280.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>El Ingeniero Fernando, es una persona amable, respetuosa, responsable, confiable,
                                    puntual y muy acertada en la prestación de su Servicio, todos sus servicios son óptimos
                                    y garantizados. 100% recomendado.</h3>
                                <footer>Claudia Zapata</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="George Sánchez, opinó sobre {{ config('app.name') }}"
                                        title="George Sánchez, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/george-sanchez-280x280.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>El Ing. Fernando Pérez es una persona honorable responsable y honesta en su la labor y
                                    como persona. Un gran profesional!</h3>
                                <footer>George Sánchez</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Federico Vega, opinó sobre {{ config('app.name') }}"
                                        title="Federico Vega, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/federico-vega-280x280.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>Es un gran amigo de colegio y contemporáneo. Muy trabajador. Muy tranquilo y además con
                                    un gran talento como gerente inmobiliario y para la creación de páginas web entre otros
                                    trabajos que corresponden a su carrera.</h3>
                                <footer>Federico Vega</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Hugo Carranza, opinó sobre {{ config('app.name') }}"
                                        title="Hugo Carranza, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/hugo-carranza-280x280.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>El Ing. Fernando Pérez es un excelente Profesional y Persona. Comprometido siempre con
                                    sus labores encomendadas y al desarrollo idóneo de las mismas, a lo largo de su
                                    trayectoria profesional se ha caracterizado por su responsabilidad y cumplimiento de
                                    todos sus deberes.</h3>
                                <footer>Hugo Carranza</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Edgar Urrea, opinó sobre {{ config('app.name') }}"
                                        title="Edgar Urrea, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/edgar-urrea.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>El Ingeniero Fernando Pérez ha sido un profesional en sistemas integro, confiable y
                                    honesto, lo conozco hace 13 años en loa cuales hemos trabajado en proyectos en conjunto
                                    y siempre han salido perfectos sin ningún tipo de problemas.</h3>
                                <footer>Edgar Urrea</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="Stella Alarcón, opinó sobre {{ config('app.name') }}"
                                        title="Stella Alarcón, opinó sobre {{ config('app.name') }}"
                                        src="https://ingenierofernandoperez.com/wp-content/uploads/2020/12/stella-alarcon-280x280.jpg"
                                        style="width:160px; height:160px;" />
                                </div>
                            </figure>
                            <aside class="cite">
                                <h3>Mi hijo: es mi vida, es mi todo, es una película díafana y transparente. Igual que su
                                    vida y sus costumbres.</h3>
                                <footer>Stella Alarcón</footer>
                            </aside>
                        </blockquote>
                    </div>
                </section>
                <section id="about-us" class="center">
                    <aside>
                        <header>
                            <h2 class="green-text">Logros obtenidos</h2>
                        </header>
                        <table class="table table-responsive table-striped" class="center"
                            style="width:100% !important; vertical-align:middle !important; text-align:center !important;">
                            <thead>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="col" class="center"
                                        style="vertical-align:middle !important; width:1% !important;">
                                        <h4 class="black-text">#</h4>
                                    </th>
                                    <th scope="col" class="center"
                                        style="vertical-align:middle !important; width:40% !important;">
                                        <h4 class="black-text">Estudio</h4>
                                    </th>
                                    <th scope="col" class="center"
                                        style="vertical-align:middle !important; width:5% !important;">
                                        <h4 class="black-text">Diploma</h4>
                                    </th>
                                    <th scope="col" class="center"
                                        style="vertical-align:middle !important; width:20% !important;">
                                        <h4 class="black-text">Entidad</h4>
                                    </th>
                                    <th scope="col" class="center"
                                        style="vertical-align:middle !important; width:10% !important;">
                                        <h4 class="black-text">Fecha</h4>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">1</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Técnico Laboral por Competencias en Avalúos</h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Técnico Laboral por Competencias en Avalúos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/tecnico-laboral-por-competencias-en-avaluos.jpg') }}"
                                            title="Técnico Laboral por Competencias en Avalúos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Corporación Tecnológica Empresarial
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">29-07-2023
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">2</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Diplomado en Gestión de Agencia Inmobiliaria</h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Diplomado en Gestión de Agencia Inmobiliaria - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/gestion-de-agencia-inmobiliaria.jpg') }}"
                                            title="Diplomado en Gestión de Agencia Inmobiliaria - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">U Edutin Academyc
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">08-04-2022</h4>
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">3</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Diplomado en Derecho Inmobiliario</h4>
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Diplomado en Derecho Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/derecho-inmobiliario.jpg') }}"
                                            title="Diplomado en Derecho Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Corporación Tecnológica Empresarial
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">29-07-2023</h4>
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">4</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Diplomado en Avalúos Urbanos</h4>
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Diplomado en Avalúos Urbanos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/avaluos-urbanos.jpg') }}"
                                            title="Diplomado en Avalúos Urbanos - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Corporación Tecnológica Empresarial
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">29-07-2023</h4>
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">5</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Diplomado en Avalúos Rurales</h4>
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Diplomado en Avalúos Rurales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/avaluos-rurales.jpg') }}"
                                            title="Diplomado en Avalúos Rurales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Corporación Tecnológica Empresarial
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">29-07-2023</h4>
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">6</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Diplomado en Avalúos de Edificaciones de
                                            Conservación<br />Arqueológicas, Monumentos Históricos y Obras de Arte</h4>
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Diplomado en Avalúos de Edificaciones de Conservación Arqueológicas, Monumentos Históricos y Obras de Arte - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/avaluos-edificaciones-arqueologicas.jpg') }}"
                                            title="Diplomado en Avalúos de Edificaciones de Conservación Arqueológicas, Monumentos Históricos y Obras de Arte - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Corporación Tecnológica Empresarial
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">29-07-2023</h4>
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">7</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Diplomado en Interventorías de Obras y Proyectos Civiles
                                        </h4>
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Diplomado en Interventorías de Obras y Proyectos Civiles - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/interventoria-de-obras-y-proyectos-civiles.jpg') }}"
                                            title="Diplomado en Interventorías de Obras y Proyectos Civiles - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Corporación Tecnológica Empresarial
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">29-07-2023</h4>
                                    </td>

                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">8</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Certificado en Alquiler de Inmuebles Turísticos y de Larga
                                            Distancia</h4>
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/alquiler-de-inmuebles-turisticos-y-de-larga-distancia.jpg') }}"
                                            title="Certificado en Alquiler de Inmuebles Turísticos y de Larga Distancia - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Udemy
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">29-12-2021</h4>
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">9</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Seminario en Propiedades Horizontales</h4>
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Seminario en Propiedades Horizontales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/propiedades-horizontales.jpg') }}"
                                            title="Seminario en Propiedades Horizontales - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/tecnico-laboral-por-competencias-en-avaluos.jpg') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Academia Contabilidad desde Cero
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">12-08-2023</h4>
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">10</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">40 Congreso Nacional de Avalúos y Propiedad Horizontal</h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="40 Congreso Nacional de Avalúos y Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/40 Congreso Nacional de Avaluos y Propiedad Horizontal.jpg') }}"
                                            title="40 Congreso Nacional de Avalúos y Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">La Lonja de Colombia
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">09-09-2023
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">11</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Certificado de Arrendamiento - Seguros Mundial</h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Certificado de Arrendamiento - Seguros Mundial - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-de-arrendamiento-seguros-mundial.jpg') }}"
                                            title="Certificado de Arrendamiento - Seguros Mundial - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Seguros Mundial
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">25-09-2023
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">12</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Certificado de Asistencia - 3er Congreso Legal Inmobiliario
                                        </h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Certificado de Asistencia - 3er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-de-asistencia-del-3er-congreso-legal-inmobiliario-version-Santa-Marta.jpg') }}"
                                            title="Certificado de Asistencia - 3er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Abogada Mafe Ruíz
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">20-10-2023
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">13</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Diplomado en Administración de Propiedad Horizontal</h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Diplomado en Administración de Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/diplomado-en-administracion-de-propiedad-horizontal.jpg') }}"
                                            title="Diplomado en Administración de Propiedad Horizontal - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">La Lonja de Colombia
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">13-02-2024
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">14</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Certificado de Asistencia - 4er Congreso Legal Inmobiliario
                                        </h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Certificado de Asistencia - 4er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-de-asistencia-del-4er-congreso-legal-inmobiliario-version-Santa-Marta.jpg') }}"
                                            title="Certificado de Asistencia - 4er Congreso Legal Inmobiliario - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Alexandra Suárez
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">14-11-2024
                                    </td>
                                </tr>
                                <tr class="center"
                                    style="vertical-align:middle !important; text-align:center !important;">
                                    <th scope="row" class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">15</h4>
                                    </th>
                                    <td class="left" style="vertical-align:middle !important;">
                                        <h4 class="green-text">Certificado Autodiagnóstico - Autoregulador Nacional de
                                            Avaluadores ANA</h4>
                                    </td>
                                    <td class="center"
                                        style="vertical-align:middle !important; text-align:center !important;"><img
                                            class="center thumbnail zoom"
                                            alt="Certificado Autodiagnóstico - Autoregulador Nacional de Avaluadores ANA - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            src="{{ asset('certificates/certificado-autodiagnostico-era-ana.jpg') }}"
                                            title="Certificado Autodiagnóstico - Autoregulador Nacional de Avaluadores ANA - Fernando Andrés Pérez Alarcón - {{ config('app.name') }}"
                                            style="width:auto; height:60px; text-align:center !important; vertical-align:middle !important;" />
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">Alexandra Suárez
                                    </td>
                                    <td class="center" style="vertical-align:middle !important;">
                                        <h4 class="black-text">14-11-2024
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </aside>
                    {{-- <section id="fun-facts" class="block counting-numbers">
                    <header class="center"><h2 class="no-border">Fun Facts</h2></header>
                    <div class="row">
                        <div class="fun-facts">
                            <div class="col-md-3">
                                <div class="number-wrapper">
                                    <div class="number" data-from="1" data-to="136">136</div>
                                    <figure>Properties Listed</figure>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="number-wrapper">
                                    <div class="number" data-from="1" data-to="2145">2145</div>
                                    <figure>Satisfied Clients</figure>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="number-wrapper">
                                    <div class="number" data-from="1" data-to="468">468</div>
                                    <figure>Properties Sold</figure>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="number-wrapper">
                                    <div class="number" data-from="1" data-to="5475">5475</div>
                                    <figure>Day we are here</figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="testimonials" class="block">
                    <header class="center"><h2 class="no-border">What other said about us</h2></header>
                    <div class="owl-carousel testimonials-carousel">
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="" src="assets/img/client-01.jpg">
                                </div>
                            </figure>
                            <aside class="cite">
                                <p>Fusce risus metus, placerat in consectetur eu, porttitor a est sed sed dolor lorem cras adipiscing</p>
                                <footer>Natalie Jenkins</footer>
                            </aside>
                        </blockquote>
                        <blockquote class="testimonial">
                            <figure>
                                <div class="image">
                                    <img alt="" src="assets/img/client-01.jpg">
                                </div>
                            </figure>
                            <aside class="cite">
                                <p>Fusce risus metus, placerat in consectetur eu, porttitor a est sed sed dolor lorem cras adipiscing</p>
                                <footer>Natalie Jenkins</footer>
                            </aside>
                        </blockquote>
                    </div><!-- /.testimonials-carousel -->
                </section> --}}
                </section>
            </div>
        </div>
    </div>
@endsection
