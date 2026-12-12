<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\Settings;
use Illuminate\Http\Request;

/**
 * অ্যাডমিন-নিয়ন্ত্রিত সেটিংস — প্রতিটি গ্রুপ আলাদা ট্যাব।
 * সব ভ্যালু platform_settings টেবিলে যায়, তাই কোড না ছুঁয়েই সাইটের আচরণ বদলানো যায়।
 */
class SettingsController extends Controller
{
    /** গ্রুপ অনুযায়ী কোন কোন key সম্পাদনাযোগ্য */
    public const GROUPS = [
        'general' => [
            'label' => 'সাইট পরিচিতি',
            'icon' => 'apartment',
            'fields' => [
                'site.name' => ['label' => 'সাইটের নাম', 'type' => 'text'],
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
            ],
        ],
        'payment' => [
            'label' => 'পেমেন্ট',
            'icon' => 'payments',
            'fields' => [
                'payment.live' => ['label' => 'লাইভ পেমেন্ট চালু (সতর্কতা: আসল টাকা কাটবে)', 'type' => 'bool'],
                'payment.demo_notice' => ['label' => 'ডেমো/স্যান্ডবক্স নোটিশ দেখাও', 'type' => 'bool'],
                'payment.manual_bkash_number' => ['label' => 'ম্যানুয়াল বিকাশ নম্বর', 'type' => 'text'],
                'payment.min_amount' => ['label' => 'সর্বনিম্ন অনুদান (৳)', 'type' => 'number'],
                'payment.max_amount' => ['label' => 'সর্বোচ্চ অনুদান (৳)', 'type' => 'number'],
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
            'label' => 'বিজ্ঞাপন স্লট',
            'icon' => 'campaign',
            'fields' => [
                'ad.enabled' => ['label' => 'সাইটে বিজ্ঞাপন স্লট দেখাও', 'type' => 'bool'],
                'ad.label' => ['label' => 'ব্যাজ লেখা', 'type' => 'text'],
                'ad.title' => ['label' => 'শিরোনাম', 'type' => 'text'],
                'ad.body' => ['label' => 'বর্ণনা', 'type' => 'text'],
                'ad.cta_label' => ['label' => 'বাটনের লেখা', 'type' => 'text'],
                'ad.cta_url' => ['label' => 'বাটনের লিংক', 'type' => 'text'],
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
            ],
        ],
        'listings' => [
            'label' => 'উপহারের নিয়ম',
            'icon' => 'inventory_2',
            'fields' => [
                'listings.auto_approve' => ['label' => 'নতুন উপহার স্বয়ংক্রিয়ভাবে অনুমোদিত হবে', 'type' => 'bool'],
                'listings.require_photo' => ['label' => 'ছবি বাধ্যতামূলক', 'type' => 'bool'],
                'listings.max_active_per_user' => ['label' => 'জনপ্রতি সর্বোচ্চ সক্রিয় উপহার', 'type' => 'number'],
                'listings.review_note_required' => ['label' => 'প্রত্যাখ্যানে নোট বাধ্যতামূলক', 'type' => 'bool'],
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
                'lang.timezone' => ['label' => 'টাইমজোন', 'type' => 'text'],
            ],
        ],
        'geo' => [
            'label' => 'অবস্থান ও অটো-ডিটেকশন',
            'icon' => 'my_location',
            'fields' => [
                'geo.autodetect' => ['label' => 'আইপি থেকে অবস্থান নিজে থেকে ধরো', 'type' => 'bool'],
                'geo.ask_on_first_visit' => ['label' => 'প্রথম ভিজিটে অবস্থান জিজ্ঞেস করো (GPS)', 'type' => 'bool'],
                'geo.provider' => ['label' => 'IP সেবা (ipapi / ipwhois)', 'type' => 'text'],
                'geo.default_upazila' => ['label' => 'ডিফল্ট উপজেলা আইডি (খালি = ঢাকা)', 'type' => 'text'],
            ],
        ],
    ];

    public function index(string $group = 'general')
    {
        abort_unless(array_key_exists($group, self::GROUPS), 404);

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'sections') {
            return view('admin.settings-sections', [
                'title' => 'হোম সেকশন — হীবা',
                'activeNav' => 'admin.settings.group',
                'group' => $group,
                'groups' => self::GROUPS,
                'sections' => collect(Settings::get('home.sections') ?? Settings::DEFAULTS['home.sections'])
                    ->sortBy('order')->values()->all(),
            ]);
        }

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'menu') {
            return view('admin.settings-menu', [
                'title' => 'মেনু ও লিংক — হীবা',
                'activeNav' => 'admin.settings.group',
                'group' => $group,
                'groups' => self::GROUPS,
                'navLinks' => Settings::get('nav.links') ?? Settings::DEFAULTS['nav.links'],
                'menuItems' => Settings::get('usermenu.items') ?? Settings::DEFAULTS['usermenu.items'],
                'showLanguage' => setting_bool('usermenu.show_language'),
                'roles' => \Spatie\Permission\Models\Role::orderBy('name')->pluck('name'),
                'routes' => collect(\Illuminate\Support\Facades\Route::getRoutes()->getRoutes())
                    ->map(fn ($r) => $r->getName())->filter()->sort()->values(),
                'pageRoutes' => \App\Models\CmsPage::published()->orderBy('sort_order')->get(),
            ]);
        }

        return view('admin.settings-index', [
            'title' => 'সেটিংস — হীবা',
            'activeNav' => 'admin.settings',
            'group' => $group,
            'groups' => self::GROUPS,
            'values' => collect(self::GROUPS[$group]['fields'])->mapWithKeys(
                fn ($f, $key) => [$key => Settings::get($key)]
            )->all(),
        ]);
    }

    public function update(Request $request, string $group)
    {
        abort_unless(array_key_exists($group, self::GROUPS), 404);

        if (($self = self::GROUPS[$group]['custom'] ?? null) === 'sections') {
            $incoming = $request->input('sections', []);
            $defaults = collect(Settings::DEFAULTS['home.sections'])->keyBy('key');
            $rows = [];
            foreach ($incoming as $key => $row) {
                if (! $defaults->has($key)) {
                    continue;
                }
                $rows[] = [
                    'key' => $key,
                    'label' => $defaults[$key]['label'],
                    'visible' => ! empty($row['visible']),
                    'order' => (int) ($row['order'] ?? 99),
                ];
            }
            usort($rows, fn ($a, $b) => $a['order'] <=> $b['order']);
            Settings::put('home.sections', $rows, 'home');
            AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'home']);

            return redirect()->to(url('/admin/settings/home'))->with('status', 'হোম সেকশনের ক্রম ও দৃশ্যমানতা সংরক্ষিত হয়েছে।');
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

            return redirect()->to(url('/admin/settings/menu'))->with('status', 'মেনু ও লিংক সংরক্ষিত হয়েছে।');
        }

        $fields = self::GROUPS[$group]['fields'];
        $saved = [];

        foreach ($fields as $key => $meta) {
            $input = $request->input(str_replace('.', '_', $key));

            $value = match ($meta['type']) {
                'bool' => $request->boolean(str_replace('.', '_', $key)),
                'number' => (int) ($input ?? 0),
                'password' => filled($input) ? (string) $input : Settings::get($key),
                default => (string) ($input ?? ''),
            };

            Settings::put($key, $value, $group);
            $saved[$key] = $value;
        }

        AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => $group, 'values' => $saved]);

        return redirect()->to(url('/admin/settings/' . $group))
            ->with('status', self::GROUPS[$group]['label'].' সেটিংস সংরক্ষিত হয়েছে।');
    }
}
