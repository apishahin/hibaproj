<?php

namespace App\Support;

use App\Models\Listing;
use App\Models\User;

/** v16 — SEO: মেটা ট্যাগ, OG/Twitter কার্ড, canonical, Schema.org এবং sitemap — সব অ্যাডমিন-নিয়ন্ত্রিত */
class Seo
{
    public static function enabled(): bool
    {
        return (bool) setting_bool('seo.enabled', true);
    }

    /** পেজের শিরোনাম — সাফিক্স সহ */
    public static function title(?string $title = null): string
    {
        $site = \App\Support\Locale::text((string) setting('site.name', ''), __t('হীবা'));
        $rawSuffix = trim((string) setting('seo.title_suffix', ''));
        $defaultSuffix = (string) (\App\Support\Settings::DEFAULTS['seo.title_suffix'] ?? '— হীবা');
        $usesDefaultSuffix = $rawSuffix === '' || $rawSuffix === $defaultSuffix;
        $suffix = $usesDefaultSuffix ? '— ' . $site : \App\Support\Locale::text($rawSuffix);

        if (! $title) {
            return $site;
        }

        $title = trim($title);
        // পুরোনো কন্ট্রোলার-শিরোনামের default "— হীবা" সরিয়ে নতুন ব্র্যান্ডের নাম বসাই।
        if ($site !== 'হীবা' && preg_match('/\s*[—–-]\s*হীবা$/u', $title)) {
            $title = trim((string) preg_replace('/\s*[—–-]\s*হীবা$/u', '', $title));
        }

        // শিরোনামে আগেই বর্তমান সাইটের নাম থাকলে আবার জোড়া দিই না।
        return str_contains($title, (string) $site) ? $title : $title . ' ' . $suffix;
    }

    public static function description(?string $override = null): string
    {
        $desc = $override ?: setting('seo.description', '');

        return mb_substr(trim(preg_replace('/\s+/u', ' ', (string) $desc)), 0, 300);
    }

    public static function ogImage(?Listing $listing = null, ?User $donor = null): string
    {
        if ($listing && ! empty($listing->photos[0] ?? null)) {
            return url('storage/' . $listing->photos[0]);
        }
        if ($donor && $donor->avatar_path) {
            return $donor->avatarUrl();
        }

        $custom = (string) setting('seo.og_image', '');

        return $custom !== '' ? (str_starts_with($custom, 'http') ? $custom : url('storage/' . $custom)) : url('/images/og-default.png');
    }

    /** Schema.org JSON-LD — সাইট, সংগঠন ও উপহারের জন্য */
    public static function schema(?Listing $listing = null): string
    {
        if (! setting_bool('seo.schema', true)) {
            return '';
        }

        $site = (string) setting('site.name', __t('হীবা'));
        $base = url('/');

        $graph = [[
            '@type' => 'WebSite',
            '@id' => $base . '#website',
            'url' => $base,
            'name' => $site,
            'inLanguage' => 'bn-BD',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/explore') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ], [
            '@type' => 'Organization',
            '@id' => $base . '#org',
            'name' => $site,
            'url' => $base,
            'logo' => url('/images/logo.png'),
            'sameAs' => array_values(array_filter([setting('site.facebook'), setting('site.youtube')])),
        ]];

        if ($listing) {
            $graph[] = [
                '@type' => 'Product',
                'name' => $listing->title,
                'description' => mb_substr(strip_tags((string) $listing->description), 0, 400),
                'image' => self::ogImage($listing),
                'url' => route('listings.show', $listing),
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '0',
                    'priceCurrency' => 'BDT',
                    'availability' => $listing->status === 'approved' ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                    'url' => route('listings.show', $listing),
                ],
                'itemCondition' => 'https://schema.org/UsedCondition',
            ];
        }

        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /** sitemap.xml-এর জন্য সব পাবলিক ঠিকানা */
    public static function urls(): array
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('listings.explore'), 'priority' => '0.9', 'changefreq' => 'hourly'],
            ['loc' => url('/impact'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => url('/stories'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => url('/campaigns'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => url('/safe-hubs'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => url('/how-it-works'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ];

        Listing::approved()->latest('approved_at')->limit(2000)->get(['slug', 'updated_at'])
            ->each(fn ($l) => $urls[] = [
                'loc' => route('listings.show', $l),
                'lastmod' => $l->updated_at?->toAtomString(),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ]);

        return $urls;
    }
}
