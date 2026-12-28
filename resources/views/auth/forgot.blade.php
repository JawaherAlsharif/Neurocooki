@extends('layouts.account', ['title' => __('نسيت كلمة المرور')])

@section('content')
<a class="acBack acHome" href="{{ route('home') }}">{{ __('رجوع للمتجر') }}</a>
<div class="acAuth card">
 <img class="acMascot" src="{{ asset('images/brand/m-chef.png') }}" alt="">
 <span class="en">FORGOT PASSWORD</span>
 <h1>{{ __('نسيت كلمة المرور؟') }}</h1>
 <p class="sub">{{ __('اكتب إيميلك ونرسل لك رابط تختار منه كلمة جديدة.') }}</p>
 @include('auth._errors')
 @if (session('status'))<div class="acFlash" role="status">{{ session('status') }}</div>@endif
 @if (session('demo_link'))<p class="acDev">{{ __('نسخة عرض: الإيميلات ما تنرسل، افتح الرابط من هنا:') }} <a href="{{ session('demo_link') }}">{{ __('تغيير كلمة المرور') }}</a></p>@endif
 <form method="POST" action="{{ route('password.email') }}" novalidate>
  @csrf
  <label class="fld"><span>{{ __('الإيميل') }}</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" dir="ltr" required autofocus></label>
  <button class="btn acFull" type="submit" data-busy="{{ __('جاري الإرسال…') }}">{{ __('أرسل الرابط') }}</button>
 </form>
 <p class="acSwitch"><a href="{{ route('login') }}">{{ __('رجوع لتسجيل الدخول') }}</a></p>
</div>
@endsection
