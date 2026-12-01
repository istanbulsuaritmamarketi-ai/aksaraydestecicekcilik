<?php

namespace App\Http\Controllers;

use App\Models\CardNote;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cart): View
    {
        $items = $cart->getItems();
        $regions = DeliveryRegion::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $slots = DeliveryTimeSlot::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('start_time')
            ->get();

        $cardNoteTemplates = CardNote::groupedByCategory();

        return view('storefront.cart.index', [
            'items' => $items,
            'subtotal' => $cart->getSubtotal(),
            'deliveryFee' => $cart->getDeliveryFee(),
            'timeSlotFee' => $cart->getTimeSlotFee(),
            'total' => $cart->getTotal(),
            'minOrder' => $cart->getMinOrderAmount(),
            'meetsMinOrder' => $cart->meetsMinOrderAmount(),
            'deliveryDate' => $cart->getDeliveryDate(),
            'selectedRegion' => $cart->getSelectedRegion(),
            'selectedSlot' => $cart->getSelectedSlot(),
            'cardNote' => $cart->getCardNote(),
            'senderName' => $cart->getSenderName(),
            'isAnonymous' => $cart->isAnonymous(),
            'regions' => $regions,
            'slots' => $slots,
            'cardNoteTemplates' => $cardNoteTemplates,
        ]);
    }

    public function store(Request $request, CartService $cart): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::where('id', $validated['product_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $variant = null;
        if (! empty($validated['variant_id'])) {
            $variant = ProductVariant::where('id', $validated['variant_id'])
                ->where('product_id', $product->id)
                ->where('is_active', true)
                ->first();
        }

        $cartKey = $cart->add($product, $variant, (int) ($validated['quantity'] ?? 1));

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Ürün sepete eklendi.',
                'cart_key' => $cartKey,
                'count' => $cart->getCount(),
                'subtotal' => $cart->getSubtotal(),
                'total' => $cart->getTotal(),
            ]);
        }

        return redirect()->route('cart.index')->with('status', 'Çiçek sepetinize eklendi.');
    }

    public function update(Request $request, string $key, CartService $cart): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart->updateQuantity($key, (int) $validated['quantity']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $cart->getCount(),
                'subtotal' => $cart->getSubtotal(),
                'delivery_fee' => $cart->getDeliveryFee(),
                'slot_fee' => $cart->getTimeSlotFee(),
                'total' => $cart->getTotal(),
                'meets_min_order' => $cart->meetsMinOrderAmount(),
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function destroy(Request $request, string $key, CartService $cart): JsonResponse|RedirectResponse
    {
        $cart->remove($key);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $cart->getCount(),
                'subtotal' => $cart->getSubtotal(),
                'total' => $cart->getTotal(),
            ]);
        }

        return redirect()->route('cart.index')->with('status', 'Ürün sepetinizden kaldırıldı.');
    }

    public function updateDelivery(Request $request, CartService $cart): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'delivery_date' => ['nullable', 'date'],
            'delivery_region_id' => ['nullable', 'exists:delivery_regions,id'],
            'delivery_time_slot_id' => ['nullable', 'exists:delivery_time_slots,id'],
        ]);

        $requestedSlotId = ! empty($validated['delivery_time_slot_id']) ? (int) $validated['delivery_time_slot_id'] : null;

        $cart->setDeliveryInfo(
            $validated['delivery_date'] ?? null,
            ! empty($validated['delivery_region_id']) ? (int) $validated['delivery_region_id'] : null,
            $requestedSlotId
        );

        $effectiveSlot = $cart->getSelectedSlot();
        $notice = 'Teslimat bilgileri güncellendi.';
        if ($requestedSlotId && $effectiveSlot && $effectiveSlot->id !== $requestedSlotId) {
            $notice = 'Seçtiğiniz saat dilimi bugün için dolduğundan uygun olan sonraki saat seçildi.';
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'delivery_date' => $cart->getDeliveryDate(),
                'slot_id' => $effectiveSlot?->id,
                'delivery_fee' => $cart->getDeliveryFee(),
                'slot_fee' => $cart->getTimeSlotFee(),
                'total' => $cart->getTotal(),
                'message' => $notice,
            ]);
        }

        return back()->with('status', $notice);
    }

    public function updateNote(Request $request, CartService $cart): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'card_note' => ['nullable', 'string', 'max:500'],
            'sender_name' => ['nullable', 'string', 'max:100'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        $cart->setCardNote(
            $validated['card_note'] ?? null,
            $validated['sender_name'] ?? null,
            $request->boolean('is_anonymous')
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kart notu güncellendi.',
            ]);
        }

        return back()->with('status', 'Kart notunuz sepete iliştirildi.');
    }

    public function clear(CartService $cart): RedirectResponse
    {
        $cart->clear();

        return redirect()->route('cart.index')->with('status', 'Sepetiniz temizlendi.');
    }
}
