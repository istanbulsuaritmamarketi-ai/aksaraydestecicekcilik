<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\Katalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Online satış kapalıyken (SATIS_ACIK=false) ürünler görünür, fiyat ve satış görünmez. */
class KatalogModuTest extends TestCase
{
    use RefreshDatabase;

    private Product $urun;

    protected function setUp(): void
    {
        parent::setUp();
        config(['katalog.satis_acik' => false]);

        $kategori = Category::create(['name' => 'Deneme Kategorisi', 'slug' => 'deneme-kategorisi', 'is_active' => true]);
        $this->urun = Product::create([
            'category_id' => $kategori->id,
            'name' => 'Deneme Ürünü',
            'slug' => 'deneme-urunu',
            'base_price' => 7431,
            'description' => 'Uzun açıklama.',
            'is_active' => true,
        ]);
    }

    public function test_urunler_gorunur_ama_fiyat_ve_sepet_gorunmez(): void
    {
        $adresler = [
            route('home'),
            route('catalog.all'),
            route('catalog.category', 'deneme-kategorisi'),
            route('catalog.product', $this->urun->slug),
        ];

        foreach ($adresler as $adres) {
            $this->get($adres)->assertOk()
                ->assertDontSee('7.431')
                ->assertDontSee('7431')
                ->assertDontSee('₺')
                ->assertDontSee('Sepete Ekle')
                ->assertDontSee('"offers"', false)
                ->assertDontSee('href="'.route('cart.index').'"', false);
        }

        $this->get(route('catalog.product', $this->urun->slug))
            ->assertSee('Deneme Ürünü')
            ->assertSee('Online satışımız yakında açılıyor');
    }

    public function test_satis_acilinca_fiyat_geri_gelir(): void
    {
        config(['katalog.satis_acik' => true]);

        $this->get(route('catalog.product', $this->urun->slug))->assertOk()
            ->assertSee('7.431')
            ->assertDontSee('Online satışımız yakında açılıyor');
    }

    public function test_kapali_modda_fiyat_siralamasi_fiyati_ele_vermez(): void
    {
        $this->get(route('catalog.all', ['sirala' => 'indirimli']))->assertOk()->assertSee('Deneme Ürünü');

        config(['katalog.satis_acik' => true]);
        $this->get(route('catalog.all', ['sirala' => 'indirimli']))->assertOk()->assertDontSee('Deneme Ürünü');
    }

    public function test_kapali_modda_teslimat_sozu_verilmez(): void
    {
        $this->assertSame('<title>Kadıköy Çiçekçi</title>', Katalog::htmlTemizle('<title>Aynı Gün Teslimat | Kadıköy Çiçekçi</title>'));
        $this->assertTrue(Katalog::satisSozuVar('İstanbul içi 90 dakikada kurye ile teslim'));
        $this->assertFalse(Katalog::satisSozuVar('Saplarını kesip 15 dakika suda bekletin'));
    }

    public function test_sepet_ve_odeme_adresleri_kapalidir(): void
    {
        foreach (['/sepet', '/siparis', '/odeme/paytr/DST-1', '/kendi-buketini-tasarla'] as $adres) {
            $this->get($adres)->assertRedirect(route('catalog.all'));
        }

        $this->postJson(route('cart.store'), ['product_id' => $this->urun->id, 'quantity' => 1])->assertForbidden();
        $this->post(route('checkout.store'))->assertRedirect(route('catalog.all'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_bekleyen_odeme_bildirimi_ve_siparis_takibi_acik_kalir(): void
    {
        $this->post(route('checkout.paytr.callback'))->assertStatus(400);
        $this->get(route('checkout.track'))->assertOk();
    }

    public function test_metinlerde_kalan_tutarlar_temizlenir(): void
    {
        $temiz = Katalog::htmlTemizle('<p>Taze güller. Sadece 1.250 ₺ ödeyin.</p>');

        $this->assertSame('<p>Taze güller.</p>', $temiz);
    }

    public function test_site_aciklamasindaki_teslim_vaadi_yumusatilir(): void
    {
        $this->assertSame('Atölyemiz — Taze Çiçek, Gül Buketleri ve Orkide', Katalog::aciklama('Atölyemiz — Aynı Gün Taze Çiçek, Gül Buketleri ve Orkide'));
        $this->assertSame('Taze çiçek kataloğu.', Katalog::aciklama('Aynı gün taze çiçek siparişi.'));
    }

    public function test_urun_metninde_tutar_notu_ve_teslim_vaadi_kalmaz(): void
    {
        $this->assertSame('Cam vazoda 3 kırmızı gül ve papatya.', Katalog::icerik('Cam vazoda 3 kırmızı gül (3 × 200 TL = 600 TL) ve papatya.'));
        $this->assertSame('Beyaz lilyum buketi.', Katalog::icerik('Beyaz lilyum buketi (KDV dahil).'));
        $this->assertSame('Beyaz lilyum buketi.', Katalog::icerik('Beyaz lilyum buketi. %20 KDV dahil net fiyattır.'));
        $this->assertSame("• Ambalaj: Mat kağıt\n• Boyut: 45 cm", Katalog::icerik("• Ambalaj: Mat kağıt\n• Fiyatlandırma: KDV dahil\n• Boyut: 45 cm"));
        $this->assertSame('<p>Kuru portakal detaylı mor orkide hazırlanır.</p>', Katalog::icerik('<p>Kuru portakal detaylı mor orkide aynı gün teslim edilir.</p>'));
        $this->assertSame('Renkli hüsnüyusuflar hasır sepette.', Katalog::icerik('Renkli hüsnüyusuflar hasır sepette.'));
        $this->assertSame('<p>11 kırmızı gül.</p>', Katalog::icerik('<p>11 kırmızı gül.</p><p><strong>Teslimat:</strong> Kart notuyla aynı gün teslim edilir.</p>'));
    }

    public function test_icerikten_yalnizca_satis_sozleri_cikar(): void
    {
        config(['katalog.satis_acik' => false]);
        $tanitim = str_repeat('Her tasarım atölyemizde özenle hazırlanır. ', 9);

        $this->assertSame(
            "<p>{$tanitim}</p><ul><li>Doğal malzeme</li></ul>",
            Katalog::icerik("<p>{$tanitim}</p><p>KAMPANYALARIMIZ</p><ul><li>Kapıda ödeme</li><li>Doğal malzeme</li></ul>")
        );
        $this->assertSame(trim($tanitim).' Bakımı kolaydır.', Katalog::icerik($tanitim.'Sepette %10 indirim var. Bakımı kolaydır.'));
        $this->assertSame('Kampanya', Katalog::icerik('Kampanya'));

        config(['katalog.satis_acik' => true]);
        $this->assertSame('Kapıda ödeme var.', Katalog::icerik('Kapıda ödeme var.'));
    }
}
