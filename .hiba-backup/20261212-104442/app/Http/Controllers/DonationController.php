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
            'title' => 'তহবিলে সহযোগিতা — হীবা',
            'heading' => 'তহবিলে সহযোগিতা করুন',
            'subheading' => 'স্বচ্ছ ও যাচাইকৃত কমিউনিটি তহবিল',
            'campaigns' => Campaign::where('status', 'active')->get(),
            'liveMode' => \App\Support\PaymentConfig::live(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:50', 'max:500000'],
            'gateway' => ['required', 'in:bkash,sslcommerz,manual'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        $donation = $this->payments->createDonation($data + [
            'is_anonymous' => $request->boolean('is_anonymous'),
        ], $request->user()->id);

        // ম্যানুয়াল (বিকাশে সরাসরি পাঠানো) হলে অ্যাডমিন যাচাই করবেন
        if ($donation->gateway === 'manual') {
            return redirect()->route('donations.show', $donation->reference)
                ->with('status', 'অনুদানের রেফারেন্স তৈরি হয়েছে: '.$donation->reference.' — নির্দেশনা অনুসরণ করুন।');
        }

        return redirect()->route('payments.start', $donation->reference);
    }

    /** অনুদানের অবস্থা (গ্রহীতার নিজের) */
    public function show(Donation $donation)
    {
        return view('member.donation-show', [
            'title' => 'অনুদানের অবস্থা — হীবা',
            'heading' => 'অনুদানের অবস্থা',
            'subheading' => 'রেফারেন্স '.$donation->reference,
            'donation' => $donation->load('campaign'),
            'liveMode' => \App\Support\PaymentConfig::live(),
        ]);
    }
}
