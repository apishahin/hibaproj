<?php

namespace App\Support;

use Illuminate\Validation\Rule;

/** Shared, server-enforced schema for the member onboarding form. */
class OnboardingForm
{
    public const CUSTOM_TYPES = ['text', 'textarea', 'select', 'checkbox', 'number', 'date'];

    public static function baseFieldDefaults(): array
    {
        return [
            'name' => ['label' => 'আপনার নাম', 'enabled' => true, 'required' => true],
            'location' => ['label' => 'আপনার এলাকা', 'enabled' => true, 'required' => true],
            'preferred_intent' => ['label' => 'আপনি কী করতে চান?', 'enabled' => true, 'required' => true],
            'accept_charter' => ['label' => 'কমিউনিটি সনদে সম্মতি', 'enabled' => true, 'required' => true],
        ];
    }

    /** Fixed fields may be switched off or made optional, but their names/types stay fixed. */
    public static function baseFields(): array
    {
        $defaults = self::baseFieldDefaults();
        $saved = Settings::get('onboarding.base_fields', []);
        $saved = is_array($saved) ? $saved : [];

        foreach ($defaults as $key => &$field) {
            $row = is_array($saved[$key] ?? null) ? $saved[$key] : [];
            $field['enabled'] = array_key_exists('enabled', $row)
                ? self::boolValue($row['enabled'])
                : $field['enabled'];
            $field['required'] = $field['enabled'] && (array_key_exists('required', $row)
                ? self::boolValue($row['required'])
                : $field['required']);
        }
        unset($field);

        return $defaults;
    }

    public static function customFields(): array
    {
        $saved = Settings::get('onboarding.custom_fields', []);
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
            if (! preg_match('/^cf_[a-z0-9]{8,24}$/', $key)
                || ! in_array($type, self::CUSTOM_TYPES, true)
                || $label === '') {
                continue;
            }

            $options = self::cleanOptions($row['options'] ?? []);
            if ($type === 'select' && count($options) < 2) {
                // Invalid old select definitions should not prevent members completing onboarding.
                continue;
            }
            $enabled = self::boolValue($row['enabled'] ?? true);
            $fields[] = [
                'key' => $key,
                'label' => $label,
                'type' => $type,
                'enabled' => $enabled,
                'required' => $enabled && self::boolValue($row['required'] ?? false),
                'options' => $options,
                'order' => max(0, (int) ($row['order'] ?? 0)),
            ];
        }

        usort($fields, fn ($a, $b) => $a['order'] <=> $b['order']);

        return $fields;
    }

    public static function cleanOptions($options): array
    {
        if (is_string($options)) {
            $options = preg_split('/\r\n|\r|\n/', $options) ?: [];
        }
        if (! is_array($options)) {
            return [];
        }

        $clean = [];
        foreach ($options as $option) {
            if (! is_scalar($option)) {
                continue;
            }
            $option = trim((string) $option);
            if ($option !== '' && mb_strlen($option) <= 80) {
                $clean[$option] = $option;
            }
        }

        return array_values($clean);
    }

    /** Build server-side rules. Set enforceRequired=false for edits to existing answers. */
    public static function customRules(array $fields, string $prefix = 'custom_fields', bool $enforceRequired = true): array
    {
        $rules = [];
        foreach ($fields as $field) {
            if (empty($field['enabled'])) {
                continue;
            }
            $required = $enforceRequired && ! empty($field['required']);
            $presence = $required ? ['required'] : ['nullable'];
            $rules[$prefix.'.'.$field['key']] = match ($field['type']) {
                'textarea' => [...$presence, 'string', 'max:3000'],
                'select' => [...$presence, 'string', Rule::in($field['options'])],
                'checkbox' => $required ? ['accepted'] : ['nullable', 'boolean'],
                'number' => [...$presence, 'numeric', 'min:-1000000000', 'max:1000000000'],
                'date' => [...$presence, 'date_format:Y-m-d'],
                default => [...$presence, 'string', 'max:255'],
            };
        }

        return $rules;
    }

    /** Merge enabled answers while preserving values for fields disabled in onboarding settings. */
    public static function mergeAnswers($existing, $input, array $fields): array
    {
        $answers = is_array($existing) ? $existing : [];
        $input = is_array($input) ? $input : [];

        foreach ($fields as $field) {
            if (empty($field['enabled'])) {
                continue;
            }
            $key = $field['key'];
            if ($field['type'] === 'checkbox') {
                $answers[$key] = self::boolValue($input[$key] ?? false);
            } elseif (array_key_exists($key, $input)) {
                $value = $input[$key];
                $answers[$key] = is_string($value) ? trim($value) : $value;
            }
        }

        return $answers;
    }

    public static function boolValue($value): bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
