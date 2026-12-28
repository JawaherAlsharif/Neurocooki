<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<body style="margin:0;background:#F4EAE0;font-family:Tahoma,Arial,sans-serif;color:#3B241C">
 <div style="max-width:480px;margin:24px auto;background:#FFF8EE;border:2px solid #5A2E22;border-radius:18px;padding:28px;text-align:center">
  <img src="{{ asset('images/brand/logo.png') }}" alt="NeuroCookie" width="150">
  @yield('body')
  <p style="font-size:12px;color:#844F3F;margin-top:28px">{{ __('نيروكوكي · جدة') }}</p>
 </div>
</body>
</html>
