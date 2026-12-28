@extends('layouts.account', ['title' => __('حساب جديد')])

@section('content')
<a class="acBack acHome" href="{{ route('home') }}">{{ __('رجوع للمتجر') }}</a>
<div class="acAuth card">
 <img class="acMascot" src="{{ asset('images/brand/m-cheer.png') }}" alt="">
 <span class="en">NEW ACCOUNT</span>
 <h1>{{ __('انضم لمختبر نيروكوكي') }}</h1>
 <p class="sub">{{ __('حساب واحد تطلب منه وتتابع طلباتك وتحفظ عناوينك.') }}</p>
 @include('auth._errors')
 <form method="POST" action="{{ route('register') }}" novalidate>
  @csrf
  <label class="fld"><span>{{ __('الاسم') }}</span><input name="name" value="{{ old('name') }}" autocomplete="name" required autofocus></label>
  <label class="fld"><span>{{ __('الإيميل') }}</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" dir="ltr" required><small>{{ __('بنرسل لك عليه رمز التحقق.') }}</small></label>
  <label class="fld"><span>{{ __('رقم الجوال') }}</span><input name="phone" type="tel" value="{{ old('phone') }}" inputmode="tel" autocomplete="tel" dir="ltr" placeholder="05xxxxxxxx" required></label>
  <label class="fld"><span>{{ __('كلمة المرور') }}</span><input name="password" type="password" autocomplete="new-password" dir="ltr" required><small>{{ __('٨ خانات على الأقل، فيها حروف وأرقام.') }}</small></label>
  <label class="fld"><span>{{ __('تأكيد كلمة المرور') }}</span><input name="password_confirmation" type="password" autocomplete="new-password" dir="ltr" required></label>
  <button class="btn acFull" type="submit" data-busy="{{ __('جاري إنشاء الحساب…') }}">{{ __('سوّ الحساب') }}</button>
 </form>
 <p class="acSwitch">{{ __('عندك حساب؟') }} <a href="{{ route('login') }}">{{ __('سجّل دخول') }}</a></p>
</div>
@endsection
