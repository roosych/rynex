@php $showMap = $showMap ?? true; @endphp


{{-- Booking Form --}}
<div class="book-appointment bg-section">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            @if ($showMap)
            <div class="col-lg-5 order-lg-1 order-2">
                <div class="book-appointment-content">
                    <div class="google-map-iframe">
                        <iframe src="{{ $generalSettings->mapEmbedSrc() }}" title="Map showing {{ $generalSettings->company_name }} location" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            @endif
            <div class="{{ $showMap ? 'col-lg-7 order-lg-2 order-1' : 'col-lg-8' }}">
                <div class="booking-form-box">
                    <div class="section-title section-title-center">
                        <span class="section-eyebrow wow fadeInUp">Book a service</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Ready to Get It Fixed?</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Fill out the form and we'll get back to you fast. Most jobs are booked same or next day.</p>
                    </div>


                    <div class="book-appointment-form wow fadeInUp" data-wow-delay="0.4s">
                        @include('partials.booking-form-fields', ['hpId' => 'booking'])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Success Modal --}}
@if (session('success'))
<div id="booking-success-modal" class="booking-modal-overlay" role="dialog" aria-modal="true">
    <div class="booking-modal-box">
        <div class="booking-modal-icon">
            <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="26" cy="26" r="25" stroke="currentColor" stroke-width="2"/>
                <path d="M14 27l9 9 15-18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <h3>Request Received!</h3>
        <p>{{ session('success') }}</p>
        <button class="btn-default booking-modal-close" onclick="document.getElementById('booking-success-modal').classList.remove('is-open')">
            <span>Got it</span>
        </button>
    </div>
</div>
@if (session('lead_tracked'))
<script>
if (typeof gtag === 'function') {
    gtag('event', 'generate_lead', { form_id: 'appointmentForm' });
}
</script>
@endif
@endif

