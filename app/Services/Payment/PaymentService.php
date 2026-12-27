<?php

namespace App\Services\Payment;

use App\Models\Donation;
use App\Models\WebhookEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * অনুদানের পুরো জীবনচক্র এক জায়গা থেকে:
 *   pending → (গেটওয়ে) → completed / failed → লেজারে প্রকাশ
 */
class PaymentService
{
    public function __construct(
        private DemoGateway $demo,
        private BkashGateway $bkash,
        private SslcommerzGateway $sslcommerz,
        private UddoktapayGateway $uddoktapay,
    ) {}

    public function gatewayFor(string $name): PaymentGateway
    {
        // লাইভ মোডে থাকলে খরচকারী গেটওয়ে, নাহলে নিরাপদ ডেমো — সবই অ্যাডমিন সেটিংস দিয়ে নিয়ন্ত্রিত
        if (\App\Support\PaymentConfig::live()) {
            return $this->realGateway($name);
        }

        return $this->demo;
    }

    private function realGateway(string $name): PaymentGateway
    {
        return match ($name) {
            'bkash' => $this->bkash->enabled()
                ? new BkashGatewayAdapter($this->bkash)
                : throw new \RuntimeException(__t('bKash চালু নেই — অ্যাডমিন প্যানেল → সেটিংস → পেমেন্ট API থেকে ক্রেডেনশিয়াল দিন।')),
            // v23 — UddoktaPay: bKash / Nagad / Rocket / Upay / ব্যাংক একসাথে
            'uddoktapay' => $this->uddoktapay->enabled()
                ? new UddoktapayGatewayAdapter($this->uddoktapay)
                : throw new PaymentException(__t('UddoktaPay চালু নেই — অ্যাডমিন প্যানেল → সেটিংস → পেমেন্ট API থেকে API key ও Base URL দিন।')),
            'sslcommerz' => $this->sslcommerz->enabled()
                ? new SslcommerzGatewayAdapter($this->sslcommerz)
                : throw new \RuntimeException(__t('SSLCommerz চালু নেই — অ্যাডমিন প্যানেল → সেটিংস → পেমেন্ট API থেকে Store ID ও Password দিন।')),
            default => $this->demo,
        };
    }

    public function createDonation(array $data, ?int $userId = null): Donation
    {
        // ১) আগে রেকর্ড তৈরি — গেটওয়ে ব্যর্থ হলেও অনুদানটি pending হিসেবে থেকে যায়
        $donation = Donation::create($data + [
            'user_id' => $userId,
            'reference' => $this->uniqueReference(),
            'transaction_id' => 'HBA-'.strtoupper(Str::random(10)),
            'currency' => 'BDT',
            'status' => 'pending',
        ]);

        // ২) তারপর গেটওয়েতে পাঠানো — ডেমোতে নিজের পাতা, লাইভে বাইরের URL
        try {
            $redirect = $this->gatewayFor($donation->gateway)->start($donation);
            $donation->update([
                'payment_url' => $redirect->url,
                'payload' => array_merge((array) $donation->payload, [
                    'redirect_error' => null,
                    'redirect_external' => $redirect->external,
                    ...($redirect->gatewayReference ? ['uddoktapay_invoice' => $redirect->gatewayReference] : []),
                ]),
            ]);
        } catch (\Throwable $e) {
            Log::warning('[payment] gateway start failed for '.$donation->reference.': '.$e->getMessage());
            $donation->update([
                'payment_url' => route('donations.show', $donation->reference),
                'payload' => array_merge((array) $donation->payload, [
                    'redirect_error' => $e->getMessage(),
                    'redirect_external' => false,
                ]),
            ]);
        }

        return $donation->fresh();
    }

    /** গেটওয়ে/ডেমো থেকে ফেরত আসা পে-লোড প্রসেস করে */
    public function handleCallback(Donation $donation, array $payload): PaymentResult
    {
        if ($donation->status === 'completed') {
            return PaymentResult::ok($donation->gateway_trx_id, (array) $donation->payload);
        }
        if ($donation->status !== 'pending') {
            return PaymentResult::reject(__t('এই অনুদানের পেমেন্ট আর অপেক্ষমাণ নেই।'), $payload);
        }

        $event = WebhookEvent::record($donation->gateway, $payload);

        $result = $this->gatewayFor($donation->gateway)->verify($payload, $donation);

        if ($result->success) {
            $this->markCompleted($donation, $result);
        } elseif ($result->status === 'failed') {
            $this->markFailed($donation, $result->message ?? __t('পেমেন্ট ব্যর্থ হয়েছে'));
        }

        // ইভেন্ট রেকর্ডটি ব্যবহার হয়েছে — ডুপ্লিকেট ধরা পড়লে কিছুই বদলায় না
        Log::info('payment.callback', ['donation' => $donation->reference, 'event' => $event->id, 'ok' => $result->success]);

        return $result;
    }

    public function markCompleted(Donation $donation, PaymentResult $result): Donation
    {
        DB::transaction(function () use ($donation, $result) {
            $locked = Donation::whereKey($donation->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'pending') {
                return;
            }

            $locked->update([
                'status' => 'completed',
                'gateway_trx_id' => $result->gatewayTrxId,
                'payload' => $result->raw,
                'verified_at' => now(),
                'published_to_public_ledger' => true,
            ]);

            if ($locked->campaign) {
                $locked->campaign->increment('raised_amount', (float) $locked->amount);
                $locked->campaign->increment('current_pledges');
            }
        });

        return $donation->refresh();
    }

    public function markFailed(Donation $donation, string $reason): Donation
    {
        DB::transaction(function () use ($donation, $reason) {
            $locked = Donation::whereKey($donation->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === 'pending') {
                $locked->update(['status' => 'failed', 'failure_reason' => $reason]);
            }
        });

        return $donation->refresh();
    }

    private function uniqueReference(): string
    {
        do {
            $ref = 'HB-D-'.strtoupper(Str::random(6));
        } while (Donation::where('reference', $ref)->exists());

        return $ref;
    }
}
