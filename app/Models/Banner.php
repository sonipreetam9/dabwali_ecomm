<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge_text',
        'title',
        'subtitle',
        'button_text',
        'button_link',
        'secondary_button_text',
        'secondary_button_link',
        'image',
        'bg_theme',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return 'https://placehold.co/640x420/F5EFE6/2E6F40?text=' . urlencode($this->title);
        }

        return Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image
            : asset($this->image);
    }

    public function getThemeClassAttribute(): string
    {
        return match ($this->bg_theme) {
            'amber' => 'eco-hero-slide-2',
            'earth' => 'eco-hero-slide-3',
            'dark'  => 'eco-hero-slide-4',
            default => 'eco-hero-slide-1',
        };
    }
}
