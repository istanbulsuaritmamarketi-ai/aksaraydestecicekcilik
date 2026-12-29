<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'summary',
        'description',
        'care_tips',
        'base_price',
        'campaign_price',
        'stock_quantity',
        'badge',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'campaign_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): ?ProductImage
    {
        return $this->images->firstWhere('is_primary', true) ?: $this->images->first();
    }

    public function getPrimaryImageThumbAttribute(): string
    {
        $primary = $this->primaryImage();
        if ($primary && $primary->thumb_path) {
            return $primary->thumb_url;
        }

        return $this->image_url;
    }

    public function getPrimaryImageCardAttribute(): string
    {
        $primary = $this->primaryImage();
        if ($primary && $primary->card_path) {
            return $primary->card_url;
        }

        return $this->image_url;
    }

    /** Vitrin kartı görseli: oranı korunmuş, beyaz kenarlık eklenmemiş WebP; yoksa asıl görsel. */
    public function getVitrinGorseliAttribute(): string
    {
        $detay = $this->primaryImage()?->detail_path;

        return $detay && file_exists(storage_path('app/public/' . $detay))
            ? asset('storage/' . $detay)
            : $this->image_url;
    }

    public function getImageUrlAttribute(): string
    {
        $primary = $this->primaryImage();
        if ($primary) {
            // Yüksek çözünürlük ve kristal netlik için orijinal veya kart görseli
            if ($primary->original_path && file_exists(storage_path('app/public/' . $primary->original_path))) {
                return $primary->original_url;
            }
            if ($primary->card_path) {
                return $primary->card_url;
            }
            if ($primary->detail_path) {
                return $primary->detail_url;
            }
        }

        return asset('images/logo.png');
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->campaign_price !== null && $this->campaign_price > 0 && $this->campaign_price < $this->base_price) {
            return (float) $this->campaign_price;
        }

        return (float) $this->base_price;
    }

    public function hasDiscount(): bool
    {
        return $this->campaign_price !== null && $this->campaign_price > 0 && $this->campaign_price < $this->base_price;
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (! $this->hasDiscount() || $this->base_price <= 0) {
            return null;
        }

        return (int) round((($this->base_price - $this->campaign_price) / $this->base_price) * 100);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id', 'desc');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->active()->where('is_featured', true);
    }
}
