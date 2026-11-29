<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected ImageService $imageService
    ) {}

    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images', 'variants']);

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where('name', 'like', "%{$q}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'passive') {
                $query->where('is_active', false);
            }
        }

        $products = $query->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'unique:products,slug'],
            'summary' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'care_tips' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'campaign_price' => ['nullable', 'numeric', 'min:0', 'lt:base_price'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'images' => ['nullable'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:10240'],
            'variants' => ['nullable', 'array'],
            'variants.*.name' => ['required_with:variants', 'string', 'max:100'],
            'variants.*.price_difference' => ['required_with:variants', 'numeric'],
        ], [
            'category_id.required' => 'Lütfen bir kategori seçin.',
            'name.required' => 'Ürün adı zorunludur.',
            'base_price.required' => 'Satış fiyatı zorunludur.',
            'campaign_price.lt' => 'Kampanya fiyatı normal satış fiyatından düşük olmalıdır.',
            'images.*.image' => 'Yüklenen dosya geçerli bir resim formatında olmalıdır.',
            'images.*.mimes' => 'Yüklenen görsel JPEG, PNG veya WebP formatında olmalıdır.',
            'images.*.max' => 'Yüklenen görsel en fazla 10 MB olabilir.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => ! empty($validated['slug'] ?? null) ? $validated['slug'] : Str::slug($validated['name']),
                'summary' => $validated['summary'] ?? null,
                'description' => $validated['description'] ?? null,
                'care_tips' => $validated['care_tips'] ?? null,
                'base_price' => $validated['base_price'],
                'campaign_price' => $validated['campaign_price'] ?? null,
                'stock_quantity' => $validated['stock_quantity'] ?? 99,
                'badge' => $validated['badge'] ?? null,
                'is_featured' => $request->boolean('is_featured', false),
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);

            // Çoklu Fotoğraf İşleme (Otomatik WebP 3 Boyut)
            if ($request->hasFile('images')) {
                $files = $request->file('images');
                if (! is_array($files)) {
                    $files = [$files];
                }
                $isFirst = true;
                foreach ($files as $idx => $file) {
                    if (! $file || ! $file->isValid()) {
                        continue;
                    }
                    $paths = $this->imageService->processProductImage($file, 'products');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'original_path' => $paths['original'],
                        'thumb_path' => $paths['thumb'],
                        'card_path' => $paths['card'],
                        'detail_path' => $paths['detail'],
                        'is_primary' => $isFirst,
                        'sort_order' => $idx,
                    ]);
                    $isFirst = false;
                }
            }

            // Varyantlar (Standart / Büyük / Deluxe vb.)
            if (! empty($validated['variants'])) {
                foreach ($validated['variants'] as $vIdx => $variantData) {
                    if (! empty(trim($variantData['name'] ?? ''))) {
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'name' => trim($variantData['name']),
                            'price_difference' => (float) ($variantData['price_difference'] ?? 0),
                            'is_default' => $vIdx === 0,
                            'is_active' => true,
                            'sort_order' => $vIdx,
                        ]);
                    }
                }
            }
        });

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Ürün başarıyla oluşturuldu.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $product->load(['images', 'variants']);

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', 'unique:products,slug,' . $product->id],
            'summary' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'care_tips' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'campaign_price' => ['nullable', 'numeric', 'min:0', 'lt:base_price'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'images' => ['nullable'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:10240'],
            'variants' => ['nullable', 'array'],
            'variants.*.name' => ['required_with:variants', 'string', 'max:100'],
            'variants.*.price_difference' => ['required_with:variants', 'numeric'],
        ], [
            'category_id.required' => 'Lütfen bir kategori seçin.',
            'name.required' => 'Ürün adı zorunludur.',
            'base_price.required' => 'Satış fiyatı zorunludur.',
            'campaign_price.lt' => 'Kampanya fiyatı normal satış fiyatından düşük olmalıdır.',
            'images.*.image' => 'Yüklenen dosya geçerli bir resim formatında olmalıdır.',
            'images.*.mimes' => 'Yüklenen görsel JPEG, PNG veya WebP formatında olmalıdır.',
            'images.*.max' => 'Yüklenen görsel en fazla 10 MB olabilir.',
        ]);

        DB::transaction(function () use ($request, $product, $validated) {
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => ! empty($validated['slug'] ?? null) ? $validated['slug'] : Str::slug($validated['name']),
                'summary' => $validated['summary'] ?? null,
                'description' => $validated['description'] ?? null,
                'care_tips' => $validated['care_tips'] ?? null,
                'base_price' => $validated['base_price'],
                'campaign_price' => $validated['campaign_price'] ?? null,
                'stock_quantity' => $validated['stock_quantity'] ?? 99,
                'badge' => $validated['badge'] ?? null,
                'is_featured' => $request->boolean('is_featured', false),
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $validated['sort_order'] ?? 0,
            ]);

            // Yeni yüklenen fotoğrafları ekle
            if ($request->hasFile('images')) {
                $files = $request->file('images');
                if (! is_array($files)) {
                    $files = [$files];
                }
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                $lastSort = (int) ($product->images()->max('sort_order') ?? 0);

                foreach ($files as $file) {
                    if (! $file || ! $file->isValid()) {
                        continue;
                    }
                    $lastSort++;
                    $paths = $this->imageService->processProductImage($file, 'products');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'original_path' => $paths['original'],
                        'thumb_path' => $paths['thumb'],
                        'card_path' => $paths['card'],
                        'detail_path' => $paths['detail'],
                        'is_primary' => ! $hasPrimary,
                        'sort_order' => $lastSort,
                    ]);
                    $hasPrimary = true;
                }
            }

            // Varyantları güncelle
            $product->variants()->delete();
            if (! empty($validated['variants'])) {
                foreach ($validated['variants'] as $vIdx => $variantData) {
                    if (! empty(trim($variantData['name'] ?? ''))) {
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'name' => trim($variantData['name']),
                            'price_difference' => (float) ($variantData['price_difference'] ?? 0),
                            'is_default' => $vIdx === 0,
                            'is_active' => true,
                            'sort_order' => $vIdx,
                        ]);
                    }
                }
            }
        });

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Ürün güncellendi.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Ürün silindi.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('status', 'Ürün durumu güncellendi.');
    }

    public function deleteImage(ProductImage $image): RedirectResponse
    {
        $productId = $image->product_id;
        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            ProductImage::query()
                ->where('product_id', $productId)
                ->orderBy('sort_order')
                ->first()
                ?->update(['is_primary' => true]);
        }

        return back()->with('status', 'Fotoğraf silindi.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'orders' => ['required', 'array'],
            'orders.*' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['orders'] as $productId => $sortOrder) {
                Product::whereKey((int) $productId)->update([
                    'sort_order' => (int) $sortOrder,
                ]);
            }
        });

        return back()->with('status', 'Ürün sıralaması kaydedildi.');
    }

    public function setPrimaryImage(ProductImage $image): RedirectResponse
    {
        ProductImage::query()
            ->where('product_id', $image->product_id)
            ->update(['is_primary' => false]);

        $image->update(['is_primary' => true]);

        return back()->with('status', 'Kapak fotoğrafı güncellendi.');
    }
}
