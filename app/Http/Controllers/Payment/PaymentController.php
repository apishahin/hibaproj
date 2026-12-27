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

        $payload = (array) $donation->payload;
        if (filled($donation->payment_url) && array_key_exists('redirect_external', $payload)) {
            return ($payload['redirect_external'] ?? false)
                ? redirect()->away($donation->payment_url)
                : redirect()->to($donation->payment_url);
        }

        // Older pending records may predate the saved redirect metadata.
        $redirect = $this->payments->gatewayFor($donation->gateway)->start($donation);

        return $redirect->external ? redirect()->away($redirect->url) : redirect($redirect->url);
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

        $reference = $request->input('reference') ?? $request->input('ref');
        $donation = Donation::where('reference', $reference)->where('gateway', $gateway)->firstOrFail();
        $result = $this->payments->handleCallback($donation, $request->all());

        return redirect()->route('donations.show', $donation->reference)
            ->with('status', $result->success ? __t('পেমেন্ট সফল হয়েছে।') : __t('পেমেন্ট ব্যর্থ: ').$result->message);
    }

    /** UddoktaPay থেকে ফেরত — invoice_id যাচাই করে অনুদান সম্পন্ন করি */
    private function uddoktapayReturn(Request $request)
    {
        $invoiceId = (string) ($request->input('invoice_id') ?? '');

        if (blank($invoiceId)) {
            return redirect()->route('donations.create')
                ->with('status', __t('পেমেন্টের তথ্য পাওয়া যায়নি — অনুদানের অবস্থা দেখে নিন।'));
        }

        $reference = (string) $request->query('reference', '');
        $signature = (string) $request->query('sig', '');
        abort_if(blank($reference) || blank($signature), 404);
        abort_unless(hash_equals(hash_hmac('sha256', $reference, (string) config('app.key')), $signature), 403);

        $donation = Donation::where('gateway', 'uddoktapay')
            ->where('reference', $reference)
            ->where(function ($q) use ($invoiceId) {
                $q->whereNull('gateway_trx_id')
                    ->orWhere('gateway_trx_id', $invoiceId)
                    ->orWhere('payload->uddoktapay_invoice', $invoiceId);
            })
            ->firstOrFail();

        $result = $this->payments->handleCallback($donation, $request->all());
        if ($result->success) {
            $donation->update(['payload' => array_merge((array) $donation->payload, ['uddoktapay_invoice' => $invoiceId])]);
        }

        return redirect()->route('donations.show', $donation->reference)
            ->with('status', $result->success
                ? __t('পেমেন্ট সফল হয়েছে। ধন্যবাদ — রেফারেন্স ').$donation->reference.'.'
                : __t('পেমেন্ট সম্পন্ন হয়নি: ').($result->message ?? __t('অজানা কারণ')));
    }

    /** UddoktaPay থেকে ব্যবহারকারী “বাতিল” চাপলে */
    public function uddoktapayCancel(string $reference)
    {
        // Cancellation is a browser redirect, not proof that the gateway payment failed.
        // Keep the donation pending so a late/duplicate return cannot lock it out of retry.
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
