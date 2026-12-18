<?php

namespace App\Support;

/**
 * v25.6 — লগইনের পরে সদস্য প্রথমে কোন পাতায় যাবে।
 *
 * সুপার-অ্যাডমিন “লগইন পদ্ধতি” সেটিংসে বেছে দেন:
 *   dashboard (ডিফল্ট) · home · explore · map · wishes · give (উপহার দিন) · saved
 * এবং ইচ্ছা করলে নিজের যেকোনো লিংক (যেমন /campaigns)।
 *
 * নিরাপত্তা:
 *   · অজানা/খালি মান হলে ড্যাশবোর্ড
 *   · `http://` বা `//host` — বাইরের সাইটে পাঠানো হয় না
 *   · `/admin...` বেছে নিলেও অ-অ্যাডমিন সদস্য ড্যাশবোর্ডেই যাবে
 * নতুন লগইনের ক্ষেত্রে onboarding-এর পর অ্যাডমিন-নির্বাচিত গন্তব্যই অগ্রাধিকার পায়; intended URL সেটিকে আর override করে না।
 */
class LoginRedirect
{
    /** অ্যাডমিন প্যানেলে বাছাইয়ের তালিকা: key => [বাংলা লেবেল, রুটের নাম] */
    public const CHOICES = [
        'dashboard' => ['ড্যাশবোর্ড (আমার পাতা)', 'dashboard'],
        'home' => ['হোমপেজ', 'home'],
        'explore' => ['সব উপহার (explore)', 'listings.explore'],
        'map' => ['ম্যাপ', 'map'],
        'wishes' => ['প্রার্থনার তালিকা', 'wishes.index'],
        'give' => ['উপহার দিন (নতুন উপহার)', 'listings.create'],
        'saved' => ['সেভ করা উপহার', 'saved.index'],
        'donate' => ['দান করুন (তহবিল)', 'donations.create'],
    ];

    /** বাছাই করা ঠিকানা (সবসময় ভেতরের, নিরাপদ) */
    public static function destination(?\App\Models\User $user = null): string
    {
        $user ??= auth()->user();

        // নিজের লিংক দেওয়া থাকলে সেটাই (উপরের বাছাই বাদ)
        $custom = trim((string) setting('auth.after_login_custom', ''));
        $raw = $custom !== '' ? $custom : trim((string) setting('auth.after_login', 'dashboard'));

        // পুরো লিংক দেওয়া থাকলে শুধু path+query রাখি (বাইরের সাইটে কখনো নয়)
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, '//')) {
            $path = parse_url($raw, PHP_URL_PATH) ?: '/';
            $raw = $path;
        }

        if ($raw === '') {
            $raw = 'dashboard';
        }

        // অ্যাডমিন-পাতা কেবল অ্যাডমিনের জন্য
        if (str_starts_with($raw, '/admin') && ! ($user?->isAdmin() ?? false)) {
            $raw = 'dashboard';
        }

        if (isset(self::CHOICES[$raw]) && \Illuminate\Support\Facades\Route::has(self::CHOICES[$raw][1])) {
            return route(self::CHOICES[$raw][1]);
        }

        if (str_starts_with($raw, '/')) {
            return url($raw);
        }

        return route('dashboard');
    }

    /** লগইনের পরে কোথায় যাবে — onboard করা না থাকলে আগে onboard */
    public static function afterLogin(?\App\Models\User $user = null, ?string $intended = null): string
    {
        $user ??= auth()->user();

        if ($user && ! $user->onboarding_completed) {
            return route('onboarding.show');
        }

        // অ্যাডমিনের নির্বাচিত গন্তব্য intended URL-এর চেয়ে অগ্রাধিকার পায়,
        // যাতে লগইন-পরবর্তী আচরণ সব login provider-এ একই থাকে।
        return self::destination($user);
    }
}
