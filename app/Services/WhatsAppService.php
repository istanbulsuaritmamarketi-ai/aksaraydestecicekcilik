<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Müşteri telefonunu uluslararası formata (905xxxxxxxxx) temizler.
     */
    public static function sanitizePhone(?string $phone): string
    {
        $clean = preg_replace('/\D/', '', (string) $phone);

        if (str_starts_with($clean, '0')) {
            $clean = substr($clean, 1);
        }

        if (! str_starts_with($clean, '90') && strlen($clean) === 10) {
            $clean = '90' . $clean;
        }

        return $clean;
    }

    /**
     * Sipariş için Canlı Takip Bağlantısını Üretir.
     */
    public static function getTrackingUrl(Order $order): string
    {
        return route('checkout.track', $order->order_number);
    }

    /**
     * Alıcı bilgisini tespit eder (siparişi verenle alıcı farklı mı).
     */
    protected static function getRecipientClause(Order $order): string
    {
        $customer = trim((string) $order->customer_name);
        $recipient = trim((string) $order->recipient_name);

        if ($recipient !== '' && mb_strtolower($recipient) !== mb_strtolower($customer)) {
            return "Sayın {$recipient} adına";
        }

        return "teslimat adresinize doğru";
    }

    /**
     * 1. ŞABLON: Çiçek Hazırlandı & Canlı Atölye Fotoğrafı Bildirimi
     */
    public static function formatPhotoPreparedMessage(Order $order): string
    {
        $trackUrl = self::getTrackingUrl($order);
        $customer = trim((string) $order->customer_name) ?: 'Değerli Müşterimiz';
        $recipientClause = self::getRecipientClause($order);
        $siteName = Setting::getValue('site_name', 'Deste Çiçekçilik');
        $city = Setting::getValue('city', 'Aksaray');

        return "Merhaba Sayın {$customer},\n\n"
            . "{$siteName} atölyemizde #{$order->order_number} numaralı siparişiniz özenle hazırlandı.\n\n"
            . "Çiçeğinizin canlı atölye fotoğrafını ve sipariş detaylarını incelemek için:\n"
            . "{$trackUrl}\n\n"
            . "Siparişiniz {$recipientClause} teslim edilmek üzere kuryemize teslim edilecektir.\n\n"
            . "Bizi tercih ettiğiniz için teşekkür ederiz.\n"
            . "{$siteName} - {$city}";
    }

    /**
     * 2. ŞABLON: Kuryeye Verildi / Yola Çıktı Bildirimi
     */
    public static function formatOnDeliveryMessage(Order $order): string
    {
        $trackUrl = self::getTrackingUrl($order);
        $customer = trim((string) $order->customer_name) ?: 'Değerli Müşterimiz';
        $recipientClause = self::getRecipientClause($order);
        $siteName = Setting::getValue('site_name', 'Deste Çiçekçilik');
        $city = Setting::getValue('city', 'Aksaray');

        return "Merhaba Sayın {$customer},\n\n"
            . "#{$order->order_number} numaralı siparişiniz kuryemiz tarafından teslim alınmış olup, {$recipientClause} yola çıkmıştır.\n\n"
            . "Canlı kurye ve sipariş takibi için:\n"
            . "{$trackUrl}\n\n"
            . "Teslimat tamamlandığında tarafınıza yeniden bilgi verilecektir.\n"
            . "{$siteName} - {$city}";
    }

    /**
     * 3. ŞABLON: Sipariş Teslim Edildi Bildirimi
     */
    public static function formatDeliveredMessage(Order $order): string
    {
        $customer = trim((string) $order->customer_name) ?: 'Değerli Müşterimiz';
        $recipient = trim((string) $order->recipient_name);
        $siteName = Setting::getValue('site_name', 'Deste Çiçekçilik');
        $city = Setting::getValue('city', 'Aksaray');
        $recipientText = ($recipient !== '' && mb_strtolower($recipient) !== mb_strtolower($customer))
            ? "Sayın {$recipient} kişisine"
            : "adresinize";

        return "Merhaba Sayın {$customer},\n\n"
            . "#{$order->order_number} numaralı siparişiniz {$recipientText} başarıyla teslim edilmiştir.\n\n"
            . "Sevdiklerinizin gününü güzelleştirebildiysek ne mutlu bize.\n\n"
            . "{$siteName} ({$city}) olarak bizi tercih ettiğiniz için teşekkür eder, keyifli günler dileriz.";
    }

    /**
     * 4. ŞABLON: Sipariş Alındı / PayTR Ödeme Teyit Bildirimi (Müşteriye)
     */
    public static function formatOrderCreatedMessage(Order $order, bool $paidViaCard = false): string
    {
        $trackUrl = self::getTrackingUrl($order);
        $customer = trim((string) $order->customer_name) ?: 'Değerli Müşterimiz';
        $recipientClause = self::getRecipientClause($order);
        $siteName = Setting::getValue('site_name', 'Deste Çiçekçilik');
        $city = Setting::getValue('city', 'Aksaray');

        $paymentNote = $paidViaCard
            ? "Ödemeniz başarıyla onaylanmıştır. "
            : "";

        return "Merhaba Sayın {$customer},\n\n"
            . "#{$order->order_number} numaralı çiçek siparişiniz başarıyla alınmıştır. {$paymentNote}Siparişiniz taze çiçeklerle hazırlanıp {$recipientClause} ulaştırılacaktır.\n\n"
            . "Canlı sipariş takibi: {$trackUrl}\n\n"
            . "{$siteName} - {$city}";
    }

    /**
     * 5. ŞABLON: Yeni Sipariş Geldi Bildirimi (Dükkân / Usta Hattına)
     */
    public static function formatAdminNewOrderMessage(Order $order): string
    {
        $paymentStatusText = $order->payment_status?->value === 'paid' ? 'ÖDENDİ (Kart)' : ($order->payment_method?->label() ?? 'Bekliyor');
        $date = $order->delivery_date ? $order->delivery_date->format('d.m.Y') : '-';
        $kdsUrl = route('craftsman.index');

        return "*YENİ SİPARİŞ* - *#{$order->order_number}*\n"
            . "Müşteri: {$order->customer_name} ({$order->customer_phone})\n"
            . "Alıcı: {$order->recipient_name} ({$order->delivery_district})\n"
            . "Teslimat: {$date} | {$order->delivery_time_slot}\n"
            . "Tutar: {$order->formatted_total} ({$paymentStatusText})\n"
            . "Atölye KDS: {$kdsUrl}";
    }

    /**
     * wa.me tek tıkla doğrudan WhatsApp Web / Uygulama Açma Linki Üretir.
     */
    public static function buildWaMeUrl(string $phone, string $message): string
    {
        $cleanPhone = self::sanitizePhone($phone);

        return "https://wa.me/{$cleanPhone}?text=" . rawurlencode($message);
    }

    /**
     * Sipariş için Fotoğraf Hazırlandı wa.me linki.
     */
    public static function getPhotoPreparedWaUrl(Order $order): string
    {
        return self::buildWaMeUrl($order->customer_phone, self::formatPhotoPreparedMessage($order));
    }

    /**
     * Sipariş için Kuryede wa.me linki.
     */
    public static function getOnDeliveryWaUrl(Order $order): string
    {
        return self::buildWaMeUrl($order->customer_phone, self::formatOnDeliveryMessage($order));
    }

    /**
     * Sipariş için Teslim Edildi wa.me linki.
     */
    public static function getDeliveredWaUrl(Order $order): string
    {
        return self::buildWaMeUrl($order->customer_phone, self::formatDeliveredMessage($order));
    }

    /**
     * --------------------------------------------------------------------------
     * OTOMATİK SERVİS / GATEWAY GÖNDERİM MOTORU (API)
     * --------------------------------------------------------------------------
     * Ayarlar üzerinden seçilen sağlayıcıya (UltraMsg, Netgsm, Waha, Özel Webhook)
     * HTTP isteği gönderir. Ayarlı değilse veya 'manual' ise güvenle atlar.
     */
    public static function sendAutomated(string $toPhone, string $message, ?string $imageUrl = null): array
    {
        $driver = Setting::getValue('whatsapp_gateway_driver', 'manual');

        if (! $driver || $driver === 'manual') {
            return [
                'success' => false,
                'status' => 'manual',
                'message' => 'Otomatik servis aktif değil (Manuel wa.me butonu kullanılabilir).',
            ];
        }

        $cleanPhone = self::sanitizePhone($toPhone);
        if (strlen($cleanPhone) < 10) {
            return [
                'success' => false,
                'status' => 'invalid_phone',
                'message' => 'Geçersiz alıcı telefon numarası: ' . $toPhone,
            ];
        }

        $apiUrl = Setting::getValue('whatsapp_gateway_url');
        $token = Setting::getValue('whatsapp_gateway_token');
        $instance = Setting::getValue('whatsapp_gateway_instance');

        try {
            $result = match ($driver) {
                'ultramsg' => self::sendViaUltraMsg($cleanPhone, $message, $imageUrl, $instance, $token),
                'waha' => self::sendViaWaha($cleanPhone, $message, $imageUrl, $apiUrl, $token, $instance),
                'netgsm' => self::sendViaNetgsm($cleanPhone, $message, $apiUrl, $token),
                'generic_webhook' => self::sendViaWebhook($cleanPhone, $message, $imageUrl, $apiUrl, $token, $instance),
                default => [
                    'success' => false,
                    'status' => 'unknown_driver',
                    'message' => "Bilinmeyen servis sağlayıcı: {$driver}",
                ],
            };

            self::recordSendLog($driver, $cleanPhone, $result);

            return $result;
        } catch (\Throwable $e) {
            Log::error('WhatsAppService otomatik gönderim hatası: ' . $e->getMessage(), [
                'driver' => $driver,
                'phone' => $cleanPhone,
                'exception' => $e,
            ]);

            $errorResult = [
                'success' => false,
                'status' => 'error',
                'message' => 'Gönderim sırasında hata oluştu: ' . $e->getMessage(),
            ];
            self::recordSendLog($driver, $cleanPhone, $errorResult);

            return $errorResult;
        }
    }

    /**
     * Son 10 otomatik WhatsApp gönderim sonucunu döndürür.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function recentLogs(): array
    {
        $logs = Cache::get('whatsapp_recent_logs', []);

        return is_array($logs) ? $logs : [];
    }

    protected static function recordSendLog(string $driver, string $phone, array $result): void
    {
        $logs = self::recentLogs();
        array_unshift($logs, [
            'time' => now()->format('d.m.Y H:i:s'),
            'driver' => $driver,
            'phone' => $phone,
            'success' => (bool) ($result['success'] ?? false),
            'status' => (string) ($result['status'] ?? ''),
            'message' => mb_strimwidth((string) ($result['message'] ?? ($result['success'] ? 'Mesaj başarıyla iletildi.' : '')), 0, 180, '...'),
        ]);

        Cache::put('whatsapp_recent_logs', array_slice($logs, 0, 10), now()->addDays(14));
    }

    /**
     * UltraMsg REST API ile gönderim
     */
    protected static function sendViaUltraMsg(string $phone, string $message, ?string $imageUrl, ?string $instance, ?string $token): array
    {
        if (! $instance || ! $token) {
            return ['success' => false, 'status' => 'missing_config', 'message' => 'UltraMsg Instance ID veya Token eksik.'];
        }

        $instance = trim($instance);
        $token = trim($token);

        if ($imageUrl) {
            $endpoint = "https://api.ultramsg.com/{$instance}/messages/image";
            $response = Http::timeout(15)->asForm()->post($endpoint, [
                'token' => $token,
                'to' => '+' . $phone,
                'image' => $imageUrl,
                'caption' => $message,
            ]);
        } else {
            $endpoint = "https://api.ultramsg.com/{$instance}/messages/chat";
            $response = Http::timeout(15)->asForm()->post($endpoint, [
                'token' => $token,
                'to' => '+' . $phone,
                'body' => $message,
            ]);
        }

        $json = $response->json();
        $hasApiError = ! empty($json['error']) || (isset($json['sent']) && ($json['sent'] === 'false' || $json['sent'] === false));

        if ($response->successful() && ! $hasApiError) {
            Log::info("UltraMsg ile WhatsApp mesajı gönderildi: {$phone}");

            return ['success' => true, 'status' => 'sent', 'message' => 'UltraMsg üzerinden gönderildi.', 'response' => $json];
        }

        $errorMsg = is_array($json) && ! empty($json['error'])
            ? (is_string($json['error']) ? $json['error'] : json_encode($json['error'], JSON_UNESCAPED_UNICODE))
            : $response->body();

        Log::warning("UltraMsg gönderim başarısız: " . $errorMsg);

        return ['success' => false, 'status' => 'api_error', 'message' => $errorMsg ?: 'UltraMsg API hatası.'];
    }

    /**
     * Waha (WhatsApp HTTP API - Self-hosted Docker) ile gönderim
     */
    protected static function sendViaWaha(string $phone, string $message, ?string $imageUrl, ?string $apiUrl, ?string $token, ?string $instance = null): array
    {
        if (! $apiUrl) {
            return ['success' => false, 'status' => 'missing_config', 'message' => 'Waha API URL adresi eksik.'];
        }

        $base = rtrim($apiUrl, '/');
        $chatId = $phone . '@c.us';
        $session = trim((string) $instance) ?: 'default';

        $headers = [];
        if ($token) {
            $headers['X-Api-Key'] = trim($token);
        }

        if ($imageUrl) {
            $endpoint = "{$base}/api/sendImage";
            $payload = [
                'session' => $session,
                'chatId' => $chatId,
                'file' => ['url' => $imageUrl],
                'caption' => $message,
            ];
        } else {
            $endpoint = "{$base}/api/sendText";
            $payload = [
                'session' => $session,
                'chatId' => $chatId,
                'text' => $message,
            ];
        }

        $response = Http::withHeaders($headers)->timeout(15)->post($endpoint, $payload);

        if ($response->successful()) {
            Log::info("Waha ile WhatsApp mesajı gönderildi: {$phone}");

            return ['success' => true, 'status' => 'sent', 'message' => 'Waha üzerinden gönderildi.', 'response' => $response->json()];
        }

        Log::warning("Waha gönderim başarısız: " . $response->body());

        return ['success' => false, 'status' => 'api_error', 'message' => $response->body() ?: ('Waha HTTP ' . $response->status())];
    }

    /**
     * Netgsm HTTP / API ile gönderim
     */
    protected static function sendViaNetgsm(string $phone, string $message, ?string $apiUrl, ?string $token): array
    {
        $endpoint = $apiUrl ?: 'https://api.netgsm.com.tr/whatsapp/send';

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . trim((string) $token),
            'Content-Type' => 'application/json',
        ])->timeout(15)->post($endpoint, [
            'to' => $phone,
            'message' => $message,
        ]);

        if ($response->successful()) {
            return ['success' => true, 'status' => 'sent', 'message' => 'Netgsm üzerinden gönderildi.', 'response' => $response->json()];
        }

        return ['success' => false, 'status' => 'api_error', 'message' => $response->body() ?: ('Netgsm HTTP ' . $response->status())];
    }

    /**
     * Generic Webhook (n8n, Zapier, Python/Node microservice)
     */
    protected static function sendViaWebhook(string $phone, string $message, ?string $imageUrl, ?string $apiUrl, ?string $token, ?string $instance = null): array
    {
        if (! $apiUrl) {
            return ['success' => false, 'status' => 'missing_config', 'message' => 'Webhook URL adresi eksik.'];
        }

        $headers = ['Content-Type' => 'application/json'];
        if ($token) {
            $headers['Authorization'] = 'Bearer ' . trim($token);
        }

        $response = Http::withHeaders($headers)->timeout(15)->post($apiUrl, [
            'event' => 'whatsapp_notification',
            'phone' => $phone,
            'message' => $message,
            'image_url' => $imageUrl,
            'instance' => trim((string) $instance),
            'timestamp' => now()->toIso8601String(),
        ]);

        if ($response->successful()) {
            return ['success' => true, 'status' => 'sent', 'message' => 'Webhook tetiklendi (HTTP ' . $response->status() . ').', 'response' => $response->body()];
        }

        return ['success' => false, 'status' => 'webhook_error', 'message' => $response->body() ?: ('Webhook HTTP ' . $response->status())];
    }

    /**
     * Otomatik Olay Gönderimleri (Ayar kontrolleri ile)
     */
    public static function dispatchOrderNotifications(Order $order, bool $paidViaCard = false): array
    {
        $results = [];

        if (Setting::getValue('whatsapp_auto_send_order', '0') === '1') {
            $msg = self::formatOrderCreatedMessage($order, $paidViaCard);
            $results['customer'] = self::sendAutomated($order->customer_phone, $msg);
        }

        if (Setting::getValue('whatsapp_auto_send_admin', '0') === '1') {
            $shopPhone = Setting::getValue('whatsapp_number', '');
            if ($shopPhone !== '') {
                $adminMsg = self::formatAdminNewOrderMessage($order);
                $results['admin'] = self::sendAutomated($shopPhone, $adminMsg);
            }
        }

        return $results;
    }

    public static function dispatchPhotoNotification(Order $order): array
    {
        $auto = (Setting::getValue('whatsapp_auto_send_photo', '0') === '1');
        if (! $auto) {
            return ['success' => false, 'status' => 'disabled'];
        }

        $msg = self::formatPhotoPreparedMessage($order);
        $imageUrl = $order->proof_photo_url;

        return self::sendAutomated($order->customer_phone, $msg, $imageUrl);
    }

    public static function dispatchOnDeliveryNotification(Order $order): array
    {
        $auto = (Setting::getValue('whatsapp_auto_send_delivery', '0') === '1');
        if (! $auto) {
            return ['success' => false, 'status' => 'disabled'];
        }

        $msg = self::formatOnDeliveryMessage($order);

        return self::sendAutomated($order->customer_phone, $msg);
    }

    public static function dispatchDeliveredNotification(Order $order): array
    {
        $auto = (Setting::getValue('whatsapp_auto_send_delivered', '0') === '1');
        if (! $auto) {
            return ['success' => false, 'status' => 'disabled'];
        }

        $msg = self::formatDeliveredMessage($order);

        return self::sendAutomated($order->customer_phone, $msg);
    }
}
