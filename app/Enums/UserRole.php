<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Craftsman = 'craftsman';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Yönetici',
            self::Craftsman => 'Atölye Ustası',
            self::Customer => 'Müşteri',
        };
    }

    public function homeRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Craftsman => 'craftsman.index',
            self::Customer => 'customer.account',
        };
    }
}
