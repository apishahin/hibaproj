<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoNotificationSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('DemoNotificationSeeder skipped in production.');

            return;
        }

        $member = User::where('email', 'member@hiba.test')->first();

        if (! $member || $member->notifications()->exists()) {
            return;
        }

        $items = [
            ['handshake', 'হস্তান্তরের সময় নির্ধারিত হয়েছে', 'কাল সকাল ১১টায় ধানমন্ডি কমিউনিটি সেন্টারে হস্তান্তর।'],
            ['forum', 'নতুন বার্তা', 'মধ্যস্থতাকারী নাসরিন আক্তার একটি বার্তা পাঠিয়েছেন।'],
            ['verified', 'আপনার উপহার অনুমোদিত হয়েছে', '“শীতের গরম জ্যাকেট” তালিকাটি এখন প্রকাশ্যে দেখা যাচ্ছে।'],
            ['favorite', 'আপনার চাওয়ায় সাড়া মিলেছে', 'একজন প্রতিবেশী আপনার উইশলিস্ট আইটেমে সহায়তার প্রস্তাব দিয়েছেন।'],
        ];

        foreach ($items as $i => [$icon, $title, $body]) {
            $member->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\HibaNotice',
                'data' => ['icon' => $icon, 'title' => $title, 'body' => $body],
                'read_at' => $i > 1 ? now()->subDay() : null,
                'created_at' => now()->subHours($i * 5 + 1),
                'updated_at' => now()->subHours($i * 5 + 1),
            ]);
        }
    }
}
