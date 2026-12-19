@php
    $cardDefaultPhoto = url('properties/images/main_photo/image_default.png');
    $cardNeighborhood = method_exists($inmueble, 'resolvedNeighborhood')
        ? $inmueble->resolvedNeighborhood()
        : $inmueble->neighborhood;

    $cardNeighborhoodName = trim((string) optional($cardNeighborhood)->neighborhood_name);
    $cardCityName = trim((string) optional($inmueble->city)->city_name);
    $cardStateName = trim((string) optional($inmueble->state)->state_name);

    $cardLocation = implode(', ', array_filter([
        $cardNeighborhoodName,
        $cardCityName,
        $cardStateName,
    ]));

    $cardCurrency = optional($inmueble->currency)->symbol ?: '$';
    $cardAreaSymbol = optional($inmueble->type_area)->symbol ?: 'm²';

    $cardRental = (float) ($inmueble->rental_price ?? 0);
    $cardSale = (float) ($inmueble->sale_price ?? 0);
    $cardRentalOld = (float) ($inmueble->rental_price_old ?? 0);
    $cardSaleOld = (float) ($inmueble->sale_price_old ?? 0);
    $cardMode = $priceMode ?? 'auto';
    $cardIsDual = method_exists($inmueble, 'isDualOperation') && $inmueble->isDualOperation();
    $cardIsRentalOp = method_exists($inmueble, 'isRentalOperation') ? $inmueble->isRentalOperation() : ((int) ($inmueble->status_id ?? 0) === 1);
    $cardIsSaleOp = method_exists($inmueble, 'isSaleOperation') ? $inmueble->isSaleOperation() : ((int) ($inmueble->status_id ?? 0) === 2);
    $cardSecondaryPriceText = '';
    $cardDualBadgeText = '';

    if ($cardMode === 'sale' && $cardSale > 0) {
        $cardPriceText = $cardCurrency . $inmueble->money_sale_price();
        $cardPriceNumeric = $cardSale;
        $cardOldPriceText = $cardSaleOld > 0 ? ($cardCurrency . $inmueble->money_sale_price_old()) : '';
        if ($cardIsDual && $cardRental > 0) {
            $cardSecondaryPriceText = 'Arr: ' . $cardCurrency . $inmueble->money_rental_price() . '/mes';
            $cardDualBadgeText = 'También Arriendo';
        }
    } elseif ($cardMode === 'rental' && $cardRental > 0) {
        $cardPriceText = $cardCurrency . $inmueble->money_rental_price() . '/mes';
        $cardPriceNumeric = $cardRental;
        $cardOldPriceText = $cardRentalOld > 0 ? ($cardCurrency . $inmueble->money_rental_price_old() . '/mes') : '';
        if ($cardIsDual && $cardSale > 0) {
            $cardSecondaryPriceText = 'Venta: ' . $cardCurrency . $inmueble->money_sale_price();
            $cardDualBadgeText = 'También Venta';
        }
    } elseif ($cardIsDual && $cardSale > 0 && $cardRental > 0) {
        $cardPriceText = 'Venta: ' . $cardCurrency . $inmueble->money_sale_price();
        $cardSecondaryPriceText = 'Arriendo: ' . $cardCurrency . $inmueble->money_rental_price() . '/mes';
        $cardPriceNumeric = $cardSale;
        $cardOldPriceText = $cardSaleOld > 0 ? ($cardCurrency . $inmueble->money_sale_price_old()) : '';
        $cardDualBadgeText = 'Venta y Arriendo';
    } elseif ($cardRental > 0 && ($cardIsRentalOp || $cardSale <= 0)) {
        $cardPriceText = $cardCurrency . $inmueble->money_rental_price() . '/mes';
        $cardPriceNumeric = $cardRental;
        $cardOldPriceText = $cardRentalOld > 0 ? ($cardCurrency . $inmueble->money_rental_price_old() . '/mes') : '';
    } elseif ($cardSale > 0) {
        $cardPriceText = $cardCurrency . $inmueble->money_sale_price();
        $cardPriceNumeric = $cardSale;
        $cardOldPriceText = $cardSaleOld > 0 ? ($cardCurrency . $inmueble->money_sale_price_old()) : '';
    } else {
        $cardPriceText = 'Consultar';
        $cardPriceNumeric = 0;
        $cardOldPriceText = '';
    }

    $cardHasDrop = $cardOldPriceText !== '';
    $cardStatusName = trim((string) optional($inmueble->status)->name);
    $cardCategoryName = trim((string) optional($inmueble->category)->name);
    $cardHeading = trim($cardStatusName . ' ' . $cardCategoryName) ?: ($inmueble->title ?: 'Inmueble Disponible');

    $cardImg = !empty($inmueble->main_photo)
        ? url('properties/photos/' . $inmueble->code . '/main/' . $inmueble->main_photo)
        : $cardDefaultPhoto;

    $cardAreaNum = (float) ($inmueble->total_area ?? 0);
    $cardAreaDisplay = $cardAreaNum > 0
        ? (fmod($cardAreaNum, 1.0) == 0.0 ? number_format($cardAreaNum, 0, ',', '.') : rtrim(rtrim(number_format($cardAreaNum, 2, ',', '.'), '0'), ','))
        : '-';

    $cardTimestamp = $inmueble->created_at ? $inmueble->created_at->timestamp : (int) ($inmueble->id ?? 0);
    $cardSearchBlob = mb_strtolower(trim(implode(' ', [
        $inmueble->code ?? '',
        $inmueble->title ?? '',
        $cardHeading,
        $cardLocation,
        $cardCategoryName,
        $cardStatusName,
        $inmueble->address ?? '',
    ])), 'UTF-8');

    $cardExtraClass = trim((string) ($extraClass ?? ''));
@endphp

<article class="cmi-pcard {{ $cardExtraClass }}"
    data-category-id="{{ $inmueble->category_id ?? '' }}"
    data-category-name="{{ mb_strtolower($cardCategoryName, 'UTF-8') }}"
    data-city-code="{{ $inmueble->city_code ?? '' }}"
    data-city-name="{{ mb_strtolower($cardCityName, 'UTF-8') }}"
    data-status-id="{{ $inmueble->status_id ?? '' }}"
    data-price="{{ $cardPriceNumeric }}"
    data-area="{{ $cardAreaNum }}"
    data-date="{{ $cardTimestamp }}"
    data-search="{{ $cardSearchBlob }}">
    <a class="cmi-pcard-link" href="{{ url('detalle-de-inmueble', $inmueble) }}" target="_self" rel="follow"
        title="{{ ($inmueble->code ? '[' . $inmueble->code . '] ' : '') . ($inmueble->title ?: $cardHeading) }}">
        <div class="cmi-pcard-img-wrap">
            @if ($cardHasDrop)
                <span class="cmi-pcard-ribbon">Rebajado</span>
            @endif
            @if ($cardDualBadgeText !== '')
                <span class="cmi-pcard-ribbon-dual"><i class="fa fa-exchange"></i> {{ $cardDualBadgeText }}</span>
            @endif
            <img src="{{ $cardImg }}"
                loading="lazy"
                decoding="async"
                onerror="this.onerror=null;this.src='{{ $cardDefaultPhoto }}';"
                alt="{{ ($inmueble->title ?: $cardHeading) . ' | ' . config('app.name') }}" />
            <div class="cmi-pcard-price-stack">
                @if ($cardHasDrop)
                    <span class="cmi-pcard-old-price">{{ $cardOldPriceText }}</span>
                @endif
                <span class="cmi-pcard-price">{{ $cardPriceText }}</span>
                @if ($cardSecondaryPriceText !== '')
                    <span class="cmi-pcard-price-secondary">{{ $cardSecondaryPriceText }}</span>
                @endif
            </div>
        </div>
        <div class="cmi-pcard-body">
            <h4 class="cmi-pcard-title">{{ $cardHeading }}</h4>
            <div class="cmi-pcard-loc" title="{{ $cardLocation ?: 'Colombia' }}">
                <i class="fa fa-map-marker"></i>{{ $cardLocation ?: 'Colombia' }}
            </div>
            <div class="cmi-pcard-specs">
                <span title="Área total"><i class="fa fa-expand"></i> {{ $cardAreaDisplay }}{{ $cardAreaSymbol }}</span>
                <span title="Habitaciones"><i class="fa fa-bed"></i> {{ (int) ($inmueble->bedrooms ?? 0) }}</span>
                <span title="Baños"><i class="fa fa-tint"></i> {{ (int) ($inmueble->bathrooms ?? 0) }}</span>
                <span title="Garajes"><i class="fa fa-car"></i> {{ (int) ($inmueble->garages ?? 0) }}</span>
            </div>
        </div>
    </a>
</article>
