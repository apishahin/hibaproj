<?php

namespace App\Support;

use App\Models\CmsPage;
use App\Models\Listing;
use App\Models\SafeHub;

/**
 * তিনটি হোমপেজ লেআউট — অ্যাডমিন এক ক্লিকে যেকোনোটি ডিফল্ট করতে পারেন,
 * আর প্রতিটির ভেতরের সেকশন আলাদাভাবে চালু/বন্ধ ও সাজানো যায়।
 *
 *   classic    — এখনকার ভারসাম্যপূর্ণ হোম (হিরো + নিকটবর্তী উপহার)
 *   marketplace — গিফট-মার্কেটপ্লেস: বড় গ্রিড, ক্যাটাগরি রেল, ফিল্টার-অনুভূতি
 *   impact     — কমিউনিটি/ইমপ্যাক্ট: বড় ছবি, গল্প, সংখ্যা, আবেদন
 */
class HomeLayouts
{
    public const LAYOUTS = [
        'classic' => [
            'label' => 'ক্লাসিক (ভারসাম্যপূর্ণ)',
            'icon' => 'dashboard',
            'blurb' => 'হিরো + নিকটবর্তী উপহার + ক্যাটাগরি — এখনকার ডিজাইন',
        ],
        'marketplace' => [
            'label' => 'মার্কেটপ্লেস (গিফট গ্রিড)',
            'icon' => 'storefront',
            'blurb' => 'বড় ছবির গ্রিড, ক্যাটাগরি রেল — বেশি ব্রাউজিং, বেশি এনগেজমেন্ট',
        ],
        'impact' => [
            'label' => 'ইমপ্যাক্ট (গল্প ও সংখ্যা)',
            'icon' => 'volunteer_activism',
            'blurb' => 'বড় আবেদন-ব্যানার, প্রভাবের সংখ্যা, কৃতজ্ঞতার গল্প',
        ],
        // hibav2 রিপো (github.com/apishahin/hibav2) থেকে হুবহু আনা "নাগরিক" হোম
        'civic' => [
            'label' => 'হীবা v2 (নাগরিক হোম)',
            'icon' => 'diversity_3',
            'blurb' => 'hibav2 রিপোর ডিজাইন — লাইভ স্ট্রিপ, বিশ্বাস-ব্যাজ, asym হিরো, কাউন্টার স্ট্রিপ, sticky ফিল্টার',
            'source' => 'https://github.com/apishahin/hibav2',
        ],
    ];

    /** প্রতিটি লেআউটে কোন কোন সেকশন থাকে */
    public const SECTIONS = [
        // v25.2 — ক্যাটাগরি হিরোর ঠিক নিচে, সব লেআউটেই; আর কোনো টগল নেই, সহজে চোখে পড়ে
        'classic' => ['hero', 'categories', 'campaign', 'grid', 'wishes', 'hubs', 'how', 'impact', 'stories', 'cta'],
        // মার্কেটপ্লেস — শুধু শপিং-অভিজ্ঞতা: খোঁজা, ক্যাটাগরি রেল, sticky ফিল্টার, বড় গ্রিড
        'marketplace' => ['search_hero', 'categories', 'filters', 'mp_trust', 'grid', 'wishes', 'mp_pager'],
        // ইমপ্যাক্ট — শুধু গল্প ও সংখ্যা: বড় আবেদন, লাইভ কাউন্টার, ক্যাম্পেইন, গল্প, প্রভাব, হাব
        'impact' => ['impact_hero', 'categories', 'numbers', 'campaign', 'wishes', 'stories', 'impact', 'impact_hubs', 'cta'],
        // v25 — ক্যাটাগরি রেল যোগ: হোমপেজেই ক্যাটাগরি দেখা যায় (ডিফল্টে খোলা, অ্যাডমিন নিয়ন্ত্রণে)
        'civic' => ['civic_hero', 'categories', 'civic_counters', 'campaign', 'civic_filters', 'civic_grid', 'wishes', 'civic_protocol', 'stories', 'civic_cta'],
    ];

    public const SECTION_LABELS = [
        'hero' => 'হিরো',
        'impact_hero' => 'ইমপ্যাক্ট হিরো',
        'civic_hero' => 'নাগরিক হিরো (hibav2)',
        'civic_counters' => 'লাইভ কাউন্টার স্ট্রিপ',
        'civic_filters' => 'নাগরিক ফিল্টার বার (sticky)',
        'mp_trust' => 'মার্কেটপ্লেস — বিশ্বাস-সারি',
        'mp_pager' => 'মার্কেটপ্লেস — আরও উপহার (পেজার)',
        'impact_hubs' => 'ইমপ্যাক্ট — সম্প্রদায়ের সেফ হাব',
        'civic_grid' => 'উপহারের গ্রিড (hibav2)',
        'civic_protocol' => 'হীবা কীভাবে কাজ করে (৩ ধাপ)',
        'civic_cta' => 'শেষের আহ্বান (hibav2)',
        'search_hero' => 'খোঁজা-হিরো (মার্কেটপ্লেস)',
        'impact_strip' => 'পরিসংখ্যান স্ট্রিপ',
        'categories' => 'ক্যাটাগরি',
        'category_rail' => 'ক্যাটাগরি রেল',
        'filters' => 'অনুসন্ধান ও ফিল্টার',
        'grid' => 'উপহারের গ্রিড',
        'wishes' => 'কমিউনিটি উইশলিস্ট',
        'nearby' => 'নিকটবর্তী উপহার',
        'numbers' => 'প্রভাবের সংখ্যা',
        'stories' => 'কৃতজ্ঞতার গল্প',
        'campaigns' => 'ক্যাম্পেইন',
        'impact' => 'স্বচ্ছতা ও প্রভাব',
        'hubs' => 'সেফ হাব',
        'how_it_works' => 'কিভাবে কাজ করে',
        'cta' => 'শেষ আবেদন (CTA)',
    ];

    /**
     * v25.2 — প্রতি লেআউটের নিজের সেটিংস।
     *
     * প্রতিটি লেআউট আলাদা টেম্পলেট, তাই তার নিজস্ব রং/ছবি/লেখা/সেকশন-ক্রম থাকা দরকার।
     * আগে সব লেআউট একই `home.*` সেটিংস ব্যবহার করত — এক লেআউটের রং বদলালে
     * অন্যটাও বদলে যেত। এখন যেকোনো চাবির আগে `home.layouts.<layout>.` বসিয়ে
     * আগে সেটিই খোঁজা হয়; না থাকলে পুরোনো共通 মানে ফিরে যায় (তাই পুরোনো সেটিং হারায় না)।
     */
    public const PER_LAYOUT_KEYS = [
        'home.hero_title', 'home.hero_subtitle', 'home.hero_image', 'home.hero_overlay_alpha',
        'home.bg_color', 'home.bg_image', 'home.bg_overlay', 'home.bg_overlay_alpha',
        'home.cover_image', 'home.recommended_note',
        'home.categories_count', 'home.categories_style', 'home.listings_count',
    ];

    /**
     * v25.4 — হোমপেজের উপহার-কার্ডে কী কী দেখাবে (অ্যাডমিন-নিয়ন্ত্রিত)।
     * খালি/না-থাকা মানে “সব দেখাও” — তাই পুরোনো সেটিংসেও কোনো কিছু হারায় না।
     */
    public const CARD_PARTS = [
        'card_price_badge' => 'উপরে “১০০% ফ্রি” ব্যাজ',
        'card_new_badge' => '“নতুন” ব্যাজ',
        'card_distance' => 'দূরত্ব (কিমি)',
        'card_thanks' => 'দেওয়া দোয়ার সংখ্যা',
        'card_title' => 'উপহারের নাম',
        'card_location' => 'এলাকা (জেলা · উপজেলা)',
        'card_donor' => 'দাতার সারি (নাম, ব্যাজ, মোট দান)',
        'card_actions' => 'বাটন (অনুরোধ / দোয়া / বুকমার্ক)',
    ];

    /** একটি কার্ড-অংশ দেখাতে হবে কি না (ডিফল্ট: হ্যাঁ) */
    public static function cardShows(string $part): bool
    {
        $v = Settings::get(self::keyFor(self::current(), 'home.' . $part), '__hiba_absent__');

        // কোনো সেটিংই না থাকলে → দেখাও
        return $v === '__hiba_absent__' || $v === null || $v === '' ? true : (bool) (int) $v;
    }

    /** অ্যাডমিন ফর্মের জন্য বর্তমান মানগুলো (0/1) */
    public static function cardFlags(?string $layout = null): array
    {
        $layout ??= self::current();
        $out = [];
        foreach (array_keys(self::CARD_PARTS) as $part) {
            $v = Settings::get(self::keyFor($layout, 'home.' . $part), '__hiba_absent__');
            $out[$part] = ($v === '__hiba_absent__' || $v === null || $v === '') ? 1 : (int) (bool) (int) $v;
        }

        return $out;
    }

    /** চাবিটির লেআউট-নির্দিষ্ট রূপ (যেমন home.layouts.civic.home.hero_title) */
    public static function keyFor(string $layout, string $key): string
    {
        return 'home.layouts.' . $layout . '.' . $key;
    }

    /** লেআউট-নির্দিষ্ট মান, না থাকলে সাধারণ মান, না থাকলে ডিফল্ট */
    public static function setting(string $key, mixed $default = null): mixed
    {
        return self::settingFor(self::current(), $key, $default);
    }

    /** নির্দিষ্ট লেআউটের মান (অ্যাডমিন অন্য থিম সম্পাদনা করার সময় লাগে) */
    public static function settingFor(string $layout, string $key, mixed $default = null): mixed
    {
        $sentinel = '__hiba_absent__';
        $own = Settings::get(self::keyFor($layout, $key), $sentinel);
        if ($own !== $sentinel && $own !== null && $own !== '') {
            return $own;
        }

        return Settings::get($key, $default);
    }

    /** অ্যাডমিন ফর্মে দেখানোর জন্য: এই লেআউটে সরাসরি সেট করা আছে কি না */
    public static function hasOwn(string $layout, string $key): bool
    {
        $v = Settings::get(self::keyFor($layout, $key), '__hiba_absent__');

        return $v !== '__hiba_absent__' && $v !== null && $v !== '';
    }

    public static function current(): string
    {
        $key = (string) setting('home.layout', 'classic');

        return array_key_exists($key, self::LAYOUTS) ? $key : 'classic';
    }

    /** ওই লেআউটের সেকশনগুলো, অ্যাডমিনের ক্রম ও দৃশ্যমানতা মেনে */
    public static function sections(?string $layout = null): array
    {
        $layout ??= self::current();
        $defaults = self::SECTIONS[$layout] ?? self::SECTIONS['classic'];

        $saved = setting('home.sections.' . $layout);
        $saved = is_array($saved) ? $saved : [];

        $rows = [];
        foreach ($defaults as $i => $key) {
            $row = collect($saved)->firstWhere('key', $key);
            $rows[] = [
                'key' => $key,
                'label' => __t(self::SECTION_LABELS[$key] ?? $key),
                'visible' => $row['visible'] ?? true,
                'order' => $row['order'] ?? $i,
            ];
        }
        usort($rows, fn ($a, $b) => $a['order'] <=> $b['order']);

        return array_values(array_filter($rows, fn ($r) => $r['visible']));
    }

    /** পেজে দেখানোর সব ডেটা একসাথে */
    public static function data(): array
    {
        $layout = self::current();
        $listingCount = max(1, min(30, (int) self::settingFor($layout, 'home.listings_count', 12)));
        $defaultHubCount = in_array($layout, ['impact', 'civic'], true) ? 3 : 2;
        $hubCount = max(1, min(12, (int) self::settingFor($layout, 'home.hubs_count', $defaultHubCount)));
        $storyCount = max(1, min(12, (int) self::settingFor($layout, 'home.stories_count', 3)));

        // v16 — সেশন/লগইন করা সদস্যের lat/lng থাকলে দূরত্বও সাথেই আসে
        $uLat = session('geo_latlng.lat') ?? optional(auth()->user())->lat;
        $uLng = session('geo_latlng.lng') ?? optional(auth()->user())->lng;

        $listings = Listing::approved()
            ->with(['category', 'district', 'upazila'])
            ->latest()
            ->limit($listingCount)
            ->get()
            ->each(function ($l) use ($uLat, $uLng) {
                $l->setAttribute('distance_km', Listing::distanceKm($uLat ? (float) $uLat : null, $uLng ? (float) $uLng : null, $l->lat, $l->lng));
            });

        $hubs = SafeHub::where('is_active', true)->with('district')->limit($hubCount)->get();
        $stories = \App\Models\Story::approved()->with('author')->latest()->limit($storyCount)->get();

        return self::civicData($layout, $listingCount) + [
            'homeLayout' => $layout,
            'homeHubsCount' => $hubCount,
            'homeStoriesCount' => $storyCount,
            'nearbyHubs' => $hubs,
            'hubs' => $hubs,
            'stories' => $stories,
            'homeSections' => self::sections($layout),
            'layoutInfo' => self::LAYOUTS[$layout],
            'feed' => $listings,
            'categories' => \App\Models\Category::orderBy('name_bn')->limit(12)->get(),
            'homeWishes' => setting_bool('features.wishlist', true) && in_array((string) setting('home.wishes_location', 'home'), ['home', 'both'], true)
                ? \App\Models\Wish::whereIn('status', ['open', 'matched'])->with(['district', 'requester'])->latest()->limit(max(1, min(12, (int) setting('home.wishes_count', 3))))->get()
                : collect(),
            'stats' => self::stats(),
            'cmsCards' => CmsPage::published()->orderBy('sort_order')->limit(4)->get(),
            'campaigns' => \App\Models\Campaign::where('status', 'active')->latest()->limit(3)->get(),
        ];
    }

    /**
     * "civic" হোম (hibav2 রিপো) — হিরোর লাইভ সংখ্যা, ফিল্টার-বার ও বিশ্বাস-ব্যাজের ডেটা।
     *
     * hibav2-তে এই মাপগুলো `ImpactNumbers` ও ক্যাটাগরি-কাউন্ট থেকে আসে; এখানে সেটাই
     * সত্যিকারের ডেটাবেস থেকে গোনা হয় — কোনো সাজানো (seeded) প্রচারমূলক সংখ্যা নয়।
     * পুরোনো `HomeController::$stats`-এ যেখানে +1480/+3120 যোগ করা ছিল, সেটি বাদ।
     */
    public static function civicData(string $layout, ?int $listingCount = null): array
    {
        $listingCount = max(1, min(30, $listingCount ?? (int) self::settingFor($layout, 'home.listings_count', 12)));
        $listings = self::liveListings($listingCount);

        try {
            $counts = ['all' => \App\Models\Listing::approved()->count()];
            foreach (\App\Models\Category::withCount(['listings as live_count' => fn ($q) => $q->approved()])->get() as $cat) {
                $counts[$cat->slug] = (int) $cat->live_count;
            }

            $filters = [
                'category' => request()->string('category', 'all')->toString(),
                'condition' => request()->string('condition', 'all')->toString(),
                'handover' => request()->string('handover', 'all')->toString(),
                'location_id' => (int) request()->query('location_id', 0),
                'search' => request()->string('search')->toString(),
            ];

            return [
                'civic' => true,
                // হিরোর লেখা অ্যাডমিন-নিয়ন্ত্রিত (খালি রাখলে ডিফল্ট লেখা ফিরে আসে)
                'civicTexts' => [
                    // v25.2 — থিমভিত্তিক হিরো-লেখা আগে, না থাকলে সাধারণ মান
                    'eyebrow' => (string) self::setting('home.civic.eyebrow', ''),
                    'title' => (string) self::setting('home.civic.title', ''),
                    'subtitle' => (string) self::setting('home.civic.subtitle', ''),
                    'body' => (string) self::setting('home.civic.body', ''),
                    'cta_title' => (string) setting('home.civic.cta_title', ''),
                    'cta_body' => (string) setting('home.civic.cta_body', ''),
                ],
                'civicFilters' => $filters,
                'civicListings' => self::filteredFeed($filters, $listingCount),
                'civicCounts' => $counts,
                'civicTotal' => $counts['all'],
                'civicCategories' => \App\Models\Category::withCount(['listings as live_count' => fn ($q) => $q->approved()])->orderBy('sort_order')->get(),
                'civicDivisions' => \App\Models\Division::orderBy('name_bn')->get(),
                'civicMetrics' => [
                    'gifts' => $counts['all'],
                    'handovers' => \App\Models\Handover::where('status', 'completed')->count(),
                    'members' => \App\Models\User::count(),
                    'hubs' => SafeHub::where('is_active', true)->count(),
                    'stories' => \App\Models\Story::where('status', 'approved')->count(),
                    'open_wishes' => \App\Models\Wish::where('status', 'open')->count(),
                ],
                'civicFeatured' => \App\Models\Campaign::where('status', 'active')->where('is_featured', true)->first()
                    ?? \App\Models\Campaign::where('status', 'active')->latest()->first(),
                'civicNewestStory' => \App\Models\Story::where('status', 'approved')->with('author')->latest()->first(),
                'civicPhoto' => self::heroPhoto($listings),
                'feed' => $listings,
            ];
        } catch (\Throwable $e) {
            // হোমপেজ কোনো অবস্থাতেই ৫০০ হবে না — খালি ডেটা দিয়ে এগিয়ে যাই
            return ['civic' => true, 'feed' => $listings, 'civicListings' => $listings, 'civicCounts' => ['all' => 0]];
        }
    }

    /** হোম গ্রিডের উপহার — 8টি, hibav2-র মতোই */
    public static function liveListings(int $limit = 8)
    {
        return Listing::approved()
            ->with(['donor', 'category', 'district', 'preferredHub'])
            ->latest('approved_at')
            ->limit($limit)
            ->get();
    }

    /** সার্চ/ক্যাটাগরি/এলাকা/অবস্থা — hibav2-র `Listing::filtered()` এর সরল রূপ */
    public static function filteredFeed(array $f, int $limit = 8)
    {
        $q = Listing::approved()->with(['donor', 'category', 'district', 'preferredHub']);

        if (($f['category'] ?? 'all') !== 'all' && $f['category'] !== '') {
            $q->whereHas('category', fn ($c) => $c->where('slug', $f['category']));
        }
        if (($f['condition'] ?? 'all') !== 'all') {
            $q->where('condition', $f['condition']);
        }
        if (($f['handover'] ?? 'all') !== 'all') {
            $q->where('handover_mode', $f['handover']);
        }
        if (! empty($f['search'])) {
            $needle = '%' . $f['search'] . '%';
            $q->where(fn ($w) => $w->where('title', 'like', $needle)->orWhere('description', 'like', $needle));
        }
        if (! empty($f['location_id'])) {
            $loc = (int) $f['location_id'];
            $q->where(fn ($w) => $w->where('division_id', $loc)->orWhere('district_id', $loc));
        }

        return $q->latest('approved_at')->limit(max(1, min(30, $limit)))->get();
    }

    /** হিরোর ছবি — প্রথম উপহারের ছবি, না থাকলে ফিক্সচার */
    public static function heroPhoto($listings): ?string
    {
        foreach ($listings as $l) {
            $photos = is_array($l->photos) ? $l->photos : [];
            if (! empty($photos[0])) {
                $p = (string) $photos[0];

                return \Illuminate\Support\Str::startsWith($p, ['http://', 'https://']) ? $p : asset('storage/' . ltrim($p, '/'));
            }
        }

        return null;
    }

    public static function stats(): array
    {
        try {
            return [
                'gifts' => Listing::whereIn('status', ['approved', 'reserved', 'completed'])->count(),
                'members' => \App\Models\User::count(),
                'hubs' => SafeHub::where('is_active', true)->count(),
                'handovers' => \App\Models\Handover::where('status', 'completed')->count(),
            ];
        } catch (\Throwable $e) {
            return ['gifts' => 0, 'members' => 0, 'hubs' => 0, 'handovers' => 0];
        }
    }
}
