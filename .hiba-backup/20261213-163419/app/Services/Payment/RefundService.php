<?php

namespace App\Services\Payment;

use App\Models\AuditLog;
use App\Models\Donation;
use App\Models\DonationRefund;
use App\Models\User;
use App\Notifications\HibaNotice;
use App\Services\Notify\Notifier;
use App\Support\Settings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * v23 — অনুদান ফেরত (রিফান্ড)।
 *
 * দুই পথ:
 *   গেটওয়ে API — UddoktaPay-তে সরাসরি রিফান্ড রিকোয়েস্ট (টাকা নিজে থেকেই ফিরে যায়)
 *   ম্যানুয়াল   — অ্যাডমিন বিকাশ/ব্যাংকে টাকা পাঠিয়ে ট্রানজেকশন নম্বর লিখে দেন
 *
 * নিরাপত্তার নিয়ম:
 *   • শুধু যাচাইকৃত (completed) অনুদান ফেরত যায়
 *   • ফেরতের পরিমাণ কখনোই অবশিষ্ট টাকার বেশি হতে পারে না
 *   • চাইলে অ্যাডমিনের অনুমোদন লাগে (payment.refund_requires_approval)
 *   • প্রতিটি ধাপ অডিট লগে ও রিফান্ড ইতিহাসে থাকে; ক্যাম্পেইনের মোট টাকা কমে যায়
 */
class RefundService
{
    public function __construct(private UddoktapayGateway $uddoktapay) {}

    public static function enabled(): bool
    {
        // সেটিংস ডাটাবেসে JSON হিসেবে থাকে — তাই filter_var দিয়ে নিরাপদে পড়ি
        return filter_var(Settings::get('payment.refund_enabled', true), FILTER_VALIDATE_BOOLEAN);
    }

    public static function needsApproval(): bool
    {
        return filter_var(Settings::get('payment.refund_requires_approval', true), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * নতুন রিফান্ডের অনুরোধ তৈরি করে।
     * অনুমোদন লাগলে pending অবস্থায় থাকে, নাহলে সাথে সাথেই প্রসেস হয়।
     */
    public function request(Donation $donation, float $amount, string $reason, string $method = 'gateway', ?User $actor = null): DonationRefund
    {
        if (! self::enabled()) {
            throw new RefundException(__t('রিফান্ড ব্যবস্থা এখন বন্ধ আছে (সেটিংস → পেমেন্ট API)।'));
        }

        if ($donation->status !== 'completed') {
            throw new RefundException(__t('শুধু যাচাইকৃত অনুদান ফেরত দেওয়া যায়।'));
        }

        if (! $donation->withinRefundWindow()) {
            throw new RefundException(__t('ফেরত দেওয়ার সময়সীমা (').\App\Support\Locale::number((string) Settings::get('payment.refund_window_days', 30)).__t(' দিন) পার হয়ে গেছে — চাইলে ম্যানুয়াল রিফান্ড দিন।'));
        }

        $amount = round($amount, 2);
        $refundable = $donation->refundableAmount();

        if ($amount <= 0) {
            throw new RefundException(__t('ফেরতের পরিমাণ শূন্যের বেশি হতে হবে।'));
        }

        if ($amount > $refundable + 0.001) {
            throw new RefundException(__t('সর্বোচ্চ ৳ ').\App\Support\Locale::number(number_format($refundable, 2)).__t(' ফেরত দেওয়া যাবে — এর বেশি নয়।'));
        }

        if ($method === 'gateway' && ! $this->gatewayCanRefund($donation)) {
            throw new RefundException(__t('এই অনুদানটি গেটওয়ে দিয়ে ফেরত দেওয়া যাবে না (').$donation->gatewayLabel().__t(') — ম্যানুয়াল রিফান্ড বেছে নিন।'));
        }

        $refund = DB::transaction(function () use ($donation, $amount, $reason, $method, $actor) {
            $pending = $donation->refunds()->where('status', 'pending')->sum('amount');
            if (((float) $pending + $amount) > $donation->refundableAmount() + 0.001) {
                throw new RefundException(__t('আগের একটি রিফান্ড এখনো অনুমোদনের অপেক্ষায় আছে — সেটি আগে নিষ্পত্তি করুন।'));
            }

            return $donation->refunds()->create([
                'amount' => $amount,
                'method' => $method,
                'channel' => $method === 'gateway' ? $donation->gateway : 'manual',
                'status' => 'pending',
                'reason' => $reason,
                'initiated_by' => $actor?->id,
            ]);
        });

        AuditLog::record('donation.refund_requested', $actor?->id, Donation::class, $donation->id, [
            'refund_id' => $refund->id, 'amount' => $amount, 'method' => $method,
        ]);

        if (! self::needsApproval()) {
            return $this->process($refund, $actor);
        }

        return $refund;
    }

    /** অনুমোদন → সাথে সাথে গেটওয়ে/ম্যানুয়াল প্রসেস */
    public function approve(DonationRefund $refund, User $approver, ?string $referenceNo = null): DonationRefund
    {
        if ($refund->status !== 'pending') {
            throw new RefundException(__t('এই রিফান্ডটি আর অপেক্ষমাণ নেই।'));
        }

        $refund->update(['approved_by' => $approver->id]);

        return $this->process($refund, $approver, $referenceNo);
    }

    public function reject(DonationRefund $refund, User $actor, string $reason = ''): DonationRefund
    {
        if ($refund->status !== 'pending') {
            throw new RefundException(__t('এই রিফান্ডটি আর অপেক্ষমাণ নেই।'));
        }

        $refund->update([
            'status' => 'failed',
            'failure_reason' => $reason !== '' ? $reason : __t('অ্যাডমিন অনুরোধটি বাতিল করেছেন।'),
            'approved_by' => $actor->id,
        ]);

        AuditLog::record('donation.refund_rejected', $actor->id, Donation::class, $refund->donation_id, ['refund_id' => $refund->id]);

        return $refund->refresh();
    }

    /** আসল কাজ: গেটওয়ে কল অথবা ম্যানুয়াল সম্পন্ন চিহ্নিতকরণ */
    public function process(DonationRefund $refund, ?User $actor = null, ?string $referenceNo = null): DonationRefund
    {
        $donation = $refund->donation;

        if ($refund->method === 'manual') {
            // ম্যানুয়াল — অ্যাডমিন নিজেই টাকা পাঠিয়েছেন; রেফারেন্স নম্বর রাখা হয়
            return $this->complete($refund, $referenceNo ?? $refund->reference_no, ['manual' => true]);
        }

        // গেটওয়ে API
        $gateway = $donation->gateway;

        if ($gateway !== 'uddoktapay') {
            throw new RefundException(__t('এই গেটওয়ের জন্য স্বয়ংক্রিয় রিফান্ড নেই — ম্যানুয়াল রিফান্ড ব্যবহার করুন।'));
        }

        $result = $this->uddoktapay->refund(
            $donation,
            (float) $refund->amount,
            (string) $refund->reason,
        );

        if (! $result['ok']) {
            // গেটওয়ের ইংরেজি বার্তার পাশে বাংলা নির্দেশনা
            $friendly = __t('গেটওয়ে ফেরত দিতে পারেনি (').$result['message'].__t(') — ম্যানুয়াল রিফান্ড ব্যবহার করুন।');
            $refund->update([
                'status' => 'failed',
                'failure_reason' => $friendly,
                'payload' => $result['raw'] ?? [],
                'processed_at' => now(),
            ]);

            AuditLog::record('donation.refund_failed', $actor?->id, Donation::class, $donation->id, [
                'refund_id' => $refund->id, 'message' => $result['message'],
            ]);
            Log::warning('[refund] gateway refund failed', ['donation' => $donation->reference, 'refund' => $refund->id]);

            throw new RefundException($friendly);
        }

        return $this->complete($refund, $result['raw']['refund_id'] ?? $result['raw']['transaction_id'] ?? null, $result['raw'] ?? []);
    }

    /** সফল রিফান্ড: ইতিহাস, অনুদানের সারি ও ক্যাম্পেইনের হিসাব একসাথে হালনাগাদ */
    private function complete(DonationRefund $refund, ?string $gatewayRef, array $payload): DonationRefund
    {
        $donation = $refund->donation;

        DB::transaction(function () use ($refund, $donation, $gatewayRef, $payload) {
            $refund->update([
                'status' => 'completed',
                'gateway_ref' => $gatewayRef,
                'payload' => $payload,
                'processed_at' => now(),
            ]);

            $totalRefunded = (float) $donation->refunds()->where('status', 'completed')->sum('amount');
            $fullyRefunded = $totalRefunded + 0.001 >= (float) $donation->amount;

            $donation->update([
                'refund_amount' => $totalRefunded,
                'refunded_at' => $fullyRefunded ? now() : $donation->refunded_at,
                // পুরো টাকা ফেরত গেলে অনুদান আর লেজারে থাকবে না
                'status' => $fullyRefunded ? 'refunded' : 'completed',
                'published_to_public_ledger' => ! $fullyRefunded,
            ]);

            if ($donation->campaign) {
                $donation->campaign->decrement('raised_amount', (float) $refund->amount);
                if ($fullyRefunded) {
                    $donation->campaign->decrement('current_pledges');
                }
            }
        });

        AuditLog::record('donation.refunded', $refund->approved_by ?? $refund->initiated_by, Donation::class, $donation->id, [
            'refund_id' => $refund->id, 'amount' => (float) $refund->amount, 'fully' => $donation->fresh()->status === 'refunded',
        ]);

        // সহযোগীকে জানাই
        if ($donation->user) {
            try {
                Notifier::send(
                    $donation->user,
                    new HibaNotice(
                        __t('অনুদান ফেরত দেওয়া হয়েছে'),
                        __t('৳ ').\App\Support\Locale::number(number_format((float) $refund->amount)).__t(' আপনার অনুদান থেকে ফেরত দেওয়া হয়েছে (রেফারেন্স ').$donation->reference.').',
                        'currency_exchange',
                        route('donations.show', $donation->reference),
                        Notifier::TYPE_ACCOUNT,
                    ),
                    Notifier::TYPE_ACCOUNT,
                );
            } catch (\Throwable $e) {
                Log::info('[refund] notification skipped: '.$e->getMessage());
            }
        }

        return $refund->refresh();
    }

    public function gatewayCanRefund(Donation $donation): bool
    {
        if ($donation->gateway !== 'uddoktapay') {
            return false;
        }

        // গেটওয়ের transaction_id / payment_method ছাড়া API রিফান্ড সম্ভব নয়
        $info = (array) ($donation->payload['uddoktapay'] ?? []);

        return $this->uddoktapay->canRefund() && filled($info['transaction_id'] ?? null);
    }
}
