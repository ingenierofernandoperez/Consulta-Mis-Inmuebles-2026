<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>{{ config('app.name', 'Inmobiliaria en Ibagué: Arriendos, Ventas y Avalúos | Consulta Mis Inmuebles') }}
    </title>
    @include('theme.frontoffice.layouts.includes.meta')
    @include('theme.frontoffice.layouts.includes.head')
</head>

<body class="page-homepage navigation-fixed-top page-slider page-slider-search-box" id="page-top" data-spy="scroll"
    data-target=".navigation" data-offset="100">
    <div id="fb-root"></div>
    <div class="wrapper">
        <div class="navigation">
            <div class="secondary-navigation color-black">
                <div class="container">
                    <div class="contact">
                        @include('theme.frontoffice.layouts.includes.contact')
                    </div>
                    <div class="user-area">
                        @include('theme.frontoffice.layouts.includes.actions')
                        @include('theme.frontoffice.layouts.includes.language-bar')
                    </div>
                </div>
            </div>
            <div class="container">
                @include('theme.frontoffice.layouts.includes.header')
            </div>
        </div>
        {{-- @include('theme.frontoffice.layouts.includes.slider')
        @include('theme.frontoffice.layouts.includes.search-box-wrapper') --}}
        <div id="page-content">
            @yield('content')
            @include('theme.frontoffice.layouts.includes.banner')
            @include('theme.frontoffice.layouts.includes.advertising')
            @include('theme.frontoffice.layouts.includes.price-drop')
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <!-- INICIO SECCIÓN TIPOS DE CRÉDITO (Full ancho dentro del contenedor, 3 columnas) -->
                        <section id="tipos-de-credito" class="clearfix"
                            style="margin-top: 40px; margin-bottom: 40px; width: 100%;">
                            <div
                                style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; margin-bottom: 30px; display: flex; align-items: center;">
                                <i class="fa fa-info-circle"
                                    style="font-size: 24px; margin-right: 15px; color: #555;"></i>
                                <p
                                    style="margin: 0; color: #555; font-size: 13px; text-align: justify; line-height: 1.4;">
                                    El resultado de la simulación mostrará las posibles opciones de crédito de nuestros
                                    aliados bancarios. Valor referencial. Sujeto a las políticas de crédito y riesgo de
                                    la entidad financiera. No incluyen costos adicionales.</p>
                            </div>

                            <header>
                                <h2 class="green-text"
                                    style="align-items: center; font-weight: bold;font-size: 24px; margin-bottom: 25px;">
                                    Conoce sobre los diferentes tipos de crédito</h2>
                            </header>

                            <div class="row">
                                <!-- Crédito hipotecario -->
                                <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                        <div
                                            style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fa fa-home" style="font-size: 24px; color: #0f5132;"></i>
                                        </div>
                                        <h4
                                            style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">
                                            Crédito hipotecario</h4>
                                    </div>
                                    <p
                                        style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                        Financiación a mediano o largo plazo para la compra de vivienda, puedes
                                        financiar hasta el 70% del valor del inmueble que deseas comprar quedando este
                                        como garantía de pago.
                                    </p>
                                    <a href="{{ route('frontoffice.simulador-hipotecario') }}"
                                        style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;"
                                        onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';"
                                        onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                        Simula tu crédito &nbsp; >
                                    </a>
                                </div>

                                <!-- Leasing habitacional -->
                                <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                        <div
                                            style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fa fa-building" style="font-size: 24px; color: #0f5132;"></i>
                                        </div>
                                        <h4
                                            style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">
                                            Leasing habitacional</h4>
                                    </div>
                                    <p
                                        style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                        Financiación de vivienda a mediano o largo plazo a través de un contrato de
                                        arrendamiento con opción de compra, puedes financiar hasta el 80% del valor del
                                        inmueble.
                                    </p>
                                    <a href="{{ route('frontoffice.simulador-leasing') }}"
                                        style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;"
                                        onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';"
                                        onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                        Simula tu crédito &nbsp; >
                                    </a>
                                </div>

                                <!-- Compra de cartera hipotecaria -->
                                <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                        <div
                                            style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fa fa-exchange" style="font-size: 24px; color: #0f5132;"></i>
                                        </div>
                                        <h4
                                            style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">
                                            Compra de cartera hipotecaria</h4>
                                    </div>
                                    <p
                                        style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                        Reduce tu cuota mensual y mejora tus tasas de interés con solo un clic. ¡Simula
                                        y solicita tu compra de cartera ahora, descubre cuánto puedes ahorrar!
                                    </p>
                                    <a href="{{ route('frontoffice.simulador-cartera') }}"
                                        style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;"
                                        onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';"
                                        onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                        Simula tu compra de cartera &nbsp; >
                                    </a>
                                </div>

                                <!-- Simulador de gastos notariales -->
                                <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                        <div
                                            style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fa fa-file-text-o" style="font-size: 24px; color: #0f5132;"></i>
                                        </div>
                                        <h4
                                            style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">
                                            Simulador de gastos notariales</h4>
                                    </div>
                                    <p
                                        style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                        Nuestro simulador te muestra los costos legales al comprar un inmueble. Ahorra
                                        dinero y evita confusiones en el proceso de compra.
                                    </p>
                                    <a href="{{ route('frontoffice.simulador-gastos') }}"
                                        style="color: #0f5132; border: 1px solid #0f5132; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; transition: all 0.3s;"
                                        onmouseover="this.style.backgroundColor='#0f5132'; this.style.color='#ffffff';"
                                        onmouseout="this.style.backgroundColor='transparent'; this.style.color='#0f5132';">
                                        Simula tus gastos notariales &nbsp; >
                                    </a>
                                </div>

                                <!-- Libre inversión -->
                                <div class="col-md-4 col-sm-6" style="margin-bottom: 30px;">
                                    <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                        <div
                                            style="background: #e6f0ff; width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 12px; flex-shrink: 0;">
                                            <i class="fa fa-money" style="font-size: 24px; color: #0f5132;"></i>
                                        </div>
                                        <h4
                                            style="font-weight: bold; margin: 0; color: black; font-size: 15px; line-height: 1.2;">
                                            Libre inversión</h4>
                                    </div>
                                    <p
                                        style="text-align: justify; color: #555; font-size: 13px; min-height: 100px; line-height: 1.5;">
                                        Préstamo de dinero a corto plazo con cuotas fijas en pesos, que te permitirá
                                        financiar gastos o proyectos para tu inmueble.
                                    </p>
                                    <a href="javascript:void(0)" class="text-muted"
                                        style="border: 1px solid #ccc; padding: 8px 12px; display: inline-block; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; cursor: default; color: #999;">
                                        Próximamente &nbsp; >
                                    </a>
                                </div>
                            </div>
                        </section>
                        <!-- FIN SECCIÓN TIPOS DE CRÉDITO -->
                    </div>
                </div>
            </div>
            @include('theme.frontoffice.layouts.includes.our-services')
            @include('theme.frontoffice.layouts.includes.properties-map')
            @include('theme.frontoffice.layouts.includes.testimonials')
            @include('theme.frontoffice.layouts.includes.advertisements')
            <script async
                src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
                crossorigin="anonymous"></script>
            <ins class="adsbygoogle" style="display:block" data-ad-format="fluid" data-ad-layout-key="-86+eo+0+2-1"
                data-ad-client="ca-pub-2525109382075091" data-ad-slot="6681435050"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
            {{--
            @include('theme.frontoffice.layouts.includes.partners')
            @include('theme.frontoffice.layouts.includes.builders') --}}
        </div>
        @include('theme.frontoffice.layouts.includes.page-footer')
        @include('theme.frontoffice.layouts.includes.intro')
        @include('theme.frontoffice.layouts.includes.foot')
        <script>
            $(window).on('load', function () {
                setTimeout(function () {
                    $('#introModal').modal('show');
                }, 500);
            });
        </script>
    </div>
    <div id="overlay"></div>
</body>

</html>