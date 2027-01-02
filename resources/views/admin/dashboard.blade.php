@extends('admin.layout', ['title' => __('لوحة المعلومات')])

@section('crumb', __('أهلاً :name 👋', ['name' => auth()->user()->name]))

@section('actions')
 @include('admin._period')
@endsection

@section('content')
@php
 $statusMeta = [
  'pending' => [__('بانتظار التأكيد'), '#E7A35A'], 'on_hold' => [__('موقوف: الإيصال'), '#B94A48'], 'confirmed' => [__('مؤكد'), '#5B8DB8'], 'baking' => [__('في الفرن'), '#C9733A'],
  'out_for_delivery' => [__('مع المندوب'), '#7A4F86'], 'delivered' => [__('تم التوصيل'), '#6FA382'], 'cancelled' => [__('ملغي'), '#B8ADA6'],
 ];
@endphp

{{-- what needs attention right now --}}
@if ($pending || $newSponsorships)
<div class="mb-6 grid gap-3 sm:grid-cols-2">
 @if ($pending && auth()->user()->canManage('orders'))
  <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="flex items-center gap-3 rounded-2xl border border-orange/40 bg-orange/15 px-4 py-3 hover:bg-orange/25">
   <span class="grid size-10 place-items-center rounded-xl bg-orange text-choc">@include('admin._icon', ['name' => 'orders'])</span>
   <div class="flex-1"><p class="font-bold">{{ trans_choice(':n طلب بانتظار تأكيد التحويل', $pending, ['n' => $pending]) }}</p><p class="text-xs text-brown">{{ __('راجعي الإيصالات وأكدي الطلبات') }}</p></div><span class="flip" aria-hidden="true">←</span>
  </a>
 @endif
 @if ($newSponsorships && auth()->user()->canManage('sponsorships'))
  <a href="{{ route('admin.sponsorships.index') }}" class="flex items-center gap-3 rounded-2xl border border-plum/25 bg-plum/10 px-4 py-3 hover:bg-plum/15">
   <span class="grid size-10 place-items-center rounded-xl bg-plum text-paper">@include('admin._icon', ['name' => 'sponsor'])</span>
   <div class="flex-1"><p class="font-bold">{{ trans_choice(':n طلب رعاية جديد', $newSponsorships, ['n' => $newSponsorships]) }}</p><p class="text-xs text-brown">{{ __('بانتظار التواصل') }}</p></div><span class="flip" aria-hidden="true">←</span>
  </a>
 @endif
</div>
@endif

<p class="mb-3 text-sm text-brown">@if ($period->key === 'custom'){!! __('الأرقام لـ :period، بدون الطلبات الملغية.', ['period' => '<b>'.e($period->label()).'</b>']) !!}@else{!! __('الأرقام لـ :period (:from – :to)، بدون الطلبات الملغية.', ['period' => '<b>'.e($period->label()).'</b>', 'from' => $period->start->format('Y/m/d'), 'to' => $period->end->format('Y/m/d')]) !!}@endif</p>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
 @include('admin._kpi', ['label' => __('المبيعات'), 'kpi' => $kpis['revenue'], 'icon' => 'reports', 'money' => true, 'tone' => 'bg-orange text-choc'])
 @include('admin._kpi', ['label' => __('عدد الطلبات'), 'kpi' => $kpis['orders'], 'icon' => 'orders'])
 @include('admin._kpi', ['label' => __('متوسط قيمة الطلب'), 'kpi' => $kpis['average'], 'icon' => 'packages', 'money' => true])
 @include('admin._kpi', ['label' => __('حبات مباعة'), 'kpi' => $kpis['items'], 'icon' => 'menu'])
 @include('admin._kpi', ['label' => __('عملاء جدد'), 'kpi' => $kpis['customers'], 'icon' => 'customers', 'tone' => 'bg-mint/50 text-green-900'])
 @include('admin._kpi', ['label' => __('طلبات رعاية'), 'kpi' => $kpis['sponsorships'], 'icon' => 'sponsor', 'tone' => 'bg-plum/15 text-plum'])
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
 <section class="card xl:col-span-2">
  <h2 class="card-title">{{ __('المبيعات والطلبات') }} <span class="text-xs font-semibold text-brown/70">{{ ['hour' => __('بالساعة'), 'day' => __('باليوم'), 'month' => __('بالشهر')][$period->bucket()] }}</span></h2>
  <div class="h-72">
   @php
    $salesChart = ['type' => 'line', 'money' => true, 'labels' => $series['labels'], 'datasets' => [
     ['label' => __('المبيعات'), 'data' => $series['revenue'], 'isMoney' => true, 'borderColor' => '#C9733A', 'backgroundColor' => 'rgba(231,163,90,.18)', 'fill' => true, 'tension' => .35, 'pointRadius' => 2],
     ['label' => __('الطلبات'), 'data' => $series['orders'], 'type' => 'bar', 'yAxisID' => 'y2', 'backgroundColor' => 'rgba(90,46,34,.18)', 'borderRadius' => 6, 'maxBarThickness' => 22],
    ]];
   @endphp
   <canvas data-chart='@json($salesChart)' role="img" aria-label="{{ __('رسم المبيعات والطلبات') }}"></canvas>
  </div>
 </section>

 <section class="card">
  <h2 class="card-title">{{ __('حالات الطلبات') }}</h2>
  @if (array_sum($statuses))
   <div class="h-56">
    @php
     $statusChart = ['type' => 'doughnut', 'labels' => collect($statuses)->keys()->map(fn ($k) => $statusMeta[$k][0] ?? $k)->values(), 'datasets' => [[
      'data' => array_values($statuses), 'backgroundColor' => collect($statuses)->keys()->map(fn ($k) => $statusMeta[$k][1] ?? '#ccc')->values(), 'borderWidth' => 0,
     ]]];
    @endphp
    <canvas data-chart='@json($statusChart)' role="img" aria-label="{{ __('توزيع حالات الطلبات') }}"></canvas>
   </div>
  @else
   <p class="py-16 text-center text-sm text-brown/70">{{ __('ما في طلبات في هذي الفترة') }}</p>
  @endif
 </section>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
 <section class="card xl:col-span-2">
  <h2 class="card-title">{{ __('الأكثر مبيعاً') }} <a href="{{ route('admin.reports', $period->query()) }}" class="text-xs font-semibold text-brown underline">{{ __('التقرير الكامل') }}</a></h2>
  @forelse ($topProducts as $row)
   @php $max = max(1, $topProducts->max('qty')); @endphp
   <div class="flex items-center gap-3 py-2">
    <span class="w-5 text-center font-mono text-sm font-bold text-brown/60">{{ $loop->iteration }}</span>
    <div class="min-w-0 flex-1">
     <div class="flex justify-between gap-2 text-sm"><span class="truncate font-semibold">{{ $row->name }}</span><span class="shrink-0 text-brown">{{ __(':n حبة', ['n' => $row->qty]) }} · {{ number_format($row->revenue) }} {{ __('ر.س') }}</span></div>
     <div class="mt-1.5 h-2 rounded-full bg-sand/60"><div class="h-2 rounded-full bg-gradient-to-l from-orange to-[#C9733A]" style="width: {{ round($row->qty / $max * 100) }}%"></div></div>
    </div>
   </div>
  @empty
   <p class="py-10 text-center text-sm text-brown/70">{{ __('ما في مبيعات في هذي الفترة') }}</p>
  @endforelse
 </section>

 <section class="card">
  <h2 class="card-title">{{ __('أكثر الأحياء طلباً') }}</h2>
  @forelse ($topDistricts as $row)
   <div class="flex items-center justify-between border-b border-sand/60 py-2.5 text-sm last:border-0"><span class="font-semibold">{{ $row->district }}</span><span class="text-brown">{{ trans_choice(':n طلب', $row->orders, ['n' => $row->orders]) }} · {{ number_format($row->revenue) }} {{ __('ر.س') }}</span></div>
  @empty
   <p class="py-10 text-center text-sm text-brown/70">{{ __('لا يوجد') }}</p>
  @endforelse
 </section>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
 <section class="card">
  <h2 class="card-title"><span class="flex items-center gap-2">@include('admin._icon', ['name' => 'truck']) {{ __('جدول التوصيل للأسبوع الجاي') }}</span></h2>
  @forelse ($upcoming as $day => $orders)
   <div class="flex items-center gap-4 border-b border-sand/60 py-3 last:border-0">
    <div class="w-16 text-center"><p class="text-xs text-brown">{{ \Carbon\Carbon::parse($day)->locale(app()->getLocale())->translatedFormat('l') }}</p><p class="font-mono text-lg font-bold">{{ \Carbon\Carbon::parse($day)->format('d/m') }}</p></div>
    <div class="flex-1 text-sm"><p class="font-bold">{{ trans_choice(':n طلب', $orders->count(), ['n' => $orders->count()]) }} · {{ __(':n حبة', ['n' => $orders->sum('items_sum_quantity')]) }}</p><p class="truncate text-brown">{{ $orders->pluck('district')->unique()->implode(__('، ')) }}</p></div>
    @if (auth()->user()->canManage('orders'))<a href="{{ route('admin.orders.index', ['delivery' => $day]) }}" class="btn-ghost py-1">{{ __('عرض') }}</a>@endif
   </div>
  @empty
   <p class="py-10 text-center text-sm text-brown/70">{{ __('ما في توصيل مجدول للأيام الجاية') }}</p>
  @endforelse
 </section>

 <section class="card">
  <h2 class="card-title">{{ __('آخر الطلبات') }} @if (auth()->user()->canManage('orders'))<a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-brown underline">{{ __('كل الطلبات') }}</a>@endif</h2>
  @forelse ($recent as $order)
   <div class="flex items-center gap-3 border-b border-sand/60 py-2.5 text-sm last:border-0">
    <span class="font-mono font-bold" dir="ltr">{{ $order->code }}</span>
    <span class="flex-1 truncate">{{ $order->name }}</span>
    <span class="font-bold">{{ $order->total }} {{ __('ر.س') }}</span>
    @include('admin._status', ['status' => $order->status])
   </div>
  @empty
   <p class="py-10 text-center text-sm text-brown/70">{{ __('ما في طلبات لسا') }}</p>
  @endforelse
 </section>
</div>
@endsection
