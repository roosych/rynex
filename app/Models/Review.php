<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['author_name', 'body', 'service_label', 'town', 'rating', 'source', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'rating' => 'integer'];

    public function scopeVisible($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function initial(): string
    {
        return mb_strtoupper(mb_substr(trim($this->author_name), 0, 1));
    }
}
