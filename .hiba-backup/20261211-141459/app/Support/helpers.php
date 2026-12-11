<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    /**
     * একক সেটিং পড়ার শর্টকাট (টেস্ট ও সার্ভিসেও কাজ করে)।
     *
     * @param  mixed  $default
     */
    function setting(string $key, $default = null)
    {
        return Settings::get($key, $default);
    }
}

if (! function_exists('settings')) {
    /** @param mixed $default */
    function settings(string $key, $default = null)
    {
        return Settings::get($key, $default);
    }
}

if (! function_exists('setting_bool')) {
    function setting_bool(string $key): bool
    {
        return Settings::bool($key);
    }
}
