<section class="sp" id="sponsor">
 <div class="wrap">
  <span class="tag" style="background:var(--orange);color:var(--deep)">{{ __('باقات الرعاية') }}</span>
  <h2 class="h2">{{ __('كوكيز لفعاليتكم… بطعم يليق بأثر') }}</h2>
  <p class="sub">{{ __('أسعار رعاية مخفّضة عن أسعار المتجر، مقابل التزام الجهة بمتطلبات الرعاية والتسويق.') }} @if ($packages->isNotEmpty()){{ __('الحد الأدنى :n كوكيز.', ['n' => ar_num($packages->first()->min_qty)]) }}@endif</p>
  <div class="pkgs">
   @foreach ($packages as $package)
   <button class="pkc" type="button" data-pkg="{{ $package->id }}">@if ($package->is_featured)<span class="best">{{ __('الأوفر') }}</span>@endif<h3>{{ $package->t('name') }}</h3><span class="rg">{{ $package->min_qty }} – {{ $package->max_qty }} {{ __('كوكيز') }}</span>
    <div class="pr"><div><span>{{ __('كلاسيك') }}</span><b>{{ ar_num($package->price_classic) }}</b> {{ __('ر.س') }}</div><div><span>{{ __('بالحشوات') }}</span><b>{{ ar_num($package->price_filled) }}</b> {{ __('ر.س') }}</div></div>
    <ul>@foreach (lines($package->t('highlights')) as $line)<li>{{ $line }}</li>@endforeach</ul>
    <span class="more">{{ __('التفاصيل والمتطلبات') }} <span>←</span></span>
    <svg class="ck" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="44" fill="{{ $package->color }}" stroke="#6B3C2F" stroke-width="4"/><g fill="#5A2E22" opacity=".8"><circle cx="32" cy="38" r="6"/><circle cx="62" cy="32" r="5"/><circle cx="68" cy="60" r="6"/><circle cx="42" cy="64" r="5"/></g></svg>
   </button>
   @endforeach
   <div class="pkc calcC"><h3>{{ __('وش باقتك؟') }}</h3><span class="small">{{ __('الباقة تنحسب على إجمالي الكوكيز للفعالية') }}</span>
    <div class="in"><label>{{ __('عدد الأيام') }}<input type="number" id="days" min="1" max="7" value="2" inputmode="numeric"></label><label>{{ __('حبة يومياً') }}<input type="number" id="perDay" min="10" step="10" value="100" inputmode="numeric"></label></div>
    <p class="res" id="calcRes" aria-live="polite"></p>
   </div>
  </div>
  <div class="spFoot">
   <div style="display:flex;gap:10px;flex-wrap:wrap"><button class="btn" type="button" data-pkg="q">{{ __('اطلب عرض سعر') }}</button><button class="termsBtn" type="button" data-pkg="t">{{ __('الشروط والأحكام (:n بند)', ['n' => ar_num($termsCount)]) }}</button></div>
  </div>
 </div>
</section>
<svg class="drip" style="fill:var(--plum)" aria-hidden="true"><use href="#dripTop"/></svg>
<div class="mdl" id="mdl" role="dialog" aria-modal="true" aria-labelledby="mdlT"><div class="mdlC" id="mdlC"></div></div>
