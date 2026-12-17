<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'brand', 'sku', 'short_description', 'description',
        'price', 'compare_at_price', 'stock_quantity', 'sale_status', 'is_featured', 'is_active',
        'motor_w', 'max_range_km', 'battery_v', 'battery_ah',
    ];

    /** @return array<string, string|null> */
    public function specifications(): array
    {
        $battery = array_filter([
            $this->battery_v !== null ? (float) $this->battery_v.'V' : null,
            $this->battery_ah !== null ? (float) $this->battery_ah.'Ah' : null,
        ]);

        return [
            'Motor' => $this->motor_w !== null ? $this->motor_w.'W' : null,
            'Max range' => $this->max_range_km !== null ? (float) $this->max_range_km.' km' : null,
            'Battery' => $battery ? implode(' ', $battery) : null,
        ];
    }

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'compare_at_price' => 'decimal:2', 'stock_quantity' => 'integer', 'is_active' => 'boolean', 'is_featured' => 'boolean', 'is_demo' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_active', true)->whereHas('category', fn (Builder $category) => $category->where('is_active', true));
    }
}
