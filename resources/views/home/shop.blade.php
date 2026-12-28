<section class="shop" id="shop">
 <div class="wrap">
  <span class="tag">{{ __('العيّنات') }}</span><h2 class="h2">{{ __('شرائح اليوم') }}</h2><p class="sub">{{ __('اضغط على أي شريحة وشوفها تحت المجهر.') }}</p>
  <div class="key" role="group" aria-label="{{ __('مفتاح العيّنات') }}"><span class="k">KEY</span><span id="key"></span></div>
  <div class="slides" id="slides"></div>
  <div class="shopFoot">
   <div class="extras"><b>{{ __('إضافات برج نيرو:') }}</b><span id="ex"></span></div>
   <div class="menuNote"><div class="nc"><img class="mas" src="{{ asset('images/brand/m-chef.png') }}" alt="{{ __('نيروكوكي بقبعة الطباخ') }}">{{ __('لا تحتار… كلنا حلوين. بس أنا الأحلى طبعاً 😌') }}<small>— {{ __('نيروكوكي') }}</small></div></div>
  </div>
  
 </div>
</section>
<div class="scope" id="scope" role="dialog" aria-modal="true" aria-labelledby="sT"><div class="scopeCard" id="scopeCard"></div></div>

<svg class="drip" style="fill:var(--paper);transform:scaleY(-1)" aria-hidden="true"><use href="#dripTop"/></svg>
