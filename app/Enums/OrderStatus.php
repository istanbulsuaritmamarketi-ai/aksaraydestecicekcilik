<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Preparing = 'preparing';
    case PhotoReview = 'photo_review';
    case Approved = 'approved';
    case OnDelivery = 'on_delivery';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Yeni Sipariş',
            self::Preparing => 'Atölyede Hazırlanıyor',
            self::PhotoReview => 'Fotoğraf Onayında',
            self::Approved => 'Müşteri Onayladı',
            self::OnDelivery => 'Kuryede',
            self::Delivered => 'Teslim Edildi',
            self::Cancelled => 'İptal Edildi',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-800 border-amber-200',
            self::Preparing => 'bg-sky-50 text-sky-800 border-sky-200',
            self::PhotoReview => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            self::Approved => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::OnDelivery => 'bg-teal-50 text-teal-800 border-teal-200',
            self::Delivered => 'bg-green-100 text-green-900 border-green-300',
            self::Cancelled => 'bg-red-50 text-red-800 border-red-200',
        };
    }

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Preparing, self::Cancelled],
            self::Preparing => [self::PhotoReview, self::OnDelivery, self::Cancelled],
            self::PhotoReview => [self::Approved, self::Preparing, self::OnDelivery, self::Cancelled],
            self::Approved => [self::OnDelivery, self::Cancelled],
            self::OnDelivery => [self::Delivered, self::Cancelled],
            self::Delivered => [],
            self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function stepNumber(): int
    {
        return match ($this) {
            self::Pending => 1,
            self::Preparing => 2,
            self::PhotoReview => 3,
            self::Approved => 4,
            self::OnDelivery => 5,
            self::Delivered => 6,
            self::Cancelled => 0,
        };
    }
}
