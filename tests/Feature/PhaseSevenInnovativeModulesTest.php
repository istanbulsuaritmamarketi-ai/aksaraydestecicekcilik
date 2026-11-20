<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\DigitalCard;
use App\Models\FeatureFlag;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PhaseSevenInnovativeModulesTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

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

        FeatureFlag::create([
            'key' => 'ai_card_note',
            'name' => 'AI Kart Notu Yazıcı',
            'is_enabled' => true,
            'sort_order' => 1,
        ]);

        FeatureFlag::create([
            'key' => 'qr_digital_card',
            'name' => 'QR Dijital Kart',
            'is_enabled' => true,
            'sort_order' => 2,
        ]);

        FeatureFlag::create([
            'key' => 'custom_bouquet',
            'name' => 'Kendi Buketini Tasarla',
            'is_enabled' => true,
            'sort_order' => 3,
        ]);

        Cache::forget(FeatureFlag::CACHE_KEY);
    }

    public function test_ai_card_note_generator_api_returns_natural_notes(): void
    {
        $response = $this->postJson(route('api.card_notes.generate'), [
            'category' => 'romantik',
            'tone' => 'siirsel',
            'recipient_name' => 'Bihter',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'note',
            'alternatives',
        ]);
        $response->assertJson([
            'success' => true,
        ]);

        $note = $response->json('note');
        $this->assertNotEmpty($note);
        $this->assertStringContainsString('Bihter', $note);
        $this->assertNotEmpty($response->json('alternatives'));
    }

    public function test_ai_card_note_generator_respects_feature_flag(): void
    {
        FeatureFlag::where('key', 'ai_card_note')->update(['is_enabled' => false]);
        Cache::forget(FeatureFlag::CACHE_KEY);

        $response = $this->postJson(route('api.card_notes.generate'), [
            'category' => 'dogum_gunu',
            'tone' => 'samimi',
        ]);

        $response->assertStatus(403);
    }

    public function test_qr_digital_card_can_be_viewed_by_recipient_and_increments_views(): void
    {
        $digitalCard = DigitalCard::create([
            'qr_token' => 'desteqrtest12345',
            'sender_name' => 'Ahmet',
            'recipient_name' => 'Zeynep',
            'title' => 'Sana Özel Bir Sürpriz Var 🌸',
            'message' => 'Gözlerin kalbimin en güzel baharı, iyi ki varsın.',
            'media_type' => 'youtube',
            'media_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'view_count' => 0,
        ]);

        $response = $this->get(route('digital_card.show', 'desteqrtest12345'));

        $response->assertStatus(200);
        $response->assertSee('Zeynep');
        $response->assertSee('Ahmet');
        $response->assertSee('Gözlerin kalbimin en güzel baharı');

        $digitalCard->refresh();
        $this->assertEquals(1, $digitalCard->view_count);
        $this->assertNotNull($digitalCard->first_viewed_at);
    }

    public function test_qr_digital_card_respects_feature_flag(): void
    {
        FeatureFlag::where('key', 'qr_digital_card')->update(['is_enabled' => false]);
        Cache::forget(FeatureFlag::CACHE_KEY);

        $digitalCard = DigitalCard::create([
            'qr_token' => 'disabledqr999999',
            'recipient_name' => 'Elif',
            'message' => 'Test mesajı',
        ]);

        $response = $this->get(route('digital_card.show', 'disabledqr999999'));

        $response->assertStatus(404);
    }

    public function test_custom_bouquet_builder_page_renders_with_options(): void
    {
        $response = $this->get(route('custom_bouquet.index'));

        $response->assertStatus(200);
        $response->assertSee('Kendi Buketini Tasarla');
        $response->assertSee('Ekvador Kırmızı Gül');
        $response->assertSee('Doğal Okaliptüs Yaprakları');
        $response->assertSee('Bordo Saten Kurdele');
    }

    public function test_custom_bouquet_builder_adds_bouquet_to_cart_with_accurate_pricing(): void
    {
        // 33 dal Ekvador Kırmızı Gül (33 * 45 = 1485) + Okaliptüs (80) + Mat Siyah (0) + Bordo Saten (0) = 1565.00 ₺
        $response = $this->post(route('custom_bouquet.store'), [
            'flower_type' => 'kirmizi_gul',
            'stem_count' => 33,
            'greenery' => 'okaliptus',
            'wrapping' => 'mat_siyah',
            'ribbon' => 'bordo_saten',
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('status');

        $cartResponse = $this->get(route('cart.index'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('Özel Tasarım Buket (33 Dal Ekvador Kırmızı Gül)');
        $cartResponse->assertSee('1.565,00');
    }

    public function test_custom_bouquet_builder_respects_feature_flag(): void
    {
        FeatureFlag::where('key', 'custom_bouquet')->update(['is_enabled' => false]);
        Cache::forget(FeatureFlag::CACHE_KEY);

        $response = $this->get(route('custom_bouquet.index'));
        $response->assertStatus(404);
    }

    public function test_a4_print_renders_qr_code_when_order_has_digital_card(): void
    {
        $order = Order::create([
            'order_number' => 'DST-20261120-QRA4',
            'customer_name' => 'Kemal Bey',
            'customer_phone' => '05411110022',
            'recipient_name' => 'Seda Hanım',
            'recipient_phone' => '05411110023',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Sanayi Mah.',
            'delivery_date' => now()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Paid,
            'subtotal' => 1500.00,
            'delivery_fee' => 0.00,
            'slot_fee' => 0.00,
            'total_amount' => 1500.00,
            'status' => OrderStatus::Preparing,
        ]);

        DigitalCard::create([
            'order_id' => $order->id,
            'qr_token' => 'a4printqrtoken12',
            'recipient_name' => 'Seda Hanım',
            'sender_name' => 'Kemal',
            'message' => 'Sana özel hazırladığım video klibi bu mektupla gönderiyorum.',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.orders.print_a4', $order));

        $response->assertStatus(200);
        $response->assertSee('Özel Dijital Sürpriz Mesajı');
        $response->assertSee('Kameranızla QR kodu okutarak');
    }
}
