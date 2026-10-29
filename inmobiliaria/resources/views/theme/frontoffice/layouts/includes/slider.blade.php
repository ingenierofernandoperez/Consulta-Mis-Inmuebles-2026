<div id="slider" class="loading" style="width:100%; height:1253px !important; margin-bottom:-110px; margin-top:auto;">
    <div id="loading-icon">
        <i class="fa fa-cog fa-spin"></i>
    </div>
    <div class="owl-carousel homepage-slider carousel-full-width">
         {{--@foreach ($banners as $banner)
            <div class="slide">
                <div class="container">
                    <div class="overlay">
                        <div class="info">
                            <div class="tag price">{{ $banner->name }}</div>
                            <h3>{{ $banner->subtitle }}</h3>
                            <figure>{{ $banner->description }}</figure>
                        </div>
                        <a href="{{ url($banner->link) }}" class="link-arrow">Ver Publicidad</a>
                    </div>
                </div>
                <img class="image-responsive" src="{{ url('images/banners/long_banner/'.$banner->long_banner) }}"  alt="{{ $banner->name.' - '.config('app.name') }}" />
            </div>
        @endforeach--}}
       @foreach ($properties as $property)
            <div class="slide">
                <div class="container">
                    <div class="overlay">
                        <div class="info">
                            <div class="tag price">{{ (($property->rental_price != 0)? '$'.$property->money_rental_price() : '$'.$property->money_sale_price()) }}</div>
                            <h3>{{ $property->status->name.' '.$property->category->name }}</h3>
                            <figure>{{ 'en el Barrio '.$property->neighborhood->neighborhood_name.' '.$property->city->city_name.', '.$property->state->state_name.' - '.$property->country->country_name }}</figure>
                        </div>
                        <a href="{{ url('detalle-de-inmueble', $property) }}" class="link-arrow">Ver Inmueble</a>
                    </div>
                </div>
                <img class="image-responsive" src="{{ url('properties/photos/'.$property->code.'/'.'main/'.$property->main_photo) }}"  alt="{{ $property->title.' - '.config('app.name') }}" />
            </div>
        @endforeach
    </div>
</div>
