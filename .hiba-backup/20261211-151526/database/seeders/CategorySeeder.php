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
            ['others', 'অন্যান্য', 'Others', 'category', 9],
        ];

        foreach ($categories as [$slug, $bn, $en, $icon, $order]) {
            Category::updateOrCreate(['slug' => $slug], [
                'name_bn' => $bn, 'name_en' => $en, 'icon' => $icon,
                'sort_order' => $order, 'is_active' => true,
            ]);
        }
    }
}
