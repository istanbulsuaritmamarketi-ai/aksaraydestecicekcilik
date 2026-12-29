<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseSixWorkshopTest extends TestCase
{
    use RefreshDatabase;

    protected User $craftsmanUser;
    protected User $adminUser;
    protected User $customerUser;
    protected Product $product;
    protected DeliveryRegion $region;
    protected DeliveryTimeSlot $slot;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->craftsmanUser = User::create([
            'name' => 'Yunus Usta (Çiçekçi)',
            'email' => 'usta@destecicekcilik.com',
            'password' => bcrypt('password123'),
            'role' => 'craftsman',
            'is_active' => true,
        ]);

        $this->adminUser = User::create([
            'name' => 'Yunus Kargın (Admin)',
            'email' => 'admin@destecicekcilik.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->customerUser = User::create([
            'name' => 'Müşteri Mehmet',
            'email' => 'mehmet@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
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
            'stock_quantity' => 20,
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

    public function test_craftsman_and_admin_can_access_workshop_kds(): void
    {
        // Misafir kullanıcı yönlendirilir
        $guestResponse = $this->get(route('craftsman.index'));
        $guestResponse->assertRedirect(route('login'));

        // Normal müşteri 403 alır
        $customerResponse = $this->actingAs($this->customerUser)->get(route('craftsman.index'));
        $customerResponse->assertStatus(403);

        // Usta erişebilir
        $craftsmanResponse = $this->actingAs($this->craftsmanUser)->get(route('craftsman.index'));
        $craftsmanResponse->assertStatus(200);
        $craftsmanResponse->assertSee('ATÖLYE KDS');

        // Admin erişebilir
        $adminResponse = $this->actingAs($this->adminUser)->get(route('craftsman.index'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('ATÖLYE KDS');
    }

    public function test_workshop_kds_displays_pending_orders_and_details(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-KDS1',
            'customer_name' => 'Kaan Yıldız',
            'customer_phone' => '05419991122',
            'recipient_name' => 'Buket Hanım',
            'recipient_phone' => '05419991123',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Paşacık Mah.',
            'delivery_address' => 'Gül Sokak No:8',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'card_note' => 'Nice mutlu, sağlıklı ve huzurlu yaşlara!',
            'card_sender_name' => 'Kaan',
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1500.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1500.00,
            'status' => OrderStatus::Pending,
        ]);

        $order->items()->create([
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'variant_name' => 'Vazoda Özel Tasarım',
            'unit_price' => 1500.00,
            'quantity' => 1,
            'line_total' => 1500.00,
        ]);

        $response = $this->actingAs($this->craftsmanUser)->get(route('craftsman.index'));

        $response->assertStatus(200);
        $response->assertSee('DST-20261120-KDS1');
        $response->assertSee('Buket Hanım');
        $response->assertSee('Paşacık Mah.');
        $response->assertSee('101 Kırmızı Gül Buketi');
        $response->assertSee('Vazoda Özel Tasarım');
        $response->assertSee('Nice mutlu, sağlıklı ve huzurlu yaşlara!');
        $response->assertSee('Hazırlamaya Başla');
    }

    public function test_workshop_polling_api_returns_json_and_detects_new_orders(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-POLL',
            'customer_name' => 'Emre Bey',
            'customer_phone' => '05418882233',
            'recipient_name' => 'Canan Hanım',
            'recipient_phone' => '05418882234',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Büyük Bölcek Mah.',
            'delivery_address' => 'Atatürk Bulvarı',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '15:00 - 18:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1500.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1500.00,
            'status' => OrderStatus::Pending,
        ]);

        $response = $this->actingAs($this->craftsmanUser)->get(route('craftsman.poll', ['last_id' => $order->id - 1]));

        $response->assertStatus(200);
        $response->assertJson([
            'has_new' => true,
            'new_count' => 1,
            'latest_order_number' => 'DST-20261120-POLL',
        ]);
    }

    public function test_craftsman_can_start_preparing_order(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-PREP',
            'customer_name' => 'Serkan Bey',
            'customer_phone' => '05417773344',
            'recipient_name' => 'Duygu Hanım',
            'recipient_phone' => '05417773345',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Cumhuriyet Mah.',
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

        $response = $this->actingAs($this->craftsmanUser)->post(route('craftsman.start', $order));

        $response->assertRedirect();
        $this->assertEquals(OrderStatus::Preparing, $order->fresh()->status);
    }

    public function test_craftsman_can_upload_proof_photo_and_order_transitions_to_photo_review(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-PHOT',
            'customer_name' => 'Oğuzhan Bey',
            'customer_phone' => '05416664455',
            'recipient_name' => 'Ebru Hanım',
            'recipient_phone' => '05416664456',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Taşpazar Mah.',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1400.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1400.00,
            'status' => OrderStatus::Preparing,
        ]);

        $fakePhoto = UploadedFile::fake()->image('hazirlanan_cicek.jpg', 800, 800);

        $response = $this->actingAs($this->craftsmanUser)->post(route('craftsman.proof', $order), [
            'proof_photo' => $fakePhoto,
        ]);

        $response->assertRedirect();

        $order->refresh();
        $this->assertEquals(OrderStatus::PhotoReview, $order->status);
        $this->assertNotNull($order->proof_photo_path);
        $this->assertNotNull($order->approval_token);
    }

    public function test_craftsman_can_dispatch_order_to_courier(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-DISP',
            'customer_name' => 'Murat Bey',
            'customer_phone' => '05415555566',
            'recipient_name' => 'Selma Hanım',
            'recipient_phone' => '05415555567',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Hassas Mah.',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1100.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1100.00,
            'status' => OrderStatus::Approved,
        ]);

        $response = $this->actingAs($this->craftsmanUser)->post(route('craftsman.dispatch', $order));

        $response->assertRedirect();
        $this->assertEquals(OrderStatus::OnDelivery, $order->fresh()->status);
    }

    public function test_customer_can_view_photo_approval_page(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-APPR',
            'customer_name' => 'Deniz Bey',
            'customer_phone' => '05414446677',
            'recipient_name' => 'Yasemin Hanım',
            'recipient_phone' => '05414446678',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Kılıçaslan Mah.',
            'delivery_address' => 'Selçuklu Parkı Karşısı',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'proof_photo_path' => 'storage/proofs/test_cicek.webp',
            'approval_token' => 'test_token_12345',
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1350.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1350.00,
            'status' => OrderStatus::PhotoReview,
        ]);

        $response = $this->get(route('checkout.approval', [
            'orderNumber' => $order->order_number,
            'token' => 'test_token_12345',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Çiçeğiniz Özenle Hazırlandı!');
        $response->assertSee('DST-20261120-APPR');
        $response->assertSee('Yasemin Hanım');
        $response->assertSee('Harika, Çiçeğimi Onaylıyorum!');
    }

    public function test_customer_can_approve_photo_and_status_becomes_approved(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-OKAY',
            'customer_name' => 'Barış Bey',
            'customer_phone' => '05413337788',
            'recipient_name' => 'Ceren Hanım',
            'recipient_phone' => '05413337789',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Meydan',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'proof_photo_path' => 'storage/proofs/test_cicek2.webp',
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1000.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1000.00,
            'status' => OrderStatus::PhotoReview,
        ]);

        $response = $this->post(route('checkout.approval.process', ['orderNumber' => $order->order_number, 't' => $order->ensureApprovalToken()]), [
            'action' => 'approve',
        ]);

        $response->assertRedirect();
        $order->refresh();
        $this->assertEquals(OrderStatus::Approved, $order->status);
        $this->assertNotNull($order->photo_approved_at);
    }

    public function test_customer_can_request_revision_and_status_reverts_to_preparing_with_note(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-REVI',
            'customer_name' => 'Burak Bey',
            'customer_phone' => '05412228899',
            'recipient_name' => 'Melis Hanım',
            'recipient_phone' => '05412228800',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Kurtuluş Mah.',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'delivery_region_id' => $this->region->id,
            'delivery_time_slot_id' => $this->slot->id,
            'proof_photo_path' => 'storage/proofs/test_cicek3.webp',
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 1600.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1600.00,
            'status' => OrderStatus::PhotoReview,
        ]);

        $response = $this->post(route('checkout.approval.process', ['orderNumber' => $order->order_number, 't' => $order->ensureApprovalToken()]), [
            'action' => 'revise',
            'revision_note' => 'Kurdele rengini bordo yerine krem yapabilir miyiz lütfen?',
        ]);

        $response->assertRedirect();
        $order->refresh();
        $this->assertEquals(OrderStatus::Preparing, $order->status);
        $this->assertEquals('Kurdele rengini bordo yerine krem yapabilir miyiz lütfen?', $order->customer_revision_note);
        $this->assertStringContainsString('Kurdele rengini bordo yerine krem', $order->workshop_notes);

        // Usta KDS ekranında bu revizyon notunun göründüğünü doğrula
        $kdsResponse = $this->actingAs($this->craftsmanUser)->get(route('craftsman.index'));
        $kdsResponse->assertStatus(200);
        $kdsResponse->assertSee('Kurdele rengini bordo yerine krem yapabilir miyiz lütfen?');
        $kdsResponse->assertSee('Müşteriden Düzeltme İsteği Geldi!');
    }
}
