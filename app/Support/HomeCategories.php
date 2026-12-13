<?php

namespace App\Support;

/**
 * v25 — হোমপেজের ক্যাটাগরি সেকশন সংক্রান্ত হিসাব।
 * v25.2 — টগল বাদ: ক্যাটাগরিগুলো এখন সবসময় দেখা যায় (initialOpen সবসময় true)।
 */
class HomeCategories
{
    /** v25.2 — আর কোনো টগল নেই, তাই সবসময় খোলা (পুরোনো সেশন-মান উপেক্ষা করা হয়) */
    public static function initialOpen(): bool
    {
        return true;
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
