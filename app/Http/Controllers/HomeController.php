<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Kampanyalı Çiçekler (Kampanya fiyatı olanlar)
        $campaignProducts = Product::query()
            ->where('is_active', true)
            ->whereNotNull('campaign_price')
            ->whereColumn('campaign_price', '<', 'base_price')
            ->with(['images', 'category'])
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        // Ana Sayfa Çiçekleri (Admin panelindeki Sıra / sort_order değerine göre sıralanır)
        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->with(['images', 'category'])
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        // Aktif Kategoriler
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        // Aksaray Teslimat Bölgeleri (Güven bandı için)
        $regions = DeliveryRegion::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        // Müşteri & Google Yorumları (Faz 8)
        $reviews = \App\Models\Review::query()->active()->take(6)->get();

        // Son Blog & Bakım Yazıları (Faz 8)
        $latestBlogPosts = \App\Models\BlogPost::query()->published()->take(3)->get();

        return view('storefront.home', compact(
            'campaignProducts',
            'featuredProducts',
            'categories',
            'regions',
            'reviews',
            'latestBlogPosts'
        ));
    }
}
