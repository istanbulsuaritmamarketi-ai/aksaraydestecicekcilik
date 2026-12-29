<?php

namespace App\Support;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Bir siparişin kişisel bilgilerini kimin görebileceğine karar verir.
 *
 * Sipariş numarası tek başına yetmez: siparişi veren oturum, hesabın sahibi, yönetim,
 * müşteriye giden bağlantıdaki anahtar ya da müşterinin telefonunun son 4 hanesi aranır.
 */
final class SiparisErisimi
{
    private const OTURUM = 'gorulebilen_siparisler';

    private const TELEFON_DENEME_SINIRI = 8;

    public static function ver(Request $request, Order $order): void
    {
        $request->session()->put(self::OTURUM.'.'.$order->id, true);
    }

    public static function var(Request $request, Order $order): bool
    {
        $kullanici = $request->user();
        if ($kullanici && (! $kullanici->isCustomer() || (int) $order->user_id === (int) $kullanici->id)) {
            return true;
        }

        if ($request->session()->has(self::OTURUM.'.'.$order->id)) {
            return true;
        }

        $anahtar = $request->input('t', $request->input('token'));
        if (is_string($anahtar) && $order->approval_token && hash_equals($order->approval_token, $anahtar)) {
            self::ver($request, $order);

            return true;
        }

        return false;
    }

    /** Müşterinin telefonunun son 4 hanesi doğruysa siparişi bu oturuma açar. */
    public static function telefonlaAc(Request $request, Order $order, string $telefon): bool
    {
        $son4 = fn (?string $numara): string => substr(preg_replace('/\D/', '', (string) $numara) ?? '', -4);
        $sayac = 'siparis-telefon:'.$order->id;

        if (strlen($son4($telefon)) !== 4 || RateLimiter::tooManyAttempts($sayac, self::TELEFON_DENEME_SINIRI)) {
            return false;
        }

        if (! hash_equals($son4($order->customer_phone), $son4($telefon))) {
            RateLimiter::hit($sayac, 3600);

            return false;
        }

        self::ver($request, $order);

        return true;
    }
}
