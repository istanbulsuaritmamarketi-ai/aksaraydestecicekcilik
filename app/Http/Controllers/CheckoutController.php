<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\PayTRService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartService $cart): View|RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Sipariş verebilmek için önce sepetinize çiçek eklemelisiniz.');
        }

        if (! $cart->meetsMinOrderAmount()) {
            return redirect()->route('cart.index')->with('status', 'Sepetiniz minimum sipariş tutarı olan ' . number_format($cart->getMinOrderAmount(), 0, ',', '.') . ' ₺ altında.');
        }

        $items = $cart->getItems();
        $subtotal = $cart->getSubtotal();
        $deliveryFee = $cart->getDeliveryFee();
        $slotFee = $cart->getTimeSlotFee();
        $total = $cart->getTotal();
        $deliveryDate = $cart->getDeliveryDate();
        $selectedRegion = $cart->getSelectedRegion();
        $selectedSlot = $cart->getSelectedSlot();
        $cardNote = $cart->getCardNote();
        $senderName = $cart->getSenderName();
        $isAnonymous = $cart->isAnonymous();

        $cashOnDeliveryEnabled = (Setting::getValue('cash_on_delivery_enabled', '1') === '1');

        return view('storefront.checkout.index', compact(
            'items',
            'subtotal',
            'deliveryFee',
            'slotFee',
            'total',
            'deliveryDate',
            'selectedRegion',
            'selectedSlot',
            'cardNote',
            'senderName',
            'isAnonymous',
            'cashOnDeliveryEnabled'
        ));
    }

    public function store(Request $request, CartService $cart, PayTRService $paytr): RedirectResponse
    {
        if ($cart->isEmpty() || ! $cart->meetsMinOrderAmount()) {
            return redirect()->route('cart.index');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'delivery_district' => ['required', 'string', 'max:100'],
            'delivery_address' => ['required', 'string'],
            'delivery_building_no' => ['nullable', 'string', 'max:40'],
            'delivery_notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cash_on_delivery,bank_transfer,paytr'],
        ], [
            'customer_name.required' => 'Lütfen adınızı ve soyadınızı giriniz.',
            'customer_phone.required' => 'Lütfen telefon numaranızı giriniz.',
            'recipient_name.required' => 'Lütfen çiçeği teslim alacak kişinin adını giriniz.',
            'recipient_phone.required' => 'Lütfen alıcının telefon numarasını giriniz.',
            'delivery_address.required' => 'Lütfen teslimat adresini eksiksiz yazınız.',
            'payment_method.required' => 'Lütfen bir ödeme yöntemi seçiniz.',
        ]);

        $paymentMethod = PaymentMethod::from($validated['payment_method']);
        $paymentStatus = PaymentStatus::Pending;

        $order = DB::transaction(function () use ($validated, $cart, $paymentMethod, $paymentStatus) {
            $region = $cart->getSelectedRegion();
            $slot = $cart->getSelectedSlot();

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'] ?? null,
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'delivery_city' => 'Aksaray',
                'delivery_district' => $validated['delivery_district'],
                'delivery_address' => $validated['delivery_address'],
                'delivery_building_no' => $validated['delivery_building_no'] ?? null,
                'delivery_notes' => $validated['delivery_notes'] ?? null,
                'delivery_date' => $cart->getDeliveryDate(),
                'delivery_time_slot' => $slot ? "{$slot->title} ({$slot->start_time} - {$slot->end_time})" : 'Standart Teslimat',
                'delivery_region_id' => $region?->id,
                'delivery_time_slot_id' => $slot?->id,
                'card_note' => $cart->getCardNote(),
                'card_sender_name' => $cart->getSenderName(),
                'is_anonymous' => $cart->isAnonymous(),
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'subtotal' => $cart->getSubtotal(),
                'delivery_fee' => $cart->getDeliveryFee(),
                'slot_fee' => $cart->getTimeSlotFee(),
                'total_amount' => $cart->getTotal(),
                'status' => OrderStatus::Pending,
            ]);

            foreach ($cart->getItems() as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? null,
                    'variant_id' => $item['variant_id'] ?? null,
                    'product_name' => $item['name'],
                    'variant_name' => $item['variant_name'] ?? null,
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $item['price'] * $item['quantity'],
                    'product_image_url' => $item['image_url'] ?? null,
                ]);
            }

            // Sepeti temizle
            $cart->clear();

            return $order;
        });

        // PayTR online ödeme simülasyonu / token kontrolü
        if ($paymentMethod === PaymentMethod::PayTR && $paytr->isTestMode()) {
            $order->update(['payment_status' => PaymentStatus::Paid]);
        }

        return redirect()
            ->route('checkout.success', $order->order_number)
            ->with('status', 'Siparişiniz başarıyla alındı! Çiçeğiniz atölyemizde özenle hazırlanacaktır.');
    }

    public function success(string $orderNumber): View
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items', 'deliveryRegion', 'deliveryTimeSlot'])
            ->firstOrFail();

        return view('storefront.checkout.success', compact('order'));
    }

    public function track(Request $request, ?string $orderNumber = null): View
    {
        $targetNumber = trim((string) ($orderNumber ?: $request->input('order_number', '')));
        $order = null;

        if ($targetNumber !== '') {
            $order = Order::where('order_number', $targetNumber)
                ->with(['items', 'deliveryRegion', 'deliveryTimeSlot'])
                ->first();
        }

        return view('storefront.checkout.track', [
            'order' => $order,
            'searchedNumber' => $targetNumber,
        ]);
    }

    public function paytrCallback(Request $request, PayTRService $paytr): Response
    {
        if (! $paytr->verifyCallback($request)) {
            return response('FAIL', 400);
        }

        $orderNumber = $request->input('merchant_oid');
        $status = $request->input('status');

        $order = Order::where('order_number', $orderNumber)->first();
        if ($order) {
            if ($status === 'success') {
                $order->update(['payment_status' => PaymentStatus::Paid]);
            } else {
                $order->update(['payment_status' => PaymentStatus::Failed]);
            }
        }

        return response('OK', 200);
    }
}
