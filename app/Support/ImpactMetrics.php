<?php

namespace App\Support;

use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\Story;
use App\Models\User;
use App\Models\Wish;

class ImpactMetrics
{
    public const DEFINITIONS = [
        'handovers' => ['label' => 'সম্পন্ন উপহার হস্তান্তর', 'icon' => 'redeem'],
        'members' => ['label' => 'সক্রিয় সদস্য', 'icon' => 'groups'],
        'hubs' => ['label' => 'সক্রিয় সেফ হাব', 'icon' => 'location_on'],
        'wishes' => ['label' => 'খোলা উইশ', 'icon' => 'volunteer_activism'],
        'stories' => ['label' => 'প্রকাশিত গল্প', 'icon' => 'auto_stories'],
        'moderators' => ['label' => 'মোডারেটর', 'icon' => 'shield_person'],
        'admins' => ['label' => 'অ্যাডমিন', 'icon' => 'admin_panel_settings'],
        'gifts' => ['label' => 'হস্তান্তর হওয়া উপহার', 'icon' => 'inventory_2'],
    ];

    public static function configuration(): array
    {
        $saved = setting('home.impact_metrics');
        if (! is_array($saved)) {
            return [
                'builtins' => [
                    'handovers' => ['enabled' => true, 'order' => 0],
                    'members' => ['enabled' => true, 'order' => 1],
                    'hubs' => ['enabled' => true, 'order' => 2],
                ],
                'custom' => [],
            ];
        }

        return [
            'builtins' => is_array($saved['builtins'] ?? null) ? $saved['builtins'] : [],
            'custom' => is_array($saved['custom'] ?? null) ? $saved['custom'] : [],
        ];
    }

    public static function rows(): array
    {
        $config = self::configuration();
        $countQueries = [
            'handovers' => fn () => Handover::where('status', 'completed')->count(),
            'members' => fn () => User::active()->count(),
            'hubs' => fn () => SafeHub::active()->count(),
            'wishes' => fn () => Wish::where('status', 'open')->count(),
            'stories' => fn () => Story::where('status', 'approved')->count(),
            'moderators' => fn () => User::role('moderator')->active()->count(),
            'admins' => fn () => User::role('super-admin')->active()->count(),
            'gifts' => fn () => Listing::where('status', 'handed_over')->count(),
        ];
        $rows = [];
        foreach (self::DEFINITIONS as $key => $definition) {
            $item = $config['builtins'][$key] ?? [];
            if (! (bool) ($item['enabled'] ?? false)) {
                continue;
            }
            $rows[] = [
                'key' => $key,
                'label' => __t($definition['label']),
                'icon' => $definition['icon'],
                'value' => $countQueries[$key](),
                'order' => (int) ($item['order'] ?? 999),
            ];
        }
        foreach ($config['custom'] as $index => $item) {
            if (! is_array($item) || ! ($item['enabled'] ?? false) || blank($item['label'] ?? null)) {
                continue;
            }
            $rows[] = [
                'key' => 'custom-' . $index,
                'label' => (string) $item['label'],
                'icon' => 'insights',
                'value' => (int) ($item['value'] ?? 0),
                'order' => (int) ($item['order'] ?? 999),
            ];
        }
        usort($rows, fn ($a, $b) => $a['order'] <=> $b['order']);

        return $rows;
    }
}
