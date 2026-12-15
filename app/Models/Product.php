<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Settings;
use Illuminate\Support\Str;

#[Fillable([
    'category_id', 'name', 'slug', 'brand', 'short_description', 'description', 'features',
    'price', 'compare_price', 'stock', 'low_stock_threshold', 'rating', 'reviews_count', 'image', 'is_featured', 'is_deal',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price' => 'decimal:2',
            'compare_price' => 'decimal:2',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
            'is_deal' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%'.Str::lower($term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->whereRaw('lower(name) like ?', [$like])
                ->orWhereRaw('lower(brand) like ?', [$like])
                ->orWhereRaw('lower(short_description) like ?', [$like]);
        });
    }

    public function scopeInCategory(Builder $query, ?string $categorySlug): Builder
    {
        if (blank($categorySlug)) {
            return $query;
        }

        return $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('compare_price')->whereColumn('compare_price', '>', 'price');
    }

    public function imageUrl(): string
    {
        return asset('images/products/'.$this->image);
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

        return (int) round((1 - (float) $this->price / (float) $this->compare_price) * 100);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Soglia di avviso valida per questo prodotto: quella propria o quella globale.
     */
    public function effectiveThreshold(): int
    {
        return $this->low_stock_threshold !== null
            ? (int) $this->low_stock_threshold
            : Settings::lowStockThreshold();
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->effectiveThreshold();
    }

    /**
     * Pezzi da ordinare per tornare alle scorte obiettivo.
     */
    public function reorderQuantity(): int
    {
        return max(0, Settings::restockTarget() - (int) $this->stock);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereRaw('stock <= COALESCE(low_stock_threshold, ?)', [Settings::lowStockThreshold()]);
    }

    public function stars(): array
    {
        return [1, 2, 3, 4, 5];
    }
}
