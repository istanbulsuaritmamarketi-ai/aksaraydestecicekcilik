<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DeliveryRegion extends Model
{
    protected $fillable = [
        'city',
        'name',
        'slug',
        'fee',
        'min_order_amount',
        'estimated_delivery_time',
        'seo_title',
        'seo_description',
        'seo_content',
        'landmarks',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function boot(): void
    {
        parent::boot();

        static::saving(function (DeliveryRegion $region) {
            if (empty($region->slug)) {
                $region->slug = \Illuminate\Support\Str::slug($region->name);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }
}
