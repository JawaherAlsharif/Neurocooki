<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<title>{{ __('فاتورة') }} {{ $order->code }}</title>
@vite('resources/css/admin.css')
<style>@media print { .no-print { display: none } body { background: #fff } }</style>
</head>
<body class="bg-cream p-6 font-sans text-choc" onload="window.print()">
<div class="mx-auto max-w-2xl rounded-2xl bg-white p-8">
 <div class="flex items-start justify-between">
  <img src="{{ asset('images/brand/logo.png') }}" alt="{{ __('نيروكوكي') }}" class="h-14">
  <div class="text-end text-sm"><p class="font-mono text-xl font-bold" dir="ltr">{{ $order->code }}</p><p class="text-brown">{{ $order->created_at->format('Y/m/d H:i') }}</p></div>
 </div>
 <div class="mt-6 grid grid-cols-2 gap-4 rounded-xl bg-cream p-4 text-sm">
  <div><p class="text-xs text-brown">{{ __('العميل') }}</p><p class="font-bold">{{ $order->name }}</p><p dir="ltr" class="text-end">{{ $order->phone }}</p></div>
  <div><p class="text-xs text-brown">{{ __('التوصيل') }}</p><p class="font-bold">{{ $order->delivery_date->format('Y/m/d') }}</p><p>{{ $order->district }} · {{ $order->address }}</p></div>
 </div>
 <table class="table mt-6">
  <thead><tr><th>{{ __('الصنف') }}</th><th>{{ __('الكمية') }}</th><th>{{ __('السعر') }}</th><th class="text-end">{{ __('المجموع') }}</th></tr></thead>
  <tbody>
  @foreach ($order->itemGroups() as $group)
   @foreach ($group as $item)
   <tr><td @class(['ps-8 text-brown' => ! $loop->first])>@unless ($loop->first)+ @endunless{{ $item->name }} @if ($item->size)({{ $item->size }})@endif @if ($item->note)«{{ $item->note }}»@endif</td><td>{{ $item->quantity }}</td><td>{{ $item->unit_price }}</td><td class="text-end">{{ $item->subtotal() }} {{ __('ر.س') }}</td></tr>
   @endforeach
  @endforeach
  </tbody>
 </table>
 <p class="mt-4 text-end text-lg font-bold">{{ __('المجموع:') }} {{ $order->total }} {{ __('ر.س') }}</p>
 <p class="text-end text-xs text-brown">{{ __('+ رسوم التوصيل حسب الحي') }}</p>
 @if ($order->notes)<p class="mt-4 rounded-lg bg-peach/30 p-3 text-sm">{{ __('ملاحظات:') }} {{ $order->notes }}</p>@endif
 <p class="mt-8 text-center text-xs text-brown">{{ __('شكراً لطلبك من نيروكوكي 🍪') }}{{ setting('instagram') ? ' · @'.setting('instagram') : '' }}</p>
 <button onclick="window.print()" class="no-print btn-primary mx-auto mt-6 flex">{{ __('طباعة') }}</button>
</div>
</body>
</html>
