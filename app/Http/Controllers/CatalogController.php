<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function category(Request $request, string $slug): View
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $query = Product::query()
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->with(['images', 'category']);

        $sort = $request->input('sirala', 'varsayilan');
        match ($sort) {
            'fiyat_artan' => $query->orderByRaw('COALESCE(campaign_price, base_price) ASC'),
            'fiyat_azalan' => $query->orderByRaw('COALESCE(campaign_price, base_price) DESC'),
            'indirimli' => $query->whereNotNull('campaign_price')->whereColumn('campaign_price', '<', 'base_price')->orderBy('sort_order'),
            'en_yeniler' => $query->orderBy('id', 'desc'),
            default => $query->orderBy('sort_order')->orderBy('id', 'desc'),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return view('storefront.catalog.category', compact('category', 'products', 'categories', 'sort'));
    }

    public function product(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'images', 'variants'])
            ->firstOrFail();

        if (! $product->is_active && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        $prevProduct = Product::query()
            ->where('category_id', $product->category_id)
            ->where('is_active', true)
            ->where('id', '<', $product->id)
            ->orderBy('id', 'desc')
            ->first() ?? Product::query()
                ->where('is_active', true)
                ->where('id', '!=', $product->id)
                ->orderBy('id', 'desc')
                ->first();

        $nextProduct = Product::query()
            ->where('category_id', $product->category_id)
            ->where('is_active', true)
            ->where('id', '>', $product->id)
            ->orderBy('id', 'asc')
            ->first() ?? Product::query()
                ->where('is_active', true)
                ->where('id', '!=', $product->id)
                ->orderBy('id', 'asc')
                ->first();

        $relatedProducts = Product::query()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['images', 'category'])
            ->inRandomOrder()
            ->take(8)
            ->get();

        return view('storefront.catalog.product', compact('product', 'relatedProducts', 'prevProduct', 'nextProduct'));
    }

    public function search(Request $request): View
    {
        $searchTerm = trim((string) $request->input('q', ''));

        $query = Product::query()
            ->where('is_active', true)
            ->with(['images', 'category']);

        if ($searchTerm !== '') {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('summary', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $products = $query->orderBy('sort_order')->paginate(12)->withQueryString();

        return view('storefront.catalog.search', [
            'products' => $products,
            'searchTerm' => $searchTerm,
        ]);
    }
}
