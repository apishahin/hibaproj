<?php

namespace App\Support;

/**
 * CMS ব্লক-বিল্ডার — অ্যাডমিন পেজে সেকশন যোগ/সাজানো/মুছে ফেলেন, কোড ছোঁয়া লাগে না।
 * প্রতিটি ব্লক JSON হিসেবে cms_pages.blocks-এ সংরক্ষিত হয়, তাই:
 *   · কোনো মাইগ্রেশন ছাড়াই নতুন ব্লক টাইপ যোগ করা যায়
 *   · ব্লক টাইপ বদলালেও পুরোনো ডেটা নষ্ট হয় না
 */
class CmsBlocks
{
    public const TYPES = [
        'hero' => [
            'label' => 'হিরো (বড় ব্যানার)',
            'icon' => 'wallpaper',
            'fields' => [
                'title' => ['label' => 'শিরোনাম', 'type' => 'text'],
                'subtitle' => ['label' => 'উপ-শিরোনাম', 'type' => 'textarea'],
                'image' => ['label' => 'ছবি (path বা URL)', 'type' => 'text'],
                'button_label' => ['label' => 'বাটনের লেখা', 'type' => 'text'],
                'button_url' => ['label' => 'বাটনের লিংক', 'type' => 'text'],
            ],
        ],
        'rich_text' => [
            'label' => 'লেখা (রিচ টেক্সট)',
            'icon' => 'notes',
            'fields' => [
                'heading' => ['label' => 'শিরোনাম (ঐচ্ছিক)', 'type' => 'text'],
                'body' => ['label' => 'বর্ণনা (HTML চলবে)', 'type' => 'textarea'],
            ],
        ],
        'image' => [
            'label' => 'একটি ছবি',
            'icon' => 'image',
            'fields' => [
                'image' => ['label' => 'ছবি (path বা URL)', 'type' => 'text'],
                'caption' => ['label' => 'ক্যাপশন', 'type' => 'text'],
            ],
        ],
        'gallery' => [
            'label' => 'গ্যালারি (একাধিক ছবি)',
            'icon' => 'photo_library',
            'fields' => [
                'images' => ['label' => 'ছবির তালিকা (কমা দিয়ে)', 'type' => 'textarea'],
            ],
        ],
        'cards' => [
            'label' => 'কার্ড গ্রিড',
            'icon' => 'grid_view',
            'fields' => [
                'heading' => ['label' => 'শিরোনাম', 'type' => 'text'],
                'items' => ['label' => 'প্রতি লাইনে: আইকন | শিরোনাম | বর্ণনা', 'type' => 'textarea'],
            ],
        ],
        'steps' => [
            'label' => 'ধাপ (১-২-৩)',
            'icon' => 'stairs',
            'fields' => [
                'heading' => ['label' => 'শিরোনাম', 'type' => 'text'],
                'items' => ['label' => 'প্রতি লাইনে: শিরোনাম | বর্ণনা', 'type' => 'textarea'],
            ],
        ],
        'faq' => [
            'label' => 'প্রশ্নোত্তর',
            'icon' => 'help',
            'fields' => [
                'heading' => ['label' => 'শিরোনাম', 'type' => 'text'],
                'items' => ['label' => 'প্রতি লাইনে: প্রশ্ন | উত্তর', 'type' => 'textarea'],
            ],
        ],
        'cta' => [
            'label' => 'আবেদন/বাটন (CTA)',
            'icon' => 'touch_app',
            'fields' => [
                'title' => ['label' => 'শিরোনাম', 'type' => 'text'],
                'body' => ['label' => 'বর্ণনা', 'type' => 'textarea'],
                'button_label' => ['label' => 'বাটনের লেখা', 'type' => 'text'],
                'button_url' => ['label' => 'বাটনের লিংক', 'type' => 'text'],
            ],
        ],
        'recent_gifts' => [
            'label' => 'সাম্প্রতিক উপহার (স্বয়ংক্রিয়)',
            'icon' => 'auto_awesome',
            'fields' => [
                'heading' => ['label' => 'শিরোনাম', 'type' => 'text'],
                'limit' => ['label' => 'কতটি (সর্বোচ্চ ৮)', 'type' => 'number'],
            ],
        ],
        'stats' => [
            'label' => 'পরিসংখ্যান (সাইট থেকে)',
            'icon' => 'monitoring',
            'fields' => ['heading' => ['label' => 'শিরোনাম', 'type' => 'text']],
        ],
        'contact' => [
            'label' => 'যোগাযোগ (@mail, ফোন)',
            'icon' => 'contact_mail',
            'fields' => [
                'body' => ['label' => 'পরিচিতি লাইন', 'type' => 'textarea'],
                'show_form' => ['label' => 'ফর্ম দেখাও (1/0)', 'type' => 'text'],
            ],
        ],
    ];

    /** সব ব্লকের ডিফল্ট ভ্যালু */
    public static function blank(string $type): array
    {
        $out = ['type' => $type, 'id' => uniqid('b', true)];
        foreach (self::TYPES[$type]['fields'] ?? [] as $key => $meta) {
            $out[$key] = '';
        }

        return $out;
    }

    /** "a | b | c" লাইন → অ্যারে */
    public static function lines(?string $value, int $parts = 2): array
    {
        $rows = [];
        foreach (preg_split("/\r\n|\n|\r/", (string) $value) as $line) {
            if (trim($line) === '') {
                continue;
            }
            $cells = array_pad(array_map('trim', explode('|', $line)), $parts, '');
            $rows[] = array_slice($cells, 0, $parts);
        }

        return $rows;
    }

    public static function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return preg_match('~^https?://~i', $path) ? $path : url('storage/' . ltrim($path, '/'));
    }

    /** পুরোনো (ব্লকবিহীন) পেজের জন্য একটি ব্লক বানানো */
    public static function fromBody(string $body, ?string $hero): array
    {
        $blocks = [];
        if ($hero) {
            $blocks[] = self::blank('hero') + ['image' => $hero, 'title' => ''];
        }
        $blocks[] = self::blank('rich_text') + ['body' => $body];

        return $blocks;
    }
}
