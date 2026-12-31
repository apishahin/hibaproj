<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/* v20 — প্রতিদিনের রক্ষণাবেক্ষণ (সার্ভারে cron: * * * * * php artisan schedule:run) */
Illuminate\Support\Facades\Schedule::command('hiba:prune-media', ['--backups' => 5])
    ->dailyAt('03:20')
    ->when(fn () => (bool) setting_bool('media.prune_enabled', false))
    ->withoutOverlapping()
    ->description('এতিম ছবি ও পুরোনো ব্যাকআপ পরিষ্কার');

Illuminate\Support\Facades\Schedule::command('queue:prune-failed --hours=168')->weekly();

// Anonymous visit aggregates only; retain slightly over the maximum analytics window.
Illuminate\Support\Facades\Schedule::call(fn () => Illuminate\Support\Facades\DB::table('site_visits')->where('visited_on', '<', now()->subDays(400)->toDateString())->delete())
    ->dailyAt('03:30')
    ->description('পুরোনো বেনামী ভিজিট অ্যানালিটিক্স মুছুন');

/* v25 — Google Drive ব্যাকআপ (সেটিংসে চালু থাকলে প্রতিদিন একবার) */
Illuminate\Support\Facades\Schedule::command('hiba:drive-backup')
    ->dailyAt('03:10')
    ->when(fn () => (bool) setting_bool('gdrive.enabled', false))
    ->withoutOverlapping()
    ->description('Google Drive-এ দৈনিক ব্যাকআপ');