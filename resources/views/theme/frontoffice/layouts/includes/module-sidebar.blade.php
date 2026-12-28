@php
    $showSearch = !empty($showSearch) && isset($categories) && isset($status);
    $waText = $waText ?? 'Hola Consulta Mis Inmuebles, necesito asesoría inmobiliaria.';
    $defaultPhoto = url('properties/images/main_photo/image_default.png');
@endphp

<aside class="cmi-mod-sidebar">
    @if($showSearch)
        <div class="cmi-side-box">
            <h3><i class="fa fa-search"></i> Consulta de Inmuebles</h3>
            <form role="form" id="form-sidebar" action="{{ route('frontoffice.consulta-de-inmuebles.search') }}" method="GET" class="cmi-form-modern">
                <div class="form-group">
                    <label for="side_search_kw">Código o Palabra Clave</label>
                    <input type="text" id="side_search_kw" name="search" class="form-control" placeholder="Ej: 00125, Salado, Casa...">
                </div>
                <div class="form-group cmi-select-wrap">
                    <label for="side_status_id">Operación</label>
                    <select id="side_status_id" name="status_id" class="form-control cmi-native-select">
                        <option value="">Arriendo o Venta</option>
                        @foreach ($status as $statu)
                            <option value="{{ $statu->id }}">{{ $statu->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group cmi-select-wrap">
                    <label for="side_category_id">Categoría</label>
                    <select id="side_category_id" name="category_id" class="form-control cmi-native-select">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group cmi-select-wrap">
                    <label for="side_state_id">Departamento</label>
                    <select id="side_state_id" name="state_id" class="form-control cmi-native-select"
                        data-placeholder="Todos los departamentos">
                        <option value="">Todos los departamentos</option>
                        @foreach ($states ?? [] as $state)
                            <option value="{{ $state->state_code }}">{{ $state->state_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group cmi-select-wrap">
                    <label for="side_city_id">Ciudad</label>
                    <select id="side_city_id" name="city_id" class="form-control cmi-native-select"
                        data-placeholder-empty="Selecciona un departamento..."
                        data-placeholder-loaded="Todas las ciudades">
                        <option value="">Selecciona un departamento...</option>
                    </select>
                </div>
                @if(isset($stratums) && count($stratums) > 0)
                    <div class="form-group cmi-select-wrap">
                        <label for="side_stratum_id">Estrato</label>
                        <select id="side_stratum_id" name="stratum_id" class="form-control cmi-native-select">
                            <option value="">Cualquier estrato</option>
                            @foreach ($stratums as $stratum)
                                <option value="{{ $stratum->id }}">{{ $stratum->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <button type="submit" class="cmi-btn-emerald" style="width:100%;">
                    <i class="fa fa-search"></i> Consultar Inmuebles
                </button>
            </form>
        </div>
    @endif

    <div class="cmi-side-wa">
        <div style="width:46px;height:46px;border-radius:50%;background:#25d366;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:22px;">
            <i class="fa fa-whatsapp"></i>
        </div>
        <h4>¿Necesitas asesoría inmediata?</h4>
        <p>Escríbenos directamente y nuestro equipo comercial te responderá en minutos.</p>
        <a href="https://wa.me/573203052255?text={{ rawurlencode($waText) }}" target="_blank" rel="noopener noreferrer">
            <i class="fa fa-whatsapp"></i> +57 320 305 2255
        </a>
    </div>

    @if(isset($featuredProperties) && $featuredProperties->isNotEmpty())
        <div class="cmi-side-box">
            <h3><i class="fa fa-star"></i> Inmuebles Destacados</h3>
            <div class="cmi-mini-list">
                @foreach($featuredProperties->where('active', 'Si')->take(4) as $feat)
                    @php
                        $fImg = !empty($feat->main_photo)
                            ? url('properties/photos/' . $feat->code . '/main/' . $feat->main_photo)
                            : $defaultPhoto;
                        $fCur = optional($feat->currency)->symbol ?: '$';
                        $fPrice = method_exists($feat, 'formattedPriceSummary')
                            ? $feat->formattedPriceSummary('auto', $fCur)
                            : (((float) ($feat->rental_price ?? 0) > 0) ? ($fCur . $feat->money_rental_price() . '/mes') : (((float) ($feat->sale_price ?? 0) > 0) ? ($fCur . $feat->money_sale_price()) : 'Consultar'));
                        $fTitle = trim((optional($feat->status)->name ?? '') . ' ' . (optional($feat->category)->name ?? '')) ?: ($feat->title ?: 'Inmueble');
                        $fCity = implode(', ', array_filter([
                            optional($feat->city)->city_name,
                            optional($feat->state)->state_name,
                        ]));
                    @endphp
                    <a href="{{ url('detalle-de-inmueble', $feat) }}" class="cmi-mini-item">
                        <img src="{{ $fImg }}" loading="lazy"
                            onerror="this.onerror=null;this.src='{{ $defaultPhoto }}';"
                            alt="{{ $fTitle }}">
                        <div style="min-width:0;flex:1 1 auto;">
                            <strong>{{ $fTitle }}</strong>
                            <span><i class="fa fa-map-marker" style="color:#6eb04f;"></i> {{ $fCity ?: 'Colombia' }}</span>
                            <em>{{ $fPrice }}</em>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if(trim($__env->yieldContent('disable_adsense')) !== '1')
        @include('theme.frontoffice.layouts.includes.adsense-slot', ['variant' => 'sidebar', 'margin' => '0 0 20px'])
    @endif

    <div class="cmi-side-box">
        <h3><i class="fa fa-facebook-official"></i> Síguenos en Facebook</h3>
        <div class="fb-page" data-href="https://www.facebook.com/consultamisinmuebles/" data-tabs="timeline"
            data-width="" data-height="360" data-small-header="true" data-adapt-container-width="true"
            data-hide-cover="false" data-show-facepile="true">
            <blockquote cite="https://www.facebook.com/consultamisinmuebles/" class="fb-xfbml-parse-ignore">
                <a href="https://www.facebook.com/consultamisinmuebles/">Consulta Mis Inmuebles</a>
            </blockquote>
        </div>
    </div>
</aside>
