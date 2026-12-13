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
            return new PaymentRedirect(route('donations.show', $donation->reference), false);
        }

        return new PaymentRedirect($result['url'], true);
    }

    public function verify(array $payload): PaymentResult
    {
        $status = strtolower((string) ($payload['ssl_status'] ?? $payload['status'] ?? ''));

        if (! in_array($status, ['success', 'valid', 'validated'], true)) {
            return new PaymentResult(false, null, __t('SSLCommerz পেমেন্ট সম্পন্ন হয়নি (').$status.').', $payload, 'failed');
        }

        $valId = (string) ($payload['val_id'] ?? '');
        if (blank($valId) || ! $this->gateway->validate($valId)) {
            return new PaymentResult(false, null, __t('SSLCommerz যাচাই ব্যর্থ হয়েছে।'), $payload, 'failed');
        }

        return PaymentResult::ok((string) ($payload['bank_tran_id'] ?? $payload['tran_id'] ?? $valId), $payload);
    }
}
