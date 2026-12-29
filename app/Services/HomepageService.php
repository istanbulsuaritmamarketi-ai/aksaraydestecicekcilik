<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class HomepageService
{
    public const KEY_BENTO = 'homepage_bento';
    public const KEY_STRIP_CARDS = 'homepage_strip_cards';
    public const KEY_SECTIONS = 'homepage_sections';
    public const KEY_FAQS = 'homepage_faqs';

    /**
     * Tema renk seçenekleri (Tailwind sınıfları Vite build tarafından taranacak şekilde sabit tanımlıdır).
     *
     * @return array<string, array{label: string, gradient: string, pill: string, btn: string}>
     */
    public static function themes(): array
    {
        return [
            'emerald' => [
                'label' => 'Zümrüt Yeşil (Ana Marka)',
                'gradient' => 'from-[#063b0c]/88 via-[#063b0c]/55 to-transparent',
                'side_gradient' => 'from-[#005008]/90 via-[#005008]/60 to-[#005008]/15',
                'strip_gradient' => 'from-[#064e18]/90 via-[#064e18]/55 to-transparent',
                'pill' => 'bg-leaf-500 text-brand-950',
                'btn' => 'bg-white text-brand-900 hover:bg-leaf-100',
            ],
            'rose' => [
                'label' => 'Gül Pembe / Fuşya',
                'gradient' => 'from-[#881337]/88 via-[#9f1239]/55 to-transparent',
                'side_gradient' => 'from-[#9f1239]/90 via-[#be123c]/60 to-[#be123c]/15',
                'strip_gradient' => 'from-[#9f1239]/90 via-[#be123c]/55 to-transparent',
                'pill' => 'bg-rose-100 text-rose-900',
                'btn' => 'bg-white text-rose-900 hover:bg-rose-50',
            ],
            'amber' => [
                'label' => 'Turuncu / Fırsat Kampanya',
                'gradient' => 'from-[#9a3412]/88 via-[#c2410c]/55 to-transparent',
                'side_gradient' => 'from-[#b45309]/92 via-[#d97706]/60 to-[#f59e0b]/15',
                'strip_gradient' => 'from-[#b45309]/90 via-[#d97706]/55 to-transparent',
                'pill' => 'bg-amber-200 text-amber-950',
                'btn' => 'bg-white text-amber-950 hover:bg-amber-50',
            ],
            'violet' => [
                'label' => 'Mor / Özel Tasarım',
                'gradient' => 'from-[#4c1d95]/88 via-[#5b21b6]/55 to-transparent',
                'side_gradient' => 'from-[#4c1d95]/90 via-[#6d28d9]/60 to-[#7c3aed]/15',
                'strip_gradient' => 'from-[#5b21b6]/90 via-[#7c3aed]/55 to-transparent',
                'pill' => 'bg-purple-200 text-purple-950',
                'btn' => 'bg-white text-purple-950 hover:bg-purple-50',
            ],
            'slate' => [
                'label' => 'Koyu Antrasit / Premium',
                'gradient' => 'from-[#111827]/90 via-[#1f2937]/60 to-transparent',
                'side_gradient' => 'from-[#111827]/92 via-[#1f2937]/60 to-[#111827]/15',
                'strip_gradient' => 'from-[#111827]/90 via-[#1f2937]/55 to-transparent',
                'pill' => 'bg-white/90 text-gray-900',
                'btn' => 'bg-white text-gray-900 hover:bg-gray-100',
            ],
        ];
    }

    /**
     * Ham admin yapılandırmasını varsayılanlarla birleştirerek döndürür.
     *
     * @return array<string, mixed>
     */
    public static function getRawConfig(array $settings = []): array
    {
        if (empty($settings)) {
            $settings = Setting::allCached();
        }

        $bento = self::decodeJson($settings[self::KEY_BENTO] ?? null, []);
        $strip = self::decodeJson($settings[self::KEY_STRIP_CARDS] ?? null, []);
        $sections = self::decodeJson($settings[self::KEY_SECTIONS] ?? null, []);
        $faqs = self::decodeJson($settings[self::KEY_FAQS] ?? null, []);

        $defaultBento = [
            'main' => [
                'badge' => $settings['hero_badge_text'] ?? 'Aksaray Aynı Gün Teslimat',
                'title' => $settings['hero_title'] ?? 'En Taze Çiçekler, Usta Eliyle Hazırlanır.',
                'subtitle' => $settings['hero_subtitle'] ?? 'Aksaray içi aynı gün sevdiklerinize özel gün buketleri, taze vazo çiçekleri ve orkide aranjmanları.',
                'button_text' => $settings['hero_button_text'] ?? 'Çiçekleri İncele',
                'button_url' => $settings['hero_button_url'] ?? route('catalog.all'),
                'theme' => 'emerald',
                'show_overlay' => true,
                'image' => $settings['hero_image'] ?? '',
            ],
            'side_top' => [
                'badge' => 'Fırsat Ürünleri',
                'title' => 'Günün İndirimli Çiçekleri',
                'subtitle' => 'Özel fiyatlı taze buketleri keşfet',
                'url' => route('catalog.all', ['sirala' => 'indirimli']),
                'theme' => 'amber',
                'show_overlay' => true,
                'image' => '',
            ],
            'side_bottom' => [
                'badge' => 'Kişiye Özel',
                'title' => 'Kendi Buketini Tasarla',
                'subtitle' => 'Dalını, rengini ve kurdeleni kendin seç',
                'url' => route('custom_bouquet.index'),
                'theme' => 'violet',
                'show_overlay' => true,
                'image' => '',
            ],
        ];

        foreach (['main', 'side_top', 'side_bottom'] as $slot) {
            $bento[$slot] = array_merge($defaultBento[$slot], is_array($bento[$slot] ?? null) ? $bento[$slot] : []);
            $bento[$slot]['show_overlay'] = (bool) ($bento[$slot]['show_overlay'] ?? true);
        }

        $defaultStrip = [
            ['badge' => 'Koleksiyon', 'title' => 'Orkideler', 'subtitle' => 'Çift dallı zarif saksı orkideleri', 'url' => '', 'theme' => 'rose', 'image' => ''],
            ['badge' => 'Butik', 'title' => 'Aranjmanlar', 'subtitle' => 'Vazo & kutuda özel tasarımlar', 'url' => '', 'theme' => 'emerald', 'image' => ''],
            ['badge' => 'Klasik', 'title' => 'Gül & Buketler', 'subtitle' => 'Aynı gün teslim taze buketler', 'url' => '', 'theme' => 'amber', 'image' => ''],
        ];

        $normalizedStrip = [];
        for ($i = 0; $i < 3; $i++) {
            $normalizedStrip[$i] = array_merge($defaultStrip[$i], is_array($strip[$i] ?? null) ? $strip[$i] : []);
        }

        $defaultSections = [
            'show_circle_categories' => true,
            'show_campaign_carousel' => true,
            'featured_title' => 'Öne Çıkan Çiçek & Aranjmanlar',
            'featured_subtitle' => 'Aksaray içi aynı gün teslime hazır en popüler tasarımlarımız',
            'featured_limit' => 10,
            'show_category_carousels' => true,
            'carousel_category_ids' => [],
            'show_delivery_process' => true,
            'show_seo_band' => true,
            'seo_band_title' => ($settings['site_name'] ?? 'Deste Çiçekçilik') . ' — Aksaray Online Çiçek Siparişi',
            'seo_band_text' => 'Aksaray Merkez, ASÜ Kampüs, TOKİ, OSB ve çevre bölgelere kendi kuryelerimizle aynı gün taze çiçek teslimatı yapıyoruz. Yola çıkmadan önce atölyede hazırlanan çiçeğinizin canlı fotoğrafını WhatsApp ve sipariş takip ekranından paylaşıyoruz.',
            'show_faqs' => true,
        ];

        $sections = array_merge($defaultSections, is_array($sections) ? $sections : []);
        foreach (['show_circle_categories', 'show_campaign_carousel', 'show_category_carousels', 'show_delivery_process', 'show_seo_band', 'show_faqs'] as $boolKey) {
            $sections[$boolKey] = (bool) $sections[$boolKey];
        }
        $sections['featured_limit'] = max(4, min(20, (int) $sections['featured_limit']));
        $sections['carousel_category_ids'] = array_values(array_filter(array_map('intval', (array) ($sections['carousel_category_ids'] ?? []))));

        if (empty($faqs) || ! is_array($faqs)) {
            $faqs = self::defaultFaqs($settings);
        }

        return [
            'bento' => $bento,
            'strip_cards' => $normalizedStrip,
            'sections' => $sections,
            'faqs' => array_values($faqs),
        ];
    }

    /**
     * Storefront ana sayfası için görselleri ürün/kategori yedekleriyle çözümlenmiş tam veri döndürür.
     *
     * @return array<string, mixed>
     */
    public static function resolveForStorefront(
        array $settings,
        Collection $categories,
        Collection $featuredProducts,
        Collection $campaignProducts
    ): array {
        $config = self::getRawConfig($settings);
        $themes = self::themes();

        $fallbackImages = $featuredProducts->merge($campaignProducts)
            ->map(fn ($p) => $p->image_url)
            ->filter()
            ->unique()
            ->values();

        // Bento Ana & Yan Kart Görsellerini Çözümle
        $bento = $config['bento'];
        $bento['main']['image_url'] = ! empty($bento['main']['image'])
            ? asset('storage/' . $bento['main']['image'])
            : ($fallbackImages->get(0) ?: asset('images/logo.png'));
        $bento['main']['theme_classes'] = $themes[$bento['main']['theme']] ?? $themes['emerald'];

        $bento['side_top']['image_url'] = ! empty($bento['side_top']['image'])
            ? asset('storage/' . $bento['side_top']['image'])
            : ($campaignProducts->first()?->image_url ?: ($fallbackImages->get(1) ?: $bento['main']['image_url']));
        $bento['side_top']['theme_classes'] = $themes[$bento['side_top']['theme']] ?? $themes['amber'];

        $bento['side_bottom']['image_url'] = ! empty($bento['side_bottom']['image'])
            ? asset('storage/' . $bento['side_bottom']['image'])
            : ($fallbackImages->get(2) ?: $bento['main']['image_url']);
        $bento['side_bottom']['theme_classes'] = $themes[$bento['side_bottom']['theme']] ?? $themes['violet'];

        // 3'lü Yatay Kategori / Fırsat Şeridi Kartlarını Çözümle
        $topCats = $categories->filter(fn ($c) => ($c->products_count ?? 0) > 0)->values();
        $stripCards = [];
        foreach ($config['strip_cards'] as $idx => $card) {
            // Kart, başlığına uyan kategoriye gider; uyan yoksa sıradaki kategoriyi kendi adıyla gösterir.
            $catFallback = self::basligaUyanKategori((string) ($card['title'] ?? ''), $topCats);
            if (! $catFallback && empty($card['url']) && ($catFallback = $topCats->get($idx))) {
                $card['title'] = $catFallback->name;
                $card['subtitle'] = '';
            }
            $url = ! empty($card['url'])
                ? $card['url']
                : ($catFallback ? route('catalog.category', $catFallback->slug) : route('catalog.all'));
            $title = ! empty($card['title'])
                ? $card['title']
                : ($catFallback?->name ?? 'Özel Çiçekler');
            $imageUrl = ! empty($card['image'])
                ? asset('storage/' . $card['image'])
                : ($catFallback?->vitrin_gorseli ?: ($fallbackImages->get($idx) ?: asset('images/logo.png')));

            $stripCards[] = [
                'badge' => $card['badge'] ?? '',
                'title' => $title,
                'subtitle' => $card['subtitle'] ?? '',
                'url' => $url,
                'image_url' => $imageUrl,
                'theme_classes' => $themes[$card['theme'] ?? 'emerald'] ?? $themes['emerald'],
            ];
        }

        return [
            'bento' => $bento,
            'strip_cards' => $stripCards,
            'sections' => $config['sections'],
            'faqs' => $config['faqs'],
        ];
    }

    /**
     * Başlıktaki sözcüklerle adı en çok örtüşen kategori: "Orkideler" → "Orkide & Saksı".
     */
    private static function basligaUyanKategori(string $baslik, Collection $kategoriler): ?Category
    {
        $kokler = collect(explode('-', Str::slug($baslik)))
            ->filter(fn (string $sozcuk): bool => strlen($sozcuk) >= 3)
            ->map(fn (string $sozcuk): string => substr($sozcuk, 0, 5));

        $puan = fn (Category $kategori): int => $kokler
            ->filter(fn (string $kok): bool => str_contains($kategori->slug.' '.Str::slug($kategori->name), $kok))
            ->count();

        $uyan = $kategoriler->sortByDesc($puan)->first();

        return $uyan && $puan($uyan) > 0 ? $uyan : null;
    }

    /**
     * @return array<int, array{q: string, a: string}>
     */
    public static function defaultFaqs(array $settings = []): array
    {
        $city = $settings['city'] ?? 'Aksaray';
        $hours = $settings['working_hours'] ?? '08:30 – 22:00';

        return [
            [
                'q' => "{$city} içi aynı gün teslimat saat kaça kadar geçerlidir?",
                'a' => "Haftanın her günü {$hours} saatleri arasında kendi araçlı kuryelerimizle aynı gün teslimat yapıyoruz. Sepet aşamasında uygun tarih ve saat dilimini seçebilirsiniz.",
            ],
            [
                'q' => 'Çiçeğimin hazırlanmış halini teslimattan önce görebilir miyim?',
                'a' => 'Evet. Çiçeğiniz atölyemizde hazırlandığında fotoğrafı çekilir, sipariş takip ekranınıza yüklenir ve WhatsApp/SMS bilgilendirmesiyle size iletilir.',
            ],
            [
                'q' => 'Kredi kartı ile taksitli veya kapıda ödeme yapabilir miyim?',
                'a' => 'PayTR güvenli ödeme altyapısı aktif olduğunda tüm kredi/banka kartlarıyla 3D Secure ödeme yapabilirsiniz. Ayrıca Havale/EFT ve Kapıda Ödeme (Nakit / POS) seçeneklerimiz mevcuttur.',
            ],
            [
                'q' => 'Siparişimi nasıl takip edebilirim?',
                'a' => 'Siparişiniz oluşturulduğunda size verilen takip numarası (DST-...) ile üst menüdeki Canlı Sipariş Takip ekranından tüm aşamaları ve atölye fotoğrafını canlı takip edebilirsiniz.',
            ],
            [
                'q' => 'Çiçeklerde tazelik veya hasar garantiniz var mı?',
                'a' => 'Tüm ürünlerimiz günlük taze mezat çiçeklerinden hazırlanır. Taşıma kaynaklı bir hasar veya solma olursa teslimattan itibaren 2 saat içinde fotoğraf göndermeniz halinde ücretsiz aynı gün telafi yapılır.',
            ],
        ];
    }

    /**
     * @param mixed $raw
     * @param mixed $default
     * @return mixed
     */
    private static function decodeJson(mixed $raw, mixed $default): mixed
    {
        if (! is_string($raw) || trim($raw) === '') {
            return $default;
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : $default;
    }
}
