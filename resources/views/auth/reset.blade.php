@extends('layouts.account', ['title' => __('كلمة مرور جديدة')])

@section('content')
<a class="acBack acHome" href="{{ route('home') }}">{{ __('رجوع للمتجر') }}</a>
<div class="acAuth card">
 <img class="acMascot" src="{{ asset('images/brand/m-chef.png') }}" alt="">
 <span class="en">NEW PASSWORD</span>
 <h1>{{ __('اختر كلمة مرور جديدة') }}</h1>
 @include('auth._errors')
 <form method="POST" action="{{ route('password.update') }}" novalidate>
  @csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <label class="fld"><span>{{ __('الإيميل') }}</span><input name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" dir="ltr" required></label>
  <label class="fld"><span>{{ __('كلمة المرور الجديدة') }}</span><input name="password" type="password" autocomplete="new-password" dir="ltr" required><small>{{ __('٨ خانات على الأقل، فيها حروف وأرقام.') }}</small></label>
  <label class="fld"><span>{{ __('تأكيد كلمة المرور') }}</span><input name="password_confirmation" type="password" autocomplete="new-password" dir="ltr" required></label>
  <button class="btn acFull" type="submit" data-busy="{{ __('جاري الحفظ…') }}">{{ __('احفظ') }}</button>
 </form>
</div>
@endsection
