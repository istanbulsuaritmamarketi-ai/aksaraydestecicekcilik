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
use App\Services\WhatsAppService;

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
        $random = strtoupper(Str::random(8));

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
        $msg = "*YENİ SİPARİŞ* - *#{$this->order_number}*\n"
            . "--------------------------------\n"
            . "*Sipariş Veren:* {$this->customer_name} ({$this->customer_phone})\n"
            . "*Alıcı:* {$this->recipient_name} ({$this->recipient_phone})\n"
            . "*Adres:* {$this->delivery_district} / {$this->delivery_city}\n"
            . "{$this->delivery_address}\n"
            . "*Tarih & Saat:* " . Carbon::parse($this->delivery_date)->format('d.m.Y') . " ({$this->delivery_time_slot})\n"
            . "*Kart Notu:* " . ($this->card_note ? "\"{$this->card_note}\"" : "Not eklenmedi") . "\n"
            . "*Karttaki İsim:* {$this->display_sender_name}\n"
            . "*Ödeme:* {$this->payment_method->label()} (" . ($this->payment_status === PaymentStatus::Paid ? 'ÖDENDİ' : 'ÖDEME BEKLİYOR') . ")\n"
            . "*Toplam:* {$this->formatted_total}\n"
            . "--------------------------------\n"
            . "Siparişimin hazırlık durumunu teyit etmenizi rica ederim.";

        return WhatsAppService::buildWaMeUrl($phone, $msg);
    }

    public function getProofPhotoUrlAttribute(): ?string
    {
        if (! $this->proof_photo_path) {
            return null;
        }

        if (str_starts_with($this->proof_photo_path, 'http://') || str_starts_with($this->proof_photo_path, 'https://')) {
            return $this->proof_photo_path;
        }

        // Güvenli ve doğrudan sunulan sipariş görsel rotası (symlink veya cPanel izinlerinden etkilenmez)
        return route('order.proof_image', ['orderNumber' => $this->order_number, 't' => $this->ensureApprovalToken()]);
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
        // Onay mekanizması yerine doğrudan canlı sipariş takip sayfasına yönlendirilir
        return $this->takip_url;
    }

    /** Müşteriye gönderilen, siparişin ayrıntılarını açan takip bağlantısı. */
    public function getTakipUrlAttribute(): string
    {
        return route('checkout.track', ['orderNumber' => $this->order_number, 't' => $this->ensureApprovalToken()]);
    }

    public function getCustomerWhatsAppPhotoApprovalUrlAttribute(): string
    {
        return WhatsAppService::getPhotoPreparedWaUrl($this);
    }

    public function getWhatsappPhotoMessageUrlAttribute(): string
    {
        return WhatsAppService::getPhotoPreparedWaUrl($this);
    }

    public function getWhatsappCourierMessageUrlAttribute(): string
    {
        return WhatsAppService::getOnDeliveryWaUrl($this);
    }

    public function getWhatsappDeliveredMessageUrlAttribute(): string
    {
        return WhatsAppService::getDeliveredWaUrl($this);
    }

    public function getWhatsappPhotoMessageTextAttribute(): string
    {
        return WhatsAppService::formatPhotoPreparedMessage($this);
    }

    public function getWhatsappCourierMessageTextAttribute(): string
    {
        return WhatsAppService::formatOnDeliveryMessage($this);
    }

    public function getWhatsappDeliveredMessageTextAttribute(): string
    {
        return WhatsAppService::formatDeliveredMessage($this);
    }

    public function scopeActiveOrders(Builder $query): Builder
    {
        return $query->whereNotIn('status', [OrderStatus::Delivered, OrderStatus::Cancelled]);
    }

    /**
     * Ödemesi tamamlanmamış veya başarısız olmuş PayTR kart siparişlerini atölye sırasından gizler.
     */
    public function scopeReadyForWorkshop(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('payment_method', '!=', PaymentMethod::PayTR)
                ->orWhere('payment_status', PaymentStatus::Paid);
        });
    }
}
