<?php

namespace App\Services\Payment;

use App\Support\PaymentConfig;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SSLCommerz Hosted Checkout — ক্রেডেনশিয়াল অ্যাডমিন প্যানেলের সেটিংস থেকে।
 * giftAid/directPay নয়, স্ট্যান্ডার্ড "hosted" API: session → redirect → validate.
 */
class SslcommerzGateway
{
    public function enabled(): bool
    {
        return PaymentConfig::sslcommerzEnabled() && filled(settings('payment.sslcz_store_password'));
    }

    private function baseUrl(): string
    {
        $mode = settings('payment.sslcz_mode') ?: 'sandbox';

        return $mode === 'live'
            ? 'https://securepay.sslcommerz.com'
            : 'https://sandbox.sslcommerz.com';
    }

    /** @return array{ok:bool, url?:string, message?:string} */
    public function create(array $payload): array
    {
        if (! $this->enabled()) {
            return ['ok' => false, 'message' => __t('SSLCommerz চালু নেই — অ্যাডমিন সেটিংসে Store ID ও Password দিন।')];
        }

        try {
            $response = Http::asForm()->timeout(25)->post($this->baseUrl().'/gwprocess/v4/api.php', $payload + [
                'store_id' => settings('payment.sslcz_store_id'),
                'store_passwd' => settings('payment.sslcz_store_password'),
                'currency' => 'BDT',
                'product_category' => 'nonprofit',
                'product_name' => __t('হীবা অনুদান'),
                'product_profile' => 'non-physical-goods',
                'shipping_method' => 'NO',
                'num_of_item' => 1,
            ]);

            $json = $response->json() ?? [];

            if (($json['status'] ?? '') === 'SUCCESS' && ! empty($json['GatewayPageURL'])) {
                return ['ok' => true, 'url' => $json['GatewayPageURL']];
            }

            Log::warning('[SSLCommerz] create failed: '.substr($response->body(), 0, 300));

            return ['ok' => false, 'message' => $json['failedreason'] ?? __t('SSLCommerz সেশন তৈরি হয়নি।')];
        } catch (\Throwable $e) {
            Log::error('[SSLCommerz] exception: '.$e->getMessage());

            return ['ok' => false, 'message' => __t('SSLCommerz-এ সংযোগ ব্যর্থ।')];
        }
    }

    /** IPN/রিডাইর পে-লোডের সত্যতা যাচাই করে (val_id দিয়ে validation API) */
    public function validate(string $valId): ?array
    {
        if (! $this->enabled() || blank($valId)) {
            return null;
        }

        try {
            $response = Http::timeout(25)->get($this->baseUrl().'/validator/api/validationserverAPI.php', [
                'val_id' => $valId,
                'store_id' => settings('payment.sslcz_store_id'),
                'store_passwd' => settings('payment.sslcz_store_password'),
                'format' => 'json',
            ]);

            $json = $response->json() ?? [];

            return in_array(strtoupper((string) ($json['status'] ?? '')), ['VALID', 'VALIDATED'], true)
                ? $json
                : null;
        } catch (\Throwable $e) {
            Log::error('[SSLCommerz] validate: '.$e->getMessage());

            return null;
        }
    }
}
