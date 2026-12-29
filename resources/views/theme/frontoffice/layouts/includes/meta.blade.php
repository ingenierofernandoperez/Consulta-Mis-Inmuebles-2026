@php
    $seoTitle = trim($__env->yieldContent('title')) ?: config('app.name', 'Inmobiliaria en Ibagué: Arriendos, Ventas y Avalúos | Consulta Mis Inmuebles');
    $seoDesc = trim($__env->yieldContent('meta_description')) ?: '¿Buscas o tienes un inmueble en Ibagué y el Tolima? Somos tu agencia inmobiliaria experta en arriendos seguros, ventas rápidas, 10 simuladores Colombia 2026, Academia de Cursos P.H., Directorio Nacional de Entidades y avalúos certificados R.A.A. / A.N.A.';
    $seoKeywords = trim($__env->yieldContent('meta_keywords')) ?: 'inmobiliaria Ibagué, inmuebles en arriendo Ibagué, inmuebles en venta Ibagué, casas en arriendo Tolima, apartamentos en venta Ibagué, avalúos certificados RAA Colombia, propiedad horizontal Ley 675, cursos inmobiliarios Colombia, directorio notarías curadurías Colombia, simulador crédito hipotecario 2026, simulador gastos notariales, Consulta Mis Inmuebles';
    $seoRobots = trim($__env->yieldContent('meta_robots')) ?: 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
    $seoType = trim($__env->yieldContent('meta_type')) ?: 'website';
    $seoImageRaw = trim($__env->yieldContent('meta_image')) ?: 'https://consultamisinmuebles.com/images/seo/og-home.jpg';
    $seoImage = preg_replace('/^http:\/\//i', 'https://', $seoImageRaw);
    $seoImageAlt = trim($__env->yieldContent('meta_image_alt')) ?: $seoTitle;
    $seoCanonicalRaw = trim($__env->yieldContent('canonical')) ?: preg_replace('/^http:\/\//i', 'https://', url()->current());
    $seoCanonical = preg_replace('/\?.*$/', '', (string) $seoCanonicalRaw);
    $seoDisableAdsense = trim($__env->yieldContent('disable_adsense')) === '1';
    $gscVerifyToken = class_exists(\App\Services\GoogleSearchConsoleService::class)
        ? \App\Services\GoogleSearchConsoleService::getVerificationToken()
        : '';
@endphp
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="description" content="{{ $seoDesc }}"/>
<meta name="keywords" content="{{ $seoKeywords }}"/>
<meta name="robots" content="{{ $seoRobots }}"/>
<meta name="googlebot" content="{{ $seoRobots }}"/>
<meta name="bingbot" content="{{ $seoRobots }}"/>
<meta name="theme-color" content="#1b5e20"/>
<meta name="language" content="es-CO"/>
<meta name="author" content="Consulta Mis Inmuebles S.A.S."/>
<meta name="geo.region" content="CO-TOL"/>
<meta name="geo.placename" content="Ibagué, Tolima, Colombia"/>
<meta name="geo.position" content="4.4389;-75.2322"/>
<meta name="ICBM" content="4.4389, -75.2322"/>
<link rel="canonical" href="{{ $seoCanonical }}"/>
<link rel="alternate" hreflang="es-CO" href="{{ $seoCanonical }}"/>
<link rel="alternate" hreflang="x-default" href="{{ $seoCanonical }}"/>
@if($gscVerifyToken !== '')
<meta name="google-site-verification" content="{{ $gscVerifyToken }}"/>
@endif

{{-- Preconnect / DNS Prefetch para mejorar LCP y TTFB de recursos externos --}}
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/>
<link rel="dns-prefetch" href="//pagead2.googlesyndication.com"/>
<link rel="dns-prefetch" href="//www.googletagmanager.com"/>

{{-- Open Graph / Redes Sociales --}}
<meta property="og:locale" content="es_CO"/>
<meta property="og:type" content="{{ $seoType }}"/>
<meta property="og:site_name" content="Consulta Mis Inmuebles S.A.S."/>
<meta property="og:title" content="{{ $seoTitle }}"/>
<meta property="og:description" content="{{ $seoDesc }}"/>
<meta property="og:url" content="{{ $seoCanonical }}"/>
<meta property="og:image" content="{{ $seoImage }}"/>
<meta property="og:image:secure_url" content="{{ $seoImage }}"/>
<meta property="og:image:alt" content="{{ $seoImageAlt }}"/>
<meta property="og:image:width" content="1200"/>
<meta property="og:image:height" content="630"/>
<meta property="og:image:type" content="image/jpeg"/>

{{-- Twitter / X Cards --}}
<meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:site" content="@InmueblesCMI"/>
<meta name="twitter:creator" content="@InmueblesCMI"/>
<meta name="twitter:title" content="{{ $seoTitle }}"/>
<meta name="twitter:description" content="{{ $seoDesc }}"/>
<meta name="twitter:image" content="{{ $seoImage }}"/>
<meta name="twitter:image:alt" content="{{ $seoImageAlt }}"/>

{{-- Verificaciones de plataforma y AdSense (carga única asíncrona solo en páginas aptas) --}}
<meta property="fb:app_id" content="131647651863800"/>
<meta name="facebook-domain-verification" content="5ql2f8jzq9a1ejxbi2zirqghnfgyaa"/>
<meta name="google-adsense-account" content="ca-pub-2525109382075091"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>

@if(!$seoDisableAdsense)
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091" crossorigin="anonymous"></script>
@endif

{{-- Datos Estructurados Schema.org (RealEstateAgent + WebSite SearchAction) --}}
@php
    $cmiGlobalLdJson = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'RealEstateAgent',
                '@id' => 'https://consultamisinmuebles.com/#organization',
                'name' => 'Consulta Mis Inmuebles S.A.S.',
                'legalName' => 'Consulta Mis Inmuebles S.A.S.',
                'taxID' => '901.575.056-8',
                'url' => 'https://consultamisinmuebles.com/',
                'logo' => 'https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png',
                'image' => 'https://consultamisinmuebles.com/images/seo/og-home.jpg',
                'telephone' => '+573203052255',
                'email' => 'info@consultamisinmuebles.com',
                'priceRange' => '$$',
                'areaServed' => [
                    ['@type' => 'City', 'name' => 'Ibagué'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Tolima'],
                    ['@type' => 'Country', 'name' => 'Colombia'],
                ],
                'knowsAbout' => [
                    'Arrendamiento de vivienda urbana (Ley 820 de 2003)',
                    'Propiedad Horizontal (Ley 675 de 2001)',
                    'Avalúos Certificados R.A.A. / A.N.A. (Ley 1673 de 2013)',
                    'Compraventa y Corretaje Inmobiliario en Colombia',
                    'Capacitaciones y Cursos Inmobiliarios Certificados',
                ],
                'contactPoint' => [
                    [
                        '@type' => 'ContactPoint',
                        'telephone' => '+573203052255',
                        'contactType' => 'customer service',
                        'areaServed' => 'CO',
                        'availableLanguage' => ['es'],
                    ],
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Cra 3 # 8-39 Edificio El Escorial Of. T6, Barrio La Pola',
                    'addressLocality' => 'Ibagué',
                    'addressRegion' => 'Tolima',
                    'addressCountry' => 'CO',
                ],
                'sameAs' => [
                    'https://www.facebook.com/consultamisinmuebles/',
                    'https://www.instagram.com/consultamisinmuebles/',
                    'https://www.youtube.com/@consultamisinmuebles',
                    'https://www.linkedin.com/in/consulta-mis-inmuebles-s-a-s-64a896201',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => 'https://consultamisinmuebles.com/#website',
                'url' => 'https://consultamisinmuebles.com/',
                'name' => 'Consulta Mis Inmuebles S.A.S.',
                'inLanguage' => 'es-CO',
                'publisher' => ['@id' => 'https://consultamisinmuebles.com/#organization'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => 'https://consultamisinmuebles.com/consulta-de-inmuebles?search={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($cmiGlobalLdJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@yield('meta')
