<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\DigitalCard;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Services\ImageService;
use App\Services\WhatsAppService;
use Database\Seeders\CoreFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class GuvenlikTest extends TestCase
{
    use RefreshDatabase;

    private const SIZMIS = 'yalnizca-testte-sizmis-sayilan-sifre';

    public function test_eski_yedek_sifreler_yonetim_hesabini_acmaz(): void
    {
        $yonetici = $this->hesap(UserRole::Admin, 'Guclu-Sifre-2026');

        // Depoda düz yazıyla duran eski yedek şifreler
        foreach (['admin', '123456', 'admin123'] as $sifre) {
            $this->post('/giris', ['identifier' => 'admin', 'password' => $sifre])->assertSessionHasErrors('identifier');
            $this->assertGuest();
        }

        $this->assertTrue(Hash::check('Guclu-Sifre-2026', $yonetici->fresh()->password));
    }

    public function test_sizmis_sifre_dogru_olsa_bile_yonetim_hesabinda_kabul_edilmez(): void
    {
        config(['guvenlik.sizan_sifreler' => [hash('sha256', self::SIZMIS)]]);
        $yonetici = $this->hesap(UserRole::Admin, self::SIZMIS);
        $usta = $this->hesap(UserRole::Craftsman, self::SIZMIS, 'usta@ornek.test');
        $musteri = $this->hesap(UserRole::Customer, self::SIZMIS, 'musteri@ornek.test');

        foreach ([$yonetici, $usta] as $hesap) {
            $this->post('/giris', ['identifier' => $hesap->email, 'password' => self::SIZMIS])
                ->assertSessionHasErrors('identifier');
            $this->assertGuest();
        }

        $this->post('/giris', ['identifier' => $musteri->email, 'password' => self::SIZMIS])->assertRedirect(route('customer.account'));
        $this->assertAuthenticatedAs($musteri);
    }

    public function test_komut_yonetici_sifresini_degistirir(): void
    {
        $yonetici = $this->hesap(UserRole::Admin, self::SIZMIS);

        $this->artisan('admin:sifre', ['eposta' => $yonetici->email])
            ->expectsQuestion('Yeni şifre (en az 12 karakter, yazarken görünmez)', 'Yepyeni-Sifre-2026')
            ->expectsQuestion('Yeni şifre (tekrar)', 'Yepyeni-Sifre-2026')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('Yepyeni-Sifre-2026', $yonetici->fresh()->password));
        $this->assertNotSame($yonetici->remember_token, $yonetici->fresh()->remember_token);

        $this->artisan('admin:sifre', ['eposta' => $yonetici->email])
            ->expectsQuestion('Yeni şifre (en az 12 karakter, yazarken görünmez)', 'kisa')
            ->assertFailed();
    }

    public function test_tohumlama_var_olan_yonetici_sifresini_degistirmez(): void
    {
        $yonetici = $this->hesap(UserRole::Admin, 'Guclu-Sifre-2026', 'admin@destecicekcilik.com');

        $this->seed(CoreFoundationSeeder::class);

        $this->assertTrue(Hash::check('Guclu-Sifre-2026', $yonetici->fresh()->password));
    }

    public function test_siparis_numarasini_bilen_yabanci_kisisel_bilgileri_goremez(): void
    {
        $siparis = $this->siparis();
        $no = $siparis->order_number;

        foreach (['checkout.success', 'checkout.approval', 'checkout.paytr.iframe'] as $rota) {
            $this->get(route($rota, $no))->assertRedirect(route('checkout.track', $no));
        }
        $this->get(route('order.proof_image', $no))->assertForbidden();
        $this->post(route('checkout.approval.process', $no), ['action' => 'approve'])->assertForbidden();
        $this->assertSame(OrderStatus::PhotoReview, $siparis->fresh()->status);

        $this->get(route('checkout.track', $no))->assertOk()
            ->assertSee($no)
            ->assertSee('son 4 hanesi')
            ->assertDontSee('Gizli Alıcı')
            ->assertDontSee('Gizli Sokak');
    }

    public function test_siparisin_sahibi_baglantiyla_veya_telefonla_ayrintiyi_gorur(): void
    {
        $siparis = $this->siparis();

        $this->get($siparis->takip_url)->assertOk()->assertSee('Gizli Sokak');
        $this->assertStringContainsString('t='.$siparis->approval_token, WhatsAppService::getTrackingUrl($siparis));

        $this->flushSession();
        $this->get(route('checkout.track', ['order_number' => $siparis->order_number, 'phone' => '4567']))->assertSee('Gizli Sokak');
        $this->get(route('checkout.success', $siparis->order_number))->assertOk();
    }

    public function test_telefon_hanesi_deneme_yanilmayla_bulunamaz(): void
    {
        $siparis = $this->siparis();

        for ($i = 0; $i < 8; $i++) {
            $this->get(route('checkout.track', ['order_number' => $siparis->order_number, 'phone' => '000'.$i]))->assertDontSee('Gizli Sokak');
        }

        $this->get(route('checkout.track', ['order_number' => $siparis->order_number, 'phone' => '4567']))->assertDontSee('Gizli Sokak');
    }

    public function test_hesabim_baskasinin_telefonuyla_acilan_hesaba_siparis_gostermez(): void
    {
        $siparis = $this->siparis();
        $yabanci = $this->hesap(UserRole::Customer, 'Musteri-Sifre-1', 'yabanci@ornek.test');
        $yabanci->update(['phone' => $siparis->customer_phone]);

        $this->actingAs($yabanci)->get(route('customer.account'))->assertOk()->assertDontSee($siparis->order_number);
    }

    public function test_gec_gelen_basarisiz_bildirim_odenmis_siparisi_bozmaz(): void
    {
        foreach (['paytr_merchant_id' => '1', 'paytr_merchant_key' => 'anahtar', 'paytr_merchant_salt' => 'tuz'] as $k => $v) {
            Setting::setValue($k, $v);
        }
        Setting::clearCache();
        $siparis = $this->siparis(['payment_method' => PaymentMethod::PayTR]);

        $this->bildirim($siparis, 'success')->assertOk();
        $this->assertSame(PaymentStatus::Paid, $siparis->fresh()->payment_status);

        $this->bildirim($siparis, 'failed')->assertOk();
        $this->assertSame(PaymentStatus::Paid, $siparis->fresh()->payment_status);
    }

    public function test_dijital_kart_yalnizca_youtube_ve_spotify_gomer(): void
    {
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', DigitalCard::gomulebilirAdres('https://youtu.be/dQw4w9WgXcQ?t=3'));
        $this->assertSame('https://open.spotify.com/embed/track/4uLU6hMCjMI75M1A2tKUQC', DigitalCard::gomulebilirAdres('https://open.spotify.com/intl-tr/track/4uLU6hMCjMI75M1A2tKUQC?si=x'));

        foreach (['javascript:alert(1)//open.spotify.com/track/a', 'https://kotu.test/?open.spotify.com/track/a', 'http://youtu.be/dQw4w9WgXcQ', null] as $adres) {
            $this->assertNull(DigitalCard::gomulebilirAdres($adres));
        }
    }

    public function test_gorsel_olmayan_dosya_uzantisi_ne_olursa_olsun_reddedilir(): void
    {
        // Sahte dosya türünü adından bildirir; içeriğe bakıldığını görmek için gerçek dosya gerekir.
        $yol = tempnam(sys_get_temp_dir(), 'deste');
        file_put_contents($yol, '<?php echo 1;');

        $this->expectException(ValidationException::class);

        ImageService::guvenliUzanti(new UploadedFile($yol, 'resim.jpg', 'image/jpeg', null, true));
    }

    private function hesap(UserRole $rol, string $sifre, string $eposta = 'yonetici@ornek.test'): User
    {
        return User::factory()->create(['email' => $eposta, 'password' => $sifre, 'role' => $rol, 'is_active' => true]);
    }

    /** @param  array<string, mixed>  $ek */
    private function siparis(array $ek = []): Order
    {
        return Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_name' => 'Gizli Müşteri',
            'customer_phone' => '05551234567',
            'recipient_name' => 'Gizli Alıcı',
            'recipient_phone' => '05557654321',
            'delivery_city' => 'Aksaray',
            'delivery_district' => 'Merkez',
            'delivery_address' => 'Gizli Sokak No: 1',
            'delivery_date' => now()->addDay()->format('Y-m-d'),
            'delivery_time_slot' => '12:00 - 15:00',
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 100,
            'delivery_fee' => 0,
            'slot_fee' => 0,
            'total_amount' => 100,
            'status' => OrderStatus::PhotoReview,
            ...$ek,
        ]);
    }

    private function bildirim(Order $siparis, string $durum): \Illuminate\Testing\TestResponse
    {
        $no = str_replace('-', '', $siparis->order_number);

        return $this->post(route('checkout.paytr.callback'), [
            'merchant_oid' => $no,
            'status' => $durum,
            'total_amount' => '10000',
            'hash' => base64_encode(hash_hmac('sha256', $no.'tuz'.$durum.'10000', 'anahtar', true)),
        ]);
    }
}
