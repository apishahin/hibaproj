<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * `php artisan hiba:reset-demo` — ডেমো ডেটা আবার তৈরি করে।
 * ভুল করে কিছু মুছে ফেললে বা প্রেজেন্টেশনের আগে ব্যবহার করুন।
 */
class DemoResetCommand extends Command
{
    protected $signature = 'hiba:reset-demo {--fresh : টেবিলগুলো ড্রপ করে নতুন করে বানাবে}';

    protected $description = 'হীবার বাংলা ডেমো ডেটা পুনরায় তৈরি করে';

    public function handle(): int
    {
        if ($this->option('fresh')) {
            $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
        } else {
            $this->call('db:seed', ['--force' => true]);
        }

        $this->newLine();
        $this->components->info(__t('ডেমো ডেটা প্রস্তুত। লগইন: admin@hiba.test / password'));

        return self::SUCCESS;
    }
}
