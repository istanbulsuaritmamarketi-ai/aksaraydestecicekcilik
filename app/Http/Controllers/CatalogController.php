<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function all(Request $request): View
    {
        return $this->renderCatalogListing($request, isSearchPage: false);
    }

    public function category(Request $request, string $slug): View
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $query = Product::query()
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->with(['images', 'category']);

        $sort = (string) $request->input('sirala', 'varsayilan');
        $this->applySort($query, $sort);

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn (Builder $q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Category $c) => $c->products_count > 0 || $c->is($category))
            ->values();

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

        $relatedProducts = Product::query()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['images', 'category'])
            ->inRandomOrder()
            ->take(8)
            ->get();

        return view('storefront.catalog.product', compact('product', 'relatedProducts'));
    }

    public function search(Request $request): View
    {
        return $this->renderCatalogListing($request, isSearchPage: true);
    }

    private function renderCatalogListing(Request $request, bool $isSearchPage): View
    {
        $searchTerm = trim((string) $request->input('q', ''));
        $selectedCategorySlug = trim((string) $request->input('kategori', ''));
        $sort = (string) $request->input('sirala', 'varsayilan');

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn (Builder $q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $selectedCategory = $selectedCategorySlug !== ''
            ? $categories->firstWhere('slug', $selectedCategorySlug)
            : null;

        $query = Product::query()
            ->where('is_active', true)
            ->with(['images', 'category']);

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory->id);
        }

        if ($searchTerm !== '') {
            $query->where(function (Builder $q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('summary', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%")
                    ->orWhereHas('category', fn (Builder $cq) => $cq->where('name', 'like', "%{$searchTerm}%"));
            });
        }

        $this->applySort($query, $sort);

        $products = $query->paginate(16)->withQueryString();

        return view('storefront.catalog.all', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'searchTerm' => $searchTerm,
            'sort' => $sort,
            'isSearchPage' => $isSearchPage,
        ]);
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'fiyat_artan' => $query->orderByRaw('COALESCE(campaign_price, base_price) ASC'),
            'fiyat_azalan' => $query->orderByRaw('COALESCE(campaign_price, base_price) DESC'),
            'indirimli' => $query->whereNotNull('campaign_price')->whereColumn('campaign_price', '<', 'base_price')->orderBy('sort_order'),
            'en_yeniler' => $query->orderBy('id', 'desc'),
            default => $query->orderBy('sort_order')->orderByDesc('is_featured')->orderBy('id', 'desc'),
        };
    }
}
