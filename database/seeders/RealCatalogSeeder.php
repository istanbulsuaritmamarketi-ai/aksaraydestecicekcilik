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
                'slug' => 'sultanhanı',
                'fee' => 150.00,
                'min_order_amount' => 600.00,
                'estimated_delivery_time' => 'Aynı Gün Planlı',
                'seo_title' => 'Sultanhanı Çiçek Siparişi — Hızlı Butik Çiçekçi | Deste Çiçekçilik',
                'seo_description' => 'Sultanhanı ilçesine aynı gün taze çiçek teslimatı. Söz, nişan ve özel gün çiçekleri Deste Çiçekçilik kalitesiyle.',
                'seo_content' => 'Tarihi İpek Yolu üzerindeki Sultanhanı ilçemize özel kuryemiz ile aynı gün teslimat gerçekleştiriyoruz. Düğün, kız isteme ve kutlama çiçekleriniz hasarsız ve taptaze teslim edilir.',
                'landmarks' => 'Sultanhanı Kervansarayı Çevresi, Çarşı ve Merkez Mahalleler',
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

        // 3. Gerçek Ürünler & WebP Görsel İlişkileri
        $products = [
            // Gül Buketleri
            [
                'category_slug' => 'gul-buketleri',
                'name' => '101 Kırmızı Gül Buketi (Özel Tasarım)',
                'slug' => '101-kirmizi-gul-buketi-ozel-tasarim',
                'image_slug' => 'p01_101_kirmizi_gul',
                'summary' => '101 adet ithal birinci sınıf kadife kırmızı gül, okaliptüs dalları ve ithal siyah lüks ambalaj.',
                'description' => "Aşkın ve tutkunun en görkemli ifadesi. Deste Çiçekçilik ustalarının özenle seçtiği 101 taze kırmızı gül, özel siyah su geçirmez tasarım ambalaj ve saten kurdele ile taçlandırılmıştır. Aksaray içi aynı gün teslim edilir.",
                'care_tips' => "Çiçekleri ambalajından çıkardıktan sonra sap uçlarını 45 derecelik açıyla 2 cm kesiniz. Vazoya koyacağınız suya çiçek besinini ekleyiniz ve suyu 2 günde bir yenileyiniz.",
                'base_price' => 2850.00,
                'campaign_price' => 2450.00,
                'badge' => 'Çok Satan',
                'is_featured' => true,
                'sort_order' => 1,
                'variants' => [
                    ['name' => 'Standart (101 Gül)', 'price_difference' => 0.00],
                    ['name' => 'Deluxe (101 Gül + Ekstra Okaliptüs & Cipso)', 'price_difference' => 350.00],
                ],
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '51 Kırmızı Gül Buketi',
                'slug' => '51-kirmizi-gul-buketi',
                'image_slug' => 'p02_51_kirmizi_gul',
                'summary' => '51 adet taze ithal kırmızı gül, cipsofilya ve özel botanik ambalaj.',
                'description' => "Zarif ve etkileyici bir hediye. 51 taze kırmızı gül ile sevdiklerinize unutulmaz bir sürpriz yapın. Atölyemizde siparişinize özel taze olarak sarılır.",
                'care_tips' => "Vazo suyunu serin tutunuz. Doğrudan güneş ışığı ve kalorifer peteğinden uzak bir alanda sergileyiniz.",
                'base_price' => 1650.00,
                'campaign_price' => 1450.00,
                'badge' => 'Aynı Gün',
                'is_featured' => true,
                'sort_order' => 2,
                'variants' => [
                    ['name' => 'Standart (51 Gül)', 'price_difference' => 0.00],
                    ['name' => 'Büyük Boy (61 Gül)', 'price_difference' => 250.00],
                ],
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '25 Asil Beyaz Ekvador Gülü',
                'slug' => '25-asil-beyaz-ekvador-gulu',
                'image_slug' => 'p03_25_beyaz_gul',
                'summary' => '25 adet iri başlı ithal beyaz ekvador gülü, mat yeşil tasarım ambalaj.',
                'description' => "Masumiyetin ve saf sevginin simgesi beyaz güller. İri başları ve uzun ömürleriyle bilinen ekvador gülleri, Deste Çiçekçilik dokunuşuyla hazırlanır.",
                'care_tips' => "Saplarını düzenli aralıklarla verev keserek su çekişini artırabilirsiniz.",
                'base_price' => 1250.00,
                'campaign_price' => null,
                'badge' => 'Usta Seçimi',
                'is_featured' => true,
                'sort_order' => 3,
                'variants' => [],
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => 'Pastel Pembe & Somon Düşler Buketi',
                'slug' => 'pastel-pembe-somon-dusler-buketi',
                'image_slug' => 'p04_pastel_pembe_buket',
                'summary' => 'Pembe güller, somon çardak gülleri, hüsnüyusuf ve okaliptüs ahengi.',
                'description' => "Romantik pastel tonların birleştiği nefis bir buket. Sevgiliye, anneye veya en yakın arkadaşa doğum günü için mükemmel bir tercih.",
                'care_tips' => "Çiçeklerin yapraklarının suya girmemesine özen gösteriniz.",
                'base_price' => 950.00,
                'campaign_price' => 850.00,
                'badge' => 'Yeni',
                'is_featured' => false,
                'sort_order' => 4,
                'variants' => [],
            ],

            // Vazoda Çiçekler
            [
                'category_slug' => 'vazoda-cicekler',
                'name' => 'Silindir Cam Vazoda Beyaz Lilyum & Kırmızı Gül',
                'slug' => 'silindir-cam-vazoda-beyaz-lilyum-kirmizi-gul',
                'image_slug' => 'p05_vazoda_lilyum_gul',
                'summary' => 'Kalın tabanlı silindir cam vazo içerisinde taze kokulu lilyumlar ve kırmızı güller.',
                'description' => "Evi ve ofisi büyüleyici bir kokuyla dolduran taze lilyumlar ve kırmızı güller. Vazosunda hazır teslim edildiği için alıcıya ekstra zahmet çıkarmaz.",
                'care_tips' => "Lilyumların polenleri açtıkça cımbızla alırsanız taç yaprakların kirlenmesini önlersiniz.",
                'base_price' => 1450.00,
                'campaign_price' => 1290.00,
                'badge' => 'Çok Satan',
                'is_featured' => true,
                'sort_order' => 5,
                'variants' => [],
            ],
            [
                'category_slug' => 'vazoda-cicekler',
                'name' => 'Seramik Vazoda Doğal Kır Buketi Aranjmanı',
                'slug' => 'seramik-vazoda-dogal-kir-buketi-aranjmani',
                'image_slug' => 'p06_seramik_vazo_kir',
                'summary' => 'El yapımı mat seramik vazo içerisinde papatyalar, hüsnüyusuf ve lavantalar.',
                'description' => "Doğanın tazeliğini salonunuza getiren rustik seramik aranjman. Renkli ve neşeli çiçeklerle hazırlandı.",
                'care_tips' => "Vazo suyunu haftada iki kez tazeleyiniz.",
                'base_price' => 890.00,
                'campaign_price' => null,
                'badge' => 'Doğal',
                'is_featured' => false,
                'sort_order' => 6,
                'variants' => [],
            ],
            [
                'category_slug' => 'vazoda-cicekler',
                'name' => 'Kristal Vazoda Bahar Laleleri (20 Dal)',
                'slug' => 'kristal-vazoda-bahar-laleleri',
                'image_slug' => 'p07_kristal_vazoda_lale',
                'summary' => 'Özel kristal kesim vazoda 20 dal rengarenk taze lale.',
                'description' => "Baharın müjdecisi rengarenk laleler. Zarif ve modern yaşam alanları için ferahlatıcı bir dokunuş.",
                'care_tips' => "Laleler soğuk suyu sever. Suyuna bir adet buz küpü atabilirsiniz.",
                'base_price' => 1150.00,
                'campaign_price' => 990.00,
                'badge' => 'Mevsimsel',
                'is_featured' => false,
                'sort_order' => 7,
                'variants' => [],
            ],

            // Kutuda Çiçekler
            [
                'category_slug' => 'kutuda-cicekler',
                'name' => 'Lüks Kadife Kutuda 33 Kırmızı Gül',
                'slug' => 'luks-kadife-kutuda-33-kirmizi-gul',
                'image_slug' => 'p08_kadife_kutu_gul',
                'summary' => 'Siyah veya bordo kadife silindir kutu içerisinde ıslak süngerle beslenen 33 taze gül.',
                'description' => "Prestijli ve şık bir hediye arayanlar için tasarlandı. Kadife kutu içindeki özel oasis süngeri sayesinde çiçekler günlerce tazeliğini korur.",
                'care_tips' => "Kutunun ortasından 2 günde bir yarım çay bardağı su dökerek süngeri nemli tutunuz.",
                'base_price' => 1750.00,
                'campaign_price' => 1550.00,
                'badge' => 'Lüks Seri',
                'is_featured' => true,
                'sort_order' => 8,
                'variants' => [
                    ['name' => 'Siyah Kadife Kutu', 'price_difference' => 0.00],
                    ['name' => 'Bordo Kadife Kutu', 'price_difference' => 0.00],
                ],
            ],
            [
                'category_slug' => 'kutuda-cicekler',
                'name' => 'Özel Çekmeceli Hediye Kutusu & Güller',
                'slug' => 'ozel-cekmeceli-hediye-kutusu-guller',
                'image_slug' => 'p09_cekmeceli_kutu',
                'summary' => 'Üst katta taze kırmızı güller, alt çekmecede sürpriz hediye bölmesi.',
                'description' => "Evlilik teklifi, doğum günü veya yıldönümü için tasarlanmış çekmeceli özel kutu. Alt çekmeceye kendi hediyenizi veya yüzüğünüzü yerleştirebilirsiniz.",
                'care_tips' => "Üst kısımdaki güller özel süngerde beslenmektedir, serin ortamda muhafaza ediniz.",
                'base_price' => 1950.00,
                'campaign_price' => null,
                'badge' => 'Özel Tasarım',
                'is_featured' => true,
                'sort_order' => 9,
                'variants' => [],
            ],
            [
                'category_slug' => 'kutuda-cicekler',
                'name' => 'Siyah Silindir Kutuda Beyaz Papatya & Gül',
                'slug' => 'siyah-silindir-kutuda-beyaz-papatya-gul',
                'image_slug' => 'p10_silindir_kutu_beyaz',
                'summary' => 'Şık silindir kutu içerisinde taze kır papatyaları ve beyaz güller.',
                'description' => "Sade ve samimi bir teşekkür veya geçmiş olsun hediyesi. Beyaz çiçeklerin ferahlığı siyah kutunun asaletiyle buluştu.",
                'care_tips' => "Süngere düzenli aralıklarla azar azar su takviyesi yapınız.",
                'base_price' => 980.00,
                'campaign_price' => 890.00,
                'badge' => 'Hızlı Teslimat',
                'is_featured' => false,
                'sort_order' => 10,
                'variants' => [],
            ],

            // Orkide & Saksı
            [
                'category_slug' => 'orkide-ve-saksi',
                'name' => 'Çift Dallı Asil Beyaz Phalaenopsis Orkide',
                'slug' => 'cift-dalli-asil-beyaz-phalaenopsis-orkide',
                'image_slug' => 'p11_beyaz_orkide_cift',
                'summary' => 'Bol tomurcuklu çift dal birinci sınıf beyaz orkide, dekoratif seramik saksı ve yosun kaplama.',
                'description' => "Asaletin ve zarafetin en klasik temsilcisi. Deste Çiçekçilik garantisiyle bol tomurcuklu, aylarca çiçekli kalan sağlıklı ithal Phalaenopsis orkide.",
                'care_tips' => "Haftada 1 kez oda sıcaklığındaki 1 çay bardağı su ile sulayınız. Şeffaf iç saksının ışık alması kök sağlığı için önemlidir.",
                'base_price' => 1100.00,
                'campaign_price' => 950.00,
                'badge' => 'Çok Satan',
                'is_featured' => true,
                'sort_order' => 11,
                'variants' => [
                    ['name' => 'Çift Dallı (Standart)', 'price_difference' => 0.00],
                    ['name' => 'Üç Dallı (Deluxe)', 'price_difference' => 350.00],
                ],
            ],
            [
                'category_slug' => 'orkide-ve-saksi',
                'name' => 'Nadir Mor & Fuşya Kraliyet Orkidesi',
                'slug' => 'nadir-mor-fusya-kraliyet-orkidesi',
                'image_slug' => 'p12_mor_kraliyet_orkide',
                'summary' => 'Nadir bulunan canlı mor damarlı fuşya orkide, ithal seramik saksısında.',
                'description' => "Klasik beyazın dışına çıkmak isteyenler için büyüleyici mor tonları. Sağlıklı kök yapısı ve bol tomurcuğuyla aylarca evinizi süsler.",
                'care_tips' => "Direkt yakıcı güneşten koruyarak aydınlık bir pencere kenarında tutunuz.",
                'base_price' => 1250.00,
                'campaign_price' => null,
                'badge' => 'Nadir Tür',
                'is_featured' => false,
                'sort_order' => 12,
                'variants' => [],
            ],
            [
                'category_slug' => 'orkide-ve-saksi',
                'name' => 'Spathiphyllum Barış Çiçeği (Geniş Salon Boyu)',
                'slug' => 'spathiphyllum-baris-cicegi-salon-boyu',
                'image_slug' => 'p13_baris_cicegi_saksi',
                'summary' => 'Hava temizleyici özellikli, parlak yeşil yapraklı ve beyaz yelken çiçekli barış zambağı.',
                'description' => "Ev ve ofis havasını temizleyen dayanıklı salon bitkisi. Yeni iş, terfi ve ev hediyesi için en çok tercih edilen yeşil bitkidir.",
                'care_tips' => "Toprağı kurudukça sulayınız. Yapraklarına arada bir su püskürtülmesi nem ihtiyacını karşılar.",
                'base_price' => 780.00,
                'campaign_price' => 690.00,
                'badge' => 'Uzun Ömürlü',
                'is_featured' => false,
                'sort_order' => 13,
                'variants' => [],
            ],
            [
                'category_slug' => 'orkide-ve-saksi',
                'name' => 'Kırmızı Antoryum Flamingo Çiçeği',
                'slug' => 'kirmizi-antoryum-flamingo-cicegi',
                'image_slug' => 'p14_antoryum_flamingo',
                'summary' => 'Parlak kalp şeklinde kırmızı çiçekleri olan tropikal antoryum bitkisi.',
                'description' => "Canlı kırmızı brakte yaprakları ve tropik duruşuyla salonların vazgeçilmezi. Şık seramik saksısında teslim edilir.",
                'care_tips' => "Ilıman ortamları sever, soğuk hava akımından (cereyandan) uzak tutunuz.",
                'base_price' => 950.00,
                'campaign_price' => null,
                'badge' => 'Canlı',
                'is_featured' => false,
                'sort_order' => 14,
                'variants' => [],
            ],

            // Açılış & Düğün Çelengi
            [
                'category_slug' => 'acilis-ve-dugun-celengi',
                'name' => 'Klasik Ferforje Açılış & Kutlama Çelengi',
                'slug' => 'klasik-ferforje-acilis-kutlama-celengi',
                'image_slug' => 'p15_ferforje_acilis_celengi',
                'summary' => 'Kırmızı ve beyaz taze gerbera, glayör ve karanfillerle hazırlanan kurumsal ayaklı çelenk.',
                'description' => "Yeni iş yeri açılışları, bayi lansmanları ve protokol törenleri için görkemli ferforje çelenk. Gönderici firma veya şahıs ismi şeride büyük puntolarla yazılır.",
                'care_tips' => "Tören saatinden 1 saat önce mekan görevlilerine teslim edilerek yerleştirilir.",
                'base_price' => 2200.00,
                'campaign_price' => 1950.00,
                'badge' => 'Kurumsal',
                'is_featured' => true,
                'sort_order' => 15,
                'variants' => [
                    ['name' => 'Tek Göbekli Standart', 'price_difference' => 0.00],
                    ['name' => 'Çift Katlı Lüks Boy', 'price_difference' => 650.00],
                ],
            ],
            [
                'category_slug' => 'acilis-ve-dugun-celengi',
                'name' => 'Çift Katlı Lüks Düğün & Merasim Çelengi',
                'slug' => 'cift-katli-luks-dugun-merasim-celengi',
                'image_slug' => 'p16_cift_katli_dugun_celenk',
                'summary' => 'Düğün salonları ve nikah merasimleri için taze beyaz lilyum ve güllerle donatılmış çift katlı çelenk.',
                'description' => "Aksaray düğün ve nikah salonlarına özel kuryemizle tam vaktinde teslimat. Özel yazılı isim şeridi fiyata dahildir.",
                'care_tips' => "Düğün salonu girişinde protokol sırasına uygun şekilde konumlandırılır.",
                'base_price' => 2950.00,
                'campaign_price' => 2650.00,
                'badge' => 'Merasim',
                'is_featured' => false,
                'sort_order' => 16,
                'variants' => [],
            ],

            // Tasarım Aranjmanlar
            [
                'category_slug' => 'tasarim-aranjmanlar',
                'name' => 'Rustik Ahşap Kütük Tasarım Kır Çiçeği Aranjmanı',
                'slug' => 'rustik-ahsap-kutuk-tasarim-kir-cicegi-aranjmani',
                'image_slug' => 'p17_rustik_kutuk_aranjman',
                'summary' => 'Doğal kütük saksı içerisinde sukulentler, taze güller, kuru başaklar ve hiperikum.',
                'description' => "Deste Çiçekçilik atölyesinde tek tek elle hazırlanan özgün tasarım. Ahşap kütük dokusuyla canlı çiçeklerin doğal ahengi.",
                'care_tips' => "Süngere haftada iki kez azar azar su veriniz.",
                'base_price' => 1100.00,
                'campaign_price' => 980.00,
                'badge' => 'El Yapımı',
                'is_featured' => true,
                'sort_order' => 17,
                'variants' => [],
            ],
            [
                'category_slug' => 'tasarim-aranjmanlar',
                'name' => 'Lüks Gondol Kız İsteme & Nişan Çiçeği',
                'slug' => 'luks-gondol-kiz-isteme-nisan-cicegi',
                'image_slug' => 'p18_gondol_isteme_cicegi',
                'summary' => 'Gümüş kaplama lüks gondol saksıda 51 ithal kırmızı gül, orkide kandilleri ve tül süsleme.',
                'description' => "Kız isteme ve söz merasimleri için en asil seçim. Gümüş yansımalı gondol kase içerisinde en taze kırmızı güller ve orkide dokunuşları. Aksaray genelinde en çok tercih edilen isteme çiçeğimizdir.",
                'care_tips' => "Merasim sonrasında çiçekler süngerden çıkarılarak vazoya alınabilir.",
                'base_price' => 3200.00,
                'campaign_price' => 2850.00,
                'badge' => 'İsteme & Söz',
                'is_featured' => true,
                'sort_order' => 18,
                'variants' => [
                    ['name' => 'Gümüş Gondol (51 Gül)', 'price_difference' => 0.00],
                    ['name' => 'Gold Gondol (51 Gül)', 'price_difference' => 100.00],
                    ['name' => 'Görkemli Boy (75 Gül)', 'price_difference' => 850.00],
                ],
            ],
        ];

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
                    'stock_quantity' => 50,
                ]
            );

            // Ürün Görseli İlişkilendirme
            $imgSlug = $pData['image_slug'];
            ProductImage::query()->updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'original_path' => "products/{$imgSlug}_orig.jpeg",
                    'thumb_path' => "products/{$imgSlug}_thumb.webp",
                    'card_path' => "products/{$imgSlug}_card.webp",
                    'detail_path' => "products/{$imgSlug}_detail.webp",
                    'sort_order' => 1,
                ]
            );

            // Varyantlar
            if (! empty($pData['variants'])) {
                foreach ($pData['variants'] as $idx => $v) {
                    ProductVariant::query()->updateOrCreate(
                        ['product_id' => $product->id, 'name' => $v['name']],
                        [
                            'price_difference' => $v['price_difference'],
                            'is_default' => $idx === 0,
                            'is_active' => true,
                            'sort_order' => $idx + 1,
                        ]
                    );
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
                'comment' => "Eşimin doğum günü için 101 kırmızı gül sipariş verdim. Çiçekler yola çıkmadan önce atölyeden WhatsApp ile fotoğrafını gönderip onayımı aldılar, bayıldım. Zamanında kapıdaydı.",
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
                'reviewed_at' => now()->subDays(6),
            ],
            [
                'customer_name' => 'Murat D.',
                'rating' => 5,
                'comment' => "Organize Sanayi'deki fabrikamızın açılışı için ferforje çelenk yaptırdık. Şeritteki yazı hatasızdı ve tam vaktinde ulaştı. Kurumsal hizmette bir numara.",
                'source' => 'google',
                'district' => 'Aksaray OSB',
                'is_verified' => true,
                'sort_order' => 4,
                'reviewed_at' => now()->subDays(9),
            ],
            [
                'customer_name' => 'Burak T.',
                'rating' => 5,
                'comment' => "QR dijital kart özelliğini denedim, içine özel ses kaydı ve fotoğraf yükledim. Nişanlım çiçeğin üzerindeki kodu okutunca çok duygulandı. Aksaray'da böyle vizyon harika!",
                'source' => 'google',
                'district' => 'Hacılar Harmanı',
                'is_verified' => true,
                'sort_order' => 5,
                'reviewed_at' => now()->subDays(11),
            ],
            [
                'customer_name' => 'Zeynep S.',
                'rating' => 5,
                'comment' => "Aksaray'ın en taze çiçekleri kesinlikle burada. Vazo çiçeği aldım 10 gün oldu hala capcanlı duruyor. Esnaf ilgisi ve nezaketi için teşekkürler.",
                'source' => 'google',
                'district' => 'Meydan',
                'is_verified' => true,
                'sort_order' => 6,
                'reviewed_at' => now()->subDays(14),
            ],
            [
                'customer_name' => 'Ahmet V.',
                'rating' => 5,
                'comment' => "Kapıda ödeme kolaylığı ve güler yüzlü kurye. Yunus beye ilgisi ve nezaketi için teşekkür ederiz, bundan sonra tek adresimiz.",
                'source' => 'google',
                'district' => 'Ereğlikapı',
                'is_verified' => true,
                'sort_order' => 7,
                'reviewed_at' => now()->subDays(18),
            ],
            [
                'customer_name' => 'Cengiz A.',
                'rating' => 5,
                'comment' => "Sultanhanı'na aynı gün teslimat yaptılar. İlçelere kadar taze çiçek götüren tek yer diyebilirim, helal olsun.",
                'source' => 'google',
                'district' => 'Sultanhanı',
                'is_verified' => true,
                'sort_order' => 8,
                'reviewed_at' => now()->subDays(22),
            ],
        ];

        foreach ($reviews as $rev) {
            Review::query()->updateOrCreate(
                ['customer_name' => $rev['customer_name'], 'district' => $rev['district']],
                $rev + ['is_active' => true]
            );
        }

        // 5. Blog & Çiçek Bakım Rehberi
        $posts = [
            [
                'title' => 'Güllerin Ömrünü Uzatmanın 5 Altın Kuralı (Çiçekçi Ustasından)',
                'slug' => 'gullerin-omrunu-uzatmanin-5-altin-kurali',
                'category' => 'Bakım Rehberi',
                'summary' => 'Evinize gelen taze kırmızı gül buketinin solmadan 10-15 gün boyunca capcanlı kalmasını sağlayacak pratik püf noktaları.',
                'content' => "## Güller Neden Çabuk Solar?
Güller, kesildikten sonra kılcal damarları yoluyla su çekmeye devam eder. Ancak yanlış vazo suyu ve doğrudan güneş ışığı damarların tıkanmasına ve çiçeğin boynunu bükmesine neden olur.

### 1. Sapları 45 Derecelik Açıyla Kesin
Gülleri vazoya koymadan önce sap uçlarını keskin bir bıçakla (asla makasla ezmeden) 45 derecelik açıyla 2-3 cm kesiniz. Verev kesim su emilim yüzeyini iki katına çıkarır.

### 2. Suya Değen Yaprakları Temizleyin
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
İnternet üzerinden verilen çiçek siparişlerinde en büyük endişe, sitede görülen görsel ile alıcıya giden çiçiğin uyuşmamasıdır. Deste Çiçekçilik olarak bu endişeyi **Fotoğraf Onaylı Teslimat** sistemi ile tamamen ortadan kaldırıyoruz.

### Hangi Bölgelere Aynı Gün Teslimat Var?
- **Merkez Mahalleler (45-60 Dk):** Taşpazar, Paşacık, Hacılar Harmanı, Meydan, Ereğlikapı, Pamucak.
- **ASÜ Kampüs & Yurtlar:** Öğrenci ve personeller için oda ve bina teslimatı.
- **Aksaray Eğitim ve Araştırma Hastanesi:** Hasta ziyareti ve yeni doğan tebrik buketleri özel izinli kuryemizle oda kapısına kadar teslim edilir.
- **İlçeler:** Sultanhanı, Ortaköy, Eskil, Gülağaç ve Güzelyurt ilçelerine günlük seferlerimiz mevcuttur.

### Sipariş Verirken Nelere Dikkat Edilmeli?
Alıcının telefon numarasını ve mahalle bilgisini doğru girmek, kuryemizin alıcıyı bulmasını ve sürprizinizin bozulmamasını sağlar.",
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
Orkide aydınlık ortamı çok sever ancak cam arkasından gelen dik öğle güneşi yaprakları yakabilir. Tül arkasından süzülen aydınlık en ideal konumdur.

### Çiçekler Döküldükten Sonra Ne Yapmalı?
Çiçekler döküldükten sonra sap sararmadıysa dipten itibaren 3. boğumun (gözün) 1 cm üzerinden verev kesiniz. Buradan birkaç ay sonra yeni çiçek sürgünü verecektir.",
                'image_url' => 'storage/products/cift-dalli-asil-phalaenopsis-orkide_1_card.webp',
                'read_time' => '6 dk',
                'meta_title' => 'Evde Kolay Orkide Bakımı ve Çiçek Açtırma | Deste Çiçekçilik',
                'meta_description' => 'Orkide nasıl sulanır, kökleri neden çürür? Deste Çiçekçilik ustasından orkide bakım rehberi.',
                'is_published' => true,
                'view_count' => 610,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Kız İsteme Çiçeği Seçerken Dikkat Edilmesi Gereken Gelenekler & İncelikler',
                'slug' => 'kiz-isteme-cicegi-secerken-dikkat-edilmesi-gerekenler',
                'category' => 'Çiçek Kültürü',
                'summary' => 'Söz ve nişan merasimlerinde çiçek seçimi: Gül sayısı ne anlama gelir, gondol mu kutu mu tercih edilmeli?',
                'content' => "## Hayatınızın En Özel Akşamı
Kız isteme merasimi ailelerin ilk buluştuğu ve ömür boyu hatırlanacak en zarif geleneklerimizden biridir. Çiçeğin görkemi hem geline verilen değeri hem de damat tarafının nezaketini simgeler.

### Gondol mu Buket mi?
Aksaray ve Anadolu kültüründe kız isteme çiçeği için en prestijli format **Gümüş veya Gold Gondol Aranjmanıdır**. Gondol çiçek masanın ortasında günlerce durur ve hatıra olarak saklanır. Genç çiftler ise son yıllarda büyük boy lüks silindir kutuları da tercih etmektedir.

### Gül Sayısı Kaç Olmalı?
- **41 Kere Maşallah:** 41 adet kırmızı gül en klasik ve anlamlı adettir.
- **51 Gül:** 'Hayatımdaki en büyük değersin' anlamı taşır ve dolgun görünür.
- **101 Gül:** Görkemli ve unutulmaz bir jest için tercih edilir.

### Çikolata ile Uyum
Çiçeğin tül ve kurdele rengi ile çikolata tepsisinin süslemesi birbirine uyumlu olmalıdır. Deste Çiçekçilik atölyesinde isteme çiçeğinizi teslim alırken çikolatanızı da getirirseniz aynı tonlarda uyumlu kurdele süslemesini hediye olarak yapıyoruz.",
                'image_url' => 'storage/products/pembe-karisik-buket_1_card.webp',
                'read_time' => '5 dk',
                'meta_title' => 'Kız İsteme Çiçeği Nasıl Seçilir? Gül Sayıları ve Gelenekler | Deste Çiçekçilik',
                'meta_description' => 'Söz ve nişan için çiçek rehberi. Gondol çiçek modelleri ve gül adeti anlamları.',
                'is_published' => true,
                'view_count' => 780,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Saksı Çiçeklerinde Toprak Değişimi Ne Zaman ve Nasıl Yapılır?',
                'slug' => 'saksi-ciceklerinde-toprak-degisimi-nasil-yapilir',
                'category' => 'Bakım Rehberi',
                'summary' => 'Salon bitkilerinizin canlanması için doğru toprak karışımı, saksı boyutu seçimi ve mevsim geçişi adımları.',
                'content' => "## Bitkilerinizin Nefes Almasını Sağlayın
Saksı bitkilerinin toprağı zamanla besin değerini kaybeder ve kireçli sulamalar nedeniyle tuzlanır. Bitkinizin yaprakları sararıyor veya gelişimi durduysa toprak yenileme vakti gelmiş olabilir.

### En Uygun Zaman: İlkbahar (Mart - Mayıs)
Bitkilerin kış uykusundan uyanıp yeni sürgünler verdiği ilkbahar ayları toprak ve saksı değişimi için en risksiz zamandır.

### Saksı Boyutu Kuralı
Eski saksıdan yalnızca 1-2 boy (çap olarak 3-5 cm) büyük saksı seçiniz. Çok büyük saksı konulduğunda kökler toprağı sarana kadar enerjisini harcar ve yaprak gelişimi yavaşlar, ayrıca dipte kalan nemli toprak kök çürümesine yol açabilir.

### Drenaj Delikleri Hayatidir
Saksının altının delik olması fazla suyun tahliyesi için şarttır. Tabanına 2 parmak kil bilyesi veya ponza taşı koymak bitkinizin ömrünü iki katına çıkarır.",
                'image_url' => 'storage/products/benjamin-salon-bitkisi_1_card.webp',
                'read_time' => '4 dk',
                'meta_title' => 'Saksı ve Toprak Değişimi Rehberi | Deste Çiçekçilik',
                'meta_description' => 'Ev bitkilerinde toprak değişimi ne zaman yapılır? Çiçekçi ustasından toprak hazırlama ipuçları.',
                'is_published' => true,
                'view_count' => 290,
                'published_at' => now()->subDay(),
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
            ['key' => 'google_maps_embed', 'value' => '', 'group' => 'contact', 'type' => 'textarea'],
            ['key' => 'google_place_id', 'value' => '', 'group' => 'google', 'type' => 'text'],
            ['key' => 'google_places_api_key', 'value' => '', 'group' => 'google', 'type' => 'text'],
            ['key' => 'custom_bouquet_min_stems', 'value' => '5', 'group' => 'bouquet', 'type' => 'number'],
        ];

        foreach ($settings as $s) {
            Setting::setValue($s['key'], $s['value'], $s['group'], $s['type']);
        }

        // 7. Kendi Buketini Tasarla Bileşenleri (Yönetim Paneli Mezat Stoğu)
        $bouquetItems = [
            // Çiçekler & Dal Fiyatları
            ['type' => 'flower', 'key' => 'kirmizi_gul', 'name' => 'Ekvador Kırmızı Gül', 'price' => 45.00, 'description' => 'İthal iri goncalı kadife kırmızı güller', 'color_code' => '#9e1f1f', 'sort_order' => 1],
            ['type' => 'flower', 'key' => 'beyaz_gul', 'name' => 'Saf Beyaz Gül', 'price' => 45.00, 'description' => 'Zarafetin ve masumiyetin sembolü beyaz güller', 'color_code' => '#ffffff', 'sort_order' => 2],
            ['type' => 'flower', 'key' => 'pembe_gul', 'name' => 'Pudra Pembe Gül', 'price' => 45.00, 'description' => 'Romantik ve zarif pudra tonlarında güller', 'color_code' => '#f472b6', 'sort_order' => 3],
            ['type' => 'flower', 'key' => 'kir_cicekleri', 'name' => 'Kır Çiçekleri & Papatya Karışımı', 'price' => 30.00, 'description' => 'Taptaze mevsim kır çiçekleri ve papatyalar', 'color_code' => '#facc15', 'sort_order' => 4],
            ['type' => 'flower', 'key' => 'lisyantus_lilyum', 'name' => 'Lisyantus & Kokulu Lilyum', 'price' => 70.00, 'description' => 'Göz alıcı kokulu lilyum ve lisyantus dalları', 'color_code' => '#c084fc', 'sort_order' => 5],

            // Yeşillik & Dolgular
            ['type' => 'greenery', 'key' => 'okaliptus', 'name' => 'Doğal Okaliptüs Yaprakları', 'price' => 80.00, 'description' => 'Ferahlatıcı kokulu ithal okaliptüs yaprakları', 'color_code' => '#4d7c0f', 'sort_order' => 1],
            ['type' => 'greenery', 'key' => 'cipso', 'name' => 'Beyaz Cipso (Bebek Nefesi)', 'price' => 90.00, 'description' => 'Buketlere bulutsu zarafet katan beyaz cipsofilyalar', 'color_code' => '#e2e8f0', 'sort_order' => 2],
            ['type' => 'greenery', 'key' => 'cam_basak', 'name' => 'Kurutulmuş Başak & Çam Yeşilliği', 'price' => 60.00, 'description' => 'Rustik ve doğal Anadolu kır esintisi', 'color_code' => '#a16207', 'sort_order' => 3],
            ['type' => 'greenery', 'key' => 'none', 'name' => 'Yalnızca Çiçek (Yeşilliksiz Minimal)', 'price' => 0.00, 'description' => 'Sade ve net çiçek dizimi', 'color_code' => null, 'sort_order' => 4],

            // Ambalaj & Paket Kağıtları
            ['type' => 'wrapping', 'key' => 'mat_siyah', 'name' => 'Mat Lüks Siyah Kağıt', 'price' => 0.00, 'description' => 'İthal su geçirmez mat siyah tasarım ambalaj', 'color_code' => '#18181b', 'sort_order' => 1],
            ['type' => 'wrapping', 'key' => 'kraft_dogal', 'name' => 'Kraft Doğal Saman Kağıdı', 'price' => 0.00, 'description' => 'Rustik ve çevre dostu saman kraft kağıdı', 'color_code' => '#d4b994', 'sort_order' => 2],
            ['type' => 'wrapping', 'key' => 'pudra_pembe', 'name' => 'Pastel Pudra Pembe', 'price' => 0.00, 'description' => 'Yumuşak romantik pudra tonlu ambalaj', 'color_code' => '#fbcfe8', 'sort_order' => 3],
            ['type' => 'wrapping', 'key' => 'bordo_kadife', 'name' => 'Bordo Kadife Doku Ambalaj', 'price' => 50.00, 'description' => 'Özel günlere layık ağır kadife doku', 'color_code' => '#7f1d1d', 'sort_order' => 4],
            ['type' => 'wrapping', 'key' => 'kar_beyaz', 'name' => 'Saf Kar Beyazı Kağıt', 'price' => 0.00, 'description' => 'Sade ve aydınlık çift kat beyaz ambalaj', 'color_code' => '#ffffff', 'sort_order' => 5],

            // Kurdele Çeşitleri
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
