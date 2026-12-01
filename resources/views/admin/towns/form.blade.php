@extends('layouts.admin')

@php $editing = $town->exists; @endphp
@section('title', $editing ? 'Edit Town Page' : 'Add Town Page')
@section('page_title', $editing ? 'Edit Town Page — ' . $town->name : 'Add Town Page')

@section('content')

<div style="margin-bottom:16px;">
    <a href="{{ route('admin.towns.index') }}" class="admin-btn admin-btn-secondary admin-btn-sm">
        <i class="fa-solid fa-arrow-left"></i> Back to Town Pages
    </a>
</div>

<form method="POST" action="{{ $editing ? route('admin.towns.update', $town) : route('admin.towns.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header"><h2>Page</h2></div>
                <div class="admin-card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="admin-form-label" for="name">Town name <span style="color:#e63946;">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $town->name) }}" required placeholder="Arlington Heights">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="admin-form-label" for="slug">Slug <span style="color:#e63946;">*</span></label>
                            <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                                   value="{{ old('slug', $town->slug) }}" required placeholder="arlington-heights">
                            <div class="admin-form-hint">URL: /appliance-repair-<b>slug</b>. Должен совпадать с названием города из Local SEO, чтобы ссылка появилась на главной и в футере.</div>
                            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="admin-form-label" for="meta_title">Meta Title <span class="admin-form-hint" style="display:inline;margin-left:6px;">≤ 60 символов</span></label>
                        <input type="text" id="meta_title" name="meta_title" class="form-control" maxlength="100"
                               value="{{ old('meta_title', $town->meta_title) }}"
                               placeholder="Пусто — будет: Appliance Repair in {{ $town->name ?: 'Town' }}, IL | RynexFix">
                    </div>
                    <div class="mb-4">
                        <label class="admin-form-label" for="meta_description">Meta Description <span class="admin-form-hint" style="display:inline;margin-left:6px;">≤ 155 символов</span></label>
                        <input type="text" id="meta_description" name="meta_description" class="form-control" maxlength="320"
                               value="{{ old('meta_description', $town->meta_description) }}">
                    </div>

                    <div class="mb-4">
                        <label class="admin-form-label" for="content">Local content</label>
                        <textarea id="content" name="content" class="form-control tinymce" rows="14">{{ old('content', $town->content) }}</textarea>
                        <div class="admin-form-hint">Уникальный текст про город. Список услуг, соседние города, CTA и блок контактов добавляет шаблон.</div>
                    </div>

                    <div class="mb-4">
                        <label class="admin-form-label" for="recent_jobs">Recent jobs in this town <span style="font-weight:400;color:#b45309;">(только реальные заказы)</span></label>
                        <textarea id="recent_jobs" name="recent_jobs" class="form-control tinymce" rows="8">{{ old('recent_jobs', $town->recent_jobs) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="admin-form-label" for="reviews">Reviews from customers in this town <span style="font-weight:400;color:#b45309;">(только реальные отзывы, с разрешения)</span></label>
                        <textarea id="reviews" name="reviews" class="form-control tinymce" rows="8">{{ old('reviews', $town->reviews) }}</textarea>
                        <div class="admin-form-hint">Пока блок пустой — посетители его не видят, админ видит плашку TODO.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header"><h2>Options</h2></div>
                <div class="admin-card-body">
                    <div class="mb-4">
                        <label class="admin-form-label" for="nearby">Nearby towns</label>
                        <input type="text" id="nearby" name="nearby" class="form-control"
                               value="{{ old('nearby', $town->nearby) }}" placeholder="Wheeling, Long Grove, Lincolnshire">
                        <div class="admin-form-hint">Через запятую. Если у соседнего города есть страница — будет ссылка.</div>
                    </div>
                    <div class="mb-4">
                        <label class="admin-form-label" for="sort_order">Sort order</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                               value="{{ old('sort_order', $town->sort_order ?? 0) }}">
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $town->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active (visible on site)</label>
                        </div>
                    </div>
                    <button type="submit" class="admin-btn admin-btn-primary" style="width:100%;margin-bottom:12px;">
                        <i class="fa-solid fa-floppy-disk"></i> Save
                    </button>
                    @if ($editing)
                    <a href="{{ route('towns.show', $town->slug) }}" target="_blank" class="admin-btn admin-btn-secondary" style="width:100%;justify-content:center;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> View on Site
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script src="https://cdn.tiny.cloud/1/{{ config('services.tinymce.key') }}/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: 'textarea.tinymce',
    height: 380,
    menubar: false,
    plugins: 'lists link code',
    toolbar: 'undo redo | bold italic | h2 h3 | bullist numlist | link | code',
    content_style: 'body { font-family: sans-serif; font-size: 15px; line-height: 1.7; color: #333; padding: 12px; }',
    setup: function (editor) { editor.on('change', function () { editor.save(); }); }
});
</script>
@endpush

@endsection
