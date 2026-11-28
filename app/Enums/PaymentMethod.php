<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CashOnDelivery = 'cash_on_delivery';
    case BankTransfer = 'bank_transfer';
    case PayTR = 'paytr';
    case PayPal = 'paypal';

    public function label(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Kapıda Ödeme (Nakit / POS)',
            self::BankTransfer => 'Havale / EFT ile Ödeme',
            self::PayTR => 'Kredi Kartı / Banka Kartı (Online PayTR)',
            self::PayPal => 'PayPal (Yurt Dışı / Gurbetçi Ödemesi)',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Çiçeğiniz adrese ulaştığında kapıda nakit veya POS cihazı ile temassız ödeyebilirsiniz.',
            self::BankTransfer => 'Sipariş sonrası verilen IBAN hesabımıza sipariş numaranızı belirterek ödeme yapabilirsiniz.',
            self::PayTR => 'PayTR 256-Bit SSL ve 3D Secure güvencesiyle tüm banka ve kredi kartlarıyla anında ödeme.',
            self::PayPal => 'Avrupa ve yurt dışından PayPal hesabınız veya uluslararası kredi kartlarınızla hızlı ve güvenli ödeme.',
        };
    }
}
