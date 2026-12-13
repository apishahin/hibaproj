<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Services\Payment\PaymentService;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function create()
    {
        return view('member.donate', [
            'title' => __t('তহবিলে সহযোগিতা — হীবা'),
            'heading' => __t('তহবিলে সহযোগিতা করুন'),
            'subheading' => __t('স্বচ্ছ ও যাচাইকৃত কমিউনিটি তহবিল'),
            'campaigns' => Campaign::where('status', 'active')->get(),
            'liveMode' => \App\Support\PaymentConfig::live(),
            // v23 — UddoktaPay কী দেওয়া থাকলে তবেই অপশনটি দেখাই
            'uddoktaEnabled' => \App\Support\PaymentConfig::uddoktapayEnabled(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:50', 'max:500000'],
            'gateway' => ['required', 'in:bkash,sslcommerz,uddoktapay,manual'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        $donation = $this->payments->createDonation($data + [
            'is_anonymous' => $request->boolean('is_anonymous'),
        ], $request->user()->id);

        // ম্যানুয়াল (বিকাশে সরাসরি পাঠানো) হলে অ্যাডমিন যাচাই করবেন
        if ($donation->gateway === 'manual') {
            return redirect()->route('donations.show', $donation->reference)
                ->with('status', __t('অনুদানের রেফারেন্স তৈরি হয়েছে: ').$donation->reference.__t(' — নির্দেশনা অনুসরণ করুন।'));
        }

        return redirect()->route('payments.start', $donation->reference);
    }

    /**
     * v23 — সদস্য নিজেই অনুদান ফেরতের আবেদন করেন।
     * অনুমোদন লাগলে অ্যাডমিন প্যানেল থেকে নিষ্পত্তি হয়, নাহলে সাথে সাথেই প্রসেস হয়।
     */
    public function requestRefund(Request $request, Donation $donation, \App\Services\Payment\RefundService $refunds)
    {
        abort_unless($donation->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'in:gateway,manual'],
            'reason' => ['required', 'string', 'min:5', 'max:300'],
        ], [], ['amount' => __t('পরিমাণ'), 'reason' => __t('কারণ')]);

        try {
            $refund = $refunds->request($donation, (float) $data['amount'], $data['reason'], $data['method'], $request->user());
        } catch (\App\Services\Payment\RefundException $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }

        $message = $refund->status === 'completed'
            ? __t('৳ ') . \App\Support\Locale::number(number_format((float) $refund->amount)) . __t(' ফেরত দেওয়া হয়েছে।')
            : __t('ফেরতের আবেদন জমা হয়েছে — প্রশাসন যাচাই করে টাকা পাঠাবেন।');

        return redirect()->route('donations.show', $donation->reference)->with('status', $message);
    }

    /** অনুদানের অবস্থা (গ্রহীতার নিজের) */
    public function show(Donation $donation)
    {
        return view('member.donation-show', [
            'title' => __t('অনুদানের অবস্থা — হীবা'),
            'heading' => __t('অনুদানের অবস্থা'),
            'subheading' => __t('রেফারেন্স ').$donation->reference,
            'donation' => $donation->load('campaign'),
            'liveMode' => \App\Support\PaymentConfig::live(),
            'refundsEnabled' => \App\Services\Payment\RefundService::enabled(),
            'refunds' => $donation->refunds()->latest()->get(),
            // অপেক্ষমাণ আবেদনের টাকা বাদ দিয়ে এখন যা চাওয়া যাবে
            'refundAvailable' => max(0, $donation->refundableAmount() - (float) $donation->refunds()->where('status', 'pending')->sum('amount')),
        ]);
    }
}
