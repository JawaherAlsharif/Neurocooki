@extends('emails.layout')

@section('body')
 <h2 style="margin:18px 0 6px">أهلاً {{ $user->name }}</h2>
 <p>{{ $owner->name }} أضافك لفريق نيروكوكي في لوحة التحكم.</p>
 <p>اختر كلمة مرور لحسابك وبعدها تقدر تدخل:</p>
 <p style="margin:22px 0"><a href="{{ $url }}" style="background:#E7A35A;color:#3B241C;border:2px solid #5A2E22;border-radius:12px;padding:12px 26px;font-weight:700;text-decoration:none">اختر كلمة المرور</a></p>
 <p style="font-size:14px">الرابط صالح لمدة ساعة. إذا انتهى اطلب رابط جديد من صفحة "نسيت كلمة المرور".</p>
@endsection
