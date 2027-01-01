<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * অ্যাডমিন-নিয়ন্ত্রিত সেটিংস — প্রতিটি গ্রুপ আলাদা ট্যাব।
 * সব ভ্যালু platform_settings টেবিলে যায়, তাই কোড না ছুঁয়েই সাইটের আচরণ বদলানো যায়।
 */
class SettingsController extends Controller
{
    /** Site-wide IANA time zones offered in Admin → Language & locale. */
    private const TIMEZONE_OPTIONS = [
        'Asia/Dhaka' => 'ঢাকা, বাংলাদেশ — UTC+06:00 (GMT+6)',
        'Asia/Kolkata' => 'কলকাতা, ভারত — UTC+05:30',
        'Asia/Kathmandu' => 'কাঠমান্ডু, নেপাল — UTC+05:45',
        'Asia/Karachi' => 'করাচি, পাকিস্তান — UTC+05:00',
        'Asia/Dubai' => 'দুবাই, সংযুক্ত আরব আমিরাত — UTC+04:00',
        'Asia/Singapore' => 'সিঙ্গাপুর — UTC+08:00',
        'Europe/London' => 'লন্ডন — UTC+00:00 / UTC+01:00 (DST)',
        'Europe/Berlin' => 'বার্লিন — UTC+01:00 / UTC+02:00 (DST)',
        'America/New_York' => 'নিউ ইয়র্ক — UTC−05:00 / UTC−04:00 (DST)',
        'America/Los_Angeles' => 'লস অ্যাঞ্জেলেস — UTC−08:00 / UTC−07:00 (DST)',
        'UTC' => 'UTC — UTC+00:00',
    ];

    /** গ্রুপ অনুযায়ী কোন কোন key সম্পাদনাযোগ্য */
    public const GROUPS = [
        'general' => [
            'label' => 'সাইট পরিচিতি',
            'icon' => 'apartment',
            'fields' => [
                'site.name' => ['label' => 'সাইটের নাম (ব্রাউজার ট্যাব ও সাইটে)', 'type' => 'text'],
                'site.favicon' => ['label' => 'ব্রাউজার ট্যাবের আইকন (বর্গাকার PNG/JPG/WebP, সর্বোচ্চ ১MB)', 'type' => 'image'],
                'site.tagline' => ['label' => 'ট্যাগলাইন (বাংলা)', 'type' => 'text'],
                'site.tagline_en' => ['label' => 'ট্যাগলাইন (English)', 'type' => 'text'],
                'site.logo_icon' => ['label' => 'লোগো আইকন (Material Symbols)', 'type' => 'text'],
                'site.support_phone' => ['label' => 'সহায়তা ফোন', 'type' => 'text'],
                'site.support_email' => ['label' => 'সহায়তা ইমেইল', 'type' => 'text'],
            ],
        ],
        'features' => [
            'label' => 'ফিচার চালু/বন্ধ',
            'icon' => 'toggle_on',
            'fields' => [
                'features.donations' => ['label' => 'তহবিল ও অনুদান', 'type' => 'bool'],
                'features.wishlist' => ['label' => 'উইশলিস্ট', 'type' => 'bool'],
                'features.campaigns' => ['label' => 'ক্যাম্পেইন', 'type' => 'bool'],
                'features.stories' => ['label' => 'গল্প', 'type' => 'bool'],
                'features.volunteer_apply' => ['label' => 'ভলান্টিয়ার আবেদন', 'type' => 'bool'],
                'features.registration' => ['label' => 'নতুন রেজিস্ট্রেশন', 'type' => 'bool'],
                'features.chat' => ['label' => 'সমন্বয় চ্যাট', 'type' => 'bool'],
                'features.public_ledger' => ['label' => 'সর্বজনীন লেজার', 'type' => 'bool'],
                'features.api' => ['label' => 'API টোকেন (সদস্যদের জন্য)', 'type' => 'bool'],
                'features.handovers' => ['label' => 'নতুন উপহার অনুরোধ / হস্তান্তর চালু', 'type' => 'bool'],
                'handovers.gift_schedule_enabled' => ['label' => 'গিফট রিজার্ভের আগে আলাদা সময়/স্থান নির্ধারণ চালু', 'type' => 'bool'],
                'handovers.allow_date_pending' => ['label' => 'হস্তান্তরের তারিখ পরে ঠিক করার অনুমতি', 'type' => 'bool'],
            ],
        ],
        'payment' => [
            'label' => 'পেমেন্ট',
            'icon' => 'payments',
            'fields' => [
                'payment.live' => ['label' => 'লাইভ পেমেন্ট চালু (সতর্কতা: আসল টাকা কাটবে)', 'type' => 'bool'],
                'payment.demo_notice' => ['label' => 'ডেমো/স্যান্ডবক্স নোটিশ দেখাও', 'type' => 'bool'],
                'payment.manual_bkash_number' => ['label' => 'ম্যানুয়াল বিকাশ নম্বর', 'type' => 'text'],
                'payment.min_amount' => ['label' => 'সর্বনিম্ন অনুদান (৳)', 'type' => 'number', 'min' => 1, 'max' => 500000],
                'payment.max_amount' => ['label' => 'সর্বোচ্চ অনুদান (৳)', 'type' => 'number', 'min' => 1, 'max' => 500000],
            ],
        ],
        'home' => [
            'label' => 'হোম সেকশন',
            'icon' => 'dashboard_customize',
            'fields' => [],
            'custom' => 'sections',
        ],
        'menu' => [
            'label' => 'মেনু ও লিংক',
            'icon' => 'menu',
            'fields' => [],
            'custom' => 'menu',
        ],
        'ads' => [
            'label' => 'বিজ্ঞাপন ও AdSense',
            'icon' => 'campaign',
            'fields' => [
                'ad.enabled' => ['label' => 'সাইটে বিজ্ঞাপন স্লট দেখাও', 'type' => 'bool'],
                'ad.adsense_client' => ['label' => 'AdSense Client ID (ca-pub-...)', 'type' => 'text'],
                'ad.adsense_auto' => ['label' => 'AdSense অটো বিজ্ঞাপন চালু', 'type' => 'bool'],
                'ad.code_header' => ['label' => 'হেডার কোড (head-এ বসবে — AdSense/analytics)', 'type' => 'textarea'],
                'ad.code_sidebar' => ['label' => 'সাইডবার বিজ্ঞাপন কোড (HTML)', 'type' => 'textarea'],
                'ad.code_infeed' => ['label' => 'গ্রিডের মাঝে বিজ্ঞাপন কোড (HTML)', 'type' => 'textarea'],
                'ad.code_article' => ['label' => 'বিস্তারিত পাতার বিজ্ঞাপন কোড (HTML)', 'type' => 'textarea'],
                'ad.code_footer' => ['label' => 'ফুটার বিজ্ঞাপন কোড (HTML)', 'type' => 'textarea'],
                'ad.grid_every' => ['label' => 'কতটি কার্ড পরপর বিজ্ঞাপন বসবে', 'type' => 'number'],
                'ad.label' => ['label' => 'বিজ্ঞাপনের ব্যাজ লেখা', 'type' => 'text'],
                'ad.title' => ['label' => 'টেক্সট স্লট — শিরোনাম', 'type' => 'text'],
                'ad.body' => ['label' => 'টেক্সট স্লট — বর্ণনা', 'type' => 'text'],
                'ad.cta_label' => ['label' => 'টেক্সট স্লট — বাটনের লেখা', 'type' => 'text'],
                'ad.cta_url' => ['label' => 'টেক্সট স্লট — বাটনের লিংক', 'type' => 'text'],
            ],
        ],
        'popup' => [
            'label' => 'পপআপ ও ঘোষণা',
            'icon' => 'campaign',
            'fields' => [
                'popup.enabled' => ['label' => 'ওয়েবসাইটে ঘোষণা পপআপ চালু', 'type' => 'bool'],
                'popup.text' => ['label' => 'পপআপের লেখা', 'type' => 'textarea'],
                'popup.link' => ['label' => 'ক্লিক করলে যে লিংকে যাবে (খালি = লিংক নেই)', 'type' => 'text'],
                'popup.image' => ['label' => 'পপআপের ছবি আপলোড', 'type' => 'file'],
                'popup.image_url' => ['label' => 'অথবা HTTP/HTTPS ছবির URL', 'type' => 'text'],
                'popup.delay' => ['label' => 'কত সেকেন্ড পর দেখাবে (০–১২০)', 'type' => 'number'],
                'popup.duration' => ['label' => 'দেখানোর সময় (সেকেন্ড; ০ = নিজে বন্ধ হবে না)', 'type' => 'number'],
                'popup.button_label' => ['label' => 'কাস্টম বাটনের লেখা (ঐচ্ছিক)', 'type' => 'text'],
                'popup.button_bg' => ['label' => 'বাটনের পেছনের রং', 'type' => 'color'],
                'popup.button_text_color' => ['label' => 'বাটনের লেখার রং', 'type' => 'color'],
                'popup.button_size' => ['label' => 'বাটনের আকার', 'type' => 'select', 'options' => [
                    'sm' => 'ছোট বাটন',
                    'md' => 'মাঝারি বাটন',
                    'lg' => 'বড় বাটন',
                ]],
                'popup.frequency' => ['label' => 'কত ঘন ঘন দেখাবে', 'type' => 'select', 'options' => [
                    'always' => 'প্রতি ভিজিটে',
                    'session' => 'ব্রাউজার সেশনে একবার',
                    'day' => 'দিনে একবার',
                ]],
            ],
        ],
        'seo' => [
            'label' => 'SEO',
            'icon' => 'travel_explore',
            'fields' => [
                'seo.enabled' => ['label' => 'SEO মেটা ট্যাগ চালু', 'type' => 'bool'],
                'seo.title_suffix' => ['label' => 'ব্রাউজার ও পেজ টাইটেলের শেষে যোগ হবে', 'type' => 'text'],
                'seo.social_title' => ['label' => 'হোমপেজের social share title (খালি = পেজ টাইটেল)', 'type' => 'text'],
                'seo.description' => ['label' => 'ডিফল্ট meta description', 'type' => 'textarea'],
                'seo.social_description' => ['label' => 'ডিফল্ট social share description (পেজের নিজস্ব বর্ণনা থাকলে সেটি অগ্রাধিকার পাবে)', 'type' => 'textarea'],
                'seo.keywords' => ['label' => 'কীওয়ার্ড (কমা দিয়ে)', 'type' => 'text'],
                'seo.og_image' => ['label' => 'Social share image (storage path; 1200×630 সুপারিশ)', 'type' => 'text'],
                'seo.twitter_site' => ['label' => 'Twitter/X হ্যান্ডেল (@name)', 'type' => 'text'],
                'seo.google_verification' => ['label' => 'Google Search Console যাচাইকরণ কোড', 'type' => 'text'],
                'seo.sitemap' => ['label' => 'sitemap.xml ও robots.txt চালু', 'type' => 'bool'],
                'seo.schema' => ['label' => 'Schema.org (JSON-LD) চালু', 'type' => 'bool'],
                'seo.robots' => ['label' => 'robots.txt-এর কনটেন্ট', 'type' => 'textarea'],
            ],
        ],
        'pwa' => [
            'label' => 'অ্যাপ / PWA',
            'icon' => 'install_mobile',
            'fields' => [
                'pwa.enabled' => ['label' => 'ফোনে অ্যাপ হিসেবে বসানোর সুবিধা চালু (হোম স্ক্রিনে যোগ করুন)', 'type' => 'bool'],
                'pwa.install_prompt' => ['label' => 'ভিজিটরকে “অ্যাপটি বসান” প্রস্তাব দেখাও (বন্ধ করলে কেউ বিরক্ত হবে না)', 'type' => 'bool'],
                'pwa.push_enabled' => ['label' => 'পুশ নোটিফিকেশন পাঠাও (HTTPS ও VAPID key লাগবে)', 'type' => 'bool'],
                'pwa.theme_color' => ['label' => 'অ্যাপের রঙ (খালি = থিমের প্রাথমিক রঙ)', 'type' => 'text'],
                'pwa.name' => ['label' => 'PWA অ্যাপের নাম', 'type' => 'text'],
                'pwa.tagline' => ['label' => 'PWA অ্যাপের ট্যাগলাইন / বর্ণনা', 'type' => 'text'],
                'pwa.logo' => ['label' => 'PWA অ্যাপের লোগো (PNG / JPG / WebP)', 'type' => 'file'],
                'pwa.short_name' => ['label' => 'অ্যাপের ছোট নাম (হোম স্ক্রিনে)', 'type' => 'text'],
                // v25 — অ্যাপ-ব্যানারের চেহারা, আকার, অবস্থান, কনটেন্ট (সবই অ্যাডমিন-নিয়ন্ত্রিত)
                'pwa.prompt_pages' => ['label' => 'কোন পাতায় দেখাবে', 'type' => 'select', 'options' => [
                    'all' => 'সব পাতায়',
                    'home' => 'শুধু হোমপেজে',
                    'except_home' => 'হোমপেজ ছাড়া সব পাতায়',
                ]],
                'pwa.prompt_style' => ['label' => 'পপ-আপের ধরন', 'type' => 'select', 'options' => [
                    'card' => 'কার্ড (গোল কোণা)',
                    'banner' => 'ব্যানার (চওড়া, কোণা সোজা)',
                    'minimal' => 'মিনিমাল (হালকা ছায়া)',
                ]],
                'pwa.prompt_position' => ['label' => 'কোথায় দেখাবে', 'type' => 'select', 'options' => [
                    'bottom' => 'নিচে মাঝখানে',
                    'bottom-left' => 'নিচে বাঁয়ে',
                    'bottom-right' => 'নিচে ডানে',
                    'top' => 'উপরে মাঝখানে',
                    'top-left' => 'উপরে বাঁয়ে',
                    'top-right' => 'উপরে ডানে',
                ]],
                'pwa.prompt_size' => ['label' => 'প্রস্থ (পিক্সেল, ২৮০–৭২০)', 'type' => 'number'],
                'pwa.prompt_radius' => ['label' => 'কোণ কতটা গোল (পিক্সেল)', 'type' => 'number'],
                'pwa.prompt_bg' => ['label' => 'পেছনের রঙ (#hex; খালি = থিমের রঙ)', 'type' => 'color'],
                'pwa.prompt_text_color' => ['label' => 'লেখার রঙ (#hex)', 'type' => 'color'],
                'pwa.prompt_icon' => ['label' => 'আইকন (উপাদান আইকনের নাম; খালি = install_mobile)', 'type' => 'text'],
                'pwa.prompt_image' => ['label' => 'ব্যানারের ছবি (আপলোড করলে আইকনের বদলে দেখাবে)', 'type' => 'file'],
                'pwa.prompt_title_bn' => ['label' => 'শিরোনাম — বাংলা', 'type' => 'text'],
                'pwa.prompt_title_en' => ['label' => 'শিরোনাম — English', 'type' => 'text'],
                'pwa.prompt_body_bn' => ['label' => 'বর্ণনা — বাংলা', 'type' => 'textarea'],
                'pwa.prompt_body_en' => ['label' => 'বর্ণনা — English', 'type' => 'textarea'],
                'pwa.prompt_accept' => ['label' => '“বসান” বাটনের লেখা (খালি = এখনই বসান)', 'type' => 'text'],
                'pwa.prompt_delay' => ['label' => 'কত সেকেন্ড পর দেখাবে', 'type' => 'number'],
                'pwa.prompt_snooze_days' => ['label' => 'বন্ধ করলে কত দিন আর দেখাবে না', 'type' => 'number'],
            ],
        ],
        'storage' => [
            'label' => 'ক্লাউড স্টোরেজ (S3 / R2 / Drive)',
            'icon' => 'cloud_upload',
            'fields' => [
                'storage.disk' => ['label' => 'ছবি কোথায় রাখবে (public / s3 / r2)', 'type' => 'text'],
                's3.key' => ['label' => 'S3 / R2 — Access Key', 'type' => 'text'],
                's3.secret' => ['label' => 'S3 / R2 — Secret (গোপন)', 'type' => 'password'],
                's3.region' => ['label' => 'Region (যেমন ap-south-1; Cloudflare R2-এ auto)', 'type' => 'text'],
                's3.bucket' => ['label' => 'Bucket নাম', 'type' => 'text'],
                's3.endpoint' => ['label' => 'Endpoint (R2 হলে https://<account>.r2.cloudflarestorage.com)', 'type' => 'text'],
                's3.url' => ['label' => 'Public URL / CDN (খালি = endpoint ব্যবহার হবে)', 'type' => 'text'],
                's3.use_path_style' => ['label' => 'Path-style URL (R2 / MinIO-তে দরকার)', 'type' => 'bool'],
                'gdrive.enabled' => ['label' => 'Google Drive-এ ব্যাকআপ রাখো (নিচে JSON key ও Folder ID দিন)', 'type' => 'bool'],
                'gdrive.service_json' => ['label' => 'Service Account JSON (পুরো ফাইলের লেখা)', 'type' => 'textarea'],
                'gdrive.folder_id' => ['label' => 'Drive Folder ID', 'type' => 'text'],
                'gdrive.backup_hour' => ['label' => 'প্রতিদিন কয়টায় ব্যাকআপ (০–২৩)', 'type' => 'number'],
            ],
        ],
        'notify' => [
            'label' => 'নোটিফিকেশন',
            'icon' => 'notifications_active',
            'fields' => [
                'notify.email' => ['label' => 'ইমেইলে জানাও (নোটিফিকেশন মেইল)', 'type' => 'bool'],
                'notify.sms' => ['label' => 'SMS-এ জানাও (OTP ও SMS সেটিংসে API key দিলে কাজ করবে)', 'type' => 'bool'],
                'notify.types' => ['label' => 'কোন খবরগুলো যাবে (কমা দিয়ে: listing,request,handover,message,account,general; খালি = সব)', 'type' => 'text'],
                'notify.sms_types' => ['label' => 'কোনগুলো SMS-এ যাবে (কমা দিয়ে; খালি = সব — খরচ বাঁচাতে শুধু request,handover দিতে পারেন)', 'type' => 'text'],
                'notify.sms_max_per_day' => ['label' => 'একজনকে দিনে সর্বোচ্চ কতটি SMS (০ = সীমা নেই)', 'type' => 'number'],
            ],
        ],
        'mail' => [
            'label' => 'ইমেইল / SMTP',
            'icon' => 'mail',
            'fields' => [
                'mail.host' => ['label' => 'SMTP Host (যেমন smtp.gmail.com)', 'type' => 'text'],
                'mail.port' => ['label' => 'Port (587 / 465)', 'type' => 'number'],
                'mail.encryption' => ['label' => 'নিরাপত্তা (tls / ssl / খালি)', 'type' => 'text'],
                'mail.username' => ['label' => 'Username', 'type' => 'text'],
                'mail.password' => ['label' => 'Password (গোপন — খালি রাখলে পুরোনোই থাকবে)', 'type' => 'password'],
                'mail.from_address' => ['label' => 'প্রেরকের ইমেইল (খালি = লগইনের username)', 'type' => 'text'],
                'mail.from_name' => ['label' => 'প্রেরকের নাম (খালি = সাইটের নাম)', 'type' => 'text'],
            ],
        ],
        'mail_branding' => [
            'label' => 'নোটিফিকেশন মেইল',
            'icon' => 'mark_email_read',
            'custom' => 'mail_branding',
            'fields' => [],
        ],
        'media' => [
            'label' => 'ছবি ও স্টোরেজ',
            'icon' => 'image',
            'fields' => [
                'media.max_side' => ['label' => 'ছবির বড় পাশ সর্বোচ্চ (px) — ১৬০০ ভালো', 'type' => 'number'],
                'media.quality' => ['label' => 'JPEG/WebP কোয়ালিটি (৭০–৯৫, ৮২ সেরা ভারসাম্য)', 'type' => 'number'],
                'media.thumb_side' => ['label' => 'থাম্বনেইলের বড় পাশ (px)', 'type' => 'number'],
                'media.prune_enabled' => ['label' => 'প্রতিদিন রাতে এতিম ছবি ও পুরোনো ব্যাকআপ নিজে নিজে পরিষ্কার করো (সার্ভারে cron চালু থাকতে হবে)', 'type' => 'bool'],
            ],
        ],
        'font' => [
            'label' => 'ফন্ট',
            'icon' => 'font_download',
            'fields' => [
                'font.family' => ['label' => 'সাইটের ফন্ট (ডিফল্ট Noto Sans Bengali)', 'type' => 'text'],
                'font.heading_family' => ['label' => 'শিরোনামের আলাদা ফন্ট (খালি = একই)', 'type' => 'text'],
                'font.size_scale' => ['label' => 'ফন্টের আকার গুণক (যেমন 1.05)', 'type' => 'text'],
                'font.load_google' => ['label' => 'Google Fonts থেকে ফন্ট লোড করো', 'type' => 'bool'],
            ],
        ],
        'onboarding' => [
            'label' => 'নতুন সদস্যের Onboarding',
            'icon' => 'assignment_ind',
            'fields' => [],
            'custom' => 'onboarding',
        ],
        'auth' => [
            'label' => 'লগইন পদ্ধতি',
            'icon' => 'login',
            'fields' => [
                'auth.password' => ['label' => 'ইমেইল + পাসওয়ার্ড লগইন', 'type' => 'bool'],
                'auth.otp' => ['label' => 'মোবাইল নম্বর + OTP লগইন', 'type' => 'bool'],
                'auth.otp_only' => ['label' => 'শুধু মোবাইল + OTP (পাসওয়ার্ড বন্ধ)', 'type' => 'bool'],
                'auth.google' => ['label' => 'Google দিয়ে লগইন', 'type' => 'bool'],
                'auth.google_client_id' => ['label' => 'Google Client ID', 'type' => 'text'],
                'auth.google_client_secret' => ['label' => 'Google Client Secret (গোপন)', 'type' => 'password'],
                'auth.google_only' => ['label' => 'শুধু Google লগইন (বাকি সব লুকাও)', 'type' => 'bool'],
                'auth.login_tabs_visibility' => ['label' => 'লগইন/নিবন্ধন ট্যাব দেখানো', 'type' => 'select', 'options' => [
                    'auto' => 'স্বয়ংক্রিয় (পাসওয়ার্ড লগইন চালু থাকলে দেখাও)',
                    'show' => 'সবসময় দেখাও',
                    'hide' => 'সবসময় লুকাও',
                ]],
                'auth.google_require_otp' => ['label' => 'Google লগইনের পর মোবাইল OTP বাধ্যতামূলক', 'type' => 'bool'],
                'auth.otp_auto_account' => ['label' => 'OTP যাচাই হলেই নতুন অ্যাকাউন্ট তৈরি হবে (আগে রেজিস্ট্রেশন লাগবে না)', 'type' => 'bool'],
                'auth.allow_register' => ['label' => 'নতুন রেজিস্ট্রেশন চালু', 'type' => 'bool'],
                // v25.6 — লগইনের পরে সদস্য প্রথমে কোন পাতায় যাবে
                'auth.after_login' => ['label' => 'লগইনের পরে প্রথমে কোন পাতা', 'type' => 'select', 'options' => [
                    'dashboard' => 'ড্যাশবোর্ড (আমার পাতা)',
                    'home' => 'হোমপেজ',
                    'explore' => 'সব উপহার (explore)',
                    'map' => 'ম্যাপ',
                    'wishes' => 'প্রার্থনার তালিকা',
                    'give' => 'উপহার দিন (নতুন উপহার)',
                    'saved' => 'সেভ করা উপহার',
                    'donate' => 'দান করুন (তহবিল)',
                ]],
                'auth.after_login_custom' => ['label' => 'অথবা নিজের লিংক (যেমন /campaigns) — উপরের বাছাই বাদ দিয়ে এটি ব্যবহার হবে', 'type' => 'text'],
            ],
        ],
        'otp' => [
            'label' => 'OTP ও SMS',
            'icon' => 'sms',
            'fields' => [
                'otp.channel' => ['label' => 'OTP পাঠানোর মাধ্যম (sms / email / both)', 'type' => 'text'],
                'otp.length' => ['label' => 'OTP সংখ্যার দৈর্ঘ্য', 'type' => 'number'],
                'otp.expiry_minutes' => ['label' => 'কত মিনিটে মেয়াদ শেষ', 'type' => 'number'],
                'otp.max_attempts' => ['label' => 'সর্বোচ্চ ভুল চেষ্টা', 'type' => 'number'],
                'otp.demo_mode' => ['label' => 'ডেমো মোড (SMS না গিয়ে স্ক্রিনে OTP দেখাবে)', 'type' => 'bool'],
                'otp.require_on_register' => ['label' => 'নিবন্ধনের সময় OTP যাচাই বাধ্যতামূলক', 'type' => 'bool'],
                'sms.provider' => ['label' => 'SMS প্রোভাইডার (bulksmsbd / sslwireless / alfamessaging)', 'type' => 'text'],
                'sms.sender_id' => ['label' => 'Sender ID', 'type' => 'text'],
                'sms.api_key' => ['label' => 'SMS API Key (গোপন — গোপন রাখুন)', 'type' => 'password'],
                'sms.api_url' => ['label' => 'প্রোভাইডার API URL', 'type' => 'text'],
            ],
        ],
        'device_review' => [
            'label' => 'ডিভাইস ডুপ্লিকেট review',
            'icon' => 'devices',
            'fields' => [
                'device_review.enabled' => ['label' => 'একই browser/PWA থেকে একাধিক account হলে admin review-তে পাঠাও', 'type' => 'bool'],
                'device_review.scope' => ['label' => 'কখন device signal পরীক্ষা হবে', 'type' => 'select', 'options' => [
                    'new_accounts' => 'শুধু নতুন account তৈরি হলে',
                    'all_logins' => 'প্রতিটি login-এ',
                ]],
            ],
        ],
        'api' => [
            'label' => 'পেমেন্ট API',
            'icon' => 'key',
            'fields' => [
                'payment.bkash_enabled' => ['label' => 'bKash গেটওয়ে চালু', 'type' => 'bool'],
                'payment.bkash_mode' => ['label' => 'bKash মোড (sandbox / live)', 'type' => 'text'],
                'payment.bkash_base_url' => ['label' => 'bKash API Base URL', 'type' => 'text'],
                'payment.bkash_username' => ['label' => 'bKash Username', 'type' => 'text'],
                'payment.bkash_password' => ['label' => 'bKash Password (গোপন)', 'type' => 'password'],
                'payment.bkash_app_key' => ['label' => 'bKash App Key (গোপন)', 'type' => 'password'],
                'payment.bkash_app_secret' => ['label' => 'bKash App Secret (গোপন)', 'type' => 'password'],
                'payment.bkash_callback_url' => ['label' => 'Callback URL', 'type' => 'text'],
                'payment.sslcz_enabled' => ['label' => 'SSLCommerz চালু', 'type' => 'bool'],
                'payment.sslcz_mode' => ['label' => 'SSLCommerz মোড (sandbox / live)', 'type' => 'text'],
                'payment.sslcz_store_id' => ['label' => 'SSLCommerz Store ID', 'type' => 'text'],
                'payment.sslcz_store_password' => ['label' => 'SSLCommerz Store Password (গোপন)', 'type' => 'password'],
                'payment.sslcz_callback_url' => ['label' => 'IPN / Callback URL (খালি রাখলে স্বয়ংক্রিয়)', 'type' => 'text'],

                /* v23 — UddoktaPay (bKash / Nagad / Rocket / Upay / ব্যাংক একসাথে) */
                'payment.uddoktapay_enabled' => ['label' => 'UddoktaPay চালু (API key দিলে তবেই কাজ করবে)', 'type' => 'bool'],
                'payment.uddoktapay_mode' => ['label' => 'UddoktaPay মোড (sandbox / live)', 'type' => 'text'],
                'payment.uddoktapay_base_url' => ['label' => 'UddoktaPay Base URL (যেমন https://pay.your-domain.com)', 'type' => 'text'],
                'payment.uddoktapay_api_key' => ['label' => 'UddoktaPay API Key (গোপন)', 'type' => 'password'],

                /* v23 — অনুদান ফেরত */
                'payment.refund_enabled' => ['label' => 'সদস্য নিজে অনুদান ফেরত চাইতে পারবেন', 'type' => 'bool'],
                'payment.refund_requires_approval' => ['label' => 'প্রতিটি রিফান্ডে অ্যাডমিনের অনুমোদন লাগবে (নিরাপদ)', 'type' => 'bool'],
                'payment.refund_window_days' => ['label' => 'কত দিন পর্যন্ত ফেরত চাওয়া যাবে (০ = সীমা নেই)', 'type' => 'number'],
                'payment.refund_gateway' => ['label' => 'অটো রিফান্ড কোন গেটওয়েতে (auto = অনুদানের মাধ্যমই)', 'type' => 'text'],
            ],
        ],
        'listings' => [
            'label' => 'উপহারের নিয়ম',
            'icon' => 'inventory_2',
            'fields' => [
                'listings.auto_approve' => ['label' => 'নতুন উপহার/প্রোডাক্ট স্বয়ংক্রিয়ভাবে অনুমোদিত হবে (বন্ধ = মডারেশন লাগবে)', 'type' => 'bool'],
                'listings.max_active_per_user' => ['label' => 'জনপ্রতি সর্বোচ্চ সক্রিয় উপহার', 'type' => 'number'],
                'listings.review_note_required' => ['label' => 'প্রত্যাখ্যানে নোট বাধ্যতামূলক', 'type' => 'bool'],
                'requests.require_published_gift' => ['label' => 'উপহার চাইতে আগে নিজের অনুমোদিত উপহার প্রকাশ করা বাধ্যতামূলক', 'type' => 'bool'],
                'requests.min_approved_gifts' => ['label' => 'অনুরোধের আগে ন্যূনতম কতটি উপহার প্রকাশিত হতে হবে', 'type' => 'number', 'min' => 1, 'max' => 20],
                'requests.max_active_per_user' => ['label' => 'একসাথে সক্রিয় উপহার-অনুরোধের সর্বোচ্চ সংখ্যা (০ = সীমাহীন)', 'type' => 'number', 'min' => 0, 'max' => 100],
            ],
        ],
        'gift_quantity_units' => [
            'label' => 'উপহারের পরিমাণের একক',
            'icon' => 'straighten',
            'custom' => 'gift_quantity_units',
            'fields' => [],
        ],
        'gift_form' => [
            'label' => 'উপহার ফর্ম ফিল্ড',
            'icon' => 'edit_note',
            'custom' => 'gift_fields',
            'fields' => [],
        ],
        'wishes' => [
            'label' => 'উইশলিস্ট মডারেশন',
            'icon' => 'volunteer_activism',
            'fields' => [
                'wishes.auto_approve' => ['label' => 'নতুন উইশলিস্ট স্বয়ংক্রিয়ভাবে প্রকাশ হবে (বন্ধ = মডারেশন লাগবে)', 'type' => 'bool'],
                'wishes.review_note_required' => ['label' => 'প্রত্যাখ্যানে কারণ লেখা বাধ্যতামূলক', 'type' => 'bool'],
            ],
        ],
        'home_media' => [
            'label' => 'হোম পটভূমি ও কভার',
            'icon' => 'wallpaper',
            'fields' => [
                'home.bg_color' => ['label' => 'হোম পটভূমির রঙ (হেক্স, খালি = থিমের রঙ)', 'type' => 'text'],
                'home.bg_image' => ['label' => 'হোম পটভূমির ছবি', 'type' => 'image'],
                'home.bg_overlay' => ['label' => 'পটভূমির উপরে ওভারলে রঙ', 'type' => 'text'],
                'home.bg_overlay_alpha' => ['label' => 'ওভারলের অস্বচ্ছতা (0–0.95)', 'type' => 'text'],
                'home.hero_image' => ['label' => 'হিরো/কভার ছবি', 'type' => 'image'],
                'home.cover_image' => ['label' => 'প্রোফাইল/পেজ কভার ছবি', 'type' => 'image'],
                'home.hero_overlay_alpha' => ['label' => 'হিরো ওভারলের অস্বচ্ছতা', 'type' => 'text'],
            ],
        ],
        'theme' => [
            'label' => 'ব্র্যান্ডিং ও থিম',
            'icon' => 'palette',
            'fields' => \App\Support\Theme::FIELDS,
        ],
        'language' => [
            'label' => 'ভাষা ও লোকেল',
            'icon' => 'translate',
            'fields' => [
                'lang.default' => ['label' => 'ডিফল্ট ভাষা (bn / en)', 'type' => 'text'],
                'lang.available' => ['label' => 'চালু ভাষাগুলো (কমা দিয়ে, যেমন bn,en)', 'type' => 'text'],
                'lang.switcher_public' => ['label' => 'পাবলিক সাইটে ভাষা বদলানোর বাটন', 'type' => 'bool'],
                'lang.switcher_admin' => ['label' => 'অ্যাডমিন প্যানেলে ভাষা বদলানোর বাটন', 'type' => 'bool'],
                'lang.auto_from_browser' => ['label' => 'ব্রাউজারের ভাষা দেখে নিজে থেকে বেছে নাও', 'type' => 'bool'],
                'lang.force' => ['label' => 'সবাইকে ডিফল্ট ভাষায় আটকে রাখো (বদলাতে পারবে না)', 'type' => 'bool'],
                'lang.en_fallback' => ['label' => 'অনুবাদ না থাকলে বাংলা দেখাও', 'type' => 'bool'],
                'lang.date_format_bn' => ['label' => 'তারিখের ফরম্যাট (বাংলা)', 'type' => 'text'],
                'lang.date_format_en' => ['label' => 'তারিখের ফরম্যাট (English)', 'type' => 'text'],
                'lang.timezone' => ['label' => 'সাইটের টাইমজোন (ডিফল্ট ঢাকা, UTC+06:00 / GMT+6)', 'type' => 'select', 'options' => self::TIMEZONE_OPTIONS],
            ],
        ],
        'geo' => [
            'label' => 'অবস্থান ও অটো-ডিটেকশন',
            'icon' => 'my_location',
            'fields' => [
                'geo.autodetect' => ['label' => 'আইপি থেকে আনুমানিক এলাকা নিজে থেকে ধরো (GPS নয়)', 'type' => 'bool'],
                'geo.distance_enabled' => ['label' => 'প্রতিটি উপহারের দূরত্ব (কিমি) দেখাও', 'type' => 'bool'],
                'geo.distance_radius_options' => ['label' => 'দূরত্ব ফিল্টারের অপশন (কিমি, কমা দিয়ে)', 'type' => 'text'],
                'geo.provider' => ['label' => 'IP সেবা (ipapi / ipwhois)', 'type' => 'text'],
                'geo.default_upazila' => ['label' => 'ডিফল্ট উপজেলা আইডি (খালি = ঢাকা)', 'type' => 'text'],
            ],
        ],
    ];

    public function index(Request $request, string $group = 'general')
    {
        abort_unless(array_key_exists($group, self::GROUPS), 404);

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'gift_fields') {
            return view('admin.settings-gift-fields', ['title' => __t('উপহারের ফর্ম — হীবা'), 'activeNav' => 'admin.settings.group', 'group' => $group, 'groups' => self::GROUPS, 'formRules' => \App\Support\GiftListingForm::rules(), 'formFields' => \App\Support\GiftListingForm::fieldSettings(), 'conditionOptions' => \App\Support\GiftListingForm::conditionOptions(), 'handoverOptions' => \App\Support\GiftListingForm::handoverOptions(), 'customFields' => \App\Support\GiftListingForm::customFields()]);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'gift_quantity_units') {
            return view('admin.settings-gift-quantity-units', [
                'title' => __t('উপহারের পরিমাণের একক — হীবা'),
                'activeNav' => 'admin.settings.group',
                'group' => $group,
                'groups' => self::GROUPS,
                'units' => \App\Support\GiftQuantityUnits::all(),
            ]);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'onboarding') {
            return view('admin.settings-onboarding', [
                'title' => __t('নতুন সদস্যের Onboarding — হীবা'),
                'activeNav' => 'admin.settings.group',
                'group' => $group,
                'groups' => self::GROUPS,
                'baseFields' => \App\Support\OnboardingForm::baseFields(),
                'customFields' => \App\Support\OnboardingForm::customFields(),
            ]);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'sections') {
            // v25.2 — প্রতিটি থিম (লেআউট) আলাদা সেটিংস পায়। ?layout= দিয়ে কোন থিম
            // সম্পাদনা করা হবে তা বেছে নেওয়া যায়; না দিলে চালু থিমই।
            $layout = (string) $request->query('layout', \App\Support\HomeLayouts::current());
            if (! array_key_exists($layout, \App\Support\HomeLayouts::LAYOUTS)) {
                $layout = \App\Support\HomeLayouts::current();
            }

            return view('admin.settings-sections', [
                'title' => __t('হোম সেকশন — হীবা'),
                'activeNav' => 'admin.settings.group',
                'group' => $group,
                'groups' => self::GROUPS,
                'layout' => $layout,
                'sections' => self::sectionsForLayout($layout),
                'cardFlags' => \App\Support\HomeLayouts::cardFlags($layout),
            ]);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'mail_branding') {
            // v21 — নোটিফিকেশন মেইলের ব্র্যান্ডিং (লোগো, রং, ফুটার, প্রিভিউ)
            return view('admin.settings-mail-branding', [
                'title' => __t('নোটিফিকেশন মেইল — হীবা'),
                'activeNav' => 'admin.settings.group',
                'group' => $group,
                'groups' => self::GROUPS,
                'values' => [
                    'brand_header' => setting('mail.header_note', __t('প্রতিবেশী সহযোগিতা — বিনামূল্যে উপহার দিন ও নিন')),
                    'brand_color' => setting('mail.brand_color'),
                    'brand_footer' => setting('mail.footer_note'),
                    'brand_show_logo' => setting_bool('mail.show_logo', true),
                    'brand_preview' => (bool) request('preview'),
                ],
            ]);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'menu') {
            return view('admin.settings-menu', [
                'title' => __t('মেনু ও লিংক — হীবা'),
                'activeNav' => 'admin.settings.group',
                'group' => $group,
                'groups' => self::GROUPS,
                'navLinks' => Settings::get('nav.links') ?? Settings::DEFAULTS['nav.links'],
                'menuItems' => Settings::get('usermenu.items') ?? Settings::DEFAULTS['usermenu.items'],
                'showLanguage' => setting_bool('usermenu.show_language', true),
                'roles' => \Spatie\Permission\Models\Role::orderBy('name')->pluck('name'),
                'routes' => collect(\Illuminate\Support\Facades\Route::getRoutes()->getRoutes())
                    ->map(fn ($r) => $r->getName())->filter()->sort()->values(),
                'pageRoutes' => \App\Models\CmsPage::published()->orderBy('sort_order')->get(),
            ]);
        }

        return view('admin.settings-index', [
            'title' => __t('সেটিংস — হীবা'),
            'activeNav' => 'admin.settings',
            'group' => $group,
            'groups' => self::GROUPS,
            'values' => collect(self::GROUPS[$group]['fields'])->mapWithKeys(
                fn ($f, $key) => [$key => $key === 'otp.demo_mode' && app()->environment('production')
                    ? false
                    : Settings::get($key)]
            )->all(),
            'paymentLive' => \App\Support\PaymentConfig::live(),
            'apiGatewayReady' => [
                'bkash' => \App\Support\PaymentConfig::bkashEnabled(),
                'sslcommerz' => \App\Support\PaymentConfig::sslcommerzEnabled(),
                'uddoktapay' => \App\Support\PaymentConfig::uddoktapayEnabled(),
            ],
        ]);
    }

    /**
     * v25.2 — একটি লেআউটের সেকশন-তালিকা (ক্রম ও দৃশ্যমানতাসহ)।
     * আগে সব লেআউটের সেকশন একসাথে দেখানো হত, তাই কোনটা কোন থিমের বোঝা যেত না।
     */
    public static function sectionsForLayout(string $layout): array
    {
        $defaults = \App\Support\HomeLayouts::SECTIONS[$layout] ?? [];
        $saved = \App\Support\Settings::get('home.sections.' . $layout);
        $saved = is_array($saved) ? array_values(array_filter($saved, 'is_array')) : [];

        $rows = [];
        foreach ($defaults as $i => $key) {
            $row = collect($saved)->firstWhere('key', $key);
            $rows[$key] = [
                'key' => $key,
                'label' => __t(\App\Support\HomeLayouts::SECTION_LABELS[$key] ?? $key),
                'visible' => $row['visible'] ?? true,
                'order' => $row['order'] ?? $i,
            ];
        }

        // v25.2 — পুরোনো (মিশ্র) সেটিংসে অন্য লেআউটের সেকশনও থাকতে পারে।
        // তালিকায় শুধু এই লেআউটের নিজের সেকশনই দেখাই — নইলে অ্যাডমিন বিভ্রান্ত হন।

        $rows = array_values($rows);
        usort($rows, fn ($a, $b) => ($a['order'] ?? 99) <=> ($b['order'] ?? 99));

        return $rows;
    }

    /**
     * v25 — পুরোনো “হোম সেকশন” ফর্মটি একসাথে সব লেআউটের সেকশন পাঠায়।
     * তাই চালু লেআউটের অংশ home.sections.<layout>-এ রাখি, আর অন্য লেআউটের
     * আগের সেটিংস (থাকলে) অপরিবর্তিত রাখি — এক লেআউটের সেভ অন্যটা নষ্ট করবে না।
     */

    /** v25.1-এর পুরোনো হেল্পার (saveHomeSections / acceptedSectionKeys) v25.2-তে বাদ —
     *  এখন প্রতি থিমের সেকশন আলাদা করে লেখা হয়, তাই “সব লেআউটের মিলন” দরকার নেই। */

    private function updatePopup(Request $request)
    {
        $safeLink = static function (string $attribute, mixed $value, $fail): void {
            $value = trim((string) $value);
            if ($value === '') {
                return;
            }
            $local = str_starts_with($value, '/') && ! str_starts_with($value, '//') && ! str_contains($value, '\\');
            $external = preg_match('#^https?://#i', $value) === 1 && filter_var($value, FILTER_VALIDATE_URL) !== false;
            if (! $local && ! $external) {
                $fail(__t('শুধু সাইটের অভ্যন্তরীণ পথ অথবা সঠিক HTTP/HTTPS লিংক ব্যবহার করুন।'));
            }
        };
        $safeImageUrl = static function (string $attribute, mixed $value, $fail): void {
            $value = trim((string) $value);
            if ($value !== '' && (preg_match('#^https?://#i', $value) !== 1 || filter_var($value, FILTER_VALIDATE_URL) === false)) {
                $fail(__t('ছবির URL অবশ্যই সঠিক HTTP/HTTPS ঠিকানা হতে হবে।'));
            }
        };

        $request->validate([
            'popup_enabled' => ['nullable', 'boolean'],
            'popup_text' => ['nullable', 'string', 'max:300'],
            'popup_link' => ['nullable', 'string', 'max:300', $safeLink],
            'popup_image_url' => ['nullable', 'string', 'max:300', $safeImageUrl],
            'popup_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'popup_image_clear' => ['nullable', 'boolean'],
            'popup_delay' => ['required', 'integer', 'min:0', 'max:120'],
            'popup_duration' => ['nullable', 'integer', 'min:0', 'max:600'],
            'popup_button_label' => ['nullable', 'string', 'max:60'],
            'popup_button_bg' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'popup_button_text_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'popup_button_size' => ['nullable', 'in:sm,md,lg'],
            'popup_frequency' => ['required', 'in:always,session,day'],
        ]);

        $oldImage = (string) Settings::get('popup.image', '');
        $image = $oldImage;
        if ($request->hasFile('popup_image')) {
            [$image, $thumb] = app(\App\Services\Media\ImageOptimizer::class)
                ->store($request->file('popup_image'), 'settings');
            if ($thumb) {
                \App\Support\Media::delete($thumb);
            }
        } elseif ($request->boolean('popup_image_clear')) {
            $image = '';
        }

        Settings::put('popup.enabled', $request->boolean('popup_enabled') ? '1' : '0', 'popup');
        Settings::put('popup.text', trim((string) $request->input('popup_text', '')), 'popup');
        Settings::put('popup.link', trim((string) $request->input('popup_link', '')), 'popup');
        Settings::put('popup.image', $image, 'popup');
        Settings::put('popup.image_url', trim((string) $request->input('popup_image_url', '')), 'popup');
        Settings::put('popup.delay', (int) $request->input('popup_delay', 3), 'popup');
        Settings::put('popup.duration', (int) $request->input('popup_duration', 0), 'popup');
        Settings::put('popup.button_label', trim((string) $request->input('popup_button_label', '')), 'popup');
        Settings::put('popup.button_bg', strtolower((string) ($request->input('popup_button_bg') ?: '#005846')), 'popup');
        Settings::put('popup.button_text_color', strtolower((string) ($request->input('popup_button_text_color') ?: '#ffffff')), 'popup');
        Settings::put('popup.button_size', (string) $request->input('popup_button_size', 'md'), 'popup');
        Settings::put('popup.frequency', (string) $request->input('popup_frequency', 'day'), 'popup');

        if ($oldImage !== '' && $oldImage !== $image) {
            \App\Support\Media::delete($oldImage);
        }

        AuditLog::record('settings.updated', $request->user()->id, null, null, [
            'group' => 'popup',
            'enabled' => $request->boolean('popup_enabled'),
            'frequency' => (string) $request->input('popup_frequency', 'day'),
        ]);

        return redirect()->to(url('/admin/settings/popup'))
            ->with('status', __t('পপআপ সেটিংস সংরক্ষিত হয়েছে।'));
    }

    public function update(Request $request, string $group)
    {
        abort_unless(array_key_exists($group, self::GROUPS), 404);

        if ($group === 'popup') {
            return $this->updatePopup($request);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'gift_fields') {
            return $this->saveGiftFields($request);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'gift_quantity_units') {
            $data = $request->validate(['quantity_units' => ['required', 'string', 'max:2000']]);
            $units = array_values(array_unique(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['quantity_units']) ?: []))));
            if (count($units) < 1 || count($units) > 24 || collect($units)->contains(fn ($unit) => mb_strlen($unit) > 40)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity_units' => __t('১ থেকে ২৪টি একক লিখুন। প্রতিটি একক সর্বোচ্চ ৪০ অক্ষরের হবে।'),
                ]);
            }
            \App\Support\Settings::put('listings.quantity_units', $units, 'listings');
            AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'gift_quantity_units', 'count' => count($units)]);
            return back()->with('status', __t('উপহারের পরিমাণের একক সংরক্ষণ হয়েছে।'));
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'onboarding') {
            return $this->saveOnboarding($request);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'mail_branding') {
            $incoming = $request->validate([
                'header_note' => ['nullable', 'string', 'max:160'],
                'brand_color' => ['nullable', 'string', 'max:7'],
                'footer_note' => ['nullable', 'string', 'max:300'],
                'show_logo' => ['nullable'],
            ]);
            Settings::put('mail.header_note', $incoming['header_note'] ?? '', 'mail');
            Settings::put('mail.brand_color', $incoming['brand_color'] ?: '', 'mail');
            Settings::put('mail.footer_note', $incoming['footer_note'] ?? '', 'mail');
            Settings::put('mail.show_logo', $request->boolean('show_logo') ? '1' : '0', 'mail');
            AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'mail_branding']);

            return back()->with('status', __t('নোটিফিকেশন মেইলের ব্র্যান্ডিং সংরক্ষণ হয়েছে।'));
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'sections') {
            // v25.2 — ফর্মটি এখন একটিমাত্র থিমের সেটিংস পাঠায় (`layout` হিডেন ফিল্ড)
            $layout = (string) $request->input('layout', \App\Support\HomeLayouts::current());
            if (! array_key_exists($layout, \App\Support\HomeLayouts::LAYOUTS)) {
                $layout = \App\Support\HomeLayouts::current();
            }

            // ---- ১) সেকশনের ক্রম ও দৃশ্যমানতা (শুধু এই থিমের) ----
            $rows = [];
            foreach ((array) $request->input('sections', []) as $key => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $rows[] = [
                    'key' => (string) $key,
                    'label' => \App\Support\HomeLayouts::SECTION_LABELS[$key] ?? (string) $key,
                    'visible' => ! empty($row['visible']),
                    'order' => max(0, min(99, (int) ($row['order'] ?? 99))),
                ];
            }
            usort($rows, fn ($a, $b) => $a['order'] <=> $b['order']);
            \App\Support\Settings::put('home.sections.' . $layout, $rows, 'home');

            // ---- ২) ক্যাটাগরি + এই থিমের চেহারা ----
            $in = (array) $request->input('settings', []);

            // v25.3 — হিরোর ছবি: ফাইল আপলোড > এক্সটার্নাল লিংক > মুছে ফেলা
            $heroKey = 'settings_home_hero_image_file';
            if ($request->hasFile($heroKey)) {
                $request->validate([
                    $heroKey => ['file', 'mimes:jpg,jpeg,png,webp,avif,gif', 'max:8192'],
                ], [
                    $heroKey . '.mimes' => __t('ছবি হতে হবে: JPG, PNG, WebP, AVIF বা GIF।'),
                    $heroKey . '.max' => __t('ছবির আকার ৮MB-এর কম হতে হবে।'),
                ]);
                try {
                    $path = app(\App\Services\Media\ImageOptimizer::class)->store($request->file($heroKey), 'home')[0];
                    $in['home.hero_image'] = (string) $path;
                } catch (\Throwable $e) {
                    return back()->withErrors([$heroKey => __t('ছবি সংরক্ষণ করা যায়নি — আবার চেষ্টা করুন।')]);
                }
            } elseif ($request->boolean('settings_home_hero_image_clear')) {
                $in['home.hero_image'] = '';
            }

            // হিরোর ছবির মান পরিষ্কার: পূর্ণ http(s) লিংক অথবা storage-এর ভেতরের path
            // (javascript:/data: ইত্যাদি কখনো সেভ হবে না — নিরাপত্তা)
            $extLink = trim((string) ($in['home.hero_image'] ?? ''));
            if ($extLink !== '' && preg_match('#^[a-z][a-z0-9+.-]*:#i', $extLink) && ! preg_match('#^https?://#i', $extLink)) {
                // javascript:, data:, vbscript: — সরাসরি বাদ
                $extLink = '';
                $in['home.hero_image'] = '';
            } elseif ($extLink !== '' && ! preg_match('#^https?://#i', $extLink)) {
                // লিংক নয় → path হিসেবে রাখি (শুধু অনুমোদিত অক্ষর)
                $extLink = preg_replace('#[^A-Za-z0-9._/-]#', '', ltrim($extLink, '/')) ?? '';
                $in['home.hero_image'] = $extLink;
            } elseif ($extLink !== '') {
                $in['home.hero_image'] = filter_var($extLink, FILTER_VALIDATE_URL) ? $extLink : '';
            }

            $own = [
                'home.categories_count' => max(4, min(30, (int) ($in['home.categories_count'] ?? 12))),
                'home.listings_count' => max(1, min(30, (int) ($in['home.listings_count'] ?? \App\Support\HomeLayouts::settingFor($layout, 'home.listings_count', 12)))),
                'home.hubs_count' => max(1, min(12, (int) ($in['home.hubs_count'] ?? \App\Support\HomeLayouts::settingFor($layout, 'home.hubs_count', in_array($layout, ['impact', 'civic'], true) ? 3 : 2)))),
                'home.stories_count' => max(1, min(12, (int) ($in['home.stories_count'] ?? \App\Support\HomeLayouts::settingFor($layout, 'home.stories_count', 3)))),
                'home.categories_style' => in_array(($st = (string) ($in['home.categories_style'] ?? 'grid')), ['grid', 'chips', 'list'], true) ? $st : 'grid',
                'home.categories_default' => (string) ($in['home.categories_default'] ?? ''),
                'home.theme_preset' => (string) ($in['home.theme_preset'] ?? ''),
                'home.bg_color' => (string) ($in['home.bg_color'] ?? ''),
                'home.hero_title' => (string) ($in['home.hero_title'] ?? ''),
                'home.recommended_note' => (string) ($in['home.recommended_note'] ?? ''),
                'home.hero_image' => (string) ($in['home.hero_image'] ?? ''),
                'home.hero_overlay_alpha' => max(0, min(0.95, (float) ($in['home.hero_overlay_alpha'] ?? 0.55))),
            ];
            // v25.4 — কার্ডে কী দেখাবে (প্রতিটি থিমের জন্য আলাদা)
            // যে অংশগুলো ফর্মে এসেছে সেগুলোই লিখি — পুরোনো/ক্যাশ করা ফর্মে
            // পুরো ব্লক না থাকলে আগের মান অক্ষত থাকে (হঠাৎ সব লুকিয়ে যাবে না)
            foreach (array_keys(\App\Support\HomeLayouts::CARD_PARTS) as $part) {
                $field = 'home.' . $part;
                if (array_key_exists($field, $in)) {
                    $own[$field] = ! empty($in[$field]) ? 1 : 0;
                }
            }
            // v25.1-এর পুরোনো ফ্ল্যাগ — আর ব্যবহার হয় না, তবে পুরোনো সেটিং নষ্ট না করি
            if (array_key_exists('home.categories_expanded', $in)) {
                \App\Support\Settings::put('home.categories_expanded', ! empty($in['home.categories_expanded']), 'home');
            }
            foreach ($own as $key => $value) {
                \App\Support\Settings::put(\App\Support\HomeLayouts::keyFor($layout, $key), $value, 'home');
            }
            if (array_key_exists('home.wishes_count', $in)) {
                \App\Support\Settings::put('home.wishes_count', max(1, min(12, (int) $in['home.wishes_count'])), 'home');
            }
            if (array_key_exists('home.wishes_location', $in)) {
                $location = (string) $in['home.wishes_location'];
                \App\Support\Settings::put('home.wishes_location', in_array($location, ['off', 'home', 'listings', 'both'], true) ? $location : 'home', 'home');
            }

            AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'home', 'layout' => $layout]);

            return redirect()->to(url('/admin/settings/home?layout=' . $layout))
                ->with('status', __t('সেটিংস সংরক্ষণ হয়েছে — সাইটে এখনই কার্যকর।'));
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'menu') {
            $nav = collect($request->input('navlinks', []))
                ->filter(fn ($l) => filled($l['label'] ?? null) && filled($l['route'] ?? null))
                ->map(fn ($l) => ['label' => $l['label'], 'route' => $l['route'], 'visible' => ! empty($l['visible'])])
                ->values()->all();

            $items = collect($request->input('usermenu', []))
                ->filter(fn ($i) => filled($i['label'] ?? null) && filled($i['route'] ?? null))
                ->map(fn ($i) => [
                    'label' => $i['label'],
                    'route' => $i['route'],
                    'icon' => ($i['icon'] ?? '') ?: 'chevron_right',
                    'role' => $i['role'] ?? '',
                    'visible' => ! empty($i['visible']),
                ])->values()->all();

            Settings::put('nav.links', $nav, 'menu');
            Settings::put('usermenu.items', $items, 'menu');
            Settings::put('usermenu.show_language', $request->boolean('show_language'), 'menu');
            \Illuminate\Support\Facades\Cache::forget('cms.menu');
            AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'menu']);

            return redirect()->to(url('/admin/settings/menu'))->with('status', __t('মেনু ও লিংক সংরক্ষিত হয়েছে।'));
        }

        if ($group === 'general' && $request->hasFile('site_favicon')) {
            $request->validate(['site_favicon' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:1024']]);
        }

        if ($group === 'language') {
            $request->validate([
                'lang_timezone' => ['required', 'string', Rule::in(array_keys(self::TIMEZONE_OPTIONS))],
            ]);
        }

        if ($group === 'payment') {
            $request->validate([
                'payment_min_amount' => ['required', 'integer', 'min:1', 'max:500000', 'lte:payment_max_amount'],
                'payment_max_amount' => ['required', 'integer', 'min:1', 'max:500000', 'gte:payment_min_amount'],
            ], [
                'payment_min_amount.lte' => __t('সর্বনিম্ন অনুদান সর্বোচ্চ অনুদানের চেয়ে বেশি হতে পারবে না।'),
                'payment_max_amount.gte' => __t('সর্বোচ্চ অনুদান সর্বনিম্ন অনুদানের চেয়ে কম হতে পারবে না।'),
                'payment_min_amount.max' => __t('অনুদানের সীমা সর্বোচ্চ ৳৫,০০,০০০ পর্যন্ত নির্ধারণ করা যাবে।'),
                'payment_max_amount.max' => __t('অনুদানের সীমা সর্বোচ্চ ৳৫,০০,০০০ পর্যন্ত নির্ধারণ করা যাবে।'),
            ]);
        }

        $fields = self::GROUPS[$group]['fields'];
        $saved = [];

        foreach ($fields as $key => $meta) {
            $input = $request->input(str_replace('.', '_', $key));

            $value = match ($meta['type']) {
                'bool' => $request->boolean(str_replace('.', '_', $key)),
                'image', 'file' => $request->hasFile(str_replace('.', '_', $key))
                    ? app(\App\Services\Media\ImageOptimizer::class)->store($request->file(str_replace('.', '_', $key)), 'settings')[0]
                    : (string) $request->input(str_replace('.', '_', $key) . '_existing', Settings::get($key)),
                'number' => (int) ($input ?? 0),
                'password' => filled($input) ? (string) $input : Settings::get($key),
                default => (string) ($input ?? ''),
            };

            // Production-এর OTP demo mode সবসময় বন্ধ; submitted settings দিয়ে চালু করা যাবে না.
            if ($key === 'otp.demo_mode' && app()->environment('production')) {
                $value = false;
            }

            // v25 — অ্যাপ-ব্যানারের সাংখ্যিক সীমা (ভাঙা লেআউট ঠেকাতে)
            if (in_array($key, ['pwa.prompt_size', 'pwa.prompt_radius', 'pwa.prompt_delay', 'pwa.prompt_snooze_days'], true)) {
                $value = (int) $value;
            }
            if ($key === 'pwa.prompt_size') {
                $value = max(280, min(720, $value ?: 416));
            }
            if ($key === 'pwa.prompt_radius') {
                $value = max(0, min(40, $value));
            }
            if ($key === 'pwa.prompt_delay') {
                $value = max(0, min(60, $value));
            }
            if ($key === 'pwa.prompt_snooze_days') {
                $value = max(1, min(365, $value ?: 14));
            }
            if ($key === 'requests.min_approved_gifts') {
                $value = max(1, min(20, (int) $value));
            }
            if ($key === 'requests.max_active_per_user') {
                $value = max(0, min(100, (int) $value));
            }
            if ($key === 'device_review.scope' && ! in_array($value, ['new_accounts', 'all_logins'], true)) {
                $value = 'new_accounts';
            }

            Settings::put($key, $value, $group);
            $saved[$key] = $value;
        }

        $auditValues = $saved;
        foreach ($fields as $key => $meta) {
            if (($meta['type'] ?? null) === 'password' && array_key_exists($key, $auditValues)) {
                $auditValues[$key] = '[REDACTED]';
            }
        }
        AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => $group, 'values' => $auditValues]);

        return redirect()->to(url('/admin/settings/' . $group))
            ->with('status', self::GROUPS[$group]['label'].__t(' সেটিংস সংরক্ষিত হয়েছে।'));
    }
    private function saveGiftFields(Request $request)
    {
        $fieldKeys = array_keys(\App\Support\GiftListingForm::fieldDefaults());
        $conditionKeys = array_keys(\App\Models\Listing::CONDITIONS);
        $handoverKeys = array_keys(\App\Models\Listing::HANDOVER_OPTIONS);
        $savedFormRules = \App\Support\GiftListingForm::rules();
        if (! $request->has('title_max')) $request->merge(['title_max' => $savedFormRules['title_max']]);
        if (! $request->has('description_max')) $request->merge(['description_max' => $savedFormRules['description_max']]);
        if (! $request->has('form_fields')) $request->merge(['form_fields' => \App\Support\GiftListingForm::fieldSettings()]);
        if (! $request->has('condition_options')) $request->merge(['condition_options' => \App\Support\GiftListingForm::conditionOptions()]);
        if (! $request->has('condition_default')) $request->merge(['condition_default' => \App\Support\GiftListingForm::defaultCondition()]);
        if (! $request->has('handover_options')) $request->merge(['handover_options' => \App\Support\GiftListingForm::handoverOptions()]);
        $data = $request->validate([
            'title_required' => ['nullable', 'boolean'], 'title_min' => ['required', 'integer', 'min:1', 'max:120'], 'title_max' => ['required', 'integer', 'min:1', 'max:120'],
            'description_required' => ['nullable', 'boolean'], 'description_min' => ['required', 'integer', 'min:1', 'max:3000'], 'description_max' => ['required', 'integer', 'min:1', 'max:3000'],
            'form_fields' => ['nullable', 'array'],
            'form_fields.*' => ['required', 'array'],
            'form_fields.*.label' => ['required', 'string', 'min:1', 'max:100'],
            'form_fields.*.placeholder' => ['nullable', 'string', 'max:180'],
            'form_fields.*.hint' => ['nullable', 'string', 'max:300'],
            'form_fields.location.parts' => ['required', 'array'],
            'form_fields.location.parts.*' => ['required', 'string', 'min:1', 'max:80'],
            'form_fields.location.detect_label' => ['required', 'string', 'min:1', 'max:80'],
            'form_fields.location.detect_busy_label' => ['required', 'string', 'min:1', 'max:80'],
            'form_fields.photos.camera_label' => ['required', 'string', 'min:1', 'max:80'],
            'form_fields.*.enabled' => ['nullable', 'boolean'],
            'form_fields.*.required' => ['nullable', 'boolean'],
            'form_fields.*.order' => ['required', 'integer', 'min:0', 'max:999'],
            'form_fields.photos.max_count' => ['required', 'integer', 'min:1', 'max:4'],
            'form_fields.photos.max_size_kb' => ['required', 'integer', 'min:100', 'max:10240'],
            'condition_options' => ['nullable', 'array'],
            'condition_options.*.label' => ['required', 'string', 'min:1', 'max:80'],
            'condition_options.*.enabled' => ['nullable', 'boolean'],
            'condition_options.*.order' => ['required', 'integer', 'min:0', 'max:999'],
            'condition_default' => ['nullable', Rule::in($conditionKeys)],
            'handover_options' => ['nullable', 'array'],
            'handover_options.*.label' => ['required', 'string', 'min:1', 'max:80'],
            'handover_options.*.hint' => ['nullable', 'string', 'max:200'],
            'handover_options.*.enabled' => ['nullable', 'boolean'],
            'handover_options.*.default' => ['nullable', 'boolean'],
            'handover_options.*.order' => ['required', 'integer', 'min:0', 'max:999'],
            'custom_fields' => ['nullable', 'array', 'max:30'], 'custom_fields.*' => ['required', 'array'],
            'custom_fields.*.key' => ['nullable', 'string', 'regex:/^gf_[a-z0-9]{8,24}$/'],
            'custom_fields.*.label' => ['required', 'string', 'min:1', 'max:100'],
            'custom_fields.*.type' => ['required', Rule::in(\App\Support\GiftListingForm::TYPES)],
            'custom_fields.*.placeholder' => ['nullable', 'string', 'max:180'],
            'custom_fields.*.hint' => ['nullable', 'string', 'max:300'],
            'custom_fields.*.enabled' => ['nullable', 'boolean'], 'custom_fields.*.required' => ['nullable', 'boolean'],
            'custom_fields.*.options' => ['nullable', 'string', 'max:2000'], 'custom_fields.*.order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], ['custom_fields.max' => __t('সর্বোচ্চ ৩০টি কাস্টম ফিল্ড যোগ করা যাবে।')]);

        $data['form_fields'] = $data['form_fields'] ?? \App\Support\GiftListingForm::fieldSettings();
        $data['condition_options'] = $data['condition_options'] ?? \App\Support\GiftListingForm::conditionOptions();
        $data['handover_options'] = $data['handover_options'] ?? \App\Support\GiftListingForm::handoverOptions();
        $data['condition_default'] = $data['condition_default'] ?? \App\Support\GiftListingForm::defaultCondition();
        if ((int) $data['title_min'] > (int) $data['title_max']) throw \Illuminate\Validation\ValidationException::withMessages(['title_min' => __t('শিরোনামের ন্যূনতম অক্ষর সর্বোচ্চ সীমার চেয়ে বেশি হতে পারে না।')]);
        if ((int) $data['description_min'] > (int) $data['description_max']) throw \Illuminate\Validation\ValidationException::withMessages(['description_min' => __t('বিবরণের ন্যূনতম অক্ষর সর্বোচ্চ সীমার চেয়ে বেশি হতে পারে না।')]);

        foreach ($fieldKeys as $key) {
            if (! isset($data['form_fields'][$key])) {
                throw \Illuminate\Validation\ValidationException::withMessages(['form_fields' => __t('ফর্মের সব মূল ফিল্ডের সেটিং পাঠানো আবশ্যক।')]);
            }
        }
        foreach ($conditionKeys as $key) {
            if (! isset($data['condition_options'][$key])) {
                throw \Illuminate\Validation\ValidationException::withMessages(['condition_options' => __t('অবস্থার সব অপশনের সেটিং পাঠানো আবশ্যক।')]);
            }
        }
        foreach ($handoverKeys as $key) {
            if (! isset($data['handover_options'][$key])) {
                throw \Illuminate\Validation\ValidationException::withMessages(['handover_options' => __t('হস্তান্তরের সব অপশনের সেটিং পাঠানো আবশ্যক।')]);
            }
        }

        $formFields = [];
        foreach ($fieldKeys as $key) {
            $row = $data['form_fields'][$key];
            $formFields[$key] = [
                'label' => trim($row['label']),
                'placeholder' => trim($row['placeholder'] ?? ''),
                'hint' => trim($row['hint'] ?? ''),
                'enabled' => in_array($key, ['title', 'category', 'condition', 'handover_modes', 'submit'], true)
                    ? true : \App\Support\OnboardingForm::boolValue($row['enabled'] ?? false),
                'required' => in_array($key, ['photos', 'location', 'preferred_hub_id', 'address_note'], true)
                    && \App\Support\OnboardingForm::boolValue($row['enabled'] ?? false)
                    && \App\Support\OnboardingForm::boolValue($row['required'] ?? false),
                'order' => (int) $row['order'],
            ];
            if ($key === 'location') {
                $formFields[$key]['parts'] = $row['parts'];
                $formFields[$key]['detect_label'] = trim($row['detect_label']);
                $formFields[$key]['detect_busy_label'] = trim($row['detect_busy_label']);
            }
            if ($key === 'photos') {
                $formFields[$key]['camera_label'] = trim($row['camera_label']);
                $formFields[$key]['max_count'] = (int) $row['max_count'];
                $formFields[$key]['max_size_kb'] = (int) $row['max_size_kb'];
            }
        }

        $conditionOptions = [];
        $enabledConditions = 0;
        foreach ($conditionKeys as $key) {
            $row = $data['condition_options'][$key];
            $enabled = \App\Support\OnboardingForm::boolValue($row['enabled'] ?? false);
            $enabledConditions += $enabled ? 1 : 0;
            $conditionOptions[$key] = ['label' => trim($row['label']), 'enabled' => $enabled, 'default' => $key === $data['condition_default'], 'order' => (int) $row['order']];
        }
        if ($enabledConditions < 1 || empty($conditionOptions[$data['condition_default']]['enabled'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['condition_options' => __t('অন্তত একটি অবস্থার অপশন চালু রাখুন এবং চালু অপশনকেই ডিফল্ট করুন।')]);
        }

        $handoverOptions = [];
        $enabledHandover = 0;
        $defaultHandover = 0;
        foreach ($handoverKeys as $key) {
            $row = $data['handover_options'][$key];
            $enabled = \App\Support\OnboardingForm::boolValue($row['enabled'] ?? false);
            $default = $enabled && \App\Support\OnboardingForm::boolValue($row['default'] ?? false);
            $enabledHandover += $enabled ? 1 : 0;
            $defaultHandover += $default ? 1 : 0;
            $handoverOptions[$key] = [
                'label' => trim($row['label']), 'hint' => trim($row['hint'] ?? ''),
                'enabled' => $enabled, 'default' => $default, 'order' => (int) $row['order'],
            ];
        }
        if (! $handoverOptions['safe_hub']['enabled'] && ! $handoverOptions['public_landmark']['enabled'] && ! $handoverOptions['courier']['enabled']) {
            throw \Illuminate\Validation\ValidationException::withMessages(['handover_options' => __t('হস্তান্তর পেজে অন্তত একটি পদ্ধতি—সেফ হাব, পাবলিক স্থান বা কুরিয়ার—চালু রাখুন।')]);
        }
        if ($enabledHandover < 1 || $defaultHandover < 1) {
            throw \Illuminate\Validation\ValidationException::withMessages(['handover_options' => __t('অন্তত একটি হস্তান্তর পদ্ধতি চালু ও ডিফল্ট হিসেবে বেছে নিন।')]);
        }

        $fields = [];
        $seen = [];
        foreach (array_values($data['custom_fields'] ?? []) as $i => $row) {
            $key = $row['key'] ?? '';
            if ($key === '') $key = \App\Support\GiftListingForm::newKey();
            if (in_array($key, $seen, true)) throw \Illuminate\Validation\ValidationException::withMessages(['custom_fields' => __t('প্রতিটি কাস্টম ফিল্ডের পরিচয় আলাদা হতে হবে।')]);
            $seen[] = $key;
            $type = $row['type'];
            $options = $type === 'select' ? \App\Support\OnboardingForm::cleanOptions($row['options'] ?? '') : [];
            if ($type === 'select' && count($options) < 2) throw \Illuminate\Validation\ValidationException::withMessages(['custom_fields.'.$i.'.options' => __t('Dropdown-এর জন্য অন্তত দুটি আলাদা অপশন দিন।')]);
            $enabled = \App\Support\OnboardingForm::boolValue($row['enabled'] ?? false);
            $fields[] = [
                'key' => $key, 'label' => trim($row['label']), 'type' => $type,
                'placeholder' => trim($row['placeholder'] ?? ''), 'hint' => trim($row['hint'] ?? ''),
                'enabled' => $enabled,
                'required' => $enabled && \App\Support\OnboardingForm::boolValue($row['required'] ?? false),
                'options' => $options, 'order' => (int) ($row['order'] ?? $i),
            ];
        }

        Settings::put('listings.form_rules', [
            'title_required' => $request->boolean('title_required'), 'title_min' => (int) $data['title_min'], 'title_max' => (int) $data['title_max'],
            'description_required' => $request->boolean('description_required'), 'description_min' => (int) $data['description_min'], 'description_max' => (int) $data['description_max'],
        ], 'listings');
        Settings::put('listings.form_fields', $formFields, 'listings');
        Settings::put('listings.require_photo', $formFields['photos']['required'] ? '1' : '0', 'listings');
        Settings::put('listings.condition_options', $conditionOptions, 'listings');
        Settings::put('listings.handover_options', $handoverOptions, 'listings');
        // Legacy readers remain synchronized; the single admin source of truth is Gift form > Handover methods.
        Settings::put('handovers.allow_safe_hub', $handoverOptions['safe_hub']['enabled'] ? '1' : '0', 'handovers');
        Settings::put('handovers.allow_custom_public_place', $handoverOptions['public_landmark']['enabled'] ? '1' : '0', 'handovers');
        Settings::put('listings.custom_fields', $fields, 'listings');
        // Keep older settings consumers in sync (dashboard filters and APIs use the intent.* keys).
        foreach ($handoverOptions as $key => $row) {
            Settings::put('intent.'.$key, $row['enabled'] ? '1' : '0', 'listings');
        }
        Settings::put('intent.order', implode(',', array_keys($handoverOptions)), 'listings');
        Settings::put('intent.defaults', implode(',', array_keys(array_filter($handoverOptions, fn ($row) => $row['enabled'] && $row['default']))), 'listings');

        AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'listings', 'section' => 'gift_form']);

        return redirect()->to(url('/admin/settings/gift_form'))->with('status', __t('উপহারের ফর্মের নিয়ম সংরক্ষিত হয়েছে।'));
    }

    /** Save the admin-managed onboarding schema after strict server-side validation. */
    private function saveOnboarding(Request $request)
    {
        $data = $request->validate([
            'base_fields' => ['nullable', 'array'],
            'base_fields.*' => ['nullable', 'array'],
            'base_fields.*.enabled' => ['nullable', 'boolean'],
            'base_fields.*.required' => ['nullable', 'boolean'],
            'custom_fields' => ['nullable', 'array', 'max:30'],
            'custom_fields.*' => ['required', 'array'],
            'custom_fields.*.key' => ['nullable', 'string', 'regex:/^cf_[a-z0-9]{8,24}$/'],
            'custom_fields.*.label' => ['required', 'string', 'min:1', 'max:100'],
            'custom_fields.*.type' => ['required', Rule::in(\App\Support\OnboardingForm::CUSTOM_TYPES)],
            'custom_fields.*.enabled' => ['nullable', 'boolean'],
            'custom_fields.*.required' => ['nullable', 'boolean'],
            'custom_fields.*.options' => ['nullable', 'string', 'max:2000'],
            'custom_fields.*.order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'custom_fields.max' => __t('সর্বোচ্চ ৩০টি কাস্টম ফিল্ড যোগ করা যাবে।'),
            'custom_fields.*.label.required' => __t('প্রতিটি কাস্টম ফিল্ডের নাম দিন।'),
            'custom_fields.*.type.in' => __t('ফিল্ডের ধরনটি গ্রহণযোগ্য নয়।'),
        ]);

        $defaults = \App\Support\OnboardingForm::baseFieldDefaults();
        $baseInput = is_array($data['base_fields'] ?? null) ? $data['base_fields'] : [];
        $base = [];
        foreach ($defaults as $key => $default) {
            $row = is_array($baseInput[$key] ?? null) ? $baseInput[$key] : [];
            $enabled = \App\Support\OnboardingForm::boolValue($row['enabled'] ?? false);
            $base[$key] = [
                'enabled' => $enabled,
                'required' => $enabled && \App\Support\OnboardingForm::boolValue($row['required'] ?? false),
            ];
        }

        $custom = [];
        $seenKeys = [];
        foreach (array_values($data['custom_fields'] ?? []) as $index => $row) {
            $key = (string) ($row['key'] ?? '');
            if ($key === '') {
                do {
                    $key = 'cf_'.Str::lower(Str::random(12));
                } while (in_array($key, $seenKeys, true));
            }
            if (in_array($key, $seenKeys, true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'custom_fields' => __t('প্রতিটি কাস্টম ফিল্ডের পরিচয় আলাদা হতে হবে।'),
                ]);
            }
            $seenKeys[] = $key;

            $type = $row['type'];
            $options = $type === 'select'
                ? \App\Support\OnboardingForm::cleanOptions($row['options'] ?? '')
                : [];
            if ($type === 'select' && count($options) < 2) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'custom_fields.'.$index.'.options' => __t('Dropdown-এর জন্য অন্তত দুটি আলাদা অপশন দিন।'),
                ]);
            }

            $enabled = \App\Support\OnboardingForm::boolValue($row['enabled'] ?? false);
            $custom[] = [
                'key' => $key,
                'label' => trim($row['label']),
                'type' => $type,
                'enabled' => $enabled,
                'required' => $enabled && \App\Support\OnboardingForm::boolValue($row['required'] ?? false),
                'options' => $options,
                'order' => isset($row['order']) ? (int) $row['order'] : $index,
            ];
        }

        Settings::put('onboarding.base_fields', $base, 'onboarding');
        Settings::put('onboarding.custom_fields', $custom, 'onboarding');
        AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'onboarding']);

        return redirect()->to(url('/admin/settings/onboarding'))
            ->with('status', __t('নতুন সদস্যের onboarding ফর্ম সংরক্ষিত হয়েছে।'));
    }

}
