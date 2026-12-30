<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'weight_value',
        'weight_unit',
        'packing_label',
        'mrp_price',
        'sale_price',
        'stock_qty',
        'thumbnail',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'weight_value' => 'float',
        'mrp_price' => 'float',
        'sale_price' => 'float',
        'is_featured' => 'boolean',
        'status' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function getFormattedPackingAttribute(): string
    {
        if (!empty($this->packing_label)) {
            return $this->packing_label;
        }

        $cleanWeight = rtrim(rtrim(number_format($this->weight_value, 2, '.', ''), '0'), '.');
        return $cleanWeight . ' ' . $this->weight_unit;
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->mrp_price > 0 && $this->mrp_price > $this->sale_price) {
            return (int) round((($this->mrp_price - $this->sale_price) / $this->mrp_price) * 100);
        }
        return 0;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return Str::startsWith($this->thumbnail, ['http://', 'https://'])
                ? $this->thumbnail
                : asset($this->thumbnail);
        }

        $firstImage = $this->images->first();
        if ($firstImage) {
            return $firstImage->image_url;
        }

        return 'https://placehold.co/700x700/2E6F40/FFFFFF?text=' . urlencode($this->name);
    }
}
