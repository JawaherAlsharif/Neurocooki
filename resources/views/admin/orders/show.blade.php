@extends('admin.layout', ['title' => 'الطلب '.$order->code, 'back' => url()->previous() !== url()->current() && str_contains(url()->previous(), '/admin/orders') ? url()->previous() : route('admin.orders.index')])

@section('crumb')
 <a href="{{ route('admin.orders.index') }}" class="hover:underline">الطلبات</a> / {{ $order->created_at->format('Y/m/d H:i') }}
@endsection

@section('actions')
 @include('admin._status', ['status' => $order->status])
 <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn-ghost">@include('admin._icon', ['name' => 'print', 'class' => 'size-4']) طباعة</a>
@endsection

@section('content')
@php
 $steps = \App\Models\Order::STEPS;
 $idx = array_search($order->status, $steps, true);
 $next = $idx !== false && isset($steps[$idx + 1]) ? $steps[$idx + 1] : null;
@endphp

{{-- progress + one click to move forward --}}
<section class="card">
 <div class="flex flex-wrap items-center gap-4">
  <ol class="flex flex-1 items-center gap-2 overflow-x-auto">
   @foreach ($steps as $i => $step)
    <li class="flex items-center gap-2">
     <span @class(['grid size-7 place-items-center rounded-full text-xs font-bold',
       'bg-deep text-paper' => $idx !== false && $i < $idx,
       'bg-orange text-choc ring-4 ring-orange/25' => $idx === $i,
       'bg-sand/60 text-brown' => $idx === false || $i > $idx])>{{ $idx !== false && $i < $idx ? '✓' : $i + 1 }}</span>
     <span @class(['whitespace-nowrap text-sm', 'font-bold' => $idx === $i, 'text-brown/70' => $idx === false || $i > $idx])>{{ \App\Models\Order::statusLabel($step) }}</span>
     @unless ($loop->last)<span class="h-px w-6 bg-sand"></span>@endunless
    </li>
   @endforeach
  </ol>
  @if ($next && ! $order->isCancelled())
   <form method="POST" action="{{ route('admin.orders.update', $order) }}">@csrf @method('PATCH')
    <input type="hidden" name="status" value="{{ $next }}">
    <button class="btn-accent">نقل إلى: {{ \App\Models\Order::statusLabel($next) }} ←</button>
   </form>
  @endif
 </div>
 @if ($order->isCancelled())<p class="mt-3 rounded-xl bg-stone-100 px-3 py-2 text-sm font-semibold text-stone-600">هذا الطلب ملغي.</p>@endif
</section>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
 <div class="space-y-6 lg:col-span-2">
  <section class="card p-0">
   <h2 class="card-title px-5 pt-5">الأصناف</h2>
   <table class="table">
    <thead><tr><th>الصنف</th><th>الكمية</th><th>سعر الحبة</th><th class="text-end">المجموع</th></tr></thead>
    <tbody>
    @foreach ($order->items as $item)
     <tr><td class="font-semibold">{{ $item->name }} @if ($item->size)<span class="text-brown">· {{ $item->size }}</span>@endif</td><td>{{ $item->quantity }}</td><td>{{ $item->unit_price }} ر.س</td><td class="text-end font-bold">{{ $item->subtotal() }} ر.س</td></tr>
    @endforeach
    </tbody>
    <tfoot><tr class="bg-sand/30"><td colspan="3" class="px-4 py-3 font-bold">المجموع (بدون التوصيل)</td><td class="px-4 py-3 text-end text-lg font-bold">{{ $order->total }} ر.س</td></tr></tfoot>
   </table>
  </section>

  <section class="card">
   <h2 class="card-title">إيصال التحويل</h2>
   @if (str_ends_with(strtolower($order->receipt_path), '.pdf'))
    <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank" class="btn-ghost">افتح ملف PDF</a>
   @else
    <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank"><img src="{{ route('admin.orders.receipt', $order) }}" alt="إيصال الطلب {{ $order->code }}" class="max-h-96 rounded-xl border border-sand"></a>
   @endif
  </section>
 </div>

 <div class="space-y-6">
  <section class="card text-sm">
   <h2 class="card-title">العميل والتوصيل</h2>
   <dl class="space-y-3">
    <div><dt class="text-xs text-brown">الاسم</dt><dd class="font-semibold">{{ $order->name }}</dd></div>
    @if ($order->user)<div><dt class="text-xs text-brown">الحساب</dt><dd class="font-semibold" dir="ltr">{{ $order->user->email }}</dd></div>@endif
    <div><dt class="text-xs text-brown">الجوال</dt><dd class="font-semibold" dir="ltr"><a class="underline" href="https://wa.me/966{{ substr($order->phone, 1) }}" target="_blank" rel="noopener">{{ $order->phone }}</a></dd></div>
    <div><dt class="text-xs text-brown">تاريخ التوصيل</dt><dd class="font-semibold">{{ $order->delivery_date->locale('ar')->translatedFormat('l') }} {{ $order->delivery_date->format('Y/m/d') }}</dd></div>
    <div><dt class="text-xs text-brown">العنوان</dt><dd class="font-semibold">{{ $order->district }} · {{ $order->address }}</dd></div>
    @if ($order->notes)<div><dt class="text-xs text-brown">ملاحظات</dt><dd class="rounded-lg bg-peach/30 p-2">{{ $order->notes }}</dd></div>@endif
    <div><dt class="text-xs text-brown">لغة الطلب</dt><dd>{{ $order->locale === 'en' ? 'English' : 'عربي' }}</dd></div>
   </dl>
  </section>

  <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card">
   @csrf @method('PATCH')
   <label class="label" for="st">تغيير الحالة يدوياً</label>
   <select id="st" name="status" class="input">
    @foreach (\App\Models\Order::STATUSES as $s)
     <option value="{{ $s }}" @selected($order->status === $s)>{{ \App\Models\Order::statusLabel($s) }}</option>
    @endforeach
   </select>
   <button class="btn-primary mt-3 w-full">حفظ</button>
   <p class="hint">العميل يشوف الحالة الجديدة في صفحة تتبع طلبه.</p>
  </form>
 </div>
</div>
@endsection
