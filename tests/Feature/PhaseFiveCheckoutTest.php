<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\Order;
use App\Models\PriceSnapshot;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseFiveCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Product $product;
    protected DeliveryRegion $region;
    protected DeliveryTimeSlot $slot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name' => 'Yunus Kargın (Admin)',
            'email' => 'admin@destecicekcilik.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Gül Buketleri',
            'slug' => 'gul-buketleri',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => '101 Kırmızı Gül Buketi',
            'slug' => '101-kirmizi-gul-buketi',
            'base_price' => 1500.00,
            'campaign_price' => 1350.00,
            'stock_quantity' => 15,
            'is_active' => true,
        ]);

        $this->region = DeliveryRegion::create([
            'city' => 'Aksaray',
            'name' => 'Aksaray Merkez',
            'fee' => 0.00,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->slot = DeliveryTimeSlot::create([
            'title' => 'Öğleden Sonra (12:00 - 15:00)',
            'start_time' => '12:00',
            'end_time' => '15:00',
            'extra_fee' => 0.00,
            'is_vip' => false,
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    public function test_checkout_screen_redirects_if_cart_is_empty(): void
    {
        $response = $this->get(route('checkout.index'));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('status');
    }

    public function test_checkout_screen_displays_form_when_cart_has_items(): void
    {
        $this->post(route('cart.store'), [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $this->post(route('cart.delivery'), [
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'region_id' => $this->region->id,
            'slot_id' => $this->slot->id,
        ]);

        $response = $this->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee('Siparişi Tamamla');
        $response->assertSee('101 Kırmızı Gül Buketi');
        $response->assertSee('Aksaray Merkez');
    }

    public function test_guest_checkout_successfully_creates_order_and_clears_cart(): void
    {
        $this->post(route('cart.store'), [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $this->post(route('cart.delivery'), [
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'region_id' => $this->region->id,
            'slot_id' => $this->slot->id,
        ]);

        $payload = [
            'customer_name' => 'Ahmet Yılmaz',
            'customer_phone' => '05412158412',
            'customer_email' => 'ahmet@example.com',
            'recipient_name' => 'Ayşe Yılmaz',
            'recipient_phone' => '05551234567',
            'delivery_district' => 'Aksaray Merkez',
            'delivery_region_id' => $this->region->id,
            'delivery_address' => 'Hacılar Harmanı Mah. 5824. Sok. No:12 Daire:4',
            'delivery_building_no' => 'No:12 D:4',
            'delivery_notes' => 'Zili çalmayınız, kapıya bırakınız',
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'delivery_time_slot_id' => $this->slot->id,
            'card_note' => 'Doğum günün kutlu olsun biriciğim!',
            'card_sender_name' => 'Ahmet',
            'is_anonymous' => 0,
            'payment_method' => PaymentMethod::CashOnDelivery->value,
        ];

        $response = $this->post(route('checkout.store'), $payload);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Ahmet Yılmaz',
            'recipient_name' => 'Ayşe Yılmaz',
            'payment_method' => PaymentMethod::CashOnDelivery->value,
            'status' => OrderStatus::Pending->value,
        ]);

        $order = Order::where('customer_name', 'Ahmet Yılmaz')->first();
        $this->assertNotNull($order);
        $this->assertCount(1, $order->items);
        $this->assertEquals(2, $order->items->first()->quantity);

        $response->assertRedirect(route('checkout.success', $order->order_number));
    }

    public function test_bank_transfer_order_displays_iban_details_on_success_page(): void
    {
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_name' => 'Fatma Kaya',
            'customer_phone' => '05441234567',
            'recipient_name' => 'Merve Kaya',
            'recipient_phone' => '05321234567',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Ereğli Kapı Mah.',
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'payment_method' => PaymentMethod::BankTransfer,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1350.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1350.00,
            'status' => OrderStatus::Pending,
        ]);

        $response = $this->get(route('checkout.success', ['orderNumber' => $order->order_number, 't' => $order->ensureApprovalToken()]));

        $response->assertStatus(200);
        $response->assertSee('Havale / EFT Hesap Bilgileri');
        $response->assertSee($order->order_number);
    }

    public function test_order_tracking_page_finds_and_displays_order(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261119-TEST',
            'customer_name' => 'Mehmet Demir',
            'customer_phone' => '05419998877',
            'recipient_name' => 'Zeynep Demir',
            'recipient_phone' => '05419998878',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Taşpazar Mah. 800. Sokak',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1000.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1000.00,
            'status' => OrderStatus::Preparing,
        ]);

        $response = $this->get(route('checkout.track', [
            'order_number' => 'DST-20261119-TEST',
            'phone' => '05419998877',
        ]));

        $response->assertStatus(200);
        $response->assertSee('DST-20261119-TEST');
        $response->assertSee('Atölyede Hazırlanıyor');
        $response->assertSee('Zeynep Demir');
    }

    public function test_admin_can_view_orders_index_and_detail(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261119-ADM1',
            'customer_name' => 'Cemil Bey',
            'customer_phone' => '05411112233',
            'recipient_name' => 'Elif Hanım',
            'recipient_phone' => '05411112234',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Paşacık Mah. Atatürk Bulvarı',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1200.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1200.00,
            'status' => OrderStatus::Pending,
        ]);

        $indexResponse = $this->actingAs($this->adminUser)->get(route('admin.orders.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('DST-20261119-ADM1');

        $showResponse = $this->actingAs($this->adminUser)->get(route('admin.orders.show', $order));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Cemil Bey');
        $showResponse->assertSee('Elif Hanım');
        $showResponse->assertSee('A4 Fiş & Kart Bas', false);
    }

    public function test_admin_can_update_order_status(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261119-ADM2',
            'customer_name' => 'Veli Bey',
            'customer_phone' => '05412223344',
            'recipient_name' => 'Seda Hanım',
            'recipient_phone' => '05412223345',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Kılıçaslan Mah.',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 950.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 950.00,
            'status' => OrderStatus::Pending,
        ]);

        $response = $this->actingAs($this->adminUser)->patch(route('admin.orders.status', $order), [
            'status' => OrderStatus::Preparing->value,
            'workshop_notes' => 'Taze kırmızı güller seçilsin, kurdele bordo olsun.',
            'payment_status' => PaymentStatus::Paid->value,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => OrderStatus::Preparing->value,
            'workshop_notes' => 'Taze kırmızı güller seçilsin, kurdele bordo olsun.',
            'payment_status' => PaymentStatus::Paid->value,
        ]);
    }

    public function test_admin_can_view_a4_print_template_and_it_complies_with_decision_five(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261119-A4PR',
            'customer_name' => 'Kemalettin Bey',
            'customer_phone' => '05413334455',
            'recipient_name' => 'Gülşen Hanım',
            'recipient_phone' => '05413334456',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Büyük Bölcek Mah. 2400. Sok. No:5',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'card_note' => 'Yeni yaşın sana ve sevdiklerine sağlık getirsin.',
            'card_sender_name' => 'Kemalettin',
            'is_anonymous' => false,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Paid,
            'subtotal' => 1500.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1500.00,
            'status' => OrderStatus::Preparing,
        ]);

        $order->items()->create([
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'variant_name' => 'Standart',
            'unit_price' => 1500.00,
            'quantity' => 1,
            'line_total' => 1500.00,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.orders.print_a4', $order));

        $response->assertStatus(200);
        $response->assertSee('DESTE ÇİÇEKÇİLİK');
        $response->assertSee('Aksaray Çiçek Atölyesi');
        $response->assertSee('BURADAN KESİNİZ VEYA KATLAYINIZ');
        $response->assertSee('Yeni yaşın sana ve sevdiklerine sağlık getirsin.');
        $response->assertSee('Kemalettin');
        $response->assertSee('Gülşen Hanım');
    }

    public function test_admin_can_apply_batch_price_increase_and_it_creates_snapshot(): void
    {
        // 1350 TL olan campaign_price %20 zamla 1620 TL olmalı, base_price 1500 -> 1800 TL olmalı
        $response = $this->actingAs($this->adminUser)->post(route('admin.prices.store'), [
            'title' => '14 Şubat Sevgililer Günü %20 Fiyat Artışı',
            'special_occasion' => 'sevgililer_gunu',
            'action_type' => 'percentage',
            'action_value' => 20,
            'category_id' => null, // tüm ürünler
        ]);

        $response->assertRedirect(route('admin.prices.index'));
        $response->assertSessionHas('status');

        $this->product->refresh();
        $this->assertEquals(1800.00, (float) $this->product->base_price);
        $this->assertEquals(1620.00, (float) $this->product->campaign_price);

        $this->assertDatabaseHas('price_snapshots', [
            'title' => '14 Şubat Sevgililer Günü %20 Fiyat Artışı',
            'action_type' => 'percentage',
            'status' => 'active',
        ]);
    }

    public function test_admin_can_rollback_price_snapshot_with_single_click(): void
    {
        // Önce zammı uygula
        $this->actingAs($this->adminUser)->post(route('admin.prices.store'), [
            'title' => 'Anneler Günü +200 TL Sabit Zam',
            'special_occasion' => 'anneler_gunu',
            'action_type' => 'fixed',
            'action_value' => 200,
            'category_id' => null,
        ]);

        $this->product->refresh();
        $this->assertEquals(1700.00, (float) $this->product->base_price);
        $this->assertEquals(1550.00, (float) $this->product->campaign_price);

        $snapshot = PriceSnapshot::where('status', 'active')->first();
        $this->assertNotNull($snapshot);

        // Tek tıkla geri al
        $rollbackResponse = $this->actingAs($this->adminUser)->post(route('admin.prices.rollback', $snapshot));
        $rollbackResponse->assertRedirect(route('admin.prices.index'));
        $rollbackResponse->assertSessionHas('status');

        // Ürün fiyatlarının eski haline döndüğünü doğrula
        $this->product->refresh();
        $this->assertEquals(1500.00, (float) $this->product->base_price);
        $this->assertEquals(1350.00, (float) $this->product->campaign_price);

        $snapshot->refresh();
        $this->assertEquals('rolled_back', $snapshot->status);
        $this->assertNotNull($snapshot->rolled_back_at);
    }
}
