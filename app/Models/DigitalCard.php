<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DigitalCard extends Model
{
    protected $fillable = [
        'order_id',
        'qr_token',
        'sender_name',
        'recipient_name',
        'title',
        'message',
        'media_type',
        'media_url',
        'theme',
        'music_preset',
        'view_count',
        'first_viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'view_count' => 'integer',
            'first_viewed_at' => 'datetime',
        ];
    }

    public static function generateToken(): string
    {
        return strtolower(Str::random(16));
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getUrlAttribute(): string
    {
        return route('digital_card.show', $this->qr_token);
    }

    public function getQrCodeImageUrlAttribute(): string
    {
        $encoded = urlencode($this->url);

        return "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={$encoded}&format=svg&color=18201a";
    }

    public function recordView(): void
    {
        $this->increment('view_count');

        if (! $this->first_viewed_at) {
            $this->update(['first_viewed_at' => now()]);
        }
    }
}
