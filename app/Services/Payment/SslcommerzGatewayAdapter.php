<?php

namespace App\Services\Payment;

use App\Models\Donation;

/** SslcommerzGateway-কে PaymentGateway ইন্টারফেসে মোড়ক করে */
class SslcommerzGatewayAdapter implements PaymentGateway
{
    public function __construct(private readonly SslcommerzGateway $gateway) {}

    public function start(Donation $donation): PaymentRedirect
    {
        $donor = $donation->user;
        $base = settings('payment.sslcz_callback_url') ?: url('/payment/sslcommerz/callback');
        $callback = $base.(str_contains($base, '?') ? '&' : '?').'reference='.$donation->reference;

        $result = $this->gateway->create([
            'total_amount' => (string) $donation->amount,
            'tran_id' => $donation->reference,
            'success_url' => $callback.'&ssl_status=success',
            'fail_url' => $callback.'&ssl_status=fail',
            'cancel_url' => $callback.'&ssl_status=cancel',
            'ipn_url' => settings('payment.sslcz_callback_url') ?: url('/payment/sslcommerz/callback'),
            'cus_name' => $donor?->name ?? __t('হীবা দাতা'),
            'cus_email' => $donor?->email ?? 'donor@hiba.test',
            'cus_phone' => $donor?->phone ?? '01700000000',
            'cus_add1' => __t('ঢাকা'),
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
            'value_a' => $donation->reference,
        ]);

        if (! ($result['ok'] ?? false) || empty($result['url'])) {
            throw new PaymentException($result['message'] ?? __t('SSLCommerz শুরু করা যায়নি।'));
        }

        return new PaymentRedirect($result['url'], true);
    }

    public function verify(array $payload, ?Donation $donation = null): PaymentResult
    {
        $status = strtolower((string) ($payload['ssl_status'] ?? $payload['status'] ?? ''));

        if (! in_array($status, ['success', 'valid', 'validated'], true)) {
            return PaymentResult::reject(__t('SSLCommerz পেমেন্ট সম্পন্ন হয়নি (').$status.').', $payload);
        }

        $valId = (string) ($payload['val_id'] ?? '');
        $validated = blank($valId) ? null : $this->gateway->validate($valId);
        if (! $validated) {
            return PaymentResult::reject(__t('SSLCommerz যাচাই ব্যর্থ হয়েছে।'), $payload);
        }

        $amountMatches = $donation !== null
            && isset($validated['amount'])
            && abs((float) $validated['amount'] - (float) $donation->amount) < 0.01;
        $currencyMatches = strtoupper((string) ($validated['currency'] ?? '')) === 'BDT';
        $referenceMatches = $donation !== null
            && hash_equals($donation->reference, (string) ($validated['tran_id'] ?? ''));

        if (! $amountMatches || ! $currencyMatches || ! $referenceMatches) {
            return PaymentResult::reject(__t('SSLCommerz যাচাইকৃত reference, পরিমাণ বা মুদ্রা অনুদানের সঙ্গে মেলেনি।'), [
                'callback' => $payload,
                'validated' => $validated,
            ]);
        }

        return PaymentResult::ok((string) ($validated['bank_tran_id'] ?? $validated['tran_id'] ?? $valId), [
            'callback' => $payload,
            'validated' => $validated,
        ]);
    }
}
