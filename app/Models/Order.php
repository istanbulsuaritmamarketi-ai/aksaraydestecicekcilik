<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'recipient_name',
        'recipient_phone',
        'delivery_city',
        'delivery_district',
        'delivery_address',
        'delivery_building_no',
        'delivery_notes',
        'delivery_date',
        'delivery_time_slot',
        'delivery_region_id',
        'delivery_time_slot_id',
        'card_note',
        'card_sender_name',
        'is_anonymous',
        'payment_method',
        'payment_status',
        'subtotal',
        'delivery_fee',
        'slot_fee',
        'total_amount',
        'status',
        'proof_photo_path',
        'approval_token',
        'customer_revision_note',
        'photo_approved_at',
        'workshop_notes',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'is_anonymous' => 'boolean',
            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'slot_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'photo_approved_at' => 'datetime',
        ];
    }

    public static function generateOrderNumber(): string
    {
        $date = Carbon::now()->format('Ymd');
        $random = strtoupper(Str::random(4));

        return "DST-{$date}-{$random}";
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function digitalCard(): HasOne
    {
        return $this->hasOne(DigitalCard::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryRegion(): BelongsTo
    {
        return $this->belongsTo(DeliveryRegion::class);
    }

    public function deliveryTimeSlot(): BelongsTo
    {
        return $this->belongsTo(DeliveryTimeSlot::class);
    }

    public function canTransitionTo(OrderStatus $newStatus): bool
    {
        return in_array($newStatus, $this->status->allowedTransitions(), true);
    }

    public function getDisplaySenderNameAttribute(): string
    {
        if ($this->is_anonymous) {
            return 'İsimsiz Gönderici (Gizli)';
        }

        return $this->card_sender_name ?: $this->customer_name;
    }

    public function getFormattedTotalAttribute(): string
    {
        return number_format((float) $this->total_amount, 2, ',', '.') . ' ₺';
    }

    public function getWhatsAppShareUrlAttribute(): string
    {
        $phone = preg_replace('/\D/', '', Setting::getValue('whatsapp_number', '905412158412'));
        $msg = "🌸 *YENİ SİPARİŞ ONAYI* - *{$this->order_number}*\n"
            . "--------------------------------\n"
            . "👤 *Sipariş Veren:* {$this->customer_name} ({$this->customer_phone})\n"
            . "🎁 *Alıcı:* {$this->recipient_name} ({$this->recipient_phone})\n"
            . "📍 *Adres:* {$this->delivery_district} / {$this->delivery_city}\n"
            . "{$this->delivery_address}\n"
            . "📅 *Tarih & Saat:* " . Carbon::parse($this->delivery_date)->format('d.m.Y') . " ({$this->delivery_time_slot})\n"
            . "💌 *Kart Notu:* " . ($this->card_note ? "\"{$this->card_note}\"" : "Not eklenmedi") . "\n"
            . "✍️ *Karttaki İsim:* {$this->display_sender_name}\n"
            . "💳 *Ödeme:* {$this->payment_method->label()} (" . ($this->payment_status === PaymentStatus::Paid ? 'ÖDENDİ' : 'ÖDEME BEKLİYOR') . ")\n"
            . "💰 *Toplam:* {$this->formatted_total}\n"
            . "--------------------------------\n"
            . "Siparişimin hazırlık durumunu onaylamanızı rica ederim.";

        return "https://wa.me/{$phone}?text=" . urlencode($msg);
    }

    public function getProofPhotoUrlAttribute(): ?string
    {
        if (! $this->proof_photo_path) {
            return null;
        }

        if (str_starts_with($this->proof_photo_path, 'http://') || str_starts_with($this->proof_photo_path, 'https://')) {
            return $this->proof_photo_path;
        }

        if (str_starts_with($this->proof_photo_path, 'storage/')) {
            return asset($this->proof_photo_path);
        }

        return asset('storage/' . ltrim($this->proof_photo_path, '/'));
    }

    public function ensureApprovalToken(): string
    {
        if (! $this->approval_token) {
            $this->approval_token = Str::random(32);
            $this->saveQuietly();
        }

        return $this->approval_token;
    }

    public function getPhotoApprovalUrlAttribute(): string
    {
        return route('checkout.approval', [
            'orderNumber' => $this->order_number,
            'token' => $this->ensureApprovalToken(),
        ]);
    }

    public function getCustomerWhatsAppPhotoApprovalUrlAttribute(): string
    {
        $cleanPhone = preg_replace('/\D/', '', $this->customer_phone);
        if (! str_starts_with($cleanPhone, '90') && strlen($cleanPhone) === 10) {
            $cleanPhone = '90' . $cleanPhone;
        }

        $link = $this->photo_approval_url;
        $msg = "🌸 Merhaba Sayın {$this->customer_name},\n\n"
            . "Deste Çiçekçilik atölyemizde #{$this->order_number} numaralı çiçeğinizi taptaze hazırladık!\n\n"
            . "Çiçeğinizin canlı atölye fotoğrafını incelemek için:\n"
            . "👉 {$link}\n\n"
            . "Çiçeğiniz kuryemize teslim edilmiş olup adresinize doğru yola çıkmaktadır. Bizi tercih ettiğiniz için teşekkür ederiz 🌸";

        return "https://wa.me/{$cleanPhone}?text=" . urlencode($msg);
    }

    public function scopeActiveOrders(Builder $query): Builder
    {
        return $query->whereNotIn('status', [OrderStatus::Delivered, OrderStatus::Cancelled]);
    }
}
