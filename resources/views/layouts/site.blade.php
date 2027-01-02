<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? __('نيروكوكي · متجر المختبر') }}</title>
<meta name="description" content="{{ __('كوكيز من جدة، بدأت من شغف بالعلم وحب للكوكيز.') }}">
<link rel="icon" href="{{ asset('images/brand/icon.png') }}">
{{-- how the link looks when shared on WhatsApp, X, etc. --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ __('نيروكوكي') }}">
<meta property="og:title" content="{{ $title ?? __('نيروكوكي · متجر المختبر') }}">
<meta property="og:description" content="{{ __('كوكيز من جدة، بدأت من شغف بالعلم وحب للكوكيز.') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('images/brand/og-'.(app()->getLocale() === 'en' ? 'en' : 'ar').'.jpg') }}">
<meta property="og:image:alt" content="{{ __('نيروكوكي: واجهات المتجر ولوحة التحكم على الجوال') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_SA' : 'en_US' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#5A2E22">
@vite(['resources/css/site.css', 'resources/js/site.js'])
@include('partials.analytics')
</head>
<body>
@if (\App\Support\Demo::enabled())
<div class="demoBar" role="note">{{ __('نسخة عرض · البيانات تجريبية ولا يتم تنفيذ أي طلب حقيقي') }}</div>
@endif
@include('partials.sprites')
@include('partials.header')

@if (session('status'))
<div class="flash" role="status">{{ session('status') }}</div>
@endif

<main>
@yield('content')
</main>

@include('partials.footer')
@include('partials.drawer')
@include('partials.checkout')
@include('partials.pages')

<script>
window.NC = @json($frontend);
</script>
</body>
</html>
