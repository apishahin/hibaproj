<?php

namespace App\Services\Payment;

use App\Models\Donation;
use App\Support\PaymentConfig;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * UddoktaPay — বাংলাদেশের পেমেন্ট অটোমেশন গেটওয়ে (bKash / Nagad / Rocket / Upay / ব্যাংক)।
 *
 * এখানে তিনটি কাজ হয়:
 *   ১) checkout-v2  → পেমেন্ট পাতা তৈরি করে লিংক ফেরত দেয়
 *   ২) verify-payment → invoice_id দিয়ে সত্যিই টাকা এসেছে কি না যাচাই করে
 *   ৩) refund-payment → সম্পূর্ণ/আংশিক টাকা ফেরত
 *
 * ক্রেডেনশিয়াল কখনো কোডে নয় — অ্যাডমিন → সেটিংস → পেমেন্ট API থেকে আসে।
 * key/base URL না থাকলে `enabled()` false, তাই সাইট কখনো ভাঙে না।
 */
class UddoktapayGateway
{
    public function enabled(): bool
    {
        return PaymentConfig::uddoktapayEnabled();
    }

    public function apiKey(): string
    {
        return PaymentConfig::uddoktapay()['api_key'];
    }

    public function baseUrl(): string
    {
        $url = rtrim(PaymentConfig::uddoktapay()['base_url'], '/');

        // কেউ শুধু ডোমেইন দিলেও শেষে /api বসিয়ে নিই (ডকুমেন্টেশনের নিয়ম)
        return str_ends_with($url, '/api') ? $url : $url.'/api';
    }

    /** রিফান্ড API ঠিক এই গেটওয়েতে চালানো যাবে কি না */
    public function canRefund(): bool
    {
        return $this->enabled();
    }

    /**
     * পেমেন্ট শুরু — সফল হলে payment_url ফেরে।
     *
     * @return array{ok:bool, url?:string, message?:string, raw?:array}
     */
    public function create(Donation $donation): array
    {
        if (! $this->enabled()) {
            return ['ok' => false, 'message' => __t('UddoktaPay চালু নেই — অ্যাডমিন সেটিংসে API key ও Base URL দিন।')];
        }

        $user = $donation->user;
        $email = $user?->email ?: 'donor'.$donation->id.'@hiba.local';

        $payload = [
            'full_name' => $donation->is_anonymous ? __t('হীবা সহযোগী') : ($user->name ?? __t('হীবা সহযোগী')),
            'email' => $email,
            'amount' => (string) (float) $donation->amount,
            'metadata' => [
                'reference' => $donation->reference,
                'donation_id' => (string) $donation->id,
            ],
            // সফল হলে UddoktaPay এখানে invoice_id নিয়ে ফেরত পাঠায়
            'redirect_url' => route('payment.callback', [
                'gateway' => 'uddoktapay',
                'reference' => $donation->reference,
                'sig' => hash_hmac('sha256', $donation->reference, (string) config('app.key')),
            ]),
            'return_type' => 'GET',
            'cancel_url' => route('payment.uddoktapay.cancel', $donation->reference),
            'webhook_url' => route('payment.uddoktapay.ipn'),
        ];

        if (filled($user?->phone)) {
            $payload['phone'] = $user->phone;
        }

        try {
            $response = Http::withHeaders([
                'RT-UDDOKTAPAY-API-KEY' => $this->apiKey(),
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->timeout(25)->post($this->baseUrl().'/checkout-v2', $payload);

            $json = $response->json() ?? [];

            if (($json['status'] ?? false) && filled($json['payment_url'] ?? null)) {
                return ['ok' => true, 'url' => $json['payment_url'], 'raw' => $json];
            }

            Log::warning('[UddoktaPay] checkout failed: '.substr($response->body(), 0, 300));

            return ['ok' => false, 'message' => $json['message'] ?? __t('UddoktaPay পেমেন্ট পাতা তৈরি হয়নি।'), 'raw' => $json];
        } catch (\Throwable $e) {
            Log::error('[UddoktaPay] checkout exception: '.$e->getMessage());

            return ['ok' => false, 'message' => __t('UddoktaPay-এ সংযোগ ব্যর্থ হয়েছে।')];
        }
    }

    /**
     * invoice_id দিয়ে পেমেন্ট যাচাই।
     *
     * @return array{ok:bool, status?:string, trx?:?string, method?:?string, amount?:float, raw?:array, message?:string}
     */
    public function verify(string $invoiceId): array
    {
        if (! $this->enabled()) {
            return ['ok' => false, 'message' => __t('UddoktaPay চালু নেই।')];
        }

        if (blank($invoiceId)) {
            return ['ok' => false, 'message' => __t('invoice_id পাওয়া যায়নি।')];
        }

        try {
            $response = Http::withHeaders([
                'RT-UDDOKTAPAY-API-KEY' => $this->apiKey(),
                'Accept' => 'application/json',
            ])->timeout(25)->post($this->baseUrl().'/verify-payment', ['invoice_id' => $invoiceId]);

            $json = $response->json() ?? [];
            $status = strtoupper((string) ($json['status'] ?? ''));

            // ERROR হলে গেটওয়ে নিজেই message দেয়
            if ($status === '' || $status === 'ERROR') {
                return ['ok' => false, 'status' => $status ?: 'ERROR', 'message' => $json['message'] ?? __t('পেমেন্ট যাচাই করা যায়নি।'), 'raw' => $json];
            }

            return [
                'ok' => $status === 'COMPLETED',
                'status' => $status,
                'trx' => $json['transaction_id'] ?? null,
                'method' => $json['payment_method'] ?? null,
                'amount' => isset($json['amount']) ? (float) $json['amount'] : null,
                'invoice_id' => $json['invoice_id'] ?? $invoiceId,
                'raw' => $json,
                'message' => $status === 'COMPLETED' ? __t('পেমেন্ট সফল') : __t('পেমেন্ট এখনো সম্পন্ন হয়নি (').$status.')।',
            ];
        } catch (\Throwable $e) {
            Log::error('[UddoktaPay] verify exception: '.$e->getMessage());

            return ['ok' => false, 'message' => __t('UddoktaPay-এ সংযোগ ব্যর্থ।')];
        }
    }

    /**
     * টাকা ফেরত।
     *
     * @return array{ok:bool, message:string, raw?:array}
     */
    public function refund(Donation $donation, float $amount, string $reason = '', ?string $paymentMethod = null, ?string $transactionId = null): array
    {
        if (! $this->enabled()) {
            return ['ok' => false, 'message' => __t('UddoktaPay চালু নেই — রিফান্ড API ব্যবহার করা যাবে না।')];
        }

        $trx = $transactionId ?: ($donation->payload['uddoktapay']['transaction_id'] ?? null);
        $method = $paymentMethod ?: ($donation->payload['uddoktapay']['payment_method'] ?? null);

        if (blank($trx) || blank($method)) {
            return ['ok' => false, 'message' => __t('গেটওয়ের transaction_id বা payment_method পাওয়া যায়নি — ম্যানুয়াল রিফান্ড ব্যবহার করুন।')];
        }

        try {
            $response = Http::withHeaders([
                'RT-UDDOKTAPAY-API-KEY' => $this->apiKey(),
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl().'/refund-payment', [
                'transaction_id' => (string) $trx,
                'payment_method' => (string) $method,
                'amount' => (string) round($amount, 2),
                'product_name' => setting('site.name', __t('হীবা')).__t(' অনুদান ').$donation->reference,
                'reason' => $reason !== '' ? $reason : __t('সদস্যের অনুরোধে অনুদান ফেরত'),
            ]);

            $json = $response->json() ?? [];
            $ok = ($json['status'] ?? false) === true || in_array(strtolower((string) ($json['status'] ?? '')), ['success', 'completed', 'refunded'], true);

            if (! $ok) {
                Log::warning('[UddoktaPay] refund failed: '.substr($response->body(), 0, 300));
            }

            return [
                'ok' => $ok,
                'message' => $json['message'] ?? ($ok ? __t('রিফান্ড সফল হয়েছে।') : __t('রিফান্ড ব্যর্থ হয়েছে।')),
                'raw' => $json,
            ];
        } catch (\Throwable $e) {
            Log::error('[UddoktaPay] refund exception: '.$e->getMessage());

            return ['ok' => false, 'message' => __t('UddoktaPay-এ সংযোগ ব্যর্থ।')];
        }
    }
}
