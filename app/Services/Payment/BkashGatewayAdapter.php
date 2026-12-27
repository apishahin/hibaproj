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
        $callback = (string) (settings('payment.bkash_callback_url') ?: config('payment.bkash.callback'));
        $callbackUrl = str_starts_with($callback, 'http://') || str_starts_with($callback, 'https://')
            ? $callback
            : url('/payment/bkash/callback');
        $callbackUrl .= (str_contains($callbackUrl, '?') ? '&' : '?').http_build_query(['reference' => $donation->reference]);

        $result = $this->gateway->create($donation->reference, (int) $donation->amount, $callbackUrl);

        if (! ($result['ok'] ?? false) || empty($result['url'])) {
            throw new PaymentException($result['message'] ?? __t('bKash শুরু করা যায়নি'));
        }

        return new PaymentRedirect($result['url'], true);
    }

    public function verify(array $payload, ?Donation $donation = null): PaymentResult
    {
        $paymentId = $payload['paymentID'] ?? null;

        if (! $paymentId || $donation === null) {
            return PaymentResult::reject(__t('bKash paymentID বা অনুদানের তথ্য পাওয়া যায়নি।'), $payload);
        }

        $verified = $this->gateway->execute((string) $paymentId);
        if (! $verified || ($verified['transactionStatus'] ?? null) !== 'Completed') {
            return PaymentResult::reject(__t('bKash পেমেন্ট যাচাই সম্পন্ন হয়নি।'), ['callback' => $payload, 'execute' => $verified ?? []]);
        }

        $amountMatches = isset($verified['amount'])
            && abs((float) $verified['amount'] - (float) $donation->amount) < 0.01;
        $currencyMatches = strtoupper((string) ($verified['currency'] ?? '')) === 'BDT';
        $reference = (string) ($verified['merchantInvoiceNumber'] ?? $verified['payerReference'] ?? '');
        $referenceMatches = $reference !== '' && hash_equals($donation->reference, $reference);

        if (! $amountMatches || ! $currencyMatches || ! $referenceMatches) {
            return PaymentResult::reject(__t('bKash যাচাইকৃত reference, পরিমাণ বা মুদ্রা অনুদানের সঙ্গে মেলেনি।'), [
                'callback' => $payload,
                'execute' => $verified,
            ]);
        }

        return PaymentResult::ok((string) ($verified['trxId'] ?? $verified['trxID'] ?? $verified['paymentId'] ?? $verified['paymentID'] ?? $paymentId), [
            'callback' => $payload,
            'verified' => $verified,
        ]);
    }
}
