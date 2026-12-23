<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\OnboardingForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OnboardingAnswersController extends Controller
{
    public function edit(User $user)
    {
        $fields = OnboardingForm::customFields();
        $answers = is_array($user->onboarding_data) ? $user->onboarding_data : [];
        $known = array_column($fields, 'key');
        $orphanAnswers = collect($answers)
            ->filter(fn ($value, $key) => is_string($key) && str_starts_with($key, 'cf_') && ! in_array($key, $known, true))
            ->all();

        return view('admin.onboarding-answers', [
            'title' => __t('ব্যক্তিগত onboarding উত্তর — হীবা'),
            'activeNav' => 'admin.users',
            'member' => $user,
            'fields' => $fields,
            'answers' => $answers,
            'orphanAnswers' => $orphanAnswers,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $fields = OnboardingForm::customFields();
        // Admin may repair saved answers even when a field is currently disabled or required.
        $editableFields = array_map(fn ($field) => [...$field, 'enabled' => true, 'required' => false], $fields);
        $rules = OnboardingForm::customRules($editableFields, 'custom_fields', false);
        $rules['custom_fields'] = ['nullable', 'array'];
        $rules['charter_accepted'] = ['nullable', 'boolean'];
        $rules['legacy_answers'] = ['nullable', 'array'];
        $rules['legacy_answers.*'] = ['nullable', 'string', 'max:3000'];

        $data = Validator::make($request->all(), $rules)->validate();
        $existing = is_array($user->onboarding_data) ? $user->onboarding_data : [];
        $answers = OnboardingForm::mergeAnswers($existing, $data['custom_fields'] ?? [], $editableFields);
        $answers['_community_charter_accepted'] = (bool) ($data['charter_accepted'] ?? false);

        $knownKeys = array_column($fields, 'key');
        foreach (($data['legacy_answers'] ?? []) as $key => $value) {
            if (is_string($key) && str_starts_with($key, 'cf_') && ! in_array($key, $knownKeys, true) && array_key_exists($key, $existing)) {
                $answers[$key] = trim((string) ($value ?? ''));
            }
        }

        $user->forceFill(['onboarding_data' => $answers])->save();
        AuditLog::record('user.onboarding_answers_updated', $request->user()->id, User::class, $user->id, [
            'fields' => array_values(array_map(fn ($field) => $field['key'], $fields)),
            'charter_accepted' => $answers['_community_charter_accepted'],
        ]);

        return redirect()->route('admin.users.onboarding-answers.edit', $user)
            ->with('status', __t('ব্যক্তিগত onboarding উত্তর সংরক্ষণ করা হয়েছে।'));
    }
}
