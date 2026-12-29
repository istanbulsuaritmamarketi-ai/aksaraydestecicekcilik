<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    /** Google Haritalar eşitlemesinin yorumlara yazdığı bölge etiketi. */
    public const GOOGLE_ETIKETI = 'Google Doğrulanmış Müşteri';

    protected $fillable = [
        'customer_name',
        'rating',
        'comment',
        'source',
        'district',
        'is_verified',
        'is_active',
        'sort_order',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'reviewed_at' => 'date',
        ];
    }

    /** Yorum elle yazılmadı, Google Haritalar'dan eşitlendi. */
    public function googledanAlindi(): bool
    {
        return $this->source === 'google' && $this->district === self::GOOGLE_ETIKETI;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('reviewed_at');
    }
}
