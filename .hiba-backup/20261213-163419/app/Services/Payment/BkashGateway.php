<?php

namespace App\Services\Payment;

use App\Support\PaymentConfig;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * bKash Tokenized Checkout — ক্রেডেনশিয়াল অ্যাডমিন প্যানেলের সেটিংস থেকে আসে।
 * token → create → execute ধাপ; ব্যর্থ হলে null ফেরে, কলার ডেমোতে পড়ে না।
 */
class BkashGateway
{
    private ?string $token = null;

    public function enabled(): bool
    {
        return PaymentConfig::bkashEnabled();
    }

    public function grantToken(): ?string
    {
        if ($this->token) {
            return $this->token;
        }

        if (! $this->enabled()) {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'username' => PaymentConfig::bkash()['username'],
                'password' => PaymentConfig::bkash()['password'],
            ])->asForm()->post(rtrim(PaymentConfig::bkash()['base_url'], '/').'/tokenized/checkout/token/grant', [
                'app_key' => PaymentConfig::bkash()['app_key'],
                'app_secret' => PaymentConfig::bkash()['app_secret'],
            ]);

            $this->token = $response->json('id_token');

            return $this->token;
        } catch (\Throwable $e) {
            Log::error('[bKash] token: '.$e->getMessage());

            return null;
        }
    }

    /** @return array{ok:bool, payment_id?:string, url?:string, message?:string} */
    public function create(string $reference, int $amount, string $callbackUrl): array
    {
        $token = $this->grantToken();
        if (! $token) {
            return ['ok' => false, 'message' => __t('bKash টোকেন পাওয়া যায়নি — অ্যাডমিন সেটিংসে ক্রেডেনশিয়াল যাচাই করুন।')];
        }

        try {
            $response = Http::withToken($token)->withHeaders(['X-App-Key' => PaymentConfig::bkash()['app_key']])
                ->post(rtrim(PaymentConfig::bkash()['base_url'], '/').'/tokenized/checkout/create', [
                    'mode' => '0011',
                    'payerReference' => $reference,
                    'callbackURL' => $callbackUrl,
                    'amount' => (string) $amount,
                    'currency' => 'BDT',
                    'intent' => 'sale',
                    'merchantInvoiceNumber' => $reference,
                ]);

            return [
                'ok' => $response->successful(),
                'payment_id' => $response->json('paymentID'),
                'url' => $response->json('bkashURL'),
                'message' => $response->json('statusMessage'),
            ];
        } catch (\Throwable $e) {
            Log::error('[bKash] create: '.$e->getMessage());

            return ['ok' => false, 'message' => __t('bKash-এ সংযোগ ব্যর্থ।')];
        }
    }

    public function execute(string $paymentId): bool
    {
        $token = $this->grantToken();
        if (! $token) {
            return false;
        }

        try {
            $response = Http::withToken($token)->withHeaders(['X-App-Key' => PaymentConfig::bkash()['app_key']])
                ->post(rtrim(PaymentConfig::bkash()['base_url'], '/').'/tokenized/checkout/execute', ['paymentID' => $paymentId]);

            return $response->successful() && $response->json('transactionStatus') === 'Completed';
        } catch (\Throwable $e) {
            Log::error('[bKash] execute: '.$e->getMessage());

            return false;
        }
    }
}
