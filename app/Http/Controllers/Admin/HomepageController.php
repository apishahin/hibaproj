<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\HomeLayouts;
use App\Support\ImpactMetrics;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * হোমপেজ — তিনটি লেআউট, প্রতিটির সেকশন আলাদাভাবে সাজানো/লুকানো,
 * হিরোর লেখা ও থিম প্রিসেট। সবই সেটিংসে যায়, কোড এডিট লাগে না।
 */
class HomepageController extends Controller
{
    public function edit()
    {
        $layouts = [];
        foreach (HomeLayouts::LAYOUTS as $key => $info) {
            $saved = setting('home.sections.' . $key);
            $saved = is_array($saved) ? $saved : [];
            $rows = [];
            foreach (HomeLayouts::SECTIONS[$key] as $i => $section) {
                $row = collect($saved)->firstWhere('key', $section);
                $rows[] = [
                    'key' => $section,
                    'label' => HomeLayouts::SECTION_LABELS[$section] ?? $section,
                    'visible' => $row['visible'] ?? true,
                    'order' => $row['order'] ?? $i,
                ];
            }
            usort($rows, fn ($a, $b) => $a['order'] <=> $b['order']);
            $layouts[$key] = $info + ['sections' => $rows];
        }

        return view('admin.homepage', [
            'title' => __t('হোমপেজ — হীবা'),
            'activeNav' => 'admin.homepage',
            'layouts' => $layouts,
            'active' => HomeLayouts::current(),
            'impactMetricDefinitions' => ImpactMetrics::DEFINITIONS,
            'impactMetricsConfig' => ImpactMetrics::configuration(),
            'heroFields' => [
                'home.impact_badge' => __t('ইমপ্যাক্ট হিরোর ব্যাজ'),
                'home.impact_title' => __t('ইমপ্যাক্ট হিরোর শিরোনাম'),
                'home.impact_body' => __t('ইমপ্যাক্ট হিরোর বর্ণনা'),
                'home.cta_title' => __t('শেষ আবেদনের শিরোনাম'),
                'home.cta_body' => __t('শেষ আবেদনের বর্ণনা'),
                'home.recommended_note' => __t('গ্রিডের ছোট নোট'),
            ],
            'themes' => \App\Support\Theme::PRESETS,
            // hibav2 (civic) হোমের হিরো-লেখা — admin থেকে সম্পাদনাযোগ্য
            'civicFields' => [
                'home.civic.eyebrow' => ['label' => __t('উপরের ছোট লেবেল (eyebrow)')],
                'home.civic.title' => ['label' => __t('মূল শিরোনাম'), 'wide' => true],
                'home.civic.subtitle' => ['label' => __t('উপ-শিরোনাম'), 'wide' => true],
                'home.civic.body' => ['label' => __t('বর্ণনা'), 'rows' => 3, 'wide' => true],
                'home.civic.cta_title' => ['label' => __t('শেষের আহ্বানের শিরোনাম'), 'wide' => true],
                'home.civic.cta_body' => ['label' => __t('শেষের আহ্বানের বর্ণনা'), 'rows' => 2, 'wide' => true],
            ],
        ]);
    }

    /** কোন লেআউট ডিফল্ট হবে */
    public function activate(Request $request): RedirectResponse
    {
        $data = $request->validate(['layout' => ['required', 'in:' . implode(',', array_keys(HomeLayouts::LAYOUTS))]]);
        Settings::put('home.layout', $data['layout'], 'home');
        AuditLog::record('home.layout', $request->user()->id, null, null, ['layout' => $data['layout']]);

        return redirect('/admin/homepage')->with('status', __t('হোম লেআউট বদলানো হয়েছে — সাইটে এখনই কার্যকর।'));
    }

    /** একটি লেআউটের সেকশন ক্রম ও দৃশ্যমানতা */
    public function saveSections(Request $request, string $layout): RedirectResponse
    {
        abort_unless(array_key_exists($layout, HomeLayouts::LAYOUTS), 404);

        $incoming = $request->input('sections', []);
        $rows = [];
        foreach (HomeLayouts::SECTIONS[$layout] as $key) {
            $row = $incoming[$key] ?? null;
            if ($row === null) {
                continue;
            }
            $rows[] = [
                'key' => $key,
                'label' => HomeLayouts::SECTION_LABELS[$key] ?? $key,
                'visible' => ! empty($row['visible']),
                'order' => (int) ($row['order'] ?? 99),
            ];
        }
        usort($rows, fn ($a, $b) => $a['order'] <=> $b['order']);
        Settings::put('home.sections.' . $layout, $rows, 'home');
        AuditLog::record('home.sections', $request->user()->id, null, null, ['layout' => $layout]);

        return redirect('/admin/homepage#layout-' . $layout)->with('status', 'সেকশনের ক্রম সংরক্ষিত হয়েছে।');
    }

    /** হোমপেজের প্রভাব কার্ডে কোন কোন লাইভ সংখ্যা ও কাস্টম সংখ্যা দেখাবে */
    public function saveMetrics(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'metrics.builtins' => ['nullable', 'array'],
            'metrics.builtins.*.enabled' => ['nullable', 'boolean'],
            'metrics.builtins.*.order' => ['nullable', 'integer', 'min:0', 'max:99'],
            'custom' => ['nullable', 'array', 'max:8'],
            'custom.*.label' => ['nullable', 'string', 'max:80'],
            'custom.*.enabled' => ['nullable', 'boolean'],
            'custom.*.value' => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'custom.*.order' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $builtins = [];
        $incoming = $data['metrics']['builtins'] ?? [];
        foreach (ImpactMetrics::DEFINITIONS as $key => $definition) {
            $row = $incoming[$key] ?? [];
            $builtins[$key] = [
                'enabled' => ! empty($row['enabled']),
                'order' => (int) ($row['order'] ?? 99),
            ];
        }

        $custom = [];
        foreach ($data['custom'] ?? [] as $row) {
            if (! filled($row['label'] ?? null)) {
                continue;
            }
            $custom[] = [
                'label' => trim($row['label']),
                'value' => (int) ($row['value'] ?? 0),
                'enabled' => ! empty($row['enabled']),
                'order' => (int) ($row['order'] ?? 99),
            ];
        }

        Settings::put('home.impact_metrics', ['builtins' => $builtins, 'custom' => $custom], 'home');
        AuditLog::record('home.impact_metrics', $request->user()->id);

        return redirect('/admin/homepage#impact-metrics')->with('status', __t('হোমপেজের পরিসংখ্যান সংরক্ষিত হয়েছে।'));
    }

    /** হিরো/CTA-র লেখা */
    public function saveTexts(Request $request): RedirectResponse
    {
        $keys = [
            'home.impact_badge', 'home.impact_title', 'home.impact_body',
            'home.cta_title', 'home.cta_body', 'home.recommended_note',
            // hibav2 (civic) হিরোর লেখা
            'home.civic.eyebrow', 'home.civic.title', 'home.civic.subtitle',
            'home.civic.body', 'home.civic.cta_title', 'home.civic.cta_body',
        ];

        foreach ($keys as $key) {
            // নতুন ফর্ম texts[home.civic.title] দিয়ে পাঠায়, পুরোনো ফর্ম home_civic_title দিয়ে
            $value = $request->input('texts.' . $key, $request->input(str_replace('.', '_', $key), ''));
            Settings::put($key, (string) $value, 'home');
        }
        AuditLog::record('home.texts', $request->user()->id);

        return redirect('/admin/homepage')->with('status', __t('হোমপেজের লেখা সংরক্ষিত হয়েছে।'));
    }
}
