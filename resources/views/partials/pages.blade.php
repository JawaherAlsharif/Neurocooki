@foreach ($pages ?? [] as $page)
<div class="page" id="pg-{{ $page->slug }}" role="dialog" aria-modal="true" aria-labelledby="pT-{{ $page->slug }}">
 <div class="pgTop"><div class="wrap"><img src="{{ asset('images/brand/logo.png') }}" alt="{{ __('نيروكوكي') }}"><a class="back" href="#top">← {{ __('رجوع للمتجر') }}</a></div></div>
 <div class="pgBody">
  <div class="pgHead"><img src="{{ asset('images/brand/icon.png') }}" alt=""><div><span class="en">{{ $page->eyebrow }}</span><h1 id="pT-{{ $page->slug }}">{{ $page->t('title') }}</h1></div></div>
  @if ($page->items())
  <div class="card">@if ($page->t('intro'))<h3>{{ $page->t('intro') }}</h3>@endif<ul class="list">
   @foreach ($page->items() as $i => [$title, $details])
   <li><span class="n">{{ ar_num($i + 1) }}</span><div><b>{{ $title }}</b>@if ($details) {{ $page->slug === 'allergens' ? '← ' : '' }}{{ $details }}@endif</div></li>
   @endforeach
  </ul></div>
  @endif
  @if ($page->notes())
  <div class="notes"><h3>{{ $page->t('notes_title') }}</h3><ul>@foreach ($page->notes() as $note)<li>{{ $note }}</li>@endforeach</ul></div>
  @endif
  @if ($page->slug === 'delivery')
  <div class="navBtns"><a class="btn" href="#/ordering">{{ __('طريقة الطلب') }}</a><a class="btn alt" href="#shop">{{ __('شوف العيّنات') }}</a></div>
  @elseif ($page->slug === 'ordering')
  <div class="navBtns"><a class="btn" href="#shop">{{ __('ابدأ طلبك') }}</a><a class="btn alt" href="{{ wa_link() }}" target="_blank" rel="noopener">{{ __('تواصل عبر واتساب') }}</a></div>
  @endif
 </div>
</div>

@endforeach
<div class="page" id="pg-accounts" role="dialog" aria-modal="true" aria-labelledby="cT">
 <div class="pgTop"><div class="wrap"><img src="{{ asset('images/brand/logo.png') }}" alt="{{ __('نيروكوكي') }}"><a class="back" href="#top">← {{ __('رجوع للمتجر') }}</a></div></div>
 <div class="pgBody">
  <div class="pgHead"><img src="{{ asset('images/brand/icon.png') }}" alt=""><div><span class="en">ACCOUNTS</span><h1 id="cT">{{ __('حسابات نيروكوكي') }}</h1></div></div>
  <div class="accts">
   <a class="acct" href="{{ wa_link() }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="#4E7D5E"><path d="M12 2a10 10 0 0 0-8.7 15L2 22l5.1-1.3A10 10 0 1 0 12 2z"/></svg><span>{{ __('واتساب') }}<small dir="ltr">{{ setting('whatsapp') }}</small></span></a>
   <a class="acct" href="https://www.instagram.com/{{ setting('instagram') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="#5A3153" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></svg><span>{{ __('انستقرام') }}<small dir="ltr">{{ '@'.setting('instagram') }}</small></span></a>
   <a class="acct" href="https://www.tiktok.com/{{ '@'.setting('tiktok') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="#3B241C"><path d="M14 3h3a4 4 0 0 0 4 4v3a7 7 0 0 1-4-1.3V15a6 6 0 1 1-6-6v3a3 3 0 1 0 3 3z"/></svg><span>{{ __('تيك توك') }}<small dir="ltr">{{ '@'.setting('tiktok') }}</small></span></a>
   <a class="acct" href="https://x.com/{{ setting('x') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="#3B241C"><path d="M4 3h4l4 6 5-6h3l-6.6 7.7L21 21h-4l-4.4-6.4L7 21H4l7.1-8.2z"/></svg><span>{{ __('إكس') }}<small dir="ltr">{{ '@'.setting('x') }}</small></span></a>
   <a class="acct" href="mailto:{{ setting('email') }}"><svg viewBox="0 0 24 24" fill="none" stroke="#B94A48" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><span>{{ __('الإيميل') }}<small dir="ltr">{{ setting('email') }}</small></span></a>
   <a class="acct" href="https://linktr.ee/{{ setting('linktree') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="#844F3F" stroke-width="2" stroke-linecap="round"><path d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1"/><path d="M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/></svg><span>{{ __('كل الروابط') }}<small dir="ltr">linktr.ee/{{ setting('linktree') }}</small></span></a>
  </div>
  <div class="notes"><h3>{{ __('موثّقين') }}</h3><ul><li>{{ __('وثيقة عمل حر من وزارة الموارد البشرية والتنمية الاجتماعية: صناعة الحلويات والمعجنات (الأسر المنتجة).') }}</li></ul></div>
 </div>
</div>

<button class="toTop" id="toTop" type="button" aria-label="{{ __('رجوع لأعلى الصفحة') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>
