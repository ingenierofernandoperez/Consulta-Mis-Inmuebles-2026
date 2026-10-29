<section id="price-drop" class="block">
    <div class="container">
        <header class="section-title">
            <h2 class="green-text">Inmuebles en Venta</h2>
            {{--<a href="{{ route('inmuebles/destacados') }}" class="link-arrow">Todos Los Inmuebles Destacados</a>--}}
        </header>
        <div class="row">
            @foreach ($sale_properties as $inmueble)
                <div class="col-md-3 col-sm-6">
                    <div class="property">
                        <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow">
                            @if($inmueble->sale_price_old != 0)<figure class="ribbon black-text" style="background-color:gold;">Rebajado</figure>@endif
                            <div class="property-image">
                                <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" alt="{{ $inmueble->title.' - '.config('app.name') }}" class="image-popup image-responsive" style="width:100% !important; height:200px !important;" />
                            </div>
                            <div class="overlay">
                                <div class="info">
                                    @if($inmueble->sale_price_old != 0)
                                        <div class="tag price" style="background-color: #333;"><strike>{{ (($inmueble->rental_price_old != 0)? '$'.$inmueble->money_rental_price_old() : '$'.$inmueble->money_sale_price_old()) }}</strike></div>
                                    @endif
                                    <div class="tag price">{{ (($inmueble->rental_price != 0)? '$'.$inmueble->money_rental_price() : '$'.$inmueble->money_sale_price()) }}</div>
                                    <h3>{{ $inmueble->status->name.' '.$inmueble->category->name }}</h3>
                                    <figure>en {{ $inmueble->neighborhood->neighborhood_name.' de '.$inmueble->state->state_name.', '.$inmueble->city->city_name }}</figure>
                                </div>
                                <ul class="additional-info">
                                    <li>
                                        <header>Área:</header>
                                        <figure>{{ $inmueble->total_area }}m<sup>2</sup></figure>
                                    </li>
                                    <li>
                                        <header>Cuartos:</header>
                                        <figure>{{ $inmueble->bedrooms }}</figure>
                                    </li>
                                    <li>
                                        <header>Baños:</header>
                                        <figure>{{ $inmueble->bathrooms }}</figure>
                                    </li>
                                    <li>
                                        <header>Garajes:</header>
                                        <figure>{{ $inmueble->garages }}</figure>
                                    </li>
                                </ul>
                            </div>
                        </a>
                    </div>
                    <br />
                </div>
            @endforeach
        </div>
       {{-- @if(!isset($renta_properties))--}}
            <header class="section-title">
                <h2 class="green-text">Inmuebles en Arriendo</h2>
                {{--<a href="{{ route('inmuebles/destacados') }}" class="link-arrow">Todos Los Inmuebles Destacados</a>--}}
            </header>
            <div class="row">
                @foreach ($renta_properties as $inmueble)
                    <div class="col-md-3 col-sm-6">
                        <div class="property">
                            <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow">
                                @if($inmueble->rental_price_old != 0)<figure class="ribbon black-text" style="background-color:gold;">Rebajado</figure>@endif
                                <div class="property-image">
                                    @if($inmueble->rental_price_old != 0 || $inmueble->sale_price_old != 0)<figure class="ribbon black-text" style="background-color:gold;">Rebajado</figure>@endif
                                    <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" alt="{{ $inmueble->title.' - '.config('app.name') }}" class="image-popup image-responsive" style="width:100% !important; height:200px !important;" />
                                </div>
                                <div class="overlay">
                                    <div class="info">
                                        @if($inmueble->rental_price_old || $inmueble->sale_price_old)
                                        <div class="tag price" style="background-color: #333;"><strike>{{ (($inmueble->rental_price_old != 0)? '$'.$inmueble->money_rental_price_old() : '$'.$inmueble->money_sale_price_old()) }}</strike></div>
                                        @endif
                                        @if($inmueble->rental_price_range != 0 && $inmueble->furnished == 'Si' && $inmueble->rental_price != 0)
                                        <div class="tag price">{{ '$'.$inmueble->money_rental_price_range() }}</div>
                                    @endif
                                        <div class="tag price">{{ (($inmueble->rental_price != 0)? '$'.$inmueble->money_rental_price() : '$'.$inmueble->money_sale_price()) }}</div>
                                        <h3>{{ $inmueble->status->name.' '.$inmueble->category->name }}</h3>
                                        <figure>en {{ $inmueble->neighborhood->neighborhood_name.' de '.$inmueble->state->state_name.', '.$inmueble->city->city_name }}</figure>
                                    </div>
                                    <ul class="additional-info">
                                        <li>
                                            <header>Área:</header>
                                            <figure>{{ $inmueble->total_area }}m<sup>2</sup></figure>
                                        </li>
                                        <li>
                                            <header>Cuartos:</header>
                                            <figure>{{ $inmueble->bedrooms }}</figure>
                                        </li>
                                        <li>
                                            <header>Baños:</header>
                                            <figure>{{ $inmueble->bathrooms }}</figure>
                                        </li>
                                        <li>
                                            <header>Garajes:</header>
                                            <figure>{{ $inmueble->garages }}</figure>
                                        </li>
                                    </ul>
                                </div>
                            </a>
                        </div>
                        <br />
                    </div>
                @endforeach
            </div>
        {{--@endif--}}
        {{--<div class="row">
                <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2525109382075091"
                crossorigin="anonymous"></script>
            <ins class="adsbygoogle"
                style="display:block"
                data-ad-format="fluid"
                data-ad-layout-key="-7o+dp+2e-4-27"
                data-ad-client="ca-pub-2525109382075091"
                data-ad-slot="4895639462"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
        </div>--}}
    </div>
</section>
