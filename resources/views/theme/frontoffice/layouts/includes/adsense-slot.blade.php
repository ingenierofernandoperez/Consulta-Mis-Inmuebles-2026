@php
    $adVariant = $variant ?? 'horizontal';
    $adClient = 'ca-pub-2525109382075091';
    $adSlot = $slot ?? ($adVariant === 'in-feed' ? '6681435050' : '3384940803');
    $adMargin = $margin ?? ($adVariant === 'sidebar' ? '0 0 20px' : '22px auto');
    $adMaxWidth = $maxWidth ?? ($adVariant === 'sidebar' ? '100%' : '1180px');
@endphp

@once
<style>
    .cmi-adsense-shell {
        width: 100%;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 8px 12px 12px;
        text-align: center;
        overflow: hidden;
        box-sizing: border-box;
    }
    .cmi-adsense-shell.is-transparent {
        background: rgba(248, 250, 252, 0.86);
    }
    .cmi-adsense-tag {
        display: block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 6px;
        line-height: 1;
        user-select: none;
    }
    .cmi-adsense-inner {
        min-height: 100px;
        width: 100%;
        overflow: hidden;
    }
    .cmi-adsense-shell.is-sidebar .cmi-adsense-inner {
        min-height: 220px;
    }
    @media print {
        .cmi-adsense-shell { display: none !important; }
    }
</style>
@endonce

<aside class="cmi-adsense-shell {{ $adVariant === 'sidebar' ? 'is-sidebar' : '' }}"
    style="margin:{{ $adMargin }};max-width:{{ $adMaxWidth }};"
    aria-label="Espacio publicitario">
    <span class="cmi-adsense-tag">Publicidad</span>
    <div class="cmi-adsense-inner">
        @if($adVariant === 'in-article')
            <ins class="adsbygoogle"
                style="display:block;text-align:center;"
                data-ad-layout="in-article"
                data-ad-format="fluid"
                data-ad-client="{{ $adClient }}"
                data-ad-slot="{{ $adSlot }}"></ins>
        @elseif($adVariant === 'in-feed')
            <ins class="adsbygoogle"
                style="display:block;"
                data-ad-format="fluid"
                data-ad-layout-key="-86+eo+0+2-1"
                data-ad-client="{{ $adClient }}"
                data-ad-slot="{{ $adSlot }}"></ins>
        @else
            <ins class="adsbygoogle"
                style="display:block;"
                data-ad-client="{{ $adClient }}"
                data-ad-slot="{{ $adSlot }}"
                data-ad-format="auto"
                data-full-width-responsive="true"></ins>
        @endif
    </div>
    <script>
        try { (window.adsbygoogle = window.adsbygoogle || []).push({}); } catch (e) {}
    </script>
</aside>
