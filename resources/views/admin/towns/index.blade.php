@extends('layouts.admin')

@section('title', 'Town Pages')
@section('page_title', 'Town Pages')

@section('content')

<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fa-solid fa-map-location-dot" style="margin-right:8px;color:var(--accent-color);"></i>Town Landing Pages</h2>
        <a href="{{ route('admin.towns.create') }}" class="admin-btn admin-btn-primary">
            <i class="fa-solid fa-plus"></i> Add Town
        </a>
    </div>
    <div class="admin-card-body" style="padding:0;">
        @if ($towns->isEmpty())
            <div style="padding:28px 24px;text-align:center;color:#9ca3af;">No town pages yet.</div>
        @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Town</th>
                    <th>URL</th>
                    <th>Jobs / Reviews</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($towns as $town)
                <tr>
                    <td><strong>{{ $town->name }}</strong></td>
                    <td><code style="font-size:0.78rem;background:#f3f4f6;padding:2px 6px;border-radius:4px;">/appliance-repair-{{ $town->slug }}</code></td>
                    <td style="font-size:0.8rem;">
                        {!! filled($town->recent_jobs) ? '✅' : '<span style="color:#b45309;">TODO</span>' !!} /
                        {!! filled($town->reviews) ? '✅' : '<span style="color:#b45309;">TODO</span>' !!}
                    </td>
                    <td>
                        <span class="badge-status {{ $town->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $town->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td style="text-align:right;">
                        <a href="{{ route('towns.show', $town->slug) }}" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm" title="View on site">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                        <a href="{{ route('admin.towns.edit', $town) }}" class="admin-btn admin-btn-secondary admin-btn-sm">
                            <i class="fa-solid fa-pencil"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.towns.destroy', $town) }}" style="display:inline;" onsubmit="return confirm('Delete this town page?')">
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
