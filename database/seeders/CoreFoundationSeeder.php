<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\FeatureFlag;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class CoreFoundationSeeder extends Seeder
{
    public function run(): void
    {
        // Yönetici Hesapları (Farklı e-posta ve telefon varyasyonları)
        $admins = [
            [
                'email' => 'admin@destecicekcilik.com',
                'name' => 'Yunus Kargın',
                'phone' => '05412158412',
            ],
            [
                'email' => 'yigituzar43@gmail.com',
                'name' => 'Yiğit Uzar',
                'phone' => '05412158412',
            ],
            [
                'email' => 'admin@gmail.com',
                'name' => 'Yönetici',
                'phone' => '05412158412',
            ],
        ];

        foreach ($admins as $adm) {
            User::query()->updateOrCreate(
                ['email' => $adm['email']],
                [
                    'name' => $adm['name'],
                    'phone' => $adm['phone'],
                    'password' => 'DesteAdmin2026!',
                    'role' => UserRole::Admin,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        // Atölye Ustası Hesabı
        User::query()->updateOrCreate(
            ['email' => 'usta@destecicekcilik.com'],
            [
                'name' => 'Atölye Ustası',
                'phone' => '05412158413',
                'password' => 'DesteUsta2026!',
                'role' => UserRole::Craftsman,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Temel işletme ayarları
        $settings = [
            ['key' => 'site_name', 'value' => 'Deste Çiçekçilik', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_owner', 'value' => 'Deste Çiçekçilik Yunus Kargın', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Aksaray Aynı Gün Taze Çiçek Siparişi', 'group' => 'general', 'type' => 'text'],
            ['key' => 'city', 'value' => 'Aksaray', 'group' => 'delivery', 'type' => 'text'],
            ['key' => 'phone', 'value' => '0541 215 84 12', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'whatsapp_number', 'value' => '905412158412', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'email', 'value' => 'info@destecicekcilik.com', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'address', 'value' => 'Aksaray Merkez', 'group' => 'contact', 'type' => 'textarea'],
            ['key' => 'working_hours', 'value' => 'Her gün 08:30 – 22:00', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'paytr_mode', 'value' => 'test', 'group' => 'payment', 'type' => 'text'],
            ['key' => 'cash_on_delivery_enabled', 'value' => '1', 'group' => 'payment', 'type' => 'boolean'],
        ];

        foreach ($settings as $item) {
            Setting::query()->updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'group' => $item['group'], 'type' => $item['type']]
            );
        }
        Setting::clearCache();

        // Modüler Feature Flags (Hediye & Şans Çarkı kesinlikle yok)
        $flags = [
            [
                'key' => 'photo_approval',
                'name' => 'Fotoğraf Onaylı Teslimat',
                'description' => 'Atölyede hazırlanan çiçeğin fotoğrafını müşteriye onay linkiyle gönderme.',
                'is_enabled' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'ai_card_note',
                'name' => 'AI Kart Notu Yazıcı',
                'description' => 'Sipariş sırasında duygu ve alıcıya göre doğal Türkçe kart notu önerisi.',
                'is_enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'qr_digital_card',
                'name' => 'QR Dijital / Sesli-Videolu Kart',
                'description' => 'A4 kart notuna otomatik QR kod basarak alıcıya dijital mesaj ekranı sunma.',
                'is_enabled' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'custom_bouquet',
                'name' => 'Kendi Buketini Tasarla',
                'description' => 'Günlük mezat stoğuna göre dal, ambalaj ve kurdele seçerek özel buket oluşturma.',
                'is_enabled' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'whatsapp_quick_order',
                'name' => 'WhatsApp Hızlı Sipariş',
                'description' => 'Ürün detay sayfasından tek tıkla WhatsApp üzerinden sipariş başlatma.',
                'is_enabled' => true,
                'sort_order' => 5,
            ],
            [
                'key' => 'google_reviews',
                'name' => 'Müşteri & Google Yorumları',
                'description' => 'Onaylı müşteri değerlendirmelerini ve Google yorumlarını vitrinde gösterme.',
                'is_enabled' => true,
                'sort_order' => 6,
            ],
            [
                'key' => 'blog',
                'name' => 'Blog & Çiçek Bakım Rehberi',
                'description' => 'SEO odaklı çiçek bakımı ve rehber içerikleri bölümü.',
                'is_enabled' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($flags as $flag) {
            FeatureFlag::query()->updateOrCreate(
                ['key' => $flag['key']],
                $flag
            );
        }
        FeatureFlag::clearCache();
    }
}
