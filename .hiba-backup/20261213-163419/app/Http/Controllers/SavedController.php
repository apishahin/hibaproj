<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class SavedController extends Controller
{
    public function index()
    {
        return view('member.saved', [
            'title' => __t('সংরক্ষিত উপহার — হীবা'),
            'heading' => __t('সংরক্ষিত উপহার'),
            'subheading' => __t('পরে দেখার জন্য রাখা তালিকা'),
            'listings' => auth()->user()->savedListings()->with('category', 'district')->paginate(12),
        ]);
    }

    public function toggle(Request $request, Listing $listing)
    {
        $result = $request->user()->savedListings()->toggle($listing->id);
        $saved = ! empty($result['attached']);

        if ($request->expectsJson()) {
            return response()->json(['saved' => $saved, 'message' => $saved ? __t('সংরক্ষিত তালিকায় যোগ হয়েছে।') : __t('সংরক্ষিত থেকে সরানো হয়েছে।')]);
        }

        return back()->with('status', __t('সংরক্ষিত তালিকা হালনাগাদ হয়েছে।'));
    }
}
