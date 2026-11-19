<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['items', 'deliveryRegion', 'deliveryTimeSlot']);

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('order_number', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('customer_phone', 'like', "%{$q}%")
                    ->orWhere('recipient_name', 'like', "%{$q}%")
                    ->orWhere('recipient_phone', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date')) {
            $query->whereDate('delivery_date', $request->input('date'));
        }

        $orders = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();

        $statuses = OrderStatus::cases();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'deliveryRegion', 'deliveryTimeSlot', 'user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
            'workshop_notes' => ['nullable', 'string', 'max:1000'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
            'payment_status' => ['nullable', 'string'],
        ]);

        $newStatus = OrderStatus::tryFrom($validated['status']);
        if (! $newStatus) {
            return back()->withErrors(['status' => 'Geçersiz sipariş durumu.']);
        }

        if ($newStatus !== $order->status && ! $order->canTransitionTo($newStatus) && ! auth()->user()?->isAdmin()) {
            return back()->withErrors(['status' => "{$order->status->label()} durumundan {$newStatus->label()} durumuna geçilemez."]);
        }

        $order->update([
            'status' => $newStatus,
            'workshop_notes' => $validated['workshop_notes'] ?? $order->workshop_notes,
            'admin_notes' => $validated['admin_notes'] ?? $order->admin_notes,
            'payment_status' => ! empty($validated['payment_status']) ? PaymentStatus::tryFrom($validated['payment_status']) ?? $order->payment_status : $order->payment_status,
        ]);

        return back()->with('status', "Sipariş durumu '{$newStatus->label()}' olarak güncellendi.");
    }

    public function uploadProof(Request $request, Order $order, ImageService $imageService): RedirectResponse
    {
        $request->validate([
            'proof_photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
        ]);

        $path = $imageService->processSingleImage($request->file('proof_photo'), 'proofs');
        $order->update([
            'proof_photo_path' => $path,
            'status' => OrderStatus::PhotoReview,
        ]);

        return back()->with('status', 'Hazırlanan çiçeğin fotoğrafı yüklendi ve durum Fotoğraf Onayına alındı.');
    }

    /**
     * SADECE A4 BASKI MOTORU (Decision 5):
     * Üst Yarı: Atölye Hazırlık & Kurye Dağıtım Fişi
     * Alt Yarı: Katlanabilir Özel Çiçek Kart Notu
     */
    public function printA4(Order $order): View
    {
        $order->load(['items', 'deliveryRegion', 'deliveryTimeSlot']);

        return view('admin.orders.print_a4', compact('order'));
    }
}
