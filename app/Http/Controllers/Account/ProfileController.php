<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Support\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (Demo::isDemoAccount($user) && strtolower($request->input('email')) !== strtolower($user->email)) {
            return back()->withErrors(['email' => __('هذا حساب تجريبي مشترك، ما ينفع تغيير إيميله')]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users')->ignore($user)],
            'phone' => ['required', 'regex:/^05\d{8}$/'],
        ], [
            'name.*' => __('اكتب الاسم'),
            'email.unique' => __('هذا الإيميل مستخدم في حساب ثاني'),
            'email.*' => __('اكتب إيميل صحيح'),
            'phone.*' => __('رقم الجوال لازم يبدأ بـ 05 ويكون ١٠ أرقام'),
        ]);

        $user->fill($data);

        // a new email has to be verified again
        $emailChanged = $user->isDirty('email');
        if ($emailChanged) {
            $user->email_verified_at = null;
        }
        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();

            return redirect()->route('verification.notice');
        }

        return back()->with('status', __('تم حفظ بياناتك'));
    }

    public function password(Request $request): RedirectResponse
    {
        if (Demo::isDemoAccount($request->user())) {
            return back()->withErrors(['password' => __('هذا حساب تجريبي مشترك، ما ينفع تغيير كلمة مروره')]);
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.*' => __('كلمة المرور الحالية غلط'),
            'password.confirmed' => __('كلمتين المرور مو متطابقة'),
            'password.*' => __('كلمة المرور ٨ خانات على الأقل وفيها حروف وأرقام'),
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return back()->with('status', __('تم تغيير كلمة المرور'));
    }
}
