<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use App\Services\Media\ImageOptimizer;
use App\Support\OnboardingForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        // v22 — ৪ ধাপের প্রোফাইল: ছবি → তথ্য → এলাকা → গোপনীয়তা
        $step = (int) $request->query('step', 0);
        if ($step < 0 || $step > 3) {
            $step = 0;
        }

        $onboardingFields = OnboardingForm::customFields();
        $answers = is_array($user->onboarding_data) ? $user->onboarding_data : [];
        $knownAnswerKeys = array_column($onboardingFields, 'key');
        $orphanOnboardingAnswers = collect($answers)
            ->filter(fn ($value, $key) => is_string($key) && str_starts_with($key, 'cf_') && ! in_array($key, $knownAnswerKeys, true))
            ->all();

        return view('member.profile', [
            'title' => __t('প্রোফাইল সেটিংস — হীবা'),
            'heading' => __t('প্রোফাইল ও অ্যাকাউন্ট'),
            'subheading' => __t('চার ধাপে আপনার প্রোফাইল গুছিয়ে নিন'),
            'step' => $step,
            'divisions' => Division::orderBy('name_bn')->get(),
            'districts' => District::where('division_id', $user->division_id)->orderBy('name_bn')->get(),
            'allDistricts' => District::orderBy('name_bn')->get(['id', 'name_bn', 'division_id']),
            'upazilas' => $user->district_id
                ? Upazila::where('district_id', $user->district_id)->orderBy('name_bn')->get()
                : collect(),
            'completion' => $this->completion($user),
            'onboardingFields' => $onboardingFields,
            'orphanOnboardingAnswers' => $orphanOnboardingAnswers,
        ]);
    }

    /** প্রোফাইল কতটা পূর্ণ — হেডারে “৮০% সম্পূর্ণ” দেখাতে */
    public function completion($user): array
    {
        $checks = [
            'ছবি' => (bool) $user->avatar_path,
            'নাম' => filled($user->name),
            'মোবাইল' => filled($user->phone),
            'এলাকা' => (bool) $user->district_id,
            'পরিচিতি' => filled($user->bio ?? null),
            'পাসওয়ার্ড' => ! $user->needsPassword(),
        ];

        $done = count(array_filter($checks));

        return ['done' => $done, 'total' => count($checks), 'pct' => (int) round($done / max(1, count($checks)) * 100), 'checks' => $checks];
    }

    /** v22 — প্রোফাইল ছবি আপলোড (নিজে থেকেই ছোট হয়ে সেভ হয়) */
    /** হেডারের সংখ্যা ক্যাশে — প্রতি পাতায় দুইটি কোয়েরি যেন না চলে */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [], ['photo' => __t('ছবি')]);

        $user = $request->user();

        [$path, $thumb] = app(ImageOptimizer::class)->store($request->file('photo'), 'avatars', [
            'max_side' => 600,
            'thumb_side' => 160,
        ]);

        $old = $user->avatar_path;
        $user->forceFill(['avatar_path' => $path])->save();

        if ($old && $old !== $path) {
            \App\Support\Media::store()->delete([$old, preg_replace('/(\.[a-z0-9]+)$/i', '_thumb$1', $old)]);
        }

        return back()->with('status', __t('প্রোফাইল ছবি সেভ হয়েছে।'))
            ->withFragment('step-0');
    }

    /** ছবি সরিয়ে ফেলা — আবার সাধারণ ইউজার আইকন */
    public function destroyPhoto(Request $request)
    {
        $user = $request->user();
        $old = $user->avatar_path;

        if ($old) {
            \App\Support\Media::store()->delete([$old, preg_replace('/(\.[a-z0-9]+)$/i', '_thumb$1', $old)]);
            $user->forceFill(['avatar_path' => null])->save();
        }

        return back()->with('status', __t('ছবি সরানো হয়েছে — এখন সাধারণ আইকন দেখাবে।'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $rules = [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'district_id' => ['nullable', Rule::exists('districts', 'id')->where('division_id', $request->input('division_id'))],
            'upazila_id' => ['nullable', Rule::exists('upazilas', 'id')->where('district_id', $request->input('district_id'))],
            'union_id' => ['nullable', Rule::exists('unions', 'id')->where('upazila_id', $request->input('upazila_id'))],
            'bio' => ['nullable', 'string', 'max:280'],
            'show_phone' => ['nullable', 'boolean'],
        ];
        $onboardingFields = OnboardingForm::customFields();
        if ($request->has('custom_fields')) {
            $rules['custom_fields'] = ['nullable', 'array'];
            $editableFields = array_map(fn ($field) => [...$field, 'enabled' => true, 'required' => false], $onboardingFields);
            $rules += OnboardingForm::customRules($editableFields, 'custom_fields', false);
        }
        if ($request->has('legacy_answers')) {
            $rules['legacy_answers'] = ['nullable', 'array'];
            $rules['legacy_answers.*'] = ['nullable', 'string', 'max:3000'];
        }
        $data = $request->validate($rules, [], [
            'name' => __t('নাম'),
            'phone' => __t('মোবাইল নম্বর'),
            'bio' => __t('পরিচিতি'),
        ]);

        // শুধু গোপনীয়তার ধাপ থেকে পাঠালেই ফোন দেখানোর অনুমতি বদলাবে
        // (নাহলে নাম বদলাতে গেলেই অনুমতি চুপচাপ বন্ধ হয়ে যেত)
        if ($request->has('privacy_step')) {
            $data['show_phone'] = $request->boolean('show_phone');
        }

        $customAnswers = $data['custom_fields'] ?? null;
        $legacyAnswers = $data['legacy_answers'] ?? [];
        unset($data['custom_fields'], $data['legacy_answers']);
        $user->update($data);
        if (is_array($customAnswers) || is_array($legacyAnswers)) {
            $editableFields = array_map(fn ($field) => [...$field, 'enabled' => true, 'required' => false], $onboardingFields);
            $answers = OnboardingForm::mergeAnswers($user->onboarding_data, $customAnswers ?? [], $editableFields);
            $knownKeys = array_column($onboardingFields, 'key');
            $existingAnswers = is_array($user->onboarding_data) ? $user->onboarding_data : [];
            foreach ($legacyAnswers as $key => $value) {
                if (is_string($key) && str_starts_with($key, 'cf_') && ! in_array($key, $knownKeys, true) && array_key_exists($key, $existingAnswers)) {
                    $answers[$key] = trim((string) ($value ?? ''));
                }
            }
            $user->forceFill(['onboarding_data' => $answers])->save();
        }

        // কোন ধাপ থেকে সেভ হলো, সেই ধাপেই ফিরে যাই
        $back = (int) $request->input('step', 0);

        return redirect()->to(route('settings.profile', ['step' => max(0, min(3, $back))]))
            ->with('status', __t('প্রোফাইল হালনাগাদ হয়েছে।'));
    }

    /**
     * v17 — OTP/Google দিয়ে ঢোকা সদস্যের কাছে পাসওয়ার্ড থাকে না; সে প্রথমবার
     * "বর্তমান পাসওয়ার্ড" ছাড়াই নিজের পাসওয়ার্ড বসাতে পারে।
     */
    public function setPassword(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->forceFill(['password' => Hash::make($data['password']), 'password_set' => true])->save();

        return back()->with('status', __t('পাসওয়ার্ড সেভ হয়েছে — এখন ইমেইল/মোবাইল ও পাসওয়ার্ড দিয়ে লগইন করতে পারবেন।'));
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return back()->withErrors(['current_password' => __t('বর্তমান পাসওয়ার্ড সঠিক নয়।')]);
        }

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('status', __t('পাসওয়ার্ড পরিবর্তন হয়েছে।'));
    }

    /**
     * v20 — নিজের অ্যাকাউন্ট মুছে ফেলা (ডাটা-সুরক্ষা)।
     *
     * কী হয়:
     *   · নাম/মোবাইল/ইমেইল মুছে যায়, প্রোফাইল 익নিমাস হয় (অ্যাকাউন্ট আর ঢোকা যায় না)
     *   · প্রকাশিত উপহারগুলোও সরিয়ে নেওয়া হয় (পেন্ডিং/রিজার্ভড/অনুমোদিত সব)
     *   · চলমান হস্তান্তর থাকলে আগে সেগুলো শেষ/বাতিল করতে বলা হয় — টাকা/জিনিস আটকে থাকবে না
     *   · সব ঘটনা অডিট লগে থাকে (আইডি ছাড়া ব্যক্তিগত তথ্য নয়)
     *
     * পাসওয়ার্ড থাকলে পাসওয়ার্ড লাগে; শুধু OTP/Google দিয়ে ঢোকা সদস্যের ক্ষেত্রে
     * মোবাইল নম্বরটা টাইপ করে নিশ্চিত করতে হয়।
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'confirm' => ['accepted'],
            'password' => ['nullable', 'string'],
            'phone_confirm' => ['nullable', 'string'],
        ], [], ['confirm' => __t('নিশ্চিতকরণ'), 'password' => __t('পাসওয়ার্ড'), 'phone_confirm' => __t('মোবাইল নম্বর')]);

        // চলমান হস্তান্তর থাকলে আগে সেটা শেষ করতে হবে
        $active = \App\Models\Handover::where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->whereIn('status', ['pending_acceptance', 'scheduled', 'in_progress'])
            ->count();

        if ($active > 0) {
            return back()->withErrors([
                'account' => __t('আপনার ').\App\Support\Locale::number($active).__t('টি হস্তান্তর এখনো চলমান — সেগুলো শেষ বা বাতিল করার পর অ্যাকাউন্ট মুছুন।'),
            ]);
        }

        // পাসওয়ার্ড আছে কি না — needsPassword() দেখে (OTP/Google সদস্যের ক্ষেত্রে false)
        if (! $user->needsPassword()) {
            if (blank($data['password'] ?? null) || ! Hash::check($data['password'], $user->password)) {
                return back()->withErrors(['password' => __t('পাসওয়ার্ড সঠিক নয় — অ্যাকাউন্ট মোছা হয়নি।')]);
            }
        } elseif (blank($data['phone_confirm'] ?? null) || preg_replace('/\D/', '', $data['phone_confirm']) !== preg_replace('/\D/', '', (string) $user->phone)) {
            // পাসওয়ার্ড নেই — মোবাইল নম্বর মিলিয়ে নিশ্চিত হই
            return back()->withErrors(['phone_confirm' => __t('নিশ্চিত করতে আপনার নিজের মোবাইল নম্বরটি লিখুন।')]);
        }

        $id = $user->id;

        \Illuminate\Support\Facades\DB::transaction(function () use ($user) {
            // নিজের উপহারগুলো সরিয়ে নিই (অন্যের হাতে থাকা জিনিস আটকে না থাকে)
            $user->listings()->whereNotIn('status', ['handed_over'])->update(['status' => 'withdrawn']);

            $user->tokens()->delete();
            $user->notifications()->delete();
            $user->savedListings()->detach();

            $user->forceFill([
                'name' => __t('মুছে ফেলা অ্যাকাউন্ট'),
                'phone' => null,
                'email' => null,
                // password কলাম NOT NULL — অনুমান-অসম্ভব র‍্যান্ডম হ্যাশ বসাই (লগইন অসম্ভব)
                'password' => Hash::make(\Illuminate\Support\Str::random(40)),
                'avatar_path' => null,
                'bio' => null,
                'lat' => null,
                'lng' => null,
                'remember_token' => null,
                // users.status enum-এ active/suspended-ই আছে — তাই suspended + তথ্য মুছে ফেলা = কার্যত মুছে ফেলা
                'status' => 'suspended',
                'account_deleted_at' => now(),
                'suspend_reason' => __t('ব্যবহারকারী নিজে অ্যাকাউন্ট মুছে ফেলেছেন'),
                'show_phone' => false,
                'is_verified' => false,
            ])->save();

            $user->syncRoles([]);
        });

        \App\Models\AuditLog::record('account.deleted', $id, null, null, ['self' => true]);

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', __t('আপনার অ্যাকাউন্ট মুছে ফেলা হয়েছে। আবার কখনো ফিরতে চাইলে নতুন করে যোগ দিতে পারবেন — ধন্যবাদ।'));
    }
}
