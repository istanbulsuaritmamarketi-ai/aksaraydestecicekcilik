<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseFourCartTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;
    protected ProductVariant $variant;
    protected DeliveryRegion $regionMerkez;
    protected DeliveryRegion $regionSultanhanı;
    protected DeliveryTimeSlot $slotStandart;
    protected DeliveryTimeSlot $slotVip;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create([
            'name' => 'Gül Buketleri',
            'slug' => 'gul-buketleri',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => '101 Kırmızı Gül Buketi',
            'slug' => '101-kirmizi-gul-buketi',
            'base_price' => 2000.00,
            'campaign_price' => 1800.00,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'name' => 'Deluxe Vazoda',
            'price_difference' => 400.00,
            'is_default' => false,
            'is_active' => true,
        ]);

        $this->regionMerkez = DeliveryRegion::create([
            'city' => 'Aksaray',
            'name' => 'Aksaray Merkez',
            'fee' => 0.00,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->regionSultanhanı = DeliveryRegion::create([
            'city' => 'Aksaray',
            'name' => 'Sultanhanı',
            'fee' => 150.00,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->slotStandart = DeliveryTimeSlot::create([
            'title' => 'Sabah (09:00 - 12:00)',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'extra_fee' => 0.00,
            'is_vip' => false,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->slotVip = DeliveryTimeSlot::create([
            'title' => 'VIP Gece Randevulu',
            'start_time' => '22:00',
            'end_time' => '23:59',
            'extra_fee' => 120.00,
            'is_vip' => true,
            'sort_order' => 2,
            'is_active' => true,
        ]);
    }

    public function test_empty_cart_page_renders_successfully(): void
    {
        $response = $this->get('/sepet');
        $response->assertOk();
        $response->assertSee('Sepetinizde Henüz Çiçek Yok');
    }

    public function test_guest_can_add_product_to_cart_and_calculate_totals(): void
    {
        // Misafir kullanıcı giriş yapmadan sepete ekleyebilir (Decision 2)
        $response = $this->post('/sepet/ekle', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect(route('cart.index'));

        $cartResponse = $this->get('/sepet');
        $cartResponse->assertOk();
        $cartResponse->assertSee('101 Kırmızı Gül Buketi');
        // Kampanya fiyatı 1800 * 2 = 3600 ₺
        $cartResponse->assertSee('3.600');
    }

    public function test_can_add_product_with_variant_to_cart(): void
    {
        $this->post('/sepet/ekle', [
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
            'quantity' => 1,
        ]);

        $cart = app(CartService::class);
        $this->assertEquals(1, $cart->getCount());

        // 1800 (kampanya) + 400 (varyant) = 2200 ₺
        $this->assertEquals(2200.00, $cart->getSubtotal());
    }

    public function test_can_update_quantity_and_remove_item_from_cart(): void
    {
        $this->post('/sepet/ekle', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $cart = app(CartService::class);
        $keys = array_keys($cart->getItems());
        $cartKey = $keys[0];

        // Adet artırma
        $this->patch("/sepet/adet/{$cartKey}", ['quantity' => 3]);
        $this->assertEquals(3, $cart->getCount());
        $this->assertEquals(5400.00, $cart->getSubtotal());

        // Silme
        $this->delete("/sepet/sil/{$cartKey}");
        $this->assertEquals(0, $cart->getCount());
        $this->assertTrue($cart->isEmpty());
    }

    public function test_can_update_delivery_region_and_slot_calculating_fees(): void
    {
        $this->post('/sepet/ekle', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $cart = app(CartService::class);
        $this->assertEquals(1800.00, $cart->getSubtotal());

        // Sultanhanı (+150 ₺) ve VIP Saat (+120 ₺) seçimi
        $this->post('/sepet/teslimat', [
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_region_id' => $this->regionSultanhanı->id,
            'delivery_time_slot_id' => $this->slotVip->id,
        ]);

        $this->assertEquals(150.00, $cart->getDeliveryFee());
        $this->assertEquals(120.00, $cart->getTimeSlotFee());
        // 1800 + 150 + 120 = 2070 ₺
        $this->assertEquals(2070.00, $cart->getTotal());
    }

    public function test_can_set_emotional_card_note_and_anonymous_option(): void
    {
        $this->post('/sepet/not', [
            'card_note' => 'Günün bu çiçekler kadar güzel geçsin sevgilim.',
            'sender_name' => 'Yunus',
            'is_anonymous' => 1,
        ]);

        $cart = app(CartService::class);
        $this->assertEquals('Günün bu çiçekler kadar güzel geçsin sevgilim.', $cart->getCardNote());
        $this->assertEquals('Yunus', $cart->getSenderName());
        $this->assertTrue($cart->isAnonymous());
    }
}
