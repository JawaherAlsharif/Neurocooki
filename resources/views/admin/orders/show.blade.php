@extends('admin.layout', ['title' => __('الطلب :code', ['code' => $order->code]), 'back' => url()->previous() !== url()->current() && str_contains(url()->previous(), '/admin/orders') ? url()->previous() : route('admin.orders.index')])

@section('crumb')
 <a href="{{ route('admin.orders.index') }}" class="hover:underline">{{ __('الطلبات') }}</a> / {{ $order->created_at->format('Y/m/d H:i') }}
@endsection

@section('actions')
 @include('admin._status', ['status' => $order->status])
 <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn-ghost">@include('admin._icon', ['name' => 'print', 'class' => 'size-4']) {{ __('طباعة') }}</a>
@endsection

@section('content')
@php
 $steps = \App\Models\Order::STEPS;
 $idx = $order->isOnHold() ? 0 : array_search($order->status, $steps, true);
 $next = $order->isOnHold() ? 'confirmed' : ($idx !== false && isset($steps[$idx + 1]) ? $steps[$idx + 1] : null);
@endphp

{{-- progress, the next step, and changing the status by hand --}}
<section class="card">
 <div class="flex flex-wrap items-center gap-4">
  <ol class="flex flex-1 items-center gap-2 overflow-x-auto">
   @foreach ($steps as $i => $step)
    <li class="flex items-center gap-2">
     <span @class(['grid size-7 place-items-center rounded-full text-xs font-bold',
       'bg-deep text-paper' => $idx !== false && $i < $idx,
       'bg-orange text-choc ring-4 ring-orange/25' => $idx === $i && ! $order->isOnHold(),
       'bg-red-100 text-red-800 ring-4 ring-red-100' => $idx === $i && $order->isOnHold(),
       'bg-sand/60 text-brown' => $idx === false || $i > $idx])>{{ $idx !== false && $i < $idx ? '✓' : $i + 1 }}</span>
     <span @class(['whitespace-nowrap text-sm', 'font-bold' => $idx === $i, 'text-brown/70' => $idx === false || $i > $idx])>{{ \App\Models\Order::statusLabel($step) }}</span>
     @unless ($loop->last)<span class="h-px w-6 bg-sand"></span>@endunless
    </li>
   @endforeach
  </ol>
  <div class="flex flex-wrap items-center gap-2">
   @if ($next && ! $order->isCancelled())
    <form method="POST" action="{{ route('admin.orders.update', $order) }}">@csrf @method('PATCH')
     <input type="hidden" name="status" value="{{ $next }}">
     <button class="btn-accent">{{ $order->isOnHold() ? __('التحويل صحيح، كمّل الطلب') : __('نقل إلى: :status', ['status' => \App\Models\Order::statusLabel($next)]) }} <span class="flip">←</span></button>
    </form>
   @endif
   @if ($order->status === 'pending')
    <button type="button" class="btn-danger" data-open="holdBox">{{ __('الإيصال فيه مشكلة') }}</button>
   @endif
   @if ($order->isOnHold())
    <form method="POST" action="{{ route('admin.orders.update', $order) }}" data-confirm="{{ __('تلغين الطلب :code؟ يوصل العميل إيميل بالإلغاء.', ['code' => $order->code]) }}" data-confirm-ok="{{ __('نعم، إلغاء') }}">@csrf @method('PATCH')
     <input type="hidden" name="status" value="cancelled">
     <button class="btn-danger">{{ __('إلغاء الطلب') }}</button>
    </form>
   @endif
  </div>
 </div>

 @if ($order->isOnHold())
  <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
   <b>{{ __('الطلب موقوف بسبب الإيصال') }}</b> · {{ $order->held_at?->format('Y/m/d H:i') }}
   <p class="mt-1">{{ __('السبب:') }} {{ $order->holdText(app()->getLocale()) }}</p>
   <p class="mt-1 text-red-800/80">{{ __('وصل العميل إيميل بالسبب وزر يتواصل معك على الواتساب. لما يتضح التحويل، اضغطي «التحويل صحيح، كمّل الطلب» أو ألغي الطلب.') }}</p>
  </div>
 @elseif ($order->isCancelled())
  <p class="mt-3 rounded-xl bg-stone-100 px-3 py-2 text-sm font-semibold text-stone-600">{{ __('هذا الطلب ملغي.') }}@if ($order->hold_reason) {{ __('السبب:') }} {{ $order->holdText(app()->getLocale()) }}@endif</p>
 @endif

 <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 flex flex-wrap items-center gap-2 border-t border-sand pt-4">
  @csrf @method('PATCH')
  <label class="text-sm font-semibold text-brown" for="st">{{ __('تغيير الحالة يدوياً') }}</label>
  <select id="st" name="status" class="input w-auto py-1.5">
   @foreach (\App\Models\Order::STATUSES as $s)
    @continue($s === 'on_hold' && ! $order->isOnHold())
    <option value="{{ $s }}" @selected($order->status === $s)>{{ \App\Models\Order::statusLabel($s) }}</option>
   @endforeach
  </select>
  <button class="btn-ghost py-1.5">{{ __('حفظ') }}</button>
  <span class="hint m-0">{{ __('العميل يشوف الحالة الجديدة في صفحة تتبع طلبه.') }}</span>
 </form>
</section>

@if ($order->status === 'pending')
<dialog id="holdBox" @if ($errors->hasAny(['hold_reason', 'hold_note'])) data-auto-open @endif class="m-auto w-[min(92vw,460px)] rounded-2xl border-2 border-brown bg-paper p-0 shadow-[0_6px_0_#5a2e22] backdrop:bg-choc/40">
 <form method="POST" action="{{ route('admin.orders.hold', $order) }}" class="space-y-4 p-6">
  @csrf
  <h2 class="text-lg font-bold">{{ __('وش المشكلة في الإيصال؟') }}</h2>
  <p class="text-sm text-brown">{{ __('الطلب يتوقف، ويوصل العميل إيميل بالسبب وزر يتواصل معك على الواتساب. الطلب ما ينلغي.') }}</p>
  <div class="space-y-2">
   @foreach (\App\Models\Order::HOLD_REASONS as $r)
    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-sand bg-white/60 px-3 py-2.5 text-sm font-semibold has-[:checked]:border-deep has-[:checked]:bg-peach/30">
     <input type="radio" name="hold_reason" value="{{ $r }}" @checked(old('hold_reason') === $r) required class="accent-deep">
     {{ $r === 'other' ? __('سبب ثاني') : \App\Models\Order::holdReasonLabel($r, 'ar') }}
    </label>
   @endforeach
  </div>
  <div>
   <label class="label" for="holdNote">{{ __('ملاحظة للعميل') }} <span class="font-normal text-brown/70">{{ __('(اختياري، ولازم لو اخترتي سبب ثاني)') }}</span></label>
   <textarea id="holdNote" name="hold_note" rows="2" maxlength="300" class="input" placeholder="{{ __('مثلاً: المبلغ الواصل ٨٠ ر.س والمجموع ٩٩ ر.س') }}">{{ old('hold_note') }}</textarea>
  </div>
  <div class="flex gap-2">
   <button class="btn-danger flex-1" data-busy="{{ __('جاري الإيقاف…') }}">{{ __('أوقف الطلب وأرسل السبب') }}</button>
   <button type="button" class="btn-ghost flex-1" data-close>{{ __('تراجع') }}</button>
  </div>
 </form>
</dialog>
@endif

<div class="mt-6 grid gap-6 lg:grid-cols-3">
 <div class="space-y-6 lg:col-span-2">
  <section class="card p-0">
   <h2 class="card-title px-5 pt-5">{{ __('الأصناف') }}</h2>
   <table class="table">
    <thead><tr><th>{{ __('الصنف') }}</th><th>{{ __('الكمية') }}</th><th>{{ __('سعر الحبة') }}</th><th class="text-end">{{ __('المجموع') }}</th></tr></thead>
    <tbody>
    @foreach ($order->itemGroups() as $group)
     @foreach ($group as $item)
     <tr @class(['text-sm text-brown [&>td]:pt-0' => ! $loop->first])><td @class(['font-semibold' => $loop->first, 'ps-8' => ! $loop->first])>@unless ($loop->first)+ @endunless{{ $item->name }} @if ($item->size)<span class="text-brown">· {{ $item->size }}</span>@endif @if ($item->note)<span class="mt-1 block w-fit rounded-lg bg-peach/40 px-2 py-0.5 text-sm">«{{ $item->note }}»</span>@endif</td><td>{{ $item->quantity }}</td><td>{{ $item->unit_price }} {{ __('ر.س') }}</td><td class="text-end font-bold">{{ $item->subtotal() }} {{ __('ر.س') }}</td></tr>
     @endforeach
    @endforeach
    </tbody>
    <tfoot><tr class="bg-sand/30"><td colspan="3" class="px-4 py-3 font-bold">{{ __('المجموع (بدون التوصيل)') }}</td><td class="px-4 py-3 text-end text-lg font-bold">{{ $order->total }} {{ __('ر.س') }}</td></tr></tfoot>
   </table>
  </section>

  <section class="card">
   <h2 class="card-title">{{ __('إيصال التحويل') }}</h2>
   @if (str_ends_with(strtolower($order->receipt_path), '.pdf'))
    <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank" class="btn-ghost">{{ __('افتح ملف PDF') }}</a>
   @else
    <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank"><img src="{{ route('admin.orders.receipt', $order) }}" alt="{{ __('إيصال الطلب') }} {{ $order->code }}" class="max-h-96 rounded-xl border border-sand"></a>
   @endif
  </section>
 </div>

 <div class="space-y-6">
  <section class="card text-sm">
   <h2 class="card-title">{{ __('العميل والتوصيل') }}</h2>
   <dl class="space-y-3">
    <div><dt class="text-xs text-brown">{{ __('الاسم') }}</dt><dd class="font-semibold">{{ $order->name }}</dd></div>
    @if ($order->user)<div><dt class="text-xs text-brown">{{ __('الحساب') }}</dt><dd class="font-semibold" dir="ltr">{{ $order->user->email }}</dd></div>@endif
    <div><dt class="text-xs text-brown">{{ __('الجوال') }}</dt><dd class="font-semibold" dir="ltr"><a class="underline" href="https://wa.me/966{{ substr($order->phone, 1) }}" target="_blank" rel="noopener">{{ $order->phone }}</a></dd></div>
    <div><dt class="text-xs text-brown">{{ __('تاريخ التوصيل') }}</dt><dd class="font-semibold">{{ $order->delivery_date->locale(app()->getLocale())->translatedFormat('l') }} {{ $order->delivery_date->format('Y/m/d') }}</dd></div>
    <div><dt class="text-xs text-brown">{{ __('العنوان') }}</dt><dd class="font-semibold">{{ $order->district }} · {{ $order->address }}</dd></div>
    @if ($order->notes)<div><dt class="text-xs text-brown">{{ __('ملاحظات') }}</dt><dd class="rounded-lg bg-peach/30 p-2">{{ $order->notes }}</dd></div>@endif
    <div><dt class="text-xs text-brown">{{ __('لغة الطلب') }}</dt><dd>{{ $order->locale === 'en' ? 'English' : __('عربي') }}</dd></div>
   </dl>
  </section>

 </div>
</div>
@endsection
