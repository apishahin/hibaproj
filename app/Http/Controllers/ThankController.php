<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\ListingThank;
use Illuminate\Http\Request;

/** "দোয়া" — দাতাকে ধন্যবাদ জানানো, এক সদস্য একবার */
class ThankController extends Controller
{
    public function toggle(Request $request, Listing $listing)
    {
        $user = $request->user();
        $existing = ListingThank::where('listing_id', $listing->id)->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $message = __t('দোয়া প্রত্যাহার করা হয়েছে।');
        } else {
            $note = mb_substr(trim((string) $request->input('note', '')), 0, 200);
            ListingThank::create([
                'listing_id' => $listing->id,
                'user_id' => $user->id,
                'note' => $note !== '' ? $note : null,
            ]);
            $message = __t('দাতার জন্য দোয়া পাঠানো হয়েছে — শুভকামনা পৌঁছে যাবে।');
        }

        // v16 — মোট দোয়ার কাউন্ট কলাম হালনাগাদ (সাইটে সব জায়গায় একই সংখ্যা)
        $total = $listing->thanks()->count();
        $listing->forceFill(['thanks_count' => $total])->save();

        if ($request->expectsJson()) {
            return response()->json([
                'thanked' => ! $existing,
                'count' => $total,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }
}
