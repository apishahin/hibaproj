<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\Payment\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    /** গেটওয়ে (বা ডেমো) পেমেন্ট পাতায় পাঠানো */
    public function start(Donation $donation)
    {
        abort_unless($donation->user_id === auth()->id() || (auth()->user()?->isAdmin() ?? false), 403);
        abort_unless($donation->status === 'pending', 404);

        $redirect = $this->payments->gatewayFor($donation->gateway)->start($donation);

        return $redirect->external
            ? redirect()->away($redirect->url)
            : redirect($redirect->url);
    }

    /** ডেমো/স্যান্ডবক্স পেমেন্ট পাতা — আসল গেটওয়ের অনুকরণ */
    public function demo(Donation $donation)
    {
        abort_unless($donation->user_id === auth()->id() || (auth()->user()?->isAdmin() ?? false), 403);
        abort_unless($donation->status === 'pending', 404);

        return view('member.payment-demo', [
            'title' => 'পেমেন্ট — হীবা',
            'donation' => $donation->load('campaign'),
        ]);
    }

    /** ডেমোতে "পেমেন্ট নিশ্চিত করুন" → আসল কলব্যাক ফ্লো-ই চালায় */
    public function confirm(Request $request, Donation $donation)
    {
        abort_unless($donation->user_id === auth()->id() || (auth()->user()?->isAdmin() ?? false), 403);
        abort_unless($donation->status === 'pending', 404);

        $outcome = $request->input('outcome', 'success');

        $result = $outcome === 'fail'
            ? $this->payments->handleCallback($donation, ['demo' => true, 'outcome' => 'fail'])
            : $this->payments->handleCallback($donation, ['demo' => true, 'outcome' => 'success', 'amount' => (string) $donation->amount]);

        return redirect()->route('donations.show', $donation->reference)
            ->with('status', $result->success
                ? 'পেমেন্ট সফল হয়েছে। ধন্যবাদ — রেফারেন্স '.$donation->reference.'. লেনদেনটি সর্বজনীন লেজারে প্রকাশিত হয়েছে।'
                : 'পেমেন্ট সম্পন্ন হয়নি: '.($result->message ?? 'অজানা কারণ'));
    }

    /** আসল গেটওয়ের কলব্যাক (বিকাশ / SSLCommerz) — এখন ডেমো মোডে অকার্যকর */
    public function callback(Request $request, string $gateway)
    {
        abort_unless(in_array($gateway, ['bkash', 'sslcommerz'], true), 404);
        abort_unless(\App\Support\PaymentConfig::live(), 404, 'লাইভ পেমেন্ট বন্ধ আছে।');

        $donation = Donation::where('reference', $request->input('reference'))->firstOrFail();
        $result = $this->payments->handleCallback($donation, $request->all());

        return redirect()->route('donations.show', $donation->reference)
            ->with('status', $result->success ? 'পেমেন্ট সফল হয়েছে।' : 'পেমেন্ট ব্যর্থ: '.$result->message);
    }
}
