<?php

namespace App\Support;

use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Cache;

/**
 * অ্যাডমিন-নিয়ন্ত্রিত সেটিংস — কোডে হার্ডকোড কিছু নয়।
 * প্রতিটি ভ্যালু platform_settings টেবিলে থাকে, তাই অ্যাডমিন UI থেকেই বদলানো যায়।
 */
class Settings
{
    /** রিকোয়েস্টের ভেতরে সাময়িক ওভাররাইড (পরীক্ষায় কাজে লাগে) */
    private static array $override = [];

    public static function fake(array $values): void
    {
        self::$override = array_merge(self::$override, $values);
        Cache::flush();
    }

    /** fake() করা মান একেবারে মুছে ফেলে (টেস্টের ভেতরে ধাপে ধাপে পরীক্ষার জন্য) */
    public static function resetFake(): void
    {
        self::$override = [];
        Cache::flush();
    }

    /** fake() করা মান আছে কি না — দরকার হলে পরীক্ষায় জিজ্ঞেস করা যায় */
    public static function faked(): array
    {
        return self::$override;
    }

    /** ডিফল্ট মান — ডাটাবেসে কিছু না থাকলে এগুলোই ব্যবহৃত হয় */
    public const DEFAULTS = [
        // ---- থিম / ব্র্যান্ডিং ----
        'theme.primary' => '#005846',
        'theme.on_primary' => '#ffffff',
        'theme.primary_hover' => '#0f836a',
        'theme.secondary' => '#904d00',
        'theme.surface' => '#f9f9ff',
        'theme.radius' => '12',
        'theme.button_radius' => '12',
        'theme.font_scale' => '1',
        'theme.shadow' => 'soft',
        'theme.density' => 'cozy',
        'theme.dark_mode' => '0',
        'theme.logo_path' => '',

        // ---- হোম লেআউট (৩টি ভিন্ন ডিজাইন) ----
        'home.layout' => 'classic',
        'home.hero_style' => 'split',
        'home.show_impact_strip' => '1',
        'home.show_categories' => '1',
        'home.recommended_note' => 'আপনার এলাকার কাছাকাছি',
        'home.listings_count' => 12,
        'home.wishes_count' => 3,
        'home.wishes_location' => 'home',
        // ---- হোম পটভূমি ও কভার (v16) ----
        'home.bg_color' => '',
        'home.bg_image' => '',
        'home.bg_overlay' => '#ffffff',
        'home.bg_overlay_alpha' => '0.75',
        'home.hero_image' => '',
        'home.cover_image' => '',
        'home.hero_overlay_alpha' => '0.55',

        // ---- অবস্থান / অটো-ডিটেকশন ----
        'geo.autodetect' => '1',
        'geo.provider' => 'ipapi',
        'geo.default_upazila' => '',
        'geo.distance_enabled' => '1',
        'geo.distance_radius_options' => '5,10,25,50',
        // ---- ফন্ট (v16) ----
        'font.family' => 'Noto Sans Bengali',
        'font.heading_family' => '',
        'font.size_scale' => '1',
        'font.load_google' => '1',
        // ---- হোম ক্যাটাগরি গ্রিড (v25 — অ্যাডমিন-নিয়ন্ত্রিত) ----
        'home.categories_expanded' => '1',
        'home.categories_count' => '12',
        'home.categories_style' => 'grid',
        // ---- অ্যাপ / PWA (v21, v25-এ বিস্তারিত) ----
        'pwa.enabled' => '1',
        'pwa.install_prompt' => '1',
        'pwa.push_enabled' => '0',
        'pwa.theme_color' => '',
        'pwa.name' => 'FreeShareBD',
        'pwa.tagline' => 'ফ্রি শেয়ার বিডি — প্রতিবেশী সহযোগিতা',
        'pwa.logo' => '',
        'pwa.short_name' => 'FreeShareBD',
        'pwa.prompt_style' => 'card',
        'pwa.prompt_position' => 'bottom',
        'pwa.prompt_size' => '416',
        'pwa.prompt_radius' => '16',
        'pwa.prompt_bg' => '',
        'pwa.prompt_text_color' => '',
        'pwa.prompt_icon' => 'install_mobile',
        'pwa.prompt_image' => '',
        'pwa.prompt_title_bn' => 'ফ্রি শেয়ার বিডি অ্যাপটি ফোনে বসান',
        'pwa.prompt_title_en' => 'Install the FreeShareBD app',
        'pwa.prompt_body_bn' => 'হোম স্ক্রিনে যোগ করলে দ্রুত খোলে — ইন্টারনেট দুর্বল হলেও কাজ করে।',
        'pwa.prompt_body_en' => 'Add it to your home screen for faster opening — it still works on a weak connection.',
        'pwa.prompt_accept' => '',
        'pwa.prompt_snooze_days' => '14',
        'pwa.prompt_pages' => 'all',
        'pwa.prompt_delay' => '3',
        // ---- ক্লাউড স্টোরেজ (v25) ----
        'storage.disk' => 'public',
        's3.key' => '',
        's3.secret' => '',
        's3.region' => '',
        's3.bucket' => '',
        's3.endpoint' => '',
        's3.url' => '',
        's3.use_path_style' => '0',
        'gdrive.enabled' => '0',
        'gdrive.service_json' => '',
        'gdrive.folder_id' => '',
        'gdrive.backup_hour' => '3',
        // ---- ছবি (v18) ----
        'media.max_side' => '1600',
        'media.quality' => '82',
        'media.thumb_side' => '640',
        'media.prune_enabled' => '0',
        // ---- SEO (v16) ----
        'seo.enabled' => '1',
        'seo.title_suffix' => '— ফ্রি শেয়ার বিডি · FreeShareBD',
        'seo.description' => 'ফ্রি শেয়ার বিডি — অব্যবহৃত জিনিস নতুন জীবনে পৌঁছে দেওয়ার নিরাপদ প্ল্যাটফর্ম। বিনামূল্যে উপহার নিন, দিন।',
        'seo.keywords' => 'উপহার, দান, বিনামূল্যে, ফ্রি শেয়ার বিডি, FreeShareBD, free gifts, Bangladesh',
        'seo.social_title' => '',
        'seo.social_description' => '',
        'seo.og_image' => '',
        'seo.twitter_site' => '',
        'seo.sitemap' => '1',
        'seo.robots' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /dashboard",
        'seo.schema' => '1',
        'seo.google_verification' => '',
        // ---- বিজ্ঞাপন কোড (v16) ----
        'ad.adsense_client' => '',
        'ad.adsense_auto' => '0',
        'ad.code_header' => '',
        'ad.code_sidebar' => '',
        'ad.code_infeed' => '',
        'ad.code_footer' => '',
        'ad.code_article' => '',
        'ad.grid_every' => '6',
        // Admin-controlled announcement/promotion popup (off until configured).
        'popup.enabled' => '0',
        'popup.text' => '',
        'popup.link' => '',
        'popup.image' => '',
        'popup.image_url' => '',
        'popup.delay' => '3',
        'popup.duration' => '0',
        'popup.button_label' => '',
        'popup.button_bg' => '#005846',
        'popup.button_text_color' => '#ffffff',
        'popup.button_size' => 'md',
        'popup.frequency' => 'day',
        // ---- লগইন পদ্ধতি (v16) ----
        'auth.password' => '1',
        'auth.otp' => '1',
        'auth.otp_only' => '0',
        'auth.google' => '0',
        'auth.google_client_id' => '',
        'auth.google_client_secret' => '',
        'auth.google_only' => '0',
        'auth.google_require_otp' => '0',
        'auth.login_tabs_visibility' => 'auto',
        'auth.otp_auto_account' => '1',
        'auth.allow_register' => '1',
        // ---- দাতার হস্তান্তর অপশন (v17, অ্যাডমিন চালু/বন্ধ) ----
        'intent.safe_hub' => '1',
        'intent.public_landmark' => '1',
        'intent.courier' => '1',
        'intent.self_drop' => '1',
        'intent.pickup' => '1',
        // অ্যাডমিন-নির্ধারিত ক্রম (কমা দিয়ে; আগে যেটা, সেটা আগে দেখাবে) — v18
        'intent.order' => 'safe_hub,public_landmark,courier,self_drop,pickup',
        'intent.defaults' => 'safe_hub',
        // ---- ব্যাকআপ (v16) ----
        'backup.keep' => '5',

        // ---- ভাষা ----
        'lang.default' => 'en',
        'lang.available' => 'bn,en',
        'lang.switcher_public' => '1',
        'lang.switcher_admin' => '1',
        'lang.auto_from_browser' => '0',
        'lang.force' => '0',
        'lang.en_fallback' => '1',
        'lang.timezone' => 'Asia/Dhaka',
        // v25.6 — লগইনের পরে কোথায় যাবে (অ্যাডমিন বদলাতে পারেন)
        'auth.after_login' => 'dashboard',
        'auth.after_login_custom' => '',
        // সাইট পরিচিতি
        'site.name' => 'ফ্রি শেয়ার বিডি',
        'site.favicon' => '',
        'site.tagline' => 'প্রতিবেশী সহযোগিতা',
        'site.tagline_en' => 'FreeShareBD • All are here Free!',
        'site.logo_icon' => 'volunteer_activism',
        'site.support_phone' => '01700-000000',
        'site.support_email' => 'hello@hiba.test',

        // ফিচার সুইচ (অ্যাডমিন চালু/বন্ধ করবেন)
        'features.donations' => true,
        'features.wishlist' => true,
        'features.campaigns' => true,
        'features.stories' => true,
        'features.volunteer_apply' => true,
        'features.registration' => true,
        'features.chat' => true,
        'features.public_ledger' => true,
        'features.api' => true,
        'features.handovers' => true,
        // Product-request scheduling is optional; default off preserves chat → reserve → receipt confirmation.
        'handovers.gift_schedule_enabled' => false,
        'handovers.allow_safe_hub' => true,
        'handovers.allow_date_pending' => true,
        'handovers.allow_custom_public_place' => true,

        // পেমেন্ট
        'payment.live' => false,
        'payment.demo_notice' => true,
        'payment.manual_bkash_number' => '01700-000000',
        'payment.min_amount' => 50,
        'payment.max_amount' => 500000,

        // লিস্টিং নিয়ম
        // OTP ও SMS
        'otp.channel' => 'sms',
        'otp.length' => 6,
        'otp.expiry_minutes' => 5,
        'otp.max_attempts' => 5,
        'otp.demo_mode' => true,
        'otp.require_on_register' => false,
        'sms.provider' => 'bulksmsbd',
        'sms.sender_id' => '',
        'sms.api_key' => '',
        'sms.api_url' => 'https://bulksmsbd.net/api/smsapi',

        // ---- নোটিফিকেশন চ্যানেল (v19) ----
        'notify.email' => '0',
        'notify.sms' => '0',
        'notify.types' => '',
        'notify.sms_types' => '',
        'notify.sms_max_per_day' => 5,
        // মেইল (SMTP) — অ্যাডমিন প্যানেল থেকে, .env ছোঁয়া লাগে না
        'payment.uddoktapay_enabled' => '0', 'payment.uddoktapay_mode' => 'sandbox',
        'payment.uddoktapay_base_url' => 'https://sandbox.uddoktapay.com', 'payment.uddoktapay_api_key' => '',
        'payment.refund_enabled' => '1', 'payment.refund_requires_approval' => '1',
        'payment.refund_window_days' => '30', 'payment.refund_gateway' => 'auto',
        'mail.header_note' => '', 'mail.brand_color' => '', 'mail.footer_note' => '', 'mail.show_logo' => '1', 'mail.host' => '',
        'mail.port' => 587,
        'mail.username' => '',
        'mail.password' => '',
        'mail.encryption' => 'tls',
        'mail.from_address' => '',
        'mail.from_name' => '',

        // পেমেন্ট API (bKash / SSLCommerz) — অ্যাডমিন প্যানেল থেকে সেট
        'payment.bkash_enabled' => false,
        'payment.bkash_mode' => 'sandbox',
        'payment.bkash_base_url' => 'https://tokenized.sandbox.bka.sh/v2',
        'payment.bkash_username' => '',
        'payment.bkash_password' => '',
        'payment.bkash_app_key' => '',
        'payment.bkash_app_secret' => '',
        'payment.bkash_callback_url' => '',
        'payment.sslcz_enabled' => false,
        'payment.sslcz_mode' => 'sandbox',
        'payment.sslcz_store_id' => '',
        'payment.sslcz_store_password' => '',
        'payment.sslcz_callback_url' => '',

        // বিজ্ঞাপন স্লট (অ্যাডমিন চালু/বন্ধ ও লেখা বদলাতে পারেন)
        'ad.enabled' => true,
        'ad.label' => 'বিজ্ঞাপন',
        'ad.title' => 'এই জায়গাটি আপনার বিজ্ঞাপনের জন্য',
        'ad.body' => 'সহযোগী সংস্থা বা স্থানীয় ব্যবসার জন্য সাশ্রয়ী স্পনসর স্লট।',
        'ad.cta_label' => 'বিস্তারিত জানুন',
        'ad.cta_url' => '/p/sponsor',

        'listings.auto_approve' => false,
        'wishes.auto_approve' => false,
        'wishes.review_note_required' => true,
        'listings.require_photo' => false,
        'listings.max_active_per_user' => 20,
        'listings.review_note_required' => true,
        'requests.require_published_gift' => true,
        'requests.min_approved_gifts' => 1,
        'requests.max_active_per_user' => 0,
        'device_review.enabled' => '0',
        'device_review.scope' => 'new_accounts',

        // হোমপেজ সেকশন (ক্রম + দৃশ্যমানতা)
        'home.sections' => [
            ['key' => 'hero', 'label' => 'হিরো ও সার্চ', 'visible' => true, 'order' => 1],
            ['key' => 'featured', 'label' => 'নির্বাচিত উপহার', 'visible' => true, 'order' => 2],
            ['key' => 'campaign', 'label' => 'ক্যাম্পেইন কার্ড', 'visible' => true, 'order' => 3],
            ['key' => 'categories', 'label' => 'ক্যাটাগরি', 'visible' => true, 'order' => 4],
            ['key' => 'how', 'label' => 'কীভাবে কাজ করে', 'visible' => true, 'order' => 5],
            ['key' => 'impact', 'label' => 'প্রভাবের সংখ্যা', 'visible' => true, 'order' => 6],
            ['key' => 'stories', 'label' => 'গল্প', 'visible' => true, 'order' => 7],
            ['key' => 'ad', 'label' => 'বিজ্ঞাপন স্লট', 'visible' => true, 'order' => 8],
            ['key' => 'cta', 'label' => 'শেষের আহ্বান', 'visible' => true, 'order' => 9],
        ],

        // নেভিগেশন
        'nav.links' => [
            ['label' => 'হোম', 'route' => 'home', 'visible' => true],
            ['label' => 'উপহার খুঁজুন', 'route' => 'listings.explore', 'visible' => true],
            ['label' => 'ম্যাপে দেখুন', 'route' => 'map', 'visible' => true],
            ['label' => 'উইশলিস্ট', 'route' => 'wishes.index', 'visible' => true],
            ['label' => 'সেফ হাব', 'route' => 'hubs.index', 'visible' => true],
            ['label' => 'কিভাবে কাজ করে', 'route' => 'pages.how', 'visible' => true],
        ],

        // সদস্য আইকন মেনু (প্রোফাইল ড্রপডাউন)
        'usermenu.items' => [
            ['label' => 'আমার ড্যাশবোর্ড', 'route' => 'dashboard', 'icon' => 'dashboard', 'visible' => true, 'role' => ''],
            ['label' => 'আমার উপহার', 'route' => 'listings.create', 'icon' => 'inventory_2', 'visible' => true, 'role' => ''],
            ['label' => 'সেটিংস', 'route' => 'settings.profile', 'icon' => 'settings', 'visible' => true, 'role' => ''],
            ['label' => 'API টোকেন', 'route' => 'api.tokens.index', 'icon' => 'key', 'visible' => true, 'role' => ''],
            ['label' => 'প্রশাসনিক প্যানেল', 'route' => 'admin.dashboard', 'icon' => 'admin_panel_settings', 'visible' => true, 'role' => ''],
            ['label' => 'মধ্যস্থতাকারী ডেস্ক', 'route' => 'mediator.desk', 'icon' => 'handshake', 'visible' => true, 'role' => 'mediator'],
        ],

        // প্রোফাইল ড্রপডাউন দেখাবে কি না
        'usermenu.show_language' => true,
    ];

    /**
     * v17 — অ্যাডমিন প্যানেল থেকে সেভ করা মান আগে; DB-তে কিছু না থাকলেই কেবল কোডের ডিফল্ট।
     * (আগে অ্যাডমিনে কিছু বন্ধ করলে সেটি ডিফল্ট-সত্যকে হারাতে পারত না)
     */
    public static function get(string $key, $default = null)
    {
        if (self::$override !== [] && array_key_exists($key, self::$override)) {
            return self::$override[$key];
        }

        $value = Cache::rememberForever("setting:{$key}", function () use ($key) {
            $row = PlatformSetting::find($key);

            return $row ? $row->value : null;
        });

        if ($value === null) {
            return self::DEFAULTS[$key] ?? $default;
        }

        return $value;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::get($key, $default ? '1' : '0');

        return in_array((string) $value, ['1', 'true', 'on', 'yes'], true);
    }

    public static function put(string $key, $value, string $group = 'general'): void
    {
        PlatformSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        Cache::forget("setting:{$key}");
    }

    public static function forget(string $key): void
    {
        Cache::forget("setting:{$key}");
    }

    /** ব্লেডে {{ settings('site.name') }} / @if (setting_bool('features.donations', true)) */
    public static function all(): array
    {
        return self::DEFAULTS;
    }
}
