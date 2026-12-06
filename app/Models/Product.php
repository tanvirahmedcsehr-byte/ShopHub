<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['category_id', 'name', 'slug', 'description', 'price', 'compare_price', 'stock', 'image', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public const LOW_STOCK_MAX = 5;
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('compare_price')->whereColumn('compare_price', '>', 'price');
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', self::LOW_STOCK_MAX);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereBetween('stock', [1, self::LOW_STOCK_MAX]);
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock', 0);
    }

    public function scopeStockStatus(Builder $query, ?string $status): Builder
    {
        return match ($status) {
            'in' => $query->inStock(),
            'low' => $query->lowStock(),
            'out' => $query->outOfStock(),
            default => $query,
        };
    }

    public function isOutOfStock(): bool
    {
        return (int) $this->stock === 0;
    }

    public function isLowStock(): bool
    {
        return (int) $this->stock >= 1 && (int) $this->stock <= self::LOW_STOCK_MAX;
    }

    public function stockLabel(): string
    {
        if ($this->isOutOfStock()) {
            return 'Out of Stock';
        }

        if ($this->isLowStock()) {
            return 'Only '.$this->stock.' left';
        }

        return 'In Stock';
    }

    public function imageUrl(): string
    {
        if ($this->image && ! str_starts_with($this->image, 'http') && Storage::disk('public')->exists($this->image)) {
            return Storage::url($this->image);
        }

        if ($this->image && str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        return 'https://picsum.photos/seed/product'.$this->id.'/600/600';
    }

    public function hasDiscount(): bool
    {
        return $this->compare_price !== null && (float) $this->compare_price > (float) $this->price;
    }

    public function discountPercent(): int
    {
        if (! $this->hasDiscount()) {
            return 0;
        }

        return (int) round((((float) $this->compare_price - (float) $this->price) / (float) $this->compare_price) * 100);
    }

    public function averageRating(): float
    {
        return (float) $this->approvedReviews()->avg('rating');
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
