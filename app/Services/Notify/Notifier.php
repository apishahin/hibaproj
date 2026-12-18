<?php

namespace App\Services\Notify;

use App\Models\User;
use App\Notifications\HibaNotice;
use App\Services\Sms\SmsSender;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * v19 — এক জায়গা থেকে নোটিফিকেশন পাঠানো: ইন-অ্যাপ (ডাটাবেস) + ইমেইল + SMS।
 *
 * অ্যাডমিন ঠিক করেন: কোন ধরনের খবর (টাইপ) কোন চ্যানেলে যাবে, SMS হবে কি না।
 * সেটিংস key:
 *   notify.email        — ইমেইল চ্যানেল চালু/বন্ধ
 *   notify.sms          — SMS চ্যানেল চালু/বন্ধ (SmsSender নিজেই API key ও demo_mode দেখে)
 *   notify.types        — কোন কোন টাইপ পাঠাবে (কমা দিয়ে; খালি = সব)
 *   notify.sms_max_per_day — একজনকে দিনে সর্বোচ্চ কতটি SMS (খরচ বাঁচাতে)
 *   notify.sms_types    — কোন টাইপ SMS-এ যাবে (কমা দিয়ে; খালি = সব)
 *
 * ব্যবহার: Notifier::send($user, new HibaNotice(...), Notifier::TYPE_HANDOVER);
 * টাইপ না দিলে 'general' ধরা হয় — তখন ইমেইল/SMS-এর জন্য notify.types তালিকায়
 * 'general' বা '*' থাকতে হবে।
 */
class Notifier
{
    // খবরের ধরন — অ্যাডমিন এই নামগুলোই সেটিংসে লিখবেন
    public const TYPE_LISTING = 'listing';   // উপহার অনুমোদন/প্রত্যাখ্যান/সংশোধন
    public const TYPE_REQUEST = 'request';   // কেউ উপহার চাইল / অনুরোধ গৃহীত
    public const TYPE_HANDOVER = 'handover'; // হস্তান্তর, সময়, পিন
    public const TYPE_MESSAGE = 'message';   // চ্যাটের নতুন বার্তা
    public const TYPE_ACCOUNT = 'account';   // অ্যাকাউন্ট, ভূমিকা, নিরাপত্তা
    public const TYPE_GENERAL = 'general';   // অন্যান্য

    public const TYPES = [
        self::TYPE_LISTING => 'উপহার অনুমোদন / প্রত্যাখ্যান',
        self::TYPE_REQUEST => 'উপহারের অনুরোধ',
        self::TYPE_HANDOVER => 'হস্তান্তর ও সময়',
        self::TYPE_MESSAGE => 'নতুন বার্তা (চ্যাট)',
        self::TYPE_ACCOUNT => 'অ্যাকাউন্ট ও নিরাপত্তা',
        self::TYPE_GENERAL => 'অন্যান্য সাধারণ খবর',
    ];

    /** একাধিক ব্যবহারকারীকে (null বাদ দিয়ে) একই খবর */
    public static function sendMany(iterable $users, HibaNotice $notice, string $type = self::TYPE_GENERAL): void
    {
        foreach ($users as $user) {
            if ($user instanceof User) {
                self::send($user, $notice, $type);
            }
        }
    }

    public static function send(?User $user, HibaNotice $notice, string $type = self::TYPE_GENERAL): void
    {
        if (! $user) {
            return;
        }

        if (! self::typeEnabled($type)) {
            return;
        }

        $channels = ['database'];

        if (self::emailEnabled() && filled($user->email) && str_contains((string) $user->email, '@')) {
            $channels[] = 'mail';
        }

        $smsAllowed = self::smsEnabled() && self::smsTypeEnabled($type) && self::smsQuotaLeft($user);

        try {
            Notification::send($user, $notice->forChannels($channels));
        } catch (\Throwable $e) {
            // মেইল সার্ভার ভুল কনফিগে থাকলেও ইন-অ্যাপ নোটিফিকেশন যেন না হারায়
            Log::warning('[notify] '.$e->getMessage());
            if (count($channels) > 1) {
                Notification::send($user, $notice->forChannels(['database']));
            }
        }

        // নতুন খবর পৌঁছালেই header badge পরের render-এ পুরোনো cached count না দেখাক।
        \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.'.$user->id);

        if ($smsAllowed) {
            self::sendSms($user, $notice);
        }
    }

    /** SMS পাঠায় এবং দিনের কোটা বাড়ায় */
    private static function sendSms(User $user, HibaNotice $notice): void
    {
        $to = preg_replace('/[^0-9+]/', '', (string) $user->phone);
        if (blank($to) || strlen(preg_replace('/\D/', '', $to)) < 11) {
            return;
        }

        $text = $notice->title."\n".$notice->body;
        if ($notice->url) {
            $text .= "\n".$notice->url;
        }

        try {
            $ok = app(SmsSender::class)->send($to, mb_substr($text, 0, 300));
            if ($ok) {
                self::bumpSmsCount($user);
            }
        } catch (\Throwable $e) {
            Log::warning('[notify sms] '.$e->getMessage());
        }
    }

    /* ---------------- সেটিংস যাচাই ---------------- */

    public static function typeEnabled(string $type): bool
    {
        $raw = trim((string) setting('notify.types', ''));

        // খালি = সব টাইপ চালু (নতুন টাইপ যোগ করলে অ্যাডমিন আটকে যাবেন না)
        if ($raw === '') {
            return true;
        }

        $list = array_filter(array_map('trim', explode(',', strtolower($raw))));

        return in_array('*', $list, true) || in_array(strtolower($type), $list, true);
    }

    public static function emailEnabled(): bool
    {
        return setting_bool('notify.email', false);
    }

    public static function smsEnabled(): bool
    {
        return setting_bool('notify.sms', false) && app(SmsSender::class)->enabled();
    }

    public static function smsTypeEnabled(string $type): bool
    {
        $raw = trim((string) setting('notify.sms_types', ''));
        if ($raw === '') {
            return true;
        }

        $list = array_filter(array_map('trim', explode(',', strtolower($raw))));

        return in_array('*', $list, true) || in_array(strtolower($type), $list, true);
    }

    public static function smsQuotaLeft(User $user): bool
    {
        $max = (int) setting('notify.sms_max_per_day', 5);
        if ($max <= 0) {
            return true; // ০ = সীমা নেই
        }

        return self::smsCountToday($user) < $max;
    }

    public static function smsCountToday(User $user): int
    {
        return (int) \Illuminate\Support\Facades\Cache::get(self::smsCacheKey($user), 0);
    }

    private static function bumpSmsCount(User $user): void
    {
        $key = self::smsCacheKey($user);
        $ttl = now()->endOfDay();
        \Illuminate\Support\Facades\Cache::put($key, self::smsCountToday($user) + 1, $ttl);
    }

    private static function smsCacheKey(User $user): string
    {
        return 'sms:count:'.$user->id.':'.now()->toDateString();
    }
}
