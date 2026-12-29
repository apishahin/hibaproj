<?php

namespace App\Support;

use App\Models\Listing;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Admin-managed rules, presentation and custom schema for gift listings. */
class GiftListingForm
{
    public const TYPES = OnboardingForm::CUSTOM_TYPES;

    /** Built-in gift form fields. Category, condition and handover remain core required fields. */
    public static function fieldDefaults(): array
    {
        return [
            'title' => ['label' => 'উপহারের নাম', 'placeholder' => 'যেমন: কাঠের পড়ার টেবিল ও চেয়ার', 'hint' => '', 'enabled' => true, 'order' => 10],
            'description' => ['label' => 'বিবরণ', 'placeholder' => 'অবস্থা, ব্যবহারের সময়, কোনো মেরামতের প্রয়োজন আছে কি না — বিস্তারিত লিখুন।', 'hint' => '', 'enabled' => true, 'order' => 20],
            'photos' => ['label' => 'ছবি', 'placeholder' => '', 'hint' => 'পরিষ্কার আলোয় তোলা ছবি দিলে তালিকা দ্রুত অনুমোদিত হয়। ছবি না দিলেও তালিকা জমা দেওয়া যাবে।', 'camera_label' => 'ক্যামেরা দিয়ে তুলুন', 'enabled' => true, 'required' => false, 'order' => 30, 'max_count' => 4, 'max_size_kb' => 3072],
            'category' => ['label' => 'বিভাগ', 'placeholder' => 'নির্বাচন করুন', 'hint' => '', 'enabled' => true, 'order' => 40],
            'condition' => ['label' => 'অবস্থা', 'placeholder' => 'নির্বাচন করুন', 'hint' => '', 'enabled' => true, 'order' => 50],
            'handover_modes' => ['label' => 'আপনি কীভাবে দিতে চান?', 'placeholder' => '', 'hint' => 'একাধিক টিক দিতে পারেন — যেটা সুবিধা, সেটাই হবে।', 'enabled' => true, 'order' => 60],
            'person_to_person' => ['label' => 'ব্যক্তি-থেকে-ব্যক্তি হস্তান্তর', 'placeholder' => '', 'hint' => 'দাতা ও গ্রহীতা সরাসরি দেখা করে জিনিস নিতে পারবে।', 'enabled' => true, 'order' => 70],
            'location' => ['label' => 'এলাকা', 'placeholder' => '', 'hint' => 'এলাকা দিলে কাছাকাছি গ্রহীতারা উপহারটি খুঁজে পাবেন।', 'detect_label' => 'আমার এলাকা শনাক্ত করুন', 'detect_busy_label' => 'খুঁজছি…', 'enabled' => true, 'required' => false, 'order' => 80, 'parts' => ['division' => 'বিভাগ', 'district' => 'জেলা', 'upazila' => 'উপজেলা / থানা', 'union' => 'ইউনিয়ন / পৌরসভা / এলাকা']],
            'preferred_hub_id' => ['label' => 'পছন্দের সেফ হাব', 'placeholder' => 'যেকোনো নিকটস্থ হাব', 'hint' => '', 'enabled' => true, 'required' => false, 'order' => 90],
            'address_note' => ['label' => 'অতিরিক্ত নির্দেশনা (ঐচ্ছিক)', 'placeholder' => 'যেমন: ধানমন্ডি লেকের পাশে', 'hint' => '', 'enabled' => true, 'required' => false, 'order' => 100],
            'submit' => ['label' => 'তালিকা জমা দিন', 'placeholder' => '', 'hint' => '', 'enabled' => true, 'order' => 999],
        ];
    }

    public static function fieldSettings(): array
    {
        $saved = Settings::get('listings.form_fields', []);
        $saved = is_array($saved) ? $saved : [];
        $fields = self::fieldDefaults();
        foreach ($fields as $key => &$field) {
            $row = is_array($saved[$key] ?? null) ? $saved[$key] : [];
            foreach (['label', 'placeholder', 'hint'] as $text) {
                if (isset($row[$text]) && is_scalar($row[$text])) {
                    $field[$text] = trim((string) $row[$text]);
                }
            }
            $field['order'] = max(0, min(999, (int) ($row['order'] ?? $field['order'])));
            // The three database-backed/core choices cannot be hidden or made optional.
            $fixed = in_array($key, ['title', 'category', 'condition', 'handover_modes', 'submit'], true);
            $field['enabled'] = $fixed || OnboardingForm::boolValue($row['enabled'] ?? $field['enabled']);
            $requiredConfigurable = in_array($key, ['photos', 'location', 'preferred_hub_id', 'address_note'], true);
            $requiredDefault = $key === 'photos' ? setting_bool('listings.require_photo', false) : ($field['required'] ?? false);
            $field['required'] = $requiredConfigurable && $field['enabled'] && OnboardingForm::boolValue($row['required'] ?? $requiredDefault);
            if ($key === 'photos') {
                $field['max_count'] = max(1, min(4, (int) ($row['max_count'] ?? $field['max_count'])));
                $field['max_size_kb'] = max(100, min(10240, (int) ($row['max_size_kb'] ?? $field['max_size_kb'])));
                $field['camera_label'] = trim((string) ($row['camera_label'] ?? $field['camera_label']));
            }
            if ($key === 'location') {
                $field['detect_label'] = trim((string) ($row['detect_label'] ?? $field['detect_label']));
                $field['detect_busy_label'] = trim((string) ($row['detect_busy_label'] ?? $field['detect_busy_label']));
            }
            if ($key === 'location' && is_array($row['parts'] ?? null)) {
                foreach ($field['parts'] as $part => $defaultLabel) {
                    $candidate = trim((string) ($row['parts'][$part] ?? ''));
                    if ($candidate !== '' && mb_strlen($candidate) <= 80) {
                        $field['parts'][$part] = $candidate;
                    }
                }
            }
        }
        unset($field);

        return $fields;
    }

    public static function rules(): array
    {
        $saved = Settings::get('listings.form_rules', []);
        $saved = is_array($saved) ? $saved : [];

        $titleMax = max(1, min(120, (int) ($saved['title_max'] ?? 120)));
        $descriptionMax = max(1, min(3000, (int) ($saved['description_max'] ?? 3000)));

        return [
            'title_required' => array_key_exists('title_required', $saved) ? OnboardingForm::boolValue($saved['title_required']) : true,
            'title_min' => max(1, min($titleMax, (int) ($saved['title_min'] ?? 4))),
            'title_max' => $titleMax,
            'description_required' => array_key_exists('description_required', $saved) ? OnboardingForm::boolValue($saved['description_required']) : true,
            'description_min' => max(1, min($descriptionMax, (int) ($saved['description_min'] ?? 20))),
            'description_max' => $descriptionMax,
        ];
    }

    public static function conditionOptions(): array
    {
        $saved = Settings::get('listings.condition_options', []);
        $saved = is_array($saved) ? $saved : [];
        $out = [];
        foreach (Listing::CONDITIONS as $key => $defaultLabel) {
            $row = is_array($saved[$key] ?? null) ? $saved[$key] : [];
            $out[$key] = [
                'label' => trim((string) ($row['label'] ?? $defaultLabel)) ?: $defaultLabel,
                'enabled' => OnboardingForm::boolValue($row['enabled'] ?? true),
                'default' => OnboardingForm::boolValue($row['default'] ?? ($key === 'good')),
                'order' => max(0, min(999, (int) ($row['order'] ?? count($out)))),
            ];
        }
        uasort($out, fn ($a, $b) => $a['order'] <=> $b['order']);
        if (! collect($out)->contains(fn ($row) => $row['enabled'])) {
            $first = array_key_first($out);
            $out[$first]['enabled'] = true;
        }
        $defaultKey = collect($out)->search(fn ($row) => $row['enabled'] && $row['default']);
        if ($defaultKey === false) {
            $defaultKey = collect($out)->search(fn ($row) => $row['enabled']);
            if ($defaultKey !== false) $out[$defaultKey]['default'] = true;
        }
        foreach ($out as $key => &$row) {
            $row['default'] = $key === $defaultKey;
        }
        unset($row);

        return $out;
    }

    public static function defaultCondition(): string
    {
        foreach (self::conditionOptions() as $key => $option) {
            if ($option['enabled'] && $option['default']) return $key;
        }

        return 'good';
    }

    public static function handoverOptions(): array
    {
        $saved = Settings::get('listings.handover_options', []);
        $saved = is_array($saved) ? $saved : [];
        $legacyOrder = array_values(array_filter(array_map('trim', explode(',', (string) setting('intent.order', ''))), 'strlen'));
        $out = [];
        foreach (Listing::HANDOVER_OPTIONS as $key => $defaults) {
            $row = is_array($saved[$key] ?? null) ? $saved[$key] : [];
            $order = array_search($key, $legacyOrder, true);
            if ($order === false) $order = array_search($key, array_keys(Listing::HANDOVER_OPTIONS), true);
            $legacyEnabled = match ($key) {
                'safe_hub' => setting_bool('handovers.allow_safe_hub', setting_bool('intent.'.$key, true)),
                'public_landmark' => setting_bool('handovers.allow_custom_public_place', setting_bool('intent.'.$key, true)),
                default => setting_bool('intent.'.$key, true),
            };
            $out[$key] = [
                ...$defaults,
                'label' => trim((string) ($row['label'] ?? $defaults['label'])) ?: $defaults['label'],
                'hint' => trim((string) ($row['hint'] ?? $defaults['hint'])),
                // Legacy and consolidated switches are ANDed until the next save syncs them, so an old disabled method never silently reappears.
                'enabled' => OnboardingForm::boolValue($row['enabled'] ?? $legacyEnabled) && $legacyEnabled,
                'default' => OnboardingForm::boolValue($row['default'] ?? in_array($key, array_filter(array_map('trim', explode(',', (string) setting('intent.defaults', 'safe_hub'))), 'strlen'), true)),
                'order' => max(0, min(999, (int) ($row['order'] ?? $order))),
            ];
        }
        uasort($out, fn ($a, $b) => $a['order'] <=> $b['order']);
        if (! collect($out)->contains(fn ($row) => $row['enabled'])) {
            $first = array_key_first($out);
            $out[$first]['enabled'] = true;
        }
        if (! collect($out)->contains(fn ($row) => $row['enabled'] && $row['default'])) {
            $firstEnabled = collect($out)->search(fn ($row) => $row['enabled']);
            if ($firstEnabled !== false) {
                $out[$firstEnabled]['default'] = true;
            }
        }

        return $out;
    }

    public static function enabledHandoverOptions(): array
    {
        return array_filter(self::handoverOptions(), fn ($row) => $row['enabled']);
    }

    public static function defaultHandoverModes(): array
    {
        $defaults = array_keys(array_filter(self::handoverOptions(), fn ($row) => $row['enabled'] && $row['default']));

        return $defaults ?: [array_key_first(self::enabledHandoverOptions())];
    }

    public static function customFields(): array
    {
        $saved = Settings::get('listings.custom_fields', []);
        if (! is_array($saved)) {
            return [];
        }
        $fields = [];
        foreach ($saved as $row) {
            if (! is_array($row)) {
                continue;
            }
            $key = (string) ($row['key'] ?? '');
            $type = (string) ($row['type'] ?? 'text');
            $label = trim((string) ($row['label'] ?? ''));
            if (! preg_match('/^gf_[a-z0-9]{8,24}$/', $key) || ! in_array($type, self::TYPES, true) || $label === '') {
                continue;
            }
            $options = OnboardingForm::cleanOptions($row['options'] ?? []);
            if ($type === 'select' && count($options) < 2) {
                continue;
            }
            $enabled = OnboardingForm::boolValue($row['enabled'] ?? true);
            $fields[] = [
                'key' => $key, 'label' => $label, 'type' => $type,
                'placeholder' => trim((string) ($row['placeholder'] ?? '')),
                'hint' => trim((string) ($row['hint'] ?? '')),
                'enabled' => $enabled,
                'required' => $enabled && OnboardingForm::boolValue($row['required'] ?? false),
                'options' => $options, 'order' => max(0, (int) ($row['order'] ?? 0)),
            ];
        }
        usort($fields, fn ($a, $b) => $a['order'] <=> $b['order']);

        return $fields;
    }

    public static function customRules(array $fields): array
    {
        $rules = [];
        foreach ($fields as $field) {
            if (empty($field['enabled'])) {
                continue;
            }
            $presence = ! empty($field['required']) ? ['required'] : ['nullable'];
            $rules['custom_fields.'.$field['key']] = match ($field['type']) {
                'textarea' => [...$presence, 'string', 'max:3000'],
                'select' => [...$presence, 'string', Rule::in($field['options'])],
                'checkbox' => ! empty($field['required']) ? ['accepted'] : ['nullable', 'boolean'],
                'number' => [...$presence, 'numeric', 'min:-1000000000', 'max:1000000000'],
                'date' => [...$presence, 'date_format:Y-m-d'],
                default => [...$presence, 'string', 'max:255'],
            };
        }

        return $rules;
    }

    public static function normalizeInput($input, array $fields, $existing = []): array
    {
        $input = is_array($input) ? $input : [];
        $existing = is_array($existing) ? $existing : [];
        $answers = $existing;
        foreach ($fields as $field) {
            if (empty($field['enabled'])) {
                continue;
            }
            $key = $field['key'];
            if ($field['type'] === 'checkbox') {
                $answers[$key] = OnboardingForm::boolValue($input[$key] ?? false);
            } elseif (array_key_exists($key, $input)) {
                $answers[$key] = is_string($input[$key]) ? trim($input[$key]) : $input[$key];
            }
        }

        return $answers;
    }

    public static function newKey(): string
    {
        return 'gf_'.Str::lower(Str::random(12));
    }
}
