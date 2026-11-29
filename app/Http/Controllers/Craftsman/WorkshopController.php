<?php

namespace App\Http\Controllers\Craftsman;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ImageService;
use App\Services\SmsService;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->input('status');

        $query = Order::with(['items.product', 'deliveryRegion', 'deliveryTimeSlot'])
            ->readyForWorkshop()
            ->whereNotIn('status', [OrderStatus::Delivered, OrderStatus::Cancelled]);

        if ($statusFilter && $enumStatus = OrderStatus::tryFrom($statusFilter)) {
            $query->where('status', $enumStatus);
        }

        // Sıralama: Önce bugünün ve acil siparişler, ardından oluşturulma tarihi
        $orders = $query->orderBy('delivery_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Sekme sayaçları
        $allCount = Order::activeOrders()->readyForWorkshop()->count();
        $pendingCount = Order::readyForWorkshop()->where('status', OrderStatus::Pending)->count();
        $preparingCount = Order::readyForWorkshop()->where('status', OrderStatus::Preparing)->count();
        $photoReviewCount = Order::readyForWorkshop()->where('status', OrderStatus::PhotoReview)->count();
        $approvedCount = Order::readyForWorkshop()->where('status', OrderStatus::Approved)->count();
        $onDeliveryCount = Order::readyForWorkshop()->where('status', OrderStatus::OnDelivery)->count();

        $latestId = Order::readyForWorkshop()->max('id') ?? 0;

        return view('craftsman.index', compact(
            'orders',
            'statusFilter',
            'allCount',
            'pendingCount',
            'preparingCount',
            'photoReviewCount',
            'approvedCount',
            'onDeliveryCount',
            'latestId'
        ));
    }

    /**
     * KDS Tablet Canlı Polling & Yeni Sipariş Kontrol Endpoint'i
     */
    public function poll(Request $request): JsonResponse
    {
        $lastId = (int) $request->input('last_id', 0);

        $newOrders = Order::where('id', '>', $lastId)
            ->readyForWorkshop()
            ->whereNotIn('status', [OrderStatus::Delivered, OrderStatus::Cancelled])
            ->latest('id')
            ->get();

        $latestOrder = $newOrders->first();

        return response()->json([
            'has_new' => $newOrders->isNotEmpty(),
            'new_count' => $newOrders->count(),
            'latest_id' => $latestOrder?->id ?? $lastId,
            'latest_order_number' => $latestOrder?->order_number,
            'latest_time_slot' => $latestOrder?->delivery_time_slot,
            'counts' => [
                'pending' => Order::where('status', OrderStatus::Pending)->count(),
                'preparing' => Order::where('status', OrderStatus::Preparing)->count(),
                'photo_review' => Order::where('status', OrderStatus::PhotoReview)->count(),
                'approved' => Order::where('status', OrderStatus::Approved)->count(),
                'on_delivery' => Order::where('status', OrderStatus::OnDelivery)->count(),
            ],
        ]);
    }

    /**
     * Usta Çiçeği Hazırlamaya Başlar
     */
    public function startPreparing(Order $order): RedirectResponse
    {
        if ($order->status === OrderStatus::Pending) {
            $order->update(['status' => OrderStatus::Preparing]);
        }

        return back()->with('status', "#{$order->order_number} hazırlanıyor durumuna alındı.");
    }

    /**
     * Usta Hazırlanan Çiçeğin Fotoğrafını Çeker / Yükler (Müşteri Onayına Çıkar)
     */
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

        $order->update([
            'proof_photo_path' => $path,
            'status' => OrderStatus::Approved,
            'customer_revision_note' => null,
        ]);

        // Otomatik WhatsApp & SMS aktifse müşteriye anında bildirim gönder
        WhatsAppService::dispatchPhotoNotification($order);
        SmsService::dispatchPhotoNotification($order);

        return back()->with('status', "#{$order->order_number} için çiçek fotoğrafı kaydedildi ve hazırlandı.");
    }

    /**
     * Çiçek Kuryeye Teslim Edilir
     */
    public function dispatchToCourier(Order $order): RedirectResponse
    {
        if (in_array($order->status, [OrderStatus::Approved, OrderStatus::PhotoReview, OrderStatus::Preparing], true)) {
            $order->update(['status' => OrderStatus::OnDelivery]);

            // Otomatik WhatsApp & SMS aktifse kuryeye verildi bildirimi gönder
            WhatsAppService::dispatchOnDeliveryNotification($order);
            SmsService::dispatchOnDeliveryNotification($order);
        }

        return back()->with('status', "#{$order->order_number} kuryeye teslim edildi ve dağıtıma çıktı.");
    }

    /**
     * Kurye çiçeği alıcıya ulaştırdığında siparişi 'Teslim Edildi' olarak tamamlar
     */
    public function markDelivered(Order $order): RedirectResponse
    {
        if (in_array($order->status, [OrderStatus::OnDelivery, OrderStatus::Approved, OrderStatus::PhotoReview, OrderStatus::Preparing], true)) {
            $order->update([
                'status' => OrderStatus::Delivered,
                'delivered_at' => now(),
            ]);

            // Otomatik WhatsApp & SMS aktifse teslimat bildirimini müşteriye gönder
            $autoResult = WhatsAppService::dispatchDeliveredNotification($order);
            SmsService::dispatchDeliveredNotification($order);

            if (! ($autoResult['success'] ?? false)) {
                return back()
                    ->with('status', "#{$order->order_number} başarıyla teslim edildi olarak tamamlandı.")
                    ->with('whatsapp_delivered_url', $order->whatsapp_delivered_message_url);
            }
        }

        return back()->with('status', "#{$order->order_number} başarıyla teslim edildi olarak tamamlandı.");
    }
}
