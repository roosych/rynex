@extends('layouts.app')

@section('title', $seoSettings->services_title)
@section('meta_description', $seoSettings->services_description)
@section('og_title', $seoSettings->services_title)
@section('og_description', $seoSettings->services_description)

@section('content')

    @include('partials.page-header', ['pageTitle' => 'Appliance Repair Services in ' . $localSettings->base_city . ' & Nearby Suburbs', 'breadcrumbs' => [['Services', null]]])

    <section class="page-services" style="padding:80px 0;">
        <div class="container">
            <h2 class="visually-hidden">Our Services</h2>
            <div class="row">
                @foreach ($services as $index => $service)
                <div class="col-lg-4 col-md-6">
                    <div class="service-box wow fadeInUp" data-wow-delay="{{ ($index % 3) * 0.2 }}s">
                        <div class="service-image">
                            <a href="{{ route('services.show', $service->slug) }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ $service->image_url ?: '/template/images/template/service-maintenance-worker-repairing.jpg' }}"
                                         alt="{{ $service->title }} in {{ $localSettings->base_city }}, IL" width="405" height="320" @if($index > 2) loading="lazy" @endif>
                                </figure>
                            </a>
                        </div>
                        <div class="service-item">
                            <div class="service-content">
                                <h3><a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a></h3>
                                @if ($service->excerpt)
                                    <p>{{ $service->excerpt }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="our-process bg-section" style="margin-bottom: 100px;">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-6">
                    <div class="process-video-box">
                        <div class="process-video-image">
                            <figure class="image-anime">
                                <img src="/template/images/template/technicianatwork.jpg" alt="RynexFix technician at work on a kitchen appliance" width="1376" height="768" loading="lazy">
                            </figure>
                        </div>
                        <div class="video-play-box wow fadeInUp">
                            <div class="video-play-content">
                                <span class="video-play-eyebrow">trusted technicians</span>
                                <h2>Repairs done right, the first time</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="our-process-content">
                        <div class="section-title">
                            <div class="section-subtitle"><span class="section-eyebrow">our process</span></div>
                            <h2>Fast, Professional Repair — Done Right the First Time</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">From your first call to the completed repair, every step is built around speed, transparency, and results that last.</p>
                        </div>
                        <div class="our-process-list">
                            <ul>
                                <li>Licensed &amp; Insured Technicians</li>
                                <li>Same-Day Service Available</li>
                                <li>Upfront Flat-Rate Pricing</li>
                                <li>All Major Brands Serviced</li>
                                <li>OEM-Compatible Parts On Hand</li>
                                <li>Respectful In-Home Service</li>
                            </ul>
                        </div>
                        <div class="our-process-btn">
                            <a href="{{ route('booking') }}" class="btn-default">Book a Service</a>
                        </div>
                        <div class="section-footer-text">
                            <p>Most repairs completed in a single visit — <a href="{{ route('booking') }}">contact us today</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.trusted-brands')
    @include('partials.google-reviews')
    @include('partials.ticker')

@endsection
