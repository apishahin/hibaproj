<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * অভিধান পরিষ্কার রাখার পাহারা — পুরোনো এস্কেপ ভুল যেন আর সাইটে না আসে।
 * (v25.6-এ এমন এক বাগ ধরা পড়েছিল: নোটিশের বাক্যে `\'` মুদ্রিত হচ্ছিল)
 */
class TranslationDictionaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_translation_leaks_a_backslash(): void
    {
        // v25.9.2 — trans('ui') ব্যবহারকারীর .env-এর উপর নির্ভর করে; APP_FALLBACK_LOCALE=bn
        // থাকলে বাংলা অভিধান (খালি) ফেরে ও foreach শূন্যে চলে — তাই সরাসরি ইংরেজি ফাইলপড়া
        // হয়, যেটাইমূল উদ্দেশ্য (ব্যাকস্ল্যাশ-ভরা এন্ট্রি খোঁজা)।
        $arr = include lang_path('en/ui.php');
        $this->assertIsArray($arr);

        $bad = [];

        foreach ($arr as $key => $value) {
            if (str_contains($value, '\\') || str_contains($key, '\\')) {
                $bad[$key] = $value;
            }
        }

        $this->assertSame([], $bad, 'অভিধানে ব্যাকস্ল্যাশ-ভরা এন্ট্রি আছে: '.implode(', ', array_slice(array_keys($bad), 0, 5)));
    }

    public function test_apostrophes_render_cleanly(): void
    {
        $this->app->setLocale('en');

        $line = __t('হীবায় প্রত্যেকে সম্মানের সাথে কথা বলবেন। সহায়তা গ্রহীতা কখনো অপমানিত হবেন না, কারো পরিচয় অনুমতি ছাড়া শেয়ার হবে না।');

        $this->assertStringContainsString("one's identity", $line);
        $this->assertStringNotContainsString("\\", $line);
    }

    public function test_dictionary_is_balanced(): void
    {
        $arr = include lang_path('en/ui.php');

        $this->assertIsArray($arr);
        $this->assertGreaterThan(2000, count($arr));
        $this->assertSame(count($arr), count(array_unique(array_keys($arr))), 'একই কী দুইবার নেই');

        foreach ($arr as $k => $v) {
            $this->assertIsString($k);
            $this->assertIsString($v);
        }
    }
}
