<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Ödeme Bekleniyor',
            self::Paid => 'Ödendi',
            self::Failed => 'Başarısız',
            self::Refunded => 'İade Edildi',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-800 border-amber-200',
            self::Paid => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::Failed => 'bg-rose-brand-50 text-rose-brand-600 border-rose-brand-100',
            self::Refunded => 'bg-gray-100 text-gray-700 border-gray-200',
        };
    }
}
