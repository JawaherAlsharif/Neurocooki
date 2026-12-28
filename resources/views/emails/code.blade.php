@extends('emails.layout')

@section('body')
 <h2 style="margin:18px 0 6px">{{ __('أهلاً :name', ['name' => $user->name]) }}</h2>
 <p>{{ $purpose === 'login' ? __('هذا رمز الدخول لحسابك في نيروكوكي:') : __('هذا رمز التحقق لحسابك في نيروكوكي:') }}</p>
 <p style="font:700 34px monospace;letter-spacing:8px;background:#fff;border:2px dashed #E7A35A;border-radius:12px;padding:12px;margin:16px 0" dir="ltr">{{ $code }}</p>
 <p style="font-size:14px">{{ $purpose === 'login' ? __('الرمز صالح لمدة :min دقيقة. إذا ما حاولت تدخل حسابك غيّر كلمة المرور.', ['min' => \App\Services\VerificationCode::MINUTES]) : __('الرمز صالح لمدة :min دقيقة. إذا ما سجلت عندنا تجاهل الرسالة.', ['min' => \App\Services\VerificationCode::MINUTES]) }}</p>
@endsection
