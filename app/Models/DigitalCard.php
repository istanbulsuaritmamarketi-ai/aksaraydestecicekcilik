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

    /** YouTube veya Spotify bağlantısının gömülebilir adresi; başka her adres için null. */
    public static function gomulebilirAdres(mixed $adres): ?string
    {
        $adres = is_string($adres) ? trim($adres) : '';
        $sunucu = strtolower((string) parse_url($adres, PHP_URL_HOST));
        if (strtolower((string) parse_url($adres, PHP_URL_SCHEME)) !== 'https') {
            return null;
        }

        if (in_array($sunucu, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtu.be'], true)) {
            return preg_match('~(?:youtu\.be/|/(?:embed|shorts|live|v)/|[?&]v=)([\w-]{11})(?![\w-])~', $adres, $m) === 1
                ? 'https://www.youtube.com/embed/'.$m[1]
                : null;
        }

        return $sunucu === 'open.spotify.com'
            && preg_match('~/(track|album|playlist|episode|show|artist)/([A-Za-z0-9]+)~', $adres, $m) === 1
                ? "https://open.spotify.com/embed/{$m[1]}/{$m[2]}"
                : null;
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
