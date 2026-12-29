<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Models\CustomBouquetItem;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\GooglePlacesReviewService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomBouquetAndLegalAndGoogleSyncTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    /** @var list<string> */
    private array $yuklenenler = [];

    protected function tearDown(): void
    {
        // Yüklenen görseller public/ altına da kopyalanır; test geride dosya bırakmasın.
        foreach ($this->yuklenenler as $yol) {
            @unlink(public_path($yol));
        }
        @rmdir(public_path('bouquet'));

        parent::tearDown();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('role', 'admin')->first();
    }

    public function test_admin_can_view_custom_bouquet_items_and_manage_them(): void
    {
        // 1. Panel listesi
        $response = $this->actingAs($this->admin)->get(route('admin.custom_bouquet.index'));
        $response->assertStatus(200);
        $response->assertSee('Buket Tasarım Elemanları');
        $response->assertSee('Ekvador Kırmızı Gül');
        $response->assertSee('Mat Lüks Siyah Kağıt');

        // 2. Yeni malzeme ekleme (Şakayık Çiçeği + Fotoğraf)
        Storage::fake('public');
        $fakeImage = UploadedFile::fake()->create('sakayik.jpg', 100, 'image/jpeg');

        $storeRes = $this->actingAs($this->admin)->post(route('admin.custom_bouquet.store'), [
            'type' => 'flower',
            'name' => 'İthal Pembe Şakayık',
            'price' => 85.00,
            'description' => 'Mevsimlik lüks iri açan şakayık dalları',
            'color_code' => '#f472b6',
            'image' => $fakeImage,
        ]);
        $storeRes->assertRedirect(route('admin.custom_bouquet.index'));
        $this->assertDatabaseHas('custom_bouquet_items', [
            'name' => 'İthal Pembe Şakayık',
            'type' => 'flower',
            'price' => 85.00,
            'is_active' => true,
        ]);

        $item = CustomBouquetItem::where('name', 'İthal Pembe Şakayık')->firstOrFail();
        $this->assertNotNull($item->image_path);
        $this->assertStringContainsString('bouquet/', $item->image_path);
        $this->yuklenenler[] = $item->image_path;

        // 3. Fiyat ve fotoğraf güncelleme
        $newFakeImage = UploadedFile::fake()->create('sakayik_yeni.png', 100, 'image/png');
        $updateRes = $this->actingAs($this->admin)->put(route('admin.custom_bouquet.update', $item), [
            'name' => 'İthal Pembe Şakayık',
            'price' => 95.00,
            'description' => 'Özel ithal şakayık',
            'color_code' => '#f472b6',
            'sort_order' => 1,
            'image' => $newFakeImage,
        ]);
        $updateRes->assertRedirect(route('admin.custom_bouquet.index'));
        $this->yuklenenler[] = $item->fresh()->image_path;
        $this->assertDatabaseHas('custom_bouquet_items', [
            'id' => $item->id,
            'price' => 95.00,
        ]);

        // 4. Stok dışı / pasife alma toggle
        $toggleRes = $this->actingAs($this->admin)->patch(route('admin.custom_bouquet.toggle', $item));
        $toggleRes->assertStatus(302);
        $this->assertFalse($item->fresh()->is_active);

        // 5. Silme
        $deleteRes = $this->actingAs($this->admin)->delete(route('admin.custom_bouquet.destroy', $item));
        $deleteRes->assertStatus(302);
        $this->assertDatabaseMissing('custom_bouquet_items', ['id' => $item->id]);
    }

    public function test_custom_bouquet_builder_uses_database_items_dynamically(): void
    {
        // Yeni bir ambalaj ekleyelim
        CustomBouquetItem::create([
            'type' => 'wrapping',
            'key' => 'altin_yaldiz_ambalaj',
            'name' => 'Altın Yaldızlı Tasarım Ambalaj',
            'price' => 75.00,
            'color_code' => '#eab308',
            'is_active' => true,
            'sort_order' => 99,
        ]);

        $response = $this->get(route('custom_bouquet.index'));
        $response->assertStatus(200);
        $response->assertSee('Altın Yaldızlı Tasarım Ambalaj');

        // Pasif yapıldığında sayfadan kalkmalı
        $item = CustomBouquetItem::where('key', 'altin_yaldiz_ambalaj')->first();
        $item->update(['is_active' => false]);

        $responseAfter = $this->get(route('custom_bouquet.index'));
        $responseAfter->assertStatus(200);
        $responseAfter->assertDontSee('Altın Yaldızlı Tasarım Ambalaj');
    }

    public function test_custom_bouquet_builder_supports_multi_flower_stems_and_white_ribbon(): void
    {
        // 5 Kırmızı Gül (5 * 45 = 225) + 3 Lisyantus & Lilyum (3 * 70 = 210) + Okaliptüs (80) + Mat Siyah (0) + Saf Beyaz Saten (0) = 515.00 ₺
        $response = $this->post(route('custom_bouquet.store'), [
            'flower_counts' => [
                'kirmizi_gul' => 5,
                'lisyantus_lilyum' => 3,
            ],
            'greenery' => 'okaliptus',
            'wrapping' => 'mat_siyah',
            'ribbon' => 'beyaz_saten',
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('status');

        $cartResponse = $this->get(route('cart.index'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('5 Dal Ekvador Kırmızı Gül');
        $cartResponse->assertSee('3 Dal Lisyantus &amp; Kokulu Lilyum', false);
        $cartResponse->assertSee('Saf Beyaz Saten Kurdele');
        $cartResponse->assertSee('515,00');
    }

    public function test_admin_settings_updates_bank_iban_tax_info_and_announcement(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.settings.store'), [
            'site_name' => 'Deste Çiçekçilik Aksaray',
            'bank_name' => 'Kuveyt Türk — Aksaray Şubesi',
            'bank_account_holder' => 'Yunus Kargın Çiçekçilik',
            'bank_iban' => 'TR99 0020 5000 0099 8877 6655 44',
            'tax_office' => 'Aksaray Vergi Dairesi Müdürlüğü',
            'tax_number' => '9876543210',
            'mersis_number' => '0987654321000001',
            'trade_registry_number' => 'TSO - 99887',
            'announcement_text' => 'Anneler Gününe Özel Aksaray İçi Ücretsiz Hızlı Kurye Teslimatı!',
            'instagram_url' => 'https://instagram.com/destecicek_aksaray',
        ]);

        $response->assertStatus(302);

        // Vitrinde duyuru bandı güncellenmeli
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee('Anneler Gününe Özel Aksaray İçi Ücretsiz Hızlı Kurye Teslimatı!');
        $homeRes->assertSee('https://instagram.com/destecicek_aksaray');

        // Mesafeli Satış Sözleşmesi resmi vergi bilgilerini göstermeli
        $legalRes = $this->get(route('legal.distance_sales'));
        $legalRes->assertStatus(200);
        $legalRes->assertSee('Aksaray Vergi Dairesi Müdürlüğü');
        $legalRes->assertSee('9876543210');
        $legalRes->assertSee('0987654321000001');

        // Cookie banner bileşeni HTML çıktısında mevcut olmalı
        $legalRes->assertSee('deste_cookie_consent');
        $legalRes->assertSee('Çerez &amp; Gizlilik Tercihleri', false);
    }

    public function test_google_places_review_service_handles_missing_keys_gracefully(): void
    {
        // Ayarlar boşken hata mesajı dönmeli, çökmemeli
        Setting::setValue('google_place_id', '');
        Setting::setValue('google_places_api_key', '');

        $service = new GooglePlacesReviewService();
        $result = $service->sync();

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Google Place ID', $result['message']);

        // Admin senkronizasyon rotası hata bildirimini taşımalı
        $syncRes = $this->actingAs($this->admin)->post(route('admin.reviews.sync_google'));
        $syncRes->assertStatus(302);
        $syncRes->assertSessionHas('error');
    }

    public function test_checkout_page_renders_legal_checkboxes_and_validates_order(): void
    {
        $product = Product::where('is_active', true)->first();
        $region = DeliveryRegion::where('is_active', true)->first();
        $slot = DeliveryTimeSlot::where('is_active', true)->first();

        // Sepete ürün ekle
        $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        $this->post(route('cart.delivery'), [
            'delivery_region_id' => $region->id,
            'delivery_time_slot_id' => $slot->id,
            'delivery_date' => now()->addDay()->format('Y-m-d'),
        ]);

        // Sipariş ekranını aç
        $checkoutGet = $this->get(route('checkout.index'));
        $checkoutGet->assertStatus(200);
        $checkoutGet->assertSee('Ön Bilgilendirme Formu');
        $checkoutGet->assertSee('Mesafeli Satış Sözleşmesi');
        $checkoutGet->assertSee('terms_accepted');
        $checkoutGet->assertSee('flower_freshness_accepted');

        // Banka havalesi ile siparişi tamamla
        $checkoutPost = $this->post(route('checkout.store'), [
            'customer_name' => 'Ahmet Demir',
            'customer_phone' => '05441234567',
            'recipient_name' => 'Fatma Demir',
            'recipient_phone' => '05449876543',
            'delivery_district' => 'Paşacık Mahallesi',
            'delivery_address' => 'Atatürk Bulvarı No:15 Daire:4',
            'payment_method' => 'bank_transfer',
            'terms_accepted' => '1',
            'flower_freshness_accepted' => '1',
        ]);

        $checkoutPost->assertStatus(302);

        // Başarı sayfasına yönlendirildiğinde havale IBAN'ı gösterilmeli
        $order = \App\Models\Order::latest('id')->first();
        $successGet = $this->get(route('checkout.success', $order->order_number));
        $successGet->assertStatus(200);
        $successGet->assertSee('Ziraat Bankası');
        $successGet->assertSee('TR12 0001 0002 0003 0004 0005 06');
    }

    public function test_admin_can_update_custom_bouquet_min_stems_and_storefront_reflects_it(): void
    {
        // 1. Admin minimum dal adedini 7 olarak günceller
        $postRes = $this->actingAs($this->admin)->post(route('admin.custom_bouquet.min_stems'), [
            'min_stems' => 7,
        ]);
        $postRes->assertStatus(302);
        $this->assertEquals('7', Setting::getValue('custom_bouquet_min_stems'));

        // 2. Vitrinde Kendi Buketini Tasarla sayfası Min. 7 dal şartını göstermeli ve sade WhatsApp butonunu içermeli
        $pageRes = $this->get(route('custom_bouquet.index'));
        $pageRes->assertStatus(200);
        $pageRes->assertSee('minStems = 7', false);
        $pageRes->assertSee("WhatsApp'tan Ulaş", false);

        // 3. Alt bilgide (footer) vergi/mersis alt şeridi gösterilmemeli
        $pageRes->assertDontSee('MERSİS:');
        $pageRes->assertDontSee('Sicil No:');

        // 4. Müşteri 5 dal seçtiğinde 7\'den az olduğu için hata almalı
        $cartPost = $this->post(route('custom_bouquet.store'), [
            'flower_counts' => [
                'kirmizi_gul' => 5,
            ],
            'greenery' => 'okaliptus',
            'wrapping' => 'mat_siyah',
            'ribbon' => 'bordo_saten',
        ]);
        $cartPost->assertSessionHasErrors('flower_counts');

        // 5. 7 dal seçtiğinde başarıyla sepete eklenmeli
        $validPost = $this->post(route('custom_bouquet.store'), [
            'flower_counts' => [
                'kirmizi_gul' => 7,
            ],
            'greenery' => 'okaliptus',
            'wrapping' => 'mat_siyah',
            'ribbon' => 'bordo_saten',
        ]);
        $validPost->assertRedirect(route('cart.index'));
    }
}
