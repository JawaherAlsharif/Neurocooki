@extends('layouts.account', ['title' => $order->code])

@section('nav', true)

@section('content')
<a class="acBack" href="{{ route('account.orders') }}">{{ __('كل طلباتي') }}</a>
<div class="acHead"><div><span class="en">ORDER</span><h1 dir="ltr" class="ordNo">{{ $order->code }}</h1></div>
 <span @class(['acBadge', 'is-'.$order->status])>{{ \App\Models\Order::statusLabel($order->status) }}</span></div>

<section class="card">
 <h3>{{ __('وين وصل طلبك؟') }}</h3>
 @if ($order->isCancelled())
  <p class="acCancel">{{ __('هذا الطلب ملغي. إذا عندك سؤال كلمنا على واتساب.') }}</p>
 @else
  @if ($order->isOnHold())
   <div class="acHold" role="status">
    <b>{{ __('طلبك موقوف مؤقتاً') }}</b>
    <p>{{ __('راجعنا إيصال التحويل ولقينا مشكلة: :reason', ['reason' => $order->holdText()]) }}</p>
    <p>{{ __('طلبك محفوظ، ما يحتاج تطلب من جديد. تواصل معنا ونكمله لك.') }}</p>
    <a class="btn" href="{{ wa_link(__('مرحباً، بخصوص طلبي :code', ['code' => $order->code])) }}" target="_blank" rel="noopener">{{ __('تواصل معنا على الواتساب') }}</a>
   </div>
  @endif
  <ol class="acTrack">
   @foreach (\App\Models\Order::STEPS as $i => $step)
    <li @class(['done' => $i < $order->stepIndex(), 'now' => $i === $order->stepIndex()])>
     <span class="acDot" aria-hidden="true">{{ $i < $order->stepIndex() ? '✓' : '' }}</span>
     <div><b>{{ \App\Models\Order::statusLabel($step) }}</b>
      <small>{{ match ($step) {
        'pending' => __('نراجع إيصال التحويل'),
        'confirmed' => __('الطلب معتمد ومحجوز ليومك'),
        'baking' => __('العيّنات تتحضر في المختبر'),
        'out_for_delivery' => __('المندوب في الطريق لك'),
        'delivered' => __('بالعافية!'),
      } }}</small></div>
    </li>
   @endforeach
  </ol>
 @endif
</section>

<div class="acTwo">
 <section class="card">
  <h3>{{ __('البوكس') }}</h3>
  @foreach ($order->itemGroups() as $group)
   @foreach ($group as $item)
   <div @class(['acLine', 'acSub' => ! $loop->first])><span>@if ($loop->first){{ $item->quantity }} × @else+ @endif{{ $item->product?->t('name') ?? $item->extra?->t('name') ?? $item->name }}@if ($item->size) <small>· {{ ($item->size_code ? $item->product?->sizeName($item->size_code) : null) ?? $item->size }}</small>@endif @if ($item->note)<small>«{{ $item->note }}»</small>@endif</span><b>{{ $item->subtotal() }} {{ __('ر.س') }}</b></div>
   @endforeach
  @endforeach
  <div class="acLine acTotal"><span>{{ __('المجموع') }}</span><b>{{ $order->total }} {{ __('ر.س') }}</b></div>
  <p class="small">+ {{ __('رسوم التوصيل حسب الحي') }}</p>
 </section>
 <section class="card">
  <h3>{{ __('التوصيل') }}</h3>
  <dl class="acDl">
   <div><dt>{{ __('التاريخ') }}</dt><dd>{{ $order->delivery_date->format('Y/m/d') }}</dd></div>
   <div><dt>{{ __('الاسم') }}</dt><dd>{{ $order->name }}</dd></div>
   <div><dt>{{ __('الجوال') }}</dt><dd dir="ltr">{{ $order->phone }}</dd></div>
   <div><dt>{{ __('العنوان') }}</dt><dd>{{ $order->district }} · {{ $order->address }}</dd></div>
   @if ($order->notes)<div><dt>{{ __('ملاحظات') }}</dt><dd>{{ $order->notes }}</dd></div>@endif
  </dl>
 </section>
</div>

<div class="acOrderBtns">
 <button class="btn" type="button" data-reorder="{{ route('account.orders.reorder', $order) }}" data-checkout="{{ route('checkout') }}">{{ __('اطلبه مرة ثانية') }}</button>
 <a class="btn alt" href="{{ wa_link(__('استفسار عن طلب').' '.$order->code) }}" target="_blank" rel="noopener">{{ __('استفسار على واتساب') }}</a>
</div>
@endsection
