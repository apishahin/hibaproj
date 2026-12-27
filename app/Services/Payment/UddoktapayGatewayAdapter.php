<?php

namespace App\Services\Payment;

use App\Models\Donation;

/**
 * UddoktapayGateway-কে PaymentGateway চুক্তিতে মোড়ক করে, যাতে PaymentService-এ
 * আলাদা শাখা লাগে না। বাকি গেটওয়ের মতোই ডেমোতে ব্যবহৃত হয় না।
 */
class UddoktapayGatewayAdapter implements PaymentGateway
{
    public function __construct(private readonly UddoktapayGateway $gateway) {}

    public function start(Donation $donation): PaymentRedirect
    {
        $result = $this->gateway->create($donation);

        if (! ($result['ok'] ?? false) || empty($result['url'])) {
            // গেটওয়ে পাতার বদলে নিজের অনুদান-পাতায় ফেরত — কারণটা PaymentService পে-লোডে রেখে দেয়
            throw new PaymentException($result['message'] ?? __t('UddoktaPay শুরু করা যায়নি।'));
        }

        return new PaymentRedirect($result['url'], true, 'GET', $result['raw']['invoice_id'] ?? null);
    }

    public function verify(array $payload, ?Donation $donation = null): PaymentResult
    {
        $invoiceId = $payload['invoice_id'] ?? null;

        if (! $invoiceId) {
            return PaymentResult::reject(__t('invoice_id পাওয়া যায়নি।'), $payload);
        }

        $check = $this->gateway->verify((string) $invoiceId);

        $metadataReference = data_get($check, 'raw.metadata.reference');
        $invoiceMatches = hash_equals((string) $invoiceId, (string) ($check['invoice_id'] ?? ''));
        $amountMatches = $donation !== null
            && isset($check['amount'])
            && abs((float) $check['amount'] - (float) $donation->amount) < 0.01;
        // Checkout metadata is our server-side binding between this invoice and this donation.
        $referenceMatches = $donation !== null
            && $metadataReference !== null
            && hash_equals($donation->reference, (string) $metadataReference);

        if (($check['status'] ?? '') === 'COMPLETED' && $check['ok'] && $invoiceMatches && $amountMatches && $referenceMatches) {
            return PaymentResult::ok($check['trx'] ?? null, array_merge($payload, [
                'uddoktapay' => $check['raw'] ?? [],
                'payment_method' => $check['method'] ?? null,
                'paid_amount' => $check['amount'] ?? null,
            ]));
        }

        $failure = ! ($check['ok'] ?? false)
            ? ($check['message'] ?? __t('UddoktaPay পেমেন্ট সম্পন্ন হয়নি।'))
            : __t('UddoktaPay যাচাইকৃত invoice, পরিমাণ বা অনুদানের তথ্য মেলেনি।');

        $raw = array_merge($payload, ['uddoktapay' => $check['raw'] ?? []]);
        if ($invoiceMatches && $referenceMatches
            && in_array(strtoupper((string) ($check['status'] ?? '')), ['FAILED', 'CANCELLED', 'EXPIRED'], true)) {
            return PaymentResult::fail($failure, $raw);
        }

        return PaymentResult::reject($failure, $raw);
    }
}
