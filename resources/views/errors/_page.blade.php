{{-- shared look for error pages; keep it free of the database so it works when things break --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $heading }} · {{ __('نيروكوكي') }}</title>
<link rel="icon" href="{{ asset('images/brand/icon.png') }}">
@vite(['resources/css/site.css'])
</head>
<body>
<main class="errPage">
 <div class="errCard card">
  <a href="{{ url('/') }}"><img src="{{ asset('images/brand/logo.png') }}" alt="{{ __('نيروكوكي') }}" width="150"></a>
  <img class="m" src="{{ asset('images/brand/'.($mascot ?? 'm-chef').'.png') }}" alt="">
  <div class="code" dir="ltr">{{ $code }}</div>
  <h1>{{ $heading }}</h1>
  <p>{{ $text }}</p>
  <div class="btns">
   @if (request()->is('admin*'))
    <a class="btn" href="{{ url('/admin') }}">لوحة التحكم</a>
   @else
    <a class="btn" href="{{ url('/') }}">{{ __('رجوع للمتجر') }}</a>
   @endif
   @isset($retry)
    <a class="btn alt" href="{{ url()->current() }}">{{ __('جرّب مرة ثانية') }}</a>
   @endisset
  </div>
 </div>
</main>
</body>
</html>
