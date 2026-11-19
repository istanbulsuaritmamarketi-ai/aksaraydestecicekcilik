<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryRegion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryRegionController extends Controller
{
    public function index(): View
    {
        $regions = DeliveryRegion::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.regions.index', compact('regions'));
    }

    public function create(): View
    {
        return view('admin.regions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'city' => ['required', 'string', 'max:60'],
            'name' => ['required', 'string', 'max:120'],
            'fee' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'estimated_delivery_time' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DeliveryRegion::create([
            'city' => $validated['city'],
            'name' => $validated['name'],
            'fee' => $validated['fee'],
            'min_order_amount' => $validated['min_order_amount'] ?? 0.00,
            'estimated_delivery_time' => $validated['estimated_delivery_time'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.regions.index')
            ->with('status', 'Teslimat bölgesi eklendi.');
    }

    public function edit(DeliveryRegion $region): View
    {
        return view('admin.regions.edit', compact('region'));
    }

    public function update(Request $request, DeliveryRegion $region): RedirectResponse
    {
        $validated = $request->validate([
            'city' => ['required', 'string', 'max:60'],
            'name' => ['required', 'string', 'max:120'],
            'fee' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'estimated_delivery_time' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $region->update([
            'city' => $validated['city'],
            'name' => $validated['name'],
            'fee' => $validated['fee'],
            'min_order_amount' => $validated['min_order_amount'] ?? 0.00,
            'estimated_delivery_time' => $validated['estimated_delivery_time'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.regions.index')
            ->with('status', 'Teslimat bölgesi güncellendi.');
    }

    public function destroy(DeliveryRegion $region): RedirectResponse
    {
        $region->delete();

        return redirect()
            ->route('admin.regions.index')
            ->with('status', 'Teslimat bölgesi silindi.');
    }

    public function toggle(DeliveryRegion $region): RedirectResponse
    {
        $region->update(['is_active' => ! $region->is_active]);

        return back()->with('status', 'Bölge durumu güncellendi.');
    }
}
