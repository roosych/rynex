@extends('layouts.app')

@section('title', $seoSettings->about_title)
@section('meta_description', $seoSettings->about_description)
@section('og_title', $seoSettings->about_title)
@section('og_description', $seoSettings->about_description)

@section('content')

    @include('partials.page-header', ['pageTitle' => 'About RynexFix Appliance Repair', 'breadcrumbs' => [['About Us', null]]])

    {{-- About Us --}}
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-us-image">
                        <div class="about-img-1">
                            <figure class="image-anime reveal">
                                <img src="/template/images/template/service-maintenance-worker-repairing.jpg" alt="RynexFix technician repairing a home appliance" width="1000" height="998" loading="lazy">
                            </figure>
                        </div>
                        <div class="contact-us-circle">
                            <a href="{{ route('booking') }}" aria-label="Book a service">
                                <img src="/template/images/contact-us-circle.svg" alt="" aria-hidden="true" width="160" height="160" loading="lazy">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-us-content">
                        <div class="section-title">
                            <span class="section-eyebrow wow fadeInUp">about us</span>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $aboutSettings->heading }}</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $aboutSettings->description }}</p>
                        </div>
                        <div class="about-us-body">
                            <div class="about-body-content">
                                <div class="about-body-list wow fadeInUp" data-wow-delay="0.4s">
                                    <ul>
                                        <li>Licensed & insured technicians</li>
                                        <li>All major brands and models covered</li>
                                        <li>Trusted by thousands of homeowners</li>
                                    </ul>
                                </div>
                                <div class="about-body-footer wow fadeInUp" data-wow-delay="0.6s">
                                    <a href="{{ route('booking') }}" class="btn-default">book a service</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="about-counter-list">
                        <div class="about-counter-item">
                            <div class="icon-box"><img src="/template/images/icon-about-counter-1.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="about-counter-content"><h2><span class="counter">{{ $aboutSettings->satisfaction_rate }}</span>%</h2><p>{{ $aboutSettings->satisfaction_rate_label }}</p></div>
                        </div>
                        <div class="about-counter-item">
                            <div class="icon-box"><img src="/template/images/icon-about-counter-2.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="about-counter-content"><h2><span class="counter">{{ $aboutSettings->years_experience }}</span>+</h2><p>{{ $aboutSettings->years_experience_label }}</p></div>
                        </div>
                        <div class="about-counter-item">
                            <div class="icon-box"><img src="/template/images/icon-about-counter-3.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="about-counter-content"><h2><span class="counter">{{ $aboutSettings->appliances_repaired }}</span>+</h2><p>{{ $aboutSettings->appliances_repaired_label }}</p></div>
                        </div>
                        <div class="about-counter-item">
                            <div class="icon-box"><img src="/template/images/icon-about-counter-4.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="about-counter-content"><h2><span class="counter">{{ $aboutSettings->cities_served }}</span>+</h2><p>{{ $aboutSettings->cities_served_label }}</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mission / Vision --}}
    <div class="our-mission-vision bg-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <span class="section-eyebrow wow fadeInUp">Our Mission / Vision</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Built on Trust. Driven by Quality. Backed by Warranty.</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We believe every homeowner deserves fast, honest appliance repair at a fair price — without the runaround.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="mission-vision-list mb-5">
                        <div class="mission-vision-item wow fadeInUp">
                            <div class="icon-box"><img src="/template/images/icon-our-mission.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="mission-vision-content">
                                <h3>{{ $aboutSettings->mission_title }}</h3>
                                <p>{{ $aboutSettings->mission_text }}</p>
                            </div>
                        </div>
                        <div class="mission-vision-item active wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box"><img src="/template/images/icon-our-vision.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="mission-vision-content">
                                <h3>{{ $aboutSettings->vision_title }}</h3>
                                <p>{{ $aboutSettings->vision_text }}</p>
                            </div>
                        </div>
                        <div class="mission-vision-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box"><img src="/template/images/icon-our-value.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="mission-vision-content">
                                <h3>{{ $aboutSettings->values_title }}</h3>
                                <p>{{ $aboutSettings->values_text }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Trusted Brands --}}
    @include('partials.trusted-brands')

    {{-- Benefits --}}
    <div class="our-benefit bg-section dark-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <span class="section-eyebrow wow fadeInUp">our benefits</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $benefitsSettings->heading }}</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $benefitsSettings->description }}</p>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-6 order-lg-1 order-md-1 order-1">
                    <div class="our-benefit-box-1">
                        <div class="our-benefit-item wow fadeInUp">
                            <div class="icon-box"><img src="/template/images/icon-benefit-1.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="our-benefit-item-content"><h3>{{ $benefitsSettings->b1_title }}</h3><p>{{ $benefitsSettings->b1_desc }}</p></div>
                        </div>
                        <div class="our-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box"><img src="/template/images/icon-benefit-2.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="our-benefit-item-content"><h3>{{ $benefitsSettings->b2_title }}</h3><p>{{ $benefitsSettings->b2_desc }}</p></div>
                        </div>
                        <div class="our-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box"><img src="/template/images/icon-benefit-3.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="our-benefit-item-content"><h3>{{ $benefitsSettings->b3_title }}</h3><p>{{ $benefitsSettings->b3_desc }}</p></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 order-lg-2 order-md-3 order-2">
                    <div class="our-benefit-image">
                        <figure><img src="/template/images/template/ds.png" alt="Repaired kitchen appliances" width="680" height="647" loading="lazy"></figure>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 order-lg-3 order-md-2 order-3">
                    <div class="our-benefit-box-2">
                        <div class="our-benefit-item wow fadeInUp">
                            <div class="icon-box"><img src="/template/images/icon-benefit-4.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="our-benefit-item-content"><h3>{{ $benefitsSettings->b4_title }}</h3><p>{{ $benefitsSettings->b4_desc }}</p></div>
                        </div>
                        <div class="our-benefit-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box"><img src="/template/images/icon-benefit-5.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="our-benefit-item-content"><h3>{{ $benefitsSettings->b5_title }}</h3><p>{{ $benefitsSettings->b5_desc }}</p></div>
                        </div>
                        <div class="our-benefit-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box"><img src="/template/images/icon-benefit-6.svg" alt="" width="40" height="40" loading="lazy"></div>
                            <div class="our-benefit-item-content"><h3>{{ $benefitsSettings->b6_title }}</h3><p>{{ $benefitsSettings->b6_desc }}</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Testimonials --}}
    @include('partials.google-reviews')

    {{-- Ticker --}}
    @include('partials.ticker')

@endsection
