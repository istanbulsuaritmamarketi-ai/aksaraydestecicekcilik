<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseThreeStorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Gül Buketleri',
            'slug' => 'gul-buketleri',
            'description' => 'Aksaray içi en taze kırmızı ve beyaz gül buketleri.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => '50 Kırmızı Ekvator Gülü',
            'slug' => '50-kirmizi-ekvator-gulu',
            'summary' => 'Özel ambalajında taze ithal kırmızı güller.',
            'description' => 'Aksaray merkez aynı gün elden teslim edilir.',
            'care_tips' => 'Saplarını her gün 1 cm verev kesiniz.',
            'base_price' => 1500.00,
            'campaign_price' => 1250.00,
            'stock_quantity' => 15,
            'badge' => 'Günün Fırsatı',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductVariant::create([
            'product_id' => $this->product->id,
            'name' => 'Büyük Boy',
            'price_difference' => 300.00,
            'is_default' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    public function test_storefront_home_page_displays_products_and_categories(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Deste Çiçekçilik');
        $response->assertSee('Gül Buketleri');
        $response->assertSee('50 Kırmızı Ekvator Gülü');
        $response->assertSee('1.250'); // Kampanyalı fiyat
    }

    public function test_category_page_displays_filtered_products(): void
    {
        $response = $this->get('/kategori/gul-buketleri');
        $response->assertOk();
        $response->assertSee('Gül Buketleri');
        $response->assertSee('50 Kırmızı Ekvator Gülü');

        // Fiyat Sıralaması
        $sortAsc = $this->get('/kategori/gul-buketleri?sirala=fiyat_artan');
        $sortAsc->assertOk();
        $sortAsc->assertSee('50 Kırmızı Ekvator Gülü');
    }

    public function test_product_detail_page_displays_product_with_variants_and_care_tips(): void
    {
        $response = $this->get('/cicek/50-kirmizi-ekvator-gulu');
        $response->assertOk();
        $response->assertSee('50 Kırmızı Ekvator Gülü');
        $response->assertSee('Saplarını her gün 1 cm verev kesiniz.'); // Usta bakım tavsiyesi
        $response->assertSee('Büyük Boy'); // Varyant
        $response->assertSee('WhatsApp ile Hızlı Sipariş Ver');
    }

    public function test_inactive_product_returns_404_for_guest_but_accessible_for_admin(): void
    {
        $this->product->update(['is_active' => false]);

        $guestResponse = $this->get('/cicek/50-kirmizi-ekvator-gulu');
        $guestResponse->assertNotFound();

        $admin = User::create([
            'name' => 'Admin Usta',
            'email' => 'admin@destecicekcilik.com',
            'phone' => '05412158412',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $adminResponse = $this->actingAs($admin)->get('/cicek/50-kirmizi-ekvator-gulu');
        $adminResponse->assertOk();
    }

    public function test_search_page_finds_matching_products(): void
    {
        $searchResponse = $this->get('/ara?q=Ekvator');
        $searchResponse->assertOk();
        $searchResponse->assertSee('50 Kırmızı Ekvator Gülü');

        $emptyResponse = $this->get('/ara?q=olmayan_cicek_xyz_99');
        $emptyResponse->assertOk();
        $emptyResponse->assertSee('Aradığınız kriterde çiçek bulunamadı');
    }
}
