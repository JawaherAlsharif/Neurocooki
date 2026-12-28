@extends('layouts.account', ['title' => __('طلباتي')])

@section('nav', true)

@section('content')
<div class="acHead"><div><span class="en">MY ORDERS</span><h1>{{ __('طلباتي') }}</h1></div><a class="btn" href="{{ route('home') }}#shop">{{ __('اطلب الحين') }}</a></div>

@if ($hasOrders)
<form method="GET" class="acFilter card">
 <label class="fld"><span>{{ __('رقم الطلب') }}</span><input name="q" value="{{ $search }}" placeholder="NC-XXXXX" dir="ltr"></label>
 <label class="fld"><span>{{ __('الحالة') }}</span>
  <select name="status" onchange="this.form.submit()">
   <option value="">{{ __('كل الطلبات') }}</option>
   @foreach (\App\Models\Order::STATUSES as $s)
    <option value="{{ $s }}" @selected($status === $s)>{{ \App\Models\Order::statusLabel($s) }}</option>
   @endforeach
  </select></label>
 <label class="fld"><span>{{ __('الترتيب') }}</span>
  <select name="sort" onchange="this.form.submit()">
   @foreach (\App\Support\OrderSort::labels() as $key => $label)
    <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
   @endforeach
  </select></label>
 <div class="acFilterBtns"><button class="btn" type="submit">{{ __('بحث') }}</button>@if ($search || $status || $sort !== 'newest')<a class="acLink" href="{{ route('account.orders') }}">{{ __('مسح') }}</a>@endif</div>
</form>
@endif

@forelse ($orders as $order)
 <article class="acOrder card">
  <div class="acOrderTop">
   <div><small>{{ __('رقم الطلب') }}</small><b class="ordNo" dir="ltr">{{ $order->code }}</b></div>
   <div><small>{{ __('التوصيل') }}</small><b>{{ $order->delivery_date->format('Y/m/d') }}</b></div>
   <div><small>{{ __('المجموع') }}</small><b>{{ $order->total }} {{ __('ر.س') }}</b></div>
   <span @class(['acBadge', 'is-'.$order->status])>{{ \App\Models\Order::statusLabel($order->status) }}</span>
  </div>
  @unless ($order->isCancelled())
   <div class="acBar" role="img" aria-label="{{ \App\Models\Order::statusLabel($order->status) }}"><i style="--p: {{ $order->stepIndex() / (count(\App\Models\Order::STEPS) - 1) }}"></i></div>
  @endunless
  <div class="acOrderBtns">
   <a class="btn alt" href="{{ route('account.orders.show', $order) }}">{{ __('تتبع الطلب') }}</a>
   <button class="btn alt" type="button" data-reorder="{{ route('account.orders.reorder', $order) }}" data-checkout="{{ route('checkout') }}">{{ __('اطلبه مرة ثانية') }}</button>
  </div>
 </article>
@empty
 <div class="acEmpty card">
  <img src="{{ asset('images/brand/m-chef.png') }}" alt="">
  <h2>{{ $hasOrders ? __('ما فيه طلبات تطابق البحث') : __('ما عندك طلبات لسا') }}</h2>
  <p class="sub">{{ __('العيّنات تنتظرك في المختبر.') }}</p>
  <a class="btn" href="{{ route('home') }}#shop">{{ __('شوف المنيو') }}</a>
 </div>
@endforelse

{{ $orders->links('account.pager') }}
@endsection
