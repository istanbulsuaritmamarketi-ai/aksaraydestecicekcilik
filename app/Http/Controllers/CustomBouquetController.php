<?php

namespace App\Http\Controllers;

use App\Models\FeatureFlag;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class CustomBouquetController extends Controller
{
    /**
     * Çiçek seçenekleri ve dal fiyatlandırması
     */
    public const FLOWER_OPTIONS = [
        'kirmizi_gul' => [
            'name' => 'Ekvador Kırmızı Gül',
            'stem_price' => 45.00,
            'description' => 'İthal iri goncalı kadife kırmızı güller',
            'icon' => '🌹',
        ],
        'beyaz_gul' => [
            'name' => 'Saf Beyaz Gül',
            'stem_price' => 45.00,
            'description' => 'Zarafetin ve masumiyetin sembolü beyaz güller',
            'icon' => '🤍',
        ],
        'pembe_gul' => [
            'name' => 'Pudra Pembe Gül',
            'stem_price' => 45.00,
            'description' => 'Romantik ve zarif pudra tonlarında güller',
            'icon' => '🌸',
        ],
        'kir_cicekleri' => [
            'name' => 'Kır Çiçekleri & Papatya Karışımı',
            'stem_price' => 30.00,
            'description' => 'Taptaze mevsim kır çiçekleri ve papatyalar',
            'icon' => '🌼',
        ],
        'lisyantus_lilyum' => [
            'name' => 'Lisyantus & Kokulu Lilyum',
            'stem_price' => 70.00,
            'description' => 'Göz alıcı kokulu lilyum ve lisyantus dalları',
            'icon' => '💐',
        ],
    ];

    public const GREENERY_OPTIONS = [
        'okaliptus' => ['name' => 'Doğal Okaliptüs Yaprakları', 'price' => 80.00, 'icon' => '🌿'],
        'cipso' => ['name' => 'Beyaz Cipso (Bebek Nefesi)', 'price' => 90.00, 'icon' => '🌾'],
        'cam_basak' => ['name' => 'Kurutulmuş Başak & Çam Yeşilliği', 'price' => 60.00, 'icon' => '🌱'],
        'none' => ['name' => 'Yalnızca Çiçek (Yeşilliksiz Minimal)', 'price' => 0.00, 'icon' => '✨'],
    ];

    public const WRAPPING_OPTIONS = [
        'mat_siyah' => ['name' => 'Mat Lüks Siyah Kağıt', 'price' => 0.00, 'color' => '#18181b'],
        'kraft_dogal' => ['name' => 'Kraft Doğal Saman Kağıdı', 'price' => 0.00, 'color' => '#d4b994'],
        'pudra_pembe' => ['name' => 'Pastel Pudra Pembe', 'price' => 0.00, 'color' => '#fbcfe8'],
        'bordo_kadife' => ['name' => 'Bordo Kadife Doku Ambalaj', 'price' => 50.00, 'color' => '#7f1d1d'],
        'kar_beyaz' => ['name' => 'Saf Kar Beyazı Kağıt', 'price' => 0.00, 'color' => '#ffffff'],
    ];

    public const RIBBON_OPTIONS = [
        'bordo_saten' => ['name' => 'Bordo Saten Kurdele', 'price' => 0.00],
        'beyaz_saten' => ['name' => 'Saf Beyaz Saten Kurdele', 'price' => 0.00],
        'altin_varak' => ['name' => 'Altın Yaldızlı Varak Kurdele', 'price' => 25.00],
        'zumrut_yesil' => ['name' => 'Zümrüt Yeşili Saten', 'price' => 0.00],
        'pudra_ipek' => ['name' => 'Pudra Pembe İpek Doku', 'price' => 0.00],
    ];

    public static function getFlowerOptions(): array
    {
        try {
            $items = \App\Models\CustomBouquetItem::query()
                ->active()
                ->ofType('flower')
                ->get();

            if ($items->isNotEmpty()) {
                $options = [];
                foreach ($items as $item) {
                    $options[$item->key] = [
                        'name' => $item->name,
                        'stem_price' => (float) $item->price,
                        'description' => $item->description ?? '',
                        'icon' => '🌸',
                        'image_url' => $item->image_url,
                    ];
                }
                return $options;
            }
        } catch (\Throwable) {}

        $options = [];
        foreach (self::FLOWER_OPTIONS as $key => $flower) {
            $options[$key] = array_merge($flower, [
                'image_url' => asset("storage/bouquet/flower_{$key}.webp"),
            ]);
        }
        return $options;
    }

    public static function getGreeneryOptions(): array
    {
        try {
            $items = \App\Models\CustomBouquetItem::query()
                ->active()
                ->ofType('greenery')
                ->get();

            if ($items->isNotEmpty()) {
                $options = [];
                foreach ($items as $item) {
                    $options[$item->key] = [
                        'name' => $item->name,
                        'price' => (float) $item->price,
                        'description' => $item->description ?? '',
                        'icon' => '🌿',
                        'image_url' => $item->image_url,
                    ];
                }
                return $options;
            }
        } catch (\Throwable) {}

        $options = [];
        foreach (self::GREENERY_OPTIONS as $key => $green) {
            $options[$key] = array_merge($green, [
                'image_url' => asset("storage/bouquet/greenery_{$key}.webp"),
            ]);
        }
        return $options;
    }

    public static function getWrappingOptions(): array
    {
        try {
            $items = \App\Models\CustomBouquetItem::query()
                ->active()
                ->ofType('wrapping')
                ->get();

            if ($items->isNotEmpty()) {
                $options = [];
                foreach ($items as $item) {
                    $options[$item->key] = [
                        'name' => $item->name,
                        'price' => (float) $item->price,
                        'description' => $item->description ?? '',
                        'color' => $item->color_code ?? '#18181b',
                        'image_url' => $item->image_url,
                    ];
                }
                return $options;
            }
        } catch (\Throwable) {}

        $options = [];
        foreach (self::WRAPPING_OPTIONS as $key => $wrap) {
            $options[$key] = array_merge($wrap, [
                'description' => '',
                'image_url' => asset("storage/bouquet/wrapping_{$key}.webp"),
            ]);
        }
        return $options;
    }

    public static function getRibbonOptions(): array
    {
        try {
            $items = \App\Models\CustomBouquetItem::query()
                ->active()
                ->ofType('ribbon')
                ->get();

            if ($items->isNotEmpty()) {
                $options = [];
                foreach ($items as $item) {
                    $options[$item->key] = [
                        'name' => $item->name,
                        'price' => (float) $item->price,
                        'description' => $item->description ?? '',
                        'image_url' => $item->image_url,
                    ];
                }
                return $options;
            }
        } catch (\Throwable) {}

        $options = [];
        foreach (self::RIBBON_OPTIONS as $key => $rib) {
            $options[$key] = array_merge($rib, [
                'description' => '',
                'image_url' => asset("storage/bouquet/ribbon_{$key}.webp"),
            ]);
        }
        return $options;
    }

    public function index(): View
    {
        if (! FeatureFlag::enabled('custom_bouquet', true)) {
            abort(404, 'Kendi buketini tasarla modülü şu anda aktif değildir.');
        }

        $minStems = (int) \App\Models\Setting::getValue('custom_bouquet_min_stems', 5);

        return view('storefront.custom_bouquet.index', [
            'flowers' => self::getFlowerOptions(),
            'greeneries' => self::getGreeneryOptions(),
            'wrappings' => self::getWrappingOptions(),
            'ribbons' => self::getRibbonOptions(),
            'minStems' => $minStems,
        ]);
    }

    public function addToCart(Request $request, CartService $cart): RedirectResponse
    {
        if (! FeatureFlag::enabled('custom_bouquet', true)) {
            abort(404);
        }

        $flowers = self::getFlowerOptions();
        $greeneries = self::getGreeneryOptions();
        $wrappings = self::getWrappingOptions();
        $ribbons = self::getRibbonOptions();
        $minStems = (int) \App\Models\Setting::getValue('custom_bouquet_min_stems', 5);

        // 1. Çoklu Çiçek Seçimi (Örn: 5 Gül, 3 Lilyum)
        if ($request->has('flower_counts') && is_array($request->input('flower_counts'))) {
            $flowerCounts = $request->input('flower_counts');
            $selectedFlowers = [];
            $totalStems = 0;
            $flowersTotal = 0;
            $primaryFlowerImage = null;
            $flowerDescriptions = [];

            foreach ($flowerCounts as $key => $count) {
                $count = (int) $count;
                if ($count > 0 && isset($flowers[$key])) {
                    $flower = $flowers[$key];
                    $selectedFlowers[$key] = [
                        'name' => $flower['name'],
                        'count' => $count,
                        'stem_price' => $flower['stem_price'],
                        'subtotal' => $count * $flower['stem_price'],
                        'image_url' => $flower['image_url'],
                    ];
                    $totalStems += $count;
                    $flowersTotal += $count * $flower['stem_price'];
                    $flowerDescriptions[] = "{$count} Dal {$flower['name']}";
                    if (! $primaryFlowerImage) {
                        $primaryFlowerImage = $flower['image_url'];
                    }
                }
            }

            if ($totalStems < $minStems) {
                return back()->withErrors(['flower_counts' => "Buketinizin hazırlanabilmesi için lütfen en az {$minStems} dal çiçek seçiniz."])->withInput();
            }

            $validated = $request->validate([
                'greenery' => ['required', 'string', 'in:' . implode(',', array_keys($greeneries))],
                'wrapping' => ['required', 'string', 'in:' . implode(',', array_keys($wrappings))],
                'ribbon' => ['required', 'string', 'in:' . implode(',', array_keys($ribbons))],
            ]);

            $greenery = $greeneries[$validated['greenery']];
            $wrapping = $wrappings[$validated['wrapping']];
            $ribbon = $ribbons[$validated['ribbon']];

            $finalPrice = round($flowersTotal + $greenery['price'] + $wrapping['price'] + $ribbon['price'], 2);

            $customTitle = "Özel Tasarım Buket (" . implode(', ', $flowerDescriptions) . ")";
            $variantDetails = "{$greenery['name']} • {$wrapping['name']} • {$ribbon['name']}";

            $cartKey = 'custom_' . md5($customTitle . $variantDetails . time());
            $items = $cart->getItems();

            $items[$cartKey] = [
                'cart_key' => $cartKey,
                'product_id' => null,
                'variant_id' => null,
                'name' => $customTitle,
                'variant_name' => $variantDetails,
                'slug' => 'kendi-buketini-tasarla',
                'price' => $finalPrice,
                'quantity' => 1,
                'image_url' => $primaryFlowerImage ?? asset('images/logo.png'),
                'category_name' => 'Özel Atölye Tasarımı',
                'is_custom_bouquet' => true,
            ];

            Session::put(CartService::SESSION_ITEMS, $items);

            return redirect()->route('cart.index')
                ->with('status', "Özel tasarım buketiniz hazırlandı ve sepetinize eklendi! ({$totalStems} Dal Çiçek)");
        }

        // 2. Tek Çiçek Seçimi (Geriye Uyumluluk)
        $validated = $request->validate([
            'flower_type' => ['required', 'string', 'in:' . implode(',', array_keys($flowers))],
            'stem_count' => ['required', 'integer', 'min:7', 'max:101'],
            'greenery' => ['required', 'string', 'in:' . implode(',', array_keys($greeneries))],
            'wrapping' => ['required', 'string', 'in:' . implode(',', array_keys($wrappings))],
            'ribbon' => ['required', 'string', 'in:' . implode(',', array_keys($ribbons))],
        ]);

        $flower = $flowers[$validated['flower_type']];
        $greenery = $greeneries[$validated['greenery']];
        $wrapping = $wrappings[$validated['wrapping']];
        $ribbon = $ribbons[$validated['ribbon']];

        $stemCount = (int) $validated['stem_count'];
        $baseTotal = $stemCount * $flower['stem_price'];
        $finalPrice = round($baseTotal + $greenery['price'] + $wrapping['price'] + $ribbon['price'], 2);

        $customTitle = "Özel Tasarım Buket ({$stemCount} Dal {$flower['name']})";
        $variantDetails = "{$greenery['name']} • {$wrapping['name']} • {$ribbon['name']}";

        // Sepete ekle
        $cartKey = 'custom_' . md5($customTitle . $variantDetails . time());
        $items = $cart->getItems();

        $items[$cartKey] = [
            'cart_key' => $cartKey,
            'product_id' => null,
            'variant_id' => null,
            'name' => $customTitle,
            'variant_name' => $variantDetails,
            'slug' => 'kendi-buketini-tasarla',
            'price' => $finalPrice,
            'quantity' => 1,
            'image_url' => $flower['image_url'] ?? asset('images/logo.png'),
            'category_name' => 'Özel Atölye Tasarımı',
            'is_custom_bouquet' => true,
        ];

        Session::put(CartService::SESSION_ITEMS, $items);

        return redirect()->route('cart.index')
            ->with('status', "Özel tasarım buketiniz hazırlandı ve sepetinize eklendi! ({$stemCount} Dal {$flower['name']})");
    }
}
