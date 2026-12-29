<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\DigitalCard;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\PayTRService;
use App\Services\SmsService;
use App\Services\WhatsAppService;
use App\Support\SiparisErisimi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartService $cart, PayTRService $paytr): View|RedirectResponse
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
        $paytrEnabled = ! $paytr->isSimulatedMode();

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
            'cashOnDeliveryEnabled',
            'paytrEnabled'
        ));
    }

    public function store(Request $request, CartService $cart, PayTRService $paytr): RedirectResponse
    {
        if ($cart->isEmpty() || ! $cart->meetsMinOrderAmount()) {
            return redirect()->route('cart.index');
        }

        $requestedDate = $cart->getDeliveryDate();
        $activeSlot = $cart->getSelectedSlot();
        if ($activeSlot && ! $activeSlot->isAvailableForDate($requestedDate)) {
            return redirect()->route('cart.index')
                ->with('status', 'Seçtiğiniz teslimat saat dilimi bugün için dolmuştur. Lütfen yeni bir saat veya tarih seçiniz.');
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
            'digital_card_media_url' => ['nullable', 'string', 'max:500', function (string $alan, mixed $deger, \Closure $hata): void {
                if (DigitalCard::gomulebilirAdres($deger) === null) {
                    $hata('Dijital karta yalnızca YouTube veya Spotify bağlantısı ekleyebilirsiniz.');
                }
            }],
            'terms_accepted' => ['sometimes', 'accepted'],
            'flower_freshness_accepted' => ['sometimes', 'accepted'],
        ], [
            'customer_name.required' => 'Lütfen adınızı ve soyadınızı giriniz.',
            'customer_phone.required' => 'Lütfen telefon numaranızı giriniz.',
            'recipient_name.required' => 'Lütfen çiçeği teslim alacak kişinin adını giriniz.',
            'recipient_phone.required' => 'Lütfen alıcının telefon numarasını giriniz.',
            'delivery_address.required' => 'Lütfen teslimat adresini eksiksiz yazınız.',
            'payment_method.required' => 'Lütfen bir ödeme yöntemi seçiniz.',
        ]);

        $paymentMethod = PaymentMethod::from($validated['payment_method']);
        if ($paymentMethod === PaymentMethod::PayTR && $paytr->isSimulatedMode()) {
            return back()
                ->withInput()
                ->withErrors(['payment_method' => 'Online kredi kartı ödemesi şu an aktif değil. Lütfen Kapıda Ödeme veya Banka Havalesi seçiniz.']);
        }
        $paymentStatus = PaymentStatus::Pending;

        $order = DB::transaction(function () use ($validated, $cart, $paymentMethod, $paymentStatus, $request) {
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

            // QR Dijital Kart Oluşturma (Modül 2 - Feature Flag'li)
            if ($request->boolean('has_digital_card') || $request->filled('digital_card_message')) {
                $digitalMessage = $request->input('digital_card_message') ?: $order->card_note;
                if (! empty($digitalMessage)) {
                    DigitalCard::create([
                        'order_id' => $order->id,
                        'qr_token' => DigitalCard::generateToken(),
                        'sender_name' => $order->is_anonymous ? 'Bir Dostunuz' : ($order->card_sender_name ?: $order->customer_name),
                        'recipient_name' => $order->recipient_name,
                        'title' => 'Sana Özel Bir Çiçek ve Mesaj Var 🌸',
                        'message' => $digitalMessage,
                        'media_url' => $request->input('digital_card_media_url'),
                        'media_type' => $request->input('digital_card_media_url') ? 'video_link' : 'none',
                    ]);
                }
            }

            // Sepeti temizle
            $cart->clear();

            return $order;
        });

        SiparisErisimi::ver($request, $order);

        // PayTR Online Ödeme Yönlendirmesi
        if ($paymentMethod === PaymentMethod::PayTR) {
            return redirect()->route('checkout.paytr.iframe', $order->order_number);
        }

        WhatsAppService::dispatchOrderNotifications($order, false);
        SmsService::dispatchOrderNotifications($order, false);

        return redirect()
            ->route('checkout.success', $order->order_number)
            ->with('status', 'Siparişiniz başarıyla alındı! Çiçeğiniz atölyemizde özenle hazırlanacaktır.');
    }

    public function paytrIframe(Request $request, string $orderNumber, PayTRService $paytr): View|RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items', 'deliveryRegion', 'deliveryTimeSlot'])
            ->firstOrFail();

        if (! SiparisErisimi::var($request, $order)) {
            return redirect()->route('checkout.track', $order->order_number);
        }

        if ($order->payment_status === PaymentStatus::Paid) {
            return redirect()->route('checkout.success', $order->order_number);
        }

        $tokenResult = $paytr->createPaymentToken($order, $request->ip());

        if (! empty($tokenResult['simulated'])) {
            return view('storefront.checkout.paytr', [
                'order' => $order,
                'token' => null,
                'paytrError' => 'Online kredi kartı ödeme altyapısı henüz mağaza bilgileriyle aktifleştirilmemiş.',
            ]);
        }

        return view('storefront.checkout.paytr', [
            'order' => $order,
            'token' => $tokenResult['success'] ? ($tokenResult['token'] ?? null) : null,
            'paytrError' => $tokenResult['success'] ? null : ($tokenResult['error'] ?? 'PayTR güvenli ödeme sayfası yüklenemedi. Lütfen bilgilerinizi kontrol ediniz.'),
        ]);
    }

    public function success(Request $request, string $orderNumber): View|RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items', 'deliveryRegion', 'deliveryTimeSlot'])
            ->firstOrFail();

        if (! SiparisErisimi::var($request, $order)) {
            return redirect()->route('checkout.track', $order->order_number);
        }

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

        $telefon = trim((string) $request->input('phone', ''));

        return view('storefront.checkout.track', [
            'order' => $order,
            'searchedNumber' => $targetNumber,
            'ayrintiGorunur' => $order !== null
                && (SiparisErisimi::var($request, $order) || SiparisErisimi::telefonlaAc($request, $order, $telefon)),
            'telefonHatali' => $telefon !== '',
        ]);
    }

    public function paytrCallback(Request $request, PayTRService $paytr): Response
    {
        if (! $paytr->verifyCallback($request)) {
            return response('FAIL', 400);
        }

        $merchantOid = (string) $request->input('merchant_oid');
        $status = $request->input('status');

        [$order, $yeniOdendi] = DB::transaction(function () use ($merchantOid, $status, $request): array {
            $order = Order::where('order_number', $merchantOid)
                ->orWhereRaw("REPLACE(order_number, '-', '') = ?", [$merchantOid])
                ->lockForUpdate()
                ->first();

            // Ödenmiş siparişi, geç gelen veya yinelenen bir bildirim değiştiremez.
            if (! $order || $order->payment_status === PaymentStatus::Paid) {
                return [$order, false];
            }

            $paidKurus = (int) $request->input('total_amount', 0);
            $expectedKurus = (int) round(((float) $order->total_amount) * 100);
            $odendi = $status === 'success' && $paidKurus >= $expectedKurus;
            $order->update(['payment_status' => $odendi ? PaymentStatus::Paid : PaymentStatus::Failed]);

            return [$order, $odendi];
        });

        if ($yeniOdendi) {
            WhatsAppService::dispatchOrderNotifications($order, true);
            SmsService::dispatchOrderNotifications($order, true);
        }

        return response('OK', 200);
    }

    /**
     * Siparişin Atölye Hazırlık Canlı Fotoğrafını Güvenle Sunar (Symlink & Sunucu Bağımsız)
     */
    public function proofImage(Request $request, string $orderNumber): \Symfony\Component\HttpFoundation\Response
    {
        $order = Order::where('order_number', $orderNumber)->first();
        if ($order && ! SiparisErisimi::var($request, $order)) {
            abort(403);
        }
        if (! $order || ! $order->proof_photo_path) {
            return $this->fallbackFlowerImage($order);
        }

        $rawPath = ltrim($order->proof_photo_path, '/');
        $basename = basename($rawPath);

        $candidates = [
            public_path("proofs/{$basename}"),
            public_path($rawPath),
            public_path("storage/{$rawPath}"),
            public_path("storage/proofs/{$basename}"),
            storage_path("app/public/{$rawPath}"),
            storage_path("app/public/proofs/{$basename}"),
            storage_path("app/{$rawPath}"),
            storage_path("app/proofs/{$basename}"),
        ];

        foreach ($candidates as $filePath) {
            if (file_exists($filePath) && is_file($filePath)) {
                $mime = @mime_content_type($filePath) ?: 'image/webp';
                return response()->file($filePath, [
                    'Content-Type' => $mime,
                    'Cache-Control' => 'private, max-age=31536000',
                ]);
            }
        }

        return $this->fallbackFlowerImage($order);
    }

    private function fallbackFlowerImage(?Order $order): \Symfony\Component\HttpFoundation\Response
    {
        if ($order) {
            $primaryImage = $order->items->first()?->product?->primaryImage();
            if ($primaryImage) {
                $candidates = [
                    public_path('storage/' . $primaryImage->card_path),
                    storage_path('app/public/' . $primaryImage->card_path),
                    public_path($primaryImage->card_path),
                ];
                foreach ($candidates as $cand) {
                    if (file_exists($cand) && is_file($cand)) {
                        return response()->file($cand, [
                            'Content-Type' => @mime_content_type($cand) ?: 'image/webp',
                            'Cache-Control' => 'public, max-age=86400',
                        ]);
                    }
                }
            }
        }

        $logo = public_path('images/logo.png');
        if (file_exists($logo)) {
            return response()->file($logo, ['Content-Type' => 'image/png']);
        }

        abort(404);
    }

    /**
     * Müşteri Çiçek Fotoğrafı ve Bilgilendirme Ekranı
     */
    public function photoApproval(Request $request, string $orderNumber): View|RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product', 'deliveryRegion', 'deliveryTimeSlot'])
            ->firstOrFail();

        if (! SiparisErisimi::var($request, $order)) {
            return redirect()->route('checkout.track', $order->order_number);
        }

        return view('storefront.checkout.photo_approval', [
            'order' => $order,
        ]);
    }

    /**
     * Müşteri Çiçeği Onaylar veya Düzeltme Talebi İletir
     */
    public function processPhotoApproval(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        abort_unless(SiparisErisimi::var($request, $order), 403);
        abort_unless($order->status === OrderStatus::PhotoReview, 409, 'Bu siparişin fotoğraf onayı tamamlandı.');

        $action = $request->input('action');

        if ($action === 'approve') {
            $order->update([
                'status' => OrderStatus::Approved,
                'photo_approved_at' => now(),
                'customer_revision_note' => null,
            ]);

            return back()->with('approval_status', 'Çiçeğinizi onayladığınız için çok teşekkür ederiz! Buketiniz atölyemizden kuryemize teslim edilecek ve en taze haliyle alıcısına ulaştırılacaktır.');
        }

        if ($action === 'revise') {
            $validated = $request->validate([
                'revision_note' => ['required', 'string', 'max:500'],
            ], [
                'revision_note.required' => 'Lütfen çiçek üzerindeki düzeltme veya isteğinizi belirtiniz.',
            ]);

            $note = trim($validated['revision_note']);
            $updatedWorkshopNotes = ($order->workshop_notes ? $order->workshop_notes . "\n" : '') . '[MÜŞTERİ NOTU ' . now()->format('H:i') . ']: ' . $note;

            $order->update([
                'status' => OrderStatus::Preparing,
                'customer_revision_note' => $note,
                'workshop_notes' => $updatedWorkshopNotes,
            ]);

            return back()->with('revision_status', 'Düzenleme talebiniz atölye ustamıza anında iletildi. Çiçeğiniz üzerinde gerekli düzenlemeler yapıldıktan sonra güncel fotoğraf yeniden tarafınıza sunulacaktır.');
        }

        return back();
    }
}
