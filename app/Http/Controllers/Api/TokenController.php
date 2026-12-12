<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/** সদস্য নিজের API টোকেন তৈরি ও বাতিল করেন — অ্যাডমিন সেটিংসে চালু থাকলে */
class TokenController extends Controller
{
    public const ABILITIES = [
        'profile:read', 'listings:read', 'listings:write',
        'wishes:read', 'handovers:read', 'donations:read',
    ];

    public function index(Request $request)
    {
        abort_unless(setting_bool('features.api', true), 404);

        return view('member.api-tokens', [
            'title' => __t('API টোকেন — হীবা'),
            'heading' => __t('API টোকেন'),
            'subheading' => __t('অন্য অ্যাপ বা স্ক্রিপ্ট থেকে হীবার ডেটা ব্যবহার করতে টোকেন তৈরি করুন'),
            'tokens' => $request->user()->tokens()->latest()->get(),
            'abilities' => self::ABILITIES,
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(setting_bool('features.api', true), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'abilities' => ['nullable', 'array'],
            'abilities.*' => ['string', 'in:'.implode(',', self::ABILITIES)],
            'password' => ['required', 'string'],
        ], [
            'password.required' => __t('নিরাপত্তার জন্য পাসওয়ার্ড দিন।'),
        ]);

        // সংবেদনশীল কাজ — পাসওয়ার্ড ছাড়া টোকেন ইস্যু হবে না
        if (! Hash::check($data['password'], $request->user()->password)) {
            throw ValidationException::withMessages(['password' => __t('পাসওয়ার্ডটি সঠিক নয়।')]);
        }

        $abilities = $data['abilities'] ?? ['profile:read'];
        $token = $request->user()->createToken($data['name'], $abilities);

        AuditLog::record('api.token.created', $request->user()->id, null, null, [
            'name' => $data['name'], 'abilities' => $abilities,
        ]);

        return back()
            ->with('status', __t('টোকেন তৈরি হয়েছে — এটি আর কখনো দেখানো হবে না, এখনই কপি করুন।'))
            ->with('plain_token', $token->plainTextToken);
    }

    public function destroy(Request $request, int $token)
    {
        abort_unless(setting_bool('features.api', true), 404);

        $deleted = $request->user()->tokens()->whereKey($token)->delete();
        abort_unless($deleted, 404);

        AuditLog::record('api.token.revoked', $request->user()->id, null, $token);

        return back()->with('status', __t('টোকেনটি বাতিল করা হয়েছে।'));
    }
}
