<?php

namespace App\Services\Otp;

use App\Mail\OtpCodeMail;
use App\Models\OtpCode;
use App\Services\Sms\SmsSender;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * অ্যাডমিন সেটিংস অনুযায়ী OTP তৈরি, পাঠানো ও যাচাই।
 * otp.demo_mode চালু থাকলে SMS যায় না — স্ক্রিনে দেখানো হয় (ডেভ/ডেমোর জন্য)।
 */
class OtpService
{
    public function __construct(private readonly SmsSender $sms) {}

    /** @return array{ok:bool, code:?string, message:string} */
    public function issue(string $identifier, string $purpose = 'login', string $channel = 'sms'): array
    {
        $length = max(4, min(8, (int) setting('otp.length', 6)));
        $code = str_pad((string) random_int(0, (10 ** $length) - 1), $length, '0', STR_PAD_LEFT);

        OtpCode::where('identifier', $identifier)->where('purpose', $purpose)
            ->whereNull('consumed_at')->delete();

        OtpCode::create([
            'identifier' => $identifier,
            'channel' => $channel,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(max(1, (int) setting('otp.expiry_minutes', 5))),
        ]);

        $sent = $this->deliver($identifier, $channel, $code, $purpose);

        $demo = \App\Support\DemoOtp::enabled();
        $accepted = $demo || $sent;

        return [
            'ok' => $accepted,
            'code' => $demo ? $code : null,
            'message' => $demo
                ? __t('ডেমো মোড: OTP স্ক্রিনে দেখানো হয়েছে।')
                : ($sent
                    ? ($channel === 'email' ? __t('আপনার ইমেইলে OTP পাঠানো হয়েছে।') : __t('আপনার ফোনে OTP পাঠানো হয়েছে।'))
                    : __t('OTP পাঠানো যায়নি — সহায়তা ডেস্কে যোগাযোগ করুন।')),
        ];
    }

    /** চ্যানেল অনুযায়ী SMS/ইমেইল পাঠায় (ব্যর্থ হলে false) */
    private function deliver(string $identifier, string $channel, string $code, string $purpose): bool
    {
        if (\App\Support\DemoOtp::enabled()) {
            return false; // ডেমোতে কিছুই পাঠানো হয় না
        }

        if ($channel === 'email') {
            try {
                Mail::to($identifier)->send(new OtpCodeMail($code, $purpose));

                return true;
            } catch (\Throwable $e) {
                Log::warning('[OTP email] '.$e->getMessage());

                return false;
            }
        }

        return $this->sms->send(
            $identifier,
            setting('site.name', __t('হীবা')).__t(' কোড: ').$code.' ('.setting('otp.expiry_minutes', 5).__t(' মিনিট বৈধ)')
        );
    }

    public function verify(string $identifier, string $code, string $purpose = 'login'): bool
    {
        $otp = OtpCode::where('identifier', $identifier)->where('purpose', $purpose)
            ->whereNull('consumed_at')->latest()->first();

        if (! $otp || $otp->isExpired()) {
            return false;
        }

        if ($otp->attempts >= max(1, (int) setting('otp.max_attempts', 5))) {
            return false;
        }

        $otp->increment('attempts');

        if (! Hash::check($code, $otp->code_hash)) {
            return false;
        }

        $otp->update(['consumed_at' => now()]);
        $otp->delete();

        return true;
    }
}
