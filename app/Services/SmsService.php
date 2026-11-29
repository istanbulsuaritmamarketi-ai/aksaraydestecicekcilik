<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public static function isEnabled(): bool
    {
        return Setting::getValue('sms_driver', 'disabled') === 'netgsm';
    }

    /**
     * Telefonu Netgsm'in istediği 10 haneli formata (5xxxxxxxxx) dönüştürür.
     */
    public static function sanitizePhone10(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        if (str_starts_with($digits, '90') && strlen($digits) === 12) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0') && strlen($digits) === 11) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Netgsm REST v2 JSON API üzerinden tekil SMS gönderir.
     *
     * @return array{success: bool, status: string, message: string, jobid?: string}
     */
    public static function send(string $toPhone, string $message): array
    {
        if (! self::isEnabled()) {
            return [
                'success' => false,
                'status' => 'disabled',
                'message' => 'SMS servisi pasif durumda.',
            ];
        }

        $usercode = trim((string) Setting::getValue('sms_netgsm_usercode', ''));
        $password = trim((string) Setting::getValue('sms_netgsm_password', ''));
        $header = trim((string) Setting::getValue('sms_netgsm_header', ''));

        if ($usercode === '' || $password === '' || $header === '') {
            $missing = [
                'success' => false,
                'status' => 'missing_config',
                'message' => 'Netgsm Kullanıcı Adı, API Şifresi veya Gönderici Başlığı eksik.',
            ];
            self::recordLog($toPhone, $missing);

            return $missing;
        }

        $gsm = self::sanitizePhone10($toPhone);
        if (strlen($gsm) !== 10 || ! str_starts_with($gsm, '5')) {
            $invalid = [
                'success' => false,
                'status' => 'invalid_phone',
                'message' => "Geçersiz GSM numarası (5xxxxxxxxx bekleniyor): {$toPhone}",
            ];
            self::recordLog($gsm ?: $toPhone, $invalid);

            return $invalid;
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode("{$usercode}:{$password}"),
            ])->timeout(15)->post('https://api.netgsm.com.tr/sms/rest/v2/send', [
                'msgheader' => $header,
                'encoding' => 'TR',
                'messages' => [
                    [
                        'msg' => $message,
                        'no' => $gsm,
                    ],
                ],
            ]);

            $json = $response->json();
            $code = (string) ($json['code'] ?? '');
            $jobId = (string) ($json['jobid'] ?? '');

            if ($response->successful() && ($jobId !== '' || $code === '00')) {
                $ok = [
                    'success' => true,
                    'status' => 'sent',
                    'jobid' => $jobId,
                    'message' => 'SMS gönderildi.' . ($jobId !== '' ? " (Job ID: {$jobId})" : ''),
                ];
                self::recordLog($gsm, $ok);
                Log::info("Netgsm SMS gönderildi: {$gsm}", ['jobid' => $jobId]);

                return $ok;
            }

            $friendlyReason = self::mapNetgsmError($code, (string) ($json['description'] ?? $response->body()));
            $fail = [
                'success' => false,
                'status' => 'api_error',
                'message' => $friendlyReason,
            ];
            self::recordLog($gsm, $fail);
            Log::warning("Netgsm SMS başarısız ({$gsm}): {$friendlyReason}");

            return $fail;
        } catch (\Throwable $e) {
            $err = [
                'success' => false,
                'status' => 'exception',
                'message' => 'Netgsm sunucusuna bağlanırken hata oluştu: ' . $e->getMessage(),
            ];
            self::recordLog($gsm, $err);
            Log::error('SmsService hatası: ' . $e->getMessage());

            return $err;
        }
    }

    public static function dispatchOrderNotifications(Order $order, bool $paidViaCard = false): void
    {
        if (! self::isEnabled()) {
            return;
        }

        $siteName = Setting::getValue('site_name', 'Deste Cicekcilik');
        $trackUrl = route('checkout.track', $order->order_number);

        if (Setting::getValue('sms_auto_send_order', '0') === '1' && ! empty($order->customer_phone)) {
            $paidText = $paidViaCard ? 'Odemeniz onaylandi. ' : '';
            $msg = "{$siteName}: #{$order->order_number} numarali cicek siparisiniz alindi. {$paidText}Canli takip: {$trackUrl}";
            self::send($order->customer_phone, $msg);
        }

        if (Setting::getValue('sms_auto_send_admin', '0') === '1') {
            $adminPhone = trim((string) Setting::getValue('sms_admin_phone', ''))
                ?: trim((string) Setting::getValue('whatsapp_number', ''));
            if ($adminPhone !== '') {
                $adminMsg = "YENI SIPARIS #{$order->order_number} | {$order->customer_name} ({$order->customer_phone}) | Tutar: {$order->formatted_total} | Teslimat: {$order->delivery_district}";
                self::send($adminPhone, $adminMsg);
            }
        }
    }

    public static function dispatchPhotoNotification(Order $order): void
    {
        if (! self::isEnabled() || Setting::getValue('sms_auto_send_photo', '0') !== '1' || empty($order->customer_phone)) {
            return;
        }

        $siteName = Setting::getValue('site_name', 'Deste Cicekcilik');
        $trackUrl = route('checkout.track', $order->order_number);
        $msg = "{$siteName}: #{$order->order_number} numarali ciceginiz atolyemizde hazirlandi! Canli atolye fotografini gormek icin: {$trackUrl}";

        self::send($order->customer_phone, $msg);
    }

    public static function dispatchOnDeliveryNotification(Order $order): void
    {
        if (! self::isEnabled() || Setting::getValue('sms_auto_send_delivery', '0') !== '1' || empty($order->customer_phone)) {
            return;
        }

        $siteName = Setting::getValue('site_name', 'Deste Cicekcilik');
        $trackUrl = route('checkout.track', $order->order_number);
        $msg = "{$siteName}: #{$order->order_number} numarali siparisiniz kuryemizle yola cikmistir. Takip: {$trackUrl}";

        self::send($order->customer_phone, $msg);
    }

    public static function dispatchDeliveredNotification(Order $order): void
    {
        if (! self::isEnabled() || Setting::getValue('sms_auto_send_delivered', '0') !== '1' || empty($order->customer_phone)) {
            return;
        }

        $siteName = Setting::getValue('site_name', 'Deste Cicekcilik');
        $msg = "{$siteName}: #{$order->order_number} numarali siparisiniz teslim edilmistir. Bizi tercih ettiginiz icin tesekkur ederiz.";

        self::send($order->customer_phone, $msg);
    }

    /**
     * Son 10 SMS gönderim sonucunu döndürür.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function recentLogs(): array
    {
        $logs = Cache::get('sms_recent_logs', []);

        return is_array($logs) ? $logs : [];
    }

    protected static function recordLog(string $phone, array $result): void
    {
        $logs = self::recentLogs();
        array_unshift($logs, [
            'time' => now()->format('d.m.Y H:i:s'),
            'phone' => $phone,
            'success' => (bool) ($result['success'] ?? false),
            'message' => mb_strimwidth((string) ($result['message'] ?? ''), 0, 180, '...'),
        ]);

        Cache::put('sms_recent_logs', array_slice($logs, 0, 10), now()->addDays(14));
    }

    protected static function mapNetgsmError(string $code, string $raw): string
    {
        return match ($code) {
            '20' => 'Hata (20): Mesaj metni boş veya karakter sınırı aşıldı.',
            '30' => 'Hata (30): Netgsm kullanıcı adı, API şifresi hatalı veya API erişim / sunucu IP izni kapalı.',
            '40' => 'Hata (40): Gönderici başlığı (msgheader) Netgsm hesabınızda tanımlı/onaylı değil.',
            '50', '51' => 'Hata (' . $code . '): İYS / alıcı izni kısıtı.',
            '70' => 'Hata (70): Hatalı veya eksik parametre gönderildi.',
            '85' => 'Hata (85): Aynı numaraya kısa sürede mükerrer gönderim engeli.',
            default => $raw !== '' ? $raw : 'Netgsm API hatası.',
        };
    }
}
