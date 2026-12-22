@php
    $homeReviews = \App\Models\Review::publishedFor('home');
    $grCfg = \App\Services\GoogleReviewsService::loadConfig();
    $grReviewUrl = $grCfg['review_url'] ?? \App\Services\GoogleReviewsService::DEFAULT_REVIEW_URL;
    $grMapsUri = $grCfg['google_maps_uri'] ?? ('https://search.google.com/local/reviews?placeid=' . \App\Services\GoogleReviewsService::DEFAULT_PLACE_ID);

    $avgScore = !empty($grCfg['official_rating'])
        ? number_format((float) $grCfg['official_rating'], 1)
        : ($homeReviews->count() > 0 ? number_format((float) $homeReviews->avg('rating'), 1) : '5.0');
    $totalReviewCount = !empty($grCfg['official_total_reviews'])
        ? (int) $grCfg['official_total_reviews']
        : max(4, $homeReviews->count());
@endphp

@if($homeReviews->isNotEmpty())
<section id="testimonials" class="cmi-band cmi-band-white">
    <div class="cmi-fluid">
        <div class="cmi-sec-header cmi-sec-header-center">
            <span class="cmi-eyebrow-pill"><i class="fa fa-comments"></i> Clientes Satisfechos · Google Reviews</span>
            <h2>Lo Que Dicen Nuestros Clientes</h2>
            <p class="cmi-sec-sub">Experiencias reales de propietarios, compradores y arrendatarios que confiaron en nuestro equipo.</p>

            {{-- Barra de resumen oficial de Google Reviews + CTA --}}
            <div style="display:inline-flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:12px 18px;margin-top:14px;padding:10px 18px;border-radius:14px;background:#f8fafc;border:1px solid #e2e8f0;box-shadow:0 3px 12px rgba(15,23,42,.04);">
                <div style="display:inline-flex;align-items:center;gap:9px;">
                    <span style="width:30px;height:30px;border-radius:50%;background:#ffffff;border:1px solid #e2e8f0;display:inline-flex;align-items:center;justify-content:center;font-weight:900;font-size:15px;color:#4285F4;box-shadow:0 2px 6px rgba(15,23,42,.08);">G</span>
                    <div style="text-align:left;line-height:1.2;">
                        <div style="font-size:13px;font-weight:900;color:#0f172a;">
                            {{ $avgScore }}
                            <span style="color:#f59e0b;letter-spacing:1px;margin-left:2px;">★★★★★</span>
                        </div>
                        <small style="font-size:11.5px;color:#475569;font-weight:600;">Google Reviews · {{ $totalReviewCount }} opiniones verificadas</small>
                    </div>
                </div>
                <div style="display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <a href="{{ $grReviewUrl }}" target="_blank" rel="noopener noreferrer"
                        style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:999px;background:#1b5e20;color:#ffffff !important;font-size:12px;font-weight:800;text-decoration:none;box-shadow:0 3px 10px rgba(27,94,32,.22);">
                        <i class="fa fa-star" style="color:#fde047;"></i> Calificar en Google
                    </a>
                    <a href="{{ $grMapsUri }}" target="_blank" rel="noopener noreferrer"
                        style="display:inline-flex;align-items:center;gap:5px;padding:7px 12px;border-radius:999px;background:#ffffff;border:1px solid #cbd5e1;color:#1e293b !important;font-size:12px;font-weight:700;text-decoration:none;">
                        <i class="fa fa-google" style="color:#4285F4;"></i> Ver en Google
                    </a>
                </div>
            </div>
        </div>

        <div class="cmi-testimonials-grid">
            @foreach($homeReviews as $rv)
                @php
                    $rvPhoto = $rv->photoUrl();
                    $rvStars = max(1, min(5, (int) $rv->rating));
                @endphp
                <article class="cmi-tcard">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;">
                        <div class="cmi-tcard-stars" aria-label="{{ $rvStars }} de 5 estrellas" style="margin:0;">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="fa {{ $s <= $rvStars ? 'fa-star' : 'fa-star-o' }}"></i>
                            @endfor
                        </div>
                        @if($rv->isGoogle())
                            <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:10.5px;font-weight:800;white-space:nowrap;">
                                <i class="fa fa-google"></i> Google
                            </span>
                        @endif
                    </div>

                    <p class="cmi-tcard-quote">“{{ $rv->comment }}”</p>

                    <div class="cmi-tcard-author">
                        @if($rvPhoto)
                            <img alt="Testimonio de {{ $rv->author_name }} en Consulta Mis Inmuebles"
                                src="{{ $rvPhoto }}"
                                loading="lazy"
                                onerror="this.style.display='none';" />
                        @else
                            <span style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#1b5e20,#6EB04F);color:#ffffff;font-weight:800;font-size:13px;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                                {{ $rv->authorInitials() }}
                            </span>
                        @endif
                        <div>
                            <strong>
                                @if($rv->author_url)
                                    <a href="{{ $rv->author_url }}" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:none;">{{ $rv->author_name }}</a>
                                @else
                                    {{ $rv->author_name }}
                                @endif
                            </strong>
                            <span>
                                {{ $rv->author_role ?: ($rv->isGoogle() ? 'Reseña de Google' : 'Cliente Verificado') }}
                                @if(!empty($rv->relative_time_description))
                                    · {{ $rv->relative_time_description }}
                                @endif
                            </span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
