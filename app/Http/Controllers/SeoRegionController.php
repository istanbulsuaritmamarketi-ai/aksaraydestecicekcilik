<?php

namespace App\Http\Controllers;

use App\Models\DeliveryRegion;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SeoRegionController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('home');
    }

    public function show(string $slug): View
    {
        $region = DeliveryRegion::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $reviews = Review::query()
            ->active()
            ->take(4)
            ->get();

        $otherRegions = DeliveryRegion::query()
            ->where('is_active', true)
            ->whereNotNull('slug')
            ->where('id', '!=', $region->id)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        return view('storefront.seo.region', compact('region', 'products', 'reviews', 'otherRegions'));
    }
}
