<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\Division;
use App\Models\Listing;
use App\Models\Upazila;
use App\Models\SafeHub;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function explore(Request $request)
    {
        $query = Listing::approved()->with(['category', 'district', 'preferredHub', 'upazila', 'union']);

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
            // v16 — একাধিক হস্তান্তর ধরন থাকায় JSON কলামেও খুঁজি, পুরোনো একক কলামেও
            $query->where(fn ($w) => $w->where('handover_mode', $mode)
                ->orWhereJsonContains('handover_modes', $mode));
        }
        if ($donorId = $request->query('donor')) {
            $query->where('donor_id', (int) $donorId);
        }
        if ($upazila = $request->query('upazila')) {
            $query->where('upazila_id', (int) $upazila);
        }
        if ($union = $request->query('union')) {
            $query->where('union_id', (int) $union);
        }
        if ($p2p = $request->boolean('p2p')) {
            $query->where('person_to_person', true);
        }

        // v16 — সেশন/কুইরিতে lat,lng থাকলে দূরত্ব হিসাব করে “আমার ২৫ কিমির মধ্যে” ফিল্টার
        $userLat = $request->filled('lat') ? (float) $request->query('lat') : (session('geo_latlng.lat'));
        $userLng = $request->filled('lng') ? (float) $request->query('lng') : (session('geo_latlng.lng'));
        if (! $userLat || ! $userLng) {
            $geoUser = optional($request->user())->lat ?? null;
            $geoUserLng = optional($request->user())->lng ?? null;
            $userLat = $userLat ?: $geoUser;
            $userLng = $userLng ?: $geoUserLng;
        }
        $radius = (int) $request->query('within', 0);
        if ($radius > 0 && $userLat && $userLng) {
            // সরল বক্স-ফিল্টার (index-friendly), তারপর 정확한 হ্যাভারসিন নিচে
            $deg = $radius / 111.0;
            $query->whereNotNull('lat')->whereNotNull('lng')
                ->whereBetween('lat', [$userLat - $deg, $userLat + $deg])
                ->whereBetween('lng', [$userLng - $deg, $userLng + $deg]);
        }

        $sort = $request->query('sort', 'recent');
        match ($sort) {
            'popular' => $query->orderByDesc('views_count'),
            'thanks' => $query->orderByDesc('thanks_count'),
            'nearby' => $query->orderBy('district_id'),
            default => $query->latest('approved_at'),
        };

        $listings = $query->paginate(12)->withQueryString();

        // v16 — প্রতিটি কার্ডের জন্য দূরত্ব (কিমি) হিসাব করে দিই
        if ($userLat && $userLng) {
            $listings->getCollection()->each(function ($l) use ($userLat, $userLng) {
                $l->setAttribute('distance_km', \App\Models\Listing::distanceKm((float) $userLat, (float) $userLng, $l->lat, $l->lng));
            });
            if ($sort === 'distance') {
                $sorted = $listings->getCollection()->sortBy(fn ($l) => $l->distance_km ?? 99999)->values();
                $listings->setCollection($sorted);
            }
        }

        $showWishes = setting_bool('features.wishlist', true)
            && in_array((string) setting('home.wishes_location', 'home'), ['listings', 'both'], true);
        $publicWishes = $showWishes
            ? Wish::whereIn('status', ['open', 'matched'])->with(['district', 'requester'])->latest()
                ->limit(max(1, min(12, (int) setting('home.wishes_count', 3))))->get()
            : collect();

        return view('public.explore', [
            'title' => __t('উপহার খুঁজুন — হীবা'),
            'activeNav' => 'listings.explore',
            'listings' => $listings,
            'showWishes' => $showWishes,
            'homeWishes' => $publicWishes,
            'categories' => Category::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'filters' => $request->only(['q', 'category', 'district', 'condition', 'handover', 'sort', 'donor', 'upazila', 'union', 'within', 'p2p']),
            'userLat' => $userLat ?: null,
            'userLng' => $userLng ?: null,
        ]);
    }

    public function show(Listing $listing)
    {
        abort_unless($listing->status === 'approved' || optional(auth()->user())->id === $listing->donor_id, 404);
        $listing->increment('views_count');

        return view('public.gift-detail', [
            'title' => $listing->title.__t(' — হীবা'),
            'listing' => $listing->load(['category', 'district', 'preferredHub', 'donor', 'upazila', 'union']),
            'seoListing' => $listing,
            'metaDescription' => mb_substr(strip_tags((string) $listing->description), 0, 280),
            'similar' => Listing::approved()->where('category_id', $listing->category_id)
                ->whereKeyNot($listing->id)->take(3)->get(),
            'saved' => auth()->check() && auth()->user()->savedListings()->whereKey($listing->id)->exists(),
        ]);
    }

    public function create()
    {
        return view('member.listing-create', [
            'title' => __t('উপহার দিন — হীবা'),
            'heading' => __t('উপহার দিন'),
            'subheading' => __t('অব্যহৃত জিনিস নতুন জীবনে পৌঁছে দিন'),
            'categories' => Category::active()->get(),
            'hubs' => SafeHub::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'divisions' => Division::orderBy('name_bn')->get(),
            'intents' => Listing::HANDOVER_OPTIONS,
            'formRules' => \App\Support\GiftListingForm::rules(),
            'customFields' => \App\Support\GiftListingForm::customFields(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->normalizeIntents($this->validated($request), $request);
        $data['donor_id'] = $request->user()->id;
        $fields = \App\Support\GiftListingForm::customFields();
        $data['custom_fields'] = \App\Support\GiftListingForm::normalizeInput($data['custom_fields'] ?? [], $fields);
        $data['title'] = $data['title'] ?? '';
        $data['description'] = $data['description'] ?? '';

        // অ্যাডমিন সেটিংস: auto_approve চালু থাকলে সরাসরি অনুমোদিত
        $auto = setting_bool('listings.auto_approve');
        $data['status'] = $auto ? 'approved' : 'pending';
        if ($auto) {
            $data['approved_at'] = now();
        }

        // v20 — আপলোডের সময় GPS না দিলেও ঠিকানা থেকে ম্যাপের পয়েন্ট বের করি
        $data = $this->fillCoords($data);

        $listing = Listing::create($this->withPhotos($data, $request));

        return redirect()->route('listings.show', $listing)
            ->with('status', $auto
                ? __t('আপনার উপহার প্রকাশিত হয়েছে — ধন্যবাদ!')
                : __t('আপনার উপহার জমা হয়েছে। মডারেটর যাচাইয়ের পর এটি প্রকাশিত হবে।'));
    }

    public function edit(Listing $listing)
    {
        $this->authorizeOwner($listing);
        $this->ensureEditable($listing);

        return view('member.listing-edit', [
            'title' => __t('উপহার সম্পাদনা — হীবা'),
            'heading' => __t('উপহার সম্পাদনা'),
            'subheading' => __t('তালিকার তথ্য হালনাগাদ করুন'),
            'listing' => $listing,
            'categories' => Category::active()->get(),
            'hubs' => SafeHub::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'divisions' => Division::orderBy('name_bn')->get(),
            'intents' => Listing::HANDOVER_OPTIONS,
            'formRules' => \App\Support\GiftListingForm::rules(),
            'customFields' => \App\Support\GiftListingForm::customFields(),
        ]);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorizeOwner($listing);
        $this->ensureEditable($listing);

        $wasChangesRequested = $listing->status === 'changes_requested';
        $payload = $this->withPhotos($this->normalizeIntents($this->validated($request, $listing), $request), $request, $listing);
        $payload['custom_fields'] = \App\Support\GiftListingForm::normalizeInput($payload['custom_fields'] ?? [], \App\Support\GiftListingForm::customFields(), $listing->custom_fields);
        $payload['title'] = $payload['title'] ?? '';
        $payload['description'] = $payload['description'] ?? '';

        // সব এডিটও একই moderation policy মানে: moderation on হলে প্রকাশিত আইটেম পুনরায় pending হবে।
        $autoApprove = setting_bool('listings.auto_approve');
        $payload['status'] = $autoApprove ? 'approved' : 'pending';
        $payload['approved_at'] = $autoApprove ? now() : null;
        $payload['changes_requested_at'] = null;
        $payload['review_note'] = null;

        $listing->update($this->fillCoords($payload, $listing));

        return redirect()->route('listings.show', $listing)->with('status', ! $autoApprove
            ? __t('পরিবর্তন জমা হয়েছে। মডারেটর যাচাই না করা পর্যন্ত উপহারটি প্রকাশিত হবে না।')
            : __t('তালিকা হালনাগাদ হয়েছে।'));
    }

    public function destroy(Listing $listing)
    {
        $this->authorizeOwner($listing);
        $this->ensureEditable($listing);
        $listing->update(['status' => 'withdrawn']);
        $listing->delete();

        return redirect()->route('dashboard')->with('status', __t('তালিকা প্রত্যাহার করা হয়েছে।'));
    }

    /**
     * v16 — দাতার टिक করা একাধিক হস্তান্তর ধরন ও ব্যক্তি-থেকে-ব্যক্তি তথ্য ঠিক করে দিই।
     * পুরোনো একক `handover_mode` কলামেও সবচেয়ে উপযুক্ত ধরনটা রাখি (ফিল্টার/পপআপ কম্প্যাটিবল)।
     */
    private function normalizeIntents(array $data, Request $request): array
    {
        $modes = array_values(array_intersect(
            array_keys(Listing::HANDOVER_OPTIONS),
            (array) ($request->input('handover_modes') ?? [])
        ));

        if ($modes === []) {
            $modes = [$data['handover_mode'] ?? 'safe_hub'];
        }

        $data['handover_modes'] = $modes;
        $data['person_to_person'] = $request->boolean('person_to_person')
            || in_array('self_drop', $modes, true)
            || in_array('pickup', $modes, true);
        $data['accepts_pickup'] = in_array('pickup', $modes, true);

        // একক কলাম: হাব → ল্যান্ডমার্ক → কুরিয়ার ক্রমে প্রথম যেটা টিক আছে
        foreach (['safe_hub', 'public_landmark', 'courier'] as $legacy) {
            if (in_array($legacy, $modes, true)) {
                $data['handover_mode'] = $legacy;
                break;
            }
        }

        // উপজেলা/ইউনিয়ন থেকে বিভাগ-জেলা অনুমান (কেউ যদি শুধু এলাকা বেছে দেয়)
        if (empty($data['district_id']) && ! empty($data['upazila_id'])) {
            $data['district_id'] = optional(\App\Models\Upazila::find($data['upazila_id']))->district_id;
        }
        if (empty($data['division_id']) && ! empty($data['district_id'])) {
            $data['division_id'] = optional(\App\Models\District::find($data['district_id']))->division_id;
        }

        // lat/lng না দিলে দাতার প্রোফাইল/সেশন থেকে নিই (দূরত্ব দেখানোর জন্য)
        if (empty($data['lat']) || empty($data['lng'])) {
            $lat = session('geo_latlng.lat') ?? $request->user()?->lat;
            $lng = session('geo_latlng.lng') ?? $request->user()?->lng;
            $data['lat'] = $lat ?: null;
            $data['lng'] = $lng ?: null;
        }

        // GPS না থাকলে উপজেলার কেন্দ্রবিন্দু ব্যবহার করি (আনুমানিক দূরত্বের জন্য)
        if ((empty($data['lat']) || empty($data['lng'])) && ! empty($data['upazila_id'])) {
            $u = \App\Models\Upazila::find($data['upazila_id']);
            $data['lat'] = $u?->lat ?: null;
            $data['lng'] = $u?->lng ?: null;
        }

        return $data;
    }

    /**
     * v20 — lat/lng না থাকলে উপজেলা/জেলার কেন্দ্রবিন্দু বসাই (সামান্য এলোমেলো করে,
     * যাতে একই এলাকার সব পিন এক বিন্দুতে জমে না যায়)। ম্যাপে তখন সবাই দেখা যায়।
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function fillCoords(array $data, ?Listing $existing = null): array
    {
        $hasLat = filled($data['lat'] ?? null) && filled($data['lng'] ?? null);
        if ($hasLat) {
            return $data;
        }

        // আগের তালিকায় কোঅর্ডিনেট থাকলে এবং লোকেশন না বদলালে সেটাই রাখি
        if ($existing && $existing->lat && $existing->lng
            && (int) ($data['upazila_id'] ?? 0) === (int) $existing->upazila_id
            && (int) ($data['district_id'] ?? 0) === (int) $existing->district_id) {
            return $data;
        }

        $point = null;
        if (! empty($data['upazila_id'])) {
            $u = Upazila::find($data['upazila_id'], ['lat', 'lng']);
            $point = $u && $u->lat ? [(float) $u->lat, (float) $u->lng] : null;
        }
        if (! $point && ! empty($data['district_id'])) {
            $d = District::find($data['district_id'], ['lat', 'lng']);
            $point = $d && $d->lat ? [(float) $d->lat, (float) $d->lng] : null;
        }

        if (! $point) {
            return $data;
        }

        $jitter = fn () => (mt_rand(-250, 250) / 100000); // ~±২.৫ কিমি
        $data['lat'] = round($point[0] + $jitter(), 6);
        $data['lng'] = round($point[1] + $jitter(), 6);

        return $data;
    }

    private function validated(Request $request, ?Listing $listing = null): array
    {
        $config = \App\Support\GiftListingForm::rules();
        $requiredTitle = $config['title_required'];
        $requiredDescription = $config['description_required'];
        $rules = [
            'title' => $requiredTitle ? ['required', 'string', 'min:'.$config['title_min'], 'max:120'] : ['nullable', 'string', 'max:120'],
            'description' => $requiredDescription ? ['required', 'string', 'min:'.$config['description_min'], 'max:3000'] : ['nullable', 'string', 'max:3000'],
            'category_id' => ['required', 'exists:categories,id'],
            'condition' => ['required', 'in:new,like_new,good,functional'],
            'handover_mode' => ['required', 'in:safe_hub,public_landmark,courier'],
            'handover_modes' => ['nullable', 'array', 'min:1'],
            'handover_modes.*' => ['in:safe_hub,public_landmark,courier,self_drop,pickup'],
            'person_to_person' => ['nullable', 'boolean'],
            'accepts_pickup' => ['nullable', 'boolean'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'union_id' => ['nullable', 'exists:unions,id'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'preferred_hub_id' => ['nullable', 'exists:safe_hubs,id'],
            'address_note' => ['nullable', 'string', 'max:255'],
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'custom_fields' => ['nullable', 'array'],
        ];
        $rules += \App\Support\GiftListingForm::customRules(\App\Support\GiftListingForm::customFields());
        return $request->validate($rules, [
            'title.required' => __t('উপহারের নাম লিখুন।'), 'title.min' => __t('উপহারের নামে অন্তত :min অক্ষর লিখুন।'),
            'description.required' => __t('উপহারের বিবরণ লিখুন।'), 'description.min' => __t('বিবরণে অন্তত :min অক্ষর লিখুন।'),
        ]);
    }

    /** আপলোড করা ছবি storage/app/public/listings-এ রাখি এবং paths সংরক্ষণ করি */
    /**
     * v18 — আপলোড করা ছবি ImageOptimizer দিয়ে সেভ করি:
     * EXIF ঠিক, বড় পাশ ১৬০০px, JPEG/WebP কোয়ালিটি ৮২ → কোয়ালিটি ঠিক রেখে ফাইল অনেক ছোট।
     */
    private function withPhotos(array $data, Request $request, ?Listing $listing = null): array
    {
        unset($data['photos']);

        if ($request->hasFile('photos')) {
            $paths = $listing?->photos ?? [];
            $optimizer = app(\App\Services\Media\ImageOptimizer::class);
            foreach (array_slice($request->file('photos'), 0, 4) as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                [$path] = $optimizer->store($file, 'listings');
                if ($path) {
                    $paths[] = $path;
                }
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
        $user = auth()->user();
        abort_unless($user && ($user->id === $listing->donor_id || $user->can('listings.edit')), 403);
    }

    private function ensureEditable(Listing $listing): void
    {
        abort_if(in_array($listing->status, ['reserved', 'handed_over'], true), 409, __t('হস্তান্তর চলমান বা সম্পন্ন — এই উপহার আর সম্পাদনা করা যাবে না।'));
    }
}
