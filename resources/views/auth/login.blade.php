@extends('layouts.account', ['title' => __('تسجيل الدخول')])

@section('content')
<a class="acBack acHome" href="{{ route('home') }}">{{ __('رجوع للمتجر') }}</a>
<div class="acAuth card">
 <img class="acMascot" src="{{ asset('images/brand/m-wave.png') }}" alt="">
 <span class="en">SIGN IN</span>
 <h1>{{ __('أهلاً من جديد') }}</h1>
 <p class="sub">{{ __('سجّل دخولك عشان تكمل طلبك وتتابع طلباتك.') }}</p>
 @if (\App\Support\Demo::enabled())
  <div class="demoBox">
   <b>{{ __('لتجربة الموقع استخدم أحد الحسابين:') }}</b>
   <dl class="demoAcc">
    <div><dt>{{ __('عميل') }}</dt><dd dir="ltr">{{ config('demo.customer.email') }}</dd><dd dir="ltr">{{ config('demo.customer.password') }}</dd></div>
    <div><dt>{{ __('صاحبة المتجر') }}</dt><dd dir="ltr">{{ config('demo.admin.email') }}</dd><dd dir="ltr">{{ config('demo.admin.password') }}</dd></div>
   </dl>
   <small>{{ __('بعدها يطلع لك رمز الدخول على الشاشة.') }}</small>
  </div>
 @endif
 @include('auth._errors')
 <form method="POST" action="{{ route('login') }}" novalidate>
  @csrf
  <label class="fld"><span>{{ __('الإيميل') }}</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" dir="ltr" required autofocus></label>
  <label class="fld"><span>{{ __('كلمة المرور') }}</span><input name="password" type="password" autocomplete="current-password" dir="ltr" required></label>
  <div class="acRow">
   <label class="acCheck"><input type="checkbox" name="remember" value="1"> {{ __('تذكرني') }}</label>
   <a href="{{ route('password.request') }}">{{ __('نسيت كلمة المرور؟') }}</a>
  </div>
  <button class="btn acFull" type="submit" data-busy="{{ __('جاري الدخول…') }}">{{ __('دخول') }}</button>
 </form>
 <p class="acSwitch">{{ __('ما عندك حساب؟') }} <a href="{{ route('register') }}">{{ __('سوّ حساب جديد') }}</a></p>
</div>
@endsection
