@extends('layouts.app')

@section('title', $seoSettings->booking_title)
@section('meta_description', $seoSettings->booking_description)
@section('og_title', $seoSettings->booking_title)
@section('og_description', $seoSettings->booking_description)

@section('content')

    @include('partials.page-header', ['pageTitle' => 'Book Appliance Repair in ' . $localSettings->base_city . ' & Nearby Suburbs', 'breadcrumbs' => [['Book Service', null]]])

    {{-- Contact Info Cards --}}
    <div class="contact-info">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-item wow fadeInUp">
                        <div class="icon-box"><img src="/template/images/icon-phone.svg" alt="" width="40" height="40" loading="lazy"></div>
                        <div class="contact-info-content">
                            <h3>phone</h3>
                            <p><a href="tel:{{ \App\Support\LocalSeo::e164($generalSettings->phone_primary) }}">{{ \App\Support\LocalSeo::phoneDisplay($generalSettings->phone_primary) }}</a> (call or text)</p>
                            @if (filled($generalSettings->phone_secondary))
                            <p><a href="tel:{{ preg_replace('/[^\d+]/', '', $generalSettings->phone_secondary) }}">{{ $generalSettings->phone_secondary }}</a></p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="icon-box"><img src="/template/images/icon-location.svg" alt="" width="40" height="40" loading="lazy"></div>
                        <div class="contact-info-content">
                            <h3>service area</h3>
                            <p>Based in {{ $localSettings->base_city }}, {{ $localSettings->base_region }} — <a href="{{ route('home') }}#areas-we-serve">{{ count($localSettings->towns()) }} north &amp; northwest suburbs</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="icon-box"><img src="/template/images/icon-watch.svg" alt="" width="40" height="40" loading="lazy"></div>
                        <div class="contact-info-content">
                            <h3>working hours</h3>
                            <p>{{ $generalSettings->hours_weekday }}</p>
                            <p>{{ $generalSettings->hours_saturday }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.booking-form', ['showMap' => true])

    {{-- Google rating --}}
    @include('partials.google-reviews')

    {{-- Ticker --}}
    @include('partials.ticker')

@endsection
