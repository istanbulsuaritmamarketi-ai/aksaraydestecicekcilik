<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('deste.nav_categories');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('deste.nav_categories');
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path && (file_exists(public_path('storage/' . $this->image_path)) || file_exists(storage_path('app/public/' . $this->image_path)))) {
            return asset('storage/' . $this->image_path);
        }

        // Eğer kategoriye özel görsel yüklenmemişse, kategorideki ilk aktif ürünün görselini göster
        $firstProduct = $this->products()->where('is_active', true)->with('images')->first();
        if ($firstProduct && $firstProduct->primary_image_thumb) {
            return $firstProduct->primary_image_thumb;
        }

        return asset('images/logo.png');
    }
}
