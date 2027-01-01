<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\Division;
use App\Models\Listing;
use App\Models\Upazila;
use App\Models\Union;
use App\Models\SafeHub;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ListingController extends Controller
{
    public function explore(Request $request)
    {
        $query = Listing::approved()->with(['category', 'district', 'preferredHub', 'upazila', 'union'])
            ->withCount(['handovers as requesters_count' => fn ($q) => $q->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])]);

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
        $listing->loadCount(['handovers as requesters_count' => fn ($q) => $q->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub'])]);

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
            'formFields' => \App\Support\GiftListingForm::fieldSettings(),
            'conditionOptions' => \App\Support\GiftListingForm::conditionOptions(),
            'defaultCondition' => \App\Support\GiftListingForm::defaultCondition(),
            'handoverOptions' => \App\Support\GiftListingForm::enabledHandoverOptions(),
            'safeHubEnabled' => array_key_exists('safe_hub', \App\Support\GiftListingForm::enabledHandoverOptions()),
            'photoSettings' => \App\Support\GiftListingForm::fieldSettings()['photos'],
            'photoUploadLimit' => \App\Support\GiftListingForm::fieldSettings()['photos']['max_count'],
            'photoRequired' => \App\Support\GiftListingForm::fieldSettings()['photos']['required'],
            'customFields' => \App\Support\GiftListingForm::customFields(),
            'quantityUnits' => \App\Support\GiftQuantityUnits::all(),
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
        $data['quantity_total'] = $data['quantity'] ?? 1;
        $data['quantity_available'] = $data['quantity'] ?? 1;
        $data['quantity_unit'] = $data['quantity_unit'] ?? (\App\Support\GiftQuantityUnits::all()[0] ?? 'টি');
        unset($data['quantity']);
        $data['allow_partial'] = $request->boolean('allow_partial');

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
        $handoverOptions = \App\Support\GiftListingForm::enabledHandoverOptions();
        $safeHubEnabled = array_key_exists('safe_hub', $handoverOptions);
        $allHandoverOptions = \App\Support\GiftListingForm::handoverOptions();
        foreach ($listing->handoverModes() as $mode) {
            if (! isset($handoverOptions[$mode], $allHandoverOptions[$mode])) $handoverOptions[$mode] = $allHandoverOptions[$mode];
        }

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
            'formFields' => \App\Support\GiftListingForm::fieldSettings(),
            'conditionOptions' => \App\Support\GiftListingForm::conditionOptions(),
            'defaultCondition' => \App\Support\GiftListingForm::defaultCondition(),
            'handoverOptions' => $handoverOptions,
            'safeHubEnabled' => $safeHubEnabled,
            'photoSettings' => \App\Support\GiftListingForm::fieldSettings()['photos'],
            'photoUploadLimit' => max(0, \App\Support\GiftListingForm::fieldSettings()['photos']['max_count'] - count($listing->photos ?? [])),
            'photoRequired' => \App\Support\GiftListingForm::fieldSettings()['photos']['required'] && empty($listing->photos),
            'customFields' => \App\Support\GiftListingForm::customFields(),
            'quantityUnits' => array_values(array_unique([...\App\Support\GiftQuantityUnits::all(), $listing->quantity_unit])),
        ]);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorizeOwner($listing);
        $this->ensureEditable($listing);

        $wasWithdrawn = $listing->status === 'withdrawn';
        $validated = $this->validated($request, $listing);
        $photosToRemove = array_values(array_intersect($listing->photos ?? [], (array) ($validated['remove_photos'] ?? [])));
        $oldThumbPath = $listing->thumb_path;
        $payload = $this->withPhotos($this->normalizeIntents($validated, $request), $request, $listing);
        $payload['custom_fields'] = \App\Support\GiftListingForm::normalizeInput($payload['custom_fields'] ?? [], \App\Support\GiftListingForm::customFields(), $listing->custom_fields);
        $payload['title'] = $payload['title'] ?? '';
        $payload['description'] = $payload['description'] ?? '';
        $hasReservedQuantity = $listing->handovers()->where('quantity_reserved', true)->exists();
        $newTotal = $payload['quantity'] ?? $listing->quantity_total;
        $newUnit = $payload['quantity_unit'] ?? $listing->quantity_unit ?? (\App\Support\GiftQuantityUnits::all()[0] ?? 'টি');
        $newPartial = $request->boolean('allow_partial');
        if ($hasReservedQuantity && ((int) round((float) $newTotal * 1000) !== (int) round((float) $listing->quantity_total * 1000)
            || $newUnit !== $listing->quantity_unit || $newPartial !== (bool) $listing->allow_partial)) {
            throw ValidationException::withMessages(['quantity' => __t('কোনো পরিমাণ ইতিমধ্যে reserve হলে পরিমাণ, একক বা ভাগ করার নিয়ম বদলানো যাবে না।')]);
        }
        $payload['quantity_total'] = $newTotal;
        $payload['quantity_available'] = $hasReservedQuantity ? $listing->quantity_available : $newTotal;
        $payload['quantity_unit'] = $newUnit;
        unset($payload['quantity']);
        $payload['allow_partial'] = $newPartial;

        // সব এডিটও একই moderation policy মানে: moderation on হলে প্রকাশিত আইটেম পুনরায় pending হবে।
        $autoApprove = setting_bool('listings.auto_approve');
        // প্রত্যাহৃত তালিকা সম্পাদনা করলেও স্পষ্টভাবে পুনঃপ্রকাশ না করা পর্যন্ত প্রত্যাহৃতই থাকবে।
        $payload['status'] = $wasWithdrawn ? 'withdrawn' : ($autoApprove ? 'approved' : 'pending');
        $payload['approved_at'] = $payload['status'] === 'approved' ? now() : null;
        $payload['changes_requested_at'] = null;
        $payload['review_note'] = null;
        $payload['rejection_reason'] = null;

        $listing->update($this->fillCoords($payload, $listing));
        if ($photosToRemove !== []) {
            $this->deleteRemovedPhotoFiles($listing, $photosToRemove, $oldThumbPath);
        }

        $message = $wasWithdrawn
            ? __t('তালিকার তথ্য সংরক্ষিত হয়েছে, তবে তালিকাটি এখনো প্রত্যাহৃত আছে।')
            : (! $autoApprove
                ? __t('পরিবর্তন জমা হয়েছে। মডারেটর যাচাই না করা পর্যন্ত উপহারটি প্রকাশিত হবে না।')
                : __t('তালিকা হালনাগাদ হয়েছে।'));

        return redirect()->route('listings.show', $listing)->with('status', $message);
    }

    /** Member withdrawal is reversible; keep the row so it remains manageable on the dashboard. */
    public function withdraw(Listing $listing)
    {
        $this->authorizeOwner($listing);
        $this->ensureEditable($listing);

        if ($listing->status !== 'withdrawn') {
            $listing->update(['status' => 'withdrawn', 'approved_at' => null]);
        }

        return redirect()->route('dashboard')->with('status', __t('তালিকাটি প্রকাশনা থেকে সরানো হয়েছে। পরে ড্যাশবোর্ড থেকে আবার জমা দিতে পারবেন।'));
    }

    /** Re-submit a withdrawn listing; moderation settings still control public visibility. */
    public function publish(Listing $listing)
    {
        $this->authorizeOwner($listing);
        $this->ensureEditable($listing);
        abort_unless($listing->status === 'withdrawn', 409, __t('শুধু প্রত্যাহৃত তালিকাই আবার জমা দেওয়া যাবে।'));

        $autoApprove = setting_bool('listings.auto_approve');
        $listing->update([
            'status' => $autoApprove ? 'approved' : 'pending',
            'approved_at' => $autoApprove ? now() : null,
            'review_note' => null,
            'rejection_reason' => null,
            'changes_requested_at' => null,
        ]);

        return redirect()->route('dashboard')->with('status', $autoApprove
            ? __t('তালিকাটি আবার প্রকাশ করা হয়েছে।')
            : __t('তালিকাটি মডারেটরের পর্যালোচনার জন্য জমা হয়েছে। অনুমোদনের পর এটি আবার প্রকাশিত হবে।'));
    }

    public function destroy(Listing $listing)
    {
        // Existing edit-page withdrawal form keeps working, but no longer soft-deletes the listing.
        return $this->withdraw($listing);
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
        $allowDirect = \App\Support\GiftListingForm::fieldSettings()['person_to_person']['enabled'];
        $data['person_to_person'] = ($allowDirect && $request->boolean('person_to_person'))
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
        // Keep the legacy non-null column valid when only pickup/self-delivery is selected.
        $data['handover_mode'] ??= 'safe_hub';

        if (! \App\Support\GiftListingForm::fieldSettings()['location']['enabled']) {
            return $data;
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
        $fieldSettings = \App\Support\GiftListingForm::fieldSettings();
        $requiredTitle = $config['title_required'];
        $requiredDescription = $config['description_required'] && $fieldSettings['description']['enabled'];
        $conditionOptions = \App\Support\GiftListingForm::conditionOptions();
        $enabledConditions = array_keys(array_filter($conditionOptions, fn ($row) => $row['enabled']));
        if ($listing && ! in_array($listing->condition, $enabledConditions, true)) $enabledConditions[] = $listing->condition;
        $handoverOptions = \App\Support\GiftListingForm::enabledHandoverOptions();
        $acceptedHandoverModes = array_values(array_unique([...array_keys($handoverOptions), ...($listing?->handoverModes() ?? [])]));
        $photoSettings = $fieldSettings['photos'];
        $existingPhotos = array_values($listing?->photos ?? []);
        $requestedRemovals = array_values(array_filter((array) $request->input('remove_photos', []), fn ($path) => is_string($path)));
        $removedPhotos = $listing && $photoSettings['enabled'] ? array_values(array_intersect($existingPhotos, $requestedRemovals)) : [];
        $existingPhotoCount = max(0, count($existingPhotos) - count($removedPhotos));
        $photoUploadLimit = max(0, $photoSettings['max_count'] - $existingPhotoCount);
        $photoRequired = $photoSettings['required'] && $existingPhotoCount === 0;
        $quantityUnits = \App\Support\GiftQuantityUnits::all();
        if ($listing && $listing->quantity_unit) $quantityUnits[] = $listing->quantity_unit;
        $rules = [
            'title' => $requiredTitle ? ['required', 'string', 'min:'.$config['title_min'], 'max:'.$config['title_max']] : ['nullable', 'string', 'max:'.$config['title_max']],
            'description' => $fieldSettings['description']['enabled'] ? ($requiredDescription ? ['required', 'string', 'min:'.$config['description_min'], 'max:'.$config['description_max']] : ['nullable', 'string', 'max:'.$config['description_max']]) : ['sometimes', 'prohibited'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['nullable', 'numeric', 'gt:0', 'max:999999999.999', 'regex:/^\d+(?:\.\d{1,3})?$/'],
            'quantity_unit' => ['nullable', Rule::in(array_values(array_unique($quantityUnits)))],
            'allow_partial' => ['nullable', 'boolean'],
            'condition' => ['required', Rule::in($enabledConditions)],
            // New form submits handover_modes[]; keep the legacy single field optional for old clients.
            'handover_mode' => ['nullable', Rule::in($acceptedHandoverModes)],
            'handover_modes' => ['required_without:handover_mode', 'array', 'min:1'],
            'handover_modes.*' => [Rule::in($acceptedHandoverModes)],
            'person_to_person' => ['nullable', 'boolean'],
            'accepts_pickup' => ['nullable', 'boolean'],
            'division_id' => ! $fieldSettings['location']['enabled'] ? ['sometimes', 'prohibited'] : ($fieldSettings['location']['required'] ? ['required', 'exists:divisions,id'] : ['nullable', 'exists:divisions,id']),
            'upazila_id' => $fieldSettings['location']['enabled'] ? ['nullable', 'exists:upazilas,id'] : ['sometimes', 'prohibited'],
            'union_id' => $fieldSettings['location']['enabled'] ? ['nullable', 'exists:unions,id'] : ['sometimes', 'prohibited'],
            'lat' => $fieldSettings['location']['enabled'] ? ['nullable', 'numeric', 'between:-90,90'] : ['sometimes', 'prohibited'],
            'lng' => $fieldSettings['location']['enabled'] ? ['nullable', 'numeric', 'between:-180,180'] : ['sometimes', 'prohibited'],
            'district_id' => ! $fieldSettings['location']['enabled'] ? ['sometimes', 'prohibited'] : ($fieldSettings['location']['required'] ? ['required', 'exists:districts,id'] : ['nullable', 'exists:districts,id']),
            'preferred_hub_id' => (! $fieldSettings['preferred_hub_id']['enabled'] || ! isset($handoverOptions['safe_hub'])) ? ['sometimes', 'prohibited'] : ($fieldSettings['preferred_hub_id']['required'] ? ['required', 'exists:safe_hubs,id'] : ['nullable', 'exists:safe_hubs,id']),
            'address_note' => ! $fieldSettings['address_note']['enabled'] ? ['sometimes', 'prohibited'] : ($fieldSettings['address_note']['required'] ? ['required', 'string', 'max:255'] : ['nullable', 'string', 'max:255']),
            'remove_photos' => $listing && $photoSettings['enabled'] ? ['nullable', 'array'] : ['sometimes', 'prohibited'],
            'remove_photos.*' => $listing && $photoSettings['enabled'] ? ['string', Rule::in($existingPhotos)] : ['prohibited'],
            'photos' => ! $photoSettings['enabled'] ? ['sometimes', 'prohibited'] : ($photoRequired ? ['required', 'array', 'min:1', 'max:'.$photoUploadLimit] : ['nullable', 'array', 'max:'.$photoUploadLimit]),
            'photos.*' => $photoSettings['enabled'] ? ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.$photoSettings['max_size_kb']] : ['prohibited'],
            'custom_fields' => ['nullable', 'array'],
        ];
        $rules += \App\Support\GiftListingForm::customRules(\App\Support\GiftListingForm::customFields());
        $data = $request->validate($rules, [
            'title.required' => __t('উপহারের নাম লিখুন।'), 'title.min' => __t('উপহারের নামে অন্তত :min অক্ষর লিখুন।'),
            'description.required' => __t('উপহারের বিবরণ লিখুন।'), 'description.min' => __t('বিবরণে অন্তত :min অক্ষর লিখুন।'),
        ]);

        if ($fieldSettings['location']['enabled']) {
            $errors = [];
            $divisionId = $data['division_id'] ?? null;
            $districtId = $data['district_id'] ?? null;
            $upazilaId = $data['upazila_id'] ?? null;
            $unionId = $data['union_id'] ?? null;

            if ($divisionId && $districtId
                && ! District::whereKey($districtId)->where('division_id', $divisionId)->exists()) {
                $errors['district_id'] = __t('নির্বাচিত জেলা বিভাগের সঙ্গে মেলে না।');
            }

            if ($upazilaId) {
                $upazila = Upazila::with('district')->find($upazilaId);
                $matchesDistrict = ! $districtId || (int) $upazila?->district_id === (int) $districtId;
                $matchesDivision = ! $divisionId || (int) $upazila?->district?->division_id === (int) $divisionId;
                if (! $upazila || ! $matchesDistrict || ! $matchesDivision) {
                    $errors['upazila_id'] = __t('নির্বাচিত উপজেলা জেলা/বিভাগের সঙ্গে মেলে না।');
                }
            }

            if ($unionId && (! $upazilaId || ! Union::whereKey($unionId)->where('upazila_id', $upazilaId)->exists())) {
                $errors['union_id'] = __t('নির্বাচিত ইউনিয়ন/এলাকা উপজেলার সঙ্গে মেলে না।');
            }

            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }
        }

        return $data;
    }

    /** আপলোড করা ছবি storage/app/public/listings-এ রাখি এবং paths সংরক্ষণ করি */
    /**
     * v18 — আপলোড করা ছবি ImageOptimizer দিয়ে সেভ করি:
     * EXIF ঠিক, বড় পাশ ১৬০০px, JPEG/WebP কোয়ালিটি ৮২ → কোয়ালিটি ঠিক রেখে ফাইল অনেক ছোট।
     */
    private function withPhotos(array $data, Request $request, ?Listing $listing = null): array
    {
        $existingPaths = array_values($listing?->photos ?? []);
        $removePaths = $listing
            ? array_values(array_intersect($existingPaths, (array) ($data['remove_photos'] ?? [])))
            : [];
        $paths = array_values(array_diff($existingPaths, $removePaths));
        $hasUploads = $request->hasFile('photos');
        $photosChanged = $listing && ($removePaths !== [] || $hasUploads);
        unset($data['photos'], $data['remove_photos']);

        if ($hasUploads) {
            $optimizer = app(\App\Services\Media\ImageOptimizer::class);
            $maxPhotos = \App\Support\GiftListingForm::fieldSettings()['photos']['max_count'];
            $remaining = max(0, $maxPhotos - count($paths));
            foreach (array_slice($request->file('photos'), 0, $remaining) as $file) {
                if (! $file || ! $file->isValid()) {
                    continue;
                }
                [$path] = $optimizer->store($file, 'listings');
                if ($path) {
                    $paths[] = $path;
                }
            }
            $data['photos'] = array_slice($paths, 0, $maxPhotos);
        } elseif ($photosChanged) {
            $data['photos'] = $paths;
        }

        // ছবি বদলালে নতুন প্রথম ছবির থাম্বনেইল বানাই; সব ছবি সরালে পুরোনো থাম্বনেইলও পরিষ্কার করি।
        if ($photosChanged || ($hasUploads && ! $listing)) {
            $data['thumb_path'] = ! empty($data['photos'][0] ?? null)
                ? \App\Support\ImageThumb::make($data['photos'][0], 640)
                : null;
        } elseif ($listing && blank($listing->thumb_path) && ! empty($listing->photos[0] ?? null)) {
            $data['thumb_path'] = \App\Support\ImageThumb::make($listing->photos[0], 640);
        }

        return $data;
    }

    /** Remove selected files only after the listing update succeeds and no other listing references them. */
    private function deleteRemovedPhotoFiles(Listing $listing, array $removedPaths, ?string $oldThumbPath): void
    {
        $currentPaths = array_values($listing->photos ?? []);
        $candidates = $removedPaths;
        if ($oldThumbPath && $oldThumbPath !== $listing->thumb_path) {
            $candidates[] = $oldThumbPath;
        }

        foreach (array_unique(array_filter($candidates)) as $path) {
            if (in_array($path, $currentPaths, true) || $path === $listing->thumb_path) {
                continue;
            }
            $usedElsewhere = Listing::query()
                ->where('id', '<>', $listing->getKey())
                ->where(fn ($query) => $query->where('thumb_path', $path)->orWhereJsonContains('photos', $path))
                ->exists();
            if (! $usedElsewhere) {
                \App\Support\Media::delete($path);
            }
        }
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
