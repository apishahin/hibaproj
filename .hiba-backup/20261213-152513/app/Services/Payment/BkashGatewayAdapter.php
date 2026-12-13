<?php

namespace App\Services\Payment;

use App\Models\Donation;

/**
 * BkashGateway-কে PaymentGateway ইন্টারফেসে মোড়ক করে, যাতে PaymentService
 * অপরিবর্তিত থাকে। ডেমোতে কখনোই ব্যবহৃত হয় না (payment.live=true + bkash_enabled=true লাগে)।
 */
class BkashGatewayAdapter implements PaymentGateway
{
    public function __construct(private readonly BkashGateway $gateway) {}

    public function start(Donation $donation): PaymentRedirect
    {
        $result = $this->gateway->create(
            $donation->reference,
            (int) $donation->amount,
            url(config('payment.bkash.callback')).'?ref='.$donation->reference,
        );

        if (! ($result['ok'] ?? false) || empty($result['url'])) {
            return new PaymentRedirect(route('donations.show', $donation->reference), $result['message'] ?? __t('bKash শুরু করা যায়নি'));
        }

        return new PaymentRedirect($result['url'], true);
    }

    public function verify(array $payload): PaymentResult
    {
        $paymentId = $payload['paymentID'] ?? null;

        if (! $paymentId) {
            return new PaymentResult(false, __t('paymentID পাওয়া যায়নি'), $payload);
        }

        $ok = $this->gateway->execute($paymentId);

        return new PaymentResult($ok, $ok ? __t('bKash পেমেন্ট সফল') : __t('bKash পেমেন্ট ব্যর্থ'), $payload);
    }
}
