<section class="about" id="about">
 <div class="wrap">
  <span class="tag">{{ __('من نحن') }}</span>
  <div class="ahead"><h2 class="h2">{{ __('من دفتر عالمة أحياء… لبوكسك') }}</h2><div class="nmix"><span class="a">Neuro</span><b>+</b><span class="b">Cookie</span></div></div>
  <div class="abg">
   <div class="who"><img src="{{ asset('images/lab/sci-crop.svg') }}" alt="{{ __('مؤسسة نيروكوكي كما في رسمة البوكس') }}"></div>
   <div><div class="facts"><div class="fact"><b>{{ __('١٢') }}</b><span>{{ __('عيّنة') }}</span></div><div class="fact"><b>{{ __('٦+') }}</b><span>{{ __('مشاركة') }}</span></div><div class="fact"><b>{{ __('١٠٠+') }}</b><span>{{ __('حبة للرعاية') }}</span></div></div>
   <div class="notebook"><span class="rings" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span><span class="pn">P. 01</span>
    <p>{{ \App\Models\Setting::t('about_p1') }}</p>
    @if (\App\Models\Setting::t('about_p2'))<p>{{ \App\Models\Setting::t('about_p2') }}</p>@endif
    @if (\App\Models\Setting::t('about_quote'))<p class="q">{{ \App\Models\Setting::t('about_quote') }}</p>@endif
   </div>
   <div class="aboutNote"><div class="nc"><img class="mas" src="{{ asset('images/brand/m-sparkle.png') }}" alt="{{ __('نيروكوكي يلمع') }}">{{ __('وبيني وبينكم… أنا أحلى شي طلع من هالفكرة 😏🍪') }}<small>— {{ __('نيروكوكي') }}</small></div></div></div>
  </div>
 </div>
</section>
<svg class="drip" style="fill:var(--paper)" aria-hidden="true"><use href="#dripTop"/></svg>
