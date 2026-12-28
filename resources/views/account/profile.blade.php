@extends('layouts.account', ['title' => __('بياناتي')])

@section('nav', true)

@section('content')
<div class="acHead"><div><span class="en">PROFILE</span><h1>{{ __('بياناتي') }}</h1></div></div>
@include('auth._errors')

<section class="card">
 <h3>{{ __('معلوماتك') }}</h3>
 <form method="POST" action="{{ route('account.profile.update') }}">
  @csrf @method('PUT')
  <div class="acFields">
   <label class="fld"><span>{{ __('الاسم') }}</span><input name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required></label>
   <label class="fld"><span>{{ __('رقم الجوال') }}</span><input name="phone" type="tel" value="{{ old('phone', $user->phone) }}" dir="ltr" inputmode="tel" placeholder="05xxxxxxxx" required></label>
  </div>
  <label class="fld"><span>{{ __('الإيميل') }}</span><input name="email" type="email" value="{{ old('email', $user->email) }}" dir="ltr" required><small>{{ __('لو غيرته بنرسل رمز تحقق للإيميل الجديد.') }}</small></label>
  <button class="btn" type="submit" style="margin-top:14px">{{ __('احفظ') }}</button>
 </form>
</section>

<section class="card">
 <h3>{{ __('كلمة المرور') }}</h3>
 <form method="POST" action="{{ route('account.password') }}">
  @csrf @method('PUT')
  <label class="fld"><span>{{ __('كلمة المرور الحالية') }}</span><input name="current_password" type="password" autocomplete="current-password" dir="ltr" required></label>
  <div class="acFields">
   <label class="fld"><span>{{ __('كلمة المرور الجديدة') }}</span><input name="password" type="password" autocomplete="new-password" dir="ltr" required></label>
   <label class="fld"><span>{{ __('تأكيد كلمة المرور') }}</span><input name="password_confirmation" type="password" autocomplete="new-password" dir="ltr" required></label>
  </div>
  <button class="btn alt" type="submit" style="margin-top:14px">{{ __('غيّر كلمة المرور') }}</button>
 </form>
</section>
@endsection
