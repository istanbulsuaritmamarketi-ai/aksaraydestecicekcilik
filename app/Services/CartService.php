<?php

namespace App\Services;

use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;

class CartService
{
    public const SESSION_ITEMS = 'cart.items';
    public const SESSION_DELIVERY = 'cart.delivery';
    public const SESSION_NOTE = 'cart.note';

    /**
     * @return array<string, array<string, mixed>>
     */
    public function getItems(): array
    {
        return Session::get(self::SESSION_ITEMS, []);
    }

    public function getCount(): int
    {
        $items = $this->getItems();
        $count = 0;
        foreach ($items as $item) {
            $count += (int) ($item['quantity'] ?? 1);
        }

        return $count;
    }

    public function isEmpty(): bool
    {
        return empty($this->getItems());
    }

    public function getSubtotal(): float
    {
        $subtotal = 0.00;
        foreach ($this->getItems() as $item) {
            $subtotal += ((float) $item['price']) * ((int) $item['quantity']);
        }

        return round($subtotal, 2);
    }

    public function getDeliveryDate(): string
    {
        $today = Carbon::today();
        $saved = Session::get(self::SESSION_DELIVERY . '.date');

        if ($saved && Carbon::canBeCreatedFromFormat($saved, 'Y-m-d')) {
            $date = Carbon::parse($saved)->startOfDay();
            if ($date->gt($today)) {
                return $date->format('Y-m-d');
            }
            if ($date->isSameDay($today) && $this->hasAvailableSlotsForDate($today->format('Y-m-d'))) {
                return $today->format('Y-m-d');
            }
        }

        // Bugün için uygun saat dilimi kalmadıysa otomatik yarına geçir
        if ($this->hasAvailableSlotsForDate($today->format('Y-m-d'))) {
            return $today->format('Y-m-d');
        }

        $tomorrow = Carbon::tomorrow()->format('Y-m-d');
        Session::put(self::SESSION_DELIVERY . '.date', $tomorrow);

        return $tomorrow;
    }

    public function hasAvailableSlotsForDate(string $date): bool
    {
        return DeliveryTimeSlot::active()
            ->get()
            ->contains(fn (DeliveryTimeSlot $slot) => $slot->isAvailableForDate($date));
    }

    public function getSelectedRegionId(): ?int
    {
        $regionId = Session::get(self::SESSION_DELIVERY . '.region_id');

        return $regionId ? (int) $regionId : null;
    }

    public function getSelectedRegion(): ?DeliveryRegion
    {
        $id = $this->getSelectedRegionId();
        if ($id) {
            return DeliveryRegion::where('id', $id)->where('is_active', true)->first();
        }

        // Aksaray Merkez varsayılan (en düşük ücretli / 0 TL olan ilk aktif bölge)
        $default = DeliveryRegion::where('is_active', true)->orderBy('sort_order')->first();
        if ($default) {
            Session::put(self::SESSION_DELIVERY . '.region_id', $default->id);
            return $default;
        }

        return null;
    }

    public function getDeliveryFee(): float
    {
        $region = $this->getSelectedRegion();

        return $region ? (float) $region->fee : 0.00;
    }

    public function getSelectedSlotId(): ?int
    {
        $slotId = Session::get(self::SESSION_DELIVERY . '.slot_id');

        return $slotId ? (int) $slotId : null;
    }

    public function getSelectedSlot(): ?DeliveryTimeSlot
    {
        $deliveryDate = $this->getDeliveryDate();
        $id = $this->getSelectedSlotId();

        if ($id) {
            $savedSlot = DeliveryTimeSlot::where('id', $id)->where('is_active', true)->first();
            if ($savedSlot && $savedSlot->isAvailableForDate($deliveryDate)) {
                return $savedSlot;
            }
        }

        // Seçili gün için hâlâ geçerli olan ilk aktif saat dilimini seç
        $firstAvailable = DeliveryTimeSlot::active()
            ->get()
            ->first(fn (DeliveryTimeSlot $slot) => $slot->isAvailableForDate($deliveryDate));

        if ($firstAvailable) {
            Session::put(self::SESSION_DELIVERY . '.slot_id', $firstAvailable->id);
            return $firstAvailable;
        }

        return null;
    }

    public function getTimeSlotFee(): float
    {
        $slot = $this->getSelectedSlot();

        return $slot ? (float) $slot->extra_fee : 0.00;
    }

    public function getTotal(): float
    {
        return round($this->getSubtotal() + $this->getDeliveryFee() + $this->getTimeSlotFee(), 2);
    }

    public function getMinOrderAmount(): float
    {
        return (float) Setting::getValue('min_order_amount', '250.00');
    }

    public function meetsMinOrderAmount(): bool
    {
        return $this->getSubtotal() >= $this->getMinOrderAmount();
    }

    public function getCardNote(): ?string
    {
        return Session::get(self::SESSION_NOTE . '.content');
    }

    public function getSenderName(): ?string
    {
        return Session::get(self::SESSION_NOTE . '.sender_name');
    }

    public function isAnonymous(): bool
    {
        return (bool) Session::get(self::SESSION_NOTE . '.is_anonymous', false);
    }

    public function add(Product $product, ?ProductVariant $variant = null, int $quantity = 1): string
    {
        $quantity = max(1, min(99, $quantity));
        $cartKey = $variant ? "{$product->id}_{$variant->id}" : (string) $product->id;

        $items = $this->getItems();

        $price = (float) $product->effective_price;
        if ($variant) {
            $price += (float) $variant->price_difference;
        }

        if (isset($items[$cartKey])) {
            $items[$cartKey]['quantity'] += $quantity;
        } else {
            $items[$cartKey] = [
                'cart_key' => $cartKey,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'name' => $product->name,
                'variant_name' => $variant?->name,
                'slug' => $product->slug,
                'price' => round($price, 2),
                'quantity' => $quantity,
                'image_url' => $product->image_url,
                'category_name' => $product->category?->name ?? 'Çiçek',
            ];
        }

        Session::put(self::SESSION_ITEMS, $items);

        return $cartKey;
    }

    public function updateQuantity(string $cartKey, int $quantity): void
    {
        $items = $this->getItems();
        if (! isset($items[$cartKey])) {
            return;
        }

        if ($quantity <= 0) {
            unset($items[$cartKey]);
        } else {
            $items[$cartKey]['quantity'] = min(99, $quantity);
        }

        Session::put(self::SESSION_ITEMS, $items);
    }

    public function remove(string $cartKey): void
    {
        $items = $this->getItems();
        unset($items[$cartKey]);
        Session::put(self::SESSION_ITEMS, $items);
    }

    public function clear(): void
    {
        Session::forget([
            self::SESSION_ITEMS,
            self::SESSION_DELIVERY,
            self::SESSION_NOTE,
        ]);
    }

    public function setDeliveryInfo(?string $date, ?int $regionId, ?int $slotId): void
    {
        if ($date && Carbon::canBeCreatedFromFormat($date, 'Y-m-d')) {
            $parsed = Carbon::parse($date)->startOfDay();
            if ($parsed->gte(Carbon::today())) {
                Session::put(self::SESSION_DELIVERY . '.date', $parsed->format('Y-m-d'));
            }
        }

        if ($regionId) {
            Session::put(self::SESSION_DELIVERY . '.region_id', $regionId);
        }

        if ($slotId) {
            $targetDate = $this->getDeliveryDate();
            $slot = DeliveryTimeSlot::where('id', $slotId)->where('is_active', true)->first();
            if ($slot && $slot->isAvailableForDate($targetDate)) {
                Session::put(self::SESSION_DELIVERY . '.slot_id', $slot->id);
            } else {
                Session::forget(self::SESSION_DELIVERY . '.slot_id');
            }
        }
    }

    public function setCardNote(?string $content, ?string $senderName = null, bool $isAnonymous = false): void
    {
        Session::put(self::SESSION_NOTE, [
            'content' => $content ? trim($content) : null,
            'sender_name' => $senderName ? trim($senderName) : null,
            'is_anonymous' => $isAnonymous,
        ]);
    }
}
