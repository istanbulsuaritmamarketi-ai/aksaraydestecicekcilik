<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomBouquetItem;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomBouquetItemController extends Controller
{
    public function index(): View
    {
        $items = CustomBouquetItem::query()
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('type');

        $minStems = (int) \App\Models\Setting::getValue('custom_bouquet_min_stems', 5);

        return view('admin.custom_bouquet.index', compact('items', 'minStems'));
    }

    public function updateMinStems(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'min_stems' => ['required', 'integer', 'min:1', 'max:101'],
        ]);

        \App\Models\Setting::setValue('custom_bouquet_min_stems', (string) $validated['min_stems'], 'bouquet', 'number');

        return back()->with('status', "Buket tasarımı için minimum dal adedi {$validated['min_stems']} olarak güncellendi.");
    }

    public function store(Request $request, ImageService $imageService): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:flower,greenery,wrapping,ribbon'],
            'name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'color_code' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $imageService->processSingleImage($request->file('image'), 'bouquet', 600, 600);
        }

        $validated['key'] = Str::slug($validated['name'], '_');

        // Eğer key zaten varsa sonuna benzersiz ekle
        if (CustomBouquetItem::where('key', $validated['key'])->exists()) {
            $validated['key'] .= '_' . uniqid();
        }

        $validated['is_active'] = true;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        CustomBouquetItem::create($validated);

        return redirect()->route('admin.custom_bouquet.index')->with('status', 'Buket malzemesi başarıyla eklendi.');
    }

    public function update(Request $request, CustomBouquetItem $item, ImageService $imageService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'color_code' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $imageService->processSingleImage($request->file('image'), 'bouquet', 600, 600);
        }

        $item->update($validated);

        return redirect()->route('admin.custom_bouquet.index')->with('status', "'{$item->name}' bilgileri güncellendi.");
    }

    public function toggle(CustomBouquetItem $item): RedirectResponse
    {
        $item->update(['is_active' => ! $item->is_active]);

        $statusText = $item->is_active ? 'stokta / aktif edildi' : 'stok dışı / pasife alındı';

        return back()->with('status', "'{$item->name}' {$statusText}.");
    }

    public function destroy(CustomBouquetItem $item): RedirectResponse
    {
        $name = $item->name;
        $item->delete();

        return back()->with('status', "'{$name}' buket malzemesi silindi.");
    }
}
