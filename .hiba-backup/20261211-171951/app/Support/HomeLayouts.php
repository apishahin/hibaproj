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
    ];

    /** প্রতিটি লেআউটে কোন কোন সেকশন থাকে */
    public const SECTIONS = [
        'classic' => ['hero', 'campaign', 'categories', 'grid', 'hubs', 'how', 'impact', 'stories', 'cta'],
        'marketplace' => ['search_hero', 'category_rail', 'filters', 'grid', 'hubs', 'how', 'cta'],
        'impact' => ['impact_hero', 'numbers', 'campaign', 'stories', 'impact', 'hubs', 'cta'],
    ];

    public const SECTION_LABELS = [
        'hero' => 'হিরো',
        'impact_hero' => 'ইমপ্যাক্ট হিরো',
        'search_hero' => 'খোঁজা-হিরো (মার্কেটপ্লেস)',
        'impact_strip' => 'পরিসংখ্যান স্ট্রিপ',
        'categories' => 'ক্যাটাগরি',
        'category_rail' => 'ক্যাটাগরি রেল',
        'filters' => 'অনুসন্ধান ও ফিল্টার',
        'grid' => 'উপহারের গ্রিড',
        'nearby' => 'নিকটবর্তী উপহার',
        'numbers' => 'প্রভাবের সংখ্যা',
        'stories' => 'কৃতজ্ঞতার গল্প',
        'campaigns' => 'ক্যাম্পেইন',
        'impact' => 'স্বচ্ছতা ও প্রভাব',
        'hubs' => 'সেফ হাব',
        'how_it_works' => 'কিভাবে কাজ করে',
        'cta' => 'শেষ আবেদন (CTA)',
    ];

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
                'label' => self::SECTION_LABELS[$key] ?? $key,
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

        $listings = Listing::approved()
            ->with(['category', 'district'])
            ->latest()
            ->limit(12)
            ->get();

        return [
            'homeLayout' => $layout,
            'homeSections' => self::sections($layout),
            'layoutInfo' => self::LAYOUTS[$layout],
            'feed' => $listings,
            'categories' => \App\Models\Category::orderBy('name_bn')->limit(12)->get(),
            'hubs' => SafeHub::where('is_active', true)->with('district')->limit(6)->get(),
            'stories' => \App\Models\Story::where('status', 'approved')->latest()->limit(3)->get(),
            'stats' => self::stats(),
            'cmsCards' => CmsPage::published()->orderBy('sort_order')->limit(4)->get(),
            'campaigns' => \App\Models\Campaign::where('status', 'active')->latest()->limit(3)->get(),
        ];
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
