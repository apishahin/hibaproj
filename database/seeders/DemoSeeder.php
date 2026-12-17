<?php

namespace Database\Seeders;

use App\Models\AbuseReport;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;
use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\SafeHub;
use App\Models\Story;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\Wish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Never create predictable demo users, including a super-admin, in production.
        if (app()->environment('production')) {
            $this->command?->warn('DemoSeeder skipped: demo accounts and content are disabled in production.');

            return;
        }

        $hubs = SafeHub::all();
        $categories = Category::all();

        /* ---------- ব্যবহারকারী ---------- */
        $superAdmin = User::updateOrCreate(['email' => 'admin@hiba.test'], [
            'name' => 'হিবা প্রশাসক', 'phone' => '01700000001', 'password' => Hash::make(\Illuminate\Support\Str::random(48)),
            'division_id' => 1, 'district_id' => 1, 'onboarding_completed' => true,
            'onboarding_completed_at' => now(), 'is_verified' => true, 'trust_tier' => 'trusted',
            'preferred_intent' => 'both', 'show_phone' => false,
        ]);
        $superAdmin->syncRoles(['super-admin']);

        $mediator = User::updateOrCreate(['email' => 'mediator@hiba.test'], [
            'name' => 'নাসরিন আক্তার', 'phone' => '01700000002', 'password' => Hash::make(\Illuminate\Support\Str::random(48)),
            'division_id' => 1, 'district_id' => 1, 'onboarding_completed' => true,
            'onboarding_completed_at' => now(), 'is_verified' => true, 'trust_tier' => 'verified',
            'hub_verified_at' => now(),
        ]);
        $mediator->syncRoles(['mediator']);

        $moderator = User::updateOrCreate(['email' => 'moderator@hiba.test'], [
            'name' => 'রাফিদ হাসান', 'phone' => '01700000003', 'password' => Hash::make(\Illuminate\Support\Str::random(48)),
            'division_id' => 1, 'district_id' => 1, 'onboarding_completed' => true,
            'onboarding_completed_at' => now(), 'is_verified' => true, 'trust_tier' => 'trusted',
        ]);
        $moderator->syncRoles(['moderator']);

        $member = User::updateOrCreate(['email' => 'member@hiba.test'], [
            'name' => 'সাদিয়া রহমান', 'phone' => '01700000004', 'password' => Hash::make(\Illuminate\Support\Str::random(48)),
            'division_id' => 1, 'district_id' => 1, 'onboarding_completed' => true,
            'onboarding_completed_at' => now(), 'trust_tier' => 'verified', 'karma_points' => 42,
        ]);
        $member->syncRoles(['member']);

        $donors = User::factory()->count(8)->create();
        foreach ($donors as $d) {
            $d->assignRole('member');
        }

        $recipients = User::factory()->count(6)->create();
        foreach ($recipients as $r) {
            $r->assignRole('member');
        }

        if ($hubs->isNotEmpty()) {
            $hubs->first()->update(['assigned_mediator_id' => $mediator->id]);
        }

        /* ---------- উপহার তালিকা ---------- */
        $titles = [
            'শিশুর সাইকেল (৪–৭ বছর)', 'শীতের গরম জ্যাকেট', 'পড়ার টেবিল ল্যাম্প', 'টিফিন বক্স ও ফ্লাস্ক',
            'গরমের কম্বল (নতুন)', 'মেডিকেল হুইলচেয়ার', 'স্কুল ব্যাগ ও খাতা সেট', 'রান্নার হাঁড়ি সেট',
            'কম্পিউটার কি-বোর্ড', 'বাচ্চাদের বইয়ের বান্ডেল', 'সিলিং ফ্যান', 'ক্রিকেট ব্যাট ও বল',
        ];

        // প্রতিটি উপহারের জন্য আলাদা, বিশ্বাসযোগ্য বাংলা বর্ণনা
        $descriptions = [
            'শিশুর সাইকেল (৪–৭ বছর)' => 'ছেলের বয়স এখন সাত, সাইকেলটা ওর জন্য ছোট হয়ে গেছে। চাকাগুলো ঠিকঠাক ঘোরে, ব্রেক কাজ করে। যে শিশুর স্কুল দূরে, তার কাজে লাগবে।',
            'শীতের গরম জ্যাকেট' => 'গত শীতে কিনেছিলাম, মাপ এখন ছোট হয়ে গেছে। ভালোভাবে ধোয়া, কোনো দাগ বা ছিঁড়ে যাওয়া নেই।',
            'পড়ার টেবিল ল্যাম্প' => 'সন্ধ্যায় পড়ার জন্য ব্যবহার করতাম, এখন LED টিউব লাগিয়েছি। আলো ঠিক আছে, সুইচে সমস্যা নেই।',
            'টিফিন বক্স ও ফ্লাস্ক' => 'দুই সন্তানের জন্য কিনেছিলাম, একটা অব্যবহৃত পড়ে আছে। স্টিলের বোতলসহ দিচ্ছি।',
            'গরমের কম্বল (নতুন)' => 'দোকান থেকে নতুন কিনে রেখেছিলাম, ব্যবহারই হয়নি। প্যাকেট খোলা, তবে সম্পূর্ণ নতুন।',
            'মেডিকেল হুইলচেয়ার' => 'দাদার জন্য ব্যবহার করা হতো, তিনি এখন আর হাঁটাচলা করতে পারেন না। চাকা ও হ্যান্ডেল ঠিক আছে, ভাঁজ করা যায়।',
            'স্কুল ব্যাগ ও খাতা সেট' => 'মেয়ের ক্লাস বদলেছে, ব্যাগটা ব্যবহার হয়নি। ভেতরে কয়েকটা নতুন খাতা ও পেন রেখে দিচ্ছি।',
            'রান্নার হাঁড়ি সেট' => 'বিয়ের সময় পাওয়া সেট, আমরা কুকারে রান্না করি। চারটি হাঁড়ি, ঢাকনাসহ।',
            'কম্পিউটার কি-বোর্ড' => 'অফিসের পুরোনো কিবোর্ড, সব কী কাজ করে। তার দিয়ে বদলে ফেলেছি, তাই এখন অপ্রয়োজনীয়।',
            'বাচ্চাদের বইয়ের বান্ডেল' => 'ছেলেমেয়েরা বড় হয়ে গেছে, ক্লাস ১–৪ এর বাংলা ও ইংরেজি বইগুলো পড়ে নেই। কোনো পাতা ছেঁড়া নেই।',
            'সিলিং ফ্যান' => 'বাসা বদলানোর সময় খুলে ফেলেছি। মোটর ঠিক আছে, ব্লেডগুলো আলাদা করে দেওয়া হবে।',
            'ক্রিকেট ব্যাট ও বল' => 'পাড়ার ছেলেরা খেলত, এখন কেউ খেলে না। ব্যাটে হালকা দাগ, বলটা মোটামুটি নতুন।',
        ];

        foreach ($titles as $i => $title) {
            $listing = Listing::create([
                'donor_id' => $i < 2 ? $member->id : ($i < 5 ? $donors[$i % $donors->count()]->id : $donors->random()->id),
                'category_id' => $categories->random()->id,
                'title' => $title,
                'description' => $descriptions[$title] ?? 'পরিবারে আর ব্যবহার হচ্ছে না, তবে সম্পূর্ণ কার্যকর অবস্থায় আছে। যার সত্যিই প্রয়োজন, তার কাছে পৌঁছে দিতে চাই।',
                'condition' => collect(array_keys(Listing::CONDITIONS))->random(),
                'handover_mode' => 'safe_hub',
                'photos' => [],
                'division_id' => 1,
                'district_id' => 1,
                'preferred_hub_id' => $hubs->isNotEmpty() ? $hubs->random()->id : null,
                'status' => $i === 0 ? 'pending' : 'approved',
                'approved_at' => $i === 0 ? null : now()->subDays(rand(1, 20)),
                'is_featured' => $i % 5 === 0,
                'views_count' => rand(20, 480),
            ]);
        }

        /* ---------- চাওয়া ---------- */
        $wishData = [
            ['শীতের কম্বল দরকার', 'এই শীতে দুই সন্তানকে একই কম্বলে ঘুমাতে হয়। বড় একটু হলেও চলবে।'],
            ['ছেলের জন্য স্কুল ব্যাগ', 'ছেলের আগের ব্যাগের চেইন ছিঁড়ে গেছে। নতুন কেনার সামর্থ্য এখন নেই।'],
            ['হুইলচেয়ার ভাড়া দরকার', 'বাবার জন্য তিন মাসের জন্য একটা হুইলচেয়ার দরকার। হাসপাতালে আনা-নেওয়া করতে হবে।'],
            ['রান্নার গ্যাস চুলা', 'পুরোনো চুলার বার্নার বন্ধ হয়ে গেছে। ভাড়া বাসায় মালিক বদলে দিতে চান না।'],
            ['মেয়ের স্কুল জুতা', 'মেয়ের পায়ের মাপ বেড়েছে, জুতা এখন আর ফিট করে না। সাইজ ৩৩–৩৪ হলে ভালো হয়।'],
            ['পড়ার টেবিল ও চেয়ার', 'সন্তান এখন ক্লাস এইটে। মেঝেতে বসে পড়তে হয়, ঘাড় ব্যথা করে।'],
        ];
        foreach ($wishData as $w) {
            Wish::create([
                'requester_id' => $recipients->random()->id,
                'category_id' => $categories->random()->id,
                'title' => $w[0],
                'story' => $w[1],
                'urgency' => 'normal',
                'is_anonymous' => true,
                'division_id' => 1,
                'district_id' => 1,
                'status' => 'open',
            ]);
        }

        /* ---------- হস্তান্তর ---------- */
        $approved = Listing::where('status', 'approved')->take(3)->get();
        foreach ($approved as $i => $listing) {
            $handover = Handover::create([
                'listing_id' => $listing->id,
                'donor_id' => $listing->donor_id,
                'recipient_id' => $i === 0 ? $member->id : $recipients[$i % $recipients->count()]->id,
                'safe_hub_id' => $listing->preferred_hub_id ?? $hubs->first()?->id,
                'mediator_id' => $mediator->id,
                'scheduled_at' => now()->addDays($i + 1)->setHour(11),
                'status' => $i === 0 ? 'scheduled' : 'pending_acceptance',
                'allocated_table' => 'টেবিল-'.($i + 1),
            ]);

            if ($i === 0) {
                $listing->update(['status' => 'reserved']);
            }

            HandoverMessage::create([
                'handover_id' => $handover->id,
                'sender_id' => $mediator->id,
                'body' => 'আসসালামু আলাইকুম, হস্তান্তরের দিন ও সময় নিশ্চিত করা হয়েছে। সেফ হাবে আসার পথে সমস্যা হলে জানাবেন।',
            ]);
        }

        /* ---------- সম্পন্ন হস্তান্তর (গত ৬ মাস) ---------- */
        foreach (range(6, 1) as $monthsAgo) {
            $count = max(1, 8 - $monthsAgo);
            for ($n = 0; $n < $count; $n++) {
                $completedAt = now()->subMonths($monthsAgo)->addDays($n * 3);
                $item = Listing::create([
                    'donor_id' => $donors->random()->id,
                    'category_id' => $categories->random()->id,
                    'title' => 'হস্তান্তরকৃত উপহার #'.$monthsAgo.$n,
                    'description' => 'সফলভাবে হস্তান্তর সম্পন্ন হয়েছে যাচাইকৃত সেফ হাবে।',
                    'condition' => 'good',
                    'handover_mode' => 'safe_hub',
                    'photos' => [],
                    'division_id' => 1,
                    'district_id' => 1,
                    'status' => 'handed_over',
                    'approved_at' => $completedAt->copy()->subDays(5),
                ]);

                Handover::create([
                    'listing_id' => $item->id,
                    'donor_id' => $item->donor_id,
                    'recipient_id' => $recipients->random()->id,
                    'safe_hub_id' => $hubs->random()->id,
                    'mediator_id' => $mediator->id,
                    'scheduled_at' => $completedAt,
                    'status' => 'completed',
                    'verified_at' => $completedAt,
                    'completed_at' => $completedAt,
                ]);
            }
        }

        /* ---------- ক্যাম্পেইন ও অনুদান ---------- */
        $campaigns = Campaign::factory()->count(3)->create();
        $campaigns->each(function (Campaign $c, $i) use ($donors) {
            foreach ($donors->take(4) as $k => $d) {
                Donation::create([
                    'user_id' => $d->id,
                    'campaign_id' => $c->id,
                    'gateway' => 'bkash',
                    'transaction_id' => 'TXN-'.$c->id.'-'.$d->id.'-'.Str::upper(Str::random(4)),
                    'amount' => [100, 250, 500, 750, 1000, 1500][($c->id + $k) % 6],
                    'status' => 'completed',
                    'is_anonymous' => $k % 2 === 0,
                    'published_to_public_ledger' => true,
                    'verified_at' => now()->subDays(($c->id * 3 + $k * 2) % 40),
                ]);
            }
        });

        /* ---------- গল্প ---------- */
        Story::factory()->count(6)->create();

        /* ---------- পার্টনার ---------- */
        foreach (['ব্র্যাক', 'আশা ফাউন্ডেশন', 'জাগো ফাউন্ডেশন'] as $i => $p) {
            Partner::updateOrCreate(['name' => $p], [
                'type' => 'ngo', 'is_verified' => true, 'is_active' => true,
                'description' => 'হিবার নিরাপদ হস্তান্তর কার্যক্রমে সহযোগী সংস্থা।',
                'districts' => ['ঢাকা', 'চট্টগ্রাম'],
            ]);
        }

        /* ---------- স্বেচ্ছাসেবক আবেদন ---------- */
        VolunteerApplication::factory()->count(4)->create();
        VolunteerApplication::factory()->count(2)->create(['role_type' => 'mediator']);

        /* ---------- অভিযোগ ---------- */
        AbuseReport::factory()->count(3)->create();
    }
}
