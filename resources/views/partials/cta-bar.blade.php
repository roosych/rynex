{{-- Call / text / book CTA. $ctaText — short lead-in sentence. --}}
@php $tel = \App\Support\LocalSeo::e164($generalSettings->phone_primary); @endphp
<div class="seo-cta-bar">
    <p>{{ $ctaText ?? 'Same-day appointments are often available. Call or text us, or book online.' }}</p>
    <a href="tel:{{ $tel }}" class="btn-default btn-highlighted">Call {{ \App\Support\LocalSeo::phoneDisplay($generalSettings->phone_primary) }}</a>
    <a href="sms:{{ $tel }}" class="btn-default">Text Us</a>
    <a href="{{ route('booking') }}" class="btn-default">Book Service</a>
</div>
