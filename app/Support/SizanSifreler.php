<?php

namespace App\Support;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

/** Kod deposuna düz yazıyla girmiş şifrelerin yönetim hesaplarında kullanılmasını önler. */
final class SizanSifreler
{
    public const UYARI = 'Bu şifre internete sızdığı için kapatıldı. Yeni şifre vermek için sunucunun '
        .'terminalinde "php artisan admin:sifre" komutunu çalıştırın.';

    public static function iceriyor(#[\SensitiveParameter] string $sifre): bool
    {
        return in_array(hash('sha256', $sifre), (array) config('guvenlik.sizan_sifreler'), true);
    }

    /** Tohumlayıcının yeni oluşturacağı yönetim hesabı için ayardaki ya da rastgele üretilen şifre. */
    public static function ilkSifre(?Command $komut, string $hesap): string
    {
        $sifre = (string) config('guvenlik.ilk_yonetici_sifresi');
        if ($sifre === '') {
            $sifre = Str::password(20, symbols: false);
            $komut?->warn("{$hesap} için ilk şifre: {$sifre} (bir daha gösterilmez)");
        }

        return $sifre;
    }
}
