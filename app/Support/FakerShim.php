<?php

namespace App\Support;

/**
 * v25.9 — প্রোডাকশনে `composer install --no-dev` চলে, তখন fakerphp/faker
 * ইনস্টল থাকে না। অথচ DemoSeeder/Factory-গুলো `fake()` ডাকে, ফলে ভেঙে পড়ে।
 *
 * এই shim faker না থাকলে `fake()` ও `fake($locale)` ফাংশন দুইটোই বানিয়ে দেয় —
 * একই রকম ডেটা (নাম, বাক্য, সংখ্যা, তারিখ) ফেরত দেয়, কিন্তু কোনো নির্ভরতা ছাড়াই।
 * faker ইনস্টল থাকলে (ডেভেলপমেন্টে) একে কিছুই করতে হয় না — আসলটাই চলে।
 */
class FakerShim
{
    public static function register(): void
    {
        if (function_exists('fake')) {
            return; // আসল faker আছে (ডেভেলপমেন্ট)
        }

        $make = static fn ($locale = null) => new SimpleFaker();

        if (! function_exists('fake')) {
            eval('function fake($locale = null) { return \App\Support\FakerShim::instance($locale); }');
        }
    }

    public static function instance($locale = null): SimpleFaker
    {
        return new SimpleFaker();
    }
}

/**
 * faker-এর যতটুকু দরকার, ততটুকুই — Seeder/Factory-তে ব্যবহৃত মেথডগুলো।
 */
class SimpleFaker
{
    private array $names = [
        'রহিম উদ্দিন', 'ফাতেমা বেগম', 'সাব্বির আহমেদ', 'নুসরাত জাহান', 'তানভীর হোসেন',
        'মেহেদী হাসান', 'আফসানা মিমি', 'জাহিদুল ইসলাম', 'শারমিন আক্তার', 'ইমরান খান',
        'সুমাইয়া ইসলাম', 'আব্দুল করিম', 'রুবিনা পারভীন', 'হাসিবুল হক', 'তাসনিম আরা',
        'মাহমুদুল হাসান', 'ফরিদা ইয়াসমিন', 'সাইফুল ইসলাম', 'লামিয়া চৌধুরী', 'আরিফুল ইসলাম',
        'সাদিয়া রহমান', 'রাশেদুল করিম', 'নাজমুল হুদা', 'শাহনাজ পারভীন', 'কামরুল হাসান',
    ];

    private array $words = [
        'উপহার', 'প্রতিবেশী', 'ভালোবাসা', 'সহায়তা', 'পরিবার', 'শিক্ষা', 'স্বাস্থ্য', 'খাদ্য',
        'বস্ত্র', 'আশ্রয়', 'যত্ন', 'সম্মান', 'ভরসা', 'সাহস', 'আলো', 'পথ', 'ঘর', 'হাসি',
    ];

    public function __call(string $name, array $args)
    {
        // faker-এর মতো: unique()->xyz() হলে ইউনিক মান
        return $this->uniqueValue(fn () => $this->dispatch($name, $args), $name);
    }

    private function dispatch(string $name, array $args)
    {
        return match (true) {
            str_contains($name, 'numerify') => $this->numerify((string) ($args[0] ?? '########')),
            str_contains($name, 'lexify') => $this->numerify((string) ($args[0] ?? '????')),
            str_contains($name, 'randomFloat') => $this->randomFloat(...$args),
            str_contains($name, 'latitude') => $this->randomFloat(6, ...($args ?: [23.6, 23.9])),
            str_contains($name, 'longitude') => $this->randomFloat(6, ...($args ?: [90.3, 90.5])),
            str_contains($name, 'streetName') => $this->word().' সড়ক',
            str_contains($name, 'company') => $this->word().' প্রতিষ্ঠান',
            str_contains($name, 'address') => $this->word().', '.$this->word().', ঢাকা', 
            str_contains($name, 'numberBetween') => $this->numberBetween(...$args),
            str_contains($name, 'randomElement') => $this->randomElement($args[0] ?? $this->words),
            str_contains($name, 'sentence') => $this->sentence(),
            str_contains($name, 'paragraph') => $this->sentence().' '.$this->sentence(),
            str_contains($name, 'word') => $this->word(),
            str_contains($name, 'name') => $this->name(),
            str_contains($name, 'email') => $this->safeEmail(),
            str_contains($name, 'phone') => '017'.random_int(10000000, 99999999),
            str_contains($name, 'dateTime') || str_contains($name, 'date') => now()->subDays(random_int(1, 60))->toDateTime(),
            str_contains($name, 'boolean') => (bool) random_int(0, 1),
            str_contains($name, 'uuid') => (string) \Illuminate\Support\Str::uuid(),
            str_contains($name, 'imageUrl') => 'https://picsum.photos/seed/'.random_int(1, 999).'/640/480',
            str_contains($name, 'url') => 'https://example.com/'.random_int(1, 999),
            str_contains($name, 'slug') || str_contains($name, 'word') => $this->word(),
            str_contains($name, 'text') => $this->paragraph(),
            default => $this->word(),
        };
    }

    public function name(): string
    {
        return $this->names[array_rand($this->names)];
    }

    public function firstName(): string
    {
        return explode(' ', $this->name())[0];
    }

    public function lastName(): string
    {
        return explode(' ', $this->name())[1] ?? 'মিয়া';
    }

    public function word(): string
    {
        return $this->words[array_rand($this->words)];
    }

    public function words(int $count = 3): array
    {
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = $this->word();
        }

        return $out;
    }

    public function sentence(int $count = 6): string
    {
        return implode(' ', $this->words($count)).'।';
    }

    public function paragraph(int $count = 3): string
    {
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = $this->sentence(random_int(4, 8));
        }

        return implode(' ', $out);
    }

    public function text(int $max = 200): string
    {
        return $this->paragraph();
    }

    public function numberBetween(int $min = 0, int $max = 100): int
    {
        return random_int($min, $max);
    }

    public function randomNumber(int $digits = 8): string
    {
        return str_pad((string) random_int(0, (int) str_repeat('9', $digits)), $digits, '0', STR_PAD_LEFT);
    }

    public function randomElement(array $items = [])
    {
        return $items ? $items[array_rand($items)] : $this->word();
    }

    public function randomElements(array $items = [], int $count = 2): array
    {
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = $this->randomElement($items);
        }

        return $out;
    }

    /** @var array<string,int> কোন মেথড কতবার ডাকা হলো */
    private array $seen = [];

    private bool $uniqueMode = false;

    /** @return static */
    public function unique($reset = false, $maxRetries = 10000)
    {
        $this->uniqueMode = true;
        if ($reset) {
            $this->seen = [];
        }

        return $this;
    }

    /** ইউনিক মান — একই মান দুবার এলে আবার চেষ্টা */
    private function uniqueValue(callable $make, string $tag): mixed
    {
        if (! $this->uniqueMode) {
            return $make();
        }
        $this->uniqueMode = false;
        for ($i = 0; $i < 50; $i++) {
            $v = $make();
            $key = $tag.'|'.$v;
            if (! isset($this->seen[$key])) {
                $this->seen[$key] = 1;

                return $v;
            }
        }

        return $make();
    }

    /** @return static */
    public function optional($weight = 0.5, $default = null)
    {
        return $this;
    }

    public function boolean(int $chance = 50): bool
    {
        return random_int(1, 100) <= $chance;
    }

    public function safeEmail(): string
    {
        return 'user'.random_int(1000, 999999).'@example.test';
    }

    public function email(): string
    {
        return $this->safeEmail();
    }

    public function phoneNumber(): string
    {
        return '017'.random_int(10000000, 99999999);
    }

    public function dateTimeBetween($start = '-2 months', $end = 'now'): \DateTime
    {
        return now()->subDays(random_int(1, 60))->toDateTime();
    }

    public function dateTime($max = 'now'): \DateTime
    {
        return $this->dateTimeBetween();
    }

    /** '#########' → '483920174' */
    public function numerify(string $pattern = '########'): string
    {
        $out = '';
        for ($i = 0, $n = strlen($pattern); $i < $n; $i++) {
            $ch = $pattern[$i];
            $out .= match ($ch) {
                '#' => (string) random_int(0, 9),
                '?' => chr(random_int(97, 122)),
                '*' => (string) random_int(0, 9),
                default => $ch,
            };
        }

        return $out;
    }

    public function randomFloat(int $decimals = 2, float $min = 0, float $max = 1000): float
    {
        return round($min + ($max - $min) * (random_int(0, 1000000) / 1000000), $decimals);
    }

    public function slug(int $words = 2): string
    {
        return implode('-', array_map(fn ($w) => (string) \Illuminate\Support\Str::slug($w).random_int(1, 99), $this->words($words)));
    }
}
