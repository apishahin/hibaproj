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

        return new PaymentRedirect($result['url'], true);
    }

    public function verify(array $payload): PaymentResult
    {
        $invoiceId = $payload['invoice_id'] ?? null;

        if (! $invoiceId) {
            return PaymentResult::fail(__t('invoice_id পাওয়া যায়নি।'), $payload);
        }

        $check = $this->gateway->verify((string) $invoiceId);

        if (($check['status'] ?? '') === 'COMPLETED' && $check['ok']) {
            return PaymentResult::ok($check['trx'] ?? null, array_merge($payload, [
                'uddoktapay' => $check['raw'] ?? [],
                'payment_method' => $check['method'] ?? null,
                'paid_amount' => $check['amount'] ?? null,
            ]));
        }

        return PaymentResult::fail($check['message'] ?? __t('UddoktaPay পেমেন্ট সম্পন্ন হয়নি।'), array_merge($payload, [
            'uddoktapay' => $check['raw'] ?? [],
        ]));
    }
}
