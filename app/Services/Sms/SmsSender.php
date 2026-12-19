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

            $body = trim((string) $response->body());
            $isBulkSmsBd = in_array($provider, ['bulksmsbd', 'bulksms'], true);
            $ok = $response->successful() && ($isBulkSmsBd
                ? $this->bulkSmsBdAccepted($body)
                : ! str_contains(strtolower($body), 'error'));

            if (! $ok) {
                // Provider response bodies may echo the destination or other private data; log only status/code.
                Log::warning('[SMS] failed', [
                    'provider' => $provider,
                    'http_status' => $response->status(),
                    'provider_code' => $isBulkSmsBd ? $this->bulkSmsBdCode($body) : null,
                ]);
            }

            return $ok;
        } catch (\Throwable $e) {
            Log::error('[SMS] exception: '.$e->getMessage());

            return false;
        }
    }

    /** BulkSMSBD documents response code 202 as "SMS Submitted Successfully". */
    private function bulkSmsBdAccepted(string $body): bool
    {
        return $this->bulkSmsBdCode($body) === '202';
    }

    /** Extract only the documented numeric code from plain-text or JSON responses. */
    private function bulkSmsBdCode(string $body): ?string
    {
        $body = trim($body);
        if ($body === '') {
            return null;
        }

        $decoded = json_decode($body, true);
        if (is_array($decoded)) {
            $code = $decoded['response_code'] ?? $decoded['code'] ?? $decoded['status_code'] ?? null;
            if ($code !== null && preg_match('/^[0-9]{3,4}$/', (string) $code)) {
                return (string) $code;
            }
        }

        if (is_string($decoded)) {
            $body = trim($decoded);
        }

        return preg_match('/^([0-9]{3,4})(?:[^0-9]|$)/', $body, $matches) ? $matches[1] : null;
    }
}
