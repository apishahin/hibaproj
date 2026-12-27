<?php

namespace App\Services\Payment;

use App\Support\PaymentConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * bKash Tokenized Checkout V2. Credentials are read from admin settings.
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

        $config = PaymentConfig::bkash();
        $cacheKey = 'payment.bkash.id_token.'.hash('sha256', implode('|', [
            $config['base_url'],
            $config['username'],
            $config['password'],
            $config['app_key'],
            $config['app_secret'],
        ]));
        $cachedToken = Cache::get($cacheKey);
        if (is_string($cachedToken) && $cachedToken !== '') {
            return $this->token = $cachedToken;
        }

        try {
            $response = Http::acceptJson()->asJson()->withHeaders([
                'username' => $config['username'],
                'password' => $config['password'],
            ])->post($this->endpoint('tokenized-checkout/auth/grant-token'), [
                'app_key' => $config['app_key'],
                'app_secret' => $config['app_secret'],
            ]);

            $token = $response->json('id_token');
            if (! $response->successful() || ! is_string($token) || $token === '') {
                Log::warning('[bKash] grant token rejected', [
                    'http_status' => $response->status(),
                    'status_code' => $response->json('statusCode'),
                    'status_message' => $response->json('statusMessage'),
                ]);

                return null;
            }

            $this->token = $token;
            Cache::put($cacheKey, $token, now()->addMinutes(55));

            return $this->token;
        } catch (\Throwable $e) {
            Log::error('[bKash] grant token request failed', ['exception' => $e::class]);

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

        $config = PaymentConfig::bkash();

        try {
            $response = Http::acceptJson()->asJson()->withToken($token)->withHeaders(['X-App-Key' => $config['app_key']])
                ->post($this->endpoint('tokenized-checkout/payment/create'), [
                    'payerReference' => $reference,
                    'callbackURL' => $callbackUrl,
                    'amount' => (string) $amount,
                    'currency' => 'BDT',
                    'intent' => 'sale',
                    'merchantInvoiceNumber' => $reference,
                ]);

            return [
                'ok' => $response->successful(),
                'payment_id' => $response->json('paymentId') ?? $response->json('paymentID'),
                'url' => $response->json('bkashURL') ?? $response->json('bKashURL'),
                'message' => $response->json('errorMessageEn') ?? $response->json('statusMessage'),
            ];
        } catch (\Throwable $e) {
            Log::error('[bKash] create request failed', ['exception' => $e::class]);

            return ['ok' => false, 'message' => __t('bKash-এ সংযোগ ব্যর্থ।')];
        }
    }

    public function execute(string $paymentId): ?array
    {
        $token = $this->grantToken();
        if (! $token) {
            return null;
        }

        $config = PaymentConfig::bkash();

        try {
            $response = Http::acceptJson()->asJson()->withToken($token)->withHeaders(['X-App-Key' => $config['app_key']])
                ->post($this->endpoint('tokenized-checkout/payment/execute'), ['paymentId' => $paymentId]);

            return $response->successful() ? ($response->json() ?? null) : null;
        } catch (\Throwable $e) {
            Log::error('[bKash] execute request failed', ['exception' => $e::class]);

            return null;
        }
    }

    private function endpoint(string $path): string
    {
        return rtrim(PaymentConfig::bkash()['base_url'], '/').'/'.ltrim($path, '/');
    }
}
