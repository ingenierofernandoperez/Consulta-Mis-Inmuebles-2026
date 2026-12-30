@extends('theme.frontoffice.layouts.template')

@section('title', 'Noticias, Normativa y Blog Inmobiliario 2026 | ' . config('app.name'))
@section('meta_description', 'Actualidad, guías legales 2026 y noticias del sector inmobiliario en Ibagué, Tolima y Colombia: IPC arriendos, tasas hipotecarias, subsidios de vivienda, avalúos y propiedad horizontal.')
@section('meta_keywords', 'noticias inmobiliarias Colombia 2026, blog inmobiliario Ibagué, IPC arriendos 2026, subsidios vivienda Colombia, propiedad horizontal Ley 675, mercado inmobiliario Tolima, Consulta Mis Inmuebles')
@section('meta_image', 'https://consultamisinmuebles.com/images/seo/og-noticias.jpg')
@section('meta_image_alt', 'Noticias y Blog del Sector Inmobiliario — Consulta Mis Inmuebles S.A.S.')

@section('body_class', 'cmi-fullwidth-page')

@section('head')
    @include('theme.frontoffice.layouts.includes.module-pages-styles')
@endsection

@section('content')
<div class="cmi-mod-page">
    <section class="cmi-mod-hero">
        <div class="cmi-fluid">
            <div class="cmi-mod-hero-inner">
                <div>
                    <nav class="cmi-mod-crumb">
                        <a href="{{ url('/') }}"><i class="fa fa-home"></i> Inicio</a>
                        <span>/</span>
                        <span>Noticias</span>
                    </nav>
                    <h1>Noticias e Información Inmobiliaria</h1>
                    <p class="cmi-mod-hero-sub">Actualidad del sector finca raíz, consejos legales, avalúos, arriendos y oportunidades de inversión en Colombia.</p>
                </div>
                <div class="cmi-mod-hero-pills">
                    <a href="{{ route('frontoffice.index.inmuebles-en-arriendo') }}" class="cmi-hero-chip"><i class="fa fa-key"></i> Ver Arriendos</a>
                    <a href="{{ route('frontoffice.index.inmuebles-en-venta') }}" class="cmi-hero-chip"><i class="fa fa-home"></i> Ver Ventas</a>
                </div>
            </div>
        </div>
    </section>

    <section class="cmi-mod-body">
        <div class="cmi-fluid">
            <div class="cmi-mod-layout">
                <div>
                    @if(isset($posts) && count($posts) > 0)
                        @if(method_exists($posts, 'total'))
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:16px;padding:10px 14px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;font-size:13px;color:#475569;font-weight:600;">
                                <span>Mostrando <strong style="color:#0f172a;">{{ $posts->firstItem() }}–{{ $posts->lastItem() }}</strong> de <strong style="color:#1b5e20;">{{ $posts->total() }}</strong> noticias</span>
                                <span>Página <strong style="color:#0f172a;">{{ $posts->currentPage() }}</strong> de {{ $posts->lastPage() }}</span>
                            </div>
                        @endif
                        <div class="cmi-ed-grid">
                            @foreach ($posts as $post)
                                @php
                                    $postImg = !empty($post->image)
                                        ? asset('posts/images/' . $post->id . '/main/' . $post->image)
                                        : url('properties/images/main_photo/image_default.png');
                                    $authorObj = method_exists($post, 'resolvedAuthor') ? $post->resolvedAuthor() : $post->author;
                                    $authorName = optional($authorObj)->fullname ?: config('app.name');
                                    $catName = optional($post->category_post)->name ?: 'Actualidad';
                                    $postDate = $post->created_at ? \Carbon\Carbon::parse($post->created_at)->format('d/m/Y') : '';
                                    $extractText = \Illuminate\Support\Str::limit(trim(strip_tags(html_entity_decode((string) $post->extract))), 165);
                                @endphp
                                <article class="cmi-ed-card">
                                    <a href="{{ url('detalle-de-noticia', $post) }}" class="cmi-ed-media">
                                        <img src="{{ $postImg }}" loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ url('properties/images/main_photo/image_default.png') }}';"
                                            alt="{{ $post->title }}">
                                        <span class="cmi-ed-cat-pill">{{ $catName }}</span>
                                    </a>
                                    <div class="cmi-ed-body">
                                        <div class="cmi-ed-meta">
                                            <span><i class="fa fa-user"></i> {{ $authorName }}</span>
                                            @if($postDate)
                                                <span><i class="fa fa-calendar"></i> {{ $postDate }}</span>
                                            @endif
                                        </div>
                                        <h2 class="cmi-ed-title">
                                            <a href="{{ url('detalle-de-noticia', $post) }}">{{ $post->title }}</a>
                                        </h2>
                                        @if(!empty($post->subtitle))
                                            <p class="cmi-ed-sub">{{ \Illuminate\Support\Str::limit($post->subtitle, 100) }}</p>
                                        @endif
                                        <p class="cmi-ed-excerpt">{{ $extractText }}</p>

                                        @php
                                            $postAttrVal = $post->attribute_posts ?? null;
                                        @endphp
                                        @if ($postAttrVal instanceof \Illuminate\Support\Collection && $postAttrVal->isNotEmpty())
                                            <div class="cmi-ed-tags">
                                                @foreach ($postAttrVal as $attribute_post)
                                                    <span class="cmi-ed-tag">#{{ $attribute_post->name }}</span>
                                                @endforeach
                                            </div>
                                        @elseif (is_array($postAttrVal) && isset($attribute_posts))
                                            <div class="cmi-ed-tags">
                                                @foreach ($attribute_posts as $attribute_post)
                                                    @if (in_array($attribute_post->id, $postAttrVal))
                                                        <span class="cmi-ed-tag">#{{ $attribute_post->name }}</span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="cmi-ed-actions">
                                            <a href="{{ url('detalle-de-noticia', $post) }}" class="cmi-btn-emerald">
                                                Leer artículo <i class="fa fa-arrow-right"></i>
                                            </a>
                                            <a href="https://api.whatsapp.com/send?text={{ urlencode('*' . $post->title . "*\n\n" . strip_tags(html_entity_decode((string) $post->extract)) . "\n\n" . url('detalle-de-noticia', $post)) }}"
                                                target="_blank" rel="noopener noreferrer" class="cmi-btn-wa-soft">
                                                <i class="fa fa-whatsapp"></i> Compartir
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="cmi-mod-pagination">
                            {!! $posts->links('pagination::bootstrap-4') !!}
                        </div>

                        {{-- Banner AdSense horizontal no intrusivo al pie de noticias --}}
                        @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'horizontal', 'margin' => '24px auto 4px'])
                    @else
                        <div class="cmi-empty-state">
                            <i class="fa fa-newspaper-o"></i>
                            <h4>Próximamente nuevas noticias</h4>
                            <p>Muy pronto publicaremos novedades del sector inmobiliario.</p>
                        </div>
                    @endif
                </div>

                @include('theme.frontoffice.layouts.includes.module-sidebar', [
                    'showSearch' => true,
                    'waText' => 'Hola Consulta Mis Inmuebles, leí una noticia en su portal y quiero más información.',
                ])
            </div>
        </div>
    </section>
</div>
@endsection

@section('foot')
<script>
    (function() {
        function restoreSelects() {
            if (!window.jQuery || !jQuery.fn.selectpicker) return;
            jQuery('.cmi-native-select').each(function() {
                var $el = jQuery(this);
                if ($el.data('selectpicker')) { try { $el.selectpicker('destroy'); } catch (e) {} }
            });
        }
        document.addEventListener('DOMContentLoaded', function() { setTimeout(restoreSelects, 60); });
        if (window.jQuery) jQuery(window).on('load', restoreSelects);
    })();
</script>
@endsection
