<footer>
 <svg class="drip" aria-hidden="true"><use href="#dripTop"/></svg>
 <div class="wrap fg">
  <div><img src="{{ asset('images/brand/logo-light.png') }}" alt="{{ __('نيروكوكي') }}" style="height:60px"><p style="margin:12px 0 0">{{ __('كوكيز من جدة، بدأت من شغف بالعلم وحب للكوكيز.') }}<br>{{ __('نوفر توريد للكافيهات ورعاية للفعاليات.') }}</p><p class="small" style="color:var(--sand);margin:8px 0 0">{{ __('وثيقة عمل حر · صناعة الحلويات والمعجنات') }}</p></div>
  <div><h4>{{ __('المتجر') }}</h4><a href="{{ route('home') }}#about">{{ __('من نحن') }}</a><a href="{{ route('home') }}#shop">{{ __('العيّنات') }}</a><a href="{{ route('home') }}#sponsor">{{ __('الرعايات') }}</a><a href="{{ route('home') }}#reviews">{{ __('تجاربكم') }}</a></div>
  <div><h4>{{ __('معلومات الطلب') }}</h4><a href="{{ route('home') }}#/ordering">{{ __('طريقة الطلب') }}</a><a href="{{ route('home') }}#/delivery">{{ __('سياسة التوصيل') }}</a><a href="{{ route('home') }}#/allergens">{{ __('مسببات الحساسية') }}</a><a href="{{ route('home') }}#sponsor">{{ __('شروط الرعاية') }}</a></div>
  <div><h4>{{ __('تابعنا') }}</h4><div class="soc">
   <a href="{{ wa_link() }}" target="_blank" rel="noopener" aria-label="{{ __('واتساب') }}"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.7 15L2 22l5.1-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.4 1.8 2.2 1.2 1.1 2.2 1.4 2.5 1.6.3.1.5.1.7-.1l.8-1c.2-.3.4-.2.7-.1l1.9.9c.3.1.5.2.5.3.1.1.1.7-.1 1.3z"/></svg></a>
   <a href="https://www.instagram.com/{{ setting('instagram') }}" target="_blank" rel="noopener" aria-label="{{ __('انستقرام') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/></svg></a>
   <a href="https://www.tiktok.com/{{ '@'.setting('tiktok') }}" target="_blank" rel="noopener" aria-label="{{ __('تيك توك') }}"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 3h3a4 4 0 0 0 4 4v3a7 7 0 0 1-4-1.3V15a6 6 0 1 1-6-6v3a3 3 0 1 0 3 3z"/></svg></a>
   <a href="https://x.com/{{ setting('x') }}" target="_blank" rel="noopener" aria-label="{{ __('إكس') }}"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 3h4l4 6 5-6h3l-6.6 7.7L21 21h-4l-4.4-6.4L7 21H4l7.1-8.2z"/></svg></a>
   <a href="mailto:{{ setting('email') }}" aria-label="{{ __('الإيميل') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></a>
  </div></div>
 </div>
 <div class="wrap"><div class="copy"><span>MADE WITH LOVE</span><span style="color:var(--orange)">@Neurocooki · JED, KSA</span></div></div>
</footer>

<div id="scrim"></div>
