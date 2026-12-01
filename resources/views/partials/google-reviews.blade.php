{{-- Visible Google rating (numbers live in Admin → Settings → Local SEO). Not marked up as
     AggregateRating on purpose: self-serving reviews are not eligible for rich results. --}}
<div class="our-google-reviews" style="padding:80px 0;">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title section-title-center">
                    <span class="section-eyebrow wow fadeInUp">Google reviews</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">What customers say on Google</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="google-reviews-box wow fadeInUp">
                    <i class="fa-brands fa-google" style="font-size:2.6rem;color:#4285F4;" aria-hidden="true"></i>
                    <div>
                        <div class="gr-score">{{ $localSettings->google_rating }}</div>
                        <div class="gr-stars" aria-label="{{ $localSettings->google_rating }} out of 5 stars">
                            @for ($i = 0; $i < 5; $i++)<i class="fa-solid fa-star" aria-hidden="true"></i>@endfor
                        </div>
                    </div>
                    <div>
                        <p><strong>Google Reviews — {{ $localSettings->google_rating }} from {{ $localSettings->google_review_count }} reviews</strong></p>
                        <p><a href="{{ $localSettings->google_maps_url }}" target="_blank" rel="noopener">Read our reviews on Google Maps →</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
