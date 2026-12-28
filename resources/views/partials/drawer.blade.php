<aside id="drawer" role="dialog" aria-label="{{ __('سلتك') }}" aria-modal="true">
 <div class="dh"><h3>{{ __('بوكسك') }}</h3><button class="ic" type="button" id="closeD" aria-label="{{ __('إغلاق السلة') }}">✕</button></div>
 <div id="lines"></div>
 <div class="df"><div class="tot"><span>{{ __('المجموع') }}</span><span id="sum">0 {{ __('ر.س') }}</span></div><span style="font-size:14px;color:var(--brown)">{{ __('التوصيل يُحسب حسب الحي') }}</span><button class="btn" type="button" id="checkout">{{ __('إتمام الطلب') }}</button><span id="msg" class="small"></span></div>
</aside>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
