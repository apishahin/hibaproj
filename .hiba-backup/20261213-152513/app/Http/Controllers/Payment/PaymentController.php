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
            'title' => __t('পেমেন্ট — হীবা'),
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
                ? __t('পেমেন্ট সফল হয়েছে। ধন্যবাদ — রেফারেন্স ').$donation->reference.__t('. লেনদেনটি সর্বজনীন লেজারে প্রকাশিত হয়েছে।')
                : __t('পেমেন্ট সম্পন্ন হয়নি: ').($result->message ?? __t('অজানা কারণ')));
    }

    /**
     * আসল গেটওয়ের কলব্যাক — বিকাশ / SSLCommerz / UddoktaPay।
     * UddoktaPay সফল হলে invoice_id (?invoice_id=… বা POST) নিয়ে ফেরত পাঠায় —
     * সেটি দিয়েই verify-payment ডেকে সত্যতা নিশ্চিত করা হয়।
     */
    public function callback(Request $request, string $gateway)
    {
        abort_unless(in_array($gateway, ['bkash', 'sslcommerz', 'uddoktapay'], true), 404);
        abort_unless(\App\Support\PaymentConfig::live(), 404, __t('লাইভ পেমেন্ট বন্ধ আছে।'));

        // UddoktaPay: invoice_id থেকে অনুদান খুঁজে বের করি
        if ($gateway === 'uddoktapay') {
            return $this->uddoktapayReturn($request);
        }

        $donation = Donation::where('reference', $request->input('reference'))->firstOrFail();
        $result = $this->payments->handleCallback($donation, $request->all());

        return redirect()->route('donations.show', $donation->reference)
            ->with('status', $result->success ? __t('পেমেন্ট সফল হয়েছে।') : __t('পেমেন্ট ব্যর্থ: ').$result->message);
    }

    /** UddoktaPay থেকে ফেরত — invoice_id যাচাই করে অনুদান সম্পন্ন করি */
    private function udoktapayReturn(Request $request)
    {
        $invoiceId = (string) ($request->input('invoice_id') ?? '');

        if (blank($invoiceId)) {
            return redirect()->route('donations.create')
                ->with('status', __t('পেমেন্টের তথ্য পাওয়া যায়নি — অনুদানের অবস্থা দেখে নিন।'));
        }

        $donation = Donation::where('gateway', 'uddoktapay')
            ->where(function ($q) use ($invoiceId) {
                $q->where('gateway_trx_id', $invoiceId)
                    ->orWhere('payload->uddoktapay_invoice', $invoiceId);
            })
            ->first();

        if (! $donation) {
            // প্রথমবার এলে invoice_id সংরক্ষণ করে দিই, যাতে পরেরবার মেলানো যায়
            $donation = Donation::where('gateway', 'uddoktapay')
                ->where('status', 'pending')
                ->latest('id')
                ->first();
        }

        abort_unless($donation, 404);

        $donation->update([
            'gateway_trx_id' => $donation->gateway_trx_id ?: $invoiceId,
            'payload' => array_merge((array) $donation->payload, ['uddoktapay_invoice' => $invoiceId]),
        ]);

        $result = $this->payments->handleCallback($donation, $request->all());

        return redirect()->route('donations.show', $donation->reference)
            ->with('status', $result->success
                ? __t('পেমেন্ট সফল হয়েছে। ধন্যবাদ — রেফারেন্স ').$donation->reference.'.'
                : __t('পেমেন্ট সম্পন্ন হয়নি: ').($result->message ?? __t('অজানা কারণ')));
    }

    /** UddoktaPay থেকে ব্যবহারকারী “বাতিল” চাপলে */
    public function uddoktapayCancel(string $reference)
    {
        $donation = Donation::where('reference', $reference)->first();

        if ($donation && $donation->status === 'pending') {
            $this->payments->markFailed($donation, __t('ব্যবহারকারী পেমেন্ট বাতিল করেছেন।'));
        }

        return redirect()->route('donations.show', $reference)
            ->with('status', __t('পেমেন্ট বাতিল হয়েছে — চাইলে আবার চেষ্টা করতে পারেন।'));
    }

    /**
     * UddoktaPay IPN (ওয়েবহুক) — অ্যাডমিন প্যানেল থেকে ম্যানুয়ালি পাঠানো হলেও কাজ করে।
     * এখানেও invoice_id যাচাই ছাড়া কিছু ধরা হয় না।
     */
    public function uddoktapayIpn(Request $request)
    {
        $invoiceId = (string) ($request->input('invoice_id') ?? '');
        $status = strtoupper((string) ($request->input('status') ?? ''));

        if (blank($invoiceId)) {
            return response()->json(['ok' => false, 'message' => __t('invoice_id নেই')], 422);
        }

        $donation = Donation::where('gateway', 'uddoktapay')
            ->where(fn ($q) => $q->where('payload->uddoktapay_invoice', $invoiceId)->orWhere('gateway_trx_id', $invoiceId))
            ->first();

        if (! $donation) {
            return response()->json(['ok' => false, 'message' => __t('অনুদান খুঁজে পাওয়া যায়নি')], 404);
        }

        $this->payments->handleCallback($donation, $request->all() + ['invoice_id' => $invoiceId]);

        return response()->json([
            'ok' => true,
            'reference' => $donation->reference,
            'status' => $donation->fresh()->status,
        ]);
    }
}
