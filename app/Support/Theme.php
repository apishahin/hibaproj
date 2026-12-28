<?php

namespace App\Support;

/**
 * ব্র্যান্ডিং/থিম — অ্যাডমিন সেটিংস থেকেই সাইটের রঙ, ফন্ট, বাটন ও ছায়া বদলায়।
 * ডিজাইন টোকেন (`text-on-surface`, `bg-primary`) একই থাকে; শুধু CSS ভেরিয়েবলের
 * মান বদলায়, তাই পুরো সাইট একসাথে নতুন চেহারা পায় — কোনো কোড এডিট লাগে না।
 */
class Theme
{
    /** ব্যবহারযোগ্য প্রিসেট — নাম, প্রাইমারি, সেকেন্ডারি, পটভূমি */
    public const PRESETS = [
        'hiba' => ['label' => 'সহমর্মিতা — হীবা', 'meaning' => 'দান, আস্থা ও নিরাপদ ভাগাভাগি', 'primary' => '#005846', 'primary_hover' => '#0f836a', 'on_primary' => '#ffffff', 'secondary' => '#8a4b08', 'surface' => '#f7faf8'],
        'sea' => ['label' => 'আস্থা — নিরাপদ ভাগাভাগি', 'meaning' => 'বিশ্বাসযোগ্যতা ও স্বচ্ছতার অনুভব', 'primary' => '#145a52', 'primary_hover' => '#0f766e', 'on_primary' => '#ffffff', 'secondary' => '#b45309', 'surface' => '#f5faf9'],
        'sunrise' => ['label' => 'নতুন আশা — নতুন শুরু', 'meaning' => 'আশাবাদী নীলের সঙ্গে সহায়তার teal', 'primary' => '#1e40af', 'primary_hover' => '#1d4ed8', 'on_primary' => '#ffffff', 'secondary' => '#0f766e', 'surface' => '#f6f9ff'],
        'royal' => ['label' => 'মর্যাদা — সবার জন্য', 'meaning' => 'অন্তর্ভুক্তি, সম্মান ও সমান সুযোগ', 'primary' => '#5b3a8c', 'primary_hover' => '#6d4aa1', 'on_primary' => '#ffffff', 'secondary' => '#8a5a00', 'surface' => '#faf8ff'],
        'rose' => ['label' => 'মমতা — যত্নের বন্ধন', 'meaning' => 'মানবিক উষ্ণতা ও পারস্পরিক যত্ন', 'primary' => '#9f1239', 'primary_hover' => '#be123c', 'on_primary' => '#ffffff', 'secondary' => '#047857', 'surface' => '#fff8fa'],
        'mono' => ['label' => 'সহজতা — নিরপেক্ষ', 'meaning' => 'শান্ত, পরিষ্কার ও সহজপাঠ্য', 'primary' => '#263445', 'primary_hover' => '#334155', 'on_primary' => '#ffffff', 'secondary' => '#51616e', 'surface' => '#f8fafc'],
    ];

    /** অ্যাডমিন সেটিংসের সম্পাদনযোগ্য ফিল্ড */
    public const FIELDS = [
        'theme.primary' => ['label' => 'প্রাইমারি রঙ (হেক্স)', 'type' => 'text', 'default' => '#005846'],
        'theme.on_primary' => ['label' => 'প্রাইমারির উপর লেখার রঙ', 'type' => 'text', 'default' => '#ffffff'],
        'theme.primary_hover' => ['label' => 'প্রাইমারি (হোভার)', 'type' => 'text', 'default' => '#0f836a'],
        'theme.secondary' => ['label' => 'সেকেন্ডারি রঙ', 'type' => 'text', 'default' => '#904d00'],
        'theme.surface' => ['label' => 'পেজের পটভূমি', 'type' => 'text', 'default' => '#f9f9ff'],
        'theme.radius' => ['label' => 'কার্ডের কোণ (px)', 'type' => 'number', 'default' => '12'],
        'theme.button_radius' => ['label' => 'বাটনের কোণ (px)', 'type' => 'number', 'default' => '12'],
        'theme.font_scale' => ['label' => 'ফন্ট স্কেল (যেমন .95)', 'type' => 'text', 'default' => '1'],
        'theme.shadow' => ['label' => 'ছায়া (soft / none)', 'type' => 'text', 'default' => 'soft'],
        'theme.density' => ['label' => 'ঘনত্ব (cozy / compact)', 'type' => 'text', 'default' => 'cozy'],
        'theme.dark_mode' => ['label' => 'ডার্ক মোড বাটন দেখাও', 'type' => 'bool', 'default' => '0'],
        'theme.logo_path' => ['label' => 'লোগো (আপলোড হলে path)', 'type' => 'text', 'default' => ''],
    ];

    /** সেটিংস → CSS ভেরিয়েবল ব্লক */
    public static function css(): string
    {
        $primary = self::hex((string) setting('theme.primary', '#005846'), '#005846');
        $onPrimary = self::hex((string) setting('theme.on_primary', '#ffffff'), '#ffffff');
        $hover = self::hex((string) setting('theme.primary_hover', '#0f836a'), '#0f836a');
        $secondary = self::hex((string) setting('theme.secondary', '#904d00'), '#904d00');
        $surface = self::hex((string) setting('theme.surface', '#f9f9ff'), '#f9f9ff');

        $radius = max(0, min(32, (int) setting('theme.radius', 12)));
        $btnRadius = max(0, min(32, (int) setting('theme.button_radius', 12)));
        $scale = self::float((string) setting('theme.font_scale', '1'), 1.0, 0.8, 1.3);
        $shadow = setting('theme.shadow', 'soft') === 'none' ? 'none' : '0 1px 2px rgba(17,28,45,.06), 0 8px 24px -12px rgba(17,28,45,.18)';
        $compact = setting('theme.density', 'cozy') === 'compact';

        // v16 — সাইট-ব্যাপী ফন্ট (ডিফল্ট Noto Sans Bengali) এবং হোম পটভূমি
        $fontFamily = trim((string) setting('font.family', 'Noto Sans Bengali')) ?: 'Noto Sans Bengali';
        $headingFamily = trim((string) setting('font.heading_family', '')) ?: $fontFamily;
        $fontScale = self::float((string) setting('font.size_scale', '1'), 1.0, 0.8, 1.4);
        $safeFont = fn (string $f) => preg_replace('/[^\p{L}\p{N} \-]/u', '', $f) ?: 'Noto Sans Bengali';
        $fontFamily = $safeFont($fontFamily);
        $headingFamily = $safeFont($headingFamily);
        $homeBg = self::hex((string) setting('home.bg_color', ''), '');

        $lines = [
            ':root{',
            '  --color-primary:' . $primary . ' !important;',
            '  --color-on-primary:' . $onPrimary . ' !important;',
            '  --color-primary-hover:' . $hover . ' !important;',
            '  --color-primary-container:' . $hover . ' !important;',
            '  --color-secondary:' . $secondary . ' !important;',
            '  --color-surface:' . $surface . ' !important;',
            '  --color-background:' . $surface . ' !important;',
            '  --radius-xl:' . $radius . 'px !important;',
            '  --radius-lg:' . max(0, $radius - 4) . 'px !important;',
            '  --radius-md:' . max(0, $radius - 6) . 'px !important;',
            '  --hiba-btn-radius:' . $btnRadius . 'px;',
            '  --hiba-shadow:' . $shadow . ';',
            '  --font-body:' . self::stack($fontFamily) . ' !important;',
            '  --font-headline:' . self::stack($headingFamily) . ' !important;',
            '  --font-label:' . self::stack($fontFamily) . ' !important;',
            '  --font-display:' . self::stack($headingFamily) . ' !important;',
            '  --font-title:' . self::stack($headingFamily) . ' !important;',
            '}',
            'body,.font-body,.font-label,.font-headline,.font-title,.font-display{font-family:var(--font-body);}',
            '.font-headline,.font-title,.font-display,h1,h2,h3{font-family:var(--font-headline);}',
            'html{font-size:' . round(16 * $scale * $fontScale, 2) . 'px;}',
            $homeBg !== '' ? '.home-canvas,body.home-page{background-color:' . $homeBg . ' !important;}' : '',
            (function () {
                $img = (string) setting('home.bg_image', '');
                if ($img === '') { return ''; }
                $url = str_starts_with($img, 'http') ? $img : url('storage/' . $img);
                $overlay = self::hex((string) setting('home.bg_overlay', '#ffffff'), '#ffffff');
                $alpha = self::float((string) setting('home.bg_overlay_alpha', '0.75'), 0.75, 0, 0.95);
                [$r, $g, $b] = sscanf($overlay, '#%02x%02x%02x');

                return '.home-canvas{background-image:linear-gradient(rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . '),rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . ')),url(' . $url . ');background-size:cover;background-position:center;background-attachment:fixed;}';
            })(),
            '.rounded-xl{border-radius:var(--radius-xl) !important;}',
            '.rounded-lg{border-radius:var(--radius-lg) !important;}',
            'button.rounded-xl,a.rounded-xl{--tw-radius:var(--hiba-btn-radius);}',
            '.shadow-sm,.shadow,.shadow-md{box-shadow:var(--hiba-shadow) !important;}',
        ];

        if ($compact) {
            $lines[] = '.py-6{padding-top:1rem !important;padding-bottom:1rem !important;}';
            $lines[] = '.py-10,.py-12{padding-top:2rem !important;padding-bottom:2rem !important;}';
            $lines[] = 'section{padding-top:1.5rem !important;padding-bottom:1.5rem !important;}';
        }

        // v25.2 — প্রতি থিমের (হোম লেআউটের) নিজস্ব রং/পটভূমি, শুধু হোমপেজে প্রয়োগ হয়
        $lines[] = self::layoutCss();

        return implode("\n", array_filter($lines, fn ($l) => $l !== ''));
    }

    /**
     * v25.2 — চালু হোম লেআউটের নিজের রং (অ্যাডমিন → হোম সেকশন → “এই থিমের চেহারা”)।
     * প্রতিটি থিম আলাদা রং রাখতে পারে; কোনো মান খালি থাকলে সাধারণ থিম সেটিংসই চলে।
     * স্কোপ: শুধু হোমপেজ (body.home-page), তাই বাকি সাইট অপরিবর্তিত।
     */
    public static function layoutCss(): string
    {
        $layout = \App\Support\HomeLayouts::current();
        $preset = (string) \App\Support\HomeLayouts::setting('home.theme_preset', '');
        $primary = $preset !== '' && isset(self::PRESETS[$preset]) ? self::hex(self::PRESETS[$preset]['primary'], '') : '';
        $secondary = $preset !== '' && isset(self::PRESETS[$preset]['secondary']) ? self::hex(self::PRESETS[$preset]['secondary'], '') : '';
        $surface = $preset !== '' && isset(self::PRESETS[$preset]['surface']) ? self::hex(self::PRESETS[$preset]['surface'], '') : '';
        $bg = self::hex((string) \App\Support\HomeLayouts::setting('home.bg_color', ''), '');
        $bgImage = (string) \App\Support\HomeLayouts::setting('home.hero_image', '');

        $decl = [];
        if ($primary !== '') {
            $decl[] = '--color-primary:' . $primary . ' !important;';
            $decl[] = '--color-primary-hover:' . $primary . ' !important;';
        }
        if ($secondary !== '') {
            $decl[] = '--color-secondary:' . $secondary . ' !important;';
        }
        if ($bg === '' && $surface !== '') {
            $bg = $surface;
        }

        $out = '';
        if ($decl !== []) {
            $out .= 'body.home-page{' . implode('', $decl) . '}';
        }
        if ($bg !== '') {
            $out .= 'body.home-page,body.home-page .home-canvas{background-color:' . $bg . ' !important;}';
            $out .= 'body.home-page .bg-surface{background-color:' . $bg . ' !important;}';
        }
        if ($bgImage !== '' && preg_match('#^https?://#', $bgImage)) {
            $out .= 'body.home-page .home-canvas{background-image:linear-gradient(rgba(255,255,255,.82),rgba(255,255,255,.9)),url(' . $bgImage . ');background-size:cover;background-position:center;}';
        }

        return $out;
    }

    public static function presetCss(string $key): ?array
    {
        $p = self::PRESETS[$key] ?? null;

        return $p ? [
            'theme.primary' => $p['primary'],
            'theme.on_primary' => $p['on_primary'] ?? '#ffffff',
            'theme.primary_hover' => $p['primary_hover'] ?? $p['primary'],
            'theme.secondary' => $p['secondary'],
            'theme.surface' => $p['surface'],
        ] : null;
    }

    public static function logoSvg(): ?string
    {
        $path = (string) setting('theme.logo_path', '');
        if ($path === '' || ! is_file(public_path('storage/' . $path))) {
            return null;
        }

        return url('storage/' . $path);
    }

    /** ফন্ট-স্ট্যাক — ডুপ্লিকেট ছাড়া, বাংলা ফলব্যাক সবসময় শেষে */
    public static function stack(string $family): string
    {
        $parts = array_values(array_unique(array_filter([$family, 'Noto Sans Bengali', 'Hind Siliguri'])));

        return implode(',', array_map(fn ($f) => '"' . $f . '"', $parts)) . ',sans-serif';
    }

    private static function hex(string $value, string $fallback): string
    {
        return preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', trim($value)) ? trim($value) : $fallback;
    }

    private static function float(string $value, float $fallback, float $min, float $max): float
    {
        $f = is_numeric($value) ? (float) $value : $fallback;

        return max($min, min($max, $f));
    }
}
