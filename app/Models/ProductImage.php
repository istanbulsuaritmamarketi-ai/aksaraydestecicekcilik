<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'original_path',
        'thumb_path',
        'card_path',
        'detail_path',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getThumbUrlAttribute(): string
    {
        return asset('storage/' . $this->thumb_path);
    }

    public function getCardUrlAttribute(): string
    {
        return asset('storage/' . $this->card_path);
    }

    public function getDetailUrlAttribute(): string
    {
        return asset('storage/' . $this->detail_path);
    }
}
