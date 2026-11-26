<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use Illuminate\Database\Seeder;

class CatalogFoundationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Temel Çiçek Kategorileri (Ürünler Faz 8'de katalog PDF'inden gelecek)
        $categories = [
            [
                'name' => 'Gül Buketleri',
                'slug' => 'gul-buketleri',
                'description' => 'Taze kırmızı, beyaz ve pembe ithal gül buketleri.',
                'image_path' => 'products/15-adetli-gul-buketi-ayicikli_1_card.webp',
                'sort_order' => 1,
            ],
            [
                'name' => 'Vazoda Çiçekler',
                'slug' => 'vazoda-cicekler',
                'description' => 'Cam ve seramik vazoda taze tasarım çiçek aranjmanları.',
                'image_path' => 'products/p05_vazoda_lilyum_gul_card.webp',
                'sort_order' => 2,
            ],
            [
                'name' => 'Kutuda Çiçekler',
                'slug' => 'kutuda-cicekler',
                'description' => 'Özel kadife ve silindir tasarım kutularda taze çiçekler.',
                'image_path' => 'products/p08_kadife_kutu_gul_card.webp',
                'sort_order' => 3,
            ],
            [
                'name' => 'Orkide & Saksı',
                'slug' => 'orkide-ve-saksi',
                'description' => 'Çift dallı asil orkideler ve uzun ömürlü salon bitkileri.',
                'image_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_1_card.webp',
                'sort_order' => 4,
            ],
            [
                'name' => 'Açılış & Düğün Çelengi',
                'slug' => 'acilis-ve-dugun-celengi',
                'description' => 'Kurumsal isim şeritli merasim, açılış ve tören çelenkleri.',
                'image_path' => 'products/p15_ferforje_acilis_celengi_card.webp',
                'sort_order' => 5,
            ],
            [
                'name' => 'Tasarım Aranjmanlar',
                'slug' => 'tasarim-aranjmanlar',
                'description' => 'Deste Çiçekçilik atölyesine özel lüks taze çiçek kompozisyonları.',
                'image_path' => 'products/kaktus-teraryum-aranjmani_1_card.webp',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $cat) {
            Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat + ['is_active' => true]
            );
        }

        // 2. Aksaray Teslimat Bölgeleri & Kurye Ücretleri
        $regions = [
            [
                'city' => 'Aksaray',
                'name' => 'Aksaray Merkez',
                'slug' => 'aksaray-merkez',
                'fee' => 0.00,
                'min_order_amount' => 0.00,
                'estimated_delivery_time' => '45 – 60 dk',
                'sort_order' => 1,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'TOKİ & ASÜ Kampüs Bölgesi',
                'slug' => 'toki-asu-kampus',
                'fee' => 50.00,
                'min_order_amount' => 350.00,
                'estimated_delivery_time' => '60 – 90 dk',
                'sort_order' => 2,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Organize Sanayi Bölgesi (OSB)',
                'slug' => 'organize-sanayi',
                'fee' => 75.00,
                'min_order_amount' => 400.00,
                'estimated_delivery_time' => '60 – 90 dk',
                'sort_order' => 3,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Sultanhanı',
                'slug' => 'sultanhanı',
                'fee' => 150.00,
                'min_order_amount' => 600.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'sort_order' => 4,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Ortaköy',
                'slug' => 'ortakoy',
                'fee' => 200.00,
                'min_order_amount' => 750.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'sort_order' => 5,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Güzelyurt',
                'slug' => 'guzelyurt',
                'fee' => 200.00,
                'min_order_amount' => 750.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'sort_order' => 6,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Gülağaç',
                'slug' => 'gulagac',
                'fee' => 200.00,
                'min_order_amount' => 750.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'sort_order' => 7,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Eskil',
                'slug' => 'eskil',
                'fee' => 250.00,
                'min_order_amount' => 900.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'sort_order' => 8,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Ağaçören',
                'slug' => 'agacoren',
                'fee' => 250.00,
                'min_order_amount' => 900.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'sort_order' => 9,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Sarıyahşi',
                'slug' => 'sariyahsi',
                'fee' => 250.00,
                'min_order_amount' => 900.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'sort_order' => 10,
            ],
        ];

        foreach ($regions as $reg) {
            DeliveryRegion::query()->updateOrCreate(
                ['slug' => $reg['slug']],
                $reg + ['is_active' => true]
            );
        }

        // 3. Teslimat Saat Dilimleri
        $slots = [
            [
                'title' => '09:00 – 12:00 (Sabah Teslimatı)',
                'start_time' => '09:00',
                'end_time' => '12:00',
                'extra_fee' => 0.00,
                'is_vip' => false,
                'sort_order' => 1,
            ],
            [
                'title' => '12:00 – 15:00 (Öğle Teslimatı)',
                'start_time' => '12:00',
                'end_time' => '15:00',
                'extra_fee' => 0.00,
                'is_vip' => false,
                'sort_order' => 2,
            ],
            [
                'title' => '15:00 – 18:00 (Öğleden Sonra)',
                'start_time' => '15:00',
                'end_time' => '18:00',
                'extra_fee' => 0.00,
                'is_vip' => false,
                'sort_order' => 3,
            ],
            [
                'title' => '18:00 – 22:00 (Akşam Teslimatı)',
                'start_time' => '18:00',
                'end_time' => '22:00',
                'extra_fee' => 0.00,
                'is_vip' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'VIP Özel Saat / Ekspres Kurye',
                'start_time' => '08:00',
                'end_time' => '23:59',
                'extra_fee' => 150.00,
                'is_vip' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($slots as $slot) {
            DeliveryTimeSlot::query()->updateOrCreate(
                ['title' => $slot['title']],
                $slot + ['is_active' => true]
            );
        }
    }
}
