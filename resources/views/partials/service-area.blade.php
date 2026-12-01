{{-- 20-town service area. Towns with a published landing page are linked. --}}
<div class="seo-block seo-service-area">
    <h2>{{ $areaHeading ?? 'Areas We Serve' }}</h2>
    <p>{{ $areaIntro ?? 'From our base in ' . $localSettings->base_city . ', we cover these north and northwest suburbs of Chicago:' }}</p>
    <ul class="seo-town-list">
        @foreach (\App\Support\LocalSeo::townLinks() as $town)
            <li>@if ($town['url'])<a href="{{ $town['url'] }}">{{ $town['name'] }}</a>@else{{ $town['name'] }}@endif</li>
        @endforeach
    </ul>
</div>
