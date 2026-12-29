<?php

namespace App\Http\Middleware;

use App\Support\Katalog;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Online satış kapalıyken sepet ve ödeme adreslerini durdurur, kalan sayfalardan fiyatları temizler.
 *
 * PayTR geri bildirimi, sipariş takibi ve sipariş sonuç sayfaları bilerek açıktır:
 * satış kapanmadan önce verilmiş siparişler tamamlanabilsin.
 */
class SatisKapaliyken
{
    private const KAPALI_ADRESLER = [
        'sepet', 'sepet/*', 'siparis', 'odeme/paytr/*', 'kendi-buketini-tasarla',
    ];

    /** Yönetim ekranları ile müşterinin kendi geçmiş siparişini gösteren sayfalar. */
    private const TUTAR_GOREBILENLER = [
        'admin', 'admin/*', 'usta', 'usta/*', 'hesabim',
        'siparis/basarili/*', 'siparis/takip', 'siparis/takip/*', 'siparis/onay/*', 'siparis/gorsel/*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (Katalog::satisAcik()) {
            return $next($request);
        }

        if ($request->is(...self::KAPALI_ADRESLER) && ! $request->routeIs('checkout.paytr.callback')) {
            return $request->expectsJson() || $request->ajax()
                ? response()->json(['success' => false, 'message' => 'Online satışımız şu an kapalı.'], 403)
                : redirect()->route('catalog.all', status: 303);
        }

        if ($request->is(...self::TUTAR_GOREBILENLER)) {
            return $next($request);
        }

        $this->fiyatSuzgeciniKaldir($request);

        return $this->temizle($next($request));
    }

    /** Fiyat aralığı süzgeci ve fiyata göre sıralama, gizlenen fiyatı dolaylı yoldan ele verir. */
    private function fiyatSuzgeciniKaldir(Request $request): void
    {
        foreach ($request->query->all() as $ad => $deger) {
            $fiyataGore = in_array($ad, ['min_price', 'max_price'], true)
                || (in_array($ad, ['sort', 'sirala'], true) && is_string($deger) && preg_match('/price|fiyat|indirim/i', $deger) === 1);

            if ($fiyataGore) {
                $request->query->remove($ad);
            }
        }
    }

    private function temizle(Response $response): Response
    {
        if ($response instanceof JsonResponse) {
            $veri = $response->getData(true);

            return is_array($veri) ? $response->setData($this->fiyatsiz($veri)) : $response;
        }

        $tur = strtolower((string) $response->headers->get('Content-Type', 'text/html'));
        $icerik = $response->getContent();
        if (is_string($icerik) && $icerik !== '' && str_contains($tur, 'text/html')) {
            $response->setContent(Katalog::htmlTemizle($icerik));
        }

        return $response;
    }

    /**
     * @param  array<mixed>  $veri
     * @return array<mixed>
     */
    private function fiyatsiz(array $veri): array
    {
        foreach ($veri as $anahtar => $deger) {
            if (is_string($anahtar) && preg_match('/price|discount|saving|_fee$|threshold|coupon|amount/i', $anahtar) === 1) {
                $veri[$anahtar] = null;
            } elseif (is_array($deger)) {
                $veri[$anahtar] = $this->fiyatsiz($deger);
            } elseif (is_string($deger)) {
                $veri[$anahtar] = Katalog::tutarsiz($deger);
            }
        }

        return $veri;
    }
}
