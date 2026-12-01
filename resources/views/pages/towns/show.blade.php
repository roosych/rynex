@extends('layouts.app')

@php
    use App\Support\ContentRenderer;
    use App\Support\LocalSeo;

    $region    = $localSettings->base_region;
    $townFull  = $town->name . ', ' . $region;
    $pageTitle = $town->meta_title ?: 'Appliance Repair in ' . $townFull . ' | RynexFix';
    $pageDesc  = $town->meta_description
        ?: 'Appliance repair in ' . $townFull . ' — refrigerators, washers, dryers, ovens & more. Same-day visits often available. Call or text ' . LocalSeo::phoneDisplay($generalSettings->phone_primary) . '.';
    $h1        = 'Appliance Repair in ' . $townFull;
    $pageUrl   = route('towns.show', $town->slug);
    $faqs      = ContentRenderer::faqs($town->content);
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDesc)
@section('og_title', $pageTitle)
@section('og_description', $pageDesc)

@push('schema')
{!! LocalSeo::script([
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => 'Appliance repair in ' . $townFull,
    'serviceType' => 'Appliance repair',
    'description' => $pageDesc,
    'url'         => $pageUrl,
    'provider'    => LocalSeo::businessRef(),
    'areaServed'  => ['@type' => 'City', 'name' => $townFull],
]) !!}
{!! LocalSeo::script(LocalSeo::breadcrumbs([
    ['Home', LocalSeo::home()],
    ['Areas We Serve', LocalSeo::home() . '#areas-we-serve'],
    [$town->name, $pageUrl],
])) !!}
{!! LocalSeo::script(LocalSeo::faqPage($faqs)) !!}
@endpush

@section('content')

    @include('partials.page-header', [
        'pageTitle'   => $h1,
        'breadcrumbs' => [['Areas We Serve', route('home') . '#areas-we-serve'], [$town->name, null]],
    ])

    <div class="page-service-single">
        <div class="container">
            <div class="row">

                {{-- Sidebar (same as service pages) --}}
                <div class="col-lg-4 order-2 order-lg-1">
                    <div class="page-single-sidebar">
                        <div class="page-catagery-list wow fadeInUp" style="text-align:center;">
                            <h2>Need Help Now?</h2>
                            <p style="margin-bottom:20px;">Call or text for appliance repair in {{ $town->name }} — {{ $localSettings->hours_display }}.</p>
                            <a href="tel:{{ LocalSeo::e164($generalSettings->phone_primary) }}" class="btn-default">
                                <span>Call {{ LocalSeo::phoneDisplay($generalSettings->phone_primary) }}</span>
                            </a>
                        </div>
                        <div class="page-catagery-list wow fadeInUp">
                            <h2>Our Services</h2>
                            <ul>
                                @foreach ($services as $s)
                                <li><a href="{{ route('services.show', $s->slug) }}">{{ $s->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 order-1 order-lg-2">
                    <div class="service-single-content">

                        <div class="d-lg-none">
                            @include('partials.cta-bar', ['ctaTitle' => 'Appliance trouble in ' . $town->name . '?', 'ctaText' => 'Same-day visits are often available.'])
                        </div>

                        <div class="service-entry seo-longform">
                            {!! ContentRenderer::render($town->content) !!}
                        </div>

                        @if (filled($town->recent_jobs))
                        <div class="seo-block">
                            <h2>Recent Jobs in {{ $town->name }}</h2>
                            <div class="service-entry seo-longform">{!! ContentRenderer::render($town->recent_jobs) !!}</div>
                        </div>
                        @endif

                        @if (filled($town->reviews))
                        <div class="seo-block">
                            <h2>Reviews from {{ $town->name }} Customers</h2>
                            <div class="service-entry seo-longform">{!! ContentRenderer::render($town->reviews) !!}</div>
                        </div>
                        @endif

                        @if ($nearby->isNotEmpty())
                        <div class="seo-block">
                            <h2>Nearby Towns We Also Serve</h2>
                            <ul class="seo-town-list">
                                @foreach ($nearby as $n)
                                <li>@if ($n['url'])<a href="{{ $n['url'] }}">{{ $n['name'] }}</a>@else{{ $n['name'] }}@endif</li>
                                @endforeach
                                <li><a href="{{ route('home') }}#areas-we-serve">All {{ count($localSettings->towns()) }} towns</a></li>
                            </ul>
                        </div>
                        @endif

                        <div class="seo-block">
                            @include('partials.cta-bar', ['ctaTitle' => 'Book appliance repair in ' . $town->name, 'ctaText' => 'Call ' . LocalSeo::phoneDisplay($generalSettings->phone_primary) . ' or book online — ' . $localSettings->hours_display . '.'])
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('partials.google-reviews', ['reviewTown' => $town->name])

    @include('partials.ticker')

@endsection
