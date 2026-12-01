{{--
    $pageTitle   — the page's single H1
    $breadcrumbs — optional [[name, url|null], …] (Home is prepended automatically)
--}}
<div class="page-header bg-section dark-section mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">{{ $pageTitle }}</h1>
                    @if (!empty($breadcrumbs))
                    <nav aria-label="Breadcrumb" class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            @foreach ($breadcrumbs as [$crumbName, $crumbUrl])
                                @if ($crumbUrl && ! $loop->last)
                                <li class="breadcrumb-item"><a href="{{ $crumbUrl }}">{{ $crumbName }}</a></li>
                                @else
                                <li class="breadcrumb-item active" aria-current="page">{{ $crumbName }}</li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
