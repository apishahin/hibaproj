<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Support\LoginRedirect;
use App\Support\OnboardingForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        if ($request->user()->onboarding_completed) {
            return redirect()->to(LoginRedirect::destination());
        }

        return view('auth.onboarding', [
            'title' => __t('স্বাগতম — হীবা'),
            'divisions' => Division::orderBy('name_bn')->get(),
            'baseFields' => OnboardingForm::baseFields(),
            'customFields' => OnboardingForm::customFields(),
            'needsName' => (bool) $request->session()->get('onboarding.name_prompt', false),
        ]);
    }

    public function store(Request $request)
    {
        $base = OnboardingForm::baseFields();
        $custom = OnboardingForm::customFields();
        $rules = [];
        $messages = [
            'name.required' => __t('আপনার নাম লিখুন।'),
            'name.min' => __t('নামে অন্তত ২টি অক্ষর দিন।'),
            'name.max' => __t('নাম ৮০ অক্ষরের মধ্যে রাখুন।'),
            'accept_charter.accepted' => __t('কমিউনিটি সনদে সম্মতি দেওয়া আবশ্যক।'),
        ];

        if ($base['name']['enabled']) {
            $rules['name'] = [$base['name']['required'] ? 'required' : 'nullable', 'string', 'min:2', 'max:80'];
        }

        if ($base['location']['enabled']) {
            $required = $base['location']['required'];
            $rules['division_id'] = [$required || $request->filled('district_id') ? 'required' : 'nullable', 'exists:divisions,id'];

            $districtExists = Rule::exists('districts', 'id');
            if ($request->filled('division_id')) {
                $districtExists->where('division_id', $request->input('division_id'));
            }
            $rules['district_id'] = [$required || $request->filled('upazila_id') ? 'required' : 'nullable', $districtExists];

            $upazilaExists = Rule::exists('upazilas', 'id');
            if ($request->filled('district_id')) {
                $upazilaExists->where('district_id', $request->input('district_id'));
            }
            $rules['upazila_id'] = [$request->filled('union_id') ? 'required' : 'nullable', $upazilaExists];

            $unionExists = Rule::exists('unions', 'id');
            if ($request->filled('upazila_id')) {
                $unionExists->where('upazila_id', $request->input('upazila_id'));
            }
            $rules['union_id'] = ['nullable', $unionExists];
        }

        if ($base['preferred_intent']['enabled']) {
            $rules['preferred_intent'] = [
                $base['preferred_intent']['required'] ? 'required' : 'nullable',
                Rule::in(['give', 'receive', 'both']),
            ];
        }
        if ($base['accept_charter']['enabled']) {
            $rules['accept_charter'] = $base['accept_charter']['required']
                ? ['accepted']
                : ['nullable', 'boolean'];
        }

        $rules += OnboardingForm::customRules($custom);
        $data = Validator::make($request->all(), $rules, $messages)->validate();
        $user = $request->user();
        $updates = [
            'onboarding_completed' => true,
            'onboarding_completed_at' => now(),
        ];

        if ($base['name']['enabled'] && filled($data['name'] ?? null)) {
            $updates['name'] = trim($data['name']);
        }
        if ($base['location']['enabled']) {
            foreach (['division_id', 'district_id', 'upazila_id', 'union_id'] as $key) {
                if (array_key_exists($key, $data) && $data[$key] !== null && $data[$key] !== '') {
                    $updates[$key] = $data[$key];
                }
            }
        }
        if ($base['preferred_intent']['enabled'] && filled($data['preferred_intent'] ?? null)) {
            $updates['preferred_intent'] = $data['preferred_intent'];
        }

        $updates['onboarding_data'] = OnboardingForm::mergeAnswers(
            $user->onboarding_data,
            $data['custom_fields'] ?? [],
            $custom,
        );
        if ($base['accept_charter']['enabled']) {
            $updates['onboarding_data']['_community_charter_accepted'] = (bool) ($data['accept_charter'] ?? false);
        }

        $user->update($updates);
        $request->session()->forget('onboarding.name_prompt');

        return redirect()->to(LoginRedirect::destination())
            ->with('status', __t('স্বাগতম! আপনার অ্যাকাউন্ট প্রস্তুত।'));
    }
}
