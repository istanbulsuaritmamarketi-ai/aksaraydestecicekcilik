<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class CardNote extends Model
{
    protected $fillable = [
        'category',
        'title',
        'content',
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

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('title');
    }

    /**
     * @return Collection<string, Collection<int, CardNote>>
     */
    public static function groupedByCategory(): Collection
    {
        return self::active()->get()->groupBy('category');
    }
}
