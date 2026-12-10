<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function create()
    {
        return view('member.donate', [
            'title' => 'তহবিলে সহযোগিতা — হীবা',
            'heading' => 'তহবিলে সহযোগিতা করুন',
            'subheading' => 'স্বচ্ছ ও যাচাইকৃত কমিউনিটি তহবিল',
            'campaigns' => Campaign::where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:50', 'max:500000'],
            'gateway' => ['required', 'in:bkash,sslcommerz'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        $donation = Donation::create($data + [
            'user_id' => $request->user()->id,
            'transaction_id' => 'HBA-'.strtoupper(Str::random(10)),
            'currency' => 'BDT',
            'status' => 'pending',
            'is_anonymous' => $request->boolean('is_anonymous'),
        ]);

        return redirect()->route('donations.create')
            ->with('status', 'অনুদান শুরু হয়েছে। '.$donation->gateway.' পেমেন্ট গেটওয়েতে অনুমোদন করুন। রেফারেন্স: '.$donation->transaction_id);
    }
}
