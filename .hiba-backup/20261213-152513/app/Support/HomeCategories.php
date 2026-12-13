<?php

namespace App\Support;

/** v25 — হোমপেজের ক্যাটাগরি সেকশন ডিফল্টে খোলা থাকবে কি না, তার এক জায়গার হিসাব। */
class HomeCategories
{
    /** সেশন → সেটিংস → (ডিফল্ট true) */
    public static function initialOpen(): bool
    {
        $session = session('home.categories.open');

        if ($session !== null) {
            return (bool) $session;
        }

        return (bool) Settings::get('home.categories_expanded', true);
    }

    /** অ্যাডমিন স্ক্রিনে দেখানোর জন্য ছোট সারাংশ */
    public static function summary(): array
    {
        return [
            'expanded' => (bool) Settings::get('home.categories_expanded', true),
            'count' => (int) Settings::get('home.categories_count', 12),
            'style' => (string) Settings::get('home.categories_style', 'grid'),
        ];
    }
}
