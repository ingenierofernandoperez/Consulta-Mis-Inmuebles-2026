@php
    $postAuthorModel = method_exists($noticia, 'resolvedAuthor') ? $noticia->resolvedAuthor() : $noticia->author;
    $postAuthor = optional($postAuthorModel)->fullname ?: config('app.name');
    $postAuthorFirst = explode(' ', trim($postAuthor))[0] ?: 'Redacción';
    $postAuthorPhoto = !empty(optional($postAuthorModel)->photo)
        ? asset('images/users/photos/' . $postAuthorModel->photo)
        : asset('images/users/photos/photo_default.jpg');
    $postCat = optional($noticia->category_post)->name ?: 'Noticias';
    $postMetaDesc = \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode(trim(($noticia->subtitle ?? '') . ' ' . ($noticia->extract ?? ''))))), 160);
    $postMainRel = !empty($noticia->image) ? ('posts/images/' . $noticia->id . '/main/' . $noticia->image) : null;
    $postMainImg = $postMainRel
        ? preg_replace('/^http:\/\//i', 'https://', url($postMainRel))
        : 'https://consultamisinmuebles.com/images/seo/og-noticias.jpg';
    $postOgImg = ($postMainRel && is_file(public_path($postMainRel)))
        ? preg_replace('/^http:\/\//i', 'https://', url($postMainRel))
        : 'https://consultamisinmuebles.com/images/seo/og-noticias.jpg';
    $otherGallery = glob(public_path('posts/images/' . $noticia->id . '/others/*')) ?: [];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ $noticia->title . ' - ' . config('app.name') }}</title>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $postMetaDesc }}"/>
    <meta name="keywords" content="{{ $postCat }}, {{ $noticia->title }}, noticias inmobiliarias Colombia 2026, Ibagué, Tolima, Consulta Mis Inmuebles"/>
    <meta name="author" content="{{ $postAuthor }}"/>
    <meta name="robots" content="all, index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta name="language" content="es-CO"/>
    <meta property="fb:app_id" content="131647651863800"/>
    <meta property="og:locale" content="es_CO"/>
    <meta property="og:type" content="article"/>
    <meta property="og:site_name" content="{{ config('app.name') }}"/>
    <meta property="og:title" content="{{ $noticia->title }}"/>
    <meta property="og:description" content="{{ $postMetaDesc }}"/>
    <meta property="og:url" content="{{ preg_replace('/^http:\/\//i', 'https://', url('detalle-de-noticia', $noticia)) }}"/>
    <meta property="og:image" content="{{ $postOgImg }}"/>
    <meta property="og:image:secure_url" content="{{ $postOgImg }}"/>
    <meta property="og:image:alt" content="{{ $noticia->title }} — {{ $postCat }}"/>
    <meta property="og:image:width" content="1200"/>
    <meta property="og:image:height" content="630"/>
    <meta property="article:author" content="{{ $postAuthor }}"/>
    <meta property="article:published_time" content="{{ $noticia->created_at }}"/>
    <meta name="theme-color" content="#1b5e20"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:site" content="@InmueblesCMI"/>
    <meta name="twitter:title" content="{{ $noticia->title }}"/>
    <meta name="twitter:description" content="{{ $postMetaDesc }}"/>
    <meta name="twitter:image" content="{{ $postOgImg }}"/>
    <meta name="twitter:image:alt" content="{{ $noticia->title }}"/>
    <link rel="canonical" href="{{ preg_replace('/^http:\/\//i', 'https://', url('detalle-de-noticia', $noticia)) }}"/>
    <meta name="google-adsense-account" content="ca-pub-2525109382075091"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin/>
    <link rel="dns-prefetch" href="//pagead2.googlesyndication.com"/>
    <link rel="dns-prefetch" href="//www.googletagmanager.com"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091" crossorigin="anonymous"></script>
    @php
        $newsCanonical = preg_replace('/^http:\/\//i', 'https://', url('detalle-de-noticia', $noticia));
        $newsSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'NewsArticle',
                    'headline' => (string) $noticia->title,
                    'description' => (string) $postMetaDesc,
                    'image' => [$postMainImg],
                    'datePublished' => optional($noticia->created_at)->toIso8601String(),
                    'dateModified' => optional($noticia->updated_at ?? $noticia->created_at)->toIso8601String(),
                    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $newsCanonical],
                    'author' => ['@type' => 'Person', 'name' => (string) $postAuthor],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Consulta Mis Inmuebles S.A.S.',
                        'logo' => [
                            '@type' => 'ImageObject',
                            'url' => 'https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png',
                        ],
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => 'https://consultamisinmuebles.com/'],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Noticias', 'item' => 'https://consultamisinmuebles.com/noticias'],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => (string) $noticia->title, 'item' => $newsCanonical],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($newsSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @include('theme.frontoffice.layouts.includes.head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
</head>
<body class="page-sub-page page-blog-detail cmi-fullwidth-page" id="page-top">
<div class="wrapper">
    <div class="navigation">
        <div class="secondary-navigation" style="background-color: #000000;">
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

    <div id="page-content">
        <div class="cmi-mod-page">
            <section class="cmi-mod-hero">
                <div class="cmi-fluid">
                    <div class="cmi-mod-hero-inner">
                        <div style="max-width:960px;">
                            <nav class="cmi-mod-crumb">
                                <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                                <span>/</span>
                                <a href="{{ route('frontoffice.noticias.index') }}">Noticias</a>
                                <span>/</span>
                                <span>{{ $postCat }}</span>
                            </nav>
                            <h1>{{ $noticia->title }}</h1>
                            @if(!empty($noticia->subtitle))
                                <p class="cmi-mod-hero-sub">{{ $noticia->subtitle }}</p>
                            @endif
                            <div style="display:flex;flex-wrap:wrap;gap:14px;margin-top:12px;font-size:13px;color:rgba(255,255,255,0.88);font-weight:600;">
                                <span><i class="fa fa-user" style="color:#86efac;"></i> {{ $postAuthorFirst }}</span>
                                <span><i class="fa fa-calendar" style="color:#86efac;"></i> {{ method_exists($noticia, 'createdData') ? $noticia->createdData() : '' }}</span>
                                <span><i class="fa fa-eye" style="color:#86efac;"></i> {{ $noticia->views ?? 0 }} Vistas</span>
                                <span><i class="fa fa-folder-open-o" style="color:#86efac;"></i> {{ $postCat }}</span>
                            </div>
                        </div>
                        <div class="cmi-mod-hero-pills">
                            <a href="javascript:void(0)" onclick="display()" class="cmi-hero-chip"><i class="fa fa-print"></i> Imprimir</a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode('*' . $noticia->title . "*\n\n" . url('detalle-de-noticia', $noticia)) }}" target="_blank" rel="noopener noreferrer" class="cmi-hero-chip cmi-hero-chip-wa">
                                <i class="fa fa-whatsapp"></i> Compartir
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="cmi-mod-body">
                <div class="cmi-fluid">
                    <div class="cmi-mod-layout">
                        <div>
                            {{-- Cuerpo del Artículo --}}
                            <article class="cmi-surface">
                                <div style="border-radius:12px;overflow:hidden;margin-bottom:22px;background:#0f172a;">
                                    <img src="{{ $postMainImg }}" alt="{{ $noticia->title }}"
                                        fetchpriority="high" decoding="async"
                                        onerror="this.onerror=null;this.src='{{ url('properties/images/main_photo/image_default.png') }}';"
                                        style="width:100%;max-height:480px;object-fit:cover;display:block;">
                                </div>

                                <div class="cmi-richtext">
                                    {!! $noticia->description !!}
                                </div>

                                @if(!empty($noticia->source) || !empty($noticia->link))
                                    <div style="margin-top:24px;padding:14px 16px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                                        <span style="font-size:13px;font-weight:700;color:#475569;"><i class="fa fa-bookmark-o" style="color:#1b5e20;"></i> Fuente de información:</span>
                                        @if(!empty($noticia->link))
                                            <a href="{{ $noticia->link }}" target="_blank" rel="noopener noreferrer" style="font-size:13px;font-weight:800;color:#1b5e20;">
                                                {{ $noticia->source ?: $noticia->link }} <i class="fa fa-external-link"></i>
                                            </a>
                                        @else
                                            <strong style="font-size:13px;color:#0f172a;">{{ $noticia->source }}</strong>
                                        @endif
                                    </div>
                                @endif

                                @if(!is_null($noticia->audio))
                                    <div style="margin-top:22px;padding-top:18px;border-top:1px solid #e2e8f0;">
                                        <h3 style="margin:0 0 10px;font-size:16px;font-weight:800;color:#1b5e20;"><i class="fa fa-headphones"></i> Audio o Podcast</h3>
                                        <iframe width="100%" height="166" scrolling="no" frameborder="no" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/71654970&amp;color=ff5500&amp;auto_play=false&amp;hide_related=false&amp;show_artwork=true&amp;show_comments=true&amp;show_user=true&amp;show_reposts=false"></iframe>
                                    </div>
                                @endif
                            </article>

                            {{-- Galería de imágenes si existen --}}
                            @if(count($otherGallery) > 0)
                                <section class="cmi-surface">
                                    <div class="cmi-surface-head">
                                        <h3><i class="fa fa-picture-o"></i> Galería de Imágenes</h3>
                                    </div>
                                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;">
                                        @foreach($otherGallery as $imgFile)
                                            @php $imgUrl = asset('posts/images/' . $noticia->id . '/others/' . basename($imgFile)); @endphp
                                            <a href="{{ $imgUrl }}" target="_blank" style="display:block;border-radius:10px;overflow:hidden;border:1px solid #e2e8f0;">
                                                <img src="{{ $imgUrl }}" alt="{{ $noticia->title }}" loading="lazy" style="width:100%;height:165px;object-fit:cover;display:block;">
                                            </a>
                                        @endforeach
                                    </div>
                                </section>
                            @endif

                            {{-- Banner AdSense editorial limpio entre artículo y autor --}}
                            @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'in-article', 'margin' => '0 0 22px'])

                            {{-- Autor --}}
                            <section class="cmi-surface">
                                <div class="cmi-surface-head">
                                    <h3><i class="fa fa-user-circle"></i> Acerca {{ (int) optional($postAuthorModel)->gender_id === 2 ? 'de la Autora' : 'del Autor' }}</h3>
                                </div>
                                <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
                                    <img src="{{ $postAuthorPhoto }}" alt="{{ $postAuthor }}"
                                        onerror="this.onerror=null;this.src='{{ asset('images/users/photos/photo_default.jpg') }}';"
                                        style="width:84px;height:84px;border-radius:50%;object-fit:cover;border:3px solid #6eb04f;flex-shrink:0;">
                                    <div style="flex:1 1 240px;">
                                        <strong style="display:block;font-size:17px;color:#0f172a;margin-bottom:4px;">{{ $postAuthor }}</strong>
                                        <p style="margin:0;font-size:13.5px;color:#475569;line-height:1.55;">
                                            {{ optional($postAuthorModel)->description ?: 'Equipo editorial e inmobiliario de Consulta Mis Inmuebles S.A.S.' }}
                                        </p>
                                    </div>
                                </div>
                            </section>

                            {{-- Comentarios Facebook --}}
                            <section class="cmi-surface">
                                <div class="cmi-surface-head">
                                    <h3><i class="fa fa-comments-o"></i> Comentarios</h3>
                                </div>
                                <div class="fb-comments" data-href="{{ url('detalle-de-noticia', $noticia) }}" data-width="100%" data-numposts="5"></div>
                            </section>
                        </div>

                        <aside>
                            @include('theme.frontoffice.layouts.includes.module-sidebar', [
                                'showSearch' => false,
                                'waText' => 'Hola Consulta Mis Inmuebles, leí el artículo "' . $noticia->title . '" y deseo más información.',
                            ])
                        </aside>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('theme.frontoffice.layouts.includes.page-footer')
</div>
@include('theme.frontoffice.layouts.includes.foot')
<script type="text/javascript">
    function display() {
        window.print();
    }
</script>
</body>
</html>
