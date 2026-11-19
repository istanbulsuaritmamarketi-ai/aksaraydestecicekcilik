<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PriceSnapshot;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BatchPriceController extends Controller
{
    public function index(): View
    {
        $activeSnapshot = PriceSnapshot::with(['category', 'user'])
            ->where('status', 'active')
            ->latest('id')
            ->first();

        $snapshots = PriceSnapshot::with(['category', 'user'])
            ->latest('id')
            ->paginate(15);

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $totalProductCount = Product::where('is_active', true)->count();

        return view('admin.prices.index', compact('activeSnapshot', 'snapshots', 'categories', 'totalProductCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'special_occasion' => ['nullable', 'string', 'max:100'],
            'action_type' => ['required', 'in:percentage,fixed'],
            'action_value' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ], [
            'title.required' => 'Lütfen bu fiyat değişikliği için bir başlık giriniz (Örn: Sevgililer Günü %25 Zam).',
            'action_value.required' => 'Lütfen artış miktarını veya yüzdesini giriniz.',
        ]);

        // Halihazırda aktif bir snapshot varsa uyar
        $existingActive = PriceSnapshot::where('status', 'active')->first();
        if ($existingActive) {
            return back()->withErrors([
                'title' => "Şu anda '{$existingActive->title}' isimli aktif bir özel gün fiyatlandırması devrededir. Yeni bir zam uygulamadan önce lütfen mevcut fiyatları geri alınız.",
            ]);
        }

        $query = Product::where('is_active', true);
        if (! empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        $products = $query->get();

        if ($products->isEmpty()) {
            return back()->withErrors(['category_id' => 'Seçilen kritere uygun aktif ürün bulunamadı.']);
        }

        $actionType = $validated['action_type'];
        $actionValue = (float) $validated['action_value'];

        DB::transaction(function () use ($validated, $products, $actionType, $actionValue) {
            $snapshotData = [];

            foreach ($products as $product) {
                $oldBase = (float) $product->base_price;
                $oldCamp = $product->campaign_price !== null ? (float) $product->campaign_price : null;

                if ($actionType === 'percentage') {
                    $multiplier = 1 + ($actionValue / 100);
                    $newBase = round($oldBase * $multiplier, 2);
                    $newCamp = $oldCamp !== null ? round($oldCamp * $multiplier, 2) : null;
                } else {
                    $newBase = round($oldBase + $actionValue, 2);
                    $newCamp = $oldCamp !== null ? round($oldCamp + $actionValue, 2) : null;
                }

                $snapshotData[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'old_base_price' => $oldBase,
                    'old_campaign_price' => $oldCamp,
                    'new_base_price' => $newBase,
                    'new_campaign_price' => $newCamp,
                ];

                $product->update([
                    'base_price' => $newBase,
                    'campaign_price' => $newCamp,
                ]);
            }

            PriceSnapshot::create([
                'title' => $validated['title'],
                'special_occasion' => $validated['special_occasion'] ?? null,
                'action_type' => $actionType,
                'action_value' => $actionValue,
                'category_id' => $validated['category_id'] ?? null,
                'snapshot_data' => $snapshotData,
                'status' => 'active',
                'user_id' => auth()->id(),
                'applied_at' => now(),
            ]);
        });

        $count = $products->count();

        return redirect()->route('admin.prices.index')
            ->with('status', "Özel gün fiyatları uygulandı! Toplam {$count} adet ürünün fiyatı güncellendi ve geri alma noktası (snapshot) oluşturuldu.");
    }

    public function rollback(PriceSnapshot $snapshot): RedirectResponse
    {
        if ($snapshot->status === 'rolled_back') {
            return back()->with('status', 'Bu fiyatlandırma noktası zaten daha önce geri alınmış.');
        }

        DB::transaction(function () use ($snapshot) {
            $items = $snapshot->snapshot_data ?? [];

            foreach ($items as $item) {
                Product::where('id', $item['product_id'])->update([
                    'base_price' => $item['old_base_price'],
                    'campaign_price' => $item['old_campaign_price'],
                ]);
            }

            $snapshot->update([
                'status' => 'rolled_back',
                'rolled_back_at' => now(),
            ]);
        });

        $count = count($snapshot->snapshot_data ?? []);

        return redirect()->route('admin.prices.index')
            ->with('status', "'{$snapshot->title}' kapsamındaki {$count} adet ürünün fiyatı tek tıkla eski haline başarıyla döndürüldü.");
    }
}
