{{-- Real Google reviews (Admin → Reviews) in the theme's testimonial slider, plus the live rating
     from Admin → Settings → Local SEO. No AggregateRating/Review markup on purpose: reviews of a
     business shown on its own site are not eligible for review rich results. --}}
@php
    $siteReviews = \App\Models\Review::visible()->get();
    // On a town page, reviews from that town come first.
    if (! empty($reviewTown)) {
        $siteReviews = $siteReviews->sortBy(fn ($r) => $r->town === $reviewTown ? 0 : 1)->values();
    }
@endphp
<div class="our-testimonials google-reviews">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title">
                    <span class="section-eyebrow wow fadeInUp">Google reviews</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">What our customers say about us</h2>
                </div>
                <div class="google-rating-summary wow fadeInUp" data-wow-delay="0.2s">
                    <i class="fa-brands fa-google" aria-hidden="true"></i>
                    <span class="google-rating-score">{{ $localSettings->google_rating }}</span>
                    <span class="google-rating-stars" aria-hidden="true">@for ($i = 0; $i < 5; $i++)<i class="fa-solid fa-star"></i>@endfor</span>
                    <span class="google-rating-count">{{ $localSettings->google_review_count }} reviews on Google</span>
                </div>
            </div>
        </div>

        @if ($siteReviews->isNotEmpty())
        <div class="row">
            <div class="col-lg-12">
                <div class="testimonial-slider">
                    <div class="swiper">
                        <div class="swiper-wrapper" data-cursor-text="Drag">
                            @foreach ($siteReviews as $review)
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="testimonial-quote"><img src="/template/images/testimonial-quote.svg" alt="" width="60" height="60" loading="lazy"></div>
                                    <div class="testimonial-body">
                                        <div class="testimonial-rating" aria-label="{{ $review->rating }} out of 5 stars">
                                            @for ($i = 0; $i < $review->rating; $i++)<i class="fa-solid fa-star" aria-hidden="true"></i>@endfor
                                        </div>
                                        <div class="testimonial-content">
                                            <p>{{ $review->body }}</p>
                                        </div>
                                        <div class="author-info">
                                            <div class="author-image">
                                                <span class="author-initial" aria-hidden="true">{{ $review->initial() }}</span>
                                            </div>
                                            <div class="author-content">
                                                <h3>{{ $review->author_name }}</h3>
                                                <p>{{ collect([$review->service_label, $review->town ? $review->town . ', IL' : null])->filter()->implode(' · ') }}{{ ($review->service_label || $review->town) ? ' · ' : '' }}{{ $review->source }} review</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="testimonial-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="row">
            <div class="col-lg-12">
                <div class="google-reviews-cta wow fadeInUp">
                    <a href="{{ $localSettings->google_maps_url }}" class="btn-default" target="_blank" rel="noopener">Read all {{ $localSettings->google_review_count }} reviews on Google</a>
                </div>
            </div>
        </div>
    </div>
</div>
