<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['required', 'regex:/^05\d{8}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.*' => __('اكتب الاسم'),
            'email.unique' => __('هذا الإيميل مسجّل عندنا، سجّل دخول بدل ما تسوي حساب جديد'),
            'email.*' => __('اكتب إيميل صحيح'),
            'phone.*' => __('رقم الجوال لازم يبدأ بـ 05 ويكون ١٠ أرقام'),
            'password.confirmed' => __('كلمتين المرور مو متطابقة'),
            'password.*' => __('كلمة المرور ٨ خانات على الأقل وفيها حروف وأرقام'),
        ]);

        $user = User::create($data);
        $user->sendEmailVerificationNotification();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice');
    }
}
