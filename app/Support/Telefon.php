<?php

namespace App\Support;

/** Panelden serbest yazılan telefon numaralarını bağlantı ve ekran biçimine çevirir. */
final class Telefon
{
    /** wa.me yalnızca ülke koduyla başlayan rakamları açar: "0555 123 45 67" → "905551234567". */
    public static function wa(?string $numara): string
    {
        $rakamlar = ltrim(preg_replace('/\D+/', '', (string) $numara) ?? '', '0');

        return strlen($rakamlar) === 10 ? '90'.$rakamlar : $rakamlar;
    }

    /** Ekranda okunaklı yazım: "905551234567" → "0555 123 45 67". Tanınmayan numara olduğu gibi kalır. */
    public static function yaz(?string $numara): string
    {
        return preg_match('/^90(\d{3})(\d{3})(\d{2})(\d{2})$/', self::wa($numara), $p) === 1
            ? "0{$p[1]} {$p[2]} {$p[3]} {$p[4]}"
            : trim((string) $numara);
    }
}
