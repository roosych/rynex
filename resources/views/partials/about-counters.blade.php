{{-- Home/About counters. Only verifiable numbers: Google rating & review count and the town
     list come from Admin → Settings → Local SEO; "appliances repaired" from Admin → About. --}}
<div class="about-counter-list">
    <div class="about-counter-item">
        <div class="icon-box"><img src="/template/images/icon-about-counter-1.svg" alt="" width="40" height="40" loading="lazy"></div>
        <div class="about-counter-content"><h2><span class="counter">{{ $localSettings->google_rating }}</span></h2><p>Google rating</p></div>
    </div>
    <div class="about-counter-item">
        <div class="icon-box"><img src="/template/images/icon-about-counter-2.svg" alt="" width="40" height="40" loading="lazy"></div>
        <div class="about-counter-content"><h2><span class="counter">{{ $localSettings->google_review_count }}</span></h2><p>Google reviews</p></div>
    </div>
    <div class="about-counter-item">
        <div class="icon-box"><img src="/template/images/icon-about-counter-3.svg" alt="" width="40" height="40" loading="lazy"></div>
        <div class="about-counter-content"><h2><span class="counter">{{ $aboutSettings->appliances_repaired }}</span>+</h2><p>{{ $aboutSettings->appliances_repaired_label }}</p></div>
    </div>
    <div class="about-counter-item">
        <div class="icon-box"><img src="/template/images/icon-about-counter-4.svg" alt="" width="40" height="40" loading="lazy"></div>
        <div class="about-counter-content"><h2><span class="counter">{{ count($localSettings->towns()) }}</span></h2><p>towns served</p></div>
    </div>
</div>
