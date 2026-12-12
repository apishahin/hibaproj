<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function explore(Request $request)
    {
        $query = Listing::approved()->with(['category', 'district', 'preferredHub']);

        if ($q = trim((string) $request->query('q'))) {
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"));
        }
        if ($cat = $request->query('category')) {
            $query->whereHas('category', fn ($w) => $w->where('slug', $cat));
        }
        if ($dist = $request->query('district')) {
            $query->where('district_id', $dist);
        }
        if ($cond = $request->query('condition')) {
            $query->where('condition', $cond);
        }
        if ($mode = $request->query('handover')) {
            $query->where('handover_mode', $mode);
        }

        $sort = $request->query('sort', 'recent');
        match ($sort) {
            'popular' => $query->orderByDesc('views_count'),
            'nearby' => $query->orderBy('district_id'),
            default => $query->latest('approved_at'),
        };

        $listings = $query->paginate(12)->withQueryString();

        return view('public.explore', [
            'title' => 'উপহার খুঁজুন — হীবা',
            'activeNav' => 'listings.explore',
            'listings' => $listings,
            'categories' => Category::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'filters' => $request->only(['q', 'category', 'district', 'condition', 'handover', 'sort']),
        ]);
    }

    public function show(Listing $listing)
    {
        abort_unless($listing->status === 'approved' || optional(auth()->user())->id === $listing->donor_id, 404);
        $listing->increment('views_count');

        return view('public.gift-detail', [
            'title' => $listing->title.' — হীবা',
            'listing' => $listing->load(['category', 'district', 'preferredHub', 'donor']),
            'similar' => Listing::approved()->where('category_id', $listing->category_id)
                ->whereKeyNot($listing->id)->take(3)->get(),
            'saved' => auth()->check() && auth()->user()->savedListings()->whereKey($listing->id)->exists(),
        ]);
    }

    public function create()
    {
        return view('member.listing-create', [
            'title' => 'উপহার দিন — হীবা',
            'heading' => 'উপহার দিন',
            'subheading' => 'অব্যহৃত জিনিস নতুন জীবনে পৌঁছে দিন',
            'categories' => Category::active()->get(),
            'hubs' => SafeHub::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['donor_id'] = $request->user()->id;

        // অ্যাডমিন সেটিংস: auto_approve চালু থাকলে সরাসরি অনুমোদিত
        $auto = setting_bool('listings.auto_approve');
        $data['status'] = $auto ? 'approved' : 'pending';
        if ($auto) {
            $data['approved_at'] = now();
        }

        $listing = Listing::create($this->withPhotos($data, $request));

        return redirect()->route('listings.show', $listing)
            ->with('status', $auto
                ? 'আপনার উপহার প্রকাশিত হয়েছে — ধন্যবাদ!'
                : 'আপনার উপহার জমা হয়েছে। মডারেটর যাচাইয়ের পর এটি প্রকাশিত হবে।');
    }

    public function edit(Listing $listing)
    {
        $this->authorizeOwner($listing);

        return view('member.listing-edit', [
            'title' => 'উপহার সম্পাদনা — হীবা',
            'heading' => 'উপহার সম্পাদনা',
            'subheading' => 'তালিকার তথ্য হালনাগাদ করুন',
            'listing' => $listing,
            'categories' => Category::active()->get(),
            'hubs' => SafeHub::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
        ]);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorizeOwner($listing);

        $wasChangesRequested = $listing->status === 'changes_requested';
        $payload = $this->withPhotos($this->validated($request), $request, $listing);

        // সংশোধন চাওয়া হলে আবার পর্যালোচনার অপেক্ষায় যাবে
        if ($wasChangesRequested) {
            $payload['status'] = setting_bool('listings.auto_approve') ? 'approved' : 'pending';
            $payload['changes_requested_at'] = null;
            if ($payload['status'] === 'approved') {
                $payload['approved_at'] = now();
            }
        }

        $listing->update($payload);

        return redirect()->route('listings.show', $listing)->with('status', $wasChangesRequested
            ? 'ধন্যবাদ — সংশোধন জমা হয়েছে, আবার পর্যালোচনায় যাবে।'
            : 'তালিকা হালনাগাদ হয়েছে।');
    }

    public function destroy(Listing $listing)
    {
        $this->authorizeOwner($listing);
        $listing->update(['status' => 'withdrawn']);
        $listing->delete();

        return redirect()->route('dashboard')->with('status', 'তালিকা প্রত্যাহার করা হয়েছে।');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'category_id' => ['required', 'exists:categories,id'],
            'condition' => ['required', 'in:new,like_new,good,functional'],
            'handover_mode' => ['required', 'in:safe_hub,public_landmark,courier'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'preferred_hub_id' => ['nullable', 'exists:safe_hubs,id'],
            'address_note' => ['nullable', 'string', 'max:255'],
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }

    /** আপলোড করা ছবি storage/app/public/listings-এ রাখি এবং paths সংরক্ষণ করি */
    private function withPhotos(array $data, Request $request, ?Listing $listing = null): array
    {
        unset($data['photos']);

        if ($request->hasFile('photos')) {
            $paths = $listing?->photos ?? [];
            foreach ($request->file('photos') as $file) {
                $paths[] = $file->store('listings', 'public');
            }
            $data['photos'] = array_slice($paths, 0, 4);
        }

        // প্রথম ছবির রিসাইজ করা থাম্বনেইল (কার্ড/লিস্টে হালকা দেখানোর জন্য)
        if (! empty($data['photos'][0] ?? null)) {
            $data['thumb_path'] = \App\Support\ImageThumb::make($data['photos'][0], 640);
        } elseif ($listing && blank($listing->thumb_path) && ! empty($listing->photos[0] ?? null)) {
            $data['thumb_path'] = \App\Support\ImageThumb::make($listing->photos[0], 640);
        }

        return $data;
    }

    private function authorizeOwner(Listing $listing): void
    {
        abort_unless(auth()->id() === $listing->donor_id || auth()->user()->isAdmin(), 403);
    }
}
