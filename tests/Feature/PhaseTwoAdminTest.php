<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\FeatureFlag;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseTwoAdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        // Admin kullanıcısı (is_active => true)
        $this->admin = User::create([
            'name' => 'Yunus Kargın',
            'email' => 'admin@destecicekcilik.com',
            'phone' => '05412158412',
            'password' => bcrypt('DesteAdmin2026!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Müşteri kullanıcısı (is_active => true)
        $this->customer = User::create([
            'name' => 'Ahmet Yılmaz',
            'email' => 'ahmet@example.com',
            'phone' => '05551112233',
            'password' => bcrypt('Musteri123!'),
            'role' => 'customer',
            'is_active' => true,
        ]);
    }

    public function test_guests_and_customers_cannot_access_admin_panel(): void
    {
        $response = $this->get('/admin/categories');
        $response->assertRedirect('/giris');

        $responseCustomer = $this->actingAs($this->customer)->get('/admin/categories');
        $responseCustomer->assertStatus(403);
    }

    public function test_admin_can_view_and_manage_categories(): void
    {
        $category = Category::create([
            'name' => 'Gül Buketleri',
            'slug' => 'gul-buketleri',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Listeleme
        $response = $this->actingAs($this->admin)->get('/admin/categories');
        $response->assertOk();
        $response->assertSee('Gül Buketleri');

        // Yeni Kategori Ekleme
        $createResponse = $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => 'Vazoda Çiçekler',
            'slug' => 'vazoda-cicekler',
            'description' => 'Şık cam vazolar içinde taze çiçekler.',
            'sort_order' => 2,
            'is_active' => 1,
        ]);
        $createResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['slug' => 'vazoda-cicekler']);

        // Aktif/Pasif Toggle
        $toggleResponse = $this->actingAs($this->admin)->patch("/admin/categories/{$category->id}/toggle");
        $toggleResponse->assertRedirect();
        $this->assertFalse($category->fresh()->is_active);

        // Kategori Güncelleme
        $updateResponse = $this->actingAs($this->admin)->put("/admin/categories/{$category->id}", [
            'name' => 'Özel Gül Buketleri',
            'slug' => 'ozel-gul-buketleri',
            'sort_order' => 3,
            'is_active' => 1,
        ]);
        $updateResponse->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Özel Gül Buketleri', 'slug' => 'ozel-gul-buketleri']);
    }

    public function test_admin_can_create_product_with_variants_and_images(): void
    {
        Storage::fake('public');

        $category = Category::create([
            'name' => 'Gül Buketleri',
            'slug' => 'gul-buketleri',
            'is_active' => true,
        ]);

        $fakeImage = UploadedFile::fake()->image('gul.jpg', 600, 600);

        $response = $this->actingAs($this->admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => '50 Kırmızı Gül Buketi',
            'slug' => '50-kirmizi-gul-buketi',
            'summary' => 'İthal kırmızı güllerle hazırlanmış aşk buketi.',
            'description' => 'Aksaray içi aynı gün teslimat garantili.',
            'care_tips' => 'Her gün serin su ekleyiniz.',
            'base_price' => 1500.00,
            'campaign_price' => 1350.00,
            'stock_quantity' => 20,
            'badge' => 'Günün Fırsatı',
            'is_featured' => 1,
            'is_active' => 1,
            'sort_order' => 1,
            'images' => [$fakeImage],
            'variants' => [
                ['name' => 'Standart Buket', 'price_difference' => 0],
                ['name' => 'Deluxe Vazoda', 'price_difference' => 350],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'slug' => '50-kirmizi-gul-buketi',
            'base_price' => 1500.00,
            'campaign_price' => 1350.00,
        ]);

        $product = Product::where('slug', '50-kirmizi-gul-buketi')->first();
        $this->assertNotNull($product);
        $this->assertEquals(2, $product->variants()->count());
        $this->assertEquals(1, $product->images()->count());

        $firstImage = $product->images()->first();
        $this->assertTrue((bool) $firstImage->is_primary);
        $this->assertStringEndsWith('.webp', $firstImage->thumb_path);
        $this->assertStringEndsWith('.webp', $firstImage->card_path);
    }

    public function test_admin_can_manage_delivery_regions_and_slots(): void
    {
        // Teslimat Bölgesi
        $regionResponse = $this->actingAs($this->admin)->post('/admin/regions', [
            'city' => 'Aksaray',
            'name' => 'Sultanhanı',
            'fee' => 150.00,
            'min_order_amount' => 500.00,
            'estimated_delivery_time' => '60 - 90 dk',
            'sort_order' => 4,
            'is_active' => 1,
        ]);
        $regionResponse->assertRedirect(route('admin.regions.index'));
        $this->assertDatabaseHas('delivery_regions', ['name' => 'Sultanhanı', 'fee' => 150.00]);

        $region = DeliveryRegion::where('name', 'Sultanhanı')->first();
        $this->actingAs($this->admin)->patch("/admin/regions/{$region->id}/toggle");
        $this->assertFalse($region->fresh()->is_active);

        // Teslimat Saat Dilimi
        $slotResponse = $this->actingAs($this->admin)->post('/admin/slots', [
            'title' => 'VIP Gece Randevulu',
            'start_time' => '22:00',
            'end_time' => '23:59',
            'extra_fee' => 120.00,
            'is_vip' => 1,
            'is_active' => 1,
            'sort_order' => 5,
        ]);
        $slotResponse->assertRedirect(route('admin.slots.index'));
        $this->assertDatabaseHas('delivery_time_slots', ['title' => 'VIP Gece Randevulu', 'is_vip' => true]);
    }

    public function test_admin_can_update_settings_and_feature_flags(): void
    {
        // Ayarlar
        $settingResponse = $this->actingAs($this->admin)->post('/admin/settings', [
            'site_name' => 'Deste Çiçekçilik Aksaray',
            'phone' => '+90 541 215 84 12',
            'min_order_amount' => '300.00',
        ]);
        $settingResponse->assertRedirect();
        $this->assertEquals('Deste Çiçekçilik Aksaray', Setting::getValue('site_name'));
        $this->assertEquals('300.00', Setting::getValue('min_order_amount'));

        // Feature Flag
        $flag = FeatureFlag::create([
            'key' => 'photo_proof',
            'name' => 'Fotoğraf Onayı',
            'description' => 'WhatsApp fotoğraf onayı',
            'is_enabled' => true,
            'sort_order' => 1,
        ]);

        $this->assertTrue(FeatureFlag::isEnabled('photo_proof'));

        $this->actingAs($this->admin)->post("/admin/feature-flags/{$flag->id}/toggle");
        $this->assertFalse(FeatureFlag::isEnabled('photo_proof'));
    }
}
