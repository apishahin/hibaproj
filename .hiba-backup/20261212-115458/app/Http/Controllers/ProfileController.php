<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('member.profile', [
            'title' => 'প্রোফাইল সেটিংস — হীবা',
            'heading' => 'প্রোফাইল ও অ্যাকাউন্ট',
            'subheading' => 'আপনার তথ্য ও গোপনীয়তা',
            'divisions' => Division::orderBy('name_bn')->get(),
            'districts' => District::orderBy('name_bn')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'show_phone' => ['nullable', 'boolean'],
        ]);

        $user->update($data + ['show_phone' => $request->boolean('show_phone')]);

        return back()->with('status', 'প্রোফাইল হালনাগাদ হয়েছে।');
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

        return back()->with('status', 'পাসওয়ার্ড সেভ হয়েছে — এখন ইমেইল/মোবাইল ও পাসওয়ার্ড দিয়ে লগইন করতে পারবেন।');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।']);
        }

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('status', 'পাসওয়ার্ড পরিবর্তন হয়েছে।');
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
        ], [], ['confirm' => 'নিশ্চিতকরণ', 'password' => 'পাসওয়ার্ড', 'phone_confirm' => 'মোবাইল নম্বর']);

        // চলমান হস্তান্তর থাকলে আগে সেটা শেষ করতে হবে
        $active = \App\Models\Handover::where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->whereIn('status', ['pending_acceptance', 'scheduled', 'in_progress'])
            ->count();

        if ($active > 0) {
            return back()->withErrors([
                'account' => 'আপনার '.\App\Support\Locale::number($active).'টি হস্তান্তর এখনো চলমান — সেগুলো শেষ বা বাতিল করার পর অ্যাকাউন্ট মুছুন।',
            ]);
        }

        // পাসওয়ার্ড আছে কি না — needsPassword() দেখে (OTP/Google সদস্যের ক্ষেত্রে false)
        if (! $user->needsPassword()) {
            if (blank($data['password'] ?? null) || ! Hash::check($data['password'], $user->password)) {
                return back()->withErrors(['password' => 'পাসওয়ার্ড সঠিক নয় — অ্যাকাউন্ট মোছা হয়নি।']);
            }
        } elseif (blank($data['phone_confirm'] ?? null) || preg_replace('/\D/', '', $data['phone_confirm']) !== preg_replace('/\D/', '', (string) $user->phone)) {
            // পাসওয়ার্ড নেই — মোবাইল নম্বর মিলিয়ে নিশ্চিত হই
            return back()->withErrors(['phone_confirm' => 'নিশ্চিত করতে আপনার নিজের মোবাইল নম্বরটি লিখুন।']);
        }

        $id = $user->id;

        \Illuminate\Support\Facades\DB::transaction(function () use ($user) {
            // নিজের উপহারগুলো সরিয়ে নিই (অন্যের হাতে থাকা জিনিস আটকে না থাকে)
            $user->listings()->whereNotIn('status', ['handed_over'])->update(['status' => 'withdrawn']);

            $user->tokens()->delete();
            $user->notifications()->delete();
            $user->savedListings()->detach();

            $user->forceFill([
                'name' => 'মুছে ফেলা অ্যাকাউন্ট',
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
                'suspend_reason' => 'ব্যবহারকারী নিজে অ্যাকাউন্ট মুছে ফেলেছেন',
                'show_phone' => false,
                'is_verified' => false,
            ])->save();

            $user->syncRoles([]);
        });

        \App\Models\AuditLog::record('account.deleted', $id, null, null, ['self' => true]);

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'আপনার অ্যাকাউন্ট মুছে ফেলা হয়েছে। আবার কখনো ফিরতে চাইলে নতুন করে যোগ দিতে পারবেন — ধন্যবাদ।');
    }
}
