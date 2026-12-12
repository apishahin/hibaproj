<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\ListingThank;
use App\Models\User;

/** পাবলিক দাতা প্রোফাইল — কেউ কার্ডের নামে ক্লিক করলে তার দান ও পরিচিতি দেখবে */
class DonorController extends Controller
{
    public function show(User $user)
    {
        abort_if($user->status === 'banned' || $user->status === 'suspended', 404);

        $gifts = Listing::query()
            ->with(['category', 'district', 'donor'])
            ->where('donor_id', $user->id)
            ->where('status', 'approved')
            ->latest('approved_at')
            ->paginate(12);

        $totalGiven = $user->giftsGivenCount();
        $completed = $user->giftsCompletedCount();
        $thanks = $user->thanksReceivedCount();

        // সাম্প্রতিক পাওয়া দোয়াগুলো (কে লিখেছে নাম গোপন রেখে)
        $recentThanks = ListingThank::query()
            ->whereIn('listing_id', Listing::where('donor_id', $user->id)->select('id'))
            ->latest()
            ->limit(6)
            ->get();

        $categories = Listing::query()
            ->where('donor_id', $user->id)
            ->where('status', 'approved')
            ->with('category')
            ->get()
            ->groupBy(fn ($l) => $l->category?->name_bn ?? __t('অন্যান্য'))
            ->map->count()
            ->sortDesc()
            ->take(6);

        return view('public.donor', [
            'title' => ($user->name ?? __t('দাতা')) . __t(' — হীবা দাতা প্রোফাইল'),
            'metaDescription' => ($user->name ?? __t('দাতা')) . __t(' হীবায় ') . \App\Support\Locale::number($totalGiven) . __t('টি উপহার দিয়েছেন এবং ') . \App\Support\Locale::number($thanks) . __t('টি দোয়া পেয়েছেন।'),
            'donor' => $user,
            'seoDonor' => $user,
            'gifts' => $gifts,
            'totalGiven' => $totalGiven,
            'completed' => $completed,
            'thanks' => $thanks,
            'recentThanks' => $recentThanks,
            'categories' => $categories,
        ]);
    }
}
