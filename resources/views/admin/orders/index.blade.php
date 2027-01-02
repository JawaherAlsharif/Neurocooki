@extends('admin.layout', ['title' => __('الطلبات')])

@section('actions')
 <a class="btn-ghost" href="{{ route('admin.reports.export', ['type' => 'orders', 'period' => 'year']) }}">@include('admin._icon', ['name' => 'download', 'class' => 'size-4']) {{ __('تصدير') }}</a>
@endsection

@section('content')
<div class="flex flex-wrap gap-2">
 <a href="{{ route('admin.orders.index', array_filter(['q' => $search, 'delivery' => $delivery, 'sort' => $sort === 'newest' ? null : $sort])) }}" @class(['badge px-3 py-1.5 text-sm', 'bg-deep text-paper' => ! $status, 'bg-paper border border-sand text-deep' => $status])>{{ __('الكل') }} <span class="opacity-70">{{ $counts->sum() }}</span></a>
 @foreach (\App\Models\Order::STATUSES as $s)
  <a href="{{ route('admin.orders.index', array_filter(['status' => $s, 'q' => $search, 'delivery' => $delivery, 'sort' => $sort === 'newest' ? null : $sort])) }}" @class(['badge px-3 py-1.5 text-sm', 'bg-deep text-paper' => $status === $s, 'bg-paper border border-sand text-deep' => $status !== $s])>{{ \App\Models\Order::statusLabel($s) }} <span class="opacity-70">{{ $counts[$s] ?? 0 }}</span></a>
 @endforeach
</div>

<form method="GET" class="mt-4 flex flex-wrap items-end gap-3">
 @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
 <label class="min-w-56 flex-1"><span class="label">{{ __('بحث') }}</span>
  <span class="relative block"><span class="absolute inset-y-0 start-3 grid place-items-center text-brown/50">@include('admin._icon', ['name' => 'search', 'class' => 'size-4'])</span>
  <input name="q" value="{{ $search }}" placeholder="{{ __('رقم الطلب، الاسم أو الجوال') }}" class="input ps-9"></span></label>
 <label><span class="label">{{ __('تاريخ التوصيل') }}</span><input type="date" name="delivery" value="{{ $delivery }}" class="input"></label>
 <label><span class="label">{{ __('الترتيب') }}</span>
  <select name="sort" class="input" onchange="this.form.submit()">
   @foreach (\App\Support\OrderSort::OPTIONS as $key => $label)
    <option value="{{ $key }}" @selected($sort === $key)>{{ __($label) }}</option>
   @endforeach
  </select></label>
 <button class="btn-primary">{{ __('تطبيق') }}</button>
 @if ($search || $delivery || $sort !== 'newest')<a href="{{ route('admin.orders.index', array_filter(['status' => $status])) }}" class="btn-ghost">{{ __('مسح') }}</a>@endif
</form>

<div class="card mt-5 overflow-x-auto p-0">
 <table class="table table-cards">
  <thead><tr><th>{{ __('رقم الطلب') }}</th><th>{{ __('العميل') }}</th><th>{{ __('الحي') }}</th><th>{{ __('التوصيل') }}</th><th>{{ __('الأصناف') }}</th><th>{{ __('المجموع') }}</th><th>{{ __('الحالة') }}</th><th></th></tr></thead>
  <tbody>
  @forelse ($orders as $order)
   <tr class="hover:bg-cream/60">
    <td class="card-head"><div><a class="whitespace-nowrap font-mono font-bold hover:underline" dir="ltr" href="{{ route('admin.orders.show', $order) }}">{{ $order->code }}</a><div class="whitespace-nowrap text-xs text-brown/70">{{ $order->created_at->diffForHumans() }}</div></div><span class="md:hidden">@include('admin._status', ['status' => $order->status])</span></td>
    <td data-label="{{ __('العميل') }}"><div><span class="font-semibold">{{ $order->name }}</span><div class="text-xs text-brown" dir="ltr">{{ $order->phone }}</div></div></td>
    <td data-label="{{ __('الحي') }}">{{ $order->district }}</td>
    <td data-label="{{ __('التوصيل') }}" class="whitespace-nowrap"><span>{{ $order->delivery_date->format('Y/m/d') }}@if ($order->delivery_date->isToday())<span class="badge ms-1 bg-orange/30 text-deep">{{ __('اليوم') }}</span>@endif</span></td>
    <td data-label="{{ __('الأصناف') }}">{{ $order->items_count }}</td>
    <td data-label="{{ __('المجموع') }}" class="whitespace-nowrap font-bold">{{ $order->total }} {{ __('ر.س') }}</td>
    <td class="max-md:!hidden">@include('admin._status', ['status' => $order->status])</td>
    <td class="card-foot"><a href="{{ route('admin.orders.show', $order) }}" class="btn-ghost py-1">{{ __('فتح') }}</a></td>
   </tr>
  @empty
   <tr><td colspan="8" class="py-14 text-center text-brown/70">{{ __('ما في طلبات تطابق البحث.') }}</td></tr>
  @endforelse
  </tbody>
 </table>
</div>
<div class="mt-4">{{ $orders->links('admin._pager') }}</div>
@endsection
