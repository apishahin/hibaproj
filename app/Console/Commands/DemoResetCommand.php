<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * `php artisan hiba:reset-demo` — ডেমো ডেটা আবার তৈরি করে।
 * ভুল করে কিছু মুছে ফেললে বা প্রেজেন্টেশনের আগে ব্যবহার করুন।
 */
class DemoResetCommand extends Command
{
    protected $signature = 'hiba:reset-demo';

    protected $description = 'হীবার বাংলা ডেমো ডেটা পুনরায় তৈরি করে';

    public function handle(): int
    {
        if (app()->environment('production')) {
            $this->components->error(__t('নিরাপত্তার জন্য লাইভ সাইটে ডেমো রিসেট নিষিদ্ধ।'));

            return self::FAILURE;
        }

        // Deliberately avoid schema resets. This command only runs the demo seeders locally.
        $this->call('db:seed', ['--class' => \Database\Seeders\DemoSeeder::class, '--force' => true]);
        $this->call('db:seed', ['--class' => \Database\Seeders\DemoNotificationSeeder::class, '--force' => true]);

        $this->newLine();
        $this->components->info(__t('ডেমো ডেটা প্রস্তুত হয়েছে; কোনো default password দেওয়া হয়নি।'));

        return self::SUCCESS;
    }
}
