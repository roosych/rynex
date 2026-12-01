<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Town extends Model
{
    protected $fillable = [
        'name', 'slug', 'meta_title', 'meta_description', 'content',
        'recent_jobs', 'reviews', 'nearby', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** @return list<string> */
    public function nearbyNames(): array
    {
        return collect(explode(',', (string) $this->nearby))->map(fn ($n) => trim($n))->filter()->values()->all();
    }
}
