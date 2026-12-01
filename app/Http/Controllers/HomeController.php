<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Services\HomepageService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allCached();
        $rawHomepage = HomepageService::getRawConfig($settings);
        $featuredLimit = (int) ($rawHomepage['sections']['featured_limit'] ?? 10);

        // Kampanyalı Çiçekler (Kampanya fiyatı olanlar)
        $campaignProducts = Product::query()
            ->where('is_active', true)
            ->whereNotNull('campaign_price')
            ->whereColumn('campaign_price', '<', 'base_price')
            ->with(['images', 'category'])
            ->orderBy('sort_order')
            ->take(10)
            ->get();

        // Ana Sayfa Çiçekleri (Admin panelindeki Sıra / sort_order değerine göre sıralanır)
        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->with(['images', 'category'])
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->take($featuredLimit)
            ->get();

        // Aktif Kategoriler (Sadece aktif ürün sayısını say)
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        // Bento, Şerit Kartları & SSS yapılandırmasını görsellerle çözümle
        $homepage = HomepageService::resolveForStorefront(
            $settings,
            $categories,
            $featuredProducts,
            $campaignProducts
        );

        // Kategori Bazlı Yatay Vitrin Karuselleri (Admin'den seçilenler veya ilk 3 dolu kategori)
        $categoryCarousels = collect();
        if (! empty($homepage['sections']['show_category_carousels'])) {
            $selectedIds = $homepage['sections']['carousel_category_ids'] ?? [];
            $targetCategories = ! empty($selectedIds)
                ? $categories->whereIn('id', $selectedIds)->values()
                : $categories->filter(fn ($c) => $c->products_count > 0)->take(3)->values();

            foreach ($targetCategories as $cat) {
                $catProducts = Product::query()
                    ->where('category_id', $cat->id)
                    ->where('is_active', true)
                    ->with(['images', 'category'])
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->take(10)
                    ->get();

                if ($catProducts->isNotEmpty()) {
                    $categoryCarousels->push([
                        'category' => $cat,
                        'products' => $catProducts,
                    ]);
                }
            }
        }

        // Aksaray Teslimat Bölgeleri
        $regions = DeliveryRegion::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        // Müşteri & Google Yorumları
        $reviews = Review::query()->active()->take(12)->get();

        // Son Blog & Bakım Yazıları
        $latestBlogPosts = BlogPost::query()->published()->take(3)->get();

        return view('storefront.home', compact(
            'campaignProducts',
            'featuredProducts',
            'categories',
            'homepage',
            'categoryCarousels',
            'regions',
            'reviews',
            'latestBlogPosts'
        ));
    }
}
