@extends('layouts.account', ['title' => __('تفعيل الحساب')])

@section('content')
<a class="acBack acHome" href="{{ route('home') }}">{{ __('رجوع للمتجر') }}</a>
<div class="acAuth card">
 <img class="acMascot" src="{{ asset('images/brand/m-sparkle.png') }}" alt="">
 <span class="en">VERIFY EMAIL</span>
 <h1>{{ __('باقي خطوة وحدة') }}</h1>
 <p class="sub">{{ __('أرسلنا رمز من ٦ أرقام على') }} <b dir="ltr">{{ auth()->user()->email }}</b></p>
 @include('auth._errors')
 <form method="POST" action="{{ route('verification.verify') }}" novalidate>
  @csrf
  <label class="fld"><span>{{ __('رمز التحقق') }}</span><input class="acCode" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" dir="ltr" required autofocus></label>
  <button class="btn acFull" type="submit" data-busy="{{ __('جاري التحقق…') }}">{{ __('فعّل الحساب') }}</button>
 </form>
 <form method="POST" action="{{ route('verification.send') }}" class="acSwitch">
  @csrf {{ __('ما وصلك؟ شيّك على الرسائل غير المرغوبة، أو') }} <button class="acLink" type="submit">{{ __('أرسل رمز جديد') }}</button>
 </form>
 @if (\App\Support\Demo::enabled() && session('demo_code'))
  <p class="acDev">{{ __('نسخة عرض: الإيميلات ما تنرسل، هذا رمزك:') }} <b class="demoCode" dir="ltr">{{ session('demo_code') }}</b></p>
 @elseif (app()->isLocal() && config('mail.default') === 'log')
  <p class="acDev">{{ __('وضع التطوير: الإيميل ما ينرسل فعلياً، الرمز تلقاه في') }} <code dir="ltr">storage/logs/laravel.log</code></p>
 @endif
</div>
@endsection
