<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RealCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Aksaray Teslimat Bölgeleri ve SEO Alanları
        $regions = [
            [
                'city' => 'Aksaray',
                'name' => 'Aksaray Merkez',
                'slug' => 'aksaray-merkez',
                'fee' => 0.00,
                'min_order_amount' => 0.00,
                'estimated_delivery_time' => '45 – 60 dk',
                'seo_title' => 'Aksaray Merkez Çiçek Siparişi — Aynı Gün 45 Dk Teslimat | Deste Çiçekçilik',
                'seo_description' => 'Aksaray Merkez tüm mahallelere aynı gün taze çiçek siparişi. Gül buketleri, vazo aranjmanları, orkide ve çelenkler Yunus Usta güvencesiyle kapınızda.',
                'seo_content' => 'Aksaray Merkez mahallelerinin tamamına (Taşpazar, Hacılar Harmanı, Paşacık, Ereğlikapı, Zafer, Meydan, Pamucak ve Kılıçaslan) aynı gün 45-60 dakika içerisinde teslimat yapıyoruz. Atölyemizde hazırlanan her çiçek yola çıkmadan önce fotoğraf onayından geçer.',
                'landmarks' => 'Taşpazar, Hacılar Harmanı, Paşacık, Ereğlikapı, Meydan, Zafer Mahalleleri',
                'sort_order' => 1,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'TOKİ & ASÜ Kampüs Bölgesi',
                'slug' => 'toki-asu-kampus',
                'fee' => 50.00,
                'min_order_amount' => 350.00,
                'estimated_delivery_time' => '60 – 90 dk',
                'seo_title' => 'Aksaray ASÜ Kampüs & TOKİ Çiçek Siparişi | Deste Çiçekçilik',
                'seo_description' => 'Aksaray Üniversitesi Kampüsü fakülteleri, öğrenci yurtları ve TOKİ konutlarına hızlı çiçek teslimatı. Doğum günü, tebrik ve mezuniyet çiçekleri.',
                'seo_content' => 'Aksaray Üniversitesi öğrencileri, akademisyenleri ve idari personeli için kampüs teslimatımız mevcuttur. Rektörlük, fakülteler ve KYK yurtlarına özel teslimat noktalarımızla çiçekleriniz taze olarak sevdiklerinize ulaştırılır.',
                'landmarks' => 'Aksaray Üniversitesi, KYK Yurtları, 1. ve 2. Etap TOKİ Konutları',
                'sort_order' => 2,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Organize Sanayi Bölgesi (OSB)',
                'slug' => 'organize-sanayi',
                'fee' => 75.00,
                'min_order_amount' => 400.00,
                'estimated_delivery_time' => '60 – 90 dk',
                'seo_title' => 'Aksaray OSB Çiçek Siparişi — Kurumsal & Tebrik Çelenkleri | Deste Çiçekçilik',
                'seo_description' => 'Aksaray Organize Sanayi Bölgesi fabrikalarına açılış çelengi, terfi ve kutlama çiçekleri hızlı teslimat.',
                'seo_content' => 'Aksaray OSB 1, 2 ve 3. kısım fabrikalarına kurumsal çiçek teslimatı yapıyoruz. Yeni fabrika açılışları, kutlama merasimleri ve yönetici tebrik buketleri profesyonel kuryemiz ile elden teslim edilir.',
                'landmarks' => 'Aksaray OSB 1. 2. ve 3. Kısım Fabrikaları, Yönetim Binası',
                'sort_order' => 3,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Sultanhanı',
                'slug' => 'sultanhani',
                'fee' => 180.00,
                'min_order_amount' => 600.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'seo_title' => 'Sultanhanı Çiçek Siparişi — Deste Çiçekçilik',
                'seo_description' => 'Tarihi Sultanhanı ilçesine özel tasarım canlı çiçek buketleri ve çelenk teslimatı.',
                'seo_content' => 'Sultanhanı ilçesine aynı gün planlı çiçek siparişi hizmeti sunuyoruz. Düğün, nişan ve özel gün buketleriniz özel kuryemizle adrese ulaştırılır.',
                'landmarks' => 'Sultanhanı Kervansarayı, İlçe Merkezi',
                'sort_order' => 4,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Ortaköy',
                'slug' => 'ortakoy',
                'fee' => 200.00,
                'min_order_amount' => 750.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'seo_title' => 'Ortaköy Çiçek Siparişi — Aksaray Deste Çiçekçilik',
                'seo_description' => 'Aksaray Ortaköy ilçesine özel gün çiçekleri, buket ve çelenk siparişi.',
                'seo_content' => 'Ortaköy ilçe merkezi ve köylerine aynı gün planlı çiçek siparişi kabul edilmektedir. Siparişiniz hazırlanırken fotoğraflanarak onayınıza sunulur.',
                'landmarks' => 'Ortaköy İlçe Merkezi, Hükümet Konağı Çevresi',
                'sort_order' => 5,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Eskil',
                'slug' => 'eskil',
                'fee' => 250.00,
                'min_order_amount' => 800.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'seo_title' => 'Eskil Çiçek Siparişi — Taze Çiçek Gönder | Deste Çiçekçilik',
                'seo_description' => 'Aksaray Eskil ilçesi için canlı çiçek siparişi ve adrese teslimat.',
                'seo_content' => 'Eskil ilçemize taze gül buketleri, saksı orkideleri ve kutuda çiçek teslimatlarımız özenle yapılmaktadır.',
                'landmarks' => 'Eskil Merkez ve Çevre Mahalleler',
                'sort_order' => 6,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Gülağaç',
                'slug' => 'gulagac',
                'fee' => 220.00,
                'min_order_amount' => 800.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'seo_title' => 'Gülağaç Çiçek Siparişi — Aynı Gün Canlı Çiçek | Deste Çiçekçilik',
                'seo_description' => 'Gülağaç ve Mamasın Barajı çevresi için hızlı çiçek gönderimi.',
                'seo_content' => 'Gülağaç ilçe merkezi ve köylerine taze çiçek siparişleriniz aynı gün ulaştırılır.',
                'landmarks' => 'Gülağaç Merkez, Meydan',
                'sort_order' => 7,
            ],
            [
                'city' => 'Aksaray',
                'name' => 'Güzelyurt',
                'slug' => 'guzelyurt',
                'fee' => 240.00,
                'min_order_amount' => 800.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'seo_title' => 'Güzelyurt Çiçek Siparişi — Tarihi Konaklar & Merkez | Deste Çiçekçilik',
                'seo_description' => 'Güzelyurt ilçesine özel çiçek buketi ve aranjman teslimatı.',
                'seo_content' => 'Kapadokya kapısı Güzelyurt tarihi konaklarına, otellerine ve ilçe merkezine özel çiçek siparişi hizmetimiz bulunmaktadır.',
                'landmarks' => 'Güzelyurt Tarihi Konaklar, Manastır Vadisi, Merkez',
                'sort_order' => 8,
            ],
        ];

        foreach ($regions as $reg) {
            DeliveryRegion::query()->updateOrCreate(
                ['city' => $reg['city'], 'name' => $reg['name']],
                $reg + ['is_active' => true]
            );
        }

        // 2. Kategoriler Haritası
        $categories = Category::all()->keyBy('slug');

        // 3. Gerçek WhatsApp Katalog Ürünleri & WebP Görsel İlişkileri
        $products = array (
  0 => 
  array (
    'category_slug' => 'gul-buketleri',
    'name' => 'Pembe Karışık Buket',
    'slug' => 'pembe-karisik-buket',
    'summary' => 'Pembe krizantem, hüsnüyusuf ve taze mevsim çiçekleriyle sarılmış usta işi özel buket.',
    'description' => 'Deste Çiçekçilik atölyesinde Yunus Usta tarafından taze pembe krizantem, hüsnüyusuf ve ithal dolgu yeşillikleriyle hazırlanan zarif karışık buket. Özel pembe tasarım ambalajında ve saten kurdelesiyle teslim edilir. Aksaray içi aynı gün teslimata uygundur.',
    'care_tips' => 'Vazo suyunu her gün yenileyiniz. Sap uçlarını 2 günde bir çapraz keserek tazeliğini koruyunuz.',
    'base_price' => 2000,
    'campaign_price' => NULL,
    'badge' => 'Özel Tasarım',
    'is_featured' => true,
    'sort_order' => 1,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/pembe-karisik-buket_1_orig.png',
        'thumb_path' => 'products/pembe-karisik-buket_1_thumb.webp',
        'card_path' => 'products/pembe-karisik-buket_1_card.webp',
        'detail_path' => 'products/pembe-karisik-buket_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  1 => 
  array (
    'category_slug' => 'gul-buketleri',
    'name' => 'Karışık Buket 1',
    'slug' => 'karisik-buket-1',
    'summary' => 'Sarı, bordo ve beyaz taze çiçeklerin ahenkle buluştuğu zengin karışık buket.',
    'description' => 'Canlı sarı, bordo ve beyaz krizantemler ile mevsim yeşilliklerinin ustalıkla harmanlandığı enerjik aranjman. Doğum günü, tebrik ve kutlama günleri için idealdir.',
    'care_tips' => 'Doğrudan yakıcı güneşten ve klimadan uzak, serin bir alanda sergileyiniz.',
    'base_price' => 1750,
    'campaign_price' => NULL,
    'badge' => 'Çok Satan',
    'is_featured' => true,
    'sort_order' => 2,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/karisik-buket-1_1_orig.png',
        'thumb_path' => 'products/karisik-buket-1_1_thumb.webp',
        'card_path' => 'products/karisik-buket-1_1_card.webp',
        'detail_path' => 'products/karisik-buket-1_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  2 => 
  array (
    'category_slug' => 'gul-buketleri',
    'name' => 'Karışık Buket 2',
    'slug' => 'karisik-buket-2',
    'summary' => 'Pembe tasarım ambalajında rengarenk taze kır ve krizantem buketi.',
    'description' => 'Sarı, pembe ve beyaz mevsim çiçekleriyle hazırlanan neşeli buket. Sevdiklerinize günün her saatinde içten bir tebessüm bırakır.',
    'care_tips' => 'Vazoya koymadan önce alt yaprakları temizleyiniz.',
    'base_price' => 1500,
    'campaign_price' => NULL,
    'badge' => 'Taze Çiçek',
    'is_featured' => true,
    'sort_order' => 3,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/karisik-buket-2_1_orig.png',
        'thumb_path' => 'products/karisik-buket-2_1_thumb.webp',
        'card_path' => 'products/karisik-buket-2_1_card.webp',
        'detail_path' => 'products/karisik-buket-2_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  3 => 
  array (
    'category_slug' => 'gul-buketleri',
    'name' => 'Karışık Papatyalar',
    'slug' => 'karisik-papatyalar',
    'summary' => 'Turuncu modern ambalajında taptaze renkli papatya aranjmanı.',
    'description' => 'Doğallığın ve samimiyetin simgesi taze papatyalar. Turuncu kontrast ambalajı ve taze kokusuyla Aksaray\'da en çok tercih edilen samimi hediye.',
    'care_tips' => 'Papatyalar suyu çok sever, vazo suyunu eksiltmeyiniz.',
    'base_price' => 1500,
    'campaign_price' => 1250,
    'badge' => 'İndirimli',
    'is_featured' => true,
    'sort_order' => 4,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/karisik-papatyalar_1_orig.png',
        'thumb_path' => 'products/karisik-papatyalar_1_thumb.webp',
        'card_path' => 'products/karisik-papatyalar_1_card.webp',
        'detail_path' => 'products/karisik-papatyalar_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
      1 => 
      array (
        'original_path' => 'products/karisik-papatyalar_2_orig.png',
        'thumb_path' => 'products/karisik-papatyalar_2_thumb.webp',
        'card_path' => 'products/karisik-papatyalar_2_card.webp',
        'detail_path' => 'products/karisik-papatyalar_2_detail.webp',
        'is_primary' => false,
        'sort_order' => 1,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  4 => 
  array (
    'category_slug' => 'gul-buketleri',
    'name' => 'Papatya, Gerbera ve Hüsnüyusuf Buketi',
    'slug' => 'papatya-gerbera-ve-husnuyusuf-buketi',
    'summary' => 'Pembe gerbera, krizantem ve kokulu hüsnüyusuflarla hazırlanan zengin buket.',
    'description' => 'Lila ambalajında göz alıcı pembe gerberalar, beyaz papatyalar ve hüsnüyusuf dalları. Özel günlerde zarafet arayanlar için tasarlandı.',
    'care_tips' => 'Vazo suyuna birkaç damla limon veya çiçek besini ekleyebilirsiniz.',
    'base_price' => 1750,
    'campaign_price' => 1500,
    'badge' => 'Usta Seçimi',
    'is_featured' => true,
    'sort_order' => 5,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/papatya-gerbera-ve-husnuyusuf-buketi_1_orig.png',
        'thumb_path' => 'products/papatya-gerbera-ve-husnuyusuf-buketi_1_thumb.webp',
        'card_path' => 'products/papatya-gerbera-ve-husnuyusuf-buketi_1_card.webp',
        'detail_path' => 'products/papatya-gerbera-ve-husnuyusuf-buketi_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  5 => 
  array (
    'category_slug' => 'gul-buketleri',
    'name' => 'Papatya ve Gerbera Buketi',
    'slug' => 'papatya-ve-gerbera-buketi',
    'summary' => 'Bordo ambalajında canlı sarı, turuncu ve kırmızı gerbera ile papatyalar.',
    'description' => 'Renk cümbüşü! Sıcak tonlardaki ithal gerberalar ve taze papatyalar bordo ambalajıyla şık bir kontrast oluşturur.',
    'care_tips' => 'Gerbera sapları hassastır, vazoda 5-7 cm derinliğinde su yeterlidir.',
    'base_price' => 1750,
    'campaign_price' => 1500,
    'badge' => 'Yeni Tasarım',
    'is_featured' => true,
    'sort_order' => 6,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/papatya-ve-gerbera-buketi_1_orig.png',
        'thumb_path' => 'products/papatya-ve-gerbera-buketi_1_thumb.webp',
        'card_path' => 'products/papatya-ve-gerbera-buketi_1_card.webp',
        'detail_path' => 'products/papatya-ve-gerbera-buketi_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
      1 => 
      array (
        'original_path' => 'products/papatya-ve-gerbera-buketi_2_orig.png',
        'thumb_path' => 'products/papatya-ve-gerbera-buketi_2_thumb.webp',
        'card_path' => 'products/papatya-ve-gerbera-buketi_2_card.webp',
        'detail_path' => 'products/papatya-ve-gerbera-buketi_2_detail.webp',
        'is_primary' => false,
        'sort_order' => 1,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  6 => 
  array (
    'category_slug' => 'tasarim-aranjmanlar',
    'name' => 'Kaktüs Teraryum Aranjmanı',
    'slug' => 'kaktus-teraryum-aranjmani',
    'summary' => 'Özel tasarım seramik saksıda canlı sukulent, kaktüs ve figürlü minyatür bahçe.',
    'description' => 'Ofis masaları ve evler için bakımı en kolay, en şık hediye. Doğal taşlar, kuru başaklar ve sevimli minyatür detaylarıyla aylarca canlı kalan özel teraryum kompozisyonu.',
    'care_tips' => 'Ayda 1-2 kez toprağın dibine az miktarda su veriniz. Aydınlık mekanları sever.',
    'base_price' => 1750,
    'campaign_price' => 1500,
    'badge' => 'Uzun Ömürlü',
    'is_featured' => true,
    'sort_order' => 7,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/kaktus-teraryum-aranjmani_1_orig.jpeg',
        'thumb_path' => 'products/kaktus-teraryum-aranjmani_1_thumb.webp',
        'card_path' => 'products/kaktus-teraryum-aranjmani_1_card.webp',
        'detail_path' => 'products/kaktus-teraryum-aranjmani_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
      1 => 
      array (
        'original_path' => 'products/kaktus-teraryum-aranjmani_2_orig.jpeg',
        'thumb_path' => 'products/kaktus-teraryum-aranjmani_2_thumb.webp',
        'card_path' => 'products/kaktus-teraryum-aranjmani_2_card.webp',
        'detail_path' => 'products/kaktus-teraryum-aranjmani_2_detail.webp',
        'is_primary' => false,
        'sort_order' => 1,
      ),
      2 => 
      array (
        'original_path' => 'products/kaktus-teraryum-aranjmani_3_orig.jpeg',
        'thumb_path' => 'products/kaktus-teraryum-aranjmani_3_thumb.webp',
        'card_path' => 'products/kaktus-teraryum-aranjmani_3_card.webp',
        'detail_path' => 'products/kaktus-teraryum-aranjmani_3_detail.webp',
        'is_primary' => false,
        'sort_order' => 2,
      ),
      3 => 
      array (
        'original_path' => 'products/kaktus-teraryum-aranjmani_4_orig.foto 1500tl',
        'thumb_path' => 'products/kaktus-teraryum-aranjmani_4_thumb.webp',
        'card_path' => 'products/kaktus-teraryum-aranjmani_4_card.webp',
        'detail_path' => 'products/kaktus-teraryum-aranjmani_4_detail.webp',
        'is_primary' => false,
        'sort_order' => 3,
      ),
      4 => 
      array (
        'original_path' => 'products/kaktus-teraryum-aranjmani_5_orig.foto 1500tl',
        'thumb_path' => 'products/kaktus-teraryum-aranjmani_5_thumb.webp',
        'card_path' => 'products/kaktus-teraryum-aranjmani_5_card.webp',
        'detail_path' => 'products/kaktus-teraryum-aranjmani_5_detail.webp',
        'is_primary' => false,
        'sort_order' => 4,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  7 => 
  array (
    'category_slug' => 'orkide-ve-saksi',
    'name' => 'Benjamin Salon Bitkisi',
    'slug' => 'benjamin-salon-bitkisi',
    'summary' => 'Hayırlı olsun, yeni iş ve ev hediyesi için taze ve gür yapraklı Ficus Benjamin.',
    'description' => 'Yeşil yapraklarıyla mekanlara ferahlık ve zenginlik katan klasik salon bitkisi. Destek çubuğu ve kaliteli saksısıyla teslim edilir.',
    'care_tips' => 'Aydınlık ancak doğrudan yakıcı güneş almayan ortamda tutunuz. Toprağı kurudukça sulayınız.',
    'base_price' => 2000,
    'campaign_price' => 1750,
    'badge' => 'Hayırlı Olsun',
    'is_featured' => false,
    'sort_order' => 8,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/benjamin-salon-bitkisi_1_orig.jpeg',
        'thumb_path' => 'products/benjamin-salon-bitkisi_1_thumb.webp',
        'card_path' => 'products/benjamin-salon-bitkisi_1_card.webp',
        'detail_path' => 'products/benjamin-salon-bitkisi_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  8 => 
  array (
    'category_slug' => 'orkide-ve-saksi',
    'name' => 'Çiftli Şeflera Salon Bitkisi',
    'slug' => 'ciftli-seflera-salon-bitkisi',
    'summary' => 'Alacalı sarı-yeşil yapraklı, çift gövdeli dayanıklı Şeflera bitkisi.',
    'description' => 'Şemsiye yapraklı yapısıyla havayı temizleyen ve ofis ortamına mükemmel uyum sağlayan tropikal süs bitkisi. Yeni iş tebriği için mükemmel bir seçimdir.',
    'care_tips' => 'Haftada bir kez sulayınız, aşırı sulamadan kaçınınız.',
    'base_price' => 2000,
    'campaign_price' => 1750,
    'badge' => 'Ofis & Salon',
    'is_featured' => false,
    'sort_order' => 9,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/ciftli-seflera-salon-bitkisi_1_orig.jpeg',
        'thumb_path' => 'products/ciftli-seflera-salon-bitkisi_1_thumb.webp',
        'card_path' => 'products/ciftli-seflera-salon-bitkisi_1_card.webp',
        'detail_path' => 'products/ciftli-seflera-salon-bitkisi_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  9 => 
  array (
    'category_slug' => 'orkide-ve-saksi',
    'name' => 'Çiftli Kauçuk Salon Bitkisi',
    'slug' => 'ciftli-kaucuk-salon-bitkisi',
    'summary' => 'Geniş koyu yeşil parlak yapraklı, çift gövdeli gösterişli kauçuk ağacı.',
    'description' => 'Salon ve ofislerin vazgeçilmez asil bitkisi. Geniş etli yaprakları toz tutmaz ve mekanın havasını arındırır.',
    'care_tips' => 'Yapraklarını ara sıra nemli bezle siliniz. Toprağı kurudukça su veriniz.',
    'base_price' => 2000,
    'campaign_price' => 1750,
    'badge' => 'Büyük Boy',
    'is_featured' => false,
    'sort_order' => 10,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/ciftli-kaucuk-salon-bitkisi_1_orig.jpeg',
        'thumb_path' => 'products/ciftli-kaucuk-salon-bitkisi_1_thumb.webp',
        'card_path' => 'products/ciftli-kaucuk-salon-bitkisi_1_card.webp',
        'detail_path' => 'products/ciftli-kaucuk-salon-bitkisi_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  10 => 
  array (
    'category_slug' => 'gul-buketleri',
    'name' => '15 Adetli Gül Buketi (Ayıcıklı Özel Tasarım)',
    'slug' => '15-adetli-gul-buketi-ayicikli',
    'summary' => '15 adet taze ithal kırmızı gül, cipsofilya, hasır file ambalaj ve sevimli ayıcık.',
    'description' => 'Sevginizi anlatmanın en tatlı yolu! 15 iri goncalı taze kırmızı gül, beyaz cipsofilyalar, doğal hasır file ambalaj ve bukete sarılmış sevimli peluş ayıcık. Sevgililer günü, yıldönümü ve doğum günleri için kusursuz hediye.',
    'care_tips' => 'Vazoya aktarırken saplarını eğik kesiniz.',
    'base_price' => 1750,
    'campaign_price' => NULL,
    'badge' => 'Romantik',
    'is_featured' => true,
    'sort_order' => 11,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/15-adetli-gul-buketi-ayicikli_1_orig.jpeg',
        'thumb_path' => 'products/15-adetli-gul-buketi-ayicikli_1_thumb.webp',
        'card_path' => 'products/15-adetli-gul-buketi-ayicikli_1_card.webp',
        'detail_path' => 'products/15-adetli-gul-buketi-ayicikli_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  11 => 
  array (
    'category_slug' => 'orkide-ve-saksi',
    'name' => 'Tekli Kauçuk Salon Bitkisi',
    'slug' => 'tekli-kaucuk-salon-bitkisi',
    'summary' => 'Sağlıklı iri yapraklı tek gövdeli kauçuk salon bitkisi.',
    'description' => 'Kompakt ve zarif kauçuk bitkisi. Masa kenarları ve köşe noktalar için modern bir yeşil dokunuş.',
    'care_tips' => 'Aydınlık mekanları sever, tabak suyunu bekletmeyiniz.',
    'base_price' => 1500,
    'campaign_price' => 1250,
    'badge' => 'Hayırlı Olsun',
    'is_featured' => false,
    'sort_order' => 12,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/tekli-kaucuk-salon-bitkisi_1_orig.jpeg',
        'thumb_path' => 'products/tekli-kaucuk-salon-bitkisi_1_thumb.webp',
        'card_path' => 'products/tekli-kaucuk-salon-bitkisi_1_card.webp',
        'detail_path' => 'products/tekli-kaucuk-salon-bitkisi_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  12 => 
  array (
    'category_slug' => 'orkide-ve-saksi',
    'name' => 'Çift Dallı Asil Phalaenopsis Orkide',
    'slug' => 'cift-dalli-asil-phalaenopsis-orkide',
    'summary' => 'Bol tomurcuklu birinci sınıf çift dallı orkide, tül ve şifon kurdele süslemeli.',
    'description' => 'Zarafetin ve prestijin simgesi. Bol tomurcuklu, haftalarca çiçekli kalan birinci sınıf ithal Phalaenopsis orkide. Mor veya beyaz renk seçenekleriyle.',
    'care_tips' => 'Haftada 1 çay bardağı su veriniz, şeffaf iç saksısının ışık almasını sağlayınız.',
    'base_price' => 2000,
    'campaign_price' => 1750,
    'badge' => 'Asil & Zarif',
    'is_featured' => true,
    'sort_order' => 13,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_1_orig.jpeg',
        'thumb_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_1_thumb.webp',
        'card_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_1_card.webp',
        'detail_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
      1 => 
      array (
        'original_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_2_orig.jpeg',
        'thumb_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_2_thumb.webp',
        'card_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_2_card.webp',
        'detail_path' => 'products/cift-dalli-asil-phalaenopsis-orkide_2_detail.webp',
        'is_primary' => false,
        'sort_order' => 1,
      ),
    ),
    'variants' => 
    array (
      0 => 
      array (
        'name' => 'Asil Mor Orkide',
        'price_difference' => 0,
        'is_default' => true,
        'sort_order' => 0,
      ),
      1 => 
      array (
        'name' => 'Saf Beyaz Orkide',
        'price_difference' => 0,
        'is_default' => false,
        'sort_order' => 1,
      ),
    ),
  ),
  13 => 
  array (
    'category_slug' => 'orkide-ve-saksi',
    'name' => 'Guzmanya Salon Bitkisi',
    'slug' => 'guzmanya-salon-bitkisi',
    'summary' => 'Ateş kırmızısı çiçeğiyle dayanıklı tropikal Guzmanya salon bitkisi.',
    'description' => 'Yıldız şeklindeki parlak kırmızı çiçeği aylarca solmadan kalan tropik salon bitkisi. Ev ve ofisler için enerji veren bir hediye.',
    'care_tips' => 'Gövde rozetinin ortasından az miktarda oda sıcaklığında su veriniz.',
    'base_price' => 1500,
    'campaign_price' => 1250,
    'badge' => 'Canlı Renk',
    'is_featured' => false,
    'sort_order' => 14,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/guzmanya-salon-bitkisi_1_orig.jpeg',
        'thumb_path' => 'products/guzmanya-salon-bitkisi_1_thumb.webp',
        'card_path' => 'products/guzmanya-salon-bitkisi_1_card.webp',
        'detail_path' => 'products/guzmanya-salon-bitkisi_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
  14 => 
  array (
    'category_slug' => 'orkide-ve-saksi',
    'name' => 'Gala Çiçeği (Calla Lily)',
    'slug' => 'gala-cicegi-calla-lily',
    'summary' => 'Koyu mor kadeh çiçekleriyle asil ve zarif saksı Calla Lily Gala bitkisi.',
    'description' => 'Zarafetin en özel hali. Derin mor renkli kadeh çiçekleri ve benekli yapraklarıyla seçkin bir saksı çiçeği.',
    'care_tips' => 'Toprağı hafif nemli kalacak şekilde düzenli sulayınız.',
    'base_price' => 1200,
    'campaign_price' => 1000,
    'badge' => 'Nadir Tür',
    'is_featured' => false,
    'sort_order' => 15,
    'stock_quantity' => 99,
    'images' => 
    array (
      0 => 
      array (
        'original_path' => 'products/gala-cicegi-calla-lily_1_orig.jpeg',
        'thumb_path' => 'products/gala-cicegi-calla-lily_1_thumb.webp',
        'card_path' => 'products/gala-cicegi-calla-lily_1_card.webp',
        'detail_path' => 'products/gala-cicegi-calla-lily_1_detail.webp',
        'is_primary' => true,
        'sort_order' => 0,
      ),
    ),
    'variants' => 
    array (
    ),
  ),
);

        foreach ($products as $pData) {
            $cat = $categories->get($pData['category_slug']);
            if (! $cat) {
                continue;
            }

            $product = Product::query()->updateOrCreate(
                ['slug' => $pData['slug']],
                [
                    'category_id' => $cat->id,
                    'name' => $pData['name'],
                    'summary' => $pData['summary'],
                    'description' => $pData['description'],
                    'care_tips' => $pData['care_tips'],
                    'base_price' => $pData['base_price'],
                    'campaign_price' => $pData['campaign_price'],
                    'badge' => $pData['badge'],
                    'is_featured' => $pData['is_featured'],
                    'is_active' => true,
                    'sort_order' => $pData['sort_order'],
                    'stock_quantity' => $pData['stock_quantity'] ?? 50,
                ]
            );

            // Ürün Görselleri
            if (! empty($pData['images'])) {
                // Eski görselleri temizle veya güncelle
                ProductImage::where('product_id', $product->id)->delete();
                foreach ($pData['images'] as $imgData) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'original_path' => $imgData['original_path'],
                        'thumb_path' => $imgData['thumb_path'],
                        'card_path' => $imgData['card_path'],
                        'detail_path' => $imgData['detail_path'],
                        'is_primary' => $imgData['is_primary'],
                        'sort_order' => $imgData['sort_order'],
                    ]);
                }
            }

            // Varyantlar
            if (! empty($pData['variants'])) {
                ProductVariant::where('product_id', $product->id)->delete();
                foreach ($pData['variants'] as $idx => $v) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $v['name'],
                        'price_difference' => $v['price_difference'],
                        'is_default' => $v['is_default'] ?? ($idx === 0),
                        'is_active' => true,
                        'sort_order' => $v['sort_order'] ?? ($idx + 1),
                    ]);
                }
            }
        }

        // 4. Müşteri & Google Yorum Senkronu
        $reviews = [
            [
                'customer_name' => 'Mustafa K.',
                'rating' => 5,
                'comment' => "Yunus Usta ellerine sağlık, nişan çiçeğimizi hazırladı. Aksaray'da böyle temiz ve dürüst esnaflık zor bulunur. Çiçekler capcanlıydı ve gondol süslemesi kusursuzdu.",
                'source' => 'google',
                'district' => 'Aksaray Merkez',
                'is_verified' => true,
                'sort_order' => 1,
                'reviewed_at' => now()->subDays(2),
            ],
            [
                'customer_name' => 'Serkan B.',
                'rating' => 5,
                'comment' => "Eşimin doğum günü için çiçek sipariş verdim. Çiçekler yola çıkmadan önce atölyeden WhatsApp ile fotoğrafını gönderip onayımı aldılar, bayıldım. Zamanında kapıdaydı.",
                'source' => 'google',
                'district' => 'Paşacık',
                'is_verified' => true,
                'sort_order' => 2,
                'reviewed_at' => now()->subDays(4),
            ],
            [
                'customer_name' => 'Elif Y.',
                'rating' => 5,
                'comment' => "ASÜ Kampüsü'ndeki hocama tebrik için çift dallı orkide yolladım. Saksısı ve paketlemesi çok asil olmuş. Kart notu da özenle basılmıştı. Teşekkürler Deste Çiçekçilik.",
                'source' => 'google',
                'district' => 'ASÜ Kampüs',
                'is_verified' => true,
                'sort_order' => 3,
                'reviewed_at' => now()->subDays(7),
            ],
        ];

        foreach ($reviews as $rev) {
            Review::query()->updateOrCreate(
                ['customer_name' => $rev['customer_name'], 'comment' => $rev['comment']],
                $rev + ['is_active' => true]
            );
        }

        // 5. Blog & Çiçek Bakım Rehberi Yazıları
        $posts = [
            [
                'title' => 'Güllerin Ömrünü Uzatmanın 5 Püf Noktası: Yunus Usta Tavsiyeleri',
                'slug' => 'gullerin-omrunu-uzatmanin-5-puf-noktasi',
                'category' => 'Bakım Rehberi',
                'summary' => 'Vazodaki güllerinizin günlerce canlı ve diri kalması için sap kesimi, su değişimi ve besin tüyoları.',
                'content' => "## Güllerin Vazo Ömrünü Uzatmak Elinizde
Gül, zarafeti ve kokusuyla en çok tercih edilen çiçektir. Ancak doğru bakım yapılmadığında birkaç gün içinde boyun bükebilir. Deste Çiçekçilik atölyemizde uyguladığımız 5 altın kural:

### 1. Sapları Su Altında 45 Derece Açıyla Kesin
Gülleri vazoya koymadan önce sap uçlarını keskin bir bıçakla 45 derecelik açıyla 2 cm kadar kesiniz. Makas sap damarlarını ezebilir; keskin bıçak su kanallarını açık tutar.

### 2. Alt Yaprakları Temizleyin
Vazo seviyesinin altında kalan tüm yaprakları koparınız. Su içindeki yapraklar hızla bakteri üretir ve suyun bulanmasına yol açarak çiçeklerin çürümesini hızlandırır.

### 3. Vazo Suyunu 2 Günde Bir Yenileyin
Güller serin ve temiz suyu sever. Suyu iki günde bir değiştirirken vazonun içini de durulayıp sap diplerinden yarım santim daha taze kesim yapınız.

### 4. Meyve Tabaklarından Uzak Tutun
Elma, muz gibi olgunlaşan meyveler çevreye 'etilen gazı' yayar. Bu gaz çiçeklerin hızla yaşlanmasına ve yaprak dökmesine yol açar. Güllerinizi meyvelerden uzakta sergileyiniz.

### 5. Deste Çiçekçilik Taze Çiçek Besini
Buketimizle birlikte gönderilen çiçek besinini ilk vazo suyuna karıştırarak çiçeklerinizin beslenmesini sağlayabilirsiniz.",
                'image_url' => 'storage/products/15-adetli-gul-buketi-ayicikli_1_card.webp',
                'read_time' => '4 dk',
                'meta_title' => 'Güllerin Ömrünü Uzatmanın 5 Püf Noktası | Deste Çiçekçilik Aksaray',
                'meta_description' => 'Gül buketinizin vazo ömrünü uzatmanın yolları. Çiçekçi ustasından sap kesimi, su değişimi ve bakım tavsiyeleri.',
                'is_published' => true,
                'view_count' => 342,
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => "Aksaray'da Sevdiklerinize Aynı Gün Çiçek Gönderme Rehberi",
                'slug' => 'aksaray-ayni-gun-cicek-gonderme-rehberi',
                'category' => 'Aksaray Rehberi',
                'summary' => "Aksaray içi hastane, üniversite, organize sanayi ve ilçelere aynı gün güvenilir çiçek siparişi verirken bilmeniz gerekenler.",
                'content' => "## Aksaray'da Güvenilir Yerel Çiçekçi Deneyimi
İnternet üzerinden verilen çiçek siparişlerinde en büyük endişe, sitede görülen görsel ile alıcıya giden çiçeğin uyuşmamasıdır. Deste Çiçekçilik olarak bu endişeyi **Fotoğraf Onaylı Teslimat** sistemi ile tamamen ortadan kaldırıyoruz.

### Hangi Bölgelere Aynı Gün Teslimat Var?
- **Merkez Mahalleler (45-60 Dk):** Taşpazar, Paşacık, Hacılar Harmanı, Meydan, Ereğlikapı, Pamucak.
- **ASÜ Kampüs & Yurtlar:** Öğrenci ve personeller için oda ve bina teslimatı.
- **Aksaray Eğitim ve Araştırma Hastanesi:** Hasta ziyareti ve yeni doğan tebrik buketleri özel izinli kuryemizle oda kapısına kadar teslim edilir.
- **İlçeler:** Sultanhanı, Ortaköy, Eskil, Gülağaç ve Güzelyurt ilçelerine günlük seferlerimiz mevcuttur.",
                'image_url' => 'storage/products/karisik-buket-1_1_card.webp',
                'read_time' => '5 dk',
                'meta_title' => 'Aksaray Aynı Gün Çiçek Siparişi Nasıl Verilir? | Deste Çiçekçilik',
                'meta_description' => 'Aksaray merkez ve ilçelerine aynı gün taze çiçek gönderimi. Fotoğraf onayı ve hızlı kurye avantajları.',
                'is_published' => true,
                'view_count' => 521,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Evde Orkide Bakımı: Sulama, Işık ve Çiçek Açtırma İpuçları',
                'slug' => 'evde-orkide-bakimi-sulama-isik-ipuclari',
                'category' => 'Bakım Rehberi',
                'summary' => 'Phalaenopsis orkidelerin kök sağlığı, doğru sulama sıklığı ve dökülen çiçeklerin tekrar açması için usta tüyoları.',
                'content' => "## Orkide Nazlı mıdır?
Sanılanın aksine Phalaenopsis orkide türü en dayanıklı salon bitkilerindendir. Yapılan en büyük hata ise çiçeği aşırı sulamak ve doğrudan yakıcı güneşe maruz bırakmaktır.

### Doğru Sulama Tekniği: Daldırma veya 1 Çay Bardağı
Orkide toprağı (ağaç kabuğu) suyu tutmaz, süzer. Haftada bir kez şeffaf saksıyı oda sıcaklığındaki su dolu bir kaba 10 dakika daldırıp süzdürünüz veya kök diplerine bir çay bardağı su veriniz. Kökler yeşilse suya doygun, gri-gümüş tonundaysa sulanma vaktidir.

### Işık İhtiyacı
Orkide aydınlık ortamı çok sever ancak cam arkasından gelen dik öğle güneşi yaprakları yakabilir. Tül arkasından süzülen aydınlık en ideal konumdur.",
                'image_url' => 'storage/products/cift-dalli-asil-phalaenopsis-orkide_1_card.webp',
                'read_time' => '6 dk',
                'meta_title' => 'Evde Kolay Orkide Bakımı ve Çiçek Açtırma | Deste Çiçekçilik',
                'meta_description' => 'Orkide nasıl sulanır, kökleri neden çürür? Deste Çiçekçilik ustasından orkide bakım rehberi.',
                'is_published' => true,
                'view_count' => 610,
                'published_at' => now()->subDays(7),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }

        // 6. Google Analytics, Meta Pixel ve İletişim Ayarları
        $settings = [
            ['key' => 'google_analytics_id', 'value' => 'G-DESTECICEK2026', 'group' => 'seo', 'type' => 'text'],
            ['key' => 'meta_pixel_id', 'value' => '123456789012345', 'group' => 'seo', 'type' => 'text'],
            ['key' => 'google_ads_id', 'value' => 'AW-987654321', 'group' => 'seo', 'type' => 'text'],
            ['key' => 'meta_title', 'value' => 'Deste Çiçekçilik — Aksaray Aynı Gün Taze Çiçek Siparişi', 'group' => 'seo', 'type' => 'text'],
            ['key' => 'meta_description', 'value' => "Aksaray'da Yunus Kargın güvencesiyle aynı gün taze çiçek buketi, vazo, orkide, açılış çelengi ve kız isteme çiçekleri. WhatsApp fotoğraf onaylı hızlı teslimat.", 'group' => 'seo', 'type' => 'textarea'],
            ['key' => 'address', 'value' => 'Taşpazar Mah. Atatürk Bulvarı No:42/A, Merkez / Aksaray', 'group' => 'contact', 'type' => 'textarea'],
            ['key' => 'phone', 'value' => '+90 541 215 84 12', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'whatsapp_number', 'value' => '905412158412', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'email', 'value' => 'bilgi@destecicekcilik.com', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'working_hours', 'value' => 'Haftanın Her Günü 08:30 - 22:30', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'shop_lat', 'value' => '38.3687', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'shop_lng', 'value' => '34.0370', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'bank_name', 'value' => 'Ziraat Bankası — Aksaray Şubesi', 'group' => 'payment', 'type' => 'text'],
            ['key' => 'bank_account_holder', 'value' => 'Yunus Kargın (Deste Çiçekçilik)', 'group' => 'payment', 'type' => 'text'],
            ['key' => 'bank_iban', 'value' => 'TR12 0001 0002 0003 0004 0005 06', 'group' => 'payment', 'type' => 'text'],
            ['key' => 'tax_office', 'value' => 'Aksaray Vergi Dairesi', 'group' => 'legal', 'type' => 'text'],
            ['key' => 'tax_number', 'value' => '1234567890', 'group' => 'legal', 'type' => 'text'],
            ['key' => 'mersis_number', 'value' => '0123456789000001', 'group' => 'legal', 'type' => 'text'],
            ['key' => 'trade_registry_number', 'value' => 'Aksaray TSO - 12345', 'group' => 'legal', 'type' => 'text'],
            ['key' => 'announcement_text', 'value' => 'Aksaray İçi Aynı Gün Teslimat • Yola çıkmadan önce çiçeğinizin WhatsApp fotoğraf onayı', 'group' => 'general', 'type' => 'text'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/destecicekcilik', 'group' => 'social', 'type' => 'text'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/destecicekcilik', 'group' => 'social', 'type' => 'text'],
            ['key' => 'google_maps_url', 'value' => 'https://maps.google.com/?q=Deste+Cicekcilik+Aksaray', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'custom_bouquet_min_stems', 'value' => '5', 'group' => 'bouquet', 'type' => 'number'],
        ];

        foreach ($settings as $s) {
            Setting::setValue($s['key'], $s['value'], $s['group'], $s['type']);
        }

        // 7. Kendi Buketini Tasarla Bileşenleri
        $bouquetItems = [
            ['type' => 'flower', 'key' => 'kirmizi_gul', 'name' => 'Ekvador Kırmızı Gül', 'price' => 45.00, 'description' => 'İthal iri goncalı kadife kırmızı güller', 'color_code' => '#9e1f1f', 'sort_order' => 1],
            ['type' => 'flower', 'key' => 'beyaz_gul', 'name' => 'Saf Beyaz Gül', 'price' => 45.00, 'description' => 'Zarafetin ve masumiyetin sembolü beyaz güller', 'color_code' => '#ffffff', 'sort_order' => 2],
            ['type' => 'flower', 'key' => 'pembe_gul', 'name' => 'Pudra Pembe Gül', 'price' => 45.00, 'description' => 'Romantik ve zarif pudra tonlarında güller', 'color_code' => '#f472b6', 'sort_order' => 3],
            ['type' => 'flower', 'key' => 'kir_cicekleri', 'name' => 'Kır Çiçekleri & Papatya Karışımı', 'price' => 30.00, 'description' => 'Taptaze mevsim kır çiçekleri ve papatyalar', 'color_code' => '#facc15', 'sort_order' => 4],
            ['type' => 'flower', 'key' => 'lisyantus_lilyum', 'name' => 'Lisyantus & Kokulu Lilyum', 'price' => 70.00, 'description' => 'Göz alıcı kokulu lilyum ve lisyantus dalları', 'color_code' => '#c084fc', 'sort_order' => 5],

            ['type' => 'greenery', 'key' => 'okaliptus', 'name' => 'Doğal Okaliptüs Yaprakları', 'price' => 80.00, 'description' => 'Ferahlatıcı kokulu ithal okaliptüs yaprakları', 'color_code' => '#4d7c0f', 'sort_order' => 1],
            ['type' => 'greenery', 'key' => 'cipso', 'name' => 'Beyaz Cipso (Bebek Nefesi)', 'price' => 90.00, 'description' => 'Buketlere bulutsu zarafet katan beyaz cipsofilyalar', 'color_code' => '#e2e8f0', 'sort_order' => 2],
            ['type' => 'greenery', 'key' => 'cam_basak', 'name' => 'Kurutulmuş Başak & Çam Yeşilliği', 'price' => 60.00, 'description' => 'Rustik ve doğal Anadolu kır esintisi', 'color_code' => '#a16207', 'sort_order' => 3],
            ['type' => 'greenery', 'key' => 'none', 'name' => 'Yalnızca Çiçek (Yeşilliksiz Minimal)', 'price' => 0.00, 'description' => 'Sade ve net çiçek dizimi', 'color_code' => null, 'sort_order' => 4],

            ['type' => 'wrapping', 'key' => 'mat_siyah', 'name' => 'Mat Lüks Siyah Kağıt', 'price' => 0.00, 'description' => 'İthal su geçirmez mat siyah tasarım ambalaj', 'color_code' => '#18181b', 'sort_order' => 1],
            ['type' => 'wrapping', 'key' => 'kraft_dogal', 'name' => 'Kraft Doğal Saman Kağıdı', 'price' => 0.00, 'description' => 'Rustik ve çevre dostu saman kraft kağıdı', 'color_code' => '#d4b994', 'sort_order' => 2],
            ['type' => 'wrapping', 'key' => 'pudra_pembe', 'name' => 'Pastel Pudra Pembe', 'price' => 0.00, 'description' => 'Yumuşak romantik pudra tonlu ambalaj', 'color_code' => '#fbcfe8', 'sort_order' => 3],
            ['type' => 'wrapping', 'key' => 'bordo_kadife', 'name' => 'Bordo Kadife Doku Ambalaj', 'price' => 50.00, 'description' => 'Özel günlere layık ağır kadife doku', 'color_code' => '#7f1d1d', 'sort_order' => 4],
            ['type' => 'wrapping', 'key' => 'kar_beyaz', 'name' => 'Saf Kar Beyazı Kağıt', 'price' => 0.00, 'description' => 'Sade ve aydınlık çift kat beyaz ambalaj', 'color_code' => '#ffffff', 'sort_order' => 5],

            ['type' => 'ribbon', 'key' => 'bordo_saten', 'name' => 'Bordo Saten Kurdele', 'price' => 0.00, 'description' => 'Klasik parlak bordo saten', 'color_code' => '#7f1d1d', 'sort_order' => 1],
            ['type' => 'ribbon', 'key' => 'beyaz_saten', 'name' => 'Saf Beyaz Saten Kurdele', 'price' => 0.00, 'description' => 'Zarif saf beyaz saten kurdele', 'color_code' => '#ffffff', 'sort_order' => 2],
            ['type' => 'ribbon', 'key' => 'altin_varak', 'name' => 'Altın Yaldızlı Varak Kurdele', 'price' => 25.00, 'description' => 'Lüks ışıltılı altın yaldız kurdele', 'color_code' => '#eab308', 'sort_order' => 3],
            ['type' => 'ribbon', 'key' => 'zumrut_yesil', 'name' => 'Zümrüt Yeşili Saten', 'price' => 0.00, 'description' => 'Doğal botanik yeşil saten doku', 'color_code' => '#005008', 'sort_order' => 4],
            ['type' => 'ribbon', 'key' => 'pudra_ipek', 'name' => 'Pudra Pembe İpek Doku', 'price' => 0.00, 'description' => 'Zarif pastel pembe şifon kurdele', 'color_code' => '#fbcfe8', 'sort_order' => 5],
        ];

        foreach ($bouquetItems as $bi) {
            $bi['image_path'] = "bouquet/{$bi['type']}_{$bi['key']}.webp";
            \App\Models\CustomBouquetItem::query()->updateOrCreate(
                ['key' => $bi['key']],
                $bi
            );
        }
    }
}