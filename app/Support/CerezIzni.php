<?php

namespace App\Support;

/** Ölçüm ve reklam kodları yalnızca ziyaretçi çerezleri kabul ettikten sonra çalışır (KVKK). */
final class CerezIzni
{
    /**
     * Panelden elle eklenen kodları onaya bağlar: <script> etiketlerini tarayıcının çalıştırmadığı "text/plain"
     * türüne çevirir, components/cerez-izni bunları onaydan sonra çalıştırır. JSON-LD ve doğrulama <meta>
     * etiketleri olduğu gibi kalır; onay sorulamayan <noscript> pikselleri çıkarılır.
     */
    public static function bagla(?string $kod): string
    {
        $kod = preg_replace('#<noscript\b.*?</noscript>#is', '', (string) $kod) ?? '';

        return preg_replace_callback(
            '#<script\b([^>]*)>(.*?)</script>#is',
            fn (array $m): string => preg_match('#\btype\s*=\s*["\']?application/(?:ld\+)?json#i', $m[1]) === 1
                ? $m[0]
                : '<script type="text/plain" data-cerez'.$m[1].'>'.$m[2].'</script>',
            $kod
        ) ?? '';
    }
}
