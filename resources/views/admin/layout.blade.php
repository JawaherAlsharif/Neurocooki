<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $title ?? 'لوحة التحكم' }} · نيروكوكي</title>
<link rel="icon" href="{{ asset('images/brand/icon.png') }}">
@vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-choc antialiased">
@if (\App\Support\Demo::enabled())
<div class="bg-plum px-4 py-1.5 text-center text-xs font-semibold text-paper">نسخة عرض · البيانات تجريبية</div>
@endif
@php
 $me = auth()->user();
 $nav = [
  'الرئيسية' => [
   ['admin.dashboard', 'لوحة المعلومات', 'dashboard', 'reports', 'admin.dashboard'],
   ['admin.reports', 'التقارير', 'reports', 'reports', 'admin.reports*'],
  ],
  'المبيعات' => [
   ['admin.orders.index', 'الطلبات', 'orders', 'orders', 'admin.orders.*', $navCounts['orders'] ?? 0],
   ['admin.customers.index', 'العملاء', 'customers', 'customers', 'admin.customers.*'],
  ],
  'المتجر' => [
   ['admin.products.index', 'المنيو والإضافات', 'menu', 'menu', 'admin.products.*'],
   ['admin.sponsorships.index', 'طلبات الرعاية', 'sponsor', 'sponsorships', 'admin.sponsorships.*', $navCounts['sponsorships'] ?? 0],
   ['admin.packages.index', 'باقات الرعاية', 'packages', 'sponsorships', 'admin.packages.*'],
   ['admin.terms.index', 'الشروط والأحكام', 'terms', 'sponsorships', 'admin.terms.*'],
  ],
  'محتوى الموقع' => [
   ['admin.events.index', 'الجدول الدوري', 'events', 'content', 'admin.events.*'],
   ['admin.reviews.index', 'لوح التجارب', 'reviews', 'content', 'admin.reviews.*'],
   ['admin.pages.index', 'صفحات السياسات', 'pages', 'content', 'admin.pages.*'],
  ],
  'الإدارة' => [
   ['admin.settings.edit', 'إعدادات المتجر', 'settings', 'settings', 'admin.settings.*'],
   ['admin.team.index', 'الفريق والصلاحيات', 'team', 'team', 'admin.team.*'],
  ],
 ];
@endphp
<div class="lg:grid lg:grid-cols-[270px_1fr]">
 {{-- sidebar --}}
 <aside id="adminNav" class="max-lg:hidden max-lg:fixed max-lg:inset-0 max-lg:z-40 lg:sticky lg:top-0 lg:h-screen">
  <div class="flex h-full flex-col overflow-y-auto bg-choc px-4 py-5 text-paper max-lg:w-[280px]">
   <div class="flex items-center justify-between px-2">
    <a href="{{ $me->adminHome() }}"><img src="{{ asset('images/brand/logo-light.png') }}" alt="نيروكوكي" class="h-11"></a>
    <button type="button" class="rounded-lg p-1 lg:hidden" data-toggle-nav aria-label="إغلاق القائمة">✕</button>
   </div>
   <nav class="mt-6 flex-1 space-y-5" aria-label="لوحة التحكم">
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
     <div class="min-w-0 flex-1"><p class="truncate text-sm font-bold">{{ $me->name }}</p><p class="text-xs text-sand/60">{{ $me->isOwner() ? 'صاحبة المتجر' : 'فريق العمل' }}</p></div>
    </div>
    <div class="mt-3 flex gap-2">
     <a href="{{ route('home') }}" target="_blank" class="flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-white/10 py-1.5 text-xs font-semibold hover:bg-white/15">@include('admin._icon', ['name' => 'external', 'class' => 'size-4']) الموقع</a>
     <form method="POST" action="{{ route('logout') }}" class="flex-1">@csrf<button class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-white/10 py-1.5 text-xs font-semibold hover:bg-white/15">@include('admin._icon', ['name' => 'logout', 'class' => 'size-4']) خروج</button></form>
    </div>
   </div>
  </div>
  <div class="absolute inset-0 -z-10 bg-choc/50 lg:hidden" data-toggle-nav></div>
 </aside>

 {{-- page --}}
 <div class="min-w-0">
  <header class="sticky top-0 z-30 border-b border-sand bg-cream/90 backdrop-blur">
   <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-3 px-4 py-3 sm:flex-nowrap sm:px-8">
    <button type="button" class="rounded-lg border border-sand bg-paper p-2 lg:hidden" data-toggle-nav aria-label="القائمة">@include('admin._icon', ['name' => 'menuBars'])</button>
    @isset($back)
     <a href="{{ $back }}" class="grid size-10 shrink-0 place-items-center rounded-xl border border-sand bg-paper text-deep transition hover:border-brown/40 hover:bg-white" aria-label="رجوع" title="رجوع">@include('admin._icon', ['name' => 'back'])</a>
    @endisset
    <div class="min-w-0 flex-1">
     @hasSection('crumb')<p class="text-xs font-semibold text-brown/70">@yield('crumb')</p>@endif
     <h1 class="truncate text-xl font-bold">{{ $title ?? 'لوحة التحكم' }}</h1>
    </div>
    <div class="flex flex-wrap items-center gap-2 max-sm:basis-full max-sm:empty:hidden">@yield('actions')</div>
   </div>
  </header>

  <main class="mx-auto max-w-7xl px-4 py-6 sm:px-8">
   @if (session('demo_link'))
    <div class="mb-5 rounded-xl border border-plum/30 bg-plum/10 px-4 py-3 text-sm">نسخة عرض: الإيميلات ما تنرسل، رابط الدعوة: <a class="break-all font-semibold underline" href="{{ session('demo_link') }}" target="_blank">{{ session('demo_link') }}</a></div>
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
