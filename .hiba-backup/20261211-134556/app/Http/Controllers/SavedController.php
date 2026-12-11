<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class SavedController extends Controller
{
    public function index()
    {
        return view('member.saved', [
            'title' => 'সংরক্ষিত উপহার — হীবা',
            'heading' => 'সংরক্ষিত উপহার',
            'subheading' => 'পরে দেখার জন্য রাখা তালিকা',
            'listings' => auth()->user()->savedListings()->with('category', 'district')->paginate(12),
        ]);
    }

    public function toggle(Request $request, Listing $listing)
    {
        $request->user()->savedListings()->toggle($listing->id);

        return back()->with('status', 'সংরক্ষিত তালিকা হালনাগাদ হয়েছে।');
    }
}
