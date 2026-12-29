<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayTRService
{
    public function isTestMode(): bool
    {
        return Setting::getValue('paytr_mode', 'test') === 'test';
    }

    public function getMerchantId(): string
    {
        return trim((string) (Setting::getValue('paytr_merchant_id') ?: (config('services.paytr.merchant_id') ?: env('PAYTR_MERCHANT_ID', 'test_merchant_id'))));
    }

    public function getMerchantKey(): string
    {
        return trim((string) (Setting::getValue('paytr_merchant_key') ?: (config('services.paytr.merchant_key') ?: env('PAYTR_MERCHANT_KEY', 'test_merchant_key'))));
    }

    public function getMerchantSalt(): string
    {
        return trim((string) (Setting::getValue('paytr_merchant_salt') ?: (config('services.paytr.merchant_salt') ?: env('PAYTR_MERCHANT_SALT', 'test_merchant_salt'))));
    }

    /**
     * @return array{success: bool, token?: string, iframe_url?: string, simulated?: bool, error?: string}
     */
    public function createPaymentToken(Order $order, string $userIp): array
    {
        $merchantId = $this->getMerchantId();
        $merchantKey = $this->getMerchantKey();
        $merchantSalt = $this->getMerchantSalt();

        $userIp = $this->resolveClientIp($userIp);

        $merchantOid = str_replace('-', '', $order->order_number);
        $email = $order->customer_email ?: 'musteri@destecicekcilik.com';
        $paymentAmount = (int) round($order->total_amount * 100); // Kuruş cinsinden

        $userBasket = [];
        foreach ($order->items as $item) {
            $userBasket[] = [
                $item->product_name . ($item->variant_name ? " ({$item->variant_name})" : ''),
                number_format((float) $item->unit_price, 2, '.', ''),
                (int) $item->quantity,
            ];
        }
        if ((float) $order->delivery_fee > 0) {
            $userBasket[] = ['Teslimat Ücreti', number_format((float) $order->delivery_fee, 2, '.', ''), 1];
        }
        if ((float) $order->slot_fee > 0) {
            $userBasket[] = ['Özel Saat Dilimi Farkı', number_format((float) $order->slot_fee, 2, '.', ''), 1];
        }
        $userBasketBase64 = base64_encode(json_encode($userBasket, JSON_UNESCAPED_UNICODE));

        // Gerçek API anahtarları henüz girilmemişse güvenli simülasyon tokenı döndür
        if ($this->isSimulatedMode()) {
            return [
                'success' => true,
                'simulated' => true,
                'token' => 'mock_token_' . md5($order->order_number),
                'iframe_url' => route('checkout.success', $order->order_number),
            ];
        }

        // Bankadan dönüşte oturum çerezi gelmeyebilir; anahtar siparişi yine de açar.
        $anahtar = $order->ensureApprovalToken();
        $merchantOkUrl = route('checkout.success', ['orderNumber' => $order->order_number, 't' => $anahtar]);
        $merchantFailUrl = route('checkout.track', ['orderNumber' => $order->order_number, 'payment_failed' => 1, 't' => $anahtar]);
        $testMode = $this->isTestMode() ? '1' : '0';

        $hashStr = $merchantId . $userIp . $merchantOid . $email . $paymentAmount . $userBasketBase64 . '0' . '0' . 'TL' . $testMode;
        $paytrToken = base64_encode(hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true));

        try {
            $response = Http::timeout(15)->asForm()->post('https://www.paytr.com/odeme/api/get-token', [
                'merchant_id' => $merchantId,
                'user_ip' => $userIp,
                'merchant_oid' => $merchantOid,
                'email' => $email,
                'payment_amount' => $paymentAmount,
                'paytr_token' => $paytrToken,
                'user_basket' => $userBasketBase64,
                'debug_on' => $this->isTestMode() ? 1 : 0,
                'no_installment' => 0,
                'max_installment' => 0,
                'user_name' => $order->customer_name,
                'user_address' => $order->delivery_address,
                'user_phone' => $order->customer_phone,
                'merchant_ok_url' => $merchantOkUrl,
                'merchant_fail_url' => $merchantFailUrl,
                'timeout_limit' => 30,
                'currency' => 'TL',
                'test_mode' => $testMode,
            ]);

            $result = $response->json();

            if (isset($result['status']) && $result['status'] === 'success') {
                return [
                    'success' => true,
                    'token' => $result['token'],
                ];
            }

            Log::error('PayTR Token Error', ['response' => $result, 'raw' => $response->body(), 'order' => $order->order_number]);

            return [
                'success' => false,
                'error' => $result['reason'] ?? 'PayTR ödeme başlatılamadı (HTTP ' . $response->status() . ').',
            ];
        } catch (\Throwable $e) {
            Log::error('PayTR Exception: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => 'PayTR sunucusuna bağlanırken hata oluştu: ' . $e->getMessage(),
            ];
        }
    }

    public function isSimulatedMode(): bool
    {
        return $this->getMerchantKey() === 'test_merchant_key'
            || $this->getMerchantId() === 'test_merchant_id'
            || $this->getMerchantSalt() === 'test_merchant_salt'
            || $this->getMerchantKey() === ''
            || $this->getMerchantId() === ''
            || $this->getMerchantSalt() === '';
    }

    /**
     * Admin panelinden PayTR API bilgilerinin çalışıp çalışmadığını test eder.
     *
     * @return array{success: bool, simulated?: bool, message: string}
     */
    public function testConnection(string $userIp): array
    {
        if ($this->isSimulatedMode()) {
            return [
                'success' => false,
                'simulated' => true,
                'message' => 'PayTR Merchant ID, Merchant Key veya Merchant Salt henüz girilmemiş. Bu nedenle kredi kartıyla online ödeme seçeneği müşterilere gizlenmiştir.',
            ];
        }

        $merchantId = $this->getMerchantId();
        $merchantKey = $this->getMerchantKey();
        $merchantSalt = $this->getMerchantSalt();
        $userIp = $this->resolveClientIp($userIp);

        $merchantOid = 'TEST' . date('YmdHis') . rand(10, 99);
        $email = Setting::getValue('email', 'test@destecicekcilik.com') ?: 'test@destecicekcilik.com';
        $paymentAmount = 100; // 1.00 TL test tutarı
        $userBasketBase64 = base64_encode(json_encode([['PayTR Bağlantı Testi', '1.00', 1]], JSON_UNESCAPED_UNICODE));
        $testMode = '1';

        $hashStr = $merchantId . $userIp . $merchantOid . $email . $paymentAmount . $userBasketBase64 . '0' . '0' . 'TL' . $testMode;
        $paytrToken = base64_encode(hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true));

        try {
            $response = Http::timeout(15)->asForm()->post('https://www.paytr.com/odeme/api/get-token', [
                'merchant_id' => $merchantId,
                'user_ip' => $userIp,
                'merchant_oid' => $merchantOid,
                'email' => $email,
                'payment_amount' => $paymentAmount,
                'paytr_token' => $paytrToken,
                'user_basket' => $userBasketBase64,
                'debug_on' => 1,
                'no_installment' => 0,
                'max_installment' => 0,
                'user_name' => 'Bağlantı Testi',
                'user_address' => Setting::getValue('address', 'Aksaray Merkez'),
                'user_phone' => '05550000000',
                'merchant_ok_url' => route('home'),
                'merchant_fail_url' => route('home'),
                'timeout_limit' => 30,
                'currency' => 'TL',
                'test_mode' => $testMode,
            ]);

            $result = $response->json();

            if (isset($result['status']) && $result['status'] === 'success') {
                return [
                    'success' => true,
                    'message' => 'PayTR bağlantısı başarılı! API anahtarlarınız doğrulandı ve geçerli iFrame ödeme tokenı alındı.',
                ];
            }

            return [
                'success' => false,
                'message' => 'PayTR API reddetti: ' . ($result['reason'] ?? ('HTTP ' . $response->status())),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'PayTR sunucusuna erişilemedi: ' . $e->getMessage(),
            ];
        }
    }

    private function resolveClientIp(string $userIp): string
    {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR'] as $header) {
            if (! empty($_SERVER[$header])) {
                $candidate = trim(explode(',', (string) $_SERVER[$header])[0]);
                if (filter_var($candidate, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                    return $candidate;
                }
            }
        }

        if ($userIp === '::1' || $userIp === '') {
            return '127.0.0.1';
        }

        return $userIp;
    }

    public function verifyCallback(Request $request): bool
    {
        if ($this->isSimulatedMode()) {
            return false;
        }

        $post = $request->all();
        if (empty($post['merchant_oid']) || empty($post['status']) || empty($post['total_amount']) || empty($post['hash'])) {
            return false;
        }

        $merchantKey = $this->getMerchantKey();
        $merchantSalt = $this->getMerchantSalt();

        $hash = base64_encode(hash_hmac('sha256', $post['merchant_oid'] . $merchantSalt . $post['status'] . $post['total_amount'], $merchantKey, true));

        return hash_equals($hash, (string) $post['hash']);
    }
}
