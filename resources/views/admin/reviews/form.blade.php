@extends('layouts.admin')

@php $editing = $review->exists; @endphp
@section('title', $editing ? 'Edit Review' : 'Add Review')
@section('page_title', $editing ? 'Edit Review — ' . $review->author_name : 'Add Review')

@section('content')

<div style="margin-bottom:16px;">
    <a href="{{ route('admin.reviews.index') }}" class="admin-btn admin-btn-secondary admin-btn-sm">
        <i class="fa-solid fa-arrow-left"></i> Back to Reviews
    </a>
</div>

<form method="POST" action="{{ $editing ? route('admin.reviews.update', $review) : route('admin.reviews.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header"><h2>Review</h2></div>
                <div class="admin-card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="admin-form-label" for="author_name">Author name <span style="color:#e63946;">*</span></label>
                            <input type="text" id="author_name" name="author_name" class="form-control @error('author_name') is-invalid @enderror"
                                   value="{{ old('author_name', $review->author_name) }}" required maxlength="255">
                            @error('author_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="admin-form-label" for="service_label">Service / appliance</label>
                            <input type="text" id="service_label" name="service_label" class="form-control"
                                   value="{{ old('service_label', $review->service_label) }}" maxlength="255" placeholder="Refrigerator Repair">
                            <div class="admin-form-hint">Подпись под именем. Можно оставить пустым.</div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="admin-form-label" for="town">Town</label>
                            <select id="town" name="town" class="form-control">
                                <option value="">— not specified —</option>
                                @foreach (app(\App\Settings\LocalSettings::class)->towns() as $t)
                                <option value="{{ $t }}" @selected(old('town', $review->town) === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                            <div class="admin-form-hint">Только если точно знаете город клиента. На странице этого города отзыв покажется первым и с подписью города.</div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="admin-form-label" for="body">Review text <span style="color:#e63946;">*</span></label>
                        <textarea id="body" name="body" rows="6" class="form-control @error('body') is-invalid @enderror" required>{{ old('body', $review->body) }}</textarea>
                        @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header"><h2>Options</h2></div>
                <div class="admin-card-body">
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $review->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active (visible on site)</label>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="admin-form-label" for="rating">Rating</label>
                        <select id="rating" name="rating" class="form-control">
                            @for ($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" @selected((int) old('rating', $review->rating ?? 5) === $r)>{{ $r }} ★</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="admin-form-label" for="source">Source</label>
                        <input type="text" id="source" name="source" class="form-control" value="{{ old('source', $review->source ?? 'Google') }}" maxlength="50">
                    </div>
                    <div class="mb-4">
                        <label class="admin-form-label" for="sort_order">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $review->sort_order ?? 0) }}" min="0">
                        <div class="admin-form-hint">Lower = appears first</div>
                    </div>
                    <button type="submit" class="admin-btn admin-btn-primary" style="width:100%;">
                        <i class="fa-solid fa-floppy-disk"></i> {{ $editing ? 'Save' : 'Add Review' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
