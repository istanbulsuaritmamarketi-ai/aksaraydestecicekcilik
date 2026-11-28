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

    public function getOriginalUrlAttribute(): string
    {
        $path = $this->original_path ?: ($this->detail_path ?: $this->card_path);
        return asset('storage/' . $path);
    }

    public function getThumbUrlAttribute(): string
    {
        $path = $this->thumb_path ?: ($this->card_path ?: $this->original_path);
        return asset('storage/' . $path);
    }

    public function getCardUrlAttribute(): string
    {
        $path = $this->card_path ?: ($this->original_path ?: $this->detail_path);
        return asset('storage/' . $path);
    }

    public function getDetailUrlAttribute(): string
    {
        // En yüksek çözünürlük için orijinal görseli veya yüksek çözünürlüklü detail görselini döndürür
        $path = $this->original_path ?: ($this->detail_path ?: $this->card_path);
        return asset('storage/' . $path);
    }
}
