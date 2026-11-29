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
        return Setting::getValue('paytr_merchant_id') ?: (config('services.paytr.merchant_id') ?: env('PAYTR_MERCHANT_ID', 'test_merchant_id'));
    }

    public function getMerchantKey(): string
    {
        return Setting::getValue('paytr_merchant_key') ?: (config('services.paytr.merchant_key') ?: env('PAYTR_MERCHANT_KEY', 'test_merchant_key'));
    }

    public function getMerchantSalt(): string
    {
        return Setting::getValue('paytr_merchant_salt') ?: (config('services.paytr.merchant_salt') ?: env('PAYTR_MERCHANT_SALT', 'test_merchant_salt'));
    }

    /**
     * @return array{success: bool, token?: string, iframe_url?: string, error?: string}
     */
    public function createPaymentToken(Order $order, string $userIp): array
    {
        $merchantId = $this->getMerchantId();
        $merchantKey = $this->getMerchantKey();
        $merchantSalt = $this->getMerchantSalt();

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
        $userBasketBase64 = base64_encode(json_encode($userBasket));

        $merchantOkUrl = route('checkout.success', $order->order_number);
        $merchantFailUrl = route('checkout.index', ['fail' => 1]);
        $testMode = $this->isTestMode() ? '1' : '0';

        // Hash oluşturma
        $hashStr = $merchantId . $userIp . $merchantOid . $email . $paymentAmount . $userBasketBase64 . '0' . '0' . 'TL' . $testMode;
        $paytrToken = base64_encode(hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true));

        // Test modunda veya API anahtarları girilmemişse güvenli simülasyon tokenı
        if ($merchantKey === 'test_merchant_key' || $this->isTestMode()) {
            return [
                'success' => true,
                'token' => 'mock_token_' . md5($order->order_number),
                'iframe_url' => route('checkout.success', $order->order_number),
            ];
        }

        try {
            $response = Http::asForm()->post('https://www.paytr.com/odeme/api/get-token', [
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

            Log::error('PayTR Token Error', ['response' => $result, 'order' => $order->order_number]);

            return [
                'success' => false,
                'error' => $result['reason'] ?? 'Ödeme başlatılamadı.',
            ];
        } catch (\Throwable $e) {
            Log::error('PayTR Exception: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => 'Ödeme servisine bağlanırken bir hata oluştu.',
            ];
        }
    }

    public function verifyCallback(Request $request): bool
    {
        $post = $request->all();
        if (empty($post['merchant_oid']) || empty($post['status']) || empty($post['total_amount']) || empty($post['hash'])) {
            return false;
        }

        $merchantKey = $this->getMerchantKey();
        $merchantSalt = $this->getMerchantSalt();

        $hash = base64_encode(hash_hmac('sha256', $post['merchant_oid'] . $merchantSalt . $post['status'] . $post['total_amount'], $merchantKey, true));

        return hash_equals($hash, $post['hash']);
    }
}
