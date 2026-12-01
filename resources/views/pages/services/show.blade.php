@extends('layouts.app')

@php
    use App\Support\ContentRenderer;
    use App\Support\LocalSeo;

    $city        = $localSettings->base_city;
    $region      = $localSettings->base_region;
    $fallbackTtl = $service->title . ' in ' . $city . ', ' . $region . ' | RynexFix';
    if (mb_strlen($fallbackTtl) > 60) {
        $fallbackTtl = $service->title . ' in ' . $city . ', ' . $region;
    }
    $pageTitle   = $service->meta_title ?: $fallbackTtl;
    $pageDesc    = $service->meta_description
        ?: $service->title . ' in ' . $city . ' & nearby suburbs. Same-day appointments often available — call or text ' . LocalSeo::phoneDisplay($generalSettings->phone_primary) . '.';
    $h1          = $service->title . ' in ' . $city . ' & Nearby Suburbs';
    $faqs        = ContentRenderer::faqs($service->content);
    $serviceUrl  = route('services.show', $service->slug);
    $serviceImage = $service->og_image_url ?: null;
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDesc)
@section('og_title', $pageTitle)
@section('og_description', $pageDesc)
@if($serviceImage)
@section('og_image', $serviceImage)
@section('og_image_alt', $service->title . ' in ' . $city . ', ' . $region)
@endif

@push('schema')
{!! LocalSeo::script([
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => $service->title,
    'serviceType' => $service->title,
    'description' => $pageDesc,
    'url'         => $serviceUrl,
    'provider'    => LocalSeo::businessRef(),
    'areaServed'  => LocalSeo::areaServed(),
]) !!}
{!! LocalSeo::script(LocalSeo::breadcrumbs([
    ['Home', LocalSeo::home()],
    ['Services', route('services.index')],
    [$service->title, $serviceUrl],
])) !!}
{!! LocalSeo::script(LocalSeo::faqPage($faqs)) !!}
@endpush

@section('content')

    @include('partials.page-header', [
        'pageTitle'   => $h1,
        'breadcrumbs' => [['Services', route('services.index')], [$service->title, null]],
    ])

    <div class="page-service-single">
        <div class="container">
            <div class="row">

                {{-- Sidebar --}}
                <div class="col-lg-4 order-2 order-lg-1">
                    <div class="page-single-sidebar">
                        <div class="page-catagery-list wow fadeInUp" style="text-align:center;">
                            <h2>Need Help Now?</h2>
                            <p style="margin-bottom:20px;">Call or text for {{ strtolower($service->title) }} in {{ $city }} and nearby suburbs — {{ $localSettings->hours_display }}.</p>
                            <a href="tel:{{ LocalSeo::e164($generalSettings->phone_primary) }}" class="btn-default">
                                <span>Call {{ LocalSeo::phoneDisplay($generalSettings->phone_primary) }}</span>
                            </a>
                        </div>
                        <div class="page-catagery-list wow fadeInUp">
                            <h2>Our Services</h2>
                            <ul>
                                @foreach ($allServices as $s)
                                <li><a href="{{ route('services.show', $s->slug) }}"
                                       @if ($s->slug === $service->slug) aria-current="page" style="font-weight:700;" @endif>
                                    {{ $s->title }}
                                </a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="col-lg-8 order-1 order-lg-2">
                    <div class="service-single-content">

                        <div class="d-lg-none">
                            @include('partials.cta-bar', ['ctaTitle' => 'Need ' . strtolower($service->title) . ' today?', 'ctaText' => 'Same-day visits are often available.'])
                        </div>

                        <div class="service-feature-image">
                            <figure class="image-anime reveal">
                                <img src="{{ $service->image_url ?: '/template/images/template/technicianatwork.jpg' }}"
                                     alt="{{ $service->title }} by a RynexFix technician in {{ $city }}, {{ $region }}"
                                     width="405" height="320" fetchpriority="high">
                            </figure>
                        </div>

                        <div class="service-entry seo-longform">
                            {!! ContentRenderer::render($service->content ?: '<p>Professional appliance repair service. Contact us today for a same-day appointment.</p>') !!}
                        </div>

                        @if ($relatedServices->isNotEmpty())
                        <div class="seo-block">
                            <h2>Related Repairs</h2>
                            <ul class="seo-link-list">
                                @foreach ($relatedServices as $rel)
                                <li><a href="{{ route('services.show', $rel->slug) }}">{{ $rel->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        @if ($relatedPosts->isNotEmpty())
                        <div class="seo-block">
                            <h2>Helpful Guides</h2>
                            <ul class="seo-link-list">
                                @foreach ($relatedPosts as $rp)
                                <li><a href="{{ route('blog.show', $rp->slug) }}">{{ $rp->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        @include('partials.service-area', [
                            'areaHeading' => $service->title . ' Service Area',
                            'areaIntro'   => 'Our technicians handle ' . strtolower($service->title) . ' from ' . $city . ' across these north and northwest suburbs:',
                        ])

                        <div class="seo-block">
                            @include('partials.cta-bar', ['ctaTitle' => 'Ready to get your ' . strtolower(\Illuminate\Support\Str::before($service->title, ' Repair')) . ' fixed?', 'ctaText' => 'Call ' . LocalSeo::phoneDisplay($generalSettings->phone_primary) . ' or book online — ' . $localSettings->hours_display . '.'])
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('partials.google-reviews')

    @include('partials.trusted-brands')

    @include('partials.booking-form', ['showMap' => false])

    @include('partials.ticker')

@endsection
