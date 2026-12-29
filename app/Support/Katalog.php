<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Online satış kapalıyken site yalnızca ürün kataloğu olarak çalışır (bkz. config/katalog.php).
 *
 * Görünümler fiyat ve satış öğelerini @satisacik ile gizler. Buradaki temizleyiciler,
 * veritabanından gelen metinlerde (banner, ayar, blog, açıklama) kalan tutarları da siler.
 */
final class Katalog
{
    private const TUTAR = '(?:₺\s*\d[\d.,]*|\d[\d.,]*\s*(?:₺|TL\b|TRY\b|lira\b))';

    /** "Aynı gün teslimat", "2 saatte ekspres kurye", "90 dakikada kapınızda" gibi teslim vaatleri. */
    private const TESLIM_SOZU = '(?:ayn[ıI]\s+g[üÜ]n|\d+\s+(?:dakika|saat)\p{L}*)(?:\s+[\p{L}\d&]+){0,4}?\s+(?:tesl[iİ]m|g[öÖ]nder|kurye|kap[ıI]|sevd[iİ]k)\p{L}*';

    private const SATIS_SOZU = '/'.self::TUTAR.'|'.self::TESLIM_SOZU
        .'|sepet(?:e\s+(?:ekle|at)|im\b|in[iİ]z)|al[ıI][şŞ]ver[iİ][şŞ]\s+sepet|sat[ıI]n\s+al|kap[ıI]da\s+[öÖ]de|taks[iİ]t|kupon|kampanya|f[ıI]rsat|f[iİ]yat'
        .'|[iİ]nd[iİ]r[iİ]m|s[iİ]par[iİ]ş|[öÖ]deme|[üÜ]crets[iİ]z\s+(?:kargo|tesl[iİ]mat|g[öÖ]nder|montaj)/iu';

    /** "(3 × 200 TL = 600 TL)" ve "(KDV dahil)" gibi, cümleyi bozmadan çıkarılabilen parantez içi notlar. */
    private const PARANTEZ_NOTU = '/\s*\([^()]*(?:'.self::TUTAR.'|\bKDV\b)[^()]*\)/iu';

    /** Paragraf, madde ve başlık blokları. */
    private const BLOK = '#<(p|li|h[1-6])\b[^>]*>.*?</\1>#is';

    /** Ürünü satılık bir teklif olarak tanıtan schema.org alanları. */
    private const JSONLD_SATIS_ALANLARI = [
        'offers', 'price', 'lowPrice', 'highPrice', 'priceRange', 'priceCurrency', 'priceSpecification',
        'priceValidUntil', 'hasMerchantReturnPolicy', 'shippingDetails', 'paymentAccepted',
        'currenciesAccepted', 'hasOfferCatalog', 'makesOffer',
    ];

    public static function satisAcik(): bool
    {
        return (bool) config('katalog.satis_acik');
    }

    /** Metin fiyat, indirim veya sipariş çağrısı içeriyor mu? */
    public static function satisSozuVar(?string $metin): bool
    {
        return $metin !== null && preg_match(self::SATIS_SOZU, strip_tags($metin)) === 1;
    }

    /** Satış kapalıyken satış dili içeren metnin yerine tarafsız olanı döndürür. */
    public static function notr(?string $metin, ?string $yedek = null): ?string
    {
        return self::satisAcik() || ! self::satisSozuVar($metin) ? $metin : $yedek;
    }

    /** Düz metindeki tutarları siler; birden çok cümle varsa tutar geçen cümleyi çıkarır. */
    public static function tutarsiz(string $metin): string
    {
        if (preg_match('/'.self::TUTAR.'/iu', $metin) !== 1) {
            return $metin;
        }

        $metin = preg_replace('/\s*\([^()]*'.self::TUTAR.'[^()]*\)/iu', '', $metin) ?? $metin;
        $kalan = self::cumleleriEle($metin, '/'.self::TUTAR.'/iu');
        if ($kalan !== '') {
            return $kalan;
        }

        $metin = preg_replace(
            '/(?:sadece|yaln[ıI]zca)?\s*'.self::TUTAR.'(?:[\'’]\p{L}+)?(?:\s+başlayan(?:\s+fiyat\p{L}*)?)?/iu',
            '',
            $metin
        ) ?? $metin;

        return preg_replace('/[ \t]{2,}/', ' ', $metin) ?? $metin;
    }

    /** Satış kapalıyken metinden satış sözü geçen cümleleri çıkarır; hiçbiri kalmazsa yedeği verir. */
    public static function cumleler(string $metin, string $yedek): string
    {
        return self::notr($metin, self::cumleleriEle($metin, self::SATIS_SOZU) ?: $yedek);
    }

    /**
     * Satış kapalıyken içerikten satış sözü geçen madde, kısa paragraf ve cümleleri çıkarır.
     * Geriye okunacak bir şey kalmıyorsa yalnızca cümleler, o da olmazsa virgülle ayrılan öbekler elenir.
     */
    public static function icerik(string $metin): string
    {
        if (self::satisAcik()) {
            return $metin;
        }

        $metin = preg_replace(self::PARANTEZ_NOTU, '', $metin) ?? $metin;
        if (! self::satisSozuVar($metin)) {
            return $metin;
        }

        $kalan = preg_replace_callback(
            self::BLOK,
            fn (array $m): string => mb_strlen(strip_tags($m[0])) < 300 && self::satisSozuVar($m[0]) ? '' : $m[0],
            $metin
        ) ?? $metin;

        // Uzun paragraflar ve düz metin: yalnızca ilgili satır ya da cümle çıkar.
        $cumle = fn (string $satir): string => self::cumleleriEle($satir, self::SATIS_SOZU);
        $kalan = self::satirlariSuz($kalan, $cumle);
        if (mb_strlen(trim(strip_tags($kalan))) >= min(120, mb_strlen(trim(strip_tags($metin))) / 2)) {
            return $kalan;
        }

        $obek = fn (string $satir): string => $cumle($satir) ?: self::obekler($satir);
        foreach ([$cumle, $obek] as $suz) {
            $kalan = preg_replace_callback(self::BLOK, function (array $m) use ($suz): string {
                $blok = self::satirlariSuz($m[0], $suz);

                // Cümlesi atılınca geriye yalnızca "Teslimat:" gibi bir etiket kalan blok da çıkar.
                return $blok !== $m[0] && preg_match('/(?:^|:)$/u', trim(strip_tags($blok))) === 1 ? '' : $blok;
            }, $metin) ?? $metin;
            $kalan = self::satirlariSuz($kalan, $suz);
            if (trim(strip_tags($kalan)) !== '') {
                return $kalan;
            }
        }

        // Tek cümlelik tanıtım: atılacak öbek yoksa yalnızca teslim vaadi yumuşatılır.
        return preg_replace('/\bayn[ıI]\s+g[üÜ]n\s+tesl[iİ]m\s+ed[iİ]l\p{L}+/iu', 'hazırlanır', $metin) ?? $metin;
    }

    /** Etiketlere dokunmadan, satış sözü geçen metin satırlarını verilen süzgeçten geçirir. */
    private static function satirlariSuz(string $metin, callable $suz): string
    {
        $parcalar = preg_split('/(<[^>]+>)/', $metin, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$metin];
        foreach ($parcalar as $sira => $parca) {
            if ($sira % 2 === 0 && self::satisSozuVar($parca)) {
                $satirlar = [];
                foreach (preg_split('/\R/u', $parca) ?: [$parca] as $satir) {
                    $kalan = $suz($satir);
                    // Silinen satırın yeri boş kalmasın; metindeki boş satırlar korunur.
                    if ($kalan !== '' || trim($satir) === '') {
                        $satirlar[] = $kalan;
                    }
                }
                $parcalar[$sira] = preg_replace("/\n{3,}/", "\n\n", implode("\n", $satirlar));
            }
        }

        return implode('', $parcalar);
    }

    /**
     * Satış kapalıyken fiyat, ödeme ve sipariş sorularını listeden çıkarır.
     *
     * @template T of Collection
     *
     * @param  T  $sorular
     * @return T
     */
    public static function sorular(Collection $sorular): Collection
    {
        return self::satisAcik() ? $sorular : $sorular
            ->reject(fn (object $soru): bool => self::satisSozuVar($soru->question.' '.$soru->answer))
            ->values();
    }

    /** Satış kapalıyken arama motoruna giden açıklamadan satış sözü geçen cümleleri, olmazsa öbekleri çıkarır. */
    public static function aciklama(string $metin): string
    {
        if (self::satisAcik()) {
            return $metin;
        }

        $metin = self::katalogDili(preg_replace(self::PARANTEZ_NOTU, '', $metin) ?? $metin);
        if (! self::satisSozuVar($metin)) {
            return $metin;
        }

        return self::cumleleriEle($metin, self::SATIS_SOZU) ?: (self::obekler($metin) ?: self::baslik($metin));
    }

    /** Tek cümlede virgülle ayrılan öbeklerden satış sözü geçmeyenler, büyük harfle başlayarak. */
    private static function obekler(string $cumle): string
    {
        $kalan = rtrim(self::parcalariEle(explode(', ', $cumle), ', ', self::SATIS_SOZU), ' ,.');

        return self::buyukHarf(mb_substr($kalan, 0, 1)).mb_substr($kalan, 1);
    }

    private static function buyukHarf(string $harf): string
    {
        return mb_strtoupper(strtr($harf, ['i' => 'İ']));
    }

    /** Desene uyan cümleler atıldığında geriye kalan metin (hiçbiri kalmazsa boş). */
    private static function cumleleriEle(string $metin, string $desen): string
    {
        return self::parcalariEle(preg_split('/(?<=[.!?])\s+(?=[\p{Lu}\d%])/u', $metin) ?: [$metin], ' ', $desen);
    }

    /** @param  list<string>  $parcalar */
    private static function parcalariEle(array $parcalar, string $ayirac, string $desen): string
    {
        return implode($ayirac, array_filter($parcalar, fn (string $p): bool => preg_match($desen, $p) !== 1));
    }

    /** Sayfanın son çıktısında kalan tutarları, teklif verisini ve fiyat meta etiketlerini temizler. */
    public static function htmlTemizle(string $html): string
    {
        $html = preg_replace_callback(
            '#(<script\b[^>]*application/ld\+json[^>]*>)(.*?)(</script>)#is',
            function (array $m): string {
                $veri = json_decode($m[2], true);
                $veri = is_array($veri) ? self::jsonLdTemizle($veri) : [];

                return $veri === [] || (($veri['@type'] ?? '') === 'FAQPage' && empty($veri['mainEntity']))
                    ? ''
                    : $m[1].json_encode($veri, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP).$m[3];
            },
            $html
        ) ?? $html;

        $html = preg_replace('#<meta\b[^>]*\b(?:product|og):price[^>]*>#i', '', $html) ?? $html;

        $parcalar = preg_split(
            '#(<!--.*?-->|<(script|style|textarea)\b.*?</\2>|<(?:[^<>"\']++|"[^"]*+"|\'[^\']*+\')*+>)#is',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );
        if ($parcalar === false) {
            return $html;
        }

        $cikti = '';
        $baslikta = false;
        // Her eşleşme üç parça üretir: metin, etiket, (varsa) script/style/textarea adı.
        for ($i = 0, $n = count($parcalar); $i < $n; $i++) {
            $parca = $parcalar[$i];
            if ($parca === '') {
                continue;
            }
            if ($parca[0] === '<') {
                $cikti .= self::etiketTemizle($parca);
                $baslikta = stripos($parca, '<title') === 0;
                if (preg_match('/^<(script|style|textarea)\b/i', $parca) === 1) {
                    $i++;
                }

                continue;
            }
            $parca = self::tutarsiz($parca);
            $cikti .= $baslikta ? self::baslik($parca) : $parca;
        }

        return $cikti;
    }

    /**
     * @param  array<mixed>  $veri
     * @return array<mixed>
     */
    private static function jsonLdTemizle(array $veri): array
    {
        $temiz = [];
        foreach ($veri as $anahtar => $deger) {
            if (in_array($anahtar, self::JSONLD_SATIS_ALANLARI, true)) {
                continue;
            }
            if (is_array($deger)) {
                if (($deger['@type'] ?? '') === 'Question' && self::satisSozuVar(json_encode($deger, JSON_UNESCAPED_UNICODE) ?: '')) {
                    continue;
                }
                $deger = self::jsonLdTemizle($deger);
            } elseif (is_string($deger)) {
                $deger = $anahtar === 'description' ? self::aciklama(self::tutarsiz($deger)) : self::tutarsiz($deger);
            }
            $temiz[$anahtar] = $deger;
        }

        return array_is_list($veri) ? array_values($temiz) : $temiz;
    }

    private static function etiketTemizle(string $etiket): string
    {
        if (preg_match('/^<(?:script|style|textarea)\b/i', $etiket) === 1) {
            return $etiket;
        }

        $etiket = preg_replace('/\sdata-(?:[\w-]*-)?(?:price|fiyat)="[^"]*"/i', '', $etiket) ?? $etiket;

        return preg_replace_callback(
            '/\b(content|alt|title|placeholder|aria-label)="([^"]*)"/iu',
            function (array $m) use ($etiket): string {
                $deger = self::tutarsiz($m[2]);
                if (preg_match('/^<meta\b[^>]*(?:og:title|twitter:title)/i', $etiket) === 1) {
                    $deger = self::baslik($deger);
                } elseif (preg_match('/^<meta\b[^>]*description/i', $etiket) === 1) {
                    $deger = self::aciklama($deger);
                }

                return $m[1].'="'.$deger.'"';
            },
            $etiket
        ) ?? $etiket;
    }

    /** Satış kapalıyken başlıktan teslimat vaadini çıkarır, kalan satış adlarını katalog diline çevirir. */
    public static function baslik(string $baslik): string
    {
        if (self::satisAcik()) {
            return $baslik;
        }

        $baslik = preg_replace(
            ['/(?:\s*(?:[|•·,–—-]|&amp;|&)\s*|\s+ve\s+)'.self::TESLIM_SOZU.'/iu', '/'.self::TESLIM_SOZU.'\s*(?:[|•·,–—-]\s*)?/iu', '/\bayn[ıI]\s+g[üÜ]n\s+/iu'],
            '',
            $baslik
        ) ?? $baslik;

        return self::katalogDili($baslik);
    }

    /** "Taze Çiçek Siparişi" → "Taze Çiçek Kataloğu" */
    private static function katalogDili(string $metin): string
    {
        $metin = preg_replace('/\b(modelleri)\s*(?:ve|&amp;|&)\s*fiyatlar[ıi]/iu', '$1', $metin) ?? $metin;

        $metin = strtr($metin, [
            'Sipariş Hattı' => 'Bilgi Hattı', 'sipariş hattı' => 'bilgi hattı',
            'Siparişi' => 'Kataloğu', 'siparişi' => 'kataloğu',
            'Fiyatları' => 'Modelleri', 'fiyatları' => 'modelleri',
            'En Uygun Buketler' => 'Tasarım Buketler', 'en uygun buketler' => 'tasarım buketler', 'en uygun çiçekler' => 'mevsim çiçekleri',
        ]);

        // "Aynı gün taze çiçek siparişi" → "Taze çiçek kataloğu"
        return preg_replace_callback(
            '/\b(a)yn[ıI]\s+g[üÜ]n\s+(?=taze|canl[ıI]|[öÖ]zel|[çÇ][iİ][çÇ]ek|buket|(?:[\p{L}&]+\s+){0,3}katalo)(\p{L})/iu',
            fn (array $m): string => $m[1] === 'A' ? self::buyukHarf($m[2]) : $m[2],
            $metin
        ) ?? $metin;
    }
}
