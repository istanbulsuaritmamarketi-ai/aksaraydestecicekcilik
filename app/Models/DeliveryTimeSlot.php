<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class DeliveryTimeSlot extends Model
{
    public const SAME_DAY_BUFFER_MINUTES = 30;
    protected $fillable = [
        'title',
        'start_time',
        'end_time',
        'extra_fee',
        'is_vip',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'extra_fee' => 'decimal:2',
            'is_vip' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('start_time');
    }

    /**
     * Seçilen teslimat tarihi için bu saat diliminin sipariş verilebilir olup olmadığını döndürür.
     * Bugün seçiliyse ve bitiş saatine hazırlık payından (30 dk) az kalmışsa ya da saat geçmişse false döner.
     */
    public function isAvailableForDate(string $deliveryDate, int $bufferMinutes = self::SAME_DAY_BUFFER_MINUTES): bool
    {
        if (! $this->is_active) {
            return false;
        }

        try {
            $targetDay = Carbon::parse($deliveryDate)->startOfDay();
        } catch (\Throwable) {
            return false;
        }

        $today = Carbon::today();
        if ($targetDay->lt($today)) {
            return false;
        }

        // Yarın ve sonraki günler için saat dilimi her zaman açıktır
        if ($targetDay->gt($today)) {
            return true;
        }

        $endTimeStr = trim((string) $this->end_time);
        if (! preg_match('/^\d{1,2}:\d{2}/', $endTimeStr)) {
            return true;
        }

        $slotEnd = $today->copy()->setTimeFromTimeString($endTimeStr);
        $cutoff = $slotEnd->copy()->subMinutes(max(0, $bufferMinutes));

        return Carbon::now()->lt($cutoff);
    }
}
