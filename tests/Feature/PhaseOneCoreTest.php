<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\FeatureFlag;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\CoreFoundationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseOneCoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoreFoundationSeeder::class);
    }

    public function test_public_storefront_and_auth_pages_return_ok_with_isolated_storefront_css(): void
    {
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Deste Çiçekçilik');
        $home->assertSee('Aksaray');
        $home->assertSee('storefront', false);
        $home->assertDontSee('admin-', false);
        $home->assertDontSee('Şans Çarkı');
        $home->assertDontSee('su-aritma');

        $this->get('/giris')->assertOk()->assertSee('Giriş Yap');
        $this->get('/kayit')->assertOk()->assertSee('Hızlı Üyelik');
    }

    public function test_order_status_enum_enforces_valid_transitions(): void
    {
        $this->assertTrue(OrderStatus::Pending->canTransitionTo(OrderStatus::Preparing));
        $this->assertTrue(OrderStatus::Preparing->canTransitionTo(OrderStatus::PhotoReview));
        $this->assertTrue(OrderStatus::PhotoReview->canTransitionTo(OrderStatus::Approved));
        $this->assertTrue(OrderStatus::Approved->canTransitionTo(OrderStatus::OnDelivery));
        $this->assertTrue(OrderStatus::OnDelivery->canTransitionTo(OrderStatus::Delivered));

        $this->assertFalse(OrderStatus::Delivered->canTransitionTo(OrderStatus::Pending));
        $this->assertFalse(OrderStatus::Cancelled->canTransitionTo(OrderStatus::Preparing));
        $this->assertSame('Fotoğraf Onayında', OrderStatus::PhotoReview->label());
    }

    public function test_settings_and_feature_flags_work_and_exclude_gifts_or_wheel(): void
    {
        $this->assertSame('Deste Çiçekçilik', Setting::getValue('site_name'));
        $this->assertSame('Aksaray', Setting::getValue('city'));

        Setting::setValue('working_hours', '09:00 - 21:00', 'contact');
        $this->assertSame('09:00 - 21:00', Setting::getValue('working_hours'));

        $this->assertTrue(FeatureFlag::enabled('photo_approval'));
        $this->assertTrue(FeatureFlag::enabled('qr_digital_card'));
        $this->assertTrue(FeatureFlag::enabled('custom_bouquet'));

        // Hediye ve şans çarkı kesinlikle bulunmamalı
        $this->assertDatabaseMissing('feature_flags', ['key' => 'gifts']);
        $this->assertDatabaseMissing('feature_flags', ['key' => 'lucky_wheel']);

        FeatureFlag::toggle('custom_bouquet', false);
        $this->assertFalse(FeatureFlag::enabled('custom_bouquet'));
    }

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/usta')->assertRedirect(route('login'));
        $this->get('/hesabim')->assertRedirect(route('login'));
    }

    public function test_customer_can_register_with_phone_and_access_only_customer_portal(): void
    {
        $response = $this->post('/kayit', [
            'name' => 'Ayşe Yılmaz',
            'phone' => '532 111 22 33',
            'password' => 'gizli123',
            'password_confirmation' => 'gizli123',
        ]);

        $response->assertRedirect(route('customer.account'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'phone' => '05321112233',
            'role' => UserRole::Customer->value,
        ]);

        $this->get('/hesabim')->assertOk()->assertSee('Ayşe Yılmaz');
        $this->get('/admin')->assertForbidden();
        $this->get('/usta')->assertForbidden();
    }

    public function test_craftsman_can_access_workshop_but_not_admin_panel(): void
    {
        $usta = User::query()->where('email', 'usta@destecicekcilik.com')->firstOrFail();

        $this->post('/giris', [
            'identifier' => 'usta@destecicekcilik.com',
            'password' => 'DesteUsta2026!',
        ])->assertRedirect(route('craftsman.index'));

        $this->actingAs($usta)->get('/usta')->assertOk()->assertSee('Usta Atölye Ekranı');
        $this->actingAs($usta)->get('/admin')->assertForbidden();
        $this->actingAs($usta)->get('/hesabim')->assertForbidden();
    }

    public function test_admin_can_login_with_phone_and_access_isolated_admin_panel(): void
    {
        $this->post('/giris', [
            'identifier' => '05412158412',
            'password' => 'DesteAdmin2026!',
        ])->assertRedirect(route('admin.dashboard'));

        $adminPage = $this->get('/admin');
        $adminPage->assertOk();
        $adminPage->assertSee('Yönetim Paneli');
        $adminPage->assertSee('admin-', false);
        $adminPage->assertDontSee('storefront-', false);

        $this->get('/usta')->assertOk();
        $this->get('/hesabim')->assertOk();

        $this->post('/cikis')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_can_login_with_gmail_or_admin_alias_and_turkish_keyboard_password(): void
    {
        // 1. Gmail ile giriş (yigituzar43@gmail.com)
        $this->post('/giris', [
            'identifier' => 'yigituzar43@gmail.com',
            'password' => 'DesteAdmin2026!',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->post('/cikis');

        // 2. admin@gmail.com ile giriş
        $this->post('/giris', [
            'identifier' => 'admin@gmail.com',
            'password' => 'DesteAdmin2026!',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->post('/cikis');

        // 3. Doğrudan "admin" yazarak ve cicek123456 şifresiyle giriş
        $this->post('/giris', [
            'identifier' => 'admin',
            'password' => 'cicek123456',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->post('/cikis');

        // 4. Türkçe klavye İ harfiyle (DesteAdmİn2026!) giriş
        $this->post('/giris', [
            'identifier' => 'admin@destecicekcilik.com',
            'password' => 'DesteAdmİn2026!',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }
}
