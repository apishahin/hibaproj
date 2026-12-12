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
        //
    }
}
