<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CustomBouquetItem extends Model
{
    protected $fillable = [
        'type',
        'key',
        'name',
        'price',
        'description',
        'color_code',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (CustomBouquetItem $item) {
            if (empty($item->key)) {
                $item->key = Str::slug($item->name, '_');
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format((float) $this->price, 2, ',', '.') . ' ₺';
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, 'http')) {
                return $this->image_path;
            }
            if (file_exists(public_path($this->image_path))) {
                return asset($this->image_path);
            }
            if (file_exists(storage_path('app/public/' . ltrim($this->image_path, '/')))) {
                return asset('storage/' . ltrim($this->image_path, '/'));
            }
        }

        $namedVisual = "storage/bouquet/{$this->type}_{$this->key}.webp";
        if (file_exists(public_path($namedVisual))) {
            return asset($namedVisual);
        }

        return asset('images/logo.png');
    }
}
