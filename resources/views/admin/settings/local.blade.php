@extends('layouts.admin')
@section('title', 'Local SEO Settings')
@section('page_title', 'Settings — Local SEO')

@section('content')
@include('admin.settings._tabs', ['active' => 'local'])

<form method="POST" action="{{ route('admin.settings.update', 'local') }}">
    @csrf
    <div class="row">
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-header"><h2>Service Area</h2></div>
                <div class="admin-card-body">
                    <div class="mb-4">
                        <label class="admin-form-label">Area phrase</label>
                        <input type="text" name="area_name" class="form-control" value="{{ old('area_name', $settings->area_name) }}">
                        <div class="admin-form-hint">Используется в футере и текстах, напр. «Buffalo Grove &amp; Northwest Suburbs, IL»</div>
                    </div>
                    <div class="row">
                        <div class="col-8 mb-4">
                            <label class="admin-form-label">Base city</label>
                            <input type="text" name="base_city" class="form-control" value="{{ old('base_city', $settings->base_city) }}">
                        </div>
                        <div class="col-4 mb-4">
                            <label class="admin-form-label">State</label>
                            <input type="text" name="base_region" class="form-control" value="{{ old('base_region', $settings->base_region) }}">
                        </div>
                    </div>
                    <div class="admin-form-hint" style="margin-top:-12px;margin-bottom:16px;">В schema.org публикуется только город и штат — без улицы и ZIP (service-area business).</div>
                    <div class="mb-4">
                        <label class="admin-form-label">Service towns <span style="font-weight:400;color:#6b7280;">(по одному на строку, как в Google Business Profile)</span></label>
                        <textarea name="service_towns" class="form-control" rows="12">{{ old('service_towns', $settings->service_towns) }}</textarea>
                        <div class="admin-form-hint">Город получает ссылку автоматически, если для него создана активная страница в разделе «Towns».</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-header"><h2>Hours (structured data)</h2></div>
                <div class="admin-card-body">
                    <div class="mb-4">
                        <label class="admin-form-label">Hours — display text</label>
                        <input type="text" name="hours_display" class="form-control" value="{{ old('hours_display', $settings->hours_display) }}">
                    </div>
                    <div class="mb-4">
                        <label class="admin-form-label">Open days</label>
                        <input type="text" name="hours_days" class="form-control" value="{{ old('hours_days', $settings->hours_days) }}">
                        <div class="admin-form-hint">Через запятую, по-английски: Monday,Tuesday,…</div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-4">
                            <label class="admin-form-label">Opens (HH:MM)</label>
                            <input type="text" name="hours_opens" class="form-control" value="{{ old('hours_opens', $settings->hours_opens) }}">
                        </div>
                        <div class="col-6 mb-4">
                            <label class="admin-form-label">Closes (HH:MM)</label>
                            <input type="text" name="hours_closes" class="form-control" value="{{ old('hours_closes', $settings->hours_closes) }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="admin-card">
                <div class="admin-card-header"><h2>Google Reviews</h2></div>
                <div class="admin-card-body">
                    <div class="mb-4">
                        <label class="admin-form-label">Google Maps URL</label>
                        <input type="text" name="google_maps_url" class="form-control" value="{{ old('google_maps_url', $settings->google_maps_url) }}">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-4">
                            <label class="admin-form-label">Rating</label>
                            <input type="text" name="google_rating" class="form-control" value="{{ old('google_rating', $settings->google_rating) }}">
                        </div>
                        <div class="col-6 mb-4">
                            <label class="admin-form-label">Review count</label>
                            <input type="text" name="google_review_count" class="form-control" value="{{ old('google_review_count', $settings->google_review_count) }}">
                        </div>
                    </div>
                    <div class="admin-form-hint">Показывается видимым блоком на сайте. В schema.org рейтинг не публикуется (self-serving reviews).</div>
                </div>
            </div>
            <div class="admin-card">
                <div class="admin-card-header"><h2>Fee &amp; Warranty</h2></div>
                <div class="admin-card-body">
                    <div class="mb-4">
                        <label class="admin-form-label">Diagnostic fee</label>
                        <input type="text" name="diagnostic_fee" class="form-control" value="{{ old('diagnostic_fee', $settings->diagnostic_fee) }}" placeholder="напр. $89">
                    </div>
                    <div class="mb-4">
                        <label class="admin-form-label">Warranty</label>
                        <input type="text" name="warranty" class="form-control" value="{{ old('warranty', $settings->warranty) }}" placeholder="напр. 90-day parts and labor">
                    </div>
                    <div class="admin-form-hint">Подставляются в тексты услуг через шорткоды <code>[fee_note]</code> и <code>[warranty_note]</code>. Пока поле пустое — посетители ничего не видят, а админ видит жёлтую плашку TODO.</div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="admin-btn admin-btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> Save Local SEO Settings
    </button>
</form>
@endsection
