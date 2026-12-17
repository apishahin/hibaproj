<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * অ্যাডমিন-নিয়ন্ত্রিত SMS পাঠানো: প্রোভাইডার, API key, sender id — সব সেটিংস থেকে।
 * key না থাকলে বা demo_mode চালু থাকলে SMS যায় না, শুধু লগে থাকে।
 */
class SmsSender
{
    public function enabled(): bool
    {
        return ! \App\Support\DemoOtp::enabled() && filled(settings('sms.api_key'));
    }

    /** @return bool সত্যি পাঠানো হয়েছে কি না */
    public function send(string $to, string $message): bool
    {
        if (\App\Support\DemoOtp::enabled()) {
            Log::info('[SMS demo] '.$to.': '.$message);

            return false;
        }

        if (blank(settings('sms.api_key'))) {
            // Never write an actual OTP or phone number to production logs.
            Log::warning('[SMS] skipped: provider API key is not configured.');

            return false;
        }

        $provider = (string) setting('sms.provider', 'bulksmsbd');
        $url = setting('sms.api_url') ?: 'https://bulksmsbd.net/api/smsapi';
        $key = settings('sms.api_key');

        try {
            if (in_array($provider, ['bulksmsbd', 'bulksms'], true)) {
                $response = Http::timeout(15)->get($url, [
                    'api_key' => $key,
                    'type' => 'text',
                    'number' => $to,
                    'senderid' => settings('sms.sender_id'),
                    'message' => $message,
                ]);
            } else {
                $response = Http::timeout(15)->asForm()->post($url, [
                    'api_key' => $key,
                    'senderid' => settings('sms.sender_id'),
                    'number' => $to,
                    'message' => $message,
                ]);
            }

            $ok = $response->successful()
                && ! str_contains(strtolower((string) $response->body()), 'error');

            if (! $ok) {
                Log::warning('[SMS] failed: '.$response->status().' '.substr($response->body(), 0, 200));
            }

            return $ok;
        } catch (\Throwable $e) {
            Log::error('[SMS] exception: '.$e->getMessage());

            return false;
        }
    }
}
