<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex">
<title>{{ $title ?? __('حسابي') }} · {{ __('نيروكوكي') }}</title>
<link rel="icon" href="{{ asset('images/brand/icon.png') }}">
@vite(['resources/css/site.css', 'resources/js/account.js'])
@include('partials.analytics')
</head>
<body class="acPage">
@if (\App\Support\Demo::enabled())
<div class="demoBar" role="note">{{ __('نسخة عرض · البيانات تجريبية ولا يتم تنفيذ أي طلب حقيقي') }}</div>
@endif
@include('partials.sprites')
@include('partials.header', ['cart' => false])

<main class="wrap acWrap">
 @if (session('status'))
  <div class="acFlash" role="status">{{ session('status') }}</div>
 @endif

 @hasSection('nav')
  <div class="acGrid">
   <aside class="acSide card">
    <div class="acHi"><img src="{{ asset('images/brand/m-wave.png') }}" alt=""><div><small>{{ __('أهلاً') }}</small><b>{{ auth()->user()->name }}</b></div></div>
    <nav aria-label="{{ __('حسابي') }}">
     <a href="{{ route('account.orders') }}" @class(['on' => request()->routeIs('account.orders*')])>{{ __('طلباتي') }}</a>
     <a href="{{ route('account.addresses') }}" @class(['on' => request()->routeIs('account.addresses*')])>{{ __('عناويني') }}</a>
     <a href="{{ route('account.profile') }}" @class(['on' => request()->routeIs('account.profile')])>{{ __('بياناتي') }}</a>
    </nav>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="acOut" type="submit">{{ __('تسجيل خروج') }}</button></form>
   </aside>
   <section class="acMain">@yield('content')</section>
  </div>
 @else
  @yield('content')
 @endif
</main>

@include('partials.footer')
</body>
</html>
