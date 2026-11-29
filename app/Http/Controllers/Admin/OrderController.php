<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use App\Services\ImageService;
use App\Services\SmsService;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $previousStatus = $order->status;

        $order->update([
            'status' => $newStatus,
            'workshop_notes' => $validated['workshop_notes'] ?? $order->workshop_notes,
            'admin_notes' => $validated['admin_notes'] ?? $order->admin_notes,
            'payment_status' => ! empty($validated['payment_status']) ? PaymentStatus::tryFrom($validated['payment_status']) ?? $order->payment_status : $order->payment_status,
        ]);

        // Otomatik WhatsApp & SMS bildirimleri
        if ($previousStatus !== $newStatus) {
            if ($newStatus === OrderStatus::OnDelivery) {
                WhatsAppService::dispatchOnDeliveryNotification($order);
                SmsService::dispatchOnDeliveryNotification($order);
            } elseif ($newStatus === OrderStatus::Delivered) {
                WhatsAppService::dispatchDeliveredNotification($order);
                SmsService::dispatchDeliveredNotification($order);
            }
        }

        return back()->with('status', "Sipariş durumu '{$newStatus->label()}' olarak güncellendi.");
    }

    public function uploadProof(Request $request, Order $order, ImageService $imageService): RedirectResponse
    {
        $request->validate([
            'proof_photo' => ['required', 'file', 'mimes:jpeg,png,jpg,webp,heic,heif,jfif', 'max:20480'],
        ], [
            'proof_photo.required' => 'Lütfen çekilen çiçeğin fotoğrafını seçiniz.',
            'proof_photo.max' => 'Fotoğraf boyutu en fazla 20 MB olabilir.',
            'proof_photo.mimes' => 'Desteklenen fotoğraf formatları: JPG, PNG, WebP, HEIC.',
        ]);

        $path = $imageService->processSingleImage($request->file('proof_photo'), 'proofs');

        $updates = ['proof_photo_path' => $path];
        if (in_array($order->status, [OrderStatus::Pending, OrderStatus::Preparing], true)) {
            $updates['status'] = OrderStatus::Approved;
        }
        $order->update($updates);

        // Otomatik WhatsApp & SMS aktifse müşteriye atölye canlı fotoğrafını / takip linkini gönder
        WhatsAppService::dispatchPhotoNotification($order);
        SmsService::dispatchPhotoNotification($order);

        return back()->with('status', 'Hazırlanan çiçeğin fotoğrafı başarıyla yüklendi.');
    }

    /**
     * ÇİÇEKÇİ 4'LÜ / 8 BÖLMELİ PERFORAJLI A4 BASKI MOTORU:
     * Sol: Zarf İçi Müşteri Çiçek Kartı (85mm x 74.25mm)
     * Sağ: Kurye Dağıtım & Atölye Hazırlık Fişi (125mm x 74.25mm)
     * Sayfada 4 sıra x 2 = 8 bölme (yırtılmış kağıt için slot seçimi destekli)
     */
    public function printA4(Request $request, Order $order): View
    {
        $order->load(['items.product', 'deliveryRegion', 'deliveryTimeSlot']);
        $orders = collect([$order]);
        $isBulk = false;
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return view('admin.orders.print_a4', compact('order', 'orders', 'isBulk', 'settings'));
    }

    /**
     * Seçilen Siparişleri 4'lü Perforajlı A4 Kağıdına Toplu Yazdır
     */
    public function bulkPrint(Request $request): View|RedirectResponse
    {
        $ids = $request->input('order_ids', $request->input('ids', []));
        if (is_string($ids)) {
            $ids = array_filter(explode(',', $ids));
        }

        $orders = Order::with(['items.product', 'deliveryRegion', 'deliveryTimeSlot'])
            ->whereIn('id', $ids)
            ->latest()
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->route('admin.orders.index')->with('error', 'Lütfen yazdırılacak en az bir sipariş seçiniz.');
        }

        $order = $orders->first();
        $isBulk = true;
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return view('admin.orders.print_a4', compact('order', 'orders', 'isBulk', 'settings'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        $orderNumber = $order->order_number;
        $this->deleteOrderSafely($order);

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "#{$orderNumber} numaralı sipariş kalıcı olarak silindi.");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $rawIds = $request->input('order_ids', []);
        $ids = is_string($rawIds) ? explode(',', $rawIds) : (array) $rawIds;
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids))));

        if (empty($cleanIds)) {
            return back()->withErrors(['orders' => 'Silinecek en az bir sipariş seçiniz.']);
        }

        $orders = Order::whereIn('id', $cleanIds)->get();
        foreach ($orders as $order) {
            $this->deleteOrderSafely($order);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('status', $orders->count() . ' adet sipariş kalıcı olarak silindi.');
    }

    private function deleteOrderSafely(Order $order): void
    {
        $proofPath = $order->proof_photo_path;

        DB::transaction(function () use ($order) {
            $order->digitalCard()?->delete();
            $order->items()->delete();
            $order->delete();
        });

        if ($proofPath) {
            $basename = basename(ltrim($proofPath, '/'));
            foreach ([
                public_path("proofs/{$basename}"),
                storage_path("app/public/proofs/{$basename}"),
            ] as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
        }
    }
}
