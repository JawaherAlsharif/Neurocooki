<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $title ?? __('لوحة التحكم') }} · {{ __('نيروكوكي') }}</title>
<link rel="icon" href="{{ asset('images/brand/icon.png') }}">
@vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-choc antialiased">
@if (\App\Support\Demo::enabled())
<div class="bg-plum px-4 py-1.5 text-center text-xs font-semibold text-paper">{{ __('نسخة عرض · البيانات تجريبية') }}</div>
@endif
@php
 $me = auth()->user();
 $nav = [
  __('الرئيسية') => [
   ['admin.dashboard', __('لوحة المعلومات'), 'dashboard', 'reports', 'admin.dashboard'],
   ['admin.reports', __('التقارير'), 'reports', 'reports', 'admin.reports*'],
  ],
  __('المبيعات') => [
   ['admin.orders.index', __('الطلبات'), 'orders', 'orders', 'admin.orders.*', $navCounts['orders'] ?? 0],
   ['admin.customers.index', __('العملاء'), 'customers', 'customers', 'admin.customers.*'],
  ],
  __('المتجر') => [
   ['admin.products.index', __('المنيو والإضافات'), 'menu', 'menu', 'admin.products.*'],
   ['admin.sponsorships.index', __('طلبات الرعاية'), 'sponsor', 'sponsorships', 'admin.sponsorships.*', $navCounts['sponsorships'] ?? 0],
   ['admin.packages.index', __('باقات الرعاية'), 'packages', 'sponsorships', 'admin.packages.*'],
   ['admin.terms.index', __('الشروط والأحكام'), 'terms', 'sponsorships', 'admin.terms.*'],
  ],
  __('محتوى الموقع') => [
   ['admin.events.index', __('الجدول الدوري'), 'events', 'content', 'admin.events.*'],
   ['admin.reviews.index', __('لوح التجارب'), 'reviews', 'content', 'admin.reviews.*'],
   ['admin.pages.index', __('صفحات السياسات'), 'pages', 'content', 'admin.pages.*'],
  ],
  __('الإدارة') => [
   ['admin.settings.edit', __('إعدادات المتجر'), 'settings', 'settings', 'admin.settings.*'],
   ['admin.team.index', __('الفريق والصلاحيات'), 'team', 'team', 'admin.team.*'],
  ],
 ];
@endphp
<div class="lg:grid lg:grid-cols-[270px_1fr]">
 {{-- sidebar --}}
 <aside id="adminNav" class="max-lg:hidden max-lg:fixed max-lg:inset-0 max-lg:z-40 lg:sticky lg:top-0 lg:h-screen">
  <div class="flex h-full flex-col overflow-y-auto bg-choc px-4 py-5 text-paper max-lg:w-[280px]">
   <div class="flex items-center justify-between px-2">
    <a href="{{ $me->adminHome() }}"><img src="{{ asset('images/brand/logo-light.png') }}" alt="{{ __('نيروكوكي') }}" class="h-11"></a>
    <button type="button" class="rounded-lg p-1 lg:hidden" data-toggle-nav aria-label="{{ __('إغلاق القائمة') }}">✕</button>
   </div>
   <nav class="mt-6 flex-1 space-y-5" aria-label="{{ __('لوحة التحكم') }}">
    @foreach ($nav as $group => $links)
     @php $links = array_filter($links, fn ($l) => $me->canManage($l[3])); @endphp
     @if ($links)
      <div>
       <p class="mb-1.5 px-3 text-[11px] font-bold tracking-wider text-sand/40">{{ $group }}</p>
       @foreach ($links as $l)
        <a href="{{ route($l[0]) }}" @class(['nav-link', 'active' => request()->routeIs($l[4])])>
         @include('admin._icon', ['name' => $l[2]]) <span class="flex-1">{{ $l[1] }}</span>
         @if (($l[5] ?? 0) > 0)<span class="badge bg-orange/90 text-choc">{{ $l[5] }}</span>@endif
        </a>
       @endforeach
      </div>
     @endif
    @endforeach
   </nav>
   <div class="mt-6 rounded-2xl bg-white/5 p-3">
    <div class="flex items-center gap-3">
     <span class="grid size-10 place-items-center rounded-full bg-orange font-bold text-choc">{{ mb_substr($me->name, 0, 1) }}</span>
     <div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">{{ $me->name }}</p><p class="text-xs text-sand/60">{{ $me->isOwner() ? __('صاحبة المتجر') : __('فريق العمل') }}</p></div>
    </div>
    <div class="mt-3 flex gap-2">
     <a href="{{ route('locale', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="flex items-center justify-center rounded-lg bg-white/10 px-3 py-1.5 text-xs font-bold hover:bg-white/15" lang="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}" title="{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}">{{ app()->getLocale() === 'ar' ? 'EN' : 'ع' }}</a>
     <a href="{{ route('home') }}" target="_blank" class="flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-white/10 py-1.5 text-xs font-semibold hover:bg-white/15">@include('admin._icon', ['name' => 'external', 'class' => 'size-4']) {{ __('الموقع') }}</a>
     <form method="POST" action="{{ route('logout') }}" class="flex-1">@csrf<button class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-white/10 py-1.5 text-xs font-semibold hover:bg-white/15">@include('admin._icon', ['name' => 'logout', 'class' => 'size-4']) {{ __('خروج') }}</button></form>
    </div>
   </div>
  </div>
  <div class="absolute inset-0 -z-10 bg-choc/50 lg:hidden" data-toggle-nav></div>
 </aside>

 {{-- page --}}
 <div class="min-w-0">
  <header class="sticky top-0 z-30 border-b border-sand bg-cream/90 backdrop-blur">
   <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-3 sm:flex-nowrap sm:px-8">
    <button type="button" class="rounded-lg border border-sand bg-paper p-2 lg:hidden" data-toggle-nav aria-label="{{ __('القائمة') }}">@include('admin._icon', ['name' => 'menuBars'])</button>
    @isset($back)
     <a href="{{ $back }}" class="grid size-10 shrink-0 place-items-center rounded-xl border border-sand bg-paper text-deep transition hover:border-brown/40 hover:bg-white" aria-label="{{ __('رجوع') }}" title="{{ __('رجوع') }}"><span class="flip grid">@include('admin._icon', ['name' => 'back'])</span></a>
    @endisset
    <div class="min-w-0 flex-1">
     @hasSection('crumb')<p class="text-xs font-semibold text-brown/70">@yield('crumb')</p>@endif
     <h1 class="truncate text-xl font-bold">{{ $title ?? __('لوحة التحكم') }}</h1>
    </div>
    <div class="flex flex-wrap items-center gap-2 max-sm:basis-full max-sm:empty:hidden">@yield('actions')</div>
   </div>
  </header>

  <main class="mx-auto max-w-7xl px-4 py-6 sm:px-8">
   @if (session('demo_link'))
    <div class="mb-5 rounded-xl border border-plum/30 bg-plum/10 px-4 py-3 text-sm">{{ __('نسخة عرض: الإيميلات ما تنرسل، رابط الدعوة:') }} <a class="break-all font-semibold underline" href="{{ session('demo_link') }}" target="_blank">{{ session('demo_link') }}</a></div>
   @endif
   @if (session('status'))
    <div class="mb-5 flex items-center gap-2 rounded-xl border border-mint bg-mint/25 px-4 py-3 text-sm font-semibold text-green-900" role="status">✓ {{ session('status') }}</div>
   @endif
   @if ($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
     <ul class="list-inside list-disc space-y-0.5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
   @endif
   @yield('content')
  </main>
 </div>
</div>
</body>
</html>
