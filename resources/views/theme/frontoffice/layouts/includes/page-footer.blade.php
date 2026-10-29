@php
    if(!isset($recentPosts) || $recentPosts->isEmpty()){
        $recentPosts = \App\Models\Post::where('active', 'Si')->orderBy('created_at', 'DESC')->take(3)->get();
    }
@endphp
<footer id="page-footer">
    <div class="inner">
        <aside id="footer-main">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-3">
                        <article>
                            <h3><strong class="green-text">Nosotros</strong></h3>
                            <p class="black-text" style="text-align: justify !important;">"Tu nuevo comienzo, empieza
                                hoy!"<br />
                                En <span class="green-text"><a href="{{ url('/') }}" class="green-text"><strong
                                            class="green-text">Consulta Mis Inmuebles S.A.S.</strong></a></span>, nos
                                dedicamos a facilitar los sueños y aspiraciones de nuestros clientes en el ámbito
                                inmobiliario. Nuestra misión es proporcionar servicios de intermediación y asesoría
                                especializada en bienes raíces, conectando a compradores y vendedores con inmuebles que
                                satisfagan sus necesidades y superen sus expectativas.
                            </p>
                            {{--  <hr>
                            <a href="{{ url('/nosotros') }}" class="link-arrow">Leer Más</a> --}}
                        </article>
                    </div>
                    <div class="col-md-3 col-sm-3">
                        <article>
                            <h3><strong class="green-text">Noticias Recientes</strong></h3>
                            @foreach ($recentPosts as $post)
                                <div class="property small">
                                    <a href="{{ url('detalle-de-noticia', $post) }}" target="_self" rel="follow">
                                        <div class="property-image">
                                            <img src="{{ url('/posts/images/' . $post->id . '/' . 'main/' . $post->image) }}"
                                                alt="{{ $post->title . ' - ' . config('app.name') }}"
                                                class="image-responsive"
                                                style="width: 100% !important; height: 100% !important; object-fit: cover;" />
                                        </div>
                                    </a>
                                    <div class="info">
                                        <a href="{{ url('detalle-de-noticia', $post) }}" target="_self" rel="follow">
                                            <h4 style="font-size: 11px !important; line-height: 1.1; margin-bottom: 5px;">{{ Str::limit($post->title, 55) }}</h4>
                                        </a>
                                        <a href="{{ url('detalle-de-noticia', $post) }}" target="_self" rel="follow"
                                            class="white-text">
                                            <div class="tag price white-text" style="background-color: #6EB04F; color: white !important; padding: 2px 5px; font-size: 10px; border-radius: 2px; display: inline-block;">Ver noticia</div>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </article>
                    </div>
                    {{-- <div class="col-md-3 col-sm-3">
                        <article>
                            <h3><strong class="green-text">Inmuebles Recientes</strong></h3>
                            @foreach ($recentProperties as $inmueble)
                            <div class="property small">
                                <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow">
                                    <div class="property-image">
                                        <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" alt="{{ $inmueble->title.' - '.config('app.name') }}" class="image-popup image-responsive" style="width:100% !important; height:200px !important;" />
                                    </div>
                                </a>
                                <div class="info">
                                    <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow"><h4>{{ $inmueble->code.', '.$inmueble->status->name.' '.$inmueble->category->name }}</h4></a>
                                    <figure>{{ 'en '.$inmueble->city->city_name.', '.$inmueble->state->state_name.'/'.$inmueble->country->country_name }}</figure>
                                    <div class="tag price">{{ (($inmueble->rental_price != 0)? '$'.$inmueble->money_rental_price() : '$'.$inmueble->money_sale_price()) }}</div>
                                </div>
                            </div>
                            @endforeach
                        </article>
                    </div> --}}
                    <div class="col-md-3 col-sm-3">
                        <article>
                            <h3><strong class="green-text">Contacto</strong></h3>
                            <address>
                                <strong>{{ $cmi->name }}</strong><br>
                                {{ $cmi->address }}<br>
                                {{ $cmi->city->city_name . ', ' . $cmi->state->state_name . ' - ' . $cmi->country->country_name . ' ' . $cmi->zipcode }}.
                            </address>
                            <span class="black-text">WhatsApp:</span> 📱 <a href="tel:57{{ $cmi->movil }}"
                                target="_blank">+57 {{ $cmi->movil }}</a><br>
                            <a href="mailto:{{ $cmi->email }}" target="_blank">{{ $cmi->email }}</a><br><br>
                            <h3 class="green-text">Traducir Sitio Web</h3>
                            <div id="google_translate_element" class="google"></div>
                            {{-- <h3 class="green-text">Te gusta nuestro Sitio Web</h3><br /><br />
                            <div class="fb-like" data-share="true" data-width="300" data-show-faces="true"></div> --}}
                        </article>
                    </div>
                    <div class="col-md-3 col-sm-3">
                        <article>
                            <h3><strong class="green-text">Enlaces útiles</strong></h3>
                            <ul class="list-unstyled list-links">
                                <li><a href="{{ url('inmuebles') }}">Todos los Inmuebles</a></li>
                                <li><a href="{{ url('proteccion-de-datos') }}">Protección de Datos</a></li>
                                <li><a href="{{ url('terminos-y-condiciones') }}">Términos y Condiciones</a></li>
                                <li><a href="{{ url('politicas-de-privacidad') }}">Políticas de Privacidad</a></li>
                                <li><a href="{{ route('login') }}">Acceder a la Plataforma</a></li>
                                <li><a href="{{ url('preguntas-frecuentes') }}">Preguntas Frecuentes</a></li>
                                <li><a href="https://ingenierofernandoperez.com" target="_blank"
                                        rel="follow">Desarrollo Web Inmobiliario</a></li>
                                <li><a href="{{ url('contactanos') }}">Formulario de Contactanos</a></li>
                                <li><a id="url" rel="sidebar" style="cursor: pointer;"
                                        title="Agregar a favoritos" class="bookmark"> Agregar esta Web a Favoritos</a>
                                </li>
                            </ul>
                        </article>
                    </div>
                </div>
            </div>
        </aside>
        <aside id="footer-thumbnails" class="footer-thumbnails"></aside>
        <aside id="footer-copyright">
            <div class="container">
                <a href="https://api.whatsapp.com/send?phone=573203052255&text=Hola%20Consulta%20Mis%20Inmuebles%20Quisiera%20m%C3%A1s%20informaci%C3%B3n."
                    class="floatWapp" target="_blank">
                    <i class="fa fa-whatsapp my-floatWapp"></i>
                </a>
                <span>Copyright © 2022 - {{ date('Y') }}. Derechos Reservados.
                    <br />Hecho con ❤️ por <a href="https://ingenierofernandoperez.com" style="color: #6EB04F"
                        target="_blank" rel="follow">Ingeniero Fernando Pérez</a></span>
                &nbsp;<span class="pull-right"><a href="#page-top" class="roll yellow-text"
                        style="font-size: 18px;"><strong>↑</strong></a></span>
            </div>
        </aside>
    </div>
</footer>
