@extends('layouts.admin')

@section('title', 'Reviews')
@section('page_title', 'Reviews')

@section('content')

<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fa-solid fa-star" style="margin-right:8px;color:var(--accent-color);"></i>Customer Reviews</h2>
        <a href="{{ route('admin.reviews.create') }}" class="admin-btn admin-btn-primary">
            <i class="fa-solid fa-plus"></i> Add Review
        </a>
    </div>
    <div class="admin-card-body" style="padding:0;">
        <div style="padding:14px 24px;color:#6b7280;font-size:0.85rem;border-bottom:1px solid #f0f0f0;">
            Только настоящие отзывы — копируйте дословно из Google Business Profile. Показываются в слайдере «What customers say» на главной, About, Services, Booking и страницах городов.
        </div>
        @if ($reviews->isEmpty())
            <div style="padding:28px 24px;text-align:center;color:#9ca3af;">No reviews yet.</div>
        @else
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Author</th><th>Review</th><th>Status</th><th>Order</th><th style="text-align:right;">Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($reviews as $review)
                <tr>
                    <td style="color:#9ca3af;">{{ $review->id }}</td>
                    <td><strong>{{ $review->author_name }}</strong><br><span style="font-size:0.78rem;color:#9ca3af;">{{ $review->source }} · {{ $review->rating }}★ @if($review->service_label)· {{ $review->service_label }}@endif @if($review->town)· {{ $review->town }}@endif</span></td>
                    <td style="max-width:420px;">{{ Str::limit($review->body, 110) }}</td>
                    <td>
                        <span class="badge-status {{ $review->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $review->is_active ? 'Active' : 'Hidden' }}</span>
                    </td>
                    <td>{{ $review->sort_order }}</td>
                    <td style="text-align:right;white-space:nowrap;">
                        <a href="{{ route('admin.reviews.edit', $review) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fa-solid fa-pencil"></i> Edit</a>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" style="display:inline;" onsubmit="return confirm('Delete this review?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

@endsection
