<?php

namespace App\Services\Payment;

use App\Models\Donation;

/**
 * ডেমো/স্যান্ডবক্স গেটওয়ে — ইন্টারনেট বা ক্রেডেনশিয়াল ছাড়াই পুরো ফ্লো দেখানো যায়।
 *
 * বাস্তব ফ্লো যেভাবে চলে:
 *   POST /donate → pending donation → গেটওয়ে → callback → verify → completed + লেজার
 * ডেমোও ঠিক একই পথে চলে, শুধু গেটওয়ের বদলে হিবার নিজের একটা পেমেন্ট পাতা।
 * ফলে পরে শুধু `.env`-এ PAYMENT_LIVE=true করলেই আসল গেটওয়ে বসে যাবে — UI বদলাতে হবে না।
 */
class DemoGateway implements PaymentGateway
{
    public function start(Donation $donation): PaymentRedirect
    {
        return new PaymentRedirect(route('payment.demo.show', $donation->reference), false);
    }

    public function verify(array $payload, ?Donation $donation = null): PaymentResult
    {
        // ডেমোতে ব্যবহারকারী "বাতিল" চাপলে ব্যর্থ ধরা হয় — আসল গেটওয়ের মতোই
        if (($payload['outcome'] ?? 'success') === 'fail') {
            return PaymentResult::fail(__t('ব্যবহারকারী পেমেন্ট বাতিল করেছেন।'), $payload);
        }

        return PaymentResult::ok('DEMO-'.strtoupper(substr(md5((string) microtime(true)), 0, 10)), $payload);
    }
}
