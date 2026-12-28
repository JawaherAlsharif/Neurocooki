<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('auth.forgot');
    }

    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']], ['email.*' => __('اكتب إيميل صحيح')]);

        Password::sendResetLink($request->only('email'));

        // same answer whether the email exists or not
        return back()->with('status', __('إذا الإيميل مسجّل عندنا بيوصلك رابط لتغيير كلمة المرور'));
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        if (Demo::isDemoAccount($request->input('email'))) {
            return back()->withErrors(['email' => __('هذا حساب تجريبي مشترك، ما ينفع تغيير كلمة مروره')]);
        }

        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'password.confirmed' => __('كلمتين المرور مو متطابقة'),
            'password.*' => __('كلمة المرور ٨ خانات على الأقل وفيها حروف وأرقام'),
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => __('الرابط انتهت صلاحيته، اطلب رابط جديد')]);
        }

        return redirect()->route('login')->with('status', __('تم تغيير كلمة المرور، سجّل دخولك'));
    }
}
