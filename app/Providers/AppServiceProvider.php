<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // v25.9 — প্রোডাকশনে faker না থাকলেও Seeder/Factory চলবে
        \App\Support\FakerShim::register();
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.hiba');
        Paginator::defaultSimpleView('vendor.pagination.hiba');

        // স্টোরেজ ছবির URL বর্তমান রিকোয়েস্টের হোস্ট/পোর্ট অনুযায়ী (localhost:8000, 127.0.0.1:8130 ইত্যাদি)
        try {
            if (app()->runningInConsole() === false || request()->getHost()) {
                config(['filesystems.disks.public.url' => url('storage')]);
            }
        } catch (\Throwable) {
            // কনসোল/কিউ কনটেক্সটে কিছুই করা লাগে না
        }

        // ব্লেড ভিউতেও setting()/settings()/setting_bool() কাজ করে (অটোলোড ফাইল লোড না হলেও)
        if (! function_exists('setting')) {
            require_once app_path('Support/helpers.php');
        }

        // v19 — মেইল (SMTP) অ্যাডমিন সেটিংস থেকে: .env ছোঁয়া লাগে না
        $this->configureMailFromSettings();

        // v25 — S3 / Cloudflare R2: অ্যাডমিন সেটিংস থেকে ডিস্ক কনফিগার
        $this->configureCloudStorage();
    }

    /**
     * v25 — ছবি/ফাইল S3 বা Cloudflare R2-তে রাখার ব্যবস্থা।
     * অ্যাক্সেস-কি অ্যাডমিন প্যানেলের সেটিংসে থাকে; সেখানে কিছু দেওয়া থাকলে
     * `s3` ও `r2` ডিস্ক রানটাইমে সেই মান দিয়ে সাজানো হয়।
     */
    private function configureCloudStorage(): void
    {
        try {
            if (\App\Support\Media::onCloud()) {
                $disk = \App\Support\Media::disk();
                config(['filesystems.disks.'.$disk => \App\Support\Media::diskConfig($disk)]);

                // ডিস্ক আগে থেকেই রেজলভ হয়ে গেলে সেটাও নতুন কনফিগে বদলে দিই
                \Illuminate\Support\Facades\Storage::forgetDisk($disk);
            }
        } catch (\Throwable) {
            // সেটিংস টেবিল না থাকলেও (ফ্রেশ ইনস্টল) সাইট চলবে
        }
    }

    /**
     * অ্যাডমিন প্যানেলে SMTP দেওয়া থাকলে সেটাই ব্যবহার হয়, নইলে .env-এর মান।
     * সবসময় try/catch — সেটিংস টেবিল না থাকলেও (ফ্রেশ ইনস্টলে migrate-এর আগে) সাইট চলবে।
     */
    private function configureMailFromSettings(): void
    {
        if (app()->runningInConsole() && ! app()->bound('request')) {
            // তবুও চালাই — কনসোল/কিউ থেকেও মেইল যেতে হবে
        }

        try {
            // ব্র্যান্ডের নাম — মেইলের হেডার ও ফুটার "Laravel" এর বদলে সাইটের নাম দেখাবে
            $siteName = (string) setting('site.name', '');
            if ($siteName !== '' && $siteName !== 'হীবা') {
                config(['app.name' => $siteName]);
            } elseif ($siteName !== '') {
                config(['app.name' => $siteName]);
            }

            $host = (string) setting('mail.host', '');

            if ($host !== '') {
                $encryption = (string) setting('mail.encryption', 'tls');
                $username = (string) setting('mail.username', '');
                $password = (string) setting('mail.password', '');

                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp.host' => $host,
                    'mail.mailers.smtp.port' => (int) setting('mail.port', 587),
                    'mail.mailers.smtp.encryption' => $encryption !== '' ? $encryption : null,
                    'mail.mailers.smtp.username' => $username !== '' ? $username : null,
                    'mail.mailers.smtp.password' => $password !== '' ? $password : null,
                ]);
            }

            $from = (string) setting('mail.from_address', '');
            if ($from === '' && (string) setting('mail.username', '') !== '') {
                $from = (string) setting('mail.username');
            }

            if ($from !== '') {
                config([
                    'mail.from.address' => $from,
                    'mail.from.name' => setting('mail.from_name') ?: setting('site.name', 'হীবা'),
                ]);
            }
        } catch (\Throwable $e) {
            // ডাটাবেস এখনো প্রস্তুত নয় — .env-এর মানই থাকবে
        }
    }
}
