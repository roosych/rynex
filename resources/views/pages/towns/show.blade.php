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
                <div class="col-lg-8">
                    <div class="service-single-content">

                        @include('partials.cta-bar', ['ctaText' => 'Appliance trouble in ' . $town->name . '? Call or text — same-day visits are often available.'])

                        <div class="service-entry seo-longform">
                            {!! ContentRenderer::render($town->content) !!}
                        </div>

                        <div class="seo-block">
                            <h2>Appliances We Repair in {{ $town->name }}</h2>
                            <ul class="seo-link-list">
                                @foreach ($services as $s)
                                <li><a href="{{ route('services.show', $s->slug) }}">{{ $s->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="seo-block">
                            <h2>Recent Jobs in {{ $town->name }}</h2>
                            @if (filled($town->recent_jobs))
                                <div class="service-entry seo-longform">{!! ContentRenderer::render($town->recent_jobs) !!}</div>
                            @else
                                {!! ContentRenderer::todo('TODO: Recent jobs in ' . $town->name . ' — add 2–3 real completed jobs (appliance, brand, problem, fix) in Admin → Town Pages. Never invent jobs.') !!}
                            @endif
                        </div>

                        <div class="seo-block">
                            <h2>Reviews from {{ $town->name }} Customers</h2>
                            @if (filled($town->reviews))
                                <div class="service-entry seo-longform">{!! ContentRenderer::render($town->reviews) !!}</div>
                            @else
                                {!! ContentRenderer::todo('TODO: Reviews from ' . $town->name . ' customers — paste real Google reviews (with the customer\'s permission) in Admin → Town Pages.') !!}
                            @endif
                            <p>We're rated {{ $localSettings->google_rating }} from {{ $localSettings->google_review_count }} reviews on Google.
                                <a href="{{ $localSettings->google_maps_url }}" target="_blank" rel="noopener">Read them on Google Maps →</a></p>
                        </div>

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
                            @include('partials.cta-bar', ['ctaText' => 'Book appliance repair in ' . $town->name . ' — call or text ' . LocalSeo::phoneDisplay($generalSettings->phone_primary) . ', ' . $localSettings->hours_display . '.'])
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="page-single-sidebar">
                        <div class="page-catagery-list wow fadeInUp" style="text-align:center;">
                            <h2>Call or Text</h2>
                            <p style="margin-bottom:20px;">{{ $localSettings->hours_display }}. Based in {{ $localSettings->base_city }}, serving {{ $town->name }} and nearby towns.</p>
                            <a href="tel:{{ LocalSeo::e164($generalSettings->phone_primary) }}" class="btn-default">
                                <span>Call {{ LocalSeo::phoneDisplay($generalSettings->phone_primary) }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.ticker')

@endsection
