<header><div class="wrap hd">
 <a href="{{ route('home') }}#top" id="homeLogo" aria-label="{{ __('نيروكوكي، الرئيسية') }}"><img src="{{ asset('images/brand/logo.png') }}" alt="{{ __('نيروكوكي NEUROCOOKI') }}"></a>
 <nav aria-label="{{ __('القائمة') }}"><a href="{{ route('home') }}#about">{{ __('من نحن') }}</a><a href="{{ route('home') }}#shop">{{ __('العيّنات') }}</a><a href="{{ route('home') }}#how">{{ __('كيف نسويها') }}</a><a href="{{ route('home') }}#events">{{ __('مشاركاتنا') }}</a><a href="{{ route('home') }}#sponsor">{{ __('الرعايات') }}</a><a href="{{ route('home') }}#reviews">{{ __('تجاربكم') }}</a></nav>
 <div class="end">
  @if (app()->getLocale() === 'ar')
  <a class="ic" href="{{ route('locale', 'en') }}" aria-label="Switch to English" lang="en" style="font:700 14px 'Space Grotesk';color:var(--brown);text-decoration:none">EN</a>
  @else
  <a class="ic" href="{{ route('locale', 'ar') }}" aria-label="النسخة العربية" lang="ar" style="font:700 17px 'IBM Plex Sans Arabic';color:var(--brown);text-decoration:none">ع</a>
  @endif
  @auth
   @php($toPanel = auth()->user()->is_admin)
   {{-- the team goes to the admin panel, customers to their account --}}
   <a class="ic" href="{{ $toPanel ? route('admin.home') : route('account.orders') }}" aria-label="{{ $toPanel ? __('لوحة التحكم') : __('حسابي') }}" title="{{ $toPanel ? __('لوحة التحكم') : __('حسابي') }}"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#5A2E22" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4.5-6 8-6s7 2 8 6"/></svg></a>
  @else
   <a class="ic acLogin" href="{{ route('login') }}">{{ __('دخول') }}</a>
  @endauth
  @if ($cart ?? true)
  <button class="ic" id="cartBtn" type="button" aria-label="{{ __('السلة') }}"><svg width="24" height="24" viewBox="0 0 52 46" aria-hidden="true"><path d="M4 16 L26 4 L48 16 L48 40 L4 40Z" fill="#E7A35A" stroke="#5A2E22" stroke-width="3.5" stroke-linejoin="round"/></svg><b id="cnt">0</b></button>
  @endif
 </div>
</div></header>
