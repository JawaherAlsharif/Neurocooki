@extends('emails.layout')

@section('body')
 <h2 style="margin:18px 0 6px">{{ __('أهلاً :name', ['name' => $user->name]) }}</h2>
 <p>{{ __('وصلنا طلب لتغيير كلمة المرور. اضغط الزر واختر كلمة جديدة:') }}</p>
 <p style="margin:22px 0"><a href="{{ $url }}" style="background:#E7A35A;color:#3B241C;border:2px solid #5A2E22;border-radius:12px;padding:12px 26px;font-weight:700;text-decoration:none">{{ __('تغيير كلمة المرور') }}</a></p>
 <p style="font-size:14px">{{ __('الرابط صالح لمدة ساعة. إذا ما طلبت التغيير تجاهل الرسالة.') }}</p>
@endsection
