{{-- Call / text / book CTA card.
     $ctaTitle — short heading (optional), $ctaText — one-line lead-in. --}}
@php
    $tel   = \App\Support\LocalSeo::e164($generalSettings->phone_primary);
    $phone = \App\Support\LocalSeo::phoneDisplay($generalSettings->phone_primary);
@endphp
<div class="seo-cta-bar bg-section dark-section wow fadeInUp">
    <div class="seo-cta-text">
        <h3>{{ $ctaTitle ?? 'Need it fixed fast?' }}</h3>
        <p>{{ $ctaText ?? 'Same-day appointments are often available.' }} Prefer to text? <a href="sms:{{ $tel }}">Send us a message</a>.</p>
    </div>
    <div class="seo-cta-buttons">
        <a href="tel:{{ $tel }}" class="btn-default btn-highlighted">Call {{ $phone }}</a>
        <a href="{{ route('booking') }}" class="btn-default">Book Service</a>
    </div>
</div>
