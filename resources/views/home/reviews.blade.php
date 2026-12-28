<section class="rvw" id="reviews">
 <svg class="deco" style="right:2%;top:30%;width:90px;opacity:.5"><use href="#neuron"/></svg>
 <div class="wrap">
  <span class="tag">{{ __('نتائج التجارب') }}</span><h2 class="h2">{{ __('لوح تجاربكم') }}</h2>
  <p class="sub">{{ __('صوركم مع نيروكوكي ورسايلكم لنا، مدبّسة على لوح المختبر.') }}</p>
  <div class="board" id="board">
   @foreach ($reviews as $review)
    @if ($review->type === 'photo')
    <figure class="shot" tabindex="0" style="margin:0"><span class="pin"></span><img class="ph" src="{{ asset($review->image) }}" alt="{{ $review->t('body') }}" loading="lazy"><figcaption>{{ $review->t('body') }}</figcaption></figure>
    @else
    <div class="msg" tabindex="0" style="background:{{ $review->color ?: '#FFE07A' }}"><span class="pin"></span>{{ $review->t('body') }}@if ($review->t('source'))<small>— {{ $review->t('source') }}</small>@endif</div>
    @endif
   @endforeach
  </div>
  <div class="rvFoot">
   <a class="btn alt" href="https://www.instagram.com/{{ setting('instagram') }}" target="_blank" rel="noopener">{{ __('صوّر حبتك ومنشنّا @neurocooki') }}</a>
   <div class="nc"><img class="mas" src="{{ asset('images/brand/m-cheer.png') }}" alt="{{ __('نيروكوكي فرحان') }}">{{ __('هالو، أنا الحلا اللي كنت تستناني… بس قبل أول لقمة، صوّرني!') }}<small>— {{ __('نيروكوكي') }}</small></div>
  </div>
 </div>
</section>
