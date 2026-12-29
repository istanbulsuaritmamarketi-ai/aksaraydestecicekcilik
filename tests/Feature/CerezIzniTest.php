<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\CerezIzni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CerezIzniTest extends TestCase
{
    use RefreshDatabase;

    public function test_olcum_kodlari_cerez_onayindan_once_calismaz(): void
    {
        $html = $this->anaSayfa([
            'google_analytics_id' => 'G-TEST123456',
            'meta_pixel_id' => '111222333444555',
            'header_scripts' => '<meta name="google-site-verification" content="dogrulama"><script>elleEklenen()</script>'
                .'<noscript><img src="https://www.facebook.com/tr?id=1"></noscript>',
        ]);

        $this->assertStringContainsString('gtag/js?id=G-TEST123456', $html);
        $this->assertStringContainsString('if (loaded || !window.cerezIzni()) return;', $html);
        $this->assertDoesNotMatchRegularExpression('#<script\b[^>]*src=["\'][^"\']*(?:googletagmanager|facebook|clarity)#i', $html);

        $this->assertStringContainsString('<script type="text/plain" data-cerez>elleEklenen()</script>', $html);
        $this->assertStringContainsString('name="google-site-verification"', $html);
        $this->assertStringNotContainsString('facebook.com/tr?', $html);
    }

    public function test_ziyaretci_secim_yapabilir_ve_sonradan_degistirebilir(): void
    {
        $html = $this->anaSayfa([]);

        $this->assertStringContainsString("localStorage.getItem('deste_cookie_consent') === 'all'", $html);
        $this->assertStringContainsString("dispatchEvent(new Event('cerez-kabul'))", $html);
        $this->assertStringContainsString('@cerez-ayar.window=', $html);
        $this->assertStringContainsString("dispatchEvent(new Event('cerez-ayar'))", $html);
    }

    public function test_yalnizca_calisan_betikler_bekletilir(): void
    {
        $veri = '<script type="application/ld+json">{"@type":"Florist"}</script>';
        $this->assertSame($veri, CerezIzni::bagla($veri));
        $this->assertSame('', CerezIzni::bagla(null));
        $this->assertSame(
            '<script type="text/plain" data-cerez async src="https://ornek.test/a.js"></script>',
            CerezIzni::bagla('<script async src="https://ornek.test/a.js"></script>')
        );
        $this->assertSame(
            '<script type="text/plain" data-cerez>var s = "<script src=x>";</script>',
            CerezIzni::bagla('<script>var s = "<script src=x>";</script>')
        );
    }
    public function test_ornek_kurulumdan_kalan_kimlikler_temizlenir(): void
    {
        Setting::updateOrCreate(['key' => 'meta_pixel_id'], ['value' => '123456789012345']);
        Setting::updateOrCreate(['key' => 'google_analytics_id'], ['value' => 'G-GERCEK1234']);

        (require database_path('migrations/2026_12_29_000001_clear_placeholder_tracking_ids.php'))->up();

        $this->assertSame('', Setting::where('key', 'meta_pixel_id')->value('value'));
        $this->assertSame('G-GERCEK1234', Setting::where('key', 'google_analytics_id')->value('value'));
    }

    /** @param  array<string, string>  $ayarlar */
    private function anaSayfa(array $ayarlar): string
    {
        foreach ($ayarlar as $anahtar => $deger) {
            Setting::updateOrCreate(['key' => $anahtar], ['value' => $deger]);
        }
        cache()->flush();

        return (string) $this->get('/')->assertOk()->getContent();
    }
}
