<?php

namespace App\Support;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Admin-managed rules and custom schema for gift listings. */
class GiftListingForm
{
    public const TYPES = OnboardingForm::CUSTOM_TYPES;

    public static function rules(): array
    {
        $saved = Settings::get('listings.form_rules', []);
        $saved = is_array($saved) ? $saved : [];

        return [
            'title_required' => array_key_exists('title_required', $saved) ? OnboardingForm::boolValue($saved['title_required']) : true,
            'title_min' => max(1, min(120, (int) ($saved['title_min'] ?? 4))),
            'description_required' => array_key_exists('description_required', $saved) ? OnboardingForm::boolValue($saved['description_required']) : true,
            'description_min' => max(1, min(3000, (int) ($saved['description_min'] ?? 20))),
        ];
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
            $fields[] = ['key' => $key, 'label' => $label, 'type' => $type, 'enabled' => $enabled, 'required' => $enabled && OnboardingForm::boolValue($row['required'] ?? false), 'options' => $options, 'order' => max(0, (int) ($row['order'] ?? 0))];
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
