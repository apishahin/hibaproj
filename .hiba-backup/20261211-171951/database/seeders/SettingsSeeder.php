<?php

namespace Database\Seeders;

use App\Support\Settings;
use Illuminate\Database\Seeder;

/**
 * সব ডিফল্ট সেটিং platform_settings টেবিলে বসিয়ে দেয়,
 * যাতে অ্যাডমিন প্যানেল খালি না দেখায়।
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Settings::DEFAULTS as $key => $value) {
            $group = explode('.', $key)[0];
            // আগে থেকে থাকলে অ্যাডমিনের দেওয়া মান অক্ষত রাখি
            \App\Models\PlatformSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
            \Illuminate\Support\Facades\Cache::forget("setting:{$key}");
        }
    }
}
