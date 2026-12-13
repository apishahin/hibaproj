<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function requestForm()
    {
        return view('auth.forgot-password', ['title' => __t('পাসওয়ার্ড পুনরুদ্ধার — হীবা')]);
    }

    public function sendLink(Request $request)
    {
        $request->validate(['phone_or_email' => ['required', 'string']]);

        $field = filter_var($request->input('phone_or_email'), FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $status = Password::sendResetLink([$field => $request->input('phone_or_email')]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __t('পুনরুদ্ধার নির্দেশনা পাঠানো হয়েছে। ইমেইল/এসএমএস দেখুন।'))
            : back()->withErrors(['phone_or_email' => __t('এই তথ্য দিয়ে কোনো অ্যাকাউন্ট পাওয়া যায়নি।')]);
    }

    public function resetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'title' => __t('নতুন পাসওয়ার্ড — হীবা'),
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __t('পাসওয়ার্ড পরিবর্তন হয়েছে। এখন লগইন করুন।'))
            : back()->withErrors(['email' => __t('টোকেনটির মেয়াদ শেষ বা অবৈধ।')]);
    }
}
