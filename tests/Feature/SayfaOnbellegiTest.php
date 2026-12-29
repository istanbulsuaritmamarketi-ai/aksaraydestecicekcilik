<?php

namespace Tests\Feature;

use App\Http\Middleware\GuestPageCache;
use ReflectionMethod;
use Tests\TestCase;

class SayfaOnbellegiTest extends TestCase
{
    public function test_sikistirma_alpine_kodundaki_satir_sonlarini_korur(): void
    {
        $html = "<div x-data=\"{ a: 1, // açıklama\n  b: 2 }\">\n   <p>Metin   burada</p>\n<!-- not --><!--email_off-->x</div>";

        $sonuc = (new ReflectionMethod(GuestPageCache::class, 'compactHtml'))->invoke(null, $html);

        $this->assertStringContainsString("// açıklama\n  b: 2 }", $sonuc);
        $this->assertStringContainsString('<p>Metin burada</p>', $sonuc);
        $this->assertStringContainsString('<!--email_off-->', $sonuc);
        $this->assertStringNotContainsString('<!-- not -->', $sonuc);
    }

    public function test_optimize_clear_hazir_sayfalari_da_siler(): void
    {
        $dosya = storage_path('framework/page-cache/sayfa-onbellegi-testi.html');
        if (! is_dir(dirname($dosya))) {
            mkdir(dirname($dosya), 0775, true);
        }
        file_put_contents($dosya, 'eski sayfa');

        $this->artisan('sayfa-onbellegi:temizle')->assertSuccessful();

        $this->assertFileDoesNotExist($dosya);
    }
}
