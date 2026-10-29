<aside id="featured-properties">
    <header><h3 class="green-text">Inmuebles Destacados</h3></header>
    @foreach ($featuredProperties as $inmueble)
        @if($inmueble->active === 'Si')
        <div class="property small">
            <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow">
                <div class="property-image">
                    <img src="{{ url('properties/photos/'.$inmueble->code.'/'.'main/'.$inmueble->main_photo) }}" alt="{{ $inmueble->title.' | '.config('app.name') }}" class="image-popup image-responsive img-responsive" style="width:100% !important; height:auto !important;" />
                </div>
            </a>
            <div class="info">
                <a href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow"><h4>{{ $inmueble->code.', '.$inmueble->status->name.' '.$inmueble->category->name }}</h4></a>
                <figure>{{ 'en '.$inmueble->city->city_name.', '.$inmueble->state->state_name.'/'.$inmueble->country->country_name }}</figure>
                <div class="tag price">{{ (($inmueble->rental_price != 0)? '$'.$inmueble->money_rental_price() : '$'.$inmueble->money_sale_price()) }}</div>
            </div>
        </div>
        @endif
    @endforeach
</aside>
