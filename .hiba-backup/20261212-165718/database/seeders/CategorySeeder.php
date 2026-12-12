<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['baby', 'শিশু ও পোশাক', 'Baby & Clothing', 'child_care', 1],
            ['books', 'বই ও শিক্ষা', 'Books & Education', 'menu_book', 2],
            ['electronics', 'ইলেকট্রনিকস', 'Electronics', 'computer', 3],
            ['furniture', 'আসবাবপত্র', 'Furniture', 'weekend', 4],
            ['kitchen', 'রান্নাঘর', 'Kitchen', 'soup_kitchen', 5],
            ['medical', 'চিকিৎসা সরঞ্জাম', 'Medical Equipment', 'medical_services', 6],
            ['winter', 'শীতবস্ত্র', 'Winter Wear', 'ac_unit', 7],
            ['stationery', 'স্টেশনারি', 'Stationery', 'edit_note', 8],
            ['mobility', 'চলাচল সহায়তা', 'Mobility & Accessibility', 'accessible', 9],
            ['toys', 'খেলনা ও শিশু-সামগ্রী', 'Toys & Kids', 'toys', 10],
            ['household', 'ঘরের সরঞ্জাম', 'Household Items', 'chair', 11],
            ['others', 'অন্যান্য', 'Others', 'category', 12],
        ];

        foreach ($categories as [$slug, $bn, $en, $icon, $order]) {
            Category::updateOrCreate(['slug' => $slug], [
                'name_bn' => $bn, 'name_en' => $en, 'icon' => $icon,
                'sort_order' => $order, 'is_active' => true,
            ]);
        }

        // ডেমো সিডের ভুয়া ক্যাটাগরি (harum-8708, enim-6246…) সরিয়ে দেওয়া।
        // চেনার নিয়ম: name_bn পুরোটাই ইংরেজি অক্ষর এবং slug-এর শেষে র‍্যান্ডম সংখ্যা —
        // یعنی faker-এর তৈরি। অ্যাডমিনের বানানো বাংলা ক্যাটাগরিকে কখনো মোছা হবে না।
        $canonical = array_column($categories, 0);
        $junk = Category::all()->reject(function (Category $c) use ($canonical) {
            return in_array($c->slug, $canonical, true);
        })->filter(function (Category $c) {
            $asciiName = ! preg_match('/[\x{0980}-\x{09FF}]/u', (string) $c->name_bn);

            return $asciiName && preg_match('/^[a-z]+-\d{3,5}$/', (string) $c->slug) === 1;
        });

        if ($junk->isNotEmpty()) {
            $fallback = Category::where('slug', 'others')->value('id');

            foreach ($junk as $c) {
                if ($fallback) {
                    // ভুয়া ক্যাটাগরির আন্ডারে থাকা লিস্টিং "অন্যান্য"-তে সরিয়ে দেওয়া
                    \App\Models\Listing::where('category_id', $c->id)->update(['category_id' => $fallback]);
                    \App\Models\Wish::where('category_id', $c->id)->update(['category_id' => $fallback]);
                }
                $c->delete();
            }
        }
    }
}
