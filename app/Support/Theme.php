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
        'hiba' => ['label' => 'হীবা (সবুজ)', 'primary' => '#005846', 'secondary' => '#904d00', 'surface' => '#f9f9ff'],
        'sea' => ['label' => 'সমুদ্র (নীল)', 'primary' => '#0b4f8a', 'secondary' => '#0d7d76', 'surface' => '#f6f9ff'],
        'sunrise' => ['label' => 'ভোর (কমলা)', 'primary' => '#8a3d00', 'secondary' => '#0b6b53', 'surface' => '#fffaf5'],
        'royal' => ['label' => 'রাজকীয় (বেগুনি)', 'primary' => '#4b2a86', 'secondary' => '#8a5a00', 'surface' => '#faf8ff'],
        'rose' => ['label' => 'গোলাপ (লাল)', 'primary' => '#9d002c', 'secondary' => '#005846', 'surface' => '#fff8f9'],
        'mono' => ['label' => 'সাদাকালো', 'primary' => '#1f2937', 'secondary' => '#4b5563', 'surface' => '#f8fafc'],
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
            '}',
            'html{font-size:' . round(16 * $scale, 2) . 'px;}',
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

        return implode("\n", $lines);
    }

    public static function presetCss(string $key): ?array
    {
        $p = self::PRESETS[$key] ?? null;

        return $p ? [
            'theme.primary' => $p['primary'],
            'theme.primary_hover' => $p['primary'],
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
